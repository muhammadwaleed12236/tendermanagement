@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Hayah Enterprises'));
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
    .tpl-hayah-ent {
        font-family: 'Eras Demi ITC', 'Eras Medium ITC', 'Trebuchet MS', Arial, sans-serif;
        color: #111827;
        font-size: 10.5pt;
        line-height: 1.4;
    }
    .tpl-hayah-ent * { box-sizing: border-box; }
    .tpl-hayah-ent .hy-heading {
        text-align: center;
        font-size: 17pt;
        font-weight: 800;
        letter-spacing: 0.12em;
        text-transform: uppercase;
        text-decoration: underline;
        margin: 12px 0 12px;
        color: #000;
    }
    .tpl-hayah-ent table.hy-table {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #000;
        margin-bottom: 10px;
    }
    .tpl-hayah-ent table.hy-table th,
    .tpl-hayah-ent table.hy-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-hayah-ent table.hy-table thead th {
        background: #f3f4f6;
        font-weight: 800;
        font-size: 10pt;
        text-align: center;
        color: #000;
    }
    .tpl-hayah-ent .hy-meta-tbl {
        border-collapse: collapse;
        border: 1.5px solid #000;
        font-size: 9.5pt;
        width: 100%;
    }
    .tpl-hayah-ent .hy-meta-tbl td {
        border: 1px solid #000;
        padding: 4px 8px;
    }
    .tpl-hayah-ent .hy-sum-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 20px;
    }
    .tpl-hayah-ent table.hy-sum-tbl {
        border-collapse: collapse;
        border: 1.5px solid #000;
        min-width: 270px;
    }
    .tpl-hayah-ent table.hy-sum-tbl td {
        border: 1px solid #000;
        padding: 6px 10px;
        font-weight: 800;
        font-size: 10.5pt;
    }
</style>

<div class="tpl-hayah-ent">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div class="hy-heading" style="letter-spacing: 0.08em; text-decoration: none; font-size: 16pt;">{{ $stiHeading }}</div>

        <div style="display: flex; justify-content: space-between; font-size: 10pt; font-weight: 700; margin-bottom: 10px;">
            <div>Serial #: <span style="text-decoration: underline;">{{ $bNo }}</span></div>
            <div>Date: <span style="text-decoration: underline;">{{ $bDate }}</span></div>
        </div>

        <table class="hy-table" style="margin-bottom: 10px;">
            <thead>
                <tr>
                    <th style="width: 50%; text-align: left;">SUPPLIER</th>
                    <th style="width: 50%; text-align: left;">BUYER / RECIPIENT</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="vertical-align: top;">
                        <div style="font-weight: 800; font-size: 10.5pt;">M/s. {{ strtoupper($vName) }}</div>
                        @if($vAddr)<div>{{ $vAddr }}</div>@endif
                        @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                        <div>
                            @if($vNtn)<strong>NTN #:</strong> {{ $vNtn }} @endif
                            @if($salesTaxNo) | <strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }} @endif
                        </div>
                    </td>
                    <td style="vertical-align: top;">
                        <div style="font-weight: 800; font-size: 10.5pt;">{{ $cName }}</div>
                        @if($cAddr)<div>{{ $cAddr }}</div>@endif
                        @if($cNtn || $cStrn)
                            <div>@if($cNtn)<strong>NTN #:</strong> {{ $cNtn }} @endif @if($cStrn) | <strong>STRN #:</strong> {{ $cStrn }} @endif</div>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="font-weight: 700; font-size: 10.5pt; margin-bottom: 10px;">
            Subject: <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="hy-table">
            <thead>
                <tr>
                    <th style="width: 7%;">S. #.</th>
                    <th style="width: 31%;">DESCRIPTION</th>
                    <th style="width: 9%;">QTY</th>
                    <th style="width: 12%;">RATE</th>
                    <th style="width: 14%;">EXCL. VALUE</th>
                    <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                    <th style="width: 14%;">INCL. VALUE</th>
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

        <div class="hy-sum-wrap">
            <table class="hy-sum-tbl">
                <tr>
                    <td>SUB TOTAL</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr style="background: #e5e7eb;">
                    <td>TOTAL AMOUNT</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 28px; display: flex; justify-content: flex-end; position: relative;">
            <div style="border-top: 1.5px solid #000; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 800; position: relative;">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
        @endphp
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
            <div>
                <div style="font-weight: 700;">To,</div>
                <div style="font-size: 11.5pt; font-weight: 800; padding-left: 16px;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 10pt; padding-left: 16px;">{{ $cAddr }}</div>@endif
            </div>
            <div style="font-size: 10pt; font-weight: 700;">
                Date: <span style="text-decoration: underline;">{{ $bDate }}</span>
            </div>
        </div>

        <div class="hy-heading">{{ $dcHeading }}</div>

        <div style="font-weight: 700; font-size: 10.5pt; margin-bottom: 10px;">
            Subject: <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="hy-table">
            <thead>
                <tr>
                    <th style="width: 10%;">S. #.</th>
                    <th style="width: 72%;">{{ $docType === 'work_completion' ? 'DESCRIPTION OF WORK' : 'DESCRIPTION OF ITEMS' }}</th>
                    <th style="width: 18%;">QTY</th>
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

        <div style="display: flex; justify-content: space-between; margin-top: 38px; position: relative;">
            <div style="border-top: 1.5px solid #000; padding-top: 5px; min-width: 210px; font-weight: 800; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 12, 'align' => 'left'])
                M/S. {{ strtoupper($vName) }}
            </div>
            <div style="border-top: 1.5px solid #000; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 800;">
                RECEIVING SIGNATURE
            </div>
        </div>

    @else
        {{-- BILL (With Tax / Without Tax) OR QUOTATION --}}
        @php
            $isQuote = ($docType === 'quotation');
            $heading = $isQuote ? 'QUOTATION' : 'BILL';
        @endphp
        <div style="display: table; width: 100%; margin-bottom: 10px;">
            <div style="display: table-cell; width: 58%; vertical-align: top; padding-right: 14px;">
                <div style="font-weight: 700;">To,</div>
                <div style="font-size: 11.5pt; font-weight: 800; padding-left: 16px;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 10pt; padding-left: 16px;">{{ $cAddr }}</div>@endif
            </div>
            <div style="display: table-cell; width: 42%; vertical-align: top;">
                <table class="hy-meta-tbl">
                    @if($isQuote)
                        <tr><td style="font-weight: 700; width: 44%;">Date</td><td>{{ $bDate }}</td></tr>
                        @if($vNtn)<tr><td style="font-weight: 700;">NTN #</td><td>{{ $vNtn }}</td></tr>@endif
                        @if($salesTaxNo)<tr><td style="font-weight: 700;">{{ $taxShort }} #</td><td>{{ $salesTaxNo }}</td></tr>@endif
                    @else
                        <tr><td style="font-weight: 700; width: 44%;">Bill #</td><td>{{ $bNo }}</td></tr>
                        @if($vNo)<tr><td style="font-weight: 700;">Vendor #</td><td>{{ $vNo }}</td></tr>@endif
                        @if($vNtn)<tr><td style="font-weight: 700;">NTN #</td><td>{{ $vNtn }}</td></tr>@endif
                        @if($salesTaxNo)<tr><td style="font-weight: 700;">{{ $taxShort }} #</td><td>{{ $salesTaxNo }}</td></tr>@endif
                    @endif
                </table>
            </div>
        </div>

        <div class="hy-heading">{{ $heading }}</div>

        <div style="font-weight: 700; font-size: 10.5pt; margin-bottom: 10px;">
            Subject: <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="hy-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S. #.</th>
                    <th style="width: 48%;">PARTICULARS</th>
                    <th style="width: 12%;">QTY</th>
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
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="hy-sum-wrap">
            <table class="hy-sum-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>SUB TOTAL</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                    <tr style="background: #e5e7eb;">
                        <td>TOTAL AMOUNT</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                    </tr>
                @else
                    <tr style="background: #e5e7eb;">
                        <td>AMOUNT</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div style="margin-top: 32px; display: flex; justify-content: flex-end; position: relative;">
            <div style="border-top: 1.5px solid #000; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 800; position: relative;">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>
    @endif
</div>
