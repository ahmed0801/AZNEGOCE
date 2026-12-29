<?php

namespace App\Services;

use App\Models\DeliveryNote;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Suivi des quantités d'une commande de vente : commandé / expédié (BL non annulés) / reste à expédier.
 *
 * Une commande peut être livrée en plusieurs fois (BL partiel, puis BL du reliquat). Le verrouillage ne dépend donc
 * JAMAIS du simple fait qu'un BL existe, mais des quantités réellement expédiées.
 * Les BL ne référencent pas les lignes de commande : on rapproche par code article, dans l'ordre des lignes.
 *
 * BL REGROUPÉS : un BL peut couvrir plusieurs commandes (table delivery_note_orders). Chaque ligne d'un tel BL porte
 * sales_order_id = sa commande ; seules les lignes d'une commande comptent pour cette commande.
 */
class SalesOrderShipment
{
    private static $hasPivot = null;

    public static function pivotReady()
    {
        if (self::$hasPivot === null) {
            try { self::$hasPivot = Schema::hasTable('delivery_note_orders'); } catch (\Throwable $e) { self::$hasPivot = false; }
        }
        return self::$hasPivot;
    }

    /** La commande figure-t-elle sur un BL regroupé (même annulé) ? Sert aux gardes « cette commande a déjà un BL ». */
    public static function onGroupedBl($orderId, $ignoreCancelled = false)
    {
        if (!self::pivotReady()) return false;
        $q = DB::table('delivery_note_orders as o')->where('o.sales_order_id', $orderId);
        if ($ignoreCancelled) $q->join('delivery_notes as d', 'd.id', '=', 'o.delivery_note_id')->where('d.status', '<>', 'annulé');
        return $q->exists();
    }

    /** BL regroupés qui couvrent cette commande (hors BL rattachés directement). */
    private function groupedBls(SalesOrder $order)
    {
        if (!self::pivotReady()) return [];
        $ids = DB::table('delivery_note_orders')->where('sales_order_id', $order->id)->pluck('delivery_note_id')->all();
        return $ids ? DeliveryNote::with('lines')->whereIn('id', $ids)->orderBy('id')->get()->all() : [];
    }

    /**
     * @return array [
     *   'lines'     => [ligne_id => ['ordered'=>, 'shipped'=>, 'remaining'=>]],
     *   'ordered'   => total commandé, 'shipped' => total expédié, 'remaining' => total restant,
     *   'state'     => 'none' (rien expédié) | 'partial' | 'complete',
     *   'bls'       => BL non annulés (modèles),
     * ]
     */
    public function summary(SalesOrder $order)
    {
        $order->loadMissing('lines', 'deliveryNotes.lines');

        $all = [];
        foreach ($order->deliveryNotes as $bl) $all[$bl->id] = $bl;
        foreach ($this->groupedBls($order) as $bl) if (!isset($all[$bl->id])) $all[$bl->id] = $bl;
        ksort($all);

        $pool = [];   // code article (minuscule) => quantité expédiée disponible pour le rapprochement
        $bls = [];
        foreach ($all as $bl) {
            if ($bl->status === 'annulé') continue;
            $bls[] = $bl;
            foreach ($bl->lines as $l) {
                $owner = $l->sales_order_id ?: $bl->sales_order_id;     // NULL = BL classique : la ligne appartient à la commande du BL
                if ((int) $owner !== (int) $order->id) continue;
                $k = mb_strtolower(trim((string) $l->article_code));
                $pool[$k] = (isset($pool[$k]) ? $pool[$k] : 0) + (float) $l->delivered_quantity;
            }
        }

        $lines = [];
        $ordered = 0.0; $shipped = 0.0;
        foreach ($order->lines->sortBy('id') as $l) {
            $k = mb_strtolower(trim((string) $l->article_code));
            $q = (float) $l->ordered_quantity;
            $avail = isset($pool[$k]) ? $pool[$k] : 0;
            $s = min($q, $avail);
            $pool[$k] = $avail - $s;
            $lines[$l->id] = ['ordered' => round($q, 3), 'shipped' => round($s, 3), 'remaining' => round(max(0, $q - $s), 3)];
            $ordered += $q; $shipped += $s;
        }

        $remaining = max(0, $ordered - $shipped);
        if ($shipped <= 0.0005) $state = 'none';
        elseif ($remaining <= 0.0005) $state = 'complete';
        else $state = 'partial';

        return [
            'lines' => $lines, 'ordered' => round($ordered, 3), 'shipped' => round($shipped, 3), 'remaining' => round($remaining, 3),
            'state' => $state, 'bls' => $bls,
        ];
    }
}
