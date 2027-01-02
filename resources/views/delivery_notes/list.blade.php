<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AZ ERP - Liste des Bons de Livraison</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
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
                families: [
                    "Font Awesome 5 Solid",
                    "Font Awesome 5 Regular",
                    "Font Awesome 5 Brands",
                    "simple-line-icons",
                ],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function () {
                sessionStorage.fonts = true;
            },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        #panierDropdown + .dropdown-menu { width: 900px; min-width: 350px; padding: 10px; border-radius: 8px; }
        .panier-dropdown { width: 100%; min-width: 350px; }
        .panier-dropdown .notif-item { padding: 10px; margin-bottom: 5px; border-bottom: 1px solid #ddd; }
        .dropdown-title { font-weight: bold; margin-bottom: 10px; }
        .notif-scroll { padding: 10px; }
        .notif-center { padding: 5px 0; }
        .dropdown-footer { padding: 10px; border-top: 1px solid #ddd; }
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


.filter-box {
    border: 1px solid #dcdcdc;
    border-radius: 6px;
    padding: 6px 8px !important;
    background: #f2f1f1ff;
}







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




    </style>
</head>
<body>
    <div class="wrapper">
    <!-- Sidebar -->
<div class="sidebar" data-background-color="dark">
    <div class="sidebar-logo">
        <div class="logo-header" data-background-color="dark">
            <a href="/" class="logo">
                <img src="{{ asset('assets/img/logop.png') }}" alt="navbar brand" class="navbar-brand" height="40" />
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

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="/dashboard"><i class="fas fa-home"></i><p>Dashboard</p></a>
                </li>

                <!-- Ventes -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#ventes" aria-expanded="false">
                        <i class="fas fa-shopping-cart"></i><p>Ventes</p><span class="caret"></span>
                    </a>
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

                <!-- Achats -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#achats" aria-expanded="false">
                        <i class="fas fa-shopping-bag"></i><p>Achats</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="achats">
                        <ul class="nav nav-collapse">
                            <li><a href="/purchases/list"><span class="sub-item">Commandes</span></a></li>
                            <li><a href="/purchaseprojects/list"><span class="sub-item">Projets d’Achat</span></a></li>
                            <li><a href="/returns"><span class="sub-item">Retours</span></a></li>
                            <li><a href="/invoices"><span class="sub-item">Factures</span></a></li>
                            <li><a href="/notes"><span class="sub-item">Avoirs</span></a></li>
                        </ul>
                    </div>
                </li>

                <!-- Comptabilité -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#compta" aria-expanded="false">
                        <i class="fas fa-balance-scale"></i><p>Comptabilité</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="compta">
                        <ul class="nav nav-collapse">
                            <li><a href="{{ route('generalaccounts.index') }}"><span class="sub-item">Plan Comptable</span></a></li>
                            <li><a href="{{ route('payments.index') }}"><span class="sub-item">Règlements</span></a></li>
                        </ul>
                    </div>
                </li>

                <!-- Stock -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#stock" aria-expanded="false">
                        <i class="fas fa-warehouse"></i><p>Stock</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="stock">
                        <ul class="nav nav-collapse">
                            <li><a href="/receptions"><span class="sub-item">Réceptions</span></a></li>
                            <li><a href="/articles"><span class="sub-item">Articles</span></a></li>
                            <li><a href="/planification-tournee"><span class="sub-item">Suivi Livraisons</span></a></li>
                        </ul>
                    </div>
                </li>

                <!-- Référentiel -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#referentiel" aria-expanded="false">
                        <i class="fas fa-users"></i><p>Référentiel</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="referentiel">
                        <ul class="nav nav-collapse">
                            <li><a href="/customers"><span class="sub-item">Clients</span></a></li>
                            <li><a href="/suppliers"><span class="sub-item">Fournisseurs</span></a></li>
                        </ul>
                    </div>
                </li>

                @include('partials.portal_orders_menu')

                <!-- Paramètres -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#parametres" aria-expanded="false">
                        <i class="fas fa-cogs"></i><p>Paramètres</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="parametres">
                        <ul class="nav nav-collapse">
                            <li><a href="/setting"><span class="sub-item">Configuration</span></a></li>
                            <li><a href="{{ route('admin.golda.index') }}"><span class="sub-item">Import GOLDA</span></a></li>
                        </ul>
                    </div>
                </li>

                <!-- Outils -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#outils" aria-expanded="false">
                        <i class="fab fa-skyatlas"></i><p>Outils</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="outils">
                        <ul class="nav nav-collapse">
                            <li><a href="/analytics"><span class="sub-item">Analytics</span></a></li>
                            <li><a href="/tecdoc"><span class="sub-item">TecDoc</span></a></li>
                            <li><a href="/voice"><span class="sub-item">NEGOBOT</span></a></li>
                        </ul>
                    </div>
                </li>

                <!-- Assistance -->
<li class="nav-item">
    <a href="/contact">
        <i class="fas fa-headset"></i>
        <p>Assistance</p>
    </a>
</li>


                <!-- Déconnexion -->
                <li class="nav-item">
                    <a href="{{ route('logout.admin') }}" class="nav-link"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt"></i><p>Déconnexion</p>
                    </a>
                    <form id="logout-form" action="{{ route('logout.admin') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>

            </ul>
        </div>
    </div>
</div>
<!-- End Sidebar -->


        <div class="main-panel">
            <div class="main-header">
                <div class="main-header-logo">
                    <div class="logo-header" data-background-color="dark">
                        <a href="/" class="logo">
                            <img src="{{ asset('assets/img/logop.png') }}" alt="navbar brand" class="navbar-brand" height="20" />
                        </a>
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


                              <!-- test quick action  -->

                              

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
                  <a
                    class="nav-link"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <i class="fas fa-layer-group"></i>
                  </a>
                  <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                      <span class="title mb-1">Actions Rapides</span>
                      <!-- <span class="subtitle op-7">Liens Utiles</span> -->
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                      <div class="quick-actions-items">
                        <div class="row m-0">

                                                  <a class="col-6 col-md-4 p-0" href="/articles">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-success rounded-circle"
                              >
                                <i class="fas fa-sitemap"></i>
                              </div>
                              <span class="text">Articles</span>
                            </div>
                          </a>

                                                                            <a class="col-6 col-md-4 p-0" href="/customers">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-primary rounded-circle"
                              >
                                <i class="fas fa-users"></i>
                              </div>
                              <span class="text">Clients</span>
                            </div>
                          </a>


                                                                                                      <a class="col-6 col-md-4 p-0" href="/suppliers">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-secondary rounded-circle"
                              >
                                <i class="fas fa-user-tag"></i>
                              </div>
                              <span class="text">Fournisseurs</span>
                            </div>
                          </a>



                          <a class="col-6 col-md-4 p-0" href="/delivery_notes/list">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-danger rounded-circle">
                                <i class="fa fa-cart-plus"></i>
                              </div>
                              <span class="text">Commandes Ventes</span>
                            </div>
                          </a>

                          <a class="col-6 col-md-4 p-0" href="/salesinvoices">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-warning rounded-circle"
                              >
                                <i class="fas fa-file-invoice-dollar"></i>
                              </div>
                              <span class="text">Factures Ventes</span>
                            </div>
                          </a>

                          <a class="col-6 col-md-4 p-0" href="/generalaccounts">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-money-check-alt"></i>
                              </div>
                              <span class="text">Plan Comptable</span>
                            </div>
                          </a>

                          <a class="col-6 col-md-4 p-0" href="/purchases/list">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-success rounded-circle"
                              >
                                <i class="fa fa-cart-plus"></i>
                              </div>
                              <span class="text">Commandes Achats</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="/invoices">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-primary rounded-circle"
                              >
                                <i class="fas fa-file-invoice-dollar"></i>
                              </div>
                              <span class="text">Factures Achats</span>
                            </div>
                          </a>

                          <a class="col-6 col-md-4 p-0" href="/paymentlist">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-secondary rounded-circle"
                              >
                                <i class="fas fa-credit-card"></i>
                              </div>
                              <span class="text">Paiements</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                        <!-- fin test quick action  -->


                            <li class="nav-item topbar-user dropdown hidden-caret">
                                <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                    <div class="avatar-sm">
                                        <img src="{{ asset('assets/img/avatar.png') }}" alt="..." class="avatar-img rounded-circle" />
                                    </div>
                                    <span class="profile-username">
                                        <span class="fw-bold">{{ Auth::user()->name }}</span>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-user animated fadeIn">
                                    <div class="dropdown-user-scroll scrollbar-outer">
                                        <li>
                                            <div class="user-box">
                                                <div class="avatar-lg">
                                                    <img src="{{ asset('assets/img/avatar.png') }}" alt="image profile" class="avatar-img rounded" />
                                                </div>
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
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                   
                    

                    <div class="lh-bar">
    <h4 class="lh-title"><i class="fas fa-truck text-primary"></i> Bons de livraison</h4>
    <div class="lh-btns">
        <a href="{{ route('sales.delivery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Nouvelle commande
        </a>
        <a href="{{ route('salesinvoices.create_grouped') }}" class="btn btn-outline-primary"
           title="Collecte tous les BL et retours non facturés d'un client pour générer une seule facture groupée. Très utile pour les factures de fin de mois des garages, professionnels ou clients réguliers.">
            <i class="fas fa-layer-group"></i> Facture groupée
        </a>

        <a href="/devislist" class="btn btn-outline-secondary">
            <i class="fas fa-file-alt"></i> Devis
        </a>
        <a href="{{ route('sales.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i> Commandes vente
        </a>
        <a href="{{ route('salesinvoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-file-invoice-dollar"></i> Factures
        </a>


        <a href="{{ route('delivery_notes.returns.free.create') }}" class="btn btn-outline-danger">
            <i class="fas fa-undo-alt"></i> Retour libre
        </a>
    </div>
</div>


<hr>

<form method="GET" action="{{ route('delivery_notes.list') }}" class="lh-filters">
    <div class="lh-field lh-wide">
        <select name="numclient" class="form-select select2-filter">
            <option value="">Clients (Tous)</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->code }}" {{ request('numclient') == $customer->code ? 'selected' : '' }}>{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <i class="fas fa-hashtag lh-ico"></i>
        <input type="text" name="search_bl" class="form-control" placeholder="N° BL" value="{{ request('search_bl') }}">
    </div>

    <div class="lh-field">
        <select name="vendeur" class="form-select select2-filter">
            <option value="">Vendeurs (Tous)</option>
            @foreach($vendeurs as $vendeur)
                <option value="{{ $vendeur }}" {{ request('vendeur') == $vendeur ? 'selected' : '' }}>{{ $vendeur }}</option>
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
        <select name="facture_status" class="form-select select2-filter">
            <option value="">Facturation (Tous)</option>
            <option value="facture" {{ request('facture_status') == 'facture' ? 'selected' : '' }}>Facturés</option>
            <option value="non_facture" {{ request('facture_status') == 'non_facture' ? 'selected' : '' }}>Non facturés</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="status" class="form-select select2-filter">
            <option value="">Statut BL (Tous)</option>
            <option value="en_cours" {{ request('status') == 'en_cours' ? 'selected' : '' }}>En cours</option>
            <option value="expédié" {{ request('status') == 'expédié' ? 'selected' : '' }}>Expédié</option>
            <option value="annulé" {{ request('status') == 'annulé' ? 'selected' : '' }}>Annulé</option>
        </select>
    </div>

    <div class="lh-dates">
        <span>Du</span>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        <span>au</span>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-filter"></i> Filtrer
    </button>
    <a href="{{ route('delivery_notes.list') }}" class="btn btn-outline-secondary">
        <i class="fas fa-undo"></i> Réinitialiser
    </a>
</form>





                                                                                                    <!-- Pagination avec conservation des filtres -->
@php
    $qToday = now()->format('Y-m-d');
    $qKeep = request()->except(['page', 'status', 'facture_status', 'date_from', 'date_to', 'action']);
    $qOn = function ($f) use ($qToday) {
        $df = request('date_from'); $dt = request('date_to'); $st = request('status'); $fs = request('facture_status');
        switch ($f) {
            case 'today': return $df === $qToday && $dt === $qToday && !$st && !$fs;
            case 'toinvoice': return $st === 'expédié' && $fs === 'non_facture' && !$df && !$dt;
            case 'progress': return $st === 'en_cours' && !$fs && !$df && !$dt;
            default: return !$st && !$fs && !$df && !$dt;
        }
    };
@endphp
<div class="azv-quick">
    <a class="azv-q-a {{ $qOn('all') ? 'on' : '' }}" href="{{ route('delivery_notes.list', $qKeep) }}"><i class="fas fa-list"></i> Tous</a>
    <a class="azv-q-a {{ $qOn('today') ? 'on' : '' }}" href="{{ route('delivery_notes.list', array_merge($qKeep, ['date_from' => $qToday, 'date_to' => $qToday])) }}"><i class="fas fa-sun"></i> Aujourd'hui</a>
    <a class="azv-q-a {{ $qOn('toinvoice') ? 'on' : '' }}" href="{{ route('delivery_notes.list', array_merge($qKeep, ['status' => 'expédié', 'facture_status' => 'non_facture'])) }}"><i class="fas fa-file-invoice-dollar"></i> À facturer</a>
    <a class="azv-q-a {{ $qOn('progress') ? 'on' : '' }}" href="{{ route('delivery_notes.list', array_merge($qKeep, ['status' => 'en_cours'])) }}"><i class="fas fa-hourglass-half"></i> En cours</a>
</div>
@if($deliveryNotes->count() === 0)
    <div class="azv-load" style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px"><i class="fas fa-search" style="font-size:1.6rem;margin-bottom:8px"></i><div><b>Aucun bon de livraison ne correspond.</b></div><div class="azv-muted">Modifiez les filtres ou cliquez sur « Réinitialiser ».</div></div>
@endif

<div class="d-flex justify-content-center mt-3">
    {{ $deliveryNotes->appends(request()->query())->links() }}
</div>


                    @foreach ($deliveryNotes as $deliveryNote)
                    @php
                        $st = $deliveryNote->status;
                        $isProg = $st === 'en_cours'; $isShip = $st === 'expédié'; $isCancel = $st === 'annulé';
                        $isInv = (bool) $deliveryNote->invoiced;
                        $isLiv = $deliveryNote->status_livraison === 'livré';
                        $invLink = isset($invoiceByBl[$deliveryNote->id]) ? $invoiceByBl[$deliveryNote->id] : null;
                        $nbRet = $deliveryNote->salesReturns->count();
                        $veh = $deliveryNote->vehicle;
                        $accent = $isCancel ? '#dc2626' : ($isProg ? '#f59e0b' : ($isInv ? '#16a34a' : '#1d4ed8'));
                        $who = $deliveryNote->numdoc . ' · ' . ($deliveryNote->customer->name ?? '');
                    @endphp
                    <div class="card mb-3 azv-card" id="azv-card-{{ $deliveryNote->id }}" style="border-left:4px solid {{ $accent }}">
                        <div class="azv-head">
                            <div class="azv-info">
                                <div class="azv-line1">
                                    <span class="azv-num">{{ $deliveryNote->numdoc }}</span>
                                    <span class="azv-cust">{{ $deliveryNote->customer->name ?? 'Client inconnu' }}</span>
                                    <span class="azv-muted">{{ $deliveryNote->numclient }}</span>
                                    <span class="azv-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($deliveryNote->delivery_date)->format('d/m/Y') }}@if($deliveryNote->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $deliveryNote->created_at->format('H:i') }}</span>@endif</span>
                                </div>
                                <div class="azv-chips">
                                    @if($isProg)<span class="azv-chip azv-amber"><i class="fas fa-hourglass-half"></i> En cours</span>
                                    @elseif($isShip)<span class="azv-chip azv-green"><i class="fas fa-truck"></i> Expédié</span>
                                    @else<span class="azv-chip azv-red"><i class="fas fa-ban"></i> {{ ucfirst($st) }}</span>@endif
                                    @if(!$isCancel)
                                        @if($isLiv)<span class="azv-chip azv-green"><i class="fas fa-check-double"></i> Livré</span>@else<span class="azv-chip azv-outline"><i class="fas fa-dolly"></i> À livrer</span>@endif
                                        @if($isInv)
                                            @if($invLink)<a class="azv-chip azv-green" style="text-decoration:none" href="{{ route('salesinvoices.print', $invLink['id']) }}" target="_blank" title="Imprimer la facture"><i class="fas fa-file-invoice-dollar"></i> Facturé · {{ $invLink['numdoc'] }}</a>
                                            @else<span class="azv-chip azv-green"><i class="fas fa-file-invoice-dollar"></i> Facturé</span>@endif
                                        @elseif($isShip)<span class="azv-chip azv-amber"><i class="fas fa-file-invoice-dollar"></i> À facturer</span>@endif
                                    @endif
                                    @if($deliveryNote->salesOrder)<span class="azv-chip azv-blue" title="Commande de vente liée"><i class="fas fa-shopping-cart"></i> {{ $deliveryNote->salesOrder->numdoc ?? '-' }}</span>@endif
                                    @if($nbRet)<span class="azv-chip azv-red"><i class="fas fa-undo"></i> {{ $nbRet }} retour{{ $nbRet > 1 ? 's' : '' }}</span>@endif
                                    @if($veh && ($veh->license_plate || $veh->brand_name))<span class="azv-veh" title="Véhicule lié au BL"><i class="fas fa-car-side"></i> {{ trim($veh->license_plate) }}@if(trim($veh->brand_name . ' ' . $veh->model_name) !== '' && strcasecmp(trim($veh->brand_name . ' ' . $veh->model_name), trim($veh->license_plate)) !== 0) <span class="azv-veh-m">· {{ trim($veh->brand_name . ' ' . $veh->model_name) }}</span> @endif</span> @endif
                                    @if($deliveryNote->vendeur)<span class="azv-chip azv-outline"><i class="fas fa-user-tie"></i> {{ $deliveryNote->vendeur }}</span>@endif
                                </div>
                            </div>

                            <div class="azv-accent-wrap">
                                <div class="azv-total"><small>Total TTC</small><b>{{ number_format($deliveryNote->total_ttc, 2, ',', ' ') }} €</b></div>
                                <div class="azv-actions">
                                    @if($isProg)
                                        <a href="#" class="azv-btn azv-primary" data-azv-post="{{ route('delivery_notes.validate', $deliveryNote->id) }}" data-method="POST" data-icon="fa-check" data-tone="blue" data-title="Valider l'expédition ?" data-who="{{ $who }}" data-text="Le bon de livraison passera à « Expédié » et ne pourra plus être modifié." data-btn="Valider l'expédition"><i class="fas fa-check"></i> Valider l'expédition</a>
                                    @elseif($isShip && !$isInv)
                                        <a class="azv-btn azv-warn" href="{{ route('salesinvoices.create_direct', $deliveryNote->id) }}"><i class="fas fa-file-invoice-dollar"></i> Facturer</a>
                                    @endif
                                    <a class="azv-btn {{ ($isInv || $isCancel) ? 'azv-primary' : 'azv-icon' }}" href="{{ route('delivery_notes.print_single', $deliveryNote->id) }}" target="_blank" title="Imprimer le BL (PDF)"><i class="fas fa-print"></i>{!! ($isInv || $isCancel) ? ' Imprimer' : '' !!}</a>
                                    <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $deliveryNote->id }})"><i class="fas fa-list"></i> Détails</button>
                                    <div class="azv-dd">
                                        <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                        <div class="azv-menu azv-menu-right">
                                            <a href="{{ route('delivery_notes.print_single_noprice', $deliveryNote->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Imprimer bon de livraison (sans prix)</a>
                                            <a href="{{ route('delivery_notes.print_single', $deliveryNote->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Imprimer bon de livraison (avec les prix)</a>
                                            <a href="{{ route('delivery_notes.export_single', $deliveryNote->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                            <a href="#" data-toggle="modal" data-target="#sendEmailModal{{ $deliveryNote->id }}"><i class="fas fa-envelope"></i> Envoyer par mail</a>
                                            @if($isShip)<a href="#" data-toggle="modal" data-target="#commentModal" onclick="setCommentForm('{{ route('delivery_notes.shipping_note', $deliveryNote->id) }}', {{ $deliveryNote->id }})"><i class="fas fa-shipping-fast"></i> Bordereau d'envoi</a>@endif
                                        </div>
                                    </div>
                                    <div class="azv-dd">
                                        <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                        <div class="azv-menu azv-menu-right">
                                            @if($isProg)<a href="{{ route('delivery_notes.edit', $deliveryNote->id) }}"><i class="fas fa-edit"></i> Modifier le BL</a>@endif

                                            @if($isShip && !$isInv && !$nbRet && (auth()->user() && auth()->user()->hasPermission('correct_bl')))
    <a href="#" onclick="return azBlCorrect({{ $deliveryNote->id }});"><i class="fas fa-pen"></i> Corriger quantités / prix</a>
@endif

                                            @if(!$isCancel && $deliveryNote->status_livraison === 'non_livré')
                                                <a href="#" data-azv-post="{{ route('delivery_notes.ship', $deliveryNote->id) }}" data-method="POST" data-icon="fa-check-double" data-tone="green" data-title="Confirmer la livraison ?" data-who="{{ $who }}" data-text="Le bon de livraison sera marqué « Livré »." data-btn="Confirmer la livraison"><i class="fas fa-check-double"></i> Confirmer la livraison</a>
                                            @endif
                                            @if(!$isCancel && ($isShip || $isLiv))<a href="{{ route('delivery_notes.salesreturns.create', $deliveryNote->id) }}"><i class="fas fa-undo"></i> Créer un retour</a>@endif
                                            @foreach($deliveryNote->salesReturns as $return)<a href="{{ route('delivery_notes.salesreturns.show', $return->id) }}"><i class="fas fa-eye"></i> Retour {{ $return->numdoc }} ({{ ucfirst($return->type) }})</a>@endforeach
                                            <a href="{{ config('services.tournee.url', 'http://127.0.0.1:8001') }}/suivi/{{ $deliveryNote->numdoc }}" target="_blank"><i class="fas fa-route"></i> Suivi tournée</a>
                                            @if($isProg)
                                                <div class="azv-sep"></div>
                                                <a href="#" class="azv-danger" data-azv-post="{{ route('delivery_notes.cancel', $deliveryNote->id) }}" data-method="PUT" data-icon="fa-ban" data-tone="red" data-title="Annuler ce bon de livraison ?" data-who="{{ $who }}" data-text="Le stock sorti est remis en magasin. Cette action est définitive." data-btn="Annuler le BL"><i class="fas fa-ban"></i> Annuler le BL</a>
                                            @endif
                                            @if($isInv)
                                                <div class="azv-sep"></div>
                                                <a href="#" class="azv-danger" data-azv-post="{{ route('delivery_notes.mark_uninvoiced', $deliveryNote->id) }}" data-method="POST" data-icon="fa-undo" data-tone="red" data-title="Marquer ce BL comme non facturé ?" data-who="{{ $who }}" data-text="À utiliser seulement si la facture a été supprimée. Sinon le BL pourrait être facturé une deuxième fois." data-btn="Marquer non facturé"><i class="fas fa-undo"></i> Marquer non facturé</a>
                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                            <div id="lines-{{ $deliveryNote->id }}" class="card-body d-none bg-light">
                             <h6 class="fw-bold mb-3"><i class="fa fa-solid fa-car"></i> : {{ $deliveryNote->vehicle ? ($deliveryNote->vehicle->license_plate . ' (' . $deliveryNote->vehicle->brand_name . ' ' . $deliveryNote->vehicle->model_name . ')') : '-' }}</h6>

                                @if($deliveryNote->notes)
                                <h6 class="fw-bold mb-3">🧾 Note : {{$deliveryNote->notes}}</h6>
                                @endif
                                <!-- <h6 class="fw-bold mb-3">🧾 Lignes du bon de livraison</h6> -->
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>✓</th>
                                            <th>Code Article</th>
                                            <th>Désignation</th>
                                            <th>Qté Livrée</th>
                                            <th>PU HT</th>
                                            <th>Remise (%)</th>
                                            <th>Total Ligne</th>
                                            <th style="width:50px;" title="Tournée">🚚</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($deliveryNote->lines as $line)
                                            <tr>


                                            <td class="text-center p-1">
    <input type="checkbox"
           class="pointed-checkbox-bl"
           data-line-id="{{ $line->id }}"
           {{ $line->pointed ? 'checked' : '' }}
           style="width:14px;height:14px;cursor:pointer;">
</td>

                                                <td>{{ $line->article_code }}</td>
                                                <td>{{ $line->item->name ?? '-' }}</td>
                                                <td class="text-center">{{ $line->delivered_quantity }}</td>
                                                <td class="text-end">{{ number_format($line->unit_price_ht, 2, ',', ' ') }} €</td>
                                                <td class="text-end">{{ $line->remise }}%</td>
                                                <td class="text-end">{{ number_format($line->total_ligne_ht, 2, ',', ' ') }} €</td>
                                                <td class="text-center p-1">
                                                    <button type="button"
                                                            class="btn btn-tournee btn-sm btn-outline-primary"
                                                            style="min-width:38px;font-size:0.95rem;"
                                                            data-bl-id="{{ $deliveryNote->id }}"
                                                            data-bl-numdoc="{{ $deliveryNote->numdoc }}"
                                                            data-line-id="{{ $line->id }}"

                                                            data-customer-name="{{ $deliveryNote->customer->name ?? '' }}"
                                                            
                                                            data-article-code="{{ $line->article_code ?? '-' }}"
                                                            data-article-name="{{ $line->item->name ?? $line->description ?? $line->article_code }}"
                                                            data-quantity="{{ $line->delivered_quantity }}"
                                                            data-supplier-id="{{ $line->supplier_id ?? '' }}"
                                                            title="Ajouter à la tournée">
                                                        <i class="fas fa-truck"></i>
                                                    </button>
                                                    <span id="tournee-statut-bl-{{ $line->id }}" style="font-size:0.6rem;display:block;margin-top:1px;"></span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="text-end mt-3">
                                    <div class="p-3 bg-white border rounded d-inline-block">
                                        <strong>Total HT :</strong> {{ number_format($deliveryNote->total_ht, 2, ',', ' ') }} €<br>
                                        <strong>Total TTC :</strong> {{ number_format($deliveryNote->total_ttc, 2, ',', ' ') }} €
                                    </div>
                                </div>
                            </div>
                        </div>














                        
 <!-- test avec reference -->
<div class="modal fade" id="sendEmailModal{{ $deliveryNote->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('bl.sendEmail', $deliveryNote->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">📧 Envoyer le bon de livraison :  {{ $deliveryNote->numdoc }}</h5>
          <button type="button" class="btn-close" data-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Email principal -->
          <div class="form-group mb-2">
            <label>Email client</label>
            <input type="email" name="emails[]" class="form-control" value="{{ $deliveryNote->customer->email ?? '' }}" required>
          </div>

          <!-- Autres destinataires -->
          <div id="extraEmails{{ $deliveryNote->id }}"></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addEmailField({{ $deliveryNote->id }})">
            + Ajouter un autre destinataire
          </button>

          <!-- Message -->
          <div class="form-group mt-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="4">{{ \App\Models\EmailMessage::first()->messagefacturevente ?? 'Veuillez trouver ci-joint votre bon de livraison.' }}</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Envoyer</button>
        </div>
      </form>
    </div>
  </div>
</div>
 <!-- test avec reference -->
<script>
function addEmailField(id) {
    let container = document.getElementById('extraEmails' + id);
    let input = document.createElement('input');
    input.type = 'email';
    input.name = 'emails[]';
    input.placeholder = 'Autre email';
    input.classList.add('form-control','mt-2');
    container.appendChild(input);
}
</script>
<!-- end mail  -->




                    @endforeach
                </div>








                                                                                <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $deliveryNotes->appends(request()->query())->links() }}
</div>


            </div>



<!-- Modal pour le commentaire -->
            <div class="modal fade" id="commentModal" tabindex="-1" role="dialog" aria-labelledby="commentModalLabel" aria-hidden="true">
                <div class="modal-dialog" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="commentModalLabel">Ajouter un commentaire</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <form id="commentForm" method="POST" target="_blank">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="comment">Commentaire (facultatif)</label>
                                    <textarea class="form-control" id="comment" name="comment" rows="4" placeholder="Saisissez un commentaire (optionnel)"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Générer PDF</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- fin commentaire -->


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
        $(document).ready(function () {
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

        function toggleLines(id) {
            const section = document.getElementById('lines-' + id);
            section.classList.toggle('d-none');
            if (!section.classList.contains('d-none')) {
                loadTourneeStatutsBL(id);
            }
        }

        function loadTourneeStatutsBL(sourceId) {
            fetch('/tournee/lines/' + sourceId + '?source_type=bl')
                .then(function(r) { return r.json(); })
                .then(function(lines) {
                    var colorMap = {
                        'en_attente': 'secondary', 'assigné': 'primary',
                        'en_route': 'info', 'recupere': 'success',
                        'au_magasin': 'dark', 'probleme': 'danger'
                    };
                    lines.forEach(function(l) {
                        var span = document.getElementById('tournee-statut-bl-' + l.source_line_id);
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
                .catch(function() {});
        }



        function loadExistingLinesBL(blId) {
    var container = document.getElementById('tbl-existing-lines');
    var content   = document.getElementById('tbl-existing-content');
    content.innerHTML = '<small class="text-muted">Chargement...</small>';
    container.style.display = 'block';

    fetch('/tournee/lines/' + blId + '?source_type=bl')
        .then(function(r) { return r.json(); })
        .then(function(lines) {
            if (!lines.length) {
                container.style.display = 'none';
                return;
            }
            var html = '';
            lines.forEach(function(l) {
                html += '<div class="d-flex justify-content-between align-items-center py-1 border-bottom">'
                    + '<span style="font-size:0.75rem;">'
                    + '<strong style="font-family:monospace;">' + l.article_code + '</strong>'
                    + ' — ' + l.slot_label + ' ' + l.date_tournee
                    + ' <span class="badge bg-' + l.statut_color + ' ms-1">' + l.statut_label + '</span>'
                    + (l.chauffeur ? ' 👤 ' + l.chauffeur : '')
                    + '</span>'
                    + '<button class="btn btn-remove-tournee-bl ms-2"'
                    + ' data-line-id="' + l.id + '"'
                    + ' style="background:#fee2e2;border:1px solid #fca5a5;color:#dc2626;border-radius:6px;'
+ 'font-size:0.7rem;font-weight:600;padding:3px 8px;cursor:pointer;">'
+ '🗑 Retirer</button>'
                    + '</div>';
            });
            content.innerHTML = html;
        })
        .catch(function() { container.style.display = 'none'; });
}

// Supprimer une ligne BL de la tournée
document.addEventListener('click', function(e) {
    var btn = e.target.closest('.btn-remove-tournee-bl');
    if (!btn) return;
    if (!confirm('Retirer cette ligne de la tournée ?')) return;

    var lineId = btn.getAttribute('data-line-id');
    var csrf   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/tournee/lines/' + lineId, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrf }
    })
    .then(function(r) { return r.json(); })
    
    .then(function(d) {
    if (d.success) {
        var blId = document.getElementById('tbl-numdoc') 
            ? document.getElementById('tbl-numdoc').getAttribute('data-bl-id') 
            : null;
        if (blId) loadExistingLinesBL(blId);
        else btn.closest('.d-flex').remove();
    }
});

});



         function setCommentForm(url, id) {
            document.getElementById('commentForm').action = url;
                        document.getElementById('comment').value = ''; // Réinitialiser le champ de commentaire

        }
    </script>

    {{-- ════ MODAL TOURNÉE BL ════ --}}
    <div class="modal fade" id="tourneeBLModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#1a2b4a,#2d4a8a);">
                    <h5 class="modal-title mb-0" style="font-size:0.95rem;">
                        <i class="fas fa-route me-2"></i> Ajouter à la tournée
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3 py-2 px-3">
                        <strong id="tbl-article-code" style="font-family:monospace;font-size:1rem;color:#0040c0;background:#eef4ff;padding:2px 8px;border-radius:3px;border-left:3px solid #0040c0;"></strong>
                        <div id="tbl-article-name" class="text-muted" style="font-size:0.82rem;margin-top:3px;"></div>
                        <div style="font-size:0.78rem;margin-top:3px;">
                            BL : <strong id="tbl-numdoc"></strong> &nbsp;|&nbsp; Qté : <strong id="tbl-qty"></strong>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-industry me-1 text-warning"></i> Fournisseur <span class="text-danger">*</span>
                            </label>
                            <select id="tbl-supplier" class="form-control form-control-sm select2-bl" required style="width:100%;">
                                <option value="">-- Choisir le fournisseur --</option>
                                @foreach(\App\Models\Supplier::where('has_b2b', true)->orderBy('name')->get() as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}@if($supplier->city) — {{ $supplier->city }}@endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-user me-1 text-info"></i> Chauffeur <small class="text-muted">(optionnel)</small>
                            </label>
                            <select id="tbl-chauffeur" class="form-control form-control-sm">
                                <option value="" selected>⏳ À affecter (dispatcher assignera)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-calendar me-1 text-danger"></i> Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="tbl-date" class="form-control form-control-sm" value="{{ today()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-clock me-1 text-success"></i> Créneau <span class="text-danger">*</span>
                            </label>
                            
                            {{-- APRÈS --}}
<div id="tbl-slot-loading" class="text-muted" style="font-size:0.8rem;">
    <i class="fas fa-spinner fa-spin me-1"></i> Chargement des créneaux...
</div>
<div id="tbl-slot-closed" class="alert alert-danger py-2 px-3" style="display:none;font-size:0.82rem;">
    <i class="fas fa-ban me-1"></i>
    <strong id="tbl-slot-closed-msg"></strong>
</div>
<div id="tbl-slot-options" class="d-flex flex-wrap gap-2 mt-1" style="display:none;"></div>
<div id="tbl-slot-warning" class="alert alert-warning py-1 px-2 mt-2" style="display:none;font-size:0.75rem;">
    <i class="fas fa-exclamation-triangle me-1"></i>
    <strong>Créneau modifié</strong> — vous prenez la responsabilité de ce changement.
</div>

                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Quantité</label>
                            <input type="number" id="tbl-quantity" class="form-control form-control-sm" min="1" value="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Note (optionnel)</label>
                            <textarea id="tbl-notes" class="form-control form-control-sm" rows="2"
          placeholder="Ex: demander au comptoir, pièce urgente..."></textarea>
<button type="button"
        onclick="document.getElementById('tbl-notes').value='🚪 Livraison: ' + this.getAttribute('data-customer'); this.style.background='#dcfce7'; this.style.border='2px solid #86efac'; this.style.color='#166534'; this.style.boxShadow='none'; this.innerHTML='✅ Noté — Livraison directe au client';"
        data-customer=""
        id="btn-livraison-directe-bl"
        style="background:#ef4444;border:2px solid #b91c1c;color:#fff;border-radius:8px;
               padding:8px 14px;font-size:0.85rem;font-weight:700;cursor:pointer;margin-top:6px;
               box-shadow:0 0 0 3px rgba(239,68,68,.35);letter-spacing:.02em;">
    🚪 Livraison directe au client
</button>

                        </div>
                    </div>

                    <div id="tbl-existing-lines" class="mt-3" style="display:none;">
    <hr class="my-2">
    <small class="fw-bold text-muted" style="font-size:0.75rem;">
        <i class="fas fa-list me-1"></i>Déjà en tournée pour ce BL :
    </small>
    <div id="tbl-existing-content" class="mt-1"></div>
</div>

                    <div id="tbl-error" class="alert alert-danger mt-2 py-2" style="display:none;font-size:0.82rem;"></div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                    <button type="button" id="tbl-submit" class="btn btn-warning btn-sm px-4">
                        <i class="fas fa-route me-1"></i> Ajouter à la tournée
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
    (function () {
        var currentBLLine = {};

        // Charger les chauffeurs
        function loadChauffeursBL() {
            fetch('{{ route("tournee.chauffeurs") }}')
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    var sel = document.getElementById('tbl-chauffeur');
                    sel.innerHTML = '<option value="">⏳ À affecter (dispatcher assignera)</option>';
                    data.forEach(function(c) {
                        sel.innerHTML += '<option value="' + c.id + '">' + c.name + (c.phone ? ' — ' + c.phone : '') + '</option>';
                    });
                })
                .catch(function() {
                    document.getElementById('tbl-chauffeur').innerHTML = '<option value="">Serveur indisponible</option>';
                });
        }
        loadChauffeursBL();


        // ── Créneaux dynamiques BL ──────────────────────────────
var autoSlotBL = null;

function loadCreneauxBL(date) {
    var url     = '/tournee/parametres' + (date ? '?date=' + date : '');
    var loading = document.getElementById('tbl-slot-loading');
    var closed  = document.getElementById('tbl-slot-closed');
    var options = document.getElementById('tbl-slot-options');
    var submit  = document.getElementById('tbl-submit');

    loading.style.display = 'block';
    closed.style.display  = 'none';
    options.style.display = 'none';
    submit.disabled       = false;

    fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            loading.style.display = 'none';

            // Si plus de créneaux aujourd'hui → basculer sur demain
           if (data.pour_demain) {
                document.getElementById('tbl-date').value = data.date;
                if (data.message) {
                    var info = document.createElement('div');
                    info.className = 'alert alert-info py-1 px-2 mb-2';
                    info.style.fontSize = '0.78rem';
                    info.innerHTML = '<i class="fas fa-info-circle me-1"></i>' + data.message;
                    document.getElementById('tbl-slot-loading').insertAdjacentElement('afterend', info);
                    setTimeout(function() { if(info.parentNode) info.parentNode.removeChild(info); }, 5000);
                }
                loadCreneauxBL(data.date);
                return;
            }

            if (!data.is_open) {
                closed.style.display = 'block';
                document.getElementById('tbl-slot-closed-msg').textContent = data.message || 'Fermé ce jour';
                submit.disabled = true;
                return;
            }

            var creneaux = (data.creneaux_dispo && data.creneaux_dispo.length)
                ? data.creneaux_dispo : data.creneaux;

            if (!creneaux || !creneaux.length) {
                closed.style.display = 'block';
                document.getElementById('tbl-slot-closed-msg').textContent = 'Plus de créneau disponible';
                submit.disabled = true;
                return;
            }

            autoSlotBL = data.creneau_suggere;
            options.innerHTML = '';
            var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};

            creneaux.forEach(function(c, i) {
                var isDefault = (c.label === autoSlotBL);
                var div = document.createElement('div');
                div.className = 'form-check';
                div.innerHTML =
                    '<input class="form-check-input" type="radio" name="tbl-slot" id="tbl-slot-' + i + '" value="' + c.label + '"' + (isDefault ? ' checked' : '') + '>' +
                    '<label class="form-check-label" for="tbl-slot-' + i + '" style="font-size:0.82rem;">' +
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
            var defaults = [{label:'9h-11h'},{label:'11h-12h'},{label:'13h-14h'},{label:'15h-16h'},{label:'17h-18h'}];
            var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};
            defaults.forEach(function(c, i) {
                var div = document.createElement('div');
                div.className = 'form-check';
                div.innerHTML = '<input class="form-check-input" type="radio" name="tbl-slot" id="tbl-slot-' + i + '" value="' + c.label + '"' + (i===0?' checked':'') + '>' +
                    '<label class="form-check-label" for="tbl-slot-' + i + '" style="font-size:0.82rem;">' + icons[c.label] + ' ' + c.label + '</label>';
                options.appendChild(div);
            });
        });
}

// Détecter changement manuel du créneau
document.addEventListener('change', function(e) {
    if (e.target && e.target.name === 'tbl-slot') {
        var warning = document.getElementById('tbl-slot-warning');
        warning.style.display = (e.target.value !== autoSlotBL) ? 'block' : 'none';
    }
});


        // Ouvrir le modal
        document.addEventListener('click', function(e) {
            var btn = e.target.closest('.btn-tournee');
            if (!btn) return;

            currentBLLine = {
                blId:        btn.getAttribute('data-bl-id'),
                numdoc:      btn.getAttribute('data-bl-numdoc'),
                lineId:      btn.getAttribute('data-line-id'),
                articleCode: btn.getAttribute('data-article-code'),
                articleName: btn.getAttribute('data-article-name'),
                quantity:    btn.getAttribute('data-quantity'),
                supplierId:  btn.getAttribute('data-supplier-id') || '',
                customerName: btn.getAttribute('data-customer-name') || '',
            };

            document.getElementById('tbl-article-code').textContent = currentBLLine.articleCode;
            document.getElementById('tbl-article-name').textContent = currentBLLine.articleName;
            document.getElementById('tbl-numdoc').textContent       = currentBLLine.numdoc;
            
            document.getElementById('tbl-numdoc').setAttribute('data-bl-id', currentBLLine.blId);

            document.getElementById('tbl-qty').textContent          = currentBLLine.quantity;
            document.getElementById('tbl-quantity').value           = currentBLLine.quantity;
            document.getElementById('tbl-error').style.display      = 'none';
            document.getElementById('tbl-notes').value              = '';
            document.getElementById('tbl-supplier').value           = currentBLLine.supplierId || '';
            var btnLivraisonBL = document.getElementById('btn-livraison-directe-bl');
if (btnLivraisonBL) btnLivraisonBL.setAttribute('data-customer', currentBLLine.customerName || '');



            loadCreneauxBL(document.getElementById('tbl-date').value);
document.getElementById('tbl-date').addEventListener('change', function() {
    loadCreneauxBL(this.value);
});

            $('#tourneeBLModal').modal('show');
            loadExistingLinesBL(currentBLLine.blId);

            // Initialiser select2 après ouverture du modal
            setTimeout(function() {
                if ($('#tbl-supplier').hasClass('select2-hidden-accessible')) {
                    $('#tbl-supplier').select2('destroy');
                }
                $('#tbl-supplier').select2({
                    width: '100%',
                    placeholder: 'Rechercher un fournisseur...',
                    allowClear: true,
                    dropdownParent: $('#tourneeBLModal'),
                    language: { noResults: function() { return 'Aucun fournisseur trouvé'; } }
                });
                if (currentBLLine.supplierId) {
                    $('#tbl-supplier').val(currentBLLine.supplierId).trigger('change');
                }
            }, 350);
        });

        // Soumettre
        document.getElementById('tbl-submit').addEventListener('click', function() {
            var supplierId  = document.getElementById('tbl-supplier').value;
            var chauffeurId = document.getElementById('tbl-chauffeur').value;
            var date        = document.getElementById('tbl-date').value;
            var slotEl      = document.querySelector('input[name="tbl-slot"]:checked');
            var slot        = slotEl ? slotEl.value : 'matin';
            var errorDiv    = document.getElementById('tbl-error');

            errorDiv.style.display = 'none';
            if (!supplierId) { errorDiv.textContent = 'Veuillez choisir un fournisseur.'; errorDiv.style.display = 'block'; return; }
            if (!date)       { errorDiv.textContent = 'Veuillez choisir une date.';       errorDiv.style.display = 'block'; return; }

            var btn = this;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Envoi...';

            var csrfMeta = document.querySelector('meta[name="csrf-token"]') || document.querySelector('input[name="_token"]');
            var csrf = csrfMeta ? (csrfMeta.getAttribute('content') || csrfMeta.value) : $('meta[name="csrf-token"]').attr('content') || '';

            fetch('{{ route("tournee.store") }}', {
                method: 'POST',
                credentials: 'same-origin',
headers: { 
    'Content-Type': 'application/json', 
    'X-CSRF-TOKEN': csrf,
    'X-Requested-With': 'XMLHttpRequest'
},
                body: JSON.stringify({
                    invoice_id:      currentBLLine.blId,
                    invoice_line_id: currentBLLine.lineId,
                    article_code:    currentBLLine.articleCode,
                    article_name:    currentBLLine.articleName,
                    quantity:        document.getElementById('tbl-quantity').value,
                    supplier_id:     supplierId,
                    chauffeur_id:    (chauffeurId && chauffeurId !== '') ? chauffeurId : null,
                    date_tournee:    date,
                    slot:            slot,
                    notes:           document.getElementById('tbl-notes').value,
                    source_type:     'bl',
                })
            })
            .then(function(r) { return r.json(); })
            .then(function(d) {
                if (d.success) {
                    var statut = document.getElementById('tournee-statut-bl-' + currentBLLine.lineId);
                    if (statut) statut.innerHTML = '<span class="badge badge-warning" style="font-size:0.6rem;">🚚</span>';
                    
                    
                    $('#tourneeBLModal').modal('hide');
                    var toast = document.createElement('div');
                    toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;';
                    toast.innerHTML = '<div class="alert alert-success shadow-lg d-flex align-items-center mb-0" style="border-radius:8px;"><i class="fas fa-check-circle me-2"></i>' + d.message + '</div>';
                    document.body.appendChild(toast);
                    setTimeout(function() { toast.remove(); }, 4000);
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
                btn.innerHTML = '<i class="fas fa-route me-1"></i> Ajouter à la tournée';
            });
        });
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







// ── Pointage lignes BL ───────────────────────────────────
document.addEventListener('change', function(e) {
    if (!e.target.classList.contains('pointed-checkbox-bl')) return;
    var lineId = e.target.getAttribute('data-line-id');
    var csrf   = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch('/delivery-note-lines/' + lineId + '/toggle-pointed', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf }
    })
    .then(function(r) { return r.json(); })
    .then(function(d) {
        if (!d.success) e.target.checked = !e.target.checked;
    })
    .catch(function() { e.target.checked = !e.target.checked; });
});
</script>




    <script>window.AZV_CFG = {csrf: {!! json_encode(csrf_token()) !!}};</script>
    @include('partials.azv_ui')

    @include('partials.bl_correction')
</body>
</html>