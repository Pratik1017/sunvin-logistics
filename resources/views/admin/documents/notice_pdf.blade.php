<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notice {{ $doc['notice_number'] }}</title>
    <style>
        @page { margin: 16px; }
        body { font-family: DejaVu Sans, sans-serif; color: #0f172a; font-size: 10.5px; margin: 0; }
        .sheet { border: 1px solid #dbe3ef; position: relative; }
        .ribbon-top { height: 8px; background: #0f172a; }
        .ribbon-bottom { height: 6px; background: #f97316; }
        .letterhead {
            background: #0b3f67;
            color: #fff;
            padding: 14px 16px;
            position: relative;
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
            vertical-align: middle;
            text-align: center;
        }
        .logo-img {
            width: 116px;
            height: 50px;
            display: block;
            margin: 0 auto;
        }
        .sub { margin: 6px 0 0; font-size: 9px; color: #dbeafe; }
        .contactline { margin: 2px 0 0; font-size: 8.6px; color: #bfdbfe; }
        .priority {
            display: inline-block;
            border: 1px solid #93c5fd;
            border-radius: 16px;
            padding: 4px 10px;
            font-size: 9px;
            text-transform: uppercase;
            background: #124f7c;
            letter-spacing: 0.5px;
        }
        .meta {
            margin: 10px 12px 0;
            width: calc(100% - 24px);
            border-collapse: collapse;
            border: 1px solid #bfdbfe;
        }
        .meta td {
            padding: 7px;
            border: 1px solid #bfdbfe;
            background: #f0f9ff;
            vertical-align: top;
        }
        .notice-title {
            margin: 10px 12px 0;
            padding: 9px 10px;
            border-left: 4px solid #0284c7;
            background: #f8fafc;
            font-size: 15px;
            font-weight: 700;
            color: #0c4a6e;
        }
        .body {
            margin: 10px 12px 0;
            border: 1px solid #d6e1ef;
            border-radius: 8px;
            padding: 11px;
            line-height: 1.55;
            white-space: pre-line;
        }
        .points {
            margin: 10px 12px 0;
            border: 1px solid #fde68a;
            background: #fffbeb;
            border-radius: 8px;
            padding: 10px 12px;
        }
        .points h4 {
            margin: 0 0 7px;
            font-size: 10px;
            text-transform: uppercase;
            color: #92400e;
            letter-spacing: 0.45px;
        }
        .points ul { margin: 0; padding-left: 16px; }
        .points li { margin-bottom: 4px; }
        .copy-to {
            margin: 10px 12px 0;
            padding: 8px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #f8fafc;
        }
        .sign-row { margin: 14px 12px 0; }
        .sign {
            border-top: 1px dashed #94a3b8;
            padding-top: 8px;
            width: 48%;
            margin-left: auto;
            font-size: 9px;
        }
        .foot {
            margin-top: 14px;
            border-top: 1px solid #e2e8f0;
            padding: 8px 12px 10px;
            font-size: 8.8px;
            color: #475569;
            background: #f8fafc;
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
        <div class="ribbon-top"></div>
        <section class="letterhead">
            <table class="header-table">
                <tr>
                    <td style="width: 70%;">
                        @if($logoData)
                            <span class="logo-box"><img src="{{ $logoData }}" alt="AGC Xpress" class="logo-img"></span>
                        @endif
                        <p class="sub">Precision Cargo Infrastructure | Corporate Notice Communication</p>
                        <p class="contactline">Chakan, Pune | +91-90000-00000 | info@agcxpress.com | www.agcxpress.com</p>
                    </td>
                    <td style="width: 30%; text-align: right;">
                        <span class="priority">{{ $doc['priority'] }}</span>
                    </td>
                </tr>
            </table>
        </section>
        <div class="ribbon-bottom"></div>

        <table class="meta">
            <tr>
                <td><strong>Notice No:</strong> {{ $doc['notice_number'] }}</td>
                <td><strong>Date:</strong> {{ $doc['prepared_at'] }}</td>
                <td><strong>Effective:</strong> {{ $doc['effective_date'] }}</td>
            </tr>
            <tr>
                <td><strong>To:</strong> {{ $doc['notice_to'] }}</td>
                <td><strong>Department:</strong> {{ $doc['department'] }}</td>
                <td><strong>Reference:</strong> {{ $doc['reference'] ?? '-' }}</td>
            </tr>
        </table>

        <div class="notice-title">{{ $doc['title'] }}</div>

        <div class="body">{{ $doc['body'] }}</div>

        @if(!empty($doc['key_points']))
            <div class="points">
                <h4>Key Action Points</h4>
                <ul>
                    @foreach($doc['key_points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if(!empty($doc['copy_to']))
            <div class="copy-to"><strong>Copy To:</strong> {{ $doc['copy_to'] }}</div>
        @endif

        <div class="sign-row">
            <div class="sign">
                <strong>{{ $doc['signatory_name'] }}</strong><br>
                {{ $doc['signatory_designation'] }}<br>
                <span style="color:#64748b;">Prepared by {{ $doc['prepared_by'] }}</span>
            </div>
        </div>

        <div class="foot">
            Official AGC Xpress communication | AGC Xpress, Chakan Pune, Maharashtra | www.agcxpress.com | logistics@agcxpress.com
        </div>
    </div>
</body>
</html>
