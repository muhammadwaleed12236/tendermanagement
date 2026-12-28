@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Al Madina Enterprises')));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->contact_number ?? ($company->phone ?? ($chosenCompany->contact_number ?? '')));
    $vEmail = $vendorEmail ?? ($company->email ?? ($chosenCompany->email ?? ''));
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
    $wordsTotal = CompanyTemplateResolver::amountToWords((float) ($effectiveGrandTotal ?? 0));
@endphp

<style>
    .tpl-al-madina {
        font-family: 'Myriad Pro', 'Open Sans', 'Segoe UI', Arial, sans-serif;
        color: #000000;
        font-size: 10.5pt;
        line-height: 1.38;
    }
    .tpl-al-madina * { box-sizing: border-box; }

    /* Top Header Split (No full-width bottom border!) */
    .tpl-al-madina .am-top-grid {
        display: table;
        width: 100%;
        table-layout: fixed;
        border: none;
        padding-bottom: 0;
        margin-bottom: 12px;
    }
    .tpl-al-madina .am-top-left {
        display: table-cell;
        width: 61%;
        vertical-align: top;
        padding-right: 16px;
    }
    .tpl-al-madina .am-top-right {
        display: table-cell;
        width: 39%;
        vertical-align: top;
        border-left: 2px solid #000000;
        padding-left: 16px;
    }
    .tpl-al-madina .am-client-name {
        font-size: 13.5pt;
        font-weight: 700;
        color: #000000;
        line-height: 1.24;
        margin-bottom: 3px;
    }
    .tpl-al-madina .am-client-addr {
        font-size: 10.5pt;
        font-weight: 400;
        color: #111111;
        line-height: 1.35;
    }
    .tpl-al-madina .am-meta-big {
        font-size: 13.5pt;
        font-weight: 700;
        line-height: 1.28;
        color: #000000;
    }
    .tpl-al-madina .am-meta-sub {
        font-size: 10.5pt;
        font-weight: 400;
        line-height: 1.35;
        color: #000000;
    }
    .tpl-al-madina .am-meta-quote {
        font-size: 11pt;
        font-weight: 700;
        line-height: 1.38;
        color: #000000;
    }
    .tpl-al-madina .am-dated-line {
        display: inline-block;
        width: 145px;
        border-bottom: 1.5px solid #000000;
        height: 14px;
        vertical-align: baseline;
    }

    /* Rounded Document Pill Row */
    .tpl-al-madina .am-pill-row {
        display: table;
        width: 100%;
        margin: 10px 0 12px;
    }
    .tpl-al-madina .am-pill-line {
        display: table-cell;
        vertical-align: middle;
        width: auto;
    }
    .tpl-al-madina .am-pill-line-bar {
        border-top: 2px solid #000000;
        height: 0;
    }
    .tpl-al-madina .am-pill-center {
        display: table-cell;
        vertical-align: middle;
        width: 1%;
        white-space: nowrap;
        padding: 0 10px;
        text-align: center;
    }
    .tpl-al-madina .am-pill-box {
        display: inline-block;
        border: 2px solid #000000;
        border-radius: 18px;
        padding: 3px 30px;
        font-size: 18pt;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        background: #ffffff;
        color: #000000;
        line-height: 1.18;
    }
    .tpl-al-madina .am-pill-box--gray {
        background: #e5e7eb;
        border-width: 1.5px;
        padding: 4px 28px;
    }

    /* Subject Line */
    .tpl-al-madina .am-subject {
        font-size: 11pt;
        margin: 6px 0 11px;
        color: #000000;
    }
    .tpl-al-madina .am-subject-label {
        font-weight: 700;
        text-decoration: underline;
    }
    .tpl-al-madina .am-subject-val {
        font-weight: 400;
        text-decoration: underline;
    }

    /* Main Table (#E5E7EB Gray Header, #000 Grid Borders) */
    .tpl-al-madina table.am-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 10px;
        border: 1.5px solid #000000;
    }
    .tpl-al-madina table.am-table thead th {
        background: #e5e7eb;
        color: #000000;
        font-weight: 700;
        font-size: 10.5pt;
        text-align: center;
        border: 1px solid #000000;
        border-bottom: 1.5px solid #000000;
        padding: 6px 8px;
        vertical-align: middle;
        line-height: 1.2;
    }
    .tpl-al-madina table.am-table tbody td {
        background: #ffffff;
        color: #000000;
        font-size: 10.5pt;
        font-weight: 400;
        border: 1px solid #000000;
        padding: 6px 8px;
        vertical-align: middle;
        line-height: 1.3;
    }
    .tpl-al-madina table.am-sti-table thead th {
        font-size: 9pt;
        padding: 6px 4px;
    }
    .tpl-al-madina table.am-sti-table tbody td {
        font-size: 9.5pt;
        padding: 5px 6px;
        border-color: #111827;
    }

    /* Full-Width 3-Cell Summary Bar */
    .tpl-al-madina .am-summary-bar {
        display: table;
        width: 100%;
        table-layout: fixed;
        border: 1.5px solid #000000;
        margin-top: 10px;
        margin-bottom: 14px;
        border-radius: 0;
        background: #ffffff;
    }
    .tpl-al-madina .am-summary-cell {
        display: table-cell;
        vertical-align: middle;
        text-align: center;
        padding: 8px 10px;
        border-right: 1.5px solid #000000;
        background: #ffffff;
    }
    .tpl-al-madina .am-summary-cell:last-child { border-right: none; }
    .tpl-al-madina .am-summary-label {
        font-size: 9.5pt;
        font-weight: 700;
        text-transform: uppercase;
        display: block;
        margin-bottom: 2px;
        color: #000000;
    }
    .tpl-al-madina .am-summary-val {
        font-size: 14pt;
        font-weight: 700;
        display: block;
        color: #000000;
        line-height: 1.18;
    }
    .tpl-al-madina .am-summary-cell--grand {
        background: #e5e7eb;
    }
    .tpl-al-madina .am-summary-cell--grand .am-summary-val--grand {
        font-size: 16pt;
    }
    .tpl-al-madina .am-summary-cell--black {
        background: #000000;
        color: #ffffff;
    }
    .tpl-al-madina .am-summary-cell--black .am-summary-label,
    .tpl-al-madina .am-summary-cell--black .am-summary-val {
        color: #ffffff;
    }

    /* Footer Sign-off Line ("----- For Al Madina Enterprises -----") */
    .tpl-al-madina .am-sign-footer {
        display: table;
        width: 100%;
        margin-top: 28px;
        position: relative;
    }
    .tpl-al-madina .am-sign-line {
        display: table-cell;
        vertical-align: middle;
    }
    .tpl-al-madina .am-sign-line span {
        display: block;
        border-top: 2px solid #000000;
        height: 0;
    }
    .tpl-al-madina .am-sign-text {
        display: table-cell;
        vertical-align: middle;
        width: 1%;
        white-space: nowrap;
        padding: 0 14px;
        font-weight: 700;
        font-size: 11.5pt;
        text-align: center;
        color: #000000;
    }

    /* STI / SST Outer Border Frame with Top Pill + Dots + Bottom Thank-You */
    .tpl-al-madina .am-sti-frame {
        border: 1.5px solid #000000;
        padding: 26px 14px 22px;
        background: #ffffff;
        position: relative;
        margin: 18px 0 12px;
    }
    .tpl-al-madina .am-sti-top-pill {
        position: absolute;
        top: -18px;
        left: 50%;
        transform: translateX(-50%);
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ffffff;
        padding: 0 2px;
        white-space: nowrap;
    }
    .tpl-al-madina .am-sti-dot {
        display: inline-block;
        width: 5.5px;
        height: 5.5px;
        border-radius: 50%;
        background: #000000;
        flex-shrink: 0;
    }
    .tpl-al-madina .am-sti-pill-inner {
        display: inline-block;
        border: 1.5px solid #000000;
        border-radius: 999px;
        background: #ffffff;
        color: #000000;
        font-size: 16pt;
        font-weight: 700;
        letter-spacing: 0.04em;
        padding: 2px 24px;
        text-transform: uppercase;
        line-height: 1.2;
    }
    .tpl-al-madina .am-sti-bottom-label {
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        background: #ffffff;
        padding: 0 10px;
        font-size: 9.5pt;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        color: #000000;
        white-space: nowrap;
        line-height: 1.2;
    }
    .tpl-al-madina .am-sti-cards {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        align-items: stretch;
        margin-bottom: 10px;
    }
    .tpl-al-madina .am-sti-card {
        border: 1px solid #000000;
        display: flex;
        flex-direction: column;
        background: #ffffff;
    }
    .tpl-al-madina .am-sti-card-head {
        background: #000000;
        color: #ffffff;
        font-weight: 700;
        font-size: 10pt;
        text-align: center;
        padding: 5px 8px;
        letter-spacing: 0.02em;
        text-transform: uppercase;
        border-bottom: 1px solid #000000;
    }
    .tpl-al-madina .am-sti-card-body {
        padding: 8px 10px 9px;
        flex: 1;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        font-size: 9.5pt;
        line-height: 1.35;
        color: #000000;
    }
    .tpl-al-madina .am-icon-line {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-bottom: 6px;
    }
    .tpl-al-madina .am-icon-line svg {
        width: 12px;
        height: 12px;
        flex-shrink: 0;
        margin-top: 2px;
        color: #000000;
    }
    .tpl-al-madina table.am-kv-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 6px;
    }
    .tpl-al-madina table.am-kv-table td {
        border: none;
        padding: 1.5px 2px;
        font-size: 9.5pt;
        vertical-align: middle;
        line-height: 1.35;
        color: #000000;
    }
    .tpl-al-madina .am-kv-icon {
        width: 18px;
        text-align: left;
    }
    .tpl-al-madina .am-kv-icon svg {
        width: 11px;
        height: 11px;
        display: block;
    }
    .tpl-al-madina .am-kv-lbl {
        width: 56px;
        font-weight: 700;
        white-space: nowrap;
    }
    .tpl-al-madina .am-kv-sep {
        width: 12px;
        text-align: center;
        font-weight: 700;
    }

    /* Delivery Challan / Work Completion Two-Column Signature Box */
    .tpl-al-madina table.am-dc-sign {
        width: 100%;
        border-collapse: collapse;
        border: 1.5px solid #000000;
        margin-top: 14px;
        table-layout: fixed;
    }
    .tpl-al-madina table.am-dc-sign thead th {
        background: #e5e7eb;
        color: #000000;
        font-weight: 700;
        font-size: 11.5pt;
        text-align: center;
        padding: 6px 10px;
        border-bottom: 1.5px solid #000000;
        border-right: 1px solid #000000;
    }
    .tpl-al-madina table.am-dc-sign thead th:last-child {
        border-right: none;
    }
    .tpl-al-madina table.am-dc-sign tbody td {
        background: #ffffff;
        width: 50%;
        padding: 58px 24px 8px;
        vertical-align: bottom;
        text-align: center;
        border-right: 1px solid #000000;
        position: relative;
    }
    .tpl-al-madina table.am-dc-sign tbody td:last-child {
        border-right: none;
    }
    .tpl-al-madina .am-dc-sig-line {
        border-top: 1.5px solid #000000;
        width: 88%;
        margin: 0 auto 5px;
        height: 0;
    }
</style>

<div class="tpl-al-madina">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
        @endphp
        <div class="am-sti-frame">
            <div class="am-sti-top-pill">
                <span class="am-sti-dot"></span>
                <span class="am-sti-pill-inner">{{ $stiHeading }}</span>
                <span class="am-sti-dot"></span>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: baseline; font-size: 10.5pt; margin: 0 0 10px; color: #000;">
                <div>
                    <strong>Serial No.</strong><span style="display:inline-block;width:16px;"></span>: &nbsp;<span>{{ $bNo ?: '-' }}</span>
                </div>
                <div>
                    <strong>Supply Date</strong><span style="display:inline-block;width:14px;"></span>: &nbsp;<span style="display:inline-block;min-width:96px;border-bottom:1.25px solid #000;line-height:1;">&nbsp;</span>
                </div>
            </div>

            <div class="am-sti-cards">
                <div class="am-sti-card">
                    <div class="am-sti-card-head">SELLER / SUPPLIER (DENE WALA)</div>
                    <div class="am-sti-card-body">
                        <div>
                            <div style="font-size: 12.5pt; font-weight: 700; margin-bottom: 5px; color: #000;">{{ $vName }}</div>
                            <div class="am-icon-line">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                <span>{{ $vAddr ?: '-' }}</span>
                            </div>
                        </div>
                        <table class="am-kv-table">
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg></td>
                                <td class="am-kv-lbl">Phone</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $vPhone ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M20 4H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg></td>
                                <td class="am-kv-lbl">Email</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $vEmail ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm6.93 6h-3.17a15.65 15.65 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.93 8zM12 4.04c.83 1.2 1.48 2.53 1.91 3.96h-3.82c.43-1.43 1.08-2.76 1.91-3.96zM4.26 14C4.1 13.36 4 12.69 4 12s.1-1.36.26-2h3.38c-.08.66-.14 1.32-.14 2s.06 1.34.14 2H4.26zm.81 2h3.17a15.65 15.65 0 0 0 1.38 3.56A8.03 8.03 0 0 1 5.07 16zM8.24 8H5.07a8.03 8.03 0 0 1 4.55-3.56A15.65 15.65 0 0 0 8.24 8zM12 19.96c-.83-1.2-1.48-2.53-1.91-3.96h3.82c-.43 1.43-1.08 2.76-1.91 3.96zM14.34 14H9.66c-.09-.66-.16-1.32-.16-2s.07-1.34.16-2h4.68c.09.66.16 1.32.16 2s-.07 1.34-.16 2zm.04 5.56A15.65 15.65 0 0 0 15.76 16h3.17a8.03 8.03 0 0 1-4.55 3.56zM16.36 14c.08-.66.14-1.32.14-2s-.06-1.34-.14-2h3.38c.16.64.26 1.31.26 2s-.1 1.36-.26 2h-3.38z"/></svg></td>
                                <td class="am-kv-lbl">NTN</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $vNtn ?: '-' }}</td>
                            </tr>
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 14H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg></td>
                                <td class="am-kv-lbl">STRN</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $salesTaxNo ?: '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="am-sti-card">
                    <div class="am-sti-card-head">BUYER / RECIPIENT (LENE WALA)</div>
                    <div class="am-sti-card-body">
                        <div>
                            <div style="font-size: 12.5pt; font-weight: 700; margin-bottom: 5px; color: #000;">{{ $cName }}</div>
                            <div class="am-icon-line">
                                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z"/></svg>
                                <span>{{ $cAddr ?: '-' }}</span>
                            </div>
                        </div>
                        <table class="am-kv-table">
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M19 3H5c-1.1 0-2 .9-2 2v14c0 1.1.9 2 2 2h14c1.1 0 2-.9 2-2V5c0-1.1-.9-2-2-2zm-5.5 11.5c0 1.1-.9 2-2 2h-1v1h-1v-1H8v-1.5h3.5c.28 0 .5-.22.5-.5v-.5c0-.28-.22-.5-.5-.5H9.5c-1.1 0-2-.9-2-2v-.5c0-1.1.9-2 2-2h1v-1h1v1H13v1.5H9.5c-.28 0-.5.22-.5.5v.5c0 .28.22.5.5.5h2c1.1 0 2 .9 2 2v.5z"/></svg></td>
                                <td class="am-kv-lbl">NTN</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $cNtn ?: '- - - - - - -' }}</td>
                            </tr>
                            <tr>
                                <td class="am-kv-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 14H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg></td>
                                <td class="am-kv-lbl">STRN</td>
                                <td class="am-kv-sep">:</td>
                                <td>{{ $cStrn ?: '- - - - - - -' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <table class="orig-items-table am-table am-sti-table">
                <thead>
                    <tr>
                        <th style="width: 6%; white-space: nowrap;">Sr. #</th>
                        <th style="width: 38%; white-space: nowrap;">Particulars / Description of Items</th>
                        <th style="width: 6%;">Qty</th>
                        <th style="width: 10%; white-space: nowrap;">Unit Rate</th>
                        <th style="width: 8.5%;">Sales Tax<br>Rate</th>
                        <th style="width: 11%;">Taxable Value</th>
                        <th style="width: 9%;">Sales Tax</th>
                        <th style="width: 11.5%; white-space: nowrap;">Total (PKR)</th>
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
                            $taxable = round($qty * $rate, 2);
                            $rTax = round($taxable * (((float) ($effectiveTaxRate ?? 0)) / 100), 2);
                            $rTotal = round($taxable + $rTax, 2);
                        @endphp
                        <tr class="orig-item-row">
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                            <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                            <td style="text-align: center;">{{ $taxRateLabel }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($taxable, false) }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, false) }}</td>
                            <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTotal, false) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="am-summary-bar" style="margin-top: 8px; margin-bottom: 10px;">
                <div class="am-summary-cell" style="width: 33%;">
                    <span class="am-summary-label" style="font-size: 10pt; text-transform: none;">Sub Total</span>
                    <span class="am-summary-val" style="font-size: 13.5pt;">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</span>
                </div>
                <div class="am-summary-cell" style="width: 33%;">
                    <span class="am-summary-label" style="font-size: 10pt; text-transform: none;">Sales Tax ({{ $taxRateLabel }})</span>
                    <span class="am-summary-val" style="font-size: 13.5pt;">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</span>
                </div>
                <div class="am-summary-cell am-summary-cell--black" style="width: 34%;">
                    <span class="am-summary-label" style="font-size: 10pt; text-transform: none;">Grand Total</span>
                    <span class="am-summary-val" style="font-size: 14pt;">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
            </div>

            <div style="font-size: 10pt; font-style: italic; margin: 10px 0 18px; color: #000;">
                <strong>Amount in Words:</strong> Pak {{ $wordsTotal }}.
            </div>

            <div class="orig-sig-block" style="display: flex; justify-content: flex-end; margin-bottom: 10px;">
                <div style="width: 215px; text-align: center; position: relative;">
                    <div style="border-top: 1px solid #000; padding-top: 4px; font-weight: 700; font-size: 10.5pt; color: #000;">
                        For {{ $vName }}
                    </div>
                    <div style="position: relative; min-height: 82px;">
                        @include('bills.partials.stamp_overlay', ['bottom' => 4, 'width' => 108, 'align' => 'center'])
                    </div>
                </div>
            </div>

            <div class="am-sti-bottom-label">THANK YOU FOR YOUR BUSINESS!</div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $isWcc = ($docType === 'work_completion');
            $dcHeading = $isWcc ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
        @endphp
        <div class="am-top-grid">
            <div class="am-top-left">
                <div class="am-client-name">{{ $cName }}</div>
                @if($cAddr)<div class="am-client-addr">{{ $cAddr }}</div>@endif
            </div>
            <div class="am-top-right" style="vertical-align: middle;">
                <div style="font-size: 11.5pt; font-weight: 700; white-space: nowrap; color: #000;">
                    Dated:- <span class="am-dated-line">&nbsp;</span>
                </div>
            </div>
        </div>

        <div class="am-pill-row">
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
            <div class="am-pill-center">
                <span class="am-pill-box am-pill-box--gray" style="font-size: {{ $isWcc ? '15.5pt' : '18pt' }};">{{ $dcHeading }}</span>
            </div>
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
        </div>

        <div class="am-subject">
            <span class="am-subject-label">Subject:</span>&nbsp; <span class="am-subject-val">{{ $subj }}</span>
        </div>

        <table class="orig-items-table am-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Sr. #</th>
                    <th style="width: 74%;">Description of Items</th>
                    <th style="width: 16%;">Qty</th>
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

        <table class="orig-sig-block am-dc-sign">
            <thead>
                <tr>
                    <th>Delivered By:</th>
                    <th>Received By:</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        @include('bills.partials.stamp_overlay', ['bottom' => 28, 'width' => 116, 'align' => 'center'])
                        <div class="am-dc-sig-line"></div>
                        <div style="font-weight: 700; font-size: 11.5pt; color: #000;">{{ $vName }}</div>
                    </td>
                    <td>
                        <div class="am-dc-sig-line"></div>
                        <div style="font-weight: 600; font-size: 11pt; color: #000;">(Signature &amp; Stamp)</div>
                    </td>
                </tr>
            </tbody>
        </table>

    @else
        {{-- Standard Bill (With Tax / Without Tax) OR Quotation --}}
        @php
            $isQuote = ($docType === 'quotation');
            $bannerText = $isQuote ? 'QUOTATION' : 'BILL / CASH MEMO';
        @endphp
        <div class="am-top-grid">
            <div class="am-top-left">
                <div class="am-client-name">{{ $cName }}</div>
                @if($cAddr)<div class="am-client-addr">{{ $cAddr }}</div>@endif
            </div>
            <div class="am-top-right">
                @if(!$isQuote)
                    <div class="am-meta-big">Bill #: {{ $bNo ?: '-' }}</div>
                    <div class="am-meta-big">Vendor #: {{ $vNo ?: '-' }}</div>
                    <div class="am-meta-sub">NTN #: {{ $vNtn ?: '-' }}</div>
                    <div class="am-meta-sub">Sale Tax #: {{ $salesTaxNo ?: '-' }}</div>
                @else
                    <div class="am-meta-quote">NTN # {{ $vNtn ?: '-' }}</div>
                    <div class="am-meta-quote">Sales Tax / STRN #<br>{{ $salesTaxNo ?: '-' }}</div>
                @endif
            </div>
        </div>

        <div class="am-pill-row">
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
            <div class="am-pill-center">
                <span class="am-pill-box">{{ $bannerText }}</span>
            </div>
            <div class="am-pill-line"><div class="am-pill-line-bar"></div></div>
        </div>

        <div class="am-subject">
            <span class="am-subject-label">Subject:</span>&nbsp; <span class="am-subject-val" style="font-weight: {{ $isQuote ? '400' : '500' }};">{{ $subj }}</span>
        </div>

        <table class="orig-items-table am-table">
            <thead>
                <tr>
                    <th style="width: 6.5%;">Sr. #</th>
                    <th style="width: 60.5%;">Particulars / Description of Items</th>
                    <th style="width: 8%;">Qty</th>
                    <th style="width: 12%;">{!! $isQuote ? 'Unit Rate<br>(PKR)' : 'Unit Rate' !!}</th>
                    <th style="width: 13%;">Total<br>(PKR)</th>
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
                        <td style="text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        @if(!empty($showTaxRow))
            <div class="am-summary-bar">
                <div class="am-summary-cell" style="width: 35%;">
                    <span class="am-summary-label">SUB TOTAL</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</span>
                </div>
                <div class="am-summary-cell" style="width: 32%;">
                    <span class="am-summary-label">SALES TAX {{ $taxShort }} ({{ $taxRateLabel }})</span>
                    <span class="am-summary-val">PKR {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</span>
                </div>
                <div class="am-summary-cell am-summary-cell--grand" style="width: 33%;">
                    <span class="am-summary-label">GRAND TOTAL</span>
                    <span class="am-summary-val am-summary-val--grand">{{ $isQuote ? 'PKR ' . CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) : 'RS. ' . CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
            </div>
        @else
            <div class="am-summary-bar">
                <div class="am-summary-cell" style="width: 54%; font-weight: 600; font-size: 11pt; line-height: 1.3; padding: 8px 14px;">
                    {{ $wordsTotal }}
                </div>
                <div class="am-summary-cell am-summary-cell--grand" style="width: 16%; font-weight: 700; font-size: 11pt; line-height: 1.15;">
                    GRAND<br>TOTAL
                </div>
                <div class="am-summary-cell am-summary-cell--grand" style="width: 30%;">
                    <span class="am-summary-val am-summary-val--grand">{{ $isQuote ? 'PKR ' . CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) : 'Rs. ' . CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) . '/-' }}</span>
                </div>
            </div>
        @endif

        <div class="orig-sig-block am-sign-footer" style="margin-top: {{ $isQuote ? '46px' : '28px' }};">
            @include('bills.partials.stamp_overlay', ['bottom' => 16, 'width' => 136, 'align' => 'center'])
            <div class="am-sign-line"><span></span></div>
            <div class="am-sign-text">For {{ $vName }}</div>
            <div class="am-sign-line"><span></span></div>
        </div>
    @endif
</div>
