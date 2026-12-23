@component('cheques._layout', [
    'title' => 'Cheque Details & Deductions Registry — Cheque List',
    'subtitle' => 'View, Search, Filter, Print or Export All Saved Two-Sheet Cheque Batches',
    'backUrl' => route('cheques.index'),
    'backLabel' => 'Back to Dashboard',
])
    @slot('headerRight')
        <a href="{{ route('cheques.create') }}" class="chq-btn chq-btn-green" style="padding:7px 14px;font-size:12px;">
            <i class="fa-solid fa-plus"></i> New Cheque Entry
        </a>
    @endslot

    <!-- 5 Lock PDF Gradient-Wave KPI Cards (Explicit Icon-Left + Centered Body) -->
    <div class="chq-kpi-grid-5">
        <div class="chq-wave-kpi" style="border-color:#1565C0;background:linear-gradient(180deg,#FFFFFF 0%,#EAF2FD 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#1565C0;border-bottom-color:#07255e;box-shadow:0 8px 18px rgba(21,101,192,0.35);">
                <i class="fa-solid fa-layer-group"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#173870;">Total Batches</div>
                <div class="chq-wave-kpi-val" style="color:#0B2863;">{{ str_pad((string) $kpis['total_batches'], 2, '0', STR_PAD_LEFT) }}</div>
            </div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.65"/>
                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#C9DDF7" fill-opacity="0.95"/>
            </svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#0284C7;background:linear-gradient(180deg,#FFFFFF 0%,#E8F6FE 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#0284C7;border-bottom-color:#0c4a6e;box-shadow:0 8px 18px rgba(2,132,199,0.35);">
                <i class="fa-solid fa-money-check"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#0369A1;">Total Cheques</div>
                <div class="chq-wave-kpi-val" style="color:#0C4A6E;">{{ str_pad((string) $kpis['total_cheques'], 2, '0', STR_PAD_LEFT) }}</div>
            </div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.65"/>
                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#BAE6FD" fill-opacity="0.95"/>
            </svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#059669;background:linear-gradient(180deg,#FFFFFF 0%,#E8F9F1 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#059669;border-bottom-color:#064e3b;box-shadow:0 8px 18px rgba(5,150,105,0.35);">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#065F46;">Total Bill Amount</div>
                <div class="chq-wave-kpi-val" style="color:#064E3B;font-size:19px;">Rs. {{ number_format($kpis['total_bill'], 0) }}</div>
            </div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.65"/>
                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#A7F3D0" fill-opacity="0.95"/>
            </svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#DC2626;background:linear-gradient(180deg,#FFFFFF 0%,#FEF0F0 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#DC2626;border-bottom-color:#7f1d1d;box-shadow:0 8px 18px rgba(220,38,38,0.35);">
                <i class="fa-solid fa-percent"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#991B1B;">Total Deduction</div>
                <div class="chq-wave-kpi-val" style="color:#B91C1C;font-size:19px;">Rs. {{ number_format($kpis['total_deduction'], 0) }}</div>
            </div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.65"/>
                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FECACA" fill-opacity="0.95"/>
            </svg>
        </div>

        <div class="chq-wave-kpi" style="border-color:#D97706;background:linear-gradient(180deg,#FFFFFF 0%,#FEF9C3 100%);">
            <div class="chq-wave-kpi-icon" style="order:0;background:#D97706;border-bottom-color:#78350f;box-shadow:0 8px 18px rgba(217,119,6,0.35);">
                <i class="fa-solid fa-coins"></i>
            </div>
            <div class="chq-wave-kpi-body">
                <div class="chq-wave-kpi-label" style="color:#92400E;">Total Payable</div>
                <div class="chq-wave-kpi-val" style="color:#78350F;font-size:19px;">Rs. {{ number_format($kpis['total_net_payable'], 0) }}</div>
            </div>
            <svg class="chq-wave-kpi-wave" viewBox="0 0 260 28" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0,18 C65,4 145,28 260,8 L260,28 L0,28 Z" fill="#FDE68A" fill-opacity="0.65"/>
                <path d="M0,22 C85,12 165,26 260,14 L260,28 L0,28 Z" fill="#FDE68A" fill-opacity="0.95"/>
            </svg>
        </div>
    </div>

    <!-- Search & Filter Lock PDF Curved-Tab Card -->
    <div class="chq-section-card no-print">
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-blue">
                    <span class="chq-tab-ico"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <span>Search &amp; Filter</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                </svg>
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
                    <button type="submit" class="chq-btn chq-btn-blue" style="height:36px;flex:1;"><i class="fa-solid fa-magnifying-glass"></i> Search</button>
                    <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-light" style="height:36px;flex:1;"><i class="fa-solid fa-rotate-right"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Cheque Batches Table Card (Lock PDF Curved Tab) -->
    <div class="chq-section-card">
        <div class="chq-section-bar">
            <div class="chq-tab-wrap">
                <div class="chq-tab-pill is-blue">
                    <span class="chq-tab-ico"><i class="fa-solid fa-table-list"></i></span>
                    <span>Cheque Batches</span>
                </div>
                <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                </svg>
            </div>
            <span style="font-size:11.5px;font-weight:800;background:#DBEAFE;border:1px solid #93C5FD;color:#0052B4;padding:3px 11px;border-radius:9999px;">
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
                            <td style="font-weight:800;">{{ str_pad((string) $s['count'], 2, '0', STR_PAD_LEFT) }}</td>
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
        <a href="{{ route('cheques.list.export', request()->query()) }}" class="chq-btn chq-btn-green"><i class="fa-solid fa-file-excel"></i> Export to Excel</a>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-red"><i class="fa-solid fa-file-pdf"></i> Export to PDF</button>
        <button type="button" onclick="window.print()" class="chq-btn chq-btn-navy"><i class="fa-solid fa-print"></i> Print Report</button>
        <a href="{{ route('cheques.reports.summary') }}" class="chq-btn chq-btn-purple"><i class="fa-solid fa-chart-pie"></i> Batch Summary</a>
        <a href="{{ route('cheques.backup') }}" class="chq-btn chq-btn-blue"><i class="fa-solid fa-database"></i> Data Backup</a>
    </div>
@endcomponent
