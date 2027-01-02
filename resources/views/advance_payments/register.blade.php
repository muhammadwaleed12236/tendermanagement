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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-coins"></i></span>
                                    <span>Advance Register</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions" x-data="{ exportOpen: false }">
                                @if($canWrite)
                                    <a href="{{ route('advance-payments.register.create') }}" class="adv-btn adv-btn-green">
                                        <i class="fa-solid fa-plus"></i><span>New Advance</span>
                                    </a>
                                    <a href="{{ route('advance-payments.bulk-import') }}" class="adv-btn adv-btn-purple">
                                        <i class="fa-solid fa-file-arrow-up"></i><span>Bulk Import</span>
                                    </a>
                                @endif
                                <div style="position:relative;">
                                    <button type="button" class="adv-btn adv-btn-blue" @click="exportOpen = !exportOpen">
                                        <i class="fa-solid fa-download"></i><span>Export</span><i class="fa-solid fa-chevron-down" style="font-size:11px;"></i>
                                    </button>
                                    <div x-show="exportOpen" x-cloak @click.outside="exportOpen = false" style="position:absolute;right:0;top:calc(100% + 4px);background:#fff;border:1.5px solid #B6D4F6;border-radius:10px;box-shadow:0 10px 24px rgba(0,0,0,0.14);min-width:170px;z-index:30;padding:5px;">
                                        <a href="{{ route('advance-payments.register.export', array_merge(request()->query(), ['format' => 'xlsx'])) }}" style="display:flex;align-items:center;gap:8px;padding:8px 12px;font-size:12.5px;font-weight:700;color:#0B2863;text-decoration:none;border-radius:7px;">
                                            <i class="fa-solid fa-file-excel" style="color:#16A34A;"></i> Export Excel (.xlsx)
                                        </a>
                                        <a href="{{ route('advance-payments.register.export', array_merge(request()->query(), ['format' => 'csv'])) }}" style="display:flex;align-items:center;gap:8px;padding:8px 12px;font-size:12.5px;font-weight:700;color:#0B2863;text-decoration:none;border-radius:7px;">
                                            <i class="fa-solid fa-file-csv" style="color:#0284C7;"></i> Export CSV (.csv)
                                        </a>
                                        <button type="button" onclick="window.print()" style="display:flex;align-items:center;gap:8px;width:100%;text-align:left;background:none;border:none;padding:8px 12px;font-size:12.5px;font-weight:700;color:#0B2863;cursor:pointer;border-radius:7px;">
                                            <i class="fa-solid fa-file-pdf" style="color:#DC2626;"></i> Print / Save PDF
                                        </button>
                                    </div>
                                </div>
                                <a href="{{ route('advance-payments.register', request()->query()) }}" class="adv-btn adv-btn-white">
                                    <i class="fa-solid fa-arrows-rotate" style="color:#0052B4;"></i><span>Refresh</span>
                                </a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- 6-Parameter Filter Bar (Cascade-linked) --}}
                            <form method="GET" action="{{ route('advance-payments.register') }}" class="adv-filter-bar adv-cascade-form">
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
                                    <button type="submit" class="adv-btn adv-btn-blue"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span></button>
                                    <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white"><i class="fa-solid fa-rotate-left"></i><span>Reset</span></a>
                                </div>
                            </form>

                            {{-- Register Table (Zero horizontal scrollbar, dynamic column sizing) --}}
                            <div class="adv-table-wrap">
                                <table id="advRegisterTable" class="adv-table adv-table-compact">
                                    <thead>
                                        <tr>
                                            @if($canDelete && $transactions->count() > 0)
                                                <th class="erp-bulk-cell" style="display:none;width:36px;">
                                                    <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                                </th>
                                            @endif
                                            <th style="width:44px;white-space:nowrap;">Sr. No.</th>
                                            <th style="width:76px;">Date</th>
                                            <th>Contact Person</th>
                                            <th style="width:94px;">Contact No.</th>
                                            <th style="width:72px;">Cost Centre</th>
                                            <th>Department Name</th>
                                            <th style="width:86px;">Reference No.</th>
                                            <th>Description</th>
                                            <th style="width:76px;">Debit (PKR)</th>
                                            <th style="width:76px;">Credit (PKR)</th>
                                            <th style="width:82px;">Outstanding (PKR)</th>
                                            <th style="width:105px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($transactions as $idx => $tx)
                                            @php
                                                $sn = ($transactions->currentPage() - 1) * $transactions->perPage() + $idx + 1;
                                                $regRefLink = \App\Models\AdvanceTransaction::resolveReferenceLink($tx);
                                            @endphp
                                            <tr>
                                                @if($canDelete && $transactions->count() > 0)
                                                    <td class="erp-bulk-cell" style="display:none;">
                                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $tx->id }}">
                                                    </td>
                                                @endif
                                                <td style="font-weight:700;white-space:nowrap;">{{ str_pad((string) $sn, 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-' }}</td>
                                                <td style="font-weight:700;color:#0B2863;">{{ $tx->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->display_contact_no }}</td>
                                                <td style="font-weight:700;color:#0052B4;">{{ $tx->display_cost_centre }}</td>
                                                <td>{{ $tx->department?->name ?: '-' }}</td>
                                                <td>
                                                    @if($regRefLink)
                                                        <a href="{{ $regRefLink['url'] }}" title="{{ $regRefLink['title'] }}" style="display:inline-flex;align-items:center;gap:4px;padding:2px 7px;border-radius:999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0866D9;font-weight:800;font-size:10.5px;text-decoration:none;white-space:nowrap;">
                                                            <span>{{ $regRefLink['label'] }}</span>
                                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:8.5px;"></i>
                                                        </a>
                                                    @else
                                                        {{ $tx->reference_no ?: '-' }}
                                                    @endif
                                                </td>
                                                <td style="text-align:left;">
                                                    {{ $tx->description }}
                                                    @if($tx->remarks)
                                                        <div style="font-size:10.5px;color:#475569;font-weight:600;margin-top:2px;">{{ $tx->remarks }}</div>
                                                    @endif
                                                </td>
                                                <td class="adv-num adv-debit">{{ number_format($tx->debit_value, 2) }}</td>
                                                <td class="adv-num adv-credit">{{ number_format($tx->credit_value, 2) }}</td>
                                                <td class="adv-num adv-balance">{{ number_format($tx->outstanding_value, 2) }}</td>
                                                <td style="white-space:nowrap;">
                                                    <div style="display:inline-flex;align-items:center;gap:5px;">
                                                        <a href="{{ route('advance-payments.transactions.show', $tx->id) }}" title="View Details" class="adv-icon-action adv-act-view">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                        @if($tx->attachment_path)
                                                            <a href="{{ route('advance-payments.transactions.attachment', $tx->id) }}" target="_blank" title="View Attachment" class="adv-icon-action adv-act-doc">
                                                                <i class="fa-solid fa-paperclip"></i>
                                                            </a>
                                                        @endif
                                                        @if($canWrite)
                                                            <a href="{{ route('advance-payments.transactions.edit', $tx->id) }}" title="Edit Entry" class="adv-icon-action adv-act-edit">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </a>
                                                        @endif
                                                        @if($canDelete)
                                                            <form id="del-adv-{{ $tx->id }}" action="{{ route('advance-payments.transactions.destroy', $tx->id) }}" method="POST" style="margin:0;display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="button"
                                                                        title="Delete Entry"
                                                                        class="adv-icon-action adv-act-del"
                                                                        onclick="const f=document.getElementById('del-adv-{{ $tx->id }}'); window.openConfirmDeleteModal('Are you sure you want to delete advance entry {{ addslashes($tx->advance_no) }}?', () => f.submit());">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td data-base-colspan="12" colspan="12" style="text-align:center;padding:34px;color:#64748b;">No matching advance register records found.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            {{-- Footer Totals & Lock PDF Pagination --}}
                            <div class="adv-totals-pills" style="justify-content:space-between;align-items:center;">
                                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                                    <span class="adv-tot-chip adv-tot-debit">Total Debit: PKR {{ number_format($filteredDebit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-credit">Total Credit: PKR {{ number_format($filteredCredit, 2) }}</span>
                                    <span class="adv-tot-chip adv-tot-out">Outstanding: PKR {{ number_format($filteredOutstanding, 2) }}</span>
                                </div>
                                @if($canDelete && $transactions->count() > 0)
                                    <button type="button"
                                            class="erp-bulk-del-btn"
                                            style="height:34px;padding:0 13px;font-size:12px;"
                                            data-erp-bulk-btn
                                            data-target="#advRegisterTable"
                                            data-action="{{ route('advance-payments.transactions.bulk-destroy') }}"
                                            data-label="entry(s)">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span class="erp-bulk-btn-label">Bulk Delete</span>
                                    </button>
                                @endif
                            </div>

                            <x-erp-pagination :paginator="$transactions" label="entries" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
