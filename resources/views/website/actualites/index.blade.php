@extends('partials.template')

@section('content')
    <style>
        /* Styles généraux */
        .news-page {
            background-color: #f9fbfe;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 180px 0 100px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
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
        }

        .page-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }

        .breadcrumb {
            background: rgba(255,255,255,0.15);
            border-radius: 50px;
            padding: 0.8rem 1.5rem;
            display: inline-flex;
            backdrop-filter: blur(5px);
        }

        /* Section Actualités */
        .news-section {
            padding: 100px 0;
        }

        .section-title {
            position: relative;
            padding-bottom: 1.2rem;
            margin-bottom: 1.8rem;
            font-weight: 800;
            font-size: 2.5rem;
            letter-spacing: -0.5px;
            text-align: center;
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
            margin: 0 auto 2rem;
            font-weight: 300;
            text-align: center;
        }

        /* Cartes d'actualités */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .news-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .news-media {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .news-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.8s ease;
        }

        .news-card:hover .news-img {
            transform: scale(1.05);
        }

        .news-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: var(--primary-color);
            color: white;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(46, 139, 87, 0.3);
        }

        .news-date {
            position: absolute;
            bottom: 20px;
            left: 20px;
            background: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .news-content {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .news-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #2d3748;
            line-height: 1.4;
        }

        .news-excerpt {
            color: #4a5568;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .news-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            margin-top: auto;
        }

        .news-link:hover {
            color: var(--secondary-color);
        }

        .news-link:after {
            content: "→";
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .news-link:hover:after {
            transform: translateX(3px);
        }

        /* Filtres et recherche */
        .news-filters {
            display: flex;
            justify-content: center;
            margin-bottom: 40px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filter-btn {
            padding: 10px 20px;
            border-radius: 30px;
            background: white;
            border: 1px solid #e2e8f0;
            color: #4a5568;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover, .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .search-box {
            max-width: 600px;
            margin: 0 auto 40px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 15px 25px;
            border-radius: 50px;
            border: 1px solid #e2e8f0;
            font-size: 1rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            padding-right: 60px;
        }

        .search-btn {
            position: absolute;
            right: 5px;
            top: 5px;
            background: var(--primary-color);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            background: var(--secondary-color);
        }

        /* Pagination */
        .pagination-container {
            margin-top: 60px;
            display: flex;
            justify-content: center;
        }

        .pagination {
            display: flex;
            list-style: none;
            padding: 0;
            border-radius: 50px;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            padding: 8px;
        }

        .page-item {
            margin: 0 5px;
        }

        .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            color: #4a5568;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .page-link:hover {
            background: rgba(46, 139, 87, 0.1);
            color: var(--primary-color);
        }

        .page-item.active .page-link {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-item.disabled .page-link {
            color: #cbd5e0;
            pointer-events: none;
        }

        .pagination-arrow {
            font-size: 1.2rem;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .page-header {
                padding: 150px 0 80px;
            }
            
            .page-title {
                font-size: 2.8rem;
            }
        }
        
        @media (max-width: 768px) {
            .page-title {
                font-size: 2.3rem;
            }
            
            .section-title {
                font-size: 2rem;
            }
            
            .news-grid {
                grid-template-columns: 1fr;
            }
            
            .news-media {
                height: 200px;
            }
            
            .pagination {
                padding: 5px;
            }
            
            .page-link {
                width: 40px;
                height: 40px;
                font-size: 0.9rem;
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
            
            .news-filters {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>

    <!-- En-tête de page -->
    <header class="page-header">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-title">Actualités</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('website.index') }}">Accueil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Actualités</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Section Actualités -->
    <section class="news-section">
        <div class="container">
            <h2 class="section-title">Nos Dernières Actualités</h2>
            <p class="section-subtitle">Restez informés sur nos actions et événements pour un Bénin plus propre</p>
            
            <!-- Barre de recherche -->
            <div class="search-box">
                <input type="text" class="search-input" placeholder="Rechercher une actualité...">
                <button class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </div>
            
            <!-- Filtres par catégorie -->
            <div class="news-filters">
                <button class="filter-btn active">Toutes</button>
                <button class="filter-btn">Événements</button>
                <button class="filter-btn">Nettoyages</button>
                <button class="filter-btn">Concours</button>
                <button class="filter-btn">Reconnaissances</button>
                <button class="filter-btn">Projets</button>
            </div>
            
            <!-- Grille d'actualités -->
          <!-- Grille d'actualités -->
<div class="news-grid">
    @forelse ($actualites as $actualite)
        <div class="news-card">
            <div class="news-media">
                <img src="{{ $actualite->image ? asset('storage/' . $actualite->image) : 'assets/img/default.jpg' }}" 
                     alt="{{ $actualite->titre }}" class="news-img">
                <span class="news-badge">{{ $actualite->categorie }}</span>
                <span class="news-date">{{ \Carbon\Carbon::parse($actualite->date_publication)->translatedFormat('F Y') }}</span>
            </div>
            <div class="news-content">
                <h3 class="news-title">{{ $actualite->titre }}</h3>
                <p class="news-excerpt">{{ Str::limit(strip_tags($actualite->contenu), 150) }}</p>
                <a href="{{ route('website.actualite.show', $actualite->id) }}" class="news-link">Lire la suite</a>
            </div>
        </div>
    @empty
        <p>Aucune actualité disponible pour le moment.</p>
    @endforelse
</div>

<!-- Pagination -->
<div class="pagination-container">
    {{ $actualites->links() }}
</div>

        </div>
    </section>
@endsection