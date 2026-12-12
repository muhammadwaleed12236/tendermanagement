<x-app-layout>
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $m = $expense->meta ?? [];
        $isPartial = $expense->status === 'pending' && $expense->paid_amount_value > 0 && $expense->paid_amount_value < (float) $expense->amount;
        $isOverdue = $expense->due_date && $expense->due_date->lt(\Carbon\Carbon::today()) && $expense->status === 'pending';
        $isOverpaid = (bool) $expense->is_overpayment_flagged || $expense->overpayment_amount > 0;
        $canMutate = ($canEdit ?? false) && !$expense->is_frozen && $expense->status !== 'cancelled';

        // Exact Top KPI Card Mapping Matching 5 Payment Details Reference PNGs
        $kpiCards = [];
        if ($category === 'credit_card_payments') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'doc'],
                ['label' => 'Payment Date', 'value' => !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-'), 'icon' => 'cal'],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'due'],
                ['label' => 'Card Bank Name', 'value' => $m['card_name'] ?? $expense->payee_name ?? '-', 'icon' => 'bank'],
            ];
        } elseif ($category === 'department_daily_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'doc'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'cal'],
                ['label' => 'Cost Center', 'value' => $expense->cost_centre ?: '-', 'icon' => 'dept'],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? '-', 'icon' => 'bank'],
            ];
        } elseif ($category === 'home_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'doc'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'cal'],
                ['label' => 'Expense Category', 'value' => $m['expense_type'] ?? $expense->title ?? '-', 'icon' => 'cat'],
                ['label' => 'Household Member', 'value' => $m['household_member'] ?? 'Family', 'icon' => 'user'],
            ];
        } elseif ($category === 'office_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'doc'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'cal'],
                ['label' => 'Expense Category', 'value' => $m['expense_category'] ?? $expense->title ?? '-', 'icon' => 'cat'],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? ($m['department'] ?? 'Admin'), 'icon' => 'user'],
            ];
        } elseif ($category === 'utilities') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'doc'],
                ['label' => 'Utility Type', 'value' => $m['utility_type'] ?? $expense->title ?? '-', 'icon' => 'utility'],
                ['label' => 'Consumer / Account #.', 'value' => $m['consumer_number'] ?? '-', 'icon' => 'card'],
                ['label' => 'Billing Month', 'value' => $m['billing_month'] ?? '-', 'icon' => 'cal'],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'due'],
            ];
        }

        $detailsHeading = match ($category) {
            'credit_card_payments' => 'Payment Details:',
            'utilities' => 'Utility Details:',
            default => 'Expense Details:',
        };
    @endphp

    <div class="dcc-shell exp-cat-scope exp-theme-{{ $category }}" x-data="{ cancelModalOpen: false }">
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
                <div class="dcc-alert-error"><span>{{ $errors->first() }}</span></div>
            @endif

            {{-- Category-Themed Top Banner (Exact Match to 5 Payment Details Reference PNGs) --}}
            <div class="exp-ledger-banner">
                <div class="exp-ledger-banner-left">
                    <div class="exp-ledger-banner-icon">
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office', 'variant' => 'solid'])
                    </div>
                    <div style="border-left:1px solid rgba(255,255,255,0.28);padding-left:14px;">
                        <h1 class="exp-ledger-banner-title">{{ $meta['short'] ?? $meta['label'] }}</h1>
                        <div class="exp-ledger-banner-sub">Payment Details</div>
                    </div>
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    @if(($canFreeze ?? false) && $expense->is_frozen)
                        <form action="{{ route('expenses.module.freeze', [$category, $expense->id]) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="exp-banner-btn-ghost">Unfreeze</button>
                        </form>
                    @endif
                    <a href="{{ route('expenses.module.category', $category) }}" class="exp-banner-btn-ghost">
                        &larr; Back to List
                    </a>
                </div>
            </div>

            {{-- Top Summary Cards (5 cards for Utilities, 4 cards for all other categories) --}}
            <div class="exp-detail-top-grid" @if($category === 'utilities') style="grid-template-columns: repeat(5, minmax(0, 1fr));" @endif>
                @foreach($kpiCards as $kc)
                    <div class="dcc-stat-card themed-accent" style="padding:14px 16px;">
                        <div class="dcc-stat-icon" style="margin-right:12px;background:var(--cat-tint);color:var(--cat-accent);border:1px solid var(--cat-border);width:42px;height:42px;border-radius:999px;">
                            @if($kc['icon'] === 'doc')
                                <svg width="19" height="19" fill="currentColor" viewBox="0 0 20 20"><path d="M4 2a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6.414A2 2 0 0017.414 5L15 2.586A2 2 0 0013.586 2H4zm2 5h8v1.5H6V7zm0 3.5h8V12H6v-1.5zm0 3.5h5v1.5H6V14z"/></svg>
                            @elseif($kc['icon'] === 'cal' || $kc['icon'] === 'due')
                                <svg width="19" height="19" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg>
                            @elseif($kc['icon'] === 'user')
                                <svg width="19" height="19" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"/></svg>
                            @else
                                @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                            @endif
                        </div>
                        <div class="dcc-stat-main">
                            <div class="dcc-stat-label" style="color:#1e293b;font-weight:700;">{{ $kc['label'] }}</div>
                            <div class="dcc-stat-val" style="font-size:1.08rem;color:var(--cat-text);margin-top:2px;">{{ $kc['value'] }}</div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Middle 2x2 Cards Matching Reference Screenshots --}}
            <div class="exp-detail-grid">

                {{-- Card 1: Payment Information --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed" style="padding:11px 18px;">
                        <div class="dcc-card-title-row">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <h2 class="dcc-card-title">Payment Information</h2>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        <div class="exp-kv-list">
                            @if($category === 'credit_card_payments')
                                <div class="exp-kv-item"><div class="exp-kv-label">Total Bill</div><div class="exp-kv-val is-money">PKR {{ number_format($expense->amount, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Paid Amount</div><div class="exp-kv-val is-money" style="color:#087A20;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: 'Bank Transfer' }}</div></div>
                            @elseif($category === 'utilities')
                                <div class="exp-kv-item"><div class="exp-kv-label">Bill Amount</div><div class="exp-kv-val is-money">PKR {{ number_format($expense->amount, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Paid Amount</div><div class="exp-kv-val is-money" style="color:#087A20;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Date</div><div class="exp-kv-val">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->status === 'paid' && $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-') }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: '-' }}</div></div>
                            @else
                                @if($category === 'office_expenses')
                                    <div class="exp-kv-item"><div class="exp-kv-label">Department Name</div><div class="exp-kv-val">{{ $expense->department?->name ?? ($m['department'] ?? 'Admin') }}</div></div>
                                @endif
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: 'Cash' }}</div></div>
                            @endif

                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Status</div>
                                <div class="exp-kv-val">
                                    @if($expense->status === 'paid')
                                        <span class="exp-badge exp-badge-paid">&#10003; Paid</span>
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

                            @if(!in_array($category, ['credit_card_payments', 'utilities'], true))
                                <div class="exp-kv-item">
                                    <div class="exp-kv-label">Payment Date</div>
                                    <div class="exp-kv-val">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-') }}</div>
                                </div>
                            @endif

                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Reference</div>
                                <div class="exp-kv-val">{{ $m['payment_reference'] ?? ($m['bill_invoice_number'] ?? $expense->voucher_no ?? '-') }}</div>
                            </div>

                            @if(!in_array($category, ['credit_card_payments', 'utilities'], true))
                                <div class="exp-kv-item" style="border-top:1px solid #e2e8f0;padding-top:10px;margin-top:4px;">
                                    <div class="exp-kv-label">Paid Amount</div>
                                    <div class="exp-kv-val is-money" style="color:#087A20;font-size:1.05rem;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div>
                                </div>
                                <div class="exp-kv-item">
                                    <div class="exp-kv-label">Remaining Balance</div>
                                    <div class="exp-kv-val is-money">PKR {{ number_format($expense->pending_amount_value, 0) }}</div>
                                </div>
                            @endif
                        </div>

                        @if($isOverpaid)
                            <div style="margin-top:12px;padding:10px 12px;border-radius:9px;background:#fef3c7;border:1px solid #f59e0b;color:#92400e;font-size:0.78rem;font-weight:700;">
                                &#9888; Overpayment Flagged (+PKR {{ number_format($expense->overpayment_amount, 2) }})
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 2: Description & Details --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed" style="padding:11px 18px;">
                        <div class="dcc-card-title-row">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            <h2 class="dcc-card-title">Description &amp; Details</h2>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;">
                        <div>
                            <div style="font-size:0.88rem;font-weight:800;color:var(--cat-text);margin-bottom:6px;">{{ $detailsHeading }}</div>
                            <div style="font-size:0.9rem;color:#0f172a;line-height:1.55;">
                                {{ $expense->description ?: ($expense->title . ($expense->payee_name ? ' — ' . $expense->payee_name : '')) }}
                            </div>
                        </div>
                        <div style="border-top:1px solid #e2e8f0;padding-top:14px;">
                            <div style="font-size:0.88rem;font-weight:800;color:var(--cat-text);margin-bottom:6px;">Remarks:</div>
                            <div style="font-size:0.88rem;color:#334155;line-height:1.5;">
                                {{ $m['remarks'] ?? ('Recorded under ' . $meta['label'] . ' (' . $expense->voucher_no . ').') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Voucher / Attachment --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed" style="padding:11px 18px;">
                        <div class="dcc-card-title-row">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                            <h2 class="dcc-card-title">Voucher / Attachment</h2>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        @if(($canAttachments ?? false) && $attachmentInfo && $attachmentInfo['exists'])
                            <div class="exp-attachment-box">
                                <div class="exp-attachment-thumb">
                                    @if($attachmentInfo['is_image'])
                                        <img src="{{ $attachmentInfo['view_url'] }}" alt="Voucher Preview">
                                    @else
                                        <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    @endif
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:0.86rem;color:#0e2443;overflow-wrap:anywhere;"><strong>File Name :</strong> {{ $attachmentInfo['file_name'] }}</div>
                                    <div style="font-size:0.82rem;color:#334155;margin-top:3px;"><strong>File Type :</strong> {{ strtoupper($attachmentInfo['extension']) }}</div>
                                    <div style="font-size:0.82rem;color:#334155;margin-top:2px;"><strong>File Size :</strong> {{ $attachmentInfo['size_label'] }}</div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                                        <a href="{{ $attachmentInfo['view_url'] }}" target="_blank" class="exp-btn-primary exp-btn-sm">View File</a>
                                        <a href="{{ $attachmentInfo['download_url'] }}" class="exp-btn-primary exp-btn-sm">Download</a>
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">Print</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="exp-attachment-box" style="justify-content:space-between;">
                                <div class="exp-attachment-thumb">
                                    <svg width="30" height="30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:0.86rem;font-weight:800;color:#0e2443;">{{ $expense->voucher_no }}_Voucher.pdf</div>
                                    <div style="font-size:0.78rem;color:#64748b;margin-top:2px;">Printable digital expense voucher ready</div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">View File</a>
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">Print</a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 4: Record Status --}}
                <div class="dcc-card">
                    <div class="dcc-card-head dcc-card-head-themed" style="padding:11px 18px;">
                        <div class="dcc-card-title-row">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <h2 class="dcc-card-title">Record Status</h2>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="display:flex;align-items:center;">
                        @if($expense->is_frozen || $expense->status === 'paid')
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 18px;border-radius:10px;background:#ecfdf5;border:1px solid #bbf7d0;">
                                <div style="display:flex;align-items:center;gap:14px;">
                                    <div style="width:44px;height:44px;border-radius:999px;background:#16a34a;color:#ffffff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.6" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-size:1.05rem;font-weight:800;color:#15803d;">Payment Completed</div>
                                        <div style="font-size:0.8rem;color:#1e293b;margin-top:2px;">This record is marked as Paid and Frozen.</div>
                                    </div>
                                </div>
                                <div style="border-left:1px solid #cbd5e1;padding-left:18px;display:flex;flex-direction:column;align-items:center;gap:4px;color:var(--cat-text);">
                                    <svg width="32" height="32" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                    <span style="font-size:0.84rem;font-weight:800;">Frozen</span>
                                </div>
                            </div>
                        @elseif($expense->status === 'cancelled')
                            <div style="width:100%;padding:14px 16px;border-radius:10px;background:#fff1f2;border:1px solid #fecdd3;">
                                <div style="font-size:0.95rem;font-weight:800;color:#9f1239;">Record Cancelled</div>
                                <div style="font-size:0.8rem;color:#be123c;margin-top:3px;">Reason: {{ $expense->cancellation_reason ?: 'Cancelled with reversal entry' }}</div>
                            </div>
                        @else
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 18px;border-radius:10px;background:#fffbeb;border:1px solid #fde68a;">
                                <div>
                                    <div style="font-size:1rem;font-weight:800;color:#92400e;">{{ $isOverdue ? 'Payment Overdue' : ($isPartial ? 'Partially Paid (' . $expense->settled_percentage . '%)' : 'Payment Pending') }}</div>
                                    <div style="font-size:0.8rem;color:#78350f;margin-top:2px;">Remaining Balance: PKR {{ number_format($expense->pending_amount_value, 2) }}</div>
                                </div>
                                @if($canEdit ?? false)
                                    <button type="button" class="exp-btn-primary exp-btn-sm" @click="$dispatch('open-reminder-modal', { id: {{ $expense->id }} })">Pay Now</button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- Bottom Footer Bar Matching All 5 Payment Details Reference PNGs --}}
            <div class="exp-detail-footer-bar">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                    @if($canMutate)
                        <button type="button"
                                class="exp-btn-outline"
                                style="border-color:var(--cat-border);color:var(--cat-text);"
                                @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                            Edit Record
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-outline" style="border-color:var(--cat-border);color:var(--cat-text);">
                        Print Voucher
                    </a>
                </div>
                <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-primary">&larr; Back to List</a>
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
