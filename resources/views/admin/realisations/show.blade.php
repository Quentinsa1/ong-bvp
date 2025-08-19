@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Realisation Details</h3>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $realisation->titre }}</h5>
            <p class="card-text"><strong>Description:</strong> {{ $realisation->description }}</p>
            <p class="card-text"><strong>Type:</strong> {{ $realisation->type }}</p>
            <p class="card-text"><strong>Date:</strong> {{ $realisation->date->format('d/m/Y') }}</p>
            <p class="card-text"><strong>Added by:</strong> {{ $realisation->user->name }}</p>

            @if($realisation->image)
                <img src="{{ asset('storage/' . $realisation->image) }}" alt="Realisation Image" class="img-fluid mt-3" style="max-height:300px;">
            @endif
        </div>
        <div class="card-footer">
            <a href="{{ route('admin.realisations.edit', $realisation->id) }}" class="btn btn-warning">Edit</a>
            <form action="{{ route('admin.realisations.destroy', $realisation->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this realisation?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
            <a href="{{ route('admin.realisations.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
