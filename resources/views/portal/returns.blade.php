@extends('portal.layout')
@section('title', 'Mes retours')
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; $tone = ['new' => 'pending', 'accepted' => 'validated', 'done' => 'validated', 'refused' => 'refused', 'cancelled' => 'cancelled']; @endphp
<div class="page" style="max-width:980px">
  <h1 class="ph">Mon compte</h1>
  @include('portal._account_tabs')
  @if(session('status'))<div style="background:#E8F7EE;color:#146C3F;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ session('status') }}</div>@endif
  @if($errors->any())<div style="background:#FDECEC;color:#A12626;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ $errors->first() }}</div>@endif

  <div class="sec-h"><h2>Demander un retour</h2></div>
  <p class="mini" style="margin:0 0 8px">Choisissez le bon de livraison concerné. Retour possible dans les {{ $days }} jours suivant la livraison.</p>
  @if($recent->isEmpty())<div class="empty"><b>Aucune livraison</b>Vos bons de livraison apparaîtront ici.</div>@else
  <div class="parts"><table class="ot2"><thead><tr><th>Bon de livraison</th><th>Date</th><th class="r">Total TTC</th><th></th></tr></thead><tbody>
    @foreach($recent as $b)
      <tr><td><a class="mono" href="{{ route('portal.account.dn', ['id' => $b->id]) }}">{{ $b->numdoc }}</a></td><td>{{ $d($b->delivery_date) }}</td><td class="r">{{ number_format($b->total_ttc, 2, ',', ' ') }} €</td>
        <td class="r"><a class="btn2 pri" href="{{ route('portal.return.new', ['id' => $b->id]) }}">Demander un retour</a></td></tr>
    @endforeach</tbody></table></div>
  <p class="mini" style="margin-top:8px">Un autre bon de livraison ? <a href="{{ route('portal.account.dns') }}">Voir tous mes bons</a> puis « Demander un retour » depuis le détail.</p>
  @endif

  <div class="sec-h" style="margin-top:22px"><h2>Mes demandes</h2></div>
  @if($rows->total() == 0)<div class="empty"><b>Aucune demande de retour</b>Vos demandes et leur suivi apparaîtront ici.</div>@else
  <div class="parts"><table class="ot2"><thead><tr><th>Demande</th><th>Date</th><th>Bon de livraison</th><th>Motif</th><th>Statut</th></tr></thead><tbody>
    @foreach($rows as $q)
      <tr class="clk" onclick="location.href='{{ route('portal.return', ['id' => $q->id]) }}'"><td><a class="mono" href="{{ route('portal.return', ['id' => $q->id]) }}">{{ $q->number }}</a></td><td>{{ $d($q->created_at) }}</td>
        <td>{{ optional($q->deliveryNote)->numdoc }}</td><td>{{ $q->reason_label }}</td><td><span class="os st-{{ $tone[$q->status] ?? 'pending' }}">{{ $q->status_label }}</span></td></tr>
    @endforeach</tbody></table></div>
  <div class="pager">
    @if($rows->currentPage() > 1)<a class="btn2" href="{{ $rows->previousPageUrl() }}">Précédent</a>@endif
    <span>Page {{ $rows->currentPage() }} sur {{ $rows->lastPage() }}</span>
    @if($rows->hasMorePages())<a class="btn2" href="{{ $rows->nextPageUrl() }}">Suivant</a>@endif
  </div>
  @endif
</div>
@endsection
