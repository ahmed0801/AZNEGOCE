<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP - Créer un bon de livraison</title>
    <meta content="width=device-width, initial-scale=1.0, shrink-to-fit=no" name="viewport" />
    <link rel="icon" href="{{ asset('assets/img/kaiadmin/favicon.ico') }}" type="image/x-icon" />

    <!-- Fonts and Icons -->
    <script src="{{ asset('assets/js/plugin/webfont/webfont.min.js') }}"></script>
    <script>
        WebFont.load({
            google: { families: ["Public Sans:300,400,500,600,700"] },
            custom: {
                families: ["Font Awesome 5 Solid", "Font Awesome 5 Regular", "Font Awesome 5 Brands", "simple-line-icons"],
                urls: ["{{ asset('assets/css/fonts.min.css') }}"],
            },
            active: function () { sessionStorage.fonts = true; },
        });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/plugins.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/css/kaiadmin.min.css') }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        /* ============================================================
           TOUT LE CSS ORIGINAL EST CONSERVÉ INTACT
           ============================================================ */
        .card {
            border-radius: 8px;
            background: linear-gradient(135deg, #ffffff, #f8f9fa);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background: linear-gradient(135deg, #007bff, #0056b3);
            border-radius: 8px 8px 0 0;
        }
        .card h3 { font-size: 1.6rem; color: #007bff; font-weight: 600; }
        .card-body { padding: 1.5rem; }
        .btn-primary, .btn-success, .btn-danger, .btn-warning, .btn-outline-primary, .btn-outline-info {
            font-size: 0.9rem; padding: 0.5rem 1rem; border-radius: 6px; transition: all 0.3s ease;
        }
        .btn-primary:hover { background-color: #0056b3; box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3); }
        .btn-success:hover { background-color: #218838; box-shadow: 0 4px 10px rgba(40, 167, 69, 0.3); }
        .btn-danger:hover  { background-color: #c82333; box-shadow: 0 4px 10px rgba(200, 35, 51, 0.3); }
        .btn-warning:hover { background-color: #e0a800; box-shadow: 0 4px 10px rgba(255, 193, 7, 0.3); }
        .btn-outline-primary:hover { background-color: #007bff; color: #fff; box-shadow: 0 4px 10px rgba(0, 123, 255, 0.3); }
        .btn-outline-info:hover    { background-color: #17a2b8; color: #fff; box-shadow: 0 4px 10px rgba(23, 162, 184, 0.3); }
        .table { width: 100%; margin-bottom: 0; background-color: #fff; border-radius: 6px; overflow: hidden; }
        .table th, .table td { text-align: left; vertical-align: middle; padding: 0.5rem; font-size: 0.85rem; }
        .table thead { background: #f8f9fa; }
        .table-striped tbody tr:nth-child(odd) { background-color: #f2f2f2; }
        .table-responsive { max-height: 350px; overflow-y: auto; }
        .form-control, .select2-container--default .select2-selection--single {
            border-radius: 6px; border: 1px solid #ced4da; padding: 0.4rem; font-size: 0.9rem; min-width: 80px;
        }
        .form-control.quantity, .form-control.unit_price_ht, .form-control.remise { width: 100px; font-size: 0.9rem; }
        .form-control.order_date { width: 150px; font-size: 0.85rem; padding: 0.3rem; }
        .select2-container--default .select2-selection--single .select2-selection__rendered { line-height: 1.8rem; }
        .form-label { font-weight: 600; color: #343a40; font-size: 0.9rem; }
        #customer_details { background: #f8f9fa; border-radius: 6px; padding: 1rem; box-shadow: inset 0 2px 4px rgba(0,0,0,0.05); }
        #search_results { background: #eaf3fcff; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); max-height: 180px; overflow-y: auto; }
        #search_results div:hover { background: #e9ecef; cursor: pointer; }
        .total-display { background: #f8f9fa; border-radius: 6px; padding: 0.8rem; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .table-text-small th, .table-text-small td, .table-text-small input,
        .table-text-small button, .table-text-small span, .table-text-small svg { font-size: 0.8rem !important; }
        .table-text-small th { font-size: 0.75rem !important; }
        .badge-very-sm { font-size: 0.5rem; padding: 0.1em 0.2em; vertical-align: middle; }
        .modal-md { max-width: 1000px; }
        @media (max-width: 768px) {
            .table-responsive { max-height: none; }
            .table th, .table td { font-size: 0.75rem; padding: 0.4rem; }
            .form-control.quantity, .form-control.unit_price_ht, .form-control.remise { width: 80px; font-size: 0.8rem; }
            .form-control.order_date { width: 100%; font-size: 0.8rem; }
            .btn-primary, .btn-success, .btn-danger, .btn-warning, .btn-outline-primary, .btn-outline-info { padding: 0.4rem 0.8rem; font-size: 0.8rem; }
            .card-body { padding: 1rem; }
            .modal-md { max-width: 90%; }
        }
        .small-text { font-size: 0.95em; }
        #balanceSummary .card { box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        #balanceSummary .card-title { font-size: 1.1rem; font-weight: bold; }
        .balance-btn { min-width: 100px; }
        .select2-results__option--disabled { color: #999 !important; background-color: #f8f9fa !important; cursor: not-allowed; }
        .select2-container--default .select2-selection--single.vehicle-empty .select2-selection__rendered { color: #999; font-style: italic; }
        #vehicle_group { display: none; }
        #vehicle_id.select2-container { width: 100% !important; }
        .select2-container--default .select2-selection--single { height: 34px; line-height: 34px; }
        .select2-container--default .select2-selection--single .select2-selection__arrow { height: 34px; }
        .select2-results__option--all-customers { font-weight: bold; color: #007bff; }
        #vehicle_id option[value=""] { font-style: italic; color: #6c757d !important; }
        .purchase-price-block { font-size: 0.82rem; line-height: 1.2; }
        .net-price { min-width: 70px; font-weight: 600; color: #28a745 !important; }
        .margin-display { font-weight: 600; }

        /* Champs numériques compacts */
        #lines_table .quantity, #lines_table .unit_price_ht, #lines_table .unit_price_ttc,
        #lines_table .remise, #lines_table .cost-price-input, #lines_table .purchase-discount {
            width: 62px !important; min-width: 62px !important; max-width: 62px !important;
            padding: 0.25rem 0.35rem !important; font-size: 0.80rem !important; text-align: center;
        }
        @media (max-width: 768px) {
            #lines_table .quantity, #lines_table .unit_price_ht, #lines_table .unit_price_ttc,
            #lines_table .remise, #lines_table .cost-price-input, #lines_table .purchase-discount {
                width: 55px !important; min-width: 55px !important; font-size: 0.75rem !important; padding: 0.2rem 0.3rem !important;
            }
        }
        #lines_table td.text-right, #lines_table th.text-center { text-align: center !important; }
        #lines_table th:nth-child(5), #lines_table td:nth-child(5),
        #lines_table th:nth-child(12), #lines_table td:nth-child(12) { width: 70px; min-width: 70px; }
        #lines_table th:nth-child(6), #lines_table td:nth-child(6),
        #lines_table th:nth-child(7), #lines_table td:nth-child(7),
        #lines_table th:nth-child(8), #lines_table td:nth-child(8),
        #lines_table th:nth-child(9), #lines_table td:nth-child(9) {
            width: 70px !important; min-width: 70px !important;
        }
        #lines_table thead th {
            padding: 0.35rem 0.5rem !important;
            font-size: 0.80rem !important;
            font-weight: 600;
            vertical-align: middle;
            line-height: 1.2;
            height: 42px !important;
            position: sticky;
            top: 0;
            z-index: 2;
            background: #1a2b4a !important;
        }
        #lines_table th.py-1, #lines_table td.py-1 { padding-top: 0.35rem !important; padding-bottom: 0.35rem !important; }
        #lines_table thead tr { height: 42px !important; }
        #lines_table thead { border-bottom: 2px solid rgba(255,255,255,0.2); }


        /* ============================================================
           PATCH 1 — BANDEAU CLIENT : une ligne compacte
           Remplace le grand bloc #customer_details
           ============================================================ */
        #customer_details { display: none !important; } /* masqué, remplacé par le bandeau */

        #customer_banner {
            display: none;
            background: #f0f7ff;
            border: 1px solid #b8d4f0;
            border-left: 4px solid #0056b3;
            border-radius: 5px;
            padding: 5px 12px;
            margin-bottom: 10px;
            align-items: center;
            flex-wrap: wrap;
            gap: 0 14px;
            font-size: 0.82rem;
            line-height: 1.8;
        }
        #customer_banner .cb-name  { font-weight: 700; color: #003a80; font-size: 0.88rem; }
        #customer_banner .cb-sep   { color: #aac4e0; margin: 0 2px; }
        #customer_banner .cb-label { color: #666; }
        #customer_banner .cb-val   { font-weight: 600; color: #222; }
        #customer_banner .cb-solde-pos { font-weight: 700; color: #1a7a3a; }
        #customer_banner .cb-solde-neg { font-weight: 700; color: #c0200d; }
        #customer_banner .cb-balance-btn {
            font-size: 0.75rem; padding: 1px 9px; border-radius: 4px;
            border: 1px solid #9bb8d4; background: #fff; color: #185FA5; cursor: pointer;
            transition: all 0.15s; white-space: nowrap;
        }
        #customer_banner .cb-balance-btn:hover { background: #185FA5; color: #fff; }

        /* ============================================================
           PATCH 3 — FILTRES MARQUE & FOURNISSEUR MODERNES
           ============================================================ */
        #filter_supplier_wrap,
        #filter_brand_wrap {
            display: inline-flex;
            align-items: center;
        }
        #filter_supplier_wrap select,
        #filter_brand_wrap select {
            transition: border-color .15s, box-shadow .15s;
        }
        #filter_supplier_wrap select:hover {
            border-color: #c07a00 !important;
            box-shadow: 0 0 0 2px rgba(240,165,0,0.15);
        }
        #filter_supplier_wrap select:focus {
            border-color: #c07a00 !important;
            box-shadow: 0 0 0 3px rgba(240,165,0,0.25);
            outline: none;
        }
        #filter_brand_wrap select:hover {
            border-color: #1a7a3a !important;
            box-shadow: 0 0 0 2px rgba(40,167,69,0.15);
        }
        #filter_brand_wrap select:focus {
            border-color: #1a7a3a !important;
            box-shadow: 0 0 0 3px rgba(40,167,69,0.25);
            outline: none;
        }
        #search_item:focus {
            background: #fff !important;
            border-color: #007bff !important;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.12) !important;
            outline: none;
        }


        /* ============================================================
           PATCH 2 — RÉFÉRENCE & DÉSIGNATION plus lisibles,
           même hauteur de ligne (on ne touche pas aux autres colonnes)
           ============================================================ */

        /* Colonne Référence : monospace gras, bleu, plus grand */
        #lines_table td:nth-child(1) {
            min-width: 0;
            max-width: 130px;
            width: 120px;
        }
        #lines_table td:nth-child(1) .ref-code {
            display: block;
            font-family: 'Courier New', Consolas, monospace;
            font-weight: 900;
            font-size: 1.08rem;
            color: #0040c0;
            letter-spacing: 0.05em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 145px;
            line-height: 1.35;
            background: #eef4ff;
            padding: 2px 6px;
            border-radius: 3px;
            border-left: 3px solid #0040c0;
        }

        /* Colonne Désignation : plus grande, wrap autorisé */
        #lines_table td:nth-child(2) {
            min-width: 160px;
            max-width: 240px;
        }
        #lines_table td:nth-child(2) .des-name {
            display: block;
            font-weight: 700;
            font-size: 0.88rem;        /* ← plus grand que le 0.80 de base */
            color: #111;
            line-height: 1.35;
            white-space: normal;       /* ← autorise le retour à la ligne */
            word-break: break-word;
        }

        /* Ligne de tableau : hauteur min légèrement augmentée pour respirer */
        #lines_table tbody tr { height: auto !important; }
        #lines_table tbody td { padding: 5px 6px !important; vertical-align: middle; }

    
        /* ============================================================
           REFONTE PAGE CRÉATION — en-tête, recherche, tableau, barre d'actions
           ============================================================ */
        .lh-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
        .lh-title{margin:0;font-weight:700;display:flex;align-items:center;gap:.5rem}
        .lh-btns{display:flex;flex-wrap:wrap;gap:.5rem}
        .lh-btns .btn,.lh-filters .btn{height:38px;display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:0 1rem;font-size:.88rem;font-weight:600;border-radius:8px;white-space:nowrap;margin:0}
        .lh-btns .dropdown{position:relative}
        .lh-filters{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:.5rem}
        .lh-filters .lh-field{flex:1 1 150px;min-width:130px;position:relative}
        .lh-filters .lh-wide{flex:2 1 260px}
        .lh-filters .lh-field i.lh-ico{position:absolute;left:.8rem;top:50%;transform:translateY(-50%);color:#9ca3af;font-size:.8rem;pointer-events:none;z-index:2}
        .lh-filters .form-control{height:38px;border-radius:8px;font-size:.88rem}
        .lh-filters #search_item{padding-left:2.1rem;background:#e8f4fd;border:1.5px solid #90c0e8}
        .lh-filters #search_item:focus{background:#fff;border-color:#007bff;box-shadow:0 0 0 3px rgba(0,123,255,.12);outline:none}
        .lh-filters .select2-container{width:100%!important}
        .lh-filters .select2-container--default .select2-selection--single{height:38px;border-radius:8px;display:flex;align-items:center}
        .lh-filters .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:36px;font-size:.88rem;padding-left:.6rem}
        .lh-filters .select2-container--default .select2-selection--single .select2-selection__arrow{height:36px}
        /* Barre de recherche compacte : la recherche fait la moitié de l'ancienne largeur, les filtres sont étroits et alignés */
        .lh-filters.lh-compact{flex-wrap:wrap;gap:.5rem;margin-bottom:.4rem}
        .lh-filters.lh-compact .lh-search{flex:0 0 280px;width:280px;min-width:200px}
        .lh-filters.lh-compact .lh-f{flex:0 0 150px;width:150px;min-width:120px}
        .lh-filters.lh-compact .lh-actions-right{margin-left:auto;display:inline-flex;gap:.5rem}
        .lh-filters.lh-compact #filter_reset{padding:0 .8rem}
        @media (max-width:768px){
            .lh-filters.lh-compact .lh-search{flex:1 1 100%;width:100%}
            .lh-filters.lh-compact .lh-f{flex:1 1 45%;width:auto}
            .lh-filters.lh-compact .lh-actions-right{margin-left:0;width:100%}
        }
        /* Compléter la réparation : cartes compactes sur 2 lignes, référence en avant */
        .cp-panel{border:1.5px solid #f6d77a;background:linear-gradient(135deg,#fffdf3,#fff8e1);border-radius:10px;padding:.3rem .6rem .4rem;margin-bottom:.5rem}
        .cp-head{display:flex;align-items:center;justify-content:space-between;gap:.5rem;margin-bottom:.25rem}
        .cp-title{font-weight:700;color:#8a6100;font-size:.84rem}
        .cp-title i{color:#f0a500;margin-right:.3rem}
        .cp-title small{font-weight:400;color:#8c7a4a;margin-left:.5rem;font-size:.72rem}
        .cp-head-btns{display:inline-flex;gap:.35rem}
        .cp-head-btns .btn{padding:.1rem .5rem;font-size:.74rem;line-height:1.5}
        .cp-cards{display:flex;gap:.45rem;overflow-x:auto;padding:.2rem .2rem .1rem 0}
        .cp-card{flex:0 0 330px;background:#fff;border:1px solid #ecd9a0;border-radius:8px;padding:.3rem .5rem;position:relative;display:flex;flex-direction:column;gap:.15rem;cursor:pointer;min-width:0}
        .cp-card:hover{border-color:#f0a500;box-shadow:0 1px 6px rgba(240,165,0,.25)}
        .cp-l1,.cp-l2{display:flex;align-items:center;gap:.4rem;min-width:0}
        .cp-ref{flex:0 0 auto;font-weight:800;font-size:.84rem;color:#111827;letter-spacing:.2px;white-space:nowrap}
        .cp-name{flex:1 1 auto;min-width:0;font-size:.72rem;color:#6b7280;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .cp-price{flex:0 0 auto;font-weight:700;color:#0f5132;font-size:.8rem;white-space:nowrap}
        .cp-why{flex:1 1 auto;min-width:0;font-size:.68rem;color:#8a6100;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .cp-why b{color:#b45309}
        .cp-stk{flex:0 0 auto;font-size:.64rem;color:#9ca3af;white-space:nowrap}
        .cp-add{flex:0 0 auto;height:22px;padding:0 .5rem;font-size:.7rem;font-weight:700;border-radius:6px;line-height:20px}
        .cp-x{position:absolute;top:-6px;right:-5px;width:16px;height:16px;border:0;border-radius:50%;background:#e5e7eb;color:#6b7280;font-size:.75rem;line-height:15px;padding:0;cursor:pointer;display:none}
        .cp-card:hover .cp-x{display:block}
        .cp-x:hover{background:#dc2626;color:#fff}
        /* Dernier prix vendu à ce client (sous la désignation) */
        .lp-hint{display:block;width:fit-content;max-width:100%;white-space:nowrap;margin-top:3px;padding:1px .5rem;border-radius:5px;font-size:.7rem;line-height:1.35;cursor:pointer;border:1px solid transparent}
        .lp-hint .lp-t{font-weight:700}
        .lp-lbl{margin-top:2px;font-size:.64rem;font-weight:700;line-height:1.15;white-space:normal;cursor:pointer}
        .lp-lbl.same{color:#157347;cursor:default}
        .lp-lbl.up{color:#0a58ca}
        .lp-lbl.down{color:#b45309}
        .lp-hint .lp-s{font-weight:700;margin-left:.3rem}
        .lp-hint .lp-a{margin-left:.3rem;font-weight:700}
        .lp-hint.same{background:#e8f7ee;color:#157347;cursor:default}
        .lp-hint.up{background:#e7f1ff;color:#0a58ca;border-color:#cfe0ff}
        .lp-hint.down{background:#fff1e0;color:#b45309;border-color:#fde0b8}
        .lp-hint.up:hover,.lp-hint.down:hover{filter:brightness(.95)}
        .lh-check{display:inline-flex;align-items:center;gap:.4rem;margin:0;height:38px;font-size:.88rem;font-weight:600;cursor:pointer;user-select:none}
        .lh-check input{width:16px;height:16px;margin:0}
        .sr-hint{font-size:.74rem;color:#6b7280;margin:0 0 .35rem .2rem}
        #search_results{max-height:300px}
        #search_results:empty{display:none}
        #search_results .sr-item{display:block;padding:.45rem .7rem;border-bottom:1px solid #dbe7f5;cursor:pointer;line-height:1.5}
        #search_results .sr-item:hover,#search_results .sr-item.active{background:#dbeafe}
        #search_results .sr-item.active{outline:2px solid #3b82f6;outline-offset:-2px}
        #search_results .sr-empty:hover{background:transparent;cursor:default}
        #search_results .sr-main,#search_results .sr-sub{display:block}
        #search_results .sr-sub{font-size:.8rem;margin-top:.15rem}
        #search_results .sr-price{font-weight:700;color:#0f5132}
        #search_results .sr-name{font-weight:600}
        #lines_table th:nth-child(3),#lines_table td:nth-child(3){min-width:285px}
        #lines_table .pp-block{font-size:.8rem}
        #lines_table .pp-r1,#lines_table .pp-r2{display:flex;align-items:center;gap:6px}
        #lines_table .pp-r2{margin-top:4px}
        #lines_table .pp-cost{width:auto;flex:0 0 auto;flex-wrap:nowrap}
        #lines_table .pp-disc{width:auto;flex:0 0 auto;flex-wrap:nowrap}
        #lines_table .pp-r1 .input-group-text,#lines_table .pp-disc .input-group-text{padding:0 .4rem;font-size:.75rem}
        #lines_table .pp-r2 .select2-container{flex:1 1 auto;min-width:110px;max-width:150px}
        #lines_table .pp-r2 .select2-container--default .select2-selection--single{height:30px;line-height:28px}
        #lines_table .pp-r2 .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:28px;font-size:.75rem}
        #lines_table .pp-r2 .select2-container--default .select2-selection--single .select2-selection__arrow{height:28px}
        #lines_table .pp-margin{white-space:nowrap;font-size:.78rem;color:#6b7280}
        #lines_table .net-price{min-width:64px;white-space:nowrap}

        /* Ligne Client / Véhicule / Date */
        .top-row .form-label{font-size:.82rem}
        .top-row .select2-container--default .select2-selection--single{height:38px;border-radius:8px;display:flex;align-items:center}
        .top-row .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:36px;padding-left:.6rem}
        .top-row .select2-container--default .select2-selection--single .select2-selection__arrow{height:36px}
        .top-row .form-control.order_date{width:100%;height:38px!important;min-height:38px;border-radius:8px;font-size:.88rem;padding:0 .6rem;line-height:36px}
        .vg-row{display:flex;align-items:center;gap:.5rem;flex-wrap:nowrap}
        .vg-plate{flex:0 0 auto;width:178px;flex-wrap:nowrap}
        .vg-plate .form-control{min-width:0;height:38px;border-radius:8px 0 0 8px;border:2px solid #1f2937;font-weight:800;letter-spacing:.08em;text-transform:uppercase;text-align:center;font-size:.9rem;padding:0 .4rem;background:#f9fafb}
        .vg-plate .form-control::placeholder{font-weight:500;letter-spacing:.03em;color:#9ca3af}
        .vg-plate .btn{height:38px;width:40px;padding:0;border-radius:0 8px 8px 0;display:inline-flex;align-items:center;justify-content:center;gap:.25rem}
        .vg-row #vehicle_id{flex:1 1 160px;min-width:0;height:38px;border-radius:8px}
        .vg-row .select2-container{flex:1 1 160px;min-width:0;width:auto!important}
        .vg-actions{display:flex;flex:0 0 auto;gap:.35rem;flex-wrap:nowrap}
        .vg-actions .btn{height:38px;min-width:42px;padding:0 .7rem;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;gap:.3rem;margin:0}
        .vg-actions a.btn[disabled]{opacity:.45;pointer-events:none}
        @media (max-width:991px){.vg-row{flex-wrap:wrap}.vg-row .select2-container,.vg-row #vehicle_id{flex:1 1 100%}}
        /* Liste résultats : sélection claire */
        #search_results{position:relative}
        #search_results .sr-item{position:relative;border-left:5px solid transparent;padding-right:6rem}
        #search_results .sr-item:hover{background:#eef5ff}
        #search_results .sr-item.active{background:#cfe3ff;border-left-color:#0d6efd;outline:none}
        #search_results .sr-item.active::after{content:"\21B5  Entrée";position:absolute;right:.7rem;top:.5rem;font-size:.72rem;font-weight:700;color:#fff;background:#0d6efd;border-radius:6px;padding:2px 8px}
        #lines_table th:nth-child(6),#lines_table td:nth-child(6),#lines_table th:nth-child(7),#lines_table td:nth-child(7){width:92px!important;min-width:92px!important}
        #lines_table .unit_price_ht,#lines_table .unit_price_ttc{width:80px!important;min-width:80px!important;max-width:80px!important}
        .lh-actionbar{position:sticky;bottom:0;z-index:20;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-top:.75rem;padding:.7rem 1rem;background:#fff;border:1px solid #dbe3ee;border-radius:10px;box-shadow:0 -4px 14px rgba(0,0,0,.08)}
        .lh-actionbar .ab-totals{display:flex;gap:1.5rem;align-items:baseline;font-size:1.05rem}
        .lh-actionbar .ab-totals b{font-size:1.25rem}
        .lh-actionbar .ab-btns{display:flex;flex-wrap:wrap;gap:.5rem}
        .lh-actionbar .ab-btns .btn{height:42px;min-width:150px;display:inline-flex;align-items:center;justify-content:center;gap:.45rem;padding:0 1rem;font-size:.9rem;font-weight:600;border-radius:8px;margin:0;white-space:nowrap}
        .lh-actionbar .ab-btns .btn small{font-weight:500;opacity:.85}
        @media (max-width:768px){.lh-actionbar .ab-btns .btn{flex:1 1 45%;min-width:0}}
    </style>
<script src="{{ asset('assets/js/sales-discount-rules.js') }}"></script>
</head>
<body>
<div class="wrapper sidebar_minimize">

    <!-- ═══════════ SIDEBAR ORIGINALE (data-toggle Bootstrap 4) ═══════════ -->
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
    <!-- End Sidebar -->

    <div class="main-panel">
        <div class="main-header">
            <div class="main-header-logo">
                <div class="logo-header" data-background-color="dark">
                    <a href="/" class="logo"><img src="{{ asset('assets/img/logop.png') }}" alt="navbar brand" class="navbar-brand" height="20" /></a>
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
                        <!-- Quick Actions -->
                        <li class="nav-item topbar-icon dropdown hidden-caret">
                            <a class="nav-link" data-bs-toggle="dropdown" href="#" aria-expanded="false"><i class="fas fa-layer-group"></i></a>
                            <div class="dropdown-menu quick-actions animated fadeIn">
                                <div class="quick-actions-header"><span class="title mb-1">Actions Rapides</span></div>
                                <div class="quick-actions-scroll scrollbar-outer">
                                    <div class="quick-actions-items">
                                        <div class="row m-0">
                                            <a class="col-6 col-md-4 p-0" href="/articles"><div class="quick-actions-item"><div class="avatar-item bg-success rounded-circle"><i class="fas fa-sitemap"></i></div><span class="text">Articles</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/customers"><div class="quick-actions-item"><div class="avatar-item bg-primary rounded-circle"><i class="fas fa-users"></i></div><span class="text">Clients</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/suppliers"><div class="quick-actions-item"><div class="avatar-item bg-secondary rounded-circle"><i class="fas fa-user-tag"></i></div><span class="text">Fournisseurs</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/delivery_notes/list"><div class="quick-actions-item"><div class="avatar-item bg-danger rounded-circle"><i class="fa fa-cart-plus"></i></div><span class="text">Commandes Ventes</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/salesinvoices"><div class="quick-actions-item"><div class="avatar-item bg-warning rounded-circle"><i class="fas fa-file-invoice-dollar"></i></div><span class="text">Factures Ventes</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/generalaccounts"><div class="quick-actions-item"><div class="avatar-item bg-info rounded-circle"><i class="fas fa-money-check-alt"></i></div><span class="text">Plan Comptable</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/purchases/list"><div class="quick-actions-item"><div class="avatar-item bg-success rounded-circle"><i class="fa fa-cart-plus"></i></div><span class="text">Commandes Achats</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/invoices"><div class="quick-actions-item"><div class="avatar-item bg-primary rounded-circle"><i class="fas fa-file-invoice-dollar"></i></div><span class="text">Factures Achats</span></div></a>
                                            <a class="col-6 col-md-4 p-0" href="/paymentlist"><div class="quick-actions-item"><div class="avatar-item bg-secondary rounded-circle"><i class="fas fa-credit-card"></i></div><span class="text">Paiements</span></div></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                        <!-- Profil -->
                        <li class="nav-item topbar-user dropdown hidden-caret">
                            <a class="dropdown-toggle profile-pic" data-bs-toggle="dropdown" href="#" aria-expanded="false">
                                <div class="avatar-sm"><img src="{{ asset('assets/img/avatar.png') }}" alt="..." class="avatar-img rounded-circle" /></div>
                                <span class="profile-username"><span class="fw-bold">{{ Auth::user()->name }}</span></span>
                            </a>
                            <ul class="dropdown-menu dropdown-user animated fadeIn">
                                <div class="dropdown-user-scroll scrollbar-outer">
                                    <li>
                                        <div class="user-box">
                                            <div class="avatar-lg"><img src="{{ asset('assets/img/avatar.png') }}" alt="image profile" class="avatar-img rounded" /></div>
                                            <div class="u-text">
                                                <h4>{{ Auth::user()->name }}</h4>
                                                <p class="text-muted">{{ Auth::user()->email }}</p>
                                                <a href="/setting" class="btn btn-xs btn-secondary btn-sm">Paramétres</a>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="dropdown-divider"></div>
                                        <form action="{{ route('logout.admin') }}" method="POST" style="display:inline;">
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
                    <div class="alert alert-danger">{!! session('error') !!}</div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="lh-bar">
                            <h4 class="lh-title"><i class="fas fa-file-invoice text-primary"></i> Créer un Document de Vente</h4>
                            <div class="lh-btns">
                                <button type="button" id="openCreateCustomerModal" class="btn btn-success">
                                    <i class="fas fa-user-plus"></i> Nouveau client
                                </button>
                                <a href="/customers"
                                   onclick="window.open(this.href,'popupWindow','width=1300,height=700,scrollbars=yes'); return false;"
                                   class="btn btn-outline-primary">
                                    <i class="fas fa-users"></i> Liste des clients
                                </a>
                                <a href="/articles"
                                   onclick="window.open(this.href,'popupWindow','width=1300,height=700,scrollbars=yes'); return false;"
                                   class="btn btn-outline-success">
                                    <i class="fas fa-boxes"></i> Liste des articles
                                </a>
                                <div class="dropdown">
                                    <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-external-link-alt"></i> Externe
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="https://destockpiecesauto.autodata.fr/databox.php#vehicule/immat" target="_blank" rel="noopener">DataBox</a></li>
                                        <li><a class="dropdown-item" href="https://aznegoce.inoshop.net/search" target="_blank" rel="noopener">AZ</a></li>
                                        <li><a class="dropdown-item" href="https://apcat.eu/" target="_blank" rel="noopener">AP</a></li>
                                        <li><a class="dropdown-item" href="https://ottogo.inoshop.net/search" target="_blank" rel="noopener">OttoGo</a></li>
                                        <li><a class="dropdown-item" href="https://ksdistribpro.fr/index.php" target="_blank" rel="noopener">KS Distrib</a></li>
                                        <li><a class="dropdown-item" href="https://mymga.fr/" target="_blank" rel="noopener">MyMGA</a></li>
                                        <li><a class="dropdown-item" href="https://formule1.acrgroup.fr/CCDISP.HTM" target="_blank" rel="noopener">Formule 1</a></li>
                                        <li><a class="dropdown-item" href="https://www.idlp.fr/" target="_blank" rel="noopener">IDLP</a></li>
                                        <li><a class="dropdown-item" href="https://shopgroupeidlp.fr:5083/CCDISP.HTM" target="_blank" rel="noopener">Shop IDLP</a></li>
                                        <li><a class="dropdown-item" href="http://siteweb.cal92.fr/" target="_blank" rel="noopener">CAL92</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
<form action="{{ route('sales.delivery.store') }}" method="POST" id="salesForm" novalidate>
                            @csrf
                            <div class="row top-row mb-2">
                                <div class="col-lg-4 col-12 mb-2">
                                    <label class="form-label mb-1">Client</label>
                                    <select name="customer_id" id="customer_id" class="form-control select2" required>
                                        <option value="" disabled selected>Sélectionner un client</option>
                                        <option value="%%%" data-select2-id="all-customers">Récupérer tous les clients</option>
                                    </select>
                                    <input type="hidden" name="tva_rate" id="tva_rate" value="0">
                                </div>

                                <div class="col-lg-6 col-12 mb-2" id="vehicle_group" style="display:none;">
                                    <label class="form-label mb-1">
                                        Véhicule
                                        <span class="text-muted fw-normal fs-sm">(automatique via la plaque d'immatriculation)</span>
                                    </label>
                                    <div class="vg-row">
                                        <div class="input-group vg-plate">
                                            <input type="text" id="plate_search" class="form-control" placeholder="AB-123-CD" autocomplete="off" maxlength="12" title="Plaque d'immatriculation">
                                            <button type="button" id="searchByPlateBtn" class="btn btn-outline-primary" title="Rechercher la plaque">
                                                <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                                                <i class="fas fa-search"></i>
                                            </button>
                                        </div>
                                        <select name="vehicle_id" id="vehicle_id" class="form-select select2-vehicle" data-placeholder="Sélectionner un véhicule...">
                                            <option value="">Aucun véhicule</option>
                                        </select>
                                        <div class="vg-actions">
                                            <button type="button" class="btn btn-success" id="openVehicleModal" title="Créer un véhicule manuel">
                                                <i class="fas fa-plus"></i><i class="fas fa-car"></i> <small style="font-size:.72rem;font-weight:700;white-space:nowrap">Véhicule manuel</small>
                                            </button>
                                            <a href="javascript:void(0)" id="loadCatalogBtn" class="btn btn-primary" disabled title="Catalogue du véhicule">
                                                <i class="fas fa-book-open"></i>
                                            </a>
                                            <a href="javascript:void(0)" id="viewHistoryBtn" class="btn btn-secondary" disabled title="Historique du véhicule">
                                                <i class="fas fa-history"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-2 col-12 mb-2">
                                    <label class="form-label mb-1">Date</label>
                                    <input type="date" name="order_date" id="order_date" value="{{ now()->format('Y-m-d') }}" class="form-control order_date" required>
                                </div>
                            </div>

                            {{-- ═══ PATCH 1 : BANDEAU CLIENT UNE LIGNE (remplace #customer_details) ═══ --}}
                            <div id="customer_banner" style="display:none;">
                                <span class="cb-name" id="cb_name">—</span>
                                <span class="cb-sep">|</span>
                                <span><span class="cb-label">Type : </span><span class="cb-val" id="cb_type">—</span></span>
                                <span class="cb-sep">|</span>
                                <span><span class="cb-label">TVA : </span><span class="cb-val" id="cb_tva">—</span>%</span>
                                <span class="cb-sep">|</span>
                                <span>
                                    <button type="button" class="cb-balance-btn" id="balanceBtn" data-customer-id="" data-customer-name="" disabled>
                                        <i class="fas fa-balance-scale" style="font-size:0.72rem;"></i>
                                        Solde : <span id="cb_solde" class="cb-solde-pos">0,00 €</span>
                                    </button>
                                </span>
                                <span class="cb-sep">|</span>
                                <span style="font-size:0.78rem; color:#555;">
                                    <i class="fas fa-envelope" style="font-size:0.70rem;"></i> <span id="cb_email">—</span>
                                    &nbsp;<i class="fas fa-phone" style="font-size:0.70rem;"></i> <span id="cb_phone">—</span>
                                </span>
                            </div>

                            {{-- Ancien #customer_details conservé pour compatibilité JS mais masqué --}}
                            <div class="mb-3" id="customer_details" style="display:none;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Client:</strong> <span id="customer_code"></span> - <span id="customer_name"></span> / <strong>Type:</strong> <span id="customer_type"></span> &#8594; <strong>TVA:</strong> <span id="customer_tva"></span>%</p>
                                        <p><strong>Email:</strong> <span id="customer_email"></span> &#8594; <strong>Téléphones :</strong> <span id="customer_phone1"></span> / <span id="customer_phone2"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Adresse:</strong> <span id="customer_address"></span></p>
                                        <p>
                                            <strong>Solde:</strong>
                                            <button type="button" class="btn btn-outline-info btn-sm balance-btn" id="balanceBtnOld" data-customer-id="" data-customer-name="" disabled>
                                                <i class="fas fa-balance-scale me-1"></i> <span id="customer_balance">0,00 €</span>
                                            </button>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- RECHERCHE ARTICLE --}}
                            <div class="mb-2">
                                {{-- Une seule barre : recherche → Marque → Fournisseur → Famille → Sous-famille → options → actions --}}
                                <div class="lh-filters lh-compact">
                                    <div class="lh-field lh-search">
                                        <i class="fas fa-search lh-ico"></i>
                                        <input type="text" id="search_item" class="form-control"
                                               placeholder="Référence, désignation… (4 car. min.)" autocomplete="off">
                                    </div>
                                    <div class="lh-field lh-f">
                                        <select id="filter_brand" class="form-control">
                                            <option value="">Marque</option>
                                        </select>
                                    </div>
                                    <div class="lh-field lh-f">
                                        <select id="filter_supplier_brand" class="form-control">
                                            <option value="">Fournisseur</option>
                                        </select>
                                    </div>
                                    <div class="lh-field lh-f">
                                        <select id="filter_category" class="form-control">
                                            <option value="">Famille</option>
                                            @foreach(($categories ?? []) as $cat)
                                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="lh-field lh-f">
                                        <select id="filter_subcategory" class="form-control">
                                            <option value="">Sous-famille</option>
                                        </select>
                                    </div>
                                    <label class="lh-check"><input type="checkbox" id="filter_stock"> En stock</label>
                                    <button type="button" id="filter_reset" class="btn btn-outline-secondary" title="Réinitialiser les filtres">
                                        <i class="fas fa-undo"></i>
                                    </button>
                                    <span class="lh-actions-right">
                                        <button type="button" id="qi_open" class="btn btn-primary" title="Chercher d'abord : la création vérifie que la référence n'existe pas déjà">
                                            <i class="fas fa-plus"></i> Créer un article
                                        </button>
                                        <button type="button" id="add_divers_item_consigne" data-type="consigne" class="btn btn-dark">
                                            <i class="fas fa-plus"></i> Consigne
                                        </button>
                                    </span>
                                </div>
                                <div class="sr-hint">↑ ↓ naviguer &nbsp;·&nbsp; Entrée ajouter &nbsp;·&nbsp; Échap fermer</div>
                                <div id="search_results"></div>
                            </div>


                            
<!-- Modal Détails Article -->
                            <div class="modal fade" id="itemDetailsModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered modal-lg">
                                    <div class="modal-content border-0 shadow-lg rounded-3">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">Détails de l'article</h5>
                                            <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
                                        </div>
                                        <div class="modal-body">
                                            <table class="table table-bordered table-striped mb-0"><tbody id="itemDetailsBody"></tbody></table>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Fermer</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- TABLEAU DES LIGNES --}}
                            {{-- Compléter la réparation : bandeau compact d'articles souvent vendus avec ceux du document --}}
                            <div id="companion_panel" class="cp-panel" style="display:none">
                                <div class="cp-head">
                                    <span class="cp-title"><i class="fas fa-lightbulb"></i> Compléter la réparation <small>Souvent vendus avec les articles de ce document</small></span>
                                    <span class="cp-head-btns">
                                        <button type="button" id="cp_addall" class="btn btn-sm btn-success" style="display:none"><i class="fas fa-plus"></i> Tout ajouter (<span id="cp_addall_n">0</span>)</button>
                                        <button type="button" id="cp_hide" class="btn btn-sm btn-outline-secondary" title="Masquer les suggestions"><i class="fas fa-times"></i></button>
                                    </span>
                                </div>
                                <div id="cp_cards" class="cp-cards"></div>
                            </div>
                            <div class="mb-3">
                                <div style="overflow-x:auto;"><div id="lines_table_wrap" style="max-height:420px; overflow-y:auto;">
                                    <table class="table table-striped table-bordered table-text-small" id="lines_table">
                                        <thead class="table-dark text-white">
                                            <tr style="height:42px;">
                                                <th class="py-1">Référence</th>
                                                <th class="py-1">Désignation</th>
                                                <th class="py-1 text-center">
                                                    <div class="small fw-bold">Achat HT</div>
                                                    <div class="text-info" style="font-size:0.63rem; line-height:1;">Remise → Net · Marge</div>
                                                </th>
                                                <th class="py-1 text-center">Stock</th>
                                                <th class="py-1 text-center">Qté</th>
                                                <th class="py-1 text-center">PU HT</th>
                                                <th class="py-1 text-center">PU TTC</th>
                                                <th class="py-1 text-center">Rem %</th>
                                                <th class="py-1 text-center">Total HT</th>
                                                <th class="py-1 text-center">Total TTC</th>
                                                <th class="py-1"></th>
                                            </tr>
                                        </thead>
                                        <tbody id="lines_body"></tbody>
                                    </table>
                                </div></div>{{-- fin lines_table_wrap + overflow-x --}}
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Notes / Commentaire</label>
                                <textarea name="notes" id="notes" class="form-control" rows="2" placeholder="Remarques internes, conditions de livraison, etc."></textarea>
                            </div>

                            <div class="lh-actionbar">
                                <div class="ab-totals">
                                    <div>Total HT : <b id="total_ht_global" class="text-danger">0,00</b> €</div>
                                    <div>Total TTC : <b id="total_ttc_global" class="text-success">0,00</b> €</div>
                                </div>
                                <div class="ab-btns">
                                    <button type="submit" name="action" id="validateBlBtn" value="validate" class="btn btn-primary js-submit-btn"><i class="fas fa-check"></i> Valider BL</button>
                                    <button type="submit" name="action" value="save_commande" class="btn btn-danger js-submit-btn"><i class="fas fa-clipboard-list"></i> Commande vente</button>
                                    <button type="submit" name="action" value="save_draft" class="btn btn-warning js-submit-btn"><i class="fas fa-file-alt"></i> Devis</button>
                                    <button type="submit" name="action" value="validate_and_invoice" class="btn btn-success js-submit-btn"><i class="fas fa-file-invoice-dollar"></i> Valider et facturer</button>
                                </div>
                            </div>
                        
</form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Details Modal -->
        <div class="modal fade" id="stockDetailsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-md">
                <div class="modal-content">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="stockDetailsModalLabel"></h5>
                        <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <h6><i class="fas fa-warehouse me-1"></i> Quantité actuelle par magasin :</h6>
                        <table class="table table-bordered table-sm" id="stockTable">
                            <thead class="table-light"><tr><th>Magasin</th><th>Quantité</th><th>Dernière mise à jour</th></tr></thead>
                            <tbody id="stockTableBody"></tbody>
                        </table>
                        <hr>
                        <h6><i class="fas fa-exchange-alt me-1"></i> Mouvements de stock récents :</h6>
                        <table class="table table-bordered table-sm" id="movementTable">
                            <thead class="table-light"><tr><th>Type</th><th>QTE</th><th>Magasin</th>
                            <th>PU HT net<br><small class="fw-normal text-muted">après remise</small></th><th>PU TTC net<br><small class="fw-normal text-muted">après remise</small></th>
                            <th>Source</th><th>Référence</th></tr></thead>
                            <tbody id="movementTableBody"></tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accounting Modal -->
        <div class="modal fade accounting-modal" id="accountingModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="accountingModalLabel">Historique des écritures comptables</h5>
                        <button type="button" class="btn btn-outline-info btn-sm ms-2" onclick="showBalance()">
                            <i class="fas fa-balance-scale me-1"></i> Balance
                        </button>
                        <button type="button" class="close ms-auto" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div id="balanceSummary" class="card mb-3" style="display:none;">
                            <div class="card-body">
                                <h6 class="card-title text-primary">Balance Comptable</h6>
                                <table class="table table-sm table-bordered">
                                    <thead class="table-light"><tr><th>Total Débits</th><th>Total Crédits</th><th>Solde Net</th></tr></thead>
                                    <tbody><tr><td id="debits">0,00 €</td><td id="credits">0,00 €</td><td id="balance">0,00 €</td></tr></tbody>
                                </table>
                            </div>
                        </div>
                        <form id="accountingFilterForm" class="d-flex flex-wrap gap-2 mb-3">
                            <select name="type" class="form-select form-select-sm" style="width:200px;">
                                <option value="">Type (Tous)</option>
                                <option value="Factures">Factures</option>
                                <option value="Avoirs">Avoirs</option>
                                <option value="Règlements">Règlements</option>
                            </select>
                            <input type="date" name="start_date" class="form-control form-control-sm" style="width:150px;">
                            <input type="date" name="end_date" class="form-control form-control-sm" style="width:150px;">
                            <button type="submit" class="btn btn-outline-primary btn-sm px-3"><i class="fas fa-filter me-1"></i> Filtrer</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="resetAccountingFilter()"><i class="fas fa-undo me-1"></i> Réinitialiser</button>
                        </form>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover accounting-table">
                                <thead class="table-dark"><tr><th>Type</th><th>Num Document / Lettrage</th><th>Date</th><th>Montant TTC</th><th>Statut</th></tr></thead>
                                <tbody id="accountingEntries"><tr><td colspan="5" class="text-center">Chargement...</td></tr></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Fermer</button>
                    </div>
                </div>
            </div>
        </div>

        <footer class="footer">
            <div class="container-fluid d-flex justify-content-between">
                <div class="copyright">© AZ NEGOCE. All Rights Reserved.</div>
                <div>by <a target="_blank" href="https://themewagon.com/">AZ NEGOCE</a>.</div>
            </div>
        </footer>
    </div>
</div>

<!-- Core JS Files -->
<script src="{{ asset('assets/js/core/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
<script src="{{ asset('assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js') }}"></script>
<script src="{{ asset('assets/js/kaiadmin.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@include('sales.partials.quick_item')

<script>
window.suppliersList = @json($suppliersForSelect2);
window.categoriesList = @json(isset($categories) ? $categories : []);
window.subcategoriesList = @json(isset($subcategories) ? $subcategories : []);
window.hadServerError = {{ session('error') ? 'true' : 'false' }};
</script>

<script>
function vehLabel(v){ var b=$.trim((v.brand_name||'')+' '+(v.model_name||'')); return b ? v.license_plate+' ('+v.brand_name+' '+v.model_name+' - '+v.engine_description+')' : v.license_plate; }
$(document).ready(function () {

// === OUTILS ===
function esc(s) {
    return String(s === null || s === undefined ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#39;');
}
var CUST_KEYS = ['id','text','tva','solde','code','name','email','phone1','phone2','address','address_delivery','city','country','type','blocked','disabled'];
var restoredCustomerData = null;   // client restauré depuis un brouillon (Select2 ne garde pas les données ajax)
function custData() {
    var d = $('#customer_id').select2('data')[0];
    if (d && d.tva === undefined && restoredCustomerData && String(restoredCustomerData.id) === String(d.id)) return restoredCustomerData;
    return d;
}
function pickCust(d) {
    var o = {};
    CUST_KEYS.forEach(function (k) { if (d[k] !== undefined) o[k] = d[k]; });
    return o;
}
function discountFor(rates, type) {
    type = (type || '').toLowerCase();
    if (type.indexOf('professionnel') !== -1) return rates.pro;
    if (type.indexOf('jobber') !== -1) return rates.jobber;
    return rates.general;
}
var BL_HTML = '<i class="fas fa-check"></i> Valider BL';
function applyBlState(type) {
    var $b = $('#validateBlBtn');
    if (type === 'particulier') {
        $b.prop('disabled', true).attr('title', 'Non autorisé pour les clients Particuliers')
          .html('<i class="fas fa-ban"></i> Valider BL <small>(interdit Particulier)</small>');
    } else {
        $b.prop('disabled', false).removeAttr('title').html(BL_HTML);
    }
}

// Recalcul de toutes les lignes quand le client change (TVA + remise selon le type)
function recalcAllLines() {
    var cd = custData();
    var type = (cd && cd.type) ? String(cd.type).toLowerCase() : '';
    var tva = parseFloat($('#tva_rate').val()) || 0;
    var n = 0;
    $('#lines_body tr').each(function () {
        var $r = $(this), rates = $r.data('rates');
        if (rates && !$r.data('remiseManual')) $r.find('.remise').val(discountFor(rates, type).toFixed(2));
        $r.data('last-modified', 'ht');
        updateLineTotals($r, tva);
        updatePurchaseMargin($r);
        n++;
    });
    updateGlobalTotals();
    if (window.azRules && cd) window.azRules.apply($('#lines_body tr'), { customerId: cd.id, fallback: function ($r) { var rr = $r.data('rates'); if (rr) $r.find('.remise').val(discountFor(rr, type).toFixed(2)); }, done: function ($r) { updateLineTotals($r, tva); updatePurchaseMargin($r); updateGlobalTotals(); } });
    return n;
}

// === ARRONDISSEMENT & FORMATAGE ===
function round(number, decimals) {
    decimals = (decimals === undefined) ? 2 : decimals;
    var factor = Math.pow(10, decimals);
    return Math.round((number * factor) + Number.EPSILON) / factor;
}
function formatFrench(number, decimals) {
    decimals = (decimals === undefined) ? 2 : decimals;
    return round(number, decimals).toLocaleString('fr-FR', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
}

// === SELECT2 CLIENT ===
$('#customer_id').select2({
    width: '100%',
    placeholder: 'Rechercher un client',
    allowClear: true,
    minimumInputLength: 0,
    ajax: {
        url: '{{ route("customers.search") }}',
        dataType: 'json',
        delay: 250,
        data: function (params) {
            var query = params.term || '';
            if ($('#customer_id').val() === '%%%') query = '%%%';
            return { query: query };
        },
        processResults: function (data) {
            return {
                results: data.map(function (item) {
                    return { id:item.id, text:item.text, tva:item.tva, solde:item.solde, code:item.code, name:item.name, email:item.email, phone1:item.phone1, phone2:item.phone2, address:item.address, address_delivery:item.address_delivery, city:item.city, country:item.country, type:item.type, blocked:item.blocked, disabled:item.disabled };
                })
            };
        },
        cache: true
    },
    templateResult: function (data) {
        if (!data.id) return data.text;
        return $('<span' + (data.disabled ? ' class="select2-results__option--disabled"' : '') + (data.id === '%%%' ? ' class="select2-results__option--all-customers"' : '') + '>' + (data.text ? data.text.toUpperCase() : '') + (data.blocked && data.id !== '%%%' ? ' <span class="badge bg-danger badge-very-sm">&#x1F512;</span>' : '') + '</span>');
    },
    templateSelection: function (data) {
        if (!data.id) return data.text || 'Sélectionner un client';
        return $('<span>' + (data.text || data.name ? (data.text || data.name).toUpperCase() : '') + (data.blocked && data.id !== '%%%' ? ' <span class="badge bg-danger badge-very-sm">&#x1F512;</span>' : '') + '</span>');
    }
});

var tvaRates = @json($tvaRates);
var lineCount = 0;
var accountingEntriesCache = {};

$('#vehicle_group').hide();

// === TOTAUX GLOBAUX ===
function updateGlobalTotals() {
    var totalHtGlobal = 0, totalTtcGlobal = 0;
    $('#lines_body tr').each(function () {
        var ht  = parseFloat($(this).find('.total_ht').text().replace(/[^\d,\.-]/g,'').replace(',','.'))  || 0;
        var ttc = parseFloat($(this).find('.total_ttc').text().replace(/[^\d,\.-]/g,'').replace(',','.')) || 0;
        totalHtGlobal  += round(ht);
        totalTtcGlobal += round(ttc);
    });
    totalHtGlobal  = round(totalHtGlobal,  2);
    totalTtcGlobal = round(totalTtcGlobal, 2);
    $('#total_ht_global').text(formatFrench(totalHtGlobal));
    $('#total_ttc_global').text(formatFrench(totalTtcGlobal));
}

// === CATALOGUE / HISTORIQUE ===
function updateCatalogButton() {
    var customerId = $('#customer_id').val();
    var vehicleId  = $('#vehicle_id').val();
    var $btn = $('#loadCatalogBtn');
    if (customerId && vehicleId && !$('#vehicle_id').prop('disabled') && customerId !== '%%%') {
        $btn.attr('href', '/customers/' + customerId + '/vehicles/' + vehicleId + '/catalog').removeAttr('disabled').off('click').on('click', function (e) { e.preventDefault(); window.open(this.href, 'popupWindow', 'width=1000,height=700,scrollbars=yes'); return false; });
    } else {
        $btn.removeAttr('href').attr('disabled', 'disabled');
    }
}
function updateHistoryButton() {
    var vehicleId  = $('#vehicle_id').val();
    var customerId = $('#customer_id').val();
    var $btn = $('#viewHistoryBtn');
    if (vehicleId && customerId && customerId !== '%%%') {
        $btn.removeAttr('disabled').off('click').on('click', function (e) { e.preventDefault(); window.open('/vehicles/' + vehicleId + '/history', 'popupWindow', 'width=1000,height=700,scrollbars=yes'); return false; });
    } else {
        $btn.attr('disabled', 'disabled');
    }
}

// === CHANGEMENT CLIENT → BANDEAU COMPACT ===
$('#customer_id').on('change', function () {
    var customerId   = $(this).val();
    var selectedData = custData();

    // BL interdit particulier
    var customerType = (selectedData && selectedData.type) ? selectedData.type.toLowerCase().trim() : '';
    applyBlState(customerType);

    if (customerId && selectedData && customerId !== '%%%') {
        var tvaRate = parseFloat(selectedData.tva  || 0);
        var solde   = parseFloat(selectedData.solde || 0);

        // ── PATCH 1 : alimentation du bandeau compact ──
        $('#cb_name').text((selectedData.name || selectedData.text || '—').toUpperCase());
        $('#cb_type').text(selectedData.type  || '—');
        $('#cb_tva').text(tvaRate.toFixed(2));
        $('#cb_email').text(selectedData.email  || '—');
        $('#cb_phone').text((selectedData.phone1 || '—') + (selectedData.phone2 ? ' / ' + selectedData.phone2 : ''));
        var $soldeSpan = $('#cb_solde');
        $soldeSpan.text(solde.toFixed(2).replace('.', ',') + ' €').removeClass('cb-solde-pos cb-solde-neg').addClass(solde >= 0 ? 'cb-solde-pos' : 'cb-solde-neg');
        $('#balanceBtn').attr('data-customer-id', customerId).attr('data-customer-name', selectedData.name || '').removeAttr('disabled');
        $('#customer_banner').css('display', 'flex');

        // ancien bloc (masqué mais IDs toujours remplis pour compatibilité)
        $('#customer_name').text(selectedData.name || 'N/A');
        $('#customer_code').text(selectedData.code || 'N/A');
        $('#customer_tva').text(tvaRate.toFixed(2));
        $('#customer_email').text(selectedData.email || 'N/A');
        $('#customer_phone1').text(selectedData.phone1 || 'N/A');
        $('#customer_phone2').text(selectedData.phone2 || 'N/A');
        $('#customer_address').text(selectedData.address || 'N/A');
        $('#customer_type').text(selectedData.type || 'N/A');
        $('#tva_rate').val(tvaRate);
        var nRecalc = recalcAllLines();
        if (nRecalc > 0 && !restoring) { Swal.fire({ toast: true, position: 'top-end', icon: 'info', title: 'TVA et remises recalculées pour ce client', showConfirmButton: false, timer: 3000 }); }
        if (!restoring) { setTimeout(function () { $('#search_item').trigger('focus'); }, 200); }

        // Véhicules
        $('#vehicle_group').show();
        var $vehicleSelect = $('#vehicle_id');
        $vehicleSelect.empty().append('<option value="">Aucun véhicule</option>');
        $vehicleSelect.prop('disabled', false).addClass('vehicle-empty');
        $.ajax({
            url: '/customers/' + customerId + '/vehicles', method: 'GET',
            success: function (data) {
                if (data.length > 0) {
                    data.forEach(function (vehicle) {
                        $vehicleSelect.append('<option value="' + vehicle.id + '">' + vehLabel(vehicle).replace(/</g,'&lt;') + '</option>');
                    });
                } else {
                    $vehicleSelect.append('<option value="" disabled>(Aucun véhicule enregistré)</option>');
                }
                $vehicleSelect.prop('disabled', false).removeClass('vehicle-empty');
                $vehicleSelect.select2({ width: '100%', placeholder: 'Aucun véhicule', allowClear: true });
                updateCatalogButton();
                updateHistoryButton();
            },
            error: function () {
                Swal.fire('Erreur', 'Impossible de charger les véhicules.', 'error');
                updateCatalogButton(); updateHistoryButton();
            }
        });

        if (tvaRate === 0 && selectedData.tva == null) {
            Swal.fire('Erreur', 'Taux TVA non défini pour ce client.', 'error');
        }
    } else {
        $('#balanceBtn').attr('disabled', 'disabled').removeAttr('data-customer-id').removeAttr('data-customer-name');
        $('#cb_solde').text('0,00 €').removeClass('cb-solde-pos cb-solde-neg').addClass('cb-solde-pos');
        $('#customer_banner').hide();
        $('#customer_details').hide();
        $('#tva_rate').val(0);
        $('#vehicle_group').hide();
        $('#vehicle_id').empty().append('<option value="" disabled selected>Aucun véhicule disponible</option>').addClass('vehicle-empty');
        $('#vehicle_id').select2({ width: '100%', placeholder: 'Aucun véhicule', allowClear: true });
        updateCatalogButton(); updateHistoryButton();
    }

    updateGlobalTotals();
    scheduleDraftSave();
});

$('#vehicle_id').on('change', function () {
    if ($(this).val()) $(this).removeClass('vehicle-empty');
    else $(this).addClass('vehicle-empty');
    updateCatalogButton(); updateHistoryButton();
});

// === RECHERCHE ARTICLE ===
var CATS = {}, SUBS = {};
(window.categoriesList || []).forEach(function (c) { CATS[String(c.id)] = c.name; });
(window.subcategoriesList || []).forEach(function (s) { SUBS[String(s.id)] = s.name; });

function initFilterSelect($el, ph) {
    $el.select2({ width: '100%', placeholder: ph, allowClear: true, language: { noResults: function () { return 'Aucun résultat'; } } });
}
initFilterSelect($('#filter_category'), 'Famille');
initFilterSelect($('#filter_subcategory'), 'Sous-famille');
initFilterSelect($('#filter_brand'), 'Marque');
initFilterSelect($('#filter_supplier_brand'), 'Fournisseur');

function rebuildSubs(catId) {
    var $s = $('#filter_subcategory');
    $s.empty().append($('<option>').val('').text('Sous-famille'));
    (window.subcategoriesList || []).forEach(function (x) {
        if (catId && String(x.category_id) !== String(catId)) return;
        $s.append($('<option>').val(x.id).text((x.code ? x.code + ' – ' : '') + x.name));
    });
    $s.val('').trigger('change.select2');
}
rebuildSubs('');

var searchXhr = null, searchSeq = 0, searchTimer = null, searchTimerPending = false, pendingEnter = false;
function setSearchBusy(on) {
    $('#search_item').closest('.lh-field').find('i.lh-ico').toggleClass('fa-search', !on).toggleClass('fa-spinner fa-spin', on);
}
var lastResults = [], hasResults = false, activeIdx = -1;

function addFacetOptions($sel, vals) {
    var cur = $sel.val() || '', have = {}, added = false;
    $sel.find('option').each(function () { have[this.value] = 1; });
    vals.forEach(function (v) {
        if (v && !have[v]) { $sel.append($('<option>').val(v).text(v)); have[v] = 1; added = true; }
    });
    if (added) $sel.val(cur).trigger('change.select2');
}
function resetFacets() {
    $('#filter_brand, #filter_supplier_brand').each(function () {
        $(this).find('option:not(:first)').remove();
        $(this).val('').trigger('change.select2');
    });
}
function resetResults() {
    if (searchXhr) { searchXhr.abort(); searchXhr = null; }
    searchSeq++;
    clearTimeout(searchTimer); searchTimerPending = false;
    lastResults = []; hasResults = false; activeIdx = -1; pendingEnter = false;
    setSearchBusy(false);
    $('#search_results').empty();
}
function searchParams() {
    return {
        query: ($('#search_item').val() || '').trim(),
        category_id: $('#filter_category').val() || '',
        subcategory_id: $('#filter_subcategory').val() || ''
    };
}
function scheduleSearch(immediate) {
    clearTimeout(searchTimer);
    searchTimerPending = true;
    searchTimer = setTimeout(runSearch, immediate ? 0 : 300);
}
function runSearch() {
    searchTimerPending = false;
    var p = searchParams();
    if (searchXhr) { searchXhr.abort(); searchXhr = null; }
    if (p.query.length < 3 && !p.category_id && !p.subcategory_id) {
        resetResults(); resetFacets(); return;
    }
    var seq = ++searchSeq;
    setSearchBusy(true);
    if (!$('#search_results .sr-item').length) $('#search_results').html('<div class="sr-empty p-2 text-muted">Recherche…</div>');
    searchXhr = $.ajax({
        url: '{{ route("sales.items.search") }}', method: 'GET', data: p,
        success: function (data) {
            if (seq !== searchSeq) return;
            lastResults = Array.isArray(data) ? data : [];
            hasResults = true;
            addFacetOptions($('#filter_supplier_brand'), lastResults.map(function (i) { return i.supplier; }));
            addFacetOptions($('#filter_brand'), lastResults.map(function (i) { return i.brand; }));
            renderResults();
        },
        error: function (xhr, status) {
            if (status === 'abort' || seq !== searchSeq) return;
            $('#search_results').html('<div class="sr-empty p-2 text-danger">Erreur de recherche, réessayez.</div>');
        },
        complete: function () { if (seq === searchSeq) { searchXhr = null; setSearchBusy(false); } }
    });
}
function renderResults() {
    if (!hasResults) return;
    var brandF = $('#filter_brand').val() || '', supF = $('#filter_supplier_brand').val() || '';
    var onlyStock = $('#filter_stock').is(':checked');
    var $r = $('#search_results').empty();
    activeIdx = -1;
    var shown = 0;
    lastResults.forEach(function (it, i) {
        if (brandF && it.brand !== brandF) return;
        if (supF && it.supplier !== supF) return;
        var stock = parseFloat(it.stock_quantity) || 0;
        if (onlyStock && !(stock > 0)) return;
        shown++;
        var refBadge = it.ref_appel ? '<span class="badge text-bg-warning ms-1" style="font-size:0.7rem;" title="Référence d\'appel">↪ ' + esc(it.ref_appel) + '</span>' : '';
        var brandBadge = it.brand ? '<span class="badge text-bg-primary ms-1" style="font-size:0.7rem;">🏷 ' + esc(it.brand) + '</span>' : '';
        var famName = it.category_id ? (CATS[String(it.category_id)] || '') : '';
        var subName = it.subcategory_id ? (SUBS[String(it.subcategory_id)] || '') : '';
        var famBadge = (famName || subName) ? '<span class="badge text-bg-light ms-1" style="font-size:0.7rem;">' + esc(famName) + (subName ? ' › ' + esc(subName) : '') + '</span>' : '';
        var detailsBtn = '<button type="button" class="btn btn-xs btn-outline-primary voir-details px-2 py-1" style="font-size:0.75rem;" data-idx="' + i + '"><i class="fas fa-eye me-1"></i> Détails Article</button> ';
        var stockHtml = stock > 0
            ? detailsBtn + '🟢 ' + esc(it.stock_quantity) + ' En Stock'
            : detailsBtn + '🔴 Disponible auprès de <span class="badge text-bg-secondary">' + esc(it.supplier || '-') + '</span> au prix de <span class="badge text-bg-success">' + esc(it.cost_price) + ' € HT</span>';
        $r.append(
            '<div class="sr-item" data-idx="' + i + '">' +
              '<span class="sr-main"><span class="badge rounded-pill text-bg-light"><b>' + esc(it.code) + '</b>' +
              '<button type="button" class="btn btn-xs btn-outline-secondary copy-code px-1 py-0" data-code="' + esc(it.code) + '" title="Copier"><i class="fas fa-copy"></i></button></span>' +
              refBadge + brandBadge + famBadge + ' &#8660; <span class="sr-name">' + esc(it.name) + '</span> : <span class="sr-price">' + esc(it.sale_price) + ' € HT</span></span>' +
              '<span class="sr-sub">' + stockHtml + '</span>' +
            '</div>'
        );
    });
    if (!shown) { $r.append(window.QuickItem ? QuickItem.emptyHtml(!lastResults.length, $('#search_item').val()) : '<div class="sr-empty p-2 text-muted">Aucun article trouvé.</div>'); pendingEnter = false; return; }
    // le premier résultat est toujours présélectionné : ce qui est surligné est ce que « Entrée » ajoute
    if (window.QuickItem) $r.append(QuickItem.footHtml($('#search_item').val()));
    activeIdx = 0; markActive($r.find('.sr-item'), true);
    if (pendingEnter) { pendingEnter = false; if (shown === 1) $r.find('.sr-item').first().trigger('click'); }
}

$('#search_item').on('input', function () { scheduleSearch(false); });
$('#filter_category').on('change', function () { rebuildSubs($(this).val() || ''); scheduleSearch(true); });
$('#filter_subcategory').on('change', function () { scheduleSearch(true); });
$('#filter_brand, #filter_supplier_brand, #filter_stock').on('change', renderResults);
$('#filter_reset').on('click', function () {
    $('#filter_category').val('').trigger('change.select2');
    rebuildSubs('');
    $('#filter_brand, #filter_supplier_brand').val('').trigger('change.select2');
    $('#filter_stock').prop('checked', false);
    scheduleSearch(true);
});

// Navigation clavier dans la recherche
function markActive($items, noScroll) {
    $items.removeClass('active');
    if (activeIdx >= 0 && activeIdx < $items.length) {
        var el = $items.eq(activeIdx).addClass('active')[0];
        if (!noScroll && el.scrollIntoView) el.scrollIntoView({ block: 'nearest' });
    }
}
$(document).on('mousemove', '#search_results .sr-item', function () {
    var $items = $('#search_results .sr-item'), i = $items.index(this);
    if (i !== activeIdx) { activeIdx = i; markActive($items, true); }
});
$('#search_item').on('keydown', function (e) {
    var $items = $('#search_results .sr-item');
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
        if (!$items.length) return;
        e.preventDefault();
        activeIdx += (e.key === 'ArrowDown') ? 1 : -1;
        if (activeIdx >= $items.length) activeIdx = 0;
        if (activeIdx < 0) activeIdx = $items.length - 1;
        markActive($items);
    } else if (e.key === 'Enter') {
        e.preventDefault();
        if (searchTimerPending || searchXhr) { pendingEnter = true; scheduleSearch(true); return; }   // saisie rapide / scanner : on attend les résultats
        if (!$items.length) {
            if (($('#search_item').val() || '').trim().length >= 3) { pendingEnter = true; scheduleSearch(true); }
            return;
        }
        $items.eq(activeIdx >= 0 ? activeIdx : 0).trigger('click');
    } else if (e.key === 'Escape') {
        resetResults();
    }
});

$(document).on('click', '.copy-code', function (e) {
    e.stopPropagation();
    var code = $(this).data('code'), btn = $(this), orig = btn.html();
    try {
        navigator.clipboard.writeText(String(code)).then(function () {
            btn.html('<i class="fas fa-check text-success"></i>').prop('disabled', true);
            setTimeout(function () { btn.html(orig).prop('disabled', false); }, 1000);
        });
    } catch (err) {}
});
$(document).on('click', '.copy-line-code', function (e) {
    e.stopPropagation();
    try { navigator.clipboard.writeText(String($(this).data('code'))); } catch (err) {}
});

// Détails article
$(document).on('click', '.voir-details', function (e) {
    e.stopPropagation();
    var item = lastResults[parseInt($(this).attr('data-idx'), 10)];
    if (!item) return;
    function r(label, val) { return '<tr><th>' + label + '</th><td>' + esc(val === null || val === undefined || val === '' ? '-' : val) + '</td></tr>'; }
    var html = r('Code', item.code) + r('Nom', item.name) + r('Prix Achat', (item.cost_price || '-') + ' € HT') + r('Prix Vente', (item.sale_price || '-') + ' € HT') +
        r('Stock', item.stock_quantity || 0) + r('Famille', CATS[String(item.category_id)] || '-') + r('Sous-famille', SUBS[String(item.subcategory_id)] || '-') +
        r('Poids', item.Poids) + r('Hauteur', item.Hauteur) + r('Longueur', item.Longueur) + r('Largeur', item.Largeur) +
        r('Réf d\'appel', item.ref_appel) + r('Réf TecDoc', item.Ref_TecDoc) + r('Code Pays', item.Code_pays) + r('Code Douane', item.Code_douane) +
        r('Fournisseur', item.supplier) + r('Marque', item.brand) + r('Emplacement', item.location) + r('État', item.is_active ? '✅ Actif' : '❌ Inactif');
    $('#itemDetailsBody').html(html);
    $('#itemDetailsModal').modal('show');
});

// === SELECT2 FOURNISSEURS ===
function initSupplierSelect($select, supplierId) {
    $select.select2({ width: '100%', placeholder: 'Fournisseur', allowClear: true, data: window.suppliersList });
    if (supplierId) $select.val(supplierId).trigger('change');
}

function purchaseCellHtml(i, cost, pdisc, isConsigne) {
    return '<div class="purchase-price-block pp-block' + (isConsigne ? ' d-none' : '') + '">' +
        '<div class="pp-r1">' +
            '<div class="input-group input-group-sm pp-cost"><span class="input-group-text">€</span>' +
            '<input type="number" step="0.01" class="form-control form-control-sm text-end cost-price-input" value="' + cost + '" name="lines[' + i + '][unit_coast]"></div>' +
            '<div class="input-group input-group-sm pp-disc"><input type="number" min="0" max="100" step="0.1" class="form-control form-control-sm text-end purchase-discount" value="' + pdisc + '" name="lines[' + i + '][discount_coast]"><span class="input-group-text">%</span></div>' +
            '<span class="text-muted small">→</span><span class="fw-bold text-success net-price">0,00 €</span>' +
        '</div>' +
        '<div class="pp-r2"><select class="form-select form-select-sm supplier-select" name="lines[' + i + '][supplier_id]"' + (isConsigne ? ' disabled' : '') + '><option value="">Fournisseur</option></select>' +
            '<span class="pp-margin">Marge <span class="margin-display fw-bold">0%</span> <small>(<span class="margin-euro">0,00 €</span>)</small></span></div>' +
    '</div>';
}

// ═══════════════════════════════════════════════════════════════
// AJOUT D'UNE LIGNE ARTICLE (clic, Entrée clavier ou restauration brouillon)
// ═══════════════════════════════════════════════════════════════
function addItemLine(item, opts) {
    opts = opts || {};
    var restore = !!opts.restore, v = opts.values || null;
    var customerId = $('#customer_id').val();
    var tvaRate, customerType = '';
    if (restore) {
        tvaRate = parseFloat($('#tva_rate').val()) || 0;
        var cdr = custData();
        customerType = (cdr && cdr.type) ? String(cdr.type).toLowerCase() : '';
    } else {
        if (!customerId || customerId === '%%%') { Swal.fire('Erreur', 'Veuillez sélectionner un client valide.', 'error'); return; }
        var cd = custData();
        customerType = (cd && cd.type) ? String(cd.type).toLowerCase() : '';
        tvaRate = parseFloat(cd && cd.tva ? cd.tva : 0);
        if (tvaRate === 0 && cd && cd.tva == null) { Swal.fire('Erreur', 'Taux TVA non défini.', 'error'); return; }
    }

    var code      = item.code;
    var name      = item.name;
    var price     = parseFloat(item.sale_price)  || 0;
    var costPrice = parseFloat(item.cost_price)  || 0;
    var stock     = parseFloat(item.stock_quantity) || 0;
    var location  = item.location || '-';
    var rates = {
        general: parseFloat(item.discount_rate || 20) || 0,
        jobber:  parseFloat(item.discount_rate_jobber || 0) || 0,
        pro:     parseFloat(item.discount_rate_professionnel || 0) || 0
    };
    var appliedDiscount = discountFor(rates, customerType);
    var purchaseDiscount = parseFloat(item.remise_achat) || 0;
    var unitPriceHt  = price.toFixed(2);
    var unitPriceTtc = (price * (1 + tvaRate / 100)).toFixed(2);
    var i = lineCount;

    var row =
        '<tr data-line-id="' + i + '">' +
        '<td>' +
            '<div style="display:flex;align-items:center;gap:3px;">' +
                '<span class="ref-code" title="' + esc(code) + '">' + esc(code) + '</span>' +
                '<button type="button" class="btn btn-xs btn-outline-secondary copy-line-code px-1 py-0" data-code="' + esc(code) + '" title="Copier la référence" style="flex-shrink:0;font-size:0.65rem;padding:1px 4px;border-radius:3px;"><i class="fas fa-copy"></i></button>' +
            '</div>' +
            '<input type="hidden" name="lines[' + i + '][article_code]" value="' + esc(code) + '">' +
        '</td>' +
        '<td><span class="des-name">' + esc(name) + '</span></td>' +
        '<td class="p-1">' + purchaseCellHtml(i, costPrice.toFixed(2), purchaseDiscount.toFixed(2), false) + '</td>' +
        '<td>' +
            '<button type="button" class="btn btn-outline-primary btn-sm stock-details-btn" data-toggle="modal" data-target="#stockDetailsModal" data-code="' + esc(code) + '" data-name="' + esc(name) + '">' + stock.toFixed(0) + '</button>' +
            '<br><small class="text-muted" style="font-size:0.7rem;">' + esc(location) + '</small>' +
        '</td>' +
        '<td><input type="number" name="lines[' + i + '][ordered_quantity]" class="form-control quantity" value="1" min="0"></td>' +
        '<td><input type="number" inputmode="decimal" name="lines[' + i + '][unit_price_ht]" class="form-control unit_price_ht" value="' + unitPriceHt + '" step="0.01"></td>' +
        '<td><input type="number" inputmode="decimal" name="lines[' + i + '][unit_price_ttc]" class="form-control unit_price_ttc" value="' + unitPriceTtc + '" step="0.01"></td>' +
        '<td><input type="number" name="lines[' + i + '][remise]" class="form-control remise" value="' + appliedDiscount.toFixed(2) + '" min="0" max="100" step="0.01"></td>' +
        '<td class="text-right total_ht">0,00</td>' +
        '<td class="text-right total_ttc">0,00</td>' +
        '<td><button type="button" class="btn btn-outline-danger btn-sm remove_line"><i class="fas fa-trash-alt"></i></button></td>' +
        '</tr>';

    lineCount++;
    $('#lines_body').append(row);
    var $newRow = $('#lines_body tr:last');
    $newRow.data('rates', rates).data('draftItem', item);
    initSupplierSelect($newRow.find('.supplier-select'), v ? (v.supplierId || '') : (item.supplier_id || ''));
    if (v) {
        $newRow.find('.cost-price-input').val(v.cost);
        $newRow.find('.purchase-discount').val(v.pdisc);
        $newRow.find('.quantity').val(v.qty);
        $newRow.find('.unit_price_ht').val(v.puHt);
        $newRow.find('.unit_price_ttc').val(v.puTtc);
        $newRow.find('.remise').val(v.remise);
        if (v.manual) $newRow.data('remiseManual', true);
        $newRow.data('last-modified', v.last || 'ht');
    }
    updatePurchaseMargin($newRow);
    updateLineTotals($newRow, tvaRate);
    updateGlobalTotals();
    if (window.azRules && !v && customerId) window.azRules.apply($newRow, { customerId: customerId, done: function ($r) { updateLineTotals($r, tvaRate); updatePurchaseMargin($r); updateGlobalTotals(); } });

    if (!restore) {
        $('#search_item').val('');
        resetResults(); resetFacets();
        var q = $newRow.find('.quantity');
        q.trigger('focus'); if (q[0]) q[0].select();
        scheduleDraftSave();
    }
}

$(document).on('click', '#search_results .sr-item', function () {
    var item = lastResults[parseInt($(this).attr('data-idx'), 10)];
    if (item) addItemLine(item);
});

// Article choisi ou tout juste créé depuis la fenêtre « Créer un article » (partial sales/partials/quick_item)
$(document).on('quickitem:pick', function (e, item) { if (item) addItemLine(item); });

// ═══ Compléter la réparation : suggestions « souvent vendu avec » ═══
var compData = [], compDismissed = {}, compTimer = null, compXhr = null, compKey = '', compHidden = false;
function compDocCodes() {
    var codes = [];
    $('#lines_body tr').each(function () {
        if ($(this).data('is-consigne') == '1' || $(this).attr('data-is-consigne') == '1') return;
        var v = $.trim($(this).find('input[name$="[article_code]"]').first().val() || '');
        if (v && codes.indexOf(v) < 0) codes.push(v);
    });
    return codes;
}
function scheduleCompanions() { clearTimeout(compTimer); compTimer = setTimeout(refreshCompanions, 500); }
function refreshCompanions() {
    var codes = compDocCodes(), key = codes.join('|');
    if (!codes.length) { compKey = ''; compData = []; renderCompanions(); return; }
    if (key === compKey) return;
    compKey = key; compHidden = false;
    if (compXhr) { compXhr.abort(); compXhr = null; }
    compXhr = $.ajax({
        url: '{{ route("sales.items.companions") }}', method: 'GET', data: { codes: codes },
        success: function (d) { compData = Array.isArray(d) ? d : []; renderCompanions(); },
        error: function (x, s) { if (s !== 'abort') { compData = []; renderCompanions(); } },
        complete: function () { compXhr = null; }
    });
}
function renderCompanions() {
    var list = compData.map(function (it, i) { return { it: it, i: i }; }).filter(function (o) { return !compDismissed[o.it.code]; }).slice(0, 8);
    var $p = $('#companion_panel');
    if (!list.length || compHidden) { $p.hide(); return; }
    var html = '';
    list.forEach(function (o) {
        var it = o.it, st = parseFloat(it.stock_quantity) || 0, c = it.companion || {};
        html += '<div class="cp-card" data-i="' + o.i + '" title="' + esc(it.name + (it.brand ? ' — ' + it.brand : '')) + '">' +
            '<button type="button" class="cp-x" title="Ne plus proposer">&times;</button>' +
            '<div class="cp-l1"><span class="cp-ref">' + esc(it.code) + '</span><span class="cp-name">' + esc(it.name) + '</span>' +
              '<span class="cp-price">' + (parseFloat(it.sale_price) || 0).toFixed(2) + ' € HT</span></div>' +
            '<div class="cp-l2"><span class="cp-why">Avec <b>' + esc(c.anchor) + '</b> · <b>' + c.percent + ' %</b> des ventes (' + c.times + '×)</span>' +
              '<span class="cp-stk">stock ' + st + '</span>' +
              '<button type="button" class="btn btn-warning cp-add"><i class="fas fa-plus"></i> Ajouter</button></div></div>';
    });
    $('#cp_cards').html(html);
    $('#cp_addall_n').text(list.length);
    $('#cp_addall').toggle(list.length > 1);
    $p.show();
}
$(document).on('click', '#cp_cards .cp-card', function (e) {
    if ($(e.target).closest('.cp-x').length) return;
    var it = compData[parseInt($(this).attr('data-i'), 10)];
    if (it) { addItemLine(it); if (typeof dirty !== 'undefined') dirty = true; }
});
$(document).on('click', '#cp_cards .cp-x', function () {
    var it = compData[parseInt($(this).closest('.cp-card').attr('data-i'), 10)];
    if (it) { compDismissed[it.code] = true; renderCompanions(); }
});
$(document).on('click', '#cp_addall', function () {
    compData.slice(0, 8).forEach(function (it) { if (!compDismissed[it.code]) addItemLine(it); });
    if (typeof dirty !== 'undefined') dirty = true;
});
$(document).on('click', '#cp_hide', function () { compHidden = true; renderCompanions(); });
// toute modification des lignes (ajout, suppression, restauration de brouillon) relance l'analyse
(function () {
    var body = document.getElementById('lines_body');
    if (body && window.MutationObserver) new MutationObserver(scheduleCompanions).observe(body, { childList: true });
    scheduleCompanions();
})();

// ═══ Dernier prix vendu à ce client ═══
var lpData = {}, lpCust = null, lpTimer = null, lpXhr = null;
function lpCodes() {
    var codes = [];
    $('#lines_body tr').each(function () {
        var v = $.trim($(this).find('input[name$="[article_code]"]').first().val() || '');
        if (v && v !== 'CONSIGNE' && codes.indexOf(v) < 0) codes.push(v);
    });
    return codes;
}
function scheduleLastPrices() { clearTimeout(lpTimer); lpTimer = setTimeout(refreshLastPrices, 400); }
function refreshLastPrices() {
    var cid = String($('#customer_id').val() || '');
    if (!/^\d+$/.test(cid)) { lpCust = null; lpData = {}; renderLastPrices(); return; }
    if (lpCust !== cid) { lpCust = cid; lpData = {}; }
    var need = lpCodes().filter(function (c) { return !(c in lpData); });
    if (!need.length) { renderLastPrices(); return; }
    if (lpXhr) { lpXhr.abort(); lpXhr = null; }
    lpXhr = $.ajax({
        url: '/sales/customers/' + cid + '/last-prices', method: 'GET', data: { codes: need },
        success: function (d) {
            if (lpCust !== cid) return;
            need.forEach(function (c) { lpData[c] = (d && d[c]) ? d[c] : []; });
            renderLastPrices();
        },
        complete: function () { lpXhr = null; }
    });
}
function lpNum(x) { return parseFloat(String(x || '0').replace(',', '.')) || 0; }
function lpFmt(n) { return n.toFixed(2).replace('.', ',') + ' €'; }
function renderLastPriceRow($r) {
    var $des = $r.find('.des-name').first();
    var $td = $des.length ? $des.closest('td') : $r.find('.unit_price_ht').first().closest('td');
    var $refTd = $r.find('.ref-code').first().closest('td');
    $r.find('.lp-hint, .lp-lbl').remove();
    var code = $.trim($r.find('input[name$="[article_code]"]').first().val() || '');
    var hist = lpData[code];
    if (!hist || !hist.length) return;
    var h = hist[0];
    var netLast = h.price * (1 - h.remise / 100);
    var netCur = lpNum($r.find('.unit_price_ht').val()) * (1 - lpNum($r.find('.remise').val()) / 100);
    var diff = netCur - netLast, cls, state, action = '';
    if (Math.abs(diff) < 0.005) { cls = 'same'; state = '✓ même prix'; }
    else if (diff > 0) { cls = 'up'; state = '▲ +' + lpFmt(diff); action = '↺'; }
    else { cls = 'down'; state = '▼ −' + lpFmt(-diff); action = '↺'; }
    var tip = 'Dernières ventes de cet article à ce client :\n' + hist.map(function (x) {
        return (x.date || '—') + ' : ' + lpFmt(x.price) + (x.remise ? ' (remise ' + x.remise + ' %)' : '') + ' × ' + x.qty;
    }).join('\n') + (action ? '\n\n▲/▼ = écart du prix net actuel par rapport au dernier prix\n↺ ou clic : reprendre le dernier prix et sa remise' : '');
    var $h = $('<div class="lp-hint ' + cls + '" title="' + esc(tip) + '"></div>');
    if ($refTd.length) $('<div class="lp-lbl ' + cls + '" title="' + esc(tip) + '"></div>').text('Dernier prix client :').appendTo($refTd);
    else $('<span class="lp-t"></span>').text('Dernier prix client : ').appendTo($h);
    $h.append(document.createTextNode(lpFmt(h.price) + (h.remise ? ' (remise ' + h.remise + ' %)' : '') + (h.date ? ' · ' + h.date.replace(/(\d+\/\d+\/)\d{2}(\d{2})/, '$1$2') : '')));
    $('<span class="lp-s"></span>').text(state).appendTo($h);
    if (action) $('<span class="lp-a"></span>').text(action).appendTo($h);
    $h.appendTo($td);
}
function renderLastPrices() { $('#lines_body tr').each(function () { renderLastPriceRow($(this)); }); }
$(document).on('input', '#lines_body .unit_price_ht, #lines_body .unit_price_ttc, #lines_body .remise', function () { renderLastPriceRow($(this).closest('tr')); });
$(document).on('click', '.lp-hint.up, .lp-hint.down, .lp-lbl.up, .lp-lbl.down', function () {
    var $r = $(this).closest('tr'), code = $.trim($r.find('input[name$="[article_code]"]').first().val() || '');
    var h = (lpData[code] || [])[0];
    if (!h) return;
    $r.find('.unit_price_ht').val(h.price.toFixed(2)).trigger('input');
    $r.find('.remise').val(h.remise.toFixed(2)).trigger('input');
    if (typeof dirty !== 'undefined') dirty = true;
});
$('#customer_id').on('change', scheduleLastPrices);
(function () {
    var body = document.getElementById('lines_body');
    if (body && window.MutationObserver) new MutationObserver(scheduleLastPrices).observe(body, { childList: true });
    scheduleLastPrices();
})();


// Suppression ligne
$(document).on('click', '.remove_line', function () {
    $(this).closest('tr').remove();
    updateGlobalTotals();
});

// Recalcul sur saisie
$(document).on('input', '.unit_price_ht, .unit_price_ttc, .quantity, .remise', function () {
    var row = $(this).closest('tr');
    var tvaRate = $('#tva_rate').val() || 0;
    if ($(this).hasClass('unit_price_ht'))  row.data('last-modified', 'ht');
    if ($(this).hasClass('unit_price_ttc')) row.data('last-modified', 'ttc');
    updateLineTotals(row, tvaRate);
});

// === MARGE ===
var negativeMarginTimeout = null;
var negativeMarginToastShown = null;

function updatePurchaseMargin(row) {
    if (row.data('is-consigne') == '1') {
        row.find('.net-price').text('—'); row.find('.margin-display').text('—'); row.find('.margin-euro').text('—'); return;
    }
    var costPrice        = parseFloat(row.find('.cost-price-input').val().replace(',','.'))   || 0;
    var purchaseDiscount = parseFloat(row.find('.purchase-discount').val().replace(',','.'))  || 0;
    var saleDiscount     = parseFloat(row.find('.remise').val().replace(',','.'))             || 0;
    var salePriceHt      = parseFloat(row.find('.unit_price_ht').val().replace(',','.'))      || 0;
    var netCost       = round(costPrice * (1 - purchaseDiscount / 100), 4);
    var realSalePrice = round(salePriceHt * (1 - saleDiscount / 100), 4);
    row.find('.net-price').text(netCost.toFixed(2).replace('.',',') + ' €');
    if (realSalePrice > 0 && netCost > 0) {
        var marginPct = ((realSalePrice - netCost) / netCost) * 100;
        var marginEur = realSalePrice - netCost;
        row.find('.margin-display').text(marginPct.toFixed(1) + '%');
        row.find('.margin-euro').text(marginEur.toFixed(2).replace('.',',') + ' €');
        var $m = row.find('.margin-display').removeClass('text-danger text-warning text-success');
        if (marginPct >= 50) $m.addClass('text-success');
        else if (marginPct >= 30) $m.addClass('text-warning');
        else $m.addClass('text-danger');
        if (marginPct < 0) {
            if (negativeMarginTimeout) clearTimeout(negativeMarginTimeout);
            if (negativeMarginToastShown) negativeMarginToastShown.close();
            negativeMarginTimeout = setTimeout(function () {
                var code = row.find('td:nth-child(1) .ref-code').text().trim() || '???';
                var name = row.find('td:nth-child(2) .des-name').text().trim();
                var shortName = name.length > 45 ? name.substring(0,42)+'...' : name;
                negativeMarginToastShown = Swal.fire({
                    toast: true, position: 'top-end', icon: 'warning', title: 'VENTE À PERTE !',
                    html: '<div class="text-start small ms-3"><b>' + code + '</b> – ' + shortName + '<br>Achat net : <b>' + netCost.toFixed(2) + ' €</b> → Vente net HT : <b>' + realSalePrice.toFixed(2) + ' €</b><br><span class="text-danger fw-bold">Perte : ' + Math.abs(marginEur).toFixed(2) + ' € (' + marginPct.toFixed(1) + '%)</span></div>',
                    showConfirmButton: false, timer: 8000, timerProgressBar: true, background: '#fff8e1',
                    didClose: function () { negativeMarginToastShown = null; }
                });
                negativeMarginTimeout = null;
            }, 1700);
        } else {
            if (negativeMarginTimeout) { clearTimeout(negativeMarginTimeout); negativeMarginTimeout = null; }
            if (negativeMarginToastShown) { negativeMarginToastShown.close(); negativeMarginToastShown = null; }
        }
    } else {
        row.find('.margin-display').text('—'); row.find('.margin-euro').text('—');
        if (negativeMarginTimeout) { clearTimeout(negativeMarginTimeout); negativeMarginTimeout = null; }
        if (negativeMarginToastShown) { negativeMarginToastShown.close(); negativeMarginToastShown = null; }
    }
}
$(document).on('input change', '.remise, .cost-price-input, .purchase-discount, .unit_price_ht, .unit_price_ttc', function () { updatePurchaseMargin($(this).closest('tr')); });

// === TOTAUX LIGNE ===
function updateLineTotals(row, tvaRate) {
    tvaRate = parseFloat(tvaRate) || 0;
    var quantity = parseFloat(row.find('.quantity').val().replace(',','.'))    || 0;
    var remise   = parseFloat(row.find('.remise').val().replace(',','.'))      || 0;
    var $puHt    = row.find('.unit_price_ht');
    var $puTtc   = row.find('.unit_price_ttc');
    var puHt     = parseFloat($puHt.val().replace(',','.'))  || 0;
    var puTtc    = parseFloat($puTtc.val().replace(',','.')) || 0;
    var last     = row.data('last-modified') || 'ht';
    if (last === 'ttc' && puTtc > 0) { puHt = round(puTtc / (1 + tvaRate / 100)); $puHt.val(puHt.toFixed(2)); }
    else if (last === 'ht' && puHt > 0) { puTtc = round(puHt * (1 + tvaRate / 100)); $puTtc.val(puTtc.toFixed(2)); }
    var totalHtAvantRemise = round(puHt * quantity);
    var remiseAmount       = round(totalHtAvantRemise * (remise / 100));
    var totalHt            = round(totalHtAvantRemise - remiseAmount);
    var totalTtc           = round(totalHt * (1 + tvaRate / 100));
    row.find('.total_ht').text(formatFrench(round(totalHt, 2)));
    row.find('.total_ttc').text(formatFrench(round(totalTtc, 2)));
    updateGlobalTotals();
}

// === STOCK DETAILS ===
$(document).on('click', '.stock-details-btn', function (event) {
    event.preventDefault(); event.stopPropagation();
    var code = $(this).data('code'), name = $(this).data('name');
    $('#stockDetailsModalLabel').text('Détail du stock – ' + code + ' : ' + name);
    $('#stockTableBody, #movementTableBody').empty();
    $.ajax({
        url: '{{ route("items.stock.details") }}', method: 'GET', data: { code: code },
        success: function (data) {
            if (data.error) {
                $('#stockTableBody').append('<tr><td colspan="3" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
                $('#movementTableBody').append('<tr><td colspan="7" class="text-center text-danger">Erreur: ' + data.error + '</td></tr>');
                return;
            }
            if (data.stocks && data.stocks.length > 0) {
                data.stocks.forEach(function (s) { $('#stockTableBody').append('<tr><td>' + (s.store_name||'-') + '</td><td>' + s.quantity + '</td><td>' + (s.updated_at||'-') + '</td></tr>'); });
            } else { $('#stockTableBody').append('<tr><td colspan="3" class="text-center text-muted">Aucun stock trouvé</td></tr>'); }
            if (data.movements && data.movements.length > 0) {
                data.movements.forEach(function (m) {
                    var cp = parseFloat(m.cost_price), cpf = isNaN(cp) ? '-' : cp.toFixed(2) + ' €';
var cpt = parseFloat(m.cost_price_ttc), cptf = isNaN(cpt) ? '-' : '<b>' + cpt.toFixed(2) + ' €</b><br><small class="text-muted">TVA ' + (parseFloat(m.tva_rate) || 0) + ' %</small>';
                    $('#movementTableBody').append('<tr><td><span class="badge bg-' + (m.quantity >= 0 ? 'success' : 'danger') + '">' + (m.type||'?') + '</span><br>' + (m.created_at||'-') + '</td><td>' + (m.quantity||0) + '</td><td>' + (m.store_name||'-') + '</td><td>' + cpf + '</td><td>' + cptf + '</td><td>' + (m.supplier_name||'-') + '</td><td>' + (m.reference||'-') + '</td></tr>');
                });
            } else { $('#movementTableBody').append('<tr><td colspan="7" class="text-center text-muted">Aucun mouvement trouvé</td></tr>'); }
        },
        error: function (xhr) {
            var msg = xhr.status === 404 ? 'Article non trouvé' : 'Erreur serveur: ' + xhr.status;
            $('#stockTableBody').append('<tr><td colspan="3" class="text-center text-danger">' + msg + '</td></tr>');
            $('#movementTableBody').append('<tr><td colspan="7" class="text-center text-danger">' + msg + '</td></tr>');
        }
    });
    $('#stockDetailsModal').modal('show');
});

// === ARTICLE DIVERS ===
function addDiversLine(isConsigne, v) {
    var i = lineCount;
    lineCount++;
    v = v || {};
    var rowHtml =
        '<tr class="divers-line" data-line-id="divers_' + i + '" data-is-consigne="' + (isConsigne ? '1' : '0') + '">' +
        '<td>' +
            '<input type="text" name="lines[' + i + '][article_code]" class="form-control form-control-sm bg-light ref-code" style="font-family:\'Courier New\',monospace; font-weight:800; font-size:0.93rem; color:#003a80;" value="' + (isConsigne ? 'CONSIGNE' : esc(v.code || '')) + '" placeholder="Réf" ' + (isConsigne ? 'readonly' : '') + '>' +
            '<input type="hidden" name="lines[' + i + '][is_new_item]" value="1">' +
        '</td>' +
        '<td>' +
            '<input type="text" name="lines[' + i + '][item_name]" class="form-control form-control-sm bg-light des-name" style="font-weight:700; font-size:0.88rem; color:#111;" value="' + (isConsigne ? 'CONSIGNE' : esc(v.name || '')) + '" placeholder="Désignation" ' + (isConsigne ? 'readonly' : '') + '>' +
        '</td>' +
        '<td class="p-1">' +
            purchaseCellHtml(i, '0.00', '0', isConsigne) +
            (isConsigne ? '<div class="text-center text-muted small">Consigne — Pas de marge</div>' : '') +
        '</td>' +
        '<td><span class="text-muted">-</span></td>' +
        '<td><input type="number" name="lines[' + i + '][ordered_quantity]" class="form-control quantity" value="1" min="1"></td>' +
        '<td><input type="number" inputmode="decimal" step="0.01" name="lines[' + i + '][unit_price_ht]" class="form-control unit_price_ht" value="0.00"></td>' +
        '<td><input type="number" inputmode="decimal" step="0.01" name="lines[' + i + '][unit_price_ttc]" class="form-control unit_price_ttc" value="0.00"></td>' +
        '<td><input type="number" name="lines[' + i + '][remise]" class="form-control remise" value="0" min="0" max="100"></td>' +
        '<td class="text-right total_ht">0,00</td>' +
        '<td class="text-right total_ttc">0,00</td>' +
        '<td><button type="button" class="btn btn-outline-danger btn-sm remove_line"><i class="fas fa-trash-alt"></i></button></td>' +
        '</tr>';
    $('#lines_body').append(rowHtml);
    var $r = $('#lines_body tr:last');
    initSupplierSelect($r.find('.supplier-select'), v.supplierId || '');
    if (v.cost !== undefined) {
        $r.find('.cost-price-input').val(v.cost);
        $r.find('.purchase-discount').val(v.pdisc);
        $r.find('.quantity').val(v.qty);
        $r.find('.unit_price_ht').val(v.puHt);
        $r.find('.unit_price_ttc').val(v.puTtc);
        $r.find('.remise').val(v.remise);
        $r.data('last-modified', v.last || 'ht');
        updatePurchaseMargin($r);
        updateLineTotals($r, parseFloat($('#tva_rate').val()) || 0);
    }
    updateGlobalTotals();
    return $r;
}
$(document).on('click', '#add_divers_item, #add_divers_item_consigne', function () {
    var $r = addDiversLine($(this).data('type') === 'consigne');
    var f = $r.find(this.id === 'add_divers_item' ? '.ref-code' : '.unit_price_ht').first();
    f.trigger('focus');
    scheduleDraftSave();
});

// === SOUMISSION ===
$('#salesForm').on('submit', function () {
    $('#lines_body tr').each(function () {
        var $r = $(this);
        var puHt  = parseFloat($r.find('.unit_price_ht').val().replace(',','.'))  || 0;
        var puTtc = parseFloat($r.find('.unit_price_ttc').val().replace(',','.')) || 0;
        var qty   = parseFloat($r.find('.quantity').val().replace(',','.'))        || 0;
        var remise = parseFloat($r.find('.remise').val().replace(',','.'))         || 0;
        $r.find('.unit_price_ht').val(puHt.toFixed(2));
        $r.find('.unit_price_ttc').val(puTtc.toFixed(2));
        $r.find('.quantity').val(qty.toFixed(2));
        $r.find('.remise').val(remise.toFixed(2));
    });
});

var submitting = false;
var SUBMIT_CFG = {
    'validate':             { title: 'Valider le bon de livraison ?',     ok: 'Valider le BL',        color: '#0d6efd', icon: 'question', route: '{{ route("sales.delivery.store") }}' },
    'validate_and_invoice': { title: 'Valider et facturer ?',             ok: 'Valider et facturer',  color: '#198754', icon: 'question', route: '{{ route("sales.delivery.store_and_invoice") }}' },
    'save_draft':           { title: 'Enregistrer ce devis ?',            ok: 'Enregistrer le devis', color: '#e0a800', icon: 'question', route: '{{ route("devis.store") }}' },
    'save_commande':        { title: 'Enregistrer cette commande vente ?', ok: 'Enregistrer la commande', color: '#dc3545', icon: 'question', route: '{{ route("commande.store") }}' }
};
function validateForm() {
    var cid = $('#customer_id').val();
    if (!cid || cid === '%%%') return 'Sélectionnez un client.';
    var $rows = $('#lines_body tr');
    if (!$rows.length) return 'Ajoutez au moins une ligne.';
    var err = '';
    $rows.each(function (idx) {
        var $r = $(this), n = idx + 1;
        var qty = parseFloat(($r.find('.quantity').val() || '').replace(',', '.')) || 0;
        if (qty <= 0) { err = 'Ligne ' + n + ' : la quantité doit être supérieure à 0.'; return false; }
        if ($r.hasClass('divers-line')) {
            if (!$.trim($r.find('.ref-code').val())) { err = 'Ligne ' + n + ' : la référence est obligatoire.'; return false; }
            if (!$.trim($r.find('.des-name').val())) { err = 'Ligne ' + n + ' : la désignation est obligatoire.'; return false; }
        }
    });
    return err;
}
function lossLinesCount() {
    var n = 0;
    $('#lines_body tr').each(function () {
        var t = $(this).find('.margin-display').text().replace('%', '').replace(',', '.');
        var m = parseFloat(t);
        if (!isNaN(m) && m < 0) n++;
    });
    return n;
}

document.getElementById('salesForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (submitting) return;
    var form = this;
    var btn = e.submitter || null;
    var actionValue = btn ? btn.value : null;
    var cfg = SUBMIT_CFG[actionValue];
    if (!cfg) return;
    var err = validateForm();
    if (err) { Swal.fire({ icon: 'warning', title: 'Document incomplet', text: err }); return; }
    var cd = custData();
    var cname = (cd && (cd.name || cd.text)) ? String(cd.name || cd.text).toUpperCase() : '';
    var loss = lossLinesCount();
    var html = '<div class="text-start" style="font-size:.95rem">' +
        '<div>Client : <b>' + esc(cname) + '</b></div>' +
        '<div>Lignes : <b>' + $('#lines_body tr').length + '</b></div>' +
        '<div>Total HT : <b>' + esc($('#total_ht_global').text()) + ' €</b> &nbsp;·&nbsp; Total TTC : <b>' + esc($('#total_ttc_global').text()) + ' €</b></div>' +
        (loss ? '<div class="text-danger mt-2"><i class="fas fa-exclamation-triangle"></i> ' + loss + ' ligne(s) vendue(s) à perte</div>' : '') +
        '</div>';
    Swal.fire({
        icon: loss ? 'warning' : cfg.icon, title: cfg.title, html: html,
        showCancelButton: true, confirmButtonText: cfg.ok, cancelButtonText: 'Annuler',
        confirmButtonColor: cfg.color, reverseButtons: true, focusCancel: !!loss
    }).then(function (res) {
        if (!res.isConfirmed || submitting) return;
        submitting = true;
        form.action = cfg.route;
        $('.js-submit-btn').prop('disabled', true);
        if (btn) $(btn).html('<span class="spinner-border spinner-border-sm" role="status"></span> Enregistrement…');
        lsSet(DRAFT_LAST_KEY, JSON.stringify(collectDraft()));
        lsDel(DRAFT_KEY);
        form.submit();
    });
});
window.addEventListener('pageshow', function (ev) {
    if (ev.persisted && submitting) {
        submitting = false;
        $('.js-submit-btn').prop('disabled', false);
        $('#validateBlBtn').html(BL_HTML);
        $('button[value="save_commande"]').html('<i class="fas fa-clipboard-list"></i> Commande vente');
        $('button[value="save_draft"]').html('<i class="fas fa-file-alt"></i> Devis');
        $('button[value="validate_and_invoice"]').html('<i class="fas fa-file-invoice-dollar"></i> Valider et facturer');
        var cd = custData();
        applyBlState(cd && cd.type ? String(cd.type).toLowerCase().trim() : '');
    }
});

// Balance
$(document).on('click', '#balanceBtn', function () {
    var customerId   = $(this).data('customer-id');
    var customerName = $(this).data('customer-name');
    if (!customerId || customerId === '%%%') { Swal.fire('Erreur', 'Veuillez sélectionner un client valide.', 'error'); return; }
    $('#accountingModalLabel').text('Historique des écritures comptables - ' + customerName);
    var tbody = $('#accountingEntries');
    tbody.html('<tr><td colspan="5" class="text-center">Chargement...</td></tr>');
    $('#balanceSummary').hide();
    if (accountingEntriesCache[customerId]) { applyFilters(customerId); $('#accountingModal').modal('show'); }
    else {
        $.ajax({
            url: '/customers/' + customerId + '/accounting-entries', method: 'GET',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            success: function (data) { accountingEntriesCache[customerId] = data.entries || []; applyFilters(customerId); $('#accountingModal').modal('show'); },
            error: function () { tbody.html('<tr><td colspan="5" class="text-center text-danger">Erreur chargement</td></tr>'); Swal.fire('Erreur', 'Impossible de charger les écritures.', 'error'); }
        });
    }
});

$('#accountingFilterForm').on('submit', function (e) { e.preventDefault(); var cid = $('#balanceBtn').data('customer-id'); if (cid) applyFilters(cid); });
window.resetAccountingFilter = function () { var cid = $('#balanceBtn').data('customer-id'); $('#accountingFilterForm')[0].reset(); $('#balanceSummary').hide(); if (cid) applyFilters(cid); };
window.showBalance = function () { var cid = $('#balanceBtn').data('customer-id'); if (cid) { $('#balanceSummary').show(); applyFilters(cid); } };

function applyFilters(customerId) {
    var tbody = $('#accountingEntries');
    var fd = new FormData($('#accountingFilterForm')[0]);
    var typeFilter = fd.get('type') || '';
    var startDate  = fd.get('start_date') ? new Date(fd.get('start_date')) : null;
    var endDate    = fd.get('end_date')   ? new Date(fd.get('end_date'))   : null;
    var entries = (accountingEntriesCache[customerId] || []).filter(function (entry) {
        if (typeFilter) { if (typeFilter === 'Factures' && entry.type !== 'Facture') return false; if (typeFilter === 'Avoirs' && entry.type !== 'Avoir') return false; if (typeFilter === 'Règlements' && (entry.type === 'Facture' || entry.type === 'Avoir')) return false; }
        if (startDate || endDate) { if (!entry.date || entry.date === '-') return false; var p = entry.date.split('/'); var ed = new Date(p[2]+'-'+p[1]+'-'+p[0]); if (startDate && ed < startDate) return false; if (endDate && ed > endDate) return false; }
        return true;
    });
    var debits = 0, credits = 0;
    entries.forEach(function (e) { if (e.type === 'Facture') debits += parseFloat(e.amount)||0; else credits += parseFloat(e.amount)||0; });
    var balance = debits - credits;
    $('#debits').text(debits.toFixed(2).replace('.',',') + ' €');
    $('#credits').text(credits.toFixed(2).replace('.',',') + ' €');
    $('#balance').text(balance.toFixed(2).replace('.',',') + ' €').removeClass('text-success text-danger').addClass(balance >= 0 ? 'text-success' : 'text-danger');
    tbody.html('');
    if (entries.length === 0) { tbody.html('<tr><td colspan="5" class="text-center text-muted">Aucune écriture comptable trouvée.</td></tr>'); return; }
    entries.forEach(function (entry) {
        var row = document.createElement('tr');
        row.innerHTML = '<td>' + (entry.type||'-') + '</td><td>' + (entry.numdoc||entry.reference||'-') + '</td><td>' + (entry.date||'-') + '</td><td>' + (entry.amount !== undefined ? Number(entry.amount).toFixed(2).replace('.',',') : '-') + ' €</td><td>' + (entry.status||'-') + '</td>';
        tbody.append(row);
    });
}

// Sélection auto texte
$(document).on('focus click', '.unit_price_ht, .unit_price_ttc', function () { this.select(); });

// === DATE DU DOCUMENT : toujours aujourd'hui par défaut ===
function todayStr() { var d = new Date(); return d.getFullYear() + '-' + ('0' + (d.getMonth() + 1)).slice(-2) + '-' + ('0' + d.getDate()).slice(-2); }
$('#order_date').val(todayStr()).on('change blur', function () { if (!$(this).val()) $(this).val(todayStr()); });
$('#plate_search').on('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); $('#searchByPlateBtn').trigger('click'); } });

// === ENTRÉE CLAVIER : ne soumet jamais le formulaire ===
$('#salesForm').on('keydown', function (e) {
    if (e.key !== 'Enter') return;
    var $t = $(e.target);
    if ($t.is('textarea, button, a, [type=submit], #plate_search')) return;
    e.preventDefault();
    if ($t.is('.quantity, .unit_price_ht, .unit_price_ttc, .remise, .cost-price-input, .purchase-discount')) {
        $('#search_item').trigger('focus');
    }
});
$(document).on('input', '.remise', function () { $(this).closest('tr').data('remiseManual', true); });

// === BROUILLON AUTOMATIQUE (navigateur) ===
var DRAFT_KEY = 'aznegoce_draft_direct_delivery_{{ Auth::id() ?? 0 }}';
var DRAFT_LAST_KEY = DRAFT_KEY + '_last';
var DRAFT_MAX_AGE = 7 * 24 * 3600 * 1000;
var draftTimer = null, restoring = false;
function lsGet(k) { try { return window.localStorage.getItem(k); } catch (e) { return null; } }
function lsSet(k, v) { try { window.localStorage.setItem(k, v); } catch (e) {} }
function lsDel(k) { try { window.localStorage.removeItem(k); } catch (e) {} }

function collectDraft() {
    var lines = [];
    $('#lines_body tr').each(function () {
        var $r = $(this);
        var base = {
            cost: $r.find('.cost-price-input').val(), supplierId: $r.find('.supplier-select').val() || '',
            pdisc: $r.find('.purchase-discount').val(), qty: $r.find('.quantity').val(),
            puHt: $r.find('.unit_price_ht').val(), puTtc: $r.find('.unit_price_ttc').val(),
            remise: $r.find('.remise').val(), manual: !!$r.data('remiseManual'), last: $r.data('last-modified') || 'ht'
        };
        if ($r.hasClass('divers-line')) {
            base.kind = 'divers'; base.consigne = ($r.attr('data-is-consigne') === '1');
            base.code = $r.find('.ref-code').val(); base.name = $r.find('.des-name').val();
        } else {
            base.kind = 'item'; base.item = $r.data('draftItem') || null;
        }
        lines.push(base);
    });
    var cid = $('#customer_id').val(), cd = custData();
    return { ts: Date.now(), customer: (cid && cid !== '%%%' && cd) ? pickCust(cd) : null, notes: $('#notes').val() || '', lines: lines };
}
function saveDraft() {
    if (restoring || submitting) return;
    var d = collectDraft();
    if (!d.lines.length) { lsDel(DRAFT_KEY); return; }
    lsSet(DRAFT_KEY, JSON.stringify(d));
}
function scheduleDraftSave() { clearTimeout(draftTimer); draftTimer = setTimeout(saveDraft, 800); }
$('#salesForm').on('input change', scheduleDraftSave);
$(document).on('click', '.remove_line', scheduleDraftSave);

function restoreDraft(d) {
    restoring = true;
    try {
        if (d.customer && d.customer.id) {
            restoredCustomerData = d.customer;
            var $c = $('#customer_id');
            var exists = $c.find('option').filter(function () { return String(this.value) === String(d.customer.id); }).length;
            if (!exists) $c.append(new Option(d.customer.text || d.customer.name || '', d.customer.id, true, true));
            $c.val(d.customer.id).trigger('change');
        }
        $('#notes').val(d.notes || '');
        (d.lines || []).forEach(function (l) {
            if (l.kind === 'divers') addDiversLine(!!l.consigne, l);
            else if (l.item) addItemLine(l.item, { restore: true, values: l });
        });
        updateGlobalTotals();
    } finally { restoring = false; }
    saveDraft();
}
function offerDraft(key, serverError) {
    var raw = lsGet(key);
    if (!raw) return;
    var d = null;
    try { d = JSON.parse(raw); } catch (e) { lsDel(key); return; }
    if (!d || !d.lines || !d.lines.length || (Date.now() - d.ts) > DRAFT_MAX_AGE) { lsDel(key); return; }
    var when = new Date(d.ts).toLocaleString('fr-FR');
    var cname = d.customer ? (d.customer.name || d.customer.text || '') : 'aucun client';
    Swal.fire({
        icon: 'info',
        title: serverError ? 'Document non enregistré' : 'Brouillon trouvé',
        html: (serverError ? 'L\'enregistrement a échoué. ' : '') + 'Document commencé le <b>' + esc(when) + '</b><br>Client : <b>' + esc(String(cname).toUpperCase()) + '</b> — ' + d.lines.length + ' ligne(s)',
        showDenyButton: true, confirmButtonText: 'Restaurer', denyButtonText: 'Supprimer', allowOutsideClick: false
    }).then(function (res) {
        if (res.isConfirmed) restoreDraft(d);
        else if (res.isDenied) lsDel(key);
    });
}
setTimeout(function () {
    if (window.hadServerError && lsGet(DRAFT_LAST_KEY)) { offerDraft(DRAFT_LAST_KEY, true); }
    else { offerDraft(DRAFT_KEY, false); }
}, 400);

}); // end ready
</script>

<!-- Modal Véhicule Rapide -->
<div class="modal fade" id="addVehicleInlineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-car"></i> Créer un véhicule manuel</h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="quickVehicleForm" novalidate>
                <div class="modal-body">
                            <div class="btn-group w-100 mb-3" role="group" id="vehModeTabs">
                                <button type="button" class="btn btn-primary" data-mode="free"><i class="fas fa-keyboard"></i> Saisie libre</button>
                                <button type="button" class="btn btn-outline-primary" data-mode="tecdoc"><i class="fas fa-database"></i> À partir de TecDoc</button>
                            </div>
                            <div id="vehPaneTecdoc" style="display:none">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Immatriculation <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="quick_license_plate" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">Marque <span class="text-danger">*</span></label>
                            <select id="quick_brand_id" class="form-control select2-brand" style="width:100%;" required>
                                <option value="">Rechercher une marque...</option>
                                @foreach($brands as $brand)
                                    <option value="{{ $brand['id'] }}" data-name="{{ $brand['name'] }}">{{ $brand['name'] }}</option>
                                @endforeach
                            </select>
                            <input type="hidden" id="quick_brand_name">
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <label class="form-label">Modèle <span class="text-danger">*</span></label>
                            <select id="quick_model_id" class="form-control select2-model" style="width:100%;" required disabled>
                                <option value="">D'abord choisir une marque</option>
                            </select>
                            <input type="hidden" id="quick_model_name">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Motorisation <span class="text-danger">*</span></label>
                            <select id="quick_engine_id" class="form-control select2-engine" style="width:100%;" required disabled>
                                <option value="">D'abord choisir un modèle</option>
                            </select>
                            <input type="hidden" id="quick_engine_description">
                            <input type="hidden" id="quick_linkage_target_id">
                        </div>
                    </div>
                </div>
                            <div id="vehPaneFree">
                                <label class="form-label">Immatriculation ou description du véhicule <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="free_vehicle_label" maxlength="50" autocomplete="off" placeholder="Ex : AB-123-CD   ou   Polo 6 modèle 2012">
                                <small class="text-muted">Saisie libre : tout ce que vous écrivez ici est enregistré tel quel dans le champ « immatriculation » (50 caractères max.). Aucune marque ni motorisation à choisir.</small>
                            </div>
                        </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Créer et sélectionner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<meta name="csrf-token" content="{{ csrf_token() }}">
<script>
var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

$(document).ready(function () {
    var $modal = $('#addVehicleInlineModal');
    var $form  = $('#quickVehicleForm');

    // ── Bouton TecDoc : ouvre le modal via JS (plus fiable que data-toggle) ──
    $('#openVehicleModal').on('click', function () {
        $modal.modal('show');
    });


    function initTecdocSelect2() {
        ['#quick_brand_id','#quick_model_id','#quick_engine_id'].forEach(function (s) { if ($(s).hasClass('select2-hidden-accessible')) $(s).select2('destroy'); });
        $('#quick_brand_id').select2({ width:'100%', placeholder:'Rechercher une marque...', dropdownParent:$modal, minimumResultsForSearch: 0, language:{noResults:function(){return "Aucun résultat";},searching:function(){return "Recherche…";}} });
        $('#quick_model_id').select2({ width:'100%', placeholder:'Choisir un modèle', allowClear:true, dropdownParent:$modal, minimumResultsForSearch: 0, language:{noResults:function(){return "Aucun résultat";},searching:function(){return "Recherche…";}} });
        $('#quick_engine_id').select2({ width:'100%', placeholder:'Choisir une motorisation', allowClear:true, dropdownParent:$modal, minimumResultsForSearch: 0, language:{noResults:function(){return "Aucun résultat";},searching:function(){return "Recherche…";}} });
    }

    $modal.on('shown.bs.modal', function () {
        $form[0].reset();
        $('#quick_brand_name,#quick_model_name,#quick_engine_description,#quick_linkage_target_id').val('');
        $('#quick_model_id,#quick_engine_id').empty().append('<option value="">...</option>').prop('disabled',true);
        initTecdocSelect2();
        $('#quick_license_plate').focus();
    });

    $(document).on('change','#quick_brand_id', function () {
        var brandId = $(this).val();
        $('#quick_brand_name').val($(this).find('option:selected').text());
        var $model = $('#quick_model_id').empty().append('<option value="">Chargement...</option>').prop('disabled',true);
        $('#quick_engine_id').empty().append('<option value="">...</option>').prop('disabled',true);
        if (!brandId) return;
        $.get('{{ route("getModels") }}', { brand_id:brandId }, function (data) {
            $model.empty().append('<option value="">Choisir un modèle</option>');
            data.forEach(function (m) { $model.append('<option value="'+m.id+'" data-name="'+m.name+'">'+m.name+'</option>'); });
            $model.prop('disabled',false);
        });
    });

    $(document).on('change','#quick_model_id', function () {
        var modelId = $(this).val();
        $('#quick_model_name').val($(this).find('option:selected').data('name') || $(this).find('option:selected').text());
        var $engine = $('#quick_engine_id').empty().append('<option value="">Chargement...</option>').prop('disabled',true);
        if (!modelId) return;
        $.get('{{ route("getEngines") }}', { model_id:modelId }, function (data) {
            $engine.empty().append('<option value="">Choisir une motorisation</option>');
            data.forEach(function (e) { $engine.append('<option value="'+e.id+'" data-description="'+e.description+'" data-linking-target-id="'+e.linkageTargetId+'">'+e.description+'</option>'); });
            $engine.prop('disabled',false);
        });
    });

    $(document).on('change','#quick_engine_id', function () {
        var $opt = $(this).find('option:selected');
        $('#quick_engine_description').val($opt.data('description') || $opt.text());
        $('#quick_linkage_target_id').val($opt.data('linking-target-id') || $(this).val());
    });

    // ── Mode « saisie libre » du véhicule manuel ──
    var vehMode = 'free';
    function setVehMode(m) {
        vehMode = m;
        $('#vehModeTabs button').each(function () {
            var on = $(this).data('mode') === m;
            $(this).toggleClass('btn-primary', on).toggleClass('btn-outline-primary', !on);
        });
        $('#vehPaneTecdoc').toggle(m === 'tecdoc');
        $('#vehPaneFree').toggle(m === 'free');
        if (m === 'free') { $('#free_vehicle_label').trigger('focus'); }
        else { initTecdocSelect2(); $('#quick_license_plate').trigger('focus'); }   // (ré)initialise les listes une fois le panneau visible
    }
    $(document).on('click', '#vehModeTabs button', function () { setVehMode($(this).data('mode')); });
    $('#addVehicleInlineModal').on('show.bs.modal', function () { $('#free_vehicle_label').val(''); setVehMode('free'); });
    $('#addVehicleInlineModal').on('shown.bs.modal', function () { if (vehMode === 'free') $('#free_vehicle_label').trigger('focus'); });
    // listes déroulantes TecDoc : toujours un champ de recherche, et le curseur y va dès l'ouverture
    $(document).on('select2:open', '#quick_brand_id, #quick_model_id, #quick_engine_id', function () {
        setTimeout(function () { var f = document.querySelector('.select2-container--open .select2-search__field'); if (f) f.focus(); }, 0);
    });
    // enregistré AVANT le handler TecDoc : en mode libre, celui-ci n'est pas exécuté
    $form.on('submit', function (e) {
        if (vehMode !== 'free') return;
        e.preventDefault(); e.stopImmediatePropagation();
        var customerId = $('#customer_id').val();
        if (!customerId || customerId === '%%%') { Swal.fire('Erreur', 'Sélectionnez un client d\'abord', 'error'); return; }
        var label = $.trim($('#free_vehicle_label').val());
        if (!label) { Swal.fire('Champ manquant', 'Saisissez une immatriculation ou une description du véhicule.', 'warning'); return; }
        $.ajax({
            url: '/customers/' + customerId + '/vehicles/quick-store-free', method: 'POST', data: { _token: csrfToken, license_plate: label },
            success: function (res) {
                if (res.success) {
                    var $v = $('#vehicle_id');
                    if (!$v.find('option[value="' + res.vehicle.id + '"]').length) $v.append(new Option(res.vehicle.text, res.vehicle.id, true, true));
                    $v.val(res.vehicle.id).trigger('change');
                    $('#addVehicleInlineModal').modal('hide');
                    Swal.fire('Succès', 'Véhicule créé et sélectionné !', 'success');
                } else { Swal.fire('Erreur', res.message || 'Erreur inconnue', 'error'); }
            },
            error: function (xhr) {
                var m = (xhr.responseJSON && xhr.responseJSON.errors && xhr.responseJSON.errors.license_plate) ? xhr.responseJSON.errors.license_plate.join(', ') : ((xhr.responseJSON && xhr.responseJSON.message) || 'Erreur inconnue');
                Swal.fire('Erreur', m, 'error');
            }
        });
    });

    $form.on('submit', function (e) {
        e.preventDefault();
        var customerId = $('#customer_id').val();
        if (!customerId || customerId === '%%%') { Swal.fire('Erreur','Sélectionnez un client d\'abord','error'); return; }
        var formData = { _token:csrfToken, license_plate:$.trim($('#quick_license_plate').val()).toUpperCase(), brand_id:$('#quick_brand_id').val(), brand_name:$('#quick_brand_id').find('option:selected').text()||$('#quick_brand_name').val(), model_id:$('#quick_model_id').val(), model_name:$('#quick_model_id').find('option:selected').data('name')||$('#quick_model_id').find('option:selected').text()||$('#quick_model_name').val(), engine_id:$('#quick_engine_id').val(), engine_description:$('#quick_engine_description').val()||$('#quick_engine_id').find('option:selected').text(), linkage_target_id:$('#quick_linkage_target_id').val()||$('#quick_engine_id').val() };
        var required = ['license_plate','brand_id','brand_name','model_id','model_name','engine_id','engine_description','linkage_target_id'];
        for (var f = 0; f < required.length; f++) { if (!formData[required[f]]) { Swal.fire('Champ manquant','Remplissez : ' + required[f].replace(/_/g,' '),'warning'); return; } }
        $.ajax({
            url:'/customers/'+customerId+'/vehicles/quick-store', method:'POST', data:formData,
            success:function(res) { if(res.success) { var text=formData.license_plate+' ('+formData.brand_name+' '+formData.model_name+' - '+formData.engine_description+')'; $('#vehicle_id').append(new Option(text,res.vehicle.id,true,true)).trigger('change'); $modal.modal('hide'); Swal.fire('Succès','Véhicule créé et sélectionné !','success'); } else { Swal.fire('Erreur',res.message||'Erreur inconnue','error'); } },
            error:function(xhr) { var msg='Erreur<br><ul>'; var errors=xhr.responseJSON&&xhr.responseJSON.errors; if(errors){for(var f in errors){msg+='<li>'+f+' : '+errors[f].join(', ')+'</li>';}}else{msg=(xhr.responseJSON&&xhr.responseJSON.message)||'Erreur inconnue';} Swal.fire('Erreur validation',msg,'error'); }
        });
    });

    $('#searchByPlateBtn').on('click', async function () {
        var btn=$('#searchByPlateBtn'), input=$('#plate_search');
        var plate=input.val().trim().toUpperCase().replace(/[^A-Z0-9]/g,'');
        if(!plate||plate.length<4){return Swal.fire('Plaque invalide','Veuillez entrer une plaque correcte','warning');}
        btn.prop('disabled',true).find('.spinner-border').removeClass('d-none');
        input.prop('disabled',true);
        try {
            var customerId=$('#customer_id').val();
            if(!customerId||customerId==='%%%'){throw new Error('Veuillez d\'abord sélectionner un client');}
            var brand='INCONNUE',model='',engine='';
            try { var resp=await fetch('https://api.apiplaqueimmatriculation.com/plaque?immatriculation='+plate+'&token=acce455746476e1d0679a0aa1c4ae93f&pays=FR'); var json=await resp.json(); if(json&&json.data&&!json.data.erreur){brand=json.data.marque||'INCONNUE';model=json.data.modele||'';engine=json.data.sra_commercial||json.data.code_moteur||'';} } catch(e){}
            var query=new URLSearchParams({license_plate:plate,brand_name:brand,model_name:model,engine_description:engine});
            var result=await $.ajax({url:'/customers/'+customerId+'/vehicles/from-plate?'+query,method:'GET',headers:{'X-CSRF-TOKEN':csrfToken,'Accept':'application/json'}});
            if(result.success){$('#vehicle_id').append(new Option(result.vehicle.text,result.vehicle.id,true,true)).trigger('change');Swal.fire({icon:'success',title:'Véhicule ajouté !',text:result.vehicle.text,timer:2500,toast:true,position:'top-end'});input.val('');}
        } catch(err){Swal.fire('Erreur',err.message||'Impossible d\'ajouter le véhicule','error');}
        finally{btn.prop('disabled',false).find('.spinner-border').addClass('d-none');input.prop('disabled',false);}
    });
});
</script>








<style>
#quickCustomerModal .modal-content{border:none;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(30,45,74,.25)}
#quickCustomerModal .ncm-head{background:linear-gradient(135deg,#1E2D4A 0%,#2D4A8A 100%);color:#fff;padding:16px 22px;display:flex;align-items:center;justify-content:space-between;position:relative}
#quickCustomerModal .ncm-head::after{content:'';position:absolute;left:0;right:0;bottom:0;height:3px;background:linear-gradient(90deg,#3B82F6,#10B981,#F59E0B)}
#quickCustomerModal .ncm-head h5{margin:0;font-size:1rem;font-weight:700;color:#fff}
#quickCustomerModal .ncm-head small{display:block;color:rgba(255,255,255,.6);font-size:.74rem;margin-top:2px}
#quickCustomerModal .ncm-x{background:none;border:0;color:#fff;font-size:1.6rem;line-height:1;opacity:.8;cursor:pointer;padding:0 4px}
#quickCustomerModal .ncm-x:hover{opacity:1}
#quickCustomerModal .modal-body{background:#F0F4FF;padding:18px 22px 6px}
#quickCustomerModal .ncm-sec{font-size:.74rem;font-weight:800;color:#1E2D4A;letter-spacing:.07em;text-transform:uppercase;display:flex;align-items:center;gap:7px;margin:4px 0 10px;padding-bottom:6px;border-bottom:1.5px solid #E2E8F0}
#quickCustomerModal .ncm-sec i{color:#3B82F6}
#quickCustomerModal .ncm-sec:not(:first-child){margin-top:16px}
#quickCustomerModal label{font-size:.7rem;font-weight:700;color:#6B7A99;text-transform:uppercase;letter-spacing:.05em;margin-bottom:3px}
#quickCustomerModal .ncm-req{color:#EF4444}
#quickCustomerModal .form-control,#quickCustomerModal .form-select{border:1.5px solid #E2E8F0;border-radius:8px;font-size:.86rem;padding:7px 11px;height:auto}
#quickCustomerModal .form-control:focus,#quickCustomerModal .form-select:focus{border-color:#3B82F6;box-shadow:0 0 0 3px rgba(59,130,246,.13)}
#quickCustomerModal .is-invalid{border-color:#EF4444!important}
#quickCustomerModal .ncm-err{color:#EF4444;font-size:.72rem;margin-top:2px;display:none}
#quickCustomerModal .ncm-hint{font-size:.72rem;color:#6B7A99;margin-top:3px}
#quickCustomerModal .ncm-toggle{cursor:pointer;user-select:none}
#quickCustomerModal .ncm-toggle .ncm-chev{margin-left:auto;color:#6B7A99;transition:transform .2s}
#quickCustomerModal .ncm-toggle.closed .ncm-chev{transform:rotate(-90deg)}
#quickCustomerModal .ncm-toggle:hover{color:#3B82F6}
#quickCustomerModal .ncm-opt{font-size:.62rem;font-weight:700;color:#6B7A99;background:#E2E8F0;border-radius:10px;padding:1px 8px;letter-spacing:.03em;text-transform:none}

#quickCustomerModal .modal-footer{background:#fff;border-top:1.5px solid #E2E8F0;padding:12px 22px;display:flex;justify-content:space-between;align-items:center}
#quickCustomerModal .ncm-cancel{background:none;border:1.5px solid #E2E8F0;color:#6B7A99;border-radius:8px;padding:8px 18px;font-size:.84rem;font-weight:600;cursor:pointer}
#quickCustomerModal .ncm-cancel:hover{border-color:#3B82F6;color:#3B82F6}
#quickCustomerModal .ncm-save{background:linear-gradient(135deg,#10B981,#059669);border:0;color:#fff;border-radius:8px;padding:9px 22px;font-size:.86rem;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;gap:7px}
#quickCustomerModal .ncm-save:disabled{opacity:.6;cursor:wait}
#quickCustomerModal .ncm-global{background:#FEE2E2;color:#991B1B;border-radius:8px;padding:8px 12px;font-size:.8rem;margin-bottom:10px;display:none}
</style>

<div class="modal fade" id="quickCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="ncm-head">
                <div>
                    <h5><i class="fas fa-user-plus me-2"></i>Nouveau client</h5>
                    <small>Le client sera sélectionné automatiquement sur cette commande</small>
                </div>
                <button type="button" class="ncm-x" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Fermer">&times;</button>
            </div>

            <form id="quickCustomerForm" novalidate autocomplete="off">
                <div class="modal-body">
                    <div class="ncm-global" id="ncmGlobal"></div>

                    <div class="ncm-sec"><i class="fas fa-user"></i> Identité</div>
                    <div class="row g-2">
                        <div class="col-md-8">
                            <label>Nom complet <span class="ncm-req">*</span></label>
                            <input type="text" name="name" class="form-control" maxlength="255" placeholder="Ex : DUPONT JEAN" required style="text-transform:uppercase;" autocapitalize="characters" spellcheck="false">
                            <div class="ncm-err" data-for="name"></div>
                        </div>
                        <div class="col-md-4">
                            <label>Type <span class="ncm-req">*</span></label>
                            <select name="type" class="form-select" required>
                                <option value="particulier">Particulier</option>
                                <option value="jobber">Jobber</option>
                                <option value="professionnel">Professionnel</option>
                            </select>
                            <div class="ncm-err" data-for="type"></div>
                        </div>
                        <div class="col-md-12"><div class="ncm-hint" id="ncmTypeHint"></div></div>
                    </div>

                    <div class="ncm-sec"><i class="fas fa-address-card"></i> Contact</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label>Téléphone</label>
                            <input type="text" name="phone1" class="form-control" maxlength="20" placeholder="06 00 00 00 00">
                            <div class="ncm-err" data-for="phone1"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" maxlength="255" placeholder="contact@exemple.fr">
                            <div class="ncm-err" data-for="email"></div>
                        </div>
                    </div>

                    <div class="ncm-sec"><i class="fas fa-map-marker-alt"></i> Adresse</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label>Adresse</label>
                            <input type="text" name="address" class="form-control" maxlength="255" placeholder="N° et rue">
                            <div class="ncm-err" data-for="address"></div>
                        </div>
                        <div class="col-md-2">
                            <label>Code postal</label>
                            <input type="text" name="address_delivery" class="form-control" maxlength="255" placeholder="75001" inputmode="numeric">
                            <div class="ncm-err" data-for="address_delivery"></div>
                        </div>
                        <div class="col-md-4">
                            <label>Ville</label>
                            <input type="text" name="city" class="form-control" maxlength="100" placeholder="Paris">
                            <div class="ncm-err" data-for="city"></div>
                        </div>
                    </div>

                    <div class="ncm-sec ncm-toggle closed" id="ncmSaleHead" role="button" tabindex="0"><i class="fas fa-euro-sign"></i> Paramètres de vente <span class="ncm-opt">Jobber / Professionnel</span><i class="fas fa-chevron-down ncm-chev"></i></div>
                    <div id="ncmSale" style="display:none;">
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label>TVA <span class="ncm-req">*</span></label>
                            <select name="tva_group_id" class="form-select" data-opt="tvaGroups" required><option value="">Chargement…</option></select>
                            <div class="ncm-err" data-for="tva_group_id"></div>
                        </div>
                        <div class="col-md-4">
                            <label>Groupe remise <span class="ncm-req">*</span></label>
                            <select name="discount_group_id" class="form-select" data-opt="discountGroups" required><option value="">Chargement…</option></select>
                            <div class="ncm-err" data-for="discount_group_id"></div>
                        </div>
                        <div class="col-md-4">
                            <label>Plafond (€)</label>
                            <input type="number" step="0.01" min="0" name="plafond" class="form-control" value="0">
                            <div class="ncm-err" data-for="plafond"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Condition de paiement <span class="ncm-req">*</span></label>
                            <select name="payment_term_id" class="form-select" data-opt="paymentTerms" required><option value="">Chargement…</option></select>
                            <div class="ncm-err" data-for="payment_term_id"></div>
                        </div>
                        <div class="col-md-6">
                            <label>Mode de paiement <span class="ncm-req">*</span></label>
                            <select name="payment_mode_id" class="form-select" data-opt="paymentModes" required><option value="">Chargement…</option></select>
                            <div class="ncm-err" data-for="payment_mode_id"></div>
                        </div>
                    </div>
                    </div>

                    <div class="ncm-sec ncm-toggle closed" id="ncmMoreBtn" role="button" tabindex="0"><i class="fas fa-building"></i> Informations professionnelles <span class="ncm-opt">SIRET · IBAN · pays</span><i class="fas fa-chevron-down ncm-chev"></i></div>
                    <div id="ncmMore" style="display:none;">
                        <div class="row g-2">
                            <div class="col-md-4"><label>SIRET</label><input type="text" name="matfiscal" class="form-control" maxlength="100" placeholder="14 chiffres"><div class="ncm-err" data-for="matfiscal"></div></div>
                            <div class="col-md-5"><label>IBAN</label><input type="text" name="bank_no" class="form-control" maxlength="100" placeholder="FR76…"><div class="ncm-err" data-for="bank_no"></div></div>
                            <div class="col-md-3"><label>Pays</label><input type="text" name="country" class="form-control" maxlength="100" value="France"><div class="ncm-err" data-for="country"></div></div>
                        </div>
                    </div>
                    <div style="height:8px"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="ncm-cancel" data-bs-dismiss="modal" data-dismiss="modal">Annuler</button>
                    <button type="submit" class="ncm-save" id="ncmSave"><i class="fas fa-check"></i> Créer et sélectionner</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    var OPTIONS_URL = @json(route('customers.form-options'));
    var STORE_URL   = @json(route('customers.quick-store'));

    var modalEl = document.getElementById('quickCustomerModal');
    var form    = document.getElementById('quickCustomerForm');
    var saveBtn = document.getElementById('ncmSave');
    var globalE = document.getElementById('ncmGlobal');
    var modal   = null;
    var optionsLoaded = false, busy = false;

    function csrf() {
        var m = document.querySelector('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }
    function esc(s) {
        return String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    function getModal() {
        if (!modal) modal = new bootstrap.Modal(modalEl);
        return modal;
    }

    /* ---------- erreurs ---------- */
    function clearErrors() {
        globalE.style.display = 'none'; globalE.textContent = '';
        form.querySelectorAll('.is-invalid').forEach(function (e) { e.classList.remove('is-invalid'); });
        form.querySelectorAll('.ncm-err').forEach(function (e) { e.style.display = 'none'; e.textContent = ''; });
    }
    function setError(name, msg) {
        var el = form.elements[name], box = form.querySelector('.ncm-err[data-for="' + name + '"]');
        if (el) el.classList.add('is-invalid');
        if (box) { box.textContent = msg; box.style.display = 'block'; }
        // si le champ est dans la partie facultative, on l'ouvre
        if (el && el.closest('#ncmMore')) showMore(true);
        if (el && el.closest('#ncmSale')) showSale(true);
    }
    function showGlobal(msg) { globalE.textContent = msg; globalE.style.display = 'block'; }

    function showMore(open) {
        document.getElementById('ncmMore').style.display = open ? 'block' : 'none';
        document.getElementById('ncmMoreBtn').classList.toggle('closed', !open);
    }
    function showSale(open) {
        document.getElementById('ncmSale').style.display = open ? 'block' : 'none';
        document.getElementById('ncmSaleHead').classList.toggle('closed', !open);
    }
    showMore(false); showSale(false);
    var moreHead = document.getElementById('ncmMoreBtn');
    moreHead.addEventListener('click', function () { showMore(document.getElementById('ncmMore').style.display === 'none'); });
    moreHead.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); moreHead.click(); } });
    var saleHead = document.getElementById('ncmSaleHead');
    saleHead.addEventListener('click', function () { showSale(document.getElementById('ncmSale').style.display === 'none'); });
    saleHead.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); saleHead.click(); } });

    /* ---------- listes déroulantes (chargées une seule fois) ---------- */
    function fillSelect(sel, rows, labelFn) {
        sel.innerHTML = '';
        rows.forEach(function (r, i) {
            var o = document.createElement('option');
            o.value = r.id; o.textContent = labelFn(r);
            if (i === 0) o.selected = true;
            sel.appendChild(o);
        });
        if (!rows.length) sel.innerHTML = '<option value="">— aucune —</option>';
    }
    function loadOptions() {
        if (optionsLoaded) return Promise.resolve();
        return fetch(OPTIONS_URL, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { if (!r.ok) throw new Error('http ' + r.status); return r.json(); })
            .then(function (d) {
                fillSelect(form.elements.tva_group_id,      d.tvaGroups      || [], function (x) { return x.name + ' (' + x.rate + '%)'; });
                fillSelect(form.elements.discount_group_id, d.discountGroups || [], function (x) { return x.name + ' (' + x.discount_rate + '%)'; });
                fillSelect(form.elements.payment_term_id,   d.paymentTerms   || [], function (x) { return x.label; });
                fillSelect(form.elements.payment_mode_id,   d.paymentModes   || [], function (x) { return x.name; });
                optionsLoaded = true;
            });
    }

    /* ---------- aide selon le type ---------- */
    function typeHint() {
        var h = document.getElementById('ncmTypeHint');
        h.innerHTML = form.elements.type.value === 'particulier'
            ? '<i class="fas fa-info-circle"></i> Un particulier ne peut pas avoir de bon de livraison : la vente se fait en facture directe.'
            : '';
    }
    /* particulier : « Paramètres de vente » repliés ; jobber / professionnel : dépliés (+ infos professionnelles) */
    function syncType() {
        var t = form.elements.type.value;
        showSale(t !== 'particulier');
        showMore(t !== 'particulier');
    }
    form.elements.type.addEventListener('change', function () { typeHint(); syncType(); });

    /* nom complet : toujours en MAJUSCULES (le curseur reste en place) */
    form.elements.name.addEventListener('input', function () {
        var el = this, a = el.selectionStart, b = el.selectionEnd, up = el.value.toLocaleUpperCase('fr-FR');
        if (up !== el.value) { el.value = up; try { el.setSelectionRange(a, b); } catch (e) {} }
    });

    /* ---------- ouverture ---------- */
    document.addEventListener('click', function (e) {
        var b = e.target.closest ? e.target.closest('#openCreateCustomerModal') : null;
        if (!b) return;
        e.preventDefault();
        form.reset(); clearErrors(); typeHint(); syncType();
        getModal().show();
        loadOptions().catch(function () {
            showGlobal('Impossible de charger les listes (TVA, remises, paiements). Fermez puis rouvrez la fenêtre.');
        });
    });
    modalEl.addEventListener('shown.bs.modal', function () { form.elements.name.focus(); });

    /* ---------- sélection du client créé dans la commande ---------- */
    function selectCustomer(c) {
        var $c = $('#customer_id');
        $c.find('option').filter(function () { return String(this.value) === String(c.id); }).remove();
        var opt = new Option(c.text, c.id, true, true);
        $(opt).data('data', c);               // conserve tva / solde / type… pour le bandeau et le calcul des lignes
        $c.append(opt).trigger('change');     // déclenche le bandeau client, la TVA, l'état du bouton BL
    }

    /* ---------- envoi ---------- */
    function send(force) {
        var payload = {};
        new FormData(form).forEach(function (v, k) { payload[k] = v; });
        if (payload.name) payload.name = String(payload.name).trim().toLocaleUpperCase('fr-FR');
        if (force) payload.force = 1;
        return fetch(STORE_URL, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify(payload)
        }).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, body: j }; }); });
    }

    function done(c) {
        getModal().hide();
        selectCustomer(c);
        if (window.Swal) Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Client ' + (c.code || '') + ' sélectionné', showConfirmButton: false, timer: 2500 });
    }

    function submit(force) {
        if (busy) return;
        clearErrors();
        var ok = true;
        ['name', 'type', 'tva_group_id', 'discount_group_id', 'payment_term_id', 'payment_mode_id'].forEach(function (n) {
            var el = form.elements[n];
            if (!el || !String(el.value).trim()) { setError(n, 'Champ obligatoire'); ok = false; }
        });
        if (!ok) { var f = form.querySelector('.is-invalid'); if (f) f.focus(); return; }

        busy = true; saveBtn.disabled = true;
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création…';
        send(force).then(function (res) {
            var b = res.body || {};
            if (res.status === 200 && b.customer) { done(b.customer); return; }

            if (res.status === 409 && b.duplicate) {                       // client similaire déjà présent
                var list = (b.similar || []).map(function (s) {
                    return '<li><b>' + esc(s.code) + '</b> — ' + esc(s.name) + (s.phone1 ? ' · ' + esc(s.phone1) : '') + '</li>';
                }).join('');
                Swal.fire({
                    icon: 'warning', title: 'Client similaire existant',
                    html: '<ul style="text-align:left;margin:0 0 8px 18px;">' + list + '</ul>Voulez-vous utiliser le client existant ou créer un nouveau client ?',
                    showDenyButton: true, showCancelButton: true,
                    confirmButtonText: 'Utiliser l\'existant', denyButtonText: 'Créer quand même', cancelButtonText: 'Retour'
                }).then(function (r) {
                    if (r.isConfirmed && b.similar && b.similar[0]) { done(b.similar[0].customer); }
                    else if (r.isDenied) { busy = false; submit(true); }
                });
                return;
            }
            if (res.status === 422 && b.errors) {
                Object.keys(b.errors).forEach(function (k) { setError(k, b.errors[k][0]); });
                if (b.message && !Object.keys(b.errors).length) showGlobal(b.message);
                return;
            }
            if (res.status === 419 || res.status === 401) { showGlobal('Votre session a expiré. Rechargez la page (le brouillon de la commande est conservé).'); return; }
            showGlobal(b.message || 'Erreur lors de la création du client.');
        }).catch(function () {
            showGlobal('Erreur réseau. Vérifiez la connexion et réessayez.');
        }).then(function () {
            busy = false; saveBtn.disabled = false;
            saveBtn.innerHTML = '<i class="fas fa-check"></i> Créer et sélectionner';
        });
    }
    form.addEventListener('submit', function (e) { e.preventDefault(); submit(false); });
})();
</script>

</body>
</html>