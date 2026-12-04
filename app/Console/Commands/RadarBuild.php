<?php

namespace App\Console\Commands;

use App\Services\EquivalentService;
use App\Services\RadarService;
use Illuminate\Console\Command;

class RadarBuild extends Command
{
    protected $signature = 'radar:build';
    protected $description = 'Recalcule le Radar (clients à relancer, stock dormant, marges, devis, impayés, ruptures) et resynchronise les équivalents';

    public function handle()
    {
        $t = microtime(true);
        (new RadarService())->build();
        try { $n = (new EquivalentService())->resync(); } catch (\Throwable $e) { $n = 0; }
        $this->info('Radar calculé en ' . round(microtime(true) - $t, 1) . ' s' . ($n ? " ; $n équivalence(s) orpheline(s) retirée(s)" : '') . '.');
        return 0;
    }
}
