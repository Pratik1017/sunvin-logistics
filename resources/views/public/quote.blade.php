@extends('layouts.app')
@section('title', 'Get Quote | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-20 bg-slate-50">
  {{-- Background Elements --}}
  <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary-400/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
  </div>

  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @php
        $quoteVisual = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/contact/*')))->first();
        $quoteVisualPath = $quoteVisual ? 'assets/images/contact/' . basename($quoteVisual) : null;
    @endphp

    <div class="grid gap-10 lg:grid-cols-5">
      {{-- Quote Form --}}
      <div class="lg:col-span-3" data-aos="fade-up">
        <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden">
          <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-amber-500 to-amber-600"></div>
          
          <div class="mb-8">
            <span class="inline-block px-3 py-1 rounded-full bg-amber-50 text-amber-600 text-xs font-bold tracking-wider uppercase mb-3">Quotation Desk</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 font-display">Get a Shipping Quote</h1>
            <p class="mt-2 text-slate-500 text-sm">Fill out the details below, and our pricing team will get back to you with a competitive estimate.</p>
          </div>
          
          <form method="POST" class="grid gap-5 sm:grid-cols-2">
            @csrf
            
            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Service Type *</label>
              <select name="service_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1.2em_1.2em]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2394a3b8%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E');" required>
                <option value="">Select Service</option>
                <option value="Local Delivery">Local Delivery</option>
                <option value="Intercity Delivery">Intercity Delivery</option>
                <option value="Interstate Delivery">Interstate Delivery</option>
                <option value="Warehousing">Warehousing</option>
                <option value="B2B Logistics">B2B Logistics</option>
              </select>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Origin City *</label>
              <div class="relative">
                <i class="fas fa-map-marker-alt absolute left-4 top-3.5 text-slate-400"></i>
                <input name="origin_city" placeholder="e.g., Pune" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>

            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Destination City *</label>
              <div class="relative">
                <i class="fas fa-location-arrow absolute left-4 top-3.5 text-slate-400"></i>
                <input name="destination_city" placeholder="e.g., Mumbai" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Approx. Weight (kg) *</label>
              <div class="relative">
                <i class="fas fa-weight-hanging absolute left-4 top-3.5 text-slate-400"></i>
                <input name="weight_kg" type="number" step="0.01" placeholder="0.00" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name *</label>
              <div class="relative">
                <i class="fas fa-user absolute left-4 top-3.5 text-slate-400"></i>
                <input name="name" placeholder="John Doe" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address *</label>
              <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                <input name="email" type="email" placeholder="john@example.com" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone Number *</label>
              <div class="relative">
                <i class="fas fa-phone-alt absolute left-4 top-3.5 text-slate-400"></i>
                <input name="phone" placeholder="+91 90000 00000" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm" required>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Additional Details</label>
              <textarea name="notes" placeholder="Tell us about cargo type, special handling requirements, or timeline..." rows="4" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 transition-colors text-sm resize-y"></textarea>
            </div>
            
            <div class="sm:col-span-2 pt-2">
              <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-amber-500 to-amber-600 text-white font-bold rounded-xl shadow-lg shadow-amber-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                Submit Quote Request <i class="fas fa-paper-plane text-sm"></i>
              </button>
              <p class="text-center text-xs text-slate-400 mt-4"><i class="fas fa-lock mr-1"></i> Your information is secure. We never share your data.</p>
            </div>
          </form>
        </div>
      </div>

      {{-- Sidebar Info --}}
      <div class="lg:col-span-2 space-y-6" data-aos="fade-left" data-aos-delay="100">
        <div class="bg-gradient-to-br from-slate-900 to-slate-800 rounded-3xl p-8 text-white shadow-xl relative overflow-hidden">
          <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full blur-2xl -translate-y-1/2 translate-x-1/2"></div>
          <div class="w-12 h-12 bg-white/10 rounded-2xl flex items-center justify-center mb-6">
            <i class="fas fa-bolt text-amber-400 text-xl"></i>
          </div>
          <h2 class="text-2xl font-bold font-display mb-3">Fast Proposal Turnaround</h2>
          <p class="text-slate-300 text-sm leading-relaxed mb-6">Submit lane details and receive a practical, SLA-driven estimate from our operations team within hours.</p>
          <ul class="space-y-3">
            <li class="flex items-start gap-3 text-sm text-slate-300"><i class="fas fa-check-circle text-amber-400 mt-0.5"></i> Competitive B2B rates</li>
            <li class="flex items-start gap-3 text-sm text-slate-300"><i class="fas fa-check-circle text-amber-400 mt-0.5"></i> Transparent pricing with no hidden fees</li>
            <li class="flex items-start gap-3 text-sm text-slate-300"><i class="fas fa-check-circle text-amber-400 mt-0.5"></i> Custom SLA formulation</li>
          </ul>
        </div>
        
        @if($quoteVisualPath)
        <div class="rounded-3xl overflow-hidden shadow-lg h-64 relative group">
          <img src="{{ asset($quoteVisualPath) }}" alt="Quote support" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-slate-900/20 to-transparent"></div>
          <div class="absolute bottom-6 left-6 right-6">
            <p class="text-white font-bold tracking-wide">Dedicated Cargo Planning Team</p>
          </div>
        </div>
        @endif
        
        <div class="bg-white rounded-3xl p-6 border border-slate-200 shadow-sm flex items-center gap-4">
          <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center shrink-0">
            <i class="fas fa-phone-alt text-slate-600"></i>
          </div>
          <div>
            <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Need immediate help?</p>
            <a href="tel:+919000000000" class="text-lg font-bold text-slate-900 hover:text-primary-600 transition">+91-90000-00000</a>
          </div>
        </div>
      </div>
      
    </div>
  </div>
</div>
@endsection
