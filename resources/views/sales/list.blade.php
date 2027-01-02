<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Liste des Commandes Vente</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />
    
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
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        #panierDropdown + .dropdown-menu { width: 900px; min-width: 350px; padding: 10px; border-radius: 8px; }
        .panier-dropdown { width: 100%; min-width: 350px; }
        .panier-dropdown .notif-item { padding: 10px; margin-bottom: 5px; border-bottom: 1px solid #ddd; }
        .dropdown-title { font-weight: bold; margin-bottom: 10px; }
        .notif-scroll { padding: 10px; }
        .notif-center { padding: 5px 0; }
        .dropdown-footer { padding: 10px; border-top: 1px solid #ddd; }
        .table { width: 100%; margin-bottom: 0; }
        .table th, .table td { text-align: center; vertical-align: middle; }
        .table-striped tbody tr:nth-child(odd) { background-color: #f2f2f2; }
        .btn-sm { padding: 0.2rem 0.5rem; font-size: 0.75rem; }
        .text-muted { font-size: 0.85rem; }
        .text-center { text-align: center; }
        .card { border-radius: 12px; background: linear-gradient(135deg, #ffffff, #f8f9fa); box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        .card h3 { font-size: 1.8rem; color: #007bff; margin-bottom: 1rem; font-weight: 700; }
        .card h6 { font-size: 1rem; color: #6c757d; }
        .card-body { padding: 2rem; }
        .card .text-info { color: #17a2b8 !important; }
        .btn-primary { font-size: 1.1rem; padding: 1rem 1.5rem; border-radius: 8px; transition: all 0.3s ease; }
        .btn-primary:hover { background-color: #0056b3; box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3); }



        @keyframes blink {
    50% {
        opacity: 0;
    }
}

.blinking-btn {
    animation: blink 1.5s infinite;
}





.filter-box {
    border: 1px solid #dcdcdc;
    border-radius: 6px;
    padding: 6px 8px !important;
    background: #f2f1f1ff;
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
    <style>
    /* ───────── Liste des commandes vente : cartes, boutons, fenêtres (préfixe azv-) ───────── */
    .azv-card{border:1px solid #e7ebf0;border-radius:14px;box-shadow:0 1px 2px rgba(15,23,42,.04),0 6px 18px rgba(15,23,42,.04);overflow:visible;background:#fff;transition:box-shadow .2s}
    .azv-card:hover{box-shadow:0 2px 4px rgba(15,23,42,.06),0 10px 26px rgba(15,23,42,.08)}
    .azv-head{display:flex;gap:16px;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;padding:16px 18px}
    .azv-info{flex:1 1 420px;min-width:0}
    .azv-line1{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap}
    .azv-num{font-size:1.12rem;font-weight:700;color:#0f172a;letter-spacing:.2px}
    .azv-cust{font-weight:600;color:#1e293b}
    .azv-muted{color:#64748b;font-size:.82rem}
    .azv-time{display:inline-flex;align-items:center;gap:4px;background:#eef2ff;color:#3730a3;border-radius:999px;padding:0 8px;font-size:.74rem;font-weight:600;margin-left:6px}
    .azv-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:9px}
    .azv-chip{display:inline-flex;align-items:center;gap:5px;font-size:.74rem;font-weight:600;padding:3px 10px;border-radius:999px;line-height:1.5;white-space:nowrap}
    .azv-gray{background:#eef1f5;color:#475569}.azv-dark{background:#1e293b;color:#fff}.azv-green{background:#dcfce7;color:#166534}
    .azv-amber{background:#fef3c7;color:#92400e}.azv-blue{background:#dbeafe;color:#1e40af}.azv-outline{background:#fff;color:#475569;border:1px solid #e2e8f0}
    .azv-bls{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
    .azv-bl{display:inline-flex;align-items:center;gap:7px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:5px 10px;font-size:.8rem;color:#475569}
    .azv-bl-n{font-weight:700;color:#0f172a;text-decoration:none}.azv-bl-n:hover{color:#1572e8;text-decoration:underline}
    .azv-ok{color:#15803d;font-weight:600;text-decoration:none}.azv-todo{color:#b45309;font-weight:700;text-decoration:none;background:#fef3c7;border-radius:6px;padding:1px 8px}.azv-todo:hover{background:#fde68a;color:#92400e}
    .azv-actions{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
    .azv-btn{display:inline-flex;align-items:center;gap:7px;border:1px solid transparent;border-radius:10px;padding:8px 14px;font-size:.84rem;font-weight:600;line-height:1.2;cursor:pointer;text-decoration:none!important;transition:background .15s,box-shadow .15s,transform .05s;white-space:nowrap}
    .azv-btn:active{transform:translateY(1px)}
    .azv-primary{background:#1572e8;color:#fff!important;box-shadow:0 2px 8px rgba(21,114,232,.28)}.azv-primary:hover{background:#0f5fc7}
    .azv-warn{background:#f59e0b;color:#fff!important;box-shadow:0 2px 8px rgba(245,158,11,.3)}.azv-warn:hover{background:#d98a06}
    .azv-ghost{background:#fff;color:#334155!important;border-color:#dbe2ea}.azv-ghost:hover{background:#f1f5f9}
    .azv-icon{background:#fff;color:#334155!important;border-color:#dbe2ea;padding:8px 11px}.azv-icon:hover{background:#f1f5f9}
    .azv-caret{font-size:.62rem;opacity:.7}
    .azv-dd{position:relative}
    .azv-menu{display:none;position:absolute;top:calc(100% + 6px);left:0;min-width:210px;background:#fff;border:1px solid #e2e8f0;border-radius:12px;box-shadow:0 12px 32px rgba(15,23,42,.16);padding:6px;z-index:60}
    .azv-menu-right{left:auto;right:0}
    .azv-dd.open .azv-menu{display:block}
    .azv-menu a{display:flex;align-items:center;gap:10px;padding:8px 11px;border-radius:8px;color:#334155;font-size:.85rem;text-decoration:none}
    .azv-menu a i{width:16px;text-align:center;color:#64748b}
    .azv-menu a:hover{background:#f1f5f9;color:#0f172a}
    .azv-menu a.azv-danger,.azv-menu a.azv-danger i{color:#dc2626}.azv-menu a.azv-danger:hover{background:#fef2f2}
    .azv-sep{height:1px;background:#e2e8f0;margin:5px 4px}
    @media(max-width:768px){.azv-actions{width:100%}}

    /* fenêtres */
    .azv-ov{position:fixed;inset:0;background:rgba(15,23,42,.55);backdrop-filter:blur(2px);z-index:3000;display:flex;align-items:center;justify-content:center;padding:18px;animation:azvFade .15s ease-out}
    .azv-modal{background:#fff;border-radius:18px;box-shadow:0 24px 60px rgba(15,23,42,.35);width:min(980px,100%);max-height:calc(100vh - 36px);display:flex;flex-direction:column;overflow:hidden;animation:azvUp .18s ease-out}
    .azv-modal.azv-sm{width:min(520px,100%)}
    @keyframes azvFade{from{opacity:0}to{opacity:1}}@keyframes azvUp{from{opacity:0;transform:translateY(12px) scale(.99)}to{opacity:1;transform:none}}
    .azv-mh{display:flex;gap:14px;align-items:center;padding:18px 22px;border-bottom:1px solid #eef1f5}
    .azv-mic{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex:none}
    .azv-mic-blue{background:#dbeafe;color:#1d4ed8}.azv-mic-red{background:#fee2e2;color:#dc2626}.azv-mic-green{background:#dcfce7;color:#16a34a}
    .azv-mt{font-size:1.08rem;font-weight:700;color:#0f172a}.azv-ms{font-size:.84rem;color:#64748b;margin-top:2px}
    .azv-x{margin-left:auto;border:0;background:transparent;font-size:1.6rem;line-height:1;color:#94a3b8;cursor:pointer;padding:0 6px}.azv-x:hover{color:#334155}
    .azv-mb{padding:18px 22px;overflow:auto;flex:1}
    .azv-mf{display:flex;gap:10px;align-items:center;justify-content:flex-end;flex-wrap:wrap;padding:14px 22px;border-top:1px solid #eef1f5;background:#f8fafc}
    .azv-mf .azv-sum{margin-right:auto;color:#475569;font-size:.86rem}.azv-mf .azv-sum b{color:#0f172a}
    .azv-btn[disabled]{opacity:.55;cursor:not-allowed;box-shadow:none}
    .azv-green-btn{background:#16a34a;color:#fff!important;box-shadow:0 2px 8px rgba(22,163,74,.3)}.azv-green-btn:hover{background:#12873e}
    .azv-red-btn{background:#dc2626;color:#fff!important;box-shadow:0 2px 8px rgba(220,38,38,.28)}.azv-red-btn:hover{background:#b91c1c}
    .azv-kpis{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
    .azv-kpi{background:#f8fafc;border:1px solid #e8edf3;border-radius:12px;padding:8px 14px;min-width:120px}
    .azv-kpi small{display:block;color:#64748b;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.4px}.azv-kpi b{font-size:1.05rem;color:#0f172a}
    .azv-alert{display:flex;gap:10px;align-items:flex-start;border-radius:12px;padding:10px 14px;margin-bottom:10px;font-size:.86rem}
    .azv-alert i{margin-top:2px}.azv-a-warn{background:#fffbeb;color:#92400e;border:1px solid #fde68a}.azv-a-err{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}.azv-a-info{background:#eff6ff;color:#1e40af;border:1px solid #bfdbfe}
    .azv-tw{border:1px solid #e8edf3;border-radius:12px;overflow:auto;max-height:320px;margin-bottom:14px}
    .azv-t{width:100%;border-collapse:collapse;font-size:.85rem}
    .azv-t th{position:sticky;top:0;background:#f1f5f9;color:#475569;font-size:.72rem;text-transform:uppercase;letter-spacing:.4px;padding:9px 10px;text-align:right;white-space:nowrap;z-index:1}
    .azv-t th:first-child,.azv-t td:first-child{text-align:left}
    .azv-t td{padding:9px 10px;border-top:1px solid #eef1f5;text-align:right;vertical-align:middle}
    .azv-t .azv-art b{color:#0f172a}.azv-t .azv-art small{display:block;color:#64748b;max-width:280px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .azv-t tr.azv-done td{color:#94a3b8;background:#fafbfc}
    .azv-q{width:84px;text-align:right;border:1px solid #cbd5e1;border-radius:8px;padding:6px 8px;font-weight:700;color:#0f172a;background:#fff}
    .azv-q:focus{outline:none;border-color:#1572e8;box-shadow:0 0 0 3px rgba(21,114,232,.18)}
    .azv-neg{color:#dc2626;font-weight:700}.azv-pos{color:#15803d}
    .azv-link{border:0;background:none;color:#1572e8;font-weight:600;font-size:.8rem;cursor:pointer;padding:0}.azv-link:hover{text-decoration:underline}
    .azv-modes{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px}
    @media(max-width:640px){.azv-modes{grid-template-columns:1fr}}
    .azv-mode{position:relative;border:2px solid #e2e8f0;border-radius:14px;padding:14px 16px 14px 48px;cursor:pointer;transition:border-color .15s,background .15s;background:#fff}
    .azv-mode:hover{border-color:#bcd0ea}.azv-mode.on{border-color:#1572e8;background:#f5f9ff}.azv-mode.on.inv{border-color:#16a34a;background:#f3fbf6}
    .azv-mode.off{opacity:.5;cursor:not-allowed}
    .azv-mode input{position:absolute;left:16px;top:17px;width:18px;height:18px;accent-color:#1572e8}
    .azv-mode b{display:block;color:#0f172a;margin-bottom:3px}.azv-mode span{color:#64748b;font-size:.82rem}
    .azv-inv{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;background:#f3fbf6;border:1px solid #c9ecd5;border-radius:12px;padding:12px 14px;margin-bottom:14px}
    @media(max-width:760px){.azv-inv{grid-template-columns:1fr 1fr}}
    .azv-inv label{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#166534;margin-bottom:3px}
    .azv-store{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin:0 0 12px;font-size:.84rem;color:#334155}
    .azv-store label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#475569;margin:0}
    .azv-store select{border:1px solid #cbd5e1;border-radius:8px;padding:5px 10px;background:#fff;font-size:.85rem;min-width:220px}
    .azv-inv div b{color:#0f172a}.azv-inv input[type=date]{border:1px solid #bfe3cc;border-radius:8px;padding:4px 8px;background:#fff;font-size:.85rem}
    .azv-tot{display:flex;justify-content:flex-end;gap:22px;flex-wrap:wrap;color:#475569;font-size:.88rem}.azv-tot b{color:#0f172a}.azv-tot .azv-ttc{font-size:1.05rem}
    .azv-spin{display:inline-block;width:15px;height:15px;border:2px solid rgba(255,255,255,.5);border-top-color:#fff;border-radius:50%;animation:azvSpin .7s linear infinite}
    @keyframes azvSpin{to{transform:rotate(360deg)}}
    .azv-load{padding:46px 10px;text-align:center;color:#64748b}.azv-load .azv-spin{border-color:#cbd5e1;border-top-color:#1572e8;width:26px;height:26px;border-width:3px;margin-bottom:10px}
    .azv-done{text-align:center;padding:30px 10px 10px}.azv-done .azv-ck{width:68px;height:68px;border-radius:50%;background:#dcfce7;color:#16a34a;display:inline-flex;align-items:center;justify-content:center;font-size:1.9rem;margin-bottom:12px}
    .azv-done h4{font-weight:700;color:#0f172a;margin-bottom:4px}.azv-done p{color:#64748b}
    .azv-sumgrid{display:grid;grid-template-columns:auto 1fr;gap:6px 18px;background:#f8fafc;border:1px solid #e8edf3;border-radius:12px;padding:12px 16px;margin-bottom:12px;font-size:.88rem}
    .azv-sumgrid span{color:#64748b}.azv-sumgrid b{color:#0f172a}
    .azv-toast{position:fixed;right:22px;bottom:22px;background:#0f172a;color:#fff;padding:12px 18px;border-radius:12px;box-shadow:0 12px 30px rgba(15,23,42,.35);z-index:3100;font-size:.88rem;display:flex;gap:10px;align-items:center;animation:azvUp .2s ease-out}
    .azv-toast.err{background:#b91c1c}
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
                                                    <a href="/setting" class="btn btn-xs btn-secondary btn-sm">Paramétres</a>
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
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif

                    
                    

                    <div class="lh-bar">
    <h4 class="lh-title"><i class="fas fa-shopping-cart text-primary"></i> Commandes vente</h4>
    <div class="lh-btns">
        <a href="{{ route('sales.delivery.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Nouvelle commande
        </a>
        <a href="{{ route('salesinvoices.create_grouped') }}" class="btn btn-outline-primary"
           title="Collecte tous les BL et retours non facturés d'un client pour générer une seule facture groupée">
            <i class="fas fa-layer-group"></i> Facture groupée
        </a>
        <a href="{{ route('delivery_notes.returns.free.create') }}" class="btn btn-outline-danger">
            <i class="fas fa-undo-alt"></i> Retour libre
        </a>
        <a href="/devislist" class="btn btn-outline-secondary">
            <i class="fas fa-file-alt"></i> Devis
        </a>
        <a href="{{ route('delivery_notes.list') }}" class="btn btn-outline-secondary">
            <i class="fas fa-truck"></i> Bons de livraison
        </a>
        <a href="{{ route('salesinvoices.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-file-invoice-dollar"></i> Factures
        </a>
    </div>
</div>

<hr>

<form method="GET" action="{{ route('sales.list') }}" class="lh-filters">
    <div class="lh-field lh-wide">
        <select name="customer_id" class="form-select select2-filter">
            <option value="">Clients (Tous)</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <i class="fas fa-hashtag lh-ico"></i>
        <input type="text" name="numdoc" class="form-control" placeholder="N° commande" value="{{ request('numdoc') }}">
    </div>

    <div class="lh-field">
        <select name="vendeur" class="form-select select2-filter">
            <option value="">Vendeurs (Tous)</option>
            @foreach($vendeurs as $vendeur)
                <option value="{{ $vendeur }}" {{ request('vendeur') == $vendeur ? 'selected' : '' }}>{{ $vendeur }}</option>
            @endforeach
        </select>
    </div>

    <div class="lh-field">
        <i class="fas fa-car lh-ico"></i>
        <input type="text" name="search_vehicle" class="form-control" placeholder="Immat / marque…" value="{{ request('search_vehicle') }}">
    </div>

    <div class="lh-field">
        <i class="fas fa-box lh-ico"></i>
        <input type="text" name="search_article" class="form-control" placeholder="Réf ou description article" value="{{ request('search_article') }}">
    </div>

    <div class="lh-field lh-narrow">
        <select name="status" class="form-select select2-filter">
            <option value="">Statut (Tous)</option>
            <option value="brouillon" {{ request('status') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
            <option value="validée" {{ request('status') == 'validée' ? 'selected' : '' }}>Validée</option>
        </select>
    </div>

    <div class="lh-field lh-narrow">
        <select name="delivery_status" class="form-select select2-filter">
            <option value="">Statut BL (Tous)</option>
            <option value="en_cours" {{ request('delivery_status') == 'en_cours' ? 'selected' : '' }}>En cours</option>
            <option value="livré" {{ request('delivery_status') == 'livré' ? 'selected' : '' }}>Livré</option>
        </select>
    </div>

    <div class="lh-dates">
        <span>Du</span>
        <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}">
        <span>au</span>
        <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}">
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-filter"></i> Filtrer
    </button>
    <a href="{{ route('sales.list') }}" class="btn btn-outline-secondary">
        <i class="fas fa-undo"></i> Réinitialiser
    </a>
</form>



                                                                <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $sales->appends(request()->query())->links() }}
</div>


                    @foreach ($sales as $order)
                        @php
                            $sh = isset($shipments[$order->id]) ? $shipments[$order->id] : ['state' => 'none', 'bls' => [], 'ordered' => 0, 'shipped' => 0, 'remaining' => 0, 'lines' => []];
                            $isDraft = in_array($order->status, ['brouillon', 'Devis'], true);
                            $toInvoice = [];
                            foreach ($sh['bls'] as $b) { if (!$b->invoiced) $toInvoice[] = $b; }
                            $nbBl = count($sh['bls']);
                            $accent = $isDraft ? '#94a3b8' : ($sh['state'] === 'complete' ? (count($toInvoice) ? '#f59e0b' : '#16a34a') : ($sh['state'] === 'partial' ? '#0ea5e9' : '#1d4ed8'));
                            $fmtQ = function ($v) { return rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ','); };
                        @endphp
                        <div class="card mb-3 azv-card" id="azv-card-{{ $order->id }}" style="border-left:4px solid {{ $accent }}">
                            <div class="azv-head">
                                <div class="azv-info">
                                    <div class="azv-line1">
                                        <span class="azv-num">{{ $order->numdoc }}</span>
                                        <span class="azv-cust">{{ $order->customer->name }}</span>
                                        <span class="azv-muted">{{ $order->numclient }}</span>
                                        <span class="azv-muted"><i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($order->order_date)->format('d/m/Y') }}@if($order->created_at)<span class="azv-time"><i class="far fa-clock"></i> {{ $order->created_at->format('H:i') }}</span>@endif</span>
                                    </div>
                                    <div class="azv-chips">
                                        @if($order->status === 'brouillon')<span class="azv-chip azv-gray">Brouillon</span>
                                        @elseif($order->status === 'Devis')<span class="azv-chip azv-dark">Devis</span>
                                        @elseif($order->status === 'validée')<span class="azv-chip azv-green">Validée</span>
                                        @elseif($order->status === 'en_cours')<span class="azv-chip azv-amber">En cours</span>
                                        @else<span class="azv-chip azv-gray">{{ ucfirst($order->status) }}</span>@endif
                                        @if(!$isDraft)
                                            @if($sh['state'] === 'none')<span class="azv-chip azv-outline"><i class="fas fa-box-open"></i> Aucun BL</span>
                                            @elseif($sh['state'] === 'partial')<span class="azv-chip azv-blue" title="Reste à expédier : {{ $fmtQ($sh['remaining']) }}"><i class="fas fa-truck-loading"></i> Expédition partielle · {{ $fmtQ($sh['shipped']) }}/{{ $fmtQ($sh['ordered']) }} pièces</span>
                                            @else<span class="azv-chip azv-green"><i class="fas fa-truck"></i> Entièrement expédiée</span>@endif
                                            @if($nbBl)
                                                @if(count($toInvoice) === 0)<span class="azv-chip azv-green"><i class="fas fa-check-circle"></i> Facturée</span>
                                                @elseif(count($toInvoice) === $nbBl)<span class="azv-chip azv-amber"><i class="fas fa-file-invoice-dollar"></i> À facturer</span>
                                                @else<span class="azv-chip azv-amber"><i class="fas fa-file-invoice-dollar"></i> Facturation partielle</span>@endif
                                            @endif
                                        @endif
                                        <span class="azv-chip azv-outline"><i class="fas fa-user-tie"></i> {{ $order->vendeur }}</span>
                                    </div>
                                    @if($nbBl)
                                        <div class="azv-bls">
                                            @foreach($sh['bls'] as $b)
                                                @php $invId = isset($invoiceByBl[$b->id]) ? $invoiceByBl[$b->id] : null; @endphp
                                                <span class="azv-bl">
                                                    <i class="fas fa-truck-loading"></i>
                                                    <a href="{{ route('delivery_notes.print_single', $b->id) }}" target="_blank" class="azv-bl-n" title="Imprimer le BL">{{ $b->numdoc }}</a>
                                                    <small>{{ number_format($b->total_ttc, 2, ',', ' ') }} € TTC</small>
                                                    @if($b->invoiced)
                                                        @if($invId)<a class="azv-ok" href="{{ route('salesinvoices.print', $invId) }}" target="_blank" title="Imprimer la facture"><i class="fas fa-check-circle"></i> Facturé</a>
                                                        @else<span class="azv-ok"><i class="fas fa-check-circle"></i> Facturé</span>@endif
                                                    @else
                                                        <a class="azv-todo" href="{{ route('salesinvoices.create_direct', $b->id) }}"><i class="fas fa-file-invoice-dollar"></i> Facturer</a>
                                                    @endif
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="azv-actions">
                                    @if($isDraft)
                                        <button type="button" class="azv-btn azv-primary" data-azv-validate="{{ $order->id }}"><i class="fas fa-check"></i> Valider la commande</button>
                                    @elseif($order->status === 'validée' && $sh['state'] !== 'complete')
                                        <button type="button" class="azv-btn azv-primary" data-azv-validate="{{ $order->id }}"><i class="fas fa-truck"></i> {{ $sh['state'] === 'partial' ? 'Expédier le reste' : 'Générer le BL' }}</button>
                                    @elseif(count($toInvoice))
                                        <a class="azv-btn azv-warn" href="{{ route('salesinvoices.create_direct', $toInvoice[0]->id) }}"><i class="fas fa-file-invoice-dollar"></i> Facturer{{ count($toInvoice) > 1 ? ' (' . count($toInvoice) . ' BL)' : '' }}</a>
                                    @endif
                                    <button type="button" class="azv-btn azv-ghost" onclick="toggleLines({{ $order->id }})"><i class="fas fa-list"></i> Détails</button>
                                    <div class="azv-dd">
                                        <button type="button" class="azv-btn azv-ghost" data-azv-dd><i class="fas fa-file-alt"></i> Documents <i class="fas fa-chevron-down azv-caret"></i></button>
                                        <div class="azv-menu">
                                            <a href="{{ route('sales.print_single', $order->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> PDF</a>
                                            <a href="{{ route('sales.print_singlesansref', $order->id) }}" target="_blank"><i class="fas fa-file-pdf"></i> PDF sans référence</a>
                                            <a href="{{ route('sales.export_single', $order->id) }}"><i class="fas fa-file-excel"></i> Excel</a>
                                            <a href="#" data-toggle="modal" data-target="#sendEmailModal{{ $order->id }}"><i class="fas fa-envelope"></i> Envoyer par mail</a>
                                        </div>
                                    </div>
                                    <div class="azv-dd">
                                        <button type="button" class="azv-btn azv-icon" data-azv-dd title="Plus d'actions" aria-label="Plus d'actions"><i class="fas fa-ellipsis-h"></i></button>
                                        <div class="azv-menu azv-menu-right">
                                            @if($isDraft)<a href="{{ route('sales.edit', $order->id) }}"><i class="fas fa-edit"></i> Modifier la commande</a>@endif
                                            @if($nbBl)<a href="{{ config('services.tournee.url', 'http://127.0.0.1:8001') }}/suivi/{{ $order->numdoc }}" target="_blank"><i class="fas fa-route"></i> Suivi tournée</a>@endif
                                            @if($order->status === 'brouillon')
                                                <div class="azv-sep"></div>
                                                <a href="#" class="azv-danger" data-azv-delete="{{ $order->id }}" data-numdoc="{{ $order->numdoc }}" data-customer="{{ $order->customer->name }}" data-total="{{ number_format($order->total_ttc, 2, ',', ' ') }}" data-lines="{{ $order->lines->count() }}"><i class="fas fa-trash-alt"></i> Supprimer…</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div id="lines-{{ $order->id }}" class="card-body d-none bg-light">

                            <h6 class="fw-bold mb-3"><i class="fa fa-solid fa-car"></i> : {{ $order->vehicle ? ($order->vehicle->license_plate . ' (' . $order->vehicle->brand_name . ' ' . $order->vehicle->model_name . ')') : '-' }}                     @if($order->notes )<p> Note : {{ $order->notes ?? '-' }}</p> @endif
 </h6>


                                <!-- <h6 class="fw-bold mb-3">🧾 Lignes de la commande</h6> -->
                                <table class="table table-sm table-bordered align-middle">
                                    <thead class="table-light text-center">
                                        <tr>
                                            <th>Code Article</th>
                                            <th>Désignation</th>
                                            <th>Qté</th>
                                            <th>Expédié</th>
                                            <th>Reste</th>
                                            <th>PU HT</th>
                                            <th>Remise (%)</th>
                                            <th>Total Ligne</th>
                                            <th style="width:50px;" title="Tournée">🚚</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($order->lines as $line)
                                            <tr>
                                                <td>{{ $line->article_code }}</td>
                                                <td>{{ $line->item->name ?? '-' }}</td>
                                                <td class="text-center">{{ $line->ordered_quantity }}</td>
                                                @php $ls = isset($sh['lines'][$line->id]) ? $sh['lines'][$line->id] : null; @endphp
                                                <td class="text-center">{{ $ls ? $fmtQ($ls['shipped']) : '—' }}</td>
                                                <td class="text-center">@if($ls && $ls['remaining'] <= 0)<span class="azv-pos"><i class="fas fa-check"></i></span>@else<b>{{ $ls ? $fmtQ($ls['remaining']) : '—' }}</b>@endif</td>
                                                <td class="text-end">{{ number_format($line->unit_price_ht, 2) }} €</td>
                                                <td class="text-end">{{ $line->remise }}%</td>
                                                <td class="text-end">{{ number_format($line->total_ligne_ht, 2) }} €</td>

                                                <td class="text-center p-1">
    <button type="button"
            class="btn btn-tournee-cmd btn-sm btn-outline-primary"
            style="min-width:38px;font-size:0.95rem;"
            data-order-id="{{ $order->id }}"
            data-order-numdoc="{{ $order->numdoc }}"
            data-line-id="{{ $line->id }}"
            data-article-code="{{ $line->article_code ?? '-' }}"
            data-article-name="{{ $line->item->name ?? $line->article_code }}"
            data-quantity="{{ $line->quantity }}"
            data-supplier-id="{{ $line->supplier_id ?? '' }}"
            data-customer-name="{{ $order->customer->name ?? '' }}"
            title="Ajouter à la tournée">
        <i class="fas fa-truck"></i>
    </button>
    
    {{-- Badge statut tournée (vide au départ) --}}
    <span id="tournee-statut-bl-{{ $line->id }}" class="ms-1"></span>

</td>


                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                <div class="text-end mt-3">
                                    <div class="p-3 bg-white border rounded d-inline-block">
                                        <strong>Total HT :</strong> {{ number_format($order->total_ht, 2) }} €<br>
                                        <strong>Total TTC :</strong> {{ number_format($order->total_ttc, 2) }} €
                                    </div>
                                </div>
                            </div>
                        </div>




                                              
<!-- Modal Send Email -->
<div class="modal fade" id="sendEmailModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('salesorder.sendEmail', $order->id) }}" method="POST">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">📧 Envoyer le Document N° :  {{ $order->numdoc }}</h5>
          <button type="button" class="btn-close" data-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <!-- Email principal -->
          <div class="form-group mb-2">
            <label>Email client</label>
            <input type="email" name="emails[]" class="form-control" value="{{ $order->customer->email ?? '' }}" required>
          </div>

          <!-- Autres destinataires -->
          <div id="extraEmails{{ $order->id }}"></div>
          <button type="button" class="btn btn-sm btn-outline-secondary" onclick="addEmailField({{ $order->id }})">
            + Ajouter un autre destinataire
          </button>

          <!-- Message -->
          <div class="form-group mt-3">
            <label>Message</label>
            <textarea name="message" class="form-control" rows="4">{{ \App\Models\EmailMessage::first()->messagefacturevente ?? 'Veuillez trouver ci-joint votre Devis.' }}</textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Envoyer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
function addEmailField(id) {
    let container = document.getElementById('extraEmails' + id);
    let input = document.createElement('input');
    input.type = 'email';
    input.name = 'emails[]';
    input.placeholder = 'Autre email';
    input.classList.add('form-control','mt-2');
    container.appendChild(input);
}
</script>
<!-- end mail  -->





                    @endforeach
                </div>

                <!-- Pagination avec conservation des filtres -->
<div class="d-flex justify-content-center mt-3">
    {{ $sales->appends(request()->query())->links() }}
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
    <script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart.js/chart.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/chart-circle/circles.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/datatables/datatables.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/jsvectormap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/jsvectormap/world.js') }}"></script>
    <script src="{{ asset('assets/js/plugin/sweetalert/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   
   <script>
        $(document).ready(function () {
            $('.lh-filters select.select2-filter').each(function () {
    var $s = $(this);
    if ($s.data('select2')) return;
    $s.select2({
        width: '100%',
        placeholder: $s.find('option:first-child').text(),
        allowClear: true,
        language: { noResults: function () { return 'Aucun résultat trouvé'; } }
    });
});
        });

        function toggleLines(id) {
    const section = document.getElementById('lines-' + id);
    section.classList.toggle('d-none');

    // Charger les statuts tournée uniquement quand on ouvre
    if (!section.classList.contains('d-none')) {
        loadTourneeStatutsCMD(id);
    }
}

        function loadTourneeStatutsBL(sourceId) {
            fetch('/tournee/lines/' + sourceId + '?source_type=bl')
                .then(function(r) { return r.json(); })
                .then(function(lines) {
                    var colorMap = {
                        'en_attente': 'secondary', 'assigné': 'primary',
                        'en_route': 'info', 'recupere': 'success',
                        'au_magasin': 'dark', 'probleme': 'danger'
                    };
                    lines.forEach(function(l) {
                        var span = document.getElementById('tournee-statut-bl-' + l.source_line_id);
                        var btn  = span ? span.previousElementSibling : null;
                        if (span) {
                            span.innerHTML = '<span class="badge badge-' + (colorMap[l.statut] || 'secondary') + '">'
                                + l.statut_label + '</span>';
                        }
                        if (btn && btn.classList.contains('btn-tournee')) {
                            btn.classList.remove('btn-outline-primary');
                            btn.classList.add('btn-warning');
                            btn.title = 'Déjà en tournée — ' + l.statut_label + (l.chauffeur ? ' (' + l.chauffeur + ')' : '');
                        }
                    });
                })
                .catch(function() {});
        }

         function setCommentForm(url, id) {
            document.getElementById('commentForm').action = url;
                        document.getElementById('comment').value = ''; // Réinitialiser le champ de commentaire

        }
    </script>










{{-- ════ MODAL TOURNÉE BL ════ --}}
    <div class="modal fade" id="tourneeCMDModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content border-0 shadow-lg" style="border-radius:12px;overflow:hidden;">
                <div class="modal-header text-white" style="background:linear-gradient(135deg,#1a2b4a,#2d4a8a);">
                    <h5 class="modal-title mb-0" style="font-size:0.95rem;">
                        <i class="fas fa-route me-2"></i> Ajouter à la tournée
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-light border mb-3 py-2 px-3">
                        <strong id="tcmd-article-code" style="font-family:monospace;font-size:1rem;color:#0040c0;background:#eef4ff;padding:2px 8px;border-radius:3px;border-left:3px solid #0040c0;"></strong>
                        <div id="tcmd-article-name" class="text-muted" style="font-size:0.82rem;margin-top:3px;"></div>
                        <div style="font-size:0.78rem;margin-top:3px;">
                            BL : <strong id="tcmd-numdoc"></strong> &nbsp;|&nbsp; Qté : <strong id="tcmd-qty"></strong>
                        </div>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-industry me-1 text-warning"></i> Fournisseur <span class="text-danger">*</span>
                            </label>
                            <select id="tcmd-supplier" class="form-control form-control-sm select2-bl" required style="width:100%;">
                                <option value="">-- Choisir le fournisseur --</option>
                                @foreach(\App\Models\Supplier::where('has_b2b', true)->orderBy('name')->get() as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}@if($supplier->city) — {{ $supplier->city }}@endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-user me-1 text-info"></i> Chauffeur <small class="text-muted">(optionnel)</small>
                            </label>
                            <select id="tcmd-chauffeur" class="form-control form-control-sm">
                                <option value="" selected>⏳ À affecter (dispatcher assignera)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-calendar me-1 text-danger"></i> Date <span class="text-danger">*</span>
                            </label>
                            <input type="date" id="tcmd-date" class="form-control form-control-sm" value="{{ today()->format('Y-m-d') }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">
                                <i class="fas fa-clock me-1 text-success"></i> Créneau <span class="text-danger">*</span>
                            </label>
                            
                            {{-- APRÈS --}}
<div id="tcmd-slot-loading" class="text-muted" style="font-size:0.8rem;">
    <i class="fas fa-spinner fa-spin me-1"></i> Chargement des créneaux...
</div>
<div id="tcmd-slot-closed" class="alert alert-danger py-2 px-3" style="display:none;font-size:0.82rem;">
    <i class="fas fa-ban me-1"></i>
    <strong id="tcmd-slot-closed-msg"></strong>
</div>
<div id="tcmd-slot-options" class="d-flex flex-wrap gap-2 mt-1" style="display:none;"></div>
<div id="tcmd-slot-warning" class="alert alert-warning py-1 px-2 mt-2" style="display:none;font-size:0.75rem;">
    <i class="fas fa-exclamation-triangle me-1"></i>
    <strong>Créneau modifié</strong> — vous prenez la responsabilité de ce changement.
</div>

                        </div>
                        <div class="col-md-4">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Quantité</label>
                            <input type="number" id="tcmd-quantity" class="form-control form-control-sm" min="1" value="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label mb-1" style="font-size:0.82rem;font-weight:700;">Note (optionnel)</label>
                            <textarea id="tcmd-notes" class="form-control form-control-sm" rows="2"
          placeholder="Ex: demander au comptoir, pièce urgente..."></textarea>
<button type="button"
        onclick="document.getElementById('tcmd-notes').value='🚪 Livraison: ' + this.getAttribute('data-customer'); this.style.background='#dcfce7'; this.style.borderColor='#86efac'; this.style.color='#166534'; this.innerHTML='✅ Noté — Livraison directe au client';"
        data-customer=""
        id="btn-livraison-directe-bl"
        style="background:#ef4444;border:2px solid #b91c1c;color:#fff;border-radius:8px;
               padding:8px 14px;font-size:0.85rem;font-weight:700;cursor:pointer;margin-top:6px;
               box-shadow:0 0 0 3px rgba(239,68,68,.35);letter-spacing:.02em;">
    🚪 Livraison directe au client
</button>

                        </div>
                    </div>

                    <div id="tcmd-existing-lines" class="mt-3" style="display:none;">
    <hr class="my-2">
    <small class="fw-bold text-muted" style="font-size:0.75rem;">
        <i class="fas fa-list me-1"></i>Déjà en tournée pour cette commande :
    </small>
    <div id="tcmd-existing-content" class="mt-1"></div>
</div>


                    <div id="tcmd-error" class="alert alert-danger mt-2 py-2" style="display:none;font-size:0.82rem;"></div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Annuler</button>
                    <button type="button" id="tcmd-submit" class="btn btn-warning btn-sm px-4">
                        <i class="fas fa-route me-1"></i> Ajouter à la tournée
                    </button>
                </div>
            </div>
        </div>
    </div>

   <script>
(function () {
    var currentCMDLine = {};

    // Charger les chauffeurs
    function loadChauffeursBL() {
        fetch('{{ route("tournee.chauffeurs") }}')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                var sel = document.getElementById('tcmd-chauffeur');
                sel.innerHTML = '<option value="">⏳ À affecter (dispatcher assignera)</option>';
                data.forEach(function(c) {
                    sel.innerHTML += '<option value="' + c.id + '">' + c.name + (c.phone ? ' — ' + c.phone : '') + '</option>';
                });
            })
            .catch(function() {
                document.getElementById('tcmd-chauffeur').innerHTML = '<option value="">Serveur indisponible</option>';
            });
    }
    loadChauffeursBL();

    var autoSlotBL = null;

    function loadCreneauxBL(date) {
        var url     = '/tournee/parametres' + (date ? '?date=' + date : '');
        var loading = document.getElementById('tcmd-slot-loading');
        var closed  = document.getElementById('tcmd-slot-closed');
        var options = document.getElementById('tcmd-slot-options');
        var submit  = document.getElementById('tcmd-submit');

        loading.style.display = 'block';
        closed.style.display  = 'none';
        options.style.display = 'none';
        submit.disabled       = false;

        fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                loading.style.display = 'none';

                if (data.pour_demain) {
                    document.getElementById('tcmd-date').value = data.date;
                    if (data.message) {
                        var info = document.createElement('div');
                        info.className = 'alert alert-info py-1 px-2 mb-2';
                        info.style.fontSize = '0.78rem';
                        info.innerHTML = '<i class="fas fa-info-circle me-1"></i>' + data.message;
                        loading.insertAdjacentElement('afterend', info);
                        setTimeout(function() { if(info.parentNode) info.parentNode.removeChild(info); }, 5000);
                    }
                    loadCreneauxBL(data.date);
                    return;
                }

                if (!data.is_open) {
                    closed.style.display = 'block';
                    document.getElementById('tcmd-slot-closed-msg').textContent = data.message || 'Fermé ce jour';
                    submit.disabled = true;
                    return;
                }

                var creneaux = (data.creneaux_dispo && data.creneaux_dispo.length)
                    ? data.creneaux_dispo : data.creneaux;

                if (!creneaux || !creneaux.length) {
                    closed.style.display = 'block';
                    document.getElementById('tcmd-slot-closed-msg').textContent = 'Plus de créneau disponible';
                    submit.disabled = true;
                    return;
                }

                autoSlotBL = data.creneau_suggere;
                options.innerHTML = '';
                var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};

                creneaux.forEach(function(c, i) {
                    var isDefault = (c.label === autoSlotBL);
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML =
                        '<input class="form-check-input" type="radio" name="tcmd-slot" id="tcmd-slot-' + i + '" value="' + c.label + '"' + (isDefault ? ' checked' : '') + '>' +
                        '<label class="form-check-label" for="tcmd-slot-' + i + '" style="font-size:0.82rem;">' +
                        (icons[c.label] || '🕐') + ' ' + c.label +
                        (isDefault ? ' <span class="badge bg-success ms-1" style="font-size:0.6rem;">Suggéré</span>' : '') +
                        '</label>';
                    options.appendChild(div);
                });
                options.style.display = 'flex';
            })
            .catch(function() {
                loading.style.display = 'none';
                options.style.display = 'flex';
                var defaults = [{label:'9h-11h'},{label:'11h-12h'},{label:'13h-14h'},{label:'15h-16h'},{label:'17h-18h'}];
                var icons = {'9h-11h':'🌅','11h-12h':'🕚','13h-14h':'🌞','15h-16h':'🕒','17h-18h':'🌇'};
                defaults.forEach(function(c, i) {
                    var div = document.createElement('div');
                    div.className = 'form-check';
                    div.innerHTML = '<input class="form-check-input" type="radio" name="tcmd-slot" id="tcmd-slot-' + i + '" value="' + c.label + '"' + (i===0?' checked':'') + '>' +
                        '<label class="form-check-label" for="tcmd-slot-' + i + '" style="font-size:0.82rem;">' + icons[c.label] + ' ' + c.label + '</label>';
                    options.appendChild(div);
                });
            });
    }

    document.addEventListener('change', function(e) {
        if (e.target && e.target.name === 'tcmd-slot') {
            var warning = document.getElementById('tcmd-slot-warning');
            if (warning) warning.style.display = (e.target.value !== autoSlotBL) ? 'block' : 'none';
        }
    });

    // ── Ouvrir le modal ──────────────────────────────────
    document.addEventListener('click', function(e) {
        var btn = e.target.closest('.btn-tournee-cmd');
        if (!btn) return;

        currentCMDLine = {
            blId:         btn.getAttribute('data-order-id'),
            numdoc:       btn.getAttribute('data-order-numdoc'),
            lineId:       btn.getAttribute('data-line-id'),
            articleCode:  btn.getAttribute('data-article-code'),
            articleName:  btn.getAttribute('data-article-name'),
            quantity:     btn.getAttribute('data-quantity') || '1',
            supplierId:   btn.getAttribute('data-supplier-id') || '',
            customerName: btn.getAttribute('data-customer-name') || '',
        };

        document.getElementById('tcmd-article-code').textContent = currentCMDLine.articleCode;
        document.getElementById('tcmd-article-name').textContent = currentCMDLine.articleName;
        document.getElementById('tcmd-numdoc').textContent       = currentCMDLine.numdoc;
        document.getElementById('tcmd-numdoc').setAttribute('data-order-id', currentCMDLine.blId);
        document.getElementById('tcmd-qty').textContent          = currentCMDLine.quantity;
        document.getElementById('tcmd-quantity').value           = currentCMDLine.quantity;
        document.getElementById('tcmd-error').style.display      = 'none';
        document.getElementById('tcmd-notes').value              = '';
        document.getElementById('tcmd-supplier').value           = currentCMDLine.supplierId || '';

        var btnLivraisonBL = document.getElementById('btn-livraison-directe-bl');
        if (btnLivraisonBL) btnLivraisonBL.setAttribute('data-customer', currentCMDLine.customerName || '');

        loadCreneauxBL(document.getElementById('tcmd-date').value);

        var dateInput = document.getElementById('tcmd-date');
        dateInput.onchange = function() { loadCreneauxBL(this.value); };

        $('#tourneeCMDModal').modal('show');
        loadExistingLinesCMD(currentCMDLine.blId);

        setTimeout(function() {
            if ($('#tcmd-supplier').hasClass('select2-hidden-accessible')) {
                $('#tcmd-supplier').select2('destroy');
            }
            $('#tcmd-supplier').select2({
                width: '100%',
                placeholder: 'Rechercher un fournisseur...',
                allowClear: true,
                dropdownParent: $('#tourneeCMDModal'),
                language: { noResults: function() { return 'Aucun fournisseur trouvé'; } }
            });
            if (currentCMDLine.supplierId) {
                $('#tcmd-supplier').val(currentCMDLine.supplierId).trigger('change');
            }
        }, 350);
    });

    // ── Soumettre ────────────────────────────────────────
    document.getElementById('tcmd-submit').addEventListener('click', function() {
        var supplierId  = document.getElementById('tcmd-supplier').value;
        var chauffeurId = document.getElementById('tcmd-chauffeur').value;
        var date        = document.getElementById('tcmd-date').value;
        var slotEl      = document.querySelector('input[name="tcmd-slot"]:checked');
        var slot        = slotEl ? slotEl.value : 'matin';
        var errorDiv    = document.getElementById('tcmd-error');

        errorDiv.style.display = 'none';
        if (!supplierId) { errorDiv.textContent = 'Veuillez choisir un fournisseur.'; errorDiv.style.display = 'block'; return; }
        if (!date)       { errorDiv.textContent = 'Veuillez choisir une date.';       errorDiv.style.display = 'block'; return; }

        var btn = this;
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Envoi...';

        var csrfMeta = document.querySelector('meta[name="csrf-token"]') || document.querySelector('input[name="_token"]');
        var csrf = csrfMeta ? (csrfMeta.getAttribute('content') || csrfMeta.value) : '';

        fetch('{{ route("tournee.store") }}', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                invoice_id:      currentCMDLine.blId,
                invoice_line_id: currentCMDLine.lineId,
                article_code:    currentCMDLine.articleCode,
                article_name:    currentCMDLine.articleName,
                quantity:        document.getElementById('tcmd-quantity').value || 1,
                supplier_id:     supplierId,
                chauffeur_id:    (chauffeurId && chauffeurId !== '') ? chauffeurId : null,
                date_tournee:    date,
                slot:            slot,
                notes:           document.getElementById('tcmd-notes').value,
                source_type:     'commande_vente',
            })
        })
        .then(function(r) { return r.json(); })
        .then(function(d) {
            if (d.success) {
                var statut = document.getElementById('tournee-statut-bl-' + currentCMDLine.lineId);
                if (statut) statut.innerHTML = '<span class="badge badge-warning" style="font-size:0.6rem;">🚚</span>';
                loadTourneeStatutsCMD(currentCMDLine.blId);
                $('#tourneeCMDModal').modal('hide');
                var toast = document.createElement('div');
                toast.style.cssText = 'position:fixed;top:20px;right:20px;z-index:9999;min-width:280px;';
                toast.innerHTML = '<div class="alert alert-success shadow-lg d-flex align-items-center mb-0" style="border-radius:8px;"><i class="fas fa-check-circle me-2"></i>' + d.message + '</div>';
                document.body.appendChild(toast);
                setTimeout(function() { toast.remove(); }, 4000);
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
            btn.innerHTML = '<i class="fas fa-route me-1"></i> Ajouter à la tournée';
        });
    });

    // ── Charger les lignes existantes ────────────────────
    function loadExistingLinesCMD(orderId) {
        var container = document.getElementById('tcmd-existing-lines');
        var content   = document.getElementById('tcmd-existing-content');
        content.innerHTML = '<small class="text-muted">Chargement...</small>';
        container.style.display = 'block';

        fetch('/tournee/lines/' + orderId + '?source_type=commande_vente')
            .then(function(r) { return r.json(); })
            .then(function(lines) {
                if (!lines.length) { container.style.display = 'none'; return; }
                var html = '';
                lines.forEach(function(l) {
                    html += '<div class="d-flex justify-content-between align-items-center py-1 border-bottom">'
                        + '<span style="font-size:0.75rem;">'
                        + '<strong style="font-family:monospace;">' + l.article_code + '</strong>'
                        + ' — ' + l.slot_label + ' ' + l.date_tournee
                        + ' <span class="badge bg-' + l.statut_color + ' ms-1">' + l.statut_label + '</span>'
                        + (l.chauffeur ? ' 👤 ' + l.chauffeur : '')
                        + '</span>'
                        
                        + '<button class="btn btn-remove-tournee-cmd ms-2"'
+ ' data-line-id="' + l.id + '"'
+ ' style="background:#fee2e2;border:1px solid #fca5a5;color:#dc2626;border-radius:6px;'
+ 'font-size:0.7rem;font-weight:600;padding:3px 8px;cursor:pointer;">'
+ '🗑 Retirer</button>'

                        + '</div>';
                });
                content.innerHTML = html;
            })
            .catch(function() { container.style.display = 'none'; });
    }

 // ── Supprimer une ligne CMD de la tournée ────────────
document.addEventListener('click', function(e) {
    var btn = e.target.closest('.btn-remove-tournee-cmd');
    if (!btn) return;
    var lineId  = btn.getAttribute('data-line-id');
    var orderId = currentCMDLine.blId;
    var csrf    = $('meta[name="csrf-token"]').attr('content');

    if (!confirm('Retirer cette ligne de la tournée ?')) return;

    $.ajax({
        url: '/tournee/lines/' + lineId,
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': csrf },
        success: function(d) {
            if (d.success) {
                if (orderId) loadExistingLinesCMD(orderId);
                else btn.closest('.d-flex').remove();
            }
        }
    });
});

})();

function loadTourneeStatutsCMD(orderId) {
    fetch('/tournee/lines/' + orderId + '?source_type=commande_vente')
        .then(function(r) { return r.json(); })
        .then(function(lines) {
            var colorMap = {
                'en_attente': 'secondary', 'assigné': 'primary',
                'en_route': 'info', 'recupere': 'success',
                'au_magasin': 'dark', 'livre_client': 'success', 'probleme': 'danger'
            };
            lines.forEach(function(l) {
                var span = document.getElementById('tournee-statut-bl-' + l.source_line_id);
                var btn  = span ? span.previousElementSibling : null;
                if (span) {
                    span.innerHTML = '<span class="badge badge-' + (colorMap[l.statut] || 'secondary') + '">'
                        + (l.statut_label || l.statut) + '</span>';
                }
                if (btn && btn.classList.contains('btn-tournee-cmd')) {
                    btn.classList.remove('btn-outline-primary');
                    btn.classList.add('btn-warning');
                    btn.title = 'Déjà en tournée — ' + (l.statut_label || l.statut)
                        + (l.chauffeur ? ' (' + l.chauffeur + ')' : '');
                }
            });
        })
        .catch(function() {});
}
</script>






    <script>
        window.AZV = {
            csrf: {!! json_encode(csrf_token()) !!},
            preview: {!! json_encode(route('sales.validation_preview', ['id' => 0])) !!},
            generate: {!! json_encode(route('sales.generate', ['id' => 0])) !!},
            destroy: {!! json_encode(route('sales.destroy', ['id' => 0])) !!}
        };
    </script>
    @verbatim
    <script>
(function () {
    'use strict';
    var C = window.AZV;
    if (!C) return;

    // ───────── outils ─────────
    function url(tpl, id) { return tpl.replace(/\/0(?=\/|$)/, '/' + id); }
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); }
    function num(v) { var n = parseFloat(String(v == null ? '' : v).replace(/\s/g, '').replace(',', '.')); return isNaN(n) ? 0 : n; }
    function money(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
    function qty(n) { return (Math.round(n * 1000) / 1000).toLocaleString('fr-FR', {maximumFractionDigits: 3}); }
    function $(sel, root) { return (root || document).querySelector(sel); }
    function toast(msg, err) {
        var t = document.createElement('div'); t.className = 'azv-toast' + (err ? ' err' : '');
        t.innerHTML = '<i class="fas ' + (err ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i><span>' + esc(msg) + '</span>';
        document.body.appendChild(t); setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 4200);
    }
    function call(method, u, body) {
        return fetch(u, {
            method: method, credentials: 'same-origin',
            headers: {'Accept': 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': C.csrf, 'X-Requested-With': 'XMLHttpRequest'},
            body: body ? JSON.stringify(body) : undefined
        }).then(function (r) {
            if (r.status === 401 || r.status === 419) { location.reload(); throw new Error('session'); }
            return r.json().then(function (j) {
                if (j && j.errors && !j.message_ok) { var k = Object.keys(j.errors)[0]; j = {ok: false, message: j.errors[k][0]}; }
                return j;
            }, function () { return {ok: false, message: 'Réponse inattendue du serveur (code ' + r.status + ').'}; });
        });
    }

    // ───────── menus déroulants ─────────
    function closeDD() { var o = document.querySelectorAll('.azv-dd.open'); for (var i = 0; i < o.length; i++) o[i].classList.remove('open'); }

    // ───────── fenêtre générique ─────────
    function modal(cls) {
        var ov = document.createElement('div'); ov.className = 'azv-ov';
        var box = document.createElement('div'); box.className = 'azv-modal ' + (cls || '');
        ov.appendChild(box); document.body.appendChild(ov); document.body.style.overflow = 'hidden';
        var m = {el: box, busy: false, onClose: null};
        function onKey(e) { if (e.key === 'Escape') m.close(); }
        m.close = function () {
            if (m.busy) return;
            document.removeEventListener('keydown', onKey);
            if (ov.parentNode) ov.parentNode.removeChild(ov);
            document.body.style.overflow = '';
            if (m.onClose) m.onClose();
        };
        document.addEventListener('keydown', onKey);
        ov.addEventListener('mousedown', function (e) { if (e.target === ov) m.close(); });
        box.addEventListener('click', function (e) { if (e.target.closest('[data-azv-close]')) m.close(); });
        return m;
    }
    function fail(m, msg) {
        m.el.innerHTML = '<div class="azv-mh"><div class="azv-mic azv-mic-red"><i class="fas fa-exclamation-triangle"></i></div><div><div class="azv-mt">Impossible de continuer</div></div><button class="azv-x" data-azv-close>&times;</button></div>' +
            '<div class="azv-mb"><div class="azv-alert azv-a-err"><i class="fas fa-times-circle"></i><div>' + esc(msg) + '</div></div></div>' +
            '<div class="azv-mf"><button class="azv-btn azv-ghost" data-azv-close>Fermer</button></div>';
    }
    function alertHtml(kind, icon, title, text) {
        return '<div class="azv-alert azv-a-' + kind + '"><i class="fas ' + icon + '"></i><div>' + (title ? '<b>' + esc(title) + '</b> ' : '') + text + '</div></div>';
    }

    // ═════════ VALIDER / EXPÉDIER ═════════
    function openValidate(id) {
        var m = modal('');
        m.el.innerHTML = '<div class="azv-load"><div class="azv-spin"></div><div>Chargement de l’aperçu…</div></div>';
        call('GET', url(C.preview, id)).then(function (d) {
            if (!d || !d.ok) { fail(m, (d && d.message) || 'Aperçu indisponible.'); return; }
            renderValidate(m, d, id);
        }).catch(function (e) { if (e && e.message !== 'session') fail(m, 'Connexion au serveur impossible.'); });
    }

    function renderValidate(m, d, id) {
        var cust = d.customer || {name: '', code: '', solde: 0, plafond: 0, blocked: false, particulier: false, term_days: null};
        var st = {mode: 'bl', qty: {}, date: d.today, busy: false, store: d.store_id};
        var saved = null; try { saved = localStorage.getItem('azv_mode'); } catch (e) {}
        st.mode = cust.particulier ? 'bl_invoice' : (saved === 'bl_invoice' ? 'bl_invoice' : 'bl');
        d.lines.forEach(function (l) { st.qty[l.id] = l.remaining; });

        var partial = d.state === 'partial';
        var title = partial ? 'Expédier le reste de la commande' : 'Valider la commande';
        var bls = d.bls.map(function (b) { return '<b>' + esc(b.numdoc) + '</b>'; }).join(', ');

        var rows = d.lines.map(function (l) {
            var done = l.remaining <= 0;
            return '<tr class="' + (done ? 'azv-done' : '') + '" data-lid="' + l.id + '">' +
                '<td class="azv-art"><b>' + esc(l.code) + '</b><small>' + esc(l.name) + '</small></td>' +
                '<td>' + qty(l.ordered) + '</td><td>' + (l.shipped > 0 ? qty(l.shipped) : '—') + '</td><td>' + (done ? '<span class="azv-pos"><i class="fas fa-check"></i></span>' : '<b>' + qty(l.remaining) + '</b>') + '</td>' +
                '<td>' + (done ? '—' : '<input type="text" inputmode="decimal" class="azv-q" value="' + qty(l.remaining).replace(/\s/g, '') + '" data-lid="' + l.id + '">') + '</td>' +
                '<td class="azv-stock">' + ((l.stock === null || done) ? '—' : '') + '</td>' +
                '<td class="azv-lt">' + (done ? '—' : '') + '</td></tr>';
        }).join('');

        // magasin de sortie (affiché seulement s'il y a plusieurs magasins)
        var storeHtml = '';
        if (d.stores && d.stores.length > 1) {
            storeHtml = '<div class="azv-store"><label for="azv-store">Magasin de sortie</label><select id="azv-store">' +
                d.stores.map(function (s) { return '<option value="' + s.id + '"' + (String(s.id) === String(st.store) ? ' selected' : '') + '>' + esc(s.name) + '</option>'; }).join('') +
                '</select><small style="color:#64748b">Le stock affiché est celui de ce magasin.</small></div>';
        }

        m.el.innerHTML =
            '<div class="azv-mh"><div class="azv-mic azv-mic-blue"><i class="fas fa-truck"></i></div>' +
            '<div><div class="azv-mt">' + esc(title) + ' ' + esc(d.order.numdoc) + '</div>' +
            '<div class="azv-ms">' + esc(cust.name) + ' (' + esc(cust.code) + ')' + (d.order.date ? ' · ' + esc(d.order.date) : '') + (d.order.vehicle ? ' · ' + esc(d.order.vehicle) : '') + '</div></div>' +
            '<button class="azv-x" data-azv-close aria-label="Fermer">&times;</button></div>' +
            '<div class="azv-mb">' +
              '<div id="azv-err"></div>' +
              '<div class="azv-kpis">' +
                '<div class="azv-kpi"><small>Commandé</small><b>' + qty(d.ordered) + '</b></div>' +
                '<div class="azv-kpi"><small>Déjà expédié</small><b>' + qty(d.shipped) + '</b></div>' +
                '<div class="azv-kpi"><small>Reste à expédier</small><b>' + qty(d.remaining) + '</b></div>' +
                (bls ? '<div class="azv-kpi"><small>BL existants</small><b style="font-size:.88rem">' + bls + '</b></div>' : '') +
              '</div>' +
              storeHtml +
              '<div id="azv-alerts"></div>' +
              '<div class="azv-tw"><table class="azv-t"><thead><tr><th>Article</th><th>Commandé</th><th>Expédié</th><th>Reste</th><th>À expédier</th><th>Stock (après)</th><th>Total HT</th></tr></thead><tbody>' + rows + '</tbody></table></div>' +
              '<div style="margin:-6px 0 14px"><button type="button" class="azv-link" id="azv-all">Tout le reste</button> &nbsp;·&nbsp; <button type="button" class="azv-link" id="azv-none">Aucune quantité</button></div>' +
              '<div class="azv-modes" id="azv-modes">' +
                '<label class="azv-mode' + (cust.particulier ? ' off' : '') + '" data-mode="bl"><input type="radio" name="azv-mode" value="bl"' + (cust.particulier ? ' disabled' : '') + '><b><i class="fas fa-truck"></i> BL seul</b><span>Le stock sort maintenant. Vous facturez plus tard, seul ou en regroupant plusieurs BL.</span></label>' +
                '<label class="azv-mode inv" data-mode="bl_invoice"><input type="radio" name="azv-mode" value="bl_invoice"><b><i class="fas fa-file-invoice-dollar"></i> BL + facture</b><span>Le BL est généré puis facturé tout de suite ; le solde du client augmente du total TTC.</span></label>' +
              '</div>' +
              '<div class="azv-inv" id="azv-inv">' +
                '<div><label>N° de facture</label><b>' + esc(d.next_invoice || 'automatique') + '</b><br><small style="color:#64748b">attribué à la génération</small></div>' +
                '<div><label>Date de facture</label><input type="date" id="azv-idate" value="' + esc(d.today) + '"></div>' +
                '<div><label>Échéance</label><b id="azv-due">—</b></div>' +
                '<div><label>Solde client après</label><b id="azv-solde">—</b></div>' +
              '</div>' +
              '<div class="azv-tot" id="azv-tot"></div>' +
            '</div>' +
            '<div class="azv-mf"><div class="azv-sum" id="azv-sum"></div><button class="azv-btn azv-ghost" data-azv-close>Annuler</button><button class="azv-btn azv-primary" id="azv-go"></button></div>';

        var box = m.el;
        function stockOf(l) {
            if (l.stock === null) return null;
            var v = l.stocks ? l.stocks[st.store] : undefined;
            return v === undefined ? 0 : v;
        }
        function lineById(lid) { for (var i = 0; i < d.lines.length; i++) if (String(d.lines[i].id) === String(lid)) return d.lines[i]; return null; }
        function calc() {
            var ht = 0, pcs = 0, any = false;
            d.lines.forEach(function (l) { var q = st.qty[l.id] || 0; if (l.remaining > 0 && q > 0) { ht += q * l.net_ht; pcs += q; any = true; } });
            var tva = ht * d.tva_rate / 100;
            return {ht: ht, tva: tva, ttc: ht + tva, pcs: pcs, any: any};
        }
        function dueText() {
            if (cust.term_days === null || cust.term_days === undefined) return '—';
            var p = (st.date || '').split('-'); if (p.length !== 3) return '—';
            var dt = new Date(parseInt(p[0], 10), parseInt(p[1], 10) - 1, parseInt(p[2], 10) + cust.term_days);
            return ('0' + dt.getDate()).slice(-2) + '/' + ('0' + (dt.getMonth() + 1)).slice(-2) + '/' + dt.getFullYear();
        }
        function refresh() {
            var t = calc();
            // lignes : stock après, total
            d.lines.forEach(function (l) {
                var tr = $('tr[data-lid="' + l.id + '"]', box); if (!tr || l.remaining <= 0) return;
                var q = st.qty[l.id] || 0;
                var sc = $('.azv-stock', tr);
                if (l.stock !== null) {
                    var after = stockOf(l) - q;
                    sc.innerHTML = qty(stockOf(l)) + ' → <span class="' + (after < 0 ? 'azv-neg' : 'azv-pos') + '">' + qty(after) + '</span>';
                }
                $('.azv-lt', tr).textContent = money(q * l.net_ht) + ' €';
            });
            // alertes
            var h = '';
            if (cust.blocked) h += alertHtml('err', 'fa-ban', 'Client bloqué.', 'Ce client est marqué « bloqué » : vérifiez avant d’expédier.');
            if (cust.particulier) h += alertHtml('info', 'fa-info-circle', '', 'Client particulier : la vente se fait en facture directe, un BL seul n’est pas possible.');
            var sp = d.lines.filter(function (l) { return l.remaining > 0 && (st.qty[l.id] || 0) > 0 && l.stock !== null && stockOf(l) < st.qty[l.id]; });
            if (sp.length) {
                h += alertHtml('warn', 'fa-exclamation-triangle', 'Stock insuffisant sur ' + sp.length + ' ligne(s).',
                    sp.slice(0, 4).map(function (l) { return esc(l.code) + ' (demandé ' + qty(st.qty[l.id]) + ', disponible ' + qty(stockOf(l)) + ')'; }).join(' · ') + (sp.length > 4 ? ' …' : '') + '<br>Vous pouvez continuer : le stock deviendra négatif.');
            }
            var loss = d.lines.filter(function (l) { return l.loss && l.remaining > 0 && (st.qty[l.id] || 0) > 0; });
            if (loss.length) h += alertHtml('warn', 'fa-chart-line', loss.length + ' ligne(s) vendue(s) à perte.', 'Le prix net est inférieur au coût d’achat (' + loss.slice(0, 4).map(function (l) { return esc(l.code); }).join(', ') + (loss.length > 4 ? ' …' : '') + ').');
            var soldeAfter = cust.solde + t.ttc;
            if (st.mode === 'bl_invoice' && cust.plafond > 0 && soldeAfter > cust.plafond) {
                h += alertHtml('warn', 'fa-hand-holding-usd', 'Plafond de crédit dépassé.', 'Solde après facture : ' + money(soldeAfter) + ' € pour un plafond de ' + money(cust.plafond) + ' €.');
            }
            if (!t.any) h += alertHtml('info', 'fa-info-circle', '', 'Saisissez au moins une quantité à expédier.');
            $('#azv-alerts', box).innerHTML = h;
            // totaux
            $('#azv-tot', box).innerHTML = '<span>Total HT <b>' + money(t.ht) + ' €</b></span><span>TVA (' + qty(d.tva_rate) + ' %) <b>' + money(t.tva) + ' €</b></span><span class="azv-ttc">Total TTC <b>' + money(t.ttc) + ' €</b></span>';
            // mode
            var modes = box.querySelectorAll('.azv-mode');
            for (var i = 0; i < modes.length; i++) {
                var on = modes[i].getAttribute('data-mode') === st.mode;
                modes[i].classList.toggle('on', on);
                modes[i].querySelector('input').checked = on;
            }
            $('#azv-inv', box).style.display = st.mode === 'bl_invoice' ? '' : 'none';
            $('#azv-due', box).textContent = dueText();
            $('#azv-solde', box).textContent = money(soldeAfter) + ' €';
            // bouton
            var go = $('#azv-go', box);
            var inv = st.mode === 'bl_invoice';
            go.className = 'azv-btn ' + (inv ? 'azv-green-btn' : 'azv-primary');
            if (!st.busy) go.innerHTML = inv ? '<i class="fas fa-file-invoice-dollar"></i> Générer le BL et la facture' : '<i class="fas fa-truck"></i> Générer le BL';
            go.disabled = st.busy || !t.any || (cust.particulier && !inv);
            $('#azv-sum', box).innerHTML = t.any ? '<b>' + qty(t.pcs) + '</b> pièce(s) · <b>' + money(t.ttc) + ' €</b> TTC' : '';
        }

        // saisie des quantités
        box.addEventListener('input', function (e) {
            var inp = e.target.closest('.azv-q'); if (!inp) return;
            var l = lineById(inp.getAttribute('data-lid')); if (!l) return;
            var v = num(inp.value); if (v < 0) v = 0; if (v > l.remaining) v = l.remaining;
            st.qty[l.id] = v; refresh();
        });
        box.addEventListener('focusout', function (e) {
            var inp = e.target.closest('.azv-q'); if (!inp) return;
            var l = lineById(inp.getAttribute('data-lid')); if (!l) return;
            inp.value = qty(st.qty[l.id]).replace(/\s/g, '');
        });
        function setAll(full) {
            d.lines.forEach(function (l) {
                st.qty[l.id] = full ? l.remaining : 0;
                var inp = $('.azv-q[data-lid="' + l.id + '"]', box); if (inp) inp.value = qty(st.qty[l.id]).replace(/\s/g, '');
            });
            refresh();
        }
        $('#azv-all', box).addEventListener('click', function () { setAll(true); });
        var storeSel = $('#azv-store', box);
        if (storeSel) storeSel.addEventListener('change', function () { st.store = storeSel.value; refresh(); });
        $('#azv-none', box).addEventListener('click', function () { setAll(false); });
        box.addEventListener('change', function (e) {
            if (e.target.name === 'azv-mode') { st.mode = e.target.value; refresh(); }
            if (e.target.id === 'azv-idate') { st.date = e.target.value; refresh(); }
        });

        // génération
        $('#azv-go', box).addEventListener('click', function () {
            var t = calc(); if (!t.any || st.busy) return;
            st.busy = true; m.busy = true; refresh();
            var go = $('#azv-go', box); go.innerHTML = '<span class="azv-spin"></span> Génération en cours…';
            $('#azv-err', box).innerHTML = '';
            var q = {}; d.lines.forEach(function (l) { if (l.remaining > 0) q[l.id] = st.qty[l.id] || 0; });
            try { localStorage.setItem('azv_mode', st.mode); } catch (e) {}
            call('POST', url(C.generate, id), {mode: st.mode, qty: q, invoice_date: st.mode === 'bl_invoice' ? st.date : null, store_id: st.store || null}).then(function (j) {
                st.busy = false; m.busy = false;
                if (j && j.ok) { success(m, j); return; }
                $('#azv-err', box).innerHTML = alertHtml('err', 'fa-times-circle', 'Génération impossible.', esc((j && j.message) || 'Erreur inconnue.'));
                box.querySelector('.azv-mb').scrollTop = 0; refresh();
            }).catch(function (e) {
                st.busy = false; m.busy = false;
                if (e && e.message === 'session') return;
                $('#azv-err', box).innerHTML = alertHtml('err', 'fa-times-circle', 'Connexion impossible.', 'Vérifiez le réseau puis réessayez : rien n’a été généré tant que ce message s’affiche sans confirmation.');
                refresh();
            });
        });
        refresh();
        var first = $('.azv-q', box); if (first) { first.focus(); first.select(); }
    }

    function success(m, j) {
        m.onClose = function () { location.reload(); };
        m.el.innerHTML =
            '<div class="azv-mh"><div class="azv-mic azv-mic-green"><i class="fas fa-check"></i></div><div><div class="azv-mt">Terminé</div></div><button class="azv-x" data-azv-close aria-label="Fermer">&times;</button></div>' +
            '<div class="azv-mb"><div class="azv-done"><div class="azv-ck"><i class="fas fa-check"></i></div><h4>' + esc(j.message) + '</h4><p>Le stock a été mis à jour.</p></div></div>' +
            '<div class="azv-mf">' +
              '<a class="azv-btn azv-ghost" target="_blank" href="' + esc(j.bl.print) + '"><i class="fas fa-print"></i> Imprimer le BL</a>' +
              (j.invoice ? '<a class="azv-btn azv-ghost" target="_blank" href="' + esc(j.invoice.print) + '"><i class="fas fa-print"></i> Imprimer la facture</a>' : '') +
              '<button class="azv-btn azv-primary" data-azv-close>Fermer</button></div>';
    }

    // ═════════ SUPPRIMER UN BROUILLON ═════════
    function openDelete(a) {
        var id = a.getAttribute('data-azv-delete');
        var m = modal('azv-sm');
        m.el.innerHTML =
            '<div class="azv-mh"><div class="azv-mic azv-mic-red"><i class="fas fa-trash-alt"></i></div><div><div class="azv-mt">Supprimer cette commande ?</div><div class="azv-ms">' + esc(a.getAttribute('data-numdoc')) + '</div></div><button class="azv-x" data-azv-close aria-label="Fermer">&times;</button></div>' +
            '<div class="azv-mb"><div id="azv-err"></div>' +
              '<div class="azv-sumgrid"><span>Client</span><b>' + esc(a.getAttribute('data-customer')) + '</b><span>Lignes</span><b>' + esc(a.getAttribute('data-lines')) + '</b><span>Total TTC</span><b>' + esc(a.getAttribute('data-total')) + ' €</b></div>' +
              alertHtml('warn', 'fa-exclamation-triangle', 'Suppression définitive.', 'La commande et toutes ses lignes seront effacées, sans possibilité de les récupérer. Le numéro ' + esc(a.getAttribute('data-numdoc')) + ' ne sera pas réutilisé.') +
            '</div>' +
            '<div class="azv-mf"><button class="azv-btn azv-ghost" data-azv-close>Annuler</button><button class="azv-btn azv-red-btn" id="azv-del"><i class="fas fa-trash-alt"></i> Supprimer définitivement</button></div>';
        var btn = $('#azv-del', m.el); btn.focus();
        btn.addEventListener('click', function () {
            if (m.busy) return; m.busy = true; btn.disabled = true; btn.innerHTML = '<span class="azv-spin"></span> Suppression…';
            call('DELETE', url(C.destroy, id)).then(function (j) {
                m.busy = false;
                if (j && j.ok) {
                    m.close(); toast(j.message);
                    var card = document.getElementById('azv-card-' + id);
                    if (card) { card.style.transition = 'opacity .35s, transform .35s'; card.style.opacity = '0'; card.style.transform = 'translateX(18px)'; setTimeout(function () { if (card.parentNode) card.parentNode.removeChild(card); }, 380); }
                    return;
                }
                btn.disabled = false; btn.innerHTML = '<i class="fas fa-trash-alt"></i> Supprimer définitivement';
                $('#azv-err', m.el).innerHTML = alertHtml('err', 'fa-times-circle', 'Suppression impossible.', esc((j && j.message) || 'Erreur inconnue.'));
            }).catch(function (e) {
                m.busy = false; if (e && e.message === 'session') return;
                btn.disabled = false; btn.innerHTML = '<i class="fas fa-trash-alt"></i> Supprimer définitivement';
                $('#azv-err', m.el).innerHTML = alertHtml('err', 'fa-times-circle', 'Connexion impossible.', 'Réessayez dans un instant.');
            });
        });
    }

    // ───────── clics ─────────
    document.addEventListener('click', function (e) {
        var t = e.target;
        var dd = t.closest('[data-azv-dd]');
        if (dd) { var p = dd.parentNode, was = p.classList.contains('open'); closeDD(); if (!was) p.classList.add('open'); e.preventDefault(); return; }
        closeDD();
        var v = t.closest('[data-azv-validate]');
        if (v) { e.preventDefault(); openValidate(v.getAttribute('data-azv-validate')); return; }
        var x = t.closest('[data-azv-delete]');
        if (x) { e.preventDefault(); openDelete(x); return; }
    });
})();
    </script>
    @endverbatim

    @include('partials.sales_group_delivery')
</body>
</html>

