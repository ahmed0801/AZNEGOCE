/* Recherche d'articles (vente, devis, BL…) : sous chaque résultat, affiche en différé les équivalents disponibles.
   Aucun impact sur la recherche : la liste s'affiche d'abord, les indices arrivent ensuite (1 appel groupé, uniquement si utile). */
(function () {
    var box = document.getElementById('search_results'), me = document.currentScript;
    if (!box || !me) return;
    var URL_H = me.getAttribute('data-url'), URL_P = me.getAttribute('data-page') || '/equivalents', TOKEN = (document.querySelector('meta[name=csrf-token]') || document.querySelector('input[name=_token]') || {}).content || (document.querySelector('input[name=_token]') || {}).value || '';
    var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]; }); };
    var money = function (v) { return v == null ? '' : ' · ' + Number(v).toLocaleString('fr-FR', {minimumFractionDigits: 2, maximumFractionDigits: 2}) + ' €'; };
    var st = document.createElement('style');
    st.textContent = [
'#search_results .eqh-has{position:relative}',
'.eqh{display:flex;align-items:stretch;gap:7px;position:absolute;right:6.6rem;top:50%;transform:translateY(-50%);max-width:440px;font-size:.72rem;line-height:1.25;color:#33415C;animation:eqhin .28s ease-out both}',
'@keyframes eqhin{from{opacity:0;transform:translate(10px,-50%)}to{opacity:1;transform:translate(0,-50%)}}',
'.eqh .eqn{flex:0 0 auto;align-self:center;display:flex;flex-direction:column;align-items:center;justify-content:center;width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,#1D4ED8,#7C3AED);color:#fff;font-weight:800;text-decoration:none;box-shadow:0 3px 8px rgba(76,29,149,.28)}',
'.eqh .eqn b{font-size:.95rem;line-height:1}.eqh .eqn s{text-decoration:none;font-size:.62rem;opacity:.85;line-height:1}',
'.eqh .eqc{flex:0 0 132px;min-width:0;background:#fff;border:1px solid #DCE4F3;border-left:4px solid #16A34A;border-radius:9px;padding:5px 8px;box-shadow:0 2px 6px rgba(30,64,175,.08);cursor:pointer;transition:transform .15s,box-shadow .15s;text-decoration:none;color:inherit;display:block}',
'.eqh .eqc.no{border-left-color:#E5484D;background:linear-gradient(#fff,#FFF7F7)}',
'.eqh .eqc:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(30,64,175,.2)}',
'.eqh .eqc b{display:block;font-size:.8rem;color:#0F2A6B;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-family:ui-monospace,Consolas,monospace}',
'.eqh .eqc span{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;color:#4A5876}',
'.eqh .eqc .ok{color:#067647;font-weight:700}.eqh .eqc .ko{color:#B42318;font-weight:600}.eqh .eqc .pr{color:#0F2A6B;font-weight:700}',
'.eqh .eqmore{align-self:center;color:#1D4ED8;font-weight:700;text-decoration:none;white-space:nowrap}',
'@media (max-width:1250px){#search_results .eqh-big{padding-bottom:70px}.eqh{left:.7rem;right:auto;top:auto;bottom:6px;transform:none;max-width:calc(100% - 1.4rem);overflow-x:auto;animation:none}}'
].join('');
    document.head.appendChild(st);
    var timer = null, seq = 0;
    function codeOf(e) { var c = e.getAttribute('data-code'); if (c) return c; var k = e.querySelector('[data-code]'); return k ? k.getAttribute('data-code') : ''; }
    function rows() { var r = []; box.querySelectorAll('.sr-item, :scope > [data-code]').forEach(function (e) { if (!e.closest('.eqh') && !e.hasAttribute('data-eqh') && codeOf(e)) r.push(e); }); return r; }
    function run() {
        var rs = rows(); if (!rs.length) return;
        var codes = []; rs.forEach(function (e) { e.setAttribute('data-eqh', '1'); var c = codeOf(e); if (c && codes.indexOf(c) < 0) codes.push(c); });
        var my = ++seq;
        fetch(URL_H, {method: 'POST', credentials: 'same-origin', headers: {'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': TOKEN}, body: JSON.stringify({codes: codes})})
            .then(function (r) { return r.ok ? r.json() : null; }).then(function (j) {
                if (!j || !j.hints || my !== seq) return;
                rs.forEach(function (e) {
                    if (!e.isConnected) return; var h = j.hints[codeOf(e)]; if (!h) return;
                    var s = document.createElement('div'); s.className = 'eqh'; e.classList.add('eqh-has'); if (h.out && h.alts.length) e.classList.add('eqh-big');
                    var pg = esc(URL_P) + '?code=' + encodeURIComponent(codeOf(e));
                    var fr = function (v, d) { return Number(v).toLocaleString('fr-FR', {minimumFractionDigits: d || 0, maximumFractionDigits: d || 0}); };
                    var html = '<a class="eqn" href="' + pg + '" target="_blank" rel="noopener" title="Voir tous les équivalents"><b>' + h.n + '</b><s>⇄</s></a>';
                    if (h.out) html += h.alts.slice(0, 3).map(function (a) {
                        var ok = a.stock > 0;
                        return '<a class="eqc' + (ok ? '' : ' no') + '" data-use="' + esc(a.code) + '" title="' + esc(a.name) + (a.brand ? ' · ' + esc(a.brand) : '') + ' — cliquer pour rechercher">' +
                            '<b>' + esc(a.code) + '</b>' +
                            '<span class="' + (ok ? 'ok' : 'ko') + '">' + (ok ? '● ' + fr(a.stock) + ' en stock' : '○ ' + (a.supplier ? esc(a.supplier) : 'rupture')) + '</span>' +
                            '<span class="pr">' + (a.price > 0 ? fr(a.price, 2) + ' € HT' : (a.cost != null ? 'achat ' + fr(a.cost, 2) + ' €' : '')) + '</span></a>';
                    }).join('') + (h.n > 3 ? '<a class="eqmore" href="' + pg + '" target="_blank" rel="noopener">+' + (h.n - 3) + '</a>' : '');
                    s.innerHTML = html;
                    e.appendChild(s);
                });
            }).catch(function () {});
    }
    // clic sur un équivalent proposé : on lance la recherche de son code (la ligne parente n'est pas ajoutée)
    box.addEventListener('click', function (e) {
        var a = e.target.closest ? e.target.closest('.eqh a') : null; if (!a) return;
        e.stopImmediatePropagation();
        if (a.hasAttribute('data-use')) {
            e.preventDefault(); var inp = document.getElementById('search_item'); if (!inp) return;
            inp.value = a.getAttribute('data-use'); inp.dispatchEvent(new Event('input', {bubbles: true})); inp.focus();
        }
    }, true);
    new MutationObserver(function () { clearTimeout(timer); timer = setTimeout(run, 150); }).observe(box, {childList: true});
})();
