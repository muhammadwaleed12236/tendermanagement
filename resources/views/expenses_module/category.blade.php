<x-app-layout>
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
    @endphp

    <div class="dcc-shell exp-cat-scope exp-theme-{{ $category }}" x-data="{ settingsOpen: false }">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success"><span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error"><span>{{ $errors->first() }}</span></div>
            @endif

            {{-- Category-Themed Top Banner (PDF 2 p.12, 14, 16, 19, 22) --}}
            <div class="exp-ledger-banner exp-theme-{{ $category }}">
                <div class="exp-ledger-banner-left">
                    <div class="exp-ledger-banner-icon">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    </div>
                    <div>
                        <h1 class="exp-ledger-banner-title">
                            <span>{{ $meta['label'] }}</span>
                            <span class="exp-verified-pill">Verified Ledger</span>
                        </h1>
                        <div class="exp-ledger-banner-sub">{{ $meta['description'] }}</div>
                    </div>
                </div>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    @if(!empty($canExport))
                        <a href="{{ $exportUrl }}" class="exp-banner-btn-white">
                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Export</span>
                        </a>
                    @endif
                    <a href="{{ $printListUrl }}" target="_blank" class="exp-banner-btn-ghost">Print View</a>
                    @if(!empty($canCreate))
                        @php
                            $addBtnLabel = match ($category) {
                                'credit_card_payments' => '+ Add Credit Card',
                                'department_daily_expenses' => '+ Add Daily Expense',
                                'home_expenses' => '+ Add Home Expense',
                                'utilities' => '+ Add Utility Bill',
                                'office_expenses' => '+ Add Office Expense',
                                default => '+ Add Entry',
                            };
                        @endphp
                        <button type="button"
                                class="exp-banner-btn-white"
                                x-data
                                @click="$dispatch('open-expense-create', { category: '{{ $category }}' })">
                            {{ $addBtnLabel }}
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.dashboard') }}" class="exp-banner-btn-ghost">&larr; Back to Dashboard</a>
                </div>
            </div>

            {{-- 4 Summary Cards tailored per Category (PDF 2 exact structure) --}}
            <div class="exp-stat-grid">
                <div class="dcc-stat-card themed-accent">
                    <div class="dcc-stat-icon" style="margin-right:12px;background:var(--cat-tint);color:var(--cat-accent);border:1px solid var(--cat-border);">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">
                            {{ $category === 'credit_card_payments' ? 'Total Bill' : ($category === 'utilities' ? 'Total Bill Amount' : 'Category Total') }}
                        </div>
                        <div class="dcc-stat-val">PKR {{ number_format($totals['total'], 0) }}</div>
                        <div class="dcc-stat-sub">{{ $totals['count'] }} {{ $totals['count'] === 1 ? 'record' : 'records' }}</div>
                    </div>
                </div>

                <div class="dcc-stat-card dcc-border-navy" style="border-bottom-color:#16a34a;">
                    <div class="dcc-stat-icon is-paid" style="margin-right:12px;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">{{ $isBillLedger ? 'Total Paid' : 'Paid / Completed' }}</div>
                        <div class="dcc-stat-val" style="color:#087A20;">PKR {{ number_format($totals['paid'], 0) }}</div>
                        <div class="dcc-stat-sub">Settled disbursements</div>
                    </div>
                </div>

                <div class="dcc-stat-card dcc-border-sky" style="border-bottom-color:#d97706;">
                    <div class="dcc-stat-icon is-pending" style="margin-right:12px;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">{{ $isBillLedger ? 'Outstanding / Due' : 'Pending / Upcoming' }}</div>
                        <div class="dcc-stat-val" style="color:#b45309;">PKR {{ number_format($totals['pending'], 0) }}</div>
                        <div class="dcc-stat-sub">Remaining due balance</div>
                    </div>
                </div>

                @if($isBillLedger)
                    <div class="dcc-stat-card themed-accent">
                        <div class="dcc-stat-icon is-paid" style="margin-right:12px;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                        </div>
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label" style="display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <span>Payment Settled</span>
                                <strong style="color:#0e2443;font-size:1rem;">{{ $settledPct }}%</strong>
                            </div>
                            <div style="width:100%;height:7px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin:6px 0;">
                                <div style="width:{{ $settledPct }}%;height:100%;background:#16a34a;"></div>
                            </div>
                            <div class="dcc-stat-sub">
                                {{ $category === 'credit_card_payments' ? 'Total Cards:' : 'Total Bills:' }} <strong>{{ $statusCounts['all'] ?? 0 }}</strong>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="dcc-stat-card themed-accent">
                        <div class="dcc-stat-icon" style="margin-right:12px;background:#dcfce7;color:#087A20;border-color:#bbf7d0;">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/></svg>
                        </div>
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label" style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                <span>Monthly Budget</span>
                                <strong style="color:#0e2443;font-size:1rem;">{{ $budgetUsedPct }}%</strong>
                            </div>
                            <div style="width:100%;height:7px;background:#e2e8f0;border-radius:999px;overflow:hidden;margin:6px 0;">
                                <div style="width:{{ min(100, $budgetUsedPct) }}%;height:100%;background:{{ $budgetUsedPct > 100 ? '#dc2626' : '#16a34a' }};"></div>
                            </div>
                            <div class="dcc-stat-sub" style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
                                <span>Limit: PKR {{ number_format($monthlyBudgetLimit, 0) }}</span>
                                @if(!empty($canEdit))
                                    <button type="button" @click="settingsOpen = true" style="background:none;border:none;color:var(--cat-accent);font-weight:800;font-size:0.7rem;cursor:pointer;padding:0;">Configure</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Search Bar & Status Quick Filter Pills (PDF 2 exact layout) --}}
            <div class="dcc-card">
                <div class="dcc-card-body" style="display:flex;flex-direction:column;gap:14px;">
                    <form method="GET" action="{{ route('expenses.module.category', $category) }}" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                        <div class="exp-search" style="flex:1 1 320px;">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ $searchPlaceholder }}" class="exp-input">
                        </div>

                        <div class="exp-status-pills" style="margin:0;">
                            <a href="{{ route('expenses.module.category', $category) }}"
                               class="exp-pill-tab {{ $currentStatus === '' ? 'is-active' : '' }}">
                                <span>All</span>
                                <span class="exp-pill-count">{{ $statusCounts['all'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'paid'])) }}"
                               class="exp-pill-tab {{ $currentStatus === 'paid' ? 'is-active' : '' }}">
                                <span>{{ $isBillLedger ? 'Paid & Settled' : 'Paid & Frozen' }}</span>
                                <span class="exp-pill-count">{{ $statusCounts['paid'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'pending'])) }}"
                               class="exp-pill-tab {{ $currentStatus === 'pending' ? 'is-active' : '' }}">
                                <span>{{ $isBillLedger ? 'Outstanding' : 'Upcoming' }}</span>
                                <span class="exp-pill-count">{{ $statusCounts['pending'] ?? 0 }}</span>
                            </a>
                        </div>
                    </form>

                    {{-- Folder-style Tabs Bar: Add Entry / View (Matching Reference Ledger Screenshots) --}}
                    <div style="display:flex;align-items:flex-end;justify-content:space-between;flex-wrap:wrap;gap:8px;border-bottom:2px solid var(--cat-accent);padding-top:4px;">
                        <div style="display:flex;align-items:flex-end;gap:6px;">
                            @if(!empty($canCreate))
                                <button type="button"
                                        x-data
                                        @click="$dispatch('open-expense-create', { category: '{{ $category }}' })"
                                        style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border-radius:8px 8px 0 0;background:#ffffff;border:1px solid #cbd5e1;border-bottom:none;color:#334155;font-size:0.82rem;font-weight:700;cursor:pointer;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    <span>Add Entry</span>
                                </button>
                            @endif
                            <span style="display:inline-flex;align-items:center;gap:6px;padding:9px 20px;border-radius:8px 8px 0 0;background:var(--cat-accent);color:#ffffff;font-size:0.82rem;font-weight:800;cursor:default;">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <span>View</span>
                            </span>
                        </div>
                        @if(!empty($canEdit))
                            <button type="button" @click="settingsOpen = true" class="exp-btn-outline exp-btn-sm" style="margin-bottom:6px;">
                                Budget &amp; Lists Settings
                            </button>
                        @endif
                    </div>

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
                                    <option value="">All Banks</option>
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
                            <span class="exp-filter-label">Status</span>
                            <select name="status" class="exp-select" onchange="this.form.submit()">
                                <option value="">All</option>
                                <option value="paid" {{ $currentStatus === 'paid' ? 'selected' : '' }}>Paid</option>
                                <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending / Outstanding</option>
                                <option value="partial" {{ $currentStatus === 'partial' ? 'selected' : '' }}>Partially Paid</option>
                                <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                            </select>
                        </div>

                        <div style="display:flex;align-items:center;gap:8px;">
                            <button type="submit" class="exp-btn-primary">Search</button>
                            <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Category-Specific Ledger Table (PDF 2 exact column specifications) --}}
            <div class="dcc-card">
                <div class="dcc-card-body" style="padding:0;">
                    <div class="exp-table-wrap">
                        <table class="exp-table">
                            <thead>
                                <tr>
                                    <th>Form ID</th>
                                    @if($category === 'credit_card_payments')
                                        <th>Card Bank Name</th>
                                        <th>Payment Date</th>
                                        <th>Due Date</th>
                                        <th class="num">Total Bill</th>
                                        <th class="num">Paid Amount</th>
                                    @elseif($category === 'department_daily_expenses')
                                        <th>Date</th>
                                        <th>Cost Centre</th>
                                        <th>Department Name</th>
                                        <th>Payment Source</th>
                                        <th class="num">Amount</th>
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
                                        <th class="num">Bill Amount</th>
                                        <th class="num">Paid Amount</th>
                                        <th>Payment Date</th>
                                        <th>Payment Source</th>
                                    @elseif($category === 'office_expenses')
                                        <th>Date</th>
                                        <th>Expense Category</th>
                                        <th>Description</th>
                                        <th>Department / Office</th>
                                        <th>Payee / Vendor</th>
                                        <th class="num">Amount</th>
                                    @endif

                                    <th>Status</th>
                                    @if($category === 'home_expenses')
                                        <th class="num">Amount</th>
                                    @endif
                                    <th style="text-align:right;">Voucher / Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $e)
                                    @php
                                        $m = $e->meta ?? [];
                                        $detailUrl = route('expenses.module.show', [$category, $e->id]);
                                        $isOverdue = $e->due_date && $e->due_date->lt(\Carbon\Carbon::today()) && $e->status === 'pending';
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ $detailUrl }}" class="exp-form-id-link" style="white-space:nowrap;">
                                                {{ $e->voucher_no }}
                                            </a>
                                        </td>

                                        @if($category === 'credit_card_payments')
                                            <td>
                                                <strong>{{ $m['card_name'] ?? $e->payee_name ?? '-' }}</strong>
                                                @if(!empty($m['card_last4']))
                                                    <span style="font-size:0.7rem;color:#64748b;font-family:monospace;">(&bull;&bull;&bull;&bull; {{ $m['card_last4'] }})</span>
                                                @endif
                                            </td>
                                            <td style="white-space:nowrap;">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : ($e->expense_date ? $e->expense_date->format('M d, Y') : '-') }}</td>
                                            <td style="white-space:nowrap;">{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            <td class="num" style="color:#087A20;font-weight:800;">PKR {{ number_format($e->paid_amount_value, 0) }}</td>
                                        @elseif($category === 'department_daily_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><span class="exp-badge exp-theme-badge">{{ $e->cost_centre ?: '-' }}</span></td>
                                            <td><strong>{{ $e->department?->name ?? '-' }}</strong></td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            <td style="max-width:220px;">{{ Str::limit($e->description ?: $e->title, 52) }}</td>
                                        @elseif($category === 'home_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><strong>{{ $m['expense_type'] ?? $e->title }}</strong>{{ $e->description ? ' — ' . Str::limit($e->description, 32) : '' }}</td>
                                            <td>{{ $m['household_member'] ?? '-' }}</td>
                                            <td>{{ $m['paid_to_store'] ?? $e->payee_name ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'utilities')
                                            <td><strong>{{ $m['utility_type'] ?? $e->title }}</strong></td>
                                            <td style="font-family:monospace;font-weight:700;">{{ $m['consumer_number'] ?? '-' }}</td>
                                            <td style="white-space:nowrap;">{{ $m['billing_month'] ?? '-' }}</td>
                                            <td style="white-space:nowrap;">{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 0) }}</strong></td>
                                            <td class="num" style="color:#087A20;font-weight:800;">PKR {{ number_format($e->paid_amount_value, 0) }}</td>
                                            <td style="white-space:nowrap;">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-M-Y') : '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                        @elseif($category === 'office_expenses')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                            <td><strong>{{ $m['expense_category'] ?? $e->title }}</strong></td>
                                            <td style="max-width:200px;">{{ Str::limit($e->description ?: $e->title, 48) }}</td>
                                            <td>{{ $e->department?->name ?? ($m['department'] ?? '-') }}</td>
                                            <td>{{ $e->payee_name ?? '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 0) }}</strong></td>
                                        @endif

                                        <td>
                                            @if($e->status === 'paid')
                                                <span class="exp-badge exp-badge-paid">&#10003; Paid{{ $e->is_frozen ? ' & Frozen' : '' }}</span>
                                            @elseif($e->status === 'cancelled')
                                                <span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                            @elseif($isOverdue)
                                                <span class="exp-badge exp-badge-overdue">Overdue</span>
                                            @else
                                                <span class="exp-badge exp-badge-pending">{{ $isBillLedger ? 'Outstanding' : 'Pending' }}</span>
                                            @endif
                                            @if($e->is_overpayment_flagged)
                                                <span class="exp-badge exp-badge-overdue" title="Paid exceeds bill amount — review needed">Overpaid</span>
                                            @endif
                                        </td>

                                        @if($category === 'home_expenses')
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 0) }}</strong></td>
                                        @endif

                                        <td style="text-align:right;white-space:nowrap;">
                                            <div class="exp-actions">
                                                @if($e->receipt_file)
                                                    <a href="{{ route('expenses.module.attachment', [$category, $e->id]) }}" target="_blank" class="exp-btn-outline exp-btn-sm">Voucher</a>
                                                @else
                                                    <a href="{{ route('expenses.module.print', [$category, $e->id]) }}" target="_blank" class="exp-btn-outline exp-btn-sm">Voucher</a>
                                                @endif
                                                <a href="{{ $detailUrl }}" class="exp-view-btn-sm">View</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="exp-empty">
                                            No {{ strtolower($meta['label']) }} entries found matching these criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($expenses->total() > 0)
                    <div style="padding:12px 18px;border-top:1px solid #eef2f7;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;font-size:0.78rem;color:#64748b;">
                        <div>
                            Showing <strong>{{ $expenses->firstItem() }}</strong> to <strong>{{ $expenses->lastItem() }}</strong> of <strong>{{ $expenses->total() }}</strong> entries
                        </div>
                        @if($expenses->hasPages())
                            <div>{{ $expenses->links() }}</div>
                        @endif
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
                        <h3 class="exp-modal-title">{{ $meta['short'] ?? $meta['label'] }} — Settings</h3>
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
                        <button type="submit" class="exp-btn-primary">Save Settings</button>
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
</x-app-layout>
