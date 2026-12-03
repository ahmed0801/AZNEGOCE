<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Inventaires — AZ ERP</title>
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
                            <li><a href="/inventaires"><span class="sub-item">Inventaires</span></a></li>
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
.iv,.iv-ov,.iv-toast{--ink:#1E2D4A;--mut:#6B7A99;--line:#E6EBF3;--bl:#2563EB;--gr:#12A56B;--am:#F5A524;--rd:#E5484D;--bg:#F5F7FB}
.iv *{box-sizing:border-box}
.iv-hero{display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;border-radius:18px;padding:22px 26px;color:#fff;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 60%,#2563EB 130%);margin-bottom:16px}
.iv-hero h3{margin:0;font-weight:800;letter-spacing:-.01em}.iv-hero p{margin:4px 0 0;opacity:.82;font-size:.9rem;max-width:620px}
.iv-hero .meta{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}.iv-hero .meta span{background:rgba(255,255,255,.14);border-radius:999px;padding:3px 11px;font-size:.78rem;font-weight:600}
.iv-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:700;font-size:.88rem;cursor:pointer;background:#fff;color:var(--ink);display:inline-flex;align-items:center;gap:7px;text-decoration:none}
.iv-btn:hover{filter:brightness(.96);color:var(--ink);text-decoration:none}
.iv-btn.pri{background:var(--bl);color:#fff}.iv-btn.pri:hover{color:#fff}.iv-btn.ok{background:var(--gr);color:#fff}.iv-btn.ok:hover{color:#fff}
.iv-btn.ghost{background:#fff;border:1.5px solid var(--line);color:var(--ink)}.iv-btn.dng{background:#fff;border:1.5px solid #F3C4C6;color:#B4232A}
.iv-btn[disabled]{opacity:.55;cursor:not-allowed}
.iv-card{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(30,45,74,.07);padding:0;overflow:hidden;margin-bottom:14px}
.iv-card.pad{padding:16px 18px}
.iv table{width:100%;border-collapse:collapse}
.iv th{font-size:.7rem;font-weight:700;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;text-align:left;padding:11px 14px;border-bottom:1.5px solid var(--line);background:#FAFBFE;position:sticky;top:0;z-index:2}
.iv td{padding:10px 14px;border-bottom:1px solid #EEF2F7;font-size:.88rem;color:var(--ink);vertical-align:middle}
.iv tr:last-child td{border-bottom:0}
.iv .r{text-align:right}.iv .mut{color:var(--mut)}.iv small{color:var(--mut);display:block;font-size:.72rem}
.iv .b{display:inline-block;border-radius:999px;padding:2px 10px;font-size:.74rem;font-weight:700}
.iv .b.en_cours{background:#E6F0FF;color:#1D4ED8}.iv .b.valide{background:#DDF5EA;color:#0B7A4F}.iv .b.annule{background:#EEF1F6;color:#6B7A99}
.iv .pos{color:#0B7A4F;font-weight:700}.iv .neg{color:#B4232A;font-weight:700}
.iv .prog{height:6px;border-radius:99px;background:#E8EDF5;overflow:hidden;min-width:90px;margin-top:4px}.iv .prog i{display:block;height:100%;background:var(--gr);border-radius:99px;transition:width .3s}
.iv-empty{padding:46px 20px;text-align:center;color:var(--mut)}.iv-empty i{font-size:2.2rem;color:#C5CEDF;display:block;margin-bottom:10px}
.iv-ov{position:fixed;inset:0;background:rgba(16,24,40,.55);z-index:9998;display:none;align-items:center;justify-content:center;padding:16px}
.iv-ov.on{display:flex}
.iv-md{background:#fff;border-radius:16px;width:100%;max-width:520px;max-height:92vh;overflow:auto;box-shadow:0 24px 70px rgba(0,0,0,.35)}
.iv-md header{padding:18px 22px 6px;font-weight:800;font-size:1.05rem;color:var(--ink)}
.iv-md .bd{padding:6px 22px 8px;font-size:.88rem;color:#334155}
.iv-md footer{padding:14px 22px 20px;display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap}
.iv-md label.fl{display:block;font-size:.7rem;font-weight:700;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;margin:12px 0 4px}
.iv-md select,.iv-md input[type=text],.iv-md input[type=date],.iv-md textarea{width:100%;border:1.5px solid var(--line);border-radius:10px;padding:9px 12px;font-size:.9rem;background:#fff;color:var(--ink)}
.iv-opt{display:flex;gap:10px;align-items:flex-start;border:1.5px solid var(--line);border-radius:12px;padding:10px 12px;margin-top:8px;cursor:pointer}
.iv-opt input{margin-top:3px}.iv-opt b{display:block;font-size:.88rem}.iv-opt span{font-size:.78rem;color:var(--mut)}
.iv-opt.sel{border-color:var(--bl);background:#F3F7FF}
.iv-err{color:#B4232A;font-size:.84rem;margin-top:10px;display:none}
.iv-warn{background:#FFF7E6;border:1px solid #FBD58A;border-radius:10px;padding:10px 12px;font-size:.82rem;color:#7A4E00;margin-top:10px}
.iv-toast{position:fixed;left:50%;bottom:22px;transform:translateX(-50%);background:#1a2035;color:#fff;border-radius:12px;padding:10px 18px;font-size:.88rem;font-weight:600;z-index:99999;box-shadow:0 12px 36px rgba(0,0,0,.35);display:none;max-width:90vw}
.iv-toast.err{background:#B4232A}
.iv-md.wide{max-width:780px}
.iv-g2{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
@media (max-width:640px){.iv-g2{grid-template-columns:1fr}}
.iv-sec{margin:18px 0 2px;padding-top:12px;border-top:1.5px solid var(--line);font-weight:800;font-size:.86rem;color:var(--ink)}
.iv-sec small{display:block;font-weight:500;font-size:.76rem;color:var(--mut)}
.iv-md input[type=text],.iv-md input[type=date],.iv-md select{height:42px;box-sizing:border-box;width:100%}
.pk{position:relative}
.pk-box{display:flex;flex-wrap:wrap;gap:6px;border:1.5px solid var(--line);border-radius:10px;padding:5px 8px;background:#fff;min-height:42px;cursor:text;align-items:center}
.pk-box:focus-within{border-color:var(--bl);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
.pk-chip{display:inline-flex;align-items:center;gap:4px;background:#E6F0FF;color:#1D4ED8;border-radius:999px;padding:2px 4px 2px 10px;font-size:.76rem;font-weight:700;max-width:100%}
.pk-chip span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:190px}
.pk-chip button{border:0;background:none;color:#1D4ED8;font-size:1.05rem;line-height:1;cursor:pointer;padding:0 5px}
.iv-md .pk-box input.pk-in{border:0;outline:0;box-shadow:none;flex:1;min-width:110px;font-size:.86rem;background:transparent;padding:4px;height:28px;width:auto;border-radius:0}
.pk-list{position:absolute;left:0;right:0;top:100%;margin-top:4px;background:#fff;border:1.5px solid var(--line);border-radius:10px;box-shadow:0 14px 40px rgba(16,24,40,.2);max-height:230px;overflow:auto;z-index:20;display:none}
.pk-list.on{display:block}
.pk-it{display:flex;align-items:center;gap:8px;padding:7px 12px;font-size:.85rem;cursor:pointer;color:var(--ink)}
.pk-it:hover,.pk-it.hl{background:#F3F7FF}.pk-it.sel{font-weight:800;color:#1D4ED8}
.pk-it i{font-style:normal;width:14px;color:#1D4ED8}
.pk-empty{padding:10px 12px;color:var(--mut);font-size:.82rem}
.iv-est{margin-top:14px;border-radius:10px;padding:10px 14px;font-size:.88rem;font-weight:700;background:#F3F7FF;color:#1D4ED8}
.iv-est.bad{background:#FDECEC;color:#B4232A}
.iv-md .bd{overflow:visible}
</style>
<div class="iv" id="iv">
  <div class="iv-hero">
    <div><h3>Inventaires</h3><p>Comptez votre stock magasin par magasin, au clavier ou avec un lecteur de code-barres. Le stock n'est modifié qu'à la validation : chaque écart devient un mouvement de stock « inventaire ».</p></div>
    <button class="iv-btn" id="ivNew" type="button"><i class="fas fa-plus"></i> Nouvel inventaire</button>
  </div>

  <div class="iv-card">
    @if(count($list) === 0)
      <div class="iv-empty"><i class="fas fa-clipboard-check"></i><b>Aucun inventaire pour l'instant</b><br>Cliquez sur « Nouvel inventaire » pour compter un magasin.</div>
    @else
    <div style="overflow-x:auto">
    <table>
      <thead><tr><th>N°</th><th>Magasin</th><th>Périmètre</th><th>État</th><th>Avancement</th><th class="r">Valeur de l'écart</th><th>Date</th><th></th></tr></thead>
      <tbody>
      @foreach($list as $i)
        <tr>
          <td><b>{{ $i['number'] }}</b>@if($i['label'])<small>{{ $i['label'] }}</small>@endif</td>
          <td>{{ $i['store'] }}</td>
          <td style="max-width:360px;font-size:.82rem">{{ $i['summary'] }}</td>
          <td><span class="b {{ $i['status'] }}">{{ $i['status'] === 'en_cours' ? 'En cours' : ($i['status'] === 'valide' ? 'Validé' : 'Annulé') }}</span></td>
          <td style="min-width:150px">{{ $i['counted'] }} / {{ $i['lines'] }} comptés<div class="prog"><i style="width:{{ $i['lines'] ? round($i['counted'] / $i['lines'] * 100) : 0 }}%"></i></div></td>
          <td class="r {{ $i['gap'] > 0 ? 'pos' : ($i['gap'] < 0 ? 'neg' : 'mut') }}">{{ ($i['gap'] > 0 ? '+' : '') . number_format($i['gap'], 2, ',', ' ') }} €</td>
          <td class="mut">{{ $i['date'] }}</td>
          <td class="r"><a class="iv-btn ghost" href="{{ route('inventories.show', $i['id']) }}">{{ $i['status'] === 'en_cours' ? 'Continuer' : 'Ouvrir' }}</a></td>
        </tr>
      @endforeach
      </tbody>
    </table>
    </div>
    @endif
  </div>
</div>

<div class="iv-ov" id="ivOv"><div class="iv-md wide" role="dialog" aria-modal="true">
  <header>Nouvel inventaire</header>
  <div class="bd">
    <div class="iv-g2">
      <div><label class="fl" for="ivStore">Magasin à compter</label>
        <select id="ivStore">@foreach($stores as $st)<option value="{{ $st->id }}">{{ $st->name }}</option>@endforeach</select></div>
      <div><label class="fl" for="ivStock">Stock dans ce magasin</label>
        <select id="ivStock"><option value="stocked">Articles qui ont du stock (le plus courant)</option><option value="negative">Stock négatif seulement</option><option value="all">Tous les articles, même sans stock</option></select></div>
    </div>
    <label class="iv-opt" id="ivInactRow" style="display:none"><input type="checkbox" id="ivInact"><div><b>Inclure aussi les articles désactivés</b><span>Par défaut, seuls les articles actifs sont repris.</span></div></label>

    <div class="iv-sec">Activité de l'article <small>Utile pour ne compter que ce qui bouge, ou au contraire ce qui dort en rayon.</small></div>
    <div class="iv-g2">
      <div><label class="fl" for="ivMoved">Mouvements de stock</label>
        <select id="ivMoved"><option value="">Peu importe</option><option value="moved">Mouvementés pendant la période</option><option value="idle">Sans aucun mouvement pendant la période</option></select></div>
      <div id="ivPerBox" style="display:none"><label class="fl" for="ivPeriod">Période</label>
        <select id="ivPeriod"><option value="30d">30 derniers jours</option><option value="month">Mois en cours</option><option value="quarter">Trimestre en cours</option><option value="6m">6 derniers mois</option><option value="12m" selected>12 derniers mois</option><option value="year">Année en cours</option><option value="last_year">Année précédente</option><option value="custom">Dates personnalisées…</option></select></div>
    </div>
    <div class="iv-g2" id="ivDates" style="display:none">
      <div><label class="fl" for="ivFrom">Du</label><input type="date" id="ivFrom"></div>
      <div><label class="fl" for="ivTo">Au</label><input type="date" id="ivTo"></div>
    </div>
    <div style="font-size:.76rem;color:var(--mut);margin-top:6px;display:none" id="ivMovedHint">Les ajustements d'inventaire ne comptent pas comme des mouvements ; les ventes, achats, retours et transferts de ce magasin comptent.</div>

    <div class="iv-sec">Restreindre à… <small>Facultatif. Les critères se cumulent ; plusieurs choix dans un même critère s'additionnent.</small></div>
    <div class="iv-g2">
      <div><label class="fl">Familles</label><div class="pk" id="pkCat"></div></div>
      <div><label class="fl">Sous-familles</label><div class="pk" id="pkSub"></div></div>
      <div><label class="fl">Marques</label><div class="pk" id="pkBrand"></div></div>
      <div><label class="fl">Fournisseurs</label><div class="pk" id="pkSup"></div></div>
    </div>
    <div class="iv-g2">
      <div><label class="fl" for="ivCode">Code article contient</label><input type="text" id="ivCode" maxlength="80" placeholder="Ex. : DQ ou 1234"></div>
      <div><label class="fl" for="ivName">Désignation contient</label><input type="text" id="ivName" maxlength="80" placeholder="Ex. : plaquette"></div>
    </div>
    <label class="fl" for="ivLoc">Emplacement contient</label>
    <input type="text" id="ivLoc" maxlength="80" placeholder="Ex. : E1- pour toute l'étagère E1">

    <label class="fl" for="ivLabel">Nom de l'inventaire (facultatif)</label>
    <input type="text" id="ivLabel" maxlength="150" placeholder="Ex. : freinage Bosch, fin d'année">
    <div class="iv-est" id="ivEst">Calcul du nombre d'articles…</div>
    <div class="iv-err" id="ivErr"></div>
  </div>
  <footer><button class="iv-btn ghost" type="button" id="ivCancel">Annuler</button><button class="iv-btn pri" type="button" id="ivGo"><i class="fas fa-play"></i> Ouvrir l'inventaire</button></footer>
</div></div>
<div class="iv-toast" id="ivToast"></div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var TOKEN = {!! json_encode(csrf_token()) !!}, URL_STORE = {!! json_encode(route('inventories.store')) !!}, URL_EST = {!! json_encode(route('inventories.estimate')) !!};
  var PICK = {!! json_encode($pick) !!};
  var ov = $('ivOv');
  var norm = function (v) { return String(v || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase(); };
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };

  /* Sélecteur à choix multiples avec recherche (puces) */
  function picker(root, items, placeholder, onChange) {
    var sel = [], all = items, hl = 0;
    root.innerHTML = '<div class="pk-box"><span class="chips" style="display:contents"></span><input class="pk-in" type="text" autocomplete="off"></div><div class="pk-list"></div>';
    var box = root.querySelector('.pk-box'), chips = root.querySelector('.chips'), inp = root.querySelector('.pk-in'), list = root.querySelector('.pk-list');
    var nameOf = function (id) { for (var i = 0; i < all.length; i++) if (all[i].id === id) return all[i].name; return id; };
    function paintChips() {
      chips.innerHTML = sel.map(function (id) { return '<span class="pk-chip"><span title="' + esc(nameOf(id)) + '">' + esc(nameOf(id)) + '</span><button type="button" data-x="' + esc(id) + '" aria-label="Retirer">×</button></span>'; }).join('');
      inp.placeholder = sel.length ? '' : placeholder;
    }
    function matches() {
      var q = norm(inp.value), out = [];
      for (var i = 0; i < all.length && out.length < 60; i++) if (!q || norm(all[i].name).indexOf(q) !== -1) out.push(all[i]);
      return out;
    }
    function paintList() {
      var m = matches(); hl = Math.min(hl, Math.max(0, m.length - 1));
      list.innerHTML = m.length ? m.map(function (it, i) { var on = sel.indexOf(it.id) !== -1; return '<div class="pk-it' + (on ? ' sel' : '') + (i === hl ? ' hl' : '') + '" data-id="' + esc(it.id) + '"><i>' + (on ? '✓' : '') + '</i>' + esc(it.name) + '</div>'; }).join('') : '<div class="pk-empty">Aucun résultat</div>';
      list.classList.add('on');
    }
    function toggle(id) { var i = sel.indexOf(id); if (i === -1) sel.push(id); else sel.splice(i, 1); paintChips(); paintList(); onChange && onChange(); }
    box.addEventListener('mousedown', function (e) { if (e.target.closest('button[data-x]')) return; setTimeout(function () { inp.focus(); }, 0); });
    chips.addEventListener('click', function (e) { var b = e.target.closest('button[data-x]'); if (b) { toggle(b.getAttribute('data-x')); } });
    inp.addEventListener('focus', function () { hl = 0; paintList(); });
    inp.addEventListener('input', function () { hl = 0; paintList(); });
    inp.addEventListener('keydown', function (e) {
      var m = matches();
      if (e.key === 'ArrowDown') { e.preventDefault(); hl = Math.min(hl + 1, m.length - 1); paintList(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); hl = Math.max(hl - 1, 0); paintList(); }
      else if (e.key === 'Enter') { e.preventDefault(); if (m[hl]) toggle(m[hl].id); }
      else if (e.key === 'Backspace' && !inp.value && sel.length) { toggle(sel[sel.length - 1]); }
      else if (e.key === 'Escape') { list.classList.remove('on'); }
    });
    list.addEventListener('mousedown', function (e) { e.preventDefault(); var it = e.target.closest('.pk-it'); if (it) toggle(it.getAttribute('data-id')); });
    document.addEventListener('mousedown', function (e) { if (!root.contains(e.target)) list.classList.remove('on'); });
    paintChips();
    return {
      get: function () { return sel.slice(); },
      setItems: function (its) { all = its; var ids = its.map(function (x) { return x.id; }); var n = sel.filter(function (id) { return ids.indexOf(id) !== -1; }); var changed = n.length !== sel.length; sel = n; paintChips(); if (changed && onChange) onChange(); }
    };
  }

  var estT;
  function estimateSoon() { clearTimeout(estT); estT = setTimeout(estimate, 350); }
  var pkCat = picker($('pkCat'), PICK.categories, 'Toutes les familles', function () {
    var c = pkCat.get(); pkSub.setItems(PICK.subcategories.filter(function (s) { return !c.length || c.indexOf(s.cat) !== -1; })); estimateSoon();
  });
  var pkSub = picker($('pkSub'), PICK.subcategories, 'Toutes les sous-familles', estimateSoon);
  var pkBrand = picker($('pkBrand'), PICK.brands, 'Toutes les marques', estimateSoon);
  var pkSup = picker($('pkSup'), PICK.suppliers, 'Tous les fournisseurs', estimateSoon);

  function params(asForm) {
    var p = asForm ? new FormData() : new URLSearchParams();
    var add = function (k, v) { if (asForm) p.append(k, v); else p.append(k, v); };
    add('store_id', $('ivStore').value); add('stock', $('ivStock').value);
    if ($('ivStock').value === 'all' && $('ivInact').checked) add('include_inactive', 1);
    pkCat.get().forEach(function (v) { add('categories[]', v); }); pkSub.get().forEach(function (v) { add('subcategories[]', v); });
    pkBrand.get().forEach(function (v) { add('brands[]', v); }); pkSup.get().forEach(function (v) { add('suppliers[]', v); });
    if ($('ivMoved').value) {
      add('moved', $('ivMoved').value); add('moved_period', $('ivPeriod').value);
      if ($('ivPeriod').value === 'custom') { if ($('ivFrom').value) add('moved_from', $('ivFrom').value); if ($('ivTo').value) add('moved_to', $('ivTo').value); }
    }
    if ($('ivCode').value.trim()) add('code_like', $('ivCode').value.trim());
    if ($('ivName').value.trim()) add('name_like', $('ivName').value.trim());
    if ($('ivLoc').value.trim()) add('location_like', $('ivLoc').value.trim());
    return p;
  }
  var estSeq = 0;
  function estimate() {
    var my = ++estSeq, box = $('ivEst'), go = $('ivGo');
    fetch(URL_EST + '?' + params(false).toString(), {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw j; return j; }); })
      .then(function (j) {
        if (my !== estSeq) return;
        var n = j.count, fmt = n.toLocaleString('fr-FR');
        box.className = 'iv-est' + ((n === 0 || n > j.max) ? ' bad' : '');
        box.textContent = n === 0 ? 'Aucun article ne correspond à ces critères.' : (n > j.max ? fmt + ' articles : trop pour un seul inventaire (maximum ' + j.max.toLocaleString('fr-FR') + '). Ajoutez un critère.' : fmt + ' article(s) à compter.');
        go.disabled = n === 0 || n > j.max;
      })
      .catch(function () { if (my === estSeq) { box.className = 'iv-est bad'; box.textContent = 'Impossible de calculer le nombre d\'articles.'; } });
  }
  ['ivStore', 'ivStock', 'ivInact'].forEach(function (id) { $(id).addEventListener('change', function () { $('ivInactRow').style.display = $('ivStock').value === 'all' ? 'flex' : 'none'; estimateSoon(); }); });
  function movedUi() {
    var on = !!$('ivMoved').value; $('ivPerBox').style.display = on ? '' : 'none'; $('ivMovedHint').style.display = on ? 'block' : 'none';
    $('ivDates').style.display = on && $('ivPeriod').value === 'custom' ? '' : 'none';
  }
  ['ivMoved', 'ivPeriod', 'ivFrom', 'ivTo'].forEach(function (id) { $(id).addEventListener('change', function () { movedUi(); estimateSoon(); }); });
  ['ivCode', 'ivName', 'ivLoc'].forEach(function (id) { $(id).addEventListener('input', estimateSoon); });

  $('ivNew').addEventListener('click', function () { ov.classList.add('on'); estimate(); });
  $('ivCancel').addEventListener('click', function () { ov.classList.remove('on'); });
  ov.addEventListener('mousedown', function (e) { if (e.target === ov) ov.classList.remove('on'); });

  $('ivGo').addEventListener('click', function () {
    var b = this, err = $('ivErr'); err.style.display = 'none';
    var fd = params(true);
    if ($('ivLabel').value.trim()) fd.append('label', $('ivLabel').value.trim());
    b.disabled = true; b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Préparation…';
    fetch(URL_STORE, {method: 'POST', body: fd, credentials: 'same-origin', headers: {'X-CSRF-TOKEN': TOKEN, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok || !j.ok) throw j; return j; }); })
      .then(function (j) { window.location = j.url; })
      .catch(function (j) {
        b.disabled = false; b.innerHTML = '<i class="fas fa-play"></i> Ouvrir l\'inventaire';
        var m = (j && j.errors) ? Object.keys(j.errors).map(function (k) { return j.errors[k][0]; }).join(' ') : ((j && j.message) || 'Impossible de créer l\'inventaire.');
        err.textContent = m; err.style.display = 'block';
      });
  });
})();
</script>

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
</body>
</html>
