@if(config('negobot.portal_enabled', true) && !$s->quotesOnly() && \Illuminate\Support\Facades\Route::has('portal.assistant'))
<style>
#pbx{position:fixed;right:18px;bottom:18px;z-index:70;font-family:var(--font)}
#pbx *{box-sizing:border-box}
#pbx .pb-fab{display:flex;align-items:center;gap:9px;height:52px;padding:0 18px 0 14px;border:0;border-radius:26px;background:var(--brand);color:#fff;font-weight:700;font-size:.95rem;box-shadow:0 10px 28px rgba(17,22,29,.28);cursor:pointer;transition:transform .15s,box-shadow .15s}
#pbx .pb-fab:hover{transform:translateY(-2px);box-shadow:0 14px 34px rgba(17,22,29,.34)}
#pbx .pb-fab svg{width:22px;height:22px;fill:none;stroke:currentColor;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
#pbx .pb-panel{position:absolute;right:0;bottom:64px;width:392px;max-width:calc(100vw - 24px);height:min(600px,calc(100vh - 110px));display:flex;flex-direction:column;background:var(--surface);color:var(--ink);border:1px solid var(--line);border-radius:18px;box-shadow:var(--shadow);overflow:hidden;transform-origin:bottom right;animation:pbin .18s ease-out}
@keyframes pbin{from{opacity:0;transform:scale(.96) translateY(8px)}to{opacity:1;transform:none}}
#pbx .pb-hd{display:flex;align-items:center;gap:10px;padding:13px 14px;background:var(--brand);color:#fff}
#pbx .pb-hd b{font-size:1rem;line-height:1.1}#pbx .pb-hd small{display:block;opacity:.8;font-size:.74rem;margin-top:2px}
#pbx .pb-hd .sp{flex:1;min-width:0}
#pbx .pb-hd button{border:0;background:rgba(255,255,255,.16);color:#fff;width:30px;height:30px;border-radius:8px;font-size:1.05rem;line-height:1}
#pbx .pb-hd button:hover{background:rgba(255,255,255,.28)}
#pbx .pb-log{flex:1;overflow-y:auto;padding:14px;display:flex;flex-direction:column;gap:10px;background:var(--ground)}
#pbx .pb-m{max-width:92%;padding:9px 12px;border-radius:14px;font-size:.92rem;line-height:1.45;word-wrap:break-word;overflow-wrap:anywhere}
#pbx .pb-m.u{align-self:flex-end;background:var(--brand);color:#fff;border-bottom-right-radius:4px}
#pbx .pb-m.b{align-self:flex-start;background:var(--surface);border:1px solid var(--line);border-bottom-left-radius:4px}
#pbx .pb-m p{margin:0 0 6px}#pbx .pb-m p:last-child{margin:0}
#pbx .pb-m ul{margin:4px 0 6px;padding-left:18px}#pbx .pb-m li{margin:2px 0}
#pbx .pb-m code{font-family:var(--mono);font-size:.82rem;background:var(--wash);border:1px solid var(--line2);border-radius:5px;padding:0 4px}
#pbx .pb-m a{color:var(--brand-ink);font-weight:600}
#pbx .pb-cards{display:flex;flex-direction:column;gap:7px;align-self:stretch}
#pbx .pb-c{display:grid;grid-template-columns:1fr auto;gap:2px 10px;align-items:center;background:var(--surface);border:1px solid var(--line);border-left:4px solid var(--ok);border-radius:11px;padding:8px 10px}
#pbx .pb-c.out{border-left-color:var(--out)}#pbx .pb-c.low{border-left-color:var(--low)}
#pbx .pb-c .cd{font-family:var(--mono);font-weight:700;font-size:.82rem}
#pbx .pb-c .nm{grid-column:1;font-size:.83rem;color:var(--ink2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
#pbx .pb-c .st{grid-column:1;font-size:.76rem;font-weight:700;color:var(--ok)}#pbx .pb-c.out .st{color:var(--out)}#pbx .pb-c.low .st{color:var(--low)}
#pbx .pb-c .pr{grid-column:2;grid-row:1;text-align:right;font-weight:800;font-size:.95rem}#pbx .pb-c .pr small{font-weight:600;color:var(--ink3);font-size:.7rem}
#pbx .pb-c button{grid-column:2;grid-row:2 / span 2;justify-self:end;border:0;border-radius:8px;background:var(--brand);color:#fff;font-weight:700;font-size:.78rem;padding:7px 11px}
#pbx .pb-c button[disabled]{background:var(--okbg);color:var(--ok)}
#pbx .pb-c .pr+button{grid-row:2 / span 2}
#pbx .pb-chips{display:flex;flex-wrap:wrap;gap:6px;align-self:stretch}
#pbx .pb-chips button{border:1px solid var(--edge);background:var(--wash);color:var(--brand-ink);border-radius:16px;padding:6px 12px;font-size:.82rem;font-weight:600}
#pbx .pb-chips button:hover{background:var(--wash2)}
#pbx .pb-ty{align-self:flex-start;display:flex;gap:4px;padding:10px 13px;background:var(--surface);border:1px solid var(--line);border-radius:14px}
#pbx .pb-ty i{width:6px;height:6px;border-radius:50%;background:var(--ink3);animation:pbd 1s infinite}#pbx .pb-ty i:nth-child(2){animation-delay:.15s}#pbx .pb-ty i:nth-child(3){animation-delay:.3s}
@keyframes pbd{0%,60%,100%{opacity:.25}30%{opacity:1}}
#pbx form{display:flex;gap:8px;padding:10px;border-top:1px solid var(--line);background:var(--surface)}
#pbx input{flex:1;min-width:0;height:42px;border:1.5px solid var(--line);border-radius:12px;padding:0 12px;background:var(--ground);outline:0;font-size:.95rem}
#pbx input:focus{border-color:var(--brand);background:var(--surface)}
#pbx form button{width:44px;border:0;border-radius:12px;background:var(--brand);color:#fff;font-size:1.1rem}
#pbx .pb-foot{font-size:.7rem;color:var(--ink3);text-align:center;padding:0 10px 8px;background:var(--surface)}
@media (max-width:560px){#pbx{right:12px;bottom:12px}#pbx .pb-fab span{display:none}#pbx .pb-fab{width:52px;padding:0;justify-content:center}#pbx .pb-panel{position:fixed;left:8px;right:8px;bottom:76px;width:auto;max-width:none;height:min(78vh,640px)}}
@media (prefers-reduced-motion:reduce){#pbx .pb-panel,#pbx .pb-fab{animation:none;transition:none}}
</style>
<div id="pbx" data-url="{{ route('portal.assistant', [], false) }}" data-add="{{ route('portal.cart.add', [], false) }}" data-name="{{ e(trim(explode(' ', (string) $pUser->name)[0])) }}" data-can="{{ $cs->can_order ? 1 : 0 }}">
  <button type="button" class="pb-fab" id="pbF" aria-label="Ouvrir l'assistant" aria-expanded="false"><svg viewBox="0 0 24 24"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.9A8 8 0 1 1 21 12Z"/><path d="M8.5 11.5h.01M12 11.5h.01M15.5 11.5h.01"/></svg><span>Assistant</span></button>
  <div class="pb-panel" id="pbP" role="dialog" aria-label="Assistant" hidden>
    <div class="pb-hd"><div class="sp"><b>Assistant {{ $s->company_name ?: '' }}</b><small>Pièces, commandes, devis{{ $cs->show_finance ? ', factures' : '' }}</small></div><button type="button" id="pbR" title="Nouvelle conversation" aria-label="Nouvelle conversation">↺</button><button type="button" id="pbX" title="Fermer" aria-label="Fermer">✕</button></div>
    <div class="pb-log" id="pbL" aria-live="polite"></div>
    <form id="pbFm" autocomplete="off"><input id="pbI" type="text" maxlength="300" placeholder="Référence, pièce, commande…" aria-label="Votre message"><button type="submit" aria-label="Envoyer">➤</button></form>
    <div class="pb-foot">Réponses indicatives : vérifiez la compatibilité avec le VIN.</div>
  </div>
</div>
<script>
(function () {
  var root = document.getElementById('pbx'); if (!root) return;
  var $ = function (id) { return document.getElementById(id); }, URL_A = root.dataset.url, URL_ADD = root.dataset.add, NAME = root.dataset.name, CAN = root.dataset.can === '1';
  var panel = $('pbP'), fab = $('pbF'), log = $('pbL'), inp = $('pbI'), busy = false, hist = [], KEY = 'pb_hist_v1';
  var CHIPS = ['Chercher une pièce', 'Mes commandes', 'Mes devis'@if($cs->show_finance), 'Mon solde'@endif, 'Contact'];
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
  function md(t) {
    var h = esc(t).replace(/\[([^\]]+)\]\((\/[^)\s]*)\)/g, '<a href="$2">$1</a>').replace(/\[([^\]]+)\]\([^)]*\)/g, '$1').replace(/\*\*([^*]+)\*\*/g, '<b>$1</b>').replace(/`([^`]+)`/g, '<code>$1</code>');
    var out = [], inList = false;
    h.split('\n').forEach(function (l) {
      var m = /^\s*[-*]\s+(.*)$/.exec(l);
      if (m) { if (!inList) { out.push('<ul>'); inList = true; } out.push('<li>' + m[1] + '</li>'); }
      else { if (inList) { out.push('</ul>'); inList = false; } if (l.trim() !== '') out.push('<p>' + l + '</p>'); }
    });
    if (inList) out.push('</ul>');
    return out.join('');
  }
  function save() { try { sessionStorage.setItem(KEY, JSON.stringify(hist.slice(-12))); } catch (e) {} }
  function scroll() { log.scrollTop = log.scrollHeight; }
  function bubble(role, html) { var d = document.createElement('div'); d.className = 'pb-m ' + (role === 'user' ? 'u' : 'b'); d.innerHTML = html; log.appendChild(d); scroll(); return d; }
  function chips(list) {
    if (!list || !list.length) return; var w = document.createElement('div'); w.className = 'pb-chips';
    list.forEach(function (c) { var b = document.createElement('button'); b.type = 'button'; b.textContent = c; b.addEventListener('click', function () { if (c === 'Chercher une pièce') { inp.focus(); bubble('bot', md('Quelle **référence** ou quelle pièce cherchez-vous ?')); return; } send(c); }); w.appendChild(b); });
    log.appendChild(w); scroll();
  }
  function cards(list) {
    if (!list || !list.length) return; var w = document.createElement('div'); w.className = 'pb-cards';
    list.forEach(function (c) {
      var d = document.createElement('div'); d.className = 'pb-c ' + (c.state === 'out' ? 'out' : (c.state === 'low' ? 'low' : ''));
      d.innerHTML = '<span class="cd">' + esc(c.code) + (c.brand ? ' · ' + esc(c.brand) : '') + '</span><span class="nm" title="' + esc(c.name) + '">' + esc(c.name) + '</span><span class="st">' + (c.state === 'out' ? '● ' : '● ') + esc(c.stock) + '</span>' +
        '<span class="pr">' + (c.price != null ? Number(c.price).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' € <small>HT</small>' : '<small>' + (c.oos_hidden ? 'sur demande' : 'prix sur demande') + '</small>') + '</span>';
      if (c.buy && CAN) {
        var b = document.createElement('button'); b.type = 'button'; b.textContent = 'Ajouter'; b.addEventListener('click', function () { add(c, b); }); d.appendChild(b);
      }
      w.appendChild(d);
    });
    log.appendChild(w); scroll();
  }
  function add(c, b) {
    if (b.disabled) return; b.disabled = true; b.textContent = '…';
    fetch(URL_ADD, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': (document.querySelector('meta[name=csrf-token]') || {}).content || ''}, body: JSON.stringify({item_id: c.id, qty: 1})})
      .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { return {ok: r.ok && j.ok, j: j}; }); })
      .then(function (x) {
        if (x.ok) {
          b.textContent = 'Ajouté ✓'; b.disabled = true;
          try { window.dispatchEvent(new CustomEvent('portal:cart', {detail: x.j.cart})); var n = document.getElementById('cartN'); if (n && x.j.cart) { n.textContent = x.j.cart.count; n.hidden = !x.j.cart.count; } } catch (e) {}
        } else { b.disabled = false; b.textContent = 'Ajouter'; bubble('bot', md((x.j && x.j.message) || "Impossible d'ajouter cet article pour le moment.")); }
      }).catch(function () { b.disabled = false; b.textContent = 'Ajouter'; bubble('bot', md('Connexion impossible. Réessayez.')); });
  }
  function typing(on) { var t = $('pbT'); if (on && !t) { t = document.createElement('div'); t.className = 'pb-ty'; t.id = 'pbT'; t.innerHTML = '<i></i><i></i><i></i>'; log.appendChild(t); scroll(); } else if (!on && t) t.remove(); }
  function send(text) {
    text = String(text || '').trim(); if (!text || busy) return; busy = true;
    document.querySelectorAll('#pbx .pb-chips').forEach(function (e) { e.remove(); });
    bubble('user', esc(text)); inp.value = ''; typing(true);
    var payload = {message: text, history: hist.slice(-4)};
    hist.push({role: 'user', content: text});
    fetch(URL_A, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': (document.querySelector('meta[name=csrf-token]') || {}).content || ''}, body: JSON.stringify(payload)})
      .then(function (r) {
        if (r.status === 401 || r.status === 419) { location.reload(); throw new Error('session'); }
        if (r.status === 429) return {answer: 'Un instant : trop de messages envoyés. Réessayez dans une minute.'};
        return r.json();
      })
      .then(function (j) {
        typing(false); var a = (j && (j.answer || j.message)) || "Je n'ai pas pu répondre. Réessayez.";
        bubble('bot', md(a)); cards(j.cards); chips(j.chips);
        hist.push({role: 'assistant', content: a.slice(0, 500)}); save();
      })
      .catch(function (e) { typing(false); if (e.message !== 'session') bubble('bot', md('Connexion impossible. Vérifiez votre réseau et réessayez.')); })
      .then(function () { busy = false; inp.focus(); });
  }
  function welcome() {
    log.innerHTML = ''; hist = []; save();
    bubble('bot', md('Bonjour' + (NAME ? ' ' + esc(NAME) : '') + ' ! Donnez-moi une **référence** ou le nom d\'une pièce, ou demandez l\'état de vos commandes.')); chips(CHIPS);
  }
  function open() { panel.hidden = false; fab.setAttribute('aria-expanded', 'true'); if (!log.children.length) welcome(); setTimeout(function () { inp.focus(); scroll(); }, 30); }
  function close() { panel.hidden = true; fab.setAttribute('aria-expanded', 'false'); }
  fab.addEventListener('click', function () { panel.hidden ? open() : close(); });
  $('pbX').addEventListener('click', close); $('pbR').addEventListener('click', welcome);
  $('pbFm').addEventListener('submit', function (e) { e.preventDefault(); send(inp.value); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) close(); });
  window.PortalBot = {open: open, ask: function (t) { open(); send(t); }};
})();
</script>
@endif
