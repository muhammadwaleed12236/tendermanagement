@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Al Noor Enterprises'));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->phone ?? ($chosenCompany->phone ?? ''));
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
@endphp

<style>
    .tpl-al-noor {
        font-family: 'Calibri', 'Carlito', 'Segoe UI', Arial, sans-serif;
        color: #111827;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-al-noor * { box-sizing: border-box; }
    .tpl-al-noor .an-top-heading {
        text-align: right;
        font-size: 18pt;
        font-weight: 700;
        color: #1e3a8a;
        letter-spacing: 0.04em;
        margin-bottom: 10px;
        text-transform: uppercase;
    }
    .tpl-al-noor .an-meta-grid {
        display: table;
        width: 100%;
        margin-bottom: 12px;
    }
    .tpl-al-noor .an-meta-left {
        display: table-cell;
        width: 58%;
        vertical-align: top;
        padding-right: 16px;
    }
    .tpl-al-noor .an-meta-right {
        display: table-cell;
        width: 42%;
        vertical-align: top;
    }
    .tpl-al-noor .an-gray-box {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 10pt;
    }
    .tpl-al-noor .an-gray-box div {
        margin-bottom: 2px;
    }
    .tpl-al-noor .an-subject {
        font-size: 10.5pt;
        font-weight: 700;
        font-style: italic;
        text-decoration: underline;
        margin: 8px 0 10px;
        color: #111;
    }
    .tpl-al-noor table.an-table {
        width: 100%;
        border-collapse: collapse;
        border-bottom: 2px solid #1d4ed8;
        margin-bottom: 10px;
    }
    .tpl-al-noor table.an-table th,
    .tpl-al-noor table.an-table td {
        border: 1px solid #9ca3af;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-al-noor table.an-table thead th {
        background: #e5e7eb;
        font-weight: 700;
        color: #111827;
        font-size: 10pt;
        text-align: center;
    }
    .tpl-al-noor .an-totals-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 18px;
    }
    .tpl-al-noor .an-totals-table {
        min-width: 280px;
        border-collapse: collapse;
    }
    .tpl-al-noor .an-totals-table td {
        padding: 4px 10px;
        font-size: 10.5pt;
    }
    .tpl-al-noor .an-grand-row td {
        font-weight: 700;
        font-size: 11.5pt;
        border-top: 1.5px solid #111;
        border-bottom: 3px double #111;
        padding-top: 6px;
        padding-bottom: 6px;
    }
    .tpl-al-noor .an-sig-wrap {
        margin-top: 28px;
        display: flex;
        justify-content: flex-end;
        position: relative;
    }
    .tpl-al-noor .an-sig-box {
        min-width: 210px;
        text-align: center;
        border-top: 1.5px dotted #111;
        padding-top: 5px;
        font-weight: 700;
        font-size: 10.5pt;
        position: relative;
    }
</style>

<div class="tpl-al-noor">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div class="an-top-heading">{{ $stiHeading }}</div>

        <div class="an-meta-grid">
            <div class="an-meta-left">
                <div style="font-size: 11pt; font-weight: 700; color: #111;">M/s. {{ strtoupper($vName) }}</div>
                @if($vAddr)<div style="font-size: 9.5pt;">{{ $vAddr }}</div>@endif
                @if($vPhone)<div style="font-size: 9.5pt;">Tel: {{ $vPhone }}</div>@endif
                <div style="font-size: 9.5pt; margin-top: 2px;">
                    @if($vNtn)<strong>NTN:</strong> {{ $vNtn }} @endif
                    @if($salesTaxNo) | <strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }} @endif
                </div>
            </div>
            <div class="an-meta-right">
                <div class="an-gray-box">
                    <div><strong>Invoice No:</strong> {{ $bNo }}</div>
                    <div><strong>Date:</strong> {{ $bDate }}</div>
                    @if($vNo)<div><strong>Vendor No:</strong> {{ $vNo }}</div>@endif
                </div>
            </div>
        </div>

        <div class="an-gray-box" style="margin-bottom: 10px;">
            <div><strong>Buyer / Recipient:</strong> {{ $cName }}</div>
            @if($cAddr)<div>{{ $cAddr }}</div>@endif
            @if($cNtn || $cStrn)
                <div>@if($cNtn)<strong>NTN:</strong> {{ $cNtn }} @endif @if($cStrn) | <strong>STRN:</strong> {{ $cStrn }} @endif</div>
            @endif
        </div>

        <div class="an-subject">Subject: {{ $subj }}</div>

        <table class="an-table">
            <thead>
                <tr>
                    <th style="width: 6%;">S.#</th>
                    <th style="width: 32%;">Description</th>
                    <th style="width: 8%;">Qty</th>
                    <th style="width: 12%;">Rate (Rs.)</th>
                    <th style="width: 14%;">Excl. Value</th>
                    <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                    <th style="width: 15%;">Incl. Value (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '');
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $excl = round($qty * $rate, 2);
                        $rTax = round($excl * (((float) ($effectiveTaxRate ?? 0)) / 100), 2);
                        $incl = round($excl + $rTax, 2);
                    @endphp
                    <tr>
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($excl, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, true) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($incl, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="an-totals-wrap">
            <table class="an-totals-table">
                <tr>
                    <td>Sub Total (Excl. {{ $taxShort }}):</td>
                    <td style="text-align: right; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>{{ $taxShort }} ({{ $taxRateLabel }}):</td>
                    <td style="text-align: right; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr class="an-grand-row">
                    <td>Grand Total:</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div class="an-sig-wrap">
            <div class="an-sig-box">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp
        <div class="an-top-heading">{{ $dcHeading }}</div>

        <div class="an-meta-grid">
            <div class="an-meta-left">
                <div style="font-weight: 700;">To:</div>
                <div style="font-size: 11.5pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 10pt;">{{ $cAddr }}</div>@endif
            </div>
            <div class="an-meta-right">
                <div class="an-gray-box">
                    <div><strong>Ref No:</strong> {{ $bNo }}</div>
                    <div><strong>Date:</strong> {{ $bDate }}</div>
                </div>
            </div>
        </div>

        <div class="an-subject">Subject: {{ $subj }}</div>

        <table class="an-table">
            <thead>
                <tr>
                    <th style="width: 10%;">S.#</th>
                    <th style="width: 72%;">{{ $docType === 'work_completion' ? 'Description of Work / Service' : 'Description' }}</th>
                    <th style="width: 18%;">Qty</th>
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

        <div style="display: flex; justify-content: space-between; margin-top: 34px; position: relative;">
            <div class="an-sig-box">Receiver's Signature &amp; Stamp</div>
            <div class="an-sig-box">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>

    @else
        {{-- Bill (With Tax / Without Tax) OR Quotation --}}
        @php
            $isQuote = ($docType === 'quotation');
            $heading = $isQuote ? 'QUOTATION / ESTIMATE' : 'BILL / CASH MEMO';
        @endphp
        <div class="an-top-heading">{{ $heading }}</div>

        <div class="an-meta-grid">
            <div class="an-meta-left">
                <div style="font-weight: 700;">To:</div>
                <div style="font-size: 11.5pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 10pt;">{{ $cAddr }}</div>@endif
            </div>
            <div class="an-meta-right">
                @if(!$isQuote)
                    <div class="an-gray-box">
                        <div><strong>Invoice No:</strong> {{ $bNo }}</div>
                        @if($vNo)<div><strong>Vendor No:</strong> {{ $vNo }}</div>@endif
                        @if($vNtn)<div><strong>NTN No:</strong> {{ $vNtn }}</div>@endif
                    </div>
                @endif
            </div>
        </div>

        <div class="an-subject">Subject: {{ $subj }}</div>

        <table class="an-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S.#</th>
                    <th style="width: 48%;">Description</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 16%;">Rate (Rs.)</th>
                    <th style="width: 18%;">Amount (Rs.)</th>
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
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="an-totals-wrap">
            <table class="an-totals-table">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Sub Total:</td>
                        <td style="text-align: right; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>Tax / {{ $taxShort }} ({{ $taxRateLabel }}):</td>
                        <td style="text-align: right; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="an-grand-row">
                    <td>Grand Total:</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div class="an-sig-wrap">
            <div class="an-sig-box">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>
    @endif
</div>
