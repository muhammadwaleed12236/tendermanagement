<x-app-layout>
    @php
        $queryArr = [
            'report_type' => $reportType,
            'account_id' => $selectedAccount?->id,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
        ];
        $exportUrl = route('banks.reports.export', array_filter($queryArr, fn($v) => $v !== null && $v !== ''));
        $accountBadge = $selectedAccount
            ? ($selectedAccount->bank_name . ' – ' . $selectedAccount->account_title)
            : 'All Accounts & Vaults';
    @endphp

    <div class="bnk-shell">
        <div class="bnk-container">

            <div class="no-print">
                @include('finance.banks.partials.header_tabs', [
                    'pageTitle' => 'Bank Accounts & Vaults',
                    'pageSubtitle' => 'Account statements, cash books, funds transfer reports, monthly summaries & closing balances',
                    'activeTab' => 'reports',
                    'isUnlocked' => $isUnlocked,
                    'unlockRemaining' => $unlockRemaining,
                ])
            </div>

            {{-- LOCKED CURVED-TAB REPORTS CONTAINER --}}
            <div class="bnk-lock-card">
                <div class="bnk-lock-strip no-print">
                    <div class="bnk-tab-group">
                        <div class="bnk-section-tab" style="min-width:210px;">
                            <span class="bnk-tab-ico"><i class="fa-solid fa-chart-column"></i></span>
                            <span>Reports</span>
                        </div>
                        <svg class="bnk-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div class="bnk-strip-right">
                        <span class="bnk-badge" style="background:#EFF6FF;color:#0052B4;border-color:#9DC0EC;">{{ $accountBadge }}</span>
                    </div>
                </div>

                <div style="padding:16px 18px;" class="bnk-split-reports">
                    {{-- Left 8-Report Menu --}}
                    <div class="bnk-lock-card no-print" style="border-width:1.5px;padding:8px;gap:4px;">
                        @php
                            $menuItems = [
                                'bank_vault_overview' => ['Bank & Vault Reports', 'fa-solid fa-file-invoice'],
                                'account_ledger' => ['Account Ledger (Statement)', 'fa-solid fa-book-open'],
                                'cash_book' => ['Cash Book (Vault)', 'fa-solid fa-vault'],
                                'bank_statement' => ['Bank Statement', 'fa-solid fa-building-columns'],
                                'funds_transfer' => ['Funds Transfer Report', 'fa-solid fa-right-left'],
                                'daily_transactions' => ['Daily Transactions Report', 'fa-solid fa-calendar-day'],
                                'monthly_summary' => ['Monthly Summary', 'fa-solid fa-chart-bar'],
                                'closing_balance' => ['Closing Balance Report', 'fa-solid fa-scale-balanced'],
                            ];
                        @endphp
                        @foreach($menuItems as $rKey => [$rLabel, $rIco])
                            <a href="{{ route('banks.reports', array_merge($queryArr, ['report_type' => $rKey])) }}"
                               style="display:flex;align-items:center;gap:9px;padding:9px 11px;border-radius:9px;font-size:12.5px;font-weight:700;text-decoration:none;{{ $reportType === $rKey ? 'background:linear-gradient(90deg,#0052B4,#0866D9);color:#FFFFFF;' : 'color:#0B2863;background:transparent;' }}">
                                <i class="{{ $rIco }}" style="width:16px;text-align:center;"></i>
                                <span>{{ $rLabel }}</span>
                            </a>
                        @endforeach
                    </div>

                    {{-- Right Filters + 5 KPI Cards + Ledger Table --}}
                    <div style="display:flex;flex-direction:column;gap:14px;min-width:0;">

                        {{-- Filters --}}
                        <form method="GET" action="{{ route('banks.reports') }}" class="bnk-lock-card no-print" style="border-width:1.5px;padding:14px 16px;gap:12px;">
                            <div style="font-size:13.5px;font-weight:800;color:#0B2863;display:flex;align-items:center;gap:7px;">
                                <i class="fa-solid fa-filter" style="color:#0052B4;"></i>
                                <span>Report Filters</span>
                            </div>
                            <div style="display:grid;grid-template-columns:1.2fr 1.4fr 160px 160px;gap:10px;" class="bnk-rep-filter-grid">
                                <div>
                                    <label class="bnk-form-lbl" style="display:block;margin-bottom:4px;font-size:11.5px;">Report Type <span style="color:#DC2626;">*</span></label>
                                    <select name="report_type" class="bnk-select">
                                        @foreach($reportTypes as $rk => $rl)
                                            <option value="{{ $rk }}" {{ $reportType === $rk ? 'selected' : '' }}>{{ $rl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="bnk-form-lbl" style="display:block;margin-bottom:4px;font-size:11.5px;">Account / Vault <span style="color:#DC2626;">*</span></label>
                                    <select name="account_id" class="bnk-select">
                                        <option value="">All Accounts &amp; Vaults</option>
                                        @foreach($allAccounts as $acc)
                                            <option value="{{ $acc->id }}" {{ $selectedAccount && $selectedAccount->id === $acc->id ? 'selected' : '' }}>
                                                {{ $acc->bank_name }} &ndash; {{ $acc->account_title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="bnk-form-lbl" style="display:block;margin-bottom:4px;font-size:11.5px;">From Date <span style="color:#DC2626;">*</span></label>
                                    <input type="date" name="date_from" value="{{ $dateFrom }}" required class="bnk-input">
                                </div>
                                <div>
                                    <label class="bnk-form-lbl" style="display:block;margin-bottom:4px;font-size:11.5px;">To Date <span style="color:#DC2626;">*</span></label>
                                    <input type="date" name="date_to" value="{{ $dateTo }}" required class="bnk-input">
                                </div>
                            </div>
                            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding-top:4px;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <button type="submit" class="bnk-btn bnk-btn-blue">
                                        <i class="fa-solid fa-magnifying-glass"></i><span>Generate Report</span>
                                    </button>
                                    <a href="{{ route('banks.reports') }}" class="bnk-btn bnk-btn-outline">
                                        <i class="fa-solid fa-rotate-left"></i><span>Reset</span>
                                    </a>
                                </div>
                                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                    <a href="{{ $exportUrl }}" class="bnk-btn bnk-btn-green">
                                        <i class="fa-solid fa-file-excel"></i><span>Export Excel</span>
                                    </a>
                                    <button type="button" onclick="window.print()" class="bnk-btn bnk-btn-red">
                                        <i class="fa-solid fa-file-pdf"></i><span>Export PDF</span>
                                    </button>
                                    <button type="button" onclick="window.print()" class="bnk-btn bnk-btn-blue">
                                        <i class="fa-solid fa-print"></i><span>Print</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        {{-- 5 Summary KPI Cards --}}
                        <div class="bnk-kpi-5">
                            <div class="bnk-wave-kpi kpi-blue">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-building-columns"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Opening Balance</div>
                                    <div class="bnk-wave-val">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($openingBalance, 2) : 'Rs. ********' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-green">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-circle-arrow-down"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Total Deposits</div>
                                    <div class="bnk-wave-val" style="color:#15803D;">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($totalDeposits, 2) : 'Rs. ********' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-red">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-arrow-trend-up"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Total Withdrawals</div>
                                    <div class="bnk-wave-val" style="color:#B91C1C;">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($totalWithdrawals, 2) : 'Rs. ********' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-purple">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-right-left"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Total Transfers</div>
                                    <div class="bnk-wave-val" style="color:#6D28D9;">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($totalTransfers, 2) : 'Rs. ********' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>

                            <div class="bnk-wave-kpi kpi-blue">
                                <div class="bnk-wave-ico"><i class="fa-solid fa-coins"></i></div>
                                <div class="bnk-wave-body">
                                    <div class="bnk-wave-lbl">Closing Balance</div>
                                    <div class="bnk-wave-val">
                                        <span>{{ $isUnlocked ? 'Rs. ' . number_format($closingBalance, 2) : 'Rs. ********' }}</span>
                                        @if(!$isUnlocked)<button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>@endif
                                    </div>
                                </div>
                                <svg class="bnk-wave-svg" viewBox="0 0 300 30" preserveAspectRatio="none"><path d="M0,18 C70,4 140,28 220,12 C255,5 280,10 300,15 L300,30 L0,30 Z" fill="var(--kw-w1)"/><path d="M0,24 C85,12 165,30 245,16 C272,11 288,16 300,20 L300,30 L0,30 Z" fill="var(--kw-w2)" fill-opacity="0.7"/></svg>
                            </div>
                        </div>

                        {{-- Ledger Table Card --}}
                        <div class="bnk-lock-card" style="border-width:1.5px;">
                            <div class="bnk-lock-strip" style="min-height:44px;">
                                <div class="bnk-tab-group">
                                    <div class="bnk-section-tab" style="min-width:250px;">
                                        <span class="bnk-tab-ico"><i class="fa-solid fa-book-open"></i></span>
                                        <span>{{ $reportTitle }}</span>
                                    </div>
                                    <svg class="bnk-curved-cap" style="min-height:44px;" viewBox="0 0 34 48" preserveAspectRatio="none"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                                <div class="bnk-strip-right">
                                    <span class="bnk-badge" style="background:#FFFFFF;color:#0B2863;border-color:#9DC0EC;">{{ $accountBadge }}</span>
                                </div>
                            </div>

                            <div class="bnk-table-wrap">
                                <div class="bnk-table-outer">
                                    <table class="bnk-table">
                                        <thead>
                                            <tr>
                                                <th style="white-space:nowrap;">Sr. No.</th>
                                                <th>Date</th>
                                                <th>Reference No.</th>
                                                @if(!$selectedAccount)
                                                    <th>Account / Vault</th>
                                                @endif
                                                <th>Description</th>
                                                <th>Deposit (Rs.)</th>
                                                <th>Withdrawal (Rs.)</th>
                                                <th>Balance (Rs.)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="font-weight:700;">01</td>
                                                <td style="white-space:nowrap;">{{ \Carbon\Carbon::parse($dateFrom)->format('d-m-Y') }}</td>
                                                <td style="font-family:monospace !important;font-weight:700;">OPENING</td>
                                                @if(!$selectedAccount)
                                                    <td>All Selected</td>
                                                @endif
                                                <td style="font-weight:700;">Opening Balance</td>
                                                <td>&mdash;</td>
                                                <td>&mdash;</td>
                                                <td style="font-weight:800;color:#0B2863;">
                                                    @if($isUnlocked)
                                                        Rs. {{ number_format($openingBalance, 2) }}
                                                    @else
                                                        Rs. ******** <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>
                                                    @endif
                                                </td>
                                            </tr>
                                            @forelse($rows as $i => $row)
                                                <tr>
                                                    <td style="font-weight:700;">{{ str_pad((string) ($i + 2), 2, '0', STR_PAD_LEFT) }}</td>
                                                    <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                                    <td style="font-family:monospace !important;font-weight:700;">{{ $row['reference_no'] }}</td>
                                                    @if(!$selectedAccount)
                                                        <td style="font-weight:600;">{{ $row['account_label'] }}</td>
                                                    @endif
                                                    <td>{{ $row['description'] }}</td>
                                                    <td style="color:#15803D;font-weight:700;">
                                                        @if($row['deposit'] > 0)
                                                            {{ $isUnlocked ? 'Rs. ' . number_format($row['deposit'], 2) : 'Rs. ********' }}
                                                        @else
                                                            &mdash;
                                                        @endif
                                                    </td>
                                                    <td style="color:#B91C1C;font-weight:700;">
                                                        @if($row['withdrawal'] > 0)
                                                            {{ $isUnlocked ? 'Rs. ' . number_format($row['withdrawal'], 2) : 'Rs. ********' }}
                                                        @else
                                                            &mdash;
                                                        @endif
                                                    </td>
                                                    <td style="font-weight:800;color:#0B2863;">
                                                        @if($isUnlocked)
                                                            Rs. {{ number_format($row['balance'], 2) }}
                                                        @else
                                                            Rs. ******** <button type="button" onclick="openUnlockBalanceModal()" class="bnk-eye-btn no-print"><i class="fa-regular fa-eye-slash"></i></button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="{{ $selectedAccount ? 7 : 8 }}" style="padding:24px;color:#64748B;">No transactions in the selected period ({{ \Carbon\Carbon::parse($dateFrom)->format('d-m-Y') }} to {{ \Carbon\Carbon::parse($dateTo)->format('d-m-Y') }}).</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="{{ $selectedAccount ? 4 : 5 }}" style="text-align:right;background:#0052B4;color:#FFFFFF;padding-right:16px;">Total</td>
                                                <td style="background:#DCFCE7;color:#14532D;">{{ $isUnlocked ? 'Rs. ' . number_format($totalDeposits, 2) : 'Rs. ********' }}</td>
                                                <td style="background:#FEE2E2;color:#991B1B;">{{ $isUnlocked ? 'Rs. ' . number_format($totalWithdrawals, 2) : 'Rs. ********' }}</td>
                                                <td style="background:#DBEAFE;color:#0B2863;">{{ $isUnlocked ? 'Rs. ' . number_format($closingBalance, 2) : 'Rs. ********' }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <style>
        @media (max-width: 900px) { .bnk-rep-filter-grid { grid-template-columns: 1fr !important; } }
    </style>
</x-app-layout>
