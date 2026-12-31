@extends('portal.layout')
@section('title', 'Demande de retour ' . $req->number)
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y à H:i') : '—'; }; $tone = ['new' => 'pending', 'accepted' => 'validated', 'done' => 'validated', 'refused' => 'refused', 'cancelled' => 'cancelled']; @endphp
<div class="page" style="max-width:980px">
  <a href="{{ route('portal.returns') }}" class="mini" style="text-decoration:none">Retour à mes retours</a>
  <div class="oh">
    <div><h1 class="ph" style="margin:6px 0 2px">Demande de retour {{ $req->number }}</h1><span class="mini">Envoyée le {{ $d($req->created_at) }}</span></div>
    <span class="os st-{{ $tone[$req->status] ?? 'pending' }}" style="font-size:.95rem;padding:7px 16px">{{ $req->status_label }}</span>
  </div>
  @if(session('status'))<div style="background:#E8F7EE;color:#146C3F;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ session('status') }}</div>@endif
  @if($errors->any())<div style="background:#FDECEC;color:#A12626;border-radius:12px;padding:11px 15px;margin-bottom:12px;font-weight:700">{{ $errors->first() }}</div>@endif

  @if($req->status === 'accepted')<div style="background:#E8F7EE;color:#146C3F;border-radius:14px;padding:13px 16px;margin-bottom:14px"><b>Demande acceptée.</b> Vous pouvez nous retourner la marchandise en indiquant {{ $req->number }} sur le colis.</div>
  @elseif($req->status === 'refused')<div style="background:#FDECEC;color:#A12626;border-radius:14px;padding:13px 16px;margin-bottom:14px"><b>Demande refusée.</b> Voir notre message ci-dessous.</div>
  @elseif($req->status === 'done')<div style="background:#E8F7EE;color:#146C3F;border-radius:14px;padding:13px 16px;margin-bottom:14px"><b>Retour enregistré</b>@if($req->erp_return_numdoc) sous la référence {{ $req->erp_return_numdoc }}@endif. L'avoir correspondant suit sur votre compte.</div>@endif

  <div class="ocard"><dl class="dl" style="margin:0">
    <dt>Bon de livraison</dt><dd>@if($bl)<a class="mono" href="{{ route('portal.account.dn', ['id' => $bl->id]) }}">{{ $bl->numdoc }}</a>@endif</dd>
    <dt>Motif</dt><dd>{{ $req->reason_label }}</dd>
    @if($req->comment)<dt>Votre message</dt><dd style="white-space:pre-line">{{ $req->comment }}</dd>@endif
    @if($req->vendor_message)<dt>Notre réponse</dt><dd style="white-space:pre-line"><b>{{ $req->vendor_message }}</b></dd>@endif
  </dl></div>

  <div class="parts" style="margin-top:14px"><table class="ot2"><thead><tr><th>Référence</th><th>Désignation</th><th class="r">Quantité à retourner</th></tr></thead><tbody>
    @foreach($req->lines as $l)<tr><td><span class="plate" style="font-size:.8rem;padding:3px 8px;cursor:text">{{ $l->article_code }}</span></td><td>{{ $l->designation }}</td><td class="r">{{ rtrim(rtrim(number_format($l->qty, 2, ',', ''), '0'), ',') }}</td></tr>@endforeach
  </tbody></table></div>

  @if($req->files->count())
  <div class="sec-h" style="margin-top:16px"><h2>Pièces jointes</h2></div>
  <div style="display:flex;gap:8px;flex-wrap:wrap">@foreach($req->files as $f)<a class="btn2" target="_blank" rel="noopener" href="{{ route('portal.return.file', ['id' => $req->id, 'fileId' => $f->id]) }}">{{ $f->name }}</a>@endforeach</div>
  @endif

  @if($req->status === 'new')
  <form method="POST" action="{{ route('portal.return.cancel', ['id' => $req->id]) }}" style="margin-top:18px" onsubmit="return confirm('Annuler cette demande de retour ?')">@csrf<button type="submit" class="btn2">Annuler ma demande</button></form>
  @endif
</div>
@endsection
