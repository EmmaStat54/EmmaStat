@extends('layouts.app')

@section('content')
    <section class="section hero-section">
        <video autoplay muted loop class="background-video">
            <source src="{{ asset('videos/8ec6046c-cc60-4073-9d34-cb88fc79dbd8 (1).mp4') }}" type="video/mp4">
            Votre navigateur ne prend pas en charge la balise vidéo.
        </video>
        <div class="container text-center content-overlay">
            <h1 class="text-4xl">Bonjour, je suis un Data Analyste.</h1>
            <p class="subtitle">
                Je transforme les données complexes en informations claires et exploitables pour aider les entreprises à prendre les meilleures décisions.
            </p>
            <a href="/contact" class="bouton">Me contacter</a>
        </div>
    </section>

    <section class="section skills-section">
        <div class="container text-center">
            <h2 class="text-3xl">Nos offres</h2>
            <div class="skills-grid">

                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_906n3r906n3r906n.png') }}" alt="Analyse concurrentielle" style="height: 240px; width: 290px;">
                        <h3 class="text-xl">Analyse concurrentielle</h3>
                        <p>EmmaStat vous propose une analyse concurrentielle de qualité au prix de 5 000 F CFA.</p>
                    </div>
                
                
                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_96u3gx96u3gx96u3.png') }}" alt="Analyse de marché" style="height: 245px; width: 290px;">
                        <h3 class="text-xl">Analyse de marché</h3>
                        <p>EmmaStat réalise votre analyse de marché à seulement 10 000 F CFA.</p>
                    </div>
                
                
                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_iuk28miuk28miuk2.png') }}" alt="Analyse de données" style="height: 245px; width: 290px;">
                        <h3 class="text-xl">Analyse de données</h3>
                        <p>EmmaStat, l'expertise en analyse de données à un prix imbattable : 20 000 F CFA.</p>
                    </div>
                
                
                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_g75nl4g75nl4g75n.png') }}" alt="Analyse financière" style="height: 240px; width: 290px;">
                        <h3 class="text-xl">Analyse financière</h3>
                        <p>Chez EmmaStat, nous proposons l'analyse financière à 30 000 F CFA.</p>
                    </div>
                
                
                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_g5gzjzg5gzjzg5gz.png') }}" alt="Formule premium" style="height: 245px; width: 290px;">
                        <h3 class="text-xl">Formule premium</h3>
                        <p>Pour une analyse sur mesure, notre service est disponible à 50 000 F CFA.</p>
                    </div>
                

                    <div class="skill-item">
                        <img src="{{ asset('images/Gemini_Generated_Image_x7vjorx7vjorx7vj.png') }}" alt="Partenariat" style="height: 245px; width: 290px;">
                        <h3 class="text-xl">Partenariat</h3>
                        <p>Nous vous proposons notre service d'analyse de données 24h/24 et 7j/7, à tout instant, pour seulement 60 000 F CFA par mois. Une garantie, formalisée par un contrat signé entre les deux parties, vous assure que si vous n'êtes pas satisfait de nos services, vous serez remboursé.</p>
                    </div>
                
            </div>
        </div>
    </section>

    <section class="section credibility-section">
        <div class="container">
            <h2 class="text-3xl font-bold text-center mb-10">Pourquoi nous choisir ?</h2>
            <div class="credibility-grid">
                <div class="credibility-item">
                    <i class="fas fa-handshake"></i>
                    <h3>Engagement Client</h3>
                    <p>Nous construisons une relation de confiance basée sur la transparence et l'écoute de vos besoins.</p>
                </div>
                <div class="credibility-item">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovation Constante</h3>
                    <p>Nous restons à la pointe des technologies d'analyse pour vous offrir les solutions les plus performantes.</p>
                </div>
                <div class="credibility-item">
                    <i class="fas fa-rocket"></i>
                    <h3>Résultats Rapides</h3>
                    <p>Nos méthodes efficaces garantissent des analyses rapides sans compromis sur la qualité.</p>
                </div>
            </div>
        </div>
    </section>
@endsection