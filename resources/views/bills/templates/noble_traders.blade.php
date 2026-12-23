@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $bDate = $invDateStr ?? ($billDate ?? (!empty($bill->invoice_date) ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : (!empty($bill->bill_date) ? \Carbon\Carbon::parse($bill->bill_date)->format('d-m-Y') : now()->format('d-m-Y'))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->name ?? ($chosenCompany->name ?? 'Noble Traders'));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->phone ?? ($chosenCompany->phone ?? ''));
    $vNtn = $vendorNtn ?? ($company->ntn_number ?? ($chosenCompany->ntn_number ?? ''));
    $vStrn = $vendorStrn ?? ($company->gst_number ?? ($chosenCompany->gst_number ?? ''));
    $vSst = $vendorSst ?? ($company->sst_number ?? ($chosenCompany->sst_number ?? ''));
    $vNo = $vendorNo ?? ($company->vendor_number ?? ($chosenCompany->vendor_number ?? ''));
    $vehNo = $vehicleNo ?? ($bill->vehicle_number ?? '');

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
    .tpl-noble-traders {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        color: #111827;
        font-size: 9.5pt;
        line-height: 1.45;
    }
    .tpl-noble-traders * { box-sizing: border-box; }
    .tpl-noble-traders .nb-title-banner {
        text-align: right;
        font-size: 24pt;
        font-weight: 700;
        color: #000;
        letter-spacing: 0.04em;
        line-height: 1.1;
        padding-bottom: 6px;
        border-bottom: 2px solid #000;
        margin-bottom: 14px;
        text-transform: uppercase;
    }
    .tpl-noble-traders .nb-top-split {
        display: table;
        width: 100%;
        margin-bottom: 14px;
    }
    .tpl-noble-traders .nb-top-left {
        display: table-cell;
        width: 54%;
        vertical-align: top;
        padding-right: 16px;
    }
    .tpl-noble-traders .nb-top-right {
        display: table-cell;
        width: 46%;
        vertical-align: top;
    }
    .tpl-noble-traders .nb-pill {
        display: inline-block;
        background: #e5e7eb;
        color: #111827;
        font-size: 8.5pt;
        font-weight: 700;
        padding: 3px 12px;
        border-radius: 999px;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 6px;
    }
    .tpl-noble-traders .nb-meta-box {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        overflow: hidden;
    }
    .tpl-noble-traders .nb-meta-box table {
        width: 100%;
        border-collapse: collapse;
        font-size: 9pt;
    }
    .tpl-noble-traders .nb-meta-box td {
        padding: 5px 10px;
        border-bottom: 1px solid #e5e7eb;
    }
    .tpl-noble-traders .nb-meta-box tr:last-child td { border-bottom: none; }
    .tpl-noble-traders .nb-meta-box td:first-child {
        font-weight: 600;
        color: #4b5563;
        background: #f9fafb;
        width: 42%;
    }
    .tpl-noble-traders table.nb-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .tpl-noble-traders table.nb-grid thead th {
        background: #e5e7eb;
        color: #111827;
        font-weight: 700;
        font-size: 8.5pt;
        padding: 8px 8px;
        text-transform: uppercase;
        border-top: 1px solid #9ca3af;
        border-bottom: 1.5px solid #111827;
    }
    .tpl-noble-traders table.nb-grid tbody td {
        padding: 7px 8px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 9.5pt;
        vertical-align: middle;
    }
    .tpl-noble-traders .nb-totals-right {
        display: flex;
        justify-content: flex-end;
        margin-bottom: 20px;
    }
    .tpl-noble-traders .nb-totals-right table {
        min-width: 260px;
        border-collapse: collapse;
    }
    .tpl-noble-traders .nb-totals-right td {
        padding: 5px 10px;
        font-size: 9.5pt;
    }
    .tpl-noble-traders .nb-total-row td {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 11pt;
        color: #000;
        border-top: 1.5px solid #000;
        border-bottom: 3px double #000;
        padding: 7px 10px;
    }
    .tpl-noble-traders .nb-stamp-box {
        border: 1.5px dashed #374151;
        border-radius: 8px;
        padding: 12px 16px;
        min-width: 230px;
        min-height: 76px;
        display: inline-flex;
        flex-direction: column;
        justify-content: flex-end;
        position: relative;
        text-align: center;
    }
    .tpl-noble-traders .nb-party-card {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 10px 12px;
        background: #f9fafb;
        font-size: 9pt;
    }
</style>

<div class="tpl-noble-traders">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $regLabel = $isSstDoc ? 'SRB' : 'FBR';
        @endphp
        <div class="nb-title-banner" style="font-size: 20pt;">{{ $stiHeading }}</div>

        <div style="display: flex; justify-content: space-between; font-size: 9.5pt; font-weight: 600; margin-bottom: 12px;">
            <div><strong>Invoice No:</strong> {{ $bNo }}</div>
            <div><strong>Date:</strong> {{ $bDate }}</div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px;">
            <div class="nb-party-card">
                <div class="nb-pill" style="margin-bottom: 6px;">Service Provider (Registered with {{ $regLabel }})</div>
                <div style="font-weight: 700; font-size: 10pt;">M/S. {{ strtoupper($vName) }}</div>
                @if($vAddr)<div>{{ $vAddr }}</div>@endif
                @if($vPhone)<div>Tel: {{ $vPhone }}</div>@endif
                <div style="margin-top: 3px;">
                    @if($vNtn)<strong>NTN:</strong> {{ $vNtn }} @endif
                    @if($salesTaxNo) | <strong>{{ $isSstDoc ? 'SRB / SST' : 'STRN' }}:</strong> {{ $salesTaxNo }} @endif
                </div>
            </div>
            <div class="nb-party-card">
                <div class="nb-pill" style="margin-bottom: 6px;">Buyer / Recipient</div>
                <div style="font-weight: 700; font-size: 10pt;">{{ $cName }}</div>
                @if($cAddr)<div>{{ $cAddr }}</div>@endif
                @if($cNtn || $cStrn)
                    <div style="margin-top: 3px;">@if($cNtn)<strong>NTN:</strong> {{ $cNtn }} @endif @if($cStrn) | <strong>STRN:</strong> {{ $cStrn }} @endif</div>
                @endif
                @if($vNo)<div><strong>Vendor #:</strong> {{ $vNo }}</div>@endif
            </div>
        </div>

        <div style="margin-bottom: 10px;">
            <span class="nb-pill" style="margin-bottom: 0; margin-right: 8px;">SUBJECT</span>
            <span style="font-weight: 600;">{{ $subj }}</span>
        </div>

        <table class="nb-grid">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">S. #.</th>
                    <th style="width: 31%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 8%; text-align: center;">QTY</th>
                    <th style="width: 12%; text-align: right;">UNIT PRICE</th>
                    <th style="width: 14%; text-align: right;">EXCL. TAX</th>
                    <th style="width: 13%; text-align: right;">{{ $taxShort }} ({{ $taxRateLabel }})</th>
                    <th style="width: 15%; text-align: right;">INCL. TOTAL</th>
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
                        <td style="text-align: center; font-weight: 600;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($excl, true) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, true) }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($incl, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; border: 1.5px solid #000; border-radius: 6px; overflow: hidden; text-align: center; margin-bottom: 18px;">
            <div style="padding: 8px; border-right: 1px solid #9ca3af;">
                <div style="font-size: 8pt; font-weight: 700; color: #4b5563;">SUBTOTAL</div>
                <div style="font-size: 12pt; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</div>
            </div>
            <div style="padding: 8px; border-right: 1px solid #9ca3af;">
                <div style="font-size: 8pt; font-weight: 700; color: #4b5563;">{{ $taxShort }} ({{ $taxRateLabel }})</div>
                <div style="font-size: 12pt; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</div>
            </div>
            <div style="padding: 8px; background: #e5e7eb; border-bottom: 3px double #000;">
                <div style="font-size: 8pt; font-weight: 700; color: #000;">TOTAL PAYABLE</div>
                <div style="font-size: 13pt; font-weight: 700;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</div>
            </div>
        </div>

        <div style="margin-top: 12px;">
            <div class="nb-stamp-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 26px;">FOR STAMP</div>
                <div style="font-size: 8.5pt; font-weight: 700;">M/S. {{ strtoupper($vName) }}</div>
                <div style="font-size: 7.5pt; font-weight: 600; color: #4b5563;">AUTHORIZED SIGNATURE</div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $dcHeading = $docType === 'work_completion' ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
            $toBadge = $docType === 'work_completion' ? 'ISSUED TO' : 'DELIVERED TO';
            $rightSigLabel = $docType === 'work_completion' ? 'CHECKED & VERIFIED BY' : 'RECEIVED BY';
        @endphp
        <div class="nb-title-banner" style="font-size: 19pt;">{{ $dcHeading }}</div>

        <div class="nb-top-split">
            <div class="nb-top-left">
                <div class="nb-pill">{{ $toBadge }}</div>
                <div style="font-size: 11pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 9pt; color: #4b5563;">{{ $cAddr }}</div>@endif
            </div>
            <div class="nb-top-right">
                <div class="nb-meta-box">
                    <table>
                        <tr><td>Ref / Bill #</td><td style="font-weight: 700;">{{ $bNo }}</td></tr>
                        <tr><td>Date</td><td style="font-weight: 600;">{{ $bDate }}</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 10px;">
            <span class="nb-pill" style="margin-bottom: 0; margin-right: 8px;">SUBJECT</span>
            <span style="font-weight: 600;">{{ $subj }}</span>
        </div>

        <table class="nb-grid">
            <thead>
                <tr>
                    <th style="width: 10%; text-align: center;">S. #.</th>
                    <th style="width: 72%; text-align: left;">{{ $docType === 'work_completion' ? 'WORK / SERVICE DESCRIPTION' : 'ITEM DESCRIPTION' }}</th>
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
                        <td style="text-align: center; font-weight: 600;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; margin-top: 26px;">
            <div class="nb-stamp-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 26px;">FOR STAMP</div>
                <div style="font-size: 8.5pt; font-weight: 700;">M/S. {{ strtoupper($vName) }}</div>
                <div style="font-size: 7.5pt; font-weight: 600; color: #4b5563;">AUTHORIZED SIGNATURE</div>
            </div>
            <div class="nb-stamp-box">
                <div style="font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 26px;">{{ $rightSigLabel }}</div>
                <div style="font-size: 8pt; font-weight: 600; color: #4b5563;">NAME, DESIGNATION &amp; STAMP</div>
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div class="nb-title-banner">QUOTATION</div>

        <div class="nb-top-split">
            <div class="nb-top-left">
                <div class="nb-pill">QUOTATION TO</div>
                <div style="font-size: 11pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 9pt; color: #4b5563;">{{ $cAddr }}</div>@endif
            </div>
            <div class="nb-top-right">
                <div class="nb-meta-box">
                    <table>
                        <tr><td>Quotation #</td><td style="font-weight: 700;">QT-{{ $bNo ?: date('Y') }}</td></tr>
                        <tr><td>Date</td><td style="font-weight: 600;">{{ $bDate }}</td></tr>
                        @if($vNo)<tr><td>Vendor #</td><td style="font-weight: 600;">{{ $vNo }}</td></tr>@endif
                        @if($vNtn)<tr><td>NTN #</td><td style="font-weight: 600;">{{ $vNtn }}</td></tr>@endif
                        <tr><td>Validity</td><td style="font-weight: 600;">15 Days</td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 10px;">
            <span class="nb-pill" style="margin-bottom: 0; margin-right: 8px;">SUBJECT</span>
            <span style="font-weight: 600;">{{ $subj }}</span>
        </div>

        <table class="nb-grid">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">S. #.</th>
                    <th style="width: 48%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 10%; text-align: center;">QTY</th>
                    <th style="width: 16%; text-align: right;">PRICE (Rs)</th>
                    <th style="width: 18%; text-align: right;">TOTAL (Rs)</th>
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
                        <td style="text-align: center; font-weight: 600;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="nb-totals-right">
            <table>
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Subtotal</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>Tax ({{ $taxRateLabel }} {{ $taxShort }})</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="nb-total-row">
                    <td>TOTAL</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: stretch; gap: 16px; margin-top: 16px;">
            <div class="nb-stamp-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 26px;">FOR STAMP</div>
                <div style="font-size: 8.5pt; font-weight: 700;">M/S. {{ strtoupper($vName) }}</div>
                <div style="font-size: 7.5pt; font-weight: 600; color: #4b5563;">AUTHORIZED SIGNATURE</div>
            </div>
            <div class="nb-party-card" style="flex: 1;">
                <div style="font-weight: 700; font-size: 8.5pt; text-transform: uppercase; margin-bottom: 4px;">Terms &amp; Conditions</div>
                <div style="font-size: 8pt; color: #4b5563; line-height: 1.5;">
                    1. Validity: This quotation is valid for 15 days from the date of issue.<br>
                    2. Prices quoted are in PKR and subject to government taxes where applicable.<br>
                    3. Delivery &amp; execution as per approved supply schedule.
                </div>
            </div>
        </div>

    @else
        {{-- INVOICE (With Tax / Without Tax) --}}
        <div class="nb-title-banner">INVOICE</div>

        <div class="nb-top-split">
            <div class="nb-top-left">
                <div class="nb-pill">INVOICE TO</div>
                <div style="font-size: 11pt; font-weight: 700;">{{ $cName }}</div>
                @if($cAddr)<div style="font-size: 9pt; color: #4b5563;">{{ $cAddr }}</div>@endif
            </div>
            <div class="nb-top-right">
                <div class="nb-meta-box">
                    <table>
                        <tr><td>Bill #</td><td style="font-weight: 700;">{{ $bNo }}</td></tr>
                        @if($vNo)<tr><td>Vendor #</td><td style="font-weight: 600;">{{ $vNo }}</td></tr>@endif
                        @if($vNtn)<tr><td>NTN #</td><td style="font-weight: 600;">{{ $vNtn }}</td></tr>@endif
                        @if($vehNo)
                            <tr><td>Vehicle #</td><td style="font-weight: 600;">{{ $vehNo }}</td></tr>
                        @elseif($salesTaxNo)
                            <tr><td>{{ $taxShort }} #</td><td style="font-weight: 600;">{{ $salesTaxNo }}</td></tr>
                        @endif
                    </table>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 10px; font-size: 9.5pt;">
            <strong>Subject:</strong> {{ $subj }}
        </div>

        <table class="nb-grid">
            <thead>
                <tr>
                    <th style="width: 8%; text-align: center;">S. #.</th>
                    <th style="width: 48%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 10%; text-align: center;">QTY</th>
                    <th style="width: 16%; text-align: right;">PRICE (Rs)</th>
                    <th style="width: 18%; text-align: right;">TOTAL (Rs)</th>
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
                        <td style="text-align: center; font-weight: 600;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{{ $desc }}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $unit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, true) }}</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, true) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="nb-totals-right">
            <table>
                @if(!empty($showTaxRow))
                    <tr>
                        <td>Subtotal</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), true) }}</td>
                    </tr>
                    <tr>
                        <td>Tax ({{ $taxRateLabel }} {{ $taxShort }})</td>
                        <td style="text-align: right; font-weight: 600;">{{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), true) }}</td>
                    </tr>
                @endif
                <tr class="nb-total-row">
                    <td>TOTAL</td>
                    <td style="text-align: right;">Rs. {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), true) }}</td>
                </tr>
            </table>
        </div>

        <div style="margin-top: 12px;">
            <div class="nb-stamp-box">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 7.5pt; font-weight: 700; letter-spacing: 0.08em; color: #6b7280; margin-bottom: 26px;">FOR STAMP</div>
                <div style="font-size: 8.5pt; font-weight: 700;">M/S. {{ strtoupper($vName) }}</div>
                <div style="font-size: 7.5pt; font-weight: 600; color: #4b5563;">AUTHORIZED SIGNATURE</div>
            </div>
        </div>
    @endif
</div>
