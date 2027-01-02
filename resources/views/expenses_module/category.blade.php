<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $queryStr = http_build_query(request()->only(['search', 'status', 'payment_source', 'date_from', 'date_to', 'department_id', 'cost_centre', 'utility_type', 'billing_month', 'card_bank', 'household_member', 'expense_category']));
        $exportUrl = route('expenses.module.export', $category) . ($queryStr ? '?' . $queryStr : '');
        $printListUrl = route('expenses.module.print-list', $category) . ($queryStr ? '?' . $queryStr : '');
        $currentStatus = request('status', '');
        $isBillLedger = in_array($category, ['credit_card_payments', 'utilities'], true);

        $searchPlaceholder = match ($category) {
            'credit_card_payments' => 'Search by Form ID, card bank name or amount...',
            'department_daily_expenses' => 'Search by Form ID, cost center, department, description or payment source...',
            'home_expenses' => 'Search by Form ID, store, description or bank ref...',
            'utilities' => 'Search by Form ID, consumer #, utility type or account...',
            default => 'Search by Form ID, vendor, description or bill no...',
        };

        $kpiClass = match ($category) {
            'home_expenses' => 'kpi-purple',
            'office_expenses' => 'kpi-green',
            'credit_card_payments' => 'kpi-orange',
            'utilities' => 'kpi-maroon',
            default => 'kpi-blue',
        };
    @endphp

    <div class="dcc-shell exp-cat-scope exp-theme-{{ $category }}" x-data="{ settingsOpen: false }">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success"><span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $errors->first() }}</span></div>
            @endif

            {{-- 1. CATEGORY MASTER HEADER BANNER (Locked PDF Structure + Category Color Identity) --}}
            <div class="exp-master-banner is-themed">
                <div class="exp-master-banner-bg" aria-hidden="true">
                    <svg class="exp-master-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#000000" fill-opacity="0.16"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#FFFFFF" fill-opacity="0.14"/>
                    </svg>
                    <div class="exp-master-secretariat">
                        <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
                            <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
                            <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
                            <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
                            <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
                            <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
                            <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                            <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                            <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                            <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                            <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        </svg>
                    </div>
                </div>

                <div class="exp-master-left">
                    <div class="exp-master-icon" aria-hidden="true">
                        <x-master-icon type="expenses" />
                    </div>
                    <div class="exp-master-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <h1 class="exp-master-title">
                            <span>{{ $meta['short'] ?? $meta['label'] }}</span>
                            <span class="exp-verified-pill">Verified Ledger</span>
                        </h1>
                        <p class="exp-master-sub">{{ $meta['description'] }}</p>
                    </div>
                </div>

                <div class="exp-master-actions">
                    @if(!empty($canExport))
                        <a href="{{ $exportUrl }}" class="exp-master-ghost-btn">
                            <i class="fa-solid fa-file-arrow-down"></i>
                            <span>Export</span>
                        </a>
                    @endif
                    @if(!empty($canCreate))
                        <button type="button"
                                class="exp-master-pill-btn"
                                style="color:var(--cat-accent);"
                                x-data
                                @click="$dispatch('open-expense-create', { category: '{{ $category }}' })">
                            <i class="fa-solid fa-plus"></i>
                            <span>Add Entry</span>
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.dashboard') }}" class="exp-master-ghost-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            {{-- 2. FOUR LOCKED CURVED-WAVE SUMMARY KPI CARDS --}}
            <div class="exp-stat-grid">
                <div class="exp-wave-kpi {{ $kpiClass }}">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">
                            {{ $category === 'credit_card_payments' ? 'Total Bill' : ($category === 'utilities' ? 'Total Bill Amount' : 'Category Total') }}
                        </div>
                        <div class="exp-wave-kpi-val">PKR {{ number_format($totals['total'], 0) }}</div>
                        <div class="exp-wave-kpi-sub">{{ str_pad((string) $totals['count'], 2, '0', STR_PAD_LEFT) }} {{ $totals['count'] === 1 ? 'Record' : 'Records' }}</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-green">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">{{ $isBillLedger ? 'Total Paid' : 'Paid / Completed' }}</div>
                        <div class="exp-wave-kpi-val" style="color:#15803D;">PKR {{ number_format($totals['paid'], 0) }}</div>
                        <div class="exp-wave-kpi-sub">Settled Disbursements</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-amber">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">{{ $isBillLedger ? 'Outstanding / Due' : 'Pending / Upcoming' }}</div>
                        <div class="exp-wave-kpi-val" style="color:#B45309;">PKR {{ number_format($totals['pending'], 0) }}</div>
                        <div class="exp-wave-kpi-sub">Remaining Due Balance</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                @if($isBillLedger)
                    <div class="exp-wave-kpi {{ $kpiClass }}">
                        <div class="exp-wave-kpi-ico" style="background:#16A34A;" aria-hidden="true">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl" style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <span>Payment Settled</span>
                                <strong style="color:#0B2863;font-size:16px;">{{ $settledPct }}%</strong>
                            </div>
                            <div style="width:100%;height:7px;background:#E2E8F0;border-radius:999px;overflow:hidden;margin:6px 0;">
                                <div style="width:{{ $settledPct }}%;height:100%;background:#16A34A;"></div>
                            </div>
                            <div class="exp-wave-kpi-sub">
                                {{ $category === 'credit_card_payments' ? 'Total Cards:' : 'Total Bills:' }} <strong>{{ str_pad((string) ($statusCounts['all'] ?? 0), 2, '0', STR_PAD_LEFT) }}</strong>
                            </div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                @else
                    <div class="exp-wave-kpi {{ $kpiClass }}">
                        <div class="exp-wave-kpi-ico" style="background:#16A34A;" aria-hidden="true">
                            <i class="fa-solid fa-chart-pie"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl" style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                <span>Monthly Budget</span>
                                <strong style="color:#0B2863;font-size:16px;">{{ $budgetUsedPct }}%</strong>
                            </div>
                            <div style="width:100%;height:7px;background:#E2E8F0;border-radius:999px;overflow:hidden;margin:6px 0;">
                                <div style="width:{{ min(100, $budgetUsedPct) }}%;height:100%;background:{{ $budgetUsedPct > 100 ? '#DC2626' : '#16A34A' }};"></div>
                            </div>
                            <div class="exp-wave-kpi-sub" style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                <span>Limit: PKR {{ number_format($monthlyBudgetLimit, 0) }}</span>
                                @if(!empty($canEdit))
                                    <button type="button" @click="settingsOpen = true" style="background:none;border:none;color:var(--cat-accent);font-weight:800;font-size:11.5px;cursor:pointer;padding:0;">Configure</button>
                                @endif
                            </div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                @endif
            </div>

            {{-- 3. LOCKED CURVED-TAB FILTER & LEDGER CARD (Blue #1565C0 Outer Border) --}}
            <div class="exp-lock-card">
                <div class="exp-lock-strip">
                    <div class="exp-lock-tab-group">
                        <div class="exp-lock-tab is-themed">
                            <span class="exp-lock-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-eye"></i>
                            </span>
                            <span>{{ $meta['short'] ?? $meta['label'] }} Ledger</span>
                        </div>
                        <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="exp-lock-strip-right">
                        @if(!empty($canCreate))
                            <button type="button"
                                    x-data
                                    @click="$dispatch('open-expense-create', { category: '{{ $category }}' })"
                                    class="exp-btn-outline"
                                    style="height:34px;font-size:12.5px;border-color:#9DC0EC;color:#0B2863;">
                                <i class="fa-solid fa-square-plus"></i>
                                <span>Add Entry</span>
                            </button>
                        @endif
                        <a href="{{ $printListUrl }}" target="_blank" class="exp-btn-outline" style="height:34px;font-size:12.5px;border-color:#9DC0EC;color:#0B2863;">
                            <i class="fa-solid fa-print"></i>
                            <span>Print List</span>
                        </a>
                    </div>
                </div>

                {{-- Search + Quick Status Filter Pills + Date/Attribute Filters --}}
                <div style="padding:16px 18px;border-bottom:1.5px solid #B6D4F6;background:#F8FBFF;display:flex;flex-direction:column;gap:14px;">
                    <form method="GET" action="{{ route('expenses.module.category', $category) }}" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                        <div class="exp-search" style="flex:1 1 320px;">
                            <i class="fa-solid fa-magnifying-glass" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#64748B;font-size:13px;pointer-events:none;"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder }}" class="exp-input" style="padding-left:34px;">
                        </div>

                        <div class="exp-status-pills" style="margin:0;">
                            <a href="{{ route('expenses.module.category', $category) }}"
                               class="exp-pill-tab {{ $currentStatus === '' ? 'is-active' : '' }}">
                                <span>All</span>
                                <span class="exp-pill-count">{{ $statusCounts['all'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'paid'])) }}"
                               class="exp-pill-tab {{ $currentStatus === 'paid' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-lock" style="font-size:11px;"></i>
                                <span>{{ $isBillLedger ? 'Paid & Settled' : 'Paid & Frozen' }}</span>
                                <span class="exp-pill-count">{{ $statusCounts['paid'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'pending'])) }}"
                               class="exp-pill-tab {{ $currentStatus === 'pending' ? 'is-active' : '' }}">
                                <i class="fa-solid fa-hourglass-half" style="font-size:11px;"></i>
                                <span>{{ $isBillLedger ? 'Outstanding' : 'Upcoming' }}</span>
                                <span class="exp-pill-count">{{ $statusCounts['pending'] ?? 0 }}</span>
                            </a>
                        </div>
                    </form>

                    <form method="GET" action="{{ route('expenses.module.category', $category) }}" class="exp-filters">
                        @if(request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                        @if($currentStatus)
                            <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif

                        <div class="exp-filter-group">
                            <span class="exp-filter-label">From Date</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="exp-input">
                        </div>

                        <div class="exp-filter-group">
                            <span class="exp-filter-label">To Date</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="exp-input">
                        </div>

                        @if($category === 'credit_card_payments')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Card Bank Name</span>
                                <select name="card_bank" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($cardBanks as $cb)
                                        <option value="{{ $cb }}" {{ request('card_bank') === $cb ? 'selected' : '' }}>{{ $cb }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($category === 'department_daily_expenses')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Cost Center</span>
                                <select name="cost_centre" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($costCentres as $cc)
                                        @if($cc->code)
                                            <option value="{{ $cc->code }}" {{ request('cost_centre') === $cc->code ? 'selected' : '' }}>{{ $cc->code }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Department Name</span>
                                <select name="department_id" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Payment Source</span>
                                <select name="payment_source" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($paymentSources as $ps)
                                        <option value="{{ $ps }}" {{ request('payment_source') === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($category === 'home_expenses')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Payment Source</span>
                                <select name="payment_source" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($paymentSources as $ps)
                                        <option value="{{ $ps }}" {{ request('payment_source') === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Household Member</span>
                                <select name="household_member" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($householdMembers as $hm)
                                        <option value="{{ $hm }}" {{ request('household_member') === $hm ? 'selected' : '' }}>{{ $hm }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($category === 'utilities')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Utility Type</span>
                                <select name="utility_type" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($utilityTypes as $ut)
                                        <option value="{{ $ut }}" {{ request('utility_type') === $ut ? 'selected' : '' }}>{{ $ut }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Billing Month</span>
                                <input type="month" name="billing_month" value="{{ request('billing_month') }}" class="exp-input" onchange="this.form.submit()">
                            </div>
                        @elseif($category === 'office_expenses')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Expense Category</span>
                                <select name="expense_category" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($officeCategories as $oc)
                                        <option value="{{ $oc }}" {{ request('expense_category') === $oc ? 'selected' : '' }}>{{ $oc }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Department / Office</span>
                                <select name="department_id" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="exp-filter-group">
                            <span class="exp-filter-label">{{ $category === 'office_expenses' ? 'Payment Status' : 'Status' }}</span>
                            <select name="status" class="exp-select" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="paid" {{ $currentStatus === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending / Outstanding</option>
                                <option value="partial" {{ $currentStatus === 'partial' ? 'selected' : '' }}>Partially Paid</option>
                                <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <button type="submit" class="exp-btn-primary">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                <span>Search</span>
                            </button>
                            <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">
                                <i class="fa-solid fa-rotate-left"></i>
                                <span>Reset</span>
                            </a>
                            @if(!empty($canDelete) && $expenses->count() > 0)
                                <button type="button"
                                        class="erp-bulk-del-btn"
                                        style="height:36px;"
                                        data-erp-bulk-btn
                                        data-target="#expModuleCategoryTable"
                                        data-action="{{ route('expenses.module.bulk-destroy', $category) }}"
                                        data-label="expense(s)">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span class="erp-bulk-btn-label">Bulk Delete</span>
                                </button>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Locked Category Ledger Table (Separated Rounded Cells, Center-Aligned) --}}
                <div class="exp-lock-table-wrap">
                    <div class="exp-lock-table-outer">
                        <table id="expModuleCategoryTable" class="exp-lock-table">
                            <thead>
                                <tr>
                                    @if(!empty($canDelete) && $expenses->count() > 0)
                                        <th class="erp-bulk-cell" style="display:none;width:40px;">
                                            <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                        </th>
                                    @endif
                                    <th style="white-space:nowrap;">Form ID</th>
                                    @if($category === 'credit_card_payments')
                                        <th>Card Bank Name</th>
                                        <th>Payment Date</th>
                                        <th>Due Date</th>
                                        <th>Total Bill</th>
                                        <th>Paid Amount</th>
                                    @elseif($category === 'department_daily_expenses')
                                        <th>Date</th>
                                        <th>Cost Centre</th>
                                        <th>Department Name</th>
                                        <th>Payment Source</th>
                                        <th>Amount</th>
                                        <th>Description &amp; Details</th>
                                    @elseif($category === 'home_expenses')
                                        <th>Date</th>
                                        <th>Description</th>
                                        <th>Household Member</th>
                                        <th>Paid To / Store</th>
                                        <th>Payment Source</th>
                                    @elseif($category === 'utilities')
                                        <th>Utility Type</th>
                                        <th>Consumer / Account #</th>
                                        <th>Billing Month</th>
                                        <th>Due Date</th>
                                        <th>Bill Amount</th>
                                        <th>Paid Amount</th>
                                        <th>Payment Date</th>
                                        <th>Payment Source</th>
                                    @elseif($category === 'office_expenses')
                                        <th>Date</th>
                                        <th>Expense Category</th>
                                        <th>Description</th>
                                        <th>Department / Office</th>
                                        <th>Payee / Vendor</th>
                                        <th>Amount</th>
                                    @endif

                                    <th>Status</th>
                                    @if($category === 'home_expenses')
                                        <th>Amount</th>
                                    @endif
                                    <th style="white-space:nowrap;">Voucher / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $e)
                                    @php
                                        $m = $e->meta ?? [];
                                        $detailUrl = route('expenses.module.show', [$category, $e->id]);
                                        $isPartial = $e->status === 'pending' && $e->paid_amount_value > 0 && $e->paid_amount_value < (float) $e->amount;
                                        $isOverdue = $e->due_date && $e->due_date->lt(\Carbon\Carbon::today()) && $e->status === 'pending';
                                    @endphp
                                    <tr>
                                        @if(!empty($canDelete) && $expenses->count() > 0)
                                            @php $canBulkRow = !empty($isAdmin) || ($e->status !== 'paid' && $e->paid_amount_value <= 0 && !$e->is_frozen && $e->status !== 'cancelled'); @endphp
                                            <td class="erp-bulk-cell" style="display:none;">
                                                @if($canBulkRow)
                                                    <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $e->id }}">
                                                @else
                                                    <span class="text-slate-300">-</span>
                                                @endif
                                            </td>
                                        @endif
                                        <td style="white-space:nowrap;">
                                            <a href="{{ $detailUrl }}" class="exp-form-id-link">
                                                {{ $e->voucher_no }}
                                            </a>
                                        </td>

                                        @if($category === 'credit_card_payments')
                                            <td>
                                                <span style="display:inline-flex;align-items:center;justify-content:center;gap:8px;font-weight:700;color:#0B2863;">
                                                    @include('expenses_module.partials.bank_logo', ['bankName' => $m['card_name'] ?? $e->payee_name ?? ''])
                                                    <span>{{ $m['card_name'] ?? $e->payee_name ?? '-' }}</span>
                                                </span>
                                                @if(!empty($m['card_last4']))
                                                    <span style="font-size:11px;color:#64748B;font-weight:600;">(&bull;&bull;&bull;&bull; {{ $m['card_last4'] }})</span>
                                                @endif
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <i class="fa-solid fa-calendar" style="color:#64748B;margin-right:4px;"></i>
                                                {{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : ($e->expense_date ? $e->expense_date->format('M d, Y') : '-') }}
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <i class="fa-solid fa-calendar-check" style="color:#64748B;margin-right:4px;"></i>
                                                {{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}
                                            </td>
                                            <td><strong style="color:var(--cat-text);">PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            <td style="color:#15803D;font-weight:800;">PKR {{ number_format($e->paid_amount_value, 0) }}</td>
                                        @elseif($category === 'department_daily_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><span class="exp-badge exp-theme-badge">{{ $e->cost_centre ?: '-' }}</span></td>
                                            <td><strong>{{ $e->department?->name ?? '-' }}</strong></td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td><strong style="color:var(--cat-text);">PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            @php $cleanDailyDesc = preg_replace('/^\[[A-Z]+-\d+\]\s*[^—]*—\s*/u', '', (string) ($e->description ?: $e->title)); @endphp
                                            <td>{{ Str::limit($cleanDailyDesc, 52) }}</td>
                                        @elseif($category === 'home_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><strong>{{ $m['expense_type'] ?? $e->title }}</strong>{{ $e->description ? ' — ' . Str::limit($e->description, 32) : '' }}</td>
                                            <td>{{ $m['household_member'] ?? '-' }}</td>
                                            <td>{{ $m['paid_to_store'] ?? $e->payee_name ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'utilities')
                                            @php
                                                $uName = strtolower((string) ($m['utility_type'] ?? $e->title));
                                                $uIcon = match (true) {
                                                    str_contains($uName, 'ssgc') || str_contains($uName, 'gas') => 'fa-solid fa-fire-flame-curved',
                                                    str_contains($uName, 'elec') || str_contains($uName, 'ke') => 'fa-solid fa-bolt',
                                                    str_contains($uName, 'water') => 'fa-solid fa-droplet',
                                                    str_contains($uName, 'ptcl') || str_contains($uName, 'phone') => 'fa-solid fa-phone',
                                                    str_contains($uName, 'net') => 'fa-solid fa-globe',
                                                    default => 'fa-solid fa-faucet-drip',
                                                };
                                            @endphp
                                            <td>
                                                <span style="display:inline-flex;align-items:center;gap:6px;font-weight:700;color:#0B2863;">
                                                    <i class="{{ $uIcon }}" style="color:var(--cat-accent);"></i>
                                                    <span>{{ $m['utility_type'] ?? $e->title }}</span>
                                                </span>
                                            </td>
                                            <td style="font-family:monospace !important;font-weight:700;">{{ $m['consumer_number'] ?? '-' }}</td>
                                            <td style="white-space:nowrap;">{{ $m['billing_month'] ?? '-' }}</td>
                                            <td style="white-space:nowrap;">{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td><strong style="color:var(--cat-text);">PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            <td style="color:#15803D;font-weight:800;">PKR {{ number_format($e->paid_amount_value, 0) }}</td>
                                            <td style="white-space:nowrap;">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-M-Y') : '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'office_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><strong>{{ $m['expense_category'] ?? $e->title }}</strong></td>
                                            <td>{{ Str::limit($e->description ?: $e->title, 48) }}</td>
                                            <td>{{ $e->department?->name ?? ($m['department'] ?? '-') }}</td>
                                            <td>{{ $e->payee_name ?? '-' }}</td>
                                            <td><strong style="color:var(--cat-text);">PKR {{ number_format($e->amount, 0) }}</strong></td>
                                        @endif

                                        <td>
                                            @if($e->status === 'paid')
                                                <span class="exp-badge exp-badge-paid"><i class="fa-solid fa-circle-check"></i> Paid{{ $e->is_frozen ? ' & Frozen' : '' }}</span>
                                            @elseif($e->status === 'cancelled')
                                                <span class="exp-badge exp-badge-cancelled"><i class="fa-solid fa-ban"></i> Cancelled</span>
                                                @if(!empty($e->cancellation_reason))
                                                    <div style="font-size:10.5px;color:#B91C1C;font-weight:600;margin-top:3px;max-width:165px;white-space:normal;" title="{{ $e->cancellation_reason }}">
                                                        Reason: {{ Str::limit($e->cancellation_reason, 36) }}
                                                    </div>
                                                @endif
                                            @elseif($isOverdue)
                                                <span class="exp-badge exp-badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                            @elseif($isPartial)
                                                <span class="exp-badge exp-badge-partial"><i class="fa-solid fa-circle-half-stroke"></i> Partial</span>
                                            @else
                                                <span class="exp-badge exp-badge-pending"><i class="fa-solid fa-clock"></i> {{ $isBillLedger ? 'Outstanding' : 'Pending' }}</span>
                                            @endif
                                            @if($category === 'department_daily_expenses')
                                                @php $et = strtolower((string) ($m['entry_type'] ?? 'debit')); @endphp
                                                <span class="exp-badge {{ $et === 'credit' ? 'exp-badge-paid' : 'exp-badge-blue' }}" style="margin-left:3px;">
                                                    {{ ucfirst($et) }}
                                                </span>
                                            @endif
                                            @if($e->is_overpayment_flagged || $e->overpayment_amount > 0)
                                                <span class="exp-badge exp-badge-overdue" title="Paid exceeds bill amount — review needed">Overpaid</span>
                                                <div style="font-size:10.5px;font-weight:700;color:#B91C1C;margin-top:3px;">
                                                    Paid: PKR {{ number_format($e->paid_amount_value, 0) }} (Bal: -{{ number_format($e->overpayment_amount, 0) }})
                                                </div>
                                            @endif
                                        </td>

                                        @if($category === 'home_expenses')
                                            <td><strong style="color:var(--cat-text);">PKR {{ number_format($e->amount, 0) }}</strong></td>
                                        @endif

                                        <td style="white-space:nowrap;">
                                            <div class="exp-actions" style="justify-content:center;">
                                                @if($e->receipt_file)
                                                    <a href="{{ route('expenses.module.attachment', [$category, $e->id]) }}"
                                                       target="_blank"
                                                       class="exp-circle-act is-doc"
                                                       title="View Uploaded Attachment ({{ basename($e->receipt_file) }})">
                                                        <i class="fa-solid fa-paperclip"></i>
                                                    </a>
                                                @endif
                                                <a href="{{ route('expenses.module.print', [$category, $e->id]) }}"
                                                   target="_blank"
                                                   class="exp-circle-act is-print"
                                                   title="Print Voucher ({{ $e->voucher_no }})">
                                                    <i class="fa-solid fa-print"></i>
                                                </a>
                                                <a href="{{ $detailUrl }}"
                                                   class="exp-circle-act is-view"
                                                   title="View Payment Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                @if(!empty($canEdit) && !$e->is_frozen && $e->status !== 'cancelled')
                                                    <button type="button"
                                                            class="exp-circle-act is-edit"
                                                            title="Edit Record"
                                                            x-data
                                                            @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $e->id }} })">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                @endif
                                                @if(!empty($canDelete))
                                                    @if(!empty($isAdmin))
                                                        <form id="del-exp-{{ $e->id }}" action="{{ route('expenses.module.destroy', [$category, $e->id]) }}" method="POST" style="margin:0;display:inline;">
                                                            @csrf
                                                            @method('DELETE')
                                                            @php
                                                                $delMsg = 'Are you sure you want to permanently delete ' . addslashes($e->voucher_no) . '?';
                                                                if (!empty($e->cancellation_reason)) {
                                                                    $delMsg .= ' User Cancellation Reason: "' . addslashes($e->cancellation_reason) . '"';
                                                                }
                                                            @endphp
                                                            <button type="button"
                                                                    class="exp-circle-act is-del"
                                                                    title="Delete Record Permanently (Admin)"
                                                                    onclick="const f=document.getElementById('del-exp-{{ $e->id }}'); window.openConfirmDeleteModal('{{ $delMsg }}', () => f.submit());">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        </form>
                                                    @elseif($e->status !== 'cancelled')
                                                        @if($e->status === 'paid' || $e->paid_amount_value > 0 || $e->is_frozen)
                                                            <button type="button"
                                                                    class="exp-circle-act is-del"
                                                                    title="Reverse / Cancel Paid Record"
                                                                    onclick="openExpenseCancelModal('{{ route('expenses.module.cancel', [$category, $e->id]) }}', '{{ addslashes($e->voucher_no) }}')">
                                                                <i class="fa-solid fa-trash-can"></i>
                                                            </button>
                                                        @else
                                                            <form id="del-exp-{{ $e->id }}" action="{{ route('expenses.module.destroy', [$category, $e->id]) }}" method="POST" style="margin:0;display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                        class="exp-circle-act is-del"
                                                                        title="Delete Record"
                                                                        onclick="const f=document.getElementById('del-exp-{{ $e->id }}'); window.openConfirmDeleteModal('Are you sure you want to delete {{ addslashes($e->voucher_no) }}?', () => f.submit());">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endif
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td data-base-colspan="12" colspan="12" class="exp-empty">
                                            No {{ strtolower($meta['label']) }} entries found matching these criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($expenses->total() > 0)
                    <div class="exp-pagination-wrap">
                        <x-erp-pagination :paginator="$expenses" label="entries" />
                    </div>
                @endif
            </div>

        </div>

        {{-- Category Settings Modal (Monthly Budget Limit & Configurable Dropdowns) --}}
        <div x-show="settingsOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="settingsOpen = false">
            <div class="exp-modal exp-modal-sm exp-theme-{{ $category }}" x-transition>
                <form method="POST" action="{{ route('expenses.module.settings', $category) }}">
                    @csrf
                    <div class="exp-modal-head">
                        <h3 class="exp-modal-title">
                            <i class="fa-solid fa-sliders"></i>
                            <span>{{ $meta['short'] ?? $meta['label'] }} &mdash; Settings</span>
                        </h3>
                        <button type="button" class="exp-modal-close" @click="settingsOpen = false">&times;</button>
                    </div>
                    <div class="exp-modal-body">
                        <div class="exp-form-rows">
                            @if(!$isBillLedger)
                                <div class="exp-form-row">
                                    <label class="exp-label">Monthly Budget Limit (PKR)</label>
                                    <input type="number" step="100" min="0" name="monthly_budget_limit" value="{{ $monthlyBudgetLimit }}" class="exp-input">
                                </div>
                            @endif
                            @if($category === 'home_expenses')
                                <div>
                                    <label class="exp-label" style="display:block;margin-bottom:4px;">Household Members (Comma-separated)</label>
                                    <input type="text" name="household_members" value="{{ implode(', ', $dropdownConfig['household_members'] ?? []) }}" class="exp-input">
                                </div>
                                <div>
                                    <label class="exp-label" style="display:block;margin-bottom:4px;">Home Expense Types (Comma-separated)</label>
                                    <input type="text" name="expense_types" value="{{ implode(', ', $dropdownConfig['home_expense_types'] ?? []) }}" class="exp-input">
                                </div>
                            @elseif($category === 'office_expenses')
                                <div>
                                    <label class="exp-label" style="display:block;margin-bottom:4px;">Office Expense Categories (Comma-separated)</label>
                                    <input type="text" name="expense_categories" value="{{ implode(', ', $dropdownConfig['office_categories'] ?? []) }}" class="exp-input">
                                </div>
                            @elseif($category === 'credit_card_payments')
                                <div>
                                    <label class="exp-label" style="display:block;margin-bottom:4px;">Card / Bank List (Comma-separated)</label>
                                    <input type="text" name="card_banks" value="{{ implode(', ', $dropdownConfig['card_banks'] ?? []) }}" class="exp-input">
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="exp-modal-foot">
                        <button type="button" class="exp-btn-outline" @click="settingsOpen = false">Cancel</button>
                        <button type="submit" class="exp-btn-primary">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Settings</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('expenses_module.partials.expense_modal', [
        'category' => $category,
        'meta' => $meta,
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources,
        'nextFormId' => $nextFormId,
        'dropdownConfig' => $dropdownConfig,
    ])

    {{-- Audited Cancellation / Reversal Modal for Paid/Frozen Delete --}}
    <div id="expCancelModalOverlay" class="exp-modal-overlay hidden" style="display:none;" onclick="if (event.target === this) closeExpenseCancelModal()">
        <div class="exp-modal exp-modal-sm exp-theme-{{ $category }}">
            <form id="expCancelForm" method="POST" action="">
                @csrf
                <div class="exp-modal-head" style="background:linear-gradient(135deg,#7F1D1D 0%,#DC2626 100%);">
                    <h3 class="exp-modal-title">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Cancel &amp; Reverse Record (<span id="expCancelVoucher"></span>)</span>
                    </h3>
                    <button type="button" class="exp-modal-close" onclick="closeExpenseCancelModal()">&times;</button>
                </div>
                <div class="exp-modal-body">
                    <p style="margin:0 0 12px;font-size:13px;color:#334155;line-height:1.5;">
                        This payment record is settled/frozen. Deleting it uses the audited cancellation &amp; cash-flow reversal workflow. Please enter a reason:
                    </p>
                    <label class="exp-label" style="display:block;margin-bottom:4px;">Cancellation / Delete Reason <span class="req">*</span></label>
                    <textarea name="cancellation_reason" id="expCancelReason" rows="3" required minlength="3" class="exp-textarea" placeholder="Enter reason for deleting / reversing this entry..."></textarea>
                </div>
                <div class="exp-modal-foot">
                    <button type="button" class="exp-btn-outline" onclick="closeExpenseCancelModal()">Cancel</button>
                    <button type="submit" class="exp-btn-primary" style="background:#DC2626;border-color:#B91C1C;">
                        <i class="fa-solid fa-trash-can"></i>
                        <span>Confirm Delete / Reverse</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openExpenseCancelModal(actionUrl, voucherNo) {
            const ov = document.getElementById('expCancelModalOverlay');
            document.getElementById('expCancelForm').action = actionUrl;
            document.getElementById('expCancelVoucher').textContent = voucherNo || '';
            document.getElementById('expCancelReason').value = '';
            ov.classList.remove('hidden');
            ov.style.display = 'flex';
        }
        function closeExpenseCancelModal() {
            const ov = document.getElementById('expCancelModalOverlay');
            ov.classList.add('hidden');
            ov.style.display = 'none';
        }
    </script>
</x-app-layout>
