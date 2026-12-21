<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $etablissement = [
        'nom' => 'Institut Horizon Numérique',
        'presentation' => 'Notre institut forme aux métiers du numérique par la pratique : des projets concrets, des petits groupes et un accompagnement jusqu’à l’insertion professionnelle.',
    ];

    $formations = [
        ['titre' => 'Développement web', 'duree' => '12 mois',
         'description' => 'Créer des sites et des applications avec HTML, CSS, JavaScript, PHP et Laravel.'],
        ['titre' => 'Réseaux et cybersécurité', 'duree' => '12 mois',
         'description' => 'Installer, administrer et protéger les réseaux d’une entreprise.'],
        ['titre' => 'Design graphique et UI', 'duree' => '9 mois',
         'description' => 'Concevoir des identités visuelles et des interfaces faciles à utiliser.'],
    ];

    return view('accueil', compact('etablissement', 'formations'));
})->name('accueil');
