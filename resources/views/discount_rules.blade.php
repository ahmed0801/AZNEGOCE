@extends('layouts.erp')
@section('title', 'Règles de remise — AZ ERP')
@section('head')
<style>
#drx{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--navy:#16233E;--ok:#0E9F6E;--warn:#B7791F;--bad:#C53030;color:var(--ink)}
#drx *{box-sizing:border-box}
#drx .hd{display:flex;align-items:center;gap:14px;padding:14px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;flex-wrap:wrap}
#drx .hd h1{margin:0;font-size:1.15rem}#drx .hd p{margin:2px 0 0;font-size:.78rem;opacity:.8}#drx .hd .sp{flex:1}
#drx .hd a{color:#fff;text-decoration:none;background:rgba(255,255,255,.14);padding:8px 13px;border-radius:10px;font-weight:700;font-size:.82rem}
#drx .hd a:hover{background:rgba(255,255,255,.24)}
#drx .wrap{display:grid;grid-template-columns:270px 1fr;gap:16px;padding:16px 22px;background:var(--bg);min-height:calc(100vh - 140px);align-items:start}
@media(max-width:900px){#drx .wrap{grid-template-columns:1fr}}
#drx .card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 3px rgba(22,35,62,.05)}
#drx .groups{padding:8px}
#drx .groups h3{margin:6px 8px 8px;font-size:.78rem;color:var(--mut);font-weight:700}
#drx .g{display:block;padding:10px 12px;border-radius:10px;text-decoration:none;color:var(--ink);border:1.5px solid transparent;margin-bottom:4px}
#drx .g:hover{background:#F3F7FF}#drx .g.on{background:#EAF1FF;border-color:#BFD3FF}
#drx .g b{display:block;font-size:.9rem}#drx .g small{color:var(--mut);font-size:.75rem}
#drx .main{display:flex;flex-direction:column;gap:14px}
#drx .top{display:flex;align-items:center;gap:12px;padding:14px 16px;flex-wrap:wrap}
#drx .top h2{margin:0;font-size:1.02rem}#drx .top p{margin:2px 0 0;font-size:.8rem;color:var(--mut)}#drx .top .sp{flex:1}
#drx .btn{border:0;border-radius:10px;padding:9px 16px;font-weight:700;font-size:.85rem;cursor:pointer;background:var(--bl);color:#fff}
#drx .btn:hover{filter:brightness(1.08)}#drx .btn.ghost{background:#fff;color:var(--bl);border:1.5px solid #BFD3FF}#drx .btn.bad{background:#fff;color:var(--bad);border:1.5px solid #F3C4C4}
#drx .btn[disabled]{opacity:.5;cursor:not-allowed}
#drx .rule{display:grid;grid-template-columns:96px 1fr auto;gap:14px;align-items:center;padding:14px 16px;border-left:5px solid var(--bl)}
#drx .rule.off{opacity:.55;border-left-color:#B8C2D6}
#drx .rate{font-size:1.65rem;font-weight:800;color:var(--bl);text-align:center;line-height:1}#drx .rate small{display:block;font-size:.68rem;color:var(--mut);font-weight:600;margin-top:4px}
#drx .rule h4{margin:0 0 3px;font-size:.98rem}#drx .rule .sm{font-size:.84rem;color:#3B4A68}
#drx .rule .meta{margin-top:6px;display:flex;gap:6px;flex-wrap:wrap}
#drx .pill{display:inline-block;background:#EEF2F9;color:#4A5876;border-radius:999px;padding:2px 10px;font-size:.74rem;font-weight:700}
#drx .pill.cnt{background:#E7F7EF;color:#067647}#drx .pill.d{background:#FFF6E0;color:#8A5A00}
#drx .acts{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
@media(max-width:700px){#drx .rule{grid-template-columns:70px 1fr}#drx .acts{grid-column:1 / -1;justify-content:flex-start}}
#drx .empty{padding:36px 20px;text-align:center;color:var(--mut)}#drx .empty b{display:block;color:var(--ink);margin-bottom:6px;font-size:1rem}
#drx .base{padding:12px 16px;font-size:.84rem;color:#3B4A68;background:#F8FAFD;border-radius:12px;border:1px dashed #C9D4E8}
#drx .sim{padding:16px}#drx .sim h3{margin:0 0 4px;font-size:.98rem}#drx .sim p{margin:0 0 12px;font-size:.8rem;color:var(--mut)}
#drx .row{display:grid;grid-template-columns:1fr 1fr auto;gap:10px}@media(max-width:800px){#drx .row{grid-template-columns:1fr}}
#drx input[type=text],#drx input[type=number],#drx input[type=date],#drx select{width:100%;height:42px;border:1.5px solid var(--line);border-radius:10px;padding:0 12px;font-size:.88rem;background:#fff;color:var(--ink)}
#drx input:focus,#drx select:focus{outline:0;border-color:var(--bl);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#drx .res{margin-top:12px;display:none}#drx .res.on{display:block}
#drx .res .big{display:flex;gap:18px;flex-wrap:wrap;padding:12px 14px;background:#F3F7FF;border-radius:12px;margin-bottom:8px}
#drx .res .big div{font-size:.78rem;color:var(--mut)}#drx .res .big b{display:block;font-size:1.2rem;color:var(--ink)}
#drx .res ol{margin:0;padding-left:20px;font-size:.84rem;color:#3B4A68}#drx .res li{margin:3px 0}
#drx .sug{position:relative}#drx .sug .lst{position:absolute;left:0;right:0;top:100%;z-index:20;background:#fff;border:1.5px solid var(--line);border-radius:10px;box-shadow:0 12px 30px rgba(16,24,40,.18);max-height:220px;overflow:auto;display:none}
#drx .sug .lst.on{display:block}#drx .sug .lst div{padding:8px 12px;font-size:.85rem;cursor:pointer}#drx .sug .lst div:hover{background:#F3F7FF}
#drx .warn{margin:16px 22px 0;padding:12px 16px;background:#FFF6E0;border:1px solid #F1D79A;border-radius:12px;color:#7A4E00;font-size:.88rem}
#drx .ov{position:fixed;inset:0;background:rgba(15,23,42,.5);display:none;align-items:flex-start;justify-content:center;z-index:2000;padding:4vh 12px;overflow:auto}
#drx .ov.on{display:flex}
#drx .md{background:#fff;border-radius:16px;width:min(680px,100%);box-shadow:0 30px 80px rgba(0,0,0,.35)}
#drx .md header{display:flex;align-items:center;padding:16px 20px;border-bottom:1px solid var(--line)}#drx .md header h3{margin:0;font-size:1.05rem;flex:1}
#drx .md header button{border:0;background:#EEF2F9;border-radius:8px;width:32px;height:32px;font-size:1rem;cursor:pointer}
#drx .md .bd{padding:16px 20px;display:grid;gap:12px}
#drx .md label{display:block;font-size:.78rem;font-weight:700;color:var(--mut);margin-bottom:5px}
#drx .md .two{display:grid;grid-template-columns:1fr 1fr;gap:12px}@media(max-width:560px){#drx .md .two{grid-template-columns:1fr}}
#drx .md .est{padding:10px 14px;border-radius:10px;background:#E7F7EF;color:#067647;font-weight:700;font-size:.86rem}
#drx .md .est.bad{background:#FFF1F1;color:var(--bad)}#drx .md .est small{display:block;font-weight:500;color:#3B4A68;margin-top:3px}
#drx .md footer{display:flex;gap:10px;justify-content:flex-end;padding:14px 20px;border-top:1px solid var(--line)}
#drx .err{display:none;padding:10px 14px;border-radius:10px;background:#FFF1F1;color:var(--bad);font-size:.84rem}
#drx .tg{display:flex;align-items:center;gap:8px;font-size:.86rem;font-weight:600}#drx .tg input{width:auto;height:auto}
#drx .pk{position:relative}
#drx .pk-box{display:flex;flex-wrap:wrap;gap:6px;border:1.5px solid var(--line);border-radius:10px;padding:5px 8px;background:#fff;min-height:42px;cursor:text;align-items:center}
#drx .pk-box:focus-within{border-color:var(--bl);box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#drx .pk-chip{display:inline-flex;align-items:center;gap:4px;background:#E6F0FF;color:#1D4ED8;border-radius:999px;padding:2px 4px 2px 10px;font-size:.76rem;font-weight:700;max-width:100%}
#drx .pk-chip span{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:190px}
#drx .pk-chip button{border:0;background:none;color:#1D4ED8;font-size:1.05rem;line-height:1;cursor:pointer;padding:0 5px}
#drx .pk-box input.pk-in{border:0;outline:0;box-shadow:none;flex:1;min-width:110px;font-size:.86rem;background:transparent;padding:4px;height:28px;width:auto;border-radius:0}
#drx .pk-list{position:absolute;left:0;right:0;top:100%;margin-top:4px;background:#fff;border:1.5px solid var(--line);border-radius:10px;box-shadow:0 14px 40px rgba(16,24,40,.2);max-height:230px;overflow:auto;z-index:20;display:none}
#drx .pk-list.on{display:block}
#drx .pk-it{display:flex;align-items:center;gap:8px;padding:7px 12px;font-size:.85rem;cursor:pointer;color:var(--ink)}
#drx .pk-it:hover,.pk-it.hl{background:#F3F7FF}.pk-it.sel{font-weight:800;color:#1D4ED8}
#drx .pk-it i{font-style:normal;width:14px;color:#1D4ED8}
#drx .pk-empty{padding:10px 12px;color:var(--mut);font-size:.82rem}
</style>
@endsection
@section('content')
<div id="drx">
  <div class="hd">
    <div><h1>Règles de remise par groupe client</h1><p>Une remise différente selon la famille, la marque, le fournisseur… La plus avantageuse s'applique, sans cumul.</p></div>
    <span class="sp"></span>
    <a href="{{ route('groupremise.index') }}">Groupes remise</a>
  </div>
  @unless($ready)
    <div class="warn"><b>Une étape manque :</b> lancez <code>php artisan migrate</code> sur le serveur pour créer la table des règles.</div>
  @endunless
  <div class="wrap">
    <aside class="card groups">
      <h3>Groupes remise « client »</h3>
      @forelse($groups as $g)
        <a class="g {{ $g['id'] === $current ? 'on' : '' }}" href="{{ route('discount_rules.index', ['group' => $g['id']]) }}">
          <b>{{ $g['name'] }}</b>
          <small>{{ $g['rules'] }} règle{{ $g['rules'] > 1 ? 's' : '' }} · {{ $g['customers'] }} client{{ $g['customers'] > 1 ? 's' : '' }}</small>
        </a>
      @empty
        <div class="empty" style="padding:18px 8px"><b>Aucun groupe client</b>Créez d'abord un groupe de type « client » dans « Groupes remise ».</div>
      @endforelse
    </aside>
    <section class="main">
      @if($current)
        <div class="card top">
          <div><h2 id="gname"></h2><p>Chaque règle donne un pourcentage de remise sur le tarif, pour les articles qui correspondent à ses critères.</p></div>
          <span class="sp"></span>
          <button type="button" class="btn" id="newRule" @unless($ready) disabled @endunless>+ Nouvelle règle</button>
        </div>
        <div id="rules"></div>
        <div class="base"><b>Sans règle qui s'applique :</b> le calcul habituel continue (groupe remise de l'article selon le profil du client, ou taux fixe du groupe). Un article « prix net » n'a jamais de remise.</div>
      @endif
      <div class="card sim">
        <h3>Simulateur</h3>
        <p>Vérifiez le prix qu'obtiendrait un client sur un article, avec le détail du calcul (identique à celui du portail).</p>
        <div class="row">
          <input type="text" id="simCode" placeholder="Code article exact" autocomplete="off">
          <div class="sug"><input type="text" id="simCust" placeholder="Client (nom ou code)" autocomplete="off"><div class="lst" id="simLst"></div></div>
          <button type="button" class="btn" id="simGo">Calculer</button>
        </div>
        <div class="res" id="simRes"></div>
      </div>
    </section>
  </div>

  <div class="ov" id="ov"><div class="md" role="dialog" aria-modal="true">
    <header><h3 id="mdT">Nouvelle règle</h3><button type="button" id="mdX" aria-label="Fermer">✕</button></header>
    <div class="bd">
      <div class="err" id="mdErr"></div>
      <div class="two"><div><label for="fName">Nom de la règle</label><input type="text" id="fName" maxlength="120" placeholder="Ex : Freinage −15 %"></div>
        <div><label for="fRate">Remise sur le tarif (%)</label><input type="number" id="fRate" min="0.01" max="100" step="0.01" placeholder="15"></div></div>
      <div><label>Familles</label><div class="pk" id="pkCat"></div></div>
      <div><label>Sous-familles</label><div class="pk" id="pkSub"></div></div>
      <div class="two"><div><label>Marques</label><div class="pk" id="pkBrand"></div></div><div><label>Fournisseurs</label><div class="pk" id="pkSup"></div></div></div>
      <div><label>Groupes remise article</label><div class="pk" id="pkGrp"></div></div>
      <div class="two"><div><label for="fCode">Code contient</label><input type="text" id="fCode" maxlength="80" placeholder="Ex : BP-"></div><div><label for="fNm">Désignation contient</label><input type="text" id="fNm" maxlength="80" placeholder="Ex : plaquette"></div></div>
      <div class="two"><div><label for="fFrom">Valable à partir du (facultatif)</label><input type="date" id="fFrom"></div><div><label for="fTo">Jusqu'au (facultatif)</label><input type="date" id="fTo"></div></div>
      <label class="tg"><input type="checkbox" id="fAct" checked> Règle active</label>
      <div class="est" id="est">…</div>
    </div>
    <footer><button type="button" class="btn ghost" id="mdC">Annuler</button><button type="button" class="btn" id="mdS">Enregistrer</button></footer>
  </div></div>
</div>
@endsection
@section('scripts')
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var TOKEN = {!! json_encode(csrf_token()) !!}, PICK = {!! json_encode($pick) !!}, GROUPS = {!! json_encode($groups) !!}, CUR = {!! json_encode($current) !!}, RULES = {!! json_encode($rules) !!};
  var U = {store: {!! json_encode(route('discount_rules.store')) !!}, base: {!! json_encode(url('/remises/regles')) !!}, est: {!! json_encode(route('discount_rules.estimate')) !!}, sim: {!! json_encode(route('discount_rules.simulate')) !!}, cust: {!! json_encode(route('discount_rules.customers')) !!}};
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var norm = function (v) { return String(v || '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase(); };
  var fr = function (n, d) { return Number(n).toLocaleString('fr-FR', {minimumFractionDigits: d == null ? 2 : d, maximumFractionDigits: d == null ? 2 : d}); };
  function api(url, opt) {
    opt = opt || {}; opt.credentials = 'same-origin'; opt.headers = Object.assign({'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, opt.headers || {});
    return fetch(url, opt).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; j._ok = r.ok; return j; }); });
  }
  /* Sélecteur à choix multiples avec recherche (puces) */
  function picker(root, items, placeholder, onChange) {
    var sel = [], all = items, hl = 0;
    root.innerHTML = '<div class="pk-box"><span class="chips" style="display:contents"></span><input class="pk-in" type="text" autocomplete="off"></div><div class="pk-list"></div>';
    var box = root.querySelector('.pk-box'), chips = root.querySelector('.chips'), inp = root.querySelector('.pk-in'), list = root.querySelector('.pk-list');
    var nameOf = function (id) { for (var i = 0; i < all.length; i++) if (all[i].id === id) return all[i].name; return id; };
    function paintChips() {
      chips.innerHTML = sel.map(function (id) { return '<span class="pk-chip"><span title="' + esc(nameOf(id)) + '">' + esc(nameOf(id)) + '</span><button type="button" data-x="' + esc(id) + '" aria-label="Retirer">×</button></span>'; }).join('');
      inp.placeholder = sel.length ? '' : placeholder;
    }
    function matches() {
      var q = norm(inp.value), out = [];
      for (var i = 0; i < all.length && out.length < 60; i++) if (!q || norm(all[i].name).indexOf(q) !== -1) out.push(all[i]);
      return out;
    }
    function paintList() {
      var m = matches(); hl = Math.min(hl, Math.max(0, m.length - 1));
      list.innerHTML = m.length ? m.map(function (it, i) { var on = sel.indexOf(it.id) !== -1; return '<div class="pk-it' + (on ? ' sel' : '') + (i === hl ? ' hl' : '') + '" data-id="' + esc(it.id) + '"><i>' + (on ? '✓' : '') + '</i>' + esc(it.name) + '</div>'; }).join('') : '<div class="pk-empty">Aucun résultat</div>';
      list.classList.add('on');
    }
    function toggle(id) { var i = sel.indexOf(id); if (i === -1) sel.push(id); else sel.splice(i, 1); paintChips(); paintList(); onChange && onChange(); }
    box.addEventListener('mousedown', function (e) { if (e.target.closest('button[data-x]')) return; setTimeout(function () { inp.focus(); }, 0); });
    chips.addEventListener('click', function (e) { var b = e.target.closest('button[data-x]'); if (b) { toggle(b.getAttribute('data-x')); } });
    inp.addEventListener('focus', function () { hl = 0; paintList(); });
    inp.addEventListener('input', function () { hl = 0; paintList(); });
    inp.addEventListener('keydown', function (e) {
      var m = matches();
      if (e.key === 'ArrowDown') { e.preventDefault(); hl = Math.min(hl + 1, m.length - 1); paintList(); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); hl = Math.max(hl - 1, 0); paintList(); }
      else if (e.key === 'Enter') { e.preventDefault(); if (m[hl]) toggle(m[hl].id); }
      else if (e.key === 'Backspace' && !inp.value && sel.length) { toggle(sel[sel.length - 1]); }
      else if (e.key === 'Escape') { list.classList.remove('on'); }
    });
    list.addEventListener('mousedown', function (e) { e.preventDefault(); var it = e.target.closest('.pk-it'); if (it) toggle(it.getAttribute('data-id')); });
    document.addEventListener('mousedown', function (e) { if (!root.contains(e.target)) list.classList.remove('on'); });
    paintChips();
    return {
      get: function () { return sel.slice(); },
      set: function (ids) { sel = (ids || []).map(String); paintChips(); },
      setItems: function (its) { all = its; var ids = its.map(function (x) { return x.id; }); var n = sel.filter(function (id) { return ids.indexOf(id) !== -1; }); var changed = n.length !== sel.length; sel = n; paintChips(); if (changed && onChange) onChange(); }
    };
  }


  var pkCat = picker($('pkCat'), PICK.categories, 'Toutes les familles', function () {
    var c = pkCat.get(); pkSub.setItems(PICK.subcategories.filter(function (s) { return !c.length || c.indexOf(s.cat) !== -1; })); estSoon();
  });
  var pkSub = picker($('pkSub'), PICK.subcategories, 'Toutes les sous-familles', estSoon);
  var pkBrand = picker($('pkBrand'), PICK.brands, 'Toutes les marques', estSoon);
  var pkSup = picker($('pkSup'), PICK.suppliers, 'Tous les fournisseurs', estSoon);
  var pkGrp = picker($('pkGrp'), PICK.article_groups, 'Tous les groupes', estSoon);
  var pickers = {categories: pkCat, subcategories: pkSub, brands: pkBrand, suppliers: pkSup, article_groups: pkGrp};

  var editing = null, estT, estSeq = 0;
  function filters() {
    var f = {code_like: $('fCode').value.trim(), name_like: $('fNm').value.trim()};
    Object.keys(pickers).forEach(function (k) { f[k] = pickers[k].get(); });
    return f;
  }
  function estSoon() { clearTimeout(estT); estT = setTimeout(estimate, 350); }
  function estimate() {
    var my = ++estSeq, box = $('est');
    api(U.est, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({filters: filters()})}).then(function (j) {
      if (my !== estSeq) return;
      if (!j._ok) { box.className = 'est bad'; box.textContent = 'Impossible de compter les articles.'; return; }
      box.className = 'est' + (j.count === 0 ? ' bad' : '');
      box.innerHTML = (j.count === 0 ? 'Aucun article ne correspond à ces critères.' : (j.all ? 'Sans critère : la règle concerne ' : 'La règle concerne ') + '<b>' + j.count.toLocaleString('fr-FR') + '</b> article' + (j.count > 1 ? 's' : '') + (j.all ? ' (toute la gamme).' : '.')) + (j.sample.length ? '<small>' + j.sample.map(esc).join('<br>') + '</small>' : '');
    });
  }
  ['fCode', 'fNm'].forEach(function (id) { $(id).addEventListener('input', estSoon); });
  function open(rule) {
    editing = rule || null; $('mdT').textContent = rule ? 'Modifier la règle' : 'Nouvelle règle'; $('mdErr').style.display = 'none';
    $('fName').value = rule ? rule.name : ''; $('fRate').value = rule ? rule.rate : ''; $('fFrom').value = rule && rule.starts_at ? rule.starts_at : ''; $('fTo').value = rule && rule.ends_at ? rule.ends_at : '';
    $('fAct').checked = rule ? rule.active : true; $('fCode').value = rule ? rule.filters.code_like : ''; $('fNm').value = rule ? rule.filters.name_like : '';
    pkCat.set(rule ? rule.filters.categories : []); var cc = pkCat.get(); pkSub.setItems(PICK.subcategories.filter(function (s) { return !cc.length || cc.indexOf(s.cat) !== -1; }));
    ['subcategories', 'brands', 'suppliers', 'article_groups'].forEach(function (k) { pickers[k].set(rule ? rule.filters[k] : []); });
    $('ov').classList.add('on'); estimate(); setTimeout(function () { $('fName').focus(); }, 40);
  }
  function close() { $('ov').classList.remove('on'); }
  $('mdX').onclick = close; $('mdC').onclick = close;
  $('ov').addEventListener('mousedown', function (e) { if (e.target === $('ov')) close(); });
  if ($('newRule')) $('newRule').onclick = function () { open(null); };
  $('mdS').onclick = function () {
    var b = this, err = $('mdErr'); err.style.display = 'none'; b.disabled = true;
    var body = {discount_group_id: CUR, name: $('fName').value.trim(), rate: $('fRate').value, starts_at: $('fFrom').value || null, ends_at: $('fTo').value || null, active: $('fAct').checked ? 1 : 0, filters: filters()};
    api(editing ? U.base + '/' + editing.id : U.store, {method: editing ? 'PUT' : 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(body)}).then(function (j) {
      b.disabled = false;
      if (j._ok && j.ok) { location.reload(); return; }
      var m = j.message || 'Enregistrement impossible.'; if (j.errors) m = Object.keys(j.errors).map(function (k) { return j.errors[k][0]; }).join(' ');
      err.textContent = m; err.style.display = 'block';
    });
  };

  function paint() {
    var g = GROUPS.filter(function (x) { return x.id === CUR; })[0];
    if ($('gname') && g) $('gname').textContent = g.name + (g.mode === 'fixed' ? ' · taux fixe garanti' : '');
    var box = $('rules'); if (!box) return;
    if (!RULES.length) { box.innerHTML = '<div class="card empty"><b>Aucune règle pour ce groupe</b>Ajoutez par exemple « −15 % sur la marque X » ou « −10 % sur la famille Freinage ». Sans règle, le calcul habituel s\'applique.</div>'; return; }
    box.innerHTML = RULES.map(function (r) {
      var d = r.starts_at || r.ends_at ? '<span class="pill d">' + (r.starts_at ? 'du ' + r.starts_at.split('-').reverse().join('/') + ' ' : '') + (r.ends_at ? 'jusqu\'au ' + r.ends_at.split('-').reverse().join('/') : '') + '</span>' : '';
      return '<div class="card rule' + (r.active ? '' : ' off') + '" style="margin-bottom:10px" data-id="' + r.id + '"><div class="rate">−' + fr(r.rate, r.rate % 1 ? 2 : 0) + ' %<small>sur le tarif</small></div>' +
        '<div><h4>' + esc(r.name) + '</h4><div class="sm">' + esc(r.summary) + '</div><div class="meta"><span class="pill cnt">' + r.count.toLocaleString('fr-FR') + ' article' + (r.count > 1 ? 's' : '') + '</span>' + d + (r.active ? '' : '<span class="pill">désactivée</span>') + '</div></div>' +
        '<div class="acts"><button class="btn ghost" data-a="edit">Modifier</button><button class="btn ghost" data-a="tog">' + (r.active ? 'Désactiver' : 'Activer') + '</button><button class="btn bad" data-a="del">Supprimer</button></div></div>';
    }).join('');
  }
  if ($('rules')) $('rules').addEventListener('click', function (e) {
    var b = e.target.closest('button[data-a]'); if (!b) return; var card = b.closest('.rule'), id = +card.getAttribute('data-id'), r = RULES.filter(function (x) { return x.id === id; })[0];
    if (b.getAttribute('data-a') === 'edit') open(r);
    else if (b.getAttribute('data-a') === 'tog') api(U.base + '/' + id + '/basculer', {method: 'POST'}).then(function () { location.reload(); });
    else if (confirm('Supprimer la règle « ' + r.name + ' » ? Les prix des clients de ce groupe seront recalculés sans elle.')) api(U.base + '/' + id, {method: 'DELETE'}).then(function () { location.reload(); });
  });
  paint();

  /* Simulateur */
  var simCust = null, sT;
  $('simCust').addEventListener('input', function () {
    simCust = null; clearTimeout(sT); var q = this.value.trim(), lst = $('simLst');
    if (q.length < 2) { lst.classList.remove('on'); return; }
    sT = setTimeout(function () { api(U.cust + '?q=' + encodeURIComponent(q)).then(function (j) {
      lst.innerHTML = (j.results || []).map(function (c) { return '<div data-id="' + c.id + '">' + esc(c.text) + '</div>'; }).join('') || '<div>Aucun client</div>'; lst.classList.add('on'); }); }, 250);
  });
  $('simLst').addEventListener('mousedown', function (e) { var d = e.target.closest('div[data-id]'); if (!d) return; simCust = d.getAttribute('data-id'); $('simCust').value = d.textContent; this.classList.remove('on'); });
  $('simGo').onclick = function () {
    var res = $('simRes'); res.className = 'res on'; res.innerHTML = 'Calcul…';
    api(U.sim + '?code=' + encodeURIComponent($('simCode').value.trim()) + '&customer_id=' + encodeURIComponent(simCust || '')).then(function (j) {
      if (!j.ok) { res.innerHTML = '<div class="err" style="display:block">' + esc(j.message || 'Calcul impossible.') + '</div>'; return; }
      res.innerHTML = '<div style="font-size:.84rem;color:#6B7A99;margin-bottom:6px">' + esc(j.item) + '<br>' + esc(j.customer) + '</div><div class="big"><div>Tarif HT<b>' + fr(j.list_ht) + ' €</b></div><div>Remise<b>−' + fr(j.rate) + ' %</b></div><div>Prix client HT<b>' + fr(j.net_ht) + ' €</b></div></div><ol>' + j.steps.map(function (s) { return '<li>' + esc(s) + '</li>'; }).join('') + '</ol>';
    });
  };
})();
</script>
@endsection
