@extends('layouts.app')
@section('title', '404 — Page Not Found | AGC Xpress')
@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4">
    <div class="text-center max-w-lg">
        <div class="relative inline-block mb-6">
            <span class="text-[120px] md:text-[160px] font-extrabold bg-gradient-to-br from-primary-500 to-primary-700 bg-clip-text text-transparent leading-none select-none">404</span>
            <div class="absolute inset-0 bg-gradient-to-br from-primary-500/10 to-transparent blur-3xl -z-10"></div>
        </div>
        <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 font-display">Page Not Found</h1>
        <p class="mt-3 text-slate-500 max-w-sm mx-auto">Sorry, the page you're looking for doesn't exist or has been moved. Let's get you back on track.</p>
        <div class="mt-8 flex flex-wrap gap-3 justify-center">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-primary-500 to-primary-600 text-white font-semibold shadow-lg shadow-primary-500/25 hover:shadow-xl transition">
                <i class="fas fa-home"></i> Go Home
            </a>
            <a href="{{ route('tracking') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl border-2 border-slate-200 text-slate-700 font-semibold hover:border-primary-500 hover:text-primary-600 transition">
                <i class="fas fa-search"></i> Track Shipment
            </a>
        </div>
    </div>
</div>
@endsection
