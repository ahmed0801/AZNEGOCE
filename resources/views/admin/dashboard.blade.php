<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>NEGOPARTS - Dashboard</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <meta name="csrf-token" content="{{ csrf_token() }}">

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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        body{background:#f4f6fb}
        .dash-hero{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin:.25rem 0 1.25rem}
        .dash-hero h3{margin:0;font-weight:800;letter-spacing:-.3px}
        .dash-hero .sub{color:#6b7280;font-size:.9rem;margin-top:.15rem}
        .dash-hero .sub .dt{text-transform:capitalize}
        .dash-btns{display:flex;flex-wrap:wrap;gap:.6rem}
        .qa{display:flex;align-items:center;gap:.65rem;padding:.45rem .9rem .45rem .5rem;background:#fff;border:1px solid #e6e9f2;border-radius:14px;box-shadow:0 2px 8px rgba(17,24,39,.05);text-decoration:none!important;color:#111827;cursor:pointer;transition:transform .15s,box-shadow .15s,border-color .15s;font-family:inherit;text-align:left}
        .qa:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(17,24,39,.1);border-color:var(--q)}
        .qa .qi{flex:0 0 38px;height:38px;border-radius:11px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.95rem;background:var(--q);box-shadow:0 4px 10px -2px var(--q)}
        .qa .qt{display:flex;flex-direction:column;line-height:1.15}
        .qa .qt b{font-size:.86rem;font-weight:700}
        .qa .qt small{font-size:.72rem;color:#6b7280;font-weight:500;margin-top:2px}
        .qa.q-main{--q:#2563eb;background:linear-gradient(135deg,#2563eb,#1e40af);border-color:transparent;color:#fff}
        .qa.q-main .qi{background:rgba(255,255,255,.2);box-shadow:none}
        .qa.q-main .qt small{color:rgba(255,255,255,.8)}
        .qa.q-orange{--q:#f59e0b}.qa.q-green{--q:#10b981}.qa.q-violet{--q:#8b5cf6}.qa.q-red{--q:#ef4444}
        .qa .pulse{position:relative}
        .qa .pulse::after{content:"";position:absolute;top:-3px;right:-3px;width:11px;height:11px;border-radius:50%;background:#ef4444;border:2px solid #fff;animation:qpulse 1.6s infinite}
        @keyframes qpulse{0%{box-shadow:0 0 0 0 rgba(239,68,68,.55)}70%{box-shadow:0 0 0 8px rgba(239,68,68,0)}100%{box-shadow:0 0 0 0 rgba(239,68,68,0)}}
        @media (max-width:576px){.qa{flex:1 1 100%}}

        /* KPI */
        .kpi{position:relative;background:#fff;border-radius:16px;padding:1rem 1.1rem;box-shadow:0 2px 10px rgba(17,24,39,.06);border:1px solid #eef0f5;display:flex;align-items:center;gap:.9rem;height:100%;transition:transform .15s,box-shadow .15s;text-decoration:none!important;color:inherit}
        a.kpi:hover{transform:translateY(-2px);box-shadow:0 8px 22px rgba(17,24,39,.1)}
        .kpi::before{content:"";position:absolute;left:0;top:14px;bottom:14px;width:4px;border-radius:0 4px 4px 0;background:var(--k)}
        .kpi .k-ico{flex:0 0 48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.15rem;color:var(--k);background:var(--kb)}
        .kpi .k-lab{font-size:.78rem;color:#6b7280;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
        .kpi .k-val{font-size:1.45rem;font-weight:800;color:#111827;line-height:1.2;margin-top:.1rem}
        .kpi .k-val small{font-size:.8rem;font-weight:600;color:#6b7280}
        .kpi.k-blue{--k:#2563eb;--kb:#e8f0ff}.kpi.k-green{--k:#16a34a;--kb:#e6f7ec}.kpi.k-amber{--k:#d97706;--kb:#fff3dc}.kpi.k-violet{--k:#7c3aed;--kb:#f0e9ff}

        /* cartes graphiques / tableaux */
        .card.card-round{border:1px solid #eef0f5;border-radius:16px;box-shadow:0 2px 10px rgba(17,24,39,.06)}
        .card.card-round .card-header{background:transparent;border-bottom:1px solid #f1f3f8;padding:1rem 1.25rem .75rem}
        .card.card-round .card-title{font-weight:700;color:#111827;font-size:1.05rem}
        .card.card-round .card-category{font-size:.8rem;color:#6b7280}
        .card.card-round .btn-label-primary,.card.card-round .btn-label-info,.card.card-round .btn-label-success{border-radius:10px;font-weight:600}
        .table.align-items-center thead th{font-size:.72rem;text-transform:uppercase;letter-spacing:.4px;color:#6b7280;background:#f8fafc;border-bottom:1px solid #eef0f5}
        .table.align-items-center td,.table.align-items-center th{vertical-align:middle;font-size:.84rem}
        .table.align-items-center tbody tr:hover{background:#f8fafc}
        .card-round .badge{border-radius:999px;padding:.35em .7em;font-weight:700;font-size:.7rem}
        @media (max-width:576px){.dash-btns .btn{flex:1 1 45%}}
        /* ── Dashboard v2 ── */
        .dash-refresh{color:#9ca3af;margin-left:4px}.dash-refresh:hover{color:#2563eb}
        .dash-sec{margin-bottom:1.25rem}
        .dash-sec h5{font-weight:800;margin:0 0 .6rem;display:flex;align-items:center;gap:.5rem;font-size:1rem}
        .dash-sec h5 i{color:#f59e0b}.dash-ok{font-size:.78rem;font-weight:700;color:#15803d;background:#dcfce7;border-radius:999px;padding:.15rem .65rem}
        .td-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:.7rem}
        .td{display:flex;align-items:center;gap:.75rem;background:#fff;border:1px solid #e9edf5;border-radius:14px;padding:.7rem .85rem;text-decoration:none!important;color:#111827;transition:transform .15s,box-shadow .15s}
        .td:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(17,24,39,.09)}
        .td .td-ico{flex:0 0 40px;height:40px;border-radius:12px;display:flex;align-items:center;justify-content:center;background:#f1f5f9;color:#94a3b8;font-size:1rem}
        .td .td-txt{display:flex;flex-direction:column;line-height:1.15;min-width:0}
        .td .td-txt b{font-size:1.45rem;font-weight:800}.td .td-txt span{font-size:.78rem;color:#64748b;font-weight:600}.td .td-txt small{font-size:.74rem;color:#92400e;font-weight:700}
        .td.td-off{opacity:.6}.td.td-off .td-txt b{color:#94a3b8}
        .td-amber{border-color:#fcd34d;background:#fffbeb}.td-amber .td-ico{background:#fef3c7;color:#d97706}
        .td-blue{border-color:#bfdbfe;background:#f5f9ff}.td-blue .td-ico{background:#dbeafe;color:#2563eb}
        .td-violet{border-color:#ddd6fe;background:#faf7ff}.td-violet .td-ico{background:#ede9fe;color:#7c3aed}
        .td-red{border-color:#fecaca;background:#fff7f7}.td-red .td-ico{background:#fee2e2;color:#dc2626}
        .td-gray{border-color:#e2e8f0}.td-gray .td-ico{background:#e2e8f0;color:#475569}
        .kpi .k-sub{font-size:.74rem;color:#6b7280;margin-top:2px}
        .dl{display:inline-flex;align-items:center;gap:3px;border-radius:999px;padding:0 7px;font-weight:700;font-size:.72rem}
        .dl.up{background:#dcfce7;color:#166534}.dl.down{background:#fee2e2;color:#991b1b}
        .pills{display:inline-flex;gap:4px;background:#f1f5f9;border-radius:999px;padding:3px}
        .pills a{padding:3px 12px;border-radius:999px;font-size:.78rem;font-weight:700;color:#475569;text-decoration:none}
        .pills a.on{background:#2563eb;color:#fff}
        .debt-top{display:grid;grid-template-columns:1fr 1fr;gap:.6rem;margin-bottom:.9rem}
        .debt-top>div{background:#f8fafc;border-radius:12px;padding:.65rem .8rem}
        .debt-top small{display:block;font-size:.72rem;color:#64748b;font-weight:700;text-transform:uppercase;letter-spacing:.3px}
        .debt-top b{display:block;font-size:1.3rem;font-weight:800;line-height:1.25}.debt-top span{font-size:.76rem;color:#64748b}
        .debt-top .late{background:#fef2f2}.debt-top .late b{color:#dc2626}.debt-top .okk b{color:#16a34a}
        .dash-sub{font-size:.72rem;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.4px;margin:.4rem 0 .35rem}
        .brow{display:grid;grid-template-columns:1fr auto;gap:2px 10px;padding:.45rem 0;border-bottom:1px solid #f1f3f8;text-decoration:none!important;color:inherit}
        .brow:last-child{border-bottom:0}a.brow:hover{background:#f8fafc}
        .brow .bn{font-weight:700;font-size:.85rem;color:#111827;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .brow .bn small{display:block;font-weight:500;font-size:.73rem;color:#64748b;white-space:normal}
        .brow .bv{font-weight:800;font-size:.88rem;text-align:right;white-space:nowrap}
        .brow .bb{grid-column:1/-1;height:5px;border-radius:5px;background:#eef2f7;overflow:hidden}.brow .bb i{display:block;height:100%;border-radius:5px}
        .rrow{display:flex;align-items:center;gap:.7rem;padding:.55rem 0;border-bottom:1px solid #f1f3f8;text-decoration:none!important;color:inherit}
        .rrow:last-child{border-bottom:0}.rrow:hover{background:#f8fafc}
        .rrow .rn{flex:1;min-width:0;display:flex;flex-direction:column;line-height:1.2}.rrow .rn b{font-size:.86rem}.rrow .rn small{font-size:.74rem;color:#64748b;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
        .rrow .rv{font-weight:800;font-size:.86rem;white-space:nowrap}
        .chip{border-radius:999px;padding:.15rem .6rem;font-size:.7rem;font-weight:700;white-space:nowrap}
        .c-gray{background:#eef1f5;color:#475569}.c-green{background:#dcfce7;color:#166534}.c-amber{background:#fef3c7;color:#92400e}.c-red{background:#fee2e2;color:#991b1b}.c-blue{background:#dbeafe;color:#1e40af}
        .td-quiet{margin-top:.7rem;font-size:.8rem;color:#94a3b8}.td-quiet i{color:#22c55e;margin-right:4px}.td-quiet a{color:#64748b;text-decoration:none}.td-quiet a:hover{color:#2563eb;text-decoration:underline}
        .kpi .spark{margin-left:auto;flex:0 0 64px;width:64px;height:22px;opacity:.9}@media (max-width:1399px){.kpi .spark{display:none}}
        .kpi .k-val.neg{color:#dc2626}
        .ag-bar{display:flex;height:12px;border-radius:8px;overflow:hidden;background:#eef2f7;gap:2px;margin-bottom:.45rem}.ag-bar i{display:block;height:100%}
        .ag-leg{display:flex;flex-wrap:wrap;gap:.25rem .9rem;font-size:.74rem;color:#64748b;margin-bottom:.4rem}.ag-leg i{display:inline-block;width:9px;height:9px;border-radius:3px;margin-right:5px}.ag-leg b{color:#111827}
        .dash-empty{padding:1.2rem .5rem;text-align:center;color:#94a3b8;font-size:.85rem}.dash-empty i{color:#22c55e;margin-right:4px}
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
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
@if(Auth::user()->role != 'livreur')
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
 @endif
                <!-- Stock -->
                <li class="nav-item">
                    <a data-bs-toggle="collapse" href="#stock" aria-expanded="false">
                        <i class="fas fa-warehouse"></i><p>Stock</p><span class="caret"></span>
                    </a>
                    <div class="collapse" id="stock">
                        <ul class="nav nav-collapse">
                            @if(Auth::user()->role != 'livreur')
                            <li><a href="/receptions"><span class="sub-item">Réceptions</span></a></li>
                            <li><a href="/articles"><span class="sub-item">Articles</span></a></li>
                            @endif
                            <li><a href="/planification-tournee"><span class="sub-item">Suivi Livraisons</span></a></li>
                        </ul>
                    </div>
                </li>
@if(Auth::user()->role != 'livreur')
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
@endif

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



                         <!-- BOUTON CONSULTER LA TOURNÉE -->
<li class="nav-item me-3">
    <a href="https://tournee.destockpa.fr/planning?site_id={{ config('services.tournee.site_id', 1) }}"
       target="_blank"
       class="btn btn-primary btn-round d-flex align-items-center gap-2 shadow-sm"
       style="font-weight: 600; padding: 8px 18px; font-size: 1rem;">
        <i class="fas fa-truck-loading"></i>
        <span>Suivi Tournée</span>
    </a>
</li>


<li class="nav-item me-2">
    <button type="button"
            class="btn btn-warning btn-round d-flex align-items-center gap-2 shadow-sm"
            style="font-weight:600; padding:8px 16px; font-size:0.95rem;"
            onclick="window.openStockModal()">
        <i class="fas fa-box"></i>
        <span>+ Stock Tournée</span>
    </button>
</li>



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








                        <!-- fin test quick action  -->

<!-- fin test quick action  -->

{{-- Notification BL en retard --}}
@if($lateDeliveriesCount > 0)
<li class="nav-item hidden-caret me-2">
    <a href="{{ route('dashboard.late-deliveries') }}"
       style="position:relative; display:inline-flex; align-items:center; gap:8px;
              background:linear-gradient(135deg, #dc3545, #c82333);
              color:#fff; border-radius:20px; padding:6px 14px 6px 10px;
              text-decoration:none; font-size:0.82rem; font-weight:600;
              box-shadow:0 3px 12px rgba(220,53,69,0.45); transition:all 0.2s;
              white-space:nowrap; max-width:280px;"
       onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(220,53,69,0.55)'"
       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 3px 12px rgba(220,53,69,0.45)'">

        {{-- Icône cloche animée --}}
        <span style="position:relative; flex-shrink:0; width:28px; height:28px;
                     background:rgba(255,255,255,0.2); border-radius:50%;
                     display:flex; align-items:center; justify-content:center;">
            <i class="fas fa-bell" style="font-size:0.85rem; animation:ring 2s ease infinite;"></i>
            <span style="position:absolute; top:-3px; right:-3px; background:#fff; color:#dc3545;
                         border-radius:50%; min-width:16px; height:16px; font-size:0.60rem;
                         font-weight:900; display:flex; align-items:center; justify-content:center;
                         padding:0 2px; line-height:1;">
                {{ $lateDeliveriesCount > 99 ? '99+' : $lateDeliveriesCount }}
            </span>
        </span>

        {{-- Texte --}}
        <span>
            <span style="display:block; font-size:0.75rem; opacity:0.85; line-height:1.1;">⚠️ BL non facturés</span>
            <span style="display:block; font-size:0.88rem; font-weight:700; line-height:1.2;">
                {{ $lateDeliveriesCount }} bon{{ $lateDeliveriesCount > 1 ? 's' : '' }} en retard !
            </span>
        </span>
    </a>
</li>
@endif

<style>
@keyframes ring {
    0%,100% { transform:rotate(0deg); }
    10%,30% { transform:rotate(-20deg); }
    20%,40% { transform:rotate(20deg); }
    50% { transform:rotate(0deg); }
}
</style>










                        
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
                <div class="page-inner">

<!-- debut condition livreur -->
  @if(Auth::user()->role == 'livreur')
            {{-- Interface spéciale pour livreur --}}
            <div class="text-center mt-5">
                <h3 class="fw-bold mb-4">Bienvenue {{ Auth::user()->name }}</h3>
                <p class="mb-5">Choisissez une option pour continuer :</p>

                <div class="row justify-content-center">
                    <div class="col-md-3 mb-3">
                        <a href="/planification-tournee/planning-chauffeur" class="btn btn-primary btn-lg w-100 py-4">
                            🚚 Ma Journée
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="/planification-tournee" class="btn btn-info btn-lg w-100 py-4">
                            🏢 Planning Société
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="/planification-tournee/rapport" class="btn btn-success btn-lg w-100 py-4">
                            📊 Rapport & Historique Scan
                        </a>
                    </div>
                </div>
            </div>


            @else


                    @php
                        $S = $stats;
                        $sales = isset($S['sales']) ? $S['sales'] : [];
                        $debt = isset($S['debt']) ? $S['debt'] : ['n' => 0, 'rest' => 0, 'late_n' => 0, 'late_rest' => 0, 'top' => []];
                        $cash = isset($S['cash']) ? $S['cash'] : ['total' => 0, 'n' => 0, 'modes' => []];
                        $margin = isset($S['margin']) ? $S['margin'] : null;
                        $todo = isset($S['todo']) ? $S['todo'] : [];
                        $period = isset($S['period']) ? $S['period'] : 30;
                        $eur = function ($v) { return number_format((float) $v, 2, ',', ' ') . ' €'; };
                        $spark = function ($vals, $color) {
                            $vals = array_values($vals); $n = count($vals);
                            if ($n < 2) { return ''; }
                            $min = min($vals); $max = max($vals); $rng = ($max - $min) ?: 1; $pts = [];
                            foreach ($vals as $i => $v) { $pts[] = round($i / ($n - 1) * 88 + 1, 1) . ',' . round(28 - (($v - $min) / $rng) * 26, 1); }
                            return '<svg class="spark" viewBox="0 0 90 30" width="90" height="30" aria-hidden="true"><polyline fill="none" stroke="' . $color . '" stroke-width="2" stroke-linejoin="round" stroke-linecap="round" points="' . implode(' ', $pts) . '"/></svg>';
                        };
                        $delta = function ($cur, $prev) {
                            if (!$prev || abs($prev) < 0.005) { return null; }
                            return round((($cur - $prev) / abs($prev)) * 100);
                        };
                        $dn = isset($todo['dn']) ? $todo['dn'] : ['prog' => 0, 'toinv_n' => 0, 'toinv_ttc' => 0];
                        $ord = isset($todo['orders']) ? $todo['orders'] : ['devis' => 0, 'drafts' => 0];
                        $tiles = [
                            ['BL à facturer', $dn['toinv_n'], 'fa-file-invoice-dollar', 'amber', route('delivery_notes.list', ['status' => 'expédié', 'facture_status' => 'non_facture']), $dn['toinv_n'] > 0 ? 'view_sales' : null, $dn['toinv_ttc']],
                            ['BL en cours à valider', $dn['prog'], 'fa-hourglass-half', 'blue', route('delivery_notes.list', ['status' => 'en_cours']), null, null],
                            ['Commandes portail', isset($todo['portal_orders']) ? $todo['portal_orders'] : 0, 'fa-globe', 'violet', route('b2b.orders'), null, null],
                            ['Demandes de devis portail', isset($todo['portal_quotes']) ? $todo['portal_quotes'] : 0, 'fa-comments', 'violet', route('b2b.quotes'), null, null],
                            ['Devis à traiter', $ord['devis'], 'fa-file-alt', 'blue', route('sales.devislist'), null, null],
                            ['Commandes en brouillon', $ord['drafts'], 'fa-shopping-cart', 'gray', route('sales.list', ['status' => 'brouillon']), null, null],
                            ['Factures brouillon', isset($todo['draft_invoices']) ? $todo['draft_invoices'] : 0, 'fa-pen', 'gray', route('salesinvoices.index', ['status' => 'brouillon']), null, null],
                            ['Retours non facturés', isset($todo['returns']) ? $todo['returns'] : 0, 'fa-undo', 'red', route('delivery_notes.salesreturns.list', ['invoiced' => '0']), null, null],
                            ['Avoirs à régler', isset($todo['notes']) ? $todo['notes'] : 0, 'fa-hand-holding-usd', 'red', route('salesnotes.list', ['status' => 'validée', 'paid' => '0']), null, null],
                        ];
                        // les tuiles qui demandent une action passent devant, les tuiles à zéro suivent (ordre d'origine conservé)
                        $tilesOn = []; $tilesOff = [];
                        foreach ($tiles as $t) { if ($t[1] > 0) { $tilesOn[] = $t; } else { $tilesOff[] = $t; } }
                        $nbTodo = count($tilesOn);
                        $tiles = array_merge($tilesOn, $tilesOff);
                    @endphp

                    <div class="dash-hero">
                        <div>
                            <h3>Tableau de bord</h3>
                            <div class="sub"><span class="dt">{{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}</span> · <a href="/customers" class="text-muted">{{ isset($S['new_customers']) ? $S['new_customers'] : 0 }} nouveau{{ (isset($S['new_customers']) && $S['new_customers'] > 1) ? 'x' : '' }} client{{ (isset($S['new_customers']) && $S['new_customers'] > 1) ? 's' : '' }} ce mois</a> · <span title="Les chiffres sont mis à jour toutes les minutes">actualisé à {{ isset($S['generated_at']) ? $S['generated_at'] : '—' }}</span> <a href="{{ route('dashboard', ['p' => $period, 'refresh' => 1]) }}" class="dash-refresh" title="Actualiser maintenant"><i class="fas fa-sync-alt"></i></a></div>
                        </div>
                        <div class="dash-btns">
                            <a href="/sales/delivery/create" class="qa q-main">
                                <span class="qi"><i class="fas fa-plus"></i></span>
                                <span class="qt"><b>Nouvelle commande</b><small>Créer une commande / un BL</small></span>
                            </a>
                            <a href="{{ route('analytics') }}" class="qa q-orange">
                                <span class="qi"><i class="fas fa-chart-line"></i></span>
                                <span class="qt"><b>Analytics</b><small>Performances et statistiques</small></span>
                            </a>
                            <a href="/salesinvoices" class="qa q-green">
                                <span class="qi"><i class="fas fa-file-invoice-dollar"></i></span>
                                <span class="qt"><b>Factures ventes</b><small>Consulter et suivre</small></span>
                            </a>
                            <a href="/delivery_notes/list" class="qa q-violet">
                                <span class="qi"><i class="fas fa-truck"></i></span>
                                <span class="qt"><b>Bons de livraison</b><small>Livraisons et retours</small></span>
                            </a>
                            <button type="button" class="qa q-red" data-bs-toggle="modal" data-bs-target="#helpRetourAvoirModal">
                                <span class="qi"><i class="fas fa-question"></i></span>
                                <span class="qt"><b>Retour ou avoir ?</b><small>Quel document choisir</small></span>
                            </button>
                        </div>
                    </div>

                    {{-- ═══ À FAIRE MAINTENANT ═══ --}}
                    <div class="dash-sec">
                        <h5><i class="fas fa-bolt"></i> À faire maintenant
                            @if($nbTodo === 0)<span class="dash-ok"><i class="fas fa-check-circle"></i> Tout est à jour</span>@endif
                        </h5>
                        <div class="td-grid">
                            @foreach($tilesOn as $t)
                                <a href="{{ $t[4] }}" class="td td-on td-{{ $t[3] }}">
                                    <span class="td-ico"><i class="fas {{ $t[2] }}"></i></span>
                                    <span class="td-txt">
                                        <b>{{ number_format($t[1], 0, ',', ' ') }}</b>
                                        <span>{{ $t[0] }}</span>
                                        @if($t[5] && $t[1] > 0) @can('view_sales') <small>{{ $eur($t[6]) }}</small> @endcan @endif
                                    </span>
                                </a>
                            @endforeach
                        </div>
                        @if(count($tilesOff) && count($tilesOn))
                            <div class="td-quiet"><i class="fas fa-check-circle"></i> Rien à faire pour : @foreach($tilesOff as $t)<a href="{{ $t[4] }}">{{ $t[0] }}</a>@if(!$loop->last) · @endif @endforeach</div>
                        @endif
                    </div>

                    {{-- ═══ CHIFFRES DU JOUR / DU MOIS ═══ --}}
                    @can('view_sales')
                    @php
                        $dToday = $delta(isset($sales['today']) ? $sales['today'] : 0, isset($sales['yesterday']) ? $sales['yesterday'] : 0);
                        $dMonth = $delta(isset($sales['month']) ? $sales['month'] : 0, isset($sales['prev_month']) ? $sales['prev_month'] : 0);
                    @endphp
                    <div class="row g-3">
                        <div class="col-sm-6 col-xl-3">
                            <div class="kpi k-blue">
                                <div class="k-ico"><i class="fas fa-sun"></i></div>
                                <div>
                                    <div class="k-lab">CA livré aujourd’hui</div>
                                    <div class="k-val">{{ number_format(isset($sales['today']) ? $sales['today'] : 0, 2, ',', ' ') }} <small>€</small></div>
                                    <div class="k-sub">@if($dToday !== null)<span class="dl {{ $dToday >= 0 ? 'up' : 'down' }}"><i class="fas fa-arrow-{{ $dToday >= 0 ? 'up' : 'down' }}"></i> {{ abs($dToday) }} %</span> vs hier ({{ $eur(isset($sales['yesterday']) ? $sales['yesterday'] : 0) }})@else hier : {{ $eur(isset($sales['yesterday']) ? $sales['yesterday'] : 0) }}@endif</div>
                                </div>
                                {!! $spark(array_slice(isset($sales['cur']) ? $sales['cur'] : [], -14), '#2563eb') !!}
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="kpi k-green">
                                <div class="k-ico"><i class="fas fa-calendar-alt"></i></div>
                                <div>
                                    <div class="k-lab">CA livré ce mois</div>
                                    <div class="k-val">{{ number_format(isset($sales['month']) ? $sales['month'] : 0, 2, ',', ' ') }} <small>€</small></div>
                                    <div class="k-sub">@if($dMonth !== null)<span class="dl {{ $dMonth >= 0 ? 'up' : 'down' }}"><i class="fas fa-arrow-{{ $dMonth >= 0 ? 'up' : 'down' }}"></i> {{ abs($dMonth) }} %</span> vs mois dernier à la même date @else mois dernier : {{ $eur(isset($sales['prev_month']) ? $sales['prev_month'] : 0) }}@endif</div>
                                </div>
                                {!! $spark(isset($sales['cur']) ? $sales['cur'] : [], '#16a34a') !!}
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <div class="kpi k-violet">
                                <div class="k-ico"><i class="fas fa-percentage"></i></div>
                                <div>
                                    <div class="k-lab">Marge du mois</div>
                                    @if($margin)
                                        <div class="k-val {{ $margin['amount'] < 0 ? 'neg' : '' }}">{{ number_format($margin['amount'], 2, ',', ' ') }} <small>€</small></div>
                                        <div class="k-sub">@if($margin['rate'] !== null)taux de marge <b class="{{ $margin['rate'] < 0 ? 'text-danger' : '' }}">{{ number_format($margin['rate'], 1, ',', ' ') }} %</b> · @endif lignes avec prix d’achat</div>
                                    @else
                                        <div class="k-val"><small>—</small></div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6 col-xl-3">
                            <a href="{{ route('payments.index') }}" class="kpi k-amber">
                                <div class="k-ico"><i class="fas fa-money-bill-wave"></i></div>
                                <div>
                                    <div class="k-lab">Encaissé aujourd’hui</div>
                                    <div class="k-val">{{ number_format($cash['total'], 2, ',', ' ') }} <small>€</small></div>
                                    <div class="k-sub">
                                        @if(count($cash['modes']))
                                            @foreach(array_slice($cash['modes'], 0, 3) as $m){{ $m['mode'] }} {{ number_format($m['total'], 0, ',', ' ') }} €@if(!$loop->last) · @endif @endforeach
                                        @else aucun encaissement @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>

                    {{-- ═══ ARGENT À RÉCUPÉRER + GRAPHIQUE ═══ --}}
                    <div class="row g-3 mt-1">
                        <div class="col-lg-5">
                            <div class="card card-round h-100">
                                <div class="card-header">
                                    <div class="card-head-row">
                                        <div class="card-title">Argent à récupérer</div>
                                        <div class="card-tools"><a href="{{ route('salesinvoices.index', ['status' => 'validée', 'paid' => '0']) }}" class="btn btn-label-primary btn-round btn-sm">Voir les factures</a></div>
                                    </div>
                                    <div class="card-category">Factures validées non soldées</div>
                                </div>
                                <div class="card-body pt-2">
                                    <div class="debt-top">
                                        <div><small>Reste à encaisser</small><b>{{ $eur($debt['rest']) }}</b><span>{{ $debt['n'] }} facture{{ $debt['n'] > 1 ? 's' : '' }}</span></div>
                                        <div class="{{ $debt['late_n'] > 0 ? 'late' : 'okk' }}"><small>Dont en retard</small><b>{{ $eur($debt['late_rest']) }}</b><span>{{ $debt['late_n'] }} facture{{ $debt['late_n'] > 1 ? 's' : '' }}</span></div>
                                    </div>
                                    @php $ag = isset($S['aging']) ? $S['aging'] : null; $agTot = $ag ? array_sum($ag) : 0; @endphp
                                    @if($ag && $agTot > 0.01)
                                        @php
                                            $agSeg = [['b0', 'Pas encore échu', '#22c55e'], ['b30', '1 à 30 j', '#f59e0b'], ['b60', '31 à 60 j', '#f97316'], ['b90', '61 à 90 j', '#ef4444'], ['b90p', 'Plus de 90 j', '#991b1b']];
                                        @endphp
                                        <div class="dash-sub">Ancienneté des créances</div>
                                        <div class="ag-bar">
                                            @foreach($agSeg as $g) @if($ag[$g[0]] > 0.01)<i style="width:{{ round($ag[$g[0]] / $agTot * 100, 2) }}%;background:{{ $g[2] }}" title="{{ $g[1] }} : {{ $eur($ag[$g[0]]) }}"></i>@endif @endforeach
                                        </div>
                                        <div class="ag-leg">
                                            @foreach($agSeg as $g) @if($ag[$g[0]] > 0.01)<span><i style="background:{{ $g[2] }}"></i>{{ $g[1] }} <b>{{ $eur($ag[$g[0]]) }}</b></span>@endif @endforeach
                                        </div>
                                    @endif
                                    @if(count($debt['top']))
                                        <div class="dash-sub">Plus gros débiteurs</div>
                                        @php $maxDebt = max(1, $debt['top'][0]['rest']); @endphp
                                        @foreach($debt['top'] as $d)
                                            <a class="brow" href="{{ route('salesinvoices.index', ['customer_id' => $d['id'], 'status' => 'validée', 'paid' => '0']) }}" title="Voir les factures de ce client">
                                                <span class="bn">{{ $d['name'] }}<small>{{ $d['n'] }} facture{{ $d['n'] > 1 ? 's' : '' }}@if($d['late'] > 0) · <span class="text-danger">{{ $eur($d['late']) }} en retard</span>@endif</small></span>
                                                <span class="bv">{{ $eur($d['rest']) }}</span>
                                                <span class="bb"><i style="width:{{ round($d['rest'] / $maxDebt * 100) }}%;background:{{ $d['late'] > 0 ? '#ef4444' : '#f59e0b' }}"></i></span>
                                            </a>
                                        @endforeach
                                    @else
                                        <div class="dash-empty"><i class="fas fa-check-circle"></i> Aucune facture en attente de règlement.</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-7">
                            <div class="card card-round h-100">
                                <div class="card-header">
                                    <div class="card-head-row">
                                        <div class="card-title">Chiffre d’affaires livré</div>
                                        <div class="card-tools">
                                            <span class="pills">
                                                @foreach([7 => '7 j', 30 => '30 j', 90 => '90 j'] as $pv => $pl)<a href="{{ route('dashboard', ['p' => $pv]) }}" class="{{ $period === $pv ? 'on' : '' }}">{{ $pl }}</a>@endforeach
                                            </span>
                                        </div>
                                    </div>
                                    <div class="card-category">
                                        {{ $period }} derniers jours : <b>{{ $eur(isset($sales['cur_total']) ? $sales['cur_total'] : 0) }}</b>
                                        @php $dc = $delta(isset($sales['cur_total']) ? $sales['cur_total'] : 0, isset($sales['prev_total']) ? $sales['prev_total'] : 0); @endphp
                                        @if($dc !== null)<span class="dl {{ $dc >= 0 ? 'up' : 'down' }}"><i class="fas fa-arrow-{{ $dc >= 0 ? 'up' : 'down' }}"></i> {{ abs($dc) }} %</span> vs les {{ $period }} jours d’avant @endif
                                        · BL expédiés et en cours, moins les retours
                                    </div>
                                </div>
                                <div class="card-body"><div style="position:relative;height:420px"><canvas id="chartCa"></canvas></div></div>
                            </div>
                        </div>
                    </div>
                    @endcan

                    {{-- ═══ TOPS SUR LA PÉRIODE ═══ --}}
                    <div class="row g-3 mt-1">
                        <div class="col-lg-6">
                            <div class="card card-round h-100">
                                <div class="card-header"><div class="card-title">Articles les plus vendus</div><div class="card-category">{{ $period }} derniers jours · en quantité</div></div>
                                <div class="card-body pt-2">
                                    @php $topA = isset($S['top_articles']) ? $S['top_articles'] : []; $maxA = count($topA) ? max(1, $topA[0]['qty']) : 1; @endphp
                                    @forelse($topA as $a)
                                        <div class="brow">
                                            <span class="bn">{{ $a['name'] ?: $a['code'] }}<small>{{ $a['code'] }}</small></span>
                                            <span class="bv">{{ rtrim(rtrim(number_format($a['qty'], 2, ',', ' '), '0'), ',') }}</span>
                                            <span class="bb"><i style="width:{{ round($a['qty'] / $maxA * 100) }}%;background:#2563eb"></i></span>
                                        </div>
                                    @empty
                                        <div class="dash-empty">Aucune vente sur la période.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        @can('view_sales')
                        <div class="col-lg-6">
                            <div class="card card-round h-100">
                                <div class="card-header"><div class="card-title">Meilleurs clients</div><div class="card-category">{{ $period }} derniers jours · en chiffre d’affaires livré</div></div>
                                <div class="card-body pt-2">
                                    @php $topC = isset($S['top_clients']) ? $S['top_clients'] : []; $maxC = count($topC) ? max(1, $topC[0]['total']) : 1; @endphp
                                    @forelse($topC as $c)
                                        <div class="brow">
                                            <span class="bn">{{ $c['name'] }}<small>{{ $c['n'] }} BL</small></span>
                                            <span class="bv">{{ $eur($c['total']) }}</span>
                                            <span class="bb"><i style="width:{{ round($c['total'] / $maxC * 100) }}%;background:#16a34a"></i></span>
                                        </div>
                                    @empty
                                        <div class="dash-empty">Aucune vente sur la période.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        @endcan
                    </div>

                    {{-- ═══ ACTIVITÉ RÉCENTE ═══ --}}
                    <div class="row g-3 mt-1 mb-4">
                        <div class="col-lg-6">
                            <div class="card card-round h-100">
                                <div class="card-header"><div class="card-head-row"><div class="card-title">Dernières factures</div><div class="card-tools"><a href="/salesinvoices" class="btn btn-label-primary btn-round btn-sm">Tout voir</a></div></div></div>
                                <div class="card-body pt-1">
                                    @forelse((isset($S['recent_invoices']) ? $S['recent_invoices'] : []) as $r)
                                        <a class="rrow" href="{{ route('salesinvoices.index', ['numdoc' => $r['numdoc']]) }}">
                                            <span class="rn"><b>{{ $r['numdoc'] }}</b><small>{{ $r['customer'] ?: 'N/A' }} · {{ \Carbon\Carbon::parse($r['created_at'])->format('d/m H:i') }}</small></span>
                                            @if($r['status'] === 'brouillon')<span class="chip c-gray">Brouillon</span>@elseif($r['paid'])<span class="chip c-green">Payée</span>@else<span class="chip c-amber">À encaisser</span>@endif
                                            @can('view_sales')<span class="rv">{{ $eur($r['total_ttc']) }}</span>@endcan
                                        </a>
                                    @empty
                                        <div class="dash-empty">Aucune facture.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card card-round h-100">
                                <div class="card-header"><div class="card-head-row"><div class="card-title">Derniers bons de livraison</div><div class="card-tools"><a href="/delivery_notes/list" class="btn btn-label-primary btn-round btn-sm">Tout voir</a></div></div></div>
                                <div class="card-body pt-1">
                                    @forelse((isset($S['recent_bl']) ? $S['recent_bl'] : []) as $r)
                                        <a class="rrow" href="{{ route('delivery_notes.list', ['search_bl' => $r['numdoc']]) }}">
                                            <span class="rn"><b>{{ $r['numdoc'] }}</b><small>{{ $r['customer'] ?: 'N/A' }} · {{ \Carbon\Carbon::parse($r['created_at'])->format('d/m H:i') }}</small></span>
                                            @if(strtolower($r['status']) === 'en_cours')<span class="chip c-amber">En cours</span>@elseif(strtolower($r['status']) === 'annulé')<span class="chip c-red">Annulé</span>@elseif($r['invoiced'])<span class="chip c-green">Facturé</span>@else<span class="chip c-blue">À facturer</span>@endif
                                            @can('view_sales')<span class="rv">{{ $eur($r['total_ttc']) }}</span>@endcan
                                        </a>
                                    @empty
                                        <div class="dash-empty">Aucun bon de livraison.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
<!-- fin condition livreur -->

                </div>
            </div>

            <footer class="footer">
                <div class="container-fluid d-flex justify-content-between">
                    <div class="copyright">
                        © DESTOCK PA. All Rights Reserved.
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
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.select3').select2({
                placeholder: "-- Sélectionner une option --",
                allowClear: true,
                width: '100%',
                dropdownAutoWidth: true,
                theme: "classic"
            });

            // Initialize DataTables for transaction history
            $('table').DataTable({
                "paging": false,
                "searching": false,
                "info": false,
                "ordering": true
            });

            // Chiffre d'affaires : période en cours (trait plein) contre la période précédente (pointillés)
            // (Chart.js 2.7 : options en syntaxe v2)
            var cv = document.getElementById('chartCa');
            if (cv && window.Chart) {
                var eurFmt = function (v) { return Number(v).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €'; };
                new Chart(cv, {
                    type: 'line',
                    data: {
                        labels: {!! json_encode(isset($stats['sales']['labels']) ? $stats['sales']['labels'] : []) !!},
                        datasets: [
                            { label: 'Période en cours', data: {!! json_encode(isset($stats['sales']['cur']) ? $stats['sales']['cur'] : []) !!}, borderColor: '#2563eb', backgroundColor: 'rgba(37,99,235,.10)', borderWidth: 2, fill: true, lineTension: .35, pointRadius: 2 },
                            { label: 'Période précédente', data: {!! json_encode(isset($stats['sales']['prev']) ? $stats['sales']['prev'] : []) !!}, borderColor: '#94a3b8', borderWidth: 2, borderDash: [6, 5], fill: false, lineTension: .35, pointRadius: 0 }
                        ]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        legend: { position: 'top' },
                        tooltips: { mode: 'index', intersect: false, callbacks: { label: function (item, data) { return data.datasets[item.datasetIndex].label + ' : ' + eurFmt(item.yLabel); } } },
                        scales: {
                            xAxes: [{ gridLines: { display: false }, ticks: { maxTicksLimit: 10 } }],
                            yAxes: [{ ticks: { beginAtZero: true, callback: function (v) { return Number(v).toLocaleString('fr-FR') + ' €'; } } }]
                        }
                    }
                });
            }
        });
    </script>










<!-- Modal Aide Retour vs Avoir -->
<div class="modal fade" id="helpRetourAvoirModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="helpModalLabel">
                    <i class="fas fa-info-circle me-2"></i>
                    Retour Vente ou Avoir Vente ? Comment choisir ?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body" style="font-size: 1.05rem; line-height: 1.6;">
                <div class="alert alert-info mb-4">
                    <strong>Objectif :</strong> Éviter les erreurs en comptabilité et gagner du temps !
                </div>

                <h6 class="fw-bold text-primary mt-4">1. Quand faire un <span class="text-danger">RETOUR</span> ?</h6>
                <ul>
                    <li>Uniquement pour un <strong>bon de livraison (BL) NON FACTURÉ</strong></li>
                    <li>Le retour <strong>ne touche PAS la comptabilité</strong></li>
                    <li>Il sert à corriger / annuler une livraison qui n'a pas encore été facturée</li>
                </ul>

                <p class="mt-3"><strong>Comment faire ?</strong></p>
                <ol class="ps-4">
                    <li>Aller dans <strong>Ventes → Bons de Livraison</strong></li>
                    <li>Chercher le BL concerné</li>
                    <li>Cliquer sur les <strong>parametres (<i class="fas fa-cog"></i>)</strong> ou le menu Paramètres du BL</li>
                    <li>Choisir <strong>Créer un retour</strong> (Retour total ou partiel)</li>
                </ol>

                <hr class="my-4">

                <h6 class="fw-bold text-primary mt-4">2. Quand faire un <span class="text-danger">AVOIR</span> ?</h6>
                <ul>
                    <li>Quand il s'agit d'une <strong>facture de vente déjà validée</strong> (comptabilisée)</li>
                    <li>L’avoir permet d’avoir un impact en <strong>comptabilité</strong></li>
                </ul>

                <p class="mt-3"><strong>Comment faire ?</strong></p>
                <ol class="ps-4">
                    <li>Aller dans <strong>Ventes → Avoirs → Nouvel Avoir</strong></li>
                    <li>Sélectionner le client</li>
                    <li>Choisir le type d’avoir parmi les 3 possibilités :</li>
                    <ul class="list-unstyled ps-4 mt-2">
                        <li>→ Avoir à partir d’un <strong>retour non facturé</strong></li>
                        <li>→ Avoir à partir d’une <strong>facture vente validée</strong></li>
                        <li>→ Avoir <strong>libre</strong> (saisie manuelle)</li>
                    </ul>
                </ol>

                <div class="alert alert-warning mt-4 mb-2">
                    <strong>Résumé rapide à retenir :</strong><br>
                    BL non facturé → <strong>Retour</strong> (pas de compta)<br>
                    Facture déjà validée → <strong>Avoir</strong> (impact comptable)
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>














{{-- ════ MODAL COMMANDE STOCK TOURNÉE ════ --}}
<div class="modal fade" id="stockTourneeModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
            <div class="modal-header text-white" style="background:linear-gradient(135deg,#d97706,#b45309);">
                <h5 class="modal-title mb-0" style="font-size:0.95rem;">
                    <i class="fas fa-box me-2"></i> Commande Stock — Ajouter à la tournée
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">

                    {{-- Article via Select2 AJAX --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-search me-1 text-warning"></i> Article <span class="text-danger">*</span>
                        </label>
                        <select id="st-article" class="form-control form-control-sm" style="width:100%;" required>
                            <option value="">Taper la référence ou désignation...</option>
                        </select>
                        <input type="hidden" id="st-article-code" value="">
                        <input type="hidden" id="st-article-name" value="">
                    </div>

                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Quantité</label>
                        <input type="number" id="st-quantity" class="form-control form-control-sm" min="1" value="1">
                    </div>

                    {{-- Fournisseur --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-industry me-1 text-warning"></i> Fournisseur <span class="text-danger">*</span>
                        </label>
                        <select id="st-supplier" class="form-control form-control-sm" required style="width:100%;">
                            <option value="">-- Choisir le fournisseur --</option>
                            @foreach(\App\Models\Supplier::where('has_b2b', true)->orderBy('name')->get() as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }}@if($supplier->city) — {{ $supplier->city }}@endif</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Chauffeur + Date --}}
                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-user me-1 text-info"></i> Chauffeur <small class="text-muted">(optionnel)</small>
                        </label>
                        <select id="st-chauffeur" class="form-control form-control-sm">
                            <option value="" selected>⏳ À affecter</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-calendar me-1 text-danger"></i> Date <span class="text-danger">*</span>
                        </label>
                        <input type="date" id="st-date" class="form-control form-control-sm"
                               value="{{ today()->format('Y-m-d') }}" required
                               onchange="window.loadCreneauxStock(this.value)">
                    </div>

                    {{-- Créneaux --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                            <i class="fas fa-clock me-1 text-success"></i> Créneau <span class="text-danger">*</span>
                        </label>
                        <div id="st-slot-loading" class="text-muted" style="font-size:0.8rem;">
                            <i class="fas fa-spinner fa-spin me-1"></i> Chargement...
                        </div>
                        <div id="st-slot-closed" class="alert alert-danger py-2 px-3" style="display:none;font-size:0.82rem;">
                            <i class="fas fa-ban me-1"></i> <strong id="st-slot-closed-msg"></strong>
                        </div>
                        <div id="st-slot-options" class="d-flex flex-wrap gap-2 mt-1" style="display:none;"></div>
                        <div id="st-slot-warning" class="alert alert-warning py-1 px-2 mt-2" style="display:none;font-size:0.75rem;">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            <strong>Créneau modifié</strong> — vous prenez la responsabilité.
                        </div>
                    </div>

                    {{-- Note --}}
                    <div class="col-12">
                        <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Note (optionnel)</label>
                        <textarea id="st-notes" class="form-control form-control-sm" rows="2"
                                  placeholder="Ex: commande urgente..."></textarea>
                        <button type="button"
                                onclick="document.getElementById('st-notes').value='&#128682; Livraison directe au client'; this.style.background='#dcfce7'; this.style.color='#166534'; this.innerHTML='&#10003; Noté';"
                                style="background:#ede9fe;border:1px solid #a78bfa;color:#6f42c1;border-radius:6px;
                                       padding:3px 10px;font-size:0.72rem;font-weight:600;cursor:pointer;margin-top:4px;">
                            &#128682; Livraison directe au client
                        </button>
                    </div>

                </div>
                <div id="st-error" class="alert alert-danger mt-2 py-2" style="display:none;font-size:0.82rem;"></div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" data-bs-dismiss="modal">Annuler</button>
                <button type="button" id="st-submit" class="btn btn-warning btn-sm px-4 fw-bold">
                    <i class="fas fa-box me-1"></i> Ajouter à la tournée
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    var autoSlotStock = null;

    // ── Ouvrir le modal ──────────────────────────────────────
    window.openStockModal = function() {
        document.getElementById('st-article-code').value = '';
        document.getElementById('st-article-name').value = '';
        document.getElementById('st-quantity').value     = '1';
        document.getElementById('st-notes').value        = '';
        document.getElementById('st-error').style.display = 'none';
        document.getElementById('st-date').value         = '{{ today()->format("Y-m-d") }}';

        // Init Select2 article
        if ($('#st-article').hasClass('select2-hidden-accessible')) {
            $('#st-article').select2('destroy');
        }
        $('#st-article').val(null).trigger('change');

        // Init Select2 fournisseur
        if ($('#st-supplier').hasClass('select2-hidden-accessible')) {
            $('#st-supplier').select2('destroy');
        }

        window.loadCreneauxStock(document.getElementById('st-date').value);
        loadChauffeursSt();

        $('#stockTourneeModal').modal('show');

        setTimeout(function() {
            // Select2 Article AJAX
            
            $('#st-article').select2({
    width: '100%',
    placeholder: 'Taper la référence ou désignation...',
    minimumInputLength: 2,
    dropdownParent: $('#stockTourneeModal'),
    language: { inputTooShort: function() { return 'Tapez au moins 2 caractères'; } },
    ajax: {
        url: '{{ route("items.searchforstock") }}',
        dataType: 'json',
        delay: 300,
        data: function(params) { return { term: params.term }; },
        processResults: function(data, params) {
            if (!data.length) {
                return {
                    results: [{
                        id: params.term,
                        text: params.term,
                        manual: true
                    }]
                };
            }
            return { results: data };
        }
    },
    templateResult: function(item) {
        if (!item.id) return item.text;
        if (item.manual) {
            return $(
                '<div style="border:2px dashed #f59e0b;border-radius:8px;padding:8px 12px;background:#fffbeb;">' +
                '  <div style="color:#92400e;font-size:0.7rem;font-weight:700;text-transform:uppercase;letter-spacing:0.5px;">' +
                '    ⚠️ Article inexistant dans la base' +
                '  </div>' +
                '  <div style="margin-top:4px;display:flex;align-items:center;gap:8px;">' +
                '    <span style="background:#f59e0b;color:white;border-radius:6px;padding:3px 10px;font-weight:700;font-size:0.85rem;font-family:monospace;">' + item.id + '</span>' +
                '    <span style="color:#78350f;font-size:0.78rem;">Cliquer pour utiliser comme référence manuelle</span>' +
                '  </div>' +
                '</div>'
            );
        }
        return item.text;
    },
    templateSelection: function(item) {
        if (item.manual) return '✏️ Manuel : ' + item.id;
        return item.text || item.id;
    }
});

$('#st-article').on('select2:select', function(e) {
    var data = e.params.data;
    document.getElementById('st-article-code').value = data.id;
    if (data.manual) {
        document.getElementById('st-article-name').value = data.id;
    } else {
        document.getElementById('st-article-name').value = data.text.split(' - ')[1] || data.text;
    }
});



            $('#st-article').on('select2:select', function(e) {
                var data = e.params.data;
                document.getElementById('st-article-code').value = data.id;
                document.getElementById('st-article-name').value = data.text.split(' - ')[1] || data.text;
            });

            // Select2 Fournisseur
            $('#st-supplier').select2({
                width: '100%',
                placeholder: 'Rechercher un fournisseur...',
                allowClear: true,
                dropdownParent: $('#stockTourneeModal'),
                language: { noResults: function() { return 'Aucun fournisseur trouvé'; } }
            });

        }, 350);
    };

    // ── Charger les chauffeurs ──────────────────────────────
    function loadChauffeursSt() {
        fetch('{{ route("tournee.chauffeurs") }}')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var sel = document.getElementById('st-chauffeur');
                sel.innerHTML = '<option value="">⏳ À affecter</option>';
                data.forEach(function(c) {
                    sel.innerHTML += '<option value="' + c.id + '">' + c.name + '</option>';
                });
            });
    }

    // ── Charger les créneaux (globale) ──────────────────────
    window.loadCreneauxStock = function(date) {
        var url     = '/tournee/parametres' + (date ? '?date=' + date : '');
        var loading = document.getElementById('st-slot-loading');
        var closed  = document.getElementById('st-slot-closed');
        var options = document.getElementById('st-slot-options');
        var submit  = document.getElementById('st-submit');

        loading.style.display = 'block';
        closed.style.display  = 'none';
        options.style.display = 'none';
        submit.disabled       = false;

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                loading.style.display = 'none';

                if (data.pour_demain) {
                    document.getElementById('st-date').value = data.date;
                    window.loadCreneauxStock(data.date);
                    return;
                }

                if (!data.is_open) {
                    closed.style.display = 'block';
                    document.getElementById('st-slot-closed-msg').textContent = data.message || 'Fermé ce jour';
                    submit.disabled = true;
                    return;
                }

                var creneaux = (data.creneaux_dispo && data.creneaux_dispo.length)
                    ? data.creneaux_dispo : data.creneaux;

                if (!creneaux || !creneaux.length) {
                    closed.style.display = 'block';
                    document.getElementById('st-slot-closed-msg').textContent = 'Plus de créneau disponible';
                    submit.disabled = true;
                    return;
                }

                autoSlotStock      = data.creneau_suggere;
                options.innerHTML  = '';
                var icons = { '9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇' };

                creneaux.forEach(function(c, i) {
                    var isDefault = (c.label === autoSlotStock);
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML =
                        '<input class="form-check-input" type="radio" name="st-slot" id="st-slot-' + i + '" value="' + c.label + '"' + (isDefault ? ' checked' : '') + '>' +
                        '<label class="form-check-label" for="st-slot-' + i + '" style="font-size:0.82rem;">' +
                        (icons[c.label] || '🕐') + ' ' + c.label +
                        (isDefault ? ' <span class="badge bg-success ms-1" style="font-size:0.6rem;">Suggéré</span>' : '') +
                        '</label>';
                    options.appendChild(div);
                });

                options.style.display   = 'flex';
                options.style.flexWrap  = 'wrap';
                options.style.gap       = '8px';
            })
            .catch(function() {
                loading.style.display = 'none';
                options.style.display = 'flex';
                [{label:'9h-11h'},{label:'11h-12h'},{label:'13h-14h'},{label:'15h-16h'},{label:'17h-18h'}].forEach(function(c,i) {
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = '<input class="form-check-input" type="radio" name="st-slot" id="st-slot-' + i + '" value="' + c.label + '"' + (i===0?' checked':'') + '>' +
                        '<label class="form-check-label" for="st-slot-' + i + '" style="font-size:0.82rem;">' + c.label + '</label>';
                    options.appendChild(div);
                });
            });
    };

    // ── Détecter changement manuel créneau ──────────────────
    document.addEventListener('change', function(e) {
        if (e.target && e.target.name === 'st-slot') {
            var warning = document.getElementById('st-slot-warning');
            warning.style.display = (e.target.value !== autoSlotStock) ? 'block' : 'none';
        }
    });

    // ── Soumettre ───────────────────────────────────────────
    document.getElementById('st-submit').addEventListener('click', function() {
        var articleCode = document.getElementById('st-article-code').value.trim();
        var articleName = document.getElementById('st-article-name').value.trim() || articleCode;
        var supplierId  = document.getElementById('st-supplier').value;
        var chauffeurId = document.getElementById('st-chauffeur').value;
        var date        = document.getElementById('st-date').value;
        var slotEl      = document.querySelector('input[name="st-slot"]:checked');
        var slot        = slotEl ? slotEl.value : null;
        var errorDiv    = document.getElementById('st-error');

        errorDiv.style.display = 'none';
        if (!articleCode) { errorDiv.textContent = 'Choisir un article.';        errorDiv.style.display = 'block'; return; }
        if (!supplierId)  { errorDiv.textContent = 'Choisir un fournisseur.';    errorDiv.style.display = 'block'; return; }
        if (!slot)        { errorDiv.textContent = 'Choisir un créneau.';        errorDiv.style.display = 'block'; return; }

        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Envoi...';

        var csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        fetch('{{ route("tournee.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                invoice_id:      null,
                invoice_line_id: null,
                article_code:    articleCode,
                article_name:    articleName,
                quantity:        document.getElementById('st-quantity').value,
                supplier_id:     supplierId,
                chauffeur_id:    (chauffeurId && chauffeurId !== '') ? chauffeurId : null,
                date_tournee:    date,
                slot:            slot,
                slot_modified:   (slot !== autoSlotStock),
                notes:           document.getElementById('st-notes').value,
                source_type:     'commande_stock',
            })
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.success) {
                $('#stockTourneeModal').modal('hide');
                var toast = document.createElement('div');
                toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;';
                toast.innerHTML = '<div class="alert alert-success shadow-lg d-flex align-items-center mb-0" style="border-radius:8px;">' +
                    '<i class="fas fa-check-circle me-2"></i>' + (d.message || 'Ajouté à la tournée !') + '</div>';
                document.body.appendChild(toast);
                setTimeout(function() { toast.remove(); }, 4000);
                document.getElementById('st-article-code').value = '';
                document.getElementById('st-article-name').value = '';
                document.getElementById('st-notes').value = '';
                if ($('#st-article').hasClass('select2-hidden-accessible')) {
                    $('#st-article').val(null).trigger('change');
                }
            } else {
                errorDiv.textContent = d.error || "Erreur lors de l'ajout.";
                errorDiv.style.display = 'block';
            }
        })
        .catch(function() {
            errorDiv.textContent = 'Erreur réseau.';
            errorDiv.style.display = 'block';
        })
        .finally(function() {
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-box me-1"></i> Ajouter à la tournée';
        });
    });

    // Charger les créneaux au démarrage
    window.loadCreneauxStock('{{ today()->format("Y-m-d") }}');
    loadChauffeursSt();

})();
</script>










</body>
</html>