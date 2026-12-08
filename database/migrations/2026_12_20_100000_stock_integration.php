<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockIntegration extends Migration
{
    public function up()
    {
        // code_norm = colonne CALCULÉE par MySQL (voir migration du portail) : on ne l'écrit jamais. Absente (vieux MySQL) : on la crée avec la même formule.
        try {
            if (!Schema::hasColumn('items', 'code_norm')) {
                $e = "COALESCE(code,'')";
                foreach ([' ', '-', '.', '/', '_'] as $ch) $e = "REPLACE($e,'$ch','')";
                DB::statement('ALTER TABLE items ADD COLUMN code_norm VARCHAR(255) GENERATED ALWAYS AS (UPPER(' . $e . ')) STORED');
            }
            $has = DB::select("SELECT COUNT(*) c FROM information_schema.statistics WHERE table_schema = DATABASE() AND table_name = 'items' AND column_name = 'code_norm'");
            if (!$has || (int) $has[0]->c === 0) DB::statement('ALTER TABLE items ADD INDEX items_code_norm_idx (code_norm(100))');   // accélère la recherche par référence
        } catch (\Throwable $e) {
            echo "ATTENTION : index/colonne code_norm non créés (" . $e->getMessage() . ")\n";
        }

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
    }
}
