<?php

namespace App\Services;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Chiffres du tableau de bord. Toutes les requêtes sont des agrégats (pas de chargement de modèles)
 * et le résultat complet est mis en cache 60 secondes : le dashboard reste rapide même à plusieurs utilisateurs.
 */
class DashboardStats
{
    const TTL = 60;
    const BL_STATUS = ['Expédié', 'en_cours'];

    public static function get($period = 30, $force = false)
    {
        $period = in_array((int) $period, [7, 30, 90], true) ? (int) $period : 30;
        $key = 'dashboard:stats:v1:' . $period . ':' . Carbon::today()->format('Ymd');
        if ($force) {
            Cache::forget($key);
        }
        return Cache::remember($key, self::TTL, function () use ($period) {
            return self::compute($period);
        });
    }

    /** Nombre de BL non facturés d'avant le mois en cours (cloche de la barre du haut). */
    public static function lateDeliveries()
    {
        return (int) Cache::remember('dashboard:late:v1', self::TTL, function () {
            try {
                return DB::table('delivery_notes')
                    ->whereIn('status', ['en_cours', 'Expédié'])
                    ->where(function ($q) { $q->whereNull('invoiced')->orWhere('invoiced', 0); })
                    ->where('delivery_date', '<', Carbon::now()->startOfMonth())
                    ->count();
            } catch (\Throwable $e) {
                return 0;
            }
        });
    }

    private static function safe($label, $default, \Closure $fn)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            Log::warning('Dashboard « ' . $label . ' » indisponible : ' . $e->getMessage());
            return $default;
        }
    }

    private static function compute($period)
    {
        $today = Carbon::today();
        $s = ['period' => $period, 'generated_at' => Carbon::now()->format('H:i')];

        /* ───────────── CA : une seule requête par jour, tout le reste se déduit en PHP ───────────── */
        $s['sales'] = self::safe('CA', [], function () use ($today, $period) {
            $monthStart = $today->copy()->startOfMonth();
            $prevStart = $today->copy()->subMonthNoOverflow()->startOfMonth();
            $from = $prevStart->copy();
            $minus = $today->copy()->subDays(2 * $period - 1);
            if ($minus->lt($from)) { $from = $minus; }

            $bl = DB::table('delivery_notes')->whereIn('status', self::BL_STATUS)->where('delivery_date', '>=', $from->format('Y-m-d 00:00:00'))
                ->groupBy(DB::raw('DATE(delivery_date)'))->get([DB::raw('DATE(delivery_date) as d'), DB::raw('SUM(total_ttc) as t')])->pluck('t', 'd')->all();
            $ret = DB::table('sales_returns')->where('return_date', '>=', $from->format('Y-m-d 00:00:00'))
                ->groupBy(DB::raw('DATE(return_date)'))->get([DB::raw('DATE(return_date) as d'), DB::raw('SUM(total_ttc) as t')])->pluck('t', 'd')->all();
            $net = function ($d) use ($bl, $ret) {
                return (float) (isset($bl[$d]) ? $bl[$d] : 0) - (float) (isset($ret[$d]) ? $ret[$d] : 0);
            };
            $sum = function (Carbon $a, Carbon $b) use ($net) {
                $t = 0.0; $c = $a->copy();
                while ($c->lte($b)) { $t += $net($c->format('Y-m-d')); $c->addDay(); }
                return $t;
            };
            $prevEnd = $prevStart->copy()->addDays($today->day - 1);
            if ($prevEnd->gt($prevStart->copy()->endOfMonth())) { $prevEnd = $prevStart->copy()->endOfMonth(); }

            $labels = []; $cur = []; $prev = [];
            for ($i = $period - 1; $i >= 0; $i--) {
                $d = $today->copy()->subDays($i);
                $labels[] = $d->format('d/m');
                $cur[] = round($net($d->format('Y-m-d')), 2);
                $prev[] = round($net($d->copy()->subDays($period)->format('Y-m-d')), 2);
            }
            return [
                'today' => $net($today->format('Y-m-d')),
                'yesterday' => $net($today->copy()->subDay()->format('Y-m-d')),
                'month' => $sum($monthStart, $today),
                'prev_month' => $sum($prevStart, $prevEnd),
                'labels' => $labels, 'cur' => $cur, 'prev' => $prev,
                'cur_total' => array_sum($cur), 'prev_total' => array_sum($prev),
            ];
        });

        /* ───────────── Marge du mois (lignes de BL avec prix d'achat connu, comme la « Smart View ») ───────────── */
        $s['margin'] = self::safe('marge', null, function () use ($today) {
            $r = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')
                ->whereIn('d.status', self::BL_STATUS)->where('d.delivery_date', '>=', $today->copy()->startOfMonth()->format('Y-m-d 00:00:00'))
                ->where('l.unit_coast', '>', 0)
                ->selectRaw('COALESCE(SUM(l.total_ligne_ht),0) as ca, COALESCE(SUM(l.delivered_quantity * l.unit_coast * (1 - COALESCE(l.discount_coast,0)/100)),0) as cost')->first();
            $ca = (float) $r->ca; $cost = (float) $r->cost;
            return ['amount' => $ca - $cost, 'rate' => $cost > 0 ? round((($ca - $cost) / $cost) * 100, 1) : null];
        });

        /* ───────────── Argent : encaissé du jour + créances ───────────── */
        $s['cash'] = self::safe('encaissements', ['total' => 0, 'n' => 0, 'modes' => []], function () use ($today) {
            $rows = DB::table('payments')->where('payable_type', Invoice::class)
                ->where('payment_date', '>=', $today->format('Y-m-d'))->where('payment_date', '<', $today->copy()->addDay()->format('Y-m-d'))
                ->groupBy('payment_mode')->orderByDesc(DB::raw('SUM(amount)'))
                ->get(['payment_mode', DB::raw('SUM(amount) as t'), DB::raw('COUNT(*) as n')]);
            $modes = [];
            foreach ($rows as $r) { $modes[] = ['mode' => $r->payment_mode ?: '—', 'total' => (float) $r->t, 'n' => (int) $r->n]; }
            return ['total' => array_sum(array_column($modes, 'total')), 'n' => array_sum(array_column($modes, 'n')), 'modes' => $modes];
        });

        $restSql = "SELECT i.id, i.customer_id, i.due_date, i.total_ttc - COALESCE((SELECT SUM(p.amount) FROM payments p WHERE p.payable_type = ? AND p.payable_id = i.id), 0) AS rest
                    FROM invoices i WHERE i.status = 'validée' AND i.paid = 0";
        $s['debt'] = self::safe('créances', ['n' => 0, 'rest' => 0, 'late_n' => 0, 'late_rest' => 0, 'top' => []], function () use ($restSql, $today) {
            $t = DB::selectOne("SELECT COUNT(*) AS n, COALESCE(SUM(t.rest),0) AS rest,
                    COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND t.due_date < ? THEN 1 ELSE 0 END),0) AS late_n,
                    COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND t.due_date < ? THEN t.rest ELSE 0 END),0) AS late_rest
                FROM ($restSql) t WHERE t.rest > 0.009", [$today->format('Y-m-d'), $today->format('Y-m-d'), Invoice::class]);
            $top = DB::select("SELECT t.customer_id, c.name, COUNT(*) AS n, SUM(t.rest) AS rest,
                    SUM(CASE WHEN t.due_date IS NOT NULL AND t.due_date < ? THEN t.rest ELSE 0 END) AS late_rest
                FROM ($restSql) t LEFT JOIN customers c ON c.id = t.customer_id WHERE t.rest > 0.009
                GROUP BY t.customer_id, c.name ORDER BY SUM(t.rest) DESC LIMIT 5", [$today->format('Y-m-d'), Invoice::class]);
            $list = [];
            foreach ($top as $r) { $list[] = ['id' => $r->customer_id, 'name' => $r->name ?: 'Client inconnu', 'n' => (int) $r->n, 'rest' => (float) $r->rest, 'late' => (float) $r->late_rest]; }
            return ['n' => (int) $t->n, 'rest' => (float) $t->rest, 'late_n' => (int) $t->late_n, 'late_rest' => (float) $t->late_rest, 'top' => $list];
        });

        /* Vieillissement des créances : montants par ancienneté d'échéance (bloc séparé : s'il échoue, seule la barre disparaît) */
        $s['aging'] = self::safe('vieillissement', null, function () use ($restSql, $today) {
            $d = $today->format('Y-m-d');
            $r = DB::selectOne("SELECT
                COALESCE(SUM(CASE WHEN t.due_date IS NULL OR DATEDIFF(?, t.due_date) <= 0 THEN t.rest ELSE 0 END),0) AS b0,
                COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND DATEDIFF(?, t.due_date) BETWEEN 1 AND 30 THEN t.rest ELSE 0 END),0) AS b30,
                COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND DATEDIFF(?, t.due_date) BETWEEN 31 AND 60 THEN t.rest ELSE 0 END),0) AS b60,
                COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND DATEDIFF(?, t.due_date) BETWEEN 61 AND 90 THEN t.rest ELSE 0 END),0) AS b90,
                COALESCE(SUM(CASE WHEN t.due_date IS NOT NULL AND DATEDIFF(?, t.due_date) > 90 THEN t.rest ELSE 0 END),0) AS b90p
                FROM ($restSql) t WHERE t.rest > 0.009", [$d, $d, $d, $d, $d, Invoice::class]);
            return ['b0' => (float) $r->b0, 'b30' => (float) $r->b30, 'b60' => (float) $r->b60, 'b90' => (float) $r->b90, 'b90p' => (float) $r->b90p];
        });

        /* ───────────── À faire maintenant : seulement des COUNT regroupés ───────────── */
        $todo = [];
        $todo['dn'] = self::safe('BL', null, function () {
            $r = DB::table('delivery_notes')->whereIn('status', ['en_cours', 'expédié'])->selectRaw("
                COALESCE(SUM(CASE WHEN status = 'en_cours' THEN 1 ELSE 0 END),0) AS prog,
                COALESCE(SUM(CASE WHEN status = 'expédié' AND (invoiced IS NULL OR invoiced = 0) THEN 1 ELSE 0 END),0) AS toinv_n,
                COALESCE(SUM(CASE WHEN status = 'expédié' AND (invoiced IS NULL OR invoiced = 0) THEN total_ttc ELSE 0 END),0) AS toinv_ttc")->first();
            return ['prog' => (int) $r->prog, 'toinv_n' => (int) $r->toinv_n, 'toinv_ttc' => (float) $r->toinv_ttc];
        });
        $todo['draft_invoices'] = self::safe('factures brouillon', 0, function () { return (int) DB::table('invoices')->where('status', 'brouillon')->count(); });
        $todo['orders'] = self::safe('commandes', null, function () {
            $r = DB::table('sales_orders')->whereIn('status', ['Devis', 'brouillon'])->selectRaw("
                COALESCE(SUM(CASE WHEN numdoc LIKE 'D%' THEN 1 ELSE 0 END),0) AS devis,
                COALESCE(SUM(CASE WHEN numdoc NOT LIKE 'D%' AND status = 'brouillon' THEN 1 ELSE 0 END),0) AS drafts")->first();
            return ['devis' => (int) $r->devis, 'drafts' => (int) $r->drafts];
        });
        $todo['notes'] = self::safe('avoirs', 0, function () { return (int) DB::table('sales_notes')->where('status', 'validée')->where('paid', 0)->count(); });
        $todo['returns'] = self::safe('retours', 0, function () { return (int) DB::table('sales_returns')->where('invoiced', 0)->count(); });
        $todo['portal_orders'] = self::safe('commandes portail', 0, function () { return (int) \App\Models\PortalOrder::where('status', 'pending')->count(); });
        $todo['portal_quotes'] = self::safe('devis portail', 0, function () { return (int) \App\Models\PortalQuote::whereIn('status', ['new', 'processing', 'negotiating', 'accepted'])->count(); });
        $s['todo'] = $todo;

        /* ───────────── Tops sur la période choisie ───────────── */
        $since = $today->copy()->subDays($period - 1)->format('Y-m-d 00:00:00');
        $s['top_articles'] = self::safe('top articles', [], function () use ($since) {
            return DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')
                ->leftJoin('items as it', 'it.code', '=', 'l.article_code')
                ->whereIn('d.status', self::BL_STATUS)->where('d.delivery_date', '>=', $since)
                ->groupBy('l.article_code', 'it.name')->orderByDesc(DB::raw('SUM(l.delivered_quantity)'))->limit(5)
                ->get(['l.article_code as code', 'it.name as name', DB::raw('SUM(l.delivered_quantity) as qty')])
                ->map(function ($r) { return ['code' => $r->code, 'name' => $r->name, 'qty' => (float) $r->qty]; })->all();
        });
        $s['top_clients'] = self::safe('top clients', [], function () use ($since) {
            return DB::table('delivery_notes as d')->leftJoin('customers as c', 'c.code', '=', 'd.numclient')
                ->whereIn('d.status', self::BL_STATUS)->where('d.delivery_date', '>=', $since)
                ->groupBy('d.numclient', 'c.name')->orderByDesc(DB::raw('SUM(d.total_ttc)'))->limit(5)
                ->get(['d.numclient as code', 'c.name as name', DB::raw('SUM(d.total_ttc) as total'), DB::raw('COUNT(*) as n')])
                ->map(function ($r) { return ['code' => $r->code, 'name' => $r->name ?: $r->code, 'total' => (float) $r->total, 'n' => (int) $r->n]; })->all();
        });

        /* ───────────── Activité récente + nouveaux clients ───────────── */
        $s['recent_invoices'] = self::safe('factures récentes', [], function () {
            return DB::table('invoices as i')->leftJoin('customers as c', 'c.id', '=', 'i.customer_id')->orderByDesc('i.id')->limit(6)
                ->get(['i.id', 'i.numdoc', 'i.status', 'i.paid', 'i.total_ttc', 'i.created_at', 'c.name as customer'])
                ->map(function ($r) { return (array) $r; })->all();
        });
        $s['recent_bl'] = self::safe('BL récents', [], function () {
            return DB::table('delivery_notes as d')->leftJoin('customers as c', 'c.code', '=', 'd.numclient')->orderByDesc('d.id')->limit(6)
                ->get(['d.id', 'd.numdoc', 'd.status', 'd.invoiced', 'd.total_ttc', 'd.created_at', 'c.name as customer'])
                ->map(function ($r) { return (array) $r; })->all();
        });
        $s['new_customers'] = self::safe('nouveaux clients', 0, function () use ($today) {
            return (int) DB::table('customers')->where('created_at', '>=', $today->copy()->startOfMonth()->format('Y-m-d 00:00:00'))->count();
        });

        return $s;
    }
}
