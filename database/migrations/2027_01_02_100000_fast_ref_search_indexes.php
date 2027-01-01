<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Recherche portail « partie d'une référence » rapide :
 *  - index COMPLET sur items.code_norm (l'index existant ne couvre que les 100 premiers caractères) : MySQL peut alors chercher « contient »
 *    en ne lisant que l'index (quelques Mo) au lieu de toutes les lignes articles ;
 *  - colonne calculée tecdoc_norm (référence TecDoc normalisée comme code_norm) + son index : même chose pour la référence TecDoc.
 * Colonnes calculées VIRTUELLES : aucune donnée réécrite, ne jamais les alimenter à la main. Si une étape échoue, le portail continue avec l'ancienne recherche.
 */
class FastRefSearchIndexes extends Migration
{
    private function hasIndex($name)
    {
        $r = DB::select("SELECT COUNT(*) c FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'items' AND index_name = ?", [$name]);
        return $r && (int) $r[0]->c > 0;
    }

    public function up()
    {
        try {
            if (Schema::hasColumn('items', 'code_norm') && !$this->hasIndex('items_code_norm_full_idx')) {
                DB::statement('ALTER TABLE items ADD INDEX items_code_norm_full_idx (code_norm)');
            }
        } catch (\Throwable $e) { echo "ATTENTION : index code_norm complet non créé (" . $e->getMessage() . ")\n"; }

        try {
            if (Schema::hasColumn('items', 'Ref_TecDoc') && !Schema::hasColumn('items', 'tecdoc_norm')) {
                $e = "COALESCE(Ref_TecDoc,'')";
                foreach ([' ', '-', '.', '/', '_'] as $ch) $e = "REPLACE($e,'$ch','')";
                DB::statement("ALTER TABLE items ADD COLUMN tecdoc_norm VARCHAR(100) GENERATED ALWAYS AS (UPPER($e)) VIRTUAL");
            }
            if (Schema::hasColumn('items', 'tecdoc_norm') && !$this->hasIndex('items_tecdoc_norm_idx')) {
                DB::statement('ALTER TABLE items ADD INDEX items_tecdoc_norm_idx (tecdoc_norm)');
            }
        } catch (\Throwable $e) { echo "ATTENTION : colonne/index tecdoc_norm non créés (" . $e->getMessage() . ")\n"; }
    }

    public function down()
    {
        try { DB::statement('ALTER TABLE items DROP INDEX items_tecdoc_norm_idx'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE items DROP COLUMN tecdoc_norm'); } catch (\Throwable $e) {}
        try { DB::statement('ALTER TABLE items DROP INDEX items_code_norm_full_idx'); } catch (\Throwable $e) {}
    }
}
