<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\DeliveryNoteLine;
use App\Models\Item;
use App\Models\SalesOrder;
use App\Models\Souche;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use App\Services\SalesOrderShipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Regroupement de plusieurs commandes vente d'un MÊME client dans UN seul bon de livraison (optionnellement facturé).
 *
 * Même logique que « Valider la commande » (SalesController::shipOrder) appliquée à N commandes :
 *  - reste à expédier recalculé sous verrou, par commande (aucune quantité expédiée deux fois) ;
 *  - un seul magasin de sortie, un seul numéro de BL ;
 *  - le BL garde sales_order_id = première commande ; toutes les commandes sont listées dans delivery_note_orders et chaque
 *    ligne du BL porte sa commande (delivery_note_lines.sales_order_id) ;
 *  - les commandes du portail liées passent « validées » avec leur BL (suivi côté client).
 */
class GroupedDeliveryController extends Controller
{
    const MAX_ORDERS = 30;
    const SHIPPABLE = ['brouillon', 'Devis', 'validée'];

    private function parseIds($raw)
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', (array) $raw))));
        sort($ids);
        return $ids;
    }

    /** Message d'erreur si le lot n'est pas regroupable, sinon null. */
    private function problem($orders, array $ids)
    {
        if (count($ids) < 2) return 'Sélectionnez au moins 2 commandes.';
        if (count($ids) > self::MAX_ORDERS) return 'Maximum ' . self::MAX_ORDERS . ' commandes à la fois.';
        if ($orders->count() !== count($ids)) return 'Une des commandes est introuvable (supprimée ?). Rechargez la liste.';
        $cust = $orders->pluck('customer_id')->unique();
        if ($cust->count() !== 1 || !$cust->first()) return 'Les commandes doivent appartenir au même client.';
        foreach ($orders as $o) {
            if (!in_array($o->status, self::SHIPPABLE, true)) return 'La commande ' . $o->numdoc . ' ne peut pas être expédiée (statut : ' . $o->status . ').';
        }
        $rates = [];
        foreach ($orders as $o) $rates[(string) round($this->tvaRate($o), 4)] = 1;
        if (count($rates) > 1) return 'Ces commandes n\'ont pas le même taux de TVA : elles ne peuvent pas partager un BL.';
        $veh = $orders->pluck('vehicle_id')->filter()->unique();
        if ($veh->count() > 1) return 'Ces commandes concernent des véhicules différents : elles ne peuvent pas partager un BL.';
        return null;
    }

    private function tvaRate(SalesOrder $o)
    {
        return (float) ($o->tva_rate !== null ? $o->tva_rate : optional(optional($o->customer)->tvaGroup)->rate);
    }

    private function stockByStore(array $itemIds)
    {
        $map = [];
        if (!$itemIds) return $map;
        foreach (DB::table('stocks')->whereIn('item_id', $itemIds)->get(['item_id', 'store_id', 'quantity']) as $r) {
            $map[$r->item_id][$r->store_id] = (float) $r->quantity;
        }
        return $map;
    }

    /** Magasin qui couvre le mieux les besoins (à égalité : celui de la première commande, puis le plus petit numéro). */
    private function pickStore($firstStoreId, array $needByItem, array $stockMap)
    {
        $first = $firstStoreId ?: 1;
        $ids = Store::orderBy('id')->pluck('id')->all();
        if (!$needByItem || count($ids) < 2) return $first;
        $best = $first; $bestScore = -1; $bestQty = -1;
        foreach (array_values(array_unique(array_merge([$first], $ids))) as $sid) {
            $score = 0; $qty = 0;
            foreach ($needByItem as $itemId => $need) {
                $have = isset($stockMap[$itemId][$sid]) ? $stockMap[$itemId][$sid] : 0;
                if ($have >= $need - 0.0005) $score++;
                $qty += max(0, min($have, $need));
            }
            if ($score > $bestScore || ($score === $bestScore && $qty > $bestQty + 0.0005)) { $best = $sid; $bestScore = $score; $bestQty = $qty; }
        }
        return $best;
    }

    private function peekNumdoc($type)
    {
        $s = Souche::where('type', $type)->first();
        if (!$s) return null;
        return ($s->prefix ?? '') . ($s->suffix ?? '') . str_pad($s->last_number + 1, $s->number_length, '0', STR_PAD_LEFT);
    }

    /** Données de la fenêtre « Regrouper en un BL » (aucune écriture). */
    public function preview(Request $request, SalesOrderShipment $svc)
    {
        $ids = $this->parseIds($request->input('ids'));
        $orders = SalesOrder::with(['lines', 'customer.tvaGroup', 'customer.paymentTerm'])->whereIn('id', $ids)->orderBy('id')->get();
        if ($msg = $this->problem($orders, $ids)) return response()->json(['ok' => false, 'message' => $msg], 422);
        $migrated = Schema::hasTable('delivery_note_orders') && Schema::hasColumn('delivery_note_lines', 'sales_order_id');
        if (!$migrated) return response()->json(['ok' => false, 'message' => 'Mise à jour de la base manquante : lancez « php artisan migrate ».'], 422);

        $customer = $orders->first()->customer;
        $codes = [];
        foreach ($orders as $o) foreach ($o->lines as $l) $codes[] = $l->article_code;
        $items = Item::whereIn('code', array_unique($codes))->get()->keyBy('code');
        $stockMap = $this->stockByStore($items->pluck('id')->all());

        $out = []; $need = []; $needByItem = [];
        foreach ($orders as $o) {
            $sum = $svc->summary($o);
            $lines = [];
            foreach ($o->lines->sortBy('id') as $l) {
                $rem = $sum['lines'][$l->id]['remaining'];
                if ($rem <= 0) continue;
                $remise = (float) ($l->remise ?? 0);
                $it = isset($items[$l->article_code]) ? $items[$l->article_code] : null;
                $lines[] = ['id' => $l->id, 'code' => $l->article_code, 'name' => $it ? $it->name : '', 'remaining' => $rem,
                            'unit_ht' => round((float) $l->unit_price_ht, 4), 'remise' => $remise, 'net_ht' => round((float) $l->unit_price_ht * (1 - $remise / 100), 4)];
                if (!isset($need[$l->article_code])) $need[$l->article_code] = ['code' => $l->article_code, 'name' => $it ? $it->name : '', 'item_id' => $it ? $it->id : null];
                if ($it) $needByItem[$it->id] = (isset($needByItem[$it->id]) ? $needByItem[$it->id] : 0) + $rem;
            }
            $out[] = ['id' => $o->id, 'numdoc' => $o->numdoc, 'status' => $o->status, 'date' => $o->order_date ? date('d/m/Y', strtotime($o->order_date)) : null,
                      'state' => $sum['state'], 'lines' => $lines];
        }
        if (!array_sum(array_map(function ($o) { return count($o['lines']); }, $out))) {
            return response()->json(['ok' => false, 'message' => 'Rien à expédier : toutes les quantités de ces commandes sont déjà livrées.'], 422);
        }
        foreach ($need as $code => $n) {
            $n['stock'] = $n['item_id'] && isset($stockMap[$n['item_id']]) ? $stockMap[$n['item_id']] : new \stdClass();
            $need[$code] = $n;
        }
        $stores = Store::orderBy('id')->get(['id', 'name']);
        $term = optional($customer->paymentTerm);

        return response()->json([
            'ok' => true,
            'customer' => ['name' => $customer->name, 'code' => $customer->code, 'particulier' => $customer->type === 'particulier', 'blocked' => (bool) $customer->blocked,
                           'solde' => (float) $customer->solde, 'plafond' => (float) $customer->plafond, 'term_days' => $term ? (int) $term->days : null],
            'tva_rate' => $this->tvaRate($orders->first()),
            'orders' => $out, 'needs' => array_values($need),
            'stores' => $stores->map(function ($s) { return ['id' => $s->id, 'name' => $s->name]; })->all(),
            'store_id' => $this->pickStore($orders->first()->store_id, $needByItem, $stockMap),
            'next_bl' => $this->peekNumdoc('bon_livraison'), 'next_invoice' => $this->peekNumdoc('facture_vente'),
        ]);
    }

    /** Crée le BL regroupé (et la facture si demandé). */
    public function store(Request $request, SalesOrderShipment $svc)
    {
        $v = $request->validate([
            'ids' => 'required|array|min:2', 'ids.*' => 'integer',
            'mode' => 'required|in:bl,bl_invoice',
            'store_id' => 'required|integer|exists:stores,id',
            'qty' => 'nullable|array', 'qty.*' => 'nullable|numeric|min:0',
            'invoice_date' => 'nullable|date',
        ]);
        $ids = $this->parseIds($v['ids']);
        $qtyByLine = isset($v['qty']) ? $v['qty'] : [];
        $mode = $v['mode'];
        $storeId = (int) $v['store_id'];

        try {
            $r = DB::transaction(function () use ($ids, $qtyByLine, $mode, $storeId, $svc, $request) {
                if (!Schema::hasTable('delivery_note_orders') || !Schema::hasColumn('delivery_note_lines', 'sales_order_id')) {
                    throw new \DomainException('Mise à jour de la base manquante : lancez « php artisan migrate ».');
                }
                $orders = SalesOrder::whereIn('id', $ids)->orderBy('id')->lockForUpdate()->get();
                $orders->load('lines', 'customer.tvaGroup', 'deliveryNotes.lines');
                if ($msg = $this->problem($orders, $ids)) throw new \DomainException($msg);

                $customer = $orders->first()->customer;
                if ($customer->type === 'particulier' && $mode === 'bl') {
                    throw new \DomainException('Un particulier ne peut pas avoir de bon de livraison seul : choisissez « BL + facture ».');
                }

                // quantités à expédier, ordre des commandes puis des lignes ; reste recalculé SOUS VERROU
                $plan = [];   // order_id => [line_id => qty]
                $sums = [];
                $total = 0;
                foreach ($orders as $o) {
                    $sum = $svc->summary($o);
                    $sums[$o->id] = $sum;
                    foreach ($o->lines as $l) {
                        $rem = $sum['lines'][$l->id]['remaining'];
                        if ($rem <= 0) continue;
                        $q = array_key_exists($l->id, $qtyByLine) ? round((float) $qtyByLine[$l->id], 3) : $rem;
                        if ($q < 0) throw new \DomainException('Quantité négative sur la ligne ' . $l->article_code . '.');
                        if ($q > $rem + 0.0005) {
                            throw new \DomainException($o->numdoc . ' · ' . $l->article_code . ' : ' . $q . ' à expédier mais il ne reste que ' . $rem . '. Une commande a peut-être été modifiée ou expédiée entre-temps : rouvrez la fenêtre.');
                        }
                        if ($q > 0) { $plan[$o->id][$l->id] = $q; $total += $q; }
                    }
                }
                if (!$total) throw new \DomainException('Rien à expédier : toutes les quantités sont déjà livrées ou à 0.');

                $souche = Souche::where('type', 'bon_livraison')->lockForUpdate()->first();
                if (!$souche) throw new \DomainException('Souche « bon de livraison » manquante (Paramètres > Souches).');
                $numdocBl = ($souche->prefix ?? '') . ($souche->suffix ?? '') . str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
                $tvaRate = $this->tvaRate($orders->first());

                // magasin : les commandes sans BL antérieur prennent le magasin choisi (les retours y remettront le stock)
                foreach ($orders as $o) {
                    if (!count($sums[$o->id]['bls']) && (int) $o->store_id !== $storeId) $o->update(['store_id' => $storeId]);
                }
                $primary = $orders->first(function ($o) use ($storeId) { return (int) ($o->store_id ?: 1) === $storeId; }) ?: $orders->first();
                $numdocs = $orders->pluck('numdoc')->all();

                $bl = DeliveryNote::create([
                    'sales_order_id' => $primary->id, 'numclient' => $primary->numclient ?: $customer->code,
                    'vehicle_id' => $orders->pluck('vehicle_id')->filter()->first(),
                    'delivery_date' => now(), 'status' => 'expédié', 'total_delivered' => 0, 'total_ht' => 0, 'total_ttc' => 0,
                    'tva_rate' => $tvaRate, 'numdoc' => $numdocBl, 'notes' => 'Regroupe les commandes : ' . implode(', ', $numdocs),
                ]);

                $totalQty = 0; $totalHt = 0;
                foreach ($orders as $o) {
                    if (empty($plan[$o->id])) continue;
                    foreach ($o->lines as $l) {
                        if (!isset($plan[$o->id][$l->id])) continue;
                        $q = $plan[$o->id][$l->id];
                        $item = Item::where('code', $l->article_code)->first();
                        $remise = (float) ($l->remise ?? 0);
                        $net = (float) $l->unit_price_ht * (1 - $remise / 100);
                        $lineHt = $q * $net;

                        $dl = DeliveryNoteLine::create([
                            'delivery_note_id' => $bl->id, 'article_code' => $l->article_code, 'delivered_quantity' => $q,
                            'unit_price_ht' => $l->unit_price_ht, 'unit_price_ttc' => $net * (1 + $tvaRate / 100), 'remise' => $remise,
                            'total_ligne_ht' => $lineHt, 'total_ligne_ttc' => $lineHt * (1 + $tvaRate / 100),
                            'supplier_id' => $l->supplier_id,
                            'unit_coast' => $l->unit_coast !== null ? $l->unit_coast : ($item ? ($item->cost_price ?? 0) : 0),
                            'discount_coast' => $l->discount_coast ?? 0,
                        ]);
                        DB::table('delivery_note_lines')->where('id', $dl->id)->update(['sales_order_id' => $o->id]);   // colonne hors « fillable »
                        $totalQty += $q; $totalHt += $lineHt;

                        if ($item) {
                            $stock = Stock::firstOrNew(['item_id' => $item->id, 'store_id' => $storeId]);
                            $stock->quantity = ($stock->quantity ?? 0) - $q;
                            $stock->save();
                            StockMovement::create([
                                'item_id' => $item->id, 'store_id' => $storeId, 'type' => 'vente', 'quantity' => -$q, 'cost_price' => $net,
                                'supplier_name' => $customer->name, 'reason' => 'Validation commande vente #' . $o->numdoc . ' (BL regroupé ' . $numdocBl . ')',
                                'reference' => $o->numdoc,
                            ]);
                        }
                    }
                }

                foreach ($orders as $o) {
                    DB::table('delivery_note_orders')->insert(['delivery_note_id' => $bl->id, 'sales_order_id' => $o->id, 'created_at' => now()]);
                    if ($o->status !== 'validée') $o->update(['status' => 'validée']);
                }
                $bl->update(['total_delivered' => $totalQty, 'total_ht' => $totalHt, 'total_ttc' => $totalHt * (1 + $tvaRate / 100)]);
                $souche->last_number += 1;
                $souche->save();

                $invoice = null;
                if ($mode === 'bl_invoice') {
                    // même création de facture que « Valider la commande » (méthode privée de SalesController, réutilisée telle quelle)
                    $m = new \ReflectionMethod(SalesController::class, 'createInvoiceFromDeliveryNote');
                    $m->setAccessible(true);
                    $invoice = $m->invoke(app(SalesController::class), $bl->fresh(['lines', 'customer']), $request);
                }

                $this->syncPortal($orders, $bl, $invoice);
                return ['bl' => $bl, 'invoice' => $invoice, 'orders' => $numdocs];
            });
        } catch (\DomainException $e) {
            return response()->json(['ok' => false, 'message' => $e->getMessage()], 422);
        } catch (\Throwable $e) {
            Log::channel('single')->error('grouped delivery failed', ['ids' => $ids, 'e' => $e->getMessage()]);
            return response()->json(['ok' => false, 'message' => 'Erreur technique : ' . $e->getMessage()], 500);
        }

        $bl = $r['bl']; $inv = $r['invoice'];
        return response()->json([
            'ok' => true,
            'bl' => ['id' => $bl->id, 'numdoc' => $bl->numdoc, 'print' => route('delivery_notes.print_single', $bl->id), 'total_ttc' => (float) $bl->total_ttc],
            'invoice' => $inv ? ['id' => $inv->id, 'numdoc' => $inv->numdoc, 'print' => route('salesinvoices.print', $inv->id)] : null,
            'message' => count($r['orders']) . ' commandes regroupées dans le bon de livraison ' . $bl->numdoc . ($inv ? ' et facturées (' . $inv->numdoc . ').' : '.'),
        ]);
    }

    /**
     * Commandes du portail liées : elles passent « validées » avec le BL (et la facture) pour que le client suive sa commande.
     * Le stock réservé par ces commandes est libéré (BL créé).
     */
    private function syncPortal($orders, $bl, $invoice)
    {
        if (!Schema::hasTable('portal_orders')) return;
        foreach ($orders as $o) {
            $po = DB::table('portal_orders')->where('erp_document_id', $o->id)->lockForUpdate()->first();
            if (!$po || in_array($po->status, ['refused', 'cancelled'], true)) continue;
            $f = ['erp_delivery_note_id' => $bl->id, 'updated_at' => now()];
            if ($invoice) $f['erp_invoice_id'] = $invoice->id;
            if ($po->status === 'pending') {
                $f['status'] = 'validated';
                if (Schema::hasColumn('portal_orders', 'validated_by')) $f['validated_by'] = Auth::id();
                if (Schema::hasColumn('portal_orders', 'validated_at')) $f['validated_at'] = now();
            }
            DB::table('portal_orders')->where('id', $po->id)->update($f);
        }
    }
}
