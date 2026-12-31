@extends('layouts.erp')
@section('title', 'Contrôle des soldes — AZ ERP')

@section('head')
<style>
#ac{max-width:1080px;margin:0 auto}
#ac .ac-hd h1{font-size:1.5rem;font-weight:700;margin:0}
#ac .ac-hd p{margin:2px 0 16px;color:#6B7A99}
#ac .ac-note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.9rem;line-height:1.5}
#ac .ac-note.ok{background:#E8F7EE;color:#146C3F}
#ac .ac-note.err{background:#FDECEC;color:#A12626}
#ac .ac-note.warn{background:#FFF4DC;color:#7A5200}
#ac .ac-note.info{background:#EAF2FF;color:#1D4C9A}
#ac .ac-card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:18px 20px;margin-bottom:18px;box-shadow:0 2px 10px rgba(30,50,90,.04)}
#ac .ac-card h2{font-size:1.1rem;font-weight:700;margin:0 0 4px}
#ac .ac-card .sub{color:#6B7A99;font-size:.87rem;margin:0 0 12px}
#ac table{width:100%;border-collapse:collapse;font-size:.9rem}
#ac th{text-align:left;color:#6B7A99;font-weight:600;font-size:.8rem;padding:6px 8px;border-bottom:1px solid #E3E9F3}
#ac td{padding:9px 8px;border-bottom:1px solid #EEF2F9;vertical-align:top}
#ac .num{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
#ac .pos{color:#146C3F;font-weight:700}
#ac .neg{color:#B42318;font-weight:700}
#ac .mut{color:#8A97B3}
#ac .btn{display:inline-flex;align-items:center;gap:6px;border:1px solid #1A6EF0;background:#1A6EF0;color:#fff;border-radius:9px;padding:6px 12px;font-weight:600;font-size:.84rem;cursor:pointer}
#ac .btn:hover{background:#155ACB}
#ac details summary{cursor:pointer;color:#1A5FD0;font-size:.84rem}
#ac details ul{margin:6px 0 0;padding-left:18px;color:#44557A;font-size:.84rem}
#ac .tag{display:inline-block;background:#EEF2F9;color:#4A5C80;border-radius:20px;padding:1px 9px;font-size:.76rem;font-weight:600}
</style>
@endsection

@section('content')
<div id="ac">
    <div class="ac-hd">
        <h1><i class="fas fa-balance-scale"></i> Contrôle des soldes</h1>
        <p>Vérifie les soldes clients, fournisseurs et comptes après le correctif des règlements. Rien n'est modifié sans votre clic.</p>
    </div>

    @if(session('success'))<div class="ac-note ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
    @if(session('error'))<div class="ac-note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

    @if(!$ready)
        <div class="ac-note warn"><i class="fas fa-exclamation-triangle"></i> Le contrôle n'est pas installé : lancez <b>php artisan migrate</b> sur le serveur (après avoir copié le nouveau fichier <b>app/Models/Payment.php</b>), puis rechargez cette page.</div>
    @else

    <div class="ac-note info">
        <b>Ce qui s'est passé.</b> Avant le correctif, certains règlements ont modifié les soldes <b>plusieurs fois</b> : annulation d'un règlement, bouton « Valider » (validation comptable), dépôt ou retrait de caisse. Le correctif est installé ; à cette date ({{ $since ? \Carbon\Carbon::parse($since)->format('d/m/Y H:i') : '—' }}) l'ERP a mémorisé <b>{{ $flagged }}</b> règlement{{ $flagged > 1 ? 's' : '' }} concerné{{ $flagged > 1 ? 's' : '' }}. Les corrections ci-dessous sont des <b>estimations</b> calculées avec les modes de paiement tels qu'ils sont configurés aujourd'hui.
        Si quelqu'un a déjà corrigé un solde à la main pour compenser, <b>ne l'appliquez pas</b> à cette ligne.
    </div>

    @if($direct)
    <div class="ac-note warn"><i class="fas fa-exclamation-triangle"></i> Le mode de paiement « Direct » (utilisé par les dépôts et retraits) a des comptes généraux associés. Chaque dépôt ou retrait est alors compté <b>deux fois</b> sur le compte (par le mode et par le bouton). Retirez les comptes de ce mode de paiement, ou demandez-moi d'adapter les dépôts et retraits.</div>
    @endif

    @php
        $labels = ['customer' => 'Clients', 'supplier' => 'Fournisseurs', 'account' => 'Comptes généraux (banque, caisse…)'];
        $anyFix = false;
    @endphp

    @foreach(['customer', 'supplier', 'account'] as $type)
        @php
            $rowsT = $pending[$type];
            $fixRows = []; $neutral = [];
            foreach ($rowsT as $id => $x) { if (abs($x['fix']) >= 0.01) { $fixRows[$id] = $x; } else { $neutral[$id] = $x; } }
            if ($fixRows) { $anyFix = true; }
        @endphp
        @if($rowsT)
        <div class="ac-card">
            <h2>{{ $labels[$type] }}</h2>
            <p class="sub">Correction proposée = ce qu'il faut ajouter au solde enregistré (le signe + ou − est celui de la correction).</p>
            @if($fixRows)
            <table>
                <thead><tr><th>Fiche</th><th class="num">Solde actuel</th><th class="num">Correction proposée</th><th class="num">Solde après</th><th>Détail</th><th></th></tr></thead>
                <tbody>
                @foreach($fixRows as $id => $x)
                    @php $cur = isset($names[$type][$id]) ? $names[$type][$id] : ['label' => '(fiche supprimée) #' . $id, 'current' => 0]; @endphp
                    <tr>
                        <td>{{ $cur['label'] }}</td>
                        <td class="num">{{ number_format($cur['current'], 2, ',', ' ') }}</td>
                        <td class="num {{ $x['fix'] > 0 ? 'pos' : 'neg' }}">{{ $x['fix'] > 0 ? '+' : '' }}{{ number_format($x['fix'], 2, ',', ' ') }}@if(abs($x['maybe']) >= 0.01)<div class="mut" style="font-weight:400;font-size:.78rem">possible : {{ $x['maybe'] > 0 ? '+' : '' }}{{ number_format($x['maybe'], 2, ',', ' ') }} de plus</div>@endif</td>
                        <td class="num">{{ number_format($cur['current'] + $x['fix'], 2, ',', ' ') }}</td>
                        <td>
                            <details><summary>{{ count($x['items']) }} règlement{{ count($x['items']) > 1 ? 's' : '' }}</summary>
                                <ul>@foreach($x['items'] as $it)<li>Règlement n° {{ $it['payment_id'] }} · {{ $it['kind'] }} · {{ $it['delta'] > 0 ? '+' : '' }}{{ number_format($it['delta'], 2, ',', ' ') }}</li>@endforeach</ul>
                            </details>
                        </td>
                        <td class="num">
                            <form method="POST" action="{{ route('acccheck.apply') }}" data-msg="Appliquer {{ number_format($x['fix'], 2, ',', ' ') }} sur « {{ $cur['label'] }} » ? Le solde passera de {{ number_format($cur['current'], 2, ',', ' ') }} à {{ number_format($cur['current'] + $x['fix'], 2, ',', ' ') }}. L'opération est enregistrée dans l'historique." onsubmit="return confirm(this.getAttribute('data-msg'))">
                                @csrf
                                <input type="hidden" name="type" value="{{ $type }}"><input type="hidden" name="id" value="{{ $id }}"><input type="hidden" name="expected" value="{{ number_format($x['fix'], 2, '.', '') }}">
                                <button class="btn" type="submit"><i class="fas fa-check"></i> Appliquer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
            @endif
            @if($neutral)
            <p class="sub" style="margin-top:12px"><span class="tag">{{ count($neutral) }}</span> fiche{{ count($neutral) > 1 ? 's' : '' }} concernée{{ count($neutral) > 1 ? 's' : '' }} mais <b>sans écart</b> : les comptages en trop s'annulent (par exemple un règlement et son annulation). Rien à faire.</p>
            @endif
        </div>
        @endif
    @endforeach

    @if(!$anyFix)
        <div class="ac-note ok"><i class="fas fa-check-circle"></i> Aucune correction à proposer : les comptages en trop, s'il y en a eu, s'annulent entre eux ou ont déjà été corrigés.</div>
    @endif

    <div class="ac-card">
        <h2>Comptes généraux : solde enregistré et solde reconstitué</h2>
        <p class="sub">À titre d'information. Le solde reconstitué additionne les règlements (selon les comptes de leur mode de paiement), les dépôts, retraits et transferts. Un écart peut être normal : solde saisi à la main lors d'un pointage, solde de départ, ou mode de paiement dont les comptes ont été changés depuis.</p>
        <table>
            <thead><tr><th>Compte</th><th class="num">Enregistré</th><th class="num">Reconstitué</th><th class="num">Écart</th></tr></thead>
            <tbody>
            @forelse($accounts as $a)
                @php $exp = isset($expected[$a->id]) ? $expected[$a->id] : 0; $gap = round((float) $a->balance - $exp, 2); @endphp
                <tr>
                    <td>{{ trim($a->account_number . ' ' . $a->name) }}</td>
                    <td class="num">{{ number_format((float) $a->balance, 2, ',', ' ') }}</td>
                    <td class="num">{{ number_format($exp, 2, ',', ' ') }}</td>
                    <td class="num {{ abs($gap) < 0.01 ? 'mut' : 'neg' }}">{{ abs($gap) < 0.01 ? '—' : number_format($gap, 2, ',', ' ') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="mut">Aucun compte général.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="ac-card">
        <h2>Historique des corrections appliquées</h2>
        <p class="sub">Chaque correction est enregistrée avec la personne qui l'a faite.</p>
        <table>
            <thead><tr><th>Date</th><th>Type</th><th>Fiche n°</th><th class="num">Correction</th><th class="num">Règlements</th><th>Par</th></tr></thead>
            <tbody>
            @forelse($history as $h)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($h->at)->format('d/m/Y H:i') }}</td>
                    <td>{{ $h->entity_type === 'customer' ? 'Client' : ($h->entity_type === 'supplier' ? 'Fournisseur' : 'Compte') }}</td>
                    <td>{{ $h->entity_id }}</td>
                    <td class="num">{{ $h->delta > 0 ? '+' : '' }}{{ number_format((float) $h->delta, 2, ',', ' ') }}</td>
                    <td class="num">{{ $h->n }}</td>
                    <td>{{ $h->who ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="mut">Aucune correction appliquée pour l'instant.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
