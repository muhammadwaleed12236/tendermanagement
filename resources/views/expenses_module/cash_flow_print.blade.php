<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expenditure & Cash Flow Tracker</title>
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 0; padding: 18px; }
        .bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; }
        .btn { padding: 7px 14px; border-radius: 6px; border: 1px solid #cbd5e1; background: #111827; color: #fff; font-weight: 700; cursor: pointer; text-decoration: none; font-size: 12px; }
        .kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 14px; }
        .kpi { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; text-align: center; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th { background: #111827; color: #fff; padding: 7px 8px; text-align: left; border: 1px solid #334155; }
        td { padding: 6px 8px; border: 1px solid #cbd5e1; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .credit-hi { background: #fde68a; font-weight: 700; }
        @media print { .no-print { display: none; } body { padding: 0; } }
    </style>
</head>
<body>
    <div class="bar no-print">
        <a href="{{ route('expenses.module.cash-flow', request()->query()) }}" class="btn" style="background:#fff;color:#111827;">&larr; Back</a>
        <button onclick="window.print()" class="btn">Print Cash Flow Ledger</button>
    </div>

    <div style="text-align:center;margin-bottom:12px;">
        <h2 style="margin:0;font-size:18px;">EXPENDITURE &amp; CASH FLOW TRACKER</h2>
        <div style="font-size:11px;color:#475569;">{{ $company?->company_name ?? 'Expense Management System' }} &bull; Detailed Record of Credits, Debits &amp; Running Balance</div>
    </div>

    <div class="kpis">
        <div class="kpi"><div style="font-size:10px;font-weight:700;">TOTAL CREDIT (INFLOW)</div><div style="font-size:16px;font-weight:800;color:#065f46;">{{ number_format($totalCredit, 2) }}</div></div>
        <div class="kpi"><div style="font-size:10px;font-weight:700;">TOTAL DEBIT (OUTFLOW)</div><div style="font-size:16px;font-weight:800;color:#991b1b;">{{ number_format($totalDebit, 2) }}</div></div>
        <div class="kpi"><div style="font-size:10px;font-weight:700;">CURRENT BALANCE</div><div style="font-size:16px;font-weight:800;color:#0f172a;">{{ number_format($currentBalance, 2) }}</div></div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:45px;text-align:center;">S.No.</th>
                <th>Date</th>
                <th>Cost Center</th>
                <th>Department</th>
                <th>Description / Particulars</th>
                <th class="num">Credit (Inflow) (+)</th>
                <th class="num">Debit (Outflow) (-)</th>
                <th class="num">Balance</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rows as $row)
                <tr>
                    <td style="text-align:center;">{{ $row['sn'] }}</td>
                    <td>{{ $row['date_formatted'] }}</td>
                    <td>{{ $row['cost_centre'] }}</td>
                    <td>{{ $row['department_name'] }}</td>
                    <td>{{ $row['description'] }}</td>
                    <td class="num {{ $row['credit'] > 0 ? 'credit-hi' : '' }}">{{ number_format($row['credit'], 2) }}</td>
                    <td class="num">{{ number_format($row['debit'], 2) }}</td>
                    <td class="num"><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;padding:18px;">No records matching selected filters.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
