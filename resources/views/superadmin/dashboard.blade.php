@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">SuperAdmin Dashboard</h1>
        <span class="text-muted">Welcome back, {{ $user->name }}!</span>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Treatments</h6>
                        <h2 class="mb-0">{{ $totalTreatments }}</h2>
                    </div>
                    <i class="fas fa-spa fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Customers</h6>
                        <h2 class="mb-0">{{ $totalCustomers }}</h2>
                    </div>
                    <i class="fas fa-users fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Bookings</h6>
                        <h2 class="mb-0">{{ $totalBookings }}</h2>
                    </div>
                    <i class="fas fa-calendar fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="mb-0">Total Payments</h6>
                        <h2 class="mb-0">{{ $totalPayments }}</h2>
                    </div>
                    <i class="fas fa-credit-card fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Deleted Records Alert -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="alert alert-warning" role="alert">
                <h5 class="alert-heading">
                    <i class="fas fa-exclamation-triangle me-2"></i>System Recovery Required
                </h5>
                <p class="mb-0">
                    There are deleted records in the system that can be restored:
                </p>
                <hr>
                <div class="row">
                    <div class="col-md-3">
                        <strong>Treatments:</strong> {{ $deletedTreatments }} deleted
                    </div>
                    <div class="col-md-3">
                        <strong>Customers:</strong> {{ $deletedCustomers }} deleted
                    </div>
                    <div class="col-md-3">
                        <strong>Bookings:</strong> {{ $deletedBookings }} deleted
                    </div>
                    <div class="col-md-3">
                        <strong>Payments:</strong> {{ $deletedPayments }} deleted
                    </div>
                </div>
                <div class="mt-2">
                    <a href="{{ route('superadmin.restore') }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-undo me-2"></i>Go to System Restore
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- System Status -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">System Status</h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Database Connection
                            <span class="badge bg-success">Connected</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Soft Delete Status
                            <span class="badge bg-success">Active</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            User Authentication
                            <span class="badge bg-success">Active</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            Role-based Access
                            <span class="badge bg-success">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('superadmin.restore') }}" class="btn btn-warning">
                            <i class="fas fa-undo me-2"></i>System Restore
                        </a>
                        <button class="btn btn-info" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-database me-2"></i>Database Backup
                        </button>
                        <button class="btn btn-danger" onclick="alert('Feature coming soon!')">
                            <i class="fas fa-shield-alt me-2"></i>Security Audit
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
