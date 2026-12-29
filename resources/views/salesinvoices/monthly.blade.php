<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Facturation de fin de mois</title>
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
                    <div class="fg-top">
                        <div>
                            <a class="fg-back" href="{{ route('salesinvoices.index') }}"><i class="fas fa-arrow-left"></i> Factures de vente</a>
                            <h1>Facturation de fin de mois</h1>
                            <div class="fg-chips"><span class="fg-chip">1. Choisissez le mois</span><span class="fg-chip">2. Vérifiez l'aperçu</span><span class="fg-chip">3. Générez en un clic</span></div>
                        </div>
                    </div>

                    <div class="fg-panel">
                        <div class="fg-pb">
                            <div class="fg-2" style="grid-template-columns:200px 200px auto;align-items:end">
                                <div><label class="fg-l" for="month">Mois à facturer</label><input type="month" id="month" class="fg-i" value="{{ $defaultMonth }}"></div>
                                <div><label class="fg-l" for="invoice_date">Date des factures</label><input type="date" id="invoice_date" class="fg-i"></div>
                                <div><button type="button" class="fg-btn blue" id="btnPreview" style="width:auto"><i class="fas fa-search"></i> Afficher l'aperçu</button></div>
                            </div>
                            <div class="fg-note" style="margin-bottom:0">Une facture groupée par client reprend tous ses bons de livraison non facturés jusqu'à la fin du mois (retours déduits). Rien n'est créé avant votre clic sur « Générer ».</div>
                        </div>
                    </div>

                    <div id="fgResult"></div>
                    <div id="fgKpis" class="fg-kpis" style="display:none"></div>
                    <div class="fg-panel" id="fgListPanel" style="display:none">
                        <div class="fg-ph"><h2><i class="fas fa-users"></i> Clients à facturer <span class="fg-chip" id="fgCount">0</span></h2>
                            <div class="fg-tools"><button type="button" class="fg-btn ghost" id="btnAll">Tout cocher</button><button type="button" class="fg-btn ghost" id="btnNone">Tout décocher</button></div></div>
                        <div style="overflow-x:auto"><table class="fg-t" id="fgTable"><thead><tr><th style="width:40px"></th><th class="l">Client</th><th>BL</th><th>Retours</th><th>Total HT</th><th>Total TTC</th><th>Solde actuel</th></tr></thead><tbody id="fgBody"></tbody></table></div>
                    </div>
                    <div class="fg-bar" id="fgBar" style="display:none">
                        <div><b id="barN">0</b> client(s) sélectionné(s) · <b id="barTtc">0,00</b> € TTC</div>
                        <button type="button" class="fg-btn pri" id="btnGen"><i class="fas fa-bolt"></i> Générer les factures</button>
                    </div>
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
        (function () {
            var PREVIEW = @json(route('salesinvoices.monthly.preview'));
            var GENERATE = @json(route('salesinvoices.store_monthly'));
            var PRINT = @json(url('/salesinvoices'));
            var TOKEN = @json(csrf_token());
            var data = null, chosen = {};
            function $(i) { return document.getElementById(i); }
            function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
            function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
            function dfr(d) { if (!d) return '—'; var p = String(d).split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : d; }

            function preview() {
                $('fgResult').innerHTML = '';
                $('btnPreview').disabled = true;
                fetch(PREVIEW + '?month=' + encodeURIComponent($('month').value), {headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, credentials: 'same-origin'})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        $('btnPreview').disabled = false;
                        if (!j.ok) { $('fgResult').innerHTML = '<div class="fg-alert bad">' + esc(j.message || 'Mois invalide.') + '</div>'; return; }
                        data = j; chosen = {};
                        $('invoice_date').value = j.invoice_date;
                        j.customers.forEach(function (c) { if (!c.problem) chosen[c.id] = true; });
                        render();
                    })
                    .catch(function () { $('btnPreview').disabled = false; $('fgResult').innerHTML = '<div class="fg-alert bad">Impossible de charger l\'aperçu.</div>'; });
            }

            function render() {
                var cs = data.customers;
                if (!cs.length) {
                    $('fgKpis').style.display = 'none'; $('fgListPanel').style.display = 'none'; $('fgBar').style.display = 'none';
                    $('fgResult').innerHTML = '<div class="fg-panel"><div class="fg-empty"><i class="fas fa-check-circle"></i>Aucun bon de livraison non facturé pour ' + esc(data.label) + '. Tout est à jour.</div></div>';
                    return;
                }
                var ok = cs.filter(function (c) { return !c.problem; }).length;
                $('fgKpis').style.display = '';
                $('fgKpis').innerHTML = '<div class="fg-kpi"><span>Clients à facturer</span><b>' + cs.length + '</b></div><div class="fg-kpi"><span>Prêts à générer</span><b style="color:#15803d">' + ok + '</b></div><div class="fg-kpi"><span>À traiter à part</span><b style="color:' + (cs.length - ok ? '#b45309' : '#64748b') + '">' + (cs.length - ok) + '</b></div><div class="fg-kpi"><span>Total TTC (net des retours)</span><b>' + fmt(data.totals.ttc) + ' €</b></div>';
                $('fgListPanel').style.display = ''; $('fgBar').style.display = '';
                $('fgCount').textContent = cs.length;
                var h = '';
                cs.forEach(function (c) {
                    var dis = !!c.problem;
                    h += '<tr><td><input type="checkbox" class="fg-c fg-cust" data-id="' + c.id + '"' + (chosen[c.id] ? ' checked' : '') + (dis ? ' disabled' : '') + '></td>' +
                         '<td class="l"><b>' + esc(c.name) + '</b> <span class="nm">' + esc(c.code || '') + '</span>' +
                         (c.blocked ? ' <span class="fg-chip bad">Client bloqué</span>' : '') + (c.older ? ' <span class="fg-chip warn">inclut des mois antérieurs</span>' : '') +
                         (dis ? '<div style="color:#b45309;font-size:.8rem">' + esc(c.problem) + '</div>' : '') +
                         ' <button type="button" class="fg-x" data-det="' + c.id + '">détail</button></td>' +
                         '<td>' + c.bl + '</td><td>' + c.ret + '</td><td>' + fmt(c.ht) + ' €</td><td><b>' + fmt(c.ttc) + ' €</b></td><td>' + fmt(c.solde) + ' €</td></tr>' +
                         '<tr id="det' + c.id + '" style="display:none"><td colspan="7" style="padding:0;text-align:left"><div class="fg-docs">' +
                         c.docs.map(function (d) { return '<div><span>' + (d.type === 'delivery' ? 'BL ' : 'Retour ') + esc(d.numdoc) + ' · ' + dfr(d.date) + '</span><span>' + (d.type === 'return' ? '−' : '') + fmt(d.ttc) + ' € TTC</span></div>'; }).join('') +
                         '</div></td></tr>';
                });
                $('fgBody').innerHTML = h;
                updBar();
            }

            function updBar() {
                var n = 0, t = 0;
                if (data) data.customers.forEach(function (c) { if (chosen[c.id]) { n++; t += c.ttc; } });
                $('barN').textContent = n; $('barTtc').textContent = fmt(t); $('btnGen').disabled = !n;
            }

            $('btnPreview').addEventListener('click', preview);
            $('btnAll').addEventListener('click', function () { data.customers.forEach(function (c) { if (!c.problem) chosen[c.id] = true; }); render(); });
            $('btnNone').addEventListener('click', function () { chosen = {}; render(); });
            $('fgBody').addEventListener('change', function (e) { if (e.target.classList.contains('fg-cust')) { var id = e.target.getAttribute('data-id'); if (e.target.checked) chosen[id] = true; else delete chosen[id]; updBar(); } });
            $('fgBody').addEventListener('click', function (e) { var b = e.target.getAttribute && e.target.getAttribute('data-det'); if (b) { var r = $('det' + b); r.style.display = r.style.display === 'none' ? '' : 'none'; } });

            $('btnGen').addEventListener('click', function () {
                var ids = Object.keys(chosen);
                if (!ids.length) return;
                var date = $('invoice_date').value;
                if (!date) { alert('Choisissez la date des factures.'); return; }
                if (!confirm('Générer ' + ids.length + ' facture(s) validée(s) datée(s) du ' + dfr(date) + ' ?\nLes bons de livraison seront marqués facturés et les soldes clients mis à jour.')) return;
                $('btnGen').disabled = true; $('btnGen').innerHTML = '<i class="fas fa-spinner fa-spin"></i> Génération…';
                fetch(GENERATE, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN, 'X-Requested-With': 'XMLHttpRequest'},
                                 body: JSON.stringify({month: $('month').value, invoice_date: date, customers: ids.map(Number)})})
                    .then(function (r) { return r.json(); })
                    .then(function (j) {
                        $('btnGen').innerHTML = '<i class="fas fa-bolt"></i> Générer les factures';
                        var res = j.results || [];
                        var h = '<div class="fg-panel"><div class="fg-ph"><h2>Résultat</h2><span class="fg-chip ok">' + (j.created || 0) + ' créée(s)</span>' + (j.failed ? '<span class="fg-chip bad">' + j.failed + ' en échec</span>' : '') + '</div><div style="overflow-x:auto"><table class="fg-t"><tbody>';
                        res.forEach(function (r) {
                            h += '<tr><td><b>' + esc(r.name) + '</b></td>' + (r.ok ? '<td style="text-align:left">Facture <b>' + esc(r.numdoc) + '</b></td><td>' + fmt(r.total_ttc) + ' € TTC</td><td><a class="fg-btn ghost" target="_blank" href="' + PRINT + '/' + r.id + '/print"><i class="fas fa-print"></i> Imprimer</a></td>'
                                                   : '<td colspan="3" style="text-align:left;color:#b91c1c">' + esc(r.message) + '</td>') + '</tr>';
                        });
                        $('fgResult').innerHTML = h + '</tbody></table></div></div>';
                        if (!res.length && j.message) $('fgResult').innerHTML = '<div class="fg-alert bad">' + esc(j.message) + '</div>';
                        preview_after();
                    })
                    .catch(function () { $('btnGen').disabled = false; $('btnGen').innerHTML = '<i class="fas fa-bolt"></i> Générer les factures'; $('fgResult').innerHTML = '<div class="fg-alert bad">Erreur de communication : vérifiez la liste des factures avant de réessayer.</div>'; });
            });
            function preview_after() {   // rafraîchit la liste sans effacer le résultat
                fetch(PREVIEW + '?month=' + encodeURIComponent($('month').value), {headers: {'Accept': 'application/json'}, credentials: 'same-origin'}).then(function (r) { return r.json(); }).then(function (j) { if (j.ok) { data = j; chosen = {}; render(); } });
            }
        })();
    </script>
</body>
</html>
