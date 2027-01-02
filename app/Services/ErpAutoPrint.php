<?php

namespace App\Services;

use App\Models\B2bSetting;
use App\Models\Customer;
use App\Models\DeliveryNote;
use App\Models\Item;
use App\Models\PortalOrder;
use App\Models\PrintJob;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * Impression automatique du bon de préparation quand un vendeur crée une COMMANDE VENTE ou un BON DE LIVRAISON dans l'ERP.
 * Réglage : Portail B2B > Paramètres > Impression (types de clients + documents cochés). Rien n'est imprimé si rien n'est coché.
 * - l'impression part APRÈS la réponse au vendeur (les lignes du document existent alors) ; jamais bloquant ;
 * - les documents créés par le portail (commande acceptée, BL/facture automatiques) sont ignorés : le portail a déjà son propre bon.
 */
class ErpAutoPrint
{
    const CUSTOMER_TYPES = ['particulier', 'jobber', 'professionnel'];
    const DOCS = ['order', 'bl'];

    private static $registered = false;

    /** À appeler une fois au démarrage (AppServiceProvider::boot). */
    public static function register()
    {
        if (self::$registered) return;
        self::$registered = true;
        SalesOrder::created(function ($m) { self::schedule('order', $m->id); });
        DeliveryNote::created(function ($m) { self::schedule('bl', $m->id); });
    }

    /** Réglage lu dans b2b_settings.auto_print_erp : ['types' => [...], 'docs' => [...]] ou null si désactivé. */
    public static function config($s = null)
    {
        try {
            $s = $s ?: B2bSetting::current();
            $raw = $s->getAttribute('auto_print_erp');
            $j = is_array($raw) ? $raw : json_decode((string) $raw, true);
            if (!is_array($j)) return null;
            $types = array_values(array_intersect(self::CUSTOMER_TYPES, (array) ($j['types'] ?? [])));
            $docs = array_values(array_intersect(self::DOCS, (array) ($j['docs'] ?? [])));
            return ($types && $docs) ? ['types' => $types, 'docs' => $docs] : null;
        } catch (\Throwable $e) {
            return null;
        }
    }

    private static function schedule($kind, $id)
    {
        try {
            if (app()->runningInConsole() || !Auth::check()) return;     // uniquement un vendeur connecté à l'ERP
            $cfg = self::config();
            if (!$cfg || !in_array($kind, $cfg['docs'], true)) return;
            $id = (int) $id;
            dispatch(function () use ($kind, $id) { \App\Services\ErpAutoPrint::run($kind, $id); })->afterResponse();
        } catch (\Throwable $e) { /* jamais bloquant */ }
    }

    /** Construit et met en file le bon de préparation. Retourne true si mis en file. */
    public static function run($kind, $id)
    {
        try {
            $s = B2bSetting::current();
            $cfg = self::config($s);
            if (!$cfg || !in_array($kind, $cfg['docs'], true)) return false;
            if (empty($s->agent_token)) return false;
            if ($s->printer_name === '__network__' && empty($s->printer_ip)) return false;

            $type = $kind === 'order' ? 'erp_order' : 'erp_bl';
            if (PrintJob::where('type', $type)->where('reference_id', $id)->exists()) return true;   // pas de doublon

            if ($kind === 'order') {
                $doc = SalesOrder::with('lines')->find($id);
                if (!$doc) return false;
                if (PortalOrder::where('erp_document_type', 'sales_order')->where('erp_document_id', $id)->exists()) return false;   // commande portail : déjà gérée
                $customer = Customer::find($doc->customer_id);
                $rows = $doc->lines; $qtyField = 'ordered_quantity'; $label = 'Commande vente';
            } else {
                $doc = DeliveryNote::with('lines')->find($id);
                if (!$doc) return false;
                if (PortalOrder::where('erp_delivery_note_id', $id)->exists()) return false;
                if ($doc->sales_order_id && PortalOrder::where('erp_document_type', 'sales_order')->where('erp_document_id', $doc->sales_order_id)->exists()) return false;
                $customer = Customer::where('code', $doc->numclient)->first();
                $rows = $doc->lines; $qtyField = 'delivered_quantity'; $label = 'Bon de livraison';
            }
            if (!$customer) return false;
            $ctype = $customer->type ?: 'particulier';
            if (!in_array($ctype, $cfg['types'], true)) return false;

            $codes = $rows->pluck('article_code')->filter()->unique()->values()->all();
            $items = $codes ? Item::with('brand')->whereIn('code', $codes)->get()->keyBy('code') : collect();
            $lines = [];
            foreach ($rows as $r) {
                $it = $items->get($r->article_code);
                $rem = (float) ($r->remise ?? 0);
                $lines[] = [
                    'code' => (string) $r->article_code,
                    'name' => $it ? trim(preg_replace('/\s+/', ' ', (string) $it->name)) : (string) $r->article_code,
                    'brand' => $it && $it->brand ? (string) $it->brand->name : '',
                    'qty' => (float) $r->{$qtyField},
                    'unit_ht' => round((float) $r->unit_price_ht * (1 - $rem / 100), 2),
                    'line_ht' => (float) $r->total_ligne_ht,
                ];
            }
            if (!$lines) return false;
            $ht = (float) $doc->total_ht; $ttc = (float) $doc->total_ttc;
            $data = [
                'number' => (string) $doc->numdoc, 'erp_numdoc' => (string) $doc->numdoc,
                'customer' => (string) $customer->name, 'customer_code' => (string) $customer->code,
                'mode' => '', 'po_ref' => '', 'note' => mb_substr(trim(preg_replace('/\s+/', ' ', (string) $doc->notes)), 0, 300),
                'doc_label' => $label, 'seller' => (string) ($doc->vendeur ?? ''),
                'total_ht' => $ht, 'total_tva' => round($ttc - $ht, 2), 'total_ttc' => $ttc,
                'lines' => $lines,
            ];
            $payload = $s->paper_width === 'A4'
                ? OrderTicketJson::build($s->company_name, $data, $s->printOptions())
                : EscPosBuilder::orderTicket($s->company_name, $s->paper_width, $data);
            PrintJob::create([
                'type' => $type, 'reference_id' => $id, 'title' => $label . ' ' . $doc->numdoc,
                'printer_ip' => $s->printer_ip ?: '', 'printer_name' => $s->printer_name,
                'printer_port' => $s->printer_port ?: 9100, 'copies' => $s->print_copies ?: 1,
                'payload' => base64_encode($payload), 'status' => 'pending',
            ]);
            return true;
        } catch (\Throwable $e) {
            Log::channel('single')->error('erp auto print failed', ['kind' => $kind, 'id' => $id, 'e' => $e->getMessage()]);
            return false;
        }
    }
}
