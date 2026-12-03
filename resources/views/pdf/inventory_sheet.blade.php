<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>{{ $blind ? ($recount ? 'Feuille de recomptage' : 'Feuille de comptage') : 'Résultats' }} {{ $inv->number }}</title>
<style>
@page { margin: 70px 28px 48px 28px; }
body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; color: #1E2D4A; }
header { position: fixed; top: -56px; left: 0; right: 0; height: 50px; border-bottom: 1.5px solid #1E3A6B; }
header .logo { float: left; height: 38px; margin-right: 12px; }
header h1 { margin: 0; font-size: 15px; color: #1E3A6B; }
header .sub { font-size: 8.5px; color: #55657f; margin-top: 3px; }
header .num { position: absolute; right: 0; top: 0; text-align: right; font-size: 8.5px; color: #55657f; }
header .num b { display: block; font-size: 13px; color: #1E2D4A; }
table { width: 100%; border-collapse: collapse; }
th { background: #1E3A6B; color: #fff; font-size: 8px; text-align: left; padding: 5px 5px; }
td { padding: 4px 5px; border-bottom: .5px solid #d5dbe7; vertical-align: middle; }
tr.loc td { background: #E8EEF9; font-weight: bold; font-size: 9px; color: #1E3A6B; padding: 4px 5px; border-bottom: 0; }
.r { text-align: right; } .c { text-align: center; }
.code { font-weight: bold; white-space: nowrap; }
.mut { color: #6b7a99; }
.box { border: 1px solid #1E2D4A; height: 15px; }
.chk { border: 1px solid #1E2D4A; width: 11px; height: 11px; margin: 0 auto; }
.pos { color: #0B7A4F; font-weight: bold; } .neg { color: #B4232A; font-weight: bold; }
.crit { margin: 0 0 6px; padding: 5px 8px; background: #F3F7FF; border-left: 3px solid #2563EB; font-size: 8.5px; color: #1E2D4A; }
.note { margin: 0 0 8px; font-size: 8.5px; color: #55657f; }
.sum { margin-top: 10px; width: 100%; }
.sum td { border: 0; padding: 2px 5px; font-size: 9px; }
.sig { margin-top: 26px; width: 100%; } .sig td { border: 0; padding: 0 10px; width: 33%; font-size: 8.5px; color: #55657f; }
.sig .line { border-top: 1px solid #1E2D4A; padding-top: 3px; }
tr { page-break-inside: avoid; }
</style>
</head>
<body>
<header>
  @if(file_exists(public_path('assets/img/logop.png')))<img class="logo" src="{{ public_path('assets/img/logop.png') }}" alt="">@endif
  <h1>{{ $blind ? ($recount ? 'Feuille de recomptage' : 'Feuille de comptage') : 'Inventaire — résultats' }}</h1>
  <div class="sub">{{ $store }}</div>
  <div class="num"><b>{{ $inv->number }}</b>{{ $inv->label }}<br>Édité le {{ $printedAt }}</div>
</header>

<script type="text/php">
if (isset($pdf)) {
    $font = $fontMetrics->getFont("DejaVu Sans");
    $pdf->page_text($pdf->get_width() - 120, $pdf->get_height() - 28, "Page {PAGE_NUM} / {PAGE_COUNT}", $font, 8, array(0.35, 0.4, 0.5));
}
</script>

<div class="crit"><b>Critères de l'inventaire :</b> {{ $summary }}</div>
@if($blind)
<p class="note">@if($recount)Recomptage : articles dont le comptage diffère du système, ou non encore comptés. @endif Comptez ce qui est physiquement présent à l'emplacement indiqué et notez la quantité dans la case. @if($withStock)La colonne « Stock système » indique ce que le logiciel attend : en cas de différence, cherchez l'article (autre emplacement, rayon voisin, carton ouvert) avant de conclure. @else Les quantités du système sont volontairement masquées. @endif {{ number_format($count, 0, ',', ' ') }} article(s) à compter.</p>
<table>
  <thead><tr><th style="width:16%">Code</th><th>Désignation</th><th style="width:16%">Code-barres</th>@if($withStock)<th class="c" style="width:10%">Stock système</th>@endif<th class="c" style="width:15%">Quantité comptée</th><th class="c" style="width:6%">Vérif.</th></tr></thead>
  <tbody>
  @php $cur = null; @endphp
  @foreach($rows as $l)
    @if($l->location !== $cur)
      @php $cur = $l->location; @endphp
      <tr class="loc"><td colspan="{{ $withStock ? 6 : 5 }}">Emplacement : {{ $cur !== null && $cur !== '' ? $cur : 'non renseigné' }}</td></tr>
    @endif
    <tr><td class="code">{{ $l->code }}</td><td>{{ $l->name }}</td><td class="mut">{{ $l->barcode }}</td>@if($withStock)<td class="c"><b>{{ rtrim(rtrim(number_format((float) $l->theoretical, 2, ',', ' '), '0'), ',') }}</b></td>@endif<td><div class="box"></div></td><td><div class="chk"></div></td></tr>
  @endforeach
  </tbody>
</table>
<table class="sig"><tr><td><div class="line">Compté par</div></td><td><div class="line">Contrôlé par</div></td><td><div class="line">Date</div></td></tr></table>
@else
<table>
  <thead><tr><th style="width:12%">Emplacement</th><th style="width:14%">Code</th><th>Désignation</th><th class="r" style="width:9%">Système</th><th class="r" style="width:9%">Compté</th><th class="r" style="width:8%">Écart</th><th class="r" style="width:9%">Coût net</th><th class="r" style="width:11%">Valeur écart</th></tr></thead>
  <tbody>
  @foreach($rows as $l)
    @php $gap = $l->counted === null ? null : round((float) $l->counted - (float) $l->theoretical, 2); $val = $gap === null ? null : $gap * (float) $l->cost; @endphp
    <tr>
      <td class="mut">{{ $l->location }}</td><td class="code">{{ $l->code }}</td><td>{{ $l->name }}</td>
      <td class="r">{{ rtrim(rtrim(number_format((float) $l->theoretical, 2, ',', ' '), '0'), ',') }}</td>
      <td class="r">{{ $l->counted === null ? '—' : rtrim(rtrim(number_format((float) $l->counted, 2, ',', ' '), '0'), ',') }}</td>
      <td class="r {{ $gap > 0 ? 'pos' : ($gap < 0 ? 'neg' : 'mut') }}">{{ $gap === null ? '' : ($gap > 0 ? '+' : '') . rtrim(rtrim(number_format($gap, 2, ',', ' '), '0'), ',') }}</td>
      <td class="r mut">{{ number_format((float) $l->cost, 2, ',', ' ') }}</td>
      <td class="r {{ $val > 0 ? 'pos' : ($val < 0 ? 'neg' : 'mut') }}">{{ $val === null ? '' : ($val > 0 ? '+' : '') . number_format($val, 2, ',', ' ') }}</td>
    </tr>
  @endforeach
  </tbody>
</table>
<table class="sum">
  <tr><td class="r" style="width:80%">Articles comptés</td><td class="r"><b>{{ $totals['counted'] }} / {{ $totals['total'] }}</b></td></tr>
  <tr><td class="r">Articles avec écart</td><td class="r"><b>{{ $totals['gaps'] }}</b></td></tr>
  <tr><td class="r">Valeur totale de l'écart (coût net)</td><td class="r"><b>{{ number_format($totals['value'], 2, ',', ' ') }} €</b></td></tr>
</table>
@endif
</body>
</html>
