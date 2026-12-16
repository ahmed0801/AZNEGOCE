<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Index FULLTEXT sur la désignation des articles : recherche par début de mot (« filt air » -> FILTRE A AIR) sans balayer toute la table.
 * Sans danger : si la version de MySQL ne le permet pas, la migration ne fait rien et le portail garde l'ancienne recherche.
 * Sur ~700 000 lignes la création prend 1 à 3 minutes : à lancer hors des heures d'activité.
 */
class AddFulltextItemsName extends Migration
{
    public function up()
    {
        $row = DB::selectOne('SELECT VERSION() AS v');
        $v = (string) ($row->v ?? '');
        $maria = stripos($v, 'mariadb') !== false;
        preg_match('/(\d+)\.(\d+)\.(\d+)/', $v, $m);
        $num = $m ? ((int) $m[1] * 10000 + (int) $m[2] * 100 + (int) $m[3]) : 0;
        $ok = $maria ? $num >= 100005 : $num >= 50604;          // MariaDB 10.0.5+ / MySQL 5.6.4+ (InnoDB FULLTEXT)
        if (!$ok) { echo "FULLTEXT ignoré (version $v trop ancienne) : ancienne recherche conservée.\n"; return; }

        $exists = DB::select("SELECT 1 FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'items' AND index_name = 'items_name_ft' LIMIT 1");
        if ($exists) return;
        DB::statement('ALTER TABLE items ADD FULLTEXT INDEX items_name_ft (name)');
    }

    public function down()
    {
        try { DB::statement('ALTER TABLE items DROP INDEX items_name_ft'); } catch (\Throwable $e) { }
    }
}
