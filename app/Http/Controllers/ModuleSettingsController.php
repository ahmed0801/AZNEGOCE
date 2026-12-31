<?php

namespace App\Http\Controllers;

use App\Services\AppSettings;
use Illuminate\Http\Request;

class ModuleSettingsController extends Controller
{
    public function index()
    {
        return view('settings.modules', ['tournee' => AppSettings::tourneeEnabled()]);
    }

    public function save(Request $request)
    {
        $u = auth()->user();
        $can = $u && (!method_exists($u, 'hasPermission') || $u->hasPermission('edit_settings'));
        if (!$can) {
            return redirect()->route('modules.settings')->with('error', "Vous n'avez pas l'autorisation de modifier les paramètres.");
        }
        try {
            AppSettings::set('tournee_enabled', $request->boolean('tournee_enabled') ? '1' : '0');
        } catch (\Throwable $e) {
            return redirect()->route('modules.settings')->with('error', "Enregistrement impossible : la migration « app_settings » a-t-elle été lancée ?");
        }
        return redirect()->route('modules.settings')->with('success', 'Réglage enregistré : module Tournées ' . ($request->boolean('tournee_enabled') ? 'activé.' : 'désactivé (boutons masqués).'));
    }
}
