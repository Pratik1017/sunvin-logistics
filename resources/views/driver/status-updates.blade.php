@extends('layouts.app')
@section('title', 'Driver Status Updates | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @include('driver.partials.alerts')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-indigo-100 flex items-center justify-center">
          <i class="fas fa-sync-alt text-indigo-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Status Updates</h1>
          <p class="text-sm text-slate-500">Update shipment movement statuses</p>
        </div>
      </div>
      <span class="rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 shadow-sm">Status Control</span>
    </div>

    @include('driver.partials.nav')

    <div class="mt-8 flex flex-wrap gap-2" data-aos="fade-up">
      @foreach(['all', 'booked', 'picked_up', 'in_transit', 'at_destination_hub', 'out_for_delivery', 'delivery_exception'] as $filter)
        <a href="{{ route('driver.status_page', ['status' => $filter]) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $statusFilter === $filter ? 'bg-indigo-600 text-white shadow-md shadow-indigo-500/30' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
          {{ strtoupper(str_replace('_', ' ', $filter)) }}
        </a>
      @endforeach
    </div>

    <div class="mt-6 bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up" data-aos-delay="100">
      <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-wrap gap-4 items-center justify-between">
        <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2"><i class="fas fa-layer-group text-slate-400"></i> Bulk Update</h2>
        <form id="bulk-status-form" method="POST" action="{{ route('driver.bulk_status_update') }}" class="flex flex-wrap items-center gap-3">
          @csrf
          <select name="status" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none" required>
            @foreach($statusOptions as $statusValue => $statusLabel)
              <option value="{{ $statusValue }}">{{ $statusLabel }}</option>
            @endforeach
          </select>
          <input name="remarks" placeholder="Remarks (optional)" class="px-3 py-2 w-56 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none">
          <button class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-lg text-sm transition shadow-md shadow-indigo-500/20">Apply Bulk Status</button>
        </form>
      </div>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <tr class="bg-white border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
              <th class="px-6 py-4 w-12 text-center"><i class="fas fa-check-square"></i></th>
              <th class="px-6 py-4">Tracking</th>
              <th class="px-6 py-4">Current Status</th>
              <th class="px-6 py-4">Receiver</th>
              <th class="px-6 py-4 text-right">Update Action</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($statusShipments as $shipment)
              <tr class="hover:bg-slate-50/80 transition-colors">
                <td class="px-6 py-4 text-center">
                  <input type="checkbox" class="bulk-shipment-check w-4 h-4 text-indigo-600 border-slate-300 rounded focus:ring-indigo-500" value="{{ $shipment->id }}">
                </td>
                <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $shipment->tracking_id }}</td>
                <td class="px-6 py-4"><x-status-badge :status="$shipment->status" /></td>
                <td class="px-6 py-4 text-sm font-semibold text-slate-700">{{ $shipment->receiver_name }}</td>
                <td class="px-6 py-4 text-right">
                  <form method="POST" action="{{ route('driver.status_update') }}" class="flex items-center justify-end gap-2">
                    @csrf
                    <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                    <select name="status" class="px-2 py-1.5 bg-slate-50 border border-slate-200 rounded text-xs focus:ring-1 focus:ring-indigo-500 outline-none" required>
                      @foreach($statusOptions as $statusValue => $statusLabel)
                        <option value="{{ $statusValue }}" @selected($shipment->status === $statusValue)>{{ $statusLabel }}</option>
                      @endforeach
                    </select>
                    <input name="remarks" placeholder="Notes" class="px-2 py-1.5 w-32 bg-slate-50 border border-slate-200 rounded text-xs focus:ring-1 focus:ring-indigo-500 outline-none">
                    <button class="px-3 py-1.5 bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white font-bold rounded text-xs transition">Update</button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-12 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                    <i class="fas fa-check-circle text-2xl text-slate-300"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No shipments available for status update.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($statusShipments->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
          {{ $statusShipments->links() }}
        </div>
      @endif
    </div>
  </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bulk-status-form');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        form.querySelectorAll('input[name="shipment_ids[]"]').forEach(input => input.remove());
        const ids = Array.from(document.querySelectorAll('.bulk-shipment-check:checked')).map(el => el.value);

        if (ids.length === 0) {
            event.preventDefault();
            alert('Select at least one shipment for bulk status update.');
            return;
        }

        ids.forEach(id => {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'shipment_ids[]';
            hidden.value = id;
            form.appendChild(hidden);
        });
    });
});
</script>
@endsection
