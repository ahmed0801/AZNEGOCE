<?php

namespace App\Console\Commands;

use App\Services\AppSettings;
use App\Services\TeamSpace;
use Illuminate\Console\Command;

/** Facultatif : php artisan team:purge  (la purge se fait déjà seule une fois par jour à l'ouverture de l'espace équipe). */
class TeamPurge extends Command
{
    protected $signature = 'team:purge {--dry : afficher sans supprimer}';
    protected $description = "Supprime les documents de l'espace équipe plus vieux que la durée de conservation (hors épinglés et bulletins de salaire)";

    public function handle()
    {
        if (!TeamSpace::ready()) { $this->error("Espace équipe non installé (migrations)."); return 1; }
        $days = TeamSpace::retentionDays();
        if ($days <= 0) { $this->info('Conservation illimitée : rien à supprimer.'); return 0; }
        if ($this->option('dry')) {
            $p = TeamSpace::previewExpired($days);
            $this->info($p['n'] . ' document(s), ' . TeamSpace::humanSize($p['bytes']) . ' seraient supprimés.');
            return 0;
        }
        $n = 0; $b = 0;
        do {
            $r = TeamSpace::purge($days, 500);
            $n += $r['n']; $b += $r['bytes'];
        } while ($r['n'] >= 500);
        AppSettings::set('team_purge_last', date('Y-m-d'));
        $this->info($n . ' document(s) supprimé(s), ' . TeamSpace::humanSize($b) . ' libérés.');
        return 0;
    }
}
