@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-md-6">
            <h3>Early Warning System</h3>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('admin.early-warnings.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>New Warning
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error!</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="mb-0">Warning Notifications</h6>
                </div>
                <div class="col-md-6 text-end">
                    <div class="btn-group" role="group">
                        <a href="?status=all" class="btn btn-sm {{ request('status', 'all') === 'all' ? 'btn-primary' : 'btn-outline-primary' }}">All</a>
                        <a href="?status=pending" class="btn btn-sm {{ request('status') === 'pending' ? 'btn-warning' : 'btn-outline-warning' }}">Pending</a>
                        <a href="?status=sent" class="btn btn-sm {{ request('status') === 'sent' ? 'btn-success' : 'btn-outline-success' }}">Sent</a>
                        <a href="?status=failed" class="btn btn-sm {{ request('status') === 'failed' ? 'btn-danger' : 'btn-outline-danger' }}">Failed</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Customer</th>
                        <th>Booking</th>
                        <th>Type</th>
                        <th>Channel</th>
                        <th>Scheduled</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($warnings as $warning)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($warning->customer->profile_image)
                                        <img src="{{ Storage::url($warning->customer->profile_image) }}" alt="{{ $warning->customer->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                    @else
                                        <div class="bg-secondary rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                            <i class="fas fa-user text-white" style="font-size: 12px;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <strong>{{ $warning->customer->name }}</strong>
                                        <br>
                                        <small class="text-muted">{{ $warning->customer->email }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <small>
                                    <strong>{{ $warning->booking->treatment->name }}</strong>
                                    <br>
                                    {{ $warning->booking->booking_datetime->format('d M Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $warning->warning_type)) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($warning->channel) }}</span>
                            </td>
                            <td>
                                {{ $warning->scheduled_time->format('d M Y H:i') }}
                                @if($warning->scheduled_time->isPast() && $warning->status === 'pending')
                                    <br><small class="text-warning"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                @endif
                            </td>
                            <td>
                                @if($warning->status === 'pending')
                                    <span class="badge bg-warning text-dark">Pending</span>
                                @elseif($warning->status === 'sent')
                                    <span class="badge bg-success">Sent</span>
                                    <br>
                                    <small class="text-muted">{{ $warning->sent_time->format('d M Y H:i') }}</small>
                                @elseif($warning->status === 'failed')
                                    <span class="badge bg-danger">Failed</span>
                                    <br>
                                    <small class="text-muted">{{ substr($warning->error_message, 0, 50) }}...</small>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.early-warnings.edit', $warning) }}" class="btn btn-outline-primary" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    @if($warning->status === 'pending')
                                        <form method="POST" action="{{ route('admin.early-warnings.send', $warning) }}" style="display: inline;" onsubmit="return confirm('Send this warning now?')">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-success" title="Send Now">
                                                <i class="fas fa-paper-plane"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('admin.early-warnings.destroy', $warning) }}" style="display: inline;" onsubmit="return confirm('Delete this warning?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">No warnings found</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing {{ $warnings->firstItem() ?? 0 }} to {{ $warnings->lastItem() ?? 0 }} of {{ $warnings->total() }} warnings
                </div>
                <div>
                    {{ $warnings->links('pagination::bootstrap-4') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
