<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Liste des Factures de Vente</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- jQuery + Bootstrap JS (v4) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Fonts and icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .table { width: 100%; margin-bottom: 0; }
        .table th, .table td { text-align: center; vertical-align: middle; }
        .table-striped tbody tr:nth-child(odd) { background-color: #f2f2f2; }
        .btn-sm { padding: 0.2rem 0.5rem; font-size: 0.75rem; }
        .text-muted { font-size: 0.85rem; }
        .text-center { text-align: center; }
        .card { border-radius: 12px; background: linear-gradient(135deg, #ffffff, #f8f9fa); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .card h3 { font-size: 1.8rem; color: #007bff; margin-bottom: 1rem; font-weight: 700; }
        .card h6 { font-size: 1rem; color: #6c757d; }
        .card-body { padding: 2rem; }
        .card .text-info { color: #17a2b8 !important; }
        .btn-primary { font-size: 1.1rem; padding: 1rem 1.5rem; border-radius: 8px; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #0056b3; box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3); }
        .form-select-sm { width: auto; display: inline-block; }
        .badge { font-size: 0.85rem; }
        .filter-box { border: 1px solid #dcdcdc; border-radius: 6px; padding: 6px 8px !important; background: #f2f1f1ff; }
        .bg-gradient-primary { background: linear-gradient(135deg, #007bff, #6610f2) !important; }
        .modal-content { border-radius: 15px; overflow: hidden; }
        .card.shadow-sm { transition: transform 0.2s; }






        /* ===== En-tête liste : boutons + filtres ===== */
.lh-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
.lh-title{margin:0;font-weight:700;display:flex;align-items:center;gap:.5rem}
.lh-btns{display:flex;flex-wrap:wrap;gap:.5rem}
.lh-btns .btn,.lh-filters .btn{height:38px;display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:0 1rem;font-size:.88rem;font-weight:600;border-radius:8px;white-space:nowrap;margin:0}
.lh-filters{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:1rem}
.lh-filters .lh-field{flex:1 1 150px;min-width:130px;position:relative}
.lh-filters .lh-field.lh-wide{flex:2 1 220px}
.lh-filters .lh-field.lh-narrow{flex:0 1 130px;min-width:120px}
.lh-filters .lh-field i.lh-ico{position:absolute;left:.8rem;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:.8rem;pointer-events:none}
.lh-filters .lh-field i.lh-ico + input{padding-left:2.1rem}
.lh-filters .form-control,.lh-filters .form-select{height:38px;border-radius:8px;font-size:.88rem}
.lh-filters .lh-dates{display:flex;align-items:center;gap:.4rem;flex:1 1 280px}
.lh-filters .lh-dates span{color:#6b7280;font-size:.8rem;white-space:nowrap}
.lh-filters .lh-spacer{flex:1 1 auto}
.lh-filters .select2-container{width:100%!important}
.lh-filters .select2-container--default .select2-selection--single{height:38px!important;min-height:38px!important;border-radius:8px!important;display:flex;align-items:center;font-size:.88rem!important;padding:0 .4rem!important}
.lh-filters .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:36px!important}
.lh-filters .select2-container--default .select2-selection--single .select2-selection__arrow{height:36px!important}
        .azv-bl-many{cursor:pointer;font-weight:700;color:#1e40af;background:#eff6ff;border-color:#bfdbfe}
    .azv-bl-many:hover{background:#dbeafe}
    .azv-bl-car{font-size:.65rem;transition:transform .15s}.azv-bl-many.azv-open .azv-bl-car{transform:rotate(180deg)}
    .azv-bl-pop{display:none;flex-basis:100%;flex-wrap:wrap;gap:6px;max-height:112px;overflow:auto;padding:8px 10px;margin-top:2px;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px}
    .azv-bl-pop .azv-bl{font-size:.72rem}
</style>
</head>
<body>
    <div class="wrapper">
       <!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="/" class="logo">
                <img src="{{ asset('assets/img/logop.png') }}" alt="navbar brand" class="navbar-brand" height="70" />
            </a>
            <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
            </div>
        </div>
    </div>
    <div class="sidebar-wrapper scrollbar scrollbar-inner">
        <div class="sidebar-content">
            <ul class="nav nav-secondary">
                <li class="nav-item"><a href="/dashboard"><i class="fas fa-home"></i><p>Dashboard</p></a></li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#ventes" aria-expanded="false"><i class="fas fa-shopping-cart"></i><p>Ventes</p><span class="caret"></span></a>
                    <div class="collapse" id="ventes">
                        <ul class="nav nav-collapse">
                            <li><a href="/sales/delivery/create"><span class="sub-item">Nouvelle Commande</span></a></li>
                            <li><a href="/devislist"><span class="sub-item">Devis</span></a></li>
                            <li><a href="/sales"><span class="sub-item">Commandes Ventes</span></a></li>
                            <li><a href="/delivery_notes/list"><span class="sub-item">Bons de Livraison</span></a></li>
                            <li><a href="/delivery_notes/returns/list"><span class="sub-item">Retours Vente</span></a></li>
                            <li><a href="/salesinvoices"><span class="sub-item">Factures</span></a></li>
                            <li><a href="/salesnotes/list"><span class="sub-item">Avoirs</span></a></li>
                            <li><a href="{{ route('sales.stats') }}"><span class="sub-item">Statistiques ventes</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#achats" aria-expanded="false"><i class="fas fa-shopping-bag"></i><p>Achats</p><span class="caret"></span></a>
                    <div class="collapse" id="achats">
                        <ul class="nav nav-collapse">
                            <li><a href="{{ route('purchase_docs.create') }}"><span class="sub-item"></i> Nouveau document</span></a></li>
<li><a href="{{ route('purchaseprojects.list') }}"><span class="sub-item">Projets d’Achat</span></a></li>
<li><a href="{{ route('purchases.list') }}"><span class="sub-item">Commandes</span></a></li>
<li><a href="{{ route('receptions.index') }}"><span class="sub-item">Réceptions</span></a></li>
<li><a href="{{ route('invoices.list') }}"><span class="sub-item">Factures</span></a></li>
<li><a href="{{ route('returns.list') }}"><span class="sub-item">Retours</span></a></li>
<li><a href="{{ route('notes.list') }}"><span class="sub-item">Avoirs</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#compta" aria-expanded="false"><i class="fas fa-balance-scale"></i><p>Comptabilité</p><span class="caret"></span></a>
                    <div class="collapse" id="compta">
                        <ul class="nav nav-collapse">
                            <li><a href="{{ route('generalaccounts.index') }}"><span class="sub-item">Plan Comptable</span></a></li>
                            <li><a href="{{ route('payments.index') }}"><span class="sub-item">Règlements</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#stock" aria-expanded="false"><i class="fas fa-warehouse"></i><p>Stock</p><span class="caret"></span></a>
                    <div class="collapse" id="stock">
                        <ul class="nav nav-collapse">
                            <li><a href="/receptions"><span class="sub-item">Réceptions</span></a></li>
                            <li><a href="/articles"><span class="sub-item">Articles</span></a></li>
                            <li><a href="/planification-tournee"><span class="sub-item">Suivi Livraisons</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#referentiel" aria-expanded="false"><i class="fas fa-users"></i><p>Référentiel</p><span class="caret"></span></a>
                    <div class="collapse" id="referentiel">
                        <ul class="nav nav-collapse">
                            <li><a href="/customers"><span class="sub-item">Clients</span></a></li>
                            <li><a href="/suppliers"><span class="sub-item">Fournisseurs</span></a></li>
                        </ul>
                    </div>
                </li>
                @include('partials.portal_orders_menu')
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#parametres" aria-expanded="false"><i class="fas fa-cogs"></i><p>Paramètres</p><span class="caret"></span></a>
                    <div class="collapse" id="parametres">
                        <ul class="nav nav-collapse">
                            <li><a href="/setting"><span class="sub-item">Configuration</span></a></li>
                            <li><a href="{{ route('admin.golda.index') }}"><span class="sub-item">Import GOLDA</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#outils" aria-expanded="false"><i class="fab fa-skyatlas"></i><p>Outils</p><span class="caret"></span></a>
                    <div class="collapse" id="outils">
                        <ul class="nav nav-collapse">
                            <li><a href="/analytics"><span class="sub-item">Analytics</span></a></li>
                            <li><a href="/tecdoc"><span class="sub-item">TecDoc</span></a></li>
                            <li><a href="/voice"><span class="sub-item">NEGOBOT</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item"><a href="/contact"><i class="fas fa-headset"></i><p>Assistance</p></a></li>
                <li class="nav-item">
                    <a href="{{ route('logout.admin') }}" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i><p>Déconnexion</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout.admin') }}" method="POST" style="display: none;">@csrf</form>
                </li>
            </ul>
        </div>
    </div>
</div>

        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="/" class="logo"><img src="{{ asset('assets/img/logop.png') }}" alt="navbar brand" class="navbar-brand" height="20" /></a>
                        <div class="nav-toggle">
                            <button class="btn btn-toggle toggle-sidebar"><i class="gg-menu-right"></i></button>
                            <button class="btn btn-toggle sidenav-toggler"><i class="gg-menu-left"></i></button>
                        </div>
                        <button class="topbar-toggler more"><i class="gg-more-vertical-alt"></i></button>
                    </div>
                </div>
                <nav class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom">
    <div class="container-fluid">
        <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
            
           <!-- BOUTON CONSULTER LA TOURNÉE -->
<li class="nav-item me-3">
    <a href="https://tournee.destockpa.fr/planning?site_id={{ config('services.tournee.site_id', 1) }}"
       target="_blank"
       class="btn btn-primary btn-round d-flex align-items-center gap-2 shadow-sm"
       style="font-weight: 600; padding: 8px 18px; font-size: 1rem;">
        <i class="fas fa-truck-loading"></i>
        <span>Suivi Tournée</span>
    </a>
</li>



<li class="nav-item me-2">
    <button type="button"
            class="btn btn-warning btn-round d-flex align-items-center gap-2 shadow-sm"
            style="font-weight:600; padding:8px 16px; font-size:0.95rem;"
            onclick="window.openStockModal()">
        <i class="fas fa-box"></i>
        <span>+ Stock Tournée</span>
    </button>
</li>



            <li class="nav-item topbar-icon dropdown hidden-caret">
                <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false"><i class="fas fa-layer-group"></i></a>
                <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header"><span class="title mb-1">Actions Rapides</span></div>
                    <div class="quick-actions-scroll scrollbar-outer">
                        <div class="quick-actions-items">
                            <div class="row m-0">
                                <a class="col-6 col-md-4 p-0" href="/articles"><div class="quick-actions-item"><div class="avatar-item bg-success rounded-circle"><i class="fas fa-sitemap"></i></div><span class="text">Articles</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/customers"><div class="quick-actions-item"><div class="avatar-item bg-primary rounded-circle"><i class="fas fa-users"></i></div><span class="text">Clients</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/suppliers"><div class="quick-actions-item"><div class="avatar-item bg-secondary rounded-circle"><i class="fas fa-user-tag"></i></div><span class="text">Fournisseurs</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/delivery_notes/list"><div class="quick-actions-item"><div class="avatar-item bg-danger rounded-circle"><i class="fa fa-cart-plus"></i></div><span class="text">Commandes Ventes</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/salesinvoices"><div class="quick-actions-item"><div class="avatar-item bg-warning rounded-circle"><i class="fas fa-file-invoice-dollar"></i></div><span class="text">Factures Ventes</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/generalaccounts"><div class="quick-actions-item"><div class="avatar-item bg-info rounded-circle"><i class="fas fa-money-check-alt"></i></div><span class="text">Plan Comptable</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/purchases/list"><div class="quick-actions-item"><div class="avatar-item bg-success rounded-circle"><i class="fa fa-cart-plus"></i></div><span class="text">Commandes Achats</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/invoices"><div class="quick-actions-item"><div class="avatar-item bg-primary rounded-circle"><i class="fas fa-file-invoice-dollar"></i></div><span class="text">Factures Achats</span></div></a>
                                <a class="col-6 col-md-4 p-0" href="/paymentlist"><div class="quick-actions-item"><div class="avatar-item bg-secondary rounded-circle"><i class="fas fa-credit-card"></i></div><span class="text">Paiements</span></div></a>
                            </div>
                        </div>
                    </div>
                </div>
            </li>

            <!-- Le reste de ton code (profil utilisateur) reste identique -->
            <li class="nav-item topbar-user dropdown hidden-caret">
                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                    <div class="avatar-sm"><img src="{{ asset('assets/img/avatar.png') }}" alt="..." class="avatar-img rounded-circle" /></div>
                    <span class="profile-username"><span class="fw-bold">{{ Auth::user()->name }}</span></span>
                </a>
                <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                        <li>
                            <div class="user-box">
                                <div class="avatar-lg"><img src="{{ asset('assets/img/avatar.png') }}" alt="image profile" class="avatar-img rounded" /></div>
                                <div class="u-text">
                                    <h4>{{ Auth::user()->name }}</h4>
                                    <p class="text-muted">{{ Auth::user()->email }}</p>
                                    <a href="/setting" class="btn btn-xs btn-secondary btn-sm">Paramétres</a>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="dropdown-divider"></div>
                            <form action="{{ route('logout.admin') }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" class="dropdown-item">Déconnexion</button>
                            </form>
                        </li>
                    </div>
                </ul>
            </li>
        </ul>
    </div>
</nav>
            </div>

            <div class="container">
                <div class="page-inner">
                    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

                    <!-- <div class="container mt-4"> -->
                       
                    

                    <div class="lh-bar">
    <h4 class="lh-title"><i class="fas fa-file-invoice-dollar text-primary"></i> Factures de vente</h4>
    <div class="lh-btns">

    <a href="{{ route('sales.delivery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Nouvelle commande
        </a>

        <a href="{{ route('salesinvoices.create_grouped') }}" class="btn btn-outline-primary"
           title="Collecte tous les BL et retours non facturés d'un client pour générer une seule facture groupée">
            <i class="fas fa-layer-group"></i> Facture groupée
        </a>
        
        <a href="/salesnotes/create" class="btn btn-outline-danger">
            <i class="fas fa-plus-circle"></i> Nouvel avoir
        </a>

                <a href="{{ route('delivery_notes.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-truck"></i> Bons de livraison
        </a>


        <a href="{{ route('sales.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i> Commandes vente
        </a>

        <a href="/devislist" class="btn btn-outline-secondary">
            <i class="fas fa-file-alt"></i> Devis
        </a>

        <!-- <a href="{{ route('delivery_notes.returns.free.create') }}" class="btn btn-outline-danger">
            <i class="fas fa-undo-alt"></i> Retour libre
        </a> -->
    </div>
</div>
<hr>
<form method="GET" action="{{ route('salesinvoices.index') }}" class="lh-filters">
    <div class="lh-field lh-wide">
        <select name="customer_id" class="form-select select2-filter">
            <option value="">Clients (Tous)</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <i class="fas fa-hashtag lh-ico"></i>
        <input type="text" name="numdoc" class="form-control" placeholder="N° facture" value="{{ request('numdoc') }}">
    </div>

    <div class="lh-field">
        <select name="vendeur" class="form-select select2-filter">
            <option value="">Vendeurs (Tous)</option>
            @foreach($vendeurs as $v)
                <option value="{{ $v }}" {{ request('vendeur') == $v ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field">
        <i class="fas fa-car lh-ico"></i>
        <input type="text" name="search_vehicle" class="form-control" placeholder="Immat / marque…" value="{{ request('search_vehicle') }}">
    </div>

    <div class="lh-field">
        <i class="fas fa-box lh-ico"></i>
        <input type="text" name="search_article" class="form-control" placeholder="Réf ou description article" value="{{ request('search_article') }}">
    </div>

    <div class="lh-field lh-narrow">
        <select name="status" class="form-select select2-filter">
            <option value="">Statut (Tous)</option>
            <option value="brouillon" {{ request('status') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
            <option value="validée" {{ request('status') == 'validée' ? 'selected' : '' }}>Validée</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="paid" class="form-select select2-filter">
            <option value="">Paiement (Tous)</option>
            <option value="1" {{ request('paid') == '1' ? 'selected' : '' }}>Payé</option>
            <option value="0" {{ request('paid') == '0' ? 'selected' : '' }}>Non payé</option>
        </select>
    </div>

    <div class="lh-dates">
        <span>Du</span>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        <span>au</span>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>

    <button id="btnFilter" type="submit" name="action" value="filter" class="btn btn-primary">
        <i class="fas fa-filter"></i> Filtrer (F8)
    </button>
    <a id="btnReset" href="{{ route('salesinvoices.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-undo"></i> Réinitialiser (F9)
    </a>
    <span class="lh-spacer"></span>
    <button type="submit" name="action" value="export" formaction="{{ route('salesinvoices.export') }}" class="btn btn-outline-success">
        <i class="fas fa-file-excel"></i> Excel
    </button>
    <a href="{{ route('salesinvoices.export.comptable', request()->query()) }}" class="btn btn-outline-success">
        <i class="fas fa-file-invoice"></i> Export comptable
    </a>
</form>



                        <!-- </div> -->


@php
    $qToday = now()->format('Y-m-d');
    $qKeep = request()->except(['page', 'status', 'paid', 'date_from', 'date_to', 'action']);
    $qOn = function ($f) use ($qToday) {
        $df = request('date_from'); $dt = request('date_to'); $st = request('status'); $pd = request('paid');
        switch ($f) {
            case 'today': return $df === $qToday && $dt === $qToday && !$st && $pd === null;
            case 'unpaid': return $st === 'validée' && $pd === '0' && !$df && !$dt;
            case 'draft': return $st === 'brouillon' && !$df && !$dt && $pd === null;
            default: return !$st && ($pd === null || $pd === '') && !$df && !$dt;
        }
    };
@endphp
<div class="azv-quick">
    <a class="azv-q-a {{ $qOn('all') ? 'on' : '' }}" href="{{ route('salesinvoices.index', $qKeep) }}"><i class="fas fa-list"></i> Toutes</a>
    <a class="azv-q-a {{ $qOn('today') ? 'on' : '' }}" href="{{ route('salesinvoices.index', array_merge($qKeep, ['date_from' => $qToday, 'date_to' => $qToday])) }}"><i class="fas fa-sun"></i> Aujourd'hui</a>
    <a class="azv-q-a {{ $qOn('unpaid') ? 'on' : '' }}" href="{{ route('salesinvoices.index', array_merge($qKeep, ['status' => 'validée', 'paid' => '0'])) }}"><i class="fas fa-hourglass-half"></i> À encaisser</a>
    <a class="azv-q-a {{ $qOn('draft') ? 'on' : '' }}" href="{{ route('salesinvoices.index', array_merge($qKeep, ['status' => 'brouillon'])) }}"><i class="fas fa-pen"></i> Brouillons</a>
</div>
@if($invoices->count() === 0)
    <div class="azv-load" style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px"><i class="fas fa-search" style="font-size:1.6rem;margin-bottom:8px"></i><div><b>Aucune facture ne correspond.</b></div><div class="azv-muted">Modifiez les filtres ou cliquez sur « Réinitialiser ».</div></div>
@endif

                        <div class="d-flex justify-content-center mt-3">
                            {{ $invoices->appends(request()->query())->links() }}
                        </div>

                        @foreach ($invoices as $invoice)
                            @php
                                $isDraft = $invoice->status === 'brouillon';
                                $isPaid = (bool) $invoice->paid;
                                $rest = round((float) $invoice->getRemainingBalanceAttribute(), 2);
                                $nbPay = $invoice->payments->count();
                                $due = $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date) : null;
                                $isLate = !$isDraft && !$isPaid && $rest > 0.009 && $due && $due->lt(\Carbon\Carbon::today());
                                $lateDays = $isLate ? $due->diffInDays(\Carbon\Carbon::today()) : 0;
                                $accent = $isDraft ? '#94a3b8' : ($isPaid ? '#16a34a' : ($isLate ? '#dc2626' : '#f59e0b'));
                                $dnList = $invoice->deliveryNotes;
                                $vendeurDoc = optional($dnList->first())->vendeur;
                                $veh = $invoice->vehicle;
                            @endphp
                            <div class="card mb-3 azv-card" id="azv-card-{{ $invoice->id }}" style="border-left:4px solid {{ $accent }}">
                                <div class="azv-head">
                                    <div class="azv-info">
                                        <div class="azv-line1">
                                            <span class="azv-num">{{ $invoice->numdoc }}</span>
                                            <span class="azv-cust">{{ $invoice->customer->name ?? 'N/A' }}</span>
                                            <span class="azv-muted">{{ $invoice->numclient ?? '' }}</span>
                                            <span class="azv-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}@if($invoice->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $invoice->created_at->format('H:i') }}</span>@endif</span>
                                        </div>
                                        <div class="azv-chips">
                                            @if($isDraft)<span class="azv-chip azv-gray">Brouillon</span>@else<span class="azv-chip azv-green">Validée</span>@endif
                                            @if(!$isDraft)
                                                @if($isPaid)<span class="azv-chip azv-green"><i class="fas fa-check-circle"></i> Payée</span>
                                                @elseif($nbPay > 0)<span class="azv-chip azv-amber"><i class="fas fa-coins"></i> Paiement partiel · reste {{ number_format($rest, 2, ',', ' ') }} €</span>
                                                @else<span class="azv-chip azv-red"><i class="fas fa-hourglass-half"></i> Non payée · {{ number_format($rest, 2, ',', ' ') }} €</span>@endif
                                                @if($isLate)<span class="azv-chip azv-late"><i class="fas fa-exclamation-triangle"></i> En retard de {{ $lateDays }} j</span>
                                                @elseif(!$isPaid && $due && $due->ne(\Carbon\Carbon::parse($invoice->invoice_date)))<span class="azv-chip azv-outline"><i class="far fa-calendar-times"></i> Échéance {{ $due->format('d/m/Y') }}</span>@endif
                                            @endif
                                            @foreach ($invoice->creditNotes as $credit)<a href="/salesnotes/list" class="azv-chip azv-red" style="text-decoration:none" title="Avoir lié"><i class="fas fa-undo"></i> Avoir {{ $credit->numdoc }}</a>@endforeach
                                            @if($dnList->count() > 3)
                                                <button type="button" class="azv-bl azv-bl-many" title="{{ $dnList->first()->numdoc }} … {{ $dnList->last()->numdoc }}" onclick="var p=this.nextElementSibling,o=p.style.display==='flex';p.style.display=o?'none':'flex';this.classList.toggle('azv-open',!o)"><i class="fas fa-truck-loading"></i> {{ $dnList->count() }} bons de livraison <i class="fas fa-chevron-down azv-bl-car"></i></button>
                                                <div class="azv-bl-pop">@foreach($dnList as $dn)<span class="azv-bl"><a class="azv-bl-n" href="{{ route('delivery_notes.print_single', $dn->id) }}" target="_blank" title="Imprimer le BL">{{ $dn->numdoc }}</a></span>@endforeach</div>
                                            @else
                                                @foreach($dnList as $dn)<span class="azv-bl"><i class="fas fa-truck-loading"></i> <a class="azv-bl-n" href="{{ route('delivery_notes.print_single', $dn->id) }}" target="_blank" title="Imprimer le BL">{{ $dn->numdoc }}</a></span>@endforeach
                                            @endif
                                            @if($veh && ($veh->license_plate || $veh->brand_name))<span class="azv-veh" title="Véhicule lié à la facture"><i class="fas fa-car-side"></i> {{ trim($veh->license_plate) }}@if(trim($veh->brand_name . ' ' . $veh->model_name) !== '' && strcasecmp(trim($veh->brand_name . ' ' . $veh->model_name), trim($veh->license_plate)) !== 0) <span class="azv-veh-m">· {{ trim($veh->brand_name . ' ' . $veh->model_name) }}</span> @endif</span> @endif
                                            @if($vendeurDoc)<span class="azv-chip azv-outline"><i class="fas fa-user-tie"></i> {{ $vendeurDoc }}</span>@endif
                                            @if($invoice->type)<span class="azv-chip azv-outline">{{ ucfirst($invoice->type) }}</span>@endif
                                        </div>
                                    </div>

                                    <div class="azv-accent-wrap">
                                        <div class="azv-total"><small>Total TTC</small><b>{{ number_format($invoice->total_ttc, 2, ',', ' ') }} €</b></div>
                                        <div class="azv-actions">
                                            @if($isDraft)
                                                <a class="azv-btn azv-primary" href="{{ route('salesinvoices.edit', $invoice->id) }}"><i class="fas fa-edit"></i> Modifier / valider</a>
                                            @elseif(!$isPaid)
                                                <button type="button" class="azv-btn azv-cash" data-azv-pay="{{ $invoice->id }}" data-numdoc="{{ $invoice->numdoc }}" data-customer="{{ $invoice->customer->name ?? '' }}" data-total="{{ number_format($invoice->total_ttc, 2, '.', '') }}" data-rest="{{ number_format(abs($rest), 2, '.', '') }}"><i class="fas fa-money-bill-wave"></i> Encaisser</button>
                                            @endif
                                            <a class="azv-btn {{ (!$isDraft && $isPaid) ? 'azv-primary' : 'azv-icon' }}" href="{{ route('salesinvoices.print', $invoice->id) }}" target="_blank" title="Imprimer la facture (PDF)"><i class="fas fa-print"></i>{!! (!$isDraft && $isPaid) ? ' Imprimer' : '' !!}</a>
                                            <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $invoice->id }})"><i class="fas fa-list"></i> Détails</button>
                                            <div class="azv-dd">
                                                <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                                <div class="azv-menu azv-menu-right">
                                                    <a href="{{ route('salesinvoices.print', $invoice->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Facture PDF</a>
                                                    @if(!$isDraft)
                                                        <a href="{{ route('salesinvoices.printduplicata', $invoice->id) }}" target="_blank"><i class="fas fa-copy"></i> Duplicata</a>
                                                        <a href="{{ route('salesinvoices.printsansref', $invoice->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Sans référence</a>
                                                        <a href="{{ route('salesinvoices.printsansrem', $invoice->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Sans remise</a>
                                                        <a href="{{ route('salesinvoices.printsans2', $invoice->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Sans référence ni remise</a>
                                                    @endif
                                                    <a href="{{ route('salesinvoices.export_single', $invoice->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                                    <div class="azv-sep"></div>
                                                    <a href="#" data-toggle="modal" data-target="#sendEmailModal{{ $invoice->id }}"><i class="fas fa-envelope"></i> Envoyer par mail</a>
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#orderReadyModal-{{ $invoice->id }}"><i class="fas fa-bell"></i> Prévenir le client : commande prête</a>
                                                </div>
                                            </div>
                                            <div class="azv-dd">
                                                <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                                <div class="azv-menu azv-menu-right">
                                                    @if($isDraft)<a href="{{ route('salesinvoices.edit', $invoice->id) }}"><i class="fas fa-edit"></i> Modifier la facture</a>@endif
                                                    @foreach($dnList as $dn)<a href="{{ route('delivery_notes.edit', $dn->id) }}"><i class="fas fa-truck-loading"></i> Voir le BL {{ $dn->numdoc }}</a>@endforeach
                                                    <a href="#" data-bs-toggle="modal" data-bs-target="#smartViewModal{{ $invoice->id }}"><i class="fas fa-brain"></i> Smart View (marges)</a>
                                                    <a href="{{ config('services.tournee.url', 'http://127.0.0.1:8001') }}/suivi/{{ $invoice->numdoc }}" target="_blank"><i class="fas fa-route"></i> Suivi tournée</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Smart View Modal --}}
                                <div class="modal fade" id="smartViewModal{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-centered">
                                        <div class="modal-content border-0 shadow-lg">
                                            <div class="modal-header bg-gradient-primary text-white">
                                                <h5 class="modal-title"><i class="fas fa-brain me-2"></i> Smart View – Facture {{ $invoice->numdoc }}</h5>
                                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body p-4">
                                                @php
                                                    $blLines = collect();
                                                    if ($invoice->deliveryNotes->isNotEmpty()) {
                                                        foreach ($invoice->deliveryNotes as $dn) { $blLines = $blLines->merge($dn->lines); }
                                                    } else { $blLines = $invoice->lines; }
                                                    $totalCostNet = 0; $totalSaleNet = 0; $hasPurchaseData = false;
                                                    foreach ($blLines as $line) {
                                                        $qty = $line->delivered_quantity ?? $line->quantity ?? 1;
                                                        $saleNet = $qty * ($line->unit_price_ht ?? 0) * (1 - ($line->remise ?? 0) / 100);
                                                        $totalSaleNet += $saleNet;
                                                        if (isset($line->unit_coast) && $line->unit_coast > 0) {
                                                            $costNet = $qty * $line->unit_coast * (1 - ($line->discount_coast ?? 0) / 100);
                                                            $totalCostNet += $costNet; $hasPurchaseData = true;
                                                        }
                                                    }
                                                    $netMargin = $totalSaleNet - $totalCostNet;
                                                    $marginRate = $totalCostNet > 0 ? round(($netMargin / $totalCostNet) * 100, 1) : ($hasPurchaseData ? 0 : null);
                                                    $colorClass = $marginRate >= 40 ? 'text-success' : ($marginRate >= 20 ? 'text-warning' : 'text-danger');
                                                @endphp
                                                <div class="row text-center mb-4">
                                                    <div class="col-md-3"><div class="card border-0 shadow-sm bg-light h-100"><div class="card-body py-3"><i class="fas fa-receipt fa-2x text-primary mb-2"></i><h6>CA TTC</h6><h4 class="text-primary fw-bold">{{ number_format($invoice->total_ttc, 2, ',', ' ') }} €</h4></div></div></div>
                                                    <div class="col-md-3"><div class="card border-0 shadow-sm bg-light h-100"><div class="card-body py-3"><i class="fas fa-shopping-cart fa-2x text-warning mb-2"></i><h6>Coût d'achat net</h6><h4 class="text-warning fw-bold">@if($hasPurchaseData){{ number_format($totalCostNet, 2, ',', ' ') }} €@else<span class="text-muted fs-6">Non renseigné</span>@endif</h4></div></div></div>
                                                    <div class="col-md-3"><div class="card border-0 shadow-sm bg-light h-100"><div class="card-body py-3"><i class="fas fa-chart-line fa-2x text-success mb-2"></i><h6>Marge nette</h6><h4 class="text-success fw-bold">@if($hasPurchaseData){{ number_format($netMargin, 2, ',', ' ') }} €@else<span class="text-muted fs-6">Non calculable</span>@endif</h4></div></div></div>
                                                    <div class="col-md-3"><div class="card border-0 shadow-sm bg-light h-100"><div class="card-body py-3"><i class="fas fa-percentage fa-2x text-info mb-2"></i><h6>Taux marge</h6><h4 class="fw-bold {{ $colorClass }}">@if($hasPurchaseData){{ $marginRate }}%@else<span class="text-muted fs-6">—</span>@endif</h4></div></div></div>
                                                </div>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-hover align-middle">
                                                        <thead class="table-light text-center">
                                                            <tr><th>Article</th><th>Fournisseur</th><th>Qté</th><th>PU HT</th><th>Achat net unit.</th><th>Marge ligne</th><th>Taux</th></tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($blLines as $line)
                                                                @php
                                                                    $qty = $line->delivered_quantity ?? $line->quantity ?? 1;
                                                                    $salePriceHt = $line->unit_price_ht ?? 0; $remise = $line->remise ?? 0;
                                                                    $saleNetLine = $qty * $salePriceHt * (1 - $remise / 100);
                                                                    $hasCost = isset($line->unit_coast) && $line->unit_coast > 0;
                                                                    $costNetUnit = $hasCost ? $line->unit_coast * (1 - ($line->discount_coast ?? 0) / 100) : null;
                                                                    $costNetLine = $hasCost ? $qty * $costNetUnit : null;
                                                                    $lineMargin = $hasCost ? $saleNetLine - $costNetLine : null;
                                                                    $lineRate = $hasCost && $costNetLine > 0 ? round(($lineMargin / $costNetLine) * 100, 1) : null;
                                                                    $rateColor = $lineRate >= 40 ? 'text-success' : ($lineRate >= 20 ? 'text-warning' : 'text-danger');
                                                                    $supplierName = $line->supplier->name ?? ($hasCost ? 'Non précisé' : '—');
                                                                @endphp
                                                                <tr>
                                                                    <td><small><strong>{{ $line->article_code ?? 'Divers' }}</strong><br>{{ $line->item->name ?? ($line->description ?? 'Article divers') }}</small></td>
                                                                    <td class="text-center"><span class="badge bg-secondary">{{ $supplierName }}</span></td>
                                                                    <td class="text-center">{{ $qty }}</td>
                                                                    <td class="text-end"><small>{{ number_format($salePriceHt, 2, ',', ' ') }} €</small></td>
                                                                    <td class="text-end">@if($hasCost)<small>{{ number_format($costNetUnit, 2, ',', ' ') }} €</small>@else<small class="text-muted">—</small>@endif</td>
                                                                    <td class="text-end fw-bold {{ $lineMargin !== null && $lineMargin >= 0 ? 'text-success' : 'text-danger' }}">@if($hasCost){{ number_format($lineMargin, 2, ',', ' ') }} €@else—@endif</td>
                                                                    <td class="text-center fw-bold">@if($hasCost)<span class="{{ $rateColor }}">{{ $lineRate }}%</span>@else—@endif</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ════ DÉTAILS LIGNES ════ --}}
                                <div id="lines-{{ $invoice->id }}" class="card-body d-none bg-light">
                                    <h6 class="fw-bold mb-3">
                                        <i class="fa fa-solid fa-car"></i> :
                                        {{ $invoice->vehicle ? ($invoice->vehicle->license_plate . ' (' . $invoice->vehicle->brand_name . ' ' . $invoice->vehicle->model_name . ')') : '-' }}
                                        @if($invoice->notes)<p>Note : {{ $invoice->notes }}</p>@endif
                                    </h6>
                                    <table class="table table-sm table-bordered align-middle">
                                        <thead class="table-light text-center">
                                            <tr>
                                                <th>✓</th>
                                                <th>Code Article</th>
                                                <th>Désignation</th>
                                                <th>Qté</th>
                                                <th>PU HT</th>
                                                <th>Remise (%)</th>
                                                <th>TVA (%)</th>
                                                <th>Total Ligne</th>
                                                {{-- ══ NOUVEAU : colonne tournée ══ --}}
                                                <th style="width:40px;" title="Ajouter à la tournée">🚗</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($invoice->lines as $line)
                                                <tr>

                                                <td class="text-center p-1">
    <input type="checkbox"
           class="pointed-checkbox"
           data-line-id="{{ $line->id }}"
           {{ $line->pointed ? 'checked' : '' }}
           style="width:14px;height:14px;cursor:pointer;">
</td>


                                                    <td>{{ $line->article_code ?? '-' }}</td>
                                                    <td>{{ $line->item->name ?? $line->description ?? '-' }}</td>
                                                    <td class="text-center">{{ number_format($line->quantity, 0, ',', ' ') }}</td>
                                                    <td class="text-end">{{ number_format($line->unit_price_ht, 2, ',', ' ') }} €</td>
                                                    <td class="text-end">{{ number_format($line->remise ?? 0, 2, ',', ' ') }}%</td>
                                                    <td class="text-end">{{ number_format($invoice->tva_rate ?? 0, 2, ',', ' ') }}%</td>
                                                    <td class="text-end">{{ number_format($line->total_ligne_ht, 2, ',', ' ') }} €</td>
                                                    {{-- ══ NOUVEAU : bouton tournée ══ --}}
                                                    <td class="text-center p-1">
    <button type="button"
            class="btn btn-tournee btn-sm btn-outline-primary"
            style="min-width: 38px; font-size: 0.95rem;"
            data-invoice-id="{{ $invoice->id }}"

            data-customer-name="{{ $invoice->customer->name ?? '' }}"

            data-invoice-numdoc="{{ $invoice->numdoc }}"
            data-line-id="{{ $line->id }}"
            data-article-code="{{ $line->article_code ?? '-' }}"
            data-article-name="{{ $line->item->name ?? $line->description ?? $line->article_code }}"
            data-quantity="{{ $line->quantity }}"
            data-supplier-id="{{ $line->supplier_id ?? '' }}"
            title="Ajouter à la tournée">
        <i class="fas fa-truck"></i>
    </button>
    <span id="tournee-statut-{{ $line->id }}" class="d-block mt-1" style="font-size:0.65rem;"></span>
</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                    <div class="text-end mt-3">
                                        @if($invoice->payments->count() > 0)
                                            @foreach($invoice->payments as $payment)
                                                <span class="badge text-bg-info">{{ $payment->payment_mode }} : {{ number_format(abs($payment->amount), 2, ',', ' ') }} €</span>
                                            @endforeach
                                        @else
                                            <span class="badge text-bg-danger">Aucun encaissement lié à cette facture</span>
                                        @endif
                                        <div class="p-3 bg-white border rounded d-inline-block">
                                            <strong>Total HT :</strong> {{ number_format($invoice->total_ht, 2, ',', ' ') }} €<br>
                                            <strong>Total TTC :</strong> {{ number_format($invoice->total_ttc, 2, ',', ' ') }} €
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Send Email --}}
                            <div class="modal fade" id="sendEmailModal{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('salesinvoices.sendEmail', $invoice->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">📧 Envoyer la facture {{ $invoice->numdoc }}</h5>
                                                <button type="button" class="btn-close" data-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group mb-2">
                                                    <label>Email client</label>
                                                    <input type="email" name="emails[]" class="form-control" value="{{ $invoice->customer->email ?? '' }}" required>
                                                </div>
                                                <div id="extraEmails{{ $invoice->id }}"></div>
                                                <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addEmailField({{ $invoice->id }})">+ Ajouter un autre destinataire</button>
                                                <div class="form-group mt-3">
                                                    <label>Message</label>
                                                    <textarea name="message" class="form-control" rows="4">{{ \App\Models\EmailMessage::first()->messagefacturevente ?? 'Veuillez trouver ci-joint votre facture.' }}</textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Envoyer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            {{-- Modal Notification Retrait --}}
                            <div class="modal fade" id="orderReadyModal-{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('salesinvoices.sendOrderReadyEmail', $invoice->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Notifier le client</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">Email du client</label>
                                                    <input type="email" class="form-control" name="email" value="{{ $invoice->customer->email ?? '' }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Envoyer la notification</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @endforeach
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $invoices->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <div class="copyright">© AZ NEGOCE. All Rights Reserved.</div>
                    <div>by <a target="_blank" href="https://themewagon.com/">AZ NEGOCE</a>.</div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Core JS Files -->
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // ── CSRF pour toutes les requêtes jQuery/fetch ──
        var _csrfToken = document.querySelector('meta[name="csrf-token"]');
        if (_csrfToken) {
            $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': _csrfToken.getAttribute('content') } });
        }

        $(document).ready(function () {
            $('.select2').select2({ width: '17%' });
        });

        function toggleLines(id) {
            var section = document.getElementById('lines-' + id);
            section.classList.toggle('d-none');
            // Charger les statuts tournée si on ouvre
            if (!section.classList.contains('d-none')) {
                loadTourneeStatuts(id, 'facture_vente');
            }
        }

        function loadTourneeStatuts(sourceId, sourceType) {
            fetch('/tournee/lines/' + sourceId + '?source_type=' + sourceType)
                .then(function(r) { return r.json(); })
                .then(function(lines) {
                    var colorMap = {
                        'en_attente': 'secondary', 'assigné': 'primary',
                        'en_route': 'info', 'recupere': 'success',
                        'au_magasin': 'dark', 'probleme': 'danger'
                    };
                    lines.forEach(function(l) {
                        var span = document.getElementById('tournee-statut-' + l.source_line_id);
                        var btn  = span ? span.previousElementSibling : null;
                        if (span) {
                            span.innerHTML = '<span class="badge badge-' + (colorMap[l.statut] || 'secondary') + '">'
                                + l.statut_label + '</span>';
                        }
                        if (btn && btn.classList.contains('btn-tournee')) {
                            btn.classList.remove('btn-outline-primary');
                            btn.classList.add('btn-warning');
                            btn.title = 'Déjà en tournée — ' + l.statut_label + (l.chauffeur ? ' (' + l.chauffeur + ')' : '');
                        }
                    });
                })
                .catch(function() {}); // silencieux si tournée indisponible
        }

        function addEmailField(id) {
            var container = document.getElementById('extraEmails' + id);
            var input = document.createElement('input');
            input.type = 'email';
            input.name = 'emails[]';
            input.placeholder = 'Autre email';
            input.classList.add('form-control', 'mt-2');
            container.appendChild(input);
        }

        document.addEventListener('keydown', function(e) {
            if (e.key === 'F8') { e.preventDefault(); document.getElementById('btnFilter').click(); }
            if (e.key === 'F9') { e.preventDefault(); document.getElementById('btnReset').click(); }
        });
    </script>

    @if(session('print_url'))
    <script>window.open("{{ session('print_url') }}", "_blank");</script>
    @endif

    {{-- ════════════════════════════════════════════════════════════
         MODAL TOURNÉE + JS
         ════════════════════════════════════════════════════════════ --}}

    {{-- ═══ MODAL TOURNÉE ════════════════════════════════════════ --}}
    <div class="modal fade" id="tourneeModal" tabindex="-1" aria-labelledby="tourneeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px; overflow:hidden;">
            <div class="modal-header text-white" style="background:linear-gradient(135deg,#1a2b4a,#2d4a8a);">
                <h5 class="modal-title mb-0" id="tourneeModalLabel">
                    <i class="fas fa-route me-2"></i> Ajouter à la tournée
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                    <div class="alert alert-light border mb-3 py-2 px-3">
                        <div>
                            <strong id="t-article-code"
                                    style="font-family:monospace; font-size:1rem; color:#0040c0;
                                           background:#eef4ff; padding:2px 8px; border-radius:3px;
                                           border-left:3px solid #0040c0;"></strong>
                        </div>
                        <div id="t-article-name" class="text-muted" style="font-size:0.82rem; margin-top:3px;"></div>
                        <div style="font-size:0.78rem; margin-top:3px;">
                            Facture : <strong id="t-numdoc"></strong>
                            &nbsp;|&nbsp; Qté : <strong id="t-qty"></strong>
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-12">
    <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">
        <i class="fas fa-industry me-1 text-warning"></i>
        Fournisseur <span class="text-danger">*</span>
    </label>
    <select id="t-supplier" class="form-select form-select-sm select2" required style="width: 100%;">
        <option value="">-- Choisir le fournisseur --</option>
        @foreach(\App\Models\Supplier::where('has_b2b', true)->orderBy('name')->get() as $supplier)
            <option value="{{ $supplier->id }}">
                {{ $supplier->name }}
                @if($supplier->city) — {{ $supplier->city }} @endif
            </option>
        @endforeach
    </select>
</div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">
                                <i class="fas fa-user me-1 text-info"></i>
                                Chauffeur <small class="text-muted">(optionnel)</small>
                            </label>
                            <select id="t-chauffeur" class="form-select form-select-sm">
                                <option value="" selected>⏳ À affecter (dispatcher assignera)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">
                                <i class="fas fa-calendar me-1 text-danger"></i>
                                Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="t-date" class="form-control form-control-sm"
       value="{{ today()->format('Y-m-d') }}" required>

                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">
                                <i class="fas fa-clock me-1 text-success"></i>
                                Créneau <span class="text-danger">*</span>
                            </label>
                            
                            {{-- APRÈS --}}
<div id="slot-loading" class="text-muted" style="font-size:0.8rem;">
    <i class="fas fa-spinner fa-spin me-1"></i> Chargement des créneaux...
</div>
<div id="slot-closed" class="alert alert-danger py-2 px-3" style="display:none;font-size:0.82rem;">
    <i class="fas fa-ban me-1"></i>
    <strong id="slot-closed-msg"></strong>
</div>
<div id="slot-options" class="d-flex flex-wrap gap-2 mt-1" style="display:none;"></div>
<div id="slot-warning" class="alert alert-warning py-1 px-2 mt-2" style="display:none;font-size:0.75rem;">
    <i class="fas fa-exclamation-triangle me-1"></i>
    <strong>Créneau modifié</strong> — vous prenez la responsabilité de ce changement.
</div>

                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">Quantité</label>
                            <input type="number" id="t-quantity" class="form-control form-control-sm" min="1" value="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem; font-weight:700;">Note (optionnel)</label>
                            
                            <textarea id="t-notes" class="form-control form-control-sm" rows="2"
          placeholder="Ex: demander au comptoir, pièce urgente..."></textarea>

          <button type="button" onclick="document.getElementById('t-notes').value='🚪Livraison: ' + this.getAttribute('data-customer'); this.style.background='#dcfce7'; this.style.borderColor='#86efac'; this.style.color='#166534'; this.innerHTML='✅ Noté — Livraison directe au client';"
        data-customer=""
        id="btn-livraison-directe"
        style="background:#ef4444;border:2px solid #b91c1c;color:#fff;border-radius:8px;
               padding:8px 14px;font-size:0.85rem;font-weight:700;cursor:pointer;margin-top:6px;
               box-shadow:0 0 0 3px rgba(239,68,68,.35);letter-spacing:.02em;">
    🚪 Livraison directe au client
</button>


                        </div>
                    </div>

                    <div id="t-existing-lines" class="mt-3" style="display:none;">
                        <hr class="my-2">
                        <small class="fw-bold text-muted" style="font-size:0.75rem;">
                            <i class="fas fa-list me-1"></i>Déjà en tournée pour cette facture :
                        </small>
                        <div id="t-existing-content" class="mt-1"></div>
                    </div>

                    <div id="t-error" class="alert alert-danger mt-2 py-2" style="display:none; font-size:0.82rem;"></div>
                </div>
                <div class="modal-footer py-2">
    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Annuler</button>
    <button type="button" id="t-submit" class="btn btn-warning btn-sm px-4">
        <i class="fas fa-route me-1"></i> Ajouter à la tournée
    </button>
</div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var currentLine = {};

        // Charger les chauffeurs au démarrage
        function loadChauffeurs() {
            fetch('{{ route("tournee.chauffeurs") }}')
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    var sel = document.getElementById('t-chauffeur');
                    sel.innerHTML = '<option value="">⏳ À affecter (dispatcher assignera)</option>';
                    data.forEach(function (c) {
                        sel.innerHTML += '<option value="' + c.id + '">'
                            + c.name + (c.phone ? ' — ' + c.phone : '') + '</option>';
                    });
                })
                .catch(function () {
                    document.getElementById('t-chauffeur').innerHTML =
                        '<option value="">Serveur tournée indisponible</option>';
                });
        }
        loadChauffeurs();


        // ── Créneaux dynamiques depuis l'API ─────────────────────
var autoSlot = null;

function loadCreneaux(date) {
    var url     = '/tournee/parametres' + (date ? '?date=' + date : '');
    var loading = document.getElementById('slot-loading');
    var closed  = document.getElementById('slot-closed');
    var options = document.getElementById('slot-options');
    var submit  = document.getElementById('t-submit');

    loading.style.display = 'block';
    closed.style.display  = 'none';
    options.style.display = 'none';
    submit.disabled       = false;

    fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            loading.style.display = 'none';

            // Si plus de créneaux aujourd'hui → basculer sur demain automatiquement
            // Si plus de créneaux aujourd'hui → basculer sur demain et recharger
            if (data.pour_demain) {
                document.getElementById('t-date').value = data.date;
                if (data.message) {
                    var info = document.createElement('div');
                    info.className = 'alert alert-info py-1 px-2 mb-2';
                    info.style.fontSize = '0.78rem';
                    info.innerHTML = '<i class="fas fa-info-circle me-1"></i>' + data.message;
                    document.getElementById('slot-loading').insertAdjacentElement('afterend', info);
                    setTimeout(function() { if(info.parentNode) info.parentNode.removeChild(info); }, 5000);
                }
                loadCreneaux(data.date);
                return;
            }

            if (!data.is_open) {
                closed.style.display = 'block';
                document.getElementById('slot-closed-msg').textContent = data.message || 'Fermé ce jour';
                submit.disabled = true;
                return;
            }

            var creneaux = (data.creneaux_dispo && data.creneaux_dispo.length)
                ? data.creneaux_dispo : data.creneaux;

            if (!creneaux || !creneaux.length) {
                closed.style.display = 'block';
                document.getElementById('slot-closed-msg').textContent = 'Plus de créneau disponible aujourd\'hui';
                submit.disabled = true;
                return;
            }

            autoSlot = data.creneau_suggere;
            options.innerHTML = '';
            var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};

            creneaux.forEach(function(c, i) {
                var isDefault = (c.label === autoSlot);
                var div = document.createElement('div');
                div.className = 'form-check';
                div.innerHTML =
                    '<input class="form-check-input" type="radio" name="t-slot" id="t-slot-' + i + '" value="' + c.label + '"' + (isDefault ? ' checked' : '') + '>' +
                    '<label class="form-check-label" for="t-slot-' + i + '" style="font-size:0.82rem;">' +
                    (icons[c.label] || '🕐') + ' ' + c.label +
                    (isDefault ? ' <span class="badge bg-success ms-1" style="font-size:0.6rem;">Suggéré</span>' : '') +
                    '</label>';
                options.appendChild(div);
            });

            options.style.display = 'flex';
        })
        .catch(function() {
            loading.style.display = 'none';
            options.style.display = 'flex';
            var defaults = [
                {label:'9h-11h'},{label:'11h-12h'},{label:'13h-14h'},
                {label:'15h-16h'},{label:'17h-18h'}
            ];
            var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};
            defaults.forEach(function(c, i) {
                var div = document.createElement('div');
                div.className = 'form-check';
                div.innerHTML =
                    '<input class="form-check-input" type="radio" name="t-slot" id="t-slot-' + i + '" value="' + c.label + '"' + (i===0?' checked':'') + '>' +
                    '<label class="form-check-label" for="t-slot-' + i + '" style="font-size:0.82rem;">' + icons[c.label] + ' ' + c.label + '</label>';
                options.appendChild(div);
            });
        });
}

// Détecter si le vendeur change le créneau suggéré
document.addEventListener('change', function(e) {
    if (e.target && e.target.name === 't-slot') {
        var warning = document.getElementById('slot-warning');
        warning.style.display = (e.target.value !== autoSlot) ? 'block' : 'none';
    }
});



        // ====================== INITIALISATION SELECT2 ======================
        function initSupplierSelect2() {
            // Détruire l'instance précédente si elle existe
            if ($('#t-supplier').hasClass('select2-hidden-accessible')) {
                $('#t-supplier').select2('destroy');
            }

            $('#t-supplier').select2({
                width: '100%',
                placeholder: "Rechercher un fournisseur...",
                allowClear: true,
                dropdownParent: $('#tourneeModal'), // Très important pour le modal
                language: {
                    noResults: function() { 
                        return "Aucun fournisseur trouvé"; 
                    }
                }
            });
        }
        // ===================================================================

        // Ouvrir le modal depuis un bouton de ligne
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-tournee');
            if (!btn) return;

            currentLine = {
                invoiceId:   btn.getAttribute('data-invoice-id'),
                numdoc:      btn.getAttribute('data-invoice-numdoc'),
                lineId:      btn.getAttribute('data-line-id'),
                articleCode: btn.getAttribute('data-article-code'),
                articleName: btn.getAttribute('data-article-name'),
                quantity:    btn.getAttribute('data-quantity'),
                supplierId:  btn.getAttribute('data-supplier-id') || '',
                customerName: btn.getAttribute('data-customer-name') || '',
            };

            // Mise à jour des champs
            document.getElementById('t-article-code').textContent = currentLine.articleCode;
            document.getElementById('t-article-name').textContent = currentLine.articleName;
            document.getElementById('t-numdoc').textContent       = currentLine.numdoc;
            document.getElementById('t-qty').textContent          = currentLine.quantity;
            document.getElementById('t-quantity').value           = currentLine.quantity;
            document.getElementById('t-error').style.display      = 'none';
            document.getElementById('t-notes').value              = '';
            var btnLivraison = document.getElementById('btn-livraison-directe');
if (btnLivraison) btnLivraison.setAttribute('data-customer', currentLine.customerName || '');

            if (currentLine.supplierId) {
                document.getElementById('t-supplier').value = currentLine.supplierId;
            } else {
                document.getElementById('t-supplier').value = '';
            }

            loadExistingLines(currentLine.invoiceId);

            // Ouvrir le modal
            // Charger les créneaux puis ouvrir le modal
loadCreneaux(document.getElementById('t-date').value);
document.getElementById('t-date').addEventListener('change', function() {
    loadCreneaux(this.value);
});

// Ouvrir le modal
var modal = new bootstrap.Modal(document.getElementById('tourneeModal'));
modal.show();

            // Initialiser Select2 après l'ouverture du modal
            setTimeout(() => {
                initSupplierSelect2();

                // Restaurer la valeur sélectionnée
                if (currentLine.supplierId) {
                    $('#t-supplier').val(currentLine.supplierId).trigger('change');
                }
            }, 350);
        });

        // Charger les lignes existantes
        function loadExistingLines(invoiceId) {
            var container = document.getElementById('t-existing-lines');
            var content   = document.getElementById('t-existing-content');
            content.innerHTML = '<small class="text-muted">Chargement...</small>';
            container.style.display = 'block';

            fetch('/tournee/lines/' + invoiceId)
                .then(function (r) { return r.json(); })
                .then(function (lines) {
                    if (!lines.length) { 
                        container.style.display = 'none'; 
                        return; 
                    }
                    var html = '';
                    lines.forEach(function (l) {
                        html += '<div class="d-flex justify-content-between align-items-center py-1 border-bottom">'
                            + '<span style="font-size:0.75rem;">'
                            + '<strong style="font-family:monospace;">' + l.article_code + '</strong>'
                            + ' — ' + l.slot_label + ' ' + l.date_tournee
                            + ' <span class="badge bg-' + l.statut_color + ' ms-1">' + l.statut_label + '</span>'
                            + (l.chauffeur ? ' 👤 ' + l.chauffeur : '')
                            + '</span>'
                            + '<button class="btn btn-remove-tournee ms-2"'
                            + ' data-line-id="' + l.id + '"'
                            + ' style="background:#fee2e2;border:1px solid #fca5a5;color:#dc2626;border-radius:6px;'
+ 'font-size:0.7rem;font-weight:600;padding:3px 8px;cursor:pointer;">'
+ '🗑 Retirer</button>'
                            + '</div>';
                    });
                    content.innerHTML = html;
                })
                .catch(function () { container.style.display = 'none'; });
        }

        // Supprimer une ligne existante
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('.btn-remove-tournee');
            if (!btn) return;
            if (!confirm('Retirer cette ligne de la tournée ?')) return;

            var lineId = btn.getAttribute('data-line-id');
            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

            fetch('/tournee/lines/' + lineId, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrf }
            })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.success) loadExistingLines(currentLine.invoiceId);
            });
        });

        // Soumettre
        document.getElementById('t-submit').addEventListener('click', function () {
            var supplierId  = document.getElementById('t-supplier').value;
            var chauffeurId = document.getElementById('t-chauffeur').value;
            var date        = document.getElementById('t-date').value;
            var slotEl      = document.querySelector('input[name="t-slot"]:checked');
            var slot        = slotEl ? slotEl.value : 'matin';
            var errorDiv    = document.getElementById('t-error');

            errorDiv.style.display = 'none';

            if (!supplierId)  { 
                errorDiv.textContent = 'Veuillez choisir un fournisseur.';  
                errorDiv.style.display = 'block'; 
                return; 
            }
            // chauffeur optionnel — le dispatcher peut l'assigner depuis le planning
            if (!date)        { 
                errorDiv.textContent = 'Veuillez choisir une date.';        
                errorDiv.style.display = 'block'; 
                return; 
            }

            var btn  = this;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Envoi...';

            var csrfMeta = document.querySelector('meta[name="csrf-token"]');
            var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';

            fetch('{{ route("tournee.store") }}', {
                method: 'POST',
                    credentials: 'same-origin',   // ← ajouter cette ligne
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: JSON.stringify({
                    invoice_id:      currentLine.invoiceId,
                    invoice_line_id: currentLine.lineId,
                    article_code:    currentLine.articleCode,
                    article_name:    currentLine.articleName,
                    quantity:        document.getElementById('t-quantity').value,
                    supplier_id:     supplierId,
                    chauffeur_id:    (chauffeurId && chauffeurId !== '') ? chauffeurId : null,
                    date_tournee:    date,
                    slot:            slot,
                    notes:           document.getElementById('t-notes').value,
                })
            })
            .then(function (r) { return r.json(); })
           
            .then(function (d) {
    if (d.success) {
        // 1. Mise à jour immédiate du badge de la ligne
        var statut = document.getElementById('tournee-statut-' + currentLine.lineId);
        if (statut) {
            statut.innerHTML = '<span class="badge badge-warning">En attente</span>';
        }

        // 2. Changer le style du bouton
        var btn = statut ? statut.previousElementSibling : null;
        if (btn && btn.classList.contains('btn-tournee')) {
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-warning');
            btn.title = 'Déjà en tournée — En attente';
        }

        $('#tourneeModal').modal('hide');
        showToast(d.message, 'success');

        // 3. Recharger les vrais statuts depuis le serveur
        loadTourneeStatuts(currentLine.invoiceId);

        // (optionnel) garder aussi la mise à jour du modal
        if (typeof loadExistingLines === 'function') {
            loadExistingLines(currentLine.invoiceId);
        }
    } else {
        errorDiv.textContent = d.error || "Erreur lors de l'ajout.";
        errorDiv.style.display = 'block';
    }
})

            .catch(function () {
                errorDiv.textContent = 'Erreur réseau. Vérifiez la connexion au serveur tournée.';
                errorDiv.style.display = 'block';
            })
            .finally(function () {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-route me-1"></i> Ajouter à la tournée';
            });
        });

        // Toast
        function showToast(message, type) {
            var toast = document.createElement('div');
            toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;';
            var icon = type === 'success' ? 'check-circle' : 'exclamation-circle';
            toast.innerHTML = '<div class="alert alert-' + type + ' shadow-lg d-flex align-items-center mb-0"'
                + ' style="border-radius:8px;"><i class="fas fa-' + icon + ' me-2"></i>' + message + '</div>';
            document.body.appendChild(toast);
            setTimeout(function () { toast.remove(); }, 4000);
        }

    })();
</script>






{{-- ════ MODAL COMMANDE STOCK TOURNÉE ════ --}}
<div class="modal fade" id="stockTourneeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
            <div class="modal-header text-white" style="background:linear-gradient(135deg,#d97706,#b45309);">
                <h5 class="modal-title mb-0" style="font-size:0.95rem;">
                    <i class="fas fa-box me-2"></i> Commande Stock — Ajouter à la tournée
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">

                    {{-- Article via Select2 AJAX --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-search me-1 text-warning"></i> Article <span class="text-danger">*</span>
                        </label>
                        <select id="st-article" class="form-control form-control-sm" style="width:100%;" required>
                            <option value="">Taper la référence ou désignation...</option>
                        </select>
                        <input type="hidden" id="st-article-code" value="">
                        <input type="hidden" id="st-article-name" value="">
                    </div>

                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Quantité</label>
                        <input type="number" id="st-quantity" class="form-control form-control-sm" min="1" value="1">
                    </div>

                    {{-- Fournisseur --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-industry me-1 text-warning"></i> Fournisseur <span class="text-danger">*</span>
                        </label>
                        <select id="st-supplier" class="form-control form-control-sm" required style="width:100%;">
                            <option value="">-- Choisir le fournisseur --</option>
                            @foreach(\App\Models\Supplier::where('has_b2b', true)->orderBy('name')->get() as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}@if($supplier->city) — {{ $supplier->city }}@endif</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Chauffeur + Date --}}
                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-user me-1 text-info"></i> Chauffeur <small class="text-muted">(optionnel)</small>
                        </label>
                        <select id="st-chauffeur" class="form-control form-control-sm">
                            <option value="" selected>⏳ À affecter</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-calendar me-1 text-danger"></i> Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="st-date" class="form-control form-control-sm"
                               value="{{ today()->format('Y-m-d') }}" required
                               onchange="window.loadCreneauxStock(this.value)">
                    </div>

                    {{-- Créneaux --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-clock me-1 text-success"></i> Créneau <span class="text-danger">*</span>
                        </label>
                        <div id="st-slot-loading" class="text-muted" style="font-size:0.8rem;">
                            <i class="fas fa-spinner fa-spin me-1"></i> Chargement...
                        </div>
                        <div id="st-slot-closed" class="alert alert-danger py-2 px-3" style="display:none;font-size:0.82rem;">
                            <i class="fas fa-ban me-1"></i> <strong id="st-slot-closed-msg"></strong>
                        </div>
                        <div id="st-slot-options" class="d-flex flex-wrap gap-2 mt-1" style="display:none;"></div>
                        <div id="st-slot-warning" class="alert alert-warning py-1 px-2 mt-2" style="display:none;font-size:0.75rem;">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Créneau modifié</strong> — vous prenez la responsabilité.
                        </div>
                    </div>

                    {{-- Note --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Note (optionnel)</label>
                        <textarea id="st-notes" class="form-control form-control-sm" rows="2"
                                  placeholder="Ex: commande urgente..."></textarea>
                        <button type="button"
                                onclick="document.getElementById('st-notes').value='&#128682; Livraison directe au client'; this.style.background='#dcfce7'; this.style.color='#166534'; this.innerHTML='&#10003; Noté';"
                                style="background:#ede9fe;border:1px solid #a78bfa;color:#6f42c1;border-radius:6px;
                                       padding:3px 10px;font-size:0.72rem;font-weight:600;cursor:pointer;margin-top:4px;">
                            &#128682; Livraison directe au client
                        </button>
                    </div>

                </div>
                <div id="st-error" class="alert alert-danger mt-2 py-2" style="display:none;font-size:0.82rem;"></div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                <button type="button" id="st-submit" class="btn btn-warning btn-sm px-4 fw-bold">
                    <i class="fas fa-box me-1"></i> Ajouter à la tournée
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var autoSlotStock = null;

    // ── Ouvrir le modal ──────────────────────────────────────
    window.openStockModal = function() {
        document.getElementById('st-article-code').value = '';
        document.getElementById('st-article-name').value = '';
        document.getElementById('st-quantity').value     = '1';
        document.getElementById('st-notes').value        = '';
        document.getElementById('st-error').style.display = 'none';
        document.getElementById('st-date').value         = '{{ today()->format("Y-m-d") }}';

        // Init Select2 article
        if ($('#st-article').hasClass('select2-hidden-accessible')) {
            $('#st-article').select2('destroy');
        }
        $('#st-article').val(null).trigger('change');

        // Init Select2 fournisseur
        if ($('#st-supplier').hasClass('select2-hidden-accessible')) {
            $('#st-supplier').select2('destroy');
        }

        window.loadCreneauxStock(document.getElementById('st-date').value);
        loadChauffeursSt();

        $('#stockTourneeModal').modal('show');

        setTimeout(function() {
            // Select2 Article AJAX
           
           
           $('#st-article').select2({
    width: '100%',
    placeholder: 'Taper la référence ou désignation...',
    minimumInputLength: 2,
    dropdownParent: $('#stockTourneeModal'),
    language: { inputTooShort: function() { return 'Tapez au moins 2 caractères'; } },
    ajax: {
        url: '{{ route("items.searchforstock") }}',
        dataType: 'json',
        delay: 300,
        data: function(params) { return { term: params.term }; },
        processResults: function(data, params) {
            if (!data.length) {
                return {
                    results: [{
                        id: params.term,
                        text: params.term,
                        manual: true
                    }]
                };
            }
            return { results: data };
        }
    },
    templateResult: function(item) {
        if (!item.id) return item.text;
        if (item.manual) {
            return $(
                '<div style="border:2px dashed #f59e0b;border-radius:8px;padding:8px 12px;background:#fffbeb;">' +
                '  <div style="color:#92400e;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">' +
                '    ⚠️ Article inexistant dans la base' +
                '  </div>' +
                '  <div style="margin-top:4px;display:flex;align-items:center;gap:8px;">' +
                '    <span style="background:#f59e0b;color:white;border-radius:6px;padding:3px 10px;font-weight:700;font-size:0.85rem;font-family:monospace;">' + item.id + '</span>' +
                '    <span style="color:#78350f;font-size:0.78rem;">Cliquer pour utiliser comme référence manuelle</span>' +
                '  </div>' +
                '</div>'
            );
        }
        return item.text;
    },
    templateSelection: function(item) {
        if (item.manual) return '✏️ Manuel : ' + item.id;
        return item.text || item.id;
    }
});

$('#st-article').on('select2:select', function(e) {
    var data = e.params.data;
    document.getElementById('st-article-code').value = data.id;
    if (data.manual) {
        document.getElementById('st-article-name').value = data.id;
    } else {
        document.getElementById('st-article-name').value = data.text.split(' - ')[1] || data.text;
    }
});



            $('#st-article').on('select2:select', function(e) {
                var data = e.params.data;
                document.getElementById('st-article-code').value = data.id;
                document.getElementById('st-article-name').value = data.text.split(' - ')[1] || data.text;
            });

            // Select2 Fournisseur
            $('#st-supplier').select2({
                width: '100%',
                placeholder: 'Rechercher un fournisseur...',
                allowClear: true,
                dropdownParent: $('#stockTourneeModal'),
                language: { noResults: function() { return 'Aucun fournisseur trouvé'; } }
            });

        }, 350);
    };

    // ── Charger les chauffeurs ──────────────────────────────
    function loadChauffeursSt() {
        fetch('{{ route("tournee.chauffeurs") }}')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var sel = document.getElementById('st-chauffeur');
                sel.innerHTML = '<option value="">⏳ À affecter</option>';
                data.forEach(function(c) {
                    sel.innerHTML += '<option value="' + c.id + '">' + c.name + '</option>';
                });
            });
    }

    // ── Charger les créneaux (globale) ──────────────────────
    window.loadCreneauxStock = function(date) {
        var url     = '/tournee/parametres' + (date ? '?date=' + date : '');
        var loading = document.getElementById('st-slot-loading');
        var closed  = document.getElementById('st-slot-closed');
        var options = document.getElementById('st-slot-options');
        var submit  = document.getElementById('st-submit');

        loading.style.display = 'block';
        closed.style.display  = 'none';
        options.style.display = 'none';
        submit.disabled       = false;

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                loading.style.display = 'none';

                if (data.pour_demain) {
                    document.getElementById('st-date').value = data.date;
                    window.loadCreneauxStock(data.date);
                    return;
                }

                if (!data.is_open) {
                    closed.style.display = 'block';
                    document.getElementById('st-slot-closed-msg').textContent = data.message || 'Fermé ce jour';
                    submit.disabled = true;
                    return;
                }

                var creneaux = (data.creneaux_dispo && data.creneaux_dispo.length)
                    ? data.creneaux_dispo : data.creneaux;

                if (!creneaux || !creneaux.length) {
                    closed.style.display = 'block';
                    document.getElementById('st-slot-closed-msg').textContent = 'Plus de créneau disponible';
                    submit.disabled = true;
                    return;
                }

                autoSlotStock      = data.creneau_suggere;
                options.innerHTML  = '';
                var icons = { '9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇' };

                creneaux.forEach(function(c, i) {
                    var isDefault = (c.label === autoSlotStock);
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML =
                        '<input class="form-check-input" type="radio" name="st-slot" id="st-slot-' + i + '" value="' + c.label + '"' + (isDefault ? ' checked' : '') + '>' +
                        '<label class="form-check-label" for="st-slot-' + i + '" style="font-size:0.82rem;">' +
                        (icons[c.label] || '🕐') + ' ' + c.label +
                        (isDefault ? ' <span class="badge bg-success ms-1" style="font-size:0.6rem;">Suggéré</span>' : '') +
                        '</label>';
                    options.appendChild(div);
                });

                options.style.display   = 'flex';
                options.style.flexWrap  = 'wrap';
                options.style.gap       = '8px';
            })
            .catch(function() {
                loading.style.display = 'none';
                options.style.display = 'flex';
                [{label:'9h-11h'},{label:'11h-12h'},{label:'13h-14h'},{label:'15h-16h'},{label:'17h-18h'}].forEach(function(c,i) {
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = '<input class="form-check-input" type="radio" name="st-slot" id="st-slot-' + i + '" value="' + c.label + '"' + (i===0?' checked':'') + '>' +
                        '<label class="form-check-label" for="st-slot-' + i + '" style="font-size:0.82rem;">' + c.label + '</label>';
                    options.appendChild(div);
                });
            });
    };

    // ── Détecter changement manuel créneau ──────────────────
    document.addEventListener('change', function(e) {
        if (e.target && e.target.name === 'st-slot') {
            var warning = document.getElementById('st-slot-warning');
            warning.style.display = (e.target.value !== autoSlotStock) ? 'block' : 'none';
        }
    });

    // ── Soumettre ───────────────────────────────────────────
    document.getElementById('st-submit').addEventListener('click', function() {
        var articleCode = document.getElementById('st-article-code').value.trim();
        var articleName = document.getElementById('st-article-name').value.trim() || articleCode;
        var supplierId  = document.getElementById('st-supplier').value;
        var chauffeurId = document.getElementById('st-chauffeur').value;
        var date        = document.getElementById('st-date').value;
        var slotEl      = document.querySelector('input[name="st-slot"]:checked');
        var slot        = slotEl ? slotEl.value : null;
        var errorDiv    = document.getElementById('st-error');

        errorDiv.style.display = 'none';
        if (!articleCode) { errorDiv.textContent = 'Choisir un article.';        errorDiv.style.display = 'block'; return; }
        if (!supplierId)  { errorDiv.textContent = 'Choisir un fournisseur.';    errorDiv.style.display = 'block'; return; }
        if (!slot)        { errorDiv.textContent = 'Choisir un créneau.';        errorDiv.style.display = 'block'; return; }

        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Envoi...';

        var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('{{ route("tournee.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                invoice_id:      null,
                invoice_line_id: null,
                article_code:    articleCode,
                article_name:    articleName,
                quantity:        document.getElementById('st-quantity').value,
                supplier_id:     supplierId,
                chauffeur_id:    (chauffeurId && chauffeurId !== '') ? chauffeurId : null,
                date_tournee:    date,
                slot:            slot,
                slot_modified:   (slot !== autoSlotStock),
                notes:           document.getElementById('st-notes').value,
                source_type:     'commande_stock',
            })
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.success) {
                $('#stockTourneeModal').modal('hide');
                var toast = document.createElement('div');
                toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;';
                toast.innerHTML = '<div class="alert alert-success shadow-lg d-flex align-items-center mb-0" style="border-radius:8px;">' +
                    '<i class="fas fa-check-circle me-2"></i>' + (d.message || 'Ajouté à la tournée !') + '</div>';
                document.body.appendChild(toast);
                setTimeout(function() { toast.remove(); }, 4000);
                document.getElementById('st-article-code').value = '';
                document.getElementById('st-article-name').value = '';
                document.getElementById('st-notes').value = '';
                if ($('#st-article').hasClass('select2-hidden-accessible')) {
                    $('#st-article').val(null).trigger('change');
                }
            } else {
                errorDiv.textContent = d.error || "Erreur lors de l'ajout.";
                errorDiv.style.display = 'block';
            }
        })
        .catch(function() {
            errorDiv.textContent = 'Erreur réseau.';
            errorDiv.style.display = 'block';
        })
        .finally(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-box me-1"></i> Ajouter à la tournée';
        });
    });

    // Charger les créneaux au démarrage
    window.loadCreneauxStock('{{ today()->format("Y-m-d") }}');
    loadChauffeursSt();

})();












// ── Pointage lignes facture ──────────────────────────────
document.addEventListener('change', function(e) {
    if (!e.target.classList.contains('pointed-checkbox')) return;
    var lineId = e.target.getAttribute('data-line-id');
    var csrf   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/invoice-lines/' + lineId + '/toggle-pointed', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (!d.success) {
            e.target.checked = !e.target.checked; // rollback si erreur
        }
    })
    .catch(function() {
        e.target.checked = !e.target.checked; // rollback réseau
    });
});
</script>









<script>
$(function () {
    $('.lh-filters select.select2-filter').each(function () {
        var $s = $(this);
        if ($s.data('select2')) return;
        $s.select2({
            width: '100%',
            placeholder: $s.find('option:first-child').text(),
            allowClear: true,
            language: { noResults: function () { return 'Aucun résultat trouvé'; } }
        });
    });
});
</script>




    @php $azvPayModes = isset($payModes) ? $payModes : []; @endphp
    <script>
        window.AZV_CFG = {
            csrf: {!! json_encode(csrf_token()) !!},
            payUrl: {!! json_encode(route('salesinvoices.make_payment', ['id' => 0], false)) !!},
            modes: {!! json_encode(array_values($azvPayModes)) !!},
            today: {!! json_encode(now()->format('Y-m-d')) !!}
        };
    </script>
    @include('partials.azv_ui')
    <script>
    /* ───────── Encaissement rapide (remplace l'ancienne fenêtre « Faire un règlement ») ───────── */
    (function () {
        var A = window.AZVC, C = window.AZV_CFG;
        function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
        function num(v) { var n = parseFloat(String(v == null ? '' : v).replace(/\s/g, '').replace(',', '.')); return isNaN(n) ? 0 : n; }
        function openPay(b) {
            var id = b.getAttribute('data-azv-pay'), rest = num(b.getAttribute('data-rest')), restRaw = b.getAttribute('data-rest');
            var last = ''; try { last = localStorage.getItem('azv_paymode') || ''; } catch (e) {}
            var m = A.modal('azv-sm');
            var modes = (C.modes || []).map(function (n, i) {
                return '<label class="azv-mchip"><input type="radio" name="azvMode" value="' + A.esc(n) + '"' + (n === last ? ' checked' : '') + '><span>' + A.esc(n) + '</span></label>';
            }).join('') || '<span class="azv-muted">Aucun mode de paiement « encaissement » n\'est configuré.</span>';
            m.el.innerHTML =
              '<div class="azv-mh"><div class="azv-mic azv-mic-green"><i class="fas fa-money-bill-wave"></i></div><div><div class="azv-mt">Encaisser · ' + A.esc(b.getAttribute('data-numdoc')) + '</div><div class="azv-ms">' + A.esc(b.getAttribute('data-customer')) + '</div></div><button class="azv-x" data-azv-close aria-label="Fermer">&times;</button></div>' +
              '<div class="azv-mb"><div id="azvPayErr"></div>' +
                '<div class="azv-rest"><span>Total facture <b>' + fmt(num(b.getAttribute('data-total'))) + ' €</b></span><span>Reste à payer <b>' + fmt(rest) + ' €</b></span></div>' +
                '<div class="azv-fld"><label for="azvAmt">Montant encaissé (€)</label><input type="text" inputmode="decimal" id="azvAmt" class="azv-pay-amt" value="' + fmt(rest).replace(/\s/g, '').replace(/\u202f/g, '') + '" autocomplete="off"><div style="margin-top:6px"><button type="button" class="azv-link" id="azvAll">Solder la facture (' + fmt(rest) + ' €)</button></div></div>' +
                '<div class="azv-fld"><label>Mode de paiement</label><div class="azv-modes2">' + modes + '</div></div>' +
                '<div class="azv-row2"><div class="azv-fld"><label for="azvDate">Date</label><input type="date" id="azvDate" value="' + A.esc(C.today) + '"></div><div class="azv-fld"><label for="azvRef">Référence <span style="text-transform:none;font-weight:500">(n° de chèque…)</span></label><input type="text" id="azvRef" maxlength="255"></div></div>' +
                '<div class="azv-fld" style="margin-bottom:0"><label for="azvNote">Note (facultatif)</label><textarea id="azvNote" rows="2"></textarea></div>' +
              '</div>' +
              '<div class="azv-mf"><button class="azv-btn azv-ghost" data-azv-close>Annuler</button><button class="azv-btn azv-green-btn" id="azvPayGo" data-print="0"><i class="fas fa-check"></i> Encaisser</button><button class="azv-btn azv-primary" id="azvPayPrint" data-print="1"><i class="fas fa-print"></i> Encaisser et imprimer</button></div>';
            var box = m.el, amt = box.querySelector('#azvAmt');
            amt.focus(); amt.select();
            box.querySelector('#azvAll').addEventListener('click', function () { amt.value = fmt(rest).replace(/\s/g, '').replace(/\u202f/g, ''); amt.focus(); });
            function err(t) { box.querySelector('#azvPayErr').innerHTML = '<div class="azv-alert azv-a-err"><i class="fas fa-times-circle"></i><div>' + A.esc(t) + '</div></div>'; }
            function go(print) {
                if (m.busy) return;
                var v = num(amt.value), sel = box.querySelector('input[name=azvMode]:checked');
                if (v <= 0) { err('Saisissez un montant supérieur à 0.'); amt.focus(); return; }
                if (v > rest + 0.005) { err('Le montant dépasse le reste à payer (' + fmt(rest) + ' €).'); amt.focus(); return; }
                if (!sel) { err('Choisissez un mode de paiement.'); return; }
                m.busy = true; box.querySelectorAll('.azv-mf .azv-btn').forEach(function (x) { x.disabled = true; });
                (print ? box.querySelector('#azvPayPrint') : box.querySelector('#azvPayGo')).innerHTML = '<span class="azv-spin"></span> Enregistrement…';
                try { localStorage.setItem('azv_paymode', sel.value); } catch (e) {}
                var amount = Math.abs(v - rest) < 0.005 ? restRaw : v.toFixed(2);
                A.postForm(C.payUrl.replace(/\/0(?=\/|$)/, '/' + id), 'POST', {amount: amount, payment_date: box.querySelector('#azvDate').value, payment_mode: sel.value, reference: box.querySelector('#azvRef').value, notes: box.querySelector('#azvNote').value, print_after: print ? 1 : 0});
            }
            box.querySelector('#azvPayGo').addEventListener('click', function () { go(false); });
            box.querySelector('#azvPayPrint').addEventListener('click', function () { go(true); });
            amt.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); go(false); } });
        }
        document.addEventListener('click', function (e) { var b = e.target.closest('[data-azv-pay]'); if (b) { e.preventDefault(); openPay(b); } });
        // « / » met le curseur dans la recherche par n° de facture
        document.addEventListener('keydown', function (e) {
            if (e.key === '/' && !/^(INPUT|TEXTAREA|SELECT)$/.test((document.activeElement || {}).tagName || '')) { var i = document.querySelector('input[name=numdoc]'); if (i) { e.preventDefault(); i.focus(); i.select(); } }
        });
    })();
    </script>
</body>
</html>