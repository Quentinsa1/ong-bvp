<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afrique Continent Propre | Une Afrique propre, des vies sauvées</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Variables CSS améliorées */
        :root {
            --primary-color: #2E8B57; /* Vert principal */
            --primary-dark: #1F6B3D;
            --primary-light: #3CB371;
            --secondary-color: #4682B4; /* Bleu secondaire */
            --secondary-dark: #2A4E6E;
            --secondary-light: #5F9EA0;
            --white: #FFFFFF;
            --light: #F8F9FA;
            --dark: #212529;
            --gray: #6C757D;
            --gray-light: #E9ECEF;
            --gold: #D4AF37;
            --silver: #C0C0C0;
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            --shadow-sm: 0 4px 6px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 10px 20px rgba(0, 0, 0, 0.08);
            --shadow-lg: 0 15px 30px rgba(0, 0, 0, 0.12);
            --border-radius: 10px;
        }

        /* Base Styles améliorés */
        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--dark);
            line-height: 1.7;
            overflow-x: hidden;
            background-color: #fafafa;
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

        .btn {
            font-weight: 600;
            padding: 0.8rem 2rem;
            border-radius: 50px;
            transition: var(--transition);
            letter-spacing: 0.5px;
            border: none;
            font-size: 1rem;
            box-shadow: var(--shadow-sm);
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

        /* Navigation améliorée */
        .navbar {
            background-color: white;
            padding: 20px 0;
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px rgba(235, 231, 231, 0.05);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background: #FFFFFF !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 5px 20px rgba(250, 251, 248, 0.08);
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

        /* Hero Section améliorée */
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
        }

        .hero-section .btn {
            font-size: 1.1rem;
            padding: 0.9rem 2.5rem;
            margin: 0 12px 20px;
            border-radius: 50px;
            font-weight: 600;
            box-shadow: var(--shadow-md);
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

        /* Stats Section améliorée */
        .stat-item {
            background-color: var(--white);
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            padding: 35px 25px;
            text-align: center;
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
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
        }

        .about-card:hover {
            box-shadow: var(--shadow-md);
        }

        .about-img {
            height: 100%;
            object-fit: cover;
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
        }

        .mission-item:hover .mission-icon {
            background: var(--primary-color);
            color: white;
            transform: translateY(-5px);
        }

        /* Achievements Section améliorée */
        .achievement-card {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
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
        }

        .achievement-content {
            padding: 30px;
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
        }

        .project-card:hover .project-icon {
            background: var(--primary-color);
            color: white;
            transform: translateY(-10px);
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
        }

        .partner-logo {
            height: 90px;
            margin: 25px;
            opacity: 0.7;
            transition: var(--transition);
            filter: grayscale(100%);
            padding: 15px;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow-sm);
        }

        .partner-logo:hover {
            opacity: 1;
            transform: translateY(-10px);
            filter: grayscale(0%);
            box-shadow: var(--shadow-md);
        }

        /* News Section améliorée */
        .news-card {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
            transition: var(--transition);
            height: 100%;
            border: 1px solid rgba(0,0,0,0.03);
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
        }

        .news-content {
            padding: 30px;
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
        }

        .cta-content {
            padding: 70px;
        }

        .contact-info {
            background: rgba(255, 255, 255, 0.12);
            padding: 40px;
            border-radius: var(--border-radius);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255,255,255,0.1);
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
        
        /* Styles spécifiques pour Afrique Continent Propre */
        .africa-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                        url('assets/img/acphero.jpg') center/cover;
            height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            position: relative;
        }
        
        .africa-hero h1 {
            font-size: 4rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }
        
        .africa-hero p {
            font-size: 1.5rem;
            max-width: 800px;
            margin: 0 auto 2rem;
        }
        
        .africa-map {
            position: relative;
            height: 500px;
            background: url('https://images.unsplash.com/photo-1506012787146-f92b2d7d6d96?q=80&w=2069') center/cover;
        }
        
        .africa-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(46, 139, 87, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            padding: 2rem;
            text-align: center;
        }
        
        .africa-overlay h2 {
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
        }
        
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background-color: var(--primary-color);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }
        
        .timeline-item:nth-child(odd) {
            left: 0;
        }
        
        .timeline-item:nth-child(even) {
            left: 50%;
        }
        
        .timeline-content {
            padding: 20px 30px;
            background-color: white;
            position: relative;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow-sm);
        }
        
        .timeline-content h4 {
            color: var(--primary-color);
            margin-bottom: 10px;
        }
        
        .timeline-content::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            right: -10px;
            background-color: white;
            top: calc(50% - 10px);
            transform: rotate(45deg);
            z-index: -1;
        }
        
        .timeline-item:nth-child(even) .timeline-content::after {
            left: -10px;
            right: auto;
        }
        
        .country-flag {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
            border: 2px solid var(--primary-light);
        }
        
        .africa-stats {
            background: var(--primary-color);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .africa-stats .stat-number {
            color: white;
            background: none;
            -webkit-text-fill-color: white;
        }
        
        .africa-stats .stat-label {
            color: rgba(255, 255, 255, 0.9);
        }
        
        .country-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px;
            background: rgba(46, 139, 87, 0.1);
            border-radius: var(--border-radius);
            transition: var(--transition);
        }
        
        .country-item:hover {
            transform: translateY(-5px);
            background: rgba(46, 139, 87, 0.2);
        }
        
        .country-name {
            font-weight: 600;
            font-size: 1.1rem;
            color: var(--primary-dark);
        }
    </style>
</head>
<body>
    <!-- Navigation améliorée -->
    @include('partials.navbar')

    <!-- Hero Section pour Afrique Continent Propre -->
    <section class="africa-hero">
        <div class="container">
            <h1>Afrique Continent Propre</h1>
            <p>Une Afrique propre, des vies sauvées</p>
            <div class="d-flex flex-wrap justify-content-center hero-buttons">
                <a href="#mission" class="btn btn-primary btn-lg">Découvrir notre mission</a>
                <a href="#contact" class="btn btn-outline-light btn-lg">Nous soutenir</a>
            </div>
        </div>
    </section>

    <!-- Section Présentation -->
    <section class="py-5 section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="section-header mb-5">
                        <h2 class="section-title fade-in">Qui sommes-nous ?</h2>
                    </div>
                    <p class="fade-in">L'ONG Afrique Continent Propre (ACP) œuvre pour l'assainissement et la propreté des villes dans plusieurs pays africains en poursuivant divers objectifs :</p>
                    <ul class="fade-in">
                        <li>Assainir et maintenir la propreté dans les différentes villes des pays africains</li>
                        <li>Former une génération de citoyens soucieux de préserver leur environnement</li>
                        <li>Responsabiliser la population concernée à l'amélioration de son environnement</li>
                        <li>Contribuer aux œuvres d'assainissement initiés par les gouvernements africains</li>
                    </ul>
                </div>
                <div class="col-lg-6 fade-in">
                    <div class="africa-map">
                        <div class="africa-overlay">
                            <div>
                                <h2>Notre vision panafricaine</h2>
                                <p>Nous œuvrons pour un continent africain où chaque ville est propre, saine et durable, grâce à l'engagement citoyen et des solutions innovantes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Missions -->
    <section id="mission" class="py-5 bg-light section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Nos Missions</h2>
                <p class="section-subtitle fade-in">Engagés pour un environnement urbain durable</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-road"></i>
                        </div>
                        <h4>Définir les voies et moyens</h4>
                        <p>Pour assainir le cadre de vie des populations africaines.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Élaborer des projets innovants</h4>
                        <p>Dans le domaine de l'assainissement et de la propreté urbaine.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Sensibiliser et éduquer</h4>
                        <p>Les populations dans la gestion et l'assainissement durable.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Équipe Panafricaine -->
    <section class="py-5 section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Notre Équipe Panafricaine</h2>
                <p class="section-subtitle fade-in">Les leaders engagés pour une Afrique propre</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 fade-in">
                    <div class="team-card">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="assets/img/president_acp" alt="Yves Zogbo" class="team-img w-100" style="height: 100%; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <div class="team-content">
                                    <h5 class="mb-1">Yves Zogbo</h5>
                                    <div class="team-position">Président</div>
                                    <p class="mt-3">Spécialiste en stratégie de communication, président du Conseil économique, Social et Environnemental du Haut-Sassandra, et porte-flambeau de la Fondation Sounidité Karan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 fade-in">
                    <div class="team-card">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="assets/img/president.jpeg" alt="Alain Adjibade" class="team-img w-100" style="height: 100%; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <div class="team-content">
                                    <h5 class="mb-1">Alain Adjibade</h5>
                                    <div class="team-position">Vice-Président</div>
                                    <p class="mt-3">Président d'Acajou Group International et de l'ONG Bénin Villas Propres. Il a initié des projets comme le concours "Cotonou Ville Propre".</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 fade-in">
                    <div class="team-card">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="https://images.unsplash.com/photo-1580489944761-15a19d654956?q=80&w=1961" alt="Neme Sonia Gnassingbe" class="team-img w-100" style="height: 100%; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <div class="team-content">
                                    <h5 class="mb-1">Neme Sonia Gnassingbe</h5>
                                    <div class="team-position">2ème Vice-Présidente</div>
                                    <p class="mt-3">Militante environnementale, présidente de l'ONG Togo Environnement Propre et ministrice de la Brigade de Veille Environnementale (BVE).</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 fade-in">
                    <div class="team-card">
                        <div class="row g-0">
                            <div class="col-md-5">
                                <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=1976" alt="Adrienne Soundélé" class="team-img w-100" style="height: 100%; object-fit: cover;">
                            </div>
                            <div class="col-md-7">
                                <div class="team-content">
                                    <h5 class="mb-1">Adrienne Soundélé</h5>
                                    <div class="team-position">Secrétaire Générale</div>
                                    <p class="mt-3">Militante ivoirienne engagée dans le reboisement et la conservation de la biodiversité, à travers sa fondation Soundélé Karan.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Réalisations & Distinctions -->
   <section class="py-5 bg-light section">
    <div class="container">
        <div class="section-header text-center mb-5">
            <h2 class="section-title fade-in">Réalisations & Distinctions</h2>
            <p class="section-subtitle fade-in">Nos actions et reconnaissances à travers l'Afrique</p>
        </div>
        
        <div class="timeline">

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Porte-flambeau de la protection des forêts</h4>
                    <p>Yves Junior ZOGBO au sein de la Fondation SOUNDELE, Juillet 2013</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>1er Prix d'excellence de la Nation</h4>
                    <p>Dans le domaine du reboisement en Côte-d'Ivoire, 2015</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Activités d’agroforesterie, reboisement et éducation</h4>
                    <p>Multiples actions de terrain en faveur de l’environnement</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Partenariat pour la préservation de la faune et de la flore</h4>
                    <p>Fondation SOUNDELE Konan & Roots Wild Foundation, Côte d’Ivoire, 15 Octobre 2024</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Distinction internationale à Bogota</h4>
                    <p>Fondation SOUNDELE Konan honorée à Bogota (Colombie), Novembre 2022</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Prix Africain du Mérite et de l’Excellence</h4>
                    <p>Décerné lors du PADEV à Kigali, Septembre 2021</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Sensibilisation environnementale au Togo</h4>
                    <p>Thématiques liées à la salubrité publique et la protection de l’environnement, Décembre 2022</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Certificat de reconnaissance</h4>
                    <p>Impact social de l’ONG Bénin Ville Propre sur la communauté béninoise, décerné par le CISA, 29 Mars 2025</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Trophée d’Honneur</h4>
                    <p>Engagement pour l’assainissement urbain et un cadre de vie sain, Abidjan, 15 Février 2025</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Projet forêt urbaine</h4>
                    <p>Classé 2ème meilleur projet par le Ministère du Cadre de Vie et des Transports, 12 Octobre 2024</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Concours "Cotonou Ville Propre"</h4>
                    <p>Organisation du concours du 24 Août au 21 Septembre 2024</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Activité de salubrité et mise en terre</h4>
                    <p>EPP HLAZOUNTO avec Wendie Renard, Juin 2024</p>
                </div>
            </div>

            <div class="timeline-item">
                <div class="timeline-content fade-in">
                    <h4>Don de dispositifs de lavage de main</h4>
                    <p>60 dispositifs offerts avec le Maire de Ouidah, 11 Juillet 2020</p>
                </div>
            </div>

        </div>
    </div>
</section>


    <!-- Projets en perspectives -->
    <section class="py-5 section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Projets en Perspectives</h2>
                <p class="section-subtitle fade-in">Nos ambitions pour une Afrique plus propre</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-globe-africa"></i>
                        </div>
                        <h4>Élargissement du Projet Ville Propre</h4>
                        <p>Dans d'autres pays africains pour une mobilisation continentale.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <h4>Projet "Balaké Ville Propre"</h4>
                        <p>Nouveau projet de propreté urbaine en Côte d'Ivoire.</p>
                    </div>
                </div>
                
                <div class="col-md-4 fade-in">
                    <div class="project-card">
                        <div class="project-icon">
                            <i class="fas fa-tree"></i>
                        </div>
                        <h4>Forêts urbaines</h4>
                        <p>Installation dans plusieurs pays africains pour améliorer la qualité de l'air.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pays impliqués -->
    <section class="py-5 bg-light section">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-title fade-in">Pays Impliqués</h2>
                <p class="section-subtitle fade-in">Notre action s'étend à travers tout le continent</p>
            </div>
            <div class="row">
                <div class="col-md-6 fade-in">
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/ci.png" alt="Côte d'Ivoire" class="country-flag">
                        <div>
                            <div class="country-name">Côte d'Ivoire</div>
                            <p>Projets de reboisement et de propreté urbaine</p>
                        </div>
                    </div>
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/bj.png" alt="Bénin" class="country-flag">
                        <div>
                            <div class="country-name">Bénin</div>
                            <p>Concours "Cotonou Ville Propre" et initiatives d'assainissement</p>
                        </div>
                    </div>
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/tg.png" alt="Togo" class="country-flag">
                        <div>
                            <div class="country-name">Togo</div>
                            <p>Sensibilisation contre les plastiques non biodégradables</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 fade-in">
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/sn.png" alt="Sénégal" class="country-flag">
                        <div>
                            <div class="country-name">Sénégal</div>
                            <p>Programmes de gestion des déchets et assainissement</p>
                        </div>
                    </div>
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/ga.png" alt="Gabon" class="country-flag">
                        <div>
                            <div class="country-name">Gabon</div>
                            <p>Conservation de la biodiversité et éducation environnementale</p>
                        </div>
                    </div>
                    <div class="country-item">
                        <img src="https://flagcdn.com/w40/rw.png" alt="Rwanda" class="country-flag">
                        <div>
                            <div class="country-name">Rwanda</div>
                            <p>Modèle de propreté urbaine et gestion des déchets</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section id="contact" class="py-5 section">
        <div class="container">
            <div class="cta-section">
                <div class="row g-0">
                    <div class="col-lg-8 cta-content">
                        <h2 class="mb-4">Rejoignez notre mouvement panafricain</h2>
                        <p class="mb-5">Ensemble, construisons un avenir plus propre et plus durable pour notre continent. Votre soutien fait la différence.</p>
                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <i class="fas fa-phone-alt fa-2x"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0">Téléphone</h5>
                                        <p class="mb-0">+225 0584167777</p>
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
                                        <p class="mb-0">africontinentpropre@gmail.com</p>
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

    <!-- Footer amélioré -->
    <footer class="footer">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4">
                    <img src="assets/img/logo.jpg" alt="Afrique Continent Propre" class="mb-4" height="100px" width="150px">
                    <p class="mb-4" style="color: white;">Afrique Continent Propre (ACP) est une ONG panafricaine engagée dans la promotion de la propreté urbaine et de l'assainissement à travers tout le continent.</p>
                    <div>
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-4">
                    <h5 class="footer-title">Navigation</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a href="index.html" class="nav-link">Accueil</a></li>
                        <li class="nav-item"><a href="#mission" class="nav-link">Notre mission</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Réalisations</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Projets</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Équipe</a></li>
                        <li class="nav-item"><a href="#contact" class="nav-link">Contact</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5 class="footer-title">Liens utiles</h5>
                    <ul class="nav flex-column">
                        <li class="nav-item"><a href="#" class="nav-link">Devenir bénévole</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Faire un don</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Devenir partenaire</a></li>
                        <li class="nav-item"><a href="#" class="nav-link">Politique de confidentialité</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-4">
                    <h5 class="footer-title">Contact</h5>
                    <ul class="nav flex-column footer-contact">
                        <li class="mb-3"><i class="fas fa-map-marker-alt me-2"></i> Siège social: Abidjan, Côte d'Ivoire</li>
                        <li class="mb-3"><i class="fas fa-phone-alt me-2"></i> +225 0584167777</li>
                        <li class="mb-3"><i class="fas fa-envelope me-2"></i> africontinentpropre@gmail.com</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-5 border-light">
            
            <div class="text-center py-4">
                <p class="mb-0">&copy; 2025 Afrique Continent Propre. Tous droits réservés. <span class="d-block d-md-inline mt-2 mt-md-0">"Une Afrique propre, des vies sauvées"</span></p>
            </div>
        </div>
    </footer>

    <!-- Back to top button amélioré -->
    <a href="#" class="back-to-top">
        <i class="fas fa-arrow-up"></i>
    </a>

    <!-- WhatsApp button amélioré -->
    <a href="https://wa.me/2250584167777" class="whatsapp-btn" target="_blank">
        <i class="fab fa-whatsapp"></i>
    </a>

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
    </script>
</body>
</html>