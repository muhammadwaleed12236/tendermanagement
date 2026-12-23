@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Asra Traders'));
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
    .tpl-asra-traders {
        font-family: 'Roboto', 'Arial', 'Inter', sans-serif;
        color: #111827;
        font-size: 10pt;
        line-height: 1.4;
    }
    .tpl-asra-traders * { box-sizing: border-box; }
    .tpl-asra-traders .as-top-row {
        display: table;
        width: 100%;
        margin-bottom: 12px;
    }
    .tpl-asra-traders .as-top-left {
        display: table-cell;
        width: 58%;
        vertical-align: top;
        padding-right: 14px;
    }
    .tpl-asra-traders .as-top-right {
        display: table-cell;
        width: 42%;
        vertical-align: top;
    }
    .tpl-asra-traders .as-heading {
        font-size: 16pt;
        font-weight: 800;
        text-decoration: underline;
        text-transform: uppercase;
        color: #111827;
        margin: 0 0 4px;
    }
    .tpl-asra-traders .as-sub-reg {
        font-size: 8.5pt;
        font-weight: 700;
        color: #4b5563;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }
    .tpl-asra-traders .as-card {
        border: 1.5px solid #1f2937;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }
    .tpl-asra-traders .as-card-hdr {
        background: #e5e7eb;
        padding: 4px 10px;
        font-size: 8.5pt;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid #9ca3af;
        color: #111827;
    }
    .tpl-asra-traders .as-card-body {
        padding: 7px 10px;
        font-size: 9.5pt;
    }
    .tpl-asra-traders .as-sale-bar {
        background: #e5e7eb;
        border-left: 5px solid #111827;
        clip-path: polygon(0 0, 100% 0, 98.5% 100%, 0 100%);
        padding: 5px 14px;
        font-size: 9.5pt;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 10px;
        color: #111827;
    }
    .tpl-asra-traders .as-tbl-wrap {
        border: 1.5px solid #1f2937;
        border-radius: 6px;
        overflow: hidden;
        margin-bottom: 0;
    }
    .tpl-asra-traders table.as-table {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-asra-traders table.as-table th,
    .tpl-asra-traders table.as-table td {
        border: 1px solid #9ca3af;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-asra-traders table.as-table thead th {
        background: #e5e7eb;
        font-weight: 800;
        font-size: 9pt;
        text-align: center;
        color: #111827;
        border-top: none;
    }
    .tpl-asra-traders table.as-table thead th:first-child,
    .tpl-asra-traders table.as-table tbody td:first-child { border-left: none; }
    .tpl-asra-traders table.as-table thead th:last-child,
    .tpl-asra-traders table.as-table tbody td:last-child { border-right: none; }
    .tpl-asra-traders table.as-table tbody tr:last-child td { border-bottom: none; }
    .tpl-asra-traders .as-sum-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 16px;
    }
    .tpl-asra-traders table.as-sum-tbl {
        border-collapse: collapse;
        border: 1.5px solid #1f2937;
        border-top: none;
        min-width: 280px;
    }
    .tpl-asra-traders table.as-sum-tbl td {
        border: 1px solid #9ca3af;
        padding: 5px 10px;
        font-size: 9.5pt;
        font-weight: 700;
    }
    .tpl-asra-traders table.as-sum-tbl tr.as-tot-row td {
        background: #e5e7eb;
        font-weight: 800;
        font-size: 10.5pt;
        color: #000;
    }
    .tpl-asra-traders .as-date-pill {
        display: inline-block;
        background: #e5e7eb;
        border: 1.5px solid #1f2937;
        border-radius: 6px;
        padding: 5px 14px;
        font-size: 9.5pt;
        font-weight: 800;
    }
</style>

<div class="tpl-asra-traders">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $stiSub = $docType === 'sindh_sales_tax_invoice' ? 'GOVERNMENT OF SINDH REGISTERED' : 'GOVERNMENT OF PAKISTAN (FBR) REGISTERED';
        @endphp
        <div class="as-top-row">
            <div class="as-top-left" style="vertical-align: middle;">
                <div class="as-heading" style="text-decoration: none;">{{ $stiHeading }}</div>
                <div class="as-sub-reg">{{ $stiSub }}</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr">INVOICE DETAILS</div>
                    <div class="as-card-body">
                        <div><strong>S. No.:</strong> {{ $bNo }}</div>
                        <div><strong>Date:</strong> {{ $bDate }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">SUPPLIER / ISSUER</div>
            <div class="as-card-body">
                <div style="font-weight: 800; font-size: 10.5pt;">{{ strtoupper($vName) }}</div>
                @if($vAddr)<div>{{ $vAddr }}</div>@endif
                @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                <div>
                    @if($vNtn)<strong>NTN #:</strong> {{ $vNtn }} @endif
                    @if($salesTaxNo) | <strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }} @endif
                </div>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">BILL TO / BUYER</div>
            <div class="as-card-body">
                <div style="font-weight: 800; font-size: 10.5pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
                @if($cNtn || $cStrn)
                    <div>@if($cNtn)<strong>NTN #:</strong> {{ $cNtn }} @endif @if($cStrn) | <strong>STRN #:</strong> {{ $cStrn }} @endif</div>
                @endif
            </div>
        </div>

        <div class="as-sale-bar">SALE TYPE: {{ strtoupper($subj) }}</div>

        <div class="as-tbl-wrap">
            <table class="as-table">
                <thead>
                    <tr>
                        <th style="width: 6%;">S. #</th>
                        <th style="width: 30%;">PARTICULARS OF ITEMS</th>
                        <th style="width: 10%;">QUANTITY</th>
                        <th style="width: 12%;">RATE</th>
                        <th style="width: 14%;">EXCL. VALUE</th>
                        <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                        <th style="width: 15%;">TOTAL AMOUNT</th>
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
        </div>

        <div class="as-sum-wrap">
            <table class="as-sum-tbl">
                <tr>
                    <td>Sub Total (Excl. Tax):</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>Tax ({{ $taxRateLabel }}):</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr class="as-tot-row">
                    <td>TOTAL PAYABLE:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px; position: relative;">
            <div style="text-align: center; min-width: 220px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div style="font-size: 9.5pt;">Authorized Signature: ___________________</div>
                <div style="font-weight: 800; font-size: 10pt; margin-top: 4px;">For {{ strtoupper($vName) }}</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
        @endphp
        <div style="text-align: right; margin-bottom: 10px;">
            <span class="as-date-pill">DATE: {{ $bDate }}</span>
        </div>

        <div style="font-size: 10.5pt; margin-bottom: 10px;">
            <div>To,</div>
            <div style="font-weight: 800; padding-left: 16px;">{{ $cName }}</div>
            @if($cAddr)<div style="padding-left: 16px;">{{ $cAddr }}</div>@endif
        </div>

        <hr style="border: none; border-top: 1.5px solid #111827; margin: 10px 0;">

        <div style="text-align: center; font-size: 15pt; font-weight: 800; text-decoration: underline; margin-bottom: 10px;">
            {{ $dcHeading }}
        </div>

        <div class="as-sale-bar">SUBJECT: {{ strtoupper($subj) }}</div>

        <div class="as-tbl-wrap" style="margin-bottom: 24px;">
            <table class="as-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">S. #</th>
                        <th style="width: 72%;">{{ $docType === 'work_completion' ? 'PARTICULARS OF WORK' : 'PARTICULARS OF ITEMS' }}</th>
                        <th style="width: 18%;">QUANTITY</th>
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
                            <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="display: flex; justify-content: space-between; margin-top: 30px; position: relative;">
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 200px; font-weight: 800; font-size: 10pt; position: relative;">
                @include('bills.partials.stamp_overlay')
                M/S. {{ strtoupper($vName) }}
            </div>
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 200px; text-align: center; font-weight: 800; font-size: 10pt;">
                RECEIVING SIGNATURE
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div class="as-top-row">
            <div class="as-top-left" style="vertical-align: middle;">
                <div class="as-heading">QUOTATION / ESTIMATE</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr">ESTIMATE DETAILS</div>
                    <div class="as-card-body">
                        @if($vNtn)<div><strong>NTN #:</strong> {{ $vNtn }}</div>@endif
                        @if($salesTaxNo)<div><strong>Sale Tax #:</strong> {{ $salesTaxNo }}</div>@endif
                        <div><strong>Date:</strong> {{ $bDate }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div style="font-size: 10pt; margin-bottom: 8px;">
            <div>To, <strong style="font-size: 10.5pt;">{{ $cName }}</strong></div>
            @if($cAddr)<div style="padding-left: 20px;">{{ $cAddr }}</div>@endif
        </div>

        <hr style="border: none; border-top: 1.5px solid #111827; margin: 8px 0;">

        <div style="text-align: center; font-weight: 800; font-size: 10.5pt; margin-bottom: 10px;">
            SUBJECT: {{ strtoupper($subj) }}
        </div>

        <div class="as-tbl-wrap">
            <table class="as-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #</th>
                        <th style="width: 48%;">PARTICULARS OF ITEMS</th>
                        <th style="width: 12%;">QUANTITY</th>
                        <th style="width: 15%;">RATE</th>
                        <th style="width: 17%;">AMOUNT</th>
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
        </div>

        <div class="as-sum-wrap">
            <table class="as-sum-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Sub Total (Amount):</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}:</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="as-tot-row">
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 22px; position: relative;">
            <div style="text-align: center; min-width: 220px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div style="font-size: 9.5pt;">Authorized Signature: ___________________</div>
                <div style="font-weight: 800; font-size: 10pt; margin-top: 4px;">For {{ strtoupper($vName) }}</div>
            </div>
        </div>

    @else
        {{-- Standard Bill (With Tax / Without Tax) --}}
        <div class="as-top-row">
            <div class="as-top-left" style="vertical-align: middle;">
                <div class="as-heading">BILL / CASH MEMO</div>
            </div>
            <div class="as-top-right">
                <div class="as-card" style="margin-bottom: 0;">
                    <div class="as-card-hdr">BILL DETAILS</div>
                    <div class="as-card-body">
                        <div><strong>Bill #:</strong> {{ $bNo }} &nbsp;|&nbsp; <strong>Date:</strong> {{ $bDate }}</div>
                        @if($vNo)<div><strong>Vendor #:</strong> {{ $vNo }}</div>@endif
                        @if($vNtn || $salesTaxNo)
                            <div>@if($vNtn)<strong>NTN #:</strong> {{ $vNtn }} @endif @if($salesTaxNo) | <strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }} @endif</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">SUPPLIER / ISSUER</div>
            <div class="as-card-body">
                <div style="font-weight: 800; font-size: 10.5pt;">{{ strtoupper($vName) }}</div>
                @if($vAddr)<div>{{ $vAddr }}</div>@endif
                @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
            </div>
        </div>

        <div class="as-card">
            <div class="as-card-hdr">BILL TO / BUYER</div>
            <div class="as-card-body">
                <div style="font-weight: 800; font-size: 10.5pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
            </div>
        </div>

        <div class="as-sale-bar">SALE TYPE: {{ strtoupper($subj) }}</div>

        <div class="as-tbl-wrap">
            <table class="as-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #</th>
                        <th style="width: 48%;">PARTICULARS OF ITEMS</th>
                        <th style="width: 12%;">QUANTITY</th>
                        <th style="width: 15%;">RATE</th>
                        <th style="width: 17%;">AMOUNT</th>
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
        </div>

        <div class="as-sum-wrap">
            <table class="as-sum-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Sub Total (Amount):</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}:</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="as-tot-row">
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 22px; position: relative;">
            <div style="text-align: center; min-width: 220px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div style="font-size: 9.5pt;">Authorized Signature: ___________________</div>
                <div style="font-weight: 800; font-size: 10pt; margin-top: 4px;">For {{ strtoupper($vName) }}</div>
            </div>
        </div>
    @endif
</div>
