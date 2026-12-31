<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Petite table clé / valeur pour les réglages globaux de l'ERP (ex. module Tournées activé ou non). */
class CreateAppSettingsTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }
        // activé par défaut : rien ne change tant qu'on ne le désactive pas
        if (!DB::table('app_settings')->where('key', 'tournee_enabled')->exists()) {
            DB::table('app_settings')->insert(['key' => 'tournee_enabled', 'value' => '1', 'created_at' => now(), 'updated_at' => now()]);
        }
    }

    public function down()
    {
        Schema::dropIfExists('app_settings');
    }
}
