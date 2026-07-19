@extends('layouts.admin')
@section('title', 'Add Driver | AGC Xpress')
@section('page_title', 'Add Driver')
@section('page_subtitle', 'Create a new driver account')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-user-plus text-primary-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Driver Information</h3><p class="text-xs text-slate-400">All fields marked * are required</p></div>
      </div>
      <a href="{{ route('admin.drivers') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.drivers.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Full Name *</label><input name="name" value="{{ old('name') }}" class="admin-input" placeholder="Enter driver name" required></div>
        <div><label class="admin-label">Email Address *</label><input name="email" type="email" value="{{ old('email') }}" class="admin-input" placeholder="driver@company.com" required></div>
        <div><label class="admin-label">Phone Number *</label><input name="phone" value="{{ old('phone') }}" class="admin-input" placeholder="+91 9876543210" required></div>
        <div><label class="admin-label">Employee Code *</label><input name="employee_code" value="{{ old('employee_code') }}" class="admin-input" placeholder="DRV-001" required></div>
        <div><label class="admin-label">License Number *</label><input name="license_number" value="{{ old('license_number') }}" class="admin-input" placeholder="DL1234567890" required></div>
        <div><label class="admin-label">License Expiry *</label><input name="license_expiry" type="date" value="{{ old('license_expiry') }}" class="admin-input" required></div>
        <div><label class="admin-label">Vehicle Type</label><input name="vehicle_type" value="{{ old('vehicle_type') }}" class="admin-input" placeholder="e.g. Tata Ace, Eicher"></div>
        <div><label class="admin-label">Rating</label><input name="rating" type="number" step="0.01" min="1" max="5" value="{{ old('rating', 5) }}" class="admin-input"></div>
        <div class="md:col-span-2"><label class="admin-label">Password <span class="text-slate-400 font-normal">(auto-generated if blank)</span></label><input name="password" type="password" class="admin-input" placeholder="Min 8 characters"></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.drivers') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Driver</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
