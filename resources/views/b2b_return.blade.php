@extends('layouts.erp')
@section('title', 'Retour ' . $req->number . ' — AZ ERP')

@section('head')
<style>
#rtd{max-width:1000px;margin:0 auto}
#rtd .card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:16px 18px;margin-bottom:14px}
#rtd h1{font-size:1.4rem;font-weight:700;margin:0}#rtd h2{font-size:1rem;font-weight:700;margin:0 0 10px}
#rtd dl{display:grid;grid-template-columns:170px 1fr;gap:8px 14px;margin:0}#rtd dt{color:#6B7A99;font-weight:600}#rtd dd{margin:0}
#rtd table{width:100%;border-collapse:collapse}#rtd th{background:#F3F6FB;text-align:left;padding:9px 11px;font-size:.78rem;color:#6B7A99}#rtd td{padding:9px 11px;border-top:1px solid #EDF1F8}
#rtd .r{text-align:right}
#rtd .st{display:inline-block;border-radius:999px;padding:3px 12px;font-size:.8rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#rtd .st.new{background:#FDF0D2;color:#8A5A0B}#rtd .st.accepted,#rtd .st.done{background:#DDF5EA;color:#0E7A52}#rtd .st.refused{background:#FDE6E6;color:#A12626}
#rtd .act{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px}
#rtd textarea{width:100%}
</style>
@endsection

@section('content')
@php $q = function ($n) { return rtrim(rtrim(number_format($n, 2, ',', ''), '0'), ','); }; $open = in_array($req->status, ['new', 'accepted'], true); @endphp
<div id="rtd">
  <a href="{{ route('b2b.returns') }}" style="text-decoration:none">&larr; Retours portail</a>
  @if(session('success'))<div class="alert alert-success mt-2">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert alert-danger mt-2">{{ session('error') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger mt-2">{{ $errors->first() }}</div>@endif
  <div class="d-flex align-items-center" style="gap:12px;margin:10px 0 14px"><h1>Demande de retour {{ $req->number }}</h1><span class="st {{ $req->status }}">{{ $req->status_label }}</span></div>

  <div class="card"><dl>
    <dt>Client</dt><dd>{{ optional($req->customer)->name }} <small style="color:#6B7A99">({{ optional($req->customer)->code }})</small></dd>
    <dt>Demandé par</dt><dd>{{ optional($req->user)->name }} · {{ optional($req->user)->email }}</dd>
    <dt>Date</dt><dd>{{ $req->created_at->format('d/m/Y H:i') }}</dd>
    <dt>Bon de livraison</dt><dd>@if($bl)<a href="{{ route('delivery_notes.print_single', $bl->id) }}" target="_blank">{{ $bl->numdoc }}</a> · livré le {{ $bl->delivery_date ? \Carbon\Carbon::parse($bl->delivery_date)->format('d/m/Y') : '—' }}@endif</dd>
    <dt>Motif</dt><dd>{{ $req->reason_label }}</dd>
    @if($req->comment)<dt>Message du client</dt><dd style="white-space:pre-line">{{ $req->comment }}</dd>@endif
    @if($req->vendor_message)<dt>Notre réponse</dt><dd style="white-space:pre-line">{{ $req->vendor_message }}</dd>@endif
    @if($req->erp_return_numdoc)<dt>Retour ERP</dt><dd><b>{{ $req->erp_return_numdoc }}</b></dd>@endif
  </dl></div>

  <div class="card"><h2>Pièces à retourner</h2><table>
    <thead><tr><th>Référence</th><th>Désignation</th><th class="r">Quantité demandée</th><th class="r">Livré sur le BL</th></tr></thead><tbody>
    @foreach($req->lines as $l)
      <tr><td><b>{{ $l->article_code }}</b></td><td>{{ $l->designation }}</td><td class="r"><b>{{ $q($l->qty) }}</b></td><td class="r">{{ isset($blLines[$l->delivery_note_line_id]) ? $q($blLines[$l->delivery_note_line_id]['delivered']) : '—' }}</td></tr>
    @endforeach</tbody></table></div>

  @if($req->files->count())
  <div class="card"><h2>Photos et documents du client</h2>
    <div style="display:flex;gap:8px;flex-wrap:wrap">@foreach($req->files as $f)<a class="btn btn-outline-primary btn-sm" target="_blank" rel="noopener" href="{{ route('b2b.returns.file', ['id' => $req->id, 'fileId' => $f->id]) }}">{{ $f->name }}</a>@endforeach</div></div>
  @endif

  @if($open)
  <div class="card"><h2>Traiter la demande</h2>
    <div class="act">
      @if($req->status === 'new')
      <form method="POST" action="{{ route('b2b.returns.accept', $req->id) }}">@csrf
        <label class="fw-bold">Accepter la demande</label><textarea name="message" class="form-control" rows="3" placeholder="Message au client (facultatif) : adresse de retour, délai…"></textarea>
        <input type="hidden" name="then" value="create">
        <button class="btn btn-success mt-2"><i class="fas fa-undo"></i> Remplacer et créer le retour</button>
        <div class="hint" style="color:#6B7A99;font-size:.8rem;margin-top:4px">Accepte la demande (le client est prévenu par mail) puis ouvre l'écran de retour de l'ERP pour ce bon de livraison.</div></form>
      <form method="POST" action="{{ route('b2b.returns.refuse', $req->id) }}">@csrf
        <label class="fw-bold">Refuser</label><textarea name="message" class="form-control" rows="3" required placeholder="Raison du refus (envoyée au client)"></textarea>
        <button class="btn btn-outline-danger mt-2">Refuser la demande</button></form>
      @endif
      <div>
        <label class="fw-bold">Retour reçu</label>
        <p style="color:#6B7A99;font-size:.85rem;margin:2px 0 8px">Quand la marchandise est reçue, créez le retour dans l'ERP (il remet le stock à jour), puis reliez-le ici.</p>
        @if($bl)<a class="btn btn-primary btn-sm mb-2" target="_blank" href="{{ route('delivery_notes.salesreturns.create', $bl->id) }}"><i class="fas fa-undo"></i> Créer le retour dans l'ERP</a>@endif
        <form method="POST" action="{{ route('b2b.returns.done', $req->id) }}">@csrf
          <input type="text" name="erp_return_numdoc" class="form-control" list="erpRets" autocomplete="off" placeholder="N° du retour ERP{{ count($erpReturns) ? ' (choisir dans la liste)' : '' }}" value="{{ old('erp_return_numdoc', count($erpReturns) === 1 ? $erpReturns[0] : '') }}" required>
          <datalist id="erpRets">@foreach($erpReturns as $n)<option value="{{ $n }}">@endforeach</datalist>
          <textarea name="message" class="form-control mt-2" rows="2" placeholder="Message au client (facultatif)"></textarea>
          <button class="btn btn-outline-success mt-2">Relier le retour et clôturer</button></form>
      </div>
    </div>
  </div>
  @endif
</div>
@endsection
