{{-- Contenu de la fenêtre « Détail du stock » d'un article, chargé à l'ouverture (ArticlesController::stockModal). --}}
@php $tvaRate = is_numeric(optional($item->tvaGroup)->rate) ? (float) $item->tvaGroup->rate : 20.0; @endphp
<div class="azs-h"><i class="fas fa-warehouse"></i> Quantité actuelle par magasin</div>
<div class="azs-tw">
<table class="azs-t">
  <thead><tr><th>Magasin</th><th class="r">Quantité</th><th>Dernière mise à jour</th></tr></thead>
  <tbody>
    @forelse ($item->stocks as $stock)
      <tr>
        <td>{{ $stock->store->name ?? '-' }}</td>
        <td class="r"><b class="{{ $stock->quantity > 0 ? 'azs-pos' : ($stock->quantity < 0 ? 'azs-neg' : 'azs-nul') }}">{{ rtrim(rtrim(number_format((float) $stock->quantity, 3, ',', ' '), '0'), ',') }}</b></td>
        <td>{{ optional($stock->updated_at)->format('d/m/Y H:i') ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="3" class="azs-e">Aucun stock enregistré pour cet article.</td></tr>
    @endforelse
  </tbody>
</table>
</div>

<div class="azs-h" style="margin-top:18px"><i class="fas fa-exchange-alt"></i> Derniers mouvements de stock <small>(20 plus récents)</small></div>
<div class="azs-tw">
<table class="azs-t">
  <thead>
    <tr><th>Type / date</th><th class="r">Qté</th><th>Magasin</th><th class="r">PU HT net</th><th class="r">PU TTC net</th><th>Source</th><th>Référence</th><th>Note</th></tr>
  </thead>
  <tbody>
    @forelse ($movements as $m)
      @php $hasCost = is_numeric($m->cost_price) && $m->cost_price > 0; @endphp
      <tr>
        <td><span class="azs-b {{ $m->quantity >= 0 ? 'in' : 'out' }}">{{ ucfirst($m->type) }}</span><small>{{ optional($m->created_at)->format('d/m/Y H:i') }}</small></td>
        <td class="r"><b class="{{ $m->quantity >= 0 ? 'azs-pos' : 'azs-neg' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ rtrim(rtrim(number_format((float) $m->quantity, 3, ',', ' '), '0'), ',') }}</b></td>
        <td>{{ $m->store->name ?? '-' }}</td>
        <td class="r">{{ $hasCost ? number_format($m->cost_price, 2, ',', ' ') . ' €' : '-' }}</td>
        <td class="r">@if($hasCost)<b>{{ number_format($m->cost_price * (1 + $tvaRate / 100), 2, ',', ' ') }} €</b><small>TVA {{ $tvaRate + 0 }} %</small>@else - @endif</td>
        <td>{{ $m->supplier_name ?? '-' }}</td>
        <td>{{ $m->reference ?? '-' }}</td>
        <td>{{ $m->note ?? '-' }}</td>
      </tr>
    @empty
      <tr><td colspan="8" class="azs-e">Aucun mouvement enregistré.</td></tr>
    @endforelse
  </tbody>
</table>
</div>
