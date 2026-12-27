<?php

namespace App\Http\Controllers;

use App\Services\EquivalentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/** Gestion des équivalences d'articles (par code article). */
class EquivalentController extends Controller
{
    const MANAGE = ['admin', 'master', 'vendeur'];

    private function svc() { return new EquivalentService(); }
    private function canManage() { return in_array(Auth::user()->role, self::MANAGE, true); }
    private function deny() { return response()->json(['message' => "Seuls les administrateurs et les vendeurs peuvent modifier les équivalences."], 403); }

    public function index()
    {
        $u = Auth::user();
        $stats = null;
        try { $stats = $this->svc()->stats(); } catch (\Throwable $e) { \Log::warning('[equivalents] stats ' . $e->getMessage()); }
        return view('equivalents', ['stats' => $stats, 'canManage' => $this->canManage(), 'user' => $u]);
    }

    /** Recherche d'articles (code, désignation, code-barres, TecDoc) pour les sélecteurs. */
    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) return response()->json(['items' => []]);
        $terms = array_slice(preg_split('/\s+/u', $q, -1, PREG_SPLIT_NO_EMPTY), 0, 4);
        $query = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id');
        foreach ($terms as $t) {
            $l = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $t) . '%';
            $query->where(function ($w) use ($l, $t) { $w->where('items.code', 'like', $l)->orWhere('items.name', 'like', $l)->orWhere('items.barcode', 'like', $l)->orWhere('items.Ref_TecDoc', 'like', $l); if (mb_strlen($t) >= 3) \App\Services\RefNormalizer::appel($w, 'items.ref_appel_norm', \App\Services\RefNormalizer::norm($t), true); });
        }
        $rows = $query->select('items.code', 'items.name', 'items.sale_price', 'brands.name as brand', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))
            ->orderByRaw('items.code = ? DESC', [$q])->orderBy('items.name')->limit(12)->get();
        return response()->json(['items' => $rows->map(function ($r) {
            return ['code' => $r->code, 'name' => $r->name, 'brand' => $r->brand, 'price' => round((float) $r->sale_price, 2), 'stock' => round((float) $r->stock, 2)];
        })->all()]);
    }

    public function show(Request $request)
    {
        $svc = $this->svc();
        $it = $svc->find($request->query('code', ''));
        if (!$it) return response()->json(['message' => 'Article introuvable.'], 404);
        $full = DB::table('items')->leftJoin('brands', 'brands.id', '=', 'items.brand_id')->where('items.code', $it->code)
            ->select('items.code', 'items.name', 'items.sale_price', 'brands.name as brand', DB::raw('(select coalesce(sum(s.quantity),0) from stocks s where s.item_id = items.id) as stock'))->first();
        return response()->json(['item' => ['code' => $full->code, 'name' => $full->name, 'brand' => $full->brand, 'price' => round((float) $full->sale_price, 2), 'stock' => round((float) $full->stock, 2)],
            'equivalents' => $svc->listFor($it->code), 'can_manage' => $this->canManage()]);
    }

    public function counts(Request $request)
    {
        $codes = array_slice((array) $request->input('codes', []), 0, 300);
        return response()->json(['counts' => (object) $this->svc()->counts(array_map('strval', $codes))]);
    }

    /** Indices d'équivalents pour les résultats d'une recherche (appel différé, lecture seule). */
    public function hints(Request $request)
    {
        $codes = array_slice((array) $request->input('codes', []), 0, 60);
        $role = Auth::user()->role;
        try { $h = $this->svc()->hints(array_map('strval', $codes), !in_array($role, ['livreur'], true)); }
        catch (\Throwable $e) { \Log::warning('[equivalents] hints ' . $e->getMessage()); $h = []; }
        return response()->json(['hints' => (object) $h]);
    }

    public function link(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $v = $request->validate(['code' => 'required|string|max:191', 'other' => 'required|string|max:191', 'reason' => 'nullable|string|max:500', 'kind' => 'nullable|in:equivalent,alternative']);
        $r = $this->svc()->link($v['code'], $v['other'], isset($v['reason']) ? $v['reason'] : null, isset($v['kind']) ? $v['kind'] : 'equivalent', 'manual', Auth::id());
        if ($r['status'] === 'missing') return response()->json(['message' => 'Article introuvable : ' . $r['code']], 422);
        if ($r['status'] === 'same') return response()->json(['message' => 'Un article ne peut pas être son propre équivalent.'], 422);
        return response()->json($r + ['equivalents' => $this->svc()->listFor($v['code'])]);
    }

    public function unlink(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $v = $request->validate(['code' => 'required|string|max:191', 'other' => 'required|string|max:191']);
        $this->svc()->unlink($v['code'], $v['other']);
        return response()->json(['ok' => true, 'equivalents' => $this->svc()->listFor($v['code'])]);
    }

    public function suggest()
    {
        if (!$this->canManage()) return $this->deny();
        @set_time_limit(120);
        try { return response()->json(['groups' => $this->svc()->suggest(60)]); }
        catch (\Throwable $e) { \Log::error('[equivalents] suggest ' . $e->getMessage()); return response()->json(['message' => "L'analyse a échoué : " . mb_substr($e->getMessage(), 0, 160)], 500); }
    }

    public function applySuggestions(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $groups = (array) $request->input('groups', []);
        @set_time_limit(120);
        $svc = $this->svc(); $added = 0; $n = 0; $errors = 0; $last = '';
        foreach (array_slice($groups, 0, 60) as $g) {
            $codes = array_values(array_filter(array_map('strval', (array) $g)));
            try {
                for ($i = 1; $i < count($codes) && $i < 13; $i++) { $r = $svc->link($codes[0], $codes[$i], null, 'equivalent', 'auto', Auth::id()); $added += $r['added']; }
                $n++;
            } catch (\Throwable $e) { $errors++; $last = $e->getMessage(); \Log::error('[equivalents] apply ' . $e->getMessage()); }
        }
        if ($errors && !$n) return response()->json(['message' => "Enregistrement impossible : " . mb_substr($last, 0, 220)], 500);
        return response()->json(['groups' => $n, 'added' => $added, 'errors' => $errors, 'detail' => $errors ? mb_substr($last, 0, 220) : null]);
    }

    public function import(Request $request)
    {
        if (!$this->canManage()) return $this->deny();
        $request->validate(['file' => 'required|file|max:5120|mimes:csv,txt,xlsx,xls']);
        $f = $request->file('file'); $rows = [];
        $ext = strtolower($f->getClientOriginalExtension());
        try {
            if (in_array($ext, ['xlsx', 'xls'], true)) {
                $sheets = \Maatwebsite\Excel\Facades\Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray { public function array(array $a) {} }, $f);
                $rows = isset($sheets[0]) ? $sheets[0] : [];
            } else {
                // Lecture tolérante : encodage Windows (ANSI) converti en UTF-8, séparateur détecté (; , ou tabulation)
                $raw = (string) file_get_contents($f->getRealPath());
                $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
                if (!preg_match('//u', $raw)) { $raw = mb_convert_encoding($raw, 'UTF-8', 'Windows-1252'); }
                $first = '';
                foreach (preg_split('/\r\n|\r|\n/', $raw) as $l) { if (trim($l) !== '') { $first = $l; break; } }
                $d = ';'; $best = substr_count($first, ';');
                if (substr_count($first, "\t") > $best) { $d = "\t"; $best = substr_count($first, "\t"); }
                if (substr_count($first, ',') > $best) { $d = ','; }
                $h = fopen('php://temp', 'r+'); fwrite($h, $raw); rewind($h);
                while (($r = fgetcsv($h, 0, $d)) !== false) { if ($r === [null]) continue; $rows[] = array_map(function ($c) { return is_string($c) ? trim($c) : $c; }, $r); }
                fclose($h);
            }
        } catch (\Throwable $e) { return response()->json(['message' => 'Fichier illisible : ' . mb_substr($e->getMessage(), 0, 120)], 422); }
        return response()->json($this->svc()->importRows($rows, Auth::id()));
    }

    public function template()
    {
        $csv = "\xEF\xBB\xBF" . "code_article;reference_2;reference_3;reference_4;raison\r\nPSH130.519.102.000;SNAOP9008;MAHOP9008;;Une référence par colonne : toutes sont équivalentes\r\n130.519.102.000;OP9008;;;Ou la référence d'appel\r\nPSH130.519.102.000;OP9008;;;Les deux écritures peuvent être mélangées\r\nFLT-HUI-100;FLT-MAN-200,FLT-BOS-300;;;On peut aussi séparer par , ou ; dans une même cellule\r\n";
        return response($csv, 200, ['Content-Type' => 'text/csv; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="modele_equivalents.csv"']);
    }
}
