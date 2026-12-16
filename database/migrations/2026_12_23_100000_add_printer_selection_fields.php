<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPrinterSelectionFields extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('b2b_settings', 'agent_printers')) {
            Schema::table('b2b_settings', function (Blueprint $t) {
                $t->text('agent_printers')->nullable();   // imprimantes détectées par l'agent (JSON)
            });
        }
        if (!Schema::hasColumn('print_jobs', 'printer_name')) {
            Schema::table('print_jobs', function (Blueprint $t) {
                $t->string('printer_name', 150)->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('b2b_settings', 'agent_printers')) {
            Schema::table('b2b_settings', function (Blueprint $t) { $t->dropColumn('agent_printers'); });
        }
        if (Schema::hasColumn('print_jobs', 'printer_name')) {
            Schema::table('print_jobs', function (Blueprint $t) { $t->dropColumn('printer_name'); });
        }
    }
}
