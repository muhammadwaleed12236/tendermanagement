@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'Office Building'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Al Noor Enterprises')));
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
    .tpl-al-noor {
        font-family: 'Calibri', 'Carlito', 'Segoe UI', Arial, sans-serif;
        color: #000000;
        font-size: 11pt;
        line-height: 1.36;
    }
    .tpl-al-noor * { box-sizing: border-box; }

    /* Top Right Document Title (Solid Black Bold) */
    .tpl-al-noor .an-top-heading {
        text-align: right;
        font-size: 21pt;
        font-weight: 700;
        color: #000000;
        letter-spacing: 0.01em;
        margin: 0 0 10px;
        text-transform: uppercase;
        line-height: 1.15;
    }

    /* Header Grid */
    .tpl-al-noor .an-meta-grid {
        display: table;
        width: 100%;
        table-layout: fixed;
        margin-bottom: 12px;
    }
    .tpl-al-noor .an-meta-left {
        display: table-cell;
        width: 60%;
        vertical-align: top;
        padding-right: 18px;
    }
    .tpl-al-noor .an-meta-right {
        display: table-cell;
        width: 40%;
        vertical-align: top;
    }
    .tpl-al-noor .an-to-lbl {
        font-size: 11pt;
        font-weight: 700;
        color: #000000;
        margin-bottom: 2px;
    }
    .tpl-al-noor .an-to-body {
        padding-left: 36px;
        font-size: 11pt;
        font-weight: 400;
        color: #000000;
        line-height: 1.35;
    }

    /* Top-Right Gray-Labeled Meta Table */
    .tpl-al-noor table.an-meta-tbl {
        width: 100%;
        border-collapse: collapse;
        border: 1.25px solid #111827;
    }
    .tpl-al-noor table.an-meta-tbl td {
        border: 1px solid #111827;
        padding: 3px 8px;
        font-size: 11pt;
        vertical-align: middle;
        color: #000000;
    }
    .tpl-al-noor table.an-meta-tbl td.an-meta-lbl {
        width: 47%;
        background: #e5e7eb;
        font-weight: 700;
        text-align: right;
    }
    .tpl-al-noor table.an-meta-tbl td.an-meta-val {
        width: 53%;
        background: #ffffff;
        text-align: center;
    }

    /* Subject Row (Italic Bold Label + Italic Bold Underlined Value) */
    .tpl-al-noor .an-subject {
        font-size: 11.5pt;
        font-weight: 700;
        font-style: italic;
        margin: 8px 0 12px;
        color: #000000;
    }
    .tpl-al-noor .an-subject-val {
        text-decoration: underline;
        margin-left: 8px;
    }

    /* Main Table (#E5E7EB Header + Iconic #0066CC Blue Bottom Header Line) */
    .tpl-al-noor table.an-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
    }
    .tpl-al-noor table.an-table th,
    .tpl-al-noor table.an-table td {
        border: 1px solid #111827;
        padding: 6px 8px;
        vertical-align: middle;
        color: #000000;
    }
    .tpl-al-noor table.an-table thead th {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 11pt;
        text-align: center;
        border-bottom: 2px solid #0066cc;
    }
    .tpl-al-noor table.an-table tbody td {
        background: #ffffff;
        font-size: 11pt;
        font-weight: 400;
        line-height: 1.32;
    }

    /* Right-Aligned Summary Table (Under Rate + Amount cols) */
    .tpl-al-noor .an-totals-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 8px;
        margin-bottom: 24px;
    }
    .tpl-al-noor table.an-totals-table {
        width: 35%;
        min-width: 245px;
        border-collapse: collapse;
    }
    .tpl-al-noor table.an-totals-table td {
        padding: 4px 10px;
        font-size: 11.5pt;
        color: #000000;
        white-space: nowrap;
    }
    .tpl-al-noor table.an-totals-table tr.an-grand-row td {
        font-weight: 700;
        font-size: 12.5pt;
        border-top: 1px solid #000000;
        border-bottom: 3px double #000000;
        padding-top: 5px;
        padding-bottom: 5px;
    }
    .tpl-al-noor table.an-totals-table tr.an-grand-row--shaded td {
        background: #e5e7eb;
    }

    /* Dotted Signature Block */
    .tpl-al-noor .an-sig-wrap {
        margin-top: 46px;
        display: flex;
        justify-content: flex-end;
        position: relative;
    }
    .tpl-al-noor .an-sig-wrap--invoice {
        margin-top: 56px;
    }
    body.show-stamp-mode .tpl-al-noor .an-sig-wrap,
    .show-stamp-mode .tpl-al-noor .an-sig-wrap {
        margin-top: 118px !important;
    }
    .tpl-al-noor .an-dual-sig-wrap {
        margin-top: 64px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        position: relative;
    }
    body.show-stamp-mode .tpl-al-noor .an-dual-sig-wrap,
    .show-stamp-mode .tpl-al-noor .an-dual-sig-wrap {
        margin-top: 118px !important;
    }
    .tpl-al-noor .an-sig-box {
        width: 235px;
        text-align: center;
        border-top: 1.5px dotted #111111;
        padding-top: 4px;
        font-weight: 400;
        font-size: 10.5pt;
        color: #000000;
        position: relative;
        line-height: 1.3;
    }

    /* STI / SST Top Split & Party Tables */
    .tpl-al-noor table.an-sti-meta-tbl {
        width: 100%;
        border-collapse: collapse;
        border: 1.25px solid #111827;
    }
    .tpl-al-noor table.an-sti-meta-tbl td {
        border: 1px solid #111827;
        padding: 4px 6px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
    }
    .tpl-al-noor .an-sti-party-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 8px 0 8px;
        align-items: stretch;
    }
    .tpl-al-noor .an-sti-party-box {
        display: flex;
        flex-direction: column;
    }
    .tpl-al-noor .an-sti-party-head {
        background: #d9d9d9;
        color: #000000;
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        padding: 4px 8px;
        border: 1.25px solid #111827;
        border-bottom: none;
    }
    .tpl-al-noor table.an-sti-party-tbl {
        width: 100%;
        border-collapse: collapse;
        border: 1.25px solid #111827;
        flex: 1;
    }
    .tpl-al-noor table.an-sti-party-tbl td {
        border: 1px solid #111827;
        padding: 4px 7px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
        background: #ffffff;
    }
    .tpl-al-noor table.an-sti-party-tbl td.an-p-lbl {
        font-weight: 700;
        white-space: nowrap;
        width: 28%;
    }

    /* STI 7-Column Table (Gray Grid + Borderless Totals Footer Except Cols 4,6,7) */
    .tpl-al-noor table.an-sti-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 10px;
    }
    .tpl-al-noor table.an-sti-table th,
    .tpl-al-noor table.an-sti-table td {
        padding: 6px 5px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
    }
    .tpl-al-noor table.an-sti-table thead th {
        background: #d9d9d9;
        font-weight: 700;
        text-align: center;
        border-top: 1.25px solid #111827;
        border-bottom: 1.25px solid #111827;
        border-right: 1px solid #111827;
        line-height: 1.2;
    }
    .tpl-al-noor table.an-sti-table thead th:first-child {
        border-left: 1.25px solid #111827;
    }
    .tpl-al-noor table.an-sti-table tbody tr.an-sti-item-row td {
        background: #ffffff;
        border-bottom: 1px solid #111827;
        border-right: 1px solid #111827;
        line-height: 1.3;
    }
    .tpl-al-noor table.an-sti-table tbody tr.an-sti-item-row td:first-child {
        border-left: 1.25px solid #111827;
    }
    .tpl-al-noor table.an-sti-table tfoot tr.an-sti-total-row td {
        padding: 5px 6px;
        font-weight: 700;
        font-size: 9.5pt;
    }
</style>

<div class="tpl-al-noor">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $taxWord = $docType === 'sindh_sales_tax_invoice' ? 'Sindh Sales Tax' : 'Sales Tax';
            $rateHead = $docType === 'sindh_sales_tax_invoice' ? 'SST' : 'GST';
            $itemList = collect($items)->values();
            $itemCount = max(1, $itemList->count());
            $firstRate = $itemList->isNotEmpty()
                ? (float) (is_array($itemList[0]) ? ($itemList[0]['unit_price'] ?? ($itemList[0]['rate'] ?? 0)) : ($itemList[0]->unit_price ?? ($itemList[0]->rate ?? 0)))
                : 0.0;
            $unitPriceMergedVal = $itemCount === 1
                ? CompanyTemplateResolver::fmtAmount($firstRate, false)
                : CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false);
        @endphp

        <div class="an-top-heading" style="font-size: 16.5pt; margin-bottom: 8px;">{{ $stiHeading }}</div>

        <div class="an-meta-grid" style="margin-bottom: 8px;">
            <div class="an-meta-left" style="width: 50%; padding-right: 12px;">
                <div style="font-size: 16pt; font-weight: 700; color: #000000; line-height: 1.2;">M/s. {{ $vUpper }}</div>
                <div style="font-size: 9.5pt; margin-top: 4px;">{{ $vAddr ?: '-' }}</div>
                <div style="font-size: 9.5pt; margin-top: 2px;">Tel: {{ $vPhone ?: '-' }} | NTN #: {{ $vNtn ?: '-' }}</div>
            </div>
            <div class="an-meta-right" style="width: 50%;">
                <table class="an-sti-meta-tbl">
                    <tr>
                        <td style="width: 24%; background: #e5e7eb; font-weight: 700; text-align: right;">Serial No:</td>
                        <td colspan="3" style="text-align: center; font-weight: 700; font-size: 10.5pt; background: #ffffff;">{{ $bNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td style="width: 24%; background: #e5e7eb; font-weight: 700; text-align: right;">Invoice Date:</td>
                        <td style="width: 24%; background: #ffffff;">&nbsp;</td>
                        <td style="width: 28%; background: #e5e7eb; font-weight: 700; text-align: right; white-space: nowrap;">Time of Supply:</td>
                        <td style="width: 24%; background: #ffffff;">&nbsp;</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="an-sti-party-grid">
            <div class="an-sti-party-box">
                <div class="an-sti-party-head">SUPPLIER'S DETAILS</div>
                <table class="an-sti-party-tbl">
                    <tr>
                        <td class="an-p-lbl">Name:</td>
                        <td>M/s. {{ $vName }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">Address:</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">Tel #:</td>
                        <td>{{ $vPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">SSTR #:</td>
                        <td>{{ $salesTaxNo ?: ($vNtn ?: '-') }}</td>
                    </tr>
                </table>
            </div>

            <div class="an-sti-party-box">
                <div class="an-sti-party-head">BUYER'S DETAILS</div>
                <table class="an-sti-party-tbl">
                    <tr>
                        <td class="an-p-lbl">Buyer Name:</td>
                        <td>{{ $cName }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">Address:</td>
                        <td>{{ $cAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">Telephone #:</td>
                        <td style="text-align: center;">{{ $cPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="an-p-lbl">ST Reg #:</td>
                        <td style="text-align: center;">{{ $cStrn ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="display: flex; align-items: baseline; font-size: 9.5pt; margin: 6px 0 8px;">
            <div style="width: 50%; font-weight: 700;">Term of Sale:</div>
            <div style="width: 50%; font-weight: 700; text-decoration: underline;">{{ $subj }}</div>
        </div>

        <table class="orig-items-table an-sti-table">
            <thead>
                <tr>
                    <th style="width: 7%;">QTY</th>
                    <th style="width: 34%;">Description of Goods</th>
                    <th style="width: 10%;">Unit<br>Price<br>(Rs.)</th>
                    <th style="width: 14%;">Value Excluding<br>{{ $taxWord }}</th>
                    <th style="width: 8%;">Rate of<br>{{ $rateHead }}</th>
                    <th style="width: 14%;">Total {{ $taxWord }}<br>Payable</th>
                    <th style="width: 13%;">Value<br>Including<br>{{ $taxWord }}</th>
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
                    <tr class="orig-item-row an-sti-item-row">
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        @if($idx === 0)
                            <td rowspan="{{ $itemCount }}" style="text-align: right; vertical-align: middle;">
                                {{ $unitPriceMergedVal }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: right; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: center; vertical-align: middle;">
                                {{ $taxRateLabel }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: right; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}
                            </td>
                            <td rowspan="{{ $itemCount }}" style="text-align: right; vertical-align: middle;">
                                {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr class="an-sti-item-row">
                        <td style="text-align: center;">-</td>
                        <td style="text-align: left;">No items found.</td>
                        <td style="text-align: right;">0</td>
                        <td style="text-align: right;">0</td>
                        <td style="text-align: center;">{{ $taxRateLabel }}</td>
                        <td style="text-align: right;">0</td>
                        <td style="text-align: right;">0</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="an-sti-total-row">
                    <td colspan="3" style="text-align: right; border: none; background: transparent;">TOTAL:</td>
                    <td style="text-align: right; border: 1.25px solid #111827; background: #ffffff;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    <td style="border: none; background: transparent;">&nbsp;</td>
                    <td style="text-align: right; border: 1.25px solid #111827; border-right: none; background: #ffffff;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    <td style="text-align: right; border: 1.25px solid #111827; background: #e5e7eb;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="orig-sig-block an-sig-wrap an-sig-wrap--invoice lh-sig-spaced">
            <div class="an-sig-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 18, 'width' => 122, 'align' => 'center'])
                For {{ $vName }}
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp
        <div class="an-top-heading">{{ $dcHeading }}</div>

        <div class="an-meta-grid">
            <div class="an-meta-left">
                <div class="an-to-lbl">To:</div>
                <div class="an-to-body">
                    {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                </div>
            </div>
            <div class="an-meta-right">
                <table class="an-meta-tbl">
                    <tr>
                        <td class="an-meta-lbl">Dated:</td>
                        <td class="an-meta-val">&nbsp;</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="an-subject">
            <span>Subject:</span><span class="an-subject-val">{{ $subj }}</span>
        </div>

        <table class="orig-items-table an-table">
            <thead>
                <tr>
                    <th style="width: 8%;">S.#</th>
                    <th style="width: 77%;">Description of Work</th>
                    <th style="width: 15%;">Qty</th>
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
                        <td style="text-align: center;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-sig-block an-dual-sig-wrap lh-sig-spaced">
            <div class="an-sig-box" style="width: 220px;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'width' => 126, 'align' => 'center'])
                M/s. {{ $vName }}
            </div>
            <div class="an-sig-box" style="width: 240px;">
                Authorized Representative<br>({{ $cName }})
            </div>
        </div>

    @else
        {{-- Bill / Cash Memo (With Tax / Without Tax) OR Quotation / Estimate --}}
        @php
            $isQuote = ($docType === 'quotation');
            $heading = $isQuote ? 'QUOTATION / ESTIMATE' : 'BILL / CASH MEMO';
        @endphp
        <div class="an-top-heading">{{ $heading }}</div>

        <div class="an-meta-grid">
            <div class="an-meta-left">
                <div class="an-to-lbl">To:</div>
                <div class="an-to-body">
                    {{ $cName }}@if($cAddr),<br>{{ $cAddr }}@endif
                </div>
            </div>
            <div class="an-meta-right">
                @if(!$isQuote)
                    <table class="an-meta-tbl">
                        <tr>
                            <td class="an-meta-lbl">Invoice No:</td>
                            <td class="an-meta-val" style="font-weight: 700;">{{ $bNo ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="an-meta-lbl">Vendor No:</td>
                            <td class="an-meta-val">{{ $vNo ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="an-meta-lbl">NTN No:</td>
                            <td class="an-meta-val">{{ $vNtn ?: '-' }}</td>
                        </tr>
                    </table>
                @endif
            </div>
        </div>

        <div class="an-subject">
            <span>Subject:</span><span class="an-subject-val">{{ $subj }}</span>
        </div>

        <table class="orig-items-table an-table">
            <thead>
                <tr>
                    <th style="width: 6.5%;">S.#</th>
                    <th style="width: 57.5%;">Description</th>
                    <th style="width: 9%;">Qty</th>
                    <th style="width: 13%;">Rate (Rs.)</th>
                    <th style="width: 14%;">Amount (Rs.)</th>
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
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="an-totals-wrap">
            <table class="an-totals-table">
                @if(!empty($showTaxRow))
                    <tr>
                        <td style="width: 52%; text-align: right; font-weight: 700;">Sub Total:</td>
                        <td style="width: 48%; text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td style="width: 52%; text-align: right; font-weight: 400;">Tax / {{ $taxShort }} ({{ $taxRateLabel }}):</td>
                        <td style="width: 48%; text-align: right; font-weight: 400;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                    <tr class="an-grand-row an-grand-row--shaded">
                        <td style="width: 52%; text-align: right;">Grand Total:</td>
                        <td style="width: 48%; text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @else
                    <tr class="an-grand-row">
                        <td style="width: 52%; text-align: right;">Grand Total:</td>
                        <td style="width: 48%; text-align: right;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                    </tr>
                @endif
            </table>
        </div>

        <div class="orig-sig-block an-sig-wrap lh-sig-spaced">
            <div class="an-sig-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'width' => 120, 'align' => 'center'])
                For {{ $vName }}
            </div>
        </div>
    @endif
</div>
