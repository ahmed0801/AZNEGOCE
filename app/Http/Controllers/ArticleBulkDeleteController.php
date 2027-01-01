<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Services\ArticleBulkDelete;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

/**
 * Suppression définitive par lot de la liste filtrée de la page Articles (admin / master).
 * Aperçu (ne modifie rien) puis suppression par paquets pilotés par la page (barre de progression).
 */
class ArticleBulkDeleteController extends Controller
{
    const CHUNK = 500;          // articles examinés à la fois
    const MAX_PER_CALL = 1500;  // articles supprimés au plus par appel
    const MAX_SECONDS = 20;     // durée maximale d'un appel

    private function guard()
    {
        $u = Auth::user();
        if (!$u || !method_exists($u, 'canManageUsers') || !$u->canManageUsers()) abort(403, 'Réservé aux administrateurs.');
    }

    private function ready() { return Schema::hasTable('item_bulk_deletions'); }

    private function fail($msg, $code = 422) { return response()->json(['ok' => false, 'message' => $msg], $code); }

    /** Parcourt la liste filtrée par paquets : callback($items [id => code]) ; retourne le nombre d'articles examinés. */
    private function scan(Request $request, $afterId, callable $cb)
    {
        $seen = 0; $cursor = (int) $afterId;
        while (true) {
            $rows = ArticleBulkDelete::filtered($request)->where('items.id', '>', $cursor)->orderBy('items.id')->limit(self::CHUNK)->get(['items.id', 'items.code']);
            if ($rows->isEmpty()) break;
            $items = [];
            foreach ($rows as $r) $items[(int) $r->id] = (string) $r->code;
            $seen += count($items);
            $cursor = (int) $rows->last()->id;
            if ($cb($items, $cursor) === false) break;
        }
        return $seen;
    }

    public function preview(Request $request)
    {
        $this->guard();
        if (!$this->ready()) return $this->fail('Lancez d\'abord « php artisan migrate ».');
        if (!ArticleBulkDelete::hasFilter($request->all())) return $this->fail('Appliquez d\'abord au moins un filtre : la suppression par lot est refusée sur la liste complète.');
        @set_time_limit(300);

        $matched = 0; $deletable = 0; $blocked = 0; $reasons = []; $sample = []; $blockedSample = [];
        $this->scan($request, 0, function ($items) use (&$matched, &$deletable, &$blocked, &$reasons, &$sample, &$blockedSample) {
            $locks = ArticleBulkDelete::locks($items);
            foreach ($items as $id => $code) {
                $matched++;
                if (isset($locks[$id])) {
                    $blocked++;
                    foreach ($locks[$id] as $l) $reasons[$l] = (isset($reasons[$l]) ? $reasons[$l] : 0) + 1;
                    if (count($blockedSample) < 8) $blockedSample[] = $code . ' — ' . implode(', ', $locks[$id]);
                } else {
                    $deletable++;
                    if (count($sample) < 12) $sample[] = $code;
                }
            }
        });
        arsort($reasons);
        return response()->json(['ok' => true, 'filters' => ArticleBulkDelete::describe($request), 'matched' => $matched, 'deletable' => $deletable, 'blocked' => $blocked,
            'reasons' => $reasons, 'sample' => $sample, 'blocked_sample' => $blockedSample]);
    }

    public function destroy(Request $request)
    {
        $this->guard();
        if (!$this->ready()) return $this->fail('Lancez d\'abord « php artisan migrate ».');
        if (!ArticleBulkDelete::hasFilter($request->all())) return $this->fail('Aucun filtre actif : suppression refusée.');
        if ((string) $request->input('confirm') !== 'SUPPRIMER') return $this->fail('Tapez SUPPRIMER pour confirmer.');
        @set_time_limit(120);
        @ignore_user_abort(true);

        $cursor = max(0, (int) $request->input('cursor', 0));
        $batch = (int) $request->input('batch', 0);
        $user = Auth::user();

        if ($batch === 0) {
            // première requête : la liste doit être celle qui a été prévisualisée
            $expected = (int) $request->input('expected');
            $deletable = 0;
            $this->scan($request, 0, function ($items) use (&$deletable) { $deletable += count($items) - count(ArticleBulkDelete::locks($items)); });
            if ($deletable !== $expected) return $this->fail('La liste a changé depuis l\'aperçu (' . $deletable . ' article(s) supprimable(s) au lieu de ' . $expected . '). Rien n\'a été supprimé : relancez l\'aperçu.', 409);
            if ($deletable === 0) return $this->fail('Aucun article supprimable.');
            $keys = [];
            foreach (ArticleBulkDelete::FILTER_KEYS as $k) { $v = $request->input($k); if ($v !== null && $v !== '' && !is_array($v)) $keys[$k] = $v; }
            $batch = DB::table('item_bulk_deletions')->insertGetId([
                'user_id' => $user->id, 'user_name' => $user->name, 'filters' => json_encode(['params' => $keys, 'resume' => ArticleBulkDelete::describe($request)], JSON_UNESCAPED_UNICODE),
                'expected' => $expected, 'deleted' => 0, 'blocked' => 0, 'status' => 'running', 'created_at' => now(), 'updated_at' => now(),
            ]);
            Log::warning('[articles-suppression-lot] début lot #' . $batch . ' par ' . $user->name . ' (' . $expected . ' article(s))');
        }
        $row = DB::table('item_bulk_deletions')->where('id', $batch)->first();
        if (!$row || (int) $row->user_id !== (int) $user->id || $row->status !== 'running') return $this->fail('Lot introuvable ou déjà terminé.', 409);

        $dir = storage_path('app/item_deletions');
        if (!is_dir($dir)) @mkdir($dir, 0750, true);
        $file = $dir . '/' . $batch . '.csv';
        $isNew = !is_file($file);
        $fh = fopen($file, 'a');
        if ($isNew) fwrite($fh, "\xEF\xBB\xBF" . "Code;Designation;Code-barres;Marque;Famille;Sous-famille;Prix achat;Prix vente;Fournisseur;Vente autorisee\r\n");

        $t0 = microtime(true); $deletedNow = 0; $blockedNow = 0; $done = true; $last = $cursor;
        try {
            $this->scan($request, $cursor, function ($items, $lastId) use (&$deletedNow, &$blockedNow, &$done, &$last, $fh, $t0) {
                $locks = ArticleBulkDelete::locks($items);
                $ok = [];
                foreach ($items as $id => $code) { if (isset($locks[$id])) $blockedNow++; else $ok[$id] = $code; }
                if ($ok) {
                    foreach (Item::with(['brand', 'category', 'subcategory'])->whereIn('id', array_keys($ok))->get() as $it) {
                        fwrite($fh, implode(';', array_map([$this, 'csv'], [$it->code, $it->name, $it->barcode, optional($it->brand)->name, optional($it->category)->name, optional($it->subcategory)->name,
                            $it->cost_price, $it->sale_price, $it->codefournisseur, $it->is_active ? 'oui' : 'non'])) . "\r\n");
                    }
                    fflush($fh);                                           // sauvegarde écrite AVANT la suppression
                    $deletedNow += ArticleBulkDelete::purge($ok);
                }
                $last = $lastId;
                if ($deletedNow >= self::MAX_PER_CALL || (microtime(true) - $t0) > self::MAX_SECONDS) { $done = false; return false; }
                return true;
            });
        } catch (\Throwable $e) {
            fclose($fh);
            Log::error('[articles-suppression-lot] lot #' . $batch . ' : ' . $e->getMessage());
            DB::table('item_bulk_deletions')->where('id', $batch)->increment('deleted', $deletedNow);
            DB::table('item_bulk_deletions')->where('id', $batch)->update(['status' => 'error', 'updated_at' => now()]);
            return $this->fail('Suppression interrompue (' . mb_substr($e->getMessage(), 0, 160) . '). Les articles déjà traités sont supprimés, les autres sont intacts. Relancez l\'aperçu.', 500);
        }
        fclose($fh);

        DB::table('item_bulk_deletions')->where('id', $batch)->update([
            'deleted' => DB::raw('deleted + ' . (int) $deletedNow), 'blocked' => DB::raw('blocked + ' . (int) $blockedNow),
            'status' => $done ? 'done' : 'running', 'backup_file' => basename($file), 'updated_at' => now(),
        ]);
        $row = DB::table('item_bulk_deletions')->where('id', $batch)->first();
        if ($done) Log::warning('[articles-suppression-lot] fin lot #' . $batch . ' : ' . $row->deleted . ' supprimé(s), ' . $row->blocked . ' conservé(s)');
        return response()->json(['ok' => true, 'batch' => $batch, 'cursor' => $last, 'done' => $done, 'deleted_now' => $deletedNow,
            'deleted' => (int) $row->deleted, 'blocked' => (int) $row->blocked, 'expected' => (int) $row->expected,
            'backup' => $done ? route('items.bulk.backup', ['id' => $batch]) : null]);
    }

    public function backup($id)
    {
        $this->guard();
        $row = $this->ready() ? DB::table('item_bulk_deletions')->where('id', (int) $id)->first() : null;
        if (!$row || !$row->backup_file) abort(404);
        $path = storage_path('app/item_deletions/' . basename($row->backup_file));
        if (!is_file($path)) abort(404);
        return response()->download($path, 'articles_supprimes_lot' . (int) $id . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Cellule CSV sûre : séparateur ;, guillemets, sauts de ligne et formules neutralisés. */
    private function csv($v)
    {
        $s = str_replace(["\r", "\n"], ' ', (string) $v);
        if ($s !== '' && in_array($s[0], ['=', '+', '@'], true)) $s = "'" . $s;
        if (strpos($s, ';') !== false || strpos($s, '"') !== false) $s = '"' . str_replace('"', '""', $s) . '"';
        return $s;
    }
}
