@extends('layouts.admin')
@section('title', 'Update Shipment | AGC Xpress')
@section('page_title', 'Update Shipment Status')
@section('page_subtitle', $shipment->tracking_id)

@section('content')
<div class="max-w-2xl">
  <div class="admin-card">
    <div class="admin-card-header">
      <div class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-primary-500/10 to-primary-500/5 flex items-center justify-center"><i class="fas fa-edit text-primary-500"></i></div>
        <div><h3 class="font-bold text-slate-800">{{ $shipment->tracking_id }}</h3><x-status-badge :status="$shipment->status" /></div>
      </div>
      <a href="{{ route('admin.shipments.show', $shipment) }}" class="admin-btn admin-btn-secondary admin-btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="admin-card-body">
      <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}" class="space-y-5">
        @csrf @method('PUT')
        <div>
          <label class="admin-label">New Status *</label>
          <select name="status" class="admin-input" required>
            @foreach(config('logistics.shipment_status_flow') as $status)
              <option value="{{ $status }}" @selected($shipment->status === $status)>{{ strtoupper(str_replace('_', ' ', $status)) }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="admin-label">Remarks</label>
          <textarea name="remarks" class="admin-input" rows="3" placeholder="Add tracking notes or remarks">{{ old('remarks') }}</textarea>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-100">
          <a href="{{ route('admin.shipments.show', $shipment) }}" class="admin-btn admin-btn-secondary">Cancel</a>
          <button type="submit" class="admin-btn admin-btn-primary"><i class="fas fa-save"></i> Update Status</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection
