<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Messages du jour visibles par CE client, à l'instant T. Ne lève jamais d'exception (un souci ici ne doit jamais casser l'accueil). */
class PortalAnnouncements
{
    const TONES = ['info', 'important', 'alert', 'good'];

    /** @return array[] [id, title, body, url, label, tone, key] — du plus important au moins important, 3 au plus. */
    public static function forCustomer($customer, $limit = 3)
    {
        try {
            if (!PortalSchema::hasTable('portal_announcements')) return [];
            $now = now();
            $gid = (int) ($customer->discount_group_id ?? 0);
            $rows = DB::table('portal_announcements as a')->where('a.active', 1)
                ->where(function ($q) use ($now) { $q->whereNull('a.starts_at')->orWhere('a.starts_at', '<=', $now); })
                ->where(function ($q) use ($now) { $q->whereNull('a.ends_at')->orWhere('a.ends_at', '>=', $now); })
                ->where(function ($q) use ($gid) {
                    $q->where('a.audience', 'all')->orWhereExists(function ($w) use ($gid) {
                        $w->select(DB::raw(1))->from('portal_announcement_groups as g')->whereColumn('g.announcement_id', 'a.id')->where('g.discount_group_id', $gid);
                    });
                })->get(['a.id', 'a.title', 'a.body', 'a.link_url', 'a.link_label', 'a.tone', 'a.updated_at'])->all();
            $rank = ['alert' => 0, 'important' => 1, 'good' => 2, 'info' => 3];
            usort($rows, function ($a, $b) use ($rank) { return [$rank[$a->tone] ?? 9, -$a->id] <=> [$rank[$b->tone] ?? 9, -$b->id]; });
            $out = [];
            foreach (array_slice($rows, 0, $limit) as $r) {
                $out[] = ['id' => (int) $r->id, 'title' => $r->title, 'body' => (string) $r->body, 'url' => self::safeUrl($r->link_url), 'label' => $r->link_label ?: 'En savoir plus',
                          'tone' => in_array($r->tone, self::TONES, true) ? $r->tone : 'info',
                          'key' => $r->id . '-' . substr(md5($r->title . '|' . $r->body . '|' . $r->updated_at), 0, 8)];   // change quand le message est modifié : il réapparaît chez ceux qui l'avaient fermé
            }
            return $out;
        } catch (\Throwable $e) {
            return [];
        }
    }

    /** Lien relatif au portail (/…) ou http(s) uniquement : jamais javascript:. */
    public static function safeUrl($u)
    {
        $u = trim((string) $u);
        if ($u === '') return null;
        if (preg_match('#^/(?!/)#', $u) || preg_match('#^https?://#i', $u)) return $u;
        return null;
    }
}
