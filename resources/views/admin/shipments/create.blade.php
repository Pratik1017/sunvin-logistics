@extends('layouts.admin')
@section('title', 'Create Shipment | AGC Xpress')
@section('page_title', 'Create Shipment')
@section('page_subtitle', 'Register a new shipment')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-box text-primary-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Shipment Information</h3><p class="text-xs text-slate-400">Enter shipment details</p></div>
      </div>
      <a href="{{ route('admin.shipments.index') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.shipments.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Tracking ID *</label><input name="tracking_id" value="{{ old('tracking_id') }}" class="admin-input font-mono" placeholder="AGC-PNQ-000123" required></div>
        <div>
          <label class="admin-label">Status *</label>
          <select name="status" class="admin-input" required>
            <option value="booked">Booked</option>
            <option value="picked_up">Picked Up</option>
            <option value="in_transit">In Transit</option>
          </select>
        </div>
        <div class="md:col-span-2"><label class="admin-label">Service Type *</label><input name="service_type" value="{{ old('service_type') }}" class="admin-input" placeholder="e.g. Intercity Delivery, Same Day Express" required></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.shipments.index') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Shipment</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
