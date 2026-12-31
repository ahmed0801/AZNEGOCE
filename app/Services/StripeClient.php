<?php

namespace App\Services;

/** Client Stripe minimal (API REST via Guzzle, sans SDK) : sessions Checkout + vérification de signature des webhooks. */
class StripeClient
{
    public static function secret()
    {
        return PortalPayConfig::stripeSecret();
    }

    public static function configured()
    {
        return self::secret() !== '' && PortalPayConfig::webhookSecret() !== '';
    }

    private static function http()
    {
        return new \GuzzleHttp\Client(['base_uri' => 'https://api.stripe.com', 'timeout' => 20, 'http_errors' => false]);
    }

    private static function decode($resp)
    {
        $body = json_decode((string) $resp->getBody(), true);
        if ($resp->getStatusCode() >= 400 || !is_array($body)) {
            $msg = is_array($body) && isset($body['error']['message']) ? $body['error']['message'] : ('HTTP ' . $resp->getStatusCode());
            throw new \RuntimeException('Stripe : ' . $msg);
        }
        return $body;
    }

    /** Crée une session Checkout (paiement unique). $params : tableau imbriqué au format Stripe. */
    public static function createSession(array $params, $idempotencyKey)
    {
        $resp = self::http()->post('/v1/checkout/sessions', [
            'headers' => ['Authorization' => 'Bearer ' . self::secret(), 'Idempotency-Key' => $idempotencyKey],
            'form_params' => $params,
        ]);
        return self::decode($resp);
    }

    /** Test de la clé secrète (lecture du solde Stripe). @return array [ok(bool), message] */
    public static function ping()
    {
        if (self::secret() === '') return [false, 'Clé secrète manquante.'];
        try {
            $resp = self::http()->get('/v1/balance', ['headers' => ['Authorization' => 'Bearer ' . self::secret()]]);
            $body = json_decode((string) $resp->getBody(), true);
            if ($resp->getStatusCode() === 200 && is_array($body)) return [true, !empty($body['livemode']) ? 'Connexion réussie (mode RÉEL).' : 'Connexion réussie (mode TEST).'];
            return [false, 'Stripe refuse la clé : ' . (is_array($body) && isset($body['error']['message']) ? $body['error']['message'] : 'HTTP ' . $resp->getStatusCode())];
        } catch (\Throwable $e) {
            return [false, 'Stripe injoignable depuis le serveur.'];
        }
    }

    public static function retrieveSession($id)
    {
        $resp = self::http()->get('/v1/checkout/sessions/' . rawurlencode($id), ['headers' => ['Authorization' => 'Bearer ' . self::secret()]]);
        return self::decode($resp);
    }

    /** Vérifie l'en-tête « Stripe-Signature » (HMAC SHA-256 de « horodatage.corps »), avec tolérance d'horloge. */
    public static function verifySignature($payload, $header, $secret, $tolerance = 300)
    {
        if (!$header || !$secret) return false;
        $t = null; $sigs = [];
        foreach (explode(',', (string) $header) as $part) {
            $kv = explode('=', trim($part), 2);
            if (count($kv) !== 2) continue;
            if ($kv[0] === 't') $t = $kv[1];
            if ($kv[0] === 'v1') $sigs[] = $kv[1];
        }
        if ($t === null || !ctype_digit((string) $t) || !$sigs) return false;
        if (abs(time() - (int) $t) > $tolerance) return false;
        $expected = hash_hmac('sha256', $t . '.' . $payload, $secret);
        foreach ($sigs as $s) { if (hash_equals($expected, $s)) return true; }
        return false;
    }
}
