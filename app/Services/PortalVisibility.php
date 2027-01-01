<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Visibilité des articles EN RUPTURE dans le catalogue du portail, par marque (Paramètres du portail > Stock).
 *
 *  oos_default = 'show' : tous les articles sont affichés, même hors stock (comportement d'origine) ;
 *                         les marques de la liste oos_brand_ids sont l'EXCEPTION : leurs articles hors stock sont masqués.
 *  oos_default = 'hide' : les articles hors stock sont masqués ;
 *                         les marques de la liste sont l'EXCEPTION : leurs articles hors stock restent affichés.
 * « Hors stock » = stock vu par le portail (stock réel, moins les réservations si l'option est active), comme l'étiquette « Rupture ».
 * Un article sans marque suit le réglage par défaut.
 */
class PortalVisibility
{
    private static $cfg = null;

    /** ['mode' => 'show'|'hide', 'ids' => [int marque, ...]] */
    public static function config()
    {
        if (self::$cfg !== null) return self::$cfg;
        $c = ['mode' => 'show', 'ids' => []];
        try {
            if (PortalSchema::hasColumn('b2b_settings', 'oos_default')) {
                $r = DB::table('b2b_settings')->first(['oos_default', 'oos_brand_ids']);
                if ($r) $c = ['mode' => self::mode($r->oos_default), 'ids' => self::ids($r->oos_brand_ids)];
            }
        } catch (\Throwable $e) { /* colonnes absentes (migration non passée) : comportement d'origine */ }
        return self::$cfg = $c;
    }

    /** À appeler après un changement de réglage (et dans les tests). */
    public static function reset() { self::$cfg = null; }

    public static function mode($v) { return $v === 'hide' ? 'hide' : 'show'; }

    /** « 12, 45,x,12 » ou tableau -> [12, 45] (entiers positifs uniques, triés). */
    public static function ids($v)
    {
        if (is_string($v)) $v = preg_split('/[\s,;]+/', $v);
        $out = [];
        foreach ((array) $v as $x) { $i = (int) $x; if ($i > 0) $out[$i] = $i; }
        ksort($out);
        return array_values($out);
    }

    /** Le filtre est-il actif ? (mode « show » sans aucune marque : rien à filtrer.) */
    public static function active(array $c = null)
    {
        $c = $c ?: self::config();
        return $c['mode'] === 'hide' || !empty($c['ids']);
    }

    /** Empreinte du réglage : à mettre dans les clés de cache, pour qu'un changement de réglage soit immédiatement pris en compte. */
    public static function sig(array $c = null)
    {
        $c = $c ?: self::config();
        return self::active($c) ? substr(md5($c['mode'] . ':' . implode(',', $c['ids'])), 0, 8) : '';
    }

    /**
     * Condition SQL « article visible » pour la table d'alias $alias, ou null si rien à filtrer.
     * Le test de marque passe AVANT le calcul du stock : le stock n'est évalué que pour les marques concernées.
     */
    public static function sql($alias = 'items', array $c = null)
    {
        $c = $c ?: self::config();
        if (!self::active($c)) return null;
        $stock = str_replace('items.id', $alias . '.id', PortalCatalogService::stockSql()) . ' > 0';
        $list = implode(',', array_map('intval', $c['ids']));
        if ($c['mode'] === 'show') {   // exceptions = marques dont on masque les articles hors stock
            return '(' . $alias . '.brand_id IS NULL OR ' . $alias . '.brand_id NOT IN (' . $list . ') OR ' . $stock . ')';
        }
        // défaut « masquer » : exceptions = marques dont on garde l'affichage hors stock
        return $list === '' ? '(' . $stock . ')' : '(' . $alias . '.brand_id IN (' . $list . ') OR ' . $stock . ')';
    }

    /** Ajoute la condition à une requête (Query Builder ou Eloquent). Retourne la requête. */
    public static function apply($qb, $alias = 'items')
    {
        $sql = self::sql($alias);
        if ($sql !== null) $qb->whereRaw($sql);
        return $qb;
    }
}
