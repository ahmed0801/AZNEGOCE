<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use Illuminate\Support\Facades\Auth;

/** Page d'accueil du préparateur : gros boutons vers ses pages de travail (smartphone / PDA). */
class PreparateurController extends Controller
{
    public function home()
    {
        $open = 0;
        try { $open = Inventory::where('status', 'en_cours')->count(); } catch (\Throwable $e) { /* table absente : pas de pastille */ }
        return view('preparateur_home', ['user' => Auth::user(), 'openInventories' => $open]);
    }
}
