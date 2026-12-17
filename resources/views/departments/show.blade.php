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
            flex-direction: row;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .ds-stat-left {
            min-width: 0;
            flex: 1 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .ds-stat-title {
            font-size: 0.86rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            line-height: 1.25;
        }
        .ds-ring-wrap {
            position: relative;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            align-self: center;
        }
        .ds-ring-text {
            position: absolute;
            font-size: 0.8rem;
            font-weight: 800;
            line-height: 1;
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
        [x-cloak] { display: none !important; }
        .ds-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 60;
            background: rgba(14, 36, 67, 0.55);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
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
                        <a href="{{ $backUrl ?? route('departments.index') }}" class="ds-back-link">&larr; {{ $backLabel ?? 'Back to Departments' }}</a>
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
                    <a href="{{ route('departments.report', ['department' => $department, 'year' => $selectedYear]) }}"
                       class="ds-btn ds-btn-primary">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Report</span>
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
            @php
                $pctBase = (float) $totalAllocated;
                $annualBudgetPct = $pctBase > 0 ? 100 : 0;
                $expenditurePct = $pctBase > 0 ? (int) min(100, max(0, round(((float) $totalSpent / $pctBase) * 100))) : 0;
                $releasedPct = $pctBase > 0 ? (int) min(100, max(0, round(((float) $totalReleased / $pctBase) * 100))) : 0;
                $balancePct = $pctBase > 0 ? (int) min(100, max(0, round(((float) $availableReleased / $pctBase) * 100))) : 0;

                $dsRingRadius = 24;
                $dsRingCircumference = round(2 * pi() * $dsRingRadius, 2);
                $annualRingOffset = round($dsRingCircumference * (1 - ($annualBudgetPct / 100)), 2);
                $expenditureRingOffset = round($dsRingCircumference * (1 - ($expenditurePct / 100)), 2);
                $releasedRingOffset = round($dsRingCircumference * (1 - ($releasedPct / 100)), 2);
                $balanceRingOffset = round($dsRingCircumference * (1 - ($balancePct / 100)), 2);
            @endphp
            <div class="ds-stats-grid">
                <!-- 1. Annual Budget (Clickable to open Head details) -->
                <div class="ds-stat-card ds-stat-blue ds-stat-card-clickable"
                     style="cursor: pointer;"
                     onclick="openBudgetDetailModal({{ $department->id }}, '{{ addslashes($department->name) }}', '{{ $department->code }}', {{ $totalAllocated }})">
                    <div class="ds-stat-left">
                        <div class="ds-stat-title" style="color: #5b6b82;">Annual Budget</div>
                        <div style="font-size: 1.35rem; font-weight: 800; color: #0e2443; margin-top: 8px;">PKR {{ number_format($totalAllocated, 2) }}</div>
                        <div style="margin-top: 8px; font-size: 0.8rem; color: #475569;">Total approved ceiling</div>
                    </div>
                    <div class="ds-ring-wrap" title="{{ $annualBudgetPct }}% Approved Ceiling">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#dbeafe" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#1f62d6" stroke-width="5.5"
                                    stroke-dasharray="{{ $dsRingCircumference }}"
                                    stroke-dashoffset="{{ $annualRingOffset }}"
                                    stroke-linecap="round" />
                        </svg>
                        <span class="ds-ring-text" style="color: #1f62d6;">{{ $annualBudgetPct }}%</span>
                    </div>
                </div>

                <!-- 2. Expenditure -->
                <div class="ds-stat-card ds-stat-rose">
                    <div class="ds-stat-left">
                        <div class="ds-stat-title" style="color: #be123c;">Expenditure</div>
                        <div style="font-size: 1.35rem; font-weight: 800; color: #be123c; margin-top: 8px;">PKR {{ number_format($totalSpent, 2) }}</div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 8px;">Across {{ $department->bills->where('status', 'paid')->count() }} cleared bills</div>
                    </div>
                    <div class="ds-ring-wrap" title="{{ $expenditurePct }}% of Annual Budget">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#ffe4e6" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#e11d48" stroke-width="5.5"
                                    stroke-dasharray="{{ $dsRingCircumference }}"
                                    stroke-dashoffset="{{ $expenditureRingOffset }}"
                                    stroke-linecap="round" />
                        </svg>
                        <span class="ds-ring-text" style="color: #be123c;">{{ $expenditurePct }}%</span>
                    </div>
                </div>

                <!-- 3. Released Budget -->
                <div class="ds-stat-card ds-stat-navy">
                    <div class="ds-stat-left">
                        <div class="ds-stat-title" style="color: #0e2443;">Released Budget</div>
                        <div style="font-size: 1.35rem; font-weight: 800; color: #1f62d6; margin-top: 8px;">PKR {{ number_format($totalReleased, 2) }}</div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 8px;">{{ $department->releases->count() }} Release Tranches (Unreleased: PKR {{ number_format($unreleased, 2) }})</div>
                    </div>
                    <div class="ds-ring-wrap" title="{{ $releasedPct }}% of Annual Budget">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#e2e8f0" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#0e2443" stroke-width="5.5"
                                    stroke-dasharray="{{ $dsRingCircumference }}"
                                    stroke-dashoffset="{{ $releasedRingOffset }}"
                                    stroke-linecap="round" />
                        </svg>
                        <span class="ds-ring-text" style="color: #0e2443;">{{ $releasedPct }}%</span>
                    </div>
                </div>

                <!-- 4. Released Budget Balance -->
                <div class="ds-stat-card ds-stat-green">
                    <div class="ds-stat-left">
                        <div class="ds-stat-title" style="color: #047857;">Released Budget Balance</div>
                        <div style="font-size: 1.35rem; font-weight: 800; color: #059669; margin-top: 8px;">PKR {{ number_format($availableReleased, 2) }}</div>
                        <div style="font-size: 0.8rem; color: #047857; font-weight: 600; margin-top: 8px;">&#10003; Available for new product invoices</div>
                    </div>
                    <div class="ds-ring-wrap" title="{{ $balancePct }}% of Annual Budget">
                        <svg width="60" height="60" viewBox="0 0 60 60" style="transform: rotate(-90deg);">
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#d1fae5" stroke-width="5.5" />
                            <circle cx="30" cy="30" r="{{ $dsRingRadius }}" fill="none" stroke="#059669" stroke-width="5.5"
                                    stroke-dasharray="{{ $dsRingCircumference }}"
                                    stroke-dashoffset="{{ $balanceRingOffset }}"
                                    stroke-linecap="round" />
                        </svg>
                        <span class="ds-ring-text" style="color: #047857;">{{ $balancePct }}%</span>
                    </div>
                </div>
            </div>

            <!-- Detail Object Desc Statement (with Multi-Select & Bulk Delete) -->
            <div class="ds-section-card"
                 x-data="bulkHeadDelete({{ Js::from($budgetHeads->pluck('id')->map(fn($id) => (string) $id)->values()) }})">
                <div class="ds-section-head">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="ds-cc-badge">{{ $department->code }}</span>
                            <h3 class="ds-section-title">Detail Object Desc Statement</h3>
                            <span x-show="selectedIds.length > 0"
                                  style="display: none; padding: 2px 10px; border-radius: 9999px; font-size: 0.74rem; font-weight: 800; background: #fee2e2; color: #be123c;"
                                  x-text="selectedIds.length + ' selected'"></span>
                        </div>
                        <p class="ds-section-sub">
                            One consolidated annual record per object head for the selected financial year. Quarterly imports update the latest financial position cleanly.
                        </p>
                    </div>
                    <div class="no-print" style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                            <button type="button"
                                    x-show="selectedIds.length > 0"
                                    @click="confirmModalOpen = true"
                                    class="ds-btn"
                                    style="display: none; height: 36px; font-size: 0.8rem; background-color: #dc2626 !important; border: 1px solid #b91c1c !important; color: #ffffff !important; box-shadow: 0 2px 6px rgba(220, 38, 38, 0.25);">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                <span>Delete Selected (<span x-text="selectedIds.length"></span>)</span>
                            </button>
                        @endif
                        <button type="button"
                                id="btn_update_quarterly_budget"
                                onclick="openQuarterlyUpdateModal()"
                                class="ds-btn ds-btn-navy" style="height: 36px; font-size: 0.8rem;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span>Update Quarterly Budget</span>
                        </button>
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                    <th style="text-align: center; width: 44px;" class="no-print">
                                        <input type="checkbox"
                                               :checked="allSelected"
                                               @change="toggleAll($event.target.checked)"
                                               title="Select all budget rows"
                                               style="width: 15px; height: 15px; cursor: pointer; accent-color: #1f62d6; border-radius: 4px;">
                                    </th>
                                @endif
                                <th style="text-align: center; width: 105px;">Financial Year</th>
                                <th style="text-align: center; width: 95px;">Quarter</th>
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
                                @php
                                    $cleanHeadYear = \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year);
                                @endphp
                                <tr>
                                    @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                        <td style="text-align: center;" class="no-print">
                                            <input type="checkbox"
                                                   value="{{ $head->id }}"
                                                   x-model="selectedIds"
                                                   style="width: 15px; height: 15px; cursor: pointer; accent-color: #1f62d6; border-radius: 4px;">
                                        </td>
                                    @endif
                                    <td style="text-align: center; font-weight: 700; color: #475569; white-space: nowrap;">
                                        {{ $cleanHeadYear }}
                                    </td>
                                    <td style="text-align: center; white-space: nowrap;">
                                        @if($head->quarter)
                                            <span class="ds-cc-badge">{{ $head->quarter }}</span>
                                        @else
                                            <span style="color: #94a3b8; font-size: 0.78rem; font-weight: 600;">—</span>
                                        @endif
                                    </td>
                                    <td style="font-weight: 700; color: #0e2443;">
                                        <div>{{ $head->head_name }}</div>
                                        @if($head->head_code)
                                            <div style="font-size: 0.74rem; color: #64748b; font-weight: 600; margin-top: 2px;">{{ $head->head_code }}</div>
                                        @endif
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: #0e2443;">
                                        {{ number_format($head->original_budget, 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 600; color: {{ $head->expenditure > 0 ? '#be123c' : '#94a3b8' }};">
                                        {{ number_format($head->expenditure, 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #1f62d6;">
                                        {{ number_format($head->released_budget, 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: #047857;">
                                        {{ number_format($head->released_balance, 2) }}
                                    </td>
                                    <td style="text-align: center;" class="no-print">
                                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                            <form method="POST" action="{{ route('budget-heads.destroy', $head) }}" onsubmit="return confirm('Remove this budget head record? Records linked to existing bills are protected.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="background: transparent; border: none; color: #64748b; cursor: pointer; padding: 4px;" title="Delete head">
                                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ (Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage')) ? 9 : 8 }}" style="padding: 28px 16px; text-align: center; color: #64748b; font-size: 0.84rem;">
                                        No detail object heads recorded yet for this department. Use Bulk Import or Individual Import to allocate budgets.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                                    <td class="no-print"></td>
                                @endif
                                <td colspan="3">Total:</td>
                                <td style="text-align: right;">{{ number_format($budgetHeads->sum('original_budget'), 2) }}</td>
                                <td style="text-align: right; color: #be123c;">{{ number_format($budgetHeads->sum('expenditure'), 2) }}</td>
                                <td style="text-align: right; color: #1f62d6;">{{ number_format($budgetHeads->sum('released_budget'), 2) }}</td>
                                <td style="text-align: right; color: #047857;">{{ number_format($budgetHeads->sum(fn($h) => $h->released_balance), 2) }}</td>
                                <td class="no-print"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Bulk Delete Confirmation Modal -->
                @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                    <div x-show="confirmModalOpen"
                         x-cloak
                         @click.self="confirmModalOpen = false"
                         @keydown.escape.window="confirmModalOpen = false"
                         class="ds-modal-backdrop">
                        <div style="background: #ffffff; border: 1px solid #d5e0ec; border-radius: 16px; max-width: 440px; width: 100%; padding: 24px; box-shadow: 0 20px 40px rgba(14, 36, 67, 0.22);">
                            <div style="display: flex; align-items: flex-start; gap: 12px;">
                                <div style="width: 40px; height: 40px; border-radius: 10px; background: #fee2e2; color: #dc2626; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                </div>
                                <div>
                                    <h3 style="margin: 0; font-size: 1rem; font-weight: 800; color: #0e2443;">Confirm Bulk Deletion</h3>
                                    <p style="margin: 6px 0 0; font-size: 0.85rem; color: #475569; line-height: 1.45;">
                                        Are you sure you want to delete <strong x-text="selectedIds.length"></strong> selected budget record(s)? Unselected records, the department, and records linked to existing bills are protected.
                                    </p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('departments.budget-heads.bulk-destroy', $department) }}" style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                                @csrf
                                @method('DELETE')
                                <template x-for="id in selectedIds" :key="id">
                                    <input type="hidden" name="head_ids[]" :value="id">
                                </template>
                                <button type="button" @click="confirmModalOpen = false" class="ds-btn ds-btn-white" style="height: 36px;">
                                    Cancel
                                </button>
                                <button type="submit" class="ds-btn" style="height: 36px; background-color: #dc2626 !important; border: 1px solid #b91c1c !important; color: #ffffff !important;">
                                    Yes, Delete Selected
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Four-Quarter Budget Summary -->
            <div class="ds-section-card">
                <div class="ds-section-head">
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="ds-cc-badge">{{ $selectedYear }}</span>
                            <h3 class="ds-section-title">Four-Quarter Budget Summary</h3>
                        </div>
                        <p class="ds-section-sub">
                            Quarter-wise financial progression for {{ $department->name }} ({{ $selectedYear }}). Original Annual Budget: <strong style="color: #0e2443;">PKR {{ number_format($totalAllocated, 2) }}</strong>
                        </p>
                    </div>
                    <div class="no-print" style="display: flex; align-items: center; gap: 8px;">
                        @if($availableYears->count() > 1)
                            <form method="GET" action="{{ route('departments.show', $department) }}">
                                @if(!empty($fromContext))
                                    <input type="hidden" name="from" value="{{ $fromContext }}">
                                @endif
                                @if(!empty($backUrl))
                                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                                @endif
                                <select name="year" onchange="this.form.submit()" class="rounded-lg border-slate-300 text-xs font-bold text-[#0e2443] py-1.5 pr-7">
                                    @foreach($availableYears as $yrOption)
                                        <option value="{{ $yrOption }}" {{ $selectedYear === $yrOption ? 'selected' : '' }}>
                                            {{ $yrOption }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </div>
                </div>

                <div style="overflow-x: auto;">
                    <table class="ds-table">
                        <thead>
                            <tr>
                                <th>Quarter</th>
                                <th style="text-align: center;">Financial Year</th>
                                <th style="text-align: right;">Expenditure</th>
                                <th style="text-align: right;">Released Budget</th>
                                <th style="text-align: right;">Released Budget Balance</th>
                                <th style="text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fourQuarterSummary as $qRow)
                                <tr>
                                    <td style="font-weight: 800; color: #0e2443;">
                                        <span>{{ $qRow['quarter_name'] }}</span>
                                        <span style="margin-left: 6px; font-size: 0.72rem; font-weight: 700; color: #64748b;">({{ $qRow['short_label'] }})</span>
                                    </td>
                                    <td style="text-align: center; font-weight: 700; color: #475569;">
                                        {{ $selectedYear }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: {{ $qRow['expenditure'] > 0 ? '#be123c' : '#94a3b8' }};">
                                        PKR {{ number_format($qRow['expenditure'], 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: {{ $qRow['released_budget'] > 0 ? '#1f62d6' : '#94a3b8' }};">
                                        PKR {{ number_format($qRow['released_budget'], 2) }}
                                    </td>
                                    <td style="text-align: right; font-weight: 700; color: {{ $qRow['has_data'] ? '#047857' : '#94a3b8' }};">
                                        PKR {{ number_format($qRow['released_budget_balance'], 2) }}
                                    </td>
                                    <td style="text-align: center;">
                                        @if($qRow['has_data'])
                                            <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #dcfce7; color: #15803d;">
                                                Imported
                                            </span>
                                        @else
                                            <span style="display: inline-flex; align-items: center; gap: 5px; padding: 3px 10px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #f1f5f9; color: #64748b;">
                                                Not Available
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="2">Total Across Quarters ({{ $selectedYear }}):</td>
                                <td style="text-align: right; color: #be123c;">PKR {{ number_format($fourQuarterSummary->sum('expenditure'), 2) }}</td>
                                <td style="text-align: right; color: #1f62d6;">PKR {{ number_format($fourQuarterSummary->sum('released_budget'), 2) }}</td>
                                <td style="text-align: right; color: #047857;">Latest Balance: PKR {{ number_format($availableReleased, 2) }}</td>
                                <td style="text-align: center; font-size: 0.74rem; color: #475569;">Orig: PKR {{ number_format($totalAllocated, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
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

    <!-- ======================================================================
         DEPARTMENT-SPECIFIC UPDATE QUARTERLY BUDGET MODAL (REUSES BULK IMPORT)
         ====================================================================== -->
    <div id="quarterly-update-modal-overlay"
         x-data="departmentQuarterUpdater()"
         class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="relative w-full max-w-6xl bg-white rounded-2xl shadow-2xl border border-[#d5e0ec] overflow-hidden flex flex-col max-h-[92vh]">
            <!-- Header -->
            <div class="px-6 py-4 text-white flex flex-wrap items-center justify-between gap-3 shrink-0" style="background: #0e2443;">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded bg-blue-500/20 text-blue-200 text-xs font-extrabold border border-blue-400/30">{{ $department->code }}</span>
                        <h3 class="text-base font-extrabold text-white tracking-tight">Update Quarterly Budget &mdash; {{ $department->name }}</h3>
                    </div>
                    <p class="text-xs text-slate-300 mt-0.5">Upload Excel (.xlsx / .csv) or paste rows to update existing matching budget heads cleanly for the next quarter.</p>
                </div>
                <button type="button" onclick="closeQuarterlyUpdateModal()" class="text-slate-300 hover:text-white text-2xl font-bold leading-none p-1">&times;</button>
            </div>

            <!-- Department Lock & Year / Quarter Controls -->
            <div class="px-6 py-3.5 bg-[#f1f6fb] border-b border-[#d5e0ec] grid grid-cols-1 md:grid-cols-12 gap-3 items-center shrink-0">
                <div class="md:col-span-5">
                    <span class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Locked Target Department</span>
                    <div class="px-3 py-2 bg-white border border-[#cbd5e1] rounded-lg text-xs font-extrabold text-[#0e2443] flex items-center justify-between">
                        <span>{{ $department->name }} ({{ $department->code }})</span>
                        <span class="text-[10px] px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold">Auto-Verified</span>
                    </div>
                </div>
                <div class="md:col-span-3">
                    <label for="qu_financial_year" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Financial Year</label>
                    <select id="qu_financial_year" x-model="financialYear" @change="revalidateAll()" class="w-full h-9 px-3 bg-white border border-[#cbd5e1] rounded-lg text-xs font-bold text-[#0e2443]">
                        @foreach(collect(['2025-2026', '2026-2027', '2027-2028', $selectedYear])->unique()->values() as $yrOpt)
                            <option value="{{ $yrOpt }}">{{ $yrOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-4">
                    <label for="qu_quarter" class="block text-[10px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">Target Quarter</label>
                    <select id="qu_quarter" x-model="quarter" @change="revalidateAll()" class="w-full h-9 px-3 bg-white border border-[#cbd5e1] rounded-lg text-xs font-bold text-[#0e2443]">
                        <option value="1st Qtr">1st Qtr (Q1)</option>
                        <option value="2nd Qtr">2nd Qtr (Q2)</option>
                        <option value="3rd Qtr">3rd Qtr (Q3)</option>
                        <option value="4th Qtr">4th Qtr (Q4)</option>
                    </select>
                </div>
            </div>

            <!-- Scrollable Body: File Upload / Paste + Live Preview -->
            <div class="p-5 overflow-y-auto space-y-4 flex-1 min-h-0">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <label class="inline-flex items-center gap-2 px-4 py-2 bg-[#eff6ff] hover:bg-[#dbeafe] border border-[#93c5fd] rounded-lg text-xs font-extrabold text-[#1f62d6] cursor-pointer transition">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span x-text="uploading ? 'Reading Spreadsheet...' : 'Choose Excel File (.xlsx / .csv)'">Choose Excel File (.xlsx / .csv)</span>
                        <input type="file" accept=".xlsx,.csv,.txt,.tsv" @change="uploadExcel($event)" class="hidden">
                    </label>
                    <span x-show="uploadedFileName !== ''" class="text-xs font-bold text-emerald-700" x-text="'Loaded File: ' + uploadedFileName"></span>
                    <button type="button" x-show="rawText.length > 0 || rows.length > 0" @click="clearAll()" class="text-xs font-bold text-rose-600 hover:underline">
                        Clear Imported Data
                    </button>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-600 mb-1">Or Paste Tab-Separated Excel Rows (Ctrl+V)</label>
                    <textarea x-model="rawText"
                              @input="parsePasted()"
                              rows="4"
                              placeholder="Paste Excel rows for {{ $department->code }} (Year, Quarter, Cost Center, Department, Account Head, Description, Original Budget, Expenditure, Released Budget, Released Budget Balance)..."
                              class="w-full p-3 border border-[#cbd5e1] rounded-lg font-mono text-xs text-slate-800 focus:border-[#1f62d6] focus:ring-1 focus:ring-[#1f62d6]"></textarea>
                </div>

                <!-- Status Pills -->
                <div class="flex flex-wrap items-center gap-2" x-show="rows.length > 0 || parseError !== ''">
                    <div x-show="validRows.length > 0" class="px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold">
                        <span x-text="validRows.length"></span> Valid Budget Head Row(s) Ready
                    </div>
                    <div x-show="invalidCount > 0" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">
                        <span x-text="invalidCount"></span> Row(s) Have Validation Errors
                    </div>
                    <div x-show="parseError !== ''" class="px-3 py-1.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold" x-text="parseError"></div>
                </div>

                <!-- Live Preview Table -->
                <div class="border border-[#d5e0ec] rounded-xl overflow-hidden">
                    <div style="overflow-x: auto;">
                        <table class="ds-table" style="font-size: 0.76rem;">
                            <thead>
                                <tr>
                                    <th>Year</th>
                                    <th>Quarter</th>
                                    <th>Cost Center</th>
                                    <th>Account Head</th>
                                    <th>Head Description</th>
                                    <th style="text-align: right;">Original Budget</th>
                                    <th style="text-align: right;">Expenditure</th>
                                    <th style="text-align: right;">Released Budget</th>
                                    <th style="text-align: right;">Balance</th>
                                    <th style="text-align: center;">Remove</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-if="rows.length === 0">
                                    <tr>
                                        <td colspan="10" style="padding: 24px; text-align: center; color: #64748b;">
                                            Upload an Excel workbook (.xlsx/.csv) or paste rows above to preview &amp; validate updates before saving.
                                        </td>
                                    </tr>
                                </template>
                                <template x-for="row in rows" :key="row._id">
                                    <tr :style="row.error ? 'background: #fff1f2;' : ''">
                                        <td x-text="row.year"></td>
                                        <td x-text="row.quarter"></td>
                                        <td style="font-weight: 700;" x-text="row.cost_center"></td>
                                        <td style="font-family: monospace; font-weight: 700;" x-text="row.account_head"></td>
                                        <td>
                                            <div x-text="row.head_description"></div>
                                            <div x-show="row.error" style="color: #dc2626; font-weight: 700; font-size: 0.72rem;" x-text="row.error"></div>
                                        </td>
                                        <td style="text-align: right;" x-text="formatNum(row.original_budget)"></td>
                                        <td style="text-align: right;" x-text="formatNum(row.expenditure)"></td>
                                        <td style="text-align: right;" x-text="formatNum(row.released_budget)"></td>
                                        <td style="text-align: right; font-weight: 700;" x-text="formatNum(row.released_budget_balance)"></td>
                                        <td style="text-align: center;">
                                            <button type="button" @click="removeRow(row._id)" style="border: none; background: transparent; color: #dc2626; font-weight: 800; cursor: pointer;">&times;</button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Modal Footer & Form Submit -->
            <form method="POST"
                  action="{{ route('departments.quarterly-import.store', $department) }}"
                  @submit="submitQuarterImport($event)"
                  class="px-6 py-3.5 bg-[#f1f6fb] border-t border-[#d5e0ec] flex flex-wrap items-center justify-between gap-3 shrink-0">
                @csrf
                <input type="hidden" name="financial_year" :value="financialYear">
                <input type="hidden" name="quarter" :value="quarter">
                <input type="hidden" name="rows_json" x-ref="deptRowsJson">

                <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-[#0e2443]">
                    <span>Orig: <strong x-text="'PKR ' + formatNum(totalOriginal)"></strong></span>
                    <span>Exp: <strong class="text-rose-700" x-text="'PKR ' + formatNum(totalExp)"></strong></span>
                    <span>Released: <strong class="text-[#1f62d6]" x-text="'PKR ' + formatNum(totalReleased)"></strong></span>
                    <span>Balance: <strong class="text-emerald-700" x-text="'PKR ' + formatNum(totalBalance)"></strong></span>
                </div>

                <div class="flex items-center gap-2">
                    <button type="button" onclick="closeQuarterlyUpdateModal()" class="ds-btn ds-btn-white" style="height: 36px;">Cancel</button>
                    <button type="submit"
                            :disabled="validRows.length === 0 || invalidCount > 0 || submitting"
                            :class="(validRows.length === 0 || invalidCount > 0 || submitting) ? 'opacity-50 cursor-not-allowed' : ''"
                            class="ds-btn ds-btn-primary" style="height: 36px;">
                        <span x-text="submitting ? 'Updating Budget...' : 'Confirm & Update Quarterly Budget'">Confirm &amp; Update Quarterly Budget</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script for Bulk Selection & Dynamic Budget Heads Modal -->
    <script>
        function bulkHeadDelete(allHeadIds) {
            return {
                allIds: allHeadIds || [],
                selectedIds: [],
                confirmModalOpen: false,
                get allSelected() {
                    return this.allIds.length > 0 && this.selectedIds.length === this.allIds.length;
                },
                toggleAll(checked) {
                    this.selectedIds = checked ? [...this.allIds] : [];
                }
            };
        }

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

            fetch(`/departments/${deptId}/budget-heads?year=`, {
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
                        <td class="py-2.5 px-3 text-center font-mono text-slate-600 font-bold">${String(h.year || '2026-2027').replace(/^\s*FY\s+/i, '')}</td>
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
                    year: @json($selectedYear)
                })
            })
            .then(res => res.json())
            .then(res => {
                btn.disabled = false;
                if (res && res.success === false && res.message) {
                    alert(res.message);
                } else {
                    resetHeadForm();
                }
                loadBudgetHeads(deptId);
            })
            .catch(err => {
                btn.disabled = false;
                btn.textContent = editingHeadId ? 'Update Head' : '+ Add Head';
                alert('Error saving budget head: ' + err.message);
            });
        }

        function deleteBudgetHead(headId) {
            const runDelete = function () {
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
                    if (res && res.success === false && res.message) {
                        alert(res.message);
                    }
                    if (currentModalDeptId) {
                        loadBudgetHeads(currentModalDeptId);
                    }
                })
                .catch(err => {
                    alert('Error deleting head: ' + err.message);
                });
            };
            if (typeof window.openConfirmDeleteModal === 'function') {
                window.openConfirmDeleteModal('Are you sure you want to delete this record?', runDelete);
            } else if (confirm('Are you sure you want to delete this Detail Object Head?')) {
                runDelete();
            }
        }

        function escapeHtml(text) {
            if (!text) return '';
            return text.replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
        }

        function openQuarterlyUpdateModal() {
            document.getElementById('quarterly-update-modal-overlay')?.classList.remove('hidden');
        }
        function closeQuarterlyUpdateModal() {
            document.getElementById('quarterly-update-modal-overlay')?.classList.add('hidden');
        }

        function departmentQuarterUpdater() {
            const lockedCode = @js(strtoupper(trim((string) $department->code)));
            const lockedName = @js(trim((string) $department->name));

            return {
                financialYear: @js($selectedYear),
                quarter: @js($nextQuarterLabel),
                rawText: '',
                uploadedFileName: '',
                uploading: false,
                submitting: false,
                parseError: '',
                rows: [],
                nextId: 1,

                get validRows() { return this.rows.filter(r => !r.error); },
                get invalidCount() { return this.rows.filter(r => !!r.error).length; },
                get totalOriginal() { return this.validRows.reduce((s, r) => s + (Number(r.original_budget) || 0), 0); },
                get totalExp() { return this.validRows.reduce((s, r) => s + (Number(r.expenditure) || 0), 0); },
                get totalReleased() { return this.validRows.reduce((s, r) => s + (Number(r.released_budget) || 0), 0); },
                get totalBalance() { return this.validRows.reduce((s, r) => s + (Number(r.released_budget_balance) || 0), 0); },

                clearAll() {
                    this.rawText = '';
                    this.uploadedFileName = '';
                    this.parseError = '';
                    this.rows = [];
                },
                formatNum(val) {
                    return (Number(val) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                parseNumber(val) {
                    if (val === undefined || val === null) return 0;
                    const cleaned = String(val).replace(/,/g, '').replace(/PKR/gi, '').trim();
                    if (cleaned === '' || cleaned === '-') return 0;
                    const num = Number(cleaned);
                    return Number.isFinite(num) ? num : NaN;
                },
                normYear(y) {
                    const clean = String(y || '').replace(/^\s*FY\s+/i, '').trim();
                    const m = clean.match(/^(\d{4})\s*-\s*(\d{2})$/);
                    return (m ? (m[1] + '-' + m[1].slice(0, 2) + m[2]) : clean).toUpperCase();
                },
                normQNum(q) {
                    const raw = String(q || '').trim().toLowerCase();
                    if (/^(q?1|1st|first)\b/.test(raw) || raw === '1') return 1;
                    if (/^(q?2|2nd|second)\b/.test(raw) || raw === '2') return 2;
                    if (/^(q?3|3rd|third)\b/.test(raw) || raw === '3') return 3;
                    if (/^(q?4|4th|fourth)\b/.test(raw) || raw === '4') return 4;
                    return null;
                },

                async uploadExcel(event) {
                    const file = event.target.files[0];
                    if (!file) return;
                    this.uploading = true;
                    this.parseError = '';
                    this.uploadedFileName = file.name;

                    const formData = new FormData();
                    formData.append('excel_file', file);
                    formData.append('financial_year', this.financialYear);
                    formData.append('quarter', this.quarter);
                    formData.append('department_id', '{{ $department->id }}');

                    try {
                        const res = await fetch('{{ route("department-budgets.parse-excel") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json'
                            },
                            body: formData
                        });
                        const data = await res.json();
                        if (!res.ok || !data.success) {
                            this.parseError = data.message || 'Unable to parse spreadsheet.';
                            this.rows = [];
                            return;
                        }
                        this.rawText = '';
                        this.rows = (data.rows || []).map(r => ({
                            _id: this.nextId++,
                            year: r.year || this.financialYear,
                            quarter: r.quarter || this.quarter,
                            cost_center: (r.cost_center || lockedCode).toUpperCase(),
                            department_name: r.department_name || lockedName,
                            account_head: (r.account_head || '').toUpperCase(),
                            head_description: r.head_description || '',
                            original_budget: Number(r.original_budget) || 0,
                            expenditure: Number(r.expenditure) || 0,
                            released_budget: Number(r.released_budget) || 0,
                            released_budget_balance: Number(r.released_budget_balance) || 0,
                            has_explicit_balance: Boolean(r.has_explicit_balance),
                            _rawInvalidNum: Boolean(r._raw_invalid_num),
                            _rawColCount: Number(r._raw_col_count || 10),
                            error: '',
                        }));
                        this.revalidateAll();
                    } catch (err) {
                        this.parseError = 'Failed to parse spreadsheet: ' + err.message;
                    } finally {
                        this.uploading = false;
                        event.target.value = '';
                    }
                },

                parsePasted() {
                    this.parseError = '';
                    this.rows = [];
                    const lines = this.rawText.replace(/\r\n/g, '\n').replace(/\r/g, '\n').split('\n').filter(l => l.trim() !== '');
                    lines.forEach((line, idx) => {
                        const cols = line.split('\t').map(c => c.trim());
                        if (idx === 0 && (/^(year|fy)$/i.test(cols[0] || '') || /cost\s*cent/i.test(cols[2] || '') || /account\s*head/i.test(cols[4] || ''))) {
                            return;
                        }
                        const joined = cols.slice(0, 6).join(' ').toLowerCase();
                        if (/\b(total|grand total|sub total)\b/.test(joined) && (!cols[2] || !cols[4])) {
                            return;
                        }
                        const orig = this.parseNumber(cols[6]);
                        const exp = this.parseNumber(cols[7] || '0');
                        const rel = this.parseNumber(cols[8]);
                        const hasExplicitBal = cols[9] !== undefined && cols[9].trim() !== '';
                        const bal = hasExplicitBal ? this.parseNumber(cols[9]) : (Number.isFinite(rel) && Number.isFinite(exp) ? Math.max(0, rel - exp) : NaN);

                        this.rows.push({
                            _id: this.nextId++,
                            year: String(cols[0] || this.financialYear).replace(/^\s*FY\s+/i, '').trim() || this.financialYear,
                            quarter: cols[1] || this.quarter,
                            cost_center: (cols[2] || '').toUpperCase(),
                            department_name: cols[3] || lockedName,
                            account_head: (cols[4] || '').toUpperCase(),
                            head_description: cols[5] || '',
                            original_budget: Number.isFinite(orig) ? orig : 0,
                            expenditure: Number.isFinite(exp) ? exp : 0,
                            released_budget: Number.isFinite(rel) ? rel : 0,
                            released_budget_balance: Number.isFinite(bal) ? bal : 0,
                            has_explicit_balance: hasExplicitBal,
                            _rawInvalidNum: Number.isNaN(orig) || Number.isNaN(exp) || Number.isNaN(rel) || (hasExplicitBal && Number.isNaN(bal)),
                            _rawColCount: cols.length,
                            error: '',
                        });
                    });
                    this.revalidateAll();
                },

                revalidateAll() {
                    const selYearNorm = this.normYear(this.financialYear);
                    const selQNum = this.normQNum(this.quarter);
                    const seenHeads = new Set();

                    this.rows.forEach(row => {
                        row.cost_center = (row.cost_center || '').toUpperCase().trim();
                        row.account_head = (row.account_head || '').toUpperCase().trim();

                        if (row._rawColCount < 9) {
                            row.error = 'Incomplete column structure (expected at least 9 columns).';
                            return;
                        }
                        if (row.cost_center !== '' && row.cost_center !== lockedCode) {
                            row.error = `Wrong department (${row.cost_center}). This modal is locked to ${lockedCode}.`;
                            return;
                        }
                        if (this.normYear(row.year) !== selYearNorm) {
                            row.error = `Year mismatch (${row.year} vs selected ${this.financialYear}).`;
                            return;
                        }
                        const rowQ = this.normQNum(row.quarter);
                        if (rowQ !== null && selQNum !== null && rowQ !== selQNum) {
                            row.error = `Quarter mismatch (${row.quarter} vs selected ${this.quarter}).`;
                            return;
                        }
                        if (!row.account_head || !row.head_description) {
                            row.error = 'Account Head and Description are required.';
                            return;
                        }
                        const normHead = row.account_head.replace(/[\s\-_]+/g, '');
                        if (seenHeads.has(normHead)) {
                            row.error = `Duplicate Account Head "${row.account_head}" inside upload.`;
                            return;
                        }
                        seenHeads.add(normHead);

                        if (row._rawInvalidNum || row.original_budget < 0 || row.expenditure < 0 || row.released_budget < 0 || row.released_budget_balance < 0) {
                            row.error = 'Invalid or negative budget amount.';
                            return;
                        }
                        row.error = '';
                    });
                },

                removeRow(id) {
                    this.rows = this.rows.filter(r => r._id !== id);
                    this.revalidateAll();
                },

                submitQuarterImport(e) {
                    if (this.validRows.length === 0 || this.invalidCount > 0 || this.submitting) {
                        e.preventDefault();
                        return;
                    }
                    this.submitting = true;
                    this.$refs.deptRowsJson.value = JSON.stringify(this.validRows.map(r => ({
                        year: r.year,
                        quarter: r.quarter,
                        cost_center: r.cost_center || lockedCode,
                        department_name: r.department_name || lockedName,
                        account_head: r.account_head,
                        head_description: r.head_description,
                        original_budget: r.original_budget,
                        expenditure: r.expenditure,
                        released_budget: r.released_budget,
                        released_budget_balance: r.released_budget_balance,
                        has_explicit_balance: Boolean(r.has_explicit_balance),
                    })));
                }
            };
        }
    </script>
</x-app-layout>
