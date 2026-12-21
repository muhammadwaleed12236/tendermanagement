<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $queryStr = http_build_query(request()->only(['search', 'date_from', 'date_to', 'cost_centre', 'department_id', 'entry_type', 'col_sn', 'col_date', 'col_cc', 'col_dept', 'col_desc']));
        $printUrl = route('expenses.module.cash-flow.print') . ($queryStr ? '?' . $queryStr : '');
        $directPrintUrl = $printUrl . ($queryStr ? '&autoprint=1' : '?autoprint=1');
        $exportUrl = route('expenses.module.cash-flow.export') . ($queryStr ? '?' . $queryStr : '');
    @endphp

    <div class="dcc-shell" x-data="{ creditModalOpen: false }">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success"><span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span></div>
            @endif

            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => 'Expenditure & Cash Flow Tracker',
                'hubSubtitle' => 'Detailed Record of Credits, Debits, and Real-Time Balance',
                'hubIcon' => 'fa-solid fa-money-bill-transfer',
                'showDeptTools' => true,
            ])

            {{-- Locked Curved-Tab Card (2px solid #1565C0 Blue Border) --}}
            <div class="exp-lock-card">
                <div class="exp-lock-strip">
                    <div class="exp-lock-tab-group">
                        <div class="exp-lock-tab">
                            <span class="exp-lock-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-chart-simple"></i>
                            </span>
                            <span>Expenditure &amp; Cash Flow Tracker</span>
                        </div>
                        <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="exp-lock-strip-right">
                        <button type="button" @click="creditModalOpen = true" class="exp-btn-primary" style="height:34px;font-size:12.5px;background:#087A20;border-color:#066119;">
                            <i class="fa-solid fa-plus"></i>
                            <span>Record Inflow (Credit)</span>
                        </button>
                        <a href="{{ $printUrl }}" target="_blank" class="exp-btn-outline" style="height:34px;font-size:12.5px;border-color:#9DC0EC;">
                            <i class="fa-solid fa-print"></i>
                            <span>Print View</span>
                        </a>
                        <a href="{{ $directPrintUrl }}" target="_blank" class="exp-btn-primary" style="height:34px;font-size:12.5px;">
                            <i class="fa-solid fa-print"></i>
                            <span>Direct Print</span>
                        </a>
                        <a href="{{ $exportUrl }}" class="exp-btn-navy" style="height:34px;font-size:12.5px;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span>Export Excel</span>
                        </a>
                    </div>
                </div>

                {{-- Top 3 Locked Curved-Wave KPI Cards (Ref: 2 Export Data.png) --}}
                <div style="padding:16px 18px 4px;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;">
                    <div class="exp-wave-kpi kpi-green">
                        <div class="exp-wave-kpi-ico" aria-hidden="true">
                            <i class="fa-solid fa-coins"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Total Credit (Inflow)</div>
                            <div class="exp-wave-kpi-val" style="color:#15803D;">{{ number_format($totalCredit, 2) }} <i class="fa-solid fa-arrow-up" style="font-size:15px;"></i></div>
                            <div class="exp-wave-kpi-sub">All recorded inflows</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>

                    <div class="exp-wave-kpi kpi-maroon">
                        <div class="exp-wave-kpi-ico" style="background:#DC2626;" aria-hidden="true">
                            <i class="fa-solid fa-circle-arrow-down"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Total Debit (Outflow)</div>
                            <div class="exp-wave-kpi-val" style="color:#991B1B;">{{ number_format($totalDebit, 2) }} <i class="fa-solid fa-arrow-down" style="font-size:15px;"></i></div>
                            <div class="exp-wave-kpi-sub">All paid disbursements</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>

                    <div class="exp-wave-kpi kpi-blue">
                        <div class="exp-wave-kpi-ico" aria-hidden="true">
                            <i class="fa-solid fa-scale-balanced"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl">Current Balance</div>
                            <div class="exp-wave-kpi-val">{{ number_format($currentBalance, 2) }}</div>
                            <div class="exp-wave-kpi-sub">Real-time ledger balance</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                </div>

                {{-- Global Search & Filter Toolbar --}}
                <div style="padding:12px 18px 0;">
                    <form method="GET" action="{{ route('expenses.module.cash-flow') }}" id="cf-filter-form" style="display:flex;flex-wrap:wrap;align-items:flex-end;gap:10px;background:#F8FBFF;border:1.5px solid #B6D4F6;border-radius:11px;padding:12px 14px;">
                        <div style="flex:1 1 200px;">
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Global Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search description, CC, reference..." class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">From Date</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">To Date</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="exp-input">
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Cost Center</label>
                            <select name="cost_centre" class="exp-select">
                                <option value="">All</option>
                                @foreach($costCentres as $cc)
                                    @if($cc->code)
                                        <option value="{{ $cc->code }}" {{ request('cost_centre') === $cc->code ? 'selected' : '' }}>{{ $cc->code }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Department</label>
                            <select name="department_id" class="exp-select">
                                <option value="">All</option>
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="exp-label" style="display:block;margin-bottom:3px;">Type</label>
                            <select name="entry_type" class="exp-select">
                                <option value="">All</option>
                                <option value="credit" {{ request('entry_type') === 'credit' ? 'selected' : '' }}>Credit (Inflow)</option>
                                <option value="debit" {{ request('entry_type') === 'debit' ? 'selected' : '' }}>Debit (Outflow)</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <button type="submit" class="exp-btn-primary">
                                <i class="fa-solid fa-filter"></i><span>Filter</span>
                            </button>
                            <a href="{{ route('expenses.module.cash-flow') }}" class="exp-btn-outline">
                                <i class="fa-solid fa-rotate-left"></i><span>Reset</span>
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Locked Cash Flow Table with Inline Column Filters & Highlighted Credits --}}
                <div class="exp-lock-table-wrap">
                    <div class="exp-lock-table-outer">
                        <table class="exp-lock-table">
                            <thead>
                                <tr>
                                    <th style="width:68px;white-space:nowrap;">Sr. No.</th>
                                    <th>Date</th>
                                    <th>Cost Centre</th>
                                    <th>Department</th>
                                    <th>Description / Particulars</th>
                                    <th>Credit (Inflow)<br>(+)</th>
                                    <th>Debit (Outflow)<br>(-)</th>
                                    <th>Balance</th>
                                </tr>
                                <tr>
                                    <th style="padding:4px;background:#EFF5FC;"><input form="cf-filter-form" type="text" name="col_sn" value="{{ request('col_sn') }}" placeholder="#" class="exp-input" style="height:28px;font-size:11.5px;text-align:center;"></th>
                                    <th style="padding:4px;background:#EFF5FC;"><input form="cf-filter-form" type="text" name="col_date" value="{{ request('col_date') }}" placeholder="Filter date" class="exp-input" style="height:28px;font-size:11.5px;"></th>
                                    <th style="padding:4px;background:#EFF5FC;"><input form="cf-filter-form" type="text" name="col_cc" value="{{ request('col_cc') }}" placeholder="Filter CC" class="exp-input" style="height:28px;font-size:11.5px;"></th>
                                    <th style="padding:4px;background:#EFF5FC;"><input form="cf-filter-form" type="text" name="col_dept" value="{{ request('col_dept') }}" placeholder="Filter dept" class="exp-input" style="height:28px;font-size:11.5px;"></th>
                                    <th style="padding:4px;background:#EFF5FC;"><input form="cf-filter-form" type="text" name="col_desc" value="{{ request('col_desc') }}" placeholder="Filter particulars..." class="exp-input" style="height:28px;font-size:11.5px;"></th>
                                    <th colspan="3" style="padding:4px;background:#EFF5FC;text-align:center;">
                                        <button form="cf-filter-form" type="submit" class="exp-btn-outline exp-btn-sm" style="height:28px;border-color:#9DC0EC;">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                            <span>Apply Col Filters</span>
                                        </button>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $row)
                                    @php $isCredit = $row['credit'] > 0; @endphp
                                    <tr>
                                        <td style="font-weight:700;">{{ str_pad((string) $row['sn'], 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                        <td><span class="exp-badge exp-badge-blue">{{ $row['cost_centre'] }}</span></td>
                                        <td><strong>{{ $row['department_name'] }}</strong></td>
                                        <td>{{ $row['description'] }}</td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:800;{{ $isCredit ? 'background:#FDE68A;color:#78350F;' : 'color:#64748B;' }}">
                                            {{ number_format($row['credit'], 2) }}
                                        </td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:600;color:#991B1B;">
                                            {{ number_format($row['debit'], 2) }}
                                        </td>
                                        <td style="font-variant-numeric:tabular-nums;font-weight:800;color:#0B2863;background:#F0F7FF;">
                                            {{ number_format($row['balance'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="exp-empty">No chronological Cash Flow entries recorded yet. Paid expenses log Debits automatically; use <strong>+ Record Inflow (Credit)</strong> for advances/credits.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(!empty($rows))
                                <tfoot>
                                    <tr>
                                        <td colspan="5" style="text-align:right;background:#0052B4;color:#FFFFFF;padding-right:16px;">TOTALS</td>
                                        <td style="background:#DCFCE7;color:#14532D;font-variant-numeric:tabular-nums;">{{ number_format($totalCredit, 2) }}</td>
                                        <td style="background:#FEE2E2;color:#991B1B;font-variant-numeric:tabular-nums;">{{ number_format($totalDebit, 2) }}</td>
                                        <td style="background:#DBEAFE;color:#0B2863;font-variant-numeric:tabular-nums;">{{ number_format($currentBalance, 2) }}</td>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

        </div>

        {{-- Modal: Record Inflow (Credit) --}}
        <div x-show="creditModalOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="creditModalOpen = false">
            <div class="exp-modal exp-modal-sm" x-transition>
                <form method="POST" action="{{ route('expenses.module.cash-flow.credit') }}">
                    @csrf
                    <div class="exp-modal-head" style="background:linear-gradient(135deg,#054D14 0%,#087A20 100%);">
                        <h3 class="exp-modal-title">
                            <i class="fa-solid fa-circle-plus"></i>
                            <span>Record Cash Inflow / Advance Credit</span>
                        </h3>
                        <button type="button" class="exp-modal-close" @click="creditModalOpen = false">&times;</button>
                    </div>
                    <div class="exp-modal-body">
                        <div class="exp-form-rows">
                            <div class="exp-form-row">
                                <label class="exp-label">Date <span class="req">*</span></label>
                                <input type="date" name="entry_date" value="{{ now()->toDateString() }}" required class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Department</label>
                                <select name="department_id" class="exp-select">
                                    <option value="">-- Optional --</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->code }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Cost Center</label>
                                <input type="text" name="cost_centre" placeholder="e.g. KA-8914" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Credit Amount (PKR) <span class="req">*</span></label>
                                <input type="number" step="0.01" min="0.01" name="amount" required placeholder="100000.00" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Payment Source</label>
                                <input type="text" name="payment_source" value="Advance / Bank Inflow" class="exp-input">
                            </div>
                            <div class="exp-form-row">
                                <label class="exp-label">Reference No.</label>
                                <input type="text" name="reference_no" placeholder="Cheque / Ref #" class="exp-input">
                            </div>
                            <div>
                                <label class="exp-label" style="display:block;margin-bottom:4px;">Description / Particulars <span class="req">*</span></label>
                                <textarea name="description" rows="2" required class="exp-textarea" placeholder="e.g. Advance Online Advance Payment Transfer"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="exp-modal-foot">
                        <button type="button" class="exp-btn-outline" @click="creditModalOpen = false">Cancel</button>
                        <button type="submit" class="exp-btn-primary" style="background:#087A20;border-color:#066119;">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Credit Entry</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
