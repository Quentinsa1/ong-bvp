<nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('website.index') }}">
                <img src="assets/img/logo.jpg" alt="Bénin Villes Propres" height="100" width="100">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('website.index') }}">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.about') }}">À propos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.index') }}#achievements">Réalisations</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.index') }}#projects">Projets</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.index') }}#team">Équipe</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.index') }}#news">Actualités</a>
                    </li>
                     <li class="nav-item">
                        <a class="nav-link" href="{{ route('website.acp')}}">Afrique Continent Propre</a>
                    </li>
                    <li class="nav-item ms-lg-2">
                        <a class="btn btn-primary" href="#" data-bs-toggle="modal" data-bs-target="#donModal">Faire Un Don</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
