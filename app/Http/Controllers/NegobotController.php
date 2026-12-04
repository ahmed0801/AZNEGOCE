<?php

namespace App\Http\Controllers;

use App\Services\Negobot\NegobotQuick;
use App\Services\Negobot\NegobotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/** NEGOBOT : assistant ERP en lecture seule + recherche web (API Claude). */
class NegobotController extends Controller
{
    public function page(Request $request)
    {
        $u = Auth::user();
        $role = $u->role;
        $chips = ['Quels articles sont sous leur seuil de stock ?', 'Cherche les plaquettes de frein en stock', 'Quel est le stock et l\'historique de vente de la référence …'];
        if (!in_array($role, ['preparateur', 'livreur'], true)) $chips[] = 'Donne-moi la fiche du client … (solde, derniers BL)';
        if (in_array($role, ['admin', 'master', 'comptable'], true)) { $chips[] = 'Quel est le chiffre d\'affaires de ce mois et les 10 meilleurs clients ?'; $chips[] = 'Quelles factures sont en retard de paiement ?'; $chips[] = 'Propose-moi les articles à recommander cette semaine'; }
        $chips[] = 'Que signifie le code défaut P0420 et quelles pièces vérifier ?';
        $chips[] = 'Cherche l\'équivalent OE de la référence …';
        $quick = new NegobotQuick($role);
        return view('negobot', ['embed' => $request->boolean('embed'), 'chips' => $chips, 'user' => $u, 'configured' => (new NegobotService($u))->configured(), 'commands' => $quick->commands()]);
    }

    /** Pastilles du bouton flottant : calcul SQL pur, aucun appel IA, cache 5 min. */
    public function pulse()
    {
        try { $items = (new NegobotQuick(Auth::user()->role))->pulse(); } catch (\Throwable $e) { $items = []; }
        return response()->json(['items' => $items, 'total' => array_sum(array_column($items, 'n'))]);
    }

    /** Commandes « / » : réponse instantanée depuis l'ERP, sans IA ni quota. */
    public function quick(Request $request)
    {
        $request->validate(['command' => 'required|string|max:200']);
        $u = Auth::user();
        $r = null;
        try { $r = (new NegobotQuick($u->role))->run($request->input('command')); } catch (\Throwable $e) { \Log::error('[negobot] quick ' . $e->getMessage()); }
        if ($r === null) return response()->json(['message' => 'Commande inconnue. Tapez /aide pour la liste.'], 422);
        return response()->json(['answer' => $r, 'tools' => ['commande rapide']]);
    }

    public function ask(Request $request)
    {
        $request->validate(['messages' => 'required|array|min:1|max:60', 'messages.*.role' => 'required|in:user,assistant', 'messages.*.content' => 'required|string|max:4000', 'context' => 'nullable|array', 'context.path' => 'nullable|string|max:300', 'context.title' => 'nullable|string|max:200', 'context.sel' => 'nullable|string|max:600']);
        $u = Auth::user();
        $svc = new NegobotService($u);
        if (!$svc->configured()) return response()->json(['message' => "NEGOBOT n'est pas encore activé : ajoutez NEGOBOT_PROVIDER et NEGOBOT_API_KEY (clé gratuite) dans le fichier .env du serveur."], 503);

        $messages = array_values($request->input('messages'));
        if (end($messages)['role'] !== 'user') return response()->json(['message' => 'Question manquante.'], 422);

        // Commande rapide « /… » : lue directement dans l'ERP, sans IA, sans quota
        $rawLast = trim((string) end($messages)['content']);
        if ($rawLast !== '' && $rawLast[0] === '/') {
            try { $qr = (new NegobotQuick($u->role))->run($rawLast); } catch (\Throwable $e) { \Log::error('[negobot] quick ' . $e->getMessage()); $qr = "⚠️ Cette commande a échoué. Réessayez ou posez la question normalement."; }
            return response()->json(['answer' => $qr !== null ? $qr : "Commande inconnue. Tapez `/aide` pour voir la liste.", 'tools' => ['commande rapide']]);
        }
        // Politesse : réponse locale, aucun appel IA
        $lastText = trim(mb_strtolower((string) end($messages)['content']));
        if (preg_match('/^(bonjour|bonsoir|salut|hello|coucou|merci|merci beaucoup|ok|super|parfait|top|d\'accord)[\s!.]*$/u', $lastText)) {
            $thanks = preg_match('/^(merci|ok|super|parfait|top|d\'accord)/u', $lastText);
            return response()->json(['answer' => $thanks ? "Avec plaisir ! Dites-moi si je peux vous aider sur autre chose." : 'Bonjour ' . \Illuminate\Support\Str::before($u->name, ' ') . " ! Que cherchez-vous : un article, un client, un document ? Tapez `/` pour les commandes rapides ou `/briefing` pour le point du jour.", 'tools' => []]);
        }
        // Même première question posée il y a moins de 3 min par le même profil : réponse mémorisée
        $ck = null;
        if (count($messages) === 1 && !$request->input('context.sel')) {
            $ck = 'nb:a:' . md5($u->role . '|' . $lastText . '|' . (string) $request->input('context.path'));
            try { $hit = Cache::get($ck); if (is_array($hit)) return response()->json($hit); } catch (\Throwable $e) {}
        }

        $limit = (int) config('negobot.daily_limit');
        $today = DB::table('negobot_logs')->where('user_id', $u->id)->where('created_at', '>=', now()->startOfDay())->count();
        if ($limit > 0 && $today >= $limit) return response()->json(['message' => "Limite quotidienne atteinte ($limit questions). Réessayez demain ou demandez à un administrateur d'augmenter la limite."], 429);

        $t0 = microtime(true); $question = (string) end($messages)['content'];
        try {
            $r = $svc->ask($messages, (array) $request->input('context', []));
            $this->log($u, $question, $r['tools'], $r['in'], $r['out'], $t0, null);
            $payload = ['answer' => $r['answer'], 'tools' => $r['tools']];
            if ($ck && trim($r['answer']) !== '' && strpos($r['answer'], "Je n'ai pas réussi") !== 0) { try { Cache::put($ck, $payload, 180); } catch (\Throwable $e) {} }
            return response()->json($payload);
        } catch (\Throwable $e) {
            \Log::error('[negobot] ' . $e->getMessage());
            $this->log($u, $question, [], 0, 0, $t0, $e->getMessage());
            $msg = $e instanceof \RuntimeException ? $e->getMessage() : "NEGOBOT n'a pas pu répondre (" . class_basename($e) . '). Réessayez dans un instant.';
            return response()->json(['message' => $msg], 502);
        }
    }

    private function log($u, $q, array $tools, $in, $out, $t0, $err)
    {
        try {
            DB::table('negobot_logs')->insert(['user_id' => $u->id, 'role' => $u->role, 'question' => mb_substr($q, 0, 2000), 'tools' => mb_substr(implode(', ', $tools), 0, 490),
                'input_tokens' => $in, 'output_tokens' => $out, 'ms' => (int) ((microtime(true) - $t0) * 1000), 'error' => $err ? mb_substr($err, 0, 290) : null, 'created_at' => now(), 'updated_at' => now()]);
        } catch (\Throwable $e) { /* table absente : pas de journal, jamais bloquant */ }
    }
}
