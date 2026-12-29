<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Regroupement de plusieurs commandes vente dans UN seul bon de livraison.
 *  - delivery_note_orders : toutes les commandes couvertes par un BL (le BL garde aussi sales_order_id = première commande,
 *    ce qui laisse intacts retours, impressions, exports et factures) ;
 *  - delivery_note_lines.sales_order_id : à quelle commande appartient chaque ligne d'un BL regroupé (NULL = BL classique).
 */
class CreateDeliveryNoteOrdersTable extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('delivery_note_orders')) {
            Schema::create('delivery_note_orders', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('delivery_note_id');
                $t->unsignedBigInteger('sales_order_id');
                $t->timestamp('created_at')->nullable();
                $t->unique(['delivery_note_id', 'sales_order_id'], 'dno_unique');
                $t->index('sales_order_id', 'dno_order_idx');
            });
        }
        if (Schema::hasTable('delivery_note_lines') && !Schema::hasColumn('delivery_note_lines', 'sales_order_id')) {
            Schema::table('delivery_note_lines', function (Blueprint $t) {
                $t->unsignedBigInteger('sales_order_id')->nullable()->index();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('delivery_note_orders');
        if (Schema::hasColumn('delivery_note_lines', 'sales_order_id')) {
            Schema::table('delivery_note_lines', function (Blueprint $t) { $t->dropColumn('sales_order_id'); });
        }
    }
}
