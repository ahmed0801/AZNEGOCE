<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\PaymentMode;
use App\Models\PortalPayment;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Paiement en ligne des factures par carte (Stripe Checkout).
 *  - start()  : crée la tentative + la session Stripe, renvoie l'adresse de paiement ;
 *  - settle() : appelé par le webhook ET par la page de retour ; IDEMPOTENT (verrou + statut) : un règlement ERP par facture, une seule fois.
 * Les règlements ERP sont créés exactement comme « Faire un règlement » de l'ERP (Payment::create + statut payé de la facture).
 */
class PortalPaymentService
{
    /** Paiement en ligne actif ? Sans $customerId : réglage global seulement ; avec : le client doit aussi y être autorisé (fiche client > Accès B2B). */
    public static function enabled($customerId = null)
    {
        if (!PortalPayConfig::enabled() || !StripeClient::configured()) return false;
        try {
            if (!PaymentMode::where('name', PortalPayConfig::mode())->exists()) return false;
            if ($customerId !== null) return (bool) DB::table('customer_b2b_settings')->where('customer_id', $customerId)->value('online_payment');
            return true;
        } catch (\Throwable $e) { return false; }
    }

    /** @return array ['url' => adresse Stripe|null, 'error' => message|null, 'pp' => tentative|null] */
    public static function start($customer, $user, array $invoiceIds)
    {
        if (!self::enabled($customer->id)) return ['url' => null, 'pp' => null, 'error' => "Le paiement en ligne n'est pas disponible pour votre compte. Contactez-nous."];
        $ids = array_values(array_unique(array_filter(array_map('intval', $invoiceIds))));
        if (!$ids) return ['url' => null, 'pp' => null, 'error' => 'Sélectionnez au moins une facture.'];
        if (count($ids) > 30) return ['url' => null, 'pp' => null, 'error' => 'Maximum 30 factures à la fois.'];

        $open = [];
        foreach (PortalAccountStatement::openInvoices($customer) as $i) $open[$i->id] = $i;   // uniquement les factures de CE client, validées, non soldées
        $items = []; $total = 0.0;
        foreach ($ids as $id) {
            if (!isset($open[$id])) return ['url' => null, 'pp' => null, 'error' => "Une des factures sélectionnées n'est plus à régler. Actualisez la page."];
            $items[] = ['invoice_id' => $id, 'numdoc' => $open[$id]->numdoc, 'amount' => round($open[$id]->rest, 2)];
            $total += $open[$id]->rest;
        }
        $total = round($total, 2);
        if ($total < PortalPayConfig::minAmount()) return ['url' => null, 'pp' => null, 'error' => 'Le montant minimum de paiement en ligne est de ' . number_format(PortalPayConfig::minAmount(), 2, ',', ' ') . ' €.'];

        $nums = implode(', ', array_map(function ($x) { return $x['numdoc']; }, $items));
        $pp = PortalPayment::create([
            'customer_id' => $customer->id, 'b2b_user_id' => $user->id, 'amount' => $total, 'currency' => config('portalpay.currency', 'eur'),
            'status' => 'pending', 'items' => json_encode($items), 'numdocs' => mb_substr($nums, 0, 500),
        ]);
        $name = (count($items) === 1 ? 'Facture ' : 'Factures ') . $nums;
        $params = [
            'mode' => 'payment', 'locale' => 'fr',
            'success_url' => route('portal.pay.return', ['p' => $pp->id]),
            'cancel_url' => route('portal.statement'),
            'client_reference_id' => 'PP' . $pp->id,
            'metadata' => ['portal_payment_id' => (string) $pp->id, 'customer_id' => (string) $customer->id],
            'payment_intent_data' => ['description' => mb_substr($customer->name . ' - ' . $name, 0, 300), 'metadata' => ['portal_payment_id' => (string) $pp->id]],
            'line_items' => [[
                'quantity' => 1,
                'price_data' => ['currency' => config('portalpay.currency', 'eur'), 'unit_amount' => (int) round($total * 100), 'product_data' => ['name' => mb_substr($name, 0, 250)]],
            ]],
        ];
        if (filter_var((string) ($user->email ?? ''), FILTER_VALIDATE_EMAIL)) $params['customer_email'] = $user->email;
        try {
            $s = StripeClient::createSession($params, 'pp-' . $pp->id);
        } catch (\Throwable $e) {
            Log::channel('single')->error('portal pay start failed', ['pp' => $pp->id, 'e' => $e->getMessage()]);
            $pp->update(['status' => 'failed', 'note' => mb_substr($e->getMessage(), 0, 500)]);
            return ['url' => null, 'pp' => null, 'error' => "Le paiement n'a pas pu être démarré. Réessayez dans un instant."];
        }
        $pp->update(['stripe_session_id' => $s['id'] ?? null]);
        $url = $s['url'] ?? null;
        if (empty($url)) {
            $pp->update(['status' => 'failed', 'note' => 'Réponse Stripe sans adresse de paiement']);
            return ['url' => null, 'pp' => null, 'error' => "Le paiement n'a pas pu être démarré. Réessayez dans un instant."];
        }
        return ['url' => $url, 'pp' => $pp, 'error' => null];
    }

    /**
     * Enregistre le paiement reçu. $session = objet « checkout.session » Stripe (webhook ou relecture via l'API).
     * @return string statut final : paid | paid_review | pending | failed
     */
    public static function settle($ppId, array $session)
    {
        return DB::transaction(function () use ($ppId, $session) {
            $pp = PortalPayment::lockForUpdate()->find($ppId);
            if (!$pp) return 'failed';
            if (in_array($pp->status, ['paid', 'paid_review'], true)) return $pp->status;      // déjà traité : rien à refaire
            if (($session['payment_status'] ?? '') !== 'paid') return $pp->status;
            $cents = (int) round($pp->amount * 100);
            if ((int) ($session['amount_total'] ?? 0) !== $cents || strtolower((string) ($session['currency'] ?? '')) !== strtolower((string) $pp->currency)
                || (string) ($session['metadata']['portal_payment_id'] ?? '') !== (string) $pp->id
                || ($pp->stripe_session_id && ($session['id'] ?? '') !== $pp->stripe_session_id)) {
                $pp->update(['status' => 'paid_review', 'note' => 'ATTENTION : montant ou référence Stripe différents de la tentative. Vérifier dans Stripe avant tout règlement.', 'payment_intent' => $session['payment_intent'] ?? null]);
                Log::channel('single')->error('portal pay mismatch', ['pp' => $pp->id]);
                return 'paid_review';
            }
            $mode = PortalPayConfig::mode();
            $ref = (string) ($session['payment_intent'] ?? $session['id'] ?? '');
            $created = []; $notes = [];
            foreach ($pp->itemsArray() as $it) {
                $inv = Invoice::lockForUpdate()->find($it['invoice_id'] ?? 0);
                if (!$inv || (int) $inv->customer_id !== (int) $pp->customer_id && !self::sameCustomerByCode($inv, $pp->customer_id)) {
                    $notes[] = 'Facture ' . ($it['numdoc'] ?? '?') . ' introuvable ou d\'un autre client : ' . number_format((float) $it['amount'], 2, ',', ' ') . ' € à traiter à la main.';
                    continue;
                }
                $inv->load('payments');
                $rest = round((float) $inv->getRemainingBalanceAttribute(), 2);
                $pay = min(round((float) $it['amount'], 2), $rest);
                if ($pay < 0.01) {
                    $notes[] = 'Facture ' . $inv->numdoc . ' déjà soldée entre-temps : ' . number_format((float) $it['amount'], 2, ',', ' ') . ' € reçus en trop, à rembourser ou à imputer.';
                    continue;
                }
                $p = Payment::create([
                    'payable_id' => $inv->id, 'payable_type' => Invoice::class, 'customer_id' => $inv->customer_id ?: $pp->customer_id,
                    'amount' => $pay, 'payment_date' => Carbon::now(), 'payment_mode' => $mode, 'reference' => $ref,
                    'notes' => 'Paiement en ligne portail (Stripe) - tentative PP' . $pp->id,
                    'lettrage_code' => 'CL-' . $inv->numdoc . '-' . Carbon::now()->format('Ymd') . '-' . str_pad(Payment::max('id') + 1, 4, '0', STR_PAD_LEFT),
                ]);
                $inv->load('payments');
                $inv->update(['paid' => abs($inv->getRemainingBalanceAttribute()) <= 0.01]);
                $created[] = $p->id;
                if ($pay + 0.009 < round((float) $it['amount'], 2)) $notes[] = 'Facture ' . $inv->numdoc . ' : ' . number_format((float) $it['amount'] - $pay, 2, ',', ' ') . ' € reçus en trop.';
            }
            $pp->update([
                'status' => $notes ? 'paid_review' : 'paid', 'paid_at' => Carbon::now(), 'payment_intent' => $session['payment_intent'] ?? null,
                'payment_ids' => json_encode($created), 'note' => $notes ? implode("\n", $notes) : null,
            ]);
            return $pp->status;
        });
    }

    private static function sameCustomerByCode($inv, $customerId)
    {
        // anciennes factures sans customer_id : rattachées par le code client
        if ($inv->customer_id) return false;
        $code = \App\Models\Customer::where('id', $customerId)->value('code');
        return $code && (string) $inv->numclient === (string) $code;
    }

    /** Relit la session chez Stripe (page de retour : ne dépend pas de l'arrivée du webhook). */
    public static function refresh(PortalPayment $pp)
    {
        if (in_array($pp->status, ['paid', 'paid_review'], true) || !$pp->stripe_session_id) return $pp->status;
        try {
            $s = StripeClient::retrieveSession($pp->stripe_session_id);
            if (($s['payment_status'] ?? '') === 'paid') return self::settle($pp->id, $s);
            if (($s['status'] ?? '') === 'expired') { $pp->update(['status' => 'expired']); return 'expired'; }
        } catch (\Throwable $e) {
            Log::channel('single')->warning('portal pay refresh failed', ['pp' => $pp->id, 'e' => $e->getMessage()]);
        }
        return $pp->status;
    }
}
