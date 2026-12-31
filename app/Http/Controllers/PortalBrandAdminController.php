<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

/** « Marques vedettes » du portail : choix des marques, logo, ordre d'affichage, affichage on/off. */
class PortalBrandAdminController extends Controller
{
    const DIR = 'uploads/b2b/brands';
    const IMG_DIR = 'uploads/b2b/brands';   // même dossier que les logos (déjà inscriptible) ; fichiers préfixés sc_

    public function index()
    {
        return view('b2b_brands');
    }

    private function forget()
    {
        Cache::forget('portal_featured_brands_v1');
        Cache::forget('portal_featured_brands_v2');
        Cache::forget('portal_featured_brands_v3');
        Cache::forget('portal_featured_brands_v4');
    }

    private function rows()
    {
        $n = DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->selectRaw('brand_id, COUNT(*) as n')->groupBy('brand_id')->pluck('n', 'brand_id')->all();
        $cat = DB::table('item_categories')->pluck('name', 'id')->all();
        $sub = []; try { $sub = DB::table('item_subcategories')->pluck('name', 'id')->all(); } catch (\Throwable $e) { }
        $sc = [];
        $pc = \App\Services\PortalShortcutItems::ready() ? DB::table('portal_brand_shortcut_items')->selectRaw('shortcut_id, COUNT(*) as n')->groupBy('shortcut_id')->pluck('n', 'shortcut_id')->all() : [];
        $bn = DB::table('brands')->pluck('name', 'id')->all();
        $hasX = \Illuminate\Support\Facades\Schema::hasColumn('portal_brand_shortcuts', 'extra_brand_ids');
        foreach (DB::table('portal_brand_shortcuts')->orderBy('position')->orderBy('id')->get() as $r) {
            $extra = $hasX ? $this->idList($r->extra_brand_ids) : [];
            $sc[$r->brand_id][] = [
                'id' => (int) $r->id, 'title' => (string) $r->title, 'active' => (bool) $r->active, 'pins' => (int) ($pc[$r->id] ?? 0),
                'extra' => array_map(function ($i) use ($bn) { return ['id' => (int) $i, 'name' => $bn[$i] ?? ('#' . $i)]; }, $extra),
                'image' => ($hasX && $r->image_path) ? asset($r->image_path) : null, 'image_mode' => $hasX && in_array($r->image_mode, ['image', 'none'], true) ? $r->image_mode : 'logo',
                'category' => $r->category_id !== null ? (string) $r->category_id : '', 'category_name' => $r->category_id !== null ? ($cat[$r->category_id] ?? '') : '',
                'sub' => $r->subcategory_id !== null ? (string) $r->subcategory_id : '', 'sub_name' => $r->subcategory_id !== null ? ($sub[$r->subcategory_id] ?? '') : '',
                'ref' => (string) $r->ref_q, 'refm' => $r->ref_mode === 'contains' ? 'contains' : 'starts',
                'desc' => (string) $r->desc_q, 'descm' => $r->desc_mode === 'starts' ? 'starts' : 'contains', 'top' => (int) $r->top_n,
            ];
        }
        $rows = DB::table('portal_featured_brands as f')->join('brands as b', 'b.id', '=', 'f.brand_id')->orderBy('f.position')->orderBy('b.name')
            ->get(['f.id', 'f.brand_id', 'f.logo_path', 'f.position', 'f.active', 'b.name']);
        return $rows->map(function ($r) use ($n, $sc) {
            return ['id' => (int) $r->id, 'brand_id' => (int) $r->brand_id, 'name' => $r->name, 'logo' => $r->logo_path ? asset($r->logo_path) : null, 'active' => (bool) $r->active,
                'items' => (int) ($n[$r->brand_id] ?? 0), 'shortcuts' => $sc[$r->brand_id] ?? []];
        })->all();
    }

    /** « 12, 45,x » -> ['12','45'] (identifiants numériques uniques). */
    private function idList($v)
    {
        $o = [];
        foreach (explode(',', (string) $v) as $x) { $x = trim($x); if ($x !== '' && ctype_digit($x) && !in_array($x, $o, true)) $o[] = $x; }
        return $o;
    }

    public function data()
    {
        $used = DB::table('portal_featured_brands')->pluck('brand_id')->all();
        $n = DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->selectRaw('brand_id, COUNT(*) as n')->groupBy('brand_id')->pluck('n', 'brand_id')->all();
        $avail = DB::table('brands')->orderBy('name')->get(['id', 'name'])->filter(function ($b) use ($used) { return !in_array($b->id, $used); })
            ->map(function ($b) use ($n) { return ['id' => (int) $b->id, 'name' => $b->name, 'items' => (int) ($n[$b->id] ?? 0)]; })->values()->all();
        $all = DB::table('brands')->orderBy('name')->get(['id', 'name'])->filter(function ($b) use ($n) { return !empty($n[$b->id]); })
            ->map(function ($b) use ($n) { return ['id' => (int) $b->id, 'name' => $b->name, 'items' => (int) $n[$b->id]]; })->values()->all();
        return response()->json(['rows' => $this->rows(), 'available' => $avail, 'all_brands' => $all]);
    }

    /** Familles / sous-familles des articles actifs de la marque (pour régler le raccourci). */
    public function families(Request $request, $brandId)
    {
        $ids = array_merge([(string) (int) $brandId], $this->idList($request->query('brands')));
        return response()->json(['families' => (new \App\Services\PortalCatalogService())->brandFamiliesMulti(array_slice($ids, 0, 13))]);
    }

    public function add(Request $request)
    {
        $request->validate(['brand_id' => 'required|integer|exists:brands,id']);
        if (!DB::table('portal_featured_brands')->where('brand_id', $request->brand_id)->exists()) {
            DB::table('portal_featured_brands')->insert(['brand_id' => (int) $request->brand_id, 'position' => (int) DB::table('portal_featured_brands')->max('position') + 1, 'active' => 1, 'created_at' => now(), 'updated_at' => now()]);
        }
        $this->forget();
        return response()->json(['ok' => true]);
    }

    /** Ajoute en un clic les marques qui ont le plus d'articles actifs (point de départ). */
    public function auto()
    {
        $used = DB::table('portal_featured_brands')->pluck('brand_id')->all();
        $top = DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->selectRaw('brand_id, COUNT(*) as n')->groupBy('brand_id')->orderByDesc('n')->limit(24)->pluck('brand_id')->all();
        $pos = (int) DB::table('portal_featured_brands')->max('position'); $added = 0;
        foreach ($top as $bid) {
            if ($added >= 12) break;
            if (in_array($bid, $used)) continue;
            DB::table('portal_featured_brands')->insert(['brand_id' => $bid, 'position' => ++$pos, 'active' => 1, 'created_at' => now(), 'updated_at' => now()]);
            $added++;
        }
        $this->forget();
        return response()->json(['ok' => true, 'added' => $added]);
    }

    public function save(Request $request, $id)
    {
        $request->validate(['logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1536', 'active' => 'nullable|boolean']);
        $row = DB::table('portal_featured_brands')->where('id', $id)->first();
        abort_unless($row, 404);
        $upd = ['updated_at' => now()];
        if ($request->has('active')) $upd['active'] = $request->boolean('active') ? 1 : 0;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $dir = public_path(self::DIR);
            if (!File::isDirectory($dir)) File::makeDirectory($dir, 0775, true);
            $name = 'brand_' . $row->brand_id . '_' . time() . '.' . strtolower($file->getClientOriginalExtension());
            $file->move($dir, $name);
            $this->dropLogo($row->logo_path);
            $upd['logo_path'] = self::DIR . '/' . $name;
        }
        if ($request->boolean('remove_logo') && !$request->hasFile('logo')) {
            $this->dropLogo($row->logo_path);
            $upd['logo_path'] = null;
        }
        DB::table('portal_featured_brands')->where('id', $id)->update($upd);
        $this->forget();
        return response()->json(['ok' => true]);
    }

    /** Crée ($sid vide) ou modifie un raccourci : titre (vide = nom de la marque) + filtres préréglés. $id = id de la ligne « marque vedette ». */
    public function shortcutSave(Request $request, $id, $sid = null)
    {
        $request->validate([
            'title' => 'nullable|string|max:80', 'category_id' => 'nullable|string|max:20', 'subcategory_id' => 'nullable|integer',
            'ref_q' => 'nullable|string|max:60', 'ref_mode' => 'nullable|in:starts,contains',
            'desc_q' => 'nullable|string|max:120', 'desc_mode' => 'nullable|in:starts,contains',
            'top_n' => 'nullable|integer|min:0|max:200', 'active' => 'nullable|boolean',
            'extra_brands' => 'nullable|string|max:200', 'image_mode' => 'nullable|in:logo,image,none',
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1536',
        ]);
        $feat = DB::table('portal_featured_brands')->where('id', $id)->first();
        abort_unless($feat, 404);
        $clean = function ($v) { $v = trim((string) $v); return $v === '' ? null : $v; };
        $cat = $clean($request->input('category_id'));
        $sub = $cat !== null ? $clean($request->input('subcategory_id')) : null;
        if ($sub !== null && !DB::table('item_subcategories')->where('id', (int) $sub)->where('category_id', $cat)->exists()) $sub = null;
        $data = [
            'title' => $clean($request->input('title')), 'category_id' => $cat, 'subcategory_id' => $sub !== null ? (int) $sub : null,
            'ref_q' => $clean($request->input('ref_q')), 'ref_mode' => $request->input('ref_mode') === 'contains' ? 'contains' : 'starts',
            'desc_q' => $clean($request->input('desc_q')), 'desc_mode' => $request->input('desc_mode') === 'starts' ? 'starts' : 'contains',
            'top_n' => max(0, min(200, (int) $request->input('top_n', 0))),
            'active' => $request->has('active') ? ($request->boolean('active') ? 1 : 0) : 1,
            'updated_at' => now(),
        ];
        // plusieurs marques / image du raccourci (colonnes ajoutées par la migration 2026_12_30_140000 ; ignorées tant qu'elle n'est pas passée)
        $hasX = \Illuminate\Support\Facades\Schema::hasColumn('portal_brand_shortcuts', 'extra_brand_ids');
        $oldRow = null;
        if ($sid) $oldRow = DB::table('portal_brand_shortcuts')->where('id', $sid)->where('brand_id', $feat->brand_id)->first();
        if ($hasX) {
            $extra = array_values(array_filter($this->idList($request->input('extra_brands')), function ($i) use ($feat) { return (int) $i !== (int) $feat->brand_id; }));
            $extra = array_slice(DB::table('brands')->whereIn('id', $extra)->pluck('id')->map(function ($i) { return (string) $i; })->all(), 0, 12);
            $data['extra_brand_ids'] = $extra ? implode(',', $extra) : null;
            $mode = $request->input('image_mode', $oldRow ? ($oldRow->image_mode ?: 'logo') : 'logo');
            $mode = in_array($mode, ['logo', 'image', 'none'], true) ? $mode : 'logo';
            $imgPath = $oldRow ? $oldRow->image_path : null;
            if ($request->hasFile('image')) {
                try {
                    $file = $request->file('image');
                    $dir = public_path(self::IMG_DIR);
                    if (!File::isDirectory($dir)) File::makeDirectory($dir, 0775, true);
                    $name = 'sc_' . (int) $feat->brand_id . '_' . time() . '_' . substr(md5(uniqid('', true)), 0, 6) . '.' . strtolower($file->getClientOriginalExtension());
                    $file->move($dir, $name);
                } catch (\Throwable $e) {
                    \Log::error('Raccourci : envoi image impossible : ' . $e->getMessage());
                    return response()->json(['ok' => false, 'message' => "Image non enregistrée : le dossier public/" . self::IMG_DIR . " n'est pas inscriptible par le serveur web."], 422);
                }
                $this->dropImage($imgPath);
                $imgPath = self::IMG_DIR . '/' . $name;
                $mode = 'image';
            } elseif ($request->boolean('remove_image')) {
                $this->dropImage($imgPath); $imgPath = null;
            }
            if ($mode === 'image' && !$imgPath) $mode = 'logo';   // « image du raccourci » sans image : logo de la marque
            $data['image_path'] = $imgPath; $data['image_mode'] = $mode;
        }
        $newId = null;
        try {
            if ($sid) {
                $row = $oldRow;
                abort_unless($row, 404);
                DB::table('portal_brand_shortcuts')->where('id', $sid)->update($data);
            } else {
                $data += ['brand_id' => (int) $feat->brand_id, 'position' => (int) DB::table('portal_brand_shortcuts')->where('brand_id', $feat->brand_id)->max('position') + 1, 'created_at' => now()];
                $newId = DB::table('portal_brand_shortcuts')->insertGetId($data);
            }
        } catch (\Illuminate\Database\QueryException $e) {
            \Log::error('Raccourci : enregistrement impossible : ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => 'Enregistrement impossible : ' . mb_substr($e->getMessage(), 0, 220)], 422);
        }
        $this->forget();
        return response()->json(['ok' => true, 'id' => $sid ? (int) $sid : (int) $newId]);
    }

    public function shortcutToggle(Request $request, $sid)
    {
        DB::table('portal_brand_shortcuts')->where('id', $sid)->update(['active' => $request->boolean('active') ? 1 : 0, 'updated_at' => now()]);
        $this->forget();
        return response()->json(['ok' => true]);
    }

    public function shortcutDestroy($sid)
    {
        $old = DB::table('portal_brand_shortcuts')->where('id', $sid)->first();
        if ($old && isset($old->image_path)) $this->dropImage($old->image_path);
        DB::table('portal_brand_shortcuts')->where('id', $sid)->delete();
        if (\App\Services\PortalShortcutItems::ready()) DB::table('portal_brand_shortcut_items')->where('shortcut_id', $sid)->delete();
        $this->forget();
        return response()->json(['ok' => true]);
    }

    public function order(Request $request)
    {
        $ids = array_values(array_filter((array) $request->input('ids', []), 'is_numeric'));
        foreach ($ids as $i => $id) { DB::table('portal_featured_brands')->where('id', (int) $id)->update(['position' => $i + 1]); }
        $this->forget();
        return response()->json(['ok' => true]);
    }

    public function destroy($id)
    {
        $row = DB::table('portal_featured_brands')->where('id', $id)->first();
        if ($row) { $this->dropLogo($row->logo_path); foreach (DB::table('portal_brand_shortcuts')->where('brand_id', $row->brand_id)->get() as $o) { if (isset($o->image_path)) $this->dropImage($o->image_path); } DB::table('portal_brand_shortcuts')->where('brand_id', $row->brand_id)->delete(); DB::table('portal_featured_brands')->where('id', $id)->delete(); }
        $this->forget();
        return response()->json(['ok' => true]);
    }

    private function dropImage($path)
    {
        if ($path && strpos($path, self::IMG_DIR . '/sc_') === 0 && File::exists(public_path($path))) @File::delete(public_path($path));
    }

    private function dropLogo($path)
    {
        if ($path && strpos($path, self::DIR . '/') === 0 && File::exists(public_path($path))) @File::delete(public_path($path));
    }
}
