<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Souches « par année » : remise à zéro automatique au 1er janvier, avec l'année dans le préfixe / suffixe.
 * Ne change rien tant qu'une souche reste en mode « manual » (comportement actuel).
 */
class AddYearSettingsToSouches extends Migration
{
    public function up()
    {
        Schema::table('souches', function (Blueprint $table) {
            $table->string('year_mode', 10)->default('manual')->after('type');   // manual | yearly
            $table->string('prefix_pattern')->nullable()->after('year_mode');     // ex. FA{AA}-
            $table->string('suffix_pattern')->nullable()->after('prefix_pattern'); // ex. {AA}
            $table->unsignedInteger('start_number')->default(0)->after('suffix_pattern'); // dernier n° « fictif » après remise à zéro (0 => 1er doc = 1)
            $table->unsignedSmallInteger('current_year')->nullable()->after('start_number');
        });

        Schema::create('souche_rollovers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('souche_id')->index();
            $table->unsignedSmallInteger('year');            // année qui vient de se terminer
            $table->unsignedInteger('last_number');          // dernier numéro utilisé cette année-là
            $table->string('prefix')->nullable();
            $table->string('suffix')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('souche_rollovers');
        Schema::table('souches', function (Blueprint $table) {
            $table->dropColumn(['year_mode', 'prefix_pattern', 'suffix_pattern', 'start_number', 'current_year']);
        });
    }
}
