<?php

return [
    'jours_par_an' => 30,
    'decompte' => 'calendaires', // ou 'ouvres' : lundi à vendredi, hors jours fériés
    'types' => [
        'annuel' => 'Congé annuel',          // seul type déduit du solde
        'maladie' => 'Congé maladie',
        'maternite' => 'Maternité / paternité',
        'exceptionnel' => 'Permission exceptionnelle',
        'sans_solde' => 'Congé sans solde',
    ],
];
