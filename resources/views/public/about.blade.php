@extends('layouts.app')
@section('title', 'About | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
@php
    $aboutImages = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/about/*')))
        ->map(fn ($path) => 'assets/images/about/' . basename($path))
        ->take(6)
        ->values();
    $sliderFallback = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/slider/*')))->first();
    $aboutHero = $aboutImages->first();
    if (! $aboutHero && $sliderFallback) {
        $aboutHero = 'assets/images/slider/' . basename($sliderFallback);
    }
@endphp

<section class="reveal grid gap-6 lg:grid-cols-2 lg:items-center">
    <div class="story-panel p-8">
        <span class="section-label">Who We Are</span>
        <h1 class="display-font mt-4 text-4xl font-bold">Built In Chakan, Designed For Modern Cargo Networks</h1>
        <p class="mt-4 text-slate-100">AGC Xpress delivers dependable, technology-enabled logistics to businesses across India. We combine operational discipline with digital visibility so every movement feels transparent, premium, and on-time.</p>
        <p class="mt-3 text-slate-100">From factory dispatches to interstate movement, our teams operate around one promise: cargo confidence.</p>
        <div class="chip-list mt-4">
            <span>Real-Time Tracking</span>
            <span>Hub Operations</span>
            <span>GST Billing</span>
            <span>Role-Based Access</span>
        </div>
    </div>
    <div class="image-tile h-[360px] reveal" data-tilt>
        @if($aboutHero)
            <img src="{{ asset($aboutHero) }}" alt="About AGC Xpress">
        @endif
        <p class="image-caption">Operational Confidence Since Day One</p>
    </div>
</section>

<section class="mt-10 reveal grid gap-6 md:grid-cols-3">
    <article class="premium-card rounded-2xl p-6"><h2 class="display-font text-xl font-bold">Mission</h2><p class="mt-2 text-sm text-slate-600">Deliver every parcel with trust, precision, and measurable transparency.</p></article>
    <article class="premium-card rounded-2xl p-6"><h2 class="display-font text-xl font-bold">Vision</h2><p class="mt-2 text-sm text-slate-600">Become India’s most dependable logistics execution engine for modern businesses.</p></article>
    <article class="premium-card rounded-2xl p-6"><h2 class="display-font text-xl font-bold">Infrastructure</h2><p class="mt-2 text-sm text-slate-600">Multi-hub network, managed warehouses, connected fleet, and data-led control towers.</p></article>
</section>

<section class="mt-8 reveal grid gap-4 md:grid-cols-4">
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Shipments/Day</p><p class="mt-2 text-2xl font-bold text-slate-900">2M+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Hub Presence</p><p class="mt-2 text-2xl font-bold text-slate-900">260+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Service Centres</p><p class="mt-2 text-2xl font-bold text-slate-900">4500+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Supported Businesses</p><p class="mt-2 text-2xl font-bold text-slate-900">35K+</p></article>
</section>

<section class="mt-10 reveal">
    <span class="section-label">Our Network</span>
    <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($aboutImages as $image)
            <article class="image-tile h-52 reveal"><img loading="lazy" src="{{ asset($image) }}" alt="AGC network"></article>
        @endforeach
    </div>
</section>
</div>
@endsection
