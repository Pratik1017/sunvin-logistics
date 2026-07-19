@extends('layouts.admin')

@section('title', 'Worker Profile - ' . $worker->full_name . ' - AGC Xpress')

@section('page_styles')
<link rel="stylesheet" href="{{ asset('assets/css/workers.css') }}">
@endsection

@section('content')
<div class="container-fluid mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center">
                @if($worker->profile_photo_path)
                    <img src="{{ Storage::url($worker->profile_photo_path) }}" alt="{{ $worker->full_name }}" 
                         class="rounded-circle mr-3" width="80" height="80" style="object-fit: cover;">
                @else
                    <div class="rounded-circle mr-3 bg-light d-flex align-items-center justify-content-center" 
                         style="width: 80px; height: 80px;">
                        <i class="fas fa-user fa-3x text-secondary"></i>
                    </div>
                @endif
                <div>
                    <h1 class="h2 mb-0">{{ $worker->full_name }}</h1>
                    <p class="text-muted mb-0">
                        <span class="badge badge-{{ $worker->status === 'Active' ? 'success' : ($worker->status === 'Pending Verification' ? 'warning' : 'danger') }}">
                            {{ $worker->status }}
                        </span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-lg-4 text-right">
            <a href="{{ route('admin.workers.edit', $worker) }}" class="btn btn-primary mb-2">
                <i class="fas fa-edit"></i> Edit Details
            </a>
            <a href="{{ route('admin.workers.index') }}" class="btn btn-secondary mb-2">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        <!-- Left Column - Worker Details -->
        <div class="col-lg-8">
            <!-- Personal Information -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-id-card text-primary"></i> Personal Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Phone Number</p>
                            <p class="font-weight-bold">
                                <a href="tel:{{ $worker->phone_number }}">{{ $worker->phone_number }}</a>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Email</p>
                            <p class="font-weight-bold">
                                <a href="mailto:{{ $worker->email }}">{{ $worker->email }}</a>
                            </p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">City</p>
                            <p class="font-weight-bold">{{ $worker->city }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Address</p>
                            <p class="font-weight-bold">{{ $worker->address }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Government Documents -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-file-contract text-primary"></i> Government Documents</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Aadhar Number</p>
                            <p class="font-weight-bold">{{ $worker->aadhar_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Driving License</p>
                            <p class="font-weight-bold">{{ $worker->driving_license_number }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle Information -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-motorcycle text-primary"></i> Vehicle Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Vehicle Type</p>
                            <p class="font-weight-bold"><span class="badge badge-secondary">{{ $worker->vehicle_type }}</span></p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Vehicle Number</p>
                            <p class="font-weight-bold">{{ $worker->vehicle_number }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Assignment Information -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt text-primary"></i> Assignment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Assigned Hub</p>
                            <p class="font-weight-bold">{{ $worker->assigned_hub ?? 'Not Assigned' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Assigned Area</p>
                            <p class="font-weight-bold">{{ $worker->assigned_area ?? 'Not Assigned' }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Joining Date</p>
                            <p class="font-weight-bold">{{ $worker->joining_date->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Document Upload Section -->
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-cloud-upload-alt text-primary"></i> Document Upload</h5>
                </div>
                <div class="card-body">
                    @if($errors->has('file'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> {{ $errors->first('file') }}
                        </div>
                    @endif

                    @if($errors->has('document_type'))
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> {{ $errors->first('document_type') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.documents.store') }}" enctype="multipart/form-data" class="mb-4">
                        @csrf
                        <input type="hidden" name="worker_id" value="{{ $worker->id }}">
                        
                        <div class="form-group">
                            <label for="document_type">Select Document Type <span class="text-danger">*</span></label>
                            <select name="document_type" id="document_type" class="form-control" required>
                                <option value="">Choose a document type</option>
                                @foreach($documentTypes as $type)
                                    @if(!$worker->documents->where('document_type', $type)->first())
                                        <option value="{{ $type }}">{{ $type }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="file">Upload File (PDF, JPG, PNG - Max 5MB) <span class="text-danger">*</span></label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="file" name="file" 
                                       accept=".pdf,.jpg,.jpeg,.png" required onchange="updateFileName(this)">
                                <label class="custom-file-label" for="file">Choose file...</label>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-upload"></i> Upload Document
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Documents & Status -->
        <div class="col-lg-4">
            <!-- Uploaded Documents -->
            <div class="card mb-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-file-check text-primary"></i> Uploaded Documents</h5>
                </div>
                <div class="card-body">
                    @forelse($worker->documents as $document)
                        <div class="document-item mb-3 p-3 border rounded">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div class="flex-grow-1">
                                    <p class="font-weight-bold mb-1">{{ $document->document_type }}</p>
                                    <span class="badge badge-{{ $document->verification_status === 'Verified' ? 'success' : ($document->verification_status === 'Pending' ? 'warning' : 'danger') }}">
                                        {{ $document->verification_status }}
                                    </span>
                                </div>
                                <a href="{{ route('admin.documents.download', $document) }}" class="btn btn-sm btn-info" title="Download">
                                    <i class="fas fa-download"></i>
                                </a>
                            </div>
                            <small class="text-muted d-block">Uploaded: {{ $document->created_at->format('M d, Y') }}</small>

                            @if($document->verification_status === 'Rejected' && $document->verification_notes)
                                <div class="alert alert-danger mt-2 mb-0" role="alert">
                                    <small><strong>Rejection Note:</strong> {{ $document->verification_notes }}</small>
                                </div>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted text-center py-4">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <br>No documents uploaded yet
                        </p>
                    @endforelse
                </div>
            </div>

            <!-- Worker Status & Actions -->
            <div class="card shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-tasks text-primary"></i> Status & Actions</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <p class="text-muted mb-1">Current Status</p>
                        <p class="font-weight-bold">
                            <span class="badge badge-lg badge-{{ 
                                $worker->status === 'Active' ? 'success' : 
                                ($worker->status === 'Pending Verification' ? 'warning' : 
                                ($worker->status === 'Approved' ? 'info' : 'danger'))
                            }}">
                                {{ $worker->status }}
                            </span>
                        </p>
                    </div>

                    @if($worker->verified_at)
                        <div class="alert alert-info py-2 px-3">
                            <small>
                                <strong>Verified:</strong> {{ $worker->verified_at->format('M d, Y \a\t h:i A') }}
                            </small>
                        </div>
                    @endif

                    @auth
                        @if(auth()->user()->hasAnyRole(['super_admin', 'operations_manager', 'hub_manager']))
                            <div class="action-buttons">
                                @if($worker->status === 'Pending Verification')
                                    <form method="POST" action="{{ route('admin.workers.approve', $worker) }}" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-block">
                                            <i class="fas fa-check-circle"></i> Approve Worker
                                        </button>
                                    </form>

                                    <button class="btn btn-danger btn-block" data-toggle="modal" data-target="#rejectModal">
                                        <i class="fas fa-times-circle"></i> Reject Worker
                                    </button>
                                @elseif($worker->status === 'Active' || $worker->status === 'Approved')
                                    <form method="POST" action="{{ route('admin.workers.toggle_status', $worker) }}" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-warning btn-block">
                                            <i class="fas fa-pause-circle"></i> Deactivate Worker
                                        </button>
                                    </form>
                                @elseif($worker->status === 'Inactive')
                                    <form method="POST" action="{{ route('admin.workers.toggle_status', $worker) }}" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-block">
                                            <i class="fas fa-play-circle"></i> Activate Worker
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Verification Checklist -->
            <div class="card mt-4 shadow-sm">
                <div class="card-header bg-light border-bottom">
                    <h5 class="mb-0"><i class="fas fa-clipboard-check text-primary"></i> Verification Checklist</h5>
                </div>
                <div class="card-body">
                    @foreach(['Aadhar Card', 'Driving License', 'Vehicle RC', 'Profile Photo'] as $docType)
                        @php
                            $doc = $worker->documents->where('document_type', $docType)->first();
                        @endphp
                        <div class="checklist-item mb-2 d-flex align-items-center">
                            @if($doc && $doc->verification_status === 'Verified')
                                <i class="fas fa-check-circle text-success mr-2"></i>
                                <span class="text-success">{{ $docType }}</span>
                            @elseif($doc)
                                <i class="fas fa-clock text-warning mr-2"></i>
                                <span class="text-muted">{{ $docType }} (Pending)</span>
                            @else
                                <i class="fas fa-times-circle text-danger mr-2"></i>
                                <span class="text-danger">{{ $docType }} (Missing)</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Reject Worker</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.workers.reject', $worker) }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="rejection_reason">Rejection Reason <span class="text-danger">*</span></label>
                        <textarea name="rejection_reason" id="rejection_reason" class="form-control" rows="4" 
                                  placeholder="Explain why the worker is being rejected..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Reject Worker</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.document-item {
    border: 1px solid #dee2e6;
    transition: all 0.3s ease;
}

.document-item:hover {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.badge-lg {
    font-size: 0.95rem;
    padding: 0.5rem 1rem;
}

.checklist-item {
    padding: 0.5rem 0;
}

.action-buttons button,
.action-buttons form {
    margin-bottom: 0.5rem;
}

.custom-file-label::after {
    content: "Choose...";
}

.custom-file-input:lang(en) ~ .custom-file-label::after {
    content: "Choose file...";
}

@media (max-width: 768px) {
    .row {
        flex-direction: column;
    }
    
    .col-lg-8, .col-lg-4 {
        flex: 0 0 100%;
        max-width: 100%;
    }
}
</style>

<script>
function updateFileName(input) {
    const label = input.nextElementSibling;
    const fileName = input.files[0] ? input.files[0].name : 'Choose file...';
    label.textContent = fileName;
}
</script>
@endsection
