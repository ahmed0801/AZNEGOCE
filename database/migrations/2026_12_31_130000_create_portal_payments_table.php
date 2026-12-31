<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Paiements en ligne du portail (Stripe Checkout) : une ligne par tentative, rapprochée des règlements ERP. */
class CreatePortalPaymentsTable extends Migration
{
    public function up()
    {
        if (Schema::hasTable('portal_payments')) return;
        Schema::create('portal_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('customer_id')->index();
            $table->unsignedBigInteger('b2b_user_id')->nullable();
            $table->string('stripe_session_id', 120)->nullable()->unique();
            $table->string('payment_intent', 120)->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('eur');
            $table->string('status', 20)->default('pending');      // pending | paid | paid_review | expired | failed
            $table->text('items');                                  // JSON : [{invoice_id, numdoc, amount}]
            $table->string('numdocs', 500)->nullable();             // factures concernées, pour l'affichage
            $table->text('payment_ids')->nullable();                // JSON : règlements ERP créés
            $table->text('note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'created_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('portal_payments');
    }
}
