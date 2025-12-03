@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Admin Dashboard</h1>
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
                        <h6 class="mb-0">Leave Types</h6>
                        <h2 class="mb-0">{{ count(json_decode(file_get_contents(storage_path('app/leaves.json')), true)) }}</h2>
                    </div>
                    <i class="fas fa-calendar-day fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <a href="{{ route('admin.treatments') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-spa"></i><br>
                                Manage Treatments
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.customers') }}" class="btn btn-outline-success btn-block">
                                <i class="fas fa-users"></i><br>
                                Manage Customers
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.bookings') }}" class="btn btn-outline-info btn-block">
                                <i class="fas fa-calendar"></i><br>
                                Manage Bookings
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('admin.leaves') }}" class="btn btn-outline-warning btn-block">
                                <i class="fas fa-calendar-day"></i><br>
                                Manage Leaves
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Bookings</h5>
                </div>
                <div class="card-body">
                    @if($recentBookings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Customer</th>
                                        <th>Treatment</th>
                                        <th>Date & Time</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recentBookings as $booking)
                                        <tr>
                                            <td>{{ $booking->customer->name }}</td>
                                            <td>{{ $booking->treatment->name }}</td>
                                            <td>{{ $booking->booking_datetime->format('M d, Y H:i') }}</td>
                                            <td>
                                                <span class="badge bg-{{ $booking->status === 'completed' ? 'success' : ($booking->status === 'cancelled' ? 'danger' : 'warning') }}">
                                                    {{ ucfirst($booking->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">No recent bookings found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
