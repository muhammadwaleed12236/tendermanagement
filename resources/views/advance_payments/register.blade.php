<x-app-layout>
    <div class="adv-shell"
         x-data="advanceRegisterApp()">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'pageTitle' => 'Advance Register',
                'pageSubtitle' => 'Manage customer advance given (Debit) and advance returned (Credit) entries with automatic department linking.'
            ])

            <!-- 1. Add Advance Transaction Form Card -->
            @if($canWrite)
                <div id="tx-form" class="adv-card">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            <span>Add Advance Transaction</span>
                        </div>
                        <span style="font-size: 0.76rem; color: #cbd5e1; font-weight: 600;">Customer &amp; department linked directly to master data</span>
                    </div>
                    <form method="POST"
                          action="{{ route('advance-payments.register.store') }}"
                          @submit="if (submitting) { $event.preventDefault(); return; } submitting = true;"
                          class="adv-card-body">
                        @csrf
                        <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                        <div class="adv-form-grid-2">
                            <!-- Customer Name -->
                            <div>
                                <label for="department_id" class="adv-label">Customer Name <span class="adv-req">*</span></label>
                                <select id="department_id"
                                        name="department_id"
                                        required
                                        class="adv-select"
                                        x-model="selectedCustomerId"
                                        @change="syncDepartment()">
                                    <option value="">Select Customer</option>
                                    @foreach($customers as $c)
                                        @php $p = $c['profile']; @endphp
                                        <option value="{{ $p['id'] }}"
                                                data-department="{{ $p['department'] }}"
                                                {{ (string) old('department_id', $selectedCustomerId) === (string) $p['id'] ? 'selected' : '' }}>
                                            {{ $p['name'] }}@if($p['contact_person'] !== '-') — {{ $p['contact_person'] }}@endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Auto Department (Read-only) -->
                            <div>
                                <label for="auto_department" class="adv-label">Department</label>
                                <input type="text"
                                       id="auto_department"
                                       readonly
                                       :value="autoDepartment"
                                       placeholder="Customer department will auto-load"
                                       class="adv-input">
                            </div>

                            <!-- Transaction Type -->
                            <div>
                                <label for="transaction_type" class="adv-label">Transaction Type <span class="adv-req">*</span></label>
                                <select id="transaction_type" name="transaction_type" required class="adv-select">
                                    <option value="debit" {{ old('transaction_type', 'debit') === 'debit' ? 'selected' : '' }}>
                                        Advance Given (Debit)
                                    </option>
                                    <option value="credit" {{ old('transaction_type') === 'credit' ? 'selected' : '' }}>
                                        Advance Returned (Credit)
                                    </option>
                                </select>
                            </div>

                            <!-- Amount (PKR) -->
                            <div>
                                <label for="amount" class="adv-label">Amount (PKR) <span class="adv-req">*</span></label>
                                <input type="number"
                                       id="amount"
                                       name="amount"
                                       step="0.01"
                                       min="0.01"
                                       required
                                       value="{{ old('amount') }}"
                                       placeholder="0.00"
                                       class="adv-input">
                            </div>

                            <!-- Date -->
                            <div>
                                <label for="transaction_date" class="adv-label">Date <span class="adv-req">*</span></label>
                                <input type="date"
                                       id="transaction_date"
                                       name="transaction_date"
                                       required
                                       value="{{ old('transaction_date', now()->toDateString()) }}"
                                       class="adv-input">
                            </div>

                            <!-- Description / Remarks -->
                            <div>
                                <label for="description" class="adv-label">Description / Remarks <span class="adv-req">*</span></label>
                                <input type="text"
                                       id="description"
                                       name="description"
                                       required
                                       maxlength="1000"
                                       value="{{ old('description') }}"
                                       placeholder="Enter description, purpose, or payment details..."
                                       class="adv-input">
                            </div>
                        </div>

                        <div style="margin-top: 20px; display: flex; align-items: center; gap: 12px;">
                            <button type="submit"
                                    class="adv-btn adv-btn-primary"
                                    :disabled="submitting"
                                    :style="submitting ? 'opacity:0.65; cursor:wait;' : ''">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span x-text="submitting ? 'Saving Transaction...' : 'Save Transaction'">Save Transaction</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <!-- 2. Transaction History Table Card -->
            <div id="tx-history" class="adv-card">
                <div class="adv-card-head">
                    <div class="adv-card-head-title">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <span>Transaction History</span>
                    </div>
                    <div style="display: flex; flex-wrap: wrap; gap: 16px; font-size: 0.78rem; font-weight: 700;">
                        <span>Total Debit: <strong style="color: #fca5a5;">PKR {{ number_format($filteredDebit, 2) }}</strong></span>
                        <span>Total Credit: <strong style="color: #86efac;">PKR {{ number_format($filteredCredit, 2) }}</strong></span>
                    </div>
                </div>

                <!-- Compact Filter Bar -->
                <div class="adv-card-light-head">
                    <form method="GET" action="{{ route('advance-payments.register') }}" style="display: flex; flex-wrap: wrap; align-items: center; gap: 8px; width: 100%;">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search customer or remarks..." class="adv-input" style="max-width: 240px; height: 36px;">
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
                            <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-outline" style="height: 36px;">Reset</a>
                        @endif
                    </form>
                </div>

                <div class="adv-table-wrap">
                    <table class="adv-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Customer Name</th>
                                <th>Description</th>
                                <th style="text-align: right;">Debit (Advance Given)</th>
                                <th style="text-align: right;">Credit (Advance Returned)</th>
                                <th style="text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $tx)
                                <tr>
                                    <td style="white-space: nowrap; font-weight: 600;">{{ $tx->transaction_date->format('d-M-Y') }}</td>
                                    <td>
                                        <div style="font-weight: 700; color: #0e2443;">{{ $tx->department?->name ?? '-' }}</div>
                                        @if($tx->department?->cost_center_description || $tx->department?->code)
                                            <div style="font-size: 0.74rem; color: #64748b;">
                                                {{ $tx->department?->cost_center_description ?: $tx->department?->code }}
                                            </div>
                                        @endif
                                    </td>
                                    <td style="color: #334155;">{{ $tx->description }}</td>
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
                                    <td style="text-align: right; white-space: nowrap;">
                                        <div style="display: inline-flex; align-items: center; gap: 6px;">
                                            <a href="{{ route('advance-payments.ledger', ['customer_id' => $tx->department_id]) }}"
                                               class="adv-btn adv-btn-outline"
                                               style="height: 30px; padding: 0 10px; font-size: 0.76rem;">
                                                Ledger
                                            </a>
                                            @if($canWrite)
                                                <button type="button"
                                                        class="adv-btn-edit-sm"
                                                        @click="openEditModal({
                                                            id: {{ $tx->id }},
                                                            department_id: '{{ $tx->department_id }}',
                                                            transaction_type: '{{ $tx->transaction_type }}',
                                                            amount: '{{ number_format((float) $tx->amount, 2, '.', '') }}',
                                                            transaction_date: '{{ $tx->transaction_date->format('Y-m-d') }}',
                                                            description: @js($tx->description)
                                                        })">
                                                    Edit
                                                </button>
                                            @endif
                                            @if($canDelete)
                                                <form method="POST"
                                                      action="{{ route('advance-payments.transactions.destroy', $tx) }}"
                                                      onsubmit="return confirm('Delete this advance transaction? Customer ledger and dashboard balances will recalculate automatically.');"
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="adv-btn-danger-sm">Delete</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" style="text-align: center; padding: 40px 16px; color: #64748b;">
                                        No advance transactions found matching the selected criteria.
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

            <!-- 3. Bottom Quick Actions Card -->
            <div class="adv-card">
                <div class="adv-card-light-head">
                    <div style="font-size: 0.9rem; font-weight: 800; color: #0e2443;">Quick Actions</div>
                </div>
                <div class="adv-card-body">
                    <div class="adv-quick-actions">
                        @if(Auth::user()->isAdmin() || Auth::user()->hasPermission('departments.manage'))
                            <a href="{{ route('departments.create', ['return_to' => route('advance-payments.register')]) }}" class="adv-btn adv-btn-amber">
                                + Add Customer
                            </a>
                        @endif
                        <a href="#tx-form" @click="$nextTick(() => document.getElementById('department_id')?.focus())" class="adv-btn adv-btn-primary">
                            New Advance Transaction
                        </a>
                        <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-emerald">
                            Receive Payment
                        </a>
                        <a href="{{ route('advance-payments.ledger') }}" class="adv-btn adv-btn-navy">
                            Ledger
                        </a>
                        <a href="#tx-history" class="adv-btn adv-btn-outline">
                            Transaction History
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Transaction Modal -->
        @if($canWrite)
            <div x-show="editModalOpen"
                 x-cloak
                 style="position: fixed; inset: 0; background: rgba(15, 23, 42, 0.55); z-index: 60; display: flex; align-items: center; justify-content: center; padding: 16px;">
                <div @click.outside="editModalOpen = false"
                     class="adv-card"
                     style="width: 100%; max-width: 620px;">
                    <div class="adv-card-head">
                        <div class="adv-card-head-title">Edit Advance Transaction</div>
                        <button type="button" @click="editModalOpen = false" style="background: none; border: none; color: #ffffff; font-size: 1.2rem; cursor: pointer;">&times;</button>
                    </div>
                    <form method="POST" :action="'{{ url('/advance-payment/transactions') }}/' + editForm.id" class="adv-card-body">
                        @csrf
                        @method('PUT')

                        <div class="adv-form-grid-2">
                            <div>
                                <label class="adv-label">Customer Name <span class="adv-req">*</span></label>
                                <select name="department_id" required class="adv-select" x-model="editForm.department_id">
                                    @foreach($customers as $c)
                                        <option value="{{ $c['profile']['id'] }}">{{ $c['profile']['name'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="adv-label">Transaction Type <span class="adv-req">*</span></label>
                                <select name="transaction_type" required class="adv-select" x-model="editForm.transaction_type">
                                    <option value="debit">Advance Given (Debit)</option>
                                    <option value="credit">Advance Returned (Credit)</option>
                                </select>
                            </div>
                            <div>
                                <label class="adv-label">Amount (PKR) <span class="adv-req">*</span></label>
                                <input type="number" name="amount" step="0.01" min="0.01" required class="adv-input" x-model="editForm.amount">
                            </div>
                            <div>
                                <label class="adv-label">Date <span class="adv-req">*</span></label>
                                <input type="date" name="transaction_date" required class="adv-input" x-model="editForm.transaction_date">
                            </div>
                        </div>

                        <div style="margin-top: 16px;">
                            <label class="adv-label">Description / Remarks <span class="adv-req">*</span></label>
                            <input type="text" name="description" required maxlength="1000" class="adv-input" x-model="editForm.description">
                        </div>

                        <div style="margin-top: 20px; display: flex; justify-content: flex-end; gap: 10px;">
                            <button type="button" @click="editModalOpen = false" class="adv-btn adv-btn-outline">Cancel</button>
                            <button type="submit" class="adv-btn adv-btn-primary">Update &amp; Recalculate</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <script>
        function advanceRegisterApp() {
            const deptMap = {
                @foreach($customers as $c)
                    '{{ $c['profile']['id'] }}': @js($c['profile']['department']),
                @endforeach
            };

            return {
                selectedCustomerId: @js((string) old('department_id', $selectedCustomerId ?? '')),
                autoDepartment: '',
                submitting: false,
                editModalOpen: false,
                editForm: {
                    id: null,
                    department_id: '',
                    transaction_type: 'debit',
                    amount: '',
                    transaction_date: '',
                    description: ''
                },
                init() {
                    this.syncDepartment();
                },
                syncDepartment() {
                    this.autoDepartment = deptMap[this.selectedCustomerId] || '';
                },
                openEditModal(tx) {
                    this.editForm = Object.assign({}, tx);
                    this.editModalOpen = true;
                }
            };
        }
    </script>
</x-app-layout>
