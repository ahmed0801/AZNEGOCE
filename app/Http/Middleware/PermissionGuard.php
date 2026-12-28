<?php

namespace App\Http\Middleware;

use App\Services\Permissions;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * Vérifie les autorisations par utilisateur (config/permissions.php).
 *  - /users (routes users.*) : toujours réservé aux rôles admin / master.
 *  - actions listées dans config('permissions.routes') : exigent l'autorisation correspondante
 *    (master = tout). Mode audit par défaut (PERMISSIONS_ENFORCE=false) : on journalise seulement.
 * Les routes non listées ne sont jamais touchées.
 */
class PermissionGuard
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();
        $route = $request->route();
        $name = $route ? $route->getName() : null;

        if ($user && $name) {
            // 1) gestion des comptes : jamais sans le bon rôle, quel que soit le mode
            if (Str::is('users.*', $name) && !in_array($user->role, (array) config('permissions.manage_roles', ['admin', 'master']), true)) {
                return $this->deny($request, 'La gestion des utilisateurs est réservée aux administrateurs.');
            }

            // 2) actions protégées par une autorisation
            $need = Permissions::requiredFor($name);
            if ($need && !$user->hasPermission($need)) {
                if (config('permissions.enforce')) {
                    return $this->deny($request, 'Vous n\'avez pas l\'autorisation pour cette action. Demandez à un administrateur.');
                }
                Log::warning('[permission] manque « ' . $need . ' » : ' . $user->role . ' #' . $user->id . ' ' . $request->method() . ' ' . $request->path() . ' (route: ' . $name . ')');
            }
        }

        return $next($request);
    }

    private function deny($request, $message)
    {
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json(['message' => $message, 'error' => $message], 403);
        }
        return response()->view('errors.permission', ['message' => $message], 403);
    }
}
