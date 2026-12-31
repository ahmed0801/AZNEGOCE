@extends('layouts.erp')
@section('title', 'Paiements portail — AZ ERP')

@section('head')
<style>
#ppx{max-width:1100px;margin:0 auto}
#ppx .hd{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px}
#ppx .hd h1{font-size:1.45rem;font-weight:700;margin:0}
#ppx .chips a{display:inline-block;margin:0 6px 6px 0;padding:6px 13px;border-radius:999px;border:1.5px solid #E3E9F3;background:#fff;color:#4A5876;font-weight:700;font-size:.84rem;text-decoration:none}
#ppx .chips a.on{background:#2563EB;border-color:#2563EB;color:#fff}
#ppx .card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;overflow:hidden}
#ppx table{width:100%;border-collapse:collapse}#ppx th{background:#F3F6FB;text-align:left;padding:10px 12px;font-size:.78rem;color:#6B7A99}
#ppx td{padding:10px 12px;border-top:1px solid #EDF1F8;vertical-align:top;font-size:.9rem}
#ppx .r{text-align:right}
#ppx .st{display:inline-block;border-radius:999px;padding:2px 10px;font-size:.75rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#ppx .st.paid{background:#DDF5EA;color:#0E7A52}#ppx .st.paid_review{background:#FDF0D2;color:#8A5A0B}#ppx .st.failed,#ppx .st.expired{background:#FDE6E6;color:#A12626}
#ppx .nt{margin-top:4px;color:#8A5A0B;font-size:.8rem;white-space:pre-line}
</style>
@endsection

@section('content')
@php $labels = \App\Models\PortalPayment::LABELS; @endphp
<div id="ppx">
  <div class="hd"><h1><i class="fas fa-credit-card"></i> Paiements en ligne du portail</h1></div>
  <div class="chips">
    <a class="{{ $status === '' ? 'on' : '' }}" href="{{ route('b2b.payments') }}">Tous</a>
    @foreach($labels as $k => $l)<a class="{{ $status === $k ? 'on' : '' }}" href="{{ route('b2b.payments', ['status' => $k]) }}">{{ $l }} ({{ (int) ($counts[$k] ?? 0) }})</a>@endforeach
  </div>
  <div class="card"><table>
    <thead><tr><th>Date</th><th>Client</th><th>Factures</th><th class="r">Montant</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse($rows as $p)
      <tr><td>{{ $p->created_at->format('d/m/Y H:i') }}</td><td>{{ optional($p->customer)->name }}<br><small style="color:#6B7A99">{{ optional($p->customer)->code }}</small></td>
        <td>{{ $p->numdocs }}</td><td class="r"><b>{{ number_format($p->amount, 2, ',', ' ') }} €</b></td>
        <td><span class="st {{ $p->status }}">{{ $p->status_label }}</span>@if($p->payment_intent)<br><small style="color:#6B7A99">{{ $p->payment_intent }}</small>@endif @if($p->note)<div class="nt">{{ $p->note }}</div>@endif</td></tr>
    @empty
      <tr><td colspan="5" style="text-align:center;color:#6B7A99;padding:30px">Aucun paiement en ligne pour le moment.</td></tr>
    @endforelse
    </tbody></table></div>
  <div style="margin-top:14px">{{ $rows->links() }}</div>
  <p style="margin-top:12px;color:#6B7A99;font-size:.85rem">Chaque paiement reçu crée automatiquement un règlement sur la facture (mode « {{ \App\Services\PortalPayConfig::mode() }} »). « Payé · à vérifier » signale un trop-perçu ou un écart de montant : traiter dans Stripe et dans l'ERP.</p>
</div>
@endsection
