<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quotation {{ $doc['quote_number'] }}</title>
    <style>
        @page { margin: 18px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 10.5px; margin: 0; }
        .sheet { border: 1px solid #dbe3ef; }
        .brand-top { height: 8px; background: #0f172a; }
        .brand-bar { height: 6px; background: #f97316; }
        .header {
            background: #0b3f67;
            color: #ffffff;
            padding: 14px 16px 12px;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: top; }
        .logo-box {
            display: inline-block;
            background: #ffffff;
            border-radius: 8px;
            width: 190px;
            padding: 10px;
            border: 1px solid #dbeafe;
            text-align: center;
        }
        .logo-img {
            width: 116px;
            height: 50px;
            display: block;
            margin: 0 auto;
        }
        .tagline { margin: 2px 0 0; font-size: 9px; color: #dbeafe; }
        .contactline { margin: 2px 0 0; font-size: 8.6px; color: #bfdbfe; }
        .header-meta { text-align: right; font-size: 10px; }
        .doc-badge {
            display: inline-block;
            background: #124f7c;
            border: 1px solid #93c5fd;
            padding: 4px 9px;
            border-radius: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }
        .section { padding: 10px 12px; }
        .panel {
            border: 1px solid #d6e1ef;
            border-radius: 10px;
            margin-top: 9px;
            overflow: hidden;
            background: #ffffff;
        }
        .panel-title {
            padding: 7px 10px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.45px;
            color: #0b4a6f;
            background: #eaf4ff;
            border-bottom: 1px solid #d6e1ef;
        }
        .grid-info { width: 100%; border-collapse: collapse; }
        .grid-info td { width: 50%; border: 1px solid #e4ebf5; padding: 7px; vertical-align: top; }
        .label { font-size: 9px; text-transform: uppercase; color: #64748b; display: block; margin-bottom: 2px; }
        .value { font-size: 10.5px; color: #0f172a; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #d6e1ef; padding: 7px; }
        table.data th { background: #f0f7ff; text-align: left; font-size: 9.5px; text-transform: uppercase; color: #0b4a6f; }
        .price { text-align: right; }
        .total-row th { background: #eaf4ff; color: #0b4a6f; }
        .grand-row th { background: #0b4a6f; color: #ffffff; }
        .feature-chip {
            display: inline-block;
            border: 1px solid #d1e7ff;
            border-radius: 30px;
            padding: 4px 8px;
            margin: 3px 4px 0 0;
            font-size: 9.5px;
            color: #0b4a6f;
            background: #f1f8ff;
        }
        .signature-wrap { margin-top: 10px; }
        .signature-table { width: 100%; border-collapse: collapse; }
        .signature-table td { width: 50%; vertical-align: top; padding-top: 8px; }
        .sign-box {
            border-top: 1px dashed #94a3b8;
            width: 85%;
            padding-top: 6px;
            font-size: 9px;
            color: #334155;
        }
        .footer {
            margin-top: 10px;
            padding: 8px 12px 10px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
            font-size: 8.8px;
            color: #334155;
        }
    </style>
</head>
<body>
    @php
        $logoPath = public_path('assets/images/logo/agc-logo-pdf.svg');
        $logoData = null;
        if (file_exists($logoPath)) {
            $logoData = 'data:image/svg+xml;base64,' . base64_encode((string) file_get_contents($logoPath));
        }
    @endphp

    <div class="sheet">
        <div class="brand-top"></div>
        <header class="header">
            <table class="header-table">
                <tr>
                    <td style="width: 42%;">
                        @if($logoData)
                            <span class="logo-box">
                                <img src="{{ $logoData }}" alt="AGC Xpress" class="logo-img">
                            </span>
                        @endif
                        <p class="tagline">Precision Cargo Infrastructure | End-to-End Logistics Solutions</p>
                        <p class="contactline">Chakan, Pune | +91-90000-00000 | info@agcxpress.com</p>
                    </td>
                    <td class="header-meta" style="width: 58%;">
                        <span class="doc-badge">Official Cargo Quotation</span><br>
                        <strong>Quote No:</strong> {{ $doc['quote_number'] }}<br>
                        <strong>Date:</strong> {{ $doc['prepared_at'] }}<br>
                        <strong>Prepared By:</strong> {{ $doc['prepared_by'] }}
                    </td>
                </tr>
            </table>
        </header>
        <div class="brand-bar"></div>

        <div class="section">
            <div class="panel">
                <div class="panel-title">Client and Contact Profile</div>
                <table class="grid-info">
                    <tr>
                        <td>
                            <span class="label">Client Company</span>
                            <span class="value">{{ $doc['client']['company_name'] }}</span>
                        </td>
                        <td>
                            <span class="label">Attention</span>
                            <span class="value">{{ $doc['client']['attention_name'] }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <span class="label">Email</span>
                            <span class="value">{{ $doc['client']['client_email'] ?? '-' }}</span>
                        </td>
                        <td>
                            <span class="label">Phone</span>
                            <span class="value">{{ $doc['client']['client_phone'] ?? '-' }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="panel">
                <div class="panel-title">Movement Scope</div>
                <table class="data">
                    <tr>
                        <th>Service</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Cargo Type</th>
                    </tr>
                    <tr>
                        <td>{{ $doc['movement']['service_type'] }}</td>
                        <td>{{ $doc['movement']['origin'] }}</td>
                        <td>{{ $doc['movement']['destination'] }}</td>
                        <td>{{ $doc['movement']['cargo_type'] }}</td>
                    </tr>
                    <tr>
                        <th>Weight</th>
                        <th>Volume</th>
                        <th>Monthly Volume</th>
                        <th>Transit Commitment</th>
                    </tr>
                    <tr>
                        <td>{{ number_format((float) $doc['movement']['estimated_weight_kg'], 2) }} kg</td>
                        <td>{{ $doc['movement']['estimated_volume_cft'] !== null ? number_format((float) $doc['movement']['estimated_volume_cft'], 2) . ' cft' : '-' }}</td>
                        <td>{{ $doc['movement']['monthly_volume'] ?? '-' }}</td>
                        <td>{{ $doc['movement']['transit_commitment'] }}</td>
                    </tr>
                </table>
            </div>

            <div class="panel">
                <div class="panel-title">Commercial Summary</div>
                <table class="data">
                    <tr><th>Component</th><th class="price">Amount (INR)</th></tr>
                    <tr><td>Base Freight</td><td class="price">{{ number_format($doc['pricing']['base_freight'], 2) }}</td></tr>
                    <tr><td>Fuel Surcharge</td><td class="price">{{ number_format($doc['pricing']['fuel_surcharge'], 2) }}</td></tr>
                    <tr><td>Handling Charges</td><td class="price">{{ number_format($doc['pricing']['handling_charges'], 2) }}</td></tr>
                    <tr><td>Other Charges</td><td class="price">{{ number_format($doc['pricing']['other_charges'], 2) }}</td></tr>
                    <tr><td>Discount</td><td class="price">-{{ number_format($doc['pricing']['discount_amount'], 2) }}</td></tr>
                    <tr class="total-row"><th>Sub Total</th><th class="price">{{ number_format($doc['pricing']['sub_total'], 2) }}</th></tr>
                    <tr><td>GST ({{ number_format($doc['pricing']['gst_percent'], 2) }}%)</td><td class="price">{{ number_format($doc['pricing']['gst_amount'], 2) }}</td></tr>
                    <tr class="grand-row"><th>Grand Total</th><th class="price">{{ number_format($doc['pricing']['grand_total'], 2) }}</th></tr>
                </table>
            </div>

            <div class="panel">
                <div class="panel-title">AGC Value Added Features</div>
                <div style="padding: 8px 10px;">
                    @forelse($doc['features'] as $feature)
                        <span class="feature-chip">{{ $feature }}</span>
                    @empty
                        <span class="value">Standard AGC cargo features included as per service scope.</span>
                    @endforelse
                </div>
            </div>

            <div class="panel">
                <div class="panel-title">Commercial Terms and Notes</div>
                <table class="grid-info">
                    <tr>
                        <td>
                            <span class="label">Quotation Validity</span>
                            <span class="value">{{ $doc['commercial']['valid_until'] }}</span>
                        </td>
                        <td>
                            <span class="label">Payment Terms</span>
                            <span class="value">{{ $doc['commercial']['payment_terms'] }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td colspan="2">
                            <span class="label">Notes</span>
                            <span class="value">{{ $doc['commercial']['notes'] ?? 'Subject to route validation, handling category, and final operational feasibility.' }}</span>
                        </td>
                    </tr>
                </table>
            </div>

            <div class="signature-wrap">
                <table class="signature-table">
                    <tr>
                        <td>
                            <div class="sign-box">
                                Authorized Signatory<br>
                                AGC Xpress Commercial Desk
                            </div>
                        </td>
                        <td align="right">
                            <div class="sign-box" style="margin-left: auto; text-align: left;">
                                Accepted By<br>
                                {{ $doc['client']['company_name'] }}
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            AGC Xpress, Chakan Pune, Maharashtra | +91-90000-00000 | info@agcxpress.com | GSTIN 27ABCDE1234F1Z5 | CIN AGCXPRESS-LOG-IND
        </div>
    </div>
</body>
</html>
