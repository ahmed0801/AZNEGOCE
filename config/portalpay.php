<?php

/**
 * Portail : paiement en ligne des factures (Stripe Checkout), alertes de plafond et retours.
 * Valeurs de SECOURS : les clés se saisissent normalement dans l'ERP (Paramètres > Paiement en ligne, chiffrées). Jamais dans le code ni dans un message :
 *   PORTAL_PAY_ENABLED=true
 *   STRIPE_SECRET=sk_live_...            (clé secrète Stripe)
 *   STRIPE_WEBHOOK_SECRET=whsec_...      (secret du point de terminaison webhook)
 *   PORTAL_PAY_MODE="Carte bancaire"     (nom EXACT d'un mode de paiement de l'ERP, de type encaissement)
 */
return [
    'enabled'         => (bool) env('PORTAL_PAY_ENABLED', false),
    'stripe_secret'   => env('STRIPE_SECRET'),
    'webhook_secret'  => env('STRIPE_WEBHOOK_SECRET'),
    'payment_mode'    => env('PORTAL_PAY_MODE', 'Carte bancaire'),
    'currency'        => 'eur',
    'min_amount'      => 0.50,          // minimum accepté par Stripe
    'alert_percent'   => (int) env('PORTAL_CREDIT_ALERT', 80),   // alerte quand le solde atteint ce % du plafond
    'return_days'     => (int) env('PORTAL_RETURN_DAYS', 30),    // délai (jours après livraison) pour demander un retour
];
