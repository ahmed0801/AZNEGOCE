<?php

namespace App\Services;

use Illuminate\Support\Facades\Crypt;

/**
 * Réglages du paiement en ligne. Saisis dans l'ERP (Paramètres > Paiement en ligne), stockés dans app_settings ;
 * les deux clés Stripe sont CHIFFRÉES avec la clé de l'application (APP_KEY) et ne sont jamais réaffichées.
 * À défaut, les valeurs du .env (config/portalpay.php) servent de secours.
 */
class PortalPayConfig
{
    public static function enabled()
    {
        $v = AppSettings::get('pay_enabled');
        return $v === null ? (bool) config('portalpay.enabled') : $v === '1';
    }

    private static function secretValue($key, $fallback)
    {
        $raw = AppSettings::get($key);
        if ($raw === null || $raw === '') return trim((string) $fallback);
        try { return trim(Crypt::decryptString($raw)); } catch (\Throwable $e) { return ''; }   // clé APP_KEY changée : on considère « non configuré »
    }

    public static function stripeSecret()  { return self::secretValue('pay_stripe_secret', config('portalpay.stripe_secret')); }
    public static function webhookSecret() { return self::secretValue('pay_webhook_secret', config('portalpay.webhook_secret')); }

    public static function mode()
    {
        $v = trim((string) AppSettings::get('pay_mode', ''));
        return $v !== '' ? $v : (string) config('portalpay.payment_mode');
    }

    public static function minAmount()
    {
        $v = (float) str_replace(',', '.', (string) AppSettings::get('pay_min_amount', ''));
        return max((float) config('portalpay.min_amount', 0.5), $v);   // jamais sous le minimum Stripe
    }

    public static function setSecret($key, $plain)
    {
        AppSettings::set($key, Crypt::encryptString(trim($plain)));
    }

    /** Aperçu masqué d'une clé (jamais la clé entière). */
    public static function mask($secret)
    {
        $n = strlen($secret);
        if ($n === 0) return '';
        if ($n <= 14) return '••••••••';
        return substr($secret, 0, 8) . '••••••••' . substr($secret, -4);
    }

    /** Mode « test » ou « réel », d'après le préfixe de la clé secrète. */
    public static function liveMode()
    {
        $s = self::stripeSecret();
        return $s === '' ? null : (strpos($s, 'sk_live_') === 0 || strpos($s, 'rk_live_') === 0);
    }
}
