@extends('layouts.app')
@section('title', 'Driver Assignments | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @include('driver.partials.alerts')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center">
          <i class="fas fa-tasks text-primary-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Assignments</h1>
          <p class="text-sm text-slate-500">Track all shipments assigned to you</p>
        </div>
      </div>
      <span class="rounded-full border border-primary-200 bg-primary-50 px-3 py-1 text-xs font-semibold text-primary-700 shadow-sm">Operations Queue</span>
    </div>

    @include('driver.partials.nav')

    <div class="mt-8 flex flex-wrap gap-2" data-aos="fade-up">
      @foreach(['all', 'booked', 'picked_up', 'in_transit', 'at_destination_hub', 'out_for_delivery', 'delivery_exception', 'delivered'] as $filter)
        <a href="{{ route('driver.assignments', ['status' => $filter]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $statusFilter === $filter ? 'bg-primary-600 text-white shadow-md shadow-primary-500/30' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
          {{ strtoupper(str_replace('_', ' ', $filter)) }}
        </a>
      @endforeach
    </div>

    <div class="mt-6 bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
      <div class="p-6 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4 bg-slate-50/50">
        <h2 class="text-lg font-bold text-slate-800">Assignment List</h2>
        <div class="flex gap-2">
          <a href="{{ route('driver.dashboard.export', ['queue' => 'assignments', 'format' => 'csv', 'status' => $statusFilter]) }}" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:text-primary-600 transition"><i class="fas fa-file-csv mr-1"></i> CSV</a>
          <a href="{{ route('driver.dashboard.export', ['queue' => 'assignments', 'format' => 'pdf', 'status' => $statusFilter]) }}" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 hover:text-rose-600 transition"><i class="fas fa-file-pdf mr-1"></i> PDF</a>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <tr class="bg-white border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
              <th class="px-6 py-4">Tracking</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Receiver</th>
              <th class="px-6 py-4">Address</th>
              <th class="px-6 py-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($assigned as $shipment)
              <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4">
                  <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-1 rounded">{{ $shipment->tracking_id }}</span>
                </td>
                <td class="px-6 py-4"><x-status-badge :status="$shipment->status" /></td>
                <td class="px-6 py-4">
                  <p class="font-bold text-sm text-slate-800">{{ $shipment->receiver_name }}</p>
                  <p class="text-xs text-slate-500 font-mono">{{ $shipment->receiver_phone }}</p>
                </td>
                <td class="px-6 py-4">
                  <p class="text-xs text-slate-600 truncate max-w-[200px]" title="{{ $shipment->delivery_address }}">{{ $shipment->delivery_address }}</p>
                </td>
                <td class="px-6 py-4 text-right">
                  <div class="flex items-center justify-end gap-2">
                    <a href="{{ route('driver.status_page') }}" class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center hover:bg-indigo-100 transition" title="Update Status"><i class="fas fa-sync-alt"></i></a>
                    <a href="{{ route('driver.exceptions_page') }}" class="w-8 h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center hover:bg-rose-100 transition" title="Report Exception"><i class="fas fa-exclamation-triangle"></i></a>
                    <a href="{{ route('driver.proofs_page') }}" class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center hover:bg-amber-100 transition" title="Upload Proof"><i class="fas fa-camera"></i></a>
                    <a target="_blank" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($shipment->delivery_address) }}" class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center hover:bg-emerald-100 transition" title="Navigate"><i class="fas fa-location-arrow"></i></a>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                    <i class="fas fa-clipboard-list text-2xl text-slate-300"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No assignments found for this filter.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($assigned->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
          {{ $assigned->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
