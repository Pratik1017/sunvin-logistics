<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; margin: 0; }
        .page { padding: 22px; }
        .row { width: 100%; }
        .left { float: left; width: 58%; }
        .right { float: right; width: 40%; text-align: right; }
        .clear { clear: both; }
        .header {
            border: 1px solid #dbe7ff;
            border-top: 5px solid #1b4fb2;
            border-radius: 10px;
            padding: 14px;
            background: #f9fbff;
            margin-bottom: 12px;
        }
        .logo-img {
            width: 220px;
            height: auto;
            display: block;
            margin: 0 0 4px 0;
        }
        .barcode {
            margin-top: 6px;
            max-width: 100%;
            height: 72px;
            object-fit: contain;
        }
        .brand { font-size: 18px; font-weight: 700; color: #0f2f5a; margin-top: 6px; }
        .muted { color: #5f6f86; line-height: 1.45; }
        .meta-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 999px;
            background: #eaf1ff;
            color: #1b4fb2;
            font-size: 10px;
            font-weight: 700;
            margin-bottom: 8px;
        }
        .card {
            border: 1px solid #dbe7ff;
            border-radius: 8px;
            padding: 10px;
            background: #ffffff;
            min-height: 94px;
        }
        .section-title {
            margin-top: 14px;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 6px; }
        th, td { border: 1px solid #dbe7ff; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #eff5ff; font-size: 10px; text-transform: uppercase; color: #334155; }
        .totals { margin-top: 10px; width: 320px; float: right; border: 1px solid #dbe7ff; border-radius: 8px; overflow: hidden; }
        .totals td { border: none; border-bottom: 1px solid #eef3ff; padding: 7px 10px; }
        .totals tr:last-child td { border-bottom: none; background: #eef5ff; }
        .label { color: #64748b; }
        .small { font-size: 11px; }
        .signature {
            margin-top: 22px;
            width: 250px;
            float: right;
            text-align: center;
        }
        .signature-line {
            height: 44px;
            border-bottom: 1px dashed #94a3b8;
            font-family: cursive;
            font-size: 18px;
            color: #334155;
            line-height: 44px;
        }
    </style>
</head>
<body>
    <div class="page">
    <div class="header">
        <div class="row">
            <div class="left">
                @if(!empty($logoDataUri))
                    <img src="{{ $logoDataUri }}" alt="AGC Logo" class="logo-img">
                @endif
                <div class="brand">AGC Xpress Logistics Private Limited</div>
                <div class="muted">Head Office: Chakan, Pune, India</div>
                <div class="muted">Email: info@agcxpress.com | Phone: +91 20 0000 0000</div>
            </div>
            <div class="right">
                <span class="meta-badge">{{ strtoupper(str_replace('_', ' ', $invoice->invoice_type ?? 'tax_invoice')) }}</span>
                <div style="font-size: 16px; font-weight: 700; color: #0f172a;">Tax Invoice</div>
                <div class="muted">Invoice No: {{ $invoice->invoice_number }}</div>
                <div class="muted">Invoice Date: {{ optional($invoice->invoice_date)->format('d M Y') }}</div>
                <div class="muted">Due Date: {{ optional($invoice->due_date)->format('d M Y') ?? '-' }}</div>
                <div class="muted">Status: {{ strtoupper($invoice->status) }}</div>
            </div>
        </div>
        <div class="clear"></div>
    </div>

    <div class="row">
        <div class="left card">
            <strong>Bill To</strong><br>
            {{ $invoice->customer?->company_name ?? $invoice->customer?->user?->name ?? '-' }}<br>
            <span class="small">GSTIN: {{ $invoice->customer?->gst_number ?? '-' }}</span><br>
            <span class="small">{{ $invoice->billing_address ?? $invoice->customer?->address ?? '-' }}</span>
        </div>
        <div class="right card" style="text-align: left; float: right;">
            <strong>Consignee</strong><br>
            {{ $invoice->consignee_name ?? $invoice->shipment?->receiver_name ?? '-' }}<br>
            <span class="small">{{ $invoice->consignee_address ?? $invoice->shipment?->delivery_address ?? '-' }}</span><br>
            <span class="small">Place of Supply: {{ $invoice->place_of_supply ?? '-' }}</span><br>
            <span class="small">SAC Code: {{ $invoice->sac_code ?? '-' }}</span>
        </div>
    </div>
    <div class="clear"></div>

    <p class="section-title">Shipment Details</p>
    <table>
        <thead>
            <tr>
                <th>Tracking ID</th>
                <th>Service Type</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Weight</th>
                <th>Vehicle</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $invoice->shipment?->tracking_id ?? '-' }}</td>
                <td>{{ strtoupper($invoice->shipment?->service_type ?? '-') }}</td>
                <td>{{ $invoice->shipment?->originHub?->city ?? '-' }}</td>
                <td>{{ $invoice->shipment?->destinationHub?->city ?? '-' }}</td>
                <td>{{ $invoice->shipment?->weight_kg ? number_format($invoice->shipment->weight_kg, 2) . ' KG' : '-' }}</td>
                <td>{{ $invoice->shipment?->vehicle?->registration_number ?? '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if(!empty($barcodeDataUri))
        <div class="card" style="margin-top: 10px;">
            <div class="small" style="margin-bottom: 6px;"><strong>Shipment Barcode Token:</strong> {{ $barcodePayload }}</div>
            <img src="{{ $barcodeDataUri }}" alt="Barcode" class="barcode">
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Amount (INR)</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Freight Charges</td><td>{{ number_format($invoice->freight_amount ?? 0, 2) }}</td></tr>
            <tr><td>Fuel Surcharge</td><td>{{ number_format($invoice->fuel_surcharge ?? 0, 2) }}</td></tr>
            <tr><td>Handling Charges</td><td>{{ number_format($invoice->handling_charges ?? 0, 2) }}</td></tr>
            <tr><td>Insurance Charges</td><td>{{ number_format($invoice->insurance_charges ?? 0, 2) }}</td></tr>
            <tr><td>Discount</td><td>-{{ number_format($invoice->discount_amount ?? 0, 2) }}</td></tr>
        </tbody>
    </table>

    <table class="totals">
        <tr><td class="label">Taxable Amount</td><td>INR {{ number_format($invoice->taxable_amount, 2) }}</td></tr>
        <tr><td class="label">GST ({{ number_format($invoice->gst_percent, 2) }}%)</td><td>INR {{ number_format($invoice->gst_amount, 2) }}</td></tr>
        <tr><td><strong>Total Amount</strong></td><td><strong>INR {{ number_format($invoice->total_amount, 2) }}</strong></td></tr>
    </table>

    <div class="clear"></div>
    <p class="small" style="margin-top: 22px;"><strong>Payment Terms:</strong> {{ $invoice->payment_terms ?? 'As agreed in service contract.' }}</p>
    <p class="small"><strong>Notes:</strong> {{ $invoice->notes ?? 'This is a system-generated invoice.' }}</p>

    <div class="signature">
        <div class="signature-line">DUMMY OWNER SIGN</div>
        <p class="small muted">Owner Signature - AGC Xpress</p>
    </div>

    <div class="clear"></div>
    <p class="small muted" style="margin-top: 10px;">For AGC Xpress | Authorized Signatory</p>
    </div>
</body>
</html>
