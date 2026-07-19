@extends('layouts.app')
@section('title', 'Driver Proof Uploads | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    @include('driver.partials.alerts')

    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-amber-100 flex items-center justify-center">
          <i class="fas fa-camera text-amber-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Proof Uploads</h1>
          <p class="text-sm text-slate-500">Upload delivery photos and proof notes</p>
        </div>
      </div>
      <span class="rounded-full border border-amber-200 bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 shadow-sm">Proof Desk</span>
    </div>

    @include('driver.partials.nav')

    <div class="mt-8 grid gap-8 lg:grid-cols-3" data-aos="fade-up">
      <div class="lg:col-span-1">
        <div class="bg-amber-900 rounded-3xl p-6 shadow-xl shadow-amber-900/20 text-white relative overflow-hidden">
          <div class="absolute top-0 right-0 p-6 opacity-10"><i class="fas fa-images text-6xl"></i></div>
          <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold flex items-center gap-2"><i class="fas fa-clock text-amber-300"></i> Pending Queue</h2>
            <div class="flex gap-2">
              <a href="{{ route('driver.dashboard.export', ['queue' => 'proof-pending', 'format' => 'csv']) }}" class="w-8 h-8 rounded-lg bg-amber-800 flex items-center justify-center text-amber-200 hover:text-white transition" title="CSV"><i class="fas fa-file-csv"></i></a>
              <a href="{{ route('driver.dashboard.export', ['queue' => 'proof-pending', 'format' => 'pdf']) }}" class="w-8 h-8 rounded-lg bg-amber-800 flex items-center justify-center text-amber-200 hover:text-white transition" title="PDF"><i class="fas fa-file-pdf"></i></a>
            </div>
          </div>
          <ul class="space-y-3">
            @forelse($proofPendingShipments as $shipment)
              <li class="bg-amber-800/50 border border-amber-700/50 rounded-xl p-3 backdrop-blur-sm">
                <p class="font-mono font-bold text-white mb-1">{{ $shipment->tracking_id }}</p>
                <p class="text-xs text-amber-200">{{ $shipment->receiver_name }}</p>
              </li>
            @empty
              <li class="bg-amber-800/30 border border-amber-700/30 rounded-xl p-4 text-center">
                <i class="fas fa-check-circle text-amber-300/50 text-2xl mb-2"></i>
                <p class="text-sm text-amber-200/80">No pending proof uploads.</p>
              </li>
            @endforelse
          </ul>
        </div>
      </div>

      <div class="lg:col-span-2">
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden">
          <div class="p-6 border-b border-slate-100 bg-slate-50/50 flex flex-wrap gap-4 items-center justify-between">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2"><i class="fas fa-layer-group text-slate-400"></i> Bulk Notes</h2>
            <form id="bulk-proof-form" method="POST" action="{{ route('driver.bulk_proof_notes') }}" class="flex flex-wrap items-center gap-3">
              @csrf
              <input name="notes" placeholder="Proof notes for selected..." class="px-3 py-2 w-56 bg-white border border-slate-200 rounded-lg text-sm focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500 outline-none" required>
              <button class="px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white font-bold rounded-lg text-sm transition shadow-md shadow-amber-500/20">Apply Notes</button>
            </form>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
              <thead>
                <tr class="bg-white border-b border-slate-100 text-slate-500 text-xs uppercase tracking-wider font-bold">
                  <th class="px-6 py-4 w-12 text-center"><i class="fas fa-check-square"></i></th>
                  <th class="px-6 py-4">Tracking</th>
                  <th class="px-6 py-4">Status</th>
                  <th class="px-6 py-4">Proof Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-slate-100">
                @forelse($proofShipments as $shipment)
                  @php $proof = $shipment->deliveryProof; @endphp
                  <tr class="hover:bg-slate-50/80 transition-colors">
                    <td class="px-6 py-4 text-center">
                      <input type="checkbox" class="bulk-shipment-check w-4 h-4 text-amber-600 border-slate-300 rounded focus:ring-amber-500" value="{{ $shipment->id }}">
                    </td>
                    <td class="px-6 py-4">
                      <p class="font-mono font-bold text-slate-800">{{ $shipment->tracking_id }}</p>
                      <p class="text-xs text-slate-500 font-medium">{{ $shipment->receiver_name }}</p>
                    </td>
                    <td class="px-6 py-4"><x-status-badge :status="$shipment->status" /></td>
                    <td class="px-6 py-4">
                      @if($proof?->photo_path)
                        <div class="flex items-center gap-3">
                          <a href="{{ asset('storage/' . $proof->photo_path) }}" target="_blank" class="block group">
                            <img src="{{ asset('storage/' . $proof->photo_path) }}" alt="Proof" class="h-12 w-16 rounded border border-slate-200 object-cover group-hover:border-emerald-400 transition">
                          </a>
                          <div>
                            <p class="text-xs font-bold text-emerald-600"><i class="fas fa-check-circle mr-1"></i>Uploaded</p>
                            @if($proof->notes)
                              <p class="text-[11px] text-slate-500 max-w-[150px] truncate mt-0.5" title="{{ $proof->notes }}">{{ $proof->notes }}</p>
                            @endif
                          </div>
                        </div>
                      @else
                        <form method="POST" action="{{ route('driver.delivery_proof') }}" enctype="multipart/form-data" class="flex items-center gap-2">
                          @csrf
                          <input type="hidden" name="shipment_id" value="{{ $shipment->id }}">
                          <div class="relative w-36">
                            <input type="file" name="photo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" required>
                            <div class="px-3 py-1.5 bg-slate-100 border border-slate-200 rounded text-xs text-slate-600 font-medium flex items-center justify-center gap-2 pointer-events-none">
                              <i class="fas fa-cloud-upload-alt"></i> Choose Photo
                            </div>
                          </div>
                          <input name="notes" placeholder="Notes" class="px-2 py-1.5 w-32 bg-slate-50 border border-slate-200 rounded text-xs focus:ring-1 focus:ring-amber-500 outline-none">
                          <button class="px-3 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white font-bold rounded text-xs transition shadow-sm">Upload</button>
                        </form>
                      @endif
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-6 py-12 text-center">
                      <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                        <i class="fas fa-camera-retro text-2xl text-slate-300"></i>
                      </div>
                      <p class="text-slate-500 font-medium">No shipments found.</p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if($proofShipments->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
              {{ $proofShipments->links() }}
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>

<script>
window.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('bulk-proof-form');
    if (!form) return;

    form.addEventListener('submit', function (event) {
        form.querySelectorAll('input[name="shipment_ids[]"]').forEach(input => input.remove());
        const ids = Array.from(document.querySelectorAll('.bulk-shipment-check:checked')).map(el => el.value);

        if (ids.length === 0) {
            event.preventDefault();
            alert('Select at least one shipment for bulk proof notes.');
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

    // Simple file input label updater
    document.querySelectorAll('input[type="file"]').forEach(input => {
      input.addEventListener('change', function(e) {
        const label = this.nextElementSibling;
        if(this.files && this.files.length > 0) {
          label.innerHTML = `<i class="fas fa-file-image text-emerald-500"></i> Selected`;
          label.classList.add('border-emerald-200', 'bg-emerald-50', 'text-emerald-700');
        }
      });
    });
});
</script>
@endsection
