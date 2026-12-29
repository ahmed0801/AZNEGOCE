<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Injecte le partial partials.menu_fin_de_mois avant </body> des pages HTML (GET),
 * pour que le lien apparaisse dans le menu de toutes les pages sans les modifier une par une.
 */
class InjectMonthlyInvoiceMenu
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if (!$request->isMethod('GET') || $request->expectsJson() || $request->ajax()) return $response;
            if (!method_exists($response, 'getContent') || $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse
                || $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) return $response;
            $type = (string) $response->headers->get('Content-Type');
            if ($type !== '' && stripos($type, 'text/html') === false) return $response;
            $html = $response->getContent();
            if (!is_string($html) || strpos($html, '/salesinvoices"') === false) return $response;
            $pos = strripos($html, '</body>');
            if ($pos === false) return $response;
            $response->setContent(substr($html, 0, $pos) . view('partials.menu_fin_de_mois')->render() . substr($html, $pos));
        } catch (\Throwable $e) {
            // ne jamais casser une page pour un lien de menu
        }
        return $response;
    }
}
