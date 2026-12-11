<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Référence d'appel : référence sous laquelle clients et vendeurs demandent la pièce (ancien code, OE, code court…). Une seule par article.
 * ref_appel_norm est CALCULÉE par MySQL (comme code_norm) : majuscules, sans espaces, tirets, points, barres ni tirets bas.
 * Nécessite MySQL 5.7+ / MariaDB 10.2+ ; sans elle, le champ s'enregistre mais n'est pas cherchable (la recherche détecte l'absence de la colonne).
 */
class AddRefAppelToItems extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('items', 'ref_appel')) {
            Schema::table('items', function (Blueprint $t) { $t->string('ref_appel', 100)->nullable(); });
        }
        try {
            if (!Schema::hasColumn('items', 'ref_appel_norm')) {
                $e = "COALESCE(ref_appel,'')";
                foreach ([' ', '-', '.', '/', '_'] as $ch) $e = "REPLACE($e,'$ch','')";
                DB::statement('ALTER TABLE items ADD COLUMN ref_appel_norm VARCHAR(100) GENERATED ALWAYS AS (UPPER(' . $e . ')) STORED');
            }
            $has = DB::select("SELECT COUNT(*) c FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'items' AND column_name = 'ref_appel_norm'");
            if (!$has || (int) $has[0]->c === 0) DB::statement('ALTER TABLE items ADD INDEX items_ref_appel_norm_idx (ref_appel_norm)');
        } catch (\Throwable $e) {
            echo "ATTENTION : colonne de recherche ref_appel_norm non créée (" . $e->getMessage() . ")\n";
        }
    }

    public function down()
    {
        try { DB::statement('ALTER TABLE items DROP COLUMN ref_appel_norm'); } catch (\Throwable $e) {}
        if (Schema::hasColumn('items', 'ref_appel')) Schema::table('items', function (Blueprint $t) { $t->dropColumn('ref_appel'); });
    }
}
