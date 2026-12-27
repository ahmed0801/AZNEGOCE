@extends('layouts.erp')
@section('title', "Équivalents d'articles — AZ ERP")
@section('head')
<style>
#eqx{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--navy:#16233E;--ok:#0E9F6E;--warn:#B7791F;--bad:#C53030}
#eqx *{box-sizing:border-box}
#eqx .hd{display:flex;align-items:center;gap:14px;padding:14px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;flex-wrap:wrap}
#eqx .hd h1{margin:0;font-size:1.15rem}
#eqx .hd p{margin:2px 0 0;font-size:.78rem;opacity:.78}
#eqx .hd .sp{flex:1}
#eqx .hd a{color:#fff;text-decoration:none;background:rgba(255,255,255,.14);padding:8px 13px;border-radius:10px;font-weight:700;font-size:.82rem}
#eqx .hd a:hover{background:rgba(255,255,255,.24)}
#eqx .kpis{display:flex;gap:10px;flex-wrap:wrap}
#eqx .kpi{background:rgba(255,255,255,.12);border-radius:12px;padding:7px 13px;min-width:120px}
#eqx .kpi b{display:block;font-size:1.2rem}
#eqx .kpi span{font-size:.7rem;opacity:.8}
#eqx .wrap{max-width:1080px;margin:0 auto;padding:18px 16px 60px}
#eqx .tabs{display:flex;gap:6px;margin-bottom:14px;flex-wrap:wrap}
#eqx .tab{border:1px solid var(--line);background:#fff;color:var(--ink);padding:9px 16px;border-radius:999px;cursor:pointer;font:inherit;font-weight:700;font-size:.86rem}
#eqx .tab.on{background:var(--navy);color:#fff;border-color:var(--navy)}
#eqx .card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:16px;box-shadow:0 2px 10px rgba(30,45,74,.05);margin-bottom:14px}
#eqx .card h2{margin:0 0 4px;font-size:1rem}
#eqx .hint{color:var(--mut);font-size:.82rem;margin:0 0 10px}
#eqx input[type=text],#eqx select{font:inherit;border:1px solid #cfd8e8;border-radius:10px;padding:9px 12px;width:100%;background:#fff;color:var(--ink)}
#eqx input:focus,#eqx select:focus{outline:2px solid #BFD3FF;border-color:var(--bl)}
#eqx .pk{position:relative}
#eqx .dd{position:absolute;z-index:20;left:0;right:0;top:calc(100% + 4px);background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:0 14px 34px rgba(30,45,74,.18);max-height:320px;overflow:auto;display:none}
#eqx .dd.on{display:block}
#eqx .dd button{display:flex;width:100%;gap:10px;align-items:center;text-align:left;border:0;background:none;padding:9px 12px;cursor:pointer;font:inherit;color:var(--ink);border-bottom:1px solid #f0f3f9}
#eqx .dd button:hover,#eqx .dd button.sel{background:#EEF4FF}
#eqx .dd .c{font-weight:700;min-width:110px}
#eqx .dd .n{flex:1;color:#44536f;font-size:.85rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#eqx .dd .s{font-size:.78rem;color:var(--mut);white-space:nowrap}
#eqx .sel-art{display:flex;gap:14px;align-items:center;flex-wrap:wrap;background:#F6F9FF;border:1px solid #DCE7FF;border-radius:14px;padding:12px 14px;margin:12px 0}
#eqx .sel-art .c{font-weight:800;font-size:1.05rem}
#eqx .sel-art .n{color:#44536f}
#eqx .pill{display:inline-block;border-radius:999px;padding:2px 10px;font-size:.74rem;font-weight:700}
#eqx .pill.ok{background:#DDF7EC;color:#056644}
#eqx .pill.no{background:#FFE4E4;color:#9B1C1C}
#eqx .pill.mid{background:#FFF1D6;color:#8A5A00}
#eqx .pill.gr{background:#EEF2F8;color:#516080}
#eqx table{width:100%;border-collapse:collapse;font-size:.88rem}
#eqx th{background:#F1F5FB;text-align:left;padding:8px 10px;font-size:.78rem;color:#44536f}
#eqx td{padding:9px 10px;border-top:1px solid #eef1f6;vertical-align:middle}
#eqx td.r,#eqx th.r{text-align:right}
#eqx .tw{overflow-x:auto}
#eqx .btn{border:0;border-radius:10px;padding:9px 15px;font:inherit;font-weight:700;font-size:.85rem;cursor:pointer;background:var(--bl);color:#fff}
#eqx .btn:disabled{opacity:.5;cursor:default}
#eqx .btn.g{background:#EEF2F8;color:var(--ink)}
#eqx .btn.d{background:#FFE9E9;color:#B42318}
#eqx .btn.s{padding:5px 10px;font-size:.78rem}
#eqx .arow{display:grid;grid-template-columns:1fr 150px 1fr auto;gap:8px;align-items:end}
@media (max-width:760px){#eqx .arow{grid-template-columns:1fr}}
#eqx label.l{display:block;font-size:.76rem;font-weight:700;color:var(--mut);margin-bottom:4px}
#eqx .empty{text-align:center;color:var(--mut);padding:26px 10px;font-size:.9rem}
#eqx .grp{border:1px solid var(--line);border-radius:14px;margin-bottom:10px;overflow:hidden;background:#fff}
#eqx .grp .gh{display:flex;align-items:center;gap:10px;padding:10px 12px;background:#F6F9FF;font-size:.84rem;font-weight:700}
#eqx .grp .gh input{width:18px;height:18px}
#eqx .grp table td{font-size:.84rem}
#eqx .msg{padding:10px 14px;border-radius:12px;font-size:.88rem;margin:10px 0}
#eqx .msg.ok{background:#DDF7EC;color:#056644}
#eqx .msg.er{background:#FFE4E4;color:#9B1C1C}
#eqx .msg.in{background:#E6F0FF;color:#1E3A6B}
#eqx .hide{display:none!important}
#eqx{color:var(--ink);font-family:inherit}#eqx .xhd,#eqx .hd{border-radius:16px;margin-bottom:16px}#eqx .wrap{padding:0;max-width:none}#eqx .btn{line-height:1.3;display:inline-block}#eqx .card{display:block;position:static}#eqx table{margin-bottom:0}#eqx th,#eqx td{border-bottom:0}
</style>
@endsection
@section('content')
<div id="eqx">
<div class="hd">
  <div><h1><i class="fas fa-exchange-alt"></i> Équivalents d'articles</h1><p>Quand une pièce est en rupture, proposez-en une autre équivalente. Les équivalences sont liées au code article.</p></div>
  <span class="sp"></span>
  @if($stats)<div class="kpis">
    <div class="kpi"><b>{{ number_format($stats['pairs'], 0, ',', ' ') }}</b><span>équivalences</span></div>
    <div class="kpi"><b>{{ number_format($stats['items'], 0, ',', ' ') }}</b><span>articles reliés</span></div>
    <div class="kpi" title="Articles vendus sur 6 mois qui n'ont aucun équivalent"><b>{{ number_format($stats['sold_without_equivalent'], 0, ',', ' ') }}</b><span>vendus sans équivalent</span></div>
  </div>@endif
  <a href="{{ url('/articles') }}"><i class="fas fa-arrow-left"></i> Articles</a>
</div>

<div class="wrap">
  <div class="tabs" role="tablist">
    <button class="tab on" data-t="manage" type="button">Gérer un article</button>
    @if($canManage)<button class="tab" data-t="sugg" type="button">Suggestions automatiques</button>
    <button class="tab" data-t="imp" type="button">Importer un fichier</button>@endif
  </div>

  <section id="p-manage">
    <div class="card">
      <h2>Chercher un article</h2>
      <p class="hint">Code, désignation, code-barres ou référence TecDoc.</p>
      <div class="pk"><input type="text" id="s1" placeholder="Ex : plaquette clio, 04465, REF123…" autocomplete="off"><div class="dd" id="d1"></div></div>
      <div id="art" class="hide">
        <div class="sel-art" id="artbox"></div>
        <div id="msg"></div>
        <div class="tw"><table><thead><tr><th>Code</th><th>Désignation</th><th>Marque</th><th class="r">Stock</th><th class="r">Prix HT</th><th>Type</th>@if($canManage)<th></th>@endif</tr></thead><tbody id="eqb"></tbody></table></div>
        <div class="empty hide" id="eqe">Aucun équivalent pour cet article.@if($canManage) Ajoutez-en ci-dessous.@endif</div>
        @if($canManage)
        <div style="margin-top:14px;border-top:1px dashed var(--line);padding-top:14px">
          <label class="l">Ajouter un équivalent</label>
          <div class="arow">
            <div class="pk"><input type="text" id="s2" placeholder="Chercher l'article équivalent…" autocomplete="off"><div class="dd" id="d2"></div></div>
            <div><select id="kind"><option value="equivalent">Équivalent</option><option value="alternative">Alternative</option></select></div>
            <input type="text" id="reason" placeholder="Remarque (facultatif)" maxlength="300">
            <button class="btn" id="add" type="button" disabled>Ajouter</button>
          </div>
          <p class="hint" style="margin-top:8px">Le lien fonctionne dans les deux sens et s'étend au groupe : si A ≡ B et que vous ajoutez C ≡ B, alors C ≡ A aussi.</p>
        </div>
        @endif
      </div>
    </div>
  </section>

  @if($canManage)
  <section id="p-sugg" class="hide">
    <div class="card">
      <h2>Suggestions automatiques</h2>
      <p class="hint">NEGOBOT repère dans votre catalogue les articles qui ont la même référence TecDoc, le même code-barres, ou la même désignation avec des marques différentes. Cochez ce qui est correct, puis validez.</p>
      <button class="btn" id="an" type="button"><i class="fas fa-search"></i> Analyser le catalogue</button>
      <div id="sg"></div>
      <div id="sgb" class="hide" style="margin-top:12px"><button class="btn" id="sgok" type="button">Valider la sélection</button> <span id="sgn" class="hint"></span></div>
    </div>
  </section>
  <section id="p-imp" class="hide">
    <div class="card">
      <h2>Importer des équivalences</h2>
      <p class="hint">Fichier Excel ou CSV (séparateur « ; », « , » ou tabulation) avec une ligne par groupe : <b>article</b> | <b>équivalent 1</b> | <b>équivalent 2</b> | … (autant de colonnes que vous voulez, une seule référence par colonne ; les caractères / , - . font partie du code). Une colonne « raison » ou « remarque » (facultative) est reconnue par son titre. Dans chaque colonne, vous pouvez mettre le <b>code article</b> ou sa <b>référence d’appel</b>. <a href="{{ route('equivalents.template') }}">Télécharger le modèle</a></p>
      <input type="file" id="file" accept=".csv,.txt,.xlsx,.xls">
      <div style="margin-top:12px"><button class="btn" id="up" type="button" disabled>Importer</button></div>
      <div id="ir"></div>
    </div>
  </section>
  @endif
</div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var U = {search: {!! json_encode(route('equivalents.search')) !!}, show: {!! json_encode(route('equivalents.show')) !!}, link: {!! json_encode(route('equivalents.link')) !!}, unlink: {!! json_encode(route('equivalents.unlink')) !!}, suggest: {!! json_encode(route('equivalents.suggest')) !!}, apply: {!! json_encode(route('equivalents.apply')) !!}, imp: {!! json_encode(route('equivalents.import')) !!}};
  var TOKEN = document.querySelector('meta[name=csrf-token]').content, CAN = {{ $canManage ? 'true' : 'false' }}, cur = null, pick2 = null;
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var money = function (v) { return Number(v || 0).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); };
  var qty = function (v) { return Number(v || 0).toLocaleString('fr-FR', {maximumFractionDigits: 2}); };
  function api(url, opt) {
    opt = opt || {}; opt.credentials = 'same-origin'; opt.headers = Object.assign({'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, opt.headers || {});
    return fetch(url, opt).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.message || (r.status === 419 ? 'Session expirée : rechargez la page.' : 'Erreur ' + r.status)); return j; }); });
  }
  function post(url, data) { return api(url, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(data)}); }
  function say(id, cls, t) { $(id).innerHTML = t ? '<div class="msg ' + cls + '">' + t + '</div>' : ''; }
  function stockPill(n) { return n > 0 ? '<span class="pill ok">' + qty(n) + ' en stock</span>' : '<span class="pill no">rupture</span>'; }

  /* sélecteur d'article avec recherche */
  function picker(input, dd, onPick) {
    var t = null, list = [], idx = -1;
    function close() { dd.classList.remove('on'); }
    function render() {
      dd.innerHTML = ''; if (!list.length) { dd.innerHTML = '<div class="empty" style="padding:12px">Aucun article trouvé.</div>'; dd.classList.add('on'); return; }
      list.forEach(function (it, i) { var b = document.createElement('button'); b.type = 'button'; b.className = i === idx ? 'sel' : ''; b.innerHTML = '<span class="c">' + esc(it.code) + '</span><span class="n">' + esc(it.name) + (it.brand ? ' · ' + esc(it.brand) : '') + '</span><span class="s">' + (it.stock > 0 ? qty(it.stock) + ' en stock' : 'rupture') + ' · ' + money(it.price) + ' €</span>';
        b.onmousedown = function (e) { e.preventDefault(); close(); onPick(it); }; dd.appendChild(b); });
      dd.classList.add('on');
    }
    input.addEventListener('input', function () { clearTimeout(t); var v = input.value.trim(); if (v.length < 2) { close(); return; } t = setTimeout(function () { api(U.search + '?q=' + encodeURIComponent(v)).then(function (j) { list = j.items || []; idx = -1; render(); }).catch(function () {}); }, 220); });
    input.addEventListener('keydown', function (e) {
      if (!dd.classList.contains('on') || !list.length) return;
      if (e.key === 'ArrowDown') { e.preventDefault(); idx = (idx + 1) % list.length; render(); } else if (e.key === 'ArrowUp') { e.preventDefault(); idx = (idx - 1 + list.length) % list.length; render(); }
      else if (e.key === 'Enter') { e.preventDefault(); var it = list[idx >= 0 ? idx : 0]; close(); onPick(it); } else if (e.key === 'Escape') close();
    });
    input.addEventListener('blur', function () { setTimeout(close, 150); });
  }

  function load(code) {
    say('msg', '', ''); $('s1').value = '';
    api(U.show + '?code=' + encodeURIComponent(code)).then(function (j) { cur = j.item; renderArt(j.equivalents); history.replaceState(null, '', '?code=' + encodeURIComponent(cur.code)); }).catch(function (e) { say('msg', 'er', esc(e.message)); $('art').classList.remove('hide'); });
  }
  function renderArt(eq) {
    $('art').classList.remove('hide');
    var best = (eq || []).filter(function (e) { return e.stock > 0; }).length;
    $('artbox').innerHTML = '<div><div class="c">' + esc(cur.code) + '</div><div class="n">' + esc(cur.name) + (cur.brand ? ' · ' + esc(cur.brand) : '') + '</div></div><div>' + stockPill(cur.stock) + ' <span class="pill gr">' + money(cur.price) + ' € HT</span></div><div><span class="pill ' + (eq.length ? (best ? 'ok' : 'mid') : 'gr') + '">' + eq.length + ' équivalent' + (eq.length > 1 ? 's' : '') + (eq.length ? ' · ' + best + ' en stock' : '') + '</span></div>';
    var tb = $('eqb'); tb.innerHTML = '';
    eq.forEach(function (e) {
      var tr = document.createElement('tr');
      tr.innerHTML = '<td><b>' + esc(e.code) + '</b>' + (e.active ? '' : ' <span class="pill no">bloqué</span>') + '</td><td>' + esc(e.name) + (e.reason ? '<br><small style="color:var(--mut)">' + esc(e.reason) + '</small>' : '') + '</td><td>' + esc(e.brand || '–') + '</td><td class="r">' + stockPill(e.stock) + '</td><td class="r">' + money(e.price) + ' €</td><td><span class="pill gr">' + (e.kind === 'alternative' ? 'alternative' : 'équivalent') + '</span></td>' + (CAN ? '<td class="r"><button class="btn d s" type="button" title="Retirer cette équivalence">Retirer</button></td>' : '');
      if (CAN) tr.querySelector('button').onclick = function () { if (!confirm('Retirer ' + e.code + ' des équivalents de ' + cur.code + ' ?')) return; post(U.unlink, {code: cur.code, other: e.code}).then(function (j) { renderArt(j.equivalents); }).catch(function (x) { say('msg', 'er', esc(x.message)); }); };
      tb.appendChild(tr);
    });
    $('eqe').classList.toggle('hide', eq.length > 0);
  }
  picker($('s1'), $('d1'), function (it) { load(it.code); });
  if (CAN) {
    picker($('s2'), $('d2'), function (it) { pick2 = it; $('s2').value = it.code + ' — ' + it.name; $('add').disabled = false; });
    $('s2').addEventListener('input', function () { pick2 = null; $('add').disabled = true; });
    $('add').onclick = function () {
      if (!cur || !pick2) return; $('add').disabled = true;
      post(U.link, {code: cur.code, other: pick2.code, reason: $('reason').value, kind: $('kind').value}).then(function (j) {
        renderArt(j.equivalents); say('msg', j.status === 'exists' ? 'in' : 'ok', j.status === 'exists' ? 'Ces articles sont déjà équivalents.' : j.added + ' équivalence(s) créée(s).');
        $('s2').value = ''; $('reason').value = ''; pick2 = null;
      }).catch(function (e) { say('msg', 'er', esc(e.message)); $('add').disabled = false; });
    };
  }

  /* onglets */
  document.querySelectorAll('.tab').forEach(function (b) { b.onclick = function () {
    document.querySelectorAll('.tab').forEach(function (x) { x.classList.toggle('on', x === b); });
    ['manage', 'sugg', 'imp'].forEach(function (k) { var s = $('p-' + k); if (s) s.classList.toggle('hide', k !== b.dataset.t); });
  }; });

  /* suggestions */
  if (CAN) {
    var groups = [];
    $('an').onclick = function () {
      $('an').disabled = true; $('sg').innerHTML = '<div class="empty">Analyse du catalogue en cours…</div>'; $('sgb').classList.add('hide');
      api(U.suggest).then(function (j) {
        groups = j.groups || []; $('an').disabled = false;
        if (!groups.length) { $('sg').innerHTML = '<div class="empty">✅ Aucune suggestion : rien de nouveau à relier.</div>'; return; }
        $('sg').innerHTML = ''; groups.forEach(function (g, i) {
          var d = document.createElement('div'); d.className = 'grp';
          d.innerHTML = '<div class="gh"><input type="checkbox" data-i="' + i + '" ' + (g.confidence === 'forte' ? 'checked' : '') + '><span>' + esc(g.label) + '</span><span class="pill ' + (g.confidence === 'forte' ? 'ok' : 'mid') + '">' + g.confidence + '</span></div><div class="tw"><table><tbody>' + g.items.map(function (it) { return '<tr><td><b>' + esc(it.code) + '</b></td><td>' + esc(it.name) + '</td><td>' + esc(it.brand || '–') + '</td><td class="r">' + qty(it.stock) + '</td><td class="r">' + money(it.price) + ' €</td></tr>'; }).join('') + '</tbody></table></div>';
          $('sg').appendChild(d);
        });
        $('sgb').classList.remove('hide'); count();
      }).catch(function (e) { $('an').disabled = false; $('sg').innerHTML = '<div class="msg er">' + esc(e.message) + '</div>'; });
    };
    function count() { var n = $('sg').querySelectorAll('input:checked').length; $('sgn').textContent = n + ' groupe(s) sélectionné(s)'; $('sgok').disabled = !n; }
    $('sg').addEventListener('change', count);
    $('sgok').onclick = function () {
      var sel = []; $('sg').querySelectorAll('input:checked').forEach(function (c) { sel.push(groups[+c.dataset.i].codes); });
      $('sgok').disabled = true;
      post(U.apply, {groups: sel}).then(function (j) { $('sg').innerHTML = '<div class="msg ok">' + j.added + ' équivalence(s) créée(s) dans ' + j.groups + ' groupe(s).</div>' + (j.errors ? '<div class="msg er">' + j.errors + ' groupe(s) en erreur : ' + esc(j.detail || '') + '</div>' : ''); $('sgb').classList.add('hide'); }).catch(function (e) { $('sg').insertAdjacentHTML('afterbegin', '<div class="msg er">' + esc(e.message) + '</div>'); $('sgok').disabled = false; });
    };
    $('file').onchange = function () { $('up').disabled = !$('file').files.length; $('ir').innerHTML = ''; };
    $('up').onclick = function () {
      var fd = new FormData(); fd.append('file', $('file').files[0]); $('up').disabled = true; $('ir').innerHTML = '<div class="msg in">Import en cours…</div>';
      api(U.imp, {method: 'POST', body: fd}).then(function (j) {
        $('ir').innerHTML = '<div class="msg ok"><b>' + j.added + '</b> équivalence(s) créée(s) · ' + j.exists + ' déjà existante(s) · ' + (j.ignored || 0) + ' ligne(s) ignorée(s)' + (j.via_ref ? ' · ' + j.via_ref + ' article(s) retrouvé(s) par leur référence d’appel' : '') + '</div>' + (j.ambiguous && j.ambiguous.length ? '<div class="msg er">Référence présente sur plusieurs articles, non importée : utilisez le code article exact (' + j.ambiguous.length + ') : ' + j.ambiguous.map(esc).join(', ') + '</div>' : '') + (j.missing && j.missing.length ? '<div class="msg er">Codes introuvables dans le catalogue (' + j.missing.length + ') : ' + j.missing.map(esc).join(', ') + '</div>' : '');
        $('up').disabled = false;
      }).catch(function (e) { $('ir').innerHTML = '<div class="msg er">' + esc(e.message) + '</div>'; $('up').disabled = false; });
    };
  }
  var pre = new URLSearchParams(location.search).get('code'); if (pre) load(pre);
})();
</script>
</div>
@endsection
