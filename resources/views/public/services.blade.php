@extends('layouts.app')
@section('title', 'Services | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
@php
    $serviceImages = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/service/*')))
        ->map(fn ($path) => 'assets/images/service/' . basename($path))
        ->values();
    $cards = [
        ['title' => 'Local Delivery', 'text' => 'Hyperlocal operations with fast SLA dispatch controls.', 'kpi' => 'Same-Day Lanes', 'slug' => 'local-delivery'],
        ['title' => 'Intercity Delivery', 'text' => 'Predictable lane planning across major city corridors.', 'kpi' => 'Time Slot Accuracy', 'slug' => 'intercity-delivery'],
        ['title' => 'Interstate Delivery', 'text' => 'Long-haul cargo with strong hub-to-hub governance.', 'kpi' => 'Regional Coverage', 'slug' => 'interstate-delivery'],
        ['title' => 'Warehousing', 'text' => 'Scanning, sorting, inventory controls, and outbound scheduling.', 'kpi' => 'Scan-Driven Precision', 'slug' => 'warehousing'],
        ['title' => 'B2B Logistics', 'text' => 'Enterprise cargo movement for distribution networks.', 'kpi' => 'Business Freight', 'slug' => 'b2b-logistics'],
        ['title' => 'International Logistics', 'text' => 'Cross-border shipping support for global expansion.', 'kpi' => 'Global Reach', 'slug' => 'international-logistics'],
        ['title' => '3PL Logistics', 'text' => 'Integrated fulfilment and movement ecosystem support.', 'kpi' => 'End-to-End Ops', 'slug' => 'third-party-logistics'],
    ];
@endphp

<section class="reveal rounded-3xl border border-slate-200 bg-white/85 p-7">
    <span class="section-label">Service Excellence</span>
    <h1 class="display-font mt-4 text-4xl font-bold text-slate-900">Logistics Services Built For Performance</h1>
    <p class="mt-3 max-w-3xl text-sm text-slate-600">Each service is mapped to your business outcomes: faster transit, lower delays, cleaner billing, and stronger customer confidence.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">Get Enterprise Quote</a>
        <a href="{{ route('contact') }}" class="btn-ghost">Business Enquiry</a>
    </div>
</section>

<section class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
    @foreach($cards as $index => $card)
        <article class="premium-card reveal rounded-2xl p-6">
            @if($serviceImages->get($index))
                <div class="image-tile mb-4 h-44"><img src="{{ asset($serviceImages->get($index)) }}" alt="{{ $card['title'] }}"></div>
            @endif
            <h2 class="display-font text-2xl font-bold">{{ $card['title'] }}</h2>
            <p class="mt-2 text-sm text-slate-600">{{ $card['text'] }}</p>
            <p class="mt-4 inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-sky-800">{{ $card['kpi'] }}</p>
            <div class="mt-4">
                <a href="{{ route('services.detail', $card['slug']) }}" class="text-sm font-semibold text-sky-800">View Service Details</a>
            </div>
        </article>
    @endforeach
</section>

<section class="mt-10 reveal story-panel p-8">
    <h3 class="display-font text-3xl font-bold">Need A Customized Freight Program?</h3>
    <p class="mt-2 text-slate-100">Our team can design dedicated routing, billing cadence, and shipment governance for your industry vertical.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">Request Custom Quote</a>
        <a href="{{ route('tracking') }}" class="btn-ghost">Track Existing Shipment</a>
    </div>
</section>
</div>
@endsection
