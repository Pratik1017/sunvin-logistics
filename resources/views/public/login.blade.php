@extends('layouts.app')
@section('title', 'Login | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] flex items-center py-12 lg:py-20 bg-slate-50">
  {{-- Background Elements --}}
  <div class="absolute inset-0 z-0 overflow-hidden">
    <div class="absolute -top-40 -right-40 w-[600px] h-[600px] bg-primary-400/10 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -left-40 w-[600px] h-[600px] bg-accent-400/10 rounded-full blur-3xl"></div>
  </div>

  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    <div class="grid gap-12 lg:grid-cols-2 items-center">
      
      {{-- Login Form --}}
      <div class="max-w-md mx-auto lg:mx-0 w-full" data-aos="fade-right">
        <div class="bg-white/80 backdrop-blur-xl border border-white p-8 sm:p-10 rounded-3xl shadow-2xl shadow-primary-500/5">
          <div class="mb-8">
            <span class="inline-block px-3 py-1 rounded-full bg-primary-50 text-primary-600 text-xs font-bold tracking-wider uppercase mb-3">Portal Access</span>
            <h1 class="text-3xl font-extrabold text-slate-900 font-display">Welcome Back</h1>
            <p class="mt-2 text-slate-500 text-sm">Sign in to your AGC Xpress portal to manage operations, shipments, and billing.</p>
          </div>

          <form method="POST" action="{{ route('login.attempt') }}" class="space-y-5">
            @csrf
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address</label>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fas fa-envelope text-slate-400"></i>
                </div>
                <input name="email" type="email" placeholder="you@example.com" class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <div class="flex items-center justify-between mb-1.5">
                <label class="block text-sm font-semibold text-slate-700">Password</label>
                <a href="#" class="text-xs font-semibold text-primary-600 hover:text-primary-700">Forgot Password?</a>
              </div>
              <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                  <i class="fas fa-lock text-slate-400"></i>
                </div>
                <input name="password" type="password" placeholder="••••••••" class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
              </div>
            </div>

            <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-bold rounded-xl shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
              Sign In <i class="fas fa-arrow-right text-sm"></i>
            </button>
          </form>
        </div>
      </div>

      {{-- Demo Access Info --}}
      <div class="lg:pl-8" data-aos="fade-left">
        <h2 class="text-2xl font-bold text-slate-900 mb-6 font-display">Demo Credentials</h2>
        <div class="grid sm:grid-cols-2 gap-4">
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-primary-50 flex items-center justify-center mb-3">
              <i class="fas fa-shield-alt text-primary-600"></i>
            </div>
            <p class="font-bold text-slate-900">Super Admin</p>
            <p class="text-slate-500 text-sm mt-1 mb-2 font-mono bg-slate-50 px-2 py-1 rounded inline-block">admin@agcxpress.com</p>
          </div>
          
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-blue-50 flex items-center justify-center mb-3">
              <i class="fas fa-user-tie text-blue-600"></i>
            </div>
            <p class="font-bold text-slate-900">Operations</p>
            <p class="text-slate-500 text-sm mt-1 mb-2 font-mono bg-slate-50 px-2 py-1 rounded inline-block">ops@agcxpress.com</p>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center mb-3">
              <i class="fas fa-building text-amber-600"></i>
            </div>
            <p class="font-bold text-slate-900">Hub Manager</p>
            <p class="text-slate-500 text-sm mt-1 mb-2 font-mono bg-slate-50 px-2 py-1 rounded inline-block">hub@agcxpress.com</p>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
            <div class="w-10 h-10 rounded-xl bg-emerald-50 flex items-center justify-center mb-3">
              <i class="fas fa-user text-emerald-600"></i>
            </div>
            <p class="font-bold text-slate-900">Customer</p>
            <p class="text-slate-500 text-sm mt-1 mb-2 font-mono bg-slate-50 px-2 py-1 rounded inline-block">client@agcxpress.com</p>
          </div>

          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition sm:col-span-2">
            <div class="flex items-center gap-4">
              <div class="w-10 h-10 rounded-xl bg-purple-50 flex items-center justify-center shrink-0">
                <i class="fas fa-truck text-purple-600"></i>
              </div>
              <div>
                <p class="font-bold text-slate-900">Driver</p>
                <p class="text-slate-500 text-sm mt-0.5 font-mono bg-slate-50 px-2 py-0.5 rounded inline-block">driver@agcxpress.com</p>
              </div>
            </div>
          </div>
        </div>
        
        <div class="mt-6 flex items-center gap-3 bg-slate-900 text-white p-4 rounded-xl">
          <i class="fas fa-info-circle text-primary-400 text-xl"></i>
          <p class="text-sm">Password for all demo accounts is <span class="font-mono bg-white/10 px-2 py-1 rounded font-bold ml-1">password</span></p>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
