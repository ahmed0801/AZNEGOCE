<?php

namespace App\Http\Controllers;

use App\Services\Negobot\NegobotService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        return view('negobot', ['embed' => $request->boolean('embed'), 'chips' => $chips, 'user' => $u, 'configured' => (new NegobotService($u))->configured()]);
    }

    public function ask(Request $request)
    {
        $request->validate(['messages' => 'required|array|min:1|max:60', 'messages.*.role' => 'required|in:user,assistant', 'messages.*.content' => 'required|string|max:4000']);
        $u = Auth::user();
        $svc = new NegobotService($u);
        if (!$svc->configured()) return response()->json(['message' => "NEGOBOT n'est pas encore activé : ajoutez NEGOBOT_PROVIDER et NEGOBOT_API_KEY (clé gratuite) dans le fichier .env du serveur."], 503);

        $messages = array_values($request->input('messages'));
        if (end($messages)['role'] !== 'user') return response()->json(['message' => 'Question manquante.'], 422);

        $limit = (int) config('negobot.daily_limit');
        $today = DB::table('negobot_logs')->where('user_id', $u->id)->where('created_at', '>=', now()->startOfDay())->count();
        if ($limit > 0 && $today >= $limit) return response()->json(['message' => "Limite quotidienne atteinte ($limit questions). Réessayez demain ou demandez à un administrateur d'augmenter la limite."], 429);

        $t0 = microtime(true); $question = (string) end($messages)['content'];
        try {
            $r = $svc->ask($messages);
            $this->log($u, $question, $r['tools'], $r['in'], $r['out'], $t0, null);
            return response()->json(['answer' => $r['answer'], 'tools' => $r['tools']]);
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
