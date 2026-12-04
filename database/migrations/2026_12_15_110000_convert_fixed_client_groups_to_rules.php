<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Groupes remise « client » en taux fixe avec profil tarifaire FORCÉ : le taux devient une règle « toute la gamme »
 * (même résultat : la remise la plus avantageuse est retenue, sans cumul). Les groupes qui suivent le type du client
 * restent en taux fixe (le taux dépend du profil de chaque client) : à convertir à la main depuis l'écran des règles.
 */
class ConvertFixedClientGroupsToRules extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('discount_rules') || !Schema::hasTable('discount_groups')) return;
        $col = ['general' => 'discount_rate', 'jobber' => 'discount_rate_jobber', 'professionnel' => 'discount_rate_professionnel'];
        $filters = json_encode(['categories' => [], 'subcategories' => [], 'brands' => [], 'suppliers' => [], 'article_groups' => [], 'code_like' => '', 'name_like' => '']);
        $groups = DB::table('discount_groups')->where('type', 'client')->where('price_mode', 'fixed')->whereIn('price_tier', array_keys($col))->get();
        foreach ($groups as $g) {
            $rate = (float) $g->{$col[$g->price_tier]};
            DB::transaction(function () use ($g, $rate, $filters) {
                $exists = DB::table('discount_rules')->where('discount_group_id', $g->id)->where('name', 'Taux fixe (ancien réglage)')->exists();
                if ($rate > 0 && !$exists) {
                    DB::table('discount_rules')->insert(['discount_group_id' => $g->id, 'name' => 'Taux fixe (ancien réglage)', 'filters' => $filters, 'rate' => $rate,
                        'active' => 1, 'created_at' => now(), 'updated_at' => now()]);
                }
                DB::table('discount_groups')->where('id', $g->id)->update(['price_mode' => 'profile', 'updated_at' => now()]);
            });
        }
    }

    public function down() { /* conversion non réversible automatiquement */ }
}
