<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Pilotage portail — AZ ERP</title>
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
.pl{--ink:#1E2D4A;--mut:#6B7A99;--line:#E6EBF3;--bl:#2563EB;--gr:#12A56B;--am:#F5A524;--rd:#E5484D}
.pl-hero{position:relative;overflow:hidden;border-radius:20px;padding:24px 28px;color:#fff;background:linear-gradient(120deg,#16233E 0%,#1E3A8A 60%,#2563EB 100%);margin-bottom:18px;display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap}
.pl-hero::after{content:"";position:absolute;right:-40px;top:-60px;width:260px;height:260px;border-radius:50%;border:34px solid rgba(255,255,255,.07);box-shadow:0 0 0 34px rgba(255,255,255,.04)}
.pl-hero h3{margin:0;font-weight:800;letter-spacing:-.01em;position:relative}.pl-hero p{margin:4px 0 0;opacity:.8;font-size:.9rem;position:relative}
.pl-per{display:flex;gap:4px;background:rgba(255,255,255,.12);border-radius:999px;padding:4px;position:relative;z-index:1}
.pl-per button{border:0;background:none;color:#fff;font-weight:700;font-size:.85rem;padding:7px 16px;border-radius:999px;cursor:pointer;opacity:.8}.pl-per button.on{background:#fff;color:#16233E;opacity:1}
.pl-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:14px;margin-bottom:18px}
.pl-k{background:#fff;border-radius:16px;padding:18px 20px;box-shadow:0 2px 14px rgba(30,45,74,.08);position:relative;overflow:hidden;border-top:4px solid var(--c,#2563EB)}
.pl-k small{display:block;color:var(--mut);font-weight:700;font-size:.78rem}.pl-k b{display:block;font-size:1.9rem;font-weight:800;color:var(--ink);letter-spacing:-.02em;margin:2px 0;font-variant-numeric:tabular-nums}
.pl-k span{font-size:.8rem;color:var(--mut)}.pl-k .dl{display:inline-block;border-radius:999px;padding:1px 9px;font-weight:800;font-size:.76rem;margin-right:6px;background:#E8F7F0;color:#0B7A4E}.pl-k .dl.dn{background:#FDECEC;color:#B4232A}.pl-k .dl.nw{background:#EAF1FF;color:#1D4ED8}
.pl-k i{position:absolute;right:14px;top:14px;font-size:1.4rem;color:var(--c,#2563EB);opacity:.22}
.pl-grid{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,1fr);gap:14px;margin-bottom:14px}
@media(max-width:992px){.pl-grid{grid-template-columns:1fr}}
.pl-c{background:#fff;border-radius:16px;padding:20px 22px;box-shadow:0 2px 14px rgba(30,45,74,.08)}
.pl-c h5{margin:0 0 2px;font-size:1rem;font-weight:800;color:var(--ink)}.pl-c .sb{color:var(--mut);font-size:.8rem;margin-bottom:12px}
.pl-chart{width:100%;height:210px;display:block}.pl-chart .ax{fill:#8A97B2;font-size:10px}.pl-tip{position:absolute;pointer-events:none;background:#16233E;color:#fff;border-radius:10px;padding:6px 10px;font-size:.78rem;transform:translate(-50%,-110%);white-space:nowrap;display:none;z-index:3}
.pl-fun{display:flex;flex-direction:column;gap:10px}.pl-f{display:grid;grid-template-columns:110px 1fr 42px;align-items:center;gap:10px;font-size:.85rem}.pl-f em{font-style:normal;color:var(--mut);font-weight:600}
.pl-f div{height:12px;border-radius:99px;background:#EEF2F9;overflow:hidden}.pl-f div i{display:block;height:100%;border-radius:99px;background:var(--c);width:0;transition:width .9s cubic-bezier(.2,.8,.2,1)}.pl-f b{text-align:right;color:var(--ink)}
.pl-top{display:flex;flex-direction:column;gap:8px}.pl-t{display:grid;grid-template-columns:26px 1fr auto;gap:10px;align-items:center;font-size:.88rem}.pl-t s{width:26px;height:26px;border-radius:50%;background:#EAF1FF;color:#1D4ED8;display:grid;place-items:center;font-weight:800;font-size:.76rem;text-decoration:none}
.pl-t span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-weight:600;color:var(--ink)}.pl-t b{font-variant-numeric:tabular-nums;color:var(--ink)}.pl-t small{display:block;color:var(--mut);font-weight:500}
.pl-pr{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:12px}
.pl-p{border:1px solid var(--line);border-radius:14px;padding:14px 16px;position:relative}.pl-p h6{margin:0 0 2px;font-weight:800;color:var(--ink);font-size:.95rem;padding-right:70px}.pl-p .st{position:absolute;right:12px;top:12px;font-size:.7rem;font-weight:800;border-radius:99px;padding:2px 9px}
.st.live{background:#E8F7F0;color:#0B7A4E}.st.soon{background:#FFF4DE;color:#9A6200}.st.ended,.st.off{background:#EEF1F6;color:#5B6B8A}
.pl-p .big{font-size:1.5rem;font-weight:800;color:var(--ink);font-variant-numeric:tabular-nums}.pl-p .bar{height:7px;border-radius:99px;background:#EEF2F9;margin:6px 0 8px;overflow:hidden}.pl-p .bar i{display:block;height:100%;background:linear-gradient(90deg,#F5A524,#E5484D);border-radius:99px}
.pl-p ul{list-style:none;margin:0;padding:0;font-size:.78rem;color:var(--mut)}.pl-p li{display:flex;justify-content:space-between;gap:8px}.pl-p li span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pl-gold{border:2px solid #F5D78A;background:linear-gradient(180deg,#FFFBF0,#fff 120px)}
.pl-gold .hd{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:10px}
.pl-gold table{width:100%;font-size:.88rem;border-collapse:collapse}.pl-gold th{font-size:.72rem;color:var(--mut);font-weight:700;text-align:left;padding:6px 8px;border-bottom:1px solid #F0E3BE}.pl-gold td{padding:9px 8px;border-bottom:1px solid #F6EDD2;vertical-align:middle}
.pl-gold td.l{font-weight:800;color:var(--ink);font-family:ui-monospace,Menlo,Consolas,monospace;word-break:break-all}.pl-gold td.n{text-align:right;font-variant-numeric:tabular-nums;font-weight:700}
.pl-tag{display:inline-block;border-radius:99px;padding:1px 8px;font-size:.7rem;font-weight:800;margin-right:4px}.pl-tag.search{background:#EAF1FF;color:#1D4ED8}.pl-tag.quote{background:#F3E8FF;color:#7E22CE}.pl-tag.unavailable{background:#FDECEC;color:#B4232A}
.pl-empty{color:var(--mut);padding:18px 4px;font-size:.88rem}
.pl-load{opacity:.45;transition:opacity .2s}
</style>
<div class="pl" id="pl">
  <div class="pl-hero">
    <div><h3>Pilotage portail</h3><p>Ce que vos clients font réellement sur le portail : ventes, devis, promotions et pièces qu'ils ne trouvent pas.</p></div>
    <div class="pl-per" id="plPer"><button data-d="7">7 j</button><button data-d="30" class="on">30 j</button><button data-d="90">90 j</button><button data-d="365">12 mois</button></div>
  </div>
  <div class="pl-kpis" id="plKpis"></div>
  <div class="pl-grid">
    <div class="pl-c" style="position:relative"><h5>Chiffre d'affaires par le portail</h5><div class="sb" id="plSerSb">Commandes validées, HT</div><div id="plChartBox" style="position:relative"><svg class="pl-chart" id="plChart" preserveAspectRatio="none"></svg><div class="pl-tip" id="plTip"></div></div></div>
    <div class="pl-c"><h5>Parcours des devis</h5><div class="sb">Demandes reçues sur la période</div><div class="pl-fun" id="plFun"></div><hr style="border-color:#EEF2F9"><h5 style="font-size:.9rem">Meilleurs clients</h5><div class="pl-top" id="plCust"></div></div>
  </div>
  <div class="pl-c" style="margin-bottom:14px"><h5>Promotions les plus vendues</h5><div class="sb">Quantités vendues au prix promotionnel (cumul depuis la création)</div><div class="pl-pr" id="plPromo"></div></div>
  <div class="pl-c pl-gold"><div class="hd"><div><h5>Pièces demandées mais introuvables</h5><div class="sb" style="margin:0">Recherches sans résultat, lignes de devis hors catalogue et pièces déclarées indisponibles. Triées par nombre de clients différents : c'est votre liste d'achat.</div></div>
    <div><button class="btn btn-sm btn-outline-secondary" id="plCopy" type="button"><i class="fas fa-copy me-1"></i>Copier</button> <a class="btn btn-sm btn-warning" id="plCsv" href="#"><i class="fas fa-file-csv me-1"></i>Exporter CSV</a></div></div>
    <div id="plMiss"></div></div>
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
  var URL_DATA = {!! json_encode(route('b2b.pilotage.data')) !!}, URL_CSV = {!! json_encode(route('b2b.pilotage.missing')) !!};
  var days = 30, $ = function (id) { return document.getElementById(id); };
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var eur = function (n) { return Number(n || 0).toLocaleString('fr-FR', {minimumFractionDigits: 0, maximumFractionDigits: 0}) + ' €'; };
  var eur2 = function (n) { return Number(n || 0).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €'; };
  var dur = function (m) { if (m == null) return '—'; if (m < 60) return m + ' min'; if (m < 1440) return (Math.round(m / 6) / 10).toString().replace('.', ',') + ' h'; return (Math.round(m / 144) / 10).toString().replace('.', ',') + ' j'; };
  var SRC = {search: 'Recherche', quote: 'Devis hors catalogue', unavailable: 'Indisponible'}, missing = [];
  function delta(d) { if (d === null) return '<span class="dl nw">nouveau</span>'; if (d === 0) return '<span class="dl nw">stable</span>'; return '<span class="dl ' + (d < 0 ? 'dn' : '') + '">' + (d > 0 ? '+' : '') + String(d).replace('.', ',') + ' %</span>'; }
  function kpi(c, ico, label, val, foot) { return '<div class="pl-k" style="--c:' + c + '"><i class="fas ' + ico + '"></i><small>' + label + '</small><b>' + val + '</b><span>' + foot + '</span></div>'; }
  function chart(s) {
    var svg = $('plChart'), W = 800, H = 210, pl = 8, pr = 8, pt = 14, pb = 24, max = Math.max.apply(null, s.map(function (p) { return p.ca; }).concat([1]));
    svg.setAttribute('viewBox', '0 0 ' + W + ' ' + H);
    var n = s.length, x = function (i) { return pl + (n <= 1 ? 0 : i * (W - pl - pr) / (n - 1)); }, y = function (v) { return pt + (H - pt - pb) * (1 - v / max); };
    var line = s.map(function (p, i) { return (i ? 'L' : 'M') + x(i).toFixed(1) + ' ' + y(p.ca).toFixed(1); }).join(' ');
    var area = line + ' L' + x(n - 1).toFixed(1) + ' ' + (H - pb) + ' L' + x(0).toFixed(1) + ' ' + (H - pb) + ' Z';
    var grid = [0, .5, 1].map(function (f) { var yy = pt + (H - pt - pb) * f; return '<line x1="' + pl + '" x2="' + (W - pr) + '" y1="' + yy + '" y2="' + yy + '" stroke="#E6EBF3" stroke-dasharray="3 4"/>'; }).join('');
    var lab = [0, Math.floor((n - 1) / 2), n - 1].filter(function (v, i, a) { return a.indexOf(v) === i && s[v]; }).map(function (i) { var d = s[i].d.split('-'); return '<text class="ax" x="' + Math.min(Math.max(x(i), 22), W - 22) + '" y="' + (H - 6) + '" text-anchor="middle">' + d[2] + '/' + d[1] + '</text>'; }).join('');
    svg.innerHTML = '<defs><linearGradient id="plg" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#2563EB" stop-opacity=".32"/><stop offset="1" stop-color="#2563EB" stop-opacity="0"/></linearGradient></defs>' + grid +
      '<path d="' + area + '" fill="url(#plg)"/><path d="' + line + '" fill="none" stroke="#2563EB" stroke-width="2.6" stroke-linejoin="round" stroke-linecap="round" vector-effect="non-scaling-stroke"/>' + lab + '<line id="plCur" y1="' + pt + '" y2="' + (H - pb) + '" stroke="#2563EB" stroke-opacity=".35" style="display:none"/>';
    var box = $('plChartBox'), tip = $('plTip');
    svg.onmousemove = function (e) {
      var r = svg.getBoundingClientRect(), rel = (e.clientX - r.left) / r.width, i = Math.round(rel * (n - 1)); i = Math.max(0, Math.min(n - 1, i)); var p = s[i], cur = $('plCur');
      cur.setAttribute('x1', x(i)); cur.setAttribute('x2', x(i)); cur.style.display = '';
      tip.style.display = 'block'; tip.style.left = (x(i) / W * r.width) + 'px'; tip.style.top = (y(p.ca) / H * r.height) + 'px';
      var d = p.d.split('-'); tip.innerHTML = '<b>' + eur(p.ca) + '</b> · ' + p.n + ' cmd<br>' + d[2] + '/' + d[1] + '/' + d[0];
    };
    svg.onmouseleave = function () { tip.style.display = 'none'; var c = $('plCur'); if (c) c.style.display = 'none'; };
  }
  function render(j) {
    var k = j.kpi, r = k.revenue, c = k.customers, q = k.quotes, rp = k.response;
    $('plKpis').innerHTML =
      kpi('#2563EB', 'fa-euro-sign', 'Chiffre d\'affaires portail', eur(r.value), delta(r.delta) + 'vs période précédente · ' + r.orders + ' commande' + (r.orders > 1 ? 's' : '') + (r.pending_n ? '<br>' + eur(r.pending) + ' en attente de validation (' + r.pending_n + ')' : '')) +
      kpi('#12A56B', 'fa-users', 'Clients actifs', c.logged + ' <small style="display:inline;font-size:.9rem;font-weight:600">/ ' + c.accounts + ' comptes</small>', c.buying + ' client' + (c.buying > 1 ? 's' : '') + ' ont commandé · panier moyen ' + eur(r.basket)) +
      kpi('#8B5CF6', 'fa-file-signature', 'Acceptation des devis', q.rate === null ? '—' : String(q.rate).replace('.', ',') + ' %', q.accepted + ' accepté' + (q.accepted > 1 ? 's' : '') + ' sur ' + q.answered + ' répondu' + (q.answered > 1 ? 's' : '') + ' · ' + q.open + ' à traiter') +
      kpi('#F5A524', 'fa-stopwatch', 'Délai moyen de réponse', dur(rp.avg_min), rp.n ? 'Médiane ' + dur(rp.median_min) + ' · sur ' + rp.n + ' devis' : 'Aucun devis répondu');
    $('plSerSb').textContent = 'Commandes validées, HT — ' + (j.days > 90 ? 'par semaine' : 'par jour');
    chart(j.series);
    var f = j.funnel, tot = Math.max(f.received, 1), rows = [['Reçues', f.received, '#2563EB'], ['À traiter', f.todo, '#F5A524'], ['Répondues', f.answered, '#8B5CF6'], ['Acceptées', f.accepted, '#12A56B'], ['Refusées', f.declined, '#E5484D']];
    $('plFun').innerHTML = rows.map(function (x) { return '<div class="pl-f"><em>' + x[0] + '</em><div><i style="--c:' + x[2] + '" data-w="' + Math.round(x[1] / tot * 100) + '"></i></div><b>' + x[1] + '</b></div>'; }).join('');
    setTimeout(function () { [].forEach.call(document.querySelectorAll('#plFun i'), function (e) { e.style.width = e.getAttribute('data-w') + '%'; }); }, 30);
    $('plCust').innerHTML = j.customers.length ? j.customers.map(function (x, i) { return '<div class="pl-t"><s>' + (i + 1) + '</s><span>' + esc(x.name) + '<small>' + x.n + ' commande' + (x.n > 1 ? 's' : '') + '</small></span><b>' + eur(x.ca) + '</b></div>'; }).join('') : '<div class="pl-empty">Aucune vente sur la période.</div>';
    var L = {live: 'En cours', soon: 'À venir', ended: 'Terminée', off: 'Désactivée'};
    $('plPromo').innerHTML = j.promos.length ? j.promos.map(function (p) {
      var pct = p.cap ? Math.min(100, Math.round(p.sold / p.cap * 100)) : null;
      return '<div class="pl-p"><span class="st ' + p.state + '">' + L[p.state] + '</span><h6>' + esc(p.name) + '</h6><div class="big">' + p.sold + ' <small style="font-size:.78rem;color:#6B7A99;font-weight:600">vendu' + (p.sold > 1 ? 's' : '') + ' · ' + p.items + ' article' + (p.items > 1 ? 's' : '') + '</small></div>' +
        (pct !== null ? '<div class="bar"><i style="width:' + pct + '%"></i></div><div style="font-size:.74rem;color:#6B7A99;margin:-4px 0 6px">' + pct + ' % du plafond (' + p.cap + ')</div>' : '<div style="height:10px"></div>') +
        '<ul>' + (p.top.length ? p.top.map(function (t) { return '<li><span>' + esc(t.code) + ' · ' + esc(t.name) + '</span><b>' + t.qty + '</b></li>'; }).join('') : '<li><span>Pas encore de vente</span></li>') + '</ul></div>';
    }).join('') : '<div class="pl-empty">Aucune promotion créée.</div>';
    missing = j.missing;
    $('plMiss').innerHTML = j.missing.length ? '<table><thead><tr><th>Pièce demandée</th><th>Origine</th><th style="text-align:right">Clients</th><th style="text-align:right">Demandes</th><th style="text-align:right">Qté devis</th><th style="text-align:right">Dernière</th></tr></thead><tbody>' +
      j.missing.map(function (m) { return '<tr><td class="l">' + esc(m.label) + '</td><td>' + m.src.map(function (s) { return '<span class="pl-tag ' + s + '">' + SRC[s] + '</span>'; }).join('') + '</td><td class="n">' + m.customers + '</td><td class="n">' + m.asks + '</td><td class="n">' + (m.qty || '—') + '</td><td class="n" style="font-weight:500;color:#6B7A99">' + esc(m.last) + '</td></tr>'; }).join('') + '</tbody></table>'
      : '<div class="pl-empty">Rien d\'introuvable sur la période — ou les recherches sans résultat commencent tout juste à être enregistrées.</div>';
    $('plCsv').href = URL_CSV + '?days=' + j.days;
  }
  function load() {
    var root = $('pl'); root.classList.add('pl-load');
    fetch(URL_DATA + '?days=' + days, {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); }).then(render)
      .catch(function () { $('plKpis').innerHTML = '<div class="pl-c" style="grid-column:1/-1;color:#B4232A">Impossible de charger les chiffres. Rechargez la page ; si le problème persiste, consultez storage/logs/laravel.log.</div>'; })
      .then(function () { root.classList.remove('pl-load'); });
  }
  $('plPer').addEventListener('click', function (e) { var b = e.target.closest('button'); if (!b) return; days = parseInt(b.getAttribute('data-d'), 10); [].forEach.call(this.children, function (x) { x.classList.toggle('on', x === b); }); load(); });
  $('plCopy').addEventListener('click', function () {
    var txt = missing.map(function (m) { return m.label + '\t' + m.customers + ' client(s)\t' + m.asks + ' demande(s)'; }).join('\n'), b = this;
    var done = function () { b.innerHTML = '<i class="fas fa-check me-1"></i>Copié'; setTimeout(function () { b.innerHTML = '<i class="fas fa-copy me-1"></i>Copier'; }, 1800); };
    if (navigator.clipboard) navigator.clipboard.writeText(txt).then(done); else { var t = document.createElement('textarea'); t.value = txt; document.body.appendChild(t); t.select(); try { document.execCommand('copy'); done(); } catch (e) {} t.remove(); }
  });
  load();
})();
</script>

</body>
</html>
