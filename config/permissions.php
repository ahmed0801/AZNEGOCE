<?php

/**
 * Autorisations de l'ERP — source unique pour la page /users, le middleware PermissionGuard et la commande
 * `php artisan permissions:apply-presets`.
 *
 * - groups    : les autorisations affichées par module (la clé doit exister dans la table `permissions`).
 * - presets   : autorisations proposées par défaut pour chaque rôle (bouton « Appliquer le profil du rôle »).
 *               « master » a TOUJOURS tous les droits (voir User::hasPermission), il n'a donc pas de profil.
 * - routes    : noms de routes (jokers * permis) → autorisation exigée. Seules les actions qui modifient
 *               des données sont listées ; les pages en lecture et les routes non listées restent libres.
 * - enforce   : false = « audit » : on n'empêche rien, on écrit [permission] dans storage/logs/laravel.log
 *               pour voir qui serait bloqué. true = refus (403). Activer avec PERMISSIONS_ENFORCE=true dans .env
 *               après avoir lancé `php artisan permissions:apply-presets`.
 *
 * La gestion des utilisateurs (/users) est réservée aux rôles admin et master, sans option : voir manage_roles.
 */
return [
    'enforce' => (bool) env('PERMISSIONS_ENFORCE', false),

    // rôles autorisés à gérer les comptes (page /users). Seul « master » peut créer ou modifier un master.
    'manage_roles' => ['admin', 'master'],

    'roles' => [
        'master'      => ['label' => 'Master',      'color' => 'dark',   'desc' => 'Accès total, gère aussi les administrateurs'],
        'admin'       => ['label' => 'Admin',       'color' => 'blue',   'desc' => 'Gère l\'ERP et les comptes, selon ses autorisations'],
        'vendeur'     => ['label' => 'Vendeur',     'color' => 'green',  'desc' => 'Ventes : devis, commandes, BL, factures'],
        'comptable'   => ['label' => 'Comptable',   'color' => 'amber',  'desc' => 'Règlements, comptabilité, tiers'],
        'preparateur' => ['label' => 'Préparateur', 'color' => 'purple', 'desc' => 'Préparation, réception, inventaires (mobile)'],
        'livreur'     => ['label' => 'Livreur',     'color' => 'gray',   'desc' => 'Tournées et livraisons'],
    ],

    'groups' => [
        ['key' => 'ventes', 'title' => 'Ventes', 'icon' => 'fa-shopping-cart', 'perms' => [
            ['key' => 'sell',           'label' => 'Vendre',                          'hint' => 'Créer devis, commandes, BL et factures de vente'],
            ['key' => 'edit_bl',        'label' => 'Modifier un BL',                  'hint' => 'Modifier un bon de livraison existant'],
            ['key' => 'delete_bl',      'label' => 'Supprimer un BL',                 'hint' => 'Annuler / supprimer un bon de livraison'],
            ['key' => 'correct_bl',     'label' => 'Corriger un BL non facturé',      'hint' => 'Corriger quantités et prix d\'un BL expédié non facturé (met à jour stock, commande vente et portail)'],
            ['key' => 'delete_invoice', 'label' => 'Supprimer des factures',          'hint' => 'Annuler une facture ou un avoir'],
            ['key' => 'view_sales',     'label' => 'Consulter le chiffre d’affaires', 'hint' => 'Voir les chiffres sur le tableau de bord'],
            ['key' => 'view_seller_ranking', 'label' => 'Voir le classement des vendeurs', 'hint' => 'Analytics : classement, top vendeurs et exports par vendeur'],

        ]],
        ['key' => 'achats', 'title' => 'Achats', 'icon' => 'fa-shopping-bag', 'perms' => [
            ['key' => 'buy',     'label' => 'Acheter',       'hint' => 'Créer commandes, projets, factures et retours d\'achat'],
            ['key' => 'receive', 'label' => 'Réceptionner',  'hint' => 'Créer, modifier ou annuler une réception'],
        ]],
        ['key' => 'compta', 'title' => 'Règlements & comptabilité', 'icon' => 'fa-coins', 'perms' => [
            ['key' => 'make_payments',        'label' => 'Faire des règlements',  'hint' => 'Encaisser, payer, virements, dépôts et retraits'],
            ['key' => 'edit_accounting_plan', 'label' => 'Éditer le plan comptable', 'hint' => 'Créer / modifier / supprimer les comptes généraux'],
            ['key' => 'accounting_check',     'label' => 'Contrôle des soldes',       'hint' => 'Page « Contrôle des soldes » : voir les écarts et appliquer une correction de solde'],
            ['key' => 'accounting_export',    'label' => 'Export comptable',          'hint' => 'Exporter les écritures (Excel, CSV, FEC) pour le comptable'],
            ['key' => 'accounting_vat',       'label' => 'Aide TVA',                  'hint' => 'Voir la TVA par taux et exporter le détail pour la déclaration'],
        ]],
        ['key' => 'stock', 'title' => 'Stock & articles', 'icon' => 'fa-boxes', 'perms' => [
            ['key' => 'adjust_stock',   'label' => 'Ajuster le stock',       'hint' => 'Mouvements de stock (ajustements manuels)'],
            ['key' => 'stock_integration', 'label' => 'Intégration de stock',  'hint' => 'Charger un stock depuis un fichier Excel, créer des articles, annuler une intégration'],
            ['key' => 'edit_article',   'label' => 'Modifier un article',    'hint' => 'Modifier la fiche article, importer des articles'],
            ['key' => 'delete_article', 'label' => 'Supprimer des articles', 'hint' => 'Supprimer définitivement un article'],
        ]],
        ['key' => 'tiers', 'title' => 'Clients & fournisseurs', 'icon' => 'fa-address-book', 'perms' => [
            ['key' => 'edit_client',     'label' => 'Modifier un client',      'hint' => 'Modifier la fiche et les véhicules d\'un client'],
            ['key' => 'delete_client',   'label' => 'Supprimer un client',     'hint' => ''],
            ['key' => 'edit_supplier',   'label' => 'Modifier un fournisseur', 'hint' => ''],
            ['key' => 'delete_supplier', 'label' => 'Supprimer un fournisseur', 'hint' => ''],
        ]],
        ['key' => 'equipe', 'title' => 'Espace équipe', 'icon' => 'fa-folder-open', 'perms' => [
            ['key' => 'team_space',        'label' => 'Accéder à l\'espace équipe', 'hint' => 'Voir et ajouter documents, liens et notes'],
            ['key' => 'team_space_manage', 'label' => 'Modérer l\'espace équipe',  'hint' => 'Épingler, supprimer les documents des autres, supprimer des dossiers, régler la suppression automatique'],
            ['key' => 'team_payroll',      'label' => 'Gérer les bulletins de salaire', 'hint' => 'Déposer et supprimer les bulletins de chaque salarié, voir ceux de tout le monde'],
        ]],
        ['key' => 'param', 'title' => 'Paramètres', 'icon' => 'fa-cogs', 'perms' => [
            ['key' => 'edit_settings',        'label' => 'Éditer les paramètres',      'hint' => 'Société, magasins, familles, marques, modes de paiement, paramètres d\'achat…'],
            ['key' => 'edit_discount_groups', 'label' => 'Éditer les groupes remises', 'hint' => 'Groupes de remise et règles de remise'],
            ['key' => 'discount_rules',       'label' => 'Règles de remise',           'hint' => 'Ouvrir la page des règles de remise (simulateur inclus) ; les modifier demande aussi « Éditer les groupes remises »'],
        ]],
    ],

    // À la création d'un compte (et bouton « Profil du rôle »), TOUTES les cases sont cochées pour chaque rôle ;
    // celui qui crée le compte décoche ce qui ne doit pas être permis.
    'presets' => 'all',

    // Jamais cochées automatiquement par « Profil du rôle » / à la création d'un compte (à cocher à la main, compte par compte).
    'never_preset' => ['team_payroll'],

    // Profils prudents par rôle : utilisés UNIQUEMENT par `php artisan permissions:apply-presets` pour compléter les
    // comptes existants (jamais « tout donner » d'un coup à des comptes déjà en place). Modifiables ici.
    'safe_presets' => [
        'admin'       => ['sell', 'buy', 'receive', 'edit_bl', 'make_payments', 'adjust_stock', 'stock_integration', 'view_sales', 'edit_client', 'edit_supplier',
                          'edit_article', 'edit_settings', 'edit_discount_groups', 'discount_rules', 'edit_accounting_plan', 'accounting_check', 'accounting_export', 'accounting_vat', 'team_space', 'team_space_manage'],
        'vendeur'     => ['sell', 'buy', 'edit_bl', 'make_payments', 'adjust_stock', 'stock_integration', 'view_sales', 'edit_client', 'team_space'],
        'comptable'   => ['make_payments', 'view_sales', 'edit_client', 'edit_supplier', 'edit_article', 'edit_accounting_plan', 'edit_discount_groups', 'discount_rules', 'accounting_check', 'accounting_export', 'accounting_vat', 'team_space'],
        'preparateur' => ['receive', 'adjust_stock', 'stock_integration', 'edit_article', 'edit_bl', 'team_space'],
        'livreur'     => [],
    ],

    // Actions protégées : route (jokers *) => autorisation exigée.
    'routes' => [
        // Ventes
        'sell' => ['sales.store', 'sales.destroy', 'sales.devis.destroy', 'sales.generate', 'sales.quotes.store', 'sales.quotes.convert', 'devis.store',
                   'sales.delivery.store', 'sales.delivery.store_and_invoice', 'salesinvoices.store_*', 'salesnotes.store_*','sales.group.*'],
        'edit_bl'   => ['delivery_notes.update'],
        'delete_bl' => ['delivery_notes.cancel'],
        'correct_bl' => ['delivery_notes.correct.*'],
        'delete_invoice' => ['invoices.cancel', 'notes.cancel'],
        // Achats
        'buy' => ['purchases.store', 'purchase_docs.store', 'purchase_docs.import', 'purchase_docs.apply_prices', 'purchaseprojects.store',
                  'purchaseprojects.update', 'purchaseprojects.convert', 'purchaseprojects.import', 'purchases.return.store', 'invoices.store',
                  'invoices.legacy_store'],
        'receive' => ['receptions.store', 'receptions.update', 'receptions.cancel'],
        // Règlements & compta
        'make_payments' => ['salesinvoices.make_payment', 'salesinvoices.markAsPaid', 'purchaseinvoices.make_payment', 'purchaseinvoices.markAsPaid',
                            'notes.make_payment', 'salesnotes.make_payment', 'payments.deposit', 'payments.withdraw', 'payments.transfer',
                            'payments.cancel', 'payments.cancel_transfer'],
        'edit_accounting_plan' => ['generalaccounts.store', 'generalaccounts.update', 'generalaccounts.destroy'],
        // Stock & articles
        'adjust_stock'   => ['stock.update', 'stock.movement.store'],
        'stock_integration' => ['stock_integration.apply', 'stock_integration.cancel'],
        'edit_article'   => ['items.update', 'articles.import', 'articles.import.preview'],
        'delete_article' => ['items.destroy'],
        // Tiers
        'edit_client'     => ['customer.update', 'customer.vehicle.store', 'customers.import', 'customers.import.preview'],
        'delete_client'   => ['customer.destroy', 'customer.vehicle.destroy'],
        'edit_supplier'   => ['supplier.update'],
        'delete_supplier' => ['supplier.destroy'],
        // Paramètres
        'edit_settings' => ['purchase-settings.store', 'company_information.store', 'souche.store', 'souche.update', 'souche.destroy',
                            'magasin.store', 'magasin.update', 'magasin.destroy', 'paymentmode.store', 'paymentmode.update', 'paymentmode.destroy',
                            'paymentterm.store', 'paymentterm.update', 'paymentterm.destroy', 'unit.store', 'unit.update', 'unit.destroy',
                            'brand.store', 'brand.update', 'brand.destroy', 'category.store', 'category.update', 'category.destroy',
                            'subcategory.store', 'subcategory.update', 'subcategory.destroy', 'grouptva.store', 'grouptva.update', 'grouptva.destroy', 'modules.settings.save'],
        'edit_discount_groups' => ['groupremise.store', 'groupremise.update', 'groupremise.destroy', 'discount_rules.store', 'discount_rules.update',
                                   'discount_rules.destroy', 'discount_rules.toggle'],
    ],
];
