@extends('layouts.erp')
@section('title', 'Intégration stock — AZ ERP')
@section('head')
<style>
#sgx{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--ok:#0E9F6E;--warn:#B7791F;--bad:#C53030;color:var(--ink)}
#sgx *{box-sizing:border-box}
#sgx .hd{padding:14px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff}
#sgx .hd h1{margin:0;font-size:1.15rem}#sgx .hd p{margin:3px 0 0;font-size:.8rem;opacity:.82}
#sgx .wrap{padding:16px 22px 40px;background:var(--bg);min-height:calc(100vh - 140px);display:grid;gap:14px;max-width:1280px;margin:0 auto}
#sgx .card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 3px rgba(22,35,62,.05);padding:16px 18px}
#sgx .card h2{margin:0 0 4px;font-size:1rem;display:flex;gap:10px;align-items:center}
#sgx .card h2 i{font-style:normal;background:var(--bl);color:#fff;border-radius:50%;width:24px;height:24px;display:inline-grid;place-items:center;font-size:.78rem}
#sgx .card>p{margin:0 0 12px;font-size:.84rem;color:var(--mut)}
#sgx .btn{border:0;border-radius:10px;padding:10px 18px;font-weight:700;font-size:.88rem;cursor:pointer;background:var(--bl);color:#fff;text-decoration:none;display:inline-block}
#sgx .btn:hover{filter:brightness(1.08)}#sgx .btn.ghost{background:#fff;color:var(--bl);border:1.5px solid #BFD3FF}#sgx .btn.bad{background:#fff;color:var(--bad);border:1.5px solid #F3C4C4;padding:6px 12px;font-size:.8rem}
#sgx .btn.go{background:var(--ok)}#sgx .btn[disabled]{opacity:.45;cursor:not-allowed}
#sgx .modes{display:grid;grid-template-columns:1fr 1fr;gap:10px}@media(max-width:700px){#sgx .modes{grid-template-columns:1fr}}
#sgx .mode{display:block;border:2px solid var(--line);border-radius:12px;padding:12px 14px;cursor:pointer}
#sgx .mode input{display:none}#sgx .mode b{display:block;font-size:.95rem}#sgx .mode span{font-size:.8rem;color:var(--mut)}
#sgx .mode:has(input:checked){border-color:var(--bl);background:#EEF4FF}
#sgx .mode.on{border-color:var(--bl);background:#EEF4FF}
#sgx .opts{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px}@media(max-width:700px){#sgx .opts{grid-template-columns:1fr}}
#sgx label.f{display:block;font-size:.78rem;font-weight:700;color:var(--mut);margin-bottom:5px}
#sgx select,#sgx input[type=file]{width:100%;height:42px;border:1.5px solid var(--line);border-radius:10px;padding:0 10px;font-size:.88rem;background:#fff}
#sgx input[type=file]{padding:8px 10px;height:auto}
#sgx .chk{display:flex;gap:10px;align-items:flex-start;font-size:.86rem;padding:8px 0}#sgx .chk input{margin-top:3px}#sgx .chk small{display:block;color:var(--mut)}
#sgx .kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin:8px 0 12px}
#sgx .kpi{border:1px solid var(--line);border-radius:12px;padding:10px 12px;background:#F8FAFD}#sgx .kpi span{display:block;font-size:.74rem;color:var(--mut)}#sgx .kpi b{font-size:1.3rem}
#sgx .kpi.ok b{color:var(--ok)}#sgx .kpi.cr b{color:var(--bl)}#sgx .kpi.er b{color:var(--bad)}
#sgx .msg{padding:10px 14px;border-radius:10px;font-size:.86rem;margin:8px 0}#sgx .msg.w{background:#FFF6E0;border:1px solid #F1D79A;color:#7A4E00}#sgx .msg.e{background:#FFF1F1;border:1px solid #F3C4C4;color:var(--bad)}#sgx .msg.o{background:#E7F7EF;border:1px solid #BDE8D2;color:#067647}
#sgx .chips{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0 10px}
#sgx .chip{border:1.5px solid var(--line);background:#fff;border-radius:999px;padding:4px 12px;font-size:.78rem;font-weight:700;cursor:pointer;color:#4A5876}#sgx .chip.on{background:var(--bl);border-color:var(--bl);color:#fff}
#sgx .tw{overflow:auto;max-height:520px;border:1px solid var(--line);border-radius:12px}
#sgx table{width:100%;border-collapse:collapse;font-size:.83rem}#sgx th{position:sticky;top:0;background:#F1F5FB;text-align:left;padding:8px 10px;font-size:.75rem;color:#4A5876;white-space:nowrap}
#sgx td{padding:7px 10px;border-top:1px solid #EDF1F8;vertical-align:top}#sgx .r{text-align:right;white-space:nowrap}
#sgx .st{display:inline-block;border-radius:999px;padding:1px 9px;font-size:.72rem;font-weight:700}
#sgx .st.ok{background:#DDF7EC;color:#056644}#sgx .st.create{background:#E5EEFF;color:#1D4ED8}#sgx .st.error{background:#FFE4E4;color:#9B1C1C}#sgx .st.same{background:#EEF2F9;color:#4A5876}
#sgx .fl{display:inline-block;background:#FFF3D6;color:#8A5A00;border-radius:6px;padding:0 6px;font-size:.7rem;margin:2px 3px 0 0}
#sgx .up{color:var(--ok);font-weight:700}#sgx .dn{color:var(--bad);font-weight:700}
#sgx .bar{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:12px}#sgx .bar .sp{flex:1}
#sgx .badge{font-size:.72rem;font-weight:700;border-radius:999px;padding:1px 9px}#sgx .badge.applied{background:#DDF7EC;color:#056644}#sgx .badge.cancelled{background:#EEF2F9;color:#6B7A99}
#sgx .warnb{margin:0 0 4px;padding:12px 16px;background:#FFF6E0;border:1px solid #F1D79A;border-radius:12px;color:#7A4E00;font-size:.88rem}
</style>
@endsection
@section('content')
<div id="sgx">
  <div class="hd"><h1>Intégration stock</h1><p>Injectez le stock de votre ancien système : modèle Excel, aperçu ligne par ligne, puis application en un clic (annulable).</p></div>
  <div class="wrap">
    @unless($ready)<div class="warnb"><b>Une étape manque :</b> lancez <code>php artisan migrate</code> sur le serveur, puis rechargez cette page.</div>@endunless

    <section class="card">
      <h2><i>1</i>Préparez le fichier</h2>
      <p>Colonnes : <b>reference</b> et <b>quantite</b> (obligatoires), <b>magasin</b>, <b>designation</b>, <b>prix_achat</b>, <b>prix_vente</b> (facultatives). Les espaces, tirets, points et majuscules des références sont ignorés pour retrouver les articles.</p>
      <a class="btn ghost" href="{{ route('stock_integration.template') }}">Télécharger le modèle Excel</a>
    </section>

    <section class="card">
      <h2><i>2</i>Choisissez les options</h2>
      <div class="modes">
        <label class="mode on" id="mInit"><input type="radio" name="mode" value="init" checked><b>Initialiser les quantités</b><span>La quantité du fichier remplace le stock actuel (premier chargement, après inventaire).</span></label>
        <label class="mode" id="mAdd"><input type="radio" name="mode" value="add"><b>Ajouter à la quantité existante</b><span>La quantité du fichier s'ajoute au stock actuel (rattrapage, réception).</span></label>
      </div>
      <div class="opts">
        <div><label class="f" for="store">Magasin par défaut (lignes sans magasin)</label>
          <select id="store">@foreach($stores as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></div>
        <div>
          <label class="chk"><input type="checkbox" id="create"><span><b>Créer les articles inexistants</b><small>Nécessite une désignation dans le fichier. Sinon la ligne est refusée.</small></span></label>
          <label class="chk"><input type="checkbox" id="prices"><span><b>Mettre à jour les prix des articles existants</b><small>Prix d'achat / de vente du fichier. Les articles à prix net ne sont jamais modifiés.</small></span></label>
        </div>
      </div>
      <div class="opts" style="margin-top:12px">
        <div style="grid-column:1/-1">
          <label class="f">Comment retrouver l'article ?</label>
          <small style="display:block;color:#6B7A99;margin-bottom:6px">Toujours essayé dans cet ordre : référence identique (espaces, tirets, points et majuscules ignorés), code-barres, référence d'appel, puis les deux options ci-dessous.</small>
          <label class="chk"><input type="checkbox" id="subIn" checked><span><b>Réf. du système incluse dans celle du fichier</b><small>Ex. système « 0986AB1234 », fichier « BOSCH-0986AB1234-X ». La référence système la plus longue l'emporte.</small></span></label>
          <label class="chk"><input type="checkbox" id="subHas" checked><span><b>Réf. du fichier incluse dans celle du système</b><small>Ex. fichier « 0986AB », système « BOSCH0986AB1234 ».</small></span></label>
          <label class="f" for="subMin" style="margin-top:6px">Longueur minimale d'une référence pour ces deux options</label>
          <input type="number" id="subMin" value="5" min="3" max="20" style="width:90px"> <small style="color:#6B7A99">caractères (5 conseillé : plus court, trop de correspondances au hasard)</small>
          <small style="display:block;color:#6B7A99;margin-top:6px">Si une référence correspond à plusieurs articles, la ligne est refusée (jamais de choix au hasard). Les lignes rapprochées par sous-chaîne sont signalées dans l'aperçu (filtre « Avertissements »).</small>
        </div>
      </div>
    </section>

    <section class="card">
      <h2><i>3</i>Chargez le fichier et vérifiez</h2>
      <p>Rien n'est modifié tant que vous n'avez pas cliqué sur « Appliquer ».</p>
      <div style="display:grid;grid-template-columns:1fr auto;gap:10px;align-items:center"><input type="file" id="file" accept=".xlsx,.xls,.csv"><button class="btn" id="go" @unless($ready) disabled @endunless>Analyser le fichier</button></div>
      <div id="msg"></div>
      <div id="prev" style="display:none">
        <div class="kpis" id="kpis"></div>
        <div id="already"></div>
        <div class="chips" id="chips"></div>
        <div class="tw"><table><thead><tr><th>Ligne</th><th>Référence du fichier</th><th>Article</th><th>Magasin</th><th class="r">Avant</th><th class="r">Fichier</th><th class="r">Après</th><th>Statut</th></tr></thead><tbody id="rows"></tbody></table></div>
        <div class="bar"><button class="btn ghost" id="dlErr" style="display:none">Télécharger les lignes en erreur (CSV)</button><span class="sp"></span><button class="btn go" id="apply">Appliquer l'intégration</button></div>
      </div>
    </section>

    <section class="card">
      <h2>Historique des intégrations</h2>
      <p>Annuler un lot retire les écarts qu'il a appliqués (les ventes et réceptions faites depuis sont conservées) ; les articles qu'il avait créés sont désactivés.</p>
      @if(count($history))
      <div class="tw"><table><thead><tr><th>Lot</th><th>Date</th><th>Fichier</th><th>Mode</th><th class="r">Lignes</th><th class="r">Créés</th><th class="r">Écart total</th><th>Par</th><th>État</th><th></th></tr></thead><tbody>
        @foreach($history as $h)
          <tr><td><b>{{ $h->number }}</b></td><td>{{ \Carbon\Carbon::parse($h->created_at)->format('d/m/Y H:i') }}</td><td>{{ $h->file_name }}</td><td>{{ $h->mode === 'init' ? 'Initialisation' : 'Ajout' }}</td>
            <td class="r">{{ $h->lines_count }}</td><td class="r">{{ $h->created_count }}</td><td class="r">{{ number_format($h->qty_delta, 2, ',', ' ') }}</td><td>{{ $h->user }}</td>
            <td><span class="badge {{ $h->status }}">{{ $h->status === 'applied' ? 'Appliquée' : 'Annulée' }}</span></td>
            <td>@if($h->status === 'applied')<button class="btn bad" data-cancel="{{ $h->id }}" data-num="{{ $h->number }}">Annuler le lot</button>@endif</td></tr>
        @endforeach
      </tbody></table></div>
      @else<p style="margin:0">Aucune intégration pour l'instant.</p>@endif
    </section>
  </div>
</div>
@endsection
@section('scripts')
<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var TOKEN = {!! json_encode(csrf_token()) !!}, U = {prev: {!! json_encode(route('stock_integration.preview')) !!}, apply: {!! json_encode(route('stock_integration.apply')) !!}, cancel: {!! json_encode(url('/stock/integration')) !!}};
  var esc = function (v) { return String(v == null ? '' : v).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  var fr = function (n) { return Number(n).toLocaleString('fr-FR', {maximumFractionDigits: 2}); };
  var state = null, filter = 'all', choices = {}, doneKey = '{}';
  function post(url, fd, json) {
    var o = {method: 'POST', credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, body: json ? JSON.stringify(json) : fd};
    if (json) o.headers['Content-Type'] = 'application/json';
    return fetch(url, o).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; j._ok = r.ok; return j; }); });
  }
  function mode() { return document.querySelector('input[name=mode]:checked').value; }
  function opts() { return {mode: mode(), store_id: $('store').value, create: $('create').checked ? 1 : 0, prices: $('prices').checked ? 1 : 0, sub_in: $('subIn').checked ? 1 : 0, sub_has: $('subHas').checked ? 1 : 0, sub_min: $('subMin').value || 5, choices: choices}; }
  document.querySelectorAll('input[name=mode]').forEach(function (r) { r.addEventListener('change', function () { $('mInit').classList.toggle('on', mode() === 'init'); $('mAdd').classList.toggle('on', mode() === 'add'); invalidate(); }); });
  ['store', 'create', 'prices', 'subIn', 'subHas', 'subMin'].forEach(function (id) { $(id).addEventListener('change', invalidate); });
  $('file').addEventListener('change', invalidate);
  function invalidate() { state = null; choices = {}; doneKey = '{}'; $('prev').style.display = 'none'; $('msg').innerHTML = ''; }
  function msg(cls, t) { $('msg').innerHTML = t ? '<div class="msg ' + cls + '">' + t + '</div>' : ''; }

  $('go').onclick = function () {
    var f = $('file').files[0]; if (!f) { msg('e', 'Choisissez d\'abord un fichier.'); return; }
    var b = this; b.disabled = true; b.textContent = 'Analyse…'; msg('', '');
    var fd = new FormData(); fd.append('file', f); var o = opts(); delete o.choices; Object.keys(o).forEach(function (k) { fd.append(k, o[k]); });
    post(U.prev, fd).then(function (j) {
      b.disabled = false; b.textContent = 'Analyser le fichier';
      if (!j._ok || !j.ok) { var m = j.message || 'Analyse impossible.'; if (j.errors && !Array.isArray(j.errors)) m = Object.keys(j.errors).map(function (k) { return j.errors[k][0]; }).join(' '); msg('e', esc(m)); return; }
      state = j; filter = 'all'; paint();
    });
  };

  function paint() {
    var s = state.summary; $('prev').style.display = 'block';
    $('kpis').innerHTML = [['Lignes du fichier', s.rows, ''], ['À mettre à jour', s.ok, 'ok'], ['À créer', s.create, 'cr'], ['Déjà à jour', s.unchanged, ''], ['Rapprochées par sous-chaîne', s.fuzzy || 0, s.fuzzy ? 'cr' : ''], ['Erreurs (ignorées)', s.error, s.error ? 'er' : ''], ['Stock total', fr(s.before) + ' → ' + fr(s.after), '']]
      .map(function (k) { return '<div class="kpi ' + k[2] + '"><span>' + k[0] + '</span><b>' + k[1] + '</b></div>'; }).join('');
    $('already').innerHTML = state.already ? '<div class="msg w"><b>Ce fichier a déjà été intégré</b> (lot ' + esc(state.already.number) + ', ' + esc(state.already.date) + '). Le refaire en mode « Ajouter » doublerait les quantités. <label style="display:block;margin-top:6px"><input type="checkbox" id="force"> Je confirme vouloir le refaire</label></div>' : '';
    if ($('force')) $('force').addEventListener('change', gate);
    if (!$('redo')) { var rb = document.createElement('button'); rb.type = 'button'; rb.id = 'redo'; rb.className = 'btn'; rb.style.cssText = 'display:none;margin:8px 0'; $('chips').parentNode.insertBefore(rb, $('chips').nextSibling);
      rb.onclick = function () {
        var o = opts(); o.token = state.token; rb.disabled = true; rb.textContent = 'Recalcul…'; msg('', '');
        post(U.prev, null, o).then(function (j) {
          rb.disabled = false;
          if (!j._ok || !j.ok) { redo(); msg('e', esc(j.message || 'Recalcul impossible.')); return; }
          state = j; doneKey = JSON.stringify(choices); paint();
        });
      }; }
    chips();
    rows(); redo(); $('dlErr').style.display = state.errors.length ? '' : 'none'; gate();
  }
  function chips() {
    var cnt = {all: state.lines.length, ok: 0, create: 0, error: 0, warn: 0, same: 0};
    state.lines.forEach(function (l) { cnt[l.status]++; if (l.flags.length) cnt.warn++; });
    $('chips').innerHTML = [['all', 'Tout'], ['ok', 'À mettre à jour'], ['create', 'À créer'], ['error', 'Erreurs'], ['warn', 'Avertissements'], ['same', 'Inchangés']].map(function (c) { return '<button type="button" class="chip' + (filter === c[0] ? ' on' : '') + '" data-f="' + c[0] + '">' + c[1] + ' (' + cnt[c[0]] + ')</button>'; }).join('') + (state.truncated ? '<span style="font-size:.78rem;color:#6B7A99;align-self:center">Affichage limité aux 800 premières lignes (erreurs d\'abord)</span>' : '');
    rows();
  }
  // ligne ambiguë : liste des articles possibles, on clique celui qui convient puis « Recalculer »
  function pick(l) {
    if (l.status !== 'error' || !l.cands || !l.cands.length || !l.line) return '';
    var cur = choices[l.line] || '';
    return '<div style="margin-top:6px"><select class="pk" data-line="' + l.line + '" style="max-width:100%;font-size:.8rem;padding:3px 6px;border:1px solid #c9d2e6;border-radius:6px"><option value="">Choisir l\u2019article…</option>' +
      l.cands.map(function (c) { return '<option value="' + c.id + '"' + (String(cur) === String(c.id) ? ' selected' : '') + '>' + esc(c.code + ' — ' + c.name + (c.brand ? ' (' + c.brand + ')' : '')) + '</option>'; }).join('') + '</select></div>';
  }
  function nChoices() { return Object.keys(choices).length; }
  function redo() {
    var b = $('redo'); if (!b) return; var n = nChoices();
    b.style.display = n && JSON.stringify(choices) !== doneKey ? '' : 'none'; b.textContent = 'Recalculer avec mes ' + n + ' choix';
  }
  document.addEventListener('change', function (e) {
    var t = e.target; if (!t.classList || !t.classList.contains('pk')) return;
    if (t.value) choices[t.getAttribute('data-line')] = t.value; else delete choices[t.getAttribute('data-line')];
    redo();
  });
  function rows() {
    var L = state.lines.filter(function (l) { return filter === 'all' || (filter === 'warn' ? l.flags.length : l.status === filter); });
    $('rows').innerHTML = L.map(function (l) {
      var d = l.after - l.before, dc = d > 0 ? 'up' : (d < 0 ? 'dn' : '');
      return '<tr><td>' + l.rows.slice(0, 3).join(', ') + (l.rows.length > 3 ? '…' : '') + '</td><td><b>' + esc(l.ref) + '</b></td><td>' + (l.new ? '<i>Nouvel article</i><br>' + esc(l.name) : (l.code ? '<b>' + esc(l.code) + '</b><br>' + esc(l.name) : '—')) + '</td><td>' + esc(l.store || '—') + '</td>' +
        '<td class="r">' + (l.status === 'error' ? '—' : fr(l.before)) + '</td><td class="r">' + fr(l.qty_file) + '</td><td class="r ' + dc + '">' + (l.status === 'error' ? '—' : fr(l.after)) + '</td>' +
        '<td><span class="st ' + l.status + '">' + (l.status === 'ok' ? 'À mettre à jour' : (l.status === 'create' ? 'À créer' : (l.status === 'same' ? 'Inchangé' : 'Erreur'))) + '</span>' + (l.status === 'error' ? '<div style="font-size:.76rem;color:#9B1C1C">' + esc(l.message) + '</div>' : '') + pick(l) + '<div>' + l.flags.map(function (f) { return '<span class="fl">' + esc(f) + '</span>'; }).join('') + '</div></td></tr>';
    }).join('') || '<tr><td colspan="8" style="text-align:center;color:#6B7A99;padding:20px">Aucune ligne.</td></tr>';
  }
  $('chips').addEventListener('click', function (e) { var b = e.target.closest('.chip'); if (!b) return; filter = b.getAttribute('data-f'); chips(); });
  function gate() { var s = state.summary, n = s.ok + s.create; var needForce = state.already && !($('force') && $('force').checked); $('apply').disabled = n === 0 || needForce; $('apply').textContent = n ? 'Appliquer l\'intégration (' + n + ' ligne' + (n > 1 ? 's' : '') + ')' : 'Rien à appliquer'; }

  $('dlErr').onclick = function () {
    var csv = '﻿ligne;reference;quantite;raison\r\n' + state.errors.map(function (l) { return [l.rows.join(','), l.ref, l.qty_file, l.message].map(function (v) { return '"' + String(v).replace(/"/g, '""') + '"'; }).join(';'); }).join('\r\n');
    var a = document.createElement('a'); a.href = URL.createObjectURL(new Blob([csv], {type: 'text/csv;charset=utf-8'})); a.download = 'references_a_traiter.csv'; a.click();
  };
  $('apply').onclick = function () {
    var s = state.summary, n = s.ok + s.create;
    var t = (mode() === 'init' ? 'INITIALISER' : 'AJOUTER') + ' le stock de ' + n + ' ligne(s)' + (s.create ? ', dont ' + s.create + ' article(s) à créer' : '') + (s.error ? '.\n' + s.error + ' ligne(s) en erreur seront ignorées' : '') + '.\n\nConfirmer ?';
    if (!confirm(t)) return;
    var b = this; b.disabled = true; b.textContent = 'Application en cours…';
    var o = opts(); o.token = state.token; o.force = $('force') && $('force').checked ? 1 : 0;
    post(U.apply, null, o).then(function (j) {
      if (!j._ok || !j.ok) { b.disabled = false; gate(); msg('e', esc(j.message || 'Intégration impossible.')); return; }
      $('prev').style.display = 'none';
      $('msg').innerHTML = '<div class="msg o"><b>Lot ' + esc(j.number) + ' appliqué :</b> ' + j.lines + ' ligne(s), ' + j.created + ' article(s) créé(s), écart total ' + fr(j.delta) + '. <a href="" onclick="location.reload();return false">Actualiser l\'historique</a></div>';
      state = null;
    });
  };
  document.querySelectorAll('[data-cancel]').forEach(function (b) {
    b.onclick = function () {
      if (!confirm('Annuler le lot ' + b.getAttribute('data-num') + ' ?\nLes écarts de stock qu\'il a appliqués seront retirés.')) return;
      b.disabled = true;
      post(U.cancel + '/' + b.getAttribute('data-cancel') + '/annuler', null, {}).then(function (j) {
        if (!j._ok || !j.ok) { b.disabled = false; alert(j.message || 'Annulation impossible.'); return; }
        alert('Lot annulé : ' + j.reverted + ' ligne(s) corrigée(s), ' + j.deactivated + ' article(s) désactivé(s)' + (j.negative ? ', ' + j.negative + ' stock(s) devenu(s) négatif(s) (ventes faites depuis)' : '') + '.');
        location.reload();
      });
    };
  });
})();
</script>
@endsection
