<?php

use App\Services\RefNormalizer;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockIntegration extends Migration
{
    public function up()
    {
        if (!Schema::hasColumn('items', 'code_norm')) {
            Schema::table('items', function (Blueprint $t) { $t->string('code_norm', 80)->nullable()->index(); });
        }
        RefNormalizer::backfill();

        if (!Schema::hasTable('stock_integrations')) {
            Schema::create('stock_integrations', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->string('number', 30)->nullable()->index();
                $t->string('file_name', 190)->nullable();
                $t->string('file_hash', 40)->nullable()->index();
                $t->string('mode', 10);                       // init | add
                $t->unsignedBigInteger('default_store_id')->nullable();
                $t->boolean('create_items')->default(false);
                $t->boolean('update_prices')->default(false);
                $t->string('status', 12)->default('applied'); // applied | cancelled
                $t->unsignedInteger('lines_count')->default(0);
                $t->unsignedInteger('created_count')->default(0);
                $t->decimal('qty_delta', 14, 2)->default(0);
                $t->unsignedBigInteger('user_id')->nullable();
                $t->unsignedBigInteger('cancelled_by')->nullable();
                $t->timestamp('cancelled_at')->nullable();
                $t->timestamps();
            });
        }
        if (!Schema::hasTable('stock_integration_lines')) {
            Schema::create('stock_integration_lines', function (Blueprint $t) {
                $t->bigIncrements('id');
                $t->unsignedBigInteger('integration_id')->index();
                $t->unsignedBigInteger('item_id')->index();
                $t->unsignedBigInteger('store_id');
                $t->decimal('before_qty', 12, 2)->default(0);
                $t->decimal('after_qty', 12, 2)->default(0);
                $t->decimal('delta', 12, 2)->default(0);
                $t->boolean('created_item')->default(false);
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('stock_integration_lines');
        Schema::dropIfExists('stock_integrations');
        if (Schema::hasColumn('items', 'code_norm')) Schema::table('items', function (Blueprint $t) { $t->dropColumn('code_norm'); });
    }
}
