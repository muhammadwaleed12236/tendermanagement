@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Al-Mehran Enterprises'));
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
    .tpl-al-mehran-ent {
        font-family: 'Gadugi', 'Noto Sans', 'Segoe UI', Arial, sans-serif;
        color: #000;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-al-mehran-ent.is-sti {
        font-family: 'Maiandra GD', 'Trebuchet MS', 'Segoe UI', sans-serif;
    }
    .tpl-al-mehran-ent * { box-sizing: border-box; }
    .tpl-al-mehran-ent .ame-dbl-box {
        border: 3px double #000;
    }
    .tpl-al-mehran-ent table.ame-dbl-table {
        width: 100%;
        border-collapse: collapse;
        border: 3px double #000;
        margin-bottom: 10px;
    }
    .tpl-al-mehran-ent table.ame-dbl-table th,
    .tpl-al-mehran-ent table.ame-dbl-table td {
        border: 1px solid #000;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-al-mehran-ent table.ame-dbl-table thead th {
        background: #f3f4f6;
        font-weight: 700;
        text-align: center;
        font-size: 10pt;
        color: #000;
    }
    .tpl-al-mehran-ent .ame-spaced-title {
        text-align: center;
        font-size: 16pt;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-decoration: underline;
        margin: 12px 0;
        text-transform: uppercase;
    }
    .tpl-al-mehran-ent .ame-meta-box {
        border: 1.5px solid #000;
        width: 100%;
        border-collapse: collapse;
        font-size: 10pt;
    }
    .tpl-al-mehran-ent .ame-meta-box td {
        border: 1px solid #000;
        padding: 4px 8px;
    }
    .tpl-al-mehran-ent .ame-totals-right {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 18px;
    }
    .tpl-al-mehran-ent table.ame-tot-tbl {
        border-collapse: collapse;
        border: 3px double #000;
        min-width: 280px;
    }
    .tpl-al-mehran-ent table.ame-tot-tbl td {
        border: 1px solid #000;
        padding: 6px 10px;
        font-weight: 700;
        font-size: 10.5pt;
    }
</style>

<div class="tpl-al-mehran-ent {{ in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true) ? 'is-sti' : '' }}">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiTitle = $docType === 'sindh_sales_tax_invoice'
                ? 'SINDH SALES TAX INVOICE'
                : 'SALES TAX INVOICE';
        @endphp
        <div class="ame-spaced-title" style="letter-spacing: 0.26em; font-size: 15pt;">{{ $stiTitle }}</div>

        <div style="display: flex; justify-content: space-between; font-size: 10pt; font-weight: 700; margin-bottom: 10px;">
            <div>Serial #. {{ $bNo }}</div>
            <div>Date. {{ $bDate }}</div>
            <div>Time of Supply ______________</div>
        </div>

        <table class="ame-dbl-table">
            <tbody>
                <tr>
                    <td style="width: 50%; vertical-align: top; padding: 8px 10px;">
                        <div style="font-size: 9pt; font-weight: 700; text-transform: uppercase; color: #333; margin-bottom: 3px;">Supplier</div>
                        <div style="font-size: 11pt; font-weight: 700;">M/s. {{ strtoupper($vName) }}</div>
                        @if($vAddr)<div style="font-size: 9.5pt; margin-top: 2px;">{{ $vAddr }}</div>@endif
                        @if($vPhone)<div style="font-size: 9.5pt;">Tel: {{ $vPhone }}</div>@endif
                        <div style="font-size: 9.5pt; margin-top: 3px;">
                            <strong>NTN:</strong> {{ $vNtn }}
                            @if($salesTaxNo) | <strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }} @endif
                        </div>
                    </td>
                    <td style="width: 50%; vertical-align: top; padding: 8px 10px;">
                        <div style="font-size: 9pt; font-weight: 700; text-transform: uppercase; color: #333; margin-bottom: 3px;">Buyer / Recipient</div>
                        <div style="font-size: 11pt; font-weight: 700;">M/s. {{ $cName }}</div>
                        @if($cAddr)<div style="font-size: 9.5pt; margin-top: 2px;">{{ $cAddr }}</div>@endif
                        @if($cNtn)<div style="font-size: 9.5pt; margin-top: 3px;"><strong>NTN:</strong> {{ $cNtn }}</div>@endif
                        @if($cStrn)<div style="font-size: 9.5pt;"><strong>STRN:</strong> {{ $cStrn }}</div>@endif
                    </td>
                </tr>
            </tbody>
        </table>

        <div style="font-size: 10pt; font-weight: 700; margin-bottom: 8px;">Term of Sale : ________________________________________</div>

        <table class="ame-dbl-table">
            <thead>
                <tr>
                    <th style="width: 7%;">QTY</th>
                    <th style="width: 28%;">Description of Goods</th>
                    <th style="width: 11%;">Unit Price</th>
                    <th style="width: 14%;">Value Excluding {{ $taxShort }}</th>
                    <th style="width: 11%;">Rate of {{ $taxShort }}</th>
                    <th style="width: 14%;">Total {{ $taxShort }} Payable</th>
                    <th style="width: 15%;">Value Including {{ $taxShort }}</th>
                </tr>
                <tr style="background: #e5e7eb; font-size: 9pt;">
                    <th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th>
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
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($excl, true) }}</td>
                        <td style="text-align: center;">{{ $taxRateLabel }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, true) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($incl, true) }}</td>
                    </tr>
                @endforeach
                <tr style="background: #f3f4f6; font-weight: 700;">
                    <td colspan="3" style="text-align: right;">TOTAL</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    <td style="text-align: center;">{{ $taxRateLabel }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </tbody>
        </table>

        <div style="display: flex; justify-content: flex-end; margin-top: 16px;">
            <div style="border: 1.5px solid #000; padding: 10px 18px; min-width: 240px; min-height: 68px; position: relative;">
                @include('bills.partials.stamp_overlay')
                <div style="font-weight: 700; font-size: 10pt;">Signature: _______________________</div>
                <div style="font-size: 9pt; margin-top: 20px; font-weight: 700;">For M/s. {{ strtoupper($vName) }}</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
        @endphp
        <div style="text-align: center; margin-bottom: 12px;">
            <div style="font-size: 12.5pt; font-weight: 700;">{{ $cName }}</div>
            @if($cAddr)<div style="font-size: 10pt; margin-top: 2px;">{{ $cAddr }}</div>@endif
        </div>

        <div class="ame-spaced-title" style="letter-spacing: 0.14em;">{{ $dcHeading }}</div>

        <div style="font-size: 10.5pt; font-weight: 700; text-decoration: underline; margin-bottom: 10px;">
            Subject: {{ $subj }}
        </div>

        <table class="ame-dbl-table">
            <thead>
                <tr>
                    <th style="width: 10%;">S. #.</th>
                    <th style="width: 72%;">{{ $docType === 'work_completion' ? 'Items / Scope of Work' : 'Items' }}</th>
                    <th style="width: 18%;">Quantity</th>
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

        <div style="margin-top: 32px; position: relative;">
            @include('bills.partials.stamp_overlay')
            <div style="font-weight: 700; font-size: 10.5pt; text-decoration: underline; margin-bottom: 24px;">
                M/S. {{ strtoupper($vName) }}
            </div>
            <div style="font-weight: 700; font-size: 10.5pt; text-decoration: underline;">
                RECEIVING SIGNATURE
            </div>
        </div>

    @else
        {{-- Bill or Quotation --}}
        @php
            $isQuote = ($docType === 'quotation');
            $heading = $isQuote ? 'QUOTATION / ESTIMATE' : 'BILL / CASH MEMO';
        @endphp
        <div style="display: table; width: 100%; margin-bottom: 8px;">
            <div style="display: table-cell; width: 62%; vertical-align: top; padding-right: 14px;">
                <div style="font-size: 12pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 10pt; margin-top: 2px;">{{ $cAddr }}</div>@endif
            </div>
            <div style="display: table-cell; width: 38%; vertical-align: top;">
                @if(!$isQuote)
                    <table class="ame-meta-box">
                        <tr>
                            <td style="font-weight: 700; width: 42%;">Bill #.</td>
                            <td>{{ $bNo }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">NTN #.</td>
                            <td>{{ $vNtn }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">Vendor #.</td>
                            <td>{{ $vNo }}</td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        <div class="ame-spaced-title">{{ $heading }}</div>

        <div style="font-size: 10.5pt; font-weight: 700; text-decoration: underline; margin-bottom: 10px;">
            Subject: {{ $subj }}
        </div>

        <table class="ame-dbl-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S. #.</th>
                    <th style="width: 46%;">PARTICULARS</th>
                    <th style="width: 14%;">QUANTITY</th>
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
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="ame-totals-right">
            <table class="ame-tot-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Amount</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr style="background: #f3f4f6;">
                    <td>TOTAL AMOUNT</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 22px; position: relative;">
            @include('bills.partials.stamp_overlay')
            <div style="font-weight: 700; font-size: 11pt; text-decoration: underline;">
                {{ $isQuote ? 'FOR ' . strtoupper($vName) : strtoupper($vName) }}
            </div>
        </div>
    @endif
</div>
