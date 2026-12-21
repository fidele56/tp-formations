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
        </section>

        <section id="formations">
            <h2>Nos formations</h2>
            <div class="grille">
                @foreach ($formations as $formation)
                    <article style="border-top-color: {{ $formation['couleur'] }}">
                        <h3>{{ $formation['titre'] }}</h3>
                        <p>{{ $formation['description'] }}</p>
                        <p class="duree">Durée : {{ $formation['duree'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    </main>

    <footer>&copy; {{ date('Y') }} {{ $etablissement['nom'] }}</footer>
</body>
</html>
