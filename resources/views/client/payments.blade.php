@extends('layouts.app')
@section('title', 'Payments | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    <div class="flex items-center gap-4 mb-8">
      <div class="w-12 h-12 rounded-xl bg-emerald-100 flex items-center justify-center">
        <i class="fas fa-credit-card text-emerald-600"></i>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-slate-900 font-display">Payment History</h1>
        <p class="text-sm text-slate-500">Track all your processed payments</p>
      </div>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider font-semibold">
              <th class="px-6 py-4">Type</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Amount</th>
              <th class="px-6 py-4">Reference</th>
              <th class="px-6 py-4">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($payments as $payment)
              <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 font-semibold text-slate-800">{{ strtoupper($payment->payment_type) }}</td>
                <td class="px-6 py-4"><x-status-badge :status="$payment->status" /></td>
                <td class="px-6 py-4 font-bold text-slate-900">₹{{ number_format($payment->amount, 2) }}</td>
                <td class="px-6 py-4 font-mono text-sm text-slate-600">{{ $payment->transaction_ref ?? '-' }}</td>
                <td class="px-6 py-4 text-sm text-slate-500">{{ $payment->created_at?->format('d M Y') ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                    <i class="fas fa-money-check-alt text-2xl text-slate-300"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No payments found</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
