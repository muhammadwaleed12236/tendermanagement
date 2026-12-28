<div style="font-family: Arial, Helvetica, sans-serif; color: #0f172a; padding: 24px 36px 28px;">
    @php
        $fallbackHeading = match ($docType) {
            'sales_tax_invoice' => 'SALES TAX INVOICE',
            'sindh_sales_tax_invoice' => 'SINDH SALES TAX INVOICE',
            'delivery_challan' => 'DELIVERY CHALLAN',
            'work_completion' => 'WORK COMPLETION CERTIFICATE',
            'quotation' => 'QUOTATION',
            default => 'BILL / INVOICE',
        };
        $isNonFinancial = in_array($docType, ['delivery_challan', 'work_completion'], true);
        $isTaxSheet = in_array($docType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true);
    @endphp

    @if(empty($hasOfficialHeader))
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 2px solid #0f172a; padding-bottom: 12px; margin-bottom: 16px;">
            <div>
                <div style="font-size: 16pt; font-weight: 800; color: #0f172a; text-transform: uppercase;">{{ $vendorName }}</div>
                <div style="font-size: 9.5pt; color: #475569; margin-top: 3px;">{{ $vendorAddress }}</div>
                <div style="font-size: 9.5pt; color: #475569; margin-top: 2px;">Tel: {{ $vendorPhone }} &bull; NTN: {{ $vendorNtn }}@if($vendorStrn) &bull; STRN: {{ $vendorStrn }}@endif @if($vendorSst) &bull; SST: {{ $vendorSst }}@endif</div>
            </div>
            <div style="text-align: right;">
                <div style="font-size: 15pt; font-weight: 800; color: #0f172a;">{{ $fallbackHeading }}</div>
                <div style="font-size: 9.5pt; color: #475569; margin-top: 3px;">Ref #: {{ $isQuotation ? ('QTN-' . $bill->bill_number) : $bill->bill_number }}</div>
                <div style="font-size: 9.5pt; color: #475569;">Date: {{ $invSlashDate }}</div>
            </div>
        </div>
    @else
        <div style="text-align: center; font-size: 16pt; font-weight: 800; text-decoration: underline; margin-bottom: 14px;">{{ $fallbackHeading }}</div>
    @endif

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; border: 1.25px solid #111827; background: #f8fafc; border-radius: 6px; padding: 10px 14px; font-size: 9.8pt; margin-bottom: 14px;">
        <div>
            <div style="font-size: 8.5pt; font-weight: 800; color: #475569; text-transform: uppercase;">Billed / Issued To</div>
            <div style="font-weight: 700; margin-top: 2px;">{{ $customerName }}</div>
            <div>{{ $customerAddress }}</div>
        </div>
        <div>
            <div style="font-size: 8.5pt; font-weight: 800; color: #475569; text-transform: uppercase;">Document Particulars</div>
            <div><strong>Bill No:</strong> {{ $bill->bill_number }} &nbsp;|&nbsp; <strong>Vendor #:</strong> {{ $vendorNo }}</div>
            <div><strong>Date:</strong> {{ $invSlashDate }} &nbsp;|&nbsp; <strong>Cost Centre:</strong> {{ $bill->cost_center ?: '-' }}</div>
        </div>
    </div>

    <div style="font-size: 10pt; font-weight: 700; margin-bottom: 10px;">
        Subject: <span style="text-decoration: underline;">{{ $subjectText }}</span>
    </div>

    <table class="orig-items-table" style="width: 100%; border-collapse: collapse; font-size: 9.5pt;">
        <thead>
            <tr style="background: #0e2443; color: #ffffff;">
                <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 7%; text-align: center;">S.#</th>
                <th style="border: 1px solid #0e2443; padding: 7px 8px; text-align: left;">Description</th>
                <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 10%; text-align: center;">Qty</th>
                @if(!$isNonFinancial)
                    <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 13%; text-align: right;">Unit Rate</th>
                    @if($isTaxSheet)
                        <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 13%; text-align: right;">Excl. Tax</th>
                        <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 12%; text-align: right;">Tax ({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%)</th>
                    @endif
                    <th style="border: 1px solid #0e2443; padding: 7px 6px; width: 15%; text-align: right;">Total (PKR)</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($items as $idx => $item)
                @php
                    $rowExcl = $item['total_price'];
                    $rowTax = round($rowExcl * ($effectiveTaxRate / 100), 2);
                    $rowIncl = $rowExcl + $rowTax;
                @endphp
                <tr class="orig-item-row">
                    <td style="border: 1px solid #111827; padding: 7px 6px; text-align: center;">{{ $idx + 1 }}</td>
                    <td style="border: 1px solid #111827; padding: 7px 8px;">{!! \App\Services\CompanyTemplateResolver::formatItemDescription($item['name']) !!}</td>
                    <td style="border: 1px solid #111827; padding: 7px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ $item['unit'] }}</td>
                    @if(!$isNonFinancial)
                        <td style="border: 1px solid #111827; padding: 7px 6px; text-align: right;">{{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $item['unit_price'], false) }}</td>
                        @if($isTaxSheet)
                            <td style="border: 1px solid #111827; padding: 7px 6px; text-align: right;">{{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $rowExcl, false) }}</td>
                            <td style="border: 1px solid #111827; padding: 7px 6px; text-align: right;">{{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $rowTax, false) }}</td>
                        @endif
                        <td style="border: 1px solid #111827; padding: 7px 6px; text-align: right; font-weight: 700;">{{ \App\Services\CompanyTemplateResolver::fmtAmount((float) ($isTaxSheet ? $rowIncl : $rowExcl), false) }}</td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>

    @if(!$isNonFinancial)
        <div class="orig-avoid-break" style="width: 300px; margin-left: auto; margin-top: 14px; border: 1.25px solid #111827; font-size: 10pt;">
            @if($showTaxRow)
                <div style="display: flex; justify-content: space-between; padding: 6px 10px; border-bottom: 1px solid #111827;">
                    <span>Subtotal:</span>
                    <strong>PKR {{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $grossTotal, false) }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 6px 10px; border-bottom: 1px solid #111827;">
                    <span>Tax ({{ $taxLabelShort }}):</span>
                    <strong>PKR {{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $effectiveTaxAmount, false) }}</strong>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; padding: 8px 10px; background: #0e2443; color: #ffffff; font-weight: 800;">
                <span>{{ $showTaxRow ? 'Grand Total:' : 'Total Amount:' }}</span>
                <span>PKR {{ \App\Services\CompanyTemplateResolver::fmtAmount((float) $effectiveGrandTotal, false) }}</span>
            </div>
        </div>
    @endif

    <div class="orig-avoid-break orig-sig-block" style="display: flex; justify-content: space-between; margin-top: 64px; font-size: 10pt; font-weight: 700;">
        <div style="width: 220px; border-top: 1px solid #0f172a; text-align: center; padding-top: 6px;">For {{ $vendorName }}</div>
        @if($isNonFinancial)
            <div style="width: 220px; border-top: 1px solid #0f172a; text-align: center; padding-top: 6px;">Received By</div>
        @endif
    </div>
</div>
