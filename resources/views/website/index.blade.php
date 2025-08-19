@extends('partials.template')
@section('content')
<style>
     .imminent-announcements {
            background: linear-gradient(90deg, var(--secondary-color), var(--primary-color));
            color: white;
            padding: 12px 0;
            overflow: hidden;
            position: relative;
            z-index: 1000;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .announcement-container {
            display: flex;
            animation: scrollAnnouncements 30s linear infinite;
            white-space: nowrap;
        }
        
        .announcement-item {
            display: inline-flex;
            align-items: center;
            padding: 0 30px;
            font-size: 16px;
            font-weight: 500;
            border-right: 1px solid rgba(0, 0, 0, 0.3);
        }
        
        .announcement-item:last-child {
            border-right: none;
        }
        
        .announcement-badge {
            background-color: var(--secondary);
            color: var(--dark);
            font-size: 12px;
            font-weight: bold;
            padding: 3px 8px;
            border-radius: 20px;
            margin-right: 10px;
            text-transform: uppercase;
        }
        
        .announcement-icon {
            margin-right: 8px;
            font-size: 18px;
        }
        
        @keyframes scrollAnnouncements {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        
</style>
  
<!-- Hero Section améliorée -->
    <section class="hero-section">
        <div id="heroCarousel" class="carousel slide hero-carousel" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            
            <div class="carousel-inner">
                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img src="assets/img/2.jpg" class="d-block w-100" alt="Action de propreté urbaine">
                    <div class="hero-content">
                        <h1 class="mb-4">Une ville propre, des vies sauvées</h1>
                        <p class="hero-subtitle">L'ONG Bénin Villes Propres œuvre pour l'assainissement et la propreté des villes béninoises à travers des actions concrètes et innovantes.</p>
                        <div class="d-flex flex-wrap justify-content-center hero-buttons">
                            <a href="#about" class="btn btn-primary btn-lg">Découvrir notre mission</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg">Nous soutenir</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 2 -->
                <div class="carousel-item">
                    <img src="assets/img/3.jpeg" class="d-block w-100" alt="Équipe de bénévoles nettoyant la plage de Cotonou">
                    <div class="hero-content">
                        <h1 class="mb-4">Engagement citoyen pour un Bénin propre</h1>
                        <p class="hero-subtitle">Rejoignez notre communauté de 5000+ bénévoles engagés pour transformer nos villes et préserver notre environnement.</p>
                        <div class="d-flex flex-wrap justify-content-center hero-buttons">
                            <a href="#team" class="btn btn-primary btn-lg">Rencontrer notre équipe</a>
                            <a href="#contact" class="btn btn-outline-light btn-lg">Devenir bénévole</a>
                        </div>
                    </div>
                </div>
                
                <!-- Slide 3 -->
                <div class="carousel-item">
                    <img src="assets/img/1.jpeg" class="d-block w-100" alt="Concours de propreté">
                    <div class="hero-content">
                        <h1 class="mb-4">Concours "Ville Propre"</h1>
                        <p class="hero-subtitle">Découvrez notre initiative phare qui récompense les communes les plus propres du Bénin et transforme l'image de nos villes.</p>
                        <div class="d-flex flex-wrap justify-content-center hero-buttons">
                            <a href="#achievements" class="btn btn-primary btn-lg">Voir nos réalisations</a>
                            <a href="#news" class="btn btn-outline-light btn-lg">Dernières actualités</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Précédent</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Suivant</span>
            </button>
        </div>
    </section>

    <div class="imminent-announcements">
        <div class="announcement-container">
            <div class="announcement-item">
                <span class="announcement-badge">Événement</span>
                <i class="fas fa-calendar-alt announcement-icon"></i>
                Concours "Porto-Novo Ville Propre" - Lancement le 30 Septembre 2024
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Urgent</span>
                <i class="fas fa-exclamation-triangle announcement-icon"></i>
                Nettoyage de la plage de Ouidah - Inscriptions ouvertes jusqu'au 20 Septembre
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Nouveau</span>
                <i class="fas fa-star announcement-icon"></i>
                Projet "500 poubelles pour Cotonou" - Lancement le 5 Octobre 2024
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Formation</span>
                <i class="fas fa-graduation-cap announcement-icon"></i>
                Atelier gestion des déchets - 10 Octobre 2024 à la mairie d'Abomey-Calavi
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Remise prix</span>
                <i class="fas fa-trophy announcement-icon"></i>
                Cérémonie de remise des prix "Ville Propre 2024" - 15 Décembre 2024
            </div>
            <!-- Duplication pour l'effet de défilement continu -->
            <div class="announcement-item">
                <span class="announcement-badge">Événement</span>
                <i class="fas fa-calendar-alt announcement-icon"></i>
                Concours "Porto-Novo Ville Propre" - Lancement le 30 Septembre 2024
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Urgent</span>
                <i class="fas fa-exclamation-triangle announcement-icon"></i>
                Nettoyage de la plage de Ouidah - Inscriptions ouvertes jusqu'au 20 Septembre
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Nouveau</span>
                <i class="fas fa-star announcement-icon"></i>
                Projet "500 poubelles pour Cotonou" - Lancement le 5 Octobre 2024
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Formation</span>
                <i class="fas fa-graduation-cap announcement-icon"></i>
                Atelier gestion des déchets - 10 Octobre 2024 à la mairie d'Abomey-Calavi
            </div>
            <div class="announcement-item">
                <span class="announcement-badge">Remise prix</span>
                <i class="fas fa-trophy announcement-icon"></i>
                Cérémonie de remise des prix "Ville Propre 2024" - 15 Décembre 2024
            </div>
        </div>
    </div>

    <!-- Stats Section améliorée -->
    <section class="py-5 section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number">25+</div>
                        <div class="stat-label">Communes impactées</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number">150+</div>
                        <div class="stat-label">Actions réalisées</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number">5000+</div>
                        <div class="stat-label">Bénévoles engagés</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number">15+</div>
                        <div class="stat-label">Partenaires institutionnels</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section améliorée -->
    <section id="about" class="about-section bg-light section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Qui sommes-nous ?</h2>
                <p class="section-subtitle fade-in">L'ONG BENIN VILLES PROPRES œuvre pour l'assainissement et la propreté des villes du Bénin</p>
            </div>
            <div class="row g-5">
                <div class="col-lg-6">
                    <div class="about-card fade-in">
                        <div class="row g-0">
                            <div class="col-md-6">
                                <img src="assets/img/president.jpeg" alt="About" class="about-img w-100">
                            </div>
                            <div class="col-md-6">
                                <div class="about-content">
                                    <h3>Notre mission</h3>
                                    <p class="mb-4">Contribuer de manière particulière de par nos projets au développement durable du Bénin.</p>
                                    
                                    <h3>Nos objectifs</h3>
                                    <ul class="ps-3">
                                        <li class="mb-2">Définir les voies et moyens pour assainir le cadre de vie des populations</li>
                                        <li class="mb-2">Élaborer et exécuter des projets innovants dans le domaine de l'assainissement</li>
                                        <li class="mb-2">Sensibiliser et éduquer les populations dans la gestion et l'assainissement</li>
                                        <li>Améliorer l'image du Bénin vis-à-vis des partenaires au développement</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-card fade-in">
                        <div class="about-content">
                            <div class="mission-item">
                                <div class="mission-icon">
                                    <i class="fas fa-leaf"></i>
                                </div>
                                <div>
                                    <h4>Engagement environnemental</h4>
                                    <p>Nous nous engageons à créer un environnement urbain sain et durable pour les générations futures.</p>
                                </div>
                            </div>
                            
                            <div class="mission-item">
                                <div class="mission-icon">
                                    <i class="fas fa-hands-helping"></i>
                                </div>
                                <div>
                                    <h4>Partenariats stratégiques</h4>
                                    <p>Collaboration avec les institutions publiques et privées pour maximiser notre impact.</p>
                                </div>
                            </div>
                            
                            <div class="mission-item">
                                <div class="mission-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div>
                                    <h4>Mobilisation citoyenne</h4>
                                    <p>Impliquer les communautés locales dans nos initiatives pour un changement durable.</p>
                                </div>
                            </div>
                            
                            <div class="mission-item">
                                <div class="mission-icon">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div>
                                    <h4>Innovation urbaine</h4>
                                    <p>Développement de solutions innovantes pour les défis de l'assainissement urbain.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Achievements Section améliorée -->
   <section id="achievements" class="py-5 section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title fade-in">Nos réalisations</h2>
            <p class="section-subtitle fade-in">Des actions concrètes pour des villes plus propres</p>
        </div>
        <div class="row g-4">
            @foreach($latestRealisations as $realisation)
<div class="col-md-6 col-lg-4">
    <div class="achievement-card fade-in">
        <div class="position-relative">
            @if($realisation->image)
                <img src="{{ asset('storage/' . $realisation->image) }}" alt="{{ $realisation->titre }}" class="achievement-img w-100">
            @else
                <img src="assets/img/default.jpg" alt="{{ $realisation->titre }}" class="achievement-img w-100">
            @endif
            <span class="achievement-badge">{{ $realisation->type }}</span>
        </div>
        <div class="achievement-content">
            <h4>{{ $realisation->titre }}</h4>
            <p class="text-muted">{{ \Carbon\Carbon::parse($realisation->date)->format('d M Y') }}</p>
            <p>{{ Str::limit($realisation->description, 120) }}</p>
        </div>
    </div>
</div>
@endforeach

        </div>
        <div class="text-center mt-5 fade-in">
            <a href="{{ route('website.realisations') }}" class="btn btn-outline-primary btn-lg">Voir toutes nos réalisations</a>
        </div>
    </div>
</section>


    <!-- Projects Section améliorée -->
    <section id="projects" class="py-5 bg-light section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Nos projets en perspective</h2>
                <p class="section-subtitle fade-in">Nos ambitions pour un Bénin plus propre</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-trash-alt"></i>
                        </div>
                        <h4>Installation de 1000 poubelles</h4>
                        <p>Dans chaque commune du Bénin pour améliorer la gestion des déchets et l'hygiène urbaine.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-tree"></i>
                        </div>
                        <h4>Forêts urbaines</h4>
                        <p>Création d'espaces verts en milieu urbain pour améliorer la qualité de l'air et le cadre de vie.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-expand-arrows-alt"></i>
                        </div>
                        <h4>Élargissement du concours</h4>
                        <p>Extension du concours "Ville Propre" à toutes les communes du Bénin pour une mobilisation nationale.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Afrique Continent Propre Section -->
<section id="afrique-propre" class="py-5 bg-white section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 fade-in">
                <img src="assets/img/acp.jpeg" alt="Afrique Continent Propre" class="img-fluid rounded shadow" style="border: 5px solid var(--primary-light);">
            </div>
            <div class="col-lg-6 fade-in">
                <div class="ps-lg-5">
                    <h2 class="section-title mb-4">AFRIQUE CONTINENT PROPRE</h2>
                    <p class="lead mb-4">
                        Une initiative panafricaine pour étendre notre vision de propreté à l'échelle continentale.
                    </p>
                    <p class="mb-4">
                        AFRIQUE CONTINENT PROPRE est notre nouveau programme ambitieux visant à créer un réseau de villes propres à travers toute l'Afrique. Cette initiative repose sur le partage d'expertise, la création de standards communs et la mobilisation transnationale pour un environnement urbain durable.
                    </p>
                    <div class="d-flex flex-wrap gap-3 mb-4">
                        <span class="badge bg-primary py-2 px-3">Échange de bonnes pratiques</span>
                        <span class="badge bg-primary py-2 px-3">Formations transfrontalières</span>
                        <span class="badge bg-primary py-2 px-3">Concours panafricain</span>
                    </div>
                    <a href="{{ route('website.acp') }}" class="btn btn-primary btn-lg px-5 py-3">
                        <i class="fas fa-globe-africa me-2"></i> Découvrir l'initiative
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Team Section améliorée -->
    <section id="team" class="py-5 section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Notre équipe</h2>
                <p class="section-subtitle fade-in">Les passionnés qui font la différence</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="team-card">
                        <img src="assets/img/president.jpeg" alt="Alain ADJIBADE" class="team-img w-100">
                        <div class="team-content">
                            <h5 class="mb-1">Alain ADJIBADE</h5>
                            <div class="team-position">Président</div>
                            <div>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="team-card">
                        <img src="assets/img/vp.jpeg" alt="Brice Alexandre AZAR" class="team-img w-100">
                        <div class="team-content">
                            <h5 class="mb-1">Brice Alexandre AZAR</h5>
                            <div class="team-position">Vice Président</div>
                            <div>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="team-card">
                        <img src="assets/img/kadirath.jpeg" alt="Kadirath-lah AHLIN" class="team-img w-100">
                        <div class="team-content">
                            <h5 class="mb-1">Kadirath-lah AHLIN</h5>
                            <div class="team-position">Coordonnatrice</div>
                            <div>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="team-card">
                        <img src="assets/img/Daris.jpg" alt="Daris GBAGUIDI" class="team-img w-100">
                        <div class="team-content">
                            <h5 class="mb-1">Daris GBAGUIDI</h5>
                            <div class="team-position">Formations et partenariat</div>
                            <div>
                                <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div class="row g-4">
                    <div class="col-md-6 col-lg-3 fade-in">
                        <div class="team-card">
                            <img src="assets/img/fructueux.jpeg" alt="Alain ADJIBADE" class="team-img w-100">
                            <div class="team-content">
                                <h5 class="mb-1">Fructueux ABOH</h5>
                                <div class="team-position">Chargé de la communication et trésorier</div>
                                <div>
                                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3 fade-in">
                        <div class="team-card">
                            <img src="assets/img/yolande.jpeg" alt="Brice Alexandre AZAR" class="team-img w-100">
                            <div class="team-content">
                                <h5 class="mb-1">Yolande KPADONOUR</h5>
                                <div class="team-position">Sécrétaire générale</div>
                                <div>
                                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3 fade-in">
                        <div class="team-card">
                            <img src="assets/img/bryan.jpeg" alt="Kadirath-lah AHLIN" class="team-img w-100">
                            <div class="team-content">
                                <h5 class="mb-1">Brayan LOKO</h5>
                                <div class="team-position">Community manager</div>
                                <div>
                                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 col-lg-3 fade-in">
                        <div class="team-card">
                            <img src="assets/img/christabelle.jpeg" alt="Daris GBAGUIDI" class="team-img w-100">
                            <div class="team-content">
                                <h5 class="mb-1">Christabelle ASSOGBA</h5>
                                <div class="team-position">Sécrétaire adjointe</div>
                                <div>
                                    <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-link"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partners Section améliorée -->
  <section class="partner-section section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Nos partenaires</h2>
                <p class="section-subtitle fade-in">Ensemble pour un Bénin plus propre</p>
            </div>
            
            <div class="partner-container fade-in">
                <!-- Filigranes décoratifs -->
                <div class="watermark watermark-top">PARTENAIRES</div>
                <div class="watermark watermark-bottom">COLLABORATION</div>
                
                <!-- Image unique des partenaires -->
                <img src="assets/img/partener.jpeg" 
                     alt="Tous nos partenaires" 
                     class="partner-image">
                
                <p class="partner-caption fade-in">Nos précieux partenaires qui soutiennent notre mission pour un Bénin plus propre</p>
                
                <div class="partner-description fade-in">
                    <p>Nous sommes fiers de collaborer avec ces organisations engagées qui partagent notre vision d'un environnement urbain propre et sain. Leur soutien nous permet de mener à bien nos projets d'assainissement et de sensibilisation à travers tout le Bénin.</p>
                    <p>Ensemble, nous travaillons à transformer nos villes et à créer un impact durable pour les générations futures.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- News Section améliorée -->
    <section id="news" class="py-5 bg-light section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title fade-in">Dernières actualités</h2>
            <p class="section-subtitle fade-in">Suivez nos dernières activités et événements</p>
        </div>

        <div class="row g-4">
            @forelse ($latestActualites as $actualite)
                <div class="col-md-6 col-lg-4 fade-in">
                    <div class="news-card">
                        <div class="position-relative">
                            <img src="{{ $actualite->image ? asset('storage/' . $actualite->image) : 'assets/img/default.jpg' }}" 
                                 alt="{{ $actualite->titre }}" class="news-img w-100">
                            <div class="news-date">
                                {{ \Carbon\Carbon::parse($actualite->date_publication)->translatedFormat('F Y') }}
                            </div>
                        </div>
                        <div class="news-content">
                            <span class="news-badge">{{ $actualite->categorie }}</span>
                            <h4>{{ $actualite->titre }}</h4>
                            <p>{{ Str::limit(strip_tags($actualite->contenu), 120) }}</p>
                            <a href="{{ route('website.actualite.show', $actualite->id) }}" class="btn btn-sm btn-outline-primary mt-2">
                                Lire la suite
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Aucune actualité disponible pour le moment.</p>
            @endforelse
        </div>

        <div class="text-center mt-5 fade-in">
            <a href="{{ route('website.actualites') }}" class="btn btn-primary btn-lg">Voir toutes les actualités</a>
        </div>
    </div>
</section>


    <!-- CTA Section améliorée -->
    <section id="contact" class="py-5 section">
        <div class="container">
            <div class="cta-section">
                <div class="row g-0">
                    <div class="col-lg-8 cta-content">
                        <h2 class="mb-4">Prêt à nous soutenir ?</h2>
                        <p class="mb-5">Rejoignez notre mission pour un Bénin plus propre et plus sain. Que vous soyez un particulier, une entreprise ou une institution, votre soutien fait la différence.</p>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-phone-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Téléphone</h5>
                                        <p class="mb-0">+229 96614562 / 44494444</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-envelope fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Email</h5>
                                        <p class="mb-0">bvpinfosservice@gmail.com</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fab fa-whatsapp fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">WhatsApp</h5>
                                        <p class="mb-0">+229 53694646</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="contact-info">
                            <h3 class="mb-4">Contactez-nous</h3>
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="Votre nom">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="Votre email">
                                </div>
                                <div class="mb-3">
                                    <input type="tel" class="form-control" placeholder="Votre téléphone">
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="3" placeholder="Votre message"></textarea>
                                </div>
                                <button type="submit" class="btn btn-light w-100">Envoyer</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection