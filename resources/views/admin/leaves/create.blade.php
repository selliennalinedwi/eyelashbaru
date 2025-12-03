@extends('layouts.app')

@section('title', 'Create Leave Type')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Create Leave Type</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Leaves
                        </a>
                    </div>
                </div>
                <form action="{{ route('admin.leaves.store') }}" method="POST">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="type">Leave Type</label>
                            <input type="text" class="form-control" id="type" name="type" placeholder="e.g., annual_leave" required>
                            <small class="form-text text-muted">Use underscores for spaces (e.g., annual_leave)</small>
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Describe the leave type" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="duration">Duration</label>
                            <input type="text" class="form-control" id="duration" name="duration" placeholder="e.g., Up to 30 days per year" required>
                        </div>

                        <div class="form-group">
                            <label for="requirements">Requirements</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="3" placeholder="List the requirements" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="approval">Approval Process</label>
                            <textarea class="form-control" id="approval" name="approval" rows="3" placeholder="Describe the approval process" required></textarea>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Create Leave Type</button>
                        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
