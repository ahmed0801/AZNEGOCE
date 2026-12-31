<?php

namespace App\Services;

use App\Models\DeliveryNote;
use App\Models\DeliveryNoteLine;
use App\Models\Item;
use App\Models\PortalReturnRequest;
use App\Models\PortalReturnRequestFile;
use App\Models\PortalReturnRequestLine;
use App\Models\SalesReturn;
use App\Models\SalesReturnLine;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/** Règles des demandes de retour du portail : BL éligible, quantités encore retournables, pièces jointes. */
class PortalReturns
{
    const MAX_FILES = 4;
    const MAX_KB = 8192;
    const MIMES = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];

    public static function days()
    {
        return max(1, (int) config('portalpay.return_days', 30));
    }

    /** BL du client (jamais celui d'un autre), ou null. */
    public static function deliveryNote($customer, $id)
    {
        return PortalDashboardService::scope(DeliveryNote::query(), $customer)->where('id', $id)->first();
    }

    /** BL déjà facturé ? Le retour se demande alors directement à l'entreprise (avoir), pas depuis le portail. */
    public static function invoiced($bl)
    {
        return (bool) $bl->invoiced;
    }

    /** BL proposés au client pour un retour : livrés, NON facturés, dans le délai. */
    public static function eligibleQuery($customer)
    {
        return PortalDashboardService::scope(DeliveryNote::query(), $customer)
            ->whereIn('status', ['expédié', 'livré'])
            ->where(function ($w) { $w->whereNull('invoiced')->orWhere('invoiced', false); })
            ->where(function ($w) { $w->whereNull('delivery_date')->orWhere('delivery_date', '>=', Carbon::today()->subDays(self::days())->toDateString()); });
    }

    /** Date limite de demande (livraison + délai). */
    public static function deadline($bl)
    {
        return $bl->delivery_date ? Carbon::parse($bl->delivery_date)->startOfDay()->addDays(self::days()) : null;
    }

    public static function inTime($bl)
    {
        $d = self::deadline($bl);
        return !$d || $d->gte(Carbon::today());
    }

    /**
     * Lignes du BL avec la quantité encore retournable : livrée − déjà retournée (retours ERP du BL) − déjà demandée (demandes en cours).
     * @return array liste de ['line','code','name','delivered','max','price']
     */
    public static function lines($bl)
    {
        $lines = DeliveryNoteLine::where('delivery_note_id', $bl->id)->orderBy('id')->get();
        $returned = [];
        try {
            $rids = SalesReturn::where('delivery_note_id', $bl->id)->pluck('id')->all();
            if ($rids) {
                foreach (SalesReturnLine::whereIn('sales_return_id', $rids)->get(['article_code', 'returned_quantity']) as $r) {
                    $returned[$r->article_code] = ($returned[$r->article_code] ?? 0) + (float) $r->returned_quantity;
                }
            }
        } catch (\Throwable $e) { }
        $asked = [];
        $open = PortalReturnRequest::where('delivery_note_id', $bl->id)->whereIn('status', ['new', 'accepted'])->pluck('id')->all();
        if ($open) {
            foreach (PortalReturnRequestLine::whereIn('request_id', $open)->get(['article_code', 'qty']) as $r) {
                $asked[$r->article_code] = ($asked[$r->article_code] ?? 0) + (float) $r->qty;
            }
        }
        $names = Item::whereIn('code', $lines->pluck('article_code')->unique()->all())->pluck('name', 'code')->all();
        $left = [];
        foreach ($lines->pluck('article_code')->unique() as $code) {
            $left[$code] = max(0.0, $lines->where('article_code', $code)->sum('delivered_quantity') - ($returned[$code] ?? 0) - ($asked[$code] ?? 0));
        }
        $out = [];
        foreach ($lines as $l) {
            $max = min((float) $l->delivered_quantity, $left[$l->article_code]);
            $left[$l->article_code] -= $max;
            $out[] = ['line' => $l, 'code' => $l->article_code, 'name' => $names[$l->article_code] ?? '', 'delivered' => (float) $l->delivered_quantity, 'max' => round($max, 2), 'price' => (float) $l->unit_price_ht];
        }
        return $out;
    }

    public static function rules()
    {
        return ['files' => 'nullable|array|max:' . self::MAX_FILES, 'files.*' => 'file|max:' . self::MAX_KB . '|mimetypes:' . implode(',', array_keys(self::MIMES))];
    }

    public static function messages()
    {
        return ['files.max' => 'Maximum ' . self::MAX_FILES . ' fichiers.', 'files.*.max' => 'Un fichier dépasse ' . (self::MAX_KB / 1024) . ' Mo.', 'files.*.mimetypes' => 'Formats acceptés : photos JPG, PNG, WebP ou PDF.'];
    }

    /** @param UploadedFile[]|null $files */
    public static function storeFiles(PortalReturnRequest $req, $files, $by)
    {
        $files = is_array($files) ? $files : [];
        $added = 0;
        foreach ($files as $f) {
            if (!$f || !$f->isValid() || $added >= self::MAX_FILES) continue;
            $mime = (string) $f->getMimeType();
            if (!isset(self::MIMES[$mime])) continue;
            $base = Str::slug(pathinfo((string) $f->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'fichier';
            $stored = $f->storeAs('portal_returns/' . $req->id, Str::random(24) . '.' . self::MIMES[$mime], 'local');   // nom aléatoire, hors dossier public
            PortalReturnRequestFile::create(['request_id' => $req->id, 'by' => $by, 'name' => mb_substr($base, 0, 80) . '.' . self::MIMES[$mime], 'path' => $stored, 'mime' => $mime, 'size' => (int) $f->getSize(), 'created_at' => now()]);
            $added++;
        }
        return $added;
    }

    public static function fileResponse(PortalReturnRequest $req, $fileId, $download = false)
    {
        $f = PortalReturnRequestFile::where('request_id', $req->id)->where('id', $fileId)->firstOrFail();
        abort_unless(Storage::disk('local')->exists($f->path), 404);
        $headers = ['Content-Type' => $f->mime, 'X-Content-Type-Options' => 'nosniff', 'Content-Security-Policy' => "default-src 'none'; img-src 'self' data:; style-src 'unsafe-inline'", 'Cache-Control' => 'private, no-store'];
        $path = Storage::disk('local')->path($f->path);
        return $download ? response()->download($path, $f->name, $headers) : response()->file($path, $headers + ['Content-Disposition' => 'inline; filename="' . $f->name . '"']);
    }
}
