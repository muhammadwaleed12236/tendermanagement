<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $queryStr = http_build_query(request()->only(['search', 'status', 'payment_source', 'date_from', 'date_to', 'department_id', 'cost_centre', 'utility_type', 'billing_month']));
        $exportUrl = route('expenses.module.export', $category) . ($queryStr ? '?' . $queryStr : '');
        $printListUrl = route('expenses.module.print-list', $category) . ($queryStr ? '?' . $queryStr : '');
        $currentStatus = request('status', '');
    @endphp

    <div class="dcc-shell">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9a1 1 0 012 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <!-- Header -->
            <div class="dcc-header-row">
                <div class="dcc-header-left">
                    <div class="dcc-breadcrumb">
                        <a href="{{ route('dashboard') }}">Main Dashboard</a>
                        <span>&bull;</span>
                        <a href="{{ route('expenses.module.dashboard') }}">Expenses</a>
                        <span>&bull;</span>
                        <span>{{ $meta['label'] }}</span>
                    </div>
                    <h1 class="dcc-title">{{ $meta['label'] }}</h1>
                    <p class="dcc-subtitle">{{ $meta['description'] }}</p>
                </div>
                <div class="dcc-header-actions">
                    <a href="{{ route('expenses.module.dashboard') }}" class="exp-btn-outline">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back to Dashboard</span>
                    </a>
                    <a href="{{ $printListUrl }}" target="_blank" class="exp-btn-outline">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print View</span>
                    </a>
                    <a href="{{ $exportUrl }}" class="exp-btn-navy">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                        <span>Export</span>
                    </a>
                    <button type="button"
                            class="exp-btn-primary"
                            x-data
                            @click="$dispatch('open-expense-create', { category: '{{ $category }}' })">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>+ Add Entry</span>
                    </button>
                </div>
            </div>

            <!-- 4 Category Summary Cards -->
            <div class="exp-stat-grid">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Category Total</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totals['total'], 2) }}</div>
                        <div class="dcc-stat-sub">Filtered period / view total</div>
                    </div>
                    <div class="dcc-stat-icon">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Paid Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totals['paid'], 2) }}</div>
                        <div class="dcc-stat-sub">Settled disbursements</div>
                    </div>
                    <div class="dcc-stat-icon is-paid">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-sky">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Pending Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totals['pending'], 2) }}</div>
                        <div class="dcc-stat-sub">Remaining due balance</div>
                    </div>
                    <div class="dcc-stat-icon is-pending">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-slate">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Entries</div>
                        <div class="dcc-stat-val">{{ number_format($totals['count']) }}</div>
                        <div class="dcc-stat-sub">{{ $totals['count'] === 1 ? 'Matching record' : 'Matching records' }}</div>
                    </div>
                    <div class="dcc-stat-icon is-count">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                </div>
            </div>

            <!-- Search + Status Pills + Filters -->
            <div class="dcc-card">
                <div class="dcc-card-body">
                    <div class="exp-status-pills">
                        <a href="{{ route('expenses.module.category', $category) }}"
                           class="exp-pill-tab {{ $currentStatus === '' ? 'is-active' : '' }}">
                            <span>All</span>
                            <span class="exp-pill-count">{{ $statusCounts['all'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'paid'])) }}"
                           class="exp-pill-tab {{ $currentStatus === 'paid' ? 'is-active' : '' }}">
                            <span>Paid</span>
                            <span class="exp-pill-count">{{ $statusCounts['paid'] ?? 0 }}</span>
                        </a>
                        <a href="{{ route('expenses.module.category', array_merge(['category' => $category], request()->except(['page', 'status']), ['status' => 'pending'])) }}"
                           class="exp-pill-tab {{ $currentStatus === 'pending' ? 'is-active' : '' }}">
                            <span>Pending</span>
                            <span class="exp-pill-count">{{ $statusCounts['pending'] ?? 0 }}</span>
                        </a>
                    </div>

                    <form method="GET" action="{{ route('expenses.module.category', $category) }}" class="exp-filters">
                        @if($currentStatus)
                            <input type="hidden" name="status" value="{{ $currentStatus }}">
                        @endif

                        <div class="exp-filter-group is-search">
                            <span class="exp-filter-label">Search</span>
                            <div class="exp-search">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search Form ID, payee, description..." class="exp-input">
                            </div>
                        </div>

                        <div class="exp-filter-group">
                            <span class="exp-filter-label">From Date</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="exp-input">
                        </div>

                        <div class="exp-filter-group">
                            <span class="exp-filter-label">To Date</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="exp-input">
                        </div>

                        @if($category !== 'credit_card_payments')
                        <div class="exp-filter-group">
                            <span class="exp-filter-label">Payment Source</span>
                            <select name="payment_source" class="exp-select" onchange="this.form.submit()">
                                <option value="">All Sources</option>
                                @foreach($paymentSources as $ps)
                                    <option value="{{ $ps }}" {{ request('payment_source') === $ps ? 'selected' : '' }}>{{ $ps }}</option>
                                @endforeach
                            </select>
                        </div>
                        @endif

                        @if($category === 'department_daily_expenses')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Cost Centre</span>
                                <select name="cost_centre" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All Cost Centres</option>
                                    @foreach($costCentres as $cc)
                                        <option value="{{ $cc->code }}" {{ request('cost_centre') === $cc->code ? 'selected' : '' }}>{{ $cc->code }} — {{ $cc->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Department</span>
                                <select name="department_id" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($category === 'office_expenses')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Department / Office</span>
                                <select name="department_id" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All Departments</option>
                                    @foreach($departments as $d)
                                        <option value="{{ $d->id }}" {{ (string) request('department_id') === (string) $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @elseif($category === 'utilities')
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Utility Type</span>
                                <select name="utility_type" class="exp-select" onchange="this.form.submit()">
                                    <option value="">All Utilities</option>
                                    @foreach($utilityTypes as $ut)
                                        <option value="{{ $ut }}" {{ request('utility_type') === $ut ? 'selected' : '' }}>{{ $ut }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="exp-filter-group">
                                <span class="exp-filter-label">Billing Month</span>
                                <input type="month" name="billing_month" value="{{ request('billing_month') }}" class="exp-input" onchange="this.form.submit()">
                            </div>
                        @endif

                        <div style="display:flex;align-items:center;gap:8px;">
                            <button type="submit" class="exp-btn-primary">Filter</button>
                            <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Records Table -->
            <div class="dcc-card">
                <div class="dcc-card-head">
                    <div class="dcc-card-title-row">
                        <div class="dcc-card-icon">@include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])</div>
                        <div>
                            <h2 class="dcc-card-title">{{ $meta['label'] }} Ledger</h2>
                            <div class="dcc-card-sub">Showing {{ $expenses->count() }} of {{ $expenses->total() }} entries.</div>
                        </div>
                    </div>
                </div>

                <div class="dcc-card-body" style="padding: 0;">
                    <div class="exp-table-wrap">
                        <table class="exp-table">
                            <thead>
                                <tr>
                                    <th>Form ID</th>
                                    @if($category !== 'credit_card_payments')
                                        <th>Date</th>
                                    @endif

                                    @if($category === 'home_expenses')
                                        <th>Expense Type</th>
                                        <th>Paid To / Store</th>
                                        <th>Household Member</th>
                                        <th>Payment Source</th>
                                        <th class="num">Amount (PKR)</th>
                                    @elseif($category === 'office_expenses')
                                        <th>Category</th>
                                        <th>Payee / Vendor</th>
                                        <th>Department</th>
                                        <th>Bill / Invoice #</th>
                                        <th>Payment Source</th>
                                        <th class="num">Amount (PKR)</th>
                                    @elseif($category === 'department_daily_expenses')
                                        <th>Cost Centre</th>
                                        <th>Department</th>
                                        <th>Payee / Staff</th>
                                        <th>Payment Source</th>
                                        <th>Description</th>
                                        <th class="num">Amount (PKR)</th>
                                    @elseif($category === 'credit_card_payments')
                                        <th>Card / Bank</th>
                                        <th>Last 4</th>
                                        <th>Due Date</th>
                                        <th>Payment Date</th>
                                        <th class="num">Total Bill</th>
                                        <th class="num">Paid</th>
                                        <th class="num">Remaining</th>
                                    @elseif($category === 'utilities')
                                        <th>Utility Type</th>
                                        <th>Consumer #</th>
                                        <th>Billing Month</th>
                                        <th>Due Date</th>
                                        <th class="num">Bill Amount</th>
                                        <th class="num">Paid</th>
                                        <th class="num">Remaining</th>
                                    @endif

                                    <th>Voucher</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Actions</th>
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
                                        <td>
                                            <a href="{{ $detailUrl }}" style="color:#1f62d6;font-weight:800;text-decoration:none;white-space:nowrap;">
                                                {{ $e->voucher_no }}
                                            </a>
                                        </td>

                                        @if($category !== 'credit_card_payments')
                                            <td style="white-space:nowrap;">{{ $e->expense_date ? $e->expense_date->format('M d, Y') : '-' }}</td>
                                        @endif

                                        @if($category === 'home_expenses')
                                            <td><strong>{{ $m['expense_type'] ?? $e->title }}</strong></td>
                                            <td>{{ $m['paid_to_store'] ?? $e->payee_name ?? '-' }}</td>
                                            <td>{{ $m['household_member'] ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 2) }}</strong></td>
                                        @elseif($category === 'office_expenses')
                                            <td><strong>{{ $m['expense_category'] ?? $e->title }}</strong></td>
                                            <td>{{ $e->payee_name ?? '-' }}</td>
                                            <td>{{ $e->department?->name ?? ($m['department'] ?? '-') }}</td>
                                            <td>{{ $m['bill_invoice_number'] ?? '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 2) }}</strong></td>
                                        @elseif($category === 'department_daily_expenses')
                                            <td><span class="exp-badge exp-badge-blue">{{ $e->cost_centre ?? '-' }}</span></td>
                                            <td><strong>{{ $e->department?->name ?? '-' }}</strong></td>
                                            <td>{{ $e->payee_name ?: '-' }}</td>
                                            <td>{{ $e->payment_source ?: '-' }}</td>
                                            <td style="max-width:220px;">{{ \Illuminate\Support\Str::limit($e->description, 60) ?: '-' }}</td>
                                            <td class="num"><strong>PKR {{ number_format($e->amount, 2) }}</strong></td>
                                        @elseif($category === 'credit_card_payments')
                                            <td><strong>{{ $m['card_name'] ?? $e->payee_name ?? '-' }}</strong></td>
                                            <td style="white-space:nowrap;">&bull;&bull;&bull;&bull; {{ $m['card_last4'] ?? '----' }}</td>
                                            <td style="white-space:nowrap;">{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td style="white-space:nowrap;">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : ($e->status === 'paid' && $e->expense_date ? $e->expense_date->format('M d, Y') : '-') }}</td>
                                            <td class="num">PKR {{ number_format($e->amount, 2) }}</td>
                                            <td class="num" style="color:#047857;font-weight:700;">PKR {{ number_format($e->paid_amount_value, 2) }}</td>
                                            <td class="num" style="color:#0e2443;font-weight:800;">PKR {{ number_format($e->pending_amount_value, 2) }}</td>
                                        @elseif($category === 'utilities')
                                            <td><strong>{{ $m['utility_type'] ?? $e->title }}</strong></td>
                                            <td>{{ $m['consumer_number'] ?? '-' }}</td>
                                            <td>{{ $m['billing_month'] ?? '-' }}</td>
                                            <td style="white-space:nowrap;">{{ $e->due_date ? $e->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num">PKR {{ number_format($e->amount, 2) }}</td>
                                            <td class="num" style="color:#047857;font-weight:700;">PKR {{ number_format($e->paid_amount_value, 2) }}</td>
                                            <td class="num" style="color:#0e2443;font-weight:800;">PKR {{ number_format($e->pending_amount_value, 2) }}</td>
                                        @endif

                                        <td>
                                            @if($e->receipt_file)
                                                <a href="{{ route('expenses.module.attachment', [$category, $e->id]) }}" target="_blank" class="exp-badge exp-badge-blue" title="View uploaded receipt">
                                                    <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    Receipt
                                                </a>
                                            @else
                                                <a href="{{ route('expenses.module.print', [$category, $e->id]) }}" target="_blank" class="exp-badge exp-badge-navy" title="Print voucher">Voucher</a>
                                            @endif
                                        </td>

                                        <td>
                                            @if($e->status === 'paid')
                                                <span class="exp-badge exp-badge-paid">Paid</span>
                                            @elseif($e->status === 'cancelled')
                                                <span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                            @elseif($isOverdue)
                                                <span class="exp-badge exp-badge-overdue">Overdue</span>
                                            @elseif($isPartial)
                                                <span class="exp-badge exp-badge-partial">Partial</span>
                                            @else
                                                <span class="exp-badge exp-badge-pending">Pending</span>
                                            @endif
                                        </td>

                                        <td style="text-align:right;">
                                            <div class="exp-actions">
                                                <a href="{{ $detailUrl }}" class="exp-icon-btn" title="View Details">
                                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                </a>
                                                <button type="button"
                                                        class="exp-icon-btn"
                                                        title="Edit"
                                                        x-data
                                                        @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $e->id }} })">
                                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                </button>
                                                <form action="{{ route('expenses.module.destroy', [$category, $e->id]) }}" method="POST" onsubmit="return confirm('Delete expense {{ $e->voucher_no }} permanently?');" style="margin:0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="exp-icon-btn is-danger" title="Delete">
                                                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="12" class="exp-empty">No entries found for {{ $meta['label'] }}. Click <strong>+ Add Entry</strong> to create one.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($expenses->hasPages())
                <div class="exp-pagination">{{ $expenses->links() }}</div>
            @endif

        </div>
    </div>

    @include('expenses_module.partials.expense_modal', [
        'category' => $category,
        'meta' => $meta,
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources,
        'nextFormId' => $nextFormId,
    ])
</x-app-layout>
