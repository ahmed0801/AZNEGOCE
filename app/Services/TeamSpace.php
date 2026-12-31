<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Espace équipe : règles d'accès, lu / non lu, conservation automatique et petites fonctions utilitaires.
 *
 * Règles de visibilité d'un document (visibleDocs) :
 *  - dans le dossier « Bulletins de salaire » : seulement le salarié concerné et les comptes « team_payroll » (jamais les modérateurs) ;
 *  - ailleurs : un modérateur (team_space_manage) voit tout ; sinon son auteur, ou toute personne autorisée à la fois
 *    sur le dossier ET sur le document (« tout le monde » ou liste de personnes).
 */
class TeamSpace
{
    const MAX_KB = 20480; // 20 Mo
    private static $readyCache = null;

    public static function ready()
    {
        if (self::$readyCache !== null) return self::$readyCache;
        try {
            self::$readyCache = Schema::hasTable('team_documents') && Schema::hasTable('team_folders')
                && Schema::hasTable('team_acl') && Schema::hasTable('team_reads') && Schema::hasColumn('team_documents', 'recipient_id');
        } catch (\Throwable $e) {
            self::$readyCache = false;
        }
        return self::$readyCache;
    }

    // ── Droits ──
    public static function can($user)
    {
        return $user && method_exists($user, 'hasPermission') && $user->hasPermission('team_space');
    }

    public static function canManage($user)
    {
        return $user && method_exists($user, 'hasPermission') && $user->hasPermission('team_space_manage');
    }

    public static function canPayroll($user)
    {
        return $user && method_exists($user, 'hasPermission') && $user->hasPermission('team_payroll');
    }

    // ── Fichiers ──
    public static function allowedExt()
    {
        return ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'csv', 'ppt', 'pptx', 'txt', 'rtf', 'odt', 'ods',
                'png', 'jpg', 'jpeg', 'gif', 'webp', 'zip'];
    }

    /** Bulletins de salaire : PDF ou image seulement. */
    public static function payslipExt()
    {
        return ['pdf', 'png', 'jpg', 'jpeg'];
    }

    public static function ext($name)
    {
        return strtolower((string) pathinfo((string) $name, PATHINFO_EXTENSION));
    }

    public static function inlineMime($ext)
    {
        $m = ['pdf' => 'application/pdf', 'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
              'gif' => 'image/gif', 'webp' => 'image/webp'];
        return isset($m[$ext]) ? $m[$ext] : null;
    }

    public static function safeName($name)
    {
        $n = preg_replace('/[\x00-\x1F\x7F"\\\\\/:*?<>|;]+/u', ' ', (string) $name);
        $n = trim(preg_replace('/\s+/u', ' ', (string) $n), " .");
        if ($n === '') $n = 'fichier';
        if (function_exists('mb_substr')) $n = mb_substr($n, 0, 150);
        return $n;
    }

    public static function humanSize($b)
    {
        $b = (float) $b;
        if ($b >= 1073741824) return rtrim(rtrim(number_format($b / 1073741824, 2, ',', ''), '0'), ',') . ' Go';
        if ($b >= 1048576) return rtrim(rtrim(number_format($b / 1048576, 1, ',', ''), '0'), ',') . ' Mo';
        if ($b >= 1024) return (int) round($b / 1024) . ' Ko';
        return (int) $b . ' o';
    }

    public static function likeEscape($s)
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], (string) $s);
    }

    public static function icon($kind, $fileName = '')
    {
        if ($kind === 'link') return 'fa-link';
        if ($kind === 'note') return 'fa-sticky-note';
        switch (self::ext($fileName)) {
            case 'pdf': return 'fa-file-pdf';
            case 'doc': case 'docx': case 'odt': case 'rtf': return 'fa-file-word';
            case 'xls': case 'xlsx': case 'ods': case 'csv': return 'fa-file-excel';
            case 'ppt': case 'pptx': return 'fa-file-powerpoint';
            case 'png': case 'jpg': case 'jpeg': case 'gif': case 'webp': return 'fa-file-image';
            case 'zip': return 'fa-file-archive';
            case 'txt': return 'fa-file-alt';
        }
        return 'fa-file';
    }

    public static function monthLabel($ym)
    {
        $mois = ['', 'janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre'];
        if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', (string) $ym, $m)) return '';
        return $mois[(int) $m[2]] . ' ' . $m[1];
    }

    // ── Dossier bulletins ──
    public static function payslipFolderId()
    {
        $id = DB::table('team_folders')->where('kind', 'payslip')->value('id');
        if ($id) return (int) $id;
        return (int) DB::table('team_folders')->insertGetId(['name' => 'Bulletins de salaire', 'kind' => 'payslip', 'restricted' => 0,
            'created_by' => null, 'created_at' => now(), 'updated_at' => now()]);
    }

    // ── Visibilité ──
    /** Requête « documents » (alias d, dossier f) déjà filtrée sur ce que cet utilisateur a le droit de voir. */
    public static function visibleDocs($user)
    {
        $uid = (int) $user->id;
        $manage = self::canManage($user);
        $payroll = self::canPayroll($user);
        $q = DB::table('team_documents as d')->leftJoin('team_folders as f', 'f.id', '=', 'd.folder_id');
        $q->where(function ($w) use ($uid, $manage, $payroll) {
            // bulletins de salaire
            $w->where(function ($p) use ($uid, $payroll) {
                $p->where('f.kind', 'payslip');
                if (!$payroll) $p->where('d.recipient_id', $uid);
            });
            // tout le reste
            $w->orWhere(function ($n) use ($uid, $manage) {
                $n->whereRaw("COALESCE(f.kind, '') <> 'payslip'");
                if ($manage) return;
                $n->where(function ($a) use ($uid) {
                    $a->where('d.created_by', $uid)->orWhere(function ($b) use ($uid) {
                        $b->where(function ($c) use ($uid) {
                            $c->where('d.restricted', 0)
                              ->orWhereRaw("EXISTS (SELECT 1 FROM team_acl ad WHERE ad.type = 'doc' AND ad.entity_id = d.id AND ad.user_id = ?)", [$uid]);
                        })->where(function ($c) use ($uid) {
                            $c->whereNull('d.folder_id')->orWhere('f.restricted', 0)->orWhere('f.created_by', $uid)
                              ->orWhereRaw("EXISTS (SELECT 1 FROM team_acl af WHERE af.type = 'folder' AND af.entity_id = f.id AND af.user_id = ?)", [$uid]);
                        });
                    });
                });
            });
        });
        return $q;
    }

    /** Dossiers que l'utilisateur peut voir (le dossier bulletins est géré à part par le contrôleur). */
    public static function visibleFolders($user)
    {
        $uid = (int) $user->id;
        $q = DB::table('team_folders as f');
        if (self::canManage($user)) return $q;
        return $q->where(function ($w) use ($uid) {
            $w->where('f.kind', 'payslip')->orWhere('f.restricted', 0)->orWhere('f.created_by', $uid)
              ->orWhereRaw("EXISTS (SELECT 1 FROM team_acl af WHERE af.type = 'folder' AND af.entity_id = f.id AND af.user_id = ?)", [$uid]);
        });
    }

    /** Peut-on voir ce dossier (hors bulletins) ? */
    public static function canSeeFolder($user, $folderId)
    {
        return self::visibleFolders($user)->where('f.id', (int) $folderId)->exists();
    }

    /** Comptes pouvant entrer dans l'espace (pour choisir qui voit quoi, ou à qui destiner un bulletin). */
    public static function audienceUsers()
    {
        return DB::table('users')->where(function ($w) {
            $w->where('role', 'master')->orWhereIn('id', function ($s) {
                $s->select('pu.user_id')->from('permission_user as pu')->join('permissions as p', 'p.id', '=', 'pu.permission_id')->where('p.key', 'team_space');
            });
        })->orderBy('name')->get(['id', 'name', 'role']);
    }

    /** Remplace la liste des personnes autorisées ; $userIds = null → tout le monde. */
    public static function setAudience($type, $id, $userIds)
    {
        $table = $type === 'folder' ? 'team_folders' : 'team_documents';
        DB::table('team_acl')->where('type', $type)->where('entity_id', (int) $id)->delete();
        if ($userIds === null) {
            DB::table($table)->where('id', (int) $id)->update(['restricted' => 0]);
            return;
        }
        $valid = array_map('intval', DB::table('users')->whereIn('id', array_map('intval', $userIds))->pluck('id')->all());
        $rows = [];
        foreach (array_unique($valid) as $u) $rows[] = ['type' => $type, 'entity_id' => (int) $id, 'user_id' => $u];
        if ($rows) DB::table('team_acl')->insertOrIgnore($rows);
        DB::table($table)->where('id', (int) $id)->update(['restricted' => 1]);
    }

    /** Lit le champ « Qui peut voir » d'un formulaire : null = tout le monde, sinon la liste d'identifiants. */
    public static function audienceFromInput($request)
    {
        if ($request->input('audience') !== 'users') return null;
        $ids = (array) $request->input('audience_users', []);
        return array_values(array_filter(array_map('intval', $ids)));
    }

    // ── Lu / non lu ──
    public static function markRead($docId, $userId)
    {
        DB::table('team_reads')->insertOrIgnore([['document_id' => (int) $docId, 'user_id' => (int) $userId, 'read_at' => now()]]);
    }

    /** Documents visibles, non écrits par moi et pas encore ouverts : alimente la pastille rouge. */
    public static function unreadQuery($user)
    {
        $uid = (int) $user->id;
        return self::visibleDocs($user)
            ->whereRaw('COALESCE(d.created_by, 0) <> ?', [$uid])
            ->whereRaw('NOT EXISTS (SELECT 1 FROM team_reads r WHERE r.document_id = d.id AND r.user_id = ?)', [$uid]);
    }

    public static function unreadCount($user)
    {
        try {
            if (!$user || !self::can($user) || !self::ready()) return 0;
            return (int) self::unreadQuery($user)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    // ── Conservation automatique ──
    public static function retentionDays()
    {
        $v = (int) AppSettings::get('team_retention_days', '0');
        return $v > 0 ? $v : 0;
    }

    /** Documents à supprimer : plus vieux que $days, non épinglés, hors bulletins de salaire. */
    public static function expiredQuery($days)
    {
        return DB::table('team_documents as d')->leftJoin('team_folders as f', 'f.id', '=', 'd.folder_id')
            ->where('d.pinned', 0)->whereNull('d.recipient_id')
            ->whereRaw("COALESCE(f.kind, '') <> 'payslip'")
            ->where('d.created_at', '<', now()->subDays((int) $days));
    }

    public static function previewExpired($days)
    {
        $r = self::expiredQuery($days)->selectRaw('COUNT(*) as n, COALESCE(SUM(d.file_size), 0) as bytes')->first();
        return ['n' => (int) $r->n, 'bytes' => (int) $r->bytes];
    }

    /** Supprime (définitivement) jusqu'à $limit documents expirés. */
    public static function purge($days, $limit = 500)
    {
        $rows = self::expiredQuery($days)->select('d.id', 'd.file_path', 'd.file_size')->orderBy('d.id')->limit((int) $limit)->get();
        $bytes = 0;
        foreach ($rows as $r) {
            if ($r->file_path) {
                try { Storage::disk('local')->delete($r->file_path); } catch (\Throwable $e) { /* déjà absent */ }
            }
            $bytes += (int) $r->file_size;
        }
        $ids = $rows->pluck('id')->all();
        foreach (array_chunk($ids, 200) as $chunk) {
            DB::table('team_reads')->whereIn('document_id', $chunk)->delete();
            DB::table('team_acl')->where('type', 'doc')->whereIn('entity_id', $chunk)->delete();
            DB::table('team_documents')->whereIn('id', $chunk)->delete();
        }
        return ['n' => count($ids), 'bytes' => $bytes];
    }

    /** Purge au plus une fois par jour, à l'ouverture de l'espace (aucune tâche planifiée nécessaire). */
    public static function purgeIfDue()
    {
        $days = self::retentionDays();
        if ($days <= 0) return null;
        $today = date('Y-m-d');
        if (AppSettings::get('team_purge_last', '') === $today) return null;
        AppSettings::set('team_purge_last', $today);
        $tot = ['n' => 0, 'bytes' => 0];
        for ($i = 0; $i < 10; $i++) {
            $r = self::purge($days, 500);
            $tot['n'] += $r['n']; $tot['bytes'] += $r['bytes'];
            if ($r['n'] < 500) break;
        }
        return $tot;
    }

    public static function storageStats()
    {
        $r = DB::table('team_documents')->where('kind', 'file')->selectRaw('COUNT(*) as n, COALESCE(SUM(file_size), 0) as bytes')->first();
        return ['n' => (int) $r->n, 'bytes' => (int) $r->bytes];
    }
}
