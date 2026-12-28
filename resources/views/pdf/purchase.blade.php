<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
@php $suivi = !empty($suivi); @endphp
<title>{{ $suivi ? 'Suivi de réception' : 'Commande' }} #{{ $purchase->numdoc }}</title>
@include('pdf.partials.pa_style')
</head>
<body>
@php
    $lines = $purchase->lines;
    $fallback = (float) ($purchase->supplier->tvaGroup->rate ?? ($purchase->total_ht > 0 ? ($purchase->total_ttc / $purchase->total_ht - 1) * 100 : 0));
    $rows = $lines->map(function ($l) use ($fallback) {
        $ht = (float) $l->unit_price_ht * (float) $l->ordered_quantity * (1 - ((float) $l->remise / 100));
        $t = $l->getAttribute('tva'); $t = $t !== null ? (float) $t : $fallback;
        return ['ht' => $ht, 'ttc' => $ht * (1 + $t / 100), 'tva' => $t];
    });
@endphp
@php
    $fmt = fn($v) => number_format((float) $v, 2, ',', ' ');
    $vat = $rows->groupBy(fn($r) => number_format((float) $r['tva'], 2, '.', ''))->map(fn($g) => [
        'base' => round($g->sum('ht'), 2), 'tva' => round($g->sum('ttc') - $g->sum('ht'), 2),
    ])->sortKeys();
    $netHT = round($rows->sum('ht'), 2); $netTTC = round($rows->sum('ttc'), 2);
@endphp
@include('pdf.partials.pa_header', [
    'docTitle' => $suivi ? 'ÉTAT DE RÉCEPTION' : 'BON DE COMMANDE', 'docNo' => $purchase->numdoc, 'docDate' => $purchase->order_date, 'supplier' => $purchase->supplier,
    'meta' => [
        'Statut' => ucfirst((string) $purchase->status),
        'Réception' => ['recue' => 'Reçue', 'partielle' => 'Partielle', 'a_recevoir' => 'À recevoir'][$purchase->reception_status ?? ''] ?? null,
    ],
])

<main>
    @if($purchase->notes)<p>Note : {{ $purchase->notes }}</p>@endif
    @if($suivi)
    @php
        $qf = function ($v) { return rtrim(rtrim(number_format((float) $v, 2, ',', ' '), '0'), ','); };
        $totOrd = (float) $lines->sum('ordered_quantity');
        $totRec = (float) $lines->sum(function ($l) { return min((float) $l->ordered_quantity, (float) $l->received_quantity); });
        $totRest = (float) $lines->sum(function ($l) { return max(0, (float) $l->ordered_quantity - (float) $l->received_quantity); });
        $pctG = $totOrd > 0 ? min(100, round($totRec / $totOrd * 100)) : 0;
    @endphp
    <table style="width:100%; border-collapse:collapse; margin:4px 0 8px;">
        <tr>
            <td style="width:25%; border:1px solid #cfd8e6; background:#f8fbff; padding:6px; text-align:center;"><div style="font-size:8px; color:#667;">COMMANDÉ</div><div style="font-size:15px; font-weight:bold;">{{ $qf($totOrd) }}</div></td>
            <td style="width:25%; border:1px solid #bfe3cb; background:#f1fbf4; padding:6px; text-align:center;"><div style="font-size:8px; color:#667;">REÇU</div><div style="font-size:15px; font-weight:bold; color:#1e8e3e;">{{ $qf($totRec) }}</div></td>
            <td style="width:25%; border:1px solid {{ $totRest > 0 ? '#f5d9a6' : '#bfe3cb' }}; background:{{ $totRest > 0 ? '#fff8ea' : '#f1fbf4' }}; padding:6px; text-align:center;"><div style="font-size:8px; color:#667;">À RECEVOIR</div><div style="font-size:15px; font-weight:bold; color:{{ $totRest > 0 ? '#c77700' : '#1e8e3e' }};">{{ $qf($totRest) }}</div></td>
            <td style="width:25%; border:1px solid #cfd8e6; padding:6px; text-align:center;"><div style="font-size:8px; color:#667;">AVANCEMENT</div><div style="font-size:15px; font-weight:bold;">{{ $pctG }} %</div>
                <div style="height:6px; background:#e6ebf2; margin-top:3px;"><div style="height:6px; width:{{ $pctG }}%; background:{{ $pctG >= 100 ? '#1e8e3e' : '#007bff' }};"></div></div></td>
        </tr>
    </table>
    <table class="items-table">
        <thead><tr><th>Code</th><th>Désignation</th><th>Commandé</th><th>Reçu</th><th>À recevoir</th><th style="width:90px">Avancement</th></tr></thead>
        <tbody>
        @foreach($lines as $line)
            @php
                $o = (float) $line->ordered_quantity; $r = (float) $line->received_quantity;
                $rest = max(0, $o - $r); $surplus = max(0, $r - $o);
                $p = $o > 0 ? min(100, round($r / $o * 100)) : 0;
                $col = $r <= 0 ? '#c0392b' : ($rest > 0 ? '#c77700' : '#1e8e3e');
            @endphp
            <tr>
                <td>{{ $line->article_code ?? '-' }}</td>
                <td>{{ $line->item->name ?? '-' }}</td>
                <td class="ctr">{{ $qf($o) }}</td>
                <td class="ctr" style="font-weight:bold; color:{{ $r > 0 ? '#1e8e3e' : '#999' }};">{{ $qf($r) }}@if($surplus > 0) <span style="color:#c77700; font-weight:normal;">(+{{ $qf($surplus) }})</span>@endif</td>
                <td class="ctr" style="font-weight:bold; color:{{ $rest > 0 ? '#c77700' : '#1e8e3e' }};">{{ $rest > 0 ? $qf($rest) : 'Complet' }}</td>
                <td>
                    <div style="height:6px; background:#e6ebf2;"><div style="height:6px; width:{{ $p }}%; background:{{ $col }};"></div></div>
                    <div style="font-size:8px; color:#667; text-align:center;">{{ $p }} %</div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <p style="font-size:8px; color:#888; margin-top:6px;">Document interne — état des réceptions au {{ now()->format('d/m/Y H:i') }}.</p>
    @else
    <table class="items-table">
        <thead><tr><th>Code</th><th>Désignation</th><th>Qté</th><th>PU HT</th><th>Remise</th><th>Total HT</th><th>Total TTC</th></tr></thead>
        <tbody>
        @foreach($lines as $i => $line)
            <tr>
                <td>{{ $line->article_code ?? '-' }}</td>
                <td>{{ $line->item->name ?? '-' }}</td>
                <td class="ctr">{{ rtrim(rtrim(number_format((float) $line->ordered_quantity, 2, ',', ''), '0'), ',') }}</td>
                <td class="num">{{ $fmt($line->unit_price_ht) }} €</td>
                <td class="ctr">{{ $fmt($line->remise ?? 0) }}%</td>
                <td class="num">{{ $fmt($rows[$i]['ht']) }} €</td>
                <td class="num">{{ $fmt($rows[$i]['ttc']) }} €</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    @include('pdf.partials.pa_totals', ['vat' => $vat, 'netHT' => $netHT, 'netTTC' => $netTTC])
    @endif
</main>
@include('pdf.partials.pa_footer')
</body>
</html>
