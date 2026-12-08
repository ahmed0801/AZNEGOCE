<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Référence « normalisée », IDENTIQUE à la colonne items.code_norm (calculée par MySQL) :
 * majuscules, sans espaces, tirets, points, barres ni tirets bas. « 111-02-2227 », « 111 02 2227 » et « 111.02.2227 » donnent « 111022227 ».
 * La colonne est générée par MySQL : on ne l'écrit jamais, on ne fait que la lire (comparaison).
 */
class RefNormalizer
{
    public static function norm($v)
    {
        return mb_substr(mb_strtoupper(str_replace([' ', '-', '.', '/', '_'], '', self::text($v))), 0, 255);
    }

    /** Texte d'une cellule : les nombres Excel (111022227 ou 1.11022227E+8) redeviennent des chiffres sans notation scientifique. */
    public static function text($v)
    {
        if ($v === null) return '';
        if (is_int($v)) return (string) $v;
        if (is_float($v)) return (floor($v) == $v && abs($v) < 1e15) ? sprintf('%.0f', $v) : rtrim(rtrim(sprintf('%.10F', $v), '0'), '.');
        $s = trim(str_replace("\xC2\xA0", ' ', (string) $v));
        if (preg_match('/^\d+(\.\d+)?[eE]\+?\d+$/', $s) && abs((float) $s) < 1e15) return sprintf('%.0f', (float) $s);
        return $s;
    }

    private static $ready = null;

    public static function ready()
    {
        if (self::$ready === null) {
            try { self::$ready = Schema::hasColumn('items', 'code_norm'); } catch (\Throwable $e) { self::$ready = false; }
        }
        return self::$ready;
    }

    /** Conservé pour compatibilité : code_norm est calculée par MySQL, rien à remplir. */
    public static function backfill($max = 0) { return 0; }
}
