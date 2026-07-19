@extends('layouts.admin')
@section('title', 'Edit LR {{ $lr->lr_number }} | AGC Xpress')
@section('page_title', 'Edit Lorry Receipt')
@section('page_subtitle', $lr->lr_number)

@section('content')
<form method="POST" action="{{ route('admin.lorry_receipts.update', $lr) }}" id="lrForm">
    @csrf
    @method('PUT')

    {{-- Top Action Bar --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.lorry_receipts.show', $lr) }}" class="admin-btn admin-btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
            <span class="px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-200 font-mono font-bold text-sky-700 text-sm">{{ $lr->lr_number }}</span>
            @php $statusColors = ['draft' => 'badge-warning', 'final' => 'badge-success', 'cancelled' => 'badge-danger']; @endphp
            <span class="status-badge {{ $statusColors[$lr->status] ?? 'badge-neutral' }}">{{ strtoupper($lr->status) }}</span>
        </div>
        <div class="flex gap-2">
            <button type="submit" name="status" value="draft" class="admin-btn admin-btn-secondary"><i class="fas fa-save"></i> Save Draft</button>
            <button type="submit" name="status" value="final" class="admin-btn admin-btn-primary"><i class="fas fa-check-circle"></i> Finalize</button>
        </div>
    </div>

    <div class="space-y-6">

        {{-- LR Info --}}
        <div class="admin-card">
            <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-info-circle text-sky-500"></i><h3 class="font-bold text-slate-800 text-sm">LR Information</h3></div></div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div><label class="admin-label">LR Date</label><input type="date" name="lr_date" value="{{ old('lr_date', $lr->lr_date->format('Y-m-d')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Customer Ref. No.</label><input type="text" name="customer_ref_no" value="{{ old('customer_ref_no', $lr->customer_ref_no) }}" class="admin-input"></div>
                    <div><label class="admin-label">Issuing Branch</label><input type="text" name="issuing_branch" value="{{ old('issuing_branch', $lr->issuing_branch) }}" class="admin-input"></div>
                    <div><label class="admin-label">Booked At</label>
                        <select name="booked_at_risk" class="admin-input">
                            <option value="owner_risk" @selected(old('booked_at_risk', $lr->booked_at_risk) === 'owner_risk')>Owner Risk</option>
                            <option value="carrier_risk" @selected(old('booked_at_risk', $lr->booked_at_risk) === 'carrier_risk')>Carrier Risk</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div><label class="admin-label">From</label><input type="text" name="origin" value="{{ old('origin', $lr->origin) }}" class="admin-input"></div>
                    <div><label class="admin-label">To</label><input type="text" name="destination" value="{{ old('destination', $lr->destination) }}" class="admin-input"></div>
                    <div><label class="admin-label">Payment Mode</label>
                        <select name="payment_mode" class="admin-input">
                            <option value="to_pay" @selected(old('payment_mode', $lr->payment_mode) === 'to_pay')>To Pay</option>
                            <option value="paid" @selected(old('payment_mode', $lr->payment_mode) === 'paid')>Paid</option>
                            <option value="to_be_billed" @selected(old('payment_mode', $lr->payment_mode) === 'to_be_billed')>To Be Billed</option>
                        </select>
                    </div>
                    <div><label class="admin-label">Delivery Type</label>
                        <select name="delivery_type" class="admin-input">
                            <option value="">Select</option>
                            <option value="door_delivery" @selected(old('delivery_type', $lr->delivery_type) === 'door_delivery')>Door Delivery</option>
                            <option value="godown_delivery" @selected(old('delivery_type', $lr->delivery_type) === 'godown_delivery')>Godown Delivery</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Consignor / Consignee --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="admin-card">
                <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-building text-emerald-500"></i><h3 class="font-bold text-slate-800 text-sm">Consignor (From)</h3></div></div>
                <div class="admin-card-body space-y-3">
                    <div><label class="admin-label">Name</label><input type="text" name="consignor_name" value="{{ old('consignor_name', $lr->consignor_name) }}" class="admin-input"></div>
                    <div><label class="admin-label">Address</label><textarea name="consignor_address" rows="2" class="admin-input">{{ old('consignor_address', $lr->consignor_address) }}</textarea></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="admin-label">GST No.</label><input type="text" name="consignor_gst" value="{{ old('consignor_gst', $lr->consignor_gst) }}" class="admin-input"></div>
                        <div><label class="admin-label">Mob No.</label><input type="text" name="consignor_phone" value="{{ old('consignor_phone', $lr->consignor_phone) }}" class="admin-input"></div>
                    </div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-map-marker-alt text-rose-500"></i><h3 class="font-bold text-slate-800 text-sm">Consignee (To)</h3></div></div>
                <div class="admin-card-body space-y-3">
                    <div><label class="admin-label">Name</label><input type="text" name="consignee_name" value="{{ old('consignee_name', $lr->consignee_name) }}" class="admin-input"></div>
                    <div><label class="admin-label">Address</label><textarea name="consignee_address" rows="2" class="admin-input">{{ old('consignee_address', $lr->consignee_address) }}</textarea></div>
                    <div class="grid grid-cols-2 gap-3">
                        <div><label class="admin-label">GST No.</label><input type="text" name="consignee_gst" value="{{ old('consignee_gst', $lr->consignee_gst) }}" class="admin-input"></div>
                        <div><label class="admin-label">Mob No.</label><input type="text" name="consignee_phone" value="{{ old('consignee_phone', $lr->consignee_phone) }}" class="admin-input"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- E-Way Bill --}}
        <div class="admin-card">
            <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-file-invoice text-orange-500"></i><h3 class="font-bold text-slate-800 text-sm">E-Way Bill & Invoice</h3></div></div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div><label class="admin-label">E-Way Bill No.</label><input type="text" name="e_way_bill_no" value="{{ old('e_way_bill_no', $lr->e_way_bill_no) }}" class="admin-input"></div>
                    <div><label class="admin-label">E-Way Bill Date</label><input type="date" name="e_way_bill_date" value="{{ old('e_way_bill_date', optional($lr->e_way_bill_date)->format('Y-m-d')) }}" class="admin-input"></div>
                    <div><label class="admin-label">E-Way Expiry</label><input type="date" name="e_way_bill_expiry" value="{{ old('e_way_bill_expiry', optional($lr->e_way_bill_expiry)->format('Y-m-d')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Shipment Type</label>
                        <select name="shipment_type" class="admin-input">
                            <option value="FTL" @selected(old('shipment_type', $lr->shipment_type) === 'FTL')>FTL</option>
                            <option value="PTL" @selected(old('shipment_type', $lr->shipment_type) === 'PTL')>PTL</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div><label class="admin-label">Invoice No.</label><input type="text" name="invoice_number" value="{{ old('invoice_number', $lr->invoice_number) }}" class="admin-input"></div>
                    <div><label class="admin-label">Invoice Value (₹)</label><input type="number" name="invoice_value" value="{{ old('invoice_value', $lr->invoice_value) }}" class="admin-input" step="0.01" min="0"></div>
                    <div><label class="admin-label">GST Payable By</label>
                        <select name="gst_payable_by" class="admin-input">
                            <option value="consignor" @selected(old('gst_payable_by', $lr->gst_payable_by) === 'consignor')>Consignor</option>
                            <option value="consignee" @selected(old('gst_payable_by', $lr->gst_payable_by) === 'consignee')>Consignee</option>
                            <option value="transport" @selected(old('gst_payable_by', $lr->gst_payable_by) === 'transport')>Transport</option>
                        </select>
                    </div>
                    <div><label class="admin-label">Billing Type</label><input type="text" name="billing_type" value="{{ old('billing_type', $lr->billing_type) }}" class="admin-input"></div>
                </div>
            </div>
        </div>

        {{-- Vehicle & Driver --}}
        <div class="admin-card">
            <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-truck text-indigo-500"></i><h3 class="font-bold text-slate-800 text-sm">Vehicle & Driver</h3></div></div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div><label class="admin-label">Vehicle No.</label><input type="text" name="vehicle_number" value="{{ old('vehicle_number', $lr->vehicle_number) }}" class="admin-input"></div>
                    <div><label class="admin-label">Vehicle Type</label>
                        <select name="vehicle_type" class="admin-input"><option value="">Select</option>
                            @foreach(['19 ft Eicher', '17 ft Eicher', '14 ft Eicher', '32 ft MXL', '22 ft Container', 'Open Body', 'Trailer', 'Tanker', 'Mini Truck', 'Pickup', 'Tata Ace'] as $vt)
                                <option value="{{ $vt }}" @selected(old('vehicle_type', $lr->vehicle_type) === $vt)>{{ $vt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="admin-label">Driver Name</label><input type="text" name="driver_name" value="{{ old('driver_name', $lr->driver_name) }}" class="admin-input"></div>
                    <div><label class="admin-label">Driver No.</label><input type="text" name="driver_phone" value="{{ old('driver_phone', $lr->driver_phone) }}" class="admin-input"></div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div><label class="admin-label">Expected Collection</label><input type="datetime-local" name="expected_collection_date" value="{{ old('expected_collection_date', optional($lr->expected_collection_date)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Expected Delivery</label><input type="datetime-local" name="expected_delivery_date" value="{{ old('expected_delivery_date', optional($lr->expected_delivery_date)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Movement Type</label>
                        <select name="movement_type" class="admin-input">
                            <option value="INBOUND" @selected(old('movement_type', $lr->movement_type) === 'INBOUND')>INBOUND</option>
                            <option value="OUTBOUND" @selected(old('movement_type', $lr->movement_type) === 'OUTBOUND')>OUTBOUND</option>
                        </select>
                    </div>
                    <div><label class="admin-label">Service Type</label>
                        <select name="service_type" class="admin-input">
                            <option value="NORMAL" @selected(old('service_type', $lr->service_type) === 'NORMAL')>NORMAL</option>
                            <option value="EXPRESS" @selected(old('service_type', $lr->service_type) === 'EXPRESS')>EXPRESS</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div><label class="admin-label">Vehicle In at Origin</label><input type="datetime-local" name="vehicle_in_origin" value="{{ old('vehicle_in_origin', optional($lr->vehicle_in_origin)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Vehicle Out at Origin</label><input type="datetime-local" name="vehicle_out_origin" value="{{ old('vehicle_out_origin', optional($lr->vehicle_out_origin)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Vehicle In at Dest.</label><input type="datetime-local" name="vehicle_in_destination" value="{{ old('vehicle_in_destination', optional($lr->vehicle_in_destination)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                    <div><label class="admin-label">Vehicle Out at Dest.</label><input type="datetime-local" name="vehicle_out_destination" value="{{ old('vehicle_out_destination', optional($lr->vehicle_out_destination)->format('Y-m-d\TH:i')) }}" class="admin-input"></div>
                </div>
            </div>
        </div>

        {{-- Goods --}}
        <div class="admin-card">
            <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-boxes text-amber-500"></i><h3 class="font-bold text-slate-800 text-sm">Goods Details</h3></div></div>
            <div class="admin-card-body">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-8 gap-4">
                    <div><label class="admin-label">Packages</label><input type="number" name="no_of_packages" value="{{ old('no_of_packages', $lr->no_of_packages) }}" class="admin-input" min="1"></div>
                    <div><label class="admin-label">Pkg Type</label>
                        <select name="package_type" class="admin-input">
                            @foreach(['PACKAGES', 'PALLETS', 'BOXES', 'CARTONS', 'BAGS', 'DRUMS', 'ROLLS', 'BUNDLES'] as $pt)
                                <option value="{{ $pt }}" @selected(old('package_type', $lr->package_type) === $pt)>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div><label class="admin-label">Length</label><input type="number" name="length_cm" value="{{ old('length_cm', $lr->length_cm) }}" class="admin-input" step="0.01"></div>
                    <div><label class="admin-label">Width</label><input type="number" name="width_cm" value="{{ old('width_cm', $lr->width_cm) }}" class="admin-input" step="0.01"></div>
                    <div><label class="admin-label">Height</label><input type="number" name="height_cm" value="{{ old('height_cm', $lr->height_cm) }}" class="admin-input" step="0.01"></div>
                    <div><label class="admin-label">Volume</label><input type="number" name="volume_cbm" value="{{ old('volume_cbm', $lr->volume_cbm) }}" class="admin-input" step="0.0001"></div>
                    <div><label class="admin-label">Actual Wt</label><input type="number" name="actual_weight_kg" value="{{ old('actual_weight_kg', $lr->actual_weight_kg) }}" class="admin-input" step="0.01"></div>
                    <div><label class="admin-label">Charged Wt</label><input type="number" name="charged_weight_kg" value="{{ old('charged_weight_kg', $lr->charged_weight_kg) }}" class="admin-input" step="0.01"></div>
                </div>
                <div class="mt-4"><label class="admin-label">Description</label><textarea name="description_of_goods" rows="2" class="admin-input">{{ old('description_of_goods', $lr->description_of_goods) }}</textarea></div>
            </div>
        </div>

        {{-- Charges & Remarks --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="admin-card">
                <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-rupee-sign text-violet-500"></i><h3 class="font-bold text-slate-800 text-sm">Charges</h3></div></div>
                <div class="admin-card-body space-y-4">
                    <div><label class="admin-label">Freight (₹)</label><input type="number" name="freight_charges" id="freight_charges" value="{{ old('freight_charges', $lr->freight_charges) }}" class="admin-input charge-input" step="0.01"></div>
                    <div><label class="admin-label">Surcharges (₹)</label><input type="number" name="surcharges" id="surcharges" value="{{ old('surcharges', $lr->surcharges) }}" class="admin-input charge-input" step="0.01"></div>
                    <div><label class="admin-label">GST %</label><input type="number" name="gst_percent" id="gst_percent" value="{{ old('gst_percent', $lr->gst_percent) }}" class="admin-input charge-input" step="0.01" max="50"></div>
                    <div class="border-t border-slate-100 pt-3 space-y-2">
                        <div class="flex justify-between text-sm"><span class="text-slate-500">Subtotal</span><span id="subtotal" class="font-bold">₹0.00</span></div>
                        <div class="flex justify-between text-sm"><span class="text-slate-500">GST</span><span id="gstAmount" class="font-bold">₹0.00</span></div>
                        <div class="flex justify-between border-t pt-2"><span class="font-bold">Total</span><span id="totalAmount" class="font-extrabold text-lg text-sky-600">₹0.00</span></div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 space-y-6">
                <div class="admin-card">
                    <div class="admin-card-header"><div class="flex items-center gap-2"><i class="fas fa-sticky-note text-teal-500"></i><h3 class="font-bold text-slate-800 text-sm">Remarks</h3></div></div>
                    <div class="admin-card-body"><textarea name="remarks" rows="4" class="admin-input">{{ old('remarks', $lr->remarks) }}</textarea></div>
                </div>
                <div class="admin-card border-red-200">
                    <div class="admin-card-body"><button type="submit" name="status" value="cancelled" class="admin-btn admin-btn-danger w-full justify-center" onclick="return confirm('Cancel this LR?')"><i class="fas fa-ban"></i> Cancel LR</button></div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const f = document.getElementById('freight_charges'), s = document.getElementById('surcharges'), g = document.getElementById('gst_percent');
    function calc() {
        const fv = parseFloat(f.value)||0, sv = parseFloat(s.value)||0, gv = parseFloat(g.value)||0;
        const sub = fv+sv, gst = Math.round(sub*gv/100*100)/100, tot = Math.round((sub+gst)*100)/100;
        document.getElementById('subtotal').textContent = '₹'+sub.toFixed(2);
        document.getElementById('gstAmount').textContent = '₹'+gst.toFixed(2);
        document.getElementById('totalAmount').textContent = '₹'+tot.toFixed(2);
    }
    document.querySelectorAll('.charge-input').forEach(el => el.addEventListener('input', calc));
    calc();
});
</script>
@endsection
