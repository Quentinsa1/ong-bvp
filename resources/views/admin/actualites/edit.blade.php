@extends('admin.dashboard')

@section('content')
<div id="main-content" class="container mt-4">
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-warning text-white">
            <h4 class="mb-0">Modifier l’actualité</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.actualites.update', $actualite) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <!-- Titre -->
                <div class="mb-3">
                    <label class="form-label">Titre</label>
                    <input type="text" name="titre" class="form-control" value="{{ old('titre', $actualite->titre) }}" required>
                </div>

                <!-- Contenu -->
                <div class="mb-3">
                    <label class="form-label">Contenu</label>
                    <textarea name="contenu" class="form-control" rows="5" required>{{ old('contenu', $actualite->contenu) }}</textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label class="form-label">Image</label><br>
                    @if($actualite->image)
                        <img src="{{ asset('storage/'.$actualite->image) }}" alt="" class="img-thumbnail mb-2" width="120">
                    @endif
                    <input type="file" name="image" class="form-control">
                </div>

                <!-- Catégorie -->
                <div class="mb-3">
                    <label class="form-label">Catégorie</label>
                    <input type="text" name="categorie" class="form-control" value="{{ old('categorie', $actualite->categorie) }}" required>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label class="form-label">Date de publication</label>
                    <input type="date" name="date_publication" class="form-control" value="{{ old('date_publication', $actualite->date_publication->format('Y-m-d')) }}" required>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary me-2">Annuler</a>
                    <button type="submit" class="btn btn-success">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
