<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Articles précis d'un raccourci de « Marques vedettes » (ajoutés à la main ou par import Excel). */
class CreatePortalBrandShortcutItems extends Migration
{
    public function up()
    {
        if (Schema::hasTable('portal_brand_shortcut_items')) return;
        Schema::create('portal_brand_shortcut_items', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->unsignedBigInteger('shortcut_id');
            $t->unsignedBigInteger('item_id');
            $t->string('input_ref', 120)->nullable();   // ce qui était écrit dans le fichier / saisi
            $t->string('via', 20)->nullable();          // code | ref_appel | autre | zero | manuel
            $t->unsignedInteger('position')->default(0);
            $t->timestamps();
            $t->unique(['shortcut_id', 'item_id'], 'pbsi_unique');
            $t->index('item_id', 'pbsi_item');
        });
    }

    public function down()
    {
        Schema::dropIfExists('portal_brand_shortcut_items');
    }
}
