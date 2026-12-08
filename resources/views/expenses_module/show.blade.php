<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $m = $expense->meta ?? [];
        $isPartial = $expense->status === 'pending' && $expense->paid_amount_value > 0 && $expense->paid_amount_value < (float) $expense->amount;
        $isOverdue = $expense->due_date && $expense->due_date->lt(\Carbon\Carbon::today()) && $expense->status === 'pending';
        $isOverpaid = (bool) $expense->is_overpayment_flagged || $expense->overpayment_amount > 0;
        $canMutate = ($canEdit ?? false) && !$expense->is_frozen && $expense->status !== 'cancelled';

        // Category-tailored 3rd & 4th top KPI cards (PDF 2 p.11,13,18,21,24)
        $card2Title = 'Expense Date';
        $card2Value = $expense->expense_date ? $expense->expense_date->format('M d, Y') : '-';
        $card2Sub   = $expense->due_date ? 'Due: ' . $expense->due_date->format('M d, Y') : 'Recorded entry date';

        $card3Title = 'Category / Type';
        $card3Value = $meta['short'] ?? $meta['label'];
        $card3Sub   = $expense->title;

        $card4Title = 'Payee / Vendor';
        $card4Value = $expense->payee_name ?: '-';
        $card4Sub   = 'Total: PKR ' . number_format($expense->amount, 2);

        if ($category === 'home_expenses') {
            $card3Title = 'Household Member';
            $card3Value = $m['household_member'] ?? 'Family / Shared';
            $card3Sub   = 'Type: ' . ($m['expense_type'] ?? $expense->title);
            $card4Title = 'Paid To / Store';
            $card4Value = $m['paid_to_store'] ?? $expense->payee_name ?? '-';
        } elseif ($category === 'department_daily_expenses') {
            $card3Title = 'Department';
            $card3Value = $expense->department?->name ?? '-';
            $card3Sub   = 'Cost Centre: ' . ($expense->cost_centre ?: 'N/A');
            $card4Title = 'Payee / Staff';
            $card4Value = $expense->payee_name ?: 'Department Petty Cash';
        } elseif ($category === 'credit_card_payments') {
            $card2Title = 'Payment Date';
            $card2Value = !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : ($expense->expense_date ? $expense->expense_date->format('M d, Y') : '-');
            $card2Sub   = $expense->due_date ? 'Due: ' . $expense->due_date->format('M d, Y') : 'Statement Billing';
            $card3Title = 'Card / Bank';
            $card3Value = $m['card_name'] ?? $expense->payee_name ?? '-';
            $card3Sub   = !empty($m['card_last4']) ? 'Ending •••• ' . $m['card_last4'] : 'Credit Card';
            $card4Title = 'Settlement';
            $card4Value = $expense->settled_percentage . '% Settled';
            $card4Sub   = 'Outstanding: PKR ' . number_format($expense->pending_amount_value, 2);
        } elseif ($category === 'utilities') {
            $card2Title = 'Due Date';
            $card2Value = $expense->due_date ? $expense->due_date->format('M d, Y') : ($expense->expense_date ? $expense->expense_date->format('M d, Y') : '-');
            $card2Sub   = !empty($m['billing_month']) ? 'Billing: ' . $m['billing_month'] : 'Utility Cycle';
            $card3Title = 'Utility Provider';
            $card3Value = $m['utility_type'] ?? $expense->title ?? '-';
            $card3Sub   = !empty($m['consumer_number']) ? 'Consumer #: ' . $m['consumer_number'] : 'Utility Bill';
            $card4Title = 'Remaining Due';
            $card4Value = 'PKR ' . number_format($expense->pending_amount_value, 2);
            $card4Sub   = 'Bill Total: PKR ' . number_format($expense->amount, 2);
        } elseif ($category === 'office_expenses') {
            $card3Title = 'Expense Category';
            $card3Value = $m['expense_category'] ?? $expense->title;
            $card3Sub   = 'Dept: ' . ($expense->department?->name ?? ($m['department'] ?? 'Main Office'));
            $card4Title = 'Payee / Vendor';
            $card4Value = $expense->payee_name ?? '-';
        }

        $cashFlows = $expense->cashFlows()->latest('id')->get();
    @endphp

    <div class="dcc-shell exp-cat-scope exp-theme-{{ $category }}" x-data="{ cancelModalOpen: false }">
        <div class="dcc-container">

            @include('expenses_module.partials.hub_nav')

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
                <div class="dcc-alert-error"><span>{{ $errors->first() }}</span></div>
            @endif

            {{-- Category-Themed Top Banner (PDF 2 Payment Details Header) --}}
            <div class="exp-ledger-banner" style="background:linear-gradient(135deg, var(--cat-dark) 0%, var(--cat-accent) 100%);">
                <div>
                    <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:6px;">
                        <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-sm" style="background:rgba(255,255,255,0.16);color:#ffffff;border:1px solid rgba(255,255,255,0.3);text-decoration:none;">
                            &larr; Back to List
                        </a>
                        <span style="font-size:0.74rem;font-weight:700;opacity:0.86;">{{ $meta['label'] }} &bull; Payment Details</span>
                        @if($expense->is_frozen)
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;background:#dcfce7;color:#166534;font-size:0.72rem;font-weight:800;">
                                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                FROZEN
                            </span>
                        @endif
                        @if($isOverpaid)
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:3px 10px;border-radius:999px;background:#fef3c7;color:#92400e;font-size:0.72rem;font-weight:800;">
                                &#9888; Overpayment Flagged (+PKR {{ number_format($expense->overpayment_amount, 2) }})
                            </span>
                        @endif
                    </div>
                    <h1 style="margin:0;font-size:1.35rem;font-weight:800;color:#ffffff;">{{ $expense->voucher_no }} &mdash; {{ $expense->title }}</h1>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    @if($canFreeze ?? false)
                        <form action="{{ route('expenses.module.freeze', [$category, $expense->id]) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="exp-btn-sm" style="background:rgba(255,255,255,0.18);color:#ffffff;border:1px solid rgba(255,255,255,0.34);font-weight:800;cursor:pointer;">
                                {{ $expense->is_frozen ? 'Unfreeze Record' : 'Freeze Record' }}
                            </button>
                        </form>
                    @endif
                    @if($canMutate)
                        <button type="button"
                                class="exp-btn-sm"
                                style="background:#ffffff;color:var(--cat-accent);border:none;font-weight:800;cursor:pointer;"
                                @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                            Edit Record
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-sm" style="background:#0e2443;color:#ffffff;border:1px solid rgba(255,255,255,0.22);text-decoration:none;font-weight:800;">
                        Print Voucher
                    </a>
                </div>
            </div>

            {{-- Top Summary Cards (5 cards for Utilities per reference, 4 cards for others) --}}
            @if($category === 'utilities')
                <div class="exp-detail-top-grid" style="grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));">
                    <div class="dcc-stat-card themed-accent">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Form ID</div>
                            <div class="dcc-stat-val" style="font-size:1.08rem;color:var(--cat-text);">{{ $expense->voucher_no }}</div>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-navy">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Utility Type</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $m['utility_type'] ?? $expense->title ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-sky">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Consumer / Account #.</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $m['consumer_number'] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-slate">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Billing Month</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $m['billing_month'] ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-slate">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Due Date</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;color:#8E002D;">{{ $expense->due_date ? $expense->due_date->format('d-m-Y') : '-' }}</div>
                        </div>
                    </div>
                </div>
            @else
                <div class="exp-detail-top-grid">
                    <div class="dcc-stat-card themed-accent">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">Form ID</div>
                            <div class="dcc-stat-val" style="font-size:1.12rem;color:var(--cat-text);">{{ $expense->voucher_no }}</div>
                            <div class="dcc-stat-sub">Unique reference number</div>
                        </div>
                        <div class="dcc-stat-icon">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-navy">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">{{ $card2Title }}</div>
                            <div class="dcc-stat-val" style="font-size:1.12rem;">{{ $card2Value }}</div>
                            <div class="dcc-stat-sub">{{ $card2Sub }}</div>
                        </div>
                        <div class="dcc-stat-icon is-navy">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-sky">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">{{ $card3Title }}</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $card3Value }}</div>
                            <div class="dcc-stat-sub">{{ $card3Sub }}</div>
                        </div>
                        <div class="dcc-stat-icon">
                            @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                        </div>
                    </div>
                    <div class="dcc-stat-card dcc-border-slate">
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label">{{ $card4Title }}</div>
                            <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $card4Value }}</div>
                            <div class="dcc-stat-sub">{{ $card4Sub }}</div>
                        </div>
                        <div class="dcc-stat-icon is-count">
                            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Middle 2x2 Cards --}}
            <div class="exp-detail-grid">

                {{-- Card 1: Payment Information --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Payment Information</h2>
                                <div class="dcc-card-sub">Financial totals, source &amp; settlement balance.</div>
                            </div>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        <div class="exp-kv-list">
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Source</div>
                                <div class="exp-kv-val">{{ $expense->payment_source ?: '-' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Status</div>
                                <div class="exp-kv-val">
                                    @if($expense->status === 'paid')
                                        <span class="exp-badge exp-badge-paid">Paid</span>
                                    @elseif($expense->status === 'cancelled')
                                        <span class="exp-badge exp-badge-cancelled">Cancelled</span>
                                    @elseif($isOverdue)
                                        <span class="exp-badge exp-badge-overdue">Overdue</span>
                                    @elseif($isPartial)
                                        <span class="exp-badge exp-badge-partial">Partially Paid</span>
                                    @else
                                        <span class="exp-badge exp-badge-pending">Pending</span>
                                    @endif
                                    @if($expense->is_frozen)
                                        <span class="exp-badge exp-badge-paid" style="margin-left:6px;">Frozen</span>
                                    @endif
                                </div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Date</div>
                                <div class="exp-kv-val">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('M d, Y') : ($expense->status === 'paid' && $expense->expense_date ? $expense->expense_date->format('M d, Y') : '-') }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Reference</div>
                                <div class="exp-kv-val">{{ $m['payment_reference'] ?? $expense->cheque_no ?? '-' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">{{ in_array($category, ['credit_card_payments', 'utilities'], true) ? 'Total Bill Amount' : 'Total Amount' }}</div>
                                <div class="exp-kv-val is-money">PKR {{ number_format($expense->amount, 2) }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Paid Amount</div>
                                <div class="exp-kv-val is-money" style="color:#047857;">PKR {{ number_format($expense->paid_amount_value, 2) }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Remaining Balance</div>
                                <div class="exp-kv-val is-money" style="color:{{ $expense->pending_amount_value > 0 ? '#be123c' : '#0e2443' }};">PKR {{ number_format($expense->pending_amount_value, 2) }}</div>
                            </div>
                            @if($expense->due_date)
                                <div class="exp-kv-item">
                                    <div class="exp-kv-label">Due Date</div>
                                    <div class="exp-kv-val">{{ $expense->due_date->format('M d, Y') }}</div>
                                </div>
                            @endif
                            @if($category === 'credit_card_payments' && isset($m['minimum_due']) && $m['minimum_due'] !== '')
                                <div class="exp-kv-item">
                                    <div class="exp-kv-label">Minimum Due</div>
                                    <div class="exp-kv-val is-money">PKR {{ number_format((float) $m['minimum_due'], 2) }}</div>
                                </div>
                            @endif
                        </div>

                        @if($isOverpaid)
                            <div style="margin-top:12px;padding:10px 12px;border-radius:9px;background:#fef3c7;border:1px solid #f59e0b;color:#92400e;font-size:0.78rem;font-weight:700;">
                                &#9888; Overpayment Flagged: Paid amount exceeds Total Bill by <strong>PKR {{ number_format($expense->overpayment_amount, 2) }}</strong>. Please reconcile with payee/bank statement.
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 2: Description & Details --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h10"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Description &amp; Details</h2>
                                <div class="dcc-card-sub">Category attributes, narrative &amp; remarks.</div>
                            </div>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        <div class="exp-kv-list" style="margin-bottom:16px;">
                            @if($category === 'home_expenses')
                                <div class="exp-kv-item"><div class="exp-kv-label">Expense Type</div><div class="exp-kv-val">{{ $m['expense_type'] ?? $expense->title }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Household Member</div><div class="exp-kv-val">{{ $m['household_member'] ?? '-' }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Frequency</div><div class="exp-kv-val">{{ $m['frequency'] ?? 'One-time' }}</div></div>
                            @elseif($category === 'office_expenses')
                                <div class="exp-kv-item"><div class="exp-kv-label">Department / Office</div><div class="exp-kv-val">{{ $expense->department?->name ?? ($m['department'] ?? '-') }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Bill / Invoice #</div><div class="exp-kv-val">{{ $m['bill_invoice_number'] ?? '-' }}</div></div>
                            @elseif($category === 'department_daily_expenses')
                                <div class="exp-kv-item"><div class="exp-kv-label">Cost Centre</div><div class="exp-kv-val">{{ $expense->cost_centre ?: '-' }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Department</div><div class="exp-kv-val">{{ $expense->department?->name ?? '-' }}</div></div>
                                @if($expense->payee_name)
                                    <div class="exp-kv-item"><div class="exp-kv-label">Payee / Staff</div><div class="exp-kv-val">{{ $expense->payee_name }}</div></div>
                                @endif
                            @elseif($category === 'credit_card_payments')
                                <div class="exp-kv-item"><div class="exp-kv-label">Card / Bank</div><div class="exp-kv-val">{{ $m['card_name'] ?? $expense->payee_name ?? '-' }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Card Last 4</div><div class="exp-kv-val">&bull;&bull;&bull;&bull; {{ $m['card_last4'] ?? '----' }}</div></div>
                            @elseif($category === 'utilities')
                                <div class="exp-kv-item"><div class="exp-kv-label">Utility Type</div><div class="exp-kv-val">{{ $m['utility_type'] ?? $expense->title }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Consumer / Account #</div><div class="exp-kv-val">{{ $m['consumer_number'] ?? '-' }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Billing Month</div><div class="exp-kv-val">{{ $m['billing_month'] ?? '-' }}</div></div>
                            @endif
                        </div>

                        <div style="border-top:1px solid #eef2f7;padding-top:14px;display:flex;flex-direction:column;gap:12px;">
                            <div>
                                <div class="exp-kv-label">Expense Description</div>
                                <div style="font-size:0.88rem;color:#334155;line-height:1.55;">{{ $expense->description ?: 'No description provided.' }}</div>
                            </div>
                            <div>
                                <div class="exp-kv-label">Remarks</div>
                                <div style="font-size:0.86rem;color:#475569;line-height:1.5;">{{ $m['remarks'] ?? 'No additional remarks.' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Voucher / Attachment --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Voucher / Attachment</h2>
                                <div class="dcc-card-sub">Supporting receipt scan or printable voucher.</div>
                            </div>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        @if(($canAttachments ?? false) && $attachmentInfo && $attachmentInfo['exists'])
                            <div class="exp-attachment-box">
                                <div class="exp-attachment-thumb">
                                    @if($attachmentInfo['is_image'])
                                        <img src="{{ $attachmentInfo['view_url'] }}" alt="Receipt Preview">
                                    @else
                                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:0.9rem;font-weight:800;color:#0e2443;overflow-wrap:anywhere;">{{ $attachmentInfo['file_name'] }}</div>
                                    <div style="font-size:0.78rem;color:#64748b;margin-top:3px;">
                                        Type: <strong>{{ $attachmentInfo['extension'] }}</strong> &bull; Size: <strong>{{ $attachmentInfo['size_label'] }}</strong>
                                    </div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                                        <a href="{{ $attachmentInfo['view_url'] }}" target="_blank" class="exp-btn-primary exp-btn-sm">View File</a>
                                        <a href="{{ $attachmentInfo['download_url'] }}" class="exp-btn-outline exp-btn-sm">Download</a>
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-navy exp-btn-sm">Print Voucher</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="exp-attachment-box" style="justify-content:space-between;">
                                <div>
                                    <div style="font-size:0.88rem;font-weight:700;color:#0e2443;">
                                        {{ $attachmentInfo && $attachmentInfo['exists'] ? 'Attachment restricted by permissions' : 'No receipt attachment uploaded' }}
                                    </div>
                                    <div style="font-size:0.76rem;color:#64748b;margin-top:2px;">You can print the official Expense Voucher{{ $canMutate ? ' or upload a receipt via Edit.' : '.' }}</div>
                                </div>
                                <div style="display:flex;gap:8px;">
                                    @if($canMutate)
                                        <button type="button"
                                                class="exp-btn-outline exp-btn-sm"
                                                @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">Upload Receipt</button>
                                    @endif
                                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-navy exp-btn-sm">Print Voucher</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 4: Record Status & Freeze / Audit Trail --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Record Status &amp; Audit Trail</h2>
                                <div class="dcc-card-sub">Completion lock, cash flow postings &amp; history.</div>
                            </div>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        @if($expense->is_frozen)
                            <div style="display:flex;align-items:center;gap:12px;padding:12px 14px;border-radius:10px;background:#ecfdf5;border:1px solid #6ee7b7;margin-bottom:14px;">
                                <div style="width:36px;height:36px;border-radius:9px;background:#10b981;color:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                </div>
                                <div style="flex:1;">
                                    <div style="font-size:0.9rem;font-weight:800;color:#065f46;">Payment Completed &mdash; Record Frozen</div>
                                    <div style="font-size:0.75rem;color:#047857;margin-top:2px;">
                                        This record is marked as Paid and Frozen. Editing &amp; deletion are locked
                                        @if($expense->frozen_at) &bull; Frozen {{ $expense->frozen_at->format('M d, Y h:i A') }} @endif
                                        @if($expense->frozenByUser) by {{ $expense->frozenByUser->name }} @endif.
                                    </div>
                                </div>
                            </div>
                        @elseif($expense->status === 'cancelled')
                            <div style="padding:12px 14px;border-radius:10px;background:#fff1f2;border:1px solid #fecdd3;margin-bottom:14px;">
                                <div style="font-size:0.9rem;font-weight:800;color:#9f1239;">Record Cancelled &amp; Audited</div>
                                <div style="font-size:0.76rem;color:#be123c;margin-top:3px;">Reason: {{ $expense->cancellation_reason ?: 'Cancelled with reversal entry' }}</div>
                            </div>
                        @else
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;background:#f8fafd;border:1px solid #d5e0ec;margin-bottom:14px;">
                                <div>
                                    <div style="font-size:0.95rem;font-weight:800;color:#0e2443;">
                                        @if($expense->status === 'paid') Payment Completed
                                        @elseif($isOverdue) Payment Overdue
                                        @elseif($isPartial) Partially Settled ({{ $expense->settled_percentage }}%)
                                        @else Payment Pending @endif
                                    </div>
                                    <div style="font-size:0.78rem;color:#64748b;margin-top:2px;">
                                        @if($expense->pending_amount_value > 0)
                                            Remaining balance of PKR {{ number_format($expense->pending_amount_value, 2) }} due.
                                        @else
                                            All balances accounted for cleanly.
                                        @endif
                                    </div>
                                </div>
                                @if($expense->status === 'pending' && ($canEdit ?? false))
                                    <button type="button"
                                            class="exp-btn-primary exp-btn-sm"
                                            @click="$dispatch('open-reminder-modal', { id: {{ $expense->id }} })">
                                        Pay Now / Reminder
                                    </button>
                                @endif
                            </div>
                        @endif

                        <div class="exp-kv-list">
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Created By</div>
                                <div class="exp-kv-val">{{ $expense->user?->name ?? 'System' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Created On</div>
                                <div class="exp-kv-val">{{ $expense->created_at ? $expense->created_at->format('M d, Y h:i A') : '-' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Last Updated</div>
                                <div class="exp-kv-val">{{ $expense->updated_at ? $expense->updated_at->format('M d, Y h:i A') : '-' }}@if($expense->updater) ({{ $expense->updater->name }})@endif</div>
                            </div>
                        </div>

                        @if($cashFlows->isNotEmpty())
                            <div style="margin-top:14px;border-top:1px solid #e2e8f0;padding-top:10px;">
                                <div style="font-size:0.74rem;font-weight:800;color:#475569;text-transform:uppercase;margin-bottom:6px;">Cash Flow Ledger Postings</div>
                                @foreach($cashFlows as $cf)
                                    @php
                                        $cfAmt = $cf->entry_type === 'credit' ? (float) $cf->credit_amount : (float) $cf->debit_amount;
                                    @endphp
                                    <div style="display:flex;justify-content:space-between;gap:10px;font-size:0.77rem;padding:4px 0;color:#334155;">
                                        <span>{{ \Carbon\Carbon::parse($cf->entry_date)->format('d M Y') }} &bull; {{ $cf->description }}</span>
                                        <span style="font-weight:800;white-space:nowrap;color:{{ $cf->entry_type === 'credit' ? '#15803d' : '#b91c1c' }};">
                                            {{ $cf->entry_type === 'credit' ? '+CR' : '-DR' }} PKR {{ number_format($cfAmt, 2) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Bottom Action Bar --}}
            <div class="exp-detail-footer-bar">
                <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">&larr; Back to {{ $meta['label'] }}</a>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                    @if(($canDelete ?? false) && $expense->status === 'pending' && !$expense->is_frozen)
                        <form action="{{ route('expenses.module.destroy', [$category, $expense->id]) }}" method="POST" onsubmit="return confirm('Delete unpaid expense {{ $expense->voucher_no }} permanently?');" style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="exp-btn-danger-outline">Delete Unpaid Record</button>
                        </form>
                    @endif
                    @if(($canDelete ?? false) && $expense->status !== 'cancelled')
                        <button type="button" class="exp-btn-danger-outline" @click="cancelModalOpen = true">Cancel &amp; Reverse Record</button>
                    @endif
                    @if($canMutate)
                        <button type="button"
                                class="exp-btn-outline"
                                @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                            Edit Record
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary">Print Voucher</a>
                </div>
            </div>

        </div>

        {{-- Cancellation & Reversal Audit Modal --}}
        @if(($canDelete ?? false) && $expense->status !== 'cancelled')
            <div x-show="cancelModalOpen" x-cloak class="exp-modal-overlay" @click.self="cancelModalOpen = false">
                <div class="exp-modal" style="max-width:480px;">
                    <form action="{{ route('expenses.module.cancel', [$category, $expense->id]) }}" method="POST">
                        @csrf
                        <div class="exp-modal-head" style="background:linear-gradient(135deg,#881337 0%,#be123c 100%);">
                            <h3 class="exp-modal-title" style="color:#ffffff;">Cancel &amp; Reverse {{ $expense->voucher_no }}</h3>
                            <button type="button" class="exp-modal-close" @click="cancelModalOpen = false">&times;</button>
                        </div>
                        <div class="exp-modal-body" style="padding:18px 20px;">
                            <p style="margin:0 0 12px;font-size:0.84rem;color:#334155;line-height:1.5;">
                                Paid/frozen expenses are never deleted silently. Cancelling this record preserves the audit trail and posts a <strong>Reversal Credit</strong> of <strong>PKR {{ number_format($expense->paid_amount_value, 2) }}</strong> back into the Cash Flow Ledger.
                            </p>
                            <label class="exp-label">Cancellation Reason <span class="req">*</span></label>
                            <textarea name="cancellation_reason" rows="3" required class="exp-textarea" placeholder="Explain why this expense entry is being cancelled and reversed..."></textarea>
                        </div>
                        <div class="exp-modal-foot">
                            <button type="button" class="exp-btn-outline" @click="cancelModalOpen = false">Close</button>
                            <button type="submit" class="exp-btn-primary" style="background:#be123c;border-color:#9f1239;">Confirm Cancel &amp; Reverse</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    @include('expenses_module.partials.expense_modal', [
        'category' => $category,
        'meta' => $meta,
        'departments' => $departments,
        'costCentres' => $costCentres,
        'paymentSources' => $paymentSources,
        'nextFormId' => $nextFormId,
    ])

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
