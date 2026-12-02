<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Marques mises en avant dans le portail (bouton « Marques » de l'en-tête + bandeau d'accueil) : choix, logo, ordre. */
class CreatePortalFeaturedBrands extends Migration
{
    public function up()
    {
        if (Schema::hasTable('portal_featured_brands')) return;
        Schema::create('portal_featured_brands', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->unsignedBigInteger('brand_id')->unique();
            $t->string('logo_path')->nullable();               // relatif à public/ (ex. uploads/b2b/brands/brand_12_1700000000.png)
            $t->unsignedInteger('position')->default(0);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('portal_featured_brands');
    }
}
