@extends('admin.dashboard')

@section('content')
<div id="main-content" class="container mt-4">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-info text-white">
            <h4 class="mb-0">{{ $actualite->titre }}</h4>
        </div>
        <div class="card-body">
            @if($actualite->image)
                <img src="{{ asset('storage/'.$actualite->image) }}" alt="" class="img-fluid mb-3 rounded">
            @endif

            <p><strong>Catégorie :</strong> {{ $actualite->categorie }}</p>
            <p><strong>Date de publication :</strong> {{ $actualite->date_publication->format('d/m/Y') }}</p>
            <p><strong>Auteur :</strong> {{ $actualite->user->name ?? 'N/A' }}</p>

            <hr>
            <p>{{ $actualite->contenu }}</p>

            <div class="d-flex justify-content-end">
                <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary">Retour</a>
                <a href="{{ route('admin.actualites.edit', $actualite) }}" class="btn btn-warning ms-2">Modifier</a>
            </div>
        </div>
    </div>
</div>
@endsection
