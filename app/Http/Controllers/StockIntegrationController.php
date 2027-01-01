<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Services\RefNormalizer;
use App\Services\StockIntegrationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Page « Intégration stock » : injection du stock d'un ancien système (modèle Excel, aperçu, initialiser / ajouter, création d'articles, annulation). */
class StockIntegrationController extends Controller
{
    const MANAGE = ['admin', 'master'];

    /** Accès par l'autorisation « stock_integration » (page /users), cochée par défaut ; « master » a toujours tout. */
    private function allowed() { $u = Auth::user(); return $u && method_exists($u, 'hasPermission') && $u->hasPermission('stock_integration'); }
    private function deny() { return response()->json(['ok' => false, 'message' => 'Vous n\'avez pas l\'autorisation « Intégration de stock ».'], 403); }
    private function svc() { return new StockIntegrationService(); }
    private function dir() { $d = storage_path('app/stock_integration'); if (!is_dir($d)) @mkdir($d, 0775, true); return $d; }

    private function ready()
    {
        try { return RefNormalizer::ready() && Schema::hasTable('stock_integrations') && Schema::hasTable('stock_integration_lines'); } catch (\Throwable $e) { return false; }
    }

    public function index()
    {
        if (!$this->allowed()) abort(403);
        $ready = $this->ready();
        $history = $ready ? DB::table('stock_integrations as s')->leftJoin('users as u', 'u.id', '=', 's.user_id')->orderByDesc('s.id')->limit(15)
            ->get(['s.id', 's.number', 's.file_name', 's.mode', 's.status', 's.lines_count', 's.created_count', 's.qty_delta', 's.created_at', 'u.name as user'])->all() : [];
        return view('stock_integration', ['ready' => $ready, 'stores' => Store::orderBy('id')->get(['id', 'name']), 'history' => $history]);
    }

    public function template()
    {
        if (!$this->allowed()) abort(403);
        $ss = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sh = $ss->getActiveSheet(); $sh->setTitle('Stock');
        $sh->fromArray(['reference', 'quantite', 'magasin', 'designation', 'prix_achat', 'prix_vente'], null, 'A1');
        $sh->fromArray([['111-02-2227', 12, '', 'PLAQUETTES DE FREIN AVANT', 14.5, 29.9], ['57044', 3, 'MAGASIN CENTRALE', 'SUPPORT MOTEUR', '', '']], null, 'A2');
        $sh->getStyle('A1:F1')->getFont()->setBold(true);
        $sh->getStyle('A1:B1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setRGB('FDE9D9');
        $sh->getStyle('A:A')->getNumberFormat()->setFormatCode('@');     // texte : garde les zéros et tirets des références
        foreach (range('A', 'F') as $c) $sh->getColumnDimension($c)->setAutoSize(true);
        $h = $ss->createSheet(); $h->setTitle('Aide');
        $h->fromArray([['Colonnes'], ['reference (obligatoire) : référence de l\'article. Espaces, tirets, points et majuscules sont ignorés. L\'article est retrouvé par : référence exacte, code-barres, référence d\'appel, puis (si les options de la page sont cochées) par sous-chaîne dans un sens ou dans l\'autre.'],
            ['quantite (obligatoire) : quantité en stock. Virgule ou point acceptés.'], ['magasin (facultatif) : nom du magasin ; vide = magasin par défaut choisi sur la page.'],
            ['designation (facultatif) : nécessaire seulement pour créer les articles inexistants.'], ['prix_achat, prix_vente (facultatifs) : appliqués aux articles créés ; aux articles existants seulement si l\'option est cochée.'],
            ['Astuce : formatez la colonne reference en texte pour ne pas perdre les zéros du début.']], null, 'A1');
        $h->getStyle('A1')->getFont()->setBold(true); $h->getColumnDimension('A')->setWidth(120);
        $ss->setActiveSheetIndex(0);
        $tmp = tempnam(sys_get_temp_dir(), 'stk') . '.xlsx';
        (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($ss))->save($tmp);
        return response()->download($tmp, 'modele_integration_stock.xlsx')->deleteFileAfterSend(true);
    }

    private function readFile($f)
    {
        $ext = strtolower($f->getClientOriginalExtension());
        if (in_array($ext, ['xlsx', 'xls'], true)) {
            $sheets = \Maatwebsite\Excel\Facades\Excel::toArray(new class implements \Maatwebsite\Excel\Concerns\ToArray { public function array(array $a) {} }, $f);
            return isset($sheets[0]) ? $sheets[0] : [];
        }
        $rows = []; $h = fopen($f->getRealPath(), 'r'); $first = (string) fgets($h); rewind($h);
        $d = substr_count($first, ';') >= substr_count($first, ',') ? ';' : ',';
        while (($r = fgetcsv($h, 0, $d)) !== false) { if ($r === [null]) continue; $rows[] = array_map(function ($c) { return is_string($c) ? trim(preg_replace('/^\xEF\xBB\xBF/', '', $c)) : $c; }, $r); }
        fclose($h);
        return $rows;
    }

    private function opts(Request $r)
    {
        $store = (int) $r->input('store_id');
        if (!Store::where('id', $store)->exists()) { $first = Store::orderBy('id')->first(); $store = $first ? $first->id : 0; }
        return ['mode' => $r->input('mode') === 'add' ? 'add' : 'init', 'store_id' => $store, 'create' => $r->boolean('create'), 'prices' => $r->boolean('prices'),
            'sub_in' => $r->boolean('sub_in'), 'sub_has' => $r->boolean('sub_has'), 'sub_min' => StockIntegrationService::subMin($r->input('sub_min', 5)), 'choices' => $this->choices($r)];
    }

    /** Choix manuels des lignes ambiguës : [n° de ligne => id article] (entiers positifs uniquement, 5 000 maximum). */
    private function choices(Request $r)
    {
        $in = $r->input('choices');
        if (is_string($in)) $in = json_decode($in, true);
        $out = [];
        if (is_array($in)) foreach ($in as $line => $id) { if ((int) $line > 0 && (int) $id > 0 && count($out) < 5000) $out[(int) $line] = (int) $id; }
        return $out;
    }

    public function preview(Request $request)
    {
        if (!$this->allowed()) return $this->deny();
        if (!$this->ready()) return response()->json(['ok' => false, 'message' => 'Lancez d\'abord « php artisan migrate ».'], 422);
        @set_time_limit(180);
        @ini_set('memory_limit', '768M');

        // nouveau calcul d'une analyse déjà faite (après des choix manuels) : on relit les lignes mémorisées, pas besoin de renvoyer le fichier
        $reToken = preg_replace('/[^a-f0-9]/', '', (string) $request->input('token'));
        $stored = null;
        if ($reToken !== '') {
            $path0 = $this->dir() . '/' . $reToken . '.json';
            $stored = strlen($reToken) === 32 && is_file($path0) ? json_decode(file_get_contents($path0), true) : null;
            if (!$stored || (int) $stored['user'] !== (int) Auth::id()) return response()->json(['ok' => false, 'message' => 'Analyse expirée : relancez l\'aperçu avec le fichier.'], 422);
            $rows = $stored['rows'];
        } else {
            $request->validate(['file' => 'required|file|max:10240|mimes:csv,txt,xlsx,xls']);
            try { $raw = $this->readFile($request->file('file')); }
            catch (\Throwable $e) { return response()->json(['ok' => false, 'message' => 'Fichier illisible : ' . mb_substr($e->getMessage(), 0, 140)], 422); }
            list($rows, $err) = $this->svc()->parseRows($raw);
            if ($err) return response()->json(['ok' => false, 'message' => $err], 422);
        }

        RefNormalizer::backfill();                       // articles insérés sans clé normalisée : on la complète avant de comparer
        $opts = $this->opts($request);
        try { $an = $this->svc()->analyse($rows, $opts); }
        catch (\Throwable $e) {
            \Log::error('[integration-stock] aperçu : ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine());
            return response()->json(['ok' => false, 'message' => 'Analyse impossible : ' . mb_substr($e->getMessage(), 0, 200) . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'], 422);
        }

        if ($stored) { $hash = $stored['hash']; $fname = $stored['name']; $token = $reToken; }   // nouveau calcul : même jeton, mêmes lignes
        else {
            $hash = sha1_file($request->file('file')->getRealPath()); $fname = $request->file('file')->getClientOriginalName();
            $token = bin2hex(random_bytes(16));
            foreach (glob($this->dir() . '/*.json') ?: [] as $old) if (@filemtime($old) < time() - 86400) @unlink($old);
            file_put_contents($this->dir() . '/' . $token . '.json', json_encode(['user' => Auth::id(), 'name' => $fname, 'hash' => $hash, 'rows' => $rows]));
        }
        $already = DB::table('stock_integrations')->where('file_hash', $hash)->where('status', 'applied')->orderByDesc('id')->first(['number', 'created_at']);

        $rank = ['error' => 0, 'create' => 1, 'ok' => 2, 'same' => 3];
        $lines = $an['lines'];
        usort($lines, function ($a, $b) { static $rk = ['error' => 0, 'create' => 1, 'ok' => 2, 'same' => 3]; $x = $rk[$a['status']] - $rk[$b['status']]; return $x ?: (count($b['flags']) - count($a['flags'])); });
        $errors = array_values(array_filter($an['lines'], function ($l) { return $l['status'] === 'error'; }));
        return response()->json(['ok' => true, 'token' => $token, 'file' => $fname, 'summary' => $an['summary'], 'mode' => $an['mode'],
            'lines' => array_slice($lines, 0, 800), 'truncated' => count($lines) > 800, 'errors' => array_slice($errors, 0, 5000),
            'already' => $already ? ['number' => $already->number, 'date' => substr($already->created_at, 0, 16)] : null]);
    }

    public function apply(Request $request)
    {
        if (!$this->allowed()) return $this->deny();
        if (!$this->ready()) return response()->json(['ok' => false, 'message' => 'Lancez d\'abord « php artisan migrate ».'], 422);
        $token = preg_replace('/[^a-f0-9]/', '', (string) $request->input('token'));
        $path = $this->dir() . '/' . $token . '.json';
        if (strlen($token) !== 32 || !is_file($path)) return response()->json(['ok' => false, 'message' => 'Analyse expirée : relancez l\'aperçu.'], 422);
        $data = json_decode(file_get_contents($path), true);
        if (!$data || (int) $data['user'] !== (int) Auth::id()) return response()->json(['ok' => false, 'message' => 'Analyse introuvable.'], 422);
        if (!$request->boolean('force') && DB::table('stock_integrations')->where('file_hash', $data['hash'])->where('status', 'applied')->exists())
            return response()->json(['ok' => false, 'already' => true, 'message' => 'Ce fichier a déjà été intégré. Confirmez pour le refaire.'], 409);
        @set_time_limit(300);
        @ini_set('memory_limit', '768M');
        $opts = $this->opts($request);
        RefNormalizer::backfill();
        try {
            $an = $this->svc()->analyse($data['rows'], $opts);
            $res = $this->svc()->apply($an, $opts, Auth::id(), $data['name'], $data['hash']);
        } catch (\Throwable $e) {
            \Log::error('[integration-stock] ' . $e->getMessage());
            return response()->json(['ok' => false, 'message' => 'Intégration annulée (aucune modification) : ' . mb_substr($e->getMessage(), 0, 200)], 422);
        }
        @unlink($path);
        return response()->json(['ok' => true] + $res + ['skipped' => $an['summary']['error']]);
    }

    public function cancel(Request $request, $id)
    {
        if (!$this->allowed()) return $this->deny();
        try { $res = $this->svc()->cancel((int) $id, Auth::id()); }
        catch (\Throwable $e) { return response()->json(['ok' => false, 'message' => $e->getMessage()], 422); }
        return response()->json(['ok' => true] + $res);
    }
}
