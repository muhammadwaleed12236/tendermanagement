<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Advance Transaction History',
                'pageSubtitle' => 'Complete audit log of saved advance payment debit and credit transactions across all customer accounts.'
            ])

            <div class="adv-module-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main-content">
                    @include('advance_payments._quick_actions')

                    <!-- Transaction History Table Card -->
                    <div class="adv-card">
                        <div class="adv-card-head">
                            <div class="adv-card-head-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Saved Advance Transactions ({{ number_format($transactions->total()) }})</span>
                            </div>
                            <div style="display: flex; flex-wrap: wrap; gap: 16px; font-size: 0.78rem; font-weight: 700;">
                                <span>Total Debit: <strong style="color: #fca5a5;">PKR {{ number_format($totalDebit, 2) }}</strong></span>
                                <span>Total Credit: <strong style="color: #86efac;">PKR {{ number_format($totalCredit, 2) }}</strong></span>
                                <span>Net Balance: <strong style="color: #93c5fd;">PKR {{ number_format($netBalance, 2) }}</strong></span>
                            </div>
                        </div>

                        <!-- Filter Controls -->
                        <div class="adv-card-light-head">
                            <form method="GET" action="{{ route('advance-payments.history') }}" style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; width: 100%;">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer, code, or remarks..." class="adv-input" style="max-width: 240px; height: 36px;">
                                <select name="filter_customer_id" class="adv-select" style="max-width: 220px; height: 36px;">
                                    <option value="">All Customers</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c['profile']['id'] }}" {{ (string) request('filter_customer_id') === (string) $c['profile']['id'] ? 'selected' : '' }}>
                                            {{ $c['profile']['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                                <select name="filter_type" class="adv-select" style="max-width: 190px; height: 36px;">
                                    <option value="">All Types</option>
                                    <option value="debit" {{ request('filter_type') === 'debit' ? 'selected' : '' }}>Advance Given (Debit)</option>
                                    <option value="credit" {{ request('filter_type') === 'credit' ? 'selected' : '' }}>Advance Returned (Credit)</option>
                                </select>
                                <input type="date" name="date_from" value="{{ request('date_from') }}" class="adv-input" style="max-width: 155px; height: 36px;" title="From Date">
                                <input type="date" name="date_to" value="{{ request('date_to') }}" class="adv-input" style="max-width: 155px; height: 36px;" title="To Date">
                                <button type="submit" class="adv-btn adv-btn-navy" style="height: 36px;">Filter</button>
                                @if(request()->hasAny(['search', 'filter_customer_id', 'filter_type', 'date_from', 'date_to']))
                                    <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-outline" style="height: 36px;">Reset</a>
                                @endif
                            </form>
                        </div>

                        <div class="adv-table-wrap">
                            <table class="adv-table">
                                <thead>
                                    <tr>
                                        <th style="width: 70px;">ID</th>
                                        <th>Date</th>
                                        <th>Customer Name</th>
                                        <th>Source</th>
                                        <th>Type</th>
                                        <th>Description / Remarks</th>
                                        <th style="text-align: right;">Debit (PKR)</th>
                                        <th style="text-align: right;">Credit (PKR)</th>
                                        <th>Recorded By</th>
                                        <th style="text-align: right;">Ledger</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($transactions as $tx)
                                        @php
                                            $sourceLabel = match ($tx->entry_source) {
                                                \App\Models\AdvanceTransaction::SOURCE_RECEIVE_PAYMENT => 'Receive Payment',
                                                \App\Models\AdvanceTransaction::SOURCE_LEDGER => 'Ledger Account',
                                                default => 'Advance Register',
                                            };
                                        @endphp
                                        <tr>
                                            <td style="font-weight: 700; color: #64748b;">#{{ $tx->id }}</td>
                                            <td style="white-space: nowrap; font-weight: 600;">{{ $tx->transaction_date->format('d-M-Y') }}</td>
                                            <td>
                                                <div style="font-weight: 700; color: #0e2443;">{{ $tx->department?->name ?? '-' }}</div>
                                                @if($tx->department?->cost_center_description || $tx->department?->code)
                                                    <div style="font-size: 0.73rem; color: #64748b;">
                                                        {{ $tx->department?->cost_center_description ?: $tx->department?->code }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span style="display: inline-block; padding: 3px 9px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #f1f6fb; color: #0e2443; border: 1px solid #d5e0ec; white-space: nowrap;">
                                                    {{ $sourceLabel }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($tx->isDebit())
                                                    <span style="display: inline-block; padding: 3px 9px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; white-space: nowrap;">
                                                        Debit (+)
                                                    </span>
                                                @else
                                                    <span style="display: inline-block; padding: 3px 9px; border-radius: 9999px; font-size: 0.72rem; font-weight: 700; background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; white-space: nowrap;">
                                                        Credit (-)
                                                    </span>
                                                @endif
                                            </td>
                                            <td style="color: #334155; max-width: 280px;">{{ $tx->description }}</td>
                                            <td style="text-align: right; white-space: nowrap;" class="adv-debit">
                                                @if($tx->isDebit())
                                                    PKR {{ number_format((float) $tx->amount, 2) }}
                                                @else
                                                    <span style="color: #94a3b8; font-weight: 600;">-</span>
                                                @endif
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;" class="adv-credit">
                                                @if($tx->isCredit())
                                                    PKR {{ number_format((float) $tx->amount, 2) }}
                                                @else
                                                    <span style="color: #94a3b8; font-weight: 600;">-</span>
                                                @endif
                                            </td>
                                            <td style="font-size: 0.78rem; color: #475569; white-space: nowrap;">
                                                {{ $tx->creator?->name ?? 'System' }}
                                            </td>
                                            <td style="text-align: right; white-space: nowrap;">
                                                <a href="{{ route('advance-payments.ledger', ['customer_id' => $tx->department_id]) }}"
                                                   class="adv-btn-edit-sm"
                                                   style="text-decoration: none; display: inline-flex; align-items: center;">
                                                    Ledger
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" style="text-align: center; padding: 42px 16px; color: #64748b;">
                                                No advance payment transactions found matching the selected filters.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if($transactions->hasPages())
                            <div style="padding: 14px 20px; border-top: 1px solid #e2e8f0; background: #f8fafd;">
                                {{ $transactions->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
