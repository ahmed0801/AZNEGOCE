<?php

namespace App\Http\Controllers;

use App\Services\CustomerImporter;
use App\Services\PortalCatalogService;
use App\Services\PortalShortcutItems;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

/** ERP > Marques vedettes > raccourci : articles précis (saisie, liste collée ou import Excel/CSV). */
class PortalBrandPinController extends Controller
{
    private function shortcut($sid)
    {
        abort_unless(PortalShortcutItems::ready(), 422, "La migration « portal_brand_shortcut_items » n'a pas été lancée (php artisan migrate).");
        $sc = DB::table('portal_brand_shortcuts')->where('id', $sid)->first();
        abort_unless($sc, 404);
        return $sc;
    }

    private function brandIds($sc)
    {
        $ids = [(string) $sc->brand_id];
        foreach (explode(',', (string) ($sc->extra_brand_ids ?? '')) as $x) { $x = trim($x); if ($x !== '' && ctype_digit($x)) $ids[] = $x; }
        return array_values(array_unique($ids));
    }

    public function template()
    {
        return Excel::download(new \App\Exports\ShortcutItemsTemplateExport(), 'modele_articles_raccourci.xlsx');
    }

    /** Liste des articles du raccourci (300 premiers + total). */
    public function index($sid)
    {
        $this->shortcut($sid);
        $q = DB::table('portal_brand_shortcut_items as p')->join('items as i', 'i.id', '=', 'p.item_id')->leftJoin('brands as b', 'b.id', '=', 'i.brand_id')->where('p.shortcut_id', $sid);
        $total = (clone $q)->count();
        $rows = $q->orderBy('p.position')->orderBy('p.id')->limit(300)->get(['i.id', 'i.code', 'i.name', 'i.ref_appel', 'i.is_active', 'b.name as brand', 'p.input_ref', 'p.via']);
        return response()->json(['total' => (int) $total, 'items' => $rows->map(function ($r) {
            return ['id' => (int) $r->id, 'code' => $r->code, 'name' => $r->name, 'brand' => $r->brand, 'ref_appel' => $r->ref_appel, 'active' => (bool) $r->is_active, 'input' => $r->input_ref, 'via' => $r->via];
        })->all()]);
    }

    /** Recherche d'un article à ajouter à la main (référence, réf d'appel, autres références ou désignation). */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) return response()->json(['items' => []]);
        $norm = PortalCatalogService::normalizeRef($q);
        $hasNorm = \Illuminate\Support\Facades\Schema::hasColumn('items', 'code_norm') && \Illuminate\Support\Facades\Schema::hasColumn('items', 'search_refs');
        $hasAppel = \Illuminate\Support\Facades\Schema::hasColumn('items', 'ref_appel_norm');
        $qb = DB::table('items')->leftJoin('brands as b', 'b.id', '=', 'items.brand_id')->where('items.is_active', 1);
        $like = function ($v) { return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $v); };
        $qb->where(function ($w) use ($q, $norm, $hasNorm, $hasAppel, $like) {
            if ($norm !== '' && strlen($norm) >= 2) {
                if ($hasNorm) { $w->orWhere('items.code_norm', 'LIKE', $like($norm) . '%')->orWhereRaw("CONCAT(' ', items.search_refs, ' ') LIKE ?", ['% ' . $like($norm) . '%']); }
                else { $w->orWhere('items.code', 'LIKE', $like($q) . '%'); }
                if ($hasAppel) $w->orWhere('items.ref_appel_norm', 'LIKE', $like($norm) . '%');
            }
            $w->orWhere(function ($n) use ($q, $like) {
                foreach (array_slice(preg_split('/\s+/u', $q), 0, 4) as $t) if ($t !== '') $n->where('items.name', 'LIKE', '%' . $like($t) . '%');
            });
        });
        $rows = $qb->orderBy('items.code')->limit(15)->get(['items.id', 'items.code', 'items.name', 'items.ref_appel', 'b.name as brand']);
        return response()->json(['items' => $rows->map(function ($r) { return ['id' => (int) $r->id, 'code' => $r->code, 'name' => $r->name, 'brand' => $r->brand, 'ref_appel' => $r->ref_appel]; })->all()]);
    }

    public function add(Request $request, $sid)
    {
        $this->shortcut($sid);
        $request->validate(['item_id' => 'required|integer']);
        $it = DB::table('items')->where('id', (int) $request->input('item_id'))->where('is_active', 1)->first(['id', 'code']);
        if (!$it) return response()->json(['ok' => false, 'message' => 'Article introuvable ou inactif.'], 422);
        list($added, $already, $refused) = PortalShortcutItems::addItems((int) $sid, [(int) $it->id => ['input' => $it->code, 'via' => 'manuel']]);
        PortalShortcutItems::forget();
        if ($refused) return response()->json(['ok' => false, 'message' => 'Limite de ' . PortalShortcutItems::MAX_ITEMS . ' articles par raccourci atteinte.'], 422);
        return response()->json(['ok' => true, 'added' => $added, 'already' => $already]);
    }

    public function remove($sid, $itemId)
    {
        $this->shortcut($sid);
        DB::table('portal_brand_shortcut_items')->where('shortcut_id', $sid)->where('item_id', (int) $itemId)->delete();
        PortalShortcutItems::forget();
        return response()->json(['ok' => true]);
    }

    public function clear($sid)
    {
        $this->shortcut($sid);
        DB::table('portal_brand_shortcut_items')->where('shortcut_id', $sid)->delete();
        PortalShortcutItems::forget();
        return response()->json(['ok' => true]);
    }

    /** Import d'une liste (fichier .xlsx/.xls/.csv ou texte collé) : rapprochement puis ajout ; renvoie le rapport. */
    public function import(Request $request, $sid)
    {
        $sc = $this->shortcut($sid);
        $request->validate(['file' => 'nullable|file|max:5120|mimes:xlsx,xls,csv,txt', 'text' => 'nullable|string|max:200000', 'mode' => 'nullable|in:add,replace']);
        if (!$request->hasFile('file') && trim((string) $request->input('text', '')) === '') {
            return response()->json(['ok' => false, 'message' => 'Choisissez un fichier ou collez une liste de références.'], 422);
        }
        try {
            $rows = $request->hasFile('file') ? CustomerImporter::readRows($request->file('file')) : PortalShortcutItems::rowsFromText($request->input('text'));
        } catch (\Throwable $e) {
            \Log::warning('Raccourci : lecture du fichier impossible : ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => "Fichier illisible : enregistrez-le au format .xlsx ou .csv et recommencez."], 422);
        }
        $entries = PortalShortcutItems::parse($rows);
        if (!$entries) return response()->json(['ok' => false, 'message' => "Aucune référence trouvée dans le fichier (colonne « Référence » ou « Réf. d'appel »)."], 422);
        if (count($entries) > PortalShortcutItems::MAX_ROWS) return response()->json(['ok' => false, 'message' => 'Trop de lignes (' . PortalShortcutItems::MAX_ROWS . ' maximum) : découpez le fichier.'], 422);

        $m = PortalShortcutItems::match($entries, $this->brandIds($sc));
        $replace = $request->input('mode') === 'replace';
        if ($replace && !$m['found']) return response()->json(['ok' => false, 'message' => "Aucun article reconnu : la liste actuelle n'a pas été remplacée.", 'report' => $this->report($entries, $m, 0, 0, 0)], 422);
        if ($replace) DB::table('portal_brand_shortcut_items')->where('shortcut_id', $sid)->delete();
        list($added, $already, $refused) = PortalShortcutItems::addItems((int) $sid, $m['found']);
        PortalShortcutItems::forget();
        return response()->json(['ok' => true, 'report' => $this->report($entries, $m, $added, $already, $refused), 'total' => (int) DB::table('portal_brand_shortcut_items')->where('shortcut_id', $sid)->count()]);
    }

    private function report(array $entries, array $m, $added, $already, $refused)
    {
        $cap = function ($l) { return array_slice($l, 0, 100); };
        return [
            'lines' => count($entries), 'added' => $added, 'already' => $already, 'refused' => $refused, 'via' => $m['via'],
            'missing' => $cap($m['missing']), 'missing_n' => count($m['missing']),
            'inactive' => $cap($m['inactive']), 'inactive_n' => count($m['inactive']),
            'multi' => $cap($m['multi']), 'multi_n' => count($m['multi']),
        ];
    }
}
