<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\User;
use App\Services\Permissions;
use Illuminate\Console\Command;

/**
 * Donne à chaque utilisateur les autorisations du profil PRUDENT de son rôle (config/permissions.php › safe_presets).
 * AJOUTE seulement : ne retire jamais une autorisation déjà accordée. À lancer une fois avant PERMISSIONS_ENFORCE=true.
 *   php artisan permissions:apply-presets --dry-run
 *   php artisan permissions:apply-presets
 */
class PermissionsApplyPresets extends Command
{
    protected $signature = 'permissions:apply-presets {--role= : un seul rôle} {--dry-run : affiche sans modifier}';
    protected $description = 'Ajoute à chaque utilisateur les autorisations de son rôle (sans rien retirer)';

    public function handle()
    {
        Permissions::sync();
        $ids = Permission::pluck('id', 'key')->all();
        $q = User::with('permissions')->where('role', '!=', 'master');
        if ($this->option('role')) $q->where('role', $this->option('role'));
        $total = 0;
        foreach ($q->get() as $u) {
            $have = $u->permissions->pluck('key')->all();
            $add = array_values(array_diff(Permissions::presetKeys($u->role, true), $have));
            if (!$add) { $this->line(sprintf('%-22s %-12s déjà complet', $u->name, $u->role)); continue; }
            $this->info(sprintf('%-22s %-12s + %s', $u->name, $u->role, implode(', ', $add)));
            if (!$this->option('dry-run')) {
                $u->permissions()->syncWithoutDetaching(array_values(array_intersect_key($ids, array_flip($add))));
            }
            $total++;
        }
        $this->line($this->option('dry-run') ? "Simulation : $total utilisateur(s) seraient mis à jour." : "$total utilisateur(s) mis à jour.");
        return 0;
    }
}
