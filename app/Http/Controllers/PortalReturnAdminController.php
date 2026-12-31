<?php

namespace App\Http\Controllers;

use App\Models\B2bSetting;
use App\Models\PortalReturnRequest;
use App\Models\SalesReturn;
use App\Services\PortalReturns;
use App\Services\PortalVendorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** ERP : traitement des demandes de retour du portail (accepter, refuser, lier au retour enregistré dans l'ERP). */
class PortalReturnAdminController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'todo');
        $q = PortalReturnRequest::with(['customer:id,name,code', 'deliveryNote:id,numdoc'])->orderByDesc('id');
        if ($status === 'todo') $q->whereIn('status', ['new', 'accepted']);
        elseif (isset(PortalReturnRequest::LABELS[$status])) $q->where('status', $status);
        if ($s = trim((string) $request->query('q', ''))) {
            $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $s) . '%';
            $q->where(function ($w) use ($like) {
                $w->where('number', 'like', $like)->orWhereHas('customer', function ($c) use ($like) { $c->where('name', 'like', $like)->orWhere('code', 'like', $like); })
                  ->orWhereHas('deliveryNote', function ($b) use ($like) { $b->where('numdoc', 'like', $like); });
            });
        }
        $counts = PortalReturnRequest::selectRaw('status, COUNT(*) as n')->groupBy('status')->pluck('n', 'status')->all();
        return view('b2b_returns', ['rows' => $q->paginate(20)->appends($request->query()), 'status' => $status, 'search' => $request->query('q', ''), 'counts' => $counts]);
    }

    public function show($id)
    {
        $req = PortalReturnRequest::with(['customer', 'user', 'lines', 'files', 'deliveryNote'])->findOrFail($id);
        $lines = $req->deliveryNote ? collect(PortalReturns::lines($req->deliveryNote))->keyBy(function ($x) { return $x['line']->id; }) : collect();
        $erpReturns = [];
        try {
            if ($req->delivery_note_id) $erpReturns = SalesReturn::where('delivery_note_id', $req->delivery_note_id)->where('customer_id', $req->customer_id)->orderByDesc('id')->limit(20)->pluck('numdoc')->all();
        } catch (\Throwable $e) { $erpReturns = []; }
        return view('b2b_return', ['req' => $req, 'bl' => $req->deliveryNote, 'blLines' => $lines, 'erpReturns' => $erpReturns]);
    }

    private function notify(PortalReturnRequest $req, $subject, $body)
    {
        $email = optional($req->user)->email;
        if ($email) PortalVendorMail::toUser($email, $subject, $body . "\n\n" . (B2bSetting::current()->company_name ?: ''));
    }

    private function decide(Request $request, $id, $status, $messageRequired)
    {
        $req = PortalReturnRequest::with('user')->findOrFail($id);
        if (!in_array($req->status, $status === 'done' ? ['accepted', 'new'] : ['new', 'accepted'], true)) return back()->with('error', 'Cette demande ne peut plus être modifiée.');
        $v = $request->validate(['message' => ($messageRequired ? 'required' : 'nullable') . '|string|max:2000'], ['message.required' => 'Indiquez la raison du refus : elle sera envoyée au client.']);
        $req->update(['status' => $status, 'vendor_message' => trim((string) ($v['message'] ?? '')) ?: $req->vendor_message, 'decided_by' => Auth::id(), 'decided_at' => now()]);
        return $req;
    }

    public function accept(Request $request, $id)
    {
        $req = $this->decide($request, $id, 'accepted', false);
        if (!$req instanceof PortalReturnRequest) return $req;
        $this->notify($req, 'Retour accepté ' . $req->number, "Bonjour,\n\nVotre demande de retour " . $req->number . " est acceptée. Merci de nous retourner la marchandise en indiquant " . $req->number . " sur le colis." . ($req->vendor_message ? "\n\n" . $req->vendor_message : ''));
        // « Remplacer et créer le retour » : on accepte puis on ouvre directement l'écran de retour de l'ERP pour ce bon de livraison
        if ($request->input('then') === 'create' && $req->delivery_note_id) {
            return redirect()->route('delivery_notes.salesreturns.create', $req->delivery_note_id)
                ->with('success', 'Demande ' . $req->number . ' acceptée (client prévenu par mail). Créez maintenant le retour, puis reliez-le sur la demande.');
        }
        return redirect()->route('b2b.returns.show', $req->id)->with('success', 'Demande acceptée, le client est prévenu par mail.');
    }

    public function refuse(Request $request, $id)
    {
        $req = $this->decide($request, $id, 'refused', true);
        if (!$req instanceof PortalReturnRequest) return $req;
        $this->notify($req, 'Retour refusé ' . $req->number, "Bonjour,\n\nNous ne pouvons pas donner suite à votre demande de retour " . $req->number . ".\n\n" . $req->vendor_message);
        return redirect()->route('b2b.returns.show', $req->id)->with('success', 'Demande refusée, le client est prévenu par mail.');
    }

    /** Le retour a été enregistré dans l'ERP (écran « Retour » du BL) : on le relie à la demande. */
    public function done(Request $request, $id)
    {
        $req = PortalReturnRequest::with('user')->findOrFail($id);
        $v = $request->validate(['erp_return_numdoc' => 'required|string|max:40', 'message' => 'nullable|string|max:2000'], ['erp_return_numdoc.required' => "Indiquez le numéro du retour enregistré dans l'ERP."]);
        $num = trim($v['erp_return_numdoc']);
        if (!SalesReturn::where('numdoc', $num)->where('customer_id', $req->customer_id)->exists()) {
            return back()->withInput()->with('error', 'Aucun retour « ' . $num . ' » pour ce client dans l\'ERP. Créez-le d\'abord avec « Créer le retour dans l\'ERP ».');
        }
        if (!in_array($req->status, ['new', 'accepted'], true)) return back()->with('error', 'Cette demande ne peut plus être modifiée.');
        $req->update(['status' => 'done', 'erp_return_numdoc' => $num, 'vendor_message' => trim((string) ($v['message'] ?? '')) ?: $req->vendor_message, 'decided_by' => Auth::id(), 'decided_at' => now()]);
        $this->notify($req, 'Retour enregistré ' . $req->number, "Bonjour,\n\nVotre retour " . $req->number . " a bien été enregistré (réf. " . $num . "). L'avoir correspondant suit sur votre compte." . ($req->vendor_message ? "\n\n" . $req->vendor_message : ''));
        return redirect()->route('b2b.returns.show', $req->id)->with('success', 'Retour relié à ' . $num . ', le client est prévenu par mail.');
    }

    public function file(Request $request, $id, $fileId)
    {
        return PortalReturns::fileResponse(PortalReturnRequest::findOrFail($id), $fileId, $request->boolean('dl'));
    }
}
