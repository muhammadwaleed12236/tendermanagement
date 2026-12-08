<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Receive Payment', 'Payment Register']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg>
                                <span>Receive Payment Register &ndash; Payment List</span>
                            </h2>
                            @if($canWrite)
                                <a href="{{ route('advance-payments.receive-payment.create') }}" class="adv-btn adv-btn-orange">+ New Payment</a>
                            @endif
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- 6-Parameter Filter Bar + Search / Refresh / Export to Excel --}}
                            <form method="GET" action="{{ route('advance-payments.receive-payment') }}" class="adv-filter-bar">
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
                                    <label class="adv-label">Payment Mode</label>
                                    <select name="filter_payment_mode" class="adv-select">
                                        <option value="">-- All Payment Modes --</option>
                                        @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                            <option value="{{ $pm }}" {{ request('filter_payment_mode') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;">
                                    <button type="submit" class="adv-btn adv-btn-blue">Search</button>
                                    <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white">Refresh</a>
                                    <a href="{{ route('advance-payments.receive-payment.export', request()->query()) }}" class="adv-btn adv-btn-green">Export to Excel</a>
                                </div>
                            </form>

                            {{-- 4 Summary Metric Cards --}}
                            <div class="adv-kpi-grid">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Receipts</div><div class="adv-kpi-val">{{ $totalReceipts }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Amount Received</div><div class="adv-kpi-val" style="color:#15803d;">PKR {{ number_format($totalAmountReceived, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Outstanding</div><div class="adv-kpi-val" style="color:#ea580c;">PKR {{ number_format($totalOutstanding, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-purple">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7"/></svg></div>
                                    <div><div class="adv-kpi-lbl">Total Customers</div><div class="adv-kpi-val" style="color:#6d28d9;">{{ $totalCustomers }}</div></div>
                                </div>
                            </div>

                            {{-- Payment Register Data Grid --}}
                            <div class="adv-table-wrap">
                                <table class="adv-table">
                                    <thead>
                                        <tr>
                                            <th>S. No.</th>
                                            <th>Receipt No.</th>
                                            <th>Payment Date</th>
                                            <th>Contact Person</th>
                                            <th>Contact No.</th>
                                            <th>Cost Centre</th>
                                            <th>Department Name</th>
                                            <th>Payment Mode</th>
                                            <th>Reference No.</th>
                                            <th>Description</th>
                                            <th style="text-align:right;">Payment Amount (PKR)</th>
                                            <th style="text-align:center;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payments as $i => $p)
                                            @php $sn = ($payments->currentPage() - 1) * $payments->perPage() + $i + 1; @endphp
                                            <tr>
                                                <td style="font-weight:700;">{{ $sn }}</td>
                                                <td style="font-weight:800;color:#083d91;white-space:nowrap;">{{ $p->advance_no }}</td>
                                                <td style="white-space:nowrap;">{{ $p->transaction_date?->format('d-M-Y') ?? '-' }}</td>
                                                <td style="font-weight:700;">{{ $p->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $p->display_contact_no }}</td>
                                                <td style="font-weight:700;">{{ $p->display_cost_centre }}</td>
                                                <td>{{ $p->department?->name ?: '-' }}</td>
                                                <td>{{ $p->payment_mode ?: 'Cash' }}</td>
                                                <td>{{ $p->reference_no ?: '-' }}</td>
                                                <td>{{ $p->description }}</td>
                                                <td class="adv-num">{{ number_format($p->credit_value, 2) }}</td>
                                                <td style="text-align:center;white-space:nowrap;">
                                                    <div style="display:inline-flex;gap:5px;">
                                                        <a href="{{ route('advance-payments.receive-payment.show', $p->id) }}" title="View Receipt" class="adv-icon-action adv-act-view">
                                                            <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        </a>
                                                        @if($canWrite)
                                                            <a href="{{ route('advance-payments.receive-payment.edit', $p->id) }}" title="Edit Payment" class="adv-icon-action adv-act-edit">
                                                                <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                            </a>
                                                        @endif
                                                        @if($canDelete)
                                                            <form action="{{ route('advance-payments.receive-payment.destroy', $p->id) }}" method="POST" style="margin:0;display:inline;" onsubmit="return confirm('Delete payment receipt {{ $p->advance_no }}?');">
                                                                @csrf @method('DELETE')
                                                                <button type="submit" title="Delete Payment" class="adv-icon-action adv-act-del">
                                                                    <svg width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="12" style="text-align:center;padding:34px;color:#64748b;">No received payment entries found. Click <strong>+ New Payment</strong> to record one.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="adv-footer-strip">
                                <div style="font-size:0.78rem;font-weight:700;color:#475569;">
                                    Showing {{ $payments->firstItem() ?? 0 }} to {{ $payments->lastItem() ?? 0 }} of {{ $payments->total() }} entries
                                </div>
                                <div class="adv-tot-chip adv-tot-credit">Total Received: &nbsp; PKR {{ number_format($totalAmountReceived, 2) }}</div>
                                <div>{{ $payments->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
