<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Radar : repère ce qui demande une action (clients à relancer, stock dormant, marges faibles, devis sans suite,
 * impayés, ruptures prévisibles). Calcul SQL uniquement (aucun appel IA), mémorisé dans radar_snapshots.
 */
class RadarService
{
    const CANCELLED = ['annulé', 'Annulé', 'annule', 'annulée', 'cancelled'];
    const SOLD = ['Expédié', 'expédié', 'en_cours', 'livré'];
    const FINANCE = ['admin', 'master', 'comptable'];

    private function cfg($k) { return config('radar.' . $k); }
    private function n($v, $d = 2) { return $v === null ? null : round((float) $v, $d); }
    private function costNet() { return '(items.cost_price * (1 - COALESCE(items.remise_achat, 0) / 100))'; }

    /** Sections visibles par rôle. */
    public static function sectionsFor($role)
    {
        $all = ['relance' => 'Clients à relancer', 'ruptures' => 'Ruptures prévisibles', 'devis' => 'Devis sans suite', 'impayes' => 'Impayés en retard', 'marge' => 'Marge faible', 'dormant' => 'Stock dormant'];
        if (in_array($role, self::FINANCE, true)) return $all;
        if ($role === 'vendeur') return array_intersect_key($all, array_flip(['relance', 'ruptures', 'devis', 'dormant']));
        if ($role === 'preparateur') return array_intersect_key($all, array_flip(['ruptures', 'dormant']));
        return [];
    }

    public function snapshot($forceBuild = false)
    {
        $row = null;
        try { $row = DB::table('radar_snapshots')->orderByDesc('id')->first(); } catch (\Throwable $e) { return null; }
        $stale = !$row || !$row->built_at || Carbon::parse($row->built_at)->lt(Carbon::now()->subHours((int) $this->cfg('stale_hours')));
        if ($forceBuild || $stale) { $this->build(); $row = DB::table('radar_snapshots')->orderByDesc('id')->first(); }
        if (!$row) return null;
        $p = json_decode($row->payload, true);
        return is_array($p) ? $p + ['built_at' => $row->built_at] : null;
    }

    /** Dernier calcul tel quel (sans jamais lancer de calcul). */
    public function peek()
    {
        try { $row = DB::table('radar_snapshots')->orderByDesc('id')->first(); } catch (\Throwable $e) { return null; }
        if (!$row) return null;
        $p = json_decode($row->payload, true);
        return is_array($p) ? $p + ['built_at' => $row->built_at] : null;
    }

    public function build()
    {
        @set_time_limit(240);
        $t0 = microtime(true); $out = ['sections' => []];
        foreach (['relance', 'ruptures', 'devis', 'impayes', 'marge', 'dormant'] as $k) {
            try { $out['sections'][$k] = $this->{'sec' . ucfirst($k)}(); }
            catch (\Throwable $e) { \Log::error('[radar] ' . $k . ' : ' . $e->getMessage()); $out['sections'][$k] = ['count' => 0, 'rows' => [], 'error' => 'Calcul impossible : ' . mb_substr($e->getMessage(), 0, 120)]; }
        }
        $ms = (int) ((microtime(true) - $t0) * 1000);
        $id = DB::table('radar_snapshots')->insertGetId(['payload' => json_encode($out, JSON_UNESCAPED_UNICODE | JSON_PARTIAL_OUTPUT_ON_ERROR), 'built_at' => Carbon::now(), 'took_ms' => $ms, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
        DB::table('radar_snapshots')->where('id', '<', $id - 6)->delete();   // on ne garde que les derniers calculs
        return $out;
    }

    private function sales($from) { return function ($q) use ($from) { $q->where('d.delivery_date', '>=', $from)->whereNotIn('d.status', self::CANCELLED); }; }

    private function secRelance()
    {
        $cut = Carbon::now()->subDays((int) $this->cfg('inactive_days'))->startOfDay();
        $q = DB::table('delivery_notes as d')->leftJoin('customers as c', 'c.code', '=', 'd.numclient')->whereIn('d.status', self::SOLD)
            ->where('d.delivery_date', '>=', Carbon::now()->subMonths(18)->toDateString())->whereNotNull('d.numclient')
            ->groupBy('d.numclient')->havingRaw('MAX(d.delivery_date) < ?', [$cut->format('Y-m-d H:i:s')])->havingRaw('COUNT(*) >= ?', [(int) $this->cfg('inactive_min_bl')]);
        $rows = (clone $q)->selectRaw('d.numclient as code, MAX(c.name) as name, MAX(c.phone1) as tel, MAX(c.city) as city, COUNT(*) as bl, MAX(d.delivery_date) as last_date, SUM(d.total_ht) as ca')
            ->orderByRaw('SUM(d.total_ht) DESC')->limit((int) $this->cfg('limit'))->get();
        $count = DB::query()->fromSub((clone $q)->selectRaw('d.numclient'), 'x')->count();
        $today = Carbon::now()->startOfDay();
        return ['count' => (int) $count, 'rows' => $rows->map(function ($r) use ($today) {
            return ['code' => $r->code, 'name' => $r->name, 'tel' => $r->tel, 'city' => $r->city, 'bl' => (int) $r->bl, 'last' => substr((string) $r->last_date, 0, 10), 'days' => $today->diffInDays(Carbon::parse($r->last_date)->startOfDay()), 'ca' => $this->n($r->ca)];
        })->all()];
    }

    private function secRuptures()
    {
        $from = Carbon::now()->subDays(90)->toDateString(); $days = (int) $this->cfg('stockout_days');
        $sold = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('d.delivery_date', '>=', $from)->whereNotIn('d.status', self::CANCELLED)
            ->groupBy('l.article_code')->havingRaw('SUM(l.delivered_quantity) >= 3')->selectRaw('l.article_code as code, SUM(l.delivered_quantity) as sold');
        $stock = DB::table('stocks')->groupBy('item_id')->selectRaw('item_id, SUM(quantity) as qty');
        $q = DB::table('items')->joinSub($sold, 's', 's.code', '=', 'items.code')->joinSub($stock, 'st', 'st.item_id', '=', 'items.id')
            ->where('items.is_active', 1)->where('st.qty', '>', 0)->whereRaw('st.qty / (s.sold / 90) < ?', [$days]);
        $count = (clone $q)->count();
        $rows = $q->selectRaw('items.code, items.name, st.qty as stock, s.sold as sold, ROUND(st.qty / (s.sold / 90), 1) as days_left')->orderByRaw('st.qty / (s.sold / 90)')->limit((int) $this->cfg('limit'))->get();
        $eq = (new EquivalentService())->counts($rows->pluck('code')->all());
        return ['count' => (int) $count, 'rows' => $rows->map(function ($r) use ($eq) {
            return ['code' => $r->code, 'name' => $r->name, 'stock' => $this->n($r->stock), 'sold90' => $this->n($r->sold), 'days_left' => $this->n($r->days_left, 1), 'eq' => isset($eq[$r->code]) ? (int) $eq[$r->code] : 0];
        })->all()];
    }

    private function secDevis()
    {
        $old = Carbon::now()->subDays((int) $this->cfg('quote_days'))->format('Y-m-d H:i:s'); $max = Carbon::now()->subDays(90)->format('Y-m-d H:i:s');
        $q = DB::table('entetepanier as e')->leftJoin('customers as c', 'c.code', '=', 'e.user_id')->where('e.type', 'devis')->where('e.created_at', '<', $old)->where('e.created_at', '>=', $max)
            ->whereNotExists(function ($w) { $w->select(DB::raw(1))->from('delivery_notes as d')->whereRaw('d.numclient = e.user_id')->whereRaw('d.delivery_date >= e.created_at')->whereNotIn('d.status', self::CANCELLED); });
        $count = (clone $q)->count();
        $rows = $q->selectRaw('e.id, e.created_at, e.user_id, COALESCE(c.name, e.CustomerName) as name, c.phone1 as tel, (select COALESCE(SUM(p.quantity * p.price * (1 - COALESCE(p.remise,0)/100)),0) from panier p where p.entetepanier_id = e.id) as total')
            ->orderByDesc('e.created_at')->limit((int) $this->cfg('limit'))->get();
        $today = Carbon::now()->startOfDay();
        return ['count' => (int) $count, 'rows' => $rows->map(function ($r) use ($today) {
            return ['num' => 'DEV-' . $r->id, 'date' => substr((string) $r->created_at, 0, 10), 'days' => $today->diffInDays(Carbon::parse($r->created_at)->startOfDay()), 'code' => $r->user_id, 'name' => $r->name, 'tel' => $r->tel, 'total' => $this->n($r->total)];
        })->all()];
    }

    private function secImpayes()
    {
        $q = DB::table('invoices as v')->leftJoin('customers as c', 'c.code', '=', 'v.numclient')->whereNotIn('v.status', self::CANCELLED)->where(function ($w) { $w->whereNull('v.paid')->orWhere('v.paid', 0); })
            ->whereDate('v.due_date', '<', Carbon::now()->toDateString());
        $tot = (clone $q)->selectRaw('COUNT(*) as n, COALESCE(SUM(v.total_ttc),0) as s')->first();
        $rows = $q->orderBy('v.due_date')->limit((int) $this->cfg('limit'))->get(['v.numdoc', 'v.due_date', 'v.total_ttc', 'v.numclient', 'c.name', 'c.phone1']);
        $today = Carbon::now()->startOfDay();
        return ['count' => (int) $tot->n, 'total' => $this->n($tot->s), 'rows' => $rows->map(function ($r) use ($today) {
            return ['num' => $r->numdoc, 'due' => substr((string) $r->due_date, 0, 10), 'days' => $today->diffInDays(Carbon::parse($r->due_date)->startOfDay()), 'code' => $r->numclient, 'name' => $r->name, 'tel' => $r->phone1, 'total' => $this->n($r->total_ttc)];
        })->all()];
    }

    private function secMarge()
    {
        $min = (float) $this->cfg('margin_min'); $cost = $this->costNet();
        $from = Carbon::now()->subDays(90)->toDateString();
        $sold = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('d.delivery_date', '>=', $from)->whereNotIn('d.status', self::CANCELLED)
            ->groupBy('l.article_code')->selectRaw('l.article_code as code, SUM(l.delivered_quantity) as sold');
        $q = DB::table('items')->joinSub($sold, 's', 's.code', '=', 'items.code')->where('items.is_active', 1)->where('items.sale_price', '>', 0)->where('items.cost_price', '>', 0)
            ->whereRaw("(items.sale_price - $cost) / items.sale_price * 100 < ?", [$min]);
        $count = (clone $q)->count();
        $rows = $q->selectRaw("items.code, items.name, items.sale_price, ROUND($cost, 2) as cost, ROUND((items.sale_price - $cost) / items.sale_price * 100, 1) as marge, s.sold")
            ->orderByRaw("(items.sale_price - $cost) / items.sale_price")->limit((int) $this->cfg('limit'))->get();
        return ['count' => (int) $count, 'min' => $min, 'rows' => $rows->map(function ($r) {
            return ['code' => $r->code, 'name' => $r->name, 'sale' => $this->n($r->sale_price), 'cost' => $this->n($r->cost), 'marge' => $this->n($r->marge, 1), 'sold90' => $this->n($r->sold)];
        })->all()];
    }

    private function secDormant()
    {
        $from = Carbon::now()->subDays((int) $this->cfg('dormant_days'))->toDateString(); $cost = $this->costNet();
        $stock = DB::table('stocks')->groupBy('item_id')->havingRaw('SUM(quantity) > 0')->selectRaw('item_id, SUM(quantity) as qty');
        $q = DB::table('items')->joinSub($stock, 'st', 'st.item_id', '=', 'items.id')->where('items.is_active', 1)
            ->whereNotExists(function ($w) use ($from) { $w->select(DB::raw(1))->from('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->whereRaw('l.article_code = items.code')->where('d.delivery_date', '>=', $from)->whereNotIn('d.status', self::CANCELLED); });
        $agg = (clone $q)->selectRaw("COUNT(*) as n, COALESCE(SUM(st.qty * $cost), 0) as val")->first();
        $rows = $q->selectRaw("items.code, items.name, st.qty as qty, ROUND(st.qty * $cost, 2) as val, items.location")->orderByRaw("st.qty * $cost DESC")->limit((int) $this->cfg('limit'))->get();
        return ['count' => (int) $agg->n, 'value' => $this->n($agg->val), 'days' => (int) $this->cfg('dormant_days'), 'rows' => $rows->map(function ($r) {
            return ['code' => $r->code, 'name' => $r->name, 'qty' => $this->n($r->qty), 'val' => $this->n($r->val), 'loc' => $r->location];
        })->all()];
    }

    /** Retire les montants sensibles selon le rôle. */
    public static function filterFor($snap, $role)
    {
        $fin = in_array($role, self::FINANCE, true);
        $keep = array_keys(self::sectionsFor($role));
        $s = [];
        foreach ($keep as $k) {
            if (!isset($snap['sections'][$k])) continue;
            $sec = $snap['sections'][$k];
            if (!$fin) {
                unset($sec['value'], $sec['total']);
                foreach ($sec['rows'] as &$r) unset($r['ca'], $r['val'], $r['cost'], $r['marge']);
                unset($r);
            }
            $s[$k] = $sec;
        }
        return ['sections' => $s, 'built_at' => isset($snap['built_at']) ? $snap['built_at'] : null];
    }
}
