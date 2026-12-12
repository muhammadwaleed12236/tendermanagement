@component('cheques._layout', [
    'title' => 'Cheque Summary Report – Cost Centre & Department Wise',
    'subtitle' => 'Consolidated Cost Centre & Department Wise Cheque Summary',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    <!-- 5 Horizontal KPI Cards -->
    <div class="chq-kpi-grid-5">
        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#eff6ff 0%,#ffffff 100%);border-color:#bfdbfe;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#1e40af;text-transform:uppercase;">Total Batches</div>
                <div style="font-size:21px;font-weight:900;color:#0f172a;">{{ number_format($grand['total_batches']) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#e0f2fe 0%,#ffffff 100%);border-color:#bae6fd;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#bae6fd;color:#0369a1;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;">Total Cheques</div>
                <div style="font-size:21px;font-weight:900;color:#0f172a;">{{ number_format($grand['total_cheques']) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#ecfdf5 0%,#ffffff 100%);border-color:#a7f3d0;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#d1fae5;color:#047857;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;">Total Bill Amount</div>
                <div style="font-size:16px;font-weight:900;color:#0f172a;">Rs. {{ number_format($grand['total_bill_amount'], 0) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#fff1f2 0%,#ffffff 100%);border-color:#fecdd3;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#ffe4e6;color:#be123c;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#be123c;text-transform:uppercase;">Total Deduction</div>
                <div style="font-size:16px;font-weight:900;color:#be123c;">Rs. {{ number_format($grand['total_deduction'], 0) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#fefce8 0%,#ffffff 100%);border-color:#fde047;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#fef08a;color:#854d0e;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#854d0e;text-transform:uppercase;">Total Payable</div>
                <div style="font-size:16px;font-weight:900;color:#713f12;">Rs. {{ number_format($grand['total_payable'] ?? $grand['net_payable'], 0) }}</div>
            </div>
        </div>
    </div>

    <!-- Search & Filter Blue-Header Card -->
    <div class="chq-section-card no-print">
        <div class="chq-section-bar">
            <div style="display:flex;align-items:center;gap:8px;">
                <svg style="width:15px;height:15px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <span>Search &amp; Filter</span>
            </div>
        </div>
        <div class="chq-card-body">
            <form method="GET" action="{{ route('cheques.reports.summary') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;align-items:end;">
                <div>
                    <label class="chq-label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="chq-input">
                </div>
                <div>
                    <label class="chq-label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="chq-input">
                </div>
                <div>
                    <label class="chq-label">Cost Centre</label>
                    <select name="cost_center" class="chq-input">
                        <option value="">All Cost Centres</option>
                        @foreach($costCenters as $cc)
                            <option value="{{ $cc }}" {{ request('cost_center') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="chq-label">Department Name</label>
                    <select name="department_id" class="chq-input">
                        <option value="">All Departments</option>
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="chq-label">Group By</label>
                    <select name="group_by" class="chq-input" style="font-weight:700;color:#0a3678;">
                        <option value="cost_center_department" {{ $groupBy === 'cost_center_department' ? 'selected' : '' }}>Cost Centre &amp; Department</option>
                        <option value="cost_center" {{ $groupBy === 'cost_center' ? 'selected' : '' }}>Cost Centre Only</option>
                        <option value="department" {{ $groupBy === 'department' ? 'selected' : '' }}>Department Only</option>
                    </select>
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <button type="submit" class="chq-btn chq-btn-blue" style="height:35px;flex:1;">Search</button>
                    <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-light" style="height:35px;flex:1;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- ONLY 7-Column Consolidated Cost Centre & Department Wise Summary Table -->
    <div class="chq-section-card">
        <div class="chq-section-bar-navy">
            <div style="display:flex;align-items:center;gap:8px;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Cost Centre &amp; Department Wise Summary</span>
            </div>
            <span style="font-size:11.5px;font-weight:700;background:rgba(255,255,255,0.16);padding:2px 10px;border-radius:9999px;">
                {{ count($rows) }} Summary Groups
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table class="chq-table-navy">
                <thead>
                    <tr>
                        <th style="text-align:center;width:48px;">S.#</th>
                        <th style="text-align:left;">Cost Centre</th>
                        <th style="text-align:left;">Department Name</th>
                        <th style="text-align:center;">Total Cheques</th>
                        <th style="text-align:right;">Bill Amount</th>
                        <th style="text-align:right;">Deduction</th>
                        <th style="text-align:right;">Amount to be Paid</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $idx => $r)
                        <tr>
                            <td style="text-align:center;font-weight:700;color:#475569;">{{ $idx + 1 }}</td>
                            <td style="font-weight:700;color:#334155;">{{ $r['cost_center'] }}</td>
                            <td style="font-weight:800;color:#0f172a;">{{ $r['department_name'] }}</td>
                            <td style="text-align:center;font-weight:800;">{{ number_format($r['cheques_count']) }}</td>
                            <td style="text-align:right;font-weight:700;">Rs. {{ number_format($r['bill_amount'], 2) }}</td>
                            <td style="text-align:right;font-weight:700;color:#be123c;">Rs. {{ number_format($r['total_deduction'], 2) }}</td>
                            <td class="chq-net-cell" style="text-align:right;">Rs. {{ number_format($r['net_payable'], 2) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="padding:28px;text-align:center;color:#94a3b8;font-weight:600;">No summary data found for the selected criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align:right;background:#0a3678;color:#ffffff;">Grand Total</td>
                        <td style="text-align:center;background:#0a3678;color:#ffffff;">{{ number_format($grand['total_cheques']) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#ffffff;">Rs. {{ number_format($grand['total_bill_amount'], 2) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#fecdd3;">Rs. {{ number_format($grand['total_deduction'], 2) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#fef08a;">Rs. {{ number_format($grand['net_payable'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <!-- Bottom 5 Even Buttons -->
    <div class="no-print chq-bottom-5">
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-blue">Print Summary</button>
        <a href="{{ route('cheques.reports.summary.export', request()->query()) }}" class="chq-btn chq-btn-green">Export to Excel</a>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-red">Export to PDF</button>
        <a href="{{ route('cheques.reports.summary', array_merge(request()->query(), ['group_by' => 'cost_center'])) }}" class="chq-btn chq-btn-emerald">Cost Centre Report</a>
        <a href="{{ route('cheques.reports.summary', array_merge(request()->query(), ['group_by' => 'department'])) }}" class="chq-btn chq-btn-purple">Department Report</a>
    </div>
@endcomponent
