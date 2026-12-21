<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $etablissement = [
        'nom' => 'Institut Horizon Numérique',
        'slogan' => 'Apprenez un métier du numérique en pratiquant.',
        'presentation' => 'Des projets concrets, des petits groupes et un accompagnement jusqu’à l’insertion professionnelle.',
    ];

    $formations = [
        ['titre' => 'Développement web', 'duree' => '12 mois', 'couleur' => '#3b5bdb',
         'description' => 'Créer des sites et des applications avec HTML, CSS, PHP et Laravel.'],
        ['titre' => 'Réseaux et cybersécurité', 'duree' => '12 mois', 'couleur' => '#0c8577',
         'description' => 'Installer, administrer et protéger les réseaux d’une entreprise.'],
        ['titre' => 'Design graphique et UI', 'duree' => '9 mois', 'couleur' => '#c2255c',
         'description' => 'Concevoir des identités visuelles et des interfaces faciles à utiliser.'],
    ];

    return view('accueil', compact('etablissement', 'formations'));
});
