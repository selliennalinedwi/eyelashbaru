@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Early Warning</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.early-warnings.update', $earlyWarning) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="customer_id" class="form-label">Customer</label>
                            <select class="form-select @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" required>
                                <option value="">-- Select Customer --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ $earlyWarning->customer_id == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }} ({{ $customer->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="booking_id" class="form-label">Booking</label>
                            <select class="form-select @error('booking_id') is-invalid @enderror" id="booking_id" name="booking_id" required>
                                <option value="">-- Select Booking --</option>
                                @foreach($bookings as $booking)
                                    <option value="{{ $booking->id }}" {{ $earlyWarning->booking_id == $booking->id ? 'selected' : '' }}>
                                        {{ $booking->customer->name }} - {{ $booking->treatment->name }} ({{ $booking->booking_datetime->format('d M Y H:i') }})
                                    </option>
                                @endforeach
                            </select>
                            @error('booking_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="warning_type" class="form-label">Warning Type</label>
                            <select class="form-select @error('warning_type') is-invalid @enderror" id="warning_type" name="warning_type" required>
                                <option value="">-- Select Type --</option>
                                <option value="appointment_reminder" {{ $earlyWarning->warning_type == 'appointment_reminder' ? 'selected' : '' }}>
                                    Appointment Reminder
                                </option>
                                <option value="payment_reminder" {{ $earlyWarning->warning_type == 'payment_reminder' ? 'selected' : '' }}>
                                    Payment Reminder
                                </option>
                                <option value="treatment_follow_up" {{ $earlyWarning->warning_type == 'treatment_follow_up' ? 'selected' : '' }}>
                                    Treatment Follow-up
                                </option>
                            </select>
                            @error('warning_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="channel" class="form-label">Notification Channel</label>
                            <select class="form-select @error('channel') is-invalid @enderror" id="channel" name="channel" required>
                                <option value="">-- Select Channel --</option>
                                <option value="email" {{ $earlyWarning->channel == 'email' ? 'selected' : '' }}>Email</option>
                                <option value="whatsapp" {{ $earlyWarning->channel == 'whatsapp' ? 'selected' : '' }}>WhatsApp</option>
                                <option value="both" {{ $earlyWarning->channel == 'both' ? 'selected' : '' }}>Both</option>
                            </select>
                            @error('channel')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="scheduled_time" class="form-label">Schedule Time</label>
                            <input type="datetime-local" class="form-control @error('scheduled_time') is-invalid @enderror" id="scheduled_time" name="scheduled_time" value="{{ $earlyWarning->scheduled_time->format('Y-m-d\TH:i') }}" required>
                            @error('scheduled_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($earlyWarning->status === 'failed')
                            <div class="alert alert-danger mb-3">
                                <strong>Last Error:</strong><br>
                                {{ $earlyWarning->error_message }}
                            </div>
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.early-warnings.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Warning
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
