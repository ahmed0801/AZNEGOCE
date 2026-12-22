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
    .azv-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:9px}
    .azv-chip{display:inline-flex;align-items:center;gap:5px;font-size:.74rem;font-weight:600;padding:3px 10px;border-radius:999px;line-height:1.5;white-space:nowrap}
    .azv-gray{background:#eef1f5;color:#475569}.azv-dark{background:#1e293b;color:#fff}.azv-green{background:#dcfce7;color:#166534}
    .azv-amber{background:#fef3c7;color:#92400e}.azv-blue{background:#dbeafe;color:#1e40af}.azv-outline{background:#fff;color:#475569;border:1px solid #e2e8f0}
    .azv-bls{display:flex;gap:8px;flex-wrap:wrap;margin-top:10px}
    .azv-bl{display:inline-flex;align-items:center;gap:6px;background:#f8fafc;border:1px solid #e2e8f0;color:#475569}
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

    /* ───────── en plus pour factures / BL ───────── */
    .azv-accent-wrap{display:flex;flex-direction:column;align-items:flex-end;gap:10px}
    .azv-total{text-align:right;line-height:1.1}.azv-total b{display:block;font-size:1.28rem;color:#0f172a;font-weight:800;white-space:nowrap}.azv-total small{color:#64748b;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.4px}
    .azv-red{background:#fee2e2;color:#991b1b}
    .azv-cash{background:#16a34a;color:#fff!important;box-shadow:0 2px 8px rgba(22,163,74,.3)}.azv-cash:hover{background:#12873e}
    .azv-bar{display:flex;flex-wrap:wrap;gap:10px;align-items:stretch;margin:4px 0 12px}
    .azv-bar .azv-kpi{min-width:150px;flex:1 1 150px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.04)}
    .azv-bar .azv-kpi b{font-size:1.15rem}.azv-bar .azv-kpi.warn b{color:#b45309}.azv-bar .azv-kpi.bad b{color:#dc2626}.azv-bar .azv-kpi.ok b{color:#15803d}
    .azv-quick{display:flex;gap:8px;flex-wrap:wrap;margin:0 0 12px}
    .azv-q-a{display:inline-flex;align-items:center;gap:7px;padding:7px 14px;border-radius:999px;border:1px solid #dbe2ea;background:#fff;color:#334155!important;font-weight:600;font-size:.84rem;text-decoration:none!important}
    .azv-q-a:hover{background:#f1f5f9}.azv-q-a.on{background:#1572e8;border-color:#1572e8;color:#fff!important}
    .azv-q-a em{font-style:normal;background:rgba(15,23,42,.08);border-radius:999px;padding:0 8px;font-size:.74rem}.azv-q-a.on em{background:rgba(255,255,255,.25)}
    .azv-veh{display:inline-flex;align-items:center;gap:5px;font-weight:700;letter-spacing:.3px;background:#f1f5f9;border:1px solid #cbd5e1;color:#0f172a;border-radius:999px;padding:2px 10px;font-size:.74rem}
    .azv-veh i{color:#475569}.azv-red-t{color:#dc2626}.azv-veh-m{font-weight:500;color:#475569;letter-spacing:0}
    .azv-date{display:inline-flex;align-items:center;gap:6px;color:#64748b;font-size:.85rem}
    .azv-time{display:inline-flex;align-items:center;gap:4px;background:#eef2ff;color:#3730a3;border-radius:999px;padding:0 8px;font-size:.74rem;font-weight:600}
    .azv-bl{padding:2px 9px;border-radius:999px;font-size:.74rem}
    .azv-late{background:#fee2e2;color:#991b1b;font-weight:700}
    .azv-pay-amt{width:100%;font-size:1.7rem;font-weight:800;text-align:right;border:2px solid #cbd5e1;border-radius:14px;padding:10px 16px;color:#0f172a}
    .azv-pay-amt:focus{outline:none;border-color:#16a34a;box-shadow:0 0 0 4px rgba(22,163,74,.15)}
    .azv-fld{margin-bottom:14px}.azv-fld>label{display:block;font-size:.74rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:#475569;margin-bottom:6px}
    .azv-fld input[type=text],.azv-fld input[type=date],.azv-fld textarea{width:100%;border:1px solid #cbd5e1;border-radius:10px;padding:8px 12px;font-size:.92rem}
    .azv-fld input:focus,.azv-fld textarea:focus{outline:none;border-color:#1572e8;box-shadow:0 0 0 3px rgba(21,114,232,.15)}
    .azv-modes2{display:flex;gap:8px;flex-wrap:wrap}
    .azv-mchip{position:relative}.azv-mchip input{position:absolute;opacity:0}
    .azv-mchip span{display:inline-flex;align-items:center;border:2px solid #e2e8f0;border-radius:12px;padding:9px 16px;font-weight:700;color:#334155;cursor:pointer;background:#fff;transition:border-color .12s,background .12s}
    .azv-mchip input:checked+span{border-color:#16a34a;background:#f0fdf4;color:#166534}.azv-mchip input:focus-visible+span{box-shadow:0 0 0 3px rgba(22,163,74,.25)}
    .azv-row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}@media(max-width:520px){.azv-row2{grid-template-columns:1fr}}
    .azv-rest{display:flex;justify-content:space-between;align-items:center;background:#f8fafc;border:1px solid #e8edf3;border-radius:12px;padding:10px 14px;margin-bottom:14px;font-size:.88rem;color:#475569}.azv-rest b{color:#0f172a;font-size:1rem}
    .azv-confirm-ic{width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin:4px auto 10px}
    .azv-text-c{text-align:center}
    .azv-pager{display:flex;justify-content:center;margin:10px 0}
    @media(max-width:768px){.azv-accent-wrap{align-items:stretch;width:100%}.azv-total{text-align:left}}
    </style>

<script>
/* ───────── socle commun (factures de vente / bons de livraison) : menus, fenêtres, confirmation, toast ───────── */
window.AZVC = (function () {
  'use strict';
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); }
  function csrf() { var m = document.querySelector('meta[name="csrf-token"]'); return m ? m.getAttribute('content') : ((window.AZV_CFG && window.AZV_CFG.csrf) || ''); }
  function toast(msg, err) {
    var t = document.createElement('div'); t.className = 'azv-toast' + (err ? ' err' : '');
    t.innerHTML = '<i class="fas ' + (err ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i><span>' + esc(msg) + '</span>';
    document.body.appendChild(t); setTimeout(function () { if (t.parentNode) t.parentNode.removeChild(t); }, 4200);
  }
  function closeDD() { var o = document.querySelectorAll('.azv-dd.open'); for (var i = 0; i < o.length; i++) o[i].classList.remove('open'); }
  function modal(cls) {
    var ov = document.createElement('div'); ov.className = 'azv-ov';
    var box = document.createElement('div'); box.className = 'azv-modal ' + (cls || '');
    ov.appendChild(box); document.body.appendChild(ov); document.body.style.overflow = 'hidden';
    var m = {el: box, busy: false};
    function onKey(e) { if (e.key === 'Escape') m.close(); }
    m.close = function () { if (m.busy) return; document.removeEventListener('keydown', onKey); if (ov.parentNode) ov.parentNode.removeChild(ov); document.body.style.overflow = ''; };
    document.addEventListener('keydown', onKey);
    ov.addEventListener('mousedown', function (e) { if (e.target === ov) m.close(); });
    box.addEventListener('click', function (e) { if (e.target.closest('[data-azv-close]')) m.close(); });
    return m;
  }
  function postForm(action, method, fields) {
    var f = document.createElement('form'); f.method = 'POST'; f.action = action; f.style.display = 'none';
    function add(n, v) { var i = document.createElement('input'); i.type = 'hidden'; i.name = n; i.value = v; f.appendChild(i); }
    add('_token', csrf()); if (method && method !== 'POST') add('_method', method);
    for (var k in (fields || {})) add(k, fields[k]);
    document.body.appendChild(f); f.submit();
  }
  // confirmation avant une action qui modifie un document : <a data-azv-post="url" data-method="PUT" data-title="" data-text="" data-btn="" data-tone="red|green|blue" data-icon="fa-check">
  function confirmPost(a) {
    var tone = a.getAttribute('data-tone') || 'blue', icon = a.getAttribute('data-icon') || 'fa-question';
    var col = {red: ['#fee2e2', '#dc2626', 'azv-red-btn'], green: ['#dcfce7', '#16a34a', 'azv-green-btn'], blue: ['#dbeafe', '#1d4ed8', 'azv-primary']}[tone] || ['#dbeafe', '#1d4ed8', 'azv-primary'];
    var m = modal('azv-sm');
    m.el.innerHTML = '<div class="azv-mb azv-text-c" style="padding:26px 24px 10px"><div class="azv-confirm-ic" style="background:' + col[0] + ';color:' + col[1] + '"><i class="fas ' + esc(icon) + '"></i></div>' +
      '<div class="azv-mt" style="font-size:1.15rem">' + esc(a.getAttribute('data-title') || 'Confirmer ?') + '</div>' +
      (a.getAttribute('data-who') ? '<div class="azv-ms" style="font-weight:600;color:#0f172a;margin-top:6px">' + esc(a.getAttribute('data-who')) + '</div>' : '') +
      '<p class="azv-ms" style="margin-top:10px">' + esc(a.getAttribute('data-text') || '') + '</p></div>' +
      '<div class="azv-mf" style="justify-content:center"><button class="azv-btn azv-ghost" data-azv-close>Annuler</button><button class="azv-btn ' + col[2] + '" id="azvConfirmOk">' + esc(a.getAttribute('data-btn') || 'Confirmer') + '</button></div>';
    var ok = m.el.querySelector('#azvConfirmOk'); ok.focus();
    ok.addEventListener('click', function () { if (m.busy) return; m.busy = true; ok.disabled = true; ok.innerHTML = '<span class="azv-spin"></span> En cours…'; var fx = {}; try { fx = JSON.parse(a.getAttribute('data-fields') || '{}'); } catch (e) {} postForm(a.getAttribute('data-azv-post'), (a.getAttribute('data-method') || 'POST').toUpperCase(), fx); });
  }
  document.addEventListener('click', function (e) {
    var t = e.target, dd = t.closest('[data-azv-dd]');
    if (dd) { var p = dd.parentNode, was = p.classList.contains('open'); closeDD(); if (!was) p.classList.add('open'); e.preventDefault(); return; }
    closeDD();
    var c = t.closest('[data-azv-post]'); if (c) { e.preventDefault(); confirmPost(c); }
  });
  return {esc: esc, csrf: csrf, toast: toast, modal: modal, postForm: postForm};
})();
</script>
