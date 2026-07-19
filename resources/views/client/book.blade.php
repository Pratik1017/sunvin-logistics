@extends('layouts.app')
@section('title', 'Book Shipment | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-4xl px-4 lg:px-6 relative z-10">
    <div class="bg-white rounded-3xl p-8 shadow-xl shadow-slate-200/50 border border-slate-100 relative overflow-hidden" data-aos="fade-up">
      <div class="absolute top-0 left-0 w-full h-1.5 bg-gradient-to-r from-primary-600 to-accent-600"></div>
      
      <div class="flex items-center gap-4 mb-8">
        <div class="w-14 h-14 rounded-2xl bg-primary-50 flex items-center justify-center shrink-0">
          <i class="fas fa-box-open text-primary-600 text-xl"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Book New Shipment</h1>
          <p class="text-slate-500 text-sm">Create a new pickup request and generate a tracking ID.</p>
        </div>
      </div>

      <form method="POST" action="{{ route('client.book.store') }}" class="space-y-6">
        @csrf
        
        <div class="grid gap-5 md:grid-cols-2">
          {{-- Routing --}}
          <div class="md:col-span-2">
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-2 mb-4">Routing Details</h3>
            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Origin Hub *</label>
                <select name="origin_hub_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
                  <option value="">Select Origin Hub</option>
                  @foreach($hubs as $hub)
                    <option value="{{ $hub->id }}">{{ $hub->city }} ({{ $hub->city_code }})</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Destination Hub *</label>
                <select name="destination_hub_id" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
                  <option value="">Select Destination Hub</option>
                  @foreach($hubs as $hub)
                    <option value="{{ $hub->id }}">{{ $hub->city }} ({{ $hub->city_code }})</option>
                  @endforeach
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Service Type *</label>
                <select name="service_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" required>
                  <option value="">Select Service</option>
                  <option value="Local Delivery">Local Delivery</option>
                  <option value="Intercity Express">Intercity Express</option>
                  <option value="B2B Cargo">B2B Cargo</option>
                </select>
              </div>
              <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Estimated Weight (kg) *</label>
                <input name="weight_kg" type="number" step="0.01" min="0.1" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" placeholder="0.00" required>
              </div>
            </div>
          </div>

          {{-- Sender & Receiver --}}
          <div>
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-2 mb-4">Sender Information</h3>
            <div class="space-y-4">
              <div><input name="sender_name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" placeholder="Sender Name" required></div>
              <div><input name="sender_phone" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" placeholder="Sender Phone" required></div>
              <div><textarea name="pickup_address" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm resize-y" placeholder="Full Pickup Address" required></textarea></div>
            </div>
          </div>

          <div>
            <h3 class="text-sm font-bold text-slate-800 border-b border-slate-100 pb-2 mb-4">Receiver Information</h3>
            <div class="space-y-4">
              <div><input name="receiver_name" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" placeholder="Receiver Name" required></div>
              <div><input name="receiver_phone" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm" placeholder="Receiver Phone" required></div>
              <div><textarea name="delivery_address" rows="3" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-primary-500/20 focus:border-primary-500 transition-colors text-sm resize-y" placeholder="Full Delivery Address" required></textarea></div>
            </div>
          </div>
        </div>

        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
          <a href="{{ route('client.dashboard') }}" class="px-6 py-3 border border-slate-200 text-slate-600 font-semibold rounded-xl hover:bg-slate-50 transition">Cancel</a>
          <button type="submit" class="px-8 py-3 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-bold rounded-xl shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition flex items-center gap-2">
            Create Shipment <i class="fas fa-check"></i>
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
