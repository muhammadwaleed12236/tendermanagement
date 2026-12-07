<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $m = $expense->meta ?? [];
        $isPartial = $expense->status === 'pending' && $expense->paid_amount_value > 0 && $expense->paid_amount_value < (float) $expense->amount;
        $isOverdue = $expense->due_date && $expense->due_date->lt(\Carbon\Carbon::today()) && $expense->status === 'pending';

        // Primary party label tailored cleanly per category
        $partyTitle = 'Payee / Vendor';
        $partyValue = $expense->payee_name ?: '-';
        $partySub = $expense->title;

        if ($category === 'home_expenses') {
            $partyTitle = 'Paid To / Store';
            $partyValue = $m['paid_to_store'] ?? $expense->payee_name ?? '-';
            $partySub = 'Type: ' . ($m['expense_type'] ?? $expense->title);
        } elseif ($category === 'department_daily_expenses') {
            $partyTitle = 'Department / Cost Centre';
            $partyValue = $expense->department?->name ?? '-';
            $partySub = 'Cost Centre: ' . ($expense->cost_centre ?: 'N/A');
        } elseif ($category === 'credit_card_payments') {
            $partyTitle = 'Card / Bank';
            $partyValue = $m['card_name'] ?? $expense->payee_name ?? '-';
            $partySub = !empty($m['card_last4']) ? 'Card Ending •••• ' . $m['card_last4'] : 'Credit Card Statement';
        } elseif ($category === 'utilities') {
            $partyTitle = 'Utility Provider';
            $partyValue = $m['utility_type'] ?? $expense->title ?? '-';
            $partySub = !empty($m['consumer_number']) ? 'Consumer #: ' . $m['consumer_number'] : 'Utility Bill';
        } elseif ($category === 'office_expenses') {
            $partyTitle = 'Payee / Vendor';
            $partyValue = $expense->payee_name ?? '-';
            $partySub = 'Category: ' . ($m['expense_category'] ?? $expense->title);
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
                <div class="dcc-alert-error"><span>{{ session('error') }}</span></div>
            @endif

            <!-- Header -->
            <div class="dcc-header-row">
                <div class="dcc-header-left">
                    <div class="dcc-breadcrumb">
                        <a href="{{ route('dashboard') }}">Main Dashboard</a>
                        <span>&bull;</span>
                        <a href="{{ route('expenses.module.dashboard') }}">Expenses</a>
                        <span>&bull;</span>
                        <a href="{{ route('expenses.module.category', $category) }}">{{ $meta['label'] }}</a>
                        <span>&bull;</span>
                        <span>{{ $expense->voucher_no }}</span>
                    </div>
                    <h1 class="dcc-title">{{ $expense->voucher_no }} &mdash; {{ $expense->title }}</h1>
                    <p class="dcc-subtitle">{{ $meta['label'] }} &bull; Detailed expense record &amp; voucher breakdown.</p>
                </div>
                <div class="dcc-header-actions">
                    <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        <span>Back to List</span>
                    </a>
                    <button type="button"
                            class="exp-btn-primary"
                            x-data
                            @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        <span>Edit Record</span>
                    </button>
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-navy">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        <span>Print Voucher</span>
                    </a>
                </div>
            </div>

            <!-- Top 4 Info Cards -->
            <div class="exp-detail-top-grid">
                <div class="dcc-stat-card dcc-border-blue">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Form ID</div>
                        <div class="dcc-stat-val" style="font-size:1.12rem;">{{ $expense->voucher_no }}</div>
                        <div class="dcc-stat-sub">Unique reference number</div>
                    </div>
                    <div class="dcc-stat-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-navy">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Expense Date</div>
                        <div class="dcc-stat-val" style="font-size:1.12rem;">{{ $expense->expense_date ? $expense->expense_date->format('M d, Y') : '-' }}</div>
                        <div class="dcc-stat-sub">{{ $expense->due_date ? 'Due: ' . $expense->due_date->format('M d, Y') : 'Recorded entry date' }}</div>
                    </div>
                    <div class="dcc-stat-icon is-navy">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-sky">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">Category / Type</div>
                        <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $meta['short'] ?? $meta['label'] }}</div>
                        <div class="dcc-stat-sub">{{ $partySub }}</div>
                    </div>
                    <div class="dcc-stat-icon">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    </div>
                </div>
                <div class="dcc-stat-card dcc-border-slate">
                    <div class="dcc-stat-main">
                        <div class="dcc-stat-label">{{ $partyTitle }}</div>
                        <div class="dcc-stat-val" style="font-size:1.05rem;">{{ $partyValue }}</div>
                        <div class="dcc-stat-sub">Total: PKR {{ number_format($expense->amount, 2) }}</div>
                    </div>
                    <div class="dcc-stat-icon is-count">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </div>
                </div>
            </div>

            <!-- Middle 2 Columns: Payment Info & Description/Metadata -->
            <div class="exp-detail-grid">

                <!-- Payment Information -->
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-navy">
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
                    </div>
                </div>

                <!-- Description & Details -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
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

                <!-- Voucher / Attachment -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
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
                        @if($attachmentInfo && $attachmentInfo['exists'])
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
                                    <div style="font-size:0.88rem;font-weight:700;color:#0e2443;">No receipt attachment uploaded</div>
                                    <div style="font-size:0.76rem;color:#64748b;margin-top:2px;">You can still print the official system Expense Voucher or upload a receipt image/PDF via Edit.</div>
                                </div>
                                <div style="display:flex;gap:8px;">
                                    <button type="button"
                                            class="exp-btn-outline exp-btn-sm"
                                            x-data
                                            @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">Upload Receipt</button>
                                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-navy exp-btn-sm">Print Voucher</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Record Status Card -->
                <div class="dcc-card">
                    <div class="dcc-card-head">
                        <div class="dcc-card-title-row">
                            <div class="dcc-card-icon">
                                <svg width="17" height="17" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h2 class="dcc-card-title">Record Status</h2>
                                <div class="dcc-card-sub">Completion &amp; audit trail overview.</div>
                            </div>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;border-radius:10px;background:#f8fafd;border:1px solid #d5e0ec;margin-bottom:14px;">
                            <div>
                                <div style="font-size:0.95rem;font-weight:800;color:#0e2443;">
                                    @if($expense->status === 'paid')
                                        Payment Completed
                                    @elseif($expense->status === 'cancelled')
                                        Record Cancelled
                                    @elseif($isOverdue)
                                        Payment Overdue
                                    @elseif($isPartial)
                                        Partially Settled
                                    @else
                                        Payment Pending
                                    @endif
                                </div>
                                <div style="font-size:0.78rem;color:#64748b;margin-top:2px;">
                                    @if($expense->pending_amount_value > 0 && $expense->status !== 'cancelled')
                                        Remaining balance of PKR {{ number_format($expense->pending_amount_value, 2) }} due.
                                    @else
                                        All balances accounted for cleanly.
                                    @endif
                                </div>
                            </div>
                            @if($expense->status === 'pending' && $expense->due_date)
                                <button type="button"
                                        class="exp-btn-primary exp-btn-sm"
                                        x-data
                                        @click="$dispatch('open-reminder-modal', { id: {{ $expense->id }} })">
                                    Pay / Reminder
                                </button>
                            @endif
                        </div>

                        <div class="exp-kv-list">
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Recorded By</div>
                                <div class="exp-kv-val">{{ $expense->user?->name ?? 'System' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Created On</div>
                                <div class="exp-kv-val">{{ $expense->created_at ? $expense->created_at->format('M d, Y h:i A') : '-' }}</div>
                            </div>
                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Last Updated</div>
                                <div class="exp-kv-val">{{ $expense->updated_at ? $expense->updated_at->format('M d, Y h:i A') : '-' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Bottom Action Bar -->
            <div class="exp-detail-footer-bar">
                <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-outline">&larr; Back to {{ $meta['label'] }}</a>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                    <form action="{{ route('expenses.module.destroy', [$category, $expense->id]) }}" method="POST" onsubmit="return confirm('Delete expense {{ $expense->voucher_no }} permanently?');" style="margin:0;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="exp-btn-danger-outline">Delete Record</button>
                    </form>
                    <button type="button"
                            class="exp-btn-outline"
                            x-data
                            @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                        Edit Record
                    </button>
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary">Print Voucher</a>
                </div>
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
    ])

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
