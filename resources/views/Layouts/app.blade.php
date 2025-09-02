<!DOCTYPE html>
<html lang="fr">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Site</title>
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

    <header>
        <nav>
            <a href="/">
               <img src="{{ asset('images/KIgCfzLp_400x400.jpg') }}" alt="Logo de mon site" style="height: 80px;">
            </a>
            <a href="/">Accueil</a>
            <a href="/a-propos">À propos</a>
            <a href="/contact">Contact</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2025 Mon Site. Tous droits réservés.</p>
    </footer>

</body>
</html>
