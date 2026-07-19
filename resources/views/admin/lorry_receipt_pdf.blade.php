<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>LR {{ $lr->lr_number }}</title>
    <style>
        @page { margin: 10mm 10mm 10mm 10mm; size: A4 portrait; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; margin: 0; padding: 0; }
        table { border-collapse: collapse; width: 100%; }
        td, th { border: 1px solid #333; padding: 4px 6px; vertical-align: top; }
        .no-border { border: none; }
        .no-border td, .no-border th { border: none; }
        .bold { font-weight: 700; }
        .center { text-align: center; }
        .right { text-align: right; }
        .small { font-size: 8px; }
        .xsmall { font-size: 7px; }
        .label { font-size: 8px; color: #333; font-weight: 700; }
        .val { font-size: 10px; font-weight: 600; }
        .header-cell { background: #f5f5f5; }
        .section-head { background: #eee; font-weight: 700; font-size: 9px; text-transform: uppercase; letter-spacing: 0.03em; }
        .tick { font-family: DejaVu Sans; }
        .barcode-img { height: 48px; }
        .sig-line { border-bottom: 1px dashed #666; height: 30px; margin-bottom: 3px; }
        .footer-note { font-size: 8px; color: #444; text-align: center; padding: 6px; border-top: 2px solid #333; font-weight: 700; }
    </style>
</head>
<body>

{{-- ====== MAIN OUTER TABLE ====== --}}
<table style="border: 2px solid #111;">

    {{-- ROW 1: Company Header --}}
    <tr>
        <td colspan="8" style="border-bottom: 2px solid #111; padding: 8px 10px;">
            <table class="no-border" style="width: 100%;">
                <tr>
                    <td class="no-border" style="width: 50%;">
                        @if(!empty($logoDataUri))
                            <img src="{{ $logoDataUri }}" alt="Logo" style="width: 160px; margin-bottom: 3px;"><br>
                        @endif
                        <div style="font-size: 14px; font-weight: 700; margin-bottom: 2px;">AGC Xpress Logistics Pvt. Ltd.</div>
                        <div class="small" style="line-height: 1.5; color: #333;">
                            Head Office: Office No. 405/A, Barcode, Haveli, Pune, Pimpri Chinchwad (M Corp.), 412105<br>
                            Email: info@agcxpress.com | Phone: +91 7756953765<br>
                            GSTIN/UIN: 27ABECA9411H1ZP<br>
                            State Name: Maharashtra State Code: 27
                        </div>
                    </td>
                    <td class="no-border" style="width: 50%; text-align: right; vertical-align: top;">
                        <div style="font-size: 9px; font-weight: 700; border: 1px solid #333; display: inline-block; padding: 3px 8px; margin-bottom: 4px;">Non Negotiable Goods Consignment Note</div>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    {{-- ROW 2: GST / PAN / Customer Ref / LR No --}}
    <tr>
        <td colspan="2" class="label">GST NO: <span class="val">27ABECA9411H1ZP</span></td>
        <td colspan="2" class="label">PAN NO: <span class="val">ABECA9411H</span></td>
        <td colspan="2" class="label">Customer Ref.No.: <span class="val">{{ $lr->customer_ref_no ?? '' }}</span></td>
        <td colspan="2" class="bold" style="background: #eee; font-size: 11px;">LR No: <span style="color: #b00;">{{ $lr->lr_number }}</span></td>
    </tr>

    {{-- ROW 3: From / To / Date / Issuing Branch --}}
    <tr>
        <td colspan="2" class="label">From: <span class="val">{{ $lr->origin }}</span></td>
        <td colspan="2" class="label">To: <span class="val">{{ $lr->destination }}</span></td>
        <td colspan="2" class="label">Date: <span class="val">{{ $lr->lr_date->format('d/m/Y h:i A') }}</span></td>
        <td colspan="2" class="label">Issuing Branch: <span class="val">{{ $lr->issuing_branch ?? 'PUNE' }}</span></td>
    </tr>

    {{-- ROW 4: Consignor Copy / Barcode / Booked At --}}
    <tr>
        <td colspan="2" class="center bold" style="font-size: 9px; background: #f9f9f9;">CONSIGNOR COPY</td>
        <td colspan="4" class="center" style="padding: 6px;">
            @if(!empty($barcodeDataUri))
                <img src="{{ $barcodeDataUri }}" alt="Barcode" class="barcode-img"><br>
            @endif
            <div class="small bold" style="margin-top: 2px; letter-spacing: 1px;">{{ $lr->lr_number }}</div>
        </td>
        <td colspan="2" class="center bold" style="font-size: 9px; background: #f9f9f9; color: #b00;">BOOKED AT {{ strtoupper(str_replace('_', ' ', $lr->booked_at_risk ?? 'OWNER RISK')) }}</td>
    </tr>

    {{-- ROW 5: Consignor & Consignee --}}
    <tr>
        <td colspan="4" style="padding: 8px;">
            <div class="label" style="margin-bottom: 3px;">Consignor's Name and Address:-</div>
            <div class="bold" style="font-size: 11px; margin-bottom: 2px;">{{ $lr->consignor_name }}</div>
            <div class="small">{{ $lr->consignor_address }}</div>
        </td>
        <td colspan="4" style="padding: 8px;">
            <div class="label" style="margin-bottom: 3px;">Consignee's Name and Address:-</div>
            <div class="bold" style="font-size: 11px; margin-bottom: 2px;">{{ $lr->consignee_name }}</div>
            <div class="small">{{ $lr->consignee_address }}</div>
        </td>
    </tr>

    {{-- ROW 6: GST & Mob for both parties --}}
    <tr>
        <td colspan="2" class="label">GST NO: <span class="val small">{{ $lr->consignor_gst ?? '' }}</span></td>
        <td colspan="2" class="label">Mob No: <span class="val">{{ $lr->consignor_phone ?? '' }}</span></td>
        <td colspan="2" class="label">GST NO: <span class="val small">{{ $lr->consignee_gst ?? '' }}</span></td>
        <td colspan="2" class="label">Mob No: <span class="val">{{ $lr->consignee_phone ?? '' }}</span></td>
    </tr>

    {{-- ROW 7: E-way Bill / FTL-PTL / Inv No --}}
    <tr>
        <td colspan="2" class="label">E-way Bill No: <span class="val">{{ $lr->e_way_bill_no ?? '' }}</span></td>
        <td class="label center">FTL <span class="tick">[{!! $lr->shipment_type === 'FTL' ? '✓' : '&nbsp;' !!}]</span></td>
        <td class="label center">PTL <span class="tick">[{!! $lr->shipment_type === 'PTL' ? '✓' : '&nbsp;' !!}]</span></td>
        <td colspan="2" class="label">Inv No: <span class="val">{{ $lr->invoice_number ?? '' }}</span></td>
        <td colspan="2" class="label"></td>
    </tr>

    {{-- ROW 8: E-way dates / Inv Date / Inv Value --}}
    <tr>
        <td colspan="2" class="label">E-way Bill Date: <span class="val">{{ optional($lr->e_way_bill_date)->format('d/m/Y') }}</span></td>
        <td colspan="2" class="label">Inv Date: <span class="val">{{ $lr->lr_date->format('d/m/Y') }}</span></td>
        <td colspan="2" class="label">Inv Value: <span class="val">{{ $lr->invoice_value ? number_format($lr->invoice_value, 0) : '0' }}</span></td>
        <td colspan="2"></td>
    </tr>

    {{-- ROW 9: E-way Expiry / GST Payable / Billing Type --}}
    <tr>
        <td colspan="2" class="label">E-way Expiry Date: <span class="val">{{ optional($lr->e_way_bill_expiry)->format('d/m/Y') }}</span></td>
        <td colspan="4" class="label">
            GST PAYABLE BY&nbsp;&nbsp;
            Consignor <span class="tick">[{!! $lr->gst_payable_by === 'consignor' ? '✓' : '&nbsp;' !!}]</span>&nbsp;
            Consignee <span class="tick">[{!! $lr->gst_payable_by === 'consignee' ? '✓' : '&nbsp;' !!}]</span>&nbsp;
            Transport <span class="tick">[{!! $lr->gst_payable_by === 'transport' ? '✓' : '&nbsp;' !!}]</span>
        </td>
        <td colspan="2" class="bold">BILLING TYPE: {{ $lr->billing_type ?? '' }} <span class="tick">[{!! $lr->billing_type ? '✓' : '&nbsp;' !!}]</span></td>
    </tr>

    {{-- ROW 10-11: Vehicle Info --}}
    <tr>
        <td colspan="2" class="label">Vehicle No <span class="val" style="display:block;">{{ $lr->vehicle_number ?? '' }}</span></td>
        <td colspan="2" class="label">Expected Collection Date</td>
        <td colspan="2" class="val small">{{ optional($lr->expected_collection_date)->format('d/m/Y H:i') }}</td>
        <td class="label">Driver Name: <span class="val">{{ $lr->driver_name ?? '' }}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td class="label small">Vehicle In at Origin</td>
        <td class="label small">Vehicle Out at Origin</td>
        <td colspan="2" class="val small">{{ optional($lr->vehicle_out_origin)->format('d/m/Y H:i') }}</td>
        <td class="label">Driver No: <span class="val">{{ $lr->driver_phone ?? '' }}</span></td>
        <td></td>
    </tr>

    {{-- ROW 12-13: Vehicle Type / Delivery --}}
    <tr>
        <td colspan="2" class="label">Vehicle Type <span class="val" style="display:block;">{{ $lr->vehicle_type ?? '' }}</span></td>
        <td colspan="2" class="label">Expected Delivery Date & Time</td>
        <td colspan="2" class="val small">{{ optional($lr->expected_delivery_date)->format('d/m/Y H:i') }}</td>
        <td class="label">Movement Type: <span class="val">{{ $lr->movement_type ?? 'INBOUND' }}</span></td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td class="label small">Vehicle In at Destination</td>
        <td class="label small">Vehicle Out at Destination</td>
        <td colspan="2" class="val small">{{ optional($lr->vehicle_out_destination)->format('d/m/Y H:i') }}</td>
        <td class="label">Service Type: <span class="val">{{ $lr->service_type ?? 'NORMAL' }}</span></td>
        <td></td>
    </tr>

    {{-- ROW 14: Goods Header --}}
    <tr class="section-head">
        <td>Total Packages</td>
        <td>Package Type</td>
        <td>Length</td>
        <td>Width</td>
        <td>Height</td>
        <td>Volume</td>
        <td>Actual Weight</td>
        <td>Chargeable Weight</td>
    </tr>

    {{-- ROW 15: Goods Data --}}
    <tr>
        <td class="center bold" style="font-size: 14px;">{{ $lr->no_of_packages }}</td>
        <td class="center val">{{ $lr->package_type ?? 'PACKAGES' }}</td>
        <td class="center val">{{ $lr->length_cm ? number_format($lr->length_cm, 0) : '' }}</td>
        <td class="center val">{{ $lr->width_cm ? number_format($lr->width_cm, 0) : '' }}</td>
        <td class="center val">{{ $lr->height_cm ? number_format($lr->height_cm, 0) : '' }}</td>
        <td class="center val">{{ $lr->volume_cbm ? number_format($lr->volume_cbm, 4) : '' }}</td>
        <td class="center val">{{ number_format($lr->actual_weight_kg, 2) }}</td>
        <td class="center val">{{ $lr->charged_weight_kg ? number_format($lr->charged_weight_kg, 2) : '' }}</td>
    </tr>

    {{-- ROW 16: Description --}}
    <tr>
        <td colspan="8" style="padding: 8px;">
            <span class="bold">Said to Contain (Description) :</span> {{ $lr->description_of_goods ?? 'NA' }}
        </td>
    </tr>

    {{-- ROW 17: Remarks / Insurance / Notice --}}
    <tr>
        <td colspan="3" style="padding: 8px; vertical-align: top; min-height: 80px;">
            <div class="bold" style="margin-bottom: 4px;">Remarks:</div>
            <div class="small">{{ $lr->remarks ?? '' }}</div>
        </td>
        <td colspan="2" style="padding: 6px; vertical-align: top;">
            <div class="bold small" style="margin-bottom: 3px;">INSURANCE</div>
            <div class="xsmall" style="line-height: 1.5;">
                The Consignor has stated that he has
                insured the consignment with /not insured
                the consignment.<br>
                Company _______________<br>
                Policy No _____ Date _____<br>
                Amount--- Risk--- Code No---
            </div>
        </td>
        <td colspan="3" style="padding: 6px; vertical-align: top;">
            <div class="bold small" style="margin-bottom: 3px;">NOTICE</div>
            <div class="xsmall" style="line-height: 1.5;">
                The Consignment covered by this Lorry
                Receipt shall be stored at the
                destination under the control of the
                transport operator and shall be
                delivered to or to the Order of the
                Consignee Bank whose name is
                mentioned in the Lorry Receipt. It will
                under no circumstances be delivered to
                anyone without the written authority
                from the Consignee bank or its order
                endorsed on the Consignee.
            </div>
        </td>
    </tr>

    {{-- ROW 18: Caution / Signature / Receiver --}}
    <tr>
        <td colspan="3" style="padding: 8px; vertical-align: top;">
            <div class="bold small" style="margin-bottom: 4px; text-decoration: underline;">Caution</div>
            <div class="xsmall" style="line-height: 1.5;">
                This consignment will not be detained, diverted, re-routed or re-booked without
                Consignee Bank's written permission will be delivered at the destination.
            </div>
        </td>
        <td colspan="2" style="padding: 8px; vertical-align: top;">
            <div class="xsmall" style="line-height: 1.5;">
                I Hereby agree to the terms & conditions
                printed overleaf
            </div>
            <div class="sig-line" style="margin-top: 20px;"></div>
            <div class="center bold small">Consignor's Signature</div>
        </td>
        <td colspan="3" style="padding: 8px; vertical-align: top;">
            <div class="bold small">Receiver's Name :</div>
            <div class="small" style="margin-top: 6px;">Contact No :</div>
            <div class="small" style="margin-top: 6px;">Date & Time :</div>
            <div class="small" style="margin-top: 6px;">Stamp :</div>
            <div class="right bold small" style="margin-top: 10px;">Sign :</div>
        </td>
    </tr>

    {{-- FOOTER --}}
    <tr>
        <td colspan="8" class="footer-note">
            All Disputes Subject to Pune Jurisdiction Only
        </td>
    </tr>

</table>

<div style="text-align: center; font-size: 7px; color: #999; margin-top: 6px;">
    Generated on {{ now()->format('d M Y, h:i A') }} | AGC Xpress Logistics Pvt. Ltd. | www.agcxpress.com
</div>

</body>
</html>
