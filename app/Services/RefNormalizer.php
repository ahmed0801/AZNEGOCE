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

    private static $appelCol = null, $appelNorm = null;

    /** La colonne ref_appel existe-t-elle (migration passée) ? */
    public static function hasAppelCol()
    {
        if (self::$appelCol === null) { try { self::$appelCol = Schema::hasColumn('items', 'ref_appel'); } catch (\Throwable $e) { self::$appelCol = false; } }
        return self::$appelCol;
    }

    public static function hasAppel()
    {
        if (self::$appelNorm === null) { try { self::$appelNorm = Schema::hasColumn('items', 'ref_appel_norm'); } catch (\Throwable $e) { self::$appelNorm = false; } }
        return self::$appelNorm;
    }

    /**
     * Ajoute (en OU) la recherche dans la référence d'appel : $w = requête ou groupe, $col = colonne ref_appel_norm, $norm = référence normalisée.
     * Une seule référence par article : égalité (ou début de référence si $prefix) — conditions indexées, sans « % » en tête.
     */
    public static function appel($w, $col, $norm, $prefix = false)
    {
        if ($norm === '' || !self::hasAppel()) return $w;
        if ($prefix) return $w->orWhere($col, 'like', str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $norm) . '%');
        return $w->orWhere($col, $norm);
    }

    /** Conservé pour compatibilité : code_norm est calculée par MySQL, rien à remplir. */
    public static function backfill($max = 0) { return 0; }
}
