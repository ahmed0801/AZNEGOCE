<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />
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






    <style>
#panierDropdown + .dropdown-menu {
    width: 900px; /* Adjust the width as needed */
    min-width: 350px; /* Ensure a minimum width */
    padding: 10px; /* Add padding to create space inside the dropdown */
    border-radius: 8px; /* Optional: Rounded corners for a cleaner look */
}

.panier-dropdown {
    width: 100%; /* Use full width of the parent container */
    min-width: 350px; /* Ensure minimum width */
}

.panier-dropdown .notif-item {
    padding: 10px; /* Add padding between items */
    margin-bottom: 5px; /* Space between items */
    border-bottom: 1px solid #ddd; /* Optional: Border between items */
}

.dropdown-title {
    font-weight: bold;
    margin-bottom: 10px; /* Space below the title */
}

.notif-scroll {
    padding: 10px; /* Add padding inside the scrollable area */
}

.notif-center {
    padding: 5px 0; /* Space around each notification */
}

.dropdown-footer {
    padding: 10px;
    border-top: 1px solid #ddd; /* Optional: Border to separate the footer */
}

.table {
    width: 100%;
    margin-bottom: 0;
}

.table th, .table td {
    text-align: center;
    vertical-align: middle;
}



.table-striped tbody tr:nth-child(odd) {
    background-color: #f2f2f2;
}

.btn-sm {
    padding: 0.2rem 0.5rem;
    font-size: 0.75rem;
}

.text-muted {
    font-size: 0.85rem;
}

.text-center {
    text-align: center;
}


.card {
    border-radius: 12px;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card h3 {
    font-size: 1.8rem;
    color: #007bff;
    margin-bottom: 1rem;
    font-weight: 700;
}

.card h6 {
    font-size: 1rem;
    color: #6c757d;
}

.card-body {
    padding: 2rem;
}

.card .text-info {
    color: #17a2b8 !important;
}



.card {
    border-radius: 12px;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card h3 {
    font-size: 1.8rem;
    color: #007bff;
    font-weight: 700;
}

.card h6 {
    font-size: 1rem;
    color: #6c757d;
}

.card-body {
    padding: 2rem;
}

.text-info {
    color: #17a2b8 !important;
}

.btn-primary {
    font-size: 1.1rem;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #0056b3;
    box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3);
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
                            <li><a href="{{ route('purchase_docs.create') }}"><span class="sub-item">Nouveau document</span></a></li>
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
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="index.html" class="logo">
                <img
                  src="{{ asset('assets/img/logop.png')}}"
                  alt="navbar brand"
                  class="navbar-brand"
                  height="20"
                />
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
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
                

 





              <!-- test panier -->
      

         
                
                
                

                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="{{ asset('assets/img/avatar.png')}}"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <!-- <span class="op-7">Hi,</span> -->
                      <span class="fw-bold">{{ Auth::user()->name}}</span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="{{ asset('assets/img/avatar.png')}}"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
<div class="u-text">
                            <h4>{{ Auth::user()->name}}</h4>

                            <p class="text-muted">{{ Auth::user()->email}}</p>
                            <a
                              href="/setting"
                              class="btn btn-xs btn-secondary btn-sm"
                              >Paramétres</a>

                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <!-- <a class="dropdown-item" href="#">My Profile</a> -->
                        <!-- <a class="dropdown-item" href="#">My Balance</a> -->
                        <!-- <div class="dropdown-divider"></div> -->

    <!-- Formulaire de déconnexion -->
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
          <!-- End Navbar -->
        </div>

       <div class="container">
    <div class="page-inner">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="lh-bar">
    <h4 class="lh-title"><i class="fas fa-clipboard-list text-primary"></i> Commandes d'achat</h4>
    <div class="lh-btns">
        <a href="{{ route('purchase_docs.create') }}" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Nouveau document d'achat</a>
        <a href="{{ route('receptions.index') }}" class="btn btn-outline-primary" title="Réceptions d'achat et facturation groupée"><i class="fas fa-dolly"></i> Réceptions</a>
        <a href="{{ route('invoices.list') }}" class="btn btn-outline-success"><i class="fas fa-file-invoice-dollar"></i> Factures</a>
    </div>
</div>

<form method="GET" action="{{ route('purchases.list') }}" class="lh-filters">

    <div class="lh-field lh-wide">
        <i class="fas fa-hashtag lh-ico"></i>
        <input type="text" name="q" class="form-control" placeholder="N° commande ou fournisseur" value="{{ request('q') }}">
    </div>

    <div class="lh-field lh-wide">
        <select name="supplier_id" class="form-select select2-filter">
            <option value="">Fournisseurs (Tous)</option>
            @foreach($suppliers as $supplier)
                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="status" class="form-select select2-filter">
            <option value="">Statut (Tous)</option>
        <option value="brouillon" {{ request('status') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
        <option value="validée" {{ request('status') == 'validée' ? 'selected' : '' }}>Validée</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="reception_status" class="form-select select2-filter">
            <option value="">Réception (Toutes)</option>
        <option value="a_recevoir" {{ request('reception_status') == 'a_recevoir' ? 'selected' : '' }}>À recevoir</option>
        <option value="partielle" {{ request('reception_status') == 'partielle' ? 'selected' : '' }}>Partiellement reçue</option>
        <option value="recue" {{ request('reception_status') == 'recue' ? 'selected' : '' }}>Reçue</option>
        </select>
    </div>

    <div class="lh-dates">
        <span>Du</span>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        <span>au</span>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrer</button>
    <button type="submit" name="action" value="export" formaction="{{ route('purchases.export') }}" class="btn btn-outline-success">
        <i class="fas fa-file-excel"></i> Exporter
    </button>
    <a href="{{ route('purchases.list') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i> Réinitialiser</a>
</form>


                                                                                                            <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $purchases->appends(request()->query())->links() }}
</div>




@php
    $qToday = now()->format('Y-m-d');
    $qKeep  = request()->except(['page', 'date_from', 'date_to', 'status', 'reception_status']);
    $qS = request('status'); $qR = request('reception_status'); $qDf = request('date_from'); $qDt = request('date_to');
    $qAll = !$qS && !$qR && !$qDf && !$qDt;
    $qT   = $qDf === $qToday && $qDt === $qToday && !$qS && !$qR;
    $qDr  = $qS === 'brouillon' && !$qR && !$qDf && !$qDt;
    $qRe  = $qS === 'validée' && $qR === 'a_recevoir' && !$qDf && !$qDt;
    $qPa  = $qR === 'partielle' && !$qDf && !$qDt;
    $qOk  = $qR === 'recue' && !$qDf && !$qDt;
@endphp
<div class="azv-quick">
    <a class="azv-q-a {{ $qAll ? 'on' : '' }}" href="{{ route('purchases.list', $qKeep) }}"><i class="fas fa-list"></i> Toutes</a>
    <a class="azv-q-a {{ $qT ? 'on' : '' }}" href="{{ route('purchases.list', array_merge($qKeep, ['date_from' => $qToday, 'date_to' => $qToday])) }}"><i class="fas fa-sun"></i> Aujourd'hui</a>
    <a class="azv-q-a {{ $qRe ? 'on' : '' }}" href="{{ route('purchases.list', array_merge($qKeep, ['status' => 'validée', 'reception_status' => 'a_recevoir'])) }}"><i class="fas fa-hourglass-half"></i> À recevoir</a>
    <a class="azv-q-a {{ $qPa ? 'on' : '' }}" href="{{ route('purchases.list', array_merge($qKeep, ['reception_status' => 'partielle'])) }}"><i class="fas fa-box"></i> Partielles</a>
    <a class="azv-q-a {{ $qOk ? 'on' : '' }}" href="{{ route('purchases.list', array_merge($qKeep, ['reception_status' => 'recue'])) }}"><i class="fas fa-box-open"></i> Reçues</a>
    <a class="azv-q-a {{ $qDr ? 'on' : '' }}" href="{{ route('purchases.list', array_merge($qKeep, ['status' => 'brouillon'])) }}"><i class="fas fa-pencil-ruler"></i> Brouillons</a>
</div>
@if($purchases->count() === 0)
    <div class="azv-load" style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px"><i class="fas fa-search" style="font-size:1.6rem;margin-bottom:8px"></i><div><b>Aucune commande ne correspond.</b></div><div class="azv-muted">Modifiez les filtres ou cliquez sur « Réinitialiser ».</div></div>
@endif

@php
    $azPar = \App\Models\ParametresAchat::first();
    $purchases->getCollection()->load('returns');
    $fq = function ($v) { $v = (float) $v; return rtrim(rtrim(number_format($v, 2, ',', ' '), '0'), ','); };
@endphp
        @foreach ($purchases as $purchase)
            @php
                $isBr  = $purchase->status === 'brouillon';
                $isVal = $purchase->status === 'validée';
                $rs    = $purchase->reception_status;
                $ord = 0; $rec = 0; $surplus = false;
                foreach ($purchase->lines as $zl) {
                    $zo = (float) $zl->ordered_quantity; $zr = (float) $zl->received_quantity;
                    $ord += $zo; $rec += min($zr, $zo);
                    if ($zr > $zo + 0.00001) $surplus = true;
                }
                $rest = max(0, $ord - $rec);
                $pct  = $ord > 0 ? (int) min(100, round($rec / $ord * 100)) : 0;
                $nbRec = $purchase->receptions->filter(function ($r) { return $r->status !== 'annulée'; })->count();
                $nbRet = $purchase->returns->count();
                $nbL   = $purchase->lines->count();
                $accent = $isBr ? '#94a3b8' : ($rs === 'recue' ? '#16a34a' : ($rs === 'partielle' ? '#f59e0b' : '#1572e8'));
                $isLegacy = $isVal && !$purchase->invoiced && $rs === 'recue'
                    && $purchase->receptions->count() > 0
                    && $purchase->receptions->every(function ($r) { return strpos((string) $r->numdoc, 'REC-H') === 0 || $r->status === 'annulée'; })
                    && $purchase->receptions->contains(function ($r) { return strpos((string) $r->numdoc, 'REC-H') === 0 && $r->status !== 'annulée'; });
                $canRetour = $isVal && (!$azPar || !$azPar->reception_obligatoire_retour || in_array($rs, ['partielle', 'recue']));
                $toPick = $purchase->status_livraison === 'non_récuperée';
                $prim = $isBr ? 'validate' : (($isVal && $rs !== 'recue') ? 'receive' : (($isVal && !$purchase->invoiced) ? 'invoice' : 'print'));
            @endphp
            <div class="card mb-3 azv-card" id="azv-card-{{ $purchase->id }}" style="border-left:4px solid {{ $accent }}">
                <div class="azv-head">
                    <div class="azv-info">
                        <div class="azv-line1">
                            <span class="azv-num">{{ $purchase->numdoc }}</span>
                            <span class="azv-cust">{{ $purchase->supplier->name ?? 'Fournisseur inconnu' }}</span>
                            <span class="azv-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($purchase->order_date)->format('d/m/Y') }}@if($purchase->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $purchase->created_at->format('H:i') }}</span>@endif</span>
                        </div>
                        <div class="azv-chips">
                            @if($isBr)<span class="azv-chip azv-gray"><i class="fas fa-pencil-ruler"></i> Brouillon</span>@else<span class="azv-chip azv-blue"><i class="fas fa-check"></i> Validée</span>@endif
                            @if($isVal)
                                @if($rs === 'recue')<span class="azv-chip azv-green"><i class="fas fa-box-open"></i> Reçue</span>
                                @elseif($rs === 'partielle')<span class="azv-chip azv-amber"><i class="fas fa-box"></i> Partiellement reçue</span>
                                @else<span class="azv-chip azv-red"><i class="fas fa-hourglass-half"></i> À recevoir</span>@endif
                            @endif
                            @if($purchase->invoiced)<span class="azv-chip azv-green"><i class="fas fa-file-invoice-dollar"></i> Facturée</span>@elseif($isVal)<span class="azv-chip azv-outline"><i class="fas fa-file-invoice"></i> Non facturée</span>@endif
                            @if($toPick && $isVal)<span class="azv-chip azv-amber" title="La marchandise n'a pas encore été récupérée chez le fournisseur"><i class="fas fa-truck"></i> À récupérer</span>@elseif($isVal)<span class="azv-chip azv-outline"><i class="fas fa-truck"></i> Récupérée</span>@endif
                            @if($purchase->type)<span class="azv-chip azv-outline"><i class="fas fa-tag"></i> {{ $purchase->type }}</span>@endif
                            <span class="azv-chip azv-outline"><i class="fas fa-list-ul"></i> {{ $nbL }} ligne{{ $nbL > 1 ? 's' : '' }}</span>
                            @if($nbRec > 0)<a class="azv-chip azv-outline" href="{{ route('receptions.index', ['q' => $purchase->numdoc]) }}" title="Voir les réceptions de cette commande" style="text-decoration:none"><i class="fas fa-dolly"></i> {{ $nbRec }} réception{{ $nbRec > 1 ? 's' : '' }}</a>@endif
                            @if($nbRet > 0)<span class="azv-chip azv-outline"><i class="fas fa-undo"></i> {{ $nbRet }} retour{{ $nbRet > 1 ? 's' : '' }}</span>@endif
                            @if($purchase->acheteur)<span class="azv-chip azv-outline"><i class="fas fa-user-tie"></i> {{ $purchase->acheteur }}</span>@endif
                        </div>
                        @if($isVal && $ord > 0)
                            <div class="azr">
                                <div class="azr-bar" title="{{ $fq($rec) }} reçu sur {{ $fq($ord) }} commandé">
                                    <div class="azr-track"><div class="azr-fill {{ $rest <= 0 ? 'full' : ($rec <= 0 ? 'zero' : '') }}" style="width:{{ $pct }}%"></div></div>
                                    <span class="azr-pct">{{ $pct }} % reçu</span>
                                </div>
                                <div class="azr-stats">
                                    <div class="azr-s"><small>Commandé</small><b>{{ $fq($ord) }}</b></div>
                                    <div class="azr-s rec"><small>Reçu</small><b>{{ $fq($rec) }}</b></div>
                                    <div class="azr-s rest {{ $rest <= 0 ? 'done' : '' }}"><small>À recevoir</small><b>{{ $rest <= 0 ? '✓' : $fq($rest) }}</b></div>
                                </div>
                                @if($rest <= 0)<span class="azr-done-msg"><i class="fas fa-check-circle"></i> Tout est reçu</span>@endif
                                @if($surplus)<span class="azr-note" title="Au moins une ligne a reçu plus que la quantité commandée"><i class="fas fa-exclamation-triangle"></i> Surplus reçu sur certaines lignes</span>@endif
                            </div>
                        @endif
                    </div>

                    <div class="azv-accent-wrap">
                        <div class="azv-total"><small>Total TTC</small><b>{{ number_format($purchase->total_ttc, 2, ',', ' ') }} €</b></div>
                        <div class="azv-actions">
                            @if($prim === 'validate')
                                <a href="#" class="azv-btn azv-primary" data-azv-post="{{ route('purchases.validate', $purchase->id) }}" data-method="PUT" data-title="Valider cette commande ?" data-who="{{ $purchase->numdoc }} · {{ $purchase->supplier->name ?? '' }}" data-text="La commande passera en « validée » et pourra être réceptionnée." data-btn="Valider" data-tone="green" data-icon="fa-check"><i class="fas fa-check"></i> Valider</a>
                            @elseif($prim === 'receive')
                                <a class="azv-btn azv-primary" href="{{ route('receptions.create', ['order_id' => $purchase->id]) }}"><i class="fas fa-dolly"></i> Réceptionner</a>
                            @elseif($prim === 'invoice')
                                @if($isLegacy)
                                    <a href="#" class="azv-btn azv-cash" data-azv-post="{{ route('invoices.legacy_store') }}" data-method="POST" data-fields='{{ json_encode(['order_ids[]' => (string) $purchase->id]) }}' data-title="Facturer cette ancienne commande ?" data-who="{{ $purchase->numdoc }}" data-text="Le stock n'est pas modifié (il a été pris en compte à l'époque)." data-btn="Facturer" data-tone="green" data-icon="fa-file-invoice"><i class="fas fa-file-invoice-dollar"></i> Facturer</a>
                                @else
                                    <a class="azv-btn azv-cash" href="{{ route('invoices.create_direct', $purchase->id) }}"><i class="fas fa-file-invoice-dollar"></i> Facturer</a>
                                @endif
                            @else
                                <a class="azv-btn azv-primary" href="{{ route('purchases.print_single', $purchase->id) }}" target="_blank" title="Imprimer la commande (PDF)"><i class="fas fa-print"></i> Imprimer</a>
                            @endif
                            <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $purchase->id }})"><i class="fas fa-list"></i> Détails</button>
                            <div class="azv-dd">
                                <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                <div class="azv-menu azv-menu-right">
                                    <a href="{{ route('purchases.print_single', $purchase->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Commande PDF</a>
                                    @if($isVal)<a href="{{ route('purchases.print_single', ['id' => $purchase->id, 'suivi' => 1]) }}" target="_blank"><i class="fas fa-tasks"></i> État de réception (PDF)</a>@endif
                                    <a href="{{ route('purchases.export_single', $purchase->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                </div>
                            </div>
                            <div class="azv-dd">
                                <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                <div class="azv-menu azv-menu-right">
                                    @if($prim !== 'print')<a href="{{ route('purchases.print_single', $purchase->id) }}" target="_blank"><i class="fas fa-print"></i> Imprimer la commande</a>@endif
                                    @if($isVal && $rs !== 'recue' && $prim !== 'receive')<a href="{{ route('receptions.create', ['order_id' => $purchase->id]) }}"><i class="fas fa-dolly"></i> Réceptionner</a>@endif
                                    @if($isVal && $rs !== 'a_recevoir')<a href="{{ route('receptions.index', ['q' => $purchase->numdoc]) }}"><i class="fas fa-box"></i> Voir les réceptions</a>@endif
                                    @if($rs === 'a_recevoir')<a href="{{ route('purchases.edit', $purchase->id) }}"><i class="fas fa-edit"></i> Modifier</a>@endif
                                    @if($isVal && !$purchase->invoiced && $prim !== 'invoice')
                                        @if($isLegacy)
                                            <a href="#" data-azv-post="{{ route('invoices.legacy_store') }}" data-method="POST" data-fields='{{ json_encode(['order_ids[]' => (string) $purchase->id]) }}' data-title="Facturer cette ancienne commande ?" data-who="{{ $purchase->numdoc }}" data-text="Le stock n'est pas modifié (il a été pris en compte à l'époque)." data-btn="Facturer" data-tone="green" data-icon="fa-file-invoice"><i class="fas fa-file-invoice"></i> Facturer (ancienne commande)</a>
                                        @else
                                            <a href="{{ route('invoices.create_direct', $purchase->id) }}"><i class="fas fa-file-invoice"></i> Facturer</a>
                                        @endif
                                    @endif
                                    @if($canRetour)<a href="{{ route('purchases.return.create', $purchase->id) }}"><i class="fas fa-undo"></i> Créer un retour</a>@endif
                                    @if($toPick)
                                        <div class="azv-sep"></div>
                                        <a href="#" data-toggle="modal" data-target="#commentModal" onclick="setCommentForm('{{ route('purchases.withdrawal_notice', $purchase->id) }}', {{ $purchase->id }})"><i class="fas fa-truck"></i> Avis de retrait</a>
                                        <a href="#" data-azv-post="{{ route('purchase.ship', $purchase->id) }}" data-method="POST" data-title="Confirmer la récupération ?" data-who="{{ $purchase->numdoc }}" data-text="La marchandise sera marquée comme récupérée." data-btn="Confirmer" data-tone="green" data-icon="fa-truck"><i class="fas fa-check"></i> Confirmer la récupération</a>
                                    @endif
                                    @if($nbRet > 0)
                                        <div class="azv-sep"></div>
                                        @foreach($purchase->returns as $return)
                                            <a href="{{ route('purchases.return.show', $return->id) }}"><i class="fas fa-eye"></i> Retour #{{ $return->numdoc }} ({{ ucfirst($return->type) }})</a>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="lines-{{ $purchase->id }}" class="azv-lines d-none">
                    <h6>Lignes de la commande</h6>
                    <div class="azv-tw">
                        <table class="azv-t">
                            <thead>
                                <tr>
                                    <th>Article</th>
                                    @if($isVal)<th>Commandé</th><th>Reçu</th><th>À recevoir</th><th>Avancement</th>@else<th>Qté</th>@endif
                                    <th>PU HT</th>
                                    <th>Remise</th>
                                    <th>Total HT</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($purchase->lines as $line)
                                    @php
                                        $lo = (float) $line->ordered_quantity; $lr = (float) $line->received_quantity;
                                        $lrest = max(0, $lo - $lr);
                                        $lpct = $lo > 0 ? (int) min(100, round(min($lr, $lo) / $lo * 100)) : 0;
                                    @endphp
                                    <tr>
                                        <td class="azv-art"><b>{{ $line->article_code }}</b><small>{{ $line->item->name ?? '-' }}</small></td>
                                        @if($isVal)
                                            <td>{{ $fq($lo) }}</td>
                                            <td class="{{ $lr <= 0 ? 'azr-zero' : 'azr-rec-n' }}">{{ $fq($lr) }}@if($lr > $lo + 0.00001) <small title="Reçu en plus de la quantité commandée" style="color:#b45309">(+{{ $fq($lr - $lo) }})</small>@endif</td>
                                            <td class="azr-rest-n {{ $lrest <= 0 ? 'done' : '' }}">{{ $lrest <= 0 ? '✓' : $fq($lrest) }}</td>
                                            <td><span class="azr-mini {{ $lrest <= 0 ? 'full' : ($lr <= 0 ? 'zero' : '') }}"><i style="width:{{ $lpct }}%"></i></span></td>
                                        @else
                                            <td>{{ $fq($lo) }}</td>
                                        @endif
                                        <td class="azv-nowrap">{{ number_format($line->unit_price_ht, 2, ',', ' ') }} €</td>
                                        <td>{{ (float) $line->remise }} %</td>
                                        <td class="azv-nowrap"><b>{{ number_format($line->total_ligne_ht, 2, ',', ' ') }} €</b></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="azv-tot">
                        <span>Total HT : <b>{{ number_format($purchase->total_ht, 2, ',', ' ') }} €</b></span>
                        <span class="azv-ttc">Total TTC : <b>{{ number_format($purchase->total_ttc, 2, ',', ' ') }} €</b></span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

                                                                                                                <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $purchases->appends(request()->query())->links() }}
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




        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <!-- <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="http://www.themekita.com">
                    ThemeKita
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Help </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Licenses </a>
                </li>
              </ul> -->
            </nav>
            <div class="copyright">
            © AZ NEGOCE. All Rights Reserved.
              <!-- <a href="http://www.themekita.com">By AZ NEGOCE</a> -->
            </div>
            <div>
               by
              <a target="_blank" href="https://themewagon.com/">AZ NEGOCE</a>.
            </div>
          </div>
        </footer>
      </div>

      
    </div>
   <!-- Core JS Files -->
@include('partials.azv_ui')
@include('partials.azv_purchase')
<script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>

<!-- jQuery Scrollbar -->
<script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>

<!-- Chart JS -->
<script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>

<!-- jQuery Sparkline -->
<script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>

<!-- Chart Circle -->
<script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>

<!-- Datatables -->
<script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>

<!-- Bootstrap Notify -->
<script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>

<!-- jQuery Vector Maps -->
<script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>

<!-- Sweet Alert -->
<script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>

<!-- Kaiadmin JS -->
<script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>



<!-- Ajoute select2 si pas déjà inclus -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

            $(document).ready(function () {
            $('.select2').select2({ width: '100%' });
        });

    window.AZV_CFG = {csrf: {!! json_encode(csrf_token()) !!}};
    function toggleLines(id) {
        const section = document.getElementById('lines-' + id);
        section.classList.toggle('d-none');
    }

            function setCommentForm(url, id) {
            document.getElementById('commentForm').action = url;
            document.getElementById('comment').value = ''; // Réinitialiser le champ de commentaire
        }

</script>












<script>
document.getElementById("searchItemInput").addEventListener("keyup", function() {
    var input = this.value.toLowerCase();
    var rows = document.querySelectorAll("#itemsTable tbody tr");

    rows.forEach(function(row) {
        row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
    });
});
</script>
















  @include('partials.select2_init')
</body>
</html>
