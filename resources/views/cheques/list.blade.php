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

        <div class="chq-card-body">
            <div class="tr-table-wrap">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                            <th>Batch No.</th>
                            <th>Entry Date</th>
                            <th>Cost Centre</th>
                            <th>Department</th>
                            <th>Total<br>Cheques</th>
                            <th>Bill<br>Amount</th>
                            <th>Total<br>Deduction</th>
                            <th>Amount to<br>be Paid</th>
                            <th>Status</th>
                            <th class="no-print" style="width:140px;">Action</th>
                        </tr>
                    </thead>
                <tbody>
                    @forelse($batches as $idx => $b)
                        @php $s = $b->sheetSummary('department_copy'); @endphp
                        <tr>
                            <td style="font-weight:700;color:#475569;">{{ str_pad((string) ($batches->firstItem() + $idx), 2, '0', STR_PAD_LEFT) }}</td>
                            <td style="font-weight:800;">
                                <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" style="color:#0866d9;text-decoration:underline;">{{ $b->batch_no }}</a>
                            </td>
                            <td style="color:#475569;white-space:nowrap;">{{ $b->entry_date?->format('d-m-Y') }}</td>
                            <td style="font-weight:700;color:#334155;">{{ $b->cost_center ?: '-' }}</td>
                            <td style="font-weight:700;color:#0f172a;">{{ $b->department_name ?: ($b->department?->name ?? '-') }}</td>
                            <td style="font-weight:800;">{{ $s['count'] }}</td>
                            <td style="font-weight:700;">Rs. {{ number_format($s['billAmt'], 2) }}</td>
                            <td style="font-weight:700;color:#be123c;">Rs. {{ number_format($s['deduction'], 2) }}</td>
                            <td class="chq-net-cell">Rs. {{ number_format($s['netPayable'], 2) }}</td>
                            <td>
                                <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 10px;border-radius:9999px;background:#dcfce7;color:#166534;font-size:11px;font-weight:800;">&#10003; Saved</span>
                            </td>
                            <td class="no-print" style="white-space:nowrap;">
                                <div style="display:inline-flex;align-items:center;justify-content:center;gap:5px;">
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id]) }}" title="View Details" class="tr-act-btn tr-act-view">
                                        <i class="fa-regular fa-eye text-[12px]"></i>
                                    </a>
                                    <a href="{{ route('cheques.batch.edit', $b) }}" title="Edit Batch" class="tr-act-btn tr-act-edit">
                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                    </a>
                                    <a href="{{ route('cheques.reports.details', ['batch_id' => $b->id, 'print' => 1]) }}" title="Print Batch" class="tr-act-btn tr-act-print">
                                        <i class="fa-solid fa-print text-[11px]"></i>
                                    </a>
                                    <form method="POST" action="{{ route('cheques.batch.destroy', $b) }}"
                                          onsubmit="return window.confirmDelete(this, 'Delete Batch {{ $b->batch_no }} permanently?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Delete Batch" class="tr-act-btn tr-act-delete">
                                            <i class="fa-regular fa-trash-can text-[12px]"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" style="padding:28px;color:#94a3b8;font-weight:600;">No cheque batch records found matching the active filters.</td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5">Grand Total</td>
                        <td>{{ number_format($kpis['total_cheques']) }}</td>
                        <td>Rs. {{ number_format($kpis['total_bill'], 2) }}</td>
                        <td style="color:#be123c;">Rs. {{ number_format($kpis['total_deduction'], 2) }}</td>
                        <td class="chq-net-cell">Rs. {{ number_format($kpis['total_net_payable'], 2) }}</td>
                        <td colspan="2"></td>
                    </tr>
                </tfoot>
                </table>
            </div>

            <div class="no-print mt-3">
                <x-erp-pagination :paginator="$batches" label="entries" />
            </div>
        </div>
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
