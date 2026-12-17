<x-app-layout>
    <style>
        .rs-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .rs-container {
            max-width: 1440px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .rs-header-row {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-end;
            justify-content: space-between;
            gap: 16px;
        }
        .rs-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 6px;
        }
        .rs-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #0e2443;
            text-decoration: none;
            font-weight: 700;
        }
        .rs-back-link:hover { color: #1f62d6; }
        .rs-title {
            font-size: 1.6rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .rs-subtitle {
            font-size: 0.875rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .rs-btn {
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
        .rs-btn-primary {
            background-color: #1f62d6 !important;
            border: 1px solid #1a54bd !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(31, 98, 214, 0.25);
        }
        .rs-btn-primary:hover { background-color: #1851b5 !important; }
        .rs-btn-navy {
            background-color: #132c52 !important;
            border: 1px solid #0e2443 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 6px rgba(14, 36, 67, 0.2);
        }
        .rs-btn-navy:hover { background-color: #0e2443 !important; }
        .rs-btn-white {
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            color: #0e2443 !important;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        }
        .rs-btn-white:hover { background-color: #f8fafc !important; border-color: #93c5fd !important; color: #1f62d6 !important; }
        .rs-cc-badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 0.74rem;
            font-weight: 700;
            background-color: #e8f1ff;
            color: #1f62d6;
        }
        .rs-stats-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }
        @media (max-width: 1200px) { .rs-stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 768px) { .rs-stats-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 520px) { .rs-stats-grid { grid-template-columns: 1fr; } }
        .rs-stat-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 15px 16px;
            box-shadow: 0 3px 10px rgba(14, 36, 67, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }
        .rs-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(14, 36, 67, 0.05);
            overflow: hidden;
        }
        .rs-card-head {
            background: #f8fafd;
            border-bottom: 1px solid #e2e8f0;
            padding: 16px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .rs-table { width: 100%; border-collapse: collapse; text-align: left; }
        .rs-table thead tr { background-color: #0e2443 !important; color: #ffffff !important; }
        .rs-table thead th {
            padding: 12px 14px;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #ffffff !important;
            white-space: nowrap;
        }
        .rs-table tbody tr:nth-child(odd) { background-color: #ffffff; }
        .rs-table tbody tr:nth-child(even) { background-color: #f8fafd; }
        .rs-table tbody tr:hover { background-color: #f1f6fc; }
        .rs-table tbody td {
            padding: 12px 14px;
            border-bottom: 1px solid #e6edf5;
            font-size: 0.83rem;
            color: #1e293b;
            vertical-align: middle;
        }
        .rs-table tfoot tr { background-color: #f1f6fb; border-top: 2px solid #cbd5e1; }
        .rs-table tfoot td { padding: 12px 14px; font-size: 0.83rem; font-weight: 800; color: #0e2443; }
        .rs-select {
            height: 36px;
            padding: 0 30px 0 12px !important;
            background-color: #ffffff !important;
            border: 1px solid #cfd9e6 !important;
            border-radius: 8px !important;
            font-size: 0.82rem;
            font-weight: 600;
            color: #1e293b;
        }
        @media print {
            .no-print { display: none !important; }
            .rs-shell { background: #ffffff; padding: 0; }
        }
    </style>

    <div class="rs-shell">
        <div class="rs-container">

            <!-- Unified Header -->
            <div class="rs-header-row">
                <div>
                    <div class="rs-breadcrumb">
                        <a href="{{ route('department-budgets.index') }}" class="rs-back-link">&larr; Budget Allocations</a>
                        <span>&bull;</span>
                        <a href="{{ route('departments.index') }}" class="rs-back-link">Departments</a>
                        <span>&bull;</span>
                        <span class="rs-cc-badge">Financial Overview</span>
                    </div>
                    <h1 class="rs-title">{{ __('Budget Releases & Department Allocation Sheet') }}</h1>
                    <p class="rs-subtitle">
                        Department-wise comparative statement of original budget ceilings, authorized quarterly releases, and available released balances.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 no-print">
                    <button type="button" onclick="window.print()" class="rs-btn rs-btn-white">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print Sheet</span>
                    </button>
                    @if(Auth::user()->isAdmin())
                        <button type="button" onclick="openReleaseModal()" class="rs-btn rs-btn-primary">
                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            <span>Issue Budget Release</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- Alerts -->
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-sm font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-sm font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                </div>
            @endif

            @php
                $origBudget = (float)($totalOriginalBudget ?? 0);
                $expenditure = (float)($totalExpenditure ?? 0);
                $relBudget = (float)($totalReleasedBudget ?? 0);
                $relBalance = (float)($totalReleasedBalance ?? 0);
                $unreleased = (float)($totalUnreleased ?? 0);

                $expPct = $origBudget > 0 ? min(100, round(($expenditure / $origBudget) * 100)) : 0;
                $relPct = $origBudget > 0 ? min(100, round(($relBudget / $origBudget) * 100)) : 0;
                $relBalPct = $relBudget > 0 ? min(100, round(($relBalance / $relBudget) * 100)) : 0;
                $unrelPct = $origBudget > 0 ? min(100, round(($unreleased / $origBudget) * 100)) : 0;
            @endphp

            <!-- 5 Unified Summary Cards -->
            <div class="rs-stats-grid">
                <!-- 1. Original Budget -->
                <div class="rs-stat-card" style="border-bottom: 3.5px solid #1f62d6;">
                    <div class="min-w-0 flex-1">
                        <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #5b6b82;">Original Budget</div>
                        <div style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin-top: 4px; white-space: nowrap;">
                            PKR {{ number_format($origBudget, 0) }}
                        </div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 2px;" class="truncate">Total ceiling</div>
                    </div>
                    <div class="relative shrink-0 flex items-center justify-center" style="width: 50px; height: 50px;" title="Total Ceiling">
                        <svg width="50" height="50" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#dbeafe" stroke-width="3.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#1f62d6" stroke-width="3.5" stroke-dasharray="88" stroke-dashoffset="0" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10.5px] font-extrabold" style="color: #1f62d6;">100%</span>
                    </div>
                </div>

                <!-- 2. Expenditure -->
                <div class="rs-stat-card" style="border-bottom: 3.5px solid #e11d48;">
                    <div class="min-w-0 flex-1">
                        <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #be123c;">Expenditure</div>
                        <div style="font-size: 1.02rem; font-weight: 800; color: #be123c; margin-top: 4px; white-space: nowrap;">
                            PKR {{ number_format($expenditure, 0) }}
                        </div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 2px;" class="truncate">Disbursed</div>
                    </div>
                    <div class="relative shrink-0 flex items-center justify-center" style="width: 50px; height: 50px;" title="{{ $expPct }}% Expended">
                        <svg width="50" height="50" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#ffe4e6" stroke-width="3.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#e11d48" stroke-width="3.5"
                                    stroke-dasharray="88" stroke-dashoffset="{{ 88 - (88 * $expPct / 100) }}" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10.5px] font-extrabold" style="color: #be123c;">{{ $expPct }}%</span>
                    </div>
                </div>

                <!-- 3. Released Budget -->
                <div class="rs-stat-card" style="border-bottom: 3.5px solid #0e2443;">
                    <div class="min-w-0 flex-1">
                        <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #0e2443;">Released</div>
                        <div style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin-top: 4px; white-space: nowrap;">
                            PKR {{ number_format($relBudget, 0) }}
                        </div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 2px;" class="truncate">Authorized</div>
                    </div>
                    <div class="relative shrink-0 flex items-center justify-center" style="width: 50px; height: 50px;" title="{{ $relPct }}% Released">
                        <svg width="50" height="50" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#e2e8f0" stroke-width="3.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#0e2443" stroke-width="3.5"
                                    stroke-dasharray="88" stroke-dashoffset="{{ 88 - (88 * $relPct / 100) }}" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10.5px] font-extrabold" style="color: #0e2443;">{{ $relPct }}%</span>
                    </div>
                </div>

                <!-- 4. Available Balance -->
                <div class="rs-stat-card" style="border-bottom: 3.5px solid #10b981;">
                    <div class="min-w-0 flex-1">
                        <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #047857;">Available Balance</div>
                        <div style="font-size: 1.02rem; font-weight: 800; color: #059669; margin-top: 4px; white-space: nowrap;">
                            PKR {{ number_format($relBalance, 0) }}
                        </div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 2px;" class="truncate">For invoices</div>
                    </div>
                    <div class="relative shrink-0 flex items-center justify-center" style="width: 50px; height: 50px;" title="{{ $relBalPct }}% Remaining">
                        <svg width="50" height="50" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#d1fae5" stroke-width="3.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#10b981" stroke-width="3.5"
                                    stroke-dasharray="88" stroke-dashoffset="{{ 88 - (88 * $relBalPct / 100) }}" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10.5px] font-extrabold" style="color: #059669;">{{ $relBalPct }}%</span>
                    </div>
                </div>

                <!-- 5. Unreleased Balance -->
                <div class="rs-stat-card" style="border-bottom: 3.5px solid #9b51e0;">
                    <div class="min-w-0 flex-1">
                        <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; color: #6d28d9;">Unreleased</div>
                        <div style="font-size: 1.02rem; font-weight: 800; color: #0e2443; margin-top: 4px; white-space: nowrap;">
                            PKR {{ number_format($unreleased, 0) }}
                        </div>
                        <div style="font-size: 0.8rem; color: #475569; margin-top: 2px;" class="truncate">Awaiting tranches</div>
                    </div>
                    <div class="relative shrink-0 flex items-center justify-center" style="width: 50px; height: 50px;" title="{{ $unrelPct }}% Unreleased">
                        <svg width="50" height="50" style="transform: rotate(-90deg);" viewBox="0 0 36 36">
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#f3e8ff" stroke-width="3.5" />
                            <circle cx="18" cy="18" r="14" fill="none" stroke="#9b51e0" stroke-width="3.5"
                                    stroke-dasharray="88" stroke-dashoffset="{{ 88 - (88 * $unrelPct / 100) }}" stroke-linecap="round" />
                        </svg>
                        <span class="absolute text-[10.5px] font-extrabold" style="color: #7c3aed;">{{ $unrelPct }}%</span>
                    </div>
                </div>
            </div>

            <!-- Department Wise Budget Release Statement -->
            <div class="rs-card">
                <!-- Header with Filters -->
                <div class="rs-card-head">
                    <div>
                        <h3 class="font-extrabold text-lg flex items-center gap-2" style="color: #0e2443;">
                            <span>Department-wise Budget &amp; Release Statement</span>
                            <span class="rs-cc-badge">{{ \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($selectedYear) }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Comparative statement of original sanctioned budgets, expenditures, releases, and remaining released balance. <span style="color: #1f62d6;" class="font-semibold">Click any Original Budget to view/add Detail Object Heads.</span>
                        </p>
                    </div>

                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('releases.index') }}" style="display: flex; flex-direction: row; align-items: center; flex-wrap: wrap; gap: 8px;">
                        <select name="year" onchange="this.form.submit()" class="rs-select">
                            <option value="2026" {{ $selectedYear == '2026' ? 'selected' : '' }}>Year: 2026</option>
                            <option value="2026-2027" {{ $selectedYear == '2026-2027' ? 'selected' : '' }}>Year: 2026-2027</option>
                            <option value="2025" {{ $selectedYear == '2025' ? 'selected' : '' }}>Year: 2025</option>
                        </select>
                        <select name="department_id" onchange="this.form.submit()" class="rs-select">
                            <option value="">All Departments</option>
                            @foreach($dropdownDepartments as $dept)
                                <option value="{{ $dept->id }}" {{ $departmentId == $dept->id ? 'selected' : '' }}>
                                    {{ $dept->code }} - {{ $dept->name }}
                                </option>
                            @endforeach
                        </select>
                        @if($departmentId || $selectedYear != '2026')
                            <a href="{{ route('releases.index') }}" class="rs-btn rs-btn-white" style="height: 36px; font-size: 0.78rem; color: #dc2626 !important;">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                <!-- The Statement Table -->
                <div style="overflow-x: auto;">
                    <table class="rs-table">
                        <thead>
                            <tr>
                                <th style="text-align: center; width: 84px;">Year</th>
                                <th>Detail Object Desc</th>
                                <th style="text-align: right;">Original Budget</th>
                                <th style="text-align: right;">Expenditure</th>
                                <th style="text-align: right;">Released Budget</th>
                                <th style="text-align: right;">Released Budget Balance</th>
                                <th style="text-align: center; width: 220px;" class="no-print">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-sans">
                            @forelse($summaryRows as $row)
                                <tr class="hover:bg-slate-50/75 transition">
                                    <!-- Year -->
                                    <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-600 text-xs">
                                        {{ $row['year'] }}
                                    </td>

                                    <!-- Detail Object Desc (Department / Cost Center) -->
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs font-bold bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-100">
                                                {{ $row['code'] }}
                                            </span>
                                            <a href="{{ route('departments.show', $row['department']) }}" class="font-bold text-slate-900 hover:text-indigo-600 transition">
                                                {{ $row['name'] }}
                                            </a>
                                        </div>
                                        @if($row['department']->cost_center_description)
                                            <div class="text-[11px] text-slate-400 mt-0.5 ml-1">
                                                Cost Center: {{ $row['department']->cost_center_description }}
                                            </div>
                                        @endif
                                    </td>

                                    <!-- Original Budget (Clickable to view/add Detail Object Heads) -->
                                    <td class="py-3.5 px-4 text-right font-mono">
                                        <button type="button" 
                                                onclick="openBudgetDetailModal({{ $row['department']->id }}, '{{ addslashes($row['name']) }}', '{{ $row['code'] }}', {{ $row['original_budget'] }})"
                                                class="group inline-flex flex-col items-end hover:opacity-90 focus:outline-none text-right transition"
                                                title="Click to view & add Detail Object Heads for this budget">
                                            <span class="font-black text-sm text-indigo-700 underline decoration-indigo-300 decoration-dotted group-hover:decoration-solid group-hover:text-indigo-900">
                                                {{ number_format($row['original_budget']) }}
                                            </span>
                                            <span class="text-[10px] font-sans font-bold text-slate-500 group-hover:text-indigo-700 flex items-center gap-1">
                                                <span>{{ $row['department']->budgetHeads->count() }} Heads</span>
                                                <svg class="w-3 h-3 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                            </span>
                                        </button>
                                    </td>

                                    <!-- Expenditure -->
                                    <td class="py-3.5 px-4 text-right font-bold font-mono {{ $row['expenditure'] > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                        {{ number_format($row['expenditure']) }}
                                    </td>

                                    <!-- Released Budget -->
                                    <td class="py-3.5 px-4 text-right font-black text-indigo-700 font-mono">
                                        {{ number_format($row['released_budget']) }}
                                    </td>

                                    <!-- Released Budget Balance -->
                                    <td class="py-3.5 px-4 text-right font-black text-emerald-700 font-mono bg-emerald-50/20">
                                        {{ number_format($row['released_balance']) }}
                                    </td>

                                    <!-- Actions -->
                                    <td class="py-3.5 px-4 text-center no-print">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('departments.show', $row['department']) }}" title="View Department" class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold rounded transition">
                                                Details
                                            </a>
                                            <button type="button" 
                                                    onclick="openBudgetDetailModal({{ $row['department']->id }}, '{{ addslashes($row['name']) }}', '{{ $row['code'] }}', {{ $row['original_budget'] }})" 
                                                    title="Manage Budget Heads" 
                                                    class="px-2 py-1 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded transition">
                                                Heads
                                            </button>
                                            @if(Auth::user()->isAdmin() && $row['unreleased'] > 0)
                                                <button type="button" onclick="openReleaseModalForDept('{{ $row['department']->id }}', '{{ addslashes($row['name']) }}', '{{ $row['unreleased'] }}')" title="Quick Release Funds" class="px-2 py-1 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded transition">
                                                    + Release
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-500">
                                        No departments found matching the criteria.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <!-- Grand Totals Row (Matching User's Format) -->
                        <tfoot class="bg-slate-100 border-t-2 border-slate-300 font-bold text-xs">
                            <tr>
                                <td colspan="2" class="py-3.5 px-4 text-slate-900 tracking-wide font-bold">
                                    Total:
                                </td>
                                <td class="py-3.5 px-4 text-right text-slate-900 font-mono text-sm">
                                    {{ number_format($totalOriginalBudget) }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-rose-600 font-mono text-sm">
                                    {{ number_format($totalExpenditure) }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-indigo-700 font-mono text-sm">
                                    {{ number_format($totalReleasedBudget) }}
                                </td>
                                <td class="py-3.5 px-4 text-right text-emerald-700 font-mono text-sm bg-emerald-50/50">
                                    {{ number_format($totalReleasedBalance) }}
                                </td>
                                <td class="py-3.5 px-4 no-print"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <!-- Detail Object Desc Statement -->
            @if($selectedDepartment || $detailObjectHeads->isNotEmpty())
                <div class="rs-card">
                    <div class="rs-card-head">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="rs-cc-badge">{{ $selectedDepartment->code ?? 'DEPT' }}</span>
                                <h3 class="font-extrabold text-lg" style="color: #0e2443;">
                                    {{ $selectedDepartment->name ?? 'Department' }} - Detail Object Desc Statement
                                </h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-1">
                                Head-wise original sanctioned budgets, expenditures, releases, and remaining released balance.
                            </p>
                        </div>
                        <div class="flex items-center gap-2 no-print">
                            <button type="button"
                                    onclick="openBudgetDetailModal({{ $selectedDepartment->id ?? 2 }}, '{{ addslashes($selectedDepartment->name ?? 'Civil Works') }}', '{{ $selectedDepartment->code ?? 'CWD' }}', {{ $selectedDepartment->budget_allocated ?? 8500000 }})"
                                    class="rs-btn rs-btn-navy" style="height: 36px; font-size: 0.78rem;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                <span>+ Add / Edit Budget Heads</span>
                            </button>
                        </div>
                    </div>

                    <div style="overflow-x: auto;">
                        <table class="rs-table">
                            <thead>
                                <tr>
                                    <th style="text-align: center; width: 84px;">Year</th>
                                    <th>Detail Object Desc</th>
                                    <th style="text-align: right;">Original Budget</th>
                                    <th style="text-align: right;">Expenditure</th>
                                    <th style="text-align: right;">Released Budget</th>
                                    <th style="text-align: right;">Released Budget Balance</th>
                                    <th style="text-align: center; width: 84px;" class="no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-sans">
                                @forelse($detailObjectHeads as $head)
                                    <tr class="hover:bg-slate-50/75 transition">
                                        <td class="py-3.5 px-4 text-center font-mono font-bold text-slate-600 text-xs">
                                            {{ $head->year }}
                                        </td>
                                        <td class="py-3.5 px-4 font-mono text-xs font-bold text-slate-800">
                                            {{ $head->head_name }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-mono font-semibold text-slate-800">
                                            {{ number_format($head->original_budget) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-mono font-semibold {{ $head->expenditure > 0 ? 'text-rose-600' : 'text-slate-400' }}">
                                            {{ number_format($head->expenditure) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-mono font-bold text-indigo-700">
                                            {{ number_format($head->released_budget) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-mono font-bold text-emerald-700 bg-emerald-50/30">
                                            {{ number_format($head->released_balance) }}
                                        </td>
                                        <td class="py-3.5 px-4 text-center no-print">
                                            <form method="POST" action="{{ route('budget-heads.destroy', $head) }}" onsubmit="return confirm('Remove this budget head?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-slate-400 hover:text-rose-600 transition" title="Delete head">
                                                    <svg class="w-4 h-4 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-slate-500 text-xs">
                                            No detail object heads recorded yet for this department. Click "+ Add / Edit Budget Heads" to allocate ceiling.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-100 border-t-2 border-slate-300 font-bold text-xs">
                                <tr>
                                    <td colspan="2" class="py-3.5 px-4 text-slate-900 font-bold">
                                        Total:
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-slate-900 font-mono text-sm">
                                        {{ number_format($detailObjectHeads->sum('original_budget')) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-rose-600 font-mono text-sm">
                                        {{ number_format($detailObjectHeads->sum('expenditure')) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-indigo-700 font-mono text-sm">
                                        {{ number_format($detailObjectHeads->sum('released_budget')) }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right text-emerald-700 font-mono text-sm bg-emerald-50/50">
                                        {{ number_format($detailObjectHeads->sum(fn($h) => $h->released_balance)) }}
                                    </td>
                                    <td class="py-3.5 px-4 no-print"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            @endif

            <!-- Individual Release Tranches & Transaction History -->
            <div class="rs-card">
                <div class="rs-card-head">
                    <div>
                        <h3 class="font-extrabold text-base" style="color: #0e2443;">Individual Release Tranches &amp; Sanction Orders</h3>
                        <p class="text-xs text-slate-500">Historical transaction log of all fund release notifications issued to departments</p>
                    </div>

                    @if(Auth::user()->isAdmin())
                        <button type="button" onclick="openReleaseModal()" class="rs-btn rs-btn-primary no-print" style="height: 36px; font-size: 0.78rem;">
                            + Release New Funds
                        </button>
                    @endif
                </div>

                <div style="overflow-x: auto;">
                    <table class="rs-table">
                        <thead>
                            <tr>
                                <th>Release Date</th>
                                <th>Department</th>
                                <th>Quarter / Tranche</th>
                                <th>Sanction Ref #</th>
                                <th style="text-align: right;">Released Amount</th>
                                <th>Remarks / Head</th>
                                <th style="text-align: center;" class="no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-sans">
                            @forelse($releases as $rel)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-3 font-mono font-bold text-slate-700">
                                        {{ $rel->release_date->format('d M, Y') }}
                                    </td>
                                    <td class="p-3">
                                        <div class="font-bold text-slate-900">{{ $rel->department->name }}</div>
                                        <div class="text-[10px] text-slate-400 font-mono">{{ $rel->department->code }}</div>
                                    </td>
                                    <td class="p-3">
                                        <span class="inline-block px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                            {{ $rel->quarter }} ({{ $rel->financial_year }})
                                        </span>
                                    </td>
                                    <td class="p-3 font-mono text-slate-600">
                                        {{ $rel->reference_no ?: '---' }}
                                    </td>
                                    <td class="p-3 text-right font-mono font-black text-indigo-700">
                                        PKR {{ number_format($rel->amount, 2) }}
                                    </td>
                                    <td class="p-3 text-slate-500">
                                        {{ $rel->remarks ?: 'General Authorized Release' }}
                                    </td>
                                    <td class="p-3 text-center no-print">
                                        @if(Auth::user()->isAdmin())
                                            <form method="POST" action="{{ route('releases.destroy', $rel) }}" onsubmit="return confirm('Revoke this release?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-500 hover:text-rose-700 font-semibold text-[11px]">
                                                    Revoke
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="p-6 text-center text-slate-500">
                                        No release tranches recorded yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($releases->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $releases->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- Quick Issue Release Modal (Head-wise Release Allocation) -->
    @if(Auth::user()->isAdmin())
        <div id="release-modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
            <div class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden my-8 flex flex-col max-h-[92vh]">
                <div class="px-6 py-4 text-white flex items-center justify-between shrink-0" style="background: #0e2443;">
                    <div>
                        <h3 class="font-bold text-base text-white">Issue Budget Release Tranche</h3>
                        <p class="text-xs text-slate-300">Authorize quarterly fund releases per Detail Object Head</p>
                    </div>
                    <button type="button" onclick="closeReleaseModal()" class="text-slate-300 hover:text-white text-2xl font-bold leading-none p-1 transition">&times;</button>
                </div>

                <form method="POST" action="{{ route('releases.store') }}" class="p-6 space-y-4 overflow-y-auto flex-1" id="global-release-form">
                    @csrf
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Target Department <span class="text-rose-500">*</span></label>
                            <select name="department_id" id="modal-dept-select" required onchange="onModalDeptChange()" class="w-full text-xs rounded-lg border-slate-300 font-medium">
                                <option value="">-- Choose Department --</option>
                                @foreach($dropdownDepartments as $dept)
                                    <option value="{{ $dept->id }}" data-unreleased="{{ $dept->unreleasedBudget() }}" data-heads="{{ $dept->budgetHeads->count() }}">
                                        {{ $dept->code }} - {{ $dept->name }} (Unreleased: PKR {{ number_format($dept->unreleasedBudget()) }})
                                    </option>
                                @endforeach
                            </select>
                            <div id="modal-unreleased-hint" class="text-[11px] text-slate-500 mt-1"></div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Quarter / Tranche <span class="text-rose-500">*</span></label>
                                <select name="quarter" required class="w-full text-xs rounded-lg border-slate-300">
                                    <option value="Q1 (Jul - Sep)">Q1 (Jul - Sep)</option>
                                    <option value="Q2 (Oct - Dec)">Q2 (Oct - Dec)</option>
                                    <option value="Q3 (Jan - Mar)">Q3 (Jan - Mar)</option>
                                    <option value="Q4 (Apr - Jun)">Q4 (Apr - Jun)</option>
                                    <option value="Special Supplementary Tranche">Special Supplementary Tranche</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Financial Year <span class="text-rose-500">*</span></label>
                                <input type="text" name="financial_year" value="2026-2027" required class="w-full text-xs rounded-lg border-slate-300">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Release Date <span class="text-rose-500">*</span></label>
                            <input type="date" name="release_date" value="{{ date('Y-m-d') }}" required class="w-full text-xs rounded-lg border-slate-300">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Sanction / Notification Reference No.</label>
                            <input type="text" name="reference_no" placeholder="e.g. FD/EXP/2026/049" class="w-full text-xs rounded-lg border-slate-300">
                        </div>
                    </div>

                    <!-- Dynamic Head-wise Allocation Container -->
                    <div id="modal-heads-allocation-wrapper" class="space-y-2 pt-2 border-t border-slate-200">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-bold text-slate-800">
                                Detail Object Head Allocation
                            </label>
                            <div id="modal-heads-quick-btns" class="hidden flex flex-wrap items-center gap-1.5">
                                <div class="inline-flex items-center rounded border border-slate-300 bg-white shadow-2xs overflow-hidden focus-within:border-emerald-500 focus-within:ring-1 focus-within:ring-emerald-500">
                                    <span class="px-1.5 py-0.5 text-[10px] font-bold text-slate-500 bg-slate-50 border-r border-slate-200 select-none">Auto %</span>
                                    <input type="number" 
                                           id="modal-custom-release-pct" 
                                           step="0.01" 
                                           min="0" 
                                           max="100" 
                                           placeholder="25" 
                                           class="w-12 px-1 py-0.5 text-[11px] font-mono font-bold text-slate-800 text-right border-0 focus:ring-0 focus:outline-none"
                                           oninput="applyCustomModalPercentage(this.value)">
                                    <span class="px-1 py-0.5 text-[10px] font-bold text-slate-500 select-none">%</span>
                                </div>
                                <button type="button" onclick="setCustomModalPercentage(25)" class="px-2 py-0.5 text-[10px] font-semibold bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded border border-indigo-200 transition">
                                    Auto 25% (Q1)
                                </button>
                                <button type="button" onclick="setCustomModalPercentage(38.75)" class="px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 hover:bg-emerald-100 text-emerald-700 rounded border border-emerald-200 transition">
                                    Auto 38.75%
                                </button>
                                <button type="button" onclick="clearModalHeads()" class="px-2 py-0.5 text-[10px] font-semibold text-rose-500 hover:text-rose-700 transition">
                                    Clear
                                </button>
                            </div>
                        </div>

                        <!-- Table or Loading or Lump Sum Input -->
                        <div id="modal-heads-container" class="border border-slate-200 rounded-xl overflow-hidden shadow-sm max-h-60 overflow-y-auto">
                            <div class="p-4 text-center text-xs text-slate-400">
                                Select a target department above to load its Detail Object Heads.
                            </div>
                        </div>

                        <!-- Fallback Lump Sum Input (if no heads exist) -->
                        <div id="modal-lump-sum-row" class="hidden">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Release Amount (PKR) <span class="text-rose-500">*</span></label>
                            <input type="number" step="0.01" min="1" id="modal-amount-input" name="amount" placeholder="e.g. 5000000" class="w-full text-xs rounded-lg border-slate-300 font-bold">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Remarks / Purpose</label>
                        <input type="text" name="remarks" placeholder="Notes on this release..." class="w-full text-xs rounded-lg border-slate-300">
                    </div>

                    <div class="flex items-center justify-between pt-3 border-t border-slate-200 shrink-0">
                        <div class="text-xs font-mono font-bold text-emerald-700" id="modal-release-live-total">
                            Total Release: PKR 0.00
                        </div>
                        <div class="flex items-center gap-3">
                            <button type="button" onclick="closeReleaseModal()" class="rs-btn rs-btn-white" style="height: 36px;">
                                Cancel
                            </button>
                            <button type="submit" id="btn-modal-confirm-release" class="rs-btn rs-btn-navy" style="height: 36px;">
                                Confirm Fund Release
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Budget Detail & Object Heads Allocation Modal (Title Case / Abcd style) -->
    <div id="budget-detail-modal-overlay" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4 overflow-y-auto">
        <div class="relative w-full max-w-5xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden my-8 flex flex-col max-h-[92vh]">
            
            <!-- Modal Header -->
            <div class="px-6 py-4 text-white flex items-center justify-between shrink-0" style="background: #0e2443;">
                <div>
                    <div class="flex items-center gap-2">
                        <span id="modal-head-dept-code" class="rs-cc-badge">DEPT</span>
                        <h3 class="text-base font-bold text-white tracking-wide" id="modal-head-dept-name">Department Name</h3>
                    </div>
                    <p class="text-xs text-slate-300 mt-0.5">Detail Object Desc &amp; Head-wise Budget Allocation (Original &amp; Released Breakdown)</p>
                </div>
                <button type="button" onclick="closeBudgetDetailModal()" class="text-slate-300 hover:text-white text-2xl font-bold leading-none p-1 transition">&times;</button>
            </div>

            <!-- Department Budget Summary Pill Bar -->
            <div class="px-6 py-3 bg-slate-50 border-b border-slate-200 grid grid-cols-2 sm:grid-cols-4 gap-3 text-xs shrink-0">
                <div class="p-2.5 bg-white rounded-lg border border-slate-200">
                    <span class="text-[11px] font-bold text-slate-500 block">Sanctioned Ceiling</span>
                    <span class="text-sm font-black text-slate-800 font-mono" id="modal-dept-allocated-badge">PKR 0.00</span>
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
                
                <!-- Table (Title Case / Abcd style) -->
                <div class="border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <table class="rs-table" style="font-size: 0.78rem;">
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
                        <input type="hidden" id="form-dept-id" value="">
                        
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

    <!-- Scripts -->
    <script>
        function openReleaseModal() {
            document.getElementById('release-modal-overlay').classList.remove('hidden');
            onModalDeptChange();
        }

        function closeReleaseModal() {
            document.getElementById('release-modal-overlay').classList.add('hidden');
        }

        function openReleaseModalForDept(deptId, deptName, maxAmount) {
            var select = document.getElementById('modal-dept-select');
            select.value = deptId;
            openReleaseModal();
        }

        function onModalDeptChange() {
            var select = document.getElementById('modal-dept-select');
            var opt = select.options[select.selectedIndex];
            var deptId = select.value;
            var unreleased = opt ? opt.getAttribute('data-unreleased') : null;
            var hint = document.getElementById('modal-unreleased-hint');
            var container = document.getElementById('modal-heads-container');
            var quickBtns = document.getElementById('modal-heads-quick-btns');
            var lumpSumRow = document.getElementById('modal-lump-sum-row');
            var lumpSumInput = document.getElementById('modal-amount-input');

            if (unreleased && parseFloat(unreleased) > 0) {
                hint.textContent = 'Maximum available to release: PKR ' + Number(unreleased).toLocaleString();
            } else if (unreleased) {
                hint.textContent = 'Ceiling exhausted: 100% of budget already released.';
            } else {
                hint.textContent = '';
            }

            if (!deptId) {
                container.innerHTML = `<div class="p-4 text-center text-xs text-slate-400">Select a target department above to load its Detail Object Heads.</div>`;
                quickBtns.classList.add('hidden');
                lumpSumRow.classList.add('hidden');
                recalculateModalReleaseTotal();
                return;
            }

            container.innerHTML = `<div class="p-4 text-center text-xs text-slate-400">Loading Detail Object Heads for department...</div>`;

            fetch(`/departments/${deptId}/budget-heads?year=2026`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => res.json())
            .then(data => {
                const heads = data.heads || [];
                if (heads.length > 0) {
                    quickBtns.classList.remove('hidden');
                    lumpSumRow.classList.add('hidden');
                    if (lumpSumInput) lumpSumInput.removeAttribute('required');

                    let html = `
                        <table class="w-full text-left border-collapse text-xs">
                            <thead class="bg-slate-100 border-b border-slate-200 text-slate-700 font-bold sticky top-0 z-10">
                                <tr>
                                    <th class="py-2 px-3">Detail Object Desc</th>
                                    <th class="py-2 px-3 text-right">Original Budget</th>
                                    <th class="py-2 px-3 text-right">Expenditure</th>
                                    <th class="py-2 px-3 text-right">Released Budget</th>
                                    <th class="py-2 px-3 text-right">Released Budget Balance</th>
                                    <th class="py-2 px-3 text-right w-36">Tranche Release (PKR)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-sans">
                    `;
                    heads.forEach(h => {
                        const exp = parseFloat(h.expenditure) || 0;
                        const rel = parseFloat(h.released_budget) || 0;
                        const bal = Math.max(0, rel - exp);
                        html += `
                            <tr class="hover:bg-slate-50 transition">
                                <td class="py-1.5 px-3 font-mono font-bold text-slate-800">${escapeHtml(h.head_name)}</td>
                                <td class="py-1.5 px-3 text-right font-mono text-slate-600">${Number(h.original_budget).toLocaleString()}</td>
                                <td class="py-1.5 px-3 text-right font-mono ${exp > 0 ? 'text-rose-600' : 'text-slate-400'}">${exp.toLocaleString()}</td>
                                <td class="py-1.5 px-3 text-right font-mono text-indigo-700 font-semibold">${rel.toLocaleString()}</td>
                                <td class="py-1.5 px-3 text-right font-mono text-emerald-700 font-bold bg-emerald-50/40">${bal.toLocaleString()}</td>
                                <td class="py-1.5 px-3 text-right">
                                    <input type="number" step="0.01" min="0" 
                                           name="heads[${h.id}][amount]" 
                                           data-orig="${h.original_budget}" 
                                           placeholder="0" 
                                           class="modal-head-release-input w-full text-xs rounded-lg border-slate-300 py-1 font-mono font-bold text-right text-emerald-700 focus:ring-emerald-500 focus:border-emerald-500"
                                           oninput="recalculateModalReleaseTotal()">
                                </td>
                            </tr>
                        `;
                    });
                    html += `</tbody></table>`;
                    container.innerHTML = html;
                } else {
                    quickBtns.classList.add('hidden');
                    lumpSumRow.classList.remove('hidden');
                    if (lumpSumInput) {
                        lumpSumInput.setAttribute('required', 'required');
                        if (unreleased) lumpSumInput.max = unreleased;
                    }
                    container.innerHTML = `<div class="p-4 text-center text-xs text-slate-500">No detail object heads configured yet for this department. Enter total release amount below.</div>`;
                }
                recalculateModalReleaseTotal();
            })
            .catch(err => {
                container.innerHTML = `<div class="p-4 text-center text-xs text-rose-500">Error loading heads: ${err.message}</div>`;
                lumpSumRow.classList.remove('hidden');
            });
        }

        function recalculateModalReleaseTotal() {
            const inputs = document.querySelectorAll('.modal-head-release-input');
            let total = 0;
            if (inputs.length > 0) {
                inputs.forEach(inp => {
                    const val = parseFloat(inp.value) || 0;
                    total += val;
                });
            } else {
                const lump = document.getElementById('modal-amount-input');
                total = lump ? (parseFloat(lump.value) || 0) : 0;
            }

            const formatted = 'PKR ' + total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const liveTotal = document.getElementById('modal-release-live-total');
            const confirmBtn = document.getElementById('btn-modal-confirm-release');
            if (liveTotal) liveTotal.textContent = 'Total Release: ' + formatted;
            if (confirmBtn && total > 0) {
                confirmBtn.textContent = 'Confirm Release (' + formatted + ')';
            } else if (confirmBtn) {
                confirmBtn.textContent = 'Confirm Fund Release';
            }
        }

        function applyCustomModalPercentage(val) {
            const pct = parseFloat(val);
            if (isNaN(pct) || pct < 0) {
                clearModalHeads(false);
                return;
            }
            const ratio = pct / 100;
            const inputs = document.querySelectorAll('.modal-head-release-input');
            inputs.forEach(inp => {
                const orig = parseFloat(inp.getAttribute('data-orig')) || 0;
                if (orig > 0) {
                    inp.value = Math.round(orig * ratio);
                }
            });
            recalculateModalReleaseTotal();
        }

        function setCustomModalPercentage(pct) {
            const input = document.getElementById('modal-custom-release-pct');
            if (input) input.value = pct;
            applyCustomModalPercentage(pct);
        }

        function autoFillModalHeads(percentage) {
            setCustomModalPercentage(percentage * 100);
        }

        function clearModalHeads(clearPctInput = true) {
            if (clearPctInput) {
                const input = document.getElementById('modal-custom-release-pct');
                if (input) input.value = '';
            }
            const inputs = document.querySelectorAll('.modal-head-release-input');
            inputs.forEach(inp => {
                inp.value = '';
            });
            recalculateModalReleaseTotal();
        }

        let currentModalDeptId = null;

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
    </script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            nav, header {
                display: none !important;
            }
            body {
                background: white !important;
                color: black !important;
            }
        }
    </style>
</x-app-layout>
