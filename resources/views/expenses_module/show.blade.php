<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}">

    @php
        $m = $expense->meta ?? [];
        $isPartial = $expense->status === 'pending' && $expense->paid_amount_value > 0 && $expense->paid_amount_value < (float) $expense->amount;
        $isOverdue = $expense->due_date && $expense->due_date->lt(\Carbon\Carbon::today()) && $expense->status === 'pending';
        $isOverpaid = (bool) $expense->is_overpayment_flagged || $expense->overpayment_amount > 0;
        $canMutate = ($canEdit ?? false) && !$expense->is_frozen && $expense->status !== 'cancelled';

        $kpiWaveClass = match ($category) {
            'home_expenses' => 'kpi-purple',
            'office_expenses' => 'kpi-green',
            'credit_card_payments' => 'kpi-orange',
            'utilities' => 'kpi-maroon',
            default => 'kpi-blue',
        };

        // Exact Top KPI Card Mapping Matching 5 Payment Details Reference PNGs
        $kpiCards = [];
        if ($category === 'credit_card_payments') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines'],
                ['label' => 'Payment Date', 'value' => !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-'), 'icon' => 'fa-regular fa-calendar'],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'fa-regular fa-calendar-check'],
                ['label' => 'Card Bank Name', 'value' => $m['card_name'] ?? $expense->payee_name ?? '-', 'icon' => 'fa-solid fa-building-columns'],
            ];
        } elseif ($category === 'department_daily_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-regular fa-calendar'],
                ['label' => 'Cost Center', 'value' => $expense->cost_centre ?: '-', 'icon' => 'fa-solid fa-sitemap'],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? '-', 'icon' => 'fa-solid fa-building-columns'],
            ];
        } elseif ($category === 'home_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-regular fa-calendar'],
                ['label' => 'Expense Category', 'value' => $m['expense_type'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-cart-shopping'],
                ['label' => 'Household Member', 'value' => $m['household_member'] ?? 'Family', 'icon' => 'fa-solid fa-users'],
            ];
        } elseif ($category === 'office_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines'],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-regular fa-calendar'],
                ['label' => 'Expense Category', 'value' => $m['expense_category'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-chair'],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? ($m['department'] ?? 'Admin'), 'icon' => 'fa-solid fa-users'],
            ];
        } elseif ($category === 'utilities') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines'],
                ['label' => 'Utility Type', 'value' => $m['utility_type'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-fire-flame-curved'],
                ['label' => 'Consumer / Account #.', 'value' => $m['consumer_number'] ?? '-', 'icon' => 'fa-solid fa-id-card'],
                ['label' => 'Billing Month', 'value' => $m['billing_month'] ?? '-', 'icon' => 'fa-regular fa-calendar'],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'fa-regular fa-calendar-check'],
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
                <div class="dcc-alert-success"><span><i class="fa-solid fa-circle-check" style="margin-right:6px;"></i>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}</span></div>
            @endif
            @if($errors->any())
                <div class="dcc-alert-error"><span><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $errors->first() }}</span></div>
            @endif

            {{-- 1. CATEGORY MASTER HEADER BANNER (Locked PDF Waves + Category Theme) --}}
            <div class="exp-master-banner is-themed">
                <div class="exp-master-banner-bg" aria-hidden="true">
                    <svg class="exp-master-wave" viewBox="0 0 520 110" preserveAspectRatio="none">
                        <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#000000" fill-opacity="0.16"/>
                        <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#FFFFFF" fill-opacity="0.14"/>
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
                        @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office', 'variant' => 'outline'])
                    </div>
                    <div class="exp-master-divider" aria-hidden="true"></div>
                    <div style="min-width:0;">
                        <h1 class="exp-master-title">{{ $meta['short'] ?? $meta['label'] }}</h1>
                        <p class="exp-master-sub">Payment Details</p>
                    </div>
                </div>

                <div class="exp-master-actions">
                    @if(($canFreeze ?? false) && $expense->is_frozen)
                        <form action="{{ route('expenses.module.freeze', [$category, $expense->id]) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="exp-master-ghost-btn">
                                <i class="fa-solid fa-lock-open"></i>
                                <span>Unfreeze</span>
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('expenses.module.category', $category) }}" class="exp-master-ghost-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to List</span>
                    </a>
                </div>
            </div>

            {{-- 2. TOP CURVED-WAVE KPI CARDS (5 for Utilities, 4 for all other categories) --}}
            <div class="exp-detail-top-grid" @if($category === 'utilities') style="grid-template-columns: repeat(5, minmax(0, 1fr));" @endif>
                @foreach($kpiCards as $kc)
                    <div class="exp-wave-kpi {{ $kpiWaveClass }}" style="min-height:90px;padding:14px 16px 18px;">
                        <div class="exp-wave-kpi-ico" style="width:44px;height:44px;font-size:18px;" aria-hidden="true">
                            <i class="{{ $kc['icon'] }}"></i>
                        </div>
                        <div class="exp-wave-kpi-body">
                            <div class="exp-wave-kpi-lbl" style="font-size:12.5px;color:#475569;">{{ $kc['label'] }}</div>
                            <div class="exp-wave-kpi-val" style="font-size:16.5px;color:var(--cat-text);margin-top:2px;">{{ $kc['value'] }}</div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                @endforeach
            </div>

            {{-- 3. MIDDLE 2x2 LOCKED CURVED-TAB DETAIL CARDS --}}
            <div class="exp-detail-grid">

                {{-- Card 1: Payment Information --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:220px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-credit-card"></i>
                                </span>
                                <span>Payment Information</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        <div class="exp-kv-list">
                            @if($category === 'credit_card_payments')
                                <div class="exp-kv-item"><div class="exp-kv-label">Total Bill</div><div class="exp-kv-val is-money">PKR {{ number_format($expense->amount, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Paid Amount</div><div class="exp-kv-val is-money" style="color:#15803D;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: 'Bank Transfer' }}</div></div>
                            @elseif($category === 'utilities')
                                <div class="exp-kv-item"><div class="exp-kv-label">Bill Amount</div><div class="exp-kv-val is-money">PKR {{ number_format($expense->amount, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Paid Amount</div><div class="exp-kv-val is-money" style="color:#15803D;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Date</div><div class="exp-kv-val">{{ !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->status === 'paid' && $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-') }}</div></div>
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: '-' }}</div></div>
                            @else
                                @if($category === 'office_expenses')
                                    <div class="exp-kv-item"><div class="exp-kv-label">Department Name</div><div class="exp-kv-val">{{ $expense->department?->name ?? ($m['department'] ?? 'Admin') }}</div></div>
                                    @if($expense->payee_name)
                                        <div class="exp-kv-item"><div class="exp-kv-label">Payee / Vendor</div><div class="exp-kv-val">{{ $expense->payee_name }}</div></div>
                                    @endif
                                    @if(!empty($m['bill_invoice_number']))
                                        <div class="exp-kv-item"><div class="exp-kv-label">Bill / Invoice No.</div><div class="exp-kv-val">{{ $m['bill_invoice_number'] }}</div></div>
                                    @endif
                                @endif
                                <div class="exp-kv-item"><div class="exp-kv-label">Payment Source</div><div class="exp-kv-val">{{ $expense->payment_source ?: 'Cash' }}</div></div>
                            @endif

                            <div class="exp-kv-item">
                                <div class="exp-kv-label">Payment Status</div>
                                <div class="exp-kv-val">
                                    @if($expense->status === 'paid')
                                        <span class="exp-badge exp-badge-paid"><i class="fa-solid fa-circle-check"></i> Paid</span>
                                    @elseif($expense->status === 'cancelled')
                                        <span class="exp-badge exp-badge-cancelled"><i class="fa-solid fa-ban"></i> Cancelled</span>
                                    @elseif($isOverdue)
                                        <span class="exp-badge exp-badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                    @elseif($isPartial)
                                        <span class="exp-badge exp-badge-partial"><i class="fa-solid fa-circle-half-stroke"></i> Partially Paid</span>
                                    @else
                                        <span class="exp-badge exp-badge-pending"><i class="fa-regular fa-clock"></i> Pending</span>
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
                                <div class="exp-kv-item" style="border-top:1px solid #E2E8F0;padding-top:10px;margin-top:4px;">
                                    <div class="exp-kv-label">Paid Amount</div>
                                    <div class="exp-kv-val is-money" style="color:#15803D;font-size:16px;">PKR {{ number_format($expense->paid_amount_value, 0) }}</div>
                                </div>
                                <div class="exp-kv-item" style="border-top:1px solid #E2E8F0;padding-top:10px;margin-top:4px;">
                                    <div class="exp-kv-label">Remaining Balance</div>
                                    <div class="exp-kv-val is-money">PKR {{ number_format($expense->pending_amount_value, 0) }}</div>
                                </div>
                            @endif
                        </div>

                        @if($isOverpaid)
                            <div style="margin-top:12px;padding:10px 12px;border-radius:9px;background:#FEF3C7;border:1px solid #F59E0B;color:#92400E;font-size:12.5px;font-weight:700;">
                                <i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i> Overpayment Flagged (+PKR {{ number_format($expense->overpayment_amount, 2) }})
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 2: Description & Details --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:220px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-comment-dots"></i>
                                </span>
                                <span>Description &amp; Details</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="display:flex;flex-direction:column;justify-content:space-between;gap:14px;flex:1;">
                        <div>
                            <div style="font-size:13.5px;font-weight:800;color:var(--cat-text);margin-bottom:6px;">{{ $detailsHeading }}</div>
                            <div style="font-size:13.5px;color:#0F172A;line-height:1.6;">
                                {{ $expense->description ?: ($expense->title . ($expense->payee_name ? ' — ' . $expense->payee_name : '')) }}
                            </div>
                        </div>
                        <div style="border-top:1px solid #E2E8F0;padding-top:14px;">
                            <div style="font-size:13.5px;font-weight:800;color:var(--cat-text);margin-bottom:6px;">Remarks:</div>
                            <div style="font-size:13px;color:#334155;line-height:1.55;">
                                {{ $m['remarks'] ?? ('Recorded under ' . $meta['label'] . ' (' . $expense->voucher_no . ').') }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Card 3: Voucher / Attachment --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:220px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-paperclip"></i>
                                </span>
                                <span>Voucher / Attachment</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body">
                        @if(($canAttachments ?? false) && $attachmentInfo && $attachmentInfo['exists'])
                            <div class="exp-attachment-box">
                                <div class="exp-attachment-thumb">
                                    @if($attachmentInfo['is_image'])
                                        <img src="{{ $attachmentInfo['view_url'] }}" alt="Voucher Preview">
                                    @else
                                        <i class="fa-solid fa-file-pdf" style="font-size:32px;color:var(--cat-accent);"></i>
                                    @endif
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:13px;color:#0B2863;overflow-wrap:anywhere;"><strong>File Name :</strong> {{ $attachmentInfo['file_name'] }}</div>
                                    <div style="font-size:12.5px;color:#334155;margin-top:3px;"><strong>File Type :</strong> {{ strtoupper($attachmentInfo['extension']) }}</div>
                                    <div style="font-size:12.5px;color:#334155;margin-top:2px;"><strong>File Size :</strong> {{ $attachmentInfo['size_label'] }}</div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                                        <a href="{{ $attachmentInfo['view_url'] }}" target="_blank" class="exp-btn-primary exp-btn-sm">
                                            <i class="fa-solid fa-eye"></i><span>View File</span>
                                        </a>
                                        <a href="{{ $attachmentInfo['download_url'] }}" class="exp-btn-primary exp-btn-sm">
                                            <i class="fa-solid fa-download"></i><span>Download</span>
                                        </a>
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">
                                            <i class="fa-solid fa-print"></i><span>Print</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="exp-attachment-box" style="justify-content:space-between;">
                                <div class="exp-attachment-thumb">
                                    <i class="fa-solid fa-file-invoice" style="font-size:32px;color:var(--cat-accent);"></i>
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:13.5px;font-weight:800;color:#0B2863;">{{ $expense->voucher_no }}_Voucher.pdf</div>
                                    <div style="font-size:12px;color:#64748B;margin-top:2px;">Printable digital expense voucher ready</div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;">
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">
                                            <i class="fa-solid fa-eye"></i><span>View File</span>
                                        </a>
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-primary exp-btn-sm">
                                            <i class="fa-solid fa-print"></i><span>Print</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card 4: Record Status --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:220px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-shield-check"></i>
                                </span>
                                <span>Record Status</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="display:flex;align-items:center;flex:1;">
                        @if($expense->is_frozen || $expense->status === 'paid')
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:16px 18px;border-radius:11px;background:#ECFDF5;border:1.5px solid #86EFAC;">
                                <div style="display:flex;align-items:center;gap:14px;">
                                    <div style="width:44px;height:44px;border-radius:999px;background:#16A34A;color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:16px;font-weight:800;color:#15803D;">Payment Completed</div>
                                        <div style="font-size:12.5px;color:#1E293B;margin-top:2px;">This record is marked as Paid and Frozen.</div>
                                    </div>
                                </div>
                                <div style="border-left:1.5px solid #CBD5E1;padding-left:18px;display:flex;flex-direction:column;align-items:center;gap:4px;color:var(--cat-text);">
                                    <i class="fa-solid fa-lock" style="font-size:26px;"></i>
                                    <span style="font-size:12.5px;font-weight:800;">Frozen</span>
                                </div>
                            </div>
                        @elseif($expense->status === 'cancelled')
                            <div style="width:100%;padding:14px 16px;border-radius:11px;background:#FFF1F2;border:1.5px solid #FECDD3;">
                                <div style="font-size:15px;font-weight:800;color:#9F1239;"><i class="fa-solid fa-ban" style="margin-right:6px;"></i>Record Cancelled</div>
                                <div style="font-size:12.5px;color:#BE123C;margin-top:3px;">Reason: {{ $expense->cancellation_reason ?: 'Cancelled with reversal entry' }}</div>
                            </div>
                        @else
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 18px;border-radius:11px;background:#FFFBEB;border:1.5px solid #FCD34D;">
                                <div>
                                    <div style="font-size:15.5px;font-weight:800;color:#92400E;">{{ $isOverdue ? 'Payment Overdue' : ($isPartial ? 'Partially Paid (' . $expense->settled_percentage . '%)' : 'Payment Pending') }}</div>
                                    <div style="font-size:12.5px;color:#78350F;margin-top:2px;">Remaining Balance: PKR {{ number_format($expense->pending_amount_value, 2) }}</div>
                                </div>
                                @if($canEdit ?? false)
                                    <button type="button" class="exp-btn-primary exp-btn-sm" @click="$dispatch('open-reminder-modal', { id: {{ $expense->id }} })">
                                        <i class="fa-solid fa-money-bill-wave"></i>
                                        <span>Pay Now</span>
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

            </div>

            {{-- 4. BOTTOM ACTION FOOTER BAR --}}
            <div class="exp-detail-footer-bar" style="border:1.5px solid #B6D4F6;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                    @if($canMutate)
                        <button type="button"
                                class="exp-btn-outline"
                                style="border-color:var(--cat-border);color:var(--cat-text);"
                                @click="$dispatch('open-expense-edit', { category: '{{ $category }}', id: {{ $expense->id }} })">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit Record</span>
                        </button>
                    @endif
                    <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-outline" style="border-color:var(--cat-border);color:var(--cat-text);">
                        <i class="fa-solid fa-print"></i>
                        <span>Print Voucher</span>
                    </a>
                </div>
                <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-primary">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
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
        'dropdownConfig' => $dropdownConfig ?? [],
    ])

    @include('expenses_module.partials.reminder_modal', [
        'paymentSources' => $paymentSources,
    ])
</x-app-layout>
