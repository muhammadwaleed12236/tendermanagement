<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ledger Statement — {{ $customerProfile['name'] }} | {{ $businessName }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 11mm 15mm 11mm;
        }
        * {
            box-sizing: border-box;
        }
        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Plus Jakarta Sans', 'Inter', Arial, Helvetica, sans-serif;
            background: #e2e8f0;
            color: #0e2443;
            font-size: 12px;
            line-height: 1.45;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .print-toolbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: #0e2443;
            color: #ffffff;
            padding: 10px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.22);
        }
        .toolbar-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .toolbar-btn-print {
            background: #059669;
            color: #ffffff;
            border-color: #047857;
        }
        .toolbar-btn-back {
            background: rgba(255, 255, 255, 0.14);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.25);
        }
        .a4-sheet {
            width: 210mm;
            max-width: 100%;
            min-height: 297mm;
            margin: 20px auto 34px;
            background: #ffffff;
            padding: 14mm 12mm;
            border-radius: 8px;
            box-shadow: 0 12px 32px rgba(14, 36, 67, 0.14);
        }
        .adv-stmt-meta {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            background: #f8fafd;
            border: 1px solid #d5e0ec;
            border-radius: 8px;
            padding: 12px 14px;
            margin: 14px 0 16px;
        }
        .adv-stmt-meta-lbl {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.03em;
        }
        .adv-stmt-meta-val {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0e2443;
            margin-top: 2px;
            word-break: break-word;
        }
        .adv-table-wrap {
            width: 100%;
        }
        .adv-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.78rem;
        }
        .adv-table thead {
            display: table-header-group;
        }
        .adv-table thead th {
            padding: 9px 10px;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            border-bottom: 1.5px solid #0e2443;
            text-align: left;
        }
        .adv-table tbody td {
            padding: 8px 10px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .adv-table tbody tr {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .adv-summary-group {
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .adv-debit { color: #b91c1c !important; font-weight: 800; font-variant-numeric: tabular-nums; }
        .adv-credit { color: #15803d !important; font-weight: 800; font-variant-numeric: tabular-nums; }
        .adv-balance { color: #0e2443 !important; font-weight: 800; font-variant-numeric: tabular-nums; }
        .adv-stamp-block {
            display: flex;
            justify-content: flex-end;
            margin-top: 24px;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        .adv-stamp-inner {
            text-align: center;
            min-width: 190px;
        }
        .print-doc-footer {
            margin-top: 18px;
            padding-top: 8px;
            border-top: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            font-size: 0.68rem;
            color: #64748b;
            break-inside: avoid;
            page-break-inside: avoid;
        }
        @media print {
            html, body {
                background: #ffffff !important;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
            .a4-sheet {
                width: 100% !important;
                min-height: auto !important;
                margin: 0 !important;
                padding: 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="print-toolbar no-print">
        <div style="font-size: 0.88rem; font-weight: 700;">
            Ledger Statement PDF Preview &mdash; {{ $customerProfile['name'] }} ({{ $businessName }})
        </div>
        <div style="display: flex; align-items: center; gap: 10px;">
            <a href="{{ route('advance-payments.ledger', ['customer_id' => $selectedCustomer->id, 'company_id' => $businessCompany?->id]) }}" class="toolbar-btn toolbar-btn-back">
                &larr; Back to Ledger Preview
            </a>
            <button type="button" onclick="window.print()" class="toolbar-btn toolbar-btn-print">
                Print / Save PDF
            </button>
        </div>
    </div>

    <div class="a4-sheet">
        @include('advance_payments._ledger_statement_body')

        <div class="print-doc-footer">
            <span>Official Statement &mdash; {{ $businessName }}</span>
            <span>Customer Account: {{ $customerProfile['name'] }} &bull; Printed {{ now()->format('d-M-Y h:i A') }}</span>
        </div>
    </div>

    @if(request()->boolean('autoprint'))
        <script>
            window.addEventListener('load', function () {
                setTimeout(function () {
                    window.print();
                }, 250);
            });
        </script>
    @endif
</body>
</html>
