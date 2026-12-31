@extends('portal.layout')
@section('title', 'Mon garage')
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; @endphp
<style>
.gar .gv{display:grid;grid-template-columns:repeat(auto-fill,minmax(290px,1fr));gap:14px;margin:14px 0 20px}
.gar .vc{background:#fff;border:1px solid #E3E9F3;border-radius:16px;padding:16px 18px;display:flex;flex-direction:column;gap:10px;box-shadow:0 1px 3px rgba(22,35,62,.05)}
.gar .vc .pl{display:inline-block;align-self:flex-start;font-family:ui-monospace,Menlo,Consolas,monospace;font-weight:800;letter-spacing:.06em;background:#fff;border:2px solid #1D4ED8;border-radius:8px;padding:3px 11px;font-size:1.02rem;color:#0F2A5C}
.gar .vc h3{margin:0;font-size:1rem;line-height:1.3}
.gar .vc .st{color:#6B7A99;font-size:.84rem}
.gar .vc .ac{display:flex;gap:8px;flex-wrap:wrap;margin-top:auto}
.gar .gadd{background:#F3F6FB;border:1px dashed #BFD3FF;border-radius:16px;padding:16px 18px}
.gar .gadd form{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.gar .gadd input{flex:1;min-width:170px;padding:10px 13px;border:1.5px solid #D5DDEB;border-radius:10px;font-size:1rem;text-transform:uppercase;letter-spacing:.06em}
.gar .msg{margin-top:8px;font-size:.9rem}
</style>
<div class="page gar" style="max-width:980px">
  <h1 class="ph">Mon garage</h1>
  <p class="mini" style="margin:-6px 0 0">Vos véhicules, les pièces déjà achetées pour chacun, et un kit vidange en un clic.</p>
  @if(session('status'))<div style="background:#E8F7EE;color:#146C3F;border-radius:12px;padding:11px 15px;margin-top:12px;font-weight:700">{{ session('status') }}</div>@endif
  @if($errors->any())<div style="background:#FDECEC;color:#A12626;border-radius:12px;padding:11px 15px;margin-top:12px;font-weight:700">{{ $errors->first() }}</div>@endif

  @if($vehicles->isEmpty())
    <div class="empty" style="margin-top:14px"><b>Aucun véhicule enregistré</b>Ajoutez la plaque d'un véhicule ci-dessous : il apparaîtra ici et dans vos demandes de devis.</div>
  @else
  <div class="gv">
    @foreach($vehicles as $v)
      @php $st = $stats[$v->id] ?? null; @endphp
      <div class="vc">
        <span class="pl">{{ \App\Services\PortalGarage::plate($v) }}</span>
        <h3>{{ \App\Services\PortalGarage::label($v) }}</h3>
        <div class="st">@if($st)Dernier achat le {{ $d($st['last']) }} · {{ $st['n'] }} livraison{{ $st['n'] > 1 ? 's' : '' }}@else Aucun achat enregistré pour ce véhicule @endif</div>
        <div class="ac">
          <a class="btn2 pri" href="{{ route('portal.garage.vehicle', ['id' => $v->id]) }}">Ouvrir</a>
          <a class="btn2" href="{{ route('portal.quote.new', ['vehicle' => $v->id]) }}">Demander un devis</a>
        </div>
      </div>
    @endforeach
  </div>
  @endif

  <div class="gadd">
    <b>Ajouter un véhicule</b>
    @if($plateOn)
      <form id="addVeh"><input type="text" id="plate" maxlength="12" placeholder="AB-123-CD" autocomplete="off" aria-label="Plaque d'immatriculation"><button type="submit" class="btn2 pri" id="addBtn">Ajouter par la plaque</button></form>
      <div class="msg" id="addMsg" role="status"></div>
    @else
      <p class="mini" style="margin:6px 0 0">L'identification par plaque n'est pas disponible. Indiquez le véhicule dans une <a href="{{ route('portal.quote.new') }}">demande de devis</a> : nous le garderons dans votre garage.</p>
    @endif
  </div>
</div>
@if($plateOn)
<script>
(function(){
  var f=document.getElementById('addVeh'); if(!f) return;
  f.addEventListener('submit',function(e){
    e.preventDefault();
    var v=document.getElementById('plate').value.trim(),msg=document.getElementById('addMsg'),b=document.getElementById('addBtn');
    if(!v){msg.textContent='Saisissez une plaque.';return;}
    var meta=document.querySelector('meta[name="csrf-token"]'),body=new FormData();body.append('plate',v);
    b.disabled=true;msg.style.color='#4A5875';msg.textContent='Identification en cours…';
    fetch('{{ route('portal.vehicle.add') }}',{method:'POST',headers:{'X-CSRF-TOKEN':meta?meta.content:'','Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:body,credentials:'same-origin'})
      .then(function(r){return r.json().catch(function(){return {ok:false,message:'Réponse inattendue.'};}).then(function(j){return {s:r.status,j:j};});})
      .then(function(x){
        if(x.s===401&&x.j&&x.j.login){location.href=x.j.login;return;}
        msg.style.color=x.j.ok?'#146C3F':'#A12626';msg.textContent=x.j.message||(x.j.ok?'Véhicule ajouté.':'Ajout impossible.');
        if(x.j.ok){setTimeout(function(){location.reload();},900);}else{b.disabled=false;}
      }).catch(function(){msg.style.color='#A12626';msg.textContent='Connexion impossible. Réessayez.';b.disabled=false;});
  });
})();
</script>
@endif
@endsection
