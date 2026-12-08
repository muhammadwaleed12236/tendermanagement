@php
    $isEditBill = isset($bill) && $bill->exists;
    $existingPolItems = [];
    if ($isEditBill && $bill->items->count() > 0) {
        foreach ($bill->items as $it) {
            $qty = (float) $it->quantity;
            $rate = (float) $it->unit_price;
            $fuelAmt = round($qty * $rate, 2);
            $existingPolItems[] = [
                'item_date' => $it->item_date ? $it->item_date->format('Y-m-d') : '',
                'vehicle_type' => $it->vehicle_type ?: 'Vehicle #.',
                'vehicle_no' => $it->vehicle_no ?: '',
                'fuel_type' => $it->fuel_type ?: 'Premier',
                'amount' => $fuelAmt > 0 ? $fuelAmt : '',
                'quantity' => $qty > 0 ? number_format($qty, 3, '.', '') : '',
                'unit_price' => $rate > 0 ? number_format($rate, 2, '.', '') : '',
                'premier_rate' => $it->premier_rate !== null ? number_format((float)$it->premier_rate, 2, '.', '') : '',
                'diesel_rate' => $it->diesel_rate !== null ? number_format((float)$it->diesel_rate, 2, '.', '') : '',
                'oil_amount' => (float)$it->oil_amount > 0 ? (float)$it->oil_amount : '',
                'brake_oil_amount' => (float)$it->brake_oil_amount > 0 ? (float)$it->brake_oil_amount : '',
                'accessories_amount' => (float)$it->accessories_amount > 0 ? (float)$it->accessories_amount : '',
                'item_name' => $it->item_name ?: '',
                'auto_fetched' => ($it->premier_rate !== null || $it->diesel_rate !== null),
            ];
        }
    }
@endphp

<div id="pol-sheet-wrap" class="hidden rounded-xl border border-slate-300 bg-white overflow-visible shadow-sm" data-initial-pol-items='@json($existingPolItems)'>
    <!-- Top Dark Navy Bar -->
    <div class="bg-[#1b3b66] text-white px-5 py-2.5 rounded-t-xl flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-2.5">
            <span class="font-extrabold text-sm tracking-wide">POL Billing System</span>
            <span class="px-2 py-0.5 rounded bg-white/15 text-[10px] font-bold text-cyan-200 uppercase">0% Tax &bull; Direct DB Fuel Rate</span>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('fuel-rates.index') }}" target="_blank" class="px-3 py-1 rounded-md bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-extrabold text-[11px] transition">
                Manage / Import Fuel Rates &rarr;
            </a>
        </div>
    </div>

    <div class="p-5 sm:p-6 space-y-5">
        <!-- Centered Underlined Title + Dynamic Month Pill -->
        <div class="text-center space-y-2.5">
            <div>
                <h2 class="inline-block text-xl font-black tracking-wider text-slate-900 uppercase border-b-2 border-slate-900 pb-0.5">
                    BILL / INVOICE
                </h2>
            </div>
            <div>
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-lg border border-slate-300 bg-white shadow-2xs text-xs font-bold text-slate-800">
                    <span id="pol_period_label">Bill for the Month of {{ now()->format('F-Y') }}</span>
                    <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <p class="text-[11px] font-medium text-slate-500">*(Auto-updated based on dates in the current bill)</p>
        </div>

        <!-- VENDOR # & NTN # Row -->
        <div class="space-y-1.5 pt-1">
            <div class="text-sm font-extrabold text-slate-900 tracking-wide">
                VENDOR #. <span id="pol_sheet_vendor_no">30394476</span> (<span id="pol_sheet_vendor_type">AGPR</span>)
            </div>
            <div class="inline-flex items-stretch border border-slate-300 rounded-md overflow-hidden text-xs">
                <span class="px-3 py-1 bg-slate-200 font-extrabold text-slate-700 border-r border-slate-300">NTN #.</span>
                <span id="pol_sheet_ntn" class="px-3 py-1 bg-white font-mono font-bold text-slate-900">1423507-2</span>
            </div>
        </div>

        <!-- Inline Bill No., Cost Centre, Organization Name -->
        <div class="pol-inline-header-grid pt-1">
            <div style="display:flex;align-items:center;gap:8px;">
                <label class="text-xs font-extrabold text-slate-800 whitespace-nowrap">Bill No.</label>
                <input type="text" id="pol_inline_bill_no" class="w-full rounded-md border-slate-300 text-xs font-mono font-bold py-1.5 px-2.5 focus:border-cyan-500 focus:ring-cyan-500" placeholder="e.g. 11710">
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <label class="text-xs font-extrabold text-slate-800 whitespace-nowrap">Cost Centre:</label>
                <input type="text" id="pol_inline_cost_center" class="w-full rounded-md border-slate-300 text-xs font-mono font-bold py-1.5 px-2.5 focus:border-cyan-500 focus:ring-cyan-500" placeholder="e.g. KQ-0123">
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <label class="text-xs font-extrabold text-slate-800 whitespace-nowrap">Organization Name:</label>
                <input type="text" id="pol_inline_org_name" readonly class="w-full rounded-md border-slate-300 bg-slate-50 text-xs font-semibold text-slate-800 py-1.5 px-2.5" placeholder="Select Department or Cost Centre above">
            </div>
        </div>

        <!-- POL 10-Column Structured Invoice Table -->
        <div class="border border-slate-300 rounded-lg overflow-visible">
            <div class="overflow-x-auto overflow-y-visible">
                <table class="w-full border-collapse text-xs" id="pol-invoice-table">
                    <thead>
                        <tr class="bg-slate-200/80 text-slate-800 border-b border-slate-300">
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[115px]">Date</th>
                            <th class="p-2 border-r border-slate-300 text-center font-extrabold min-w-[140px]">
                                <div class="flex flex-col items-center gap-1">
                                    <select id="pol_global_vehicle_type" onchange="applyGlobalPolVehicleType(this.value)" class="w-full rounded border-slate-300 bg-white text-[11px] font-extrabold text-slate-800 py-1 px-2 focus:border-cyan-500">
                                        <option value="Vehicle #.">Vehicle #</option>
                                        <option value="Generator">Generator</option>
                                        <option value="Motor Cycle">Motor Cycle</option>
                                        <option value="CNG">CNG</option>
                                    </select>
                                </div>
                            </th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[105px]">Amount</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[115px]">Qty In Ltr.</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[120px]">Rate</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[105px]">Premier<br>Rate Per Ltr.</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[105px]">Diesel<br>Rate Per Ltr.</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold w-20">Oil</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold w-24">Brake Oil</th>
                            <th class="p-2.5 border-r border-slate-300 text-center font-extrabold min-w-[165px]">
                                Accessories<br><span class="text-[10px] font-medium text-slate-600">(Oil Filter, Air Filter, Diesel Filter)</span>
                            </th>
                            <th class="p-2 text-center w-10"></th>
                        </tr>
                    </thead>
                    <tbody id="pol-items-body" class="divide-y divide-slate-200 bg-white"></tbody>
                    <tfoot>
                        <tr class="bg-slate-200/75 border-t-2 border-slate-400 font-black text-slate-900">
                            <td class="p-2.5 border-r border-slate-300 text-center">TOTAL</td>
                            <td class="p-2.5 border-r border-slate-300 text-center text-slate-500">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center font-mono" id="pol_total_amount_cell">0/-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center font-mono" id="pol_total_qty_cell">0.000 Ltrs.</td>
                            <td class="p-2.5 border-r border-slate-300 text-center text-slate-500">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center text-slate-500">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center text-slate-500">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center font-mono text-slate-600" id="pol_total_oil_cell">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center font-mono text-slate-600" id="pol_total_brake_cell">-</td>
                            <td class="p-2.5 border-r border-slate-300 text-center font-mono text-slate-600" id="pol_total_acc_cell">-</td>
                            <td class="p-2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="addPolRow()" class="px-4 py-2 rounded-lg bg-[#1b3b66] hover:bg-[#102644] text-white text-xs font-extrabold shadow-xs transition inline-flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Add POL Date Row
            </button>
            <div class="flex items-center gap-2 text-[11px] text-slate-600">
                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">Auto</span>
                <span>Click any <strong>Date</strong> cell to pick a working day &amp; auto-fetch official DB fuel rate (Weekends &amp; holidays are frozen).</span>
            </div>
        </div>
    </div>
</div>

<!-- Floating Monthly Frozen-Weekend Calendar Popover -->
<div id="pol-calendar-popover" class="hidden pol-cal-popover-box">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
        <button type="button" onclick="shiftPolCalendarMonth(-1)" style="width:26px;height:26px;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;font-weight:800;cursor:pointer;">&lsaquo;</button>
        <div id="pol_cal_month_title" style="font-weight:800;color:#0f172a;font-size:12.5px;">January 2026</div>
        <button type="button" onclick="shiftPolCalendarMonth(1)" style="width:26px;height:26px;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;font-weight:800;cursor:pointer;">&rsaquo;</button>
    </div>
    <div class="pol-cal-weekdays">
        <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
    </div>
    <div id="pol_cal_grid" class="pol-cal-grid-wrap"></div>
    <div style="margin-top:8px;padding-top:7px;border-top:1px solid #e2e8f0;text-align:center;font-size:10.5px;font-weight:700;color:#475569;">
        Gray = Weekend/Holiday (Frozen)
    </div>
</div>
