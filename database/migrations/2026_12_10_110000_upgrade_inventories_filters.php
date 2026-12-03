<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Met à niveau la table « inventories » créée par la première version : critères multiples + famille en texte (les familles ont un code texte, ex. NU01). */
class UpgradeInventoriesFilters extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('inventories')) return;
        if (!Schema::hasColumn('inventories', 'filters')) {
            Schema::table('inventories', function (Blueprint $t) {
                $t->text('filters')->nullable();
                $t->string('summary', 500)->nullable();
            });
        }
        $c = DB::selectOne("SELECT DATA_TYPE AS t FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'inventories' AND COLUMN_NAME = 'category_id'");
        if ($c && in_array(strtolower($c->t), ['bigint', 'int', 'smallint', 'mediumint', 'tinyint'], true)) {
            DB::statement('ALTER TABLE inventories MODIFY category_id VARCHAR(20) NULL');
        }
    }

    public function down()
    {
        // rien à défaire : colonnes additionnelles sans danger
    }
}
