<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Journal des suppressions par lot d'articles (qui, quand, quels filtres, combien) ; la sauvegarde CSV est dans storage/app/item_deletions. */
class CreateItemBulkDeletions extends Migration
{
    public function up()
    {
        if (Schema::hasTable('item_bulk_deletions')) return;
        Schema::create('item_bulk_deletions', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('user_id')->index();
            $t->string('user_name', 191)->nullable();
            $t->text('filters')->nullable();
            $t->unsignedInteger('expected')->default(0);
            $t->unsignedInteger('deleted')->default(0);
            $t->unsignedInteger('blocked')->default(0);
            $t->string('status', 12)->default('running');
            $t->string('backup_file', 100)->nullable();
            $t->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('item_bulk_deletions');
    }
}
