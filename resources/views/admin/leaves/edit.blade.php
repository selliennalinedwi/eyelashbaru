@extends('layouts.app')

@section('title', 'Edit Leave Type')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit Leave Type: {{ ucwords(str_replace('_', ' ', $type)) }}</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Leaves
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin.leaves.update', $type) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required>{{ $leave['description'] }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="duration">Duration</label>
                            <input type="text" class="form-control" id="duration" name="duration" value="{{ $leave['duration'] }}" required>
                        </div>

                        <div class="form-group">
                            <label for="requirements">Requirements</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="3" required>{{ $leave['requirements'] }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="approval">Approval Process</label>
                            <textarea class="form-control" id="approval" name="approval" rows="3" required>{{ $leave['approval'] }}</textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Update Leave Type</button>
                        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
