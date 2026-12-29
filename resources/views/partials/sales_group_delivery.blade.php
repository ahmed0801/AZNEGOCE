{{-- Regroupement de commandes vente (même client) dans UN bon de livraison. À inclure dans sales/list.blade.php. Aucune dépendance Bootstrap. --}}
<style>
.azg-chk{display:inline-flex;align-items:center;margin-right:.55rem;vertical-align:middle}
.azg-chk input{width:18px;height:18px;cursor:pointer;accent-color:#1d4ed8}
.azg-chk input:disabled{cursor:not-allowed;opacity:.35}
.azv-card.azg-sel{box-shadow:0 0 0 2px #1d4ed8 inset;background:#f5f9ff}
#azgBar{position:fixed;left:50%;bottom:18px;transform:translateX(-50%);z-index:19000;display:none;align-items:center;gap:14px;background:#0f172a;color:#fff;border-radius:14px;padding:10px 14px 10px 18px;box-shadow:0 12px 36px rgba(0,0,0,.35);font-size:.92rem;max-width:calc(100vw - 24px)}
#azgBar.on{display:flex}
#azgBar b{font-weight:700}
#azgBar .azg-hint{color:#fbbf24;font-size:.82rem}
#azgBar button{border:0;border-radius:10px;padding:8px 14px;font-weight:600;cursor:pointer}
#azgBar .azg-go{background:#2563eb;color:#fff}
#azgBar .azg-go[disabled]{opacity:.45;cursor:not-allowed}
#azgBar .azg-clr{background:transparent;color:#cbd5e1}
#azgM{position:fixed;inset:0;z-index:20000;display:none;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px}
#azgM.on{display:flex}
#azgM .g-box{background:#fff;border-radius:16px;width:min(1020px,100%);max-height:92vh;display:flex;flex-direction:column;box-shadow:0 20px 60px rgba(0,0,0,.3)}
#azgM .g-h{padding:16px 22px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;gap:12px}
#azgM .g-h h4{margin:0;font-size:1.12rem;font-weight:700}
#azgM .g-h small{color:#64748b}
#azgM .g-x{background:none;border:0;font-size:1.6rem;line-height:1;cursor:pointer;color:#64748b}
#azgM .g-b{padding:14px 22px;overflow:auto}
#azgM .g-f{padding:12px 22px;border-top:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
#azgM .g-ord{border:1px solid #e2e8f0;border-radius:12px;margin-bottom:10px;overflow:hidden}
#azgM .g-ord>div{background:#f8fafc;padding:7px 12px;font-weight:700;display:flex;justify-content:space-between}
#azgM table{width:100%;border-collapse:collapse;font-size:.88rem}
#azgM th{font-size:.72rem;color:#64748b;font-weight:600;text-align:right;padding:5px 8px;border-bottom:1px solid #e5e7eb}
#azgM th:first-child,#azgM td:first-child{text-align:left}
#azgM td{padding:5px 8px;border-bottom:1px solid #f1f5f9;text-align:right}
#azgM input.g-q{width:76px;text-align:right;border:1px solid #cbd5e1;border-radius:8px;padding:4px 7px}
#azgM .g-note{background:#eff6ff;color:#1e3a8a;border-radius:10px;padding:9px 12px;font-size:.84rem;margin-bottom:10px}
#azgM .g-err{background:#fef2f2;color:#991b1b;border-radius:10px;padding:9px 12px;font-size:.88rem;margin-bottom:10px}
#azgM .g-warn{background:#fffbeb;color:#92400e;border-radius:10px;padding:9px 12px;font-size:.84rem;margin-bottom:10px}
#azgM .g-bad{color:#b91c1c;font-weight:700}
#azgM .g-ok{color:#15803d;font-weight:600}
#azgM .g-modes{display:flex;gap:10px;flex-wrap:wrap;margin:10px 0}
#azgM .g-mode{flex:1 1 260px;border:2px solid #e2e8f0;border-radius:12px;padding:10px 12px;cursor:pointer;display:block}
#azgM .g-mode.on{border-color:#2563eb;background:#f5f9ff}
#azgM .g-mode.off{opacity:.45;cursor:not-allowed}
#azgM .g-mode span{display:block;color:#64748b;font-size:.82rem;margin-top:2px}
#azgM select{border:1px solid #cbd5e1;border-radius:8px;padding:5px 8px}
#azgM .g-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:600;cursor:pointer}
#azgM .g-go{background:#1d4ed8;color:#fff}
#azgM .g-go[disabled]{opacity:.5;cursor:not-allowed}
#azgM .g-no{background:#f1f5f9;color:#334155}
</style>
<div id="azgBar"><span id="azgTxt"></span><button type="button" class="azg-go" id="azgGo" disabled><i class="fas fa-layer-group"></i> Regrouper en un BL</button><button type="button" class="azg-clr" id="azgClr">Tout décocher</button></div>
<div id="azgM" role="dialog" aria-modal="true">
  <div class="g-box">
    <div class="g-h"><div><h4>Regrouper en un seul bon de livraison</h4><small id="azgSub"></small></div><button type="button" class="g-x" id="azgX" aria-label="Fermer">&times;</button></div>
    <div class="g-b" id="azgBody">Chargement…</div>
    <div class="g-f"><div id="azgTot" style="font-size:.92rem"></div><div><button type="button" class="g-btn g-no" id="azgNo">Annuler</button> <button type="button" class="g-btn g-go" id="azgOk" disabled><i class="fas fa-truck"></i> Générer le BL</button></div></div>
  </div>
</div>
<script>
(function () {
  var URL_PREVIEW = @json(route('sales.group.preview'));
  var URL_STORE = @json(route('sales.group.store'));
  var CSRF = @json(csrf_token());
  var $ = function (id) { return document.getElementById(id); };
  var sel = {};           // orderId => clé client
  var data = null, mode = 'bl';

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
  function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
  function fq(n) { return (Math.round(n * 1000) / 1000).toLocaleString('fr-FR', {maximumFractionDigits: 3}); }
  function num(v) { var x = parseFloat(String(v).replace(',', '.')); return isNaN(x) ? 0 : x; }

  /* ───── cases à cocher sur les cartes expédiables ───── */
  function custKey(card) {
    var c = card.querySelector('.azv-cust'), m = card.querySelector('.azv-info .azv-muted');
    return ((c ? c.textContent : '') + '|' + (m ? m.textContent : '')).replace(/\s+/g, ' ').trim().toLowerCase();
  }
  function ids() { return Object.keys(sel); }
  function refresh() {
    var n = ids().length, keys = {}; ids().forEach(function (k) { keys[sel[k]] = 1; });
    var k0 = Object.keys(keys)[0] || null, mixed = Object.keys(keys).length > 1;
    [].forEach.call(document.querySelectorAll('.azv-card'), function (card) {
      var cb = card.querySelector('.azg-chk input'); if (!cb) return;
      var id = card.id.replace('azv-card-', '');
      card.classList.toggle('azg-sel', !!sel[id]);
      cb.checked = !!sel[id];
      cb.disabled = !!(k0 && !sel[id] && custKey(card) !== k0);   // une fois un client choisi, les autres clients sont grisés
    });
    var bar = $('azgBar');
    bar.classList.toggle('on', n > 0);
    $('azgTxt').innerHTML = '<b>' + n + '</b> commande' + (n > 1 ? 's' : '') + ' sélectionnée' + (n > 1 ? 's' : '') + (n === 1 ? ' <span class="azg-hint">· cochez au moins une autre commande du même client</span>' : '') + (mixed ? ' <span class="azg-hint">· clients différents</span>' : '');
    $('azgGo').disabled = n < 2 || mixed;
  }
  function inject() {
    [].forEach.call(document.querySelectorAll('.azv-card'), function (card) {
      if (card.querySelector('.azg-chk')) return;
      if (!card.querySelector('[data-azv-validate]')) return;       // seulement les commandes encore expédiables
      var line = card.querySelector('.azv-line1'); if (!line) return;
      var id = card.id.replace('azv-card-', '');
      var l = document.createElement('label'); l.className = 'azg-chk'; l.title = 'Sélectionner pour regrouper dans un seul BL';
      l.innerHTML = '<input type="checkbox" aria-label="Sélectionner la commande">';
      line.insertBefore(l, line.firstChild);
      l.querySelector('input').addEventListener('change', function () { if (this.checked) sel[id] = custKey(card); else delete sel[id]; refresh(); });
    });
    refresh();
  }
  $('azgClr').onclick = function () { sel = {}; refresh(); };

  /* ───── fenêtre ───── */
  function open() { $('azgM').classList.add('on'); }
  function close() { $('azgM').classList.remove('on'); data = null; }
  $('azgX').onclick = close; $('azgNo').onclick = close;
  $('azgM').addEventListener('mousedown', function (e) { if (e.target === $('azgM')) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && $('azgM').classList.contains('on')) close(); });

  $('azgGo').onclick = function () {
    $('azgBody').textContent = 'Chargement…'; $('azgTot').textContent = ''; $('azgOk').disabled = true; $('azgSub').textContent = ''; open();
    var qs = ids().map(function (i) { return 'ids[]=' + encodeURIComponent(i); }).join('&');
    fetch(URL_PREVIEW + '?' + qs, {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { return r.json().catch(function () { return {ok: false, message: 'Réponse invalide du serveur.'}; }); })
      .then(function (j) { if (!j.ok) { $('azgBody').innerHTML = '<div class="g-err">' + esc(j.message || 'Erreur') + '</div>'; return; } render(j); })
      .catch(function () { $('azgBody').innerHTML = '<div class="g-err">Impossible de charger les commandes.</div>'; });
  };

  function storeId() { var s = $('azgStore'); return s ? +s.value : 0; }

  function render(j) {
    data = j; mode = j.customer.particulier ? 'bl_invoice' : 'bl';
    $('azgSub').textContent = j.customer.name + ' (' + j.customer.code + ') · ' + j.orders.length + ' commandes';
    var h = '<div class="g-note">Un seul BL sera créé pour toutes ces commandes. Chaque commande garde ses propres lignes, son reste à livrer et son suivi ; le portail du client est mis à jour.</div>';
    if (j.customer.blocked) h += '<div class="g-warn">Ce client est marqué « bloqué ».</div>';
    h += '<div style="margin-bottom:10px"><b>Magasin de sortie</b> <select id="azgStore">' + j.stores.map(function (s) { return '<option value="' + s.id + '"' + (s.id == j.store_id ? ' selected' : '') + '>' + esc(s.name) + '</option>'; }).join('') + '</select></div>';
    j.orders.forEach(function (o) {
      h += '<div class="g-ord"><div><span>' + esc(o.numdoc) + ' <span style="font-weight:400;color:#64748b">· ' + esc(o.date || '') + (o.state === 'partial' ? ' · reliquat' : '') + '</span></span><span class="g-sub" data-o="' + o.id + '"></span></div>';
      if (!o.lines.length) h += '<div style="font-weight:400;color:#64748b">Rien à expédier sur cette commande.</div>';
      else {
        h += '<table><thead><tr><th>Article</th><th>Reste</th><th>À expédier</th><th>Prix net HT</th><th>Total HT</th></tr></thead><tbody>';
        o.lines.forEach(function (l) {
          h += '<tr data-l="' + l.id + '" data-o="' + o.id + '" data-code="' + esc(l.code) + '" data-rem="' + l.remaining + '" data-net="' + l.net_ht + '"><td><b>' + esc(l.code) + '</b> <span style="color:#64748b">' + esc(l.name) + '</span></td><td>' + fq(l.remaining) + '</td><td><input class="g-q" type="number" min="0" max="' + l.remaining + '" step="any" value="' + l.remaining + '"></td><td>' + fmt(l.net_ht) + '</td><td class="t"></td></tr>';
        });
        h += '</tbody></table>';
      }
      h += '</div>';
    });
    h += '<div style="margin-top:12px"><b>Stock du magasin choisi</b> <span id="azgStockWarn"></span><table style="margin-top:4px"><thead><tr><th>Article</th><th>Total à sortir</th><th>Stock magasin</th><th>Après</th></tr></thead><tbody id="azgNeeds"></tbody></table></div>';
    h += '<div class="g-modes"><label class="g-mode" data-m="bl"><input type="radio" name="azgMode" value="bl" style="display:none"><b><i class="fas fa-truck"></i> BL seul</b><span>Le stock sort maintenant. Vous facturez plus tard.' + (j.customer.particulier ? ' (indisponible pour un particulier)' : '') + '</span></label>' +
         '<label class="g-mode" data-m="bl_invoice"><input type="radio" name="azgMode" value="bl_invoice" style="display:none"><b><i class="fas fa-file-invoice-dollar"></i> BL + facture</b><span>Le BL est facturé tout de suite ; le solde du client augmente du total TTC.</span></label></div>';
    h += '<div id="azgErr"></div>';
    $('azgBody').innerHTML = h;
    [].forEach.call(document.querySelectorAll('#azgM .g-mode'), function (el) {
      el.classList.toggle('off', el.getAttribute('data-m') === 'bl' && j.customer.particulier);
      el.onclick = function () { if (el.classList.contains('off')) return; mode = el.getAttribute('data-m'); recalc(); };
    });
    [].forEach.call(document.querySelectorAll('#azgM .g-q'), function (i) { i.addEventListener('input', recalc); });
    $('azgStore').addEventListener('change', recalc);
    recalc();
  }

  function recalc() {
    if (!data) return;
    var tot = {}, ht = 0, perOrder = {}, cnt = 0;
    [].forEach.call(document.querySelectorAll('#azgM tr[data-l]'), function (tr) {
      var rem = +tr.getAttribute('data-rem'), q = Math.max(0, Math.min(rem, num(tr.querySelector('.g-q').value)));
      var net = +tr.getAttribute('data-net'), code = tr.getAttribute('data-code'), o = tr.getAttribute('data-o');
      tr.querySelector('.t').textContent = fmt(q * net);
      ht += q * net; cnt += q; tot[code] = (tot[code] || 0) + q; perOrder[o] = (perOrder[o] || 0) + q * net;
    });
    [].forEach.call(document.querySelectorAll('#azgM .g-sub'), function (s) { s.textContent = fmt((perOrder[s.getAttribute('data-o')] || 0) * (1 + data.tva_rate / 100)) + ' € TTC'; });
    var sid = storeId(), bad = 0, rows = '';
    data.needs.forEach(function (n) {
      var q = tot[n.code] || 0; if (q <= 0) return;
      var have = (n.stock && n.stock[sid] != null) ? +n.stock[sid] : 0, after = have - q;
      if (after < -0.0005) bad++;
      rows += '<tr><td><b>' + esc(n.code) + '</b> <span style="color:#64748b">' + esc(n.name) + '</span></td><td>' + fq(q) + '</td><td>' + fq(have) + '</td><td class="' + (after < -0.0005 ? 'g-bad' : 'g-ok') + '">' + fq(after) + '</td></tr>';
    });
    $('azgNeeds').innerHTML = rows || '<tr><td colspan="4" style="color:#64748b">Aucune quantité à expédier.</td></tr>';
    $('azgStockWarn').innerHTML = bad ? '<span class="g-bad">· ' + bad + ' article(s) en stock insuffisant dans ce magasin (le stock deviendrait négatif)</span>' : '';
    [].forEach.call(document.querySelectorAll('#azgM .g-mode'), function (el) { el.classList.toggle('on', el.getAttribute('data-m') === mode); });
    var ttc = ht * (1 + data.tva_rate / 100);
    $('azgTot').innerHTML = '<b>' + fq(cnt) + '</b> pièce(s) · Total HT <b>' + fmt(ht) + ' €</b> · TTC <b>' + fmt(ttc) + ' €</b>' + (data.next_bl ? ' · BL <b>' + esc(data.next_bl) + '</b>' : '');
    $('azgOk').disabled = cnt <= 0;
  }

  $('azgOk').onclick = function () {
    if (!data) return;
    var b = $('azgOk'); b.disabled = true; b.innerHTML = 'Création…';
    var qty = {};
    [].forEach.call(document.querySelectorAll('#azgM tr[data-l]'), function (tr) { qty[tr.getAttribute('data-l')] = Math.max(0, Math.min(+tr.getAttribute('data-rem'), num(tr.querySelector('.g-q').value))); });
    fetch(URL_STORE, {method: 'POST', credentials: 'same-origin',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest'},
      body: JSON.stringify({ids: ids().map(Number), mode: mode, store_id: storeId(), qty: qty})
    }).then(function (r) { return r.json().catch(function () { return {ok: false, message: 'Réponse invalide du serveur.'}; }); }).then(function (j) {
      b.innerHTML = '<i class="fas fa-truck"></i> Générer le BL';
      if (j && j.ok) {
        sel = {}; data = null;
        $('azgBody').innerHTML = '<div class="g-ok" style="font-size:1.05rem;padding:8px 0"><i class="fas fa-check-circle"></i> ' + esc(j.message) + '</div>' +
          '<p><a href="' + esc(j.bl.print) + '" target="_blank">Imprimer le BL ' + esc(j.bl.numdoc) + '</a>' + (j.invoice ? ' &nbsp;·&nbsp; <a href="' + esc(j.invoice.print) + '" target="_blank">Imprimer la facture ' + esc(j.invoice.numdoc) + '</a>' : '') + '</p>';
        $('azgTot').textContent = ''; $('azgNo').style.display = 'none';
        b.disabled = false; b.innerHTML = 'Fermer'; b.onclick = function () { location.reload(); };
        $('azgX').onclick = function () { location.reload(); };
        return;
      }
      b.disabled = false;
      var e = $('azgErr'); if (e) e.innerHTML = '<div class="g-err">' + esc((j && (j.message || (j.errors && Object.values(j.errors)[0][0]))) || 'Erreur inconnue.') + '</div>';
    }).catch(function () { b.innerHTML = '<i class="fas fa-truck"></i> Générer le BL'; b.disabled = false; var e = $('azgErr'); if (e) e.innerHTML = '<div class="g-err">Connexion impossible. Réessayez.</div>'; });
  };

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', inject); else inject();
})();
</script>
