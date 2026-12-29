<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Réservation du stock par les commandes portail : une case dans les réglages B2B (désactivée par défaut)
 * + un index pour que le calcul du stock disponible reste rapide quand l'historique de commandes grossit.
 */
class AddStockReservationToB2bSettings extends Migration
{
    public function up()
    {
        if (Schema::hasTable('b2b_settings') && !Schema::hasColumn('b2b_settings', 'reserve_stock')) {
            Schema::table('b2b_settings', function (Blueprint $t) {
                $t->boolean('reserve_stock')->default(false);
            });
        }
        try {
            if (Schema::hasTable('portal_order_lines')) DB::statement('CREATE INDEX portal_order_lines_item_id_index ON portal_order_lines (item_id)');
        } catch (\Throwable $e) { /* index déjà présent */ }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'reserve_stock')) {
            Schema::table('b2b_settings', function (Blueprint $t) { $t->dropColumn('reserve_stock'); });
        }
        try { DB::statement('DROP INDEX portal_order_lines_item_id_index ON portal_order_lines'); } catch (\Throwable $e) {}
    }
}
