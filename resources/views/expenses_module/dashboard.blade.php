<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $categories = $categories ?? [];
        $donutColors = ['#1f62d6', '#0e2443', '#3b82f6', '#64748b', '#93c5fd'];
        // Build conic-gradient for donut
        $segments = [];
        $running = 0.0;
        if ($breakdownTotal > 0) {
            $i = 0;
            foreach ($breakdown as $key => $b) {
                $pct = ($b['total'] / $breakdownTotal) * 100;
                $start = $running;
                $running += $pct;
                $segments[] = $donutColors[$i % count($donutColors)] . ' ' . round($start, 2) . '% ' . round($running, 2) . '%';
                $i++;
            }
        }
        $donutGradient = $breakdownTotal > 0 ? 'conic-gradient(' . implode(', ', $segments) . ')' : 'conic-gradient(#e2e8f0 0 100%)';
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
                    <h1 class="dcc-title">Expenses</h1>
                    <p class="dcc-subtitle">Track home, office, departmental, credit card &amp; utility expenses in one place.</p>
                </div>
            </div>

            <!-- Five category cards -->
            <div class="exp-module-cards">
                @foreach($categories as $key => $meta)
                    @php $stat = $categoryStats[$key] ?? ['count' => 0, 'total' => 0]; @endphp
                    <div class="exp-module-card">
                        <div class="exp-module-card-head">
                            <div class="exp-module-card-icon">
                                @include('expenses_module.partials.icon', ['name' => $meta['icon']])
                            </div>
                            <div class="exp-module-card-count">{{ $stat['count'] }} record{{ $stat['count'] === 1 ? '' : 's' }}</div>
                        </div>
                        <h3 class="exp-module-card-title">{{ $meta['label'] }}</h3>
                        <p class="exp-module-card-desc">{{ $meta['description'] }}</p>
                        <div class="exp-module-card-total">PKR {{ number_format($stat['total'], 2) }}</div>
                        <div class="exp-module-card-actions">
                            <a href="{{ route('expenses.module.category', $key) }}" class="exp-btn-view">
                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                View
                            </a>
                            <a href="{{ route('expenses.module.category', $key) }}?open_create=1" class="exp-btn-add" title="Add {{ $meta['label'] }}" aria-label="Add {{ $meta['label'] }}">+</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="exp-grid-2">
                <!-- Upcoming Payment Reminders -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Upcoming Payment Reminders</h2>
                                <div class="dcc-card-sub">Unpaid items with due dates.</div>
                            </div>
                        </div>
                        <a href="{{ route('expenses.module.reminders') }}" class="dcc-btn-reset">View All Reminders</a>
                    </div>
                    <div class="dcc-card-body" style="padding: 0;">
                        <div class="exp-table-wrap">
                            <table class="exp-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Reference / Account</th>
                                        <th>Due Date</th>
                                        <th class="num">Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reminders as $r)
                                        @php
                                            $overdue = $r->due_date && $r->due_date->isPast() && $r->status !== 'paid';
                                            $typeLabel = $categories[$r->module_category]['label'] ?? ucfirst(str_replace('_', ' ', $r->module_category));
                                        @endphp
                                        <tr>
                                            <td>{{ $typeLabel }}</td>
                                            <td>{{ $r->voucher_no }}@if($r->payee_name) &middot; {{ $r->payee_name }}@endif</td>
                                            <td>{{ $r->due_date ? $r->due_date->format('M d, Y') : '-' }}</td>
                                            <td class="num">PKR {{ number_format($r->amount, 2) }}</td>
                                            <td>
                                                @if($overdue)<span class="exp-badge exp-badge-overdue">Overdue</span>
                                                @else<span class="exp-badge exp-badge-pending">{{ ucfirst($r->status) }}</span>@endif
                                            </td>
                                            <td><a href="{{ route('expenses.module.category', $r->module_category) }}" class="exp-btn-outline" style="height:28px;padding:0 10px;font-size:0.72rem;">Open</a></td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="exp-empty">No upcoming payment reminders.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Expenses Summary -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14m-2 4h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Expenses Summary</h2>
                                <div class="dcc-card-sub">Category-wise breakdown.</div>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('expenses.module.dashboard') }}">
                            <select name="period" onchange="this.form.submit()" class="dcc-select">
                                <option value="today" {{ $period === 'today' ? 'selected' : '' }}>Today</option>
                                <option value="this_week" {{ $period === 'this_week' ? 'selected' : '' }}>This Week</option>
                                <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="this_year" {{ $period === 'this_year' ? 'selected' : '' }}>This Year</option>
                                <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                            </select>
                        </form>
                    </div>
                    <div class="dcc-card-body">
                        <div style="margin-bottom: 14px;">
                            <div class="dcc-summary-label">TOTAL EXPENSES</div>
                            <div style="font-size: 1.45rem; font-weight: 800; color: #0e2443;">PKR {{ number_format($summaryTotal, 2) }}</div>
                            <div class="dcc-card-sub">Paid PKR {{ number_format($summaryPaid, 2) }} &middot; Pending PKR {{ number_format($summaryPending, 2) }} &middot; {{ $summaryCount }} transactions</div>
                        </div>
                        <div class="exp-donut-wrap">
                            <div class="exp-donut" style="background: {{ $donutGradient }};">
                                <div class="exp-donut-center">
                                    <span class="val">PKR {{ number_format($breakdownTotal, 0) }}</span>
                                    <span class="lbl">Total</span>
                                </div>
                            </div>
                            <div class="exp-legend">
                                @php $i = 0; @endphp
                                @forelse($breakdown as $key => $b)
                                    <div class="exp-legend-row">
                                        <span class="exp-legend-dot" style="background: {{ $donutColors[$i % count($donutColors)] }};"></span>
                                        <span class="exp-legend-label">{{ $b['label'] }}</span>
                                        <span class="exp-legend-val">PKR {{ number_format($b['total'], 0) }}</span>
                                    </div>
                                    @php $i++; @endphp
                                @empty
                                    <div class="dcc-card-sub">No data for this period.</div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom summary cards -->
            <div class="exp-stat-grid">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Expenses</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totalExpenses, 2) }}</div>
                        <div class="dcc-stat-sub">All recorded expenses</div>
                    </div>
                    <div class="dcc-stat-icon">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Paid Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($paidAmount, 2) }}</div>
                        <div class="dcc-stat-sub">Settled expenses</div>
                    </div>
                    <div class="dcc-stat-icon is-paid">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-purple">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Pending Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($pendingAmount, 2) }}</div>
                        <div class="dcc-stat-sub">Outstanding balance</div>
                    </div>
                    <div class="dcc-stat-icon is-pending">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-violet">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Transactions</div>
                        <div class="dcc-stat-val">{{ number_format($totalTransactions) }}</div>
                        <div class="dcc-stat-sub">Recorded entries</div>
                    </div>
                    <div class="dcc-stat-icon is-count">
                        <svg width="21" height="21" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
