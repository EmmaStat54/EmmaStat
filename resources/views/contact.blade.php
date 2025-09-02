@extends('layouts.app')

@section('content')

<style>
    /* Styles pour la page de contact */
    .contact-container {
        text-align: center;
        padding: 50px 20px;
        background-color: #f8f9fa; /* Couleur de fond légère */
        border-radius: 15px; /* Bords arrondis pour le conteneur principal */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Ombre légère pour un effet de profondeur */
        margin-top: 30px;
    }

    .contact-container h1 {
        font-size: 2.5em; /* Taille de titre plus grande */
        color: #343a40; /* Couleur foncée pour le texte */
        margin-bottom: 20px;
        font-family: 'Arial', sans-serif; /* Police de caractère élégante */
    }

    .contact-container p {
        font-size: 1.2em; /* Taille de paragraphe plus grande */
        color: #6c757d; /* Couleur de texte gris */
        margin-bottom: 30px;
    }

    /* Styles pour les icônes de réseaux sociaux */
    .social-icons {
        margin-top: 40px;
    }

    .social-icons a {
        color: #6c757d; /* Couleur des icônes par défaut */
        font-size: 2.5em; /* Taille des icônes */
        margin: 0 15px;
        transition: color 0.3s ease-in-out, transform 0.3s ease-in-out; /* Transition pour les effets au survol */
    }

    .social-icons a:hover {
        transform: translateY(-5px); /* Effet de léger déplacement vers le haut au survol */
    }

    /* Couleurs spécifiques pour chaque icône au survol */
    .social-icons .fa-tiktok:hover {
        color: #000; /* Noir */
    }

    .social-icons .fa-linkedin:hover {
        color: #0077b5; /* Bleu LinkedIn */
    }

    .social-icons .fa-instagram:hover {
        color: #E1306C; /* Rose Instagram */
    }

    .social-icons .fa-twitter:hover {
        color: #1DA1F2; /* Bleu Twitter */
    }

    .social-icons .fa-facebook:hover {
        color: #3b5998; /* Bleu Facebook */
    }
</style>

<div class="contact-container">
    <h1>Contactez-nous</h1>
    <p>Vous pouvez nous envoyer un message via Whatsapp ou nous contacter sur nos réseaux sociaux.</p>

    <div class="social-icons">
        <a href="https://www.tiktok.com/foryou" target="_blank" title="Suivez-nous sur TikTok">
            <i class="fab fa-tiktok"></i>
        </a>

        <a href="https://www.linkedin.com/in/emma-stat-108b5137b/" target="_blank" title="Suivez-nous sur LinkedIn">
            <i class="fab fa-linkedin"></i>
        </a>

        <a href="https://www.instagram.com/emmastat54/" target="_blank" title="Suivez-nous sur Instagram">
            <i class="fab fa-instagram"></i>
        </a>

        <a href="https://x.com/EmmaStat54" target="_blank" title="Suivez-nous sur Twitter">
            <i class="fab fa-twitter"></i>
        </a>

        <a href="URL_DE_VOTRE_PROFIL_FACEBOOK" target="_blank" title="Suivez-nous sur Facebook">
            <i class="fab fa-facebook"></i>
        </a>
    </div>
</div>

@endsection