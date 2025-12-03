@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Financial Reports</h1>
        <a href="{{ route('owner.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Generate Financial Report</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('owner.reports.financial') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="{{ request('start_date', now()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="{{ request('end_date', now()->endOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-chart-bar me-2"></i>Generate Report
                                </button>
                                <a href="{{ route('owner.reports.export', request()->query()) }}" class="btn btn-success">
                                    <i class="fas fa-download me-2"></i>Export CSV
                                </a>
                            </div>
                        </div>
                    </form>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Quick Stats</h5>
                                    <p class="card-text">Total Revenue: <strong>Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</strong></p>
                                    <p class="card-text">Total Transactions: <strong>{{ $totalTransactions ?? 0 }}</strong></p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <h5 class="card-title">Revenue by Treatment</h5>
                                    @if(isset($revenueByTreatment) && $revenueByTreatment->count() > 0)
                                        @foreach($revenueByTreatment->take(3) as $treatment => $data)
                                            <p class="card-text">{{ $treatment }}: Rp {{ number_format($data['revenue'], 0, ',', '.') }} ({{ $data['count'] }} bookings)</p>
                                        @endforeach
                                    @else
                                        <p class="card-text text-muted">No data available</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
