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
        table { width: 100%; border-collapse: separate; border-spacing: 3px 3px; }
        .table-wrap { border: 1.5px solid #5B9BD5; border-radius: 12px; padding: 5px; background: #FFFFFF; }
        th { background: #E3F2FD; color: #111827; font-weight: 600; padding: 7px 6px; border: 1px solid #C5DDF7; border-radius: 6px; text-align: center; }
        td { padding: 6px; border: 1px solid #E3F2FD; border-radius: 5px; vertical-align: middle; font-weight: 400; }
        .tfoot td { background: #E3F2FD; font-weight: 700; border: 1px solid #C5DDF7; }
        .no-print { margin-bottom: 12px; display: flex; gap: 9px; align-items: center; }
        .btn { display: inline-flex; align-items: center; gap: 7px; height: 38px; padding: 0 15px; border-radius: 9px; font-size: 12.5px; font-weight: 700; cursor: pointer; text-decoration: none; border: 1.5px solid #CBD5E1; background: #fff; color: #0B2863; }
        .btn-pdf { height: 38px; padding: 0 15px; border-radius: 9px; border: 1.5px solid #EF4444; background: linear-gradient(180deg, #C81414 0%, #8E0B0B 100%); color: #FFFFFF; display: inline-flex; align-items: center; gap: 8px; font-size: 13px; font-weight: 700; cursor: pointer; }
        .btn-sep { width: 1.5px; height: 18px; background: rgba(255,255,255,0.72); border-radius: 1px; }
        @media print { .no-print { display: none !important; } body { padding: 0; } .table-wrap { border-color: #94A3B8; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="btn-pdf" onclick="window.print()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
            <span class="btn-sep"></span>
            <span>Print / Save PDF</span>
        </button>
        <a href="{{ route('epads.index') }}" class="btn">
            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7"/></svg>
            <span>Back to List</span>
        </a>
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

    <div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Sr. No.</th>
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
    </div>

    @if(!empty($autoPrint))
        <script>window.addEventListener('load', () => { setTimeout(() => window.print(), 250); });</script>
    @endif
</body>
</html>
