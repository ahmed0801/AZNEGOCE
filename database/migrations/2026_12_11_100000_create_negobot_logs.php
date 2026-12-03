<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNegobotLogs extends Migration
{
    public function up()
    {
        if (Schema::hasTable('negobot_logs')) return;
        Schema::create('negobot_logs', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->unsignedBigInteger('user_id')->nullable()->index();
            $t->string('role', 30)->nullable();
            $t->text('question');
            $t->string('tools', 500)->nullable();
            $t->unsignedInteger('input_tokens')->default(0);
            $t->unsignedInteger('output_tokens')->default(0);
            $t->unsignedInteger('ms')->default(0);
            $t->string('error', 300)->nullable();
            $t->timestamps();
            $t->index('created_at');
        });
    }

    public function down()
    {
        Schema::dropIfExists('negobot_logs');
    }
}
