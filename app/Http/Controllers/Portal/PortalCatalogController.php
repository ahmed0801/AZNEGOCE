<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Services\PortalCartService;
use App\Services\PortalCatalogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalCatalogController extends Controller
{
    private function ctx(Request $r)
    {
        $user = $r->attributes->get('portal_user');
        return [
            'pUser' => $user,
            'customer' => $user->customer,
            'cs' => $r->attributes->get('portal_customer_settings'),
            's' => $r->attributes->get('portal_settings'),
        ];
    }

    /** Temps passé côté serveur (visible dans l'onglet Réseau du navigateur : X-Server-Ms) pour distinguer serveur lent / réseau lent. */
    private function ms()
    {
        return defined('LARAVEL_START') ? (string) round((microtime(true) - LARAVEL_START) * 1000) : '';
    }

    private function service(array $c)
    {
        return (new PortalCatalogService($c['s']))->forUser($c['customer']->id, $c['pUser']->id);
    }

    private function ids($v)
    {
        $out = [];
        foreach ((array) $v as $x) { if (is_scalar($x) && $x !== '' && strlen((string) $x) <= 40) $out[] = (string) $x; }
        return array_slice(array_values(array_unique($out)), 0, 30);
    }

    private function filtersFrom(Request $request)
    {
        return [
            'q'        => mb_substr(trim((string) $request->query('q', '')), 0, 120),
            'brand'    => $this->ids($request->query('brand', [])),
            'category' => $this->ids($request->query('category', [])),
            'sub'      => $this->ids($request->query('sub', [])),
            'ref'      => mb_substr(trim((string) $request->query('ref', '')), 0, 60),
            'refm'     => $request->query('refm') === 'contains' ? 'contains' : 'starts',
            'desc'     => mb_substr(trim((string) $request->query('desc', '')), 0, 120),
            'descm'    => $request->query('descm') === 'starts' ? 'starts' : 'contains',
            'top'      => max(0, min(200, (int) $request->query('top', 0))),
            'stock'    => $request->boolean('stock'),
            'fav'      => $request->boolean('fav'),
            'sort'     => in_array($request->query('sort'), ['price_asc', 'price_desc', 'stock', 'ref'], true) ? $request->query('sort') : 'relevance',
        ];
    }

    public function index(Request $request)
    {
        $c = $this->ctx($request);
        $svc = $this->service($c);

        // compteurs de filtres (marques / familles) : appel séparé, déclenché par la page APRÈS l'affichage des résultats
        if ($request->boolean('facets')) {
            $filters = $this->filtersFrom($request);
            try {
                $data = $c + ['filters' => $filters, 'favCount' => DB::table('portal_favorites')->where('customer_id', $c['customer']->id)->count(), 'facets' => $svc->facetsFor($filters)];
                return response()->json(['facets' => view('portal._facets', $data)->render()])->header('X-Server-Ms', $this->ms());
            } catch (\Throwable $e) {
                \Log::error('Portail facettes : ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
                return response()->json(['facets' => null, 'error' => true])->header('X-Server-Ms', $this->ms());
            }
        }

        $filters = $this->filtersFrom($request);
        $all = $request->boolean('all');
        $browse = !$all && $filters['q'] === '' && !$filters['brand'] && !$filters['category'] && !$filters['sub'] && !$filters['stock'] && !$filters['fav'] && !PortalCatalogService::hasShortcut($filters);

        $data = $c + ['filters' => $filters, 'browse' => $browse, 'options' => $svc->filterOptions(), 'featured' => $svc->featuredBrands()];

        if ($browse) {
            $favRows = $svc->rows(
                \App\Models\Item::query()->select('items.*', DB::raw(\App\Services\PortalCatalogService::stockSql() . ' AS stock_qty'))
                    ->where('items.is_active', 1)->with(['brand', 'category', 'unit', 'discountGroup'])
                    ->whereIn('items.id', function ($s) use ($c) { $s->select('item_id')->from('portal_favorites')->where('customer_id', $c['customer']->id); })
                    ->orderBy('items.code')->limit(6)->get(),
                $c['customer'], $c['cs']);
            $data += ['reRows' => $this->reorderRows($svc, $c)];
            $data += ['dash' => (new \App\Services\PortalDashboardService())->build($c['customer'], $c['cs'])];
            $data += ['vehicles' => $this->vehicles($c['customer'])];
            $data += ['pager' => null, 'equiv' => [], 'facets' => ['brands' => [], 'categories' => [], 'subs' => []], 'approx' => false, 'favRows' => $favRows];
        } else {
            $res = $svc->search($c['customer'], $c['cs'], $filters, max(1, (int) $request->query('page', 1)));
            $res['pager']->appends($request->query());
            // recherche libre sans aucun résultat : on garde la trace (pièces demandées mais introuvables, vue « Pilotage » de l'ERP)
            try {
                if ($filters['q'] !== '' && !$filters['brand'] && !$filters['category'] && !$filters['sub'] && !$filters['stock'] && !$filters['fav'] && (int) $request->query('page', 1) <= 1 && $res['pager']->total() === 0) {
                    \App\Services\PortalSearchMisses::log($c['customer']->id, $c['pUser']->id, $filters['q']);
                }
            } catch (\Throwable $e) { }
            $data += $res + ['favRows' => []];
        }

        $cart = (new PortalCartService($c['s'], $c['pUser'], $c['customer'], $c['cs']))->summary();
        $favCount = DB::table('portal_favorites')->where('customer_id', $c['customer']->id)->count();
        $data += ['cart' => $cart, 'favCount' => $favCount];

        if ($request->ajax() || $request->boolean('partial')) {
            return response()->json([
                'browse'  => $browse,
                'results' => view('portal._results', $data)->render(),
                // ancienne page (sans « deferfacets ») : on garde le comportement d'origine, les filtres arrivent avec les résultats
                'facets'  => ($browse || $request->boolean('deferfacets')) ? '' : view('portal._facets', $data + ['facets' => $svc->facetsFor($filters)])->render(),
                'total'   => $browse ? null : $data['pager']->total(),
                'capped'  => $browse ? false : !empty($data['capped']),
            ])->header('X-Server-Ms', $this->ms());
        }
        return view('portal.catalog', $data);
    }

    /** Page « Familles et marques » : toutes les familles / sous-familles et les marques, avec leurs compteurs (cache). Chargée seulement à la demande. */
    public function families(Request $request)
    {
        $c = $this->ctx($request);
        $options = $this->service($c)->filterOptions();
        return view('portal.families', ['s' => $c['s'], 'pUser' => $c['pUser'], 'customer' => $c['customer'], 'cs' => $c['cs'], 'options' => $options]);
    }

    /** « Commandez à nouveau » : les articles que CE client a le plus commandés sur le portail (hors favoris déjà affichés). Léger, jamais bloquant. */
    private function reorderRows($svc, array $c)
    {
        try {
            $cid = $c['customer']->id;
            $favIds = DB::table('portal_favorites')->where('customer_id', $cid)->pluck('item_id')->all();
            $q = DB::table('portal_order_lines as l')->join('portal_orders as o', 'o.id', '=', 'l.order_id')
                ->where('o.customer_id', $cid)->whereNotIn('o.status', ['refused', 'cancelled'])
                ->selectRaw('l.item_id, SUM(l.qty) AS q, MAX(o.id) AS last_id')->groupBy('l.item_id')
                ->orderByDesc('q')->orderByDesc('last_id')->limit(14);
            if ($favIds) $q->whereNotIn('l.item_id', $favIds);
            $ids = $q->pluck('item_id')->all();
            if (!$ids) return [];
            $items = \App\Models\Item::query()->select('items.*', DB::raw(\App\Services\PortalCatalogService::stockSql() . ' AS stock_qty'))
                ->where('items.is_active', 1)->with(['brand', 'category', 'unit', 'discountGroup'])->whereIn('items.id', $ids)->get();
            $pos = array_flip($ids);
            $items = $items->sortBy(function ($i) use ($pos) { return $pos[$i->id]; })->take(6)->values();
            return $svc->rows($items, $c['customer'], $c['cs']);
        } catch (\Throwable $e) { return []; }
    }

    /** Véhicules du client (les plus récents) + nombre de devis par véhicule, pour l'accueil. Jamais bloquant. */
    private function vehicles($customer)
    {
        try {
            $list = $customer->vehicles()->orderByDesc('id')->limit(10)->get();
            if ($list->isEmpty()) return [];
            $n = DB::table('portal_quotes')->where('customer_id', $customer->id)->whereIn('vehicle_id', $list->pluck('id')->all())->selectRaw('vehicle_id, COUNT(*) as n')->groupBy('vehicle_id')->pluck('n', 'vehicle_id')->all();
            return $list->map(function ($v) use ($n) {
                return ['id' => $v->id, 'plate' => \App\Services\PlateLookup::pretty((string) $v->license_plate), 'brand' => (string) $v->brand_name, 'model' => (string) $v->model_name, 'engine' => (string) $v->engine_description, 'quotes' => (int) ($n[$v->id] ?? 0)];
            })->all();
        } catch (\Throwable $e) { return []; }
    }

    public function suggest(Request $request)
    {
        $c = $this->ctx($request);
        return response()->json($this->service($c)->suggest(mb_substr((string) $request->query('q', ''), 0, 120), $c['customer'], $c['cs']))->header('X-Server-Ms', $this->ms());
    }

    /** Fiche article (tiroir). */
    public function item(Request $request, $itemId)
    {
        $c = $this->ctx($request);
        $r = $this->service($c)->detail((int) $itemId, $c['customer'], $c['cs']);
        abort_unless($r, 404);
        if ($request->query('dbg') && config('app.debug')) {   // diagnostic temporaire (local uniquement) : /portail/article/ID?dbg=1
            $it = \App\Models\Item::find((int) $itemId); $pr = new \App\Services\B2bPricingService();
            return response()->json(['now' => now()->toDateTimeString(), 'tz' => config('app.timezone'), 'customer_id' => $c['customer']->id, 'group' => $c['customer']->discount_group_id,
                'row_price' => $r['price'], 'steps' => $pr->price($it, $c['customer'])['steps'], 'promoFor' => $pr->promoFor($it, $c['customer'], round((float) $it->sale_price, 2)),
                'active_rows' => \DB::table('portal_promotion_items as pi')->join('portal_promotions as p', 'p.id', '=', 'pi.promotion_id')->where('pi.item_id', (int) $itemId)->get(['p.id', 'p.name', 'p.active', 'p.starts_at', 'p.ends_at', 'p.audience', 'pi.mode', 'pi.promo_price', 'pi.max_qty', 'pi.sold_qty'])], 200, [], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }
        $cart = (new PortalCartService($c['s'], $c['pUser'], $c['customer'], $c['cs']))->orderBlock();
        return view('portal._drawer_item', $c + ['r' => $r, 'canBuy' => !$cart]);
    }

    public function equivalents(Request $request, $itemId)
    {
        $c = $this->ctx($request);
        $cart = (new PortalCartService($c['s'], $c['pUser'], $c['customer'], $c['cs']))->orderBlock();
        return view('portal._equivalents', $c + ['canBuy' => !$cart, 'rows' => $this->service($c)->equivalentsOf((int) $itemId, $c['customer'], $c['cs'])]);
    }
}
