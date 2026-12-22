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

    public function index()
    {
        return view('b2b_brands');
    }

    private function forget()
    {
        Cache::forget('portal_featured_brands_v1');
        Cache::forget('portal_featured_brands_v2');
    }

    private function rows()
    {
        $n = DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->selectRaw('brand_id, COUNT(*) as n')->groupBy('brand_id')->pluck('n', 'brand_id')->all();
        $rows = DB::table('portal_featured_brands as f')->join('brands as b', 'b.id', '=', 'f.brand_id')->orderBy('f.position')->orderBy('b.name')
            ->get(['f.id', 'f.brand_id', 'f.logo_path', 'f.position', 'f.active', 'b.name', 'f.title', 'f.category_id', 'f.subcategory_id', 'f.ref_q', 'f.ref_mode', 'f.desc_q', 'f.desc_mode', 'f.top_n']);
        return $rows->map(function ($r) use ($n) {
            return ['id' => (int) $r->id, 'brand_id' => (int) $r->brand_id, 'name' => $r->name, 'logo' => $r->logo_path ? asset($r->logo_path) : null, 'active' => (bool) $r->active, 'items' => (int) ($n[$r->brand_id] ?? 0),
                'title' => (string) $r->title, 'category' => $r->category_id !== null ? (string) $r->category_id : '', 'sub' => $r->subcategory_id !== null ? (string) $r->subcategory_id : '',
                'ref' => (string) $r->ref_q, 'refm' => $r->ref_mode === 'contains' ? 'contains' : 'starts', 'desc' => (string) $r->desc_q, 'descm' => $r->desc_mode === 'starts' ? 'starts' : 'contains', 'top' => (int) $r->top_n];
        })->all();
    }

    public function data()
    {
        $used = DB::table('portal_featured_brands')->pluck('brand_id')->all();
        $n = DB::table('items')->where('is_active', 1)->whereNotNull('brand_id')->selectRaw('brand_id, COUNT(*) as n')->groupBy('brand_id')->pluck('n', 'brand_id')->all();
        $avail = DB::table('brands')->orderBy('name')->get(['id', 'name'])->filter(function ($b) use ($used) { return !in_array($b->id, $used); })
            ->map(function ($b) use ($n) { return ['id' => (int) $b->id, 'name' => $b->name, 'items' => (int) ($n[$b->id] ?? 0)]; })->values()->all();
        return response()->json(['rows' => $this->rows(), 'available' => $avail]);
    }

    /** Familles / sous-familles des articles actifs de la marque (pour régler le raccourci). */
    public function families($brandId)
    {
        return response()->json(['families' => (new \App\Services\PortalCatalogService())->brandFamilies((int) $brandId)]);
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
        $request->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1536', 'active' => 'nullable|boolean',
            'title' => 'nullable|string|max:80', 'category_id' => 'nullable|string|max:20', 'subcategory_id' => 'nullable|integer',
            'ref_q' => 'nullable|string|max:60', 'ref_mode' => 'nullable|in:starts,contains',
            'desc_q' => 'nullable|string|max:120', 'desc_mode' => 'nullable|in:starts,contains',
            'top_n' => 'nullable|integer|min:0|max:200',
        ]);
        $row = DB::table('portal_featured_brands')->where('id', $id)->first();
        abort_unless($row, 404);
        $upd = ['updated_at' => now()];
        if ($request->has('active')) $upd['active'] = $request->boolean('active') ? 1 : 0;
        if ($request->boolean('save_shortcut')) {   // formulaire « Raccourci » : on enregistre tous les filtres d'un coup (champ vide = filtre retiré)
            $clean = function ($v) { $v = trim((string) $v); return $v === '' ? null : $v; };
            $cat = $clean($request->input('category_id'));
            $sub = $cat !== null ? $clean($request->input('subcategory_id')) : null;
            if ($sub !== null && !DB::table('item_subcategories')->where('id', (int) $sub)->where('category_id', $cat)->exists()) $sub = null;
            $title = $clean($request->input('title'));
            $upd['title'] = ($title !== null && mb_strtolower($title) === mb_strtolower((string) DB::table('brands')->where('id', $row->brand_id)->value('name'))) ? null : $title;
            $upd['category_id'] = $cat;
            $upd['subcategory_id'] = $sub !== null ? (int) $sub : null;
            $upd['ref_q'] = $clean($request->input('ref_q'));
            $upd['ref_mode'] = $request->input('ref_mode') === 'contains' ? 'contains' : 'starts';
            $upd['desc_q'] = $clean($request->input('desc_q'));
            $upd['desc_mode'] = $request->input('desc_mode') === 'starts' ? 'starts' : 'contains';
            $upd['top_n'] = max(0, min(200, (int) $request->input('top_n', 0)));
        }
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
        if ($row) { $this->dropLogo($row->logo_path); DB::table('portal_featured_brands')->where('id', $id)->delete(); }
        $this->forget();
        return response()->json(['ok' => true]);
    }

    private function dropLogo($path)
    {
        if ($path && strpos($path, self::DIR . '/') === 0 && File::exists(public_path($path))) @File::delete(public_path($path));
    }
}
