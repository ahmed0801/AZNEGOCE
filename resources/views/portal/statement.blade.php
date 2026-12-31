@extends('portal.layout')
@section('title', 'Relevé de compte')
@section('body')
@include('portal._nav')
@php
  $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; };
  $m = function ($n) { return number_format($n, 2, ',', ' ') . ' €'; };
  $lvl = $credit['level'];
@endphp
<style>
.stm .al{display:flex;gap:12px;align-items:flex-start;border-radius:14px;padding:13px 16px;margin:0 0 14px;font-size:.92rem}
.stm .al b{display:block;margin-bottom:2px}
.stm .al.ok{background:#E8F7EE;color:#146C3F}.stm .al.warn{background:#FFF4DB;color:#8A5A00}.stm .al.bad{background:#FDECEC;color:#A12626}
.stm .cr{background:#fff;border:1px solid #E3E9F3;border-radius:16px;padding:16px 18px;margin-bottom:16px}
.stm .cr .tr{height:12px;border-radius:99px;background:#EDF1F8;overflow:hidden;margin:10px 0 8px}
.stm .cr .tr i{display:block;height:100%;border-radius:99px;background:#1FA463}
.stm .cr.warn .tr i{background:#F0A21B}.stm .cr.over .tr i{background:#D93A3A}
.stm .cr .ln{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font-size:.9rem;color:#4A5875}
.stm .ag{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;margin-bottom:6px}
.stm .ag div{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:11px 13px}
.stm .ag small{display:block;color:#6B7A99;font-size:.76rem;line-height:1.25;min-height:2em}
.stm .ag b{font-size:1.05rem}
.stm .ag .bad{border-color:#F3C3C3;background:#FFF7F7}.stm .ag .warn{border-color:#F4DDA6;background:#FFFBF0}
.stm .ag .z{opacity:.5}
.stm .tb{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin:0 0 12px}
.stm td.cd{color:#146C3F;font-weight:700}.stm td.db{font-weight:700}
</style>
<div class="page stm" style="max-width:980px">
  <h1 class="ph">Mon compte</h1>
  @include('portal._account_tabs')

  @if(session('status'))<div class="al ok" role="status"><div><b>{{ session('status') }}</b></div></div>@endif
  @if($errors->any())<div class="al bad" role="alert"><div><b>{{ $errors->first() }}</b></div></div>@endif

  @if($lvl === 'over')
    <div class="al bad" role="alert"><div><b>Plafond d'encours dépassé</b>Votre solde ({{ $m($credit['solde']) }}) dépasse votre plafond ({{ $m($credit['plafond']) }}). Une régularisation permet de continuer à commander sans blocage.</div></div>
  @elseif($lvl === 'warn')
    <div class="al warn" role="alert"><div><b>Vous approchez de votre plafond d'encours</b>Votre solde atteint {{ $credit['pct'] }} % de votre plafond. Il vous reste {{ $m($credit['available']) }} de disponible.</div></div>
  @endif
  @if(!empty($aging['late90']['n']) || !empty($aging['late60']['n']) || !empty($aging['late30']['n']) || !empty($aging['late1']['n']))
    @php $nLate = $aging['late90']['n'] + $aging['late60']['n'] + $aging['late30']['n'] + $aging['late1']['n']; $sLate = $aging['late90']['sum'] + $aging['late60']['sum'] + $aging['late30']['sum'] + $aging['late1']['sum']; @endphp
    <div class="al bad"><div><b>{{ $nLate }} facture{{ $nLate > 1 ? 's' : '' }} en retard de paiement</b>Montant en retard : {{ $m($sLate) }}.</div></div>
  @endif

  <div class="tb">
    <a class="btn2 pri" href="{{ route('portal.statement.pdf', ['p' => $period]) }}"><svg class="ic sm" viewBox="0 0 24 24"><path d="M12 4v11M7 11l5 5 5-5M5 20h14"/></svg>Télécharger le relevé (PDF)</a>
    <a class="btn2" target="_blank" rel="noopener" href="{{ route('portal.statement.pdf', ['p' => $period, 'inline' => 1]) }}">Imprimer</a>
  </div>

  <div class="kpis">
    <div class="kpi"><span>Solde de votre compte</span><b>{{ $m($credit['solde']) }}</b><small>Factures émises, règlements déduits</small></div>
    <div class="kpi {{ count($open) ? 'warn' : '' }}"><span>Reste à payer</span><b>{{ $m($openTotal) }}</b><small>{{ count($open) }} facture{{ count($open) > 1 ? 's' : '' }} ouverte{{ count($open) > 1 ? 's' : '' }}</small></div>
    @if($lvl !== 'none')<div class="kpi {{ $lvl === 'over' ? 'bad' : ($lvl === 'warn' ? 'warn' : '') }}"><span>Encours disponible</span><b>{{ $m(max(0, $credit['available'])) }}</b><small>Plafond {{ $m($credit['plafond']) }}</small></div>@endif
  </div>

  @if($lvl !== 'none')
  <div class="cr {{ $lvl }}">
    <div class="ln"><b>Utilisation du plafond</b><span>{{ $credit['pct'] }} %</span></div>
    <div class="tr"><i style="width:{{ min(100, $credit['pct']) }}%"></i></div>
    <div class="ln"><span>Solde {{ $m($credit['solde']) }}</span><span>Plafond {{ $m($credit['plafond']) }}</span></div>
  </div>
  @endif

  <div class="sec-h"><h2>Échéancier</h2></div>
  <div class="ag">
    @foreach($aging as $k => $a)
      <div class="{{ $a['n'] ? $a['tone'] : 'z' }}"><small>{{ $a['label'] }}</small><b>{{ $m($a['sum']) }}</b><small style="min-height:0">{{ $a['n'] }} facture{{ $a['n'] > 1 ? 's' : '' }}</small></div>
    @endforeach
  </div>

  <div class="sec-h" style="margin-top:20px"><h2>Factures à régler</h2><a href="{{ route('portal.account.invoices', ['f' => 'unpaid']) }}">Voir dans « Factures »</a></div>
  @if(!count($open))<div class="empty"><b>Tout est réglé</b>Aucune facture en attente de paiement.</div>@else
  <div class="parts"><table class="ot2"><thead><tr>
    @if($payEnabled)<th style="width:34px"><input type="checkbox" class="pay-all" aria-label="Tout sélectionner"></th>@endif
    <th>Facture</th><th>Date</th><th>Échéance</th><th class="r">Total TTC</th><th class="r">Reste à payer</th></tr></thead><tbody>
    @foreach($open as $i)
      <tr class="clk" onclick="location.href='{{ route('portal.account.invoice', ['id' => $i->id]) }}'">
        @if($payEnabled)<td onclick="event.stopPropagation()"><input type="checkbox" class="pay-ck" data-id="{{ $i->id }}" data-rest="{{ number_format($i->rest, 2, '.', '') }}" aria-label="Payer {{ $i->numdoc }}"></td>@endif
        <td><a class="mono" href="{{ route('portal.account.invoice', ['id' => $i->id]) }}">{{ $i->numdoc }}</a></td><td>{{ $d($i->invoice_date) }}</td>
        <td>{{ $d($i->due_date) }}@if($i->days_late > 0) <span class="tag bad">{{ $i->days_late }} j de retard</span>@endif</td>
        <td class="r">{{ $m($i->total_ttc) }}</td><td class="r"><b>{{ $m($i->rest) }}</b></td></tr>
    @endforeach</tbody></table></div>
  @if($payEnabled)@include('portal._pay_bar')@endif
  @endif

  <div class="sec-h" style="margin-top:22px"><h2>Mouvements</h2></div>
  <div class="chips">
    <a class="{{ $period === '3m' ? 'on' : '' }}" href="{{ route('portal.statement', ['p' => '3m']) }}">3 mois</a>
    <a class="{{ $period === '12m' ? 'on' : '' }}" href="{{ route('portal.statement', ['p' => '12m']) }}">12 mois</a>
    <a class="{{ $period === 'year' ? 'on' : '' }}" href="{{ route('portal.statement', ['p' => 'year']) }}">Année en cours</a>
  </div>
  @if(!count($ledger))<div class="empty"><b>Aucun mouvement</b>Sur la période : {{ $plabel }}.</div>@else
  <div class="parts"><table class="ot2"><thead><tr><th>Date</th><th>Opération</th><th>Référence</th><th class="r">Débit</th><th class="r">Crédit</th></tr></thead><tbody>
    @foreach($ledger as $row)
      <tr><td>{{ $row['date']->format('d/m/Y') }}</td><td>{{ $row['type'] }}@if($row['label'] !== '')<small class="mini" style="display:block">{{ $row['label'] }}</small>@endif</td><td class="mono">{{ $row['ref'] }}</td>
        <td class="r db">{{ $row['debit'] > 0 ? $m($row['debit']) : '' }}</td><td class="r cd">{{ $row['credit'] > 0 ? $m($row['credit']) : '' }}</td></tr>
    @endforeach
    <tr><td colspan="3" class="r"><b>Total de la période</b></td><td class="r db">{{ $m($debit) }}</td><td class="r cd">{{ $m($creditSum) }}</td></tr>
  </tbody></table></div>
  @endif
  <p class="mini" style="margin-top:14px">État de votre compte à l'instant présent. Pour toute question, contactez-nous{{ $s->phone ? ' au ' . $s->phone : '' }}.@if($payEnabled) Le paiement par carte est traité par Stripe : nous ne conservons jamais vos numéros de carte.@endif</p>
</div>
@endsection
