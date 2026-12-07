@php
    $billingPeriod = \App\Services\CompanyTemplateResolver::billingPeriodLabel($bill);
    $billItems = $bill->items ?? collect();
    $hasPolColumns = $billItems->contains(fn ($it) => !empty($it->item_date) || !empty($it->vehicle_type) || !empty($it->vehicle_no) || !empty($it->fuel_type));
@endphp

<div class="tpl-gasoline" style="font-family: Arial, Helvetica, sans-serif; color: #000000; padding: 16px 28px 24px;">
    <div style="text-align: center; margin-bottom: 14px;">
        <div style="font-size: 18pt; font-weight: 700; text-decoration: underline; letter-spacing: 0.4px;">
            BILL / INVOICE
        </div>
        <div style="display: inline-block; margin-top: 6px; padding: 4px 16px; border: 1.2px solid #9ca3af; border-radius: 6px; font-size: 11.5pt; font-weight: 700;">
            {{ $billingPeriod }}
        </div>
    </div>

    <div style="margin-bottom: 10px;">
        <div style="font-size: 12pt; font-weight: 800; margin-bottom: 4px;">VENDOR #. {{ $vendorNo }} ({{ $bill->vendor_type ?: 'AGPR' }})</div>
        <table style="width: 240px; border-collapse: collapse; font-size: 10.5pt;">
            <tr>
                <td style="border: 1.2px solid #000; background: #f3f4f6; padding: 4px 10px; font-weight: 700; width: 42%;">NTN #.</td>
                <td style="border: 1.2px solid #000; padding: 4px 10px; font-weight: 700;">{{ $vendorNtn }}</td>
            </tr>
        </table>
    </div>

    <div style="display: grid; grid-template-columns: 0.8fr 1fr 2fr; gap: 14px; font-size: 10.5pt; font-weight: 700; margin-bottom: 12px; align-items: end;">
        <div>
            Bill No. <span style="border-bottom: 1.2px solid #000; padding: 0 14px; font-weight: 800;">{{ $bill->bill_number }}</span>
        </div>
        <div>
            Cost Centre: <span style="border-bottom: 1.2px solid #000; padding: 0 12px; font-weight: 800;">{{ $bill->cost_center ?: ($bill->department?->code ?: '-') }}</span>
        </div>
        <div>
            Organization Name: <span style="border-bottom: 1.2px solid #000; padding: 0 8px;">{{ $customerName }}</span>
        </div>
    </div>

    @if($hasPolColumns)
        @php
            $totalAmount = 0;
            $totalQty = 0;
            $totalOil = 0;
            $totalBrakeOil = 0;
            $totalAccessories = 0;
        @endphp
        <table class="gs-table" style="width: 100%; border-collapse: collapse; font-size: 9.5pt;">
            <thead>
                <tr style="background: #e5e7eb; font-weight: 700;">
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 9%;">Date</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 11%;">Vehicle #</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 10%;">Amount</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 10%;">Qty In Ltr.</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 9%;">Rate</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 10%;">Premier<br>Rate Per Ltr.</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 10%;">Diesel<br>Rate Per Ltr.</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 7%;">Oil</th>
                    <th style="border: 1px solid #000; padding: 6px 4px; width: 8%;">Brake Oil</th>
                    <th style="border: 1px solid #000; padding: 6px 4px;">Accessories<br><span style="font-size:7.5pt;font-weight:400;">(Oil Filter, Air Filter, Diesel Filter)</span></th>
                </tr>
            </thead>
            <tbody>
                @foreach($billItems as $bi)
                    @php
                        $rowAmt = (float) $bi->total_price;
                        $rowQty = (float) $bi->quantity;
                        $rowOil = (float) ($bi->oil_amount ?? 0);
                        $rowBrake = (float) ($bi->brake_oil_amount ?? 0);
                        $rowAcc = (float) ($bi->accessories_amount ?? 0);

                        $totalAmount += $rowAmt;
                        $totalQty += $rowQty;
                        $totalOil += $rowOil;
                        $totalBrakeOil += $rowBrake;
                        $totalAccessories += $rowAcc;

                        $vehLabel = trim(implode(' ', array_filter([$bi->vehicle_type !== 'Vehicle #' ? $bi->vehicle_type : '', $bi->vehicle_no ?: '']))) ?: $bi->item_name;
                    @endphp
                    <tr>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: center; white-space: nowrap;">{{ $bi->item_date ? $bi->item_date->format('d-m-y') : $invDateStr }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: center; font-weight: 700;">{{ $vehLabel }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right; font-weight: 700;">{{ number_format($rowAmt, 0) }}/-</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: center;">{{ number_format($rowQty, 3) }} Ltrs.</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ number_format((float) $bi->unit_price, 2) }}/-</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ $bi->premier_rate !== null ? number_format((float) $bi->premier_rate, 2) . '/-' : '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ $bi->diesel_rate !== null ? number_format((float) $bi->diesel_rate, 2) . '/-' : '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ $rowOil > 0 ? number_format($rowOil, 0) . '/-' : '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ $rowBrake > 0 ? number_format($rowBrake, 0) . '/-' : '-' }}</td>
                        <td style="border: 1px solid #000; padding: 6px 4px; text-align: right;">{{ $rowAcc > 0 ? number_format($rowAcc, 0) . '/-' : '-' }}</td>
                    </tr>
                @endforeach
                <tr style="background: #f3f4f6; font-weight: 800;">
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">TOTAL</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">-</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ number_format($totalAmount, 0) }}/-</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">{{ number_format($totalQty, 3) }} Ltrs.</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">-</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">-</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: center;">-</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ $totalOil > 0 ? number_format($totalOil, 0) . '/-' : '-' }}</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ $totalBrakeOil > 0 ? number_format($totalBrakeOil, 0) . '/-' : '-' }}</td>
                    <td style="border: 1px solid #000; padding: 7px 4px; text-align: right;">{{ $totalAccessories > 0 ? number_format($totalAccessories, 0) . '/-' : '-' }}</td>
                </tr>
            </tbody>
        </table>
    @else
        {{-- Legacy non-POL item rows fallback strictly without GST/SST/Deductions --}}
        <table class="gs-table" style="width: 100%; border-collapse: collapse; font-size: 10pt;">
            <thead>
                <tr style="background: #e5e7eb; font-weight: 700;">
                    <th style="border: 1px solid #000; padding: 6px; width: 7%;">S.#</th>
                    <th style="border: 1px solid #000; padding: 6px; width: 12%;">Date</th>
                    <th style="border: 1px solid #000; padding: 6px; text-align: left;">Fuel / Item Description (Petrol / Diesel / CNG / Oil)</th>
                    <th style="border: 1px solid #000; padding: 6px; width: 14%;">Qty In Ltr.</th>
                    <th style="border: 1px solid #000; padding: 6px; width: 14%;">Rate</th>
                    <th style="border: 1px solid #000; padding: 6px; width: 16%;">Amount (Rs.)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $idx => $item)
                    <tr>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $idx + 1 }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ $invDateStr }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: left; font-weight: 600;">{{ $item['name'] }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: center;">{{ number_format($item['qty'], 3) }} {{ $item['unit'] }}</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: right;">{{ number_format($item['unit_price'], 2) }}/-</td>
                        <td style="border: 1px solid #000; padding: 6px; text-align: right; font-weight: 700;">{{ number_format($item['total_price'], 0) }}/-</td>
                    </tr>
                @endforeach
                <tr style="font-weight: 800; background: #f3f4f6;">
                    <td colspan="3" style="border: 1px solid #000; padding: 7px; text-align: right;">TOTAL</td>
                    <td style="border: 1px solid #000; padding: 7px; text-align: center;">{{ number_format(collect($items)->sum('qty'), 3) }} Ltrs.</td>
                    <td style="border: 1px solid #000; padding: 7px; text-align: center;">-</td>
                    <td style="border: 1px solid #000; padding: 7px; text-align: right;">{{ number_format($grossTotal, 0) }}/-</td>
                </tr>
            </tbody>
        </table>
    @endif

    {{-- Total Amount Notice strictly without GST / SST / Deductions --}}
    <div class="orig-avoid-break" style="margin-top: 14px; display: flex; justify-content: space-between; align-items: center; border-top: 1.5px solid #000; border-bottom: 1.5px solid #000; padding: 8px 4px; font-size: 11pt;">
        <div><strong>Amount in Words:</strong> {{ \App\Services\CompanyTemplateResolver::amountToWords($grossTotal) }}</div>
        <div style="font-size: 13pt; font-weight: 800;">NET PAYABLE: PKR {{ number_format($grossTotal, 2) }}/-</div>
    </div>

    <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: flex-end; margin-top: 64px; font-size: 11pt; font-weight: 700;">
        <div style="position: relative; width: 280px; border-top: 1.5px solid #000; text-align: center; padding-top: 6px;">
            @include('bills.partials.stamp_overlay', ['bottom' => 14, 'align' => 'center'])
            FOR {{ strtoupper($vendorName) }}<br>
            <span style="font-size: 9.5pt; font-weight: 600;">PROPRIETOR</span>
        </div>
    </div>
</div>
