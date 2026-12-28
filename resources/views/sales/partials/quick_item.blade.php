{{-- Création rapide d'article + correction de désignation, pour les pages de documents de vente (création et édition).
     À inclure UNE fois, après jQuery / Bootstrap / SweetAlert2 et en dehors du <form> du document.
     La page réagit à l'événement  quickitem:pick  (voir les vues) : l'article choisi ou créé est ajouté comme une ligne normale. --}}
<style>
    .qi-f{margin-bottom:.7rem}
    .qi-f label{display:block;font-size:.8rem;font-weight:700;color:#334155;margin-bottom:.2rem}
    .qi-f label small{font-weight:400;color:#94a3b8}
    #qiModal .qi-f > .select2-container{width:100%!important}
    #qiModal .qi-f .select2-container--default .select2-selection--single{height:calc(1.5em + .75rem + 2px);border:1px solid #ced4da;border-radius:.25rem}
    #qiModal .qi-f .select2-container--default .select2-selection--single .select2-selection__rendered{line-height:calc(1.5em + .75rem);padding-left:.75rem}
    #qiModal .qi-f .select2-container--default .select2-selection--single .select2-selection__arrow{height:calc(1.5em + .75rem)}
    .qi-err{display:none;background:#fef2f2;border:1px solid #fecaca;color:#b91c1c;border-radius:8px;padding:.45rem .7rem;font-size:.85rem;margin-top:.4rem}
    .qi-box{display:none;border-radius:10px;padding:.6rem .75rem;margin-bottom:.8rem;font-size:.85rem}
    .qi-box.qi-red{background:#fef2f2;border:1px solid #fecaca;color:#7f1d1d}
    .qi-box.qi-amber{background:#fffbeb;border:1px solid #fde68a;color:#78350f}
    .qi-box .qi-t{font-weight:700;margin-bottom:.3rem}
    .qi-dup{display:flex;align-items:center;gap:.5rem;padding:.3rem 0;border-top:1px dashed rgba(0,0,0,.12)}
    .qi-dup:first-of-type{border-top:0}
    .qi-dup .qi-dup-t{flex:1;min-width:0;line-height:1.3}
    .qi-dup .qi-dup-t b{font-family:"Courier New",monospace;color:#003a80}
    .qi-dup .qi-dup-t span{display:block;color:#475569;font-size:.8rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    #search_results .qi-empty{display:flex;align-items:center;gap:.75rem;flex-wrap:wrap;padding:.7rem .8rem;color:#475569}
    #search_results .qi-foot{padding:.35rem .8rem;font-size:.8rem;color:#64748b;border-top:1px solid #dbe7f5}
    #search_results .qi-foot a{font-weight:700}
    .qi-pen{border:0;background:transparent;color:#94a3b8;padding:0 .3rem;margin-left:.15rem;font-size:.72rem;line-height:1;cursor:pointer;vertical-align:baseline}
    .qi-pen:hover,.qi-pen:focus{color:#0d6efd;outline:none}
    .qi-ed{display:flex;align-items:center;gap:.3rem;flex-wrap:wrap}
    .qi-ed .qi-ed-in{flex:1;min-width:180px;font-weight:700;font-size:.88rem}
    .qi-ed .qi-ed-hint{flex-basis:100%;color:#64748b;font-size:.72rem;line-height:1.2}
</style>

<div class="modal fade" id="qiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus"></i> Créer un article</h5>
                <button type="button" class="close text-white" data-dismiss="modal" data-bs-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">
                <div id="qi_dups" class="qi-box"></div>
                <div class="qi-f">
                    <label for="qi_code">Référence *</label>
                    <input type="text" id="qi_code" class="form-control" maxlength="255" autocomplete="off" placeholder="Ex. PSH130.519.102.000">
                </div>
                <div class="qi-f">
                    <label for="qi_name">Désignation *</label>
                    <input type="text" id="qi_name" class="form-control" maxlength="255" autocomplete="off" placeholder="Ex. Jeu de plaquettes de frein avant">
                </div>
                <div class="qi-f">
                    <label for="qi_appel">Référence d'appel <small>(facultatif)</small></label>
                    <input type="text" id="qi_appel" class="form-control" maxlength="100" autocomplete="off">
                </div>
                <div class="row" id="qi_cat_wrap">
                    <div class="col-6 qi-f">
                        <label for="qi_cat">Famille <small>(facultatif)</small></label>
                        <select id="qi_cat" style="width:100%"></select>
                    </div>
                    <div class="col-6 qi-f">
                        <label for="qi_sub">Sous-famille <small>(facultatif)</small></label>
                        <select id="qi_sub" style="width:100%"></select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 qi-f">
                        <label for="qi_cost">Prix d'achat HT <small>(€)</small></label>
                        <input type="text" id="qi_cost" class="form-control" inputmode="decimal" autocomplete="off" placeholder="0.00">
                    </div>
                    <div class="col-6 qi-f">
                        <label for="qi_price">Prix de vente HT <small>(€)</small></label>
                        <input type="text" id="qi_price" class="form-control" inputmode="decimal" autocomplete="off" placeholder="0.00">
                    </div>
                </div>
                <div id="qi_err" class="qi-err"></div>
                <div class="text-muted" style="font-size:.75rem">L'article est ajouté au catalogue. Marque, TVA, fournisseur et autres détails se complètent ensuite dans la page Articles.</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="qi_save"><i class="fas fa-plus"></i> Créer et ajouter</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var URL_CHECK  = "{{ url('/sales/items/quick-check') }}";
    var URL_STORE  = "{{ url('/sales/items/quick-store') }}";
    var URL_RENAME = "{{ url('/sales/items/quick-rename') }}";
    var URL_SEARCH = "{{ url('/sales/items/search') }}";
    var CSRF = "{{ csrf_token() }}";
    var st = { force: false, exact: false, busy: false, seq: 0, timer: null };

    function esc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); }
    function num(v) { var n = parseFloat(String(v || '').replace(',', '.')); return isNaN(n) ? '' : n; }
    function toast(icon, title) { if (window.Swal) Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 2600 }); }
    function customerOk() {
        var c = $('#customer_id').val();
        if (!c || c === '%%%') { Swal.fire('Erreur', 'Veuillez sélectionner un client valide.', 'error'); return false; }
        return true;
    }
    function errMsg(xhr, dflt) {
        var j = xhr && xhr.responseJSON;
        if (j && j.errors) { for (var k in j.errors) { if (j.errors[k] && j.errors[k][0]) return j.errors[k][0]; } }
        if (j && j.message) return j.message;
        if (xhr && xhr.status === 404) return 'Fonction indisponible : les 3 routes « quick » ne sont pas encore ajoutées dans routes/web.php.';
        return dflt || 'Erreur, réessayez.';
    }

    // ── Article déjà existant ? (code, code sans espaces/tirets, référence d'appel)
    function renderDups(matches) {
        var $b = $('#qi_dups');
        if (!matches || !matches.length) { $b.hide().empty(); st.exact = false; st.force = false; setSaveLabel(); return; }
        var exact = matches.some(function (m) { return m.exact; });
        st.exact = exact; st.force = !exact;
        var h = '<div class="qi-t"><i class="fas fa-exclamation-triangle"></i> ' +
                (exact ? 'Cette référence existe déjà dans le catalogue' : 'Des articles très proches existent déjà : est-ce l\'un d\'eux ?') + '</div>';
        matches.forEach(function (m) {
            h += '<div class="qi-dup"><div class="qi-dup-t"><b>' + esc(m.code) + '</b>' +
                 (m.ref_appel ? ' <small>↪ ' + esc(m.ref_appel) + '</small>' : '') +
                 '<span>' + esc(m.name) + ' · ' + esc(m.sale_price) + ' € HT · stock ' + esc(m.stock) + '</span></div>' +
                 '<button type="button" class="btn btn-sm btn-success qi-use" data-code="' + esc(m.code) + '"><i class="fas fa-plus"></i> Utiliser</button></div>';
        });
        $b.toggleClass('qi-red', exact).toggleClass('qi-amber', !exact).html(h).show();
        setSaveLabel();
    }
    function setSaveLabel() {
        var $s = $('#qi_save');
        $s.prop('disabled', st.busy || st.exact);
        $s.html(st.busy ? '<i class="fas fa-spinner fa-spin"></i> Création…' : (st.force ? '<i class="fas fa-plus"></i> Créer quand même' : '<i class="fas fa-plus"></i> Créer et ajouter'));
    }
    function checkNow() {
        var code = $.trim($('#qi_code').val()), appel = $.trim($('#qi_appel').val());
        if (code.length < 2 && appel.length < 2) { renderDups([]); return; }
        var seq = ++st.seq;
        $.get(URL_CHECK, { code: code, ref_appel: appel }).done(function (d) {
            if (seq !== st.seq) return;
            renderDups(d && d.matches ? d.matches : []);
        });
    }
    $(document).on('input', '#qi_code, #qi_appel', function () { clearTimeout(st.timer); st.timer = setTimeout(checkNow, 350); });

    // ── Ajouter au document un article du catalogue (existant ou tout juste créé), avec la fiche complète renvoyée par la recherche
    function pick(code, fallback) {
        $.get(URL_SEARCH, { query: code }).done(function (data) {
            var found = null;
            (Array.isArray(data) ? data : []).forEach(function (i) { if (!found && String(i.code).toLowerCase() === String(code).toLowerCase()) found = i; });
            $(document).trigger('quickitem:pick', [found || fallback || { code: code, name: code, sale_price: 0, cost_price: 0, stock_quantity: 0, location: '', discount_rate: 0, discount_rate_jobber: 0, discount_rate_professionnel: 0 }]);
        }).fail(function () {
            $(document).trigger('quickitem:pick', [fallback || { code: code, name: code, sale_price: 0, cost_price: 0, stock_quantity: 0, location: '', discount_rate: 0, discount_rate_jobber: 0, discount_rate_professionnel: 0 }]);
        });
    }
    $(document).on('click', '.qi-use', function () {
        var code = $(this).attr('data-code');
        $('#qiModal').modal('hide');
        setTimeout(function () { pick(code); }, 350);
    });

    // ── Listes Famille / Sous-famille : recherchables (select2) et liées entre elles
    function s2($el, ph) {
        if (!$.fn.select2) return;
        if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
        $el.select2({ width: '100%', placeholder: ph, allowClear: true, dropdownParent: $('#qiModal'),
                      language: { noResults: function () { return 'Aucun résultat'; }, searching: function () { return 'Recherche…'; } } });
    }
    function fillSubs() {
        var cat = String($('#qi_cat').val() || '');
        var $sub = $('#qi_sub').empty().append('<option value=""></option>');
        (window.subcategoriesList || []).forEach(function (x) {
            if (cat && String(x.category_id) !== cat) return;
            $sub.append($('<option>').val(x.id).text((x.code ? x.code + ' – ' : '') + x.name));
        });
        $sub.val('');
        s2($sub, 'Sous-famille');
    }
    function fillCats() {
        var list = window.categoriesList || [];
        var $cat = $('#qi_cat').empty().append('<option value=""></option>');
        list.forEach(function (c) { $cat.append($('<option>').val(c.id).text(c.name)); });
        $cat.val('');
        $('#qi_cat_wrap').toggle(list.length > 0);
        s2($cat, 'Famille');
        fillSubs();
    }
    $(document).on('change', '#qi_cat', fillSubs);

    // ── Ouverture de la fenêtre
    function open(term) {
        if (!customerOk()) return;
        term = $.trim(term || '');
        var looksLikeRef = term !== '' && /^[^\s]+$/.test(term);
        $('#qi_code').val(looksLikeRef ? term : '');
        $('#qi_name').val(!looksLikeRef ? term : '');
        $('#qi_appel, #qi_cost, #qi_price').val('');
        fillCats();
        $('#qi_err').hide().empty();
        renderDups([]); st.busy = false; setSaveLabel();
        $('#qiModal').modal('show');
        setTimeout(function () { $(looksLikeRef ? '#qi_name' : '#qi_code').trigger('focus'); }, 400);
        if (looksLikeRef) checkNow();
    }

    // ── Création
    function save() {
        if (st.busy || st.exact) return;
        var code = $.trim($('#qi_code').val()), name = $.trim($('#qi_name').val());
        var $e = $('#qi_err').hide().empty();
        if (!code) { $e.text('La référence est obligatoire.').show(); $('#qi_code').trigger('focus'); return; }
        if (!name) { $e.text('La désignation est obligatoire.').show(); $('#qi_name').trigger('focus'); return; }
        var store = $('[name="store_id"]').first().val() || '';
        st.busy = true; setSaveLabel();
        $.post(URL_STORE, {
            _token: CSRF, code: code, name: name, ref_appel: $.trim($('#qi_appel').val()),
            cost_price: num($('#qi_cost').val()), sale_price: num($('#qi_price').val()),
            category_id: $('#qi_cat').val() || '', subcategory_id: $('#qi_sub').val() || '', store_id: store, force: st.force ? 1 : 0
        }).done(function (d) {
            st.busy = false;
            $('#qiModal').modal('hide');
            toast('success', 'Article créé : ' + d.code);
            var fb = { code: d.code, name: d.name, sale_price: num($('#qi_price').val()) || 0, cost_price: num($('#qi_cost').val()) || 0, stock_quantity: 0, location: '', discount_rate: 0, discount_rate_jobber: 0, discount_rate_professionnel: 0 };
            setTimeout(function () { pick(d.code, fb); }, 350);
        }).fail(function (xhr) {
            st.busy = false;
            if (xhr.status === 409 && xhr.responseJSON && xhr.responseJSON.matches) { renderDups(xhr.responseJSON.matches); if (!st.exact) { $e.text('Vérifie ci-dessus, puis clique sur « Créer quand même » si c\'est bien un nouvel article.').show(); } }
            else { setSaveLabel(); $e.text(errMsg(xhr)).show(); }
        });
    }
    $(document).on('click', '#qi_save', save);
    $(document).on('keydown', '#qiModal input', function (e) { if (e.which === 13) { e.preventDefault(); save(); } });

    // ── Déclencheurs : bouton de la barre de recherche, message « aucun article », lien sous la liste
    $(document).on('click', '#qi_open, .qi-open-btn, .qi-open-link', function (e) { e.preventDefault(); open($('#search_item').val()); });

    // ── Correction de la désignation d'un article, directement dans la ligne (crayon)
    function lineCode($r) { return $.trim($r.find('input[name$="[article_code]"]').first().val() || ''); }
    function textOf($s) { return $.trim($s.contents().filter(function () { return this.nodeType === 3; }).text()); }
    function decorate() {
        $('#lines_body td:nth-child(2) > span.des-name').each(function () {
            var $s = $(this);
            if ($s.find('.qi-pen').length) return;
            var code = lineCode($s.closest('tr'));
            if (!code || code.toUpperCase() === 'CONSIGNE') return;
            $s.append('<button type="button" class="qi-pen" title="Corriger la désignation de cet article"><i class="fas fa-pencil-alt"></i></button>');
        });
    }
    var decTimer = null;
    function scheduleDecorate() { clearTimeout(decTimer); decTimer = setTimeout(decorate, 30); }
    $(function () {
        var body = document.getElementById('lines_body');
        if (body && window.MutationObserver) new MutationObserver(scheduleDecorate).observe(body, { childList: true, subtree: true });
        decorate();
    });

    $(document).on('click', '.qi-pen', function () {
        var $s = $(this).closest('.des-name'), $r = $s.closest('tr'), code = lineCode($r), cur = textOf($s);
        if ($r.find('.qi-ed').length) return;
        var $ed = $('<span class="qi-ed"><input type="text" class="form-control form-control-sm qi-ed-in" maxlength="255">' +
            '<button type="button" class="btn btn-sm btn-success qi-ed-ok" title="Enregistrer"><i class="fas fa-check"></i></button>' +
            '<button type="button" class="btn btn-sm btn-light qi-ed-no" title="Annuler"><i class="fas fa-times"></i></button>' +
            '<span class="qi-ed-hint">Corrige l\'article <b>' + esc(code) + '</b> dans le catalogue : la nouvelle désignation s\'affichera aussi sur les autres documents.</span></span>');
        $ed.find('.qi-ed-in').val(cur);
        $s.hide().after($ed);
        $ed.find('.qi-ed-in').trigger('focus').each(function () { this.select(); });
    });
    function closeEditor($ed) { var $s = $ed.prev('.des-name'); $ed.remove(); $s.show(); }
    $(document).on('click', '.qi-ed-no', function () { closeEditor($(this).closest('.qi-ed')); });
    $(document).on('keydown', '.qi-ed-in', function (e) {
        if (e.which === 13) { e.preventDefault(); e.stopPropagation(); $(this).closest('.qi-ed').find('.qi-ed-ok').trigger('click'); }
        else if (e.which === 27) { e.preventDefault(); e.stopPropagation(); closeEditor($(this).closest('.qi-ed')); }
    });
    $(document).on('click', '.qi-ed-ok', function () {
        var $ed = $(this).closest('.qi-ed'), $s = $ed.prev('.des-name'), $r = $s.closest('tr'), code = lineCode($r);
        var name = $.trim($ed.find('.qi-ed-in').val()), old = textOf($s), $btn = $(this);
        if (!name) { toast('warning', 'La désignation ne peut pas être vide.'); return; }
        if (name === old) { closeEditor($ed); return; }
        $btn.prop('disabled', true);
        $.post(URL_RENAME, { _token: CSRF, code: code, name: name }).done(function (d) {
            var nn = d && d.name ? d.name : name;
            var $pen = $s.find('.qi-pen').detach();
            $s.text(nn).append($pen);
            $r.find('.stock-details-btn').attr('data-name', nn);
            var di = $r.data('draftItem'); if (di) di.name = nn;
            closeEditor($ed);
            toast('success', 'Désignation mise à jour dans le catalogue');
            $('#lines_body tr').each(function () {
                var $o = $(this); if ($o.is($r) || lineCode($o) !== code) return;
                var $d = $o.find('td:nth-child(2) > span.des-name').first(); if (!$d.length) return;
                var $p = $d.find('.qi-pen').detach(); $d.text(nn).append($p);
                $o.find('.stock-details-btn').attr('data-name', nn);
                var od = $o.data('draftItem'); if (od) od.name = nn;
            });
            $(document).trigger('quickitem:renamed', [code, nn]);
        }).fail(function (xhr) { $btn.prop('disabled', false); toast('error', errMsg(xhr, 'Modification impossible.')); });
    });

    // ── Textes de la liste de résultats (utilisés par renderResults de chaque page)
    window.QuickItem = {
        open: open,
        emptyHtml: function (nothingAtAll, term) {
            term = $.trim(term || '');
            if (!nothingAtAll || term.length < 3) return '<div class="sr-empty p-2 text-muted">Aucun article trouvé' + (nothingAtAll ? '.' : ' avec ces filtres.') + '</div>';
            return '<div class="sr-empty qi-empty"><span>Aucun article « <b>' + esc(term) + '</b> » dans le catalogue.</span>' +
                   '<button type="button" class="btn btn-primary btn-sm qi-open-btn"><i class="fas fa-plus"></i> Créer cet article</button></div>';
        },
        footHtml: function (term) {
            term = $.trim(term || '');
            if (term.length < 3) return '';
            return '<div class="sr-empty qi-foot">Ce n\'est pas l\'article cherché ? <a href="#" class="qi-open-link">Créer « ' + esc(term) + ' »</a></div>';
        }
    };
})();
</script>
