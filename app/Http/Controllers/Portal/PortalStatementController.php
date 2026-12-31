<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PortalPayment;
use App\Services\PortalAccountStatement;
use App\Services\PortalPaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;

/** Relevé de compte du portail (échéancier, plafond, mouvements, PDF) et paiement en ligne des factures. Toujours limité au client connecté. */
class PortalStatementController extends Controller
{
    private function ctx(Request $r)
    {
        $u = $r->attributes->get('portal_user');
        $cs = $r->attributes->get('portal_customer_settings');
        if (!$cs->show_finance) abort(404);
        return [$r->attributes->get('portal_settings'), $u, $u->customer, $cs];
    }

    private function data(Request $r, $c)
    {
        list($pk, $from, $to, $plabel) = PortalAccountStatement::period($r->query('p', '3m'));
        $open = PortalAccountStatement::openInvoices($c);
        $ledger = PortalAccountStatement::ledger($c, $from, $to);
        $debit = 0.0; $credit = 0.0;
        foreach ($ledger as $row) { $debit += $row['debit']; $credit += $row['credit']; }
        return [
            'period' => $pk, 'plabel' => $plabel, 'from' => $from, 'to' => $to,
            'open' => $open, 'openTotal' => round(array_sum(array_map(function ($i) { return $i->rest; }, $open)), 2),
            'aging' => PortalAccountStatement::aging($open), 'credit' => PortalAccountStatement::credit($c),
            'ledger' => $ledger, 'debit' => round($debit, 2), 'creditSum' => round($credit, 2),
        ];
    }

    public function statement(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        return view('portal.statement', ['s' => $s, 'pUser' => $u, 'customer' => $c, 'cs' => $cs, 'payEnabled' => PortalPaymentService::enabled($c->id)] + $this->data($r, $c));
    }

    public function pdf(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $company = \App\Models\CompanyInformation::first() ?? new \App\Models\CompanyInformation(['name' => (string) ($s->company_name ?: 'Société')]);
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('portal.statement_pdf', ['company' => $company, 'customer' => $c, 'now' => Carbon::now()] + $this->data($r, $c));
        $name = 'releve_compte_' . preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $c->code) . '_' . date('Ymd') . '.pdf';
        return $r->boolean('inline') ? $pdf->stream($name) : $pdf->download($name);
    }

    /** Démarre un paiement par carte pour les factures cochées (appel en arrière-plan : renvoie l'adresse Stripe). */
    public function payStart(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $ids = $r->input('invoice_ids');
        $res = PortalPaymentService::start($c, $u, is_array($ids) ? $ids : []);
        if ($res['error']) return response()->json(['ok' => false, 'message' => $res['error']], 422);
        return response()->json(['ok' => true, 'url' => $res['url']]);
    }

    /** Retour depuis Stripe : on relit la session chez Stripe (sans attendre le webhook) puis on revient sur le relevé. */
    public function payReturn(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $pp = PortalPayment::where('id', (int) $r->query('p'))->where('customer_id', $c->id)->firstOrFail();
        $st = PortalPaymentService::refresh($pp);
        if ($st === 'paid') return redirect()->route('portal.statement')->with('status', 'Paiement de ' . number_format($pp->amount, 2, ',', ' ') . ' € reçu, merci. Vos factures sont mises à jour.');
        if ($st === 'paid_review') return redirect()->route('portal.statement')->with('status', 'Paiement reçu. Notre équipe finalise l\'imputation sur vos factures.');
        if ($st === 'expired' || $st === 'failed') return redirect()->route('portal.statement')->withErrors(['pay' => "Le paiement n'a pas abouti. Vous pouvez réessayer."]);
        return redirect()->route('portal.statement')->with('status', 'Paiement en cours de confirmation : vos factures seront mises à jour dans quelques instants.');
    }
}
