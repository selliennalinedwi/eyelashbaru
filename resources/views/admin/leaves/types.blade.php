@extends('layouts.app')

@section('title', 'Leave Types Overview')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Leave Types Overview</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.leaves') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Leaves
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        @foreach($leaves as $type => $leave)
                        <div class="col-md-6">
                            <div class="card card-info">
                                <div class="card-header">
                                    <h4 class="card-title">{{ ucwords(str_replace('_', ' ', $type)) }}</h4>
                                </div>
                                <div class="card-body">
                                    <dl class="row">
                                        <dt class="col-sm-4">Description:</dt>
                                        <dd class="col-sm-8">{{ $leave['description'] }}</dd>

                                        <dt class="col-sm-4">Duration:</dt>
                                        <dd class="col-sm-8">{{ $leave['duration'] }}</dd>

                                        <dt class="col-sm-4">Requirements:</dt>
                                        <dd class="col-sm-8">{{ $leave['requirements'] }}</dd>

                                        <dt class="col-sm-4">Approval:</dt>
                                        <dd class="col-sm-8">{{ $leave['approval'] }}</dd>
                                    </dl>
                                </div>
                                <div class="card-footer">
                                    <a href="{{ route('admin.leaves.edit', $type) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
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
