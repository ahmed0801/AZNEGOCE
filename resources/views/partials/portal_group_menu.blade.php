{{-- Groupe repliable « Gestion portail » : Promotions, Pilotage, Marques vedettes, Message du jour. S'ouvre tout seul sur ses propres pages. --}}
@php $pgOpen = request()->routeIs('b2b.promotions*', 'b2b.pilotage*', 'b2b.brands*', 'b2b.announcements*'); @endphp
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
        </ul>
    </div>
</li>