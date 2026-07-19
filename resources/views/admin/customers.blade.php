@extends('layouts.admin')
@section('title', 'Customer Management | AGC Xpress')
@section('page_title', 'Customer Management')
@section('page_subtitle', 'Manage enterprise client accounts')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center">
        <i class="fas fa-users text-blue-500"></i>
      </div>
      <div>
        <h3 class="font-bold text-slate-800">All Customers</h3>
        <p class="text-xs text-slate-400">{{ $customers->total() }} total records</p>
      </div>
    </div>
    <a href="{{ route('admin.customers.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Add Customer</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Customer</th><th>Company</th><th>GST</th><th>Billing Type</th><th>Credit Limit</th><th class="text-right">Actions</th></tr></thead>
      <tbody>
        @forelse($customers as $customer)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">{{ strtoupper(substr($customer->user?->name ?? '?', 0, 1)) }}</div>
                <div>
                  <p class="font-semibold text-slate-800">{{ $customer->user?->name ?? '-' }}</p>
                  <p class="text-xs text-slate-400">{{ $customer->user?->email ?? '-' }}</p>
                </div>
              </div>
            </td>
            <td>{{ $customer->company_name ?? '-' }}</td>
            <td><span class="font-mono text-xs bg-slate-100 px-2 py-1 rounded">{{ $customer->gst_number ?? '-' }}</span></td>
            <td><span class="status-badge {{ $customer->billing_type === 'corporate_credit' ? 'badge-info' : ($customer->billing_type === 'cod' ? 'badge-warning' : 'badge-success') }}">{{ strtoupper(str_replace('_', ' ', $customer->billing_type)) }}</span></td>
            <td class="font-semibold">₹{{ number_format($customer->credit_limit ?? 0) }}</td>
            <td>
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.customers.edit', $customer) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-pen"></i> Edit</a>
                <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" onsubmit="return confirm('Delete this customer?')">@csrf @method('DELETE')<button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash"></i></button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-12"><i class="fas fa-user-slash text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No customers found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($customers->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $customers->links() }}</div>@endif
</div>
@endsection
