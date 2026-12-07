<div class="tpl-hayah-v2" style="font-family: 'Eras Medium ITC', 'Eras ITC', 'Trebuchet MS', Arial, sans-serif; color: #111827; padding: 16px 34px 26px;">
    @if($docType === 'sindh_sales_tax_invoice' || $docType === 'sales_tax_invoice')
        <div style="text-align: center; font-family: 'Eras Demi ITC', 'Trebuchet MS', sans-serif; font-size: 18pt; font-weight: 700; letter-spacing: 1px; text-decoration: underline; margin-bottom: 14px;">
            {{ $docType === 'sales_tax_invoice' ? 'SALES TAX INVOICE' : 'SINDH SALES TAX INVOICE' }}
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11pt; margin-bottom: 10px;">
            <div>
                <strong style="font-family: 'Eras Demi ITC', sans-serif;">S. NO.</strong> &nbsp;
                <span style="border-bottom: 1.5px solid #000; padding: 0 18px; font-weight: 700;">{{ $bill->bill_number }}</span>
            </div>
            <div>
                <strong style="font-family: 'Eras Demi ITC', sans-serif;">DATE.</strong> &nbsp;
                <span style="border-bottom: 1.5px solid #000; padding: 0 24px; font-weight: 700;">{{ $invSlashDate }}</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; border: 2px dashed #000; padding: 10px 14px; font-size: 10.5pt; line-height: 1.75; margin-bottom: 12px;">
            <div style="border-right: 2px dashed #000; padding-right: 12px;">
                <div style="display: flex; justify-content: space-between; gap: 10px;">
                    <span>Name of Supplier's</span>
                    <strong style="font-family: 'Eras Demi ITC', sans-serif; text-align: right;">{{ $vendorName }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    <span>Address</span>
                    <div style="border-bottom: 1px solid #000; text-align: center; padding: 1px 4px;">{{ $vendorAddress }}</div>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 3px;">
                    <span>Telephone #.</span>
                    <strong style="font-family: 'Eras Demi ITC', sans-serif; border-bottom: 1px solid #000; flex: 1; text-align: center;">{{ $vendorPhone }}</strong>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 3px;">
                    <span>ST Registration #.</span>
                    <strong style="font-family: 'Eras Demi ITC', sans-serif;">{{ $docType === 'sales_tax_invoice' ? $vendorStrn : ($vendorSst ?: $vendorStrn) }}</strong>
                </div>
            </div>
            <div style="padding-left: 14px;">
                <div style="display: flex; justify-content: space-between; gap: 10px;">
                    <span>Name of Buyer's</span>
                    <strong style="font-family: 'Eras Demi ITC', sans-serif; text-align: right;">{{ $customerName }}</strong>
                </div>
                <div style="margin-top: 3px;">
                    <span>Address</span>
                    <div style="border-bottom: 1px solid #000; text-align: center; padding: 1px 4px;">{{ $customerAddress }}</div>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 3px;">
                    <span>Telephone #.</span>
                    <span style="border-bottom: 1px solid #000; flex: 1; text-align: center;">-</span>
                </div>
                <div style="display: flex; justify-content: space-between; gap: 10px; margin-top: 3px;">
                    <span>ST Registration #.</span>
                    <span style="flex: 1; text-align: center;">-</span>
                </div>
            </div>
        </div>

        <div style="display: flex; align-items: baseline; gap: 12px; margin-bottom: 10px;">
            <strong style="font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt;">Sale :</strong>
            <div style="flex: 1; border-bottom: 2px dashed #000; text-align: center; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt; font-weight: 700; text-transform: uppercase; padding-bottom: 2px;">
                {{ strtoupper($subjectText) }}
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10pt; border: 2px dashed #000;">
            <thead>
                <tr style="background: #e5e7eb; font-family: 'Eras Demi ITC', sans-serif;">
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 9%;">Quantity</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 8px; text-align: center;">Particular of Goods</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 11%;">Unit Price</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 13%;">Value Excluding<br>{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }}</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 11%;">Rate of {{ $docType === 'sales_tax_invoice' ? 'GST' : 'Sindh Sales Tax' }}<br>{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 13%;">Total {{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }} Payable</th>
                    <th style="border: 1.5px dashed #000; padding: 7px 6px; text-align: center; width: 13%;">Value including<br>{{ $docType === 'sales_tax_invoice' ? 'Sales Tax' : 'Sindh Sales Tax' }}</th>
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
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 8px;">{{ $item['name'] }}</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: right;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: right;">{{ number_format($rowExcl, 0) }}</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: center;">{{ rtrim(rtrim(number_format($effectiveTaxRate, 2), '0'), '.') }}%</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: right;">{{ number_format($rowTax, 0) }}</td>
                        <td style="border: 1.5px dashed #000; padding: 8px 6px; text-align: right; font-weight: 700;">{{ number_format($rowIncl, 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break" style="position: relative; width: 250px; margin-left: auto; margin-top: 28px; border: 2px dashed #000; height: 74px; padding: 8px 12px; font-family: 'Eras Demi ITC', sans-serif; font-size: 10.5pt;">
            @include('bills.partials.stamp_overlay', ['bottom' => -14, 'align' => 'center'])
            Signature:
        </div>

    @elseif($docType === 'work_completion' || $docType === 'delivery_challan')
        <div style="text-align: right; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt; margin-bottom: 16px;">
            <strong>Dated:-</strong> <span style="border-bottom: 1.5px solid #000; padding: 0 26px;">{{ $invDateStr }}</span>
        </div>

        <div style="border: 3px double #000; padding: 14px 18px; font-family: 'Eras Demi ITC', sans-serif; font-size: 12pt; margin-bottom: 20px;">
            {{ $customerName }}, {{ $customerAddress }}
        </div>

        <div style="text-align: center; font-family: 'Eras Demi ITC', sans-serif; font-size: 16pt; font-weight: 700; text-decoration: underline; margin-bottom: 16px;">
            {{ $docType === 'delivery_challan' ? 'DELIVERY CHALLAN' : 'WORK COMPLETION' }}
        </div>

        <p style="font-size: 10.8pt; font-weight: 600; margin-bottom: 14px;">
            {{ $docType === 'delivery_challan'
                ? 'This is to certify that the following items / stores have been delivered in good condition and satisfactory order.'
                : 'This is to certify that the following repair / service work has been completed and the item have been repaired satisfactorily.' }}
        </p>

        <table style="width: 100%; border-collapse: collapse; font-size: 10.8pt;">
            <thead>
                <tr style="font-family: 'Eras Demi ITC', sans-serif;">
                    <th style="border: 1.5px solid #000; padding: 8px; width: 10%; text-align: center;">S. #.</th>
                    <th style="border: 1.5px solid #000; padding: 8px 10px; text-align: center;">Items</th>
                    <th style="border: 1.5px solid #000; padding: 8px; width: 18%; text-align: center;">Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 9px 8px; text-align: center; font-weight: 700;">{{ $idx + 1 }}</td>
                        <td style="border: 1.5px solid #000; padding: 9px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1.5px solid #000; padding: 9px 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }} {{ ($item['unit'] && $item['unit'] !== 'Nos') ? $item['unit'] : '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: space-between; margin-top: 86px; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt; font-weight: 700; text-decoration: underline;">
            <span class="lh-stamp-wrap">
                @include('bills.partials.stamp_overlay', ['bottom' => -10, 'align' => 'left'])
                M/S. {{ strtoupper($vendorName) }}
            </span>
            <span>RECEIVING SIGNATURE</span>
        </div>

    @elseif($isQuotation)
        <div style="display: grid; grid-template-columns: 1.35fr 0.65fr; border: 3px double #000; margin-bottom: 20px;">
            <div style="border-right: 2px solid #000; padding: 14px 16px; font-family: 'Eras Demi ITC', sans-serif; font-size: 11.5pt; display: flex; align-items: center;">
                {{ $customerName }}, {{ $customerAddress }}
            </div>
            <div style="padding: 14px 16px; display: flex; align-items: center; justify-content: center; font-family: 'Eras Demi ITC', sans-serif; font-size: 18pt; font-weight: 700;">
                QUOTATION
            </div>
        </div>

        <div style="text-align: center; font-family: 'Eras Demi ITC', sans-serif; font-size: 14pt; font-weight: 700; text-decoration: underline; margin-bottom: 16px;">
            {{ $subjectText }}
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10.5pt;">
            <thead>
                <tr style="font-family: 'Eras Demi ITC', sans-serif;">
                    <th style="border: 1.5px solid #000; padding: 7px; width: 8%; text-align: center;">S. #.</th>
                    <th style="border: 1.5px solid #000; padding: 7px 10px; text-align: center;">Particulars of Items</th>
                    <th style="border: 1.5px solid #000; padding: 7px; width: 9%; text-align: center;">Qty</th>
                    <th style="border: 1.5px solid #000; padding: 7px; width: 13%; text-align: center;">Months / Unit</th>
                    <th style="border: 1.5px solid #000; padding: 7px; width: 12%; text-align: center;">Rate</th>
                    <th style="border: 1.5px solid #000; padding: 7px; width: 14%; text-align: center;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ $item['unit'] ?: '-' }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ number_format($item['total_price'], 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="orig-avoid-break" style="width: 320px; margin-left: auto; margin-top: 16px; border-collapse: collapse; border: 2px solid #000; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt;">
            <tr>
                <td style="border: 1.5px solid #000; padding: 5px 12px; text-align: center; font-weight: 700;">TOTAL AMOUNT</td>
                <td style="border: 1.5px solid #000; padding: 5px 14px; text-align: right; font-weight: 700;">{{ number_format($grossTotal, 0) }}</td>
            </tr>
            @if($showTaxRow)
                <tr>
                    <td style="border: 1.5px solid #000; padding: 5px 12px; text-align: center; font-weight: 700;">{{ $taxLabelShort }}</td>
                    <td style="border: 1.5px solid #000; padding: 5px 14px; text-align: right; font-weight: 700;">{{ number_format($effectiveTaxAmount, 0) }}</td>
                </tr>
            @endif
            <tr>
                <td style="border: 1.5px solid #000; padding: 5px 12px; text-align: center; font-weight: 700;">TOTAL AMOUNT</td>
                <td style="border: 1.5px solid #000; padding: 5px 14px; text-align: right; font-weight: 700;">{{ number_format($effectiveGrandTotal, 0) }}</td>
            </tr>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="margin-top: 64px; font-family: 'Eras Demi ITC', sans-serif; font-size: 11.5pt; font-weight: 700;">
            <span class="lh-stamp-wrap" style="text-decoration: underline;">
                @include('bills.partials.stamp_overlay', ['bottom' => -10, 'align' => 'left'])
                M/S. {{ strtoupper($vendorName) }}
            </span>
        </div>

    @else
        {{-- BILL / CASH MEMO --}}
        <div style="display: grid; grid-template-columns: 1.25fr 0.75fr; border: 3px double #000; margin-bottom: 16px;">
            <div style="border-right: 2px solid #000; padding: 12px 16px; font-family: 'Eras Demi ITC', sans-serif; font-size: 11.5pt; display: flex; align-items: center;">
                {{ $customerName }}, {{ $customerAddress }}
            </div>
            <div style="padding: 8px 14px; text-align: center; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt; line-height: 1.45;">
                <div>Bill #. {{ $bill->bill_number }}</div>
                <div>NTN #. {{ $vendorNtn }}</div>
                <div>Vendor #. {{ $vendorNo }}</div>
            </div>
        </div>

        <div style="text-align: center; font-family: 'Eras Demi ITC', sans-serif; margin-bottom: 14px;">
            <div style="font-size: 16.5pt; font-weight: 700; border-bottom: 2px solid #000; display: inline-block; padding: 0 18px 2px;">BILL / CASH MEMO</div>
            <div style="margin-top: 4px;">
                <span style="font-size: 13pt; font-weight: 700; border-bottom: 2px solid #000; display: inline-block; padding: 0 10px 2px; text-transform: uppercase;">{{ strtoupper($subjectText) }}</span>
            </div>
        </div>

        <table style="width: 100%; border-collapse: collapse; font-size: 10.5pt;">
            <thead>
                <tr style="font-family: 'Eras Demi ITC', sans-serif;">
                    <th style="border: 1.5px solid #000; padding: 7px 6px; width: 8%; text-align: center;">S. #.</th>
                    <th style="border: 1.5px solid #000; padding: 7px 10px; text-align: center;">Particulars of Items</th>
                    <th style="border: 1.5px solid #000; padding: 7px 6px; width: 12%; text-align: center;">Quantity</th>
                    <th style="border: 1.5px solid #000; padding: 7px 8px; width: 12%; text-align: center;">Rate</th>
                    <th style="border: 1.5px solid #000; padding: 7px 8px; width: 14%; text-align: center;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px 10px;">{{ $item['name'] }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ rtrim(rtrim(number_format($item['qty'], 2), '0'), '.') }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ number_format($item['unit_price'], 0) }}</td>
                        <td style="border: 1.5px solid #000; padding: 8px; text-align: center;">{{ number_format($item['total_price'], 0) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <table class="orig-avoid-break" style="width: 300px; margin-left: auto; margin-top: 16px; border-collapse: collapse; border: 2px solid #000; font-family: 'Eras Demi ITC', sans-serif; font-size: 11pt;">
            <tr>
                <td style="border: 1.5px solid #000; padding: 4px 12px; text-align: center; font-weight: 700;">AMOUNT</td>
                <td style="border: 1.5px solid #000; padding: 4px 14px; text-align: right; font-weight: 700;">{{ number_format($grossTotal, 0) }}</td>
            </tr>
            @if($showTaxRow)
                <tr>
                    <td style="border: 1.5px solid #000; padding: 4px 12px; text-align: center; font-weight: 700;">{{ $taxLabelShort }}</td>
                    <td style="border: 1.5px solid #000; padding: 4px 14px; text-align: right; font-weight: 700;">{{ number_format($effectiveTaxAmount, 0) }}</td>
                </tr>
            @endif
            <tr>
                <td style="border: 1.5px solid #000; padding: 4px 12px; text-align: center; font-weight: 700;">TOTAL AMOUNT</td>
                <td style="border: 1.5px solid #000; padding: 4px 14px; text-align: right; font-weight: 700;">{{ number_format($effectiveGrandTotal, 0) }}</td>
            </tr>
        </table>

        <div class="orig-avoid-break lh-sig-spaced-tall" style="margin-top: 56px; font-family: 'Eras Demi ITC', sans-serif; font-size: 11.5pt; font-weight: 700;">
            <span class="lh-stamp-wrap" style="text-decoration: underline;">
                @include('bills.partials.stamp_overlay', ['bottom' => -10, 'align' => 'left'])
                M/S. {{ strtoupper($vendorName) }}
            </span>
        </div>
    @endif
</div>
