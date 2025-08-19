@extends('partials.template')

@section('content')
<style>
    .realisation-header {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        padding: 180px 0 100px;
        color: white;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .realisation-content {
        padding: 80px 0;
        background-color: #f9fbfe;
    }

    .realisation-image {
        border-radius: 15px;
        box-shadow: var(--shadow-lg);
        margin-bottom: 30px;
        width: 100%;
        height: 500px;
        object-fit: cover;
    }

    .realisation-meta {
        display: flex;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .meta-item {
        display: flex;
        align-items: center;
        background: rgba(46, 139, 87, 0.1);
        padding: 10px 20px;
        border-radius: 50px;
        color: var(--primary-color);
        font-weight: 600;
    }

    .meta-item i {
        margin-right: 8px;
        font-size: 1.1rem;
    }

    .realisation-body {
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: var(--shadow-sm);
        margin-bottom: 50px;
    }

    .related-section {
        padding: 60px 0;
        background: white;
    }

    .related-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
        height: 100%;
    }

    .related-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-md);
    }

    .related-image {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }

    .related-content {
        padding: 20px;
    }

    @media (max-width: 768px) {
        .realisation-header {
            padding: 150px 0 80px;
        }
        
        .realisation-image {
            height: 300px;
        }
        
        .realisation-body {
            padding: 25px;
        }
        
        .meta-item {
            margin-bottom: 10px;
        }
    }
</style>

<!-- En-tête -->
<header class="realisation-header">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <h1 class="page-title">{{ $realisation->titre }}</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="{{ route('website.index') }}" style='color:white;'>Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('website.realisations') }}" style='color:white;'>Réalisations</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($realisation->titre, 30) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</header>

<!-- Contenu principal -->
<section class="realisation-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                @if($realisation->image)
                    <img src="{{ asset('storage/' . $realisation->image) }}" 
                         alt="{{ $realisation->titre }}" class="realisation-image">
                @else
                    <img src="{{ asset('assets/img/default.jpg') }}" 
                         alt="{{ $realisation->titre }}" class="realisation-image">
                @endif

                <div class="realisation-meta">
                    <div class="meta-item">
                        <i class="fas fa-calendar-alt"></i>
                        {{ \Carbon\Carbon::parse($realisation->date)->format('d M Y') }}
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        {{ $realisation->type }}
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-map-marker-alt"></i>
                        {{ $realisation->lieu ?? 'Bénin' }}
                    </div>
                </div>

                <div class="realisation-body">
                    <h2 class="mb-4">À propos de cette réalisation</h2>
                    <div class="content">
                        {!! nl2br(e($realisation->description)) !!}
                    </div>
                </div>
            </div>
        </div>

        <!-- Réalisations connexes -->
        @if($relatedRealisations->count() > 0)
        <div class="related-section">
            <div class="container">
                <div class="row justify-content-center mb-5">
                    <div class="col-lg-8 text-center">
                        <h2 class="section-title">Autres Réalisations</h2>
                        <p class="section-subtitle">Découvrez nos autres projets et activités</p>
                    </div>
                </div>

                <div class="row">
                    @foreach($relatedRealisations as $related)
                    <div class="col-md-4 mb-4">
                        <div class="related-card">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" 
                                     alt="{{ $related->titre }}" class="related-image">
                            @else
                                <img src="{{ asset('assets/img/default.jpg') }}" 
                                     alt="{{ $related->titre }}" class="related-image">
                            @endif
                            <div class="related-content">
                                <h5>{{ Str::limit($related->titre, 50) }}</h5>
                                <p class="text-muted small">
                                    {{ \Carbon\Carbon::parse($related->date)->format('d M Y') }}
                                </p>
                                <a href="{{ route('realisations.show', $related->id) }}" 
                                   class="btn btn-sm btn-outline-primary">Voir plus</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection