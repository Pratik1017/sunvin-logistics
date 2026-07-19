@extends('layouts.admin')
@section('title', 'Edit Hub | AGC Xpress')
@section('page_title', 'Edit Hub')
@section('page_subtitle', 'Update hub information')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500/10 to-teal-500/5 flex items-center justify-center"><i class="fas fa-map-pin text-teal-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Edit: {{ $hub->name }}</h3><p class="text-xs text-slate-400">Update hub details</p></div>
      </div>
      <a href="{{ route('admin.hubs') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.hubs.update', $hub) }}" class="grid gap-5 md:grid-cols-2">
        @csrf @method('PUT')
        <div><label class="admin-label">Hub Name *</label><input name="name" value="{{ old('name', $hub->name) }}" class="admin-input" required></div>
        <div><label class="admin-label">City Code *</label><input name="city_code" maxlength="3" value="{{ old('city_code', $hub->city_code) }}" class="admin-input font-mono uppercase" required></div>
        <div><label class="admin-label">City *</label><input name="city" value="{{ old('city', $hub->city) }}" class="admin-input" required></div>
        <div><label class="admin-label">State *</label><input name="state" value="{{ old('state', $hub->state) }}" class="admin-input" required></div>
        <div><label class="admin-label">Contact Number</label><input name="contact_number" value="{{ old('contact_number', $hub->contact_number) }}" class="admin-input"></div>
        <div class="md:col-span-2"><label class="admin-label">Address *</label><textarea name="address" class="admin-input" rows="3" required>{{ old('address', $hub->address) }}</textarea></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.hubs') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update Hub</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
