<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Facture groupée</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
    <!-- jQuery + Bootstrap JS (v4) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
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
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <style>
        #panierDropdown + .dropdown-menu {
            width: 900px;
            min-width: 350px;
            padding: 10px;
            border-radius: 8px;
        }
        .panier-dropdown {
            width: 100%;
            min-width: 350px;
        }
        .panier-dropdown .notif-item {
            padding: 10px;
            margin-bottom: 5px;
            border-bottom: 1px solid #ddd;
        }
        .dropdown-title {
            font-weight: bold;
            margin-bottom: 10px;
        }
        .notif-scroll {
            padding: 10px;
        }
        .notif-center {
            padding: 5px 0;
        }
        .dropdown-footer {
            padding: 10px;
            border-top: 1px solid #ddd;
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
    </style>
<style>
.fg{--ink:#0f172a;--mut:#64748b;--line:#e2e8f0;--bg:#f8fafc;--pri:#1d4ed8;--ok:#15803d;--bad:#b91c1c;--warn:#b45309;color:var(--ink)}
.fg *{box-sizing:border-box}
.fg-top{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin:6px 0 18px}
.fg-back{font-size:.85rem;color:var(--mut);text-decoration:none}
.fg-back:hover{color:var(--pri)}
.fg h1{font-size:1.55rem;font-weight:800;margin:.15rem 0 .5rem;letter-spacing:-.01em}
.fg h2{font-size:1rem;font-weight:700;margin:0}
.fg-num{color:var(--pri)}
.fg-chips{display:flex;gap:8px;flex-wrap:wrap}
.fg-chip{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--line);border-radius:999px;padding:4px 12px;font-size:.82rem;color:#334155}
.fg-chip b{color:var(--ink)}
.fg-chip.bl{background:#eff6ff;border-color:#bfdbfe;color:#1e40af}
.fg-chip.ret{background:#fff7ed;border-color:#fed7aa;color:#9a3412}
.fg-chip.warn{background:#fffbeb;border-color:#fde68a;color:#92400e}
.fg-chip.bad{background:#fef2f2;border-color:#fecaca;color:#991b1b}
.fg-chip.ok{background:#f0fdf4;border-color:#bbf7d0;color:#166534}
.fg-grid{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:18px;align-items:start}
@media(max-width:1100px){.fg-grid{grid-template-columns:1fr}}
.fg-panel{background:#fff;border:1px solid var(--line);border-radius:16px;box-shadow:0 1px 2px rgba(15,23,42,.04);margin-bottom:16px}
.fg-ph{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:14px 18px;border-bottom:1px solid var(--line)}
.fg-pb{padding:16px 18px}
.fg-side{position:sticky;top:78px}
.fg label.fg-l{display:block;font-size:.76rem;font-weight:700;color:var(--mut);margin:0 0 5px;text-transform:none}
.fg input.fg-i,.fg select.fg-i,.fg textarea.fg-i{width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 11px;font-size:.92rem;background:#fff;color:var(--ink);height:auto}
.fg input.fg-i:focus,.fg textarea.fg-i:focus,.fg select.fg-i:focus{outline:2px solid #bfdbfe;border-color:var(--pri)}
.fg-row{margin-bottom:13px}
.fg-2{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.fg table.fg-t{width:100%;border-collapse:collapse;font-size:.9rem}
.fg .fg-t th{font-size:.72rem;font-weight:700;color:var(--mut);text-align:right;padding:9px 12px;background:var(--bg);border-bottom:1px solid var(--line);white-space:nowrap}
.fg .fg-t td{padding:9px 12px;border-bottom:1px solid #f1f5f9;text-align:right;vertical-align:middle}
.fg .fg-t th:first-child,.fg .fg-t td:first-child{text-align:left}
.fg .fg-t tr:last-child td{border-bottom:0}
.fg .fg-t .code{font-weight:700}
.fg .fg-t .nm{color:var(--mut);font-size:.8rem}
.fg .fg-t input.fg-n{width:86px;text-align:right;border:1px solid #cbd5e1;border-radius:8px;padding:5px 8px;font-size:.88rem}
.fg .fg-t input.fg-n:focus{outline:2px solid #bfdbfe;border-color:var(--pri)}
.fg .fg-t tr.fg-dh td{background:#f1f5f9;font-weight:700;text-align:left;padding:7px 12px;border-bottom:1px solid var(--line)}
.fg .fg-t tr.fg-neg td{background:#fffaf5}
.fg-sum{display:flex;justify-content:space-between;padding:5px 0;font-size:.92rem}
.fg-sum.big{font-size:1.25rem;font-weight:800;border-top:1px solid var(--line);margin-top:6px;padding-top:11px}
.fg-sum span:first-child{color:var(--mut)}
.fg-sum.big span:first-child{color:var(--ink)}
.fg-note{background:#eff6ff;color:#1e3a8a;border-radius:10px;padding:9px 12px;font-size:.82rem;margin:10px 0}
.fg-btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;border:0;border-radius:11px;padding:10px 16px;font-weight:700;font-size:.92rem;cursor:pointer;text-decoration:none;width:100%}
.fg-btn.pri{background:var(--ok);color:#fff}
.fg-btn.blue{background:var(--pri);color:#fff}
.fg-btn.sec{background:#f1f5f9;color:#334155}
.fg-btn.ghost{background:#fff;border:1px solid #cbd5e1;color:#334155;width:auto;padding:7px 13px;font-size:.84rem}
.fg-btn[disabled]{opacity:.45;cursor:not-allowed}
.fg-btn+.fg-btn{margin-top:8px}
.fg-empty{padding:34px 18px;text-align:center;color:var(--mut)}
.fg-empty i{font-size:1.8rem;display:block;margin-bottom:8px;opacity:.5}
.fg-tools{display:flex;gap:8px;flex-wrap:wrap;align-items:center}
.fg input[type=checkbox].fg-c{width:18px;height:18px;accent-color:var(--pri);cursor:pointer}
.fg-alert{border-radius:12px;padding:11px 15px;margin-bottom:14px;font-size:.9rem}
.fg-alert.ok{background:#f0fdf4;color:#166534;border:1px solid #bbf7d0}
.fg-alert.bad{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
.fg-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;margin-bottom:16px}
.fg-kpi{background:#fff;border:1px solid var(--line);border-radius:14px;padding:12px 16px}
.fg-kpi span{display:block;font-size:.74rem;color:var(--mut);font-weight:600}
.fg-kpi b{font-size:1.35rem}
.fg-bar{position:sticky;bottom:12px;z-index:50;background:#0f172a;color:#fff;border-radius:14px;padding:11px 16px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;box-shadow:0 12px 30px rgba(15,23,42,.3)}
.fg-bar .fg-btn{width:auto;padding:9px 18px}
.fg-x{background:none;border:0;color:var(--pri);cursor:pointer;font-size:.8rem;padding:0 4px}
.fg-docs{background:#f8fafc;padding:8px 18px 12px 52px;border-bottom:1px solid var(--line);font-size:.84rem}
.fg-docs div{display:flex;justify-content:space-between;padding:2px 0;max-width:520px}
@media print{.fg-bar,.fg-side .fg-btn{display:none}}
.fg .fg-t th.l,.fg .fg-t td.l{text-align:left}
</style>

</head>
<body>
    <!-- masquer la navbar avec sidebar_minimize -->
    <div class="wrapper sidebar_minimize">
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
                                                    <a href="/setting" class="btn btn-xs btn-secondary btn-sm">Paramètres</a>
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
                <div class="page-inner fg">
                    @if(session('success'))<div class="fg-alert ok">{{ session('success') }}</div>@endif
                    @if(session('error'))<div class="fg-alert bad">{{ session('error') }}</div>@endif
                    @if($errors->any())<div class="fg-alert bad">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

                    <div class="fg-top">
                        <div>
                            <a class="fg-back" href="{{ route('salesinvoices.index') }}"><i class="fas fa-arrow-left"></i> Factures de vente</a>
                            <h1>Facture groupée <span style="font-weight:500;color:#64748b;font-size:1rem">clients en compte / fin de mois</span></h1>
                            <div class="fg-chips"><span class="fg-chip">1. Choisissez le client</span><span class="fg-chip">2. Cochez les documents</span><span class="fg-chip">3. Vérifiez les lignes et validez</span></div>
                        </div>
                        @if(\Illuminate\Support\Facades\Route::has('salesinvoices.monthly'))
                            <a class="fg-btn ghost" href="{{ route('salesinvoices.monthly') }}"><i class="fas fa-calendar-check"></i> Facturation de fin de mois (tous les clients)</a>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('salesinvoices.store_grouped') }}" id="fgForm">
                        @csrf
                        <input type="hidden" name="tva_rate" id="tva_rate" value="0">
                        <div id="fgDocInputs"></div>

                        <div class="fg-grid">
                            <section>
                                <div class="fg-panel">
                                    <div class="fg-ph"><h2><i class="fas fa-user"></i> Client et période</h2></div>
                                    <div class="fg-pb">
                                        <div class="fg-2" style="grid-template-columns:2fr 1fr 1fr">
                                            <div>
                                                <label class="fg-l">Client</label>
                                                <select name="customer_id" id="customer_id" class="form-control select2" required>
                                                    <option value="">Sélectionnez un client</option>
                                                    @foreach($customers as $customer)
                                                        <option value="{{ $customer->id }}" data-code="{{ $customer->code }}" data-solde="{{ (float) $customer->solde }}">{{ $customer->name }}{{ $customer->code ? ' (' . $customer->code . ')' : '' }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div><label class="fg-l">Documents du</label><input type="date" id="date_from" class="fg-i"></div>
                                            <div><label class="fg-l">au</label><input type="date" id="date_to" class="fg-i"></div>
                                        </div>
                                        <div class="nm" style="font-size:.78rem;color:#64748b;margin-top:8px">Les dates sont facultatives : sans dates, tous les documents non facturés du client sont proposés.</div>
                                    </div>
                                </div>

                                <div class="fg-panel">
                                    <div class="fg-ph">
                                        <h2><i class="fas fa-layer-group"></i> Bons de livraison et retours non facturés <span class="fg-chip" id="fgCount" style="margin-left:6px">0</span></h2>
                                        <div class="fg-tools">
                                            <button type="button" id="selectAllDocuments" class="fg-btn ghost"><i class="fas fa-check-double"></i> Tout sélectionner</button>
                                            <button type="button" id="resetFilters" class="fg-btn ghost"><i class="fas fa-undo"></i> Réinitialiser</button>
                                        </div>
                                    </div>
                                    <div id="fgDocs"><div class="fg-empty"><i class="fas fa-user-check"></i>Choisissez un client pour voir ses documents.</div></div>
                                </div>

                                <div class="fg-panel">
                                    <div class="fg-ph"><h2><i class="fas fa-list"></i> Lignes de la facture</h2><span class="nm" style="font-size:.78rem;color:#64748b">Quantités, prix et remises restent modifiables.</span></div>
                                    <div style="overflow-x:auto">
                                        <table class="fg-t" id="lines-table">
                                            <thead><tr><th>Article</th><th>Qté</th><th>PU HT</th><th>Remise %</th><th>TVA %</th><th>Total HT</th><th>Total TTC</th></tr></thead>
                                            <tbody id="lines"><tr><td colspan="7"><div class="fg-empty" style="padding:22px">Aucune ligne : cochez au moins un document.</div></td></tr></tbody>
                                        </table>
                                    </div>
                                </div>
                            </section>

                            <aside class="fg-side">
                                <div class="fg-panel">
                                    <div class="fg-ph"><h2><i class="fas fa-file-invoice-dollar"></i> Facture</h2></div>
                                    <div class="fg-pb">
                                        <div class="fg-row">
                                            <label class="fg-l" for="invoice_date">Date de la facture</label>
                                            <input type="date" name="invoice_date" id="invoice_date" class="fg-i" value="{{ now()->format('Y-m-d') }}" required>
                                            <div class="nm" style="font-size:.78rem;color:#64748b;margin-top:4px">Échéance : fin du mois de la facture + délai de paiement du client.</div>
                                        </div>
                                        <div class="fg-row">
                                            <label class="fg-l" for="notes">Notes (facultatif)</label>
                                            <textarea name="notes" id="notes" class="fg-i" rows="3" maxlength="500" placeholder="Remarques internes, conditions de facturation…"></textarea>
                                        </div>
                                        <input type="hidden" id="tva_display" value="0">
                                        <div class="fg-sum"><span>Documents</span><span id="sumDocs">0</span></div>
                                        <div class="fg-sum"><span>Total HT</span><span><span id="grandTotal">0.00</span> €</span></div>
                                        <div class="fg-sum"><span>TVA <span id="tvaLbl">0</span> %</span><span><span id="grandTva">0.00</span> €</span></div>
                                        <div class="fg-sum big"><span>Total TTC</span><span><span id="grandTotalTTC">0.00</span> €</span></div>
                                        <div class="fg-note" id="soldeNote" style="display:none"></div>
                                        <button type="submit" name="action" value="validate" class="fg-btn pri" id="fgSubmit" disabled><i class="fas fa-check-circle"></i> Valider la facture</button>
                                        <a href="{{ route('salesinvoices.index') }}" class="fg-btn ghost" style="width:100%;margin-top:8px">Annuler</a>
                                    </div>
                                </div>
                            </aside>
                        </div>
                    </form>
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
        (function ($) {
            var SEARCH = @json(route('sales.orders.search'));
            var docs = [];          // documents du client : {key,type,id,numdoc,date,tva,lines,ht}
            var picked = {};        // key => true
            function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
            function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
            function dfr(d) { if (!d) return '—'; var p = String(d).split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : d; }
            function inRange(d) {
                var f = $('#date_from').val(), t = $('#date_to').val();
                if (!d) return !f && !t;
                if (f && d < f) return false;
                if (t && d > t) return false;
                return true;
            }
            function visibleDocs() { return docs.filter(function (x) { return inRange(x.date); }); }

            function renderDocs() {
                var $box = $('#fgDocs');
                if (!$('#customer_id').val()) { $box.html('<div class="fg-empty"><i class="fas fa-user-check"></i>Choisissez un client pour voir ses documents.</div>'); $('#fgCount').text('0'); return; }
                var list = visibleDocs();
                $('#fgCount').text(list.length);
                if (!list.length) { $box.html('<div class="fg-empty"><i class="far fa-folder-open"></i>Aucun document non facturé pour ce client' + ($('#date_from').val() || $('#date_to').val() ? ' sur cette période' : '') + '.</div>'); return; }
                var h = '<div style="overflow-x:auto"><table class="fg-t"><thead><tr><th style="width:40px"></th><th class="l">Document</th><th>Date</th><th>Lignes</th><th>TVA</th><th>Total HT</th></tr></thead><tbody>';
                list.forEach(function (x) {
                    h += '<tr class="' + (x.type === 'return' ? 'fg-neg' : '') + '"><td><input type="checkbox" class="fg-c fg-doc" data-k="' + x.key + '"' + (picked[x.key] ? ' checked' : '') + '></td>' +
                         '<td class="l"><span class="fg-chip ' + (x.type === 'delivery' ? 'bl' : 'ret') + '">' + (x.type === 'delivery' ? 'BL' : 'Retour') + '</span> <b>' + esc(x.numdoc) + '</b></td>' +
                         '<td>' + dfr(x.date) + '</td><td>' + x.lines.length + '</td><td>' + esc(x.tva) + ' %</td><td><b>' + fmt(x.ht) + ' €</b></td></tr>';
                });
                $box.html(h + '</tbody></table></div>');
            }

            function loadDocs() {
                picked = {}; docs = []; renderDocs(); rebuildLines();
                var c = $('#customer_id').find(':selected');
                if (!c.val()) return;
                $('#fgDocs').html('<div class="fg-empty"><i class="fas fa-spinner fa-spin"></i>Chargement des documents…</div>');
                $.ajax({ url: SEARCH, dataType: 'json', data: { term: '', customer_id: c.val(), customer_code: c.data('code') || '' } })
                    .done(function (data) {
                        docs = (data || []).map(function (it) {
                            var ht = 0;
                            it.lines.forEach(function (l) { ht += (parseFloat(l.ordered_quantity) || 0) * (parseFloat(l.unit_price_ht) || 0) * (1 - (parseFloat(l.remise) || 0) / 100); });
                            return { key: it.type + '_' + it.id, type: it.type, id: it.id, numdoc: it.numdoc, date: it.order_date, tva: parseFloat(it.tva_rate) || 0, lines: it.lines, ht: ht };
                        }).sort(function (a, b) { return String(a.date).localeCompare(String(b.date)) || String(a.numdoc).localeCompare(String(b.numdoc)); });
                        renderDocs();
                    })
                    .fail(function () { $('#fgDocs').html('<div class="fg-empty"><i class="fas fa-exclamation-triangle"></i>Erreur lors du chargement des documents.</div>'); });
            }

            var lineIndex = 0;
            function selectedDocs() { return docs.filter(function (x) { return picked[x.key]; }); }

            function rebuildLines() {
                var sel = selectedDocs(), $l = $('#lines'), $in = $('#fgDocInputs');
                $l.empty(); $in.empty(); lineIndex = 0;
                if (!sel.length) { $l.append('<tr><td colspan="7"><div class="fg-empty" style="padding:22px">Aucune ligne : cochez au moins un document.</div></td></tr>'); recalc(); return; }
                var tva = sel[0].tva;
                sel.forEach(function (d) {
                    $in.append('<input type="hidden" name="documents[]" value="' + d.key + '">');
                    $l.append('<tr class="fg-dh"><td colspan="7"><span class="fg-chip ' + (d.type === 'delivery' ? 'bl' : 'ret') + '">' + (d.type === 'delivery' ? 'BL' : 'Retour') + '</span> ' + esc(d.numdoc) + ' <span style="font-weight:400;color:#64748b">· ' + dfr(d.date) + '</span></td></tr>');
                    d.lines.forEach(function (line) {
                        var qty = parseFloat(line.ordered_quantity) || 0, i = lineIndex++;
                        var field = d.type === 'delivery' ? 'delivery_note_id' : 'sales_return_id';
                        $l.append('<tr class="' + (d.type === 'return' ? 'fg-neg' : '') + '">' +
                            '<td><span class="code">' + esc(line.article_code) + '</span><div class="nm">' + esc(line.item_name || '') + '</div>' +
                              '<input type="hidden" name="lines[' + i + '][' + field + ']" value="' + d.id + '"><input type="hidden" name="lines[' + i + '][article_code]" value="' + esc(line.article_code) + '"></td>' +
                            '<td><input type="number" step="any" name="lines[' + i + '][quantity]" class="fg-n qty" value="' + qty + '" required></td>' +
                            '<td><input type="number" step="0.01" min="0" name="lines[' + i + '][unit_price_ht]" class="fg-n pu" value="' + (parseFloat(line.unit_price_ht) || 0) + '" required></td>' +
                            '<td><input type="number" step="0.01" min="0" max="100" name="lines[' + i + '][remise]" class="fg-n remise" value="' + (parseFloat(line.remise) || 0) + '"></td>' +
                            '<td class="tvaCell">' + fmt(tva) + '</td>' +
                            '<td class="total">0,00</td><td class="totalttc">0,00</td></tr>');
                    });
                });
                recalc();
            }

            function recalc() {
                var sel = selectedDocs(), tva = sel.length ? sel[0].tva : 0, ht = 0;
                $('#lines tr').each(function () {
                    var $q = $(this).find('.qty'); if (!$q.length) return;
                    var l = (parseFloat($q.val()) || 0) * (parseFloat($(this).find('.pu').val()) || 0) * (1 - (parseFloat($(this).find('.remise').val()) || 0) / 100);
                    $(this).find('.total').text(fmt(l)); $(this).find('.totalttc').text(fmt(l * (1 + tva / 100)));
                    $(this).find('.tvaCell').text(fmt(tva));
                    ht += l;
                });
                var ttc = ht * (1 + tva / 100);
                $('#grandTotal').text(ht.toFixed(2)); $('#grandTva').text((ttc - ht).toFixed(2)); $('#grandTotalTTC').text(ttc.toFixed(2));
                $('#tvaLbl').text(fmt(tva)); $('#tva_rate').val(tva); $('#tva_display').val(tva.toFixed(2)); $('#sumDocs').text(sel.length);
                var solde = parseFloat($('#customer_id').find(':selected').data('solde'));
                if (sel.length && !isNaN(solde)) $('#soldeNote').show().html('Solde du client : <b>' + fmt(solde) + ' €</b> → <b>' + fmt(solde + ttc) + ' €</b> après validation.'); else $('#soldeNote').hide();
                $('#fgSubmit').prop('disabled', !sel.length);
            }

            $(document).on('change', '.fg-doc', function () {
                var k = $(this).data('k'), d = docs.filter(function (x) { return x.key === k; })[0], sel = selectedDocs();
                if (this.checked && d && sel.length && Math.abs(sel[0].tva - d.tva) > 0.004) {
                    this.checked = false;
                    alert('Ce document a une TVA de ' + d.tva + ' % alors que les documents déjà cochés sont à ' + sel[0].tva + ' %. Une facture ne peut avoir qu\'un seul taux de TVA : facturez-les séparément.');
                    return;
                }
                if (this.checked) picked[k] = true; else delete picked[k];
                rebuildLines();
            });
            $('#lines').on('input', '.qty, .pu, .remise', recalc);

            $('#selectAllDocuments').on('click', function () {
                if (!$('#customer_id').val()) { alert('Veuillez d’abord sélectionner un client.'); return; }
                var list = visibleDocs();
                if (!list.length) { alert('Aucun document disponible' + ($('#date_from').val() || $('#date_to').val() ? ' pour cet intervalle.' : '.')); return; }
                var rates = {}; list.forEach(function (x) { rates[String(x.tva)] = 1; });
                if (Object.keys(rates).length > 1) { alert('Les documents ont des taux de TVA différents (' + Object.keys(rates).join(' % / ') + ' %) : réduisez la période ou cochez-les à la main, un taux à la fois.'); return; }
                list.forEach(function (x) { picked[x.key] = true; });
                renderDocs(); rebuildLines();
            });
            $('#resetFilters').on('click', function () { $('#date_from, #date_to').val(''); picked = {}; renderDocs(); rebuildLines(); });
            $('#date_from, #date_to').on('change', function () {
                // les documents cochés mais masqués par la nouvelle période sont décochés (la facture ne contient que ce qui est visible)
                var vis = {}; visibleDocs().forEach(function (x) { vis[x.key] = 1; });
                Object.keys(picked).forEach(function (k) { if (!vis[k]) delete picked[k]; });
                renderDocs(); rebuildLines();
            });
            $('#customer_id').on('change', loadDocs);
            $('#fgForm').on('submit', function () { setTimeout(function () { $('#fgSubmit').prop('disabled', true); }, 0); });
            $(function () { $('.select2').select2({ width: '100%' }); loadDocs(); });
        })(jQuery);
    </script>
</body>
</html>
