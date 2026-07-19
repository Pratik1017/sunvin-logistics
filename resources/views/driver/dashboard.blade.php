@extends('layouts.app')
@section('title', 'Driver Dashboard | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @include('driver.partials.alerts')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center">
          <i class="fas fa-steering-wheel text-primary-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Driver Dashboard</h1>
          <p class="text-sm text-slate-500">Overview of your field workload.</p>
        </div>
      </div>
      <span class="rounded-full border border-primary-200 bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700 shadow-sm">Field Operations</span>
    </div>

    @include('driver.partials.nav')

    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-aos="fade-up">
      <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity"><i class="fas fa-boxes text-4xl text-primary-600"></i></div>
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Assigned</p>
        <p class="text-3xl font-extrabold text-slate-900">{{ $summary['assigned_total'] }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity"><i class="fas fa-truck text-4xl text-amber-600"></i></div>
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">In Progress</p>
        <p class="text-3xl font-extrabold text-amber-600">{{ $summary['in_progress'] }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity"><i class="fas fa-exclamation-triangle text-4xl text-rose-600"></i></div>
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Exceptions</p>
        <p class="text-3xl font-extrabold text-rose-600">{{ $summary['exceptions_open'] }}</p>
      </div>
      <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden group">
        <div class="absolute top-0 right-0 p-4 opacity-10 group-hover:opacity-20 transition-opacity"><i class="fas fa-camera text-4xl text-indigo-600"></i></div>
        <p class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-1">Proof Pending</p>
        <p class="text-3xl font-extrabold text-indigo-600">{{ $summary['proof_pending'] }}</p>
      </div>
    </div>

    <div class="mt-8 grid gap-8 lg:grid-cols-3">
      <div class="lg:col-span-1 space-y-6" data-aos="fade-up" data-aos-delay="100">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-xl shadow-slate-200/40 relative overflow-hidden">
          <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary-600 to-accent-600"></div>
          <h2 class="text-lg font-bold text-slate-900 mb-2 flex items-center gap-2"><i class="fas fa-bolt text-amber-500"></i> Quick Start</h2>
          <p class="text-sm text-slate-500">Use the tabs above to perform status updates, report exceptions, upload delivery proofs, or check all assignments.</p>
        </div>
      </div>

      <div class="lg:col-span-2" data-aos="fade-up" data-aos-delay="200">
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-xl shadow-slate-200/40">
          <div class="flex items-center justify-between gap-3 mb-6">
            <h2 class="text-lg font-bold text-slate-900 flex items-center gap-2"><i class="fas fa-bell text-slate-400"></i> Notifications</h2>
            <form method="POST" action="{{ route('driver.notifications.clear') }}" onsubmit="return confirm('Clear all your notifications?');">
              @csrf
              @method('DELETE')
              <button class="px-3 py-1.5 text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-100 rounded-lg transition">Clear All</button>
            </form>
          </div>

          @if($deliveryNotifications->isEmpty())
            <div class="text-center py-8">
              <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                <i class="fas fa-bell-slash text-slate-300 text-xl"></i>
              </div>
              <p class="text-slate-500 text-sm font-medium">No notifications yet.</p>
            </div>
          @else
            <ul class="space-y-3">
              @foreach($deliveryNotifications as $notification)
                <li class="rounded-xl border border-slate-100 bg-slate-50/50 p-4 hover:bg-slate-50 transition">
                  <div class="flex flex-wrap items-start justify-between gap-2 mb-2">
                    <p class="font-bold text-slate-800 text-sm">{{ strtoupper($notification->event_type) }}</p>
                    <form method="POST" action="{{ route('driver.notifications.delete', $notification) }}" onsubmit="return confirm('Delete this notification?');">
                      @csrf
                      @method('DELETE')
                      <button class="text-slate-400 hover:text-rose-500 transition"><i class="fas fa-times"></i></button>
                    </form>
                  </div>
                  <p class="text-sm text-slate-600 mb-2">{{ $notification->message }}</p>
                  <div class="flex items-center gap-2 text-[11px] font-semibold text-slate-400">
                    <span class="bg-slate-200/50 px-2 py-0.5 rounded text-slate-500">{{ strtoupper($notification->channel) }}</span>
                    <span><i class="far fa-clock mr-1"></i>{{ $notification->created_at?->format('d M Y h:i A') }}</span>
                  </div>
                </li>
              @endforeach
            </ul>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
