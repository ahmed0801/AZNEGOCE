<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Mode comptoir : en une carte, tout ce qu'il faut pour servir un client devant soi — stock, prix,
 * équivalents disponibles, produits à proposer avec (ventes réellement associées dans vos BL), historique du client.
 * Calcul SQL uniquement, aucun appel IA.
 */
class CounterService
{
    const CANCELLED = ['annulé', 'Annulé', 'annule', 'annulée', 'cancelled'];
    private $role;
    public function __construct($role) { $this->role = (string) $role; }
    private function prices() { return !in_array($this->role, ['preparateur', 'livreur'], true); }
    private function fin() { return in_array($this->role, ['admin', 'master', 'comptable'], true); }
    private function m($v) { return number_format((float) $v, 2, ',', ' '); }
    private function q($v) { $v = (float) $v; return floor($v) == $v ? number_format($v, 0, ',', ' ') : number_format($v, 2, ',', ' '); }
    private function cell($v) { return trim(str_replace(['|', "\n", "\r"], ['/', ' ', ' '], (string) $v)); }

    private function stockExpr() { return '(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id)'; }

    private function base()
    {
        return DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')
            ->select('items.id', 'items.code', 'items.name', 'items.sale_price', 'items.location', 'items.is_active', 'items.barcode', 'items.Ref_TecDoc', 'brands.name as brand', DB::raw($this->stockExpr() . ' as stock'));
    }

    /** $input : « plaquette clio », « CODE », « CODE @CL00018 ». */
    public function run($input)
    {
        $input = trim((string) $input);
        $custCode = null;
        if (preg_match('/\s@(\S+)\s*$/u', ' ' . $input, $m)) { $custCode = $m[1]; $input = trim(preg_replace('/\s?@\S+\s*$/u', '', $input)); }
        if ($input === '') return "Indiquez l'article : `/comptoir plaquette clio`, `/comptoir CODE`, ou avec un client : `/comptoir CODE @CL00018`.";

        $exact = $this->base()->where(function ($w) use ($input) { $w->where('items.code', $input)->orWhere('items.barcode', $input)->orWhere('items.Ref_TecDoc', $input); \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', \App\Services\RefNormalizer::norm($input), false); })->orderByRaw('items.code = ? DESC', [$input])->first();
        if ($exact) return $this->card($exact, $custCode);

        $terms = array_slice(preg_split('/\s+/u', $input, -1, PREG_SPLIT_NO_EMPTY), 0, 5);
        $q = $this->base()->where('items.is_active', 1);
        foreach ($terms as $t) { $l = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $t) . '%'; $q->where(function ($w) use ($l, $t) { $w->where('items.code', 'like', $l)->orWhere('items.name', 'like', $l)->orWhere('items.Ref_TecDoc', 'like', $l); if (mb_strlen($t) >= 3) \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', \App\Services\RefNormalizer::norm($t), true); }); }
        $rows = $q->orderByRaw($this->stockExpr() . ' > 0 DESC')->orderBy('items.name')->limit(8)->get();
        if ($rows->isEmpty()) return "Aucun article pour « $input ». Essayez moins de mots, ou une partie du code.";
        if ($rows->count() === 1) return $this->card($rows[0], $custCode);
        $o = "### Plusieurs articles pour « $input »\nPrécisez avec le code : `/comptoir CODE`\n\n| Code | Désignation | Marque | Stock" . ($this->prices() ? ' | Prix HT' : '') . " |\n|" . str_repeat(' --- |', $this->prices() ? 5 : 4) . "\n";
        foreach ($rows as $r) $o .= '| ' . $r->code . ' | ' . $this->cell($r->name) . ' | ' . $this->cell($r->brand ?: '–') . ' | ' . ($r->stock > 0 ? $this->q($r->stock) : 'rupture') . ($this->prices() ? ' | ' . $this->m($r->sale_price) . ' €' : '') . " |\n";
        return $o;
    }

    private function card($it, $custCode)
    {
        $eqSvc = new EquivalentService();
        $o = '### ' . $it->code . ' — ' . $this->cell($it->name) . "\n";
        $o .= '- **Stock** : ' . ($it->stock > 0 ? '**' . $this->q($it->stock) . ' disponible(s)**' : '**en rupture**') . ($it->location ? ' · rayon ' . $it->location : '') . ($it->brand ? ' · ' . $it->brand : '') . ($it->is_active ? '' : ' · ⚠️ article bloqué') . "\n";
        if ($this->prices()) $o .= '- **Prix de vente HT (tarif)** : ' . $this->m($it->sale_price) . " €\n";
        if ($it->stock > 0) {
            $stores = DB::table('stocks')->join('stores', 'stores.id', '=', 'stocks.store_id')->where('stocks.item_id', $it->id)->where('stocks.quantity', '>', 0)->orderByDesc('stocks.quantity')->limit(4)->get(['stores.name', 'stocks.quantity']);
            if ($stores->count() > 1) $o .= '- **Par magasin** : ' . $stores->map(function ($s) { return $s->name . ' ' . $this->q($s->quantity); })->implode(' · ') . "\n";
        }

        // équivalents
        $eq = $eqSvc->listFor($it->code); $ex = [];
        usort($eq, function ($a, $b) { return ($b['stock'] > 0) <=> ($a['stock'] > 0) ?: $b['stock'] <=> $a['stock']; });
        $eqCodes = array_column($eq, 'code');
        if ($eq) {
            $o .= "\n**" . ($it->stock > 0 ? 'Équivalents' : 'Équivalents pour remplacer cette rupture') . "**\n| Code | Désignation | Marque | Stock" . ($this->prices() ? ' | Prix HT' : '') . " |\n|" . str_repeat(' --- |', $this->prices() ? 5 : 4) . "\n";
            foreach (array_slice($eq, 0, 6) as $e) $o .= '| ' . $e['code'] . ' | ' . $this->cell($e['name']) . ' | ' . $this->cell($e['brand'] ?: '–') . ' | ' . ($e['stock'] > 0 ? $this->q($e['stock']) : 'rupture') . ($this->prices() ? ' | ' . $this->m($e['price']) . ' €' : '') . " |\n";
        } elseif ($it->stock <= 0) {
            $o .= "\n_Aucun équivalent enregistré pour cet article._ Ajoutez-en sur la page Équivalents (`/equivalents?code=" . $it->code . "`).\n";
        }

        // à proposer avec
        try { $cross = $this->crossSell($it, $eqCodes); } catch (\Throwable $e) { $cross = []; \Log::warning('[comptoir] cross ' . $e->getMessage()); }
        if ($cross) {
            $o .= "\n**À proposer avec** (achetés ensemble dans vos BL)\n| Code | Désignation | Stock" . ($this->prices() ? ' | Prix HT' : '') . " | Ensemble |\n|" . str_repeat(' --- |', $this->prices() ? 5 : 4) . "\n";
            foreach ($cross as $c) $o .= '| ' . $c['code'] . ' | ' . $this->cell($c['name']) . ' | ' . $this->q($c['stock']) . ($this->prices() ? ' | ' . $this->m($c['price']) . ' €' : '') . ' | ' . $c['pct'] . " % |\n";
        }

        // ce client
        if ($custCode !== null && !in_array($this->role, ['preparateur', 'livreur'], true)) $o .= $this->customerBlock($it, $custCode);
        elseif ($custCode === null && $this->prices()) $o .= "\n_Ajoutez `@CODE_CLIENT` pour voir son dernier prix sur cet article._";
        return $o;
    }

    private function crossSell($it, array $excludeCodes)
    {
        $since = date('Y-m-d', strtotime('-12 months'));
        $total = (int) DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('l.article_code', $it->code)->where('d.delivery_date', '>=', $since)->whereNotIn('d.status', self::CANCELLED)->distinct()->count('l.delivery_note_id');
        if ($total < 5) return [];
        $rows = DB::table('delivery_note_lines as l1')->join('delivery_note_lines as l2', function ($j) { $j->on('l2.delivery_note_id', '=', 'l1.delivery_note_id')->whereColumn('l2.article_code', '<>', 'l1.article_code'); })
            ->join('delivery_notes as d', 'd.id', '=', 'l1.delivery_note_id')->where('l1.article_code', $it->code)->where('d.delivery_date', '>=', $since)->whereNotIn('d.status', self::CANCELLED)
            ->groupBy('l2.article_code')->havingRaw('COUNT(DISTINCT l2.delivery_note_id) >= 2')->orderByRaw('COUNT(DISTINCT l2.delivery_note_id) DESC')->limit(14)
            ->selectRaw('l2.article_code as code, COUNT(DISTINCT l2.delivery_note_id) as n')->get();
        if ($rows->isEmpty()) return [];
        $codes = $rows->pluck('code')->all();
        $det = DB::table('items')->whereIn('items.code', $codes)->where('items.is_active', 1)->select('items.code', 'items.name', 'items.sale_price', DB::raw($this->stockExpr() . ' as stock'))->get()->keyBy('code');
        $out = [];
        foreach ($rows as $r) {
            if (!isset($det[$r->code]) || in_array($r->code, $excludeCodes, true) || $det[$r->code]->stock <= 0) continue;   // on ne propose que ce qui est en stock
            $out[] = ['code' => $r->code, 'name' => $det[$r->code]->name, 'price' => $det[$r->code]->sale_price, 'stock' => $det[$r->code]->stock, 'pct' => (int) round($r->n / $total * 100)];
            if (count($out) >= 4) break;
        }
        return $out;
    }

    private function customerBlock($it, $custCode)
    {
        $c = DB::table('customers')->where('code', $custCode)->first(['code', 'name', 'solde', 'plafond', 'blocked']);
        if (!$c) return "\n⚠️ Client « $custCode » introuvable.";
        $o = "\n**Client : " . $c->code . ' — ' . $this->cell($c->name) . "**\n";
        if ($c->blocked) $o .= "- ⚠️ **Client bloqué** : voir la direction avant de vendre.\n";
        if ($c->plafond > 0 && $c->solde > $c->plafond) $o .= '- ⚠️ Plafond dépassé : solde ' . $this->m($c->solde) . ' € pour un plafond de ' . $this->m($c->plafond) . " €.\n";
        $rows = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')->where('d.numclient', $c->code)->where('l.article_code', $it->code)->whereNotIn('d.status', self::CANCELLED)
            ->orderByDesc('d.delivery_date')->limit(3)->get(['d.numdoc', 'd.delivery_date', 'l.delivered_quantity', 'l.unit_price_ht', 'l.remise']);
        if ($rows->isEmpty()) return $o . "- N'a jamais acheté cet article.\n";
        $o .= "| Dernier achat | BL | Qté | Prix unit. HT | Remise |\n| --- | --- | --- | --- | --- |\n";
        foreach ($rows as $r) $o .= '| ' . substr((string) $r->delivery_date, 0, 10) . ' | ' . $r->numdoc . ' | ' . $this->q($r->delivered_quantity) . ' | ' . $this->m($r->unit_price_ht) . ' € | ' . ($r->remise ? $this->q($r->remise) . ' %' : '–') . " |\n";
        return $o;
    }
}
