@extends('layouts.admin')
@section('title', 'Edit Customer | AGC Xpress')
@section('page_title', 'Edit Customer')
@section('page_subtitle', 'Update customer details')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center"><i class="fas fa-user-edit text-blue-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Edit: {{ $customer->user?->name }}</h3><p class="text-xs text-slate-400">Update customer information</p></div>
      </div>
      <a href="{{ route('admin.customers') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="grid gap-5 md:grid-cols-2">
        @csrf @method('PUT')
        <div><label class="admin-label">Full Name *</label><input name="name" value="{{ old('name', $customer->user?->name) }}" class="admin-input" required></div>
        <div><label class="admin-label">Email *</label><input name="email" type="email" value="{{ old('email', $customer->user?->email) }}" class="admin-input" required></div>
        <div><label class="admin-label">Phone *</label><input name="phone" value="{{ old('phone', $customer->user?->phone) }}" class="admin-input" required></div>
        <div><label class="admin-label">Company Name</label><input name="company_name" value="{{ old('company_name', $customer->company_name) }}" class="admin-input"></div>
        <div><label class="admin-label">GST Number</label><input name="gst_number" value="{{ old('gst_number', $customer->gst_number) }}" class="admin-input"></div>
        <div>
          <label class="admin-label">Billing Type *</label>
          <select name="billing_type" class="admin-input" required>
            <option value="prepaid" @selected(old('billing_type', $customer->billing_type) === 'prepaid')>Prepaid</option>
            <option value="cod" @selected(old('billing_type', $customer->billing_type) === 'cod')>Cash on Delivery</option>
            <option value="corporate_credit" @selected(old('billing_type', $customer->billing_type) === 'corporate_credit')>Corporate Credit</option>
          </select>
        </div>
        <div><label class="admin-label">Credit Limit (₹) *</label><input name="credit_limit" type="number" step="0.01" min="0" value="{{ old('credit_limit', $customer->credit_limit) }}" class="admin-input" required></div>
        <div class="md:col-span-2"><label class="admin-label">Address</label><textarea name="address" class="admin-input" rows="3">{{ old('address', $customer->address) }}</textarea></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.customers') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update Customer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
