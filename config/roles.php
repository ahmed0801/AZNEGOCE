<?php

/**
 * Espace par rôle. Pour l'instant : « préparateur » (smartphone / PDA).
 *
 * - allow : noms de routes (jokers * permis) que le rôle a le droit d'utiliser.
 * - strict = false : on ne bloque rien, on écrit dans storage/logs/laravel.log chaque page hors liste
 *            ([role-scope]) pour ajuster la liste pendant une semaine d'usage réel.
 * - strict = true  : toute page hors liste est refusée (403). À activer avec PREPARATEUR_STRICT=true dans .env.
 */
return [
    'preparateur' => [
        'home'   => 'preparateur.home',
        'strict' => (bool) env('PREPARATEUR_STRICT', false),
        'allow'  => [
            'preparateur.*', 'negobot.*', 'equivalents.index', 'equivalents.search', 'equivalents.show', 'equivalents.counts', 'radar.index', 'radar.rebuild',
            // Achats : consulter / traiter les commandes fournisseurs et les réceptionner
            'purchases.*', 'purchase_docs.*', 'receptions.*',
            // Ventes : commandes à préparer et bons de livraison (préparation, pointage, expédition)
            'sales.list', 'sales.edit', 'sales.update', 'sales.validate', 'sales.search', 'sales.orders.search', 'sales.items.*',
            'sales.print_single', 'sales.print_singlesansref', 'sales.export_single',
            'delivery_notes.list', 'delivery_notes.edit', 'delivery_notes.update', 'delivery_notes.validate', 'delivery_notes.ship',
            'delivery_notes.shipping_note', 'delivery_notes.print_single', 'delivery_notes.export_single', 'delivery_note_lines.*',
            // Stock : inventaires, recherche d'articles, mouvements
            'inventories.*', 'items.search', 'items.searchforstock', 'items.stock.details',
            'stock.update', 'stock.movement.store', 'articles.index', 'articles.update.barcode',
            'logout', 'logout.admin', 'password.form', 'modify.password',
        ],
        // Entrées de menu gardées (chemins exacts ; « /x/* » = tout ce qui commence par /x/). Le reste du menu latéral est masqué.
        'menu' => ['/preparateur', '/purchases/list', '/receptions', '/sales', '/delivery_notes/list', '/inventaires', '/articles'],
    ],
];
