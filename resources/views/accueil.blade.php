<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $etablissement['nom'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="entete">
        <nav class="zone">
            <a href="#presentation">Présentation</a>
            <a href="#formations">Formations</a>
            <a href="#inscription">Inscription</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="zone accroche">
            <h1>{{ $etablissement['nom'] }}</h1>
            <p>{{ $etablissement['slogan'] }}</p>
            <a class="bouton" href="#formations">Voir les formations</a>
        </div>
    </header>

    <main class="zone">
        <section id="presentation">
            <h2>Qui sommes-nous ?</h2>
            <p class="intro">{{ $etablissement['presentation'] }}</p>
            <h2>Notre méthode</h2>
            <ul class="etapes">
                <li>Des cours courts, suivis d’exercices sur ordinateur.</li>
                <li>Un projet réel dans chaque formation.</li>
                <li>Un formateur référent pour suivre votre progression.</li>
                <li>Une aide pour le CV, l’entretien et la recherche de stage.</li>
            </ul>
        </section>

        <section id="formations">
            <h2>Nos formations</h2>
            <div class="grille">
                @foreach ($formations as $formation)
                    <article style="border-top-color: {{ $formation['couleur'] }}">
                        <h3>{{ $formation['titre'] }}</h3>
                        <p>{{ $formation['description'] }}</p>
                        <p><strong>Pour qui :</strong> {{ $formation['series'] }}</p>
                        <p><strong>Métiers :</strong> {{ $formation['metiers'] }}</p>
                        <p><strong>Programme :</strong> {{ $formation['programme'] }}</p>
                        <p><strong>Projet final :</strong> {{ $formation['projet'] }}</p>
                        <p><strong>Métiers :</strong> {{ $formation['metiers'] }}</p>
                        <p class="duree">Durée : {{ $formation['duree'] }} après le bac</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="inscription">
            <h2>Admission et inscription</h2>
            <ol class="etapes">
                <li>Choisissez votre formation.</li>
                <li>Déposez votre dossier : pièce d’identité, dernier bulletin ou diplôme.</li>
                <li>Passez un court entretien de motivation.</li>
                <li>Confirmez votre inscription.</li>
            </ol>
        </section>

        <section id="questions">
            <h2>Questions fréquentes</h2>
            <ul class="etapes">
                <li><strong>Faut-il déjà savoir programmer ?</strong> Non, les formations commencent par les bases.</li>
                <li><strong>Faut-il un ordinateur ?</strong> Il est conseillé pour s’exercer à la maison.</li>
                <li><strong>Que reçoit-on à la fin ?</strong> Une attestation de formation et un projet à montrer.</li>
            </ul>
        </section>

        <section id="contact">
            <h2>Contact</h2>
            <p class="intro">E-mail : contact@horizon-numerique.example<br>Accueil : du lundi au vendredi, de 8 h à 17 h.</p>
        </section>
    </main>

    <footer>&copy; {{ date('Y') }} {{ $etablissement['nom'] }}</footer>
</body>
</html>