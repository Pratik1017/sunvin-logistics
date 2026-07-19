@extends('layouts.app')
@section('title', 'AGC Xpress | Enterprise Logistics Platform — Fast. Reliable. Delivered.')

@section('content')
@php
    $sliderImages = cache()->remember('home_slider_images', 3600, function () {
        return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/slider/*')))
            ->map(fn ($path) => 'assets/images/slider/' . basename($path))
            ->values();
    });
    $serviceImages = cache()->remember('home_service_images', 3600, function () {
        return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/service/*')))
            ->map(fn ($path) => 'assets/images/service/' . basename($path))
            ->take(8)
            ->values();
    });
    $testimonialImages = cache()->remember('home_testimonial_images', 3600, function () {
        return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/testimonial/*')))
            ->map(fn ($path) => 'assets/images/testimonial/' . basename($path))
            ->take(6)
            ->values();
    });
    $portfolioImages = cache()->remember('home_portfolio_images', 3600, function () {
        return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/portfolio/*')))
            ->map(fn ($path) => 'assets/images/portfolio/' . basename($path))
            ->take(12)
            ->values();
    });
    $brandImages = cache()->remember('home_brand_images', 3600, function () {
        return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/brand/*')))
            ->map(fn ($path) => 'assets/images/brand/' . basename($path))
            ->take(12)
            ->values();
    });
    $heroImage = $sliderImages->first();
@endphp

{{-- ═══════════════════════════════════════════════════════════════════
     HERO SECTION - Full-width cinematic hero with parallax
═══════════════════════════════════════════════════════════════════ --}}
<section class="hero-section relative overflow-hidden">
    <div class="hero-bg-layer"></div>
    <div class="hero-particles" id="heroParticles"></div>

    @if($sliderImages->isNotEmpty())
        <div class="hero-slider absolute inset-0" data-hero-rotator>
            @foreach($sliderImages->take(4) as $slide)
                <img src="{{ asset($slide) }}" alt="AGC Cargo Fleet" class="absolute inset-0 w-full h-full object-cover">
            @endforeach
        </div>
    @endif
    <div class="hero-overlay"></div>

    <div class="relative z-10 mx-auto max-w-7xl px-4 sm:px-6 pt-2 pb-16 lg:py-36">
        <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
            <div data-aos="fade-right" data-aos-duration="1000">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 px-3 py-1.5 sm:px-4 sm:py-2 mb-6">
                    <span class="flex h-1.5 w-1.5 sm:h-2 sm:w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span class="text-[10px] sm:text-xs font-semibold text-white/90 uppercase tracking-wider">Enterprise Logistics Platform</span>
                </div>
                <h1 class="font-display text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-white leading-[1.1] tracking-tight">
                    Delivering <span class="text-gradient-primary">Excellence</span> Across Every Mile
                </h1>
                <p class="mt-4 sm:mt-6 max-w-xl text-sm sm:text-base lg:text-lg text-gray-300 leading-relaxed">
                    India's next-generation cargo intelligence platform — first-mile pickup, hub-to-hub control, warehouse orchestration, live visibility, and enterprise billing in one powerful command center.
                </p>
                <div class="mt-6 flex flex-col sm:flex-row gap-2.5">
                    <a href="{{ route('quote') }}" class="hero-btn-primary group w-full sm:w-auto justify-center">
                        <span>Get Priority Quote</span>
                        <i class="fas fa-arrow-right transition-transform group-hover:translate-x-1"></i>
                    </a>
                    <a href="{{ route('tracking') }}" class="hero-btn-outline group w-full sm:w-auto justify-center">
                        <i class="fas fa-search-location"></i>
                        <span>Track Shipment</span>
                    </a>
                </div>

                {{-- Stats Row --}}
                <div class="mt-8 grid grid-cols-2 md:grid-cols-4 gap-3">
                    @foreach($stats as $label => $value)
                        <div class="hero-stat-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <p class="text-2xl lg:text-3xl font-extrabold text-white" data-animate-number>{{ $value }}</p>
                            <p class="text-[11px] uppercase tracking-widest text-gray-400 mt-1 font-medium">{{ str_replace('_', ' ', $label) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Tracking Card --}}
            <div data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">
                <div class="tracking-card-hero" data-tilt>
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500 to-orange-600 flex items-center justify-center">
                            <i class="fas fa-satellite-dish text-white text-sm"></i>
                        </div>
                        <div>
                            <h2 class="font-display text-lg font-bold text-gray-900">Live Shipment Tracker</h2>
                            <p class="text-xs text-gray-500">Real-time milestone visibility</p>
                        </div>
                    </div>

                    @if($sliderImages->isNotEmpty())
                        <div class="hero-rotator mb-5 h-40 rounded-xl overflow-hidden border border-gray-100" data-hero-rotator>
                            @foreach($sliderImages->take(4) as $slide)
                                <img src="{{ asset($slide) }}" alt="AGC Fleet" class="w-full h-full object-cover">
                            @endforeach
                        </div>
                    @endif

                    <form method="POST" action="{{ route('tracking') }}" class="space-y-4">
                        @csrf
                        <div class="relative">
                            <i class="fas fa-barcode absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input name="tracking_id" placeholder="Enter Tracking ID — AGC-PNQ-000123" class="tracking-input" required>
                        </div>
                        <button class="track-btn-hero group">
                            <i class="fas fa-radar"></i>
                            Track In Real Time
                            <i class="fas fa-arrow-right text-xs transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </form>

                    <div class="mt-4 flex items-center gap-4 text-[11px] text-gray-400">
                        <span class="flex items-center gap-1"><i class="fas fa-shield-alt text-green-500"></i> Secure</span>
                        <span class="flex items-center gap-1"><i class="fas fa-bolt text-primary-500"></i> Instant</span>
                        <span class="flex items-center gap-1"><i class="fas fa-clock text-blue-500"></i> 24/7</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll Indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-10 scroll-indicator animate-bounce">
        <a href="#services-section" class="flex flex-col items-center gap-2 text-white/50 hover:text-white/80 transition">
            <span class="text-[10px] uppercase tracking-[0.2em] font-semibold">Scroll</span>
            <div class="w-6 h-10 rounded-full border-2 border-white/30 flex items-start justify-center pt-2">
                <div class="w-1 h-3 bg-white/60 rounded-full"></div>
            </div>
        </a>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     SERVICES SECTION - Premium card grid
═══════════════════════════════════════════════════════════════════ --}}
<section id="services-section" class="py-20 lg:py-28 bg-gray-50 relative overflow-hidden">
    <div class="section-bg-pattern"></div>
    <div class="mx-auto max-w-7xl px-6 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="section-badge"><i class="fas fa-cube"></i> Our Services</span>
            <h2 class="font-display text-3xl lg:text-5xl font-extrabold text-gray-900 mt-4">End-to-End Logistics Solutions</h2>
            <p class="mt-4 text-gray-500 text-base lg:text-lg">From local dispatch to cross-border execution, we deliver comprehensive logistics intelligence that scales with your business.</p>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @php
                $services = [
                    ['icon' => 'fas fa-truck-fast', 'title' => 'Local Delivery', 'desc' => 'Same-day city dispatch with real-time GPS tracking and proof of delivery.', 'slug' => 'local-delivery', 'color' => 'from-blue-500 to-blue-700'],
                    ['icon' => 'fas fa-route', 'title' => 'Intercity Delivery', 'desc' => 'Reliable city-to-city cargo movement with scheduled departures and SLA guarantees.', 'slug' => 'intercity-delivery', 'color' => 'from-indigo-500 to-indigo-700'],
                    ['icon' => 'fas fa-shipping-fast', 'title' => 'Interstate Delivery', 'desc' => 'Long-haul interstate logistics with hub-to-hub tracking and regulatory compliance.', 'slug' => 'interstate-delivery', 'color' => 'from-violet-500 to-violet-700'],
                    ['icon' => 'fas fa-warehouse', 'title' => 'Warehousing', 'desc' => 'Modern storage and fulfilment with inventory management and order processing.', 'slug' => 'warehousing', 'color' => 'from-emerald-500 to-emerald-700'],
                    ['icon' => 'fas fa-boxes-stacked', 'title' => 'B2B Logistics', 'desc' => 'Enterprise cargo programs with dedicated lanes, bulk pricing, and priority handling.', 'slug' => 'b2b-logistics', 'color' => 'from-amber-500 to-orange-600'],
                    ['icon' => 'fas fa-globe-americas', 'title' => 'International', 'desc' => 'Cross-border execution with customs clearance, documentation, and global tracking.', 'slug' => 'international-logistics', 'color' => 'from-cyan-500 to-cyan-700'],
                    ['icon' => 'fas fa-cubes', 'title' => '3PL Logistics', 'desc' => 'Full logistics stack outsourcing — warehousing, transport, and technology integration.', 'slug' => 'third-party-logistics', 'color' => 'from-rose-500 to-rose-700'],
                    ['icon' => 'fas fa-cogs', 'title' => 'All Services', 'desc' => 'Explore our complete range of logistics and supply chain solutions.', 'slug' => null, 'color' => 'from-gray-700 to-gray-900'],
                ];
            @endphp
            @foreach($services as $index => $service)
                <a href="{{ $service['slug'] ? route('services.detail', $service['slug']) : route('services') }}" class="service-card-new group" data-aos="fade-up" data-aos-delay="{{ $index * 80 }}">
                    <div class="service-card-icon bg-gradient-to-br {{ $service['color'] }}">
                        <i class="{{ $service['icon'] }} text-white text-lg"></i>
                    </div>
                    <h3 class="font-display text-lg font-bold text-gray-900 mt-4 group-hover:text-primary-500 transition">{{ $service['title'] }}</h3>
                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ $service['desc'] }}</p>
                    <div class="mt-4 flex items-center gap-1 text-sm font-semibold text-primary-500 opacity-0 group-hover:opacity-100 transition-all transform translate-y-2 group-hover:translate-y-0">
                        Learn More <i class="fas fa-arrow-right text-xs"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     CONTROL TOWER / LIVE TRACKING SECTION
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white relative">
    <div class="mx-auto max-w-7xl px-6">
        <div class="grid gap-12 lg:grid-cols-5 items-start">
            <div class="lg:col-span-3" data-aos="fade-right">
                <span class="section-badge"><i class="fas fa-tower-broadcast"></i> Control Tower</span>
                <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-4">National Movement Board</h2>
                <p class="mt-3 text-gray-500 max-w-xl">Live operations dashboard showing real-time cargo status, SLA health, and route optimization across all active shipments.</p>

                <div class="mt-8 space-y-4">
                    @php
                        $routes = [
                            ['from' => 'Pune', 'to' => 'Mumbai', 'eta' => '02h 40m', 'progress' => 82, 'status' => 'On Schedule', 'color' => 'from-blue-500 to-cyan-400'],
                            ['from' => 'Nashik', 'to' => 'Bengaluru', 'eta' => '09h 10m', 'progress' => 64, 'status' => 'In Transit', 'color' => 'from-indigo-500 to-purple-400'],
                            ['from' => 'Ahmedabad', 'to' => 'Chennai', 'eta' => '14h 25m', 'progress' => 46, 'status' => 'Hub Scan Done', 'color' => 'from-emerald-500 to-teal-400'],
                        ];
                    @endphp
                    @foreach($routes as $route)
                        <div class="route-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-gradient-to-br {{ $route['color'] }} flex items-center justify-center">
                                        <i class="fas fa-truck text-white text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">{{ $route['from'] }} → {{ $route['to'] }}</p>
                                        <p class="text-[11px] text-gray-400">ETA: {{ $route['eta'] }}</p>
                                    </div>
                                </div>
                                <span class="text-[11px] font-bold uppercase tracking-wider px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">{{ $route['status'] }}</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r {{ $route['color'] }} transition-all duration-1000 progress-bar" style="width: {{ $route['progress'] }}%" data-progress="{{ $route['progress'] }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex items-center gap-3">
                    <span class="flex items-center gap-2 text-xs font-semibold text-emerald-600 bg-emerald-50 px-3 py-2 rounded-lg">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> All SLAs Healthy
                    </span>
                    <span class="text-xs text-gray-400">Last updated: 2 min ago</span>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-5" data-aos="fade-left">
                @php
                    $signals = [
                        ['num' => '01', 'title' => 'SLA Radar', 'desc' => 'Intelligent delay detection and route deviation alerts to prevent SLA breaches before they happen.', 'icon' => 'fas fa-radar', 'color' => 'primary'],
                        ['num' => '02', 'title' => 'Proof Layer', 'desc' => 'Barcode + OTP delivery verification with timestamped audit trail for complete accountability.', 'icon' => 'fas fa-shield-check', 'color' => 'blue'],
                        ['num' => '03', 'title' => 'Billing Sync', 'desc' => 'Auto-aligned invoicing with shipment milestones for zero-discrepancy reconciliation.', 'icon' => 'fas fa-file-invoice-dollar', 'color' => 'emerald'],
                    ];
                @endphp
                @foreach($signals as $signal)
                    <div class="signal-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                        <div class="flex items-start gap-4">
                            <div class="signal-number">{{ $signal['num'] }}</div>
                            <div>
                                <h4 class="font-display text-lg font-bold text-gray-900">{{ $signal['title'] }}</h4>
                                <p class="mt-2 text-sm text-gray-500 leading-relaxed">{{ $signal['desc'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     HOW WE WORK - Process Timeline
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 process-section relative overflow-hidden">
    <div class="mx-auto max-w-7xl px-6 relative z-10">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="section-badge-light"><i class="fas fa-arrows-spin"></i> How We Work</span>
            <h2 class="font-display text-3xl lg:text-5xl font-extrabold text-white mt-4">Simple Process, Powerful Execution</h2>
            <p class="mt-4 text-gray-300 text-base lg:text-lg">Four streamlined steps from pickup request to delivery confirmation — transparent, trackable, and optimized at every stage.</p>
        </div>

        <div class="mt-16 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
            @php
                $steps = [
                    ['num' => '01', 'title' => 'Request', 'desc' => 'Raise pickup or freight request with lane details, cargo specs, and delivery requirements.', 'icon' => 'fas fa-hand-pointer'],
                    ['num' => '02', 'title' => 'Plan', 'desc' => 'Operations assigns the optimal route, hub checkpoints, vehicle, and SLA timeline.', 'icon' => 'fas fa-map-location-dot'],
                    ['num' => '03', 'title' => 'Move', 'desc' => 'Cargo moves with live GPS tracking, milestone updates, and delivery proof controls.', 'icon' => 'fas fa-truck-moving'],
                    ['num' => '04', 'title' => 'Close', 'desc' => 'Invoice, payment status, and service logs are finalized with complete transparency.', 'icon' => 'fas fa-circle-check'],
                ];
            @endphp
            @foreach($steps as $step)
                <div class="process-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                    <div class="process-step-num">{{ $step['num'] }}</div>
                    <div class="process-icon-wrap">
                        <i class="{{ $step['icon'] }}"></i>
                    </div>
                    <h3 class="font-display text-xl font-bold text-white mt-5">{{ $step['title'] }}</h3>
                    <p class="mt-3 text-sm text-gray-300 leading-relaxed">{{ $step['desc'] }}</p>
                    @if(!$loop->last)
                        <div class="process-connector hidden lg:block"><i class="fas fa-arrow-right"></i></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     PARALLAX BANNER
═══════════════════════════════════════════════════════════════════ --}}
@if($sliderImages->count() > 1)
<section class="parallax-banner" style="background-image: url('{{ asset($sliderImages->get(1)) }}')">
    <div class="parallax-overlay"></div>
    <div class="relative z-10 mx-auto max-w-7xl px-6 py-24 lg:py-32">
        <div class="max-w-2xl" data-aos="fade-up">
            <h3 class="font-display text-3xl lg:text-5xl font-extrabold text-white leading-tight">From Factory Gate To Final Mile</h3>
            <p class="mt-4 text-lg text-gray-200">Predictive dispatch intelligence, milestone proofs, and audit-ready billing powering enterprise-grade confidence.</p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('services') }}" class="hero-btn-primary"><span>Explore Services</span> <i class="fas fa-arrow-right"></i></a>
                <a href="{{ route('about') }}" class="hero-btn-outline"><i class="fas fa-play-circle"></i> <span>Learn More</span></a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- ═══════════════════════════════════════════════════════════════════
     ABOUT / WHY CHOOSE US SECTION
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-6">
        <div class="grid gap-12 lg:grid-cols-2 items-center">
            <div data-aos="fade-right">
                <span class="section-badge"><i class="fas fa-star"></i> Why AGC Xpress</span>
                <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-4">Enterprise Reliability, Startup Speed</h2>
                <p class="mt-4 text-gray-500 leading-relaxed">Built for modern businesses that demand visibility, speed, and compliance across every logistics touchpoint.</p>

                <div class="mt-8 space-y-5">
                    @php
                        $features = [
                            ['icon' => 'fas fa-shield-halved', 'title' => 'Compliance Ready', 'desc' => 'GST invoice support, delivery proof tracking, and role-based access control.'],
                            ['icon' => 'fas fa-gauge-high', 'title' => 'Faster Response', 'desc' => 'Automated workflows reduce customer response cycles by up to 40%.'],
                            ['icon' => 'fas fa-eye', 'title' => 'Full Visibility', 'desc' => 'Live tracking, hub operations dashboard, and transparent billing workflows.'],
                            ['icon' => 'fas fa-headset', 'title' => '24/7 Support', 'desc' => 'Operations desk Mon-Sat 8AM-9PM. Escalation desk available 24/7.'],
                        ];
                    @endphp
                    @foreach($features as $feature)
                        <div class="flex gap-4 items-start" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                            <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-primary-500/10 flex items-center justify-center">
                                <i class="{{ $feature['icon'] }} text-primary-500"></i>
                            </div>
                            <div>
                                <h4 class="font-display font-bold text-gray-900">{{ $feature['title'] }}</h4>
                                <p class="mt-1 text-sm text-gray-500">{{ $feature['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4" data-aos="fade-left">
                @foreach($testimonialImages->take(4) as $image)
                    <div class="image-tile-new {{ $loop->index % 3 === 0 ? 'row-span-2' : '' }}">
                        <img loading="lazy" src="{{ asset($image) }}" alt="Customer success">
                        <div class="image-tile-overlay"></div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     STATS / COUNTERS SECTION
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-16 bg-gray-50 border-y border-gray-100">
    <div class="mx-auto max-w-7xl px-6">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            @php
                $counters = [
                    ['value' => '1500+', 'label' => 'Shipments Daily', 'icon' => 'fas fa-box'],
                    ['value' => '50+', 'label' => 'Hub Locations', 'icon' => 'fas fa-map-pin'],
                    ['value' => '200+', 'label' => 'Service Centers', 'icon' => 'fas fa-building'],
                    ['value' => '5000+', 'label' => 'Happy Clients', 'icon' => 'fas fa-smile'],
                ];
            @endphp
            @foreach($counters as $counter)
                <div class="counter-card text-center" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="counter-icon-wrap mx-auto">
                        <i class="{{ $counter['icon'] }}"></i>
                    </div>
                    <p class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-4" data-animate-number>{{ $counter['value'] }}</p>
                    <p class="text-sm text-gray-500 mt-1 font-medium">{{ $counter['label'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     PRICING / SERVICE PLANS
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-6">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="section-badge"><i class="fas fa-tags"></i> Service Plans</span>
            <h2 class="font-display text-3xl lg:text-5xl font-extrabold text-gray-900 mt-4">Flexible Plans for Every Business</h2>
            <p class="mt-4 text-gray-500 text-base lg:text-lg">From startups to enterprise — choose the logistics plan that fits your volume and needs.</p>
        </div>

        <div class="mt-14 grid gap-8 md:grid-cols-3">
            @php
                $plans = [
                    ['name' => 'Starter', 'desc' => 'For small businesses', 'features' => ['Up to 100 shipments/month', 'Local & intercity delivery', 'Basic tracking', 'Email support', 'Standard SLA'], 'cta' => 'Get Started', 'highlight' => false],
                    ['name' => 'Business', 'desc' => 'Most popular choice', 'features' => ['Up to 1,000 shipments/month', 'All delivery modes', 'Real-time tracking + API', 'Priority support 18/7', 'Custom SLA', 'Warehousing access'], 'cta' => 'Request Quote', 'highlight' => true],
                    ['name' => 'Enterprise', 'desc' => 'For large operations', 'features' => ['Unlimited shipments', 'Full 3PL integration', 'Dedicated account manager', '24/7 escalation desk', 'Custom billing & invoicing', 'Multi-hub routing', 'API + webhook integration'], 'cta' => 'Contact Sales', 'highlight' => false],
                ];
            @endphp
            @foreach($plans as $plan)
                <div class="pricing-card {{ $plan['highlight'] ? 'pricing-card-featured' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 120 }}">
                    @if($plan['highlight'])
                        <div class="pricing-badge">Most Popular</div>
                    @endif
                    <h3 class="font-display text-2xl font-bold {{ $plan['highlight'] ? 'text-white' : 'text-gray-900' }}">{{ $plan['name'] }}</h3>
                    <p class="text-sm mt-1 {{ $plan['highlight'] ? 'text-gray-300' : 'text-gray-500' }}">{{ $plan['desc'] }}</p>
                    <div class="mt-6 {{ $plan['highlight'] ? 'text-white/70' : 'text-gray-500' }}">
                        <p class="font-display text-4xl font-extrabold {{ $plan['highlight'] ? 'text-white' : 'text-gray-900' }}">Custom</p>
                        <p class="text-xs mt-1">Based on volume & requirements</p>
                    </div>
                    <ul class="mt-6 space-y-3">
                        @foreach($plan['features'] as $feature)
                            <li class="flex items-center gap-2 text-sm {{ $plan['highlight'] ? 'text-gray-200' : 'text-gray-600' }}">
                                <i class="fas fa-check-circle text-xs {{ $plan['highlight'] ? 'text-green-400' : 'text-primary-500' }}"></i>
                                {{ $feature }}
                            </li>
                        @endforeach
                    </ul>
                    <a href="{{ route('quote') }}" class="pricing-btn mt-8 {{ $plan['highlight'] ? 'pricing-btn-light' : 'pricing-btn-dark' }}">
                        {{ $plan['cta'] }} <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     CLIENT PARTNERS / TRUSTED BRANDS
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-16 lg:py-20 bg-gray-50">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6" data-aos="fade-up">
            <div>
                <span class="section-badge"><i class="fas fa-handshake"></i> Trusted Partners</span>
                <h2 class="font-display text-2xl lg:text-3xl font-extrabold text-gray-900 mt-3">Preferred Logistics Partner For Growing Businesses</h2>
            </div>
            <a href="{{ route('services') }}" class="text-sm font-bold text-primary-500 hover:text-primary-600 transition flex items-center gap-2">Explore Services <i class="fas fa-arrow-right text-xs"></i></a>
        </div>
        <div class="mt-10 grid gap-4 grid-cols-2 sm:grid-cols-3 lg:grid-cols-6" data-aos="fade-up" data-aos-delay="100">
            @foreach($brandImages as $brand)
                <div class="brand-card-new">
                    <img src="{{ asset($brand) }}" alt="Brand" class="max-h-10 w-auto object-contain opacity-60 hover:opacity-100 transition-all duration-300 grayscale hover:grayscale-0">
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     PORTFOLIO / GALLERY
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white">
    <div class="mx-auto max-w-7xl px-6">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="section-badge"><i class="fas fa-images"></i> Our Operations</span>
            <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-4">Fleet, Warehouses & Delivery Network</h2>
            <p class="mt-4 text-gray-500">A look at our operational infrastructure — fleet vehicles, modern warehouses, hub operations, and delivery teams across India.</p>
        </div>
        <div class="mt-12 grid gap-4 grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            @foreach($portfolioImages as $image)
                <div class="image-tile-new" data-aos="zoom-in" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                    <img loading="lazy" src="{{ asset($image) }}" alt="AGC Operations">
                    <div class="image-tile-overlay"></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     TESTIMONIALS / CUSTOMER VOICES
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-gradient-to-b from-gray-50 to-white">
    <div class="mx-auto max-w-7xl px-6">
        <div class="text-center max-w-3xl mx-auto" data-aos="fade-up">
            <span class="section-badge"><i class="fas fa-quote-left"></i> Customer Voices</span>
            <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-4">What Business Partners Say</h2>
            <p class="mt-3 text-gray-500">Trusted by enterprises, SMEs, and D2C brands across India.</p>
        </div>
        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @php
                $testimonials = [
                    ['text' => 'Excellent responsiveness and dependable service levels. Our dispatch quality improved in the first quarter itself.', 'author' => 'Operations Lead', 'company' => 'D2C Brand', 'rating' => 5],
                    ['text' => 'Real-time tracking and faster issue resolution helped us reduce customer escalations significantly.', 'author' => 'Supply Chain Manager', 'company' => 'Retail Company', 'rating' => 5],
                    ['text' => 'The combination of hub control and billing transparency makes AGC a strong long-term partner.', 'author' => 'Founder', 'company' => 'Manufacturing SME', 'rating' => 5],
                ];
            @endphp
            @foreach($testimonials as $testimonial)
                <div class="testimonial-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="flex gap-1 mb-4">
                        @for($i = 0; $i < $testimonial['rating']; $i++)
                            <i class="fas fa-star text-yellow-400 text-sm"></i>
                        @endfor
                    </div>
                    <p class="text-gray-600 leading-relaxed italic">"{{ $testimonial['text'] }}"</p>
                    <div class="mt-6 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-primary-500 to-orange-600 flex items-center justify-center">
                            <i class="fas fa-user text-white text-sm"></i>
                        </div>
                        <div>
                            <p class="font-bold text-gray-900 text-sm">{{ $testimonial['author'] }}</p>
                            <p class="text-xs text-gray-400">{{ $testimonial['company'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     BLOG / NEWS SECTION
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 bg-white" id="news">
    <div class="mx-auto max-w-7xl px-6">
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4" data-aos="fade-up">
            <div>
                <span class="section-badge"><i class="fas fa-rss"></i> Latest Updates</span>
                <h2 class="font-display text-3xl lg:text-4xl font-extrabold text-gray-900 mt-3">Insights & News From AGC</h2>
            </div>
            <a href="{{ route('blog.index') }}" class="text-sm font-bold text-primary-500 hover:text-primary-600 transition flex items-center gap-2">View All Posts <i class="fas fa-arrow-right text-xs"></i></a>
        </div>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @forelse($latestPosts as $post)
                <article class="blog-card" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="blog-card-header">
                        <span class="text-xs font-bold uppercase tracking-wider text-primary-500">{{ $post->published_at?->format('d M Y') }}</span>
                    </div>
                    <h3 class="font-display text-lg font-bold text-gray-900 mt-3 line-clamp-2 group-hover:text-primary-500 transition">{{ $post->title }}</h3>
                    <p class="mt-2 text-sm text-gray-500 line-clamp-3">{{ $post->excerpt }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-primary-500 hover:text-primary-600 transition">
                        Read More <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </article>
            @empty
                <p class="col-span-full text-center text-gray-400 py-8">Blog content coming soon.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════════════════════════════════
     CONTACT / CTA SECTION
═══════════════════════════════════════════════════════════════════ --}}
<section class="py-20 lg:py-28 contact-cta-section relative overflow-hidden">
    <div class="mx-auto max-w-7xl px-6 relative z-10">
        <div class="grid gap-12 lg:grid-cols-2 items-center">
            <div data-aos="fade-right">
                <span class="section-badge-light"><i class="fas fa-paper-plane"></i> Get In Touch</span>
                <h2 class="font-display text-3xl lg:text-5xl font-extrabold text-white mt-4 leading-tight">Ready To Move Cargo With Premium Quality?</h2>
                <p class="mt-4 text-gray-300 text-lg">Deploy enterprise-grade tracking, billing, warehousing, and role-driven operations that feel world-class from the first shipment.</p>
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="contact-info-card">
                        <i class="fas fa-phone-alt text-primary-500"></i>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Call Us</p>
                            <p class="text-white font-semibold text-sm">+91-90000-00000</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <i class="fas fa-envelope text-primary-500"></i>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Email</p>
                            <p class="text-white font-semibold text-sm">info@agcxpress.com</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <i class="fas fa-clock text-primary-500"></i>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Operations</p>
                            <p class="text-white font-semibold text-sm">Mon-Sat 8AM-9PM</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <i class="fas fa-headset text-primary-500"></i>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-wider">Escalation</p>
                            <p class="text-white font-semibold text-sm">24/7 Available</p>
                        </div>
                    </div>
                </div>
            </div>
            <div data-aos="fade-left">
                <div class="contact-form-card">
                    <h3 class="font-display text-xl font-bold text-gray-900 mb-6">Send Us a Message</h3>
                    <form action="{{ route('contact') }}" method="GET" class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <input type="text" placeholder="Your Name" class="contact-input">
                            <input type="email" placeholder="Email Address" class="contact-input">
                        </div>
                        <input type="text" placeholder="Company Name" class="contact-input">
                        <select class="contact-input">
                            <option value="">Select Service</option>
                            <option>Local Delivery</option>
                            <option>Intercity Delivery</option>
                            <option>Interstate Delivery</option>
                            <option>Warehousing</option>
                            <option>B2B Logistics</option>
                            <option>International</option>
                            <option>3PL Logistics</option>
                        </select>
                        <textarea placeholder="Your Message" rows="3" class="contact-input"></textarea>
                        <button type="submit" class="contact-submit-btn group">
                            Send Message <i class="fas fa-paper-plane text-xs transition-transform group-hover:translate-x-1"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
