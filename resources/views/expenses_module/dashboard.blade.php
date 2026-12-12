<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $categories = $categories ?? [];
        $radius = 56;
        $circ = 2 * pi() * $radius;
        $donutArcs = [];
        $offset = 0.0;
        if ($breakdownTotal > 0) {
            foreach ($breakdown as $key => $b) {
                if ($b['total'] <= 0) continue;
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
        $periodLabel = match ($period) {
            'last_month' => 'Last Month',
            'custom' => 'Custom Range',
            'today' => 'Today',
            'this_week' => 'This Week',
            'this_quarter' => 'This Quarter',
            'this_year' => 'This Year',
            'all' => 'All Time',
            default => 'This Month',
        };
    @endphp

    <div class="dcc-shell">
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

            {{-- Top Header matching PDF 1 Page 2 --}}
            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => 'Operational Expenses',
                'hubSubtitle' => 'Manage and track all types of operational expenses',
                'activeReminderCount' => $activeReminderCount,
                'triggerQueue' => $triggerQueue,
            ])

            {{-- 5 Category Launcher Cards in Horizontal Carousel (Centered Large Circle Icon Layout) --}}
            <div class="exp-carousel-shell">
                <button type="button"
                        class="exp-carousel-arrow is-left"
                        aria-label="Scroll left"
                        onclick="document.getElementById('exp-cat-carousel').scrollBy({ left: -260, behavior: 'smooth' })">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <div class="exp-carousel-track" id="exp-cat-carousel">
                    @foreach($categories as $key => $meta)
                        @php
                            $cardTitle = $key === 'utilities' ? 'Utilities (SSGC, Water etc.)' : ($meta['label'] ?? $meta['short']);
                        @endphp
                        <div class="exp-module-card exp-launcher-card exp-theme-{{ $key }}">
                            <div class="exp-launcher-icon-circle">
                                @include('expenses_module.partials.icon', ['name' => $meta['icon'], 'variant' => 'solid'])
                            </div>
                            <h3 class="exp-launcher-title">{{ $cardTitle }}</h3>
                            <p class="exp-launcher-desc">{{ $meta['description'] }}</p>
                            <div class="exp-launcher-actions">
                                <a href="{{ route('expenses.module.category', $key) }}" class="exp-btn-view">
                                    View
                                </a>
                                <button type="button"
                                        class="exp-btn-add"
                                        x-data
                                        @click="$dispatch('open-expense-create', { category: '{{ $key }}' })"
                                        title="Quick Add {{ $meta['label'] }}"
                                        aria-label="Quick Add {{ $meta['label'] }}">+</button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button"
                        class="exp-carousel-arrow is-right"
                        aria-label="Scroll right"
                        onclick="document.getElementById('exp-cat-carousel').scrollBy({ left: 260, behavior: 'smooth' })">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>

            {{-- Middle Grid: Upcoming Payment Reminders + Expenses Summary Donut (PDF 1 Page 2) --}}
            <div class="exp-grid-2">

                {{-- Upcoming Payment Reminders (Backend Role-Based Masking) --}}
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <h2 class="dcc-card-title">Upcoming Payment Reminders</h2>
                        </div>
                        <span class="exp-badge {{ $isAdmin ? 'exp-badge-paid' : 'exp-badge-navy' }}" style="gap:5px;">
                            <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            <span>{{ $isAdmin ? 'Admin Access Verified' : 'Access Only Admin' }}</span>
                        </span>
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
                                    @forelse($reminderRows as $row)
                                        <tr>
                                            <td>
                                                <span style="display:inline-flex;align-items:center;gap:6px;font-weight:700;color:#0e2443;">
                                                    <span style="width:9px;height:9px;border-radius:999px;background:{{ $row['color'] }};flex-shrink:0;"></span>
                                                    <span>{{ $row['type_label'] }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-weight:700;color:#0e2443;">{{ $row['reference_label'] }}</div>
                                                <div style="font-size:0.7rem;color:#64748b;">{{ $row['voucher_no'] }}</div>
                                            </td>
                                            <td style="white-space:nowrap;">{{ $row['due_date_formatted'] }}</td>
                                            <td>
                                                @if(!$row['amount_masked'])
                                                    <strong style="color:#0e2443;font-variant-numeric:tabular-nums;">{{ $row['amount_display'] }}</strong>
                                                @else
                                                    <span class="exp-masked-pill" title="Visible to System Administrators only" aria-label="Masked amount">
                                                        <svg width="11" height="11" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                                        <span>&bull;&bull;&bull;&bull;&bull;&bull;</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="exp-badge {{ $row['is_overdue'] ? 'exp-badge-overdue' : 'exp-badge-pending' }}">
                                                    {{ $row['status_label'] }}
                                                </span>
                                            </td>
                                            <td style="text-align:right;white-space:nowrap;">
                                                <button type="button"
                                                        class="exp-icon-btn"
                                                        title="Open Reminder Popup"
                                                        x-data
                                                        @click="$dispatch('open-reminder-modal', { id: {{ $row['id'] }} })">
                                                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" class="exp-empty">No upcoming payment reminders. Scheduled items with due dates appear here automatically.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div style="padding:12px 18px;border-top:1px solid #eef2f7;text-align:center;background:#f8fafd;">
                        <a href="{{ route('expenses.module.reminders') }}" class="exp-btn-outline exp-btn-sm">
                            View All Reminders
                        </a>
                    </div>
                </div>

                {{-- Expenses Summary Donut Chart (This Month / Last Month / Custom Range) --}}
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div>
                            <h2 class="dcc-card-title">Operational Expenses Summary</h2>
                            <div class="dcc-card-sub">Monthly distribution across all 5 categories</div>
                        </div>
                        <form method="GET" action="{{ route('expenses.module.dashboard') }}" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                            <select name="period"
                                    onchange="if(this.value !== 'custom'){ this.form.submit(); } else { document.getElementById('custom-period-fields').style.display='inline-flex'; }"
                                    class="exp-select"
                                    style="height:34px;min-width:130px;font-size:0.78rem;">
                                <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>This Month</option>
                                <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Last Month</option>
                                <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Range</option>
                                <option value="this_quarter" {{ $period === 'this_quarter' ? 'selected' : '' }}>This Quarter</option>
                                <option value="this_year" {{ $period === 'this_year' ? 'selected' : '' }}>This Year</option>
                                <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                            </select>
                            <span id="custom-period-fields" style="display:{{ $period === 'custom' ? 'inline-flex' : 'none' }};gap:4px;align-items:center;">
                                <input type="date" name="from" value="{{ request('from') }}" class="exp-input" style="height:32px;font-size:0.74rem;padding:2px 6px;">
                                <input type="date" name="to" value="{{ request('to') }}" class="exp-input" style="height:32px;font-size:0.74rem;padding:2px 6px;">
                                <button type="submit" class="exp-btn-primary exp-btn-sm">Go</button>
                            </span>
                        </form>
                    </div>
                    <div class="dcc-card-body">
                        <div class="exp-donut-wrap">
                            <div class="exp-donut-svg-box">
                                <svg viewBox="0 0 144 144" width="180" height="180" style="transform: rotate(-90deg);">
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
                                    <span class="lbl">Total Expenses</span>
                                    <span class="val">PKR {{ number_format($breakdownTotal, 0) }}</span>
                                </div>
                            </div>

                            <div class="exp-legend">
                                @foreach($breakdown as $b)
                                    <div class="exp-legend-row" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:6px 0;border-bottom:1px solid #f1f5f9;">
                                        <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                                            <span style="width:10px;height:10px;border-radius:3px;background:{{ $b['color'] }};flex-shrink:0;"></span>
                                            <div>
                                                <div style="font-size:0.8rem;font-weight:700;color:#0e2443;">{{ $b['label'] }}</div>
                                                <div style="font-size:0.7rem;color:#64748b;">{{ $b['percent'] }}%</div>
                                            </div>
                                        </div>
                                        <strong style="font-size:0.82rem;color:#0e2443;font-variant-numeric:tabular-nums;">PKR {{ number_format($b['total'], 0) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bottom 4 KPI Cards (PDF 1 Page 2 / 1st Dashboard.jfif Exact Strip) --}}
            <div class="exp-stat-grid">
                <div class="dcc-stat-card" style="border-bottom: 3px solid #6d28d9;">
                    <div class="dcc-stat-icon" style="margin-right:12px;background:#6d28d9;color:#ffffff;border-color:#5b21b6;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Expenses ({{ $periodLabel }})</div>
                        <div class="dcc-stat-val">PKR {{ number_format($totalExpenses, 0) }}</div>
                        <div class="dcc-stat-sub">All Categories</div>
                    </div>
                </div>

                <div class="dcc-stat-card" style="border-bottom: 3px solid #10b981;">
                    <div class="dcc-stat-icon" style="margin-right:12px;background:#10b981;color:#ffffff;border-color:#059669;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Paid Amount ({{ $periodLabel }})</div>
                        <div class="dcc-stat-val">PKR {{ number_format($paidAmount, 0) }}</div>
                        <div class="dcc-stat-sub">{{ $paidPct }}% of Total</div>
                    </div>
                </div>

                <div class="dcc-stat-card" style="border-bottom: 3px solid #f59e0b;">
                    <div class="dcc-stat-icon" style="margin-right:12px;background:#f59e0b;color:#ffffff;border-color:#d97706;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Pending Amount</div>
                        <div class="dcc-stat-val">PKR {{ number_format($pendingAmount, 0) }}</div>
                        <div class="dcc-stat-sub">{{ $pendingPct }}% of Total</div>
                    </div>
                </div>

                <div class="dcc-stat-card" style="border-bottom: 3px solid #3b82f6;">
                    <div class="dcc-stat-icon" style="margin-right:12px;background:#3b82f6;color:#ffffff;border-color:#2563eb;">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Total Transactions</div>
                        <div class="dcc-stat-val">{{ number_format($totalTransactions) }}</div>
                        <div class="dcc-stat-sub">{{ $periodLabel }}</div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    @include('expenses_module.partials.expense_modal', [
        'categories' => $categories,
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources,
        'nextFormIds' => $nextFormIds,
        'dropdownConfig' => $dropdownConfig,
    ])

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])

    @if(!empty($triggerQueue))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    window.dispatchEvent(new CustomEvent('open-reminder-queue', {
                        detail: { queue: @js($triggerQueue), index: 0 }
                    }));
                }, 280);
            });
        </script>
    @endif
</x-app-layout>
