<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Cantonne certains rôles (préparateur) à leurs pages : le dashboard chiffre d'affaires est remplacé par l'espace
 * préparateur, le menu est réduit, et les pages hors liste sont journalisées (mode doux) ou refusées (mode strict).
 * Les autres rôles ne sont pas touchés.
 */
class RoleScope
{
    /** Utilisable comme middleware seul (facultatif) : l'ERP l'appelle déjà via InjectPortalOrdersNotifier. */
    public function handle($request, Closure $next)
    {
        if ($early = self::guard($request)) return $early;
        return self::decorate($request, $next($request));
    }

    private static function cfg()
    {
        $user = Auth::user();
        return $user ? config('roles.' . $user->role) : null;
    }

    /** Renvoie une réponse (redirection ou 403) si la page n'est pas pour ce rôle, sinon null. */
    public static function guard($request)
    {
        $cfg = self::cfg(); $user = Auth::user();
        if (!$cfg) return null;

        $route = $request->route();
        $name = $route ? $route->getName() : null;
        $homeOk = \Illuminate\Support\Facades\Route::has($cfg['home']);

        // Le tableau de bord général (chiffre d'affaires…) n'est pas fait pour ce rôle : on l'envoie sur son espace.
        if ($homeOk && $request->isMethod('GET') && in_array($name, ['dashboard', 'admin.dashboard'], true)) {
            return redirect()->route($cfg['home']);
        }

        if ($name === null || !Str::is($cfg['allow'], $name)) {
            if (!empty($cfg['strict']) && $homeOk) {
                if ($request->expectsJson() || $request->ajax()) return response()->json(['message' => 'Cette page n\'est pas disponible pour votre profil.'], 403);
                return response()->view('errors.role_scope', ['home' => route($cfg['home'])], 403);
            }
            Log::warning('[role-scope] ' . $user->role . ' #' . $user->id . ' ' . $request->method() . ' ' . $request->path() . ' (route: ' . ($name ?: 'sans nom') . ')');
        }
        return null;
    }

    /** Ajoute le script qui réduit le menu latéral. */
    public static function decorate($request, $response)
    {
        $cfg = self::cfg();
        return $cfg ? self::inject($request, $response, $cfg) : $response;
    }

    /** Réduit le menu latéral aux pages du rôle (confort d'affichage ; la vraie protection est le mode strict). */
    private static function inject($request, $response, array $cfg)
    {
        try {
            if (!$request->isMethod('GET') || $request->ajax() || $request->expectsJson()) return $response;
            if (!method_exists($response, 'getContent') || $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse || $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) return $response;
            if ($response->getStatusCode() !== 200 || stripos((string) $response->headers->get('Content-Type'), 'text/html') === false) return $response;
            $html = $response->getContent();
            if (!is_string($html) || stripos($html, '</body>') === false || strpos($html, 'role-menu.js') !== false) return $response;
            $tag = '<script charset="utf-8" src="' . e(asset('assets/js/role-menu.js')) . '?v=1" data-home="' . e(route($cfg['home'], [], false)) . '" data-allow="' . e(json_encode($cfg['menu'])) . '"></script>';
            $pos = strripos($html, '</body>');
            $response->setContent(substr($html, 0, $pos) . $tag . substr($html, $pos));
        } catch (\Throwable $e) { /* jamais bloquant */ }
        return $response;
    }
}
