<?php

namespace App\Services\Negobot;

/**
 * Outils de l'assistant du portail client (lecture seule). Aucun outil n'accepte un identifiant client :
 * le client est toujours celui de la session du portail. Même interface que NegobotTools.
 */
class PortalBotTools
{
    private $d;

    public function __construct(PortalBotData $d) { $this->d = $d; }

    public function data() { return $this->d; }
    public function finance() { return false; }

    public function definitions($withWebTool = false)
    {
        $s = function ($type, $desc, $extra = []) { return array_merge(['type' => $type, 'description' => $desc], $extra); };
        $obj = function (array $props, array $req = []) { return ['type' => 'object', 'properties' => $props ?: new \stdClass(), 'required' => $req]; };
        $defs = [
            ['name' => 'search_catalog', 'description' => "Cherche des pièces dans NOTRE catalogue (référence, code-barres, TecDoc, désignation). Renvoie stock, prix du client si visibles, équivalents en stock si la pièce est en rupture.",
                'input_schema' => $obj(['query' => $s('string', 'Référence ou mots, ex: « 04465 » ou « plaquette frein clio 4 »'), 'in_stock_only' => $s('boolean', 'Seulement les pièces disponibles')], ['query'])],
            ['name' => 'get_article', 'description' => "Fiche d'une pièce (référence exacte, code-barres ou TecDoc) : disponibilité, prix, équivalents.",
                'input_schema' => $obj(['code' => $s('string', 'Référence de la pièce')], ['code'])],
            ['name' => 'my_orders', 'description' => "Dernières commandes passées par ce client sur le portail et leur état (en attente, validée, refusée, annulée) ; ou le détail d'une commande si 'number' est fourni.",
                'input_schema' => $obj(['number' => $s('string', 'Numéro de commande (facultatif)'), 'limit' => $s('integer', 'Maximum 10')])],
            ['name' => 'my_quotes', 'description' => "Dernières demandes de devis de ce client et leur état.",
                'input_schema' => $obj(['limit' => $s('integer', 'Maximum 10')])],
        ];
        if ($this->d->finance()) {
            $defs[] = ['name' => 'my_account', 'description' => "Situation du compte du client : solde, factures impayées et en retard, BL non facturés.", 'input_schema' => $obj([])];
            $defs[] = ['name' => 'my_invoices', 'description' => "Dernières factures du client (ou seulement les impayées) avec échéance et reste à payer.",
                'input_schema' => $obj(['unpaid_only' => $s('boolean', 'Seulement les impayées'), 'limit' => $s('integer', 'Maximum 15')])];
            $defs[] = ['name' => 'my_delivery_notes', 'description' => "Derniers bons de livraison du client.", 'input_schema' => $obj(['limit' => $s('integer', 'Maximum 12')])];
        }
        return $defs;
    }

    public function label($name)
    {
        $m = ['search_catalog' => 'catalogue', 'get_article' => 'fiche pièce', 'my_orders' => 'vos commandes', 'my_quotes' => 'vos devis', 'my_account' => 'votre compte', 'my_invoices' => 'vos factures', 'my_delivery_notes' => 'vos bons de livraison'];
        return isset($m[$name]) ? $m[$name] : $name;
    }

    public function run($name, array $a)
    {
        try {
            switch ($name) {
                case 'search_catalog':
                    $q = trim((string) ($a['query'] ?? '')); if (mb_strlen($q) < 2) return ['error' => 'Requête trop courte.'];
                    $r = $this->d->search(mb_substr($q, 0, 80), !empty($a['in_stock_only']));
                    $this->d->addCards(array_merge($r['rows'], $r['alts']));
                    return ['count' => count($r['rows']), 'plus_de_resultats' => $r['more'],
                        'articles' => array_map([$this->d, 'compact'], $r['rows']),
                        'equivalents_en_stock_du_premier_en_rupture' => array_map([$this->d, 'compact'], $r['alts'])];
                case 'get_article':
                    $r = $this->d->article((string) ($a['code'] ?? ''));
                    if (!$r) return ['error' => 'Aucune pièce trouvée avec cette référence.'];
                    $this->d->addCards(array_merge([$r], array_slice((array) ($r['equivalents_rows'] ?? []), 0, 3)));
                    $o = $this->d->compact($r);
                    if (!empty($r['tecdoc'])) $o['ref_tecdoc'] = $r['tecdoc'];
                    $o['equivalents'] = array_map([$this->d, 'compact'], array_slice((array) ($r['equivalents_rows'] ?? []), 0, 5));
                    return $o;
                case 'my_orders':
                    if (!empty($a['number'])) { $o = $this->d->order($a['number']); return $o ?: ['error' => 'Commande introuvable pour votre compte.']; }
                    return ['commandes' => $this->d->orders(isset($a['limit']) ? $a['limit'] : 5)];
                case 'my_quotes':
                    return ['devis' => $this->d->quotes(isset($a['limit']) ? $a['limit'] : 5)];
                case 'my_account':
                    return $this->d->finance() ? $this->d->balance() : ['error' => "La situation financière n'est pas activée pour ce compte : contactez-nous."];
                case 'my_invoices':
                    return $this->d->finance() ? ['factures' => $this->d->invoices(!empty($a['unpaid_only']), isset($a['limit']) ? $a['limit'] : 8)] : ['error' => "Les factures ne sont pas activées pour ce compte : contactez-nous."];
                case 'my_delivery_notes':
                    return $this->d->finance() ? ['bons_de_livraison' => $this->d->deliveryNotes(isset($a['limit']) ? $a['limit'] : 6)] : ['error' => "Les bons de livraison ne sont pas activés pour ce compte : contactez-nous."];
            }
            return ['error' => 'Outil inconnu.'];
        } catch (\Throwable $e) {
            \Log::warning('[negobot-portail] outil ' . $name . ' : ' . $e->getMessage());
            return ['error' => 'Information momentanément indisponible.'];
        }
    }
}
