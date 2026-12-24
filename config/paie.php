<?php

return [
    'plafond' => 2520000,          // 8 x SME
    'cnaps' => [0.01, 0.13],       // [salarié, employeur]
    'sante' => [0.01, 0.05],
    'fmfp' => 0.01,                // employeur
    'irsa' => [[350000, 0], [400000, 0.05], [500000, 0.10], [600000, 0.15], [4000000, 0.20], [PHP_INT_MAX, 0.25]],
    'irsa_minimum' => 3000,
    'retard_par_minute' => 50,
    'absence_jour' => 10000,
    'absence_demi_journee' => 5000,
    'heures_mensuelles' => 195,    // 45 h x 52 / 12
    'majoration_sup' => 1.0,       // à confirmer : 1.0 = taux normal
    'stages' => ['academique' => 50000, 'professionnel' => 100000, 'pre_embauche' => 150000],
];
