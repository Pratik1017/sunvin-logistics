@extends('layouts.admin')
@section('title', 'Shipment Management | AGC Xpress')
@section('page_title', 'Shipment Management')
@section('page_subtitle', 'Track & manage all shipments')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-box text-primary-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Shipments</h3><p class="text-xs text-slate-400">{{ $shipments->total() }} total records</p></div>
    </div>
    <a href="{{ route('admin.shipments.create') }}" class="admin-btn admin-btn-primary"><i class="fas fa-plus"></i> New Shipment</a>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Tracking ID</th><th>Customer</th><th>Driver</th><th>Service</th><th>Status</th><th>Amount</th><th class="text-right">Action</th></tr></thead>
      <tbody>
        @forelse($shipments as $shipment)
          <tr>
            <td><a href="{{ route('admin.shipments.show', $shipment) }}" class="font-mono font-bold text-primary-600 hover:text-primary-700">{{ $shipment->tracking_id }}</a></td>
            <td>{{ $shipment->customer?->user?->name ?? 'N/A' }}</td>
            <td>{{ $shipment->driver?->user?->name ?? 'Unassigned' }}</td>
            <td><span class="status-badge badge-info">{{ strtoupper($shipment->service_type ?? 'N/A') }}</span></td>
            <td><x-status-badge :status="$shipment->status" /></td>
            <td class="font-semibold">₹{{ number_format($shipment->charge_amount ?? 0, 2) }}</td>
            <td class="text-right">
              <div class="flex items-center justify-end gap-2">
                <a href="{{ route('admin.shipments.show', $shipment) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-eye"></i> View</a>
                <a href="{{ route('admin.shipments.edit', $shipment) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-pen"></i></a>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="text-center py-12"><i class="fas fa-box-open text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No shipments found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($shipments->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $shipments->links() }}</div>@endif
</div>
@endsection
