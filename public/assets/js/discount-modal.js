/* Fiche article : remise obtenue par chaque groupe client pour cet article, avec le détail du calcul. Bouton « % » dans la liste des articles. */
(function () {
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var pct = function (v) { return Number(v || 0).toLocaleString('fr-FR', {maximumFractionDigits: 2}) + ' %'; };
  var st = document.createElement('style');
  st.textContent = '.dsm-b{border:1px solid #CDEBDD;background:#E9F8F1;color:#067647;border-radius:999px;font-size:11px;font-weight:700;padding:1px 8px;cursor:pointer;margin:3px 0 0 3px;display:inline-block;line-height:1.5}.dsm-b:hover{background:#D5F1E4}'
    + '#dsm-o{position:fixed;inset:0;z-index:20000;background:rgba(16,24,40,.5);display:none;align-items:center;justify-content:center;padding:14px}#dsm-o.on{display:flex}'
    + '#dsm{background:#fff;border-radius:16px;width:680px;max-width:100%;max-height:90vh;display:flex;flex-direction:column;box-shadow:0 24px 70px rgba(16,24,40,.4);font-family:system-ui,-apple-system,Segoe UI,sans-serif;color:#1E2D4A}'
    + '#dsm .h{padding:13px 18px;background:linear-gradient(120deg,#16233E,#1E3A6B 70%,#2563EB 150%);color:#fff;display:flex;gap:10px;align-items:center}#dsm .h b{font-size:1rem;display:block}#dsm .h small{opacity:.8;font-size:.78rem}#dsm .h .sp{flex:1}'
    + '#dsm .h button{background:rgba(255,255,255,.16);color:#fff;border:0;border-radius:9px;padding:6px 11px;cursor:pointer;font-weight:700}'
    + '#dsm .bd{padding:14px 18px;overflow:auto;font-size:.88rem}#dsm h4{margin:14px 0 6px;font-size:.84rem;color:#6B7A99}#dsm h4:first-child{margin-top:0}'
    + '#dsm table{width:100%;border-collapse:collapse}#dsm th{background:#F1F5FB;text-align:left;padding:7px 9px;font-size:.76rem;color:#4A5876}#dsm td{padding:8px 9px;border-bottom:1px solid #EDF1F8}#dsm .r{text-align:right}'
    + '#dsm .tag{display:inline-block;border-radius:999px;padding:1px 9px;font-size:.73rem;font-weight:700;background:#EEF2F9;color:#4A5876}#dsm .tag.rule{background:#E5EEFF;color:#1D4ED8}#dsm .tag.fx{background:#FFF3D6;color:#8A5A00}'
    + '#dsm .note{padding:9px 12px;border-radius:10px;background:#F8FAFD;border:1px dashed #C9D4E8;color:#3B4A68;font-size:.82rem;margin-top:10px}#dsm .e{text-align:center;color:#6B7A99;padding:22px}';
  document.head.appendChild(st);
  var o = document.createElement('div'); o.id = 'dsm-o';
  o.innerHTML = '<div id="dsm" role="dialog" aria-modal="true" aria-label="Remises de l\'article"><div class="h"><div><b id="dsm-t"></b><small id="dsm-s"></small></div><span class="sp"></span><button type="button" id="dsm-x" aria-label="Fermer">✕</button></div><div class="bd" id="dsm-b"></div></div>';
  document.body.appendChild(o);
  function close() { o.classList.remove('on'); }
  document.getElementById('dsm-x').onclick = close;
  o.addEventListener('mousedown', function (e) { if (e.target === o) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); });
  var src = {none: 'Tarif', article: 'Groupe article', client_fixed: 'Taux fixe du groupe', rule: 'Règle'};
  function show(code) {
    document.getElementById('dsm-t').textContent = code; document.getElementById('dsm-s').textContent = '…'; document.getElementById('dsm-b').innerHTML = '<div class="e">Chargement…</div>'; o.classList.add('on');
    fetch('/remises/article?code=' + encodeURIComponent(code), {credentials: 'same-origin', headers: {'Accept': 'application/json'}}).then(function (r) { return r.json(); }).then(function (j) {
      if (!j.ok) { document.getElementById('dsm-b').innerHTML = '<div class="e">' + esc(j.message || 'Indisponible') + '</div>'; return; }
      document.getElementById('dsm-t').textContent = j.code + ' — ' + j.name;
      document.getElementById('dsm-s').textContent = j.prix_net ? 'Prix net : aucune remise ne s\'applique' : 'Groupe remise article : ' + (j.article_group || 'aucun');
      var h = '';
      if (j.prix_net) h += '<div class="note" style="margin:0 0 10px">Cet article est en <b>prix net</b> : son prix n\'est jamais remisé, quel que soit le groupe client.</div>';
      h += '<h4>Remise par groupe client</h4>';
      if (!j.groups.length) h += '<div class="e">Aucun groupe remise « client ».</div>';
      else h += '<table><thead><tr><th>Groupe client</th><th>Profil</th><th>Origine</th><th class="r">Remise</th></tr></thead><tbody>' + j.groups.map(function (g) {
        var cls = g.source === 'rule' ? 'rule' : (g.source === 'client_fixed' ? 'fx' : '');
        return '<tr><td><b>' + esc(g.group) + '</b></td><td>' + esc(g.tier) + '</td><td><span class="tag ' + cls + '">' + esc(src[g.source] || g.source) + '</span>' + (g.rule ? '<br><small style="color:#6B7A99">' + esc(g.rule) + '</small>' : '') + '</td><td class="r"><b>' + (j.prix_net ? '—' : pct(g.rate)) + '</b></td></tr>'; }).join('') + '</tbody></table>';
      h += '<h4>Remise du groupe article, selon le profil du client</h4><table><tbody>' + j.base.map(function (b) { return '<tr><td>' + esc(b.profile) + '</td><td class="r"><b>' + pct(b.rate) + '</b></td></tr>'; }).join('') + '</tbody></table>';
      h += '<div class="note"><b>Une seule remise s\'applique : la plus avantageuse</b> entre le groupe article, le taux fixe du groupe client et les règles du groupe. Elles ne se cumulent pas.</div>';
      document.getElementById('dsm-b').innerHTML = h;
    }).catch(function () { document.getElementById('dsm-b').innerHTML = '<div class="e">Impossible de charger les remises.</div>'; });
  }
  document.addEventListener('click', function (e) { var b = e.target.closest ? e.target.closest('.js-dsm') : null; if (b) { e.preventDefault(); show(b.getAttribute('data-code')); } });
})();
