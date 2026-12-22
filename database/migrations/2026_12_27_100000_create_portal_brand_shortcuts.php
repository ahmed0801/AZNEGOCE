<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Raccourcis du portail : l'administrateur crée, par marque vedette, un ou plusieurs raccourcis (titre + filtres préréglés :
 * famille, sous-famille, référence, désignation, top ventes). Le client n'a qu'à cliquer.
 * Reprend les réglages saisis dans les colonnes de la version précédente (portal_featured_brands), s'il y en a.
 */
class CreatePortalBrandShortcuts extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portal_brand_shortcuts')) {
            Schema::create('portal_brand_shortcuts', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('brand_id')->index();
                $t->string('title', 80)->nullable();                 // vide = nom de la marque
                $t->string('category_id', 20)->nullable();
                $t->unsignedBigInteger('subcategory_id')->nullable();
                $t->string('ref_q', 60)->nullable();
                $t->string('ref_mode', 10)->default('starts');
                $t->string('desc_q', 120)->nullable();
                $t->string('desc_mode', 10)->default('contains');
                $t->unsignedSmallInteger('top_n')->default(0);       // 0 = pas de top ventes
                $t->unsignedInteger('position')->default(0);
                $t->boolean('active')->default(true);
                $t->timestamps();
            });
        }

        // reprise des réglages de la version précédente
        if (Schema::hasColumn('portal_featured_brands', 'top_n') && DB::table('portal_brand_shortcuts')->count() === 0) {
            foreach (DB::table('portal_featured_brands')->get() as $r) {
                $has = $r->category_id !== null || $r->subcategory_id !== null || trim((string) $r->ref_q) !== '' || trim((string) $r->desc_q) !== '' || (int) $r->top_n > 0;
                if (!$has) continue;
                DB::table('portal_brand_shortcuts')->insert([
                    'brand_id' => $r->brand_id, 'title' => $r->title, 'category_id' => $r->category_id, 'subcategory_id' => $r->subcategory_id,
                    'ref_q' => $r->ref_q, 'ref_mode' => $r->ref_mode ?: 'starts', 'desc_q' => $r->desc_q, 'desc_mode' => $r->desc_mode ?: 'contains',
                    'top_n' => (int) $r->top_n, 'position' => 1, 'active' => 1, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down()
    {
        Schema::dropIfExists('portal_brand_shortcuts');
    }
}
