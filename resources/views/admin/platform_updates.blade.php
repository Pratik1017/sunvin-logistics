@extends('layouts.admin')
@section('title', 'API & Feature Updates | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<section class="rounded-3xl border border-slate-200 bg-white/90 p-6">
    <span class="section-label">Admin Insights</span>
    <h1 class="display-font mt-4 text-3xl font-bold text-slate-900">API & Feature Updates</h1>
    <p class="mt-1 text-sm text-slate-600">Central overview of delivered APIs and platform capabilities.</p>
    <p class="mt-1 text-xs text-slate-500">Generated: {{ $generatedAt->format('d M Y h:i A') }}</p>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">API Changes</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ count($apiChanges) }} endpoints</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[980px] text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-3 py-3">Method</th>
                    <th class="px-3 py-3">Endpoint</th>
                    <th class="px-3 py-3">Route Name</th>
                    <th class="px-3 py-3">Scope</th>
                    <th class="px-3 py-3">Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($apiChanges as $change)
                    <tr class="border-b border-slate-100">
                        <td class="px-3 py-3">
                            <span class="rounded px-2 py-1 text-xs font-bold {{ $change['method'] === 'DELETE' ? 'bg-red-100 text-red-700' : ($change['method'] === 'POST' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700') }}">{{ $change['method'] }}</span>
                        </td>
                        <td class="px-3 py-3 font-mono text-xs text-slate-800">{{ $change['endpoint'] }}</td>
                        <td class="px-3 py-3 font-mono text-xs text-slate-600">{{ $change['route_name'] }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $change['scope'] }}</td>
                        <td class="px-3 py-3 text-slate-700">{{ $change['description'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Notification Updates</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">Live Status</span>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-xl border border-slate-200 bg-slate-50 p-3"><p class="text-xs text-slate-500">Total</p><p class="mt-1 text-xl font-bold text-slate-900">{{ $notificationSummary['total'] }}</p></article>
        <article class="rounded-xl border border-amber-200 bg-amber-50 p-3"><p class="text-xs text-amber-700">Queued</p><p class="mt-1 text-xl font-bold text-amber-900">{{ $notificationSummary['queued'] }}</p></article>
        <article class="rounded-xl border border-emerald-200 bg-emerald-50 p-3"><p class="text-xs text-emerald-700">Sent</p><p class="mt-1 text-xl font-bold text-emerald-900">{{ $notificationSummary['sent'] }}</p></article>
        <article class="rounded-xl border border-rose-200 bg-rose-50 p-3"><p class="text-xs text-rose-700">Failed</p><p class="mt-1 text-xl font-bold text-rose-900">{{ $notificationSummary['failed'] }}</p></article>
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="text-sm font-semibold text-slate-900">Channel Distribution</h3>
            <ul class="mt-2 space-y-1 text-sm text-slate-700">
                <li>Email: <strong>{{ $channelSummary['email'] ?? 0 }}</strong></li>
                <li>SMS: <strong>{{ $channelSummary['sms'] ?? 0 }}</strong></li>
                <li>WhatsApp: <strong>{{ $channelSummary['whatsapp'] ?? 0 }}</strong></li>
            </ul>
        </div>

        <div class="rounded-xl border border-slate-200 p-4">
            <h3 class="text-sm font-semibold text-slate-900">Email Configuration</h3>
            <ul class="mt-2 space-y-1 text-sm text-slate-700">
                <li>Mailer: <strong>{{ strtoupper($emailConfig['mailer']) }}</strong></li>
                <li>From Email: <strong>{{ $emailConfig['from_address'] }}</strong></li>
                <li>From Name: <strong>{{ $emailConfig['from_name'] }}</strong></li>
                <li>SMTP Host: <strong>{{ $emailConfig['smtp_host'] ?: '-' }}</strong></li>
                <li>SMTP Port: <strong>{{ $emailConfig['smtp_port'] ?: '-' }}</strong></li>
            </ul>
            @if($emailConfig['mailer'] === 'log')
                <p class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800">Emails are currently logged only (not sent to actual inboxes).</p>
            @endif
        </div>
    </div>

    <div class="mt-4 rounded-xl border border-slate-200 p-4">
        <h3 class="text-sm font-semibold text-slate-900">Recent Notification Activity</h3>
        <div class="mt-2 overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                        <th class="px-2 py-2">Event</th>
                        <th class="px-2 py-2">Channel</th>
                        <th class="px-2 py-2">Status</th>
                        <th class="px-2 py-2">Recipient</th>
                        <th class="px-2 py-2">Updated</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentNotificationUpdates as $item)
                        <tr class="border-b border-slate-100">
                            <td class="px-2 py-2 text-slate-800">{{ strtoupper($item->event_type) }}</td>
                            <td class="px-2 py-2 text-slate-700">{{ strtoupper($item->channel) }}</td>
                            <td class="px-2 py-2 text-slate-700">{{ strtoupper($item->status) }}</td>
                            <td class="px-2 py-2 text-slate-700">{{ $item->user?->email ?? 'N/A' }}</td>
                            <td class="px-2 py-2 text-slate-500">{{ $item->updated_at?->format('d M Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-2 py-4 text-slate-500">No notification activity found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Recent Data Changes</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ $recentDataChanges->count() }} records</span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[900px] text-left text-sm">
            <thead>
                <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                    <th class="px-2 py-2">Module</th>
                    <th class="px-2 py-2">Record</th>
                    <th class="px-2 py-2">Change Type</th>
                    <th class="px-2 py-2">Changed At</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentDataChanges as $change)
                    <tr class="border-b border-slate-100">
                        <td class="px-2 py-2 text-slate-800">{{ $change['module'] }}</td>
                        <td class="px-2 py-2 text-slate-700">{{ $change['record'] }}</td>
                        <td class="px-2 py-2">
                            <span class="rounded px-2 py-1 text-xs font-semibold {{ $change['change_type'] === 'Created' ? 'bg-emerald-100 text-emerald-700' : 'bg-sky-100 text-sky-700' }}">{{ $change['change_type'] }}</span>
                        </td>
                        <td class="px-2 py-2 text-slate-500">{{ optional($change['changed_at'])->format('d M Y h:i A') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-2 py-4 text-slate-500">No data changes available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

<section class="mt-6 rounded-2xl border border-slate-200 bg-white p-5">
    <div class="mb-3 flex items-center justify-between gap-3">
        <h2 class="text-lg font-bold text-slate-900">Feature Status</h2>
        <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">{{ count($featureUpdates) }} features</span>
    </div>

    <div class="grid gap-3">
        @foreach($featureUpdates as $feature)
            <article class="rounded-xl border border-slate-200 p-4">
                <div class="flex flex-wrap items-start justify-between gap-2">
                    <h3 class="text-base font-semibold text-slate-900">{{ $feature['feature'] }}</h3>
                    <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $feature['status'] === 'Live' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">{{ $feature['status'] }}</span>
                </div>
                <p class="mt-1 text-sm text-slate-600"><span class="font-semibold text-slate-700">Admin Location:</span> {{ $feature['panel'] }}</p>
                <p class="mt-1 text-sm text-slate-700">{{ $feature['details'] }}</p>
            </article>
        @endforeach
    </div>
</section>
</div>
@endsection
