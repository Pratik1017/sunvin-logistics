@extends('layouts.admin')
@section('title', 'Edit Vehicle | AGC Xpress')
@section('page_title', 'Edit Vehicle')
@section('page_subtitle', 'Update vehicle information')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-purple-500/10 to-purple-500/5 flex items-center justify-center"><i class="fas fa-truck text-purple-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Edit: {{ $vehicle->registration_number }}</h3><p class="text-xs text-slate-400">Update vehicle details</p></div>
      </div>
      <a href="{{ route('admin.vehicles') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.vehicles.update', $vehicle) }}" class="grid gap-5 md:grid-cols-2">
        @csrf @method('PUT')
        <div><label class="admin-label">Registration Number *</label><input name="registration_number" value="{{ old('registration_number', $vehicle->registration_number) }}" class="admin-input" required></div>
        <div><label class="admin-label">Vehicle Type *</label><input name="type" value="{{ old('type', $vehicle->type) }}" class="admin-input" required></div>
        <div><label class="admin-label">Model</label><input name="model" value="{{ old('model', $vehicle->model) }}" class="admin-input"></div>
        <div><label class="admin-label">Capacity (kg) *</label><input name="capacity_kg" type="number" step="0.01" min="1" value="{{ old('capacity_kg', $vehicle->capacity_kg) }}" class="admin-input" required></div>
        <div>
          <label class="admin-label">Assign Driver</label>
          <select name="driver_id" class="admin-input">
            <option value="">Unassigned</option>
            @foreach($drivers as $driver)
              <option value="{{ $driver->id }}" @selected(old('driver_id', $vehicle->driver_id) == $driver->id)>{{ $driver->user?->name }} ({{ $driver->employee_code }})</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="admin-label">Status *</label>
          <select name="status" class="admin-input" required>
            @foreach(['available','in_use','maintenance'] as $status)
              <option value="{{ $status }}" @selected(old('status', $vehicle->status) === $status)>{{ strtoupper(str_replace('_', ' ', $status)) }}</option>
            @endforeach
          </select>
        </div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.vehicles') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update Vehicle</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
