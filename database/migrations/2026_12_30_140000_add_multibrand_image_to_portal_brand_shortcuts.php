<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Raccourcis du portail : plusieurs marques par raccourci + image propre au raccourci.
 *  - extra_brand_ids : marques ajoutées à la marque d'ancrage (brand_id), séparées par des virgules ("12,45")
 *  - image_path      : image du raccourci (relative à public/)
 *  - image_mode      : 'logo' (logo de la marque, comportement actuel) | 'image' (image du raccourci) | 'none' (initiale)
 * Les raccourcis existants ne changent pas : 'logo', aucune marque supplémentaire.
 */
class AddMultibrandImageToPortalBrandShortcuts extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portal_brand_shortcuts')) return;
        Schema::table('portal_brand_shortcuts', function (Blueprint $t) {
            if (!Schema::hasColumn('portal_brand_shortcuts', 'extra_brand_ids')) $t->string('extra_brand_ids', 255)->nullable();
            if (!Schema::hasColumn('portal_brand_shortcuts', 'image_path'))      $t->string('image_path', 255)->nullable();
            if (!Schema::hasColumn('portal_brand_shortcuts', 'image_mode'))      $t->string('image_mode', 10)->default('logo');
        });
    }

    public function down()
    {
        if (!Schema::hasTable('portal_brand_shortcuts')) return;
        Schema::table('portal_brand_shortcuts', function (Blueprint $t) {
            foreach (['extra_brand_ids', 'image_path', 'image_mode'] as $c) {
                if (Schema::hasColumn('portal_brand_shortcuts', $c)) $t->dropColumn($c);
            }
        });
    }
}
