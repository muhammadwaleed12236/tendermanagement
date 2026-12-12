@component('cheques._layout', [
    'title' => 'Cheque Details & Deductions Registry — Cheque List',
    'subtitle' => 'View, search, filter, print, or export all saved two-sheet cheque batches',
    'backUrl' => route('cheques.index'),
    'backLabel' => 'Back to Dashboard',
])
    @slot('headerRight')
        <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green" style="padding:6px 13px;font-size:12px;">+ New Cheque Entry</a>
    @endslot

    <!-- 5 Horizontal KPI Cards with Left Icons -->
    <div class="chq-kpi-grid-5">
        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#eff6ff 0%,#ffffff 100%);border-color:#bfdbfe;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#dbeafe;color:#1d4ed8;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#1e40af;text-transform:uppercase;">Total Batches</div>
                <div style="font-size:21px;font-weight:900;color:#0f172a;">{{ number_format($kpis['total_batches']) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#e0f2fe 0%,#ffffff 100%);border-color:#bae6fd;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#bae6fd;color:#0369a1;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#0369a1;text-transform:uppercase;">Total Cheques</div>
                <div style="font-size:21px;font-weight:900;color:#0f172a;">{{ number_format($kpis['total_cheques']) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#ecfdf5 0%,#ffffff 100%);border-color:#a7f3d0;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#d1fae5;color:#047857;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#047857;text-transform:uppercase;">Total Bill Amount</div>
                <div style="font-size:16px;font-weight:900;color:#0f172a;">Rs. {{ number_format($kpis['total_bill'], 0) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#fff1f2 0%,#ffffff 100%);border-color:#fecdd3;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#ffe4e6;color:#be123c;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#be123c;text-transform:uppercase;">Total Deduction</div>
                <div style="font-size:16px;font-weight:900;color:#be123c;">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
            </div>
        </div>

        <div class="chq-kpi-box" style="background:linear-gradient(135deg,#fefce8 0%,#ffffff 100%);border-color:#fde047;display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;border-radius:9px;background:#fef08a;color:#854d0e;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg style="width:20px;height:20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div>
                <div style="font-size:11px;font-weight:700;color:#854d0e;text-transform:uppercase;">Total Payable</div>
                <div style="font-size:16px;font-weight:900;color:#713f12;">Rs. {{ number_format($kpis['total_net_payable'], 0) }}</div>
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
            <form method="GET" action="{{ route('cheques.list') }}" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;align-items:end;">
                <div>
                    <label class="chq-label">Batch No.</label>
                    <input type="text" name="batch_no" value="{{ request('batch_no') }}" list="list-batch-opts" placeholder="CHQ-2026-..." class="chq-input">
                    <datalist id="list-batch-opts">
                        @foreach($batchOptions as $bo)
                            <option value="{{ $bo }}">
                        @endforeach
                    </datalist>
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
                    <label class="chq-label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="chq-input">
                </div>
                <div>
                    <label class="chq-label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="chq-input">
                </div>
                <div style="display:flex;align-items:center;gap:8px;">
                    <button type="submit" class="chq-btn chq-btn-blue" style="height:35px;flex:1;">Search</button>
                    <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-light" style="height:35px;flex:1;">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Cheque Batches Table Card -->
    <div class="chq-section-card">
        <div class="chq-section-bar-navy">
            <div style="display:flex;align-items:center;gap:8px;">
                <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>Cheque Batches</span>
            </div>
            <span style="font-size:11.5px;font-weight:700;background:rgba(255,255,255,0.16);padding:2px 10px;border-radius:9999px;">
                {{ number_format($batches->total()) }} Total Records
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table class="chq-table-navy">
                <thead>
                    <tr>
                        <th style="text-align:center;width:44px;">S.#</th>
                        <th style="text-align:left;">Batch No.</th>
                        <th style="text-align:center;">Entry Date</th>
                        <th style="text-align:left;">Cost Centre</th>
                        <th style="text-align:left;">Department</th>
                        <th style="text-align:center;">Total Cheques</th>
                        <th style="text-align:right;">Bill Amount</th>
                        <th style="text-align:right;">Total Deduction</th>
                        <th style="text-align:right;">Amount to be Paid</th>
                        <th style="text-align:center;">Status</th>
                        <th class="no-print" style="text-align:center;width:130px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($batches as $idx => $b)
                        @php $s = $b->sheetSummary('department_copy'); @endphp
                        <tr>
                            <td style="text-align:center;font-weight:700;color:#475569;">{{ $batches->firstItem() + $idx }}</td>
                            <td style="font-weight:800;">
                                <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" style="color:#0d62d9;text-decoration:none;">{{ $b->batch_no }}</a>
                            </td>
                            <td style="text-align:center;color:#475569;">{{ $b->entry_date?->format('d-m-Y') }}</td>
                            <td style="font-weight:700;color:#334155;">{{ $b->cost_center ?: '-' }}</td>
                            <td style="font-weight:800;color:#0f172a;">{{ $b->department_name ?: ($b->department?->name ?? '-') }}</td>
                            <td style="text-align:center;font-weight:800;">{{ $s['count'] }}</td>
                            <td style="text-align:right;font-weight:700;">Rs. {{ number_format($s['billAmt'], 2) }}</td>
                            <td style="text-align:right;font-weight:700;color:#be123c;">Rs. {{ number_format($s['deduction'], 2) }}</td>
                            <td class="chq-net-cell" style="text-align:right;">Rs. {{ number_format($s['netPayable'], 2) }}</td>
                            <td style="text-align:center;">
                                <span style="display:inline-flex;align-items:center;gap:3px;padding:3px 9px;border-radius:9999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">&#10003; Saved</span>
                            </td>
                            <td class="no-print" style="text-align:center;white-space:nowrap;">
                                <div style="display:inline-flex;align-items:center;gap:4px;">
                                    <a href="{{ route('cheques.batch.edit', $b) }}" title="Edit Batch" style="width:26px;height:26px;border-radius:6px;background:#dbeafe;color:#1d4ed8;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id, 'print' => 1]) }}" title="Print Batch" style="width:26px;height:26px;border-radius:6px;background:#f1f5f9;color:#334155;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                                    </a>
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" title="View Details" style="width:26px;height:26px;border-radius:6px;background:#d1fae5;color:#047857;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    </a>
                                    <form method="POST" action="{{ route('cheques.batch.destroy', $b) }}" onsubmit="return confirm('Delete Batch {{ $b->batch_no }} permanently?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Batch" style="width:26px;height:26px;border-radius:6px;border:none;background:#fee2e2;color:#dc2626;display:inline-flex;align-items:center;justify-content:center;cursor:pointer;">
                                            <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="padding:28px;text-align:center;color:#94a3b8;font-weight:600;">No cheque batch records found matching the active filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" style="text-align:right;background:#0a3678;color:#ffffff;">Grand Total</td>
                        <td style="text-align:center;background:#0a3678;color:#ffffff;">{{ number_format($kpis['total_cheques']) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#ffffff;">Rs. {{ number_format($kpis['total_bill'], 2) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#fecdd3;">Rs. {{ number_format($kpis['total_deduction'], 2) }}</td>
                        <td style="text-align:right;background:#0a3678;color:#fef08a;">Rs. {{ number_format($kpis['total_net_payable'], 2) }}</td>
                        <td colspan="2" style="background:#0a3678;"></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($batches->hasPages())
            <div class="no-print" style="padding:12px 16px;border-top:1px solid #e2e8f0;background:#f8fbff;">
                {{ $batches->links() }}
            </div>
        @endif
    </div>

    <!-- Bottom 5 Even Buttons -->
    <div class="no-print chq-bottom-5">
        <a href="{{ route('cheques.list.export', request()->query()) }}" class="chq-btn chq-btn-green">Export to Excel</a>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-red">Export to PDF</button>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-navy">Print Report</button>
        <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-purple">Batch Summary</a>
        <a href="{{ route('cheques.backup') }}" class="chq-btn chq-btn-orange">Data Backup</a>
    </div>
@endcomponent
