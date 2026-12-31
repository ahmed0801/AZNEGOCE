{{-- Menu latéral ERP, partie « portail B2B » (à inclure dans <ul class="nav nav-secondary">, sous « Référentiel ») :
     « Commandes portail » et « Demandes de devis » restent visibles (pastilles de nouveautés), le reste est regroupé dans « Gestion portail ». --}}
<li class="nav-item">
    <a href="{{ route('b2b.orders') }}">
        <i class="fas fa-inbox"></i>
        <p>Commandes portail</p>
        <span class="badge badge-danger" id="poSideBadge" style="display:none">0</span>
    </a>
</li>
@include('partials.portal_quotes_menu')
@include('partials.portal_returns_menu')
@include('partials.portal_group_menu')
@include('partials.team_menu')
