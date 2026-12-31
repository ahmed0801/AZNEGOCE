<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Marques vedettes — AZ ERP</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
        html {
            scroll-behavior: smooth;
        }

        .search-box {
            max-width: 100%;
            height: 45px;
            padding: 10px 15px;
            border: 2px solid #007bff;
            border-radius: 25px;
            font-size: 16px;
            transition: 0.3s ease-in-out;
            box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.1);
        }

        .search-box:focus {
            border-color: #0056b3;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        .card-stats {
            transition: transform 0.2s;
        }

        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .icon-big {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .section-header {
            font-weight: bold;
            font-size: 1.25rem;
            margin-bottom: 10px;
            padding-bottom: 5px;
            position: relative;
        }

        .section-header::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
        }

        .section-header.company::after {
            background-color: #17a2b8;
        }

        .section-header.stock::after {
            background-color: #28a745;
        }

        .section-header.accounting::after {
            background-color: #ffc107;
        }

        .section-header.users::after {
            background-color: #dc3545;
        }

        .section-description {
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 15px;
        }

        .card-category {
            font-size: 0.9rem;
            font-weight: 500;
        }

        .search-help-links {
            margin-top: 10px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .search-help-links a {
            display: inline-block;
            padding: 5px 12px;
            font-size: 0.85rem;
            color: #007bff;
            background-color: #e9ecef;
            border-radius: 15px;
            text-decoration: none;
            transition: background-color 0.2s;
        }

        .search-help-links a:hover {
            background-color: #d0d7de;
            color: #0056b3;
        }
    </style>





  <style>
.b2b-nav .nav-link{color:#1E2D4A;font-weight:600;font-size:.88rem;border-radius:10px;padding:10px 14px;text-align:left}
.b2b-nav .nav-link i{width:22px;color:#3B82F6}
.b2b-nav .nav-link.active{background:#1E2D4A;color:#fff}
.b2b-nav .nav-link.active i{color:#fff}
.b2b-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(30,45,74,.08);padding:22px 24px;margin-bottom:18px}
.b2b-card h5{font-size:.95rem;font-weight:800;color:#1E2D4A;margin:0 0 4px}
.b2b-card .sub{font-size:.8rem;color:#6B7A99;margin-bottom:16px}
.b2b-card label.fl{font-size:.7rem;font-weight:700;color:#6B7A99;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px}
.b2b-preview{border-radius:12px;overflow:hidden;border:1px solid #E2E8F0}
.b2b-preview .bar{display:flex;align-items:center;gap:12px;padding:12px 16px;color:#fff;transition:background .2s}
.b2b-preview .bar img{height:38px;max-width:120px;object-fit:contain;background:#fff;border-radius:6px;padding:3px;display:none}
.b2b-preview .bar b{font-size:1rem}
.b2b-preview .bar small{display:block;opacity:.8;font-size:.72rem}
.b2b-preview .body{padding:14px 16px;font-size:.82rem;color:#475569;background:#F8FAFF}
.b2b-switch{display:flex;align-items:flex-start;gap:12px;padding:12px 0;border-bottom:1px solid #EEF2F7}
.b2b-switch:last-child{border-bottom:none}
.b2b-switch .form-check-input{margin-top:3px;width:2.6em;height:1.3em;flex-shrink:0}
.b2b-switch b{display:block;font-size:.88rem;color:#1E2D4A}
.b2b-switch span{font-size:.78rem;color:#6B7A99}
.b2b-savebar{position:sticky;bottom:0;background:rgba(255,255,255,.96);border-top:1.5px solid #E2E8F0;padding:12px 0;margin-top:10px;z-index:20;display:flex;justify-content:space-between;align-items:center}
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

                {{-- Portail B2B : Commandes, Devis, Promotions, Pilotage, Marques vedettes --}}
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
                            <p class="text-muted">{{ Auth::user()->name}}</p>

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
        <div class="page-inner mt-4">
<style>
.bm{--ink:#1E2D4A;--mut:#6B7A99;--line:#E6EBF3}
.bm-hero{border-radius:20px;padding:22px 26px;color:#fff;background:linear-gradient(120deg,#16233E,#1E3A8A 62%,#2563EB);margin-bottom:18px}
.bm-hero h3{margin:0;font-weight:800}.bm-hero p{margin:4px 0 0;opacity:.82;font-size:.9rem;max-width:70ch}
.bm-grid{display:grid;grid-template-columns:minmax(0,3fr) minmax(0,2fr);gap:16px;align-items:start}
@media(max-width:992px){.bm-grid{grid-template-columns:1fr}}
.bm-c{background:#fff;border-radius:16px;padding:20px 22px;box-shadow:0 2px 14px rgba(30,45,74,.08)}
.bm-c h5{margin:0 0 2px;font-weight:800;color:var(--ink);font-size:1rem}.bm-c .sb{color:var(--mut);font-size:.8rem;margin-bottom:12px}
.bm-add{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:14px}.bm-add select{flex:1;min-width:200px}
.bm-list{display:flex;flex-direction:column;gap:8px}
.bm-r{display:grid;grid-template-columns:22px 74px minmax(0,1fr) auto;gap:12px;align-items:center;border:1px solid var(--line);border-radius:14px;padding:8px 12px;background:#fff;transition:box-shadow .15s,opacity .15s}
.bm-r.drag{opacity:.4}.bm-r.over{box-shadow:0 0 0 2px #2563EB}.bm-r.off{background:#F7F8FB}.bm-r.off .bm-n{color:#8A97B2}
.bm-h{cursor:grab;color:#B4BDD0;text-align:center;font-size:1.1rem;user-select:none}
.bm-l{width:74px;height:50px;border-radius:10px;border:1px dashed #CBD5E6;background:#F8FAFF;display:grid;place-items:center;overflow:hidden;cursor:pointer;position:relative}
.bm-l img{max-width:92%;max-height:92%;object-fit:contain}.bm-l span{font-size:.62rem;color:#8A97B2;text-align:center;line-height:1.2;padding:2px;font-weight:700}.bm-l:hover{border-color:#2563EB}
.bm-n{font-weight:800;color:var(--ink);font-size:.95rem}.bm-n small{display:block;font-weight:500;color:var(--mut);font-size:.76rem}
.bm-a{display:flex;align-items:center;gap:10px}.bm-a .btn{padding:3px 9px;font-size:.78rem}
.bm-tools{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}
.bm-pv{border:1px solid var(--line);border-radius:16px;padding:14px;background:#F8FAFF}
.bm-pv h6{font-size:.78rem;color:var(--mut);font-weight:700;margin:0 0 10px}
.bm-pt{display:grid;grid-template-columns:repeat(auto-fill,minmax(88px,1fr));gap:8px}
.bm-t{background:#fff;border:1px solid var(--line);border-radius:12px;height:76px;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:4px;padding:6px;text-align:center}
.bm-t img{max-width:78%;max-height:38px;object-fit:contain}.bm-t b{font-size:.72rem;color:var(--ink);line-height:1.15}
.bm-t i{font-style:normal;width:36px;height:36px;border-radius:50%;background:#EAF1FF;color:#1D4ED8;display:grid;place-items:center;font-weight:800}
.bm-empty{color:var(--mut);font-size:.88rem;padding:16px 2px}
.bm-sc{display:block;font-weight:600;color:#1D4ED8;font-size:.74rem;margin-top:2px}
.bm-sp{grid-column:1/-1;border-top:1px dashed #D6DEEC;margin-top:4px;padding-top:10px;display:flex;flex-direction:column;gap:6px}
.bm-sl{display:flex;align-items:center;gap:10px;background:#F6F9FF;border:1px solid #E1E9F7;border-radius:12px;padding:7px 10px}
.bm-sl.off{opacity:.55}.bm-sl b{font-size:.86rem;color:#1E2D4A}.bm-sl small{display:block;color:#6B7A99;font-size:.74rem;font-weight:500}
.bm-sl .grow{flex:1;min-width:0}.bm-sl .btn{padding:2px 8px;font-size:.74rem}
.bm-sn{font-size:.78rem;color:#6B7A99}
.bsc-ov{position:fixed;inset:0;z-index:99990;background:rgba(15,23,42,.55);display:flex;align-items:flex-start;justify-content:center;padding:6vh 14px 14px;overflow:auto}
.bsc{width:min(580px,100%);background:#fff;border-radius:18px;box-shadow:0 30px 80px rgba(15,23,42,.4);overflow:hidden;color:var(--ink,#1E2D4A)}
.bsc-h{display:flex;align-items:center;gap:12px;padding:16px 20px;background:#F3F7FF;border-bottom:1px solid #E6EBF3}
.bsc-h h5{margin:0;font-weight:800;font-size:1.05rem}.bsc-h small{display:block;color:#6B7A99;font-weight:500;font-size:.78rem}
.bsc-h .x{margin-left:auto;border:0;background:none;font-size:1.6rem;line-height:1;color:#6B7A99;cursor:pointer}
.bsc-b{padding:16px 20px;display:flex;flex-direction:column;gap:12px}
.bsc-f{display:flex;flex-direction:column;gap:5px}.bsc-f>label,.bsc-f>span{font-size:.78rem;font-weight:700;color:#46557A;margin:0}
.bsc-2{display:grid;grid-template-columns:1fr 1fr;gap:10px}.bsc-m{display:grid;grid-template-columns:150px 1fr;gap:8px}
.bsc-t{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.bsc-t button{border:1.5px solid #D6DEEC;background:#fff;border-radius:99px;padding:6px 14px;font-weight:700;font-size:.84rem;cursor:pointer;color:#1E2D4A}
.bsc-t button.on{background:#2563EB;border-color:#2563EB;color:#fff}.bsc-t input{width:100px;border-radius:99px;text-align:center}
.bsc-hint{font-size:.76rem;color:#6B7A99}
.bsc-br{display:flex;flex-wrap:wrap;gap:6px;align-items:center}
.bsc-bc{display:inline-flex;align-items:center;gap:6px;background:#EAF1FF;color:#1D4ED8;border-radius:99px;padding:4px 6px 4px 12px;font-weight:700;font-size:.8rem}
.bsc-bc.main{background:#1E2D4A;color:#fff;padding-right:12px}
.bsc-bc button{border:0;background:rgba(29,78,216,.15);color:#1D4ED8;width:18px;height:18px;border-radius:50%;line-height:16px;font-size:.9rem;cursor:pointer;padding:0}
.bsc-im{display:flex;flex-direction:column;gap:8px}
.bsc-imo{display:flex;gap:8px;flex-wrap:wrap}
.bsc-imo label{display:flex;align-items:center;gap:6px;border:1.5px solid #D6DEEC;border-radius:12px;padding:6px 12px;font-weight:700;font-size:.82rem;color:#1E2D4A;cursor:pointer;margin:0}
.bsc-imo input:checked+span{color:#1D4ED8}
.bsc-imp{display:flex;align-items:center;gap:12px}
.bsc-imp .pv{width:74px;height:56px;border:1px dashed #CBD5E6;border-radius:10px;display:grid;place-items:center;background:#F8FAFF;overflow:hidden}
.bsc-imp .pv img{max-width:92%;max-height:92%;object-fit:contain}
.bm-sl .th{width:34px;height:26px;border:1px solid #E1E9F7;border-radius:6px;background:#fff;display:grid;place-items:center;overflow:hidden;flex:0 0 auto}.bm-sl .th img{max-width:90%;max-height:90%;object-fit:contain}
.bsc-f2{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding:12px 20px 18px;border-top:1px solid #E6EBF3}
.bsc-pin{border:1px solid #DCE6F7;background:#F8FBFF;border-radius:14px;padding:12px 14px;gap:8px}
.bsc-pin .pn{font-weight:700;color:#1D4ED8;margin-left:6px}
.bsc-pin .ps{position:relative}.bsc-pin .pr{position:absolute;left:0;right:0;top:100%;z-index:5;background:#fff;border:1px solid #D6DEEC;border-radius:10px;box-shadow:0 10px 30px rgba(15,23,42,.18);max-height:240px;overflow:auto}
.bsc-pin .pr button{display:block;width:100%;text-align:left;border:0;background:none;padding:7px 12px;font-size:.82rem;cursor:pointer;border-bottom:1px solid #F0F3F9}.bsc-pin .pr button:hover{background:#EEF4FF}
.bsc-pin .pr small{color:#6B7A99}
.bsc-pin .pi{display:flex;gap:8px;flex-wrap:wrap;align-items:center}.bsc-pin .pi label{margin:0;font-size:.8rem;font-weight:600;display:flex;gap:4px;align-items:center}
.bsc-pin .pl{max-height:170px;overflow:auto;border:1px solid #E1E9F7;border-radius:10px;background:#fff}
.bsc-pin .pl div{display:flex;gap:8px;align-items:center;padding:5px 10px;border-bottom:1px solid #F0F3F9;font-size:.8rem}.bsc-pin .pl div:last-child{border-bottom:0}
.bsc-pin .pl b{min-width:112px}.bsc-pin .pl .nm{flex:1;min-width:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#46557A}
.bsc-pin .pl button{border:0;background:#FDECEC;color:#B42318;width:22px;height:22px;border-radius:50%;line-height:20px;cursor:pointer;padding:0}
.bsc-pin .pl .off{opacity:.5}
.bsc-pin .rep{font-size:.8rem;border-radius:10px;padding:8px 12px;background:#fff;border:1px solid #E1E9F7}
.bsc-pin .rep ul{margin:4px 0 0;padding-left:18px;max-height:110px;overflow:auto}.bsc-pin .rep .bad{color:#B42318}.bsc-pin .rep .ok{color:#146C3F;font-weight:700}
.bsc-pin textarea{font-size:.82rem}
@media(max-width:560px){.bsc-2,.bsc-m{grid-template-columns:1fr}}
</style>
<div class="bm" id="bm">
  <div class="bm-hero"><h3>Marques vedettes</h3><p>Les marques proposées dans le bouton « Raccourci » de l'en-tête du portail. Créez ici des raccourcis (bouton « Raccourcis » d'une marque) : chacun a un titre et des filtres (famille, sous-famille, référence, désignation, top ventes). Le client n'a qu'à cliquer :  Glissez les lignes pour changer l'ordre.</p></div>
  <div class="bm-grid">
    <div class="bm-c">
      <h5>Vos marques</h5><div class="sb">Ajoutez une marque, déposez son logo (PNG, JPG ou WebP, 1,5 Mo max, fond transparent de préférence) puis réglez l'ordre.</div>
      <div class="bm-add"><select id="bmSel" class="form-select form-select-sm"><option value="">Choisir une marque à ajouter…</option></select><button class="btn btn-sm btn-primary" id="bmAdd" type="button"><i class="fas fa-plus me-1"></i>Ajouter</button></div>
      <div class="bm-list" id="bmList"></div>
      <div class="bm-tools"><button class="btn btn-sm btn-outline-secondary" id="bmAuto" type="button"><i class="fas fa-wand-magic-sparkles me-1"></i>Ajouter les 12 marques les plus fournies</button></div>
    </div>
    <div class="bm-c"><h5>Aperçu côté client</h5><div class="sb">Ce que vos clients voient (marques actives uniquement).</div><div class="bm-pv"><h6>Marques</h6><div class="bm-pt" id="bmPv"></div></div></div>
  </div>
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
<script>
(function () {
  var U = { data: {!! json_encode(route('b2b.brands.data')) !!}, add: {!! json_encode(route('b2b.brands.add')) !!}, auto: {!! json_encode(route('b2b.brands.auto')) !!}, order: {!! json_encode(route('b2b.brands.order')) !!}, base: {!! json_encode(url('/b2b/marques')) !!}, pinBase: {!! json_encode(url('/b2b/marques/raccourcis')) !!} };
  var CSRF = {!! json_encode(csrf_token()) !!}, $ = function (id) { return document.getElementById(id); }, rows = [], allBrands = [];
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  function toast(msg, ok) { var t = document.createElement('div'); t.textContent = msg; t.style.cssText = 'position:fixed;right:18px;bottom:18px;z-index:99999;padding:10px 16px;border-radius:12px;color:#fff;font-weight:700;font-size:.88rem;box-shadow:0 8px 24px rgba(0,0,0,.25);background:' + (ok === false ? '#E5484D' : '#12A56B'); document.body.appendChild(t); setTimeout(function () { t.remove(); }, 2200); }
  function call(url, opt) { opt = opt || {}; opt.credentials = 'same-origin'; opt.headers = Object.assign({'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, opt.headers || {}); return fetch(url, opt).then(function (r) { if (!r.ok) return r.json().catch(function () { return {}; }).then(function (j) { var m = j && (j.message || (j.errors && j.errors[Object.keys(j.errors)[0]] && j.errors[Object.keys(j.errors)[0]][0])); throw new Error(m || ('HTTP ' + r.status)); }); return r.json(); }); }
  function post(url, body) { return call(url, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(body || {})}); }
  function ini(n) { return esc((n || '?').trim().charAt(0).toUpperCase()); }
  var openSp = {};
  function scText(x) {
    var a = [];
    if (x.extra && x.extra.length) a.push('marques : ' + [x.brandName].concat(x.extra.map(function (e) { return e.name; })).join(' + '));
    if (x.sub_name) a.push((x.category_name ? x.category_name + ' › ' : '') + x.sub_name); else if (x.category_name) a.push(x.category_name);
    if (x.ref) a.push('réf. ' + (x.refm === 'contains' ? 'contient ' : 'commence par ') + x.ref);
    if (x.desc) a.push('désignation ' + (x.descm === 'starts' ? 'commence par ' : 'contient ') + x.desc);
    if (x.top > 0) a.push('top ' + x.top + ' ventes');
    if (x.pins > 0) return x.pins + ' article' + (x.pins > 1 ? 's' : '') + ' sélectionné' + (x.pins > 1 ? 's' : '') + ' (liste précise : les filtres sont ignorés)';
    return a.length ? a.join(' · ') : 'Toute la marque (aucun filtre)';
  }
  function spPanel(r) {
    var l = r.shortcuts.map(function (x) {
      x.brandName = r.name;
      return '<div class="bm-sl' + (x.active ? '' : ' off') + '">' + (x.image_mode === 'image' && x.image ? '<span class="th"><img src="' + esc(x.image) + '" alt=""></span>' : '') + '<div class="grow"><b>' + esc(x.title || r.name) + '</b><small>' + esc(scText(x)) + '</small></div>' +
        '<div class="form-check form-switch m-0" title="Afficher dans le portail"><input class="form-check-input" type="checkbox" data-sact="' + x.id + '"' + (x.active ? ' checked' : '') + '></div>' +
        '<button class="btn btn-outline-secondary" type="button" data-sedit="' + r.id + ':' + x.id + '"><i class="fas fa-pen"></i></button>' +
        '<button class="btn btn-outline-danger" type="button" data-sdel="' + x.id + '"><i class="fas fa-trash"></i></button></div>';
    }).join('');
    return '<div class="bm-sp">' + (l || '<div class="bm-sn">Aucun raccourci : le client voit la marque seule (clic = toute la marque).</div>') +
      '<div><button class="btn btn-sm btn-primary" type="button" data-snew="' + r.id + '"><i class="fas fa-plus me-1"></i>Nouveau raccourci</button></div>' +
      (l ? '<div class="bm-sn">Quand une marque a des raccourcis, le client voit un bouton par raccourci à la place du bouton de la marque.</div>' : '') + '</div>';
  }
  function paint() {
    $('bmList').innerHTML = rows.length ? rows.map(function (r) {
      return '<div class="bm-r' + (r.active ? '' : ' off') + '" draggable="true" data-id="' + r.id + '"><span class="bm-h" title="Glisser pour changer l\'ordre">⋮⋮</span>' +
        '<label class="bm-l" title="Cliquer pour déposer un logo">' + (r.logo ? '<img src="' + esc(r.logo) + '" alt="">' : '<span>Logo<br>à ajouter</span>') + '<input type="file" accept="image/png,image/jpeg,image/webp" hidden data-logo="' + r.id + '"></label>' +
        '<div class="bm-n">' + esc(r.name) + (r.title ? ' <span style="font-weight:600;color:#6B7A99">→ ' + esc(r.title) + '</span>' : '') + '<small>' + r.items + ' article' + (r.items > 1 ? 's' : '') + ' actif' + (r.items > 1 ? 's' : '') + (r.items === 0 ? ' — masquée côté client' : '') + '</small>' + '</div>' +
        '<div class="bm-a"><div class="form-check form-switch m-0" title="Afficher dans le portail"><input class="form-check-input" type="checkbox" data-act="' + r.id + '"' + (r.active ? ' checked' : '') + '></div>' +
        '<button class="btn btn-outline-primary" data-sp="' + r.id + '" type="button" title="Créer et gérer les raccourcis de cette marque"><i class="fas fa-bolt"></i> Raccourcis' + (r.shortcuts.length ? ' (' + r.shortcuts.length + ')' : '') + '</button>' +
        (r.logo ? '<button class="btn btn-outline-secondary" data-rl="' + r.id + '" type="button" title="Retirer le logo"><i class="fas fa-image"></i></button>' : '') +
        '<button class="btn btn-outline-danger" data-del="' + r.id + '" type="button" title="Retirer cette marque"><i class="fas fa-trash"></i></button></div>' + (openSp[r.id] ? spPanel(r) : '') + '</div>';
    }).join('') : '<div class="bm-empty">Aucune marque pour l\'instant. Ajoutez-en une, ou utilisez le bouton ci-dessous pour partir des marques les plus fournies.</div>';
    var live = rows.filter(function (r) { return r.active && (r.items > 0 || r.shortcuts.some(function (x) { return x.active; })); });
    $('bmPv').innerHTML = live.length ? live.map(function (r) {
      var lg = r.logo ? '<img src="' + esc(r.logo) + '" alt="">' : '<i>' + ini(r.name) + '</i>', act = r.shortcuts.filter(function (x) { return x.active; });
      if (!act.length) return '<div class="bm-t">' + lg + '<b>' + esc(r.name) + '</b></div>';
      return act.map(function (x) {
        var t = x.image_mode === 'image' && x.image ? '<img src="' + esc(x.image) + '" alt="">' : (x.image_mode === 'none' ? '<i>' + ini(x.title || r.name) + '</i>' : lg);
        return '<div class="bm-t">' + t + '<b>' + esc(x.title || r.name) + '</b></div>';
      }).join('');
    }).join('') : '<div class="bm-empty" style="grid-column:1/-1">Rien à afficher.</div>';
  }
  function load() {
    return call(U.data).then(function (j) {
      rows = j.rows; allBrands = j.all_brands || [];
      $('bmSel').innerHTML = '<option value="">Choisir une marque à ajouter…</option>' + j.available.map(function (b) { return '<option value="' + b.id + '">' + esc(b.name) + ' (' + b.items + ')</option>'; }).join('');
      paint();
    }).catch(function () { $('bmList').innerHTML = '<div class="bm-empty" style="color:#B4232A">Chargement impossible. Rechargez la page.</div>'; });
  }
  $('bmAdd').addEventListener('click', function () { var v = $('bmSel').value; if (!v) return; post(U.add, {brand_id: v}).then(load).catch(function () { toast('Ajout impossible', false); }); });
  $('bmAuto').addEventListener('click', function () { post(U.auto).then(function (j) { toast(j.added + ' marque(s) ajoutée(s)'); return load(); }).catch(function () { toast('Action impossible', false); }); });
  $('bmList').addEventListener('change', function (e) {
    var t = e.target;
    if (t.hasAttribute('data-sact')) { var f2 = new FormData(); f2.append('active', t.checked ? 1 : 0); call(U.base + '/raccourcis/' + t.getAttribute('data-sact') + '/actif', {method: 'POST', body: f2}).then(load).catch(function () { toast('Enregistrement impossible', false); load(); }); return; }
    if (t.hasAttribute('data-act')) { var fd = new FormData(); fd.append('active', t.checked ? 1 : 0); call(U.base + '/' + t.getAttribute('data-act') + '/save', {method: 'POST', body: fd}).then(load).catch(function () { toast('Enregistrement impossible', false); load(); }); }
    if (t.hasAttribute('data-logo') && t.files[0]) {
      if (t.files[0].size > 1.5 * 1024 * 1024) { toast('Logo trop lourd (1,5 Mo max)', false); t.value = ''; return; }
      var f = new FormData(); f.append('logo', t.files[0]);
      call(U.base + '/' + t.getAttribute('data-logo') + '/save', {method: 'POST', body: f}).then(function () { toast('Logo enregistré'); return load(); }).catch(function () { toast('Logo refusé (PNG, JPG ou WebP)', false); });
    }
  });
  $('bmList').addEventListener('click', function (e) {
    var sp = e.target.closest('[data-sp]'), sn = e.target.closest('[data-snew]'), se = e.target.closest('[data-sedit]'), sd = e.target.closest('[data-sdel]');
    var byId = function (id) { return rows.filter(function (x) { return String(x.id) === String(id); })[0]; };
    if (sp) { var k = sp.getAttribute('data-sp'); openSp[k] = !openSp[k]; paint(); return; }
    if (sn) { var rw = byId(sn.getAttribute('data-snew')); if (rw) openShortcut(rw, null); return; }
    if (se) { var pr = se.getAttribute('data-sedit').split(':'), r2 = byId(pr[0]); if (r2) { var s2 = r2.shortcuts.filter(function (x) { return String(x.id) === pr[1]; })[0]; if (s2) openShortcut(r2, s2); } return; }
    if (sd) { if (confirm('Supprimer ce raccourci ?')) call(U.base + '/raccourcis/' + sd.getAttribute('data-sdel'), {method: 'DELETE'}).then(load).catch(function () { toast('Suppression impossible', false); }); return; }
    var d = e.target.closest('[data-del]'), l = e.target.closest('[data-rl]');
    if (d && confirm('Retirer cette marque de la liste du portail ? (la marque et ses articles ne sont pas supprimés)')) call(U.base + '/' + d.getAttribute('data-del'), {method: 'DELETE'}).then(load);
    if (l) { var fd = new FormData(); fd.append('remove_logo', 1); call(U.base + '/' + l.getAttribute('data-rl') + '/save', {method: 'POST', body: fd}).then(load); }
  });
  /* ── réglage du raccourci d'une marque ── */
  function openShortcut(row, sc) {
    sc = sc || {id: 0, title: '', category: '', sub: '', ref: '', refm: 'starts', desc: '', descm: 'contains', top: 0, active: true};
    var rowSrc = row; row = Object.assign({}, sc, {id: rowSrc.id, name: rowSrc.name, brand_id: rowSrc.brand_id}); var scId = sc.id;
    var ov = document.createElement('div'); ov.className = 'bsc-ov';
    ov.innerHTML = '<div class="bsc"><div style="padding:40px;text-align:center;color:#6B7A99">Chargement…</div></div>';
    document.body.appendChild(ov);
    function close() { document.removeEventListener('keydown', onKey); if (ov.parentNode) ov.parentNode.removeChild(ov); }
    function onKey(e) { if (e.key === 'Escape') close(); }
    document.addEventListener('keydown', onKey);
    ov.addEventListener('mousedown', function (e) { if (e.target === ov) close(); });
    var extra = (row.extra || []).map(function (e) { return {id: String(e.id), name: e.name}; });
    var imgMode = row.image_mode || 'logo', imgFile = null, imgRemove = false, imgUrl = row.image || null;
    function famUrl() { return U.base + '/' + row.brand_id + '/familles' + (extra.length ? '?brands=' + extra.map(function (e) { return e.id; }).join(',') : ''); }
    call(famUrl()).then(function (j) { draw(j.families || []); }).catch(function () { close(); toast('Familles indisponibles', false); });

    function draw(fam) {
      function o(list, sel, all) { return '<option value="">' + esc(all) + '</option>' + list.map(function (x) { return '<option value="' + esc(x.id) + '"' + (String(x.id) === String(sel) ? ' selected' : '') + '>' + esc(x.name) + ' (' + x.n + ')</option>'; }).join(''); }
      var topMode = row.top === 0 ? '0' : (row.top === 10 ? '10' : (row.top === 20 ? '20' : 'custom'));
      ov.innerHTML = '<div class="bsc"><div class="bsc-h"><div><h5>' + (scId ? 'Modifier le raccourci' : 'Nouveau raccourci') + ' · ' + esc(row.name) + '</h5><small>Le client verra ce bouton dans « Raccourci » : un clic affiche directement les articles de cette sélection.</small></div><button type="button" class="x" data-x aria-label="Fermer">&times;</button></div>' +
        '<form id="bscF" autocomplete="off"><div class="bsc-b">' +
        '<div class="bsc-f"><label for="bscTitle">Titre du raccourci</label><input type="text" id="bscTitle" class="form-control" maxlength="80" placeholder="' + esc(row.name) + '" value="' + esc(row.title) + '"><span class="bsc-hint">Laissez vide pour utiliser le nom de la marque.</span></div>' +
        '<div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="bscAct"' + (sc.active ? ' checked' : '') + '><label class="form-check-label" for="bscAct" style="font-weight:600">Afficher dans le portail</label></div>' +
        '<div class="bsc-f"><span>Marques de ce raccourci</span><div class="bsc-br" id="bscBr"></div><span class="bsc-hint">Ajoutez d\'autres marques pour réunir leurs articles dans un seul bouton (ex. « Batteries » = Banner + Reborn).</span></div>' +
        '<div class="bsc-2"><div class="bsc-f"><label for="bscCat">Famille</label><select id="bscCat" class="form-select">' + o(fam, row.category, 'Toutes les familles') + '</select></div>' +
        '<div class="bsc-f"><label for="bscSub">Sous-famille</label><select id="bscSub" class="form-select"></select></div></div>' +
        '<div class="bsc-f"><label>Référence</label><div class="bsc-m"><select id="bscRm" class="form-select"><option value="starts">Commence par</option><option value="contains">Contient</option></select><input type="text" id="bscR" class="form-control" maxlength="60" value="' + esc(row.ref) + '" placeholder="ex. 0986"></div></div>' +
        '<div class="bsc-f"><label>Désignation</label><div class="bsc-m"><select id="bscDm" class="form-select"><option value="starts">Commence par</option><option value="contains">Contient</option></select><input type="text" id="bscD" class="form-control" maxlength="120" value="' + esc(row.desc) + '" placeholder="ex. plaquettes"></div></div>' +
        '<div class="bsc-f"><span>Top ventes de la marque (par défaut)</span><div class="bsc-t" id="bscT"><button type="button" data-t="0">Aucun</button><button type="button" data-t="10">Top 10</button><button type="button" data-t="20">Top 20</button><button type="button" data-t="custom">Personnalisé</button><input type="number" id="bscTn" class="form-control" min="1" max="200" placeholder="Nombre" value="' + (topMode === 'custom' ? row.top : '') + '"></div><span class="bsc-hint">Les articles les plus vendus de la sélection (quantités livrées, 12 derniers mois).</span></div>' +
        '<div class="bsc-f bsc-pin"><span>Articles précis<em class="pn" id="bscPinN"></em></span>' + (scId ?
          '<span class="bsc-hint">Ajoutez des articles un par un ou par liste Excel : le raccourci affichera <b>uniquement ces articles</b> (marques et filtres ci-dessus ignorés). Les articles sont enregistrés tout de suite.</span>' +
          '<div class="ps"><input type="text" id="bscPs" class="form-control form-control-sm" placeholder="Rechercher un article à ajouter : référence, réf. d\'appel ou désignation" autocomplete="off"><div class="pr" id="bscPr" hidden></div></div>' +
          '<div class="pi"><a href="' + esc(U.pinBase + '/modele') + '" class="btn btn-sm btn-outline-secondary"><i class="fas fa-file-excel"></i> Modèle Excel</a>' +
          '<input type="file" id="bscPf" accept=".xlsx,.xls,.csv,.txt" class="form-control form-control-sm" style="max-width:230px">' +
          '<label><input type="radio" name="bscPm" value="add" checked> Ajouter</label><label><input type="radio" name="bscPm" value="replace"> Remplacer la liste</label>' +
          '<button type="button" class="btn btn-sm btn-primary" id="bscPi">Importer</button></div>' +
          '<details><summary class="bsc-hint" style="cursor:pointer">Ou coller une liste de références (une par ligne)</summary><textarea id="bscPt" class="form-control mt-1" rows="3" placeholder="0986494521&#10;V10-0870&#10;AP-77"></textarea><button type="button" class="btn btn-sm btn-outline-primary mt-1" id="bscPtb">Importer la liste collée</button></details>' +
          '<div id="bscRep"></div><div class="pl" id="bscPl"></div><div><button type="button" class="btn btn-sm btn-outline-danger" id="bscPc" hidden>Vider la liste</button></div>'
          : '<span class="bsc-hint">Enregistrez d\'abord le raccourci : vous pourrez ensuite y ajouter des articles précis (à la main ou par liste Excel).</span>') + '</div>' +
        '<div class="bsc-f bsc-im"><span>Image du bouton</span><div class="bsc-imo" id="bscImo"><label><input type="radio" name="bscIm" value="logo"><span>Logo de la marque</span></label><label><input type="radio" name="bscIm" value="image"><span>Image du raccourci</span></label><label><input type="radio" name="bscIm" value="none"><span>Aucune (initiale)</span></label></div>' +
        '<div class="bsc-imp" id="bscImp"><div class="pv" id="bscPv"></div><div><input type="file" id="bscFile" accept="image/png,image/jpeg,image/webp"><div class="bsc-hint">PNG, JPG ou WebP, 1,5 Mo max. Fond transparent de préférence.</div></div></div></div>' +
        '</div><div class="bsc-f2"><button type="button" class="btn btn-outline-secondary" id="bscClear">Effacer les filtres</button><button type="button" class="btn btn-light" data-x>Annuler</button>' + (scId ? '' : '<button type="button" class="btn btn-outline-primary" id="bscOk2">Enregistrer et ajouter des articles</button>') + '<button type="submit" class="btn btn-primary" id="bscOk">Enregistrer</button></div></form></div>';
      var $c = $('bscCat'), $s = $('bscSub'), $tn = $('bscTn'), mode = topMode;
      $('bscRm').value = row.refm; $('bscDm').value = row.descm;
      function paintBr() {
        var taken = {}; taken[String(row.brand_id)] = 1; extra.forEach(function (e) { taken[e.id] = 1; });
        var opts = allBrands.filter(function (b) { return !taken[String(b.id)]; }).map(function (b) { return '<option value="' + b.id + '">' + esc(b.name) + ' (' + b.items + ')</option>'; }).join('');
        $('bscBr').innerHTML = '<span class="bsc-bc main">' + esc(row.name) + '</span>' + extra.map(function (e) { return '<span class="bsc-bc">' + esc(e.name) + '<button type="button" data-rb="' + esc(e.id) + '" title="Retirer">&times;</button></span>'; }).join('') +
          (extra.length < 12 ? '<select id="bscAddB" class="form-select form-select-sm" style="width:auto;min-width:180px"><option value="">+ Ajouter une marque…</option>' + opts + '</select>' : '');
      }
      function reloadFam() {
        call(famUrl()).then(function (j) {
          fam = j.families || [];
          var keep = $c.value; $c.innerHTML = o(fam, keep, 'Toutes les familles');
          if (keep && !fam.some(function (x) { return x.id === keep; })) $c.value = '';
          subs($s.value);
        }).catch(function () { toast('Familles indisponibles', false); });
      }
      function paintIm() {
        [].forEach.call(document.querySelectorAll('input[name=bscIm]'), function (r) { r.checked = r.value === imgMode; });
        $('bscImp').style.display = imgMode === 'image' ? '' : 'none';
        var pv = $('bscPv'), src = imgFile ? URL.createObjectURL(imgFile) : (imgRemove ? null : imgUrl);
        pv.innerHTML = src ? '<img src="' + esc(src) + '" alt="">' : '<span style="font-size:.62rem;color:#8A97B2;font-weight:700;text-align:center">Aucune<br>image</span>';
      }
      $('bscBr').addEventListener('click', function (e) { var b = e.target.closest('[data-rb]'); if (!b) return; extra = extra.filter(function (x) { return x.id !== b.getAttribute('data-rb'); }); paintBr(); reloadFam(); });
      $('bscBr').addEventListener('change', function (e) {
        if (e.target.id !== 'bscAddB' || !e.target.value) return;
        var b = allBrands.filter(function (x) { return String(x.id) === e.target.value; })[0];
        if (b) { extra.push({id: String(b.id), name: b.name}); paintBr(); reloadFam(); }
      });
      $('bscImo').addEventListener('change', function (e) { if (e.target.name === 'bscIm') { imgMode = e.target.value; paintIm(); } });
      $('bscFile').addEventListener('change', function () {
        var f = this.files[0]; if (!f) return;
        if (f.size > 1.5 * 1024 * 1024) { toast('Image trop lourde (1,5 Mo max)', false); this.value = ''; return; }
        imgFile = f; imgRemove = false; imgMode = 'image'; paintIm();
      });
      paintBr(); paintIm();
      /* ── articles précis du raccourci (enregistrés immédiatement, sans passer par « Enregistrer ») ── */
      if (scId) (function () {
        var pb = U.pinBase + '/' + scId + '/articles', $pn = $('bscPinN'), $pl = $('bscPl'), $rep = $('bscRep'), $pr = $('bscPr'), $ps = $('bscPs'), tmr = null;
        function setCount(n, extra) { $pn.textContent = n > 0 ? '· ' + n + (n > 1 ? ' articles' : ' article') + (extra ? ' (300 premiers affichés)' : '') : ''; $('bscPc').hidden = !(n > 0); row.pins = n; }
        function paintList() {
          call(pb).then(function (j) {
            setCount(j.total, j.total > j.items.length);
            $pl.style.display = j.items.length ? '' : 'none';
            $pl.innerHTML = j.items.map(function (x) {
              return '<div class="' + (x.active ? '' : 'off') + '"><b>' + esc(x.code) + '</b><span class="nm" title="' + esc(x.name) + '">' + esc(x.brand ? x.brand + ' · ' : '') + esc(x.name) + '</span>' +
                (x.input && x.input !== x.code ? '<small title="Écrit dans le fichier">« ' + esc(x.input) + ' »</small>' : '') + '<button type="button" data-pr="' + x.id + '" title="Retirer">&times;</button></div>';
            }).join('');
          }).catch(function (err) { toast(err && err.message ? err.message : 'Liste indisponible', false); });
        }
        function renderReport(r) {
          var h = '<div class="rep"><div class="ok">' + r.lines + ' ligne' + (r.lines > 1 ? 's' : '') + ' lue' + (r.lines > 1 ? 's' : '') + ' : ' + r.added + ' article' + (r.added > 1 ? 's' : '') + ' ajouté' + (r.added > 1 ? 's' : '') + (r.already ? ', ' + r.already + ' déjà dans la liste' : '') + '.</div>';
          var v = r.via || {}, d = [];
          if (v.code) d.push(v.code + ' par référence'); if (v.ref_appel) d.push(v.ref_appel + " par réf. d'appel"); if (v.autre) d.push(v.autre + ' par autre référence (TecDoc, code-barres)'); if (v.zero) d.push(v.zero + ' après correction du zéro de tête');
          if (d.length) h += '<div>' + esc(d.join(' · ')) + '</div>';
          if (r.refused) h += '<div class="bad">' + r.refused + ' article(s) refusé(s) : limite de 2000 par raccourci.</div>';
          function lst(title, arr, n, fmt) { if (!n) return ''; return '<div class="bad" style="margin-top:4px">' + esc(title) + ' (' + n + ')</div><ul>' + arr.map(fmt).join('') + (n > arr.length ? '<li>… et ' + (n - arr.length) + ' autres</li>' : '') + '</ul>'; }
          h += lst('Introuvables : rien ajouté', r.missing || [], r.missing_n, function (x) { return '<li>ligne ' + x.row + ' : ' + esc(x.ref) + '</li>'; });
          h += lst('Articles inactifs : non ajoutés', r.inactive || [], r.inactive_n, function (x) { return '<li>ligne ' + x.row + ' : ' + esc(x.ref) + '</li>'; });
          h += lst('Plusieurs articles pour une même référence : tous ajoutés, à vérifier', r.multi || [], r.multi_n, function (x) { return '<li>ligne ' + x.row + ' : ' + esc(x.ref) + ' (' + x.n + ' articles)</li>'; });
          $rep.innerHTML = h + '</div>';
        }
        function done() { return load(); }
        function runImport(fd, btn) {
          fd.append('mode', (document.querySelector('input[name=bscPm]:checked') || {}).value || 'add');
          if (fd.get('mode') === 'replace' && !confirm('Remplacer toute la liste actuelle par ce fichier ?')) return;
          btn.disabled = true; var t = btn.textContent; btn.textContent = 'Import en cours…';
          call(pb.replace('/articles', '/import'), {method: 'POST', body: fd}).then(function (j) { renderReport(j.report); paintList(); done(); toast('Import terminé'); })
            .catch(function (err) { toast(err && err.message && err.message.indexOf('HTTP ') !== 0 ? err.message : 'Import impossible (voir storage/logs/laravel.log)', false); })
            .then(function () { btn.disabled = false; btn.textContent = t; });
        }
        $('bscPi').addEventListener('click', function () {
          var f = $('bscPf').files[0]; if (!f) { toast('Choisissez un fichier Excel ou CSV', false); return; }
          var fd = new FormData(); fd.append('file', f); runImport(fd, this);
        });
        $('bscPtb').addEventListener('click', function () {
          var t = $('bscPt').value; if (!t.trim()) { toast('Collez au moins une référence', false); return; }
          var fd = new FormData(); fd.append('text', t); runImport(fd, this);
        });
        $ps.addEventListener('keydown', function (e) { if (e.key === 'Enter') e.preventDefault(); });
        $ps.addEventListener('input', function () {
          clearTimeout(tmr); var q = $ps.value.trim();
          if (q.length < 2) { $pr.hidden = true; return; }
          tmr = setTimeout(function () {
            call(U.pinBase + '/recherche-articles?q=' + encodeURIComponent(q)).then(function (j) {
              $pr.innerHTML = (j.items || []).length ? j.items.map(function (x) { return '<button type="button" data-pa="' + x.id + '"><b>' + esc(x.code) + '</b> ' + esc(x.brand || '') + '<br><small>' + esc(x.name) + (x.ref_appel ? ' · réf. d\'appel ' + esc(x.ref_appel) : '') + '</small></button>'; }).join('') : '<div style="padding:8px 12px;font-size:.8rem;color:#6B7A99">Aucun article actif trouvé.</div>';
              $pr.hidden = false;
            }).catch(function () { $pr.hidden = true; });
          }, 250);
        });
        $pr.addEventListener('click', function (e) {
          var b = e.target.closest('[data-pa]'); if (!b) return;
          call(pb, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({item_id: b.getAttribute('data-pa')})}).then(function (j) { toast(j.already ? 'Déjà dans la liste' : 'Article ajouté'); $pr.hidden = true; $ps.value = ''; paintList(); done(); })
            .catch(function (err) { toast(err && err.message ? err.message : 'Ajout impossible', false); });
        });
        $pl.addEventListener('click', function (e) {
          var b = e.target.closest('[data-pr]'); if (!b) return;
          call(pb + '/' + b.getAttribute('data-pr'), {method: 'DELETE'}).then(function () { paintList(); done(); }).catch(function () { toast('Retrait impossible', false); });
        });
        $('bscPc').addEventListener('click', function () {
          if (!confirm('Vider toute la liste d\'articles de ce raccourci ? Il reprendra ses filtres.')) return;
          call(pb, {method: 'DELETE'}).then(function () { $rep.innerHTML = ''; paintList(); done(); }).catch(function () { toast('Impossible de vider la liste', false); });
        });
        paintList();
      })();
      function subs(sel) { var f = fam.filter(function (x) { return x.id === $c.value; })[0], l = f ? f.subs : []; $s.innerHTML = o(l, sel, l.length ? 'Toutes les sous-familles' : (f ? 'Aucune sous-famille' : 'Choisir une famille')); $s.disabled = !l.length; }
      function top(m) { mode = m; [].forEach.call($('bscT').querySelectorAll('button'), function (b) { b.classList.toggle('on', b.getAttribute('data-t') === m); }); $tn.style.display = m === 'custom' ? '' : 'none'; }
      if ($c.value !== String(row.category)) $c.value = '';
      subs(row.sub); top(mode);
      $c.addEventListener('change', function () { subs(''); });
      $('bscT').addEventListener('click', function (e) { var b = e.target.closest('button'); if (b) { top(b.getAttribute('data-t')); if (mode === 'custom') $tn.focus(); } });
      ov.addEventListener('click', function (e) { if (e.target.closest('[data-x]')) close(); });
      $('bscClear').addEventListener('click', function () { $c.value = ''; subs(''); $('bscR').value = ''; $('bscD').value = ''; $('bscRm').value = 'starts'; $('bscDm').value = 'contains'; top('0'); });
      var reopen = false;
      if ($('bscOk2')) $('bscOk2').addEventListener('click', function () { reopen = true; $('bscF').requestSubmit ? $('bscF').requestSubmit() : $('bscOk').click(); });
      $('bscF').addEventListener('submit', function (e) {
        e.preventDefault();
        var n = mode === 'custom' ? Math.max(1, Math.min(200, parseInt($tn.value, 10) || 0)) : (parseInt(mode, 10) || 0);
        var fd = new FormData();
        fd.append('active', $('bscAct').checked ? 1 : 0); fd.append('title', $('bscTitle').value.trim()); fd.append('category_id', $c.value); fd.append('subcategory_id', $s.value);
        fd.append('ref_q', $('bscR').value.trim()); fd.append('ref_mode', $('bscRm').value); fd.append('desc_q', $('bscD').value.trim()); fd.append('desc_mode', $('bscDm').value); fd.append('top_n', n);
        fd.append('extra_brands', extra.map(function (x) { return x.id; }).join(',')); fd.append('image_mode', imgMode);
        if (imgFile) fd.append('image', imgFile); else if (imgRemove) fd.append('remove_image', 1);
        if (mode === 'custom' && !(parseInt($tn.value, 10) > 0)) { toast('Indiquez le nombre d\'articles du top', false); return; }
        var ok = $('bscOk'); ok.disabled = true; ok.textContent = 'Enregistrement…';
        call(U.base + '/' + row.id + '/raccourcis' + (scId ? '/' + scId : ''), {method: 'POST', body: fd}).then(function (j) { close(); openSp[row.id] = true; toast('Raccourci enregistré'); var again = reopen && j && j.id; return load().then(function () { if (again) { var rw = rows.filter(function (x) { return String(x.id) === String(rowSrc.id); })[0]; var s3 = rw && rw.shortcuts.filter(function (x) { return String(x.id) === String(j.id); })[0]; if (rw && s3) openShortcut(rw, s3); } }); })
          .catch(function (err) { reopen = false; ok.disabled = false; ok.textContent = 'Enregistrer'; toast(err && err.message && err.message.indexOf('HTTP ') !== 0 ? err.message : 'Enregistrement impossible (erreur serveur : voir storage/logs/laravel.log)', false); });
      });
    }
  }
  var dragEl = null;
  $('bmList').addEventListener('dragstart', function (e) { var r = e.target.closest('.bm-r'); if (!r) return; dragEl = r; r.classList.add('drag'); e.dataTransfer.effectAllowed = 'move'; try { e.dataTransfer.setData('text/plain', r.getAttribute('data-id')); } catch (x) {} });
  $('bmList').addEventListener('dragover', function (e) { e.preventDefault(); var r = e.target.closest('.bm-r'); [].forEach.call(this.children, function (c) { c.classList.toggle('over', c === r && c !== dragEl); }); });
  $('bmList').addEventListener('drop', function (e) {
    e.preventDefault(); var r = e.target.closest('.bm-r'); if (!dragEl || !r || r === dragEl) return;
    var kids = [].slice.call(this.children); if (kids.indexOf(dragEl) < kids.indexOf(r)) r.parentNode.insertBefore(dragEl, r.nextSibling); else r.parentNode.insertBefore(dragEl, r);
    var ids = [].map.call(this.children, function (c) { return c.getAttribute('data-id'); });
    rows.sort(function (a, b) { return ids.indexOf(String(a.id)) - ids.indexOf(String(b.id)); });
    post(U.order, {ids: ids}).then(paint).catch(function () { toast('Ordre non enregistré', false); load(); });
  });
  $('bmList').addEventListener('dragend', function () { if (dragEl) dragEl.classList.remove('drag'); [].forEach.call(this.children, function (c) { c.classList.remove('over'); }); dragEl = null; });
  load();
})();
</script>

</body>
</html>
