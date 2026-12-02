<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Journal des recherches du portail qui n'ont donné AUCUN résultat : la liste des pièces que vos clients cherchent et que vous n'avez pas. */
class CreatePortalSearchMisses extends Migration
{
    public function up()
    {
        if (Schema::hasTable('portal_search_misses')) return;
        Schema::create('portal_search_misses', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->unsignedBigInteger('customer_id')->nullable()->index();
            $t->unsignedBigInteger('b2b_user_id')->nullable();
            $t->string('term', 120);
            $t->string('norm', 120)->index();                 // forme normalisée (minuscules, sans espaces/tirets) pour regrouper « KS 02 », « ks-02 », « KS02 »
            $t->timestamp('created_at')->nullable()->index();
        });
    }

    public function down()
    {
        Schema::dropIfExists('portal_search_misses');
    }
}
