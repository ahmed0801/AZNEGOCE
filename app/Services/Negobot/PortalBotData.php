<?php

namespace App\Services\Negobot;

use App\Models\B2bSetting;
use App\Models\B2bUser;
use App\Models\Customer;
use App\Models\CustomerB2bSetting;
use App\Models\DeliveryNote;
use App\Models\Invoice;
use App\Models\PortalOrder;
use App\Models\PortalQuote;
use App\Services\PortalCatalogService;
use App\Services\PortalDashboardService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Données de l'assistant du portail client. UNIQUE point d'accès aux données : tout est limité au client connecté
 * (jamais un identifiant fourni par le modèle ou par le navigateur), et passe par les mêmes règles que le portail
 * (prix visibles, stock affiché, articles en rupture, prix 0, situation financière réservée aux comptes autorisés).
 */
class PortalBotData
{
    public $s;
    public $user;
    public $customer;
    public $cs;
    /** Cartes « article » à afficher sous la réponse (avec bouton « Ajouter au panier »). */
    public $cards = [];
    private $cat;

    public function __construct(B2bSetting $s, B2bUser $user, Customer $customer, CustomerB2bSetting $cs)
    {
        $this->s = $s; $this->user = $user; $this->customer = $customer; $this->cs = $cs;
        $this->cat = (new PortalCatalogService($s))->forUser($customer->id, $user->id);
    }

    public function finance() { return (bool) $this->cs->show_finance; }
    public function prices() { return (bool) ($this->s->show_prices && $this->cs->show_prices); }
    public function canOrder() { return (bool) $this->cs->can_order && !$this->customer->blocked; }

    private function d($v) { return $v ? Carbon::parse($v)->format('d/m/Y') : null; }
    private function eur($v) { return $v === null ? null : round((float) $v, 2); }

    // ───────────────────────── catalogue ─────────────────────────

    /** Ligne article compacte pour le modèle. */
    public function compact(array $r)
    {
        $st = $r['stock'];
        $o = ['code' => $r['code'], 'designation' => $r['name'], 'marque' => $r['brand'],
              'stock' => !empty($st['label']) ? $st['label'] : ($st['state'] === 'out' ? 'Rupture' : 'Disponible'),
              'en_rupture' => $st['state'] === 'out'];
        if ($r['price']) { $o['prix_ht'] = $this->eur($r['price']['net_ht']); $o['prix_ttc'] = $this->eur($r['price']['net_ttc']); }
        else $o['prix'] = !empty($r['oos_hidden']) ? 'sur demande (article en rupture)' : 'sur demande';
        if (!empty($r['equivalents'])) $o['equivalents_enregistres'] = (int) $r['equivalents'];
        if (isset($r['can_buy']) && !$r['can_buy']) $o['commandable_en_ligne'] = false;
        return $o;
    }

    private function card(array $r)
    {
        $st = $r['stock'];
        return ['id' => $r['id'], 'code' => $r['code'], 'name' => $r['name'], 'brand' => $r['brand'],
                'state' => $st['state'], 'stock' => !empty($st['label']) ? $st['label'] : ($st['state'] === 'out' ? 'Rupture' : 'Disponible'),
                'price' => $r['price'] ? $this->eur($r['price']['net_ht']) : null, 'oos_hidden' => !empty($r['oos_hidden']),
                'buy' => !empty($r['can_buy']) && $this->canOrder(), 'eq' => (int) ($r['equivalents'] ?? 0)];
    }

    public function addCards(array $rows, $max = 4)
    {
        foreach ($rows as $r) {
            if (count($this->cards) >= $max) break;
            foreach ($this->cards as $c) if ($c['id'] === $r['id']) continue 2;
            $this->cards[] = $this->card($r);
        }
    }

    /**
     * Recherche (même moteur que le portail : références normalisées, TecDoc, mots, approximation).
     * Si le premier résultat est en rupture, ses équivalents EN STOCK sont ajoutés.
     * @return array ['rows'=>[…lignes portail…], 'alts'=>[…], 'more'=>bool]
     */
    public function search($q, $inStockOnly = false)
    {
        $res = $this->cat->suggest($q, $this->customer, $this->cs);
        $rows = $res['articles'];
        if ($inStockOnly) $rows = array_values(array_filter($rows, function ($r) { return $r['stock']['state'] !== 'out'; }));
        $alts = [];
        foreach ($rows as $r) {
            if ($r['stock']['state'] === 'out' && !empty($r['equivalents'])) {
                $eq = $this->cat->equivalentsOf($r['id'], $this->customer, $this->cs, 6);
                $alts = array_values(array_filter($eq, function ($e) { return $e['stock']['state'] !== 'out'; }));
                $alts = array_slice($alts, 0, 3);
                break;   // une seule recherche d'équivalents par question : on reste léger
            }
        }
        return ['rows' => array_slice($rows, 0, 5), 'alts' => $alts, 'more' => !empty($res['more'])];
    }

    /** Fiche d'un article (code exact, code-barres ou référence TecDoc). */
    public function article($code)
    {
        $code = trim((string) $code);
        if ($code === '') return null;
        $id = DB::table('items')->where('is_active', 1)->where(function ($w) use ($code) {
            $w->where('code', $code)->orWhere('barcode', $code)->orWhere('Ref_TecDoc', $code);
        })->orderBy('id')->value('id');
        if (!$id) {
            $res = $this->cat->suggest($code, $this->customer, $this->cs);
            if (empty($res['articles'])) return null;
            $id = $res['articles'][0]['id'];
        }
        return $this->cat->detail($id, $this->customer, $this->cs);
    }

    // ───────────────────────── commandes / devis ─────────────────────────

    public function orders($limit = 5, $status = null)
    {
        $q = PortalOrder::where('customer_id', $this->customer->id)->orderByDesc('id');
        if ($status) $q->where('status', $status);
        $showTotals = $this->prices();
        return $q->limit(max(1, min(10, (int) $limit)))->get()->map(function ($o) use ($showTotals) {
            $r = ['id' => $o->id, 'numero' => $o->number, 'date' => $this->d($o->created_at), 'statut' => $o->status_label, 'lignes' => (int) $o->lines_count];
            if ($showTotals) $r['total_ttc'] = $this->eur($o->total_ttc);
            if ($o->status === 'refused' && $o->refuse_reason) $r['motif_refus'] = $o->refuse_reason;
            if ($o->vendor_message) $r['message_du_vendeur'] = mb_substr($o->vendor_message, 0, 200);
            if ($o->erp_numdoc) $r['bon_de_livraison'] = $o->erp_numdoc;
            if ($o->erp_invoice_numdoc && $this->finance()) $r['facture'] = $o->erp_invoice_numdoc;
            return $r;
        })->all();
    }

    public function order($number)
    {
        $o = PortalOrder::with('lines')->where('customer_id', $this->customer->id)->where('number', trim((string) $number))->first();
        if (!$o) return null;
        $showPrices = $this->prices();
        return ['numero' => $o->number, 'date' => $this->d($o->created_at), 'statut' => $o->status_label, 'mode' => $o->delivery_mode === 'pickup' ? 'retrait' : 'livraison',
            'reference_client' => $o->po_ref, 'message_du_vendeur' => $o->vendor_message, 'motif_refus' => $o->refuse_reason,
            'total_ttc' => $showPrices ? $this->eur($o->total_ttc) : null,
            'lignes' => $o->lines->where('removed', false)->take(25)->map(function ($l) use ($showPrices) {
                $r = ['code' => $l->code, 'designation' => $l->name, 'quantite' => (int) $l->qty];
                if ($showPrices) { $r['prix_unitaire_ht'] = $this->eur($l->unit_ht); $r['total_ht'] = $this->eur($l->line_ht); }
                return $r;
            })->values()->all()];
    }

    public function quotes($limit = 5)
    {
        return PortalQuote::where('customer_id', $this->customer->id)->orderByDesc('id')->limit(max(1, min(10, (int) $limit)))->get()->map(function ($q) {
            $r = ['id' => $q->id, 'numero' => $q->number, 'date' => $this->d($q->created_at), 'statut' => $q->status_label, 'lignes' => (int) $q->lines_count];
            if ($q->status === 'answered' || $q->status === 'accepted') { if ($this->prices()) $r['total_ttc'] = $this->eur($q->total_ttc); if ($q->valid_until) $r['valable_jusqu_au'] = $this->d($q->valid_until); }
            if ($q->vendor_message) $r['reponse_du_vendeur'] = mb_substr($q->vendor_message, 0, 300);
            return $r;
        })->all();
    }

    // ───────────────────────── situation financière (comptes autorisés uniquement) ─────────────────────────

    private function paidMap(array $ids)
    {
        if (!$ids) return [];
        try {
            foreach (['payments', 'invoice_payments'] as $t) {
                if (Schema::hasTable($t) && Schema::hasColumn($t, 'invoice_id') && Schema::hasColumn($t, 'amount')) {
                    return DB::table($t)->whereIn('invoice_id', $ids)->select('invoice_id', DB::raw('SUM(amount) as s'))->groupBy('invoice_id')->pluck('s', 'invoice_id')->all();
                }
            }
        } catch (\Throwable $e) { }
        return [];
    }

    public function invoices($unpaidOnly = false, $limit = 8)
    {
        $q = PortalDashboardService::scope(Invoice::query(), $this->customer)->orderByDesc('invoice_date')->orderByDesc('id');
        if ($unpaidOnly) $q->where(function ($w) { $w->whereNull('paid')->orWhere('paid', false); });
        $rows = $q->limit(max(1, min(15, (int) $limit)))->get();
        $paid = $this->paidMap($rows->pluck('id')->all());
        return $rows->map(function ($i) use ($paid) {
            $rest = $i->paid ? 0.0 : max(0.0, round((float) $i->total_ttc - (float) ($paid[$i->id] ?? 0), 2));
            return ['numero' => $i->numdoc, 'date' => $this->d($i->invoice_date), 'echeance' => $this->d($i->due_date), 'total_ttc' => $this->eur($i->total_ttc),
                    'reste_a_payer' => $this->eur($rest), 'reglee' => $rest <= 0, 'en_retard' => $rest > 0 && $i->due_date && Carbon::parse($i->due_date)->startOfDay()->lt(Carbon::today())];
        })->all();
    }

    public function deliveryNotes($limit = 6)
    {
        $rows = PortalDashboardService::scope(DeliveryNote::query(), $this->customer)->orderByDesc('delivery_date')->orderByDesc('id')->limit(max(1, min(12, (int) $limit)))->get();
        return $rows->map(function ($d) {
            return ['numero' => $d->numdoc, 'date' => $this->d($d->delivery_date), 'total_ttc' => $this->eur($d->total_ttc), 'facture' => (bool) $d->invoiced];
        })->all();
    }

    public function balance()
    {
        $unpaid = PortalDashboardService::scope(Invoice::query(), $this->customer)->where(function ($w) { $w->whereNull('paid')->orWhere('paid', false); })->get(['id', 'total_ttc', 'paid', 'due_date']);
        $paid = $this->paidMap($unpaid->pluck('id')->all());
        $open = 0.0; $late = 0.0; $nLate = 0;
        foreach ($unpaid as $i) {
            $rest = max(0.0, round((float) $i->total_ttc - (float) ($paid[$i->id] ?? 0), 2)); $open += $rest;
            if ($rest > 0 && $i->due_date && Carbon::parse($i->due_date)->startOfDay()->lt(Carbon::today())) { $late += $rest; $nLate++; }
        }
        $dn = PortalDashboardService::scope(DeliveryNote::query(), $this->customer)->where(function ($w) { $w->whereNull('invoiced')->orWhere('invoiced', false); });
        return ['solde' => $this->eur($this->customer->solde ?? 0), 'factures_impayees' => $unpaid->count(), 'montant_impaye_ttc' => $this->eur($open),
                'dont_en_retard_ttc' => $this->eur($late), 'factures_en_retard' => $nLate, 'bl_non_factures_ttc' => $this->eur((clone $dn)->sum('total_ttc')), 'bl_non_factures' => (clone $dn)->count()];
    }

    /** Coordonnées du magasin (déjà publiques dans le portail). */
    public function shop()
    {
        $s = $this->s;
        return array_filter(['nom' => $s->company_name, 'telephone' => $s->phone, 'whatsapp' => $s->whatsapp, 'email' => $s->email,
            'adresse' => trim($s->address . ' ' . $s->city), 'horaires' => $s->opening_hours]);
    }
}
