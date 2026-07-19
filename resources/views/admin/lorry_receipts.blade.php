@extends('layouts.admin')
@section('title', 'Lorry Receipts | AGC Xpress')
@section('page_title', 'Lorry Receipts')
@section('page_subtitle', 'LR generation, history & management')

@section('content')
{{-- Stats Row --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="admin-metric-card" style="--card-accent: #0ea5e9; --card-accent-end: #06b6d4;">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-sky-500/10 to-cyan-500/10 flex items-center justify-center">
                <i class="fas fa-file-alt text-sky-500 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-slate-800">{{ \App\Models\LorryReceipt::count() }}</p>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total LRs</p>
            </div>
        </div>
    </div>
    <div class="admin-metric-card" style="--card-accent: #f59e0b; --card-accent-end: #f97316;">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-amber-500/10 to-orange-500/10 flex items-center justify-center">
                <i class="fas fa-pen-square text-amber-500 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-slate-800">{{ \App\Models\LorryReceipt::where('status', 'draft')->count() }}</p>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Drafts</p>
            </div>
        </div>
    </div>
    <div class="admin-metric-card" style="--card-accent: #10b981; --card-accent-end: #059669;">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-emerald-500/10 to-green-500/10 flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-500 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-slate-800">{{ \App\Models\LorryReceipt::where('status', 'final')->count() }}</p>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Finalized</p>
            </div>
        </div>
    </div>
    <div class="admin-metric-card" style="--card-accent: #8b5cf6; --card-accent-end: #7c3aed;">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-violet-500/10 to-purple-500/10 flex items-center justify-center">
                <i class="fas fa-rupee-sign text-violet-500 text-lg"></i>
            </div>
            <div>
                <p class="text-2xl font-extrabold text-slate-800">₹{{ number_format(\App\Models\LorryReceipt::where('status', 'final')->sum('total_amount'), 0) }}</p>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wide">Total Revenue</p>
            </div>
        </div>
    </div>
</div>

{{-- Filters --}}
<div class="admin-card mb-6">
    <div class="admin-card-body">
        <form method="GET" action="{{ route('admin.lorry_receipts.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div>
                <label class="admin-label">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="LR#, Name, Phone, Vehicle..." class="admin-input">
            </div>
            <div>
                <label class="admin-label">Status</label>
                <select name="status" class="admin-input">
                    <option value="">All Status</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                    <option value="final" @selected(request('status') === 'final')>Final</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div>
                <label class="admin-label">Payment Mode</label>
                <select name="payment_mode" class="admin-input">
                    <option value="">All Modes</option>
                    <option value="paid" @selected(request('payment_mode') === 'paid')>Paid</option>
                    <option value="to_pay" @selected(request('payment_mode') === 'to_pay')>To Pay</option>
                    <option value="to_be_billed" @selected(request('payment_mode') === 'to_be_billed')>To Be Billed</option>
                </select>
            </div>
            <div>
                <label class="admin-label">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="admin-input">
            </div>
            <div>
                <label class="admin-label">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="admin-input">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="admin-btn admin-btn-primary flex-1"><i class="fas fa-search"></i> Search</button>
                <a href="{{ route('admin.lorry_receipts.index') }}" class="admin-btn admin-btn-secondary"><i class="fas fa-times"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- LR Table --}}
<div class="admin-card">
    <div class="admin-card-header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-sky-500/10 to-sky-500/5 flex items-center justify-center">
                <i class="fas fa-file-alt text-sky-500"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800">LR History</h3>
                <p class="text-xs text-slate-400">{{ $lorryReceipts->total() }} total records</p>
            </div>
        </div>
        <a href="{{ route('admin.lorry_receipts.create') }}" class="admin-btn admin-btn-primary">
            <i class="fas fa-plus"></i> Generate New LR
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>LR Number</th>
                    <th>Date</th>
                    <th>Route</th>
                    <th>Consignor</th>
                    <th>Consignee</th>
                    <th>Packages</th>
                    <th>Amount</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lorryReceipts as $lr)
                    <tr>
                        <td>
                            <a href="{{ route('admin.lorry_receipts.show', $lr) }}" class="font-mono font-bold text-sm text-sky-600 hover:text-sky-800 transition">
                                {{ $lr->lr_number }}
                            </a>
                        </td>
                        <td class="text-sm">{{ $lr->lr_date->format('d M Y') }}</td>
                        <td>
                            <span class="text-xs font-semibold text-slate-600">{{ $lr->origin }}</span>
                            <i class="fas fa-arrow-right text-[10px] text-slate-300 mx-1"></i>
                            <span class="text-xs font-semibold text-slate-600">{{ $lr->destination }}</span>
                        </td>
                        <td class="text-sm">{{ Str::limit($lr->consignor_name, 20) }}</td>
                        <td class="text-sm">{{ Str::limit($lr->consignee_name, 20) }}</td>
                        <td class="text-sm font-semibold text-center">{{ $lr->no_of_packages }}</td>
                        <td class="font-semibold text-sm">₹{{ number_format($lr->total_amount, 2) }}</td>
                        <td>
                            @php
                                $paymentColors = [
                                    'paid' => 'badge-success',
                                    'to_pay' => 'badge-warning',
                                    'to_be_billed' => 'badge-info',
                                ];
                            @endphp
                            <span class="status-badge {{ $paymentColors[$lr->payment_mode] ?? 'badge-neutral' }}">
                                {{ strtoupper(str_replace('_', ' ', $lr->payment_mode)) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $statusColors = [
                                    'draft' => 'badge-warning',
                                    'final' => 'badge-success',
                                    'cancelled' => 'badge-danger',
                                ];
                            @endphp
                            <span class="status-badge {{ $statusColors[$lr->status] ?? 'badge-neutral' }}">
                                {{ strtoupper($lr->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('admin.lorry_receipts.show', $lr) }}" class="admin-btn admin-btn-secondary admin-btn-sm" title="View / Print">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.lorry_receipts.edit', $lr) }}" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <a href="{{ route('admin.lorry_receipts.download', $lr) }}" class="admin-btn admin-btn-primary admin-btn-sm" title="Download PDF">
                                    <i class="fas fa-download"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.lorry_receipts.duplicate', $lr) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" title="Duplicate" onclick="return confirm('Duplicate this LR?')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.lorry_receipts.destroy', $lr) }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Delete" onclick="return confirm('Delete this LR? This cannot be undone.')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center py-16">
                            <div class="flex flex-col items-center gap-3">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 flex items-center justify-center">
                                    <i class="fas fa-file-alt text-3xl text-slate-300"></i>
                                </div>
                                <p class="text-slate-400 text-sm font-medium">No Lorry Receipts found.</p>
                                <a href="{{ route('admin.lorry_receipts.create') }}" class="admin-btn admin-btn-primary">
                                    <i class="fas fa-plus"></i> Generate First LR
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($lorryReceipts->hasPages())
        <div class="px-5 py-4 border-t border-slate-100">
            {{ $lorryReceipts->links() }}
        </div>
    @endif
</div>
@endsection
