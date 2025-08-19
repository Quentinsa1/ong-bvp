@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>List of Realisations</h3>
        <a href="{{ route('admin.realisations.create') }}" class="btn btn-primary">+ Add Realisation</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table id="realisationsTable" class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Title</th>
                <th>Type</th>
                <th>Date</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($realisations as $realisation)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $realisation->titre }}</td>
                <td>{{ $realisation->type }}</td>
                <td>{{ $realisation->date->format('d/m/Y') }}</td>
                <td>
                    @if($realisation->image)
                        <img src="{{ asset('storage/' . $realisation->image) }}" alt="Image" width="60" class="img-thumbnail">
                    @endif
                </td>
                <td>
                    <a href="{{ route('admin.realisations.show', $realisation->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('admin.realisations.edit', $realisation->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('admin.realisations.destroy', $realisation->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Are you sure you want to delete this realisation?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@section('scripts')
<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#realisationsTable').DataTable({
            "order": [[ 3, "desc" ]] // Order by date descending
        });
    });
</script>
@endsection
