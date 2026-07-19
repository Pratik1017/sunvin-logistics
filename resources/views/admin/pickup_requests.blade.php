@extends('layouts.admin')
@section('title', 'Pickup Requests | AGC Xpress')
@section('page_title', 'Pickup Requests')
@section('page_subtitle', 'Manage pickup scheduling & approvals')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-violet-500/10 to-violet-500/5 flex items-center justify-center"><i class="fas fa-truck-loading text-violet-500"></i></div>
      <div><h3 class="font-bold text-slate-800">All Pickup Requests</h3><p class="text-xs text-slate-400">{{ $pickupRequests->total() }} total records</p></div>
    </div>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Customer</th><th>Pickup Address</th><th>Requested At</th><th>Current Status</th><th class="text-right">Update Status</th></tr></thead>
      <tbody>
        @forelse($pickupRequests as $pickupRequest)
          <tr>
            <td>
              <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-violet-500 to-violet-700 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                  {{ strtoupper(substr($pickupRequest->customer?->user?->name ?? $pickupRequest->customer?->company_name ?? '?', 0, 1)) }}
                </div>
                <span class="font-semibold text-sm">{{ $pickupRequest->customer?->company_name ?? ('Customer #' . $pickupRequest->customer_id) }}</span>
              </div>
            </td>
            <td class="max-w-xs">
              <div class="flex items-start gap-2">
                <i class="fas fa-map-marker-alt text-slate-400 text-xs mt-1 flex-shrink-0"></i>
                <span class="text-sm">{{ $pickupRequest->pickup_address }}</span>
              </div>
            </td>
            <td class="text-xs text-slate-500">{{ $pickupRequest->requested_at?->format('d M Y h:i A') }}</td>
            <td><x-status-badge :status="$pickupRequest->status" /></td>
            <td>
              <form method="POST" action="{{ route('admin.pickup_requests.status', $pickupRequest) }}" class="flex items-center justify-end gap-2">
                @csrf
                <select name="status" class="admin-input !w-auto !py-1.5 !text-xs !px-2">
                  @foreach(['pending','approved','assigned','completed','rejected'] as $state)
                    <option value="{{ $state }}" @selected($pickupRequest->status === $state)>{{ strtoupper($state) }}</option>
                  @endforeach
                </select>
                <button class="admin-btn admin-btn-primary admin-btn-sm">Save</button>
              </form>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-12"><i class="fas fa-inbox text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No pickup requests found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($pickupRequests->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $pickupRequests->links() }}</div>@endif
</div>
@endsection
