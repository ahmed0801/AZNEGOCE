<?php

namespace App\Services;

/**
 * Bon de préparation au format A4 : on envoie à l'agent les DONNÉES de la commande (JSON), c'est lui qui dessine la page
 * (tableau, cases à cocher…) sur l'imprimante Windows. Les tickets étroits (80/58 mm) restent en ESC/POS (EscPosBuilder).
 */
class OrderTicketJson
{
    public static function build($company, array $o, array $opts)
    {
        $lines = [];
        foreach ($o['lines'] as $l) {
            $lines[] = [
                'code' => (string) $l['code'], 'name' => (string) $l['name'], 'brand' => isset($l['brand']) ? (string) $l['brand'] : '',
                'qty' => (float) $l['qty'], 'unit_ht' => (float) $l['unit_ht'], 'line_ht' => (float) $l['line_ht'],
            ];
        }
        return json_encode([
            'v' => 1, 'kind' => 'order_a4',
            'company' => $company ?: 'AZNEGOCE',
            'title' => 'BON DE PRÉPARATION',
            'number' => (string) $o['number'],
            'erp_numdoc' => (string) ($o['erp_numdoc'] ?? ''),
            'date' => date('d/m/Y H:i'),
            'customer' => (string) $o['customer'],
            'customer_code' => isset($o['customer_code']) ? (string) $o['customer_code'] : '',
            'mode' => self::modeLabel($o['mode'] ?? ''),
            'doc_label' => (string) ($o['doc_label'] ?? ''),   // « Commande vente » / « Bon de livraison » pour les documents créés dans l'ERP
            'seller' => (string) ($o['seller'] ?? ''),
            'po_ref' => (string) ($o['po_ref'] ?? ''),
            'note' => (string) ($o['note'] ?? ''),
            'totals' => ['ht' => (float) $o['total_ht'], 'tva' => (float) $o['total_tva'], 'ttc' => (float) $o['total_ttc']],
            'lines' => $lines,
            'options' => $opts,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    private static function modeLabel($m)
    {
        $m = (string) $m;
        if ($m === '') return '';
        return $m === 'pickup' ? 'Retrait au magasin' : 'Livraison';
    }

    /** Exemple de commande pour le bouton « Imprimer un ticket de test » en format A4. */
    public static function sample($company, array $opts)
    {
        return self::build($company, [
            'number' => 'WEB-000123', 'erp_numdoc' => 'CV-26000123', 'customer' => 'GARAGE MARTIN SARL', 'customer_code' => 'CL-00042', 'mode' => 'pickup',
            'po_ref' => 'BC-2026-118', 'note' => 'Merci de préparer avant 16 h, le véhicule est en atelier.',
            'total_ht' => 233.60, 'total_tva' => 46.72, 'total_ttc' => 280.32,
            'lines' => [
                ['code' => 'J2881030', 'name' => 'Filtre à huile', 'brand' => 'NPS', 'qty' => 2, 'unit_ht' => 6.50, 'line_ht' => 13.00],
                ['code' => '0986494521', 'name' => 'Jeu de plaquettes de frein avant, disque ventilé 288 mm', 'brand' => 'BOSCH', 'qty' => 1, 'unit_ht' => 54.80, 'line_ht' => 54.80],
                ['code' => 'V10-0870', 'name' => 'Disque de frein', 'brand' => 'VALEO', 'qty' => 2, 'unit_ht' => 82.90, 'line_ht' => 165.80],
            ],
        ], $opts);
    }
}
