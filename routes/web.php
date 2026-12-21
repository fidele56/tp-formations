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
         'series' => 'Bac S, T et STEG',
         'description' => 'Créer des sites et des applications avec HTML, CSS, PHP et Laravel.',
         'programme' => 'HTML et CSS, JavaScript, PHP, Laravel, bases de données, Git',
         'projet' => 'Un site complet mis en ligne',
         'metiers' => 'Développeur web, intégrateur'],
        ['titre' => 'Réseaux et cybersécurité', 'duree' => '12 mois', 'couleur' => '#0c8577',
         'series' => 'Bac S et T',
         'description' => 'Installer, administrer et protéger les réseaux d’une entreprise.',
         'programme' => 'Adressage IP, routage, Linux, Windows Server, pare-feu, sauvegardes',
         'projet' => 'Le réseau sécurisé d’une petite entreprise',
         'metiers' => 'Administrateur réseau, technicien en sécurité'],
        ['titre' => 'Design graphique et UI', 'duree' => '9 mois', 'couleur' => '#c2255c',
         'series' => 'Toutes les séries',
         'description' => 'Concevoir des identités visuelles et des interfaces faciles à utiliser.',
         'programme' => 'Couleurs, typographie, retouche d’image, logo, maquettes, tests utilisateurs',
         'projet' => 'Une identité visuelle et une maquette d’application',
         'metiers' => 'Graphiste, designer d’interfaces'],
    ];

    return view('accueil', compact('etablissement', 'formations'));
});
