<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class B2bSetting extends Model
{
    protected $table = 'b2b_settings';
    protected $guarded = ['id'];

    protected $casts = [
        'portal_enabled'    => 'boolean',
        'auto_validate'     => 'boolean',
        'block_over_credit' => 'boolean',
        'allow_particulier' => 'boolean',
        'show_prices'       => 'boolean',
        'show_prices_oos'   => 'boolean',
        'allow_oos_orders'  => 'boolean',
        'show_stock'        => 'boolean',
        'auto_print'        => 'boolean',
        'notify_new_order'  => 'boolean',
        'portal_show_erp_quotes' => 'boolean',
        'reserve_stock'     => 'boolean',
        'margin_guard'      => 'boolean',
        'min_margin_percent' => 'float',
        'min_order_amount'  => 'float',
        'agent_last_seen'   => 'datetime',
        'agent_printers'    => 'array',
        'print_options'     => 'array',
    ];

    const BOOLEANS = ['portal_enabled', 'auto_validate', 'block_over_credit', 'allow_particulier',
                      'show_prices', 'show_prices_oos', 'allow_oos_orders', 'show_stock', 'auto_print', 'notify_new_order', 'margin_guard', 'portal_show_erp_quotes', 'reserve_stock'];

    /** Contenu du bon de préparation A4 (cases à cocher de la page Impression). */
    const PRINT_OPTION_DEFAULTS = ['prices' => true, 'brand' => true, 'checkbox' => true, 'note' => true, 'mode' => true];

    public function printOptions()
    {
        $o = is_array($this->print_options) ? $this->print_options : [];
        $out = [];
        foreach (self::PRINT_OPTION_DEFAULTS as $k => $d) $out[$k] = array_key_exists($k, $o) ? (bool) $o[$k] : $d;
        return $out;
    }

    /** La ligne unique de paramètres (créée avec les valeurs par défaut au premier appel). */
    public static function current()
    {
        $s = static::first();
        if (!$s) {
            $company = null;
            try { $company = \App\Models\CompanyInformation::first(); } catch (\Throwable $e) {}
            $s = static::create([
                'company_name' => $company ? $company->name : null,
                'phone'        => $company ? $company->phone : null,
                'email'        => $company ? $company->email : null,
                'address'      => $company ? $company->address : null,
            ]);
        }
        return $s;
    }

    /** Prix visibles pour les articles en rupture ? (vrai tant que la colonne n'existe pas / n'est pas renseignée) */
    public function showsOosPrices()
    {
        $v = $this->getAttributes();
        return !array_key_exists('show_prices_oos', $v) || $v['show_prices_oos'] === null || (bool) $v['show_prices_oos'];
    }

    /** Commande d'articles en rupture autorisée ? (vrai tant que la colonne n'existe pas / n'est pas renseignée) */
    public function allowsOosOrders()
    {
        $v = $this->getAttributes();
        return !array_key_exists('allow_oos_orders', $v) || $v['allow_oos_orders'] === null || (bool) $v['allow_oos_orders'];
    }

    /** Portail « devis seulement » : seules les demandes de devis (+ mot de passe / déconnexion) sont accessibles. */
    public function quotesOnly()
    {
        return ($this->portal_mode ?? 'full') === 'quotes';
    }

    /** Nom de la route d'accueil du portail selon le mode. */
    public function homeRoute()
    {
        return $this->quotesOnly() ? 'portal.quotes' : 'portal.catalog';
    }

    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset($this->logo_path) : null;
    }
}
