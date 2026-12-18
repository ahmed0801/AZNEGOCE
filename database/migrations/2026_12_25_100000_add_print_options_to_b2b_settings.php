<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrintOptionsToB2bSettings extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'print_options')) {
            Schema::table('b2b_settings', function (Blueprint $t) {
                $t->text('print_options')->nullable();   // contenu du bon A4 (JSON : prices, brand, checkbox, note, mode)
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'print_options')) {
            Schema::table('b2b_settings', function (Blueprint $t) { $t->dropColumn('print_options'); });
        }
    }
}
