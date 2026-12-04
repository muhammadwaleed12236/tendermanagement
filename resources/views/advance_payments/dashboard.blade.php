<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Advance Payment Dashboard',
                'pageSubtitle' => 'Live overview of customer advance balances, daily recoveries, and active departmental accounts.'
            ])

            <!-- 1. Quick Actions Card -->
            <div class="adv-card">
                <div class="adv-card-light-head">
                    <div style="font-size: 0.92rem; font-weight: 800; color: #0e2443;">Quick Actions</div>
                    <div style="font-size: 0.78rem; color: #64748b; font-weight: 600;">Direct shortcuts to register entries, recovery payments &amp; statements</div>
                </div>
                <div class="adv-card-body">
                    <div class="adv-quick-actions">
                        <a href="{{ route('advance-payments.register') }}#tx-form" class="adv-btn adv-btn-primary">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                            New Advance Transaction
                        </a>
                        <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-navy">
                            View Advance Register
                        </a>
                        <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-emerald">
                            Receive Payment
                        </a>
                        <a href="{{ route('advance-payments.ledger') }}" class="adv-btn adv-btn-amber">
                            View Ledger
                        </a>
                        <a href="{{ route('advance-payments.register') }}#tx-history" class="adv-btn adv-btn-outline">
                            Transaction History
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. Four Main KPI Summary Cards -->
            <div class="adv-kpi-grid">
                <div class="adv-kpi-card adv-dash-kpi-card adv-kpi-navy">
                    <div>
                        <div class="adv-kpi-label">Total Outstanding</div>
                        <div class="adv-kpi-value">PKR {{ number_format($stats['totalOutstanding'], 2) }}</div>
                        <div class="adv-kpi-sub">Net Debit minus Credit balance</div>
                    </div>
                    <div class="adv-kpi-icon" style="background: #ebf0f6; color: #0e2443;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                    </div>
                </div>

                <div class="adv-kpi-card adv-dash-kpi-card adv-kpi-emerald">
                    <div>
                        <div class="adv-kpi-label">Today's Recovery</div>
                        <div class="adv-kpi-value" style="color: #065f46;">PKR {{ number_format($stats['todaysRecovery'], 2) }}</div>
                        <div class="adv-kpi-sub">{{ $stats['todaysRecoveryCount'] }} recovery {{ \Illuminate\Support\Str::plural('entry', $stats['todaysRecoveryCount']) }} today</div>
                    </div>
                    <div class="adv-kpi-icon" style="background: #dcfce7; color: #059669;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>

                <div class="adv-kpi-card adv-dash-kpi-card adv-kpi-blue">
                    <div>
                        <div class="adv-kpi-label">Total Customers</div>
                        <div class="adv-kpi-value">{{ $stats['totalCustomers'] }}</div>
                        <div class="adv-kpi-sub">Customers with advance activity</div>
                    </div>
                    <div class="adv-kpi-icon" style="background: #e8f1ff; color: #1f62d6;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>

                <div class="adv-kpi-card adv-dash-kpi-card adv-kpi-indigo">
                    <div>
                        <div class="adv-kpi-label">Total Departments</div>
                        <div class="adv-kpi-value">{{ $stats['totalDepartments'] }}</div>
                        <div class="adv-kpi-sub">Represented master departments</div>
                    </div>
                    <div class="adv-kpi-icon" style="background: #ede9fe; color: #5b21b6;">
                        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                </div>
            </div>

            <!-- 3. Customer Balances & Recent Transactions -->
            <div class="adv-dash-grid">
                <!-- Customer Outstanding Balances -->
                <div class="adv-card">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">Customer-Wise Advance Balances</div>
                        <a href="{{ route('advance-payments.ledger') }}" style="color: #93c5fd; font-size: 0.78rem; font-weight: 700; text-decoration: none;">Open Ledger &rarr;</a>
                    </div>
                    <div class="adv-table-wrap">
                        <table class="adv-table adv-table-compact">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Department</th>
                                    <th style="text-align: right;">Debit</th>
                                    <th style="text-align: right;">Credit</th>
                                    <th style="text-align: right;">Outstanding</th>
                                    <th style="text-align: right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customerBalances as $row)
                                    <tr>
                                        <td style="font-weight: 700; color: #0e2443;">{{ $row['profile']['name'] }}</td>
                                        <td style="font-size: 0.8rem; color: #5b6b82;">{{ $row['profile']['department'] }}</td>
                                        <td style="text-align: right;" class="adv-debit">PKR {{ number_format($row['total_debit'], 2) }}</td>
                                        <td style="text-align: right;" class="adv-credit">PKR {{ number_format($row['total_credit'], 2) }}</td>
                                        <td style="text-align: right;" class="adv-balance">PKR {{ number_format($row['balance'], 2) }}</td>
                                        <td style="text-align: right; white-space: nowrap;">
                                            <a href="{{ route('advance-payments.ledger', ['customer_id' => $row['profile']['id']]) }}" class="adv-btn-edit-sm" style="text-decoration: none; display: inline-flex; align-items: center;">Ledger</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" style="text-align: center; padding: 36px 16px; color: #64748b;">
                                            No advance transactions recorded yet. Use <strong>New Advance Transaction</strong> to record the first entry.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recent Advance Transactions -->
                <div class="adv-card">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">Recent Advance Transactions</div>
                        <a href="{{ route('advance-payments.register') }}#tx-history" style="color: #93c5fd; font-size: 0.78rem; font-weight: 700; text-decoration: none;">Full History &rarr;</a>
                    </div>
                    <div class="adv-table-wrap">
                        <table class="adv-table adv-table-compact">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Customer</th>
                                    <th>Description</th>
                                    <th style="text-align: right;">Amount (PKR)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions as $tx)
                                    <tr>
                                        <td style="white-space: nowrap; font-size: 0.8rem;">{{ $tx->transaction_date->format('d-M-Y') }}</td>
                                        <td style="font-weight: 700;">{{ $tx->department?->name ?? '-' }}</td>
                                        <td style="max-width: 240px; color: #475569;">{{ \Illuminate\Support\Str::limit($tx->description, 52) }}</td>
                                        <td style="text-align: right; white-space: nowrap;" class="{{ $tx->isDebit() ? 'adv-debit' : 'adv-credit' }}">
                                            {{ $tx->isDebit() ? '+' : '-' }} PKR {{ number_format((float) $tx->amount, 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" style="text-align: center; padding: 36px 16px; color: #64748b;">
                                            Recent transaction activity will appear here automatically.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
