@extends('layouts.admin')
@section('title', 'Invoice Management | AGC Xpress')
@section('page_title', 'Invoice Management')
@section('page_subtitle', 'GST billing & invoice tracking')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-indigo-500/10 to-indigo-500/5 flex items-center justify-center"><i class="fas fa-file-invoice-dollar text-indigo-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Invoices</h3><p class="text-xs text-slate-400">{{ $invoices->total() }} total records</p></div>
    </div>
    <a href="{{ route('admin.invoices.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> Create Invoice</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Invoice #</th><th>Customer</th><th>GST %</th><th>Total Amount</th><th>Status</th><th>Action</th><th class="text-right">PDF</th></tr></thead>
      <tbody>
        @forelse($invoices as $invoice)
          <tr>
            <td><span class="font-mono font-bold text-sm">{{ $invoice->invoice_number }}</span></td>
            <td>{{ $invoice->customer?->company_name ?? $invoice->customer?->user?->name ?? '-' }}</td>
            <td>{{ $invoice->gst_percent }}%</td>
            <td class="font-semibold">₹{{ number_format($invoice->total_amount, 2) }}</td>
            <td>
              <form method="POST" action="{{ route('admin.invoices.status', $invoice) }}" class="flex items-center gap-2">
                @csrf
                <select name="status" class="admin-input !w-auto !py-1.5 !text-xs !px-2">
                  @foreach(['draft','issued','paid','overdue','cancelled'] as $s)
                    <option value="{{ $s }}" @selected($invoice->status === $s)>{{ strtoupper($s) }}</option>
                  @endforeach
                </select>
                <button class="admin-btn admin-btn-primary admin-btn-sm">Save</button>
              </form>
            </td>
            <td><a href="{{ route('admin.invoices.show', $invoice) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-eye"></i> View</a></td>
            <td class="text-right"><a href="{{ route('admin.invoices.download', $invoice) }}" class="admin-btn admin-btn-primary admin-btn-sm"><i class="fas fa-download"></i> PDF</a></td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-12"><i class="fas fa-file-invoice text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No invoices found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($invoices->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $invoices->links() }}</div>@endif
</div>
@endsection
