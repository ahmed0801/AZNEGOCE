<?php

namespace App\Http\Controllers;

use App\Models\DeliveryNote;
use App\Models\Item;
use App\Models\SalesOrder;
use App\Models\Stock;
use App\Models\StockMovement;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Correction d'un bon de livraison NON FACTURÉ : quantités et prix des lignes existantes.
 *
 * Répercussions, dans UNE transaction :
 *  - le BL (lignes + totaux) ;
 *  - le stock du magasin de sortie + un mouvement « ajustement » par ligne dont la quantité change (aucun ancien mouvement n'est modifié) ;
 *  - la commande vente source (quantité commandée et prix des lignes, totaux) pour que le reste à livrer reste juste ;
 *  - la commande du portail liée, pour que le client voie les bons prix et les bonnes quantités ;
 *  - le journal delivery_note_corrections.
 * Refusée si le BL est facturé (ou lié à une facture), annulé, non expédié ou s'il a un retour de vente.
 */
class DeliveryNoteCorrectionController extends Controller
{
    /** Raison pour laquelle le BL n'est pas corrigeable, ou null. */
    private function blockReason(DeliveryNote $bl)
    {
        if ($bl->status === 'annulé') return 'Ce bon de livraison est annulé.';
        if ($bl->status !== 'expédié') return 'Seul un BL expédié peut être corrigé ici (un BL « en cours » se modifie avec « Modifier le BL »).';
        if ($bl->invoiced) return 'Ce BL est facturé : utilisez un retour de vente / un avoir, puis un nouveau BL.';
        if (Schema::hasTable('invoice_delivery_notes') && DB::table('invoice_delivery_notes')->where('delivery_note_id', $bl->id)->exists()) {
            return 'Ce BL est rattaché à une facture : utilisez un retour de vente / un avoir.';
        }
        if (Schema::hasTable('invoice_lines') && DB::table('invoice_lines')->where('delivery_note_id', $bl->id)->exists()) {
            return 'Ce BL figure sur une facture : utilisez un retour de vente / un avoir.';
        }
        if ($bl->salesReturns()->exists()) return 'Ce BL a déjà un retour de vente : corrigez-le par un retour complémentaire.';
        return null;
    }

    /** Magasin de sortie du BL : magasin de la commande source ; BL direct : magasin du mouvement d'origine, sinon 1. */
    private function storeIdFor(DeliveryNote $bl, $so)
    {
        if ($so) return $so->store_id ?: 1;
        $sid = StockMovement::where('reference', $bl->numdoc)->where('type', 'vente')->where('quantity', '<', 0)->orderBy('id')->value('store_id');
        return $sid ?: 1;
    }

    private function denied()
    {
        $u = Auth::user();
        if (config('permissions.enforce') && $u && method_exists($u, 'hasPermission') && !$u->hasPermission('correct_bl')) return true;
        return false;
    }

    /** Données du formulaire (JSON). */
    public function show($id)
    {
        if ($this->denied()) return response()->json(['ok' => false, 'message' => 'Vous n\'avez pas l\'autorisation « Corriger un BL ».'], 403);
        $bl = DeliveryNote::with(['lines', 'customer'])->findOrFail($id);
        $reason = $this->blockReason($bl);
        $so = $bl->sales_order_id ? SalesOrder::find($bl->sales_order_id) : null;
        $storeId = $this->storeIdFor($bl, $so);
        $store = Store::find($storeId);

        $codes = $bl->lines->pluck('article_code')->unique()->all();
        $items = Item::whereIn('code', $codes)->get()->keyBy('code');
        $stocks = [];
        if ($items->isNotEmpty()) {
            $stocks = Stock::where('store_id', $storeId)->whereIn('item_id', $items->pluck('id')->all())->pluck('quantity', 'item_id')->all();
        }

        $ordNum = [];
        $owners = $bl->lines->map(function ($l) use ($bl) { return $l->sales_order_id ?: $bl->sales_order_id; })->filter()->unique()->all();
        if (count($owners) > 1) $ordNum = SalesOrder::whereIn('id', $owners)->pluck('numdoc', 'id')->all();
        $lines = [];
        foreach ($bl->lines->sortBy('id') as $l) {
            $it = $items->get($l->article_code);
            $lines[] = ['order' => $ordNum ? (isset($ordNum[$l->sales_order_id ?: $bl->sales_order_id]) ? $ordNum[$l->sales_order_id ?: $bl->sales_order_id] : null) : null,
                'id' => $l->id, 'code' => $l->article_code, 'name' => $it ? $it->name : '',
                'qty' => (float) $l->delivered_quantity, 'unit_price_ht' => (float) $l->unit_price_ht, 'remise' => (float) $l->remise,
                'stock' => $it ? (float) (isset($stocks[$it->id]) ? $stocks[$it->id] : 0) : null,
            ];
        }

        $history = [];
        if (Schema::hasTable('delivery_note_corrections')) {
            $history = DB::table('delivery_note_corrections')->where('delivery_note_id', $bl->id)->orderByDesc('id')->limit(5)
                ->get(['user_name', 'old_total_ttc', 'new_total_ttc', 'created_at'])->map(function ($r) {
                    return ['who' => $r->user_name, 'old' => (float) $r->old_total_ttc, 'new' => (float) $r->new_total_ttc, 'at' => $r->created_at ? date('d/m/Y H:i', strtotime($r->created_at)) : ''];
                })->all();
        }

        return response()->json([
            'ok' => true, 'blocked' => $reason, 'numdoc' => $bl->numdoc, 'customer' => optional($bl->customer)->name,
            'tva_rate' => (float) $bl->tva_rate, 'order' => $ordNum ? implode(', ', array_values($ordNum)) : ($so ? $so->numdoc : null), 'store' => $store ? $store->name : ('#' . $storeId),
            'total_ttc' => (float) $bl->total_ttc, 'lines' => $lines, 'history' => $history,
        ]);
    }

    /** Enregistre la correction. */
    public function save(Request $request, $id)
    {
        if ($this->denied()) return response()->json(['ok' => false, 'message' => 'Vous n\'avez pas l\'autorisation « Corriger un BL ».'], 403);
        $v = $request->validate([
            'lines' => 'required|array|min:1',
            'lines.*.id' => 'required|integer',
            'lines.*.qty' => 'required|numeric|min:0|max:1000000',
            'lines.*.unit_price_ht' => 'required|numeric|min:0|max:100000000',
            'lines.*.remise' => 'nullable|numeric|min:0|max:100',
            'reason' => 'nullable|string|max:255',
            'force' => 'nullable|boolean',
        ]);
        $force = !empty($v['force']);

        try {
            $res = DB::transaction(function () use ($v, $id, $force) {
                $bl = DeliveryNote::lockForUpdate()->findOrFail($id);
                if ($reason = $this->blockReason($bl)) return ['ok' => false, 'message' => $reason, 'code' => 422];

                $blLines = DB::table('delivery_note_lines')->where('delivery_note_id', $bl->id)->orderBy('id')->lockForUpdate()->get();
                $so = $bl->sales_order_id ? SalesOrder::lockForUpdate()->find($bl->sales_order_id) : null;
                $storeId = $this->storeIdFor($bl, $so);
                $tva = (float) ($bl->tva_rate !== null ? $bl->tva_rate : 0);
                $in = collect($v['lines'])->keyBy('id');
                foreach ($in->keys() as $k) {
                    if (!$blLines->contains('id', (int) $k)) return ['ok' => false, 'message' => 'Une ligne ne fait pas partie de ce BL : rouvrez la fenêtre.', 'code' => 422];
                }

                $customerName = optional(DB::table('customers')->where('code', $bl->numclient)->first(['name']))->name;
                $changes = []; $newRows = []; $occ = [];
                $totQty = 0.0; $totHt = 0.0; $anyQty = false; $short = [];
                foreach ($blLines as $l) {
                    $owner = (int) ($l->sales_order_id ?: $bl->sales_order_id);
                    $key = $owner . '|' . mb_strtolower(trim((string) $l->article_code));
                    $occ[$key] = isset($occ[$key]) ? $occ[$key] + 1 : 0;
                    $n = $in->get($l->id);
                    $oq = (float) $l->delivered_quantity; $op = (float) $l->unit_price_ht; $or = (float) $l->remise;
                    $nq = $n ? round((float) $n['qty'], 3) : $oq;
                    $np = $n ? round((float) $n['unit_price_ht'], 4) : $op;
                    $nr = $n ? round((float) (isset($n['remise']) ? $n['remise'] : 0), 2) : $or;
                    $net = $np * (1 - $nr / 100);
                    $lineHt = $nq * $net;
                    $totQty += $nq; $totHt += $lineHt; if ($nq > 0) $anyQty = true;
                    $row = ['id' => $l->id, 'owner' => $owner, 'code' => $l->article_code, 'occ' => $occ[$key], 'oq' => $oq, 'nq' => $nq, 'op' => $op, 'np' => $np, 'or' => $or, 'nr' => $nr, 'net' => $net, 'ht' => $lineHt];
                    $row['changed'] = abs($nq - $oq) > 0.0005 || abs($np - $op) > 0.00005 || abs($nr - $or) > 0.005;
                    $newRows[] = $row;
                    if ($row['changed']) $changes[] = ['code' => $l->article_code, 'qty' => [$oq, $nq], 'prix_ht' => [$op, $np], 'remise' => [$or, $nr]];
                }
                if (!$changes) return ['ok' => false, 'message' => 'Aucune modification à enregistrer.', 'code' => 422];
                if (!$anyQty) return ['ok' => false, 'message' => 'Gardez au moins une ligne avec une quantité > 0 (pour annuler tout le BL, utilisez un retour de vente).', 'code' => 422];

                // 1) Stock : on verrouille les lignes concernées avant de contrôler
                $deltas = [];   // item_id => [row, delta]
                foreach ($newRows as $r) {
                    $d = round($r['nq'] - $r['oq'], 3);
                    if (abs($d) < 0.0005) continue;
                    $item = Item::where('code', $r['code'])->first();
                    if (!$item) continue;
                    $deltas[] = [$item, $r, $d];
                }
                foreach ($deltas as $x) {
                    list($item, $r, $d) = $x;
                    $stock = Stock::where('item_id', $item->id)->where('store_id', $storeId)->lockForUpdate()->first();
                    $have = $stock ? (float) $stock->quantity : 0.0;
                    if ($d > 0 && $have < $d - 0.0005) $short[] = $r['code'] . ' (stock ' . $have . ', il faut ' . $d . ' de plus)';
                }
                if ($short && !$force) {
                    return ['ok' => false, 'stock' => true, 'code' => 409, 'message' => 'Stock insuffisant dans le magasin de sortie : ' . implode(', ', $short) . '.'];
                }
                $hasMvNote = Schema::hasColumn('stock_movements', 'note');
                foreach ($deltas as $x) {
                    list($item, $r, $d) = $x;
                    $stock = Stock::firstOrNew(['item_id' => $item->id, 'store_id' => $storeId]);
                    $stock->quantity = round((float) ($stock->quantity ?? 0) - $d, 3);
                    $stock->save();
                    $mv = ['item_id' => $item->id, 'store_id' => $storeId, 'type' => 'ajustement', 'quantity' => -$d, 'cost_price' => $r['net'],
                           'supplier_name' => $customerName, 'reference' => $bl->numdoc];
                    if ($hasMvNote) $mv['note'] = 'Correction BL ' . $bl->numdoc . ' : quantité ' . $r['oq'] . ' → ' . $r['nq'];
                    StockMovement::create($mv);
                }

                // 2) Lignes et totaux du BL (requêtes directes : ne touche pas au champ « vendeur »)
                foreach ($newRows as $r) {
                    if (!$r['changed']) continue;
                    DB::table('delivery_note_lines')->where('id', $r['id'])->update([
                        'delivered_quantity' => $r['nq'], 'unit_price_ht' => $r['np'], 'remise' => $r['nr'],
                        'unit_price_ttc' => $r['net'] * (1 + $tva / 100), 'total_ligne_ht' => $r['ht'], 'total_ligne_ttc' => $r['ht'] * (1 + $tva / 100),
                        'updated_at' => now(),
                    ]);
                }
                $oldTtc = (float) $bl->total_ttc;
                $newTtc = $totHt * (1 + $tva / 100);
                DB::table('delivery_notes')->where('id', $bl->id)->update([
                    'total_delivered' => $totQty, 'total_ht' => $totHt, 'total_ttc' => $newTtc, 'updated_at' => now(),
                ]);

                // 3) Commande(s) vente source (un BL regroupé en couvre plusieurs : chaque ligne va à SA commande)
                $portal = false; $orderNums = [];
                $byOwner = [];
                foreach ($newRows as $r) $byOwner[$r['owner']][] = $r;
                foreach ($byOwner as $ownerId => $ownerRows) {
                    $ownerSo = ($so && (int) $so->id === (int) $ownerId) ? $so : ($ownerId ? SalesOrder::lockForUpdate()->find($ownerId) : null);
                    if (!$ownerSo) continue;
                    $orderNums[] = $ownerSo->numdoc;
                    $this->syncSalesOrder($ownerSo, $ownerRows, $tva);
                    // 4) Commande portail liée à cette commande
                    if ($this->syncPortal($bl, $ownerSo, $ownerRows)) $portal = true;
                }
                if (!$byOwner || !$orderNums) $portal = $this->syncPortal($bl, null, $newRows);

                // 5) Journal
                if (Schema::hasTable('delivery_note_corrections')) {
                    DB::table('delivery_note_corrections')->insert([
                        'delivery_note_id' => $bl->id, 'numdoc' => $bl->numdoc, 'user_id' => Auth::id(), 'user_name' => optional(Auth::user())->name,
                        'old_total_ttc' => $oldTtc, 'new_total_ttc' => $newTtc, 'changes' => json_encode($changes, JSON_UNESCAPED_UNICODE),
                        'reason' => !empty($v['reason']) ? $v['reason'] : null, 'created_at' => now(),
                    ]);
                } else {
                    Log::info('[correction BL] ' . $bl->numdoc . ' par ' . optional(Auth::user())->name . ' : ' . json_encode($changes, JSON_UNESCAPED_UNICODE));
                }

                return ['ok' => true, 'numdoc' => $bl->numdoc, 'old_ttc' => round($oldTtc, 2), 'new_ttc' => round($newTtc, 2),
                        'order' => $orderNums ? implode(', ', $orderNums) : null, 'portal' => $portal, 'negative' => !empty($short)];
            });
        } catch (\Throwable $e) {
            Log::error('[correction BL] ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => 'Correction impossible : ' . $e->getMessage()], 422);
        }
        return response()->json($res, isset($res['code']) ? $res['code'] : 200);
    }

    /**
     * Répercute quantités et prix sur la commande vente. Quantité : le delta est ajouté à la commande (le reste à livrer ne change pas).
     * Une ligne de BL est rapprochée de la ligne de commande de même code et de même rang.
     */
    private function syncSalesOrder($so, array $rows, $tva)
    {
        $soLines = DB::table('sales_order_lines')->where('sales_order_id', $so->id)->orderBy('id')->lockForUpdate()->get();
        $byCode = [];
        foreach ($soLines as $sl) $byCode[mb_strtolower(trim((string) $sl->article_code))][] = $sl->id;
        $state = [];   // id => [ordered, price, remise]
        foreach ($soLines as $sl) $state[$sl->id] = ['q' => (float) $sl->ordered_quantity, 'p' => (float) $sl->unit_price_ht, 'r' => (float) $sl->remise, 'dirty' => false];

        foreach ($rows as $r) {
            if (!$r['changed']) continue;
            $k = mb_strtolower(trim((string) $r['code']));
            if (empty($byCode[$k])) continue;
            $ids = $byCode[$k];
            $target = isset($ids[$r['occ']]) ? $ids[$r['occ']] : $ids[count($ids) - 1];
            if (abs($r['np'] - $r['op']) > 0.00005 || abs($r['nr'] - $r['or']) > 0.005) {
                $state[$target]['p'] = $r['np']; $state[$target]['r'] = $r['nr']; $state[$target]['dirty'] = true;
            }
            $d = round($r['nq'] - $r['oq'], 3);
            if ($d > 0) { $state[$target]['q'] += $d; $state[$target]['dirty'] = true; }
            elseif ($d < 0) {
                $left = -$d;
                $order = array_merge([$target], array_values(array_diff($ids, [$target])));
                foreach ($order as $sid) {
                    if ($left <= 0.0005) break;
                    $take = min($left, $state[$sid]['q']);
                    if ($take > 0) { $state[$sid]['q'] -= $take; $state[$sid]['dirty'] = true; $left -= $take; }
                }
            }
        }

        $totHt = 0.0;
        foreach ($soLines as $sl) {
            $s = $state[$sl->id];
            $net = $s['p'] * (1 - $s['r'] / 100);
            $ht = $s['q'] * $net;
            $totHt += $ht;
            if ($s['dirty']) {
                DB::table('sales_order_lines')->where('id', $sl->id)->update([
                    'ordered_quantity' => $s['q'], 'unit_price_ht' => $s['p'], 'remise' => $s['r'],
                    'unit_price_ttc' => $net * (1 + $tva / 100), 'total_ligne_ht' => $ht, 'total_ligne_ttc' => $ht * (1 + $tva / 100), 'updated_at' => now(),
                ]);
            }
        }
        DB::table('sales_orders')->where('id', $so->id)->update(['total_ht' => $totHt, 'total_ttc' => $totHt * (1 + $tva / 100), 'updated_at' => now()]);
    }

    /** Met à jour la commande du portail liée (lignes, totaux, mention « modifiée ») pour que le client voie les bonnes valeurs. */
    private function syncPortal($bl, $so, array $rows)
    {
        if (!Schema::hasTable('portal_orders')) return false;
        $q = DB::table('portal_orders');
        if ($so) $q->where('erp_document_id', $so->id);   // BL regroupé : plusieurs commandes portail partagent le même BL → on cible par commande vente
        else $q->where('erp_delivery_note_id', $bl->id);
        $po = $q->lockForUpdate()->first();
        if (!$po) return false;

        $has = function ($col) { return Schema::hasColumn('portal_orders', $col); };
        $lines = DB::table('portal_order_lines')->where('order_id', $po->id)->orderBy('id')->get();
        $byCode = [];
        foreach ($lines as $l) $byCode[mb_strtolower(trim((string) $l->code))][] = $l;
        $upd = [];   // line id => [fields]
        foreach ($rows as $r) {
            if (!$r['changed']) continue;
            $k = mb_strtolower(trim((string) $r['code']));
            if (empty($byCode[$k])) continue;
            $list = $byCode[$k];
            $l = isset($list[$r['occ']]) ? $list[$r['occ']] : $list[count($list) - 1];
            $cur = isset($upd[$l->id]) ? $upd[$l->id] : ['qty' => (float) $l->qty, 'unit_ht' => (float) $l->unit_ht, 'removed' => (int) $l->removed];
            $cur['unit_ht'] = round($r['net'], 4);
            $cur['qty'] = max(0, $cur['qty'] + round($r['nq'] - $r['oq'], 3));
            $upd[$l->id] = $cur;
        }
        if (!$upd) return false;

        $ht = 0.0; $tva = 0.0; $units = 0; $count = 0;
        foreach ($lines as $l) {
            $c = isset($upd[$l->id]) ? $upd[$l->id] : ['qty' => (float) $l->qty, 'unit_ht' => (float) $l->unit_ht, 'removed' => (int) $l->removed];
            $qty = (int) round($c['qty']);
            $removed = $c['removed'] || $qty <= 0 ? 1 : 0;
            $lineHt = round($qty * $c['unit_ht'], 2);
            if (isset($upd[$l->id])) {
                $f = ['qty' => $qty, 'unit_ht' => $c['unit_ht'], 'line_ht' => $lineHt, 'removed' => $removed];
                if (Schema::hasColumn('portal_order_lines', 'orig_qty') && $l->orig_qty === null) $f['orig_qty'] = $l->qty;
                if (Schema::hasColumn('portal_order_lines', 'orig_unit_ht') && $l->orig_unit_ht === null) $f['orig_unit_ht'] = $l->unit_ht;
                DB::table('portal_order_lines')->where('id', $l->id)->update($f);
            }
            if ($removed) continue;
            $ht += $lineHt; $tva += $lineHt * (float) $l->tva_rate / 100; $units += $qty; $count++;
        }
        $o = ['total_ht' => round($ht, 2), 'total_tva' => round($tva, 2), 'total_ttc' => round($ht + $tva, 2), 'units' => $units, 'lines_count' => $count, 'updated_at' => now()];
        if ($has('orig_total_ttc') && $po->orig_total_ttc === null) $o['orig_total_ttc'] = $po->total_ttc;
        if ($has('modified')) $o['modified'] = 1;
        if ($has('vendor_message') && trim((string) $po->vendor_message) === '') $o['vendor_message'] = 'Bon de livraison ' . $bl->numdoc . ' corrigé le ' . now()->format('d/m/Y') . ' : quantités / prix mis à jour.';
        DB::table('portal_orders')->where('id', $po->id)->update($o);
        return true;
    }
}
