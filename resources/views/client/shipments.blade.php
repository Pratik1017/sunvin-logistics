@extends('layouts.app')
@section('title', 'My Shipments | AGC Xpress')

@section('content')
<div class="relative min-h-[85vh] py-12 lg:py-16 bg-slate-50">
  <div class="mx-auto w-full max-w-7xl px-4 lg:px-6 relative z-10">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
      <div class="flex items-center gap-4">
        <div class="w-12 h-12 rounded-xl bg-primary-100 flex items-center justify-center">
          <i class="fas fa-boxes text-primary-600"></i>
        </div>
        <div>
          <h1 class="text-2xl font-bold text-slate-900 font-display">Shipment History</h1>
          <p class="text-sm text-slate-500">Track and manage your active and past shipments</p>
        </div>
      </div>
      <a href="{{ route('client.book') }}" class="px-5 py-2.5 bg-gradient-to-r from-primary-600 to-accent-600 text-white font-bold rounded-xl shadow-lg shadow-primary-500/25 hover:shadow-xl hover:-translate-y-0.5 transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Book Shipment
      </a>
    </div>

    <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" data-aos="fade-up">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse whitespace-nowrap">
          <thead>
            <tr class="bg-slate-50/80 border-b border-slate-200 text-slate-500 text-xs uppercase tracking-wider font-semibold">
              <th class="px-6 py-4">Tracking</th>
              <th class="px-6 py-4">Status</th>
              <th class="px-6 py-4">Service</th>
              <th class="px-6 py-4">Latest Update</th>
              <th class="px-6 py-4">Amount</th>
              <th class="px-6 py-4">Proof</th>
              <th class="px-6 py-4">Support</th>
              <th class="px-6 py-4 text-right">Invoice</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-100">
            @forelse($shipments as $shipment)
              <tr class="hover:bg-slate-50/50 transition-colors">
                <td class="px-6 py-4">
                  <a href="{{ route('tracking', ['tracking_id' => $shipment->tracking_id]) }}" class="font-mono font-bold text-primary-600 hover:text-primary-700">{{ $shipment->tracking_id }}</a>
                </td>
                <td class="px-6 py-4">
                  <x-status-badge :status="$shipment->status" />
                  @if($shipment->status === 'delivery_exception')
                    <p class="mt-1.5 text-[11px] font-semibold text-rose-600 bg-rose-50 inline-block px-2 py-0.5 rounded">Action required</p>
                  @endif
                </td>
                <td class="px-6 py-4 text-sm font-medium text-slate-700">{{ $shipment->service_type }}</td>
                <td class="px-6 py-4">
                  @php $latestLog = $shipment->trackingLogs->first(); @endphp
                  @if($latestLog)
                    <div class="text-sm">
                      <p class="font-semibold text-slate-700">{{ strtoupper($latestLog->status) }}</p>
                      <p class="text-xs text-slate-500 max-w-[200px] truncate" title="{{ $latestLog->remarks }}">{{ $latestLog->remarks ?? '-' }}</p>
                      <p class="text-[11px] text-slate-400 mt-0.5">{{ $latestLog->created_at?->format('d M Y h:i A') }}</p>
                    </div>
                  @else
                    <span class="text-sm text-slate-400 italic">No updates</span>
                  @endif
                </td>
                <td class="px-6 py-4 text-sm font-semibold text-slate-900">₹{{ number_format($shipment->charge_amount, 2) }}</td>
                <td class="px-6 py-4">
                  @if($shipment->deliveryProof?->photo_path)
                    <a href="{{ asset('storage/' . $shipment->deliveryProof->photo_path) }}" target="_blank" class="group flex items-center gap-2">
                      <img src="{{ asset('storage/' . $shipment->deliveryProof->photo_path) }}" alt="Proof" class="h-10 w-14 rounded border border-slate-200 object-cover group-hover:border-emerald-400 transition">
                      <i class="fas fa-external-link-alt text-xs text-slate-400 group-hover:text-emerald-500 transition"></i>
                    </a>
                  @elseif($shipment->status === 'delivered')
                    <span class="text-xs text-amber-600 bg-amber-50 px-2 py-1 rounded font-medium">Pending upload</span>
                  @else
                    <span class="text-xs text-slate-400">-</span>
                  @endif
                </td>
                <td class="px-6 py-4">
                  @if($shipment->status === 'delivery_exception')
                    <form method="POST" action="{{ route('client.shipments.support', $shipment) }}" class="flex flex-col gap-2">
                      @csrf
                      <select name="request_type" class="text-xs bg-white border border-rose-200 text-rose-700 rounded-md px-2 py-1 focus:ring-rose-500" required>
                        <option value="redelivery">Request Redelivery</option>
                        <option value="dispute">Raise Dispute</option>
                      </select>
                      <div class="flex gap-1">
                        <input name="notes" class="text-xs w-24 border border-slate-200 rounded-md px-2 py-1" placeholder="Notes" required>
                        <button class="bg-rose-600 hover:bg-rose-700 text-white px-2 py-1 rounded-md text-xs transition">Send</button>
                      </div>
                    </form>
                  @else
                    <span class="text-xs text-slate-400">-</span>
                  @endif
                </td>
                <td class="px-6 py-4 text-right">
                  <a href="{{ route('client.shipments.download', $shipment) }}" class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 hover:bg-primary-50 hover:text-primary-600 transition" title="Download PDF">
                    <i class="fas fa-file-pdf"></i>
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="px-6 py-12 text-center">
                  <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-slate-50 mb-3">
                    <i class="fas fa-box-open text-2xl text-slate-300"></i>
                  </div>
                  <p class="text-slate-500 font-medium">No shipments found</p>
                  <p class="text-sm text-slate-400 mt-1">Book your first shipment to see it here.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      @if($shipments->hasPages())
        <div class="px-6 py-4 border-t border-slate-100">
          {{ $shipments->links() }}
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
