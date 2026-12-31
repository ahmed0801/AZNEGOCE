<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

/**
 * Mode de paiement « inverse » à utiliser pour annuler un règlement : celui qui remet exactement les soldes (client / fournisseur)
 * et les comptes (banque, caisse) dans l'état d'avant. Il ne bloque jamais : l'utilisateur peut choisir un autre mode (sous sa responsabilité).
 */
class PaymentCancelAdvisor
{
    private static $modesCache = null;

    // ───────── Fonctions pures (testables sans base) ─────────

    private static function opposite($a)
    {
        return $a === '+' ? '-' : ($a === '-' ? '+' : null);
    }

    private static function sameAction($originalAction, $candidateAction)
    {
        $opp = self::opposite($originalAction);
        if ($opp === null) {                       // pas d'action côté original : le candidat ne doit pas en avoir non plus
            return !in_array($candidateAction, ['+', '-'], true);
        }
        return $candidateAction === $opp;          // sinon : action opposée
    }

    private static function acc($v)
    {
        return $v ? (int) $v : null;
    }

    /** Ce mode (M) annule-t-il exactement l'effet du mode d'origine (O) ? On ne compare que les côtés concernés par le règlement. */
    public static function isInverse(array $o, array $m, $hasCustomer, $hasSupplier)
    {
        if ($o['name'] === $m['name']) return false;
        if ($hasCustomer && !self::sameAction(isset($o['customer_balance_action']) ? $o['customer_balance_action'] : null, isset($m['customer_balance_action']) ? $m['customer_balance_action'] : null)) return false;
        if ($hasSupplier && !self::sameAction(isset($o['supplier_balance_action']) ? $o['supplier_balance_action'] : null, isset($m['supplier_balance_action']) ? $m['supplier_balance_action'] : null)) return false;
        if (self::acc($o['debit_account_id']) !== self::acc($m['credit_account_id'])) return false;
        if (self::acc($o['credit_account_id']) !== self::acc($m['debit_account_id'])) return false;
        return true;
    }

    /** Noms des modes inverses, du plus recommandé au moins recommandé. */
    public static function candidates(array $original, array $modes, $hasCustomer, $hasSupplier)
    {
        $found = [];
        foreach ($modes as $m) {
            if (self::isInverse($original, $m, $hasCustomer, $hasSupplier)) $found[] = $m;
        }
        // indice par le nom : « ESPECES » ↔ « DEC ESPECES », « DEC CHEQUE » ↔ « CHEQUE »
        $wants = [mb_strtolower('DEC ' . $original['name']), mb_strtolower(trim(preg_replace('/^dec\s+/iu', '', $original['name'])))];
        usort($found, function ($a, $b) use ($original, $wants) {
            $sa = (in_array(mb_strtolower($a['name']), $wants, true) ? 0 : 2) + (isset($a['type']) && $a['type'] !== $original['type'] ? 0 : 1);
            $sb = (in_array(mb_strtolower($b['name']), $wants, true) ? 0 : 2) + (isset($b['type']) && $b['type'] !== $original['type'] ? 0 : 1);
            return $sa === $sb ? strcmp($a['name'], $b['name']) : $sa - $sb;
        });
        $names = [];
        foreach ($found as $m) $names[] = $m['name'];
        return $names;
    }

    // ───────── Accès base de données ─────────

    private static function modes()
    {
        if (self::$modesCache === null) {
            self::$modesCache = [];
            foreach (DB::table('payment_modes')->get() as $r) self::$modesCache[$r->name] = (array) $r;
        }
        return self::$modesCache;
    }

    /** Modes inverses pour ce règlement (liste vide si le mode d'origine est introuvable ou sans inverse). */
    public static function forPayment($payment)
    {
        $modes = self::modes();
        if (!isset($modes[$payment->payment_mode])) return [];
        return self::candidates($modes[$payment->payment_mode], array_values($modes), !empty($payment->customer_id), !empty($payment->supplier_id));
    }

    /** Tous les modes (nom => type), pour la liste « autres modes ». */
    public static function allModes()
    {
        $out = [];
        foreach (self::modes() as $n => $m) $out[$n] = isset($m['type']) ? $m['type'] : '';
        ksort($out);
        return $out;
    }
}
