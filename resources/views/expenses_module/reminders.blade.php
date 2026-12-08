<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    <div class="dcc-shell">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success">
                    <svg width="18" height="18" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <span>{{ session('success') }}</span>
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
                        <span>Upcoming Payment Reminders</span>
                    </div>
                    <h1 class="dcc-title">Upcoming Payment Reminders</h1>
                    <p class="dcc-subtitle">Track due bills, credit card schedules, snoozed items &amp; record payments cleanly.</p>
                </div>
                <div class="dcc-header-actions">
                    <a href="{{ route('expenses.module.dashboard') }}" class="exp-btn-outline">&larr; Back to Dashboard</a>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="exp-stat-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Active Reminders</div>
                        <div class="dcc-stat-val">{{ $activeCount }}</div>
                        <div class="dcc-stat-sub">Unpaid scheduled items</div>
                    </div>
                    <div class="dcc-stat-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Overdue Items</div>
                        <div class="dcc-stat-val" style="color:{{ $overdueCount > 0 ? '#be123c' : '#0e2443' }};">{{ $overdueCount }}</div>
                        <div class="dcc-stat-sub">Past due date requiring attention</div>
                    </div>
                    <div class="dcc-stat-icon is-pending">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-slate">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Snoozed</div>
                        <div class="dcc-stat-val">{{ $snoozedCount }}</div>
                        <div class="dcc-stat-sub">Deferred reminders</div>
                    </div>
                    <div class="dcc-stat-icon is-count">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Filters & Table -->
            <div class="dcc-card">
                <div class="dcc-card-body" style="padding-bottom:12px;">
                    <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;">
                        <div class="exp-status-pills" style="margin-bottom:0;">
                            @foreach(['active' => 'Active', 'overdue' => 'Overdue', 'snoozed' => 'Snoozed', 'paid' => 'Paid', 'dismissed' => 'Dismissed', 'all' => 'All'] as $fKey => $fLbl)
                                <a href="{{ route('expenses.module.reminders', ['filter' => $fKey, 'category' => $categoryFilter]) }}"
                                   class="exp-pill-tab {{ $statusFilter === $fKey ? 'is-active' : '' }}">{{ $fLbl }}</a>
                            @endforeach
                        </div>
                        <form method="GET" action="{{ route('expenses.module.reminders') }}" style="display:flex;align-items:center;gap:8px;">
                            <input type="hidden" name="filter" value="{{ $statusFilter }}">
                            <select name="category" class="exp-select" onchange="this.form.submit()" style="min-width:190px;">
                                <option value="">All Expense Categories</option>
                                @foreach($categories as $k => $catMeta)
                                    <option value="{{ $k }}" {{ $categoryFilter === $k ? 'selected' : '' }}>{{ $catMeta['label'] }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>

                <div class="dcc-card-body" style="padding:0;">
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
                                        $typeLabel = $categories[$r->module_category]['label'] ?? ucfirst(str_replace('_', ' ', $r->module_category));
                                        $m = $r->meta ?? [];
                                        $refLabel = $r->payee_name ?: $r->title;
                                        if ($r->module_category === 'credit_card_payments') {
                                            $refLabel = ($m['card_name'] ?? $r->payee_name ?? 'Card') . (!empty($m['card_last4']) ? ' (•••• ' . $m['card_last4'] . ')' : '');
                                        } elseif ($r->module_category === 'utilities') {
                                            $refLabel = ($m['utility_type'] ?? $r->title) . (!empty($m['consumer_number']) ? ' — #' . $m['consumer_number'] : '');
                                        }
                                    @endphp
                                    <tr>
                                        <td><span class="exp-badge exp-badge-navy">{{ $typeLabel }}</span></td>
                                        <td>
                                            <a href="{{ route('expenses.module.show', [$r->module_category, $r->id]) }}" style="font-weight:800;color:#1f62d6;text-decoration:none;">{{ $refLabel }}</a>
                                            <div style="font-size:0.72rem;color:#64748b;">{{ $r->voucher_no }}</div>
                                        </td>
                                        <td style="white-space:nowrap;">{{ $r->due_date ? $r->due_date->format('M d, Y') : '-' }}</td>
                                        <td>
                                            @if(!empty($isAdmin))
                                                <strong style="color:#0e2443;font-variant-numeric:tabular-nums;">PKR {{ number_format($r->pending_amount_value > 0 ? $r->pending_amount_value : (float) $r->amount, 2) }}</strong>
                                            @else
                                                <span class="exp-masked-pill" title="Visible to System Administrators only" aria-label="Protected amount">
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                    <span>&bull;&bull;&bull;&bull;&bull;&bull;</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($overdue)<span class="exp-badge exp-badge-overdue">Overdue</span>
                                            @elseif($r->status === 'paid')<span class="exp-badge exp-badge-paid">Paid</span>
                                            @elseif($r->status === 'cancelled')<span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                            @else<span class="exp-badge exp-badge-pending">Pending</span>@endif
                                        </td>
                                        <td style="text-align:right;white-space:nowrap;">
                                            <div class="exp-actions">
                                                <button type="button"
                                                        class="exp-btn-primary exp-btn-sm"
                                                        x-data
                                                        @click="$dispatch('open-reminder-modal', { id: {{ $r->id }} })">
                                                    Manage
                                                </button>
                                                <a href="{{ route('expenses.module.show', [$r->module_category, $r->id]) }}" class="exp-btn-outline exp-btn-sm">Details</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="exp-empty">No reminders matching the current filter.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            @if($reminders->hasPages())
                <div class="exp-pagination">{{ $reminders->links() }}</div>
            @endif
        </div>
    </div>

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
