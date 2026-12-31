@component('cheques._layout', [
    'title' => 'Cheque Details Report',
    'subtitle' => 'Two-Sheet Cheque & Deductions Reconciliation Report',
    'periodLabel' => $reportPeriod,
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    <style>
        .chq-det-full {
            display: block;
            width: 100%;
        }
        .chq-det-panels-4 {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 14px;
            align-items: stretch;
        }
        @media (min-width: 768px) {
            .chq-det-panels-4 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        @media (min-width: 1220px) {
            .chq-det-panels-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }
        .chq-det-actions-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr);
            gap: 10px;
        }
        @media (min-width: 768px) {
            .chq-det-actions-grid.cols-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .chq-det-actions-grid.cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (min-width: 1120px) {
            .chq-det-actions-grid.cols-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        }
        .chq-det-table-compact th {
            padding: 6px 4px !important;
            font-size: 10.5px !important;
            line-height: 1.2 !important;
            white-space: normal !important;
        }
        .chq-det-table-compact td {
            padding: 6px 4px !important;
            font-size: 11px !important;
        }
        .chq-det-table-compact tfoot td {
            padding: 7px 4px !important;
            font-size: 11px !important;
        }
        .chq-ps-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 9px;
            border-radius: 9px;
            border: 1.5px solid #E2E8F0;
            background: #FFFFFF;
            font-size: 12px;
        }
        .chq-ps-row > span:last-child {
            white-space: nowrap;
            flex-shrink: 0;
        }
        .chq-adv-table-wrap {
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            border: 1.5px solid #DDD6FE;
            border-radius: 10px;
            overflow: hidden;
            background: #FFFFFF;
        }
        .chq-adv-table-wrap table {
            width: 100%;
            height: 100%;
            border-collapse: collapse;
        }
        .chq-adv-table-wrap tbody {
            height: 100%;
        }
        .chq-logic-item {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px 13px;
            border-radius: 10px;
            border: 1.5px solid #DCE7F5;
            background: #F8FBFF;
            flex: 1 1 0;
            font-size: 13px;
            line-height: 1.45;
            color: #1E293B;
        }
        .chq-ps-left {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-weight: 800;
            color: #0B2863;
            min-width: 0;
            line-height: 1.25;
        }
        .chq-ps-ico {
            width: 26px;
            height: 26px;
            border-radius: 7px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            flex-shrink: 0;
        }
        .chq-sheet-subcard {
            border: 1.5px solid #93C5FD;
            border-radius: 12px;
            background: #FFFFFF;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(21, 101, 192, 0.06);
        }
        .chq-sheet-subbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 8px 14px;
            border-bottom: 1.5px solid #CBD5E1;
        }
    </style>

    <div x-data="{ activeTab: @js($reportType) }" style="display:flex;flex-direction:column;gap:14px;">
        <!-- Top Single-Row Filters (Original Layout) -->
        <div class="chq-section-card no-print">
            <div class="chq-card-body">
                <form method="GET" action="{{ route('cheques.reports.details') }}" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:12px;">
                    <div style="flex:1 1 190px;min-width:170px;">
                        <label class="chq-label">Batch No.</label>
                        <select name="batch_id" class="chq-input">
                            <option value="">All Batches (Combined)</option>
                            @foreach($allBatches as $b)
                                <option value="{{ $b->id }}" {{ (string) request('batch_id') === (string) $b->id ? 'selected' : '' }}>
                                    {{ $b->batch_no }} &mdash; {{ $b->department_name ?: ($b->department?->name ?? 'General') }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex:1 1 150px;min-width:140px;">
                        <label class="chq-label">Cost Centre</label>
                        <select name="cost_center" class="chq-input">
                            <option value="">All Cost Centres</option>
                            @foreach($costCenters as $cc)
                                <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex:1 1 160px;min-width:150px;">
                        <label class="chq-label">Department Name</label>
                        <select name="department_id" class="chq-input">
                            <option value="">All Departments</option>
                            @foreach($departments as $d)
                                <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="flex:0 0 auto;">
                        <label class="chq-label">Report Type</label>
                        <div style="display:inline-flex;align-items:center;gap:12px;height:36px;padding:0 12px;border-radius:8px;border:1.5px solid #9DC0EC;background:#f8fafc;font-size:12px;font-weight:700;white-space:nowrap;">
                            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;color:#0866D9;">
                                <input type="radio" name="report_type" value="combined" x-model="activeTab" {{ $reportType === 'combined' ? 'checked' : '' }}>
                                <span>Combined (Sheet-1 + Sheet-2)</span>
                            </label>
                            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;color:#047857;">
                                <input type="radio" name="report_type" value="department_copy" x-model="activeTab" {{ $reportType === 'department_copy' ? 'checked' : '' }}>
                                <span>Department Copy (Sheet-1)</span>
                            </label>
                            <label style="display:inline-flex;align-items:center;gap:5px;cursor:pointer;color:#6D28D9;">
                                <input type="radio" name="report_type" value="office_record" x-model="activeTab" {{ $reportType === 'office_record' ? 'checked' : '' }}>
                                <span>Office Record (Sheet-2)</span>
                            </label>
                        </div>
                    </div>
                    <div style="flex:0 0 auto;">
                        <button type="submit" class="chq-btn chq-btn-blue" style="height:36px;"><i class="fa-solid fa-eye"></i> View Report</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Centered Lock PDF Title Banner + Right Report Period Pill (Original Layout) -->
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
            <div style="flex:1;min-width:260px;background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#ffffff;padding:11px 22px;border-radius:10px;text-align:center;box-shadow:0 4px 12px rgba(9,50,112,0.14);">
                <h2 style="margin:0;font-size:16px;font-weight:800;letter-spacing:0.03em;"
                    x-text="activeTab === 'office_record' ? 'Cheque Details – Office Record (Sheet-2)' : (activeTab === 'department_copy' ? 'Cheque Details – Department Copy (Sheet-1)' : 'Cheque Details – Combined (Sheet-1 & Sheet-2)')">
                    Cheque Details &ndash; Two-Sheet Report
                </h2>
            </div>

            <div style="background:#ffffff;border:1.5px solid #93C5FD;border-radius:10px;padding:9px 16px;font-size:12px;font-weight:700;color:#334155;">
                <span style="color:#64748b;">Report Period:</span>
                <span style="color:#0052B4;font-weight:800;">{{ $reportPeriod }}</span>
            </div>
        </div>

        <!-- Full-Width Detailed Table Card with Interactive 3 Tabs -->
        <div class="chq-det-full">
            <div class="chq-section-card">
                <!-- Interactive Sheet Tabs matching /cheques/create -->
                <div class="chq-sheet-switch-bar no-print">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                        <button type="button" @click="activeTab = 'combined'"
                                class="chq-sheet-switch-btn"
                                :class="activeTab === 'combined' ? 'is-active-blue' : ''">
                            <i class="fa-solid fa-layer-group"></i>
                            <span>Combined View (Sheet-1 + Sheet-2)</span>
                        </button>

                        <button type="button" @click="activeTab = 'department_copy'"
                                class="chq-sheet-switch-btn"
                                :class="activeTab === 'department_copy' ? 'is-active-green' : ''">
                            <i class="fa-solid fa-file-lines"></i>
                            <span>Department Copy (Sheet-1)</span>
                            <span class="chq-sheet-switch-badge">{{ $summaryS1['count'] }}</span>
                        </button>

                        <button type="button" @click="activeTab = 'office_record'"
                                class="chq-sheet-switch-btn"
                                :class="activeTab === 'office_record' ? 'is-active-purple' : ''">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Office Record (Sheet-2)</span>
                            <span class="chq-sheet-switch-badge">{{ $summaryS2['count'] }}</span>
                        </button>
                    </div>
                </div>

                <div class="chq-card-body" style="display:flex;flex-direction:column;gap:16px;">
                    <!-- =========================================================
                         SHEET 1 TABLE: DEPARTMENT COPY
                         ========================================================= -->
                    <div x-show="activeTab === 'combined' || activeTab === 'department_copy'" class="chq-sheet-subcard">
                        <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#ECFDF5 0%,#F8FAFC 100%);">
                            <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#065F46;">
                                <i class="fa-solid fa-building-user"></i>
                                <span>Department Copy (Sheet-1)</span>
                                <span style="padding:1px 8px;border-radius:9999px;background:#DCFCE7;border:1px solid #86EFAC;font-size:11px;">{{ $summaryS1['count'] }} Rows</span>
                            </div>
                        </div>
                        <div class="p-2.5">
                            <div class="tr-table-wrap" style="overflow-x:auto;">
                                <table class="chq-table-navy chq-det-table-compact">
                                    <thead>
                                        <tr>
                                            <th style="white-space:nowrap !important;width:46px;">Sr. No.</th>
                                            <th>Company<br>Name</th>
                                            <th>Token<br>#.</th>
                                            <th>Cheque # /<br>Document #.</th>
                                            <th>Cheque<br>Date</th>
                                            <th>Cheque<br>Amount</th>
                                            <th>Bill<br>Amount</th>
                                            <th>18% GST<br>Amount</th>
                                            <th>5.5% I.Tax<br>Amount</th>
                                            <th>15% SST<br>Amount</th>
                                            <th>15% I.Tax<br>Amount</th>
                                            <th>Vendor<br>Comm.</th>
                                            <th>Total<br>Deduction</th>
                                            <th>Amount to<br>be Paid</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sheet1Items as $idx => $c)
                                            <tr>
                                                <td style="font-weight:700;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="font-weight:700;color:#0f172a;">{{ $c->company_name }}</td>
                                                <td style="font-family:monospace;font-weight:700;">{{ $c->token_number }}</td>
                                                <td style="font-family:monospace;font-weight:800;color:#0a3678;">{{ $c->document_number }}</td>
                                                <td>{{ $c->cheque_date?->format('d-m-Y') }}</td>
                                                <td>{{ number_format((float) round($c->cheque_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td style="font-weight:700;">{{ number_format((float) round($c->bill_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->gst_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->itax_5_5_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->sst_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->itax_15_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->xyz_commission, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td style="font-weight:700;color:#be123c;">{{ number_format((float) round($c->total_deduction, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td class="chq-net-cell">{{ number_format((float) round($c->amount_to_paid_department, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="14" style="padding:24px;color:#94a3b8;font-weight:600;">
                                                    No cheque records found in Department Copy (Sheet-1) for this filter.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5">Total ({{ str_pad((string) $summaryS1['count'], 2, '0', STR_PAD_LEFT) }} Cheques)</td>
                                            <td>{{ number_format(round($summaryS1['cheque_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['bill_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['gst_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['itax_5_5_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['sst_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['itax_15_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS1['xyz_commission'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td style="color:#be123c;">{{ number_format(round($summaryS1['total_deduction'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td class="chq-net-cell">{{ number_format(round($summaryS1['amount_to_paid_department'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- =========================================================
                         SHEET 2 TABLE: OFFICE RECORD (EXACT EXCEL PROFIT LEDGER COLUMNS)
                         ========================================================= -->
                    <div x-show="activeTab === 'combined' || activeTab === 'office_record'" class="chq-sheet-subcard">
                        <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#F5F3FF 0%,#F8FAFC 100%);">
                            <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#5B21B6;">
                                <i class="fa-solid fa-folder-open"></i>
                                <span>Office Record (Sheet-2) &mdash; Cheque Details &amp; Vendor Profit</span>
                                <span style="padding:1px 8px;border-radius:9999px;background:#EDE9FE;border:1px solid #C4B5FD;font-size:11px;">{{ $summaryS2['count'] }} Rows</span>
                            </div>
                        </div>
                        <div class="p-2.5">
                            <div class="tr-table-wrap" style="overflow-x:auto;">
                                <table class="chq-table-navy chq-det-table-compact">
                                    <thead>
                                        <tr>
                                            <th style="white-space:nowrap !important;width:44px;">Sr. No.</th>
                                            <th>Cost<br>Center</th>
                                            <th>Department<br>Name</th>
                                            <th>Company<br>Name</th>
                                            <th>Token<br>Number</th>
                                            <th>Document<br>#.</th>
                                            <th>Cheque<br>Date</th>
                                            <th>Cheque<br>Amount</th>
                                            <th>Bill<br>Amount</th>
                                            <th>SST Diff.<br>Amount</th>
                                            <th>Vendor GST<br>Difference</th>
                                            <th>Other<br>Commission</th>
                                            <th>Vendor<br>Commission</th>
                                            <th>AO 1%</th>
                                            <th>Vendor Total<br>Profit</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sheet2Items as $idx => $c)
                                            <tr>
                                                <td style="font-weight:700;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="font-weight:800;color:#0866D9;">{{ $c->cost_center ?: ($c->batch?->cost_center ?: '-') }}</td>
                                                <td style="font-weight:700;">{{ $c->department_name ?: ($c->batch?->department_name ?: '-') }}</td>
                                                <td style="font-weight:700;color:#0f172a;">{{ $c->company_name }}</td>
                                                <td style="font-family:monospace;font-weight:700;">{{ $c->token_number }}</td>
                                                <td style="font-family:monospace;font-weight:800;color:#0a3678;">{{ $c->document_number }}</td>
                                                <td>{{ $c->cheque_date?->format('d-m-Y') }}</td>
                                                <td style="font-weight:800;">{{ number_format((float) round($c->cheque_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td style="font-weight:800;">{{ number_format((float) round($c->bill_amount, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->sst_difference, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->vendor_gst_difference, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->other_commission, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->our_commission, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td>{{ number_format((float) round($c->ao_commission, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                                <td class="chq-net-cell">{{ number_format((float) round($c->vendor_profit, 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="15" style="padding:24px;color:#94a3b8;font-weight:600;">
                                                    No cheque records found in Office Record (Sheet-2) for this filter.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="7">Grand Total ({{ str_pad((string) $summaryS2['count'], 2, '0', STR_PAD_LEFT) }} Cheques)</td>
                                            <td>{{ number_format(round($summaryS2['cheque_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['bill_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['sst_difference'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['vendor_gst_difference'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['other_commission'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['our_commission'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td>{{ number_format(round($summaryS2['ao_commission'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                            <td class="chq-net-cell">{{ number_format(round($summaryS2['vendor_profit'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom 4 Equal Panels: Payment Summary | Advance Payment Details | Key Logic (Applied) | Report Information -->
        <div class="chq-det-panels-4">
            <!-- Payment Summary -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico"><i class="fa-solid fa-table-list"></i></span>
                            <span x-text="activeTab === 'office_record' ? 'Office Record Profit Summary' : 'Payment Summary'">Payment Summary</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body">
                    <!-- Office Record Summary (when Sheet-2 selected) -->
                    <div x-show="activeTab === 'office_record'" style="display:flex;flex-direction:column;gap:8px;">
                        <div class="chq-ps-row" style="background:#EFF6FF;border-color:#BFDBFE;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#DBEAFE;color:#1D4ED8;"><i class="fa-solid fa-money-check"></i></span>
                                <span>Total Cheque Amount</span>
                            </span>
                            <span style="font-weight:900;color:#0B2863;">Rs. {{ number_format($summaryS2['cheque_amount'], 0) }}</span>
                        </div>
                        <div class="chq-ps-row" style="background:#ECFDF5;border-color:#A7F3D0;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#D1FAE5;color:#047857;"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                                <span>Total Bill Amount</span>
                            </span>
                            <span style="font-weight:900;color:#065F46;">Rs. {{ number_format($summaryS2['bill_amount'], 0) }}</span>
                        </div>
                        <div class="chq-ps-row" style="background:#F0FDFA;border-color:#99F6E4;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#CCFBF1;color:#0F766E;"><i class="fa-solid fa-percent"></i></span>
                                <span>SST + GST Difference</span>
                            </span>
                            <span style="font-weight:900;color:#0F766E;">Rs. {{ number_format($summaryS2['sst_difference'] + $summaryS2['vendor_gst_difference'], 0) }}</span>
                        </div>
                        <div class="chq-ps-row" style="background:#F5F3FF;border-color:#DDD6FE;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#EDE9FE;color:#7C3AED;"><i class="fa-solid fa-coins"></i></span>
                                <span>Other Comm + AO 1%</span>
                            </span>
                            <span style="font-weight:900;color:#5B21B6;">Rs. {{ number_format($summaryS2['other_commission'] + $summaryS2['ao_commission'], 0) }}</span>
                        </div>
                        <div class="chq-ps-row" style="background:#FFF7ED;border-color:#FED7AA;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#FFEDD5;color:#C2410C;"><i class="fa-solid fa-briefcase"></i></span>
                                <span>Vendor Commission</span>
                            </span>
                            <span style="font-weight:900;color:#9A3412;">Rs. {{ number_format($summaryS2['our_commission'], 0) }}</span>
                        </div>
                        <div class="chq-ps-row" style="background:#FEF9C3;border-color:#FDE047;">
                            <span class="chq-ps-left" style="color:#854D0E;">
                                <span class="chq-ps-ico" style="background:#FEF08A;color:#B45309;"><i class="fa-solid fa-sack-dollar"></i></span>
                                <span>Vendor Total Profit</span>
                            </span>
                            <span style="font-weight:900;font-size:14.5px;color:#15803D;">
                                Rs. {{ number_format($summaryS2['vendor_profit'], 0) }}
                            </span>
                        </div>
                    </div>

                    <!-- Department Copy / Combined Summary -->
                    @php
                        $prevOs = (float) ($deptMeta['previous_os_amount'] ?? ($selectedBatch?->previous_os_amount ?? 0));
                        $prevOsDateStr = $deptMeta['previous_os_date'] ?? ($selectedBatch?->previous_os_date?->format('Y-m-d') ?? null);
                        $cashAdvanceItems = !empty($deptMeta['cash_advance_entries'])
                            ? $deptMeta['cash_advance_entries']
                            : ($selectedBatch ? $selectedBatch->cashAdvanceList() : []);
                        $cashAdv = collect($cashAdvanceItems)->sum(fn ($x) => (float) ($x['amount'] ?? 0));
                        $paidAmt = (float) ($deptMeta['paid_amount'] ?? ($selectedBatch?->paid_amount ?? 0));
                        $finalBal = round($summaryS1['amount_to_paid_department'] - $summaryS1['online_fee'] - $prevOs - $advanceData['net_advance'] - $cashAdv - $paidAmt, 2);
                    @endphp
                    <div x-show="activeTab !== 'office_record'" style="display:flex;flex-direction:column;gap:8px;">
                        <div class="chq-ps-row" style="background:#EFF6FF;border-color:#BFDBFE;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#DBEAFE;color:#1D4ED8;"><i class="fa-solid fa-calculator"></i></span>
                                <span>Total Bill Amount</span>
                            </span>
                            <span style="font-weight:900;color:#0B2863;">Rs. {{ number_format($summaryS1['bill_amount'], 0) }}</span>
                        </div>

                        <div class="chq-ps-row" style="background:#FFF1F2;border-color:#FECDD3;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#FFE4E6;color:#BE123C;"><i class="fa-solid fa-coins"></i></span>
                                <span>Total Deduction</span>
                            </span>
                            <span style="font-weight:900;color:#BE123C;">Rs. {{ number_format($summaryS1['total_deduction'], 0) }}</span>
                        </div>

                        <div class="chq-ps-row" style="background:#ECFDF5;border-color:#A7F3D0;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#D1FAE5;color:#047857;"><i class="fa-solid fa-money-bill-wave"></i></span>
                                <span>Net Payable (Department)</span>
                            </span>
                            <span style="font-weight:900;color:#065F46;">Rs. {{ number_format($summaryS1['amount_to_paid_department'], 0) }}</span>
                        </div>

                        <div class="chq-ps-row" style="background:#F5F3FF;border-color:#DDD6FE;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#EDE9FE;color:#7C3AED;"><i class="fa-solid fa-laptop-file"></i></span>
                                <span>Online Payment</span>
                            </span>
                            <span style="font-weight:900;color:#5B21B6;">Rs. {{ number_format($summaryS1['online_fee'], 0) }}</span>
                        </div>

                        @if($prevOs > 0)
                            <div class="chq-ps-row" style="background:#FFF7ED;border-color:#FED7AA;">
                                <span class="chq-ps-left">
                                    <span class="chq-ps-ico" style="background:#FFEDD5;color:#C2410C;"><i class="fa-solid fa-clock-rotate-left"></i></span>
                                    <span>Previous O/S{{ !empty($prevOsDateStr) ? ' (' . \Carbon\Carbon::parse($prevOsDateStr)->format('d M y') . ')' : '' }}</span>
                                </span>
                                <span style="font-weight:900;color:#9A3412;">Rs. {{ number_format($prevOs, 0) }}</span>
                            </div>
                        @endif

                        <div class="chq-ps-row" style="background:#F0FDFA;border-color:#99F6E4;">
                            <span class="chq-ps-left">
                                <span class="chq-ps-ico" style="background:#CCFBF1;color:#0F766E;"><i class="fa-solid fa-wallet"></i></span>
                                <span>Advance Payment</span>
                            </span>
                            <span style="font-weight:900;color:#0F766E;">Rs. {{ number_format($advanceData['net_advance'], 0) }}</span>
                        </div>

                        @if(!empty($cashAdvanceItems))
                            @foreach($cashAdvanceItems as $caItem)
                                @if((float) ($caItem['amount'] ?? 0) > 0)
                                    <div class="chq-ps-row" style="background:#EFF6FF;border-color:#BFDBFE;">
                                        <span class="chq-ps-left">
                                            <span class="chq-ps-ico" style="background:#DBEAFE;color:#1D4ED8;"><i class="fa-solid fa-money-bill"></i></span>
                                            <span>Cash Advance{{ !empty($caItem['date']) ? ' (' . \Carbon\Carbon::parse($caItem['date'])->format('d M y') . ')' : '' }}</span>
                                        </span>
                                        <span style="font-weight:900;color:#0B2863;">Rs. {{ number_format((float) $caItem['amount'], 0) }}</span>
                                    </div>
                                @endif
                            @endforeach
                        @elseif($cashAdv > 0)
                            <div class="chq-ps-row" style="background:#EFF6FF;border-color:#BFDBFE;">
                                <span class="chq-ps-left">
                                    <span class="chq-ps-ico" style="background:#DBEAFE;color:#1D4ED8;"><i class="fa-solid fa-money-bill"></i></span>
                                    <span>Cash Advance</span>
                                </span>
                                <span style="font-weight:900;color:#0B2863;">Rs. {{ number_format($cashAdv, 0) }}</span>
                            </div>
                        @endif

                        @if($paidAmt > 0)
                            <div class="chq-ps-row" style="background:#F0FDF4;border-color:#BBF7D0;">
                                <span class="chq-ps-left">
                                    <span class="chq-ps-ico" style="background:#DCFCE7;color:#15803D;"><i class="fa-solid fa-check-double"></i></span>
                                    <span>Paid Amount</span>
                                </span>
                                <span style="font-weight:900;color:#15803D;">Rs. {{ number_format($paidAmt, 0) }}</span>
                            </div>
                        @endif

                        <div class="chq-ps-row" style="background:#FEF9C3;border-color:#FDE047;">
                            <span class="chq-ps-left" style="color:#854D0E;">
                                <span class="chq-ps-ico" style="background:#FEF08A;color:#B45309;"><i class="fa-solid fa-scale-balanced"></i></span>
                                <span>Balance Amount</span>
                            </span>
                            <span style="font-weight:900;font-size:14.5px;color:{{ $finalBal < 0 ? '#DC2626' : '#15803D' }};">
                                Rs. {{ number_format($finalBal, 0) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advance Payment Details (Purple Curved Tab + Ledger Rows Table) -->
            <div class="chq-section-card is-purple" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar-purple">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-purple">
                            <span class="chq-tab-ico"><i class="fa-solid fa-link"></i></span>
                            <span>Advance Payment Details</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#7C3AED" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;flex:1 1 auto;gap:10px;">
                    <div class="tr-table-wrap chq-adv-table-wrap">
                        <table class="chq-table-navy" style="font-size:12px;">
                            <thead>
                                <tr>
                                    <th style="background:#EDE9FE;color:#5B21B6;border-color:#C4B5FD;">Date</th>
                                    <th style="background:#EDE9FE;color:#5B21B6;border-color:#C4B5FD;">Advance Description</th>
                                    <th style="background:#EDE9FE;color:#5B21B6;border-color:#C4B5FD;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse(($advanceData['rows'] ?? []) as $advRow)
                                    <tr>
                                        <td style="white-space:nowrap;font-weight:600;vertical-align:middle;">{{ $advRow['date'] }}</td>
                                        <td style="font-weight:600;color:#0F172A;vertical-align:middle;">{{ $advRow['description'] }}</td>
                                        <td style="font-weight:800;color:#0B2863;vertical-align:middle;">{{ number_format((float) $advRow['amount'], 0) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" style="padding:18px;color:#94A3B8;font-weight:600;vertical-align:middle;">No advance ledger entries found for selected filter.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" style="background:#FEF9C3;border-color:#FDE047;color:#854D0E;font-weight:800;">Total Advance Payment</td>
                                    <td style="background:#FEF9C3;border-color:#FDE047;color:#0B2863;font-weight:900;">Rs. {{ number_format($advanceData['net_advance'], 0) }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;padding:8px 10px;border-radius:9px;background:#FAF5FF;border:1.5px solid #DDD6FE;font-size:11.5px;font-weight:700;color:#5B21B6;">
                        <span><i class="fa-solid fa-wallet mr-1"></i>Remaining Advance</span>
                        <strong style="font-size:12.5px;white-space:nowrap;">Rs. {{ number_format($advanceData['net_advance'], 0) }}</strong>
                    </div>
                </div>
            </div>

            <!-- Key Logic (Applied) -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-navy">
                            <span class="chq-tab-ico"><i class="fa-solid fa-gear"></i></span>
                            <span>Key Logic (Applied)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#1565C0" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:space-between;flex:1 1 auto;gap:10px;">
                    <div class="chq-logic-item">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
                        <span><strong>Online Payment (Cheque Fee)</strong> is calculated at Rs. 100 per cheque ({{ $summaryS1['count'] }} &times; 100 = Rs. {{ number_format($summaryS1['online_fee'], 0) }}).</span>
                    </div>
                    <div class="chq-logic-item">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
                        <span><strong>Advance Payment</strong> is auto-fetched from Advance Payment Module (Department-wise).</span>
                    </div>
                    <div class="chq-logic-item">
                        <i class="fa-solid fa-circle-check text-emerald-600 text-base shrink-0"></i>
                        <span><strong>Sheet-1 &amp; Sheet-2 Separated:</strong> Department Copy shows Net Payable after deductions; Office Record tracks SST/GST difference &amp; Vendor Profit (Pending Bills stay isolated in their own report).</span>
                    </div>
                </div>
            </div>

            <!-- Card 4: Report Information (Shifted cleanly to bottom 4-card grid) -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico"><i class="fa-solid fa-info"></i></span>
                            <span>Report Information</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:space-between;flex:1 1 auto;gap:7px;font-size:12px;">
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Batch No.</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#0d62d9;word-break:break-word;">{{ $selectedBatch?->batch_no ?? 'Combined' }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Cost Centre</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#0B2863;word-break:break-word;">{{ $selectedBatch?->cost_center ?? (request('cost_center') ?: 'All') }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Department</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#0B2863;word-break:break-word;">{{ $selectedBatch?->department_name ?? ($selectedBatch?->department?->name ?? 'All Departments') }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Entry Date</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#0B2863;">{{ $selectedBatch?->entry_date?->format('d-m-Y') ?? now()->format('d-m-Y') }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Total Cheques</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:900;color:#0B2863;" x-text="activeTab === 'office_record' ? '{{ str_pad((string) $summaryS2['count'], 2, '0', STR_PAD_LEFT) }}' : '{{ str_pad((string) $summaryS1['count'], 2, '0', STR_PAD_LEFT) }}'">
                            {{ str_pad((string) $summaryS1['count'], 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Online Fee</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#047857;">{{ $summaryS1['count'] > 0 ? 'Yes (Rs. ' . number_format($summaryS1['online_fee'], 0) . ')' : 'Rs. 0' }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;padding-bottom:6px;border-bottom:1px solid #f1f5f9;">
                        <span style="color:#475569;font-weight:700;">Advance</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#6D28D9;">Rs. {{ number_format($advanceData['net_advance'], 0) }}</span>
                    </div>
                    <div style="display:grid;grid-template-columns:96px 10px minmax(0,1fr);align-items:start;">
                        <span style="color:#475569;font-weight:700;">Period</span>
                        <span style="font-weight:700;color:#64748b;">:</span>
                        <span style="font-weight:800;color:#0052B4;font-size:11.5px;word-break:break-word;">{{ $reportPeriod }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4 Exact Reference Excel Exports (Combined / Dept Copy / Company Sheet / Cheque Details) -->
        <div class="no-print chq-det-actions-grid cols-4">
            <a href="{{ route('cheques.reports.details.export', array_merge(request()->query(), ['report_type' => 'combined'])) }}" class="chq-btn chq-btn-navy" style="justify-content:center;">
                <i class="fa-solid fa-file-excel"></i> Export Combined Excel (.xlsx)
            </a>
            <a href="{{ route('cheques.reports.details.export', array_merge(request()->query(), ['report_type' => 'department_copy'])) }}" class="chq-btn chq-btn-green" style="justify-content:center;">
                <i class="fa-solid fa-file-excel"></i> Export Dept Copy (.xlsx)
            </a>
            <a href="{{ route('cheques.reports.details.export', array_merge(request()->query(), ['report_type' => 'company_sheet'])) }}" class="chq-btn chq-btn-blue" style="justify-content:center;">
                <i class="fa-solid fa-file-excel"></i> Export Company Sheet (.xlsx)
            </a>
            <a href="{{ route('cheques.reports.details.export', array_merge(request()->query(), ['report_type' => 'office_record'])) }}" class="chq-btn chq-btn-purple" style="justify-content:center;">
                <i class="fa-solid fa-file-excel"></i> Export Cheque Details (.xlsx)
            </a>
        </div>

        <!-- Print & PDF Action Buttons -->
        <div class="no-print chq-det-actions-grid cols-3">
            <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'department_copy', 'print' => 1])) }}" class="chq-btn chq-btn-green" style="justify-content:center;"><i class="fa-solid fa-print"></i> Print Department Report</a>
            <a href="{{ route('cheques.reports.details', array_merge(request()->query(), ['report_type' => 'office_record', 'print' => 1])) }}" class="chq-btn chq-btn-blue" style="justify-content:center;"><i class="fa-solid fa-print"></i> Print Profit Report</a>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-red" style="justify-content:center;"><i class="fa-solid fa-file-pdf"></i> Export PDF</button>
        </div>
    </div>

    @if(request()->boolean('print'))
        <script>window.addEventListener('DOMContentLoaded', () => setTimeout(() => window.print(), 300));</script>
    @endif
@endcomponent
