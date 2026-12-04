<?php

namespace App\Http\Controllers;

use App\Services\RadarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Radar : page des points d'attention (calcul SQL, sans IA). */
class RadarController extends Controller
{
    public function index()
    {
        $u = Auth::user();
        $secs = RadarService::sectionsFor($u->role);
        if (!$secs) abort(403, "Le Radar n'est pas disponible pour votre profil.");
        $snap = null; $error = null;
        try { $snap = (new RadarService())->snapshot(); } catch (\Throwable $e) { \Log::error('[radar] ' . $e->getMessage()); $error = "Le calcul du Radar a échoué : " . mb_substr($e->getMessage(), 0, 160); }
        if (!$snap && !$error) $error = "Le Radar n'est pas encore installé : lancez « php artisan migrate » sur le serveur.";
        $data = $snap ? RadarService::filterFor($snap, $u->role) : ['sections' => [], 'built_at' => null];
        return view('radar', ['data' => $data, 'titles' => $secs, 'error' => $error, 'finance' => in_array($u->role, RadarService::FINANCE, true), 'company' => config('app.name'), 'cfg' => config('radar')]);
    }

    public function rebuild(Request $request)
    {
        $u = Auth::user();
        if (!RadarService::sectionsFor($u->role)) return response()->json(['message' => 'Accès refusé.'], 403);
        try { $snap = (new RadarService())->snapshot(true); }
        catch (\Throwable $e) { \Log::error('[radar] rebuild ' . $e->getMessage()); return response()->json(['message' => 'Le calcul a échoué : ' . mb_substr($e->getMessage(), 0, 160)], 500); }
        return response()->json(['ok' => true]);
    }
}
