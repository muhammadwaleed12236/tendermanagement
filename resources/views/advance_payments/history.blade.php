<x-app-layout>
    <div class="adv-shell" x-data="historyModals()">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Transaction History']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head no-print">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                <span>Transaction History</span>
                            </h2>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.history.export', request()->query()) }}" class="adv-btn adv-btn-green adv-btn-sm">Export to Excel</a>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-red adv-btn-sm">Export to PDF</button>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-white adv-btn-sm" style="color:#0a3d91;">Print</button>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- 9-Filter Panel (matching Figure 1 Transaction History PDF) --}}
                            <form method="GET" action="{{ route('advance-payments.history') }}" class="adv-filter-bar no-print">
                                <div class="adv-filter-col">
                                    <label class="adv-label">Date From</label>
                                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="adv-input">
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Date To</label>
                                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="adv-input">
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Contact Person</label>
                                    <select name="filter_contact_person" class="adv-select">
                                        <option value="">-- All Contact Persons --</option>
                                        @foreach($contactPersons as $cp)
                                            <option value="{{ $cp }}" {{ request('filter_contact_person') === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Contact No.</label>
                                    <select name="filter_contact_no" class="adv-select">
                                        <option value="">-- All Contact Nos. --</option>
                                        @foreach($contactNos as $cn)
                                            <option value="{{ $cn }}" {{ request('filter_contact_no') === $cn ? 'selected' : '' }}>{{ $cn }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Cost Centre</label>
                                    <select name="filter_cost_centre" class="adv-select">
                                        <option value="">-- All Cost Centres --</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc }}" {{ request('filter_cost_centre') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Department Name</label>
                                    <select name="filter_department_id" class="adv-select">
                                        <option value="">-- All Departments --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ (string) request('filter_department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Transaction Type</label>
                                    <select name="filter_type" class="adv-select">
                                        <option value="">-- All Types --</option>
                                        <option value="debit" {{ request('filter_type') === 'debit' ? 'selected' : '' }}>Advance (Debit)</option>
                                        <option value="credit" {{ request('filter_type') === 'credit' ? 'selected' : '' }}>Payment (Credit)</option>
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Payment Mode</label>
                                    <select name="filter_payment_mode" class="adv-select">
                                        <option value="">-- All Payment Modes --</option>
                                        @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                            <option value="{{ $pm }}" {{ request('filter_payment_mode') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="display:flex;gap:8px;align-items:center;">
                                    <button type="submit" class="adv-btn adv-btn-blue">Search</button>
                                    <a href="{{ route('advance-payments.history', request()->query()) }}" class="adv-btn adv-btn-white">Refresh</a>
                                    <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-white">Reset</a>
                                </div>
                            </form>

                            {{-- 4 Summary Cards --}}
                            <div class="adv-kpi-grid">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Transactions</div><div class="adv-kpi-val">{{ $totalTransactions }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Debit (Advance)</div><div class="adv-kpi-val" style="color:#15803d;">PKR {{ number_format($totalDebit, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card" style="background:linear-gradient(135deg,#eef6ff,#dbeafe);border-color:#93c5fd;">
                                    <div class="adv-kpi-icon" style="background:linear-gradient(135deg,#0b6ef6,#0047b3);"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Credit (Received)</div><div class="adv-kpi-val" style="color:#0b6ef6;">PKR {{ number_format($totalCredit, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Outstanding Balance</div><div class="adv-kpi-val" style="color:#ea580c;">PKR {{ number_format($outstandingBalance, 2) }}</div></div>
                                </div>
                            </div>

                            {{-- Full Chronological History Data Grid --}}
                            <div class="adv-table-wrap">
                                <table class="adv-table">
                                    <thead>
                                        <tr>
                                            <th>S. No.</th>
                                            <th>Trans. Date</th>
                                            <th>Trans. No.</th>
                                            <th>Transaction Type</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                            <th>Cost Centre</th>
                                            <th>Department Name</th>
                                            <th>Description</th>
                                            <th style="text-align:right;">Debit (PKR)</th>
                                            <th style="text-align:right;">Credit (PKR)</th>
                                            <th style="text-align:right;">Balance (PKR)</th>
                                            <th style="text-align:center;" class="no-print">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($transactions as $i => $tx)
                                            @php
                                                $sn = ($transactions->currentPage() - 1) * $transactions->perPage() + $i + 1;
                                                $isCreditType = $tx->entry_source === \App\Models\AdvanceTransaction::SOURCE_RECEIVE_PAYMENT || $tx->credit_value > 0 && $tx->debit_value <= 0;
                                            @endphp
                                            <tr>
                                                <td style="font-weight:700;">{{ $sn }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->transaction_date?->format('d-M-Y') ?? '-' }}</td>
                                                <td style="font-weight:800;white-space:nowrap;">{{ $tx->advance_no }}</td>
                                                <td>
                                                    @if($isCreditType)
                                                        <span class="adv-pill-credit">Payment (Credit)</span>
                                                    @else
                                                        <span class="adv-pill-debit">Advance (Debit)</span>
                                                    @endif
                                                </td>
                                                <td style="font-weight:700;">{{ $tx->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->display_contact_no }}</td>
                                                <td style="font-weight:700;">{{ $tx->display_cost_centre }}</td>
                                                <td>{{ $tx->department?->name ?: '-' }}</td>
                                                <td>{{ $tx->description }}</td>
                                                <td class="adv-num">{{ $tx->debit_value > 0 ? number_format($tx->debit_value, 2) : '-' }}</td>
                                                <td class="adv-num">{{ $tx->credit_value > 0 ? number_format($tx->credit_value, 2) : '-' }}</td>
                                                <td class="adv-num">{{ number_format($balanceMap[$tx->id] ?? $tx->outstanding_value, 2) }}</td>
                                                <td style="text-align:center;white-space:nowrap;" class="no-print">
                                                    <div style="display:inline-flex;gap:5px;">
                                                        <button type="button" title="View Details" class="adv-icon-action adv-act-edit" @click="openDetails({{ $tx->id }})">
                                                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        </button>
                                                        <button type="button" title="Source Document" class="adv-icon-action adv-act-doc" @click="openSource({{ $tx->id }})">
                                                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="13" style="text-align:center;padding:34px;color:#64748b;">No advance transactions matched your filters.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="adv-footer-strip">
                                <div style="font-size:0.78rem;font-weight:700;color:#475569;">Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries</div>
                                <div class="adv-totals-pills">
                                    <span class="adv-tot-chip adv-tot-credit">Total Debit (Advance): PKR {{ number_format($totalDebit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-out">Total Credit (Received): PKR {{ number_format($totalCredit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-debit">Outstanding Balance: PKR {{ number_format($outstandingBalance, 2) }}</span>
                                </div>
                                <div class="no-print">{{ $transactions->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL 1: Transaction History – View Details --}}
        <div x-show="modalMode === 'details'" x-cloak style="position:fixed;inset:0;z-index:80;background:rgba(15,23,42,0.55);display:flex;align-items:center;justify-content:center;padding:20px;" @click.self="modalMode = null">
            <div style="background:#fff;border-radius:12px;width:100%;max-width:780px;overflow:hidden;box-shadow:0 24px 50px rgba(0,0,0,0.28);">
                <div style="background:linear-gradient(90deg,#003e9c,#0066cc);color:#fff;padding:12px 18px;display:flex;justify-content:space-between;align-items:center;">
                    <h3 style="margin:0;font-size:1.05rem;font-weight:800;">Transaction History &ndash; View Details</h3>
                    <button type="button" @click="modalMode = null" style="background:none;border:none;color:#fff;font-size:1.35rem;cursor:pointer;">&times;</button>
                </div>
                <div style="padding:18px;display:flex;flex-direction:column;gap:14px;" x-show="item">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:#f0f6ff;border-radius:9px;border:1px solid #d5e3f4;">
                        <div><div style="font-weight:900;font-size:1rem;color:#083d91;">Transaction Details</div><div style="font-size:0.76rem;color:#475569;">Complete information of selected transaction</div></div>
                        <div style="padding:6px 14px;border-radius:7px;background:#dbeafe;color:#083d91;font-weight:900;" x-text="'Transaction No. ' + (item?.advance_no || '')"></div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;font-size:0.82rem;">
                        <div style="border:1px solid #d5e2f2;border-radius:8px;padding:10px 12px;">
                            <div><strong>Transaction Type:</strong> <span x-text="item?.type_label"></span></div>
                            <div><strong>Contact Person:</strong> <span x-text="item?.contact_person"></span></div>
                            <div><strong>Contact No.:</strong> <span x-text="item?.contact_no"></span></div>
                            <div><strong>Cost Centre:</strong> <span x-text="item?.cost_centre"></span></div>
                            <div><strong>Department Name:</strong> <span x-text="item?.department_name"></span></div>
                        </div>
                        <div style="border:1px solid #d5e2f2;border-radius:8px;padding:10px 12px;">
                            <div><strong>Transaction Date:</strong> <span x-text="item?.transaction_date"></span></div>
                            <div><strong>Payment Mode:</strong> <span x-text="item?.payment_mode"></span></div>
                            <div><strong>Reference No.:</strong> <span x-text="item?.reference_no"></span></div>
                            <div><strong>Description:</strong> <span x-text="item?.description"></span></div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;">
                        <div class="adv-kpi-card adv-kpi-blue"><div><div class="adv-kpi-lbl">Debit (Advance)</div><div class="adv-kpi-val" style="color:#0a3d91;" x-text="'PKR ' + fmt(item?.debit)"></div></div></div>
                        <div class="adv-kpi-card adv-kpi-green"><div><div class="adv-kpi-lbl">Credit (Received)</div><div class="adv-kpi-val" style="color:#15803d;" x-text="'PKR ' + fmt(item?.credit)"></div></div></div>
                        <div class="adv-kpi-card adv-kpi-amber"><div><div class="adv-kpi-lbl">Running Balance</div><div class="adv-kpi-val" style="color:#ea580c;" x-text="'PKR ' + fmt(item?.running_balance)"></div></div></div>
                    </div>

                    <div style="padding:10px 12px;background:#f8fbff;border:1px solid #d5e2f2;border-radius:8px;font-size:0.8rem;">
                        <strong>Remarks:</strong> <span x-text="item?.remarks"></span>
                    </div>

                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-top:10px;border-top:1px solid #e2e8f0;">
                        <button type="button" class="adv-btn adv-btn-white" @click="modalMode = 'source'">View Source Document</button>
                        <div style="display:flex;gap:8px;">
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-blue">Print</a>
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-red">Export to PDF</a>
                            <button type="button" class="adv-btn adv-btn-white" @click="modalMode = null">&times; Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL 2: Source Document – Original Entry --}}
        <div x-show="modalMode === 'source'" x-cloak style="position:fixed;inset:0;z-index:85;background:rgba(15,23,42,0.55);display:flex;align-items:center;justify-content:center;padding:20px;" @click.self="modalMode = null">
            <div style="background:#fff;border-radius:12px;width:100%;max-width:780px;overflow:hidden;box-shadow:0 24px 50px rgba(0,0,0,0.28);">
                <div style="background:linear-gradient(90deg,#003e9c,#0066cc);color:#fff;padding:12px 18px;display:flex;justify-content:space-between;align-items:center;">
                    <h3 style="margin:0;font-size:1.05rem;font-weight:800;">Source Document &ndash; Original Entry</h3>
                    <button type="button" @click="modalMode = null" style="background:none;border:none;color:#fff;font-size:1.35rem;cursor:pointer;">&times;</button>
                </div>
                <div style="padding:18px;display:flex;flex-direction:column;gap:14px;" x-show="item">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;background:#f0f6ff;border-radius:9px;border:1px solid #d5e3f4;">
                        <div><div style="font-weight:900;font-size:1rem;color:#083d91;">Linked Source Document</div><div style="font-size:0.76rem;color:#475569;">This transaction is linked with the original document from its source module.</div></div>
                        <div style="padding:6px 14px;border-radius:7px;background:#dbeafe;color:#083d91;font-weight:900;" x-text="'Transaction No. ' + (item?.advance_no || '')"></div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;font-size:0.82rem;">
                        <div style="border:1px solid #d5e2f2;border-radius:8px;padding:10px 12px;">
                            <div><strong>Source Module:</strong> <span class="adv-pill-credit" x-text="item?.source_module"></span></div>
                            <div><strong>Document Type:</strong> <span x-text="item?.document_type"></span></div>
                            <div><strong>Voucher / Receipt No.:</strong> <span x-text="item?.advance_no"></span></div>
                            <div><strong>Date:</strong> <span x-text="item?.transaction_date"></span></div>
                        </div>
                        <div style="border:1px solid #d5e2f2;border-radius:8px;padding:10px 12px;">
                            <div><strong>Contact Person:</strong> <span x-text="item?.contact_person"></span></div>
                            <div><strong>Contact No.:</strong> <span x-text="item?.contact_no"></span></div>
                            <div><strong>Cost Centre:</strong> <span x-text="item?.cost_centre"></span></div>
                            <div><strong>Department Name:</strong> <span x-text="item?.department_name"></span></div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;">
                        <div class="adv-kpi-card adv-kpi-blue"><div><div class="adv-kpi-lbl">Previous Outstanding</div><div class="adv-kpi-val" style="color:#0a3d91;" x-text="'PKR ' + fmt(item?.prev_outstanding)"></div></div></div>
                        <div class="adv-kpi-card adv-kpi-green"><div><div class="adv-kpi-lbl" x-text="item?.is_payment ? 'Payment Received' : 'Advance Debit'"></div><div class="adv-kpi-val" style="color:#15803d;" x-text="'PKR ' + fmt(item?.is_payment ? item?.credit : item?.debit)"></div></div></div>
                        <div class="adv-kpi-card adv-kpi-amber"><div><div class="adv-kpi-lbl">Remaining Balance</div><div class="adv-kpi-val" style="color:#ea580c;" x-text="'PKR ' + fmt(item?.remaining_balance)"></div></div></div>
                    </div>

                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-top:10px;border-top:1px solid #e2e8f0;">
                        <a :href="item?.source_open_url" class="adv-btn adv-btn-white" x-text="item?.is_payment ? 'Open in Receive Payment' : 'Open in Advance Register'"></a>
                        <div style="display:flex;gap:8px;">
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-blue">Print</a>
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-red">Export to PDF</a>
                            <button type="button" class="adv-btn adv-btn-white" @click="modalMode = null">&times; Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function historyModals() {
            return {
                modalMode: null,
                item: null,
                fmt(v) {
                    const n = parseFloat(v || 0);
                    return (isNaN(n) ? 0 : n).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                fetchTx(id, mode) {
                    fetch('{{ url('/advance-payment/transaction-history') }}/' + id + '/details', { headers: { 'Accept': 'application/json' } })
                        .then(r => r.json())
                        .then(d => { this.item = d; this.modalMode = mode; });
                },
                openDetails(id) { this.fetchTx(id, 'details'); },
                openSource(id) { this.fetchTx(id, 'source'); }
            };
        }
    </script>
</x-app-layout>
