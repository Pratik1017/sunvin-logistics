@extends('layouts.admin')
@section('title', 'Add Hub | AGC Xpress')
@section('page_title', 'Add Hub')
@section('page_subtitle', 'Add a new logistics hub')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-teal-500/10 to-teal-500/5 flex items-center justify-center"><i class="fas fa-map-pin text-teal-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Hub Information</h3><p class="text-xs text-slate-400">All fields marked * are required</p></div>
      </div>
      <a href="{{ route('admin.hubs') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.hubs.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Hub Name *</label><input name="name" value="{{ old('name') }}" class="admin-input" required></div>
        <div><label class="admin-label">City Code * <span class="text-slate-400 font-normal">(3 chars)</span></label><input name="city_code" maxlength="3" value="{{ old('city_code') }}" class="admin-input font-mono uppercase" placeholder="PNQ" required></div>
        <div><label class="admin-label">City *</label><input name="city" value="{{ old('city') }}" class="admin-input" required></div>
        <div><label class="admin-label">State *</label><input name="state" value="{{ old('state') }}" class="admin-input" required></div>
        <div><label class="admin-label">Contact Number</label><input name="contact_number" value="{{ old('contact_number') }}" class="admin-input"></div>
        <div class="md:col-span-2"><label class="admin-label">Address *</label><textarea name="address" class="admin-input" rows="3" required>{{ old('address') }}</textarea></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.hubs') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Hub</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
