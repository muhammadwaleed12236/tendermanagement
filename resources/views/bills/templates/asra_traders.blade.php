@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'Repair Furniture'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Asra Traders')));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->contact_number ?? ($company->phone ?? ($chosenCompany->contact_number ?? '')));
    $vNtn = $vendorNtn ?? ($company->ntn ?? ($company->ntn_number ?? ($chosenCompany->ntn ?? '')));
    $vStrn = $vendorStrn ?? ($company->gst ?? ($company->gst_number ?? ($chosenCompany->gst ?? '')));
    $vSst = $vendorSst ?? ($company->sst ?? ($company->sst_number ?? ($chosenCompany->sst ?? '')));
    $vNo = $vendorNo ?? ($company->vendor_no ?? ($company->vendor_number ?? ($chosenCompany->vendor_no ?? '')));

    $taxModeResolved = $taxInfo['mode'] ?? ($taxMode ?? ($taxType ?? ''));
    $isSstDoc = ($docType === 'sindh_sales_tax_invoice')
        || ($taxModeResolved === 'sst_15')
        || (stripos($taxLabelShort ?? ($taxLabel ?? ''), 'SST') !== false);
    $taxShort = $isSstDoc ? 'SST' : 'GST';
    $salesTaxNo = $isSstDoc ? ($vSst ?: $vStrn) : ($vStrn ?: $vSst);
    $fmtRate = CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxRate ?? 0), false);
    $taxRateLabel = $fmtRate . '%';
    $vUpper = strtoupper((string) $vName);
@endphp

<style>
    .tpl-asra-traders {
        font-family: 'Roboto', Arial, 'Inter', sans-serif;
        color: #111827;
        font-size: 10pt;
        line-height: 1.36;
    }
    .tpl-asra-traders * { box-sizing: border-box; }

    /* Top Row */
    .tpl-asra-traders .as-top-row {
        display: table;
        width: 100%;
        table-layout: fixed;
        margin-bottom: 10px;
    }
    .tpl-asra-traders .as-top-left {
        display: table-cell;
        width: 63%;
        vertical-align: middle;
        padding-right: 16px;
    }
    .tpl-asra-traders .as-top-right {
        display: table-cell;
        width: 37%;
        vertical-align: top;
    }
    .tpl-asra-traders .as-heading {
        font-size: 19pt;
        font-weight: 700;
        text-decoration: underline;
        text-transform: uppercase;
        color: #000000;
        margin: 0;
        line-height: 1.15;
    }
    .tpl-asra-traders .as-sub-reg {
        font-size: 8.5pt;
        font-weight: 600;
        color: #1f2937;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        margin-top: 3px;
    }

    /* Info Cards */
    .tpl-asra-traders .as-card {
        border: 1.25px solid #1f2937;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 8px;
        background: #ffffff;
    }
    .tpl-asra-traders .as-card-hdr {
        background: #e5e7eb;
        padding: 4px 10px;
        font-size: 10pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.02em;
        border-bottom: 1px solid #4b5563;
        color: #000000;
        text-align: left;
    }
    .tpl-asra-traders .as-card-hdr--center {
        text-align: center;
    }
    .tpl-asra-traders .as-card-body {
        padding: 6px 10px;
        font-size: 9.5pt;
        line-height: 1.38;
        color: #000000;
    }
    .tpl-asra-traders table.as-kv-grid {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-asra-traders table.as-kv-grid td {
        border: none;
        padding: 1.5px 2px;
        vertical-align: top;
        font-size: 9.5pt;
        color: #000000;
        line-height: 1.35;
    }
    .tpl-asra-traders .as-kv-lbl {
        width: 118px;
        white-space: nowrap;
        font-weight: 400;
    }
    .tpl-asra-traders .as-icon-line {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 2px 0;
    }
    .tpl-asra-traders .as-icon-line svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        color: #111827;
    }

    /* Iconic Rounded-Left / Chamfered-Right Sale Type Pill + Trailing Line */
    .tpl-asra-traders .as-sale-wrap {
        display: flex;
        align-items: center;
        margin: 10px 0;
        width: 100%;
    }
    .tpl-asra-traders .as-sale-pill {
        display: inline-flex;
        align-items: stretch;
        max-width: 96%;
    }
    .tpl-asra-traders .as-sale-label {
        background: #e5e7eb;
        border: 1.25px solid #1f2937;
        border-right: none;
        border-radius: 6px 0 0 6px;
        padding: 3.5px 10px 3.5px 12px;
        font-size: 10pt;
        font-weight: 700;
        text-transform: uppercase;
        color: #000000;
        line-height: 1.25;
        display: inline-flex;
        align-items: center;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
    }
    .tpl-asra-traders .as-sale-cap {
        display: block;
        width: 22px;
        flex-shrink: 0;
        margin-left: -1px;
    }
    .tpl-asra-traders .as-sale-line {
        flex: 1;
        border-top: 1px solid #374151;
        height: 0;
        margin-left: -5px;
    }

    /* Bordered Rounded Table With Seamless Hanging Right Summary */
    .tpl-asra-traders table.as-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 12px;
        background: transparent;
    }
    .tpl-asra-traders table.as-table th,
    .tpl-asra-traders table.as-table td {
        border-right: 1.25px solid #1f2937;
        border-bottom: 1.25px solid #1f2937;
        padding: 6px 8px;
        vertical-align: middle;
        color: #000000;
    }
    /* Align hanging summary left border with upper column boundary (no 1px border-collapse separate step) */
    .tpl-asra-traders table.as-table:not(.as-table--sti):not(.as-table--dcwc) thead th:nth-child(2),
    .tpl-asra-traders table.as-table:not(.as-table--sti):not(.as-table--dcwc) tbody tr.as-item-row td:nth-child(2) {
        border-right: none;
    }
    .tpl-asra-traders table.as-table:not(.as-table--sti):not(.as-table--dcwc) thead th:nth-child(3),
    .tpl-asra-traders table.as-table:not(.as-table--sti):not(.as-table--dcwc) tbody tr.as-item-row td:nth-child(3) {
        border-left: 1.25px solid #1f2937;
    }
    .tpl-asra-traders table.as-table.as-table--sti thead th:nth-child(4),
    .tpl-asra-traders table.as-table.as-table--sti tbody tr.as-item-row td:nth-child(4) {
        border-right: none;
    }
    .tpl-asra-traders table.as-table.as-table--sti thead th:nth-child(5),
    .tpl-asra-traders table.as-table.as-table--sti tbody tr.as-item-row td:nth-child(5) {
        border-left: 1.25px solid #1f2937;
    }
    .tpl-asra-traders table.as-table thead th {
        background: #e5e7eb;
        border-top: 1.25px solid #1f2937;
        font-weight: 700;
        font-size: 9.5pt;
        text-align: center;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .tpl-asra-traders table.as-table thead th:first-child {
        border-left: 1.25px solid #1f2937;
        border-top-left-radius: 6px;
    }
    .tpl-asra-traders table.as-table thead th:last-child {
        border-right: 1.25px solid #1f2937;
        border-top-right-radius: 6px;
    }
    .tpl-asra-traders table.as-table tbody tr.as-item-row td {
        background: #ffffff;
        font-size: 9.5pt;
        font-weight: 400;
        line-height: 1.3;
    }
    .tpl-asra-traders table.as-table tbody tr.as-item-row td:first-child {
        border-left: 1.25px solid #1f2937;
    }
    .tpl-asra-traders table.as-table tbody tr.as-item-row td:last-child {
        border-right: 1.25px solid #1f2937;
    }
    .tpl-asra-traders table.as-table tbody tr.as-item-row.is-last-item td:first-child {
        border-bottom-left-radius: 6px;
    }
    .tpl-asra-traders table.as-table tbody tr.as-item-row.is-last-item.no-summary-row td:last-child {
        border-bottom-right-radius: 6px;
    }
    .tpl-asra-traders table.as-table tbody tr.as-sum-row td.as-sum-spacer {
        border: none !important;
        background: transparent !important;
        padding: 0;
    }
    .tpl-asra-traders table.as-table tbody tr.as-sum-row td.as-sum-lbl {
        border-left: 1.25px solid #1f2937;
        background: #ffffff;
        text-align: right;
        font-weight: 600;
        font-size: 9.5pt;
        padding: 5px 8px;
        white-space: nowrap;
    }
    .tpl-asra-traders table.as-table tbody tr.as-sum-row td.as-sum-val {
        border-right: 1.25px solid #1f2937;
        background: #ffffff;
        text-align: right;
        font-weight: 700;
        font-size: 10pt;
        padding: 5px 8px;
        white-space: nowrap;
    }
    .tpl-asra-traders table.as-table tbody tr.as-sum-row.is-total td.as-sum-lbl {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 10.5pt;
        text-transform: uppercase;
        border-bottom-left-radius: 6px;
    }
    .tpl-asra-traders table.as-table tbody tr.as-sum-row.is-total td.as-sum-val {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 10.5pt;
        border-bottom-right-radius: 6px;
    }

    /* Left-Aligned Signature Block */
    .tpl-asra-traders .as-auth-sign {
        margin-top: 22px;
        position: relative;
        font-size: 10pt;
        color: #000000;
    }
    .tpl-asra-traders .as-sign-pair {
        display: inline-flex;
        align-items: flex-start;
        gap: 6px;
    }
    .tpl-asra-traders .as-sign-line-col {
        position: relative;
        width: 225px;
        text-align: center;
        padding-top: 11px;
    }
    .tpl-asra-traders .as-sign-rule {
        border-top: 1.25px solid #1f2937;
        margin-bottom: 4px;
    }

    /* Delivery Challan / Work Completion */
    .tpl-asra-traders .as-date-pill {
        display: inline-block;
        background: #e5e7eb;
        border: 1.25px solid #1f2937;
        border-radius: 6px;
        padding: 5px 14px;
        font-size: 10pt;
        font-weight: 700;
        color: #000000;
    }
    .tpl-asra-traders .as-date-blank {
        display: inline-block;
        width: 118px;
        border-bottom: 1.25px solid #111827;
        height: 13px;
        margin-left: 6px;
        vertical-align: baseline;
    }
</style>

<div class="tpl-asra-traders">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $stiSub = $docType === 'sindh_sales_tax_invoice' ? 'SALES TAX INVOICE • GOVERNMENT OF SINDH REGISTERED' : 'SALES TAX INVOICE • GOVERNMENT OF PAKISTAN REGISTERED';
            $itemList = collect($items)->values();
            $itemCount = $itemList->count();
            $midIdx = $itemCount > 0 ? (int) floor(($itemCount - 1) / 2) : 0;
            $taxWord = $docType === 'sindh_sales_tax_invoice' ? 'Sindh Sales Tax' : 'Sales Tax';
        @endphp

        <div class="as-top-row">
            <div class="as-top-left">
                <div class="as-heading" style="text-decoration: none; font-size: 18pt;">{{ $stiHeading }}</div>
                <div class="as-sub-reg">{{ $stiSub }}</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr as-card-hdr--center">INVOICE DETAILS</div>
                    <div class="as-card-body">
                        <div class="as-icon-line">
                            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                            <span>S. No.: <strong>{{ $bNo ?: '-' }}</strong></span>
                        </div>
                        <div class="as-icon-line">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            <span>Date: <span class="as-date-blank" style="width: 112px;">&nbsp;</span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">SUPPLIER / ISSUER</div>
            <div class="as-card-body">
                <table class="as-kv-grid">
                    <tr>
                        <td class="as-kv-lbl">Company Name:</td>
                        <td style="font-weight: 700;">{{ $vUpper }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Address:</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Phone:</td>
                        <td>
                            <span>{{ $vPhone ?: '-' }}</span>
                            <span style="display:inline-block; width: 34px;"></span>
                            <span>ST Registration No.</span>
                            <span style="display:inline-block; width: 10px;"></span>
                            <span>{{ $salesTaxNo ?: '-' }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">BILL TO / BUYER</div>
            <div class="as-card-body">
                <table class="as-kv-grid">
                    <tr>
                        <td class="as-kv-lbl">Buyer of Buyers:</td>
                        <td style="font-weight: 700;">{{ $cName }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Address:</td>
                        <td>{{ $cAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Phone:</td>
                        <td>
                            <span>{{ $cPhone ?: '-' }}</span>
                            <span style="display:inline-block; width: 96px;"></span>
                            <span>ST Registration No.</span>
                            <span style="display:inline-block; width: 10px;"></span>
                            <span>{{ $cStrn ?: '-' }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="as-sale-wrap">
            <div class="as-sale-pill">
                <span class="as-sale-label">SALE TYPE: {{ strtoupper($subj) }}</span>
                <svg class="as-sale-cap" viewBox="0 0 22 28" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="0,0.6 21,0.6 9,27.4 0,27.4" fill="#e5e7eb"/>
                    <polyline points="0,0.6 21,0.6 9,27.4 0,27.4" fill="none" stroke="#1f2937" stroke-width="1.3" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="as-sale-line"></div>
        </div>

        <table class="orig-items-table as-table as-table--sti">
            <thead>
                <tr>
                    <th style="width: 6.5%;">QTY</th>
                    <th style="width: 31.5%;">PARTICULAR OF GOODS</th>
                    <th style="width: 10%;">UNIT<br>PRICE</th>
                    <th style="width: 13%;">VALUE<br>EXCLUDING<br>{{ strtoupper($taxWord) }}</th>
                    <th style="width: 13%;">RATE OF<br>{{ strtoupper($taxWord) }}<br>({{ $taxRateLabel }})</th>
                    <th style="width: 13%;">TOTAL<br>{{ strtoupper($taxWord) }}<br>PAYABLE</th>
                    <th style="width: 13%;">VALUE<br>INCLUDING<br>{{ strtoupper($taxWord) }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $isLast = ($idx === $itemCount - 1);
                    @endphp
                    <tr class="orig-item-row as-item-row {{ $isLast ? 'is-last-item' : '' }}">
                        <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ $idx === $midIdx ? CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) : '' }}</td>
                        <td style="text-align: center;">{{ $idx === $midIdx ? CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) : '' }}</td>
                        <td style="text-align: center;">{{ $idx === $midIdx ? $taxRateLabel : '' }}</td>
                        <td style="text-align: center;">{{ $idx === $midIdx ? CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) : '' }}</td>
                        <td style="text-align: center;">{{ $idx === $midIdx ? CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) : '' }}</td>
                    </tr>
                @empty
                    <tr class="as-item-row is-last-item">
                        <td style="text-align: center;">-</td>
                        <td>No items found.</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">{{ $taxRateLabel }}</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                    </tr>
                @endforelse
                <tr class="as-sum-row">
                    <td colspan="4" class="as-sum-spacer"></td>
                    <td colspan="2" class="as-sum-lbl">Sub Total (Excl. Tax):</td>
                    <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                </tr>
                <tr class="as-sum-row">
                    <td colspan="4" class="as-sum-spacer"></td>
                    <td colspan="2" class="as-sum-lbl">{{ $taxWord }} ({{ $taxRateLabel }}):</td>
                    <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                </tr>
                <tr class="as-sum-row is-total">
                    <td colspan="4" class="as-sum-spacer"></td>
                    <td colspan="2" class="as-sum-lbl">TOTAL PAYABLE:</td>
                    <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="as-auth-sign lh-sig-spaced">
            <div class="as-sign-pair">
                <span>Authorized Signature:</span>
                <div class="as-sign-line-col">
                    @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 114, 'align' => 'center'])
                    <div class="as-sign-rule"></div>
                    <div style="font-weight: 700; font-size: 9.5pt;">For {{ $vUpper }}</div>
                </div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
            $itemList = collect($items)->values();
            $itemCount = $itemList->count();
        @endphp
        <div style="text-align: right; margin-bottom: 10px;">
            <span class="as-date-pill">DATE: <span class="as-date-blank">&nbsp;</span></span>
        </div>

        <div style="font-size: 10.5pt; margin-bottom: 10px;">
            <div style="font-weight: 700; font-style: italic;">To,</div>
            <div style="font-weight: 700; padding-left: 36px; line-height: 1.35;">
                {{ $cName }}@if($cAddr)<br>{{ $cAddr }}@endif
            </div>
        </div>

        <hr style="border: none; border-top: 1.5px solid #1f2937; margin: 10px 0 12px;">

        <div style="text-align: center; font-size: 16pt; font-weight: 700; text-decoration: underline; margin-bottom: 12px; color: #000000;">
            {{ $dcHeading }}
        </div>

        <table class="orig-items-table as-table as-table--dcwc" style="margin-bottom: 24px;">
            <thead>
                <tr>
                    <th style="width: 10%;">S. #</th>
                    <th style="width: 72%;">PARTICULARS OF ITEMS</th>
                    <th style="width: 18%;">QUANTITY</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $isLast = ($idx === $itemCount - 1);
                    @endphp
                    <tr class="orig-item-row as-item-row {{ $isLast ? 'is-last-item no-summary-row' : '' }}">
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @empty
                    <tr class="as-item-row is-last-item no-summary-row">
                        <td style="text-align: center;">-</td>
                        <td>No items found.</td>
                        <td style="text-align: center;">-</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="lh-sig-spaced" style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 64px; position: relative;">
            <div style="border-top: 1.5px solid #1f2937; padding-top: 5px; width: 225px; font-weight: 700; font-size: 10pt; position: relative; text-align: left;">
                @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 114, 'align' => 'center'])
                M/S. {{ $vUpper }}
            </div>
            <div style="border-top: 1.5px solid #1f2937; padding-top: 5px; width: 225px; text-align: center; font-weight: 700; font-size: 10pt;">
                RECEIVING SIGNATURE
            </div>
        </div>

        <hr style="border: none; border-top: 1.5px solid #1f2937; margin: 28px 0 0;">

    @elseif($docType === 'quotation')
        @php
            $itemList = collect($items)->values();
            $itemCount = $itemList->count();
        @endphp
        <div class="as-top-row">
            <div class="as-top-left" style="text-align: left;">
                <div class="as-heading">QUOTATION / ESTIMATE</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr as-card-hdr--center">ESTIMATE DETAILS</div>
                    <div class="as-card-body">
                        <div>NTN #: {{ $vNtn ?: '-' }}</div>
                        <div>Sale Tax #: {{ $salesTaxNo ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="font-size: 10pt; margin-bottom: 10px;">
            <div style="font-weight: 400;">To,</div>
            <div style="font-weight: 700; padding-left: 36px; line-height: 1.35;">
                {{ $cName }}@if($cAddr)<br>{{ $cAddr }}@endif
            </div>
        </div>

        <hr style="border: none; border-top: 1.25px solid #1f2937; margin: 8px 0 8px;">

        <div style="text-align: center; font-weight: 700; font-size: 11pt; margin-bottom: 10px; color: #000000; text-transform: uppercase;">
            SUBJECT: {{ strtoupper($subj) }}
        </div>

        <table class="orig-items-table as-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S. #</th>
                    <th style="width: 52%;">PARTICULARS</th>
                    <th style="width: 13%;">QUANTITY</th>
                    <th style="width: 13%;">RATE</th>
                    <th style="width: 14%;">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                        $isLast = ($idx === $itemCount - 1);
                    @endphp
                    <tr class="orig-item-row as-item-row {{ $isLast ? 'is-last-item' : '' }}">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @empty
                    <tr class="as-item-row is-last-item">
                        <td style="text-align: center;">-</td>
                        <td>No items found.</td>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: right;">0</td>
                        <td style="text-align: right;">0</td>
                    </tr>
                @endforelse
                @if(!empty($showTaxRow))
                    <tr class="as-sum-row">
                        <td colspan="2" class="as-sum-spacer"></td>
                        <td colspan="2" class="as-sum-lbl">Sub Total (Amount):</td>
                        <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr class="as-sum-row">
                        <td colspan="2" class="as-sum-spacer"></td>
                        <td colspan="2" class="as-sum-lbl">{{ $taxRateLabel }} {{ $taxShort }}:</td>
                        <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                @endif
                <tr class="as-sum-row is-total">
                    <td colspan="2" class="as-sum-spacer"></td>
                    <td colspan="2" class="as-sum-lbl">TOTAL AMOUNT:</td>
                    <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="as-auth-sign lh-sig-spaced">
            <div class="as-sign-pair">
                <span>Authorized Signature:</span>
                <div class="as-sign-line-col">
                    @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 114, 'align' => 'center'])
                    <div class="as-sign-rule"></div>
                    <div style="font-weight: 700; font-size: 9.5pt;">For {{ $vUpper }}</div>
                </div>
            </div>
        </div>

        <hr style="border: none; border-top: 1.5px solid #1f2937; margin: 24px 0 0;">

    @else
        {{-- Standard Bill / Cash Memo (With Tax / Without Tax) --}}
        @php
            $itemList = collect($items)->values();
            $itemCount = $itemList->count();
        @endphp
        <div class="as-top-row">
            <div class="as-top-left" style="text-align: center;">
                <div class="as-heading">BILL / CASH MEMO</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr as-card-hdr--center">BILL DETAILS</div>
                    <div class="as-card-body">
                        <div>S. No.: <strong>{{ $bNo ?: '-' }}</strong></div>
                        <div>NTN #: {{ $vNtn ?: '-' }}</div>
                        <div>Sale Tax #: {{ $salesTaxNo ?: '-' }}</div>
                        <div>Vendor #: {{ $vNo ?: '-' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">SUPPLIER / ISSUER</div>
            <div class="as-card-body">
                <table class="as-kv-grid">
                    <tr>
                        <td class="as-kv-lbl">Company Name:</td>
                        <td style="font-weight: 700;">{{ $vUpper }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Address:</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Phone:</td>
                        <td>
                            <span>{{ $vPhone ?: '-' }}</span>
                            <span style="display:inline-block; width: 34px;"></span>
                            <span>ST Registration No.</span>
                            <span style="display:inline-block; width: 10px;"></span>
                            <span>{{ $salesTaxNo ?: '-' }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">BILL TO / BUYER</div>
            <div class="as-card-body">
                <table class="as-kv-grid">
                    <tr>
                        <td class="as-kv-lbl">Buyer of Buyers:</td>
                        <td style="font-weight: 700;">{{ $cName }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Address:</td>
                        <td>{{ $cAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="as-kv-lbl">Phone:</td>
                        <td>
                            <span>{{ $cPhone ?: '-' }}</span>
                            <span style="display:inline-block; width: 96px;"></span>
                            <span>ST Registration No.</span>
                            <span style="display:inline-block; width: 10px;"></span>
                            <span>{{ $cStrn ?: '-' }}</span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="as-sale-wrap">
            <div class="as-sale-pill">
                <span class="as-sale-label">SALE TYPE: {{ strtoupper($subj) }}</span>
                <svg class="as-sale-cap" viewBox="0 0 22 28" preserveAspectRatio="none" aria-hidden="true">
                    <polygon points="0,0.6 21,0.6 9,27.4 0,27.4" fill="#e5e7eb"/>
                    <polyline points="0,0.6 21,0.6 9,27.4 0,27.4" fill="none" stroke="#1f2937" stroke-width="1.3" stroke-linejoin="round"/>
                </svg>
            </div>
            <div class="as-sale-line"></div>
        </div>

        <table class="orig-items-table as-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S. #</th>
                    <th style="width: 52%;">PARTICULARS OF ITEMS</th>
                    <th style="width: 13%;">QUANTITY</th>
                    <th style="width: 13%;">RATE</th>
                    <th style="width: 14%;">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                        $isLast = ($idx === $itemCount - 1);
                    @endphp
                    <tr class="orig-item-row as-item-row {{ $isLast ? 'is-last-item' : '' }}">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @empty
                    <tr class="as-item-row is-last-item">
                        <td style="text-align: center;">-</td>
                        <td>No items found.</td>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: right;">0</td>
                        <td style="text-align: right;">0</td>
                    </tr>
                @endforelse
                @if(!empty($showTaxRow))
                    <tr class="as-sum-row">
                        <td colspan="2" class="as-sum-spacer"></td>
                        <td colspan="2" class="as-sum-lbl">Sub Total (Amount):</td>
                        <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr class="as-sum-row">
                        <td colspan="2" class="as-sum-spacer"></td>
                        <td colspan="2" class="as-sum-lbl">{{ $taxRateLabel }} {{ $taxShort }}:</td>
                        <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                @endif
                <tr class="as-sum-row is-total">
                    <td colspan="2" class="as-sum-spacer"></td>
                    <td colspan="2" class="as-sum-lbl">TOTAL AMOUNT:</td>
                    <td class="as-sum-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="as-auth-sign lh-sig-spaced">
            <div class="as-sign-pair">
                <span>Authorized Signature:</span>
                <div class="as-sign-line-col">
                    @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 114, 'align' => 'center'])
                    <div class="as-sign-rule"></div>
                    <div style="font-weight: 700; font-size: 9.5pt;">For {{ $vUpper }}</div>
                </div>
            </div>
        </div>
    @endif
</div>
