<div class="tpl-shaheen-v2" style="font-family: 'Lora', Georgia, serif; color: #111827; padding: 18px 38px 28px;">
    @if($docType === 'sindh_sales_tax_invoice' || $docType === 'sales_tax_invoice')
        <div style="font-size: 24pt; font-weight: 700; letter-spacing: 0.3px; padding-bottom: 8px; border-bottom: 1.5px solid #111827; margin-bottom: 16px;">
            {{ $docType === 'sales_tax_invoice' ? 'SALES TAX INVOICE' : 'SINDH SALES TAX INVOICE' }}
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 28px; padding-bottom: 16px; border-bottom: 1.5px solid #111827; margin-bottom: 18px;">
            <div style="border-right: 1.5px solid #111827; padding-right: 18px;">
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">SUPPLIER NAME</span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $vendorName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">Vendor # {{ $vendorNo }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">NTN: {{ $vendorNtn }} &nbsp;|&nbsp; STRN: {{ $vendorStrn }}</div>
                @if($vendorSst || $docType === 'sindh_sales_tax_invoice')
                    <div style="font-size: 10pt; line-height: 1.55;">SNTN: {{ $vendorSst ?: $vendorStrn }}</div>
                @endif
            </div>
            <div>
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">BUYER NAME</span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">{{ $customerAddress }}</div>
                @if($customerDept)
                    <div style="font-size: 10pt; line-height: 1.55;">{{ $customerDept }}</div>
                @endif
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="background: #e5e7eb; border-top: 1.5px solid #111827; border-bottom: 1.5px solid #111827; font-size: 10.5pt; font-weight: 700;">
                    <th style="padding: 8px 6px; text-align: center; width: 7%; border-right: 1px solid #cbd5e1;">Qty</th>
                    <th style="padding: 8px 8px; text-align: left; border-right: 1px solid #cbd5e1;">ITEM DESCRIPTION</th>
                    <th style="padding: 8px 6px; text-align: center; width: 10%; border-right: 1px solid #cbd5e1;">RATE</th>
                    <th style="padding: 8px 6px; text-align: right; width: 14%; border-right: 1px solid #cbd5e1;">VALUE<br>EXCL. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</th>
                    <th style="padding: 8px 6px; text-align: right; width: 12%; border-right: 1px solid #cbd5e1;">{{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}<br>({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%)</th>
                    <th style="padding: 8px 6px; text-align: right; width: 15%;">TOTAL<br>INCL. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $item)
                    @php
                        $rowExcl = $item['total_price'];
                        $rowTax = round($rowExcl * ($effectiveTaxRate / 100), 2);
                        $rowIncl = $rowExcl + $rowTax;
                    @endphp
                    <tr style="border-bottom: 1px solid #cbd5e1;">
                        <td style="padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="padding: 8px 8px;">{{ $item['name'] }}</td>
                        <td style="padding: 8px 6px; text-align: center;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="padding: 8px 6px; text-align: right;">{{ number_format($rowExcl, 0) }}</td>
                        <td style="padding: 8px 6px; text-align: right;">{{ number_format($rowTax, 0) }}</td>
                        <td style="padding: 8px 6px; text-align: right; font-weight: 700;">{{ number_format($rowIncl, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="width: 340px; margin-left: auto; margin-top: 16px; font-size: 11pt;">
            <div style="display: flex; justify-content: space-between; padding: 4px 10px;">
                <span>Subtotal Excl. {{ $docType === 'sales_tax_invoice' ? 'GST' : 'SST' }}:</span>
                <span>{{ number_format($grossTotal, 0) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 4px 10px;">
                <span>{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }} ({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%):</span>
                <span>{{ number_format($effectiveTaxAmount, 0) }}</span>
            </div>
            <div style="display: flex; justify-content: space-between; padding: 7px 10px; background: #e5e7eb; border-top: 1.5px solid #111827; border-bottom: 3px double #111827; font-weight: 700; font-size: 11.5pt;">
                <span>Amount Due:</span>
                <span>{{ number_format($effectiveGrandTotal, 0) }}</span>
            </div>
        </div>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: flex-end; margin-top: 76px;">
            <div style="position: relative; width: 240px; border-top: 1.5px solid #111827; text-align: center; padding-top: 6px; font-size: 11pt; font-weight: 700; font-style: italic;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>

    @elseif($docType === 'work_completion' || $docType === 'delivery_challan')
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 10px; border-bottom: 1.5px solid #111827; margin-bottom: 16px;">
            <div style="line-height: 1.05;">
                @if($docType === 'delivery_challan')
                    <div style="font-size: 24pt; font-weight: 700;">DELIVERY CHALLAN</div>
                @else
                    <div style="font-size: 24pt; font-weight: 700;">WORK</div>
                    <div style="font-size: 18pt; font-weight: 700; margin-top: 2px;">COMPLETION CERTIFICATE</div>
                @endif
            </div>
            <div style="font-size: 11pt; font-weight: 700;">
                Date: <span style="border-bottom: 1.5px solid #111827; padding: 0 24px;">{{ $invSlashDate }}</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 28px; padding-bottom: 16px; border-bottom: 1.5px solid #111827; margin-bottom: 18px;">
            <div style="border-right: 1.5px solid #111827; padding-right: 18px;">
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">ISSUED TO</span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">{{ $customerAddress }}</div>
                @if($customerDept)
                    <div style="font-size: 10pt; line-height: 1.55;">{{ $customerDept }}</div>
                @endif
            </div>
            <div>
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">ISSUED BY</span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $vendorName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">Vendor # {{ $vendorNo }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">NTN: {{ $vendorNtn }} &nbsp;|&nbsp; STRN: {{ $vendorStrn }}</div>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10.5pt;">
            <thead>
                <tr style="background: #e5e7eb; font-style: italic; font-weight: 700; font-size: 11pt;">
                    <th style="border: 1px solid #374151; padding: 8px; width: 10%; text-align: center;">S. #</th>
                    <th style="border: 1px solid #374151; padding: 8px 12px; text-align: center;">{{ $docType === 'delivery_challan' ? 'Description of Items' : 'Description of Work' }}</th>
                    <th style="border: 1px solid #374151; padding: 8px; width: 20%; text-align: center;">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1px solid #374151; padding: 8px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1px solid #374151; padding: 8px 12px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #374151; padding: 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align: center; font-style: italic; font-size: 12pt; margin: 28px 0 18px;">
            &ldquo;Your Satisfaction is Our Priority, Quality is Our Commitment.&rdquo;
        </div>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: space-between; margin-top: 66px; font-size: 11pt; font-weight: 700; font-style: italic;">
            <div style="position: relative; width: 230px; border-top: 1.5px solid #111827; text-align: center; padding-top: 6px;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                {{ $vendorName }}
            </div>
            <div style="width: 230px; border-top: 1.5px solid #111827; text-align: center; padding-top: 6px;">
                Received by
            </div>
        </div>

    @else
        {{-- INVOICE or QUOTATION --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-end; gap: 16px; padding-bottom: 8px; border-bottom: 1.5px solid #111827; margin-bottom: 16px;">
            <div style="font-size: 24pt; font-weight: 700; line-height: 1;">
                {{ $isQuotation ? 'QUOTATION' : 'INVOICE' }}
            </div>
            @if(!$isQuotation)
                <div style="font-size: 11pt; font-weight: 700;">
                    Bill #: <span style="border-bottom: 1.5px solid #111827; padding: 0 22px;">{{ $bill->bill_number }}</span>
                </div>
            @else
                <div style="font-size: 10pt; font-weight: 700; color: #374151;">
                    Ref: QTN-{{ $bill->bill_number }}-0{{ $vendorNum ?? 1 }} &nbsp;|&nbsp; Date: {{ $invSlashDate }}
                </div>
            @endif
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 28px; padding-bottom: 16px; border-bottom: 1.5px solid #111827; margin-bottom: 18px;">
            <div style="border-right: 1.5px solid #111827; padding-right: 18px;">
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">
                    {{ $isQuotation ? 'ISSUED TO' : 'BILLED TO' }}
                </span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">{{ $customerAddress }}</div>
                @if($customerDept)
                    <div style="font-size: 10pt; line-height: 1.55;">{{ $customerDept }}</div>
                @endif
            </div>
            <div>
                <span style="display: inline-block; background: #e5e7eb; padding: 3px 12px; border-radius: 4px; font-size: 10pt; font-weight: 700; margin-bottom: 8px;">SENT BY</span>
                <div style="font-size: 11pt; font-weight: 700;">{{ $vendorName }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">Vendor # {{ $vendorNo }}</div>
                <div style="font-size: 10pt; line-height: 1.55;">NTN: {{ $vendorNtn }} &nbsp;|&nbsp; STRN: {{ $vendorStrn }}</div>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="background: #e5e7eb; border-top: 1.5px solid #111827; border-bottom: 1.5px solid #111827; font-size: 10.5pt; font-weight: 700;">
                    <th style="padding: 8px 6px; width: 8%; text-align: center; border-right: 1px solid #cbd5e1;">S. #</th>
                    <th style="padding: 8px 10px; text-align: left; border-right: 1px solid #cbd5e1;">ITEM DESCRIPTION</th>
                    <th style="padding: 8px 6px; width: 16%; text-align: center; border-right: 1px solid #cbd5e1;">QUANTITY</th>
                    <th style="padding: 8px 6px; width: 14%; text-align: center; border-right: 1px solid #cbd5e1;">RATE</th>
                    <th style="padding: 8px 8px; width: 15%; text-align: right;">TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr style="border-bottom: 1px solid #cbd5e1;">
                        <td style="padding: 8px 6px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ $item['unit'] }}</td>
                        <td style="padding: 8px 6px; text-align: center;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="padding: 8px 8px; text-align: right;">{{ number_format($item['total_price'], 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="width: 320px; margin-left: auto; margin-top: 14px; font-size: 11pt;">
            @if($showTaxRow)
                <div style="display: flex; justify-content: space-between; padding: 4px 10px;">
                    <span>Subtotal:</span>
                    <span>{{ number_format($grossTotal, 0) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding: 4px 10px;">
                    <span>Tax ({{ $taxLabelShort }}):</span>
                    <span>{{ number_format($effectiveTaxAmount, 0) }}</span>
                </div>
            @endif
            <div style="display: flex; justify-content: space-between; padding: 7px 10px; background: #e5e7eb; border-top: 1.5px solid #111827; border-bottom: 3px double #111827; font-weight: 700; font-size: 11.5pt;">
                <span>Amount Due:</span>
                <span>{{ number_format($effectiveGrandTotal, 0) }}</span>
            </div>
        </div>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: space-between; align-items: flex-end; gap: 24px; margin-top: 32px;">
            @if($isQuotation)
                <div style="flex: 1; max-width: 380px; border: 1px solid #9ca3af; border-radius: 6px; overflow: hidden; font-size: 9.5pt;">
                    <div style="background: #e5e7eb; padding: 5px 12px; font-weight: 700; font-size: 10.5pt;">Terms &amp; Conditions</div>
                    <div style="padding: 8px 14px; line-height: 1.55;">
                        @if($company && $company->default_terms)
                            <div style="white-space: pre-line;">{{ $company->default_terms }}</div>
                        @else
                            <ol style="margin: 0; padding-left: 16px;">
                                <li>Prices are inclusive of all applicable taxes.</li>
                                <li>Payment Terms: 30 Days.</li>
                                <li>Validity: 30 Days from the date of Quotation.</li>
                                <li>Delivery: As per agreement.</li>
                            </ol>
                        @endif
                    </div>
                </div>
            @else
                <div></div>
            @endif

            <div style="position: relative; width: 230px; border-top: 1.5px solid #111827; text-align: center; padding-top: 6px; font-size: 11pt; font-weight: 700; font-style: italic;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>
    @endif
</div>
