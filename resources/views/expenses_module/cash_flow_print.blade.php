<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expenditure &amp; Cash Flow Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        @page { size: A4 landscape; margin: 10mm; }
        * { box-sizing: border-box; font-family: 'Inter', Arial, Helvetica, sans-serif; }
        body {
            background: #525659;
            color: #0f172a;
            margin: 0;
            padding: 0 0 36px;
        }
        .pdf-viewer-top {
            position: sticky;
            top: 0;
            z-index: 40;
            background: #323639;
            color: #F1F5F9;
            border-bottom: 1px solid #1E293B;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.35);
            margin-bottom: 22px;
        }
        .pdf-viewer-title {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            font-size: 13.5px;
            font-weight: 700;
            color: #FFFFFF;
        }
        .sheet {
            max-width: 960px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #CBD5E1;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 12px 34px rgba(0, 0, 0, 0.45);
            padding: 18px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 7px 14px;
            border-radius: 7px;
            border: 1px solid rgba(255,255,255,0.22);
            background: #0866D9;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            font-size: 12.5px;
        }
        .btn:hover { filter: brightness(1.08); }
        .btn-outline { background: rgba(255,255,255,0.12); color: #FFFFFF; border-color: rgba(255,255,255,0.28); }
        .btn-excel { background: #16A34A; border-color: #15803D; color: #ffffff; }
        .sheet-inner {
            border: 2px solid #1565C0;
            border-radius: 10px;
            overflow: hidden;
        }
        .banner {
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #ffffff;
            padding: 16px 22px;
            text-align: center;
        }
        .banner h1 { margin: 0; font-size: 20px; font-weight: 800; letter-spacing: 0.02em; }
        .banner p { margin: 4px 0 0; font-size: 12px; color: #DBEAFE; }
        .body { padding: 16px 18px 20px; }
        .kpis {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        .kpi {
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            overflow: hidden;
            text-align: center;
            background: #ffffff;
        }
        .kpi-top {
            padding: 7px 10px;
            color: #ffffff;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .kpi-val {
            padding: 10px 12px;
            font-size: 18px;
            font-weight: 800;
            font-variant-numeric: tabular-nums;
        }
        .kpi.is-credit { border-color: #86EFAC; }
        .kpi.is-credit .kpi-top { background: #087A20; }
        .kpi.is-credit .kpi-val { color: #111827; }
        .kpi.is-debit { border-color: #FCA5A5; }
        .kpi.is-debit .kpi-top { background: #DC2626; }
        .kpi.is-debit .kpi-val { color: #991B1B; }
        .kpi.is-bal { border-color: #93C5FD; }
        .kpi.is-bal .kpi-top { background: #0755B8; }
        .kpi.is-bal .kpi-val { color: #0B2863; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        th {
            background: #0B66D4;
            color: #ffffff;
            padding: 9px 8px;
            text-align: center;
            border: 1px solid #0952AB;
            font-weight: 700;
        }
        td {
            padding: 8px 8px;
            border: 1px solid #CBD5E1;
            text-align: center;
            color: #111827;
            vertical-align: middle;
        }
        td.desc { text-align: left; }
        .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .credit-hi { background: #FDE68A !important; color: #111827 !important; font-weight: 800; }
        tfoot td {
            background: #EEF5FF;
            font-weight: 800;
            color: #0B2863;
            border-top: 2px solid #1565C0;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #ffffff !important; padding: 0 !important; }
            .sheet { box-shadow: none !important; border: none !important; border-radius: 0 !important; max-width: 100% !important; padding: 0 !important; }
        }
    </style>
</head>
<body>
    @php
        $queryStr = http_build_query(request()->except('autoprint'));
        $exportUrl = route('expenses.module.cash-flow.export') . ($queryStr ? '?' . $queryStr : '');
        $isDeptMode = !empty($isDepartmentScope);
    @endphp
    <div class="pdf-viewer-top no-print">
        <div style="display:flex;align-items:center;gap:12px;">
            <a href="{{ route('expenses.module.cash-flow', request()->except('autoprint')) }}" class="btn btn-outline">
                <i class="fa-solid fa-arrow-left"></i> Back
            </a>
            <span class="pdf-viewer-title">
                <i class="fa-solid fa-file-pdf" style="color:#F87171;"></i>
                <span>{{ $isDeptMode ? 'Department_Daily_Expenses_Ledger.pdf' : 'Expenditure_Cash_Flow_Ledger.pdf' }}</span>
            </span>
        </div>
        <div style="display:flex;gap:8px;align-items:center;">
            <a href="{{ $exportUrl }}" class="btn btn-excel">
                <i class="fa-solid fa-file-excel"></i> Export Excel
            </a>
            <button onclick="window.print()" class="btn">
                <i class="fa-solid fa-file-pdf"></i> Save as PDF / Print
            </button>
        </div>
    </div>

    <div class="sheet">
        <div class="sheet-inner">
        <div class="banner">
            <h1><i class="fa-solid {{ $isDeptMode ? 'fa-building' : 'fa-chart-simple' }}" style="margin-right:8px;"></i>{{ $isDeptMode ? 'DEPARTMENT DAILY EXPENSES' : 'EXPENDITURE & CASH FLOW TRACKER' }}</h1>
            <p>{{ $company?->company_name ?? 'Al-Madina Enterprises' }} &bull; Detailed Record of Credits, Debits, and Real-Time Balance</p>
        </div>

        <div class="body">
            <div class="kpis">
                <div class="kpi is-credit">
                    <div class="kpi-top">Total Credit (Inflow)</div>
                    <div class="kpi-val">{{ number_format($totalCredit, 2) }} <span style="color:#15803D;">&uarr;</span></div>
                </div>
                <div class="kpi is-debit">
                    <div class="kpi-top">Total Debit (Outflow)</div>
                    <div class="kpi-val">{{ number_format($totalDebit, 2) }} <span style="color:#DC2626;">&darr;</span></div>
                </div>
                <div class="kpi is-bal">
                    <div class="kpi-top">Current Balance</div>
                    <div class="kpi-val">{{ number_format($currentBalance, 2) }}</div>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th style="width:76px;">Form ID</th>
                        <th>Date</th>
                        <th>Cost Centre</th>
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
                            <td style="font-weight:700;white-space:nowrap;">{{ $row['form_id'] }}</td>
                            <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                            <td>{{ $row['cost_centre'] }}</td>
                            <td>{{ $row['department_name'] }}</td>
                            <td class="desc">{{ $row['description'] }}</td>
                            <td class="num {{ $row['credit'] > 0 ? 'credit-hi' : '' }}">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '' }}</td>
                            <td class="num">{{ number_format($row['debit'], 2) }}</td>
                            <td class="num"><strong>{{ number_format($row['balance'], 2) }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="8" style="text-align:center;padding:18px;">No records matching selected filters.</td></tr>
                    @endforelse
                </tbody>
                @if(!empty($rows))
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:right;background:#0B66D4;color:#ffffff;">TOTAL</td>
                            <td class="num credit-hi">{{ number_format($totalCredit, 2) }}</td>
                            <td class="num" style="color:#991B1B;">{{ number_format($totalDebit, 2) }}</td>
                            <td class="num">{{ number_format($currentBalance, 2) }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
        </div>
    </div>

    @if(request()->boolean('autoprint'))
        <script>
            window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 250); });
        </script>
    @endif
</body>
</html>
