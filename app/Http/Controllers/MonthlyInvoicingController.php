<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\DeliveryNote;
use App\Models\Invoice;
use App\Models\InvoiceLine;
use App\Models\SalesReturn;
use App\Models\Souche;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Facturation de fin de mois : un écran liste, pour tous les clients, les BL (et retours) non facturés jusqu'à la fin du mois choisi ;
 * le vendeur coche les clients et génère UNE facture groupée par client, exactement comme la page « Facture groupée » :
 *  - lignes = lignes des BL (quantité livrée, prix, remise) + lignes des retours en quantité négative ;
 *  - échéance = fin du mois de la facture + délai du client ; statut « validée » ; BL / retours marqués facturés ;
 *  - solde du client augmenté du total TTC ; numéro pris dans la souche « facture_vente ».
 * Une facture par transaction : si un client pose problème, les autres sont quand même créés. Rien n'est créé sans le clic de validation.
 */
class MonthlyInvoicingController extends Controller
{
    /** Page (le contenu est chargé en AJAX par mois). */
    public function index()
    {
        $today = Carbon::today();
        // du 1er au 5, on propose le mois qui vient de se terminer ; sinon le mois en cours
        $default = $today->day <= 5 ? $today->copy()->subMonthNoOverflow() : $today->copy();
        return view('salesinvoices.monthly', ['defaultMonth' => $default->format('Y-m')]);
    }

    private function parseMonth($m)
    {
        try { $d = Carbon::createFromFormat('!Y-m', (string) $m); } catch (\Throwable $e) { $d = Carbon::today()->startOfMonth(); }
        return $d->startOfMonth();
    }

    /** Documents facturables d'un client jusqu'à $upTo (inclus). */
    private function docsFor(Customer $c, Carbon $upTo, $lock = false)
    {
        $bq = DeliveryNote::with('lines')->where('invoiced', false)->whereIn('status', ['expédié', 'livré'])
            ->where('numclient', $c->code)->whereDate('delivery_date', '<=', $upTo->toDateString())->orderBy('delivery_date')->orderBy('id');
        $rq = SalesReturn::with('lines')->where('invoiced', false)->where('customer_id', $c->id)
            ->whereDate('return_date', '<=', $upTo->toDateString())->orderBy('return_date')->orderBy('id');
        if ($lock) { $bq->lockForUpdate(); $rq->lockForUpdate(); }
        return [$bq->get(), $rq->get()];
    }

    /** Aperçu : clients concernés avec leurs documents et totaux (aucune écriture). */
    public function preview(Request $request)
    {
        $month = $this->parseMonth($request->input('month'));
        $upTo = $month->copy()->endOfMonth();

        $bls = DeliveryNote::where('invoiced', false)->whereIn('status', ['expédié', 'livré'])->whereDate('delivery_date', '<=', $upTo->toDateString())
            ->orderBy('delivery_date')->orderBy('id')->get(['id', 'numdoc', 'numclient', 'delivery_date', 'total_ht', 'total_ttc', 'tva_rate']);
        $rets = SalesReturn::where('invoiced', false)->whereDate('return_date', '<=', $upTo->toDateString())
            ->orderBy('return_date')->orderBy('id')->get(['id', 'numdoc', 'customer_id', 'return_date', 'total_ht', 'total_ttc', 'tva_rate']);

        $codes = $bls->pluck('numclient')->unique()->filter()->values()->all();
        $custs = Customer::with('paymentTerm')->where(function ($q) use ($codes, $rets) {
            $q->whereIn('code', $codes)->orWhereIn('id', $rets->pluck('customer_id')->unique()->all());
        })->get();
        $byCode = $custs->keyBy('code'); $byId = $custs->keyBy('id');

        $rows = [];
        $add = function ($cust, $doc) use (&$rows) {
            $k = $cust->id;
            if (!isset($rows[$k])) $rows[$k] = ['id' => $cust->id, 'name' => $cust->name, 'code' => $cust->code, 'solde' => (float) $cust->solde,
                'term_days' => $cust->paymentTerm ? (int) $cust->paymentTerm->days : null, 'has_term' => (bool) $cust->paymentTerm, 'blocked' => (bool) $cust->blocked,
                'docs' => [], 'ht' => 0.0, 'ttc' => 0.0, 'rates' => [], 'bl' => 0, 'ret' => 0, 'oldest' => null];
            $rows[$k]['docs'][] = $doc;
            $sign = $doc['type'] === 'return' ? -1 : 1;
            $rows[$k]['ht'] += $sign * $doc['ht']; $rows[$k]['ttc'] += $sign * $doc['ttc'];
            $rows[$k]['rates'][(string) round($doc['tva'], 2)] = 1;
            $rows[$k][$doc['type'] === 'return' ? 'ret' : 'bl']++;
            if (!$rows[$k]['oldest'] || $doc['date'] < $rows[$k]['oldest']) $rows[$k]['oldest'] = $doc['date'];
        };
        foreach ($bls as $b) {
            $c = $byCode->get($b->numclient); if (!$c) continue;
            $add($c, ['type' => 'delivery', 'id' => $b->id, 'numdoc' => $b->numdoc, 'date' => $b->delivery_date ? Carbon::parse($b->delivery_date)->format('Y-m-d') : '', 'ht' => (float) $b->total_ht, 'ttc' => (float) $b->total_ttc, 'tva' => (float) $b->tva_rate]);
        }
        foreach ($rets as $r) {
            $c = $byId->get($r->customer_id); if (!$c) continue;
            $add($c, ['type' => 'return', 'id' => $r->id, 'numdoc' => $r->numdoc, 'date' => $r->return_date ? Carbon::parse($r->return_date)->format('Y-m-d') : '', 'ht' => (float) $r->total_ht, 'ttc' => (float) $r->total_ttc, 'tva' => (float) $r->tva_rate]);
        }

        $out = [];
        foreach ($rows as $r) {
            $problem = null;
            if (!$r['has_term']) $problem = 'Terme de paiement manquant sur la fiche client.';
            elseif (count($r['rates']) > 1) $problem = 'Documents à taux de TVA différents : facturez-les séparément.';
            elseif ($r['ht'] <= 0.004) $problem = 'Total négatif ou nul (retours supérieurs aux livraisons) : traitez par avoir.';
            $r['problem'] = $problem; $r['rates'] = array_keys($r['rates']);
            $r['ht'] = round($r['ht'], 2); $r['ttc'] = round($r['ttc'], 2);
            $r['older'] = $r['oldest'] && $r['oldest'] < $month->format('Y-m-01');   // des documents d'un mois antérieur sont inclus
            $out[] = $r;
        }
        usort($out, function ($a, $b) { return strcasecmp($a['name'], $b['name']); });

        $isCurrent = $month->format('Y-m') === Carbon::today()->format('Y-m');
        return response()->json([
            'ok' => true, 'month' => $month->format('Y-m'), 'label' => $month->locale('fr')->translatedFormat('F Y'),
            'invoice_date' => ($isCurrent ? Carbon::today() : $upTo)->toDateString(),
            'customers' => $out,
            'totals' => ['customers' => count($out), 'ht' => round(array_sum(array_column($out, 'ht')), 2), 'ttc' => round(array_sum(array_column($out, 'ttc')), 2)],
        ]);
    }

    /** Génère une facture groupée par client coché. */
    public function generate(Request $request)
    {
        $v = $request->validate([
            'month' => 'required|string', 'invoice_date' => 'required|date',
            'customers' => 'required|array|min:1', 'customers.*' => 'integer|exists:customers,id',
        ]);
        $month = $this->parseMonth($v['month']);
        $upTo = $month->copy()->endOfMonth();
        $invoiceDate = Carbon::parse($v['invoice_date']);
        $results = [];

        foreach (array_values(array_unique($v['customers'])) as $cid) {
            $cust = Customer::find($cid);
            try {
                $inv = DB::transaction(function () use ($cid, $upTo, $invoiceDate, $month) {
                    $customer = Customer::with(['tvaGroup', 'paymentTerm'])->lockForUpdate()->findOrFail($cid);
                    if (!$customer->paymentTerm) throw new \DomainException('Terme de paiement manquant sur la fiche client.');
                    list($bls, $rets) = $this->docsFor($customer, $upTo, true);
                    if ($bls->isEmpty() && $rets->isEmpty()) throw new \DomainException('Plus aucun document à facturer (déjà facturés ?).');
                    $rates = [];
                    foreach ($bls as $b) $rates[(string) round((float) $b->tva_rate, 2)] = 1;
                    foreach ($rets as $r) $rates[(string) round((float) $r->tva_rate, 2)] = 1;
                    if (count($rates) > 1) throw new \DomainException('Documents à taux de TVA différents : facturez-les séparément.');
                    $tvaRate = (float) array_keys($rates)[0];

                    $souche = Souche::where('type', 'facture_vente')->lockForUpdate()->first();
                    if (!$souche) throw new \DomainException('Souche facture vente manquante.');
                    $numdoc = ($souche->prefix ?? '') . ($souche->suffix ?? '') . str_pad($souche->last_number + 1, $souche->number_length, '0', STR_PAD_LEFT);
                    $dueDate = $invoiceDate->copy()->endOfMonth()->addDays((int) ($customer->paymentTerm->days ?? 0));

                    $invoice = Invoice::create([
                        'numdoc' => $numdoc, 'type' => 'groupée', 'numclient' => $customer->code ?? null, 'customer_id' => $customer->id,
                        'invoice_date' => $invoiceDate->toDateString(), 'due_date' => $dueDate, 'status' => 'validée', 'paid' => false,
                        'total_ht' => 0, 'total_ttc' => 0, 'tva_rate' => $tvaRate,
                        'notes' => 'Facture de fin de mois — ' . $month->locale('fr')->translatedFormat('F Y'),
                    ]);

                    $totalHt = 0.0; $pivot = [];
                    foreach ($bls as $b) {
                        $pivot['delivery_' . $b->id] = ['delivery_note_id' => $b->id, 'sales_return_id' => null];
                        foreach ($b->lines as $l) {
                            $ht = (float) $l->delivered_quantity * (float) $l->unit_price_ht * (1 - (float) ($l->remise ?? 0) / 100);
                            InvoiceLine::create(['invoice_id' => $invoice->id, 'delivery_note_id' => $b->id, 'sales_return_id' => null, 'article_code' => $l->article_code,
                                'quantity' => $l->delivered_quantity, 'unit_price_ht' => $l->unit_price_ht, 'remise' => $l->remise ?? 0,
                                'total_ligne_ht' => $ht, 'total_ligne_ttc' => $ht * (1 + $tvaRate / 100)]);
                            $totalHt += $ht;
                        }
                    }
                    foreach ($rets as $r) {
                        $pivot['return_' . $r->id] = ['delivery_note_id' => null, 'sales_return_id' => $r->id];
                        foreach ($r->lines as $l) {
                            $q = -(float) $l->returned_quantity;   // retour = quantité négative
                            $ht = $q * (float) $l->unit_price_ht * (1 - (float) ($l->remise ?? 0) / 100);
                            InvoiceLine::create(['invoice_id' => $invoice->id, 'delivery_note_id' => null, 'sales_return_id' => $r->id, 'article_code' => $l->article_code,
                                'quantity' => $q, 'unit_price_ht' => $l->unit_price_ht, 'remise' => $l->remise ?? 0,
                                'total_ligne_ht' => $ht, 'total_ligne_ttc' => $ht * (1 + $tvaRate / 100)]);
                            $totalHt += $ht;
                        }
                    }
                    if ($totalHt <= 0.004) throw new \DomainException('Total négatif ou nul (retours supérieurs aux livraisons) : traitez par avoir.');
                    $totalTtc = $totalHt * (1 + $tvaRate / 100);
                    $invoice->update(['total_ht' => $totalHt, 'total_ttc' => $totalTtc]);

                    if ($bls->isNotEmpty()) DeliveryNote::whereIn('id', $bls->pluck('id')->all())->where('invoiced', false)->update(['invoiced' => true]);
                    if ($rets->isNotEmpty()) SalesReturn::whereIn('id', $rets->pluck('id')->all())->where('invoiced', false)->update(['invoiced' => true]);
                    $customer->solde = ($customer->solde ?? 0) + $totalTtc;
                    $customer->save();

                    $souche->last_number += 1;
                    $souche->save();
                    $invoice->deliveryNotes()->sync($pivot);
                    return $invoice;
                });
                $results[] = ['customer_id' => $cid, 'name' => $cust ? $cust->name : '', 'ok' => true, 'numdoc' => $inv->numdoc, 'id' => $inv->id,
                              'total_ttc' => round((float) $inv->total_ttc, 2), 'print' => route('salesinvoices.print', $inv->id)];
            } catch (\DomainException $e) {
                $results[] = ['customer_id' => $cid, 'name' => $cust ? $cust->name : '', 'ok' => false, 'message' => $e->getMessage()];
            } catch (\Throwable $e) {
                Log::channel('single')->error('monthly invoice failed', ['customer' => $cid, 'e' => $e->getMessage()]);
                $results[] = ['customer_id' => $cid, 'name' => $cust ? $cust->name : '', 'ok' => false, 'message' => 'Erreur technique : ' . $e->getMessage()];
            }
        }
        $ok = count(array_filter($results, function ($r) { return $r['ok']; }));
        return response()->json(['ok' => $ok > 0, 'created' => $ok, 'failed' => count($results) - $ok, 'results' => $results]);
    }
}
