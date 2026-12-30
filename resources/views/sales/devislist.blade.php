<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Liste des Devis</title>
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



        @keyframes blink {
    50% {
        opacity: 0;
    }
}

.blinking-btn {
    animation: blink 1.5s infinite;
}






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
    <h4 class="lh-title"><i class="fas fa-file-alt text-primary"></i> Devis</h4>
    <div class="lh-btns">
        <a href="{{ route('sales.delivery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Nouvelle commande
        </a>

        <a href="{{ route('salesinvoices.create_grouped') }}" class="btn btn-outline-primary"
           title="Collecte tous les BL et retours non facturés d'un client pour générer une seule facture groupée">
            <i class="fas fa-layer-group"></i> Facture groupée
        </a>
        <a href="{{ route('delivery_notes.returns.free.create') }}" class="btn btn-outline-danger">
            <i class="fas fa-undo-alt"></i> Retour libre
        </a>

        <a href="{{ route('sales.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-shopping-cart"></i> Commandes vente
        </a>
        <a href="{{ route('delivery_notes.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-truck"></i> Bons de livraison
        </a>
        <a href="{{ route('salesinvoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-file-invoice-dollar"></i> Factures
        </a>
    </div>
</div>


<hr>

<form method="GET" action="{{ route('sales.devislist') }}" class="lh-filters">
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
        <input type="text" name="numdoc" class="form-control" placeholder="N° devis" value="{{ request('numdoc') }}">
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
        <select name="status" class="form-select select2-filter">
            <option value="">Statut (Tous)</option>
            <option value="Devis" {{ request('status') == 'Devis' ? 'selected' : '' }}>Devis</option>
            <option value="brouillon" {{ request('status') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
            <option value="validée" {{ request('status') == 'validée' ? 'selected' : '' }}>Validée</option>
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
    <a href="{{ route('sales.devislist') }}" class="btn btn-outline-secondary">
        <i class="fas fa-undo"></i> Réinitialiser
    </a>
</form>




@php
    $qToday = now()->format('Y-m-d'); $q7 = now()->subDays(6)->format('Y-m-d');
    $qKeep = request()->except(['page', 'date_from', 'date_to']);
    $df = request('date_from'); $dt = request('date_to');
    $qAll = !$df && !$dt; $qT = $df === $qToday && $dt === $qToday; $q7on = $df === $q7 && $dt === $qToday;
@endphp
<div class="azv-quick">
    <a class="azv-q-a {{ $qAll ? 'on' : '' }}" href="{{ route('sales.devislist', $qKeep) }}"><i class="fas fa-list"></i> Tous</a>
    <a class="azv-q-a {{ $qT ? 'on' : '' }}" href="{{ route('sales.devislist', array_merge($qKeep, ['date_from' => $qToday, 'date_to' => $qToday])) }}"><i class="fas fa-sun"></i> Aujourd'hui</a>
    <a class="azv-q-a {{ $q7on ? 'on' : '' }}" href="{{ route('sales.devislist', array_merge($qKeep, ['date_from' => $q7, 'date_to' => $qToday])) }}"><i class="fas fa-calendar-alt"></i> 7 derniers jours</a>
</div>
@if($sales->count() === 0)
    <div class="azv-load" style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px"><i class="fas fa-search" style="font-size:1.6rem;margin-bottom:8px"></i><div><b>Aucun devis ne correspond.</b></div><div class="azv-muted">Modifiez les filtres ou cliquez sur « Réinitialiser ».</div></div>
@endif
                                                                <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $sales->appends(request()->query())->links() }}
</div>


                    @foreach ($sales as $order)
                        @php
                            $isConv = in_array($order->status, ['Devis', 'brouillon']);
                            $veh = $order->vehicle;
                            $nbL = $order->lines->count();
                            $who = $order->numdoc . ' · ' . ($order->customer->name ?? '');
                            $accent = $isConv ? '#1d4ed8' : '#94a3b8';
                        @endphp
                        <div class="card mb-3 azv-card" id="azv-card-{{ $order->id }}" style="border-left:4px solid {{ $accent }}">
                            <div class="azv-head">
                                <div class="azv-info">
                                    <div class="azv-line1">
                                        <span class="azv-num">{{ $order->numdoc }}</span>
                                        <span class="azv-cust">{{ $order->customer->name ?? 'Client inconnu' }}</span>
                                        <span class="azv-muted">{{ $order->numclient }}</span>
                                        <span class="azv-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}@if($order->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $order->created_at->format('H:i') }}</span>@endif</span>
                                    </div>
                                    <div class="azv-chips">
                                        @if($isConv)<span class="azv-chip azv-blue"><i class="fas fa-file-alt"></i> Devis{{ $order->status === 'brouillon' ? ' (brouillon)' : '' }}</span>@else<span class="azv-chip azv-gray">{{ ucfirst($order->status) }}</span>@endif
                                        <span class="azv-chip azv-outline"><i class="fas fa-list-ul"></i> {{ $nbL }} ligne{{ $nbL > 1 ? 's' : '' }}</span>
                                        @if($veh && ($veh->license_plate || $veh->brand_name))<span class="azv-veh" title="Véhicule lié au devis"><i class="fas fa-car-side"></i> {{ trim($veh->license_plate) }}@if(trim($veh->brand_name . ' ' . $veh->model_name) !== '' && strcasecmp(trim($veh->brand_name . ' ' . $veh->model_name), trim($veh->license_plate)) !== 0) <span class="azv-veh-m">· {{ trim($veh->brand_name . ' ' . $veh->model_name) }}</span> @endif</span> @endif
                                        @if($order->vendeur)<span class="azv-chip azv-outline"><i class="fas fa-user-tie"></i> {{ $order->vendeur }}</span>@endif
                                    </div>
                                </div>

                                <div class="azv-accent-wrap">
                                    <div class="azv-total"><small>Total TTC</small><b>{{ number_format($order->total_ttc, 2, ',', ' ') }} €</b></div>
                                    <div class="azv-actions">
                                        @if($isConv)
                                            <a href="#" class="azv-btn azv-primary" data-azv-post="{{ route('sales.convert-devis', $order->id) }}" data-method="POST" data-fields='{"status":"brouillon"}' data-icon="fa-arrow-right" data-tone="blue" data-title="Convertir en commande de vente ?" data-who="{{ $who }}" data-text="Un nouveau numéro de commande est généré et le devis quitte cette liste. La commande reste en brouillon, à valider ensuite." data-btn="Convertir en commande"><i class="fas fa-arrow-right"></i> Convertir en commande</a>
                                        @endif
                                        <a class="azv-btn {{ $isConv ? 'azv-icon' : 'azv-primary' }}" href="{{ route('sales.print_single', $order->id) }}" target="_blank" title="Imprimer le devis (PDF)"><i class="fas fa-print"></i>{!! $isConv ? '' : ' Imprimer' !!}</a>
                                        <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $order->id }})"><i class="fas fa-list"></i> Détails</button>
                                        <div class="azv-dd">
                                            <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                            <div class="azv-menu azv-menu-right">
                                                <a href="{{ route('sales.print_single', $order->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Devis PDF</a>
                                                <a href="{{ route('sales.print_singlesansref', $order->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> PDF sans référence</a>
                                                <a href="{{ route('sales.export_single', $order->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                                <div class="azv-sep"></div>
                                                <a href="#" data-toggle="modal" data-target="#sendEmailModal{{ $order->id }}"><i class="fas fa-envelope"></i> Envoyer par mail (avec références)</a>
                                                <a href="#" data-toggle="modal" data-target="#sendEmailModalwithoutref{{ $order->id }}"><i class="far fa-envelope"></i> Envoyer par mail (sans références)</a>
                                            </div>
                                        </div>
                                        @if($isConv)
                                            <div class="azv-dd">
                                                <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                                <div class="azv-menu azv-menu-right">
                                                    <a href="{{ route('sales.edit', $order->id) }}"><i class="fas fa-edit"></i> Modifier le devis</a>
                                                    @if(\Illuminate\Support\Facades\Route::has('sales.devis.destroy'))
                                                        <a href="#" class="azv-danger" data-azv-post="{{ route('sales.devis.destroy', $order->id) }}" data-method="DELETE" data-icon="fa-trash-alt" data-tone="red" data-title="Supprimer ce devis ?" data-who="{{ $who }}" data-text="Suppression définitive : le devis et toutes ses lignes seront effacés, sans possibilité de les récupérer. Le numéro ne sera pas réutilisé." data-btn="Supprimer définitivement"><i class="fas fa-trash-alt"></i> Supprimer…</a>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div id="lines-{{ $order->id }}" class="card-body d-none bg-light">

                            <h6 class="fw-bold mb-3"><i class="fa fa-solid fa-car"></i> : {{ $order->vehicle ? ($order->vehicle->license_plate . ' (' . $order->vehicle->brand_name . ' ' . $order->vehicle->model_name . ')') : '-' }}                     @if($order->notes )<p> Note : {{ $order->notes ?? '-' }}</p> @endif
 </h6>


                                <!-- <h6 class="fw-bold mb-3">🧾 Lignes de la commande</h6> -->
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>Code Article</th>
                                            <th>Désignation</th>
                                            <th>Qté</th>
                                            <th>PU HT</th>
                                            <th>Remise (%)</th>
                                            <th>Total Ligne</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->lines as $line)
                                            <tr>
                                                <td>{{ $line->article_code }}</td>
                                                <td>{{ $line->item->name ?? '-' }}</td>
                                                <td class="text-center">{{ $line->ordered_quantity }}</td>
                                                <td class="text-end">{{ number_format($line->unit_price_ht, 2) }} €</td>
                                                <td class="text-end">{{ $line->remise }}%</td>
                                                <td class="text-end">{{ number_format($line->total_ligne_ht, 2) }} €</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="text-end mt-3">
                                    <div class="p-3 bg-white border rounded d-inline-block">
                                        <strong>Total HT :</strong> {{ number_format($order->total_ht, 2) }} €<br>
                                        <strong>Total TTC :</strong> {{ number_format($order->total_ttc, 2) }} €
                                    </div>
                                </div>
                            </div>
                        </div>



                        
<!-- Modal Send Email -->


 <!-- test avec reference -->
<div class="modal fade" id="sendEmailModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('salesorder.sendEmail', $order->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">📧 Envoyer avec référence :  {{ $order->numdoc }}</h5>
          <button type="button" class="btn-close" data-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Email principal -->
          <div class="form-group mb-2">
            <label>Email client</label>
            <input type="email" name="emails[]" class="form-control" value="{{ $order->customer->email ?? '' }}" required>
          </div>

          <!-- Autres destinataires -->
          <div id="extraEmails{{ $order->id }}"></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addEmailField({{ $order->id }})">
            + Ajouter un autre destinataire
          </button>

          <!-- Message -->
          <div class="form-group mt-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="4">{{ \App\Models\EmailMessage::first()->messagefacturevente ?? 'Veuillez trouver ci-joint votre Devis.' }}</textarea>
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


 <!-- test sans reference -->
<div class="modal fade" id="sendEmailModalwithoutref{{ $order->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('salesorder.sendEmailwithoutref', $order->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">📧 Envoyer sans référence :  {{ $order->numdoc }}</h5>
          <button type="button" class="btn-close" data-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Email principal -->
          <div class="form-group mb-2">
            <label>Email client</label>
            <input type="email" name="emails[]" class="form-control" value="{{ $order->customer->email ?? '' }}" required>
          </div>

          <!-- Autres destinataires -->
          <div id="extraEmails{{ $order->id }}"></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addEmailField({{ $order->id }})">
            + Ajouter un autre destinataire
          </button>

          <!-- Message -->
          <div class="form-group mt-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="4">{{ \App\Models\EmailMessage::first()->messagefacturevente ?? 'Veuillez trouver ci-joint votre Devis.' }}</textarea>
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
    {{ $sales->appends(request()->query())->links() }}
</div>


            </div>

            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <div class="copyright">
                        © AZ NEGOCE. All Rights Reserved.
                    </div>
                    <div>
                        by <a target="_blank" href="https://themewagon.com/">AZ NEGOCE</a>.
                    </div>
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
        }
    </script>
    <script>window.AZV_CFG = {csrf: {!! json_encode(csrf_token()) !!}};</script>
    @include('partials.azv_ui')
</body>
</html>
