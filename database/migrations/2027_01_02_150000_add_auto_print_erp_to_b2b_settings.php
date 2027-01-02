<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddAutoPrintErpToB2bSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'auto_print_erp')) {
            Schema::table('b2b_settings', function (Blueprint $t) {
                $t->text('auto_print_erp')->nullable();   // JSON : {"types":["professionnel",...],"docs":["order","bl"]}
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'auto_print_erp')) {
            Schema::table('b2b_settings', function (Blueprint $t) { $t->dropColumn('auto_print_erp'); });
        }
    }
}
