@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Edit Customer</h5>
                </div>
                <div class="card-body">
                    <!-- Notification Container -->
                    <div id="notificationContainer"></div>

                    <form method="POST" action="{{ route('admin.customers.update', $customer) }}">
                        @csrf
                        @method('PUT')

                        <!-- Profile Image Upload Section -->
                        <div class="mb-4">
                            <label class="form-label">Profile Picture</label>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-3 text-center mb-3 mb-md-0">
                                            @if($customer->profile_image)
                                                <img id="profile_preview" src="{{ Storage::url($customer->profile_image) }}" alt="Profile" class="img-thumbnail" style="width: 150px; height: 150px; object-fit: cover;">
                                            @else
                                                <div id="profile_preview" class="bg-secondary rounded" style="width: 150px; height: 150px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                                    <i class="fas fa-user fa-4x text-white"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-9">
                                            <div class="mb-3">
                                                <input type="file" id="profileImageInput" class="form-control" accept="image/*" style="display: none;">
                                                <button type="button" class="btn btn-primary" onclick="document.getElementById('profileImageInput').click();">
                                                    <i class="fas fa-cloud-upload-alt me-2"></i>Upload & Crop Image
                                                </button>
                                                <small class="form-text text-muted d-block mt-2">
                                                    Supported formats: JPG, PNG, GIF (Max 5MB)
                                                </small>
                                            </div>
                                            <input type="hidden" name="profile_image" value="{{ $customer->profile_image }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $customer->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">Date of Birth</label>
                            <input type="date" class="form-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $customer->date_of_birth->format('Y-m-d')) }}" required>
                            @error('date_of_birth')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $customer->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Early Warning Section -->
                        <hr>
                        <h6 class="mb-3">Early Warning System</h6>
                        
                        <div class="card bg-light">
                            <div class="card-body">
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="enable_early_warning" name="enable_early_warning" value="1" {{ $customer->enable_early_warning ? 'checked' : '' }}>
                                    <label class="form-check-label" for="enable_early_warning">
                                        Enable Early Warning Notifications
                                    </label>
                                    <small class="form-text text-muted d-block">
                                        Customer will receive appointment reminders and notifications
                                    </small>
                                </div>

                                <div id="warningOptions" style="display: {{ $customer->enable_early_warning ? 'block' : 'none' }}; padding-top: 15px; border-top: 1px solid #dee2e6;">
                                    <div class="mb-3">
                                        <label for="warning_notification_type" class="form-label">Notification Type</label>
                                        <select class="form-select @error('warning_notification_type') is-invalid @enderror" id="warning_notification_type" name="warning_notification_type">
                                            <option value="">-- Select Notification Type --</option>
                                            <option value="email" {{ $customer->warning_notification_type === 'email' ? 'selected' : '' }}>Email Only</option>
                                            <option value="whatsapp" {{ $customer->warning_notification_type === 'whatsapp' ? 'selected' : '' }}>WhatsApp Only</option>
                                            <option value="both" {{ $customer->warning_notification_type === 'both' ? 'selected' : '' }}>Both (Email & WhatsApp)</option>
                                        </select>
                                        @error('warning_notification_type')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="whatsapp_number" class="form-label">WhatsApp Number (for WhatsApp notifications)</label>
                                        <input type="text" class="form-control @error('whatsapp_number') is-invalid @enderror" id="whatsapp_number" name="whatsapp_number" placeholder="+62812345678" value="{{ old('whatsapp_number', $customer->whatsapp_number) }}">
                                        <small class="form-text text-muted">Format: +62 followed by 9-12 digits (e.g., +62812345678)</small>
                                        @error('whatsapp_number')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.customers') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Customer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Image Crop Modal -->
@include('components.image-crop-modal')

<script>
// Initialize image crop functionality
document.addEventListener('DOMContentLoaded', function() {
    initImageCrop(
        document.getElementById('profileImageInput'),
        'customer',
        '{{ $customer->id }}'
    );

    // Toggle warning options visibility
    const enableWarningCheckbox = document.getElementById('enable_early_warning');
    const warningOptions = document.getElementById('warningOptions');
    
    enableWarningCheckbox.addEventListener('change', function() {
        warningOptions.style.display = this.checked ? 'block' : 'none';
    });
});
</script>
@endsection
