@extends('layouts.admin')
@section('title', 'Shipment Detail | AGC Xpress')
@section('page_title', 'Shipment Detail')
@section('page_subtitle', $shipment->tracking_id)

@section('content')
<div class="grid gap-6 lg:grid-cols-3">
  {{-- Main Info --}}
  <div class="lg:col-span-2 space-y-6">
    <div class="admin-card">
      <div class="admin-card-header">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-box text-primary-500"></i></div>
          <div>
            <h3 class="font-bold text-slate-800">{{ $shipment->tracking_id }}</h3>
            <x-status-badge :status="$shipment->status" />
          </div>
        </div>
        <a href="{{ route('admin.shipments.edit', $shipment) }}" class="admin-btn admin-btn-primary admin-btn-sm"><i class="fas fa-pen"></i> Update Status</a>
      </div>
      <div class="admin-card-body">
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="space-y-3">
            <div><p class="text-xs font-bold text-slate-400 uppercase">Sender</p><p class="text-sm font-semibold text-slate-800 mt-1">{{ $shipment->sender_name ?? '-' }}</p></div>
            <div><p class="text-xs font-bold text-slate-400 uppercase">Pickup Address</p><p class="text-sm text-slate-600 mt-1">{{ $shipment->pickup_address ?? '-' }}</p></div>
            <div><p class="text-xs font-bold text-slate-400 uppercase">Origin Hub</p><p class="text-sm text-slate-600 mt-1">{{ $shipment->originHub?->name ?? '-' }} ({{ $shipment->originHub?->city ?? '-' }})</p></div>
          </div>
          <div class="space-y-3">
            <div><p class="text-xs font-bold text-slate-400 uppercase">Receiver</p><p class="text-sm font-semibold text-slate-800 mt-1">{{ $shipment->receiver_name ?? '-' }}</p></div>
            <div><p class="text-xs font-bold text-slate-400 uppercase">Delivery Address</p><p class="text-sm text-slate-600 mt-1">{{ $shipment->delivery_address ?? '-' }}</p></div>
            <div><p class="text-xs font-bold text-slate-400 uppercase">Destination Hub</p><p class="text-sm text-slate-600 mt-1">{{ $shipment->destinationHub?->name ?? '-' }} ({{ $shipment->destinationHub?->city ?? '-' }})</p></div>
          </div>
        </div>
      </div>
    </div>

    {{-- Delivery Proof --}}
    @if($shipment->deliveryProof)
    <div class="admin-card">
      <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-camera text-emerald-500 mr-2"></i>Delivery Proof</h3></div>
      <div class="admin-card-body">
        @if($shipment->deliveryProof?->photo_path)
          <a href="{{ asset('storage/' . $shipment->deliveryProof->photo_path) }}" target="_blank">
            <img src="{{ asset('storage/' . $shipment->deliveryProof->photo_path) }}" alt="Delivery proof" class="h-40 w-56 rounded-xl border border-slate-200 object-cover hover:opacity-90 transition">
          </a>
        @endif
        @if($shipment->deliveryProof?->notes)
          <p class="mt-3 text-sm text-slate-600"><span class="font-semibold">Notes:</span> {{ $shipment->deliveryProof->notes }}</p>
        @endif
      </div>
    </div>
    @endif

    {{-- Barcode --}}
    <div class="admin-card">
      <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm"><i class="fas fa-barcode text-slate-500 mr-2"></i>Cargo Barcode</h3></div>
      <div class="admin-card-body">
        <p class="font-mono text-xs text-slate-500 bg-slate-50 px-3 py-2 rounded-lg">{{ $barcodePayload }}</p>
        <div class="mt-3">{!! $barcodeSvg !!}</div>
      </div>
    </div>
  </div>

  {{-- Sidebar Info --}}
  <div class="space-y-6">
    <div class="admin-card">
      <div class="admin-card-header"><h3 class="font-bold text-slate-800 text-sm">Shipment Details</h3></div>
      <div class="admin-card-body space-y-4">
        <div class="flex items-center justify-between text-sm"><span class="text-slate-500">Service Type</span><span class="font-semibold status-badge badge-info">{{ strtoupper($shipment->service_type ?? 'N/A') }}</span></div>
        <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-3"><span class="text-slate-500">Weight</span><span class="font-semibold">{{ number_format((float)$shipment->weight_kg, 2) }} KG</span></div>
        <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-3"><span class="text-slate-500">Charge</span><span class="font-bold text-primary-600">₹{{ number_format((float)$shipment->charge_amount, 2) }}</span></div>
        <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-3"><span class="text-slate-500">Driver</span><span class="font-semibold">{{ $shipment->driver?->user?->name ?? 'Unassigned' }}</span></div>
        <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-3"><span class="text-slate-500">Vehicle</span><span class="font-semibold">{{ $shipment->vehicle?->registration_number ?? '-' }}</span></div>
        <div class="flex items-center justify-between text-sm border-t border-slate-100 pt-3"><span class="text-slate-500">Proof</span><span class="font-semibold {{ $shipment->deliveryProof?->photo_path ? 'text-emerald-600' : 'text-amber-600' }}">{{ $shipment->deliveryProof?->photo_path ? 'Uploaded' : 'Pending' }}</span></div>
      </div>
    </div>

    <div class="admin-card">
      <div class="admin-card-body">
        <div class="flex flex-col gap-2">
          <a href="{{ route('admin.shipments.edit', $shipment) }}" class="admin-btn admin-btn-primary w-full justify-center"><i class="fas fa-pen"></i> Update Status</a>
          <a href="{{ route('admin.shipments.index') }}" class="admin-btn admin-btn-secondary w-full justify-center"><i class="fas fa-arrow-left"></i> Back to List</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
