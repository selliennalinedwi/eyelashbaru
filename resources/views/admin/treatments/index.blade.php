@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Treatments Management</h1>
        <a href="{{ route('admin.treatments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add New Treatment
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($treatments as $treatment)
                            <tr>
                                <td>{{ $treatment->name }}</td>
                                <td>{{ Str::limit($treatment->description, 50) }}</td>
                                <td>Rp {{ number_format($treatment->price, 0, ',', '.') }}</td>
                                <td>{{ $treatment->duration_minutes }} minutes</td>
                                <td>
                                    <span class="badge bg-{{ $treatment->is_active ? 'success' : 'danger' }}">
                                        {{ $treatment->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.treatments.edit', $treatment) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.treatments.destroy', $treatment) }}" class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this treatment?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No treatments found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
