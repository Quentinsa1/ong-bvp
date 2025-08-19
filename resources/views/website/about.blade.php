@extends('partials.template')

@section('content')
    <style>
        /* Variables supplémentaires pour la cohérence */
        :root {
            --accent-color: #D4AF37;
            --accent-dark: #B8941F;
            --accent-light: #E5C869;
            --gold: #D4AF37;
            --silver: #C0C0C0;
        }

        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%), url('assets/img/pattern.svg');
            background-size: cover, 300px;
            background-blend-mode: overlay;
            padding: 180px 0 100px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320"><path fill="rgba(255,255,255,0.1)" fill-opacity="1" d="M0,224L48,213.3C96,203,192,181,288,170.7C384,160,480,160,576,176C672,192,768,224,864,224C960,224,1056,192,1152,181.3C1248,171,1344,181,1392,186.7L1440,192L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path></svg>');
            background-size: cover;
            background-position: bottom;
            animation: waveAnimation 20s linear infinite;
        }

        @keyframes waveAnimation {
            0% { background-position-x: 0; }
            100% { background-position-x: 1440px; }
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
            animation: fadeInUp 1s ease-out;
        }

        .breadcrumb {
            background: rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            display: inline-flex;
            backdrop-filter: blur(5px);
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .breadcrumb-item a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .breadcrumb-item a:hover {
            color: var(--accent-light);
            transform: translateY(-2px);
        }

        .breadcrumb-item.active {
            color: rgba(255,255,255,0.8);
        }

        .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255,255,255,0.7);
        }

        .about-section {
            padding: 100px 0;
            position: relative;
        }

        .about-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            background: var(--primary-pale);
            border-radius: 50%;
            top: -150px;
            right: -150px;
            z-index: 0;
        }

        .section-title {
            position: relative;
            padding-bottom: 1.2rem;
            margin-bottom: 1.8rem;
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: -0.5px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 80px;
            height: 5px;
            background: var(--primary-color);
            border-radius: 10px;
            transition: width 0.5s ease;
        }

        .section-title:hover:after {
            width: 120px;
        }

        .text-center .section-title:after {
            left: 50%;
            transform: translateX(-50%);
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto 2rem;
            font-weight: 300;
        }

        .president-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: var(--transition);
            position: relative;
            margin-top: 50px;
        }

        .president-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .president-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 40px 40px 100px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .president-header::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(-45deg);
            top: -50%;
            left: -50%;
            animation: shineEffect 3s infinite linear;
        }

        @keyframes shineEffect {
            0% { left: -100%; }
            20% { left: 100%; }
            100% { left: 100%; }
        }

        .president-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--accent-color);
            color: var(--dark);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            z-index: 10;
            animation: pulse 2s infinite;
        }

        .president-photo {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            border: 5px solid white;
            margin: 0 auto;
            overflow: hidden;
            position: relative;
            z-index: 10;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            transition: var(--transition);
        }

        .president-card:hover .president-photo {
            transform: scale(1.05) rotate(2deg);
            border-color: var(--accent-color);
        }

        .president-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .president-card:hover .president-photo img {
            transform: scale(1.1);
        }

        .president-content {
            padding: 40px;
            padding-top: 70px;
            margin-top: -80px;
            position: relative;
            z-index: 5;
            background: white;
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        .president-name {
            font-size: 1.8rem;
            margin-bottom: 0.5rem;
            color: var(--dark);
        }

        .president-position {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .president-message {
            font-style: italic;
            color: #555;
            font-size: 1.1rem;
            line-height: 1.8;
            position: relative;
            padding: 20px 0 30px;
        }

        .president-message::before {
            content: '"';
            position: absolute;
            top: -10px;
            left: -20px;
            font-size: 6rem;
            color: var(--primary-light);
            opacity: 0.2;
            font-family: 'Playfair Display', serif;
            line-height: 1;
        }

        .signature {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-top: 20px;
            text-align: right;
            position: relative;
            display: inline-block;
        }

        .signature::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--accent-color);
            transition: width 0.5s ease;
        }

        .president-card:hover .signature::after {
            width: 100%;
        }

        .history-section {
            background-color: var(--light);
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }

        .history-section::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: var(--secondary-pale);
            border-radius: 50%;
            bottom: -100px;
            left: -100px;
            z-index: 0;
        }

        .history-timeline {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
            padding: 40px 0;
        }

        .history-timeline::before {
            content: '';
            position: absolute;
            top: 0;
            bottom: 0;
            left: 50%;
            width: 4px;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
            transform: translateX(-50%);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 50px;
            width: calc(50% - 40px);
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .timeline-item.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .timeline-item:nth-child(odd) {
            left: 0;
            text-align: right;
            padding-right: 80px;
        }

        .timeline-item:nth-child(even) {
            left: calc(50% + 40px);
            padding-left: 80px;
        }

        .timeline-year {
            background: var(--primary-color);
            color: white;
            display: inline-block;
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 600;
            margin-bottom: 15px;
            position: relative;
            box-shadow: var(--shadow-sm);
        }

        .timeline-item:nth-child(odd) .timeline-year::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -30px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            transform: translateY(-50%);
            box-shadow: 0 0 0 6px rgba(46, 139, 87, 0.2);
        }

        .timeline-item:nth-child(even) .timeline-year::after {
            content: '';
            position: absolute;
            top: 50%;
            left: -30px;
            width: 20px;
            height: 20px;
            background: var(--primary-color);
            border-radius: 50%;
            transform: translateY(-50%);
            box-shadow: 0 0 0 6px rgba(46, 139, 87, 0.2);
        }

        .timeline-content {
            background: white;
            padding: 25px;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            position: relative;
        }

        .timeline-content::before {
            content: '';
            position: absolute;
            top: 20px;
            width: 0;
            height: 0;
            border-style: solid;
        }

        .timeline-item:nth-child(odd) .timeline-content::before {
            right: -10px;
            border-width: 10px 0 10px 10px;
            border-color: transparent transparent transparent white;
        }

        .timeline-item:nth-child(even) .timeline-content::before {
            left: -10px;
            border-width: 10px 10px 10px 0;
            border-color: transparent white transparent transparent;
        }

        .timeline-content:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .timeline-content h4 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .values-section {
            padding: 100px 0;
            position: relative;
        }

        .values-section::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: var(--primary-pale);
            border-radius: 50%;
            top: -75px;
            right: -75px;
            z-index: 0;
        }

        .value-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px 30px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border-top: 4px solid var(--primary-color);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .value-card::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 0;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
            bottom: 0;
            left: 0;
            z-index: -1;
            transition: height 0.5s ease;
            opacity: 0.05;
        }

        .value-card:hover::before {
            height: 100%;
        }

        .value-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: rgba(46, 139, 87, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            color: var(--primary-color);
            font-size: 2rem;
            transition: var(--transition);
            position: relative;
        }

        .value-card:hover .value-icon {
            background: var(--primary-color);
            color: white;
            transform: rotateY(180deg);
        }

        .stats-counter {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 80px 0;
            color: white;
            text-align: center;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #000000ff 0%, #f0f0f0 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        @media (max-width: 992px) {
            .page-header {
                padding: 150px 0 80px;
            }
            
            .page-title {
                font-size: 2.8rem;
            }
            
            .history-timeline::before {
                left: 30px;
            }
            
            .timeline-item {
                width: calc(100% - 80px);
                margin-left: 80px;
                text-align: left;
                padding-right: 0 !important;
                padding-left: 40px;
            }
            
            .timeline-item:nth-child(even) {
                left: 0;
            }

            .timeline-item:nth-child(odd) .timeline-year::after,
            .timeline-item:nth-child(even) .timeline-year::after {
                left: -50px;
                right: auto;
            }

            .timeline-item:nth-child(odd) .timeline-content::before,
            .timeline-item:nth-child(even) .timeline-content::before {
                left: -10px;
                right: auto;
                border-width: 10px 10px 10px 0;
                border-color: transparent white transparent transparent;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.3rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .president-header {
                padding: 30px 20px 80px;
            }
            
            .president-content {
                padding: 30px 20px;
                padding-top: 60px;
                margin-top: -60px;
            }
            
            .president-photo {
                width: 140px;
                height: 140px;
            }
        }
        
        @media (max-width: 576px) {
            .page-title {
                font-size: 2rem;
            }
            
            .breadcrumb {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }
        }
    </style>
    <!-- En-tête de page -->
    <header class="page-header">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-title">À Propos de Notre ONG</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('website.index') }}">Accueil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">À Propos</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <section class="about-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="position-relative">
                        <img src="assets/img/1.jpeg" 
                             alt="Équipe Bénin Villes Propres" 
                             class="img-fluid rounded-4 shadow-lg">
                        <div class="position-absolute bottom-0 start-0 bg-primary text-white p-3 rounded-end shadow">
                            <h4 class="mb-0">Depuis 2023</h4>
                            <p class="mb-0">Engagés pour un Bénin propre</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <h2 class="section-title fade-in">Notre Mission</h2>
                    <p class="lead mb-4 fade-in">Bénin Villes Propres (BVP) est une ONG engagée dans la promotion de la propreté urbaine et de l'assainissement au Bénin. Notre mission est de créer un environnement urbain sain et durable pour les générations futures.</p>
                    
                    <div class="d-flex mb-4 fade-in">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle p-3 d-inline-block mb-2 shadow">
                                <i class="fas fa-leaf fa-2x"></i>
                            </div>
                        </div>
                        <div>
                            <h4>Engagement environnemental</h4>
                            <p>Nous nous engageons à créer un environnement urbain sain et durable.</p>
                        </div>
                    </div>
                    
                    <div class="d-flex mb-4 fade-in">
                        <div class="me-4">
                            <div class="bg-primary text-white rounded-circle p-3 d-inline-block mb-2 shadow">
                                <i class="fas fa-hands-helping fa-2x"></i>
                            </div>
                        </div>
                        <div>
                            <h4>Partenariats stratégiques</h4>
                            <p>Collaboration avec les institutions publiques et privées pour maximiser notre impact.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Statistiques -->
    <section class="stats-counter">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number" data-count="25">0</div>
                        <div class="stat-label">Communes impactées</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number" data-count="150">0</div>
                        <div class="stat-label">Actions réalisées</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number" data-count="5000">0</div>
                        <div class="stat-label">Bénévoles engagés</div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="stat-item fade-in">
                        <div class="stat-number" data-count="15">0</div>
                        <div class="stat-label">Partenaires institutionnels</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Mot du Président -->
    <section class="history-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="president-card fade-in">
                        <div class="president-header">
                            <div class="president-badge">Mot du Président</div>
                            <div class="president-photo">
                                <img src="assets/img/president.jpeg" alt="Alain ADJIBADE, Président">
                            </div>
                        </div>
                        <div class="president-content">
                            <h3 class="president-name">Alain ADJIBADE</h3>
                            <div class="president-position">Président Fondateur</div>
                            <div class="president-message">
                                <p>Chers partenaires, bénévoles et amis de Bénin Villes Propres,</p>
                                <p>Notre ONG est née d'une conviction profonde : la propreté des villes est un droit fondamental pour tous les citoyens et une condition essentielle pour le développement durable de notre pays.</p>
                                <p>Depuis notre création, nous avons œuvré sans relâche pour transformer le paysage urbain de notre cher Bénin. Chaque action de nettoyage, chaque campagne de sensibilisation, chaque partenariat noué représente une victoire dans notre combat pour un environnement plus sain.</p>
                                <p>Je suis particulièrement fier de la mobilisation citoyenne que nous avons réussi à créer. Nos 5000 bénévoles sont la preuve vivante que les Béninois sont prêts à s'engager pour leur cadre de vie.</p>
                                <p>L'avenir nous réserve encore de beaux défis, mais avec votre soutien et notre détermination inébranlable, je suis convaincu que nous parviendrons à faire de toutes nos villes des modèles de propreté en Afrique.</p>
                                <p>Ensemble, continuons ce beau combat pour un Bénin plus propre et plus vert !</p>
                            </div>
                            <div class="signature">Alain ADJIBADE</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notre Histoire -->
    <section class="about-section">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title fade-in">Notre Histoire</h2>
                    <p class="section-subtitle fade-in">Le parcours de Bénin Villes Propres depuis sa création</p>
                </div>
            </div>
            
            <div class="history-timeline">
                <div class="timeline-item">
                    <div class="timeline-year">2023</div>
                    <div class="timeline-content">
                        <h4>Fondation de l'ONG</h4>
                        <p>Création de Bénin Villes Propres par un groupe de jeunes passionnés par l'environnement et le développement durable.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-year">Jan 2024</div>
                    <div class="timeline-content">
                        <h4>Première action majeure</h4>
                        <p>Organisation de notre première grande opération de nettoyage à Cotonou avec 200 bénévoles mobilisés.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-year">Mai 2024</div>
                    <div class="timeline-content">
                        <h4>Partenariat avec la Mairie</h4>
                        <p>Signature d'un partenariat stratégique avec la Mairie de Cotonou pour des actions conjointes d'assainissement.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-year">Sep 2024</div>
                    <div class="timeline-content">
                        <h4>Lancement du Concours Ville Propre</h4>
                        <p>Mise en place de notre initiative phare qui récompense les communes les plus propres du Bénin.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-year">2025</div>
                    <div class="timeline-content">
                        <h4>Expansion nationale</h4>
                        <p>Déploiement de nos activités dans 10 communes supplémentaires et dépassement des 5000 bénévoles actifs.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Nos Valeurs -->
    <section class="values-section bg-light">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8 text-center">
                    <h2 class="section-title fade-in">Nos Valeurs Fondamentales</h2>
                    <p class="section-subtitle fade-in">Les principes qui guident chacune de nos actions</p>
                </div>
            </div>
            
            <div class="row g-4">
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-hand-holding-heart"></i>
                        </div>
                        <h4>Engagement</h4>
                        <p>Nous nous engageons pleinement pour la propreté de nos villes et le bien-être de nos concitoyens.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Citoyenneté</h4>
                        <p>Nous croyons en la puissance de l'action collective et de la mobilisation citoyenne.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-seedling"></i>
                        </div>
                        <h4>Durabilité</h4>
                        <p>Toutes nos actions sont pensées pour avoir un impact durable sur l'environnement urbain.</p>
                    </div>
                </div>
                
                <div class="col-md-6 col-lg-3 fade-in">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p>Nous développons des solutions innovantes pour répondre aux défis de l'assainissement urbain.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Animation des éléments au défilement
        const fadeElements = document.querySelectorAll('.fade-in');
        const timelineItems = document.querySelectorAll('.timeline-item');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    
                    // Animation des compteurs
                    if (entry.target.classList.contains('stat-item')) {
                        const statNumber = entry.target.querySelector('.stat-number');
                        const target = parseInt(statNumber.getAttribute('data-count'));
                        const duration = 2000; // 2 seconds
                        const step = target / (duration / 16); // 60fps
                        let current = 0;
                        
                        const timer = setInterval(() => {
                            current += step;
                            if (current >= target) {
                                clearInterval(timer);
                                current = target;
                            }
                            statNumber.textContent = Math.round(current);
                        }, 16);
                    }
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        });
        
        fadeElements.forEach(element => {
            observer.observe(element);
        });
        
        timelineItems.forEach(item => {
            observer.observe(item);
        });

        // Animation du titre de section au survol
        document.querySelectorAll('.section-title').forEach(title => {
            title.addEventListener('mouseenter', () => {
                title.style.transform = 'translateX(10px)';
            });
            
            title.addEventListener('mouseleave', () => {
                title.style.transform = 'translateX(0)';
            });
        });
    </script>
@endsection