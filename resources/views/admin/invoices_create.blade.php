@extends('layouts.admin')
@section('title', 'Create Invoice | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<h1 class="text-2xl font-bold">Create Invoice</h1>
<form method="POST" action="{{ route('admin.invoices.store') }}" class="mt-5 grid gap-4 rounded-2xl border border-slate-200 bg-white p-6 md:grid-cols-2">
    @csrf
    <select name="customer_id" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
        <option value="">Select Customer</option>
        @foreach($customers as $customer)
            <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                {{ $customer->company_name ?? $customer->user?->name }}
            </option>
        @endforeach
    </select>

    <select id="shipment_id" name="shipment_id" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">
        <option value="">Link Shipment (optional)</option>
        @foreach($shipments as $shipment)
            <option
                value="{{ $shipment->id }}"
                data-charge="{{ $shipment->charge_amount }}"
                data-receiver="{{ $shipment->receiver_name }}"
                data-delivery-address="{{ $shipment->delivery_address }}"
                data-origin="{{ $shipment->originHub?->city }}"
                data-destination="{{ $shipment->destinationHub?->city }}"
                @selected(old('shipment_id') == $shipment->id)
            >
                {{ $shipment->tracking_id }} | {{ strtoupper($shipment->status) }}
            </option>
        @endforeach
    </select>

    <select name="invoice_type" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
        @foreach(['tax_invoice', 'proforma_invoice', 'debit_note'] as $type)
            <option value="{{ $type }}" @selected(old('invoice_type', 'tax_invoice') === $type)>{{ strtoupper(str_replace('_', ' ', $type)) }}</option>
        @endforeach
    </select>

    <input name="sac_code" value="{{ old('sac_code', '996812') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="SAC Code">

    <input id="freight_amount" name="freight_amount" value="{{ old('freight_amount', '0') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Freight Amount">
    <input name="fuel_surcharge" value="{{ old('fuel_surcharge', '0') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Fuel Surcharge">
    <input name="handling_charges" value="{{ old('handling_charges', '0') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Handling Charges">
    <input name="insurance_charges" value="{{ old('insurance_charges', '0') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Insurance Charges">
    <input name="discount_amount" value="{{ old('discount_amount', '0') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Discount Amount">
    <input name="taxable_amount" value="{{ old('taxable_amount') }}" type="number" step="0.01" min="0" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Taxable Amount (optional override)">

    <input name="gst_percent" type="number" step="0.01" min="0" max="50" value="{{ old('gst_percent', '18') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="GST %" required>
    <input name="invoice_date" type="date" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" required>
    <input name="due_date" type="date" class="rounded-xl border border-slate-300 px-4 py-3 text-sm">

    <input name="payment_terms" value="{{ old('payment_terms', 'Due within 7 days of invoice date') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Payment Terms">
    <input name="place_of_supply" value="{{ old('place_of_supply') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Place of Supply">
    <input name="consignee_name" id="consignee_name" value="{{ old('consignee_name') }}" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Consignee Name">
    <textarea name="consignee_address" id="consignee_address" class="rounded-xl border border-slate-300 px-4 py-3 text-sm" placeholder="Consignee Address">{{ old('consignee_address') }}</textarea>
    <textarea name="billing_address" class="rounded-xl border border-slate-300 px-4 py-3 text-sm md:col-span-2" placeholder="Billing Address">{{ old('billing_address') }}</textarea>
    <textarea name="notes" class="rounded-xl border border-slate-300 px-4 py-3 text-sm md:col-span-2" placeholder="Invoice Notes">{{ old('notes', 'Subject to AGC Xpress terms and proof-of-delivery confirmation.') }}</textarea>

    <select name="status" class="rounded-xl border border-slate-300 px-4 py-3 text-sm md:col-span-2" required>
        @foreach(['draft','issued','paid','overdue','cancelled'] as $status)
            <option value="{{ $status }}" @selected(old('status', 'issued') === $status)>{{ strtoupper($status) }}</option>
        @endforeach
    </select>

    <button class="rounded-xl bg-gradient-to-r from-primary-600 to-accent-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition md:col-span-2">Create Invoice</button>
</form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const shipmentSelect = document.getElementById('shipment_id');
    const freightInput = document.getElementById('freight_amount');
    const consigneeNameInput = document.getElementById('consignee_name');
    const consigneeAddressInput = document.getElementById('consignee_address');

    if (!shipmentSelect) {
        return;
    }

    shipmentSelect.addEventListener('change', () => {
        const selected = shipmentSelect.options[shipmentSelect.selectedIndex];

        if (!selected || !selected.value) {
            return;
        }

        if (freightInput && (freightInput.value === '' || Number(freightInput.value) <= 0)) {
            freightInput.value = selected.dataset.charge || '';
        }

        if (consigneeNameInput && !consigneeNameInput.value) {
            consigneeNameInput.value = selected.dataset.receiver || '';
        }

        if (consigneeAddressInput && !consigneeAddressInput.value) {
            consigneeAddressInput.value = selected.dataset.deliveryAddress || '';
        }
    });
});
</script>
</div>
@endsection
