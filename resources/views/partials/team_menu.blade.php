{{-- Lien « Espace équipe » du menu latéral, avec pastille rouge = documents non lus. Visible seulement avec l'autorisation team_space. --}}
@if(auth()->check() && \Illuminate\Support\Facades\Route::has('team.index') && \App\Services\TeamSpace::can(auth()->user()))
@php $tmUnread = \App\Services\TeamSpace::unreadCount(auth()->user()); @endphp
<li class="nav-item {{ request()->routeIs('team.*') ? 'active' : '' }}">
    <a href="{{ route('team.index') }}">
        <i class="fas fa-folder-open"></i>
        <p>Espace équipe</p>
        <span class="badge badge-danger" id="tmSideBadge" style="{{ $tmUnread > 0 ? '' : 'display:none' }}">{{ $tmUnread }}</span>
    </a>
</li>
@endif
