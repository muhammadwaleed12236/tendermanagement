<x-app-layout>
    <style>
        .ds-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .ds-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .ds-header-card {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .ds-breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 6px;
        }
        .ds-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #0e2443;
            text-decoration: none;
            font-weight: 700;
        }
        .ds-back-link:hover { color: #1f62d6; }
        .ds-cc-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.74rem;
            font-weight: 700;
            background-color: #e8f1ff;
            color: #1f62d6;
        }
        .ds-title {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .ds-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .ds-actions-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
        }
        .ds-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 15px;
            border-radius: 8px;
            font-size: 0.83rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .ds-btn-primary {
            background-color: #1f62d6 !important;
            border: 1px solid #1a54bd !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
        }
        .ds-btn-primary:hover { background-color: #1851b5 !important; }
        .ds-btn-navy {
            background-color: #132c52 !important;
            border: 1px solid #0e2443 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .ds-btn-navy:hover { background-color: #0e2443 !important; }
        .ds-btn-white {
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            color: #0e2443 !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .ds-btn-white:hover { background-color: #f8fafc !important; border-color: #93c5fd !important; color: #1f62d6 !important; }
        .ds-btn-green {
            background-color: #059669 !important;
            border: 1px solid #047857 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.22);
        }
        .ds-btn-green:hover { background-color: #047857 !important; }

        .ds-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1024px) { .ds-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .ds-stats-grid { grid-template-columns: 1fr; } }
        .ds-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 16px 18px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .ds-stat-blue { border-bottom: 3.5px solid #1f62d6; }
        .ds-stat-rose { border-bottom: 3.5px solid #e11d48; }
        .ds-stat-navy { border-bottom: 3.5px solid #0e2443; }
        .ds-stat-green { border-bottom: 3.5px solid #10b981; }
        .ds-stat-card-clickable:hover { border-color: #93c5fd; box-shadow: 0 6px 16px rgba(31, 98, 214, 0.12); }

        .ds-section-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .ds-section-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .ds-section-title {
            font-size: 1.02rem;
            font-weight: 800;
            color: #0e2443;
            margin: 0;
        }
        .ds-section-sub {
            font-size: 0.8rem;
            color: #5b6b82;
            margin: 2px 0 0;
        }
        .ds-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }
        .ds-table thead tr {
            background-color: #0e2443 !important;
            color: #ffffff !important;
        }
        .ds-table thead th {
            padding: 12px 16px;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff !important;
            white-space: nowrap;
        }
        .ds-table tbody tr:nth-child(odd) { background-color: #ffffff; }
        .ds-table tbody tr:nth-child(even) { background-color: #f8fafd; }
        .ds-table tbody tr:hover { background-color: #f1f6fc; }
        .ds-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.84rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .ds-table tfoot tr {
            background-color: #f1f6fb;
            border-top: 2px solid #cbd5e1;
        }
        .ds-table tfoot td {
            padding: 12px 16px;
            font-size: 0.84rem;
            font-weight: 800;
            color: #0e2443;
        }
        .ds-alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.86rem;
        }
        .ds-alert-error {
            background: #fff1f2;
            border: 1px solid #fecdd3;
            color: #9f1239;
            border-radius: 10px;
            padding: 12px 16px;
            font-weight: 600;
            font-size: 0.86rem;
        }
        @media print {
            .no-print { display: none !important; }
            .ds-shell { background: #ffffff; padding: 0; }
        }
    </style>

    <div class="ds-shell">
        <div class="ds-container">

            <!-- Unified Page Header -->
            <div class="ds-header-card">
                <div>
                    <div class="ds-breadcrumb">
                        <a href="{{ route('departments.index') }}" class="ds-back-link">&larr; Back to Departments</a>
                        <span>&bull;</span>
                        <span class="ds-cc-badge">Cost Center: {{ $department->code }}</span>
                    </div>
                    <h1 class="ds-title">{{ $department->name }}</h1>
                    <p class="ds-subtitle">
                        Contact Person: <strong style="color: #0e2443;">{{ $department->head_of_department ?: 'Unassigned' }}</strong>
                        @if($department->contact_no)
                            &nbsp;&bull;&nbsp; Contact No: <strong style="color: #0e2443;">{{ $department->contact_no }}</strong>
                        @endif
                        @if($department->city)
                            &nbsp;&bull;&nbsp; Office Location: <strong style="color: #0e2443;">{{ $department->city }}</strong>
                        @endif
                    </p>
                </div>

                <div class="ds-actions-row no-print">
                    <button type="button"
                            onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }})"
                            class="ds-btn ds-btn-primary">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Manage Detail Budget Heads</span>
                    </button>
                    <a href="{{ route('releases.index', ['department_id' => $department->id]) }}" class="ds-btn ds-btn-white">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        <span>Releases Sheet</span>
                    </a>
                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                        <a href="{{ route('departments.edit', $department) }}" class="ds-btn ds-btn-white">
                            Edit Department
                        </a>
                    @endif
                    <a href="{{ route('bills.create', ['department_id' => $department->id]) }}" class="ds-btn ds-btn-green">
                        + Generate Bill for Dept
                    </a>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="ds-alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="ds-alert-error">{{ session('error') }}</div>
            @endif

            <!-- 4 Financial Budget Metric Cards -->
            <div class="ds-stats-grid">
                <!-- 1. Annual Budget (Clickable to open Head details) -->
                <div class="ds-stat-card ds-stat-blue ds-stat-card-clickable"
                     style="cursor: pointer;"
                     onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }})">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #5b6b82;">Annual Budget</span>
                        <span style="font-size: 0.72rem; font-weight: 700; color: #1f62d6;">Click for Heads &rarr;</span>
                    </div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #0e2443; margin-top: 8px;">PKR {{ number_format($totalAllocated, 2) }}</div>
                    <div style="margin-top: 8px; display: flex; align-items: center; justify-content: space-between; font-size: 0.8rem; color: #475569;">
                        <span>Total approved ceiling</span>
                        <span class="ds-cc-badge">{{ $budgetHeads->count() }} Heads</span>
                    </div>
                </div>

                <!-- 2. Expenditure -->
                <div class="ds-stat-card ds-stat-rose">
                    <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #be123c;">Expenditure</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #be123c; margin-top: 8px;">PKR {{ number_format($totalSpent, 2) }}</div>
                    <div style="font-size: 0.8rem; color: #475569; margin-top: 8px;">Across {{ $department->bills->where('status', 'paid')->count() }} cleared bills</div>
                </div>

                <!-- 3. Released Budget -->
                <div class="ds-stat-card ds-stat-navy">
                    <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #0e2443;">Released Budget</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #1f62d6; margin-top: 8px;">PKR {{ number_format($totalReleased, 2) }}</div>
                    <div style="font-size: 0.8rem; color: #475569; margin-top: 8px;">{{ $department->releases->count() }} Release Tranches (Unreleased: PKR {{ number_format($unreleased, 2) }})</div>
                </div>

                <!-- 4. Released Budget Balance -->
                <div class="ds-stat-card ds-stat-green">
                    <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #047857;">Released Budget Balance</div>
                    <div style="font-size: 1.35rem; font-weight: 800; color: #059669; margin-top: 8px;">PKR {{ number_format($availableReleased, 2) }}</div>
                    <div style="font-size: 0.8rem; color: #047857; font-weight: 600; margin-top: 8px;">&#10003; Available for new product invoices</div>
                </div>
            </div>

            <!-- Detail Object Desc Statement -->
            <div class="ds-section-card">
                <div class="ds-section-head">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span class="ds-cc-badge">{{ $department->code }}</span>
                            <h3 class="ds-section-title">Detail Object Desc Statement</h3>
                        </div>
                        <p class="ds-section-sub">
                            Breakdown of original sanctioned budget, expenditure, releases, and remaining balance across all object heads.
                        </p>
                    </div>
                    <div class="no-print">
                        <button type="button"
                                onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }})"
                                class="ds-btn ds-btn-navy" style="height: 36px; font-size: 0.8rem;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Add / Edit Budget Heads</span>
                        </button>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 88px;">Year</th>
                                <th>Detail Object Desc</th>
                                <th style="text-align: right;">Original Budget</th>
                                <th style="text-align: right;">Expenditure</th>
                                <th style="text-align: right;">Released Budget</th>
                                <th style="text-align: right;">Released Budget Balance</th>
                                <th style="text-align: center; width: 90px;" class="no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($budgetHeads as $head)
                                <tr>
                                    <td style="text-align: center; font-weight: 700; color: #475569;">
                                        {{ $head->year }}
                                    </td>
                                    <td style="font-weight: 700; color: #0e2443;">
                                        {{ $head->head_name }}
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0e2443;">
                                        {{ number_format($head->original_budget) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: {{ $head->expenditure > 0 ? '#be123c' : '#94a3b8' }};">
                                        {{ number_format($head->expenditure) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #1f62d6;">
                                        {{ number_format($head->released_budget) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #047857;">
                                        {{ number_format($head->released_balance) }}
                                    </td>
                                    <td style="text-align: center;" class="no-print">
                                        <form method="POST" action="{{ route('budget-heads.destroy', $head) }}" onsubmit="return confirm('Remove this budget head?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background: transparent; border: none; color: #64748b; cursor: pointer; padding: 4px;" title="Delete head">
                                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 28px 16px; text-align: center; color: #64748b; font-size: 0.84rem;">
                                        No detail object heads recorded yet for this department. Click &ldquo;Add / Edit Budget Heads&rdquo; to allocate ceiling.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total:</td>
                                <td style="text-align: right;">{{ number_format($budgetHeads->sum('original_budget')) }}</td>
                                <td style="text-align: right; color: #be123c;">{{ number_format($budgetHeads->sum('expenditure')) }}</td>
                                <td style="text-align: right; color: #1f62d6;">{{ number_format($budgetHeads->sum('released_budget')) }}</td>
                                <td style="text-align: right; color: #047857;">{{ number_format($budgetHeads->sum(fn($h) => $h->released_balance)) }}</td>
                                <td class="no-print"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Quarterly Budget Releases Management -->
            <div class="ds-section-card">
                <div class="ds-section-head">
                    <div>
                        <h3 class="ds-section-title">Quarterly Budget Releases (Tranches)</h3>
                        <p class="ds-section-sub">Government fund releases per quarter to allow departmental spending</p>
                    </div>

                    @if(Auth::user()->isAdmin() && $unreleased > 0)
                        <button type="button" onclick="document.getElementById('release-modal').classList.toggle('hidden')" class="ds-btn ds-btn-primary no-print" style="height: 36px; font-size: 0.8rem;">
                            + Release New Quarter Funds
                        </button>
                    @endif
                </div>

                <!-- Quick Inline Release Form (Head-wise Release Allocation) -->
                @if(Auth::user()->isAdmin())
                    <div id="release-modal" class="{{ $errors->any() ? '' : 'hidden' }} p-6 bg-slate-50 border-b border-slate-200">
                        <form method="POST" action="{{ route('departments.releases.store', $department) }}" class="space-y-5" id="dept-release-form">
                            @csrf

                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-200 pb-3">
                                <div>
                                    <h4 class="font-bold text-sm" style="color: #0e2443;">Fund Release Authorization Form</h4>
                                    <p class="text-xs text-slate-500">Allocate quarterly authorized release per Detail Object Head. (Max Unreleased Ceiling: PKR {{ number_format($unreleased, 2) }})</p>
                                </div>
                                <div class="ds-cc-badge" style="padding: 6px 12px;">
                                    Total Release: <span id="form-total-release-badge" style="margin-left: 4px;">PKR 0.00</span>
                                </div>
                            </div>

                            <!-- Basic Notification Info -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Quarter / Tranche <span class="text-rose-500">*</span></label>
                                    <select name="quarter" required class="w-full text-xs rounded-lg border-slate-300">
                                        <option value="Q1 (Jul - Sep)">Q1 (Jul - Sep)</option>
                                        <option value="Q2 (Oct - Dec)">Q2 (Oct - Dec)</option>
                                        <option value="Q3 (Jan - Mar)">Q3 (Jan - Mar)</option>
                                        <option value="Q4 (Apr - Jun)">Q4 (Apr - Jun)</option>
                                        <option value="Special Supplementary Tranche">Special Supplementary Tranche</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Financial Year <span class="text-rose-500">*</span></label>
                                    <input type="text" name="financial_year" value="2026-2027" required class="w-full text-xs rounded-lg border-slate-300 font-medium">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Release Date <span class="text-rose-500">*</span></label>
                                    <input type="date" name="release_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Sanction / Notification Ref #</label>
                                    <input type="text" name="reference_no" placeholder="e.g. FD/EXP/2026/049" class="w-full text-xs rounded-lg border-slate-300">
                                </div>
                            </div>

                            @if($budgetHeads->isNotEmpty())
                                <!-- Head-wise Release Allocation Table -->
                                <div class="space-y-3">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <label class="block text-xs font-bold" style="color: #0e2443;">
                                            Allocate Release per Detail Object Head ({{ $budgetHeads->count() }} Heads)
                                        </label>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <div class="inline-flex items-center rounded-lg border border-slate-300 bg-white overflow-hidden">
                                                <span class="px-2 py-1 text-[11px] font-bold text-slate-500 bg-slate-50 border-r border-slate-200 select-none">Auto %</span>
                                                <input type="number"
                                                       id="custom-release-pct"
                                                       step="0.01"
                                                       min="0"
                                                       max="100"
                                                       placeholder="e.g. 25"
                                                       class="w-16 px-2 py-1 text-xs font-bold text-slate-800 text-right border-0 focus:ring-0 focus:outline-none"
                                                       oninput="applyCustomPercentage(this.value)">
                                                <span class="px-1.5 py-1 text-xs font-bold text-slate-500 select-none">%</span>
                                            </div>

                                            <button type="button" onclick="setCustomPercentage(25)" class="px-2.5 py-1 text-[11px] font-semibold bg-blue-50 hover:bg-blue-100 text-blue-700 rounded border border-blue-200 transition">
                                                Auto 25% (Q1)
                                            </button>
                                            <button type="button" onclick="setCustomPercentage(38.75)" class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded border border-emerald-200 transition">
                                                Auto 38.75%
                                            </button>
                                            <button type="button" onclick="clearHeadReleases()" class="px-2 py-1 text-[11px] font-semibold text-rose-500 hover:text-rose-700 transition">
                                                Clear
                                            </button>
                                        </div>
                                    </div>

                                    <div class="border border-slate-200 rounded-xl overflow-hidden max-h-80 overflow-y-auto">
                                        <table class="ds-table" style="font-size: 0.78rem;">
                                            <thead class="sticky top-0 z-10">
                                                <tr>
                                                    <th>Detail Object Desc</th>
                                                    <th style="text-align: right;">Original Budget</th>
                                                    <th style="text-align: right;">Expenditure</th>
                                                    <th style="text-align: right;">Released Budget</th>
                                                    <th style="text-align: right;">Released Budget Balance</th>
                                                    <th style="text-align: right; width: 170px;">Tranche Release (PKR)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($budgetHeads as $h)
                                                    @php
                                                        $headUnreleased = max(0, (float) $h->original_budget - (float) $h->released_budget);
                                                        $headBalance = max(0, (float) $h->released_budget - (float) $h->expenditure);
                                                    @endphp
                                                    <tr>
                                                        <td style="font-weight: 700; color: #0e2443;">{{ $h->head_name }}</td>
                                                        <td style="text-align: right; font-weight: 600;" data-orig="{{ (float) $h->original_budget }}">{{ number_format($h->original_budget) }}</td>
                                                        <td style="text-align: right; font-weight: 600; color: {{ $h->expenditure > 0 ? '#be123c' : '#94a3b8' }};">{{ number_format($h->expenditure) }}</td>
                                                        <td style="text-align: right; font-weight: 700; color: #1f62d6;">{{ number_format($h->released_budget) }}</td>
                                                        <td style="text-align: right; font-weight: 700; color: #047857;">{{ number_format($headBalance) }}</td>
                                                        <td style="text-align: right;">
                                                            <input type="number"
                                                                   step="0.01"
                                                                   min="0"
                                                                   max="{{ $headUnreleased > 0 ? $headUnreleased : '' }}"
                                                                   name="heads[{{ $h->id }}][amount]"
                                                                   data-orig="{{ (float) $h->original_budget }}"
                                                                   placeholder="0"
                                                                   class="head-release-input w-full text-xs rounded-lg border-slate-300 py-1.5 font-bold text-right text-emerald-700 focus:ring-emerald-500 focus:border-emerald-500"
                                                                   oninput="recalculateTotalRelease()">
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                            <tfoot class="sticky bottom-0 z-10">
                                                <tr>
                                                    <td colspan="5">Total Tranche Release:</td>
                                                    <td style="text-align: right; color: #047857;" id="table-total-release">PKR 0.00</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            @else
                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Release Amount (PKR) <span class="text-rose-500">*</span></label>
                                    <input type="number" step="0.01" min="1" max="{{ $unreleased }}" name="amount" id="lump-sum-amount" placeholder="e.g. 5000000" required class="w-full text-xs rounded-lg border-slate-300 font-bold">
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs font-bold uppercase text-slate-700 mb-1">Remarks / Purpose</label>
                                <input type="text" name="remarks" placeholder="e.g. 1st Quarter Budget Release sanction order..." class="w-full text-xs rounded-lg border-slate-300">
                            </div>

                            <div class="flex items-center justify-end gap-3 pt-2 border-t border-slate-200">
                                <button type="button" onclick="document.getElementById('release-modal').classList.add('hidden')" class="ds-btn ds-btn-white" style="height: 36px;">
                                    Cancel
                                </button>
                                <button type="submit" id="btn-submit-release" class="ds-btn ds-btn-navy" style="height: 36px;">
                                    Authorize Head-wise Release
                                </button>
                            </div>
                        </form>
                    </div>

                    <script>
                        function recalculateTotalRelease() {
                            const inputs = document.querySelectorAll('.head-release-input');
                            let total = 0;
                            inputs.forEach(inp => {
                                const val = parseFloat(inp.value) || 0;
                                total += val;
                            });

                            const formatted = 'PKR ' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                            const badge = document.getElementById('form-total-release-badge');
                            const tableTot = document.getElementById('table-total-release');
                            if (badge) badge.textContent = formatted;
                            if (tableTot) tableTot.textContent = formatted;

                            const btn = document.getElementById('btn-submit-release');
                            if (btn && total > 0) {
                                btn.textContent = 'Authorize Release (' + formatted + ')';
                            } else if (btn) {
                                btn.textContent = 'Authorize Head-wise Release';
                            }
                        }

                        function applyCustomPercentage(val) {
                            const pct = parseFloat(val);
                            if (isNaN(pct) || pct < 0) {
                                clearHeadReleases(false);
                                return;
                            }
                            const ratio = pct / 100;
                            const inputs = document.querySelectorAll('.head-release-input');
                            inputs.forEach(inp => {
                                const orig = parseFloat(inp.getAttribute('data-orig')) || 0;
                                if (orig > 0) {
                                    inp.value = Math.round(orig * ratio);
                                }
                            });
                            recalculateTotalRelease();
                        }

                        function setCustomPercentage(pct) {
                            const input = document.getElementById('custom-release-pct');
                            if (input) input.value = pct;
                            applyCustomPercentage(pct);
                        }

                        function autoFillHeadRelease(percentage) {
                            setCustomPercentage(percentage * 100);
                        }

                        function clearHeadReleases(clearPctInput = true) {
                            if (clearPctInput) {
                                const input = document.getElementById('custom-release-pct');
                                if (input) input.value = '';
                            }
                            const inputs = document.querySelectorAll('.head-release-input');
                            inputs.forEach(inp => {
                                inp.value = '';
                            });
                            recalculateTotalRelease();
                        }
                    </script>
                @endif

                <!-- Releases Table -->
                <div style="overflow-x: auto;">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th>Release Date</th>
                                <th>Quarter / Tranche</th>
                                <th>Sanction Ref #</th>
                                <th style="text-align: right;">Released Amount</th>
                                <th>Remarks</th>
                                <th>Authorized By</th>
                                <th style="text-align: center;" class="no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($department->releases as $release)
                                <tr>
                                    <td style="font-weight: 700; color: #0e2443;">
                                        {{ $release->release_date->format('d M, Y') }}
                                    </td>
                                    <td>
                                        <span class="ds-cc-badge">{{ $release->quarter }} ({{ $release->financial_year }})</span>
                                    </td>
                                    <td style="color: #475569;">
                                        {{ $release->reference_no ?: '---' }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #1f62d6;">
                                        PKR {{ number_format($release->amount, 2) }}
                                    </td>
                                    <td style="color: #5b6b82;">
                                        {{ $release->remarks ?: 'General Authorized Release' }}
                                    </td>
                                    <td style="color: #475569;">
                                        {{ $release->creator ? $release->creator->name : 'System Admin' }}
                                    </td>
                                    <td style="text-align: center;" class="no-print">
                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('releases.destroy', $release) }}" onsubmit="return confirm('Revoke this release?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background: transparent; border: none; color: #dc2626; font-weight: 700; font-size: 0.78rem; cursor: pointer;">
                                                    Revoke
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" style="padding: 28px 16px; text-align: center; color: #64748b;">
                                        No releases authorized yet. Click &ldquo;+ Release New Quarter Funds&rdquo; to authorize budget spending.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        @if($department->releases->count() > 0)
                            <tfoot>
                                <tr>
                                    <td colspan="3">Total Authorized Releases:</td>
                                    <td style="text-align: right; color: #1f62d6;">PKR {{ number_format($totalReleased, 2) }}</td>
                                    <td colspan="3" style="font-size: 0.78rem; color: #5b6b82;">(Remaining Unreleased: PKR {{ number_format($unreleased, 2) }})</td>
                                </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            </div>

            <!-- Invoices & Bills Incurred under this Department -->
            <div class="ds-section-card">
                <div class="ds-section-head">
                    <div>
                        <h3 class="ds-section-title">Departmental Invoices &amp; Running Bills ({{ $department->bills->count() }})</h3>
                        <p class="ds-section-sub">Bills processed within the released budget envelope</p>
                    </div>
                    <a href="{{ route('bills.create', ['department_id' => $department->id]) }}" class="ds-btn ds-btn-green no-print" style="height: 36px; font-size: 0.8rem;">
                        + Generate Bill
                    </a>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($department->bills as $bill)
                        <div class="p-5 hover:bg-slate-50 transition flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="ds-cc-badge">{{ $bill->bill_number }}</span>
                                    <span class="text-sm font-bold" style="color: #0e2443;">{{ $bill->vendor ? ($bill->vendor->company_name ?: $bill->vendor->name) : 'Department Direct' }}</span>
                                </div>
                                <div class="text-xs text-slate-600 mt-1 font-medium">
                                    {{ $bill->milestone_description }}
                                </div>
                                <div class="text-xs text-slate-500 mt-0.5">
                                    Date: {{ $bill->invoice_date->format('M d, Y') }} &bull; Products Billed: <strong style="color: #0e2443;">{{ $bill->items->count() }} Items</strong>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="text-right">
                                    <div class="text-base font-extrabold" style="color: #0e2443;">PKR {{ number_format($bill->net_amount, 2) }}</div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold mt-0.5
                                        @if($bill->status === 'paid') bg-emerald-50 text-emerald-700
                                        @elseif($bill->status === 'approved') bg-blue-50 text-blue-700
                                        @elseif($bill->status === 'verified_by_dept') bg-blue-50 text-blue-700
                                        @elseif($bill->status === 'rejected') bg-rose-50 text-rose-700
                                        @else bg-amber-50 text-amber-700 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $bill->status)) }}
                                    </span>
                                </div>
                                <a href="{{ route('bills.show', $bill) }}" class="ds-btn ds-btn-white no-print" style="height: 34px; padding: 0 12px; font-size: 0.78rem;">
                                    View
                                </a>
                            </div>
                        </div>
                    @empty
                        <div style="padding: 32px 16px; text-align: center; font-size: 0.85rem; color: #64748b;">
                            No bills generated for this department yet.
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    <!-- Budget Detail & Object Heads Allocation Modal (Title Case / Abcd style) -->
    <div id="budget-detail-modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-8 flex flex-col max-h-[92vh]">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 text-white flex items-center justify-between shrink-0" style="background: #0e2443;">
                <div>
                    <div class="flex items-center gap-2">
                        <span id="modal-head-dept-code" class="ds-cc-badge">{{ $department->code }}</span>
                        <h3 class="text-base font-bold text-white tracking-wide" id="modal-head-dept-name">{{ $department->name }}</h3>
                    </div>
                    <p class="text-xs text-slate-300 mt-0.5">Detail Object Desc &amp; Head-wise Budget Allocation (Original &amp; Released Breakdown)</p>
                </div>
                <button type="button" onclick="closeBudgetDetailModal()" class="text-slate-300 hover:text-white text-2xl font-bold leading-none p-1 transition">&times;</button>
            </div>

            <!-- Department Budget Summary Pill Bar -->
            <div class="px-6 py-3 bg-slate-50 border-b border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs shrink-0">
                <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                    <span class="text-[11px] font-bold text-slate-500 block">Sanctioned Ceiling</span>
                    <span class="text-sm font-black text-slate-800 font-mono" id="modal-dept-allocated-badge">PKR {{ number_format($totalAllocated) }}</span>
                </div>
                <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                    <span class="text-[11px] font-bold text-indigo-600 block">Allocated in Heads</span>
                    <span class="text-sm font-black text-indigo-700 font-mono" id="modal-dept-heads-sum">PKR 0.00</span>
                </div>
                <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                    <span class="text-[11px] font-bold text-amber-600 block">Unallocated Ceiling</span>
                    <span class="text-sm font-black text-amber-700 font-mono" id="modal-dept-unallocated">PKR 0.00</span>
                </div>
                <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                    <span class="text-[11px] font-bold text-emerald-600 block">Total Released in Heads</span>
                    <span class="text-sm font-black text-emerald-700 font-mono" id="modal-dept-heads-released">PKR 0.00</span>
                </div>
            </div>

            <!-- Modal Body: Scrollable Table of Heads -->
            <div class="p-6 overflow-y-auto space-y-5 flex-1">
                
                <!-- Table (Unified Navy Theme) -->
                <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <table class="ds-table" style="font-size: 0.78rem;">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 64px;">Year</th>
                                <th>Detail Object Desc</th>
                                <th style="text-align: right;">Original Budget</th>
                                <th style="text-align: right;">Expenditure</th>
                                <th style="text-align: right;">Released Budget</th>
                                <th style="text-align: right;">Released Budget Balance</th>
                                <th style="text-align: center; width: 70px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="modal-heads-tbody" class="divide-y divide-slate-100 font-sans">
                            <!-- Populated dynamically via JS -->
                        </tbody>
                        <tfoot class="bg-slate-50 border-t-2 border-slate-300 font-bold text-xs font-mono">
                            <tr>
                                <td colspan="2" class="py-3 px-3 text-slate-900 font-sans font-bold">Total:</td>
                                <td class="py-3 px-3 text-right text-slate-900" id="modal-foot-original">0</td>
                                <td class="py-3 px-3 text-right text-rose-600" id="modal-foot-expenditure">0</td>
                                <td class="py-3 px-3 text-right text-indigo-700" id="modal-foot-released">0</td>
                                <td class="py-3 px-3 text-right text-emerald-700 bg-emerald-50/50" id="modal-foot-balance">0</td>
                                <td class="py-3 px-3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Add New Head Form Card -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between border-b border-slate-200 pb-2">
                        <h4 class="font-bold text-xs text-slate-800 flex items-center gap-1.5">
                            <span class="w-5 h-5 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-[10px]">+</span>
                            Add / Allocate Budget to Object Head
                        </h4>
                        <span class="text-[10px] text-slate-500">Assign ceiling & released funds</span>
                    </div>

                    <form id="add-head-form" onsubmit="submitAddHeadForm(event)" class="space-y-3">
                        <input type="hidden" id="form-dept-id" value="{{ $department->id }}">
                        
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                            <!-- Standard Code Picker -->
                            <div class="sm:col-span-5">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Select Detail Object Desc / Head</label>
                                <select id="form-head-preset" onchange="onHeadPresetChange(this.value)" class="w-full text-xs rounded-lg border-slate-300 py-1.5 font-medium text-slate-700">
                                    <option value="">-- Choose Standard Object Head --</option>
                                    <option value="A03302-WATER">A03302-WATER</option>
                                    <option value="A03806-TRANSPORTATION OF GOODS">A03806-TRANSPORTATION OF GOODS</option>
                                    <option value="A03901-STATIONERY">A03901-STATIONERY</option>
                                    <option value="A03902-PRINTING AND PUBLICATION">A03902-PRINTING AND PUBLICATION</option>
                                    <option value="A03905-NEWSPAPERS, PERIODICALS AND BOOKS">A03905-NEWSPAPERS, PERIODICALS AND BOOKS</option>
                                    <option value="A03906-UNIFORMS AND PROTECTIVE CLOTHING">A03906-UNIFORMS AND PROTECTIVE CLOTHING</option>
                                    <option value="A03919-PAYMENTS TO OTHER FOR SERVICES RENDER">A03919-PAYMENTS TO OTHER FOR SERVICES RENDER</option>
                                    <option value="A03942-COST OF OTHER STORES">A03942-COST OF OTHER STORES</option>
                                    <option value="A03955-OTHER STORE - TEAR GAS/ COMPUTER STATS">A03955-OTHER STORE - TEAR GAS/ COMPUTER STATS</option>
                                    <option value="A03970-OTHERS">A03970-OTHERS</option>
                                    <option value="A12101-MACHINERY AND EQUIPMENT">A12101-MACHINERY AND EQUIPMENT</option>
                                    <option value="A12201-FURNITURE AND FIXTURES">A12201-FURNITURE AND FIXTURES</option>
                                    <option value="A12701-HARDWARE">A12701-HARDWARE</option>
                                    <option value="A12702-SOFTWARE">A12702-SOFTWARE</option>
                                    <option value="A12703-I.T. EQUIPMENT">A12703-I.T. EQUIPMENT</option>
                                    <option value="CUSTOM">-- Custom Object Head --</option>
                                </select>
                                <input type="text" id="form-head-custom" placeholder="e.g. A03999-SPECIAL PROCUREMENT" class="hidden w-full text-xs rounded-lg border-slate-300 mt-1 py-1.5 font-mono">
                            </div>

                            <!-- Original Budget Input -->
                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Total Original Budget (PKR) <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.01" min="0" id="form-head-original" placeholder="0" required class="w-full text-xs rounded-lg border-slate-300 py-1.5 font-mono font-bold text-right text-slate-800">
                            </div>

                            <!-- Released Budget Input -->
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Released Budget (PKR)</label>
                                <input type="number" step="0.01" min="0" id="form-head-released" placeholder="0" class="w-full text-xs rounded-lg border-slate-300 py-1.5 font-mono font-bold text-right text-indigo-700">
                            </div>

                            <!-- Submit Button -->
                            <div class="sm:col-span-2">
                                <button type="submit" id="btn-save-head" class="w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition">
                                    + Add Head
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="px-6 py-3 bg-slate-100 border-t border-slate-200 flex items-center justify-between shrink-0">
                <span class="text-[11px] text-slate-500">Changes are saved directly to this department's ledger.</span>
                <button type="button" onclick="closeBudgetDetailModal()" class="px-4 py-1.5 bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold rounded-lg transition">
                    Done / Close
                </button>
            </div>
        </div>
    </div>

    <!-- Script for Dynamic Budget Heads Modal -->
    <script>
        let currentModalDeptId = {{ $department->id }};

        function openBudgetDetailModal(deptId, deptName, deptCode, originalBudget) {
            currentModalDeptId = deptId;
            document.getElementById('form-dept-id').value = deptId;
            document.getElementById('modal-head-dept-name').textContent = deptName;
            document.getElementById('modal-head-dept-code').textContent = deptCode;
            document.getElementById('modal-dept-allocated-badge').textContent = 'PKR ' + Number(originalBudget).toLocaleString();

            document.getElementById('budget-detail-modal-overlay').classList.remove('hidden');
            loadBudgetHeads(deptId);
        }

        function closeBudgetDetailModal() {
            document.getElementById('budget-detail-modal-overlay').classList.add('hidden');
            window.location.reload();
        }

        function onHeadPresetChange(val) {
            const customInput = document.getElementById('form-head-custom');
            if (val === 'CUSTOM') {
                customInput.classList.remove('hidden');
                customInput.focus();
            } else {
                customInput.classList.add('hidden');
            }
        }

        function loadBudgetHeads(deptId) {
            const tbody = document.getElementById('modal-heads-tbody');
            tbody.innerHTML = `<tr><td colspan="7" class="py-6 text-center text-slate-400">Loading budget heads...</td></tr>`;

            fetch(`/departments/${deptId}/budget-heads?year=2026`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                renderModalHeads(data);
            })
            .catch(err => {
                tbody.innerHTML = `<tr><td colspan="7" class="py-4 text-center text-rose-500">Error loading heads.</td></tr>`;
            });
        }

        let loadedHeads = [];
        let editingHeadId = null;

        function renderModalHeads(data) {
            const tbody = document.getElementById('modal-heads-tbody');
            const heads = data.heads || [];
            loadedHeads = heads;
            const totals = data.totals || {};

            document.getElementById('modal-dept-heads-sum').textContent = 'PKR ' + Number(totals.original_budget || 0).toLocaleString();
            document.getElementById('modal-dept-unallocated').textContent = 'PKR ' + Number(totals.unallocated || 0).toLocaleString();
            document.getElementById('modal-dept-heads-released').textContent = 'PKR ' + Number(totals.released_budget || 0).toLocaleString();

            document.getElementById('modal-foot-original').textContent = Number(totals.original_budget || 0).toLocaleString();
            document.getElementById('modal-foot-expenditure').textContent = Number(totals.expenditure || 0).toLocaleString();
            document.getElementById('modal-foot-released').textContent = Number(totals.released_budget || 0).toLocaleString();
            document.getElementById('modal-foot-balance').textContent = Number(totals.released_balance || 0).toLocaleString();

            if (heads.length === 0) {
                tbody.innerHTML = `<tr><td colspan="7" class="py-6 text-center text-slate-400">No budget heads added yet. Select a head below to allocate budget.</td></tr>`;
                return;
            }

            let html = '';
            heads.forEach(h => {
                const balance = Math.max(0, (parseFloat(h.released_budget) || 0) - (parseFloat(h.expenditure) || 0));
                html += `
                    <tr class="hover:bg-slate-50 transition">
                        <td class="py-2.5 px-3 text-center font-mono text-slate-600 font-bold">${h.year || '2026'}</td>
                        <td class="py-2.5 px-3 font-mono font-bold text-slate-800">${escapeHtml(h.head_name)}</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-slate-900">${Number(h.original_budget).toLocaleString()}</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold ${h.expenditure > 0 ? 'text-rose-600' : 'text-slate-400'}">${Number(h.expenditure).toLocaleString()}</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-indigo-700">${Number(h.released_budget).toLocaleString()}</td>
                        <td class="py-2.5 px-3 text-right font-mono font-bold text-emerald-700 bg-emerald-50/40">${Number(balance).toLocaleString()}</td>
                        <td class="py-2.5 px-3 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button" onclick="editBudgetHead(${h.id})" class="text-slate-400 hover:text-indigo-600 transition" title="Edit head amounts">
                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </button>
                                <button type="button" onclick="deleteBudgetHead(${h.id})" class="text-slate-400 hover:text-rose-600 transition" title="Delete head">
                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                `;
            });
            tbody.innerHTML = html;
        }

        function editBudgetHead(id) {
            const h = loadedHeads.find(item => item.id == id);
            if (!h) return;

            editingHeadId = id;
            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');

            let found = false;
            for (let i = 0; i < presetSelect.options.length; i++) {
                if (presetSelect.options[i].value === h.head_name) {
                    presetSelect.selectedIndex = i;
                    found = true;
                    break;
                }
            }

            if (!found) {
                presetSelect.value = 'CUSTOM';
                customInput.value = h.head_name;
                customInput.classList.remove('hidden');
            } else {
                customInput.classList.add('hidden');
            }

            document.getElementById('form-head-original').value = h.original_budget;
            document.getElementById('form-head-released').value = h.released_budget;

            const btn = document.getElementById('btn-save-head');
            btn.textContent = 'Update Head';
            btn.className = 'w-full py-2 px-3 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold rounded-lg shadow-sm transition';

            let cancelBtn = document.getElementById('btn-cancel-edit-head');
            if (!cancelBtn) {
                cancelBtn = document.createElement('button');
                cancelBtn.type = 'button';
                cancelBtn.id = 'btn-cancel-edit-head';
                cancelBtn.textContent = 'Cancel Edit';
                cancelBtn.className = 'w-full py-1 px-2 bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] font-semibold rounded-lg transition mt-1';
                cancelBtn.onclick = resetHeadForm;
                btn.parentNode.appendChild(cancelBtn);
            }
            cancelBtn.style.display = 'block';
        }

        function resetHeadForm() {
            editingHeadId = null;
            document.getElementById('form-head-preset').value = '';
            const custom = document.getElementById('form-head-custom');
            custom.value = '';
            custom.classList.add('hidden');
            document.getElementById('form-head-original').value = '';
            document.getElementById('form-head-released').value = '';

            const btn = document.getElementById('btn-save-head');
            btn.textContent = '+ Add Head';
            btn.className = 'w-full py-2 px-3 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-lg shadow-sm transition';

            const cancelBtn = document.getElementById('btn-cancel-edit-head');
            if (cancelBtn) cancelBtn.style.display = 'none';
        }

        function submitAddHeadForm(e) {
            e.preventDefault();
            const deptId = currentModalDeptId;
            if (!deptId) return;

            const presetSelect = document.getElementById('form-head-preset');
            const customInput = document.getElementById('form-head-custom');
            let headName = presetSelect.value === 'CUSTOM' ? customInput.value.trim() : presetSelect.value;

            if (!headName) {
                alert('Please select or specify a Detail Object Head.');
                return;
            }

            const originalBudget = document.getElementById('form-head-original').value;
            const releasedBudget = document.getElementById('form-head-released').value || 0;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            const btn = document.getElementById('btn-save-head');
            btn.disabled = true;
            btn.textContent = editingHeadId ? 'Updating...' : 'Saving...';

            const url = editingHeadId ? `/budget-heads/${editingHeadId}` : `/departments/${deptId}/budget-heads`;
            const method = editingHeadId ? 'PUT' : 'POST';

            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    head_name: headName,
                    original_budget: originalBudget,
                    released_budget: releasedBudget,
                    year: '2026'
                })
            })
            .then(res => res.json())
            .then(res => {
                btn.disabled = false;
                resetHeadForm();
                loadBudgetHeads(deptId);
            })
            .catch(err => {
                btn.disabled = false;
                btn.textContent = editingHeadId ? 'Update Head' : '+ Add Head';
                alert('Error saving budget head: ' + err.message);
            });
        }

        function deleteBudgetHead(headId) {
            if (!confirm('Are you sure you want to delete this Detail Object Head?')) return;
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

            fetch(`/budget-heads/${headId}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token
                }
            })
            .then(res => res.json())
            .then(res => {
                if (currentModalDeptId) {
                    loadBudgetHeads(currentModalDeptId);
                }
            })
            .catch(err => {
                alert('Error deleting head: ' + err.message);
            });
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }
    </script>
</x-app-layout>
