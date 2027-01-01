<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use App\Models\TvaGroup;
use Illuminate\Support\Facades\DB;

/**
 * Intégration de stock depuis un fichier (migration d'un ancien ERP) : analyse (aperçu) puis application.
 * Les deux étapes passent par la MÊME fonction analyse() : ce qui est appliqué est ce qui a été prévisualisé, recalculé sur l'état actuel de la base.
 */
class StockIntegrationService
{
    const MAX_ROWS = 20000;

    /** Synonymes d'en-têtes (comparés sans accents, espaces ni ponctuation). */
    private static $headers = [
        'reference'   => ['reference', 'ref', 'code', 'codearticle', 'article', 'refarticle'],
        'quantite'    => ['quantite', 'qte', 'qty', 'stock', 'quantitestock'],
        'magasin'     => ['magasin', 'store', 'depot', 'entrepot'],
        'designation' => ['designation', 'libelle', 'name', 'nom', 'description'],
        'prix_achat'  => ['prixachat', 'pa', 'cost', 'costprice', 'prixdachat', 'paht'],
        'prix_vente'  => ['prixvente', 'pv', 'sale', 'saleprice', 'prixht', 'prixdevente', 'pvht'],
    ];

    public static function number($v)
    {
        if ($v === null) return null;
        if (is_int($v) || is_float($v)) return (float) $v;
        $s = trim(str_replace(["\xC2\xA0", ' '], '', (string) $v));
        if ($s === '') return null;
        if (strpos($s, ',') !== false && strpos($s, '.') !== false) $s = strrpos($s, ',') > strrpos($s, '.') ? str_replace('.', '', $s) : str_replace(',', '', $s);
        $s = str_replace(',', '.', $s);
        return preg_match('/^[+-]?\d+(\.\d+)?$/', $s) ? (float) $s : false;   // false = illisible
    }

    private static function hkey($h)
    {
        $s = trim((string) $h);
        if (function_exists('transliterator_transliterate')) { $t = @transliterator_transliterate('Any-Latin; Latin-ASCII', $s); if (is_string($t) && $t !== '') $s = $t; }
        elseif (function_exists('iconv')) { $t = @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s); if (is_string($t) && $t !== '') $s = $t; }
        return strtolower(preg_replace('/[^A-Za-z0-9]/', '', $s));
    }

    /** Transforme les lignes brutes (première ligne = en-têtes) en lignes associatives. Retourne [rows, erreur|null]. */
    public function parseRows(array $raw)
    {
        $raw = array_values($raw);
        if (count($raw) < 2) return [[], 'Le fichier ne contient aucune ligne de données.'];
        $map = [];
        foreach ($raw[0] as $i => $h) {
            $k = self::hkey($h);
            foreach (self::$headers as $field => $syn) {
                if (!isset($map[$field]) && in_array($k, array_map('strtolower', $syn), true)) $map[$field] = $i;
            }
        }
        if (!isset($map['reference']) || !isset($map['quantite'])) return [[], 'Colonnes obligatoires introuvables : « reference » et « quantite ». Utilisez le modèle à télécharger.'];
        $rows = [];
        for ($n = 1; $n < count($raw); $n++) {
            $r = $raw[$n];
            $line = ['line' => $n + 1];
            foreach (self::$headers as $field => $_) $line[$field] = isset($map[$field]) && isset($r[$map[$field]]) ? $r[$map[$field]] : null;
            if (RefNormalizer::text($line['reference']) === '' && ($line['quantite'] === null || trim((string) $line['quantite']) === '')) continue;   // ligne vide
            $rows[] = $line;
            if (count($rows) > self::MAX_ROWS) return [[], 'Fichier trop grand : ' . self::MAX_ROWS . ' lignes maximum par intégration.'];
        }
        return [$rows, null];
    }

    /**
     * @param array $opts mode (init|add), store_id (magasin par défaut), create (bool), prices (bool)
     * @return array lines[] (agrégées par article + magasin), summary
     */
    public function analyse(array $rows, array $opts)
    {
        $mode = $opts['mode'] === 'add' ? 'add' : 'init';
        $create = !empty($opts['create']); $prices = !empty($opts['prices']);
        $defaultStore = (int) $opts['store_id'];

        $stores = []; foreach (Store::all(['id', 'name']) as $s) $stores[self::hkey($s->name)] = $s;
        $storesById = []; foreach ($stores as $s) $storesById[$s->id] = $s;

        // 1) clés de référence, puis articles correspondants (une requête par paquet de 500)
        $norms = []; $digits = [];
        foreach ($rows as $r) {
            $k = RefNormalizer::norm($r['reference']); if ($k !== '') $norms[$k] = true;
            $t = RefNormalizer::text($r['reference']); if (preg_match('/^\d{8,14}$/', $t)) $digits[$t] = true;
        }
        $byNorm = []; $byBarcode = []; $byAppel = [];
        $cols = ['id', 'code', 'name', 'brand_id', 'code_norm', 'barcode', 'cost_price', 'sale_price', 'prix_net', 'is_active'];
        foreach (array_chunk(array_map('strval', array_keys($norms)), 500) as $ch) foreach (Item::whereIn('code_norm', $ch)->get($cols) as $it) $byNorm[$it->code_norm][] = $it;
        foreach (array_chunk(array_map('strval', array_keys($digits)), 500) as $ch) foreach (Item::whereIn('barcode', $ch)->get($cols) as $it) $byBarcode[$it->barcode][] = $it;

        // rapprochement par sous-chaîne (options de la page) : réf. système incluse dans celle du fichier (sub_in) et / ou l'inverse (sub_has)
        $subIn = !empty($opts['sub_in']); $subHas = !empty($opts['sub_has']);
        $subMin = self::subMin(isset($opts['sub_min']) ? $opts['sub_min'] : 5);
        $choices = isset($opts['choices']) && is_array($opts['choices']) ? $opts['choices'] : [];   // [n° de ligne => id article] : choix manuels des lignes ambiguës

        // références d'appel (seulement celles qui ne correspondent à aucun article) : on lit une fois les articles qui en ont, sans requête par ligne
        $hasAppel = RefNormalizer::hasAppel();
        if ($norms && $hasAppel) {
            // lecture LÉGÈRE (id + clés seulement, jamais un modèle par article : ça épuisait la mémoire sur un gros catalogue)
            $hit = [];
            foreach (self::scan('ref_appel_norm') as $r) {
                foreach (explode(',', (string) $r->ref_appel_norm) as $tok) {
                    if ($tok !== '' && isset($norms[$tok]) && !isset($byNorm[$tok])) $hit[$tok][(int) $r->id] = true;
                }
            }
            $need = []; foreach ($hit as $ids) foreach ($ids as $id => $_) $need[$id] = true;
            $byId = [];
            foreach (array_chunk(array_keys($need), 500) as $ch) foreach (Item::whereIn('id', $ch)->get($cols) as $it) $byId[$it->id] = $it;
            foreach ($hit as $tok => $ids) foreach ($ids as $id => $_) if (isset($byId[$id])) $byAppel[$tok][$id] = $byId[$id];
            unset($hit, $need, $byId);
        }

        // références du fichier sans correspondance exacte : candidates au rapprochement par sous-chaîne
        $bySub = [];
        if (($subIn || $subHas) && $norms) {
            $unmatched = [];
            foreach (array_keys($norms) as $n) { $n = (string) $n; if (!isset($byNorm[$n]) && !isset($byAppel[$n]) && mb_strlen($n) >= $subMin) $unmatched[$n] = true; }
            if ($unmatched) $bySub = $this->subMatches(array_keys($unmatched), $subIn, $subHas, $subMin, $cols, $hasAppel);
        }

        // 2) une entrée par (article ou nouvelle référence) + magasin
        $agg = []; $order = [];
        foreach ($rows as $r) {
            $ref = RefNormalizer::text($r['reference']); $norm = RefNormalizer::norm($ref);
            $base = ['rows' => [$r['line']], 'ref' => $ref, 'flags' => [], 'status' => 'ok', 'message' => ''];
            $err = function ($msg, $cands = null) use ($base, &$agg, &$order, $r) { $k = 'e' . $r['line']; $agg[$k] = $base + ['qty' => 0, 'store_id' => null, 'store' => '', 'item' => null, 'new' => false]; $agg[$k]['status'] = 'error'; $agg[$k]['message'] = $msg; if ($cands) $agg[$k]['cands'] = $cands; $order[] = $k; };

            if ($norm === '') { $err('Référence vide'); continue; }
            $q = self::number($r['quantite']);
            if ($q === null || $q === false) { $err($q === null ? 'Quantité vide' : 'Quantité illisible « ' . mb_substr((string) $r['quantite'], 0, 20) . ' »'); continue; }
            if ($mode === 'init' && $q < 0) { $err('Quantité négative interdite en mode « initialiser »'); continue; }
            if (abs($q) > 99999999) { $err('Quantité trop grande'); continue; }

            // magasin
            $storeLabel = RefNormalizer::text($r['magasin']);
            if ($storeLabel !== '') {
                $sk = self::hkey($storeLabel);
                if (!isset($stores[$sk])) { $err('Magasin inconnu « ' . mb_substr($storeLabel, 0, 40) . ' »'); continue; }
                $store = $stores[$sk];
            } else {
                if (!isset($storesById[$defaultStore])) { $err('Aucun magasin par défaut'); continue; }
                $store = $storesById[$defaultStore];
            }

            // article
            $items = isset($byNorm[$norm]) ? $byNorm[$norm] : [];
            $viaBarcode = false;
            if (!$items && isset($byBarcode[$ref])) { $items = $byBarcode[$ref]; $viaBarcode = true; }
            $viaAppel = false;
            if (!$items && isset($byAppel[$norm])) { $items = array_values($byAppel[$norm]); $viaAppel = true; }
            $viaSub = null;
            if (!$items && isset($bySub[$norm])) { $items = $bySub[$norm]['items']; $viaSub = $bySub[$norm]; }
            $manual = false;
            if (count($items) > 1 && isset($choices[(int) $r['line']])) {        // choix fait à la main dans l'aperçu : on prend l'article désigné parmi les candidats
                foreach ($items as $cand) if ((int) $cand->id === (int) $choices[(int) $r['line']]) { $items = [$cand]; $manual = true; break; }
            }
            if (count($items) > 1) { $err('Référence ambiguë' . ($viaSub ? ' (sous-chaîne)' : '') . ' : ' . count($items) . ' articles (' . implode(', ', array_map(function ($i) { return $i->code; }, array_slice($items, 0, 3))) . ')', self::candidates(array_slice($items, 0, 8))); continue; }

            $pa = self::number($r['prix_achat']); $pv = self::number($r['prix_vente']);
            $name = trim((string) RefNormalizer::text($r['designation']));
            if ($pa === false || $pv === false || ($pa !== null && $pa < 0) || ($pv !== null && $pv < 0)) { $err('Prix illisible ou négatif'); continue; }

            if ($items) {
                $item = $items[0]; $key = 'i' . $item->id . '|' . $store->id; $isNew = false;
            } else {
                if (!$create) { $err('Article introuvable (cochez « Créer les articles inexistants » pour les ajouter)'); continue; }
                $item = null; $key = 'n' . $norm . '|' . $store->id; $isNew = true;
            }

            if (!isset($agg[$key])) {
                $agg[$key] = $base + ['qty' => 0.0, 'store_id' => $store->id, 'store' => $store->name, 'item' => $item, 'new' => $isNew, 'name' => $name, 'pa' => null, 'pv' => null];
                $agg[$key]['rows'] = []; $order[] = $key;
                if ($manual) $agg[$key]['flags'][] = 'choix manuel';
                if ($viaBarcode) $agg[$key]['flags'][] = 'via code-barres';
                if ($viaAppel) $agg[$key]['flags'][] = 'via réf. d\'appel';
                if ($viaSub) $agg[$key]['flags'][] = $viaSub['via'] === 'in' ? 'sous-chaîne : réf. système « ' . $viaSub['key'] . ' » incluse dans celle du fichier' : 'sous-chaîne : réf. du fichier incluse dans « ' . $viaSub['key'] . ' » (système)';
                if ($item && !$item->is_active) $agg[$key]['flags'][] = 'article inactif';
            }
            $a = &$agg[$key];
            $a['rows'][] = $r['line']; $a['qty'] += $q;
            if ($name !== '' && empty($a['name'])) $a['name'] = $name;
            if ($pa !== null) $a['pa'] = $pa; if ($pv !== null) $a['pv'] = $pv;
            unset($a);
        }

        // 3) stock actuel + calcul avant / après
        $itemIds = []; foreach ($agg as $a) if (!empty($a['item'])) $itemIds[$a['item']->id] = true;
        $cur = [];
        foreach (array_chunk(array_keys($itemIds), 500) as $ch) foreach (Stock::whereIn('item_id', $ch)->get(['item_id', 'store_id', 'quantity']) as $s) $cur[$s->item_id . '|' . $s->store_id] = (float) $s->quantity;

        $lines = []; $sum = ['rows' => count($rows), 'lines' => 0, 'ok' => 0, 'create' => 0, 'error' => 0, 'warn' => 0, 'unchanged' => 0, 'before' => 0.0, 'after' => 0.0, 'duplicates' => 0, 'fuzzy' => 0];
        foreach ($order as $k) {
            $a = $agg[$k];
            if ($a['status'] === 'error') { $sum['error']++; $lines[] = $this->out($a, 0, 0); continue; }
            if ($a['new'] && empty($a['name'])) { $a['status'] = 'error'; $a['message'] = 'Article introuvable et désignation vide : impossible de le créer'; $sum['error']++; $lines[] = $this->out($a, 0, 0); continue; }
            $before = !empty($a['item']) ? (isset($cur[$a['item']->id . '|' . $a['store_id']]) ? $cur[$a['item']->id . '|' . $a['store_id']] : 0.0) : 0.0;
            $after = $mode === 'init' ? round($a['qty'], 2) : round($before + $a['qty'], 2);
            if ($after < 0) { $a['status'] = 'error'; $a['message'] = 'Résultat négatif (' . $before . ' + ' . round($a['qty'], 2) . ')'; $sum['error']++; $lines[] = $this->out($a, $before, $after); continue; }
            if (count($a['rows']) > 1) { $a['flags'][] = count($a['rows']) . ' lignes cumulées'; $sum['duplicates']++; }
            if ($a['new']) { $a['status'] = 'create'; $a['message'] = 'Sera créé'; $sum['create']++; }
            elseif (abs($after - $before) < 0.005) { $a['status'] = 'same'; $a['message'] = 'Déjà à cette quantité'; $sum['unchanged']++; }
            else { $sum['ok']++; }
            if ($a['item'] && ($a['pa'] !== null || $a['pv'] !== null)) {
                if (!$prices) $a['flags'][] = 'prix ignorés';
                elseif ($a['item']->prix_net) $a['flags'][] = 'prix net protégé';
            }
            if ($a['flags']) $sum['warn']++;
            foreach ($a['flags'] as $fl) if (strpos($fl, 'sous-chaîne') === 0) { $sum['fuzzy']++; break; }
            $sum['before'] += $before; $sum['after'] += $after; $sum['lines']++;
            $lines[] = $this->out($a, $before, $after);
        }
        $sum['before'] = round($sum['before'], 2); $sum['after'] = round($sum['after'], 2);
        return ['lines' => $lines, 'summary' => $sum, 'mode' => $mode];
    }

    /** Parcourt les articles qui ont une valeur dans $col, par paquets de 20 000 (id + colonne seulement) : mémoire constante, même avec des millions d'articles. */
    private static function scan($col)
    {
        $last = 0;
        while (true) {
            $rows = DB::table('items')->where('id', '>', $last)->where($col, '<>', '')->orderBy('id')->limit(20000)->get(['id', $col]);
            if ($rows->isEmpty()) return;
            foreach ($rows as $r) yield $r;
            $last = (int) $rows->last()->id;
            unset($rows);
        }
    }

    /** Longueur minimale d'une référence pour le rapprochement par sous-chaîne (3 à 20, 5 par défaut) : évite les correspondances au hasard. */
    public static function subMin($v)
    {
        $n = (int) $v;
        return $n < 3 ? 5 : min(20, $n);
    }

    /** Toutes les sous-chaînes distinctes de $s de longueur >= $min (hors $s elle-même). */
    public static function substrings($s, $min)
    {
        $out = []; $L = mb_strlen($s);
        for ($len = $L - 1; $len >= $min; $len--) {
            for ($i = 0; $i + $len <= $L; $i++) $out[mb_substr($s, $i, $len)] = true;
        }
        return array_keys($out);
    }

    /**
     * Choisit l'article visé par une référence du fichier quand aucune égalité exacte n'existe (fonction pure, testable).
     * $sysIn : clés système (code / réf. d'appel normalisés) qui sont des sous-chaînes de la réf. du fichier, avec leurs articles : [clé => [id => article]]
     * Règle : la clé la PLUS LONGUE l'emporte ; plusieurs articles sur cette longueur = ambigu.
     * Retourne ['key' => clé, 'items' => [id => article]] ou null.
     */
    public static function pickLongest(array $sysIn)
    {
        $best = null; $bl = 0;
        foreach ($sysIn as $key => $its) {
            $l = mb_strlen((string) $key);
            if ($l > $bl) { $bl = $l; $best = [(string) $key => $its]; }
            elseif ($l === $bl) { $best[(string) $key] = $its; }
        }
        if (!$best) return null;
        $items = []; $k0 = null;
        foreach ($best as $k => $its) { if ($k0 === null) $k0 = $k; foreach ($its as $id => $it) $items[$id] = $it; }
        return ['key' => $k0, 'items' => $items];
    }

    /**
     * Cherche chaque aiguille dans une liste d'entrées [[id, clé], ...] (fonction pure). Retourne [aiguille => [id => clé]] (6 articles maximum par aiguille).
     * Toutes les clés sont mises bout à bout dans UNE chaîne (séparateur « \n ») : un strpos par aiguille, sans requête SQL par référence.
     */
    public static function hayFind(array $entries, array $needles)
    {
        $hay = ''; $starts = []; $ids = [];
        foreach ($entries as $e) { $starts[] = strlen($hay); $ids[] = (int) $e[0]; $hay .= $e[1] . "\n"; }
        return self::hayScan($hay, $starts, $ids, $needles);
    }

    /** Même recherche, sur une chaîne déjà construite : $starts[i] = position de la clé i dans $hay, $ids[i] = article (deux tableaux d'entiers : très léger en mémoire). */
    public static function hayScan($hay, array $starts, array $ids, array $needles)
    {
        $n = count($starts); $out = [];
        foreach ($needles as $needle) {
            $needle = (string) $needle;
            if ($needle === '' || $n === 0) continue;
            $found = []; $off = 0;
            while (count($found) <= 5 && ($p = strpos($hay, $needle, $off)) !== false) {
                $lo = 0; $hi = $n - 1;
                while ($lo < $hi) { $mid = ($lo + $hi + 1) >> 1; if ($starts[$mid] <= $p) $lo = $mid; else $hi = $mid - 1; }
                if (!isset($found[$ids[$lo]])) {
                    $end = isset($starts[$lo + 1]) ? $starts[$lo + 1] - 1 : strlen($hay) - 1;
                    $found[$ids[$lo]] = substr($hay, $starts[$lo], $end - $starts[$lo]);
                }
                $off = isset($starts[$lo + 1]) ? $starts[$lo + 1] : strlen($hay);
            }
            if ($found) $out[$needle] = $found;
        }
        return $out;
    }

    /**
     * Rapprochement par sous-chaîne pour les références sans égalité exacte.
     *  sub_in  : une référence système (code ou réf. d'appel) est CONTENUE dans la référence du fichier (fichier plus long).
     *  sub_has : la référence du fichier est CONTENUE dans une référence système (système plus long).
     * Retourne [réf. normalisée du fichier => ['items' => [article, ...], 'via' => 'in'|'has', 'key' => réf. système]].
     * Plusieurs articles possibles = l'entrée contient plusieurs articles : la ligne sera refusée comme ambiguë (jamais de choix au hasard).
     */
    private function subMatches(array $unmatched, $subIn, $subHas, $min, array $cols, $hasAppel)
    {
        $res = [];
        // (a) système ⊂ fichier : recherche INDEXÉE (toutes les sous-chaînes possibles de la réf. du fichier, par paquets)
        $cand = [];
        if ($subIn) {
            $subsOf = []; $all = [];
            foreach ($unmatched as $n) {
                if (mb_strlen($n) > 60) continue;
                $subsOf[$n] = self::substrings($n, $min);
                foreach ($subsOf[$n] as $x) $all[$x] = true;
            }
            $sys = [];
            foreach (array_chunk(array_map('strval', array_keys($all)), 500) as $ch) {
                foreach (Item::whereIn('code_norm', $ch)->get($cols) as $it) $sys[(string) $it->code_norm][$it->id] = $it;
            }
            // références d'appel qui sont l'une de ces sous-chaînes (lecture légère, puis chargement des seuls articles concernés)
            $appelIn = [];
            if ($hasAppel && $all) {
                foreach (self::scan('ref_appel_norm') as $r) {
                    foreach (explode(',', (string) $r->ref_appel_norm) as $tok) if ($tok !== '' && isset($all[$tok])) $appelIn[$tok][(int) $r->id] = true;
                }
                $need = []; foreach ($appelIn as $ids) foreach ($ids as $id => $_) $need[$id] = true;
                $byId = [];
                foreach (array_chunk(array_keys($need), 500) as $ch) foreach (Item::whereIn('id', $ch)->get($cols) as $it) $byId[$it->id] = $it;
                foreach ($appelIn as $tok => $ids) foreach ($ids as $id => $_) { if (isset($byId[$id])) $appelIn[$tok][$id] = $byId[$id]; else unset($appelIn[$tok][$id]); }
                unset($byId, $need);
            }
            foreach ($subsOf as $n => $subs) {
                $found = [];
                foreach ($subs as $x) {
                    $x = (string) $x;
                    if (isset($sys[$x])) foreach ($sys[$x] as $id => $it) $found[$x][$id] = $it;
                    if (isset($appelIn[$x])) foreach ($appelIn[$x] as $id => $it) $found[$x][$id] = $it;
                }
                $pick = self::pickLongest($found);
                if ($pick) $res[$n] = ['items' => array_values($pick['items']), 'via' => 'in', 'key' => $pick['key']];
            }
        }
        // (b) fichier ⊂ système : on cherche la référence dans la liste des références système (une seule chaîne en mémoire)
        if ($subHas) {
            $todo = [];
            foreach ($unmatched as $n) if (!isset($res[$n])) $todo[] = $n;
            if ($todo) {
                // UNE chaîne + deux tableaux d'entiers (au lieu d'un tableau par article) : quelques Mo même avec des centaines de milliers d'articles
                $hay = ''; $starts = []; $hids = [];
                foreach (self::scan('code_norm') as $r) { $starts[] = strlen($hay); $hids[] = (int) $r->id; $hay .= $r->code_norm . "\n"; }
                if ($hasAppel) {
                    foreach (self::scan('ref_appel_norm') as $r) {
                        foreach (explode(',', (string) $r->ref_appel_norm) as $tok) if ($tok !== '' && mb_strlen($tok) >= $min) { $starts[] = strlen($hay); $hids[] = (int) $r->id; $hay .= $tok . "\n"; }
                    }
                }
                $found = self::hayScan($hay, $starts, $hids, $todo);
                unset($hay, $starts, $hids);
                foreach ($todo as $n) {
                    if (empty($found[$n])) continue;
                    $ids = $found[$n]; $keys = $ids;
                    $items = [];
                    foreach (array_chunk(array_keys($ids), 500) as $ch) foreach (Item::whereIn('id', $ch)->get($cols) as $it) $items[] = $it;
                    if (!$items) continue;
                    $first = $items[0];
                    $res[$n] = ['items' => $items, 'via' => 'has', 'key' => isset($keys[$first->id]) ? $keys[$first->id] : (string) $first->code_norm];
                }
            }
        }
        return $res;
    }

    /** Articles candidats d'une ligne ambiguë : id, code, désignation, marque (pour choisir dans l'aperçu). */
    public static function candidates(array $items)
    {
        $bids = [];
        foreach ($items as $i) if (!empty($i->brand_id)) $bids[(int) $i->brand_id] = true;
        $brands = $bids ? DB::table('brands')->whereIn('id', array_keys($bids))->pluck('name', 'id')->all() : [];
        $out = [];
        foreach ($items as $i) $out[] = ['id' => (int) $i->id, 'code' => (string) $i->code, 'name' => (string) $i->name, 'brand' => !empty($i->brand_id) && isset($brands[$i->brand_id]) ? (string) $brands[$i->brand_id] : ''];
        return $out;
    }

    private function out(array $a, $before, $after)
    {
        $it = isset($a['item']) ? $a['item'] : null;
        return ['rows' => $a['rows'], 'ref' => $a['ref'], 'status' => $a['status'], 'message' => $a['message'], 'flags' => array_values(array_unique($a['flags'])),
            'item_id' => $it ? $it->id : null, 'code' => $it ? $it->code : null, 'name' => $it ? $it->name : (isset($a['name']) ? $a['name'] : ''), 'new' => !empty($a['new']),
            'store_id' => isset($a['store_id']) ? $a['store_id'] : null, 'store' => isset($a['store']) ? $a['store'] : '',
            'qty_file' => round(isset($a['qty']) ? $a['qty'] : 0, 2), 'before' => round($before, 2), 'after' => round($after, 2),
            'pa' => isset($a['pa']) ? $a['pa'] : null, 'pv' => isset($a['pv']) ? $a['pv'] : null,
            'cands' => isset($a['cands']) ? $a['cands'] : null, 'line' => isset($a['rows'][0]) ? (int) $a['rows'][0] : null];
    }

    /** Applique l'intégration (transaction unique : tout ou rien). Retourne l'enregistrement du lot. */
    public function apply(array $analysis, array $opts, $userId, $fileName, $fileHash)
    {
        $mode = $analysis['mode'];
        $todo = array_values(array_filter($analysis['lines'], function ($l) { return in_array($l['status'], ['ok', 'create'], true); }));
        if (!$todo) throw new \RuntimeException('Aucune ligne à appliquer.');
        $tva = TvaGroup::where('rate', 20)->first();

        return DB::transaction(function () use ($todo, $mode, $opts, $userId, $fileName, $fileHash, $tva) {
            $id = DB::table('stock_integrations')->insertGetId(['file_name' => mb_substr((string) $fileName, 0, 190), 'file_hash' => $fileHash, 'mode' => $mode,
                'default_store_id' => (int) $opts['store_id'], 'create_items' => !empty($opts['create']) ? 1 : 0, 'update_prices' => !empty($opts['prices']) ? 1 : 0,
                'status' => 'applied', 'user_id' => $userId, 'created_at' => now(), 'updated_at' => now()]);
            $number = 'MIG-' . date('Ymd') . '-' . str_pad($id, 4, '0', STR_PAD_LEFT);
            $type = $mode === 'init' ? 'inventaire' : 'ajustement';
            $created = 0; $count = 0; $deltaSum = 0.0; $movs = []; $lns = [];

            foreach ($todo as $l) {
                $isNew = false;
                if ($l['new']) {
                    $norm = RefNormalizer::norm($l['ref']);
                    $item = Item::where('code_norm', $norm)->first();            // recontrôle : créé entre l'aperçu et maintenant ?
                    if (!$item) {
                        $item = Item::create(['code' => mb_substr($l['ref'], 0, 190), 'name' => mb_substr($l['name'], 0, 250), 'cost_price' => $l['pa'] !== null ? $l['pa'] : 0, 'sale_price' => $l['pv'] !== null ? $l['pv'] : 0,
                            'tva_group_id' => $tva ? $tva->id : null, 'store_id' => $l['store_id'], 'is_active' => 1, 'stock_min' => 0, 'stock_max' => 0]);
                        $isNew = true; $created++;
                    }
                } else {
                    $item = Item::find($l['item_id']);
                    if (!$item) continue;
                    if (!empty($opts['prices']) && !$item->prix_net) {
                        $upd = []; if ($l['pa'] !== null) $upd['cost_price'] = $l['pa']; if ($l['pv'] !== null) $upd['sale_price'] = $l['pv'];
                        if ($upd) { $item->forceFill($upd)->save(); }
                    }
                }
                $stock = Stock::where('item_id', $item->id)->where('store_id', $l['store_id'])->lockForUpdate()->first() ?: new Stock(['item_id' => $item->id, 'store_id' => $l['store_id'], 'quantity' => 0]);
                $before = (float) $stock->quantity;
                $after = $mode === 'init' ? round($l['qty_file'], 2) : round($before + $l['qty_file'], 2);
                $delta = round($after - $before, 2);
                if ($delta != 0 || !$stock->exists) { $stock->quantity = $after; $stock->save(); }
                if ($delta != 0) {
                    $movs[] = ['item_id' => $item->id, 'store_id' => $l['store_id'], 'quantity' => $delta, 'type' => $type, 'reference' => $number,
                        'note' => 'Intégration stock ' . $number . ($mode === 'init' ? ' (initialisation)' : ' (ajout)') . ' : ' . $before . ' → ' . $after,
                        'cost_price' => round((float) ($l['pa'] !== null ? $l['pa'] : $item->cost_price), 4), 'created_at' => now(), 'updated_at' => now()];
                }
                $lns[] = ['integration_id' => $id, 'item_id' => $item->id, 'store_id' => $l['store_id'], 'before_qty' => $before, 'after_qty' => $after, 'delta' => $delta, 'created_item' => $isNew ? 1 : 0];
                $count++; $deltaSum += $delta;
                if (count($movs) >= 400) { DB::table('stock_movements')->insert($movs); $movs = []; }
                if (count($lns) >= 400) { DB::table('stock_integration_lines')->insert($lns); $lns = []; }
            }
            if ($movs) DB::table('stock_movements')->insert($movs);
            if ($lns) DB::table('stock_integration_lines')->insert($lns);
            DB::table('stock_integrations')->where('id', $id)->update(['number' => $number, 'lines_count' => $count, 'created_count' => $created, 'qty_delta' => round($deltaSum, 2), 'updated_at' => now()]);
            return ['id' => $id, 'number' => $number, 'lines' => $count, 'created' => $created, 'delta' => round($deltaSum, 2)];
        });
    }

    /** Annule un lot : retire les écarts appliqués (les mouvements faits depuis sont conservés) ; les articles créés par le lot sont désactivés. */
    public function cancel($id, $userId)
    {
        return DB::transaction(function () use ($id, $userId) {
            $int = DB::table('stock_integrations')->where('id', $id)->lockForUpdate()->first();
            if (!$int) throw new \RuntimeException('Intégration introuvable.');
            if ($int->status !== 'applied') throw new \RuntimeException('Cette intégration est déjà annulée.');
            $reverted = 0; $negative = 0; $deactivated = 0; $movs = [];
            foreach (DB::table('stock_integration_lines')->where('integration_id', $id)->orderBy('id')->get() as $l) {
                if ((float) $l->delta != 0) {
                    $stock = Stock::where('item_id', $l->item_id)->where('store_id', $l->store_id)->lockForUpdate()->first();
                    if ($stock) {
                        $stock->quantity = round((float) $stock->quantity - (float) $l->delta, 2); $stock->save();
                        if ($stock->quantity < 0) $negative++;
                        $movs[] = ['item_id' => $l->item_id, 'store_id' => $l->store_id, 'quantity' => -(float) $l->delta, 'type' => 'ajustement', 'reference' => 'ANNUL-' . $int->number,
                            'note' => 'Annulation de l\'intégration stock ' . $int->number, 'created_at' => now(), 'updated_at' => now()];
                        $reverted++;
                    }
                }
                if ($l->created_item) { $deactivated += DB::table('items')->where('id', $l->item_id)->where('is_active', 1)->update(['is_active' => 0]); }
            }
            foreach (array_chunk($movs, 400) as $ch) DB::table('stock_movements')->insert($ch);
            DB::table('stock_integrations')->where('id', $id)->update(['status' => 'cancelled', 'cancelled_by' => $userId, 'cancelled_at' => now(), 'updated_at' => now()]);
            return ['reverted' => $reverted, 'negative' => $negative, 'deactivated' => $deactivated];
        });
    }
}
