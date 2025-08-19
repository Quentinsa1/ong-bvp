@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">Edit Realisation</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Oops!</strong> Something went wrong.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.realisations.update', $realisation->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="titre" class="form-control" value="{{ old('titre', $realisation->titre) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" rows="4" class="form-control" required>{{ old('description', $realisation->description) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if($realisation->image)
                <img src="{{ asset('storage/' . $realisation->image) }}" alt="Current Image" class="img-thumbnail mt-2" width="150">
            @endif
        </div>

        <div class="mb-3">
            <label class="form-label">Type</label>
            <input type="text" name="type" class="form-control" value="{{ old('type', $realisation->type) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $realisation->date->format('Y-m-d')) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.realisations.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
