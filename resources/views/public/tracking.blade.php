@extends('layouts.app')
@section('title', 'Track Shipment | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
@php
    $trackingVisual = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/slider/*')))->first();
    $trackingVisualPath = $trackingVisual ? 'assets/images/slider/' . basename($trackingVisual) : null;
@endphp

<section class="reveal grid gap-6 lg:grid-cols-3">
    <div class="lg:col-span-2 rounded-3xl border border-slate-200 bg-white/90 p-6 shadow-sm">
        <span class="section-label">Live Tracking</span>
        <h1 class="display-font mt-4 text-3xl font-bold">Track Shipment In Real Time</h1>
        <p class="mt-1 text-sm text-slate-500">Enter tracking ID in format `AGC-PNQ-000123`.</p>

        <form method="POST" class="mt-4 flex flex-col gap-3 sm:flex-row">
            @csrf
            <input name="tracking_id" class="flex-1 rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="AGC-PNQ-000123" required>
            <button class="rounded-xl bg-slate-900 px-4 py-3 text-sm font-semibold text-white">Track Shipment</button>
        </form>

        <div class="mt-5 rounded-2xl border border-slate-200 bg-slate-50 p-4">
            <p class="text-sm font-semibold text-slate-900">Barcode Validator</p>
            <p class="mt-1 text-xs text-slate-500">Validate barcode token in format `AGC-PNQ-000123|53`.</p>
            <form method="POST" action="{{ route('tracking.barcode.validate') }}" class="mt-3 grid gap-3 md:grid-cols-3">
                @csrf
                <input name="tracking_id" value="{{ old('tracking_id') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Tracking ID" required>
                <input name="barcode_payload" value="{{ old('barcode_payload') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm md:col-span-2" placeholder="Barcode Payload" required>
                <button class="rounded-xl bg-orange-500 px-4 py-3 text-sm font-semibold text-white md:col-span-3">Validate Barcode</button>
            </form>
            @if(!empty($barcodeValidation['valid']))
                <p class="mt-3 text-sm font-semibold text-emerald-700">Barcode token is valid for {{ $barcodeValidation['tracking_id'] }}.</p>
            @endif
        </div>
    </div>
    <div class="image-tile h-52 reveal lg:h-auto" data-tilt>
        @if($trackingVisualPath)
            <img src="{{ asset($trackingVisualPath) }}" alt="Tracking Visual">
        @endif
        <p class="image-caption">Milestone Visibility Engine</p>
    </div>
</section>

@if($shipment)
<div class="mt-6 reveal rounded-2xl border border-slate-200 bg-white p-6">
    <div class="flex items-center justify-between">
        <h2 class="text-lg font-semibold">{{ $shipment->tracking_id }}</h2>
        <x-status-badge :status="$shipment->status" />
    </div>

    <ol class="mt-5 space-y-4">
        @foreach($shipment->trackingLogs as $log)
            <li class="premium-card flex gap-3 rounded-xl p-3">
                <span class="timeline-dot mt-1"></span>
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ strtoupper(str_replace('_', ' ', $log->status)) }}</p>
                    <p class="text-xs text-slate-500">{{ $log->location }} | {{ $log->created_at?->format('d M Y h:i A') }}</p>
                    @if($log->remarks)
                        <p class="text-sm text-slate-600">{{ $log->remarks }}</p>
                    @endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
@endif
</div>
@endsection
