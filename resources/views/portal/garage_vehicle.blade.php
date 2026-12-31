@extends('portal.layout')
@section('title', 'Mon garage')
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; $q = function ($n) { return rtrim(rtrim(number_format($n, 2, ',', ''), '0'), ','); }; @endphp
<style>
.gar .hd{display:flex;gap:14px;align-items:center;flex-wrap:wrap;margin:6px 0 14px}
.gar .pl{font-family:ui-monospace,Menlo,Consolas,monospace;font-weight:800;letter-spacing:.06em;background:#fff;border:2px solid #1D4ED8;border-radius:8px;padding:4px 12px;font-size:1.15rem;color:#0F2A5C}
.gar .kit{background:linear-gradient(120deg,#0F2A5C,#1D4ED8);color:#fff;border-radius:16px;padding:18px 20px;margin:0 0 20px}
.gar .kit h2{margin:0 0 4px;font-size:1.1rem;color:#fff}.gar .kit p{margin:0 0 10px;opacity:.88;font-size:.9rem}
.gar .kit ul{margin:0 0 14px;padding-left:18px;font-size:.9rem;opacity:.95}
.gar .kit button{background:#fff;color:#0F2A5C;border:0;border-radius:11px;padding:10px 18px;font-weight:800;font-size:.95rem;cursor:pointer}
.gar .kit button:disabled{opacity:.6;cursor:wait}
.gar .rb{border:1.5px solid #BFD3FF;background:#fff;color:#1D4ED8;border-radius:9px;padding:5px 11px;font-weight:700;cursor:pointer;font-size:.84rem}
.gar .rb.ok{border-color:#1FA463;color:#146C3F;background:#E8F7EE}
.gar .rb:disabled{opacity:.6;cursor:wait}
</style>
<div class="page gar" style="max-width:980px">
  <a href="{{ route('portal.garage') }}" class="mini" style="text-decoration:none">Retour à mon garage</a>
  <div class="hd"><span class="pl">{{ \App\Services\PortalGarage::plate($v) }}</span><h1 class="ph" style="margin:0">{{ \App\Services\PortalGarage::label($v) }}</h1></div>
  @if(session('status'))<div style="background:#E8F7EE;color:#146C3F;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ session('status') }}</div>@endif
  @if($errors->any())<div style="background:#FDECEC;color:#A12626;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ $errors->first() }}</div>@endif

  @if(count($kit))
  <div class="kit">
    <h2>Kit vidange</h2>
    <p>Nous vous répondons avec un devis adapté à ce véhicule (huile selon la préconisation constructeur, filtres compatibles).</p>
    <ul>@foreach($kit as $l)<li>{{ $l['designation'] }}@if(($l['qty'] ?? 1) > 1) × {{ $l['qty'] }}@endif</li>@endforeach</ul>
    <form method="POST" action="{{ route('portal.garage.kit', ['id' => $v->id]) }}" onsubmit="this.querySelector('button').disabled=true">@csrf<button type="submit">Demander le devis du kit vidange</button></form>
  </div>
  @endif

  <div class="sec-h"><h2>Pièces déjà achetées pour ce véhicule</h2><a href="{{ route('portal.quote.new', ['vehicle' => $v->id]) }}">Demander un devis</a></div>
  @if(!count($history))
    <div class="empty"><b>Aucun achat pour ce véhicule</b>Quand vous commandez en indiquant ce véhicule, les pièces apparaissent ici pour les recommander en un clic.</div>
  @else
  <div class="parts"><table class="ot2"><thead><tr><th>Référence</th><th>Désignation</th><th class="r">Déjà acheté</th><th>Dernier achat</th>@if($showPrices)<th class="r">Dernier prix HT</th>@endif<th></th></tr></thead><tbody>
    @foreach($history as $h)
      <tr><td><a class="mono" href="{{ route('portal.item', ['item' => $h['item_id']]) }}">{{ $h['code'] }}</a></td><td>{{ $h['name'] }}</td>
        <td class="r">{{ $q($h['qty']) }}@if($h['times'] > 1)<small class="mini" style="display:block">{{ $h['times'] }} fois</small>@endif</td><td>{{ $d($h['last']) }}</td>
        @if($showPrices)<td class="r">{{ $h['last_price'] !== null ? number_format($h['last_price'], 2, ',', ' ') . ' €' : '—' }}</td>@endif
        <td class="r">@if(!$quotesOnly)<button type="button" class="rb" data-item="{{ $h['item_id'] }}">Ajouter au panier</button>@endif</td></tr>
    @endforeach</tbody></table></div>
  <p class="mini" style="margin-top:10px">Uniquement les articles encore disponibles au catalogue. Les prix du panier sont ceux d'aujourd'hui.</p>
  @endif
</div>
<script>
(function(){
  document.addEventListener('click',function(e){
    var b=e.target.closest&&e.target.closest('.rb');if(!b)return;
    var meta=document.querySelector('meta[name="csrf-token"]'),body=new FormData();body.append('item_id',b.getAttribute('data-item'));body.append('qty','1');
    b.disabled=true;var old=b.textContent;b.textContent='…';
    fetch('{{ route('portal.cart.add') }}',{method:'POST',headers:{'X-CSRF-TOKEN':meta?meta.content:'','Accept':'application/json','X-Requested-With':'XMLHttpRequest'},body:body,credentials:'same-origin'})
      .then(function(r){return r.json().catch(function(){return {ok:false};}).then(function(j){return {s:r.status,j:j};});})
      .then(function(x){
        if(x.s===401&&x.j&&x.j.login){location.href=x.j.login;return;}
        if(x.j&&x.j.ok){b.textContent='Ajouté ✓';b.classList.add('ok');setTimeout(function(){b.disabled=false;b.textContent=old;b.classList.remove('ok');},1800);}
        else{b.textContent=(x.j&&x.j.message)?'Indisponible':'Erreur';b.title=(x.j&&x.j.message)||'';setTimeout(function(){b.disabled=false;b.textContent=old;},2200);}
      }).catch(function(){b.disabled=false;b.textContent=old;});
  });
})();
</script>
@endsection
