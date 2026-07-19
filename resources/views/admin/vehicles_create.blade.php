@extends('layouts.admin')
@section('title', 'Add Vehicle | AGC Xpress')
@section('page_title', 'Add Vehicle')
@section('page_subtitle', 'Register a new fleet vehicle')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/10 to-purple-500/5 flex items-center justify-center"><i class="fas fa-truck text-purple-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Vehicle Information</h3><p class="text-xs text-slate-400">Register a new fleet vehicle</p></div>
      </div>
      <a href="{{ route('admin.vehicles') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.vehicles.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Registration Number *</label><input name="registration_number" value="{{ old('registration_number') }}" class="admin-input" placeholder="MH12AB1234" required></div>
        <div><label class="admin-label">Vehicle Type *</label><input name="type" value="{{ old('type') }}" class="admin-input" placeholder="e.g. Truck, Van, Tempo" required></div>
        <div><label class="admin-label">Model</label><input name="model" value="{{ old('model') }}" class="admin-input" placeholder="e.g. Tata Ace Gold"></div>
        <div><label class="admin-label">Capacity (kg) *</label><input name="capacity_kg" type="number" step="0.01" min="1" value="{{ old('capacity_kg') }}" class="admin-input" required></div>
        <div>
          <label class="admin-label">Assign Driver</label>
          <select name="driver_id" class="admin-input">
            <option value="">Unassigned</option>
            @foreach($drivers as $driver)
              <option value="{{ $driver->id }}" @selected(old('driver_id') == $driver->id)>{{ $driver->user?->name }} ({{ $driver->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="admin-label">Status *</label>
          <select name="status" class="admin-input" required>
            <option value="available" @selected(old('status') === 'available')>Available</option>
            <option value="in_use" @selected(old('status') === 'in_use')>In Use</option>
            <option value="maintenance" @selected(old('status') === 'maintenance')>Maintenance</option>
          </select>
        </div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.vehicles') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Vehicle</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
