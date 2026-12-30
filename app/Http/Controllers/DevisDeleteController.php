<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\SalesOrder;
use App\Models\SalesOrderLine;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Suppression DÉFINITIVE d'un devis non validé (équivalent de SalesController::destroyDraft pour les commandes).
 * Un devis = une SalesOrder dont le numéro commence par « D » et au statut « Devis » (ou « brouillon »).
 */
class DevisDeleteController extends Controller
{
    public function destroy($id)
    {
        try {
            $info = DB::transaction(function () use ($id) {
                $order = SalesOrder::lockForUpdate()->with('customer')->findOrFail($id);
                if (stripos((string) $order->numdoc, 'D') !== 0) {
                    throw new \DomainException('Ce document n\'est pas un devis.');
                }
                if (!in_array($order->status, ['Devis', 'brouillon'], true)) {
                    throw new \DomainException('Seul un devis non validé peut être supprimé (statut actuel : ' . $order->status . ').');
                }
                if (DeliveryNote::where('sales_order_id', $order->id)->exists()) {
                    throw new \DomainException('Ce devis a déjà un bon de livraison : il ne peut plus être supprimé.');
                }
                if (Schema::hasTable('portal_quotes') && DB::table('portal_quotes')->where('sales_order_id', $order->id)->exists()) {
                    throw new \DomainException('Ce devis est lié à une demande de devis du portail client : traitez-le depuis « Demandes de devis ».');
                }
                if (Schema::hasTable('portal_orders') && DB::table('portal_orders')->where('erp_document_id', $order->id)->exists()) {
                    throw new \DomainException('Ce devis est lié à une commande du portail client : il ne peut pas être supprimé ici.');
                }
                $info = [
                    'numdoc' => $order->numdoc, 'customer' => optional($order->customer)->name, 'total_ttc' => (float) $order->total_ttc,
                    'lines' => $order->lines()->count(), 'user' => optional(Auth::user())->name,
                ];
                SalesOrderLine::where('sales_order_id', $order->id)->delete();
                $order->delete();
                return $info;
            });
        } catch (\DomainException $e) {
            return redirect()->route('sales.devislist')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            Log::channel('single')->error('devis destroy failed', ['order' => $id, 'e' => $e->getMessage()]);
            return redirect()->route('sales.devislist')->with('error', 'Suppression impossible : ' . $e->getMessage());
        }
        Log::channel('single')->info('Devis supprimé', $info);
        return redirect()->back()->with('success', 'Devis ' . $info['numdoc'] . ' supprimé.');
    }
}
