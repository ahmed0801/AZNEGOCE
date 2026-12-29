@extends('portal.layout')
@section('title', 'Familles et marques')
@section('body')
@include('portal._nav')
<div class="page" style="max-width:1280px">
  <div class="oh"><h1 class="ph">Familles et marques</h1><a class="btn2" href="{{ route('portal.catalog') }}">Retour au catalogue</a></div>

  <div style="margin:4px 0 16px;max-width:460px">
    <input type="search" id="famq" placeholder="Filtrer les familles et les marques…" autocomplete="off"
           style="width:100%;height:44px;border:1px solid var(--line);border-radius:12px;padding:0 14px;font:inherit;background:var(--surface);color:var(--ink)">
  </div>

  @if(!empty($options['categories']))
    <h2 class="sect">Familles <small>choisissez une famille ou une sous-famille</small></h2>
    <div class="fams" id="famGrid">
      @foreach($options['categories'] as $cat)
        <div class="fam" data-t="{{ mb_strtolower($cat['name'] . ' ' . implode(' ', array_column($cat['subs'] ?? [], 'name'))) }}">
          <a href="{{ route('portal.catalog', ['category' => [$cat['id']]]) }}" class="fam-h"><span class="fam-n">{{ $cat['name'] }}</span><span class="fam-c">{{ number_format($cat['n'], 0, ',', ' ') }}</span><svg class="ic sm fam-a"><use href="#i-arrow"/></svg></a>
          @if(!empty($cat['subs']))
            <div class="fam-s">@foreach($cat['subs'] as $sb)<a href="{{ route('portal.catalog', ['category' => [$cat['id']], 'sub' => [$sb['id']]]) }}">{{ $sb['name'] }} <span class="fam-m">{{ number_format($sb['n'], 0, ',', ' ') }}</span></a>@endforeach</div>
          @endif
        </div>
      @endforeach
    </div>
  @endif

  @if(!empty($options['brands']))
    <h2 class="sect" style="margin-top:28px">Marques</h2>
    <div class="brands" id="brandGrid">
      @foreach($options['brands'] as $b)
        <a class="chipb" data-t="{{ mb_strtolower($b['name']) }}" href="{{ route('portal.catalog', ['brand' => [$b['id']]]) }}" style="text-decoration:none">{{ $b['name'] }}<small>{{ $b['n'] }}</small></a>
      @endforeach
    </div>
  @endif

  <p class="mini" id="famNone" style="display:none;margin-top:14px">Aucune famille ni marque ne correspond.</p>
</div>
<script>
(function () {
  var q = document.getElementById('famq'), none = document.getElementById('famNone');
  var items = [].slice.call(document.querySelectorAll('#famGrid .fam, #brandGrid .chipb'));
  q.addEventListener('input', function () {
    var v = q.value.trim().toLowerCase(), shown = 0;
    items.forEach(function (e) { var ok = !v || (e.getAttribute('data-t') || '').indexOf(v) !== -1; e.style.display = ok ? '' : 'none'; if (ok) shown++; });
    none.style.display = shown ? 'none' : '';
  });
})();
</script>
@endsection
