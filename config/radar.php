<?php

/** Seuils du Radar (modifiables dans .env). */
return [
    'inactive_days' => (int) env('RADAR_INACTIVE_DAYS', 90),     // client sans commande depuis N jours
    'inactive_min_bl' => (int) env('RADAR_INACTIVE_MIN_BL', 3),  // ... alors qu'il avait au moins N BL sur 18 mois
    'dormant_days' => (int) env('RADAR_DORMANT_DAYS', 180),      // article en stock sans vente depuis N jours
    'margin_min' => (float) env('RADAR_MARGIN_MIN', 15),         // marge (% du prix de vente) en dessous de laquelle on alerte
    'quote_days' => (int) env('RADAR_QUOTE_DAYS', 7),            // devis sans suite depuis N jours
    'stockout_days' => (int) env('RADAR_STOCKOUT_DAYS', 10),     // rupture prévue dans moins de N jours de ventes
    'stale_hours' => (int) env('RADAR_STALE_HOURS', 6),          // recalcul automatique à l'ouverture si plus ancien
    'limit' => 40,
];
