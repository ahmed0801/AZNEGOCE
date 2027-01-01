<!DOCTYPE html>
<html lang="en">
<head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>AZ ERP</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />
<!-- jQuery + Bootstrap JS (v4) -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />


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
#panierDropdown + .dropdown-menu {
    width: 900px; /* Adjust the width as needed */
    min-width: 350px; /* Ensure a minimum width */
    padding: 10px; /* Add padding to create space inside the dropdown */
    border-radius: 8px; /* Optional: Rounded corners for a cleaner look */
}

.panier-dropdown {
    width: 100%; /* Use full width of the parent container */
    min-width: 350px; /* Ensure minimum width */
}

.panier-dropdown .notif-item {
    padding: 10px; /* Add padding between items */
    margin-bottom: 5px; /* Space between items */
    border-bottom: 1px solid #ddd; /* Optional: Border between items */
}

.dropdown-title {
    font-weight: bold;
    margin-bottom: 10px; /* Space below the title */
}

.notif-scroll {
    padding: 10px; /* Add padding inside the scrollable area */
}

.notif-center {
    padding: 5px 0; /* Space around each notification */
}

.dropdown-footer {
    padding: 10px;
    border-top: 1px solid #ddd; /* Optional: Border to separate the footer */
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



.card {
    border-radius: 12px;
    background: linear-gradient(135deg, #ffffff, #f8f9fa);
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card h3 {
    font-size: 1.8rem;
    color: #007bff;
    font-weight: 700;
}

.card h6 {
    font-size: 1rem;
    color: #6c757d;
}

.card-body {
    padding: 2rem;
}

.text-info {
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

/* ── AZ Modal Design (création + édition) ─────────────────── */
:root {
    --c-navy:   #1E2D4A;
    --c-blue:   #3B82F6;
    --c-mint:   #10B981;
    --c-amber:  #F59E0B;
    --c-red:    #EF4444;
    --c-bg:     #F0F4FF;
    --c-white:  #FFFFFF;
    --c-text:   #1A2B4A;
    --c-sub:    #6B7A99;
    --c-border: #E2E8F0;
    --shadow:   0 8px 32px rgba(30,45,74,0.12);
}
.az-modal .modal-content {
    border:none; border-radius:20px;
    overflow:hidden; box-shadow:var(--shadow);
}
.az-modal .modal-header {
    background:linear-gradient(135deg, var(--c-navy) 0%, #2D4A8A 100%);
    padding:20px 28px 16px; border:none; position:relative;
}
.az-modal .modal-header::after {
    content:''; position:absolute; bottom:0; left:0; right:0; height:3px;
    background:linear-gradient(90deg, var(--c-blue), var(--c-mint), var(--c-amber));
}
.az-modal .modal-title { color:white; font-size:1.05rem; font-weight:700; letter-spacing:0.02em; }
.az-modal .modal-subtitle { color:rgba(255,255,255,0.55); font-size:0.75rem; margin-top:2px; }
.az-modal .btn-close-white { filter: invert(1) grayscale(100%) brightness(200%); }
.az-stepper {
    display:flex; align-items:center;
    padding:18px 28px 0; background:var(--c-bg); gap:0;
}
.az-step { display:flex; align-items:center; flex:1; position:relative; }
.az-step-circle {
    width:32px; height:32px; border-radius:50%;
    background:white; border:2px solid var(--c-border);
    color:var(--c-sub); font-size:0.78rem; font-weight:700;
    display:flex; align-items:center; justify-content:center;
    transition:all 0.3s ease; flex-shrink:0; z-index:1;
}
.az-step.active .az-step-circle {
    background:var(--c-blue); border-color:var(--c-blue); color:white;
    box-shadow:0 0 0 4px rgba(59,130,246,0.2);
}
.az-step.done .az-step-circle { background:var(--c-mint); border-color:var(--c-mint); color:white; }
.az-step-label { font-size:0.72rem; font-weight:600; color:var(--c-sub); margin-left:8px; white-space:nowrap; transition:color 0.3s; }
.az-step.active .az-step-label { color:var(--c-blue); }
.az-step.done .az-step-label   { color:var(--c-mint); }
.az-step-line { flex:1; height:2px; background:var(--c-border); margin:0 10px; transition:background 0.4s; }
.az-step-line.done { background:var(--c-mint); }
.az-step-panel { display:none; animation:fadeSlide 0.3s ease; }
.az-step-panel.active { display:block; }
@keyframes fadeSlide {
    from { opacity:0; transform:translateX(12px); }
    to   { opacity:1; transform:translateX(0); }
}
.az-modal .modal-body { background:var(--c-bg); padding:20px 28px 8px; }
.az-field-group { display:grid; gap:14px; }
.az-field { display:flex; flex-direction:column; gap:5px; }
.az-label { font-size:0.73rem; font-weight:700; color:var(--c-sub); text-transform:uppercase; letter-spacing:0.06em; }
.az-label .required { color:var(--c-red); margin-left:2px; }
.az-input {
    border:1.5px solid var(--c-border); border-radius:8px;
    padding:9px 13px; font-size:0.875rem; color:var(--c-text);
    background:white; transition:border-color 0.2s, box-shadow 0.2s;
    outline:none; width:100%;
}
.az-input:focus { border-color:var(--c-blue); box-shadow:0 0 0 3px rgba(59,130,246,0.12); }
.az-input.is-invalid { border-color:var(--c-red); }
.az-input:disabled { background:#f1f5f9; color:#64748b; cursor:not-allowed; }
.az-select {
    appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236B7A99' d='M6 8L1 3h10z'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:32px;
}
.az-section-title {
    font-size:0.8rem; font-weight:700; color:var(--c-navy);
    letter-spacing:0.08em; text-transform:uppercase;
    display:flex; align-items:center; gap:8px;
    margin-bottom:12px; padding-bottom:8px; border-bottom:1.5px solid var(--c-border);
}
.az-section-title i { color:var(--c-blue); font-size:0.9rem; }
.az-modal .modal-footer {
    background:white; border-top:1.5px solid var(--c-border);
    padding:14px 28px; display:flex; justify-content:space-between; align-items:center;
}
.az-btn-prev {
    background:none; border:1.5px solid var(--c-border); color:var(--c-sub);
    border-radius:8px; padding:8px 18px; font-size:0.82rem; font-weight:600;
    cursor:pointer; transition:all 0.2s;
}
.az-btn-prev:hover { border-color:var(--c-blue); color:var(--c-blue); }
.az-btn-next {
    background:var(--c-blue); border:none; color:white; border-radius:8px;
    padding:8px 22px; font-size:0.82rem; font-weight:700; cursor:pointer;
    transition:all 0.2s; display:flex; align-items:center; gap:6px;
}
.az-btn-next:hover { background:#2563EB; transform:translateY(-1px); }
.az-btn-submit {
    background:linear-gradient(135deg, var(--c-mint), #059669);
    border:none; color:white; border-radius:8px; padding:8px 22px;
    font-size:0.82rem; font-weight:700; cursor:pointer; transition:all 0.2s;
    display:none; align-items:center; gap:6px;
}
.az-btn-submit:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(16,185,129,0.3); }
.az-step-counter { font-size:0.75rem; color:var(--c-sub); }
/* Edit */
.az-edit-header {
    background:linear-gradient(135deg, #1a2b4a 0%, #2d4a8a 100%);
    padding:16px 24px; display:flex; align-items:center; justify-content:space-between;
    border-radius:20px 20px 0 0;
}
.az-edit-badge {
    display:inline-flex; align-items:center; gap:6px;
    background:rgba(255,255,255,0.1); border:1px solid rgba(255,255,255,0.2);
    border-radius:20px; padding:4px 12px; font-size:0.72rem; font-weight:700;
    color:white; letter-spacing:0.05em;
}
.az-edit-title { color:white; font-weight:700; font-size:1rem; margin:0; }
.az-edit-subtitle { color:rgba(255,255,255,0.6); font-size:0.78rem; margin:2px 0 0; }
.az-lock-btn {
    background:rgba(255,255,255,0.15); border:1.5px solid rgba(255,255,255,0.3);
    color:white; border-radius:8px; padding:6px 14px; font-size:0.78rem; font-weight:700;
    cursor:pointer; transition:all 0.25s; display:flex; align-items:center; gap:6px;
}
.az-lock-btn:hover { background:rgba(255,255,255,0.25); }
.az-lock-btn.editing { background:rgba(239,68,68,0.2); border-color:rgba(239,68,68,0.4); color:#FCA5A5; }
.az-tabs {
    display:flex; gap:2px; background:var(--c-bg);
    padding:8px 24px 0; border-bottom:2px solid var(--c-border);
}
.az-tab {
    padding:8px 16px; font-size:0.78rem; font-weight:600; color:var(--c-sub);
    cursor:pointer; border-radius:8px 8px 0 0; border:none; background:none;
    border-bottom:2px solid transparent; margin-bottom:-2px; transition:all 0.2s;
}
.az-tab.active { color:var(--c-blue); background:white; border-bottom-color:var(--c-blue); }
.az-tab-panel { display:none; padding:20px 24px; background:var(--c-bg); }
.az-tab-panel.active { display:block; animation:fadeSlide 0.25s ease; }
/* ── Onglet Accès B2B ── */
.cl-pill.st-b2b{background:#DBEAFE;color:#1D4ED8}
.b2b-wrap{font-size:.84rem;color:#334155}
.b2b-load{padding:30px;text-align:center;color:var(--c-sub)}
.b2b-warn{display:flex;gap:8px;align-items:flex-start;padding:9px 12px;border-radius:9px;margin-bottom:8px;font-size:.78rem;line-height:1.35}
.b2b-warn.warn{background:#FEF3C7;color:#92400E;border:1px solid #FDE68A}
.b2b-warn.info{background:#EFF6FF;color:#1E40AF;border:1px solid #BFDBFE}
.b2b-head{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:4px 0 14px}
.b2b-chip{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:99px;background:white;border:1.5px solid var(--c-border);font-size:.74rem;font-weight:600;color:#475569}
.b2b-card2{background:white;border:1.5px solid var(--c-border);border-radius:12px;padding:14px 16px;margin-bottom:14px}
.b2b-card2 h6{font-size:.8rem;font-weight:800;color:var(--c-navy);margin:0 0 10px;display:flex;align-items:center;gap:7px;text-transform:uppercase;letter-spacing:.04em}
.b2b-card2 h6 i{color:var(--c-blue)}
.b2b-user{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;padding:10px 0;border-top:1px solid #EEF2F7}
.b2b-user:first-of-type{border-top:0}
.b2b-user .u-main{min-width:200px;flex:1}
.b2b-user .u-name{font-weight:700;color:#0F172A}
.b2b-user .u-sub{font-size:.74rem;color:var(--c-sub)}
.b2b-st{display:inline-block;padding:2px 9px;border-radius:99px;font-size:.68rem;font-weight:700;margin-left:6px;vertical-align:middle}
.b2b-st.active{background:#DCFCE7;color:#166534}
.b2b-st.suspended{background:#FEE2E2;color:#B91C1C}
.b2b-st.pwd{background:#FEF3C7;color:#92400E}
.b2b-acts{display:flex;gap:6px;flex-wrap:wrap}
.b2b-btn{border:1.5px solid var(--c-border);background:white;color:#334155;border-radius:8px;padding:5px 10px;font-size:.72rem;font-weight:700;cursor:pointer;transition:all .15s}
.b2b-btn:hover{border-color:var(--c-blue);color:var(--c-blue)}
.b2b-btn.danger:hover{border-color:#EF4444;color:#DC2626}
.b2b-btn.primary{background:var(--c-blue);border-color:var(--c-blue);color:white}
.b2b-btn.primary:hover{filter:brightness(.93);color:white}
.b2b-btn:disabled{opacity:.55;cursor:wait}
.b2b-temp{background:#ECFDF5;border:1.5px solid #6EE7B7;border-radius:12px;padding:12px 14px;margin-bottom:14px}
.b2b-temp .pw{font-family:monospace;font-size:1.15rem;font-weight:800;letter-spacing:.06em;background:white;border:1.5px dashed #34D399;border-radius:8px;padding:5px 12px;display:inline-block;margin:6px 8px 6px 0;user-select:all}
.b2b-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px}
.b2b-lbl{display:block;font-size:.68rem;font-weight:700;color:var(--c-sub);text-transform:uppercase;letter-spacing:.04em;margin-bottom:3px}
.b2b-sw{display:flex;align-items:center;gap:9px;padding:8px 10px;border:1.5px solid var(--c-border);border-radius:10px;background:#FAFBFD;cursor:pointer;font-size:.8rem;font-weight:600}
.b2b-sw input{width:16px;height:16px;margin:0}
.b2b-msg{font-size:.76rem;margin-left:8px}
.b2b-err{color:#DC2626;font-size:.74rem;margin-top:4px}
.b2b-wrap .az-input{box-sizing:border-box;width:100%}
.az-solde-card {
    background:linear-gradient(135deg, var(--c-navy), #2D4A8A);
    border-radius:12px; padding:16px 20px; color:white;
    display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;
}
.az-solde-amount { font-size:1.8rem; font-weight:800; }
.az-solde-label  { font-size:0.72rem; opacity:0.7; text-transform:uppercase; letter-spacing:0.08em; }
.az-status-pill {
    display:inline-flex; align-items:center; gap:6px; padding:6px 14px;
    border-radius:20px; font-size:0.78rem; font-weight:700; cursor:pointer; transition:all 0.2s;
}
.az-status-pill.active  { background:#D1FAE5; color:#065F46; }
.az-status-pill.blocked { background:#FEE2E2; color:#991B1B; }
.az-save-btn {
    background:linear-gradient(135deg, var(--c-mint), #059669);
    border:none; color:white; border-radius:8px; padding:8px 20px;
    font-size:0.82rem; font-weight:700; cursor:pointer; transition:all 0.2s;
    display:none; align-items:center; gap:6px;
}
.az-save-btn:hover { transform:translateY(-1px); box-shadow:0 4px 12px rgba(16,185,129,0.3); }




.cl-bar{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;margin-bottom:1rem}
.cl-bar h4{margin:0;font-weight:700}
.cl-btns{display:flex;flex-wrap:wrap;gap:.5rem}
.cl-btns .btn,.cl-filters .btn{height:38px;display:inline-flex;align-items:center;justify-content:center;gap:.5rem;padding:0 1rem;font-size:.88rem;font-weight:600;border-radius:8px;white-space:nowrap;margin:0}
.cl-filters{display:flex;flex-wrap:wrap;gap:.5rem;align-items:center;margin-bottom:1rem}
.cl-filters .form-control,.cl-filters .form-select{height:38px;border-radius:8px;font-size:.88rem}
.cl-filters .f-search{flex:2 1 260px}
.cl-filters .f-sel{flex:1 1 140px;min-width:130px}
.cl-filters .f-num{flex:0 1 120px;min-width:100px}
#itemsTable td.col-actions{min-width:150px;white-space:nowrap}
#itemsTable .act-btns{display:flex;flex-direction:column;gap:.3rem}
#itemsTable .act-btns+.act-btns{margin-top:.3rem}
#itemsTable .act-btns .btn{display:inline-flex;align-items:center;justify-content:flex-start;gap:.4rem;font-size:.78rem;font-weight:600;text-align:left}




#allAccountingFilterForm .select2-container--default .select2-selection--single{height:31px;border-radius:.25rem;display:flex;align-items:center;font-size:.875rem}
#allAccountingFilterForm .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:29px}
#allAccountingFilterForm .select2-container--default .select2-selection--single .select2-selection__arrow{height:29px}
.modal-content .select2-dropdown{z-index:1070}















/* ===== Tableau Clients : relooking (à coller dans la balise style de la page, après les styles .cl-) ===== */
#itemsTable{border-collapse:separate;border-spacing:0;width:100%;background:#fff;border:1px solid #E6ECF5;border-radius:14px;overflow:hidden}
/* ⚠ combinateurs ">" : les règles ne touchent QUE les cellules de ce tableau, jamais les fenêtres (modals) ni les tableaux imbriqués */
#itemsTable>thead>tr>th,#itemsTable>tbody>tr>td{text-align:left;vertical-align:middle;border:0;border-bottom:1px solid #EEF2F8;padding:.7rem .9rem}
#itemsTable>tbody>tr>td:not(:last-child){font-size:.86rem;color:#1A2B4A}
#itemsTable>thead>tr>th{background:#F6F8FC;color:#6B7A99;font-size:.7rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;border-bottom:1px solid #E6ECF5;white-space:nowrap}
#itemsTable>thead>tr>th.t-right,#itemsTable>tbody>tr>td.t-right{text-align:right}
#itemsTable>thead>tr>th.t-center,#itemsTable>tbody>tr>td.t-center{text-align:center}
#itemsTable>tbody>tr{transition:background .12s}
#itemsTable>tbody>tr:hover>td{background:#F8FAFF}
#itemsTable>tbody>tr:last-child>td{border-bottom:0}
#itemsTable>tbody>tr.is-blocked>td:first-child{box-shadow:inset 3px 0 0 #EF4444}
#itemsTable>tbody>tr>td:last-child{min-width:170px}   /* ni white-space ni text-align ici : les modals y sont imbriquées */
#itemsTable .modal{text-align:left;white-space:normal}
#itemsTable .act-btns{white-space:nowrap}
#itemsTable .act-btns .btn{border-radius:8px}

/* client */
.cl-who{display:flex;align-items:center;gap:.7rem;min-width:200px}
.cl-avatar{flex:0 0 38px;height:38px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:800;letter-spacing:.02em}
.cl-avatar.t-particulier{background:#E0ECFF;color:#1D4ED8}
.cl-avatar.t-jobber{background:#FEF0D2;color:#B45309}
.cl-avatar.t-professionnel{background:#D6F5E8;color:#047857}
.cl-who-txt{min-width:0}
.cl-name{font-weight:700;color:#1A2B4A;max-width:220px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cl-meta{display:flex;flex-wrap:wrap;align-items:center;gap:.35rem;margin-top:2px}
.cl-code{font-size:.74rem;color:#8A97B1;font-weight:600}
.cl-pill{display:inline-flex;align-items:center;gap:.25rem;border-radius:999px;padding:1px 8px;font-size:.68rem;font-weight:700}
.cl-pill.t-particulier{background:#E0ECFF;color:#1D4ED8}
.cl-pill.t-jobber{background:#FEF0D2;color:#B45309}
.cl-pill.t-professionnel{background:#D6F5E8;color:#047857}
.cl-pill.st-blocked{background:#FEE2E2;color:#B91C1C}

/* adresse / contact */
.cl-line{max-width:190px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;line-height:1.45}
.cl-line i{width:14px;color:#9AA7C0;font-size:.75rem;margin-right:3px}
.cl-sub{color:#6B7A99;font-size:.8rem}
.cl-empty{color:#B6C0D4;font-size:.8rem}

/* solde : bouton cliquable (ouvre les écritures comptables) */
.cl-solde{display:inline-flex;align-items:center;gap:.45rem;white-space:nowrap;border:1.5px solid transparent;border-radius:999px;padding:4px 12px;font-size:.92rem;font-weight:800;line-height:1.2;cursor:pointer;transition:transform .12s,box-shadow .12s,background .12s}
.cl-solde i{font-size:.72rem;opacity:.7}
.cl-solde:hover{transform:translateY(-1px);box-shadow:0 3px 10px rgba(30,45,74,.14)}
.cl-solde:active{transform:none;box-shadow:none}
.cl-solde.is-due{color:#C2410C;background:#FFF1E6;border-color:#FDBA74}
.cl-solde.is-due:hover{background:#FFE4CC}
.cl-solde.is-credit{color:#1D4ED8;background:#E8F0FF;border-color:#A9C5FF}
.cl-solde.is-credit:hover{background:#D6E5FF}
.cl-solde.is-zero{color:#047857;background:#E6F8F0;border-color:#9FE0C2}
.cl-solde.is-zero:hover{background:#D3F3E5}
.cl-solde-lbl{white-space:nowrap;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.04em;margin-top:4px;padding-right:6px}
.cl-solde-lbl.is-due{color:#EA580C}
.cl-solde-lbl.is-credit{color:#3B82F6}
.cl-solde-lbl.is-zero{color:#10B981}

/* plafond */
.cl-gauge{width:130px;height:7px;border-radius:999px;background:#E9EEF6;overflow:hidden}
.cl-gauge span{display:block;height:100%;border-radius:999px}
.cl-gauge.is-ok span{background:#10B981}
.cl-gauge.is-warn span{background:#F59E0B}
.cl-gauge.is-over span{background:#EF4444}
.cl-gauge-txt{font-size:.72rem;font-weight:600;margin-top:4px;color:#6B7A99}
.cl-gauge-txt.is-warn{color:#B45309}
.cl-gauge-txt.is-over{color:#B91C1C}

/* véhicules */
.cl-veh{background:#EEF4FF;color:#1D4ED8;border:0;border-radius:999px;padding:4px 12px;font-size:.8rem;font-weight:700;cursor:pointer}
.cl-veh:hover{background:#DCE8FF}
.cl-veh.is-empty{background:#F3F5F9;color:#9AA7C0}
    </style>





  </head>
  <body>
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
                            <h4>{{ Auth::user()->name}}</h4>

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
          <div class="page-inner">
          @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif



        <div class="container-fluid mt-4">
        {{-- Affichage des messages d'erreur --}}
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

    
        <div class="container-fluid mt-4">

       <div class="cl-bar">
  <h4><i class="fas fa-users text-primary"></i> Liste des clients</h4>
  <div class="cl-btns">
    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createItemModal"><i class="fas fa-plus-circle"></i> Nouveau client</button>
    <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#allAccountingModal"><i class="fas fa-balance-scale"></i> Écritures comptables ventes</button>
    <a href="{{ route('customer.behavior') }}" class="btn btn-outline-danger"><i class="fas fa-chart-line"></i> Analyse comportement clients</a>
    <a href="{{ url('/groupremises') }}" class="btn btn-outline-primary" title="Créer / modifier les groupes remise (clients et articles)"><i class="fas fa-percent"></i> Groupes remise</a>
    <a href="{{ url('/remises/regles') }}" class="btn btn-outline-primary" title="Remises par famille, marque, fournisseur… pour chaque groupe client"><i class="fas fa-sliders-h"></i> Règles de remise</a>
    <button type="button" class="btn btn-outline-success" data-bs-toggle="modal" data-bs-target="#importCustomersModal"><i class="fas fa-file-import"></i> Importer</button>
  </div>
</div>





       

      





    <!-- Modal création — 3 étapes -->
    <div class="modal fade az-modal" id="createItemModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <div class="modal-title">Nouveau Client</div>
                        <div class="modal-subtitle">Identité → Coordonnées → Finances</div>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="az-stepper">
                    <div class="az-step active" data-step="1">
                        <div class="az-step-circle">1</div>
                        <div class="az-step-label">Identité</div>
                    </div>
                    <div class="az-step-line" id="line1"></div>
                    <div class="az-step" data-step="2">
                        <div class="az-step-circle">2</div>
                        <div class="az-step-label">Coordonnées</div>
                    </div>
                    <div class="az-step-line" id="line2"></div>
                    <div class="az-step" data-step="3">
                        <div class="az-step-circle">3</div>
                        <div class="az-step-label">Finances</div>
                    </div>
                </div>

                <form action="{{ route('customer.store') }}" method="POST" id="createCustomerForm">
                    @csrf
                    <div class="modal-body">

                        {{-- Étape 1 : Identité --}}
                        <div class="az-step-panel active" id="panel-1">
                            <div class="az-section-title"><i class="fas fa-user"></i> Identité</div>
                            <div class="az-field-group" style="grid-template-columns:2fr 1fr;">
                                <div class="az-field">
                                    <label class="az-label">Nom complet <span class="required">*</span></label>
                                    <input type="text" name="name" class="az-input" required placeholder="Ex: DUPONT Jean">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Type <span class="required">*</span></label>
                                    <select name="type" class="az-input az-select" required>
                                        <option value="particulier">Particulier</option>
                                        <option value="jobber">Jobber</option>
                                        <option value="professionnel">Professionnel</option>
                                    </select>
                                </div>
                            </div>
                            <div class="az-field-group" style="grid-template-columns:2fr 1fr;margin-top:12px;">
                                <div class="az-field">
                                    <label class="az-label">SIRET / Matricule fiscal</label>
                                    <input type="text" name="matfiscal" class="az-input" placeholder="12345678901234">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Pays</label>
                                    <input type="text" name="country" class="az-input" value="France">
                                </div>
                            </div>
                        </div>

                        {{-- Étape 2 : Coordonnées --}}
                        <div class="az-step-panel" id="panel-2">
                            <div class="az-section-title"><i class="fas fa-map-marker-alt"></i> Adresse</div>
                            <div class="az-field-group" style="grid-template-columns:2fr 1fr 1fr;">
                                <div class="az-field">
                                    <label class="az-label">Adresse</label>
                                    <input type="text" name="address" class="az-input" placeholder="Rue, numéro...">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Code Postal</label>
                                    <input type="text" name="address_delivery" class="az-input" placeholder="75001">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Ville</label>
                                    <input type="text" name="city" class="az-input" placeholder="Paris">
                                </div>
                            </div>
                            <div class="az-section-title" style="margin-top:18px;"><i class="fas fa-address-card"></i> Contact</div>
                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;">
                                <div class="az-field">
                                    <label class="az-label">Email</label>
                                    <input type="email" name="email" class="az-input" placeholder="contact@exemple.fr">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">IBAN</label>
                                    <input type="text" name="bank_no" class="az-input" placeholder="FR76...">
                                </div>
                            </div>
                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;margin-top:12px;">
                                <div class="az-field">
                                    <label class="az-label">Téléphone principal</label>
                                    <input type="text" name="phone1" class="az-input" placeholder="06 00 00 00 00">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Téléphone secondaire</label>
                                    <input type="text" name="phone2" class="az-input" placeholder="06 00 00 00 00">
                                </div>
                            </div>
                        </div>

                        {{-- Étape 3 : Finances --}}
                        <div class="az-step-panel" id="panel-3">
                            <div class="az-section-title"><i class="fas fa-euro-sign"></i> Paramètres financiers</div>
                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;">
                                <div class="az-field">
                                    <label class="az-label">Condition de paiement <span class="required">*</span></label>
                                    <select name="payment_term_id" class="az-input az-select" required>
                                        @foreach($paymentTerms as $term)
                                            <option value="{{ $term->id }}">{{ $term->label }} : {{ $term->days }} Jours</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Mode de paiement <span class="required">*</span></label>
                                    <select name="payment_mode_id" class="az-input az-select" required>
                                        @foreach($paymentModes as $mode)
                                            <option value="{{ $mode->id }}">{{ $mode->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="az-field-group" style="grid-template-columns:1fr 1fr 1fr;margin-top:12px;">
                                <div class="az-field">
                                    <label class="az-label">TVA <span class="required">*</span></label>
                                    <select name="tva_group_id" class="az-input az-select" required>
                                        @foreach($tvaGroups as $group)
                                            <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->rate }}%)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Groupe remise <span class="required">*</span> <a href="{{ url('/groupremises') }}" target="_blank" style="font-size:.72rem;font-weight:500;text-transform:none;letter-spacing:0" title="Gérer les groupes remise">gérer</a> · <a href="{{ url('/remises/regles') }}" target="_blank" style="font-size:.72rem;font-weight:500;text-transform:none;letter-spacing:0" title="Règles de remise">règles</a></label>
                                    <select name="discount_group_id" class="az-input az-select" required>
                                        @foreach($discountGroups as $group)
                                            <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->discount_rate }}%)</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Plafond (€)</label>
                                    <input type="number" step="0.01" name="plafond" class="az-input" value="0">
                                </div>
                            </div>
                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;margin-top:12px;">
                                <div class="az-field">
                                    <label class="az-label">Risque</label>
                                    <input type="number" name="risque" class="az-input" value="0">
                                </div>
                                <div class="az-field">
                                    <label class="az-label">Solde initial (€)</label>
                                    <input type="number" step="0.01" name="solde" class="az-input" value="0" readonly style="background:#f0f4ff;">
                                </div>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer" style="display:flex;justify-content:space-between;align-items:center;">
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="az-btn-prev" id="btnPrev" style="display:none;" onclick="stepNav(-1)">
                                <i class="fas fa-arrow-left"></i> Précédent
                            </button>
                            <span class="az-step-counter" id="stepCounter">Étape 1 sur 3</span>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="az-btn-next" id="btnNext" onclick="stepNav(1)">
                                Suivant <i class="fas fa-arrow-right"></i>
                            </button>
                            <button type="submit" name="action" value="create" class="az-btn-submit" id="btnSubmit" style="display:none;">
                                <i class="fas fa-check"></i> Créer
                            </button>
                            <button type="button" class="az-btn-submit" id="btnSubmitClose"
                                    style="display:none;background:linear-gradient(135deg,#059669,#047857);">
                                <i class="fas fa-check-double"></i> Créer et Fermer
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- fin modal creation -->






    <!-- New Modal for All Accounting Entries -->
                        <div class="modal fade" id="allAccountingModal" tabindex="-1" aria-labelledby="allAccountingModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-xl">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="allAccountingModalLabel">Ecritures Comptables de Toutes les Ventes</h5>
                                        <button type="button" class="btn btn-secondary btn-round ms-2" onclick="showAllBalance()">
                                            <i class="fas fa-balance-scale me-1"></i> Balance Générale
                                        </button>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                                    </div>
                                    <div class="modal-body">
                                        <!-- Balance Summary (Hidden by Default) -->
                                        <div id="allBalanceSummary" class="card mb-3" style="display: none;">
                                            <div class="card-body">
                                                <h6 class="card-title text-primary">Balance Générale des Ventes</h6>
                                                <table class="table table-sm table-bordered">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th>Total Débits</th>
                                                            <th>Total Crédits</th>
                                                            <th>Solde Net</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <td id="allDebits">0,00 €</td>
                                                            <td id="allCredits">0,00 €</td>
                                                            <td id="allBalance">0,00 €</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <!-- Filter Form -->
                                        <form id="allAccountingFilterForm" class="d-flex flex-wrap gap-2 mb-3">
                                            <select name="type" class="form-select form-select-sm" style="width: 200px;">
                                                <option value="">Type (Tous)</option>
                                                <option value="Factures">Factures</option>
                                                <option value="Avoirs">Avoirs</option>
                                                <option value="Règlements">Règlements</option>
                                            </select>
<input type="date" name="start_date" class="form-control form-control-sm" style="width: 150px;" placeholder="Date début" value="{{ \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')}}">
<input type="date" name="end_date" class="form-control form-control-sm" style="width: 150px;" placeholder="Date fin" value="{{ \Carbon\Carbon::now()->endOfMonth()->format('Y-m-d')}}">
                                            <div style="flex:1 1 240px;min-width:220px">
    <select name="customer_id" id="allCustomerFilter" class="form-select form-select-sm">
        <option value="">Client (Tous)</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->id }}">{{ $customer->name }}{{ $customer->code ? ' (' . $customer->code . ')' : '' }}</option>
        @endforeach
    </select>
</div>
                                            <button type="submit" class="btn btn-outline-primary btn-sm px-3">
                                                <i class="fas fa-filter me-1"></i> Filtrer
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="resetAllAccountingFilter()">
                                                <i class="fas fa-undo me-1"></i> Réinitialiser
                                            </button>
                                        </form>
                                        <div class="table-responsive">
                                            <table class="table table-bordered table-hover accounting-table">
                                                <thead class="table-dark">
                                                    <tr>
                                                        <th>Client</th>
                                                        <th>Type</th>
                                                        <th>Num Document / Lettrage</th>
                                                        <th>Date</th>
                                                        <th>Montant TTC</th>
                                                        <th>Statut</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="allAccountingEntries">
                                                    <tr>
                                                        <td colspan="6" class="text-center">Chargement...</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                    </div>
                                </div>
                            </div>
                        </div>







    



   <!-- Filtres -->

   
   <form method="GET" action="{{ route('customer.index') }}" class="cl-filters">
    <input type="text" name="search" class="form-control f-search" placeholder="🔍 Recherche (nom, code, téléphone, email...)" value="{{ request('search') }}">
    <select name="status" class="form-select f-sel">
        <option value="">Statut (tous)</option>
        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>🟢 Actif</option>
        <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>🔴 Bloqué</option>
    </select>
    <select name="city" class="form-select f-sel">
        <option value="">Ville (toutes)</option>
        @foreach($cities as $city)
            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
        @endforeach
    </select>
    <select name="discount_group_id" class="form-select f-sel">
        <option value="">Groupe remise (tous)</option>
        <option value="none" {{ request('discount_group_id') === 'none' ? 'selected' : '' }}>— Sans groupe —</option>
        @foreach($discountGroups as $dg)
            <option value="{{ $dg->id }}" {{ (string) request('discount_group_id') === (string) $dg->id ? 'selected' : '' }}>{{ $dg->name }}</option>
        @endforeach
    </select>
    <select name="portal" class="form-select f-sel">
        <option value="">Accès portail (tous)</option>
        <option value="yes" {{ request('portal') === 'yes' ? 'selected' : '' }}>🌐 Oui</option>
        <option value="no" {{ request('portal') === 'no' ? 'selected' : '' }}>Non</option>
    </select>
    <input type="number" step="0.01" name="min_solde" class="form-control f-num" placeholder="Solde min" value="{{ request('min_solde') }}">
    <input type="number" step="0.01" name="max_solde" class="form-control f-num" placeholder="Solde max" value="{{ request('max_solde') }}">
    <button type="submit" name="action" value="filter" class="btn btn-primary"><i class="fas fa-filter"></i> Filtrer</button>
    <button type="submit" name="action" value="export" formaction="{{ route('customers.export') . '?' . http_build_query(request()->query()) }}" formtarget="_blank" class="btn btn-outline-success"><i class="fas fa-file-excel"></i> Excel</button>
    <a href="{{ route('customer.index') }}" class="btn btn-outline-secondary"><i class="fas fa-undo"></i> Réinitialiser</a>
</form>
<!-- Recherche rapide (garder l'ancienne) -->
<!-- <div class="mb-2 d-flex justify-content-center">
    <input type="text" id="searchItemInput" class="form-control search-box" placeholder="🔍 Rechercher un client...">
</div> -->







<!-- KPI Toggle -->
<div class="mb-3">
    <button type="button" id="toggleKpiBtn" onclick="toggleKpis()"
        style="background: linear-gradient(135deg, #0056b3, #17a2b8); border: none; border-radius: 10px; padding: 10px 22px; color: #fff; font-size: 0.95rem; font-weight: 600; box-shadow: 0 4px 12px rgba(0,86,179,0.25); transition: all 0.3s ease; cursor: pointer;">
        <i class="fas fa-chart-bar me-2"></i> <span id="kpiLabel">Statistiques Clients</span>
<i class="fas fa-chevron-down ms-2" id="kpiChevron"></i>
    </button>
</div>

<div id="kpiSection" style="display:none;">
    <div class="row mb-4 g-3">
        <!-- 1. Clients & Véhicules -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center py-4">
                    <h6 class="display-5 fw-bold mb-0">TOTAL : {{ number_format($totalCustomers, 0, ',', ' ') }} CLIENTS</h6>
                    <i class="fas fa-car-side fa-3x mb-3 text-info"></i>
                    <h6 class="fw-bold mb-1">CLIENTS & VÉHICULES</h6>
                    <div class="d-flex justify-content-center gap-4 mb-3">
                        <div>
                            <h4 class="fw-bold text-info mb-0">{{ number_format($clientsAvecVehicules, 0, ',', ' ') }}</h4>
                            <small>Avec véhicule</small>
                        </div>
                        <div class="vr mx-2"></div>
                        <div>
                            <h4 class="fw-bold text-secondary mb-0">{{ number_format($clientsSansVehicules, 0, ',', ' ') }}</h4>
                            <small>Sans véhicule</small>
                        </div>
                    </div>
                    <small class="text-muted">
                        Taux équipés : <strong>{{ $totalCustomers > 0 ? round(($clientsAvecVehicules / $totalCustomers) * 100, 1) : 0 }}%</strong>
                    </small>
                </div>
            </div>
        </div>

        <!-- 2. Actifs / Inactifs -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center py-4">
                    <div class="d-flex justify-content-center gap-4 mb-3">
                        <div>
                            <i class="fas fa-check-circle fa-2x text-success"></i>
                            <h6 class="small mb-1">Actifs</h6>
                            <h4 class="fw-bold text-success mb-0">{{ number_format($activeCustomers, 0, ',', ' ') }}</h4>
                        </div>
                        <div class="vr mx-2"></div>
                        <div>
                            <i class="fas fa-ban fa-2x text-danger"></i>
                            <h6 class="small mb-1">Inactifs</h6>
                            <h4 class="fw-bold text-danger mb-0">{{ number_format($inactiveCustomers, 0, ',', ' ') }}</h4>
                        </div>
                    </div>
                    <small class="text-muted">
                        Taux d'activité : <strong>{{ $totalCustomers > 0 ? round(($activeCustomers / $totalCustomers) * 100, 1) : 0 }}%</strong>
                    </small>
                </div>
            </div>
        </div>

        <!-- 3. Répartition par type -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center py-4">
                    <i class="fas fa-layer-group fa-2x text-primary mb-3"></i>
                    <h6 class="fw-bold mb-2">RÉPARTITION PAR TYPE</h6>
                    <div class="progress mb-3" style="height: 12px; background: #e9ecef;">
                        <div class="progress-bar bg-primary" role="progressbar"
                             style="width: {{ $totalCustomers > 0 ? ($particuliersCount / $totalCustomers * 100) : 0 }}%"></div>
                        <div class="progress-bar bg-warning" role="progressbar"
                             style="width: {{ $totalCustomers > 0 ? ($jobbersCount / $totalCustomers * 100) : 0 }}%"></div>
                        <div class="progress-bar bg-success" role="progressbar"
                             style="width: {{ $totalCustomers > 0 ? ($prosCount / $totalCustomers * 100) : 0 }}%"></div>
                    </div>
                    <div class="small fw-bold text-center">
                        <span class="text-primary">{{ number_format($particuliersCount) }}</span> Part. •
                        <span class="text-warning">{{ number_format($jobbersCount) }}</span> Job. •
                        <span class="text-success">{{ number_format($prosCount) }}</span> Pros
                    </div>
                </div>
            </div>
        </div>

        <!-- 4. Clients non soldés -->
        <div class="col-xl-3 col-lg-4 col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body text-center py-4">
                    <i class="fas fa-exclamation-triangle fa-3x mb-3 text-warning"></i>
                    <h6 class="fw-bold mb-1">CLIENTS NON SOLDÉS</h6>
                    <h2 class="display-5 fw-bold text-warning mb-2">{{ number_format($clientsNonSoldes, 0, ',', ' ') }}</h2>
                    <small class="d-block mb-2">
                        <span class="text-danger fw-bold">{{ number_format($clientsNousDoivent) }}</span> nous doivent •
                        <span class="text-success fw-bold">{{ number_format($clientsOnDoit) }}</span> on doit
                    </small>
                    <h6 class="text-muted mb-1">Solde global</h6>
                    <h4 class="{{ $totalSoldeClients >= 0 ? 'text-success' : 'text-danger' }} fw-bold">
                        {{ number_format($totalSoldeClients, 2, ',', ' ') }} €
                    </h4>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleKpis() {
    const section = document.getElementById('kpiSection');
    const chevron = document.getElementById('kpiChevron');
    const label   = document.getElementById('kpiLabel');
    if (!section) return;
    const isHidden = section.style.display === 'none';

    section.style.display = isHidden ? 'block' : 'none';
    if (chevron) chevron.className = isHidden ? 'fas fa-chevron-up ms-2' : 'fas fa-chevron-down ms-2';
    if (label) label.textContent = isHidden ? 'Masquer' : 'Statistiques Clients';

    try { localStorage.setItem('kpiVisible', isHidden ? '1' : '0'); } catch (e) {}
}

document.addEventListener('DOMContentLoaded', function () {
    // Par défaut toujours fermé, on ignore le localStorage
});
</script>










    @if ($customers->count())
        <div class="table-responsive">
            @php $lockedIds = \App\Models\Customer::lockedIds($customers->pluck('id')->all()); @endphp

            
            
            <table class="table cl-table" id="itemsTable">
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Adresse</th>
                        <th>Contact</th>
                        <th class="t-right">Solde</th>
                        <th>Plafond</th>
                        <th class="t-center">Véhicules</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        @php
                            // Convention : solde > 0 = le client nous doit de l'argent (factures non payées)
                            $solde    = (float) ($customer->solde ?? 0);
                            $plafond  = (float) ($customer->plafond ?? 0);
                            $soldeCls = $solde > 0.004 ? 'is-due' : ($solde < -0.004 ? 'is-credit' : 'is-zero');
                            $soldeLbl = $solde > 0.004 ? 'À encaisser' : ($solde < -0.004 ? 'Crédit client' : 'Soldé');
                            $pct      = ($plafond > 0 && $solde > 0) ? (int) round($solde / $plafond * 100) : 0;
                            $gCls     = $pct >= 100 ? 'is-over' : ($pct >= 80 ? 'is-warn' : 'is-ok');
                            $typeKey  = in_array($customer->type, ['particulier', 'jobber', 'professionnel'], true) ? $customer->type : 'particulier';
                            $typeLbl  = ['particulier' => 'Particulier', 'jobber' => 'Jobber', 'professionnel' => 'Professionnel'][$typeKey];
                            $words    = preg_split('/\s+/', trim((string) $customer->name));
                            $initials = mb_strtoupper(mb_substr($words[0] ?? '?', 0, 1) . (isset($words[1]) ? mb_substr($words[1], 0, 1) : ''));
                            $zipCity  = trim(($customer->address_delivery ?? '') . ' ' . ($customer->city ?? ''));
                        @endphp
                        <tr class="{{ $customer->blocked ? 'is-blocked' : '' }}">
                            {{-- Client --}}
                            <td>
                                <div class="cl-who">
                                    <span class="cl-avatar t-{{ $typeKey }}">{{ $initials }}</span>
                                    <div class="cl-who-txt">
                                        <div class="cl-name" title="{{ $customer->name }}">{{ $customer->name }}</div>
                                        <div class="cl-meta">
                                            <span class="cl-code">{{ $customer->code }}</span>
                                            <span class="cl-pill t-{{ $typeKey }}">{{ $typeLbl }}</span>
                                            @if ($customer->blocked)
                                                <span class="cl-pill st-blocked"><i class="fas fa-ban"></i> Bloqué</span>
                                            @endif
                                            @if (($customer->b2b_active_count ?? 0) > 0)
                                                <span class="cl-pill st-b2b" title="Accès au portail B2B actif"><i class="fas fa-globe"></i> B2B</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Adresse --}}
                            <td>
                                @if ($customer->address || $zipCity)
                                    <div class="cl-line" title="{{ $customer->address }}">{{ $customer->address ?: '—' }}</div>
                                    <div class="cl-line cl-sub"><i class="fas fa-map-marker-alt"></i> {{ $zipCity ?: '—' }}</div>
                                @else
                                    <span class="cl-empty">—</span>
                                @endif
                            </td>

                            {{-- Contact --}}
                            <td>
                                <div class="cl-line">
                                    <i class="fas fa-phone"></i>
                                    @if ($customer->phone1) {{ $customer->phone1 }} @else <span class="cl-empty">—</span> @endif
                                </div>
                                <div class="cl-line cl-sub" title="{{ $customer->email }}">
                                    <i class="fas fa-envelope"></i>
                                    @if ($customer->email) {{ $customer->email }} @else <span class="cl-empty">—</span> @endif
                                </div>
                            </td>

                            {{-- Solde (clic = écritures comptables) --}}
                            <td class="t-right">
                                <button type="button" class="solde-btn cl-solde {{ $soldeCls }}"
                                        data-bs-toggle="modal" data-bs-target="#accountingModal{{ $customer->id }}"
                                        data-customer-id="{{ $customer->id }}" title="Cliquer pour voir les écritures comptables de ce client">
                                    {{ number_format($solde, 2, ',', ' ') }} € <i class="fas fa-list-alt"></i>
                                </button>
                                <div class="cl-solde-lbl {{ $soldeCls }}">{{ $soldeLbl }}</div>
                            </td>

                            {{-- Plafond + jauge --}}
                            <td>
                                @if ($plafond > 0)
                                    <div class="cl-gauge {{ $gCls }}"><span style="width: {{ min(100, $pct) }}%"></span></div>
                                    <div class="cl-gauge-txt {{ $gCls }}">
                                        @if ($pct >= 100)
                                            Dépassé de {{ number_format($solde - $plafond, 0, ',', ' ') }} €
                                        @else
                                            {{ $pct }} % de {{ number_format($plafond, 0, ',', ' ') }} €
                                        @endif
                                    </div>
                                @else
                                    <span class="cl-empty">Sans plafond</span>
                                @endif
                            </td>

                            {{-- Véhicules --}}
                            <td class="t-center">
                                <button type="button" class="cl-veh {{ $customer->vehicles->count() ? '' : 'is-empty' }}"
                                        data-bs-toggle="modal" data-bs-target="#viewVehiclesModal{{ $customer->id }}" title="Véhicules du client">
                                    <i class="fas fa-car"></i> {{ $customer->vehicles->count() }}
                                </button>
                            </td>


                            <td>
                                <!-- Bouton Modifier -->
                               <div class="act-btns">
  <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#editItemModal{{ $customer->id }}" title="Consulter / Éditer">
      <i class="fas fa-edit"></i> Consulter / Éditer
  </button>
</div>











                                 

 <!-- Accounting Entries Modal -->
             <!-- Accounting Entries Modal -->
<div class="modal fade accounting-modal" id="accountingModal{{ $customer->id }}" tabindex="-1" aria-labelledby="accountingModalLabel{{ $customer->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accountingModalLabel{{ $customer->id }}">Ecritures comptables Client : {{ $customer->name }}</h5>
<button type="button" class="btn btn-secondary btn-round ms-2 dropdown-toggle" onclick="showBalance({{ $customer->id }})">
                    <i class="fas fa-balance-scale me-1"></i> Balance
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                <!-- Balance Summary (Hidden by Default) -->
                <div id="balanceSummary{{ $customer->id }}" class="card mb-3" style="display: none;">
                    <div class="card-body">
                        <h6 class="card-title text-primary">Balance Comptable</h6>
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Total Débits</th>
                                    <th>Total Crédits</th>
                                    <th>Solde Net</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="debits{{ $customer->id }}">0,00 €</td>
                                    <td id="credits{{ $customer->id }}">0,00 €</td>
                                    <td id="balance{{ $customer->id }}">0,00 €</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Filter Form -->
                <form id="accountingFilterForm{{ $customer->id }}" class="d-flex flex-wrap gap-2 mb-3">
                    <select name="type" class="form-select form-select-sm" style="width: 200px;">
                        <option value="">Type (Tous)</option>
                        <option value="Factures">Factures</option>
                        <option value="Avoirs">Avoirs</option>
                        <option value="Règlements">Règlements</option>
                    </select>
                    <input type="date" name="start_date" class="form-control form-control-sm" style="width: 150px;" placeholder="Date début">
                    <input type="date" name="end_date" class="form-control form-control-sm" style="width: 150px;" placeholder="Date fin">
                    <button type="submit" class="btn btn-outline-primary btn-sm px-3">
                        <i class="fas fa-filter me-1"></i> Filtrer
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="resetAccountingFilter({{ $customer->id }})">
                        <i class="fas fa-undo me-1"></i> Réinitialiser
                    </button>
                </form>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover accounting-table">
                        <thead class="table-dark">
                            <tr>
                                <th>Type</th>
                                <th>Num Document / Lettrage</th>
                                <th>Date</th>
                                <th>Montant TTC</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody id="accountingEntries{{ $customer->id }}">
                            <tr>
                                <td colspan="5" class="text-center">Chargement...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>



  <!-- View Vehicles Modal -->
<div class="modal fade" id="viewVehiclesModal{{ $customer->id }}" tabindex="-1" aria-labelledby="viewVehiclesModalLabel{{ $customer->id }}" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="viewVehiclesModalLabel{{ $customer->id }}">Véhicules associés à {{ $customer->name }}</h5>
                <button type="button" class="btn btn-outline-success btn-sm ms-2" data-bs-toggle="modal" data-bs-target="#addVehicleModal{{ $customer->id }}">
                    <i class="fas fa-car"></i> Associer un véhicule
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body">
                @if($customer->vehicles && $customer->vehicles->count())
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-text-small">
                            <thead class="table-dark">
                                <tr>
                                    <th>Immatriculation</th>
                                    <th>Marque</th>
                                    <th>Modèle</th>
                                    <th>Motorisation</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customer->vehicles as $vehicle)
                                    <tr>
                                        <td>{{ $vehicle->license_plate }}</td>
                                        <td>{{ $vehicle->brand_name }}</td>
                                        <td>{{ $vehicle->model_name }}</td>
                                        <td>{{ $vehicle->engine_description }}</td>
                                        <td>
                                            <a href="{{ route('customer.vehicle.catalog', [$customer->id, $vehicle->id]) }}" class="btn btn-outline-primary btn-sm px-2 py-1" style="font-size: 0.90rem;"  onclick="window.open(this.href, 'popupWindow', 'width=1000,height=700,scrollbars=yes'); return false;">
                                                <i class="fas fa-list"></i> Charger le Catalogue
                                            </a>
                                            <form action="{{ route('customer.vehicle.destroy', [$customer->id, $vehicle->id]) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce véhicule ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i>Supprimer le vehicule </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted">Aucun véhicule associé.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>


      <!-- Add Vehicle Modal -->
<div class="modal fade" id="addVehicleModal{{ $customer->id }}" tabindex="-1" aria-labelledby="addVehicleModalLabel{{ $customer->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addVehicleModalLabel{{ $customer->id }}">Associer un véhicule à {{ $customer->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <form method="POST" action="{{ route('customer.vehicle.store', $customer->id) }}" id="vehicleForm{{ $customer->id }}">
                @csrf
                <div class="modal-body">

                 <div class="mb-3">
                        <label for="license_plate_{{ $customer->id }}" class="form-label">Immatriculation :</label>
                        <input type="text" id="license_plate_{{ $customer->id }}" name="license_plate" class="form-control" required>
                    </div>
                    <!-- Marque -->
<div class="mb-3">
    <label class="form-label">Marque :</label>
    <select id="brand_id_{{ $customer->id }}" name="brand_id" class="form-control select2-brand" style="width: 100%;" required>
        <option value="">Rechercher une marque...</option>
        @foreach($brands as $brand)
            <option value="{{ $brand['id'] }}" data-name="{{ $brand['name'] }}">{{ $brand['name'] }}</option>
        @endforeach
    </select>
    <input type="hidden" name="brand_name" id="brand_name_{{ $customer->id }}">
</div>



<!-- Modèle -->
<div class="mb-3">
    <label class="form-label">Modèle :</label>
    <select id="model_id_{{ $customer->id }}" name="model_id" class="form-control select2-model" style="width: 100%;" required>
        <option value="">Rechercher un modèle...</option>
    </select>
    <input type="hidden" name="model_name" id="model_name_{{ $customer->id }}">
</div>

<!-- Motorisation -->
<div class="mb-3">
    <label class="form-label">Motorisation :</label>
    <select id="engine_id_{{ $customer->id }}" name="engine_id" class="form-control select2-engine" style="width: 100%;" required>
        <option value="">Rechercher une motorisation...</option>
    </select>
    <input type="hidden" name="engine_description" id="engine_description_{{ $customer->id }}">
    <input type="hidden" name="linkage_target_id" id="linkage_target_id_{{ $customer->id }}">
</div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Associer</button>
                </div>
            </form>
        </div>
    </div>
</div>














                                <!-- Formulaire suppression -->
                                <div class="act-btns mt-2">
  @if(isset($lockedIds[$customer->id]))
    <span title="Suppression impossible : client avec solde, documents ou règlements. Vous pouvez le bloquer à la place.">
        <button type="button" class="btn btn-sm btn-secondary w-100" disabled style="pointer-events:none"><i class="fas fa-lock"></i> Supprimer</button>
    </span>
  @else
    <form action="{{ route('customer.destroy', $customer->id) }}" method="POST" onsubmit="return confirm('Supprimer définitivement ce client ?')">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger w-100" title="Supprimer"><i class="fas fa-trash-alt"></i> Supprimer</button>
    </form>
  @endif
</div>
                            </td>
                        </tr>

                        <!-- Modal Modifier — design moderne onglets -->
                        <div class="modal fade az-modal" id="editItemModal{{ $customer->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="az-edit-header">
                                        <div>
                                            <div class="az-edit-badge">{{ $customer->code }}</div>
                                            <h5 class="az-edit-title mt-1">{{ $customer->name }}</h5>
                                            <p class="az-edit-subtitle">{{ ucfirst($customer->type ?? 'particulier') }} · {{ $customer->city ?? '—' }}</p>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <button type="button" class="az-lock-btn" id="lockBtn{{ $customer->id }}" onclick="toggleEdit({{ $customer->id }})">
                                                <i class="fas fa-lock"></i> Modifier
                                            </button>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                    </div>

                                    <form action="{{ route('customer.update', $customer->id) }}" method="POST" id="editForm{{ $customer->id }}">
                                        @csrf
                                        @method('PUT')

                                        <div class="az-tabs">
                                            <button type="button" class="az-tab active" data-tab="identite-{{ $customer->id }}" onclick="switchTab(this, {{ $customer->id }})">Identité</button>
                                            <button type="button" class="az-tab" data-tab="contact-{{ $customer->id }}" onclick="switchTab(this, {{ $customer->id }})">Contact</button>
                                            <button type="button" class="az-tab" data-tab="finances-{{ $customer->id }}" onclick="switchTab(this, {{ $customer->id }})">Finances</button>
                                            <button type="button" class="az-tab" data-tab="statut-{{ $customer->id }}" onclick="switchTab(this, {{ $customer->id }})">Statut</button>
                                            @if(!auth()->check() || auth()->user()->role !== 'vendeur')
                                            <button type="button" class="az-tab" data-tab="b2b-{{ $customer->id }}" onclick="switchTab(this, {{ $customer->id }})"><i class="fas fa-globe" style="font-size:.7rem"></i> Accès B2B @if(($customer->b2b_active_count ?? 0) > 0)<span class="b2b-st active" style="margin-left:4px">{{ $customer->b2b_active_count }}</span>@endif</button>
                                            @endif
                                        </div>

                                        {{-- Tab Identité --}}
                                        <div class="az-tab-panel active" id="tab-identite-{{ $customer->id }}">
                                            <div class="az-section-title"><i class="fas fa-user"></i> Identité</div>
                                            <div class="az-field-group" style="grid-template-columns:2fr 1fr;">
                                                <div class="az-field">
                                                    <label class="az-label">Nom complet</label>
                                                    <input type="text" name="name" class="az-input ef-{{ $customer->id }}" value="{{ $customer->name }}" required disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Type</label>
                                                    <select name="type" class="az-input az-select ef-{{ $customer->id }}" disabled>
                                                        <option value="particulier" {{ $customer->type == 'particulier' ? 'selected' : '' }}>Particulier</option>
                                                        <option value="jobber" {{ $customer->type == 'jobber' ? 'selected' : '' }}>Jobber</option>
                                                        <option value="professionnel" {{ $customer->type == 'professionnel' ? 'selected' : '' }}>Professionnel</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="az-field-group" style="grid-template-columns:2fr 1fr;margin-top:12px;">
                                                <div class="az-field">
                                                    <label class="az-label">SIRET</label>
                                                    <input type="text" name="matfiscal" class="az-input ef-{{ $customer->id }}" value="{{ $customer->matfiscal }}" disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Pays</label>
                                                    <input type="text" name="country" class="az-input ef-{{ $customer->id }}" value="{{ $customer->country }}" disabled>
                                                </div>
                                            </div>
                                            <div class="az-field-group" style="grid-template-columns:2fr 1fr 1fr;margin-top:12px;">
                                                <div class="az-field">
                                                    <label class="az-label">Adresse</label>
                                                    <input type="text" name="address" class="az-input ef-{{ $customer->id }}" value="{{ $customer->address }}" disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Code Postal</label>
                                                    <input type="text" name="address_delivery" class="az-input ef-{{ $customer->id }}" value="{{ $customer->address_delivery }}" disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Ville</label>
                                                    <input type="text" name="city" class="az-input ef-{{ $customer->id }}" value="{{ $customer->city }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Tab Contact --}}
                                        <div class="az-tab-panel" id="tab-contact-{{ $customer->id }}">
                                            <div class="az-section-title"><i class="fas fa-address-card"></i> Contact</div>
                                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;">
                                                <div class="az-field">
                                                    <label class="az-label">Email</label>
                                                    <input type="email" name="email" class="az-input ef-{{ $customer->id }}" value="{{ $customer->email }}" disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">IBAN</label>
                                                    <input type="text" name="bank_no" class="az-input ef-{{ $customer->id }}" value="{{ $customer->bank_no }}" disabled>
                                                </div>
                                            </div>
                                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;margin-top:12px;">
                                                <div class="az-field">
                                                    <label class="az-label">Téléphone principal</label>
                                                    <input type="text" name="phone1" class="az-input ef-{{ $customer->id }}" value="{{ $customer->phone1 }}" disabled>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Téléphone secondaire</label>
                                                    <input type="text" name="phone2" class="az-input ef-{{ $customer->id }}" value="{{ $customer->phone2 }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Tab Finances --}}
                                        <div class="az-tab-panel" id="tab-finances-{{ $customer->id }}">
                                            <div class="az-solde-card">
                                                <div>
                                                    <div class="az-solde-label">Solde actuel</div>
                                                    <div class="az-solde-amount">{{ number_format($customer->solde ?? 0, 2, ',', ' ') }} €</div>
                                                </div>
                                                <i class="fas fa-wallet" style="font-size:2rem;opacity:0.3;"></i>
                                            </div>
                                            <div class="az-section-title"><i class="fas fa-euro-sign"></i> Paramètres financiers</div>
                                            <div class="az-field-group" style="grid-template-columns:1fr 1fr;">
                                                <div class="az-field">
                                                    <label class="az-label">Condition de paiement</label>
                                                    <select name="payment_term_id" class="az-input az-select ef-{{ $customer->id }}" disabled>
                                                        @foreach($paymentTerms as $term)
                                                            <option value="{{ $term->id }}" {{ $customer->payment_term_id == $term->id ? 'selected' : '' }}>
                                                                {{ $term->label }} : {{ $term->days }} Jours
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Mode de paiement</label>
                                                    <select name="payment_mode_id" class="az-input az-select ef-{{ $customer->id }}" disabled>
                                                        @foreach($paymentModes as $mode)
                                                            <option value="{{ $mode->id }}" {{ $customer->payment_mode_id == $mode->id ? 'selected' : '' }}>
                                                                {{ $mode->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="az-field-group" style="grid-template-columns:1fr 1fr 1fr;margin-top:12px;">
                                                <div class="az-field">
                                                    <label class="az-label">TVA</label>
                                                    <select name="tva_group_id" class="az-input az-select ef-{{ $customer->id }}" disabled>
                                                        @foreach($tvaGroups as $group)
                                                            <option value="{{ $group->id }}" {{ $customer->tva_group_id == $group->id ? 'selected' : '' }}>
                                                                {{ $group->name }} ({{ $group->rate }}%)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Groupe remise <a href="{{ url('/groupremises') }}" target="_blank" style="font-size:.72rem;font-weight:500;text-transform:none;letter-spacing:0">gérer</a> · <a href="{{ url('/remises/regles') }}" target="_blank" style="font-size:.72rem;font-weight:500;text-transform:none;letter-spacing:0">règles</a></label>
                                                    <select name="discount_group_id" class="az-input az-select ef-{{ $customer->id }}" disabled>
                                                        @foreach($discountGroups as $group)
                                                            <option value="{{ $group->id }}" {{ $customer->discount_group_id == $group->id ? 'selected' : '' }}>
                                                                {{ $group->name }} ({{ $group->discount_rate }}%)
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="az-field">
                                                    <label class="az-label">Plafond (€)</label>
                                                    <input type="number" step="0.01" name="plafond" class="az-input ef-{{ $customer->id }}" value="{{ $customer->plafond ?? 0 }}" disabled>
                                                </div>
                                            </div>
                                            <div class="az-field-group" style="grid-template-columns:1fr;margin-top:12px;max-width:200px;">
                                                <div class="az-field">
                                                    <label class="az-label">Risque</label>
                                                    <input type="number" name="risque" class="az-input ef-{{ $customer->id }}" value="{{ $customer->risque }}" disabled>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Tab Statut --}}
                                        <div class="az-tab-panel" id="tab-statut-{{ $customer->id }}">
                                            <div class="az-section-title"><i class="fas fa-shield-alt"></i> Statut client</div>
                                            <input type="hidden" name="blocked" value="0">
                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                <label class="az-status-pill {{ $customer->blocked ? 'blocked' : 'active' }}" id="statusPill{{ $customer->id }}"
                                                       style="cursor:default;">
                                                    <input type="checkbox" name="blocked" value="1" class="ef-{{ $customer->id }}"
                                                           id="blockedSwitch{{ $customer->id }}"
                                                           {{ $customer->blocked ? 'checked' : '' }}
                                                           disabled
                                                           onchange="toggleStatusPill({{ $customer->id }})"
                                                           style="margin-right:6px;">
                                                    <span id="blockedLabel{{ $customer->id }}">
                                                        {{ $customer->blocked ? 'Client Bloqué 🚫' : 'Client Actif ✅' }}
                                                    </span>
                                                </label>
                                            </div>
                                            <small class="text-muted">
                                                ⚠️ Le blocage concerne uniquement l'expédition des ventes.<br>
                                                La facturation reste possible même si le client est bloqué.
                                            </small>
                                        </div>

                                        @if(!auth()->check() || auth()->user()->role !== 'vendeur')
                                        {{-- Tab Accès B2B (chargé à l'ouverture de l'onglet, aucun formulaire imbriqué) --}}
                                        <div class="az-tab-panel" id="tab-b2b-{{ $customer->id }}">
                                            <div class="b2b-wrap" id="b2bBox{{ $customer->id }}" data-loaded="0">
                                                <div class="b2b-load"><i class="fas fa-spinner fa-spin"></i> Chargement…</div>
                                            </div>
                                        </div>
                                        @endif

                                        <div class="modal-footer" style="justify-content:flex-end;background:white;border-top:1.5px solid var(--c-border);padding:14px 24px;">
                                            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
                                            <button type="submit" class="az-save-btn" id="saveBtn{{ $customer->id }}">
                                                <i class="fas fa-save"></i> Enregistrer
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>


                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination avec conservation des filtres -->
    <div class="d-flex justify-content-center mt-3">
        {{ $customers->appends(request()->query())->links() }}
    </div>

    @else
        <p class="text-muted text-center">Aucun client trouvé.</p>
    @endif

</div>

<!-- JS Recherche -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    var s = document.getElementById("searchItemInput");
    if (s) s.addEventListener("keyup", function () {
        var input = this.value.toLowerCase();
        document.querySelectorAll("#itemsTable tbody tr").forEach(function (row) {
            row.style.display = row.textContent.toLowerCase().includes(input) ? "" : "none";
        });
    });
    var f = document.getElementById('filterForm');
    if (f) {
        var t;
        f.addEventListener('input', function () { clearTimeout(t); t = setTimeout(function () { f.submit(); }, 1000); });
    }
});
</script>

<style>
    .search-box {
        max-width: 400px;
        height: 35px;
        padding: 5px 12px;
        border: 2px solid #007bff;
        border-radius: 20px;
        font-size: 14px;
        box-shadow: inset 0 0 4px rgba(0, 0, 0, 0.1);
    }

    .search-box:focus {
        border-color: #0056b3;
        box-shadow: 0 0 6px rgba(0, 123, 255, 0.5);
    }

    .table-text-small td,
    .table-text-small th {
        font-size: 11px !important;
    }
</style>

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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    






<script>
document.addEventListener("DOMContentLoaded", function () {
    // Store entries for each customer to avoid refetching
    const accountingEntriesCache = {};

    // Accounting Entries Handler
    document.querySelectorAll('.solde-btn').forEach(button => {
        const modal = document.getElementById(`accountingModal${button.dataset.customerId}`);
        const filterForm = document.getElementById(`accountingFilterForm${button.dataset.customerId}`);

        modal.addEventListener('show.bs.modal', function () {
            const customerId = button.dataset.customerId;
            const tbody = document.getElementById(`accountingEntries${customerId}`);

            // If entries are already cached, apply filters and render
            if (accountingEntriesCache[customerId]) {
                applyFilters(customerId);
                return;
            }

            // Fetch entries if not cached
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">Chargement...</td></tr>';
            fetch(`/customers/${customerId}/accounting-entries`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    accountingEntriesCache[customerId] = data.entries || [];
                    applyFilters(customerId);
                })
                .catch(error => {
                    console.error(`Error fetching accounting entries for customer ID ${customerId}:`, error);
                    tbody.innerHTML = `<tr><td colspan="5" class="text-center text-danger">Erreur: Impossible de charger les écritures comptables. Veuillez réessayer plus tard.</td></tr>`;
                });
        });

        // Handle filter form submission
        if (filterForm) {
            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                applyFilters(button.dataset.customerId);
            });
        }
    });

    // Reset filter function
    window.resetAccountingFilter = function (customerId) {
        const filterForm = document.getElementById(`accountingFilterForm${customerId}`);
        const balanceSummary = document.getElementById(`balanceSummary${customerId}`);
        if (filterForm) {
            filterForm.reset();
            balanceSummary.style.display = 'none'; // Hide balance when resetting
            applyFilters(customerId);
        }
    };

    // Show balance summary
    window.showBalance = function (customerId) {
        const balanceSummary = document.getElementById(`balanceSummary${customerId}`);
        balanceSummary.style.display = 'block'; // Show balance summary
        applyFilters(customerId); // Reapply filters to ensure balance is updated
    };

    // Apply client-side filters and render table
    function applyFilters(customerId) {
        const tbody = document.getElementById(`accountingEntries${customerId}`);
        const filterForm = document.getElementById(`accountingFilterForm${customerId}`);
        const formData = new FormData(filterForm);
        const typeFilter = formData.get('type') || '';
        const startDate = formData.get('start_date') ? new Date(formData.get('start_date')) : null;
        const endDate = formData.get('end_date') ? new Date(formData.get('end_date')) : null;

        // Get cached entries
        let entries = accountingEntriesCache[customerId] || [];

        // Apply type filter
        if (typeFilter) {
            entries = entries.filter(entry => {
                if (typeFilter === 'Factures') return entry.type === 'Facture';
                if (typeFilter === 'Avoirs') return entry.type === 'Avoir';
                if (typeFilter === 'Règlements') return entry.type !== 'Facture' && entry.type !== 'Avoir';
                return true;
            });
        }

        // Apply date filter
        if (startDate || endDate) {
            entries = entries.filter(entry => {
                if (!entry.date || entry.date === '-') return false;
                const entryDateParts = entry.date.split('/');
                const entryDate = new Date(`${entryDateParts[2]}-${entryDateParts[1]}-${entryDateParts[0]}`);
                if (startDate && entryDate < startDate) return false;
                if (endDate && entryDate > endDate) return false;
                return true;
            });
        }

        // Calculate balance
        let debits = 0;
        let credits = 0;
        entries.forEach(entry => {
            if (entry.type === 'Facture') {
                debits += parseFloat(entry.amount) || 0;
            } else {
                credits += parseFloat(entry.amount) || 0;
            }
        });
        const balance = debits - credits;

        // Update balance summary
        const debitsElement = document.getElementById(`debits${customerId}`);
        const creditsElement = document.getElementById(`credits${customerId}`);
        const balanceElement = document.getElementById(`balance${customerId}`);
        if (debitsElement && creditsElement && balanceElement) {
            debitsElement.textContent = debits.toFixed(2).replace('.', ',') + ' €';
            creditsElement.textContent = credits.toFixed(2).replace('.', ',') + ' €';
            balanceElement.textContent = balance.toFixed(2).replace('.', ',') + ' €';
            balanceElement.className = balance >= 0 ? 'text-success' : 'text-danger';
        }

        // Render filtered entries
        tbody.innerHTML = '';
        if (entries.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Aucune écriture comptable trouvée.</td></tr>';
            return;
        }

        entries.forEach(entry => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${entry.type || '-'}</td>
                <td>${entry.numdoc || entry.reference || '-'}</td>
                <td>${entry.date || '-'}</td>
                <td>${(entry.amount !== undefined && entry.amount !== null) ? Number(entry.amount).toFixed(2).replace('.', ',') : '-'} €</td>
                <td>${entry.status || '-'}</td>
            `;
            tbody.appendChild(row);
        });
    }
});
















// balance total

document.addEventListener("DOMContentLoaded", function () {
    // Cache for all accounting entries to avoid refetching
    let allAccountingEntriesCache = [];

    // All Accounting Entries Handler
    const allAccountingModal = document.getElementById('allAccountingModal');
    const allFilterForm = document.getElementById('allAccountingFilterForm');

    if (allAccountingModal) {
        allAccountingModal.addEventListener('show.bs.modal', function () {
            const tbody = document.getElementById('allAccountingEntries');

            // If entries are cached, apply filters and render
            if (allAccountingEntriesCache.length > 0) {
                applyAllFilters();
                return;
            }

            // Fetch entries if not cached
            tbody.innerHTML = '<tr><td colspan="6" class="text-center">Chargement...</td></tr>';
            fetch("{{ route('allcustomer.accounting-entries') }}", {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! Status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    allAccountingEntriesCache = data.entries || [];
                    applyAllFilters();
                })
                .catch(error => {
                    console.error('Error fetching all accounting entries:', error);
                    tbody.innerHTML = `<tr><td colspan="6" class="text-center text-danger">Erreur: Impossible de charger les écritures comptables.</td></tr>`;
                });
        });
    }

    // Handle filter form submission
    if (allFilterForm) {
        allFilterForm.addEventListener('submit', function (e) {
            e.preventDefault();
            applyAllFilters();
        });
    }





    // Liste clients recherchable dans le modal des écritures
$('#allCustomerFilter').select2({
    width: '100%',
    dropdownParent: $('#allAccountingModal'),
    placeholder: 'Client (Tous)',
    allowClear: true,
    language: { noResults: function () { return 'Aucun client trouvé'; } }
});
// Appliquer le filtre dès qu'on choisit un client
$('#allCustomerFilter').on('change', function () { applyAllFilters(); });


    // Reset filter function
    window.resetAllAccountingFilter = function () {
        const filterForm = document.getElementById('allAccountingFilterForm');
        const balanceSummary = document.getElementById('allBalanceSummary');
        if (filterForm) {
            filterForm.reset();
            $('#allCustomerFilter').val('').trigger('change.select2');
            balanceSummary.style.display = 'none'; // Hide balance when resetting
            applyAllFilters();
        }
    };

    // Show balance summary
    window.showAllBalance = function () {
        const balanceSummary = document.getElementById('allBalanceSummary');
        balanceSummary.style.display = 'block'; // Show balance summary
        applyAllFilters(); // Reapply filters to ensure balance is updated
    };

    // Apply client-side filters and render table
    function applyAllFilters() {
        const tbody = document.getElementById('allAccountingEntries');
        const filterForm = document.getElementById('allAccountingFilterForm');
        const formData = new FormData(filterForm);
        const typeFilter = formData.get('type') || '';
        const startDate = formData.get('start_date') ? new Date(formData.get('start_date')) : null;
        const endDate = formData.get('end_date') ? new Date(formData.get('end_date')) : null;
        const customerIdFilter = formData.get('customer_id') || '';

        // Get cached entries
        let entries = allAccountingEntriesCache || [];

        // Apply type filter
        if (typeFilter) {
            entries = entries.filter(entry => {
                if (typeFilter === 'Factures') return entry.type === 'Facture';
                if (typeFilter === 'Avoirs') return entry.type === 'Avoir';
                if (typeFilter === 'Règlements') return entry.type !== 'Facture' && entry.type !== 'Avoir';
                return true;
            });
        }

        // Apply date filter
        if (startDate || endDate) {
            entries = entries.filter(entry => {
                if (!entry.date || entry.date === '-') return false;
                const entryDateParts = entry.date.split('/');
                const entryDate = new Date(`${entryDateParts[2]}-${entryDateParts[1]}-${entryDateParts[0]}`);
                if (startDate && entryDate < startDate) return false;
                if (endDate && entryDate > endDate) return false;
                return true;
            });
        }

        // Apply customer filter
        if (customerIdFilter) {
    entries = entries.filter(entry => String(entry.customer_id) === String(customerIdFilter));
}

        // Calculate balance
        let debits = 0;
        let credits = 0;
        entries.forEach(entry => {
            if (entry.type === 'Facture') {
                debits += parseFloat(entry.amount) || 0;
            } else {
                credits += parseFloat(entry.amount) || 0;
            }
        });
        const balance = debits - credits;

        // Update balance summary
        const debitsElement = document.getElementById('allDebits');
        const creditsElement = document.getElementById('allCredits');
        const balanceElement = document.getElementById('allBalance');
        if (debitsElement && creditsElement && balanceElement) {
            debitsElement.textContent = debits.toFixed(2).replace('.', ',') + ' €';
            creditsElement.textContent = credits.toFixed(2).replace('.', ',') + ' €';
            balanceElement.textContent = balance.toFixed(2).replace('.', ',') + ' €';
            balanceElement.className = balance >= 0 ? 'text-success' : 'text-danger';
        }

        // Render filtered entries
        tbody.innerHTML = '';
        if (entries.length === 0) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted">Aucune écriture comptable trouvée.</td></tr>';
            return;
        }

        entries.forEach(entry => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${entry.customer_name || '-'}</td>
                <td>${entry.type || '-'}</td>
                <td>${entry.numdoc || entry.reference || '-'}</td>
                <td>${entry.date || '-'}</td>
                <td>${(entry.amount !== undefined && entry.amount !== null) ? Number(entry.amount).toFixed(2).replace('.', ',') : '-'} €</td>
                <td>${entry.status || '-'}</td>
            `;
            tbody.appendChild(row);
        });
    }
});
</script>












<script>
document.addEventListener("DOMContentLoaded", function () {
    // === FONCTION GLOBALE POUR INITIALISER SELECT2 DANS N'IMPORTE QUEL MODAL ===
    function initVehicleSelect2(modal) {
        const customerId = modal.id.replace('addVehicleModal', '');

        const $brand = $(`#brand_id_${customerId}`);
        const $model = $(`#model_id_${customerId}`);
        const $engine = $(`#engine_id_${customerId}`);

        // Détruire si déjà initialisé
        [$brand, $model, $engine].forEach($el => {
            if ($el.hasClass('select2-hidden-accessible')) {
                $el.select2('destroy');
            }
        });

        // Initialiser Select2
        $brand.select2({
            placeholder: "Rechercher une marque...",
            allowClear: true,
            width: '100%',
            dropdownParent: modal
        });

        $model.select2({
            placeholder: "Rechercher un modèle...",
            allowClear: true,
            width: '100%',
            dropdownParent: modal
        });

        $engine.select2({
            placeholder: "Rechercher une motorisation...",
            allowClear: true,
            width: '100%',
            dropdownParent: modal
        });
    }

    // === ÉCOUTEUR GLOBAL SUR TOUS LES MODALS ===
    $(document).on('shown.bs.modal', '[id^="addVehicleModal"]', function () {
        initVehicleSelect2(this);
    });

    // === MARQUE CHANGE (délégation d'événements) ===
    $(document).on('change', '[id^="brand_id_"]', function () {
        const customerId = this.id.replace('brand_id_', '');
        const brandId = this.value;
        const brandName = $(this).find('option:selected').data('name') || '';
        $(`#brand_name_${customerId}`).val(brandName);

        const $model = $(`#model_id_${customerId}`);
        const $engine = $(`#engine_id_${customerId}`);

        if (brandId) {
            fetch(`{{ route('getModels') }}?brand_id=${brandId}`)
                .then(r => r.json())
                .then(data => {
                    $model.empty().append('<option value="">Rechercher un modèle...</option>');
                    data.forEach(m => {
                        $model.append(`<option value="${m.id}" data-name="${m.name}">${m.name}</option>`);
                    });
                    $model.val('').trigger('change');
                });
        } else {
            $model.empty().append('<option value="">Rechercher un modèle...</option>').val('').trigger('change');
        }
        $engine.empty().append('<option value="">Rechercher une motorisation...</option>').val('').trigger('change');
    });

    // === MODÈLE CHANGE ===
    $(document).on('change', '[id^="model_id_"]', function () {
        const customerId = this.id.replace('model_id_', '');
        const modelId = this.value;
        const modelName = $(this).find('option:selected').data('name') || '';
        $(`#model_name_${customerId}`).val(modelName);

        const $engine = $(`#engine_id_${customerId}`);

        if (modelId) {
            fetch(`{{ route('getEngines') }}?model_id=${modelId}`)
                .then(r => r.json())
                .then(data => {
                    $engine.empty().append('<option value="">Rechercher une motorisation...</option>');
                    data.forEach(e => {
                        $engine.append(
                            `<option value="${e.id}" 
                                     data-description="${e.description}" 
                                     data-linking-target-id="${e.linkageTargetId}">
                                ${e.description}
                             </option>`
                        );
                    });
                    $engine.val('').trigger('change');
                });
        } else {
            $engine.empty().append('<option value="">Rechercher une motorisation...</option>').val('').trigger('change');
        }
    });

    // === MOTORISATION CHANGE ===
    $(document).on('change', '[id^="engine_id_"]', function () {
        const customerId = this.id.replace('engine_id_', '');
        const desc = $(this).find('option:selected').data('description') || '';
        const link = $(this).find('option:selected').data('linking-target-id') || '';
        $(`#engine_description_${customerId}`).val(desc);
        $(`#linkage_target_id_${customerId}`).val(link);
    });

    // === RESET QUAND MODAL FERMÉ ===
    $(document).on('hidden.bs.modal', '[id^="addVehicleModal"]', function () {
        const customerId = this.id.replace('addVehicleModal', '');
        $(`#vehicleForm${customerId}`)[0].reset();
        $(`#model_id_${customerId}, #engine_id_${customerId}`)
            .empty()
            .append('<option value="">Rechercher...</option>')
            .val('').trigger('change');
        $(`#brand_name_${customerId}, #model_name_${customerId}, #engine_description_${customerId}, #linkage_target_id_${customerId}`).val('');
    });
});
</script>







<script>
// ════════════════════════════════════════════════════════
// STEPPER — Création client (3 étapes)
// ════════════════════════════════════════════════════════
var currentStep = 1;
var totalSteps  = 3;

function stepNav(dir) {
    var next = currentStep + dir;
    if (next < 1 || next > totalSteps) return;

    if (dir > 0) {
        var panel = document.getElementById('panel-' + currentStep);
        var required = panel.querySelectorAll('[required]');
        var valid = true;
        required.forEach(function(el) {
            if (!el.value.trim()) {
                el.classList.add('is-invalid');
                el.style.borderColor = 'var(--c-red)';
                valid = false;
            } else {
                el.style.borderColor = '';
                el.classList.remove('is-invalid');
            }
        });
        if (!valid) return;
    }

    document.getElementById('panel-' + currentStep).classList.remove('active');
    currentStep = next;
    document.getElementById('panel-' + currentStep).classList.add('active');

    for (var i = 1; i <= totalSteps; i++) {
        var step = document.querySelector('#createItemModal .az-stepper [data-step="' + i + '"]');
        if (!step) continue;
        step.classList.remove('active', 'done');
        if (i < currentStep)        step.classList.add('done');
        else if (i === currentStep) step.classList.add('active');
        var circle = step.querySelector('.az-step-circle');
        circle.innerHTML = i < currentStep ? '<i class="fas fa-check" style="font-size:0.7rem;"></i>' : i;
    }
    var line1 = document.getElementById('line1');
    var line2 = document.getElementById('line2');
    if (line1) line1.classList.toggle('done', currentStep > 1);
    if (line2) line2.classList.toggle('done', currentStep > 2);

    document.getElementById('btnPrev').style.display = currentStep > 1 ? 'flex' : 'none';
    var btnNext        = document.getElementById('btnNext');
    var btnSubmit      = document.getElementById('btnSubmit');
    var btnSubmitClose = document.getElementById('btnSubmitClose');

    if (currentStep === totalSteps) {
        btnNext.style.display        = 'none';
        btnSubmit.style.display      = 'flex';
        btnSubmitClose.style.display = 'flex';
    } else {
        btnNext.style.display        = 'flex';
        btnSubmit.style.display      = 'none';
        btnSubmitClose.style.display = 'none';
    }
    document.getElementById('stepCounter').textContent = 'Étape ' + currentStep + ' sur ' + totalSteps;
}

document.getElementById('createItemModal').addEventListener('hidden.bs.modal', function() {
    currentStep = 1;
    for (var i = 1; i <= totalSteps; i++) {
        var panel = document.getElementById('panel-' + i);
        if (panel) panel.classList.toggle('active', i === 1);
        var step = document.querySelector('#createItemModal .az-stepper [data-step="' + i + '"]');
        if (!step) continue;
        step.classList.remove('active', 'done');
        if (i === 1) step.classList.add('active');
        step.querySelector('.az-step-circle').textContent = i;
    }
    var line1 = document.getElementById('line1');
    var line2 = document.getElementById('line2');
    if (line1) line1.classList.remove('done');
    if (line2) line2.classList.remove('done');
    document.getElementById('btnPrev').style.display        = 'none';
    document.getElementById('btnNext').style.display        = 'flex';
    document.getElementById('btnSubmit').style.display      = 'none';
    document.getElementById('btnSubmitClose').style.display = 'none';
    document.getElementById('stepCounter').textContent = 'Étape 1 sur 3';
    document.getElementById('createCustomerForm').reset();
});

// Créer et Fermer (AJAX + window.close)
document.getElementById('btnSubmitClose').addEventListener('click', function () {
    var form = document.getElementById('createCustomerForm');
    var valid = true;
    form.querySelectorAll('[required]').forEach(function (el) {
        if (!el.value.trim()) {
            el.classList.add('is-invalid');
            el.style.borderColor = 'var(--c-red)';
            valid = false;
        } else {
            el.style.borderColor = '';
            el.classList.remove('is-invalid');
        }
    });
    if (!valid) {
        for (var s = 1; s <= totalSteps; s++) {
            var p = document.getElementById('panel-' + s);
            if (p && p.querySelector('.is-invalid')) {
                while (currentStep !== s) stepNav(currentStep < s ? 1 : -1);
                break;
            }
        }
        return;
    }

    var btn = this;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Création...';

    var fd = new FormData(form);
    fd.set('action', 'create_and_close');

    fetch(form.getAttribute('action'), {   // form.action renvoie le bouton name="action" : on lit l'attribut
        method: 'POST',
        body: fd,
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
        credentials: 'same-origin'
    })
    .then(function (res) {
        // une redirection = le client n'a PAS été créé (session expirée, souche manquante…) : on ne l'annonce jamais comme un succès
        if (res.redirected) throw { message: 'Le client n\'a pas été créé : le serveur a redirigé vers ' + res.url + ' (session expirée ?). Rechargez la page et reconnectez-vous.' };
        return res.json().catch(function () { return {}; }).then(function (data) {
            if (res.ok && data && data.ok) {
                // page ouverte directement (liste des clients) : on recharge la liste pour voir le nouveau client ;
                // page ouverte en fenêtre depuis un autre écran (window.opener) : on la ferme
                if (!window.opener) { window.location.reload(); return; }
                try { window.opener.location.reload(); } catch (e) {}
                try { window.close(); } catch (e) {}
                setTimeout(function () {
                    document.body.innerHTML =
                        '<div style="font-family:system-ui,sans-serif;text-align:center;padding:60px 20px;">' +
                        '<div style="font-size:3rem;margin-bottom:12px;">✅</div>' +
                        '<h2 style="margin:0 0 8px;">Client créé avec succès</h2>' +
                        '<p style="color:#64748b;">Vous pouvez fermer cette fenêtre.</p>' +
                        '<button onclick="window.close()" style="margin-top:20px;padding:10px 24px;border:none;border-radius:8px;background:#059669;color:#fff;font-weight:600;cursor:pointer;">Fermer la fenêtre</button>' +
                        '</div>';
                }, 300);
                return;
            }
            if (data && (data.errors || data.message)) throw data;
            throw { message: 'Erreur HTTP ' + res.status };
        });
    })
    .catch(function (err) {
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-double"></i> Créer et Fermer';
        var msg = 'Erreur lors de la création du client.';
        if (err && err.errors) msg = Object.values(err.errors).flat().join('\\n');
        else if (err && err.message) msg = err.message;
        alert(msg);
    });
});

// ════════════════════════════════════════════════════════
// EDIT — tabs + lock/unlock
// ════════════════════════════════════════════════════════
var editState = {};

function switchTab(btn, id) {
    var modal = document.getElementById('editItemModal' + id);
    modal.querySelectorAll('.az-tab').forEach(function(t) { t.classList.remove('active'); });
    modal.querySelectorAll('.az-tab-panel').forEach(function(p) { p.classList.remove('active'); });
    btn.classList.add('active');
    var tabId = btn.getAttribute('data-tab');
    var panel = document.getElementById('tab-' + tabId);
    if (panel) panel.classList.add('active');
    if (tabId.indexOf('b2b-') === 0 && typeof b2bLoad === 'function') b2bLoad(id);
}

// ════════════════════════════════════════════════════════
// ONGLET « ACCÈS B2B » (fiche client)
// ════════════════════════════════════════════════════════
var B2B_BASE  = {!! json_encode(url('/customers')) !!};
var B2B_CSRF  = {!! json_encode(csrf_token()) !!};
var b2bTemp   = {};   // mot de passe provisoire à afficher (par client), jusqu'à fermeture
var b2bState  = {};
var b2bAddOpen = {};

function b2bEsc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
}

function b2bCall(id, method, path, data, done) {
    var opts = {
        method: method, credentials: 'same-origin',
        headers: { 'X-CSRF-TOKEN': B2B_CSRF, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/json' }
    };
    if (data) opts.body = JSON.stringify(data);
    return fetch(B2B_BASE + '/' + id + '/b2b' + path, opts).then(function (r) {
        return r.json().catch(function () { return {}; }).then(function (j) { return { status: r.status, json: j }; });
    }).then(function (x) {
        if (x.status === 403) { return done(null, 'Action réservée aux administrateurs.'); }
        if (x.status === 422) {
            var m = 'Données invalides.';
            if (x.json && x.json.errors) { m = Object.keys(x.json.errors).map(function (k) { return x.json.errors[k][0]; }).join(' '); }
            return done(null, m);
        }
        if (x.status >= 400) { return done(null, (x.json && x.json.message ? x.json.message : 'Erreur ' + x.status + ' — réessayez.')); }
        done(x.json, null);
    }).catch(function () { done(null, 'Connexion impossible.'); });
}

function b2bLoad(id, force) {
    var box = document.getElementById('b2bBox' + id);
    if (!box || (box.getAttribute('data-loaded') === '1' && !force)) return;
    b2bCall(id, 'GET', '', null, function (st, err) {
        if (err) { box.innerHTML = '<div class="b2b-warn warn"><i class="fas fa-exclamation-triangle"></i><span>' + b2bEsc(err) + '</span></div>'; return; }
        box.setAttribute('data-loaded', '1');
        b2bRender(id, st);
    });
}

function b2bRender(id, st) {
    b2bState[id] = st;
    var box = document.getElementById('b2bBox' + id);
    if (!box) return;
    var h = '';

    (st.warnings || []).forEach(function (w) {
        h += '<div class="b2b-warn ' + w.level + '"><i class="fas ' + (w.level === 'warn' ? 'fa-exclamation-triangle' : 'fa-info-circle') + '"></i><span>' + b2bEsc(w.text) + '</span></div>';
    });

    // mot de passe provisoire (affiché une seule fois)
    var t = b2bTemp[id];
    if (t) {
        h += '<div class="b2b-temp"><b><i class="fas fa-key"></i> Mot de passe provisoire pour ' + b2bEsc(t.username || t.email) + '</b><br>'
           + '<span class="pw" id="b2bPw' + id + '">' + b2bEsc(t.password) + '</span>'
           + '<button type="button" class="b2b-btn" onclick="b2bCopy(' + id + ')"><i class="fas fa-copy"></i> Copier</button> '
           + '<button type="button" class="b2b-btn" onclick="b2bHideTemp(' + id + ')">J’ai noté, masquer</button>'
           + '<div style="font-size:.78rem;margin-top:2px">Adresse du portail : <b>' + b2bEsc(st.portal_url) + '</b></div>'
           + '<div class="u-sub" style="font-size:.74rem;color:#047857;margin-top:4px">Transmettez-le au client. Il devra le changer à sa première connexion. Il ne pourra plus être affiché ensuite (vous pourrez le réinitialiser).</div></div>';
    }

    // résumé
    h += '<div class="b2b-head">'
       + '<span class="b2b-chip"><i class="fas fa-tags" style="color:#3B82F6"></i> Groupe remise : ' + (st.group ? b2bEsc(st.group.name) + ' (' + st.group.rate + ' %)' : 'aucun') + '</span>'
       + '<span class="b2b-chip"><i class="fas fa-users" style="color:#3B82F6"></i> ' + st.users.length + ' utilisateur' + (st.users.length > 1 ? 's' : '') + '</span>'
       + '</div>';

    // utilisateurs
    h += '<div class="b2b-card2"><h6><i class="fas fa-user-lock"></i> Utilisateurs du portail</h6>';
    if (!st.users.length) {
        h += '<div class="u-sub" style="color:#64748B">Aucun accès créé pour ce client.</div>';
    }
    st.users.forEach(function (u) {
        h += '<div class="b2b-user"><div class="u-main"><div class="u-name">' + b2bEsc(u.name)
           + '<span class="b2b-st ' + u.status + '">' + (u.status === 'active' ? 'Actif' : 'Suspendu') + '</span>'
           + (u.must_change ? '<span class="b2b-st pwd">Mot de passe à changer</span>' : '')
           + (u.reset_requested ? '<span class="b2b-st suspended" title="Demande faite depuis le portail">Demande de réinitialisation ' + b2bEsc(u.reset_requested) + '</span>' : '') + '</div>'
           + '<div class="u-sub">Identifiant : <b>' + b2bEsc(u.username || '—') + '</b> · ' + b2bEsc(u.email) + (u.phone ? ' · ' + b2bEsc(u.phone) : '') + '</div>'
           + '<div class="u-sub">' + (u.last_login ? 'Dernière connexion : ' + b2bEsc(u.last_login) : 'Jamais connecté') + ' · créé le ' + b2bEsc(u.created) + '</div></div>'
           + '<div class="b2b-acts">'
           + '<button type="button" class="b2b-btn" onclick="b2bReset(' + id + ',' + u.id + ')"><i class="fas fa-redo"></i> Réinitialiser le mot de passe</button>'
           + (u.status === 'active'
                ? '<button type="button" class="b2b-btn" onclick="b2bStatus(' + id + ',' + u.id + ',\'suspended\')"><i class="fas fa-pause"></i> Suspendre</button>'
                : '<button type="button" class="b2b-btn" onclick="b2bStatus(' + id + ',' + u.id + ',\'active\')"><i class="fas fa-play"></i> Réactiver</button>')
           + '<button type="button" class="b2b-btn danger" onclick="b2bDelete(' + id + ',' + u.id + ')"><i class="fas fa-trash"></i></button>'
           + '</div></div>';
    });

    var open = b2bAddOpen[id] || !st.users.length;
    h += '<div style="margin-top:10px">';
    if (!open) {
        h += '<button type="button" class="b2b-btn primary" onclick="b2bToggleAdd(' + id + ')"><i class="fas fa-plus"></i> Ajouter un utilisateur</button>';
    } else {
        h += '<div class="b2b-grid">'
           + '<div><label class="b2b-lbl">Nom *</label><input type="text" class="az-input" id="b2bName' + id + '" value="' + b2bEsc(st.customer.name) + '" autocomplete="off"></div>'
           + '<div><label class="b2b-lbl">E-mail de connexion *</label><input type="email" class="az-input" id="b2bEmail' + id + '" value="' + b2bEsc(st.customer.email || '') + '" autocomplete="off"></div>'
           + '<div><label class="b2b-lbl">Nom d’utilisateur (facultatif)</label><input type="text" class="az-input" id="b2bUser' + id + '" placeholder="généré automatiquement" autocomplete="off" autocapitalize="none" maxlength="60"></div>'
           + '<div><label class="b2b-lbl">Téléphone</label><input type="text" class="az-input" id="b2bPhone' + id + '" autocomplete="off"></div>'
           + '</div><div id="b2bAddErr' + id + '" class="b2b-err"></div>'
           + '<div style="margin-top:10px"><button type="button" class="b2b-btn primary" id="b2bCreateBtn' + id + '" onclick="b2bCreate(' + id + ')"><i class="fas fa-check"></i> Créer l’accès</button> '
           + (st.users.length ? '<button type="button" class="b2b-btn" onclick="b2bToggleAdd(' + id + ')">Annuler</button>' : '')
           + '<span class="u-sub" style="margin-left:8px">Un mot de passe provisoire sera généré.</span></div>';
    }
    h += '</div></div>';

    // réglages client
    var s = st.settings;
    h += '<div class="b2b-card2"><h6><i class="fas fa-sliders-h"></i> Réglages pour ce client</h6><div class="b2b-grid">'
       + '<label class="b2b-sw"><input type="checkbox" id="b2bPortal' + id + '" ' + (s.portal_enabled ? 'checked' : '') + '> Accès au portail autorisé</label>'
       + '<label class="b2b-sw"><input type="checkbox" id="b2bOrder' + id + '" ' + (s.can_order ? 'checked' : '') + '> Peut passer commande</label>'
       + '<label class="b2b-sw"><input type="checkbox" id="b2bPrices' + id + '" ' + (s.show_prices ? 'checked' : '') + '> Voit les prix</label>'
       + '<label class="b2b-sw"><input type="checkbox" id="b2bFinance' + id + '" ' + (s.show_finance ? 'checked' : '') + '> Voit sa situation financière (factures, BL, solde)</label>'
       + '<label class="b2b-sw" title="Réglage général : Paramètres > Paiement en ligne"><input type="checkbox" id="b2bPay' + id + '" ' + (s.online_payment ? 'checked' : '') + '> Peut payer ses factures en ligne (carte)</label>'
       + '</div><div class="b2b-grid" style="margin-top:10px">'
       + '<div><label class="b2b-lbl">Validation de ses commandes</label><select class="az-input az-select" id="b2bValid' + id + '">'
       + '<option value="inherit"' + (s.validation_mode === 'inherit' ? ' selected' : '') + '>Selon le réglage général (' + (st.global.auto_validate ? 'automatique' : 'manuelle') + ')</option>'
       + '<option value="manual"' + (s.validation_mode === 'manual' ? ' selected' : '') + '>Toujours validée par un vendeur</option>'
       + '<option value="auto"' + (s.validation_mode === 'auto' ? ' selected' : '') + '>Validation automatique</option></select></div>'
       + '<div><label class="b2b-lbl">Réception de ses commandes</label><select class="az-input az-select" id="b2bFulfil' + id + '">'
       + '<option value="both"' + (s.fulfillment === 'both' ? ' selected' : '') + '>Livraison ou retrait sur place (au choix)</option>'
       + '<option value="delivery"' + (s.fulfillment === 'delivery' ? ' selected' : '') + '>Livraison uniquement</option>'
       + '<option value="pickup"' + (s.fulfillment === 'pickup' ? ' selected' : '') + '>Retrait sur place uniquement</option></select></div>'
       + '<div style="grid-column:1/-1"><label class="b2b-lbl">Note interne (invisible pour le client)</label><textarea class="az-input" id="b2bNote' + id + '" rows="2" maxlength="1000">' + b2bEsc(s.note || '') + '</textarea></div>'
       + '</div><div style="margin-top:10px"><button type="button" class="b2b-btn primary" id="b2bSaveBtn' + id + '" onclick="b2bSave(' + id + ')"><i class="fas fa-save"></i> Enregistrer ces réglages</button><span class="b2b-msg" id="b2bMsg' + id + '"></span></div>'
       + '<div class="u-sub" style="margin-top:8px;color:#64748B">Ces réglages s’enregistrent tout seuls dès que vous les changez (ils ne dépendent pas du bouton « Modifier le client »). Le groupe de remise se règle dans l’onglet « Finances ».</div></div>';

    box.innerHTML = h;

    // Enregistrement automatique : ces réglages ne font PAS partie du bouton « Modifier le client » de la fiche.
    ['b2bPortal', 'b2bOrder', 'b2bPrices', 'b2bFinance', 'b2bValid', 'b2bFulfil', 'b2bNote'].forEach(function (k) {
        var el = document.getElementById(k + id);
        if (el) el.addEventListener('change', function () { b2bSave(id); });
    });
}

function b2bMsg(id, text, ok) {
    var m = document.getElementById('b2bMsg' + id);
    if (!m) return;
    m.style.color = ok ? '#16A34A' : '#DC2626';
    m.textContent = text;
    if (ok) setTimeout(function () { if (m.textContent === text) m.textContent = ''; }, 2500);
}

function b2bToggleAdd(id) { b2bAddOpen[id] = !b2bAddOpen[id]; b2bRender(id, b2bState[id]); }
function b2bHideTemp(id) { delete b2bTemp[id]; b2bRender(id, b2bState[id]); }
function b2bCopy(id) {
    var el = document.getElementById('b2bPw' + id); if (!el) return;
    try { navigator.clipboard.writeText(el.textContent); } catch (e) {
        var r = document.createRange(); r.selectNodeContents(el); var sel = window.getSelection(); sel.removeAllRanges(); sel.addRange(r); document.execCommand('copy');
    }
}

function b2bCreate(id) {
    var btn = document.getElementById('b2bCreateBtn' + id), err = document.getElementById('b2bAddErr' + id);
    err.textContent = ''; btn.disabled = true;
    b2bCall(id, 'POST', '/users', {
        name:  document.getElementById('b2bName' + id).value,
        email: document.getElementById('b2bEmail' + id).value,
        username: document.getElementById('b2bUser' + id).value,
        phone: document.getElementById('b2bPhone' + id).value
    }, function (st, e) {
        btn.disabled = false;
        if (e) { err.textContent = e; return; }
        b2bTemp[id] = { email: st.temp_for, username: st.temp_username, password: st.temp_password };
        b2bAddOpen[id] = false;
        b2bRender(id, st);
    });
}

function b2bReset(id, uid) {
    if (!confirm('Réinitialiser le mot de passe de cet utilisateur ? L’ancien mot de passe ne fonctionnera plus.')) return;
    b2bCall(id, 'POST', '/users/' + uid + '/reset-password', null, function (st, e) {
        if (e) { alert(e); return; }
        b2bTemp[id] = { email: st.temp_for, username: st.temp_username, password: st.temp_password };
        b2bRender(id, st);
    });
}

function b2bStatus(id, uid, status) {
    b2bCall(id, 'POST', '/users/' + uid + '/status/' + status, null, function (st, e) {
        if (e) { alert(e); return; }
        b2bRender(id, st);
    });
}

function b2bDelete(id, uid) {
    if (!confirm('Supprimer définitivement cet accès ?')) return;
    b2bCall(id, 'DELETE', '/users/' + uid, null, function (st, e) {
        if (e) { alert(e); return; }
        b2bRender(id, st);
    });
}

function b2bSave(id) {
    var btn = document.getElementById('b2bSaveBtn' + id); btn.disabled = true;
    b2bCall(id, 'POST', '/settings', {
        portal_enabled:  document.getElementById('b2bPortal' + id).checked ? 1 : 0,
        can_order:       document.getElementById('b2bOrder' + id).checked ? 1 : 0,
        show_prices:     document.getElementById('b2bPrices' + id).checked ? 1 : 0,
        show_finance:    document.getElementById('b2bFinance' + id).checked ? 1 : 0,
        online_payment:  document.getElementById('b2bPay' + id).checked ? 1 : 0,
        fulfillment:     document.getElementById('b2bFulfil' + id).value,
        validation_mode: document.getElementById('b2bValid' + id).value,
        note:            document.getElementById('b2bNote' + id).value
    }, function (st, e) {
        if (e) { btn.disabled = false; b2bMsg(id, e, false); return; }
        b2bRender(id, st);
        b2bMsg(id, '✔ Enregistré', true);
    });
}

// Entrée dans un champ de l'onglet B2B : ne jamais envoyer le formulaire de la fiche
document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Enter' && ev.target && ev.target.closest && ev.target.closest('.b2b-wrap') && ev.target.tagName !== 'TEXTAREA') {
        ev.preventDefault();
    }
}, true);

function toggleEdit(id) {
    var fields  = document.querySelectorAll('.ef-' + id);
    var btn     = document.getElementById('lockBtn' + id);
    var saveBtn = document.getElementById('saveBtn' + id);
    var isEditing = editState[id] || false;

    if (!isEditing) {
        fields.forEach(function(el) { el.removeAttribute('disabled'); });
        btn.innerHTML = '<i class="fas fa-times"></i> Annuler';
        btn.classList.add('editing');
        if (saveBtn) saveBtn.style.display = 'flex';
        editState[id] = true;
    } else {
        // reload to restore original values
        location.reload();
    }
}

function toggleStatusPill(id) {
    var cb = document.getElementById('blockedSwitch' + id);
    var label = document.getElementById('blockedLabel' + id);
    var pill = document.getElementById('statusPill' + id);
    if (cb.checked) {
        label.innerText = 'Client Bloqué 🚫';
        pill.classList.remove('active');
        pill.classList.add('blocked');
    } else {
        label.innerText = 'Client Actif ✅';
        pill.classList.remove('blocked');
        pill.classList.add('active');
    }
}
</script>

  @include('partials.customer_import')
</body>
</html>