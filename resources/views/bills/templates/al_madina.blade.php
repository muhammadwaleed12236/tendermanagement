<div class="tpl-al-madina-v2" style="font-family: Arial, Helvetica, sans-serif; color: #000000; padding: 16px 34px 26px;">
    @if($docType === 'sales_tax_invoice' || $docType === 'sindh_sales_tax_invoice')
        {{-- Follows Screenshot 1 + Sales Tax Font.jpeg Specification --}}
        <div style="text-align: center; font-size: 22pt; font-weight: 700; font-style: italic; letter-spacing: 0.8px; margin-bottom: 10px;">
            {{ $docType === 'sindh_sales_tax_invoice' ? 'SINDH SALES TAX INVOICE' : 'SALES TAX INVOICE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11.5pt; margin-bottom: 8px; gap: 12px;">
            <div>
                <strong>Serial No.</strong> &nbsp;
                <span style="border-bottom: 1.2px solid #000; padding: 0 18px; font-weight: 700;">{{ $bill->bill_number }}</span>
                &nbsp;&nbsp;
                <strong>Date.</strong> &nbsp;
                <span style="border-bottom: 1.2px solid #000; padding: 0 22px;">{{ $invSlashDate }}</span>
            </div>
            <div>
                <strong>Time of Supply</strong> &nbsp;
                <span style="border-bottom: 1.2px solid #000; display: inline-block; width: 110px;">&nbsp;</span>
            </div>
        </div>

        {{-- Double-bordered Supplier / Buyer Split --}}
        <div style="display: grid; grid-template-columns: 1fr 1fr; border: 3px double #000; padding: 8px 12px; font-size: 10.5pt; line-height: 1.55; margin-bottom: 8px;">
            <div style="border-right: 2px solid #000; padding-right: 12px;">
                <div style="display: flex; justify-content: space-between; gap: 8px;">
                    <span style="font-weight: 700;">Supplier's Name</span>
                    <strong style="text-align: center; flex: 1; border-bottom: 1px solid #000;">M/s. {{ $vendorName }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>Address</span>
                    <span style="text-align: center; flex: 1; border-bottom: 1px solid #000;">{{ $vendorAddress }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>Telephone #.</span>
                    <span style="text-align: center; flex: 1; border-bottom: 1px solid #000;">{{ $vendorPhone }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>{{ $docType === 'sindh_sales_tax_invoice' ? 'SST Registration #.' : 'ST Registration #.' }}</span>
                    <strong style="text-align: center; flex: 1;">{{ $docType === 'sindh_sales_tax_invoice' ? ($vendorSst ?: $vendorStrn) : $vendorStrn }}</strong>
                </div>
            </div>

            <div style="padding-left: 12px;">
                <div style="display: flex; justify-content: space-between; gap: 8px;">
                    <span style="font-weight: 700;">Buyer's Name</span>
                    <strong style="text-align: center; flex: 1;">{{ $customerName }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>Address</span>
                    <span style="text-align: center; flex: 1;">{{ $customerAddress }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>Telephone #.</span>
                    <span style="text-align: center; flex: 1; border-bottom: 1px solid #000;">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 8px; margin-top: 3px;">
                    <span>ST Registration #.</span>
                    <span style="text-align: center; flex: 1;">-</span>
                </div>
            </div>
        </div>

        <div style="font-size: 11pt; font-weight: 700; margin-bottom: 8px;">
            Term of Sale : &nbsp; <span style="border-bottom: 1.5px solid #000; display: inline-block; min-width: 320px;">{{ $subjectText }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt; border: 1.5px solid #000;">
            <thead>
                <tr>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 8%; text-align: center; font-weight: 700;">QTY</th>
                    <th style="border: 1px solid #000; padding: 6px 6px; text-align: center; font-weight: 700;">Description of Goods</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 10%; text-align: center; font-weight: 700;">Unit Price</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 11%; text-align: center; font-weight: 700;">Net Amount</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 12%; text-align: center; font-weight: 700;">Value<br>Excluding<br>Sales Tax</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 8%; text-align: center; font-weight: 700;">Rate of<br>Sales Tax</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 11%; text-align: center; font-weight: 700;">Total Sales<br>Tax<br>Payable</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 12%; text-align: center; font-weight: 700;">Value<br>Including<br>Sales Tax</th>
                </tr>
                <tr style="background: #d9d9d9; text-align: center; font-weight: 700; font-size: 9pt;">
                    <td style="border: 1px solid #000; padding: 2px;">1</td>
                    <td style="border: 1px solid #000; padding: 2px;">2</td>
                    <td style="border: 1px solid #000; padding: 2px;">3</td>
                    <td style="border: 1px solid #000; padding: 2px;">4</td>
                    <td style="border: 1px solid #000; padding: 2px;"></td>
                    <td style="border: 1px solid #000; padding: 2px;">5</td>
                    <td style="border: 1px solid #000; padding: 2px;">6</td>
                    <td style="border: 1px solid #000; padding: 2px;">7</td>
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
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                        <td style="border: 1px solid #000; padding: 10px 6px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: right;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: right;">{{ number_format($rowIncl, 0) }}</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: right; font-weight: 700;">{{ number_format($rowExcl, 0) }}</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: right; font-weight: 700;">{{ number_format($rowTax, 0) }}</td>
                        <td style="border: 1px solid #000; padding: 10px 4px; text-align: right; font-weight: 700;">{{ number_format($rowIncl, 0) }}</td>
                    </tr>
                @endforeach
                <tr style="background: #f8fafc; font-weight: 700;">
                    <td colspan="4" style="border: 1px solid #000; padding: 7px 8px; text-align: right;">TOTAL</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ number_format($grossTotal, 0) }}</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ number_format($effectiveTaxAmount, 0) }}</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ number_format($effectiveGrandTotal, 0) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced" style="margin-top: 26px;">
            <div style="position: relative; width: 270px; border: 1.2px solid #000; padding: 26px 14px 12px; font-size: 11pt;">
                @include('bills.partials.stamp_overlay', ['bottom' => 10, 'align' => 'center'])
                Signature: ___________________________
            </div>
        </div>

    @elseif($docType === 'delivery_challan' || $docType === 'work_completion')
        {{-- Follows Delivery Challan Font.jpeg & Work Completion Font.jpeg --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 14px;">
            <div>
                <div style="font-size: 17pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 13pt; color: #1f2937;">{{ $customerAddress }}</div>
            </div>
            <div style="font-size: 13pt;">
                <strong>Dated:-</strong> <span style="border-bottom: 1.5px solid #000; padding: 0 18px;">{{ $invDateStr }}</span>
            </div>
        </div>

        <div style="text-align: center; font-size: 21pt; font-weight: 700; border-bottom: 2px solid #000; padding-bottom: 5px; margin: 10px 0 14px;">
            {{ $docType === 'delivery_challan' ? 'DELIVERY CHALLAN' : 'WORK COMPLETION CERTIFICATE' }}
        </div>

        <div style="font-size: 14pt; font-weight: 700; margin-bottom: 12px;">
            Subject: &nbsp; <span style="text-decoration: underline;">{{ $subjectText }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; font-size: 13pt;">
            <thead>
                <tr style="background: #d9d9d9;">
                    <th style="border: 1.5px solid #000; padding: 7px 6px; width: 10%; text-align: center; font-weight: 700;">Sr. #</th>
                    <th style="border: 1.5px solid #000; padding: 7px 10px; text-align: left; font-weight: 700;">Description of Items</th>
                    <th style="border: 1.5px solid #000; padding: 7px 8px; width: 16%; text-align: center; font-weight: 700;">Qty</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 8px 6px; text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; margin-top: 76px; font-size: 13pt;">
            <div style="position: relative; width: 250px; border-top: 1.5px solid #000; text-align: center; padding-top: 6px;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                <strong>Delivered By:</strong><br>
                <span>{{ $vendorName }}</span>
            </div>
            <div style="width: 250px; border-top: 1.5px solid #000; text-align: center; padding-top: 6px;">
                <strong>Received By:</strong><br>
                <span style="font-size: 11.5pt;">Signature &amp; Stamp</span>
            </div>
        </div>

    @else
        {{-- BILL / CASH MEMO or QUOTATION --}}
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; gap: 16px;">
            <div>
                <div style="font-size: 16pt; font-weight: 700;">{{ $customerName }}</div>
                <div style="font-size: 12.5pt;">{{ $customerAddress }}</div>
            </div>
            <div style="font-size: 12.5pt; line-height: 1.5; text-align: left;">
                @if(!$isQuotation)
                    <div style="font-weight: 700;">Bill #. {{ $bill->bill_number }} &nbsp;/&nbsp; Vendor #. {{ $vendorNo }}</div>
                @else
                    <div style="font-weight: 700;">Ref #. QTN-{{ $bill->bill_number }}-0{{ $vendorNum ?? 1 }}</div>
                @endif
                <div>NTN #. {{ $vendorNtn }}</div>
                <div>Sale Tax #. {{ $taxInfo['mode'] === 'sst_15' ? ($vendorSst ?: $vendorStrn) : $vendorStrn }}</div>
            </div>
        </div>

        <div style="text-align: center; font-size: 22pt; font-weight: 700; letter-spacing: 0.5px; margin: 6px 0 12px; text-decoration: underline;">
            {{ $isQuotation ? 'QUOTATION' : 'BILL / CASH MEMO' }}
        </div>

        <div style="font-size: 14pt; font-weight: 700; margin-bottom: 12px;">
            Subject: &nbsp; <span style="text-decoration: underline;">{{ $subjectText }}</span>
        </div>

        <table style="width: 100%; border-collapse: collapse; border: 1.5px solid #000; font-size: 12.5pt;">
            <thead>
                <tr style="background: #111827; color: #ffffff;">
                    <th style="border: 1px solid #000; padding: 8px 6px; width: 8%; text-align: center;">Sr. #</th>
                    <th style="border: 1px solid #000; padding: 8px 10px; text-align: left;">Particulars / Description of Items</th>
                    <th style="border: 1px solid #000; padding: 8px 6px; width: 11%; text-align: center;">Qty</th>
                    <th style="border: 1px solid #000; padding: 8px 8px; width: 15%; text-align: right;">Unit Rate</th>
                    <th style="border: 1px solid #000; padding: 8px 8px; width: 17%; text-align: right;">Total (PKR)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1px solid #000; padding: 8px 6px; text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="border: 1px solid #000; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #000; padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="border: 1px solid #000; padding: 8px 8px; text-align: right;">{{ number_format($item['unit_price'], 2) }}</td>
                        <td style="border: 1px solid #000; padding: 8px 8px; text-align: right;">{{ number_format($item['total_price'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="orig-avoid-break" style="width: 340px; margin-left: auto; margin-top: 14px; border-collapse: collapse; font-size: 12.5pt;">
            @if($showTaxRow)
                <tr style="background: #f3f4f6;">
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: 700;">SUB TOTAL</td>
                    <td style="border: 1px solid #000; padding: 6px 10px; text-align: right; font-weight: 700;">PKR {{ number_format($grossTotal, 2) }}</td>
                </tr>
                <tr style="background: #f3f4f6;">
                    <td style="border: 1px solid #000; padding: 6px 10px; font-weight: 700;">SALES TAX {{ $taxInfo['mode'] === 'sst_15' ? 'SST' : 'GST' }} ({{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%)</td>
                    <td style="border: 1px solid #000; padding: 6px 10px; text-align: right; font-weight: 700;">PKR {{ number_format($effectiveTaxAmount, 2) }}</td>
                </tr>
            @endif
            <tr style="background: #111827; color: #ffffff;">
                <td style="border: 1px solid #000; padding: 8px 10px; font-weight: 700;">GRAND TOTAL</td>
                <td style="border: 1px solid #000; padding: 8px 10px; text-align: right; font-weight: 700;">PKR {{ number_format($effectiveGrandTotal, 2) }}</td>
            </tr>
        </table>

        <div class="orig-avoid-break lh-sig-spaced" style="display: flex; justify-content: flex-end; margin-top: 64px;">
            <div style="position: relative; width: 250px; border-top: 1.5px solid #000; text-align: center; padding-top: 6px; font-size: 14pt; font-weight: 700;">
                @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
                For {{ $vendorName }}
            </div>
        </div>
    @endif
</div>
