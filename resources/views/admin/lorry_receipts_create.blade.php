@extends('layouts.admin')
@section('title', 'Generate Lorry Receipt | AGC Xpress')
@section('page_title', 'Generate Lorry Receipt')
@section('page_subtitle', 'Create a new LR entry')

@section('content')
<form method="POST" action="{{ route('admin.lorry_receipts.store') }}" id="lrForm">
    @csrf

    {{-- Top Action Bar --}}
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.lorry_receipts.index') }}" class="admin-btn admin-btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
            <span class="px-3 py-1.5 rounded-lg bg-sky-50 border border-sky-200 font-mono font-bold text-sky-700 text-sm">
                {{ $nextLrNumber }}
            </span>
            <span id="draftBadge" class="hidden px-2 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 text-[10px] font-bold uppercase tracking-wide">
                <i class="fas fa-save mr-1"></i>Auto-saved
            </span>
        </div>
        <div class="flex gap-2">
            <button type="submit" name="status" value="draft" class="admin-btn admin-btn-secondary">
                <i class="fas fa-save"></i> Save as Draft
            </button>
            <button type="submit" name="status" value="final" class="admin-btn admin-btn-primary">
                <i class="fas fa-check-circle"></i> Finalize LR
            </button>
        </div>
    </div>

    <div class="space-y-6">

        {{-- Row 1: LR Info + Booking --}}
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="flex items-center gap-2">
                    <i class="fas fa-info-circle text-sky-500"></i>
                    <h3 class="font-bold text-slate-800 text-sm">LR Information</h3>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="admin-label">LR Date</label>
                        <input type="date" name="lr_date" value="{{ old('lr_date') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Customer Ref. No.</label>
                        <input type="text" name="customer_ref_no" value="{{ old('customer_ref_no') }}" class="admin-input" placeholder="Customer reference">
                    </div>
                    <div>
                        <label class="admin-label">Issuing Branch</label>
                        <input type="text" name="issuing_branch" value="{{ old('issuing_branch') }}" class="admin-input" placeholder="e.g. PUNE">
                    </div>
                    <div>
                        <label class="admin-label">Booked At</label>
                        <select name="booked_at_risk" class="admin-input">
                            <option value="owner_risk" @selected(old('booked_at_risk') === 'owner_risk')>Owner Risk</option>
                            <option value="carrier_risk" @selected(old('booked_at_risk') === 'carrier_risk')>Carrier Risk</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div>
                        <label class="admin-label">From (Origin)</label>
                        <input type="text" name="origin" value="{{ old('origin') }}" class="admin-input" placeholder="Origin city/hub">
                    </div>
                    <div>
                        <label class="admin-label">To (Destination)</label>
                        <input type="text" name="destination" value="{{ old('destination') }}" class="admin-input" placeholder="Destination city/hub">
                    </div>
                    <div>
                        <label class="admin-label">Payment Mode</label>
                        <select name="payment_mode" class="admin-input">
                            <option value="to_pay" @selected(old('payment_mode') === 'to_pay')>To Pay</option>
                            <option value="paid" @selected(old('payment_mode') === 'paid')>Paid</option>
                            <option value="to_be_billed" @selected(old('payment_mode') === 'to_be_billed')>To Be Billed</option>
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Delivery Type</label>
                        <select name="delivery_type" class="admin-input">
                            <option value="">Select</option>
                            <option value="door_delivery" @selected(old('delivery_type') === 'door_delivery')>Door Delivery</option>
                            <option value="godown_delivery" @selected(old('delivery_type') === 'godown_delivery')>Godown Delivery</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Consignor & Consignee Side-by-Side --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-building text-emerald-500"></i>
                        <h3 class="font-bold text-slate-800 text-sm">Consignor's Name and Address</h3>
                    </div>
                </div>
                <div class="admin-card-body space-y-3">
                    <div>
                        <label class="admin-label">Name</label>
                        <input type="text" name="consignor_name" value="{{ old('consignor_name') }}" class="admin-input" placeholder="Company / Person name">
                    </div>
                    <div>
                        <label class="admin-label">Address</label>
                        <textarea name="consignor_address" rows="2" class="admin-input" placeholder="Full address">{{ old('consignor_address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="admin-label">GST No.</label>
                            <input type="text" name="consignor_gst" value="{{ old('consignor_gst') }}" class="admin-input" placeholder="GST number">
                        </div>
                        <div>
                            <label class="admin-label">Mob No.</label>
                            <input type="text" name="consignor_phone" value="{{ old('consignor_phone') }}" class="admin-input" placeholder="Mobile number">
                        </div>
                    </div>
                </div>
            </div>
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-rose-500"></i>
                        <h3 class="font-bold text-slate-800 text-sm">Consignee's Name and Address</h3>
                    </div>
                </div>
                <div class="admin-card-body space-y-3">
                    <div>
                        <label class="admin-label">Name</label>
                        <input type="text" name="consignee_name" value="{{ old('consignee_name') }}" class="admin-input" placeholder="Company / Person name">
                    </div>
                    <div>
                        <label class="admin-label">Address</label>
                        <textarea name="consignee_address" rows="2" class="admin-input" placeholder="Full address">{{ old('consignee_address') }}</textarea>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="admin-label">GST No.</label>
                            <input type="text" name="consignee_gst" value="{{ old('consignee_gst') }}" class="admin-input" placeholder="GST number">
                        </div>
                        <div>
                            <label class="admin-label">Mob No.</label>
                            <input type="text" name="consignee_phone" value="{{ old('consignee_phone') }}" class="admin-input" placeholder="Mobile number">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- E-Way Bill & Invoice --}}
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="flex items-center gap-2">
                    <i class="fas fa-file-invoice text-orange-500"></i>
                    <h3 class="font-bold text-slate-800 text-sm">E-Way Bill & Invoice Details</h3>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="admin-label">E-Way Bill No.</label>
                        <input type="text" name="e_way_bill_no" value="{{ old('e_way_bill_no') }}" class="admin-input" placeholder="E-way bill number">
                    </div>
                    <div>
                        <label class="admin-label">E-Way Bill Date</label>
                        <input type="date" name="e_way_bill_date" value="{{ old('e_way_bill_date') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">E-Way Expiry Date</label>
                        <input type="date" name="e_way_bill_expiry" value="{{ old('e_way_bill_expiry') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Shipment Type</label>
                        <select name="shipment_type" class="admin-input">
                            <option value="FTL" @selected(old('shipment_type') === 'FTL')>FTL (Full Truck Load)</option>
                            <option value="PTL" @selected(old('shipment_type') === 'PTL')>PTL (Part Truck Load)</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div>
                        <label class="admin-label">Invoice No.</label>
                        <input type="text" name="invoice_number" value="{{ old('invoice_number') }}" class="admin-input" placeholder="Goods invoice number">
                    </div>
                    <div>
                        <label class="admin-label">Invoice Value (₹)</label>
                        <input type="number" name="invoice_value" value="{{ old('invoice_value') }}" class="admin-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">GST Payable By</label>
                        <select name="gst_payable_by" class="admin-input">
                            <option value="consignor" @selected(old('gst_payable_by') === 'consignor')>Consignor</option>
                            <option value="consignee" @selected(old('gst_payable_by') === 'consignee')>Consignee</option>
                            <option value="transport" @selected(old('gst_payable_by') === 'transport')>Transport</option>
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Billing Type</label>
                        <input type="text" name="billing_type" value="{{ old('billing_type') }}" class="admin-input" placeholder="e.g. TBB">
                    </div>
                </div>
            </div>
        </div>

        {{-- Vehicle & Driver --}}
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="flex items-center gap-2">
                    <i class="fas fa-truck text-indigo-500"></i>
                    <h3 class="font-bold text-slate-800 text-sm">Vehicle & Driver Details</h3>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <label class="admin-label">Vehicle No.</label>
                        <input type="text" name="vehicle_number" value="{{ old('vehicle_number') }}" class="admin-input" placeholder="e.g. MH04FP3555">
                    </div>
                    <div>
                        <label class="admin-label">Vehicle Type</label>
                        <select name="vehicle_type" class="admin-input">
                            <option value="">Select</option>
                            @foreach(['19 ft Eicher', '17 ft Eicher', '14 ft Eicher', '32 ft MXL', '22 ft Container', 'Open Body', 'Trailer', 'Tanker', 'Mini Truck', 'Pickup', 'Tata Ace'] as $vt)
                                <option value="{{ $vt }}" @selected(old('vehicle_type') === $vt)>{{ $vt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Driver Name</label>
                        <input type="text" name="driver_name" value="{{ old('driver_name') }}" class="admin-input" placeholder="Driver name">
                    </div>
                    <div>
                        <label class="admin-label">Driver No.</label>
                        <input type="text" name="driver_phone" value="{{ old('driver_phone') }}" class="admin-input" placeholder="Driver phone">
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div>
                        <label class="admin-label">Expected Collection Date</label>
                        <input type="datetime-local" name="expected_collection_date" value="{{ old('expected_collection_date') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Expected Delivery Date</label>
                        <input type="datetime-local" name="expected_delivery_date" value="{{ old('expected_delivery_date') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Movement Type</label>
                        <select name="movement_type" class="admin-input">
                            <option value="INBOUND" @selected(old('movement_type') === 'INBOUND')>INBOUND</option>
                            <option value="OUTBOUND" @selected(old('movement_type') === 'OUTBOUND')>OUTBOUND</option>
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Service Type</label>
                        <select name="service_type" class="admin-input">
                            <option value="NORMAL" @selected(old('service_type') === 'NORMAL')>NORMAL</option>
                            <option value="EXPRESS" @selected(old('service_type') === 'EXPRESS')>EXPRESS</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4">
                    <div>
                        <label class="admin-label">Vehicle In at Origin</label>
                        <input type="datetime-local" name="vehicle_in_origin" value="{{ old('vehicle_in_origin') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Vehicle Out at Origin</label>
                        <input type="datetime-local" name="vehicle_out_origin" value="{{ old('vehicle_out_origin') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Vehicle In at Destination</label>
                        <input type="datetime-local" name="vehicle_in_destination" value="{{ old('vehicle_in_destination') }}" class="admin-input">
                    </div>
                    <div>
                        <label class="admin-label">Vehicle Out at Destination</label>
                        <input type="datetime-local" name="vehicle_out_destination" value="{{ old('vehicle_out_destination') }}" class="admin-input">
                    </div>
                </div>
            </div>
        </div>

        {{-- Goods Details --}}
        <div class="admin-card">
            <div class="admin-card-header">
                <div class="flex items-center gap-2">
                    <i class="fas fa-boxes text-amber-500"></i>
                    <h3 class="font-bold text-slate-800 text-sm">Goods Details</h3>
                </div>
            </div>
            <div class="admin-card-body">
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-8 gap-4">
                    <div>
                        <label class="admin-label">Total Packages</label>
                        <input type="number" name="no_of_packages" value="{{ old('no_of_packages') }}" class="admin-input" min="1">
                    </div>
                    <div>
                        <label class="admin-label">Package Type</label>
                        <select name="package_type" class="admin-input">
                            @foreach(['PACKAGES', 'PALLETS', 'BOXES', 'CARTONS', 'BAGS', 'DRUMS', 'ROLLS', 'BUNDLES'] as $pt)
                                <option value="{{ $pt }}" @selected(old('package_type') === $pt)>{{ $pt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="admin-label">Length (cm)</label>
                        <input type="number" name="length_cm" value="{{ old('length_cm') }}" class="admin-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">Width (cm)</label>
                        <input type="number" name="width_cm" value="{{ old('width_cm') }}" class="admin-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">Height (cm)</label>
                        <input type="number" name="height_cm" value="{{ old('height_cm') }}" class="admin-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">Volume (CBM)</label>
                        <input type="number" name="volume_cbm" value="{{ old('volume_cbm') }}" class="admin-input" step="0.0001" min="0">
                    </div>
                    <div>
                        <label class="admin-label">Actual Wt (KG)</label>
                        <input type="number" name="actual_weight_kg" value="{{ old('actual_weight_kg') }}" class="admin-input" step="0.01" min="0.01">
                    </div>
                    <div>
                        <label class="admin-label">Charged Wt (KG)</label>
                        <input type="number" name="charged_weight_kg" value="{{ old('charged_weight_kg') }}" class="admin-input" step="0.01" min="0">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="admin-label">Said to Contain (Description)</label>
                    <textarea name="description_of_goods" rows="2" class="admin-input" placeholder="Description of goods being shipped">{{ old('description_of_goods') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Charges & Remarks --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="admin-card">
                <div class="admin-card-header">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-rupee-sign text-violet-500"></i>
                        <h3 class="font-bold text-slate-800 text-sm">Charges</h3>
                    </div>
                </div>
                <div class="admin-card-body space-y-4">
                    <div>
                        <label class="admin-label">Freight Charges (₹)</label>
                        <input type="number" name="freight_charges" id="freight_charges" value="{{ old('freight_charges') }}" class="admin-input charge-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">Surcharges (₹)</label>
                        <input type="number" name="surcharges" id="surcharges" value="{{ old('surcharges') }}" class="admin-input charge-input" step="0.01" min="0">
                    </div>
                    <div>
                        <label class="admin-label">GST %</label>
                        <input type="number" name="gst_percent" id="gst_percent" value="{{ old('gst_percent') }}" class="admin-input charge-input" step="0.01" min="0" max="50">
                    </div>
                    <div class="border-t border-slate-100 pt-4 space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Subtotal</span>
                            <span id="subtotal" class="font-bold text-slate-700">₹0.00</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">GST Amount</span>
                            <span id="gstAmount" class="font-bold text-slate-700">₹0.00</span>
                        </div>
                        <div class="flex justify-between text-base border-t border-slate-200 pt-2">
                            <span class="font-bold text-slate-800">Total</span>
                            <span id="totalAmount" class="font-extrabold text-lg text-sky-600">₹0.00</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-card lg:col-span-2">
                <div class="admin-card-header">
                    <div class="flex items-center gap-2">
                        <i class="fas fa-sticky-note text-teal-500"></i>
                        <h3 class="font-bold text-slate-800 text-sm">Remarks</h3>
                    </div>
                </div>
                <div class="admin-card-body">
                    <textarea name="remarks" rows="6" class="admin-input" placeholder="Additional notes, caution, or special instructions...">{{ old('remarks') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Mobile Submit Buttons --}}
        <div class="flex gap-2 sm:hidden">
            <button type="submit" name="status" value="draft" class="admin-btn admin-btn-secondary flex-1 justify-center">
                <i class="fas fa-save"></i> Draft
            </button>
            <button type="submit" name="status" value="final" class="admin-btn admin-btn-primary flex-1 justify-center">
                <i class="fas fa-check-circle"></i> Finalize
            </button>
        </div>
    </div>
</form>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const freight = document.getElementById('freight_charges');
    const surcharges = document.getElementById('surcharges');
    const gstPercent = document.getElementById('gst_percent');
    const subtotalEl = document.getElementById('subtotal');
    const gstAmountEl = document.getElementById('gstAmount');
    const totalAmountEl = document.getElementById('totalAmount');

    function calculate() {
        const f = parseFloat(freight.value) || 0;
        const s = parseFloat(surcharges.value) || 0;
        const g = parseFloat(gstPercent.value) || 0;
        const sub = f + s;
        const gst = Math.round(sub * g / 100 * 100) / 100;
        const total = Math.round((sub + gst) * 100) / 100;
        subtotalEl.textContent = '₹' + sub.toFixed(2);
        gstAmountEl.textContent = '₹' + gst.toFixed(2);
        totalAmountEl.textContent = '₹' + total.toFixed(2);
    }

    document.querySelectorAll('.charge-input').forEach(el => el.addEventListener('input', calculate));
    calculate();

    // Auto-save draft every 30 seconds
    let autoSaveId = null;
    const form = document.getElementById('lrForm');
    const draftBadge = document.getElementById('draftBadge');

    function autoSave() {
        const formData = new FormData(form);
        formData.append('_token', '{{ csrf_token() }}');
        if (autoSaveId) formData.append('id', autoSaveId);

        fetch('{{ route("admin.lorry_receipts.autosave") }}', {
            method: 'POST', body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                autoSaveId = data.id;
                draftBadge.classList.remove('hidden');
                setTimeout(() => draftBadge.classList.add('hidden'), 3000);
            }
        }).catch(() => {});
    }

    setInterval(autoSave, 30000);
});
</script>
@endsection
