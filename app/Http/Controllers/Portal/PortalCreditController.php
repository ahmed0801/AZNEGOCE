<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\SalesNote;
use Illuminate\Http\Request;

/** « Mes avoirs » : avoirs du client connecté (jamais ceux d'un autre), avec le PDF au même format que dans l'ERP. */
class PortalCreditController extends Controller
{
    private function ctx(Request $r)
    {
        $u = $r->attributes->get('portal_user');
        $cs = $r->attributes->get('portal_customer_settings');
        if (!$cs->show_finance) abort(404);
        return [$r->attributes->get('portal_settings'), $u, $u->customer, $cs];
    }

    private function mine($customerId)
    {
        return SalesNote::where('customer_id', $customerId)
            ->where(function ($w) { $w->whereNull('status')->orWhereNotIn('status', ['brouillon', 'annulée', 'annulé', 'annulee']); });
    }

    public function index(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $rows = $this->mine($c->id)->with(['salesInvoice:id,numdoc', 'salesReturn:id,numdoc'])->orderByDesc('note_date')->orderByDesc('id')->paginate(15);
        $total = (float) $this->mine($c->id)->sum('total_ttc');
        return view('portal.account_credits', ['s' => $s, 'pUser' => $u, 'customer' => $c, 'cs' => $cs, 'rows' => $rows, 'total' => $total]);
    }

    public function pdf(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $found = $this->mine($c->id)->where('id', $id)->firstOrFail(['id']);
        $salesNote = SalesNote::with(['customer', 'lines.item', 'salesInvoice', 'salesReturn'])->findOrFail($found->id);
        $company = \App\Models\CompanyInformation::first() ?? new \App\Models\CompanyInformation(['name' => (string) ($s->company_name ?: 'Société')]);
        $barcode = 'data:image/png;base64,' . base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode($salesNote->numdoc, \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128));
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.salesnote', compact('salesNote', 'company', 'barcode'));
        $name = 'avoir_' . preg_replace('/[^A-Za-z0-9._-]+/', '_', $salesNote->numdoc) . '.pdf';
        return $r->boolean('inline') ? $pdf->stream($name) : $pdf->download($name);
    }
}
