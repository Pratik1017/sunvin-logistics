@extends('layouts.app')
@section('title', 'Network | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
@php
    $networkImages = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/portfolio/*')))
        ->map(fn ($path) => 'assets/images/portfolio/' . basename($path))
        ->take(8)
        ->values();
@endphp

<section class="reveal rounded-3xl border border-slate-200 bg-white/85 p-7">
    <span class="section-label">Network</span>
    <h1 class="display-font mt-4 text-4xl font-bold text-slate-900">Hub, Fleet, and Delivery Network</h1>
    <p class="mt-2 text-sm text-slate-600">AGC Xpress operates with connected hubs, coordinated warehouses, and managed transport lanes for reliable cargo execution.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">Start Shipping</a>
        <a href="{{ route('contact') }}" class="btn-ghost">Talk to Network Team</a>
    </div>
</section>

<section class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-4">
    @foreach($networkImages as $image)
        <article class="image-tile reveal h-44"><img src="{{ asset($image) }}" alt="AGC network"></article>
    @endforeach
</section>

<section class="mt-10 reveal grid gap-4 md:grid-cols-4">
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Hub Touchpoints</p><p class="mt-2 text-2xl font-bold">260+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Warehouses</p><p class="mt-2 text-2xl font-bold">40+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Service Centres</p><p class="mt-2 text-2xl font-bold">4500+</p></article>
    <article class="metric-tile"><p class="text-xs text-slate-500 uppercase tracking-wide">Pin Codes</p><p class="mt-2 text-2xl font-bold">19,000+</p></article>
</section>
</div>
@endsection
