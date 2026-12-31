@extends('layouts.erp')
@section('title', 'Export comptable — AZ ERP')

@section('head')
<style>
#ae{max-width:1080px;margin:0 auto}
#ae .ae-hd h1{font-size:1.5rem;font-weight:700;margin:0}
#ae .ae-hd p{margin:2px 0 16px;color:#6B7A99}
#ae .ae-note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.9rem;line-height:1.5}
#ae .ae-note.ok{background:#E8F7EE;color:#146C3F}
#ae .ae-note.err{background:#FDECEC;color:#A12626}
#ae .ae-note.warn{background:#FFF4DC;color:#7A5200}
#ae .ae-note.info{background:#EAF2FF;color:#1D4C9A}
#ae .ae-card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:18px 20px;margin-bottom:18px;box-shadow:0 2px 10px rgba(30,50,90,.04)}
#ae .ae-card h2{font-size:1.1rem;font-weight:700;margin:0 0 4px}
#ae .ae-card .sub{color:#6B7A99;font-size:.87rem;margin:0 0 12px}
#ae .row2{display:flex;flex-wrap:wrap;gap:14px;align-items:flex-end}
#ae label{font-size:.82rem;font-weight:600;color:#44557A;display:block;margin-bottom:3px}
#ae input[type=date],#ae input[type=text],#ae textarea{border:1px solid #D3DCEC;border-radius:8px;padding:6px 10px;font-size:.9rem;width:100%}
#ae .chk{display:inline-flex;align-items:center;gap:6px;font-weight:500;margin-right:14px;font-size:.88rem}
#ae table{width:100%;border-collapse:collapse;font-size:.9rem}
#ae th{text-align:left;color:#6B7A99;font-weight:600;font-size:.8rem;padding:6px 8px;border-bottom:1px solid #E3E9F3}
#ae td{padding:8px;border-bottom:1px solid #EEF2F9;vertical-align:top}
#ae .num{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
#ae .btn{display:inline-flex;align-items:center;gap:6px;border:1px solid #1A6EF0;background:#1A6EF0;color:#fff;border-radius:9px;padding:7px 14px;font-weight:600;font-size:.86rem;cursor:pointer}
#ae .btn:hover{background:#155ACB}
#ae .btn.alt{background:#fff;color:#1A5FD0}
#ae .btn.alt:hover{background:#EAF2FF}
#ae .grid3{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px}
#ae .lv-erreur{color:#B42318;font-weight:700}
#ae .lv-attention{color:#9A6700;font-weight:700}
#ae .lv-info{color:#6B7A99}
#ae details summary{cursor:pointer;color:#1A5FD0;font-weight:600}
#ae .hint{color:#6B7A99;font-size:.8rem;margin-top:2px}
</style>
@endsection

@section('content')
@php
    $fmt = function ($c) { return number_format($c / 100, 2, ',', ' '); };
    $inc = (array) $form['include'];
    $r = $result;
@endphp
<div id="ae">
    <div class="ae-hd">
        <h1><i class="fas fa-file-export"></i> Export comptable</h1>
        <p>Écritures de la période pour votre comptable : ventes, avoirs, achats, règlements (banque / caisse), virements internes et TVA par taux. Lecture seule : rien n'est modifié dans l'ERP.</p>
    </div>

    @if(session('success'))<div class="ae-note ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
    @if(session('error'))<div class="ae-note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
    @if($error)<div class="ae-note err"><i class="fas fa-exclamation-circle"></i> {{ $error }}</div>@endif

    <div class="ae-card">
        <h2>1. Choisir la période</h2>
        <p class="sub">Seules les pièces validées sont exportées (les brouillons sont ignorés). Cliquez d'abord sur « Aperçu » pour vérifier les totaux et les anomalies.</p>
        <form method="GET" action="{{ route('accexport.index') }}" autocomplete="off">
            <input type="hidden" name="preview" value="1">
            <div class="row2">
                <div><label for="ae-from">Du</label><input type="date" id="ae-from" name="date_from" value="{{ $form['date_from'] }}" required></div>
                <div><label for="ae-to">Au</label><input type="date" id="ae-to" name="date_to" value="{{ $form['date_to'] }}" required></div>
            </div>
            <div style="margin-top:12px">
                <label class="chk"><input type="checkbox" name="include[]" value="sales" {{ in_array('sales', $inc) ? 'checked' : '' }}> Ventes et avoirs clients</label>
                <label class="chk"><input type="checkbox" name="include[]" value="purchases" {{ in_array('purchases', $inc) ? 'checked' : '' }}> Achats et avoirs fournisseurs</label>
                <label class="chk"><input type="checkbox" name="include[]" value="payments" {{ in_array('payments', $inc) ? 'checked' : '' }}> Règlements (banque / caisse)</label>
                <label class="chk"><input type="checkbox" name="include[]" value="transfers" {{ in_array('transfers', $inc) ? 'checked' : '' }}> Virements entre comptes</label>
            </div>
            <div style="margin-top:8px">
                <label class="chk"><input type="checkbox" name="validated_only" value="1" {{ $form['validated_only'] ? 'checked' : '' }}> Règlements validés comptablement uniquement</label>
            </div>
            <div style="margin-top:14px;display:flex;flex-wrap:wrap;gap:10px">
                <button type="submit" class="btn"><i class="fas fa-search"></i> Aperçu</button>
                @if($r)
                <button type="submit" class="btn alt" formaction="{{ route('accexport.download') }}" name="format" value="xlsx"><i class="fas fa-file-excel"></i> Télécharger Excel</button>
                <button type="submit" class="btn alt" formaction="{{ route('accexport.download') }}" name="format" value="csv"><i class="fas fa-download"></i> CSV</button>
                <button type="submit" class="btn alt" formaction="{{ route('accexport.download') }}" name="format" value="fec"><i class="fas fa-book"></i> FEC</button>
                @endif
            </div>
            @if($r)<div class="hint">Les trois boutons de téléchargement reprennent exactement la période et les options ci-dessus.</div>@endif
        </form>
    </div>

    @if($r)
    @php
        $nErr = 0; $nAtt = 0;
        foreach ($r['anomalies'] as $a) { if ($a['level'] === 'erreur') { $nErr++; } elseif ($a['level'] === 'attention') { $nAtt++; } }
        $td = 0; $tc = 0;
        foreach ($r['journals'] as $jt) { $td += $jt['debit']; $tc += $jt['credit']; }
    @endphp
    <div class="ae-card">
        <h2>2. Aperçu</h2>
        <p class="sub">{{ $r['lines'] }} ligne(s) d'écriture.
            @if($r['skipped']['brouillon'] > 0) {{ $r['skipped']['brouillon'] }} pièce(s) en brouillon ignorée(s). @endif</p>

        @if($r['lines'] === 0)
            <div class="ae-note warn">Aucune écriture sur cette période avec ces options.</div>
        @else
        <table>
            <thead><tr><th>Journal</th><th class="num">Pièces</th><th class="num">Lignes</th><th class="num">Débit</th><th class="num">Crédit</th></tr></thead>
            <tbody>
            @foreach($r['journals'] as $j => $t)
                <tr><td><b>{{ $j }}</b></td><td class="num">{{ $t['pieces'] }}</td><td class="num">{{ $t['lines'] }}</td><td class="num">{{ $fmt($t['debit']) }}</td><td class="num">{{ $fmt($t['credit']) }}</td></tr>
            @endforeach
                <tr><td><b>Total</b></td><td></td><td></td><td class="num"><b>{{ $fmt($td) }}</b></td><td class="num"><b>{{ $fmt($tc) }}</b></td></tr>
            </tbody>
        </table>
        @if($td === $tc)
            <div class="ae-note ok" style="margin-top:12px"><i class="fas fa-check-circle"></i> Débit et crédit sont égaux : les écritures sont équilibrées.</div>
        @else
            <div class="ae-note err" style="margin-top:12px"><i class="fas fa-exclamation-circle"></i> Débit et crédit sont différents ({{ $fmt($td - $tc) }} €) : ne transmettez pas ce fichier, voir les anomalies ci-dessous.</div>
        @endif
        @endif

        @if(count($r['vat']))
        <h2 style="margin-top:18px">TVA par taux</h2>
        <table>
            <thead><tr><th>Mois</th><th>TVA</th><th class="num">Taux</th><th class="num">Base HT</th><th class="num">TVA</th></tr></thead>
            <tbody>
            @foreach($r['vat'] as $v)
                <tr><td>{{ $v['period'] }}</td><td>{{ $v['side'] }}</td><td class="num">{{ rtrim(rtrim(number_format($v['rate'], 2, ',', ''), '0'), ',') }} %</td><td class="num">{{ $fmt($v['base']) }}</td><td class="num">{{ $fmt($v['vat']) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        @endif

        <h2 style="margin-top:18px">Anomalies</h2>
        @if(!count($r['anomalies']))
            <p class="sub">Aucune anomalie.</p>
        @else
            <p class="sub">{{ $nErr }} erreur(s), {{ $nAtt }} point(s) d'attention, {{ count($r['anomalies']) - $nErr - $nAtt }} information(s). La liste complète est aussi dans la feuille « Anomalies » du fichier Excel.</p>
            <table>
                <thead><tr><th>Niveau</th><th>Pièce</th><th>Détail</th></tr></thead>
                <tbody>
                @foreach(array_slice($r['anomalies'], 0, 60) as $a)
                    <tr><td class="lv-{{ $a['level'] }}">{{ $a['level'] }}</td><td>{{ $a['doc'] }}</td><td>{{ $a['msg'] }}</td></tr>
                @endforeach
                </tbody>
            </table>
            @if(count($r['anomalies']) > 60)<p class="hint">… et {{ count($r['anomalies']) - 60 }} autre(s) dans le fichier Excel.</p>@endif
        @endif
    </div>
    @endif

    @if(method_exists(auth()->user(), 'canManageUsers') && auth()->user()->canManageUsers())
    <div class="ae-card">
        <details {{ $errors->any() ? 'open' : '' }}>
            <summary><i class="fas fa-cog"></i> Comptes et journaux utilisés (à valider avec votre comptable)</summary>
            <p class="sub" style="margin-top:8px">Les comptes de ventes, de TVA collectée et de client reprennent ceux de votre ancien export. Les comptes d'achats et de fournisseurs sont des valeurs courantes à confirmer. Les comptes de banque et de caisse viennent de vos modes de règlement.</p>
            <form method="POST" action="{{ route('accexport.settings') }}">
                @csrf
                <div class="grid3">
                    <div><label>Ventes (produits)</label><input type="text" name="acc_sales_account" value="{{ old('acc_sales_account', $cfg['acc_sales_account']) }}"></div>
                    <div><label>TVA collectée</label><input type="text" name="acc_sales_vat_account" value="{{ old('acc_sales_vat_account', $cfg['acc_sales_vat_account']) }}"></div>
                    <div><label>Clients (compte collectif)</label><input type="text" name="acc_customer_account" value="{{ old('acc_customer_account', $cfg['acc_customer_account']) }}"><div class="hint">Le code client est écrit en auxiliaire.</div></div>
                    <div><label>Achats</label><input type="text" name="acc_purchase_account" value="{{ old('acc_purchase_account', $cfg['acc_purchase_account']) }}"></div>
                    <div><label>TVA déductible</label><input type="text" name="acc_purchase_vat_account" value="{{ old('acc_purchase_vat_account', $cfg['acc_purchase_vat_account']) }}"></div>
                    <div><label>Fournisseurs (compte collectif)</label><input type="text" name="acc_supplier_account" value="{{ old('acc_supplier_account', $cfg['acc_supplier_account']) }}"></div>
                    <div><label>Compte d'attente</label><input type="text" name="acc_suspense_account" value="{{ old('acc_suspense_account', $cfg['acc_suspense_account']) }}"><div class="hint">Pour les dépôts / retraits sans tiers.</div></div>
                    <div><label>Journal ventes</label><input type="text" name="acc_j_sales" value="{{ old('acc_j_sales', $cfg['acc_j_sales']) }}"></div>
                    <div><label>Journal achats</label><input type="text" name="acc_j_purchases" value="{{ old('acc_j_purchases', $cfg['acc_j_purchases']) }}"></div>
                    <div><label>Journal banque</label><input type="text" name="acc_j_bank" value="{{ old('acc_j_bank', $cfg['acc_j_bank']) }}"></div>
                    <div><label>Journal caisse</label><input type="text" name="acc_j_cash" value="{{ old('acc_j_cash', $cfg['acc_j_cash']) }}"><div class="hint">Comptes commençant par 53.</div></div>
                    <div><label>Journal opérations diverses</label><input type="text" name="acc_j_misc" value="{{ old('acc_j_misc', $cfg['acc_j_misc']) }}"></div>
                    <div><label>SIREN (nom du fichier FEC)</label><input type="text" name="acc_siren" value="{{ old('acc_siren', $cfg['acc_siren']) }}" placeholder="9 chiffres"></div>
                </div>
                <div class="grid3" style="margin-top:12px">
                    <div><label>TVA collectée par taux (facultatif)</label><textarea name="acc_vat_map_sales" rows="3" placeholder="20=44571200&#10;10=44571100">{{ old('acc_vat_map_sales', $cfg['acc_vat_map_sales']) }}</textarea><div class="hint">Une ligne par taux : taux=compte. Les autres taux utilisent le compte de TVA ci-dessus.</div></div>
                    <div><label>TVA déductible par taux (facultatif)</label><textarea name="acc_vat_map_purchase" rows="3" placeholder="20=44566200&#10;10=44566100">{{ old('acc_vat_map_purchase', $cfg['acc_vat_map_purchase']) }}</textarea></div>
                </div>
                <div style="margin-top:12px"><button type="submit" class="btn"><i class="fas fa-check-circle"></i> Enregistrer les réglages</button></div>
            </form>
        </details>
    </div>
    @endif

    <div class="ae-note info">
        <b>À savoir.</b> Une écriture est créée à partir des totaux de chaque pièce ; la TVA est répartie par taux d'après les lignes. Les règlements « par avoir » ne génèrent pas d'écriture (l'avoir a déjà été comptabilisé). Le fichier FEC est une base de travail : faites-le contrôler par votre comptable avant tout usage officiel.
    </div>
</div>
@endsection
