@extends('partials.template')

@section('content')
    <style>
        /* Styles existants conservés */
        .page-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            padding: 180px 0 100px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        /* ... autres styles existants ... */

        /* Nouveaux styles pour la section Réalisations */
        .achievements-section {
            padding: 100px 0;
            background-color: #f9fbfe;
        }

        .achievement-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-top: 50px;
        }

        .achievement-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
            border: none;
        }

        .achievement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .achievement-media {
            height: 250px;
            overflow: hidden;
            position: relative;
        }

        .achievement-img {
            width: 100%;
            height: 100%;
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
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 15px rgba(46, 139, 87, 0.3);
        }

        .achievement-content {
            padding: 25px;
        }

        .achievement-date {
            color: var(--primary-color);
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }

        .achievement-date:before {
            content: "📅";
            margin-right: 8px;
        }

        .achievement-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #2d3748;
            line-height: 1.4;
        }

        .achievement-description {
            color: #4a5568;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .achievement-link {
            display: inline-flex;
            align-items: center;
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .achievement-link:hover {
            color: var(--secondary-color);
        }

        .achievement-link:after {
            content: "→";
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .achievement-link:hover:after {
            transform: translateX(3px);
        }

        /* Styles pour la pagination moderne */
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
        @media (max-width: 768px) {
            .achievement-grid {
                grid-template-columns: 1fr;
            }
            
            .achievement-media {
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
    </style>

    <!-- En-tête de page -->
    <header class="page-header">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="page-title">Nos Réalisations</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb justify-content-center">
                            <li class="breadcrumb-item"><a href="{{ route('website.index') }}" style='color:white; font-size: .95rem;'>Accueil</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Réalisations</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Section Réalisations -->
    <section class="achievements-section">
    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 text-center">
                <h2 class="section-title">Nos Actions Concrètes</h2>
                <p class="section-subtitle">Découvrez les projets et activités qui ont transformé nos villes</p>
            </div>
        </div>
        
        <div class="achievement-grid">
            @foreach($realisations as $realisation)
                <div class="achievement-card">
                    <div class="achievement-media">
                        @if($realisation->image)
                            <img src="{{ asset('storage/' . $realisation->image) }}" 
                                 alt="{{ $realisation->titre }}" class="achievement-img">
                        @else
                            <img src="assets/img/default.jpg" 
                                 alt="{{ $realisation->titre }}" class="achievement-img">
                        @endif
                        <span class="achievement-badge">{{ $realisation->type }}</span>
                    </div>
                    <div class="achievement-content">
                        <span class="achievement-date">
                            {{ \Carbon\Carbon::parse($realisation->date)->format('d M Y') }}
                        </span>
                        <h3 class="achievement-title">{{ $realisation->titre }}</h3>
                        <p class="achievement-description">{{ Str::limit($realisation->description, 150) }}</p>
                        <a href="{{ route('realisations.show', $realisation->id) }}" class="achievement-link">Voir les détails</a>                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination Laravel -->
       <div class="pagination-container">
    {{ $realisations->links() }}
</div>

    </div>
</section>


@endsection