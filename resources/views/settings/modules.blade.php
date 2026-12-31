@extends('layouts.erp')
@section('title', 'Modules — AZ ERP')

@section('head')
<style>
#modx{max-width:760px;margin:0 auto}
#modx .mx-hd{display:flex;align-items:center;gap:12px;margin-bottom:18px}
#modx .mx-hd h1{font-size:1.5rem;font-weight:700;margin:0}
#modx .mx-hd p{margin:2px 0 0;color:#6B7A99}
#modx .mx-card{background:#fff;border:1px solid #E3E9F3;border-radius:16px;box-shadow:0 2px 10px rgba(30,50,90,.05);padding:22px 24px}
#modx .mx-row{display:flex;align-items:flex-start;gap:16px}
#modx .mx-ic{width:46px;height:46px;border-radius:12px;background:#EAF2FF;color:#1A6EF0;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex:0 0 46px}
#modx .mx-tx{flex:1}
#modx .mx-tx h3{font-size:1.05rem;font-weight:700;margin:0 0 4px}
#modx .mx-tx p{margin:0 0 8px;color:#6B7A99;font-size:.88rem}
#modx .mx-tx ul{margin:0;padding-left:18px;color:#4A5875;font-size:.85rem}
#modx .sw{position:relative;display:inline-block;width:54px;height:30px;flex:0 0 54px}
#modx .sw input{opacity:0;width:0;height:0}
#modx .sw span{position:absolute;inset:0;background:#C9D2E3;border-radius:30px;transition:.2s;cursor:pointer}
#modx .sw span:before{content:"";position:absolute;width:24px;height:24px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.2s;box-shadow:0 1px 3px rgba(0,0,0,.25)}
#modx .sw input:checked + span{background:#1FA463}
#modx .sw input:checked + span:before{transform:translateX(24px)}
#modx .mx-ft{display:flex;justify-content:flex-end;margin-top:20px}
#modx .mx-note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.88rem}
#modx .mx-note.ok{background:#E8F7EE;color:#146C3F}
#modx .mx-note.err{background:#FDECEC;color:#A12626}
</style>
@endsection

@section('content')
<div id="modx">
    <div class="mx-hd">
        <div>
            <h1><i class="fas fa-puzzle-piece"></i> Modules</h1>
            <p>Activez uniquement ce que votre entreprise utilise : le reste disparaît des menus et des écrans.</p>
        </div>
    </div>

    @if(session('success'))<div class="mx-note ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
    @if(session('error'))<div class="mx-note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

    <form method="POST" action="{{ route('modules.settings.save') }}" class="mx-card">
        @csrf
        <div class="mx-row">
            <div class="mx-ic"><i class="fas fa-route"></i></div>
            <div class="mx-tx">
                <h3>Module Tournées</h3>
                <p>Planification des livraisons par chauffeur et suivi des tournées.</p>
                <ul>
                    <li>Menu « Suivi Livraisons »</li>
                    <li>Boutons « Suivi Tournée » et « + Stock Tournée » en haut des pages</li>
                    <li>Camion sur chaque ligne de commande, de BL et de facture</li>
                </ul>
            </div>
            <label class="sw" title="Activer / désactiver">
                <input type="checkbox" name="tournee_enabled" value="1" {{ $tournee ? 'checked' : '' }}>
                <span></span>
            </label>
        </div>
        <div class="mx-ft">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
        </div>
    </form>
</div>
@endsection
