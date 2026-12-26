@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Comzon')));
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
    .tpl-comzon-wrap {
        font-family: 'Bahnschrift', 'Barlow Semi Condensed', 'Roboto', Arial, sans-serif;
        color: #000000;
        font-size: 10pt;
        line-height: 1.35;
    }
    .tpl-comzon-wrap * { box-sizing: border-box; }

    /* Top-Right Bordered Heading (INVOICE / QUOTATION) */
    .tpl-comzon-wrap .cz-badge {
        display: inline-block;
        border: 1.5px solid #000000;
        padding: 3px 18px;
        font-size: 20pt;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #000000;
        line-height: 1.15;
        margin-bottom: 10px;
    }

    /* Borderless Right-Aligned Key/Value Meta Block */
    .tpl-comzon-wrap table.cz-kv-clean {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-comzon-wrap table.cz-kv-clean td {
        border: none;
        padding: 1.5px 0;
        color: #000000;
        font-size: 9.5pt;
        line-height: 1.32;
    }
    .tpl-comzon-wrap table.cz-kv-clean tr.is-big td {
        font-size: 11pt;
        font-weight: 700;
    }

    /* Full-Width Centered Framed Bar (Work Description: ...) */
    .tpl-comzon-wrap .cz-desc-box {
        border: 1.25px solid #000000;
        padding: 3.5px 10px;
        margin: 12px 0 8px;
        font-size: 10pt;
        text-align: center;
        color: #000000;
    }

    /* Horizontal-Rule-Only Line Table (Invoice / Quotation / DC / WC) */
    .tpl-comzon-wrap table.cz-line-tbl {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 12px;
    }
    .tpl-comzon-wrap table.cz-line-tbl thead th {
        border: none;
        border-top: 1.25px solid #000000;
        border-bottom: 1.25px solid #000000;
        padding: 6px 8px;
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        color: #000000;
        background: #ffffff;
    }
    .tpl-comzon-wrap table.cz-line-tbl tbody td {
        border: none;
        border-bottom: 1px solid #4b5563;
        padding: 8px 8px;
        vertical-align: middle;
        font-size: 9.5pt;
        font-weight: 400;
        color: #000000;
    }

    /* Border-Only Right Summary Box (No Internal Grid Lines, White BG) */
    .tpl-comzon-wrap .cz-sum-box {
        display: flex;
        justify-content: flex-end;
        margin-top: 6px;
        margin-bottom: 24px;
    }
    .tpl-comzon-wrap .cz-sum-inner {
        border: 1.25px solid #000000;
        background: #ffffff;
        padding: 4px 10px;
        min-width: 215px;
    }
    .tpl-comzon-wrap .cz-sum-inner table {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-comzon-wrap .cz-sum-inner td {
        border: none;
        padding: 2px 4px;
        font-size: 9.5pt;
        color: #000000;
        white-space: nowrap;
    }

    /* Left-Aligned Signature Bar */
    .tpl-comzon-wrap .cz-left-sign {
        margin-top: 58px;
        position: relative;
        width: 270px;
        text-align: center;
    }
    .tpl-comzon-wrap .cz-left-sign.is-sti {
        margin-top: 78px;
    }
    .tpl-comzon-wrap .cz-left-sign-rule {
        border-top: 1px solid #000000;
        padding-top: 4px;
        font-weight: 600;
        font-size: 10pt;
        text-transform: uppercase;
        color: #000000;
    }

    /* Sales Tax Invoice Tables */
    .tpl-comzon-wrap table.cz-sti-party {
        width: 100%;
        border-collapse: collapse;
        border: 1px solid #000000;
        background: #ffffff;
    }
    .tpl-comzon-wrap table.cz-sti-party td {
        border: 1px solid #000000;
        padding: 3.5px 6px;
        font-size: 9pt;
        color: #000000;
        vertical-align: middle;
        line-height: 1.3;
    }
    .tpl-comzon-wrap table.cz-sti-party td.cz-sp-lbl {
        font-weight: 700;
        white-space: nowrap;
        width: 36%;
    }
    .tpl-comzon-wrap table.cz-sti-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .tpl-comzon-wrap table.cz-sti-grid thead th {
        border: none;
        border-bottom: 1px solid #000000;
        background: #ffffff;
        color: #000000;
        font-weight: 700;
        font-size: 9pt;
        text-align: center;
        padding: 6px 5px;
        vertical-align: middle;
        line-height: 1.22;
    }
    .tpl-comzon-wrap table.cz-sti-grid tbody td {
        border: 1px solid #000000;
        padding: 7px 6px;
        font-size: 9pt;
        color: #000000;
        vertical-align: middle;
        background: #ffffff;
    }
</style>

<div class="tpl-comzon-wrap">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $taxWord = $docType === 'sindh_sales_tax_invoice' ? 'Sindh Sales Tax' : 'Sales Tax';
            $rateWord = $docType === 'sindh_sales_tax_invoice' ? 'SST' : 'Sales Tax';
            $itemList = collect($items)->values();
            $itemCount = max(1, $itemList->count());
            $firstRate = $itemList->isNotEmpty()
                ? (float) (is_array($itemList[0]) ? ($itemList[0]['unit_price'] ?? ($itemList[0]['rate'] ?? 0)) : ($itemList[0]->unit_price ?? ($itemList[0]->rate ?? 0)))
                : 0.0;
            $unitPriceMerged = $itemCount === 1
                ? CompanyTemplateResolver::fmtAmount($firstRate, false)
                : CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false);
        @endphp

        <div style="text-align: center; font-size: 20pt; font-weight: 700; text-transform: uppercase; color: #000000; margin-bottom: 10px;">
            {{ $stiHeading }}
        </div>

        <div style="width: 242px; margin-left: auto; margin-bottom: 14px; font-size: 9.5pt; color: #000000;">
            <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 10px; margin-bottom: 4px;">
                <span style="font-weight: 600; white-space: nowrap;">Serial Number</span>
                <span style="display: inline-block; min-width: 122px; width: auto; padding: 0 4px; border-bottom: 1px solid #000000; text-align: center; font-weight: 700; white-space: nowrap;">{{ $bNo ?: '-' }}</span>
            </div>
            <div style="display: flex; align-items: baseline; justify-content: space-between; gap: 10px;">
                <span style="font-weight: 600; white-space: nowrap;">Date:</span>
                <span style="display: inline-block; min-width: 122px; border-bottom: 1px solid #000000; height: 13px;">&nbsp;</span>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; margin-bottom: 14px;">
            <div style="width: 50%;">
                <table class="cz-sti-party">
                    <tr>
                        <td class="cz-sp-lbl">Supplier’s Name</td>
                        <td style="font-weight: 700;">M/s. {{ $vName }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">Address</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">Telephone #.</td>
                        <td>{{ $vPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">NTN No:</td>
                        <td>{{ $vNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">{{ $isSstDoc ? 'SSTR #.' : 'STRN #.' }}</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <div style="width: 42%;">
                <table class="cz-sti-party">
                    <tr>
                        <td class="cz-sp-lbl">Buyer Name</td>
                        <td rowspan="2" style="text-align: center; font-weight: 700; vertical-align: middle; line-height: 1.3;">
                            {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                        </td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">Address</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">Telephone #.</td>
                        <td style="text-align: center;">{{ $cPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">NTN No:</td>
                        <td style="text-align: center;">{{ $cNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="cz-sp-lbl">STRN #.</td>
                        <td style="text-align: center;">{{ $cStrn ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="cz-desc-box"><strong>Work Description:</strong> {{ $subj }}</div>

        <table class="orig-items-table cz-sti-grid">
            <thead>
                <tr>
                    <th style="width: 30%;">DESCRIPTION</th>
                    <th style="width: 6.5%;">Qty</th>
                    <th style="width: 10.5%;">Unit Price</th>
                    <th style="width: 13.5%;">Value<br>Excluding<br>{{ $taxWord }}</th>
                    <th style="width: 11.5%;">Rate of<br>{{ $rateWord }}</th>
                    <th style="width: 13.5%;">Total {{ $rateWord }}<br>Payable</th>
                    <th style="width: 14.5%;">Value<br>Including<br>{{ $taxWord }}</th>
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
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        @if($idx === 0)
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ $unitPriceMerged }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ $taxRateLabel }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td>No items found.</td>
                        <td style="text-align: center;">-</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">{{ $taxRateLabel }}</td>
                        <td style="text-align: center;">0</td>
                        <td style="text-align: center;">0</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="cz-left-sign is-sti lh-sig-spaced">
            @include('bills.partials.stamp_overlay', ['bottom' => 22, 'width' => 98, 'align' => 'center'])
            <div class="cz-left-sign-rule">FOR M/S. {{ $vUpper }}</div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION' : 'DELIVERY CHALLAN';
            $toLabel = $docType === 'work_completion' ? 'TO:' : 'DELIVERY TO:';
        @endphp
        <div style="text-align: center; font-size: 21pt; font-weight: 700; text-transform: uppercase; color: #000000; margin-bottom: 22px;">
            {{ $dcHeading }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
            <div>
                <div style="font-size: 9.5pt; font-weight: 700; text-transform: uppercase;">{{ $toLabel }}</div>
                <div style="font-size: 9.5pt; font-weight: 400; line-height: 1.35;">
                    {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                </div>
            </div>
            <div style="font-size: 9.5pt; font-weight: 600; white-space: nowrap;">
                Date: <span style="display: inline-block; width: 135px; border-bottom: 1px solid #000000; height: 12px; vertical-align: baseline;">&nbsp;</span>
            </div>
        </div>

        <table class="orig-items-table cz-line-tbl" style="margin-bottom: 28px;">
            <thead>
                <tr>
                    <th style="width: 80%; text-align: left;">DESCRIPTION</th>
                    <th style="width: 20%; text-align: center;">QTY</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="lh-sig-spaced" style="display: flex; justify-content: space-between; margin-top: 76px; position: relative;">
            <div style="width: 42%; border-top: 1px solid #000000; padding-top: 5px; text-align: center; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 38, 'width' => 98, 'align' => 'center'])
                <div style="font-weight: 700; font-size: 9.5pt;">CONTRACTOR SIGNATURE</div>
                <div style="font-weight: 400; font-size: 9pt;">WITH RUBBER STAMP</div>
            </div>
            <div style="width: 42%; border-top: 1px solid #000000; padding-top: 5px; text-align: center;">
                <div style="font-weight: 700; font-size: 9.5pt;">RECEIVING SIGNATURE</div>
                <div style="font-weight: 400; font-size: 9pt;">WITH RUBBER STAMP</div>
            </div>
        </div>

    @else
        {{-- INVOICE (With Tax / Without Tax) OR QUOTATION --}}
        @php
            $isQuote = ($docType === 'quotation');
            $badgeText = $isQuote ? 'QUOTATION' : 'INVOICE';
            $toHeading = $isQuote ? 'QUOTATION TO:' : 'INVOICE TO:';
        @endphp
        <div style="display: table; width: 100%; table-layout: fixed; margin-bottom: 10px;">
            <div style="display: table-cell; width: 65%; vertical-align: middle; padding-right: 18px;">
                <div style="font-size: 9.5pt; font-weight: 700; text-transform: uppercase; margin-bottom: 2px;">{{ $toHeading }}</div>
                <div style="font-size: 9.5pt; font-weight: 400; line-height: 1.35;">
                    {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                </div>
            </div>
            <div style="display: table-cell; width: 35%; vertical-align: top;">
                <div style="text-align: right;">
                    <span class="cz-badge">{{ $badgeText }}</span>
                </div>
                <table class="cz-kv-clean">
                    @if(!$isQuote)
                        <tr class="is-big">
                            <td style="text-align: left;">Bill No:</td>
                            <td style="text-align: right;">{{ $bNo ?: '-' }}</td>
                        </tr>
                    @endif
                    <tr class="is-big">
                        <td style="text-align: left;">Vendor No:</td>
                        <td style="text-align: right;">{{ $vNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: left;">NTN No:</td>
                        <td style="text-align: right;">{{ $vNtn ?: '-' }}</td>
                    </tr>
                    @if($vStrn || !$vSst)
                        <tr>
                            <td style="text-align: left;">STRN No:</td>
                            <td style="text-align: right;">{{ $vStrn ?: '-' }}</td>
                        </tr>
                    @endif
                    @if($vSst)
                        <tr>
                            <td style="text-align: left;">SSTR No:</td>
                            <td style="text-align: right;">{{ $vSst }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="cz-desc-box"><strong>Work Description:</strong> {{ $subj }}</div>

        <table class="orig-items-table cz-line-tbl">
            <thead>
                <tr>
                    <th style="width: 52%; text-align: center;">DESCRIPTION</th>
                    <th style="width: 12%; text-align: center;">QTY</th>
                    <th style="width: 18%; text-align: center;">UNIT PRICE</th>
                    <th style="width: 18%; text-align: center;">AMOUNT</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $desc = is_array($item) ? ($item['description'] ?? ($item['item_name'] ?? ($item['name'] ?? ''))) : ($item->description ?? ($item->item_name ?? ($item->name ?? '')));
                        $qty = (float) (is_array($item) ? ($item['quantity'] ?? ($item['qty'] ?? 1)) : ($item->quantity ?? ($item->qty ?? 1)));
                        $unit = trim((string) (is_array($item) ? ($item['unit'] ?? '') : ($item->unit ?? '')));
                        $showUnit = $unit !== '' && strtolower($unit) !== 'nos';
                        $rate = (float) (is_array($item) ? ($item['unit_price'] ?? ($item['rate'] ?? 0)) : ($item->unit_price ?? ($item->rate ?? 0)));
                        $lineTotal = (float) (is_array($item) ? ($item['total_price'] ?? ($item['total'] ?? ($item['amount'] ?? ($qty * $rate)))) : ($item->total_price ?? ($item->total ?? ($item->amount ?? ($qty * $rate)))));
                    @endphp
                    <tr class="orig-item-row">
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cz-sum-box">
            <div class="cz-sum-inner">
                <table>
                    @if(!empty($showTaxRow))
                        <tr>
                            <td style="font-weight: 600;">Sub-Total</td>
                            <td style="text-align: center; width: 16px;">:</td>
                            <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 400;">{{ $taxRateLabel }} {{ $taxShort }}</td>
                            <td style="text-align: center; width: 16px;">:</td>
                            <td style="text-align: right; font-weight: 400;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td style="font-weight: 700;">Grand Total:</td>
                            <td></td>
                            <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                        </tr>
                    @else
                        <tr>
                            <td style="font-weight: 700; font-size: 10pt;">Grand Total:</td>
                            <td style="width: 14px;"></td>
                            <td style="text-align: right; font-weight: 700; font-size: 10pt;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                        </tr>
                    @endif
                </table>
            </div>
        </div>

        <div class="cz-left-sign lh-sig-spaced">
            @include('bills.partials.stamp_overlay', ['bottom' => 22, 'width' => 98, 'align' => 'center'])
            <div class="cz-left-sign-rule">FOR M/S. {{ $vUpper }}</div>
        </div>
    @endif
</div>
