<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Référence « normalisée » : majuscules, sans accents, uniquement lettres et chiffres.
 * « 111-02-2227 », « 111 02 2227 » et « 1110222 27 » donnent la même clé « 111022227 ».
 * La clé est stockée dans items.code_norm (indexée) : retrouver un article par référence ne dépend plus des espaces, tirets, points ou de la casse.
 */
class RefNormalizer
{
    public static function norm($v)
    {
        $s = self::text($v);
        if ($s === '') return '';
        if (function_exists('transliterator_transliterate')) {
            $t = @transliterator_transliterate('Any-Latin; Latin-ASCII', $s);
            if (is_string($t) && $t !== '') $s = $t;
        } elseif (function_exists('iconv')) {
            $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
            if (is_string($t) && $t !== '') $s = $t;
        }
        return mb_substr(preg_replace('/[^A-Z0-9]/', '', strtoupper($s)), 0, 80);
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

    /** Remplit code_norm des articles où il manque (nouveaux articles insérés sans passer par le modèle). Retourne le nombre corrigé. */
    public static function backfill($max = 200000)
    {
        $n = 0;
        while ($n < $max) {
            $rows = DB::table('items')->whereNull('code_norm')->orderBy('id')->limit(1000)->get(['id', 'code']);
            if ($rows->isEmpty()) break;
            foreach ($rows as $r) { DB::table('items')->where('id', $r->id)->update(['code_norm' => self::norm($r->code) ?: '-']); $n++; }
        }
        return $n;
    }
}
