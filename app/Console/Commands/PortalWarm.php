<?php

namespace App\Console\Commands;

use App\Models\B2bSetting;
use App\Services\PortalCatalogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

/** Préchauffe les compteurs du catalogue portail : à lancer après un déploiement ou une importation d'articles. */
class PortalWarm extends Command
{
    protected $signature = 'portal:warm';
    protected $description = 'Recalcule et met en cache les compteurs marques/familles du portail (accueil rapide)';

    public function handle()
    {
        $t = microtime(true);
        $svc = new PortalCatalogService(B2bSetting::current());
        $val = $svc->computeFilterOptions();
        Cache::put(PortalCatalogService::filterKey(), $val, 3600);
        Cache::forever(PortalCatalogService::filterKey() . '_stale', $val);
        Cache::forget('portal_featured_brands_v3');
        $svc->featuredBrands();
        $this->info('OK : ' . (int) ($val['total'] ?? 0) . ' références, ' . count($val['brands'] ?? []) . ' marques, en ' . round(microtime(true) - $t, 1) . ' s');
        return 0;
    }
}
