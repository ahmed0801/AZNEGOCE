@extends('portal.layout')
@section('title', 'Demande de retour')
@section('body')
@include('portal._nav')
@php $d = function ($x) { return $x ? \Carbon\Carbon::parse($x)->format('d/m/Y') : '—'; }; $q = function ($n) { return rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.'); }; @endphp
<style>
.rn label.l{display:block;font-weight:700;font-size:.88rem;margin:14px 0 5px}
.rn select,.rn textarea,.rn input[type=file]{width:100%;padding:10px 12px;border:1.5px solid #D5DDEB;border-radius:10px;font-size:.95rem;font-family:inherit;background:#fff}
.rn input.qi{width:88px;padding:7px 9px;border:1.5px solid #D5DDEB;border-radius:9px;text-align:right;font-size:.95rem}
.rn .na{color:#8A94AA;font-size:.82rem}
</style>
<div class="page rn" style="max-width:980px">
  <a href="{{ route('portal.account.dn', ['id' => $bl->id]) }}" class="mini" style="text-decoration:none">Retour au bon de livraison</a>
  <h1 class="ph" style="margin:6px 0 2px">Demande de retour</h1>
  <span class="mini">Bon de livraison {{ $bl->numdoc }} · livré le {{ $d($bl->delivery_date) }}</span>
  @if($errors->any())<div style="background:#FDECEC;color:#A12626;border-radius:12px;padding:11px 15px;margin:12px 0;font-weight:700">{{ $errors->first() }}</div>@endif

  @if($invoiced)
    <div class="empty" style="margin-top:14px"><b>Bon de livraison déjà facturé</b>Le retour d'une marchandise déjà facturée se traite directement avec nous{{ $s->phone ? ' : ' . $s->phone : '' }}. Nous créerons l'avoir correspondant.</div>
  @elseif(!$inTime)
    <div class="empty" style="margin-top:14px"><b>Délai dépassé</b>Les retours se demandent dans les {{ $days }} jours après la livraison (jusqu'au {{ $deadline ? $deadline->format('d/m/Y') : '—' }}). Contactez-nous{{ $s->phone ? ' au ' . $s->phone : '' }} pour étudier votre cas.</div>
  @elseif(!$canReturn)
    <div class="empty" style="margin-top:14px"><b>Rien à retourner</b>Toutes les quantités de ce bon sont déjà retournées ou en cours de demande.</div>
  @else
  <form method="POST" action="{{ route('portal.return.store') }}" enctype="multipart/form-data" onsubmit="var b=this.querySelector('button[type=submit]');b.disabled=true;b.textContent='Envoi…'">
    @csrf
    <input type="hidden" name="delivery_note_id" value="{{ $bl->id }}">
    <div class="parts" style="margin-top:14px"><table class="ot2"><thead><tr><th>Référence</th><th>Désignation</th><th class="r">Livré</th><th class="r">Quantité à retourner</th></tr></thead><tbody>
      @foreach($lines as $x)
        <tr><td><span class="plate" style="font-size:.8rem;padding:3px 8px;cursor:text">{{ $x['code'] }}</span></td><td>{{ $x['name'] }}</td><td class="r">{{ $q($x['delivered']) }}</td>
          <td class="r">@if($x['max'] > 0)<input class="qi" type="number" name="qty[{{ $x['line']->id }}]" min="0" max="{{ $q($x['max']) }}" step="any" value="{{ old('qty.' . $x['line']->id) }}" placeholder="0" aria-label="Quantité à retourner {{ $x['code'] }}"><small class="mini" style="display:block">max {{ $q($x['max']) }}</small>@else<span class="na">déjà retourné / demandé</span>@endif</td></tr>
      @endforeach</tbody></table></div>

    <label class="l" for="reason">Motif du retour</label>
    <select name="reason" id="reason" required><option value="">Choisir…</option>@foreach($reasons as $k => $lab)<option value="{{ $k }}" {{ old('reason') === $k ? 'selected' : '' }}>{{ $lab }}</option>@endforeach</select>
    <label class="l" for="comment">Message (précisez le problème)</label>
    <textarea name="comment" id="comment" rows="4" maxlength="2000" placeholder="Ex. : la pièce ne se monte pas sur mon véhicule, le joint est fendu…">{{ old('comment') }}</textarea>
    <label class="l" for="files">Photos ou document (facultatif, {{ $maxFiles }} fichiers maximum)</label>
    <input type="file" name="files[]" id="files" accept="image/jpeg,image/png,image/webp,application/pdf" multiple>
    <div style="display:flex;gap:10px;margin-top:18px;flex-wrap:wrap"><button type="submit" class="btn2 pri">Envoyer la demande</button><a class="btn2" href="{{ route('portal.account.dn', ['id' => $bl->id]) }}">Annuler</a></div>
    <p class="mini" style="margin-top:10px">Votre demande est examinée par notre équipe. Ne renvoyez la marchandise qu'après notre accord.</p>
  </form>
  @endif
</div>
@endsection
