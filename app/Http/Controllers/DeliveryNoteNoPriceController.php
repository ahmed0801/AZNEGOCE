<?php

namespace App\Http\Controllers;

use App\Models\CompanyInformation;
use App\Models\DeliveryNote;
use Barryvdh\DomPDF\Facade\Pdf;
use Picqer\Barcode\BarcodeGeneratorPNG;

/** Bon de livraison en PDF SANS prix (ni PU, ni remise, ni totaux) : à remettre au client ou au livreur. */
class DeliveryNoteNoPriceController extends Controller
{
    public function print($id)
    {
        $deliveryNote = DeliveryNote::with(['salesOrder', 'lines.item', 'vehicle', 'customer'])->findOrFail($id);

        $company = CompanyInformation::first() ?? new CompanyInformation([
            'name' => 'Test Company S.A.R.L', 'address' => '123 Rue Fictive, Tunis 1000', 'phone' => '+216 12 345 678',
            'email' => 'contact@testcompany.com', 'matricule_fiscal' => '1234567ABC000', 'logo_path' => 'assets/img/test_logo.png',
        ]);

        $generator = new BarcodeGeneratorPNG();
        $barcode = 'data:image/png;base64,' . base64_encode($generator->getBarcode($deliveryNote->numdoc, $generator::TYPE_CODE_128));

        $pdf = Pdf::loadView('pdf.delivery_note_noprice', compact('deliveryNote', 'company', 'barcode'));
        return $pdf->stream("bon_livraison_sans_prix_{$deliveryNote->numdoc}.pdf");
    }
}
