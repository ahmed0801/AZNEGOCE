<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Message du jour — AZ ERP</title>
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

                {{-- Portail B2B : Commandes, Devis, Promotions, Pilotage, Marques, Message du jour --}}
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


<style>
.an{--ink:#1E2D4A;--mut:#6B7A99;--line:#E6EBF3}
.an-hero{border-radius:20px;padding:22px 26px;color:#fff;background:linear-gradient(120deg,#16233E,#1E3A8A 62%,#2563EB);margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}
.an-hero h3{margin:0;font-weight:800}.an-hero p{margin:4px 0 0;opacity:.82;font-size:.9rem;max-width:70ch}
.an-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:16px;align-items:start}
@media(max-width:992px){.an-grid{grid-template-columns:1fr}}
.an-c{background:#fff;border-radius:16px;padding:20px 22px;box-shadow:0 2px 14px rgba(30,45,74,.08)}
.an-c h5{margin:0 0 2px;font-weight:800;color:var(--ink);font-size:1rem}.an-c .sb{color:var(--mut);font-size:.8rem;margin-bottom:12px}
.an label.fl{display:block;font-size:.72rem;font-weight:700;color:var(--mut);margin:12px 0 4px}
.an-tones{display:flex;gap:8px;flex-wrap:wrap}
.an-tones label{cursor:pointer;margin:0}.an-tones input{position:absolute;opacity:0}
.an-tones span{display:inline-flex;align-items:center;gap:6px;padding:6px 14px;border-radius:999px;border:2px solid transparent;font-weight:700;font-size:.82rem}
.an-tones input:checked+span{border-color:currentColor;box-shadow:0 0 0 3px rgba(0,0,0,.06)}
.an-tones .t-info{background:#EAF1FF;color:#1D4ED8}.an-tones .t-important{background:#FFF5E0;color:#B36A00}.an-tones .t-alert{background:#FDECEE;color:#C0283A}.an-tones .t-good{background:#E6F7EF;color:#0F8A55}
.an-row2{display:grid;grid-template-columns:1fr 1fr;gap:10px}@media(max-width:576px){.an-row2{grid-template-columns:1fr}}
.an-groups{display:flex;flex-wrap:wrap;gap:6px 14px;margin-top:6px;padding:10px 12px;border:1px solid var(--line);border-radius:12px;background:#F8FAFF}
.an-pv{margin-top:14px;border:1px dashed #CBD5E6;border-radius:14px;padding:12px;background:#F3F6FC}.an-pv h6{font-size:.74rem;color:var(--mut);font-weight:700;margin:0 0 8px}
.pv{--ac:#1d4ed8;--ab:#eaf1ff;display:grid;grid-template-columns:40px minmax(0,1fr) auto;align-items:center;gap:12px;padding:11px 14px;background:var(--ab);border:1px solid color-mix(in srgb,var(--ac) 28%,transparent);border-left:6px solid var(--ac);border-radius:14px;color:#1b2230}
.pv.t-important{--ac:#c2760a;--ab:#fff5e0}.pv.t-alert{--ac:#c0283a;--ab:#fdecee}.pv.t-good{--ac:#0f8a55;--ab:#e6f7ef}
.pv i{font-style:normal;width:40px;height:40px;border-radius:50%;background:var(--ac);color:#fff;display:grid;place-items:center;font-weight:800}
.pv b{display:block;font-size:.98rem;line-height:1.25}.pv small{display:block;color:#4a5568;font-size:.84rem;margin-top:2px;overflow-wrap:anywhere}.pv a{background:var(--ac);color:#fff;border-radius:9px;padding:7px 13px;font-size:.82rem;font-weight:700;white-space:nowrap}
.an-l{display:flex;flex-direction:column;gap:8px}
.an-i{display:grid;grid-template-columns:8px minmax(0,1fr) auto;gap:12px;align-items:center;border:1px solid var(--line);border-radius:14px;padding:10px 14px;background:#fff}
.an-i .bar{align-self:stretch;border-radius:6px;background:var(--c,#1d4ed8)}
.an-i b{color:var(--ink);font-size:.92rem}.an-i small{display:block;color:var(--mut);font-size:.76rem;margin-top:2px}
.an-st{display:inline-block;font-size:.68rem;font-weight:800;border-radius:99px;padding:1px 9px;margin-left:8px}
.an-st.live{background:#E8F7F0;color:#0B7A4E}.an-st.soon{background:#FFF4DE;color:#9A6200}.an-st.ended,.an-st.off{background:#EEF1F6;color:#5B6B8A}
.an-a{display:flex;gap:6px;align-items:center}.an-a .btn{padding:3px 9px;font-size:.78rem}
.an-empty{color:var(--mut);font-size:.88rem;padding:14px 2px}
</style>
<div class="an" id="an">
  <div class="an-hero"><div><h3>Message du jour</h3><p>Une bannière en haut de l'accueil du portail : fermeture exceptionnelle, arrivage, retard de livraison… Programmez-la par dates ; elle apparaît et disparaît toute seule. Le client peut la fermer ; si vous la modifiez, elle réapparaît.</p></div></div>
  <div class="an-grid">
    <div class="an-c">
      <h5 id="anFormTitle">Nouveau message</h5><div class="sb">Texte court et concret : le client le lit en un coup d'œil.</div>
      <form id="anForm" autocomplete="off">
        <label class="fl" for="anTitle">Titre</label>
        <input class="form-control" id="anTitle" maxlength="120" placeholder="Ex. Fermeture exceptionnelle le 24 décembre à 12 h">
        <label class="fl" for="anBody">Détail (facultatif)</label>
        <textarea class="form-control" id="anBody" rows="2" maxlength="600" placeholder="Ex. Les commandes passées après 11 h seront traitées le 26."></textarea>
        <label class="fl">Type</label>
        <div class="an-tones" id="anTones">
          <label><input type="radio" name="tone" value="info" checked><span class="t-info">Info</span></label>
          <label><input type="radio" name="tone" value="important"><span class="t-important">Important</span></label>
          <label><input type="radio" name="tone" value="alert"><span class="t-alert">Fermeture / retard</span></label>
          <label><input type="radio" name="tone" value="good"><span class="t-good">Bonne nouvelle</span></label>
        </div>
        <div class="an-row2">
          <div><label class="fl" for="anLink">Lien (facultatif)</label><select class="form-select form-select-sm" id="anLinkSel"><option value="">Aucun lien</option></select></div>
          <div><label class="fl" for="anLabel">Texte du bouton</label><input class="form-control form-control-sm" id="anLabel" maxlength="60" placeholder="En savoir plus"></div>
        </div>
        <input class="form-control form-control-sm mt-2" id="anLink" maxlength="255" placeholder="ou un lien libre : /... (page du portail) ou https://...">
        <div class="an-row2">
          <div><label class="fl" for="anFrom">Début (vide = tout de suite)</label><input type="datetime-local" class="form-control form-control-sm" id="anFrom"></div>
          <div><label class="fl" for="anTo">Fin (vide = jusqu'à désactivation)</label><input type="datetime-local" class="form-control form-control-sm" id="anTo"></div>
        </div>
        <label class="fl">Pour qui ?</label>
        <div class="d-flex gap-3"><label class="m-0"><input type="radio" name="aud" value="all" checked> Tous les clients</label><label class="m-0"><input type="radio" name="aud" value="groups"> Certains groupes de remise</label></div>
        <div class="an-groups" id="anGroups" style="display:none"></div>
        <div class="an-pv"><h6>Aperçu côté client</h6><div class="pv" id="anPv"><i>i</i><div><b>Votre titre apparaît ici</b></div></div></div>
        <div class="d-flex gap-2 mt-3"><button class="btn btn-primary" type="submit" id="anSave"><i class="fas fa-check me-1"></i>Publier</button><button class="btn btn-outline-secondary" type="button" id="anReset" style="display:none">Annuler la modification</button></div>
      </form>
    </div>
    <div class="an-c"><h5>Vos messages</h5><div class="sb">Les plus récents d'abord. L'interrupteur active ou coupe un message sans le supprimer.</div><div class="an-l" id="anList"></div></div>
  </div>
</div>
  <div class="po-pf"><button class="btn btn-primary" id="prSave"><i class="fas fa-check me-1"></i>Enregistrer</button><button class="btn btn-outline-primary" id="prNotify" style="display:none"><i class="fas fa-envelope me-1"></i>Informer les clients</button><button class="btn btn-light" id="prCancel">Fermer</button><span class="ms-auto small text-muted" id="prHint"></span></div>
</aside>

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
<script>
(function () {
  var U = { data: {!! json_encode(route('b2b.announcements.data')) !!}, create: {!! json_encode(route('b2b.announcements.create')) !!}, base: {!! json_encode(url('/b2b/message-du-jour')) !!} };
  var CSRF = {!! json_encode(csrf_token()) !!}, $ = function (id) { return document.getElementById(id); }, rows = [], groups = [], editId = null;
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); };
  var COL = {info: '#1d4ed8', important: '#c2760a', alert: '#c0283a', good: '#0f8a55'}, ICO = {info: 'i', important: '!', alert: '!', good: '✓'}, ST = {live: 'En cours', soon: 'Programmé', ended: 'Terminé', off: 'Désactivé'};
  function toast(msg, ok) { var t = document.createElement('div'); t.textContent = msg; t.style.cssText = 'position:fixed;right:18px;bottom:18px;z-index:99999;padding:10px 16px;border-radius:12px;color:#fff;font-weight:700;font-size:.88rem;box-shadow:0 8px 24px rgba(0,0,0,.25);background:' + (ok === false ? '#E5484D' : '#12A56B'); document.body.appendChild(t); setTimeout(function () { t.remove(); }, 2800); }
  function call(url, opt) { opt = opt || {}; opt.credentials = 'same-origin'; opt.headers = Object.assign({'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, opt.headers || {}); return fetch(url, opt).then(function (r) { return r.json().then(function (j) { if (!r.ok) { var e = new Error(j.message || ('HTTP ' + r.status)); e.j = j; throw e; } return j; }); }); }
  function tone() { return document.querySelector('input[name=tone]:checked').value; }
  function aud() { return document.querySelector('input[name=aud]:checked').value; }
  function gids() { return [].map.call(document.querySelectorAll('#anGroups input:checked'), function (i) { return parseInt(i.value, 10); }); }
  function preview() {
    var t = tone(), p = $('anPv'), title = $('anTitle').value.trim() || 'Votre titre apparaît ici', body = $('anBody').value.trim(), link = $('anLink').value.trim();
    p.className = 'pv t-' + t;
    p.innerHTML = '<i>' + ICO[t] + '</i><div><b>' + esc(title) + '</b>' + (body ? '<small>' + esc(body) + '</small>' : '') + '</div>' + (link ? '<a>' + esc($('anLabel').value.trim() || 'En savoir plus') + '</a>' : '');
  }
  function paintList() {
    $('anList').innerHTML = rows.length ? rows.map(function (r) {
      var per = (r.starts_at ? 'du ' + r.starts_at.replace('T', ' ') : 'dès maintenant') + (r.ends_at ? ' au ' + r.ends_at.replace('T', ' ') : ', sans fin');
      var who = r.audience === 'groups' ? r.group_ids.length + ' groupe' + (r.group_ids.length > 1 ? 's' : '') : 'tous les clients';
      return '<div class="an-i" style="--c:' + COL[r.tone] + '"><span class="bar"></span><div><b>' + esc(r.title) + '</b><span class="an-st ' + r.state + '">' + ST[r.state] + '</span><small>' + esc(per) + ' · ' + who + '</small></div>' +
        '<div class="an-a"><div class="form-check form-switch m-0" title="Activer / couper"><input class="form-check-input" type="checkbox" data-tg="' + r.id + '"' + (r.active ? ' checked' : '') + '></div>' +
        '<button class="btn btn-outline-primary" data-ed="' + r.id + '" type="button" title="Modifier"><i class="fas fa-pen"></i></button>' +
        '<button class="btn btn-outline-danger" data-dl="' + r.id + '" type="button" title="Supprimer"><i class="fas fa-trash"></i></button></div></div>';
    }).join('') : '<div class="an-empty">Aucun message pour l\'instant. Rédigez le premier à gauche.</div>';
  }
  function resetForm() {
    editId = null; $('anForm').reset(); $('anFormTitle').textContent = 'Nouveau message'; $('anSave').innerHTML = '<i class="fas fa-check me-1"></i>Publier'; $('anReset').style.display = 'none';
    $('anGroups').style.display = 'none'; [].forEach.call(document.querySelectorAll('#anGroups input'), function (i) { i.checked = false; }); $('anLinkSel').value = ''; preview();
  }
  function load() {
    return call(U.data).then(function (j) {
      rows = j.rows; groups = j.groups;
      $('anLinkSel').innerHTML = '<option value="">Aucun lien</option>' + j.links.map(function (l) { return '<option value="' + esc(l.url) + '">' + esc(l.label) + '</option>'; }).join('');
      $('anGroups').innerHTML = groups.length ? groups.map(function (g) { return '<label class="m-0"><input type="checkbox" value="' + g.id + '"> ' + esc(g.name) + '</label>'; }).join('') : '<span class="text-muted">Aucun groupe de remise client.</span>';
      paintList();
    }).catch(function () { $('anList').innerHTML = '<div class="an-empty" style="color:#B4232A">Chargement impossible. Rechargez la page.</div>'; });
  }
  ['anTitle', 'anBody', 'anLink', 'anLabel'].forEach(function (id) { $(id).addEventListener('input', preview); });
  $('anTones').addEventListener('change', preview);
  $('anLinkSel').addEventListener('change', function () { if (this.value) { $('anLink').value = this.value; if (!$('anLabel').value) $('anLabel').value = this.options[this.selectedIndex].text; } preview(); });
  document.querySelectorAll('input[name=aud]').forEach(function (r) { r.addEventListener('change', function () { $('anGroups').style.display = aud() === 'groups' ? 'flex' : 'none'; }); });
  $('anReset').addEventListener('click', resetForm);
  $('anForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!$('anTitle').value.trim()) { $('anTitle').focus(); return; }
    var body = {title: $('anTitle').value, body: $('anBody').value, tone: tone(), link_url: $('anLink').value.trim(), link_label: $('anLabel').value.trim(), starts_at: $('anFrom').value || null, ends_at: $('anTo').value || null, audience: aud(), group_ids: gids(), active: 1};
    if (editId) { var cur = rows.filter(function (r) { return r.id === editId; })[0]; if (cur) body.active = cur.active ? 1 : 0; }
    var btn = $('anSave'); btn.disabled = true;
    call(editId ? U.base + '/' + editId + '/save' : U.create, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(body)})
      .then(function () { toast(editId ? 'Message modifié' : 'Message publié'); resetForm(); return load(); })
      .catch(function (er) { toast(er.message || 'Enregistrement impossible', false); })
      .then(function () { btn.disabled = false; });
  });
  $('anList').addEventListener('change', function (e) { var t = e.target; if (t.hasAttribute('data-tg')) call(U.base + '/' + t.getAttribute('data-tg') + '/toggle', {method: 'POST'}).then(load).catch(function () { toast('Action impossible', false); load(); }); });
  $('anList').addEventListener('click', function (e) {
    var ed = e.target.closest('[data-ed]'), dl = e.target.closest('[data-dl]');
    if (dl && confirm('Supprimer définitivement ce message ?')) call(U.base + '/' + dl.getAttribute('data-dl'), {method: 'DELETE'}).then(function () { toast('Message supprimé'); if (editId === parseInt(dl.getAttribute('data-dl'), 10)) resetForm(); return load(); });
    if (ed) {
      var r = rows.filter(function (x) { return x.id === parseInt(ed.getAttribute('data-ed'), 10); })[0]; if (!r) return;
      editId = r.id; $('anFormTitle').textContent = 'Modifier le message'; $('anSave').innerHTML = '<i class="fas fa-check me-1"></i>Enregistrer'; $('anReset').style.display = '';
      $('anTitle').value = r.title; $('anBody').value = r.body; $('anLink').value = r.link_url; $('anLabel').value = r.link_label; $('anFrom').value = r.starts_at; $('anTo').value = r.ends_at;
      document.querySelector('input[name=tone][value=' + r.tone + ']').checked = true; document.querySelector('input[name=aud][value=' + r.audience + ']').checked = true;
      $('anGroups').style.display = r.audience === 'groups' ? 'flex' : 'none';
      [].forEach.call(document.querySelectorAll('#anGroups input'), function (i) { i.checked = r.group_ids.indexOf(parseInt(i.value, 10)) !== -1; });
      preview(); try { $('an').scrollIntoView({behavior: 'smooth'}); } catch (x) { }
    }
  });
  preview(); load();
})();
</script>
    load();
})();
</script>

</body>
</html>
