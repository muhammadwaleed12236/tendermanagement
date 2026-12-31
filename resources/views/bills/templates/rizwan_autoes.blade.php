@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Rizwan Autoes')));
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
    $taxFull = $isSstDoc ? 'SINDH SALES TAX' : 'SALES TAX';
    $salesTaxNo = $isSstDoc ? ($vSst ?: $vStrn) : ($vStrn ?: $vSst);
    $stRegDisplay = $vSst ?: ($salesTaxNo ?: '');
    $fmtRate = CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxRate ?? 0), false);
    $taxRateLabel = $fmtRate . '%';
    $vUpper = strtoupper((string) $vName);
@endphp

<style>
    .tpl-rizwan-autoes {
        font-family: 'Calibri', 'Carlito', 'Segoe UI', Arial, sans-serif;
        color: #000000;
        font-size: 10.5pt;
        line-height: 1.35;
        -webkit-print-color-adjust: exact !important;
        print-color-adjust: exact !important;
    }
    .tpl-rizwan-autoes * { box-sizing: border-box; }

    /* Top Meta Card */
    .tpl-rizwan-autoes .ra-float-card {
        border: 1.5px solid #000000;
        border-radius: 10px;
        padding: 5px 10px 7px;
        background: #ffffff;
    }
    .tpl-rizwan-autoes .ra-float-hdr {
        background: #e5e7eb;
        border: 1px solid #000000;
        border-radius: 4px;
        padding: 2.5px 8px;
        font-weight: 700;
        font-size: 10.5pt;
        text-transform: uppercase;
        color: #000000;
        margin-bottom: 5px;
        letter-spacing: 0.01em;
    }
    .tpl-rizwan-autoes table.ra-meta-kv {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-rizwan-autoes table.ra-meta-kv td {
        border: none;
        padding: 1.5px 3px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
        line-height: 1.28;
    }
    .tpl-rizwan-autoes table.ra-meta-kv td.ra-mk {
        white-space: nowrap;
        width: 39%;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl th.ra-sr-col {
        white-space: nowrap;
        padding: 7px 5px;
    }

    /* Two-tone Divider Bar (Dark Left / Light Right) */
    .tpl-rizwan-autoes .ra-duo-rule {
        height: 4px;
        width: 100%;
        background: linear-gradient(135deg, #000000 51.2%, #6b7280 51.6%);
        border-bottom: 1px solid #000000;
        margin: 10px 0 12px;
    }

    /* Supplier & Buyer Soft Gray Panels */
    .tpl-rizwan-autoes .ra-party-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        margin-bottom: 12px;
    }
    .tpl-rizwan-autoes .ra-party-card {
        background: #f3f4f6;
        border: 1.25px solid #000000;
        border-radius: 8px;
        overflow: hidden;
        padding-bottom: 6px;
    }
    .tpl-rizwan-autoes .ra-party-hdr {
        background: #e5e7eb;
        border-left: 6px solid #111827;
        border-bottom: 1.25px solid #000000;
        padding: 4px 10px;
        font-weight: 700;
        font-size: 10.5pt;
        text-transform: uppercase;
        color: #000000;
        margin-bottom: 4px;
    }
    .tpl-rizwan-autoes table.ra-party-kv {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-rizwan-autoes table.ra-party-kv td {
        border: none;
        padding: 2.5px 10px;
        font-size: 9pt;
        color: #000000;
        vertical-align: top;
        line-height: 1.28;
    }
    .tpl-rizwan-autoes table.ra-party-kv td.ra-pk {
        width: 42%;
        white-space: nowrap;
        padding-right: 4px;
    }

    /* Full-Width Gray SALE TYPE Bar */
    .tpl-rizwan-autoes .ra-sale-bar {
        background: #e5e7eb;
        border: 1.25px solid #000000;
        border-radius: 6px;
        padding: 3.5px 12px;
        font-size: 10.5pt;
        font-weight: 700;
        text-transform: uppercase;
        color: #000000;
        width: 100%;
        margin-bottom: 10px;
    }

    /* Main Rounded Tables */
    .tpl-rizwan-autoes .ra-tbl-shell {
        border: 1.5px solid #000000;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .tpl-rizwan-autoes .ra-tbl-shell--hang {
        border-bottom-right-radius: 0;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl thead th {
        background: #e5e7eb;
        color: #000000;
        font-weight: 700;
        font-size: 10pt;
        padding: 7px 7px;
        text-align: center;
        vertical-align: middle;
        border-bottom: 1.25px solid #000000;
        border-right: 1.25px solid #000000;
        line-height: 1.2;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl thead th:last-child {
        border-right: none;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl.is-zebra tbody tr:nth-child(even) {
        background: #f3f4f6;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl tbody td {
        padding: 7px 8px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
        border-bottom: 1px solid #000000;
        border-right: 1.25px solid #000000;
        line-height: 1.32;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl tbody td:last-child {
        border-right: none;
    }
    .tpl-rizwan-autoes table.ra-grid-tbl tbody tr:last-child td {
        border-bottom: none;
        padding-bottom: 10px;
    }

    /* Unified Fixed-Layout Table With Pixel-Exact Flush Hanging Totals */
    .tpl-rizwan-autoes table.ra-unified-tbl {
        width: 100%;
        table-layout: fixed;
        border-collapse: separate;
        border-spacing: 0;
        background: transparent;
        margin-bottom: 24px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl thead th {
        background: #e5e7eb;
        color: #000000;
        font-weight: 700;
        font-size: 9pt;
        padding: 7px 3px;
        text-align: center;
        vertical-align: middle;
        border-top: 1.5px solid #000000;
        border-bottom: 1.25px solid #000000;
        border-right: 1.25px solid #000000;
        line-height: 1.2;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl thead th:first-child {
        border-left: 1.5px solid #000000;
        border-top-left-radius: 8px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl thead th:last-child {
        border-right: 1.5px solid #000000;
        border-top-right-radius: 8px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody td {
        padding: 7px 8px;
        font-size: 9.5pt;
        color: #000000;
        vertical-align: middle;
        background: #ffffff;
        border-bottom: 1px solid #000000;
        border-right: 1.25px solid #000000;
        line-height: 1.32;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl thead th:nth-child(3),
    .tpl-rizwan-autoes table.ra-unified-tbl tbody td:nth-child(3) {
        border-right: none;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl thead th:nth-child(4),
    .tpl-rizwan-autoes table.ra-unified-tbl tbody td:nth-child(4) {
        border-left: 1.5px solid #000000;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl.is-zebra tbody tr:nth-child(even) td {
        background: #f3f4f6;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody td:first-child {
        border-left: 1.5px solid #000000;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody td:last-child {
        border-right: 1.5px solid #000000;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody tr:last-child td {
        border-bottom: 1.5px solid #000000;
        padding-bottom: 10px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody tr:last-child td:first-child {
        border-bottom-left-radius: 8px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tbody tr:last-child td:last-child {
        border-bottom-right-radius: 0;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl td.ra-hang-spacer {
        border: none !important;
        background: transparent !important;
        padding: 0;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl td.ra-hang-lbl {
        border-left: 1.5px solid #000000;
        border-right: 1.25px solid #000000;
        border-bottom: 1.25px solid #000000;
        padding: 5px 6px;
        font-size: 9.2pt;
        color: #000000;
        text-align: right;
        vertical-align: middle;
        white-space: nowrap;
        background: #ffffff;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl td.ra-hang-val {
        border-right: 1.5px solid #000000;
        border-bottom: 1.25px solid #000000;
        padding: 5px 8px;
        font-size: 9.5pt;
        font-weight: 700;
        color: #000000;
        text-align: right;
        vertical-align: middle;
        background: #ffffff;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl tr.ra-total-row td.ra-hang-lbl,
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl tr.ra-total-row td.ra-hang-val {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 9.5pt;
        border-bottom: 1.5px solid #000000;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl tr:last-child td.ra-hang-lbl {
        border-bottom-left-radius: 8px;
    }
    .tpl-rizwan-autoes table.ra-unified-tbl tfoot.ra-hang-tbl tr:last-child td.ra-hang-val {
        border-bottom-right-radius: 8px;
    }

    /* Flush Hanging Summary Table (Fallback Legacy Classes) */
    .tpl-rizwan-autoes .ra-hang-wrap {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 24px;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl {
        width: 36%;
        border-collapse: separate;
        border-spacing: 0;
        margin-top: 0;
        background: #ffffff;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl td {
        border-right: 1.5px solid #000000;
        border-bottom: 1.25px solid #000000;
        padding: 5px 8px;
        font-size: 10pt;
        color: #000000;
        vertical-align: middle;
        background: #ffffff;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl tr:first-child td {
        border-top: none;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl td:first-child {
        border-left: 1.5px solid #000000;
        width: 61%;
        text-align: right;
        padding-right: 10px;
        white-space: nowrap;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl td:last-child {
        width: 39%;
        text-align: right;
        font-weight: 700;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl tr.ra-total-row td {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 11pt;
        border-bottom: 1.5px solid #000000;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl tr:last-child td:first-child {
        border-bottom-left-radius: 8px;
    }
    .tpl-rizwan-autoes table.ra-hang-tbl tr:last-child td:last-child {
        border-bottom-right-radius: 8px;
    }

    /* Right-Aligned Signature Block (Bill / STI) */
    .tpl-rizwan-autoes .ra-sign-right {
        display: flex;
        justify-content: flex-end;
        margin-top: 32px;
        position: relative;
    }
    .tpl-rizwan-autoes .ra-sign-right-inner {
        text-align: right;
        position: relative;
        min-width: 280px;
        font-size: 10pt;
        color: #000000;
    }
</style>

<div class="tpl-rizwan-autoes">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $itemList = collect($items)->values();
            $itemCount = max(1, $itemList->count());
            $stiUnitMerged = CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false);
        @endphp

        <div style="text-align: right; margin-bottom: 6px;">
            <div style="font-size: 21pt; font-weight: 700; text-transform: uppercase; color: #000000; line-height: 1.1;">
                {{ $stiHeading }}
            </div>
            <div style="display: flex; justify-content: flex-end; align-items: baseline; gap: 18px; margin-top: 5px; font-size: 10.5pt;">
                <div>
                    <span style="font-weight: 700;">S. No.:</span>
                    <span style="margin-left: 6px;">{{ $bNo ?: '-' }}</span>
                </div>
                <div>
                    <span style="font-weight: 700;">Date:</span>
                    <span style="display: inline-block; width: 132px; border-bottom: 1.25px solid #000000; margin-left: 6px; height: 12px;">&nbsp;</span>
                </div>
            </div>
        </div>

        <div class="ra-duo-rule"></div>

        <div class="ra-party-grid">
            <div class="ra-party-card">
                <div class="ra-party-hdr">SUPPLIER / ISSUER</div>
                <table class="ra-party-kv">
                    <tr>
                        <td class="ra-pk">Company Name:</td>
                        <td style="font-weight: 700;">{{ $vUpper }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Address:</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Phone:</td>
                        <td>{{ $vPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">ST Registration No.</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="ra-party-card">
                <div class="ra-party-hdr">BILL TO / BUYER</div>
                <table class="ra-party-kv">
                    <tr>
                        <td class="ra-pk">Buyer of Buyers:</td>
                        <td style="font-weight: 700;">{{ $cName ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Address:</td>
                        <td>{{ $cAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Phone:</td>
                        <td>{{ $cPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">ST Registration No.</td>
                        <td>{{ $cStrn ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="ra-sale-bar">SALE TYPE: {{ strtoupper($subj) }}</div>

        <div class="ra-tbl-shell" style="margin-bottom: 24px;">
            <table class="orig-items-table ra-grid-tbl">
                <thead>
                    <tr>
                        <th style="width: 7%;">QTY</th>
                        <th style="width: 31%;">PARTICULAR OF GOODS</th>
                        <th style="width: 11%;">UNIT<br>PRICE</th>
                        <th style="width: 13.5%; font-size: 8.5pt;">VALUE<br>EXCLUDING<br>{{ $taxFull }}</th>
                        <th style="width: 11%; font-size: 8.5pt;">RATE OF<br>{{ $taxFull }}<br>({{ $taxRateLabel }})</th>
                        <th style="width: 13%; font-size: 8.5pt;">TOTAL<br>{{ $taxFull }}<br>PAYABLE</th>
                        <th style="width: 13.5%; font-size: 8.5pt;">VALUE<br>INCLUDING<br>{{ $taxFull }}</th>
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
                            <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                            <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                            @if($idx === 0)
                                <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 10.5pt; border-bottom: none;">{{ $stiUnitMerged }}</td>
                                <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 10.5pt; border-bottom: none;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                                <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 10.5pt; border-bottom: none;">{{ $taxRateLabel }}</td>
                                <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 10.5pt; border-bottom: none;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                                <td rowspan="{{ $itemCount }}" style="text-align: center; font-weight: 700; font-size: 10.5pt; border-bottom: none;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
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
        </div>

        <div class="ra-sign-right lh-sig-spaced" style="margin-top: 64px;">
            <div class="ra-sign-right-inner">
                @include('bills.partials.stamp_overlay', ['bottom' => 24, 'width' => 86, 'align' => 'right'])
                <div>
                    <span>Authorized Signature:</span>
                    <span style="display: inline-block; width: 150px; border-bottom: 1.25px solid #000000; margin-left: 6px; vertical-align: baseline;">&nbsp;</span>
                </div>
                <div style="font-weight: 700; font-size: 10.5pt; margin-top: 3px;">For {{ $vUpper }}</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $isWc = ($docType === 'work_completion');
            $dcHeading = $isWc ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp

        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 16px;">
            <div style="flex: 1; text-align: center;">
                <span style="display: inline-block; font-size: {{ $isWc ? '18pt' : '20pt' }}; font-weight: 700; text-transform: uppercase; color: #000000; border-bottom: 2px solid #000000; padding-bottom: 2px; line-height: 1.15;">
                    {{ $dcHeading }}
                </span>
            </div>
            <div class="ra-float-card" style="width: 35%; padding: 7px 11px;">
                <table class="ra-meta-kv">
                    <tr>
                        <td class="ra-mk" style="font-weight: 600;">Date:</td>
                        <td><span style="display: block; border-bottom: 1px solid #000000; height: 12px;">&nbsp;</span></td>
                    </tr>
                    <tr>
                        <td class="ra-mk" style="font-weight: 600;">NTN #:</td>
                        <td>{{ $vNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk" style="font-weight: 600;">Sale Tax #:</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk" style="font-weight: 600;">ST Reg. No.:</td>
                        <td>{{ $stRegDisplay ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="margin-bottom: 12px; font-size: 10.5pt; line-height: 1.32;">
            <div>To,</div>
            <div style="font-weight: 700;">{{ $cName ?: '-' }}@if($cAddr),@endif</div>
            @if($cAddr)
                <div style="font-weight: 700;">{{ $cAddr }}</div>
            @endif
        </div>

        <div style="border-top: 1.5px solid #000000; margin: 0 0 24px;"></div>

        <div class="ra-tbl-shell" style="margin-bottom: 30px;">
            <table class="orig-items-table ra-grid-tbl is-zebra">
                <thead>
                    <tr>
                        <th style="width: 10%;">S. #.</th>
                        <th style="width: 72%;">PARTICULARS OF ITEMS</th>
                        <th style="width: 18%;">QUANTITY</th>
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
        </div>

        <div class="lh-sig-spaced" style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 64px; position: relative;">
            <div style="width: 35%; border-top: 1.25px solid #000000; padding-top: 4px; text-align: left; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 38, 'width' => 86, 'align' => 'center'])
                <div style="font-size: 9.5pt;">Authorized Signature</div>
                <div style="font-weight: 700; font-size: 10pt;">For {{ $vUpper }}</div>
            </div>
            <div style="width: 35%; border-top: 1.25px solid #000000; padding-top: 4px; text-align: right;">
                <div style="font-size: 9.5pt;">RECEIVING SIGNATURE</div>
                <div style="font-weight: 700; font-size: 10pt;">{{ $cName ?: '-' }}</div>
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 16px;">
            <div style="flex: 1; text-align: center;">
                <span style="display: inline-block; font-size: 20pt; font-weight: 700; text-transform: uppercase; color: #000000; border-bottom: 2px solid #000000; padding-bottom: 2px; line-height: 1.15;">
                    QUOTATION / ESTIMATE
                </span>
            </div>
            <div class="ra-float-card" style="width: 37%;">
                <div class="ra-float-hdr">QUOTATION DETAILS</div>
                <table class="ra-meta-kv">
                    <tr>
                        <td class="ra-mk">NTN #:</td>
                        <td>{{ $vNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk">Sale Tax #:</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk">ST Reg. No.:</td>
                        <td>{{ $stRegDisplay ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="margin-bottom: 10px; font-size: 10.5pt; line-height: 1.32;">
            <div>To,</div>
            <div style="padding-left: 26px; font-weight: 700;">
                {{ $cName ?: '-' }}@if($cAddr),<br>{{ $cAddr }}@endif
            </div>
        </div>

        <div style="border-top: 1.5px solid #000000; margin: 0 0 12px;"></div>

        <div style="text-align: center; font-weight: 700; font-size: 11.5pt; text-transform: uppercase; color: #000000; margin-bottom: 10px;">
            SUBJECT: {{ strtoupper($subj) }}
        </div>

        <table class="orig-items-table ra-grid-tbl is-zebra ra-unified-tbl">
            <colgroup>
                <col style="width: 7%;">
                <col style="width: 39%;">
                <col style="width: 14%;">
                <col style="width: 23%;">
                <col style="width: 17%;">
            </colgroup>
            <thead>
                <tr>
                    <th class="ra-sr-col">S. #.</th>
                    <th>PARTICULARS</th>
                    <th>QUANTITY</th>
                    <th>RATE<br>(Rs.)</th>
                    <th>AMOUNT<br>(Rs.)</th>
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
            <tfoot class="ra-hang-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td colspan="3" class="ra-hang-spacer"></td>
                        <td class="ra-hang-lbl">Sub Total (Amount):</td>
                        <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="ra-hang-spacer"></td>
                        <td class="ra-hang-lbl">{{ $taxRateLabel }} {{ $taxShort }}:</td>
                        <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                @endif
                <tr class="ra-total-row">
                    <td colspan="3" class="ra-hang-spacer"></td>
                    <td class="ra-hang-lbl">TOTAL AMOUNT:</td>
                    <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="lh-sig-spaced" style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 48px; position: relative;">
            <div style="width: 37%; border-top: 1.25px solid #000000; padding-top: 4px; text-align: left; position: relative;">
                @include('bills.partials.stamp_overlay', ['bottom' => 38, 'width' => 86, 'align' => 'center'])
                <div style="font-size: 9.5pt;">Authorized Signature</div>
                <div style="font-weight: 700; font-size: 10pt;">For {{ $vUpper }}</div>
            </div>
            <div style="width: 37%; border-top: 1.25px solid #000000; padding-top: 4px; text-align: center;">
                <div style="font-weight: 700; font-size: 9.5pt;">Approved By / Client Signature</div>
                <div style="font-size: 9.5pt;">{{ $cName }}@if($cAddr), {{ $cAddr }}@endif</div>
            </div>
        </div>

    @else
        {{-- BILL / CASH MEMO (With Tax / Without Tax) --}}
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; gap: 16px;">
            <div style="flex: 1; text-align: center;">
                <div>
                    <span style="display: inline-block; font-size: 21pt; font-weight: 700; text-transform: uppercase; color: #000000; border-bottom: 2px solid #000000; padding-bottom: 1px; line-height: 1.12;">
                        BILL / CASH MEMO
                    </span>
                </div>
                <div style="font-size: 11.5pt; font-weight: 600; text-transform: uppercase; margin-top: 3px; color: #000000;">
                    {{ strtoupper($subj) }}
                </div>
            </div>
            <div class="ra-float-card" style="width: 41.5%;">
                <div class="ra-float-hdr">BILL DETAILS</div>
                <table class="ra-meta-kv">
                    <tr>
                        <td class="ra-mk">Bill No.:</td>
                        <td style="white-space: nowrap;">{{ $bNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk">NTN #:</td>
                        <td>{{ $vNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk">Sale Tax #:</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-mk">Vendor #:</td>
                        <td>{{ $vNo ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="ra-duo-rule"></div>

        <div class="ra-party-grid">
            <div class="ra-party-card">
                <div class="ra-party-hdr">SUPPLIER / ISSUER</div>
                <table class="ra-party-kv">
                    <tr>
                        <td class="ra-pk">Company Name:</td>
                        <td style="font-weight: 700;">{{ $vUpper }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Address:</td>
                        <td>{{ $vAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Phone:</td>
                        <td>{{ $vPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">ST Registration No.</td>
                        <td>{{ $salesTaxNo ?: '-' }}</td>
                    </tr>
                </table>
            </div>

            <div class="ra-party-card">
                <div class="ra-party-hdr">BILL TO / BUYER</div>
                <table class="ra-party-kv">
                    <tr>
                        <td class="ra-pk">Buyer of Buyers:</td>
                        <td style="font-weight: 700;">{{ $cName ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Address:</td>
                        <td>{{ $cAddr ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">Phone:</td>
                        <td>{{ $cPhone ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="ra-pk">ST Registration No.</td>
                        <td>{{ $cStrn ?: '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="ra-sale-bar">SALE TYPE: {{ strtoupper($subj) }}</div>

        <table class="orig-items-table ra-grid-tbl is-zebra ra-unified-tbl">
            <colgroup>
                <col style="width: 7%;">
                <col style="width: 39%;">
                <col style="width: 14%;">
                <col style="width: 23%;">
                <col style="width: 17%;">
            </colgroup>
            <thead>
                <tr>
                    <th class="ra-sr-col">S. #.</th>
                    <th>PARTICULARS OF ITEMS</th>
                    <th>QUANTITY</th>
                    <th>RATE</th>
                    <th>AMOUNT</th>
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
            <tfoot class="ra-hang-tbl">
                @if(!empty($showTaxRow))
                    <tr>
                        <td colspan="3" class="ra-hang-spacer"></td>
                        <td class="ra-hang-lbl" style="font-weight: 700;">Total:</td>
                        <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="ra-hang-spacer"></td>
                        <td class="ra-hang-lbl" style="font-weight: 700;">{{ $taxShort }} {{ $taxRateLabel }}:</td>
                        <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                    </tr>
                @endif
                <tr class="ra-total-row">
                    <td colspan="3" class="ra-hang-spacer"></td>
                    <td class="ra-hang-lbl">TOTAL AMOUNT:</td>
                    <td class="ra-hang-val">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</td>
                </tr>
            </tfoot>
        </table>

        <div class="ra-sign-right lh-sig-spaced" style="margin-top: 34px;">
            <div class="ra-sign-right-inner">
                @include('bills.partials.stamp_overlay', ['bottom' => 24, 'width' => 86, 'align' => 'right'])
                <div>
                    <span>Authorized Signature:</span>
                    <span style="display: inline-block; width: 150px; border-bottom: 1.25px solid #000000; margin-left: 6px; vertical-align: baseline;">&nbsp;</span>
                </div>
                <div style="font-weight: 700; font-size: 10.5pt; margin-top: 3px;">For {{ $vUpper }}</div>
            </div>
        </div>
    @endif
</div>
