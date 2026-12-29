{{-- Import Excel des clients : fenêtre + script. Inclus dans customers.blade.php (variables : $tvaGroups, $discountGroups, $paymentModes, $paymentTerms). --}}
<style>
#importCustomersModal .cim-info{background:#EFF6FF;border:1px solid #BFDBFE;border-radius:10px;padding:10px 14px;font-size:.82rem;color:#1E3A8A;line-height:1.55;margin-bottom:14px}
#importCustomersModal .cim-info b{font-weight:700}
#importCustomersModal .cim-drop{font-size:.9rem!important;text-transform:none!important;font-weight:400!important;letter-spacing:0!important;display:flex;align-items:center;gap:12px;border:2px dashed #CBD5E1;border-radius:12px;background:#fff;padding:14px 16px;cursor:pointer;transition:border-color .2s,background .2s}
#importCustomersModal .cim-drop:hover,#importCustomersModal .cim-drop.has-file{border-color:#3B82F6;background:#F8FAFF}
#importCustomersModal .cim-drop i{font-size:1.5rem;color:#10B981}
#importCustomersModal .cim-drop .cim-fname{font-weight:700;font-size:.9rem;color:#1E2D4A;word-break:break-all}
#importCustomersModal .cim-drop .cim-fhint{font-size:.76rem;color:#64748B}
#importCustomersModal .cim-tpl{font-size:.8rem;font-weight:600;white-space:nowrap}
#importCustomersModal .cim-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:10px;margin:2px 0 14px}
#importCustomersModal .cim-tile{background:#fff;border:1px solid #E2E8F0;border-radius:10px;padding:10px 12px}
#importCustomersModal .cim-tile .n{font-size:1.45rem;font-weight:800;line-height:1.1;color:#1E2D4A}
#importCustomersModal .cim-tile .l{font-size:.72rem;color:#64748B;margin-top:2px}
#importCustomersModal .cim-tile.ok .n{color:#059669}
#importCustomersModal .cim-tile.warn .n{color:#B45309}
#importCustomersModal .cim-tile.bad .n{color:#DC2626}
#importCustomersModal .cim-range{display:flex;align-items:center;gap:8px;flex-wrap:wrap;background:#ECFDF5;border:1px solid #A7F3D0;border-radius:10px;padding:9px 14px;font-size:.84rem;color:#065F46;margin-bottom:12px}
#importCustomersModal .cim-range code{background:#fff;border:1px solid #A7F3D0;border-radius:6px;padding:1px 8px;color:#065F46;font-weight:700}
#importCustomersModal .cim-range.none{background:#FEF3C7;border-color:#FDE68A;color:#92400E}
#importCustomersModal table.cim-t{width:100%;font-size:.8rem;background:#fff;border:1px solid #E2E8F0;border-radius:8px;border-collapse:separate;border-spacing:0;overflow:hidden}
#importCustomersModal table.cim-t th{background:#F1F5F9;color:#475569;font-weight:700;padding:6px 10px;text-align:left}
#importCustomersModal table.cim-t td{padding:5px 10px;border-top:1px solid #F1F5F9}
#importCustomersModal table.cim-t td.c{font-weight:700;color:#1E3A8A;white-space:nowrap}
#importCustomersModal details.cim-d{margin-top:10px;background:#fff;border:1px solid #E2E8F0;border-radius:8px;padding:6px 12px;font-size:.8rem}
#importCustomersModal details.cim-d summary{cursor:pointer;font-weight:700;color:#334155;padding:3px 0}
#importCustomersModal details.cim-d ul{margin:6px 0 4px;padding-left:18px;max-height:170px;overflow:auto;color:#475569}
#importCustomersModal details.cim-d li{margin-bottom:2px}
#importCustomersModal .cim-note{font-size:.76rem;color:#64748B;margin-top:8px}
#importCustomersModal .cim-err{display:none;margin-top:12px;background:#FEF2F2;border:1px solid #FECACA;color:#991B1B;border-radius:10px;padding:9px 14px;font-size:.84rem}
#importCustomersModal .cim-done{text-align:center;padding:18px 6px 10px}
#importCustomersModal .cim-done i{font-size:2.4rem;color:#10B981}
#importCustomersModal .cim-done h5{margin:10px 0 4px;font-weight:700;color:#1E2D4A}
#importCustomersModal button[disabled]{opacity:.5;cursor:not-allowed;transform:none!important;box-shadow:none!important}
#importCustomersModal label.az-label{font-size:.73rem!important;text-transform:uppercase!important;letter-spacing:.06em!important}
@media(max-width:620px){#importCustomersModal .cim-grid{grid-template-columns:repeat(2,1fr)}}
</style>

<div class="modal fade az-modal" id="importCustomersModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <div>
          <div class="modal-title">Importer des clients</div>
          <div class="modal-subtitle">Excel ou CSV · le code vient de la souche client · aucun nom en double</div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <form id="cimForm" onsubmit="return false" autocomplete="off">
        @csrf
        <div class="modal-body" style="max-height:68vh;overflow-y:auto">

          {{-- Étape 1 : fichier + valeurs par défaut --}}
          <div id="cimS1">
            <div class="cim-info">
              <b>Code client :</b> attribué automatiquement par la souche « client », dans l'ordre du fichier (ne le mettez pas dans le fichier).<br>
              <b>Doublons :</b> un client dont le nom existe déjà, ou qui apparaît deux fois dans le fichier, n'est pas importé.<br>
              <b>Solde :</b> chaque client démarre à 0. Seul le <b>Nom</b> est obligatoire.
            </div>

            <label class="cim-drop" id="cimDrop" for="cimFile">
              <i class="fas fa-file-excel"></i>
              <span style="flex:1;min-width:0">
                <span class="cim-fname d-block" id="cimFname">Choisir un fichier .xlsx, .xls ou .csv</span>
                <span class="cim-fhint d-block" id="cimFhint">Première ligne = noms des colonnes · 20 000 lignes maximum</span>
              </span>
              <a class="cim-tpl" href="{{ url('/customers/import/template') }}" onclick="event.stopPropagation()"><i class="fas fa-download"></i> Modèle Excel</a>
            </label>
            <input type="file" id="cimFile" name="file" accept=".xlsx,.xls,.csv" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">

            <div class="az-section-title" style="margin-top:18px"><i class="fas fa-sliders-h"></i> Valeurs par défaut <span style="font-weight:500;text-transform:none;letter-spacing:0;color:#64748B"> — utilisées quand la colonne est vide ou inconnue</span></div>
            <div class="az-field-group" style="grid-template-columns:1fr 1fr">
              <div class="az-field">
                <label class="az-label">Groupe TVA <span class="required">*</span></label>
                <select name="tva_group_id" class="az-input az-select" required>
                  @foreach($tvaGroups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->rate }}%)</option>
                  @endforeach
                </select>
              </div>
              <div class="az-field">
                <label class="az-label">Groupe remise <span class="required">*</span></label>
                <select name="discount_group_id" class="az-input az-select" required>
                  @foreach($discountGroups as $group)
                    <option value="{{ $group->id }}">{{ $group->name }} ({{ $group->discount_rate }}%)</option>
                  @endforeach
                </select>
              </div>
              <div class="az-field">
                <label class="az-label">Mode de paiement <span class="required">*</span></label>
                <select name="payment_mode_id" class="az-input az-select" required>
                  @foreach($paymentModes as $mode)
                    <option value="{{ $mode->id }}">{{ $mode->name }}</option>
                  @endforeach
                </select>
              </div>
              <div class="az-field">
                <label class="az-label">Condition de paiement <span class="required">*</span></label>
                <select name="payment_term_id" class="az-input az-select" required>
                  @foreach($paymentTerms as $term)
                    <option value="{{ $term->id }}">{{ $term->label }} : {{ $term->days }} jours</option>
                  @endforeach
                </select>
              </div>
            </div>
          </div>

          {{-- Étape 2 : résultat de l'analyse --}}
          <div id="cimS2" style="display:none"></div>

          {{-- Étape 3 : terminé --}}
          <div id="cimS3" style="display:none"></div>

          <div class="cim-err" id="cimErr"></div>
        </div>

        <div class="modal-footer" style="display:flex;justify-content:space-between;align-items:center">
          <button type="button" class="az-btn-prev" id="cimBack" style="display:none"><i class="fas fa-arrow-left"></i> Changer de fichier</button>
          <span id="cimSpacer"></span>
          <div class="d-flex gap-2">
            <button type="button" class="az-btn-prev" data-bs-dismiss="modal" id="cimClose">Fermer</button>
            <button type="button" class="az-btn-next" id="cimAnalyze" disabled><i class="fas fa-search"></i> Analyser le fichier</button>
            <button type="button" class="az-btn-submit" id="cimRun" style="display:none"><i class="fas fa-check"></i> Importer</button>
            <button type="button" class="az-btn-submit" id="cimReload" style="display:none"><i class="fas fa-sync-alt"></i> Actualiser la liste</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
(function () {
  var URL_PREVIEW = @json(url('/customers/import/preview'));
  var URL_IMPORT  = @json(url('/customers/import'));
  var $ = function (id) { return document.getElementById(id); };
  var form = $('cimForm'), file = $('cimFile');
  var s1 = $('cimS1'), s2 = $('cimS2'), s3 = $('cimS3'), err = $('cimErr');
  var bBack = $('cimBack'), bAn = $('cimAnalyze'), bRun = $('cimRun'), bReload = $('cimReload'), bClose = $('cimClose');
  var busy = false;

  function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
  function plural(n, one, many) { return n + ' ' + (n > 1 ? many : one); }
  function showErr(m) { err.textContent = m || ''; err.style.display = m ? 'block' : 'none'; }

  function step(n) {
    s1.style.display = n === 1 ? '' : 'none';
    s2.style.display = n === 2 ? '' : 'none';
    s3.style.display = n === 3 ? '' : 'none';
    bBack.style.display   = n === 2 ? '' : 'none';
    bAn.style.display     = n === 1 ? 'flex' : 'none';
    bRun.style.display    = n === 2 ? 'flex' : 'none';   // .az-btn-submit est en display:none dans la feuille de style
    bReload.style.display = n === 3 ? 'flex' : 'none';
    bClose.style.display  = n === 3 ? 'none' : '';
    showErr('');
  }

  function reset() {
    file.value = '';
    $('cimFname').textContent = 'Choisir un fichier .xlsx, .xls ou .csv';
    $('cimFhint').textContent = 'Première ligne = noms des colonnes · 20 000 lignes maximum';
    $('cimDrop').classList.remove('has-file');
    bAn.disabled = true;
    s2.innerHTML = ''; s3.innerHTML = '';
    step(1);
  }

  file.addEventListener('change', function () {
    var f = file.files && file.files[0];
    $('cimDrop').classList.toggle('has-file', !!f);
    if (f) {
      $('cimFname').textContent = f.name;
      $('cimFhint').textContent = (f.size / 1024 < 1024 ? Math.round(f.size / 1024) + ' Ko' : (f.size / 1048576).toFixed(1) + ' Mo') + ' · prêt à analyser';
    }
    bAn.disabled = !f;
    showErr('');
  });

  function send(url) {
    var fd = new FormData(form);
    return fetch(url, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) {
        return r.text().then(function (t) {
          var j = null; try { j = JSON.parse(t); } catch (e) {}
          if (r.ok && j) return j;
          var msg = 'Erreur ' + r.status + '.';
          if (j && j.errors) { var k = Object.keys(j.errors)[0]; msg = j.errors[k][0]; }
          else if (j && j.message) msg = j.message;
          else if (r.status === 419) msg = 'Session expirée : rechargez la page puis recommencez.';
          else if (r.status === 403) msg = 'Vous n\'avez pas l\'autorisation d\'importer des clients.';
          else if (r.status === 413) msg = 'Fichier trop lourd pour le serveur.';
          throw new Error(msg);
        });
      });
  }

  function list(title, items, fmt) {
    if (!items || !items.length) return '';
    return '<details class="cim-d"><summary>' + esc(title) + ' (' + items.length + (items.length >= 200 ? '+' : '') + ')</summary><ul>' + items.map(fmt).join('') + '</ul></details>';
  }

  function renderPlan(d) {
    var h = '';
    h += '<div class="cim-grid">'
      + '<div class="cim-tile ok"><div class="n">' + d.create_count + '</div><div class="l">clients à créer</div></div>'
      + '<div class="cim-tile warn"><div class="n">' + d.skip_db + '</div><div class="l">déjà en base (ignorés)</div></div>'
      + '<div class="cim-tile warn"><div class="n">' + d.skip_file + '</div><div class="l">doublons du fichier</div></div>'
      + '<div class="cim-tile ' + (d.error_count ? 'bad' : '') + '"><div class="n">' + d.error_count + '</div><div class="l">lignes en erreur</div></div>'
      + '</div>';
    if (d.create_count) {
      h += '<div class="cim-range"><i class="fas fa-hashtag"></i> Codes attribués : <code>' + esc(d.first_code) + '</code>'
        + (d.last_code !== d.first_code ? ' à <code>' + esc(d.last_code) + '</code>' : '') + '</div>';
      h += '<table class="cim-t"><thead><tr><th>Code</th><th>Nom</th><th>Type</th><th>Ville</th><th>Téléphone</th></tr></thead><tbody>'
        + d.sample.map(function (r) { return '<tr><td class="c">' + esc(r.code) + '</td><td>' + esc(r.name) + '</td><td>' + esc(r.type) + '</td><td>' + esc(r.city || '') + '</td><td>' + esc(r.phone1 || '') + '</td></tr>'; }).join('')
        + '</tbody></table>';
      if (d.create_count > d.sample.length) h += '<div class="cim-note">… et ' + (d.create_count - d.sample.length) + ' autre(s) client(s).</div>';
    } else {
      h += '<div class="cim-range none"><i class="fas fa-exclamation-triangle"></i> Aucun client à créer avec ce fichier.</div>';
    }
    h += list('Ignorés : nom déjà existant', d.skipped, function (s) { return '<li>Ligne ' + s.line + ' — <b>' + esc(s.name) + '</b> : ' + esc(s.detail) + '</li>'; });
    h += list('Lignes en erreur (non importées)', d.errors, function (s) { return '<li>Ligne ' + s.line + (s.name ? ' — <b>' + esc(s.name) + '</b>' : '') + ' : ' + esc(s.message) + '</li>'; });
    h += list('Avertissements (importés quand même)', d.warnings, function (s) { return '<li>Ligne ' + s.line + ' — <b>' + esc(s.name) + '</b> : ' + esc(s.message) + '</li>'; });
    if (d.code_ignored) h += '<div class="cim-note"><i class="fas fa-info-circle"></i> La colonne « Code » du fichier est ignorée : les codes viennent de la souche client.</div>';
    if (d.ignored_columns && d.ignored_columns.length) h += '<div class="cim-note"><i class="fas fa-info-circle"></i> Colonnes non reconnues, ignorées : ' + d.ignored_columns.map(esc).join(', ') + '.</div>';
    s2.innerHTML = h;
    bRun.disabled = !d.create_count;
    bRun.innerHTML = '<i class="fas fa-check"></i> Importer ' + plural(d.create_count, 'client', 'clients');
  }

  function renderDone(d) {
    s3.innerHTML = '<div class="cim-done"><i class="fas fa-check-circle"></i><h5>' + plural(d.created, 'client importé', 'clients importés') + '</h5>'
      + '<div style="color:#475569;font-size:.88rem">Codes <b>' + esc(d.first_code) + '</b>' + (d.last_code !== d.first_code ? ' à <b>' + esc(d.last_code) + '</b>' : '') + '</div>'
      + '<div class="cim-note" style="margin-top:10px">' + d.skip_db + ' déjà en base · ' + d.skip_file + ' doublon(s) du fichier · ' + d.error_count + ' erreur(s)</div></div>';
  }

  bAn.addEventListener('click', function () {
    if (busy || !file.files.length) return;
    busy = true; bAn.disabled = true; bAn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyse…'; showErr('');
    send(URL_PREVIEW).then(function (d) { renderPlan(d); step(2); })
      .catch(function (e) { showErr(e.message); })
      .then(function () { busy = false; bAn.disabled = !file.files.length; bAn.innerHTML = '<i class="fas fa-search"></i> Analyser le fichier'; });
  });

  bRun.addEventListener('click', function () {
    if (busy) return;
    busy = true; bRun.disabled = true; bBack.disabled = true; var old = bRun.innerHTML;
    bRun.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Import en cours…'; showErr('');
    send(URL_IMPORT).then(function (d) { renderDone(d); step(3); })
      .catch(function (e) { showErr(e.message); bRun.disabled = false; bRun.innerHTML = old; })
      .then(function () { busy = false; bBack.disabled = false; });
  });

  bBack.addEventListener('click', function () { if (!busy) { s2.innerHTML = ''; step(1); } });
  bReload.addEventListener('click', function () { window.location.reload(); });
  $('importCustomersModal').addEventListener('hidden.bs.modal', function () {
    if (busy) return;
    if (s3.style.display !== 'none') window.location.reload();   // import terminé : la liste doit se mettre à jour
    else reset();
  });
})();
</script>
