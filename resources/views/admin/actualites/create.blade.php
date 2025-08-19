@extends('admin.dashboard')

@section('content')
    <div class="card shadow-lg rounded-3">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Ajouter une Actualité</h4>
        </div>
        <div class="card-body">
            <!-- Formulaire -->
            <form action="{{ route('admin.actualites.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Titre -->
                <div class="mb-3">
                    <label for="titre" class="form-label">Titre</label>
                    <input type="text" name="titre" id="titre" class="form-control" placeholder="Enter news title" required>
                </div>

                <!-- Contenu -->
                <div class="mb-3">
                    <label for="contenu" class="form-label">Description</label>
                    <textarea name="contenu" id="contenu" rows="5" class="form-control" placeholder="Write the content here..." required></textarea>
                </div>

                <!-- Image -->
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                </div>

                <!-- Catégorie -->
                <div class="mb-3">
                    <label for="categorie" class="form-label">Catégories</label>
                    <input type="text" name="categorie" id="categorie" class="form-control" placeholder="Enter category" required>
                </div>

                <!-- Date -->
                <div class="mb-3">
                    <label for="date_publication" class="form-label">Date de Publication</label>
                    <input type="date" name="date_publication" id="date_publication" class="form-control" required>
                </div>

                <!-- Boutons -->
                <div class="d-flex justify-content-end">
                    <a href="{{ route('admin.actualites.index') }}" class="btn btn-secondary me-2">Cancel</a>
                    <button type="submit" class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection
