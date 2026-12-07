<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $meta['label'] }} — Print View</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 20px;
            background: #ecf2f8;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: #0e2443;
        }
        .no-print {
            max-width: 1080px;
            margin: 0 auto 12px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            padding: 8px 15px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0e2443;
        }
        .btn-primary { background: #1f62d6; border-color: #1a54bd; color: #ffffff; }
        .sheet {
            max-width: 1080px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 28px 32px;
        }
        .head {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 16px;
            padding-bottom: 14px;
            border-bottom: 3px solid #0e2443;
        }
        .head h1 { margin: 0; font-size: 20px; font-weight: 800; color: #0e2443; }
        .head p { margin: 3px 0 0; font-size: 12px; color: #64748b; }
        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin: 16px 0;
        }
        .stat {
            padding: 10px 12px;
            border: 1px solid #d5e0ec;
            border-bottom: 3px solid #1f62d6;
            border-radius: 8px;
            background: #f8fafd;
        }
        .stat .lbl { font-size: 10.5px; text-transform: uppercase; font-weight: 800; color: #64748b; }
        .stat .val { font-size: 15px; font-weight: 800; color: #0e2443; margin-top: 3px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        th {
            background: #0e2443;
            color: #ffffff;
            text-align: left;
            padding: 9px 10px;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        td { padding: 8px 10px; border-bottom: 1px solid #e2e8f0; vertical-align: top; }
        tbody tr:nth-child(even) { background: #f8fafd; }
        .num { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        @media print {
            @page { size: A4 landscape; margin: 10mm; }
            body { background: #ffffff; padding: 0; }
            .no-print { display: none; }
            .sheet { border: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button type="button" class="btn" onclick="window.close()">Close</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Report</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div>
                <h1>{{ $meta['label'] }} &mdash; Expense Report</h1>
                <p>{{ $company?->name ?? config('app.name') }} &bull; Generated {{ now()->format('M d, Y h:i A') }}</p>
            </div>
            <div style="text-align:right;font-size:12px;color:#475569;">
                <strong>{{ $totals['count'] }}</strong> entries
            </div>
        </div>

        <div class="stats">
            <div class="stat"><div class="lbl">Total Expenses</div><div class="val">PKR {{ number_format($totals['total'], 2) }}</div></div>
            <div class="stat"><div class="lbl">Paid Amount</div><div class="val">PKR {{ number_format($totals['paid'], 2) }}</div></div>
            <div class="stat"><div class="lbl">Pending Balance</div><div class="val">PKR {{ number_format($totals['pending'], 2) }}</div></div>
            <div class="stat"><div class="lbl">Total Entries</div><div class="val">{{ number_format($totals['count']) }}</div></div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Form ID</th>
                    <th>Date</th>
                    @if($category === 'department_daily_expenses')
                        <th>Cost Centre</th>
                        <th>Department</th>
                        <th>Payee / Staff</th>
                    @else
                        <th>Payee / Account</th>
                    @endif
                    <th>Payment Source</th>
                    <th>Description</th>
                    <th class="num">Total (PKR)</th>
                    <th class="num">Paid (PKR)</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($expenses as $e)
                    @php $m = $e->meta ?? []; @endphp
                    <tr>
                        <td><strong>{{ $e->voucher_no }}</strong></td>
                        <td>{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                        @if($category === 'department_daily_expenses')
                            <td>{{ $e->cost_centre ?: '-' }}</td>
                            <td>{{ $e->department?->name ?: '-' }}</td>
                            <td>{{ $e->payee_name ?: '-' }}</td>
                        @else
                            <td>{{ $e->payee_name ?? $m['paid_to_store'] ?? $m['card_name'] ?? $m['utility_type'] ?? $e->title }}</td>
                        @endif
                        <td>{{ $e->payment_source ?: '-' }}</td>
                        <td>{{ $e->description ?: $e->title }}</td>
                        <td class="num">{{ number_format($e->amount, 2) }}</td>
                        <td class="num">{{ number_format($e->paid_amount_value, 2) }}</td>
                        <td>{{ ucfirst($e->status) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" style="text-align:center;padding:24px;color:#64748b;">No records match the current filters.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
