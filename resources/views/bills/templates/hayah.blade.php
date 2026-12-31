@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Hayah Enterprises')));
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
    $taxFull = $isSstDoc ? 'Sindh Sales Tax' : 'Sales Tax';
    $salesTaxNo = $isSstDoc ? ($vSst ?: $vStrn) : ($vStrn ?: $vSst);
    $fmtRate = CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxRate ?? 0), false);
    $taxRateLabel = $fmtRate . '%';
    $vUpper = strtoupper((string) $vName);
    $buyerLine = trim($cName . ($cAddr ? ', ' . $cAddr : ''));
@endphp

<style>
    .tpl-hayah-ent {
        font-family: 'Eras Medium ITC', 'Trebuchet MS', Arial, sans-serif;
        color: #000000;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-hayah-ent * { box-sizing: border-box; }
    .tpl-hayah-ent .hy-demi {
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        color: #000000;
    }

    /* Outer double-frame box used in Bill, Quotation, Delivery Challan & Work Completion */
    .tpl-hayah-ent .hy-dbl-outer {
        border: 1.25px solid #000000;
        padding: 2.5px;
        background: #ffffff;
        margin-bottom: 18px;
    }
    .tpl-hayah-ent table.hy-dbl-inner {
        width: 100%;
        border-collapse: collapse;
        border: 1.25px solid #000000;
        background: #ffffff;
    }
    .tpl-hayah-ent table.hy-dbl-inner td {
        border: 1.25px solid #000000;
        padding: 12px 14px;
        vertical-align: middle;
        color: #000000;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 10.5pt;
        line-height: 1.45;
    }

    /* Centered Underlined Headings */
    .tpl-hayah-ent .hy-title-wrap {
        text-align: center;
        margin: 8px 0 18px;
    }
    .tpl-hayah-ent .hy-main-title {
        display: inline-block;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 18.5pt;
        text-transform: uppercase;
        color: #000000;
        border-bottom: 1.8px solid #000000;
        padding: 0 12px 2px;
        line-height: 1.15;
    }
    .tpl-hayah-ent .hy-sub-title {
        display: inline-block;
        max-width: 100%;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 13pt;
        color: #000000;
        border-bottom: 1.6px solid #000000;
        padding: 0 10px 2px;
        margin-top: 4px;
        line-height: 1.25;
        white-space: normal;
        overflow-wrap: break-word;
        word-break: break-word;
        text-align: center;
    }

    /* Solid-bordered Grid Tables (Bill, Quotation, DC, WC) */
    .tpl-hayah-ent table.hy-grid-tbl {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        border: 1.25px solid #000000;
        background: #ffffff;
        margin-bottom: 12px;
    }
    .tpl-hayah-ent table.hy-grid-tbl thead th {
        border: 1.25px solid #000000;
        background: #ffffff;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 10pt;
        color: #000000;
        text-align: center;
        padding: 7px 6px;
        vertical-align: middle;
    }
    .tpl-hayah-ent table.hy-grid-tbl th.hy-sr-col {
        white-space: nowrap;
        padding: 7px 4px;
    }
    .tpl-hayah-ent table.hy-grid-tbl tbody td {
        border: 1.25px solid #000000;
        background: #ffffff;
        font-family: 'Eras Medium ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 400;
        font-size: 10pt;
        color: #000000;
        padding: 9px 8px;
        vertical-align: middle;
    }

    /* Right Summary Table (Bill / Quotation) */
    .tpl-hayah-ent .hy-sum-right {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 34px;
    }
    .tpl-hayah-ent table.hy-sum-box {
        width: 36%;
        table-layout: fixed;
        border-collapse: collapse;
        border: 1.25px solid #000000;
        background: #ffffff;
    }
    .tpl-hayah-ent table.hy-sum-box td {
        border: 1.25px solid #000000;
        padding: 5px 10px;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 10pt;
        color: #000000;
        text-align: center;
        vertical-align: middle;
    }

    /* Bottom Underlined Signature Text */
    .tpl-hayah-ent .hy-sign-underlined {
        display: inline-block;
        position: relative;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 10.5pt;
        text-transform: uppercase;
        color: #000000;
        border-bottom: 1.5px solid #000000;
        padding: 0 22px 2px 0;
    }

    /* Sindh Sales Tax Invoice Specific Styles (Dashed Borders + Gray Header) */
    .tpl-hayah-ent .hy-sti-party-box {
        border: 1.5px dashed #000000;
        background: #ffffff;
        display: flex;
        align-items: stretch;
        margin-bottom: 14px;
    }
    .tpl-hayah-ent .hy-sti-party-col {
        width: 50%;
        padding: 8px 10px 6px;
    }
    .tpl-hayah-ent .hy-sti-party-col + .hy-sti-party-col {
        border-left: 1.5px dashed #000000;
    }
    .tpl-hayah-ent table.hy-sti-kv {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-hayah-ent table.hy-sti-kv td {
        border: none;
        padding: 3px 4px;
        font-size: 9pt;
        color: #000000;
        vertical-align: middle;
        line-height: 1.3;
    }
    .tpl-hayah-ent table.hy-sti-kv td.hy-kv-lbl {
        width: 40%;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        white-space: nowrap;
        text-align: left;
    }
    .tpl-hayah-ent table.hy-sti-kv td.hy-kv-val {
        width: 60%;
        text-align: center;
    }
    .tpl-hayah-ent .hy-val-line {
        border-bottom: 1px solid #000000;
        padding-bottom: 2px;
        display: block;
        width: 100%;
    }
    .tpl-hayah-ent table.hy-sti-tbl {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px dashed #000000;
        margin-top: 10px;
        margin-bottom: 24px;
    }
    .tpl-hayah-ent table.hy-sti-tbl thead th {
        border: 1.5px dashed #000000;
        background: #e5e7eb;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 9pt;
        color: #000000;
        text-align: center;
        padding: 8px 5px;
        vertical-align: middle;
        line-height: 1.25;
    }
    .tpl-hayah-ent table.hy-sti-tbl tbody td {
        border: 1.5px dashed #000000;
        background: #ffffff;
        font-family: 'Eras Medium ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 400;
        font-size: 9pt;
        color: #000000;
        padding: 12px 6px;
        vertical-align: middle;
        line-height: 1.38;
    }
    .tpl-hayah-ent .hy-sti-sign-box {
        width: 34%;
        min-height: 62px;
        margin-left: auto;
        border: 1.5px dashed #000000;
        padding: 16px 14px;
        display: flex;
        align-items: center;
        position: relative;
        font-family: 'Eras Demi ITC', 'Trebuchet MS', Arial, sans-serif;
        font-weight: 600;
        font-size: 9.5pt;
        color: #000000;
    }
    body.show-stamp-mode .tpl-hayah-ent .lh-sig-spaced.is-dcwc,
    .show-stamp-mode .tpl-hayah-ent .lh-sig-spaced.is-dcwc {
        margin-top: 132px !important;
    }
</style>

<div class="tpl-hayah-ent">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $itemList = collect($items)->values();
            $itemCount = max(1, $itemList->count());
            $stiUnitMerged = CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false);
        @endphp

        <div class="hy-title-wrap" style="margin: 4px 0 18px;">
            <span class="hy-main-title">{{ $stiHeading }}</span>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 12px; font-size: 10pt;">
            <div>
                <span class="hy-demi">S. NO.</span>
                <span class="hy-demi" style="display: inline-block; min-width: 72px; text-align: center; border-bottom: 1.5px solid #000000; margin-left: 8px; padding: 0 6px 1px;">{{ $bNo ?: '-' }}</span>
            </div>
            <div>
                <span class="hy-demi">DATE.</span>
                <span style="display: inline-block; width: 112px; border-bottom: 1.25px solid #000000; margin-left: 4px; height: 12px;">&nbsp;</span>
            </div>
        </div>

        <div class="hy-sti-party-box">
            <div class="hy-sti-party-col">
                <table class="hy-sti-kv">
                    <tr>
                        <td class="hy-kv-lbl">Name of Supplier's</td>
                        <td class="hy-kv-val hy-demi">{{ $vName }}</td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl" style="vertical-align: top; padding-top: 6px;">Address</td>
                        <td class="hy-kv-val">
                            <span class="hy-val-line">{{ $vAddr ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl">Telephone #.</td>
                        <td class="hy-kv-val">
                            <span class="hy-val-line">{{ $vPhone ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl">ST Registration #.</td>
                        <td class="hy-kv-val">{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                </table>
            </div>
            <div class="hy-sti-party-col">
                <table class="hy-sti-kv">
                    <tr>
                        <td class="hy-kv-lbl">Name of Buyer's</td>
                        <td class="hy-kv-val hy-demi">{{ $cName ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl" style="vertical-align: top; padding-top: 6px;">Address</td>
                        <td class="hy-kv-val">
                            <span class="hy-val-line">{{ $cAddr ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl">Telephone #.</td>
                        <td class="hy-kv-val">
                            <span class="hy-val-line">{{ $cPhone ?: '-' }}</span>
                        </td>
                    </tr>
                    <tr>
                        <td class="hy-kv-lbl">ST Registration #.</td>
                        <td class="hy-kv-val">{{ $cStrn ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="display: flex; align-items: flex-end; margin-bottom: 10px;">
            <span class="hy-demi" style="font-size: 10pt; white-space: nowrap; margin-right: 14px; line-height: 1.2;">Sale :</span>
            <div style="flex: 1; text-align: center; border-bottom: 1.5px dashed #000000; padding-bottom: 3px;">
                <span class="hy-demi" style="font-size: 10.5pt; text-transform: uppercase; border-bottom: 1.5px solid #000000; padding: 0 8px 1px;">{{ strtoupper($subj) }}</span>
            </div>
        </div>

        <table class="orig-items-table hy-sti-tbl">
            <thead>
                <tr>
                    <th style="width: 8%;">Quantity</th>
                    <th style="width: 31%;">Particular of Goods</th>
                    <th style="width: 11%;">Unit Price</th>
                    <th style="width: 14%;">Value Excluding<br>{{ $taxFull }}</th>
                    <th style="width: 11%;">Rate of<br>{{ $taxFull }}<br>{{ $taxRateLabel }}</th>
                    <th style="width: 12%;">Total {{ $taxFull }}<br>Payable</th>
                    <th style="width: 13%;">Value including<br>{{ $taxFull }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($itemList as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        @if($idx === 0)
                            <td rowspan="{{ $itemCount }}" style="text-align: center;">{{ $stiUnitMerged }}</td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center;">{{ $taxRateLabel }}</td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: left;">No items found.</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">{{ $taxRateLabel }}</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="lh-sig-spaced" style="margin-top: 34px; display: flex; justify-content: flex-end;">
            <div class="hy-sti-sign-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 6, 'width' => 86, 'align' => 'right'])
                <span>Signature:</span>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
        @endphp

        <div style="text-align: right; margin-bottom: 14px; font-size: 10pt;">
            <span class="hy-demi">Dated:-</span>
            <span style="display: inline-block; width: 140px; border-bottom: 1.5px solid #000000; margin-left: 6px; height: 12px;">&nbsp;</span>
        </div>

        <div class="hy-dbl-outer" style="margin-bottom: 16px;">
            <table class="hy-dbl-inner">
                <tr>
                    <td style="text-align: left;">{{ $buyerLine ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="hy-title-wrap" style="margin: 6px 0 14px;">
            <span class="hy-main-title" style="font-size: 18pt;">{{ $dcHeading }}</span>
        </div>

        <p class="hy-demi" style="font-size: 10pt; margin: 0 0 14px; line-height: 1.38; text-align: left;">
            This is to certify that the following repair / service work has been completed and the item have been repaired satisfactorily.
        </p>

        <table class="orig-items-table hy-grid-tbl" style="margin-bottom: 24px;">
            <thead>
                <tr>
                    <th class="hy-sr-col" style="width: 9.5%;">S. #.</th>
                    <th style="width: 73.5%;">Items</th>
                    <th style="width: 17%;">Quantity</th>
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
                        <td class="hy-demi" style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="lh-sig-spaced is-dcwc" style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 66px; position: relative;">
            <div style="position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 24, 'width' => 86, 'align' => 'left'])
                <span class="hy-sign-underlined">M/S. {{ $vUpper }}</span>
            </div>
            <div>
                <span class="hy-sign-underlined" style="padding: 0 8px 2px;">RECEIVING SIGNATURE</span>
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div class="hy-dbl-outer">
            <table class="hy-dbl-inner">
                <tr>
                    <td style="width: 60%; text-align: left;">{{ $buyerLine ?: '-' }}</td>
                    <td style="width: 40%; text-align: center; font-size: 18pt; letter-spacing: 0.02em;">QUOTATION</td>
                </tr>
            </table>
        </div>

        <div class="hy-title-wrap" style="margin: 14px 0 20px;">
            <span class="hy-sub-title" style="font-size: 13.5pt;">{{ $subj }}</span>
        </div>

        <table class="orig-items-table hy-grid-tbl">
            <thead>
                <tr>
                    <th class="hy-sr-col" style="width: 9.5%;">S. #.</th>
                    <th style="width: 43.5%;">Particulars of Items</th>
                    <th style="width: 9%;">Qty</th>
                    <th style="width: 13%;">Months</th>
                    <th style="width: 12%;">Rate</th>
                    <th style="width: 13%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $monthsCell = ($unit !== '' && strtolower($unit) !== 'nos') ? $unit : '-';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}</td>
                        <td style="text-align: center;">{{ $monthsCell }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="hy-sum-right">
            <table class="hy-sum-box" style="width: 38%;">
                @if(!empty($showTaxRow))
                    <tr>
                        <td style="width: 65.7895%;">TOTAL AMOUNT</td>
                        <td style="width: 34.2105%;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td>TOTAL AMOUNT</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @else
                    <tr>
                        <td style="width: 65.7895%;">TOTAL AMOUNT</td>
                        <td style="width: 34.2105%;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="lh-sig-spaced" style="margin-top: 46px; position: relative;">
            <div style="display: inline-block; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 24, 'width' => 90, 'align' => 'left'])
                <span class="hy-sign-underlined">M/S. {{ $vUpper }}</span>
            </div>
        </div>

    @else
        {{-- BILL / CASH MEMO (With Tax / Without Tax) --}}
        <div class="hy-dbl-outer" style="margin-bottom: 12px;">
            <table class="hy-dbl-inner">
                <tr>
                    <td style="width: 59%; text-align: left;">{{ $buyerLine ?: '-' }}</td>
                    <td style="width: 41%; text-align: center; padding: 8px 12px;">
                        <div>Bill #. {{ $bNo ?: '-' }}</div>
                        <div>NTN #. {{ $vNtn ?: '-' }}</div>
                        <div>Vendor #. {{ $vNo ?: '-' }}</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="hy-title-wrap" style="margin: 8px 0 14px;">
            <div><span class="hy-main-title">BILL / CASH MEMO</span></div>
            <div style="margin-top: 2px;"><span class="hy-sub-title">{{ strtoupper($subj) }}</span></div>
        </div>

        <table class="orig-items-table hy-grid-tbl">
            <thead>
                <tr>
                    <th class="hy-sr-col" style="width: 9.5%;">S. #.</th>
                    <th style="width: 54.5%;">Particulars of Items</th>
                    <th style="width: 11%;">Quantity</th>
                    <th style="width: 11%;">Rate</th>
                    <th style="width: 14%;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="hy-sum-right">
            <table class="hy-sum-box" style="width: 36%;">
                @if(!empty($showTaxRow))
                    <tr>
                        <td style="width: 61.1111%;">AMOUNT</td>
                        <td style="width: 38.8889%;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td>{{ $taxRateLabel }} {{ $taxShort }}</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td>TOTAL AMOUNT</td>
                        <td>{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @else
                    <tr>
                        <td style="width: 61.1111%;">AMOUNT</td>
                        <td style="width: 38.8889%;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="lh-sig-spaced" style="margin-top: 42px; position: relative;">
            <div style="display: inline-block; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 24, 'width' => 90, 'align' => 'left'])
                <span class="hy-sign-underlined">M/S. {{ $vUpper }}</span>
            </div>
        </div>
    @endif
</div>
