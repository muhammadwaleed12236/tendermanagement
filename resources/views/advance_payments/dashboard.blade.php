<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    {{-- Top 4 Executive KPI Cards (PDF 1 Figure 1 & Advance Payment Dashboard with Contact Numbers.png) --}}
                    <div class="adv-kpi-grid">
                        <div class="adv-kpi-card adv-kpi-blue">
                            <div class="adv-kpi-icon">
                                <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                            </div>
                            <div>
                                <div class="adv-kpi-lbl">Total Outstanding</div>
                                <div class="adv-kpi-val">PKR {{ number_format($stats['totalOutstanding'], 2) }}</div>
                                <div class="adv-kpi-sub">Net Debit minus Credit balance</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-green">
                            <div class="adv-kpi-icon">
                                <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <div class="adv-kpi-lbl">Today's Recovery</div>
                                <div class="adv-kpi-val">PKR {{ number_format($stats['todaysRecovery'], 2) }}</div>
                                <div class="adv-kpi-sub">{{ $stats['todaysRecoveryCount'] }} recovery {{ \Illuminate\Support\Str::plural('entry', $stats['todaysRecoveryCount']) }} today</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-purple">
                            <div class="adv-kpi-icon">
                                <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <div class="adv-kpi-lbl">Total Customers</div>
                                <div class="adv-kpi-val">{{ $stats['totalCustomers'] }}</div>
                                <div class="adv-kpi-sub">Customers with advance activity</div>
                            </div>
                        </div>

                        <div class="adv-kpi-card adv-kpi-amber">
                            <div class="adv-kpi-icon">
                                <svg width="22" height="22" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            </div>
                            <div>
                                <div class="adv-kpi-lbl">Total Departments</div>
                                <div class="adv-kpi-val">{{ $stats['totalDepartments'] }}</div>
                                <div class="adv-kpi-sub">Represented master departments</div>
                            </div>
                        </div>
                    </div>

                    {{-- Recent Advance Transactions Panel (10 rows paginated + View Full History -> + View button) --}}
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <span>Recent Advance Transactions</span>
                            </h2>
                            <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-sm" style="background:rgba(255,255,255,0.16);color:#ffffff;border:1px solid rgba(255,255,255,0.4);border-radius:999px;">
                                View Full History &rarr;
                            </a>
                        </div>

                        <div class="adv-panel-body">
                            <div class="adv-table-wrap">
                                <table class="adv-table">
                                    <thead>
                                        <tr>
                                            <th>S. No.</th>
                                            <th>Date</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                            <th>Cost Centre</th>
                                            <th>Department Name</th>
                                            <th>Description</th>
                                            <th style="text-align:right;">Debit (PKR)</th>
                                            <th style="text-align:right;">Credit (PKR)</th>
                                            <th style="text-align:right;">Outstanding (PKR)</th>
                                            <th style="text-align:center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($recentTransactions as $idx => $tx)
                                            @php
                                                $sn = ($recentTransactions->currentPage() - 1) * $recentTransactions->perPage() + $idx + 1;
                                                $detailUrl = $tx->entry_source === \App\Models\AdvanceTransaction::SOURCE_RECEIVE_PAYMENT
                                                    ? route('advance-payments.receive-payment.show', $tx->id)
                                                    : route('advance-payments.transactions.show', $tx->id);
                                            @endphp
                                            <tr>
                                                <td style="font-weight:700;">{{ $sn }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-' }}</td>
                                                <td style="font-weight:700;">{{ $tx->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->display_contact_no }}</td>
                                                <td style="font-weight:700;">{{ $tx->display_cost_centre }}</td>
                                                <td>{{ $tx->department?->name ?: '-' }}</td>
                                                <td>{{ $tx->description }}</td>
                                                <td class="adv-num adv-debit">{{ number_format($tx->debit_value, 2) }}</td>
                                                <td class="adv-num adv-credit">{{ number_format($tx->credit_value, 2) }}</td>
                                                <td class="adv-num adv-balance">{{ number_format($tx->outstanding_value, 2) }}</td>
                                                <td style="text-align:center;white-space:nowrap;">
                                                    <a href="{{ $detailUrl }}" class="adv-btn adv-btn-white adv-btn-sm" style="color:#0b6ef6;border-color:#bfdbfe;">
                                                        View
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="11" style="text-align:center;padding:34px;color:#64748b;">
                                                    No advance transactions recorded yet. Use <strong>Advance Register</strong> to create an entry.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="adv-footer-strip">
                                <div style="font-size:0.78rem;font-weight:700;color:#475569;">
                                    Showing {{ $recentTransactions->firstItem() ?? 0 }} to {{ $recentTransactions->lastItem() ?? 0 }} of {{ $recentTransactions->total() }} entries
                                </div>
                                <div>{{ $recentTransactions->links() }}</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
