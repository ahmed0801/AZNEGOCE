<?php

namespace App\Services;

use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Situation financière d'un client pour le portail : factures à régler (reste à payer réel, règlements partiels déduits),
 * échéancier par ancienneté, plafond d'encours et mouvements d'une période. Toujours limité au client donné.
 */
class PortalAccountStatement
{
    /** Règlements déjà reçus par facture : table « payments » polymorphe (payable_type = Invoice, payable_id = id facture). */
    public static function paidMap(array $ids)
    {
        if (!$ids) return [];
        try {
            if (!Schema::hasTable('payments') || !Schema::hasColumn('payments', 'payable_id')) return [];
            return DB::table('payments')->where('payable_type', Invoice::class)->whereIn('payable_id', $ids)
                ->select('payable_id', DB::raw('SUM(amount) as s'))->groupBy('payable_id')->pluck('s', 'payable_id')->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function rest($inv, array $paid)
    {
        if ($inv->paid) return 0.0;
        return max(0.0, round((float) $inv->total_ttc - (float) ($paid[$inv->id] ?? 0), 2));
    }

    /** Factures validées non soldées du client, avec ->rest et ->days_late (négatif = pas encore échue). */
    public static function openInvoices($customer)
    {
        $q = PortalDashboardService::scope(Invoice::query(), $customer)->where('status', 'validée')
            ->where(function ($w) { $w->whereNull('paid')->orWhere('paid', false); })
            ->orderBy('due_date')->orderBy('id');
        $rows = $q->get();
        $paid = self::paidMap($rows->pluck('id')->all());
        $today = Carbon::today();
        $out = [];
        foreach ($rows as $i) {
            $rest = self::rest($i, $paid);
            if ($rest < 0.01) continue;
            $i->rest = $rest;
            $i->days_late = $i->due_date ? $today->diffInDays(Carbon::parse($i->due_date)->startOfDay(), false) * -1 : null;   // > 0 : en retard de N jours
            $out[] = $i;
        }
        return $out;
    }

    /** Échéancier : montant et nombre de factures par tranche. */
    public static function aging(array $open)
    {
        $b = [
            'late90' => ['label' => 'Plus de 90 jours de retard', 'tone' => 'bad', 'n' => 0, 'sum' => 0.0],
            'late60' => ['label' => '61 à 90 jours de retard', 'tone' => 'bad', 'n' => 0, 'sum' => 0.0],
            'late30' => ['label' => '31 à 60 jours de retard', 'tone' => 'bad', 'n' => 0, 'sum' => 0.0],
            'late1'  => ['label' => '1 à 30 jours de retard', 'tone' => 'warn', 'n' => 0, 'sum' => 0.0],
            'due7'   => ['label' => 'À régler sous 7 jours', 'tone' => 'warn', 'n' => 0, 'sum' => 0.0],
            'due30'  => ['label' => 'À régler sous 8 à 30 jours', 'tone' => 'ok', 'n' => 0, 'sum' => 0.0],
            'later'  => ['label' => 'À régler plus tard', 'tone' => 'ok', 'n' => 0, 'sum' => 0.0],
        ];
        foreach ($open as $i) {
            $d = $i->days_late;
            if ($d === null) $k = 'later';
            elseif ($d > 90) $k = 'late90';
            elseif ($d > 60) $k = 'late60';
            elseif ($d > 30) $k = 'late30';
            elseif ($d > 0) $k = 'late1';
            elseif ($d >= -7) $k = 'due7';
            elseif ($d >= -30) $k = 'due30';
            else $k = 'later';
            $b[$k]['n']++; $b[$k]['sum'] = round($b[$k]['sum'] + $i->rest, 2);
        }
        return $b;
    }

    /** Plafond d'encours : niveau ok | warn | over | none. */
    public static function credit($customer)
    {
        $solde = (float) ($customer->solde ?? 0);
        $plafond = (float) ($customer->plafond ?? 0);
        $alert = max(1, min(100, (int) config('portalpay.alert_percent', 80)));
        if ($plafond <= 0) return ['level' => 'none', 'solde' => $solde, 'plafond' => 0.0, 'pct' => 0, 'available' => null, 'alert' => $alert];
        $pct = (int) round($solde / $plafond * 100);
        $level = $solde > $plafond ? 'over' : ($pct >= $alert ? 'warn' : 'ok');
        return ['level' => $level, 'solde' => $solde, 'plafond' => $plafond, 'pct' => max(0, $pct), 'available' => round($plafond - $solde, 2), 'alert' => $alert];
    }

    /** Mouvements entre deux dates : factures (débit), règlements (crédit), avoirs (crédit), du plus récent au plus ancien. */
    public static function ledger($customer, Carbon $from, Carbon $to)
    {
        $rows = [];
        $to = $to->copy()->endOfDay();
        try {
            $invs = PortalDashboardService::scope(Invoice::query(), $customer)->where('status', 'validée')
                ->whereBetween('invoice_date', [$from->copy()->startOfDay(), $to])->get(['id', 'numdoc', 'invoice_date', 'total_ttc']);
            foreach ($invs as $i) $rows[] = ['date' => Carbon::parse($i->invoice_date), 'type' => 'Facture', 'ref' => $i->numdoc, 'label' => '', 'debit' => (float) $i->total_ttc, 'credit' => 0.0];
        } catch (\Throwable $e) { }
        try {
            if (Schema::hasTable('payments') && Schema::hasColumn('payments', 'customer_id')) {
                $pays = DB::table('payments')->where('customer_id', $customer->id)->whereBetween('payment_date', [$from->copy()->startOfDay(), $to])
                    ->get(['id', 'payable_id', 'payable_type', 'amount', 'payment_date', 'payment_mode', 'reference']);
                $nums = DB::table('invoices')->whereIn('id', $pays->where('payable_type', Invoice::class)->pluck('payable_id')->unique()->all())->pluck('numdoc', 'id')->all();
                foreach ($pays as $p) {
                    $a = (float) $p->amount;
                    $inv = $p->payable_type === Invoice::class && isset($nums[$p->payable_id]) ? 'Facture ' . $nums[$p->payable_id] : '';
                    $rows[] = ['date' => Carbon::parse($p->payment_date), 'type' => $a >= 0 ? 'Règlement' : 'Remboursement', 'ref' => $p->reference ?: ('RG-' . $p->id),
                        'label' => trim($p->payment_mode . ($inv !== '' ? ' · ' . $inv : '')), 'debit' => $a < 0 ? abs($a) : 0.0, 'credit' => $a >= 0 ? $a : 0.0];
                }
            }
        } catch (\Throwable $e) { }
        try {
            if (Schema::hasTable('sales_notes')) {
                $notes = DB::table('sales_notes')->where('customer_id', $customer->id)->whereBetween('note_date', [$from->toDateString(), $to->toDateString()])
                    ->where(function ($w) { $w->whereNull('status')->orWhereNotIn('status', ['brouillon', 'annulée', 'annulé', 'annulee']); })
                    ->get(['id', 'numdoc', 'note_date', 'total_ttc']);
                foreach ($notes as $n) $rows[] = ['date' => Carbon::parse($n->note_date), 'type' => 'Avoir', 'ref' => $n->numdoc, 'label' => '', 'debit' => 0.0, 'credit' => (float) $n->total_ttc];
            }
        } catch (\Throwable $e) { }
        usort($rows, function ($a, $b) { return $b['date']->getTimestamp() <=> $a['date']->getTimestamp(); });
        return $rows;
    }

    public static function period($key)
    {
        $to = Carbon::today();
        switch ($key) {
            case '12m': return ['12m', $to->copy()->subYear()->addDay(), $to, '12 derniers mois'];
            case 'year': return ['year', $to->copy()->startOfYear(), $to, 'Année ' . $to->year];
            case '3m': default: return ['3m', $to->copy()->subMonths(3)->addDay(), $to, '3 derniers mois'];
        }
    }
}
