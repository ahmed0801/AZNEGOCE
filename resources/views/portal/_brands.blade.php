{{-- Tuiles « marques vedettes » (logo + nom). $featured vient de PortalCatalogService::featuredBrands(). Un clic ouvre la fenêtre du raccourci (filtres de la marque) (data-brandgo, géré dans catalog.blade.php). --}}
@foreach($featured as $b)
  <button type="button" class="bt" data-brandgo="{{ $b['id'] }}" title="Raccourci {{ $b['title'] ?? $b['name'] }}">
    @if(!empty($b['logo']))<img src="{{ asset($b['logo']) }}" alt="" loading="lazy" decoding="async">@else<i aria-hidden="true">{{ mb_strtoupper(mb_substr($b['name'], 0, 1)) }}</i>@endif
    <b>{{ $b['title'] ?? $b['name'] }}</b>
  </button>
@endforeach
