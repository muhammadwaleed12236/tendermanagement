<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dynamic Cost Center Summary — As of {{ $asOfDisplay }}</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 0; padding: 18px; }
        .bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .btn { padding: 7px 14px; border-radius: 6px; border: 1px solid #cbd5e1; background: #0e2443; color: #fff; font-weight: 700; cursor: pointer; text-decoration: none; font-size: 12px; }
        .hdr { background: #0e2443; color: #fff; padding: 12px 16px; border-radius: 8px; display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; }
        .kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 14px; }
        .kpi { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; text-align: center; }
        .kpi .lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; color: #475569; }
        .kpi .val { font-size: 18px; font-weight: 800; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th { background: #0e2443; color: #fff; padding: 7px 8px; text-align: left; border: 1px solid #334155; }
        td { padding: 6px 8px; border: 1px solid #cbd5e1; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        tfoot td { background: #0e2443; color: #fff; font-weight: 800; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="bar no-print">
        <a href="{{ route('expenses.module.cost-center-summary', request()->query()) }}" class="btn" style="background:#fff;color:#0e2443;">&larr; Back</a>
        <button onclick="window.print()" class="btn">Print Cost Center Summary</button>
    </div>

    <div class="hdr">
        <div>
            <div style="font-size:16px;font-weight:800;">DYNAMIC COST CENTER SUMMARY</div>
            <div style="font-size:11px;opacity:0.85;">{{ $company?->company_name ?? 'Expense Management System' }} &bull; Cost Center: {{ $selectedCostCentre ?: 'All' }}</div>
        </div>
        <div style="font-size:12px;font-weight:700;">As of {{ $asOfDisplay }}</div>
    </div>

    <div class="kpis">
        <div class="kpi"><div class="lbl">Selected CC Total Credit</div><div class="val" style="color:#0755B8;">PKR {{ number_format($totalCredit, 2) }}</div></div>
        <div class="kpi"><div class="lbl">Selected CC Total Debit</div><div class="val" style="color:#087A20;">PKR {{ number_format($totalDebit, 2) }}</div></div>
        <div class="kpi"><div class="lbl">Selected CC Net Balance</div><div class="val" style="color:#52008F;">PKR {{ number_format($netBalance, 2) }}</div></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:74px;text-align:center;">Form ID</th>
                <th>Date</th>
                <th>Cost Center</th>
                <th>Department</th>
                <th>Description / Particulars</th>
                <th class="num">Credit (Rs.)</th>
                <th class="num">Debit (Rs.)</th>
                <th class="num">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $i => $row)
                <tr>
                    <td style="text-align:center;font-weight:700;white-space:nowrap;">{{ $row['form_id'] ?? ('CF-' . str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)) }}</td>
                    <td>{{ $row['date_formatted'] }}</td>
                    <td>{{ $row['cost_centre'] }}</td>
                    <td>{{ $row['department_name'] }}</td>
                    <td>{{ $row['description'] }}</td>
                    <td class="num">{{ number_format($row['credit'], 2) }}</td>
                    <td class="num">{{ number_format($row['debit'], 2) }}</td>
                    <td class="num"><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;padding:18px;">No records matching selected filters.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="num">TOTAL</td>
                <td class="num">{{ number_format($totalCredit, 2) }}</td>
                <td class="num">{{ number_format($totalDebit, 2) }}</td>
                <td class="num">{{ number_format($netBalance, 2) }}</td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
