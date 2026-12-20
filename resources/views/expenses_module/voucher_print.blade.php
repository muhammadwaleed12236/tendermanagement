<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Voucher — {{ $expense->voucher_no }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        body {
            margin: 0;
            padding: 24px;
            background: #ecf2f8;
            color: #0e2443;
        }
        .no-print {
            max-width: 820px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
        .btn {
            padding: 8px 16px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            color: #0e2443;
        }
        .btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
        }
        .sheet {
            max-width: 820px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            padding: 32px 36px;
            box-shadow: 0 8px 28px rgba(14, 36, 67, 0.08);
        }
        .head {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 18px;
            border-bottom: 3px solid #0e2443;
        }
        .company-name { font-size: 20px; font-weight: 800; color: #0e2443; margin: 0 0 4px; }
        .company-sub { font-size: 12px; color: #475569; margin: 0; line-height: 1.4; }
        .voucher-title {
            text-align: right;
        }
        .voucher-title h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #1f62d6;
        }
        .voucher-no {
            margin-top: 4px;
            font-size: 14px;
            font-weight: 800;
            color: #0e2443;
        }
        .meta-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px 24px;
            margin: 20px 0;
            padding: 14px 16px;
            background: #f8fafd;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
            font-size: 13px;
        }
        .meta-row strong {
            display: block;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
            margin-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 18px 0;
            font-size: 13px;
        }
        th {
            background: #0e2443;
            color: #ffffff;
            text-align: left;
            padding: 10px 12px;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        td {
            padding: 11px 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .summary-box {
            margin-left: auto;
            width: 310px;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
            overflow: hidden;
            font-size: 13px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 9px 14px;
            border-bottom: 1px solid #e2e8f0;
        }
        .summary-row:last-child { border-bottom: none; background: #0e2443; color: #ffffff; font-weight: 800; }
        .notes {
            margin-top: 20px;
            padding: 12px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.5;
        }
        .signs {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-top: 48px;
            text-align: center;
            font-size: 12px;
            color: #475569;
        }
        .sign-line {
            border-top: 1px solid #64748b;
            padding-top: 6px;
            font-weight: 700;
            color: #0e2443;
        }
        @media print {
            @page { size: A4; margin: 12mm; }
            body { background: #ffffff; padding: 0; }
            .no-print { display: none; }
            .sheet { box-shadow: none; border: none; padding: 0; max-width: 100%; }
        }
    </style>
</head>
<body>
        @php
            $m = $expense->meta ?? [];
            $remSigned = $expense->remaining_balance_signed;
            $isOverpaid = $expense->is_overpayment_flagged || $remSigned < 0;
        @endphp

    <div class="no-print">
        <button type="button" class="btn" onclick="window.close()">Close</button>
        <button type="button" class="btn btn-primary" onclick="window.print()">Print Voucher</button>
    </div>

    <div class="sheet">
        <div class="head">
            <div>
                <h1 class="company-name">{{ $company?->name ?? config('app.name', 'Tender Management System') }}</h1>
                <p class="company-sub">
                    {{ $company?->address ?? 'Budget & Finance Division' }}
                    @if($company?->phone) &bull; {{ $company->phone }} @endif
                </p>
            </div>
            <div class="voucher-title">
                <h2 style="color: {{ $meta['color'] ?? '#1f62d6' }};">Expense Payment Voucher</h2>
                <div class="voucher-no">{{ $expense->voucher_no }}</div>
                <div style="font-size:12px;color:#64748b;margin-top:2px;">{{ $meta['label'] }}</div>
                @if($expense->is_frozen)
                    <div style="display:inline-block;margin-top:4px;padding:2px 8px;border-radius:999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">PAID &bull; FROZEN</div>
                @endif
            </div>
        </div>

        <div class="meta-grid">
            <div class="meta-row"><strong>Expense Date</strong>{{ $expense->expense_date ? $expense->expense_date->format('M d, Y') : '-' }}</div>
            <div class="meta-row"><strong>Payment Status</strong>{{ strtoupper($expense->status) }}{{ $expense->is_frozen ? ' (FROZEN)' : '' }}{{ $expense->is_overpayment_flagged ? ' (OVERPAYMENT FLAGGED)' : '' }}</div>
            <div class="meta-row"><strong>Payee / Account</strong>{{ $expense->payee_name ?: ($m['paid_to_store'] ?? $m['card_name'] ?? $m['utility_type'] ?? $expense->title) }}</div>
            <div class="meta-row"><strong>Payment Source</strong>{{ $expense->payment_source ?: '-' }}</div>
            @if($expense->cost_centre || $expense->department)
                <div class="meta-row"><strong>Cost Centre / Department</strong>{{ trim(($expense->cost_centre ? $expense->cost_centre . ' — ' : '') . ($expense->department?->name ?? '')) ?: '-' }}</div>
            @endif
            @if(!empty($m['payment_reference']))
                <div class="meta-row"><strong>Payment Reference</strong>{{ $m['payment_reference'] }}</div>
            @endif
            @if($expense->due_date)
                <div class="meta-row"><strong>Due Date</strong>{{ $expense->due_date->format('M d, Y') }}</div>
            @endif
            <div class="meta-row"><strong>Recorded By</strong>{{ $expense->user?->name ?? 'System' }}</div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description / Particulars</th>
                    <th>Category Attribute</th>
                    <th class="num">Amount (PKR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $expense->title }}</strong>
                        @if($expense->description)
                            <div style="color:#475569;margin-top:4px;">{{ $expense->description }}</div>
                        @endif
                    </td>
                    <td>
                        @if($category === 'home_expenses')
                            Type: {{ $m['expense_type'] ?? '-' }}@if(!empty($m['household_member']))<br>Member: {{ $m['household_member'] }}@endif
                        @elseif($category === 'office_expenses')
                            Category: {{ $m['expense_category'] ?? '-' }}@if(!empty($m['bill_invoice_number']))<br>Invoice #: {{ $m['bill_invoice_number'] }}@endif
                        @elseif($category === 'department_daily_expenses')
                            Cost Centre: {{ $expense->cost_centre ?? '-' }}
                        @elseif($category === 'credit_card_payments')
                            Card: {{ $m['card_name'] ?? '-' }} (•••• {{ $m['card_last4'] ?? '----' }})
                        @elseif($category === 'utilities')
                            {{ $m['utility_type'] ?? '-' }}@if(!empty($m['consumer_number']))<br>Acc #: {{ $m['consumer_number'] }}@endif @if(!empty($m['billing_month']))<br>Month: {{ $m['billing_month'] }}@endif
                        @endif
                    </td>
                    <td class="num"><strong>PKR {{ number_format($expense->amount, 2) }}</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="summary-box">
            <div class="summary-row"><span>Total Amount</span><span>PKR {{ number_format($expense->amount, 2) }}</span></div>
            <div class="summary-row"><span>Paid Amount</span><span style="color:#15803D;font-weight:700;">PKR {{ number_format($expense->paid_amount_value, 2) }}</span></div>
            @if($isOverpaid)
                <div class="summary-row" style="background:#FEF2F2;color:#B91C1C;font-weight:700;">
                    <span>Overpayment Excess</span>
                    <span>+PKR {{ number_format(abs($remSigned), 2) }}</span>
                </div>
            @endif
            <div class="summary-row" @if($remSigned < 0) style="background:#991B1B;color:#FFFFFF;font-weight:800;" @endif>
                <span>Remaining Balance</span>
                <span>{{ $remSigned < 0 ? 'PKR -' . number_format(abs($remSigned), 2) : 'PKR ' . number_format($remSigned, 2) }}</span>
            </div>
        </div>

        @if(!empty($m['remarks']) || ($attachmentInfo && $attachmentInfo['exists']))
            <div class="notes">
                @if(!empty($m['remarks']))
                    <div><strong>Remarks:</strong> {{ $m['remarks'] }}</div>
                @endif
                @if($attachmentInfo && $attachmentInfo['exists'])
                    <div style="margin-top:4px;"><strong>Supporting Document Attached:</strong> {{ $attachmentInfo['file_name'] }} ({{ $attachmentInfo['extension'] }}, {{ $attachmentInfo['size_label'] }})</div>
                @endif
            </div>
        @endif

        <div class="signs">
            <div><div class="sign-line">Prepared By</div>{{ $expense->user?->name ?? 'Accounts' }}</div>
            <div><div class="sign-line">Verified By</div>Finance / Audit</div>
            <div><div class="sign-line">Approved / Received By</div>Authorized Signatory</div>
        </div>
    </div>
</body>
</html>
