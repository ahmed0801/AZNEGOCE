<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DiscountGroup;
use App\Models\Item;
use App\Services\B2bPricingService;
use App\Services\DiscountResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** Règles de remise par groupe client (écran ERP), simulateur, et taux utilisés par la vente interne. */
class DiscountRuleController extends Controller
{
    const MANAGE = ['admin', 'master'];

    /** Accès par l'autorisation « discount_rules » (page /users), cochée par défaut ; « master » a toujours tout. */
    private function canManage() { $u = Auth::user(); return $u && method_exists($u, 'hasPermission') && $u->hasPermission('discount_rules'); }
    private function deny() { return response()->json(['ok' => false, 'message' => 'Vous n\'avez pas l\'autorisation « Règles de remise ».'], 403); }

    // ───────────────────────── écran des règles ─────────────────────────

    public function index(Request $request)
    {
        if (!$this->canManage()) abort(403);
        $ready = DiscountResolver::ready();
        $groups = DiscountGroup::forClients()->orderBy('name')->get();
        $counts = $ready ? DB::table('discount_rules')->select('discount_group_id', DB::raw('COUNT(*) as n'))->groupBy('discount_group_id')->pluck('n', 'discount_group_id')->all() : [];
        $customersBy = DB::table('customers')->select('discount_group_id', DB::raw('COUNT(*) as n'))->whereNotNull('discount_group_id')->groupBy('discount_group_id')->pluck('n', 'discount_group_id')->all();
        $gid = (int) $request->query('group');
        $current = $groups->firstWhere('id', $gid) ?: $groups->first();
        return view('discount_rules', [
            'ready' => $ready,
            'groups' => $groups->map(function ($g) use ($counts, $customersBy) {
                return ['id' => $g->id, 'name' => $g->name, 'tier' => $g->price_tier, 'mode' => $g->price_mode, 'rules' => (int) ($counts[$g->id] ?? 0), 'customers' => (int) ($customersBy[$g->id] ?? 0)];
            })->values(),
            'current' => $current ? $current->id : null,
            'rules' => $current && $ready ? $this->rulesOf($current->id) : [],
            'pick' => [
                'categories' => DB::table('item_categories')->orderBy('name')->get(['id', 'name'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->id . ' - ' . $c->name]; })->values(),
                'subcategories' => DB::table('item_subcategories')->orderBy('code')->get(['id', 'code', 'name', 'category_id'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => (trim((string) $c->code) !== '' ? $c->code . ' - ' : '') . $c->name, 'cat' => (string) $c->category_id]; })->values(),
                'brands' => DB::table('brands')->orderBy('name')->get(['id', 'name'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->name]; })->values(),
                'suppliers' => DB::table('suppliers')->orderBy('name')->get(['code', 'name'])->map(function ($c) { return ['id' => (string) $c->code, 'name' => $c->name . ' (' . $c->code . ')']; })->values(),
                'article_groups' => DiscountGroup::forArticles()->orderBy('name')->get(['id', 'name'])->map(function ($c) { return ['id' => (string) $c->id, 'name' => $c->name]; })->values(),
            ],
        ]);
    }

    private function rulesOf($groupId)
    {
        $res = new DiscountResolver();
        return DB::table('discount_rules')->where('discount_group_id', $groupId)->orderByDesc('rate')->orderBy('id')->get()->map(function ($r) use ($res) {
            $f = DiscountResolver::cleanFilters(json_decode((string) $r->filters, true) ?: []);
            return ['id' => (int) $r->id, 'name' => $r->name, 'rate' => (float) $r->rate, 'active' => (bool) $r->active, 'filters' => $f, 'summary' => $res->summary($f),
                    'starts_at' => $r->starts_at ? substr($r->starts_at, 0, 10) : null, 'ends_at' => $r->ends_at ? substr($r->ends_at, 0, 10) : null,
                    'count' => (int) $res->query($f)->count('items.id')];
        })->values()->all();
    }

    private function validated(Request $request)
    {
        $request->validate([
            'discount_group_id' => 'required|exists:discount_groups,id,type,client',
            'name' => 'required|string|max:120',
            'rate' => 'required|numeric|min:0.01|max:100',
            'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'filters' => 'nullable|array',
        ], [
            'rate.min' => 'La remise doit être supérieure à 0 %.', 'ends_at.after_or_equal' => 'La date de fin doit suivre la date de début.',
            'discount_group_id.exists' => 'Choisissez un groupe remise de type client.',
        ]);
        $f = DiscountResolver::cleanFilters((array) $request->input('filters', []));
        return [[
            'discount_group_id' => (int) $request->input('discount_group_id'), 'name' => trim($request->input('name')), 'rate' => round((float) $request->input('rate'), 2),
            'filters' => json_encode($f, JSON_UNESCAPED_UNICODE), 'active' => $request->boolean('active', true),
            'starts_at' => $request->filled('starts_at') ? $request->input('starts_at') : null, 'ends_at' => $request->filled('ends_at') ? $request->input('ends_at') : null,
        ], $f];
    }

    public function store(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        if (!DiscountResolver::ready()) return response()->json(['ok' => false, 'message' => 'Lancez d\'abord « php artisan migrate ».'], 422);
        list($d) = $this->validated($request);
        $id = DB::table('discount_rules')->insertGetId($d + ['created_by' => Auth::id(), 'created_at' => now(), 'updated_at' => now()]);
        DiscountResolver::forget($d['discount_group_id']);
        return response()->json(['ok' => true, 'id' => $id]);
    }

    public function update(Request $request, $id)
    {
        if (!$this->canManage()) return $this->deny();
        $row = DB::table('discount_rules')->where('id', $id)->first();
        if (!$row) return response()->json(['ok' => false, 'message' => 'Règle introuvable.'], 404);
        list($d) = $this->validated($request);
        DB::table('discount_rules')->where('id', $id)->update($d + ['updated_at' => now()]);
        DiscountResolver::forget($row->discount_group_id); DiscountResolver::forget($d['discount_group_id']);
        return response()->json(['ok' => true]);
    }

    public function destroy($id)
    {
        if (!$this->canManage()) return $this->deny();
        $row = DB::table('discount_rules')->where('id', $id)->first();
        if ($row) { DB::table('discount_rules')->where('id', $id)->delete(); DiscountResolver::forget($row->discount_group_id); }
        return response()->json(['ok' => true]);
    }

    /** Active / désactive une règle sans la supprimer. */
    public function toggle($id)
    {
        if (!$this->canManage()) return $this->deny();
        $row = DB::table('discount_rules')->where('id', $id)->first();
        if (!$row) return response()->json(['ok' => false], 404);
        DB::table('discount_rules')->where('id', $id)->update(['active' => !$row->active, 'updated_at' => now()]);
        DiscountResolver::forget($row->discount_group_id);
        return response()->json(['ok' => true, 'active' => !$row->active]);
    }

    /** Nombre d'articles concernés par des filtres (affiché en direct dans la fenêtre). */
    public function estimate(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $f = DiscountResolver::cleanFilters((array) $request->input('filters', []));
        $res = new DiscountResolver();
        $q = $res->query($f);
        $n = (int) (clone $q)->count('items.id');
        $sample = (clone $q)->orderBy('items.code')->limit(5)->get(['items.code', 'items.name'])->map(function ($i) { return $i->code . ' — ' . $i->name; })->all();
        return response()->json(['count' => $n, 'all' => DiscountResolver::isEmptyFilter($f), 'sample' => $sample, 'summary' => $res->summary($f)]);
    }

    // ───────────────────────── simulateur ─────────────────────────

    private function findCustomer($v)
    {
        $v = trim((string) $v);
        if ($v === '') return null;
        return Customer::with(['discountGroup', 'tvaGroup'])->where('id', (int) $v)->first();
    }

    /** Détail du calcul pour un article et un client (mêmes règles que le portail). */
    public function simulate(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $item = Item::with('discountGroup')->where('code', trim((string) $request->query('code')))->first();
        $cust = $this->findCustomer($request->query('customer_id'));
        if (!$item) return response()->json(['ok' => false, 'message' => 'Article introuvable (saisissez le code exact).']);
        if (!$cust) return response()->json(['ok' => false, 'message' => 'Choisissez un client.']);
        $p = (new B2bPricingService())->price($item, $cust);
        return response()->json(['ok' => true, 'item' => $item->code . ' — ' . $item->name, 'customer' => $cust->name . ($cust->discountGroup ? ' · groupe « ' . $cust->discountGroup->name . ' »' : ' · sans groupe client'),
            'list_ht' => $p['list_ht'], 'rate' => $p['rate'], 'source' => $p['rate_source'], 'net_ht' => $p['net_ht'], 'steps' => $p['steps']]);
    }

    public function customers(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) return response()->json(['results' => []]);
        $l = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
        $rows = Customer::where('name', 'like', $l)->orWhere('code', 'like', $l)->orderBy('name')->limit(12)->get(['id', 'code', 'name']);
        return response()->json(['results' => $rows->map(function ($c) { return ['id' => $c->id, 'text' => ($c->code ? $c->code . ' · ' : '') . $c->name]; })]);
    }

    // ───────────────────────── vente interne ─────────────────────────

    /** Remise % par article pour un client (même résultat que le portail, hors promotion et garde-fou). Appelé par les pages de vente. */
    public function rates(Request $request)
    {
        $cust = $this->findCustomer($request->input('customer_id'));
        $codes = array_slice(array_values(array_unique(array_filter(array_map('strval', (array) $request->input('codes', []))))), 0, 80);
        if (!$cust || !$codes) return response()->json(['rates' => (object) []]);
        $svc = new B2bPricingService();
        $out = [];
        foreach (Item::with('discountGroup')->whereIn('code', $codes)->get() as $it) {
            $d = $svc->discountRate($it, $cust);
            $out[$it->code] = ['rate' => (float) $d['rate'], 'source' => $d['source'], 'rule' => $d['rule'] ? $d['rule']['name'] : null];
        }
        return response()->json(['rates' => (object) $out]);
    }

    /** Fiche article : remise obtenue par chaque groupe client (et chaque profil) pour cet article. */
    public function article(Request $request)
    {
        $item = Item::with('discountGroup')->where('code', trim((string) $request->query('code')))->first();
        if (!$item) return response()->json(['ok' => false, 'message' => 'Article introuvable.'], 404);
        $svc = new B2bPricingService();
        $rows = [];
        foreach (DiscountGroup::forClients()->orderBy('name')->get() as $g) {
            $c = new Customer(['discount_group_id' => $g->id, 'type' => '']);
            $c->setRelation('discountGroup', $g);
            $d = $svc->discountRate($item, $c);
            $rows[] = ['group' => $g->name, 'tier' => $svc->tierFor($c), 'rate' => (float) $d['rate'], 'source' => $d['source'], 'rule' => $d['rule'] ? $d['rule']['name'] : null];
        }
        $base = [];
        foreach (['general' => 'Particulier / général', 'jobber' => 'Jobber', 'professionnel' => 'Professionnel'] as $k => $lab) {
            $g = $item->discountGroup;
            $base[] = ['profile' => $lab, 'rate' => $g ? (float) ($k === 'general' ? $g->discount_rate : ($k === 'jobber' ? $g->discount_rate_jobber : $g->discount_rate_professionnel)) : 0.0];
        }
        return response()->json(['ok' => true, 'code' => $item->code, 'name' => $item->name, 'prix_net' => (bool) $item->prix_net, 'article_group' => optional($item->discountGroup)->name,
            'base' => $base, 'groups' => $rows]);
    }
}
