<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PortalQuote;
use App\Services\PortalGarage;
use App\Services\PortalVendorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/** « Mon garage » : véhicules du client, pièces déjà achetées pour chacun, kit vidange en un clic. Toujours limité au client connecté. */
class PortalGarageController extends Controller
{
    private function ctx(Request $r)
    {
        $u = $r->attributes->get('portal_user');
        return [$r->attributes->get('portal_settings'), $u, $u->customer, $r->attributes->get('portal_customer_settings')];
    }

    private function view($name, Request $r, $c, array $data = [])
    {
        return view($name, ['s' => $r->attributes->get('portal_settings'), 'pUser' => $r->attributes->get('portal_user'), 'customer' => $c, 'cs' => $r->attributes->get('portal_customer_settings')] + $data);
    }

    public function index(Request $r)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        list($vehicles, $stats) = PortalGarage::vehicles($c);
        return $this->view('portal.garage', $r, $c, ['vehicles' => $vehicles, 'stats' => $stats, 'plateOn' => \App\Services\PlateLookup::enabled()]);
    }

    public function show(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $v = $c->vehicles()->where('id', $id)->firstOrFail();                 // jamais le véhicule d'un autre client
        $showPrices = (bool) ($s->show_prices && $cs->show_prices);
        return $this->view('portal.garage_vehicle', $r, $c, [
            'v' => $v, 'history' => PortalGarage::history($c, $v->id), 'showPrices' => $showPrices, 'quotesOnly' => $s->quotesOnly(),
            'kit' => (array) config('portalgarage.kit_vidange', []),
        ]);
    }

    /** Kit vidange : crée une demande de devis préremplie pour ce véhicule (le vendeur propose les références adaptées). */
    public function kit(Request $r, $id)
    {
        list($s, $u, $c, $cs) = $this->ctx($r);
        $v = $c->vehicles()->where('id', $id)->firstOrFail();
        $lines = [];
        foreach ((array) config('portalgarage.kit_vidange', []) as $l) {
            $des = trim((string) ($l['designation'] ?? ''));
            if ($des !== '') $lines[] = ['reference' => null, 'designation' => mb_substr($des, 0, 255), 'brand' => null, 'qty' => max(1, (int) ($l['qty'] ?? 1))];
        }
        if (!$lines) return back()->withErrors(['kit' => "Le kit vidange n'est pas configuré."]);

        // double clic / rafraîchissement : on renvoie la demande déjà créée il y a moins de 10 minutes
        $dup = PortalQuote::where('customer_id', $c->id)->where('vehicle_id', $v->id)->where('note', 'like', 'Kit vidange%')->where('created_at', '>=', now()->subMinutes(10))->orderByDesc('id')->first();
        if ($dup) return redirect()->route('portal.quote', ['id' => $dup->id])->with('status', 'Votre demande de kit vidange ' . $dup->number . ' est déjà envoyée.');

        $vehText = trim(PortalGarage::plate($v) . ' ' . PortalGarage::label($v));
        try {
            $q = DB::transaction(function () use ($u, $c, $v, $vehText, $lines) {
                $q = PortalQuote::create([
                    'customer_id' => $c->id, 'b2b_user_id' => $u->id, 'status' => 'new', 'vehicle_id' => $v->id,
                    'vehicle_text' => mb_substr($vehText, 0, 255),
                    'note' => "Kit vidange demandé depuis « Mon garage » pour " . $vehText . ". Merci de proposer l'huile adaptée à la préconisation constructeur et les filtres compatibles.",
                    'lines_count' => count($lines),
                ]);
                $q->number = 'DEV-' . str_pad($q->id, 6, '0', STR_PAD_LEFT);
                $q->save();
                foreach ($lines as $l) $q->lines()->create($l);
                return $q;
            });
        } catch (\Throwable $e) {
            Log::channel('single')->error('portal garage kit failed', ['user' => $u->id, 'e' => $e->getMessage()]);
            return back()->withErrors(['kit' => "La demande n'a pas pu être enregistrée. Réessayez dans un instant."]);
        }
        $q->log('client', 'created', 'Kit vidange (Mon garage)', $u->name);
        PortalVendorMail::send($s, 'Kit vidange ' . $q->number . ' - ' . $c->name, "Demande de kit vidange (Mon garage) " . $q->number . "\n\nClient : " . $c->name . "\nVéhicule : " . $vehText . "\n\nTraiter dans l'ERP : Demandes de devis.");
        return redirect()->route('portal.quote', ['id' => $q->id])->with('status', 'Votre demande de kit vidange ' . $q->number . ' a bien été envoyée. Nous vous répondons avec un devis.');
    }
}
