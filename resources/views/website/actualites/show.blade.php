@extends('partials.template')

@section('content')

<style>
    /* Style général */
    .news-detail-page {
        background-color: #f9fbfe;
        padding-bottom: 80px;
    }
    
    /* En-tête */
    .news-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        padding: 140px 0 80px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
        margin-bottom: 60px;
    }
    
    .news-header::before {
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
    
    .news-title {
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 1.5rem;
        text-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    
    .news-meta {
        display: flex;
        justify-content: center;
        gap: 30px;
        font-size: 1.1rem;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    
    .news-meta-item {
        background: rgba(255,255,255,0.15);
        border-radius: 30px;
        padding: 8px 20px;
        display: inline-flex;
        align-items: center;
        backdrop-filter: blur(5px);
    }
    
    .news-meta-icon {
        margin-right: 8px;
        font-size: 1.1rem;
    }
    
    .breadcrumb {
        background: rgba(255,255,255,0.15);
        border-radius: 50px;
        padding: 0.8rem 1.5rem;
        display: inline-flex;
        backdrop-filter: blur(5px);
    }
    
    /* Contenu principal */
    .news-container {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
        padding: 0;
    }
    
    .news-image {
        width: 100%;
        height: 500px;
        object-fit: cover;
        display: block;
    }
    
    .news-content {
        padding: 50px;
    }
    
    .news-content p {
        font-size: 1.1rem;
        line-height: 1.8;
        color: #4a5568;
        margin-bottom: 25px;
    }
    
    .news-content p:last-child {
        margin-bottom: 0;
    }
    
    /* Bouton de retour */
    .back-btn-container {
        text-align: center;
        margin-top: 50px;
    }
    
    .back-btn {
        display: inline-flex;
        align-items: center;
        background: var(--primary-color);
        color: white;
        padding: 14px 35px;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 5px 15px rgba(46, 139, 87, 0.3);
        border: none;
        font-size: 1.1rem;
    }
    
    .back-btn:hover {
        background: var(--secondary-color);
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(46, 139, 87, 0.4);
    }
    
    .back-btn i {
        margin-right: 10px;
        transition: transform 0.3s ease;
    }
    
    .back-btn:hover i {
        transform: translateX(-5px);
    }
    
    /* Responsive */
    @media (max-width: 992px) {
        .news-header {
            padding: 120px 0 60px;
        }
        
        .news-title {
            font-size: 2.4rem;
        }
        
        .news-image {
            height: 400px;
        }
    }
    
    @media (max-width: 768px) {
        .news-title {
            font-size: 2rem;
        }
        
        .news-content {
            padding: 35px;
        }
        
        .news-image {
            height: 350px;
        }
    }
    
    @media (max-width: 576px) {
        .news-header {
            padding: 100px 0 40px;
        }
        
        .news-title {
            font-size: 1.8rem;
        }
        
        .news-meta {
            flex-direction: column;
            align-items: center;
            gap: 15px;
        }
        
        .news-content {
            padding: 25px;
        }
        
        .news-image {
            height: 250px;
        }
        
        .back-btn {
            padding: 12px 25px;
            font-size: 1rem;
        }
    }
</style>
<div class="news-detail-page">
    <!-- En-tête -->
    <header class="news-header">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <h1 class="news-title">{{ $actualite->titre }}</h1>
                    
                    <div class="news-meta">
                        <div class="news-meta-item">
                            <i class="fas fa-calendar-alt news-meta-icon"></i>
                            Publié le : {{ \Carbon\Carbon::parse($actualite->date_publication)->translatedFormat('d F Y') }}
                        </div>
                        <div class="news-meta-item">
                            <i class="fas fa-tag news-meta-icon"></i>
                            Catégorie : {{ $actualite->categorie }}
                        </div>
                    </div>
                    
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('website.index') }}">Accueil</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('website.actualites') }}">Actualités</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($actualite->titre, 30) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenu principal -->
    <div class="container">
        <div class="news-container">
            @if($actualite->image)
                <img src="{{ asset('storage/' . $actualite->image) }}" alt="{{ $actualite->titre }}" class="news-image">
            @endif
            
            <div class="news-content">
                {!! nl2br(e($actualite->contenu)) !!}
            </div>
        </div>
        
        <!-- Bouton de retour -->
        <div class="back-btn-container">
            <a href="{{ route('website.actualites') }}" class="back-btn">
                <i class="fas fa-arrow-left"></i> Retour aux actualités
            </a>
        </div>
    </div>
</div>
@endsection