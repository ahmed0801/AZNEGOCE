<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>NEGOBOT — assistant AZ NEGOCE</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
:root{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--navy:#16233E}
*{box-sizing:border-box}
html,body{height:100%;margin:0}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:var(--ink);background:var(--bg);display:flex;flex-direction:column}
.hd{flex:0 0 auto;display:flex;align-items:center;gap:12px;padding:12px 16px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;padding-top:calc(12px + env(safe-area-inset-top))}
.hd .av{width:38px;height:38px;border-radius:12px;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;font-size:1.1rem}
.hd h1{margin:0;font-size:1.02rem;letter-spacing:.01em}.hd p{margin:1px 0 0;font-size:.74rem;opacity:.78}
.hd .sp{flex:1}
.ib{background:rgba(255,255,255,.14);color:#fff;border:0;border-radius:10px;height:38px;min-width:38px;padding:0 11px;font-size:.82rem;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;gap:6px;text-decoration:none}
.ib:hover{background:rgba(255,255,255,.24)}
#msgs{flex:1 1 auto;overflow-y:auto;padding:16px 14px 8px;scroll-behavior:smooth}
.w{max-width:820px;margin:0 auto}
.m{display:flex;margin:0 0 14px}
.m.u{justify-content:flex-end}
.b{max-width:88%;padding:10px 14px;border-radius:16px;font-size:.93rem;line-height:1.5;overflow-wrap:anywhere}
.u .b{background:var(--bl);color:#fff;border-bottom-right-radius:5px;white-space:pre-wrap}
.a .b{background:#fff;border:1px solid var(--line);border-bottom-left-radius:5px;box-shadow:0 2px 10px rgba(30,45,74,.05)}
.a .b>:first-child{margin-top:0}.a .b>:last-child{margin-bottom:0}
.a .b p{margin:.45em 0}.a .b ul,.a .b ol{margin:.45em 0;padding-left:1.25em}.a .b li{margin:.15em 0}
.a .b h3,.a .b h4{margin:.8em 0 .3em;font-size:.98rem}
.a .b code{background:#EEF2F8;border-radius:5px;padding:1px 5px;font-size:.86em}
.a .b pre{background:#0F1B33;color:#E6EDF8;border-radius:10px;padding:10px 12px;overflow:auto;font-size:.82rem}
.a .b pre code{background:none;padding:0;color:inherit}
.a .b a{color:var(--bl)}
.a .b .tw{overflow-x:auto;margin:.5em 0}
.a .b table{border-collapse:collapse;font-size:.84rem;min-width:100%}
.a .b th{background:#F1F5FB;text-align:left;font-weight:700}
.a .b th,.a .b td{border:1px solid var(--line);padding:5px 9px;white-space:nowrap}
.a .b td.n,.a .b th.n{text-align:right}
.meta{display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:8px;font-size:.72rem;color:var(--mut)}
.meta .t{background:#EEF4FF;color:#1D4ED8;border-radius:999px;padding:2px 9px;font-weight:700}
.meta button{border:0;background:none;color:var(--mut);cursor:pointer;font-size:.74rem;padding:2px 4px}
.meta button:hover{color:var(--bl)}
.err .b{background:#FEECEC;border-color:#F8C9C9;color:#9B1C1C}
.ty .b{color:var(--mut);display:flex;gap:9px;align-items:center}
.dots i{display:inline-block;width:7px;height:7px;border-radius:50%;background:#9FB4D8;margin-right:3px;animation:bl 1s infinite}
.dots i:nth-child(2){animation-delay:.15s}.dots i:nth-child(3){animation-delay:.3s}
@keyframes bl{0%,80%,100%{opacity:.25;transform:translateY(0)}40%{opacity:1;transform:translateY(-3px)}}
.hello{text-align:center;margin:26px auto 8px;max-width:520px}
.hello .big{width:58px;height:58px;border-radius:18px;margin:0 auto 12px;background:linear-gradient(135deg,#1E3A6B,#2563EB);color:#fff;display:flex;align-items:center;justify-content:center;font-size:1.5rem}
.hello h2{margin:0 0 4px;font-size:1.15rem}.hello p{margin:0;color:var(--mut);font-size:.88rem;line-height:1.45}
.chips{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:16px auto 6px;max-width:760px}
.chip{border:1.5px solid var(--line);background:#fff;color:var(--ink);border-radius:999px;padding:8px 13px;font-size:.82rem;cursor:pointer;text-align:left}
.chip:hover{border-color:var(--bl);color:var(--bl)}
.cp{flex:0 0 auto;padding:8px 12px calc(10px + env(safe-area-inset-bottom));background:linear-gradient(to top,var(--bg) 70%,transparent)}
.cb{max-width:820px;margin:0 auto;display:flex;gap:8px;align-items:flex-end;background:#fff;border:1.5px solid var(--line);border-radius:18px;padding:6px 6px 6px 14px;box-shadow:0 6px 24px rgba(30,45,74,.08)}
.cb:focus-within{border-color:var(--bl)}
.cb textarea{flex:1;border:0;outline:0;resize:none;font:inherit;font-size:.95rem;max-height:140px;padding:9px 0;background:transparent;color:var(--ink)}
.cb button{flex:0 0 auto;border:0;border-radius:12px;width:42px;height:42px;cursor:pointer;font-size:1rem}
#mic{background:#EEF2F8;color:var(--ink)}#mic.rec{background:#E5484D;color:#fff;animation:pu 1.2s infinite}
@keyframes pu{50%{opacity:.6}}
#send{background:var(--bl);color:#fff}#send:disabled{opacity:.45;cursor:default}
.ft{max-width:820px;margin:6px auto 0;text-align:center;font-size:.68rem;color:var(--mut)}
.setup{max-width:560px;margin:18px auto;background:#FFF7E6;border:1px solid #FBD58A;border-radius:14px;padding:14px 16px;font-size:.88rem;color:#7A4E00;line-height:1.5}
.setup code{background:#fff;border-radius:5px;padding:1px 5px}
body.embed .back{display:none}
.xb{display:none}body.embed .xb{display:inline-flex}
.ctxbar{max-width:820px;margin:0 auto 6px;display:none;align-items:center;gap:8px;font-size:.76rem;color:var(--mut)}
.ctxbar.on{display:flex}.ctxbar .cc{display:inline-flex;align-items:center;gap:6px;background:#EAF1FF;color:#1E3A6B;border-radius:999px;padding:4px 6px 4px 10px;max-width:62%;flex:0 1 auto;overflow:hidden}
.ctxbar .cc span{white-space:nowrap;overflow:hidden;text-overflow:ellipsis}.ctxbar .cc button{border:0;background:rgba(30,58,107,.12);color:#1E3A6B;width:18px;height:18px;border-radius:50%;cursor:pointer;font-size:.7rem;line-height:1;flex:0 0 auto}
.ctxbar .qs{flex:1;min-width:0;display:flex;gap:6px;overflow-x:auto;scrollbar-width:none}.ctxbar .qs button{white-space:nowrap;border:1px solid var(--line);background:#fff;color:var(--ink);border-radius:999px;padding:4px 10px;font-size:.74rem;cursor:pointer}
.ctxbar .qs button:hover{border-color:var(--bl);color:var(--bl)}
.pal{max-width:820px;margin:0 auto 6px;background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 10px 30px rgba(30,45,74,.14);overflow:hidden;display:none}
.pal.on{display:block}.pal button{display:flex;gap:10px;align-items:baseline;width:100%;text-align:left;border:0;background:none;padding:9px 14px;cursor:pointer;font:inherit;color:var(--ink)}
.pal button b{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.84rem;color:var(--bl);min-width:92px}.pal button span{font-size:.8rem;color:var(--mut)}
.pal button.sel,.pal button:hover{background:#EEF4FF}
.pulse{display:flex;flex-wrap:wrap;gap:8px;justify-content:center;margin:12px 0 2px}
.pulse button{border:0;border-radius:12px;padding:8px 12px;font-size:.8rem;cursor:pointer;font-weight:600;display:inline-flex;gap:7px;align-items:center}
.pulse .warn{background:#FFF3DC;color:#8A5A00}.pulse .bad{background:#FFE7E7;color:#9B1C1C}.pulse .info{background:#E6F0FF;color:#1E3A6B}
.pulse button b{font-size:.95rem}
.chip.cmd{border-style:dashed}
</style>
</head>
<body class="{{ $embed ? 'embed' : '' }}">
<div class="hd">
  <div class="av"><i class="fas fa-robot"></i></div>
  <div><h1>NEGOBOT</h1><p>Assistant ERP en lecture seule · recherche web</p></div>
  <span class="sp"></span>
  <button class="ib" type="button" id="new" title="Nouvelle conversation"><i class="fas fa-plus"></i><span class="lbl"> Nouvelle</span></button>
 @if($embed)<button class="ib xb" type="button" id="expand" title="Agrandir / réduire" aria-label="Agrandir ou réduire"><i class="fas fa-expand-alt"></i></button>
  <button class="ib" type="button" id="close" title="Fermer" aria-label="Fermer"><i class="fas fa-times"></i></button>
  @else<a class="ib back" href="{{ url('/dashboard') }}"><i class="fas fa-arrow-left"></i><span class="lbl"> ERP</span></a>@endif
</div>

<div id="msgs"><div class="w" id="list"></div></div>

<div class="cp">
  <div class="pal" id="pal" role="listbox" aria-label="Commandes rapides"></div>
  <div class="ctxbar" id="ctxbar"><span class="cc" id="ctxchip"><i class="fas fa-map-marker-alt"></i><span id="ctxtxt"></span><button type="button" id="ctxoff" title="Ne pas tenir compte de cette page" aria-label="Ignorer la page">✕</button></span><div class="qs" id="ctxqs"></div></div>
  <div class="cb">
    <textarea id="q" rows="1" placeholder="Question, ou / pour les commandes rapides" maxlength="4000" autocomplete="off"></textarea>
    <button type="button" id="mic" title="Dicter" aria-label="Dicter la question" style="display:none"><i class="fas fa-microphone"></i></button>
    <button type="button" id="send" title="Envoyer" aria-label="Envoyer"><i class="fas fa-paper-plane"></i></button>
  </div>
  <div class="ft">NEGOBOT consulte l'ERP sans rien modifier. Vérifiez les compatibilités véhicule avant de vendre.</div>
</div>

<script>
(function () {
  var $ = function (id) { return document.getElementById(id); };
  var TOKEN = document.querySelector('meta[name=csrf-token]').content, URL_ASK = {!! json_encode(route('negobot.ask')) !!};
  var KEY = 'negobot_{{ $user->id }}', CHIPS = {!! json_encode($chips) !!}, CONFIGURED = {{ $configured ? 'true' : 'false' }}, NAME = {!! json_encode(\Illuminate\Support\Str::before($user->name, ' ')) !!};
  var COMMANDS = {!! json_encode($commands ?? []) !!}, PULSE = {!! json_encode(\Illuminate\Support\Facades\Route::has('negobot.pulse') ? route('negobot.pulse') : null) !!};
  var ctxData = null, ctxOn = true;
  var list = $('list'), msgs = $('msgs'), q = $('q'), send = $('send'), busy = false, hist = [];
  try { hist = JSON.parse(localStorage.getItem(KEY) || '[]').slice(-40); } catch (e) { hist = []; }

  var esc = function (s) { return String(s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };

  /* Markdown simplifié (échappé d'abord : aucun HTML venant du modèle n'est interprété) */
  function inline(t) {
    t = esc(t);
    t = t.replace(/`([^`]+)`/g, '<code>$1</code>');
    t = t.replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>').replace(/(^|[^*])\*([^*\s][^*]*)\*/g, '$1<em>$2</em>');
    t = t.replace(/\[([^\]]+)\]\(((?:https?:\/\/|\/)[^\s)]+)\)/g, function (m, a, u) { return '<a href="' + u + '" target="_blank" rel="noopener noreferrer">' + a + '</a>'; });
    t = t.replace(/\[([^\]]+)\]\([^)]*\)/g, '$1');   // lien invalide inventé par le modèle : on garde seulement le texte
    return t;
  }
  function md(src) {
    var lines = String(src).replace(/\r/g, '').split('\n'), out = [], i = 0, ul = null;
    var close = function () { if (ul) { out.push('</' + ul + '>'); ul = null; } };
    while (i < lines.length) {
      var l = lines[i];
      if (/^```/.test(l)) { close(); var code = []; i++; while (i < lines.length && !/^```/.test(lines[i])) code.push(lines[i++]); i++; out.push('<pre><code>' + esc(code.join('\n')) + '</code></pre>'); continue; }
      if (/^\s*\|.*\|\s*$/.test(l) && i + 1 < lines.length && /^\s*\|?\s*:?-{2,}/.test(lines[i + 1])) {
        close(); var rows = []; while (i < lines.length && /^\s*\|.*\|\s*$/.test(lines[i])) rows.push(lines[i++]);
        var cells = function (r) { return r.trim().replace(/^\||\|$/g, '').split('|').map(function (c) { return c.trim(); }); };
        var head = cells(rows[0]), body = rows.slice(2).map(cells);
        var isNum = function (v) { return /^[-+]?[\d\s.,]+\s*(€|%|h|j)?$/.test(v) && /\d/.test(v); };
        out.push('<div class="tw"><table><thead><tr>' + head.map(function (h) { return '<th>' + inline(h) + '</th>'; }).join('') + '</tr></thead><tbody>'
          + body.map(function (r) { return '<tr>' + r.map(function (c) { return '<td' + (isNum(c) ? ' class="n"' : '') + '>' + inline(c) + '</td>'; }).join('') + '</tr>'; }).join('') + '</tbody></table></div>');
        continue;
      }
      var h = l.match(/^#{1,4}\s+(.*)/); if (h) { close(); out.push('<h3>' + inline(h[1]) + '</h3>'); i++; continue; }
      var bu = l.match(/^\s*[-*•]\s+(.*)/), nu = l.match(/^\s*\d+[.)]\s+(.*)/);
      if (bu || nu) { var tag = bu ? 'ul' : 'ol'; if (ul !== tag) { close(); out.push('<' + tag + '>'); ul = tag; } out.push('<li>' + inline((bu || nu)[1]) + '</li>'); i++; continue; }
      close();
      if (/^\s*$/.test(l)) { i++; continue; }
      var para = [l]; i++; while (i < lines.length && !/^\s*$/.test(lines[i]) && !/^(#{1,4}\s|```|\s*[-*•]\s|\s*\d+[.)]\s|\s*\|)/.test(lines[i])) para.push(lines[i++]);
      out.push('<p>' + inline(para.join('\n')).replace(/\n/g, '<br>') + '</p>');
    }
    close(); return out.join('');
  }

  function save() { try { localStorage.setItem(KEY, JSON.stringify(hist.slice(-40))); } catch (e) {} }
  function scroll() { msgs.scrollTop = msgs.scrollHeight; }
  function addMsg(role, text, extra) {
    var d = document.createElement('div'); d.className = 'm ' + (role === 'user' ? 'u' : 'a') + (extra && extra.err ? ' err' : '');
    var b = document.createElement('div'); b.className = 'b';
    if (role === 'user') b.textContent = text; else b.innerHTML = md(text);
    if (role !== 'user' && !(extra && extra.err)) {
      var m = document.createElement('div'); m.className = 'meta';
      ((extra && extra.tools) || []).forEach(function (t) { var s = document.createElement('span'); s.className = 't'; s.textContent = t; m.appendChild(s); });
      var c = document.createElement('button'); c.type = 'button'; c.innerHTML = '<i class="far fa-copy"></i> Copier';
      c.onclick = function () { try { navigator.clipboard.writeText(text); c.textContent = 'Copié'; setTimeout(function () { c.innerHTML = '<i class="far fa-copy"></i> Copier'; }, 1400); } catch (e) {} };
      m.appendChild(c); b.appendChild(m);
    }
    d.appendChild(b); list.appendChild(d); scroll(); return d;
  }
  function hello() {
    list.innerHTML = '';
    var h = document.createElement('div'); h.className = 'hello';
    h.innerHTML = '<div class="big"><i class="fas fa-robot"></i></div><h2>Bonjour ' + esc(NAME) + ' !</h2><p>Je consulte l\'ERP pour vous (articles, stock, clients, documents, ventes) et je peux chercher sur internet : références, équivalences, diagnostics.</p>';
    list.appendChild(h);
    if (!CONFIGURED) { var s = document.createElement('div'); s.className = 'setup'; s.innerHTML = '<b>Activation requise.</b> Ajoutez dans le fichier <code>.env</code> du serveur <code>NEGOBOT_PROVIDER=gemini</code> et <code>NEGOBOT_API_KEY=…</code> (clé gratuite), puis <code>php artisan config:clear</code>.'; list.appendChild(s); }
    if (PULSE) {
      var pu = document.createElement('div'); pu.className = 'pulse'; list.appendChild(pu);
      fetch(PULSE, {credentials: 'same-origin', headers: {'Accept': 'application/json'}}).then(function (r) { return r.ok ? r.json() : null; }).then(function (j) {
        if (!j || !j.items || !pu.isConnected) return;
        j.items.forEach(function (i) { var bt = document.createElement('button'); bt.type = 'button'; bt.className = i.tone; bt.innerHTML = '<b>' + i.n + '</b> ' + esc(i.label); bt.onclick = function () { q.value = i.cmd; ask(); }; pu.appendChild(bt); });
      }).catch(function () {});
    }
    var c = document.createElement('div'); c.className = 'chips';
    [{t: '/briefing', l: '⚡ Le point du jour'}].concat(CHIPS.map(function (t) { return {t: t, l: t}; })).forEach(function (o) { var t = o.t; var b = document.createElement('button'); b.type = 'button'; b.className = 'chip' + (t[0] === '/' ? ' cmd' : ''); b.textContent = o.l; b.onclick = function () { q.value = t; q.focus(); var p = t.indexOf('…'); if (p > -1) q.setSelectionRange(p, p + 1); else ask(); fit(); }; c.appendChild(b); });
    list.appendChild(c);
  }
  function render() {
    if (!hist.length) { hello(); return; }
    list.innerHTML = ''; hist.forEach(function (m) { addMsg(m.role, m.content, {tools: m.tools}); });
  }
  function fit() { q.style.height = 'auto'; q.style.height = Math.min(140, q.scrollHeight) + 'px'; }
  var tips = ['Je consulte l\'ERP…', 'Je croise les données…', 'Je prépare la réponse…'];
  function ask() {
    var text = q.value.trim(); if (!text || busy) return;
    busy = true; send.disabled = true; q.value = ''; fit();
    if (!hist.length) list.innerHTML = '';
    hist.push({role: 'user', content: text}); addMsg('user', text); save();
    var ty = document.createElement('div'); ty.className = 'm a ty'; ty.innerHTML = '<div class="b"><span class="dots"><i></i><i></i><i></i></span><span id="tt">' + tips[0] + '</span></div>'; list.appendChild(ty); scroll();
    var n = 0, iv = setInterval(function () { var t = $('tt'); if (t) t.textContent = tips[Math.min(++n, tips.length - 1)]; }, 4500);
    var payload = hist.map(function (m) { return {role: m.role, content: m.content}; });
    fetch(URL_ASK, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': TOKEN, 'X-Requested-With': 'XMLHttpRequest'}, body: JSON.stringify({messages: payload, context: (ctxOn && ctxData && text.charAt(0) !== '/') ? ctxData : undefined})})
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.message || (r.status === 419 ? 'Session expirée : rechargez la page.' : 'Erreur ' + r.status)); return j; }); })
      .then(function (j) { hist.push({role: 'assistant', content: j.answer, tools: j.tools}); save(); ty.remove(); addMsg('assistant', j.answer, {tools: j.tools}); })
      .catch(function (e) { hist.pop(); save(); ty.remove(); addMsg('assistant', e.message || 'NEGOBOT n\'a pas pu répondre.', {err: true}); q.value = text; fit(); })
      .then(function () { clearInterval(iv); busy = false; send.disabled = false; q.focus(); });
  }
  send.onclick = ask;
  q.addEventListener('keydown', function (e) { if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); ask(); } });
  q.addEventListener('input', fit);
  $('new').onclick = function () { if (busy) return; hist = []; save(); render(); q.focus(); };
  if ($('close')) $('close').onclick = function () { try { parent.postMessage('negobot:close', location.origin); } catch (e) {} };

  // dictée vocale (si le navigateur la propose)
  var SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  if (SR) {
    var mic = $('mic'), rec = null; mic.style.display = '';
    mic.onclick = function () {
      if (rec) { rec.stop(); return; }
      rec = new SR(); rec.lang = 'fr-FR'; rec.interimResults = true; rec.continuous = false; var base = q.value ? q.value + ' ' : '';
      rec.onresult = function (e) { var t = ''; for (var i = 0; i < e.results.length; i++) t += e.results[i][0].transcript; q.value = base + t; fit(); };
      rec.onend = function () { rec = null; mic.classList.remove('rec'); q.focus(); };
      rec.onerror = function () { rec = null; mic.classList.remove('rec'); };
      mic.classList.add('rec'); try { rec.start(); } catch (e) { rec = null; mic.classList.remove('rec'); }
    };
  }

  /* Palette de commandes « / » */
  var pal = $('pal'), palIdx = 0, palList = [];
  function palUpdate() {
    var v = q.value, m = v.match(/^\/(\S*)$/);
    if (!m || !COMMANDS.length) { pal.classList.remove('on'); palList = []; return; }
    var f = m[1].toLowerCase(); palList = COMMANDS.filter(function (c) { return c.cmd.slice(1).toLowerCase().indexOf(f) === 0; });
    if (!palList.length) { pal.classList.remove('on'); return; }
    palIdx = Math.min(palIdx, palList.length - 1); pal.innerHTML = '';
    palList.forEach(function (c, i) { var bt = document.createElement('button'); bt.type = 'button'; bt.className = i === palIdx ? 'sel' : ''; bt.setAttribute('role', 'option'); bt.innerHTML = '<b>' + esc(c.cmd.trim()) + '</b><span>' + esc(c.desc) + '</span>';
      bt.onmousedown = function (e) { e.preventDefault(); palPick(c); }; pal.appendChild(bt); });
    pal.classList.add('on');
  }
  function palPick(c) { pal.classList.remove('on'); if (/\s$/.test(c.cmd)) { q.value = c.cmd; q.focus(); fit(); } else { q.value = c.cmd; ask(); } }
  q.addEventListener('input', function () { palIdx = 0; palUpdate(); });
  q.addEventListener('keydown', function (e) {
    if (!pal.classList.contains('on') || !palList.length) return;
    if (e.key === 'ArrowDown') { e.preventDefault(); palIdx = (palIdx + 1) % palList.length; palUpdate(); }
    else if (e.key === 'ArrowUp') { e.preventDefault(); palIdx = (palIdx - 1 + palList.length) % palList.length; palUpdate(); }
    else if ((e.key === 'Enter' && !e.shiftKey) || e.key === 'Tab') { var typed = q.value.trim().toLowerCase(), c = palList[palIdx]; if (typed !== c.cmd.trim().toLowerCase() || /\s$/.test(c.cmd)) { e.preventDefault(); e.stopImmediatePropagation(); palPick(c); } }
    else if (e.key === 'Escape') { pal.classList.remove('on'); }
  }, true);

  /* Page ouverte : le bouton flottant envoie le contexte (page, titre, texte sélectionné) */
  function pageName(path) {
    var m = [[/^\/articles/, 'Articles'], [/^\/customers/, 'Clients'], [/^\/sales/, 'Ventes'], [/^\/delivery_notes/, 'Bons de livraison'], [/^\/salesinvoices|^\/invoices/, 'Factures'], [/^\/purchases/, 'Achats'], [/^\/receptions/, 'Réceptions'], [/^\/inventaires/, 'Inventaires'], [/^\/devis/, 'Devis'], [/^\/dashboard/, 'Tableau de bord']];
    for (var i = 0; i < m.length; i++) if (m[i][0].test(path)) return m[i][1]; return null;
  }
  var CTXQ = {'Articles': ['Résume cet article (stock, ventes, équivalents)', 'Y a-t-il un équivalent en stock ?'], 'Clients': ['Fais le point sur ce client', 'Ce client a-t-il des impayés ?'], 'Bons de livraison': ['Quels BL sont à préparer ?'], 'Devis': ['Quels devis sont en attente ?'], 'Factures': ['Quelles factures sont en retard ?'], 'Inventaires': ['Quels articles sont sous le seuil ?'], 'Tableau de bord': ['/briefing']};
  function showCtx() {
    var bar = $('ctxbar'); if (!ctxData || !ctxData.path) { bar.classList.remove('on'); return; }
    var nm = pageName(ctxData.path), txt = ctxData.sel ? '« ' + ctxData.sel.slice(0, 40) + (ctxData.sel.length > 40 ? '…' : '') + ' »' : (nm ? nm + (ctxData.title && ctxData.title.toLowerCase().indexOf(nm.toLowerCase()) < 0 ? ' · ' + ctxData.title.slice(0, 40) : '') : (ctxData.title || ctxData.path).slice(0, 48));
    $('ctxtxt').textContent = ctxOn ? 'Page : ' + txt : 'Page ignorée'; $('ctxchip').style.opacity = ctxOn ? 1 : .55;
    var qs = $('ctxqs'); qs.innerHTML = '';
    ((nm && CTXQ[nm]) || []).forEach(function (t) { var bt = document.createElement('button'); bt.type = 'button'; bt.textContent = t[0] === '/' ? '⚡ Point du jour' : t; bt.onclick = function () { q.value = t; ask(); }; qs.appendChild(bt); });
    bar.classList.add('on');
  }
  $('ctxoff').onclick = function () { ctxOn = !ctxOn; $('ctxoff').textContent = ctxOn ? '✕' : '↺'; showCtx(); };
  window.addEventListener('message', function (e) {
    if (e.origin !== location.origin || !e.data || typeof e.data !== 'object') return;
    if (e.data.type === 'nb:ctx') { ctxData = e.data.ctx; showCtx(); }
    else if (e.data.type === 'nb:focus') { q.focus(); }
    else if (e.data.type === 'nb:ask' && e.data.text) { q.value = e.data.text; fit(); q.focus(); if (e.data.send) ask(); else { var t = q.value; q.setSelectionRange(t.length, t.length); } }
  });
  if ($('expand')) $('expand').onclick = function () { try { parent.postMessage('negobot:expand', location.origin); } catch (e) {} };
  try { if (window.parent !== window) parent.postMessage('negobot:ready', location.origin); } catch (e) {}
  render(); q.focus();
})();
</script>
</body>
</html>
