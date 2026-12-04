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
@else
{{-- =======================================================================
     1. AL MADINA ENTERPRISES (Without Tax, 15% SST, 18% GST)
     ======================================================================= --}}
@if($companyKey === 'al_madina')
    <div class="tpl-al-madina">
        <div class="am-top-grid">
            <div>
                <div style="font-size: 10.5px; font-weight: 800; color: #64748b; text-transform: uppercase;">ADDRESSED TO:</div>
                <div style="font-size: 14.5px; font-weight: 800; color: #0f172a; margin-top: 2px;">{{ $customerName }}</div>
                <div style="font-size: 12px; color: #475569;">{{ $customerAddress }}</div>
                @if(!empty($customerDept))
                    <div style="font-size: 11.5px; color: #64748b;">{{ $customerDept }}</div>
                @endif
            </div>
            <div style="text-align: left; font-size: 12.5px; line-height: 1.55;">
                <div style="font-size: 14px; font-weight: 900;">{{ $isQuotation ? 'Quotation #.' : 'Bill #.' }} {{ $isQuotation ? ('QTN-' . $bill->bill_number . '-0' . ($vendorNum ?? 1)) : $bill->bill_number }}</div>
                <div>Date: <strong>{{ $invSlashDate }}</strong></div>
                <div style="font-size: 13.5px; font-weight: 900;">Vender #. {{ $vendorNo }}</div>
                <div>NTN #. {{ $vendorNtn }}</div>
                @if($taxInfo['mode'] === 'sst_15')
                    <div>SST #. {{ $vendorSst ?: $vendorStrn }}</div>
                @else
                    <div>Sale Tax #. {{ $vendorStrn }}</div>
                @endif
            </div>
        </div>

        <div style="font-size: 13px; font-weight: 700; text-decoration: underline; margin-bottom: 14px;">
            Subject: {{ $subjectText }}
        </div>

        <table class="am-table">
            <thead>
                <tr>
                    <th style="width: 7%; text-align: center;">S#</th>
                    <th style="width: 49%; text-align: left;">Particulars / Description of Items</th>
                    <th style="width: 11%; text-align: center;">Qty</th>
                    <th style="width: 15%; text-align: right;">Unit Rate</th>
                    <th style="width: 18%; text-align: right;">Total {{ $showTaxRow ? '(PKR)' : '' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $i => $item)
                    <tr>
                        <td style="text-align: center;">{{ $i + 1 }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                        <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price'], 2) }}</td>
                        <td style="text-align: right;" class="orig-mono">{{ number_format($item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="am-summary-pill orig-avoid-break">
            @if(!$showTaxRow)
                <div class="am-summary-seg" style="flex: 2; text-align: left;">
                    <div style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase;">AMOUNT CHARGEABLE IN WORDS:</div>
                    <div style="font-size: 12.5px; font-weight: 800; color: #0f172a; margin-top: 3px;">{{ $amountInWords }}</div>
                </div>
                <div class="am-summary-grand">
                    <div style="font-size: 10px; font-weight: 700; color: #cbd5e1; text-transform: uppercase;">GRAND TOTAL</div>
                    <div style="font-size: 15px; font-weight: 900; color: #facc15; margin-top: 2px;">RS. {{ number_format($effectiveGrandTotal) }}</div>
                </div>
            @else
                <div class="am-summary-seg">
                    <div style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase;">SUB TOTAL</div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-top: 3px;">PKR {{ number_format($grossTotal, 2) }}</div>
                </div>
                <div class="am-summary-seg">
                    <div style="font-size: 10px; font-weight: 800; color: #64748b; text-transform: uppercase;">
                        {{ $taxInfo['mode'] === 'sst_15' ? 'SALES TAX SST (15%)' : ('SALES TAX GST (' . rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') . '%)') }}
                    </div>
                    <div style="font-size: 13px; font-weight: 800; color: #0f172a; margin-top: 3px;">PKR {{ number_format($effectiveTaxAmount, 2) }}</div>
                </div>
                <div class="am-summary-grand">
                    <div style="font-size: 10px; font-weight: 700; color: #cbd5e1; text-transform: uppercase;">GRAND TOTAL</div>
                    <div style="font-size: 15px; font-weight: 900; color: #facc15; margin-top: 2px;">RS. {{ number_format($effectiveGrandTotal, 2) }}</div>
                </div>
            @endif
        </div>

        <div class="am-dashed"></div>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: flex-end; margin-top: 70px;">
            <div style="position: relative; width: 240px; border-top: 1.5px solid #0f172a; text-align: center; padding-top: 6px; font-size: 12.5px; font-weight: 800;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>
    </div>

{{-- =======================================================================
     2. SHAHEEN ENTERPRISES (Without Tax, With Tax 15% SST)
     ======================================================================= --}}
@elseif($companyKey === 'shaheen')
    <div class="tpl-shaheen">
        <div class="sh-head">
            <div class="sh-title">{{ $docTitle }}</div>
            <div class="sh-billno">
                <div>{{ $isQuotation ? 'Ref #.' : 'Bill #.' }} {{ $isQuotation ? ('QTN-' . $bill->bill_number . '-0' . ($vendorNum ?? 1)) : $bill->bill_number }}</div>
                <div style="font-size: 12px; font-weight: 600; margin-top: 2px;">Date: {{ $invSlashDate }}</div>
            </div>
        </div>

        <div class="sh-parties">
            <div>
                <div class="sh-party-label">BILLED TO</div>
                <div style="font-size: 13.5px; font-weight: 800;">{{ $customerName }}</div>
                <div style="font-size: 12px;">{{ $customerAddress }}</div>
                <div style="font-size: 12px;">{{ $customerDept }}</div>
            </div>
            <div>
                <div class="sh-party-label">SENT BY</div>
                <div style="font-size: 13.5px; font-weight: 800;">{{ $vendorName }}</div>
                <div style="font-size: 12px;">Vendor # {{ $vendorNo }}</div>
                <div style="font-size: 12px;">NTN: {{ $vendorNtn }} | STRN: {{ $vendorStrn }}@if($vendorSst) | SST: {{ $vendorSst }}@endif</div>
            </div>
        </div>

        <table class="sh-table">
            <thead>
                <tr>
                    <th style="width: 46%;">ITEM DESCRIPTION</th>
                    <th style="width: 18%; text-align: center;">QUANTITY</th>
                    <th style="width: 18%; text-align: right;">UNIT PRICE</th>
                    <th style="width: 18%; text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    <tr>
                        <td style="font-weight: 700;">{{ $item['name'] }}</td>
                        <td style="text-align: center;">{{ number_format($item['qty']) }} {{ $item['unit'] }}</td>
                        <td style="text-align: right;" class="orig-mono">Rs. {{ number_format($item['unit_price'], 2) }}</td>
                        <td style="text-align: right;" class="orig-mono">Rs. {{ number_format($item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break">
            <table class="sh-totals">
                @if($showTaxRow)
                    <tr>
                        <td style="text-align: right; color: #334155;">Subtotal:</td>
                        <td style="text-align: right;" class="orig-mono">Rs. {{ number_format($grossTotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td style="text-align: right; color: #334155;">Tax ({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%):</td>
                        <td style="text-align: right;" class="orig-mono">Rs. {{ number_format($effectiveTaxAmount, 2) }}</td>
                    </tr>
                @endif
                <tr class="sh-due-row">
                    <td style="text-align: right;">Amount Due:</td>
                    <td style="text-align: right;" class="orig-mono">Rs. {{ number_format($effectiveGrandTotal, 2) }}</td>
                </tr>
            </table>
        </div>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: flex-end; margin-top: 80px;">
            <div style="position: relative; width: 240px; border-top: 2px solid #000000; text-align: center; padding-top: 6px; font-size: 16px; font-weight: 800;">
                @include('bills.partials.stamp_overlay', ['bottom' => 16, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>
    </div>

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

{{-- =======================================================================
     5. AL NOOR ENTERPRISES (Without Tax, 15% Tax, Sindh SST, Work Completion)
     ======================================================================= --}}
@elseif($companyKey === 'al_noor')
    <div class="tpl-al-noor">
        @if($variantKey === 'delivery_challan')
            <div class="an-body">
                <div style="text-align: right; font-size: 12.5px; margin-bottom: 18px;">
                    <strong>Dated:-</strong> <span style="border-bottom: 1px solid #000; padding: 0 24px;">{{ $invDateStr }}</span>
                </div>
                <div style="font-size: 13px; margin-bottom: 20px;">
                    <strong>To:</strong><br>
                    <div style="padding-left: 24px; font-weight: 700;">{{ $customerName }}<br>{{ $customerAddress }}</div>
                </div>
                <div style="text-align: center; font-size: 18px; font-weight: 900; text-decoration: underline; margin-bottom: 16px;">WORK COMPLETION</div>
                <table class="an-table" style="border: 1px solid #cbd5e1;">
                    <thead>
                        <tr>
                            <th style="width: 10%; text-align: center;">S. #.</th>
                            <th style="text-align: left;">Items</th>
                            <th style="width: 18%; text-align: center;">Quantity</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $item)
                            <tr>
                                <td style="text-align: center;">{{ $idx + 1 }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td style="text-align: center;">{{ number_format($item['qty']) }} {{ $item['unit'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="margin-top: 18px; font-size: 12.5px;">Thanking you in anticipation.</div>
                <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; margin-top: 75px; font-size: 12px; font-weight: 800;">
                    <div style="position: relative; width: 220px; border-top: 1px solid #000; text-align: center; padding-top: 5px;">
                        @include('bills.partials.stamp_overlay', ['bottom' => -4, 'align' => 'center'])
                        M/S. {{ strtoupper($vendorName) }}
                    </div>
                    <div style="width: 220px; border-top: 1px solid #000; text-align: center; padding-top: 5px;">RECEIVING SIGNATURE</div>
                </div>
            </div>
        @elseif($variantKey === 'sales_tax_invoice')
            <div class="an-body">
                <div style="text-align: right; font-size: 18px; font-weight: 900; letter-spacing: 0.5px; margin-bottom: 8px;">SINDH SALES TAX INVOICE</div>
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px;">
                    <div style="font-size: 12px;">
                        <div style="font-size: 16px; font-weight: 900;">M/s. {{ strtoupper($vendorName) }}</div>
                        <div>{{ $vendorAddress }}</div>
                        <div>Tel: {{ $vendorPhone }} | NTN #: {{ $vendorNtn }}</div>
                    </div>
                    <table class="orig-sti-table" style="width: 300px;">
                        <tr><td style="background:#e5e7eb; font-weight:700;">Serial No:</td><td colspan="2" style="font-weight:800; text-align:center;">{{ $bill->bill_number }}</td></tr>
                        <tr><td style="background:#e5e7eb; font-weight:700;">Invoice Date:</td><td>{{ $invSlashDate }}</td><td style="background:#e5e7eb; font-weight:700;">Time of Supply: -</td></tr>
                    </table>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 12px;">
                    <table class="orig-sti-table">
                        <tr><th colspan="2" style="background:#d1d5db; text-align:left;">SUPPLIER'S DETAILS</th></tr>
                        <tr><td style="font-weight:700;">Name:</td><td>M/s. {{ $vendorName }}</td></tr>
                        <tr><td style="font-weight:700;">Address:</td><td>{{ $vendorAddress }}</td></tr>
                        <tr><td style="font-weight:700;">Tel #:</td><td>{{ $vendorPhone }}</td></tr>
                        <tr><td style="font-weight:700;">SSTR #:</td><td>{{ $vendorSst ?: $vendorNtn }}</td></tr>
                    </table>
                    <table class="orig-sti-table">
                        <tr><th colspan="2" style="background:#d1d5db; text-align:left;">BUYER'S DETAILS</th></tr>
                        <tr><td style="font-weight:700;">Buyer Name:</td><td>{{ $customerName }}</td></tr>
                        <tr><td style="font-weight:700;">Address:</td><td>{{ $customerAddress }}</td></tr>
                        <tr><td style="font-weight:700;">Telephone #:</td><td>-</td></tr>
                        <tr><td style="font-weight:700;">ST Reg #:</td><td>-</td></tr>
                    </table>
                </div>
                <div style="font-size: 12px; font-weight: 700; margin-bottom: 8px;">Term of Sale: {{ $subjectText }}</div>
                <table class="orig-sti-table">
                    <thead>
                        <tr style="background: #d1d5db;">
                            <th>QTY</th>
                            <th style="text-align: left;">Description of Goods</th>
                            <th>Unit Price (Rs.)</th>
                            <th>Value Excluding Sindh Sales Tax</th>
                            <th>Rate of SST</th>
                            <th>Total Sindh Sales Tax Payable</th>
                            <th>Value Including Sindh Sales Tax</th>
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
                                <td style="text-align:center;">{{ number_format($item['qty']) }} {{ $item['unit'] }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td style="text-align:right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                                <td style="text-align:right;" class="orig-mono">{{ number_format($rowExcl) }}</td>
                                <td style="text-align:center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                                <td style="text-align:right;" class="orig-mono">{{ number_format($rowTax) }}</td>
                                <td style="text-align:right; font-weight:800;" class="orig-mono">{{ number_format($rowIncl) }}</td>
                            </tr>
                        @endforeach
                        <tr style="font-weight: 800; background: #f8fafc;">
                            <td colspan="3" style="text-align:right;">TOTAL:</td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($grossTotal) }}</td>
                            <td></td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($effectiveTaxAmount) }}</td>
                            <td style="text-align:right;" class="orig-mono">{{ number_format($effectiveGrandTotal) }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: right; margin-top: 65px; font-size: 12px; font-weight: 800;">
                    <span class="lh-stamp-wrap">
                        @include('bills.partials.stamp_overlay', ['bottom' => -6, 'align' => 'center'])
                        For {{ $vendorName }}
                    </span>
                </div>
            </div>
        @else
            <div class="an-body">
                <div style="text-align: center; font-size: 19px; font-weight: 900; letter-spacing: 0.5px; margin-bottom: 14px;">
                    {{ $isQuotation ? 'QUOTATION' : 'BILL / CASH MEMO' }}
                </div>

                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                    <div style="font-size: 12.5px;">
                        <strong>To:</strong>
                        <div style="padding-left: 22px; font-weight: 700;">{{ $customerName }}<br>{{ $customerAddress }}</div>
                    </div>
                    <table style="width: 240px; font-size: 12px; border-collapse: collapse;">
                        <tr><td style="background:#e5e7eb; padding: 4px 10px; font-weight: 800;">{{ $isQuotation ? 'Quote No:' : 'Invoice No:' }}</td><td style="background:#e5e7eb; padding: 4px 10px; text-align:right; font-weight: 800;">{{ $bill->bill_number }}</td></tr>
                        <tr><td style="background:#f3f4f6; padding: 4px 10px; font-weight: 800;">Date:</td><td style="background:#f3f4f6; padding: 4px 10px; text-align:right;">{{ $invDateStr }}</td></tr>
                        <tr><td style="background:#e5e7eb; padding: 4px 10px; font-weight: 800;">Vendor No:</td><td style="background:#e5e7eb; padding: 4px 10px; text-align:right;">{{ $vendorNo }}</td></tr>
                        <tr><td style="background:#f3f4f6; padding: 4px 10px; font-weight: 800;">NTN No:</td><td style="background:#f3f4f6; padding: 4px 10px; text-align:right;">{{ $vendorNtn }}</td></tr>
                    </table>
                </div>

                <div style="font-size: 12.5px; margin-bottom: 10px;">
                    <strong>Subject:</strong> &nbsp; <strong style="color: #0f172a;">{{ $subjectText }}</strong>
                </div>

                <table class="an-table">
                    <thead>
                        <tr>
                            <th style="width: 7%; text-align: center;">S.#</th>
                            <th style="text-align: left;">Description</th>
                            <th style="width: 12%; text-align: center;">Qty</th>
                            <th style="width: 15%; text-align: right;">Rate (Rs.)</th>
                            <th style="width: 16%; text-align: right;">Amount (Rs.)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $idx => $item)
                            <tr>
                                <td style="text-align: center;">{{ $idx + 1 }}</td>
                                <td>{{ $item['name'] }}</td>
                                <td style="text-align: center;">{{ number_format($item['qty']) }} {{ $item['unit'] }}</td>
                                <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                                <td style="text-align: right;" class="orig-mono">{{ number_format($item['total_price']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="orig-avoid-break" style="width: 260px; margin-left: auto; margin-top: 12px; font-size: 12.5px;">
                    @if($showTaxRow)
                        <div style="display: flex; justify-content: space-between; padding: 3px 0;">
                            <strong>Sub Total:</strong>
                            <strong class="orig-mono">{{ number_format($grossTotal) }}</strong>
                        </div>
                        <div style="display: flex; justify-content: space-between; padding: 3px 0;">
                            <strong>Tax / {{ $taxLabelShort }}:</strong>
                            <strong class="orig-mono">{{ number_format($effectiveTaxAmount) }}</strong>
                        </div>
                    @endif
                    <div style="display: flex; justify-content: space-between; padding: 5px 0; border-top: 1.5px solid #000; border-bottom: 3px double #000; font-weight: 900;">
                        <span>Grand Total:</span>
                        <span class="orig-mono">{{ number_format($effectiveGrandTotal) }}</span>
                    </div>
                </div>

                <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: right; margin-top: 50px; font-size: 12px; font-weight: 700;">
                    <span class="lh-stamp-wrap">
                        @include('bills.partials.stamp_overlay', ['bottom' => -6, 'align' => 'center'])
                        For {{ $vendorName }}
                    </span>
                </div>
            </div>
        @endif
    </div>

{{-- =======================================================================
     6. HAYAH ENTERPRISES (Without Tax, Bill 15% SST, Sindh SST, Work Completion)
     ======================================================================= --}}
@elseif($companyKey === 'hayah')
    <div class="tpl-hayah">
        @if($variantKey === 'delivery_challan')
            <div style="text-align: right; font-size: 12.5px; margin-bottom: 18px;">
                <strong>Dated:-</strong> <span style="border-bottom: 1px solid #000; padding: 0 24px;">{{ $invDateStr }}</span>
            </div>
            <div style="border: 2px double #000; padding: 14px 16px; font-weight: 800; font-size: 13px; margin-bottom: 22px;">
                {{ $customerName }}, {{ $customerAddress }}
            </div>
            <div style="text-align: center; font-size: 17px; font-weight: 800; text-decoration: underline; margin-bottom: 18px;">
                WORK COMPLETION
            </div>
            <table class="hy-grid-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">S. #.</th>
                        <th style="text-align: left;">Items</th>
                        <th style="width: 16%;">Quantity</th>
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
            <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; margin-top: 75px; font-size: 12px; font-weight: 800; text-decoration: underline;">
                <span class="lh-stamp-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => -10, 'align' => 'left'])
                    M/S. {{ strtoupper($vendorName) }}
                </span>
                <span>RECEIVING SIGNATURE</span>
            </div>
        @elseif($variantKey === 'sales_tax_invoice')
            <div style="text-align: center; font-size: 18px; font-weight: 900; letter-spacing: 3px; margin-bottom: 14px;">SINDH SALES TAX INVOICE</div>
            <div style="display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 10px;">
                <div><strong>S. NO.</strong> &nbsp; <span style="border-bottom: 1.5px dashed #000; padding: 0 18px;">{{ $bill->bill_number }}</span></div>
                <div><strong>DATE.</strong> &nbsp; <span style="border-bottom: 1.5px dashed #000; padding: 0 22px;">{{ $invSlashDate }}</span></div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; border: 1.5px dashed #000; padding: 8px 12px; font-size: 11.5px; line-height: 1.7; margin-bottom: 12px;">
                <div style="border-right: 1.5px dashed #000; padding-right: 10px;">
                    <div><strong>Name of Supplier's:</strong> {{ $vendorName }}</div>
                    <div><strong>Address:</strong> {{ $vendorAddress }}</div>
                    <div><strong>Telephone #.</strong> {{ $vendorPhone }}</div>
                    <div><strong>ST Registration #.</strong> {{ $vendorSst ?: $vendorStrn }}</div>
                </div>
                <div style="padding-left: 12px;">
                    <div><strong>Name of Buyer's:</strong> {{ $customerName }}</div>
                    <div><strong>Address:</strong> {{ $customerAddress }}</div>
                    <div><strong>Telephone #.</strong> -</div>
                    <div><strong>ST Registration #.</strong> -</div>
                </div>
            </div>
            <div style="font-size: 12px; font-weight: 700; margin-bottom: 10px; border-bottom: 1.5px dashed #000; padding-bottom: 4px;">
                Sale : &nbsp; {{ strtoupper($subjectText) }}
            </div>
            <table class="orig-sti-dashed">
                <thead>
                    <tr>
                        <th>Quantity</th>
                        <th style="text-align: left;">Particular of Goods</th>
                        <th>Unit Price</th>
                        <th>Value Excluding Sindh Sales Tax</th>
                        <th>Rate of Sindh Sales Tax</th>
                        <th>Total Sindh Sales Tax Payable</th>
                        <th>Value including Sindh Sales Tax</th>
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
                            <td style="text-align: center;">{{ number_format($item['qty']) }}</td>
                            <td>{{ $item['name'] }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($item['unit_price']) }}</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($rowExcl) }}</td>
                            <td style="text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                            <td style="text-align: right;" class="orig-mono">{{ number_format($rowTax) }}</td>
                            <td style="text-align: right; font-weight: 800;" class="orig-mono">{{ number_format($rowIncl) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="orig-avoid-break" style="position: relative; width: 240px; margin-left: auto; margin-top: 28px; border: 1.5px dashed #000; height: 70px; padding: 6px 10px; font-size: 11px;">
                @include('bills.partials.stamp_overlay', ['bottom' => -14, 'align' => 'center'])
                Signature:
            </div>
        @else
            <div style="display: grid; grid-template-columns: 1.2fr 0.8fr; border: 2px double #000; padding: 8px 14px; margin-bottom: 16px; align-items: center;">
                <div style="font-size: 13px; font-weight: 800;">
                    {{ $customerName }}<br><span style="font-weight: 600; font-size: 12px;">{{ $customerAddress }}</span>
                </div>
                <div style="font-size: 12.5px; font-weight: 800; text-align: center; line-height: 1.5;">
                    <div>{{ $isQuotation ? 'Quote #.' : 'Bill #.' }} {{ $bill->bill_number }}</div>
                    <div>Date: {{ $invDateStr }}</div>
                    <div>NTN #. {{ $vendorNtn }}</div>
                    <div>Vendor #. {{ $vendorNo }}</div>
                </div>
            </div>

            <div style="text-align: center; margin-bottom: 14px;">
                <div style="font-size: 16px; font-weight: 800; letter-spacing: 3px; text-decoration: underline;">
                    {{ $isQuotation ? 'Q U O T A T I O N' : 'B I L L / C A S H  M E M O' }}
                </div>
                <div style="font-size: 13px; font-weight: 800; text-decoration: underline; text-transform: uppercase; margin-top: 2px;">{{ $subjectText }}</div>
            </div>

            <table class="hy-grid-table">
                <thead>
                    <tr>
                        <th style="width: 8%;">S. #.</th>
                        <th style="text-align: left;">Particulars of Items</th>
                        <th style="width: 12%;">Quantity</th>
                        <th style="width: 14%;">Rate</th>
                        <th style="width: 16%;">Amount</th>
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

            <table class="orig-avoid-break" style="width: 240px; margin-left: auto; margin-top: 14px; border-collapse: collapse; font-size: 12.5px; font-weight: 800;">
                @if($showTaxRow)
                    <tr>
                        <td style="border: 1.5px double #000; padding: 4px 10px; text-align: center;">AMOUNT</td>
                        <td style="border: 1.5px double #000; padding: 4px 10px; text-align: right;" class="orig-mono">{{ number_format($grossTotal) }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1.5px double #000; padding: 4px 10px; text-align: center;">{{ $taxLabelShort }}</td>
                        <td style="border: 1.5px double #000; padding: 4px 10px; text-align: right;" class="orig-mono">{{ number_format($effectiveTaxAmount) }}</td>
                    </tr>
                @endif
                <tr>
                    <td style="border: 1.5px double #000; padding: 4px 10px; text-align: center;">TOTAL AMOUNT</td>
                    <td style="border: 1.5px double #000; padding: 4px 10px; text-align: right;" class="orig-mono">{{ number_format($effectiveGrandTotal) }}</td>
                </tr>
            </table>

            <div class="orig-avoid-break lh-sig-spaced-tall" style="margin-top: 50px; font-size: 12.5px; font-weight: 800;">
                <span class="lh-stamp-wrap" style="text-decoration: underline;">
                    @include('bills.partials.stamp_overlay', ['bottom' => -10, 'align' => 'left'])
                    M/S. {{ strtoupper($vendorName) }}
                </span>
            </div>
        @endif
    </div>

{{-- =======================================================================
     7. RIZWAN AUTOES (Single Design with Exact Black-Bordered White Pills & Rs.)
     ======================================================================= --}}
@elseif($companyKey === 'rizwan_autoes')
    <div class="tpl-rizwan">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px;">
            <div>
                <div style="font-size: 11px; font-weight: 800; color: #0f2b48; text-transform: uppercase;">
                    {{ $isQuotation ? 'QUOTATION TO:' : 'INVOICE TO:' }}
                </div>
                <div style="font-size: 19px; font-weight: 900; color: #b91c1c; margin-top: 4px;">{{ $customerName }}</div>
                <div style="font-size: 15px; font-weight: 800; color: #b91c1c;">{{ $customerAddress }}</div>
            </div>

            <div class="rz-meta-pill">
                <div>{{ $isQuotation ? 'Quote #.' : 'Bill #.' }} {{ $bill->bill_number }}</div>
                <div>Date: {{ $invDateStr }}</div>
                <div>Vendor #. {{ $vendorNo }}</div>
                <div>NTN #. {{ $vendorNtn }}</div>
                <div>Vehicle #. {{ $bill->cost_center ?: '-' }}</div>
            </div>
        </div>

        <div class="rz-bar-head">
            <div style="padding: 10px 18px;">ITEM DESCRIPTION</div>
            <div style="padding: 10px 10px; text-align: center;">QTY</div>
            <div style="padding: 10px 10px; text-align: right;">PRICE</div>
            <div style="background: #e11d38; padding: 10px 18px; text-align: right; border-radius: 9999px;">TOTAL</div>
        </div>

        @foreach($items as $idx => $item)
            <div class="rz-bar-row {{ $idx % 2 === 1 ? 'is-alt' : '' }}">
                <div style="font-weight: 600;">{{ $item['name'] }}</div>
                <div style="text-align: center;">{{ number_format($item['qty']) }}</div>
                <div style="text-align: right;" class="orig-mono">Rs. {{ number_format($item['unit_price'], 2) }}</div>
                <div style="text-align: right; font-weight: 800;" class="orig-mono">Rs. {{ number_format($item['total_price'], 2) }}</div>
            </div>
        @endforeach

        <div class="orig-avoid-break lh-sig-spaced-rz" style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 28px;">
            <div style="position: relative; padding-bottom: 4px;">
                @include('bills.partials.stamp_overlay', ['bottom' => -12, 'align' => 'center'])
                <div class="rz-stamp-pill">M/S. {{ strtoupper($vendorName) }}</div>
                <div style="font-size: 15px; font-weight: 800; color: #b91c1c; margin-top: 10px; padding-left: 16px;">For Stamp</div>
            </div>

            <div class="rz-total-card">
                <div style="padding: 16px 20px; font-size: 13px; line-height: 1.9;">
                    <div style="display: flex; justify-content: space-between;">
                        <span>Subtotal</span>
                        <strong class="orig-mono">Rs. {{ number_format($grossTotal, 2) }}</strong>
                    </div>
                    @if($showTaxRow)
                        <div style="display: flex; justify-content: space-between;">
                            <span>Tax ({{ $taxLabelShort }})</span>
                            <strong class="orig-mono">Rs. {{ number_format($effectiveTaxAmount, 2) }}</strong>
                        </div>
                    @endif
                </div>
                <div style="background: #e11d38; color: #ffffff; padding: 12px 20px; display: flex; justify-content: space-between; font-size: 15px; font-weight: 900; border-radius: 9999px 9999px 10px 10px;">
                    <span>TOTAL</span>
                    <span class="orig-mono">Rs. {{ number_format($effectiveGrandTotal, 2) }}</span>
                </div>
            </div>
        </div>
    </div>

{{-- =======================================================================
     8. AL-MEHRAN GASOLINE & PETROLEUM SERVICE (CNG / Vehicle / Generator / Different)
     ======================================================================= --}}
@elseif($companyKey === 'al_mehran_gasoline')
    <div class="tpl-gasoline">
        <div style="padding: 16px 30px 24px;">
            <div style="text-align: center; margin-bottom: 16px;">
                <div style="font-size: 19px; font-weight: 800; text-decoration: underline;">
                    {{ $isQuotation ? 'QUOTATION' : 'BILL / INVOICE' }}
                </div>
                <div style="font-size: 13px; font-weight: 700; text-decoration: underline; margin-top: 4px;">
                    Bill for the Month of {{ $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('F-Y') : now()->format('F-Y') }}
                </div>
            </div>

            <div style="margin-bottom: 12px;">
                <div style="font-size: 13px; font-weight: 900; margin-bottom: 3px;">VENDOR #. {{ $vendorNo }} (AGPR)</div>
                <table style="width: 260px; border-collapse: collapse; font-size: 12px;">
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 3px 10px; font-weight: 800;">NTN #.</td>
                        <td style="border: 1.5px solid #000; padding: 3px 10px; font-weight: 800;">{{ $vendorNtn }}</td>
                    </tr>
                </table>
            </div>

            <div style="display: flex; justify-content: space-between; font-size: 12px; font-weight: 700; margin-bottom: 10px; flex-wrap: wrap; gap: 10px;">
                <div>Bill No. <span style="border-bottom: 1px solid #000; padding: 0 12px;">{{ $bill->bill_number }}</span></div>
                <div>Date: <span style="border-bottom: 1px solid #000; padding: 0 10px;">{{ $invDateStr }}</span></div>
                <div>Organization Name: <span style="border-bottom: 1px solid #000; padding: 0 8px;">{{ $customerName }}, {{ $customerAddress }}</span></div>
            </div>

            <table class="gs-table">
                <thead>
                    <tr>
                        <th>S.#</th>
                        <th>Date</th>
                        <th style="text-align: left;">Fuel / Item Description (Petrol / Diesel / CNG / Oil)</th>
                        <th>Qty ({{ $items[0]['unit'] ?? 'Ltrs' }})</th>
                        <th>Rate Per Unit</th>
                        <th>Amount (Rs.)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $invDateStr }}</td>
                            <td style="text-align: left; font-weight: 600;">{{ $item['name'] }}</td>
                            <td>{{ number_format($item['qty'], 2) }} {{ $item['unit'] }}</td>
                            <td class="orig-mono">{{ number_format($item['unit_price'], 2) }}/-</td>
                            <td class="orig-mono" style="font-weight: 700;">{{ number_format($item['total_price']) }}/-</td>
                        </tr>
                    @endforeach
                    <tr style="font-weight: 800; background: #f8fafc;">
                        <td colspan="3" style="text-align: right;">TOTAL</td>
                        <td>{{ number_format(collect($items)->sum('qty'), 2) }}</td>
                        <td>-</td>
                        <td class="orig-mono">{{ number_format($grossTotal) }}/-</td>
                    </tr>
                    @if($showTaxRow)
                        <tr>
                            <td colspan="4" style="border: none;"></td>
                            <td style="font-weight: 800;">{{ $taxLabelShort }}</td>
                            <td class="orig-mono" style="font-weight: 800;">{{ number_format($effectiveTaxAmount) }}/-</td>
                        </tr>
                    @endif
                    <tr>
                        <td colspan="4" style="border: none;"></td>
                        <td style="font-weight: 900; background: #f1f5f9;">GRAND TOTAL</td>
                        <td class="orig-mono" style="font-weight: 900; background: #f1f5f9;">{{ number_format($effectiveGrandTotal) }}</td>
                    </tr>
                </tbody>
            </table>

            <div class="orig-avoid-break lh-sig-spaced-tall" style="text-align: center; margin-top: 65px; font-size: 12px; font-weight: 700;">
                <span class="lh-stamp-wrap">
                    @include('bills.partials.stamp_overlay', ['bottom' => 10, 'align' => 'center'])
                    FOR {{ strtoupper($vendorName) }}<br>PROPRIETOR
                </span>
            </div>
        </div>
    </div>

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
