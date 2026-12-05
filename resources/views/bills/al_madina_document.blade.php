<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle }} - Bill # {{ $bill->bill_number }}</title>
    <style>
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            background: #ffffff;
            color: #000000;
            font-family: Arial, Helvetica, sans-serif;
        }
        body { padding: 18px 22px 28px; font-size: 12px; }
        .no-print {
            max-width: 760px;
            margin: 0 auto 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .print-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 16px;
            border-radius: 8px;
            border: 1px solid #0e2443;
            background: #132c52;
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 700;
            cursor: pointer;
        }
        .print-btn.secondary {
            background: #ffffff;
            color: #0e2443;
        }

        .doc-paper {
            width: 760px;
            max-width: 100%;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #000000;
            padding: 18px 20px 22px;
        }

        /* Header */
        .doc-header {
            width: 100%;
            border-collapse: collapse;
            border: none;
            margin-bottom: 10px;
        }
        .doc-header td {
            border: none;
            padding: 0 0 8px;
            vertical-align: top;
        }
        .company-name {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 0.4px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .company-meta {
            font-size: 10px;
            line-height: 1.45;
            margin-top: 4px;
        }
        .header-right {
            text-align: right;
            font-size: 10.5px;
            line-height: 1.5;
            white-space: nowrap;
        }
        .header-right .field-label { font-weight: 800; }
        .header-rule {
            border: none;
            border-top: 1px solid #000000;
            margin: 6px 0 8px;
        }

        /* Title + subject */
        .doc-title-wrap { text-align: center; margin: 8px 0 8px; }
        .doc-title {
            display: inline-block;
            border: 1.5px solid #000000;
            border-radius: 8px;
            padding: 5px 18px;
            font-size: 16px;
            font-weight: 900;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            line-height: 1.2;
        }
        .subject-row {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #000000;
            margin: 8px 0 10px;
        }
        .subject-row td {
            border: 1px solid #000000;
            padding: 5px 8px;
            font-size: 11px;
            line-height: 1.45;
        }
        .subject-row .label-cell {
            width: 78px;
            font-weight: 800;
            background: #f2f2f2;
            white-space: nowrap;
        }

        /* Items table */
        .doc-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 11px;
            margin-top: 8px;
        }
        .doc-table th,
        .doc-table td {
            border: 1px solid #000000;
            padding: 5px 6px;
            vertical-align: top;
            overflow-wrap: anywhere;
        }
        .doc-table thead th {
            background: #d9d9d9;
            font-weight: 900;
            text-align: center;
            font-size: 10.5px;
            text-transform: none;
            letter-spacing: 0;
        }
        .doc-table tbody td { background: #ffffff; }
        .center { text-align: center; }
        .num { text-align: right; font-variant-numeric: tabular-nums; }
        .col-sr { width: 42px; }
        .col-qty { width: 62px; }
        .col-unit { width: 82px; }
        .col-total { width: 100px; }
        .col-rate { width: 95px; }
        .empty-cell { text-align: center; padding: 16px; }

        /* Bill / Cash Memo summary */
        .summary-wrap { width: 100%; margin-top: 8px; }
        .summary-table {
            width: 300px;
            max-width: 100%;
            margin-left: auto;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        .summary-table td {
            border: 1px solid #000000;
            padding: 5px 9px;
            vertical-align: top;
        }
        .summary-table .summary-label { font-weight: 800; }
        .summary-table .summary-amount { text-align: right; font-variant-numeric: tabular-nums; white-space: nowrap; }
        .summary-table .grand-total { font-weight: 900; background: #f2f2f2; }

        /* Signature */
        .signature-grid {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
            table-layout: fixed;
        }
        .signature-grid td {
            border: none;
            padding: 0 18px;
            vertical-align: top;
            width: 50%;
            text-align: center;
        }
        .sig-line {
            border-top: 1px solid #000000;
            margin: 28px auto 5px;
            width: 88%;
            height: 0;
        }
        .sig-name { font-weight: 800; font-size: 11px; line-height: 1.3; }
        .sig-note { font-size: 10px; line-height: 1.3; margin-top: 2px; }

        /* Footer */
        .doc-footer {
            text-align: center;
            margin-top: 22px;
            font-size: 12px;
            font-weight: 900;
        }

        @media print {
            @page { size: A4; margin: 10mm 11mm; }
            body { padding: 0; }
            .no-print { display: none !important; }
            .doc-paper { width: 100%; max-width: 100%; border: 1px solid #000000; padding: 14px 16px; }
            .doc-table, .summary-table, .signature-grid { break-inside: avoid-page; }
            .doc-table tr, .signature-grid td, .summary-table tr { break-inside: avoid; page-break-inside: avoid; }
            .signature-grid { break-inside: avoid; page-break-inside: avoid; }
            .doc-table thead { display: table-header-group; }
            .doc-footer { break-inside: avoid; page-break-inside: avoid; }
        }
    </style>
</head>
<body>
    @php
        $isBillCashMemo = ($documentType ?? null) === 'bill_cash_memo';
        $isWorkCompletion = ($documentType ?? null) === 'work_completion';
        $isBodyOnly = ($printMode ?? request()->query('print_mode')) === 'body_only';
        $docDate = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : now()->format('d-m-Y');
        $docTitle = $documentTitle ?? ($isBillCashMemo ? 'BILL / CASH MEMO' : ($isWorkCompletion ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN'));
        $subject = $bill->head_of_account ?: ($bill->milestone_description ?: ($company?->default_subject ?: 'Supply of Procurement / General Store Items'));
        $vendorName = $vendorName ?? ($company?->company_name ?: 'Al Madina Enterprises');
        $vendorAddress = $vendorAddress ?? ($company?->address ?: '');
        $vendorPhone = $vendorPhone ?? ($company?->contact_number ?: '');
        $vendorEmail = $vendorEmail ?? ($company?->email ?: '');
        $vendorNtn = $vendorNtn ?? ($company?->ntn ?: ($bill->ntn_number ?: ''));
        $vendorStrn = $vendorStrn ?? ($company?->gst ?: ($bill->strn_number ?: ''));
        $vendorSst = $vendorSst ?? ($company?->sst ?: ($bill->sst_number ?: ''));
        $vendorNo = $vendorNo ?? ($company?->vendor_no ?: ($bill->vendor_number ?: ($bill->agpr_vendor_no ?: '')));
        $customerName = $customerName ?? '';
        $customerAddress = $customerAddress ?? '';
        $customerDept = $customerDept ?? '';
        $grossTotal = (float) ($grossTotal ?? 0);
        $gstRate = (float) ($gstRate ?? 0);
        $gstAmount = (float) ($gstAmount ?? 0);
        $taxDeduction = (float) ($taxDeduction ?? 0);
        $grandTotal = (float) ($grandTotal ?? ($grossTotal + $gstAmount - $taxDeduction));
        $taxLabel = $resolution['tax']['label'] ?? (rtrim(rtrim(number_format($gstRate, 2), '0'), '.') . '%');
        $items = collect($items ?? []);
    @endphp

    <div class="no-print">
        <div>
            <a class="print-btn secondary" href="{{ route('bills.quotation', [$bill, 1]) }}?company_id={{ $company?->id }}">&larr; Back to Quotation</a>
        </div>
        <div>
            <button type="button" class="print-btn" onclick="window.print()">Print {{ $docTitle }}</button>
        </div>
    </div>

    <div class="doc-paper">
        @if($isBillCashMemo)
            {{-- ===================== BILL / CASH MEMO ===================== --}}
            <table class="doc-header">
                <tr>
                    <td style="width: 58%;">
                        <div class="company-name">{{ $vendorName }}</div>
                        <div class="company-meta">
                            @if($vendorAddress){{ $vendorAddress }}@endif
                            @if($vendorPhone)<br>Tel: {{ $vendorPhone }}@endif
                            @if($vendorEmail)<br>Email: {{ $vendorEmail }}@endif
                        </div>
                    </td>
                    <td style="width: 42%;" class="header-right">
                        <div><span class="field-label">Bill No:</span> {{ $bill->bill_number }}</div>
                        <div><span class="field-label">Dated:</span> {{ $docDate }}</div>
                        <div><span class="field-label">Vendor No:</span> {{ $vendorNo ?: '-' }}</div>
                        <div><span class="field-label">NTN:</span> {{ $vendorNtn ?: '-' }}</div>
                        <div><span class="field-label">STRN / GST:</span> {{ $vendorStrn ?: '-' }}</div>
                        @if($vendorSst)
                            <div><span class="field-label">SST:</span> {{ $vendorSst }}</div>
                        @endif
                    </td>
                </tr>
            </table>
            <hr class="header-rule">

            <div class="doc-title-wrap"><div class="doc-title">BILL / CASH MEMO</div></div>

            <table class="subject-row">
                <tr>
                    <td class="label-cell">Subject:</td>
                    <td>{{ $subject }}</td>
                </tr>
            </table>

            <table class="doc-table">
                <thead>
                    <tr>
                        <th class="col-sr">Sr. #</th>
                        <th>Particulars / Description of Items</th>
                        <th class="col-qty center">Qty</th>
                        <th class="col-rate num">Unit Rate</th>
                        <th class="col-total num">Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $row)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td>{{ $row['name'] }}</td>
                            <td class="center">{{ number_format((float) ($row['qty'] ?? 0)) }}</td>
                            <td class="num">{{ number_format((float) ($row['unit_price'] ?? 0), 2) }}</td>
                            <td class="num">{{ number_format((float) ($row['total_price'] ?? 0), 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-cell">No items found for this bill.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <div class="summary-wrap">
                <table class="summary-table">
                    <tr>
                        <td class="summary-label">SUB TOTAL</td>
                        <td class="summary-amount">PKR {{ number_format($grossTotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="summary-label">SALES TAX GST - {{ $taxLabel }}</td>
                        <td class="summary-amount">PKR {{ number_format($gstAmount, 2) }}</td>
                    </tr>
                    <tr class="grand-total">
                        <td class="summary-label">GRAND TOTAL</td>
                        <td class="summary-amount">PKR {{ number_format($grandTotal, 2) }}</td>
                    </tr>
                </table>
            </div>

            <div class="doc-footer">For {{ $vendorName }}</div>
        @else
            {{-- ============ DELIVERY CHALLAN / WORK COMPLETION ============ --}}
            <table class="doc-header">
                <tr>
                    <td style="width: 60%;">
                        <div class="company-name">{{ $vendorName }}</div>
                        <div class="company-meta">
                            @if($vendorAddress){{ $vendorAddress }}@endif
                            @if($customerName)<br>{{ $customerName }}@endif
                            @if($customerDept)<br>{{ $customerDept }}@endif
                        </div>
                    </td>
                    <td style="width: 40%;" class="header-right">
                        <div><span class="field-label">Dated:</span> {{ $docDate }}</div>
                        <div><span class="field-label">Bill No:</span> {{ $bill->bill_number }}</div>
                    </td>
                </tr>
            </table>
            <hr class="header-rule">

            <div class="doc-title-wrap"><div class="doc-title">{{ $docTitle }}</div></div>

            <table class="subject-row">
                <tr>
                    <td class="label-cell">Subject:</td>
                    <td>{{ $subject }}</td>
                </tr>
            </table>

            <table class="doc-table">
                <thead>
                    <tr>
                        <th class="col-sr">Sr. #</th>
                        <th>Description of Items</th>
                        <th class="col-qty center">Qty</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $row)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td>{{ $row['name'] }}</td>
                            <td class="center">{{ number_format((float) ($row['qty'] ?? 0)) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="empty-cell">No items found for this bill.</td></tr>
                    @endforelse
                </tbody>
            </table>

            <table class="signature-grid">
                <tr>
                    <td>
                        <div class="sig-line"></div>
                        <div class="sig-name">Delivered By</div>
                        <div class="sig-note">{{ $vendorName }}</div>
                    </td>
                    <td>
                        <div class="sig-line"></div>
                        <div class="sig-name">Received By</div>
                        <div class="sig-note">Signature &amp; Stamp</div>
                    </td>
                </tr>
            </table>
        @endif
    </div>
</body>
</html>
