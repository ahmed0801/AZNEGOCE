<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Index de couverture pour les compteurs marques/familles du portail (GROUP BY sur ~650 000 articles) :
 * MySQL répond alors depuis l'index seul, sans lire les lignes de la table. N'ajoute que ce qui manque.
 */
class AddPortalSpeedIndexes extends Migration
{
    private function has($table, $name)
    {
        return !empty(DB::select("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$name]));
    }

    public function up()
    {
        try {
            if (!$this->has('items', 'items_portal_facets_idx')) {
                DB::statement('ALTER TABLE `items` ADD INDEX `items_portal_facets_idx` (`is_active`, `brand_id`, `category_id`, `subcategory_id`)');
            }
        } catch (\Throwable $e) { \Log::warning('index items_portal_facets_idx : ' . $e->getMessage()); }
    }

    public function down()
    {
        try { if ($this->has('items', 'items_portal_facets_idx')) DB::statement('ALTER TABLE `items` DROP INDEX `items_portal_facets_idx`'); } catch (\Throwable $e) { }
    }
}
