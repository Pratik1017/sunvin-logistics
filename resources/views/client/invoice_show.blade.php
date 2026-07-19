@extends('layouts.app')
@section('title', 'Invoice Detail | AGC Xpress')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-6 lg:px-6">
<div class="flex items-center justify-between">
    <div>
        <h1 class="display-font text-3xl font-bold">Invoice {{ $invoice->invoice_number }}</h1>
        <p class="text-sm text-slate-500">Professional GST invoice for your shipment.</p>
    </div>
    <a href="{{ route('client.invoices.download', $invoice) }}" class="btn-primary">Download PDF</a>
</div>

<div class="mt-6 grid gap-5 lg:grid-cols-3">
    <div class="premium-card rounded-2xl p-5 lg:col-span-2">
        <h2 class="font-semibold">Invoice Summary</h2>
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

    <div class="premium-card rounded-2xl p-5">
        <h2 class="font-semibold">Billing Meta</h2>
        <div class="mt-4 space-y-2 text-sm">
            <p><span class="text-slate-500">Invoice Type:</span> {{ strtoupper(str_replace('_', ' ', $invoice->invoice_type ?? 'tax_invoice')) }}</p>
            <p><span class="text-slate-500">SAC Code:</span> {{ $invoice->sac_code ?? '-' }}</p>
            <p><span class="text-slate-500">Status:</span> {{ strtoupper($invoice->status) }}</p>
            <p><span class="text-slate-500">Invoice Date:</span> {{ $invoice->invoice_date?->format('d M Y') }}</p>
            <p><span class="text-slate-500">Due Date:</span> {{ $invoice->due_date?->format('d M Y') ?? '-' }}</p>
            <p><span class="text-slate-500">Shipment:</span> {{ $invoice->shipment?->tracking_id ?? '-' }}</p>
            <p><span class="text-slate-500">Payment Terms:</span> {{ $invoice->payment_terms ?? '-' }}</p>
            <p><span class="text-slate-500">Place of Supply:</span> {{ $invoice->place_of_supply ?? '-' }}</p>
            @if(!empty($barcodePayload))
                <p><span class="text-slate-500">Barcode Token:</span> <span class="font-mono text-xs">{{ $barcodePayload }}</span></p>
            @endif
        </div>
    </div>
</div>

<div class="mt-5 grid gap-5 lg:grid-cols-2">
    <div class="premium-card rounded-2xl p-5 text-sm">
        <h2 class="font-semibold">Shipment Details</h2>
        <div class="mt-3 space-y-2">
            <p><span class="text-slate-500">Origin Hub:</span> {{ $invoice->shipment?->originHub?->city ?? '-' }}</p>
            <p><span class="text-slate-500">Destination Hub:</span> {{ $invoice->shipment?->destinationHub?->city ?? '-' }}</p>
            <p><span class="text-slate-500">Weight:</span> {{ $invoice->shipment?->weight_kg ? number_format($invoice->shipment->weight_kg, 2) . ' KG' : '-' }}</p>
            <p><span class="text-slate-500">Delivery Address:</span> {{ $invoice->shipment?->delivery_address ?? '-' }}</p>
            <p><span class="text-slate-500">Vehicle:</span> {{ $invoice->shipment?->vehicle?->registration_number ?? '-' }}</p>
        </div>
    </div>
    <div class="premium-card rounded-2xl p-5 text-sm">
        <h2 class="font-semibold">Billing Notes</h2>
        <p class="mt-3 text-slate-700">{{ $invoice->notes ?? 'No extra notes attached.' }}</p>
        <p class="mt-3 text-slate-500"><strong>Billing Address:</strong> {{ $invoice->billing_address ?? '-' }}</p>
        <p class="mt-2 text-slate-500"><strong>Consignee:</strong> {{ $invoice->consignee_name ?? $invoice->shipment?->receiver_name ?? '-' }}</p>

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
