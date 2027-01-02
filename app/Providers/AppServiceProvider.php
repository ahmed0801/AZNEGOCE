<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
         Paginator::useBootstrap(); // Ajoute cette ligne

         // Impression automatique du bon de préparation pour les commandes / BL créés par un vendeur (réglage : Portail B2B > Impression)
         \App\Services\ErpAutoPrint::register();
    }
}
