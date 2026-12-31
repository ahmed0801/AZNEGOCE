<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** Réglages globaux (table app_settings). Lecture mise en cache ; ne casse jamais une page si la table n'existe pas encore. */
class AppSettings
{
    const CACHE_KEY = 'app_settings.all.v1';

    public static function all()
    {
        try {
            return Cache::remember(self::CACHE_KEY, 3600, function () {
                return DB::table('app_settings')->pluck('value', 'key')->all();
            });
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function get($key, $default = null)
    {
        $all = self::all();
        return array_key_exists($key, $all) && $all[$key] !== null ? $all[$key] : $default;
    }

    public static function set($key, $value)
    {
        $exists = DB::table('app_settings')->where('key', $key)->exists();
        if ($exists) {
            DB::table('app_settings')->where('key', $key)->update(['value' => (string) $value, 'updated_at' => now()]);
        } else {
            DB::table('app_settings')->insert(['key' => $key, 'value' => (string) $value, 'created_at' => now(), 'updated_at' => now()]);
        }
        Cache::forget(self::CACHE_KEY);
    }

    /** Module Tournées (suivi livraisons, boutons Suivi / Stock Tournée, camion sur les lignes) : activé par défaut. */
    public static function tourneeEnabled()
    {
        return self::get('tournee_enabled', '1') !== '0';
    }
}
