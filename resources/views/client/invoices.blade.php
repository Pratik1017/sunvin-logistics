@extends('layouts.app')
@section('title', 'Invoices | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    <div class="flex items-center gap-4 mb-8">
      <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center">
        <i class="fas fa-file-invoice-dollar text-primary-600"></i>
      </div>
      <div>
        <h1 class="text-2xl font-bold text-slate-900 font-display">Invoices</h1>
        <p class="text-sm text-slate-500">View and download your billing statements</p>
      </div>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider font-semibold">
              <th class="px-6 py-4">Invoice No</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Total</th>
              <th class="px-6 py-4">Date</th>
              <th class="px-6 py-4 text-center">View</th>
              <th class="px-6 py-4 text-right">Download</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($invoices as $invoice)
              <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $invoice->invoice_number }}</td>
                <td class="px-6 py-4"><x-status-badge :status="$invoice->status" /></td>
                <td class="px-6 py-4 font-semibold text-slate-900">₹{{ number_format($invoice->total_amount, 2) }}</td>
                <td class="px-6 py-4 text-slate-600">{{ $invoice->invoice_date?->format('d M Y') }}</td>
                <td class="px-6 py-4 text-center">
                  <a class="inline-block rounded-lg border border-slate-300 px-3 py-1 text-xs font-semibold hover:border-primary-500 hover:text-primary-600 transition" href="{{ route('client.invoices.show', $invoice) }}">Open</a>
                </td>
                <td class="px-6 py-4 text-right">
                  <a href="{{ route('client.invoices.download', $invoice) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-r from-primary-600 to-accent-600 text-white shadow hover:shadow-lg transition" title="Download PDF">
                    <i class="fas fa-file-pdf"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-6 py-12 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                    <i class="fas fa-receipt text-2xl text-slate-300"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No invoices found</p>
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
