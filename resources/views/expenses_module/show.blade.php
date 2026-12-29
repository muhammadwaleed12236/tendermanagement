<x-app-layout>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/expenses-module.css') }}?v={{ @filemtime(public_path('css/expenses-module.css')) }}">

    @php
        $m = $expense->meta ?? [];
        $isPartial = $expense->status === 'pending' && $expense->paid_amount_value > 0 && $expense->paid_amount_value < (float) $expense->amount;
        $isOverdue = $expense->due_date && $expense->due_date->lt(\Carbon\Carbon::today()) && $expense->status === 'pending';
        $remSigned = $expense->remaining_balance_signed;
        $isOverpaid = (bool) $expense->is_overpayment_flagged || $expense->overpayment_amount > 0 || $remSigned < 0;
        $canMutate = ($canEdit ?? false) && !$expense->is_frozen && $expense->status !== 'cancelled';

        $kpiWaveClass = match ($category) {
            'home_expenses' => 'kpi-purple',
            'office_expenses' => 'kpi-green',
            'credit_card_payments' => 'kpi-orange',
            'utilities' => 'kpi-maroon',
            default => 'kpi-blue',
        };

        $paymentDateLabel = !empty($m['payment_date'])
            ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y')
            : ($expense->status === 'paid' && $expense->expense_date ? $expense->expense_date->format('d-m-Y') : ($category === 'utilities' ? '-' : ($expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-')));
        $paymentRefValue = $m['payment_reference'] ?? ($m['bill_invoice_number'] ?? $expense->voucher_no ?? '-');

        $paymentInfoRows = [];
        if ($category === 'credit_card_payments') {
            $paymentInfoRows[] = ['label' => 'Total Bill', 'value' => 'PKR ' . number_format($expense->amount, 2), 'icon' => 'fa-solid fa-coins', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8', 'pill' => 'blue'];
            $paymentInfoRows[] = ['label' => 'Paid Amount', 'value' => 'PKR ' . number_format($expense->paid_amount_value, 2), 'icon' => 'fa-solid fa-circle-check', 'ico_bg' => '#DCFCE7', 'ico_color' => '#16A34A', 'pill' => 'green'];
            $paymentInfoRows[] = ['label' => 'Remaining Balance', 'value' => $remSigned < 0 ? 'PKR -' . number_format(abs($remSigned), 2) : 'PKR ' . number_format($remSigned, 2), 'icon' => 'fa-solid fa-wallet', 'ico_bg' => $remSigned < 0 ? '#FEE2E2' : '#F1F5F9', 'ico_color' => $remSigned < 0 ? '#DC2626' : '#475569', 'pill' => $remSigned < 0 ? 'red' : 'neutral'];
            $paymentInfoRows[] = ['label' => 'Payment Source', 'value' => $expense->payment_source ?: 'Bank Transfer', 'icon' => 'fa-solid fa-building-columns', 'ico_bg' => '#DCFCE7', 'ico_color' => '#15803D', 'pill' => 'mint'];
            $paymentInfoRows[] = ['label' => 'Payment Status', 'type' => 'status', 'icon' => 'fa-solid fa-shield-halved', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8'];
            $paymentInfoRows[] = ['label' => 'Reference', 'value' => $paymentRefValue, 'icon' => 'fa-solid fa-hashtag', 'ico_bg' => '#F1F5F9', 'ico_color' => '#334155', 'pill' => 'neutral'];
        } elseif ($category === 'utilities') {
            $paymentInfoRows[] = ['label' => 'Bill Amount', 'value' => 'PKR ' . number_format($expense->amount, 2), 'icon' => 'fa-solid fa-coins', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8', 'pill' => 'blue'];
            $paymentInfoRows[] = ['label' => 'Paid Amount', 'value' => 'PKR ' . number_format($expense->paid_amount_value, 2), 'icon' => 'fa-solid fa-circle-check', 'ico_bg' => '#DCFCE7', 'ico_color' => '#16A34A', 'pill' => 'green'];
            $paymentInfoRows[] = ['label' => 'Remaining Balance', 'value' => $remSigned < 0 ? 'PKR -' . number_format(abs($remSigned), 2) : 'PKR ' . number_format($remSigned, 2), 'icon' => 'fa-solid fa-wallet', 'ico_bg' => $remSigned < 0 ? '#FEE2E2' : '#F1F5F9', 'ico_color' => $remSigned < 0 ? '#DC2626' : '#475569', 'pill' => $remSigned < 0 ? 'red' : 'neutral'];
            $paymentInfoRows[] = ['label' => 'Payment Date', 'value' => $paymentDateLabel, 'icon' => 'fa-solid fa-calendar', 'ico_bg' => '#E0F2FE', 'ico_color' => '#0284C7', 'pill' => 'neutral'];
            $paymentInfoRows[] = ['label' => 'Payment Source', 'value' => $expense->payment_source ?: '-', 'icon' => 'fa-solid fa-building-columns', 'ico_bg' => '#DCFCE7', 'ico_color' => '#15803D', 'pill' => 'mint'];
            $paymentInfoRows[] = ['label' => 'Payment Status', 'type' => 'status', 'icon' => 'fa-solid fa-shield-halved', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8'];
            $paymentInfoRows[] = ['label' => 'Payment Reference', 'value' => $paymentRefValue, 'icon' => 'fa-solid fa-hashtag', 'ico_bg' => '#F1F5F9', 'ico_color' => '#334155', 'pill' => 'neutral'];
        } else {
            if ($category === 'office_expenses') {
                $paymentInfoRows[] = ['label' => 'Department Name', 'value' => $expense->department?->name ?? ($m['department'] ?? 'Admin'), 'icon' => 'fa-solid fa-sitemap', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8', 'pill' => 'blue'];
                if ($expense->payee_name) {
                    $paymentInfoRows[] = ['label' => 'Payee / Vendor', 'value' => $expense->payee_name, 'icon' => 'fa-solid fa-user-tie', 'ico_bg' => '#F3E8FF', 'ico_color' => '#7C3AED', 'pill' => 'neutral'];
                }
                if (!empty($m['bill_invoice_number'])) {
                    $paymentInfoRows[] = ['label' => 'Bill / Invoice No.', 'value' => $m['bill_invoice_number'], 'icon' => 'fa-solid fa-file-invoice', 'ico_bg' => '#E0F2FE', 'ico_color' => '#0284C7', 'pill' => 'neutral'];
                }
            }
            if ($category === 'department_daily_expenses') {
                $et = strtolower((string) ($m['entry_type'] ?? 'debit'));
                $paymentInfoRows[] = ['label' => 'Transaction Type', 'value' => ucfirst($et), 'icon' => 'fa-solid fa-right-left', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8', 'pill' => $et === 'credit' ? 'green' : 'blue'];
            }
            $paymentInfoRows[] = ['label' => 'Total Amount', 'value' => 'PKR ' . number_format($expense->amount, 2), 'icon' => 'fa-solid fa-coins', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8', 'pill' => 'blue'];
            $paymentInfoRows[] = ['label' => 'Paid Amount', 'value' => 'PKR ' . number_format($expense->paid_amount_value, 2), 'icon' => 'fa-solid fa-circle-check', 'ico_bg' => '#DCFCE7', 'ico_color' => '#16A34A', 'pill' => 'green'];
            $paymentInfoRows[] = ['label' => 'Remaining Balance', 'value' => $remSigned < 0 ? 'PKR -' . number_format(abs($remSigned), 2) : 'PKR ' . number_format($remSigned, 2), 'icon' => 'fa-solid fa-wallet', 'ico_bg' => $remSigned < 0 ? '#FEE2E2' : '#F1F5F9', 'ico_color' => $remSigned < 0 ? '#DC2626' : '#475569', 'pill' => $remSigned < 0 ? 'red' : 'neutral'];
            $paymentInfoRows[] = ['label' => 'Payment Source', 'value' => $expense->payment_source ?: 'Cash', 'icon' => 'fa-solid fa-building-columns', 'ico_bg' => '#DCFCE7', 'ico_color' => '#15803D', 'pill' => 'mint'];
            $paymentInfoRows[] = ['label' => 'Payment Date', 'value' => $paymentDateLabel, 'icon' => 'fa-solid fa-calendar', 'ico_bg' => '#E0F2FE', 'ico_color' => '#0284C7', 'pill' => 'neutral'];
            $paymentInfoRows[] = ['label' => 'Payment Status', 'type' => 'status', 'icon' => 'fa-solid fa-shield-halved', 'ico_bg' => '#DBEAFE', 'ico_color' => '#1D4ED8'];
            $paymentInfoRows[] = ['label' => 'Payment Reference', 'value' => $paymentRefValue, 'icon' => 'fa-solid fa-hashtag', 'ico_bg' => '#F1F5F9', 'ico_color' => '#334155', 'pill' => 'neutral'];
        }

        // Exact Top KPI Card Mapping Matching 5 Payment Details Reference PNGs
        $kpiCards = [];
        if ($category === 'credit_card_payments') {
            $cardTitle = $m['card_name'] ?? $expense->payee_name ?? '-';
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines', 'bank' => null],
                ['label' => 'Payment Date', 'value' => !empty($m['payment_date']) ? \Carbon\Carbon::parse($m['payment_date'])->format('d-m-Y') : ($expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-'), 'icon' => 'fa-solid fa-calendar', 'bank' => null],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'fa-solid fa-calendar-check', 'bank' => null],
                ['label' => 'Card Bank Name', 'value' => $cardTitle, 'icon' => 'fa-solid fa-building-columns', 'bank' => $cardTitle],
            ];
        } elseif ($category === 'department_daily_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines', 'bank' => null],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-solid fa-calendar', 'bank' => null],
                ['label' => 'Cost Center', 'value' => $expense->cost_centre ?: '-', 'icon' => 'fa-solid fa-sitemap', 'bank' => null],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? '-', 'icon' => 'fa-solid fa-building-columns', 'bank' => null],
            ];
        } elseif ($category === 'home_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines', 'bank' => null],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-solid fa-calendar', 'bank' => null],
                ['label' => 'Expense Category', 'value' => $m['expense_type'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-cart-shopping', 'bank' => null],
                ['label' => 'Household Member', 'value' => $m['household_member'] ?? 'Family', 'icon' => 'fa-solid fa-users', 'bank' => null],
            ];
        } elseif ($category === 'office_expenses') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines', 'bank' => null],
                ['label' => 'Date', 'value' => $expense->expense_date ? $expense->expense_date->format('d-m-Y') : '-', 'icon' => 'fa-solid fa-calendar', 'bank' => null],
                ['label' => 'Expense Category', 'value' => $m['expense_category'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-chair', 'bank' => null],
                ['label' => 'Department Name', 'value' => $expense->department?->name ?? ($m['department'] ?? 'Admin'), 'icon' => 'fa-solid fa-users', 'bank' => null],
            ];
        } elseif ($category === 'utilities') {
            $kpiCards = [
                ['label' => 'Form ID', 'value' => $expense->voucher_no, 'icon' => 'fa-solid fa-file-lines', 'bank' => null],
                ['label' => 'Utility Type', 'value' => $m['utility_type'] ?? $expense->title ?? '-', 'icon' => 'fa-solid fa-fire-flame-curved', 'bank' => null],
                ['label' => 'Consumer / Account #.', 'value' => $m['consumer_number'] ?? '-', 'icon' => 'fa-solid fa-id-card', 'bank' => null],
                ['label' => 'Billing Month', 'value' => $m['billing_month'] ?? '-', 'icon' => 'fa-solid fa-calendar', 'bank' => null],
                ['label' => 'Due Date', 'value' => $expense->due_date ? $expense->due_date->format('d-m-Y') : '-', 'icon' => 'fa-solid fa-calendar-check', 'bank' => null],
            ];
        }

        $detailsHeading = match ($category) {
            'credit_card_payments' => 'Payment Details:',
            'utilities' => 'Utility Details:',
            default => 'Expense Details:',
        };

        $detailBodyText = trim((string) ($expense->description ?? ''));
        if ($detailBodyText === '') {
            if ($category === 'credit_card_payments') {
                $detailBodyText = 'Payment against Credit Card Bill (' . ($m['card_name'] ?? $expense->payee_name ?? 'Card') . ') for ' . ($expense->expense_date ? $expense->expense_date->format('F Y') : 'billing cycle') . '.';
            } elseif ($category === 'utilities') {
                $detailBodyText = ($m['utility_type'] ?? $expense->title) . ' bill settlement' . (!empty($m['billing_month']) ? ' for ' . $m['billing_month'] : '') . '.';
            } else {
                $detailBodyText = trim((string) ($expense->title . ($expense->payee_name ? ' — ' . $expense->payee_name : '')));
            }
        }

        $remarksText = trim((string) ($m['remarks'] ?? ''));
        if ($remarksText === '') {
            if ($isOverpaid) {
                $remarksText = 'Overpayment flagged: paid amount exceeds bill by PKR ' . number_format(abs($remSigned), 2) . ' (Remaining Balance: PKR ' . number_format($remSigned, 2) . ').';
            } elseif ($expense->status === 'paid') {
                $remarksText = 'Full payment recorded under ' . $meta['label'] . ' (' . $expense->voucher_no . ').';
            } else {
                $remarksText = 'Recorded under ' . $meta['label'] . ' (' . $expense->voucher_no . ').';
            }
        }
    @endphp

    <style>
        .exp-pi-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            column-gap: 12px;
            row-gap: 6px;
            padding: 4px 0;
            width: 100%;
        }
        @media (max-width: 1180px) {
            .exp-pi-list {
                grid-template-columns: 1fr;
            }
        }
        .exp-pi-row {
            display: grid;
            grid-template-columns: 128px 8px minmax(0, 1fr);
            align-items: center;
            gap: 2px;
            padding: 11px 2px;
            border-bottom: 1px solid #EEF2F7;
        }
        .exp-pi-row:last-child { border-bottom: none; }
        @media (min-width: 1181px) {
            .exp-pi-row:nth-last-child(2):nth-child(odd) {
                border-bottom: none;
            }
        }
        .exp-pi-k {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 11.2px;
            font-weight: 700;
            color: #334155;
            min-width: 0;
            white-space: nowrap;
        }
        .exp-pi-ico {
            width: 21px;
            height: 21px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 10.5px;
            flex-shrink: 0;
        }
        .exp-pi-c { font-weight: 800; color: #64748B; text-align: center; font-size: 11.5px; }
        .exp-pi-v { display: flex; align-items: center; justify-content: flex-start; min-width: 0; }
        .exp-pi-pill {
            display: inline-flex;
            align-items: center;
            padding: 3px 7px;
            border-radius: 6px;
            font-size: 11.2px;
            font-weight: 800;
            line-height: 1.25;
            border: 1.5px solid #CBD5E1;
            background: #F8FAFC;
            color: #0F172A;
            max-width: 100%;
            word-break: break-word;
        }
        .exp-pi-list .exp-badge {
            font-size: 11px;
            padding: 3px 8px;
            white-space: nowrap;
        }
        .exp-pi-pill.is-blue { background: #EFF6FF; border-color: #93C5FD; color: #0866D9; }
        .exp-pi-pill.is-green { background: #ECFDF5; border-color: #86EFAC; color: #15803D; }
        .exp-pi-pill.is-mint { background: #F0FDF4; border-color: #86EFAC; color: #065F46; }
        .exp-pi-pill.is-red { background: #FEF2F2; border-color: #FCA5A5; color: #DC2626; }
        .exp-desc-box {
            flex: 1 1 auto;
            border: 1.5px solid #93C5FD;
            border-radius: 10px;
            background: #F8FBFF;
            padding: 10px 13px;
            min-height: 46px;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
            box-shadow: inset 0 1px 2px rgba(21, 101, 192, 0.04);
        }
        .exp-desc-box.is-remarks {
            border-color: #CBD5E1;
            background: #FFFFFF;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }
        .exp-desc-title {
            font-size: 12.5px;
            font-weight: 800;
            color: #0866D9;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .exp-desc-group {
            flex: 1 1 0;
            display: flex;
            flex-direction: column;
        }
        .exp-desc-group.is-remarks .exp-desc-title { color: #D97706; }
        .exp-desc-text { font-size: 13px; font-weight: 600; color: #0F172A; line-height: 1.55; word-break: break-word; }
        .exp-attachment-thumb { overflow: hidden !important; }
    </style>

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
                        <x-master-icon type="expenses" />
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
                            <div class="exp-wave-kpi-val" style="font-size:16.5px;color:var(--cat-text);margin-top:2px;display:flex;align-items:center;justify-content:center;gap:7px;">
                                @if(!empty($kc['bank']))
                                    @include('expenses_module.partials.bank_logo', ['bankName' => $kc['bank']])
                                @endif
                                <span>{{ $kc['value'] }}</span>
                            </div>
                        </div>
                        <svg class="exp-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-wave)"/>
                            <path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-wave2)" fill-opacity="0.7"/>
                        </svg>
                    </div>
                @endforeach
            </div>

            {{-- 3. SEPARATE SIDE-BY-SIDE CARDS: PAYMENT INFORMATION & DESCRIPTION & DETAILS (1 Row) --}}
            <div class="exp-detail-grid" style="margin-bottom:18px;">
                {{-- Card 1: Payment Information --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:215px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-credit-card"></i>
                                </span>
                                <span>Payment Information</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="padding:18px 16px;display:flex;align-items:center;flex:1 1 auto;">
                        <div class="exp-pi-list">
                            @foreach($paymentInfoRows as $row)
                                <div class="exp-pi-row">
                                    <span class="exp-pi-k">
                                        <span class="exp-pi-ico" style="background:{{ $row['ico_bg'] }};color:{{ $row['ico_color'] }};" aria-hidden="true">
                                            <i class="{{ $row['icon'] }}"></i>
                                        </span>
                                        <span>{{ $row['label'] }}</span>
                                    </span>
                                    <span class="exp-pi-c">:</span>
                                    <span class="exp-pi-v">
                                        @if(($row['type'] ?? 'text') === 'status')
                                            <span style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                                                @if($expense->status === 'paid')
                                                    <span class="exp-badge exp-badge-paid"><i class="fa-solid fa-circle-check"></i> Paid</span>
                                                @elseif($expense->status === 'cancelled')
                                                    <span class="exp-badge exp-badge-cancelled"><i class="fa-solid fa-ban"></i> Cancelled</span>
                                                @elseif($isOverdue)
                                                    <span class="exp-badge exp-badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overdue</span>
                                                @elseif($isPartial)
                                                    <span class="exp-badge exp-badge-partial"><i class="fa-solid fa-circle-half-stroke"></i> Partially Paid</span>
                                                @else
                                                    <span class="exp-badge exp-badge-pending"><i class="fa-solid fa-clock"></i> Pending</span>
                                                @endif
                                                @if($isOverpaid)
                                                    <span class="exp-badge exp-badge-overdue"><i class="fa-solid fa-triangle-exclamation"></i> Overpaid</span>
                                                @endif
                                            </span>
                                        @else
                                            <span class="exp-pi-pill {{ !empty($row['pill']) ? 'is-' . $row['pill'] : '' }}">{{ $row['value'] }}</span>
                                        @endif
                                    </span>
                                </div>
                            @endforeach

                            @if($isOverpaid)
                                <div style="margin-top:8px;padding:10px 12px;border-radius:9px;background:#FEF2F2;border:1px solid #FCA5A5;color:#B91C1C;font-size:12.5px;font-weight:700;">
                                    <i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i> Overpayment Flagged: Paid exceeds bill by PKR {{ number_format(abs($remSigned), 2) }} (Remaining Balance: PKR {{ number_format($remSigned, 2) }})
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Card 2: Description & Details (Inner Framed Boxes Matching Tender Details) --}}
                <div class="exp-lock-card">
                    <div class="exp-lock-strip">
                        <div class="exp-lock-tab-group">
                            <div class="exp-lock-tab is-themed" style="min-width:215px;">
                                <span class="exp-lock-tab-ico" aria-hidden="true">
                                    <i class="fa-solid fa-file-lines"></i>
                                </span>
                                <span>Description &amp; Details</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="padding:14px 16px;display:flex;flex-direction:column;gap:10px;flex:1 1 auto;">
                        <div class="exp-desc-group">
                            <div class="exp-desc-title">
                                <i class="fa-solid fa-align-left"></i>
                                <span>{{ rtrim($detailsHeading, ':') }}:</span>
                            </div>
                            <div class="exp-desc-box">
                                <div class="exp-desc-text" style="white-space:pre-line;">{{ $detailBodyText }}</div>
                            </div>
                        </div>
                        <div class="exp-desc-group is-remarks">
                            <div class="exp-desc-title">
                                <i class="fa-solid fa-comment-dots"></i>
                                <span>Remarks:</span>
                            </div>
                            <div class="exp-desc-box is-remarks">
                                <div class="exp-desc-text" style="color:#334155;white-space:pre-line;">{{ $remarksText }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="exp-detail-grid">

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
                                    <div class="exp-kv-colon-list" style="gap:5px;">
                                        <div class="exp-kv-colon-row" style="grid-template-columns:86px 10px minmax(0,1fr);font-size:13px;"><span class="k">File Name</span><span class="c">:</span><span class="v">{{ $attachmentInfo['file_name'] }}</span></div>
                                        <div class="exp-kv-colon-row" style="grid-template-columns:86px 10px minmax(0,1fr);font-size:13px;"><span class="k">File Type</span><span class="c">:</span><span class="v">{{ strtoupper($attachmentInfo['extension']) }}</span></div>
                                        <div class="exp-kv-colon-row" style="grid-template-columns:86px 10px minmax(0,1fr);font-size:13px;"><span class="k">File Size</span><span class="c">:</span><span class="v">{{ $attachmentInfo['size_label'] }}</span></div>
                                    </div>
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:11px;">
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
                                    <i class="fa-solid fa-file-circle-plus" style="font-size:32px;color:var(--cat-accent);"></i>
                                </div>
                                <div style="flex:1 1 200px;min-width:0;">
                                    <div style="font-size:13.5px;font-weight:800;color:#111827;">No file attached yet</div>
                                    <div style="font-size:12px;color:#475569;margin-top:2px;">Upload a scanned voucher, receipt, or PDF attachment below, or print the system voucher.</div>
                                    @if($canEdit ?? false)
                                        <form action="{{ route('expenses.module.attachment.upload', [$category, $expense->id]) }}" method="POST" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin-top:9px;">
                                            @csrf
                                            <input type="file" name="receipt_file" accept=".pdf,.jpg,.jpeg,.png,.webp" required class="exp-input" style="flex:1 1 180px;height:32px;padding:4px 8px;font-size:12px;">
                                            <button type="submit" class="exp-btn-primary exp-btn-sm">
                                                <i class="fa-solid fa-upload"></i><span>Upload File</span>
                                            </button>
                                        </form>
                                    @endif
                                    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-top:9px;">
                                        <a href="{{ route('expenses.module.print', [$category, $expense->id]) }}" target="_blank" class="exp-btn-outline exp-btn-sm" style="border-color:var(--cat-border);color:var(--cat-text);">
                                            <i class="fa-solid fa-print"></i><span>Print System Voucher</span>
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
                                    <i class="fa-solid fa-circle-check"></i>
                                </span>
                                <span>Record Status</span>
                            </div>
                            <svg class="exp-lock-cap is-themed" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="dcc-card-body" style="display:flex;align-items:center;flex:1;">
                        @if($expense->is_frozen || $expense->status === 'paid')
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:18px 20px;border-radius:11px;background:#ECFDF5;border:1.5px solid #86EFAC;">
                                <div style="display:flex;align-items:center;gap:14px;">
                                    <div style="width:46px;height:46px;border-radius:999px;background:#16A34A;color:#FFFFFF;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:21px;">
                                        <i class="fa-solid fa-check"></i>
                                    </div>
                                    <div>
                                        <div style="font-size:20px;font-weight:800;color:#111827;line-height:1.2;">Payment Completed</div>
                                        <div style="font-size:13px;font-weight:700;color:#111827;margin-top:4px;">This record is marked as Paid{{ $expense->is_frozen ? ' and Frozen' : '' }}.</div>
                                    </div>
                                </div>
                                <div style="border-left:1.5px solid #CBD5E1;padding-left:18px;display:flex;flex-direction:column;align-items:center;gap:4px;color:var(--cat-accent);">
                                    <i class="fa-solid fa-lock" style="font-size:24px;"></i>
                                    <span style="font-size:12.5px;font-weight:800;color:#111827;">{{ $expense->is_frozen ? 'Frozen' : 'Paid' }}</span>
                                </div>
                            </div>
                        @elseif($expense->status === 'cancelled')
                            <div style="width:100%;padding:16px 18px;border-radius:11px;background:#FFF1F2;border:1.5px solid #FECDD3;">
                                <div style="font-size:19px;font-weight:800;color:#111827;"><i class="fa-solid fa-ban" style="margin-right:6px;color:#BE123C;"></i>Record Cancelled</div>
                                <div style="font-size:13px;font-weight:700;color:#111827;margin-top:4px;">Reason: {{ $expense->cancellation_reason ?: 'Cancelled with reversal entry' }}</div>
                            </div>
                        @else
                            <div style="width:100%;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:18px 20px;border-radius:11px;background:#FFFBEB;border:1.5px solid #FCD34D;">
                                <div>
                                    <div style="font-size:19px;font-weight:800;color:#111827;">{{ $isOverdue ? 'Payment Overdue' : ($isPartial ? 'Partially Paid (' . $expense->settled_percentage . '%)' : 'Payment Pending') }}</div>
                                    <div style="font-size:13px;font-weight:700;color:#111827;margin-top:4px;">Remaining Balance: PKR {{ number_format($expense->pending_amount_value, 2) }}</div>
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
                    @if(!empty($canDelete))
                        @if(!empty($isAdmin))
                            <form id="del-show-exp-{{ $expense->id }}" action="{{ route('expenses.module.destroy', [$category, $expense->id]) }}" method="POST" style="margin:0;display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                        class="exp-btn-danger-outline"
                                        onclick="const f=document.getElementById('del-show-exp-{{ $expense->id }}'); if (typeof window.openConfirmDeleteModal === 'function') { window.openConfirmDeleteModal('Are you sure you want to permanently delete {{ addslashes($expense->voucher_no) }}?', () => f.submit()); } else if (confirm('Delete {{ addslashes($expense->voucher_no) }}?')) { f.submit(); }">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Delete Permanently</span>
                                </button>
                            </form>
                        @elseif($expense->status !== 'cancelled')
                            @if($expense->status === 'paid' || $expense->paid_amount_value > 0 || $expense->is_frozen)
                                <button type="button" class="exp-btn-danger-outline" @click="cancelModalOpen = true">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Delete / Reverse</span>
                                </button>
                            @else
                                <form id="del-show-exp-{{ $expense->id }}" action="{{ route('expenses.module.destroy', [$category, $expense->id]) }}" method="POST" style="margin:0;display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button"
                                            class="exp-btn-danger-outline"
                                            onclick="const f=document.getElementById('del-show-exp-{{ $expense->id }}'); if (typeof window.openConfirmDeleteModal === 'function') { window.openConfirmDeleteModal('Are you sure you want to delete {{ addslashes($expense->voucher_no) }}?', () => f.submit()); } else if (confirm('Delete {{ addslashes($expense->voucher_no) }}?')) { f.submit(); }">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            @endif
                        @endif
                    @endif
                </div>
                <a href="{{ route('expenses.module.category', $category) }}" class="exp-btn-primary">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>Back to List</span>
                </a>
            </div>

        </div>

        {{-- Audited Cancellation / Reversal Modal for Paid/Frozen Delete --}}
        <div x-show="cancelModalOpen" x-cloak x-transition.opacity class="exp-modal-overlay" @click.self="cancelModalOpen = false">
            <div class="exp-modal exp-modal-sm exp-theme-{{ $category }}" x-transition>
                <form method="POST" action="{{ route('expenses.module.cancel', [$category, $expense->id]) }}">
                    @csrf
                    <div class="exp-modal-head" style="background:linear-gradient(135deg,#7F1D1D 0%,#DC2626 100%);">
                        <h3 class="exp-modal-title">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Cancel &amp; Reverse Record ({{ $expense->voucher_no }})</span>
                        </h3>
                        <button type="button" class="exp-modal-close" @click="cancelModalOpen = false">&times;</button>
                    </div>
                    <div class="exp-modal-body">
                        <p style="margin:0 0 12px;font-size:13px;color:#334155;line-height:1.5;">
                            This record is settled/frozen. Deleting it records an audited cancellation &amp; reversal entry in Cash Flow. Enter reason:
                        </p>
                        <label class="exp-label" style="display:block;margin-bottom:4px;">Reason <span class="req">*</span></label>
                        <textarea name="cancellation_reason" rows="3" required minlength="3" class="exp-textarea" placeholder="Enter reason for deleting / reversing..."></textarea>
                    </div>
                    <div class="exp-modal-foot">
                        <button type="button" class="exp-btn-outline" @click="cancelModalOpen = false">Cancel</button>
                        <button type="submit" class="exp-btn-primary" style="background:#DC2626;border-color:#B91C1C;">
                            <i class="fa-solid fa-trash-can"></i>
                            <span>Confirm Delete / Reverse</span>
                        </button>
                    </div>
                </form>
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
