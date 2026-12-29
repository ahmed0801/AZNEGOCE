<?php

namespace App\Services;

use App\Models\B2bSetting;
use Illuminate\Support\Facades\DB;

/**
 * Réservation « douce » du stock par les commandes du portail (option « Réserver le stock des commandes en attente »).
 *
 * Rien ne sort du stock réel : le stock DISPONIBLE affiché et contrôlé sur le portail devient
 *      stock réel − quantités des commandes portail « à valider » ou « validées » qui n'ont pas encore de bon de livraison.
 * La réservation se libère toute seule : refus / annulation (statut), commande vente supprimée dans l'ERP (jusqu'à « Réessayer »), BL créé (par le portail OU depuis les ventes), commande vente annulée.
 * Rien n'est stocké : tout est calculé à la lecture (aucune colonne à maintenir). Les commandes saisies au comptoir ne réservent rien.
 */
class PortalReservation
{
    private static $on = null;

    public static function enabled()
    {
        if (self::$on === null) {
            try { self::$on = (bool) (B2bSetting::current()->reserve_stock ?? false); } catch (\Throwable $e) { self::$on = false; }
        }
        return self::$on;
    }

    /** Commande portail encore « en réserve » : en attente ou validée, sans BL (ni créé par le portail, ni depuis les ventes). */
    const ACTIVE_SQL = "po.status IN ('pending','validated') AND po.erp_delivery_note_id IS NULL
        AND (po.erp_error IS NULL OR po.erp_error NOT LIKE '%a été supprimée dans l%')
        AND (po.erp_document_id IS NULL OR (
              NOT EXISTS (SELECT 1 FROM delivery_notes dn WHERE dn.sales_order_id = po.erp_document_id)
          AND NOT EXISTS (SELECT 1 FROM sales_orders so WHERE so.id = po.erp_document_id AND so.status IN ('annulé','Annulé','annulée','Annulée','cancelled'))))";

    /** Sous-requête SQL « quantité réservée de l'article » ($itemExpr = colonne de l'article dans la requête englobante). */
    public static function reservedSql($itemExpr = 'items.id')
    {
        return '(SELECT COALESCE(SUM(pl.qty), 0) FROM portal_order_lines pl JOIN portal_orders po ON po.id = pl.order_id '
             . 'WHERE pl.item_id = ' . $itemExpr . ' AND pl.removed = 0 AND ' . self::ACTIVE_SQL . ')';
    }

    /** [item_id => quantité réservée], hors la commande $excludeOrderId. Tableau vide si l'option est désactivée. */
    public static function reservedMap(array $itemIds, $excludeOrderId = null)
    {
        $itemIds = array_values(array_unique(array_filter($itemIds)));
        if (!$itemIds || !self::enabled()) return [];
        $sql = 'SELECT pl.item_id, SUM(pl.qty) AS q FROM portal_order_lines pl JOIN portal_orders po ON po.id = pl.order_id '
             . 'WHERE pl.item_id IN (' . implode(',', array_map('intval', $itemIds)) . ') AND pl.removed = 0 AND ' . self::ACTIVE_SQL;
        $bind = [];
        if ($excludeOrderId) { $sql .= ' AND po.id <> ?'; $bind[] = (int) $excludeOrderId; }
        $sql .= ' GROUP BY pl.item_id';
        $out = [];
        foreach (DB::select($sql, $bind) as $r) $out[(int) $r->item_id] = (float) $r->q;
        return $out;
    }

    /** Stock disponible d'un article : réel (tous magasins) − réservé (si l'option est active). */
    public static function available($itemId, $excludeOrderId = null)
    {
        $real = (float) DB::table('stocks')->where('item_id', $itemId)->sum('quantity');
        if (!self::enabled()) return $real;
        $m = self::reservedMap([$itemId], $excludeOrderId);
        return $real - (isset($m[$itemId]) ? $m[$itemId] : 0);
    }
}
