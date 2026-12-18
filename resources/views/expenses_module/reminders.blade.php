<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    <div class="dcc-shell">
        <div class="dcc-container">

            @if(session('success'))
                <div class="dcc-alert-success">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            {{-- 1. MASTER HEADER BANNER --}}
            <div class="exp-master-banner">
                <div class="exp-master-banner-bg" aria-hidden="true">
                    <svg class="exp-master-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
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
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="exp-master-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="exp-master-title">Upcoming Payment Reminders</h1>
                        <p class="exp-master-sub">Track due bills, credit card schedules, snoozed items &amp; record payments cleanly.</p>
                    </div>
                </div>

                <div class="exp-master-actions">
                    <a href="{{ route('expenses.module.dashboard') }}" class="exp-master-pill-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Dashboard</span>
                    </a>
                </div>
            </div>

            {{-- 2. THREE LOCKED CURVED-WAVE KPI CARDS --}}
            <div class="exp-stat-grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
                <div class="exp-wave-kpi kpi-blue">
                    <div class="exp-wave-kpi-ico" aria-hidden="true">
                        <i class="fa-solid fa-bell"></i>
                    </div>
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Active Reminders</div>
                        <div class="exp-wave-kpi-val">{{ str_pad((string) $activeCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="exp-wave-kpi-sub">Unpaid scheduled items</div>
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
                    <div class="exp-wave-kpi-body">
                        <div class="exp-wave-kpi-lbl">Overdue Items</div>
                        <div class="exp-wave-kpi-val" style="color:{{ $overdueCount > 0 ? '#DC2626' : '#0B2863' }};">{{ str_pad((string) $overdueCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="exp-wave-kpi-sub">Past due date requiring attention</div>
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
                        <div class="exp-wave-kpi-lbl">Snoozed</div>
                        <div class="exp-wave-kpi-val">{{ str_pad((string) $snoozedCount, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="exp-wave-kpi-sub">Deferred reminders</div>
                    </div>
                    <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                        <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                    </svg>
                </div>
            </div>

            {{-- 3. LOCKED CURVED-TAB REMINDERS TABLE CARD --}}
            <div class="exp-lock-card">
                <div class="exp-lock-strip">
                    <div class="exp-lock-tab-group">
                        <div class="exp-lock-tab">
                            <span class="exp-lock-tab-ico" aria-hidden="true">
                                <i class="fa-regular fa-calendar-check"></i>
                            </span>
                            <span>Payment Reminders Schedule</span>
                        </div>
                        <svg class="exp-lock-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>

                    <div class="exp-lock-strip-right">
                        <form method="GET" action="{{ route('expenses.module.reminders') }}" style="display:flex;align-items:center;gap:8px;">
                            <input type="hidden" name="filter" value="{{ $statusFilter }}">
                            <select name="category" class="exp-select" onchange="this.form.submit()" style="height:34px;min-width:200px;font-size:12.5px;font-weight:600;">
                                <option value="">All Expense Categories</option>
                                @foreach($categories as $k => $catMeta)
                                    <option value="{{ $k }}" {{ $categoryFilter === $k ? 'selected' : '' }}>{{ $catMeta['label'] }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>
                </div>

                <div style="padding:12px 18px;border-bottom:1.5px solid #B6D4F6;background:#F8FBFF;">
                    <div class="exp-status-pills" style="margin-bottom:0;">
                        @foreach(['active' => 'Active', 'overdue' => 'Overdue', 'snoozed' => 'Snoozed', 'paid' => 'Paid', 'dismissed' => 'Dismissed', 'all' => 'All'] as $fKey => $fLbl)
                            <a href="{{ route('expenses.module.reminders', ['filter' => $fKey, 'category' => $categoryFilter]) }}"
                               class="exp-pill-tab {{ $statusFilter === $fKey ? 'is-active' : '' }}">{{ $fLbl }}</a>
                        @endforeach
                    </div>
                </div>

                <div class="exp-lock-table-wrap">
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
                                            <a href="{{ route('expenses.module.show', [$r->module_category, $r->id]) }}" style="font-weight:800;color:#0052B4;text-decoration:none;">{{ $refLabel }}</a>
                                            <div style="font-size:11px;color:#64748B;">{{ $r->voucher_no }}</div>
                                        </td>
                                        <td style="white-space:nowrap;">{{ $r->due_date ? $r->due_date->format('M d, Y') : '-' }}</td>
                                        <td>
                                            @if(!empty($isAdmin))
                                                <strong style="color:#0B2863;font-variant-numeric:tabular-nums;">PKR {{ number_format($r->pending_amount_value > 0 ? $r->pending_amount_value : (float) $r->amount, 2) }}</strong>
                                            @else
                                                <span class="exp-masked-pill" title="Visible to System Administrators only" aria-label="Protected amount">
                                                    <i class="fa-solid fa-lock" style="font-size:10px;"></i>
                                                    <span>&bull;&bull;&bull;&bull;&bull;&bull;</span>
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($overdue)<span class="exp-badge exp-badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                            @elseif($r->status === 'paid')<span class="exp-badge exp-badge-paid"><i class="fa-solid fa-circle-check"></i> Paid</span>
                                            @elseif($r->status === 'cancelled')<span class="exp-badge exp-badge-cancelled"><i class="fa-solid fa-ban"></i> Cancelled</span>
                                            @else<span class="exp-badge exp-badge-pending"><i class="fa-regular fa-clock"></i> Pending</span>@endif
                                        </td>
                                        <td style="white-space:nowrap;">
                                            <div class="exp-actions" style="justify-content:center;">
                                                <button type="button"
                                                        class="exp-circle-act is-print"
                                                        title="Manage Reminder"
                                                        x-data
                                                        @click="$dispatch('open-reminder-modal', { id: {{ $r->id }} })">
                                                    <i class="fa-regular fa-calendar-check"></i>
                                                </button>
                                                <a href="{{ route('expenses.module.show', [$r->module_category, $r->id]) }}" class="exp-circle-act is-view" title="View Details">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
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

                @if($reminders->total() > 0)
                    <div class="exp-pagination-wrap">
                        <x-erp-pagination :paginator="$reminders" label="reminders" />
                    </div>
                @endif
            </div>
        </div>
    </div>

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
