@extends('layouts.admin')
@section('title', 'Admin Dashboard | AGC Xpress')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Operations overview & control tower')

@section('page_styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
@endsection

@section('content')
@php
  $canManageDrivers = $abilities['manage_drivers'] ?? false;
  $canManageInvoices = $abilities['manage_invoices'] ?? false;
  $canManagePayments = $abilities['manage_payments'] ?? false;
  $canManagePickupRequests = $abilities['manage_pickup_requests'] ?? false;
  $canViewTrackingLogs = $abilities['view_tracking_logs'] ?? false;
  $canManageBlog = $abilities['manage_blog'] ?? false;
@endphp

{{-- Metrics Grid --}}
<div class="grid gap-4 grid-cols-1 sm:grid-cols-2 xl:grid-cols-4">
  <div class="admin-metric-card" style="--card-accent: #FF6B00; --card-accent-end: #fbbf24;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Shipments</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ number_format($metrics['total_shipments']) }}</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center">
        <i class="fas fa-box text-primary-500 text-lg"></i>
      </div>
    </div>
  </div>

  @if($canManagePayments)
  <div class="admin-metric-card" style="--card-accent: #10b981; --card-accent-end: #34d399;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Revenue</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">₹{{ number_format($metrics['revenue'], 0) }}</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500/10 to-emerald-500/5 flex items-center justify-center">
        <i class="fas fa-indian-rupee-sign text-emerald-500 text-lg"></i>
      </div>
    </div>
  </div>
  @endif

  <div class="admin-metric-card" style="--card-accent: #3b82f6; --card-accent-end: #60a5fa;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Delivery Success</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $metrics['delivery_success_rate'] }}<span class="text-lg">%</span></p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-500/10 to-blue-500/5 flex items-center justify-center">
        <i class="fas fa-chart-pie text-blue-500 text-lg"></i>
      </div>
    </div>
  </div>

  <div class="admin-metric-card" style="--card-accent: #f59e0b; --card-accent-end: #fbbf24;">
    <div class="flex items-center justify-between">
      <div>
        <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Potential Delays</p>
        <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $metrics['delays'] }}</p>
      </div>
      <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-amber-500/10 to-amber-500/5 flex items-center justify-center">
        <i class="fas fa-clock text-amber-500 text-lg"></i>
      </div>
    </div>
  </div>
</div>

{{-- Alert Cards --}}
<div class="mt-4 grid gap-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-3">
  @if($canManageDrivers)
  <div class="flex items-center gap-4 rounded-2xl border border-amber-200 bg-amber-50 p-5">
    <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center flex-shrink-0">
      <i class="fas fa-exclamation-triangle text-amber-600"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-amber-900">{{ $metrics['unassigned_shipments'] }}</p>
      <p class="text-xs font-semibold text-amber-700">Unassigned Shipments</p>
    </div>
  </div>
  @endif

  <div class="flex items-center gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
      <i class="fas fa-camera text-emerald-600"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-emerald-900">{{ $metrics['proof_pending_deliveries'] }}</p>
      <p class="text-xs font-semibold text-emerald-700">Missing Proof Photos</p>
    </div>
  </div>

  <div class="flex items-center gap-4 rounded-2xl border border-red-200 bg-red-50 p-5">
    <div class="w-10 h-10 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
      <i class="fas fa-bolt text-red-600"></i>
    </div>
    <div>
      <p class="text-2xl font-bold text-red-900">{{ $metrics['delivery_exceptions'] }}</p>
      <p class="text-xs font-semibold text-red-700">Delivery Exceptions</p>
    </div>
  </div>
</div>

{{-- Notifications & SLA Grid --}}
<div class="mt-6 grid gap-5 lg:grid-cols-2">
  {{-- Notifications --}}
  <div class="admin-card">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-bell text-primary-500 mr-2"></i>Notifications Center</h3>
    </div>
    <div class="admin-card-body">
      <div class="space-y-2">
        @foreach($notifications as $notice)
          <div class="flex items-start gap-3 rounded-lg px-3 py-2.5 text-sm {{ $notice['level'] === 'warning' ? 'bg-amber-50 text-amber-900 border border-amber-100' : ($notice['level'] === 'success' ? 'bg-emerald-50 text-emerald-900 border border-emerald-100' : 'bg-sky-50 text-sky-900 border border-sky-100') }}">
            <i class="fas {{ $notice['level'] === 'warning' ? 'fa-exclamation-circle text-amber-500' : ($notice['level'] === 'success' ? 'fa-check-circle text-emerald-500' : 'fa-info-circle text-sky-500') }} mt-0.5 flex-shrink-0"></i>
            <span>{{ $notice['message'] }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </div>

  {{-- SLA Breach --}}
  <div class="admin-card border-red-200">
    <div class="admin-card-header bg-red-50">
      <h3 class="font-bold text-red-800 text-sm"><i class="fas fa-shield-alt text-red-500 mr-2"></i>SLA Breach Watch</h3>
    </div>
    <div class="admin-card-body">
      <div class="grid gap-3 sm:grid-cols-2">
        <div class="rounded-xl bg-white border border-red-100 p-4 text-center">
          <p class="text-2xl font-extrabold text-red-700">{{ $slaBreaches['pickupDelayed'] }}</p>
          <p class="text-xs font-semibold text-red-500 mt-1">Late Pickup Starts</p>
        </div>
        <div class="rounded-xl bg-white border border-red-100 p-4 text-center">
          <p class="text-2xl font-extrabold text-red-700">{{ $slaBreaches['longInTransit'] }}</p>
          <p class="text-xs font-semibold text-red-500 mt-1">In-Transit Over 48h</p>
        </div>
        <div class="rounded-xl bg-white border border-red-100 p-4 text-center">
          <p class="text-2xl font-extrabold text-red-700">{{ $slaBreaches['pendingPickupRequests'] }}</p>
          <p class="text-xs font-semibold text-red-500 mt-1">Pending Pickups >24h</p>
        </div>
        <div class="rounded-xl bg-white border border-red-100 p-4 text-center">
          <p class="text-2xl font-extrabold text-red-700">{{ $slaBreaches['deliveryExceptions'] }}</p>
          <p class="text-xs font-semibold text-red-500 mt-1">Exceptions Open</p>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Shipment Notifications --}}
<div class="mt-6 admin-card">
  <div class="admin-card-header">
    <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-satellite-dish text-primary-500 mr-2"></i>Shipment Notifications</h3>
    <form method="POST" action="{{ route('admin.notifications.clear') }}" onsubmit="return confirm('Clear all your notifications?');">
      @csrf @method('DELETE')
      <button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-trash-alt"></i> <span class="hidden sm:inline">Clear All</span></button>
    </form>
  </div>
  <div class="admin-card-body">
    <div class="space-y-2 max-h-64 overflow-y-auto">
      @forelse($deliveryNotifications as $notification)
        <div class="flex items-start justify-between gap-3 rounded-lg border border-slate-100 bg-slate-50/50 px-4 py-3">
          <div class="min-w-0">
            <p class="text-xs font-bold text-slate-700">{{ strtoupper($notification->event_type) }} <span class="text-slate-400 font-normal">via {{ strtoupper($notification->channel) }}</span></p>
            <p class="text-xs text-slate-600 mt-1 truncate">{{ $notification->message }}</p>
            <p class="text-[10px] text-slate-400 mt-1">{{ $notification->created_at?->format('d M Y h:i A') }}</p>
          </div>
          <form method="POST" action="{{ route('admin.notifications.delete', $notification) }}" onsubmit="return confirm('Delete?');">
            @csrf @method('DELETE')
            <button class="admin-btn admin-btn-danger admin-btn-sm"><i class="fas fa-times"></i></button>
          </form>
        </div>
      @empty
        <div class="text-center py-8 text-slate-400">
          <i class="fas fa-bell-slash text-2xl mb-2"></i>
          <p class="text-sm">No shipment notifications yet.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>

{{-- Revenue Chart --}}
@if($canManagePayments)
<div class="mt-6 admin-card">
  <div class="admin-card-header">
    <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-chart-area text-primary-500 mr-2"></i>Revenue Trend</h3>
    <a href="{{ route('admin.analytics') }}" class="admin-btn admin-btn-secondary admin-btn-sm">
      Analytics <i class="fas fa-arrow-right text-[10px]"></i>
    </a>
  </div>
  <div class="admin-card-body">
    <div id="revenueChartData" class="hidden" data-labels='@json($revenueTrend["labels"])' data-values='@json($revenueTrend["data"])'></div>
    <div class="h-72"><canvas id="revenueChart"></canvas></div>
  </div>
</div>
@endif

{{-- Priority Queues --}}
@if($canManageDrivers || $canManageInvoices)
<div class="mt-6 grid gap-5 lg:grid-cols-2">
  @if($canManageDrivers)
  <div class="admin-card">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-user-slash text-amber-500 mr-2"></i>Unassigned Shipments</h3>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.dashboard.export', ['queue' => 'unassigned-shipments', 'format' => 'csv']) }}" class="admin-btn admin-btn-secondary admin-btn-sm">CSV</a>
        <a href="{{ route('admin.shipments.index') }}" class="admin-btn admin-btn-primary admin-btn-sm">Manage</a>
      </div>
    </div>
    <div class="admin-card-body">
      <div class="space-y-3">
        @forelse($priorityQueues['unassignedShipments'] as $shipment)
          <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4">
            <div class="flex items-center justify-between">
              <p class="font-bold text-sm text-slate-800">{{ $shipment->tracking_id }}</p>
              <span class="status-badge badge-warning">{{ strtoupper($shipment->service_type ?? 'N/A') }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">Customer: {{ $shipment->customer?->user?->name ?? 'N/A' }}</p>
            <form method="POST" action="{{ route('admin.dashboard.assign_driver') }}" class="mt-3 flex flex-wrap items-center gap-2">
              @csrf
              <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
              <select name="driver_id" class="admin-input flex-1 min-w-0 !py-2 !text-xs" required>
                <option value="">Assign driver...</option>
                @foreach($availableDrivers as $driver)
                  <option value="{{ $driver->id }}">{{ $driver->user?->name ?? 'Driver #' . $driver->id }}</option>
                @endforeach
              </select>
              <button class="admin-btn admin-btn-primary admin-btn-sm">Assign</button>
            </form>
          </div>
        @empty
          <div class="text-center py-6 text-slate-400">
            <i class="fas fa-check-double text-2xl mb-2"></i>
            <p class="text-sm">All shipments are assigned!</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>
  @endif

  @if($canManageInvoices)
  <div class="admin-card">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-file-invoice text-red-500 mr-2"></i>Overdue Invoices</h3>
      <div class="flex items-center gap-2">
        <a href="{{ route('admin.dashboard.export', ['queue' => 'overdue-invoices', 'format' => 'csv']) }}" class="admin-btn admin-btn-secondary admin-btn-sm">CSV</a>
        <a href="{{ route('admin.invoices') }}" class="admin-btn admin-btn-primary admin-btn-sm">Open</a>
      </div>
    </div>
    <div class="admin-card-body">
      <div class="space-y-3">
        @forelse($priorityQueues['overdueInvoices'] as $invoice)
          <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4">
            <div class="flex items-center justify-between">
              <p class="font-bold text-sm text-slate-800">{{ $invoice->invoice_number }}</p>
              <span class="text-sm font-bold text-red-600">₹{{ number_format((float) $invoice->total_amount, 2) }}</span>
            </div>
            <p class="text-xs text-slate-500 mt-1">{{ $invoice->customer?->user?->name ?? 'N/A' }} · Due: {{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
          </div>
        @empty
          <div class="text-center py-6 text-slate-400">
            <i class="fas fa-thumbs-up text-2xl mb-2"></i>
            <p class="text-sm">No overdue invoices.</p>
          </div>
        @endforelse
      </div>
    </div>
  </div>
  @endif
</div>
@endif

{{-- Delivery Exceptions --}}
@if($canManageDrivers)
<div class="mt-6 admin-card">
  <div class="admin-card-header">
    <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-bolt text-red-500 mr-2"></i>Delivery Exceptions Queue</h3>
    <div class="flex items-center gap-2">
      <a href="{{ route('admin.dashboard.export', ['queue' => 'delivery-exceptions', 'format' => 'csv']) }}" class="admin-btn admin-btn-secondary admin-btn-sm">CSV</a>
      <a href="{{ route('admin.shipments.index') }}" class="admin-btn admin-btn-primary admin-btn-sm">Review</a>
    </div>
  </div>
  <div class="admin-card-body">
    <div class="space-y-3">
      @forelse($priorityQueues['deliveryExceptions'] as $shipment)
        <div class="rounded-xl border border-red-100 bg-red-50/30 p-4">
          <div class="flex items-center justify-between">
            <p class="font-bold text-sm text-slate-800">{{ $shipment->tracking_id }}</p>
            <span class="status-badge badge-danger">EXCEPTION</span>
          </div>
          <p class="text-xs text-slate-500 mt-1">Customer: {{ $shipment->customer?->user?->name ?? 'N/A' }} · Driver: {{ $shipment->driver?->user?->name ?? 'N/A' }}</p>
          <form method="POST" action="{{ route('admin.dashboard.assign_driver') }}" class="mt-3 flex flex-wrap items-center gap-2">
            @csrf
            <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
            <select name="driver_id" class="admin-input flex-1 min-w-0 !py-2 !text-xs" required>
              <option value="">Reassign driver...</option>
              @foreach($availableDrivers as $driver)
                <option value="{{ $driver->id }}">{{ $driver->user?->name ?? 'Driver #' . $driver->id }}</option>
              @endforeach
            </select>
            <button class="admin-btn admin-btn-primary admin-btn-sm">Reassign</button>
          </form>
        </div>
      @empty
        <div class="text-center py-6 text-slate-400">
          <i class="fas fa-shield-check text-2xl mb-2"></i>
          <p class="text-sm">No delivery exceptions.</p>
        </div>
      @endforelse
    </div>
  </div>
</div>
@endif

{{-- Recent Activity Grid --}}
@if($canViewTrackingLogs || $canManagePickupRequests)
<div class="mt-6 grid gap-5 lg:grid-cols-2">
  @if($canViewTrackingLogs)
  <div class="admin-card">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-history text-blue-500 mr-2"></i>Recent Shipments</h3>
      <a href="{{ route('admin.dashboard.export', ['queue' => 'recent-shipments', 'format' => 'csv']) }}" class="admin-btn admin-btn-secondary admin-btn-sm">Export CSV</a>
    </div>
    <div class="admin-card-body">
      <div class="space-y-2">
        @forelse($recentShipments as $shipment)
          <div class="flex items-center justify-between rounded-lg border border-slate-100 px-4 py-3">
            <div class="min-w-0">
              <p class="font-semibold text-sm text-slate-800">{{ $shipment->tracking_id }}</p>
              <p class="text-xs text-slate-500 truncate">{{ $shipment->customer?->user?->name ?? 'N/A' }} · {{ $shipment->driver?->user?->name ?? 'Unassigned' }}</p>
            </div>
            <x-status-badge :status="$shipment->status" />
          </div>
        @empty
          <p class="text-sm text-slate-400 text-center py-4">No recent shipments.</p>
        @endforelse
      </div>
    </div>
  </div>
  @endif

  @if($canManagePickupRequests)
  <div class="admin-card">
    <div class="admin-card-header">
      <h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-truck-loading text-purple-500 mr-2"></i>Recent Pickups</h3>
      <a href="{{ route('admin.dashboard.export', ['queue' => 'recent-pickups', 'format' => 'csv']) }}" class="admin-btn admin-btn-secondary admin-btn-sm">Export CSV</a>
    </div>
    <div class="admin-card-body">
      <div class="space-y-2">
        @forelse($recentPickups as $pickup)
          <div class="flex items-center justify-between rounded-lg border border-slate-100 px-4 py-3">
            <div class="min-w-0">
              <p class="font-semibold text-sm text-slate-800">#{{ $pickup->id }} {{ \Illuminate\Support\Str::limit($pickup->pickup_address, 30) }}</p>
              <p class="text-xs text-slate-500 truncate">{{ $pickup->customer?->user?->name ?? 'N/A' }} · {{ $pickup->requested_at?->format('d M h:i A') ?? '-' }}</p>
            </div>
            <x-status-badge :status="$pickup->status" />
          </div>
        @empty
          <p class="text-sm text-slate-400 text-center py-4">No pickup requests.</p>
        @endforelse
      </div>
    </div>
  </div>
  @endif
</div>
@endif

@if($canManagePayments)
<script>
window.addEventListener('DOMContentLoaded', function () {
  const chartData = document.getElementById('revenueChartData');
  if (!chartData) return;
  const checkChart = setInterval(function() {
    if (typeof Chart !== 'undefined') {
      clearInterval(checkChart);
      const labels = JSON.parse(chartData.dataset.labels || '[]');
      const values = JSON.parse(chartData.dataset.values || '[]');
      window.renderRevenueChart('revenueChart', labels, values);
    }
  }, 100);
});
</script>
@endif
@endsection
