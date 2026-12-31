<header class="hd"><div class="hd-in" style="grid-template-columns:auto minmax(0,1fr) auto">
  <a class="logo" href="{{ route($s->homeRoute()) }}">
    @if($s->logo_url)<img src="{{ $s->logo_url }}" alt="">@else<span class="mark">{{ mb_strtoupper(mb_substr($s->company_name ?: 'P', 0, 1)) }}</span>@endif
    <b>{{ $s->company_name ?: 'Portail professionnel' }}</b>
  </a>
  @include('portal._menu', ['menuMode' => 'bar'])
  <div class="tools"><div class="me">
    <button type="button" class="tbtn" id="meBtn" aria-label="Mon compte"><span class="av">{{ mb_strtoupper(mb_substr($pUser->name, 0, 1)) }}</span></button>
    <div class="menu" id="menu">
      <div class="who"><b>{{ $pUser->name }}</b><span>{{ $customer->name }}</span></div>
      <a href="{{ route('portal.password') }}">Changer mon mot de passe</a>
      <form method="POST" action="{{ route('portal.logout') }}">@csrf<button type="submit">Se déconnecter</button></form>
    </div></div></div>
</div></header>
<script>document.getElementById('meBtn').addEventListener('click',function(e){e.stopPropagation();document.getElementById('menu').classList.toggle('open')});document.addEventListener('click',function(){document.getElementById('menu').classList.remove('open')});</script>
@include('portal._assistant')
