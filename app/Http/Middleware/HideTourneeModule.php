<?php

namespace App\Http\Middleware;

use App\Services\AppSettings;
use Closure;
use Illuminate\Http\Request;

/**
 * Quand le module Tournées est désactivé (/parametres/modules), masque sur les pages HTML : le lien « Suivi Livraisons » du menu,
 * les boutons « Suivi Tournée » / « + Stock Tournée » du haut de page, la colonne camion des lignes (commandes, BL, factures)
 * et les liens « Suivi tournée ». Simple masquage visuel : aucune route n'est bloquée.
 * Module activé : ne fait strictement rien (une lecture de cache).
 */
class HideTourneeModule
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        try {
            if (AppSettings::tourneeEnabled()) return $response;
            if (!$request->isMethod('GET') || $request->expectsJson() || $request->ajax()) return $response;
            if (!method_exists($response, 'getContent') || $response instanceof \Symfony\Component\HttpFoundation\StreamedResponse
                || $response instanceof \Symfony\Component\HttpFoundation\BinaryFileResponse) return $response;
            $type = (string) $response->headers->get('Content-Type');
            if ($type !== '' && stripos($type, 'text/html') === false) return $response;
            $html = $response->getContent();
            if (!is_string($html) || stripos($html, 'tourn') === false && stripos($html, 'planification') === false) return $response;

            $css = '<style id="tournee-off-css">'
                . 'li:has(> a[href="/planification-tournee"]),li:has(> a[href*="tournee.destockpa.fr"]),li:has(> button[onclick*="openStockModal"]),'
                . 'a[href="/planification-tournee"],a[href*="tournee.destockpa.fr"],button[onclick*="openStockModal"],'
                . '.btn-tournee,.btn-tournee-cmd,[id^="tournee-statut"],th[title="Tournée"]{display:none!important}'
                . '</style>';
            $js = '<script id="tournee-off-js">(function(){function run(){try{'
                . 'document.querySelectorAll(\'a[href="/planification-tournee"],a[href*="tournee.destockpa.fr"],button[onclick*="openStockModal"]\').forEach(function(a){var li=a.closest("li");(li||a).style.display="none";});'
                . 'document.querySelectorAll(\'a[href*="/suivi/"]\').forEach(function(a){if(a.querySelector(".fa-route")){var li=a.closest("li");(li||a).style.display="none";}});'
                . 'document.querySelectorAll(\'th[title="Tournée"]\').forEach(function(th){var tr=th.parentNode,i=Array.prototype.indexOf.call(tr.children,th),tb=th.closest("table");th.style.display="none";'
                . 'if(tb)tb.querySelectorAll("tr").forEach(function(r){if(r!==tr&&r.children.length>i&&r.children[i].tagName==="TD"&&r.querySelector(".btn-tournee,.btn-tournee-cmd"))r.children[i].style.display="none";});});'
                . '}catch(e){}}'
                . 'if(document.readyState==="loading")document.addEventListener("DOMContentLoaded",run);else run();window.addEventListener("load",run);})();</script>';

            if (preg_match('/<head\b[^>]*>/i', $html, $m, PREG_OFFSET_CAPTURE)) {
                $at = $m[0][1] + strlen($m[0][0]);
                $html = substr($html, 0, $at) . $css . substr($html, $at);
            } else {
                $js = $css . $js;
            }
            $pos = strripos($html, '</body>');
            if ($pos === false) return $response;
            $response->setContent(substr($html, 0, $pos) . $js . substr($html, $pos));
        } catch (\Throwable $e) {
            // ne jamais casser une page pour un masquage
        }
        return $response;
    }
}
