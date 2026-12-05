<x-app-layout>
    <div class="adv-shell"
         x-data="receivePaymentApp()">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Receive Payment',
                'pageSubtitle' => 'Record customer recovery payments as Credit transactions in the unified Advance Payment ledger.'
            ])

            <div class="adv-module-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main-content">
                    @include('advance_payments._quick_actions')

                    <!-- 1. Receive Payment Form Card -->
            @if($canWrite)
                <div class="adv-card">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Record Customer Recovery Payment</span>
                        </div>
                        <a href="{{ route('advance-payments.dashboard') }}" class="adv-btn adv-btn-outline" style="height: 30px; font-size: 0.76rem;">&larr; Back</a>
                    </div>

                    <form method="POST"
                          action="{{ route('advance-payments.receive-payment.store') }}"
                          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                          class="adv-card-body">
                        @csrf
                        <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                        <div class="adv-form-grid-2">
                            <!-- Select Customer -->
                            <div>
                                <label for="rp_department_id" class="adv-label">Select Customer <span class="adv-req">*</span></label>
                                <select id="rp_department_id"
                                        name="department_id"
                                        required
                                        class="adv-select"
                                        x-model="selectedCustomerId"
                                        @change="syncInfo()">
                                    <option value="">-- Select Customer --</option>
                                    @foreach($customers as $c)
                                        @php $p = $c['profile']; @endphp
                                        <option value="{{ $p['id'] }}"
                                                {{ (string) old('department_id', $selectedCustomerId) === (string) $p['id'] ? 'selected' : '' }}>
                                            {{ $p['name'] }} (Outstanding: PKR {{ number_format($p['outstanding'], 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Amount Received (PKR) -->
                            <div>
                                <label for="rp_amount" class="adv-label">Amount Received (PKR) <span class="adv-req">*</span></label>
                                <input type="number"
                                       id="rp_amount"
                                       name="amount"
                                       step="0.01"
                                       min="0.01"
                                       required
                                       value="{{ old('amount') }}"
                                       placeholder="0.00"
                                       class="adv-input">
                            </div>

                            <!-- Auto-Loaded Department & Balance Summary -->
                            <div>
                                <label for="rp_auto_department" class="adv-label">Department</label>
                                <input type="text"
                                       id="rp_auto_department"
                                       readonly
                                       :value="autoDepartment"
                                       placeholder="Customer department will auto-load"
                                       class="adv-input">
                            </div>

                            <!-- Payment Date -->
                            <div>
                                <label for="rp_date" class="adv-label">Payment Date <span class="adv-req">*</span></label>
                                <input type="date"
                                       id="rp_date"
                                       name="transaction_date"
                                       required
                                       value="{{ old('transaction_date', now()->toDateString()) }}"
                                       class="adv-input">
                            </div>
                        </div>

                        <!-- Live Outstanding Helper Banner when Customer Selected -->
                        <div x-show="selectedCustomerId !== ''"
                             style="margin-top: 14px; padding: 10px 14px; background: #f1f6fb; border: 1px solid #d5e0ec; border-radius: 8px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; font-size: 0.84rem;">
                            <div>
                                <span style="color: #5b6b82; font-weight: 700;">Current Outstanding Balance:</span>
                                <strong style="color: #0e2443; margin-left: 6px;" x-text="'PKR ' + currentBalanceFormatted"></strong>
                            </div>
                            <a :href="'{{ route('advance-payments.ledger') }}?customer_id=' + selectedCustomerId"
                               style="color: #1f62d6; font-weight: 700; text-decoration: none; font-size: 0.8rem;">
                                View Customer Ledger &rarr;
                            </a>
                        </div>

                        <!-- Remarks -->
                        <div style="margin-top: 16px;">
                            <label for="rp_remarks" class="adv-label">Remarks</label>
                            <input type="text"
                                   id="rp_remarks"
                                   name="description"
                                   maxlength="1000"
                                   value="{{ old('description') }}"
                                   placeholder="Payment details..."
                                   class="adv-input">
                        </div>

                        <div style="margin-top: 20px; display: flex; align-items: center; gap: 12px;">
                            <button type="submit"
                                    class="adv-btn adv-btn-emerald"
                                    :disabled="submitting"
                                    :style="submitting ? 'opacity:0.65; cursor:wait;' : ''">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="submitting ? 'Saving Payment...' : 'Save Payment'">Save Payment</span>
                            </button>
                            <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-outline">Go to Advance Register</a>
                        </div>
                    </form>
                </div>
            @endif

            <!-- 2. Recent Payment Recoveries Table -->
            <div class="adv-card">
                <div class="adv-card-head">
                    <div class="adv-card-head-title">Recent Payment Recoveries (Credit Entries)</div>
                    <span style="background: #dcfce7; color: #065f46; padding: 4px 12px; border-radius: 999px; font-size: 0.78rem; font-weight: 800;">
                        Today's Recovery: PKR {{ number_format($todaysRecovery, 2) }}
                    </span>
                </div>
                <div class="adv-table-wrap">
                    <table class="adv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Customer Name</th>
                                <th>Department</th>
                                <th>Remarks</th>
                                <th style="text-align: right;">Credit Received (PKR)</th>
                                <th style="text-align: right;">Ledger</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentRecoveries as $tx)
                                <tr>
                                    <td style="white-space: nowrap; font-weight: 600;">{{ $tx->transaction_date->format('d-M-Y') }}</td>
                                    <td style="font-weight: 700; color: #0e2443;">{{ $tx->department?->name ?? '-' }}</td>
                                    <td style="font-size: 0.8rem; color: #5b6b82;">{{ $tx->department?->cost_center_description ?: ($tx->department?->code ?: '-') }}</td>
                                    <td style="color: #334155;">{{ $tx->description }}</td>
                                    <td style="text-align: right; white-space: nowrap;" class="adv-credit">PKR {{ number_format((float) $tx->amount, 2) }}</td>
                                    <td style="text-align: right;">
                                        <a href="{{ route('advance-payments.ledger', ['customer_id' => $tx->department_id]) }}" class="adv-btn adv-btn-outline" style="height: 30px; padding: 0 10px; font-size: 0.76rem;">
                                            View Ledger
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 36px 16px; color: #64748b;">
                                        No payment recoveries recorded yet.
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

    <script>
        function receivePaymentApp() {
            const deptMap = {
                @foreach($customers as $c)
                    '{{ $c['profile']['id'] }}': @js($c['profile']['department']),
                @endforeach
            };
            const balMap = {
                @foreach($customers as $c)
                    '{{ $c['profile']['id'] }}': {{ number_format($c['profile']['outstanding'], 2, '.', '') }},
                @endforeach
            };

            return {
                selectedCustomerId: @js((string) old('department_id', $selectedCustomerId ?? '')),
                autoDepartment: '',
                currentBalanceFormatted: '0.00',
                submitting: false,
                init() {
                    this.syncInfo();
                },
                syncInfo() {
                    this.autoDepartment = deptMap[this.selectedCustomerId] || '';
                    const val = Number(balMap[this.selectedCustomerId] ?? 0);
                    this.currentBalanceFormatted = val.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }
            };
        }
    </script>
</x-app-layout>
