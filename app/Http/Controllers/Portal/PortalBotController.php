<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Services\Negobot\PortalBotData;
use App\Services\Negobot\PortalBotQuick;
use App\Services\Negobot\PortalBotService;
use App\Services\Negobot\PortalBotTools;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/**
 * Assistant du portail client. Ordre d'économie : 1) réponse rapide sans IA ; 2) cache ; 3) IA gratuite avec plafonds
 * par utilisateur et global. Le client est TOUJOURS celui de la session : le navigateur ne fournit jamais d'identifiant.
 */
class PortalBotController extends Controller
{
    private function counter($key, $ttl = 90000)
    {
        try { Cache::add($key, 0, $ttl); return (int) Cache::get($key, 0); } catch (\Throwable $e) { return 0; }
    }

    private function bump($key) { try { Cache::increment($key); } catch (\Throwable $e) { } }

    public function ask(Request $request)
    {
        try {
            return $this->run($request);
        } catch (\Throwable $e) {
            \Log::error('[negobot-portail] ' . get_class($e) . ' : ' . $e->getMessage() . ' @ ' . basename($e->getFile()) . ':' . $e->getLine());
            return response()->json(['ok' => true, 'via' => 'error', 'cards' => [], 'chips' => [],
                'answer' => "Je n'ai pas pu traiter cette demande pour le moment. Contactez-nous ou faites une demande de devis depuis le portail." . (config('app.debug') ? "\n\n`" . get_class($e) . ' : ' . $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')`' : '')]);
        }
    }

    private function run(Request $request)
    {
        if (!config('negobot.portal_enabled', true)) return response()->json(['ok' => false, 'message' => "L'assistant est indisponible."], 404);
        $u = $request->attributes->get('portal_user');
        $cs = $request->attributes->get('portal_customer_settings');
        $s = $request->attributes->get('portal_settings');
        if (!$u || !$cs || !$s) {
            \Log::warning("[negobot-portail] route hors du groupe PortalAuth : la session du portail n'est pas chargée (voir routes/portal_assistant_routes.php.txt).");
            return response()->json(['ok' => true, 'via' => 'error', 'cards' => [], 'chips' => [], 'answer' => "L'assistant n'est pas correctement installé (route hors du groupe PortalAuth)."]);
        }
        if ($s->quotesOnly()) return response()->json(['ok' => true, 'via' => 'off', 'cards' => [], 'chips' => [], 'answer' => "L'assistant est indisponible sur ce portail."]);

        $message = trim(mb_substr(strip_tags((string) $request->input('message', '')), 0, 300));
        if ($message === '') return response()->json(['ok' => false, 'message' => 'Message vide.'], 422);

        $data = new PortalBotData($s, $u, $u->customer, $cs);

        // 1) réponses rapides : aucun crédit IA
        try {
            $q = (new PortalBotQuick($data))->handle($message);
        } catch (\Throwable $e) { \Log::warning('[negobot-portail] quick : ' . $e->getMessage()); $q = null; }
        if ($q) return response()->json(['ok' => true] + $q);

        // 2) cache (même question du même client, 5 min)
        $hist = [];
        foreach (array_slice((array) $request->input('history', []), -4) as $h) {
            if (!is_array($h) || !isset($h['role'], $h['content']) || !in_array($h['role'], ['user', 'assistant'], true)) continue;
            $hist[] = ['role' => $h['role'], 'content' => trim(mb_substr(strip_tags((string) $h['content']), 0, 500))];
        }
        $svc = new PortalBotService(new PortalBotTools($data));
        $chips = (new PortalBotQuick($data))->chips();
        $contact = $data->shop();
        $fallback = "Je n'ai pas pu traiter cette demande automatiquement. " . (!empty($contact['telephone']) ? 'Appelez-nous au ' . $contact['telephone'] : "Contactez-nous") . ' ou faites une demande de devis depuis le portail.';
        if (!$svc->configured()) return response()->json(['ok' => true, 'answer' => $fallback, 'cards' => [], 'chips' => $chips, 'via' => 'off']);

        $ckey = 'pb:a:' . $u->customer_id . ':' . md5(mb_strtolower($message));
        if (!$hist) { try { $hit = Cache::get($ckey); } catch (\Throwable $e) { $hit = null; } if (is_array($hit)) return response()->json(['ok' => true, 'via' => 'cache', 'chips' => []] + $hit); }

        // 3) plafonds IA : par utilisateur, puis global (protège le quota gratuit partagé avec l'équipe)
        $day = date('Ymd');
        $kU = 'pb:u:' . $u->id . ':' . $day; $kT = 'pb:t:' . $day;
        $perUser = (int) config('negobot.portal_daily_user', 12); $total = (int) config('negobot.portal_daily_total', 300);
        if ($this->counter($kU) >= $perUser) {
            return response()->json(['ok' => true, 'via' => 'limit', 'cards' => [], 'chips' => $chips, 'answer' => "Vous avez atteint la limite de questions libres pour aujourd'hui. Les recherches par **référence**, vos **commandes**, **devis**" . ($data->finance() ? ', **factures** et votre **solde**' : '') . " restent disponibles. " . (!empty($contact['telephone']) ? 'Pour le reste : ' . $contact['telephone'] . '.' : '')]);
        }
        if ($this->counter($kT) >= $total) {
            return response()->json(['ok' => true, 'via' => 'limit', 'cards' => [], 'chips' => $chips, 'answer' => "L'assistant est très sollicité en ce moment. Vous pouvez toujours chercher une **référence**, consulter vos commandes et devis, ou nous contacter" . (!empty($contact['telephone']) ? ' au ' . $contact['telephone'] : '') . '.']);
        }
        $this->bump($kU); $this->bump($kT);

        try {
            $messages = array_merge($hist, [['role' => 'user', 'content' => $message]]);
            $r = $svc->ask($messages, []);
            $out = ['answer' => $r['answer'], 'cards' => $data->cards, 'chips' => [], 'via' => 'ai'];
            if (!$hist) { try { Cache::put($ckey, ['answer' => $out['answer'], 'cards' => $out['cards']], 300); } catch (\Throwable $e) { } }
            return response()->json(['ok' => true] + $out);
        } catch (\Throwable $e) {
            \Log::warning('[negobot-portail] IA : ' . $e->getMessage());
            return response()->json(['ok' => true, 'answer' => $fallback, 'cards' => [], 'chips' => $chips, 'via' => 'error']);
        }
    }
}
