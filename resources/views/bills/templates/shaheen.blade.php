@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Shaheen Enterprises'));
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
    .tpl-shaheen-ent {
        font-family: 'Lora', Georgia, 'Times New Roman', serif;
        color: #111827;
        font-size: 10pt;
        line-height: 1.45;
    }
    .tpl-shaheen-ent * { box-sizing: border-box; }
    .tpl-shaheen-ent .sh-pill-hdr {
        display: inline-block;
        background: #f3f4f6;
        border: 1.5px solid #111827;
        border-radius: 999px;
        padding: 4px 20px;
        font-size: 14pt;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        margin-bottom: 10px;
    }
    .tpl-shaheen-ent .sh-tag-pill {
        display: inline-block;
        background: #e5e7eb;
        border: 1px solid #111827;
        border-radius: 999px;
        padding: 2px 10px;
        font-size: 8pt;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    .tpl-shaheen-ent .sh-meta-box {
        border: 1px solid #111827;
        border-radius: 6px;
        padding: 7px 10px;
        background: #f9fafb;
        font-size: 9.5pt;
    }
    .tpl-shaheen-ent table.sh-table {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #111827;
        margin-bottom: 10px;
    }
    .tpl-shaheen-ent table.sh-table th,
    .tpl-shaheen-ent table.sh-table td {
        border: 1px solid #4b5563;
        padding: 6px 8px;
        vertical-align: middle;
    }
    .tpl-shaheen-ent table.sh-table thead th {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 9.5pt;
        text-align: center;
        color: #111827;
    }
    .tpl-shaheen-ent .sh-sum-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 18px;
    }
    .tpl-shaheen-ent table.sh-sum-tbl {
        border-collapse: collapse;
        border: 1.5px solid #111827;
        min-width: 260px;
    }
    .tpl-shaheen-ent table.sh-sum-tbl td {
        border: 1px solid #4b5563;
        padding: 5px 10px;
        font-size: 9.5pt;
        font-weight: 700;
    }
    .tpl-shaheen-ent table.sh-sum-tbl tr.sh-due-row td {
        background: #e5e7eb;
        font-size: 11pt;
        font-weight: 700;
    }
</style>

<div class="tpl-shaheen-ent">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div style="text-align: center;">
            <div class="sh-pill-hdr">{{ $stiHeading }}</div>
        </div>

        <div style="display: flex; justify-content: space-between; font-size: 9.5pt; font-weight: 700; margin-bottom: 10px;">
            <div>Serial No.: {{ $bNo }}</div>
            <div>Date: {{ $bDate }}</div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 10px;">
            <div class="sh-meta-box">
                <div class="sh-tag-pill">SUPPLIER / ISSUER</div>
                <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                @if($vAddr)<div>{{ $vAddr }}</div>@endif
                @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                @if($vNtn)<div><strong>NTN:</strong> {{ $vNtn }}</div>@endif
                @if($salesTaxNo)<div><strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }}</div>@endif
            </div>
            <div class="sh-meta-box">
                <div class="sh-tag-pill">BUYER / RECIPIENT</div>
                <div style="font-weight: 700; font-size: 10.5pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
                @if($cNtn)<div><strong>NTN:</strong> {{ $cNtn }}</div>@endif
                @if($cStrn)<div><strong>STRN:</strong> {{ $cStrn }}</div>@endif
            </div>
        </div>

        <div style="margin-bottom: 10px; font-size: 10pt;">
            <strong>Subject:</strong> <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="sh-table">
            <thead>
                <tr>
                    <th style="width: 6%;">Sr. #</th>
                    <th style="width: 31%;">Description</th>
                    <th style="width: 9%;">Qty</th>
                    <th style="width: 12%;">Rate</th>
                    <th style="width: 14%;">Excl. Tax</th>
                    <th style="width: 13%;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                    <th style="width: 15%;">Incl. Total</th>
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

        <div class="sh-sum-wrap">
            <table class="sh-sum-tbl">
                <tr>
                    <td>Subtotal</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                </tr>
                <tr>
                    <td>{{ $taxShort }} ({{ $taxRateLabel }})</td>
                    <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                </tr>
                <tr class="sh-due-row">
                    <td>Amount Due</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 26px; display: flex; justify-content: flex-end; position: relative;">
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 700; position: relative;">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $isWcc = ($docType === 'work_completion');
            $dcHeading = $isWcc ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
            $leftPill = $isWcc ? 'ISSUED TO' : 'DELIVERED TO';
            $rightPill = $isWcc ? 'ISSUED BY' : 'DELIVERED BY';
            $descColHdr = $isWcc ? 'Description of Work' : 'Description of Items';
        @endphp
        <div style="text-align: center;">
            <div class="sh-pill-hdr" style="font-size: 13pt;">{{ $dcHeading }}</div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 10px;">
            <div class="sh-meta-box">
                <div class="sh-tag-pill">{{ $leftPill }}</div>
                <div style="font-weight: 700; font-size: 10.5pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
            </div>
            <div class="sh-meta-box">
                <div class="sh-tag-pill">{{ $rightPill }}</div>
                <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                <div><strong>Date:</strong> {{ $bDate }}</div>
                @if($bNo)<div><strong>Ref No.:</strong> {{ $bNo }}</div>@endif
            </div>
        </div>

        <div style="margin-bottom: 10px; font-size: 10pt;">
            <strong>Subject:</strong> <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="sh-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Sr. #</th>
                    <th style="width: 72%;">{{ $descColHdr }}</th>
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
                        <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; margin-top: 34px; position: relative;">
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 700; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                {{ $rightPill }} ({{ $vName }})
            </div>
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 700;">
                Received By &amp; Stamp
            </div>
        </div>

    @else
        {{-- Bill / Cash Memo OR Quotation --}}
        @php
            $isQuote = ($docType === 'quotation');
            $heading = $isQuote ? 'QUOTATION / ESTIMATE' : 'BILL / CASH MEMO';
        @endphp
        <div style="text-align: center;">
            <div class="sh-pill-hdr">{{ $heading }}</div>
        </div>

        <div style="display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 12px; margin-bottom: 10px;">
            <div class="sh-meta-box">
                <div class="sh-tag-pill">{{ $isQuote ? 'QUOTATION TO' : 'BILL TO' }}</div>
                <div style="font-weight: 700; font-size: 10.5pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
            </div>
            <div class="sh-meta-box">
                @if($isQuote)
                    <div><strong>Date:</strong> {{ $bDate }}</div>
                    @if($vNtn)<div><strong>NTN #:</strong> {{ $vNtn }}</div>@endif
                    @if($salesTaxNo)<div><strong>{{ $taxShort }} #:</strong> {{ $salesTaxNo }}</div>@endif
                @else
                    <div><strong>Bill #:</strong> {{ $bNo }}</div>
                    <div><strong>Date:</strong> {{ $bDate }}</div>
                    @if($vNo)<div><strong>Vendor #:</strong> {{ $vNo }}</div>@endif
                    @if($vNtn)<div><strong>NTN #:</strong> {{ $vNtn }}</div>@endif
                @endif
            </div>
        </div>

        <div style="margin-bottom: 10px; font-size: 10pt;">
            <strong>Subject:</strong> <span style="text-decoration: underline;">{{ $subj }}</span>
        </div>

        <table class="sh-table">
            <thead>
                <tr>
                    <th style="width: 8%;">Sr. #</th>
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
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sh-sum-wrap">
            <table class="sh-sum-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Subtotal</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxShort }} ({{ $taxRateLabel }})</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="sh-due-row">
                    <td>Amount Due</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 28px; display: flex; justify-content: flex-end; position: relative;">
            <div style="border-top: 1.5px solid #111827; padding-top: 5px; min-width: 210px; text-align: center; font-weight: 700; position: relative;">
                @include('bills.partials.stamp_overlay')
                For {{ $vName }}
            </div>
        </div>
    @endif
</div>
