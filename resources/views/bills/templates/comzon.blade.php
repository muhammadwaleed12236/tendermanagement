@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Comzon'));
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
    .tpl-comzon-wrap {
        font-family: 'Bahnschrift SemiBold', 'Bahnschrift', 'Barlow Semi Condensed', 'Arial Narrow', Arial, sans-serif;
        color: #000;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-comzon-wrap * { box-sizing: border-box; }
    .tpl-comzon-wrap .cz-badge {
        display: inline-block;
        border: 2px solid #000;
        padding: 4px 20px;
        font-size: 16pt;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .tpl-comzon-wrap .cz-meta-tbl {
        width: 100%;
        border-collapse: collapse;
        font-size: 9.5pt;
    }
    .tpl-comzon-wrap .cz-meta-tbl td {
        border: 1px solid #000;
        padding: 3px 8px;
    }
    .tpl-comzon-wrap .cz-desc-box {
        border: 1.5px solid #000;
        padding: 6px 10px;
        margin: 10px 0 12px;
        font-size: 10pt;
    }
    .tpl-comzon-wrap table.cz-line-tbl {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .tpl-comzon-wrap table.cz-line-tbl thead th {
        border-top: 2px solid #000;
        border-bottom: 2px solid #000;
        padding: 7px 8px;
        font-size: 10pt;
        font-weight: 800;
        text-transform: uppercase;
    }
    .tpl-comzon-wrap table.cz-line-tbl tbody td {
        border-bottom: 1px solid #d1d5db;
        padding: 7px 8px;
        vertical-align: middle;
    }
    .tpl-comzon-wrap table.cz-grid-tbl {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .tpl-comzon-wrap table.cz-grid-tbl th,
    .tpl-comzon-wrap table.cz-grid-tbl td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-comzon-wrap table.cz-grid-tbl thead th {
        background: #f3f4f6;
        font-weight: 800;
        font-size: 9.5pt;
        text-align: center;
    }
    .tpl-comzon-wrap .cz-sum-box {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }
    .tpl-comzon-wrap .cz-sum-box table {
        border-collapse: collapse;
        border: 1.5px solid #000;
        min-width: 260px;
    }
    .tpl-comzon-wrap .cz-sum-box td {
        border: 1px solid #000;
        padding: 5px 10px;
        font-weight: 700;
        font-size: 10pt;
    }
</style>

<div class="tpl-comzon-wrap">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div style="text-align: center; font-size: 18pt; font-weight: 800; letter-spacing: 0.08em; margin-bottom: 10px;">
            {{ $stiHeading }}
        </div>

        <div style="display: flex; justify-content: space-between; font-size: 10pt; font-weight: 700; margin-bottom: 10px;">
            <div>Serial Number: <span style="text-decoration: underline;">{{ $bNo }}</span></div>
            <div>Date: <span style="text-decoration: underline;">{{ $bDate }}</span></div>
        </div>

        <div style="display: table; width: 100%; table-layout: fixed; margin-bottom: 10px;">
            <div style="display: table-cell; width: 50%; padding-right: 6px; vertical-align: top;">
                <table class="cz-meta-tbl">
                    <tr><td colspan="2" style="background: #f3f4f6; font-weight: 800; text-align: center;">SUPPLIER</td></tr>
                    <tr><td style="width: 34%; font-weight: 700;">Name</td><td style="font-weight: 700;">{{ strtoupper($vName) }}</td></tr>
                    <tr><td style="font-weight: 700;">Address</td><td>{{ $vAddr }}</td></tr>
                    <tr><td style="font-weight: 700;">Phone</td><td>{{ $vPhone }}</td></tr>
                    <tr><td style="font-weight: 700;">NTN No</td><td>{{ $vNtn }}</td></tr>
                    <tr><td style="font-weight: 700;">{{ $taxShort }} No</td><td>{{ $salesTaxNo }}</td></tr>
                </table>
            </div>
            <div style="display: table-cell; width: 50%; padding-left: 6px; vertical-align: top;">
                <table class="cz-meta-tbl">
                    <tr><td colspan="2" style="background: #f3f4f6; font-weight: 800; text-align: center;">BUYER</td></tr>
                    <tr><td style="width: 34%; font-weight: 700;">Name</td><td style="font-weight: 700;">{{ $cName }}</td></tr>
                    <tr><td style="font-weight: 700;">Address</td><td>{{ $cAddr }}</td></tr>
                    <tr><td style="font-weight: 700;">NTN No</td><td>{{ $cNtn }}</td></tr>
                    <tr><td style="font-weight: 700;">STRN No</td><td>{{ $cStrn }}</td></tr>
                    <tr><td style="font-weight: 700;">Vendor #</td><td>{{ $vNo }}</td></tr>
                </table>
            </div>
        </div>

        <div class="cz-desc-box"><strong>Work Description:</strong> {{ $subj }}</div>

        <table class="cz-grid-tbl">
            <thead>
                <tr>
                    <th style="width: 6%;">S.#</th>
                    <th style="width: 31%;">DESCRIPTION</th>
                    <th style="width: 9%;">QTY</th>
                    <th style="width: 13%;">UNIT PRICE</th>
                    <th style="width: 14%;">EXCL. TAX</th>
                    <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                    <th style="width: 14%;">AMOUNT</th>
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

        <div class="cz-sum-box">
            <table>
                <tr>
                    <td>Sub-Total</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr style="background: #f3f4f6;">
                    <td>Grand Total:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 32px; position: relative;">
            <div style="display: inline-block; min-width: 240px; border-top: 1.5px solid #000; padding-top: 5px; font-weight: 800; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'left'])
                FOR M/S. {{ strtoupper($vName) }}
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
            $toLabel = $docType === 'work_completion' ? 'TO:' : 'DELIVERY TO:';
        @endphp
        <div style="text-align: center; font-size: 18pt; font-weight: 800; letter-spacing: 0.08em; margin-bottom: 14px;">
            {{ $dcHeading }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
            <div>
                <div style="font-size: 9pt; font-weight: 800; text-transform: uppercase;">{{ $toLabel }}</div>
                <div style="font-size: 11.5pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 9.5pt;">{{ $cAddr }}</div>@endif
            </div>
            <div style="font-size: 10pt; font-weight: 700;">
                Date: <span style="border-bottom: 1px solid #000; padding: 0 12px;">{{ $bDate }}</span>
            </div>
        </div>

        <div class="cz-desc-box"><strong>Work Description:</strong> {{ $subj }}</div>

        <table class="cz-line-tbl">
            <thead>
                <tr>
                    <th style="width: 10%; text-align: center;">S.#</th>
                    <th style="width: 72%; text-align: left;">DESCRIPTION</th>
                    <th style="width: 18%; text-align: center;">QTY</th>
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

        <div style="display: flex; justify-content: space-between; margin-top: 44px; position: relative;">
            <div style="width: 44%; border-top: 1.5px solid #000; padding-top: 6px; font-weight: 800; font-size: 9pt; text-align: center; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                CONTRACTOR SIGNATURE WITH RUBBER STAMP<br>
                <span style="font-size: 9.5pt;">FOR M/S. {{ strtoupper($vName) }}</span>
            </div>
            <div style="width: 44%; border-top: 1.5px solid #000; padding-top: 6px; font-weight: 800; font-size: 9pt; text-align: center;">
                RECEIVING SIGNATURE WITH RUBBER STAMP
            </div>
        </div>

    @else
        {{-- INVOICE (With Tax / Without Tax) OR QUOTATION --}}
        @php
            $isQuote = ($docType === 'quotation');
            $badgeText = $isQuote ? 'QUOTATION' : 'INVOICE';
            $toHeading = $isQuote ? 'QUOTATION TO:' : 'INVOICE TO:';
        @endphp
        <div style="display: table; width: 100%; margin-bottom: 10px;">
            <div style="display: table-cell; width: 54%; vertical-align: top; padding-right: 14px;">
                <div style="font-size: 9pt; font-weight: 800; text-transform: uppercase; margin-bottom: 2px;">{{ $toHeading }}</div>
                <div style="font-size: 12pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 9.5pt;">{{ $cAddr }}</div>@endif
            </div>
            <div style="display: table-cell; width: 46%; vertical-align: top; text-align: right;">
                <div class="cz-badge">{{ $badgeText }}</div>
                <table class="cz-meta-tbl" style="text-align: left;">
                    @if(!$isQuote)
                        <tr><td style="font-weight: 700; width: 42%;">Bill No</td><td>{{ $bNo }}</td></tr>
                    @endif
                    @if($vNo)<tr><td style="font-weight: 700;">Vendor No</td><td>{{ $vNo }}</td></tr>@endif
                    @if($vNtn)<tr><td style="font-weight: 700;">NTN No</td><td>{{ $vNtn }}</td></tr>@endif
                    @if($vStrn)<tr><td style="font-weight: 700;">STRN No</td><td>{{ $vStrn }}</td></tr>@endif
                    @if($vSst)<tr><td style="font-weight: 700;">SSTR No</td><td>{{ $vSst }}</td></tr>@endif
                </table>
            </div>
        </div>

        <div class="cz-desc-box"><strong>Work Description:</strong> {{ $subj }}</div>

        <table class="cz-line-tbl">
            <thead>
                <tr>
                    <th style="width: 52%; text-align: left;">DESCRIPTION</th>
                    <th style="width: 12%; text-align: center;">QTY</th>
                    <th style="width: 17%; text-align: right;">UNIT PRICE</th>
                    <th style="width: 19%; text-align: right;">AMOUNT</th>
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
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cz-sum-box">
            <table>
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Sub-Total</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr style="background: #f3f4f6;">
                    <td>Grand Total:</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 32px; position: relative;">
            <div style="display: inline-block; min-width: 240px; border-top: 1.5px solid #000; padding-top: 5px; font-weight: 800; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'left'])
                FOR M/S. {{ strtoupper($vName) }}
            </div>
        </div>
    @endif
</div>
