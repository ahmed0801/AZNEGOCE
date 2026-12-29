{{-- Correction d'un bon de livraison non facturé (quantités / prix). Appel : azBlCorrect(idDuBL). Aucune dépendance Bootstrap. --}}
<style>
#azBlc{position:fixed;inset:0;z-index:20000;display:none;background:rgba(15,23,42,.55);align-items:center;justify-content:center;padding:16px}
#azBlc.on{display:flex}
#azBlc .bc-box{background:#fff;border-radius:16px;width:min(980px,100%);max-height:92vh;display:flex;flex-direction:column;box-shadow:0 20px 60px rgba(0,0,0,.3);font-family:inherit}
#azBlc .bc-h{padding:18px 22px;border-bottom:1px solid #e5e7eb;display:flex;justify-content:space-between;gap:12px}
#azBlc .bc-h h4{margin:0;font-size:1.15rem;font-weight:700}
#azBlc .bc-h small{color:#64748b}
#azBlc .bc-x{background:none;border:0;font-size:1.6rem;line-height:1;cursor:pointer;color:#64748b}
#azBlc .bc-b{padding:16px 22px;overflow:auto}
#azBlc .bc-f{padding:14px 22px;border-top:1px solid #e5e7eb;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
#azBlc table{width:100%;border-collapse:collapse;font-size:.92rem}
#azBlc th{font-size:.75rem;color:#64748b;font-weight:600;text-align:right;padding:6px 8px;border-bottom:1px solid #e5e7eb}
#azBlc th:first-child,#azBlc td:first-child{text-align:left}
#azBlc td{padding:6px 8px;border-bottom:1px solid #f1f5f9;text-align:right;vertical-align:middle}
#azBlc input.bc-i{width:92px;text-align:right;border:1px solid #cbd5e1;border-radius:8px;padding:5px 8px}
#azBlc input.bc-i.chg{border-color:#f59e0b;background:#fffbeb}
#azBlc .bc-note{background:#eff6ff;color:#1e3a8a;border-radius:10px;padding:10px 12px;font-size:.85rem;margin-bottom:12px}
#azBlc .bc-err{background:#fef2f2;color:#991b1b;border-radius:10px;padding:10px 12px;font-size:.88rem;margin-bottom:12px}
#azBlc .bc-warn{background:#fffbeb;color:#92400e;border-radius:10px;padding:10px 12px;font-size:.85rem;margin-top:10px}
#azBlc .bc-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:600;cursor:pointer}
#azBlc .bc-ok{background:#1d4ed8;color:#fff}
#azBlc .bc-ok[disabled]{opacity:.5;cursor:not-allowed}
#azBlc .bc-no{background:#f1f5f9;color:#334155}
#azBlc .bc-tot{font-size:.95rem}
#azBlc .bc-hist{font-size:.8rem;color:#64748b;margin-top:10px}
</style>
<div id="azBlc" role="dialog" aria-modal="true" aria-labelledby="azBlcT">
  <div class="bc-box">
    <div class="bc-h"><div><h4 id="azBlcT">Corriger le bon de livraison</h4><small id="azBlcSub"></small></div><button type="button" class="bc-x" id="azBlcX" aria-label="Fermer">&times;</button></div>
    <div class="bc-b" id="azBlcBody">Chargement…</div>
    <div class="bc-f"><div class="bc-tot" id="azBlcTot"></div><div><button type="button" class="bc-btn bc-no" id="azBlcNo">Annuler</button> <button type="button" class="bc-btn bc-ok" id="azBlcOk" disabled>Enregistrer la correction</button></div></div>
  </div>
</div>
<script>
(function () {
  var URL_SHOW = @json(route('delivery_notes.correct.show', ['id' => '__ID__']));
  var URL_SAVE = @json(route('delivery_notes.correct.save', ['id' => '__ID__']));
  var CSRF = @json(csrf_token());
  var $ = function (id) { return document.getElementById(id); };
  var box = $('azBlc'), cur = null;
  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
  function fmt(n) { return (Math.round(n * 100) / 100).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); }
  function num(v) { var x = parseFloat(String(v).replace(',', '.')); return isNaN(x) ? 0 : x; }
  function close() { box.classList.remove('on'); cur = null; }
  $('azBlcX').onclick = close; $('azBlcNo').onclick = close;
  box.addEventListener('mousedown', function (e) { if (e.target === box) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && cur) close(); });

  function rows() { return Array.prototype.slice.call(document.querySelectorAll('#azBlc tr[data-id]')); }
  function recalc() {
    if (!cur) return;
    var ht = 0, changed = 0, warn = [];
    rows().forEach(function (tr) {
      var q = num(tr.querySelector('.q').value), p = num(tr.querySelector('.p').value), r = num(tr.querySelector('.r').value);
      var oq = +tr.dataset.oq, op = +tr.dataset.op, or_ = +tr.dataset.or;
      var line = q * p * (1 - r / 100); ht += line;
      tr.querySelector('.t').textContent = fmt(line);
      var cq = Math.abs(q - oq) > 0.0005, cp = Math.abs(p - op) > 0.00005 || Math.abs(r - or_) > 0.005;
      tr.querySelector('.q').classList.toggle('chg', cq); tr.querySelector('.p').classList.toggle('chg', cp); tr.querySelector('.r').classList.toggle('chg', cp);
      if (cq || cp) changed++;
      var st = tr.dataset.stock; if (cq && q > oq && st !== '' && (q - oq) > +st + 0.0005) warn.push(tr.dataset.code + ' : stock ' + st);
    });
    var ttc = ht * (1 + cur.tva_rate / 100);
    $('azBlcTot').innerHTML = 'Total HT <b>' + fmt(ht) + ' €</b> · TTC <b>' + fmt(ttc) + ' €</b> <span style="color:#64748b">(avant : ' + fmt(cur.total_ttc) + ' €)</span>';
    $('azBlcOk').disabled = !changed || !!cur.blocked;
    var w = $('azBlcWarn'); if (w) { w.style.display = warn.length ? 'block' : 'none'; w.textContent = warn.length ? 'Stock insuffisant dans le magasin de sortie pour : ' + warn.join(', ') + '. Vous pourrez forcer (le stock deviendra négatif).' : ''; }
  }

  function render(d) {
    cur = d;
    $('azBlcSub').textContent = d.numdoc + ' · ' + (d.customer || '') + (d.order ? ' · commande ' + d.order : '');
    if (d.blocked) { $('azBlcBody').innerHTML = '<div class="bc-err">' + esc(d.blocked) + '</div>'; $('azBlcTot').textContent = ''; $('azBlcOk').disabled = true; return; }
    var h = '<div class="bc-note">Corrigez les <b>quantités</b> et les <b>prix</b>. Seront mis à jour : ce BL, le <b>stock</b> du magasin « ' + esc(d.store) + ' »' + (d.order ? ', la <b>commande vente ' + esc(d.order) + '</b>' : '') + ' et la commande du <b>portail</b> si elle existe.</div>';
    h += '<div id="azBlcErr"></div><table><thead><tr><th>Article</th><th>Qté livrée</th><th>Prix HT</th><th>Remise %</th><th>Total HT</th><th>Stock magasin</th></tr></thead><tbody>';
    d.lines.forEach(function (l) {
      h += '<tr data-id="' + l.id + '" data-code="' + esc(l.code) + '" data-oq="' + l.qty + '" data-op="' + l.unit_price_ht + '" data-or="' + l.remise + '" data-stock="' + (l.stock == null ? '' : l.stock) + '">' +
        '<td><b>' + esc(l.code) + '</b>' + (l.order ? ' <span style="background:#e0e7ff;color:#3730a3;border-radius:999px;padding:0 .45rem;font-size:.72rem">' + esc(l.order) + '</span>' : '') + '<br><span style="color:#64748b;font-size:.8rem">' + esc(l.name) + '</span></td>' +
        '<td><input class="bc-i q" type="number" step="any" min="0" value="' + l.qty + '"></td>' +
        '<td><input class="bc-i p" type="number" step="any" min="0" value="' + l.unit_price_ht + '"></td>' +
        '<td><input class="bc-i r" type="number" step="any" min="0" max="100" value="' + l.remise + '" style="width:70px"></td>' +
        '<td class="t"></td><td style="color:#64748b">' + (l.stock == null ? '—' : l.stock) + '</td></tr>';
    });
    h += '</tbody></table><div class="bc-warn" id="azBlcWarn" style="display:none"></div>';
    h += '<div style="margin-top:12px"><input id="azBlcReason" type="text" maxlength="255" class="bc-i" style="width:100%;text-align:left" placeholder="Motif de la correction (facultatif)"></div>';
    if (d.history && d.history.length) h += '<div class="bc-hist"><b>Corrections précédentes :</b> ' + d.history.map(function (x) { return esc(x.at) + ' ' + esc(x.who || '') + ' (' + fmt(x.old) + ' → ' + fmt(x.new) + ' € TTC)'; }).join(' · ') + '</div>';
    $('azBlcBody').innerHTML = h;
    rows().forEach(function (tr) { ['.q', '.p', '.r'].forEach(function (s) { tr.querySelector(s).addEventListener('input', recalc); }); });
    recalc();
  }

  function send(force) {
    var btn = $('azBlcOk'); btn.disabled = true; btn.textContent = 'Enregistrement…';
    var lines = rows().map(function (tr) { return {id: +tr.dataset.id, qty: num(tr.querySelector('.q').value), unit_price_ht: num(tr.querySelector('.p').value), remise: num(tr.querySelector('.r').value)}; });
    fetch(URL_SAVE.replace('__ID__', cur.id), {method: 'POST', credentials: 'same-origin',
      headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF, 'X-Requested-With': 'XMLHttpRequest'},
      body: JSON.stringify({lines: lines, reason: ($('azBlcReason') || {}).value || '', force: force ? 1 : 0})
    }).then(function (r) { return r.json().catch(function () { return {ok: false, message: 'Réponse invalide du serveur.'}; }); }).then(function (j) {
      btn.textContent = 'Enregistrer la correction';
      if (j && j.ok) { close(); location.reload(); return; }
      if (j && j.stock && !force && window.confirm((j.message || 'Stock insuffisant.') + '\n\nCorriger quand même ? Le stock deviendra négatif.')) return send(true);
      btn.disabled = false;
      var e = $('azBlcErr'); if (e) e.innerHTML = '<div class="bc-err">' + esc((j && (j.message || (j.errors && Object.values(j.errors)[0][0]))) || 'Erreur inconnue.') + '</div>';
    }).catch(function () { btn.textContent = 'Enregistrer la correction'; btn.disabled = false; var e = $('azBlcErr'); if (e) e.innerHTML = '<div class="bc-err">Connexion impossible. Réessayez.</div>'; });
  }
  $('azBlcOk').onclick = function () { if (cur && !cur.blocked) send(false); };

  window.azBlCorrect = function (id) {
    cur = null; $('azBlcBody').textContent = 'Chargement…'; $('azBlcTot').textContent = ''; $('azBlcOk').disabled = true; $('azBlcSub').textContent = '';
    box.classList.add('on');
    fetch(URL_SHOW.replace('__ID__', id), {credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { return r.json().then(function (j) { return {s: r.status, j: j}; }); })
      .then(function (x) { if (!x.j.ok) { $('azBlcBody').innerHTML = '<div class="bc-err">' + esc(x.j.message || 'Erreur') + '</div>'; return; } x.j.id = id; render(x.j); })
      .catch(function () { $('azBlcBody').innerHTML = '<div class="bc-err">Impossible de charger le BL.</div>'; });
    return false;
  };
})();
</script>
