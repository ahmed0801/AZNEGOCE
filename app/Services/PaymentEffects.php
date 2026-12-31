<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Contrôle des soldes après le correctif « un règlement n'agit sur les soldes qu'à sa création ».
 *
 * Avant le correctif, l'effet d'un règlement sur le solde du client / fournisseur et sur les comptes (banque, caisse…)
 * était rejoué à CHAQUE nouvel enregistrement du même règlement. Cas connus (lus dans le code) :
 *  - annulation d'un règlement : le règlement d'annulation est enregistré 2 fois (+1 en trop) et le règlement d'origine
 *    est ré-enregistré (+1 en trop) ;
 *  - dépôt / retrait de caisse (mode « Direct ») : enregistré 2 fois (+1 en trop) ;
 *  - bouton « Valider » (validation comptable) : une mise à jour = +1 en trop.
 * La migration prend une PHOTO de ces règlements au moment de l'installation (table payment_extra_effects).
 * Les fonctions « pures » (sans base de données) sont testables seules.
 */
class PaymentEffects
{
    // ───────────── Fonctions pures ─────────────

    /** Combien de fois l'effet de ce règlement a été compté EN TROP : ['extra' => certain, 'maybe' => possible, 'kind' => libellé]. */
    public static function classify(array $p, $isParent)
    {
        $extra = 0; $maybe = 0; $kinds = [];
        $isCancel = !empty($p['parent_payment_id']);
        if ($isCancel) { $extra++; $kinds[] = 'annulation'; }
        if ($isParent) { $extra++; $maybe++; $kinds[] = 'règlement annulé'; }
        $lc = isset($p['lettrage_code']) ? (string) $p['lettrage_code'] : '';
        $isCash = isset($p['payment_mode']) && $p['payment_mode'] === 'Direct' && empty($p['payable_id']) && !empty($p['account_id']) && preg_match('/^(DEP|WTH)-/', $lc);
        if ($isCash) { $extra++; $kinds[] = 'dépôt/retrait'; }
        $validated = isset($p['validation_comptable']) && mb_strtolower((string) $p['validation_comptable']) === 'validé';
        if ($validated && !$isCancel && !$isParent) { $extra++; $kinds[] = 'validation manuelle'; }
        return ['extra' => $extra, 'maybe' => $maybe, 'kind' => implode(' + ', $kinds)];
    }

    /** Effet d'UNE application du règlement : ['customer' => ±, 'supplier' => ±, 'accounts' => [id => ±]] (comme Payment::created). */
    public static function effect(array $p, $mode)
    {
        $out = ['customer' => 0.0, 'supplier' => 0.0, 'accounts' => []];
        if (!$mode) return $out;
        $a = abs((float) $p['amount']);
        if (!empty($p['customer_id']) && !empty($mode['customer_balance_action'])) {
            $out['customer'] = $mode['customer_balance_action'] === '+' ? $a : -$a;
        }
        if (!empty($p['supplier_id']) && !empty($mode['supplier_balance_action'])) {
            $out['supplier'] = $mode['supplier_balance_action'] === '+' ? $a : -$a;
        }
        if (!empty($mode['debit_account_id'])) { $k = (int) $mode['debit_account_id']; $out['accounts'][$k] = (isset($out['accounts'][$k]) ? $out['accounts'][$k] : 0) + $a; }
        if (!empty($mode['credit_account_id'])) { $k = (int) $mode['credit_account_id']; $out['accounts'][$k] = (isset($out['accounts'][$k]) ? $out['accounts'][$k] : 0) - $a; }
        return $out;
    }

    /**
     * Correction proposée par entité = − Σ (nombre de fois en trop × effet).
     * $rows : [['payment' => [...], 'extra' => n, 'maybe' => n, 'kind' => '…'], …] ; $modes : name => mode.
     * Retourne ['customer' => [id => ['fix' => x, 'maybe' => y, 'items' => [...]]], 'supplier' => …, 'account' => …].
     */
    public static function corrections(array $rows, array $modes)
    {
        $res = ['customer' => [], 'supplier' => [], 'account' => []];
        foreach ($rows as $r) {
            $p = $r['payment'];
            $mode = isset($modes[$p['payment_mode']]) ? $modes[$p['payment_mode']] : null;
            $e = self::effect($p, $mode);
            $targets = [];
            if ($e['customer'] != 0) $targets[] = ['customer', (int) $p['customer_id'], $e['customer']];
            if ($e['supplier'] != 0) $targets[] = ['supplier', (int) $p['supplier_id'], $e['supplier']];
            foreach ($e['accounts'] as $aid => $v) if ($v != 0) $targets[] = ['account', (int) $aid, $v];
            foreach ($targets as $t) {
                list($type, $id, $v) = $t;
                if (!isset($res[$type][$id])) $res[$type][$id] = ['fix' => 0.0, 'maybe' => 0.0, 'items' => []];
                $fix = -$r['extra'] * $v;
                $res[$type][$id]['fix'] += $fix;
                $res[$type][$id]['maybe'] += -$r['maybe'] * $v;
                $res[$type][$id]['items'][] = ['payment_id' => (int) $p['id'], 'kind' => $r['kind'], 'delta' => round($fix, 2), 'maybe' => round(-$r['maybe'] * $v, 2)];
            }
        }
        foreach ($res as $type => $list) foreach ($list as $id => $x) {
            $res[$type][$id]['fix'] = round($x['fix'], 2);
            $res[$type][$id]['maybe'] = round($x['maybe'], 2);
        }
        return $res;
    }

    /**
     * Solde d'un compte reconstitué d'après les mouvements (INFORMATIF : un solde saisi à la main lors d'un pointage,
     * ou un mode de paiement dont les comptes ont changé depuis, créent un écart légitime).
     * Règles du code corrigé : effet du mode une fois par règlement + dépôt (+) / retrait (−) manuels + transferts.
     */
    public static function expectedAccountBalances(array $payments, array $modes, array $transfers)
    {
        $bal = [];
        $add = function ($id, $v) use (&$bal) { $id = (int) $id; $bal[$id] = (isset($bal[$id]) ? $bal[$id] : 0) + $v; };
        foreach ($payments as $p) {
            $mode = isset($modes[$p['payment_mode']]) ? $modes[$p['payment_mode']] : null;
            $e = self::effect($p, $mode);
            foreach ($e['accounts'] as $aid => $v) $add($aid, $v);
            $lc = isset($p['lettrage_code']) ? (string) $p['lettrage_code'] : '';
            if ($p['payment_mode'] === 'Direct' && empty($p['payable_id']) && !empty($p['account_id'])) {
                if (strpos($lc, 'DEP-') === 0) $add($p['account_id'], abs((float) $p['amount']));
                elseif (strpos($lc, 'WTH-') === 0) $add($p['account_id'], -abs((float) $p['amount']));
            }
        }
        foreach ($transfers as $t) {
            if (!empty($t['from_account_id'])) $add($t['from_account_id'], -abs((float) $t['amount']));
            if (!empty($t['to_account_id'])) $add($t['to_account_id'], abs((float) $t['amount']));
        }
        foreach ($bal as $k => $v) $bal[$k] = round($v, 2);
        return $bal;
    }

    // ───────────── Accès base de données ─────────────

    public static function ready()
    {
        try { return Schema::hasTable('payment_extra_effects') && Schema::hasTable('balance_fix_log'); } catch (\Throwable $e) { return false; }
    }

    /** Photo prise à l'installation : tous les règlements comptés en trop (écrit une seule fois). */
    public static function snapshot()
    {
        if (DB::table('payment_extra_effects')->exists()) return 0;
        $parents = array_flip(DB::table('payments')->whereNotNull('parent_payment_id')->pluck('parent_payment_id')->all());
        $n = 0;
        DB::table('payments')->select('id', 'payable_id', 'account_id', 'payment_mode', 'parent_payment_id', 'validation_comptable', 'lettrage_code')
            ->orderBy('id')->chunk(500, function ($rows) use ($parents, &$n) {
                $ins = [];
                foreach ($rows as $r) {
                    $c = self::classify((array) $r, isset($parents[$r->id]));
                    if ($c['extra'] > 0) {
                        $ins[] = ['payment_id' => $r->id, 'kind' => mb_substr($c['kind'], 0, 80), 'extra' => $c['extra'], 'maybe_extra' => $c['maybe'], 'created_at' => now()];
                    }
                }
                if ($ins) { DB::table('payment_extra_effects')->insert($ins); $n += count($ins); }
            });
        return $n;
    }

    /** Lignes de la photo pas encore corrigées, avec le règlement complet. */
    public static function pendingRows()
    {
        $q = DB::table('payment_extra_effects as x')->join('payments as p', 'p.id', '=', 'x.payment_id')
            ->select('x.extra', 'x.maybe_extra', 'x.kind', 'p.id', 'p.customer_id', 'p.supplier_id', 'p.account_id', 'p.amount', 'p.payment_mode', 'p.payment_date', 'p.lettrage_code');
        $rows = [];
        foreach ($q->orderBy('p.id')->get() as $r) {
            $rows[] = ['payment' => ['id' => $r->id, 'customer_id' => $r->customer_id, 'supplier_id' => $r->supplier_id, 'account_id' => $r->account_id,
                'amount' => $r->amount, 'payment_mode' => $r->payment_mode, 'payment_date' => $r->payment_date, 'lettrage_code' => $r->lettrage_code],
                'extra' => (int) $r->extra, 'maybe' => (int) $r->maybe_extra, 'kind' => $r->kind];
        }
        return $rows;
    }

    public static function modes()
    {
        $m = [];
        foreach (DB::table('payment_modes')->get() as $r) $m[$r->name] = (array) $r;
        return $m;
    }

    /** Corrections proposées, hors celles déjà appliquées (journal). */
    public static function pendingCorrections()
    {
        $done = [];
        foreach (DB::table('balance_fix_log')->get(['entity_type', 'entity_id', 'payment_id']) as $l) $done[$l->entity_type . ':' . $l->entity_id . ':' . $l->payment_id] = true;
        $res = self::corrections(self::pendingRows(), self::modes());
        foreach ($res as $type => $list) foreach ($list as $id => $x) {
            $items = []; $fix = 0.0; $maybe = 0.0;
            foreach ($x['items'] as $it) {
                if (isset($done[$type . ':' . $id . ':' . $it['payment_id']])) continue;
                $items[] = $it; $fix += $it['delta']; $maybe += $it['maybe'];
            }
            if (!$items) { unset($res[$type][$id]); continue; }
            $res[$type][$id] = ['fix' => round($fix, 2), 'maybe' => round($maybe, 2), 'items' => $items];
        }
        return $res;
    }

    public static function table($type)
    {
        return ['customer' => ['customers', 'solde'], 'supplier' => ['suppliers', 'solde'], 'account' => ['general_accounts', 'balance']][$type];
    }
}
