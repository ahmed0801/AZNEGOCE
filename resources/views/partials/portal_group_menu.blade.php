{{-- Groupe repliable « Gestion portail » : Promotions, Pilotage, Marques vedettes, Message du jour. S'ouvre tout seul sur ses propres pages. --}}
@php $pgOpen = request()->routeIs('b2b.promotions*', 'b2b.pilotage*', 'b2b.brands*', 'b2b.announcements*', 'b2b.returns*', 'b2b.payments*'); @endphp
<li class="nav-item {{ $pgOpen ? 'active submenu' : '' }}">
    <a data-bs-toggle="collapse" href="#portailGestion" aria-expanded="{{ $pgOpen ? 'true' : 'false' }}">
        <i class="fas fa-store"></i><p>Gestion portail</p><span class="caret"></span>
    </a>
    <div class="collapse {{ $pgOpen ? 'show' : '' }}" id="portailGestion">
        <ul class="nav nav-collapse">
            @include('partials.portal_promotions_menu')
            @include('partials.portal_pilotage_menu')
            @include('partials.portal_brands_menu')
            @include('partials.portal_announcements_menu')
            @if(\Illuminate\Support\Facades\Route::has('b2b.returns'))
            <li class="{{ request()->routeIs('b2b.returns*') ? 'active' : '' }}"><a href="{{ route('b2b.returns') }}"><span class="sub-item">Retours portail</span></a></li>
            @endif
            @if(\Illuminate\Support\Facades\Route::has('b2b.payments'))
            <li class="{{ request()->routeIs('b2b.payments*') ? 'active' : '' }}"><a href="{{ route('b2b.payments') }}"><span class="sub-item">Paiements portail</span></a></li>
            @endif
        </ul>
    </div>
</li>