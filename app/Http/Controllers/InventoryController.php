<?php

namespace App\Http\Controllers;

use App\Exports\InventoryExport;
use App\Models\Inventory;
use App\Models\InventoryLine;
use App\Models\Item;
use App\Models\ItemCategory;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Inventaires de stock : on ouvre un inventaire pour un magasin (stock théorique figé), on compte (clavier ou scan),
 * puis on valide : chaque écart devient un mouvement de stock de type « inventaire » (quantité signée + / −).
 * Le stock n'est modifié qu'à la validation, et seulement de l'écart (compté − théorique) : les ventes faites
 * pendant le comptage ne sont donc pas écrasées.
 */
class InventoryController extends Controller
{
    const MAX_LINES = 8000;

    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $u = Auth::user();
            if ($u && in_array($u->role, ['vendeur', 'livreur'], true)) abort(403);
            return $next($request);
        });
    }

    private function canValidate()
    {
        $u = Auth::user();
        return $u && in_array($u->role, ['admin', 'master'], true);
    }

    private function open($id)
    {
        $inv = Inventory::findOrFail($id);
        if ($inv->status !== 'en_cours') abort(422, 'Cet inventaire est ' . strtolower(Inventory::STATUS[$inv->status] ?? $inv->status) . ' : il n\'est plus modifiable.');
        return $inv;
    }

    private static function num($v) { return round((float) $v, 2); }

    // ───────────────────────── liste ─────────────────────────
    public function index()
    {
        $rows = Inventory::with('store:id,name')->orderByDesc('id')->limit(200)->get();
        $ids = $rows->pluck('id')->all();
        $agg = [];
        if ($ids) {
            foreach (DB::table('inventory_lines')->whereIn('inventory_id', $ids)
                ->selectRaw('inventory_id, COUNT(*) n, SUM(counted IS NOT NULL) c, SUM(CASE WHEN counted IS NOT NULL THEN (counted - theoretical) * cost ELSE 0 END) gap')
                ->groupBy('inventory_id')->get() as $a) $agg[$a->inventory_id] = $a;
        }
        $list = $rows->map(function ($i) use ($agg) {
            $a = $agg[$i->id] ?? null;
            return [
                'id' => $i->id, 'number' => $i->number, 'label' => $i->label, 'store' => optional($i->store)->name,
                'summary' => $this->summaryOf($i), 'status' => $i->status,
                'lines' => $a ? (int) $a->n : 0, 'counted' => $a ? (int) $a->c : 0,
                'gap' => $i->status === 'valide' ? (float) $i->gap_value : ($a ? round((float) $a->gap, 2) : 0),
                'date' => optional($i->validated_at ?: $i->created_at)->format('d/m/Y H:i'),
            ];
        });
        return view('inventories', [
            'list' => $list,
            'stores' => Store::orderBy('name')->get(['id', 'name']),
            'pick' => [
                'categories' => ItemCategory::orderBy('name')->get(['id', 'name'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->name]; })->values(),
                'subcategories' => DB::table('item_subcategories')->orderBy('name')->get(['id', 'name', 'category_id'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->name, 'cat' => (string) $c->category_id]; })->values(),
                'brands' => DB::table('brands')->orderBy('name')->get(['id', 'name'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->name]; })->values(),
                'suppliers' => DB::table('suppliers')->orderBy('name')->get(['code', 'name'])->map(function ($c) { return ['id' => (string) $c->code, 'name' => $c->name . ' (' . $c->code . ')']; })->values(),
            ],
        ]);
    }

    /** Libellé lisible des critères de l'inventaire (nouveaux inventaires : enregistré ; anciens : déduit). */
    private function summaryOf($inv)
    {
        if (!empty($inv->summary)) return $inv->summary;
        return $inv->scope === 'all' ? 'Tous les articles actifs' : 'Articles avec stock';
    }

    // ───────────────────────── critères de sélection ─────────────────────────
    private function filtersFrom(Request $request)
    {
        $list = function ($key, $max = 200) use ($request) {
            $v = $request->input($key, []);
            if (!is_array($v)) $v = [$v];
            return array_values(array_unique(array_slice(array_filter(array_map(function ($x) { return trim((string) $x); }, $v), function ($x) { return $x !== ''; }), 0, $max)));
        };
        $text = function ($key) use ($request) { return trim(mb_substr((string) $request->input($key, ''), 0, 80)); };
        $stock = $request->input('stock');
        return [
            'stock' => in_array($stock, ['stocked', 'negative', 'all'], true) ? $stock : 'stocked',
            'include_inactive' => $request->boolean('include_inactive'),
            'categories' => $list('categories'), 'subcategories' => $list('subcategories'),
            'brands' => $list('brands'), 'suppliers' => $list('suppliers'),
            'code_like' => $text('code_like'), 'name_like' => $text('name_like'), 'location_like' => $text('location_like'),
            'moved' => in_array($request->input('moved'), ['moved', 'idle'], true) ? $request->input('moved') : '',
            'moved_period' => in_array($request->input('moved_period'), array_keys(self::PERIODS), true) ? $request->input('moved_period') : '12m',
            'moved_from' => $this->dateOrEmpty($request->input('moved_from')), 'moved_to' => $this->dateOrEmpty($request->input('moved_to')),
        ];
    }

    const PERIODS = ['30d' => '30 derniers jours', 'month' => 'mois en cours', 'quarter' => 'trimestre en cours', '6m' => '6 derniers mois',
        '12m' => '12 derniers mois', 'year' => 'année en cours', 'last_year' => 'année précédente', 'custom' => 'dates personnalisées'];

    private function dateOrEmpty($v)
    {
        $v = trim((string) $v);
        try { return $v === '' ? '' : Carbon::parse($v)->format('Y-m-d'); } catch (\Throwable $e) { return ''; }
    }

    /** Début et fin (inclus) de la période « mouvementé pendant… ». */
    private function periodRange(array $f)
    {
        $n = Carbon::now();
        switch ($f['moved_period']) {
            case '30d':       return [$n->copy()->subDays(30)->startOfDay(), $n->copy()->endOfDay()];
            case 'month':     return [$n->copy()->startOfMonth(), $n->copy()->endOfDay()];
            case 'quarter':   return [$n->copy()->startOfQuarter(), $n->copy()->endOfDay()];
            case '6m':        return [$n->copy()->subMonths(6)->startOfDay(), $n->copy()->endOfDay()];
            case 'year':      return [$n->copy()->startOfYear(), $n->copy()->endOfDay()];
            case 'last_year': return [$n->copy()->subYear()->startOfYear(), $n->copy()->subYear()->endOfYear()];
            case 'custom':
                $a = $f['moved_from'] !== '' ? Carbon::parse($f['moved_from'])->startOfDay() : $n->copy()->subYear()->startOfDay();
                $b = $f['moved_to'] !== '' ? Carbon::parse($f['moved_to'])->endOfDay() : $n->copy()->endOfDay();
                return [$a, $b];
            default:          return [$n->copy()->subYear()->startOfDay(), $n->copy()->endOfDay()];
        }
    }

    private function periodText(array $f)
    {
        list($a, $b) = $this->periodRange($f);
        return 'du ' . $a->format('d/m/Y') . ' au ' . $b->format('d/m/Y') . ($f['moved_period'] === 'custom' ? '' : ' (' . self::PERIODS[$f['moved_period']] . ')');
    }

    private static function like($v) { return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $v) . '%'; }

    /** Articles retenus : tous les critères se cumulent (ET) ; dans un même critère, plusieurs choix s'additionnent (OU). */
    private function selectionQuery($storeId, array $f)
    {
        $q = DB::table('items')->leftJoin('stocks', function ($j) use ($storeId) { $j->on('stocks.item_id', '=', 'items.id')->where('stocks.store_id', '=', (int) $storeId); });
        if ($f['stock'] === 'stocked') $q->whereRaw('COALESCE(stocks.quantity, 0) <> 0');
        elseif ($f['stock'] === 'negative') $q->whereRaw('COALESCE(stocks.quantity, 0) < 0');
        elseif (!$f['include_inactive']) $q->where(function ($w) { $w->where('items.is_active', 1)->orWhereNull('items.is_active'); });

        if ($f['categories']) $q->whereIn('items.category_id', $f['categories']);
        if ($f['subcategories']) $q->whereIn('items.subcategory_id', array_map('intval', $f['subcategories']));
        if ($f['brands']) $q->whereIn('items.brand_id', array_map('intval', $f['brands']));
        if ($f['suppliers']) $q->where(function ($w) use ($f) {
            $w->whereIn('items.codefournisseur', $f['suppliers'])->orWhereIn('items.codefournisseur_2', $f['suppliers'])->orWhereIn('items.codefournisseur_3', $f['suppliers']);
        });
        if ($f['code_like'] !== '') $q->where('items.code', 'like', self::like($f['code_like']));
        if ($f['name_like'] !== '') $q->where('items.name', 'like', self::like($f['name_like']));
        if ($f['location_like'] !== '') $q->where('items.location', 'like', self::like($f['location_like']));
        if ($f['moved'] !== '') {   // activité : au moins un mouvement (hors ajustements d'inventaire) dans ce magasin pendant la période, ou aucun
            list($from, $to) = $this->periodRange($f);
            $q->whereRaw(($f['moved'] === 'idle' ? 'NOT ' : '') . "EXISTS (SELECT 1 FROM stock_movements sm WHERE sm.item_id = items.id AND sm.store_id = ? AND sm.type <> 'inventaire' AND sm.created_at BETWEEN ? AND ?)",
                [(int) $storeId, $from->format('Y-m-d H:i:s'), $to->format('Y-m-d H:i:s')]);
        }
        return $q;
    }

    private function names($table, $col, array $ids, $keyCol = 'id')
    {
        if (!$ids) return [];
        return DB::table($table)->whereIn($keyCol, $ids)->orderBy($col)->pluck($col)->all();
    }

    private function summaryFor(array $f)
    {
        $short = function (array $names) { $n = count($names); return implode(', ', array_slice($names, 0, 3)) . ($n > 3 ? ' +' . ($n - 3) : ''); };
        $parts = [$f['stock'] === 'stocked' ? 'Articles avec stock' : ($f['stock'] === 'negative' ? 'Stock négatif' : 'Tous les articles' . ($f['include_inactive'] ? '' : ' actifs'))];
        if ($f['categories']) $parts[] = 'Familles : ' . $short($this->names('item_categories', 'name', $f['categories']));
        if ($f['subcategories']) $parts[] = 'Sous-familles : ' . $short($this->names('item_subcategories', 'name', array_map('intval', $f['subcategories'])));
        if ($f['brands']) $parts[] = 'Marques : ' . $short($this->names('brands', 'name', array_map('intval', $f['brands'])));
        if ($f['suppliers']) $parts[] = 'Fournisseurs : ' . $short($this->names('suppliers', 'name', $f['suppliers'], 'code'));
        if ($f['code_like'] !== '') $parts[] = 'Code contient « ' . $f['code_like'] . ' »';
        if ($f['name_like'] !== '') $parts[] = 'Désignation contient « ' . $f['name_like'] . ' »';
        if ($f['location_like'] !== '') $parts[] = 'Emplacement contient « ' . $f['location_like'] . ' »';
        if ($f['moved'] === 'moved') $parts[] = 'Mouvementés ' . $this->periodText($f);
        elseif ($f['moved'] === 'idle') $parts[] = 'Sans aucun mouvement ' . $this->periodText($f);
        return mb_substr(implode(' · ', $parts), 0, 490);
    }

    private function validateFilters(Request $request)
    {
        $request->validate([
            'store_id' => 'required|exists:stores,id',
            'stock' => 'nullable|in:stocked,negative,all',
            'categories' => 'nullable|array', 'categories.*' => 'nullable|string|max:20',
            'subcategories' => 'nullable|array', 'subcategories.*' => 'nullable|integer',
            'brands' => 'nullable|array', 'brands.*' => 'nullable|integer',
            'suppliers' => 'nullable|array', 'suppliers.*' => 'nullable|string|max:60',
            'code_like' => 'nullable|string|max:80', 'name_like' => 'nullable|string|max:80', 'location_like' => 'nullable|string|max:80',
            'moved' => 'nullable|in:moved,idle', 'moved_period' => 'nullable|in:' . implode(',', array_keys(self::PERIODS)),
            'moved_from' => 'nullable|date', 'moved_to' => 'nullable|date|after_or_equal:moved_from',
        ]);
    }

    /** Nombre d'articles que donneraient les critères choisis (affiché en direct dans la fenêtre de création). */
    public function estimate(Request $request)
    {
        $this->validateFilters($request);
        $n = $this->selectionQuery((int) $request->input('store_id'), $this->filtersFrom($request))->count('items.id');
        return response()->json(['count' => (int) $n, 'max' => self::MAX_LINES]);
    }

    // ───────────────────────── création ─────────────────────────
    public function store(Request $request)
    {
        $this->validateFilters($request);
        $request->validate(['label' => 'nullable|string|max:150', 'note' => 'nullable|string|max:1000']);
        $f = $this->filtersFrom($request);
        $storeId = (int) $request->input('store_id');

        $q = $this->selectionQuery($storeId, $f);
        $n = (clone $q)->count('items.id');
        if ($n === 0) return response()->json(['message' => 'Aucun article à compter avec ces critères.'], 422);
        if ($n > self::MAX_LINES) return response()->json(['message' => "Trop d'articles ($n) pour un seul inventaire (maximum " . self::MAX_LINES . '). Ajoutez un critère : famille, marque, fournisseur…'], 422);

        $inv = DB::transaction(function () use ($request, $q, $f, $storeId) {
            $inv = Inventory::create([
                'store_id' => $storeId, 'scope' => $f['stock'] === 'all' ? 'all' : 'stocked', 'category_id' => null,
                'filters' => json_encode($f), 'summary' => $this->summaryFor($f),
                'label' => $request->input('label') ?: null, 'note' => $request->input('note') ?: null, 'status' => 'en_cours', 'created_by' => Auth::id(),
            ]);
            $inv->number = 'INV-' . date('Y') . '-' . str_pad($inv->id, 4, '0', STR_PAD_LEFT);
            $inv->save();
            $sel = $q->select(
                DB::raw((int) $inv->id . ' as inventory_id'), 'items.id as item_id',
                DB::raw('COALESCE(MAX(stocks.quantity), 0) as theoretical'),
                DB::raw('MAX(ROUND(COALESCE(items.cost_price, 0) * (1 - COALESCE(items.remise_achat, 0) / 100), 4)) as cost'),
                DB::raw('NOW() as created_at'), DB::raw('NOW() as updated_at')
            )->groupBy('items.id');   // un article = une ligne, même si le magasin avait deux lignes de stock par erreur
            DB::table('inventory_lines')->insertUsing(['inventory_id', 'item_id', 'theoretical', 'cost', 'created_at', 'updated_at'], $sel);
            return $inv;
        });

        return response()->json(['ok' => true, 'url' => route('inventories.show', $inv->id)]);
    }

    // ───────────────────────── écran de comptage ─────────────────────────
    public function show($id)
    {
        $inv = Inventory::with('store:id,name')->findOrFail($id);
        return view('inventory_show', [
            'inv' => $inv,
            'summary' => $this->summaryOf($inv),
            'canValidate' => $this->canValidate(),
            'statusLabel' => Inventory::STATUS[$inv->status] ?? $inv->status,
        ]);
    }

    private function stats($invId)
    {
        $s = DB::table('inventory_lines')->where('inventory_id', $invId)->selectRaw(
            'COUNT(*) total, COALESCE(SUM(counted IS NOT NULL),0) counted,'
            . ' COALESCE(SUM(counted IS NOT NULL AND ABS(counted - theoretical) >= 0.005),0) gaps,'
            . ' COALESCE(SUM(CASE WHEN counted IS NOT NULL THEN (counted - theoretical) * cost ELSE 0 END),0) gap_value'
        )->first();
        return ['total' => (int) $s->total, 'counted' => (int) $s->counted, 'gaps' => (int) $s->gaps, 'gap_value' => round((float) $s->gap_value, 2)];
    }

    private function lineRow($l)
    {
        return [
            'id' => (int) $l->id, 'item_id' => (int) $l->item_id, 'code' => $l->code, 'name' => $l->name, 'barcode' => $l->barcode,
            'location' => $l->location, 'theoretical' => (float) $l->theoretical,
            'counted' => $l->counted === null ? null : (float) $l->counted, 'cost' => (float) $l->cost,
        ];
    }

    private function lineQuery($invId)
    {
        return DB::table('inventory_lines as l')->join('items as i', 'i.id', '=', 'l.item_id')->where('l.inventory_id', $invId)
            ->select('l.id', 'l.item_id', 'i.code', 'i.name', 'i.barcode', 'i.location', 'l.theoretical', 'l.counted', 'l.cost');
    }

    public function lines(Request $request, $id)
    {
        $inv = Inventory::findOrFail($id);
        $q = $this->lineQuery($inv->id);
        $f = $request->query('filter');
        if ($f === 'todo') $q->whereNull('l.counted');
        elseif ($f === 'done') $q->whereNotNull('l.counted');
        elseif ($f === 'gap') $q->whereNotNull('l.counted')->whereRaw('ABS(l.counted - l.theoretical) >= 0.005');
        $term = trim((string) $request->query('q'));
        if ($term !== '') {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
            $q->where(function ($w) use ($like) { $w->where('i.code', 'like', $like)->orWhere('i.name', 'like', $like)->orWhere('i.barcode', 'like', $like)->orWhere('i.location', 'like', $like); });
        }
        $per = 100;
        $total = (clone $q)->count('l.id');
        $page = max(1, (int) $request->query('page', 1));
        $rows = $q->orderByRaw("COALESCE(NULLIF(i.location, ''), '~~~')")->orderBy('i.code')->forPage($page, $per)->get();
        return response()->json([
            'data' => $rows->map(function ($l) { return $this->lineRow($l); })->values(),
            'total' => $total, 'page' => $page, 'last_page' => max(1, (int) ceil($total / $per)), 'stats' => $this->stats($inv->id),
        ]);
    }

    /** Recherche exacte (scan) par code article ou code-barres. */
    public function find(Request $request, $id)
    {
        $inv = Inventory::findOrFail($id);
        $code = trim((string) $request->query('q'));
        if ($code === '') return response()->json(['message' => 'Code vide.'], 422);

        $line = $this->lineQuery($inv->id)->where(function ($w) use ($code) { $w->where('i.code', $code)->orWhere('i.barcode', $code); })->first();
        if ($line) return response()->json(['found' => 'line', 'line' => $this->lineRow($line)]);

        $item = Item::where('code', $code)->orWhere('barcode', $code)->first();
        if (!$item) return response()->json(['found' => 'none', 'message' => "Code « $code » inconnu : aucun article ne correspond."], 404);
        $st = Stock::where('item_id', $item->id)->where('store_id', $inv->store_id)->value('quantity');
        return response()->json(['found' => 'item', 'item' => ['id' => $item->id, 'code' => $item->code, 'name' => $item->name, 'location' => $item->location, 'theoretical' => (float) ($st ?: 0)]]);
    }

    /** Recherche d'un article pour lui associer un code-barres inconnu (dans l'inventaire, ou dans tout le catalogue). */
    public function searchItems(Request $request, $id)
    {
        $inv = Inventory::findOrFail($id);
        $terms = array_slice(array_filter(preg_split('/\s+/', trim((string) $request->query('q')))), 0, 4);
        if (!$terms) return response()->json(['data' => []]);
        $all = $request->query('all') === '1';
        $q = $all
            ? DB::table('items as i')->leftJoin('inventory_lines as l', function ($j) use ($inv) { $j->on('l.item_id', '=', 'i.id')->where('l.inventory_id', '=', $inv->id); })
            : DB::table('inventory_lines as l')->join('items as i', 'i.id', '=', 'l.item_id')->where('l.inventory_id', $inv->id);
        foreach ($terms as $t) {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $t) . '%';
            $q->where(function ($w) use ($like) { $w->where('i.code', 'like', $like)->orWhere('i.name', 'like', $like)->orWhere('i.barcode', 'like', $like); });
        }
        $rows = $q->orderBy('i.code')->limit(8)->get(['i.id', 'i.code', 'i.name', 'i.barcode', 'i.location', DB::raw('l.id as line_id')]);
        return response()->json(['data' => $rows->map(function ($r) {
            return ['id' => (int) $r->id, 'code' => $r->code, 'name' => $r->name, 'barcode' => $r->barcode, 'location' => $r->location, 'in_inventory' => $r->line_id !== null];
        })->values()]);
    }

    /** Associe un code-barres inconnu à un article (champ « code-barres » de la fiche article). */
    public function associate(Request $request, $id)
    {
        $inv = $this->open($id);
        $request->validate(['item_id' => 'required|integer', 'barcode' => 'required|string|max:60', 'replace' => 'nullable|boolean']);
        $code = trim((string) $request->input('barcode'));
        $item = Item::findOrFail((int) $request->input('item_id'));
        $clash = Item::where('id', '!=', $item->id)->where(function ($w) use ($code) { $w->where('code', $code)->orWhere('barcode', $code); })->first();
        if ($clash) return response()->json(['message' => "Ce code est déjà utilisé par l'article {$clash->code}."], 422);
        if ($item->barcode !== null && trim((string) $item->barcode) !== '' && $item->barcode !== $code && !$request->boolean('replace')) {
            return response()->json(['needs_replace' => true, 'current' => $item->barcode, 'message' => "Cet article a déjà le code-barres {$item->barcode}."], 409);
        }
        $old = $item->barcode;
        $item->barcode = $code; $item->save();
        \Log::info('Inventaire ' . $inv->number . ' : code-barres ' . $code . ' associé à l\'article ' . $item->code . ($old ? ' (ancien : ' . $old . ')' : '') . ' par user ' . Auth::id());
        return response()->json(['ok' => true, 'item' => ['id' => $item->id, 'code' => $item->code, 'name' => $item->name]]);
    }

    /** Enregistre le comptage d'une ligne : mode « set » (quantité saisie) ou « add » (+ quantité, pour le scan). */
    public function count(Request $request, $id)
    {
        $inv = $this->open($id);
        $request->validate(['line_id' => 'required|integer', 'mode' => 'nullable|in:set,add', 'counted' => 'nullable|numeric|min:0|max:9999999']);
        $out = DB::transaction(function () use ($request, $inv) {
            $line = InventoryLine::where('inventory_id', $inv->id)->lockForUpdate()->findOrFail((int) $request->input('line_id'));
            $raw = $request->input('counted');
            if ($request->input('mode') === 'add') $line->counted = self::num((float) $line->counted + (float) ($raw === null || $raw === '' ? 1 : $raw));
            else $line->counted = ($raw === null || $raw === '') ? null : self::num($raw);
            $line->counted_at = $line->counted === null ? null : now();
            $line->save();
            return $line;
        });
        $row = $this->lineQuery($inv->id)->where('l.id', $out->id)->first();
        return response()->json(['ok' => true, 'line' => $this->lineRow($row), 'stats' => $this->stats($inv->id)]);
    }

    /** Ajoute à l'inventaire un article trouvé en rayon alors qu'il n'était pas prévu. */
    public function addLine(Request $request, $id)
    {
        $inv = $this->open($id);
        $request->validate(['item_id' => 'required|exists:items,id']);
        $item = Item::findOrFail((int) $request->input('item_id'));
        $line = InventoryLine::firstOrCreate(
            ['inventory_id' => $inv->id, 'item_id' => $item->id],
            [
                'theoretical' => (float) (Stock::where('item_id', $item->id)->where('store_id', $inv->store_id)->value('quantity') ?: 0),
                'cost' => round((float) $item->cost_price * (1 - (float) $item->remise_achat / 100), 4),
            ]
        );
        $row = $this->lineQuery($inv->id)->where('l.id', $line->id)->first();
        return response()->json(['ok' => true, 'line' => $this->lineRow($row), 'stats' => $this->stats($inv->id)]);
    }

    // ───────────────────────── validation ─────────────────────────
    public function preview($id)
    {
        $inv = Inventory::findOrFail($id);
        $r = DB::table('inventory_lines as l')
            ->leftJoin('stocks as s', function ($j) use ($inv) { $j->on('s.item_id', '=', 'l.item_id')->where('s.store_id', '=', (int) $inv->store_id); })
            ->where('l.inventory_id', $inv->id)
            ->selectRaw('COUNT(*) total, COALESCE(SUM(l.counted IS NULL),0) uncounted,'
                . ' COALESCE(SUM(l.counted IS NOT NULL AND ABS(l.counted - l.theoretical) >= 0.005),0) gaps,'
                . ' COALESCE(SUM(CASE WHEN l.counted IS NOT NULL THEN GREATEST(l.counted - l.theoretical, 0) * l.cost ELSE 0 END),0) gain,'
                . ' COALESCE(SUM(CASE WHEN l.counted IS NOT NULL THEN LEAST(l.counted - l.theoretical, 0) * l.cost ELSE 0 END),0) loss,'
                . ' COALESCE(SUM(CASE WHEN l.counted IS NULL THEN -l.theoretical * l.cost ELSE 0 END),0) uncounted_value,'
                . ' COALESCE(SUM(CASE WHEN l.counted IS NULL AND ABS(l.theoretical) >= 0.005 THEN 1 ELSE 0 END),0) uncounted_stocked,'
                . ' COALESCE(SUM(l.counted IS NOT NULL AND ABS(COALESCE(s.quantity, 0) - l.theoretical) >= 0.005),0) moved')
            ->first();
        return response()->json([
            'total' => (int) $r->total, 'uncounted' => (int) $r->uncounted, 'uncounted_stocked' => (int) $r->uncounted_stocked, 'gaps' => (int) $r->gaps,
            'gain' => round((float) $r->gain, 2), 'loss' => round((float) $r->loss, 2), 'uncounted_value' => round((float) $r->uncounted_value, 2),
            'moved' => (int) $r->moved, 'can_validate' => $this->canValidate(),
        ]);
    }

    public function validateInventory(Request $request, $id)
    {
        if (!$this->canValidate()) abort(403, 'Seuls les profils admin et master peuvent valider un inventaire.');
        $zero = $request->boolean('uncounted_to_zero');
        $summary = ['adjusted' => 0, 'gap_value' => 0.0];

        DB::transaction(function () use ($id, $zero, &$summary) {
            $inv = Inventory::lockForUpdate()->findOrFail($id);
            if ($inv->status !== 'en_cours') abort(422, 'Cet inventaire a déjà été validé ou annulé.');

            InventoryLine::where('inventory_id', $inv->id)->orderBy('id')->chunkById(300, function ($lines) use ($inv, $zero, &$summary) {
                foreach ($lines as $l) {
                    if ($l->counted === null) {
                        if (!$zero) continue;
                        $l->counted = 0; $l->counted_at = now();
                    }
                    $delta = round((float) $l->counted - (float) $l->theoretical, 2);
                    if (abs($delta) < 0.005) { $l->applied_delta = 0; $l->save(); continue; }

                    $stock = Stock::where('item_id', $l->item_id)->where('store_id', $inv->store_id)->lockForUpdate()->first()
                        ?: new Stock(['item_id' => $l->item_id, 'store_id' => $inv->store_id, 'quantity' => 0]);
                    $stock->quantity = round((float) $stock->quantity + $delta, 2);
                    $stock->save();

                    StockMovement::create([
                        'item_id' => $l->item_id, 'store_id' => $inv->store_id, 'type' => 'inventaire', 'quantity' => $delta,
                        'cost_price' => round((float) $l->cost, 4), 'reference' => $inv->number,
                        'note' => 'Inventaire ' . $inv->number . ' : théorique ' . (float) $l->theoretical . ', compté ' . (float) $l->counted,
                    ]);
                    $l->applied_delta = $delta; $l->save();
                    $summary['adjusted']++; $summary['gap_value'] += $delta * (float) $l->cost;
                }
            });

            $inv->status = 'valide'; $inv->uncounted_to_zero = $zero; $inv->validated_by = Auth::id(); $inv->validated_at = now();
            $inv->gap_value = round($summary['gap_value'], 2);
            $inv->save();
        });

        return response()->json(['ok' => true, 'adjusted' => $summary['adjusted'], 'gap_value' => round($summary['gap_value'], 2)]);
    }

    public function cancel($id)
    {
        $inv = $this->open($id);
        $inv->status = 'annule'; $inv->save();
        return response()->json(['ok' => true]);
    }

    // ───────────────────────── exports ─────────────────────────
    public function export(Request $request, $id)
    {
        $inv = Inventory::with('store:id,name')->findOrFail($id);
        $blind = $request->query('type') === 'sheet';
        $withStock = $blind && $request->query('stock') === '1';          // feuille avec le stock du système
        $recount = $blind && $request->query('only') === 'gap';           // recomptage : écarts + articles non comptés
        $lines = $this->lineQuery($inv->id)->orderByRaw("COALESCE(NULLIF(i.location, ''), '~~~')")->orderBy('i.code')->get();
        if ($recount) {
            $lines = $lines->filter(function ($l) { return $l->counted === null || abs((float) $l->counted - (float) $l->theoretical) >= 0.005; })->values();
        }
        $rows = [];
        foreach ($lines as $l) {
            if ($blind) {
                $rows[] = $withStock ? [$l->code, $l->name, $l->barcode, $l->location, (float) $l->theoretical, '']
                                     : [$l->code, $l->name, $l->barcode, $l->location, ''];
            } else {
                $gap = $l->counted === null ? null : round((float) $l->counted - (float) $l->theoretical, 2);
                $rows[] = [$l->code, $l->name, $l->barcode, $l->location, (float) $l->theoretical, $l->counted === null ? '' : (float) $l->counted,
                    $gap === null ? '' : $gap, round((float) $l->cost, 2), $gap === null ? '' : round($gap * (float) $l->cost, 2)];
            }
        }
        if ($request->query('format') === 'pdf') return $this->pdf($inv, $lines, $blind, $withStock, $recount);
        $heads = $blind ? ($withStock ? ['Code', 'Désignation', 'Code-barres', 'Emplacement', 'Stock système', 'Quantité comptée']
                                      : ['Code', 'Désignation', 'Code-barres', 'Emplacement', 'Quantité comptée'])
                        : ['Code', 'Désignation', 'Code-barres', 'Emplacement', 'Stock théorique', 'Compté', 'Écart', 'Coût net', 'Valeur écart'];
        $name = ($blind ? ($recount ? 'feuille-recomptage-' : 'feuille-comptage-') : 'inventaire-') . $inv->number . '.xlsx';
        return Excel::download(new InventoryExport($rows, $heads), $name);
    }

    /** Feuille de comptage (à l'aveugle) ou résultats, en PDF A4 : lignes groupées par emplacement. */
    private function pdf(Inventory $inv, $lines, $blind, $withStock = false, $recount = false)
    {
        @ini_set('memory_limit', '768M'); @set_time_limit(180);
        $totals = ['total' => 0, 'counted' => 0, 'gaps' => 0, 'value' => 0.0];
        foreach ($lines as $l) {
            $totals['total']++;
            if ($l->counted === null) continue;
            $totals['counted']++;
            $gap = round((float) $l->counted - (float) $l->theoretical, 2);
            if (abs($gap) >= 0.005) { $totals['gaps']++; $totals['value'] += $gap * (float) $l->cost; }
        }
        $pdf = Pdf::loadView('pdf.inventory_sheet', [
            'inv' => $inv, 'rows' => $lines, 'blind' => $blind, 'withStock' => $withStock, 'recount' => $recount, 'count' => $lines->count(), 'totals' => $totals,
            'store' => optional($inv->store)->name, 'summary' => (string) $inv->summary, 'printedAt' => now()->format('d/m/Y H:i'),
        ])->setPaper('a4', $blind ? 'portrait' : 'landscape');
        return $pdf->download(($blind ? ($recount ? 'feuille-recomptage-' : 'feuille-comptage-') : 'inventaire-') . $inv->number . '.pdf');
    }
}
