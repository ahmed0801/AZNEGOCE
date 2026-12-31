@extends('portal.layout')
@section('title', 'Mes avoirs')
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; $m = function ($n) { return number_format($n, 2, ',', ' ') . ' €'; }; @endphp
<div class="page" style="max-width:980px">
  <h1 class="ph">Mon compte</h1>
  @include('portal._account_tabs')
  <div class="note info" style="margin-bottom:14px">Total de vos avoirs : <b>{{ $m($total) }}</b> TTC. Ils viennent en déduction de vos factures ; pour un retour de marchandise, voir <a href="{{ route('portal.returns') }}">Mes retours</a>.</div>
  @if($rows->total() == 0)<div class="empty"><b>Aucun avoir</b>Vos avoirs apparaîtront ici dès qu'un retour ou une correction aura été enregistré.</div>@else
  <div class="parts"><table class="ot2"><thead><tr><th>Avoir</th><th>Date</th><th>Origine</th><th class="r">Montant TTC</th><th class="r"></th></tr></thead><tbody>
    @foreach($rows as $n)
      <tr><td><span class="mono">{{ $n->numdoc }}</span></td><td>{{ $d($n->note_date) }}</td>
        <td>@if($n->salesInvoice)Facture {{ $n->salesInvoice->numdoc }}@elseif($n->salesReturn)Retour {{ $n->salesReturn->numdoc }}@else—@endif</td>
        <td class="r"><b>{{ $m($n->total_ttc) }}</b></td>
        <td class="r"><a class="btn2" target="_blank" rel="noopener" href="{{ route('portal.account.credit.pdf', ['id' => $n->id, 'inline' => 1]) }}">Afficher</a> <a class="btn2" href="{{ route('portal.account.credit.pdf', ['id' => $n->id]) }}">PDF</a></td></tr>
    @endforeach</tbody></table></div>
  <div class="pager">
    @if($rows->currentPage() > 1)<a class="btn2" href="{{ $rows->previousPageUrl() }}">Précédent</a>@endif
    <span>Page {{ $rows->currentPage() }} sur {{ $rows->lastPage() }}</span>
    @if($rows->hasMorePages())<a class="btn2" href="{{ $rows->nextPageUrl() }}">Suivant</a>@endif
  </div>
  @endif
</div>
@endsection
