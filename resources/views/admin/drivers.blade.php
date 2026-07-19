@extends('layouts.admin')
@section('title', 'Driver Management | AGC Xpress')
@section('page_title', 'Driver Management')
@section('page_subtitle', 'Manage delivery fleet personnel')

@section('content')
@if(session('created_credentials'))
  @php($cred = session('created_credentials'))
  <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
    <div class="flex items-start gap-3">
      <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
        <i class="fas fa-key text-emerald-600"></i>
      </div>
      <div>
        <p class="font-bold text-emerald-800">{{ $cred['label'] ?? 'Login' }} Created Successfully</p>
        <div class="mt-2 grid gap-1 text-sm text-emerald-700">
          <p>Name: <strong>{{ $cred['name'] ?? '-' }}</strong></p>
          <p>Email: <strong>{{ $cred['email'] ?? '-' }}</strong></p>
          <p>Temporary Password: <strong class="bg-emerald-100 px-2 py-0.5 rounded font-mono">{{ $cred['password'] ?? '-' }}</strong></p>
        </div>
      </div>
    </div>
  </div>
@endif

<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center">
        <i class="fas fa-id-card-alt text-primary-500"></i>
      </div>
      <div>
        <h3 class="font-bold text-slate-800">All Drivers</h3>
        <p class="text-xs text-slate-400">{{ $drivers->total() }} total records</p>
      </div>
    </div>
    <a href="{{ route('admin.drivers.create') }}" class="admin-btn admin-btn-primary">
      <i class="fas fa-plus"></i> Add Driver
    </a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Driver</th>
          <th>Employee Code</th>
          <th>License</th>
          <th>Vehicle Type</th>
          <th>Rating</th>
          <th class="text-right">Actions</th>
        </tr>
      </thead>
      <tbody>
        @forelse($drivers as $driver)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                  {{ strtoupper(substr($driver->user?->name ?? '?', 0, 1)) }}
                </div>
                <div>
                  <p class="font-semibold text-slate-800">{{ $driver->user?->name ?? '-' }}</p>
                  <p class="text-xs text-slate-400">{{ $driver->user?->email ?? '-' }}</p>
                </div>
              </div>
            </td>
            <td><span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded">{{ $driver->employee_code }}</span></td>
            <td class="text-sm">{{ $driver->license_number }}</td>
            <td>{{ $driver->vehicle_type ?? '-' }}</td>
            <td>
              <div class="flex items-center gap-1">
                <i class="fas fa-star text-amber-400 text-xs"></i>
                <span class="font-semibold text-sm">{{ $driver->rating ?? '-' }}</span>
              </div>
            </td>
            <td>
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.drivers.edit', $driver) }}" class="admin-btn admin-btn-secondary admin-btn-sm">
                  <i class="fas fa-pen"></i> Edit
                </a>
                <form method="POST" action="{{ route('admin.drivers.destroy', $driver) }}" onsubmit="return confirm('Delete this driver? This will also remove their user account.')">
                  @csrf @method('DELETE')
                  <button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash"></i></button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-12">
              <i class="fas fa-user-slash text-3xl text-slate-300 mb-3"></i>
              <p class="text-slate-400 text-sm">No drivers found. Add your first driver to get started.</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($drivers->hasPages())
    <div class="px-5 py-4 border-t border-slate-100">{{ $drivers->links() }}</div>
  @endif
</div>
@endsection
