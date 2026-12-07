<div class="tpl-rizwan-v2" style="font-family: 'Poppins', Arial, sans-serif; color: #111827; padding: 20px 38px 28px;">
    @if($docType === 'sindh_sales_tax_invoice' || $docType === 'sales_tax_invoice')
        <div style="text-align: right; font-size: 18pt; font-weight: 300; letter-spacing: 3px; text-transform: uppercase; padding-bottom: 10px; border-bottom: 1.5px solid #111827; margin-bottom: 20px;">
            {{ $docType === 'sales_tax_invoice' ? 'SALES TAX INVOICE' : 'SINDH SALES TAX INVOICE' }}
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 18px; margin-bottom: 24px;">
            <div style="border: 1.2px solid #374151; border-radius: 7px; overflow: hidden;">
                <div style="background: #f1f5f9; border-bottom: 1px solid #cbd5e1; padding: 7px 14px; font-size: 10pt; font-weight: 700;">
                    Service Provider (Registered with {{ $docType === 'sales_tax_invoice' ? 'FBR' : 'SRB' }})
                </div>
                <div style="padding: 10px 14px; font-size: 9.5pt; line-height: 1.85;">
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Name:</strong><span>M/S. {{ strtoupper($vendorName) }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Address:</strong><span>{{ $vendorAddress }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Cell #:</strong><span>{{ $vendorPhone }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">NTN #:</strong><span>{{ $vendorNtn }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">{{ $docType === 'sales_tax_invoice' ? 'STRN #:' : 'SSTR #:' }}</strong><span style="font-weight: 700;">{{ $docType === 'sales_tax_invoice' ? $vendorStrn : ($vendorSst ?: $vendorNtn) }}</span></div>
                </div>
            </div>

            <div style="border: 1.2px solid #374151; border-radius: 7px; overflow: hidden;">
                <div style="background: #f1f5f9; border-bottom: 1px solid #cbd5e1; padding: 7px 14px; font-size: 10pt; font-weight: 700;">
                    Buyer / Recipient
                </div>
                <div style="padding: 10px 14px; font-size: 9.5pt; line-height: 1.85;">
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Name:</strong><span>{{ $customerName }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Address:</strong><span>{{ $customerAddress }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">Phone #:</strong><span>{{ $vendorPhone }}</span></div>
                    <div style="display: grid; grid-template-columns: 90px 1fr;"><strong style="font-weight: 600;">NTN #:</strong><span>-</span></div>
                </div>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 9.5pt;">
            <thead>
                <tr style="border-top: 1.2px solid #111827; border-bottom: 1.2px solid #111827; font-size: 8pt; font-weight: 600; text-transform: uppercase;">
                    <th style="padding: 8px 6px; text-align: center; width: 7%;">QTY</th>
                    <th style="padding: 8px 8px; text-align: left;">ITEM<br>DESCRIPTION</th>
                    <th style="padding: 8px 6px; text-align: right; width: 11%;">RATE</th>
                    <th style="padding: 8px 6px; text-align: right; width: 13%;">VALUE<br>EXCL. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</th>
                    <th style="padding: 8px 6px; text-align: center; width: 15%;">RATE SERVICE<br>SALES TAX</th>
                    <th style="padding: 8px 6px; text-align: right; width: 12%;">{{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}<br>AMOUNT</th>
                    <th style="padding: 8px 6px; text-align: right; width: 13%;">TOTAL<br>INCL. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $rowExcl = $item['total_price'];
                        $rowTax = round($rowExcl * ($effectiveTaxRate / 100), 2);
                        $rowIncl = $rowExcl + $rowTax;
                    @endphp
                    <tr style="border-bottom: 1px solid #d1d5db;">
                        <td style="padding: 9px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="padding: 9px 8px;">{{ $item['name'] }}</td>
                        <td style="padding: 9px 6px; text-align: right;">{{ number_format($item['unit_price'], 2) }}</td>
                        <td style="padding: 9px 6px; text-align: right;">{{ number_format($rowExcl, 2) }}</td>
                        <td style="padding: 9px 6px; text-align: center; font-weight: 700;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                        <td style="padding: 9px 6px; text-align: right;">{{ number_format($rowTax, 2) }}</td>
                        <td style="padding: 9px 6px; text-align: right; font-weight: 700;">{{ number_format($rowIncl, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="display: grid; grid-template-columns: repeat(3, 1fr); text-align: center; padding: 18px 10px 14px; border-bottom: 3px double #111827; margin-top: 8px;">
            <div>
                <div style="font-size: 13pt; font-weight: 700;">Rs {{ number_format($grossTotal, 2) }}</div>
                <div style="font-size: 10pt; color: #374151;">Subtotal Excl. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</div>
            </div>
            <div>
                <div style="font-size: 13pt; font-weight: 700;">Rs {{ number_format($effectiveTaxAmount, 2) }}</div>
                <div style="font-size: 10pt; color: #374151;">{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }} ({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%)</div>
            </div>
            <div>
                <div style="font-size: 13pt; font-weight: 700;">Rs {{ number_format($effectiveGrandTotal, 2) }}</div>
                <div style="font-size: 10pt; color: #374151;">Amount Due</div>
            </div>
        </div>

        <div class="orig-avoid-break lh-sig-spaced-rz" style="margin-top: 52px;">
            <div style="position: relative; width: 250px; border: 1.2px dashed #4b5563; border-radius: 8px; padding: 12px 18px; text-align: center;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 8pt; font-weight: 700; letter-spacing: 0.6px; margin-bottom: 34px;">FOR STAMP</div>
                <div style="border-top: 1px solid #111827; padding-top: 5px; font-size: 10.5pt; font-weight: 700;">M/S. {{ strtoupper($vendorName) }}</div>
                <div style="font-size: 7.5pt; letter-spacing: 0.6px; color: #374151;">AUTHORIZED SIGNATURE</div>
            </div>
        </div>

    @elseif($docType === 'work_completion' || $docType === 'delivery_challan')
        <div style="text-align: right; font-size: 18pt; font-weight: 300; letter-spacing: 3px; text-transform: uppercase; padding-bottom: 10px; border-bottom: 1.5px solid #111827; margin-bottom: 18px;">
            {{ $docType === 'delivery_challan' ? 'DELIVERY CHALLAN' : 'WORK COMPLETION CERTIFICATE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 20px; padding-bottom: 18px; border-bottom: 1px solid #111827; margin-bottom: 16px;">
            <div style="font-size: 12pt; font-weight: 700;">
                {{ $customerName }}{{ $customerAddress ? ', ' . $customerAddress : '' }}
            </div>
            <div style="width: 240px; border-top: 1px solid #111827; border-bottom: 1.5px solid #111827; padding: 6px 2px; display: flex; justify-content: space-between; font-size: 10.5pt;">
                <span>Date</span>
                <strong style="font-weight: 600;">{{ $invDateStr }}</strong>
            </div>
        </div>

        <div style="font-size: 10.5pt; margin-bottom: 16px;">
            <span style="font-size: 9pt; font-weight: 600; letter-spacing: 1px; margin-right: 14px;">SUBJECT</span>
            <strong style="font-weight: 700;">{{ $docType === 'delivery_challan' ? $subjectText : ($bill->milestone_description ?: 'Work Completion Certificate') }}{{ $bill->cost_center ? ' — Vehicle # ' . $bill->cost_center : '' }}</strong>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="border-top: 1.2px solid #111827; border-bottom: 1.2px solid #111827; font-size: 8.5pt; font-weight: 600; letter-spacing: 0.4px; text-transform: uppercase;">
                    <th style="padding: 8px 6px; width: 9%; text-align: left;">S. #.</th>
                    <th style="padding: 8px 6px; text-align: left;">{{ $docType === 'delivery_challan' ? 'DESCRIPTION OF ITEMS' : 'DESCRIPTION OF WORK' }}</th>
                    <th style="padding: 8px 6px; width: 16%; text-align: center;">QUANTITY</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr style="border-bottom: 1px solid #d1d5db;">
                        <td style="padding: 9px 6px;">{{ sprintf('%02d', $idx + 1) }}</td>
                        <td style="padding: 9px 6px;">{{ $item['name'] }}</td>
                        <td style="padding: 9px 6px; text-align: center; font-weight: 700;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; gap: 24px; margin-top: 86px;">
            <div style="position: relative; width: 255px; border: 1.2px dashed #4b5563; border-radius: 8px; padding: 12px 18px; text-align: center;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 8pt; font-weight: 700; letter-spacing: 0.6px; margin-bottom: 36px;">FOR STAMP</div>
                <div style="border-top: 1px solid #111827; padding-top: 5px; font-size: 10.5pt; font-weight: 700;">M/S. {{ strtoupper($vendorName) }}</div>
                <div style="font-size: 7.5pt; letter-spacing: 0.6px; color: #374151;">AUTHORIZED SIGNATURE</div>
            </div>
            <div style="width: 255px; border: 1.2px dashed #4b5563; border-radius: 8px; padding: 12px 18px; text-align: center;">
                <div style="font-size: 8pt; font-weight: 700; letter-spacing: 0.6px; margin-bottom: 36px;">CHECKED BY</div>
                <div style="border-top: 1px solid #111827; padding-top: 5px; font-size: 10.5pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 7.5pt; letter-spacing: 0.6px; color: #374151;">AUTHORIZED SIGNATURE</div>
            </div>
        </div>

    @else
        {{-- MINIMAL INVOICE or QUOTATION --}}
        <div style="text-align: right; font-size: 26pt; font-weight: 300; letter-spacing: 4px; text-transform: uppercase; padding-bottom: 10px; border-bottom: 1.5px solid #111827; margin-bottom: 22px;">
            {{ $isQuotation ? 'QUOTATION' : 'INVOICE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 24px; margin-bottom: 24px;">
            <div>
                <div style="font-size: 8pt; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px;">
                    {{ $isQuotation ? 'QUOTATION TO' : 'INVOICE TO' }}
                </div>
                <div style="font-size: 12pt; font-weight: 700;">{{ $customerName }}{{ $customerAddress ? ', ' . $customerAddress : '' }}</div>
            </div>
            <table style="width: 265px; border-collapse: collapse; font-size: 10.5pt;">
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 5px 4px;">{{ $isQuotation ? 'Quotation #.' : 'Bill #' }}</td>
                    <td style="padding: 5px 4px; text-align: right; font-weight: 700;">{{ $bill->bill_number }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 5px 4px;">Vendor #</td>
                    <td style="padding: 5px 4px; text-align: right; font-weight: 700;">{{ $vendorNo }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 5px 4px;">NTN #</td>
                    <td style="padding: 5px 4px; text-align: right; font-weight: 700;">{{ $vendorNtn }}</td>
                </tr>
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 5px 4px;">Vehicle #</td>
                    <td style="padding: 5px 4px; text-align: right; font-weight: 700;">{{ $bill->cost_center ?: '-' }}</td>
                </tr>
            </table>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="border-top: 1.2px solid #111827; border-bottom: 1.2px solid #111827; font-size: 9pt; font-weight: 600; letter-spacing: 0.4px; text-transform: uppercase;">
                    <th style="padding: 8px 6px; width: 8%; text-align: left;">S. #.</th>
                    <th style="padding: 8px 6px; text-align: left;">ITEM DESCRIPTION</th>
                    <th style="padding: 8px 6px; width: 10%; text-align: right;">QTY</th>
                    <th style="padding: 8px 6px; width: 16%; text-align: right;">PRICE (Rs)</th>
                    <th style="padding: 8px 6px; width: 17%; text-align: right;">TOTAL (Rs)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr style="border-bottom: 1px solid #e5e7eb;">
                        <td style="padding: 9px 6px;">{{ sprintf('%02d', $idx + 1) }}</td>
                        <td style="padding: 9px 6px;">{{ $item['name'] }}</td>
                        <td style="padding: 9px 6px; text-align: right;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="padding: 9px 6px; text-align: right;">{{ number_format($item['unit_price'], 2) }}</td>
                        <td style="padding: 9px 6px; text-align: right; font-weight: 700;">{{ number_format($item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="width: 300px; margin-left: auto; margin-top: 16px; font-size: 10.5pt;">
            @if($showTaxRow)
                <div style="display: flex; justify-content: space-between; padding: 4px 2px;">
                    <span>Subtotal</span>
                    <span>Rs {{ number_format($grossTotal, 2) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 4px 2px 10px;">
                    <span>Tax ({{ $taxLabelShort }})</span>
                    <span>Rs {{ number_format($effectiveTaxAmount, 2) }}</span>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; padding: 8px 2px; border-top: 1.5px solid #111827; border-bottom: 3px double #111827; font-size: 13pt; font-weight: 700;">
                <span>TOTAL</span>
                <span>Rs {{ number_format($effectiveGrandTotal, 2) }}</span>
            </div>
        </div>

        <div class="orig-avoid-break lh-sig-spaced-rz" style="margin-top: 40px;">
            <div style="position: relative; width: 250px; border: 1.2px dashed #4b5563; border-radius: 8px; padding: 12px 18px; text-align: center;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <div style="font-size: 8pt; font-weight: 700; letter-spacing: 0.6px; margin-bottom: 34px;">FOR STAMP</div>
                <div style="border-top: 1px solid #111827; padding-top: 5px; font-size: 10.5pt; font-weight: 700;">M/S. {{ strtoupper($vendorName) }}</div>
                <div style="font-size: 7.5pt; letter-spacing: 0.6px; color: #374151;">AUTHORIZED SIGNATURE</div>
            </div>
        </div>
    @endif
</div>
