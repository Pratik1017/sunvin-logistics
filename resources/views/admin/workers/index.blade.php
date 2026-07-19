@extends('layouts.admin')

@section('title', 'Worker Management - AGC Xpress')

@section('page_styles')
<link rel="stylesheet" href="{{ asset('assets/css/workers.css') }}">
@endsection

@section('content')
<div class="container-fluid mt-4">
    <div class="row mb-4">
        <div class="col-md-6">
            <h1 class="h3 font-weight-bold">Worker Management</h1>
            <p class="text-muted">Manage delivery workers for AGC Xpress</p>
        </div>
        <div class="col-md-6 text-right">
            <a href="{{ route('admin.workers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Register New Worker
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

    <!-- Search and Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.workers.index') }}" class="form-inline flex-wrap gap-3">
                <div class="form-group flex-grow-1 mb-2 mb-md-0">
                    <input type="text" name="name" class="form-control w-100" placeholder="Search by name..." 
                           value="{{ request('name') }}">
                </div>
                <div class="form-group mb-2 mb-md-0">
                    <input type="text" name="phone" class="form-control" placeholder="Phone number" 
                           value="{{ request('phone') }}">
                </div>
                <div class="form-group mb-2 mb-md-0">
                    <select name="hub" class="form-control">
                        <option value="">All Hubs</option>
                        @foreach($hubs as $hub)
                            <option value="{{ $hub }}" {{ request('hub') === $hub ? 'selected' : '' }}>
                                {{ $hub }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-2 mb-md-0">
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-info mb-2 mb-md-0">
                    <i class="fas fa-search"></i> Search
                </button>
                @if(request()->hasAny(['name', 'phone', 'hub', 'status']))
                    <a href="{{ route('admin.workers.index') }}" class="btn btn-secondary mb-2 mb-md-0">
                        <i class="fas fa-redo"></i> Clear
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Workers Table -->
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>City</th>
                        <th>Hub</th>
                        <th>Vehicle Type</th>
                        <th>Status</th>
                        <th>Joining Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($workers as $worker)
                        <tr>
                            <td class="font-weight-bold">{{ $worker->full_name }}</td>
                            <td>
                                <a href="tel:{{ $worker->phone_number }}" class="text-primary">
                                    {{ $worker->phone_number }}
                                </a>
                            </td>
                            <td>{{ $worker->city }}</td>
                            <td>
                                <span class="badge badge-info">{{ $worker->assigned_hub ?? 'N/A' }}</span>
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $worker->vehicle_type }}</span>
                            </td>
                            <td>
                                @switch($worker->status)
                                    @case('Active')
                                        <span class="badge badge-success">{{ $worker->status }}</span>
                                        @break
                                    @case('Pending Verification')
                                        <span class="badge badge-warning">{{ $worker->status }}</span>
                                        @break
                                    @case('Approved')
                                        <span class="badge badge-info">{{ $worker->status }}</span>
                                        @break
                                    @case('Rejected')
                                        <span class="badge badge-danger">{{ $worker->status }}</span>
                                        @break
                                    @case('Inactive')
                                        <span class="badge badge-secondary">{{ $worker->status }}</span>
                                        @break
                                @endswitch
                            </td>
                            <td>{{ $worker->joining_date->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('admin.workers.show', $worker) }}" class="btn btn-info" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.workers.edit', $worker) }}" class="btn btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('admin.workers.destroy', $worker) }}"
                                          style="display:inline;" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fas fa-inbox fa-3x mb-3"></i>
                                <p>No workers found. <a href="{{ route('admin.workers.create') }}">Register a new worker</a></p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    @if($workers->count())
        <div class="row mt-3">
            <div class="col-md-12">
                {{ $workers->links('pagination::bootstrap-4') }}
            </div>
        </div>
    @endif
</div>

<style>
.gap-3 {
    gap: 1rem;
}

.form-inline {
    gap: 0.5rem;
}

@media (max-width: 768px) {
    .form-inline {
        flex-direction: column;
    }
    
    .form-inline .form-group {
        width: 100%;
    }
    
    .btn {
        width: 100%;
    }
}
</style>
@endsection
