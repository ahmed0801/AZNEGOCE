@extends('layouts.erp')
@section('title', 'Utilisateurs & autorisations — AZ ERP')

@section('head')
<style>
#umx,#um-box{--ink:#1E2D4A;--mut:#6B7A99;--line:#E3E9F3;--bg:#F3F6FB;--bl:#2563EB;--navy:#16233E;--ok:#0E9F6E;--warn:#B7791F;--bad:#C53030;color:var(--ink);font-family:inherit}
#umx *{box-sizing:border-box}
#umx .um-hd{display:flex;align-items:center;gap:14px;flex-wrap:wrap;padding:16px 22px;background:linear-gradient(120deg,#16233E 0%,#1E3A6B 65%,#2563EB 140%);color:#fff;border-radius:14px 14px 0 0}
#umx .um-hd h1{margin:0;font-size:1.2rem;font-weight:800;color:#fff}#umx .um-hd p{margin:2px 0 0;font-size:.8rem;opacity:.8;color:#fff}#umx .um-hd .sp{flex:1}
#umx .um-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:700;font-size:.85rem;cursor:pointer;background:var(--bl);color:#fff;display:inline-flex;align-items:center;gap:7px;line-height:1.2;text-decoration:none}
#um-box .um-btn{border:0;border-radius:10px;padding:9px 16px;font-weight:700;font-size:.85rem;cursor:pointer;background:var(--bl);color:#fff;display:inline-flex;align-items:center;gap:7px;line-height:1.2;text-decoration:none}
#umx .um-btn:hover{filter:brightness(1.08);color:#fff}
#um-box .um-btn:hover{filter:brightness(1.08);color:#fff}
#umx .um-btn.white{background:#fff;color:var(--bl)}#umx .um-btn.white:hover{color:var(--bl)}
#um-box .um-btn.white{background:#fff;color:var(--bl)}#um-box .um-btn.white:hover{color:var(--bl)}
#umx .um-btn.ghost{background:#fff;color:var(--bl);border:1.5px solid #BFD3FF}#umx .um-btn.ghost:hover{background:#F3F7FF;color:var(--bl)}
#um-box .um-btn.ghost{background:#fff;color:var(--bl);border:1.5px solid #BFD3FF}#um-box .um-btn.ghost:hover{background:#F3F7FF;color:var(--bl)}
#umx .um-btn.bad{background:var(--bad)}#umx .um-btn.sm{padding:6px 11px;font-size:.78rem;border-radius:8px}
#um-box .um-btn.bad{background:var(--bad)}#um-box .um-btn.sm{padding:6px 11px;font-size:.78rem;border-radius:8px}
#umx .um-btn[disabled]{opacity:.45;cursor:not-allowed;filter:none}
#um-box .um-btn[disabled]{opacity:.45;cursor:not-allowed;filter:none}
#umx .um-body{background:var(--bg);padding:16px 22px 22px;border-radius:0 0 14px 14px;border:1px solid var(--line);border-top:0}
#umx .um-note{display:flex;gap:10px;align-items:flex-start;padding:11px 14px;border-radius:12px;font-size:.84rem;margin-bottom:12px;line-height:1.4}
#umx .um-note i{margin-top:2px}
#umx .um-note.ok{background:#E8F8F1;border:1px solid #BFE9D6;color:#0B6B49}#umx .um-note.err{background:#FEECEC;border:1px solid #F7C4C4;color:#9B2323}
#umx .um-note.audit{background:#FFF6E3;border:1px solid #F3DDA6;color:#7A5410}#umx .um-note.on{background:#EAF1FF;border:1px solid #C9DBFF;color:#1B4DB5}
#umx .um-note code{background:rgba(0,0,0,.07);padding:1px 5px;border-radius:5px;font-size:.78rem}
#umx .um-tools{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:12px}
#umx .um-search{position:relative;flex:1;min-width:220px;max-width:380px}
#umx .um-search i{position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#8794AE;font-size:.85rem}
#umx .um-search input{width:100%;padding:9px 12px 9px 34px;border:1.5px solid var(--line);border-radius:10px;font-size:.88rem;background:#fff;color:var(--ink)}
#umx .um-search input:focus{outline:0;border-color:#8FB1FF;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#umx .um-pills{display:flex;gap:6px;flex-wrap:wrap}
#umx .um-pill{border:1.5px solid var(--line);background:#fff;color:#4A5876;border-radius:999px;padding:6px 13px;font-size:.8rem;font-weight:700;cursor:pointer;display:inline-flex;gap:6px;align-items:center}
#umx .um-pill b{background:#EEF2F9;border-radius:999px;padding:0 7px;font-size:.72rem;color:#4A5876}
#umx .um-pill:hover{border-color:#BFD3FF}#umx .um-pill.on{background:var(--bl);border-color:var(--bl);color:#fff}#umx .um-pill.on b{background:rgba(255,255,255,.25);color:#fff}
#umx .um-list{display:flex;flex-direction:column;gap:10px}
#umx .um-card{background:#fff;border:1px solid var(--line);border-radius:14px;box-shadow:0 1px 3px rgba(22,35,62,.05);border-left:5px solid #B8C2D6}
#umx .um-card.r-master{border-left-color:#1E2D4A}#umx .um-card.r-admin{border-left-color:#2563EB}#umx .um-card.r-vendeur{border-left-color:#0E9F6E}
#umx .um-card.r-comptable{border-left-color:#D69E2E}#umx .um-card.r-preparateur{border-left-color:#7C5CE0}#umx .um-card.r-livreur{border-left-color:#8794AE}
#umx .um-row{display:grid;grid-template-columns:minmax(220px,1.3fr) minmax(160px,1fr) auto;gap:16px;align-items:center;padding:14px 16px}
@media(max-width:900px){#umx .um-row{grid-template-columns:1fr}}
#umx .um-who{display:flex;gap:12px;align-items:center;min-width:0}
#umx .um-av{width:42px;height:42px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;color:#fff;background:#8794AE;flex:0 0 42px}
#umx .um-av.r-master{background:#1E2D4A}#umx .um-av.r-admin{background:#2563EB}#umx .um-av.r-vendeur{background:#0E9F6E}#umx .um-av.r-comptable{background:#D69E2E}#umx .um-av.r-preparateur{background:#7C5CE0}
#umx .um-nm{font-weight:800;font-size:.98rem;line-height:1.2;overflow:hidden;text-overflow:ellipsis}
#umx .um-em{font-size:.8rem;color:var(--mut);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#umx .um-chips{display:flex;gap:6px;flex-wrap:wrap;margin-top:5px}
#umx .um-chip{display:inline-flex;align-items:center;gap:5px;border-radius:999px;padding:2px 10px;font-size:.72rem;font-weight:700;background:#EEF2F9;color:#4A5876}
#umx .um-chip.dark{background:#1E2D4A;color:#fff}#umx .um-chip.blue{background:#E4EDFF;color:#1B4DB5}#umx .um-chip.green{background:#DDF5EA;color:#0B6B49}
#umx .um-chip.amber{background:#FDF0D2;color:#8A5A0B}#umx .um-chip.purple{background:#ECE6FD;color:#5B3BC0}#umx .um-chip.gray{background:#EEF2F9;color:#4A5876}
#umx .um-chip.me{background:#FFF6E3;color:#8A5A0B}
#umx .um-sum{min-width:0}#umx .um-sum .t{font-size:.78rem;color:var(--mut);margin-bottom:5px;display:flex;justify-content:space-between;gap:8px}
#umx .um-sum .t b{color:var(--ink)}
#umx .um-bar{height:8px;border-radius:99px;background:#E6ECF5;overflow:hidden}#umx .um-bar i{display:block;height:100%;border-radius:99px;background:var(--bl)}
#umx .um-bar.full i{background:var(--ok)}#umx .um-bar.zero i{background:#C9D2E3}
#umx .um-act{display:flex;gap:6px;align-items:center;justify-content:flex-end;flex-wrap:wrap}
#umx .um-det{display:none;border-top:1px solid var(--line);background:#FAFBFE;padding:14px 18px;border-radius:0 0 14px 14px}
#umx .um-card.open .um-det{display:block}
#umx .um-dg{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px}
#umx .um-dg h5{margin:0 0 6px;font-size:.78rem;color:var(--mut);font-weight:800;text-transform:none}
#umx .um-dg div div{font-size:.82rem;padding:2px 0;display:flex;gap:7px;align-items:center}
#umx .um-dg .y{color:#0B6B49}#umx .um-dg .n{color:#A3AEC4}
#umx .um-dg .y i{color:var(--ok)}#umx .um-dg .n i{color:#C9D2E3}
#umx .um-empty{text-align:center;padding:36px 12px;color:var(--mut);background:#fff;border:1px dashed var(--line);border-radius:14px;display:none}
/* fenêtre */
#um-ov{position:fixed;inset:0;background:rgba(15,23,42,.55);display:none;align-items:flex-start;justify-content:center;z-index:2000;overflow:auto;padding:28px 12px}
#um-ov.on{display:flex}
#um-box{background:#fff;border-radius:16px;width:100%;max-width:980px;box-shadow:0 24px 60px rgba(15,23,42,.35);color:#1E2D4A}
#um-box .mh{display:flex;align-items:center;gap:10px;padding:16px 20px;border-bottom:1px solid #E3E9F3}
#um-box .mh h3{margin:0;font-size:1.05rem;font-weight:800;flex:1}
#um-box .x{border:0;background:#EEF2F9;border-radius:8px;width:34px;height:34px;cursor:pointer;font-size:1rem;color:#4A5876}
#um-box .mb{display:grid;grid-template-columns:minmax(260px,330px) 1fr;gap:0}
@media(max-width:820px){#um-box .mb{grid-template-columns:1fr}}
#um-box .id{padding:18px 20px;border-right:1px solid #E3E9F3;background:#FAFBFE;border-radius:0 0 0 16px}
@media(max-width:820px){#um-box .id{border-right:0;border-bottom:1px solid #E3E9F3}}
#um-box .pm{padding:18px 20px;min-width:0}
#um-box label{text-transform:none!important;letter-spacing:0!important;white-space:normal!important;font-weight:700}
#um-box label.f{display:block;font-size:12.5px!important;font-weight:700;color:#4A5876!important;margin:0 0 4px}
#um-box .fld{margin-bottom:13px}
#um-box input[type=text],#um-box input[type=email],#um-box input[type=password],#um-box select{width:100%;padding:9px 11px;border:1.5px solid #D5DDEB;border-radius:10px;font-size:.9rem;background:#fff;color:#1E2D4A;height:auto}
#um-box input:focus,#um-box select:focus{outline:0;border-color:#8FB1FF;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
#um-box .pw{position:relative}#um-box .pw input{padding-right:78px}
#um-box .pw .b{position:absolute;right:5px;top:50%;transform:translateY(-50%);display:flex;gap:2px}
#um-box .pw button{border:0;background:#EEF2F9;border-radius:7px;width:32px;height:30px;cursor:pointer;color:#4A5876}
#um-box .hint{font-size:.74rem;color:#6B7A99;margin-top:4px;line-height:1.35}
#um-box .sw{color:#1E2D4A!important;display:flex;gap:10px;align-items:flex-start;cursor:pointer;margin:0}
#um-box .sw input{margin-top:3px;width:17px;height:17px;flex:0 0 17px}
#um-box .sw b{font-size:.85rem;display:block}#um-box .sw span{font-size:.74rem;color:#6B7A99}
#um-box .ph{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:12px}
#um-box .ph h4{margin:0;font-size:.98rem;font-weight:800;flex:1;min-width:140px}
#um-box .cnt{font-size:.78rem;font-weight:700;background:#EAF1FF;color:#1B4DB5;border-radius:999px;padding:3px 11px}
#um-box .gr{border:1px solid #E3E9F3;border-radius:12px;margin-bottom:10px;overflow:hidden}
#um-box .gh{display:flex;align-items:center;gap:9px;padding:9px 13px;background:#F5F8FD;font-weight:800;font-size:.86rem}
#um-box .gh i{color:#2563EB;width:18px;text-align:center}#um-box .gh .sp{flex:1}
#um-box .gh label{margin:0;font-size:12px!important;font-weight:700;color:#4A5876!important;display:flex;gap:5px;align-items:center;cursor:pointer}
#um-box .pr{color:#1E2D4A!important;font-size:13px!important;display:flex;gap:10px;align-items:flex-start;padding:9px 13px;border-top:1px solid #EEF2F9;cursor:pointer;margin:0}
#um-box .pr:hover{background:#FAFCFF}
#um-box .pr input{margin-top:3px;width:17px;height:17px;flex:0 0 17px}
#um-box .pr span,#um-box .sw span{font-weight:400!important}
#um-box .pr b{font-size:.86rem;display:block;font-weight:700}#um-box .pr span{font-size:.75rem;color:#6B7A99;line-height:1.3}
#um-box .lock{display:none;background:#EAF1FF;border:1px solid #C9DBFF;color:#1B4DB5;border-radius:12px;padding:12px 14px;font-size:.85rem;margin-bottom:12px}
#um-box .errs{display:none;background:#FEECEC;border:1px solid #F7C4C4;color:#9B2323;border-radius:12px;padding:10px 14px;font-size:.84rem;margin:14px 20px 0}
#um-box .errs ul{margin:0;padding-left:18px}
#um-box .mf{display:flex;gap:10px;justify-content:flex-end;padding:14px 20px;border-top:1px solid #E3E9F3;background:#FAFBFE;border-radius:0 0 16px 16px}
#um-box.ro .pm .gr{opacity:.6}
</style>
@endsection

@section('content')
@php
    $nUsers = $users->count();
    $roleCount = $users->groupBy('role')->map->count();
@endphp
<div id="umx">
    <div class="um-hd">
        <div>
            <h1><i class="fas fa-user-shield"></i> Utilisateurs & autorisations</h1>
            <p>{{ $nUsers }} compte{{ $nUsers > 1 ? 's' : '' }} · le rôle donne le profil de départ, les autorisations décident de ce que chacun peut faire.</p>
        </div>
        <div class="sp"></div>
        <button type="button" class="um-btn white" id="um-new"><i class="fas fa-user-plus"></i> Nouvel utilisateur</button>
    </div>

    <div class="um-body">
        @if(session('success'))<div class="um-note ok"><i class="fas fa-check-circle"></i><div>{{ session('success') }}</div></div>@endif
        @if(session('error'))<div class="um-note err"><i class="fas fa-exclamation-circle"></i><div>{{ session('error') }}</div></div>@endif

        @if($enforce)
            <div class="um-note on"><i class="fas fa-shield-alt"></i><div><b>Autorisations appliquées.</b> Les actions protégées (suppressions, règlements, stock, paramètres…) sont refusées aux utilisateurs qui n'ont pas la case cochée. Le rôle <b>Master</b> a toujours tous les droits.</div></div>
        @else
            <div class="um-note audit"><i class="fas fa-info-circle"></i><div><b>Mode audit.</b> Les autorisations ne bloquent encore personne : les actions refusées sont seulement notées dans <code>storage/logs/laravel.log</code> (ligne <code>[permission]</code>). Quand les cases sont à jour, mettez <code>PERMISSIONS_ENFORCE=true</code> dans le fichier <code>.env</code> pour les appliquer. Astuce : <code>php artisan permissions:apply-presets --dry-run</code> montre ce qui serait ajouté à chaque compte.</div></div>
        @endif

        <div class="um-tools">
            <div class="um-search"><i class="fas fa-search"></i><input type="text" id="um-q" placeholder="Rechercher un nom, un email, un code vendeur…" autocomplete="off"></div>
            <div class="um-pills" id="um-pills">
                <button type="button" class="um-pill on" data-role="">Tous <b>{{ $nUsers }}</b></button>
                @foreach($roles as $rk => $rv)
                    @if(($roleCount[$rk] ?? 0) > 0)<button type="button" class="um-pill" data-role="{{ $rk }}">{{ $rv['label'] }} <b>{{ $roleCount[$rk] }}</b></button>@endif
                @endforeach
            </div>
        </div>

        <div class="um-list" id="um-list">
            @foreach($users as $u)
                @php
                    $rv = $roles[$u->role] ?? ['label' => ucfirst((string) $u->role), 'color' => 'gray'];
                    $have = $u->permissions->pluck('id')->all();
                    $isMaster = $u->role === 'master';
                    $n = count($have); $pct = $totalPerms > 0 ? round($n / $totalPerms * 100) : 0;
                    $canTouch = !($isMaster && $meRole !== 'master');
                    $initials = mb_strtoupper(mb_substr(trim((string) $u->name), 0, 2));
                @endphp
                <div class="um-card r-{{ $u->role }}" data-role="{{ $u->role }}" data-q="{{ mb_strtolower($u->name . ' ' . $u->email . ' ' . $u->codevendeur) }}">
                    <div class="um-row">
                        <div class="um-who">
                            <div class="um-av r-{{ $u->role }}">{{ $initials }}</div>
                            <div style="min-width:0">
                                <div class="um-nm">{{ $u->name }}</div>
                                <div class="um-em">{{ $u->email }}</div>
                                <div class="um-chips">
                                    <span class="um-chip {{ $rv['color'] }}">{{ $rv['label'] }}</span>
                                    @if($u->codevendeur)<span class="um-chip"><i class="fas fa-hashtag"></i> {{ $u->codevendeur }}</span>@endif
                                    @if($u->allow_multi_session)<span class="um-chip" title="Peut rester connecté sur plusieurs appareils"><i class="fas fa-desktop"></i> Multi-appareils</span>@endif
                                    @if($u->id === $meId)<span class="um-chip me">Vous</span>@endif
                                </div>
                            </div>
                        </div>
                        <div class="um-sum">
                            @if($isMaster)
                                <div class="t"><b>Accès total</b><span>toutes les autorisations</span></div>
                                <div class="um-bar full"><i style="width:100%"></i></div>
                            @else
                                <div class="t"><b>{{ $n }} / {{ $totalPerms }} autorisations</b><span>{{ $pct }} %</span></div>
                                <div class="um-bar {{ $n == 0 ? 'zero' : ($n >= $totalPerms ? 'full' : '') }}"><i style="width:{{ $pct }}%"></i></div>
                            @endif
                        </div>
                        <div class="um-act">
                            <button type="button" class="um-btn ghost sm" data-um-det><i class="fas fa-eye"></i> Détails</button>
                            @if($canTouch)
                                <button type="button" class="um-btn sm" data-um-edit="{{ $u->id }}"><i class="fas fa-edit"></i> Modifier</button>
                                @if($u->id !== $meId)
                                    <button type="button" class="um-btn ghost sm" style="color:#C53030;border-color:#F3C4C4" title="Supprimer ce compte"
                                        data-azv-post="{{ route('users.destroy', $u->id) }}" data-method="DELETE" data-title="Supprimer {{ $u->name }} ?"
                                        data-text="Le compte sera supprimé définitivement. Les documents déjà créés ne sont pas touchés." data-btn="Supprimer" data-tone="red" data-icon="fa-trash"><i class="fas fa-trash"></i></button>
                                @endif
                            @else
                                <span class="um-chip" title="Seul un master peut modifier un compte master"><i class="fas fa-lock"></i> Réservé master</span>
                            @endif
                        </div>
                    </div>
                    <div class="um-det">
                        @if($isMaster)
                            <div style="font-size:.85rem;color:#4A5876">Le rôle Master a automatiquement toutes les autorisations, y compris celles ajoutées plus tard.</div>
                        @else
                            <div class="um-dg">
                                @foreach($groups as $g)
                                    <div>
                                        <h5><i class="fas {{ $g['icon'] }}"></i> {{ $g['title'] }}</h5>
                                        @foreach($g['perms'] as $p)
                                            @php $on = in_array($p["id"], $have); @endphp
                                            <div class="{{ $on ? 'y' : 'n' }}"><i class="fas {{ $on ? 'fa-check' : 'fa-times' }}"></i> {{ $p['label'] }}</div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="um-empty" id="um-empty"><i class="fas fa-search" style="font-size:1.4rem"></i><div style="margin-top:8px;font-weight:700">Aucun utilisateur ne correspond</div><div style="font-size:.84rem">Essayez un autre nom ou retirez le filtre de rôle.</div></div>
    </div>
</div>

{{-- Fenêtre création / modification --}}
<div id="um-ov" aria-hidden="true">
    <form id="um-box" method="POST" action="{{ route('users.store') }}" autocomplete="off" role="dialog" aria-modal="true" aria-labelledby="um-title">
        @csrf
        <input type="hidden" name="user_id" id="um-id" value="">
        <div class="mh"><h3 id="um-title">Nouvel utilisateur</h3><button type="button" class="x" id="um-x" aria-label="Fermer">&times;</button></div>
        <div class="errs" id="um-errs"></div>
        <div class="mb">
            <div class="id">
                <div class="fld"><label class="f" for="um-name">Nom (sert aussi d'identifiant de connexion)</label><input type="text" id="um-name" name="name" required maxlength="255"></div>
                <div class="fld"><label class="f" for="um-email">Email</label><input type="email" id="um-email" name="email" required maxlength="255"></div>
                <div class="fld"><label class="f" for="um-pass">Mot de passe</label>
                    <div class="pw"><input type="password" id="um-pass" name="password" autocomplete="new-password" minlength="6">
                        <div class="b"><button type="button" id="um-eye" title="Afficher / masquer"><i class="fas fa-eye"></i></button><button type="button" id="um-gen" title="Générer un mot de passe"><i class="fas fa-magic"></i></button></div></div>
                    <div class="hint" id="um-passhint">6 caractères minimum.</div></div>
                <div class="fld"><label class="f" for="um-role">Rôle</label>
                    <select id="um-role" name="role" required>
                        <option value="">Choisir un rôle…</option>
                        @foreach($roles as $rk => $rv)
                            @if(in_array($rk, $assignable, true))<option value="{{ $rk }}">{{ $rv['label'] }}</option>@endif
                        @endforeach
                    </select>
                    <div class="hint" id="um-roledesc"></div></div>
                <label class="sw"><input type="checkbox" name="allow_multi_session" id="um-multi" value="1"><div><b>Plusieurs appareils en même temps</b><span>Sinon, une nouvelle connexion déconnecte l'ancienne.</span></div></label>
            </div>
            <div class="pm">
                <div class="ph"><h4><i class="fas fa-key"></i> Autorisations</h4><span class="cnt" id="um-cnt">0 / {{ $totalPerms }}</span>
                    <button type="button" class="um-btn ghost sm" id="um-preset"><i class="fas fa-magic"></i> Profil du rôle</button>
                    <button type="button" class="um-btn ghost sm" id="um-all">Tout</button>
                    <button type="button" class="um-btn ghost sm" id="um-none">Aucune</button></div>
                <div class="lock" id="um-lock"></div>
                <div id="um-groups">
                    @foreach($groups as $g)
                        <div class="gr" data-g="{{ $g['key'] }}">
                            <div class="gh"><i class="fas {{ $g['icon'] }}"></i><span>{{ $g['title'] }}</span><span class="sp"></span><label><input type="checkbox" data-gall> tout</label></div>
                            @foreach($g['perms'] as $p)
                                <label class="pr"><input type="checkbox" name="permissions[]" value="{{ $p['id'] }}" data-p="{{ $p['key'] }}"><div><b>{{ $p['label'] }}</b>@if(!empty($p['hint']))<span>{{ $p['hint'] }}</span>@endif</div></label>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="mf"><button type="button" class="um-btn ghost" id="um-cancel">Annuler</button><button type="submit" class="um-btn" id="um-save"><i class="fas fa-check"></i> Enregistrer</button></div>
    </form>
</div>

@include('partials.azv_ui')
@endsection

@section('scripts')
<script>
(function () {
  var USERS = {!! json_encode($payload, 15) !!};
  var PRESETS = {!! json_encode($presets, 15) !!};
  var ROLES = {!! json_encode($roles, 15) !!};
  var ME = {{ (int) $meId }}, ME_ROLE = {!! json_encode($meRole) !!};
  var BASE = {!! json_encode(url('/users')) !!};
  var STORE = {!! json_encode(route('users.store')) !!};
  var OLD = {!! json_encode(old(), 15) !!};
  var OPEN = {!! json_encode(session('open_modal')) !!};
  var ERRORS = {!! json_encode($errors->all(), 15) !!};
  var $ = function (id) { return document.getElementById(id); };
  var ov = $('um-ov'), form = $('um-box');
  var boxes = function () { return [].slice.call(form.querySelectorAll('input[name="permissions[]"]')); };
  var editing = null;

  // ── liste : recherche + filtre par rôle + détails
  var q = $('um-q'), role = '';
  function filter() {
    var t = (q.value || '').toLowerCase().trim(), shown = 0;
    [].forEach.call(document.querySelectorAll('#um-list .um-card'), function (c) {
      var ok = (!role || c.getAttribute('data-role') === role) && (!t || c.getAttribute('data-q').indexOf(t) > -1);
      c.style.display = ok ? '' : 'none'; if (ok) shown++;
    });
    $('um-empty').style.display = shown ? 'none' : 'block';
  }
  q.addEventListener('input', filter);
  $('um-pills').addEventListener('click', function (e) {
    var b = e.target.closest('.um-pill'); if (!b) return;
    [].forEach.call(this.children, function (x) { x.classList.remove('on'); }); b.classList.add('on');
    role = b.getAttribute('data-role') || ''; filter();
  });
  document.addEventListener('click', function (e) {
    var d = e.target.closest('[data-um-det]'); if (d) { d.closest('.um-card').classList.toggle('open'); return; }
    var ed = e.target.closest('[data-um-edit]'); if (ed) { var id = parseInt(ed.getAttribute('data-um-edit'), 10); for (var i = 0; i < USERS.length; i++) if (USERS[i].id === id) openModal(USERS[i]); }
  });

  // ── fenêtre
  function setPerms(ids) { ids = (ids || []).map(Number); boxes().forEach(function (b) { b.checked = ids.indexOf(parseInt(b.value, 10)) > -1; }); sync(); }
  function sync() {
    var all = boxes(), n = all.filter(function (b) { return b.checked; }).length;
    $('um-cnt').textContent = n + ' / ' + all.length;
    [].forEach.call(form.querySelectorAll('.gr'), function (g) {
      var bs = [].slice.call(g.querySelectorAll('input[name="permissions[]"]')), a = g.querySelector('[data-gall]');
      a.checked = bs.length > 0 && bs.every(function (b) { return b.checked; });
    });
  }
  function lockPerms(msg) {
    var l = $('um-lock'); l.style.display = msg ? 'block' : 'none'; l.textContent = msg || '';
    var ro = !!msg;
    form.classList.toggle('ro', ro);
    boxes().forEach(function (b) { b.disabled = ro; });
    [].forEach.call(form.querySelectorAll('[data-gall]'), function (b) { b.disabled = ro; });
    ['um-preset', 'um-all', 'um-none'].forEach(function (i) { $(i).disabled = ro; });
  }
  function roleChanged(applyPreset) {
    var r = $('um-role').value, d = ROLES[r] ? ROLES[r].desc : '';
    $('um-roledesc').textContent = d;
    var own = editing && editing.id === ME;
    if (r === 'master') { lockPerms('Le rôle Master a automatiquement toutes les autorisations : rien à cocher.'); return; }
    lockPerms('');
    if (applyPreset && PRESETS[r]) setPerms(PRESETS[r]);
  }
  function showErrors(list) {
    var e = $('um-errs');
    if (!list || !list.length) { e.style.display = 'none'; e.innerHTML = ''; return; }
    e.innerHTML = '<ul>' + list.map(function (m) { var s = document.createElement('span'); s.textContent = m; return '<li>' + s.innerHTML + '</li>'; }).join('') + '</ul>'; e.style.display = 'block';
  }
  function openModal(u, fromOld) {
    editing = u && u.id ? u : null;
    form.reset(); showErrors(fromOld ? ERRORS : []);
    $('um-id').value = editing ? editing.id : '';
    form.action = editing ? BASE + '/' + editing.id : STORE;
    $('um-title').textContent = editing ? 'Modifier ' + editing.name : 'Nouvel utilisateur';
    $('um-save').innerHTML = '<i class="fas fa-check"></i> ' + (editing ? 'Enregistrer' : 'Créer le compte');
    $('um-pass').required = !editing; $('um-pass').type = 'password';
    $('um-passhint').textContent = editing ? 'Laisser vide pour ne pas changer le mot de passe.' : '6 caractères minimum.';
    var s = u || {};
    $('um-name').value = s.name || ''; $('um-email').value = s.email || '';
    $('um-multi').checked = !!s.multi;
    var sel = $('um-role'); sel.value = s.role || ''; if (sel.value !== (s.role || '')) sel.value = '';
    // compte déjà en master et utilisateur non master : le rôle n'est pas dans la liste → on le fige
    sel.disabled = !!(editing && editing.id === ME);
    roleChanged(false);
    setPerms(s.perms || []);
    if (!editing) { $('um-role').value = s.role || ''; }
    ov.classList.add('on'); ov.setAttribute('aria-hidden', 'false'); document.body.style.overflow = 'hidden';
    setTimeout(function () { $('um-name').focus(); }, 40);
  }
  function closeModal() { ov.classList.remove('on'); ov.setAttribute('aria-hidden', 'true'); document.body.style.overflow = ''; }

  $('um-new').addEventListener('click', function () { openModal(null); });
  $('um-x').addEventListener('click', closeModal); $('um-cancel').addEventListener('click', closeModal);
  ov.addEventListener('mousedown', function (e) { if (e.target === ov) closeModal(); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && ov.classList.contains('on')) closeModal(); });
  $('um-role').addEventListener('change', function () {
    roleChanged(!editing || confirmPreset());
  });
  function confirmPreset() { return window.confirm('Remplacer les autorisations cochées par le profil de ce rôle ?'); }
  $('um-preset').addEventListener('click', function () { var r = $('um-role').value; if (!r) { showErrors(['Choisissez d\'abord un rôle.']); return; } showErrors([]); setPerms(PRESETS[r] || []); });
  $('um-all').addEventListener('click', function () { boxes().forEach(function (b) { b.checked = true; }); sync(); });
  $('um-none').addEventListener('click', function () { boxes().forEach(function (b) { b.checked = false; }); sync(); });
  form.addEventListener('change', function (e) {
    var t = e.target;
    if (t.hasAttribute('data-gall')) { [].forEach.call(t.closest('.gr').querySelectorAll('input[name="permissions[]"]'), function (b) { b.checked = t.checked; }); }
    if (t.name === 'permissions[]' || t.hasAttribute('data-gall')) sync();
  });
  $('um-eye').addEventListener('click', function () { var p = $('um-pass'); p.type = p.type === 'password' ? 'text' : 'password'; this.firstChild.className = 'fas ' + (p.type === 'password' ? 'fa-eye' : 'fa-eye-slash'); });
  $('um-gen').addEventListener('click', function () {
    var c = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789', out = '', a = new Uint32Array(12);
    (window.crypto || window.msCrypto).getRandomValues(a); for (var i = 0; i < a.length; i++) out += c[a[i] % c.length];
    var p = $('um-pass'); p.value = out; p.type = 'text'; $('um-eye').firstChild.className = 'fas fa-eye-slash';
  });
  form.addEventListener('submit', function (e) {
    var errs = [];
    if (!$('um-role').value && !$('um-role').disabled) errs.push('Choisissez un rôle.');
    if (!editing && $('um-pass').value.length < 6) errs.push('Le mot de passe doit faire au moins 6 caractères.');
    if (errs.length) { e.preventDefault(); showErrors(errs); return; }
    // un select désactivé n'est pas envoyé : on garde le rôle actuel de son propre compte
    if ($('um-role').disabled) { var h = document.createElement('input'); h.type = 'hidden'; h.name = 'role'; h.value = $('um-role').value; form.appendChild(h); }
    $('um-save').disabled = true;
  });

  // ── réouverture après une erreur de validation (les valeurs saisies reviennent du serveur)
  if (OPEN) {
    var base = OLD.user_id ? (USERS.filter(function (x) { return x.id === parseInt(OLD.user_id, 10); })[0] || {}) : {};
    openModal({ id: OLD.user_id ? parseInt(OLD.user_id, 10) : null, name: OLD.name, email: OLD.email, role: OLD.role || base.role,
                multi: !!OLD.allow_multi_session, perms: (OLD.permissions || []).map(Number) }, true);
  }
})();
</script>
@endsection
