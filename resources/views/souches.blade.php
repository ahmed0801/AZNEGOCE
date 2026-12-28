@extends('layouts.erp')
@section('title', 'Souches de numérotation — AZ ERP')

@section('head')
<style>
#sox,#so-box{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--ok:#0E9F6E;--warn:#B7791F;--bad:#C53030}
#sox{color:var(--ink)}#sox *{box-sizing:border-box}
#sox .so-hd{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:16px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;border-radius:14px 14px 0 0}
#sox .so-hd h1{margin:0;font-size:1.2rem;font-weight:800;color:#fff}#sox .so-hd p{margin:2px 0 0;font-size:.8rem;opacity:.8;color:#fff}#sox .so-hd .sp{flex:1}
.so-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:700;font-size:.85rem;cursor:pointer;background:var(--bl);color:#fff;display:inline-flex;align-items:center;gap:7px;line-height:1.2;text-decoration:none}
.so-btn:hover{filter:brightness(1.08);color:#fff}.so-btn.white{background:#fff;color:var(--bl)}.so-btn.white:hover{color:var(--bl)}
.so-btn.ghost{background:#fff;color:var(--bl);border:1.5px solid #BFD3FF}.so-btn.ghost:hover{background:#F3F7FF;color:var(--bl)}
.so-btn.red{background:#fff;color:var(--bad);border:1.5px solid #F3C4C4}.so-btn.red:hover{background:#FEF3F3;color:var(--bad)}
.so-btn.sm{padding:6px 11px;font-size:.78rem;border-radius:8px}.so-btn[disabled]{opacity:.45;cursor:not-allowed;filter:none}
#sox .so-body{background:var(--bg);padding:16px 22px 24px;border:1px solid var(--line);border-top:0;border-radius:0 0 14px 14px}
#sox .so-note{display:flex;gap:10px;align-items:flex-start;padding:11px 14px;border-radius:12px;font-size:.84rem;margin-bottom:12px;line-height:1.4}
#sox .so-note i{margin-top:2px}
#sox .so-note.ok{background:#E8F8F1;border:1px solid #BFE9D6;color:#0B6B49}#sox .so-note.err{background:#FEECEC;border:1px solid #F7C4C4;color:#9B2323}
#sox .so-note.warn{background:#FFF6E3;border:1px solid #F3DDA6;color:#7A5410}#sox .so-note.info{background:#EAF1FF;border:1px solid #C9DBFF;color:#1B4DB5}
#sox .so-note code{background:rgba(0,0,0,.07);padding:1px 5px;border-radius:5px;font-size:.78rem}
#sox .so-miss{display:flex;gap:6px;flex-wrap:wrap;margin-top:7px}
#sox .so-miss button{border:1.5px dashed #E2C277;background:#fff;color:#7A5410;border-radius:999px;padding:3px 11px;font-size:.76rem;font-weight:700;cursor:pointer}
#sox .so-miss button:hover{background:#FFF9EA}
#sox .so-q{position:relative;max-width:380px;margin-bottom:16px}
#sox .so-q i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#8794AE;font-size:.85rem}
#sox .so-q input{width:100%;padding:9px 12px 9px 34px;border:1.5px solid var(--line);border-radius:10px;font-size:.88rem;background:#fff;color:var(--ink);height:auto}
#sox .so-q input:focus{outline:0;border-color:#8FB1FF;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#sox .so-grp{margin-bottom:22px}
#sox .so-grp h2{margin:0 0 10px;font-size:1rem;font-weight:800;display:flex;align-items:center;gap:8px}
#sox .so-grp h2 span{background:#EEF2F9;color:#4A5876;border-radius:999px;padding:0 9px;font-size:.72rem}
#sox .so-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(310px,1fr));gap:12px}
#sox .so-card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 3px rgba(22,35,62,.05);padding:14px 16px;border-top:4px solid #B8C2D6;display:flex;flex-direction:column;gap:9px}
#sox .so-card.yr{border-top-color:#0E9F6E}
#sox .so-top{display:flex;gap:10px;align-items:center}
#sox .so-ic{width:36px;height:36px;border-radius:10px;background:#E4EDFF;color:#2563EB;display:flex;align-items:center;justify-content:center;flex:0 0 36px}
#sox .so-card.yr .so-ic{background:#DDF5EA;color:#0E9F6E}
#sox .so-top b{display:block;font-size:.95rem;line-height:1.2}#sox .so-top small{color:var(--mut);font-size:.74rem}
#sox .so-next{background:#F5F8FD;border:1px solid #E3E9F3;border-radius:10px;padding:8px 12px}
#sox .so-next small{display:block;color:var(--mut);font-size:.7rem;font-weight:700}
#sox .so-next code{font-size:1.15rem;font-weight:800;color:#16233E;background:none;padding:0;letter-spacing:.3px}
#sox .so-meta{display:flex;gap:6px;flex-wrap:wrap}
#sox .so-chip{display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#sox .so-chip.green{background:#DDF5EA;color:#0B6B49}#sox .so-chip.amber{background:#FDF0D2;color:#8A5A0B}
#sox .so-fc{font-size:.78rem;color:#4A5876;line-height:1.55}
#sox .so-fc b{font-weight:700;color:#1E2D4A}#sox .so-fc code{background:#EEF2F9;border-radius:5px;padding:0 5px;font-size:.76rem;color:#1E2D4A}
#sox .so-act{display:flex;gap:6px;flex-wrap:wrap;margin-top:auto;padding-top:3px}
#sox .so-empty{display:none;text-align:center;padding:30px;color:var(--mut);background:#fff;border:1px dashed var(--line);border-radius:14px}
/* fenêtre */
#so-ov{position:fixed;inset:0;background:rgba(15,23,42,.55);display:none;align-items:flex-start;justify-content:center;z-index:2000;overflow:auto;padding:28px 12px}
#so-ov.on{display:flex}
#so-box{background:#fff;border-radius:16px;width:100%;max-width:700px;box-shadow:0 24px 60px rgba(15,23,42,.35);color:#1E2D4A}
#so-box label{text-transform:none!important;letter-spacing:0!important;white-space:normal!important}
#so-box .mh{display:flex;align-items:center;gap:10px;padding:16px 20px;border-bottom:1px solid #E3E9F3}
#so-box .mh h3{margin:0;font-size:1.05rem;font-weight:800;flex:1}
#so-box .x{border:0;background:#EEF2F9;border-radius:8px;width:34px;height:34px;cursor:pointer;font-size:1rem;color:#4A5876}
#so-box .mb{padding:18px 20px}
#so-box .g2{display:grid;grid-template-columns:1fr 1fr;gap:0 14px}
@media(max-width:620px){#so-box .g2{grid-template-columns:1fr}}
#so-box label.f{display:block;font-size:12.5px!important;font-weight:700;color:#4A5876!important;margin:0 0 4px}
#so-box .fld{margin-bottom:13px}
#so-box input[type=text],#so-box input[type=number],#so-box select{width:100%;padding:9px 11px;border:1.5px solid #D5DDEB;border-radius:10px;font-size:.9rem;background:#fff;color:#1E2D4A;height:auto}
#so-box input:focus,#so-box select:focus{outline:0;border-color:#8FB1FF;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#so-box input[disabled],#so-box select[disabled]{background:#F3F6FB;color:#6B7A99}
#so-box .hint{font-size:.74rem;color:#6B7A99;margin-top:4px;line-height:1.35}
#so-box .tk{display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin:-4px 0 12px;font-size:.76rem;color:#6B7A99}
#so-box .tk button{border:1.5px solid #BFD3FF;background:#fff;color:#2563EB;border-radius:8px;padding:2px 9px;font-size:.78rem;font-weight:700;cursor:pointer;font-family:monospace}
#so-box .mode{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}
@media(max-width:620px){#so-box .mode{grid-template-columns:1fr}}
#so-box .mode label{display:flex;gap:10px;align-items:flex-start;border:1.5px solid #D5DDEB;border-radius:12px;padding:11px 13px;cursor:pointer;margin:0;color:#1E2D4A!important;font-size:13px!important}
#so-box .mode label.on{border-color:#2563EB;background:#F3F7FF}
#so-box .mode input{margin-top:3px;width:17px;height:17px;flex:0 0 17px}
#so-box .mode b{display:block;font-size:.88rem}#so-box .mode span{font-size:.76rem;color:#6B7A99;font-weight:400!important}
#so-box .pv{background:#F5F8FD;border:1px solid #E3E9F3;border-radius:12px;padding:12px 14px;margin-bottom:6px}
#so-box .pv small{display:block;color:#6B7A99;font-size:.72rem;font-weight:700;margin-bottom:2px}
#so-box .pv code{font-size:1.2rem;font-weight:800;color:#16233E;background:none;padding:0}
#so-box .pv .yrs{margin-top:8px;font-size:.8rem;color:#4A5876;line-height:1.6}
#so-box .pv .yrs code{font-size:.8rem;background:#EAEFF8;border-radius:5px;padding:0 5px;font-weight:700}
#so-box .warn{display:none;background:#FFF6E3;border:1px solid #F3DDA6;color:#7A5410;border-radius:10px;padding:9px 12px;font-size:.8rem;margin-bottom:12px}
#so-box .warn label{display:flex;gap:8px;align-items:center;margin:6px 0 0;font-size:.8rem!important;color:#7A5410!important;font-weight:700;cursor:pointer}
#so-box .errs{display:none;background:#FEECEC;border:1px solid #F7C4C4;color:#9B2323;border-radius:12px;padding:10px 14px;font-size:.84rem;margin:14px 20px 0}
#so-box .errs ul{margin:0;padding-left:18px}
#so-box .mf{display:flex;gap:10px;justify-content:flex-end;padding:14px 20px;border-top:1px solid #E3E9F3;background:#FAFBFE;border-radius:0 0 16px 16px}
</style>
@endsection

@section('content')
<div id="sox">
    <div class="so-hd">
        <div><h1><i class="fas fa-hashtag"></i> Souches de numérotation</h1><p>Le format des numéros de chaque document, et leur passage automatique à l'année suivante.</p></div>
        <div class="sp"></div>
        <button type="button" class="so-btn white" id="so-new"><i class="fas fa-plus-circle"></i> Nouvelle souche</button>
    </div>
    <div class="so-body">
        @if(session('success'))<div class="so-note ok"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>@endif
        @if(session('error'))<div class="so-note err"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>@endif

        @if(!$yearOk)
            <div class="so-note warn"><i class="fas fa-exclamation-triangle"></i><div><b>Souches par année non activées.</b> Lancez <code>php artisan migrate</code> sur le serveur pour pouvoir remettre les compteurs à zéro chaque année. Tout le reste fonctionne normalement en attendant.</div></div>
        @endif

        @if(count($missing))
            <div class="so-note warn"><i class="fas fa-exclamation-triangle"></i><div><b>{{ count($missing) }} type{{ count($missing) > 1 ? 's' : '' }} de document sans souche.</b> Tant qu'elle n'existe pas, ces documents ne peuvent pas être créés. Cliquez pour la créer :
                <div class="so-miss">@foreach($missing as $m)<button type="button" data-miss="{{ $m['type'] }}">+ {{ $m['label'] }}</button>@endforeach</div></div></div>
        @endif

        <div class="so-q"><i class="fas fa-search"></i><input type="text" id="so-q" placeholder="Rechercher une souche…" autocomplete="off"></div>

        @php
            $order = ['Ventes', 'Achats', 'Tiers', 'Autres'];
            $byGroup = [];
            foreach ($rows as $r) $byGroup[$r['group']][] = $r;
        @endphp
        @foreach($order as $g)
            @if(!empty($byGroup[$g]))
                <section class="so-grp" data-g>
                    <h2>{{ $g }} <span>{{ count($byGroup[$g]) }}</span></h2>
                    <div class="so-grid">
                        @foreach($byGroup[$g] as $r)
                            <div class="so-card {{ $r['yearly'] ? 'yr' : '' }}" data-s="{{ mb_strtolower($r['label'] . ' ' . $r['code'] . ' ' . $r['name'] . ' ' . $r['next']) }}">
                                <div class="so-top"><div class="so-ic"><i class="fas {{ $r['icon'] }}"></i></div><div><b>{{ $r['label'] }}</b><small>{{ $r['name'] }} · code {{ $r['code'] }}</small></div></div>
                                <div class="so-next"><small>Prochain numéro</small><code>{{ $r['next'] }}</code></div>
                                <div class="so-meta">
                                    @if($r['yearly'])<span class="so-chip green"><i class="fas fa-sync-alt"></i> Repart de {{ $r['start'] + 1 }} chaque année · {{ $r['year'] }}</span>@else<span class="so-chip"><i class="fas fa-infinity"></i> Numérotation continue</span>@endif
                                    <span class="so-chip">{{ $r['length'] }} chiffres</span>
                                    <span class="so-chip">Dernier : {{ $r['last'] }}</span>
                                </div>
                                @if($r['yearly'])
                                    <div class="so-fc"><b>Années suivantes :</b> @foreach($r['forecast'] as $f){{ $f['year'] }} → <code>{{ $f['first'] }}</code>{{ $loop->last ? '' : ' · ' }}@endforeach
                                        @if(count($r['history']))<br><b>Années passées :</b> @foreach($r['history'] as $h){{ $h['year'] }} : {{ $h['last'] }} documents{{ $loop->last ? '' : ' · ' }}@endforeach @endif</div>
                                @endif
                                <div class="so-act">
                                    <button type="button" class="so-btn sm" data-so-edit="{{ $r['id'] }}"><i class="fas fa-edit"></i> Modifier</button>
                                    @if($r['yearly'] && count($r['forecast']))
                                        <button type="button" class="so-btn ghost sm" title="Prépare dès maintenant la souche de l'année suivante"
                                            data-azv-post="{{ url('/souche/' . $r['id']) }}" data-method="PUT" data-fields='{"action":"rollover_now"}'
                                            data-title="Passer à {{ $r['forecast'][0]['year'] }} maintenant ?"
                                            data-text="Le compteur repart de {{ $r['start'] + 1 }} et le prochain numéro sera {{ $r['forecast'][0]['first'] }}. Les documents créés à partir de maintenant porteront l'année {{ $r['forecast'][0]['year'] }}."
                                            data-btn="Passer à {{ $r['forecast'][0]['year'] }}" data-tone="blue" data-icon="fa-forward"><i class="fas fa-forward"></i> Passer à {{ $r['forecast'][0]['year'] }}</button>
                                    @endif
                                    <button type="button" class="so-btn red sm" title="Supprimer cette souche"
                                        data-azv-post="{{ url('/souche/' . $r['id']) }}" data-method="DELETE" data-title="Supprimer la souche « {{ $r['label'] }} » ?"
                                        data-text="Les documents de ce type ne pourront plus être créés tant que la souche n'est pas recréée. Les documents existants ne changent pas."
                                        data-btn="Supprimer" data-tone="red" data-icon="fa-trash"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach
        <div class="so-empty" id="so-empty"><i class="fas fa-search" style="font-size:1.3rem"></i><div style="margin-top:8px;font-weight:700">Aucune souche ne correspond</div></div>
    </div>
</div>

<div id="so-ov" aria-hidden="true">
    <form id="so-box" method="POST" action="{{ route('souche.store') }}" autocomplete="off" role="dialog" aria-modal="true">
        @csrf
        <input type="hidden" name="_method" id="so-method" value="PUT" disabled>
        <input type="hidden" name="_id" id="so-id" value="">
        <div class="mh"><h3 id="so-title">Nouvelle souche</h3><button type="button" class="x" id="so-x" aria-label="Fermer">&times;</button></div>
        <div class="errs" id="so-errs"></div>
        <div class="mb">
            <div class="g2">
                <div class="fld"><label class="f" for="so-type">Type de document</label>
                    <select id="so-type" name="type" required>
                        <option value="">Choisir…</option>
                        @foreach($types as $tk => $tv)<option value="{{ $tk }}">{{ $tv[0] }}</option>@endforeach
                    </select></div>
                <div class="fld"><label class="f" for="so-name">Nom</label><input type="text" id="so-name" name="name" required maxlength="255"></div>
                <div class="fld"><label class="f" for="so-code">Code</label><input type="text" id="so-code" name="code" required maxlength="100"><div class="hint">Identifiant interne, unique.</div></div>
                <div class="fld"><label class="f" for="so-len">Nombre de chiffres du numéro</label><input type="number" id="so-len" name="number_length" min="1" max="10" value="5" required></div>
                <div class="fld"><label class="f" for="so-prefix">Préfixe</label><input type="text" id="so-prefix" name="prefix" maxlength="60" placeholder="ex. FA"></div>
                <div class="fld"><label class="f" for="so-suffix">Suffixe : l'année (placée avant le numéro)</label><input type="text" id="so-suffix" name="suffix" maxlength="60" placeholder="ex. {AA} pour 26"></div>
            </div>
            <div class="tk">Insérer l'année dans le suffixe : <button type="button" data-tok="{AA}">{AA}</button> <span>= 26</span> <button type="button" data-tok="{AAAA}">{AAAA}</button> <span>= 2026</span></div>

            <div class="mode" id="so-mode">
                <label data-m="manual"><input type="radio" name="year_mode" value="manual" checked><div><b>Numérotation continue</b><span>Le compteur ne change jamais tout seul.</span></div></label>
                <label data-m="yearly"><input type="radio" name="year_mode" value="yearly" @if(!$yearOk) disabled @endif><div><b>Repart de 1 chaque année</b><span>Au 1er janvier, l'année du suffixe change et le compteur est remis à zéro.@if(!$yearOk) (nécessite la migration)@endif</span></div></label>
            </div>
            <div class="g2" id="so-yearly-opts" style="display:none">
                <div class="fld"><label class="f" for="so-start-show">Le 1er document de l'année porte le n°</label><input type="number" id="so-start-show" min="1" value="1"><input type="hidden" name="start_number" id="so-start" value="0"><div class="hint">Mettez 1 pour repartir de 000001.</div></div>
            </div>

            <div class="fld"><label class="f" for="so-last">Dernier numéro utilisé</label><input type="number" id="so-last" name="last_number" min="0" value="0" required><div class="hint">Le prochain document aura le numéro suivant. Ne le baissez que si vous êtes certain qu'aucun document n'a ces numéros.</div></div>
            <div class="warn" id="so-warn"><i class="fas fa-exclamation-triangle"></i> Vous baissez le dernier numéro : des numéros déjà donnés pourraient être redonnés.<label><input type="checkbox" name="allow_lower" value="1" id="so-allow"> Je confirme, c'est voulu</label></div>

            <div class="pv"><small>Aperçu</small><code id="so-pv">—</code><div class="yrs" id="so-yrs"></div></div>
        </div>
        <div class="mf"><button type="button" class="so-btn ghost" id="so-cancel">Annuler</button><button type="submit" class="so-btn" id="so-save"><i class="fas fa-check"></i> Enregistrer</button></div>
    </form>
</div>
@include('partials.azv_ui')
@endsection

@section('scripts')
<script>
(function () {
  var ROWS = {!! json_encode($rows, 15) !!};
  var TYPES = {!! json_encode(array_map(function ($t) { return $t[0]; }, $types), 15) !!};
  var YEAR = {{ (int) $year }};
  var BASE = {!! json_encode(url('/souche')) !!};
  var STORE = {!! json_encode(route('souche.store')) !!};
  var OLD = {!! json_encode(old(), 15) !!};
  var ERRORS = {!! json_encode($errors->all(), 15) !!};
  var $ = function (id) { return document.getElementById(id); };
  var ov = $('so-ov'), form = $('so-box'), cur = null, lastFocus = $('so-prefix');

  // recherche
  $('so-q').addEventListener('input', function () {
    var t = this.value.toLowerCase().trim(), any = false;
    [].forEach.call(document.querySelectorAll('.so-grp'), function (g) {
      var n = 0; [].forEach.call(g.querySelectorAll('.so-card'), function (c) { var ok = !t || c.getAttribute('data-s').indexOf(t) > -1; c.style.display = ok ? '' : 'none'; if (ok) n++; });
      g.style.display = n ? '' : 'none'; if (n) any = true;
    });
    $('so-empty').style.display = any ? 'none' : 'block';
  });

  // aperçu : même logique que le serveur (préfixe . suffixe . numéro)
  function render(p, y) { y = String(y); return (p || '').replace(/\{(AAAA|YYYY)\}/g, y).replace(/\{(AA|YY)\}/g, y.slice(-2)); }
  function pad(n, l) { n = String(n); while (n.length < l) n = '0' + n; return n; }
  function hasTok(p) { return /\{(AAAA|AA|YYYY|YY)\}/.test(p || ''); }
  function preview() {
    var len = parseInt($('so-len').value, 10) || 1, last = parseInt($('so-last').value, 10) || 0, yr = cur && cur.year ? cur.year : YEAR;
    var yearly = form.querySelector('input[name=year_mode]:checked').value === 'yearly';
    var p = $('so-prefix').value, s = $('so-suffix').value;
    $('so-pv').textContent = render(p, yr) + render(s, yr) + pad(last + 1, len);
    var start = Math.max(1, parseInt($('so-start-show').value, 10) || 1); $('so-start').value = start - 1;
    var y = '';
    if (yearly) {
      if (!hasTok(s)) y = '<span style="color:#C53030">Ajoutez {AA} ou {AAAA} dans le suffixe pour que l\'année change dans les numéros.</span>';
      else { var out = []; for (var i = 1; i <= 3; i++) out.push((yr + i) + ' → <code>' + render(p, yr + i) + render(s, yr + i) + pad(start, len) + '</code>'); y = 'Années suivantes : ' + out.join(' · '); }
    }
    $('so-yrs').innerHTML = y;
    $('so-warn').style.display = cur && last < cur.last ? 'block' : 'none';
    [].forEach.call(form.querySelectorAll('#so-mode label'), function (l) { l.classList.toggle('on', l.querySelector('input').checked); });
    $('so-yearly-opts').style.display = yearly ? '' : 'none';
  }
  ['so-prefix', 'so-suffix', 'so-len', 'so-last', 'so-start-show'].forEach(function (i) { $(i).addEventListener('input', preview); });
  $('so-prefix').addEventListener('focus', function () { lastFocus = this; }); $('so-suffix').addEventListener('focus', function () { lastFocus = this; });
  form.addEventListener('change', function (e) { if (e.target.name === 'year_mode') preview(); });
  [].forEach.call(document.querySelectorAll('[data-tok]'), function (b) { b.addEventListener('click', function () {
    var f = $('so-suffix'), t = b.getAttribute('data-tok'), a = f.selectionStart == null ? f.value.length : f.selectionStart, z = f.selectionEnd == null ? a : f.selectionEnd;
    f.value = f.value.slice(0, a) + t + f.value.slice(z); f.focus(); f.setSelectionRange(a + t.length, a + t.length); preview();
  }); });
  $('so-type').addEventListener('change', function () {
    if (cur) return; var t = this.value;
    if (t && !$('so-name').value) $('so-name').value = TYPES[t] || ''; if (t && !$('so-code').value) $('so-code').value = t.toUpperCase();
  });

  function showErrors(l) { var e = $('so-errs'); if (!l || !l.length) { e.style.display = 'none'; e.innerHTML = ''; return; }
    e.innerHTML = '<ul>' + l.map(function (m) { var s = document.createElement('span'); s.textContent = m; return '<li>' + s.innerHTML + '</li>'; }).join('') + '</ul>'; e.style.display = 'block'; }

  function openModal(row, vals, errs) {
    cur = row || null; form.reset(); showErrors(errs || []);
    $('so-id').value = cur ? cur.id : ''; $('so-method').disabled = !cur; form.action = cur ? BASE + '/' + cur.id : STORE;
    $('so-title').textContent = cur ? 'Modifier « ' + cur.label + ' »' : 'Nouvelle souche';
    var v = vals || (cur ? { type: cur.type, name: cur.name, code: cur.code, number_length: cur.length, prefix: cur.prefix_in, suffix: cur.suffix_in, last_number: cur.last, year_mode: cur.yearly ? 'yearly' : 'manual', start_number: cur.start } : {});
    $('so-type').value = v.type || ''; $('so-type').disabled = !!cur;
    $('so-name').value = v.name || ''; $('so-code').value = v.code || ''; $('so-len').value = v.number_length || 5;
    $('so-prefix').value = v.prefix || ''; $('so-suffix').value = v.suffix || ''; $('so-last').value = v.last_number != null ? v.last_number : 0;
    $('so-start-show').value = (parseInt(v.start_number, 10) || 0) + 1;
    var m = v.year_mode === 'yearly' ? 'yearly' : 'manual'; var r = form.querySelector('input[name=year_mode][value=' + m + ']'); if (r && !r.disabled) r.checked = true;
    $('so-allow').checked = false;
    preview(); ov.classList.add('on'); ov.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden';
    setTimeout(function () { (cur ? $('so-prefix') : $('so-type')).focus(); }, 40);
  }
  function close() { ov.classList.remove('on'); ov.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }
  $('so-new').addEventListener('click', function () { openModal(null); });
  $('so-x').addEventListener('click', close); $('so-cancel').addEventListener('click', close);
  ov.addEventListener('mousedown', function (e) { if (e.target === ov) close(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && ov.classList.contains('on')) close(); });
  document.addEventListener('click', function (e) {
    var ed = e.target.closest('[data-so-edit]'); if (ed) { var id = parseInt(ed.getAttribute('data-so-edit'), 10); ROWS.forEach(function (r) { if (r.id === id) openModal(r); }); return; }
    var ms = e.target.closest('[data-miss]'); if (ms) { openModal(null); var t = ms.getAttribute('data-miss'); $('so-type').value = t; $('so-name').value = TYPES[t] || ''; $('so-code').value = t.toUpperCase(); }
  });
  form.addEventListener('submit', function (e) {
    var errs = [];
    if (!cur && !$('so-type').value) errs.push('Choisissez le type de document.');
    if (errs.length) { e.preventDefault(); showErrors(errs); return; }
    if ($('so-type').disabled) { var h = document.createElement('input'); h.type = 'hidden'; h.name = 'type'; h.value = $('so-type').value; form.appendChild(h); }
    $('so-save').disabled = true;
  });

  // réouverture après erreur de validation
  if (ERRORS.length && OLD && (OLD.code !== undefined || OLD.name !== undefined)) {
    var row = null; if (OLD._id) ROWS.forEach(function (r) { if (String(r.id) === String(OLD._id)) row = r; });
    openModal(row, { type: OLD.type || (row && row.type), name: OLD.name, code: OLD.code, number_length: OLD.number_length, prefix: OLD.prefix, suffix: OLD.suffix, last_number: OLD.last_number, year_mode: OLD.year_mode, start_number: OLD.start_number }, ERRORS);
  }
})();
</script>
@endsection
