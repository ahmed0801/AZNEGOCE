<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Souche de numérotation. Format d'un numéro (identique dans tout l'ERP) : préfixe . suffixe . numéro sur N chiffres.
 *
 * Souche « par année » (year_mode = yearly) : le préfixe / suffixe sont écrits avec {AA} (26) ou {AAAA} (2026).
 * Dès la première lecture de la souche après le 1er janvier, elle passe seule à la nouvelle année :
 * préfixe / suffixe recalculés, compteur remis à start_number. Comme tous les écrans lisent la souche avec
 * Souche::where('type', …)->first(), ils en profitent sans aucune modification.
 */
class Souche extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'prefix', 'last_number', 'number_length', 'suffix', 'type',
        'year_mode', 'prefix_pattern', 'suffix_pattern', 'start_number', 'current_year',
    ];

    /** Types de documents connus : libellé, famille d'affichage, icône. */
    const TYPES = [
        'devis'            => ['Devis',                'Ventes',  'fa-file-alt'],
        'commande_vente'   => ['Commande de vente',    'Ventes',  'fa-shopping-cart'],
        'bon_livraison'    => ['Bon de livraison',     'Ventes',  'fa-truck'],
        'retour_vente'     => ['Retour de vente',      'Ventes',  'fa-undo'],
        'facture_vente'    => ['Facture de vente',     'Ventes',  'fa-file-invoice-dollar'],
        'avoir_vente'      => ['Avoir de vente',       'Ventes',  'fa-receipt'],
        'projet_commande'  => ['Projet de commande',   'Achats',  'fa-clipboard-list'],
        'commande_achat'   => ['Commande d\'achat',    'Achats',  'fa-shopping-bag'],
        'reception_achat'  => ['Réception d\'achat',   'Achats',  'fa-dolly'],
        'retour_achat'     => ['Retour d\'achat',      'Achats',  'fa-undo'],
        'facture_achat'    => ['Facture d\'achat',     'Achats',  'fa-file-invoice-dollar'],
        'avoir_achat'      => ['Avoir d\'achat',       'Achats',  'fa-receipt'],
        'client'           => ['Code client',          'Tiers',   'fa-users'],
        'fournisseur'      => ['Code fournisseur',     'Tiers',   'fa-handshake'],
    ];

    /** Remplace {AA}/{YY} par 26 et {AAAA}/{YYYY} par 2026. */
    public static function render($pattern, $year)
    {
        if ($pattern === null || $pattern === '') return $pattern;
        $year = (int) $year;
        return str_replace(['{AAAA}', '{YYYY}', '{AA}', '{YY}'], [sprintf('%04d', $year), sprintf('%04d', $year), substr(sprintf('%04d', $year), -2), substr(sprintf('%04d', $year), -2)], $pattern);
    }

    public static function hasYearToken($pattern)
    {
        return $pattern !== null && preg_match('/\{(AAAA|AA|YYYY|YY)\}/', $pattern) === 1;
    }

    /** Les colonnes « par année » existent-elles (migration passée) ? */
    public static function yearSupport()
    {
        static $ok = null;
        if ($ok === null) {
            try { $ok = Schema::hasColumn('souches', 'year_mode'); } catch (\Throwable $e) { $ok = false; }
        }
        return $ok;
    }

    protected static function booted()
    {
        static::retrieved(function (Souche $s) { $s->applyYearRollover(); });
    }

    /** Passe à l'année en cours si la souche est « par année » et qu'elle est restée sur une année précédente. */
    public function applyYearRollover($toYear = null)
    {
        if ($this->getAttribute('year_mode') !== 'yearly' || !$this->exists) return false;
        $year = $toYear ? (int) $toYear : (int) now()->format('Y');
        $cur = (int) $this->getAttribute('current_year');
        if ($cur === 0) {                      // jamais initialisée : on fixe l'année sans rien remettre à zéro
            DB::table('souches')->where('id', $this->id)->whereNull('current_year')->update(['current_year' => $year]);
            $this->setRawAttributes(array_merge($this->getAttributes(), ['current_year' => $year]), true);
            return false;
        }
        if ($cur >= $year) return false;

        $prefix = $this->prefix_pattern !== null ? self::render($this->prefix_pattern, $year) : $this->prefix;
        $suffix = $this->suffix_pattern !== null ? self::render($this->suffix_pattern, $year) : $this->suffix;
        $start  = (int) $this->getAttribute('start_number');
        $prev   = ['last_number' => (int) $this->last_number, 'prefix' => $this->prefix, 'suffix' => $this->suffix];

        // mise à jour conditionnelle : si deux requêtes passent en même temps, une seule applique le changement
        $done = DB::table('souches')->where('id', $this->id)->where('current_year', '<', $year)->update([
            'prefix' => $prefix, 'suffix' => $suffix, 'last_number' => $start, 'current_year' => $year, 'updated_at' => now(),
        ]);
        if ($done) {
            try {
                DB::table('souche_rollovers')->insert(['souche_id' => $this->id, 'year' => $cur, 'last_number' => $prev['last_number'],
                    'prefix' => $prev['prefix'], 'suffix' => $prev['suffix'], 'created_at' => now(), 'updated_at' => now()]);
            } catch (\Throwable $e) { /* l'historique ne doit jamais bloquer une vente */ }
            $this->setRawAttributes(array_merge($this->getAttributes(), ['prefix' => $prefix, 'suffix' => $suffix, 'last_number' => $start, 'current_year' => $year]), true);
            return true;
        }
        $fresh = DB::table('souches')->where('id', $this->id)->first();
        if ($fresh) $this->setRawAttributes((array) $fresh, true);
        return false;
    }

    /** Numéro complet pour un compteur donné (aperçu ou génération). */
    public function formatNumber($n)
    {
        return ($this->prefix ?? '') . ($this->suffix ?? '') . str_pad((string) $n, (int) $this->number_length, '0', STR_PAD_LEFT);
    }

    /** Génère le prochain numéro complet basé sur la souche (sans l'enregistrer). */
    public function getNextNumber()
    {
        return $this->formatNumber((int) $this->last_number + 1);
    }

    /** Incrémente le numéro après usage */
    public function incrementNumber()
    {
        $this->increment('last_number');
    }
}
