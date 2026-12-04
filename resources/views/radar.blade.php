@extends('layouts.erp')
@section('title', 'Radar — AZ ERP')
@section('head')
<style>
#rdx{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--navy:#16233E}
#rdx *{box-sizing:border-box}
#rdx .hd{display:flex;align-items:center;gap:14px;padding:14px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;flex-wrap:wrap}
#rdx .hd h1{margin:0;font-size:1.15rem}
#rdx .hd p{margin:2px 0 0;font-size:.78rem;opacity:.78}
#rdx .hd .sp{flex:1}
#rdx .hd a,#rdx .hd button{color:#fff;text-decoration:none;background:rgba(255,255,255,.14);padding:8px 13px;border-radius:10px;font-weight:700;font-size:.82rem;border:0;cursor:pointer;font-family:inherit}
#rdx .hd a:hover,#rdx .hd button:hover{background:rgba(255,255,255,.24)}
#rdx .hd button:disabled{opacity:.5}
#rdx .wrap{max-width:1080px;margin:0 auto;padding:18px 16px 60px}
#rdx .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(210px,1fr));gap:12px;margin-bottom:18px}
#rdx .tile{background:#fff;border:1px solid var(--line);border-radius:16px;padding:14px 16px;cursor:pointer;text-align:left;font:inherit;color:inherit;box-shadow:0 2px 10px rgba(30,45,74,.05);transition:transform .12s,border-color .12s}
#rdx .tile:hover{transform:translateY(-2px);border-color:#b9cdfa}
#rdx .tile.on{border-color:var(--bl);box-shadow:0 0 0 3px #DCE8FF}
#rdx .tile b{display:block;font-size:1.7rem;line-height:1.1}
#rdx .tile span{font-size:.82rem;color:var(--mut)}
#rdx .tile small{display:block;font-size:.74rem;margin-top:3px;color:#44536f}
#rdx .tile.z b{color:#0E9F6E}
#rdx .tile.w b{color:#B7791F}
#rdx .tile.b b{color:#C53030}
#rdx .card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px;box-shadow:0 2px 10px rgba(30,45,74,.05);margin-bottom:14px}
#rdx .card h2{margin:0 0 3px;font-size:1.02rem}
#rdx .hint{color:var(--mut);font-size:.82rem;margin:0 0 10px}
#rdx table{width:100%;border-collapse:collapse;font-size:.86rem}
#rdx th{background:#F1F5FB;text-align:left;padding:8px 10px;font-size:.76rem;color:#44536f;white-space:nowrap}
#rdx td{padding:8px 10px;border-top:1px solid #eef1f6;vertical-align:middle}
#rdx td.r,#rdx th.r{text-align:right}
#rdx .tw{overflow-x:auto}
#rdx .pill{display:inline-block;border-radius:999px;padding:2px 10px;font-size:.74rem;font-weight:700;white-space:nowrap}
#rdx .pill.ok{background:#DDF7EC;color:#056644}
#rdx .pill.no{background:#FFE4E4;color:#9B1C1C}
#rdx .pill.mid{background:#FFF1D6;color:#8A5A00}
#rdx .pill.gr{background:#EEF2F8;color:#516080}
#rdx .act{display:flex;gap:6px;justify-content:flex-end;flex-wrap:wrap}
#rdx .btn{border:0;border-radius:9px;padding:6px 11px;font:inherit;font-weight:700;font-size:.78rem;cursor:pointer;background:#EEF2F8;color:var(--ink);text-decoration:none;display:inline-flex;gap:6px;align-items:center}
#rdx .btn:hover{background:#E1E9F6}
#rdx .btn.wa{background:#DDF7EC;color:#056644}
#rdx .btn.pr{background:var(--bl);color:#fff}
#rdx .empty{text-align:center;color:var(--mut);padding:24px 10px}
#rdx .msg{padding:10px 14px;border-radius:12px;font-size:.88rem;margin:10px 0}
#rdx .msg.er{background:#FFE4E4;color:#9B1C1C}
#rdx #mo{position:fixed;inset:0;background:rgba(16,24,40,.5);display:none;align-items:center;justify-content:center;padding:14px;z-index:50}
#rdx #mo.on{display:flex}
#rdx #mb{background:#fff;border-radius:16px;width:560px;max-width:100%;padding:18px;box-shadow:0 24px 70px rgba(16,24,40,.4)}
#rdx #mb h3{margin:0 0 8px}
#rdx #mb textarea{width:100%;min-height:150px;font:inherit;border:1px solid #cfd8e8;border-radius:10px;padding:10px;resize:vertical}
#rdx .hide{display:none!important}
#rdx{color:var(--ink);font-family:inherit}#rdx .hd{border-radius:16px;margin-bottom:16px}#rdx .wrap{padding:0;max-width:none}#rdx .btn{line-height:1.3;display:inline-flex}#rdx .card{display:block;position:static}#rdx table{margin-bottom:0}#rdx th,#rdx td{border-bottom:0}#rdx .tile{width:100%}
</style>
@endsection
@section('content')
<div id="rdx">
<div class="hd">
  <div><h1><i class="fas fa-satellite-dish"></i> Radar</h1><p>Ce qui demande une action aujourd'hui · calculé sur vos données, sans IA{{ $data['built_at'] ? ' · mis à jour le ' . \Illuminate\Support\Carbon::parse($data['built_at'])->format('d/m à H:i') : '' }}</p></div>
  <span class="sp"></span>
  <button type="button" id="rb"><i class="fas fa-sync-alt"></i> Recalculer</button>
  <a href="{{ url('/dashboard') }}"><i class="fas fa-arrow-left"></i> ERP</a>
</div>
<div class="wrap">
  @if($error)<div class="msg er">{{ $error }}</div>@endif
  <div class="grid" id="tiles"></div>
  <div id="detail"></div>
</div>
<div id="mo"><div id="mb"><h3 id="mt">Message</h3><textarea id="mx"></textarea><div class="act" style="margin-top:10px"><button class="btn" type="button" id="mc">Fermer</button><button class="btn pr" type="button" id="mcp"><i class="far fa-copy"></i> Copier</button><a class="btn wa hide" id="mwa" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> WhatsApp</a></div></div></div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var D = {!! json_encode($data['sections']) !!}, T = {!! json_encode($titles) !!}, FIN = {{ $finance ? 'true' : 'false' }}, CFG = {!! json_encode($cfg) !!}, COMPANY = {!! json_encode($company ?: 'AZ NEGOCE') !!};
  var URL_REB = {!! json_encode(route('radar.rebuild')) !!}, URL_EQ = {!! json_encode(\Illuminate\Support\Facades\Route::has('equivalents.index') ? route('equivalents.index') : null) !!}, URL_ART = {!! json_encode(url('/articles')) !!}, URL_CUS = {!! json_encode(url('/customers')) !!};
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var money = function (v) { return Number(v || 0).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); };
  var q = function (v) { return Number(v || 0).toLocaleString('fr-FR', {maximumFractionDigits: 2}); };
  var fr = function (iso) { var p = String(iso || '').split('-'); return p.length === 3 ? p[2] + '/' + p[1] + '/' + p[0] : iso; };
  var first = function (n) { return String(n || '').trim().split(/\s+/)[0] || ''; };
  var TIP = {relance: 'Dernière commande il y a plus de ' + CFG.inactive_days + ' j (au moins ' + CFG.inactive_min_bl + ' BL sur 18 mois)', ruptures: 'Stock couvrant moins de ' + CFG.stockout_days + ' jours de ventes (moyenne 90 j)', devis: 'Devis de plus de ' + CFG.quote_days + ' j, sans BL depuis pour ce client', impayes: 'Factures échues non réglées', marge: 'Marge sur tarif public sous ' + CFG.margin_min + ' %, vendus ces 90 jours', dormant: 'En stock, aucune vente depuis ' + CFG.dormant_days + ' jours'};
  var TONE = {relance: 'w', ruptures: 'b', devis: 'w', impayes: 'b', marge: 'w', dormant: 'w'};
  var cur = null;

  function phone(t) { var d = String(t || '').replace(/[^\d+]/g, ''); if (!d) return ''; if (d.indexOf('+') === 0) return d.slice(1); if (d.indexOf('00') === 0) return d.slice(2); if (d.charAt(0) === '0') return '33' + d.slice(1); return d; }
  function openMsg(title, text, tel) {
    $('mt').textContent = title; $('mx').value = text; var p = phone(tel), a = $('mwa');
    a.classList.toggle('hide', !p); if (p) a.href = 'https://wa.me/' + p + '?text=' + encodeURIComponent(text);
    $('mo').classList.add('on');
  }
  $('mc').onclick = function () { $('mo').classList.remove('on'); };
  $('mcp').onclick = function () { $('mx').select(); try { navigator.clipboard.writeText($('mx').value); $('mcp').textContent = 'Copié ✓'; setTimeout(function () { $('mcp').innerHTML = '<i class="far fa-copy"></i> Copier'; }, 1400); } catch (e) { document.execCommand('copy'); } };
  $('mo').addEventListener('mousedown', function (e) { if (e.target === $('mo')) $('mo').classList.remove('on'); });

  function tiles() {
    var g = $('tiles'); g.innerHTML = '';
    Object.keys(T).forEach(function (k) {
      var s = D[k] || {count: 0, rows: []}, b = document.createElement('button'); b.type = 'button'; b.className = 'tile ' + (s.count ? TONE[k] : 'z') + (cur === k ? ' on' : '');
      var sub = k === 'impayes' && FIN && s.total ? money(s.total) + ' € TTC' : (k === 'dormant' && FIN && s.value ? money(s.value) + ' € immobilisés' : '');
      b.innerHTML = '<b>' + (s.error ? '!' : s.count) + '</b><span>' + esc(T[k]) + '</span>' + (sub ? '<small>' + sub + '</small>' : '');
      b.title = TIP[k] || ''; b.onclick = function () { cur = k; tiles(); detail(); document.getElementById('detail').scrollIntoView({behavior: 'smooth', block: 'start'}); }; g.appendChild(b);
    });
  }
  function head(cols) { return '<thead><tr>' + cols.map(function (c) { return '<th' + (c[1] ? ' class="r"' : '') + '>' + c[0] + '</th>'; }).join('') + '</tr></thead>'; }
  function detail() {
    var d = $('detail'); if (!cur) { d.innerHTML = ''; return; }
    var s = D[cur] || {rows: [], count: 0}, rows = s.rows || [], h = '', body = '';
    if (s.error) { d.innerHTML = '<div class="card"><div class="msg er">' + esc(s.error) + '</div></div>'; return; }
    if (!rows.length) { d.innerHTML = '<div class="card"><h2>' + esc(T[cur]) + '</h2><div class="empty">✅ Rien à signaler.</div></div>'; return; }
    if (cur === 'relance') {
      h = head([['Client'], ['Dernière commande'], ['Inactif', 1], ['BL (18 mois)', 1], FIN ? ['CA (18 mois)', 1] : null, ['']].filter(Boolean));
      body = rows.map(function (r, i) { return '<tr><td><b>' + esc(r.code) + '</b> ' + esc(r.name) + '<br><small style="color:var(--mut)">' + esc(r.city || '') + (r.tel ? ' · ' + esc(r.tel) : '') + '</small></td><td>' + fr(r.last) + '</td><td class="r"><span class="pill mid">' + r.days + ' j</span></td><td class="r">' + r.bl + '</td>' + (FIN ? '<td class="r">' + money(r.ca) + ' €</td>' : '') + '<td><div class="act"><button class="btn wa" data-m="' + i + '" type="button"><i class="fas fa-comment-dots"></i> Message</button><a class="btn" href="' + URL_CUS + '?search=' + encodeURIComponent(r.code) + '">Fiche</a></div></td></tr>'; }).join('');
    } else if (cur === 'ruptures') {
      h = head([['Article'], ['Stock', 1], ['Vendu (90 j)', 1], ['Couverture', 1], ['Équivalents', 1]]);
      body = rows.map(function (r) { return '<tr><td><b>' + esc(r.code) + '</b> ' + esc(r.name) + '</td><td class="r">' + q(r.stock) + '</td><td class="r">' + q(r.sold90) + '</td><td class="r"><span class="pill ' + (r.days_left < 4 ? 'no' : 'mid') + '">' + q(r.days_left) + ' j</span></td><td class="r">' + (r.eq ? (URL_EQ ? '<a class="btn" href="' + URL_EQ + '?code=' + encodeURIComponent(r.code) + '">⇄ ' + r.eq + '</a>' : r.eq) : '<span class="pill gr">aucun</span>' + (URL_EQ ? ' <a class="btn" href="' + URL_EQ + '?code=' + encodeURIComponent(r.code) + '">Ajouter</a>' : '')) + '</td></tr>'; }).join('');
    } else if (cur === 'devis') {
      h = head([['Devis'], ['Client'], ['Date'], ['Ancienneté', 1], FIN || true ? ['Total HT', 1] : null, ['']].filter(Boolean));
      body = rows.map(function (r, i) { return '<tr><td><b>' + esc(r.num) + '</b></td><td>' + esc(r.code) + ' ' + esc(r.name || '') + '</td><td>' + fr(r.date) + '</td><td class="r"><span class="pill mid">' + r.days + ' j</span></td><td class="r">' + money(r.total) + ' €</td><td><div class="act"><button class="btn wa" data-m="' + i + '" type="button"><i class="fas fa-comment-dots"></i> Relancer</button></div></td></tr>'; }).join('');
    } else if (cur === 'impayes') {
      h = head([['Facture'], ['Client'], ['Échéance'], ['Retard', 1], ['Montant TTC', 1], ['']]);
      body = rows.map(function (r, i) { return '<tr><td><b>' + esc(r.num) + '</b></td><td>' + esc(r.code) + ' ' + esc(r.name || '') + '</td><td>' + fr(r.due) + '</td><td class="r"><span class="pill ' + (r.days > 30 ? 'no' : 'mid') + '">' + r.days + ' j</span></td><td class="r">' + money(r.total) + ' €</td><td><div class="act"><button class="btn wa" data-m="' + i + '" type="button"><i class="fas fa-comment-dots"></i> Relancer</button></div></td></tr>'; }).join('');
    } else if (cur === 'marge') {
      h = head([['Article'], ['Prix vente HT', 1], ['Coût net', 1], ['Marge', 1], ['Vendu (90 j)', 1]]);
      body = rows.map(function (r) { return '<tr><td><b>' + esc(r.code) + '</b> ' + esc(r.name) + '</td><td class="r">' + money(r.sale) + ' €</td><td class="r">' + money(r.cost) + ' €</td><td class="r"><span class="pill ' + (r.marge < 5 ? 'no' : 'mid') + '">' + q(r.marge) + ' %</span></td><td class="r">' + q(r.sold90) + '</td></tr>'; }).join('');
    } else if (cur === 'dormant') {
      h = head([['Article'], ['Emplacement'], ['Quantité', 1], FIN ? ['Valeur (coût)', 1] : null].filter(Boolean));
      body = rows.map(function (r) { return '<tr><td><b>' + esc(r.code) + '</b> ' + esc(r.name) + '</td><td>' + esc(r.loc || '–') + '</td><td class="r">' + q(r.qty) + '</td>' + (FIN ? '<td class="r">' + money(r.val) + ' €</td>' : '') + '</tr>'; }).join('');
    }
    d.innerHTML = '<div class="card"><h2>' + esc(T[cur]) + ' <span class="pill gr">' + s.count + '</span></h2><p class="hint">' + esc(TIP[cur] || '') + (s.count > rows.length ? ' · ' + rows.length + ' premiers affichés' : '') + '</p><div class="tw"><table>' + h + '<tbody>' + body + '</tbody></table></div></div>';
    d.querySelectorAll('[data-m]').forEach(function (b) { b.onclick = function () { var r = rows[+b.dataset.m], t = '';
      if (cur === 'relance') t = 'Bonjour ' + first(r.name) + ', c\'est ' + COMPANY + '. Nous n\'avons pas eu le plaisir de vous servir depuis le ' + fr(r.last) + '. Avez-vous des besoins en pièces en ce moment ? Nous pouvons vous préparer un devis rapidement. Bonne journée !';
      else if (cur === 'devis') t = 'Bonjour ' + first(r.name) + ', c\'est ' + COMPANY + '. Nous revenons vers vous au sujet du devis ' + r.num + ' du ' + fr(r.date) + '. Souhaitez-vous le valider ou y apporter des modifications ? Nous restons à votre disposition.';
      else t = 'Bonjour ' + first(r.name) + ', c\'est ' + COMPANY + '. Sauf erreur de notre part, la facture ' + r.num + ' de ' + money(r.total) + ' € TTC, échue le ' + fr(r.due) + ', reste à régler. Pouvez-vous nous indiquer la date de règlement prévue ? Merci d\'avance.';
      openMsg(cur === 'impayes' ? 'Relance de paiement' : (cur === 'devis' ? 'Relance de devis' : 'Message de relance'), t, r.tel); }; });
  }

  var firstK = Object.keys(T).filter(function (k) { return D[k] && D[k].count; })[0] || Object.keys(T)[0]; cur = firstK;
  tiles(); detail();
  $('rb').onclick = function () {
    var b = $('rb'); b.disabled = true; b.innerHTML = '<i class="fas fa-sync-alt fa-spin"></i> Calcul…';
    fetch(URL_REB, {method: 'POST', credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'X-Requested-With': 'XMLHttpRequest'}})
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.message || 'Erreur ' + r.status); location.reload(); }); })
      .catch(function (e) { alert(e.message); b.disabled = false; b.innerHTML = '<i class="fas fa-sync-alt"></i> Recalculer'; });
  };
})();
</script>
</div>
@endsection
