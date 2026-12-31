<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Articles précis d'un raccourci de « Marques vedettes » : lecture d'une liste (Excel / CSV / texte collé),
 * rapprochement intelligent avec le catalogue, ajout sans doublon.
 *
 * Rapprochement, dans cet ordre (le premier qui trouve gagne) :
 *   1. référence exacte de l'article (code_norm : majuscules, sans espaces, tirets, points, barres) ;
 *   2. référence d'appel (ref_appel_norm) ;
 *   3. autres références de l'article (Ref TecDoc, code-barres : colonne search_refs) ;
 *   4. variante avec zéros de tête retrouvés (Excel supprime le 0 de « 0986494521 ») ;
 * puis, si la cellule contient plusieurs mots (« BOSCH 0986494521 »), chaque mot est essayé à son tour.
 * Plusieurs articles pour une même référence : on garde ceux de la marque écrite dans le fichier, sinon ceux des marques du raccourci,
 * sinon tous (signalé dans le rapport). Les articles inactifs ne sont jamais ajoutés (signalés).
 * Jamais de recherche par « début de référence » : trop risqué pour une sélection destinée aux clients.
 */
class PortalShortcutItems
{
    const MAX_ITEMS = 2000;
    const MAX_ROWS = 3000;

    private static $ALIAS = [
        'ref'   => ['reference', 'ref', 'refarticle', 'referencearticle', 'code', 'codearticle', 'article', 'refproduit', 'codeproduit', 'sku', 'numero', 'reference1', 'referenceourefdappel', 'refourefdappel', 'referenceouappel', 'refouappel'],
        'appel' => ['refappel', 'refdappel', 'refdeappel', 'referenceappel', 'referencedappel', 'referencedeappel', 'appel'],
        'brand' => ['marque', 'brand', 'fabricant', 'marquearticle'],
        'name'  => ['designation', 'libelle', 'description', 'nom'],
    ];

    public static function ready()
    {
        try { return Schema::hasTable('portal_brand_shortcut_items'); } catch (\Throwable $e) { return false; }
    }

    private static function key($v)
    {
        $v = mb_strtolower(trim((string) $v));
        $v = strtr($v, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e', 'à' => 'a', 'â' => 'a', 'î' => 'i', 'ï' => 'i', 'ô' => 'o', 'ù' => 'u', 'û' => 'u', 'ç' => 'c', 'œ' => 'oe']);
        return preg_replace('/[^a-z0-9]/', '', $v);
    }

    /** Valeur de cellule en texte (Excel renvoie 986494521.0 pour un nombre : on retire « .0 » et la notation scientifique). */
    public static function cell($v)
    {
        if ($v === null) return '';
        if (is_float($v) || is_int($v)) {
            if (is_float($v) && floor($v) == $v && abs($v) < 1e15) return sprintf('%.0f', $v);
            return rtrim(rtrim(sprintf('%.10F', $v), '0'), '.');
        }
        return trim(ltrim(trim((string) $v), "'"));
    }

    /**
     * Lignes brutes (tableau de tableaux) -> entrées [ref, appel, brand, row].
     * En-têtes reconnus dans les 10 premières lignes (Référence, Réf. d'appel, Marque…) ; sans en-tête : 1re colonne = référence.
     */
    public static function parse(array $rows)
    {
        $map = []; $start = 0;
        $limit = min(count($rows), 10);
        for ($i = 0; $i < $limit; $i++) {
            $m = [];
            foreach ((array) $rows[$i] as $col => $h) {
                $k = self::key(self::cell($h));
                if ($k === '') continue;
                foreach (self::$ALIAS as $field => $names) { if (!isset($m[$field]) && in_array($k, $names, true)) { $m[$field] = $col; break; } }
            }
            if (isset($m['ref']) || isset($m['appel'])) { $map = $m; $start = $i + 1; break; }
        }
        $out = [];
        foreach (array_slice($rows, $start, self::MAX_ROWS + 1, true) as $n => $r) {
            $r = (array) $r;
            if ($map) {
                $ref = isset($map['ref']) ? self::cell($r[$map['ref']] ?? '') : '';
                $appel = isset($map['appel']) ? self::cell($r[$map['appel']] ?? '') : '';
                $brand = isset($map['brand']) ? self::cell($r[$map['brand']] ?? '') : '';
            } else {
                $ref = ''; foreach ($r as $v) { $v = self::cell($v); if ($v !== '') { $ref = $v; break; } }
                $appel = ''; $brand = '';
            }
            if ($ref === '' && $appel === '') continue;
            $out[] = ['ref' => mb_substr($ref, 0, 100), 'appel' => mb_substr($appel, 0, 100), 'brand' => mb_substr($brand, 0, 60), 'row' => $n + 1];
        }
        return $out;
    }

    /** Texte collé (une référence par ligne, colonnes séparées par tabulation ou « ; ») -> lignes brutes. */
    public static function rowsFromText($text)
    {
        $rows = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $l) {
            if (trim($l) === '') continue;
            $rows[] = preg_split('/\t|;/', $l);
        }
        return $rows;
    }

    private static function norm($v)
    {
        return PortalCatalogService::normalizeRef($v);
    }

    private static function itemCols($q)
    {
        $cols = ['items.id', 'items.code', 'items.name', 'items.brand_id', 'items.is_active', 'b.name as brand_name'];
        if (Schema::hasColumn('items', 'code_norm')) $cols[] = 'items.code_norm';
        if (Schema::hasColumn('items', 'ref_appel_norm')) $cols[] = 'items.ref_appel_norm';
        return $q->leftJoin('brands as b', 'b.id', '=', 'items.brand_id')->select($cols);
    }

    /** Recherche groupée : [norm => [articles]] sur une colonne normalisée. */
    private static function lookup($column, array $norms)
    {
        $out = [];
        foreach (array_chunk(array_values(array_unique($norms)), 500) as $chunk) {
            foreach (self::itemCols(DB::table('items'))->whereIn('items.' . $column, $chunk)->get() as $r) { $out[strtoupper((string) $r->{$column})][] = $r; }
        }
        return $out;
    }

    /**
     * @param array $entries  résultat de parse()
     * @param array $brandIds marques du raccourci (pour départager des doublons)
     * @return array ['found' => [itemId => ['input','via','row']], 'missing' => [...], 'inactive' => [...], 'multi' => [...], 'via' => [...]]
     */
    public static function match(array $entries, array $brandIds)
    {
        $hasNorm = Schema::hasColumn('items', 'code_norm') && Schema::hasColumn('items', 'search_refs');
        $hasAppel = Schema::hasColumn('items', 'ref_appel_norm');

        // candidats de chaque ligne : référence, réf d'appel, puis les mots de la cellule
        $cands = [];
        foreach ($entries as $i => $e) {
            $c = [];
            foreach ([$e['ref'], $e['appel']] as $txt) {
                $n = self::norm($txt); if (strlen($n) >= 3) $c[] = $n;
            }
            foreach ([$e['ref'], $e['appel']] as $txt) {
                if (preg_match('/[\s;,\/|]/', trim($txt))) foreach (preg_split('/[\s;,\/|]+/', $txt) as $w) { $n = self::norm($w); if (strlen($n) >= 4) $c[] = $n; }
            }
            $cands[$i] = array_values(array_unique($c));
        }
        $all = [];
        foreach ($cands as $c) foreach ($c as $n) $all[$n] = true;
        $all = array_keys($all);

        $byCode = $hasNorm ? self::lookup('code_norm', $all) : [];
        if (!$hasNorm) {   // sans colonnes calculées : comparaison directe sur le code
            foreach (array_chunk($all, 500) as $chunk) foreach (self::itemCols(DB::table('items'))->whereIn('items.code', $chunk)->get() as $r) { $r->code_norm = strtoupper($r->code); $byCode[strtoupper($r->code)][] = $r; }
        }
        $byAppel = $hasAppel ? self::lookup('ref_appel_norm', $all) : [];

        // 3) autres références (search_refs) : seulement pour ce qui reste introuvable
        $left = [];
        foreach ($cands as $i => $c) { $hit = false; foreach ($c as $n) if (isset($byCode[$n]) || isset($byAppel[$n])) { $hit = true; break; } if (!$hit) foreach (array_slice($c, 0, 3) as $n) $left[$n] = true; }
        $byOther = [];
        if ($hasNorm && $left) {
            foreach (array_chunk(array_keys($left), 60) as $chunk) {
                $re = ' (' . implode('|', $chunk) . ') ';
                $rows = self::itemCols(DB::table('items'))->addSelect('items.search_refs')->whereRaw("CONCAT(' ', items.search_refs, ' ') REGEXP ?", [$re])->limit(3000)->get();
                foreach ($rows as $r) { foreach (explode(' ', (string) $r->search_refs) as $tok) { if (isset($left[$tok])) $byOther[$tok][] = $r; } }
            }
        }
        // 4) zéros de tête perdus
        $zero = [];
        foreach ($cands as $i => $c) {
            foreach ($c as $n) { if (isset($byCode[$n]) || isset($byAppel[$n]) || isset($byOther[$n])) continue 2; }
            foreach (array_slice($c, 0, 2) as $n) if (ctype_digit($n) && strlen($n) >= 5) { $zero['0' . $n] = $n; $zero['00' . $n] = $n; }
        }
        $byZero = [];
        if ($zero && $hasNorm) {
            foreach (array_chunk(array_keys($zero), 500) as $chunk) foreach (self::itemCols(DB::table('items'))->whereIn('items.code_norm', $chunk)->get() as $r) { $byZero[$zero[strtoupper($r->code_norm)]][] = $r; }
        }

        return self::decide($entries, $cands, $byCode, $byAppel, $byOther, $byZero, $brandIds);
    }

    /** Choix final pour chaque ligne (sans accès base : testable seul). */
    public static function decide(array $entries, array $cands, array $byCode, array $byAppel, array $byOther, array $byZero, array $brandIds)
    {
        $found = []; $missing = []; $inactive = []; $multi = []; $via = ['code' => 0, 'ref_appel' => 0, 'autre' => 0, 'zero' => 0];
        foreach ($entries as $i => $e) {
            $items = []; $how = null;
            foreach ($cands[$i] as $n) {
                foreach ([['code', $byCode], ['ref_appel', $byAppel], ['autre', $byOther], ['zero', $byZero]] as $step) {
                    if (!empty($step[1][$n])) { $items = $step[1][$n]; $how = $step[0]; break 2; }
                }
            }
            $label = trim($e['ref'] . ($e['appel'] !== '' && $e['ref'] !== '' ? ' / ' : '') . $e['appel']);
            if (!$items) { $missing[] = ['row' => $e['row'], 'ref' => $label]; continue; }
            $act = array_values(array_filter($items, function ($x) { return (int) $x->is_active === 1; }));
            if (!$act) { $inactive[] = ['row' => $e['row'], 'ref' => $label, 'code' => $items[0]->code]; continue; }
            $kept = $act;
            if (count($kept) > 1 && $e['brand'] !== '') {
                $bn = self::norm($e['brand']);
                $nar = array_values(array_filter($kept, function ($x) use ($bn) { $b = self::norm($x->brand_name); return $b !== '' && $bn !== '' && ($b === $bn || strpos($b, $bn) !== false || strpos($bn, $b) !== false); }));
                if ($nar) $kept = $nar;
            }
            if (count($kept) > 1 && $brandIds) {
                $nar = array_values(array_filter($kept, function ($x) use ($brandIds) { return in_array((string) $x->brand_id, $brandIds, true); }));
                if ($nar) $kept = $nar;
            }
            if (count($kept) > 1) $multi[] = ['row' => $e['row'], 'ref' => $label, 'n' => count($kept)];
            foreach ($kept as $x) {
                if (!isset($found[$x->id])) { $found[$x->id] = ['input' => mb_substr($label, 0, 120), 'via' => $how, 'row' => $e['row']]; $via[$how]++; }
            }
        }
        return ['found' => $found, 'missing' => $missing, 'inactive' => $inactive, 'multi' => $multi, 'via' => $via];
    }

    /** Ajoute les articles trouvés à un raccourci (sans doublon, 2000 maximum). @return array [ajoutés, déjà présents, refusés (plafond)] */
    public static function addItems($shortcutId, array $found)
    {
        $have = DB::table('portal_brand_shortcut_items')->where('shortcut_id', $shortcutId)->pluck('item_id')->map(function ($i) { return (int) $i; })->all();
        $haveSet = array_flip($have);
        $pos = (int) DB::table('portal_brand_shortcut_items')->where('shortcut_id', $shortcutId)->max('position');
        $added = 0; $already = 0; $refused = 0; $batch = [];
        foreach ($found as $itemId => $f) {
            if (isset($haveSet[(int) $itemId])) { $already++; continue; }
            if (count($have) + $added >= self::MAX_ITEMS) { $refused++; continue; }
            $batch[] = ['shortcut_id' => $shortcutId, 'item_id' => (int) $itemId, 'input_ref' => $f['input'] ?? null, 'via' => $f['via'] ?? 'manuel', 'position' => ++$pos, 'created_at' => now(), 'updated_at' => now()];
            $added++;
        }
        foreach (array_chunk($batch, 500) as $c) DB::table('portal_brand_shortcut_items')->insertOrIgnore($c);
        return [$added, $already, $refused];
    }

    /** Vide les caches du portail qui dépendent des raccourcis. */
    public static function forget()
    {
        foreach (['portal_featured_brands_v1', 'portal_featured_brands_v2', 'portal_featured_brands_v3', 'portal_featured_brands_v4'] as $k) \Illuminate\Support\Facades\Cache::forget($k);
    }
}
