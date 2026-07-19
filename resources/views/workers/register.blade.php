@extends('layouts.app')
@section('title', 'Worker Registration | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-20 bg-slate-50">
  {{-- Background Elements --}}
  <div class="absolute inset-0 z-0 overflow-hidden pointer-events-none">
    <div class="absolute top-0 right-0 w-[800px] h-[800px] bg-primary-400/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
  </div>

  <div class="mx-auto w-full max-w-4xl px-4 lg:px-6 relative z-10">
    <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden" data-aos="fade-up">
      <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary-600 to-accent-600"></div>
      
      <div class="mb-8 text-center">
        <div class="w-16 h-16 rounded-2xl bg-primary-50 flex items-center justify-center mx-auto mb-4">
          <i class="fas fa-truck text-primary-600 text-2xl"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-slate-900 font-display">Worker Registration</h1>
        <p class="mt-2 text-slate-500 text-sm max-w-lg mx-auto">Register as a delivery partner with AGC Xpress. Fill all required details below and our operations team will review your profile.</p>
      </div>

      @if($errors->any())
        <div class="mb-8 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
          <p class="font-bold flex items-center gap-2"><i class="fas fa-exclamation-circle text-red-500"></i> Please fix the following errors:</p>
          <ul class="mt-2 list-disc pl-5 space-y-1 text-red-600">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('workers.register.store') }}" class="space-y-8">
        @csrf

        {{-- Personal Information --}}
        <div>
          <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-4 flex items-center gap-2">
            <i class="fas fa-user-circle text-slate-400"></i> Personal Information
          </h2>
          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Full Name *</label>
              <input type="text" name="full_name" value="{{ old('full_name') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email Address *</label>
              <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Phone Number *</label>
              <input type="tel" name="phone_number" value="{{ old('phone_number') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">City *</label>
              <input type="text" name="city" value="{{ old('city') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
            </div>
            <div class="sm:col-span-2">
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Address *</label>
              <textarea name="address" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm resize-y" required>{{ old('address') }}</textarea>
            </div>
          </div>
        </div>

        {{-- Document Information --}}
        <div>
          <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-4 flex items-center gap-2">
            <i class="fas fa-id-card text-slate-400"></i> Document Information
          </h2>
          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Aadhar Number *</label>
              <input type="text" name="aadhar_number" value="{{ old('aadhar_number') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm font-mono" required>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Driving License Number *</label>
              <input type="text" name="driving_license_number" value="{{ old('driving_license_number') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm font-mono uppercase" required>
            </div>
          </div>
        </div>

        {{-- Vehicle Information --}}
        <div>
          <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-4 flex items-center gap-2">
            <i class="fas fa-motorcycle text-slate-400"></i> Vehicle Information
          </h2>
          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Vehicle Type *</label>
              <select name="vehicle_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm appearance-none bg-no-repeat bg-[right_1rem_center] bg-[length:1.2em_1.2em]" style="background-image: url('data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%2394a3b8%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E');" required>
                <option value="">Select vehicle type</option>
                @foreach($vehicleTypes as $type)
                  <option value="{{ $type }}" {{ old('vehicle_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Vehicle Number *</label>
              <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm font-mono uppercase" placeholder="e.g. MH12AB1234" required>
            </div>
          </div>
        </div>

        {{-- Joining Information --}}
        <div>
          <h2 class="text-lg font-bold text-slate-800 border-b border-slate-200 pb-2 mb-4 flex items-center gap-2">
            <i class="fas fa-calendar-alt text-slate-400"></i> Joining Information
          </h2>
          <div class="grid gap-5 sm:grid-cols-2">
            <div>
              <label class="block text-sm font-semibold text-slate-700 mb-1.5">Expected Joining Date *</label>
              <input type="date" name="joining_date" value="{{ old('joining_date') }}" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
            </div>
          </div>
        </div>

        <div class="pt-4 border-t border-slate-200">
          <button type="submit" class="w-full sm:w-auto px-8 py-4 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-bold rounded-xl shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition-all duration-200 flex items-center justify-center gap-2">
            Submit Registration <i class="fas fa-arrow-right text-sm"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
