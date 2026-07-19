@extends('layouts.admin')

@section('title', 'Register New Worker - AGC Xpress')

@section('page_styles')
<link rel="stylesheet" href="{{ asset('assets/css/workers.css') }}">
@endsection

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-user-plus"></i> Worker Registration Form
                    </h4>
                    <small>AGC Xpress - Delivery Worker Onboarding</small>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <h5>Please fix the following errors:</h5>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.workers.store') }}" id="workerForm">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="form-section mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-id-card text-primary"></i> Personal Information
                            </h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="full_name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" id="full_name" class="form-control @error('full_name') is-invalid @enderror" 
                                           placeholder="Enter full name" value="{{ old('full_name') }}" required>
                                    @error('full_name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="email">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" 
                                           placeholder="worker@example.com" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="phone_number">Phone Number <span class="text-danger">*</span></label>
                                    <input type="tel" name="phone_number" id="phone_number" class="form-control @error('phone_number') is-invalid @enderror" 
                                           placeholder="10-digit phone number" value="{{ old('phone_number') }}" required>
                                    @error('phone_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="city">City <span class="text-danger">*</span></label>
                                    <input type="text" name="city" id="city" class="form-control @error('city') is-invalid @enderror" 
                                           placeholder="Enter city" value="{{ old('city') }}" required>
                                    @error('city')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="address">Address <span class="text-danger">*</span></label>
                                <textarea name="address" id="address" class="form-control @error('address') is-invalid @enderror" 
                                          rows="3" placeholder="Enter complete address" required>{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Documents Section -->
                        <div class="form-section mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-file-contract text-primary"></i> Government Documents
                            </h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="aadhar_number">Aadhar Number <span class="text-danger">*</span></label>
                                    <input type="text" name="aadhar_number" id="aadhar_number" class="form-control @error('aadhar_number') is-invalid @enderror" 
                                           placeholder="12-digit Aadhar number" value="{{ old('aadhar_number') }}" required>
                                    @error('aadhar_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="driving_license_number">Driving License Number <span class="text-danger">*</span></label>
                                    <input type="text" name="driving_license_number" id="driving_license_number" class="form-control @error('driving_license_number') is-invalid @enderror" 
                                           placeholder="Enter license number" value="{{ old('driving_license_number') }}" required>
                                    @error('driving_license_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Vehicle Information Section -->
                        <div class="form-section mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-motorcycle text-primary"></i> Vehicle Information
                            </h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="vehicle_type">Vehicle Type <span class="text-danger">*</span></label>
                                    <select name="vehicle_type" id="vehicle_type" class="form-control @error('vehicle_type') is-invalid @enderror" required>
                                        <option value="">Select vehicle type</option>
                                        @foreach($vehicleTypes as $type)
                                            <option value="{{ $type }}" {{ old('vehicle_type') === $type ? 'selected' : '' }}>
                                                {{ $type }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_type')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="vehicle_number">Vehicle Number <span class="text-danger">*</span></label>
                                    <input type="text" name="vehicle_number" id="vehicle_number" class="form-control @error('vehicle_number') is-invalid @enderror" 
                                           placeholder="e.g., DL01AB1234" value="{{ old('vehicle_number') }}" required>
                                    @error('vehicle_number')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Assignment & Dates Section -->
                        <div class="form-section mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-map-marker-alt text-primary"></i> Assignment & Dates
                            </h5>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="assigned_hub">Assigned Hub</label>
                                    <input type="text" name="assigned_hub" id="assigned_hub" class="form-control @error('assigned_hub') is-invalid @enderror" 
                                           placeholder="e.g., Bangalore Hub" value="{{ old('assigned_hub') }}">
                                    @error('assigned_hub')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="assigned_area">Assigned Area</label>
                                    <input type="text" name="assigned_area" id="assigned_area" class="form-control @error('assigned_area') is-invalid @enderror" 
                                           placeholder="e.g., Whitefield" value="{{ old('assigned_area') }}">
                                    @error('assigned_area')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="joining_date">Joining Date <span class="text-danger">*</span></label>
                                    <input type="date" name="joining_date" id="joining_date" class="form-control @error('joining_date') is-invalid @enderror" 
                                           value="{{ old('joining_date') }}" required>
                                    @error('joining_date')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="status">Status <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                        <option value="">Select status</option>
                                        @foreach($statuses as $status)
                                            <option value="{{ $status }}" {{ old('status') === $status ? 'selected' : '' }}>
                                                {{ $status }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary btn-lg btn-block">
                                <i class="fas fa-check-circle"></i> Register Worker
                            </button>
                            <a href="{{ route('admin.workers.index') }}" class="btn btn-secondary btn-lg btn-block mt-2">
                                <i class="fas fa-times-circle"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Information -->
            <div class="alert alert-info mt-4">
                <h5><i class="fas fa-info-circle"></i> Important Notes:</h5>
                <ul class="mb-0">
                    <li>All marked fields (<span class="text-danger">*</span>) are mandatory</li>
                    <li>Ensure all document numbers are accurate and valid</li>
                    <li>Documents (Aadhar, License, Vehicle RC) can be uploaded after registration</li>
                    <li>New workers start in "Pending Verification" status</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
.form-section {
    padding: 1rem;
    background-color: #f8f9fa;
    border-radius: 0.5rem;
}

.form-section h5 {
    color: #333;
    font-weight: 600;
}

.card-header {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
}

.invalid-feedback {
    display: block;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #dc3545;
}

@media (max-width: 768px) {
    .form-row {
        flex-direction: column;
    }
    
    .form-row .form-group {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>
@endsection
