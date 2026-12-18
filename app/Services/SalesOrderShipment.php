<?php

namespace App\Services;

use App\Models\SalesOrder;

/**
 * Suivi des quantités d'une commande de vente : commandé / expédié (BL non annulés) / reste à expédier.
 *
 * Une commande peut être livrée en plusieurs fois (BL partiel, puis BL du reliquat). Le verrouillage ne dépend donc
 * JAMAIS du simple fait qu'un BL existe, mais des quantités réellement expédiées.
 * Les BL ne référencent pas les lignes de commande : on rapproche par code article, dans l'ordre des lignes.
 */
class SalesOrderShipment
{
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

        $pool = [];   // code article (minuscule) => quantité expédiée disponible pour le rapprochement
        $bls = [];
        foreach ($order->deliveryNotes as $bl) {
            if ($bl->status === 'annulé') continue;
            $bls[] = $bl;
            foreach ($bl->lines as $l) {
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
