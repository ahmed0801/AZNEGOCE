<?php

namespace App\Services;

use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Suppression DÉFINITIVE par lot des articles de la liste filtrée (page Articles).
 *
 * Sécurité :
 *  - il faut au moins un filtre actif (sinon refus) ;
 *  - un article avec historique n'est JAMAIS supprimé (mouvements de stock, stock non nul, lignes de documents, commandes / devis /
 *    retours portail, inventaires, intégrations de stock, autre table qui le référence) : il est compté « bloqué » et conservé ;
 *  - les liaisons sans valeur (lignes de stock à 0, équivalences, favoris, paniers, raccourcis, promotions, historique de prix) sont supprimées avec l'article.
 */
class ArticleBulkDelete
{
    /** Clés de la page Articles qui constituent un filtre. */
    const FILTER_KEYS = ['search', 'brand_id', 'category_id', 'subcategory_id', 'store_id', 'discount_group_id', 'prix_net', 'stock', 'rotation', 'date_from', 'date_to', 'codefournisseur', 'is_active'];

    /** Liaisons supprimées avec l'article : table => [colonnes d'identifiant (item_id) , colonnes de code]. */
    const CLEAN_BY_ID = ['stocks' => 'item_id', 'portal_favorites' => 'item_id', 'portal_cart_items' => 'item_id', 'portal_brand_shortcut_items' => 'item_id', 'portal_promotion_items' => 'item_id', 'item_price_changes' => 'item_id'];

    /** Historiques par item_id : leur présence BLOQUE la suppression. table => libellé */
    const LOCK_BY_ID = ['portal_order_lines' => 'commandes portail', 'portal_quote_lines' => 'devis portail', 'inventory_lines' => 'inventaires', 'stock_integration_lines' => 'intégrations de stock'];

    /** Historiques par code article (en plus de Item::LOCK_TABLES) */
    const LOCK_BY_CODE = ['portal_return_request_lines' => 'retours portail'];

    /** Tables connues (ne pas les traiter comme « autre table »). */
    const KNOWN = ['items', 'stock_movements', 'item_equivalents', 'stocks'];

    private static $memo = [];

    /** Schema::hasTable / hasColumn mémorisés (évite des milliers de requêtes sur une grosse liste). */
    private static function tbl($t)
    {
        $k = 't:' . $t;
        if (!isset(self::$memo[$k])) self::$memo[$k] = Schema::hasTable($t);
        return self::$memo[$k];
    }

    private static function col($t, $c)
    {
        $k = 'c:' . $t . '.' . $c;
        if (!isset(self::$memo[$k])) self::$memo[$k] = Schema::hasColumn($t, $c);
        return self::$memo[$k];
    }

    public static function hasFilter(array $q)
    {
        foreach (self::FILTER_KEYS as $k) {
            if (!array_key_exists($k, $q)) continue;
            $v = $q[$k];
            if (is_array($v) || $v === null || $v === '') continue;
            if ($k === 'prix_net' && !in_array((string) $v, ['0', '1'], true)) continue;
            if ($k === 'stock' && !in_array($v, ['in', 'out', 'low'], true)) continue;
            if ($k === 'rotation' && !in_array($v, ['sold', 'never'], true)) continue;
            return true;
        }
        return false;
    }

    /** Requête des articles de la liste filtrée : MÊMES règles que ItemController@index (à garder identiques). */
    public static function filtered(Request $request)
    {
        $query = Item::query();
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', "{$request->search}%")->orWhere('code', 'like', $request->search);
                RefNormalizer::appel($q, 'ref_appel_norm', RefNormalizer::norm($request->search), mb_strlen(RefNormalizer::norm($request->search)) >= 4);
            });
        }
        if ($request->filled('brand_id')) $query->where('brand_id', $request->brand_id);
        if ($request->filled('category_id')) $query->where('category_id', $request->category_id);
        if ($request->filled('subcategory_id')) $query->where('subcategory_id', $request->subcategory_id);
        if ($request->filled('store_id')) $query->where('store_id', $request->store_id);
        if ($request->filled('discount_group_id')) $query->where('discount_group_id', $request->discount_group_id);
        if (in_array($request->input('prix_net'), ['0', '1'], true)) $query->where('prix_net', (int) $request->input('prix_net'));
        $query->applyStockRotation($request);
        if ($request->filled('codefournisseur')) $query->where('codefournisseur', $request->codefournisseur);
        if ($request->has('is_active') && $request->is_active !== null && $request->is_active !== '') $query->where('is_active', $request->is_active);
        return $query;
    }

    /** Résumé lisible des filtres actifs. */
    public static function describe(Request $r)
    {
        $out = [];
        $name = function ($table, $col, $id) { try { $v = DB::table($table)->where($col, $id)->value('name'); return $v ?: $id; } catch (\Throwable $e) { return $id; } };
        if ($r->filled('search')) $out[] = 'Recherche : ' . mb_substr((string) $r->search, 0, 40);
        if ($r->filled('brand_id')) $out[] = 'Marque : ' . $name('brands', 'id', $r->brand_id);
        if ($r->filled('category_id')) $out[] = 'Famille : ' . $name('item_categories', 'id', $r->category_id);
        if ($r->filled('subcategory_id')) $out[] = 'Sous-famille : ' . $name('item_subcategories', 'id', $r->subcategory_id);
        if ($r->filled('store_id')) $out[] = 'Magasin : ' . $name('stores', 'id', $r->store_id);
        if ($r->filled('discount_group_id')) $out[] = 'Groupe remise : ' . $name('discount_groups', 'id', $r->discount_group_id);
        if ($r->filled('codefournisseur')) $out[] = 'Fournisseur : ' . $name('suppliers', 'code', $r->codefournisseur);
        if (in_array($r->input('prix_net'), ['0', '1'], true)) $out[] = 'Prix net : ' . ($r->input('prix_net') === '1' ? 'oui' : 'non');
        if ($r->has('is_active') && $r->is_active !== null && $r->is_active !== '') $out[] = 'Statut : ' . ($r->is_active ? 'vente autorisée' : 'vente bloquée');
        if (in_array($r->input('stock'), ['in', 'out', 'low'], true)) $out[] = 'Stock : ' . ['in' => 'en stock', 'out' => 'épuisé', 'low' => 'sous le minimum'][$r->input('stock')];
        if (in_array($r->input('rotation'), ['sold', 'never'], true)) $out[] = 'Rotation : ' . ($r->input('rotation') === 'sold' ? 'vendus' : 'jamais vendus');
        if ($r->filled('date_from')) $out[] = 'Du : ' . mb_substr((string) $r->date_from, 0, 10);
        if ($r->filled('date_to')) $out[] = 'Au : ' . mb_substr((string) $r->date_to, 0, 10);
        return $out;
    }

    /** Tables (hors connues) qui ont une colonne item_id / article_code : filet de sécurité contre une référence oubliée. */
    private static $unknown = null;

    private static function unknownRefs()
    {
        if (self::$unknown !== null) return self::$unknown;
        $known = array_merge(self::KNOWN, array_keys(self::CLEAN_BY_ID), array_keys(self::LOCK_BY_ID), array_keys(self::LOCK_BY_CODE), array_keys(Item::LOCK_TABLES),
            ['item_bulk_deletions']);
        $out = [];
        try {
            foreach (DB::select("select table_name as t, column_name as c from information_schema.columns where table_schema = database() and column_name in ('item_id','article_code')") as $r) {
                $t = $r->t ?? $r->TABLE_NAME ?? null; $c = $r->c ?? $r->COLUMN_NAME ?? null;
                if ($t && $c && !in_array($t, $known, true)) $out[] = [$t, $c];
            }
        } catch (\Throwable $e) { /* base sans information_schema : on se limite aux tables connues */ }
        return self::$unknown = $out;
    }

    /**
     * Raisons de blocage pour un paquet d'articles. $items : [id => code].
     * Retourne [id => [libellés]] (absent = supprimable).
     */
    public static function locks(array $items)
    {
        $ids = array_keys($items); $codes = array_values($items);
        $byCode = array_flip($items);              // code => id
        $res = [];
        $add = function ($id, $label) use (&$res) { if (!isset($res[$id]) || !in_array($label, $res[$id], true)) $res[$id][] = $label; };
        if (!$ids) return $res;

        foreach (DB::table('stock_movements')->whereIn('item_id', $ids)->distinct()->pluck('item_id') as $id) $add($id, 'mouvements de stock');
        foreach (DB::table('stocks')->whereIn('item_id', $ids)->where('quantity', '<>', 0)->distinct()->pluck('item_id') as $id) $add($id, 'stock non nul');

        foreach (Item::LOCK_TABLES as $t => $label) {
            if (self::tbl($t) && self::col($t, 'article_code')) {
                foreach (DB::table($t)->whereIn('article_code', $codes)->distinct()->pluck('article_code') as $c) if (isset($byCode[$c])) $add($byCode[$c], 'documents (' . $label . ')');
            }
        }
        foreach (self::LOCK_BY_CODE as $t => $label) {
            if (self::tbl($t) && self::col($t, 'article_code')) {
                foreach (DB::table($t)->whereIn('article_code', $codes)->distinct()->pluck('article_code') as $c) if (isset($byCode[$c])) $add($byCode[$c], $label);
            }
        }
        foreach (self::LOCK_BY_ID as $t => $label) {
            if (self::tbl($t) && self::col($t, 'item_id')) {
                foreach (DB::table($t)->whereIn('item_id', $ids)->distinct()->pluck('item_id') as $id) $add($id, $label);
            }
        }
        foreach (self::unknownRefs() as $tc) {
            list($t, $c) = $tc;
            if ($c === 'item_id') { foreach (DB::table($t)->whereIn('item_id', $ids)->distinct()->pluck('item_id') as $id) $add($id, 'autre table (' . $t . ')'); }
            else { foreach (DB::table($t)->whereIn('article_code', $codes)->distinct()->pluck('article_code') as $cd) if (isset($byCode[$cd])) $add($byCode[$cd], 'autre table (' . $t . ')'); }
        }
        return $res;
    }

    /** Supprime DÉFINITIVEMENT ces articles (déjà contrôlés) et leurs liaisons sans valeur. Retourne le nombre supprimé. */
    public static function purge(array $items)
    {
        if (!$items) return 0;
        $ids = array_keys($items); $codes = array_values($items);
        return DB::transaction(function () use ($ids, $codes) {
            foreach (self::CLEAN_BY_ID as $t => $col) {
                if (self::tbl($t) && self::col($t, $col)) DB::table($t)->whereIn($col, $ids)->delete();
            }
            if (self::tbl('item_equivalents')) {
                $q = DB::table('item_equivalents')->where(function ($w) use ($ids, $codes) {
                    $w->whereIn('item_id', $ids)->orWhereIn('equivalent_item_id', $ids);
                    if (self::col('item_equivalents', 'item_code')) $w->orWhereIn('item_code', $codes)->orWhereIn('equivalent_code', $codes);
                });
                $q->delete();
            }
            return DB::table('items')->whereIn('id', $ids)->delete();
        });
    }
}
