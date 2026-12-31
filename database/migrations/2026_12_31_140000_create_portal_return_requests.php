<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Demandes de retour / réclamation faites par les clients du portail depuis un bon de livraison. */
class CreatePortalReturnRequests extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('portal_return_requests')) {
            Schema::create('portal_return_requests', function (Blueprint $table) {
                $table->id();
                $table->string('number', 20)->nullable()->unique();           // RET-000001
                $table->unsignedBigInteger('customer_id')->index();
                $table->unsignedBigInteger('b2b_user_id')->nullable();
                $table->unsignedBigInteger('delivery_note_id')->index();
                $table->string('status', 12)->default('new');                  // new | accepted | refused | done | cancelled
                $table->string('reason', 20);                                  // defect | wrong_part | damaged | order_error | other
                $table->text('comment')->nullable();                           // message du client
                $table->text('vendor_message')->nullable();                    // réponse visible par le client
                $table->text('internal_note')->nullable();
                $table->string('erp_return_numdoc', 40)->nullable();           // retour ERP enregistré
                $table->unsignedBigInteger('decided_by')->nullable();
                $table->timestamp('decided_at')->nullable();
                $table->timestamps();
                $table->index(['status', 'created_at']);
            });
        }
        if (!Schema::hasTable('portal_return_request_lines')) {
            Schema::create('portal_return_request_lines', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('request_id')->index();
                $table->unsignedBigInteger('delivery_note_line_id')->nullable();
                $table->string('article_code', 100);
                $table->string('designation', 255)->nullable();
                $table->decimal('qty', 12, 2);
                $table->decimal('unit_price_ht', 12, 4)->nullable();
            });
        }
        if (!Schema::hasTable('portal_return_request_files')) {
            Schema::create('portal_return_request_files', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('request_id')->index();
                $table->string('by', 10)->default('client');
                $table->string('name', 120);
                $table->string('path', 255);
                $table->string('mime', 60);
                $table->unsignedInteger('size')->default(0);
                $table->timestamp('created_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('portal_return_request_files');
        Schema::dropIfExists('portal_return_request_lines');
        Schema::dropIfExists('portal_return_requests');
    }
}
