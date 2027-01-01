<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Portail : affichage des articles hors stock par marque (défaut « show » = comportement d'origine, rien ne change tant qu'on ne règle rien). */
class AddOosVisibilityToB2bSettings extends Migration
{
    public function up()
    {
        Schema::table('b2b_settings', function (Blueprint $t) {
            if (!Schema::hasColumn('b2b_settings', 'oos_default')) $t->string('oos_default', 8)->default('show');
            if (!Schema::hasColumn('b2b_settings', 'oos_brand_ids')) $t->text('oos_brand_ids')->nullable();
        });
    }

    public function down()
    {
        Schema::table('b2b_settings', function (Blueprint $t) {
            foreach (['oos_default', 'oos_brand_ids'] as $c) if (Schema::hasColumn('b2b_settings', $c)) $t->dropColumn($c);
        });
    }
}
