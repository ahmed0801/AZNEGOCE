<?php

namespace App\Http\Controllers;

use App\Models\PortalOrder;
use App\Models\PortalQuote;
use App\Services\PortalSearchMisses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** « Pilotage portail » : chiffres clés de l'activité des clients sur le portail B2B (ERP). Lecture seule. */
class PortalPilotageController extends Controller
{
    public function index()
    {
        return view('b2b_pilotage');
    }

    public function data(Request $request)
    {
        $days = in_array((int) $request->query('days'), [7, 30, 90, 365], true) ? (int) $request->query('days') : 30;
        $to = now(); $from = now()->subDays($days)->startOfDay();
        $prevFrom = now()->subDays($days * 2)->startOfDay();

        return response()->json([
            'days'      => $days,
            'kpi'       => $this->kpi($from, $prevFrom),
            'series'    => $this->series($from, $days),
            'funnel'    => $this->funnel($from),
            'customers' => $this->topCustomers($from),
            'promos'    => $this->promos(),
            'missing'   => $this->missing($from),
        ]);
    }

    /**
     * Ne garde que les commandes portail qui existent encore côté ERP : une commande validée dont la commande vente a été
     * supprimée ensuite (lien ERP perdu ou erp_error « supprimée ») ne compte plus dans le chiffre d'affaires ni les classements.
     * Une commande sans lien ERP et sans erreur (ex. en attente, ou ancienne) reste comptée.
     */
    private function existing($q, $a = 'portal_orders')
    {
        return $q->whereRaw("(({$a}.erp_document_id IS NULL AND {$a}.erp_error IS NULL) OR EXISTS (SELECT 1 FROM sales_orders so_live WHERE so_live.id = {$a}.erp_document_id) OR {$a}.erp_delivery_note_id IS NOT NULL OR {$a}.erp_invoice_id IS NOT NULL)");
    }

    private function delta($now, $prev)
    {
        if ($prev <= 0) return $now > 0 ? null : 0;       // null = « nouveau » (pas de période précédente comparable)
        return round(($now - $prev) / $prev * 100, 1);
    }

    private function revenue($from, $to = null)
    {
        $q = $this->existing(PortalOrder::where('status', 'validated')->where('portal_orders.created_at', '>=', $from));
        if ($to) $q->where('portal_orders.created_at', '<', $to);
        return [(float) $q->sum('total_ht'), (int) $q->count()];
    }

    private function kpi($from, $prevFrom)
    {
        list($ca, $nOrders) = $this->revenue($from);
        list($caPrev, $nPrev) = $this->revenue($prevFrom, $from);

        $pendingAmt = (float) PortalOrder::where('status', 'pending')->sum('total_ht');
        $pendingN = (int) PortalOrder::where('status', 'pending')->count();

        $totalUsers = (int) DB::table('b2b_users')->where('status', 'active')->count();
        $loggedIn = (int) DB::table('b2b_users')->where('status', 'active')->where('last_login_at', '>=', $from)->count();
        $buying = (int) $this->existing(PortalOrder::where('portal_orders.created_at', '>=', $from)->whereNotIn('status', ['cancelled']))->distinct()->count('customer_id');
        $activeCust = (int) DB::table('b2b_users')->where('status', 'active')->distinct()->count('customer_id');

        // devis : taux d'acceptation = acceptés / devis ayant reçu une réponse (période)
        $answered = PortalQuote::whereNotNull('answered_at')->where('created_at', '>=', $from)->count();
        $accepted = PortalQuote::where('status', 'accepted')->where('created_at', '>=', $from)->count();
        $declined = PortalQuote::where('status', 'declined')->where('created_at', '>=', $from)->count();
        $rows = PortalQuote::whereNotNull('answered_at')->where('created_at', '>=', $from)->orderByDesc('id')->limit(3000)->get(['created_at', 'answered_at']);
        $mins = [];
        foreach ($rows as $r) { $mins[] = max(0, (int) round((strtotime((string) $r->answered_at) - strtotime((string) $r->created_at)) / 60)); }
        sort($mins);
        $avg = $mins ? array_sum($mins) / count($mins) : null;
        $med = $mins ? $mins[(int) floor((count($mins) - 1) / 2)] : null;

        $basket = $nOrders ? $ca / $nOrders : 0;
        $quotesN = PortalQuote::where('created_at', '>=', $from)->count();
        $quotesOpen = PortalQuote::whereIn('status', ['new', 'processing', 'negotiating'])->count();

        return [
            'revenue' => ['value' => round($ca, 2), 'delta' => $this->delta($ca, $caPrev), 'orders' => $nOrders, 'orders_delta' => $this->delta($nOrders, $nPrev), 'basket' => round($basket, 2),
                          'pending' => round($pendingAmt, 2), 'pending_n' => $pendingN],
            'customers' => ['logged' => $loggedIn, 'accounts' => $totalUsers, 'buying' => $buying, 'companies' => $activeCust],
            'quotes' => ['total' => $quotesN, 'answered' => $answered, 'accepted' => $accepted, 'declined' => $declined, 'open' => $quotesOpen,
                         'rate' => $answered ? round($accepted / $answered * 100, 1) : null],
            'response' => ['avg_min' => $avg === null ? null : (int) round($avg), 'median_min' => $med, 'n' => count($mins)],
        ];
    }

    /** CA validé par jour (ou par semaine au-delà de 90 jours) + nombre de commandes. */
    private function series($from, $days)
    {
        $fmt = $days > 90 ? '%x-%v' : '%Y-%m-%d';
        $rows = $this->existing(DB::table('portal_orders')->where('status', 'validated')->where('created_at', '>=', $from))
            ->selectRaw("DATE_FORMAT(created_at, '$fmt') as k, MIN(DATE(created_at)) as d, SUM(total_ht) as ca, COUNT(*) as n")
            ->groupBy(DB::raw("DATE_FORMAT(created_at, '$fmt')"))->orderBy('d')->get();
        $map = [];
        foreach ($rows as $r) { $map[$r->k] = ['d' => $r->d, 'ca' => round((float) $r->ca, 2), 'n' => (int) $r->n]; }
        $out = [];
        if ($days > 90) {
            $cur = $from->copy()->startOfWeek();
            while ($cur->lte(now())) { $k = $cur->format('o-W'); $out[] = ['d' => $cur->toDateString()] + ($map[$k] ?? ['ca' => 0, 'n' => 0]); $cur->addWeek(); }
        } else {
            $cur = $from->copy();
            while ($cur->lte(now())) { $k = $cur->toDateString(); $out[] = ['d' => $k] + ($map[$k] ?? ['ca' => 0, 'n' => 0]); $cur->addDay(); }
        }
        return $out;
    }

    private function funnel($from)
    {
        $rows = DB::table('portal_quotes')->where('created_at', '>=', $from)->selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status')->all();
        $g = function ($k) use ($rows) { return (int) ($rows[$k] ?? 0); };
        return ['received' => array_sum($rows), 'todo' => $g('new') + $g('processing') + $g('negotiating'), 'answered' => $g('answered'), 'accepted' => $g('accepted'),
                'declined' => $g('declined'), 'cancelled' => $g('cancelled')];
    }

    private function topCustomers($from)
    {
        return $this->existing(DB::table('portal_orders as o')->join('customers as c', 'c.id', '=', 'o.customer_id')
            ->where('o.status', 'validated')->where('o.created_at', '>=', $from), 'o')
            ->selectRaw('c.id, c.name, SUM(o.total_ht) as ca, COUNT(*) as n')->groupBy('c.id', 'c.name')->orderByDesc('ca')->limit(6)->get()
            ->map(function ($r) { return ['id' => $r->id, 'name' => $r->name, 'ca' => round((float) $r->ca, 2), 'n' => (int) $r->n]; })->all();
    }

    /** Promotions : quantités vendues au prix promo (cumul depuis la création) et progression du plafond. */
    private function promos()
    {
        if (!Schema::hasTable('portal_promotions')) return [];
        $rows = DB::table('portal_promotions as p')
            ->leftJoin('portal_promotion_items as i', 'i.promotion_id', '=', 'p.id')
            ->selectRaw('p.id, p.name, p.active, p.starts_at, p.ends_at, COUNT(i.id) as items, COALESCE(SUM(i.sold_qty),0) as sold, COALESCE(SUM(i.max_qty),0) as cap, SUM(CASE WHEN i.max_qty IS NULL THEN 1 ELSE 0 END) as uncapped')
            ->groupBy('p.id', 'p.name', 'p.active', 'p.starts_at', 'p.ends_at')->orderByDesc('sold')->orderByDesc('p.id')->limit(8)->get();
        $now = now()->toDateTimeString();
        $out = [];
        foreach ($rows as $r) {
            $state = !$r->active ? 'off' : ($r->starts_at > $now ? 'soon' : ($r->ends_at < $now ? 'ended' : 'live'));
            $top = DB::table('portal_promotion_items as i')->join('items as it', 'it.id', '=', 'i.item_id')->where('i.promotion_id', $r->id)->where('i.sold_qty', '>', 0)
                ->orderByDesc('i.sold_qty')->limit(3)->get(['it.code', 'it.name', 'i.sold_qty']);
            $out[] = ['id' => $r->id, 'name' => $r->name, 'state' => $state, 'items' => (int) $r->items, 'sold' => (int) $r->sold,
                      'cap' => ((int) $r->uncapped === 0 && (int) $r->cap > 0) ? (int) $r->cap : null, 'ends' => date('d/m/Y', strtotime($r->ends_at)),
                      'top' => $top->map(function ($t) { return ['code' => $t->code, 'name' => $t->name, 'qty' => (int) $t->sold_qty]; })->all()];
        }
        return $out;
    }

    /** Pièces demandées mais introuvables : recherches sans résultat + lignes de devis libres (hors catalogue) ou déclarées indisponibles. */
    private function missing($from)
    {
        $map = [];
        $add = function ($label, $norm, $src, $qty, $cust, $at) use (&$map) {
            if ($norm === '') return;
            if (!isset($map[$norm])) $map[$norm] = ['label' => $label, 'n' => 0, 'qty' => 0, 'customers' => [], 'last' => null, 'src' => []];
            $m = &$map[$norm];
            $m['n']++; $m['qty'] += $qty; if ($cust) $m['customers'][$cust] = 1; $m['src'][$src] = 1;
            if (!$m['last'] || $at > $m['last']) $m['last'] = $at;
            unset($m);
        };
        if (Schema::hasTable('portal_search_misses')) {
            foreach (DB::table('portal_search_misses')->where('created_at', '>=', $from)->orderByDesc('id')->limit(4000)->get() as $r) {
                $add($r->term, $r->norm, 'search', 0, $r->customer_id, $r->created_at);
            }
        }
        $lines = DB::table('portal_quote_lines as l')->join('portal_quotes as q', 'q.id', '=', 'l.quote_id')->where('q.created_at', '>=', $from)
            ->where(function ($w) { $w->whereNull('l.item_id')->orWhere('l.availability', 'unavailable'); })
            ->orderByDesc('l.id')->limit(4000)->get(['l.reference', 'l.designation', 'l.qty', 'l.item_id', 'l.availability', 'q.customer_id', 'q.created_at']);
        foreach ($lines as $l) {
            $label = trim($l->reference ?: $l->designation);
            $add($label, PortalSearchMisses::norm($label), $l->availability === 'unavailable' ? 'unavailable' : 'quote', (int) $l->qty, $l->customer_id, (string) $l->created_at);
        }
        uasort($map, function ($a, $b) { return [count($b['customers']), $b['n']] <=> [count($a['customers']), $a['n']]; });
        $out = [];
        foreach (array_slice($map, 0, 40, true) as $m) {
            $out[] = ['label' => $m['label'], 'asks' => $m['n'], 'qty' => $m['qty'], 'customers' => count($m['customers']), 'last' => $m['last'] ? date('d/m/Y', strtotime($m['last'])) : '',
                      'src' => array_keys($m['src'])];
        }
        return $out;
    }

    /** Export CSV de la liste « introuvables » (pour l'achat). */
    public function exportMissing(Request $request)
    {
        $days = in_array((int) $request->query('days'), [7, 30, 90, 365], true) ? (int) $request->query('days') : 30;
        $rows = $this->missing(now()->subDays($days)->startOfDay());
        $csv = "\xEF\xBB\xBF" . "Pièce demandée;Demandes;Clients différents;Quantité en devis;Dernière demande;Origine\r\n";
        $src = ['search' => 'recherche', 'quote' => 'devis hors catalogue', 'unavailable' => 'indisponible'];
        foreach ($rows as $r) {
            $csv .= '"' . str_replace('"', '""', $r['label']) . '";' . $r['asks'] . ';' . $r['customers'] . ';' . $r['qty'] . ';' . $r['last'] . ';"' . implode(', ', array_map(function ($k) use ($src) { return $src[$k]; }, $r['src'])) . "\"\r\n";
        }
        return response($csv, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="pieces-introuvables-' . $days . 'j.csv"']);
    }
}
