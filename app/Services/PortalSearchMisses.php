<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Enregistre les recherches du portail sans résultat. Ne lève jamais d'exception et ne ralentit jamais la recherche. */
class PortalSearchMisses
{
    public static function norm($term)
    {
        return mb_substr(preg_replace('/[^a-z0-9]+/', '', mb_strtolower(\Illuminate\Support\Str::ascii((string) $term))), 0, 120);
    }

    public static function log($customerId, $userId, $term)
    {
        try {
            $term = trim(preg_replace('/\s+/', ' ', (string) $term));
            $norm = self::norm($term);
            if (mb_strlen($norm) < 3 || !Schema::hasTable('portal_search_misses')) return;
            // même client + même recherche dans la dernière heure : une seule trace (évite de gonfler les compteurs à chaque rafraîchissement)
            $dup = DB::table('portal_search_misses')->where('customer_id', $customerId)->where('norm', $norm)->where('created_at', '>=', now()->subHour())->exists();
            if ($dup) return;
            DB::table('portal_search_misses')->insert(['customer_id' => $customerId, 'b2b_user_id' => $userId, 'term' => mb_substr($term, 0, 120), 'norm' => $norm, 'created_at' => now()]);
        } catch (\Throwable $e) { }
    }
}
