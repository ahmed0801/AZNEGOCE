<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\DeliveryNote;
use App\Models\PortalReturnRequest;
use App\Services\PortalDashboardService;
use App\Services\PortalReturns;
use App\Services\PortalVendorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** Retours et réclamations depuis un bon de livraison. Réservé aux clients autorisés à voir leur situation (BL) ; toujours limité au client connecté. */
class PortalReturnController extends Controller
{
    private function ctx(Request $r)
    {
        $u = $r->attributes->get('portal_user');
        $cs = $r->attributes->get('portal_customer_settings');
        if (!$cs->show_finance) abort(404);
        return [$r->attributes->get('portal_settings'), $u, $u->customer, $cs];
    }

    private function view($name, Request $r, $c, array $data = [])
    {
        return view($name, ['s' => $r->attributes->get('portal_settings'), 'pUser' => $r->attributes->get('portal_user'), 'customer' => $c, 'cs' => $r->attributes->get('portal_customer_settings')] + $data);
    }

    private function mine(Request $r, $id)
    {
        $u = $r->attributes->get('portal_user');
        return PortalReturnRequest::where('customer_id', $u->customer_id)->where('id', $id)->firstOrFail();
    }

    public function index(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $rows = PortalReturnRequest::where('customer_id', $c->id)->orderByDesc('id')->paginate(15);
        $recent = PortalReturns::eligibleQuery($c)->orderByDesc('delivery_date')->orderByDesc('id')->limit(30)->get(['id', 'numdoc', 'delivery_date', 'total_ttc']);
        return $this->view('portal.returns', $r, $c, ['rows' => $rows, 'recent' => $recent, 'days' => PortalReturns::days()]);
    }

    public function create(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $bl = PortalReturns::deliveryNote($c, $id);
        if (!$bl) abort(404);
        $lines = PortalReturns::lines($bl);
        return $this->view('portal.return_new', $r, $c, [
            'bl' => $bl, 'invoiced' => PortalReturns::invoiced($bl), 'lines' => $lines, 'inTime' => PortalReturns::inTime($bl), 'deadline' => PortalReturns::deadline($bl), 'days' => PortalReturns::days(),
            'canReturn' => (bool) array_filter($lines, function ($x) { return $x['max'] > 0; }),
            'reasons' => PortalReturnRequest::REASONS, 'maxFiles' => PortalReturns::MAX_FILES,
        ]);
    }

    public function store(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $v = $r->validate([
            'delivery_note_id' => 'required|integer', 'reason' => 'required|in:' . implode(',', array_keys(PortalReturnRequest::REASONS)),
            'comment' => 'nullable|string|max:2000', 'qty' => 'required|array',
        ] + PortalReturns::rules(), ['reason.required' => 'Indiquez le motif du retour.', 'qty.required' => 'Indiquez au moins une quantité à retourner.'] + PortalReturns::messages());
        $bl = PortalReturns::deliveryNote($c, (int) $v['delivery_note_id']);
        if (!$bl) abort(404);
        if (PortalReturns::invoiced($bl)) return back()->withInput()->withErrors(['qty' => 'Ce bon de livraison est déjà facturé : contactez-nous pour un retour.']);
        if (!PortalReturns::inTime($bl)) return back()->withInput()->withErrors(['qty' => 'Le délai de ' . PortalReturns::days() . ' jours après livraison est dépassé : contactez-nous directement.']);
        if ($v['reason'] === 'other' && trim((string) ($v['comment'] ?? '')) === '') return back()->withInput()->withErrors(['comment' => 'Précisez le motif dans le message.']);

        $avail = PortalReturns::lines($bl);
        $pick = [];
        foreach ($avail as $a) {
            $q = $v['qty'][$a['line']->id] ?? null;
            if ($q === null || $q === '') continue;
            $q = round((float) str_replace(',', '.', (string) $q), 2);
            if ($q <= 0) continue;
            if ($q > $a['max'] + 0.001) return back()->withInput()->withErrors(['qty' => 'Quantité trop élevée pour ' . $a['code'] . ' (maximum retournable : ' . rtrim(rtrim(number_format($a['max'], 2, ',', ''), '0'), ',') . ').']);
            $pick[] = [$a, $q];
        }
        if (!$pick) return back()->withInput()->withErrors(['qty' => 'Indiquez au moins une quantité à retourner.']);

        try {
            $req = DB::transaction(function () use ($u, $c, $bl, $v, $pick) {
                $req = PortalReturnRequest::create([
                    'customer_id' => $c->id, 'b2b_user_id' => $u->id, 'delivery_note_id' => $bl->id, 'status' => 'new',
                    'reason' => $v['reason'], 'comment' => trim((string) ($v['comment'] ?? '')) ?: null,
                ]);
                $req->number = 'RET-' . str_pad($req->id, 6, '0', STR_PAD_LEFT);
                $req->save();
                foreach ($pick as $p) {
                    $req->lines()->create(['delivery_note_line_id' => $p[0]['line']->id, 'article_code' => $p[0]['code'], 'designation' => mb_substr((string) $p[0]['name'], 0, 255), 'qty' => $p[1], 'unit_price_ht' => $p[0]['price']]);
                }
                return $req;
            });
        } catch (\Throwable $e) {
            Log::channel('single')->error('portal return failed', ['user' => $u->id, 'e' => $e->getMessage()]);
            return back()->withInput()->withErrors(['qty' => "La demande n'a pas pu être enregistrée. Réessayez dans un instant."]);
        }
        $n = PortalReturns::storeFiles($req, $r->file('files'), 'client');
        PortalVendorMail::send($s, 'Demande de retour ' . $req->number . ' - ' . $c->name, 'Nouvelle demande de retour portail ' . $req->number . "\n\nClient : " . $c->name . "\nBon de livraison : " . $bl->numdoc . "\nMotif : " . $req->reason_label . ($n ? "\nPièces jointes : " . $n : '') . "\n\nTraiter dans l'ERP : Gestion portail > Retours portail.");
        return redirect()->route('portal.return', ['id' => $req->id])->with('status', 'Votre demande ' . $req->number . ' a bien été envoyée. Nous vous répondons rapidement.');
    }

    public function show(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $req = $this->mine($r, $id);
        $req->load(['lines', 'files']);
        return $this->view('portal.return', $r, $c, ['req' => $req, 'bl' => DeliveryNote::find($req->delivery_note_id)]);
    }

    public function cancel(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $req = $this->mine($r, $id);
        if ($req->status !== 'new') return back()->withErrors(['q' => 'Cette demande a déjà été traitée : contactez-nous pour la modifier.']);
        $req->update(['status' => 'cancelled']);
        PortalVendorMail::send($s, 'Demande de retour annulée ' . $req->number . ' - ' . $c->name, 'Le client ' . $c->name . ' a annulé sa demande de retour ' . $req->number . '.');
        return redirect()->route('portal.returns')->with('status', 'Demande ' . $req->number . ' annulée.');
    }

    public function file(Request $r, $id, $fileId)
    {
        $this->ctx($r);
        return PortalReturns::fileResponse($this->mine($r, $id), $fileId, $r->boolean('dl'));
    }
}
