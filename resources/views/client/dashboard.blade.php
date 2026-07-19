@extends('layouts.app')
@section('title', 'Client Dashboard | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex items-center justify-between">
    <div>
        <h1 class="display-font text-3xl font-bold"><span class="text-gradient">Client Portal</span></h1>
        <p class="mt-1 text-sm text-slate-500">Welcome back. Track operations, billing, and pickup activity from one view.</p>
    </div>
    <a href="{{ route('client.book') }}" class="btn-primary magnetic-btn">Book Shipment</a>
</div>

<div class="mt-4 grid gap-3 md:grid-cols-3 xl:grid-cols-5">
    <a href="{{ route('client.shipments') }}" class="premium-card rounded-xl p-4 text-sm font-semibold">Shipment History</a>
    <a href="{{ route('client.invoices') }}" class="premium-card rounded-xl p-4 text-sm font-semibold">Invoices</a>
    <a href="{{ route('client.payments') }}" class="premium-card rounded-xl p-4 text-sm font-semibold">Payments</a>
    <a href="{{ route('tracking', ['tracking_id' => $shipments->first()?->tracking_id]) }}" class="premium-card rounded-xl p-4 text-sm font-semibold">Track Latest Shipment</a>
    <a href="{{ route('client.profile') }}" class="premium-card rounded-xl p-4 text-sm font-semibold">My Profile</a>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
    <article class="premium-card rounded-2xl p-4"><p class="text-xs text-slate-500">Active Shipments</p><p class="mt-1 text-2xl font-bold">{{ $stats['active_shipments'] }}</p></article>
    <article class="premium-card rounded-2xl p-4"><p class="text-xs text-slate-500">Delivered Shipments</p><p class="mt-1 text-2xl font-bold">{{ $stats['delivered_shipments'] }}</p></article>
    <article class="premium-card rounded-2xl p-4"><p class="text-xs text-slate-500">Proof Photos Available</p><p class="mt-1 text-2xl font-bold">{{ $stats['proof_ready'] }}</p></article>
    <article class="premium-card rounded-2xl p-4"><p class="text-xs text-slate-500">Pickup Requests</p><p class="mt-1 text-2xl font-bold">{{ $stats['pickup_requests'] }}</p></article>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <article class="rounded-2xl bg-white p-5 border border-slate-200"><p class="text-sm text-slate-500">Pending Invoices</p><p class="mt-2 text-2xl font-bold">{{ $pendingInvoices }}</p></article>
    <article class="rounded-2xl bg-white p-5 border border-slate-200"><p class="text-sm text-slate-500">Invoice Value</p><p class="mt-2 text-2xl font-bold">INR {{ number_format($invoiceTotal, 2) }}</p></article>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-semibold">System Alerts</h2>
        <ul class="mt-3 space-y-2 text-sm">
            @foreach($systemNotifications as $notice)
                <li class="rounded-lg border px-3 py-2 {{ $notice['level'] === 'warning' ? 'border-amber-200 bg-amber-50 text-amber-900' : ($notice['level'] === 'success' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-sky-200 bg-sky-50 text-sky-900') }}">{{ $notice['message'] }}</li>
            @endforeach
        </ul>
    </div>
    <div class="rounded-2xl border border-rose-200 bg-rose-50 p-5">
        <h2 class="font-semibold text-rose-900">SLA Breach Watch</h2>
        <div class="mt-3 grid gap-2 text-sm text-rose-900">
            <p class="rounded-lg border border-rose-200 bg-white px-3 py-2">Late Deliveries (24h+): <strong>{{ $slaBreaches['lateDeliveries'] }}</strong></p>
            <p class="rounded-lg border border-rose-200 bg-white px-3 py-2">Overdue Invoices: <strong>{{ $slaBreaches['overdueInvoices'] }}</strong></p>
            <p class="rounded-lg border border-rose-200 bg-white px-3 py-2">Pickup Requests Pending 24h+: <strong>{{ $slaBreaches['oldPickupRequests'] }}</strong></p>
        </div>
    </div>
</div>

<div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="flex items-center justify-between gap-3">
        <h2 class="font-semibold">Shipment Notifications</h2>
        <form method="POST" action="{{ route('client.notifications.clear') }}" onsubmit="return confirm('Clear all your notifications?');">
            @csrf
            @method('DELETE')
            <button class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">Clear All</button>
        </form>
    </div>
    <ul class="mt-3 space-y-2 text-sm">
        @forelse($deliveryNotifications as $notification)
            <li class="rounded-lg border border-slate-100 px-3 py-2">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <p class="font-semibold">{{ strtoupper($notification->event_type) }} via {{ strtoupper($notification->channel) }}</p>
                    <form method="POST" action="{{ route('client.notifications.delete', $notification) }}" onsubmit="return confirm('Delete this notification?');">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg border border-red-200 bg-red-50 px-2 py-1 text-xs font-semibold text-red-700">Delete</button>
                    </form>
                </div>
                <p class="text-xs text-slate-600">{{ $notification->message }}</p>
                <p class="mt-1 text-xs text-slate-500">{{ $notification->created_at?->format('d M Y h:i A') }}</p>
            </li>
        @empty
            <li class="text-slate-500">No shipment notifications yet.</li>
        @endforelse
    </ul>
</div>

<div class="mt-6 premium-card rounded-2xl p-4">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold">Recent Shipments</h2>
        <div class="flex items-center gap-2">
            <a href="{{ route('client.dashboard.export', ['queue' => 'recent-shipments', 'format' => 'csv']) }}" class="text-xs font-semibold text-slate-600">CSV</a>
            <a href="{{ route('client.dashboard.export', ['queue' => 'recent-shipments', 'format' => 'pdf']) }}" class="text-xs font-semibold text-slate-600">PDF</a>
        </div>
    </div>
    <div class="mt-3 overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="text-left text-slate-500"><tr><th class="py-2">Tracking ID</th><th>Status</th><th>Proof</th><th>Created</th><th>Download</th></tr></thead>
            <tbody>
                @forelse($shipments as $shipment)
                    @php $lastUpdate = $latestTrackingByShipment[$shipment->id] ?? null; @endphp
                    <tr class="border-t border-slate-100">
                        <td class="py-2">{{ $shipment->tracking_id }}</td>
                        <td><x-status-badge :status="$shipment->status" /></td>
                        <td>
                            @if($shipment->deliveryProof?->photo_path)
                                <a href="{{ asset('storage/' . $shipment->deliveryProof->photo_path) }}" target="_blank" class="text-xs font-semibold text-emerald-700 hover:underline">
                                    View proof photo
                                </a>
                            @elseif($shipment->status === 'delivered')
                                <span class="text-xs text-slate-500">Proof pending</span>
                            @else
                                <span class="text-xs text-slate-500">Not delivered</span>
                            @endif
                        </td>
                        <td>
                            <p>{{ $shipment->created_at?->format('d M Y') }}</p>
                            @if($lastUpdate)
                                <p class="text-xs text-slate-500">{{ strtoupper($lastUpdate->status) }} | {{ $lastUpdate->created_at?->format('d M h:i A') }}</p>
                            @endif
                        </td>
                        <td><a href="{{ route('client.shipments.download', $shipment) }}" class="rounded-lg bg-gradient-to-r from-primary-600 to-accent-600 px-3 py-1 text-xs font-semibold text-white shadow-sm">PDF</a></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-4 text-slate-500">No shipments yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Outstanding Invoices</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('client.dashboard.export', ['queue' => 'outstanding-invoices', 'format' => 'csv']) }}" class="text-xs font-semibold text-slate-600">CSV</a>
                <a href="{{ route('client.dashboard.export', ['queue' => 'outstanding-invoices', 'format' => 'pdf']) }}" class="text-xs font-semibold text-slate-600">PDF</a>
                <a href="{{ route('client.invoices') }}" class="text-xs font-semibold text-primary-600">View all</a>
            </div>
        </div>
        <ul class="space-y-2 text-sm">
            @forelse($outstandingInvoices as $invoice)
                <li class="rounded-lg border border-slate-100 px-3 py-2">
                    <p class="font-semibold">{{ $invoice->invoice_number }} - INR {{ number_format((float) $invoice->total_amount, 2) }}</p>
                    <p class="text-xs text-slate-500">Status: {{ strtoupper($invoice->status) }} | Due: {{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
                </li>
            @empty
                <li class="text-slate-500">No pending invoices.</li>
            @endforelse
        </ul>
    </div>
    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="font-semibold">Recent Pickup Requests</h2>
            <div class="flex items-center gap-2">
                <a href="{{ route('client.dashboard.export', ['queue' => 'recent-pickups', 'format' => 'csv']) }}" class="text-xs font-semibold text-slate-600">CSV</a>
                <a href="{{ route('client.dashboard.export', ['queue' => 'recent-pickups', 'format' => 'pdf']) }}" class="text-xs font-semibold text-slate-600">PDF</a>
                <span class="text-xs text-slate-500">Total: {{ $pickupCount }}</span>
            </div>
        </div>
        <ul class="space-y-2 text-sm">
            @forelse($recentPickupRequests as $pickup)
                <li class="rounded-lg border border-slate-100 px-3 py-2">
                    <div class="flex items-center justify-between"><span>#{{ $pickup->id }}</span><x-status-badge :status="$pickup->status" /></div>
                    <p class="mt-1 text-xs text-slate-500">{{ \Illuminate\Support\Str::limit($pickup->pickup_address, 44) }}</p>
                </li>
            @empty
                <li class="text-slate-500">No pickup requests yet.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="mt-6 max-w-2xl premium-card rounded-2xl p-5">
    <h2 class="font-semibold">Request Pickup</h2>
    <form method="POST" action="{{ route('client.pickup.request') }}" class="mt-3 grid gap-3">
        @csrf
        <input name="pickup_address" class="rounded-xl border border-slate-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20" placeholder="Pickup Address" required>
        <textarea name="notes" class="rounded-xl border border-slate-200 bg-white/80 px-4 py-3 text-sm shadow-sm transition focus:border-primary-400 focus:ring-2 focus:ring-primary-500/20" placeholder="Pickup instructions (optional)"></textarea>
        <button class="btn-primary magnetic-btn">Submit Pickup Request</button>
    </form>
</div>
</div>
@endsection
