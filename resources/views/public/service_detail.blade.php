@extends('layouts.app')
@section('title', $serviceData['title'] . ' | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
@php
    $serviceImages = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/service/*')))
        ->map(fn ($path) => 'assets/images/service/' . basename($path))
        ->values();
    $imageIndexMap = [
        'local-delivery' => 0,
        'intercity-delivery' => 1,
        'interstate-delivery' => 2,
        'warehousing' => 3,
        'b2b-logistics' => 4,
        'international-logistics' => 5,
        'third-party-logistics' => 6,
    ];
    $heroImage = $serviceImages->get($imageIndexMap[$serviceKey] ?? 0) ?? $serviceImages->first();
@endphp

<section class="reveal grid gap-6 lg:grid-cols-2 lg:items-center">
    <div class="story-panel p-8">
        <span class="section-label">Service Detail</span>
        <h1 class="display-font mt-4 text-4xl font-bold">{{ $serviceData['title'] }}</h1>
        <p class="mt-3 text-slate-100">{{ $serviceData['subtitle'] }}</p>
        <p class="mt-3 text-sm text-slate-200">{{ $serviceData['overview'] }}</p>
        <div class="mt-5 flex flex-wrap gap-3">
            <a href="{{ route('quote') }}" class="btn-primary">Request Quote</a>
            <a href="{{ route('contact') }}" class="btn-ghost">Business Enquiry</a>
        </div>
    </div>
    <div class="image-tile h-80 reveal" data-tilt>
        @if($heroImage)
            <img src="{{ asset($heroImage) }}" alt="{{ $serviceData['title'] }}">
        @endif
        <p class="image-caption">{{ $serviceData['title'] }} | AGC XPRESS</p>
    </div>
</section>

<section class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach($serviceData['kpis'] as $kpi)
        <article class="metric-tile reveal">
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ $kpi['label'] }}</p>
            <p class="mt-2 text-2xl font-bold text-slate-900" data-animate-number>{{ $kpi['value'] }}</p>
        </article>
    @endforeach
</section>

<section class="mt-8 grid gap-4 md:grid-cols-2">
    @foreach($serviceData['features'] as $feature)
        <article class="premium-card reveal rounded-2xl p-5">
            <p class="text-sm font-semibold text-slate-900">{{ $feature }}</p>
        </article>
    @endforeach
</section>

<section class="mt-10 reveal rounded-3xl border border-slate-200 bg-white p-6 lg:p-8">
    <span class="section-label">How It Works</span>
    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-4">
        @foreach($serviceData['process'] as $index => $step)
            <article class="premium-card rounded-2xl p-5">
                <p class="text-xs font-bold uppercase tracking-wide text-primary-600">Step {{ str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}</p>
                <h3 class="mt-2 text-base font-bold text-slate-900">{{ $step['title'] }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $step['desc'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="mt-10 reveal rounded-3xl border border-slate-200 bg-white p-6 lg:p-8">
    <span class="section-label">Use Cases</span>
    <div class="mt-5 grid gap-4 md:grid-cols-2">
        @foreach($serviceData['use_cases'] as $case)
            <article class="premium-card rounded-2xl p-5">
                <h3 class="text-base font-bold text-slate-900">{{ $case['title'] }}</h3>
                <p class="mt-2 text-sm text-slate-600">{{ $case['desc'] }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="mt-10 reveal rounded-3xl border border-slate-200 bg-white p-6 lg:p-8">
    <span class="section-label">FAQs</span>
    <div class="mt-5 space-y-3">
        @foreach($serviceData['faqs'] as $faq)
            <article class="faq-item" data-faq-item>
                <button class="faq-trigger" data-faq-trigger>{{ $faq['q'] }}<span class="faq-icon">+</span></button>
                <div class="faq-panel">{{ $faq['a'] }}</div>
            </article>
        @endforeach
    </div>
</section>

<section class="mt-10 rounded-3xl border border-slate-200 bg-white p-6">
    <h2 class="display-font text-2xl font-bold text-slate-900">Need End-to-End Logistics Support?</h2>
    <p class="mt-2 text-sm text-slate-600">AGC Xpress can combine this service with warehousing, linehaul, and billing workflows for your business.</p>
    <div class="mt-4 flex flex-wrap gap-3">
        <a href="{{ route('services') }}" class="btn-ghost">Back to All Services</a>
        <a href="{{ route('tracking') }}" class="btn-primary">Track Shipment</a>
    </div>
</section>

<section class="mt-8 rounded-3xl border border-slate-200 bg-gradient-to-br from-slate-900 via-primary-950 to-slate-900 p-6 text-white">
    <h3 class="display-font text-2xl font-bold">Discuss {{ $serviceData['title'] }} For Your Business</h3>
    <p class="mt-2 text-sm text-slate-300">Tell us your lane, volume, service level, and billing preference. We will share a practical logistics plan.</p>
    <div class="mt-4 flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">Get Proposal</a>
        <a href="{{ route('contact') }}" class="btn-ghost">Schedule Call</a>
    </div>
</section>
</div>
@endsection
