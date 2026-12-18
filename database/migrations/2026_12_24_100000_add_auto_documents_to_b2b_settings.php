<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAutoDocumentsToB2bSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'auto_documents')) {
            Schema::table('b2b_settings', function (Blueprint $t) {
                // order = commande vente en brouillon seulement (le vendeur convertit en BL/facture) ; invoice = BL + facture automatiques
                $t->string('auto_documents', 10)->default('order');
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'auto_documents')) {
            Schema::table('b2b_settings', function (Blueprint $t) { $t->dropColumn('auto_documents'); });
        }
    }
}
