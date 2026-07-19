<!DOCTYPE html>
<html lang="en" x-data="{ mobileMenu: false, userMenu: false, mobileSub: { services: false, partner: false, media: false }, scrolled: false }" x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AGC Xpress - Enterprise logistics platform for modern businesses. Express delivery, warehousing, 3PL solutions with real-time tracking.">
    <title>@yield('title', 'AGC Xpress | Enterprise Logistics Platform')</title>
    {{-- Prebuilt Tailwind CSS (replaces slow CDN JIT compiler) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" media="print" onload="this.media='all'">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <script src="{{ asset('assets/js/app.js') }}" defer></script>
    @yield('page_styles')
</head>
<body class="h-full antialiased font-sans text-gray-800 bg-white">
    @php
        $brandFiles = cache()->remember('layout_brand_files', 3600, function () {
            return collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/brand/*')))
                ->map(fn ($path) => 'assets/images/brand/' . basename($path))
                ->values();
        });
        $mainLogo = 'assets/images/logo/agc-logo.svg';
        $brandLoop = $brandFiles->isNotEmpty() ? $brandFiles->merge($brandFiles)->values() : collect([]);
    @endphp

    <div class="site-shell min-h-full">
        <!-- Top Bar -->
        <div class="topbar-gradient hidden lg:block">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-2">
                <div class="flex items-center gap-6 text-xs text-white/80">
                    <span class="flex items-center gap-2"><i class="fas fa-phone-alt text-primary-500"></i> +91-90000-00000</span>
                    <span class="flex items-center gap-2"><i class="fas fa-envelope text-primary-500"></i> info@agcxpress.com</span>
                    <span class="flex items-center gap-2"><i class="fas fa-clock text-primary-500"></i> Mon-Sat: 8AM - 9PM</span>
                </div>
                <div class="flex items-center gap-5 text-xs text-white/80">
                    <a href="{{ route('careers') }}" class="hover:text-primary-500 transition">Careers</a>
                    <a href="{{ route('blog.index') }}" class="hover:text-primary-500 transition">Media</a>
                    <a href="{{ route('contact') }}" class="hover:text-primary-500 transition">Partner With Us</a>
                    <div class="flex items-center gap-3 ml-3 pl-3 border-l border-white/20">
                        <a href="#" class="hover:text-primary-500 transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="hover:text-primary-500 transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="hover:text-primary-500 transition"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="hover:text-primary-500 transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Header -->
        <header class="sticky top-0 z-50 transition-all duration-300" :class="scrolled ? 'header-scrolled shadow-2xl' : 'header-default'">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 lg:px-6">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <span class="block h-12 w-[150px] overflow-hidden md:h-14 md:w-[175px] transition-transform duration-300 group-hover:scale-105">
                        <img src="{{ asset($mainLogo) }}" alt="AGC Xpress" class="h-full w-full origin-left scale-[2.2] object-contain object-left">
                    </span>
                </a>

                <nav class="hidden items-center gap-1 whitespace-nowrap text-[13px] font-semibold lg:flex">
                    <!-- Services Mega Menu -->
                    <div class="group relative">
                        <button class="nav-link-new {{ request()->routeIs('services') ? 'nav-active' : '' }} inline-flex items-center gap-1 px-3 py-2 rounded-lg">
                            Services
                            <svg class="h-3.5 w-3.5 opacity-60 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="mega-dropdown invisible absolute left-0 top-full z-50 mt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100 group-hover:mt-0">
                            <div class="mega-menu-grid">
                                <a href="{{ route('services') }}" class="mega-item mega-item-featured">
                                    <div class="mega-icon"><i class="fas fa-th-large"></i></div>
                                    <div><strong>All Services</strong><span>Complete logistics solutions</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'local-delivery') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-truck"></i></div>
                                    <div><strong>Local Delivery</strong><span>Same-city dispatch</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'intercity-delivery') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-route"></i></div>
                                    <div><strong>Intercity Delivery</strong><span>City-to-city movement</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'interstate-delivery') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-shipping-fast"></i></div>
                                    <div><strong>Interstate Delivery</strong><span>Long-haul operations</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'warehousing') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-warehouse"></i></div>
                                    <div><strong>Warehousing</strong><span>Storage & fulfilment</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'b2b-logistics') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-boxes-stacked"></i></div>
                                    <div><strong>B2B Logistics</strong><span>Enterprise cargo</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'international-logistics') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-globe-americas"></i></div>
                                    <div><strong>International</strong><span>Cross-border execution</span></div>
                                </a>
                                <a href="{{ route('services.detail', 'third-party-logistics') }}" class="mega-item">
                                    <div class="mega-icon"><i class="fas fa-cubes"></i></div>
                                    <div><strong>3PL Logistics</strong><span>Integrated stack</span></div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('about') }}" class="nav-link-new {{ request()->routeIs('about') ? 'nav-active' : '' }} px-3 py-2 rounded-lg">About Us</a>
                    <a href="{{ route('careers') }}" class="nav-link-new {{ request()->routeIs('careers') ? 'nav-active' : '' }} px-3 py-2 rounded-lg">Careers</a>
                    <a href="{{ route('contact') }}" class="nav-link-new {{ request()->routeIs('contact') ? 'nav-active' : '' }} px-3 py-2 rounded-lg">Contact</a>

                    <!-- Partner Dropdown -->
                    <div class="group relative">
                        <button class="nav-link-new {{ request()->routeIs('network') || request()->routeIs('industries') ? 'nav-active' : '' }} inline-flex items-center gap-1 px-3 py-2 rounded-lg">
                            Partner
                            <svg class="h-3.5 w-3.5 opacity-60 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="dropdown-modern invisible absolute right-0 top-full z-50 mt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100 group-hover:mt-0">
                            <a href="{{ route('network') }}" class="dropdown-item"><i class="fas fa-map-marked-alt text-primary-500"></i> Network</a>
                            <a href="{{ route('industries') }}" class="dropdown-item"><i class="fas fa-industry text-primary-500"></i> Industries</a>
                            <a href="{{ route('contact') }}" class="dropdown-item"><i class="fas fa-handshake text-primary-500"></i> Partner With AGC</a>
                        </div>
                    </div>

                    <!-- Media Dropdown -->
                    <div class="group relative">
                        <button class="nav-link-new {{ request()->routeIs('blog.*') || request()->routeIs('faq') ? 'nav-active' : '' }} inline-flex items-center gap-1 px-3 py-2 rounded-lg">
                            Media
                            <svg class="h-3.5 w-3.5 opacity-60 transition-transform group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div class="dropdown-modern invisible absolute right-0 top-full z-50 mt-2 opacity-0 transition-all duration-200 group-hover:visible group-hover:opacity-100 group-hover:mt-0">
                            <a href="{{ route('blog.index') }}" class="dropdown-item"><i class="fas fa-rss text-primary-500"></i> Blog</a>
                            <a href="{{ route('faq') }}" class="dropdown-item"><i class="fas fa-question-circle text-primary-500"></i> FAQ</a>
                            <a href="{{ route('home') }}#news" class="dropdown-item"><i class="fas fa-newspaper text-primary-500"></i> In News</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 ml-2 pl-3 border-l border-gray-200">
                        @auth
                            <span class="role-badge">{{ strtoupper(str_replace('_', ' ', auth()->user()->role)) }}</span>
                            <div class="relative">
                                <button @click="userMenu = !userMenu" class="user-avatar-btn">
                                    <i class="fas fa-user text-xs"></i>
                                    <span class="hidden xl:inline">{{ auth()->user()->name }}</span>
                                </button>
                                <div x-show="userMenu" @click.outside="userMenu=false" class="dropdown-modern absolute right-0 mt-2" x-transition>
                                    <a href="{{ route('home') }}" class="dropdown-item"><i class="fas fa-home text-primary-500"></i> Public Site</a>
                                    @if(auth()->user()->role === 'customer')
                                        <a href="{{ route('client.dashboard') }}" class="dropdown-item"><i class="fas fa-tachometer-alt text-primary-500"></i> Client Portal</a>
                                    @elseif(auth()->user()->role === 'driver')
                                        <a href="{{ route('driver.dashboard') }}" class="dropdown-item"><i class="fas fa-steering-wheel text-primary-500"></i> Driver Panel</a>
                                    @else
                                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item"><i class="fas fa-cogs text-primary-500"></i> Admin Panel</a>
                                    @endif
                                    <div class="border-t border-gray-100 mt-1 pt-1">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button class="dropdown-item w-full text-left text-red-600 hover:bg-red-50"><i class="fas fa-sign-out-alt"></i> Logout</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="nav-link-new {{ request()->routeIs('login') ? 'nav-active' : '' }} px-3 py-2 rounded-lg"><i class="fas fa-sign-in-alt mr-1"></i> Login</a>
                        @endauth
                        <a href="{{ route('tracking') }}" class="track-btn-header">
                            <i class="fas fa-map-marker-alt"></i>
                            Track Shipment
                        </a>
                    </div>
                </nav>

                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn flex flex-col lg:hidden" @click="mobileMenu = !mobileMenu">
                    <span class="hamburger-line" :class="mobileMenu ? 'rotate-45 translate-y-1.5' : ''"></span>
                    <span class="hamburger-line" :class="mobileMenu ? 'opacity-0' : ''"></span>
                    <span class="hamburger-line" :class="mobileMenu ? '-rotate-45 -translate-y-1.5' : ''"></span>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0 -translate-y-2" class="mobile-nav lg:hidden">
                <div class="flex flex-col gap-1 p-4">
                    <a href="{{ route('home') }}" class="mobile-nav-link">
                        <i class="fas fa-home w-5"></i> Home
                    </a>
                    <div>
                        <button @click="mobileSub.services = !mobileSub.services" class="mobile-nav-link w-full flex items-center justify-between">
                            <span><i class="fas fa-boxes-stacked w-5"></i> Services</span>
                            <i class="fas fa-chevron-down text-xs transition-transform" :class="mobileSub.services ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="mobileSub.services" x-transition class="ml-7 mt-1 flex flex-col gap-1 border-l-2 border-primary-500/30 pl-3">
                            <a href="{{ route('services') }}" class="mobile-sub-link">All Services</a>
                            <a href="{{ route('services.detail', 'local-delivery') }}" class="mobile-sub-link">Local Delivery</a>
                            <a href="{{ route('services.detail', 'intercity-delivery') }}" class="mobile-sub-link">Intercity Delivery</a>
                            <a href="{{ route('services.detail', 'interstate-delivery') }}" class="mobile-sub-link">Interstate Delivery</a>
                            <a href="{{ route('services.detail', 'warehousing') }}" class="mobile-sub-link">Warehousing</a>
                            <a href="{{ route('services.detail', 'b2b-logistics') }}" class="mobile-sub-link">B2B Logistics</a>
                            <a href="{{ route('services.detail', 'international-logistics') }}" class="mobile-sub-link">International Logistics</a>
                            <a href="{{ route('services.detail', 'third-party-logistics') }}" class="mobile-sub-link">3PL Logistics</a>
                        </div>
                    </div>
                    <a href="{{ route('about') }}" class="mobile-nav-link"><i class="fas fa-building w-5"></i> About Us</a>
                    <a href="{{ route('careers') }}" class="mobile-nav-link"><i class="fas fa-briefcase w-5"></i> Careers</a>
                    <a href="{{ route('contact') }}" class="mobile-nav-link"><i class="fas fa-envelope w-5"></i> Contact</a>
                    <div>
                        <button @click="mobileSub.partner = !mobileSub.partner" class="mobile-nav-link w-full flex items-center justify-between">
                            <span><i class="fas fa-handshake w-5"></i> Partner</span>
                            <i class="fas fa-chevron-down text-xs transition-transform" :class="mobileSub.partner ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="mobileSub.partner" x-transition class="ml-7 mt-1 flex flex-col gap-1 border-l-2 border-primary-500/30 pl-3">
                            <a href="{{ route('network') }}" class="mobile-sub-link">Network</a>
                            <a href="{{ route('industries') }}" class="mobile-sub-link">Industries</a>
                            <a href="{{ route('contact') }}" class="mobile-sub-link">Partner With AGC</a>
                        </div>
                    </div>
                    <div>
                        <button @click="mobileSub.media = !mobileSub.media" class="mobile-nav-link w-full flex items-center justify-between">
                            <span><i class="fas fa-newspaper w-5"></i> Media</span>
                            <i class="fas fa-chevron-down text-xs transition-transform" :class="mobileSub.media ? 'rotate-180' : ''"></i>
                        </button>
                        <div x-show="mobileSub.media" x-transition class="ml-7 mt-1 flex flex-col gap-1 border-l-2 border-primary-500/30 pl-3">
                            <a href="{{ route('blog.index') }}" class="mobile-sub-link">Blog</a>
                            <a href="{{ route('faq') }}" class="mobile-sub-link">FAQ</a>
                            <a href="{{ route('home') }}#news" class="mobile-sub-link">In News</a>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-t border-gray-100 flex flex-col gap-2">
                        <a href="{{ route('tracking') }}" class="track-btn-mobile">
                            <i class="fas fa-map-marker-alt"></i> Track Shipment
                        </a>
                        @guest
                            <a href="{{ route('login') }}" class="login-btn-mobile">
                                <i class="fas fa-sign-in-alt"></i> Login / Register
                            </a>
                        @endguest
                    </div>
                </div>
            </div>
        </header>

        <main class="relative z-10">
            @if(session('success'))
                <div class="mx-auto max-w-7xl px-4 lg:px-6 pt-4">
                    <div class="alert-success flex items-center gap-3" data-aos="fade-down">
                        <i class="fas fa-check-circle text-emerald-500"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif
            @if(session('error'))
                <div class="mx-auto max-w-7xl px-4 lg:px-6 pt-4">
                    <div class="alert-error flex items-center gap-3" data-aos="fade-down">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif
            @yield('content')
        </main>

        <!-- Premium Footer -->
        <footer class="footer-premium relative z-10 mt-0">
            <!-- CTA Strip -->
            <div class="footer-cta-strip">
                <div class="mx-auto max-w-7xl px-6 py-16 lg:py-20">
                    <div class="flex flex-col lg:flex-row items-center justify-between gap-8">
                        <div class="text-center lg:text-left" data-aos="fade-right">
                            <p class="text-primary-500 font-bold text-sm uppercase tracking-widest mb-3">Ready to Ship Smarter?</p>
                            <h3 class="font-display text-3xl lg:text-4xl font-extrabold text-white leading-tight">Transform Your Logistics<br>With AGC Xpress</h3>
                            <p class="mt-3 text-gray-300 max-w-lg">Enterprise-grade tracking, billing, warehousing, and role-driven operations management.</p>
                        </div>
                        <div class="flex flex-wrap gap-4" data-aos="fade-left">
                            <a href="{{ route('quote') }}" class="cta-btn-primary">
                                <i class="fas fa-paper-plane"></i> Request Proposal
                            </a>
                            <a href="{{ route('tracking') }}" class="cta-btn-outline">
                                <i class="fas fa-search-location"></i> Track Shipment
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Body -->
            <div class="footer-body">
                <div class="mx-auto max-w-7xl px-6 py-16">
                    <div class="grid gap-10 lg:grid-cols-12">
                        <!-- Brand Column -->
                        <div class="lg:col-span-4" data-aos="fade-up">
                            <div class="footer-logo-wrap">
                                <img src="{{ asset($mainLogo) }}" alt="AGC Xpress" class="h-14 md:h-16 w-auto object-contain">
                            </div>
                            <p class="mt-5 text-gray-400 text-sm leading-relaxed">Enterprise cargo network powering modern businesses with real-time visibility, intelligent routing, and SLA-governed operations across India.</p>
                            <div class="mt-6 space-y-3">
                                <a href="tel:+919000000000" class="footer-contact-item">
                                    <div class="footer-contact-icon"><i class="fas fa-phone-alt"></i></div>
                                    <div><span class="text-gray-500 text-[10px] uppercase tracking-wider">Customer Care</span><p class="text-white text-sm font-semibold">+91-90000-00000</p></div>
                                </a>
                                <a href="mailto:info@agcxpress.com" class="footer-contact-item">
                                    <div class="footer-contact-icon"><i class="fas fa-envelope"></i></div>
                                    <div><span class="text-gray-500 text-[10px] uppercase tracking-wider">Email Us</span><p class="text-white text-sm font-semibold">info@agcxpress.com</p></div>
                                </a>
                                <div class="footer-contact-item">
                                    <div class="footer-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                                    <div><span class="text-gray-500 text-[10px] uppercase tracking-wider">Head Office</span><p class="text-white text-sm font-semibold">Chakan, Pune, Maharashtra</p></div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Links -->
                        <div class="lg:col-span-2" data-aos="fade-up" data-aos-delay="100">
                            <h4 class="footer-heading">Quick Links</h4>
                            <div class="mt-4 flex flex-col gap-3">
                                <a class="footer-link-new" href="{{ route('services') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Services</a>
                                <a class="footer-link-new" href="{{ route('network') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Network</a>
                                <a class="footer-link-new" href="{{ route('industries') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Industries</a>
                                <a class="footer-link-new" href="{{ route('tracking') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Tracking</a>
                                <a class="footer-link-new" href="{{ route('blog.index') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Blog</a>
                                <a class="footer-link-new" href="{{ route('quote') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Get Quote</a>
                                <a class="footer-link-new" href="{{ route('contact') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Contact</a>
                                <a class="footer-link-new" href="{{ route('about') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> About</a>
                            </div>
                        </div>

                        <!-- Company -->
                        <div class="lg:col-span-2" data-aos="fade-up" data-aos-delay="200">
                            <h4 class="footer-heading">Company</h4>
                            <div class="mt-4 flex flex-col gap-3">
                                <a class="footer-link-new" href="{{ route('faq') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> FAQ</a>
                                <a class="footer-link-new" href="{{ route('careers') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Careers</a>
                                <a class="footer-link-new" href="{{ route('privacy') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Privacy Policy</a>
                                <a class="footer-link-new" href="{{ route('terms') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Terms of Service</a>
                                <a class="footer-link-new" href="{{ route('login') }}"><i class="fas fa-chevron-right text-[8px] text-primary-500"></i> Client Portal</a>
                            </div>
                        </div>

                        <!-- Partners & Newsletter -->
                        <div class="lg:col-span-4" data-aos="fade-up" data-aos-delay="300">
                            <h4 class="footer-heading">Trusted Partners</h4>
                            <div class="mt-4 overflow-hidden rounded-xl border border-white/10 bg-white/5 p-3">
                                @if($brandLoop->isNotEmpty())
                                    <div class="brand-marquee">
                                        @foreach($brandLoop as $brand)
                                            <div class="brand-chip-new"><img src="{{ asset($brand) }}" alt="Brand"></div>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="px-2 py-6 text-sm text-gray-400">Premium logistics network across major Indian corridors.</p>
                                @endif
                            </div>
                            <div class="mt-6">
                                <h4 class="footer-heading">Follow Us</h4>
                                <div class="mt-3 flex gap-3">
                                    <a href="#" class="social-icon-btn"><i class="fab fa-facebook-f"></i></a>
                                    <a href="#" class="social-icon-btn"><i class="fab fa-twitter"></i></a>
                                    <a href="#" class="social-icon-btn"><i class="fab fa-linkedin-in"></i></a>
                                    <a href="#" class="social-icon-btn"><i class="fab fa-instagram"></i></a>
                                    <a href="#" class="social-icon-btn"><i class="fab fa-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="border-t border-white/10">
                    <div class="mx-auto max-w-7xl px-6 py-5 flex flex-col md:flex-row items-center justify-between gap-3 text-xs text-gray-500">
                        <p>&copy; {{ date('Y') }} AGC Xpress. All Rights Reserved. Precision Cargo Infrastructure.</p>
                        <div class="flex items-center gap-6">
                            <a class="hover:text-primary-500 transition" href="{{ route('privacy') }}">Privacy</a>
                            <a class="hover:text-primary-500 transition" href="{{ route('terms') }}">Terms</a>
                            <a class="hover:text-primary-500 transition" href="{{ route('contact') }}">Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <!-- AOS Init -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>AOS.init({ duration: 800, once: true, offset: 80, easing: 'ease-out-cubic' });</script>
</body>
</html>
