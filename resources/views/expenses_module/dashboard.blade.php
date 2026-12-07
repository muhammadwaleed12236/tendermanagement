<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $categories = $categories ?? [];
        // Build clean SVG Donut arcs (radius 56, circumference = 2 * pi * 56 = 351.858)
        $radius = 56;
        $circ = 2 * pi() * $radius;
        $donutArcs = [];
        $offset = 0.0;
        if ($breakdownTotal > 0) {
            foreach ($breakdown as $key => $b) {
                if ($b['total'] <= 0) {
                    continue;
                }
                $len = ($b['total'] / $breakdownTotal) * $circ;
                $donutArcs[] = [
                    'color' => $b['color'],
                    'dasharray' => number_format($len, 2, '.', '') . ' ' . number_format($circ, 2, '.', ''),
                    'dashoffset' => number_format(-$offset, 2, '.', ''),
                    'label' => $b['label'],
                ];
                $offset += $len;
            }
        }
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
                <div class="dcc-alert-error">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9a1 1 0 012 0v4a1 1 0 11-2 0V9zm1-5a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                    <span>{{ session('error') }}</span>
                </div>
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
                        <span>Budget &amp; Finance</span>
                        <span>&bull;</span>
                        <span>Expenses</span>
                    </div>
                    <h1 class="dcc-title">Expenses Management</h1>
                    <p class="dcc-subtitle">Manage home, office, departmental daily disbursements, credit card statements &amp; utilities.</p>
                </div>
                <div class="dcc-header-actions">
                    <a href="{{ route('expenses.module.reminders') }}" class="exp-btn-outline">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        <span>Payment Reminders</span>
                        @if($reminders->count() > 0)
                            <span class="exp-badge exp-badge-blue" style="padding:1px 7px;">{{ $reminders->count() }}</span>
                        @endif
                    </a>
                    <button type="button"
                            class="exp-btn-primary"
                            x-data
                            @click="$dispatch('open-expense-create', { category: 'home_expenses' })">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Quick Add Expense</span>
                    </button>
                </div>
            </div>

            <!-- 5 Category Cards -->
            <div class="exp-module-cards">
                @foreach($categories as $key => $meta)
                    @php $stat = $categoryStats[$key] ?? ['count' => 0, 'total' => 0]; @endphp
                    <div class="exp-module-card exp-theme-{{ $key }}">
                        <div class="exp-module-card-head">
                            <div class="exp-module-card-icon">
                                @include('expenses_module.partials.icon', ['name' => $meta['icon']])
                            </div>
                            <span class="exp-module-card-count">{{ $stat['count'] }} {{ $stat['count'] === 1 ? 'entry' : 'entries' }}</span>
                        </div>
                        <h3 class="exp-module-card-title">{{ $meta['label'] }}</h3>
                        <p class="exp-module-card-desc">{{ $meta['description'] }}</p>
                        <div class="exp-module-card-meta">
                            <span class="exp-module-card-meta-lbl">Total</span>
                            <span class="exp-module-card-total">PKR {{ number_format($stat['total'], 2) }}</span>
                        </div>
                        <div class="exp-module-card-actions">
                            <a href="{{ route('expenses.module.category', $key) }}" class="exp-btn-view">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View
                            </a>
                            <button type="button"
                                    class="exp-btn-add"
                                    x-data
                                    @click="$dispatch('open-expense-create', { category: '{{ $key }}' })"
                                    title="Add {{ $meta['label'] }}"
                                    aria-label="Add {{ $meta['label'] }}">+</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Middle Grid: Upcoming Payment Reminders + Expenses Summary & Donut -->
            <div class="exp-grid-2">

                <!-- Upcoming Payment Reminders (Strictly Masked Amounts) -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Upcoming Payment Reminders</h2>
                                <div class="dcc-card-sub">Protected schedule &mdash; open action to inspect or settle dues.</div>
                            </div>
                        </div>
                        <a href="{{ route('expenses.module.reminders') }}" class="exp-btn-outline exp-btn-sm">View All Reminders</a>
                    </div>
                    <div class="dcc-card-body" style="padding: 0; flex: 1 1 auto;">
                        <div class="exp-table-wrap">
                            <table class="exp-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Reference / Account</th>
                                        <th>Due Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th style="text-align:right;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reminders as $r)
                                        @php
                                            $overdue = $r->due_date && $r->due_date->lt(\Carbon\Carbon::today()) && $r->status !== 'paid';
                                            $typeLabel = $categories[$r->module_category]['short'] ?? ucfirst(str_replace('_', ' ', $r->module_category));
                                            $m = $r->meta ?? [];
                                            $refLabel = $r->payee_name ?: $r->title;
                                            if ($r->module_category === 'credit_card_payments') {
                                                $refLabel = ($m['card_name'] ?? $r->payee_name ?? 'Card') . (!empty($m['card_last4']) ? ' (•••• ' . $m['card_last4'] . ')' : '');
                                            } elseif ($r->module_category === 'utilities') {
                                                $refLabel = ($m['utility_type'] ?? $r->title) . (!empty($m['consumer_number']) ? ' #' . $m['consumer_number'] : '');
                                            }
                                        @endphp
                                        <tr>
                                            <td><span class="exp-badge exp-badge-navy">{{ $typeLabel }}</span></td>
                                            <td>
                                                <div style="font-weight:700;color:#0e2443;">{{ $refLabel }}</div>
                                                <div style="font-size:0.72rem;color:#64748b;">{{ $r->voucher_no }}</div>
                                            </td>
                                            <td style="white-space:nowrap;">{{ $r->due_date ? $r->due_date->format('M d, Y') : '-' }}</td>
                                            <td>
                                                <span class="exp-masked-pill" aria-label="Protected amount">
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                    <span>&bull;&bull;&bull;&bull;&bull;&bull;</span>
                                                </span>
                                            </td>
                                            <td>
                                                @if($overdue)
                                                    <span class="exp-badge exp-badge-overdue">Overdue</span>
                                                @else
                                                    <span class="exp-badge exp-badge-pending">{{ ucfirst($r->status) }}</span>
                                                @endif
                                            </td>
                                            <td style="text-align:right;white-space:nowrap;">
                                                <button type="button"
                                                        class="exp-btn-primary exp-btn-sm"
                                                        x-data
                                                        @click="$dispatch('open-reminder-modal', { id: {{ $r->id }} })">
                                                    Manage
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="exp-empty">No upcoming payment reminders for pending bills.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Expenses Summary & Interactive Donut -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Expenses Summary</h2>
                                <div class="dcc-card-sub">Category share &amp; filtered period spend.</div>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('expenses.module.dashboard') }}">
                            <select name="period" onchange="this.form.submit()" class="exp-select" style="height:34px;min-width:130px;font-size:0.78rem;">
                                <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ $period === 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="this_quarter" {{ $period === 'this_quarter' ? 'selected' : '' }}>This Quarter</option>
                                <option value="this_year" {{ $period === 'this_year' ? 'selected' : '' }}>This Year</option>
                                <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                            </select>
                        </form>
                    </div>
                    <div class="dcc-card-body">
                        <div style="display:flex;flex-wrap:wrap;align-items:baseline;justify-content:space-between;gap:10px;padding-bottom:14px;margin-bottom:16px;border-bottom:1px solid #eef2f7;">
                            <div>
                                <div class="exp-kv-label">Period Total</div>
                                <div style="font-size:1.45rem;font-weight:800;color:#0e2443;">PKR {{ number_format($summaryTotal, 2) }}</div>
                            </div>
                            <div style="text-align:right;font-size:0.76rem;color:#475569;font-weight:600;">
                                <div>Paid: <strong style="color:#047857;">PKR {{ number_format($summaryPaid, 2) }}</strong></div>
                                <div>Pending: <strong style="color:#b45309;">PKR {{ number_format($summaryPending, 2) }}</strong> &bull; {{ $summaryCount }} txns</div>
                            </div>
                        </div>

                        <div class="exp-donut-wrap">
                            <div class="exp-donut-svg-box">
                                <svg viewBox="0 0 144 144" width="170" height="170" style="transform: rotate(-90deg);">
                                    <circle cx="72" cy="72" r="{{ $radius }}" fill="none" stroke="#e2e8f0" stroke-width="20"></circle>
                                    @foreach($donutArcs as $arc)
                                        <circle cx="72" cy="72" r="{{ $radius }}"
                                                fill="none"
                                                stroke="{{ $arc['color'] }}"
                                                stroke-width="20"
                                                stroke-dasharray="{{ $arc['dasharray'] }}"
                                                stroke-dashoffset="{{ $arc['dashoffset'] }}"></circle>
                                    @endforeach
                                </svg>
                                <div class="exp-donut-center">
                                    <span class="lbl">Period</span>
                                    <span class="val">PKR {{ number_format($breakdownTotal, 0) }}</span>
                                </div>
                            </div>

                            <div class="exp-legend">
                                @foreach($breakdown as $key => $b)
                                    <div class="exp-legend-row">
                                        <span class="exp-legend-dot" style="background: {{ $b['color'] }};"></span>
                                        <span class="exp-legend-label" title="{{ $b['full_label'] }}">{{ $b['label'] }}</span>
                                        <span class="exp-legend-pct">{{ number_format($b['percent'], 1) }}%</span>
                                        <span class="exp-legend-val">PKR {{ number_format($b['total'], 0) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom 4 Summary Cards -->
            <div class="exp-stat-grid">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Expenses</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totalExpenses, 2) }}</div>
                        <div class="dcc-stat-sub">All recorded module spend</div>
                    </div>
                    <div class="dcc-stat-icon">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Paid Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($paidAmount, 2) }}</div>
                        <div class="dcc-stat-sub">Settled disbursements</div>
                    </div>
                    <div class="dcc-stat-icon is-paid">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-sky">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Pending Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($pendingAmount, 2) }}</div>
                        <div class="dcc-stat-sub">Outstanding bills &amp; dues</div>
                    </div>
                    <div class="dcc-stat-icon is-pending">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-slate">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Transactions</div>
                        <div class="dcc-stat-val">{{ number_format($totalTransactions) }}</div>
                        <div class="dcc-stat-sub">Entries across 5 categories</div>
                    </div>
                    <div class="dcc-stat-icon is-count">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- Modals directly accessible from Dashboard cards & Reminders table --}}
    @include('expenses_module.partials.expense_modal', [
        'categories' => $categories,
        'nextFormIds' => $nextFormIds,
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources,
    ])

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
