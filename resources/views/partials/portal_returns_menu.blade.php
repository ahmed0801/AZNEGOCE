{{-- Lien « Retours portail » du menu latéral (juste sous « Demandes de devis »), avec pastille des demandes à traiter. --}}
@if(\Illuminate\Support\Facades\Route::has('b2b.returns'))
@php
    $prNew = 0;
    try { if (\Illuminate\Support\Facades\Schema::hasTable('portal_return_requests')) $prNew = (int) \Illuminate\Support\Facades\DB::table('portal_return_requests')->where('status', 'new')->count(); } catch (\Throwable $e) { $prNew = 0; }
@endphp
<li class="nav-item {{ request()->routeIs('b2b.returns*') ? 'active' : '' }}">
    <a href="{{ route('b2b.returns') }}">
        <i class="fas fa-undo"></i>
        <p>Retours portail</p>
        @if($prNew > 0)<span class="badge badge-danger">{{ $prNew }}</span>@endif
    </a>
</li>
@endif
