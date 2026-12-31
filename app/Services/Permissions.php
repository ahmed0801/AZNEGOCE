<?php

namespace App\Services;

use App\Models\Permission;

/** Lecture de config/permissions.php + synchronisation avec la table `permissions`. */
class Permissions
{
    /** Crée en base les autorisations du catalogue qui n'existent pas encore (idempotent, très léger). */
    public static function sync()
    {
        try {
            $have = Permission::pluck('key')->all();
            foreach (config('permissions.groups', []) as $g) {
                foreach ($g['perms'] as $p) {
                    if (!in_array($p['key'], $have, true)) {
                        Permission::create(['key' => $p['key'], 'label' => $p['label']]);
                        $have[] = $p['key'];
                    }
                }
            }
        } catch (\Throwable $e) { /* jamais bloquant */ }
    }

    /** Autorisation exigée pour un nom de route, ou null si la route est libre. */
    public static function requiredFor($routeName)
    {
        foreach ((array) config('permissions.routes', []) as $perm => $patterns) {
            foreach ($patterns as $pat) {
                if ($pat === $routeName || (strpos($pat, '*') !== false && \Illuminate\Support\Str::is($pat, $routeName))) return $perm;
            }
        }
        return null;
    }

    /** Toutes les clés du catalogue. */
    public static function allKeys()
    {
        $all = [];
        foreach (config('permissions.groups', []) as $g) foreach ($g['perms'] as $p) $all[] = $p['key'];
        return $all;
    }

    /** Clés du profil d'un rôle. $safe = profil prudent (commande permissions:apply-presets) ; sinon tout pour tous les rôles. */
    public static function presetKeys($role, $safe = false)
    {
        if ($role === 'master') return self::allKeys();
        if ($safe) $keys = (array) (config('permissions.safe_presets')[$role] ?? []);
        else {
            $p = config('permissions.presets');
            $keys = is_array($p) ? (array) ($p[$role] ?? []) : self::allKeys();
        }
        // Autorisations sensibles jamais cochées d'office par le profil d'un rôle (ex. bulletins de salaire)
        return array_values(array_diff($keys, (array) config('permissions.never_preset', [])));
    }
}
