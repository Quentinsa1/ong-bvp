<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ONG Bénin Villes Propres - Initiative citoyenne pour la propreté urbaine au Bénin. Rejoignez notre mouvement pour des villes plus propres et un environnement durable.">
    <meta name="keywords" content="ong, propreté urbaine, environnement Bénin, écologie Afrique, déchets Bénin, villes propres, développement durable Bénin">
    <meta name="author" content="Bénin Villes Propres">
    <meta name="robots" content="index, follow">
    <meta name="geo.region" content="BJ">
    <meta name="geo.placename" content="Cotonou">
    <meta name="language" content="French">

    <meta property="og:title" content="Bénin Villes Propres | Une ville propre, des vies sauvées">
    <meta property="og:description" content="Rejoignez notre initiative pour des villes plus propres au Bénin">
    <meta property="og:type" content="website">
    <meta property="og:url" content="https://www.ong-bvp.org">
    <meta property="og:image" content="https://www.bvp.bj/og-image.jpg">
    <meta property="og:locale" content="fr_BJ">
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">

    <link rel="alternate" hreflang="en" href="https://www.ong-bvp.org/en/" />
    <link rel="alternate" hreflang="fr" href="https://www.ong-bvp.org/" />

    <title>Bénin Villes Propres | Une ville propre, des vies sauvées</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* Variables CSS améliorées avec palette harmonieuse */
        :root {
            --primary-color: #2E8B57; /* Vert principal */
            --primary-dark: #1F6B3D;
            --primary-light: #3CB371;
            --primary-pale: rgba(46, 139, 87, 0.08);
            
            --secondary-color: #4682B4; /* Bleu secondaire */
            --secondary-dark: #2A4E6E;
            --secondary-light: #5F9EA0;
            --secondary-pale: rgba(70, 130, 180, 0.08);
            
            --accent-color: #D4AF37; /* Or - couleur d'accent */
            --accent-dark: #B8941F;
            --accent-light: #E5C869;
            
            --white: #FFFFFF;
            --light: #F8F9FA;
            --dark: #212529;
            --gray: #6C757D;
            --gray-light: #E9ECEF;
            
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            --transition-slow: all 0.7s cubic-bezier(0.165, 0.84, 0.44, 1);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 20px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 15px 30px rgba(0, 0, 0, 0.12);
            --shadow-xl: 0 20px 40px rgba(0, 0, 0, 0.15);
            --border-radius: 12px;
            --border-radius-lg: 20px;
        }

        /* Base Styles améliorés */
        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--dark);
            line-height: 1.7;
            overflow-x: hidden;
            background-color: #fafafa;
            position: relative;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at 10% 20%, rgba(46, 139, 87, 0.03) 0%, transparent 20%),
                        radial-gradient(circle at 90% 80%, rgba(70, 130, 180, 0.03) 0%, transparent 20%);
            pointer-events: none;
            z-index: -1;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        h1 {
            font-weight: 800;
        }

        p {
            font-size: 1.05rem;
            color: #444;
            margin-bottom: 1.5rem;
        }

        a {
            text-decoration: none;
            transition: var(--transition);
        }

        /* Boutons améliorés avec effets */
        .btn {
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            transition: var(--transition);
            letter-spacing: 0.5px;
            border: none;
            font-size: 1rem;
            box-shadow: var(--shadow-sm);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
            z-index: -1;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn-primary {
            background-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: var(--white);
            transform: translateY(-3px);
        }

        .btn-outline-light {
            border: 2px solid var(--white);
            background: transparent;
        }

        .btn-outline-light:hover {
            background-color: var(--white);
            color: var(--primary-color);
            transform: translateY(-3px);
        }

        .bg-primary {
            background-color: var(--primary-color) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-light {
            background-color: var(--light) !important;
        }

        /* Navigation améliorée avec effet de profondeur */
        .navbar {
            padding: 20px 0;
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.9);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: rgba(255, 255, 255, 0.95) !important;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .navbar-brand img {
            transition: all 0.4s ease;
            height: 70px;
        }

        .navbar.scrolled .navbar-brand img {
            height: 50px;
        }

        .nav-link {
            font-weight: 500;
            font-size: 1rem;
            padding: 0.5rem 1.2rem !important;
            position: relative;
            color: var(--dark);
        }

        .nav-link:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 1.2rem;
            width: 0;
            height: 2px;
            background: var(--primary-color);
            transition: width 0.3s ease;
        }

        .nav-link:hover:after,
        .nav-link.active:after {
            width: calc(100% - 2.4rem);
        }

        /* Hero Section améliorée avec effet parallaxe */
        .hero-section {
            position: relative;
            height: 100vh;
            min-height: 700px;
            overflow: hidden;
        }

        .hero-carousel .carousel-item {
            height: 100vh;
            min-height: 700px;
            position: relative;
        }

        .hero-carousel .carousel-item:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(46, 139, 87, 0.85) 0%, rgba(70, 130, 180, 0.85) 100%);
            z-index: 1;
        }

        .hero-carousel img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
            transform: scale(1.1);
            transition: transform 10s ease-out;
        }

        .hero-carousel .carousel-item.active img {
            transform: scale(1);
        }

        .hero-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            width: 100%;
            padding: 0 15px;
            text-align: center;
            color: white;
        }

        .hero-section h1 {
            font-weight: 800;
            line-height: 1.2;
            font-size: 3.8rem;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
            letter-spacing: -0.5px;
            animation: fadeInUp 1s ease-out;
        }

        .hero-subtitle {
            color: white;
            font-size: 1.4rem;
            margin-bottom: 2.5rem;
            opacity: 0.92;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 300;
            text-shadow: 0 1px 3px rgba(0,0,0,0.2);
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .hero-section .btn {
            font-size: 1.1rem;
            padding: 0.9rem 2.5rem;
            margin: 0 12px 20px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: var(--shadow-md);
            animation: fadeInUp 1s ease-out 0.4s both;
        }

        /* Carousel controls améliorés */
        .carousel-control-prev, .carousel-control-next {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            top: 50%;
            transform: translateY(-50%);
            opacity: 1;
            transition: var(--transition);
            backdrop-filter: blur(5px);
        }

        .carousel-control-prev:hover, .carousel-control-next:hover {
            background: rgba(255,255,255,0.4);
        }

        .carousel-control-prev {
            left: 40px;
        }

        .carousel-control-next {
            right: 40px;
        }

        .carousel-control-prev-icon, 
        .carousel-control-next-icon {
            width: 1.8rem;
            height: 1.8rem;
        }

        .carousel-indicators {
            bottom: 40px;
        }

        .carousel-indicators button {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            margin: 0 10px;
            border: 2px solid transparent;
            background-color: rgba(255,255,255,0.5);
            transition: var(--transition);
        }

        .carousel-indicators .active {
            background-color: var(--white);
            transform: scale(1.2);
            border-color: var(--primary-light);
        }

        /* Section Titles améliorés */
        .section {
            padding: 100px 0;
            position: relative;
        }

        .section-header {
            margin-bottom: 70px;
        }

        .section-title {
            position: relative;
            padding-bottom: 1.2rem;
            margin-bottom: 1.8rem;
            font-weight: 800;
            font-size: 2.8rem;
            letter-spacing: -0.5px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: 0;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: var(--primary-color);
            border-radius: 10px;
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 1.2rem;
            max-width: 800px;
            margin: 0 auto;
            font-weight: 300;
        }

        /* Stats Section améliorée avec icônes */
        .stat-item {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            padding: 35px 25px;
            text-align: center;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }

        .stat-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 0;
            background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
            transition: height 0.6s ease;
        }

        .stat-item:hover::before {
            height: 100%;
        }

        .stat-item:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .stat-number {
            font-size: 3.2rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 10px;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            position: relative;
            display: inline-block;
        }

        .stat-number::after {
            content: '+';
            position: absolute;
            top: 0;
            right: -20px;
            font-size: 2rem;
            color: var(--accent-color);
        }

        .stat-label {
            font-size: 1.15rem;
            color: var(--secondary-dark);
            font-weight: 500;
        }

        /* About Section améliorée */
        .about-section {
            padding: 120px 0;
        }

        .about-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            height: 100%;
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
        }

        .about-card::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 5px;
            bottom: 0;
            left: 0;
            background: linear-gradient(to right, var(--primary-color), var(--secondary-color));
            transform: scaleX(0);
            transform-origin: bottom right;
            transition: transform 0.5s ease;
        }

        .about-card:hover::before {
            transform: scaleX(1);
            transform-origin: bottom left;
        }

        .about-card:hover {
            box-shadow: var(--shadow-md);
        }

        .about-img {
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .about-card:hover .about-img {
            transform: scale(1.05);
        }

        .about-content {
            padding: 40px;
        }

        .about-content h3 {
            margin-bottom: 20px;
            font-weight: 700;
            position: relative;
            padding-bottom: 15px;
        }

        .about-content h3:after {
            content: '';
            position: absolute;
            height: 3px;
            width: 60px;
            background: var(--primary-color);
            bottom: 0;
            left: 0;
            border-radius: 10px;
        }

        .mission-item {
            display: flex;
            margin-bottom: 30px;
            align-items: flex-start;
            transition: var(--transition);
        }

        .mission-item:hover {
            transform: translateX(10px);
        }

        .mission-icon {
            width: 70px;
            height: 70px;
            background: rgba(46, 139, 87, 0.08);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-right: 25px;
            color: var(--primary-color);
            font-size: 1.8rem;
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .mission-icon::after {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: var(--primary-color);
            border-radius: 18px;
            top: 0;
            left: -100%;
            transition: left 0.5s ease;
            z-index: 0;
        }

        .mission-icon i {
            position: relative;
            z-index: 1;
        }

        .mission-item:hover .mission-icon {
            color: white;
        }

        .mission-item:hover .mission-icon::after {
            left: 0;
        }

        /* Achievements Section améliorée */
        .achievement-card {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
        }

        .achievement-card::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .achievement-card:hover::before {
            opacity: 1;
        }

        .achievement-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .achievement-img {
            height: 240px;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .achievement-card:hover .achievement-img {
            transform: scale(1.05);
        }

        .achievement-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            z-index: 2;
        }

        .achievement-content {
            padding: 30px;
            position: relative;
            z-index: 2;
        }

        /* Projects Section améliorée */
        .project-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 40px 35px;
            text-align: center;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
            overflow: hidden;
        }

        .project-card::after {
            content: '';
            position: absolute;
            width: 150%;
            height: 150%;
            background: linear-gradient(to right, var(--primary-pale), var(--secondary-pale));
            top: -25%;
            left: -25%;
            transform: rotate(15deg) scale(0);
            transition: transform 0.6s ease;
            z-index: 0;
        }

        .project-card:hover::after {
            transform: rotate(15deg) scale(1);
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .project-icon {
            width: 90px;
            height: 90px;
            background: rgba(46, 139, 87, 0.08);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            color: var(--primary-color);
            font-size: 2.2rem;
            transition: var(--transition);
            position: relative;
            z-index: 1;
        }

        .project-card:hover .project-icon {
            background: var(--primary-color);
            color: white;
            transform: translateY(-10px) rotate(5deg);
        }

        .project-card h4,
        .project-card p {
            position: relative;
            z-index: 1;
        }

        /* Team Section améliorée */
        .team-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
        }

        .team-card::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, var(--primary-color) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .team-card:hover::before {
            opacity: 0.1;
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .team-img {
            height: 320px;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .team-card:hover .team-img {
            transform: scale(1.05);
        }

        .team-content {
            padding: 30px 25px;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .team-position {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.05rem;
        }

        .social-link {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(46, 139, 87, 0.08);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 6px;
            color: var(--primary-color);
            transition: var(--transition);
        }

        .social-link:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-5px);
        }

        /* Partners Section améliorée */
        .partner-section {
            background: linear-gradient(to right, rgba(46, 139, 87, 0.05), rgba(70, 130, 180, 0.05));
            padding: 120px 0;
            text-align: center;
            position: relative;
        }

        .partner-container {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            border: 1px solid rgba(0,0,0,0.03);
            overflow: hidden;
        }

        .partner-container::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            background: var(--primary-pale);
            border-radius: 50%;
            top: -100px;
            right: -100px;
            z-index: 0;
        }

        .partner-container::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: var(--secondary-pale);
            border-radius: 50%;
            bottom: -75px;
            left: -75px;
            z-index: 0;
        }

        .partner-container:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-lg);
        }

        .partner-image {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.5s ease;
            position: relative;
            z-index: 1;
        }

        .partner-image:hover {
            transform: scale(1.02);
        }

        .partner-description {
            max-width: 800px;
            margin: 30px auto 0;
            font-size: 1.1rem;
            line-height: 1.8;
            color: #555;
            position: relative;
            z-index: 1;
        }

        .watermark {
            position: absolute;
            font-size: 12rem;
            font-weight: 800;
            opacity: 0.03;
            color: var(--primary-color);
            z-index: 0;
            pointer-events: none;
            font-family: 'Poppins', sans-serif;
        }

        .watermark-top {
            top: 20px;
            right: 50px;
            transform: rotate(10deg);
        }

        .watermark-bottom {
            bottom: 20px;
            left: 50px;
            transform: rotate(-10deg);
        }

        .partner-caption {
            margin-top: 20px;
            font-style: italic;
            color: var(--gray);
            font-size: 1rem;
            position: relative;
            z-index: 1;
        }

        /* News Section améliorée */
        .news-card {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
            position: relative;
        }

        .news-card::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.7) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .news-card:hover::before {
            opacity: 1;
        }

        .news-card:hover {
            transform: translateY(-10px);
            box-shadow: var(--shadow-md);
        }

        .news-img {
            height: 260px;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .news-card:hover .news-img {
            transform: scale(1.05);
        }

        .news-date {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            padding: 6px 18px;
            border-radius: 30px;
            font-size: 0.95rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
            z-index: 2;
        }

        .news-content {
            padding: 30px;
            position: relative;
            z-index: 2;
        }

        .news-badge {
            background: rgba(46, 139, 87, 0.08);
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 30px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 20px;
        }

        /* CTA Section améliorée */
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
        }

        .cta-section::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            opacity: 0.3;
            z-index: 0;
        }

        .cta-content {
            padding: 70px;
            position: relative;
            z-index: 1;
        }

        .contact-info {
            background: rgba(255, 255, 255, 0.12);
            padding: 40px;
            border-radius: var(--border-radius);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
            position: relative;
            z-index: 1;
        }

        .contact-info h3 {
            position: relative;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .contact-info h3:after {
            content: '';
            position: absolute;
            height: 3px;
            width: 60px;
            background: white;
            bottom: 0;
            left: 0;
            border-radius: 10px;
        }

        .form-control {
            padding: 15px;
            border-radius: 10px;
            border: 1px solid rgba(0,0,0,0.1);
            transition: var(--transition);
            margin-bottom: 20px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(46, 139, 87, 0.25);
            border-color: var(--primary-color);
        }

        /* Footer amélioré */
        .footer {
            background: #1a1f25;
            color: rgba(255,255,255,0.7);
            padding-top: 100px;
            position: relative;
        }

        .footer:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--secondary-color));
        }

        .footer-title {
            color: white;
            position: relative;
            padding-bottom: 18px;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 1.4rem;
        }

        .footer-title:after {
            content: '';
            position: absolute;
            height: 3px;
            width: 60px;
            background: var(--primary-color);
            bottom: 0;
            left: 0;
            border-radius: 10px;
        }

        .footer .nav-link {
            padding: 8px 0;
            color: rgba(255,255,255,0.7);
            position: relative;
            display: inline-block;
            font-weight: 300;
        }

        .footer .nav-link:hover {
            color: white;
            transform: translateX(5px);
        }

        .footer .nav-link:before {
            content: '→';
            position: absolute;
            left: -20px;
            opacity: 0;
            transition: var(--transition);
            color: var(--primary-color);
        }

        .footer .nav-link:hover:before {
            opacity: 1;
            left: -15px;
        }

        .footer-contact li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }

        .footer-contact i {
            color: var(--primary-color);
            margin-right: 15px;
            margin-top: 5px;
            font-size: 1.1rem;
        }

        /* Back to top button amélioré */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            z-index: 1000;
            opacity: 0;
            transform: translateY(20px);
            transition: var(--transition);
        }

        .back-to-top.show {
            opacity: 1;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: var(--primary-dark);
            transform: translateY(-5px);
        }

        /* WhatsApp button amélioré */
        .whatsapp-btn {
            position: fixed;
            bottom: 100px;
            right: 30px;
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #25D366;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow-md);
            z-index: 1000;
            font-size: 2rem;
            transition: var(--transition);
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(37, 211, 102, 0.4);
        }

        /* Effets et animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translate3d(0, 40px, 0);
            }
            to {
                opacity: 1;
                transform: translate3d(0, 0, 0);
            }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .pulse {
            animation: pulse 2s infinite;
        }

        /* Animations de défilement pour les annonces */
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
            background-color: var(--accent-color);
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

        /* Responsive Adjustments */
        @media (max-width: 1199px) {
            .hero-section h1 {
                font-size: 3.2rem;
            }
            
            .section-title {
                font-size: 2.5rem;
            }
        }
        
        @media (max-width: 992px) {
            .hero-section h1 {
                font-size: 2.8rem;
            }
            
            .section {
                padding: 80px 0;
            }
            
            .cta-content {
                padding: 50px;
            }
            
            .hero-content {
                padding-top: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .hero-subtitle {
                font-size: 1.2rem;
            }
            
            .section-title {
                font-size: 2.2rem;
            }
            
            .carousel-control-prev, .carousel-control-next {
                width: 45px;
                height: 45px;
            }
            
            .carousel-control-prev {
                left: 20px;
            }
            
            .carousel-control-next {
                right: 20px;
            }
        }
        
        @media (max-width: 576px) {
            .hero-section h1 {
                font-size: 2.1rem;
            }
            
            .hero-subtitle {
                font-size: 1.1rem;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .hero-section .btn {
                width: 100%;
                max-width: 280px;
                margin: 0 auto 15px;
            }
            
            .section-title {
                font-size: 2rem;
            }
        }
    </style>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NGO",
  "name": "Bénin Villes Propres",
  "url": "https://www.ong-bvp.org.bj",
  "logo": "https://www.ong-bvp.org.bj/logo.png",
  "description": "Organisation citoyenne pour la propreté urbaine au Bénin",
  "foundingDate": "2020",
  "contactPoint": {
    "@type": "ContactPoint",
    "telephone": "+229-0153694646",
    "contactType": "Service client"
  },
  "sameAs": [
    "https://facebook.com/beninvillespropres",
    "https://twitter.com/beninvillespropres",
    "https://instagram.com/beninvillespropres"
  ]
}
</script>
</head>
<body>
    <!-- Navigation améliorée -->
    @include('partials.navbar')
   @yield('content')
   @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navigation scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Back to top button
        const backToTopButton = document.querySelector('.back-to-top');
        
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                backToTopButton.classList.add('show');
            } else {
                backToTopButton.classList.remove('show');
            }
        });
        
        backToTopButton.addEventListener('click', (e) => {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
        
        // Auto-advance carousel every 5 seconds
        const myCarousel = document.getElementById('heroCarousel');
        const carousel = new bootstrap.Carousel(myCarousel, {
            interval: 5000,
            wrap: true
        });

        // Scroll animations
        const fadeElements = document.querySelectorAll('.fade-in');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        });
        
        fadeElements.forEach(element => {
            observer.observe(element);
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    window.scrollTo({
                        top: target.offsetTop - 80,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Effet de parallaxe sur les images du carousel
        document.querySelectorAll('.hero-carousel img').forEach(img => {
            img.addEventListener('load', function() {
                this.style.transform = 'scale(1.1)';
            });
        });

        // Animation au survol des cartes de statistiques
        document.querySelectorAll('.stat-item').forEach(item => {
            item.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            item.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    </script>

    <!-- Modal Faire un don -->
<div class="modal fade" id="donModal" tabindex="-1" aria-labelledby="donModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content" style="border-radius: 15px; overflow: hidden;">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="donModalLabel"><i class="fas fa-hand-holding-heart me-2"></i> Faire un don</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Fermer"></button>
      </div>
      <div class="modal-body p-4">
        <p class="mb-4 text-center">Votre soutien nous aide à maintenir nos actions pour un Bénin plus propre 🌍💚</p>

        <div class="row g-4">
          <div class="col-md-6">
            <h6 class="fw-bold text-primary"><i class="fas fa-mobile-alt me-2"></i> Mobile Money</h6>
            <ul class="list-group">
              <li class="list-group-item"><strong>MTN :</strong> +229 0153 69 46 46</li>
            </ul>
          </div>

          <div class="col-md-6">
            <h6 class="fw-bold text-primary"><i class="fas fa-university me-2"></i> Coordonnées bancaires</h6>
            <ul class="list-group">
              <li class="list-group-item"><strong>Banque :</strong></li>
              <li class="list-group-item"><strong>N°compte BSIC :</strong> 00300235931</li>
            </ul>
          </div>
        </div>

        <div class="mt-4 text-center">
          <p class="small text-muted">Merci de préciser en référence : <strong>"Don Bénin Villes Propres"</strong></p>
        </div>
      </div>
      <div class="modal-footer bg-light">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>

</body>
</html>