@extends('layouts.app')

@section('title', 'Leave Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Leave Types</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.leaves.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus"></i> Add Leave Type
                        </a>
                        <a href="{{ route('admin.leaves.types') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-list"></i> View Types
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="row">
                        @foreach($leaves as $type => $leave)
                        <div class="col-md-6 col-lg-4">
                            <div class="card card-primary card-outline">
                                <div class="card-header">
                                    <h5 class="card-title">{{ ucwords(str_replace('_', ' ', $type)) }}</h5>
                                    <div class="card-tools">
                                        <a href="{{ route('admin.leaves.edit', $type) }}" class="btn btn-tool">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('admin.leaves.destroy', $type) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this leave type?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-tool">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <p><strong>Description:</strong> {{ $leave['description'] }}</p>
                                    <p><strong>Duration:</strong> {{ $leave['duration'] }}</p>
                                    <p><strong>Requirements:</strong> {{ $leave['requirements'] }}</p>
                                    <p><strong>Approval:</strong> {{ $leave['approval'] }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
