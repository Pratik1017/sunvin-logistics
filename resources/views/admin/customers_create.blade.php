@extends('layouts.admin')
@section('title', 'Add Customer | AGC Xpress')
@section('page_title', 'Add Customer')
@section('page_subtitle', 'Create a new customer account')

@section('content')
<div class="max-w-3xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center"><i class="fas fa-user-plus text-blue-500"></i></div>
        <div><h3 class="font-bold text-slate-800">Customer Information</h3><p class="text-xs text-slate-400">All fields marked * are required</p></div>
      </div>
      <a href="{{ route('admin.customers') }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.customers.store') }}" class="grid gap-5 md:grid-cols-2">
        @csrf
        <div><label class="admin-label">Full Name *</label><input name="name" value="{{ old('name') }}" class="admin-input" required></div>
        <div><label class="admin-label">Email *</label><input name="email" type="email" value="{{ old('email') }}" class="admin-input" required></div>
        <div><label class="admin-label">Phone *</label><input name="phone" value="{{ old('phone') }}" class="admin-input" required></div>
        <div><label class="admin-label">Company Name</label><input name="company_name" value="{{ old('company_name') }}" class="admin-input"></div>
        <div><label class="admin-label">GST Number</label><input name="gst_number" value="{{ old('gst_number') }}" class="admin-input" placeholder="e.g. 29ABCDE1234F1Z5"></div>
        <div>
          <label class="admin-label">Billing Type *</label>
          <select name="billing_type" class="admin-input" required>
            <option value="prepaid" @selected(old('billing_type') === 'prepaid')>Prepaid</option>
            <option value="cod" @selected(old('billing_type') === 'cod')>Cash on Delivery</option>
            <option value="corporate_credit" @selected(old('billing_type') === 'corporate_credit')>Corporate Credit</option>
          </select>
        </div>
        <div><label class="admin-label">Credit Limit (₹) *</label><input name="credit_limit" type="number" step="0.01" min="0" value="{{ old('credit_limit', 0) }}" class="admin-input" required></div>
        <div class="md:col-span-2"><label class="admin-label">Address</label><textarea name="address" class="admin-input" rows="3" placeholder="Full business address">{{ old('address') }}</textarea></div>
        <div class="md:col-span-2 flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.customers') }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-check"></i> Create Customer</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
