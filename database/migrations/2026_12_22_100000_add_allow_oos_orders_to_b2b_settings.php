<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Portail : autoriser (ou non) la commande d'articles en rupture de stock. Défaut : oui (comportement actuel). */
class AddAllowOosOrdersToB2bSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'allow_oos_orders')) {
            Schema::table('b2b_settings', function (Blueprint $table) { $table->boolean('allow_oos_orders')->default(true); });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'allow_oos_orders')) {
            Schema::table('b2b_settings', function (Blueprint $table) { $table->dropColumn('allow_oos_orders'); });
        }
    }
}
