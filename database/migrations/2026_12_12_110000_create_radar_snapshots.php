<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRadarSnapshots extends Migration
{
    public function up()
    {
        if (Schema::hasTable('radar_snapshots')) return;
        Schema::create('radar_snapshots', function (Blueprint $table) {
            $table->id();
            $table->longText('payload');
            $table->timestamp('built_at')->nullable();
            $table->unsignedInteger('took_ms')->default(0);
            $table->timestamps();
        });
    }

    public function down() { Schema::dropIfExists('radar_snapshots'); }
}
