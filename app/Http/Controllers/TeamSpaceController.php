<?php

namespace App\Http\Controllers;

use App\Services\AppSettings;
use App\Services\TeamSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Espace équipe (interne ERP). L'accès est vérifié ICI à chaque requête (permission « team_space »),
 * indépendamment du mode audit de PermissionGuard. Chaque document est relu par TeamSpace::visibleDocs()
 * avant d'être affiché, téléchargé, épinglé, supprimé ou ouvert : un document invisible pour vous « n'existe pas » (404).
 */
class TeamSpaceController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!TeamSpace::can(auth()->user())) {
                abort(403, "Vous n'avez pas accès à l'espace équipe.");
            }
            return $next($request);
        });
    }

    private function back($type, $msg, $params = [])
    {
        return redirect()->route('team.index', $params)->with($type, $msg);
    }

    /** Un document que cet utilisateur a le droit de voir, ou null. */
    private function findDoc($id)
    {
        return TeamSpace::visibleDocs(auth()->user())->where('d.id', (int) $id)->select('d.*', 'f.kind as folder_kind', 'f.name as folder_name')->first();
    }

    // ───────────────────────── Page ─────────────────────────
    public function index(Request $request)
    {
        $user = auth()->user();
        $uid = (int) $user->id;
        $manage = TeamSpace::canManage($user);
        $payroll = TeamSpace::canPayroll($user);
        $q = trim((string) $request->query('q', ''));
        $data = ['ready' => TeamSpace::ready(), 'q' => $q, 'canManage' => $manage, 'canPayroll' => $payroll, 'uid' => $uid, 'maxMb' => $this->maxMb()];
        if (!$data['ready']) return view('team.index', $data);

        $purged = null;
        try { $purged = TeamSpace::purgeIfDue(); } catch (\Throwable $e) { report($e); }

        $payslipId = TeamSpace::payslipFolderId();
        $like = '%' . TeamSpace::likeEscape($q) . '%';
        $filter = $request->query('filtre') === 'nonlus' ? 'nonlus' : '';

        // Compteurs par dossier (selon ce que JE peux voir)
        $counts = TeamSpace::visibleDocs($user)->select('d.folder_id', DB::raw('COUNT(*) as c'))->groupBy('d.folder_id')->pluck('c', 'folder_id')->all();
        $unreadBy = TeamSpace::unreadQuery($user)->select('d.folder_id', DB::raw('COUNT(*) as c'))->groupBy('d.folder_id')->pluck('c', 'folder_id')->all();
        $unreadTotal = (int) array_sum($unreadBy);
        $totalDocs = (int) array_sum($counts);
        $noFolder = (int) (isset($counts['']) ? $counts[''] : 0);

        $folders = TeamSpace::visibleFolders($user)->select('f.*')->orderBy('f.name')->get()->filter(function ($f) use ($payroll, $counts) {
            return $f->kind !== 'payslip' || $payroll || (isset($counts[$f->id]) && $counts[$f->id] > 0);
        })->sortBy(function ($f) { return ($f->kind === 'payslip' ? '0' : '1') . mb_strtolower($f->name); })->values();

        // Documents
        $folderParam = $request->query('dossier');
        $activeFolder = null;
        $docs = TeamSpace::visibleDocs($user)
            ->leftJoin('users as u', 'u.id', '=', 'd.created_by')
            ->leftJoin('users as r', 'r.id', '=', 'd.recipient_id')
            ->select('d.*', 'u.name as author', 'r.name as recipient_name', 'f.name as folder_name', 'f.kind as folder_kind', 'f.restricted as folder_restricted',
                DB::raw('(SELECT COUNT(*) FROM team_reads r1 WHERE r1.document_id = d.id AND r1.user_id = ' . $uid . ') as is_read'),
                DB::raw('(SELECT COUNT(*) FROM team_reads r2 WHERE r2.document_id = d.id) as reads_count'),
                DB::raw('(SELECT MAX(r3.read_at) FROM team_reads r3 WHERE r3.document_id = d.id AND r3.user_id = d.recipient_id) as recipient_read_at'));
        if ($folderParam === '0') {
            $docs->whereNull('d.folder_id'); $activeFolder = 0;
        } elseif ($folderParam !== null && ctype_digit((string) $folderParam)) {
            $docs->where('d.folder_id', (int) $folderParam); $activeFolder = (int) $folderParam;
        }
        $inPayslips = $activeFolder === $payslipId;
        $employee = 0;
        if ($payroll && $inPayslips && ctype_digit((string) $request->query('salarie', ''))) {
            $employee = (int) $request->query('salarie');
            $docs->where('d.recipient_id', $employee);
        }
        if ($filter === 'nonlus') {
            $docs->whereRaw('COALESCE(d.created_by, 0) <> ?', [$uid])
                 ->whereRaw('NOT EXISTS (SELECT 1 FROM team_reads rn WHERE rn.document_id = d.id AND rn.user_id = ?)', [$uid]);
        }
        if ($q !== '') {
            $docs->where(function ($w) use ($like) {
                $w->whereRaw('d.title LIKE ?', [$like])->orWhereRaw('d.description LIKE ?', [$like])
                  ->orWhereRaw('d.file_name LIKE ?', [$like])->orWhereRaw('r.name LIKE ?', [$like]);
            });
        }
        $docs->orderByDesc('d.pinned');
        if ($inPayslips) $docs->orderByDesc('d.period');
        $docs = $docs->orderByDesc('d.id')->paginate(30)->appends($request->query());

        // Qui peut voir quoi (pour afficher le cadenas et préremplir « Gérer l'accès »)
        $docAud = []; $folderAud = [];
        $ids = collect($docs->items())->pluck('id')->all();
        if ($ids) {
            foreach (DB::table('team_acl')->where('type', 'doc')->whereIn('entity_id', $ids)->get() as $a) $docAud[$a->entity_id][] = (int) $a->user_id;
        }
        $fids = $folders->pluck('id')->all();
        if ($fids) {
            foreach (DB::table('team_acl')->where('type', 'folder')->whereIn('entity_id', $fids)->get() as $a) $folderAud[$a->entity_id][] = (int) $a->user_id;
        }

        $retention = TeamSpace::retentionDays();
        $extra = [];
        if ($manage) {
            $extra['stats'] = TeamSpace::storageStats();
            $extra['preview'] = $retention > 0 ? TeamSpace::previewExpired($retention) : null;
        }

        return view('team.index', $data + $extra + [
            'folders' => $folders, 'counts' => $counts, 'unreadBy' => $unreadBy, 'unreadTotal' => $unreadTotal, 'totalDocs' => $totalDocs,
            'noFolder' => $noFolder, 'activeFolder' => $activeFolder, 'docs' => $docs, 'filter' => $filter, 'payslipId' => $payslipId,
            'inPayslips' => $inPayslips, 'employee' => $employee, 'audUsers' => TeamSpace::audienceUsers(),
            'docAud' => $docAud, 'folderAud' => $folderAud, 'retention' => $retention, 'purged' => $purged,
        ]);
    }

    // ───────────────────────── Dossiers ─────────────────────────
    public function folderStore(Request $request)
    {
        if (!TeamSpace::ready()) return $this->back('error', "Lancez d'abord « php artisan migrate ».");
        $name = $this->cleanFolderName($request->input('name'));
        if ($name === '') return $this->back('error', 'Donnez un nom au dossier.');
        $existing = DB::table('team_folders')->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
        if ($existing) {
            return $this->back('error', 'Un dossier « ' . $name . ' » existe déjà.');
        }
        $id = (int) DB::table('team_folders')->insertGetId(['name' => $name, 'kind' => null, 'restricted' => 0, 'created_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now()]);
        TeamSpace::setAudience('folder', $id, TeamSpace::audienceFromInput($request));
        return $this->back('success', 'Dossier « ' . $name . ' » créé.', ['dossier' => $id]);
    }

    public function folderDestroy($id)
    {
        if (!TeamSpace::canManage(auth()->user())) return $this->back('error', "Seuls les modérateurs peuvent supprimer un dossier.");
        $f = DB::table('team_folders')->where('id', (int) $id)->first();
        if (!$f) return $this->back('success', 'Dossier supprimé.');
        if ($f->kind === 'payslip') return $this->back('error', 'Le dossier des bulletins de salaire ne peut pas être supprimé.');
        DB::transaction(function () use ($f) {
            DB::table('team_documents')->where('folder_id', $f->id)->update(['folder_id' => null]);
            DB::table('team_acl')->where('type', 'folder')->where('entity_id', $f->id)->delete();
            DB::table('team_folders')->where('id', $f->id)->delete();
        });
        return $this->back('success', 'Dossier supprimé ; ses documents sont passés dans « Sans dossier ».');
    }

    // ───────────────────────── Documents ─────────────────────────
    public function docStore(Request $request)
    {
        if (!TeamSpace::ready()) return $this->back('error', "Lancez d'abord « php artisan migrate ».");
        $user = auth()->user();
        $kind = $request->input('kind');
        if (!in_array($kind, ['file', 'link', 'note'], true)) $kind = 'file';

        $rules = ['title' => 'nullable|string|max:150', 'description' => 'nullable|string|max:5000'];
        if ($kind === 'link') {
            $rules['url'] = ['required', 'string', 'max:500', 'regex:#^https?://[^\s]+$#i'];
        } elseif ($kind === 'note') {
            $rules['title'] = 'required|string|max:150';
            $rules['description'] = 'required|string|max:5000';
        } else {
            $rules['files'] = 'required|array|max:20';
            $rules['files.*'] = 'file|max:' . TeamSpace::MAX_KB;
        }
        $lim = ini_get('upload_max_filesize');
        $v = validator($request->all(), $rules, [
            'files.required' => 'Choisissez au moins un fichier.', 'files.max' => '20 fichiers à la fois au maximum.',
            'files.*.file' => "Un fichier n'a pas pu être envoyé : il dépasse la limite du serveur ($lim).",
            'files.*.uploaded' => "Un fichier n'a pas pu être envoyé : il dépasse la limite du serveur ($lim).",
            'files.*.max' => 'Fichier trop gros : ' . $this->maxMb() . ' Mo maximum.',
            'url.required' => "Indiquez l'adresse du lien.", 'url.regex' => "L'adresse doit commencer par http:// ou https://.",
            'title.required' => 'Donnez un titre.', 'description.required' => 'Écrivez le texte de la note.',
        ]);
        if ($v->fails()) return $this->back('error', $v->errors()->first());

        // Dossier
        $folderId = null;
        $newFolder = $this->cleanFolderName($request->input('new_folder'));
        if ($newFolder !== '') {
            $folderId = $this->folderIdByName($newFolder);
        } else {
            $fid = $request->input('folder_id');
            if ($fid !== null && $fid !== '') {
                $f = DB::table('team_folders')->where('id', (int) $fid)->first();
                if (!$f || $f->kind === 'payslip' || !TeamSpace::canSeeFolder($user, $f->id)) {
                    return $this->back('error', "Ce dossier n'est pas disponible.");
                }
                $folderId = (int) $f->id;
            }
        }
        $audience = TeamSpace::audienceFromInput($request);
        $base = ['kind' => $kind, 'description' => trim((string) $request->input('description')) ?: null, 'url' => null, 'file_path' => null,
                 'file_name' => null, 'file_size' => null, 'pinned' => 0, 'downloads' => 0, 'folder_id' => $folderId, 'restricted' => 0,
                 'created_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now()];
        $title = trim((string) $request->input('title'));
        $made = [];

        if ($kind === 'link') {
            $row = $base; $row['url'] = trim($request->input('url'));
            $row['title'] = $title !== '' ? $title : Str::limit(preg_replace('#^https?://(www\.)?#i', '', $row['url']), 150, '');
            $made[] = $row;
        } elseif ($kind === 'note') {
            $row = $base; $row['title'] = $title;
            $made[] = $row;
        } else {
            $files = $request->file('files');
            foreach ((array) $files as $file) {
                $ext = TeamSpace::ext($file->getClientOriginalName());
                if (!in_array($ext, TeamSpace::allowedExt(), true)) {
                    return $this->back('error', "Type de fichier non accepté (« ." . $ext . " »). Acceptés : " . implode(', ', TeamSpace::allowedExt()) . '.');
                }
            }
            foreach ((array) $files as $file) {
                $ext = TeamSpace::ext($file->getClientOriginalName());
                $stored = Storage::disk('local')->putFileAs('team', $file, Str::random(40) . '.' . $ext);
                if (!$stored) return $this->back('error', "Enregistrement impossible (droits d'écriture sur storage/app ?).");
                $row = $base;
                $row['file_path'] = $stored;
                $row['file_name'] = TeamSpace::safeName($file->getClientOriginalName());
                $row['file_size'] = (int) $file->getSize();
                $row['title'] = (count((array) $files) === 1 && $title !== '') ? $title : Str::limit(pathinfo($row['file_name'], PATHINFO_FILENAME), 150, '');
                $made[] = $row;
            }
        }

        foreach ($made as $row) {
            $id = (int) DB::table('team_documents')->insertGetId($row);
            TeamSpace::markRead($id, auth()->id());
            if ($audience !== null) TeamSpace::setAudience('doc', $id, $audience);
        }
        $msg = count($made) > 1 ? count($made) . ' documents ajoutés.' : 'Ajouté : « ' . $made[0]['title'] . ' ».';
        return $this->back('success', $msg, $folderId ? ['dossier' => $folderId] : []);
    }

    /** Bulletins de salaire : un fichier par salarié, pour un mois donné. */
    public function payslipStore(Request $request)
    {
        if (!TeamSpace::canPayroll(auth()->user())) return $this->back('error', "Vous n'avez pas l'autorisation de gérer les bulletins de salaire.");
        if (!TeamSpace::ready()) return $this->back('error', "Lancez d'abord « php artisan migrate ».");
        $period = (string) $request->input('period');
        if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $period)) return $this->back('error', 'Choisissez le mois du bulletin.');
        $folderId = TeamSpace::payslipFolderId();
        $users = (array) $request->input('payslip_user', []);
        $files = (array) $request->file('payslip_file', []);
        $withAccess = TeamSpace::audienceUsers()->pluck('id')->map(function ($i) { return (int) $i; })->all();
        $max = min(TeamSpace::MAX_KB * 1024, $this->maxMb() * 1048576);

        $ok = 0; $errors = []; $noAccess = [];
        foreach ($users as $k => $userId) {
            $file = isset($files[$k]) ? $files[$k] : null;
            if (!$file) continue; // ligne sans fichier
            $u = DB::table('users')->where('id', (int) $userId)->first();
            if (!$u) { $errors[] = 'Ligne ' . ((int) $k + 1) . " : choisissez le salarié."; continue; }
            if (!$file->isValid()) { $errors[] = $u->name . " : le fichier n'a pas pu être envoyé (limite du serveur : " . ini_get('upload_max_filesize') . ')'; continue; }
            $ext = TeamSpace::ext($file->getClientOriginalName());
            if (!in_array($ext, TeamSpace::payslipExt(), true)) { $errors[] = $u->name . ' : seuls les PDF et images (png, jpg) sont acceptés.'; continue; }
            if ($file->getSize() > $max) { $errors[] = $u->name . ' : fichier trop gros.'; continue; }
            $stored = Storage::disk('local')->putFileAs('team/payslips', $file, Str::random(40) . '.' . $ext);
            if (!$stored) { $errors[] = $u->name . " : enregistrement impossible."; continue; }
            DB::table('team_documents')->insert([
                'folder_id' => $folderId, 'kind' => 'file', 'title' => 'Bulletin de salaire ' . TeamSpace::monthLabel($period),
                'description' => null, 'url' => null, 'file_path' => $stored, 'file_name' => TeamSpace::safeName('Bulletin ' . $period . ' ' . $u->name . '.' . $ext),
                'file_size' => (int) $file->getSize(), 'pinned' => 0, 'downloads' => 0, 'restricted' => 0, 'recipient_id' => (int) $u->id, 'period' => $period,
                'created_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            $ok++;
            if (!in_array((int) $u->id, $withAccess, true)) $noAccess[$u->name] = 1;
        }
        if ($ok === 0) return $this->back('error', $errors ? implode(' · ', $errors) : 'Choisissez au moins un fichier.', ['dossier' => $folderId]);
        $msg = $ok . ' bulletin' . ($ok > 1 ? 's' : '') . ' ajouté' . ($ok > 1 ? 's' : '') . '.';
        if ($noAccess) $msg .= ' Attention : ' . implode(', ', array_keys($noAccess)) . " n'a pas encore l'accès à l'espace équipe (page Utilisateurs & autorisations) et ne verra pas son bulletin.";
        if ($errors) $msg .= ' Non ajoutés : ' . implode(' · ', $errors);
        return $this->back($errors || $noAccess ? 'error' : 'success', $msg, ['dossier' => $folderId]);
    }

    public function docFile(Request $request, $id)
    {
        $d = $this->findDoc($id);
        if (!$d || $d->kind !== 'file' || !$d->file_path || !Storage::disk('local')->exists($d->file_path)) abort(404, 'Fichier introuvable.');
        TeamSpace::markRead($d->id, auth()->id());
        DB::table('team_documents')->where('id', $d->id)->increment('downloads');
        $path = Storage::disk('local')->path($d->file_path);
        $inline = TeamSpace::inlineMime(TeamSpace::ext($d->file_name));
        $name = TeamSpace::safeName($d->file_name);
        $headers = ['X-Content-Type-Options' => 'nosniff', 'Cache-Control' => 'private, no-store'];
        if ($inline && !$request->query('dl')) {
            return response()->file($path, $headers + ['Content-Type' => $inline, 'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $name) . '"']);
        }
        return response()->download($path, $name, $headers + ['Content-Type' => 'application/octet-stream']);
    }

    /** Ouvre un lien en le marquant comme lu. L'adresse vient de la base (jamais de l'URL demandée). */
    public function docGo($id)
    {
        $d = $this->findDoc($id);
        if (!$d || $d->kind !== 'link' || !preg_match('#^https?://[^\s]+$#i', (string) $d->url)) abort(404);
        TeamSpace::markRead($d->id, auth()->id());
        return redirect()->away($d->url);
    }

    public function docRead(Request $request, $id)
    {
        $d = $this->findDoc($id);
        if ($d) TeamSpace::markRead($d->id, auth()->id());
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['ok' => (bool) $d, 'unread' => TeamSpace::unreadCount(auth()->user())]);
        }
        return redirect()->back();
    }

    public function readAll()
    {
        $uid = (int) auth()->id();
        $ids = TeamSpace::unreadQuery(auth()->user())->limit(5000)->pluck('d.id')->all();
        foreach (array_chunk($ids, 500) as $chunk) {
            $rows = [];
            foreach ($chunk as $i) $rows[] = ['document_id' => (int) $i, 'user_id' => $uid, 'read_at' => now()];
            DB::table('team_reads')->insertOrIgnore($rows);
        }
        return $this->back('success', count($ids) . ' document' . (count($ids) > 1 ? 's' : '') . ' marqué' . (count($ids) > 1 ? 's' : '') . ' comme lu' . (count($ids) > 1 ? 's' : '') . '.');
    }

    public function docPin($id)
    {
        if (!TeamSpace::canManage(auth()->user())) return $this->back('error', 'Seuls les modérateurs peuvent épingler.');
        $d = $this->findDoc($id);
        if ($d && $d->folder_kind !== 'payslip') DB::table('team_documents')->where('id', $d->id)->update(['pinned' => $d->pinned ? 0 : 1]);
        return redirect()->back();
    }

    public function docDestroy($id)
    {
        $d = $this->findDoc($id);
        if (!$d) return redirect()->back();
        $isPayslip = $d->folder_kind === 'payslip' || $d->recipient_id;
        $allowed = $isPayslip ? TeamSpace::canPayroll(auth()->user())
                              : ((int) $d->created_by === (int) auth()->id() || TeamSpace::canManage(auth()->user()));
        if (!$allowed) return $this->back('error', $isPayslip ? 'Seuls les comptes autorisés aux bulletins de salaire peuvent en supprimer.' : 'Vous ne pouvez supprimer que vos propres documents.');
        if ($d->file_path) {
            try { Storage::disk('local')->delete($d->file_path); } catch (\Throwable $e) { /* déjà absent */ }
        }
        DB::transaction(function () use ($d) {
            DB::table('team_reads')->where('document_id', $d->id)->delete();
            DB::table('team_acl')->where('type', 'doc')->where('entity_id', $d->id)->delete();
            DB::table('team_documents')->where('id', $d->id)->delete();
        });
        return redirect()->back()->with('success', 'Document supprimé.');
    }

    /** Qui peut voir ce document ou ce dossier. */
    public function aclUpdate(Request $request)
    {
        $user = auth()->user();
        $type = $request->input('type') === 'folder' ? 'folder' : 'doc';
        $id = (int) $request->input('id');
        if ($type === 'doc') {
            $d = $this->findDoc($id);
            if (!$d || $d->folder_kind === 'payslip' || $d->recipient_id) return $this->back('error', 'Accès impossible à modifier.');
            $owner = (int) $d->created_by === (int) $user->id;
        } else {
            $f = TeamSpace::visibleFolders($user)->where('f.id', $id)->first();
            if (!$f || $f->kind === 'payslip') return $this->back('error', 'Accès impossible à modifier.');
            $owner = (int) $f->created_by === (int) $user->id;
        }
        if (!$owner && !TeamSpace::canManage($user)) return $this->back('error', "Seul l'auteur ou un modérateur peut modifier qui voit cet élément.");
        TeamSpace::setAudience($type, $id, TeamSpace::audienceFromInput($request));
        return redirect()->back()->with('success', 'Accès mis à jour.');
    }

    // ───────────────────────── Réglages (modérateurs) ─────────────────────────
    public function settingsSave(Request $request)
    {
        if (!TeamSpace::canManage(auth()->user())) return $this->back('error', 'Réservé aux modérateurs.');
        $never = $request->input('retention_mode') !== 'days';
        $days = (int) $request->input('retention_days');
        if (!$never && ($days < 1 || $days > 3650)) return $this->back('error', 'Indiquez un nombre de jours entre 1 et 3650, ou choisissez « Jamais ».');
        AppSettings::set('team_retention_days', $never ? '0' : (string) $days);
        AppSettings::set('team_purge_last', '');
        return $this->back('success', $never ? 'Conservation illimitée : plus aucune suppression automatique.'
            : "Suppression automatique activée : les documents de plus de $days jours seront supprimés (sauf épinglés et bulletins de salaire).");
    }

    public function retentionPreview(Request $request)
    {
        if (!TeamSpace::canManage(auth()->user())) abort(403);
        $days = (int) $request->query('days');
        if ($days < 1 || $days > 3650) return response()->json(['n' => 0, 'size' => '0 o']);
        $p = TeamSpace::previewExpired($days);
        return response()->json(['n' => $p['n'], 'size' => TeamSpace::humanSize($p['bytes'])]);
    }

    // ───────────────────────── Aides ─────────────────────────
    private function cleanFolderName($n)
    {
        $n = trim(preg_replace('/\s+/u', ' ', strip_tags((string) $n)));
        return mb_substr($n, 0, 80);
    }

    /** Dossier de ce nom (créé ouvert à tous s'il n'existe pas). Le dossier des bulletins n'est jamais renvoyé. */
    private function folderIdByName($name)
    {
        $f = DB::table('team_folders')->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->where(function ($w) { $w->whereNull('kind')->orWhere('kind', '<>', 'payslip'); })->first();
        if ($f && TeamSpace::canSeeFolder(auth()->user(), $f->id)) return (int) $f->id;
        if ($f) return null;
        return (int) DB::table('team_folders')->insertGetId(['name' => $name, 'kind' => null, 'restricted' => 0, 'created_by' => auth()->id(), 'created_at' => now(), 'updated_at' => now()]);
    }

    /** Limite réelle d'envoi : plus petit de notre plafond et des réglages PHP. */
    private function maxMb()
    {
        $toMb = function ($v) {
            $v = trim((string) $v); if ($v === '') return 0;
            $n = (float) $v; $u = strtolower(substr($v, -1));
            if ($u === 'g') return $n * 1024;
            if ($u === 'm') return $n;
            if ($u === 'k') return $n / 1024;
            return $n / 1048576;
        };
        $caps = array_filter([TeamSpace::MAX_KB / 1024, $toMb(ini_get('upload_max_filesize')), $toMb(ini_get('post_max_size'))]);
        return max(1, (int) floor(min($caps)));
    }
}
