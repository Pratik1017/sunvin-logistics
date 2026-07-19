@extends('layouts.app')
@section('title', 'Industries | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<section class="reveal rounded-3xl border border-slate-200 bg-white/85 p-7">
    <span class="section-label">Industries</span>
    <h1 class="display-font mt-4 text-4xl font-bold text-slate-900">Cargo Solutions For Every Industry</h1>
    <p class="mt-2 text-sm text-slate-600">From manufacturing and retail to e-commerce and automotive spares, AGC Xpress delivers tailored cargo flows.</p>
    <div class="chip-list mt-4">
        <span>B2B Logistics</span>
        <span>B2C Fulfilment</span>
        <span>Warehousing</span>
        <span>Last-Mile Delivery</span>
    </div>
</section>

<div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">Manufacturing</h3><p class="mt-2 text-sm text-slate-600">Plant dispatch, line-feeding, and SLA-focused B2B movement.</p></article>
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">E-commerce</h3><p class="mt-2 text-sm text-slate-600">Fast last-mile operations with transparent customer updates.</p></article>
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">Retail Distribution</h3><p class="mt-2 text-sm text-slate-600">Store replenishment and cross-city stock transfers.</p></article>
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">Automotive</h3><p class="mt-2 text-sm text-slate-600">Critical spare movement across hub-to-service networks.</p></article>
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">Pharma</h3><p class="mt-2 text-sm text-slate-600">Controlled handling with milestone-level shipment visibility.</p></article>
    <article class="premium-card reveal rounded-2xl p-5"><h3 class="text-xl font-bold">SME Cargo</h3><p class="mt-2 text-sm text-slate-600">Affordable, scalable logistics for growing businesses.</p></article>
</div>

<section class="mt-10 reveal story-panel p-8">
    <h2 class="display-font text-3xl font-bold">Need Sector-Specific Logistics Design?</h2>
    <p class="mt-2 max-w-2xl text-slate-100">We map lane planning, warehousing, and billing controls to your industry demand pattern and shipment profile.</p>
    <div class="mt-5 flex flex-wrap gap-3">
        <a href="{{ route('quote') }}" class="btn-primary">Request Industry Plan</a>
        <a href="{{ route('contact') }}" class="btn-ghost">Business Enquiry</a>
    </div>
</section>
</div>
@endsection
