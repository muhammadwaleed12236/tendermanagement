@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Shaheen Enterprises')));
    $vNtn = $vendorNtn ?? ($company->ntn ?? ($company->ntn_number ?? ($chosenCompany->ntn ?? '')));
    $vStrn = $vendorStrn ?? ($company->gst ?? ($company->gst_number ?? ($chosenCompany->gst ?? '')));
    $vSst = $vendorSst ?? ($company->sst ?? ($company->sst_number ?? ($chosenCompany->sst ?? '')));
    $vNo = $vendorNo ?? ($company->vendor_no ?? ($company->vendor_number ?? ($chosenCompany->vendor_no ?? '')));

    $taxModeResolved = $taxInfo['mode'] ?? ($taxMode ?? ($taxType ?? ''));
    $isSstDoc = ($docType === 'sindh_sales_tax_invoice')
        || ($taxModeResolved === 'sst_15')
        || (stripos($taxLabelShort ?? ($taxLabel ?? ''), 'SST') !== false);
    $taxShort = $isSstDoc ? 'SST' : 'GST';
    $taxFull = $isSstDoc ? 'Sindh Sales Tax' : 'Sales Tax';
    $salesTaxNo = $isSstDoc ? ($vSst ?: $vStrn) : ($vStrn ?: $vSst);
    $fmtRate = CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxRate ?? 0), false);
    $taxRateLabel = $fmtRate . '%';
@endphp

<style>
    .tpl-shaheen-ent {
        font-family: 'Lora', Georgia, 'Times New Roman', serif;
        color: #000000;
        font-size: 10pt;
        line-height: 1.42;
    }
    .tpl-shaheen-ent * { box-sizing: border-box; }

    /* Open Parties Grid with Center Vertical Rule */
    .tpl-shaheen-ent .sh-party-band {
        border-top: 1.5px solid #000000;
        border-bottom: 1.75px solid #000000;
        padding: 12px 0;
        margin-bottom: 18px;
        display: table;
        width: 100%;
        table-layout: fixed;
    }
    .tpl-shaheen-ent .sh-party-col {
        display: table-cell;
        width: 50%;
        vertical-align: top;
    }
    .tpl-shaheen-ent .sh-party-col.is-left {
        border-right: 1.25px solid #000000;
        padding-right: 18px;
    }
    .tpl-shaheen-ent .sh-party-col.is-right {
        padding-left: 18px;
    }
    .tpl-shaheen-ent .sh-soft-pill {
        display: inline-block;
        background: #e5e7eb;
        border-radius: 5px;
        padding: 2.5px 11px;
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        color: #000000;
        margin-bottom: 6px;
        letter-spacing: 0.02em;
    }
    .tpl-shaheen-ent .sh-party-lines {
        font-size: 9.5pt;
        line-height: 1.42;
        color: #000000;
    }

    /* Horizontal-Rule Item Tables (Invoice / STI / Quotation) */
    .tpl-shaheen-ent table.sh-hr-tbl {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .tpl-shaheen-ent table.sh-hr-tbl thead th {
        background: #e5e7eb;
        border-top: 1.5px solid #000000;
        border-bottom: 1.5px solid #000000;
        border-left: none;
        border-right: none;
        padding: 6.5px 6px;
        font-size: 9.5pt;
        font-weight: 700;
        color: #000000;
        vertical-align: middle;
        line-height: 1.2;
    }
    .tpl-shaheen-ent table.sh-hr-tbl.has-head-div thead th {
        border-right: 1px solid #111827;
    }
    .tpl-shaheen-ent table.sh-hr-tbl.has-head-div thead th:last-child {
        border-right: none;
    }
    .tpl-shaheen-ent table.sh-hr-tbl tbody td {
        border: none;
        border-bottom: 1px solid #374151;
        padding: 6.5px 6px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
        line-height: 1.32;
    }

    /* Right Borderless Summary + Shaded Amount Due Bar */
    .tpl-shaheen-ent .sh-sum-right {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 24px;
    }
    .tpl-shaheen-ent .sh-sum-box {
        width: 46%;
    }
    .tpl-shaheen-ent table.sh-sum-kv {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 4px;
    }
    .tpl-shaheen-ent table.sh-sum-kv td {
        border: none;
        padding: 2.5px 10px;
        font-size: 10pt;
        color: #000000;
    }
    .tpl-shaheen-ent .sh-due-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #e5e7eb;
        border-top: 1.5px solid #000000;
        border-bottom: 1.5px solid #000000;
        padding: 5.5px 10px;
        font-weight: 700;
        font-size: 11.5pt;
        color: #000000;
    }
    .tpl-shaheen-ent .sh-due-bar.is-double {
        border-bottom: 3.5px double #000000;
    }

    /* Full Boxed Grid Table (Delivery Challan & Work Completion) */
    .tpl-shaheen-ent table.sh-box-tbl {
        width: 100%;
        border-collapse: collapse;
        border: 1.25px solid #000000;
        margin-bottom: 22px;
    }
    .tpl-shaheen-ent table.sh-box-tbl thead th {
        background: #e5e7eb;
        border: 1px solid #000000;
        padding: 7px 8px;
        font-size: 10pt;
        font-weight: 700;
        font-style: italic;
        color: #000000;
        text-align: center;
        vertical-align: middle;
    }
    .tpl-shaheen-ent table.sh-box-tbl tbody td {
        border: 1px solid #000000;
        padding: 6.5px 8px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
    }

    /* Bottom Signature Rule */
    .tpl-shaheen-ent .sh-sign-right-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 44px;
    }
    .tpl-shaheen-ent .sh-sign-right-box {
        width: 36%;
        border-top: 1.25px solid #000000;
        padding-top: 5px;
        text-align: center;
        position: relative;
        font-size: 10.5pt;
        color: #000000;
    }
</style>

<div class="tpl-shaheen-ent">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp

        <div style="text-align: center; font-size: 23pt; font-weight: 700; text-transform: uppercase; letter-spacing: 0.01em; color: #000000; margin-bottom: 10px; line-height: 1.1;">
            {{ $stiHeading }}
        </div>

        <div class="sh-party-band">
            <div class="sh-party-col is-left">
                <div><span class="sh-soft-pill">SUPPLIER NAME</span></div>
                <div class="sh-party-lines">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                    <div>Vendor # {{ $vNo ?: '-' }}</div>
                    <div>NTN: {{ $vNtn ?: '-' }} &nbsp;|&nbsp; STRN: {{ $vStrn ?: '-' }}</div>
                    @if($vSst)
                        <div>{{ $isSstDoc ? 'SNTN' : 'STRN' }}: {{ $vSst }}</div>
                    @endif
                </div>
            </div>
            <div class="sh-party-col is-right">
                <div><span class="sh-soft-pill">BUYER NAME</span></div>
                <div class="sh-party-lines">
                    <div style="font-weight: 700;">{{ $cName ?: '-' }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                    <div>{{ $subj }}</div>
                </div>
            </div>
        </div>

        <table class="orig-items-table sh-hr-tbl has-head-div">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">Qty</th>
                    <th style="width: 34%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 11%; text-align: center;">RATE</th>
                    <th style="width: 16%; text-align: center; font-size: 8.5pt;">VALUE<br>EXCL. {{ $taxShort }}</th>
                    <th style="width: 12%; text-align: center; font-size: 8.5pt;">{{ $taxShort }}<br>({{ $taxRateLabel }})</th>
                    <th style="width: 20%; text-align: center; font-size: 8.5pt;">TOTAL<br>INCL. {{ $taxShort }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $excl = round($qty * $rate, 2);
                        $rTax = round($excl * (((float) ($effectiveTaxRate ?? 0)) / 100), 2);
                        $incl = round($excl + $rTax, 2);
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($excl, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rTax, false) }}</td>
                        <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($incl, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sh-sum-right">
            <div class="sh-sum-box" style="width: 50%;">
                <table class="sh-sum-kv">
                    <tr>
                        <td style="text-align: right;">Subtotal Excl. {{ $taxShort }}:</td>
                        <td style="text-align: right; width: 105px;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right;">{{ $taxFull }} ({{ $taxRateLabel }}):</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                </table>
                <div class="sh-due-bar is-double">
                    <span>Amount Due:</span>
                    <span>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
            </div>
        </div>

        <div class="sh-sign-right-wrap lh-sig-spaced">
            <div class="sh-sign-right-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 84, 'align' => 'center'])
                <div style="font-style: italic; font-weight: 700;">For {{ $vName }}</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $isWcc = ($docType === 'work_completion');
            $leftPill = $isWcc ? 'ISSUED TO' : 'DELIVERED TO';
            $rightPill = $isWcc ? 'ISSUED BY' : 'DELIVERED BY';
            $descColHdr = $isWcc ? 'Description of Work' : 'Description of Items';
        @endphp

        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 10px; gap: 16px;">
            <div style="font-weight: 700; text-transform: uppercase; color: #000000; line-height: 1.05;">
                @if($isWcc)
                    <div style="font-size: 27pt;">WORK</div>
                    <div style="font-size: 18pt; margin-top: 2px;">COMPLETION CERTIFICATE</div>
                @else
                    <div style="font-size: 26pt;">DELIVERY</div>
                    <div style="font-size: 26pt;">CHALLAN</div>
                @endif
            </div>
            <div style="font-size: 10.5pt; font-weight: 700; white-space: nowrap; padding-bottom: 4px;">
                <span>Date:</span>
                <span style="display: inline-block; width: 120px; border-bottom: 1.25px solid #000000; margin-left: 6px; height: 12px;">&nbsp;</span>
            </div>
        </div>

        <div class="sh-party-band">
            <div class="sh-party-col is-left">
                <div><span class="sh-soft-pill">{{ $leftPill }}</span></div>
                <div class="sh-party-lines">
                    <div>{{ $cName ?: '-' }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                    <div>{{ $subj }}</div>
                </div>
            </div>
            <div class="sh-party-col is-right">
                <div><span class="sh-soft-pill">{{ $rightPill }}</span></div>
                <div class="sh-party-lines">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                    <div>Vendor # {{ $vNo ?: '-' }}</div>
                    <div>NTN: {{ $vNtn ?: '-' }} &nbsp;|&nbsp; STRN: {{ $salesTaxNo ?: '-' }}</div>
                </div>
            </div>
        </div>

        <table class="orig-items-table sh-box-tbl">
            <thead>
                <tr>
                    <th style="width: 11%; white-space: nowrap;">S. #</th>
                    <th style="width: 69%;">{{ $descColHdr }}</th>
                    <th style="width: 20%;">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align: center; font-style: italic; font-size: 11pt; color: #000000; margin: 22px 0 38px;">
            “Your Satisfaction is Our Priority, Quality is Our Commitment.”
        </div>

        <div class="lh-sig-spaced" style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 26px; position: relative;">
            <div style="width: 36%; border-top: 1.25px solid #000000; padding-top: 5px; text-align: center; font-style: italic; font-weight: 700; font-size: 10.5pt; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 84, 'align' => 'center'])
                {{ $vName }}
            </div>
            <div style="width: 36%; border-top: 1.25px solid #000000; padding-top: 5px; text-align: center; font-style: italic; font-weight: 700; font-size: 10.5pt;">
                Received by
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div style="font-size: 27pt; font-weight: 700; text-transform: uppercase; color: #000000; margin-bottom: 10px; line-height: 1.05;">
            QUOTATION
        </div>

        <div class="sh-party-band">
            <div class="sh-party-col is-left">
                <div><span class="sh-soft-pill">ISSUED TO</span></div>
                <div class="sh-party-lines">
                    <div>{{ $cName ?: '-' }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                    <div>{{ $subj }}</div>
                </div>
            </div>
            <div class="sh-party-col is-right">
                <div><span class="sh-soft-pill">SENT BY</span></div>
                <div class="sh-party-lines">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                    <div>Vendor # {{ $vNo ?: '-' }}</div>
                    <div>NTN: {{ $vNtn ?: '-' }} &nbsp;|&nbsp; STRN: {{ $salesTaxNo ?: '-' }}</div>
                </div>
            </div>
        </div>

        <table class="orig-items-table sh-hr-tbl has-head-div">
            <thead>
                <tr>
                    <th style="width: 9%; text-align: center; white-space: nowrap;">S. #</th>
                    <th style="width: 45%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 17%; text-align: center;">QUANTITY</th>
                    <th style="width: 13%; text-align: center;">RATE</th>
                    <th style="width: 16%; text-align: center;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $unitText = $unit !== '' ? $unit : 'Nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }} {{ $unitText }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sh-sum-right" style="margin-bottom: 22px;">
            <div class="sh-sum-box">
                @if(!empty($showTaxRow))
                    <table class="sh-sum-kv">
                        <tr>
                            <td style="text-align: right;">Subtotal:</td>
                            <td style="text-align: right; width: 96px;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Tax ({{ $taxRateLabel }}):</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                        </tr>
                    </table>
                @endif
                <div class="sh-due-bar">
                    <span>Amount Due:</span>
                    <span>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 22px; margin-top: 10px;">
            <div style="width: 56%; border: 1.25px solid #111827; border-radius: 6px; overflow: hidden; background: #ffffff;">
                <div style="background: #e5e7eb; padding: 4px 12px; font-weight: 700; font-size: 10.5pt; color: #000000;">Terms &amp; Conditions</div>
                <div style="padding: 6px 12px; font-size: 8.5pt; color: #000000; line-height: 1.48;">
                    <div>1. &nbsp;Prices are inclusive of all applicable taxes.</div>
                    <div>2. &nbsp;Payment Terms: 30 Days.</div>
                    <div>3. &nbsp;Validity: 30 Days from the date of Quotation.</div>
                    <div>4. &nbsp;Delivery: As per agreement.</div>
                    <div>5. &nbsp;Any changes in quantity or specifications</div>
                </div>
            </div>

            <div class="lh-sig-spaced" style="width: 36%; border-top: 1.25px solid #000000; padding-top: 5px; text-align: center; position: relative; font-style: italic; font-weight: 700; font-size: 10.5pt;">
                @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 84, 'align' => 'center'])
                For {{ $vName }}
            </div>
        </div>

    @else
        {{-- INVOICE (With Tax / Without Tax) --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 10px; gap: 16px;">
            <div style="font-size: 27pt; font-weight: 700; text-transform: uppercase; color: #000000; line-height: 1.05;">
                INVOICE
            </div>
            <div style="font-size: 10.5pt; font-weight: 700; white-space: nowrap; padding-bottom: 3px;">
                <span>Bill #:</span>
                <span style="display: inline-block; min-width: 118px; padding: 0 6px; border-bottom: 1.25px solid #000000; text-align: center;">{{ $bNo ?: '&nbsp;' }}</span>
            </div>
        </div>

        <div class="sh-party-band">
            <div class="sh-party-col is-left">
                <div><span class="sh-soft-pill">BILLED TO</span></div>
                <div class="sh-party-lines">
                    <div>{{ $cName ?: '-' }}</div>
                    @if($cAddr)<div>{{ $cAddr }}</div>@endif
                    <div>{{ $subj }}</div>
                </div>
            </div>
            <div class="sh-party-col is-right">
                <div><span class="sh-soft-pill">SENT BY</span></div>
                <div class="sh-party-lines">
                    <div style="font-weight: 700; font-size: 10.5pt;">{{ $vName }}</div>
                    <div>Vendor # {{ $vNo ?: '-' }}</div>
                    <div>NTN: {{ $vNtn ?: '-' }} &nbsp;|&nbsp; STRN: {{ $salesTaxNo ?: '-' }}</div>
                </div>
            </div>
        </div>

        <table class="orig-items-table sh-hr-tbl has-head-div">
            <thead>
                <tr>
                    <th style="width: 9%; text-align: center; white-space: nowrap;">S. #</th>
                    <th style="width: 45%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 17%; text-align: center;">QUANTITY</th>
                    <th style="width: 13%; text-align: center;">RATE</th>
                    <th style="width: 16%; text-align: center;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $unitText = $unit !== '' ? $unit : 'Nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left; font-weight: 700;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }} {{ $unitText }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="sh-sum-right">
            <div class="sh-sum-box">
                @if(!empty($showTaxRow))
                    <table class="sh-sum-kv">
                        <tr>
                            <td style="text-align: right;">Subtotal:</td>
                            <td style="text-align: right; width: 96px;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td style="text-align: right;">Tax ({{ $taxRateLabel }}):</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                        </tr>
                    </table>
                @endif
                <div class="sh-due-bar">
                    <span>Amount Due:</span>
                    <span>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
            </div>
        </div>

        <div class="sh-sign-right-wrap lh-sig-spaced">
            <div class="sh-sign-right-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 84, 'align' => 'center'])
                <div>For {{ $vName }}</div>
            </div>
        </div>
    @endif
</div>
