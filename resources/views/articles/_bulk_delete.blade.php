{{-- Suppression définitive par lot de la liste filtrée (admin / master). Inclus dans la barre de filtres de la page Articles. --}}
@php
    $azbkAdmin = auth()->check() && method_exists(auth()->user(), 'canManageUsers') && auth()->user()->canManageUsers();
    $azbkFilter = $azbkAdmin && \App\Services\ArticleBulkDelete::hasFilter(request()->query());
@endphp
@if($azbkAdmin)
<button type="button" id="azbkBtn" class="btn btn-outline-danger" {{ $azbkFilter ? '' : 'disabled' }}
    title="{{ $azbkFilter ? 'Supprimer définitivement les articles de la liste filtrée (ceux sans historique)' : 'Appliquez d’abord un filtre : la suppression par lot est impossible sur la liste complète' }}"><i class="fas fa-trash-alt"></i> Supprimer la liste</button>
<style>
#azbkBox{position:fixed;inset:0;background:rgba(15,23,42,.55);z-index:20000;display:none;align-items:center;justify-content:center;padding:16px}
#azbkBox.on{display:flex}
#azbkBox .azbk{background:#fff;border-radius:14px;max-width:640px;width:100%;max-height:92vh;overflow:auto;padding:20px 22px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
#azbkBox h3{font-size:1.15rem;margin:0 0 4px;font-weight:700}
#azbkBox .sub{color:#64748b;font-size:.86rem;margin-bottom:12px}
#azbkBox .chips span{display:inline-block;background:#eef2ff;color:#3730a3;border-radius:99px;padding:2px 10px;font-size:.78rem;margin:0 6px 6px 0}
#azbkBox .kp{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin:12px 0}
#azbkBox .kp div{border:1px solid #e2e8f0;border-radius:10px;padding:10px;text-align:center}
#azbkBox .kp b{display:block;font-size:1.4rem}
#azbkBox .kp .d b{color:#b91c1c}#azbkBox .kp .k b{color:#15803d}
#azbkBox .box{border-radius:10px;padding:10px 12px;font-size:.85rem;margin:10px 0;line-height:1.5}
#azbkBox .box.w{background:#fff7e6;color:#7a5200}#azbkBox .box.r{background:#fde8e8;color:#9b1c1c}#azbkBox .box.g{background:#e7f8ee;color:#146c3f}
#azbkBox ul{margin:4px 0 0 18px;padding:0}
#azbkBox .bar{height:12px;background:#e2e8f0;border-radius:99px;overflow:hidden;margin:12px 0}
#azbkBox .bar i{display:block;height:100%;width:0;background:#dc2626;transition:width .3s}
#azbkBox .foot{display:flex;gap:10px;justify-content:flex-end;flex-wrap:wrap;margin-top:14px}
#azbkBox input[type=text]{border:1px solid #cbd5e1;border-radius:8px;padding:6px 10px;width:170px}
</style>
<script>
(function () {
    var btn = document.getElementById('azbkBtn'); if (!btn) return;
    var U = {prev: {!! json_encode(route('items.bulk.preview')) !!}, del: {!! json_encode(route('items.bulk.destroy')) !!}};
    var TOKEN = {!! json_encode(csrf_token()) !!};
    var box = null, busy = false;
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"]/g, function (c) { return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;'}[c]; }); }
    function nb(n) { return Number(n).toLocaleString('fr-FR'); }
    function params(extra) {
        var p = new URLSearchParams(window.location.search); p.delete('page'); p.delete('action'); p.set('_token', TOKEN);
        Object.keys(extra || {}).forEach(function (k) { p.set(k, extra[k]); });
        return p;
    }
    function post(url, p) {
        return fetch(url, {method: 'POST', credentials: 'same-origin', headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'}, body: p.toString()})
            .then(function (r) { return r.json().catch(function () { return {}; }).then(function (j) { j._status = r.status; j._ok = r.ok; return j; }); });
    }
    function open(html) {
        if (!box) { box = document.createElement('div'); box.id = 'azbkBox'; document.body.appendChild(box); }
        box.innerHTML = '<div class="azbk">' + html + '</div>'; box.className = 'on';
    }
    function close() { if (busy) return; if (box) box.className = ''; }
    function closeBtn(label) { return '<button type="button" class="btn btn-outline-secondary" data-azbk="close">' + (label || 'Fermer') + '</button>'; }

    btn.addEventListener('click', function () {
        if (btn.disabled) return;
        open('<h3><i class="fas fa-trash-alt"></i> Suppression par lot</h3><div class="sub">Analyse de la liste filtrée… rien n’est supprimé à cette étape.</div>');
        post(U.prev, params()).then(function (j) {
            if (!j._ok || !j.ok) { open('<h3>Suppression impossible</h3><div class="box r">' + esc(j.message || 'Erreur pendant l’analyse.') + '</div><div class="foot">' + closeBtn() + '</div>'); return; }
            showPreview(j);
        }).catch(function () { open('<h3>Suppression impossible</h3><div class="box r">Connexion interrompue pendant l’analyse.</div><div class="foot">' + closeBtn() + '</div>'); });
    });

    function showPreview(j) {
        var chips = (j.filters || []).map(function (f) { return '<span>' + esc(f) + '</span>'; }).join('');
        var reasons = Object.keys(j.reasons || {}).map(function (k) { return '<li>' + esc(k) + ' : ' + nb(j.reasons[k]) + '</li>'; }).join('');
        var h = '<h3><i class="fas fa-trash-alt"></i> Supprimer définitivement la liste filtrée</h3><div class="chips">' + chips + '</div>' +
            '<div class="kp"><div><b>' + nb(j.matched) + '</b>dans la liste</div><div class="d"><b>' + nb(j.deletable) + '</b>seront supprimés</div><div class="k"><b>' + nb(j.blocked) + '</b>conservés (historique)</div></div>';
        if (j.blocked) h += '<div class="box w"><b>Articles conservés :</b> ils ont un historique (mouvements de stock, stock non nul, documents, commandes portail, inventaires…). Pour eux, utilisez plutôt « Vente bloquée ».<ul>' + reasons + '</ul></div>';
        if (!j.deletable) { open(h + '<div class="box g">Aucun article de cette liste ne peut être supprimé.</div><div class="foot">' + closeBtn() + '</div>'); return; }
        h += '<div class="box r"><b>Suppression DÉFINITIVE et irréversible.</b> Les articles sont effacés de la base (ainsi que leurs lignes de stock à 0, équivalences, favoris, paniers et raccourcis portail). Une sauvegarde CSV (code, désignation, prix…) est enregistrée automatiquement et proposée au téléchargement à la fin.' +
            (j.sample && j.sample.length ? '<div style="margin-top:6px">Exemples : ' + j.sample.map(esc).join(', ') + (j.deletable > j.sample.length ? '…' : '') + '</div>' : '') + '</div>' +
            '<label style="display:block;font-size:.85rem;margin:8px 0"><input type="checkbox" id="azbkOk"> Je comprends que ' + nb(j.deletable) + ' article(s) seront supprimés définitivement.</label>' +
            '<label style="font-size:.85rem">Tapez <b>SUPPRIMER</b> pour confirmer : <input type="text" id="azbkTxt" autocomplete="off"></label>' +
            '<div class="foot">' + closeBtn('Annuler') + '<button type="button" class="btn btn-danger" id="azbkGo" disabled><i class="fas fa-trash-alt"></i> Supprimer ' + nb(j.deletable) + ' article(s)</button></div>';
        open(h);
        var ok = document.getElementById('azbkOk'), tx = document.getElementById('azbkTxt'), go = document.getElementById('azbkGo');
        function gate() { go.disabled = !(ok.checked && tx.value === 'SUPPRIMER'); }
        ok.addEventListener('change', gate); tx.addEventListener('input', gate);
        go.addEventListener('click', function () { run(j.deletable); });
    }

    function run(expected) {
        busy = true;
        open('<h3>Suppression en cours…</h3><div class="sub">Ne fermez pas cette page.</div><div class="bar"><i id="azbkBar"></i></div><div id="azbkTxtP" class="sub">0 / ' + nb(expected) + '</div>');
        var state = {batch: 0, cursor: 0, expected: expected};
        function step() {
            post(U.del, params({confirm: 'SUPPRIMER', expected: state.expected, batch: state.batch, cursor: state.cursor})).then(function (j) {
                if (!j._ok || !j.ok) { busy = false; open('<h3>Suppression interrompue</h3><div class="box r">' + esc(j.message || 'Erreur pendant la suppression.') + '</div><div class="foot"><button type="button" class="btn btn-primary" onclick="location.reload()">Recharger la page</button></div>'); return; }
                state.batch = j.batch; state.cursor = j.cursor;
                var pct = Math.min(100, Math.round(100 * j.deleted / Math.max(1, j.expected)));
                var bar = document.getElementById('azbkBar'); if (bar) bar.style.width = pct + '%';
                var t = document.getElementById('azbkTxtP'); if (t) t.textContent = nb(j.deleted) + ' / ' + nb(j.expected);
                if (!j.done) { step(); return; }
                busy = false;
                open('<h3><i class="fas fa-check-circle"></i> Suppression terminée</h3><div class="box g"><b>' + nb(j.deleted) + '</b> article(s) supprimé(s) définitivement' + (j.blocked ? ', <b>' + nb(j.blocked) + '</b> conservé(s) (historique)' : '') + '.</div>' +
                    '<div class="foot"><a class="btn btn-outline-primary" href="' + esc(j.backup) + '"><i class="fas fa-download"></i> Télécharger la sauvegarde CSV</a><button type="button" class="btn btn-primary" onclick="location.reload()">Recharger la liste</button></div>');
            }).catch(function () { busy = false; open('<h3>Connexion interrompue</h3><div class="box r">La suppression s’est arrêtée. Les articles déjà traités sont supprimés, les autres sont intacts. Rechargez la page et relancez l’aperçu.</div><div class="foot"><button type="button" class="btn btn-primary" onclick="location.reload()">Recharger la page</button></div>'); });
        }
        step();
    }
    document.addEventListener('click', function (e) { var c = e.target.closest ? e.target.closest('[data-azbk=close]') : null; if (c) close(); });
})();
</script>
@endif
