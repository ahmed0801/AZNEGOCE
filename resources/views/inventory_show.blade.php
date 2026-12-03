<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Inventaire — AZ ERP</title>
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
.iv-md select,.iv-md input[type=text],.iv-md textarea{width:100%;border:1.5px solid var(--line);border-radius:10px;padding:9px 12px;font-size:.9rem;background:#fff;color:var(--ink)}
.iv-opt{display:flex;gap:10px;align-items:flex-start;border:1.5px solid var(--line);border-radius:12px;padding:10px 12px;margin-top:8px;cursor:pointer}
.iv-opt input{margin-top:3px}.iv-opt b{display:block;font-size:.88rem}.iv-opt span{font-size:.78rem;color:var(--mut)}
.iv-opt.sel{border-color:var(--bl);background:#F3F7FF}
.iv-err{color:#B4232A;font-size:.84rem;margin-top:10px;display:none}
.iv-warn{background:#FFF7E6;border:1px solid #FBD58A;border-radius:10px;padding:10px 12px;font-size:.82rem;color:#7A4E00;margin-top:10px}
.iv-toast{position:fixed;left:50%;bottom:22px;transform:translateX(-50%);background:#1a2035;color:#fff;border-radius:12px;padding:10px 18px;font-size:.88rem;font-weight:600;z-index:99999;box-shadow:0 12px 36px rgba(0,0,0,.35);display:none;max-width:90vw}
.iv-toast.err{background:#B4232A}
</style>
<style>
.iv-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin-bottom:14px}
.iv-st{background:#fff;border-radius:14px;box-shadow:0 2px 14px rgba(30,45,74,.07);padding:12px 16px}
.iv-st em{font-style:normal;font-size:.72rem;color:var(--mut);font-weight:700}.iv-st b{display:block;font-size:1.35rem;color:var(--ink);letter-spacing:-.01em;margin-top:2px}
.iv-st .prog{margin-top:6px}
.iv-scan{display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center;background:#fff;border:2px solid var(--bl);border-radius:14px;padding:10px 12px;margin-bottom:12px;box-shadow:0 6px 24px rgba(37,99,235,.12)}
.iv-scan input[type=text]{border:0;outline:0;font-size:1.15rem;font-weight:700;color:var(--ink);width:100%;background:transparent;padding:6px 4px}
.iv-scan .opts{display:flex;gap:16px;flex-wrap:wrap;font-size:.8rem;color:var(--mut);font-weight:600}
.iv-scan .opts label{display:flex;align-items:center;gap:6px;margin:0;cursor:pointer}
.iv-card2{background:#F3F7FF;border:1.5px solid #CFE0FF;border-radius:14px;padding:14px 16px;margin-bottom:12px;display:none}
.iv-card2 .t{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.iv-card2 h5{margin:0;font-size:1rem;font-weight:800;color:var(--ink)}.iv-card2 .loc{font-size:.8rem;color:var(--mut)}
.iv-card2 .q{display:flex;gap:8px;align-items:center;margin-left:auto}
.iv-card2 input[type=number]{width:120px;border:2px solid var(--bl);border-radius:10px;padding:8px 10px;font-size:1.15rem;font-weight:800;text-align:right}
.iv-card2.warn{background:#FFF7E6;border-color:#FBD58A}
.iv-bar{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin-bottom:10px}
.iv-seg{display:flex;gap:3px;background:#E8EDF5;border-radius:999px;padding:3px}
.iv-seg button{border:0;background:none;border-radius:999px;padding:6px 13px;font-size:.8rem;font-weight:700;color:var(--mut);cursor:pointer}
.iv-seg button.on{background:#fff;color:var(--ink);box-shadow:0 1px 6px rgba(0,0,0,.12)}
.iv-q{flex:1;min-width:180px;border:1.5px solid var(--line);border-radius:10px;padding:8px 12px;font-size:.88rem;background:#fff}
.iv-tw{max-height:62vh;overflow:auto}
.iv input.cnt{width:110px;border:1.5px solid var(--line);border-radius:9px;padding:6px 9px;text-align:right;font-weight:700;font-size:.92rem;color:var(--ink);background:#fff}
.iv input.cnt:focus{outline:0;border-color:var(--bl);box-shadow:0 0 0 3px rgba(37,99,235,.15)}
.iv input.cnt.saving{background:#F3F7FF}.iv input.cnt.saved{border-color:var(--gr)}.iv input.cnt.bad{border-color:var(--rd)}
.iv tr.done td{background:#FBFEFC}
.iv .code{font-weight:800;white-space:nowrap}
.iv-pg{display:flex;gap:8px;align-items:center;justify-content:flex-end;padding:10px 14px;font-size:.82rem;color:var(--mut)}
.iv-blind .th,.iv-blind .gap,.iv-blind .val{visibility:hidden}
.iv-closed input.cnt{background:#F4F6FA;pointer-events:none}
</style>

<style>
.iv-crit{background:#fff;border-left:4px solid var(--bl);border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:.86rem;color:var(--ink);box-shadow:0 2px 14px rgba(30,45,74,.07)}
.iv-crit b{display:block;font-size:.72rem;color:var(--mut);text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px}
.iv-crit small{display:block;color:var(--mut);margin-top:3px}
.iv-dd{position:relative;display:inline-block}
.iv-ddm{display:none;position:absolute;right:0;top:100%;margin-top:4px;background:#fff;border-radius:10px;box-shadow:0 14px 40px rgba(16,24,40,.28);min-width:250px;z-index:50;overflow:hidden}
.iv-dd.on .iv-ddm{display:block}
.iv-ddm a{white-space:nowrap;display:flex;gap:8px;align-items:center;padding:10px 14px;font-size:.86rem;font-weight:700;color:var(--ink);text-decoration:none}
.iv-ddm a:hover{background:#F3F7FF}
.iv-scan{display:block;position:sticky;top:0;z-index:30}
.iv-scan .sc-row{display:flex;gap:8px;align-items:center}
.iv-scan .sc-f{position:relative;flex:1 1 auto;min-width:0}
.iv-scan .sc-f i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--mut);pointer-events:none}
.iv-scan .sc-f input[type=text]{padding:10px 8px 10px 38px;font-size:1.15rem;background:#EEF5FF;border-radius:10px;height:50px}
.iv-scan .sc-x{display:flex;align-items:center;gap:4px;font-weight:800;color:var(--mut)}
.iv-scan .sc-x input{width:68px;height:50px;border:2px solid #B8C4DA;border-radius:10px;text-align:center;font-size:1.1rem;font-weight:800;color:var(--ink)}
.iv-scan .sc-b{height:50px;min-width:50px;justify-content:center}
.iv-scan .opts{margin-top:8px}
.iv-bn{margin-top:8px;padding:9px 12px;border-radius:9px;font-size:.92rem;font-weight:700;display:flex;gap:8px;align-items:center}
.iv-bn.idle{background:#F1F5F9;color:#475569;font-weight:500;font-size:.84rem}.iv-bn.ok{background:#D1FAE5;color:#065F46}
.iv-bn.over{background:#FEF3C7;color:#92400E}.iv-bn.err{background:#FEE2E2;color:#991B1B}
.iv .qc{display:inline-flex;gap:4px;align-items:center;justify-content:flex-end}
.iv .qc button{width:36px;height:36px;border:0;border-radius:9px;background:#E8EDF5;color:var(--ink);font-size:1.15rem;font-weight:800;cursor:pointer;line-height:1;padding:0}
.iv .qc button:active{background:#CFE0FF}
.iv-closed .qc button{display:none}
.unk-it{display:flex;gap:10px;align-items:center;background:#fff;border:1.5px solid var(--line);border-radius:10px;padding:8px 10px;margin-bottom:6px;font-size:.88rem}
.unk-it small{display:block;color:var(--mut);font-size:.74rem}
.iv-cam{position:fixed;inset:0;z-index:100000;background:#0b1220;display:flex;flex-direction:column}
.iv-cam .ct{display:flex;justify-content:space-between;align-items:center;color:#fff;padding:12px 14px}
.iv-cam .cs{position:relative;flex:1 1 auto;display:flex;align-items:center;justify-content:center;overflow:hidden}
.iv-cam video{width:100%;height:100%;object-fit:cover}
.iv-cam .aim{position:absolute;width:78%;max-width:420px;height:34%;border:3px solid rgba(255,255,255,.85);border-radius:14px;box-shadow:0 0 0 9999px rgba(0,0,0,.35);pointer-events:none}
/* Mode PDA : plein écran, gros boutons */
body.iv-pda-on .sidebar,body.iv-pda-on .main-header,body.iv-pda-on footer,body.iv-pda-on .main-panel>.footer{display:none!important}
body.iv-pda-on .main-panel{width:100%!important;float:none!important;margin:0!important;max-width:100%}
body.iv-pda-on .main-panel .container,body.iv-pda-on .main-panel .page-inner{padding:8px!important;margin:0!important;max-width:100%}
body.iv-pda-on .iv-hero{padding:10px 14px;margin-bottom:8px;border-radius:12px}
body.iv-pda-on .iv-hero p,body.iv-pda-on .iv-hero .meta{display:none}
body.iv-pda-on .iv-hero h3{font-size:1rem}
body.iv-pda-on .iv-st{padding:8px 12px}body.iv-pda-on .iv-st b{font-size:1.1rem}
body.iv-pda-on .iv-tw{max-height:none}
@media (max-width:820px){
  .iv-scan .sc-row{flex-wrap:wrap}.iv-scan .sc-f{flex:1 1 100%}
  .iv-scan .sc-b span{display:none}.iv-scan .sc-b{flex:1 1 0}.iv-scan #ivCam{flex:2 1 0}.iv-scan #ivCam span{display:inline}
  .iv-scan .sc-x{flex:0 0 auto}
  .iv-stats{grid-template-columns:1fr 1fr}
  .iv-hero{padding:14px 16px}
  .iv-tw{max-height:none;overflow:visible}
  .iv table,.iv tbody,.iv tr,.iv td{display:block;width:100%}
  .iv thead{display:none}
  .iv tbody tr[data-id]{border:1.5px solid var(--line);border-radius:14px;margin:0 0 10px;padding:10px 12px;background:#fff}
  .iv tbody tr.done[data-id]{background:#F3FBF7;border-color:#BFE8D3}
  .iv tbody td{display:flex;justify-content:space-between;align-items:center;border:0;padding:3px 0;font-size:.92rem}
  .iv tbody td::before{content:attr(data-l);font-size:.72rem;color:var(--mut);font-weight:700;margin-right:10px;white-space:nowrap}
  .iv tbody td.code{display:block;font-size:1.05rem}.iv tbody td.code::before,.iv tbody td.nm::before{display:none}
  .iv tbody td.nm{display:block;font-weight:700;padding-bottom:6px}
  .iv .qc button{width:46px;height:46px;font-size:1.3rem}
  .iv input.cnt{width:96px;height:46px;font-size:1.1rem}
  .iv-btn{min-height:44px}
  .iv-bar{position:static}
}
</style>
<div class="iv {{ $inv->status !== 'en_cours' ? 'iv-closed' : '' }}" id="iv">
  <div class="iv-hero">
    <div>
      <a href="{{ route('inventories.index') }}" style="color:#fff;opacity:.8;font-size:.82rem;text-decoration:none"><i class="fas fa-arrow-left"></i> Tous les inventaires</a>
      <h3 style="margin-top:6px">{{ $inv->number }}@if($inv->label) <span style="font-weight:600;opacity:.85">— {{ $inv->label }}</span>@endif</h3>
      <div class="meta">
        <span><i class="fas fa-warehouse"></i> {{ optional($inv->store)->name }}</span>
        <span>{{ $statusLabel }}@if($inv->status === 'valide' && $inv->validated_at) le {{ $inv->validated_at->format('d/m/Y H:i') }}@endif</span>
      </div>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
      @if($inv->status === 'en_cours')<button class="iv-btn" type="button" id="ivPdaBtn" title="Affichage plein écran pour PDA et smartphone"><i class="fas fa-mobile-alt"></i> Mode PDA</button>@endif
      <span class="iv-dd"><button class="iv-btn" type="button" data-dd><i class="fas fa-print"></i> Feuille de comptage <i class="fas fa-caret-down"></i></button>
        <span class="iv-ddm"><a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'sheet', 'format' => 'pdf']) }}"><i class="fas fa-file-pdf" style="color:#E5484D"></i> PDF à l'aveugle (sans stock)</a>
        <a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'sheet', 'format' => 'pdf', 'stock' => 1]) }}"><i class="fas fa-file-pdf" style="color:#E5484D"></i> PDF avec stock système</a>
        <a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'sheet', 'format' => 'pdf', 'stock' => 1, 'only' => 'gap']) }}"><i class="fas fa-redo" style="color:#F5A524"></i> PDF de recomptage (écarts)</a>
        <a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'sheet']) }}"><i class="fas fa-file-excel" style="color:#12A56B"></i> Excel (sans stock)</a>
        <a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'sheet', 'stock' => 1]) }}"><i class="fas fa-file-excel" style="color:#12A56B"></i> Excel avec stock système</a></span></span>
      <span class="iv-dd"><button class="iv-btn" type="button" data-dd><i class="fas fa-chart-bar"></i> Résultats <i class="fas fa-caret-down"></i></button>
        <span class="iv-ddm"><a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'result', 'format' => 'pdf']) }}"><i class="fas fa-file-pdf" style="color:#E5484D"></i> PDF</a>
        <a href="{{ route('inventories.export', ['id' => $inv->id, 'type' => 'result']) }}"><i class="fas fa-file-excel" style="color:#12A56B"></i> Excel</a></span></span>
    </div>
  </div>

  <div class="iv-crit"><b><i class="fas fa-filter"></i> Critères de cet inventaire</b> {{ $summary }}@if($inv->creator ?? false)<small>Ouvert par {{ $inv->creator->name }} le {{ optional($inv->created_at)->format('d/m/Y H:i') }}</small>@endif</div>

  <div class="iv-stats">
    <div class="iv-st"><em>Articles à compter</em><b id="stTotal">–</b></div>
    <div class="iv-st"><em>Comptés</em><b id="stCounted">–</b><div class="prog"><i id="stProg" style="width:0"></i></div></div>
    <div class="iv-st gap"><em>Articles avec écart</em><b id="stGaps">–</b></div>
    <div class="iv-st gap"><em>Valeur de l'écart (coût net)</em><b id="stValue">–</b></div>
  </div>

  @if($inv->status === 'en_cours')
  <div class="iv-scan">
    <div class="sc-row">
      <div class="sc-f"><i class="fas fa-barcode"></i><input type="text" id="ivScan" autocomplete="off" autocapitalize="off" autocorrect="off" spellcheck="false" inputmode="text" placeholder="Scannez un code-barres ou tapez un code article" autofocus></div>
      <div class="sc-x" title="Quantité appliquée au prochain scan (revient à 1 ensuite)"><span>×</span><input type="number" id="ivMult" min="1" step="any" value="1" inputmode="decimal"></div>
      <button class="iv-btn pri sc-b" type="button" id="ivScanGo"><i class="fas fa-search"></i><span> Chercher</span></button>
      <button class="iv-btn pri sc-b" type="button" id="ivCam"><i class="fas fa-camera"></i><span> Caméra</span></button>
      <button class="iv-btn sc-b" type="button" id="ivKb" title="Afficher / masquer le clavier du PDA ou du téléphone"><i class="fas fa-keyboard"></i></button>
      <button class="iv-btn sc-b" type="button" id="ivSnd" title="Son et vibration"><i class="fas fa-volume-up"></i></button>
    </div>
    <div class="iv-bn idle" id="ivBn"><i class="fas fa-info-circle"></i> <span>Scannez un article : chaque lecture ajoute 1 automatiquement (ou la quantité ×). Un code inconnu vous sera proposé en association.</span></div>
    <div class="opts">
      <label><input type="checkbox" id="ivAdd"> Chaque scan ajoute à la quantité</label>
      <label><input type="checkbox" id="ivBlind"> Comptage à l'aveugle (masquer le stock du système)</label>
    </div>
  </div>
  <div class="iv-card2" id="ivCard"></div>
  @endif

  <div class="iv-bar">
    <div class="iv-seg" id="ivSeg"><button data-f="all" class="on">Tous</button><button data-f="todo">À compter</button><button data-f="done">Comptés</button><button data-f="gap" class="gap">Écarts</button></div>
    <input type="text" class="iv-q" id="ivQ" placeholder="Filtrer : code, désignation, emplacement…">
    <span style="flex:1"></span>
    @if($inv->status === 'en_cours')
      <button class="iv-btn dng" type="button" id="ivCancelInv"><i class="fas fa-ban"></i> Annuler l'inventaire</button>
      <button class="iv-btn ok" type="button" id="ivValidate" @if(!$canValidate) disabled title="Réservé aux profils admin et master" @endif><i class="fas fa-check-double"></i> Valider l'inventaire</button>
    @endif
  </div>

  <div class="iv-card">
    <div class="iv-tw"><table>
      <thead><tr><th>Code</th><th>Désignation</th><th>Emplacement</th><th class="r th">Stock système</th><th class="r">Quantité comptée</th><th class="r gap">Écart</th><th class="r val">Valeur</th></tr></thead>
      <tbody id="ivRows"><tr><td colspan="7" class="iv-empty">Chargement…</td></tr></tbody>
    </table></div>
    <div class="iv-pg"><span id="ivPgInfo"></span><button class="iv-btn ghost" type="button" id="ivPrev">Précédent</button><button class="iv-btn ghost" type="button" id="ivNext">Suivant</button></div>
  </div>
</div>

<div class="iv-ov" id="ivOv"><div class="iv-md" role="dialog" aria-modal="true"><header id="ivMdT"></header><div class="bd" id="ivMdB"></div><footer id="ivMdF"></footer></div></div>
<div class="iv-cam" id="ivCamOv" style="display:none">
  <div class="ct"><b><i class="fas fa-camera"></i> Scanner caméra</b><span><button type="button" class="iv-btn" id="ivTorch" style="display:none"><i class="fas fa-bolt"></i></button> <button type="button" class="iv-btn" id="ivCamX"><i class="fas fa-times"></i> Fermer</button></span></div>
  <div class="cs"><video id="ivVid" playsinline muted autoplay></video><div id="ivRdr" style="display:none;width:100%"></div><div class="aim"></div></div>
  <div class="iv-bn idle" id="ivCamBn" style="margin:10px"><i class="fas fa-info-circle"></i> <span>Placez le code-barres dans le cadre.</span></div>
</div>
<div class="iv-toast" id="ivToast"></div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var fmt = function (n, d) { return Number(n).toLocaleString('fr-FR', {minimumFractionDigits: d == null ? 2 : d, maximumFractionDigits: d == null ? 2 : d}); };
  var qty = function (n) { return Number(n).toLocaleString('fr-FR', {maximumFractionDigits: 2}); };
  var OPEN = {{ $inv->status === 'en_cours' ? 'true' : 'false' }}, TOKEN = {!! json_encode(csrf_token()) !!};
  var U = {!! json_encode([
      'lines' => route('inventories.lines', $inv->id), 'find' => route('inventories.find', $inv->id), 'count' => route('inventories.count', $inv->id),
      'add' => route('inventories.addline', $inv->id), 'preview' => route('inventories.preview', $inv->id), 'validate' => route('inventories.validate', $inv->id),
      'cancel' => route('inventories.cancel', $inv->id), 'search' => route('inventories.search', $inv->id), 'assoc' => route('inventories.associate', $inv->id), 'index' => route('inventories.index')]) !!};
  var st = {filter: 'all', q: '', page: 1, last: 1, rows: []};

  function toast(msg, err) { var t = $('ivToast'); t.textContent = msg; t.className = 'iv-toast' + (err ? ' err' : ''); t.style.display = 'block'; clearTimeout(toast.t); toast.t = setTimeout(function () { t.style.display = 'none'; }, err ? 4500 : 1800); }
  function api(url, opt) {
    opt = opt || {}; opt.credentials = 'same-origin';
    opt.headers = Object.assign({'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, opt.headers || {});
    return fetch(url, opt).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) { var e = new Error(j.message || ('Erreur ' + r.status)); e.data = j; e.status = r.status; throw e; } return j; }); });
  }
  function post(url, obj) { var fd = new FormData(); Object.keys(obj || {}).forEach(function (k) { if (obj[k] !== null && obj[k] !== undefined) fd.append(k, obj[k]); }); return api(url, {method: 'POST', body: fd}); }

  function stats(s) {
    $('stTotal').textContent = fmt(s.total, 0); $('stCounted').textContent = fmt(s.counted, 0) + ' / ' + fmt(s.total, 0);
    $('stProg').style.width = (s.total ? Math.round(s.counted / s.total * 100) : 0) + '%';
    $('stGaps').textContent = fmt(s.gaps, 0);
    var v = $('stValue'); v.textContent = (s.gap_value > 0 ? '+' : '') + fmt(s.gap_value) + ' €'; v.style.color = s.gap_value > 0 ? '#0B7A4F' : (s.gap_value < 0 ? '#B4232A' : '');
  }
  function gapOf(l) { return l.counted === null ? null : Math.round((l.counted - l.theoretical) * 100) / 100; }
  function rowHtml(l) {
    var g = gapOf(l), val = g === null ? null : g * l.cost;
    return '<tr data-id="' + l.id + '" class="' + (l.counted !== null ? 'done' : '') + '">'
      + '<td class="code">' + esc(l.code) + (l.barcode ? '<small>' + esc(l.barcode) + '</small>' : '') + '</td>'
      + '<td class="nm">' + esc(l.name) + '</td><td class="mut" data-l="Emplacement">' + esc(l.location || '') + '</td>'
      + '<td class="r th" data-l="Stock système">' + qty(l.theoretical) + '</td>'
      + '<td class="r" data-l="Compté"><span class="qc">' + (OPEN ? '<button type="button" class="qm" tabindex="-1" aria-label="Moins un">−</button>' : '')
      + '<input class="cnt" type="number" step="any" min="0" inputmode="decimal" value="' + (l.counted === null ? '' : l.counted) + '"' + (OPEN ? '' : ' disabled') + '>'
      + (OPEN ? '<button type="button" class="qp" tabindex="-1" aria-label="Plus un">+</button>' : '') + '</span></td>'
      + '<td class="r gap ' + (g > 0 ? 'pos' : (g < 0 ? 'neg' : 'mut')) + '" data-l="Écart">' + (g === null ? '' : (g > 0 ? '+' : '') + qty(g)) + '</td>'
      + '<td class="r val ' + (val > 0 ? 'pos' : (val < 0 ? 'neg' : 'mut')) + '" data-l="Valeur écart">' + (val === null ? '' : (val > 0 ? '+' : '') + fmt(val) + ' €') + '</td></tr>';
  }
  function paintRow(l) {
    var tr = document.querySelector('#ivRows tr[data-id="' + l.id + '"]'); if (!tr) return;
    var focus = document.activeElement && tr.contains(document.activeElement);
    var tmp = document.createElement('tbody'); tmp.innerHTML = rowHtml(l); var nt = tmp.firstChild;
    tr.parentNode.replaceChild(nt, tr);
    if (focus) { var i = nt.querySelector('input'); if (i) { i.focus(); i.select(); } }
  }
  function render(j) {
    st.rows = j.data; st.last = j.last_page; stats(j.stats);
    $('ivRows').innerHTML = j.data.length ? j.data.map(rowHtml).join('') : '<tr><td colspan="7" class="iv-empty" style="padding:30px">Aucun article ne correspond.</td></tr>';
    $('ivPgInfo').textContent = j.total ? (fmt(j.total, 0) + ' article(s) · page ' + j.page + ' / ' + j.last_page) : '';
    $('ivPrev').disabled = j.page <= 1; $('ivNext').disabled = j.page >= j.last_page;
  }
  function load() {
    return api(U.lines + '?filter=' + st.filter + '&q=' + encodeURIComponent(st.q) + '&page=' + st.page).then(render)
      .catch(function (e) { $('ivRows').innerHTML = '<tr><td colspan="7" class="iv-empty" style="color:#B4232A">' + esc(e.message) + '</td></tr>'; });
  }

  // saisie directe dans le tableau
  $('ivRows').addEventListener('change', function (e) {
    var inp = e.target; if (!inp.classList.contains('cnt') || !OPEN) return;
    var tr = inp.closest('tr'), id = tr.getAttribute('data-id');
    inp.classList.add('saving'); inp.classList.remove('saved', 'bad');
    post(U.count, {line_id: id, mode: 'set', counted: inp.value}).then(function (j) {
      stats(j.stats); paintRow(j.line);
      var n = document.querySelector('#ivRows tr[data-id="' + id + '"] input.cnt'); if (n) { n.classList.add('saved'); setTimeout(function () { n.classList.remove('saved'); }, 900); }
    }).catch(function (er) { inp.classList.remove('saving'); inp.classList.add('bad'); toast(er.message, true); });
  });
  $('ivRows').addEventListener('click', function (e) {
    var b = e.target.closest('.qm,.qp'); if (!b || !OPEN) return;
    var tr = b.closest('tr'), inp = tr.querySelector('input.cnt'), cur = inp.value === '' ? 0 : parseFloat(inp.value) || 0;
    var v = Math.max(0, Math.round((cur + (b.classList.contains('qp') ? 1 : -1)) * 100) / 100);
    post(U.count, {line_id: tr.getAttribute('data-id'), mode: 'set', counted: v}).then(function (j) { stats(j.stats); paintRow(j.line); feedback('ok'); })
      .catch(function (er) { toast(er.message, true); feedback('err'); });
  });
  $('ivRows').addEventListener('keydown', function (e) {
    if (e.key !== 'Enter' || !e.target.classList.contains('cnt')) return;
    e.preventDefault(); var inp = e.target; inp.blur();
    var next = inp.closest('tr').nextElementSibling; if (next) { var n = next.querySelector('input.cnt'); if (n) { n.focus(); n.select(); } }
  });
  $('ivRows').addEventListener('focusin', function (e) { if (e.target.classList.contains('cnt')) e.target.select(); });

  $('ivSeg').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    [].forEach.call($('ivSeg').children, function (x) { x.classList.toggle('on', x === b); });
    st.filter = b.getAttribute('data-f'); st.page = 1; load();
  });
  var qt; $('ivQ').addEventListener('input', function () { clearTimeout(qt); var v = this.value; qt = setTimeout(function () { st.q = v.trim(); st.page = 1; load(); }, 300); });
  $('ivPrev').addEventListener('click', function () { if (st.page > 1) { st.page--; load(); } });
  $('ivNext').addEventListener('click', function () { if (st.page < st.last) { st.page++; load(); } });

  // ── son, vibration, bandeau ──
  var soundOn = true; try { soundOn = localStorage.getItem('iv_snd') !== '0'; } catch (e) {}
  var actx = null;
  function tone(f, ms, when) {
    if (!soundOn) return;
    try { actx = actx || new (window.AudioContext || window.webkitAudioContext)(); var o = actx.createOscillator(), g = actx.createGain(), t = actx.currentTime + (when || 0);
      o.type = 'square'; o.frequency.value = f; g.gain.value = 0.08; o.connect(g); g.connect(actx.destination); o.start(t); o.stop(t + ms / 1000); } catch (e) {}
  }
  function vib(p) { try { if (soundOn && navigator.vibrate && (!navigator.userActivation || navigator.userActivation.hasBeenActive)) navigator.vibrate(p); } catch (e) {} }
  function feedback(k) { if (k === 'ok') { tone(1100, 90); vib(40); } else if (k === 'over') { tone(700, 90); tone(700, 90, 0.14); vib([60, 40, 60]); } else if (k === 'err') { tone(180, 380); vib(300); } }
  function banner(kind, html) {
    ['ivBn', 'ivCamBn'].forEach(function (id) { var b = $(id); if (b) { b.className = 'iv-bn ' + kind; b.innerHTML = html; } });
    feedback(kind);
  }
  var sndBtn = $('ivSnd');
  if (sndBtn) { var paintSnd = function () { sndBtn.innerHTML = '<i class="fas fa-volume-' + (soundOn ? 'up' : 'mute') + '"></i>'; }; paintSnd();
    sndBtn.addEventListener('click', function () { soundOn = !soundOn; try { localStorage.setItem('iv_snd', soundOn ? '1' : '0'); } catch (e) {} paintSnd(); feedback('ok'); }); }

  // menus Excel / PDF
  document.addEventListener('click', function (e) {
    var d = e.target.closest('[data-dd]'); [].forEach.call(document.querySelectorAll('.iv-dd.on'), function (x) { if (!d || x !== d.parentNode) x.classList.remove('on'); });
    if (d) d.parentNode.classList.toggle('on');
  });

  // mode PDA (plein écran) : automatique sur petit écran tactile, manuel ailleurs
  var pdaBtn = $('ivPdaBtn');
  function setPda(on, keep) {
    document.body.classList.toggle('iv-pda-on', on);
    if (pdaBtn) pdaBtn.innerHTML = on ? '<i class="fas fa-desktop"></i> Quitter le mode PDA' : '<i class="fas fa-mobile-alt"></i> Mode PDA';
    if (keep !== false) { try { localStorage.setItem('iv_pda', on ? '1' : '0'); } catch (e) {} }
  }
  if (pdaBtn) {
    var saved = null; try { saved = localStorage.getItem('iv_pda'); } catch (e) {}
    setPda(saved === '1' || (saved === null && window.matchMedia && window.matchMedia('(max-width:820px)').matches), false);
    pdaBtn.addEventListener('click', function () { setPda(!document.body.classList.contains('iv-pda-on')); });
  }

  // ── scan / recherche exacte ──
  if (OPEN) {
    var scan = $('ivScan'), card = $('ivCard');
    var back = function () { scan.value = ''; scan.focus(); };
    var hideCard = function () { card.style.display = 'none'; card.innerHTML = ''; card.className = 'iv-card2'; };
    var blindOn = function () { return $('ivBlind').checked; };
    var mult = function () { var m = parseFloat($('ivMult').value); return m > 0 ? m : 1; };
    $('ivBlind').addEventListener('change', function () { document.getElementById('iv').classList.toggle('iv-blind', this.checked); try { localStorage.setItem('iv_blind', this.checked ? '1' : '0'); } catch (e) {} });
    try { if (localStorage.getItem('iv_blind') === '1') { $('ivBlind').checked = true; $('iv').classList.add('iv-blind'); } } catch (e) {}
    $('ivAdd').addEventListener('change', function () { try { localStorage.setItem('iv_add', this.checked ? '1' : '0'); } catch (e) {} });
    try { $('ivAdd').checked = localStorage.getItem('iv_add') !== '0'; } catch (e) { $('ivAdd').checked = true; }

    // clavier du PDA : masqué par défaut en mode PDA (la gâchette du scanner suffit)
    var kbOn = true; $('ivKb').addEventListener('click', function () { kbOn = !kbOn; scan.setAttribute('inputmode', kbOn ? 'text' : 'none'); this.style.background = kbOn ? '' : '#DDF5EA'; scan.blur(); scan.focus(); });

    function showLine(l, note) {
      card.className = 'iv-card2'; card.style.display = 'block';
      card.innerHTML = '<div class="t"><div><h5>' + esc(l.code) + ' — ' + esc(l.name) + '</h5><div class="loc">' + (l.location ? 'Emplacement : ' + esc(l.location) + ' · ' : '')
        + (blindOn() ? '' : 'Stock système : <b>' + qty(l.theoretical) + '</b> · ') + 'Compté : <b>' + (l.counted === null ? '—' : qty(l.counted)) + '</b>' + (note ? ' · <span style="color:#0B7A4F;font-weight:700">' + esc(note) + '</span>' : '') + '</div></div>'
        + '<div class="q"><input type="number" id="ivCardQ" step="any" min="0" inputmode="decimal" placeholder="Quantité" value="' + (l.counted === null ? '' : l.counted) + '"><button class="iv-btn ok" type="button" id="ivCardOk"><i class="fas fa-check"></i> Enregistrer</button></div></div>';
      var q = $('ivCardQ'); q.focus(); q.select();
      var save = function () {
        post(U.count, {line_id: l.id, mode: 'set', counted: q.value}).then(function (j) { stats(j.stats); paintRow(j.line); banner('ok', '<i class="fas fa-check"></i> <span>' + esc(j.line.code) + ' = ' + (j.line.counted === null ? '—' : qty(j.line.counted)) + '</span>'); hideCard(); back(); })
          .catch(function (er) { banner('err', '<i class="fas fa-times-circle"></i> <span>' + esc(er.message) + '</span>'); });
      };
      $('ivCardOk').addEventListener('click', save);
      q.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); save(); } if (e.key === 'Escape') { hideCard(); back(); } });
    }
    var busy = false;
    function processScan(raw, fromCamera) {
      var code = String(raw || '').trim(); if (!code || busy) return; busy = true;
      var m = mult();
      api(U.find + '?q=' + encodeURIComponent(code)).then(function (j) {
        if (j.found === 'line') {
          if ($('ivAdd').checked) {
            return post(U.count, {line_id: j.line.id, mode: 'add', counted: m}).then(function (r) {
              stats(r.stats); paintRow(r.line); $('ivMult').value = 1; hideCard();
              banner('ok', '<i class="fas fa-check"></i> <span>' + esc(r.line.code) + ' — ' + esc(r.line.name) + ' : <b>' + qty(r.line.counted) + '</b> (+' + qty(m) + ')</span>');
              if (!fromCamera) { scan.value = ''; scan.focus(); }
            });
          }
          if (fromCamera) closeCam();
          showLine(j.line); feedback('ok');
        } else if (j.found === 'item') {
          if (fromCamera) closeCam();
          feedback('over');
          card.className = 'iv-card2 warn'; card.style.display = 'block';
          card.innerHTML = '<div class="t"><div><h5>' + esc(j.item.code) + ' — ' + esc(j.item.name) + '</h5><div class="loc">Cet article n\'était pas prévu dans cet inventaire (stock système : ' + qty(j.item.theoretical) + '). Voulez-vous l\'ajouter et le compter ?</div></div><div class="q"><button class="iv-btn pri" type="button" id="ivCardAdd"><i class="fas fa-plus"></i> Ajouter et compter</button></div></div>';
          banner('over', '<i class="fas fa-exclamation-triangle"></i> <span>' + esc(j.item.code) + ' hors inventaire : confirmez l\'ajout.</span>');
          $('ivCardAdd').addEventListener('click', function () {
            post(U.add, {item_id: j.item.id}).then(function (r) { stats(r.stats); showLine(r.line); }).catch(function (er) { banner('err', '<i class="fas fa-times-circle"></i> <span>' + esc(er.message) + '</span>'); });
          });
        }
      }).catch(function (er) {
        if (er && er.data && er.data.found === 'none') { if (fromCamera) closeCam(); unknownCode(code); return; }
        hideCard(); banner('err', '<i class="fas fa-times-circle"></i> <span>' + esc(er.message) + '</span>'); scan.select();
      }).then(function () { busy = false; });
    }
    // ── code inconnu : proposer d'associer le code-barres à un article ──
    function unknownCode(code) {
      feedback('err');
      banner('err', '<i class="fas fa-question-circle"></i> <span>Code « ' + esc(code) + ' » inconnu. Associez-le à un article ci-dessous.</span>');
      card.className = 'iv-card2 warn'; card.style.display = 'block';
      card.innerHTML = '<div class="t"><div style="flex:1;min-width:220px"><h5>Code inconnu : ' + esc(code) + '</h5><div class="loc">À quel article correspond ce code-barres ? Tapez une partie du code, de la désignation ou de l\'emplacement.</div></div>'
        + '<button class="iv-btn" type="button" id="ivUnkX">Ignorer</button></div>'
        + '<div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap"><input type="text" id="ivUnkQ" class="iv-q" style="flex:1;min-width:200px;height:46px" placeholder="Rechercher un article de l\'inventaire…" autocomplete="off">'
        + '<label style="display:flex;gap:6px;align-items:center;margin:0;font-size:.8rem;font-weight:600;color:var(--mut)"><input type="checkbox" id="ivUnkAll"> Tout le catalogue</label></div>'
        + '<div id="ivUnkR" style="margin-top:8px"></div>';
      var q = $('ivUnkQ'), res = $('ivUnkR'), seq = 0, tmr;
      q.focus();
      $('ivUnkX').addEventListener('click', function () { hideCard(); back(); });
      function find() {
        var my = ++seq, v = q.value.trim(); if (v.length < 2) { res.innerHTML = ''; return; }
        api(U.search + '?q=' + encodeURIComponent(v) + '&all=' + ($('ivUnkAll').checked ? 1 : 0)).then(function (j) {
          if (my !== seq) return;
          res.innerHTML = j.data.length ? j.data.map(function (it) {
            return '<div class="unk-it" data-id="' + it.id + '"><div style="flex:1;min-width:0"><b>' + esc(it.code) + '</b> — ' + esc(it.name)
              + '<small>' + (it.location ? 'Emplacement ' + esc(it.location) + ' · ' : '') + (it.barcode ? 'code-barres actuel : ' + esc(it.barcode) : 'sans code-barres') + (it.in_inventory ? '' : ' · hors inventaire') + '</small></div>'
              + '<button type="button" class="iv-btn pri" data-assoc="' + it.id + '">Associer</button></div>';
          }).join('') : '<div class="iv-empty" style="padding:14px">Aucun article trouvé. Essayez « Tout le catalogue ».</div>';
        }).catch(function (er) { res.innerHTML = '<div style="color:#B4232A">' + esc(er.message) + '</div>'; });
      }
      q.addEventListener('input', function () { clearTimeout(tmr); tmr = setTimeout(find, 250); });
      $('ivUnkAll').addEventListener('change', find);
      res.addEventListener('click', function (e) {
        var b = e.target.closest('[data-assoc]'); if (!b) return;
        var replace = b.getAttribute('data-replace') === '1'; b.disabled = true;
        post(U.assoc, {item_id: b.getAttribute('data-assoc'), barcode: code, replace: replace ? 1 : 0}).then(function () {
          banner('ok', '<i class="fas fa-link"></i> <span>Code ' + esc(code) + ' associé. Comptage en cours…</span>'); hideCard(); processScan(code, false);
        }).catch(function (er) {
          b.disabled = false;
          if (er.status === 409 && er.data && er.data.needs_replace) { b.setAttribute('data-replace', '1'); b.className = 'iv-btn dng'; b.textContent = 'Remplacer ' + er.data.current + ' ?'; }
          else banner('err', '<i class="fas fa-times-circle"></i> <span>' + esc(er.message) + '</span>');
        });
      });
    }
    function doScan() { var c = scan.value.trim(); if (c) processScan(c, false); }
    scan.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); doScan(); } });
    // Douchette ou PDA réglé sans touche Entrée : une saisie très rapide (caractères < 40 ms) puis une courte pause valide le scan toute seule.
    var lastKey = 0, fastRun = 0, autoT = null;
    scan.addEventListener('input', function () {
      var now = Date.now(); fastRun = (now - lastKey < 40) ? fastRun + 1 : 0; lastKey = now; clearTimeout(autoT);
      if (fastRun >= 3 && scan.value.trim().length >= 4) autoT = setTimeout(function () { fastRun = 0; doScan(); }, 140);
    });
    $('ivScanGo').addEventListener('click', doScan);

    // ── caméra du smartphone ──
    var camStream = null, camTimer = null, camBusy = false, torchOn = false, lastCode = '', lastAt = 0;
    function onCamCode(text) {
      var now = Date.now(); if (text === lastCode && now - lastAt < 1800) return; lastCode = text; lastAt = now;
      processScan(text, true);
    }
    function closeCam() {
      clearTimeout(camTimer); camTimer = null; camBusy = false;
      if (camStream) { camStream.getTracks().forEach(function (t) { try { t.stop(); } catch (e) {} }); camStream = null; }
      if (window.__ivh5q) { try { window.__ivh5q.stop().then(function () { window.__ivh5q.clear(); }).catch(function () {}); } catch (e) {} window.__ivh5q = null; }
      $('ivCamOv').style.display = 'none'; $('ivRdr').style.display = 'none'; $('ivRdr').innerHTML = ''; $('ivVid').style.display = '';
      scan.focus();
    }
    function camFail(t, m) { closeCam(); banner('err', '<i class="fas fa-times-circle"></i> <span>' + esc(t + ' ' + m) + '</span>'); toast(t + ' ' + m, true); }
    function openCam() {
      if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) { toast('Caméra indisponible : elle exige une page en HTTPS. Utilisez la douchette ou saisissez le code.', true); return; }
      $('ivCamOv').style.display = 'flex';
      if ('BarcodeDetector' in window) startNative(); else startFallback();
    }
    function startNative() {
      var det; try { det = new window.BarcodeDetector({formats: ['ean_13', 'ean_8', 'code_128', 'code_39', 'upc_a', 'upc_e', 'itf', 'qr_code', 'data_matrix']}); } catch (e) { det = new window.BarcodeDetector(); }
      navigator.mediaDevices.getUserMedia({video: {facingMode: {ideal: 'environment'}, width: {ideal: 1280}, height: {ideal: 720}}, audio: false}).then(function (stream) {
        camStream = stream; var v = $('ivVid'); v.srcObject = stream; if (v.play) v.play().catch(function () {});
        var tr = stream.getVideoTracks()[0], caps = (tr && tr.getCapabilities) ? tr.getCapabilities() : {}; $('ivTorch').style.display = caps.torch ? '' : 'none';
        (function loop() {
          if (!camStream) return;
          if (!camBusy && v.readyState >= 2) { camBusy = true; det.detect(v).then(function (c) { if (c && c.length) onCamCode(c[0].rawValue); }).catch(function () {}).then(function () { camBusy = false; }); }
          camTimer = setTimeout(loop, 140);
        })();
      }).catch(function () { camFail('Caméra refusée.', 'Autorisez l\'accès dans le navigateur puis réessayez.'); });
    }
    function startFallback() {
      function go() {
        $('ivVid').style.display = 'none'; $('ivRdr').style.display = 'block';
        var h = new window.Html5Qrcode('ivRdr'); window.__ivh5q = h;
        h.start({facingMode: 'environment'}, {fps: 10, qrbox: {width: 260, height: 160}}, function (t) { onCamCode(t); }, function () {})
          .catch(function () { camFail('Caméra refusée.', 'Autorisez l\'accès dans le navigateur puis réessayez.'); });
      }
      if (window.Html5Qrcode) { go(); return; }
      var sc = document.createElement('script'); sc.src = 'https://cdn.jsdelivr.net/npm/html5-qrcode@2.3.8/html5-qrcode.min.js'; sc.onload = go;
      sc.onerror = function () { camFail('Scanner indisponible.', 'Impossible de charger le lecteur (connexion). Utilisez la douchette.'); };
      document.head.appendChild(sc);
    }
    $('ivCam').addEventListener('click', openCam);
    $('ivCamX').addEventListener('click', closeCam);
    $('ivTorch').addEventListener('click', function () { if (!camStream) return; torchOn = !torchOn; try { camStream.getVideoTracks()[0].applyConstraints({advanced: [{torch: torchOn}]}); } catch (e) {} });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && $('ivCamOv').style.display !== 'none') closeCam(); });
  }

  // ── fenêtre de confirmation ──
  var ov = $('ivOv');
  function ask(title, body, buttons) {
    $('ivMdT').textContent = title; $('ivMdB').innerHTML = body; var f = $('ivMdF'); f.innerHTML = '';
    buttons.forEach(function (b) { var el = document.createElement('button'); el.type = 'button'; el.className = 'iv-btn ' + (b.cls || 'ghost'); el.innerHTML = b.label; el.addEventListener('click', function () { b.fn ? b.fn(el) : ov.classList.remove('on'); }); f.appendChild(el); });
    ov.classList.add('on');
  }
  ov.addEventListener('mousedown', function (e) { if (e.target === ov) ov.classList.remove('on'); });

  if (OPEN) {
    $('ivCancelInv').addEventListener('click', function () {
      ask('Annuler cet inventaire ?', 'Les quantités comptées seront perdues. Le stock ne sera pas modifié.', [
        {label: 'Non, continuer'},
        {label: 'Oui, annuler', cls: 'dng', fn: function (b) { b.disabled = true; post(U.cancel, {}).then(function () { window.location = U.index; }).catch(function (e) { b.disabled = false; toast(e.message, true); }); }}
      ]);
    });
    $('ivValidate').addEventListener('click', function () {
      api(U.preview).then(function (p) {
        var warn = p.moved ? '<div class="iv-warn"><b>Le stock a bougé depuis l\'ouverture</b> pour ' + fmt(p.moved, 0) + ' article(s) compté(s) (ventes, réceptions…). C\'est géré : l\'inventaire applique seulement l\'écart « compté − stock système », il ne remplace pas la quantité actuelle.</div>' : '';
        var unc = p.uncounted_stocked
          ? '<div style="margin-top:12px;font-weight:700">Articles non comptés avec du stock : ' + fmt(p.uncounted_stocked, 0) + '</div>'
            + '<label class="iv-opt sel" style="margin-top:6px"><input type="radio" name="ivUnc" value="0" checked><div><b>Les laisser tels quels</b><span>Recommandé : seuls les articles comptés sont ajustés.</span></div></label>'
            + '<label class="iv-opt"><input type="radio" name="ivUnc" value="1"><div><b>Les mettre à zéro</b><span>Si vous avez tout compté : ce qui n\'a pas été vu est considéré perdu (' + fmt(p.uncounted_value) + ' € au coût net).</span></div></label>'
          : '';
        var body = '<div>' + fmt(p.total - p.uncounted, 0) + ' article(s) compté(s) sur ' + fmt(p.total, 0) + '.</div>'
          + '<div style="margin-top:8px"><b>' + fmt(p.gaps, 0) + '</b> article(s) avec un écart : <span class="pos">+' + fmt(p.gain) + ' €</span> de gain, <span class="neg">' + fmt(p.loss) + ' €</span> de perte (au coût net).</div>'
          + unc + warn + '<div class="mut" style="margin-top:12px;font-size:.8rem">Chaque écart devient un mouvement de stock « inventaire ». Après validation, l\'inventaire n\'est plus modifiable.</div>';
        ask('Valider l\'inventaire ?', body, [
          {label: 'Pas encore'},
          {label: '<i class="fas fa-check-double"></i> Valider et ajuster le stock', cls: 'ok', fn: function (b) {
            var z = document.querySelector('input[name=ivUnc]:checked'); b.disabled = true; b.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Ajustement…';
            post(U.validate, {uncounted_to_zero: z && z.value === '1' ? 1 : 0}).then(function () { window.location.reload(); })
              .catch(function (e) { b.disabled = false; b.innerHTML = 'Valider et ajuster le stock'; toast(e.message, true); });
          }}
        ]);
        [].forEach.call(document.querySelectorAll('#ivMdB .iv-opt'), function (o) { o.addEventListener('click', function () { [].forEach.call(document.querySelectorAll('#ivMdB .iv-opt'), function (x) { x.classList.toggle('sel', x === o); }); }); });
      }).catch(function (e) { toast(e.message, true); });
    });
  }
  load();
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
