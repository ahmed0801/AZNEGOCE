{{-- Menu du portail, commun à TOUTES les pages (barre en haut) ET au tableau de bord (bouton « Menu »).
     Variable : $menuMode = 'bar' (barre de navigation) ou 'drop' (bouton Menu du catalogue).
     Les liens vivent ici et nulle part ailleurs : pour ajouter une page, on l'ajoute dans cette liste. --}}
@php
  $pmS = $s; $pmU = $pUser;
  $pmCs = isset($cs) ? $cs : request()->attributes->get('portal_customer_settings');
  $pmQuotesOnly = $pmS->quotesOnly();
  $pmFin = !$pmQuotesOnly && $pmCs && $pmCs->show_finance;
  $pmQn = \App\Services\PortalQuoteNotices::for($pmU->customer_id)['count'];
  $pmPn = 0;
  if (!$pmQuotesOnly && $pmS->show_prices && $pmCs && $pmCs->show_prices) { $pmPn = \App\Services\PortalPromoNotices::for($pmU->customer, $pmS)['count']; }
  // [route, libellé, motifs de route « actifs », pastille]
  $pmMain = [];
  if (!$pmQuotesOnly) {
      $pmMain[] = ['portal.catalog', 'Catalogue', ['portal.catalog'], 0];
      $pmMain[] = ['portal.orders', 'Mes commandes', ['portal.order*'], 0];
      if ($pmS->show_prices && $pmCs && $pmCs->show_prices) $pmMain[] = ['portal.promotions', 'Promotions', ['portal.promotions'], $pmPn];
  }
  $pmMain[] = ['portal.quotes', 'Mes devis', ['portal.quote*'], $pmQn];
  if (!$pmQuotesOnly) $pmMain[] = ['portal.garage', 'Mon garage', ['portal.garage*'], 0];
  $pmAcc = [];
  if ($pmFin) {
      $pmAcc[] = ['portal.account', 'Situation du compte', ['portal.account'], 0];
      $pmAcc[] = ['portal.account.invoices', 'Mes factures', ['portal.account.invoice*'], 0];
      $pmAcc[] = ['portal.account.dns', 'Mes bons de livraison', ['portal.account.dn*'], 0];
      $pmAcc[] = ['portal.returns', 'Mes retours', ['portal.return*'], 0];
      $pmAcc[] = ['portal.account.credits', 'Mes avoirs', ['portal.account.credit*'], 0];
      $pmAcc[] = ['portal.statement', 'Relevé de compte', ['portal.statement*'], 0];
  }
  $pmAccOn = false;
  foreach ($pmAcc as $it) { if (request()->routeIs($it[2])) $pmAccOn = true; }
@endphp
@if($menuMode === 'bar')
<nav class="nav2" aria-label="Navigation du portail">
  @foreach($pmMain as $it)<a href="{{ route($it[0]) }}" class="{{ request()->routeIs($it[2]) ? 'on' : '' }}">{{ $it[1] }}@if($it[3]) <span class="nb">{{ $it[3] }}</span>@endif</a>@endforeach
  @if($pmAcc)
  <div class="pm-dd"><button type="button" class="pm-btn {{ $pmAccOn ? 'on' : '' }}" aria-haspopup="true" aria-expanded="false">Mon compte <svg width="10" height="10" viewBox="0 0 10 10" aria-hidden="true"><path d="M1 3l4 4 4-4" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
    <div class="pm-panel">@foreach($pmAcc as $it)<a href="{{ route($it[0]) }}" class="{{ request()->routeIs($it[2]) ? 'on' : '' }}">{{ $it[1] }}</a>@endforeach</div></div>
  @endif
</nav>
@else
<div class="pm-dd pm-drop">
  <button type="button" class="tbtn pm-btn2" aria-haspopup="true" aria-expanded="false" title="Menu"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><span class="lbl">Menu</span></button>
  <div class="pm-panel pm-panel-r" role="menu">
    @foreach($pmMain as $it)<a href="{{ route($it[0]) }}" class="{{ request()->routeIs($it[2]) ? 'on' : '' }}">{{ $it[1] }}@if($it[3]) <span class="nb">{{ $it[3] }}</span>@endif</a>@endforeach
    @if($pmAcc)<div class="pm-sep">Mon compte</div>@foreach($pmAcc as $it)<a href="{{ route($it[0]) }}" class="{{ request()->routeIs($it[2]) ? 'on' : '' }}">{{ $it[1] }}</a>@endforeach @endif
  </div>
</div>
@endif
@once
<style>
.pm-dd{position:relative;display:inline-block}
.pm-btn{height:auto;padding:8px 14px;border:0;background:none;border-radius:10px;color:var(--ink2);font-weight:600;font-size:.94rem;font-family:inherit;cursor:pointer;display:inline-flex;align-items:center;gap:6px;white-space:nowrap}
.pm-btn:hover{background:var(--wash)}.pm-btn.on{background:var(--wash2);color:var(--brand-ink)}
.pm-panel{display:none;position:absolute;left:0;top:calc(100% + 8px);z-index:70;min-width:230px;background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:var(--shadow);padding:6px}
.pm-panel-r{left:auto;right:0}
.pm-dd.open .pm-panel{display:block}
.pm-panel a{display:flex;justify-content:space-between;align-items:center;padding:9px 12px;border-radius:8px;text-decoration:none;color:var(--ink);font-size:.92rem;font-weight:600;white-space:nowrap}
.pm-panel a:hover{background:var(--wash)}.pm-panel a.on{background:var(--wash2);color:var(--brand-ink)}
.pm-panel .nb{display:inline-block;min-width:18px;padding:0 6px;margin-left:8px;border-radius:99px;background:var(--out);color:#fff;font-size:.72rem;line-height:18px;text-align:center}
.pm-sep{padding:10px 12px 4px;margin-top:4px;border-top:1px solid var(--line2);color:var(--ink3);font-size:.78rem;font-weight:700}
@media (max-width:760px){.pm-dd .pm-panel{position:fixed;left:10px;right:10px;top:60px;min-width:0}.pm-btn2 .lbl{display:none}}
</style>
<script>
(function(){
  function closeAll(except){document.querySelectorAll('.pm-dd.open').forEach(function(d){if(d!==except){d.classList.remove('open');var b=d.querySelector('button');if(b)b.setAttribute('aria-expanded','false');}});}
  document.addEventListener('click',function(e){
    var btn=e.target.closest?e.target.closest('.pm-dd > button'):null;
    if(btn){e.stopPropagation();var dd=btn.parentNode,open=!dd.classList.contains('open');closeAll(dd);dd.classList.toggle('open',open);btn.setAttribute('aria-expanded',open?'true':'false');return;}
    if(!e.target.closest||!e.target.closest('.pm-panel'))closeAll(null);
  });
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeAll(null);});
})();
</script>
@endonce
