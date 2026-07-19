@extends('layouts.app')
@section('title', 'Driver Exceptions | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @include('driver.partials.alerts')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-rose-100 flex items-center justify-center">
          <i class="fas fa-exclamation-triangle text-rose-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Delivery Exceptions</h1>
          <p class="text-sm text-slate-500">Report and manage blocked deliveries</p>
        </div>
      </div>
      <span class="rounded-full border border-rose-200 bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 shadow-sm">Exception Desk</span>
    </div>

    @include('driver.partials.nav')

    <div class="mt-8 grid gap-8 lg:grid-cols-3" data-aos="fade-up">
      <div class="lg:col-span-1">
        <div class="bg-rose-900 rounded-3xl p-6 shadow-xl shadow-rose-900/20 text-white relative overflow-hidden">
          <div class="absolute top-0 right-0 p-6 opacity-10"><i class="fas fa-shield-alt text-6xl"></i></div>
          <h2 class="text-lg font-bold mb-4 flex items-center gap-2"><i class="fas fa-folder-open text-rose-300"></i> Open Exceptions</h2>
          <ul class="space-y-3">
            @forelse($openExceptions as $shipment)
              <li class="bg-rose-800/50 border border-rose-700/50 rounded-xl p-3 backdrop-blur-sm">
                <p class="font-mono font-bold text-white mb-1">{{ $shipment->tracking_id }}</p>
                <p class="text-xs text-rose-200">{{ $shipment->receiver_name }}</p>
                <p class="text-[10px] text-rose-300 mt-0.5 truncate" title="{{ $shipment->delivery_address }}">{{ $shipment->delivery_address }}</p>
              </li>
            @empty
              <li class="bg-rose-800/30 border border-rose-700/30 rounded-xl p-4 text-center">
                <i class="fas fa-check-circle text-rose-300/50 text-2xl mb-2"></i>
                <p class="text-sm text-rose-200/80">No open exceptions.</p>
              </li>
            @endforelse
          </ul>
        </div>
      </div>

      <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
          <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-wrap gap-4 items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2"><i class="fas fa-layer-group text-slate-400"></i> Bulk Report</h2>
            <form id="bulk-exception-form" method="POST" action="{{ route('driver.bulk_exception_report') }}" class="flex flex-wrap items-center gap-3">
              @csrf
              <select name="exception_type" class="px-3 py-2 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none" required>
                @foreach($exceptionOptions as $value => $label)
                  <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
              </select>
              <input name="notes" placeholder="Bulk notes (optional)" class="px-3 py-2 w-48 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500 outline-none">
              <button class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold rounded-lg text-sm transition shadow-md shadow-rose-500/20">Apply Bulk</button>
            </form>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
              <thead>
                <tr class="bg-white border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
                  <th class="px-6 py-4 w-12 text-center"><i class="fas fa-check-square"></i></th>
                  <th class="px-6 py-4">Tracking</th>
                  <th class="px-6 py-4">Status</th>
                  <th class="px-6 py-4">Receiver</th>
                  <th class="px-6 py-4 text-right">Report Exception</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse($exceptionTargets as $shipment)
                  <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 text-center">
                      <input type="checkbox" class="bulk-shipment-check w-4 h-4 text-rose-600 border-slate-300 rounded focus:ring-rose-500" value="{{ $shipment->id }}">
                    </td>
                    <td class="px-6 py-4 font-mono font-bold text-slate-800">{{ $shipment->tracking_id }}</td>
                    <td class="px-6 py-4"><x-status-badge :status="$shipment->status" /></td>
                    <td class="px-6 py-4 text-sm font-semibold text-slate-700">{{ $shipment->receiver_name }}</td>
                    <td class="px-6 py-4 text-right">
                      <form method="POST" action="{{ route('driver.delivery_exception') }}" class="flex items-center justify-end gap-2">
                        @csrf
                        <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                        <select name="exception_type" class="px-2 py-1.5 bg-slate-50 border border-slate-200 rounded text-xs focus:ring-1 focus:ring-rose-500 outline-none" required>
                          @foreach($exceptionOptions as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                          @endforeach
                        </select>
                        <input name="notes" placeholder="Notes" class="px-2 py-1.5 w-32 bg-slate-50 border border-slate-200 rounded text-xs focus:ring-1 focus:ring-rose-500 outline-none">
                        <button class="px-3 py-1.5 bg-rose-50 text-rose-700 hover:bg-rose-600 hover:text-white font-bold rounded text-xs transition">Report</button>
                      </form>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="5" class="px-6 py-12 text-center">
                      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                        <i class="fas fa-check-circle text-2xl text-slate-300"></i>
                      </div>
                      <p class="text-slate-500 font-medium">No shipments available for exception reporting.</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($exceptionTargets->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
              {{ $exceptionTargets->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bulk-exception-form');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        form.querySelectorAll('input[name="shipment_ids[]"]').forEach(input => input.remove());
        const ids = Array.from(document.querySelectorAll('.bulk-shipment-check:checked')).map(el => el.value);

        if (ids.length === 0) {
            event.preventDefault();
            alert('Select at least one shipment for bulk exception reporting.');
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
