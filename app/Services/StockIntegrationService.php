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
        $cols = ['id', 'code', 'name', 'code_norm', 'barcode', 'cost_price', 'sale_price', 'prix_net', 'is_active'];
        foreach (array_chunk(array_map('strval', array_keys($norms)), 500) as $ch) foreach (Item::whereIn('code_norm', $ch)->get($cols) as $it) $byNorm[$it->code_norm][] = $it;
        foreach (array_chunk(array_map('strval', array_keys($digits)), 500) as $ch) foreach (Item::whereIn('barcode', $ch)->get($cols) as $it) $byBarcode[$it->barcode][] = $it;

        // références d'appel (seulement celles qui ne correspondent à aucun article) : on lit une fois les articles qui en ont, sans requête par ligne
        if ($norms && RefNormalizer::hasAppel()) {
            foreach (Item::where('ref_appel_norm', '<>', '')->get(array_merge($cols, ['ref_appel_norm'])) as $it) {
                foreach (explode(',', (string) $it->ref_appel_norm) as $tok) if ($tok !== '' && isset($norms[$tok]) && !isset($byNorm[$tok])) $byAppel[$tok][$it->id] = $it;
            }
        }

        // 2) une entrée par (article ou nouvelle référence) + magasin
        $agg = []; $order = [];
        foreach ($rows as $r) {
            $ref = RefNormalizer::text($r['reference']); $norm = RefNormalizer::norm($ref);
            $base = ['rows' => [$r['line']], 'ref' => $ref, 'flags' => [], 'status' => 'ok', 'message' => ''];
            $err = function ($msg) use ($base, &$agg, &$order, $r) { $k = 'e' . $r['line']; $agg[$k] = $base + ['qty' => 0, 'store_id' => null, 'store' => '', 'item' => null, 'new' => false]; $agg[$k]['status'] = 'error'; $agg[$k]['message'] = $msg; $order[] = $k; };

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
            if (count($items) > 1) { $err('Référence ambiguë : ' . count($items) . ' articles (' . implode(', ', array_map(function ($i) { return $i->code; }, array_slice($items, 0, 3))) . ')'); continue; }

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
                if ($viaBarcode) $agg[$key]['flags'][] = 'via code-barres';
                if ($viaAppel) $agg[$key]['flags'][] = 'via réf. d\'appel';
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

        $lines = []; $sum = ['rows' => count($rows), 'lines' => 0, 'ok' => 0, 'create' => 0, 'error' => 0, 'warn' => 0, 'unchanged' => 0, 'before' => 0.0, 'after' => 0.0, 'duplicates' => 0];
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
            $sum['before'] += $before; $sum['after'] += $after; $sum['lines']++;
            $lines[] = $this->out($a, $before, $after);
        }
        $sum['before'] = round($sum['before'], 2); $sum['after'] = round($sum['after'], 2);
        return ['lines' => $lines, 'summary' => $sum, 'mode' => $mode];
    }

    private function out(array $a, $before, $after)
    {
        $it = isset($a['item']) ? $a['item'] : null;
        return ['rows' => $a['rows'], 'ref' => $a['ref'], 'status' => $a['status'], 'message' => $a['message'], 'flags' => array_values(array_unique($a['flags'])),
            'item_id' => $it ? $it->id : null, 'code' => $it ? $it->code : null, 'name' => $it ? $it->name : (isset($a['name']) ? $a['name'] : ''), 'new' => !empty($a['new']),
            'store_id' => isset($a['store_id']) ? $a['store_id'] : null, 'store' => isset($a['store']) ? $a['store'] : '',
            'qty_file' => round(isset($a['qty']) ? $a['qty'] : 0, 2), 'before' => round($before, 2), 'after' => round($after, 2),
            'pa' => isset($a['pa']) ? $a['pa'] : null, 'pv' => isset($a['pv']) ? $a['pv'] : null];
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
