<?php

namespace App\Http\Controllers;

use App\Services\PaymentEffects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Contrôle des soldes (clients, fournisseurs, comptes) après le correctif des règlements.
 * Accès : autorisation « accounting_check » (cochée par défaut). Rien n'est modifié sans clic explicite, ligne par ligne, et tout est journalisé.
 */
class AccountingCheckController extends Controller
{
    private function guard()
    {
        $u = auth()->user();
        if (!$u || !method_exists($u, 'hasPermission') || !$u->hasPermission('accounting_check')) {
            abort(403, 'Vous n\'avez pas l\'autorisation « Contrôle des soldes ».');
        }
    }

    public function index()
    {
        $this->guard();
        if (!PaymentEffects::ready()) return view('accounting.check', ['ready' => false]);

        $pending = PaymentEffects::pendingCorrections();
        $names = ['customer' => [], 'supplier' => [], 'account' => []];
        if ($pending['customer']) foreach (DB::table('customers')->whereIn('id', array_keys($pending['customer']))->get(['id', 'code', 'name', 'solde']) as $r) $names['customer'][$r->id] = ['label' => trim($r->code . ' ' . $r->name), 'current' => (float) $r->solde];
        if ($pending['supplier']) foreach (DB::table('suppliers')->whereIn('id', array_keys($pending['supplier']))->get(['id', 'name', 'solde']) as $r) $names['supplier'][$r->id] = ['label' => $r->name, 'current' => (float) $r->solde];
        $accounts = DB::table('general_accounts')->orderBy('account_number')->get(['id', 'account_number', 'name', 'balance']);
        foreach ($accounts as $a) $names['account'][$a->id] = ['label' => trim($a->account_number . ' ' . $a->name), 'current' => (float) $a->balance];

        // Soldes de comptes reconstitués d'après les mouvements (information)
        $payments = [];
        foreach (DB::table('payments')->select('id', 'payable_id', 'account_id', 'amount', 'payment_mode', 'lettrage_code', 'customer_id', 'supplier_id')->cursor() as $p) $payments[] = (array) $p;
        $transfers = DB::table('account_transfers')->get(['from_account_id', 'to_account_id', 'amount'])->map(function ($t) { return (array) $t; })->all();
        $modes = PaymentEffects::modes();
        $expected = PaymentEffects::expectedAccountBalances($payments, $modes, $transfers);

        $direct = isset($modes['Direct']) && (!empty($modes['Direct']['debit_account_id']) || !empty($modes['Direct']['credit_account_id']));

        $history = DB::table('balance_fix_log as l')->leftJoin('users as u', 'u.id', '=', 'l.applied_by')
            ->select('l.entity_type', 'l.entity_id', DB::raw('SUM(l.delta) as delta'), DB::raw('MAX(l.applied_at) as at'), DB::raw('MAX(u.name) as who'), DB::raw('COUNT(*) as n'))
            ->groupBy('l.entity_type', 'l.entity_id')->orderByDesc('at')->limit(100)->get();

        return view('accounting.check', [
            'ready' => true, 'pending' => $pending, 'names' => $names, 'accounts' => $accounts, 'expected' => $expected, 'direct' => $direct,
            'history' => $history, 'since' => DB::table('payment_extra_effects')->min('created_at'), 'flagged' => DB::table('payment_extra_effects')->count(),
        ]);
    }

    public function apply(Request $request)
    {
        $this->guard();
        $v = validator($request->all(), ['type' => 'required|in:customer,supplier,account', 'id' => 'required|integer|min:1', 'expected' => 'required|numeric']);
        if ($v->fails()) return redirect()->route('acccheck.index')->with('error', 'Demande invalide.');
        $type = $request->input('type'); $id = (int) $request->input('id'); $expected = round((float) $request->input('expected'), 2);
        list($table, $col) = PaymentEffects::table($type);

        try {
            $done = DB::transaction(function () use ($type, $id, $expected, $table, $col) {
                $row = DB::table($table)->where('id', $id)->lockForUpdate()->first();
                if (!$row) throw new \RuntimeException('Fiche introuvable.');
                $pending = PaymentEffects::pendingCorrections();
                if (!isset($pending[$type][$id])) throw new \RuntimeException('Rien à corriger pour cette ligne (déjà traitée ?).');
                $entry = $pending[$type][$id];
                if (abs($entry['fix'] - $expected) > 0.005) throw new \RuntimeException('Les chiffres ont changé depuis l\'affichage : rechargez la page.');
                if (abs($entry['fix']) < 0.01) throw new \RuntimeException('Correction nulle : rien à appliquer.');
                $now = now();
                foreach ($entry['items'] as $it) {
                    DB::table('balance_fix_log')->insert(['entity_type' => $type, 'entity_id' => $id, 'payment_id' => $it['payment_id'], 'delta' => $it['delta'],
                        'applied_by' => auth()->id(), 'applied_at' => $now]);
                }
                $num = sprintf('%.2F', $entry['fix']);
                DB::table($table)->where('id', $id)->update([$col => DB::raw('ROUND(COALESCE(' . $col . ', 0) + (' . $num . '), 2)')]);
                \Log::info('Balance correction applied', ['type' => $type, 'id' => $id, 'delta' => $entry['fix'], 'by' => auth()->id(), 'before' => $row->{$col}]);
                return $entry['fix'];
            });
        } catch (\Throwable $e) {
            return redirect()->route('acccheck.index')->with('error', $e instanceof \RuntimeException ? $e->getMessage() : 'Correction impossible (déjà appliquée ?) : ' . $e->getMessage());
        }
        return redirect()->route('acccheck.index')->with('success', 'Correction appliquée : ' . number_format($done, 2, ',', ' ') . '.');
    }
}
