@php
    use App\Services\CompanyTemplateResolver;

    $bNo = $billNo ?? ($invoiceNo ?? ($billNumber ?? ($bill->invoice_number ?? ($bill->bill_number ?? ''))));
    $subj = $subjectText ?? ($subject ?? ($bill->head_of_account ?? ($bill->subject ?? ($bill->description ?? 'General Supply & Services'))));

    $cName = $customerName ?? ($customerDept ?? ($bill->department_name ?? ($bill->department->name ?? '')));
    $cAddr = $customerAddress ?? ($bill->department_address ?? ($bill->department->address ?? ''));
    $cPhone = $customerPhone ?? ($bill->department->contact_no ?? '');
    $cNtn = $customerNtn ?? ($bill->customer_ntn ?? '');
    $cStrn = $customerStrn ?? ($bill->customer_strn ?? '');

    $vName = $vendorName ?? ($company->company_name ?? ($company->name ?? ($chosenCompany->company_name ?? 'Noble Traders')));
    $vAddr = $vendorAddress ?? ($company->address ?? ($chosenCompany->address ?? ''));
    $vPhone = $vendorPhone ?? ($company->contact_number ?? ($company->phone ?? ($chosenCompany->contact_number ?? '')));
    $vNtn = $vendorNtn ?? ($company->ntn ?? ($company->ntn_number ?? ($chosenCompany->ntn ?? '')));
    $vStrn = $vendorStrn ?? ($company->gst ?? ($company->gst_number ?? ($chosenCompany->gst ?? '')));
    $vSst = $vendorSst ?? ($company->sst ?? ($company->sst_number ?? ($chosenCompany->sst ?? '')));
    $vNo = $vendorNo ?? ($company->vendor_no ?? ($company->vendor_number ?? ($chosenCompany->vendor_no ?? '')));
    $vehNo = trim((string) ($vehicleNo ?? ($bill->vehicle_number ?? '')));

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
    .tpl-noble-traders {
        font-family: 'Poppins', 'Segoe UI', Arial, sans-serif;
        color: #000000;
        font-size: 9.5pt;
        line-height: 1.4;
    }
    .tpl-noble-traders * { box-sizing: border-box; }

    /* Top Heading Banners */
    .tpl-noble-traders .nb-title-bold {
        text-align: right;
        font-size: 25pt;
        font-weight: 700;
        color: #000000;
        letter-spacing: 0.06em;
        line-height: 1.05;
        padding-bottom: 6px;
        border-bottom: 2px solid #000000;
        margin-bottom: 16px;
        text-transform: uppercase;
    }
    .tpl-noble-traders .nb-title-light {
        text-align: right;
        font-size: 18pt;
        font-weight: 300;
        color: #000000;
        letter-spacing: 0.14em;
        line-height: 1.15;
        padding-bottom: 8px;
        border-bottom: 1.5px solid #000000;
        margin-bottom: 18px;
        text-transform: uppercase;
    }

    /* Section Pill */
    .tpl-noble-traders .nb-pill {
        display: inline-block;
        background: #e5e7eb;
        color: #000000;
        font-size: 8pt;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 5px;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    /* Top Meta Split (Invoice / Quotation) */
    .tpl-noble-traders .nb-top-split {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 18px;
        margin-bottom: 18px;
    }
    .tpl-noble-traders .nb-top-left {
        flex: 1;
        padding-right: 10px;
    }
    .tpl-noble-traders .nb-meta-card {
        width: 47%;
        border: 1px solid #111827;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .tpl-noble-traders .nb-meta-card table {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-noble-traders .nb-meta-card td {
        border: none;
        border-bottom: 1px solid #111827;
        padding: 4px 10px;
        font-size: 9.5pt;
        color: #000000;
        line-height: 1.32;
    }
    .tpl-noble-traders .nb-meta-card tr:last-child td {
        border-bottom: none;
    }
    .tpl-noble-traders .nb-meta-card td.nb-mk {
        width: 39%;
        background: #f3f4f6;
        font-weight: 400;
        text-align: left;
        white-space: nowrap;
    }
    .tpl-noble-traders .nb-meta-card td.nb-mv {
        width: 60%;
        background: #ffffff;
        font-weight: 700;
        text-align: right;
    }

    /* Horizontal-Rule-Only Line Table */
    .tpl-noble-traders table.nb-grid {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 14px;
    }
    .tpl-noble-traders table.nb-grid thead th {
        border: none;
        border-top: 1.25px solid #111827;
        border-bottom: 1.25px solid #111827;
        background: #e5e7eb;
        color: #000000;
        font-weight: 600;
        font-size: 8.5pt;
        padding: 7px 6px;
        vertical-align: middle;
    }
    .tpl-noble-traders table.nb-grid.is-white-head thead th {
        background: #ffffff;
    }
    .tpl-noble-traders table.nb-grid tbody td {
        border: none;
        border-bottom: 1px solid #374151;
        padding: 7px 6px;
        font-size: 9.5pt;
        font-weight: 400;
        color: #000000;
        vertical-align: middle;
    }
    .tpl-noble-traders table.nb-grid tbody tr:last-child td {
        border-bottom: 1.25px solid #111827;
    }

    /* Right Summary Block (Subtotal + Tax + TOTAL + Double Line) */
    .tpl-noble-traders .nb-sum-wrap {
        display: flex;
        justify-content: flex-end;
        margin-top: 4px;
        margin-bottom: 26px;
    }
    .tpl-noble-traders .nb-sum-box {
        width: 55%;
    }
    .tpl-noble-traders .nb-sum-rows {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 4px;
    }
    .tpl-noble-traders .nb-sum-rows td {
        border: none;
        padding: 3.5px 10px;
        font-size: 10pt;
        color: #000000;
    }
    .tpl-noble-traders .nb-total-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        background: #e5e7eb;
        padding: 6px 12px;
        font-weight: 700;
        font-size: 12.5pt;
        color: #000000;
    }
    .tpl-noble-traders .nb-double-rule {
        margin-top: 3px;
        border-top: 1.25px solid #000000;
        border-bottom: 1.25px solid #000000;
        height: 4px;
    }

    /* Rounded Party Cards (STI / SST) */
    .tpl-noble-traders .nb-sti-party {
        border: 1.25px solid #111827;
        border-radius: 8px;
        overflow: hidden;
        background: #ffffff;
    }
    .tpl-noble-traders .nb-sti-party-head {
        background: #e5e7eb;
        border-bottom: 1.25px solid #111827;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 9.5pt;
        color: #000000;
    }
    .tpl-noble-traders .nb-sti-party-body {
        padding: 8px 12px;
    }
    .tpl-noble-traders .nb-sti-party-body table {
        width: 100%;
        border-collapse: collapse;
    }
    .tpl-noble-traders .nb-sti-party-body td {
        border: none;
        padding: 2.5px 2px;
        font-size: 8.5pt;
        color: #000000;
        vertical-align: top;
        line-height: 1.32;
    }
    .tpl-noble-traders .nb-sti-party-body td.nb-pk {
        width: 30%;
        font-weight: 600;
        white-space: nowrap;
        padding-right: 6px;
    }

    /* Dashed FOR STAMP Signature Box */
    .tpl-noble-traders .nb-stamp-card {
        width: 44%;
        min-height: 138px;
        border: 1.25px dashed #111827;
        border-radius: 10px;
        padding: 10px 18px 12px;
        text-align: center;
        position: relative;
        background: #ffffff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .tpl-noble-traders .nb-stamp-label-plain {
        font-size: 8pt;
        font-weight: 700;
        letter-spacing: 0.04em;
        color: #000000;
        text-transform: uppercase;
    }
    .tpl-noble-traders .nb-stamp-footer-wrap {
        position: relative;
        margin-top: auto;
        padding-top: 72px;
    }
    .tpl-noble-traders .nb-stamp-sign-rule {
        border-top: 1.25px solid #000000;
        padding-top: 5px;
    }
    .tpl-noble-traders .nb-stamp-co {
        font-size: 10pt;
        font-weight: 700;
        color: #000000;
        line-height: 1.25;
    }
    .tpl-noble-traders .nb-stamp-sub {
        font-size: 7.5pt;
        font-weight: 400;
        letter-spacing: 0.1em;
        color: #000000;
        text-transform: uppercase;
        margin-top: 1px;
    }
</style>

<div class="tpl-noble-traders">
    @if(in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true))
        @php
            $stiHeading = $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE';
            $regAuthority = $isSstDoc ? 'SRB' : 'FBR';
            $rateHeadLine1 = $isSstDoc ? 'RATE SERVICE' : 'RATE OF';
            $rateHeadLine2 = $isSstDoc ? 'SALES TAX' : 'SALES TAX';
        @endphp

        <div class="nb-title-light">{{ $stiHeading }}</div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 18px;">
            <div class="nb-sti-party">
                <div class="nb-sti-party-head">Service Provider (Registered with {{ $regAuthority }})</div>
                <div class="nb-sti-party-body">
                    <table>
                        <tr>
                            <td class="nb-pk">Name:</td>
                            <td style="font-weight: 500;">M/S. {{ $vUpper }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">Address:</td>
                            <td>{{ $vAddr ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">Cell #:</td>
                            <td>{{ $vPhone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">NTN #:</td>
                            <td>{{ $vNtn ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">{{ $isSstDoc ? 'SSTR #:' : 'STRN #:' }}</td>
                            <td style="font-weight: 600;">{{ $salesTaxNo ?: '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <div class="nb-sti-party">
                <div class="nb-sti-party-head">Buyer / Recipient</div>
                <div class="nb-sti-party-body">
                    <table>
                        <tr>
                            <td class="nb-pk">Name:</td>
                            <td style="font-weight: 500;">{{ $cName ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">Address:</td>
                            <td>{{ $cAddr ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">Phone #:</td>
                            <td>{{ $cPhone ?: '-' }}</td>
                        </tr>
                        <tr>
                            <td class="nb-pk">NTN #:</td>
                            <td style="text-align: center;">{{ $cNtn ?: '—' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <table class="orig-items-table nb-grid is-white-head" style="margin-bottom: 14px;">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">QTY</th>
                    <th style="width: 27%; text-align: left;">ITEM<br>DESCRIPTION</th>
                    <th style="width: 11%; text-align: right;">RATE</th>
                    <th style="width: 15%; text-align: right;">VALUE<br>EXCL. {{ $taxShort }}</th>
                    <th style="width: 15%; text-align: center;">{{ $rateHeadLine1 }}<br>{{ $rateHeadLine2 }}</th>
                    <th style="width: 12%; text-align: right;">{{ $taxShort }}<br>AMOUNT</th>
                    <th style="width: 13%; text-align: right;">TOTAL<br>INCL. {{ $taxShort }}</th>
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
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($excl, false) }}</td>
                        <td style="text-align: center; font-weight: 700;">{{ $taxRateLabel }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rTax, false) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($incl, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; text-align: center; margin: 14px 0 12px;">
            <div>
                <div style="font-size: 12pt; font-weight: 700;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</div>
                <div style="font-size: 9.5pt; font-weight: 400;">Subtotal Excl. {{ $taxShort }}</div>
            </div>
            <div>
                <div style="font-size: 12pt; font-weight: 700;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</div>
                <div style="font-size: 9.5pt; font-weight: 400;">{{ $taxFull }} ({{ $taxRateLabel }})</div>
            </div>
            <div>
                <div style="font-size: 12pt; font-weight: 700;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</div>
                <div style="font-size: 9.5pt; font-weight: 400;">Amount Due</div>
            </div>
        </div>

        <div class="nb-double-rule" style="margin-bottom: 30px;"></div>

        <div style="margin-top: 26px;">
            <div class="orig-sig-block nb-stamp-card">
                <div class="nb-stamp-label-plain">FOR STAMP</div>
                <div class="nb-stamp-footer-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 35, 'width' => 88, 'align' => 'center'])
                    <div class="nb-stamp-sign-rule">
                        <div class="nb-stamp-co">M/S. {{ $vUpper }}</div>
                        <div class="nb-stamp-sub">AUTHORIZED SIGNATURE</div>
                    </div>
                </div>
            </div>
        </div>

    @elseif(in_array($docType, ['delivery_challan', 'work_completion'], true))
        @php
            $isWc = ($docType === 'work_completion');
            $dcHeading = $isWc ? 'WORK COMPLETION CERTIFICATE' : 'DELIVERY CHALLAN';
            $subjDisplay = $subj . ($vehNo ? ' - Vehicle # ' . $vehNo : '');
        @endphp

        @if($isWc)
            <div class="nb-title-bold" style="font-size: 19pt; letter-spacing: 0.04em; border-bottom: 1.5px solid #000000;">{{ $dcHeading }}</div>
        @else
            <div class="nb-title-light">{{ $dcHeading }}</div>
        @endif

        <div style="display: flex; justify-content: space-between; align-items: center; padding-bottom: 14px; border-bottom: 1px solid #000000; margin-bottom: 12px;">
            <div style="width: 54%; font-size: 11pt; font-weight: 700; color: #000000; line-height: 1.35;">
                {{ $buyerLine ?: '-' }}
            </div>
            <div style="width: 40%; border-top: 1px solid #000000; border-bottom: 1.5px solid #000000; padding: 6px 2px; display: flex; justify-content: space-between; font-size: 9.5pt;">
                <span style="font-weight: 400;">Date</span>
                <span>&nbsp;</span>
            </div>
        </div>

        <div style="margin-bottom: 14px; display: flex; align-items: baseline; gap: 10px;">
            @if($isWc)
                <span class="nb-pill">SUBJECT</span>
            @else
                <span style="font-size: 8.5pt; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase;">SUBJECT</span>
            @endif
            <span style="font-size: 10.5pt; font-weight: 700; color: #000000;">{{ $subjDisplay }}</span>
        </div>

        <table class="orig-items-table nb-grid {{ $isWc ? '' : 'is-white-head' }}" style="margin-bottom: 24px;">
            <thead>
                <tr>
                    <th style="width: 10%; text-align: center;">S. #.</th>
                    <th style="width: 74%; text-align: left;">{{ $isWc ? 'DESCRIPTION OF WORK' : 'DESCRIPTION OF ITEMS' }}</th>
                    <th style="width: 16%; text-align: center;">QUANTITY</th>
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
                        <td style="text-align: center;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="display: flex; justify-content: space-between; align-items: stretch; gap: 20px; margin-top: 48px;">
            <div class="orig-sig-block nb-stamp-card" style="width: 47%;">
                @if($isWc)
                    <div><span class="nb-pill">FOR STAMP</span></div>
                @else
                    <div class="nb-stamp-label-plain">FOR STAMP</div>
                @endif
                <div class="nb-stamp-footer-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 35, 'width' => 88, 'align' => 'center'])
                    <div class="nb-stamp-sign-rule">
                        <div class="nb-stamp-co">{{ $isWc ? 'M/S. ' : 'M/s. ' }}{{ $vUpper }}</div>
                        <div class="nb-stamp-sub">AUTHORIZED SIGNATURE</div>
                    </div>
                </div>
            </div>

            <div class="orig-sig-block nb-stamp-card" style="width: 47%;">
                @if($isWc)
                    <div><span class="nb-pill">CHECKED BY</span></div>
                @else
                    <div class="nb-stamp-label-plain">RECEIVED BY</div>
                @endif
                <div class="nb-stamp-footer-wrap">
                    <div class="nb-stamp-sign-rule">
                        <div class="nb-stamp-co" style="font-size: 9.5pt;">{{ $buyerLine ?: '-' }}</div>
                        <div class="nb-stamp-sub">AUTHORIZED SIGNATURE</div>
                    </div>
                </div>
            </div>
        </div>

    @elseif($docType === 'quotation')
        <div class="nb-title-bold">QUOTATION</div>

        <div class="nb-top-split">
            <div class="nb-top-left">
                <div class="nb-pill" style="margin-bottom: 6px;">QUOTATION TO</div>
                <div style="font-size: 11.5pt; font-weight: 700; color: #000000; line-height: 1.35;">
                    {{ $buyerLine ?: '-' }}
                </div>
            </div>
            <div class="nb-meta-card">
                <table>
                    <tr>
                        <td class="nb-mk">Quotation #</td>
                        <td class="nb-mv">QT-{{ $bNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">Date</td>
                        <td class="nb-mv">&nbsp;</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">Vendor #</td>
                        <td class="nb-mv">{{ $vNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">Validity</td>
                        <td class="nb-mv">15 Days</td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="orig-items-table nb-grid">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">S. #.</th>
                    <th style="width: 55%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 9%; text-align: center;">QTY</th>
                    <th style="width: 14%; text-align: right;">PRICE (Rs)</th>
                    <th style="width: 15%; text-align: right;">TOTAL (Rs)</th>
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
                        <td style="text-align: center;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="nb-sum-wrap">
            <div class="nb-sum-box">
                @if(!empty($showTaxRow))
                    <table class="nb-sum-rows">
                        <tr>
                            <td style="font-weight: 600;">Subtotal</td>
                            <td style="text-align: right;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td>Tax ({{ $taxRateLabel }} {{ $taxShort }})</td>
                            <td style="text-align: right;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                        </tr>
                    </table>
                @endif
                <div class="nb-total-bar">
                    <span>TOTAL</span>
                    <span>Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
                <div class="nb-double-rule"></div>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: stretch; gap: 18px; margin-top: 24px;">
            <div class="orig-sig-block nb-stamp-card" style="width: 44%;">
                <div><span class="nb-pill">FOR STAMP</span></div>
                <div class="nb-stamp-footer-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 35, 'width' => 88, 'align' => 'center'])
                    <div class="nb-stamp-sign-rule">
                        <div class="nb-stamp-co">M/s. {{ $vUpper }}</div>
                        <div class="nb-stamp-sub">AUTHORIZED SIGNATURE</div>
                    </div>
                </div>
            </div>
            <div class="nb-sti-party" style="flex: 1;">
                <div class="nb-sti-party-head" style="font-weight: 700;">Terms &amp; Conditions</div>
                <div style="padding: 8px 14px; font-size: 8.2pt; color: #000000; line-height: 1.5;">
                    <div>&#9632; Prices are quoted in Pakistani Rupees (Rs).</div>
                    <div>&#9632; Validity of this quotation is 15 Days from the date above.</div>
                    <div>&#9632; Delivery will be made as per agreed schedule.</div>
                    <div>&#9632; Payment will be made as per terms mutually agreed.</div>
                    <div>&#9632; All prices are final, inclusive of all applicable charges.</div>
                </div>
            </div>
        </div>

    @else
        {{-- INVOICE (With Tax / Without Tax) --}}
        <div class="nb-title-bold">INVOICE</div>

        <div class="nb-top-split">
            <div class="nb-top-left">
                <div class="nb-pill" style="margin-bottom: 6px;">INVOICE TO</div>
                <div style="font-size: 11.5pt; font-weight: 700; color: #000000; line-height: 1.35;">
                    {{ $buyerLine ?: '-' }}
                </div>
            </div>
            <div class="nb-meta-card">
                <table>
                    <tr>
                        <td class="nb-mk">Bill #</td>
                        <td class="nb-mv">{{ $bNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">Vendor #</td>
                        <td class="nb-mv">{{ $vNo ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">NTN #</td>
                        <td class="nb-mv">{{ $vNtn ?: '-' }}</td>
                    </tr>
                    <tr>
                        <td class="nb-mk">Vehicle #</td>
                        <td class="nb-mv">{{ $vehNo ?: '' }}</td>
                    </tr>
                </table>
            </div>
        </div>

        <table class="orig-items-table nb-grid">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">S. #.</th>
                    <th style="width: 55%; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="width: 9%; text-align: center;">QTY</th>
                    <th style="width: 14%; text-align: right;">PRICE (Rs)</th>
                    <th style="width: 15%; text-align: right;">TOTAL (Rs)</th>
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
                        <td style="text-align: center;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                        <td style="text-align: left;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($desc) !!}</td>
                        <td style="text-align: center;">{{ CompanyTemplateResolver::fmtAmount($qty, false) }}{{ $showUnit ? ' ' . $unit : '' }}</td>
                        <td style="text-align: right;">{{ CompanyTemplateResolver::fmtAmount($rate, false) }}</td>
                        <td style="text-align: right; font-weight: 700;">{{ CompanyTemplateResolver::fmtAmount($lineTotal, false) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="nb-sum-wrap">
            <div class="nb-sum-box">
                @if(!empty($showTaxRow))
                    <table class="nb-sum-rows">
                        <tr>
                            <td style="font-weight: 600;">Subtotal</td>
                            <td style="text-align: right;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($grossTotal ?? 0), false) }}</td>
                        </tr>
                        <tr>
                            <td>Tax ({{ $taxRateLabel }} {{ $taxShort }})</td>
                            <td style="text-align: right;">Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveTaxAmount ?? 0), false) }}</td>
                        </tr>
                    </table>
                @endif
                <div class="nb-total-bar">
                    <span>TOTAL</span>
                    <span>Rs {{ CompanyTemplateResolver::fmtAmount((float) ($effectiveGrandTotal ?? 0), false) }}</span>
                </div>
                <div class="nb-double-rule"></div>
            </div>
        </div>

        <div style="margin-top: 24px;">
            <div class="orig-sig-block nb-stamp-card">
                <div><span class="nb-pill">FOR STAMP</span></div>
                <div class="nb-stamp-footer-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 35, 'width' => 88, 'align' => 'center'])
                    <div class="nb-stamp-sign-rule">
                        <div class="nb-stamp-co">{{ !empty($showTaxRow) ? 'M/S. ' : 'M/s. ' }}{{ $vUpper }}</div>
                        <div class="nb-stamp-sub">AUTHORIZED SIGNATURE</div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
