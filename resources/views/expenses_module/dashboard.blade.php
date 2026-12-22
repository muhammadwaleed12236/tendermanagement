<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}?v={{ filemtime(public_path('css/expenses-module.css')) }}">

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
                <div class="dcc-alert-success"><span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $errors->first() }}</span></div>
            @endif

            {{-- 1. MASTER HEADER BANNER (Clean Operational Expenses Overview Banner) --}}
            @include('expenses_module.partials.hub_nav', [
                'hubTitle' => 'Operational Expenses',
                'hubSubtitle' => 'Manage And Track All Types Of Operational Expenses',
                'hubIcon' => 'fa-solid fa-wallet',
                'showDeptTools' => false,
            ])

            {{-- 2. FIVE CATEGORY LAUNCHER CARDS (Single Horizontal Row, No Side Arrows) --}}
            <div class="exp-carousel-shell">
                <div class="exp-carousel-track" id="exp-cat-carousel">
                    @foreach($categories as $key => $meta)
                        @php
                            $cardTitle = $key === 'utilities' ? 'Utilities (SSGC, Water etc.)' : ($meta['label'] ?? $meta['short']);
                        @endphp
                        <div class="exp-module-card exp-launcher-card exp-theme-{{ $key }}">
                            <div class="exp-launcher-top-wave" aria-hidden="true">
                                <svg viewBox="0 0 320 76" preserveAspectRatio="none">
                                    <path d="M0,0 H320 V44 C250,68 180,22 95,48 C48,62 18,52 0,44 Z" fill="var(--cat-wave-1)" fill-opacity="0.72"/>
                                    <path d="M0,0 H320 V26 C245,52 165,12 85,36 C38,50 14,38 0,28 Z" fill="var(--cat-wave-2)" fill-opacity="0.58"/>
                                </svg>
                            </div>
                            <div class="exp-launcher-icon-circle">
                                @include('expenses_module.partials.icon', ['name' => $meta['icon'], 'variant' => 'solid'])
                            </div>
                            <div class="exp-launcher-body">
                                <h3 class="exp-launcher-title">{{ $cardTitle }}</h3>
                                <p class="exp-launcher-desc">{{ $meta['description'] }}</p>
                                <div class="exp-launcher-actions">
                                    <a href="{{ $key === 'department_daily_expenses' ? route('expenses.module.cash-flow', ['scope' => 'department']) : route('expenses.module.category', $key) }}" class="exp-btn-view">
                                        View
                                    </a>
                                    <button type="button"
                                            class="exp-btn-add"
                                            x-data
                                            @click="$dispatch('open-expense-create', { category: '{{ $key }}' })"
                                            title="Quick Add {{ $meta['label'] }}"
                                            aria-label="Quick Add {{ $meta['label'] }}">
                                        <i class="fa-solid fa-plus" style="font-size:15px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 3. MIDDLE GRID: UPCOMING PAYMENT REMINDERS + OPERATIONAL EXPENSES SUMMARY (Locked Curved-Tab Cards) --}}
            <div class="exp-grid-2">

                {{-- Upcoming Payment Reminders --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-regular fa-calendar-check"></i>
                                </span>
                                <span>Upcoming Payment Reminders</span>
                            </div>
                            <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="exp-lock-strip-right">
                            <span class="exp-badge {{ $isAdmin ? 'exp-badge-paid' : 'exp-badge-navy' }}" style="gap:5px;padding:4px 10px;font-size:11.5px;">
                                <i class="fa-solid {{ $isAdmin ? 'fa-shield-halved' : 'fa-lock' }}"></i>
                                <span>{{ $isAdmin ? 'Admin Access Verified' : 'Access Only Admin' }}</span>
                            </span>
                        </div>
                    </div>

                    <div class="exp-lock-table-wrap" style="flex:1 1 auto;">
                        <div class="exp-lock-table-outer">
                            <table class="exp-lock-table">
                                <thead>
                                    <tr>
                                        <th>Type</th>
                                        <th>Reference / Account</th>
                                        <th>Due Date</th>
                                        <th>Amount</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reminderRows as $row)
                                        <tr>
                                            <td>
                                                <span style="display:inline-flex;align-items:center;justify-content:center;gap:7px;font-weight:700;color:#0B2863;">
                                                    <span style="width:10px;height:10px;border-radius:999px;background:{{ $row['color'] }};flex-shrink:0;"></span>
                                                    <span>{{ $row['type_label'] }}</span>
                                                </span>
                                            </td>
                                            <td>
                                                <div style="font-weight:700;color:#0B2863;">{{ $row['reference_label'] }}</div>
                                                <div style="font-size:11px;color:#64748B;">{{ $row['voucher_no'] }}</div>
                                            </td>
                                            <td style="white-space:nowrap;font-weight:600;">{{ $row['due_date_formatted'] }}</td>
                                            <td>
                                                @if(!$row['amount_masked'])
                                                    <strong style="color:#0B2863;font-variant-numeric:tabular-nums;">{{ $row['amount_display'] }}</strong>
                                                @else
                                                    <span class="exp-masked-pill" title="Visible to System Administrators only" aria-label="Masked amount">
                                                        <i class="fa-solid fa-lock" style="font-size:10px;"></i>
                                                        <span>&bull;&bull;&bull;&bull;&bull;&bull;</span>
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="exp-badge {{ $row['is_overdue'] ? 'exp-badge-overdue' : 'exp-badge-pending' }}">
                                                    <i class="fa-regular fa-clock"></i>
                                                    {{ $row['status_label'] }}
                                                </span>
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <button type="button"
                                                        class="exp-circle-act is-print"
                                                        title="Open Reminder Popup"
                                                        x-data
                                                        @click="$dispatch('open-reminder-modal', { id: {{ $row['id'] }} })">
                                                    <i class="fa-regular fa-calendar"></i>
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

                    <div style="padding:12px 18px;border-top:1px solid #E2E8F0;text-align:center;background:#F5F8FE;">
                        <a href="{{ route('expenses.module.reminders') }}" class="exp-btn-outline" style="height:34px;font-size:12.5px;border-color:#9DC0EC;color:#0052B4;">
                            <i class="fa-solid fa-list-check"></i>
                            <span>View All Reminders</span>
                        </a>
                    </div>
                </div>

                {{-- Operational Expenses Summary (Donut Chart) --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab" style="min-width:220px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-chart-pie"></i>
                                </span>
                                <span>Expenses Summary</span>
                            </div>
                            <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>

                        <div class="exp-lock-strip-right">
                            <form method="GET" action="{{ route('expenses.module.dashboard') }}" style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                <select name="period"
                                        onchange="if(this.value !== 'custom'){ this.form.submit(); } else { document.getElementById('custom-period-fields').style.display='inline-flex'; }"
                                        class="exp-select"
                                        style="height:34px;min-width:136px;font-size:12.5px;font-weight:600;">
                                    <option value="this_month" {{ $period === 'this_month' ? 'selected' : '' }}>This Month</option>
                                    <option value="last_month" {{ $period === 'last_month' ? 'selected' : '' }}>Last Month</option>
                                    <option value="custom" {{ $period === 'custom' ? 'selected' : '' }}>Custom Range</option>
                                    <option value="this_quarter" {{ $period === 'this_quarter' ? 'selected' : '' }}>This Quarter</option>
                                    <option value="this_year" {{ $period === 'this_year' ? 'selected' : '' }}>This Year</option>
                                    <option value="all" {{ $period === 'all' ? 'selected' : '' }}>All Time</option>
                                </select>
                                <span id="custom-period-fields" style="display:{{ $period === 'custom' ? 'inline-flex' : 'none' }};gap:4px;align-items:center;">
                                    <input type="date" name="from" value="{{ request('from') }}" class="exp-input" style="height:32px;font-size:12px;padding:2px 6px;">
                                    <input type="date" name="to" value="{{ request('to') }}" class="exp-input" style="height:32px;font-size:12px;padding:2px 6px;">
                                    <button type="submit" class="exp-btn-primary exp-btn-sm">Go</button>
                                </span>
                            </form>
                        </div>
                    </div>

                    <div style="padding:18px 20px;flex:1 1 auto;display:flex;align-items:center;">
                        <div class="exp-donut-wrap" style="width:100%;">
                            <div class="exp-donut-svg-box">
                                <svg viewBox="0 0 144 144" width="175" height="175" style="transform: rotate(-90deg);">
                                    <circle cx="72" cy="72" r="{{ $radius }}" fill="none" stroke="#E2E8F0" stroke-width="20"></circle>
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
                                    <span class="val" style="color:#0B2863;">PKR {{ number_format($breakdownTotal, 0) }}</span>
                                </div>
                            </div>

                            <div class="exp-legend">
                                @foreach($breakdown as $b)
                                    <div class="exp-legend-row" style="display:flex;align-items:center;justify-content:space-between;gap:10px;padding:7px 10px;">
                                        <div style="display:flex;align-items:center;gap:8px;min-width:0;">
                                            <span style="width:10px;height:10px;border-radius:50%;background:{{ $b['color'] }};flex-shrink:0;"></span>
                                            <div>
                                                <div style="font-size:12.5px;font-weight:700;color:#0B2863;">{{ $b['label'] }}</div>
                                                <div style="font-size:11px;font-weight:600;color:#64748B;">{{ $b['percent'] }}%</div>
                                            </div>
                                        </div>
                                        <strong style="font-size:12.5px;color:#0B2863;font-variant-numeric:tabular-nums;">PKR {{ number_format($b['total'], 0) }}</strong>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 4. BOTTOM 5 LOCKED CURVED-WAVE KPI CARDS (Including Overdue Payment Box) --}}
            <div class="exp-stat-grid exp-stat-grid-5">
                <div class="exp-wave-kpi kpi-purple">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Total Expenses ({{ $periodLabel }})</div>
                        <div class="exp-wave-kpi-val">PKR {{ number_format($totalExpenses, 0) }}</div>
                        <div class="exp-wave-kpi-sub">All Categories</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-green">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-arrow-trend-up"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Paid Amount ({{ $periodLabel }})</div>
                        <div class="exp-wave-kpi-val" style="color:#15803D;">PKR {{ number_format($paidAmount, 0) }}</div>
                        <div class="exp-wave-kpi-sub">{{ $paidPct }}% of Total</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-amber">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-regular fa-clock"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Pending Amount</div>
                        <div class="exp-wave-kpi-val" style="color:#B45309;">PKR {{ number_format($pendingAmount, 0) }}</div>
                        <div class="exp-wave-kpi-sub">{{ $pendingPct }}% of Total</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-maroon">
                    <div class="exp-wave-kpi-ico" style="background:#DC2626;" aria-hidden="true">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    @php
                        $ovAmt = (float) ($overdueAmount ?? 0);
                        $ovCnt = (int) ($overdueCount ?? 0);
                        $exAmt = (float) ($overpaidAmount ?? 0);
                        $exCnt = (int) ($overpaidCount ?? 0);
                        $showExcessAsNeg = ($ovAmt <= 0 && $exAmt > 0);
                    @endphp
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">{{ $showExcessAsNeg ? 'Overdue / Excess Bal' : 'Overdue Payment' }}</div>
                        <div class="exp-wave-kpi-val" style="color:#DC2626;">
                            @if($showExcessAsNeg)
                                PKR -{{ number_format($exAmt, 0) }}
                            @else
                                PKR {{ number_format($ovAmt, 0) }}
                            @endif
                        </div>
                        <div class="exp-wave-kpi-sub">
                            @if($showExcessAsNeg)
                                {{ str_pad((string) $exCnt, 2, '0', STR_PAD_LEFT) }} overpaid {{ $exCnt === 1 ? 'record' : 'records' }}
                            @else
                                {{ str_pad((string) $ovCnt, 2, '0', STR_PAD_LEFT) }} overdue {{ $ovCnt === 1 ? 'record' : 'records' }}
                                @if($exCnt > 0)
                                    &bull; PKR -{{ number_format($exAmt, 0) }} excess
                                @endif
                            @endif
                        </div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>

                <div class="exp-wave-kpi kpi-blue">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-file-invoice"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Total Transactions</div>
                        <div class="exp-wave-kpi-val">{{ str_pad((string) $totalTransactions, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="exp-wave-kpi-sub">{{ $periodLabel }}</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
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
