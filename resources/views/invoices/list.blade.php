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

        <div class="container mt-4">
            <div class="lh-bar">
    <h4 class="lh-title"><i class="fas fa-file-invoice-dollar text-primary"></i> Factures d'achat</h4>
    <div class="lh-btns">
        <a href="{{ route('invoices.create_free') }}" class="btn btn-primary" title="Facture hors stock (transport, services…)"><i class="fas fa-plus-circle"></i> Facture libre</a>
        <a href="{{ route('receptions.index', ['state' => 'a_facturer']) }}" class="btn btn-outline-primary" title="Facture directe ou groupée à partir des réceptions non facturées"><i class="fas fa-layer-group"></i> Facturer des réceptions</a>
        <a href="{{ route('purchase_docs.create') }}" class="btn btn-outline-success"><i class="fas fa-dolly"></i> Réceptionner et facturer</a>
    </div>
</div>

<form method="GET" action="{{ route('invoices.list') }}" class="lh-filters">

    <div class="lh-field lh-wide">
        <i class="fas fa-hashtag lh-ico"></i>
        <input type="text" name="q" class="form-control" placeholder="N° facture, réf. fournisseur…" value="{{ request('q') }}">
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
        <option value="annulée" {{ request('status') == 'annulée' ? 'selected' : '' }}>Annulée</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="paid" class="form-select select2-filter">
            <option value="">Paiement (Tous)</option>
        <option value="1" {{ request('paid') == '1' ? 'selected' : '' }}>Payées</option>
        <option value="0" {{ request('paid') == '0' ? 'selected' : '' }}>Non payées</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="type" class="form-select select2-filter">
            <option value="">Type (Tous)</option>
        <option value="direct" {{ request('type') == 'direct' ? 'selected' : '' }}>Directe</option>
        <option value="groupée" {{ request('type') == 'groupée' ? 'selected' : '' }}>Groupée</option>
        <option value="libre" {{ request('type') == 'libre' ? 'selected' : '' }}>Libre</option>
        </select>
    </div>

    <div class="lh-dates">
        <span>Du</span>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        <span>au</span>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrer</button>
    <button type="submit" name="action" value="export" formaction="{{ route('invoices.export') }}" class="btn btn-outline-success">
        <i class="fas fa-file-excel"></i> Exporter
    </button>
    <a href="{{ route('invoices.list') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i> Réinitialiser</a>
</form>



            <div class="d-flex justify-content-center mt-3">
    {{ $invoices->appends(request()->query())->links() }}
</div>



@php
    $qToday = now()->format('Y-m-d');
    $qKeep  = request()->except(['page', 'date_from', 'date_to', 'status', 'paid']);
    $qS = request('status'); $qP = request('paid'); $qDf = request('date_from'); $qDt = request('date_to');
    $qAll = !$qS && ($qP === null || $qP === '') && !$qDf && !$qDt;
    $qT = $qDf === $qToday && $qDt === $qToday && !$qS && ($qP === null || $qP === '');
    $qNP = $qP === '0' && $qS === 'validée' && !$qDf && !$qDt;
    $qPd = $qP === '1' && !$qS && !$qDf && !$qDt;
    $qBr = $qS === 'brouillon' && ($qP === null || $qP === '') && !$qDf && !$qDt;
@endphp
<div class="azv-quick">
    <a class="azv-q-a {{ $qAll ? 'on' : '' }}" href="{{ route('invoices.list', $qKeep) }}"><i class="fas fa-list"></i> Toutes</a>
    <a class="azv-q-a {{ $qT ? 'on' : '' }}" href="{{ route('invoices.list', array_merge($qKeep, ['date_from' => $qToday, 'date_to' => $qToday])) }}"><i class="fas fa-sun"></i> Aujourd'hui</a>
    <a class="azv-q-a {{ $qNP ? 'on' : '' }}" href="{{ route('invoices.list', array_merge($qKeep, ['status' => 'validée', 'paid' => '0'])) }}"><i class="fas fa-hourglass-half"></i> À payer</a>
    <a class="azv-q-a {{ $qPd ? 'on' : '' }}" href="{{ route('invoices.list', array_merge($qKeep, ['paid' => '1'])) }}"><i class="fas fa-check-circle"></i> Payées</a>
    <a class="azv-q-a {{ $qBr ? 'on' : '' }}" href="{{ route('invoices.list', array_merge($qKeep, ['status' => 'brouillon'])) }}"><i class="fas fa-pencil-ruler"></i> Brouillons</a>
</div>
@if($invoices->count() === 0)
    <div class="azv-load" style="background:#fff;border:1px dashed #cbd5e1;border-radius:14px"><i class="fas fa-search" style="font-size:1.6rem;margin-bottom:8px"></i><div><b>Aucune facture ne correspond.</b></div><div class="azv-muted">Modifiez les filtres ou cliquez sur « Réinitialiser ».</div></div>
@endif

@php
    $payModes = \App\Models\PaymentMode::all();
    $azToday = now()->startOfDay();
@endphp
            @foreach ($invoices as $invoice)
                @php
                    $isBr  = $invoice->status === 'brouillon';
                    $isCan = $invoice->status === 'annulée';
                    $isVal = $invoice->status === 'validée';
                    $isPaid = (bool) $invoice->paid;
                    $remaining = $isVal && !$isPaid ? (float) $invoice->getRemainingBalanceAttribute() : 0;
                    $due = $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->startOfDay() : null;
                    $late = $isVal && !$isPaid && $due && $due->lt($azToday);
                    $nbL = $invoice->lines->count();
                    $accent = $isCan ? '#334155' : ($isBr ? '#94a3b8' : ($isPaid ? '#16a34a' : ($late ? '#dc2626' : '#f59e0b')));
                    $typeLbl = ['direct' => 'Directe', 'groupée' => 'Groupée', 'libre' => 'Libre'][$invoice->type] ?? ucfirst((string) $invoice->type);
                @endphp
                <div class="card mb-3 azv-card" id="azv-card-{{ $invoice->id }}" style="border-left:4px solid {{ $accent }}">
                    <div class="azv-head">
                        <div class="azv-info">
                            <div class="azv-line1">
                                <span class="azv-num">{{ $invoice->numdoc }}</span>
                                <span class="azv-cust">{{ $invoice->supplier->name ?? 'Fournisseur inconnu' }}</span>
                                <span class="azv-date"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($invoice->invoice_date)->format('d/m/Y') }}@if($invoice->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $invoice->created_at->format('H:i') }}</span>@endif</span>
                            </div>
                            <div class="azv-chips">
                                @if($isCan)<span class="azv-chip azv-dark"><i class="fas fa-ban"></i> Annulée</span>
                                @elseif($isBr)<span class="azv-chip azv-gray"><i class="fas fa-pencil-ruler"></i> Brouillon</span>
                                @elseif($isPaid)<span class="azv-chip azv-green"><i class="fas fa-check-circle"></i> Payée</span>
                                @else<span class="azv-chip azv-red"><i class="fas fa-exclamation-circle"></i> Non payée · reste {{ number_format($remaining, 2, ',', ' ') }} €</span>@endif
                                @if($late)<span class="azv-chip azv-late"><i class="fas fa-clock"></i> En retard de {{ $due->diffInDays($azToday) }} j</span>@endif
                                @if($due && !$late && $isVal && !$isPaid)<span class="azv-chip azv-outline"><i class="far fa-calendar-check"></i> Échéance {{ $due->format('d/m/Y') }}</span>@endif
                                <span class="azv-chip azv-outline"><i class="fas fa-layer-group"></i> {{ $typeLbl }}</span>
                                @if($invoice->supplier_ref)<span class="azv-chip azv-outline" title="N° de la facture du fournisseur"><i class="fas fa-hashtag"></i> {{ $invoice->supplier_ref }}</span>@endif
                                @if($invoice->supplier_invoice_file)<span class="azv-chip azv-outline" title="Facture du fournisseur jointe"><i class="fas fa-paperclip"></i> Pièce jointe</span>@endif
                                <span class="azv-chip azv-outline"><i class="fas fa-list-ul"></i> {{ $nbL }} ligne{{ $nbL > 1 ? 's' : '' }}</span>
                                @if($invoice->acheteur)<span class="azv-chip azv-outline" title="Facturée par"><i class="fas fa-user-tie"></i> {{ $invoice->acheteur }}</span>@endif
                            </div>
                        </div>

                        <div class="azv-accent-wrap">
                            <div class="azv-total"><small>Total TTC</small><b>{{ number_format($invoice->total_ttc, 2, ',', ' ') }} €</b></div>
                            <div class="azv-actions">
                                @if($isVal && !$isPaid)
                                    <a class="azv-btn azv-cash" href="#" data-bs-toggle="modal" data-bs-target="#makePaymentModal{{ $invoice->id }}"><i class="fas fa-credit-card"></i> Régler</a>
                                @elseif($isBr)
                                    <a href="#" class="azv-btn azv-primary" data-azv-post="{{ route('invoices.validate', $invoice->id) }}" data-method="POST" data-title="Valider cette facture ?" data-who="{{ $invoice->numdoc }} · {{ $invoice->supplier->name ?? '' }}" data-text="Le solde du fournisseur sera augmenté de {{ number_format($invoice->total_ttc, 2, ',', ' ') }} €." data-btn="Valider" data-tone="green" data-icon="fa-check"><i class="fas fa-check"></i> Valider</a>
                                @else
                                    <a class="azv-btn azv-primary" href="{{ route('invoices.print_single', $invoice->id) }}" target="_blank" title="Imprimer la facture (PDF)"><i class="fas fa-print"></i> Imprimer</a>
                                @endif
                                <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $invoice->id }})"><i class="fas fa-list"></i> Détails</button>
                                <div class="azv-dd">
                                    <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                    <div class="azv-menu azv-menu-right">
                                        <a href="{{ route('invoices.print_single', $invoice->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> Facture PDF</a>
                                        <a href="{{ route('invoices.export_single', $invoice->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                        @if($invoice->supplier_invoice_file)
                                            <a href="{{ route('invoices.download_supplier_invoice', $invoice->id) }}" target="_blank"><i class="fas fa-eye"></i> Voir la facture fournisseur</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="azv-dd">
                                    <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                    <div class="azv-menu azv-menu-right">
                                        @if($isBr)<a href="{{ route('invoices.edit', $invoice->id) }}"><i class="fas fa-edit"></i> Modifier</a>@endif
                                        @if($isVal && !$isPaid)<a href="#" data-azv-post="{{ route('purchaseinvoices.markAsPaid', $invoice->id) }}" data-method="PUT" data-title="Marquer cette facture comme payée ?" data-who="{{ $invoice->numdoc }}" data-text="Aucun règlement n'est créé : la facture est seulement marquée « payée »." data-btn="Marquer payée" data-tone="green" data-icon="fa-check"><i class="fas fa-check"></i> Marquer payée</a>@endif
                                        @if(!$isCan)<a href="#" data-bs-toggle="modal" data-bs-target="#headerModal{{ $invoice->id }}"><i class="fas fa-pen"></i> Modifier les mentions (réf., échéance, notes)</a>@endif
                                        @if($invoice->supplier_invoice_file)
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#deleteSupplierInvoiceModal{{ $invoice->id }}"><i class="fas fa-trash"></i> Supprimer la facture fournisseur</a>
                                        @else
                                            <a href="#" data-bs-toggle="modal" data-bs-target="#uploadSupplierInvoiceModal{{ $invoice->id }}"><i class="fas fa-upload"></i> Joindre la facture fournisseur</a>
                                        @endif
                                        @if($invoice->type === 'direct' && $invoice->orders->count())
                                            <div class="azv-sep"></div>
                                            @foreach($invoice->orders as $order)
                                                <a href="{{ route('purchases.list', ['q' => $order->numdoc]) }}"><i class="fas fa-eye"></i> Commande #{{ $order->numdoc }}</a>
                                            @endforeach
                                        @endif
                                        @if(!$isCan)
                                            <div class="azv-sep"></div>
                                            <a href="#" class="azv-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $invoice->id }}"><i class="fas fa-ban"></i> Annuler la facture</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="lines-{{ $invoice->id }}" class="azv-lines d-none">
                        <h6>Lignes de la facture</h6>
                        <div class="azv-tw">
                            <table class="azv-t">
                                <thead><tr><th>Article</th><th>Réception</th><th>Qté</th><th>PU HT</th><th>Remise</th><th>TVA</th><th>Total HT</th></tr></thead>
                                <tbody>
                                    @foreach ($invoice->lines as $line)
                                        <tr>
                                            <td class="azv-art"><b>{{ $line->article_code ?? '-' }}</b><small>{{ $line->item->name ?? $line->description ?? '-' }}</small></td>
                                            <td>@if($line->reception)<a href="{{ route('receptions.show', $line->reception->id) }}">{{ $line->reception->numdoc }}</a>@else - @endif</td>
                                            <td>{{ (float) $line->quantity }}</td>
                                            <td class="azv-nowrap">{{ number_format($line->unit_price_ht, 2, ',', ' ') }} €</td>
                                            <td>{{ (float) $line->remise }} %</td>
                                            <td>{{ (float) $line->tva }} %</td>
                                            <td class="azv-nowrap"><b>{{ number_format($line->total_ligne_ht, 2, ',', ' ') }} €</b></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="azv-tot">
                            <span>Total HT : <b>{{ number_format($invoice->total_ht, 2, ',', ' ') }} €</b></span>
                            <span class="azv-ttc">Total TTC : <b>{{ number_format($invoice->total_ttc, 2, ',', ' ') }} €</b></span>
                        </div>
                    </div>
                </div>

                @if($invoice->status !== 'annulée')
                <div class="modal fade" id="headerModal{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog"><div class="modal-content">
                        <form action="{{ route('invoices.header', $invoice->id) }}" method="POST">
                            @csrf @method('PUT')
                            <div class="modal-header"><h5 class="modal-title">Mentions de {{ $invoice->numdoc }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <p class="text-muted small mb-3">Les montants d'une facture ne changent pas ici. Pour les corriger : annulez la facture puis refacturez les réceptions.</p>
                                <div class="mb-2"><label class="form-label">N° de la facture du fournisseur</label><input type="text" name="supplier_ref" class="form-control" value="{{ $invoice->supplier_ref }}"></div>
                                <div class="row">
                                    <div class="col-6 mb-2"><label class="form-label">Date de facture</label><input type="date" name="invoice_date" class="form-control" value="{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('Y-m-d') }}"></div>
                                    <div class="col-6 mb-2"><label class="form-label">Échéance</label><input type="date" name="due_date" class="form-control" value="{{ $invoice->due_date ? \Carbon\Carbon::parse($invoice->due_date)->format('Y-m-d') : '' }}"></div>
                                </div>
                                <div class="mb-2"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3">{{ $invoice->notes }}</textarea></div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button><button type="submit" class="btn btn-primary">Enregistrer</button></div>
                        </form>
                    </div></div>
                </div>
                <div class="modal fade" id="cancelModal{{ $invoice->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog"><div class="modal-content">
                        <form action="{{ route('invoices.cancel', $invoice->id) }}" method="POST">
                            @csrf
                            <div class="modal-header"><h5 class="modal-title">Annuler la facture {{ $invoice->numdoc }} ?</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body">
                                <ul class="small">
                                    @if($invoice->status === 'validée')<li>Le solde de {{ $invoice->supplier->name }} diminue de {{ number_format($invoice->total_ttc, 2, ',', ' ') }} €.</li>@endif
                                    <li>Les réceptions / commandes de cette facture redeviennent « à facturer ». Le stock n'est pas touché.</li>
                                    <li>Refusée s'il existe des règlements ou un avoir sur cette facture.</li>
                                </ul>
                                <label class="form-label">Motif (facultatif)</label>
                                <input type="text" name="reason" class="form-control" maxlength="150" placeholder="Ex : doublon, mauvais fournisseur">
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Non</button><button type="submit" class="btn btn-danger">Annuler la facture</button></div>
                        </form>
                    </div></div>
                </div>
                @endif

                @if($invoice->status === 'validée' && !$invoice->paid)
<!-- Make Payment Modal -->
                            <div class="modal fade" id="makePaymentModal{{ $invoice->id }}" tabindex="-1" aria-labelledby="makePaymentModalLabel{{ $invoice->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="makePaymentModalLabel{{ $invoice->id }}">Faire un règlement pour {{ $invoice->numdoc }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('purchaseinvoices.make_payment', $invoice->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="amount{{ $invoice->id }}" class="form-label">Montant (€)</label>
                                                    <input type="number" step="0.01" class="form-control" id="amount{{ $invoice->id }}" name="amount" max="{{ $invoice->getRemainingBalanceAttribute() }}" required>
                                                    <small>Reste à payer : {{ number_format($invoice->getRemainingBalanceAttribute(), 2, ',', ' ') }} €</small>
                                                                                                                    <!-- Bouton Lettrer -->
                                                                <button 
        type="button" 
        class="btn btn-outline-danger btn-sm"
        onclick="document.getElementById('amount{{ $invoice->id }}').value = '{{ abs($invoice->getRemainingBalanceAttribute()) }}'"
    >
        Lettrer
    </button>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="payment_date{{ $invoice->id }}" class="form-label">Date de paiement</label>
                                                    <input type="date" class="form-control" id="payment_date{{ $invoice->id }}" name="payment_date" value="{{ now()->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="payment_mode{{ $invoice->id }}" class="form-label">Mode de paiement</label>
                                                    <select class="form-control select2" id="payment_mode{{ $invoice->id }}" name="payment_mode" required>
                                                    <option value="">Sélectionner le mode de paiement</option>
                                                        @foreach($payModes as $mode)
                                                            <option value="{{ $mode->name }}">{{ $mode->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label for="reference{{ $invoice->id }}" class="form-label">Référence (optionnel)</label>
                                                    <input type="text" class="form-control" id="reference{{ $invoice->id }}" name="reference">
                                                </div>
                                                <div class="mb-3">
                                                    <label for="notes{{ $invoice->id }}" class="form-label">Notes (optionnel)</label>
                                                    <textarea class="form-control" id="notes{{ $invoice->id }}" name="notes"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                                <button type="submit" class="btn btn-primary">Enregistrer</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>










                
@endif
<!-- facture fournisseur -->
@if(!$invoice->supplier_invoice_file)
<!-- Upload Supplier Invoice Modal -->
            <div class="modal fade" id="uploadSupplierInvoiceModal{{ $invoice->id }}" tabindex="-1" aria-labelledby="uploadSupplierInvoiceModalLabel{{ $invoice->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="uploadSupplierInvoiceModalLabel{{ $invoice->id }}">Joindre Facture Fournisseur pour {{ $invoice->numdoc }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('invoices.upload_supplier_invoice', $invoice->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label for="supplier_invoice_file{{ $invoice->id }}" class="form-label">Choisir le fichier (PDF uniquement)</label>
                                    <input type="file" class="form-control" id="supplier_invoice_file{{ $invoice->id }}" name="supplier_invoice_file" accept="application/pdf,image/jpeg,image/png" required>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-primary">Joindre</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @else
<!-- Delete Supplier Invoice Modal -->
            <div class="modal fade" id="deleteSupplierInvoiceModal{{ $invoice->id }}" tabindex="-1" aria-labelledby="deleteSupplierInvoiceModalLabel{{ $invoice->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteSupplierInvoiceModalLabel{{ $invoice->id }}">Supprimer Facture Fournisseur</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('invoices.delete_supplier_invoice', $invoice->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <div class="modal-body">
                                Êtes-vous sûr de vouloir supprimer la facture fournisseur associée à {{ $invoice->numdoc }} ?
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" class="btn btn-danger">Supprimer</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
@endif
<!-- fin facture fournisseur -->







            
            @endforeach
        </div>

                  <div class="d-flex justify-content-center mt-3">
    {{ $invoices->appends(request()->query())->links() }}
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
    window.AZV_CFG = {csrf: {!! json_encode(csrf_token()) !!}};
    function toggleLines(id) {
        const section = document.getElementById('lines-' + id);
        section.classList.toggle('d-none');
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
