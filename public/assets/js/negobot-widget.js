/* NEGOBOT — bouton fixe sur toutes les pages de l'ERP : ouvre l'assistant en panneau, sans quitter la page.
   • connaît la page ouverte (et le texte sélectionné) • pastille d'alertes • Ctrl+K • « Demander à NEGOBOT » sur sélection */
(function () {
    if (/^\/negobot/.test(location.pathname) || window.__nbw) return; window.__nbw = 1;
    var me = document.currentScript, url = (me && me.getAttribute('data-url')) || '/negobot', pulseUrl = me && me.getAttribute('data-pulse');
    var ls = { get: function (k) { try { return localStorage.getItem(k); } catch (e) { return null; } }, set: function (k, v) { try { localStorage.setItem(k, v); } catch (e) {} } };
    var css = document.createElement('style');
    css.textContent = ''
        + '#nbw-b{position:fixed;right:18px;bottom:18px;z-index:9990;width:58px;height:58px;border-radius:50%;border:0;cursor:pointer;color:#fff;background:linear-gradient(135deg,#16233E,#2563EB);box-shadow:0 8px 26px rgba(37,99,235,.45);display:flex;align-items:center;justify-content:center;transition:transform .15s,box-shadow .2s;padding:0}'
        + '#nbw-b svg{width:28px;height:28px}#nbw-b:hover{transform:scale(1.07)}#nbw-b:focus-visible{outline:3px solid #93C5FD;outline-offset:3px}'
        + '#nbw-b.open{transform:scale(.92);box-shadow:0 4px 14px rgba(37,99,235,.3)}'
        + '#nbw-b .dot{position:absolute;top:-3px;right:-3px;min-width:21px;height:21px;border-radius:11px;background:#E5484D;color:#fff;font:700 11px/21px system-ui,sans-serif;text-align:center;padding:0 5px;border:2px solid #fff;display:none}'
        + '#nbw-b.has .dot{display:block}#nbw-b.has:not(.open){animation:nbwp 2.6s ease-out 1}'
        + '@keyframes nbwp{0%{box-shadow:0 0 0 0 rgba(229,72,77,.5)}70%{box-shadow:0 0 0 18px rgba(229,72,77,0)}100%{box-shadow:0 8px 26px rgba(37,99,235,.45)}}'
        + '#nbw-t{position:fixed;right:84px;bottom:30px;z-index:9989;background:#16233E;color:#fff;font:600 12.5px system-ui,sans-serif;padding:8px 12px;border-radius:10px;box-shadow:0 8px 24px rgba(16,24,40,.3);opacity:0;pointer-events:none;transform:translateX(6px);transition:.18s;white-space:nowrap}'
        + '#nbw-b:hover~#nbw-t,#nbw-b:focus-visible~#nbw-t{opacity:1;transform:none}#nbw-b.open~#nbw-t{display:none}'
        + '#nbw-p{position:fixed;right:18px;bottom:88px;z-index:9991;width:420px;max-width:calc(100vw - 24px);height:660px;max-height:calc(100vh - 110px);background:#fff;border-radius:18px;box-shadow:0 24px 70px rgba(16,24,40,.38);overflow:hidden;opacity:0;visibility:hidden;transform:translateY(14px) scale(.98);transform-origin:bottom right;transition:opacity .18s,transform .18s,visibility 0s .18s,width .2s}'
        + '#nbw-p.on{opacity:1;visibility:visible;transform:none;transition:opacity .18s,transform .18s,width .2s}'
        + '#nbw-p.wide{width:min(780px,calc(100vw - 24px))}#nbw-p iframe{width:100%;height:100%;border:0;display:block}'
        + '#nbw-s{position:absolute;z-index:9992;display:none;background:#16233E;color:#fff;border:0;border-radius:9px;font:600 12.5px system-ui,sans-serif;padding:7px 11px;cursor:pointer;box-shadow:0 8px 22px rgba(16,24,40,.35);white-space:nowrap}'
        + '#nbw-s:hover{background:#2563EB}'
        + '@media (max-width:640px){#nbw-p,#nbw-p.wide{right:0;bottom:0;width:100vw;max-width:100vw;height:100%;max-height:100%;border-radius:0}#nbw-b.open{display:none}#nbw-t{display:none}}'
        + 'body.iv-pda-on #nbw-b{bottom:76px}@media print{#nbw-b,#nbw-p,#nbw-s,#nbw-t{display:none!important}}'
        + '@media (prefers-reduced-motion:reduce){#nbw-b,#nbw-p{transition:none!important;animation:none!important}}';
    document.head.appendChild(css);

    var b = document.createElement('button'); b.id = 'nbw-b'; b.type = 'button'; b.setAttribute('aria-label', 'Ouvrir NEGOBOT, l\'assistant (Ctrl+K)');
    b.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="8" width="16" height="11" rx="3.5"/><path d="M12 8V5"/><circle cx="12" cy="3.8" r="1.2" fill="currentColor"/><circle cx="9" cy="13" r="1.3" fill="currentColor" stroke="none"/><circle cx="15" cy="13" r="1.3" fill="currentColor" stroke="none"/><path d="M9.5 16.2h5"/></svg><span class="dot" aria-hidden="true"></span>';
    var tip = document.createElement('div'); tip.id = 'nbw-t'; tip.textContent = 'NEGOBOT · Ctrl+K';
    var p = document.createElement('div'); p.id = 'nbw-p'; p.setAttribute('role', 'dialog'); p.setAttribute('aria-label', 'NEGOBOT, assistant');
    var sel = document.createElement('button'); sel.id = 'nbw-s'; sel.type = 'button'; sel.textContent = 'Demander à NEGOBOT';
    var frame = null, ready = false, queue = [], lastSel = '', lastSelAt = 0, selText = '';

    function ctx() {
        var s = lastSel && Date.now() - lastSelAt < 120000 ? lastSel : '';
        var h = document.querySelector('h1, .page-title, .card-title'); var t = (h && h.textContent || document.title || '').replace(/\s+/g, ' ').trim().slice(0, 120);
        return { path: location.pathname + location.search.slice(0, 120), title: t, sel: s.slice(0, 300) };
    }
    function post(m) { if (frame && ready) { try { frame.contentWindow.postMessage(m, location.origin); } catch (e) {} } else queue.push(m); }
    function pushCtx() { post({ type: 'nb:ctx', ctx: ctx() }); }
    function toggle(on) {
        if (on === undefined) on = !p.classList.contains('on');
        if (on && !frame) { frame = document.createElement('iframe'); frame.src = url + '?embed=1'; frame.title = 'NEGOBOT'; frame.allow = 'microphone'; p.appendChild(frame); }
        p.classList.toggle('on', on); b.classList.toggle('open', on);
        if (ls.get('nbw_wide') === '1') p.classList.add('wide');
        if (on) { pushCtx(); post({ type: 'nb:focus' }); }
    }
    b.addEventListener('click', function () { toggle(); });

    window.addEventListener('message', function (e) {
        if (e.origin !== location.origin) return; var d = e.data;
        if (d === 'negobot:close') toggle(false);
        else if (d === 'negobot:ready') { ready = true; var q = queue; queue = []; pushCtx(); q.forEach(post); }
        else if (d === 'negobot:expand') { var w = p.classList.toggle('wide'); ls.set('nbw_wide', w ? '1' : '0'); }
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && p.classList.contains('on')) { toggle(false); return; }
        if ((e.ctrlKey || e.metaKey) && (e.key === 'k' || e.key === 'K') || (e.altKey && (e.key === 'n' || e.key === 'N'))) { e.preventDefault(); toggle(); }
    });

    // Sélection de texte sur la page → « Demander à NEGOBOT »
    function readSel() {
        var s = window.getSelection ? String(window.getSelection()).replace(/\s+/g, ' ').trim() : '';
        if (s.length >= 2) { lastSel = s; lastSelAt = Date.now(); }
        return s;
    }
    document.addEventListener('mouseup', function (e) {
        if (p.contains(e.target) || e.target === sel || e.target === b) return;
        setTimeout(function () {
            var s = readSel(), a = document.activeElement, tag = a && a.tagName;
            if (s.length < 2 || s.length > 200 || tag === 'INPUT' || tag === 'TEXTAREA' || (a && a.isContentEditable)) { sel.style.display = 'none'; return; }
            var r = window.getSelection().rangeCount ? window.getSelection().getRangeAt(0).getBoundingClientRect() : null; if (!r || !r.width) { sel.style.display = 'none'; return; }
            selText = s; sel.style.display = 'block';
            sel.style.left = Math.max(8, Math.min(window.scrollX + r.left, window.scrollX + document.documentElement.clientWidth - 190)) + 'px';
            sel.style.top = (window.scrollY + r.bottom + 8) + 'px';
        }, 10);
    });
    document.addEventListener('mousedown', function (e) { if (e.target !== sel) sel.style.display = 'none'; });
    sel.addEventListener('mousedown', function (e) { e.preventDefault(); });
    sel.addEventListener('click', function () {
        var s = selText; sel.style.display = 'none';
        var code = /^[A-Za-z0-9][A-Za-z0-9\-_. \/]{2,30}$/.test(s) && !/\s{2,}/.test(s) && s.split(' ').length <= 3;
        toggle(true); post({ type: 'nb:ask', text: code ? 'Donne-moi toutes les infos sur « ' + s + ' » (article, client ou document).' : 'Que peux-tu me dire sur « ' + s + ' » ?', send: code });
    });

    // Pastille d'alertes (calcul côté serveur, sans IA)
    function pulse() {
        if (!pulseUrl || document.hidden) return;
        fetch(pulseUrl, { credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.ok ? r.json() : null; }).then(function (j) {
                if (!j) return; var n = j.total || 0, d = b.querySelector('.dot');
                d.textContent = n > 99 ? '99+' : n; b.classList.toggle('has', n > 0);
                b.title = n > 0 ? j.items.map(function (i) { return i.n + ' ' + i.label; }).join(' · ') : '';
            }).catch(function () {});
    }

    function add() { document.body.appendChild(p); document.body.appendChild(sel); document.body.appendChild(b); document.body.appendChild(tip); setTimeout(pulse, 1800); setInterval(pulse, 300000); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', add); else add();
    document.addEventListener('selectionchange', function () { readSel(); });
    window.addEventListener('popstate', pushCtx); window.addEventListener('focus', pushCtx);
    window.NegoBot = { open: function (text, send) { toggle(true); if (text) post({ type: 'nb:ask', text: text, send: !!send }); }, close: function () { toggle(false); } };
})();
