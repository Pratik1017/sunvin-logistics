@extends('layouts.admin')
@section('title', 'Add Warehouse | AGC Xpress')
@section('page_title', 'Add Warehouse')
@section('page_subtitle', 'Register a new storage facility')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-500/10 to-amber-500/5 flex items-center justify-center"><i class="fas fa-warehouse text-amber-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Warehouse Information</h3><p class="text-xs text-slate-400">Register a new storage facility</p></div>
      </div>
      <a href="{{ route('admin.warehouses') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.warehouses.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Warehouse Name *</label><input name="name" value="{{ old('name') }}" class="admin-input" required></div>
        <div><label class="admin-label">Code *</label><input name="code" value="{{ old('code') }}" class="admin-input font-mono" placeholder="WH-PNQ-01" required></div>
        <div>
          <label class="admin-label">Assigned Hub *</label>
          <select name="hub_id" class="admin-input" required>
            <option value="">Select Hub</option>
            @foreach($hubs as $hub)
              <option value="{{ $hub->id }}" @selected(old('hub_id') == $hub->id)>{{ $hub->name }} ({{ $hub->city_code }})</option>
            @endforeach
          </select>
        </div>
        <div><label class="admin-label">Capacity *</label><input name="capacity" type="number" min="0" value="{{ old('capacity') }}" class="admin-input" required></div>
        <div><label class="admin-label">Current Load *</label><input name="current_load" type="number" min="0" value="{{ old('current_load', 0) }}" class="admin-input" required></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.warehouses') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Warehouse</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
