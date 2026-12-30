@php
    $isEditBill = isset($bill) && $bill->exists;
    $existingPolItems = [];
    $hasPerRowVehNo = false;
    if ($isEditBill && $bill->items->count() > 0) {
        foreach ($bill->items as $it) {
            $qty = (float) $it->quantity;
            $rate = (float) $it->unit_price;
            $oil = (float) ($it->oil_amount ?? 0);
            $brake = (float) ($it->brake_oil_amount ?? 0);
            $acc = (float) ($it->accessories_amount ?? 0);
            $storedLineAmt = (float) ($it->total_price ?? 0);
            $fuelAmt = $storedLineAmt > 0
                ? max(0.0, (float) round($storedLineAmt - $oil - $brake - $acc, 0, PHP_ROUND_HALF_UP))
                : (float) round($qty * $rate, 0, PHP_ROUND_HALF_UP);
            if ($fuelAmt > 0 && $rate > 0 && abs($qty - round($qty, 2)) < 0.0001) {
                $approxQty = round($fuelAmt / $rate, 3);
                if (abs((float) round($qty * $rate, 0, PHP_ROUND_HALF_UP) - $fuelAmt) >= 1.0
                    && abs(round($approxQty, 2) - round($qty, 2)) < 0.0001) {
                    $qty = $approxQty;
                }
            }
            if (!empty($it->vehicle_no)) {
                $hasPerRowVehNo = true;
            }
            $existingPolItems[] = [
                'item_date' => $it->item_date ? $it->item_date->format('Y-m-d') : '',
                'vehicle_type' => $it->vehicle_type ?: 'Vehicle #.',
                'vehicle_no' => $it->vehicle_no ?: '',
                'fuel_type' => $it->fuel_type ?: 'Premier',
                'amount' => $fuelAmt > 0 ? $fuelAmt : '',
                'quantity' => $qty > 0 ? number_format($qty, 3, '.', '') : '',
                'qty_label' => $it->qty_label ?: ($qty > 0 ? number_format($qty, 0) : ''),
                'unit_price' => $rate > 0 ? number_format($rate, 2, '.', '') : '',
                'premier_rate' => $it->premier_rate !== null ? number_format((float)$it->premier_rate, 2, '.', '') : '',
                'diesel_rate' => $it->diesel_rate !== null ? number_format((float)$it->diesel_rate, 2, '.', '') : '',
                'cng_rate' => $it->cng_rate !== null ? number_format((float)$it->cng_rate, 2, '.', '') : '',
                'oil_amount' => (float)$it->oil_amount > 0 ? (float)$it->oil_amount : '',
                'brake_oil_amount' => (float)$it->brake_oil_amount > 0 ? (float)$it->brake_oil_amount : '',
                'accessories_amount' => (float)$it->accessories_amount > 0 ? (float)$it->accessories_amount : '',
                'lubricant_text' => $it->lubricant_text ?: '',
                'lubricant_type' => $it->lubricant_type ?: '',
                'item_name' => $it->item_name ?: '',
                'auto_fetched' => ($it->premier_rate !== null || $it->diesel_rate !== null || $it->cng_rate !== null),
            ];
        }
    }
    $initialPolTableType = old('pol_table_type', $isEditBill ? ($bill->pol_table_type ?: ($hasPerRowVehNo ? 'table_02' : 'table_01')) : 'table_01');
    $initialPolVehicleType = old('pol_vehicle_type', $isEditBill ? ($bill->pol_vehicle_type ?: '') : '');
    $initialPolVehicleNo = old('pol_vehicle_no', $isEditBill ? ($bill->pol_vehicle_no ?: '') : '');
    $isStandalonePol = !empty($standalonePolMode);
@endphp

<div id="pol-sheet-wrap"
     class="{{ $isStandalonePol ? '' : 'hidden' }} rounded-2xl border-2 border-[#1565C0] bg-white overflow-visible shadow-md"
     data-initial-pol-items='@json($existingPolItems)'
     data-initial-pol-table="{{ $initialPolTableType }}"
     data-standalone-pol="{{ $isStandalonePol ? '1' : '0' }}">

    <!-- Lock PDF Curved Section Header for POL Billing System -->
    <div style="background:#F5F8FE;border-bottom:2px solid #1565C0;border-top-left-radius:12px;border-top-right-radius:12px;display:flex;align-items:stretch;justify-content:space-between;min-height:42px;overflow:hidden;">
        <div style="display:flex;align-items:stretch;flex-shrink:0;">
            <div style="display:inline-flex;align-items:center;gap:8px;padding:6px 14px;background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;font-size:13px;font-weight:800;letter-spacing:0.015em;white-space:nowrap;">
                <span style="width:26px;height:26px;border-radius:7px;background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.45);display:inline-flex;align-items:center;justify-content:center;">
                    <i class="fa-solid fa-gas-pump"></i>
                </span>
                <span>POL Billing System</span>
            </div>
            <svg width="26" height="42" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true" style="display:block;margin-left:-1px;flex-shrink:0;">
                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
            </svg>
        </div>

        <div style="display:flex;align-items:center;gap:8px;padding:4px 14px;flex-wrap:wrap;justify-content:flex-end;">
            <a href="{{ route('fuel-rates.index') }}" target="_blank"
               style="padding:5px 12px;border-radius:8px;background:#FFFFFF;color:#0B2863;font-size:11.5px;font-weight:700;text-decoration:none;border:1.5px solid #9DC0EC;display:inline-flex;align-items:center;gap:6px;">
                <i class="fa-solid fa-sliders"></i>
                <span>Manage / Import Fuel Rates</span>
            </a>
        </div>
    </div>

    <div style="padding:18px 20px 22px;" class="space-y-4">
        <!-- Top Title + Print Button Row -->
        <div class="relative flex flex-col items-center justify-center text-center gap-2">
            <!-- Print Button Top Right -->
            <div class="sm:absolute sm:right-0 sm:top-0">
                <button type="button" onclick="handlePolPrintButton()"
                        style="padding:8px 18px;border-radius:9px;background:linear-gradient(180deg,#1E7BE5 0%,#0866D9 100%);color:#FFFFFF;font-size:13px;font-weight:700;border:1px solid #0052B4;cursor:pointer;display:inline-flex;align-items:center;gap:8px;box-shadow:0 3px 9px rgba(8,102,217,0.28);">
                    <i class="fa-solid fa-print"></i>
                    <span>Print</span>
                </button>
            </div>

            <div class="flex items-center justify-center gap-2.5">
                <span style="width:32px;height:32px;border-radius:8px;background:#EFF6FF;border:1.5px solid #BFDBFE;color:#1565C0;display:inline-flex;align-items:center;justify-content:center;font-size:16px;">
                    <i class="fa-solid fa-file-invoice"></i>
                </span>
                <h2 style="margin:0;font-size:20px;font-weight:800;color:#0B2863;border-bottom:2.5px solid #0B2863;padding-bottom:1px;letter-spacing:0.01em;">
                    Bill / Invoice
                </h2>
            </div>

            <div>
                <span style="display:inline-flex;align-items:center;gap:10px;padding:7px 18px;border-radius:10px;border:1.5px solid #9DC0EC;background:#FFFFFF;box-shadow:0 2px 6px rgba(21,101,192,0.08);font-size:13.5px;font-weight:700;color:#0F172A;">
                    <span id="pol_period_label">Bill for the Month of {{ now()->format('F-Y') }}</span>
                    <i class="fa-solid fa-calendar text-blue-600"></i>
                </span>
            </div>
            <div style="font-size:11.5px;color:#475569;font-weight:600;">*(Auto-updated based on dates in the current bill)</div>
        </div>

        <!-- VENDOR # & Split NTN # Badge Row -->
        <div class="flex items-center gap-3 pt-1">
            <div style="width:42px;height:42px;border-radius:10px;background:#EFF6FF;border:1.5px solid #BFDBFE;color:#1565C0;display:inline-flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">
                <i class="fa-solid fa-truck-fast"></i>
            </div>
            <div class="space-y-1">
                <div style="font-size:14.5px;font-weight:800;color:#0B2863;">
                    Vendor #: <span id="pol_sheet_vendor_no">—</span> (<span id="pol_sheet_vendor_type">—</span>)
                </div>
                <div style="display:inline-flex;align-items:stretch;border:1.5px solid #9DC0EC;border-radius:7px;overflow:hidden;font-size:12.5px;background:#FFFFFF;">
                    <span style="padding:3px 12px;background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);font-weight:800;color:#FFFFFF;">NTN #:</span>
                    <span id="pol_sheet_ntn" style="padding:3px 14px;font-weight:700;color:#0F172A;">—</span>
                </div>
            </div>
        </div>

        <!-- Table Selection Modes: Table 01 (Normal POL), Table 02 (Manual Vehicle #), Table 03 (Lubricant) -->
        <div class="pol-table-select-bar">
            <span style="font-size:12.5px;font-weight:800;color:#0B2863;white-space:nowrap;">Table Selection:</span>
            <label class="pol-tmode-pill">
                <input type="radio" name="pol_table_type" value="table_01" {{ $initialPolTableType === 'table_01' ? 'checked' : '' }} onchange="switchPolTableMode('table_01')">
                <span>Table 01 &mdash; Normal POL (Header Vehicle #)</span>
            </label>
            <label class="pol-tmode-pill">
                <input type="radio" name="pol_table_type" value="table_02" {{ $initialPolTableType === 'table_02' ? 'checked' : '' }} onchange="switchPolTableMode('table_02')">
                <span>Table 02 &mdash; With Vehicle # (Per Row)</span>
            </label>
            <label class="pol-tmode-pill">
                <input type="radio" name="pol_table_type" value="table_03" {{ $initialPolTableType === 'table_03' ? 'checked' : '' }} onchange="switchPolTableMode('table_03')">
                <span>Table 03 &mdash; Lubricant</span>
            </label>
        </div>

        <!-- Single Horizontal Inline Row: Bill No. | Type + Manual Vehicle # | Cost Centre: | Organization Name: -->
        <div class="pol-inline-header-grid pt-1">
            <div style="display:flex;align-items:center;gap:6px;">
                <label for="pol_inline_bill_no" style="font-size:13px;font-weight:800;color:#0B2863;white-space:nowrap;">Bill No.</label>
                <input type="text" id="pol_inline_bill_no" class="pol-head-input" placeholder="e.g. 13233">
            </div>
            <div id="pol_header_type_wrap" style="display:flex;align-items:center;gap:7px;">
                <select name="pol_vehicle_type" id="pol_header_vtype_select" onchange="onPolHeaderVehicleTypeChange()" class="pol-head-input" style="height:34px;padding:2px 6px;flex:0 0 102px;min-width:92px;" title="Vehicle / Type">
                    <option value="" {{ $initialPolVehicleType === '' ? 'selected' : '' }}>-- Type --</option>
                    <option value="Vehicle #." {{ $initialPolVehicleType === 'Vehicle #.' ? 'selected' : '' }}>Vehicle #.</option>
                    <option value="Generator" {{ $initialPolVehicleType === 'Generator' ? 'selected' : '' }}>Generator</option>
                    <option value="Motor Cycle" {{ $initialPolVehicleType === 'Motor Cycle' ? 'selected' : '' }}>Motor Cycle</option>
                    <option value="CNG" {{ $initialPolVehicleType === 'CNG' ? 'selected' : '' }}>CNG</option>
                </select>
                <div id="pol_header_vno_wrap" style="display:flex;align-items:center;flex:1 1 92px;min-width:86px;">
                    <input type="text" name="pol_vehicle_no" id="pol_header_vno_input" value="{{ $initialPolVehicleNo }}" class="pol-head-input" style="height:34px;border-style:dashed;padding:4px 6px;" placeholder="Vehicle #">
                </div>
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
                <label for="pol_inline_cost_center" style="font-size:13px;font-weight:800;color:#0B2863;white-space:nowrap;">Cost Centre:</label>
                <input type="text" id="pol_inline_cost_center" class="pol-head-input" placeholder="e.g. KA-6914">
            </div>
            <div style="display:flex;align-items:center;gap:6px;">
                <label for="pol_inline_org_name" style="font-size:13px;font-weight:800;color:#0B2863;white-space:nowrap;">Organization Name:</label>
                <input type="text" id="pol_inline_org_name" list="pol_org_datalist" class="pol-head-input"
                       style="background:#FFFFFF;" placeholder="Search / select department or enter Cost Centre">
                <datalist id="pol_org_datalist">
                    @if(isset($departments))
                        @foreach($departments as $dept)
                            <option value="{{ $dept->name }}"></option>
                        @endforeach
                    @endif
                </datalist>
            </div>
        </div>

        <!-- Duplicate Entry Warning Banner -->
        <div id="pol_dup_warning" class="hidden rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-900 flex items-center gap-2">
            <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
            <span>Duplicate Warning: Same Vehicle #, Date, and Amount detected on multiple rows. Please verify before submitting.</span>
        </div>

        <!-- TABLE 01 / TABLE 02: POL Fuel + Oils + Accessories + CNG Grid -->
        <div id="pol-fuel-table-box" style="border:1.5px solid #5B9BD5;border-radius:14px;padding:5px;overflow:visible;background:#FFFFFF;box-shadow:0 2px 8px rgba(15,41,74,0.06);">
            <div class="overflow-x-auto overflow-y-visible">
                <table class="pol-grid-table" id="pol-invoice-table">
                    <thead>
                        <tr>
                            <th style="min-width:112px;"><i class="fa-solid fa-calendar mr-1"></i>Date</th>
                            <th class="pol-t2-only" style="min-width:128px;position:relative;">
                                <input type="hidden" id="pol_global_vehicle_type" value="Vehicle #.">
                                <button type="button" id="pol_vtype_header_btn" onclick="togglePolVehicleMenu(event)"
                                        style="display:inline-flex;align-items:center;justify-content:center;gap:6px;background:transparent;border:none;font-weight:700;color:inherit;cursor:pointer;font-size:12px;">
                                    <i class="fa-solid fa-car-side" style="color:inherit;"></i>
                                    <span id="pol_vtype_header_label" style="color:inherit;">Vehicle #</span>
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:4px;background:#FFFFFF;border:1px solid #9DC0EC;font-size:8px;color:#0052B4;">&#9660;</span>
                                </button>
                                <div id="pol_vtype_menu" class="hidden" style="position:absolute;top:100%;left:6px;z-index:60;width:148px;background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:8px;box-shadow:0 10px 24px rgba(11,40,99,0.18);text-align:left;padding:4px 0;">
                                    @foreach(['Vehicle #.', 'Generator', 'Motor Cycle', 'CNG'] as $opt)
                                        <button type="button" onclick="selectGlobalPolVehicleType('{{ $opt }}')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:700;color:#0B2863;background:transparent;border:none;cursor:pointer;">{{ $opt }}</button>
                                    @endforeach
                                </div>
                            </th>
                            <th style="min-width:92px;"><i class="fa-solid fa-coins mr-1"></i>Amount</th>
                            <th style="min-width:116px;"><i class="fa-solid fa-gas-pump mr-1"></i>Qty In Ltr.</th>
                            <th style="min-width:114px;"><i class="fa-solid fa-gauge-high mr-1"></i>Rate</th>
                            <th style="min-width:102px;">
                                <div><i class="fa-solid fa-gas-pump mr-1"></i>Premier</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="min-width:102px;">
                                <div><i class="fa-solid fa-gas-pump mr-1"></i>Diesel</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="min-width:96px;">
                                <div><i class="fa-solid fa-fire-flame-simple mr-1"></i>CNG</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="width:74px;"><i class="fa-solid fa-droplet mr-1"></i>Oil</th>
                            <th style="width:84px;"><i class="fa-solid fa-droplet mr-1"></i>Brake Oil</th>
                            <th id="pol_t12_acc_th" style="min-width:162px;position:relative;">
                                <input type="hidden" name="pol_t12_acc_header" id="pol_t12_acc_header_input" value="{{ old('pol_t12_acc_header', $isEditBill && !empty($bill->pol_col_header) && $initialPolTableType !== 'table_03' ? $bill->pol_col_header : 'Accessories') }}">
                                <button type="button" id="pol_t12_acc_header_btn" onclick="togglePolT12AccHeaderMenu(event)"
                                        style="display:inline-flex;align-items:center;justify-content:center;gap:6px;background:transparent;border:none;font-weight:700;color:inherit;cursor:pointer;font-size:11.5px;">
                                    <i class="fa-solid fa-gear"></i>
                                    <span id="pol_t12_acc_header_label">Accessories</span>
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:4px;background:#FFFFFF;border:1px solid #9DC0EC;font-size:8px;color:#0052B4;">&#9660;</span>
                                </button>
                                <div id="pol_t12_acc_sublabel" style="font-size:9.5px;font-weight:500;opacity:0.92;">(Oil Filter, Air Filter, Diesel Filter)</div>
                                <div id="pol_t12_acc_header_menu" class="hidden" style="position:absolute;top:100%;right:6px;z-index:60;width:155px;background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:8px;box-shadow:0 10px 24px rgba(11,40,99,0.18);text-align:left;padding:4px 0;">
                                    <button type="button" onclick="applyT12AccColumnHeader('Accessories')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:700;color:#0B2863;background:transparent;border:none;cursor:pointer;">Accessories</button>
                                    <button type="button" onclick="applyT12AccColumnHeader('Location')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:700;color:#0B2863;background:transparent;border:none;cursor:pointer;">Location</button>
                                    <button type="button" onclick="applyT12AccColumnHeader('')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:600;color:#475569;background:transparent;border:none;cursor:pointer;">Reset (Accessories)</button>
                                </div>
                            </th>
                            <th style="width:54px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="pol-items-body"></tbody>
                    <tfoot>
                        <tr class="pol-total-row">
                            <td>Total</td>
                            <td class="pol-t2-only">-</td>
                            <td id="pol_total_amount_cell">-</td>
                            <td id="pol_total_qty_cell">00.000 Ltrs.</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td id="pol_total_oil_cell">-</td>
                            <td id="pol_total_brake_cell">-</td>
                            <td id="pol_total_acc_cell">-</td>
                            <td>-</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- TABLE 03: Lubricant Billing Table (Matching Mistake 16 Page 6 Exact Columns & Dynamic Type Column) -->
        <div id="pol-lubricant-table-box" class="hidden" style="border:1.5px solid #5B9BD5;border-radius:14px;padding:5px;overflow:visible;background:#FFFFFF;box-shadow:0 2px 8px rgba(15,41,74,0.06);">
            <div class="overflow-x-auto overflow-y-visible">
                <table class="pol-grid-table" id="pol-lubricant-table">
                    <thead>
                        <tr>
                            <th style="min-width:102px;"><i class="fa-solid fa-calendar mr-1"></i>Date</th>
                            <th style="min-width:86px;"><i class="fa-solid fa-coins mr-1"></i>Amount</th>
                            <th style="min-width:88px;"><i class="fa-solid fa-boxes-stacked mr-1"></i>Qty</th>
                            <th style="min-width:94px;">
                                <div><i class="fa-solid fa-gas-pump mr-1"></i>Supreme</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="min-width:92px;">
                                <div><i class="fa-solid fa-gas-pump mr-1"></i>Diesel</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="min-width:90px;">
                                <div><i class="fa-solid fa-fire-flame-simple mr-1"></i>CNG</div>
                                <div style="font-size:10px;font-weight:500;opacity:0.92;">Rate Per Ltr.</div>
                            </th>
                            <th style="min-width:195px;"><i class="fa-solid fa-oil-can mr-1"></i>Lubricant</th>
                            <th id="pol_t3_type_th" style="min-width:128px;position:relative;">
                                <input type="hidden" name="pol_t3_type_header" id="pol_t3_type_header_input" value="{{ old('pol_t3_type_header', $isEditBill && !empty($bill->pol_col_header) && $initialPolTableType === 'table_03' ? $bill->pol_col_header : 'Type') }}">
                                <button type="button" id="pol_t3_type_header_btn" onclick="togglePolT3TypeHeaderMenu(event)"
                                        style="display:inline-flex;align-items:center;justify-content:center;gap:6px;background:transparent;border:none;font-weight:700;color:inherit;cursor:pointer;font-size:12px;">
                                    <span id="pol_t3_type_header_label">Type</span>
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:16px;height:16px;border-radius:4px;background:#FFFFFF;border:1px solid #9DC0EC;font-size:8px;color:#0052B4;">&#9660;</span>
                                </button>
                                <div id="pol_t3_type_header_menu" class="hidden" style="position:absolute;top:100%;right:6px;z-index:60;width:140px;background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:8px;box-shadow:0 10px 24px rgba(11,40,99,0.18);text-align:left;padding:4px 0;">
                                    <button type="button" onclick="applyT3ColumnTypeHeader('Accessories')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:700;color:#0B2863;background:transparent;border:none;cursor:pointer;">Accessories</button>
                                    <button type="button" onclick="applyT3ColumnTypeHeader('Location')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:700;color:#0B2863;background:transparent;border:none;cursor:pointer;">Location</button>
                                    <button type="button" onclick="applyT3ColumnTypeHeader('')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:7px 12px;font-size:12px;font-weight:600;color:#475569;background:transparent;border:none;cursor:pointer;">Reset (Type)</button>
                                </div>
                            </th>
                            <th style="width:54px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="pol-t3-items-body"></tbody>
                    <tfoot>
                        <tr class="pol-total-row">
                            <td>TOTAL</td>
                            <td id="pol_t3_total_amount_cell">-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                            <td>-</td>
                        </tr>
                        <tr class="pol-total-row">
                            <td colspan="6" style="background:#F8FAFC;border-color:#E2E8F0;"></td>
                            <td style="text-align:right;padding-right:12px;background:#DBEAFE;font-weight:800;">GRAND TOTAL</td>
                            <td id="pol_t3_grand_total_cell" style="background:#DBEAFE;font-weight:800;color:#0B2863;">0</td>
                            <td style="background:#F8FAFC;border-color:#E2E8F0;"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="button" onclick="addPolRow()"
                        style="padding:8px 15px;border-radius:8px;background:linear-gradient(180deg,#1E7BE5 0%,#1565C0 100%);color:#FFFFFF;font-size:12px;font-weight:700;border:1px solid #0E4EA0;cursor:pointer;display:inline-flex;align-items:center;gap:6px;box-shadow:0 2px 6px rgba(21,101,192,0.24);">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add Date Row</span>
                </button>
                <span style="padding:6px 12px;border-radius:8px;background:#EFF6FF;border:1px solid #BFDBFE;font-size:12px;font-weight:800;color:#0B2863;">
                    Grand Total: <span id="pol_grand_total_pill">PKR 0.00</span>
                </span>
            </div>

            <!-- Active Rate Auto-Fetched Callout (Spec 2.3 Exact Format) -->
            <div id="pol_rate_callout" class="hidden" style="display:inline-flex;align-items:center;gap:10px;background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:10px;padding:7px 14px;box-shadow:0 4px 12px rgba(15,23,42,0.08);font-size:11.5px;">
                <span id="pol_rate_callout_badge" style="padding:2px 8px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-weight:800;font-size:10px;border:1px solid #BBF7D0;">Auto</span>
                <div>
                    <div id="pol_rate_callout_title" style="font-weight:800;color:#0B2863;display:flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-database text-blue-600"></i>
                        <span>Rate Auto-Fetched from Database</span>
                    </div>
                    <div id="pol_rate_callout_sub" style="color:#475569;font-size:11px;font-weight:600;">Select any valid date above</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Monthly Frozen-Weekend Calendar Popover -->
<div id="pol-calendar-popover" class="hidden pol-cal-popover-box">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
        <button type="button" onclick="shiftPolCalendarMonth(-1)" style="width:26px;height:26px;border-radius:6px;border:1px solid #CBD5E1;background:#F8FAFC;font-weight:800;cursor:pointer;">&lsaquo;</button>
        <div id="pol_cal_month_title" style="font-weight:800;color:#0B2863;font-size:12.5px;">January 2026</div>
        <button type="button" onclick="shiftPolCalendarMonth(1)" style="width:26px;height:26px;border-radius:6px;border:1px solid #CBD5E1;background:#F8FAFC;font-weight:800;cursor:pointer;">&rsaquo;</button>
    </div>
    <div class="pol-cal-weekdays">
        <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
    </div>
    <div id="pol_cal_grid" class="pol-cal-grid-wrap"></div>
    <div style="margin-top:8px;padding-top:7px;border-top:1px solid #E2E8F0;text-align:center;font-size:10.5px;font-weight:700;color:#475569;">
        Gray = Weekend/Holiday (Frozen) &bull; Future dates disabled
    </div>
</div>

<!-- Accessories Multi-Entry Breakdown Popover (Oil Filter, Air Filter, Diesel Filter) -->
<div id="pol-acc-popover" class="hidden" style="position:fixed;z-index:9999;width:255px;background:#FFFFFF;border:2px solid #1565C0;border-radius:12px;box-shadow:0 16px 34px rgba(11,40,99,0.22);padding:12px;font-family:'Inter',sans-serif;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;border-bottom:1px solid #E2E8F0;padding-bottom:6px;">
        <span style="font-size:11.5px;font-weight:800;color:#0B2863;">Accessories Breakdown (PKR)</span>
        <button type="button" onclick="closePolAccPopover()" style="background:none;border:none;font-size:16px;font-weight:700;color:#64748B;cursor:pointer;">&times;</button>
    </div>
    <div class="space-y-2 text-xs">
        <div class="flex items-center justify-between gap-2">
            <label class="font-bold text-slate-700">Oil Filter</label>
            <input type="number" step="0.01" min="0" id="pol_acc_oil_filter" oninput="applyPolAccBreakdown()" class="pol-cell-input w-28" placeholder="0">
        </div>
        <div class="flex items-center justify-between gap-2">
            <label class="font-bold text-slate-700">Air Filter</label>
            <input type="number" step="0.01" min="0" id="pol_acc_air_filter" oninput="applyPolAccBreakdown()" class="pol-cell-input w-28" placeholder="0">
        </div>
        <div class="flex items-center justify-between gap-2">
            <label class="font-bold text-slate-700">Diesel Filter</label>
            <input type="number" step="0.01" min="0" id="pol_acc_diesel_filter" oninput="applyPolAccBreakdown()" class="pol-cell-input w-28" placeholder="0">
        </div>
        <div class="pt-1.5 border-t border-slate-100 flex items-center justify-between font-extrabold text-blue-900">
            <span>Sum:</span>
            <span id="pol_acc_sum_label">PKR 0.00</span>
        </div>
    </div>
</div>
