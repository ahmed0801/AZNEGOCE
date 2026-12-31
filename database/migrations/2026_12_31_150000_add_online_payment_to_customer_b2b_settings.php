<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Autorisation du paiement en ligne par client (désactivée par défaut : on l'accorde client par client). */
class AddOnlinePaymentToCustomerB2bSettings extends Migration
{
    public function up()
    {
        if (Schema::hasTable('customer_b2b_settings') && !Schema::hasColumn('customer_b2b_settings', 'online_payment')) {
            Schema::table('customer_b2b_settings', function (Blueprint $t) {
                $t->boolean('online_payment')->default(false);
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('customer_b2b_settings', 'online_payment')) {
            Schema::table('customer_b2b_settings', function (Blueprint $t) { $t->dropColumn('online_payment'); });
        }
    }
}
