@extends('layouts.erp')
@section('title', 'Espace équipe — AZ ERP')

@section('head')
<style>
#tm{max-width:1120px;margin:0 auto}
#tm *{box-sizing:border-box}
#tm .tm-hd{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:16px}
#tm .tm-hd h1{font-size:1.5rem;font-weight:700;margin:0}
#tm .tm-hd p{margin:2px 0 0;color:#6B7A99}
#tm .tm-btns{display:flex;gap:8px;flex-wrap:wrap}
#tm .tm-btn{display:inline-flex;align-items:center;gap:7px;border:1px solid #D5DEEE;background:#fff;color:#27406E;border-radius:10px;padding:8px 14px;font-weight:600;font-size:.9rem;cursor:pointer;text-decoration:none;line-height:1.2}
#tm .tm-btn:hover{background:#F3F7FE;text-decoration:none;color:#1A4FA8}
#tm .tm-btn.pri{background:#1A6EF0;border-color:#1A6EF0;color:#fff}
#tm .tm-btn.pri:hover{background:#155ACB;color:#fff}
#tm .tm-btn.sm{padding:5px 10px;font-size:.82rem}
#tm .tm-btn:focus-visible,#tm .tm-ic-btn:focus-visible,#tm .tm-chip:focus-visible,#tm .tm-fl a:focus-visible,#tm input:focus-visible,#tm select:focus-visible,#tm textarea:focus-visible{outline:2px solid #1A6EF0;outline-offset:2px}
#tm .tm-note{border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:.88rem}
#tm .tm-note.ok{background:#E8F7EE;color:#146C3F}
#tm .tm-note.err{background:#FDECEC;color:#A12626}
#tm .tm-note.warn{background:#FFF4DC;color:#7A5200}
#tm .tm-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px}
#tm .tm-chips{display:flex;gap:6px;flex-wrap:wrap;align-items:center}
#tm .tm-chip{padding:6px 13px;border-radius:20px;border:1px solid #D5DEEE;background:#fff;color:#4A5C80;text-decoration:none;font-size:.86rem;font-weight:600}
#tm .tm-chip:hover{text-decoration:none;background:#F3F7FE}
#tm .tm-chip.on{background:#1A6EF0;border-color:#1A6EF0;color:#fff}
#tm .tm-dot{display:inline-block;min-width:18px;padding:0 6px;border-radius:20px;background:#E5484D;color:#fff;font-size:.72rem;font-weight:700;line-height:18px;text-align:center}
#tm .tm-search{display:flex;gap:6px}
#tm .tm-search input,#tm .tm-search select{border:1px solid #D5DEEE;border-radius:10px;padding:7px 12px;font-size:.9rem;background:#fff}
#tm .tm-search input{min-width:220px}
#tm .tm-grid{display:grid;grid-template-columns:240px 1fr;gap:18px;align-items:start}
#tm .tm-fl{background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:8px}
#tm .tm-fl .fr{display:flex;align-items:center}
#tm .tm-fl .fr form{margin:0}
#tm .tm-fl a.f{display:flex;align-items:center;gap:8px;padding:8px 10px;border-radius:9px;color:#33466E;text-decoration:none;font-size:.9rem;flex:1;min-width:0}
#tm .tm-fl a.f:hover{background:#F3F7FE}
#tm .tm-fl a.f.on{background:#EAF2FF;color:#1A5FD0;font-weight:700}
#tm .tm-fl a.f .nm{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
#tm .tm-fl .n{margin-left:auto;color:#8A97B3;font-size:.8rem;display:flex;gap:5px;align-items:center}
#tm .tm-ic-btn{background:none;border:0;color:#9AA6BF;cursor:pointer;padding:6px 8px;border-radius:8px;font-size:.85rem;text-decoration:none;display:inline-block;line-height:1}
#tm .tm-ic-btn:hover{background:#F3F7FE;color:#1A6EF0;text-decoration:none}
#tm .tm-ic-btn.del:hover{background:#FDECEC;color:#C0392B}
#tm .tm-ic-btn.on{color:#E39B00}
#tm .tm-list{display:flex;flex-direction:column;gap:8px}
#tm .tm-doc{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid #E3E9F3;border-radius:14px;padding:12px 14px}
#tm .tm-doc.pin{border-color:#F1DC9B;background:#FFFDF5}
#tm .tm-doc.unread{border-left:4px solid #E5484D;background:#FFFAFA}
#tm .tm-doc .ico{width:42px;height:42px;border-radius:11px;background:#EAF2FF;color:#1A6EF0;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex:0 0 42px}
#tm .tm-doc .ico.link{background:#E8F7EE;color:#1FA463}
#tm .tm-doc .ico.note{background:#FFF1D6;color:#B9770E}
#tm .tm-doc .ico.pay{background:#F1EAFE;color:#6B3FD1}
#tm .tm-doc .mn{flex:1;min-width:0}
#tm .tm-doc .tt{font-weight:700;color:#1F3157;text-decoration:none;word-break:break-word}
#tm a.tt:hover{color:#1A6EF0;text-decoration:underline}
#tm .tm-doc .ds{margin:3px 0 0;color:#5B6B8C;font-size:.87rem;line-height:1.45;word-break:break-word}
#tm .tm-doc .mt{margin-top:6px;display:flex;gap:6px 12px;flex-wrap:wrap;color:#8A97B3;font-size:.8rem;align-items:center}
#tm .tm-tag{background:#EEF2F9;color:#4A5C80;border-radius:20px;padding:1px 9px;font-size:.76rem;font-weight:600}
#tm .tm-tag.new{background:#FDE8E8;color:#B42318}
#tm .tm-tag.lock{background:#F1EAFE;color:#5B35B5}
#tm .tm-tag.exp{background:#EEF2F9;color:#5B6B8C}
#tm .tm-tag.exp.soon{background:#FFF1D6;color:#8A5A00}
#tm .tm-tag.ok{background:#E8F7EE;color:#146C3F}
#tm .tm-doc .ac{display:flex;gap:2px;flex:0 0 auto}
#tm .tm-doc .ac form{margin:0}
#tm details.nt summary{cursor:pointer;font-weight:700;color:#1F3157;list-style:none}
#tm details.nt summary::-webkit-details-marker{display:none}
#tm details.nt summary:after{content:" ▾";color:#9AA6BF;font-weight:400}
#tm details.nt[open] summary:after{content:" ▴"}
#tm details.nt .bd{margin-top:6px;color:#33466E;font-size:.9rem;line-height:1.55;word-break:break-word}
#tm .tm-empty{background:#fff;border:1px dashed #C9D4EA;border-radius:14px;padding:30px 20px;text-align:center;color:#6B7A99}
#tm .tm-empty i{font-size:1.6rem;color:#9AB4E6;display:block;margin-bottom:8px}
#tm .tm-modal{position:fixed;inset:0;background:rgba(20,30,55,.5);display:flex;align-items:center;justify-content:center;z-index:2000;padding:16px}
#tm .tm-modal[hidden]{display:none}
#tm .tm-box{background:#fff;border-radius:16px;width:100%;max-width:560px;max-height:92vh;overflow:auto;padding:22px 24px;box-shadow:0 20px 50px rgba(0,0,0,.25)}
#tm .tm-box h3{font-size:1.15rem;font-weight:700;margin:0 0 14px}
#tm .tm-box label.l{display:block;font-weight:600;font-size:.85rem;color:#33466E;margin:12px 0 4px}
#tm .tm-box input[type=text],#tm .tm-box input[type=url],#tm .tm-box input[type=number],#tm .tm-box input[type=month],#tm .tm-box select,#tm .tm-box textarea,#tm .tm-box input[type=file]{width:100%;border:1px solid #D5DEEE;border-radius:9px;padding:8px 11px;font-size:.92rem;background:#fff}
#tm .tm-box textarea{min-height:90px;resize:vertical}
#tm .tm-box .hint{color:#8A97B3;font-size:.8rem;margin-top:3px}
#tm .tm-kinds{display:flex;gap:6px}
#tm .tm-kinds label{flex:1;margin:0;cursor:pointer}
#tm .tm-kinds input{position:absolute;opacity:0;pointer-events:none}
#tm .tm-kinds span{display:flex;align-items:center;justify-content:center;gap:7px;border:1px solid #D5DEEE;border-radius:10px;padding:9px 6px;font-weight:600;font-size:.88rem;color:#4A5C80}
#tm .tm-kinds input:checked + span{background:#EAF2FF;border-color:#1A6EF0;color:#1A5FD0}
#tm .tm-kinds input:focus-visible + span{outline:2px solid #1A6EF0;outline-offset:2px}
#tm .tm-audlist{border:1px solid #E3E9F3;border-radius:10px;margin-top:8px;padding:6px 10px;max-height:190px;overflow:auto}
#tm .tm-audlist[hidden]{display:none}
#tm .tm-aucb{display:flex;align-items:center;gap:8px;padding:4px 0;margin:0;font-weight:400;cursor:pointer;font-size:.9rem}
#tm .tm-aucb input{width:auto}
#tm .tm-aucb small{color:#8A97B3;margin-left:auto}
#tm .tm-prow{display:flex;gap:8px;margin-bottom:8px;align-items:center}
#tm .tm-prow select{flex:1 1 40%}
#tm .tm-prow input[type=file]{flex:1 1 50%}
#tm .tm-box .ft{display:flex;justify-content:flex-end;gap:8px;margin-top:18px}
#tm .tm-stat{background:#F6F8FC;border-radius:10px;padding:10px 12px;font-size:.88rem;color:#33466E;margin-bottom:10px}
#tm .tm-radio{display:flex;align-items:center;gap:8px;margin:6px 0;font-weight:400;cursor:pointer}
#tm .tm-radio input{width:auto}
#tm .tm-days{display:flex;align-items:center;gap:8px;margin-left:24px}
#tm .tm-days input{width:110px !important}
body.tm-lock{overflow:hidden}
@media (max-width:820px){
 #tm .tm-grid{grid-template-columns:1fr}
 #tm .tm-doc{flex-wrap:wrap}
 #tm .tm-doc .ac{width:100%;justify-content:flex-end}
 #tm .tm-search input{min-width:0;flex:1}
 #tm .tm-prow{flex-wrap:wrap}
}
@media (prefers-reduced-motion:no-preference){ #tm .tm-btn{transition:background .15s} }
</style>
@endsection

@section('content')
<div id="tm">
    <div class="tm-hd">
        <div>
            <h1><i class="fas fa-folder-open"></i> Espace équipe</h1>
            <p>Documents, liens et notes partagés par l'équipe interne.</p>
        </div>
        @if($ready)
        <div class="tm-btns">
            @if($canManage)<button type="button" class="tm-btn" data-open="tmSet"><i class="fas fa-cog"></i> Réglages</button>@endif
            <button type="button" class="tm-btn" data-open="tmFolder"><i class="fas fa-folder"></i> Nouveau dossier</button>
            @if($canPayroll)<button type="button" class="tm-btn" data-open="tmPay"><i class="fas fa-id-badge"></i> Ajouter des bulletins</button>@endif
            <button type="button" class="tm-btn pri" data-open="tmDoc"><i class="fas fa-plus"></i> Ajouter un document</button>
        </div>
        @endif
    </div>

    @if(session('success'))<div class="tm-note ok"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>@endif
    @if(session('error'))<div class="tm-note err"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>@endif

    @if(!$ready)
        <div class="tm-note warn"><i class="fas fa-exclamation-triangle"></i> L'espace équipe n'est pas à jour : lancez <b>php artisan migrate</b> sur le serveur, puis rechargez cette page.</div>
    @else

    @if(!empty($purged) && $purged['n'] > 0)
        <div class="tm-note warn"><i class="fas fa-broom"></i> Nettoyage automatique : {{ $purged['n'] }} document{{ $purged['n'] > 1 ? 's' : '' }} de plus de {{ $retention }} jours supprimé{{ $purged['n'] > 1 ? 's' : '' }} ({{ \App\Services\TeamSpace::humanSize($purged['bytes']) }} libérés).</div>
    @endif

    <div class="tm-bar">
        <div class="tm-chips">
            @php $baseP = array_filter(['dossier' => $activeFolder, 'salarie' => $employee ?: null, 'q' => $q !== '' ? $q : null], function ($v) { return $v !== null; }); @endphp
            <a class="tm-chip {{ $filter === '' ? 'on' : '' }}" href="{{ route('team.index', $baseP) }}">Tous</a>
            <a class="tm-chip {{ $filter === 'nonlus' ? 'on' : '' }}" href="{{ route('team.index', $baseP + ['filtre' => 'nonlus']) }}">Non lus @if($unreadTotal > 0)<span class="tm-dot">{{ $unreadTotal }}</span>@endif</a>
            @if($unreadTotal > 0)
            <form method="POST" action="{{ route('team.read.all') }}" style="margin:0">@csrf
                <button type="submit" class="tm-btn sm"><i class="fas fa-check-double"></i> Tout marquer comme lu</button>
            </form>
            @endif
        </div>
        <form class="tm-search" method="GET" action="{{ route('team.index') }}">
            @if($activeFolder !== null)<input type="hidden" name="dossier" value="{{ $activeFolder }}">@endif
            @if($filter !== '')<input type="hidden" name="filtre" value="{{ $filter }}">@endif
            @if($canPayroll && $inPayslips)
            <select name="salarie" onchange="this.form.submit()" aria-label="Filtrer par salarié">
                <option value="">Tous les salariés</option>
                @foreach($audUsers as $au)<option value="{{ $au->id }}" {{ $employee === (int) $au->id ? 'selected' : '' }}>{{ $au->name }}</option>@endforeach
            </select>
            @endif
            <input type="text" name="q" value="{{ $q }}" placeholder="Chercher un document" aria-label="Rechercher">
            <button class="tm-btn" type="submit" aria-label="Lancer la recherche"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="tm-grid">
        <nav class="tm-fl" aria-label="Dossiers">
            <div class="fr"><a class="f {{ $activeFolder === null ? 'on' : '' }}" href="{{ route('team.index', array_filter(['filtre' => $filter ?: null])) }}"><i class="fas fa-folder-open"></i> <span class="nm">Tous</span> <span class="n">{{ $totalDocs }}</span></a></div>
            <div class="fr"><a class="f {{ $activeFolder === 0 ? 'on' : '' }}" href="{{ route('team.index', ['dossier' => 0]) }}"><i class="fas fa-folder"></i> <span class="nm">Sans dossier</span> <span class="n">{{ $noFolder }}</span></a></div>
            @foreach($folders as $f)
            @php
                $isPay = $f->kind === 'payslip';
                $fCount = isset($counts[$f->id]) ? $counts[$f->id] : 0;
                $fUnread = isset($unreadBy[$f->id]) ? $unreadBy[$f->id] : 0;
                $fIds = isset($folderAud[$f->id]) ? $folderAud[$f->id] : [];
                $canEditF = !$isPay && ($canManage || (int) $f->created_by === $uid);
            @endphp
            <div class="fr">
                <a class="f {{ $activeFolder === (int) $f->id ? 'on' : '' }}" href="{{ route('team.index', ['dossier' => $f->id]) }}">
                    <i class="fas {{ $isPay ? 'fa-id-badge' : 'fa-folder' }}"></i>
                    <span class="nm">{{ $isPay && !$canPayroll ? 'Mes bulletins de salaire' : $f->name }}</span>
                    <span class="n">@if($f->restricted)<i class="fas fa-lock" title="Accès restreint"></i>@endif @if($fUnread > 0)<span class="tm-dot">{{ $fUnread }}</span>@endif {{ $fCount }}</span>
                </a>
                @if($canEditF)
                <button type="button" class="tm-ic-btn" data-acl="folder" data-id="{{ $f->id }}" data-title="{{ $f->name }}" data-audience="{{ json_encode(['all' => !$f->restricted, 'users' => $fIds]) }}" title="Gérer l'accès" aria-label="Gérer l'accès au dossier {{ $f->name }}"><i class="fas fa-lock"></i></button>
                @endif
                @if($canManage && !$isPay)
                <form method="POST" action="{{ route('team.folder.destroy', $f->id) }}" onsubmit="return confirm('Supprimer ce dossier ? Ses documents seront conservés dans « Sans dossier ».')">
                    @csrf @method('DELETE')
                    <button class="tm-ic-btn del" type="submit" title="Supprimer le dossier" aria-label="Supprimer le dossier {{ $f->name }}"><i class="fas fa-times"></i></button>
                </form>
                @endif
            </div>
            @endforeach
        </nav>

        <div class="tm-list">
            @if($inPayslips)
                <div class="tm-note warn" style="margin-bottom:4px"><i class="fas fa-shield-alt"></i> {{ $canPayroll ? 'Chaque salarié ne voit que ses propres bulletins. Ils ne sont jamais supprimés automatiquement.' : 'Vous êtes le seul à voir ces bulletins (et les personnes habilitées aux bulletins de salaire).' }}</div>
            @endif
            @forelse($docs as $d)
            @php
                $isPaySlip = $d->folder_kind === 'payslip';
                $mine = (int) $d->created_by === $uid;
                $unread = !$d->is_read && !$mine;
                $isNew = $unread;
                $icoCls = $isPaySlip ? 'pay' : ($d->kind === 'link' ? 'link' : ($d->kind === 'note' ? 'note' : ''));
                $host = $d->kind === 'link' ? preg_replace('#^https?://(www\.)?([^/]+).*$#i', '$2', (string) $d->url) : '';
                $ids = isset($docAud[$d->id]) ? $docAud[$d->id] : [];
                $isRestricted = $d->restricted || $d->folder_restricted;
                $canAcl = !$isPaySlip && ($mine || $canManage);
                $canDel = $isPaySlip ? $canPayroll : ($mine || $canManage);
                $expireAt = null;
                if ($retention > 0 && !$d->pinned && !$isPaySlip) { $expireAt = \Carbon\Carbon::parse($d->created_at)->addDays($retention); }
            @endphp
            <div class="tm-doc {{ $d->pinned ? 'pin' : '' }} {{ $unread ? 'unread' : '' }}" data-doc="{{ $d->id }}">
                <div class="ico {{ $icoCls }}"><i class="fas {{ \App\Services\TeamSpace::icon($d->kind, $d->file_name) }}"></i></div>
                <div class="mn">
                    @if($d->kind === 'file')
                        <a class="tt" href="{{ route('team.doc.file', $d->id) }}" target="_blank" rel="noopener">{{ $d->title }}@if($isPaySlip && $canPayroll) — {{ $d->recipient_name }}@endif</a>
                        @if($d->description)<p class="ds">{{ $d->description }}</p>@endif
                    @elseif($d->kind === 'link')
                        <a class="tt" href="{{ route('team.doc.go', $d->id) }}" target="_blank" rel="noopener noreferrer">{{ $d->title }}</a>
                        @if($d->description)<p class="ds">{{ $d->description }}</p>@endif
                    @else
                        <details class="nt" data-readurl="{{ $unread ? route('team.doc.read', $d->id) : '' }}"><summary>{{ $d->title }}</summary><div class="bd">{!! nl2br(e($d->description)) !!}</div></details>
                    @endif
                    <div class="mt">
                        @if($unread)<span class="tm-tag new" data-newtag>Non lu</span>@endif
                        @if($d->pinned)<span class="tm-tag" style="background:#FFF1D6;color:#8A5A00"><i class="fas fa-thumbtack"></i> Épinglé</span>@endif
                        @if($isRestricted)<span class="tm-tag lock" title="{{ $d->restricted ? 'Visible par ' . count($ids) . ' personne(s) choisie(s), l\'auteur et les modérateurs' : 'Dossier à accès restreint' }}"><i class="fas fa-lock"></i> Accès restreint{{ $d->restricted ? ' · ' . count($ids) : '' }}</span>@endif
                        @if($d->folder_name && !$isPaySlip && $activeFolder === null)<span class="tm-tag">{{ $d->folder_name }}</span>@endif
                        @if($d->kind === 'link')<span>{{ $host }}</span>@endif
                        @if($d->kind === 'file')<span>{{ \App\Services\TeamSpace::humanSize($d->file_size) }}</span>@endif
                        @if($isPaySlip)
                            <span>Ajouté le {{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}</span>
                            @if($canPayroll)
                                @if($d->recipient_read_at)<span class="tm-tag ok">Lu par le salarié le {{ \Carbon\Carbon::parse($d->recipient_read_at)->format('d/m/Y') }}</span>@else<span class="tm-tag">Pas encore ouvert</span>@endif
                            @endif
                        @else
                            <span>{{ $d->author ?: 'Compte supprimé' }} · {{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}</span>
                            @if($mine || $canManage)<span title="Nombre de personnes qui l'ont ouvert">Lu par {{ (int) $d->reads_count }}</span>@endif
                        @endif
                        @if($expireAt)<span class="tm-tag exp {{ $expireAt->lt(now()->addDays(7)) ? 'soon' : '' }}" title="Suppression automatique (épingler pour conserver)"><i class="fas fa-hourglass-half"></i> Supprimé le {{ $expireAt->format('d/m/Y') }}</span>@endif
                    </div>
                </div>
                <div class="ac">
                    @if($unread)
                    <form method="POST" action="{{ route('team.doc.read', $d->id) }}">@csrf
                        <button class="tm-ic-btn" type="submit" title="Marquer comme lu" aria-label="Marquer {{ $d->title }} comme lu"><i class="fas fa-eye"></i></button>
                    </form>
                    @endif
                    @if($d->kind === 'file')<a class="tm-ic-btn" href="{{ route('team.doc.file', ['id' => $d->id, 'dl' => 1]) }}" title="Télécharger" aria-label="Télécharger {{ $d->title }}"><i class="fas fa-download"></i></a>@endif
                    @if($canManage && !$isPaySlip)
                    <form method="POST" action="{{ route('team.doc.pin', $d->id) }}">@csrf
                        <button class="tm-ic-btn {{ $d->pinned ? 'on' : '' }}" type="submit" title="{{ $d->pinned ? 'Désépingler' : 'Épingler (conservé, en haut)' }}" aria-label="{{ $d->pinned ? 'Désépingler' : 'Épingler' }} {{ $d->title }}"><i class="fas fa-thumbtack"></i></button>
                    </form>
                    @endif
                    @if($canAcl)
                    <button type="button" class="tm-ic-btn" data-acl="doc" data-id="{{ $d->id }}" data-title="{{ $d->title }}" data-audience="{{ json_encode(['all' => !$d->restricted, 'users' => $ids]) }}" title="Gérer l'accès" aria-label="Gérer l'accès à {{ $d->title }}"><i class="fas fa-lock"></i></button>
                    @endif
                    @if($canDel)
                    <form method="POST" action="{{ route('team.doc.destroy', $d->id) }}" onsubmit="return confirm('{{ $isPaySlip ? 'Supprimer définitivement ce bulletin de salaire ?' : 'Supprimer ce document pour toute l’équipe ?' }}')">@csrf @method('DELETE')
                        <button class="tm-ic-btn del" type="submit" title="Supprimer" aria-label="Supprimer {{ $d->title }}"><i class="fas fa-trash"></i></button>
                    </form>
                    @endif
                </div>
            </div>
            @empty
            <div class="tm-empty">
                <i class="fas fa-folder-open"></i>
                @if($q !== '')Aucun document ne correspond à « {{ $q }} ».
                @elseif($filter === 'nonlus')Tout est lu. Rien de nouveau pour vous.
                @elseif($inPayslips)Aucun bulletin de salaire pour le moment.
                @else Rien ici pour l'instant. Ajoutez un tarif, une procédure, un lien utile ou une note pour l'équipe.
                @endif
            </div>
            @endforelse
            <div>{{ $docs->links('pagination::bootstrap-4') }}</div>
        </div>
    </div>

    {{-- Ajouter un document --}}
    <div class="tm-modal" id="tmDoc" hidden role="dialog" aria-modal="true" aria-labelledby="tmDocT">
        <form class="tm-box" method="POST" action="{{ route('team.doc.store') }}" enctype="multipart/form-data" id="tmDocForm">
            @csrf
            <h3 id="tmDocT">Ajouter à l'espace équipe</h3>
            <div class="tm-kinds" role="radiogroup" aria-label="Type d'élément">
                <label><input type="radio" name="kind" value="file" checked><span><i class="fas fa-file"></i> Fichiers</span></label>
                <label><input type="radio" name="kind" value="link"><span><i class="fas fa-link"></i> Lien</span></label>
                <label><input type="radio" name="kind" value="note"><span><i class="fas fa-sticky-note"></i> Note</span></label>
            </div>
            <div data-kind="file">
                <label class="l" for="tmFile">Fichiers</label>
                <input type="file" id="tmFile" name="files[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.csv,.ppt,.pptx,.txt,.rtf,.odt,.ods,.png,.jpg,.jpeg,.gif,.webp,.zip">
                <div class="hint">Jusqu'à 20 fichiers à la fois, {{ $maxMb }} Mo maximum chacun. PDF, Word, Excel, PowerPoint, images, zip…</div>
            </div>
            <div data-kind="link" hidden>
                <label class="l" for="tmUrl">Adresse du lien</label>
                <input type="url" id="tmUrl" name="url" placeholder="https://…" maxlength="500">
            </div>
            <label class="l" for="tmTitle">Titre <span style="font-weight:400;color:#8A97B3" data-kind="file link">(facultatif ; sinon le nom du fichier)</span></label>
            <input type="text" id="tmTitle" name="title" maxlength="150">
            <label class="l" for="tmDesc"><span data-kind="note" hidden>Texte de la note</span><span data-kind="file link">Description (facultatif)</span></label>
            <textarea id="tmDesc" name="description" maxlength="5000"></textarea>
            <label class="l" for="tmFolderSel">Dossier</label>
            <select id="tmFolderSel" name="folder_id">
                <option value="">Sans dossier</option>
                @foreach($folders as $f)@if($f->kind !== 'payslip')<option value="{{ $f->id }}" {{ $activeFolder === (int) $f->id ? 'selected' : '' }}>{{ $f->name }}</option>@endif @endforeach
            </select>
            <input type="text" name="new_folder" maxlength="80" placeholder="… ou créer un nouveau dossier" style="margin-top:6px" aria-label="Nom d'un nouveau dossier">
            @include('team._audience')
            <div class="ft">
                <button type="button" class="tm-btn" data-close>Annuler</button>
                <button type="submit" class="tm-btn pri"><i class="fas fa-plus"></i> Ajouter</button>
            </div>
        </form>
    </div>

    {{-- Nouveau dossier --}}
    <div class="tm-modal" id="tmFolder" hidden role="dialog" aria-modal="true" aria-labelledby="tmFolderT">
        <form class="tm-box" method="POST" action="{{ route('team.folder.store') }}">
            @csrf
            <h3 id="tmFolderT">Nouveau dossier</h3>
            <label class="l" for="tmFName">Nom du dossier</label>
            <input type="text" id="tmFName" name="name" maxlength="80" required>
            @include('team._audience')
            <div class="ft">
                <button type="button" class="tm-btn" data-close>Annuler</button>
                <button type="submit" class="tm-btn pri"><i class="fas fa-folder"></i> Créer</button>
            </div>
        </form>
    </div>

    {{-- Gérer l'accès --}}
    <div class="tm-modal" id="tmAcl" hidden role="dialog" aria-modal="true" aria-labelledby="tmAclT">
        <form class="tm-box" method="POST" action="{{ route('team.acl.update') }}" id="tmAclForm">
            @csrf
            <input type="hidden" name="type" value="doc"><input type="hidden" name="id" value="">
            <h3 id="tmAclT">Qui peut voir ?</h3>
            <p style="margin:0;color:#6B7A99;font-size:.9rem" id="tmAclName"></p>
            @include('team._audience')
            <div class="ft">
                <button type="button" class="tm-btn" data-close>Annuler</button>
                <button type="submit" class="tm-btn pri"><i class="fas fa-lock"></i> Enregistrer</button>
            </div>
        </form>
    </div>

    @if($canPayroll)
    {{-- Bulletins de salaire --}}
    <div class="tm-modal" id="tmPay" hidden role="dialog" aria-modal="true" aria-labelledby="tmPayT">
        <form class="tm-box" method="POST" action="{{ route('team.payslip.store') }}" enctype="multipart/form-data" id="tmPayForm">
            @csrf
            <h3 id="tmPayT">Ajouter des bulletins de salaire</h3>
            <label class="l" for="tmPeriod">Mois des bulletins</label>
            <input type="month" id="tmPeriod" name="period" value="{{ now()->subMonthNoOverflow()->format('Y-m') }}" required>
            <label class="l">Un bulletin par salarié (PDF ou image)</label>
            <div id="tmPayRows"></div>
            <button type="button" class="tm-btn sm" id="tmPayAdd"><i class="fas fa-plus"></i> Ajouter un salarié</button>
            <div class="hint">Chaque salarié ne verra que son bulletin et recevra la pastille rouge. Les bulletins ne sont jamais supprimés automatiquement.</div>
            <template id="tmPayTpl">
                <div class="tm-prow">
                    <select name="payslip_user[__I__]" aria-label="Salarié">
                        <option value="">Salarié…</option>
                        @foreach($audUsers as $au)<option value="{{ $au->id }}">{{ $au->name }}</option>@endforeach
                    </select>
                    <input type="file" name="payslip_file[__I__]" accept=".pdf,.png,.jpg,.jpeg" aria-label="Bulletin">
                </div>
            </template>
            <div class="ft">
                <button type="button" class="tm-btn" data-close>Annuler</button>
                <button type="submit" class="tm-btn pri"><i class="fas fa-upload"></i> Enregistrer</button>
            </div>
        </form>
    </div>
    @endif

    @if($canManage)
    {{-- Réglages --}}
    <div class="tm-modal" id="tmSet" hidden role="dialog" aria-modal="true" aria-labelledby="tmSetT">
        <form class="tm-box" method="POST" action="{{ route('team.settings.save') }}" id="tmSetForm" data-preview="{{ route('team.retention.preview') }}">
            @csrf
            <h3 id="tmSetT">Réglages de l'espace équipe</h3>
            <div class="tm-stat"><i class="fas fa-hdd"></i> Espace utilisé : <b>{{ \App\Services\TeamSpace::humanSize($stats['bytes']) }}</b> pour {{ $stats['n'] }} fichier{{ $stats['n'] > 1 ? 's' : '' }}.</div>
            <label class="l">Suppression automatique des documents</label>
            <label class="tm-radio"><input type="radio" name="retention_mode" value="never" {{ $retention === 0 ? 'checked' : '' }}> Jamais : tout est conservé</label>
            <label class="tm-radio"><input type="radio" name="retention_mode" value="days" {{ $retention > 0 ? 'checked' : '' }}> Supprimer les documents de plus de</label>
            <div class="tm-days"><input type="number" name="retention_days" id="tmDays" min="1" max="3650" value="{{ $retention > 0 ? $retention : 90 }}" aria-label="Nombre de jours"> jours</div>
            <div class="tm-stat" id="tmPrev" style="margin-top:10px" aria-live="polite">@if($retention > 0 && !empty($preview))Actuellement : {{ $preview['n'] }} document{{ $preview['n'] > 1 ? 's' : '' }} concerné{{ $preview['n'] > 1 ? 's' : '' }} ({{ \App\Services\TeamSpace::humanSize($preview['bytes']) }}).@endif</div>
            <div class="hint">Jamais supprimés : les bulletins de salaire et les documents épinglés. Le nettoyage se fait tout seul une fois par jour, dès qu'une personne ouvre l'espace équipe.</div>
            <div class="ft">
                <button type="button" class="tm-btn" data-close>Annuler</button>
                <button type="submit" class="tm-btn pri"><i class="fas fa-check"></i> Enregistrer</button>
            </div>
        </form>
    </div>
    @endif
    @endif
</div>
@endsection

@section('scripts')
<script>
(function () {
    var root = document.getElementById('tm');
    if (!root) return;
    var lastBtn = null;
    function openM(id, btn) {
        var m = document.getElementById(id); if (!m) return;
        lastBtn = btn || null;
        m.hidden = false; document.body.classList.add('tm-lock');
        var f = m.querySelector('input[type=text]:not([disabled]),input[type=url]:not([disabled]),input[type=file]:not([disabled]),input[type=number],input[type=month],textarea');
        if (f) { try { f.focus(); } catch (e) {} }
    }
    function closeAll() {
        var ms = root.querySelectorAll('.tm-modal'); for (var i = 0; i < ms.length; i++) ms[i].hidden = true;
        document.body.classList.remove('tm-lock');
        if (lastBtn) { try { lastBtn.focus(); } catch (e) {} lastBtn = null; }
    }

    // « Qui peut voir ? » : tout le monde / certaines personnes
    function syncAud(box) {
        var sel = box.querySelector('input[name=audience]:checked');
        var list = box.querySelector('[data-audlist]');
        if (list && sel) list.hidden = sel.value !== 'users';
    }
    var auds = root.querySelectorAll('[data-aud]');
    for (var a = 0; a < auds.length; a++) (function (box) {
        var rs = box.querySelectorAll('input[name=audience]');
        for (var i = 0; i < rs.length; i++) rs[i].addEventListener('change', function () { syncAud(box); });
        syncAud(box);
    })(auds[a]);

    // Fenêtre « Gérer l'accès » : préremplie avec l'état actuel
    function openAcl(btn) {
        var form = document.getElementById('tmAclForm'); if (!form) return;
        var data = {}; try { data = JSON.parse(btn.getAttribute('data-audience') || '{}'); } catch (e) {}
        form.querySelector('input[name=type]').value = btn.getAttribute('data-acl');
        form.querySelector('input[name=id]').value = btn.getAttribute('data-id');
        document.getElementById('tmAclName').textContent = btn.getAttribute('data-title') || '';
        var all = data.all !== false;
        var radios = form.querySelectorAll('input[name=audience]');
        for (var i = 0; i < radios.length; i++) radios[i].checked = (radios[i].value === (all ? 'all' : 'users'));
        var users = (data.users || []).map(String);
        var cbs = form.querySelectorAll('input[name="audience_users[]"]');
        for (var j = 0; j < cbs.length; j++) cbs[j].checked = users.indexOf(cbs[j].value) > -1;
        syncAud(form.querySelector('[data-aud]'));
        openM('tmAcl', btn);
    }

    root.addEventListener('click', function (e) {
        var acl = e.target.closest('[data-acl]');
        if (acl) { e.preventDefault(); openAcl(acl); return; }
        var o = e.target.closest('[data-open]');
        if (o) { e.preventDefault(); openM(o.getAttribute('data-open'), o); return; }
        if (e.target.closest('[data-close]')) { e.preventDefault(); closeAll(); return; }
        if (e.target.classList && e.target.classList.contains('tm-modal')) closeAll();
    });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });

    // Fichier / lien / note
    var form = document.getElementById('tmDocForm');
    function applyKind() {
        if (!form) return;
        var kind = form.querySelector('input[name=kind]:checked').value;
        var els = form.querySelectorAll('[data-kind]');
        for (var i = 0; i < els.length; i++) {
            var show = (' ' + els[i].getAttribute('data-kind') + ' ').indexOf(' ' + kind + ' ') > -1;
            els[i].hidden = !show;
            if (els[i].tagName === 'DIV') {
                var inputs = els[i].querySelectorAll('input,textarea');
                for (var j = 0; j < inputs.length; j++) inputs[j].disabled = !show;
            }
        }
    }
    function tooBig(input, max) {
        if (!input || !input.files) return false;
        for (var i = 0; i < input.files.length; i++) if (input.files[i].size > max) return input.files[i].name;
        return false;
    }
    var MAXB = {{ (int) $maxMb }} * 1048576;
    if (form) {
        var radios = form.querySelectorAll('input[name=kind]');
        for (var r = 0; r < radios.length; r++) radios[r].addEventListener('change', applyKind);
        applyKind();
        form.addEventListener('submit', function (e) {
            var kind = form.querySelector('input[name=kind]:checked').value;
            var big = kind === 'file' ? tooBig(document.getElementById('tmFile'), MAXB) : false;
            if (big) { e.preventDefault(); alert('« ' + big + ' » est trop gros : {{ (int) $maxMb }} Mo maximum.'); }
        });
    }

    // Bulletins : une ligne « salarié + fichier » par bulletin
    var payRows = document.getElementById('tmPayRows'), payTpl = document.getElementById('tmPayTpl'), payN = 0;
    function addPayRow() {
        if (!payRows || !payTpl) return;
        var html = payTpl.innerHTML.replace(/__I__/g, String(payN++));
        var d = document.createElement('div'); d.innerHTML = html;
        payRows.appendChild(d.firstElementChild || d.firstChild);
    }
    if (payRows) {
        var add = document.getElementById('tmPayAdd'); if (add) add.addEventListener('click', addPayRow);
        addPayRow(); addPayRow(); addPayRow();
        var pf = document.getElementById('tmPayForm');
        if (pf) pf.addEventListener('submit', function (e) {
            var inputs = pf.querySelectorAll('input[type=file]');
            for (var i = 0; i < inputs.length; i++) { var big = tooBig(inputs[i], MAXB); if (big) { e.preventDefault(); alert('« ' + big + ' » est trop gros : {{ (int) $maxMb }} Mo maximum.'); return; } }
        });
    }

    // Réglages : aperçu de ce qui serait supprimé
    var sf = document.getElementById('tmSetForm');
    if (sf) {
        var days = document.getElementById('tmDays'), prev = document.getElementById('tmPrev'), timer = null;
        function mode() { return sf.querySelector('input[name=retention_mode]:checked').value; }
        function refresh() {
            if (mode() !== 'days') { prev.textContent = ''; return; }
            var n = parseInt(days.value, 10);
            if (!(n >= 1)) { prev.textContent = ''; return; }
            clearTimeout(timer);
            timer = setTimeout(function () {
                fetch(sf.getAttribute('data-preview') + '?days=' + n, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
                    .then(function (r) { return r.json(); })
                    .then(function (j) { prev.textContent = j.n > 0 ? 'Cela supprimerait dès maintenant ' + j.n + ' document' + (j.n > 1 ? 's' : '') + ' (' + j.size + ').' : 'Aucun document actuel ne serait supprimé.'; })
                    .catch(function () { prev.textContent = ''; });
            }, 250);
        }
        days.addEventListener('input', refresh);
        var rs = sf.querySelectorAll('input[name=retention_mode]');
        for (var k = 0; k < rs.length; k++) rs[k].addEventListener('change', refresh);
        days.addEventListener('focus', function () { sf.querySelector('input[value=days]').checked = true; refresh(); });
        sf.addEventListener('submit', function (e) {
            if (mode() === 'days' && !confirm('Les documents de plus de ' + days.value + ' jours (sauf épinglés et bulletins) seront supprimés définitivement, dès aujourd\'hui. Continuer ?')) e.preventDefault();
        });
    }

    // Note ouverte = lue
    var token = (document.querySelector('meta[name=csrf-token]') || {}).content || '';
    var notes = root.querySelectorAll('details.nt[data-readurl]');
    for (var n = 0; n < notes.length; n++) (function (d) {
        d.addEventListener('toggle', function () {
            var url = d.getAttribute('data-readurl');
            if (!d.open || !url) return;
            d.setAttribute('data-readurl', '');
            fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { return r.json(); })
                .then(function (j) {
                    var row = d.closest('.tm-doc'); if (row) { row.classList.remove('unread'); var t = row.querySelector('[data-newtag]'); if (t) t.remove(); }
                    var b = document.getElementById('tmSideBadge');
                    if (b && typeof j.unread === 'number') { b.textContent = j.unread; b.style.display = j.unread > 0 ? '' : 'none'; }
                }).catch(function () {});
        });
    })(notes[n]);
})();
</script>
@endsection
