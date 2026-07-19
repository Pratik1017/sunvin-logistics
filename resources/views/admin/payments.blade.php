@extends('layouts.admin')
@section('title', 'Payment Management | AGC Xpress')
@section('page_title', 'Payment Management')
@section('page_subtitle', 'Transaction tracking & reconciliation')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 flex items-center justify-center"><i class="fas fa-credit-card text-emerald-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Payments</h3><p class="text-xs text-slate-400">{{ $payments->total() }} total records</p></div>
    </div>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Customer</th><th>Type</th><th>Amount</th><th>Reference</th><th>Status</th><th class="text-right">Action</th></tr></thead>
      <tbody>
        @forelse($payments as $payment)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-emerald-500 to-emerald-700 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">₹</div>
                <span>{{ $payment->customer?->company_name ?? $payment->customer?->user?->name ?? '-' }}</span>
              </div>
            </td>
            <td><span class="status-badge badge-info">{{ strtoupper($payment->payment_type) }}</span></td>
            <td class="font-semibold text-slate-800">₹{{ number_format($payment->amount, 2) }}</td>
            <td><span class="font-mono text-xs">{{ $payment->transaction_ref ?? '-' }}</span></td>
            <td>
              <form method="POST" action="{{ route('admin.payments.status', $payment) }}" class="flex items-center gap-2">
                @csrf
                <select name="status" class="admin-input !w-auto !py-1.5 !text-xs !px-2">
                  @foreach(['pending','paid','failed','refunded'] as $s)
                    <option value="{{ $s }}" @selected($payment->status === $s)>{{ strtoupper($s) }}</option>
                  @endforeach
                </select>
                <button class="admin-btn admin-btn-primary admin-btn-sm">Save</button>
              </form>
            </td>
            <td class="text-right">
              <span class="status-badge {{ $payment->status === 'paid' ? 'badge-success' : ($payment->status === 'failed' ? 'badge-danger' : ($payment->status === 'refunded' ? 'badge-warning' : 'badge-neutral')) }}">{{ strtoupper($payment->status) }}</span>
            </td>
          </tr>
        @empty
          <tr><td colspan="6" class="text-center py-12"><i class="fas fa-wallet text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No payments found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($payments->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $payments->links() }}</div>@endif
</div>
@endsection
