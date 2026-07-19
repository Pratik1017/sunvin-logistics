@extends('layouts.admin')
@section('title', 'Edit Driver | AGC Xpress')
@section('page_title', 'Edit Driver')
@section('page_subtitle', 'Update driver information')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-user-edit text-primary-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Edit: {{ $driver->user?->name }}</h3><p class="text-xs text-slate-400">Update driver details</p></div>
      </div>
      <a href="{{ route('admin.drivers') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.drivers.update', $driver) }}" class="grid gap-5 md:grid-cols-2">
        @csrf @method('PUT')
        <div><label class="admin-label">Full Name *</label><input name="name" value="{{ old('name', $driver->user?->name) }}" class="admin-input" required></div>
        <div><label class="admin-label">Email Address *</label><input name="email" type="email" value="{{ old('email', $driver->user?->email) }}" class="admin-input" required></div>
        <div><label class="admin-label">Phone Number *</label><input name="phone" value="{{ old('phone', $driver->user?->phone) }}" class="admin-input" required></div>
        <div><label class="admin-label">Employee Code *</label><input name="employee_code" value="{{ old('employee_code', $driver->employee_code) }}" class="admin-input" required></div>
        <div><label class="admin-label">License Number *</label><input name="license_number" value="{{ old('license_number', $driver->license_number) }}" class="admin-input" required></div>
        <div><label class="admin-label">License Expiry *</label><input name="license_expiry" type="date" value="{{ old('license_expiry', optional($driver->license_expiry)->format('Y-m-d')) }}" class="admin-input" required></div>
        <div><label class="admin-label">Vehicle Type</label><input name="vehicle_type" value="{{ old('vehicle_type', $driver->vehicle_type) }}" class="admin-input"></div>
        <div><label class="admin-label">Rating</label><input name="rating" type="number" step="0.01" min="1" max="5" value="{{ old('rating', $driver->rating) }}" class="admin-input"></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.drivers') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update Driver</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
