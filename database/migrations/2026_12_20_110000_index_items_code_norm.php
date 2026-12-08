<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Index sur items.code_norm (colonne calculée par MySQL) : recherche et intégration de stock par référence normalisée, sans balayer toute la table. */
class IndexItemsCodeNorm extends Migration
{
    public function up()
    {
        try {
            if (!Schema::hasColumn('items', 'code_norm')) return;
            $has = DB::select("SELECT COUNT(*) c FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'items' AND column_name = 'code_norm'");
            if (!$has || (int) $has[0]->c === 0) DB::statement('ALTER TABLE items ADD INDEX items_code_norm_idx (code_norm(100))');
        } catch (\Throwable $e) {
            echo "ATTENTION : index code_norm non créé (" . $e->getMessage() . ")\n";
        }
    }

    public function down()
    {
        try { DB::statement('ALTER TABLE items DROP INDEX items_code_norm_idx'); } catch (\Throwable $e) {}
    }
}
