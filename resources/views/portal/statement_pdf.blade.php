<!DOCTYPE html>
<html lang="fr"><head><meta charset="utf-8"><title>Relevé de compte</title>
<style>
body{font-family:DejaVu Sans,sans-serif;font-size:10px;color:#1E2D4A}
h1{font-size:17px;margin:0 0 2px}h2{font-size:12px;margin:16px 0 5px;border-bottom:1.5px solid #1E2D4A;padding-bottom:3px}
table{width:100%;border-collapse:collapse}th{background:#EEF2F9;text-align:left;padding:5px 6px;font-size:9px}td{padding:4px 6px;border-bottom:1px solid #E3E9F3}
.r{text-align:right}.mut{color:#6B7A99}.bad{color:#A12626;font-weight:bold}.box{border:1px solid #D5DDEB;padding:8px 10px;margin-top:8px}
</style></head><body>
@php $m = function ($n) { return number_format($n, 2, ',', ' ') . ' €'; }; $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; @endphp
<table><tr><td style="border:0;width:55%"><h1>{{ $company->name ?? '' }}</h1><div class="mut">{{ $company->address ?? '' }}<br>{{ $company->phone ?? '' }} {{ $company->email ?? '' }}</div></td>
<td style="border:0" class="r"><h1>Relevé de compte</h1><div class="mut">Édité le {{ $now->format('d/m/Y à H:i') }}</div><b>{{ $customer->name }}</b><br>Code client : {{ $customer->code }}</td></tr></table>

<div class="box"><table><tr>
<td style="border:0"><span class="mut">Solde du compte</span><br><b style="font-size:13px">{{ $m($credit['solde']) }}</b></td>
<td style="border:0"><span class="mut">Reste à payer</span><br><b style="font-size:13px">{{ $m($openTotal) }}</b></td>
@if($credit['level'] !== 'none')<td style="border:0"><span class="mut">Plafond d'encours</span><br><b style="font-size:13px">{{ $m($credit['plafond']) }}</b> <span class="mut">({{ $credit['pct'] }} %)</span></td>@endif
</tr></table></div>

<h2>Échéancier</h2>
<table><thead><tr><th>Tranche</th><th class="r">Factures</th><th class="r">Montant</th></tr></thead><tbody>
@foreach($aging as $a)<tr><td>{{ $a['label'] }}</td><td class="r">{{ $a['n'] }}</td><td class="r {{ $a['n'] && $a['tone'] === 'bad' ? 'bad' : '' }}">{{ $m($a['sum']) }}</td></tr>@endforeach
</tbody></table>

<h2>Factures à régler</h2>
@if(!count($open))<p class="mut">Aucune facture en attente de paiement.</p>@else
<table><thead><tr><th>Facture</th><th>Date</th><th>Échéance</th><th class="r">Total TTC</th><th class="r">Reste à payer</th></tr></thead><tbody>
@foreach($open as $i)<tr><td>{{ $i->numdoc }}</td><td>{{ $d($i->invoice_date) }}</td><td>{{ $d($i->due_date) }}@if($i->days_late > 0) <span class="bad">({{ $i->days_late }} j de retard)</span>@endif</td><td class="r">{{ $m($i->total_ttc) }}</td><td class="r"><b>{{ $m($i->rest) }}</b></td></tr>@endforeach
<tr><td colspan="4" class="r"><b>Total</b></td><td class="r"><b>{{ $m($openTotal) }}</b></td></tr></tbody></table>
@endif

<h2>Mouvements · {{ $plabel }} ({{ $from->format('d/m/Y') }} au {{ $to->format('d/m/Y') }})</h2>
@if(!count($ledger))<p class="mut">Aucun mouvement sur la période.</p>@else
<table><thead><tr><th>Date</th><th>Opération</th><th>Référence</th><th class="r">Débit</th><th class="r">Crédit</th></tr></thead><tbody>
@foreach($ledger as $row)<tr><td>{{ $row['date']->format('d/m/Y') }}</td><td>{{ $row['type'] }}@if($row['label'] !== '') <span class="mut">· {{ $row['label'] }}</span>@endif</td><td>{{ $row['ref'] }}</td><td class="r">{{ $row['debit'] > 0 ? $m($row['debit']) : '' }}</td><td class="r">{{ $row['credit'] > 0 ? $m($row['credit']) : '' }}</td></tr>@endforeach
<tr><td colspan="3" class="r"><b>Total de la période</b></td><td class="r"><b>{{ $m($debit) }}</b></td><td class="r"><b>{{ $m($creditSum) }}</b></td></tr></tbody></table>
@endif
<p class="mut" style="margin-top:14px">Document établi à titre d'information, sous réserve des règlements en cours d'imputation.</p>
</body></html>
