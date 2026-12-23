@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Rizwan Autoes'));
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
    .tpl-rizwan-autoes {
        font-family: 'Calibri', 'Carlito', 'Segoe UI', Arial, sans-serif;
        color: #111827;
        font-size: 10pt;
        line-height: 1.4;
    }
    .tpl-rizwan-autoes * { box-sizing: border-box; }
    .tpl-rizwan-autoes .ra-top-row {
        display: table;
        width: 100%;
        margin-bottom: 10px;
    }
    .tpl-rizwan-autoes .ra-top-left {
        display: table-cell;
        width: 56%;
        vertical-align: middle;
        padding-right: 12px;
    }
    .tpl-rizwan-autoes .ra-top-right {
        display: table-cell;
        width: 44%;
        vertical-align: top;
    }
    .tpl-rizwan-autoes .ra-heading {
        font-size: 16.5pt;
        font-weight: 700;
        text-decoration: underline;
        text-transform: uppercase;
        color: #111827;
    }
    .tpl-rizwan-autoes .ra-float-card {
        border: 1px solid #9ca3af;
        border-radius: 8px;
        overflow: hidden;
        background: #f9fafb;
        font-size: 9.5pt;
    }
    .tpl-rizwan-autoes .ra-float-hdr {
        background: #e5e7eb;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 8.5pt;
        text-transform: uppercase;
        border-bottom: 1px solid #d1d5db;
    }
    .tpl-rizwan-autoes .ra-float-body {
        padding: 6px 10px;
    }
    .tpl-rizwan-autoes .ra-party-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-bottom: 10px;
    }
    .tpl-rizwan-autoes .ra-party-card {
        background: #f3f4f6;
        border: 1px solid #d1d5db;
        border-left: 4px solid #111827;
        border-radius: 6px;
        overflow: hidden;
        font-size: 9.5pt;
    }
    .tpl-rizwan-autoes .ra-party-hdr {
        background: #e5e7eb;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 8.5pt;
        text-transform: uppercase;
        border-bottom: 1px solid #d1d5db;
    }
    .tpl-rizwan-autoes .ra-sale-pill {
        background: #e5e7eb;
        border: 1px solid #9ca3af;
        border-radius: 999px;
        padding: 5px 14px;
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 10px;
        display: inline-block;
    }
    .tpl-rizwan-autoes .ra-tbl-wrap {
        border: 1px solid #9ca3af;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 0;
    }
    .tpl-rizwan-autoes table.ra-table {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-rizwan-autoes table.ra-table thead th {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 9pt;
        padding: 6px 8px;
        text-align: center;
        border-bottom: 1px solid #9ca3af;
        border-right: 1px solid #d1d5db;
    }
    .tpl-rizwan-autoes table.ra-table thead th:last-child,
    .tpl-rizwan-autoes table.ra-table tbody td:last-child { border-right: none; }
    .tpl-rizwan-autoes table.ra-table tbody tr:nth-child(even) { background: #f9fafb; }
    .tpl-rizwan-autoes table.ra-table tbody td {
        padding: 6px 8px;
        border-bottom: 1px solid #e5e7eb;
        border-right: 1px solid #e5e7eb;
        vertical-align: middle;
    }
    .tpl-rizwan-autoes table.ra-table tbody tr:last-child td { border-bottom: none; }
    .tpl-rizwan-autoes .ra-sum-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }
    .tpl-rizwan-autoes table.ra-sum-tbl {
        border-collapse: collapse;
        border: 1px solid #9ca3af;
        border-top: none;
        min-width: 260px;
    }
    .tpl-rizwan-autoes table.ra-sum-tbl td {
        padding: 5px 10px;
        border-bottom: 1px solid #d1d5db;
        border-right: 1px solid #d1d5db;
        font-size: 9.5pt;
        font-weight: 700;
    }
    .tpl-rizwan-autoes table.ra-sum-tbl tr.ra-grand td {
        background: #e5e7eb;
        font-size: 10.5pt;
        font-weight: 700;
        border-bottom: none;
    }
</style>

<div class="tpl-rizwan-autoes">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div style="text-align: right; margin-bottom: 10px;">
            <div class="ra-heading" style="text-decoration: none;">{{ $stiHeading }}</div>
            <div style="font-size: 9.5pt; font-weight: 700; margin-top: 2px;">
                S. No.: {{ $bNo }} &nbsp;|&nbsp; Date: {{ $bDate }}
            </div>
        </div>

        <div class="ra-party-grid">
            <div class="ra-party-card">
                <div class="ra-party-hdr">SUPPLIER / ISSUER</div>
                <div style="padding: 7px 10px;">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ strtoupper($vName) }}</div>
                    @if($vAddr)<div>{{ $vAddr }}</div>@endif
                    @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                    @if($vNtn)<div><strong>NTN:</strong> {{ $vNtn }}</div>@endif
                    @if($salesTaxNo)<div><strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }}</div>@endif
                </div>
            </div>
            <div class="ra-party-card">
                <div class="ra-party-hdr">BUYER / RECIPIENT</div>
                <div style="padding: 7px 10px;">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $cName }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                    @if($cNtn)<div><strong>NTN:</strong> {{ $cNtn }}</div>@endif
                    @if($cStrn)<div><strong>STRN:</strong> {{ $cStrn }}</div>@endif
                </div>
            </div>
        </div>

        <div><span class="ra-sale-pill">SALE TYPE: {{ strtoupper($subj) }}</span></div>

        <div class="ra-tbl-wrap">
            <table class="ra-table">
                <thead>
                    <tr>
                        <th style="width: 6%;">S. #.</th>
                        <th style="width: 30%;">PARTICULARS OF ITEMS</th>
                        <th style="width: 10%;">QUANTITY</th>
                        <th style="width: 12%;">RATE</th>
                        <th style="width: 14%;">EXCL. VALUE</th>
                        <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                        <th style="width: 15%;">AMOUNT</th>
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

        <div class="ra-sum-wrap">
            <table class="ra-sum-tbl">
                <tr>
                    <td>Total:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>{{ $taxShort }} {{ $taxRateLabel }}:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr class="ra-grand">
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 18px; position: relative;">
            <div style="text-align: center; min-width: 220px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div>Authorized Signature: ___________________</div>
                <div style="font-weight: 700; margin-top: 3px;">For {{ strtoupper($vName) }}</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp
        <div class="ra-top-row">
            <div class="ra-top-left">
                <div class="ra-heading" style="font-size: 15pt;">{{ $dcHeading }}</div>
            </div>
            <div class="ra-top-right">
                <div class="ra-float-card">
                    <div class="ra-float-hdr">DETAILS</div>
                    <div class="ra-float-body">
                        <div><strong>Date:</strong> {{ $bDate }}</div>
                        @if($vNtn)<div><strong>NTN:</strong> {{ $vNtn }}</div>@endif
                        @if($salesTaxNo)<div><strong>Sale Tax / ST Reg:</strong> {{ $salesTaxNo }}</div>@endif
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 8px;">
            <div>To, <strong style="font-size: 10.5pt;">{{ $cName }}</strong></div>
            @if($cAddr)<div style="padding-left: 20px;">{{ $cAddr }}</div>@endif
        </div>

        <hr style="border: none; border-top: 1.5px solid #000; margin: 8px 0;">

        <div style="font-weight: 700; margin-bottom: 8px;">Subject: <span style="text-decoration: underline;">{{ $subj }}</span></div>

        <div class="ra-tbl-wrap" style="margin-bottom: 24px;">
            <table class="ra-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">S. #.</th>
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

        <div style="display: flex; justify-content: space-between; margin-top: 30px;">
            <div style="text-align: center; min-width: 210px; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="border-top: 1.5px solid #000; padding-top: 5px; font-weight: 700;">Authorized Signature</div>
                <div>For {{ strtoupper($vName) }}</div>
            </div>
            <div style="text-align: center; min-width: 210px;">
                <div style="border-top: 1.5px solid #000; padding-top: 5px; font-weight: 700;">RECEIVING SIGNATURE</div>
                <div>{{ $cName }}</div>
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div class="ra-top-row">
            <div class="ra-top-left">
                <div class="ra-heading">QUOTATION / ESTIMATE</div>
            </div>
            <div class="ra-top-right">
                <div class="ra-float-card">
                    <div class="ra-float-hdr">QUOTATION DETAILS</div>
                    <div class="ra-float-body">
                        <div><strong>Date:</strong> {{ $bDate }}</div>
                        @if($vNo)<div><strong>Vendor #:</strong> {{ $vNo }}</div>@endif
                        @if($vNtn)<div><strong>NTN #:</strong> {{ $vNtn }}</div>@endif
                        @if($salesTaxNo)<div><strong>Sale Tax #:</strong> {{ $salesTaxNo }}</div>@endif
                    </div>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 8px;">
            <div>To, <strong style="font-size: 10.5pt;">{{ $cName }}</strong></div>
            @if($cAddr)<div style="padding-left: 20px;">{{ $cAddr }}</div>@endif
        </div>

        <div style="text-align: center; font-weight: 700; font-size: 10.5pt; margin: 8px 0 10px;">
            SUBJECT: {{ strtoupper($subj) }}
        </div>

        <div class="ra-tbl-wrap">
            <table class="ra-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #.</th>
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
                            <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ra-sum-wrap">
            <table class="ra-sum-tbl">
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
                <tr class="ra-grand">
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: space-between; margin-top: 26px;">
            <div style="text-align: center; min-width: 210px; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="border-top: 1.5px solid #000; padding-top: 5px; font-weight: 700;">Authorized Signature</div>
                <div>For {{ strtoupper($vName) }}</div>
            </div>
            <div style="text-align: center; min-width: 210px;">
                <div style="border-top: 1.5px solid #000; padding-top: 5px; font-weight: 700;">Approved By / Client Signature</div>
                <div>{{ $cName }}</div>
            </div>
        </div>

    @else
        {{-- Standard BILL / CASH MEMO (With Tax / Without Tax) --}}
        <div class="ra-top-row">
            <div class="ra-top-left" style="text-align: center;">
                <div class="ra-heading">BILL / CASH MEMO</div>
                <div style="font-size: 9.5pt; font-weight: 700; text-transform: uppercase; margin-top: 3px;">{{ strtoupper($subj) }}</div>
            </div>
            <div class="ra-top-right">
                <div class="ra-float-card">
                    <div class="ra-float-hdr">BILL DETAILS</div>
                    <div class="ra-float-body">
                        <div><strong>Bill No.:</strong> {{ $bNo }}</div>
                        @if($vNtn)<div><strong>NTN #:</strong> {{ $vNtn }}</div>@endif
                        @if($salesTaxNo)<div><strong>Sale Tax #:</strong> {{ $salesTaxNo }}</div>@endif
                        @if($vNo)<div><strong>Vendor #:</strong> {{ $vNo }}</div>@endif
                    </div>
                </div>
            </div>
        </div>

        <hr style="border: none; border-top: 1.5px solid #9ca3af; margin: 8px 0 10px;">

        <div class="ra-party-grid">
            <div class="ra-party-card">
                <div class="ra-party-hdr">SUPPLIER / ISSUER</div>
                <div style="padding: 7px 10px;">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ strtoupper($vName) }}</div>
                    @if($vAddr)<div>{{ $vAddr }}</div>@endif
                    @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                    @if($salesTaxNo)<div><strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }}</div>@endif
                </div>
            </div>
            <div class="ra-party-card">
                <div class="ra-party-hdr">BILL TO / BUYER</div>
                <div style="padding: 7px 10px;">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $cName }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                </div>
            </div>
        </div>

        <div><span class="ra-sale-pill">SALE TYPE: {{ strtoupper($subj) }}</span></div>

        <div class="ra-tbl-wrap">
            <table class="ra-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #.</th>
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
                            <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="ra-sum-wrap">
            <table class="ra-sum-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Total:</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxShort }} {{ $taxRateLabel }}:</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="ra-grand">
                    <td>TOTAL AMOUNT:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: flex-end; margin-top: 20px; position: relative;">
            <div style="text-align: center; min-width: 220px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div>Authorized Signature: ___________________</div>
                <div style="font-weight: 700; margin-top: 3px;">For {{ strtoupper($vName) }}</div>
            </div>
        </div>
    @endif
</div>
