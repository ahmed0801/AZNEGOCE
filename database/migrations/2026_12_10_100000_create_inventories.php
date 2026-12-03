<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Module Inventaire : un inventaire (en-tête) + ses lignes de comptage (stock théorique figé au lancement, quantité comptée). */
class CreateInventories extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('inventories')) {
            Schema::create('inventories', function (Blueprint $t) {
                $t->id();
                $t->string('number', 30)->nullable()->unique();
                $t->string('label')->nullable();
                $t->unsignedBigInteger('store_id')->index();
                $t->string('category_id', 20)->nullable();               // (ancien critère unique, conservé)
                $t->string('scope', 12)->default('stocked');          // stocked = articles avec stock dans le magasin, all = tous les articles actifs
                $t->string('status', 12)->default('en_cours')->index(); // en_cours | valide | annule
                $t->boolean('uncounted_to_zero')->default(false);
                $t->text('filters')->nullable();                      // critères choisis à la création (JSON)
                $t->string('summary', 500)->nullable();               // critères en clair, pour l'affichage
                $t->unsignedBigInteger('created_by')->nullable();
                $t->unsignedBigInteger('validated_by')->nullable();
                $t->timestamp('validated_at')->nullable();
                $t->decimal('gap_value', 14, 2)->default(0);          // valeur de l'écart (au coût net), figée à la validation
                $t->text('note')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('inventory_lines')) {
            Schema::create('inventory_lines', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('inventory_id');
                $t->unsignedBigInteger('item_id');
                $t->decimal('theoretical', 12, 2)->default(0);        // stock du magasin au lancement de l'inventaire
                $t->decimal('counted', 12, 2)->nullable();            // null = pas encore compté
                $t->decimal('cost', 12, 4)->default(0);               // coût net unitaire au lancement
                $t->timestamp('counted_at')->nullable();
                $t->decimal('applied_delta', 12, 2)->nullable();      // écart réellement appliqué au stock à la validation
                $t->timestamps();
                $t->unique(['inventory_id', 'item_id']);
                $t->index('item_id');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('inventory_lines');
        Schema::dropIfExists('inventories');
    }
}
