@php
    $companyKey = $resolution['company_key'] ?? null;
    $variantKey = $resolution['variant_key'] ?? 'gst_18';
    $docType = $resolution['document_type'] ?? ($documentType ?? 'invoice');
    $taxInfo = $resolution['tax'] ?? ['mode' => 'gst_18', 'rate' => $gstRate, 'label' => '18% GST', 'short_label' => '18% GST', 'is_tax_exempt' => ($gstRate <= 0)];
    $effectiveTaxRate = (float) ($taxInfo['rate'] ?? $gstRate ?? 0);
    $effectiveTaxAmount = $effectiveTaxRate > 0 ? round($grossTotal * ($effectiveTaxRate / 100), 2) : 0.0;
    $effectiveGrandTotal = max(0, $grossTotal + $effectiveTaxAmount - ($taxDeduction ?? 0));
    $showTaxRow = !$taxInfo['is_tax_exempt'] && $effectiveTaxRate > 0;
    $taxLabelShort = $taxInfo['short_label'] ?? ($effectiveTaxRate . '% Tax');
    $isQuotation = ($docType === 'quotation');
    $docTitle = $isQuotation ? 'QUOTATION' : 'INVOICE';
    $invDateStr = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-m-Y') : now()->format('d-m-Y');
    $invSlashDate = $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d/m/Y') : now()->format('d/m/Y');
    $amountInWords = \App\Services\CompanyTemplateResolver::amountToWords($effectiveGrandTotal);
    $subjectText = $bill->head_of_account ?: ($bill->milestone_description ?: ($company?->default_subject ?: 'Supply of Procurement / General Store Items'));

    $lh = $resolution['official_letterhead'] ?? [];
    $hasOfficialHeader = !empty($lh['has_header']) && !empty($lh['header_image_url']);
    $hasOfficialFooter = !empty($lh['has_footer']) && !empty($lh['footer_image_url']);
@endphp

<div class="orig-doc-wrap">
<table class="lh-print-frame">

    {{-- =======================================================================
         OFFICIAL HEADER BAND (From Letter Head (Header & Footer).rar PDFs)
         Hidden automatically in Stationery / Body Only mode via CSS
         ======================================================================= --}}
    @if($hasOfficialHeader)
        <thead class="lh-official-header">
            <tr>
                <td>
                    <img src="{{ $lh['header_image_url'] }}" alt="{{ $vendorName }} Official Header" class="lh-plate-img">
                </td>
            </tr>
        </thead>
    @elseif($companyKey === 'al_mehran_enterprises')
        <thead class="lh-official-header">
            <tr>
                <td style="padding: 20px 36px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 4px solid #3b0d0c; padding-bottom: 10px;">
                        <div style="display: flex; align-items: center; gap: 12px;">
                            <svg width="52" height="52" viewBox="0 0 64 64">
                                <polygon points="32,4 58,19 58,45 32,60 6,45 6,19" fill="none" stroke="#111827" stroke-width="5"/>
                                <text x="20" y="42" font-family="Arial Black, sans-serif" font-weight="900" font-size="30" fill="#111827">A</text>
                            </svg>
                            <div>
                                <div style="font-size: 24px; font-weight: 900; letter-spacing: 0.5px; color: #111827; line-height: 1;">AL-MEHRAN</div>
                                <div style="font-size: 11px; font-weight: 800; letter-spacing: 2px; color: #3b0d0c;">ENTERPRISES</div>
                            </div>
                        </div>
                        <div style="text-align: right; font-size: 10px; font-weight: 700; line-height: 1.4;">
                            <div>Government Contractor and All Kinds of General Order Supplier</div>
                            <div>Deals In: Event Organizer Catering / Food Services / Panaflex</div>
                            <div>Machinery / Equipment / Furniture</div>
                        </div>
                    </div>
                </td>
            </tr>
        </thead>
    @elseif($companyKey === 'noble_traders')
        <thead class="lh-official-header">
            <tr>
                <td style="padding: 22px 36px 0;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 1.5px solid #1e3a8a; padding-bottom: 10px;">
                        <div style="display: flex; align-items: baseline; gap: 10px;">
                            <span style="font-size: 30px; font-weight: 900; color: #0f2454; letter-spacing: 1px;">NOBLE</span>
                            <span style="font-size: 26px; font-style: italic; font-family: Georgia, serif; font-weight: 700; color: #111827;">Traders</span>
                        </div>
                        <div style="text-align: right; font-size: 11px; font-weight: 700; color: #111827;">
                            Complete Solution on Demand<br>Business &amp; All Kinds of General Order Suppliers
                        </div>
                    </div>
                </td>
            </tr>
        </thead>
    @endif

    {{-- =======================================================================
         COMPANY-SPECIFIC DYNAMIC BODY (Recreated from Invoice Templets (1).rar)
         ======================================================================= --}}
    <tbody class="lh-body-frame">
        <tr>
            <td>

@if(!empty($blankPreview))
    <div class="lh-blank-spacer" style="min-height: 540px;"></div>
@elseif($docType === 'comparative_statement')
    @include('bills.templates.comparative_statement')
@elseif(empty($companyKey))
    @include('bills.templates.unmapped_fallback')
@elseif($companyKey === 'al_madina')
    @include('bills.templates.al_madina')
@elseif($companyKey === 'shaheen')
    @include('bills.templates.shaheen')

{{-- =======================================================================
     3. COMZON (Bill 18% GST, Without Tax, Sales Tax Invoice, Delivery Challan)
     ======================================================================= --}}
@elseif($companyKey === 'comzon')
    <div class="tpl-comzon">
        @if($variantKey === 'delivery_challan')
            <div style="text-align: center; font-size: 26px; font-weight: 800; letter-spacing: 1.5px; margin: 10px 0 24px;">DELIVERY CHALLAN</div>
            <div style="display: flex; justify-content: space-between; margin-bottom: 22px; font-size: 13px;">
                <div>
                    <div style="font-weight: 800;">DELIVERY TO:</div>
                    <div>{{ $customerName }}</div>
                    <div>{{ $customerAddress }}</div>
                </div>
                <div><strong>Date:</strong> {{ $invSlashDate }}</div>
            </div>
            <table class="cz-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">DESCRIPTION</th>
                        <th style="width: 18%; text-align: center;">QTY</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="orig-avoid-break" style="display: flex; justify-content: space-between; margin-top: 90px; font-size: 12px; text-align: center;">
                <div style="position: relative; width: 240px; border-top: 1.5px solid #000000; padding-top: 6px;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 26, 'align' => 'center'])
                    <strong>CONTRACTOR SIGNATURE</strong><br><span style="font-size: 10.5px;">WITH RUBBER STAMP</span>
                </div>
                <div style="width: 240px; border-top: 1.5px solid #000000; padding-top: 6px;">
                    <strong>RECEIVING SIGNATURE</strong><br><span style="font-size: 10.5px;">WITH RUBBER STAMP</span>
                </div>
            </div>
        @elseif($variantKey === 'sales_tax_invoice')
            <div style="text-align: center; font-size: 25px; font-weight: 800; letter-spacing: 1px; margin-bottom: 12px;">SALES TAX INVOICE</div>
            <div style="display: flex; justify-content: flex-end; font-size: 12px; margin-bottom: 12px;">
                <div style="width: 220px;">
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #000;"><span><strong>Serial Number</strong></span><span>{{ $bill->bill_number }}</span></div>
                    <div style="display: flex; justify-content: space-between; border-bottom: 1px solid #000; margin-top: 4px;"><span><strong>Date</strong></span><span>{{ $invSlashDate }}</span></div>
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 14px;">
                <table class="orig-sti-table">
                    <tr><td style="font-weight:700; width:38%;">Supplier's Name</td><td>{{ $vendorName }}</td></tr>
                    <tr><td style="font-weight:700;">Address</td><td>{{ $vendorAddress }}</td></tr>
                    <tr><td style="font-weight:700;">Telephone #</td><td>{{ $vendorPhone }}</td></tr>
                    <tr><td style="font-weight:700;">NTN No.</td><td>{{ $vendorNtn }}</td></tr>
                    <tr><td style="font-weight:700;">STRN #</td><td>{{ $vendorStrn }}</td></tr>
                </table>
                <table class="orig-sti-table">
                    <tr><td style="font-weight:700; width:38%;">Buyer Name</td><td>{{ $customerName }}</td></tr>
                    <tr><td style="font-weight:700;">Address</td><td>{{ $customerAddress }}</td></tr>
                    <tr><td style="font-weight:700;">Telephone #</td><td>-</td></tr>
                    <tr><td style="font-weight:700;">NTN No.</td><td>-</td></tr>
                    <tr><td style="font-weight:700;">STRN #</td><td>-</td></tr>
                </table>
            </div>
            <div class="cz-workbar">Work Description: {{ $subjectText }}</div>
            <table class="orig-sti-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">DESCRIPTION</th>
                        <th>Qty</th>
                        <th>Unit Price</th>
                        <th>Value Excluding Sales Tax</th>
                        <th>Rate of Sales Tax</th>
                        <th>Total Sales Tax Payable</th>
                        <th>Value Including Sales Tax</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        @php
                            $rowExcl = $item['total_price'];
                            $rowTax = round($rowExcl * ($effectiveTaxRate / 100), 2);
                            $rowIncl = $rowExcl + $rowTax;
                        @endphp
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align:center;">{{ number_format($item['qty']) }}</td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($item['unit_price'], 2) }}</td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($rowExcl, 2) }}</td>
                            <td style="text-align:center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($rowTax, 2) }}</td>
                            <td style="text-align:right; font-weight:700;" class="orig-mono">{{ number_format($rowIncl, 2) }}</td>
                        </tr>
                    @endforeach
                    <tr style="background:#f1f5f9; font-weight:800;">
                        <td colspan="3" style="text-align:right;">TOTAL:</td>
                        <td style="text-align:right;" class="orig-mono">{{ number_format($grossTotal, 2) }}</td>
                        <td style="text-align:center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                        <td style="text-align:right;" class="orig-mono">{{ number_format($effectiveTaxAmount, 2) }}</td>
                        <td style="text-align:right;" class="orig-mono">{{ number_format($effectiveGrandTotal, 2) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="orig-avoid-break" style="margin-top: 75px;">
                <div style="position: relative; width: 230px; border-top: 1.5px solid #000000; text-align: center; padding-top: 5px; font-weight: 800; font-size: 12px;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                    FOR M/S. {{ strtoupper($vendorName) }}
                </div>
            </div>
        @else
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div style="font-size: 12.5px; padding-top: 24px;">
                    <div style="font-weight: 800;">{{ $isQuotation ? 'QUOTATION TO:' : 'INVOICE TO:' }}</div>
                    <div style="font-weight: 700;">{{ $customerName }}</div>
                    <div>{{ $customerAddress }}</div>
                </div>
                <div style="text-align: right;">
                    <div class="cz-inv-badge">{{ $docTitle }}</div>
                    <table style="width: 240px; margin-left: auto; font-size: 12px; text-align: left;">
                        <tr><td><strong>{{ $isQuotation ? 'Ref No:' : 'Bill No:' }}</strong></td><td style="text-align: right; font-weight: 800;">{{ $bill->bill_number }}</td></tr>
                        <tr><td><strong>Date:</strong></td><td style="text-align: right; font-weight: 700;">{{ $invSlashDate }}</td></tr>
                        <tr><td><strong>Vendor No:</strong></td><td style="text-align: right; font-weight: 800;">{{ $vendorNo }}</td></tr>
                        <tr><td><strong>NTN No:</strong></td><td style="text-align: right;">{{ $vendorNtn }}</td></tr>
                        <tr><td><strong>STRN No:</strong></td><td style="text-align: right;">{{ $vendorStrn }}</td></tr>
                        <tr><td><strong>SSTR No:</strong></td><td style="text-align: right;">{{ $vendorSst ?: $vendorNtn }}</td></tr>
                    </table>
                </div>
            </div>
            <div class="cz-workbar">Work Description: {{ $subjectText }}</div>
            <table class="cz-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">DESCRIPTION</th>
                        <th style="width: 12%; text-align: center;">QTY</th>
                        <th style="width: 18%; text-align: right;">UNIT PRICE</th>
                        <th style="width: 18%; text-align: right;">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                            <td style="text-align: right; font-weight: 700;" class="orig-mono">{{ number_format($item['total_price']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="cz-total-box orig-avoid-break">
                @if($showTaxRow)
                    <div style="display: flex; justify-content: space-between; padding: 2px 0;">
                        <strong>Sub-Total :</strong>
                        <strong class="orig-mono">{{ number_format($grossTotal, 2) }}</strong>
                    </div>
                    <div style="display: flex; justify-content: space-between; padding: 2px 0;">
                        <span>{{ $taxLabelShort }} :</span>
                        <span class="orig-mono">{{ number_format($effectiveTaxAmount, 2) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; padding: 3px 0; {{ $showTaxRow ? 'border-top: 1px solid #000; margin-top: 3px;' : '' }}">
                    <strong>Grand Total:</strong>
                    <strong class="orig-mono">{{ number_format($effectiveGrandTotal, 2) }}</strong>
                </div>
            </div>

            <div class="orig-avoid-break" style="margin-top: 75px;">
                <div style="position: relative; width: 240px; border-top: 1.5px solid #000000; text-align: center; padding-top: 5px; font-weight: 800; font-size: 12.5px;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                    FOR M/S. {{ strtoupper($vendorName) }}
                </div>
            </div>
        @endif
    </div>

{{-- =======================================================================
     4. ASRA TRADERS (Bill Tax 15% SST, Service Sales Tax Invoice, Work Completion)
     ======================================================================= --}}
@elseif($companyKey === 'asra_traders')
    <div class="tpl-asra">
        @if($variantKey === 'delivery_challan')
            <div style="text-align: right; font-size: 13px; margin-bottom: 18px;">
                <strong>Dated:-</strong> <span style="border-bottom: 1px solid #000; padding: 0 24px;">{{ $invDateStr }}</span>
            </div>
            <div style="font-size: 13px; font-weight: 700; margin-bottom: 20px;">
                {{ $customerName }},<br>{{ $customerAddress }}
            </div>
            <div style="text-align: center; font-size: 17px; font-weight: 800; text-decoration: underline; margin-bottom: 18px;">
                WORK COMPLETION
            </div>
            <table class="as-grid-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">S.#.</th>
                        <th style="text-align: left;">PARTICULARS</th>
                        <th style="width: 14%;">QTY</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div style="margin-top: 20px; font-size: 12.5px;">Thanking you in anticipation</div>
            <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: right; margin-top: 55px; font-weight: 800;">
                <span class="lh-stamp-wrap" style="text-decoration: underline;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 0, 'align' => 'center'])
                    {{ strtoupper($vendorName) }}
                </span>
            </div>
        @elseif($variantKey === 'sales_tax_invoice')
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
                <div style="border: 1.5px solid #000; font-size: 12px; font-weight: 800; padding: 3px 10px;">
                    Serial #. &nbsp; {{ $bill->bill_number }}
                </div>
                <div style="font-size: 12px;"><strong>Date.</strong> <span style="border-bottom: 1px solid #000; padding: 0 20px;">{{ $invDateStr }}</span></div>
            </div>
            <div style="border: 1.5px solid #000; border-radius: 50%; padding: 8px 20px; text-align: center; font-size: 19px; font-weight: 800; letter-spacing: 2px; margin: 10px auto 18px; width: 85%;">
                SERVICE SALES TAX INVOICE
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; border: 1.5px solid #000; margin-bottom: 14px; font-size: 11.5px;">
                <div style="border-right: 1.5px solid #000; padding: 8px 10px; line-height: 1.7;">
                    <div><strong>Name of Supplier's:</strong> {{ strtoupper($vendorName) }}</div>
                    <div><strong>Address:</strong> {{ $vendorAddress }}</div>
                    <div><strong>Contact #.</strong> {{ $vendorPhone }}</div>
                    <div><strong>ST Registration #.</strong> {{ $vendorSst ?: $vendorStrn }}</div>
                </div>
                <div style="padding: 8px 10px; line-height: 1.7;">
                    <div><strong>Name of Buyer's:</strong> {{ strtoupper($customerName) }}</div>
                    <div><strong>Address:</strong> {{ $customerAddress }}</div>
                    <div><strong>Contact #.</strong> -</div>
                    <div><strong>ST Registration #.</strong> -</div>
                </div>
            </div>
            <div style="font-size: 12px; font-weight: 800; margin-bottom: 10px;">Term of Sale : &nbsp; <span style="text-transform: uppercase;">{{ $subjectText }}</span></div>
            <table class="orig-sti-table">
                <thead>
                    <tr>
                        <th style="text-align: left;">Particular of Goods</th>
                        <th>Total Amount</th>
                        <th>Value Excluding Service Sales Tax</th>
                        <th>Rate Service Sales Tax</th>
                        <th>Service Sales Tax Amount</th>
                        <th>Value Including Service Sales Tax</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                        @php
                            $rowExcl = $item['total_price'];
                            $rowTax = round($rowExcl * ($effectiveTaxRate / 100), 2);
                            $rowIncl = $rowExcl + $rowTax;
                        @endphp
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($rowIncl) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($rowExcl) }}</td>
                            <td style="text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($rowTax) }}</td>
                            <td style="text-align: right; font-weight: 800;" class="orig-mono">{{ number_format($rowIncl) }}</td>
                        </tr>
                    @endforeach
                    <tr style="font-weight: 800;">
                        <td colspan="4" style="text-align: right;">TOTAL AMOUNT</td>
                        <td style="text-align: right;" class="orig-mono">{{ number_format($effectiveTaxAmount) }}</td>
                        <td style="text-align: right;" class="orig-mono">{{ number_format($effectiveGrandTotal) }}</td>
                    </tr>
                </tbody>
            </table>
            <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: center; margin-top: 65px; font-weight: 800;">
                <span class="lh-stamp-wrap" style="text-decoration: underline;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 0, 'align' => 'center'])
                    FOR {{ strtoupper($vendorName) }}
                </span>
            </div>
        @else
            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px;">
                <div style="font-size: 13px; font-weight: 700;">
                    {{ $customerName }}<br>{{ $customerAddress }}
                </div>
                <table style="width: 230px; border-collapse: collapse; font-size: 12px;">
                    <tr><td style="border: 1.5px solid #000; padding: 3px 8px; font-weight: 800;">{{ $isQuotation ? 'QUOTE #.' : 'INVOICE #.' }}</td><td style="border: 1.5px solid #000; padding: 3px 8px; font-weight: 700;">{{ $bill->bill_number }}</td></tr>
                    <tr><td style="border: 1.5px solid #000; padding: 3px 8px; font-weight: 800;">DATE</td><td style="border: 1.5px solid #000; padding: 3px 8px;">{{ $invDateStr }}</td></tr>
                    <tr><td style="border: 1.5px solid #000; padding: 3px 8px; font-weight: 800;">NTN #.</td><td style="border: 1.5px solid #000; padding: 3px 8px;">{{ $vendorNtn }}</td></tr>
                    <tr><td style="border: 1.5px solid #000; padding: 3px 8px; font-weight: 800;">VENDOR #.</td><td style="border: 1.5px solid #000; padding: 3px 8px;">{{ $vendorNo }}</td></tr>
                </table>
            </div>

            <div style="text-align: center; margin-bottom: 14px;">
                <div style="font-size: 16px; font-weight: 800; text-decoration: underline;">
                    {{ $isQuotation ? 'QUOTATION' : 'CASH MEMO / BILL' }}
                </div>
                <div style="font-size: 12px; font-weight: 700; text-transform: uppercase; margin-top: 2px;">{{ $subjectText }}</div>
            </div>

            <table class="as-grid-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S.#.</th>
                        <th style="text-align: left;">PARTICULARS</th>
                        <th style="width: 10%;">QTY</th>
                        <th style="width: 14%;">RATE</th>
                        <th style="width: 16%;">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['total_price']) }}</td>
                        </tr>
                    @endforeach
                    @if($showTaxRow)
                        <tr>
                            <td colspan="3" style="border: none;"></td>
                            <td style="font-weight: 800; text-align: center;">AMOUNT</td>
                            <td style="text-align: right; font-weight: 800;" class="orig-mono">{{ number_format($grossTotal) }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" style="border: none;"></td>
                            <td style="font-weight: 800; text-align: center;">{{ $taxLabelShort }}</td>
                            <td style="text-align: right; font-weight: 800;" class="orig-mono">{{ number_format($effectiveTaxAmount) }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="3" style="border: none;"></td>
                        <td style="font-weight: 900; text-align: center;">TOTAL AMOUNT</td>
                        <td style="text-align: right; font-weight: 900;" class="orig-mono">{{ number_format($effectiveGrandTotal) }}</td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top: 22px; font-size: 12px;">Thanking you in anticipation</div>
            <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: right; margin-top: 50px; font-weight: 900;">
                <span class="lh-stamp-wrap" style="text-decoration: underline;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 0, 'align' => 'center'])
                    {{ strtoupper($vendorName) }}
                </span>
            </div>
        @endif
    </div>

@elseif($companyKey === 'al_noor')
    @include('bills.templates.al_noor')

@elseif($companyKey === 'hayah')
    @include('bills.templates.hayah')

@elseif($companyKey === 'rizwan_autoes')
    @include('bills.templates.rizwan_autoes')

@elseif($companyKey === 'al_mehran_gasoline')
    @include('bills.templates.al_mehran_gasoline')

{{-- =======================================================================
     9. AL-MEHRAN ENTERPRISES (Complete Invoice Scan Layout)
     ======================================================================= --}}
@elseif($companyKey === 'al_mehran_enterprises')
    <div class="tpl-al-mehran-ent">
        <div style="padding: 20px 36px;">
            <div style="display: flex; justify-content: space-between; font-size: 12.5px; margin-bottom: 16px;">
                <div>
                    <div>To,</div>
                    <div style="padding-left: 22px; font-weight: 700;">{{ $customerName }}<br>{{ $customerAddress }}</div>
                </div>
                <div><strong>Date:</strong> <span style="border-bottom: 1px solid #000; padding: 0 22px;">{{ $invDateStr }}</span></div>
            </div>

            <div style="text-align: center; font-size: 18px; font-weight: 800; letter-spacing: 4px; text-decoration: underline; margin-bottom: 16px;">
                {{ $isQuotation ? 'Q U O T A T I O N' : 'B I L L / I N V O I C E' }}
            </div>

            <div style="position: relative;">
                <table class="me-table">
                    <thead>
                        <tr>
                            <th style="width: 8%; text-align: center;">S. #.</th>
                            <th style="text-align: left;">PARTICULARS</th>
                            <th style="width: 13%; text-align: center;">QUANTITY</th>
                            <th style="width: 15%; text-align: right;">RATE</th>
                            <th style="width: 17%; text-align: right;">AMOUNT</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $item)
                            <tr>
                                <td style="text-align: center;">{{ $idx + 1 }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                                <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                                <td style="text-align: right; font-weight: 700;" class="orig-mono">{{ number_format($item['total_price']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="orig-avoid-break" style="width: 240px; margin-left: auto; margin-top: 12px; font-size: 12.5px;">
                <div style="display: flex; justify-content: space-between; padding: 3px 0; font-weight: 800;">
                    <span>TOTAL</span>
                    <span class="orig-mono">{{ number_format($grossTotal) }}</span>
                </div>
                @if($showTaxRow)
                    <div style="display: flex; justify-content: space-between; padding: 3px 0; font-weight: 700;">
                        <span>{{ $taxLabelShort }}</span>
                        <span class="orig-mono">{{ number_format($effectiveTaxAmount) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; padding: 5px 0; border-top: 1.5px solid #000; border-bottom: 3px double #000; font-weight: 900;">
                    <span>GRAND TOTAL</span>
                    <span class="orig-mono">{{ number_format($effectiveGrandTotal) }}</span>
                </div>
            </div>

            <div class="orig-avoid-break" style="margin-top: 60px; font-size: 12.5px; font-weight: 800;">
                <span class="lh-stamp-wrap" style="text-decoration: underline;">
                    @include('bills.partials.stamp_overlay', ['bottom' => 12, 'align' => 'left'])
                    {{ strtoupper($vendorName) }}
                </span>
            </div>
        </div>
    </div>

{{-- =======================================================================
     10. NOBLE TRADERS (Complete Invoice Scan Layout)
     ======================================================================= --}}
@elseif($companyKey === 'noble_traders')
    <div class="tpl-noble">
        <div style="padding: 20px 36px;">
            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 14px;">
                <div>Ref: _______________________</div>
                <div>Date: <span style="border-bottom: 1px solid #000; padding: 0 22px;">{{ $invDateStr }}</span></div>
            </div>

            <div style="font-size: 12.5px; margin-bottom: 12px;">
                <div style="font-weight: 700;">{{ strtoupper($customerName) }}<br>{{ strtoupper($customerAddress) }}</div>
                <div style="margin-top: 12px;">RESPECTED SIR.</div>
            </div>

            <div style="text-align: center; font-size: 17px; font-weight: 800; letter-spacing: 4px; text-decoration: underline; margin-bottom: 14px;">
                {{ $isQuotation ? 'Q U O T A T I O N' : 'B I L L / I N V O I C E' }}
            </div>

            <table class="nb-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #.</th>
                        <th style="text-align: left;">PARTICULARS</th>
                        <th style="width: 11%;">QTY</th>
                        <th style="width: 14%;">RATE</th>
                        <th style="width: 16%;">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                        <tr>
                            <td style="text-align: center;">{{ $idx + 1 }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['total_price']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="orig-avoid-break" style="width: 240px; margin-left: auto; margin-top: 12px; font-size: 12.5px;">
                <div style="display: flex; justify-content: space-between; padding: 3px 0; font-weight: 700;">
                    <span>AMOUNT</span>
                    <span class="orig-mono">{{ number_format($grossTotal) }}</span>
                </div>
                @if($showTaxRow)
                    <div style="display: flex; justify-content: space-between; padding: 3px 0; font-weight: 700;">
                        <span>{{ $taxLabelShort }}</span>
                        <span class="orig-mono">{{ number_format($effectiveTaxAmount) }}</span>
                    </div>
                @endif
                <div style="display: flex; justify-content: space-between; padding: 5px 0; border-top: 1.5px solid #000; border-bottom: 3px double #000; font-weight: 900;">
                    <span>TOTAL AMOUNT</span>
                    <span class="orig-mono">{{ number_format($effectiveGrandTotal) }}</span>
                </div>
            </div>

            <div class="orig-avoid-break" style="margin-top: 55px; font-size: 12.5px; font-weight: 800;">
                <span class="lh-stamp-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 6, 'align' => 'left'])
                    M/S. {{ strtoupper($vendorName) }}
                </span>
            </div>
        </div>
    </div>
@endif

            </td>
        </tr>
    </tbody>

    {{-- =======================================================================
         OFFICIAL FOOTER BAND (From Letter Head (Header & Footer).rar PDFs)
         Hidden automatically in Stationery / Body Only mode via CSS
         ======================================================================= --}}
    @if($hasOfficialFooter)
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <img src="{{ $lh['footer_image_url'] }}" alt="{{ $vendorName }} Official Footer" class="lh-plate-img">
                </td>
            </tr>
        </tfoot>
    @elseif($companyKey === 'al_mehran_enterprises')
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <div style="background: #3b0d0c; color: #ffffff; text-align: center; padding: 7px 20px; font-size: 10.5px; font-weight: 700;">
                        {{ $vendorAddress ?: '11-C/A, Street # 1, Sehar Commercial Phase VII, D.H.A., Karachi.' }} &nbsp; Tel: {{ $vendorPhone }}
                    </div>
                </td>
            </tr>
        </tfoot>
    @elseif($companyKey === 'noble_traders')
        <tfoot class="lh-official-footer">
            <tr>
                <td>
                    <div style="position: relative; background: #1e3a8a; color: #ffffff; padding: 12px 32px; border-radius: 0 90px 0 0; width: 78%; font-size: 10px; line-height: 1.5;">
                        <div><strong>Address:</strong> {{ $vendorAddress }}</div>
                        <div><strong>Phone:</strong> {{ $vendorPhone }} &nbsp;|&nbsp; <strong>Email:</strong> {{ $company?->email ?: 'noble.traders2011@gmail.com' }} &nbsp;|&nbsp; <strong>NTN:</strong> {{ $vendorNtn }}</div>
                    </div>
                </td>
            </tr>
        </tfoot>
    @endif

</table>
</div>
