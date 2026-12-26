@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'Office Building'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Al-Mehran Enterprises')));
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
    .tpl-al-mehran-ent {
        font-family: 'Gadugi', 'Segoe UI', Arial, sans-serif;
        color: #000000;
        font-size: 11.5pt;
        line-height: 1.38;
    }
    .tpl-al-mehran-ent.is-sti {
        font-family: 'Maiandra GD', 'Trebuchet MS', 'Segoe UI', sans-serif;
        font-size: 11pt;
    }
    .tpl-al-mehran-ent * { box-sizing: border-box; }

    /* Word-style Double-Line Grid Tables (matches Bill, Quotation, DC, WC) */
    .tpl-al-mehran-ent table.ame-dbl-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 2px;
        border: 1.5px solid #000000;
        background: #ffffff;
        margin-bottom: 12px;
    }
    .tpl-al-mehran-ent table.ame-dbl-table th,
    .tpl-al-mehran-ent table.ame-dbl-table td {
        border: 1px solid #000000;
        background: #ffffff;
        padding: 7px 9px;
        vertical-align: middle;
        color: #000000;
    }
    .tpl-al-mehran-ent table.ame-dbl-table thead th {
        font-weight: 700;
        text-align: center;
        font-size: 12pt;
        line-height: 1.25;
    }
    .tpl-al-mehran-ent table.ame-dbl-table--dc thead th {
        font-size: 13.5pt;
    }

    /* Single-Column Top-Right Meta Box */
    .tpl-al-mehran-ent table.ame-meta-box {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #000000;
        background: #ffffff;
    }
    .tpl-al-mehran-ent table.ame-meta-box td {
        border: 1px solid #000000;
        padding: 3px 10px;
        text-align: center;
        font-size: 12pt;
        font-weight: 700;
        color: #000000;
        line-height: 1.28;
        white-space: nowrap;
    }

    /* Headings */
    .tpl-al-mehran-ent .ame-title-bill {
        text-align: center;
        font-size: 19pt;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-decoration: underline;
        margin: 14px 0 2px;
        text-transform: uppercase;
        color: #000000;
    }
    .tpl-al-mehran-ent .ame-title-doc {
        text-align: center;
        font-size: 19pt;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-decoration: underline;
        margin: 14px 0 4px;
        text-transform: uppercase;
        color: #000000;
    }
    .tpl-al-mehran-ent .ame-subtitle-center {
        text-align: center;
        font-size: 13.5pt;
        font-weight: 700;
        text-decoration: underline;
        margin: 0 0 14px;
        color: #000000;
    }

    /* Right-Aligned Summary Box (Rate + Amount columns width, white bg, double grid) */
    .tpl-al-mehran-ent .ame-totals-right {
        display: flex;
        justify-content: flex-end;
        margin-top: 8px;
        margin-bottom: 24px;
    }
    .tpl-al-mehran-ent table.ame-tot-tbl {
        width: auto;
        min-width: 245px;
        border-collapse: separate;
        border-spacing: 2px;
        border: 1.5px solid #000000;
        background: #ffffff;
    }
    .tpl-al-mehran-ent table.ame-tot-tbl td {
        border: 1px solid #000000;
        background: #ffffff;
        padding: 4px 14px;
        font-weight: 700;
        font-size: 12pt;
        text-align: center;
        color: #000000;
        white-space: nowrap;
    }

    /* Sindh Sales Tax / Sales Tax Invoice Specific Styles */
    .tpl-al-mehran-ent .ame-sti-heading {
        text-align: center;
        font-size: 18pt;
        font-weight: 700;
        letter-spacing: 0.24em;
        text-transform: uppercase;
        text-decoration: none;
        margin: 2px 0 14px;
        color: #000000;
    }
    .tpl-al-mehran-ent .ame-sti-meta-bar {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        font-size: 11pt;
        margin-bottom: 8px;
        color: #000000;
        gap: 14px;
    }
    .tpl-al-mehran-ent .ame-sti-blank-line {
        display: inline-block;
        border-bottom: 1.25px solid #000000;
        min-width: 115px;
        height: 14px;
        vertical-align: baseline;
    }
    .tpl-al-mehran-ent .ame-sti-parties-outer {
        border: 3px double #000000;
        padding: 2px 4px;
        margin-bottom: 8px;
        background: #ffffff;
    }
    .tpl-al-mehran-ent .ame-sti-parties-grid {
        display: table;
        width: 100%;
        table-layout: fixed;
    }
    .tpl-al-mehran-ent .ame-sti-party-col {
        display: table-cell;
        width: 50%;
        vertical-align: top;
        padding: 2px 6px;
    }
    .tpl-al-mehran-ent .ame-sti-party-col:first-child {
        border-right: 1px solid #000000;
    }
    .tpl-al-mehran-ent table.ame-sti-kv {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-al-mehran-ent table.ame-sti-kv td {
        border: none;
        padding: 2px 4px;
        vertical-align: middle;
        font-size: 10pt;
        color: #000000;
        line-height: 1.3;
    }
    .tpl-al-mehran-ent .ame-sti-kv-lbl {
        width: 40%;
        text-align: left;
        white-space: nowrap;
        font-weight: 400;
    }
    .tpl-al-mehran-ent .ame-sti-kv-val {
        width: 60%;
        text-align: center;
        border-bottom: 1px solid #000000 !important;
        font-weight: 400;
    }
    .tpl-al-mehran-ent table.ame-sti-main {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #000000;
        background: #ffffff;
    }
    .tpl-al-mehran-ent table.ame-sti-main th,
    .tpl-al-mehran-ent table.ame-sti-main td {
        border: 1px solid #000000;
        padding: 6px 5px;
        color: #000000;
        vertical-align: middle;
    }
    .tpl-al-mehran-ent table.ame-sti-main thead tr.ame-sti-h1 th {
        background: #ffffff;
        font-weight: 700;
        font-size: 11pt;
        text-align: center;
        line-height: 1.22;
    }
    .tpl-al-mehran-ent table.ame-sti-main thead tr.ame-sti-h2 th {
        background: #e5e7eb;
        font-weight: 400;
        font-size: 9.5pt;
        text-align: center;
        padding: 2px 4px;
    }
</style>

<div class="tpl-al-mehran-ent {{ in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true) ? 'is-sti' : '' }}">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiTitle = $docType === 'sindh_sales_tax_invoice'
                ? 'SINDH SALES TAX INVOICE'
                : 'SALES TAX INVOICE';
            $taxPhrase = $docType === 'sindh_sales_tax_invoice' ? 'Sindh Sales Tax' : 'Sales Tax';
            $itemList = collect($items)->values();
            $itemCount = max(1, $itemList->count());
            $firstRate = $itemList->isNotEmpty()
                ? (float) (is_array($itemList[0]) ? ($itemList[0]['unit_price'] ?? ($itemList[0]['rate'] ?? 0)) : ($itemList[0]->unit_price ?? ($itemList[0]->rate ?? 0)))
                : 0.0;
            $unitPriceCellVal = $itemCount === 1
                ? CompanyTemplateResolver::fmtAmount($firstRate, false)
                : CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false);
        @endphp

        <div class="ame-sti-heading">{{ $stiTitle }}</div>

        <div class="ame-sti-meta-bar">
            <div>
                <span>Serial #.</span>
                <span style="display:inline-block;min-width:95px;text-align:center;font-weight:700;border-bottom:1.25px solid #000;margin-left:4px;">{{ $bNo ?: '-' }}</span>
            </div>
            <div>
                <span>Date.</span>
                <span class="ame-sti-blank-line" style="min-width:130px;margin-left:4px;">&nbsp;</span>
            </div>
            <div>
                <span>Time of Supply</span>
                <span class="ame-sti-blank-line" style="min-width:125px;margin-left:8px;">&nbsp;</span>
            </div>
        </div>

        <div class="ame-sti-parties-outer">
            <div class="ame-sti-parties-grid">
                <div class="ame-sti-party-col">
                    <table class="ame-sti-kv">
                        <tr>
                            <td class="ame-sti-kv-lbl">Supplier’s Name</td>
                            <td class="ame-sti-kv-val">M/s. {{ $vUpper }}</td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl" style="vertical-align: top;">Address</td>
                            <td class="ame-sti-kv-val" style="line-height: 1.35;">{{ $vAddr ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl">Telephone #.</td>
                            <td class="ame-sti-kv-val">{{ $vPhone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl">NTN Registration #.</td>
                            <td class="ame-sti-kv-val" style="border-bottom: none !important;">{{ $vNtn ?: '-' }}</td>
                        </tr>
                    </table>
                </div>

                <div class="ame-sti-party-col">
                    <table class="ame-sti-kv">
                        <tr>
                            <td class="ame-sti-kv-lbl">Buyer’s Name</td>
                            <td rowspan="2" class="ame-sti-kv-val" style="font-weight: 700; font-size: 10.5pt; line-height: 1.3; vertical-align: middle;">
                                {{ $cName }}@if($cAddr), {{ $cAddr }}@endif
                            </td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl">Address</td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl">Telephone #.</td>
                            <td class="ame-sti-kv-val">{{ $cPhone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="ame-sti-kv-lbl">ST Registration #.</td>
                            <td class="ame-sti-kv-val" style="border-bottom: none !important;">{{ $cStrn ?: ($salesTaxNo ? '-' : '-') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div style="display: flex; align-items: baseline; font-size: 10.5pt; margin: 8px 0 8px; gap: 16px;">
            <span style="white-space: nowrap;">Term of Sale :</span>
            <span style="flex: 1; border-bottom: 1.25px solid #000; height: 14px;">&nbsp;</span>
        </div>

        <table class="orig-items-table ame-sti-main">
            <thead>
                <tr class="ame-sti-h1">
                    <th style="width: 8%;">QTY</th>
                    <th style="width: 34%;">Description of Goods</th>
                    <th style="width: 11%;">Unit Price</th>
                    <th style="width: 13.5%;">Value<br>Excluding<br>{{ $taxPhrase }}</th>
                    <th style="width: 10%;">Rate of<br>{{ $taxPhrase }}</th>
                    <th style="width: 11.5%;">Total<br>{{ $taxPhrase }}<br>Payable</th>
                    <th style="width: 12%;">Value<br>including<br>{{ $taxPhrase }}</th>
                </tr>
                <tr class="ame-sti-h2">
                    <th>1</th>
                    <th>2</th>
                    <th>3</th>
                    <th>4</th>
                    <th>5</th>
                    <th>6</th>
                    <th>7</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center; font-size: 10pt;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: left; font-size: 10pt; line-height: 1.32;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        @if($idx === 0)
                            <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 11pt; vertical-align: middle;">
                                {{ $unitPriceCellVal }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 11pt; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 11pt; vertical-align: middle;">
                                {{ $taxRateLabel }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 11pt; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 11pt; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: left;">No items found.</td>
                        <td style="text-align: center; font-weight: 700;">0</td>
                        <td style="text-align: center; font-weight: 700;">0</td>
                        <td style="text-align: center; font-weight: 700;">{{ $taxRateLabel }}</td>
                        <td style="text-align: center; font-weight: 700;">0</td>
                        <td style="text-align: center; font-weight: 700;">0</td>
                    </tr>
                @endforelse
                <tr>
                    <td class="orig-sig-pad-cell" colspan="7" style="padding: 14px 10px 44px; text-align: left; vertical-align: top; position: relative; font-size: 11pt;">
                        <span>Signature:</span>
                        @include('bills.partials.stamp_overlay', ['align' => 'right', 'bottom' => 6, 'width' => 176])
                    </td>
                </tr>
            </tbody>
        </table>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
        @endphp
        <div style="text-align: center; margin-bottom: 18px;">
            <div style="font-size: 14pt; font-weight: 700; color: #000;">
                {{ $cName }}@if($cAddr), {{ $cAddr }}@endif
            </div>
        </div>

        <div class="ame-title-doc" style="margin-bottom: 18px;">{{ $dcHeading }}</div>

        <table class="orig-items-table ame-dbl-table ame-dbl-table--dc">
            <thead>
                <tr>
                    <th style="width: 9%;">S. #.</th>
                    <th style="width: 73%;">Items</th>
                    <th style="width: 18%;">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center; font-weight: 400; font-size: 11.5pt;">{{ $idx + 1 }}</td>
                        <td style="text-align: left; font-weight: 400; font-size: 11.5pt;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center; font-weight: 700; font-size: 12pt;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-sig-block" style="margin-top: 42px; position: relative;">
            @include('bills.partials.stamp_overlay', ['align' => 'left', 'bottom' => 42, 'width' => 176])
            <div style="font-weight: 700; font-size: 12.5pt; text-decoration: underline; margin-bottom: 48px; color: #000;">
                M/S. {{ $vUpper }}
            </div>
            <div style="font-weight: 700; font-size: 12.5pt; text-decoration: underline; color: #000;">
                RECEIVING SIGNATURE
            </div>
        </div>

    @else
        {{-- Bill / Cash Memo (With Tax / Without Tax) OR Quotation / Estimate --}}
        @php
            $isQuote = ($docType === 'quotation');
        @endphp

        <div style="display: table; width: 100%; table-layout: fixed; margin-bottom: 10px;">
            <div style="display: table-cell; width: 61%; vertical-align: top; padding-right: 16px;">
                <div style="font-size: 12pt; font-weight: 400; line-height: 1.35; color: #000;">
                    {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                </div>
            </div>
            <div style="display: table-cell; width: 39%; vertical-align: top;">
                @if(!$isQuote)
                    <table class="ame-meta-box">
                        <tr>
                            <td>Bill #. {{ $bNo ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td>NTN #. {{ $vNtn ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td>Vendor #. {{ $vNo ?: '-' }}</td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        @if($isQuote)
            <div class="ame-title-doc">QUOTATION / ESTIMATE</div>
        @else
            <div class="ame-title-bill">BILL/CASH MEMO</div>
        @endif

        <div class="ame-subtitle-center">{{ $subj }}</div>

        <table class="orig-items-table ame-dbl-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S. #.</th>
                    <th style="width: 52%;">PARTICULARS</th>
                    <th style="width: 14%;">QUANTITY</th>
                    <th style="width: 12%;">RATE</th>
                    <th style="width: 14%;">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center; font-weight: 400; font-size: 11.5pt;">{{ $idx + 1 }}</td>
                        <td style="text-align: left; font-weight: 400; font-size: 11.5pt;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center; font-weight: 400; font-size: 11.5pt;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: center; font-weight: 400; font-size: 11.5pt;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center; font-weight: 400; font-size: 11.5pt;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="ame-totals-right">
            <table class="ame-tot-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td style="{{ $isQuote ? 'text-decoration: underline;' : '' }}">Amount</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td style="{{ $isQuote ? 'text-decoration: underline;' : '' }}">{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                @endif
                <tr>
                    <td style="{{ $isQuote ? 'text-decoration: underline;' : '' }}">TOTAL AMOUNT</td>
                    <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </table>
        </div>

        <div class="orig-sig-block" style="margin-top: 26px; position: relative;">
            @include('bills.partials.stamp_overlay', ['align' => 'left', 'bottom' => 14, 'width' => 176])
            <div style="font-weight: 700; font-size: 12pt; text-decoration: underline; color: #000;">
                {{ $isQuote ? 'FOR ' . $vUpper : $vUpper }}
            </div>
        </div>
    @endif
</div>
