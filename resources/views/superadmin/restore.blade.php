@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">System Restore</h1>
        <a href="{{ route('superadmin.dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
        </a>
    </div>

    <div class="alert alert-info" role="alert">
        <h5 class="alert-heading">
            <i class="fas fa-info-circle me-2"></i>System Restore Information
        </h5>
        <p class="mb-0">
            This page allows you to restore soft-deleted records or permanently delete them.
            Soft-deleted records are not visible to regular users but can be recovered.
        </p>
    </div>

    <!-- Restore All Button -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h5 class="card-title">Restore All Deleted Records</h5>
                    <p class="card-text">This will restore all soft-deleted records across all tables.</p>
                    <form method="POST" action="{{ route('superadmin.restore.all') }}" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to restore ALL deleted records? This action cannot be undone.')">
                        @csrf
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-undo me-2"></i>Restore All Records
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Treatments Section -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Deleted Treatments ({{ $deletedTreatments->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($deletedTreatments->count() > 0)
                        <form method="POST" action="{{ route('superadmin.restore.treatments') }}">
                            @csrf
                            <div class="table-responsive mb-3">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAllTreatments" onchange="toggleAll('treatments')">
                                            </th>
                                            <th>Name</th>
                                            <th>Price</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deletedTreatments as $treatment)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="treatment_ids[]" value="{{ $treatment->id }}" class="treatment-checkbox">
                                                </td>
                                                <td>{{ $treatment->name }}</td>
                                                <td>Rp {{ number_format($treatment->price, 0, ',', '.') }}</td>
                                                <td>{{ $treatment->deleted_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-undo me-2"></i>Restore Selected
                                </button>
                                <form method="POST" action="{{ route('superadmin.permanent-delete.treatments') }}" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to permanently delete these treatments? This action cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Permanent Delete
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <p class="text-muted text-center">No deleted treatments found.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Customers Section -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Deleted Customers ({{ $deletedCustomers->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($deletedCustomers->count() > 0)
                        <form method="POST" action="{{ route('superadmin.restore.customers') }}">
                            @csrf
                            <div class="table-responsive mb-3">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAllCustomers" onchange="toggleAll('customers')">
                                            </th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deletedCustomers as $customer)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="customer_ids[]" value="{{ $customer->id }}" class="customer-checkbox">
                                                </td>
                                                <td>{{ $customer->name }}</td>
                                                <td>{{ $customer->email }}</td>
                                                <td>{{ $customer->deleted_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-undo me-2"></i>Restore Selected
                                </button>
                                <form method="POST" action="{{ route('superadmin.permanent-delete.customers') }}" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to permanently delete these customers? This action cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Permanent Delete
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <p class="text-muted text-center">No deleted customers found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bookings and Payments Section -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Deleted Bookings ({{ $deletedBookings->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($deletedBookings->count() > 0)
                        <form method="POST" action="{{ route('superadmin.restore.bookings') }}">
                            @csrf
                            <div class="table-responsive mb-3" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAllBookings" onchange="toggleAll('bookings')">
                                            </th>
                                            <th>Customer</th>
                                            <th>Treatment</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deletedBookings as $booking)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="booking_ids[]" value="{{ $booking->id }}" class="booking-checkbox">
                                                </td>
                                                <td>{{ $booking->customer->name ?? 'N/A' }}</td>
                                                <td>{{ $booking->treatment->name ?? 'N/A' }}</td>
                                                <td>{{ $booking->deleted_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-undo me-2"></i>Restore Selected
                                </button>
                                <form method="POST" action="{{ route('superadmin.permanent-delete.bookings') }}" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to permanently delete these bookings? This action cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Permanent Delete
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <p class="text-muted text-center">No deleted bookings found.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Deleted Payments ({{ $deletedPayments->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($deletedPayments->count() > 0)
                        <form method="POST" action="{{ route('superadmin.restore.payments') }}">
                            @csrf
                            <div class="table-responsive mb-3" style="max-height: 300px; overflow-y: auto;">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input type="checkbox" id="selectAllPayments" onchange="toggleAll('payments')">
                                            </th>
                                            <th>Amount</th>
                                            <th>Method</th>
                                            <th>Deleted At</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($deletedPayments as $payment)
                                            <tr>
                                                <td>
                                                    <input type="checkbox" name="payment_ids[]" value="{{ $payment->id }}" class="payment-checkbox">
                                                </td>
                                                <td>Rp {{ number_format($payment->amount, 0, ',', '.') }}</td>
                                                <td>{{ ucfirst($payment->payment_method) }}</td>
                                                <td>{{ $payment->deleted_at->format('M d, Y H:i') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-undo me-2"></i>Restore Selected
                                </button>
                                <form method="POST" action="{{ route('superadmin.permanent-delete.payments') }}" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to permanently delete these payments? This action cannot be undone.')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash me-2"></i>Permanent Delete
                                    </button>
                                </form>
                            </div>
                        </form>
                    @else
                        <p class="text-muted text-center">No deleted payments found.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleAll(type) {
    const checkboxes = document.querySelectorAll(`.${type}-checkbox`);
    const selectAll = document.getElementById(`selectAll${type.charAt(0).toUpperCase() + type.slice(1)}`);

    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}
</script>
@endsection
