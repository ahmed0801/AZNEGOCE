<?php

namespace App\Http\Controllers;

use App\Models\PortalPayment;
use App\Services\PortalPaymentService;
use App\Services\StripeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/** Point de terminaison des webhooks Stripe (sans session ni CSRF : authentifié par la signature Stripe). */
class StripeWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->getContent();
        if (!StripeClient::verifySignature($payload, $request->header('Stripe-Signature'), \App\Services\PortalPayConfig::webhookSecret())) {
            return response('signature invalide', 400);
        }
        $event = json_decode($payload, true);
        if (!is_array($event) || empty($event['type'])) return response('ok', 200);
        $obj = $event['data']['object'] ?? [];
        $ppId = (int) ($obj['metadata']['portal_payment_id'] ?? 0);
        if (!$ppId) return response('ok', 200);                      // pas un paiement du portail
        try {
            switch ($event['type']) {
                case 'checkout.session.completed':
                case 'checkout.session.async_payment_succeeded':
                    PortalPaymentService::settle($ppId, $obj);
                    break;
                case 'checkout.session.expired':
                case 'checkout.session.async_payment_failed':
                    PortalPayment::where('id', $ppId)->where('status', 'pending')->update(['status' => $event['type'] === 'checkout.session.expired' ? 'expired' : 'failed']);
                    break;
            }
        } catch (\Throwable $e) {
            Log::channel('single')->error('stripe webhook failed', ['type' => $event['type'], 'pp' => $ppId, 'e' => $e->getMessage()]);
            return response('erreur', 500);                          // Stripe réessaiera
        }
        return response('ok', 200);
    }
}
