@extends('layouts.admin')
@section('title', 'LR {{ $lr->lr_number }} | AGC Xpress')
@section('page_title', 'Lorry Receipt')
@section('page_subtitle', $lr->lr_number)

@section('page_styles')
<style>
    .lr-doc {
        background: #fff;
        max-width: 900px;
        margin: 0 auto;
        border: 2px solid #222;
        font-family: 'Poppins', sans-serif;
        font-size: 11px;
        color: #111;
    }
    .lr-doc table { width: 100%; border-collapse: collapse; }
    .lr-doc td, .lr-doc th { border: 1px solid #444; padding: 5px 8px; vertical-align: top; }
    .lr-doc .no-border { border: none; }
    .lr-doc .nb td { border: none; }
    .lr-label { font-size: 9px; color: #444; font-weight: 700; }
    .lr-val { font-size: 11px; font-weight: 600; color: #111; }
    .lr-bold { font-weight: 700; }
    .lr-center { text-align: center; }
    .lr-right { text-align: right; }
    .lr-small { font-size: 8px; color: #555; }
    .lr-xsmall { font-size: 7px; color: #666; }
    .lr-section-head { background: #f0f0f0; font-weight: 700; font-size: 9px; text-transform: uppercase; letter-spacing: 0.04em; }
    .lr-header-cell { background: #fafafa; }
    .lr-sig-line { border-bottom: 1px dashed #888; height: 36px; margin-bottom: 4px; }
    .lr-footer { font-size: 9px; color: #333; text-align: center; padding: 8px; border-top: 2px solid #222; font-weight: 700; }
    .lr-tick { font-weight: 700; }
    .lr-barcode svg { max-height: 50px; }

    @media print {
        .no-print { display: none !important; }
        .admin-sidebar, .admin-topbar { display: none !important; }
        .admin-main { margin-left: 0 !important; }
        body { background: #fff !important; }
        main { padding: 0 !important; }
        .lr-doc { border: 2px solid #000; }
    }
</style>
@endsection

@section('content')
{{-- Action Bar --}}
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 mb-6 no-print">
    <div class="flex items-center gap-3">
        <a href="{{ route('admin.lorry_receipts.index') }}" class="admin-btn admin-btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
        @php
            $statusColors = ['draft' => 'badge-warning', 'final' => 'badge-success', 'cancelled' => 'badge-danger'];
        @endphp
        <span class="status-badge {{ $statusColors[$lr->status] ?? 'badge-neutral' }}">{{ strtoupper($lr->status) }}</span>
    </div>
    <div class="flex flex-wrap gap-2">
        <button onclick="window.print()" class="admin-btn admin-btn-secondary"><i class="fas fa-print"></i> Print</button>
        <a href="{{ route('admin.lorry_receipts.download', $lr) }}" class="admin-btn admin-btn-primary"><i class="fas fa-file-pdf"></i> PDF</a>
        <a href="{{ route('admin.lorry_receipts.edit', $lr) }}" class="admin-btn admin-btn-secondary"><i class="fas fa-pen"></i> Edit</a>
        <form method="POST" action="{{ route('admin.lorry_receipts.duplicate', $lr) }}" class="inline">@csrf
            <button type="submit" class="admin-btn admin-btn-secondary" onclick="return confirm('Duplicate?')"><i class="fas fa-copy"></i> Duplicate</button>
        </form>
        <form method="POST" action="{{ route('admin.lorry_receipts.destroy', $lr) }}" class="inline">@csrf @method('DELETE')
            <button type="submit" class="admin-btn admin-btn-danger" onclick="return confirm('Are you sure you want to delete this LR? This cannot be undone.')"><i class="fas fa-trash"></i> Delete</button>
        </form>
    </div>
</div>

{{-- LR Document --}}
<div class="lr-doc">
<table>

    {{-- Header --}}
    <tr>
        <td colspan="8" class="no-border" style="border-bottom: 2px solid #222; padding: 12px;">
            <table class="nb" style="width:100%;">
                <tr>
                    <td class="no-border" style="width:55%;">
                        <div style="font-size:16px; font-weight:800; margin-bottom:3px;">AGC Xpress Logistics Pvt. Ltd.</div>
                        <div class="lr-small" style="line-height:1.6;">
                            Head Office: Office No. 405/A, Barcode, Haveli, Pune, Pimpri Chinchwad (M Corp.), 412105<br>
                            Email: info@agcxpress.com | Phone: +91 7756953765<br>
                            GSTIN/UIN: 27ABECA9411H1ZP<br>
                            State Name: Maharashtra &nbsp; State Code: 27
                        </div>
                    </td>
                    <td class="no-border lr-right" style="vertical-align:top;">
                        <span style="border:1px solid #444; padding:3px 10px; font-size:9px; font-weight:700;">Non Negotiable Goods Consignment Note</span>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- GST / PAN / Ref / LR No --}}
    <tr>
        <td colspan="2"><span class="lr-label">GST NO:</span> <span class="lr-val" style="font-size:9px;">27ABECA9411H1ZP</span></td>
        <td colspan="2"><span class="lr-label">PAN NO:</span> <span class="lr-val">ABECA9411H</span></td>
        <td colspan="2"><span class="lr-label">Customer Ref.No.:</span> <span class="lr-val">{{ $lr->customer_ref_no ?? '' }}</span></td>
        <td colspan="2" style="background:#f0f0f0;"><span class="lr-bold" style="font-size:12px;">LR No: <span style="color:#b00;">{{ $lr->lr_number }}</span></span></td>
    </tr>

    {{-- From / To / Date / Branch --}}
    <tr>
        <td colspan="2"><span class="lr-label">From:</span> <span class="lr-val">{{ $lr->origin }}</span></td>
        <td colspan="2"><span class="lr-label">To:</span> <span class="lr-val">{{ $lr->destination }}</span></td>
        <td colspan="2"><span class="lr-label">Date:</span> <span class="lr-val">{{ $lr->lr_date->format('d/m/Y h:i A') }}</span></td>
        <td colspan="2"><span class="lr-label">Issuing Branch:</span> <span class="lr-val">{{ $lr->issuing_branch ?? 'PUNE' }}</span></td>
    </tr>

    {{-- Consignor Copy / Barcode / Booked At --}}
    <tr>
        <td colspan="2" class="lr-center lr-bold" style="background:#f9f9f9; font-size:10px;">CONSIGNOR COPY</td>
        <td colspan="4" class="lr-center" style="padding:10px;">
            <div class="lr-barcode">{!! $barcodeSvg !!}</div>
            <div class="lr-small lr-bold" style="margin-top:3px; letter-spacing:1.5px;">{{ $lr->lr_number }}</div>
        </td>
        <td colspan="2" class="lr-center lr-bold" style="background:#f9f9f9; color:#b00; font-size:10px;">BOOKED AT {{ strtoupper(str_replace('_', ' ', $lr->booked_at_risk ?? 'OWNER RISK')) }}</td>
    </tr>

    {{-- Consignor & Consignee --}}
    <tr>
        <td colspan="4" style="padding:10px;">
            <div class="lr-label" style="margin-bottom:4px;">Consignor's Name and Address:-</div>
            <div class="lr-bold" style="font-size:12px; margin-bottom:3px;">{{ $lr->consignor_name }}</div>
            <div class="lr-small" style="line-height:1.5;">{{ $lr->consignor_address }}</div>
        </td>
        <td colspan="4" style="padding:10px;">
            <div class="lr-label" style="margin-bottom:4px;">Consignee's Name and Address:-</div>
            <div class="lr-bold" style="font-size:12px; margin-bottom:3px;">{{ $lr->consignee_name }}</div>
            <div class="lr-small" style="line-height:1.5;">{{ $lr->consignee_address }}</div>
        </td>
    </tr>

    {{-- GST & Mob --}}
    <tr>
        <td colspan="2"><span class="lr-label">GST NO:</span> <span class="lr-val" style="font-size:9px;">{{ $lr->consignor_gst ?? '' }}</span></td>
        <td colspan="2"><span class="lr-label">Mob No:</span> <span class="lr-val">{{ $lr->consignor_phone ?? '' }}</span></td>
        <td colspan="2"><span class="lr-label">GST NO:</span> <span class="lr-val" style="font-size:9px;">{{ $lr->consignee_gst ?? '' }}</span></td>
        <td colspan="2"><span class="lr-label">Mob No:</span> <span class="lr-val">{{ $lr->consignee_phone ?? '' }}</span></td>
    </tr>

    {{-- E-Way / FTL PTL / Inv --}}
    <tr>
        <td colspan="2"><span class="lr-label">E-way Bill No:</span> <span class="lr-val">{{ $lr->e_way_bill_no ?? '' }}</span></td>
        <td class="lr-center"><span class="lr-label">FTL</span> <span class="lr-tick">[{!! $lr->shipment_type === 'FTL' ? '✓' : '&nbsp;' !!}]</span></td>
        <td class="lr-center"><span class="lr-label">PTL</span> <span class="lr-tick">[{!! $lr->shipment_type === 'PTL' ? '✓' : '&nbsp;' !!}]</span></td>
        <td colspan="2"><span class="lr-label">Inv No:</span> <span class="lr-val">{{ $lr->invoice_number ?? '' }}</span></td>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2"><span class="lr-label">E-way Bill Date:</span> <span class="lr-val">{{ optional($lr->e_way_bill_date)->format('d/m/Y') }}</span></td>
        <td colspan="2"><span class="lr-label">Inv Date:</span> <span class="lr-val">{{ $lr->lr_date->format('d/m/Y') }}</span></td>
        <td colspan="2"><span class="lr-label">Inv Value:</span> <span class="lr-val">{{ $lr->invoice_value ? number_format($lr->invoice_value, 0) : '0' }}</span></td>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2"><span class="lr-label">E-way Expiry Date:</span> <span class="lr-val">{{ optional($lr->e_way_bill_expiry)->format('d/m/Y') }}</span></td>
        <td colspan="4">
            <span class="lr-label">GST PAYABLE BY</span>&nbsp;
            Consignor <span class="lr-tick">[{!! $lr->gst_payable_by === 'consignor' ? '✓' : '&nbsp;' !!}]</span>&nbsp;
            Consignee <span class="lr-tick">[{!! $lr->gst_payable_by === 'consignee' ? '✓' : '&nbsp;' !!}]</span>&nbsp;
            Transport <span class="lr-tick">[{!! $lr->gst_payable_by === 'transport' ? '✓' : '&nbsp;' !!}]</span>
        </td>
        <td colspan="2" class="lr-bold">BILLING TYPE: {{ $lr->billing_type ?? '' }} <span class="lr-tick">[{!! $lr->billing_type ? '✓' : '&nbsp;' !!}]</span></td>
    </tr>

    {{-- Vehicle --}}
    <tr>
        <td colspan="2"><span class="lr-label">Vehicle No</span><br><span class="lr-val" style="font-size:12px;">{{ $lr->vehicle_number ?? '' }}</span></td>
        <td colspan="2" class="lr-label">Expected Collection Date</td>
        <td colspan="2" class="lr-val lr-small">{{ optional($lr->expected_collection_date)->format('d/m/Y H:i') }}</td>
        <td><span class="lr-label">Driver Name:</span><span class="lr-val">{{ $lr->driver_name ?? '' }}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td class="lr-label lr-small">Vehicle In at Origin</td>
        <td class="lr-label lr-small">Vehicle Out at Origin</td>
        <td colspan="2" class="lr-val lr-small">{{ optional($lr->vehicle_out_origin)->format('d/m/Y H:i') }}</td>
        <td><span class="lr-label">Driver No:</span> <span class="lr-val">{{ $lr->driver_phone ?? '' }}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"><span class="lr-label">Vehicle Type</span><br><span class="lr-val">{{ $lr->vehicle_type ?? '' }}</span></td>
        <td colspan="2" class="lr-label">Expected Delivery Date & Time</td>
        <td colspan="2" class="lr-val lr-small">{{ optional($lr->expected_delivery_date)->format('d/m/Y H:i') }}</td>
        <td><span class="lr-label">Movement Type:</span> <span class="lr-val">{{ $lr->movement_type ?? 'INBOUND' }}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td class="lr-label lr-small">Vehicle In at Destination</td>
        <td class="lr-label lr-small">Vehicle Out at Destination</td>
        <td colspan="2" class="lr-val lr-small">{{ optional($lr->vehicle_out_destination)->format('d/m/Y H:i') }}</td>
        <td><span class="lr-label">Service Type:</span> <span class="lr-val">{{ $lr->service_type ?? 'NORMAL' }}</span></td>
        <td></td>
    </tr>

    {{-- Goods Header --}}
    <tr class="lr-section-head">
        <td>Total Packages</td>
        <td>Package Type</td>
        <td>Length</td>
        <td>Width</td>
        <td>Height</td>
        <td>Volume</td>
        <td>Actual Weight</td>
        <td>Chargeable Weight</td>
    </tr>
    <tr>
        <td class="lr-center lr-bold" style="font-size:16px;">{{ $lr->no_of_packages }}</td>
        <td class="lr-center lr-val">{{ $lr->package_type ?? 'PACKAGES' }}</td>
        <td class="lr-center lr-val">{{ $lr->length_cm ? number_format($lr->length_cm, 0) : '' }}</td>
        <td class="lr-center lr-val">{{ $lr->width_cm ? number_format($lr->width_cm, 0) : '' }}</td>
        <td class="lr-center lr-val">{{ $lr->height_cm ? number_format($lr->height_cm, 0) : '' }}</td>
        <td class="lr-center lr-val">{{ $lr->volume_cbm ? number_format($lr->volume_cbm, 4) : '' }}</td>
        <td class="lr-center lr-val">{{ number_format($lr->actual_weight_kg, 2) }}</td>
        <td class="lr-center lr-val">{{ $lr->charged_weight_kg ? number_format($lr->charged_weight_kg, 2) : '' }}</td>
    </tr>

    {{-- Description --}}
    <tr>
        <td colspan="8" style="padding:10px;">
            <span class="lr-bold">Said to Contain (Description) :</span> {{ $lr->description_of_goods ?? 'NA' }}
        </td>
    </tr>

    {{-- Remarks / Insurance / Notice --}}
    <tr>
        <td colspan="3" style="padding:10px; min-height:100px;">
            <div class="lr-bold" style="margin-bottom:5px;">Remarks:</div>
            <div class="lr-small">{{ $lr->remarks ?? '' }}</div>
        </td>
        <td colspan="2" style="padding:8px;">
            <div class="lr-bold lr-small" style="margin-bottom:4px;">INSURANCE</div>
            <div class="lr-xsmall" style="line-height:1.6;">
                The Consignor has stated that he has insured the consignment with /not insured the consignment.<br>
                Company _______________<br>
                Policy No _____ Date _____<br>
                Amount--- Risk--- Code No---
            </div>
        </td>
        <td colspan="3" style="padding:8px;">
            <div class="lr-bold lr-small" style="margin-bottom:4px;">NOTICE</div>
            <div class="lr-xsmall" style="line-height:1.6;">
                The Consignment covered by this Lorry Receipt shall be stored at the destination under the control of the transport operator and shall be delivered to or to the Order of the Consignee Bank whose name is mentioned in the Lorry Receipt. It will under no circumstances be delivered to anyone without the written authority from the Consignee bank or its order endorsed on the Consignee.
            </div>
        </td>
    </tr>

    {{-- Caution / Signature / Receiver --}}
    <tr>
        <td colspan="3" style="padding:10px;">
            <div class="lr-bold lr-small" style="text-decoration:underline; margin-bottom:5px;">Caution</div>
            <div class="lr-xsmall" style="line-height:1.6;">
                This consignment will not be detained, diverted, re-routed or re-booked without Consignee Bank's written permission will be delivered at the destination.
            </div>
        </td>
        <td colspan="2" style="padding:10px;">
            <div class="lr-xsmall" style="line-height:1.6;">I Hereby agree to the terms & conditions printed overleaf</div>
            <div class="lr-sig-line" style="margin-top:25px;"></div>
            <div class="lr-center lr-bold lr-small">Consignor's Signature</div>
        </td>
        <td colspan="3" style="padding:10px;">
            <div class="lr-bold lr-small">Receiver's Name :</div>
            <div class="lr-small" style="margin-top:8px;">Contact No :</div>
            <div class="lr-small" style="margin-top:8px;">Date & Time :</div>
            <div class="lr-small" style="margin-top:8px;">Stamp :</div>
            <div class="lr-right lr-bold lr-small" style="margin-top:12px;">Sign :</div>
        </td>
    </tr>

    {{-- Footer --}}
    <tr>
        <td colspan="8" class="lr-footer">All Disputes Subject to Pune Jurisdiction Only</td>
    </tr>

</table>
</div>

{{-- Charges Summary (below the LR document, for admin reference) --}}
<div class="max-w-[900px] mx-auto mt-6 no-print">
    <div class="admin-card">
        <div class="admin-card-header">
            <div class="flex items-center gap-2"><i class="fas fa-rupee-sign text-violet-500"></i><h3 class="font-bold text-slate-800 text-sm">Charges Summary</h3></div>
        </div>
        <div class="admin-card-body">
            <div class="grid grid-cols-2 sm:grid-cols-5 gap-4 text-center">
                <div><div class="text-xs text-slate-400 font-semibold uppercase">Freight</div><div class="text-lg font-bold text-slate-800">₹{{ number_format($lr->freight_charges, 2) }}</div></div>
                <div><div class="text-xs text-slate-400 font-semibold uppercase">Surcharges</div><div class="text-lg font-bold text-slate-800">₹{{ number_format($lr->surcharges ?? 0, 2) }}</div></div>
                <div><div class="text-xs text-slate-400 font-semibold uppercase">GST ({{ $lr->gst_percent }}%)</div><div class="text-lg font-bold text-slate-800">₹{{ number_format($lr->gst_amount, 2) }}</div></div>
                <div><div class="text-xs text-slate-400 font-semibold uppercase">Payment</div><div class="text-lg font-bold text-slate-800">{{ strtoupper(str_replace('_', ' ', $lr->payment_mode)) }}</div></div>
                <div><div class="text-xs text-slate-400 font-semibold uppercase">Total</div><div class="text-2xl font-extrabold text-sky-600">₹{{ number_format($lr->total_amount, 2) }}</div></div>
            </div>
        </div>
    </div>
</div>
@endsection
