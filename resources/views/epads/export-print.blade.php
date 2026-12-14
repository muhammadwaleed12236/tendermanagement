<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>e-PADS Procurement Records Report</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', system-ui, sans-serif; box-sizing: border-box; font-style: normal; }
        @page { size: A4 landscape; margin: 12mm; }
        body { margin: 0; padding: 20px; background: #FFFFFF; color: #111827; font-size: 11px; }
        .top { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #0052B4; padding-bottom: 10px; margin-bottom: 14px; }
        .title { font-size: 18px; font-weight: 800; color: #003A9B; margin: 0; }
        .sub { font-size: 11px; color: #475569; margin: 3px 0 0; }
        .meta { text-align: right; font-size: 10.5px; color: #334155; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #E3F2FD; color: #111827; font-weight: 700; padding: 6px; border: 1px solid #94A3B8; text-align: center; }
        td { padding: 6px; border: 1px solid #CBD5E1; vertical-align: middle; }
        .tfoot td { background: #EFF6FF; font-weight: 800; }
        .no-print { margin-bottom: 12px; display: flex; gap: 8px; }
        .btn { padding: 7px 14px; border-radius: 6px; font-size: 12px; font-weight: 700; cursor: pointer; text-decoration: none; border: 1px solid #CBD5E1; background: #fff; color: #111; }
        .btn-blue { background: #0052B4; color: #fff; border-color: #0052B4; }
        @media print { .no-print { display: none !important; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="btn btn-blue" onclick="window.print()">Print / Save PDF</button>
        <a href="{{ route('epads.index') }}" class="btn">Back to List</a>
    </div>

    <div class="top">
        <div>
            <h1 class="title">e-PADS Procurement Records — Summary Report</h1>
            <p class="sub">Al-Madina Enterprises — Tender Management ERP (Filtered Export)</p>
        </div>
        <div class="meta">
            <div><strong>Printed On:</strong> {{ $printedAt }} (PKT)</div>
            <div><strong>Printed By:</strong> {{ $printedBy }}</div>
            <div><strong>Total Matching Records:</strong> {{ $records->count() }}</div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>e-PADS Ref. / Bid ID</th>
                <th>Vendor Name</th>
                <th>Department Name</th>
                <th>Category</th>
                <th>Method</th>
                <th>Items / Work Description</th>
                <th>Bid Amount (PKR)</th>
                <th>Closing Date &amp; Time</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($records as $idx => $r)
                @php if (!$r->isDraft()) $grandTotal += (float)($r->budget ?? 0); @endphp
                <tr>
                    <td style="text-align:center;">{{ $idx + 1 }}</td>
                    <td style="text-align:center; font-weight:700;">{{ $r->displayRefNo() }}</td>
                    <td>{{ $r->vendor_name }}</td>
                    <td>{{ $r->department?->name ?: '—' }}</td>
                    <td style="text-align:center;">{{ $r->category ?: '—' }}</td>
                    <td style="text-align:center;">{{ $r->procurement_method ?: '—' }}</td>
                    <td>{{ $r->items_description ?: '—' }}</td>
                    <td style="text-align:right; font-weight:700;">{{ number_format((float)($r->budget ?? 0), 2) }}</td>
                    <td style="text-align:center;">{{ $r->displayClosingDate()?->format('d-M-Y h:i A') ?: '—' }}</td>
                    <td style="text-align:center; font-weight:700;">{{ $r->canonicalStatusLabel() }}</td>
                </tr>
            @endforeach
            <tr class="tfoot">
                <td colspan="7" style="text-align:right;">Total Bid Amount (Excl. Drafts):</td>
                <td style="text-align:right;">PKR {{ number_format($grandTotal, 2) }}</td>
                <td colspan="2"></td>
            </tr>
        </tbody>
    </table>

    @if(!empty($autoPrint))
        <script>window.addEventListener('load', () => { setTimeout(() => window.print(), 250); });</script>
    @endif
</body>
</html>
