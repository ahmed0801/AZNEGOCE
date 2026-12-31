@extends('layouts.erp')
@section('title', 'Aide TVA — AZ ERP')

@section('head')
<style>
#av{max-width:1080px;margin:0 auto}
#av .av-hd h1{font-size:1.5rem;font-weight:700;margin:0}
#av .av-hd p{margin:2px 0 16px;color:#6B7A99}
#av .av-note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.9rem;line-height:1.5}
#av .av-note.ok{background:#E8F7EE;color:#146C3F}
#av .av-note.err{background:#FDECEC;color:#A12626}
#av .av-note.warn{background:#FFF4DC;color:#7A5200}
#av .av-note.info{background:#EAF2FF;color:#1D4C9A}
#av .av-card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:18px 20px;margin-bottom:18px;box-shadow:0 2px 10px rgba(30,50,90,.04)}
#av .av-card h2{font-size:1.1rem;font-weight:700;margin:0 0 4px}
#av .av-card .sub{color:#6B7A99;font-size:.87rem;margin:0 0 12px}
#av .row2{display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end}
#av label{font-size:.82rem;font-weight:600;color:#44557A;display:block;margin-bottom:3px}
#av input[type=date]{border:1px solid #D3DCEC;border-radius:8px;padding:6px 10px;font-size:.9rem}
#av table{width:100%;border-collapse:collapse;font-size:.9rem}
#av th{text-align:left;color:#6B7A99;font-weight:600;font-size:.8rem;padding:6px 8px;border-bottom:1px solid #E3E9F3}
#av td{padding:8px;border-bottom:1px solid #EEF2F9}
#av .num{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
#av .btn{display:inline-flex;align-items:center;gap:6px;border:1px solid #1A6EF0;background:#1A6EF0;color:#fff;border-radius:9px;padding:7px 14px;font-weight:600;font-size:.86rem;cursor:pointer;text-decoration:none}
#av .btn:hover{background:#155ACB;color:#fff}
#av .btn.alt{background:#fff;color:#1A5FD0}
#av .btn.alt:hover{background:#EAF2FF;color:#1A5FD0}
#av .quick a{display:inline-block;margin:0 8px 6px 0;font-size:.84rem;color:#1A5FD0}
#av .big{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;margin-bottom:6px}
#av .big div{background:#F5F8FE;border-radius:12px;padding:12px 14px}
#av .big b{display:block;font-size:1.35rem;font-variant-numeric:tabular-nums}
#av .big span{color:#6B7A99;font-size:.82rem}
#av ul.l{margin:6px 0 0;padding-left:18px;font-size:.87rem}
</style>
@endsection

@section('content')
@php
    $fmt = function ($c) { return number_format($c / 100, 2, ',', ' '); };
    $rt = function ($x) { return rtrim(rtrim(number_format((float) $x, 2, ',', ''), '0'), ','); };
@endphp
<div id="av">
    <div class="av-hd">
        <h1><i class="fas fa-calculator"></i> Aide à la déclaration de TVA</h1>
        <p>TVA collectée et TVA déductible par taux, calculées sur les factures et avoirs validés. Lecture seule : rien n'est modifié.</p>
    </div>

    @if(session('error'))<div class="av-note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
    @if($error)<div class="av-note err"><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>@endif

    <div class="av-card">
        <h2>Période</h2>
        <div class="quick">
            @foreach($quick as $lab => $rg)
                <a href="{{ route('accvat.index', ['date_from' => $rg[0], 'date_to' => $rg[1], 'go' => 1]) }}">{{ $lab }}</a>
            @endforeach
        </div>
        <form method="GET" action="{{ route('accvat.index') }}" autocomplete="off">
            <input type="hidden" name="go" value="1">
            <div class="row2">
                <div><label for="av-from">Du</label><input type="date" id="av-from" name="date_from" value="{{ $form['date_from'] }}" required></div>
                <div><label for="av-to">Au</label><input type="date" id="av-to" name="date_to" value="{{ $form['date_to'] }}" required></div>
                <div style="display:flex;gap:10px">
                    <button type="submit" class="btn"><i class="fas fa-search"></i> Calculer</button>
                    @if($r)<button type="submit" class="btn alt" formaction="{{ route('accvat.download') }}"><i class="fas fa-file-excel"></i> Détail Excel</button>@endif
                </div>
            </div>
        </form>
    </div>

    @if($r)
    @php
        $net = $r['tot']['collectée'] - $r['tot']['déductible'];
        $nCtl = count($r['unusual']) + count($r['doubtful']) + count($r['warn']);
    @endphp
    <div class="av-card">
        <h2>Résultat du {{ \Carbon\Carbon::parse($r['from'])->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($r['to'])->format('d/m/Y') }}</h2>
        <p class="sub">{{ $r['docs'] }} pièce(s) validée(s).
            @if($r['skipped']['brouillon'] > 0) {{ $r['skipped']['brouillon'] }} brouillon(s) ignoré(s). @endif</p>
        <div class="big">
            <div><span>TVA collectée</span><b>{{ $fmt($r['tot']['collectée']) }} €</b></div>
            <div><span>TVA déductible</span><b>{{ $fmt($r['tot']['déductible']) }} €</b></div>
            <div><span>{{ $net >= 0 ? 'TVA à payer' : 'Crédit de TVA' }}</span><b>{{ $fmt(abs($net)) }} €</b></div>
        </div>
    </div>

    @foreach(['collectée' => 'TVA collectée (ventes moins avoirs clients)', 'déductible' => 'TVA déductible (achats moins avoirs fournisseurs)'] as $side => $title)
    <div class="av-card">
        <h2>{{ $title }}</h2>
        @if(!count($r['by_rate'][$side]))
            <p class="sub">Aucune pièce sur la période.</p>
        @else
        <table>
            <thead><tr><th>Taux</th><th class="num">Base HT</th><th class="num">TVA</th></tr></thead>
            <tbody>
            @foreach($r['by_rate'][$side] as $g)
                <tr><td>{{ $rt($g['rate']) }} %</td><td class="num">{{ $fmt($g['base']) }}</td><td class="num">{{ $fmt($g['vat']) }}</td></tr>
            @endforeach
                <tr><td><b>Total</b></td><td></td><td class="num"><b>{{ $fmt($r['tot'][$side]) }}</b></td></tr>
            </tbody>
        </table>
        @endif
    </div>
    @endforeach

    @php $months = []; foreach ($r['by_month'] as $m) { $months[$m['period']][$m['side']] = $m['vat']; } @endphp
    @if(count($months) > 1)
    <div class="av-card">
        <h2>Par mois</h2>
        <table>
            <thead><tr><th>Mois</th><th class="num">Collectée</th><th class="num">Déductible</th><th class="num">Solde</th></tr></thead>
            <tbody>
            @foreach($months as $p => $row)
                @php $c = isset($row['collectée']) ? $row['collectée'] : 0; $d = isset($row['déductible']) ? $row['déductible'] : 0; @endphp
                <tr><td>{{ $p }}</td><td class="num">{{ $fmt($c) }}</td><td class="num">{{ $fmt($d) }}</td><td class="num">{{ $fmt($c - $d) }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <div class="av-card">
        <h2>Contrôle de fiabilité</h2>
        @if($nCtl === 0)
            <div class="av-note ok" style="margin:8px 0 0"><i class="fas fa-check-circle"></i> Aucune pièce douteuse : chaque taux est cohérent avec les lignes et les totaux des pièces.</div>
        @else
            <p class="sub">Ces pièces sont comptées au taux indiqué sur la pièce. Vérifiez-les avant de déclarer.</p>
            @if(count($r['unusual']))
                <div class="av-note warn"><b>Taux inhabituel</b> (absent de vos groupes de TVA) :
                    <ul class="l">@foreach(array_slice($r['unusual'], 0, 30) as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            @endif
            @if(count($r['doubtful']))
                <div class="av-note warn"><b>Lignes incohérentes avec le total de la pièce</b> :
                    <ul class="l">@foreach(array_slice($r['doubtful'], 0, 30) as $x)<li>{{ $x }}</li>@endforeach</ul></div>
            @endif
            @if(count($r['warn']))
                <div class="av-note warn"><b>Autres points</b> :
                    <ul class="l">@foreach(array_slice($r['warn'], 0, 30) as $a)<li>{{ $a['doc'] }} — {{ $a['msg'] }}</li>@endforeach</ul></div>
            @endif
        @endif
    </div>
    @endif

    <div class="av-note info">
        <b>À savoir.</b> Une facture de vente porte un seul taux appliqué à toutes ses lignes : pour vendre à deux taux, il faut deux factures. Les achats peuvent avoir un taux par ligne. Le calcul suit la date des factures (TVA sur les débits) ; si votre activité relève de la TVA sur les encaissements (prestations de services), demandez à votre comptable. Ce tableau aide à remplir la déclaration, il ne la remplace pas.
    </div>
</div>
@endsection
