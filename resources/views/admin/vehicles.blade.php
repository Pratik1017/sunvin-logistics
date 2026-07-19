@extends('layouts.admin')
@section('title', 'Vehicle Management | AGC Xpress')
@section('page_title', 'Vehicle Management')
@section('page_subtitle', 'Fleet inventory & status tracking')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/10 to-purple-500/5 flex items-center justify-center"><i class="fas fa-truck text-purple-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Vehicles</h3><p class="text-xs text-slate-400">{{ $vehicles->total() }} total records</p></div>
    </div>
    <a href="{{ route('admin.vehicles.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Vehicle</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Registration</th><th>Type</th><th>Model</th><th>Capacity</th><th>Driver</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @forelse($vehicles as $vehicle)
          <tr>
            <td><span class="font-mono font-bold text-sm bg-slate-100 px-2 py-1 rounded">{{ $vehicle->registration_number }}</span></td>
            <td>{{ $vehicle->type }}</td>
            <td>{{ $vehicle->model ?? '-' }}</td>
            <td>{{ number_format($vehicle->capacity_kg) }} kg</td>
            <td>{{ $vehicle->driver?->user?->name ?? 'Unassigned' }}</td>
            <td><span class="status-badge {{ $vehicle->status === 'available' ? 'badge-success' : ($vehicle->status === 'in_use' ? 'badge-info' : 'badge-warning') }}">{{ strtoupper(str_replace('_', ' ', $vehicle->status)) }}</span></td>
            <td>
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-pen"></i> Edit</a>
                <form method="POST" action="{{ route('admin.vehicles.destroy', $vehicle) }}" onsubmit="return confirm('Delete this vehicle?')">@csrf @method('DELETE')<button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash"></i></button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-12"><i class="fas fa-truck text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No vehicles found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($vehicles->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $vehicles->links() }}</div>@endif
</div>
@endsection
