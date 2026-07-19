<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: true, mobileMenu: false }" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin Panel | AGC Xpress')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    @yield('page_styles')
    <style>
        .admin-sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #0C1527 0%, #162240 50%, #1B2A4A 100%);
            transition: width 0.3s cubic-bezier(0.25, 0.1, 0.25, 1), transform 0.3s ease;
            overflow-y: auto;
            overflow-x: hidden;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.1) transparent;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            z-index: 50;
            padding-bottom: 20px;
        }
        .admin-sidebar.collapsed { width: 72px; }
        .admin-sidebar .nav-text { transition: opacity 0.2s ease; white-space: nowrap; }
        .admin-sidebar.collapsed .nav-text { opacity: 0; pointer-events: none; width: 0; }
        .admin-sidebar.collapsed .sidebar-logo-text { display: none; }
        .admin-sidebar.collapsed .sidebar-section-label { display: none; }
        .admin-sidebar.collapsed .nav-badge { display: none; }

        .admin-main {
            margin-left: 260px;
            transition: margin-left 0.3s cubic-bezier(0.25, 0.1, 0.25, 1);
            min-height: 100vh;
            background: #f1f5f9;
        }
        .admin-main.sidebar-collapsed { margin-left: 72px; }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            color: rgba(255,255,255,0.6);
            transition: all 0.2s ease;
            margin: 2px 8px;
            position: relative;
            text-decoration: none;
        }
        .sidebar-link:hover {
            color: rgba(255,255,255,0.95);
            background: rgba(255,255,255,0.08);
        }
        .sidebar-link.active {
            color: #fff;
            background: linear-gradient(135deg, rgba(14,165,233,0.2), rgba(14,165,233,0.1));
            border: 1px solid rgba(14,165,233,0.25);
        }
        .sidebar-link.active::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 25%;
            bottom: 25%;
            width: 3px;
            border-radius: 0 3px 3px 0;
            background: #0ea5e9;
        }
        .sidebar-link i { width: 20px; text-align: center; font-size: 14px; flex-shrink: 0; }
        .sidebar-section-label {
            padding: 16px 24px 6px;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: rgba(255,255,255,0.25);
        }
        .nav-badge {
            font-size: 10px;
            padding: 2px 7px;
            border-radius: 999px;
            font-weight: 700;
            line-height: 1;
            margin-left: auto;
        }

        /* Admin header bar */
        .admin-topbar {
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(16px) saturate(180%);
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 40;
        }

        /* Metric cards */
        .admin-metric-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 20px;
            transition: all 0.3s cubic-bezier(0.25, 0.1, 0.25, 1);
            position: relative;
            overflow: hidden;
        }
        .admin-metric-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(135deg, var(--card-accent, #0ea5e9), var(--card-accent-end, #fbbf24));
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .admin-metric-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,0.06); }
        .admin-metric-card:hover::before { transform: scaleX(1); }

        /* Admin table */
        .admin-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .admin-table thead th {
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            background: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
            text-align: left;
            white-space: nowrap;
        }
        .admin-table tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .admin-table tbody tr { transition: background 0.15s ease; }
        .admin-table tbody tr:hover { background: #fafbfe; }

        /* Admin form styles */
        .admin-input {
            width: 100%;
            padding: 10px 14px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
            background: #fff;
            color: #1e293b;
        }
        .admin-input:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14,165,233,0.1);
        }
        .admin-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        /* Status badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }
        .status-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }
        .badge-success { background: #ecfdf5; color: #065f46; }
        .badge-success::before { background: #10b981; }
        .badge-warning { background: #fffbeb; color: #92400e; }
        .badge-warning::before { background: #f59e0b; }
        .badge-danger { background: #fef2f2; color: #991b1b; }
        .badge-danger::before { background: #ef4444; }
        .badge-info { background: #eff6ff; color: #1e40af; }
        .badge-info::before { background: #3b82f6; }
        .badge-neutral { background: #f8fafc; color: #475569; }
        .badge-neutral::before { background: #94a3b8; }

        /* Admin buttons */
        .admin-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s ease;
            cursor: pointer;
            border: none;
            text-decoration: none;
        }
        .admin-btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: #fff;
            box-shadow: 0 2px 8px rgba(14,165,233,0.25);
        }
        .admin-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(14,165,233,0.35); }
        .admin-btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; }
        .admin-btn-secondary:hover { background: #e2e8f0; }
        .admin-btn-danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
        .admin-btn-danger:hover { background: #fee2e2; }
        .admin-btn-sm { padding: 5px 10px; font-size: 11px; border-radius: 8px; }

        /* Admin card */
        .admin-card {
            background: #fff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }
        .admin-card-header {
            padding: 16px 20px;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .admin-card-body { padding: 20px; }

        /* Responsive */
        @media (max-width: 1023px) {
            .admin-sidebar {
                transform: translateX(-100%);
                position: fixed;
                z-index: 60;
                width: 260px !important;
            }
            .admin-sidebar.mobile-open { transform: translateX(0); }
            .admin-main { margin-left: 0 !important; }
            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 55;
                backdrop-filter: blur(4px);
            }
        }
    </style>
</head>
<body class="h-full antialiased font-sans bg-slate-100">
    @php
        $currentRoute = request()->route()?->getName() ?? '';
        $userRole = auth()->user()?->role ?? '';
        $isSuperAdmin = in_array($userRole, ['super_admin', 'operations_manager']);
        $abilities = $abilities ?? [];
    @endphp

    <!-- Mobile Sidebar Overlay -->
    <div x-show="mobileMenu" @click="mobileMenu = false" class="sidebar-overlay lg:hidden" x-transition.opacity></div>

    <!-- Sidebar -->
    <aside class="admin-sidebar" :class="{ 'collapsed': !sidebarOpen && window.innerWidth >= 1024, 'mobile-open': mobileMenu }">
        <!-- Logo -->
        <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center flex-shrink-0">
                <i class="fas fa-shipping-fast text-white text-sm"></i>
            </div>
            <span class="nav-text sidebar-logo-text text-white font-extrabold text-base tracking-tight">AGC <span class="text-primary-500">Xpress</span></span>
            <button @click="mobileMenu = false" class="lg:hidden ml-auto text-white/50 hover:text-white">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav class="py-3">
            <div class="sidebar-section-label">Main</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ $currentRoute === 'admin.dashboard' ? 'active' : '' }}">
                <i class="fas fa-th-large"></i>
                <span class="nav-text">Dashboard</span>
            </a>
            <a href="{{ route('admin.shipments.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.shipments') ? 'active' : '' }}">
                <i class="fas fa-box"></i>
                <span class="nav-text">Shipments</span>
            </a>
            <a href="{{ route('admin.workers.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.workers') ? 'active' : '' }}">
                <i class="fas fa-hard-hat"></i>
                <span class="nav-text">Workers</span>
            </a>

            <div class="sidebar-section-label">Operations</div>
            <a href="{{ route('admin.drivers') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.drivers') ? 'active' : '' }}">
                <i class="fas fa-id-card-alt"></i>
                <span class="nav-text">Drivers</span>
            </a>
            <a href="{{ route('admin.vehicles') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.vehicles') ? 'active' : '' }}">
                <i class="fas fa-truck"></i>
                <span class="nav-text">Vehicles</span>
            </a>
            <a href="{{ route('admin.hubs') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.hubs') ? 'active' : '' }}">
                <i class="fas fa-map-pin"></i>
                <span class="nav-text">Hubs</span>
            </a>
            <a href="{{ route('admin.warehouses') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.warehouses') ? 'active' : '' }}">
                <i class="fas fa-warehouse"></i>
                <span class="nav-text">Warehouses</span>
            </a>
            <a href="{{ route('admin.customers') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.customers') ? 'active' : '' }}">
                <i class="fas fa-users"></i>
                <span class="nav-text">Customers</span>
            </a>

            <div class="sidebar-section-label">Finance</div>
            <a href="{{ route('admin.invoices') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.invoices') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i>
                <span class="nav-text">Invoices</span>
            </a>
            <a href="{{ route('admin.payments') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.payments') ? 'active' : '' }}">
                <i class="fas fa-credit-card"></i>
                <span class="nav-text">Payments</span>
            </a>

            <div class="sidebar-section-label">Logistics</div>
            <a href="{{ route('admin.pickup_requests') }}" class="sidebar-link {{ $currentRoute === 'admin.pickup_requests' ? 'active' : '' }}">
                <i class="fas fa-hand-holding-box"></i>
                <span class="nav-text">Pickup Requests</span>
            </a>
            <a href="{{ route('admin.tracking_logs') }}" class="sidebar-link {{ $currentRoute === 'admin.tracking_logs' ? 'active' : '' }}">
                <i class="fas fa-route"></i>
                <span class="nav-text">Tracking Logs</span>
            </a>
            <a href="{{ route('admin.lorry_receipts.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.lorry_receipts') ? 'active' : '' }}">
                <i class="fas fa-file-alt"></i>
                <span class="nav-text">Lorry Receipts</span>
            </a>

            @if($isSuperAdmin)
            <div class="sidebar-section-label">Administration</div>
            <a href="{{ route('admin.access_management') }}" class="sidebar-link {{ $currentRoute === 'admin.access_management' ? 'active' : '' }}">
                <i class="fas fa-shield-alt"></i>
                <span class="nav-text">Access Management</span>
            </a>
            <a href="{{ route('admin.documents.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.documents') ? 'active' : '' }}">
                <i class="fas fa-folder-open"></i>
                <span class="nav-text">Document Center</span>
            </a>
            <a href="{{ route('admin.careers.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.careers') ? 'active' : '' }}">
                <i class="fas fa-briefcase"></i>
                <span class="nav-text">Careers</span>
            </a>
            <a href="{{ route('admin.blog.index') }}" class="sidebar-link {{ str_starts_with($currentRoute, 'admin.blog') ? 'active' : '' }}">
                <i class="fas fa-pen-fancy"></i>
                <span class="nav-text">Blog</span>
            </a>
            @endif

            <div class="sidebar-section-label">Insights</div>
            <a href="{{ route('admin.reports') }}" class="sidebar-link {{ $currentRoute === 'admin.reports' ? 'active' : '' }}">
                <i class="fas fa-chart-bar"></i>
                <span class="nav-text">Reports</span>
            </a>
            <a href="{{ route('admin.analytics') }}" class="sidebar-link {{ $currentRoute === 'admin.analytics' ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i>
                <span class="nav-text">Analytics</span>
            </a>
            <a href="{{ route('admin.platform_updates') }}" class="sidebar-link {{ $currentRoute === 'admin.platform_updates' ? 'active' : '' }}">
                <i class="fas fa-rocket"></i>
                <span class="nav-text">Platform Updates</span>
            </a>

            <!-- Bottom Links -->
            <div class="mt-6 border-t border-white/10 pt-3">
                <a href="{{ route('home') }}" class="sidebar-link">
                    <i class="fas fa-globe"></i>
                    <span class="nav-text">Public Site</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="sidebar-link w-full text-left text-red-400 hover:text-red-300 hover:bg-red-500/10">
                        <i class="fas fa-sign-out-alt"></i>
                        <span class="nav-text">Logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main" :class="{ 'sidebar-collapsed': !sidebarOpen && window.innerWidth >= 1024 }">
        <!-- Top Bar -->
        <header class="admin-topbar">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex items-center justify-center w-9 h-9 rounded-lg hover:bg-slate-100 transition text-slate-500">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <button @click="mobileMenu = !mobileMenu" class="lg:hidden flex items-center justify-center w-9 h-9 rounded-lg hover:bg-slate-100 transition text-slate-500">
                    <i class="fas fa-bars text-sm"></i>
                </button>
                <div>
                    <h2 class="font-bold text-slate-800 text-sm">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-xs text-slate-400">@yield('page_subtitle', 'AGC Xpress Admin')</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('home') }}" class="hidden md:flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-50 text-primary-600 hover:bg-primary-100 transition text-xs font-bold" title="Visit Home Page">
                    <i class="fas fa-external-link-alt"></i> Visit Site
                </a>
                <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-100 text-xs font-bold text-slate-600">
                    <i class="fas fa-user-shield text-primary-500"></i>
                    {{ strtoupper(str_replace('_', ' ', auth()->user()->role ?? 'admin')) }}
                </span>
                <div class="flex items-center gap-2 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-gradient-to-br from-primary-500 to-primary-700 flex items-center justify-center text-white text-xs font-bold">
                        {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                    </div>
                    <span class="hidden md:block text-sm font-semibold text-slate-700">{{ auth()->user()->name ?? 'Admin' }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0 pl-3 border-l border-slate-200">
                    @csrf
                    <button type="submit" class="flex items-center justify-center w-8 h-8 rounded-lg text-rose-500 hover:bg-rose-50 transition" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Page Content -->
        <main class="p-4 lg:p-6">
            @if(session('success'))
                <div class="mb-4 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    <i class="fas fa-check-circle text-emerald-500"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <i class="fas fa-exclamation-circle text-red-500"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="font-semibold mb-1"><i class="fas fa-exclamation-triangle mr-1"></i> Validation Errors</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
