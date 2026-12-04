<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

/**
 * Équivalences d'articles : identifiées par le CODE article (stable à l'import / à la recréation d'un article),
 * en plus des anciens identifiants (conservés et resynchronisés, car le portail B2B et NEGOBOT les lisent).
 */
class EquivalentsByCode extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('item_equivalents')) return;
        Schema::table('item_equivalents', function (Blueprint $table) {
            if (!Schema::hasColumn('item_equivalents', 'item_code')) $table->string('item_code', 191)->nullable()->after('id');
            if (!Schema::hasColumn('item_equivalents', 'equivalent_code')) $table->string('equivalent_code', 191)->nullable()->after('item_code');
            if (!Schema::hasColumn('item_equivalents', 'kind')) $table->string('kind', 20)->default('equivalent');        // equivalent | alternative
            if (!Schema::hasColumn('item_equivalents', 'source')) $table->string('source', 20)->default('manual');       // manual | import | auto
            if (!Schema::hasColumn('item_equivalents', 'created_by')) $table->unsignedBigInteger('created_by')->nullable();
        });
        // reprise de l'existant : codes déduits des anciens identifiants
        DB::statement('UPDATE item_equivalents e JOIN items a ON a.id = e.item_id JOIN items b ON b.id = e.equivalent_item_id SET e.item_code = a.code, e.equivalent_code = b.code WHERE e.item_code IS NULL OR e.equivalent_code IS NULL');
        Schema::table('item_equivalents', function (Blueprint $table) {
            $table->index('item_code', 'item_equiv_code_idx');
            $table->index('equivalent_code', 'item_equiv_ecode_idx');
        });
    }

    public function down()
    {
        if (!Schema::hasTable('item_equivalents')) return;
        Schema::table('item_equivalents', function (Blueprint $table) {
            $table->dropIndex('item_equiv_code_idx');
            $table->dropIndex('item_equiv_ecode_idx');
            $table->dropColumn(['item_code', 'equivalent_code', 'kind', 'source', 'created_by']);
        });
    }
}
