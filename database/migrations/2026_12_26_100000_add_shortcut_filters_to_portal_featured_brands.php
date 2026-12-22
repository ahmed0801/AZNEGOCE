<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * « Raccourcis » du portail : filtres préréglés par marque vedette (titre, famille, sous-famille, référence,
 * désignation, top ventes). Le client les retrouve préremplis dans la fenêtre du raccourci et peut les modifier.
 */
class AddShortcutFiltersToPortalFeaturedBrands extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portal_featured_brands')) return;
        Schema::table('portal_featured_brands', function (Blueprint $t) {
            if (!Schema::hasColumn('portal_featured_brands', 'title'))          $t->string('title', 80)->nullable();
            if (!Schema::hasColumn('portal_featured_brands', 'category_id'))    $t->string('category_id', 20)->nullable();
            if (!Schema::hasColumn('portal_featured_brands', 'subcategory_id')) $t->unsignedBigInteger('subcategory_id')->nullable();
            if (!Schema::hasColumn('portal_featured_brands', 'ref_q'))          $t->string('ref_q', 60)->nullable();
            if (!Schema::hasColumn('portal_featured_brands', 'ref_mode'))       $t->string('ref_mode', 10)->default('starts');
            if (!Schema::hasColumn('portal_featured_brands', 'desc_q'))         $t->string('desc_q', 120)->nullable();
            if (!Schema::hasColumn('portal_featured_brands', 'desc_mode'))      $t->string('desc_mode', 10)->default('contains');
            if (!Schema::hasColumn('portal_featured_brands', 'top_n'))          $t->unsignedSmallInteger('top_n')->default(0);   // 0 = pas de top ventes
        });
    }

    public function down()
    {
        if (!Schema::hasTable('portal_featured_brands')) return;
        Schema::table('portal_featured_brands', function (Blueprint $t) {
            foreach (['title', 'category_id', 'subcategory_id', 'ref_q', 'ref_mode', 'desc_q', 'desc_mode', 'top_n'] as $c) {
                if (Schema::hasColumn('portal_featured_brands', $c)) $t->dropColumn($c);
            }
        });
    }
}
