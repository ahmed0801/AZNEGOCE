<?php

use App\Services\PaymentEffects;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contrôle des soldes. À lancer APRÈS avoir copié le nouveau app/Models/Payment.php (voir INSTALLATION_CONTROLE_SOLDES.txt) :
 * la migration prend une photo des règlements dont l'effet sur les soldes a été compté en trop AVANT le correctif.
 * Elle ne modifie AUCUN solde.
 */
class PaymentBalanceCheck extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payment_extra_effects')) {
            Schema::create('payment_extra_effects', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('payment_id')->unique();
                $t->string('kind', 80);
                $t->unsignedTinyInteger('extra');          // fois comptées en trop (certain)
                $t->unsignedTinyInteger('maybe_extra')->default(0); // fois possibles en plus
                $t->timestamp('created_at')->nullable();
            });
        }
        if (!Schema::hasTable('balance_fix_log')) {
            Schema::create('balance_fix_log', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('entity_type', 10);              // customer | supplier | account
                $t->unsignedBigInteger('entity_id');
                $t->unsignedBigInteger('payment_id');
                $t->decimal('delta', 14, 2);
                $t->unsignedBigInteger('applied_by')->nullable();
                $t->timestamp('applied_at')->nullable();
                $t->unique(['entity_type', 'entity_id', 'payment_id']);
            });
        }
        PaymentEffects::snapshot();
    }

    public function down()
    {
        Schema::dropIfExists('balance_fix_log');
        Schema::dropIfExists('payment_extra_effects');
    }
}
