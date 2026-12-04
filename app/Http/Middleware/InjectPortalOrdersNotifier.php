<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

/**
 * Ajoute automatiquement le script d'alertes « Commandes portail » à TOUTES les pages HTML de l'ERP
 * (dashboard, ventes, clients…) pour les utilisateurs connectés, sans modifier chaque page.
 */
class InjectPortalOrdersNotifier
{
    public function handle($request, Closure $next)
    {
        // Espace par rôle (préparateur) : redirection du dashboard, journal / blocage des pages hors liste.
        try { if ($early = RoleScope::guard($request)) return $early; } catch (\Throwable $e) { /* jamais bloquant */ }

        $response = $next($request);
        try { $response = RoleScope::decorate($request, $response); } catch (\Throwable $e) { /* jamais bloquant */ }

        try {
            $pd = strtolower((string) config('portal.domain'));
            if ($pd !== '' && strtolower($request->getHost()) === $pd) return $response;
            $noBell = Auth::check() && Auth::user()->role === 'preparateur';   // pas de cloche « commandes portail » pour le préparateur
            if (!Auth::check() || $request->ajax() || $request->expectsJson() || !$request->isMethod('GET')) return $response;
            if (!method_exists($response, 'getContent') || $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse || $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) return $response;
            if ($response->getStatusCode() !== 200) return $response;
            $ct = (string) $response->headers->get('Content-Type');
            if (stripos($ct, 'text/html') === false) return $response;
            $path = $request->path();
            if (preg_match('#(^|/)(print|export|pdf|portail)(/|$)|^api/#i', $path)) return $response;   // impressions, exports, API

            $html = $response->getContent();
            if (!is_string($html) || stripos($html, '</body>') === false) return $response;

            $tag = ($noBell || strpos($html, 'portal-orders-notify.js') !== false) ? '' : '<script charset="utf-8" src="' . e(asset('assets/js/portal-orders-notify.js')) . '?v=7" defer data-feed="' . e(route('b2b.orders.count')) . '" data-page="' . e(route('b2b.orders')) . '" data-qfeed="' . e(route('b2b.quotes.count')) . '" data-qpage="' . e(route('b2b.quotes')) . '"></script>';
            // Bulle NEGOBOT (assistant IA) : seulement si la clé API est configurée, et pas pour le livreur
            if ((string) config('negobot.api_key') !== '' && \Illuminate\Support\Facades\Route::has('negobot.page') && Auth::user()->role !== 'livreur' && strpos($html, 'negobot-widget.js') === false) {
                $tag .= '<script charset="utf-8" src="' . e(asset('assets/js/negobot-widget.js')) . '?v=2" data-url="' . e(route('negobot.page', [], false)) . '"' . (\Illuminate\Support\Facades\Route::has('negobot.pulse') ? ' data-pulse="' . e(route('negobot.pulse', [], false)) . '"' : '') . ' defer></script>';
            }
            if (strpos($html, 'id="search_results"') !== false && strpos($html, 'equivalents-hint.js') === false && \Illuminate\Support\Facades\Route::has('equivalents.hints')) {
                $tag .= '<script charset="utf-8" src="' . e(asset('assets/js/equivalents-hint.js')) . '?v=1" data-url="' . e(route('equivalents.hints', [], false)) . '" data-page="' . e(route('equivalents.index', [], false)) . '"></script>';
            }
            if ($tag === '') return $response;
            $pos = strripos($html, '</body>');
            $response->setContent(substr($html, 0, $pos) . $tag . substr($html, $pos));
        } catch (\Throwable $e) { /* jamais bloquant */ }

        return $response;
    }
}
