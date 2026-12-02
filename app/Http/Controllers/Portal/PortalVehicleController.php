<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Services\PlateLookup;
use Illuminate\Http\Request;

/** « Mes véhicules » du portail : ajout d'un véhicule par sa plaque. Toujours limité au client connecté. */
class PortalVehicleController extends Controller
{
    public function add(Request $r)
    {
        $u = $r->attributes->get('portal_user');
        $c = $u->customer;
        $v = $r->validate(['plate' => 'required|string|max:20']);
        if (!PlateLookup::valid($v['plate'])) return response()->json(['ok' => false, 'message' => 'Plaque invalide : vérifiez les caractères.'], 422);
        $n = PlateLookup::normalize($v['plate']);

        // déjà dans la liste du client : rien à créer
        $existing = PlateLookup::vehicleFor($c, $n, null);
        if ($existing) return response()->json(['ok' => true, 'existing' => true, 'message' => 'Ce véhicule est déjà dans votre liste.']);

        if (!PlateLookup::enabled()) return response()->json(['ok' => false, 'message' => "L'identification automatique n'est pas disponible. Indiquez le véhicule dans une demande de devis."], 200);
        $d = PlateLookup::lookup($n);
        if (!$d) return response()->json(['ok' => false, 'message' => 'Plaque non reconnue. Indiquez le véhicule dans une demande de devis : nous le garderons.'], 200);
        $veh = PlateLookup::vehicleFor($c, $n, $d);
        if (!$veh) return response()->json(['ok' => false, 'message' => "Le véhicule n'a pas pu être enregistré. Réessayez dans un instant."], 200);
        return response()->json(['ok' => true, 'message' => 'Véhicule ajouté : ' . trim($d['plate'] . ' ' . $d['label'])]);
    }
}
