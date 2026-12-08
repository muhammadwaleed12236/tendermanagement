<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Advance Register']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4"/></svg>
                                <span>Advance Register</span>
                            </h2>
                            <div class="adv-panel-actions" x-data="{ exportOpen: false }">
                                @if($canWrite)
                                    <a href="{{ route('advance-payments.register.create') }}" class="adv-btn adv-btn-green">+ New Advance</a>
                                    <a href="{{ route('advance-payments.bulk-import') }}" class="adv-btn adv-btn-purple">Bulk Import</a>
                                @endif
                                <div style="position:relative;">
                                    <button type="button" class="adv-btn adv-btn-blue" @click="exportOpen = !exportOpen">
                                        Export &#9662;
                                    </button>
                                    <div x-show="exportOpen" x-cloak @click.outside="exportOpen = false" style="position:absolute;right:0;top:calc(100% + 4px);background:#fff;border:1px solid #cbd5e1;border-radius:8px;box-shadow:0 10px 24px rgba(0,0,0,0.14);min-width:150px;z-index:30;padding:4px;">
                                        <a href="{{ route('advance-payments.register.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}" style="display:block;padding:7px 12px;font-size:0.78rem;font-weight:700;color:#0e2443;text-decoration:none;">Export Excel (.xlsx)</a>
                                        <a href="{{ route('advance-payments.register.export', array_merge(request()->query(), ['format' => 'csv'])) }}" style="display:block;padding:7px 12px;font-size:0.78rem;font-weight:700;color:#0e2443;text-decoration:none;">Export CSV (.csv)</a>
                                        <button type="button" onclick="window.print()" style="display:block;width:100%;text-align:left;background:none;border:none;padding:7px 12px;font-size:0.78rem;font-weight:700;color:#0e2443;cursor:pointer;">Print / Save PDF</button>
                                    </div>
                                </div>
                                <a href="{{ route('advance-payments.register', request()->query()) }}" class="adv-btn adv-btn-white">Refresh</a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- 6-Parameter Filter Bar --}}
                            <form method="GET" action="{{ route('advance-payments.register') }}" class="adv-filter-bar">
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
                                        <option value="">All Contact Persons</option>
                                        @foreach($contactPersons as $cp)
                                            <option value="{{ $cp }}" {{ request('filter_contact_person') === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Contact No.</label>
                                    <select name="filter_contact_no" class="adv-select">
                                        <option value="">All Contact Nos.</option>
                                        @foreach($contactNos as $cn)
                                            <option value="{{ $cn }}" {{ request('filter_contact_no') === $cn ? 'selected' : '' }}>{{ $cn }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Cost Centre</label>
                                    <select name="filter_cost_centre" class="adv-select">
                                        <option value="">All Cost Centres</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc }}" {{ request('filter_cost_centre') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Department</label>
                                    <select name="filter_department_id" class="adv-select">
                                        <option value="">All Departments</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ (string) request('filter_department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div style="display:flex;gap:8px;align-items:center;">
                                    <button type="submit" class="adv-btn adv-btn-blue">Search</button>
                                    <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white">Reset</a>
                                </div>
                            </form>

                            {{-- Register Table --}}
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
                                        @forelse($transactions as $idx => $tx)
                                            @php $sn = ($transactions->currentPage() - 1) * $transactions->perPage() + $idx + 1; @endphp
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
                                                    <div style="display:inline-flex;align-items:center;gap:6px;">
                                                        <a href="{{ route('advance-payments.transactions.show', $tx->id) }}" title="View Details" class="adv-icon-action adv-act-doc" style="background:#eef5ff;color:#0b6ef6;">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                        </a>
                                                        @if($canWrite)
                                                            <a href="{{ route('advance-payments.transactions.edit', $tx->id) }}" title="Edit Entry" class="adv-icon-action" style="background:#eef5ff;color:#0a3d91;">
                                                                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                                            </a>
                                                        @endif
                                                        @if($canDelete)
                                                            <form action="{{ route('advance-payments.transactions.destroy', $tx->id) }}" method="POST" style="margin:0;display:inline;" onsubmit="return confirm('Soft-delete advance entry {{ $tx->advance_no }}?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" title="Delete Entry" class="adv-icon-action" style="background:#fff1f2;color:#dc2626;">
                                                                    <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="11" style="text-align:center;padding:34px;color:#64748b;">No matching advance register records found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Footer Totals & Pagination --}}
                            <div class="adv-footer-strip">
                                <div style="font-size:0.78rem;font-weight:700;color:#475569;">
                                    Showing {{ $transactions->firstItem() ?? 0 }} to {{ $transactions->lastItem() ?? 0 }} of {{ $transactions->total() }} entries
                                </div>
                                <div class="adv-totals-pills">
                                    <span class="adv-tot-chip adv-tot-debit">Total Debit: PKR {{ number_format($filteredDebit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-credit">Total Credit: PKR {{ number_format($filteredCredit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-out">Outstanding: PKR {{ number_format($filteredOutstanding, 2) }}</span>
                                </div>
                                <div>{{ $transactions->links() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
