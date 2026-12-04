<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Portail : afficher (ou non) les prix des articles en rupture de stock. Défaut : oui (comportement actuel). */
class AddShowPricesOosToB2bSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'show_prices_oos')) {
            Schema::table('b2b_settings', function (Blueprint $table) { $table->boolean('show_prices_oos')->default(true); });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'show_prices_oos')) {
            Schema::table('b2b_settings', function (Blueprint $table) { $table->dropColumn('show_prices_oos'); });
        }
    }
}
