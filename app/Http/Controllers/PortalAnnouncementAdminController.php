<?php

namespace App\Http\Controllers;

use App\Models\DiscountGroup;
use App\Services\PortalAnnouncements;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** « Message du jour » du portail (ERP) : création, programmation, ciblage, activation. */
class PortalAnnouncementAdminController extends Controller
{
    public function index()
    {
        return view('b2b_announcements');
    }

    private function state($r)
    {
        $now = now()->toDateTimeString();
        if (!$r->active) return 'off';
        if ($r->starts_at && $r->starts_at > $now) return 'soon';
        if ($r->ends_at && $r->ends_at < $now) return 'ended';
        return 'live';
    }

    private function fmt($d)
    {
        return $d ? date('Y-m-d\TH:i', strtotime($d)) : '';
    }

    public function data()
    {
        $gn = DB::table('portal_announcement_groups')->get()->groupBy('announcement_id');
        $rows = DB::table('portal_announcements')->orderByDesc('id')->limit(200)->get()->map(function ($r) use ($gn) {
            return ['id' => (int) $r->id, 'title' => $r->title, 'body' => (string) $r->body, 'link_url' => (string) $r->link_url, 'link_label' => (string) $r->link_label, 'tone' => $r->tone,
                    'starts_at' => $this->fmt($r->starts_at), 'ends_at' => $this->fmt($r->ends_at), 'audience' => $r->audience, 'active' => (bool) $r->active, 'state' => $this->state($r),
                    'group_ids' => isset($gn[$r->id]) ? $gn[$r->id]->pluck('discount_group_id')->map(function ($v) { return (int) $v; })->all() : []];
        })->all();
        $groups = DiscountGroup::where('type', DiscountGroup::TYPE_CLIENT)->orderBy('name')->get(['id', 'name'])->map(function ($g) { return ['id' => (int) $g->id, 'name' => $g->name]; })->all();
        // liens proposés : chemins du portail tels que le client les utilise (sous-domaine en production, /portail en local)
        $links = [];
        foreach (['Catalogue' => 'portal.catalog', 'Promotions' => 'portal.promotions', 'Demander un devis' => 'portal.quote.new', 'Mes commandes' => 'portal.orders', 'Mes devis' => 'portal.quotes'] as $label => $name) {
            try { $links[] = ['label' => $label, 'url' => route($name, [], false)]; } catch (\Throwable $e) { }
        }
        return response()->json(['rows' => $rows, 'groups' => $groups, 'links' => $links]);
    }

    public function save(Request $request, $id = null)
    {
        $v = $request->validate([
            'title' => 'required|string|max:120', 'body' => 'nullable|string|max:600', 'link_url' => 'nullable|string|max:255', 'link_label' => 'nullable|string|max:60',
            'tone' => 'required|in:info,important,alert,good', 'starts_at' => 'nullable|date', 'ends_at' => 'nullable|date|after_or_equal:starts_at',
            'audience' => 'required|in:all,groups', 'group_ids' => 'nullable|array', 'group_ids.*' => 'integer', 'active' => 'nullable|boolean',
        ]);
        if (!empty($v['link_url']) && PortalAnnouncements::safeUrl($v['link_url']) === null) {
            return response()->json(['message' => "Lien invalide : commencez par / (page du portail, ex. /portail/promotions) ou https://"], 422);
        }
        if ($v['audience'] === 'groups' && empty($v['group_ids'])) {
            return response()->json(['message' => 'Choisissez au moins un groupe de clients, ou « Tous les clients ».'], 422);
        }
        $data = ['title' => trim($v['title']), 'body' => $v['body'] ?? null, 'link_url' => $v['link_url'] ?: null, 'link_label' => ($v['link_label'] ?? '') ?: null, 'tone' => $v['tone'],
                 'starts_at' => !empty($v['starts_at']) ? date('Y-m-d H:i:s', strtotime($v['starts_at'])) : null, 'ends_at' => !empty($v['ends_at']) ? date('Y-m-d H:i:s', strtotime($v['ends_at'])) : null,
                 'audience' => $v['audience'], 'active' => array_key_exists('active', $v) ? (int) $v['active'] : 1, 'updated_at' => now()];
        DB::transaction(function () use ($id, $data, $v, &$newId) {
            if ($id) { DB::table('portal_announcements')->where('id', $id)->update($data); $newId = (int) $id; }
            else { $data['created_at'] = now(); $newId = (int) DB::table('portal_announcements')->insertGetId($data); }
            DB::table('portal_announcement_groups')->where('announcement_id', $newId)->delete();
            if ($v['audience'] === 'groups') {
                foreach (array_unique($v['group_ids']) as $g) { DB::table('portal_announcement_groups')->insert(['announcement_id' => $newId, 'discount_group_id' => (int) $g]); }
            }
        });
        return response()->json(['ok' => true, 'id' => $newId]);
    }

    public function toggle($id)
    {
        $r = DB::table('portal_announcements')->where('id', $id)->first();
        abort_unless($r, 404);
        DB::table('portal_announcements')->where('id', $id)->update(['active' => $r->active ? 0 : 1, 'updated_at' => now()]);
        return response()->json(['ok' => true]);
    }

    public function destroy($id)
    {
        DB::table('portal_announcement_groups')->where('announcement_id', $id)->delete();
        DB::table('portal_announcements')->where('id', $id)->delete();
        return response()->json(['ok' => true]);
    }
}
