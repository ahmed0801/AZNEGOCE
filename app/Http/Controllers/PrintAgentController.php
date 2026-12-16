<?php

namespace App\Http\Controllers;

use App\Models\B2bSetting;
use App\Models\PrintJob;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * API appelée par l'agent d'impression installé au magasin.
 * Authentification : en-tête  Authorization: Bearer <jeton>  (jeton affiché dans Portail B2B > Impression).
 * L'agent n'ouvre aucun port : c'est lui qui interroge le serveur.
 */
class PrintAgentController extends Controller
{
    private function authorizeAgent(Request $request)
    {
        $s = B2bSetting::current();
        $token = $request->bearerToken() ?: $request->header('X-Agent-Token');
        if (!$s->agent_token || !$token || !hash_equals($s->agent_token, (string) $token)) {
            abort(401, 'Jeton invalide');
        }
        $s->forceFill(['agent_last_seen' => now()])->saveQuietly();
    }

    /** Liste des imprimantes Windows envoyée par l'agent (en-tête X-Agent-Printers = JSON en base64). */
    private function storePrinters(Request $request)
    {
        $h = $request->header('X-Agent-Printers');
        if (!$h) return;
        $j = json_decode((string) base64_decode($h, true), true);
        if (!is_array($j) || !isset($j['list']) || !is_array($j['list'])) return;
        $list = [];
        foreach ($j['list'] as $n) {
            if (is_string($n) && $n !== '' && count($list) < 60) $list[] = mb_substr($n, 0, 150);
        }
        $new = ['list' => $list, 'default' => isset($j['default']) && is_string($j['default']) ? mb_substr($j['default'], 0, 150) : ''];
        $s = B2bSetting::current();
        if ($s->agent_printers !== $new) {
            $s->forceFill(['agent_printers' => $new])->saveQuietly();
        }
    }

    /** Prochain ticket à imprimer (ou 204 s'il n'y en a pas). */
    public function next(Request $request)
    {
        $this->authorizeAgent($request);
        $this->storePrinters($request);

        // un ticket resté « en cours » plus de 2 minutes (agent arrêté) est remis en file
        PrintJob::where('status', 'printing')
            ->where('claimed_at', '<', now()->subMinutes(2))
            ->update(['status' => 'pending']);

        // trop d'échecs : on abandonne
        PrintJob::where('status', 'pending')->where('attempts', '>=', PrintJob::MAX_ATTEMPTS)
            ->update(['status' => 'failed', 'error' => 'Abandonné après plusieurs tentatives']);

        $job = DB::transaction(function () {
            $j = PrintJob::where('status', 'pending')->orderBy('id')->lockForUpdate()->first();
            if ($j) {
                $j->status = 'printing';
                $j->attempts = $j->attempts + 1;
                $j->claimed_at = now();
                $j->save();
            }
            return $j;
        });

        if (!$job) return response()->noContent();

        return response()->json([
            'id'      => $job->id,
            'ip'      => $job->printer_ip,
            'port'    => (int) $job->printer_port,
            'copies'  => (int) $job->copies,
            'printer' => (function ($n) { return $n === '__network__' ? '' : (string) $n; })($job->printer_name ?: B2bSetting::current()->printer_name),   // imprimante choisie dans l'ERP (mode Windows)
            'payload' => $job->payload,   // base64
        ]);
    }

    /** Résultat de l'impression. */
    public function ack(Request $request, $id)
    {
        $this->authorizeAgent($request);
        $data = $request->validate(['ok' => 'required|boolean', 'error' => 'nullable|string|max:255']);

        $job = PrintJob::findOrFail($id);
        if ($data['ok']) {
            $job->update(['status' => 'done', 'printed_at' => now(), 'error' => null]);
        } else {
            // on remet en file tant qu'il reste des tentatives
            $job->update([
                'status' => $job->attempts >= PrintJob::MAX_ATTEMPTS ? 'failed' : 'pending',
                'error'  => isset($data['error']) ? $data['error'] : 'Erreur inconnue',
            ]);
        }
        return response()->json(['ok' => true]);
    }

    /** Simple signal de vie (l'agent l'appelle aussi à chaque interrogation). */
    public function ping(Request $request)
    {
        $this->authorizeAgent($request);
        return response()->json(['ok' => true, 'time' => now()->toIso8601String()]);
    }
}
