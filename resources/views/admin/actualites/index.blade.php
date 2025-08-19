@extends('admin.dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Liste des actualités</h3>
        <a href="{{ route('admin.actualites.create') }}" class="btn btn-primary">+ Ajouter une actualité</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Date de publication</th>
                        <th>Auteur</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($actualites as $actu)
                        <tr>
                            <td>{{ $actu->id }}</td>
                            <td>{{ $actu->titre }}</td>
                            <td>{{ $actu->categorie }}</td>
                            <td>{{ $actu->date_publication->format('d/m/Y') }}</td>
                            <td>{{ $actu->user->name ?? 'N/A' }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.actualites.show', $actu) }}" class="btn btn-info btn-sm">Voir</a>
                                <a href="{{ route('admin.actualites.edit', $actu) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('admin.actualites.destroy', $actu) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ?')">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Aucune actualité trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-3">
                {{ $actualites->links() }}
            </div>
        </div>
    </div>
@endsection
