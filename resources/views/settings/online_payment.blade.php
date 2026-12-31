@extends('layouts.erp')
@section('title', 'Paiement en ligne — AZ ERP')

@section('head')
<style>
#opx{max-width:820px;margin:0 auto}
#opx h1{font-size:1.5rem;font-weight:700;margin:0 0 4px}#opx .sub{color:#6B7A99;margin:0 0 18px}
#opx .card{background:#fff;border:1px solid #E3E9F3;border-radius:16px;box-shadow:0 2px 10px rgba(30,50,90,.05);padding:20px 24px;margin-bottom:16px}
#opx .card h3{font-size:1.02rem;font-weight:700;margin:0 0 12px}
#opx label.l{display:block;font-weight:600;font-size:.88rem;margin:12px 0 4px}
#opx .hint{color:#6B7A99;font-size:.82rem;margin-top:3px}
#opx .note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.88rem}
#opx .note.ok{background:#E8F7EE;color:#146C3F}#opx .note.err{background:#FDECEC;color:#A12626}#opx .note.warn{background:#FFF4DB;color:#8A5A0B}
#opx .sw{position:relative;display:inline-block;width:54px;height:30px;flex:0 0 54px}#opx .sw input{opacity:0;width:0;height:0}
#opx .sw span{position:absolute;inset:0;background:#C9D2E3;border-radius:30px;transition:.2s;cursor:pointer}
#opx .sw span:before{content:"";position:absolute;width:24px;height:24px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.2s;box-shadow:0 1px 3px rgba(0,0,0,.25)}
#opx .sw input:checked + span{background:#1FA463}#opx .sw input:checked + span:before{transform:translateX(24px)}
#opx .row{display:flex;gap:16px;align-items:center}#opx .row .tx{flex:1}
#opx code{background:#F3F6FB;padding:2px 7px;border-radius:6px;word-break:break-all}
#opx .badge{display:inline-block;border-radius:999px;padding:2px 11px;font-size:.78rem;font-weight:700}
#opx .badge.test{background:#FFF4DB;color:#8A5A0B}#opx .badge.live{background:#DDF5EA;color:#0E7A52}
</style>
@endsection

@section('content')
<div id="opx">
  <h1><i class="fas fa-credit-card"></i> Paiement en ligne</h1>
  <p class="sub">Vos clients règlent leurs factures par carte depuis le portail (via Stripe). Vous choisissez ensuite, client par client, qui y a droit.</p>

  @if(session('success'))<div class="note ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
  @if(session('error'))<div class="note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif
  @if($errors->any())<div class="note err">{{ $errors->first() }}</div>@endif
  @if($enabled && !$modeExists)<div class="note warn">Le mode de paiement « {{ $mode }} » n'existe pas dans l'ERP (type encaissement) : le paiement en ligne reste désactivé tant que vous ne l'avez pas créé ou choisi ci-dessous.</div>@endif

  <form method="POST" action="{{ route('onlinepay.settings.save') }}">
    @csrf
    <div class="card">
      <div class="row"><div class="tx"><h3 style="margin:0">Activer le paiement en ligne</h3>
        <div class="hint">Interrupteur général. Même activé, seuls les clients autorisés dans leur fiche (onglet « Accès B2B ») voient le bouton Payer. {{ $authorized }} client(s) autorisé(s) pour l'instant.</div></div>
        <label class="sw"><input type="checkbox" name="enabled" value="1" {{ $enabled ? 'checked' : '' }}><span></span></label></div>
    </div>

    <div class="card">
      <h3>Compte Stripe @if($live !== null)<span class="badge {{ $live ? 'live' : 'test' }}">{{ $live ? 'Mode réel' : 'Mode test' }}</span>@endif</h3>
      <label class="l" for="stripe_secret">Clé secrète</label>
      <input type="password" autocomplete="new-password" class="form-control" id="stripe_secret" name="stripe_secret" placeholder="{{ $secretMask ? 'Enregistrée : ' . $secretMask . ' (laisser vide pour la conserver)' : 'sk_test_… ou sk_live_…' }}">
      <div class="hint">Stripe > Développeurs > Clés API. Elle est chiffrée avant d'être enregistrée et ne sera jamais réaffichée en entier.</div>
      <label class="l" for="webhook_secret">Secret du webhook</label>
      <input type="password" autocomplete="new-password" class="form-control" id="webhook_secret" name="webhook_secret" placeholder="{{ $webhookMask ? 'Enregistré : ' . $webhookMask . ' (laisser vide pour le conserver)' : 'whsec_…' }}">
      <div class="hint">Créez dans Stripe > Développeurs > Webhooks un point de terminaison vers <code>{{ $webhookUrl }}</code> avec les événements checkout.session.completed, .async_payment_succeeded, .expired et .async_payment_failed, puis copiez ici son « secret de signature ».</div>
      @if($secretMask || $webhookMask)<label style="margin-top:10px;font-size:.85rem"><input type="checkbox" name="clear_keys" value="1"> Effacer les clés enregistrées</label>@endif
    </div>

    <div class="card">
      <h3>Règlement dans l'ERP</h3>
      <label class="l" for="pay_mode">Mode de paiement utilisé pour les règlements</label>
      <select name="pay_mode" id="pay_mode" class="form-control" required>
        @if($mode !== '' && !in_array($mode, $modes, true))<option value="{{ $mode }}" selected>{{ $mode }} (introuvable)</option>@endif
        @foreach($modes as $m)<option value="{{ $m }}" {{ $m === $mode ? 'selected' : '' }}>{{ $m }}</option>@endforeach
      </select>
      <div class="hint">Liste des modes de type encaissement. Créez « Carte bancaire » dans l'ERP s'il n'existe pas.</div>
      <label class="l" for="min_amount">Montant minimum par paiement (€)</label>
      <input type="number" step="0.01" min="0" class="form-control" id="min_amount" name="min_amount" value="{{ number_format($minAmount, 2, '.', '') }}" style="max-width:160px">
      <div class="hint">Stripe impose au minimum 0,50 €.</div>
    </div>

    <div style="display:flex;gap:10px;justify-content:flex-end">
      <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
    </div>
  </form>

  <form method="POST" action="{{ route('onlinepay.settings.test') }}" style="margin-top:-34px">
    @csrf <button type="submit" class="btn btn-outline-secondary"><i class="fas fa-plug"></i> Tester la connexion Stripe</button>
  </form>
</div>
@endsection
