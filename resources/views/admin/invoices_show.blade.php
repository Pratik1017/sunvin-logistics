@extends('layouts.admin')
@section('title', 'Invoice Detail | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold">Invoice {{ $invoice->invoice_number }}</h1>
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.invoices.download', $invoice) }}" class="rounded-lg bg-gradient-to-r from-primary-600 to-accent-600 px-3 py-2 text-sm text-white shadow-lg shadow-primary-500/25 hover:shadow-xl transition">Download PDF</a>
        <a href="{{ route('admin.invoices') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">Back</a>
    </div>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-3">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 lg:col-span-2">
        <h2 class="font-semibold">Financial Breakdown</h2>
        <div class="mt-4 space-y-3 text-sm">
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Freight Amount</span><span>INR {{ number_format($invoice->freight_amount ?? 0, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Fuel Surcharge</span><span>INR {{ number_format($invoice->fuel_surcharge ?? 0, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Handling Charges</span><span>INR {{ number_format($invoice->handling_charges ?? 0, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Insurance Charges</span><span>INR {{ number_format($invoice->insurance_charges ?? 0, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Discount</span><span>- INR {{ number_format($invoice->discount_amount ?? 0, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">Taxable Amount</span><span>INR {{ number_format($invoice->taxable_amount, 2) }}</span></div>
            <div class="flex justify-between border-b border-slate-100 pb-2"><span class="text-slate-500">GST ({{ number_format($invoice->gst_percent, 2) }}%)</span><span>INR {{ number_format($invoice->gst_amount, 2) }}</span></div>
            <div class="flex justify-between text-base font-bold"><span>Total</span><span>INR {{ number_format($invoice->total_amount, 2) }}</span></div>
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5">
        <h2 class="font-semibold">Invoice Meta</h2>
        <div class="mt-4 space-y-2 text-sm">
            <p><span class="text-slate-500">Customer:</span> {{ $invoice->customer?->company_name ?? $invoice->customer?->user?->name ?? '-' }}</p>
            <p><span class="text-slate-500">Shipment:</span> {{ $invoice->shipment?->tracking_id ?? '-' }}</p>
            <p><span class="text-slate-500">Invoice Type:</span> {{ strtoupper(str_replace('_', ' ', $invoice->invoice_type ?? 'tax_invoice')) }}</p>
            <p><span class="text-slate-500">SAC Code:</span> {{ $invoice->sac_code ?? '-' }}</p>
            <p><span class="text-slate-500">Payment Terms:</span> {{ $invoice->payment_terms ?? '-' }}</p>
            <p><span class="text-slate-500">Place of Supply:</span> {{ $invoice->place_of_supply ?? '-' }}</p>
            <p><span class="text-slate-500">Status:</span> {{ strtoupper($invoice->status) }}</p>
            <p><span class="text-slate-500">Invoice Date:</span> {{ $invoice->invoice_date?->format('d M Y') }}</p>
            <p><span class="text-slate-500">Due Date:</span> {{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
            <p><span class="text-slate-500">Consignee:</span> {{ $invoice->consignee_name ?? $invoice->shipment?->receiver_name ?? '-' }}</p>
            <p><span class="text-slate-500">Vehicle:</span> {{ $invoice->shipment?->vehicle?->registration_number ?? '-' }}</p>
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
        <h2 class="font-semibold">Shipment Reference</h2>
        <div class="mt-3 space-y-2">
            <p><span class="text-slate-500">Origin Hub:</span> {{ $invoice->shipment?->originHub?->city ?? '-' }}</p>
            <p><span class="text-slate-500">Destination Hub:</span> {{ $invoice->shipment?->destinationHub?->city ?? '-' }}</p>
            <p><span class="text-slate-500">Weight:</span> {{ $invoice->shipment?->weight_kg ? number_format($invoice->shipment->weight_kg, 2) . ' KG' : '-' }}</p>
            <p><span class="text-slate-500">Delivery Address:</span> {{ $invoice->shipment?->delivery_address ?? '-' }}</p>
            @if(!empty($barcodePayload))
                <p><span class="text-slate-500">Barcode Token:</span> <span class="font-mono text-xs">{{ $barcodePayload }}</span></p>
            @endif
        </div>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm">
        <h2 class="font-semibold">Invoice Notes</h2>
        <p class="mt-3 text-slate-700">{{ $invoice->notes ?? 'No additional notes attached.' }}</p>
        <p class="mt-3 text-slate-500"><strong>Billing Address:</strong> {{ $invoice->billing_address ?? '-' }}</p>
        <p class="mt-2 text-slate-500"><strong>Consignee Address:</strong> {{ $invoice->consignee_address ?? $invoice->shipment?->delivery_address ?? '-' }}</p>

        @if(!empty($barcodeSvg))
            <div class="mt-4 rounded-xl border border-slate-200 bg-white p-3">
                <p class="mb-2 text-xs font-semibold text-slate-600">Shipment Barcode</p>
                {!! $barcodeSvg !!}
            </div>
        @endif
    </div>
</div>
</div>
@endsection
