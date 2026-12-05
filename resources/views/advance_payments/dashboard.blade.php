<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Advance Payment Dashboard',
                'pageSubtitle' => 'Live overview of customer advance balances, daily recoveries, and active departmental accounts.'
            ])

            <div class="adv-module-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main-content">
                    <!-- 1. Quick Actions Card -->
                    @include('advance_payments._quick_actions')

                    <!-- 2. Four Main KPI Summary Cards (Tender Details 3D Card Design) -->
                    <div class="adv-kpi-grid">
                        <!-- Card 1: Total Outstanding -->
                        <div class="stat-card-3d-wrap">
                            <div class="stat-card-3d stat-card-vertical stat-card-navy">
                                <div class="stat-candy-icon candy-icon-navy">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                </div>
                                <div style="width: 100%;">
                                    <span class="stat-card-label">TOTAL OUTSTANDING</span>
                                    <div class="stat-card-value">PKR {{ number_format($stats['totalOutstanding'], 2) }}</div>
                                    <div class="stat-card-sub">Net Debit minus Credit balance</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 2: Today's Recovery -->
                        <div class="stat-card-3d-wrap">
                            <div class="stat-card-3d stat-card-vertical stat-card-green">
                                <div class="stat-candy-icon candy-icon-green">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div style="width: 100%;">
                                    <span class="stat-card-label">TODAY'S RECOVERY</span>
                                    <div class="stat-card-value">PKR {{ number_format($stats['todaysRecovery'], 2) }}</div>
                                    <div class="stat-card-sub">{{ $stats['todaysRecoveryCount'] }} recovery {{ \Illuminate\Support\Str::plural('entry', $stats['todaysRecoveryCount']) }} today</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 3: Total Customers -->
                        <div class="stat-card-3d-wrap">
                            <div class="stat-card-3d stat-card-vertical stat-card-blue">
                                <div class="stat-candy-icon candy-icon-blue">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                </div>
                                <div style="width: 100%;">
                                    <span class="stat-card-label">TOTAL CUSTOMERS</span>
                                    <div class="stat-card-value">{{ $stats['totalCustomers'] }}</div>
                                    <div class="stat-card-sub">Customers with advance activity</div>
                                </div>
                            </div>
                        </div>

                        <!-- Card 4: Total Departments -->
                        <div class="stat-card-3d-wrap">
                            <div class="stat-card-3d stat-card-vertical stat-card-cyan">
                                <div class="stat-candy-icon candy-icon-cyan">
                                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.1" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                </div>
                                <div style="width: 100%;">
                                    <span class="stat-card-label">TOTAL DEPARTMENTS</span>
                                    <div class="stat-card-value">{{ $stats['totalDepartments'] }}</div>
                                    <div class="stat-card-sub">Represented master departments</div>
                                </div>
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
                        <a href="{{ route('advance-payments.history') }}" style="color: #93c5fd; font-size: 0.78rem; font-weight: 700; text-decoration: none;">Full History &rarr;</a>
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
        </div>
    </div>
</x-app-layout>
