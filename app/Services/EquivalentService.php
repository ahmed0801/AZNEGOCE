<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Équivalences d'articles, par CODE article.
 * Une équivalence est symétrique (A ⇄ B) ; lorsqu'on relie A à B, on relie aussi leurs groupes entre eux
 * (si A≡C et qu'on ajoute B≡A, alors B≡C) : le portail B2B, NEGOBOT et le comptoir lisent des paires directes.
 */
class EquivalentService
{
    const GROUP_MAX = 40;

    private function code($c) { return trim((string) $c); }

    public function find($code)
    {
        $code = $this->code($code);
        return $code === '' ? null : DB::table('items')->where('code', $code)->first(['id', 'code', 'name']);
    }

    /** Import : accepter aussi la référence d'appel (ou le code écrit autrement : « 130-519-102-000 »). */
    private $lenient = false;
    private $resolveCache = [];
    private $viaRef = [];
    private static $refCol = null;

    private function hasRefCol()
    {
        if (self::$refCol === null) {
            try { self::$refCol = \Illuminate\Support\Facades\Schema::hasColumn('items', 'ref_appel_norm'); } catch (\Throwable $e) { self::$refCol = false; }
        }
        return self::$refCol;
    }

    /**
     * Retrouve un article à partir de ce qu'on lit dans le fichier : code exact, sinon code « normalisé »
     * (sans espaces, tirets, points), sinon référence d'appel. Retour : ['item' => ligne|null, 'n' => nb d'articles trouvés, 'via' => code|ref].
     * Si plusieurs articles partagent la même référence d'appel, on ne devine pas : n > 1 et item = null.
     */
    private function resolve($raw)
    {
        $raw = $this->code($raw);
        if ($raw === '') return ['item' => null, 'n' => 0, 'via' => null];
        if (isset($this->resolveCache[$raw])) return $this->resolveCache[$raw];
        $cols = ['id', 'code', 'name'];
        $out = ['item' => null, 'n' => 0, 'via' => null];
        $exact = DB::table('items')->where('code', $raw)->first($cols);
        if ($exact) {
            $out = ['item' => $exact, 'n' => 1, 'via' => 'code'];
        } else {
            $norm = \App\Services\RefNormalizer::norm($raw);
            if ($norm !== '') {
                if (\App\Services\RefNormalizer::ready()) {
                    $rows = DB::table('items')->where('code_norm', $norm)->limit(2)->get($cols);
                    if (count($rows) === 1) $out = ['item' => $rows[0], 'n' => 1, 'via' => 'code'];
                    elseif (count($rows) > 1) $out = ['item' => null, 'n' => count($rows), 'via' => 'code'];
                }
                if ($out['n'] === 0 && $this->hasRefCol()) {
                    $rows = DB::table('items')->where('ref_appel_norm', $norm)->limit(6)->get($cols);
                    if (count($rows) === 1) $out = ['item' => $rows[0], 'n' => 1, 'via' => 'ref'];
                    elseif (count($rows) > 1) $out = ['item' => null, 'n' => count($rows), 'via' => 'ref'];
                }
            }
        }
        return $this->resolveCache[$raw] = $out;
    }

    private function lookup($raw, &$problem)
    {
        if (!$this->lenient) { $problem = null; return $this->find($raw); }
        $r = $this->resolve($raw); $problem = $r['n'] > 1 ? $r['n'] : null;
        if ($r['item'] && $r['via'] === 'ref') $this->viaRef[$this->code($raw)] = $r['item']->code;
        return $r['item'];
    }

    /** Codes directement reliés à $code. */
    public function neighbours($code)
    {
        $a = DB::table('item_equivalents')->where('item_code', $code)->pluck('equivalent_code')->all();
        $b = DB::table('item_equivalents')->where('equivalent_code', $code)->pluck('item_code')->all();
        return array_values(array_unique(array_filter(array_merge($a, $b), function ($x) use ($code) { return $x !== null && $x !== '' && $x !== $code; })));
    }

    /** Groupe complet (composante connexe), plafonné. */
    public function group($code)
    {
        $seen = [$code => true]; $queue = [$code];
        while ($queue && count($seen) < self::GROUP_MAX) {
            $cur = array_shift($queue);
            foreach ($this->neighbours($cur) as $n) {
                if (isset($seen[$n])) continue;
                $seen[$n] = true; $queue[] = $n;
                if (count($seen) >= self::GROUP_MAX) break;
            }
        }
        return array_map('strval', array_keys($seen));   // les codes numériques deviennent des entiers comme clés de tableau : on les remet en texte
    }

    private function pairKey($a, $b) { return strcmp($a, $b) <= 0 ? $a . "\x1f" . $b : $b . "\x1f" . $a; }

    private function existingPairs(array $codes)
    {
        if (!$codes) return [];
        $set = [];
        foreach (array_chunk($codes, 400) as $ch) {
            $rows = DB::table('item_equivalents')->whereIn('item_code', $ch)->get(['item_code', 'equivalent_code']);
            foreach ($rows as $r) $set[$this->pairKey($r->item_code, $r->equivalent_code)] = true;
        }
        return $set;
    }

    /**
     * Relie deux articles (et leurs groupes). Retour : ['status' => added|exists|missing|same, 'added' => n, 'code' => code manquant]
     */
    public function link($a, $b, $reason = null, $kind = 'equivalent', $source = 'manual', $userId = null, $propagate = true)
    {
        $a = $this->code($a); $b = $this->code($b);
        if ($a === '' || $b === '') return ['status' => 'missing', 'added' => 0, 'code' => $a === '' ? $b : $a];
        if (strcasecmp($a, $b) === 0) return ['status' => 'same', 'added' => 0];
        $pa = null; $pb = null;
        $ia = $this->lookup($a, $pa); if (!$ia) return $pa ? ['status' => 'ambiguous', 'added' => 0, 'code' => $a, 'n' => $pa] : ['status' => 'missing', 'added' => 0, 'code' => $a];
        $ib = $this->lookup($b, $pb); if (!$ib) return $pb ? ['status' => 'ambiguous', 'added' => 0, 'code' => $b, 'n' => $pb] : ['status' => 'missing', 'added' => 0, 'code' => $b];
        if ($ia->code === $ib->code) return ['status' => 'same', 'added' => 0];
        $a = $ia->code; $b = $ib->code;

        $ga = $propagate ? $this->group($a) : [$a];
        $gb = $propagate ? $this->group($b) : [$b];
        $all = array_values(array_unique(array_merge($ga, $gb)));
        $ids = DB::table('items')->whereIn('code', $all)->pluck('id', 'code')->all();
        $have = $this->existingPairs($all);
        $now = now(); $rows = [];
        foreach ($ga as $x) foreach ($gb as $y) {
            if ($x === $y || !isset($ids[$x]) || !isset($ids[$y])) continue;
            $k = $this->pairKey($x, $y);
            if (isset($have[$k])) continue;
            $have[$k] = true;
            $lo = strcmp($x, $y) <= 0 ? $x : $y; $hi = $lo === $x ? $y : $x;
            $direct = ($x === $a && $y === $b);
            $rows[] = ['item_id' => $ids[$lo], 'equivalent_item_id' => $ids[$hi], 'item_code' => $lo, 'equivalent_code' => $hi,
                'reason' => $direct ? ($reason !== null && trim($reason) !== '' ? mb_substr(trim($reason), 0, 500) : null) : 'Déduite du groupe d\'équivalents',
                'kind' => in_array($kind, ['equivalent', 'alternative'], true) ? $kind : 'equivalent', 'source' => $source, 'created_by' => $userId, 'created_at' => $now, 'updated_at' => $now];
        }
        if (!$rows) return ['status' => 'exists', 'added' => 0];
        foreach (array_chunk($rows, 200) as $ch) DB::table('item_equivalents')->insertOrIgnore($ch);
        return ['status' => 'added', 'added' => count($rows)];
    }

    public function unlink($a, $b)
    {
        $a = $this->code($a); $b = $this->code($b);
        return DB::table('item_equivalents')->where(function ($q) use ($a, $b) {
            $q->where(function ($w) use ($a, $b) { $w->where('item_code', $a)->where('equivalent_code', $b); })
              ->orWhere(function ($w) use ($a, $b) { $w->where('item_code', $b)->where('equivalent_code', $a); });
        })->delete();
    }

    /** Retire l'article de tous ses groupes. */
    public function detach($code)
    {
        $code = $this->code($code);
        return DB::table('item_equivalents')->where('item_code', $code)->orWhere('equivalent_code', $code)->delete();
    }

    /** Équivalents de $code, avec stock / prix. */
    /** Clé de comparaison de codes : MySQL ignore casse/espaces de fin, PHP non. */
    private function k($c) { return mb_strtoupper(trim((string) $c)); }

    public function listFor($code)
    {
        $code = $this->code($code);
        $info = [];
        foreach (DB::table('item_equivalents')->where('item_code', $code)->orWhere('equivalent_code', $code)->get(['item_code', 'equivalent_code', 'reason', 'kind', 'source']) as $r) {
            $o = $this->k($r->item_code) === $this->k($code) ? $r->equivalent_code : $r->item_code;
            if ($o) $info[$this->k($o)] = $r;
        }
        if (!$info) return [];
        $rows = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')->whereIn('items.code', array_map('strval', array_map(function ($x) { return trim($x); }, array_keys($info))))
            ->select('items.code', 'items.name', 'items.sale_price', 'items.is_active', 'items.location', 'brands.name as brand', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))
            ->orderByDesc('stock')->get();
        return $rows->map(function ($r) use ($info) {
            $i = isset($info[$this->k($r->code)]) ? $info[$this->k($r->code)] : (object) ['kind' => 'equivalent', 'reason' => null, 'source' => null];
            return ['code' => $r->code, 'name' => $r->name, 'brand' => $r->brand, 'price' => round((float) $r->sale_price, 2), 'stock' => round((float) $r->stock, 2), 'active' => (bool) $r->is_active,
                'location' => $r->location, 'kind' => $i->kind, 'reason' => $i->reason, 'source' => $i->source];
        })->all();
    }

    /**
     * Indices pour une liste de résultats de recherche (≤ 60 codes) : nombre d'équivalents par article et, pour ceux
     * qui sont en rupture, les meilleurs équivalents DISPONIBLES. 5 requêtes indexées au plus, appelées en différé
     * par la page (la recherche elle-même n'est jamais ralentie).
     */
    public function hints(array $codes, $withPrice = true)
    {
        $req = [];
        foreach ($codes as $c) { $c = $this->code($c); if ($c !== '') $req[$this->k($c)] = $c; }
        $res = [];
        foreach ($this->hintsRaw(array_values($req), $withPrice) as $c => $h) { $kk = $this->k($c); $res[isset($req[$kk]) ? (string) $req[$kk] : (string) $c] = $h; }
        return $res;
    }

    private function hintsRaw(array $codes, $withPrice = true)
    {
        $codes = array_slice(array_values(array_unique(array_filter(array_map([$this, 'code'], $codes)))), 0, 60);
        if (!$codes) return [];
        $counts = $this->counts($codes);
        $with = array_keys(array_filter($counts));
        if (!$with) return [];
        $stock = DB::table('items')->whereIn('items.code', $with)->select('items.code', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))->pluck('stock', 'code')->all();
        $stockK = []; foreach ($stock as $sc => $sv) $stockK[$this->k($sc)] = $sv;
        $out = [];
        foreach ($with as $c) $out[(string) $c] = ['n' => (int) $counts[$c], 'out' => ((float) (isset($stockK[$this->k($c)]) ? $stockK[$this->k($c)] : 0)) <= 0, 'alts' => []];
        $outCodes = array_keys(array_filter($out, function ($o) { return $o['out']; }));
        if (!$outCodes) return $out;

        $outK = []; foreach (array_keys($out) as $oc) $outK[$this->k($oc)] = $oc;
        $nb = [];   // code en rupture => codes voisins
        foreach (DB::table('item_equivalents')->whereIn('item_code', $outCodes)->get(['item_code', 'equivalent_code']) as $r) $nb[$this->k($r->item_code)][] = $r->equivalent_code;
        foreach (DB::table('item_equivalents')->whereIn('equivalent_code', $outCodes)->get(['item_code', 'equivalent_code']) as $r) $nb[$this->k($r->equivalent_code)][] = $r->item_code;
        $all = []; foreach ($nb as $l) $all = array_merge($all, $l);
        $all = array_values(array_unique(array_filter($all)));
        if (!$all) return $out;
        $det = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')->whereIn('items.code', array_slice($all, 0, 300))->leftJoin('suppliers', 'suppliers.code', '=', 'items.codefournisseur')->where('items.is_active', 1)
            ->select('items.code', 'items.name', 'items.sale_price', 'items.cost_price', 'brands.name as brand', 'suppliers.name as supplier', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))->get()->keyBy(function ($d) { return $this->k($d->code); });
        foreach ($nb as $c => $list) {
            $alts = [];
            foreach (array_unique($list) as $o) {
                if (!isset($det[$this->k($o)]) || $this->k($o) === $this->k($c)) continue;
                $d = $det[$this->k($o)];
                $alts[] = ['code' => $d->code, 'name' => $d->name, 'brand' => $d->brand, 'stock' => round((float) $d->stock, 2), 'supplier' => $d->supplier, 'cost' => $withPrice ? round((float) $d->cost_price, 2) : null, 'price' => $withPrice ? round((float) $d->sale_price, 2) : null];
            }
            usort($alts, function ($x, $y) { return [$x['stock'] > 0 ? 0 : 1, $x['stock'] > 0 ? -$x['stock'] : (float) $x['cost']] <=> [$y['stock'] > 0 ? 0 : 1, $y['stock'] > 0 ? -$y['stock'] : (float) $y['cost']]; });
            if (isset($outK[(string) $c])) $out[$outK[(string) $c]]['alts'] = array_slice($alts, 0, 3);
        }
        return $out;
    }

    /** Nombre d'équivalents par code (pour les pastilles de la liste articles). */
    public function counts(array $codes)
    {
        $codes = array_values(array_unique(array_filter(array_map([$this, 'code'], $codes))));
        $out = [];
        foreach (array_chunk($codes, 300) as $ch) {
            foreach (DB::table('item_equivalents')->whereIn('item_code', $ch)->selectRaw('item_code as c, COUNT(*) as n')->groupBy('item_code')->get() as $r) $out[$r->c] = ($out[$r->c] ?? 0) + (int) $r->n;
            foreach (DB::table('item_equivalents')->whereIn('equivalent_code', $ch)->selectRaw('equivalent_code as c, COUNT(*) as n')->groupBy('equivalent_code')->get() as $r) $out[$r->c] = ($out[$r->c] ?? 0) + (int) $r->n;
        }
        return $out;
    }

    public function stats()
    {
        $pairs = (int) DB::table('item_equivalents')->count();
        $items = (int) DB::query()->fromSub(
            DB::table('item_equivalents')->select('item_code as c')->union(DB::table('item_equivalents')->select('equivalent_code as c')), 'u')->whereNotNull('c')->count();
        $noEq = DB::table('delivery_note_lines as l')->join('delivery_notes as d', 'd.id', '=', 'l.delivery_note_id')
            ->where('d.delivery_date', '>=', now()->subMonths(6)->toDateString())
            ->whereNotExists(function ($q) { $q->select(DB::raw(1))->from('item_equivalents as e')->whereRaw('e.item_code = l.article_code'); })
            ->whereNotExists(function ($q) { $q->select(DB::raw(1))->from('item_equivalents as e2')->whereRaw('e2.equivalent_code = l.article_code'); })
            ->distinct()->count('l.article_code');
        return ['pairs' => $pairs, 'items' => $items, 'sold_without_equivalent' => (int) $noEq];
    }

    /** Resynchronise les anciens identifiants à partir des codes (après un import d'articles) et retire les liens orphelins. */
    public function resync()
    {
        DB::statement('UPDATE item_equivalents e JOIN items a ON a.code = e.item_code JOIN items b ON b.code = e.equivalent_code SET e.item_id = a.id, e.equivalent_item_id = b.id WHERE e.item_id <> a.id OR e.equivalent_item_id <> b.id');
        return DB::table('item_equivalents')->whereNotExists(function ($q) { $q->select(DB::raw(1))->from('items')->whereRaw('items.code = item_equivalents.item_code'); })
            ->orWhereNotExists(function ($q) { $q->select(DB::raw(1))->from('items')->whereRaw('items.code = item_equivalents.equivalent_code'); })->delete();
    }

    // ───────────── suggestions automatiques ─────────────
    private function norm($name, array $brandWords)
    {
        $s = mb_strtolower(strtr((string) $name, ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'à' => 'a', 'â' => 'a', 'ô' => 'o', 'î' => 'i', 'ï' => 'i', 'ù' => 'u', 'û' => 'u', 'ç' => 'c', 'É' => 'e']));
        $t = preg_split('/[^a-z0-9]+/', $s, -1, PREG_SPLIT_NO_EMPTY);
        $stop = ['de' => 1, 'du' => 1, 'la' => 1, 'le' => 1, 'les' => 1, 'des' => 1, 'et' => 1, 'pour' => 1, 'avec' => 1, 'kit' => 0];
        $syn = ['avant' => 'av', 'arriere' => 'ar', 'droit' => 'dr', 'droite' => 'dr', 'gauche' => 'g', 'diametre' => 'diam', 'essence' => 'ess'];
        $keep = [];
        foreach ($t as $w) {
            if (isset($syn[$w])) $w = $syn[$w];
            elseif (strlen($w) > 4 && substr($w, -1) === 's') $w = substr($w, 0, -1);
            if (strlen($w) > 1 && !isset($stop[$w]) && !isset($brandWords[$w])) $keep[$w] = true;
        }
        $k = array_keys($keep); sort($k);
        return $k;
    }

    /**
     * Groupes d'articles qui ressemblent à des équivalents : même référence TecDoc, même code-barres,
     * ou même désignation (hors marque) dans la même famille avec des marques différentes.
     */
    public function suggest($limit = 60)
    {
        $groups = [];
        $add = function ($label, $conf, array $codes) use (&$groups) { $codes = array_values(array_unique($codes)); if (count($codes) >= 2 && count($codes) <= 12) $groups[] = ['label' => $label, 'confidence' => $conf, 'codes' => $codes]; };

        foreach ([['Ref_TecDoc', 'Même référence TecDoc'], ['barcode', 'Même code-barres']] as $f) {
            $rows = DB::table('items')->whereNotNull($f[0])->where($f[0], '<>', '')->where('is_active', 1)
                ->selectRaw($f[0] . ' as v, GROUP_CONCAT(code SEPARATOR "~|~") as codes, COUNT(*) as n')->groupBy($f[0])->havingRaw('COUNT(*) BETWEEN 2 AND 12')->limit(300)->get();
            foreach ($rows as $r) $add($f[1] . ' : ' . $r->v, 'forte', explode('~|~', $r->codes));
        }

        $brandWords = [];
        foreach (DB::table('brands')->pluck('name') as $bn) foreach ($this->norm($bn, []) as $w) $brandWords[$w] = true;
        $map = [];
        DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->select('id', 'code', 'name', 'brand_id', 'category_id')->orderBy('id')->chunk(5000, function ($chunk) use (&$map, $brandWords) {
            foreach ($chunk as $it) {
                $t = $this->norm($it->name, $brandWords);
                if (count($t) < 3) continue;
                $key = $it->category_id . '|' . implode(' ', $t);
                $map[$key][] = [$it->code, $it->brand_id];
            }
        });
        foreach ($map as $key => $list) {
            if (count($list) < 2 || count($list) > 12) continue;
            if (count(array_unique(array_column($list, 1))) < 2) continue;
            $add('Même désignation, marques différentes', 'probable', array_column($list, 0));
        }

        // retirer les groupes déjà entièrement reliés
        $allCodes = []; foreach ($groups as $g) $allCodes = array_merge($allCodes, $g['codes']);
        $have = $this->existingPairs(array_values(array_unique($allCodes)));
        $out = [];
        foreach ($groups as $g) {
            $missing = false; $c = $g['codes'];
            for ($i = 0; $i < count($c) && !$missing; $i++) for ($j = $i + 1; $j < count($c); $j++) if (!isset($have[$this->pairKey($c[$i], $c[$j])])) { $missing = true; break; }
            if ($missing) $out[] = $g;
        }
        usort($out, function ($x, $y) { return ($x['confidence'] === 'forte' ? 0 : 1) <=> ($y['confidence'] === 'forte' ? 0 : 1) ?: count($y['codes']) <=> count($x['codes']); });
        $out = array_slice($out, 0, $limit);
        // détails d'affichage
        $codes = []; foreach ($out as $g) $codes = array_merge($codes, $g['codes']);
        $det = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')->whereIn('items.code', array_values(array_unique($codes)))
            ->select('items.code', 'items.name', 'items.sale_price', 'brands.name as brand', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))->get()->keyBy('code');
        foreach ($out as &$g) {
            $g['items'] = array_values(array_filter(array_map(function ($c) use ($det) {
                if (!isset($det[$c])) return null; $d = $det[$c];
                return ['code' => $c, 'name' => $d->name, 'brand' => $d->brand, 'price' => round((float) $d->sale_price, 2), 'stock' => round((float) $d->stock, 2)];
            }, $g['codes'])));
        }
        unset($g);
        return $out;
    }

    /** Import tabulaire : lignes [code, équivalent(s), raison?]. */
    public function importRows(array $rows, $userId = null)
    {
        $res = ['rows' => 0, 'added' => 0, 'exists' => 0, 'missing' => [], 'ambiguous' => [], 'ignored' => 0, 'same' => 0];
        $this->lenient = true; $this->viaRef = []; $this->resolveCache = [];
        $n = 0; $reasonCol = null; $first = true;
        $cell = function ($v) { return trim(\App\Services\RefNormalizer::text($v)); };
        foreach ($rows as $r) {
            if (++$n > 5000) break;
            $r = array_values((array) $r);
            $cells = array_map($cell, $r);
            if (!array_filter($cells, function ($c) { return $c !== ''; })) continue;

            // Ligne d'en-tête : repère la colonne « raison / remarque / note » ; toutes les autres colonnes sont des références.
            if ($first) {
                $first = false;
                if (preg_match('/^(code|article|r[ée]f|r[ée]f[ée]rence)/iu', $cells[0])) {
                    foreach ($cells as $k => $h) { if ($k > 1 && preg_match('/raison|remarque|note|commentaire|observation/iu', $h)) { $reasonCol = $k; break; } }
                    continue;
                }
            }

            // Sans en-tête : la 3e colonne est une remarque si elle contient un espace (un code n'en contient pas), les suivantes sont des références.
            $reason = null; $refCells = [];
            foreach ($cells as $k => $c) {
                if ($c === '') continue;
                if ($reasonCol !== null) { if ($k === $reasonCol) { $reason = $c; continue; } }
                elseif ($k === 2 && preg_match('/\s/u', $c) && mb_strlen($c) > 12) { $reason = $c; continue; }
                $refCells[] = $c;
            }

            // Toutes les cellules (et tous les codes d'une cellule séparés par , ; | /) sont des références : la 1re est liée à chacune des autres.
            $codes = [];
            foreach ($refCells as $c) {
                foreach (preg_split('/[;,|\/]+/', $c, -1, PREG_SPLIT_NO_EMPTY) as $x) { $x = trim($x); if ($x !== '') $codes[] = $x; }
            }
            if (count($codes) < 2) { $res['ignored']++; continue; }
            $a = array_shift($codes);
            foreach ($codes as $b) {
                $res['rows']++;
                $x = $this->link($a, $b, $reason, 'equivalent', 'import', $userId);
                if ($x['status'] === 'added') $res['added'] += $x['added'];
                elseif ($x['status'] === 'exists') $res['exists']++;
                elseif ($x['status'] === 'missing') { if (count($res['missing']) < 60) $res['missing'][$x['code']] = true; }
                elseif ($x['status'] === 'ambiguous') { if (count($res['ambiguous']) < 60) $res['ambiguous'][$x['code']] = $x['n']; }
                elseif ($x['status'] === 'same') $res['same']++;
            }
        }
        $res['missing'] = array_keys($res['missing']);
        $amb = [];
        foreach ($res['ambiguous'] as $c => $k) { $amb[] = $c . ' (' . $k . ' articles)'; }
        $res['ambiguous'] = $amb;
        $res['via_ref'] = count($this->viaRef);
        $this->lenient = false; $this->resolveCache = [];
        return $res;
    }
}
