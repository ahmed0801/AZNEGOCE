<?php

namespace App\Services;

use App\Models\DeliveryNote;
use App\Models\DeliveryNoteLine;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\Item;
use Illuminate\Support\Facades\DB;

/** Données de « Mon garage » : véhicules du client, activité par véhicule et pièces déjà achetées. Toujours limité au client donné. */
class PortalGarage
{
    public static function label($v)
    {
        $l = trim(implode(' ', array_filter([$v->brand_name, $v->model_name, $v->engine_description])));
        return $l !== '' ? $l : 'Véhicule';
    }

    public static function plate($v)
    {
        $p = (string) $v->license_plate;
        return $p !== '' ? PlateLookup::pretty(PlateLookup::normalize($p)) : '—';
    }

    /** Véhicules du client avec nombre de bons de livraison et dernière date d'achat. */
    public static function vehicles($customer)
    {
        $vs = $customer->vehicles()->orderByDesc('id')->limit(100)->get();
        if ($vs->isEmpty()) return [$vs, []];
        $stats = [];
        try {
            $rows = PortalDashboardService::scope(DeliveryNote::query(), $customer)->whereIn('vehicle_id', $vs->pluck('id')->all())
                ->selectRaw('vehicle_id, COUNT(*) as n, MAX(delivery_date) as last_date')->groupBy('vehicle_id')->get();
            foreach ($rows as $r) $stats[$r->vehicle_id] = ['n' => (int) $r->n, 'last' => $r->last_date];
        } catch (\Throwable $e) { }
        return [$vs, $stats];
    }

    /**
     * Pièces déjà achetées pour ce véhicule (bons de livraison + factures directes), regroupées par article,
     * limitées aux articles encore actifs au catalogue (donc recommandables).
     */
    public static function history($customer, $vehicleId, $limit = 40)
    {
        $agg = [];
        try {
            $bls = PortalDashboardService::scope(DeliveryNote::query(), $customer)->where('vehicle_id', $vehicleId)->orderByDesc('id')->limit(300)->get(['id', 'delivery_date']);
            $dates = $bls->pluck('delivery_date', 'id')->all();
            if ($dates) {
                foreach (DeliveryNoteLine::whereIn('delivery_note_id', array_keys($dates))->get(['delivery_note_id', 'article_code', 'delivered_quantity', 'unit_price_ht', 'remise']) as $l) {
                    self::add($agg, $l->article_code, (float) $l->delivered_quantity, (float) $l->unit_price_ht * (1 - (float) $l->remise / 100), $dates[$l->delivery_note_id] ?? null);
                }
            }
        } catch (\Throwable $e) { }
        try {
            $invs = PortalDashboardService::scope(Invoice::query(), $customer)->where('vehicle_id', $vehicleId)->orderByDesc('id')->limit(300)->get(['id', 'invoice_date']);
            $dates = $invs->pluck('invoice_date', 'id')->all();
            if ($dates) {
                foreach (InvoiceLine::whereIn('invoice_id', array_keys($dates))->whereNull('delivery_note_id')->get(['invoice_id', 'article_code', 'quantity', 'unit_price_ht', 'remise']) as $l) {
                    self::add($agg, $l->article_code, (float) $l->quantity, (float) $l->unit_price_ht * (1 - (float) $l->remise / 100), $dates[$l->invoice_id] ?? null);
                }
            }
        } catch (\Throwable $e) { }
        if (!$agg) return [];
        $items = Item::where('is_active', 1)->whereIn('code', array_keys($agg))->get(['id', 'code', 'name'])->keyBy('code');
        $out = [];
        foreach ($agg as $code => $a) {
            if (!isset($items[$code])) continue;
            $out[] = ['item_id' => $items[$code]->id, 'code' => $code, 'name' => $items[$code]->name, 'qty' => $a['qty'], 'times' => $a['times'], 'last' => $a['last'], 'last_price' => $a['price']];
        }
        usort($out, function ($x, $y) { return strcmp((string) $y['last'], (string) $x['last']); });
        return array_slice($out, 0, $limit);
    }

    private static function add(array &$agg, $code, $qty, $price, $date)
    {
        $code = (string) $code;
        if ($code === '') return;
        $d = $date ? \Carbon\Carbon::parse($date)->toDateString() : '';
        if (!isset($agg[$code])) $agg[$code] = ['qty' => 0.0, 'times' => 0, 'last' => '', 'price' => null];
        $agg[$code]['qty'] += $qty; $agg[$code]['times']++;
        if ($d >= $agg[$code]['last']) { $agg[$code]['last'] = $d; $agg[$code]['price'] = round($price, 2); }
    }
}
