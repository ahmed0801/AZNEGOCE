<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Journal des corrections de bons de livraison (qui, quand, quoi). */
class CreateDeliveryNoteCorrectionsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('delivery_note_corrections')) return;
        Schema::create('delivery_note_corrections', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('delivery_note_id')->index();
            $t->string('numdoc', 40)->nullable();
            $t->unsignedBigInteger('user_id')->nullable();
            $t->string('user_name', 120)->nullable();
            $t->decimal('old_total_ttc', 14, 2)->default(0);
            $t->decimal('new_total_ttc', 14, 2)->default(0);
            $t->text('changes');          // JSON : une entrée par ligne modifiée
            $t->string('reason', 255)->nullable();
            $t->timestamp('created_at')->nullable();
        });
    }

    public function down()
    {
        Schema::dropIfExists('delivery_note_corrections');
    }
}
