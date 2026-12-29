{{-- Tuiles du bouton « Raccourci » (logo + titre). $featured vient de PortalCatalogService::featuredBrands().
     Une marque avec des raccourcis (créés dans l'ERP, « Marques vedettes ») affiche une tuile par raccourci, avec ses filtres déjà réglés (data-sc, géré dans catalog.blade.php).
     Une marque sans raccourci affiche une tuile simple qui ouvre toute la marque (data-brandgo). --}}
@foreach($featured as $b)
  @php $logo = !empty($b['logo']) ? '<img src="' . e(asset($b['logo'])) . '" alt="" loading="lazy" decoding="async">' : '<i aria-hidden="true">' . e(mb_strtoupper(mb_substr($b['name'], 0, 1))) . '</i>'; @endphp
  @if(!empty($b['shortcuts']))
    @foreach($b['shortcuts'] as $sc)
      @php
        $imode = $sc['imode'] ?? 'logo';
        $tile = $logo;
        if ($imode === 'image' && !empty($sc['img'])) $tile = '<img src="' . e(asset($sc['img'])) . '" alt="" loading="lazy" decoding="async">';
        elseif ($imode === 'none') $tile = '<i aria-hidden="true">' . e(mb_strtoupper(mb_substr($sc['title'] !== '' ? $sc['title'] : $b['name'], 0, 1))) . '</i>';
      @endphp
      <button type="button" class="bt" data-sc="1" data-b="{{ $sc['brands'] ?? $b['id'] }}" data-cat="{{ $sc['cat'] }}" data-sub="{{ $sc['sub'] }}" data-ref="{{ $sc['ref'] }}" data-refm="{{ $sc['refm'] }}" data-desc="{{ $sc['desc'] }}" data-descm="{{ $sc['descm'] }}" data-top="{{ $sc['top'] }}" title="{{ $sc['title'] }}{{ $sc['label'] !== '' ? ' — ' . $sc['label'] : '' }}">
        {!! $tile !!}
        <b>{{ $sc['title'] }}</b>
        @if($sc['label'] !== '')<small>{{ $sc['label'] }}</small>@endif
      </button>
    @endforeach
  @else
    <button type="button" class="bt" data-brandgo="{{ $b['id'] }}" title="Catalogue {{ $b['name'] }}">
      {!! $logo !!}
      <b>{{ $b['name'] }}</b>
    </button>
  @endif
@endforeach
