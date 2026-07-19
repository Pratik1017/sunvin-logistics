@extends('layouts.app')
@section('title', 'Contact Us | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-20 bg-slate-50">
  {{-- Background Elements --}}
  <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary-400/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
  </div>

  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @php
        $contactImage = collect(\Illuminate\Support\Facades\File::glob(public_path('assets/images/contact/*')))->last();
        $contactImagePath = $contactImage ? 'assets/images/contact/' . basename($contactImage) : null;
    @endphp

    <div class="grid gap-10 lg:grid-cols-5 mb-16">
      {{-- Hero Text --}}
      <div class="lg:col-span-3 lg:pr-12" data-aos="fade-right">
        <span class="inline-block px-3 py-1 rounded-full bg-primary-50 text-primary-600 text-xs font-bold tracking-wider uppercase mb-3">Connect With AGC</span>
        <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 font-display leading-tight mb-6">Let's Build Your Next Logistics Advantage</h1>
        <p class="text-lg text-slate-600 mb-8 leading-relaxed">Whether you need enterprise cargo solutions, warehousing space, or API integration support, our team is ready to assist you.</p>
        
        <div class="grid sm:grid-cols-2 gap-6">
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-50 flex items-center justify-center shrink-0">
              <i class="fas fa-headset text-primary-600 text-xl"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">Support Window</p>
              <p class="font-bold text-slate-900">Mon-Sat, 8AM-9PM</p>
            </div>
          </div>
          
          <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-start gap-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center shrink-0">
              <i class="fas fa-stopwatch text-emerald-600 text-xl"></i>
            </div>
            <div>
              <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold mb-1">Response SLA</p>
              <p class="font-bold text-slate-900">Within 2 Hours</p>
            </div>
          </div>
        </div>
      </div>
      
      {{-- Image --}}
      <div class="lg:col-span-2 relative h-[300px] lg:h-auto" data-aos="fade-left">
        @if($contactImagePath)
        <div class="absolute inset-0 rounded-3xl overflow-hidden shadow-2xl">
          <img src="{{ asset($contactImagePath) }}" alt="AGC contact team" class="w-full h-full object-cover">
          <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 to-transparent"></div>
          <div class="absolute bottom-6 left-6 right-6">
            <p class="text-white font-bold text-lg">Support That Moves At Cargo Speed</p>
          </div>
        </div>
        @else
        <div class="absolute inset-0 rounded-3xl bg-gradient-to-br from-primary-600 to-accent-600 shadow-2xl flex items-center justify-center">
          <i class="fas fa-headset text-white/50 text-6xl"></i>
        </div>
        @endif
      </div>
    </div>

    <div class="grid gap-10 lg:grid-cols-5">
      {{-- Contact Form --}}
      <div class="lg:col-span-3" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-slate-200/50 border border-slate-100">
          <h2 class="text-2xl font-bold text-slate-900 font-display mb-6">Send us a message</h2>
          
          <form method="POST" class="grid gap-5 sm:grid-cols-2">
            @csrf
            
            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name *</label>
              <div class="relative">
                <i class="fas fa-user absolute left-4 top-3.5 text-slate-400"></i>
                <input name="name" placeholder="John Doe" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address *</label>
              <div class="relative">
                <i class="fas fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                <input name="email" type="email" placeholder="john@example.com" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
              </div>
            </div>
            
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone Number *</label>
              <div class="relative">
                <i class="fas fa-phone-alt absolute left-4 top-3.5 text-slate-400"></i>
                <input name="phone" placeholder="+91 90000 00000" class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
              </div>
            </div>

            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">How can we help? *</label>
              <textarea name="message" placeholder="Please describe your inquiry in detail..." rows="5" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm resize-y" required></textarea>
            </div>
            
            <div class="sm:col-span-2 pt-2">
              <button type="submit" class="py-4 px-8 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-bold rounded-xl shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
                Send Message <i class="fas fa-paper-plane text-sm"></i>
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- Contact Info & Map --}}
      <div class="lg:col-span-2 space-y-6" data-aos="fade-up" data-aos-delay="200">
        <div class="bg-slate-900 rounded-3xl p-8 text-white shadow-xl">
          <h3 class="text-xl font-bold font-display mb-6">Contact Information</h3>
          
          <div class="space-y-6">
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                <i class="fas fa-map-marker-alt text-primary-400"></i>
              </div>
              <div>
                <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Head Office</p>
                <p class="font-medium text-slate-200">Chakan, Pune, Maharashtra<br>India</p>
              </div>
            </div>
            
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                <i class="fas fa-phone-alt text-primary-400"></i>
              </div>
              <div>
                <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Phone</p>
                <a href="tel:+919000000000" class="font-medium text-slate-200 hover:text-primary-400 transition">+91-90000-00000</a>
              </div>
            </div>
            
            <div class="flex items-start gap-4">
              <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center shrink-0">
                <i class="fas fa-envelope text-primary-400"></i>
              </div>
              <div>
                <p class="text-xs text-slate-400 uppercase tracking-wider font-semibold mb-1">Email</p>
                <a href="mailto:info@agcxpress.com" class="font-medium text-slate-200 hover:text-primary-400 transition">info@agcxpress.com</a>
              </div>
            </div>
          </div>
        </div>
        
        <div class="rounded-3xl overflow-hidden shadow-lg h-64 bg-slate-200 border border-slate-200">
          <iframe title="AGC Xpress Location" class="w-full h-full" src="https://www.google.com/maps?q=Chakan%2C%20Pune&output=embed" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
        </div>
      </div>
      
    </div>
  </div>
</div>
@endsection
