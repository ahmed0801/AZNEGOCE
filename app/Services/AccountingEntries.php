<?php

namespace App\Services;

/**
 * Génération des écritures comptables à partir des pièces de l'ERP (ventes, avoirs, achats, règlements, transferts).
 *
 * Tout le calcul est PUR (tableaux en entrée, tableaux en sortie, montants en centimes entiers) :
 * il ne lit pas la base et ne modifie rien. Le contrôleur lit la base, appelle generate(), puis met en forme.
 *
 * Convention : un montant en centimes POSITIF = débit, NÉGATIF = crédit.
 */
class AccountingEntries
{
    /** Réglages par défaut. Les comptes de ventes / TVA / client reprennent ceux de l'ancien export comptable. */
    public static function defaults()
    {
        return [
            'acc_sales_account'        => '70702000',
            'acc_sales_vat_account'    => '44571000',
            'acc_customer_account'     => '9CB',
            'acc_purchase_account'     => '60700000',
            'acc_purchase_vat_account' => '44566000',
            'acc_supplier_account'     => '40100000',
            'acc_suspense_account'     => '47100000',
            'acc_vat_map_sales'        => '',
            'acc_vat_map_purchase'     => '',
            'acc_j_sales'              => 'VE',
            'acc_j_purchases'          => 'HA',
            'acc_j_bank'               => 'BQ',
            'acc_j_cash'               => 'CA',
            'acc_j_misc'               => 'OD',
            'acc_siren'                => '',
        ];
    }

    public static function config(array $stored)
    {
        $cfg = self::defaults();
        foreach ($cfg as $k => $v) {
            if (isset($stored[$k]) && trim((string) $stored[$k]) !== '') $cfg[$k] = trim((string) $stored[$k]);
            elseif (isset($stored[$k]) && in_array($k, ['acc_vat_map_sales', 'acc_vat_map_purchase', 'acc_siren'], true)) $cfg[$k] = trim((string) $stored[$k]);
        }
        return $cfg;
    }

    public static function c($x)
    {
        return (int) round(((float) $x) * 100);
    }

    /** Clé de taux stable : 20 → "20.00". */
    public static function rk($rate)
    {
        return number_format((float) $rate, 2, '.', '');
    }

    /** "20=44571200" / "5.5=44571100" (une ligne par taux) → ['20.00' => '44571200', ...] */
    public static function parseVatMap($text)
    {
        $map = [];
        foreach (preg_split('/[\r\n;]+/', (string) $text) as $line) {
            $line = trim($line);
            if ($line === '' || strpos($line, '=') === false) continue;
            list($r, $a) = array_map('trim', explode('=', $line, 2));
            $r = str_replace([',', '%', ' '], ['.', '', ''], $r);
            if (!is_numeric($r) || $a === '') continue;
            $map[self::rk($r)] = $a;
        }
        return $map;
    }

    public static function vatAccount($rate, array $map, $default)
    {
        $k = self::rk($rate);
        return isset($map[$k]) ? $map[$k] : $default;
    }

    /** Ramène un taux calculé (ex. 19,02) sur un taux connu (19) s'il est à moins de 0,6 point, sinon arrondi à 1 décimale. */
    public static function snapRate($rate, array $known)
    {
        $best = null; $bd = 0.6;
        foreach ($known as $k) {
            $d = abs($rate - (float) $k);
            if ($d < $bd) { $bd = $d; $best = (float) $k; }
        }
        return $best !== null ? $best : round($rate, 1);
    }

    /**
     * Répartit HT / TVA d'une pièce par taux, en respectant EXACTEMENT les totaux de l'en-tête (ce sont eux que voit le client).
     * $lines : [['ht'=>float, 'ttc'=>float|null, 'rate'=>float|null], ...]
     * Retourne ['groups' => [clé => ['rate','ht','vat']] (centimes), 'warn' => string|null]
     */
    public static function splitVat(array $lines, $htC, $ttcC, $headerRate, array $known = [])
    {
        $vatC = $ttcC - $htC;
        $single = function ($warn) use ($htC, $vatC, $headerRate) {
            return ['groups' => [self::rk($headerRate) => ['rate' => (float) $headerRate, 'ht' => $htC, 'vat' => $vatC]], 'warn' => $warn];
        };
        if (!$lines) return $single(null);

        $known[] = (float) $headerRate;
        $groups = []; $sumHt = 0; $n = 0;
        foreach ($lines as $l) {
            $h = self::c($l['ht']);
            if ($h === 0) continue;
            $n++;
            if (isset($l['rate']) && $l['rate'] !== null && $l['rate'] !== '') $rate = (float) $l['rate'];
            elseif (isset($l['ttc']) && $l['ttc'] !== null) $rate = (self::c($l['ttc']) - $h) / abs($h) * 100;
            else $rate = (float) $headerRate;
            $rate = self::snapRate($rate, $known);
            $k = self::rk($rate);
            if (!isset($groups[$k])) $groups[$k] = ['rate' => $rate, 'ht' => 0, 'vat' => 0];
            $groups[$k]['ht'] += $h;
            $sumHt += $h;
        }
        if (!$groups) return $single(null);
        $tol = 5 + $n; // 5 centimes + 1 centime par ligne (arrondis)
        if (abs($sumHt - $htC) > $tol) return $single('Total des lignes différent du total HT de la pièce : TVA ventilée au taux de la pièce.');

        $sumVat = 0;
        foreach ($groups as $k => $g) {
            $groups[$k]['vat'] = (int) round($g['ht'] * $g['rate'] / 100);
            $sumVat += $groups[$k]['vat'];
        }
        if (abs($vatC - $sumVat) > $tol) return $single('TVA des lignes différente de la TVA de la pièce : TVA ventilée au taux de la pièce.');

        // les centimes d'écart d'arrondi vont sur le groupe le plus important
        $big = null; $bv = -1;
        foreach ($groups as $k => $g) { if (abs($g['ht']) > $bv) { $bv = abs($g['ht']); $big = $k; } }
        $groups[$big]['ht'] += $htC - $sumHt;
        $groups[$big]['vat'] += $vatC - $sumVat;
        ksort($groups);
        return ['groups' => $groups, 'warn' => null];
    }

    private static function lib($s)
    {
        $s = trim(preg_replace('/\s+/', ' ', (string) $s));
        return function_exists('mb_substr') ? mb_substr($s, 0, 100) : substr($s, 0, 100);
    }

    private static function push(array &$out, $journal, $date, $piece, $account, $aux, $label, $amountC, $ref)
    {
        if ($amountC === 0) return;
        $out[] = [
            'journal' => $journal, 'date' => $date, 'piece' => (string) $piece, 'account' => (string) $account, 'aux' => (string) $aux,
            'label' => self::lib($label), 'debit' => $amountC > 0 ? $amountC : 0, 'credit' => $amountC < 0 ? -$amountC : 0, 'ref' => $ref,
        ];
    }

    /**
     * Facture / avoir de vente ou d'achat.
     * $kind : sale_invoice | sale_note | purchase_invoice | purchase_note
     * $doc : id, numdoc, date (Y-m-d), tiers_code, tiers_name, ht, ttc, rate, lines[]
     */
    public static function document($kind, array $doc, array $cfg, array $known, array &$entries, array &$vat, array &$anomalies)
    {
        $isSale = strpos($kind, 'sale') === 0;
        $isNote = substr($kind, -4) === 'note';
        $label = ['sale_invoice' => 'Facture vente', 'sale_note' => 'Avoir vente', 'purchase_invoice' => 'Facture achat', 'purchase_note' => 'Avoir achat'][$kind];
        $ref = $kind . ':' . $doc['id'];
        $num = $doc['numdoc'] !== '' && $doc['numdoc'] !== null ? $doc['numdoc'] : ($kind . '-' . $doc['id']);

        $ht = (float) $doc['ht']; $ttc = (float) $doc['ttc'];
        $lines = isset($doc['lines']) ? $doc['lines'] : [];
        if ($isNote) { // les avoirs sont enregistrés en positif : on travaille sur les valeurs absolues puis on inverse le sens
            $ht = abs($ht); $ttc = abs($ttc);
            foreach ($lines as $i => $l) { $lines[$i]['ht'] = abs((float) $l['ht']); if (isset($l['ttc']) && $l['ttc'] !== null) $lines[$i]['ttc'] = abs((float) $l['ttc']); }
        }
        $htC = self::c($ht); $ttcC = self::c($ttc);
        if ($htC === 0 && $ttcC === 0) {
            $anomalies[] = ['level' => 'info', 'doc' => $num, 'msg' => $label . ' à 0 € : aucune écriture.'];
            return;
        }
        if (empty($doc['date'])) {
            $anomalies[] = ['level' => 'erreur', 'doc' => $num, 'msg' => $label . ' sans date : ignoré.'];
            return;
        }
        $rate = isset($doc['rate']) && $doc['rate'] !== null && $doc['rate'] !== '' ? (float) $doc['rate'] : 0.0;
        $sp = self::splitVat($lines, $htC, $ttcC, $rate, $known);
        if ($sp['warn']) $anomalies[] = ['level' => 'attention', 'doc' => $num, 'msg' => $label . ' : ' . $sp['warn']];

        // sens : vente → client au débit ; achat → fournisseur au crédit ; avoir → inverse
        $tiersSign = $isSale ? 1 : -1;
        if ($isNote) $tiersSign = -$tiersSign;
        $journal = $isSale ? $cfg['acc_j_sales'] : $cfg['acc_j_purchases'];
        $tiersAcc = $isSale ? $cfg['acc_customer_account'] : $cfg['acc_supplier_account'];
        $prodAcc = $isSale ? $cfg['acc_sales_account'] : $cfg['acc_purchase_account'];
        $vatDefault = $isSale ? $cfg['acc_sales_vat_account'] : $cfg['acc_purchase_vat_account'];
        $vatMap = self::parseVatMap($isSale ? $cfg['acc_vat_map_sales'] : $cfg['acc_vat_map_purchase']);
        $lab = $label . ' ' . $num . ' — ' . $doc['tiers_name'];
        $period = substr($doc['date'], 0, 7);

        $tmp = [];
        self::push($tmp, $journal, $doc['date'], $num, $tiersAcc, $doc['tiers_code'], $lab, $tiersSign * $ttcC, $ref);
        foreach ($sp['groups'] as $k => $g) {
            self::push($tmp, $journal, $doc['date'], $num, $prodAcc, '', $lab, -$tiersSign * $g['ht'], $ref);
            self::push($tmp, $journal, $doc['date'], $num, self::vatAccount($g['rate'], $vatMap, $vatDefault), '',
                $lab . ' (TVA ' . rtrim(rtrim(self::rk($g['rate']), '0'), '.') . ' %)', -$tiersSign * $g['vat'], $ref);
            $vat[] = [
                'period' => $period, 'side' => $isSale ? 'collectée' : 'déductible', 'rate' => $g['rate'],
                'base' => ($isNote ? -1 : 1) * $g['ht'], 'vat' => ($isNote ? -1 : 1) * $g['vat'],
                'doc' => $num, 'kind' => $label, 'tiers' => $doc['tiers_name'], 'date' => $doc['date'], 'split_warn' => $sp['warn'] ? 1 : 0,
            ];
        }
        foreach ($tmp as $e) $entries[] = $e;
    }

    /** Un règlement (ou une annulation de règlement). */
    public static function payment(array $p, array $modes, array $accounts, array $customers, array $suppliers, array $cfg, array &$entries, array &$anomalies)
    {
        $id = $p['id'];
        $piece = !empty($p['lettrage_code']) ? $p['lettrage_code'] : ('REG' . $id);
        $ref = 'payment:' . $id;
        $date = $p['date'];
        $amountC = abs(self::c($p['amount']));
        if ($amountC === 0) return;
        if (empty($date)) { $anomalies[] = ['level' => 'erreur', 'doc' => $piece, 'msg' => 'Règlement sans date : ignoré.']; return; }

        $modeName = (string) $p['mode'];
        $mode = isset($modes[$modeName]) ? $modes[$modeName] : null;
        $hasTiers = !empty($p['customer_id']) || !empty($p['supplier_id']);

        // tiers
        $tiersAcc = $cfg['acc_suspense_account']; $aux = ''; $tiersName = '';
        if (!empty($p['customer_id'])) {
            $tiersAcc = $cfg['acc_customer_account'];
            $cu = isset($customers[$p['customer_id']]) ? $customers[$p['customer_id']] : ['code' => '', 'name' => ''];
            $aux = $cu['code']; $tiersName = $cu['name'];
        } elseif (!empty($p['supplier_id'])) {
            $tiersAcc = $cfg['acc_supplier_account'];
            $su = isset($suppliers[$p['supplier_id']]) ? $suppliers[$p['supplier_id']] : ['code' => '', 'name' => ''];
            $aux = $su['code']; $tiersName = $su['name'];
        }

        // sens et compte de trésorerie
        $isIn = null; $bankId = !empty($p['account_id']) ? (int) $p['account_id'] : null;
        if ($mode) {
            $hasAcc = !empty($mode['debit_account_id']) || !empty($mode['credit_account_id']) || $bankId;
            if (!$hasAcc) {
                $anomalies[] = ['level' => 'info', 'doc' => $piece, 'msg' => 'Règlement « ' . $modeName . ' » sans compte de trésorerie (ex. règlement par avoir) : aucune écriture, normal.'];
                return;
            }
            $isIn = (strtolower(trim((string) $mode['type'])) === 'encaissement');
            if (!$bankId) $bankId = $isIn ? (int) $mode['debit_account_id'] : (int) $mode['credit_account_id'];
            if (!$bankId) $bankId = (int) ($isIn ? $mode['credit_account_id'] : $mode['debit_account_id']);
        } else {
            // dépôt / retrait direct (mode « Direct »), sans tiers
            if ($hasTiers || !$bankId) {
                $anomalies[] = ['level' => 'erreur', 'doc' => $piece, 'msg' => 'Mode de règlement « ' . $modeName . ' » inconnu : règlement non exporté (à saisir à la main).'];
                return;
            }
            $lc = (string) $p['lettrage_code'];
            if (strpos($lc, 'DEP-') === 0) $isIn = true;
            elseif (strpos($lc, 'WTH-') === 0) $isIn = false;
            else { $anomalies[] = ['level' => 'erreur', 'doc' => $piece, 'msg' => 'Mouvement de caisse/banque sans sens identifiable (ni DEP- ni WTH-) : non exporté.']; return; }
        }
        if (!$bankId || !isset($accounts[$bankId])) {
            $anomalies[] = ['level' => 'erreur', 'doc' => $piece, 'msg' => 'Règlement « ' . $modeName . ' » : compte de trésorerie introuvable : non exporté.'];
            return;
        }
        $bank = $accounts[$bankId];
        $journal = strpos((string) $bank['number'], '53') === 0 ? $cfg['acc_j_cash'] : $cfg['acc_j_bank'];
        if (!$hasTiers) $anomalies[] = ['level' => 'attention', 'doc' => $piece, 'msg' => 'Mouvement direct sans tiers : contrepartie sur le compte d\'attente ' . $cfg['acc_suspense_account'] . ' à reclasser par votre comptable.'];

        $lab = ($isIn ? 'Encaissement ' : 'Décaissement ') . $modeName . ($tiersName !== '' ? ' — ' . $tiersName : '') . (!empty($p['reference']) ? ' (' . $p['reference'] . ')' : '');
        $sign = $isIn ? 1 : -1; // trésorerie au débit si encaissement
        $tmp = [];
        self::push($tmp, $journal, $date, $piece, $bank['number'], '', $lab, $sign * $amountC, $ref);
        self::push($tmp, $journal, $date, $piece, $tiersAcc, $aux, $lab, -$sign * $amountC, $ref);
        foreach ($tmp as $e) $entries[] = $e;
    }

    /** Transfert entre deux comptes de trésorerie. */
    public static function transfer(array $t, array $accounts, array $cfg, array &$entries, array &$anomalies)
    {
        $a = abs(self::c($t['amount']));
        if ($a === 0) return;
        $piece = !empty($t['reference']) ? $t['reference'] : ('TRF' . $t['id']);
        if (empty($t['date']) || !isset($accounts[$t['from']]) || !isset($accounts[$t['to']])) {
            $anomalies[] = ['level' => 'erreur', 'doc' => $piece, 'msg' => 'Transfert avec date ou compte introuvable : non exporté.'];
            return;
        }
        $lab = 'Virement interne ' . $accounts[$t['from']]['number'] . ' → ' . $accounts[$t['to']]['number'];
        $tmp = [];
        self::push($tmp, $cfg['acc_j_misc'], $t['date'], $piece, $accounts[$t['to']]['number'], '', $lab, $a, 'transfer:' . $t['id']);
        self::push($tmp, $cfg['acc_j_misc'], $t['date'], $piece, $accounts[$t['from']]['number'], '', $lab, -$a, 'transfer:' . $t['id']);
        foreach ($tmp as $e) $entries[] = $e;
    }

    /** Contrôle : chaque pièce doit être équilibrée (débit = crédit). Retourne les anomalies. */
    public static function balanceCheck(array $entries)
    {
        $sum = [];
        foreach ($entries as $e) {
            $k = $e['ref'];
            if (!isset($sum[$k])) $sum[$k] = [0, $e['piece']];
            $sum[$k][0] += $e['debit'] - $e['credit'];
        }
        $bad = [];
        foreach ($sum as $k => $v) if ($v[0] !== 0) $bad[] = ['level' => 'erreur', 'doc' => $v[1], 'msg' => 'Écriture déséquilibrée de ' . number_format($v[0] / 100, 2, ',', ' ') . ' € (' . $k . ').'];
        return $bad;
    }

    /**
     * Point d'entrée.
     * $in : sale_invoice[], sale_note[], purchase_invoice[], purchase_note[] (voir document()), payments[], transfers[],
     *       modes{nom=>[type,debit_account_id,credit_account_id]}, accounts{id=>[number,name]}, customers{id=>[code,name]}, suppliers{id=>...},
     *       known_rates[], include (liste de blocs à exporter)
     */
    public static function generate(array $in, array $cfg)
    {
        $entries = []; $vat = []; $anomalies = [];
        $known = isset($in['known_rates']) ? $in['known_rates'] : [];
        $inc = isset($in['include']) ? $in['include'] : ['sales', 'purchases', 'payments', 'transfers'];

        foreach (['sale_invoice' => 'sales', 'sale_note' => 'sales', 'purchase_invoice' => 'purchases', 'purchase_note' => 'purchases'] as $kind => $block) {
            if (!in_array($block, $inc, true) || empty($in[$kind])) continue;
            foreach ($in[$kind] as $doc) self::document($kind, $doc, $cfg, $known, $entries, $vat, $anomalies);
        }
        if (in_array('payments', $inc, true) && !empty($in['payments'])) {
            foreach ($in['payments'] as $p) self::payment($p, $in['modes'], $in['accounts'], $in['customers'], $in['suppliers'], $cfg, $entries, $anomalies);
        }
        if (in_array('transfers', $inc, true) && !empty($in['transfers'])) {
            foreach ($in['transfers'] as $t) self::transfer($t, $in['accounts'], $cfg, $entries, $anomalies);
        }
        foreach (self::balanceCheck($entries) as $a) $anomalies[] = $a;

        usort($entries, function ($a, $b) {
            if ($a['date'] !== $b['date']) return strcmp($a['date'], $b['date']);
            if ($a['journal'] !== $b['journal']) return strcmp($a['journal'], $b['journal']);
            return strcmp($a['piece'], $b['piece']);
        });
        return ['entries' => $entries, 'vat' => $vat, 'anomalies' => $anomalies];
    }

    /** Totaux par journal (centimes). */
    public static function journalTotals(array $entries)
    {
        $t = [];
        foreach ($entries as $e) {
            $j = $e['journal'];
            if (!isset($t[$j])) $t[$j] = ['debit' => 0, 'credit' => 0, 'lines' => 0, 'pieces' => []];
            $t[$j]['debit'] += $e['debit']; $t[$j]['credit'] += $e['credit']; $t[$j]['lines']++;
            $t[$j]['pieces'][$e['ref']] = 1;
        }
        foreach ($t as $j => $v) { $t[$j]['pieces'] = count($v['pieces']); }
        ksort($t);
        return $t;
    }

    /** TVA par période / sens / taux (centimes). */
    public static function vatSummary(array $vat)
    {
        $o = [];
        foreach ($vat as $v) {
            $k = $v['period'] . '|' . $v['side'] . '|' . self::rk($v['rate']);
            if (!isset($o[$k])) $o[$k] = ['period' => $v['period'], 'side' => $v['side'], 'rate' => $v['rate'], 'base' => 0, 'vat' => 0];
            $o[$k]['base'] += $v['base']; $o[$k]['vat'] += $v['vat'];
        }
        ksort($o);
        return array_values($o);
    }

    private static function fecText($s)
    {
        return str_replace(["\t", "\r", "\n"], ' ', (string) $s);
    }

    /** Fichier FEC (18 colonnes, séparateur tabulation, dates AAAAMMJJ, décimales à virgule). */
    public static function fec(array $entries, array $journalNames, array $accountNames)
    {
        $head = ['JournalCode', 'JournalLib', 'EcritureNum', 'EcritureDate', 'CompteNum', 'CompteLib', 'CompAuxNum', 'CompAuxLib', 'PieceRef', 'PieceDate', 'EcritureLib', 'Debit', 'Credit', 'EcritureLet', 'DateLet', 'ValidDate', 'Montantdevise', 'Idevise'];
        $lines = [implode("\t", $head)];
        $num = []; $n = 0;
        foreach ($entries as $e) {
            $k = $e['ref'];
            if (!isset($num[$k])) $num[$k] = ++$n; // un numéro par pièce comptable, séquentiel et sans trou
            $d = str_replace('-', '', $e['date']);
            $lines[] = implode("\t", [
                self::fecText($e['journal']), self::fecText(isset($journalNames[$e['journal']]) ? $journalNames[$e['journal']] : $e['journal']),
                $num[$k], $d, self::fecText($e['account']), self::fecText(isset($accountNames[$e['account']]) ? $accountNames[$e['account']] : $e['account']),
                self::fecText($e['aux']), self::fecText($e['aux']), self::fecText($e['piece']), $d, self::fecText($e['label']),
                number_format($e['debit'] / 100, 2, ',', ''), number_format($e['credit'] / 100, 2, ',', ''), '', '', '', '', '',
            ]);
        }
        return implode("\r\n", $lines) . "\r\n";
    }
}
