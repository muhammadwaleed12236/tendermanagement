<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle }} - Bill # {{ $bill->bill_number }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', 'Inter', Arial, sans-serif;
            color: #0e2443;
            background: #ecf2f8;
            margin: 0;
            padding: 24px 28px 44px;
            font-size: 13px;
        }
        .no-print {
            max-width: 960px;
            margin: 0 auto 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .doc-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 36px;
            padding: 0 14px;
            font-size: 0.8rem;
            font-weight: 700;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .btn-primary {
            background: #1f62d6;
            border-color: #1a54bd;
            color: #ffffff;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
        }
        .btn-primary:hover { background: #1851b5; }
        .btn-outline {
            background: #ffffff;
            color: #0e2443;
            border: 1px solid #cfd9e6;
        }
        .btn-outline:hover {
            background: #f8fafd;
            border-color: #93c5fd;
            color: #1f62d6;
        }

        .doc-paper {
            width: 794px;
            max-width: 100%;
            min-height: 1123px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #d5e0ec;
            box-shadow: 0 8px 24px rgba(14, 36, 67, 0.08);
            border-radius: 6px;
            position: relative;
            overflow: hidden;
        }
        .doc-header-banner { width: 100%; display: block; }
        .doc-header-banner img { width: 100%; height: auto; display: block; }
        .doc-footer-banner {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
        }
        .doc-footer-banner img { width: 100%; height: auto; display: block; }

        .doc-letterhead {
            padding: 28px 40px 14px;
            border-bottom: 3px double #132c52;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 20px;
        }
        .doc-company-name {
            font-size: 21px;
            font-weight: 900;
            color: #132c52;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            line-height: 1.2;
        }
        .doc-company-meta {
            font-size: 10.5px;
            color: #475569;
            line-height: 1.55;
            margin-top: 5px;
            max-width: 420px;
        }
        .doc-letterhead-badge {
            text-align: right;
            font-size: 10px;
            line-height: 1.5;
            color: #475569;
            flex-shrink: 0;
        }
        .doc-letterhead-badge strong { color: #132c52; }

        .doc-body {
            padding: 24px 44px 44px;
            position: relative;
            z-index: 2;
        }
        .doc-title-wrap {
            text-align: center;
            margin-bottom: 22px;
        }
        .doc-title {
            display: inline-block;
            font-size: 21px;
            font-weight: 900;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #132c52;
            border-bottom: 2.5px solid #1f62d6;
            padding: 0 18px 7px;
        }
        .doc-subtitle {
            margin-top: 6px;
            font-size: 10.5px;
            font-weight: 700;
            color: #64748b;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .doc-meta-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 18px;
        }
        .doc-meta-card {
            border: 1px solid #dbe5f1;
            background: #f8fafd;
            border-radius: 8px;
            padding: 10px 13px;
            font-size: 11.5px;
            line-height: 1.55;
        }
        .doc-meta-card .lbl {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #64748b;
            margin-bottom: 3px;
        }
        .doc-meta-card strong { color: #132c52; }

        .doc-parties {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 18px;
        }
        .party-box {
            border: 1px solid #dbe5f1;
            border-radius: 8px;
            padding: 11px 14px;
            font-size: 11.5px;
            line-height: 1.55;
        }
        .party-box .party-title {
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: #1f62d6;
            margin-bottom: 4px;
        }
        .party-box strong { color: #132c52; }

        .work-subject {
            background: #eef4ff;
            border-left: 4px solid #1f62d6;
            border-radius: 0 6px 6px 0;
            padding: 9px 12px;
            font-size: 11.5px;
            line-height: 1.5;
            margin-bottom: 16px;
        }
        .work-subject strong { color: #132c52; }

        .doc-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
            margin-bottom: 16px;
        }
        .doc-table th {
            background: #132c52;
            color: #ffffff;
            font-size: 9.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            padding: 8px 8px;
            border: 1px solid #132c52;
            text-align: left;
        }
        .doc-table td {
            padding: 7px 8px;
            border: 1px solid #dbe5f1;
            color: #1e293b;
            vertical-align: top;
        }
        .doc-table tbody tr:nth-child(even) td { background: #f8fafd; }
        .num { text-align: right; font-family: 'Courier New', monospace; white-space: nowrap; }
        .center { text-align: center; }

        .doc-totals {
            width: 320px;
            max-width: 100%;
            margin-left: auto;
            border: 1px solid #dbe5f1;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        .doc-totals .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 6px 12px;
            border-bottom: 1px solid #e8eef6;
            font-size: 11px;
        }
        .doc-totals .row:last-child { border-bottom: none; }
        .doc-totals .row.grand {
            background: #132c52;
            color: #ffffff;
            font-weight: 800;
            font-size: 12px;
        }
        .doc-totals .row.grand .amount { color: #facc15; }
        .doc-totals .amount { font-family: 'Courier New', monospace; white-space: nowrap; }

        .amount-words {
            border: 1px dashed #c7d7ea;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 10.5px;
            line-height: 1.5;
            color: #334155;
            margin-bottom: 20px;
            background: #fbfdff;
        }
        .amount-words strong { color: #132c52; }

        .completion-note {
            border: 1px solid #dbe5f1;
            border-radius: 8px;
            background: #f8fafd;
            padding: 11px 14px;
            font-size: 10.5px;
            line-height: 1.65;
            color: #334155;
            margin-bottom: 26px;
        }
        .completion-note strong { color: #132c52; }

        .signature-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-top: 42px;
        }
        .signature-box {
            border-top: 1.5px solid #132c52;
            padding-top: 6px;
            text-align: center;
            font-size: 10px;
            font-weight: 800;
            color: #132c52;
            line-height: 1.4;
        }
        .signature-box span {
            display: block;
            font-size: 9px;
            font-weight: 600;
            color: #64748b;
            margin-top: 2px;
        }

        .doc-page-footer {
            margin-top: 26px;
            padding-top: 8px;
            border-top: 1px solid #dbe5f1;
            display: flex;
            justify-content: space-between;
            gap: 12px;
            font-size: 9px;
            font-weight: 600;
            color: #64748b;
        }

        @media (max-width: 720px) {
            body { padding: 14px 12px 28px; }
            .doc-body { padding: 20px 20px 32px; }
            .doc-letterhead { padding: 20px 20px 12px; }
            .doc-meta-grid,
            .doc-parties,
            .signature-row { grid-template-columns: 1fr; }
        }

        @media print {
            @page { size: A4; margin: 0; }
            body {
                background: #ffffff;
                padding: 0;
                font-size: 12px;
            }
            .no-print { display: none !important; }
            .doc-paper {
                width: 100%;
                max-width: 100%;
                min-height: auto;
                border: none;
                box-shadow: none;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>
    @php
        $isWorkCompletion = ($documentType ?? 'delivery_challan') === 'work_completion';
        $isBodyOnly = request()->query('print_mode') === 'body_only';
        $customHeader = !$isBodyOnly && $company && $company->header_image && $company->letterhead_type !== 'full_page';
        $customFooter = !$isBodyOnly && $company && $company->footer_image && $company->letterhead_type !== 'full_page';
        $fullPageImage = !$isBodyOnly && $company && $company->letterhead_type === 'full_page' ? $company->full_letterhead_image_url : null;
        $officialLetterhead = $resolution['official_letterhead'] ?? [];
        $headerUrl = $customHeader ? $company->header_image_url : (!empty($officialLetterhead['header_image_url']) ? $officialLetterhead['header_image_url'] : null);
        $footerUrl = $customFooter ? $company->footer_image_url : (!empty($officialLetterhead['footer_image_url']) ? $officialLetterhead['footer_image_url'] : null);
        $topPadding = $customHeader ? ($company->body_top_margin ?: 150) : 0;
        $bottomPadding = $customFooter ? ($company->body_bottom_margin ?: 90) : 0;
        $sidePadding = ($customHeader || $fullPageImage) ? ($company->body_side_margin ?: 44) : 44;
        $docDate = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : now()->format('d-m-Y');
        $taxRate = (float) ($gstRate ?? 0);
        $taxAmount = (float) ($gstAmount ?? 0);
        $deduction = (float) ($taxDeduction ?? 0);
        $gross = (float) ($grossTotal ?? 0);
        $grand = (float) ($grandTotal ?? ($gross + $taxAmount - $deduction));
        $words = \App\Services\CompanyTemplateResolver::amountToWords($grand);
        $subject = $bill->head_of_account ?: ($bill->milestone_description ?: ($company?->default_subject ?: 'Supply of Procurement / General Store Items'));
        $unitsPresent = collect($items)->contains(fn ($row) => !empty($row['unit']));
    @endphp

    <div class="no-print">
        <div class="doc-actions">
            <a href="{{ route('bills.show', $bill) }}" class="btn btn-outline">&larr; Back to Bill</a>
            <a href="{{ route('bills.quotation', [$bill, 1]) }}?company_id={{ $company?->id }}" class="btn btn-outline">Back to Quotation</a>
        </div>
        <div class="doc-actions">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                Print {{ $documentTitle }}
            </button>
        </div>
    </div>

    <div class="doc-paper"
         style="{{ $fullPageImage ? 'background-image: url(' . $fullPageImage . '); background-size: 100% 100%; background-repeat: no-repeat;' : '' }}">
        @if($headerUrl)
            <div class="doc-header-banner">
                <img src="{{ $headerUrl }}" alt="{{ $vendorName }} Header">
            </div>
        @else
            <div class="doc-letterhead">
                <div>
                    <div class="doc-company-name">{{ $vendorName }}</div>
                    <div class="doc-company-meta">
                        {{ $vendorAddress }}
                        @if($vendorPhone) &nbsp;|&nbsp; {{ $vendorPhone }} @endif
                        @if($vendorEmail) &nbsp;|&nbsp; {{ $vendorEmail }} @endif
                    </div>
                </div>
                <div class="doc-letterhead-badge">
                    <div><strong>NTN:</strong> {{ $vendorNtn ?: '-' }}</div>
                    <div><strong>STRN / GST:</strong> {{ $vendorStrn ?: '-' }}</div>
                    @if(!empty($vendorSst))
                        <div><strong>SST:</strong> {{ $vendorSst }}</div>
                    @endif
                    <div><strong>Vendor #:</strong> {{ $vendorNo ?: '-' }}</div>
                </div>
            </div>
        @endif

        <div class="doc-body" style="padding-top: {{ $topPadding ? $topPadding . 'px' : '24px' }}; padding-bottom: {{ $bottomPadding ? ($bottomPadding + 44) . 'px' : '44px' }}; padding-left: {{ $sidePadding }}px; padding-right: {{ $sidePadding }}px;">
            <div class="doc-title-wrap">
                <div class="doc-title">{{ $documentTitle }}</div>
                <div class="doc-subtitle">Bill #{{ $bill->bill_number }} &bull; {{ $docDate }}</div>
            </div>

            <div class="doc-meta-grid">
                <div class="doc-meta-card">
                    <div class="lbl">Document No.</div>
                    <strong>{{ ($isWorkCompletion ? 'WCC' : 'DC') }}-{{ $bill->bill_number }}-{{ $company?->id ?? '0' }}</strong>
                </div>
                <div class="doc-meta-card">
                    <div class="lbl">Date</div>
                    <strong>{{ $docDate }}</strong>
                </div>
                <div class="doc-meta-card">
                    <div class="lbl">Bill Reference</div>
                    <strong>Bill #{{ $bill->bill_number }}</strong>
                    @if($bill->tender?->reference_no)
                        <div>Tender: {{ $bill->tender->reference_no }}</div>
                    @endif
                </div>
                <div class="doc-meta-card">
                    <div class="lbl">Company / Supplier</div>
                    <strong>{{ $vendorName }}</strong>
                    <div>Vendor #: {{ $vendorNo ?: '-' }}</div>
                </div>
            </div>

            <div class="doc-parties">
                <div class="party-box">
                    <div class="party-title">{{ $isWorkCompletion ? 'Work Performed For' : 'Deliver To' }}</div>
                    <strong>{{ $customerName }}</strong><br>
                    {{ $customerAddress }}
                    @if($customerDept)<br>{{ $customerDept }}@endif
                </div>
                <div class="party-box">
                    <div class="party-title">{{ $isWorkCompletion ? 'Completed By' : 'Dispatch From' }}</div>
                    <strong>{{ $vendorName }}</strong><br>
                    {{ $vendorAddress }}
                    @if($vendorPhone)<br>{{ $vendorPhone }}@endif
                </div>
            </div>

            <div class="work-subject">
                <strong>{{ $isWorkCompletion ? 'Work / Supply Description:' : 'Subject:' }}</strong>
                {{ $subject }}
            </div>

            <table class="doc-table">
                <thead>
                    <tr>
                        <th style="width: 42px;" class="center">S#</th>
                        <th>Description of Items / Work</th>
                        @if($unitsPresent)
                            <th style="width: 62px;" class="center">Unit</th>
                        @endif
                        <th style="width: 70px;" class="center">Qty</th>
                        @if($isWorkCompletion)
                            <th style="width: 95px;" class="num">Rate</th>
                            <th style="width: 110px;" class="num">Amount (PKR)</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $index => $row)
                        <tr>
                            <td class="center">{{ $index + 1 }}</td>
                            <td>{{ $row['name'] }}</td>
                            @if($unitsPresent)
                                <td class="center">{{ $row['unit'] ?: '-' }}</td>
                            @endif
                            <td class="center">{{ number_format((float) $row['qty']) }}</td>
                            @if($isWorkCompletion)
                                <td class="num">{{ number_format((float) $row['unit_price'], 2) }}</td>
                                <td class="num">{{ number_format((float) $row['total_price'], 2) }}</td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 3 + ($unitsPresent ? 1 : 0) + ($isWorkCompletion ? 2 : 0) }}" class="center" style="color: #64748b; padding: 18px;">No items found for this bill.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($isWorkCompletion)
                <div class="doc-totals">
                    <div class="row">
                        <span>Gross Amount</span>
                        <span class="amount">PKR {{ number_format($gross, 2) }}</span>
                    </div>
                    <div class="row">
                        <span>Sales Tax ({{ rtrim(rtrim(number_format($taxRate, 2), '0'), '.') }}%)</span>
                        <span class="amount">PKR {{ number_format($taxAmount, 2) }}</span>
                    </div>
                    @if($deduction > 0)
                        <div class="row">
                            <span>Tax Deduction</span>
                            <span class="amount">- PKR {{ number_format($deduction, 2) }}</span>
                        </div>
                    @endif
                    <div class="row grand">
                        <span>Grand Total</span>
                        <span class="amount">PKR {{ number_format($grand, 2) }}</span>
                    </div>
                </div>

                <div class="amount-words">
                    <strong>Amount in Words:</strong> {{ $words }}
                </div>

                <div class="completion-note">
                    <strong>Declaration:</strong> We hereby certify that the work / supply described above has been completed in accordance with the approved scope and specifications, and the quantities recorded against Bill #{{ $bill->bill_number }} are true and correct. This certificate is issued for record, verification and payment processing purposes.
                </div>
            @else
                <div class="amount-words">
                    <strong>Note:</strong> This delivery challan confirms the dispatch of the listed items against Bill #{{ $bill->bill_number }}. Please verify the quantities at the time of receipt.
                </div>
            @endif

            <div class="signature-row">
                <div class="signature-box">
                    Prepared By
                    <span>{{ $vendorName }}</span>
                </div>
                <div class="signature-box">
                    {{ $isWorkCompletion ? 'Verified By' : 'Checked By' }}
                    <span>{{ $customerDept ?: 'Authorized Officer' }}</span>
                </div>
                <div class="signature-box">
                    {{ $isWorkCompletion ? 'Approved By' : 'Received By' }}
                    <span>Signature &amp; Stamp</span>
                </div>
            </div>

            <div class="doc-page-footer">
                <span>{{ $vendorName }}{{ $vendorNtn ? ' | NTN: ' . $vendorNtn : '' }}</span>
                <span>{{ $documentTitle }} &bull; Bill #{{ $bill->bill_number }}</span>
            </div>
        </div>

        @if($footerUrl)
            <div class="doc-footer-banner">
                <img src="{{ $footerUrl }}" alt="{{ $vendorName }} Footer">
            </div>
        @endif
    </div>
</body>
</html>
