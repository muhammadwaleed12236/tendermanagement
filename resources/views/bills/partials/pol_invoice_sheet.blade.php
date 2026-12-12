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

<div id="pol-sheet-wrap" class="hidden rounded-xl border border-slate-300 bg-[#f8f9fa] overflow-visible shadow-sm" data-initial-pol-items='@json($existingPolItems)'>
    <!-- Top Dark Navy Bar (POL Billing System) -->
    <div style="background:#1c4775;color:#ffffff;padding:10px 20px;border-radius:10px 10px 0 0;display:flex;align-items:center;justify-content:space-between;gap:12px;">
        <span style="font-size:17px;font-weight:600;letter-spacing:0.01em;">POL Billing System</span>
        <a href="{{ route('fuel-rates.index') }}" target="_blank" style="padding:4px 11px;border-radius:6px;background:rgba(255,255,255,0.16);color:#ffffff;font-size:11px;font-weight:700;text-decoration:none;border:1px solid rgba(255,255,255,0.28);">
            Manage / Import Fuel Rates &rarr;
        </a>
    </div>

    <div style="padding:20px 24px 24px;" class="space-y-4">
        <!-- Centered Underlined BILL / INVOICE + Dynamic Period Banner -->
        <div class="text-center space-y-2.5">
            <div>
                <h2 style="display:inline-block;margin:0;font-size:18px;font-weight:800;color:#111827;text-transform:uppercase;border-bottom:2px solid #111827;padding-bottom:2px;letter-spacing:0.03em;">
                    BILL / INVOICE
                </h2>
            </div>
            <div>
                <span style="display:inline-flex;align-items:center;gap:10px;padding:7px 16px;border-radius:8px;border:1px solid #cbd5e1;background:#ffffff;box-shadow:0 1px 3px rgba(0,0,0,0.06);font-size:13px;font-weight:600;color:#1e293b;">
                    <span id="pol_period_label">Bill for the Month of {{ now()->format('F-Y') }}</span>
                    <svg class="w-4 h-4 text-slate-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </span>
            </div>
            <div style="font-size:12px;color:#475569;font-weight:500;">*(Auto-updated based on dates in the current bill)</div>
        </div>

        <!-- VENDOR #. & NTN #. -->
        <div class="space-y-1.5 pt-1">
            <div style="font-size:14.5px;font-weight:700;color:#111827;">
                VENDOR #. <span id="pol_sheet_vendor_no">30394476</span> (<span id="pol_sheet_vendor_type">AGPR</span>)
            </div>
            <div style="display:inline-flex;align-items:stretch;border:1px solid #cbd5e1;border-radius:6px;overflow:hidden;font-size:13px;background:#ffffff;">
                <span style="padding:4px 12px;background:#e5e7eb;font-weight:700;color:#374151;border-right:1px solid #cbd5e1;">NTN #.</span>
                <span id="pol_sheet_ntn" style="padding:4px 14px;font-weight:600;color:#111827;">1423507-2</span>
            </div>
        </div>

        <!-- Single Horizontal Inline Row: Bill No. | Cost Centre: | Organization Name: -->
        <div class="pol-inline-header-grid pt-1">
            <div style="display:flex;align-items:center;gap:8px;">
                <label style="font-size:13px;font-weight:700;color:#111827;white-space:nowrap;">Bill No.</label>
                <input type="text" id="pol_inline_bill_no" class="pol-head-input" placeholder="">
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <label style="font-size:13px;font-weight:700;color:#111827;white-space:nowrap;">Cost Centre:</label>
                <input type="text" id="pol_inline_cost_center" class="pol-head-input" placeholder="">
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
                <label style="font-size:13px;font-weight:700;color:#111827;white-space:nowrap;">Organization Name:</label>
                <input type="text" id="pol_inline_org_name" readonly class="pol-head-input" style="background:#ffffff;" placeholder="Auto-populated from Cost Centre">
            </div>
        </div>

        <!-- POL 10-Column Structured Invoice Table -->
        <div style="border:1.5px solid #475569;border-radius:8px;overflow:visible;background:#ffffff;">
            <div class="overflow-x-auto overflow-y-visible">
                <table class="w-full border-collapse text-xs" id="pol-invoice-table">
                    <thead>
                        <tr style="background:#dde1e6;color:#111827;border-bottom:1px solid #94a3b8;">
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;min-width:108px;">Date</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;min-width:118px;position:relative;">
                                <input type="hidden" id="pol_global_vehicle_type" value="Vehicle #.">
                                <button type="button" id="pol_vtype_header_btn" onclick="togglePolVehicleMenu(event)" style="display:inline-flex;align-items:center;gap:6px;background:transparent;border:none;font-weight:700;color:#111827;cursor:pointer;font-size:12.5px;">
                                    <span id="pol_vtype_header_label">Vehicle #</span>
                                    <span style="display:inline-flex;align-items:center;justify-content:center;width:15px;height:15px;border-radius:3px;background:#ffffff;border:1px solid #94a3b8;font-size:8px;color:#334155;">&#9660;</span>
                                </button>
                                <div id="pol_vtype_menu" class="hidden" style="position:absolute;top:100%;left:6px;z-index:60;width:142px;background:#ffffff;border:1px solid #94a3b8;border-radius:6px;box-shadow:0 8px 20px rgba(0,0,0,0.16);text-align:left;padding:4px 0;">
                                    @foreach(['Vehicle #.', 'Generator', 'Motor Cycle', 'CNG'] as $opt)
                                        <button type="button" onclick="selectGlobalPolVehicleType('{{ $opt }}')" class="pol-vtype-opt" style="display:block;width:100%;text-align:left;padding:6px 12px;font-size:12px;font-weight:600;color:#1e293b;background:transparent;border:none;cursor:pointer;">{{ $opt }}</button>
                                    @endforeach
                                </div>
                            </th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;min-width:96px;">Amount</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;min-width:118px;">Qty In Ltr.</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;min-width:110px;">Rate</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12px;min-width:105px;">Premier<br>Rate Per Ltr.</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12px;min-width:105px;">Diesel<br>Rate Per Ltr.</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;width:72px;">Oil</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12.5px;width:88px;">Brake Oil</th>
                            <th style="padding:9px 8px;border-right:1px solid #94a3b8;text-align:center;font-weight:700;font-size:12px;min-width:170px;">
                                Accessories<br><span style="font-size:10.5px;font-weight:500;color:#334155;">(Oil Filter, Air Filter, Diesel Filter)</span>
                            </th>
                            <th style="padding:6px;text-align:center;width:32px;"></th>
                        </tr>
                    </thead>
                    <tbody id="pol-items-body" class="divide-y divide-slate-300 bg-white"></tbody>
                    <tfoot>
                        <tr style="background:#f1f5f9;border-top:1.5px solid #475569;font-weight:800;font-size:13px;color:#111827;">
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;">TOTAL</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;" id="pol_total_amount_cell">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;" id="pol_total_qty_cell">00.000 Ltrs.</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;" id="pol_total_oil_cell">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;" id="pol_total_brake_cell">-</td>
                            <td style="padding:9px 8px;border-right:1px solid #cbd5e1;text-align:center;" id="pol_total_acc_cell">-</td>
                            <td style="padding:6px;"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <button type="button" onclick="addPolRow()" style="padding:7px 14px;border-radius:7px;background:#1c4775;color:#ffffff;font-size:12px;font-weight:700;border:none;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                <span>+ Add Date Row</span>
            </button>

            <!-- Active Rate Auto-Fetched Callout Matching Select with Calender.png -->
            <div id="pol_rate_callout" class="hidden" style="display:inline-flex;align-items:center;gap:10px;background:#ffffff;border:1px solid #cbd5e1;border-radius:10px;padding:7px 14px;box-shadow:0 4px 12px rgba(15,23,42,0.08);font-size:11.5px;">
                <span style="padding:2px 8px;border-radius:5px;background:#dcfce7;color:#15803d;font-weight:800;font-size:10.5px;">Auto</span>
                <div>
                    <div style="font-weight:800;color:#0f172a;">Rate Auto-Fetched from Database</div>
                    <div id="pol_rate_callout_sub" style="color:#475569;font-size:11px;">Select any valid weekday date above</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Monthly Frozen-Weekend Calendar Popover Matching Select with Calender.png -->
<div id="pol-calendar-popover" class="hidden pol-cal-popover-box">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;">
        <button type="button" onclick="shiftPolCalendarMonth(-1)" style="width:24px;height:24px;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;font-weight:800;cursor:pointer;">&lsaquo;</button>
        <div id="pol_cal_month_title" style="font-weight:800;color:#0f172a;font-size:12.5px;">January 2026</div>
        <button type="button" onclick="shiftPolCalendarMonth(1)" style="width:24px;height:24px;border-radius:6px;border:1px solid #e2e8f0;background:#f8fafc;font-weight:800;cursor:pointer;">&rsaquo;</button>
    </div>
    <div class="pol-cal-weekdays">
        <span>Sun</span><span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span>
    </div>
    <div id="pol_cal_grid" class="pol-cal-grid-wrap"></div>
    <div style="margin-top:8px;padding-top:7px;border-top:1px solid #e2e8f0;text-align:center;font-size:10.5px;font-weight:700;color:#475569;">
        Gray = Weekend/Holiday (Frozen)
    </div>
</div>
