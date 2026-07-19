@extends('layouts.admin')
@section('title', 'Tracking Logs | AGC Xpress')
@section('page_title', 'Tracking Logs')
@section('page_subtitle', 'Shipment movement audit trail')

@section('content')
<div class="admin-card">
  <div class="admin-card-header">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-cyan-500/10 to-cyan-500/5 flex items-center justify-center"><i class="fas fa-route text-cyan-500"></i></div>
      <div><h3 class="font-bold text-slate-800">Tracking History</h3><p class="text-xs text-slate-400">{{ $trackingLogs->total() }} total records</p></div>
    </div>
  </div>
  <div class="overflow-x-auto">
    <table class="admin-table">
      <thead><tr><th>Shipment ID</th><th>Status</th><th>Location</th><th>Remarks</th><th>Timestamp</th></tr></thead>
      <tbody>
        @forelse($trackingLogs as $log)
          <tr>
            <td><span class="font-mono font-semibold text-sm">{{ $log->shipment?->tracking_id ?? '#' . $log->shipment_id }}</span></td>
            <td><x-status-badge :status="$log->status" /></td>
            <td>
              <div class="flex items-center gap-2">
                <i class="fas fa-map-marker-alt text-slate-400 text-xs"></i>
                {{ $log->location ?? '-' }}
              </div>
            </td>
            <td class="max-w-xs truncate text-xs text-slate-500">{{ $log->remarks ?? '-' }}</td>
            <td class="text-xs text-slate-500">{{ $log->created_at?->format('d M Y h:i A') }}</td>
          </tr>
        @empty
          <tr><td colspan="5" class="text-center py-12"><i class="fas fa-route text-3xl text-slate-300 mb-3"></i><p class="text-slate-400 text-sm">No tracking logs found.</p></td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($trackingLogs->hasPages())<div class="px-5 py-4 border-t border-slate-100">{{ $trackingLogs->links() }}</div>@endif
</div>
@endsection
