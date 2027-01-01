@component('cheques._layout', [
    'title' => 'Cheque Summary Report – Cost Centre & Department Wise',
    'subtitle' => 'Consolidated Cost Centre & Department Wise Cheque Summary',
    'backUrl' => route('cheques.list'),
    'backLabel' => 'Back to Cheque List',
])
    <!-- 5 Lock PDF Wave KPI Cards -->
    <div class="chq-kpi-grid-5">
        <div class="chq-wave-kpi" style="border-color:#1565C0;background:linear-gradient(180deg,#FFFFFF 0%,#EAF2FD 100%);">
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#173870;">Total Batches</div>
                <div class="chq-wave-kpi-val" style="color:#0B2863;">{{ str_pad((string) $grand['total_batches'], 2, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="chq-wave-kpi-icon" style="background:#1565C0;border-bottom-color:#07255e;"><i class="fa-solid fa-layer-group"></i></div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.95"/></svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#0284C7;background:linear-gradient(180deg,#FFFFFF 0%,#E8F6FE 100%);">
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#0369A1;">Total Cheques</div>
                <div class="chq-wave-kpi-val" style="color:#0C4A6E;">{{ str_pad((string) $grand['total_cheques'], 2, '0', STR_PAD_LEFT) }}</div>
            </div>
            <div class="chq-wave-kpi-icon" style="background:#0284C7;border-bottom-color:#0c4a6e;"><i class="fa-solid fa-money-check"></i></div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.95"/></svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#059669;background:linear-gradient(180deg,#FFFFFF 0%,#E8F9F1 100%);">
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#065F46;">Total Bill Amount</div>
                <div class="chq-wave-kpi-val" style="color:#064E3B;font-size:19px;">Rs. {{ number_format($grand['total_bill_amount'], 0) }}</div>
            </div>
            <div class="chq-wave-kpi-icon" style="background:#059669;border-bottom-color:#064e3b;"><i class="fa-solid fa-file-invoice-dollar"></i></div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.95"/></svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#DC2626;background:linear-gradient(180deg,#FFFFFF 0%,#FEF0F0 100%);">
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#991B1B;">Total Deduction</div>
                <div class="chq-wave-kpi-val" style="color:#B91C1C;font-size:19px;">Rs. {{ number_format($grand['total_deduction'], 0) }}</div>
            </div>
            <div class="chq-wave-kpi-icon" style="background:#DC2626;border-bottom-color:#7f1d1d;"><i class="fa-solid fa-percent"></i></div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.95"/></svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#D97706;background:linear-gradient(180deg,#FFFFFF 0%,#FEF9C3 100%);">
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#92400E;">Total Payable</div>
                <div class="chq-wave-kpi-val" style="color:#78350F;font-size:19px;">Rs. {{ number_format($grand['total_payable'] ?? $grand['net_payable'], 0) }}</div>
            </div>
            <div class="chq-wave-kpi-icon" style="background:#D97706;border-bottom-color:#78350f;"><i class="fa-solid fa-coins"></i></div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FDE68A" fill-opacity="0.65"/><path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FDE68A" fill-opacity="0.95"/></svg>
        </div>
    </div>

    <!-- Search & Filter Curved-Tab Card -->
    <div class="chq-section-card no-print">
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-blue">
                    <span class="chq-tab-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <span>Search &amp; Filter</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" /></svg>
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
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-navy">
                    <span class="chq-tab-ico"><i class="fa-solid fa-building-columns"></i></span>
                    <span>Cost Centre &amp; Department Wise Summary</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#1565C0" /></svg>
            </div>
            <span style="font-size:11.5px;font-weight:800;background:#DBEAFE;border:1px solid #93C5FD;color:#0052B4;padding:3px 11px;border-radius:9999px;">
                {{ count($rows) }} Summary Groups
            </span>
        </div>

        <div class="chq-card-body">
            <div class="tr-table-wrap">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="width:66px;white-space:nowrap;">Sr. No.</th>
                            <th>Cost Centre</th>
                            <th>Department Name</th>
                            <th>Total<br>Cheques</th>
                            <th>Bill<br>Amount</th>
                            <th>Deduction</th>
                            <th>Amount to<br>be Paid</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $idx => $r)
                            <tr>
                                <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                <td style="font-weight:700;color:#334155;">{{ $r['cost_center'] }}</td>
                                <td style="font-weight:800;color:#0f172a;">{{ $r['department_name'] }}</td>
                                <td style="font-weight:800;">{{ number_format($r['cheques_count']) }}</td>
                                <td style="font-weight:700;">Rs. {{ number_format(round($r['bill_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                <td style="font-weight:700;color:#be123c;">Rs. {{ number_format(round($r['total_deduction'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                                <td class="chq-net-cell">Rs. {{ number_format(round($r['net_payable'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="padding:28px;color:#94a3b8;font-weight:600;">No summary data found for the selected criteria.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3">Grand Total</td>
                            <td>{{ number_format($grand['total_cheques']) }}</td>
                            <td>Rs. {{ number_format(round($grand['total_bill_amount'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                            <td style="color:#be123c;">Rs. {{ number_format(round($grand['total_deduction'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                            <td class="chq-net-cell">Rs. {{ number_format(round($grand['net_payable'], 0, PHP_ROUND_HALF_UP), 0) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Bottom 5 Even Buttons Inside Software Action Card -->
    <div class="no-print chq-bottom-bar-card">
        <div class="chq-bottom-5">
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-erp chq-btn-blue"><i class="fa-solid fa-print" style="font-size:15px;"></i><span class="chq-btn-sep" aria-hidden="true"></span><span>Print Summary</span></button>
            <a href="{{ route('cheques.reports.summary.export', request()->query()) }}" class="chq-btn chq-btn-erp chq-btn-green"><i class="fa-solid fa-file-excel" style="font-size:15px;"></i><span class="chq-btn-sep" aria-hidden="true"></span><span>Export to Excel</span></a>
            <button type="button" onclick="window.print()" class="chq-btn chq-btn-erp chq-btn-red"><i class="fa-solid fa-file-pdf" style="font-size:15px;"></i><span class="chq-btn-sep" aria-hidden="true"></span><span>Export to PDF</span></button>
            <a href="{{ route('cheques.reports.summary', array_merge(request()->query(), ['group_by' => 'cost_center'])) }}" class="chq-btn chq-btn-erp chq-excel-theme-btn is-company"><i class="fa-solid fa-layer-group" style="font-size:15px;"></i><span class="chq-btn-sep" aria-hidden="true"></span><span>Cost Centre Report</span></a>
            <a href="{{ route('cheques.reports.summary', array_merge(request()->query(), ['group_by' => 'department'])) }}" class="chq-btn chq-btn-erp chq-excel-theme-btn is-details"><i class="fa-solid fa-building" style="font-size:15px;"></i><span class="chq-btn-sep" aria-hidden="true"></span><span>Department Report</span></a>
        </div>
    </div>
@endcomponent
