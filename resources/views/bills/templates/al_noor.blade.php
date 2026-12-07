<div class="tpl-al-noor-v2" style="font-family: 'Calibri', 'Carlito', Arial, sans-serif; color: #111827; padding: 18px 36px 26px;">
    @if($docType === 'sindh_sales_tax_invoice' || $docType === 'sales_tax_invoice')
        <div style="text-align: right; font-size: 16pt; font-weight: 700; letter-spacing: 0.3px; margin-bottom: 10px;">
            {{ $docType === 'sales_tax_invoice' ? 'SALES TAX INVOICE' : 'SINDH SALES TAX INVOICE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 14px;">
            <div>
                <div style="font-size: 13pt; font-weight: 700; text-transform: uppercase;">M/s. {{ strtoupper($vendorName) }}</div>
                <div style="font-size: 9pt; color: #1f2937; margin-top: 3px;">{{ $vendorAddress }}</div>
                <div style="font-size: 9pt; color: #1f2937; margin-top: 2px;">Tel: {{ $vendorPhone }} &nbsp;|&nbsp; NTN #: {{ $vendorNtn }}</div>
            </div>
            <table style="width: 310px; border-collapse: collapse; font-size: 9.5pt;">
                <tr>
                    <td style="border: 1px solid #6b7280; background: #e5e7eb; font-weight: 700; padding: 4px 8px; text-align: right;">Serial No:</td>
                    <td colspan="3" style="border: 1px solid #6b7280; font-weight: 700; text-align: center; padding: 4px 8px;">{{ $bill->bill_number }}</td>
                </tr>
                <tr>
                    <td style="border: 1px solid #6b7280; background: #e5e7eb; font-weight: 700; padding: 4px 8px; text-align: right;">Invoice Date:</td>
                    <td style="border: 1px solid #6b7280; padding: 4px 8px; text-align: center;">{{ $invSlashDate }}</td>
                    <td style="border: 1px solid #6b7280; background: #e5e7eb; font-weight: 700; padding: 4px 8px;">Time of Supply:</td>
                    <td style="border: 1px solid #6b7280; padding: 4px 8px; width: 52px;"></td>
                </tr>
            </table>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 12px;">
            <table style="width: 100%; border-collapse: collapse; font-size: 9pt;">
                <tr><th colspan="2" style="border: 1px solid #6b7280; background: #e5e7eb; font-weight: 700; text-align: left; padding: 4px 8px; font-size: 9.5pt;">SUPPLIER'S DETAILS</th></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px; width: 32%;">Name:</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">M/s. {{ $vendorName }}</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">Address:</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">{{ $vendorAddress }}</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">Tel #:</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">{{ $vendorPhone }}</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">{{ $docType === 'sales_tax_invoice' ? 'STRN #:' : 'SSTR #:' }}</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">{{ $docType === 'sales_tax_invoice' ? $vendorStrn : ($vendorSst ?: $vendorNtn) }}</td></tr>
            </table>
            <table style="width: 100%; border-collapse: collapse; font-size: 9pt;">
                <tr><th colspan="2" style="border: 1px solid #6b7280; background: #e5e7eb; font-weight: 700; text-align: left; padding: 4px 8px; font-size: 9.5pt;">BUYER'S DETAILS</th></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px; width: 34%;">Buyer Name:</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">{{ $customerName }}</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">Address:</td><td style="border: 1px solid #6b7280; padding: 4px 8px;">{{ $customerAddress }}</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">Telephone #:</td><td style="border: 1px solid #6b7280; padding: 4px 8px; text-align: center;">-</td></tr>
                <tr><td style="border: 1px solid #6b7280; font-weight: 700; padding: 4px 8px;">ST Reg #:</td><td style="border: 1px solid #6b7280; padding: 4px 8px; text-align: center;">-</td></tr>
            </table>
        </div>

        <div style="font-size: 10pt; margin-bottom: 10px;">
            <strong>Term of Sale:</strong> &nbsp;&nbsp;&nbsp;&nbsp;
            <strong style="text-decoration: underline;">{{ $subjectText }}</strong>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 8.8pt;">
            <thead>
                <tr style="background: #e5e7eb;">
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 8%; text-align: center;">QTY</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 8px; font-weight: 700; text-align: center;">Description of Goods</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 11%; text-align: center;">Unit Price<br>(Rs.)</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 13%; text-align: center;">Value Excluding<br>{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }}</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 8%; text-align: center;">Rate of<br>{{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 13%; text-align: center;">Total {{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }} Payable</th>
                    <th style="border: 1px solid #4b5563; padding: 6px 5px; font-weight: 700; width: 13%; text-align: center;">Value Including<br>{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }}</th>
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
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 8px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: right;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: right;">{{ number_format($rowExcl, 0) }}</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: right;">{{ number_format($rowTax, 0) }}</td>
                        <td style="border: 1px solid #6b7280; padding: 7px 6px; text-align: right; font-weight: 700;">{{ number_format($rowIncl, 0) }}</td>
                    </tr>
                @endforeach
                <tr style="font-weight: 700; font-size: 9.5pt;">
                    <td colspan="3" style="padding: 6px 8px; text-align: right; border: none;">TOTAL:</td>
                    <td style="border: 1px solid #4b5563; background: #f3f4f6; padding: 6px; text-align: right;">{{ number_format($grossTotal, 0) }}</td>
                    <td style="border: none;"></td>
                    <td style="border: 1px solid #4b5563; background: #f3f4f6; padding: 6px; text-align: right;">{{ number_format($effectiveTaxAmount, 0) }}</td>
                    <td style="border: 1px solid #4b5563; background: #f3f4f6; padding: 6px; text-align: right;">{{ number_format($grossTotal + $effectiveTaxAmount, 0) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: flex-end; margin-top: 72px;">
            <div style="position: relative; width: 220px; border-top: 1.5px dotted #111827; text-align: center; padding-top: 5px; font-size: 10pt; font-weight: 700;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>

    @elseif($docType === 'work_completion' || $docType === 'delivery_challan')
        <div style="text-align: right; font-size: 21pt; font-weight: 700; letter-spacing: 0.3px; margin-bottom: 14px;">
            {{ $docType === 'delivery_challan' ? 'DELIVERY CHALLAN' : 'WORK COMPLETION CERTIFICATE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 16px;">
            <div style="font-size: 11pt;">
                <div style="font-weight: 700;">To:</div>
                <div style="padding-left: 34px; margin-top: 2px;">{{ $customerName }},<br>{{ $customerAddress }}</div>
            </div>
            <table style="width: 260px; border-collapse: collapse; font-size: 10.5pt;">
                <tr>
                    <td style="border: 1px solid #9ca3af; background: #e5e7eb; font-weight: 700; padding: 5px 12px; width: 42%; text-align: right;">Dated:</td>
                    <td style="border: 1px solid #9ca3af; padding: 5px 12px; text-align: center;">{{ $bill->invoice_date ? \Carbon\Carbon::parse($bill->invoice_date)->format('d-F-Y') : now()->format('d-F-Y') }}</td>
                </tr>
            </table>
        </div>

        <div style="font-size: 11.5pt; font-weight: 700; font-style: italic; margin-bottom: 14px;">
            Subject: &nbsp; <span style="text-decoration: underline;">{{ $docType === 'delivery_challan' ? $subjectText : ($bill->milestone_description ?: 'Completion of Repair / Service Work') }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 11pt;">
            <thead>
                <tr style="background: #e5e7eb; border: 1px solid #9ca3af; border-bottom: 2px solid #1d4ed8;">
                    <th style="padding: 7px 8px; width: 10%; text-align: center; font-weight: 700; border-right: 1px solid #d1d5db;">S.#</th>
                    <th style="padding: 7px 10px; text-align: center; font-weight: 700; border-right: 1px solid #d1d5db;">{{ $docType === 'delivery_challan' ? 'Description of Items' : 'Description of Work' }}</th>
                    <th style="padding: 7px 8px; width: 16%; text-align: center; font-weight: 700;">Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1px solid #9ca3af; padding: 8px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; align-items: flex-start; margin-top: 86px; font-size: 10.5pt;">
            <div style="position: relative; width: 220px; border-top: 1.5px dotted #111827; text-align: center; padding-top: 5px; font-weight: 700;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                M/s. {{ $vendorName }}
            </div>
            <div style="width: 260px; border-top: 1.5px dotted #111827; text-align: center; padding-top: 5px;">
                <strong>{{ $docType === 'delivery_challan' ? 'Received By' : 'Authorized Representative' }}</strong><br>
                <span style="font-size: 9.5pt;">({{ $customerName }})</span>
            </div>
        </div>

    @else
        {{-- BILL / CASH MEMO or QUOTATION / ESTIMATE --}}
        <div style="text-align: right; font-size: 22pt; font-weight: 700; letter-spacing: 0.3px; margin-bottom: 14px;">
            {{ $isQuotation ? 'QUOTATION / ESTIMATE' : 'BILL / CASH MEMO' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; margin-bottom: 14px;">
            <div style="font-size: 11pt;">
                <div style="font-weight: 700;">To:</div>
                <div style="padding-left: 34px; margin-top: 2px;">{{ $customerName }},<br>{{ $customerAddress }}</div>
            </div>
            @if(!$isQuotation)
                <table style="width: 250px; border-collapse: collapse; font-size: 10.5pt;">
                    <tr>
                        <td style="border: 1px solid #9ca3af; background: #e5e7eb; font-weight: 700; padding: 4px 10px; text-align: right;">Invoice No:</td>
                        <td style="border: 1px solid #9ca3af; padding: 4px 10px; text-align: center; font-weight: 700;">{{ $bill->bill_number }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #9ca3af; background: #e5e7eb; font-weight: 700; padding: 4px 10px; text-align: right;">Vendor No:</td>
                        <td style="border: 1px solid #9ca3af; padding: 4px 10px; text-align: center;">{{ $vendorNo }}</td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid #9ca3af; background: #e5e7eb; font-weight: 700; padding: 4px 10px; text-align: right;">NTN No:</td>
                        <td style="border: 1px solid #9ca3af; padding: 4px 10px; text-align: center;">{{ $vendorNtn }}</td>
                    </tr>
                </table>
            @endif
        </div>

        <div style="font-size: 11.5pt; font-weight: 700; font-style: italic; margin-bottom: 14px;">
            Subject: &nbsp; <span style="text-decoration: underline;">{{ $subjectText }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 11pt;">
            <thead>
                <tr style="background: #e5e7eb; border: 1px solid #9ca3af; border-bottom: 2px solid #1d4ed8;">
                    <th style="padding: 7px 8px; width: 9%; text-align: center; font-weight: 700; border-right: 1px solid #d1d5db;">S.#</th>
                    <th style="padding: 7px 10px; text-align: center; font-weight: 700; border-right: 1px solid #d1d5db;">Description</th>
                    <th style="padding: 7px 8px; width: 12%; text-align: center; font-weight: 700; border-right: 1px solid #d1d5db;">Qty</th>
                    <th style="padding: 7px 10px; width: 15%; text-align: right; font-weight: 700; border-right: 1px solid #d1d5db;">Rate (Rs.)</th>
                    <th style="padding: 7px 10px; width: 17%; text-align: right; font-weight: 700;">Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1px solid #9ca3af; padding: 8px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px 10px; text-align: right;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1px solid #9ca3af; padding: 8px 10px; text-align: right;">{{ number_format($item['total_price'], 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="width: 280px; margin-left: auto; margin-top: 14px; font-size: 11.5pt;">
            @if($showTaxRow)
                <div style="display: flex; justify-content: space-between; padding: 3px 6px;">
                    <strong>Sub Total:</strong>
                    <strong>{{ number_format($grossTotal, 0) }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 3px 6px;">
                    <strong>Tax / {{ $taxLabelShort }}:</strong>
                    <strong>{{ number_format($effectiveTaxAmount, 0) }}</strong>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; padding: 6px; border-top: 1.5px solid #111827; border-bottom: 3px double #111827; background: #f3f4f6; font-weight: 700; font-size: 12.5pt;">
                <span>Grand Total:</span>
                <span>{{ number_format($effectiveGrandTotal, 0) }}</span>
            </div>
        </div>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: flex-end; margin-top: 66px;">
            <div style="position: relative; width: 220px; border-top: 1.5px dotted #111827; text-align: center; padding-top: 5px; font-size: 11pt; font-weight: 700;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>
    @endif
</div>
