/* Équivalents d'un article : pastille « ⇄ n » dans la liste des articles + fenêtre de consultation / gestion, sans quitter la page. */
(function () {
    var C = window.EQ_CFG; if (!C) return;
    var TOKEN = (document.querySelector('meta[name=csrf-token]') || document.querySelector('input[name=_token]') || {}).content || (document.querySelector('input[name=_token]') || {}).value || '';
    var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
    var money = function (v) { return Number(v || 0).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}); };
    var qty = function (v) { return Number(v || 0).toLocaleString('fr-FR', {maximumFractionDigits: 2}); };
    function api(url, opt) {
        opt = opt || {}; opt.credentials = 'same-origin';
        opt.headers = Object.assign({'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, opt.headers || {});
        return fetch(url, opt).then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { if (!r.ok) throw new Error(j.message || 'Erreur ' + r.status); return j; }); });
    }
    function post(url, d) { return api(url, {method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify(d)}); }

    var st = document.createElement('style');
    st.textContent = '.eqm-b{border:1px solid #cfe0ff;background:#EEF4FF;color:#1D4ED8;border-radius:999px;font-size:11px;font-weight:700;padding:1px 8px;cursor:pointer;margin-top:3px;display:inline-block;line-height:18px}.eqm-b:hover{background:#DCE8FF}.eqm-b.z{background:#f3f5f9;color:#7c89a4;border-color:#e3e8f2}'
        + '#eqm-o{position:fixed;inset:0;z-index:20000;background:rgba(16,24,40,.5);display:none;align-items:center;justify-content:center;padding:14px}#eqm-o.on{display:flex}'
        + '#eqm{background:#fff;border-radius:16px;width:980px;max-width:100%;max-height:92vh;display:flex;flex-direction:column;box-shadow:0 24px 70px rgba(16,24,40,.4);font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;color:#1E2D4A;overflow:hidden}'
        + '#eqm .h{padding:13px 18px;background:linear-gradient(120deg,#16233E,#1E3A6B 70%,#2563EB 150%);color:#fff;display:flex;gap:10px;align-items:center}#eqm .h b{font-size:1rem}#eqm .h small{opacity:.8;display:block;font-size:.76rem}#eqm .h .sp{flex:1}'
        + '#eqm .h button,#eqm .h a{background:rgba(255,255,255,.16);color:#fff;border:0;border-radius:9px;padding:6px 11px;cursor:pointer;font-size:.8rem;font-weight:700;text-decoration:none}'
        + '#eqm .bd{padding:14px 18px;overflow:auto}#eqm table{width:100%;border-collapse:collapse;font-size:.86rem}#eqm th{background:#F1F5FB;text-align:left;padding:7px 9px;font-size:.76rem;color:#44536f}#eqm td{padding:8px 9px;border-top:1px solid #eef1f6}#eqm .r{text-align:right}'
        + '#eqm .p{display:inline-block;border-radius:999px;padding:1px 9px;font-size:.73rem;font-weight:700}#eqm .ok{background:#DDF7EC;color:#056644}#eqm .no{background:#FFE4E4;color:#9B1C1C}#eqm .gr{background:#EEF2F8;color:#516080}'
        + '#eqm .e{text-align:center;color:#6B7A99;padding:22px 8px}#eqm .m{padding:9px 12px;border-radius:10px;font-size:.85rem;margin:8px 0}#eqm .m.er{background:#FFE4E4;color:#9B1C1C}#eqm .m.ok{background:#DDF7EC;color:#056644}'
        + '#eqm .ad{border-top:1px dashed #e3e9f3;margin-top:12px;padding-top:12px;position:relative}#eqm input[type=text]{width:100%;font:inherit;border:1px solid #cfd8e8;border-radius:10px;padding:8px 11px}'
        + '#eqm .dd{position:static;margin-top:8px;background:#fff;border:1px solid #e3e9f3;border-radius:12px;box-shadow:0 6px 18px rgba(30,45,74,.12);max-height:300px;overflow:auto;display:none}#eqm .dd.on{display:block}'
        + '#eqm .dd button{display:flex;gap:8px;width:100%;text-align:left;border:0;background:none;padding:8px 11px;cursor:pointer;font:inherit;border-bottom:1px solid #f0f3f9}#eqm .dd button:hover{background:#EEF4FF}#eqm .dd .c{white-space:nowrap;font-weight:700;min-width:100px}#eqm .dd .n{flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:#44536f}#eqm .dd .s{color:#6B7A99;font-size:.76rem;white-space:nowrap}'
        + '#eqm .rm{border:0;background:#FFE9E9;color:#B42318;border-radius:8px;padding:4px 9px;cursor:pointer;font-size:.76rem;font-weight:700}';
    document.head.appendChild(st);

    var o = document.createElement('div'); o.id = 'eqm-o';
    o.innerHTML = '<div id="eqm" role="dialog" aria-modal="true" aria-label="Équivalents"><div class="h"><div><b id="eqm-t"></b><small id="eqm-s"></small></div><span class="sp"></span><a id="eqm-g" href="#">Ouvrir la gestion</a><button type="button" id="eqm-x" aria-label="Fermer">✕</button></div><div class="bd"><div id="eqm-m"></div><div id="eqm-l"></div><div class="ad" id="eqm-a"><input type="text" id="eqm-q" placeholder="Ajouter un équivalent : code ou désignation…" autocomplete="off"><div class="dd" id="eqm-d"></div></div></div></div>';
    document.body.appendChild(o);
    var cur = null, can = false;
    function msg(c, t) { document.getElementById('eqm-m').innerHTML = t ? '<div class="m ' + c + '">' + t + '</div>' : ''; }
    function render(eq) {
        var l = document.getElementById('eqm-l');
        if (!eq.length) { l.innerHTML = '<div class="e">Aucun équivalent pour cet article.' + (can ? ' Ajoutez-en ci-dessous.' : '') + '</div>'; return; }
        l.innerHTML = '<table><thead><tr><th>Code</th><th>Désignation</th><th class="r">Stock</th><th class="r">Prix HT</th>' + (can ? '<th></th>' : '') + '</tr></thead><tbody>' + eq.map(function (e) {
            return '<tr><td><b>' + esc(e.code) + '</b><br><small style="color:#6B7A99">' + esc(e.brand || '') + '</small></td><td>' + esc(e.name) + (e.reason ? '<br><small style="color:#6B7A99">' + esc(e.reason) + '</small>' : '') + '</td><td class="r"><span class="p ' + (e.stock > 0 ? 'ok' : 'no') + '">' + (e.stock > 0 ? qty(e.stock) : 'rupture') + '</span>' + (e.location ? '<br><small style="color:#6B7A99">' + esc(e.location) + '</small>' : '') + '</td><td class="r">' + money(e.price) + ' €</td>' + (can ? '<td class="r"><button type="button" class="rm" data-c="' + esc(e.code) + '">Retirer</button></td>' : '') + '</tr>'; }).join('') + '</tbody></table>';
        l.querySelectorAll('.rm').forEach(function (b) { b.onclick = function () { if (!confirm('Retirer ' + b.dataset.c + ' des équivalents ?')) return; post(C.unlink, {code: cur.code, other: b.dataset.c}).then(function (j) { render(j.equivalents); refresh(cur.code, j.equivalents.length); }).catch(function (e) { msg('er', esc(e.message)); }); }; });
    }
    function refresh(code, n) { document.querySelectorAll('.eqm-b[data-code="' + (window.CSS && CSS.escape ? CSS.escape(code) : code) + '"]').forEach(function (b) { b.textContent = '⇄ ' + n; b.classList.toggle('z', !n); }); }
    function open(code) {
        msg('', ''); document.getElementById('eqm-l').innerHTML = '<div class="e">Chargement…</div>'; o.classList.add('on');
        document.getElementById('eqm-g').href = C.page + '?code=' + encodeURIComponent(code);
        api(C.show + '?code=' + encodeURIComponent(code)).then(function (j) {
            cur = j.item; can = !!j.can_manage;
            document.getElementById('eqm-t').textContent = 'Équivalents de ' + cur.code;
            document.getElementById('eqm-s').textContent = cur.name + (cur.brand ? ' · ' + cur.brand : '') + ' — ' + (cur.stock > 0 ? qty(cur.stock) + ' en stock' : 'en rupture') + ' · ' + money(cur.price) + ' € HT';
            document.getElementById('eqm-a').style.display = can ? '' : 'none'; render(j.equivalents);
            if (can) setTimeout(function () { document.getElementById('eqm-q').focus(); }, 50);
        }).catch(function (e) { document.getElementById('eqm-l').innerHTML = ''; msg('er', esc(e.message)); });
    }
    function close() { o.classList.remove('on'); document.getElementById('eqm-q').value = ''; document.getElementById('eqm-d').classList.remove('on'); }
    document.getElementById('eqm-x').onclick = close; o.addEventListener('mousedown', function (e) { if (e.target === o) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && o.classList.contains('on')) close(); });

    var q = document.getElementById('eqm-q'), dd = document.getElementById('eqm-d'), t = null;
    q.addEventListener('input', function () {
        clearTimeout(t); var v = q.value.trim(); if (v.length < 2) { dd.classList.remove('on'); return; }
        t = setTimeout(function () { api(C.search + '?q=' + encodeURIComponent(v)).then(function (j) {
            var l = (j.items || []).filter(function (i) { return cur && i.code !== cur.code; }); dd.innerHTML = l.length ? '' : '<div class="e">Aucun article trouvé.</div>';
            l.forEach(function (it) { var b = document.createElement('button'); b.type = 'button'; b.innerHTML = '<span class="c">' + esc(it.code) + '</span><span class="n">' + esc(it.name) + '</span><span class="s">' + (it.stock > 0 ? qty(it.stock) + ' en stock' : 'rupture') + ' · ' + money(it.price) + ' €</span>';
                b.onmousedown = function (e) { e.preventDefault(); dd.classList.remove('on'); q.value = '';
                    post(C.link, {code: cur.code, other: it.code}).then(function (r) { render(r.equivalents); refresh(cur.code, r.equivalents.length); msg(r.status === 'exists' ? '' : 'ok', r.status === 'exists' ? 'Déjà équivalents.' : r.added + ' équivalence(s) créée(s).'); }).catch(function (e) { msg('er', esc(e.message)); }); };
                dd.appendChild(b); }); dd.classList.add('on'); try { dd.scrollIntoView({block: 'nearest'}); } catch (e) {} }).catch(function () {}); }, 220);
    });

    function scan() {
        var btns = document.querySelectorAll('.js-eqm'); if (!btns.length) return;
        var codes = []; btns.forEach(function (b) { var c = b.dataset.code; if (c && codes.indexOf(c) < 0) codes.push(c); });
        btns.forEach(function (b) { b.classList.add('eqm-b'); b.dataset.code = b.dataset.code; b.textContent = '⇄'; b.title = 'Équivalents de cet article'; b.onclick = function (e) { e.preventDefault(); e.stopPropagation(); open(b.dataset.code); }; });
        post(C.counts, {codes: codes}).then(function (j) { btns.forEach(function (b) { var n = (j.counts && j.counts[b.dataset.code]) || 0; b.textContent = '⇄ ' + n; b.classList.toggle('z', !n); }); }).catch(function () {});
    }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', scan); else scan();
    window.EqOpen = open;
})();
