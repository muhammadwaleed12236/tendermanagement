@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Al Madina Enterprises'));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->phone ?? ($chosenCompany->phone ?? ''));
    $vEmail = $vendorEmail ?? ($company->email ?? ($chosenCompany->email ?? ''));
    $vWeb = $vendorWebsite ?? ($company->website ?? ($chosenCompany->website ?? ''));
    $vNtn = $vendorNtn ?? ($company->ntn_number ?? ($chosenCompany->ntn_number ?? ''));
    $vStrn = $vendorStrn ?? ($company->gst_number ?? ($chosenCompany->gst_number ?? ''));
    $vSst = $vendorSst ?? ($company->sst_number ?? ($chosenCompany->sst_number ?? ''));
    $vNo = $vendorNo ?? ($company->vendor_number ?? ($chosenCompany->vendor_number ?? ''));

    $taxModeResolved = $taxInfo['mode'] ?? ($taxMode ?? ($taxType ?? ''));
    $isSstDoc = ($docType === 'sindh_sales_tax_invoice')
        || ($taxModeResolved === 'sst_15')
        || (stripos($taxLabelShort ?? ($taxLabel ?? ''), 'SST') !== false);
    $taxShort = $isSstDoc ? 'SST' : 'GST';
    $salesTaxNo = $isSstDoc ? ($vSst ?: $vStrn) : ($vStrn ?: $vSst);
    $fmtRate = CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxRate ?? 0), false);
    $taxRateLabel = $fmtRate . '%';
    $wordsTotal = CompanyTemplateResolver::amountToWords((float) ($effectiveGrandTotal ?? 0));
@endphp

<style>
    .tpl-al-madina {
        font-family: 'Myriad Pro', 'Open Sans', 'Segoe UI', Arial, sans-serif;
        color: #000;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-al-madina * { box-sizing: border-box; }
    .tpl-al-madina .am-top-grid {
        display: table;
        width: 100%;
        table-layout: fixed;
        margin-bottom: 12px;
    }
    .tpl-al-madina .am-top-left {
        display: table-cell;
        width: 56%;
        vertical-align: top;
        padding-right: 14px;
    }
    .tpl-al-madina .am-top-right {
        display: table-cell;
        width: 44%;
        vertical-align: top;
        border-left: 2px solid #000;
        padding-left: 14px;
    }
    .tpl-al-madina .am-client-name {
        font-size: 13.5pt;
        font-weight: 700;
        color: #000;
        line-height: 1.25;
        margin-bottom: 3px;
    }
    .tpl-al-madina .am-client-addr {
        font-size: 10.5pt;
        font-weight: 400;
        color: #111;
    }
    .tpl-al-madina .am-meta-big {
        font-size: 13.5pt;
        font-weight: 700;
        line-height: 1.3;
    }
    .tpl-al-madina .am-meta-sub {
        font-size: 10.5pt;
        font-weight: 600;
        line-height: 1.35;
    }
    .tpl-al-madina .am-pill-row {
        display: table;
        width: 100%;
        margin: 10px 0 12px;
    }
    .tpl-al-madina .am-pill-line {
        display: table-cell;
        vertical-align: middle;
        width: auto;
    }
    .tpl-al-madina .am-pill-line-bar {
        border-top: 2px solid #000;
        height: 0;
        position: relative;
    }
    .tpl-al-madina .am-pill-center {
        display: table-cell;
        vertical-align: middle;
        width: 1%;
        white-space: nowrap;
        padding: 0 10px;
        text-align: center;
    }
    .tpl-al-madina .am-pill-box {
        display: inline-block;
        border: 2px solid #000;
        border-radius: 999px;
        padding: 4px 28px;
        font-size: 18pt;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: #fff;
        color: #000;
    }
    .tpl-al-madina .am-pill-box--gray {
        background: #e5e7eb;
        border-width: 1.5px;
        font-size: 16pt;
    }
    .tpl-al-madina .am-subject {
        font-size: 11pt;
        margin: 6px 0 10px;
    }
    .tpl-al-madina .am-subject strong { font-weight: 700; }
    .tpl-al-madina .am-subject span { text-decoration: underline; font-weight: 600; }
    .tpl-al-madina table.am-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .tpl-al-madina table.am-table th,
    .tpl-al-madina table.am-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-al-madina table.am-table thead th {
        background: #f3f4f6;
        font-weight: 700;
        font-size: 10.5pt;
        text-align: center;
        color: #000;
    }
    .tpl-al-madina table.am-table tbody td {
        font-size: 10.5pt;
        color: #000;
    }
    .tpl-al-madina .am-summary-bar {
        display: table;
        width: 100%;
        table-layout: fixed;
        border: 1.5px solid #000;
        margin-top: 8px;
        margin-bottom: 12px;
    }
    .tpl-al-madina .am-summary-cell {
        display: table-cell;
        vertical-align: middle;
        text-align: center;
        padding: 8px 10px;
        border-right: 1.5px solid #000;
    }
    .tpl-al-madina .am-summary-cell:last-child { border-right: none; }
    .tpl-al-madina .am-summary-label {
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        display: block;
        margin-bottom: 2px;
    }
    .tpl-al-madina .am-summary-val {
        font-size: 14pt;
        font-weight: 700;
        display: block;
    }
    .tpl-al-madina .am-summary-cell--grand {
        background: #e5e7eb;
    }
    .tpl-al-madina .am-summary-cell--grand .am-summary-val {
        font-size: 16pt;
    }
    .tpl-al-madina .am-summary-cell--black {
        background: #000;
        color: #fff;
    }
    .tpl-al-madina .am-sign-footer {
        display: table;
        width: 100%;
        margin-top: 22px;
        position: relative;
    }
    .tpl-al-madina .am-sign-line {
        display: table-cell;
        vertical-align: middle;
    }
    .tpl-al-madina .am-sign-line span {
        display: block;
        border-top: 2px solid #000;
        height: 0;
    }
    .tpl-al-madina .am-sign-text {
        display: table-cell;
        vertical-align: middle;
        width: 1%;
        white-space: nowrap;
        padding: 0 14px;
        font-weight: 700;
        font-size: 11pt;
        text-align: center;
    }
    .tpl-al-madina .am-sti-frame {
        border: 1px solid #111;
        padding: 14px 16px;
        background: #fff;
    }
    .tpl-al-madina .am-sti-parties {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .tpl-al-madina .am-sti-parties th {
        background: #000;
        color: #fff;
        font-weight: 700;
        font-size: 9.5pt;
        padding: 6px 10px;
        text-align: left;
        border: 1px solid #000;
        letter-spacing: 0.03em;
    }
    .tpl-al-madina .am-sti-parties td {
        border: 1px solid #000;
        padding: 8px 10px;
        vertical-align: top;
        width: 50%;
        font-size: 9.5pt;
    }
    .tpl-al-madina .am-icon-line {
        margin-top: 3px;
        display: flex;
        align-items: flex-start;
        gap: 6px;
    }
    .tpl-al-madina .am-icon-line svg {
        width: 11px;
        height: 11px;
        flex-shrink: 0;
        margin-top: 2px;
    }
    .tpl-al-madina .am-dc-sign {
        width: 100%;
        border-collapse: collapse;
        margin-top: 16px;
    }
    .tpl-al-madina .am-dc-sign td {
        border: 1px solid #000;
        width: 50%;
        padding: 10px 12px;
        vertical-align: top;
        height: 78px;
        position: relative;
    }
</style>

<div class="tpl-al-madina">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div class="am-sti-frame">
            <div class="am-pill-row" style="margin-top: 2px;">
                <div class="am-pill-line"><div class="am-pill-line-bar" style="border-width: 1.5px;"></div></div>
                <div class="am-pill-center">
                    <span class="am-pill-box" style="font-size: 16pt; border-width: 1.5px;">{{ $stiHeading }}</span>
                </div>
                <div class="am-pill-line"><div class="am-pill-line-bar" style="border-width: 1.5px;"></div></div>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 10pt; font-weight: 600; margin: 8px 0 10px;">
                <div>Serial No. : <span style="font-weight: 700;">{{ $bNo }}</span></div>
                <div>Supply Date : <span style="font-weight: 700;">{{ $bDate }}</span></div>
            </div>

            <table class="am-sti-parties">
                <thead>
                    <tr>
                        <th>SELLER / SUPPLIER (DENE WALA)</th>
                        <th>BUYER / RECIPIENT (LENE WALA)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div style="font-size: 11pt; font-weight: 700; margin-bottom: 4px;">{{ $vName }}</div>
                            @if($vAddr)
                                <div class="am-icon-line">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                    <span>{{ $vAddr }}</span>
                                </div>
                            @endif
                            @if($vPhone)
                                <div class="am-icon-line">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
                                    <span>{{ $vPhone }}</span>
                                </div>
                            @endif
                            @if($vEmail)
                                <div class="am-icon-line">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
                                    <span>{{ $vEmail }}</span>
                                </div>
                            @endif
                            @if($vWeb)
                                <div class="am-icon-line">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.93 6h-3.17a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.93 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96z"/></svg>
                                    <span>{{ $vWeb }}</span>
                                </div>
                            @endif
                            <div class="am-icon-line">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13z"/></svg>
                                <span>NTN No: {{ $vNtn }} @if($salesTaxNo) | {{ $isSstDoc ? 'SST' : 'STRN' }} No: {{ $salesTaxNo }} @endif</span>
                            </div>
                        </td>
                        <td>
                            <div style="font-size: 11pt; font-weight: 700; margin-bottom: 4px;">{{ $cName }}</div>
                            @if($cAddr)
                                <div class="am-icon-line">
                                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                    <span>{{ $cAddr }}</span>
                                </div>
                            @endif
                            @if($cNtn)
                                <div style="margin-top: 4px;"><strong>NTN #:</strong> {{ $cNtn }}</div>
                            @endif
                            @if($cStrn)
                                <div style="margin-top: 2px;"><strong>STRN #:</strong> {{ $cStrn }}</div>
                            @endif
                            @if($vNo)
                                <div style="margin-top: 2px;"><strong>Vendor #:</strong> {{ $vNo }}</div>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>

            <div class="am-subject"><strong>Subject:</strong> <span>{{ $subj }}</span></div>

            <table class="am-table">
                <thead>
                    <tr>
                        <th style="width: 6%;">Sr. #</th>
                        <th style="width: 31%;">Particulars / Description of Items</th>
                        <th style="width: 7%;">Qty</th>
                        <th style="width: 11%;">Unit Rate</th>
                        <th style="width: 10%;">Sales Tax Rate</th>
                        <th style="width: 12%;">Taxable Value</th>
                        <th style="width: 11%;">Sales Tax</th>
                        <th style="width: 12%;">Total (PKR)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                        @php
                            $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                            $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                            $unit = is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '');
                            $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                            $taxable = round($qty * $rate, 2);
                            $rTax = round($taxable * (((float) ($effectiveTaxRate ?? 0)) / 100), 2);
                            $rTotal = round($taxable + $rTax, 2);
                        @endphp
                        <tr>
                            <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                            <td style="text-align: left;">{{ $desc }}</td>
                            <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                            <td style="text-align: center;">{{ $taxRateLabel }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($taxable, true) }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, true) }}</td>
                            <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($rTotal, true) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="am-summary-bar" style="border-width: 1px;">
                <div class="am-summary-cell" style="background: #f9fafb;">
                    <span class="am-summary-label">Sub Total</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</span>
                </div>
                <div class="am-summary-cell" style="background: #f9fafb;">
                    <span class="am-summary-label">Sales Tax ({{ $taxRateLabel }})</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</span>
                </div>
                <div class="am-summary-cell am-summary-cell--black">
                    <span class="am-summary-label" style="color: #fff;">Grand Total</span>
                    <span class="am-summary-val" style="color: #fff;">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</span>
                </div>
            </div>

            <div style="font-size: 10pt; margin: 8px 0 18px;">
                <strong>Amount in Words:</strong> Pak Rupees {{ $wordsTotal }}.
            </div>

            <div style="display: flex; justify-content: flex-end; margin-bottom: 18px; position: relative;">
                <div style="text-align: center; min-width: 210px; position: relative;">
                    @include('bills.partials.stamp_overlay')
                    <div style="border-top: 1.5px solid #000; padding-top: 4px; font-weight: 700; font-size: 10.5pt;">
                        For {{ $vName }}
                    </div>
                </div>
            </div>

            <div class="am-sign-footer" style="margin-top: 6px;">
                <div class="am-sign-line"><span style="border-width: 1px;"></span></div>
                <div class="am-sign-text" style="font-size: 9.5pt; letter-spacing: 0.08em;">THANK YOU FOR YOUR BUSINESS!</div>
                <div class="am-sign-line"><span style="border-width: 1px;"></span></div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp
        <div class="am-top-grid">
            <div class="am-top-left">
                <div class="am-client-name">{{ $cName }}</div>
                @if($cAddr)<div class="am-client-addr">{{ $cAddr }}</div>@endif
            </div>
            <div class="am-top-right">
                <div class="am-meta-big" style="font-size: 12pt;">Dated:- <span style="display: inline-block; min-width: 110px; border-bottom: 1.5px solid #000; text-align: center;">{{ $bDate }}</span></div>
                @if($bNo)
                    <div class="am-meta-sub" style="margin-top: 4px;">Ref / Bill #: {{ $bNo }}</div>
                @endif
            </div>
        </div>

        <div class="am-pill-row">
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
            <div class="am-pill-center">
                <span class="am-pill-box am-pill-box--gray">{{ $dcHeading }}</span>
            </div>
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
        </div>

        <div class="am-subject"><strong>Subject:</strong> <span>{{ $subj }}</span></div>

        <table class="am-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Sr. #</th>
                    <th style="width: 74%;">{{ $docType === 'work_completion' ? 'Description of Work / Services' : 'Description of Items' }}</th>
                    <th style="width: 16%;">Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '');
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="am-dc-sign">
            <tr>
                <td>
                    @include('bills.partials.stamp_overlay')
                    <div style="font-weight: 700; font-size: 10pt; margin-bottom: 24px;">
                        {{ $docType === 'work_completion' ? 'Executed By:' : 'Delivered By:' }}
                    </div>
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                </td>
                <td>
                    <div style="font-weight: 700; font-size: 10pt; margin-bottom: 24px;">
                        {{ $docType === 'work_completion' ? 'Verified / Received By:' : 'Received By:' }}
                    </div>
                    <div style="font-size: 9.5pt; color: #333;">(Signature &amp; Stamp)</div>
                </td>
            </tr>
        </table>

    @else
        {{-- Standard Bill (With Tax / Without Tax) OR Quotation --}}
        @php
            $isQuote = ($docType === 'quotation');
            $bannerText = $isQuote ? 'QUOTATION' : 'BILL / CASH MEMO';
        @endphp
        <div class="am-top-grid">
            <div class="am-top-left">
                <div class="am-client-name">{{ $cName }}</div>
                @if($cAddr)<div class="am-client-addr">{{ $cAddr }}</div>@endif
            </div>
            <div class="am-top-right">
                @if(!$isQuote)
                    <div class="am-meta-big">Bill #: {{ $bNo }}</div>
                    @if($vNo)<div class="am-meta-big">Vendor #: {{ $vNo }}</div>@endif
                @endif
                @if($vNtn)<div class="am-meta-sub">NTN #: {{ $vNtn }}</div>@endif
                @if($salesTaxNo)<div class="am-meta-sub">{{ $isQuote ? 'Sales Tax / STRN #:' : 'Sale Tax #:' }} {{ $salesTaxNo }}</div>@endif
            </div>
        </div>

        <div class="am-pill-row">
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
            <div class="am-pill-center">
                <span class="am-pill-box">{{ $bannerText }}</span>
            </div>
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
        </div>

        <div class="am-subject"><strong>Subject:</strong> <span>{{ $subj }}</span></div>

        <table class="am-table">
            <thead>
                <tr>
                    <th style="width: 8%;">Sr. #</th>
                    <th style="width: 48%;">Particulars / Description of Items</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 16%;">Unit Rate</th>
                    <th style="width: 18%;">Total (PKR)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '');
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!empty($showTaxRow))
            <div class="am-summary-bar">
                <div class="am-summary-cell">
                    <span class="am-summary-label">SUB TOTAL</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</span>
                </div>
                <div class="am-summary-cell">
                    <span class="am-summary-label">SALES TAX {{ $taxShort }} ({{ $taxRateLabel }})</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</span>
                </div>
                <div class="am-summary-cell am-summary-cell--grand">
                    <span class="am-summary-label">GRAND TOTAL</span>
                    <span class="am-summary-val">RS. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</span>
                </div>
            </div>
        @else
            <div class="am-summary-bar">
                <div class="am-summary-cell" style="width: 52%; font-weight: 700; font-size: 10.5pt; line-height: 1.3;">
                    Rupees {{ $wordsTotal }} Only
                </div>
                <div class="am-summary-cell am-summary-cell--grand" style="width: 17%; font-weight: 700; font-size: 11.5pt; line-height: 1.2;">
                    GRAND<br>TOTAL
                </div>
                <div class="am-summary-cell am-summary-cell--grand" style="width: 31%;">
                    <span class="am-summary-val" style="font-size: 16pt;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}/-</span>
                </div>
            </div>
        @endif

        <div class="am-sign-footer">
            @include('bills.partials.stamp_overlay')
            <div class="am-sign-line"><span></span></div>
            <div class="am-sign-text">For {{ $vName }}</div>
            <div class="am-sign-line"><span></span></div>
        </div>
    @endif
</div>
