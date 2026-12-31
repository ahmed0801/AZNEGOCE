@extends('layouts.erp')
@section('title', 'Retours portail — AZ ERP')

@section('head')
<style>
#rtx{max-width:1100px;margin:0 auto}
#rtx .hd{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:14px}#rtx .hd h1{font-size:1.45rem;font-weight:700;margin:0}#rtx .sp{flex:1}
#rtx .chips a{display:inline-block;margin:0 6px 6px 0;padding:6px 13px;border-radius:999px;border:1.5px solid #E3E9F3;background:#fff;color:#4A5876;font-weight:700;font-size:.84rem;text-decoration:none}
#rtx .chips a.on{background:#2563EB;border-color:#2563EB;color:#fff}
#rtx .card{background:#fff;border:1px solid #E3E9F3;border-radius:14px;overflow:hidden}
#rtx table{width:100%;border-collapse:collapse}#rtx th{background:#F3F6FB;text-align:left;padding:10px 12px;font-size:.78rem;color:#6B7A99}
#rtx td{padding:10px 12px;border-top:1px solid #EDF1F8;font-size:.9rem}#rtx tr.clk{cursor:pointer}#rtx tr.clk:hover{background:#F8FAFE}
#rtx .st{display:inline-block;border-radius:999px;padding:2px 10px;font-size:.75rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#rtx .st.new{background:#FDF0D2;color:#8A5A0B}#rtx .st.accepted,#rtx .st.done{background:#DDF5EA;color:#0E7A52}#rtx .st.refused{background:#FDE6E6;color:#A12626}
</style>
@endsection

@section('content')
@php $labels = \App\Models\PortalReturnRequest::LABELS; $todo = (int) ($counts['new'] ?? 0) + (int) ($counts['accepted'] ?? 0); @endphp
<div id="rtx">
  @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
  @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
  <div class="hd"><h1><i class="fas fa-undo"></i> Retours portail</h1><div class="sp"></div>
    <form method="GET" class="d-flex" style="gap:8px"><input type="hidden" name="status" value="{{ $status }}"><input type="text" name="q" value="{{ $search }}" class="form-control" placeholder="N° demande, client, BL…" style="min-width:240px"><button class="btn btn-primary">Rechercher</button></form></div>
  <div class="chips">
    <a class="{{ $status === 'todo' ? 'on' : '' }}" href="{{ route('b2b.returns') }}">À traiter ({{ $todo }})</a>
    @foreach($labels as $k => $l)<a class="{{ $status === $k ? 'on' : '' }}" href="{{ route('b2b.returns', ['status' => $k]) }}">{{ $l }} ({{ (int) ($counts[$k] ?? 0) }})</a>@endforeach
  </div>
  <div class="card"><table>
    <thead><tr><th>Demande</th><th>Date</th><th>Client</th><th>Bon de livraison</th><th>Motif</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse($rows as $q)
      <tr class="clk" onclick="location.href='{{ route('b2b.returns.show', $q->id) }}'"><td><b>{{ $q->number }}</b></td><td>{{ $q->created_at->format('d/m/Y H:i') }}</td>
        <td>{{ optional($q->customer)->name }}<br><small style="color:#6B7A99">{{ optional($q->customer)->code }}</small></td><td>{{ optional($q->deliveryNote)->numdoc }}</td><td>{{ $q->reason_label }}</td><td><span class="st {{ $q->status }}">{{ $q->status_label }}</span></td></tr>
    @empty
      <tr><td colspan="6" style="text-align:center;color:#6B7A99;padding:30px">Aucune demande.</td></tr>
    @endforelse
    </tbody></table></div>
  <div style="margin-top:14px">{{ $rows->links() }}</div>
</div>
@endsection
