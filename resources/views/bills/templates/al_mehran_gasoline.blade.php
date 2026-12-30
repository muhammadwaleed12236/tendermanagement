@php
    use App\Services\CompanyTemplateResolver;

    $billItems = $bill->items ?? collect();
    $itemDates = $billItems
        ->pluck('item_date')
        ->filter()
        ->map(fn ($d) => $d instanceof \Carbon\Carbon ? $d : \Carbon\Carbon::parse($d))
        ->sort();

    if ($itemDates->isEmpty()) {
        $billingPeriod = 'Bill for the Month of ____________________';
    } else {
        $firstPeriod = $itemDates->first()->format('F-Y');
        $lastPeriod = $itemDates->last()->format('F-Y');
        $billingPeriod = $firstPeriod === $lastPeriod
            ? 'Bill for the Month of ' . $firstPeriod
            : 'Bill for the Month of ' . $firstPeriod . ' to ' . $lastPeriod;
    }

    $polTableType = $bill->pol_table_type ?: (
        $billItems->contains(fn ($it) => !empty($it->lubricant_text) || !empty($it->qty_label))
            ? 'table_03'
            : ($billItems->contains(fn ($it) => !empty($it->vehicle_no)) ? 'table_02' : 'table_01')
    );
    $polColHeader = $bill->pol_col_header ?: ($polTableType === 'table_03' ? 'Type' : 'Accessories');
    $hasCngColumn = $billItems->contains(fn ($it) => ($it->cng_rate !== null && (float) $it->cng_rate > 0) || $it->fuel_type === 'CNG');
    $displayNetPayable = CompanyTemplateResolver::roundPayable((float) $grossTotal);

    $distinctVTypes = $billItems->pluck('vehicle_type')->filter()->unique()->values();
    $vehColHeader = ($distinctVTypes->count() === 1 && $distinctVTypes[0] !== '')
        ? $distinctVTypes[0]
        : 'Vehicle #';

    $vName = $vendorName ?? ($company->company_name ?? 'Al-Mehran Gasoline & Petroleum Service');
@endphp

<style>
    .tpl-gasoline {
        font-family: 'Inter', 'Segoe UI', Arial, Helvetica, sans-serif;
        color: #111827;
        font-size: 9.5pt;
        line-height: 1.32;
        max-width: 100%;
    }
    .tpl-gasoline * { box-sizing: border-box; }

    .tpl-gasoline .gs-heading {
        text-align: center;
        font-size: 18pt;
        font-weight: 700;
        text-decoration: underline;
        letter-spacing: 0.03em;
        color: #000000;
        margin-bottom: 10px;
    }
    .tpl-gasoline .gs-period-pill {
        display: inline-block;
        padding: 5px 18px;
        border: 1.25px solid #111827;
        border-radius: 6px;
        background: #ffffff;
        font-size: 11pt;
        font-weight: 600;
        color: #111827;
    }
    .tpl-gasoline .gs-vendor-line {
        font-size: 12pt;
        font-weight: 700;
        color: #000000;
        margin-bottom: 5px;
    }
    .tpl-gasoline .gs-ntn-pill {
        display: inline-flex;
        align-items: stretch;
        border: 1.25px solid #111827;
        border-radius: 6px;
        overflow: hidden;
        font-size: 10.5pt;
        margin-bottom: 12px;
        width: auto;
    }
    .tpl-gasoline .gs-ntn-lbl {
        background: #e5e7eb;
        color: #111827;
        font-weight: 700;
        padding: 4px 14px;
        border-right: 1.25px solid #111827;
        white-space: nowrap;
    }
    .tpl-gasoline .gs-ntn-val {
        background: #ffffff;
        color: #111827;
        font-weight: 600;
        padding: 4px 16px;
        white-space: nowrap;
    }

    .tpl-gasoline .gs-meta-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px 12px;
        margin-bottom: 12px;
        font-size: 10pt;
        font-weight: 700;
        color: #000000;
        width: 100%;
    }
    .tpl-gasoline .gs-meta-item {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
    }
    .tpl-gasoline .gs-meta-item--org {
        flex: 1 1 220px;
        min-width: 0;
    }
    .tpl-gasoline .gs-field-box {
        display: inline-block;
        border: 1.25px solid #111827;
        border-radius: 6px;
        background: #ffffff;
        padding: 3px 9px;
        min-width: 64px;
        min-height: 24px;
        font-size: 9.5pt;
        font-weight: 700;
        color: #111827;
        text-align: center;
    }
    .tpl-gasoline .gs-field-box--org {
        flex: 1;
        min-width: 0;
        text-align: left;
        font-weight: 600;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .tpl-gasoline table.gs-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
        border: 1.5px solid #000000;
        background: #ffffff;
        font-size: 8.5pt;
    }
    .tpl-gasoline table.gs-table th,
    .tpl-gasoline table.gs-table td {
        border: 1px solid #111827;
        padding: 6px 4px;
        vertical-align: middle;
        text-align: center;
        color: #000000;
    }
    .tpl-gasoline table.gs-table thead th {
        background: #e5e7eb;
        font-weight: 700;
        font-size: 9.5pt;
        border-bottom: 1.5px solid #1f2937;
        line-height: 1.22;
    }
    .tpl-gasoline .gs-cell-pill {
        display: inline-block;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        background: #ffffff;
        padding: 2px 6px;
        font-size: 8.8pt;
        font-weight: 500;
        color: #111827;
        white-space: nowrap;
    }
    .tpl-gasoline table.gs-table tr.gs-total-row td {
        background: #f3f4f6;
        border-top: 1.5px solid #1f2937;
        font-weight: 700;
        font-size: 9.5pt;
        padding: 7px 5px;
        color: #000000;
    }
</style>

<div class="tpl-gasoline">
    <div style="text-align: center; margin-bottom: 14px;">
        <div class="gs-heading">BILL / INVOICE</div>
        <div class="gs-period-pill">{{ $billingPeriod }}</div>
    </div>

    <div>
        <div class="gs-vendor-line">VENDOR #. {{ $vendorNo ?: '-' }} ({{ strtoupper($bill->vendor_type ?: 'AGPR') }})</div>
        <div class="gs-ntn-pill">
            <span class="gs-ntn-lbl">NTN #.</span>
            <span class="gs-ntn-val">{{ $vendorNtn ?: '-' }}</span>
        </div>
    </div>

    <div class="gs-meta-bar">
        <div class="gs-meta-item">
            <span>Bill No.</span>
            <span class="gs-field-box">{{ $bill->bill_number ?: '-' }}</span>
        </div>
        @if($polTableType === 'table_01' && (!empty($bill->pol_vehicle_type) || !empty($bill->pol_vehicle_no)))
            <div class="gs-meta-item">
                <span>{{ $bill->pol_vehicle_type ?: 'Vehicle #' }}:</span>
                <span class="gs-field-box">{{ $bill->pol_vehicle_no ?: '-' }}</span>
            </div>
        @endif
        <div class="gs-meta-item">
            <span>Cost Centre:</span>
            <span class="gs-field-box">{{ $bill->cost_center ?: ($bill->department?->code ?: '-') }}</span>
        </div>
        <div class="gs-meta-item gs-meta-item--org">
            <span>Organization Name:</span>
            <span class="gs-field-box gs-field-box--org">{{ $customerName }}</span>
        </div>
    </div>

    @if($polTableType === 'table_03')
        @php
            $t3TotalAmount = 0;
        @endphp
        <table class="orig-items-table gs-table">
            <thead>
                <tr>
                    <th style="width: 10%;">Date</th>
                    <th style="width: 9%;">Amount</th>
                    <th style="width: 10%;">Qty</th>
                    <th style="width: 9%;">Supreme<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    <th style="width: 9%;">Diesel<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    <th style="width: 8%;">CNG<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    <th style="width: 28%;">Lubricant</th>
                    <th style="width: 17%;">{{ $polColHeader }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach($billItems as $bi)
                    @php
                        $rowAmt = (float) $bi->total_price;
                        $t3TotalAmount += $rowAmt;
                        $qtyTxt = trim((string) ($bi->qty_label ?? '')) !== ''
                            ? trim((string) $bi->qty_label)
                            : ((float) $bi->quantity > 0 ? number_format((float) $bi->quantity, 0) : '-');
                        $lubDesc = trim((string) ($bi->lubricant_text ?: ($bi->item_name ?: ''))) ?: '-';
                        $lubType = trim((string) ($bi->lubricant_type ?: '')) ?: '-';
                    @endphp
                    <tr class="orig-item-row">
                        <td>{{ $bi->item_date ? $bi->item_date->format('d-m-y') : '-' }}</td>
                        <td>{{ $rowAmt > 0 ? number_format(round($rowAmt), 0) . '/-' : '-' }}</td>
                        <td>{{ $qtyTxt }}</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                        <td style="text-align: center;">{{ $lubDesc }}</td>
                        <td>{{ $lubType }}</td>
                    </tr>
                @endforeach
                <tr class="gs-total-row">
                    <td>TOTAL</td>
                    <td>{{ $t3TotalAmount > 0 ? number_format(round($t3TotalAmount, 0, PHP_ROUND_HALF_UP), 0) . '/-' : '-' }}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                <tr class="gs-total-row">
                    <td colspan="6" style="background: #ffffff; border: none;"></td>
                    <td style="text-align: right; padding-right: 10px;">GRAND TOTAL</td>
                    <td>{{ number_format(round($t3TotalAmount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                </tr>
            </tbody>
        </table>
    @else
        @php
            $totalAmount = 0;
            $totalQty = 0;
            $totalOil = 0;
            $totalBrakeOil = 0;
            $totalAccessories = 0;
            $showPerRowVehicle = ($polTableType === 'table_02');
            $isLocMode = (strtolower(trim((string) $polColHeader)) === 'location');
        @endphp
        <table class="orig-items-table gs-table">
            <thead>
                <tr>
                    <th style="width: 9.5%;">Date</th>
                    @if($showPerRowVehicle)
                        <th style="width: 11.5%;">{{ $vehColHeader }}</th>
                    @endif
                    <th style="width: {{ $showPerRowVehicle ? '9.5%' : '11%' }};">Amount</th>
                    <th style="width: {{ $showPerRowVehicle ? '11.5%' : '13%' }};">Qty In Ltr.</th>
                    <th style="width: 10.5%;">Premier<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    <th style="width: 10.5%;">Diesel<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    @if($hasCngColumn)
                        <th style="width: 9.5%;">CNG<br><span style="font-size: 7.5pt; font-weight: 400;">Rate Per Ltr.</span></th>
                    @endif
                    <th style="width: 7.5%;">Oil</th>
                    <th style="width: 8.5%;">Brake Oil</th>
                    <th style="width: {{ $hasCngColumn ? '12%' : ($showPerRowVehicle ? '19%' : '26%') }};">
                        @if($isLocMode)
                            Location
                        @else
                            {{ $polColHeader }}<br><span style="font-size: 7.5pt; font-weight: 400;">(Oil Filter, Air Filter, Diesel Filter)</span>
                        @endif
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach($billItems as $bi)
                    @php
                        $rowOil = (float) ($bi->oil_amount ?? 0);
                        $rowBrake = (float) ($bi->brake_oil_amount ?? 0);
                        $rowAcc = (float) ($bi->accessories_amount ?? 0);
                        $rowQty = (float) $bi->quantity;
                        $rateVal = (float) $bi->unit_price;
                        $storedLineTotal = (float) ($bi->total_price ?? 0);
                        $hasMarkup = isset($markupPercent) && (float) $markupPercent > 0.0001;
                        if (!$hasMarkup && $storedLineTotal > 0) {
                            $rowFuelAmt = max(0.0, (float) round($storedLineTotal - $rowOil - $rowBrake - $rowAcc, 0, PHP_ROUND_HALF_UP));
                        } else {
                            $factorVal = 1 + (((float) ($markupPercent ?? 0)) / 100);
                            $rowFuelAmt = (float) round($rowQty * round($rateVal * $factorVal, 2), 0, PHP_ROUND_HALF_UP);
                        }
                        if ($rowFuelAmt > 0 && $rateVal > 0 && abs($rowQty - round($rowQty, 2)) < 0.0001) {
                            $approxQtyFromAmt = round($rowFuelAmt / $rateVal, 3);
                            if (abs((float) round($rowQty * $rateVal, 0, PHP_ROUND_HALF_UP) - $rowFuelAmt) >= 1.0
                                && abs(round($approxQtyFromAmt, 2) - round($rowQty, 2)) < 0.0001) {
                                $rowQty = $approxQtyFromAmt;
                            }
                        }

                        $totalAmount += $rowFuelAmt;
                        $totalQty += $rowQty;
                        $totalOil += $rowOil;
                        $totalBrakeOil += $rowBrake;
                        $totalAccessories += $rowAcc;

                        $qtyFormatted = number_format($rowQty, 3, '.', '');
                        if ($rowQty < 10) {
                            $qtyFormatted = str_pad($qtyFormatted, 6, '0', STR_PAD_LEFT);
                        }
                        $vehLabel = trim(implode(' ', array_filter([
                            ($bi->vehicle_type && $bi->vehicle_type !== 'Vehicle #.' && $bi->vehicle_type !== 'Vehicle #' && $bi->vehicle_type !== $vehColHeader) ? $bi->vehicle_type : '',
                            $bi->vehicle_no ?: '',
                        ]))) ?: ($bi->vehicle_no ?: '-');
                    @endphp
                    <tr class="orig-item-row">
                        <td>{{ $bi->item_date ? $bi->item_date->format('d-m-y') : '-' }}</td>
                        @if($showPerRowVehicle)
                            <td style="font-weight: 600;">{{ $vehLabel }}</td>
                        @endif
                        <td>{{ $rowFuelAmt > 0 ? number_format(round($rowFuelAmt), 0) . '/-' : '-' }}</td>
                        <td>{{ $rowQty > 0 ? $qtyFormatted . ' Ltrs.' : '-' }}</td>
                        <td>{{ $bi->premier_rate !== null && (float) $bi->premier_rate > 0 ? number_format((float) $bi->premier_rate, 2) . '/-' : '-' }}</td>
                        <td>{{ $bi->diesel_rate !== null && (float) $bi->diesel_rate > 0 ? number_format((float) $bi->diesel_rate, 2) . '/-' : '-' }}</td>
                        @if($hasCngColumn)
                            <td>{{ $bi->cng_rate !== null && (float) $bi->cng_rate > 0 ? number_format((float) $bi->cng_rate, 2) . '/-' : '-' }}</td>
                        @endif
                        <td>{{ $rowOil > 0 ? number_format(round($rowOil), 0) . '/-' : '-' }}</td>
                        <td>{{ $rowBrake > 0 ? number_format(round($rowBrake), 0) . '/-' : '-' }}</td>
                        <td>{{ $isLocMode ? ($bi->lubricant_type ?: '-') : ($rowAcc > 0 ? number_format(round($rowAcc), 0) . '/-' : '-') }}</td>
                    </tr>
                @endforeach
                <tr class="gs-total-row">
                    <td>TOTAL</td>
                    @if($showPerRowVehicle)
                        <td>-</td>
                    @endif
                    <td>{{ $totalAmount > 0 ? number_format(round($totalAmount, 0, PHP_ROUND_HALF_UP), 0) . '/-' : '-' }}</td>
                    <td>{{ number_format($totalQty, 3) }} Ltrs.</td>
                    <td>-</td>
                    <td>-</td>
                    @if($hasCngColumn)
                        <td>-</td>
                    @endif
                    <td>{{ $totalOil > 0 ? number_format(round($totalOil, 0, PHP_ROUND_HALF_UP), 0) . '/-' : '-' }}</td>
                    <td>{{ $totalBrakeOil > 0 ? number_format(round($totalBrakeOil, 0, PHP_ROUND_HALF_UP), 0) . '/-' : '-' }}</td>
                    <td>{{ $isLocMode ? '-' : ($totalAccessories > 0 ? number_format(round($totalAccessories, 0, PHP_ROUND_HALF_UP), 0) . '/-' : '-') }}</td>
                </tr>
            </tbody>
        </table>
    @endif

    <div class="orig-avoid-break" style="margin-top: 14px; display: flex; justify-content: space-between; align-items: center; border-top: 1.5px solid #1f2937; border-bottom: 1.5px solid #1f2937; padding: 8px 4px; font-size: 10.5pt;">
        <div><strong>Amount in Words:</strong> {{ CompanyTemplateResolver::amountToWords($displayNetPayable) }}</div>
        <div style="font-size: 12.5pt; font-weight: 800;">NET PAYABLE: PKR {{ number_format($displayNetPayable, 0) }}/-</div>
    </div>

    <div class="orig-avoid-break lh-sig-spaced-tall" style="display: flex; justify-content: flex-end; margin-top: 96px; font-size: 10.5pt; font-weight: 700;">
        <div style="position: relative; width: 280px; border-top: 1.5px solid #000000; text-align: center; padding-top: 6px;">
            @include('bills.partials.stamp_overlay', ['bottom' => 54, 'width' => 118, 'align' => 'center'])
            FOR {{ strtoupper((string) $vName) }}<br>
            <span style="font-size: 9pt; font-weight: 600;">PROPRIETOR</span>
        </div>
    </div>
</div>
