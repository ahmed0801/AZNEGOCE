{{-- Champ « Qui peut voir ? » : à inclure dans un <form>. Envoie audience=all|users et audience_users[]. Nécessite $audUsers. --}}
<div class="tm-aud" data-aud>
    <label class="l">Qui peut voir ?</label>
    <div class="tm-kinds" role="radiogroup" aria-label="Qui peut voir">
        <label><input type="radio" name="audience" value="all" checked><span><i class="fas fa-users"></i> Tout le monde</span></label>
        <label><input type="radio" name="audience" value="users"><span><i class="fas fa-lock"></i> Certaines personnes</span></label>
    </div>
    <div class="tm-audlist" data-audlist hidden>
        @foreach($audUsers as $au)
        <label class="tm-aucb"><input type="checkbox" name="audience_users[]" value="{{ $au->id }}"> <span>{{ $au->name }}</span> <small>{{ $au->role }}</small></label>
        @endforeach
        <div class="hint">Vous et les modérateurs voient toujours cet élément. Seuls les comptes ayant accès à l'espace équipe sont listés.</div>
    </div>
</div>
