<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Shipment {{ $shipment->tracking_id }}</title>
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
        .brand { font-size: 18px; font-weight: 700; color: #0f2f5a; margin-top: 6px; }
        .muted { color: #5f6f86; line-height: 1.45; }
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
        .box { border: 1px solid #dbe7ff; border-radius: 8px; padding: 10px; margin-top: 12px; background: #ffffff; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; }
        th, td { border: 1px solid #dbe7ff; padding: 8px; text-align: left; vertical-align: top; }
        th { background: #eff5ff; font-size: 10px; text-transform: uppercase; color: #334155; }
        .section-title {
            margin-top: 14px;
            margin-bottom: 6px;
            font-size: 12px;
            font-weight: 700;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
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
            <div class="muted">Shipment Summary Document</div>
            <div class="muted">Head Office: Chakan, Pune, India | +91 20 0000 0000</div>
        </div>
        <div class="right">
            <div style="font-size: 16px; font-weight: 700; color: #0f172a;">SHIPMENT SLIP</div>
            <div class="muted">Tracking: {{ $shipment->tracking_id }}</div>
            <div class="muted">Status: {{ strtoupper($shipment->status) }}</div>
            <div class="muted">Generated: {{ now()->format('d M Y h:i A') }}</div>
        </div>
    </div>
    <div class="clear"></div>
    </div>

    <div class="box">
        <div class="small"><strong>Barcode Token:</strong> {{ $barcodePayload }}</div>
        @if(!empty($barcodeDataUri))
            <img src="{{ $barcodeDataUri }}" alt="Barcode" class="barcode">
        @endif
    </div>

    <p class="section-title">Shipment Details</p>
    <table>
        <tbody>
            <tr><th>Service Type</th><td>{{ strtoupper($shipment->service_type) }}</td><th>Charge</th><td>INR {{ number_format((float) $shipment->charge_amount, 2) }}</td></tr>
            <tr><th>Weight</th><td>{{ number_format((float) $shipment->weight_kg, 2) }} KG</td><th>Vehicle</th><td>{{ $shipment->vehicle?->registration_number ?? '-' }}</td></tr>
            <tr><th>Origin Hub</th><td>{{ $shipment->originHub?->city ?? '-' }}</td><th>Destination Hub</th><td>{{ $shipment->destinationHub?->city ?? '-' }}</td></tr>
            <tr><th>Driver</th><td>{{ $shipment->driver?->user?->name ?? '-' }}</td><th>Delivered At</th><td>{{ $shipment->delivered_at?->format('d M Y h:i A') ?? '-' }}</td></tr>
        </tbody>
    </table>

    <p class="section-title">Parties</p>
    <table>
        <tbody>
            <tr><th>Sender</th><td>{{ $shipment->sender_name }} | {{ $shipment->sender_phone }}</td></tr>
            <tr><th>Receiver</th><td>{{ $shipment->receiver_name }} | {{ $shipment->receiver_phone }}</td></tr>
            <tr><th>Pickup Address</th><td>{{ $shipment->pickup_address }}</td></tr>
            <tr><th>Delivery Address</th><td>{{ $shipment->delivery_address }}</td></tr>
        </tbody>
    </table>

    <p class="section-title">Latest Tracking Events</p>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Location</th>
                <th>Remarks</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse($shipment->trackingLogs->take(8) as $log)
                <tr>
                    <td>{{ strtoupper(str_replace('_', ' ', $log->status)) }}</td>
                    <td>{{ $log->location ?? '-' }}</td>
                    <td>{{ $log->remarks ?? '-' }}</td>
                    <td>{{ $log->created_at?->format('d M Y h:i A') }}</td>
                </tr>
            @empty
                <tr><td colspan="4">No tracking events available.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="signature">
        <div class="signature-line">DUMMY OWNER SIGN</div>
        <p class="small muted">Owner Signature - AGC Xpress</p>
    </div>

    <div class="clear"></div>
    </div>
</body>
</html>
