<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Schema::hasTable / hasColumn interrogent information_schema à CHAQUE appel (lent sur MySQL 8).
 * Le portail en fait plusieurs par page : on mémorise les réponses positives (24 h) + par requête.
 * Après une migration qui AJOUTE une table/colonne : « php artisan cache:clear » (les réponses négatives ne sont jamais gardées).
 */
class PortalSchema
{
    private static $memo = [];

    private static function check($key, \Closure $probe)
    {
        if (array_key_exists($key, self::$memo)) return self::$memo[$key];
        $ck = 'pschema_' . md5($key);
        try { if (Cache::get($ck) === 1) return self::$memo[$key] = true; } catch (\Throwable $e) { }
        $ok = (bool) $probe();
        if ($ok) { try { Cache::put($ck, 1, 86400); } catch (\Throwable $e) { } }
        return self::$memo[$key] = $ok;
    }

    public static function hasTable($table)
    {
        return self::check('t:' . $table, function () use ($table) { return Schema::hasTable($table); });
    }

    public static function hasColumn($table, $column)
    {
        return self::check('c:' . $table . '.' . $column, function () use ($table, $column) { return Schema::hasColumn($table, $column); });
    }
}
