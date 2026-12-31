<?php

namespace App\Http\Controllers;

use App\Models\PaymentMode;
use App\Services\AppSettings;
use App\Services\PortalPayConfig;
use App\Services\StripeClient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** ERP : Paramètres > Paiement en ligne (clés Stripe chiffrées, mode de paiement ERP, montant minimum). */
class PortalPaySettingsController extends Controller
{
    private function canEdit()
    {
        $u = auth()->user();
        return $u && $u->role !== 'vendeur' && (!method_exists($u, 'hasPermission') || $u->hasPermission('edit_settings'));
    }

    public function index()
    {
        if (!$this->canEdit()) abort(403);
        $authorized = 0;
        try { $authorized = (int) DB::table('customer_b2b_settings')->where('online_payment', 1)->count(); } catch (\Throwable $e) {}
        $modes = [];
        try { $modes = PaymentMode::where('type', 'encaissement')->orderBy('name')->pluck('name')->all(); } catch (\Throwable $e) {}
        return view('settings.online_payment', [
            'enabled' => PortalPayConfig::enabled(), 'mode' => PortalPayConfig::mode(), 'modes' => $modes,
            'minAmount' => PortalPayConfig::minAmount(),
            'secretMask' => PortalPayConfig::mask(PortalPayConfig::stripeSecret()), 'webhookMask' => PortalPayConfig::mask(PortalPayConfig::webhookSecret()),
            'live' => PortalPayConfig::liveMode(), 'authorized' => $authorized,
            'webhookUrl' => (config('portal.domain') ? 'https://' . config('portal.domain') : url('/portail')) . '/stripe/webhook',
            'modeExists' => in_array(PortalPayConfig::mode(), $modes, true),
        ]);
    }

    public function save(Request $request)
    {
        if (!$this->canEdit()) return redirect()->route('onlinepay.settings')->with('error', "Vous n'avez pas l'autorisation de modifier ces réglages.");
        $v = $request->validate([
            'stripe_secret' => ['nullable', 'string', 'max:300', 'regex:/^(sk|rk)_(test|live)_[A-Za-z0-9_]+$/'],
            'webhook_secret' => ['nullable', 'string', 'max:300', 'regex:/^whsec_[A-Za-z0-9_+\/=\-]+$/'],
            'pay_mode' => 'required|string|max:100', 'min_amount' => 'nullable|numeric|min:0|max:100000',
        ], ['stripe_secret.regex' => 'La clé secrète doit commencer par sk_test_ ou sk_live_ (clé restreinte : rk_…).', 'webhook_secret.regex' => 'Le secret du webhook doit commencer par whsec_.']);
        try {
            AppSettings::set('pay_enabled', $request->boolean('enabled') ? '1' : '0');
            AppSettings::set('pay_mode', trim($v['pay_mode']));
            AppSettings::set('pay_min_amount', isset($v['min_amount']) ? (string) $v['min_amount'] : '');
            if (!empty($v['stripe_secret'])) PortalPayConfig::setSecret('pay_stripe_secret', $v['stripe_secret']);
            if (!empty($v['webhook_secret'])) PortalPayConfig::setSecret('pay_webhook_secret', $v['webhook_secret']);
            if ($request->boolean('clear_keys')) { AppSettings::set('pay_stripe_secret', ''); AppSettings::set('pay_webhook_secret', ''); }
        } catch (\Throwable $e) {
            return redirect()->route('onlinepay.settings')->with('error', "Enregistrement impossible : la migration « app_settings » a-t-elle été lancée ?");
        }
        return redirect()->route('onlinepay.settings')->with('success', 'Réglages enregistrés.');
    }

    public function test()
    {
        if (!$this->canEdit()) abort(403);
        list($ok, $msg) = StripeClient::ping();
        return redirect()->route('onlinepay.settings')->with($ok ? 'success' : 'error', $msg);
    }
}
