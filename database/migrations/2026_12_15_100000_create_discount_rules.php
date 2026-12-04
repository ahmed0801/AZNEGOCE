<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Règles de remise d'un GROUPE REMISE CLIENT : filtres (famille, marque, fournisseur…) -> remise %. */
class CreateDiscountRules extends Migration
{
    public function up()
    {
        if (Schema::hasTable('discount_rules')) return;
        Schema::create('discount_rules', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('discount_group_id')->index();   // groupe remise de type « client »
            $table->string('name', 120);
            $table->text('filters')->nullable();                        // JSON : categories, subcategories, brands, suppliers, article_groups, code_like, name_like
            $table->decimal('rate', 5, 2)->default(0);                  // remise en % sur le tarif
            $table->boolean('active')->default(true);
            $table->date('starts_at')->nullable();
            $table->date('ends_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->index(['discount_group_id', 'active']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('discount_rules');
    }
}
