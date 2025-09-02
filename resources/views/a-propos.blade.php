
@extends('layouts.app')

@section('content')
    <section class="section hero-about-section">
         <video autoplay muted loop class="background-video">
            <source src="{{ asset('videos/8ec6046c-cc60-4073-9d34-cb88fc79dbd8 (1).mp4') }}" type="video/mp4">
            Votre navigateur ne prend pas en charge la balise vidéo.
        </video>
        <div class="container text-center">
            <h1 class="text-4xl font-bold mb-4">À propos d'EmmaStat</h1>
            <p class="subtitle max-w-3xl mx-auto">
                L'expertise en analyse de données au service de votre réussite. Découvrez la passion qui anime notre travail et les valeurs qui nous guident.
            </p>
        </div>
    </section>

    <section class="section bio-section">
        <div class="container">
            <div class="bio-content">
                <div class="image-wrapper">
                    <img src="{{ asset('images/ChatGPT Image 2 sept. 2025, 04_02_35.png') }}" alt="Photo" class="profile-pic">
                </div>
                <div class="text-content">
                    <h2 class="text-3xl font-bold mb-4">Mon Histoire</h2>
                    <p class="mb-4">
                        Après des années d'expérience en tant que Data Analyste dans divers secteurs, j'ai fondé EmmaStat avec la conviction que la puissance des données devrait être accessible à tous. Mon parcours m'a permis de développer une expertise unique dans l'identification de tendances cachées et la modélisation prédictive.
                    </p>
                    <p class="mb-4">
                        Je suis passionné par l'idée d'aider les entreprises, des petites startups aux grandes corporations, à exploiter pleinement leur potentiel. Chaque projet est une nouvelle aventure où j'utilise mes compétences pour résoudre des problèmes complexes et fournir des solutions sur mesure.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section engagements-section">
        <div class="container text-center">
            <h2 class="text-3xl font-bold mb-6">Nos Engagements</h2>
            <div class="engagements-grid">
                <div class="engagement-item">
                    <i class="fas fa-chart-line text-4xl mb-3" style="color: var(--bleu-ciel);"></i>
                    <h3>Précision et Fiabilité</h3>
                    <p>Nous garantissons des analyses rigoureuses pour des données fiables et précises.</p>
                </div>
                <div class="engagement-item">
                    <i class="fas fa-handshake text-4xl mb-3" style="color: var(--or);"></i>
                    <h3>Partenariat Transparent</h3>
                    <p>Nous travaillons main dans la main avec vous, en toute transparence, à chaque étape du projet.</p>
                </div>
                <div class="engagement-item">
                    <i class="fas fa-star text-4xl mb-3" style="color: var(--bleu-ciel);"></i>
                    <h3>Qualité Incomparable</h3>
                    <p>Notre engagement est de fournir des services d'analyse de données de la plus haute qualité.</p>
                </div>
            </div>
        </div>
    </section>
    
    <section class="section testimonials-section">
        <div class="container">
            <h2 class="text-3xl font-bold text-center mb-10">Ce que disent nos clients</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <p class="quote">"Les analyses d'EmmaStat ont transformé notre approche stratégique. Nous avons gagné en efficacité et en clarté."</p>
                    <p class="author">- Jean Dubois, Entrepreneur</p>
                </div>
                <div class="testimonial-card">
                    <p class="quote">"Un service exceptionnel ! Des résultats rapides et précis qui ont dépassé nos attentes."</p>
                    <p class="author">- Kouame Jean-Marc, Directreur Marketing</p>
                </div>
                <div class="testimonial-card">
                    <p class="quote">"Leur expertise est indéniable. Je recommande EmmaStat à toutes les entreprises qui veulent vraiment comprendre leurs données."</p>
                    <p class="author">- Marc Dupont, Entrepreneur</p>
                </div>
            </div>
        </div>
    </section>

@endsection