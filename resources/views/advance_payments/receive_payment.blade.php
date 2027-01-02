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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                                    <span>Receive Payment Register &ndash; Payment List</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <button type="submit" form="rcp-filter-form" class="adv-btn adv-btn-blue">
                                    <i class="fa-solid fa-magnifying-glass"></i><span>Search</span>
                                </button>
                                <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white">
                                    <i class="fa-solid fa-arrows-rotate" style="color:#0052B4;"></i><span>Refresh</span>
                                </a>
                                @if($canWrite)
                                    <a href="{{ route('advance-payments.receive-payment.create') }}" class="adv-btn adv-btn-orange">
                                        <i class="fa-solid fa-plus"></i><span>New Payment</span>
                                    </a>
                                @endif
                                <a href="{{ route('advance-payments.receive-payment.export', request()->query()) }}" class="adv-btn adv-btn-green">
                                    <i class="fa-solid fa-file-excel"></i><span>Export to Excel</span>
                                </a>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- Full-Width Proportional Filter Bar (Search & Refresh in panel header; Department Name wide, Cost Centre & Mode compact) --}}
                            <style>
                                .rcp-filter-grid {
                                    display: grid;
                                    grid-template-columns: 120px 120px minmax(110px, 0.9fr) minmax(106px, 0.78fr) minmax(88px, 0.6fr) minmax(240px, 2.5fr) minmax(96px, 0.68fr);
                                    gap: 8px;
                                    align-items: end;
                                    width: 100%;
                                }
                                @media (max-width: 1180px) {
                                    .rcp-filter-grid {
                                        grid-template-columns: repeat(4, minmax(0, 1fr));
                                    }
                                    .rcp-filter-grid .rcp-dept-col {
                                        grid-column: span 2 / span 2;
                                    }
                                }
                                @media (max-width: 720px) {
                                    .rcp-filter-grid {
                                        grid-template-columns: 1fr;
                                    }
                                    .rcp-filter-grid .rcp-dept-col {
                                        grid-column: span 1 / span 1;
                                    }
                                }
                            </style>
                            <form id="rcp-filter-form" method="GET" action="{{ route('advance-payments.receive-payment') }}" class="adv-filter-bar adv-cascade-form rcp-filter-grid">
                                <div>
                                    <label class="adv-label">Date From</label>
                                    <input type="date" name="date_from" value="{{ request('date_from') }}" class="adv-input" style="padding:0 6px;font-size:12px;">
                                </div>
                                <div>
                                    <label class="adv-label">Date To</label>
                                    <input type="date" name="date_to" value="{{ request('date_to') }}" class="adv-input" style="padding:0 6px;font-size:12px;">
                                </div>
                                <div>
                                    <label class="adv-label">Contact Person</label>
                                    <select name="filter_contact_person" class="adv-select">
                                        <option value="">-- All --</option>
                                        @foreach($contactPersons as $cp)
                                            <option value="{{ $cp }}" {{ request('filter_contact_person') === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Contact No.</label>
                                    <select name="filter_contact_no" class="adv-select">
                                        <option value="">-- All Nos. --</option>
                                        @foreach($contactNos as $cn)
                                            <option value="{{ $cn }}" {{ request('filter_contact_no') === $cn ? 'selected' : '' }}>{{ $cn }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Cost Centre</label>
                                    <select name="filter_cost_centre" class="adv-select">
                                        <option value="">-- All --</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc }}" {{ request('filter_cost_centre') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="rcp-dept-col">
                                    <label class="adv-label">Department Name</label>
                                    <select name="filter_department_id" class="adv-select">
                                        <option value="">-- All Departments --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ (string) request('filter_department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Payment Mode</label>
                                    <select name="filter_payment_mode" class="adv-select">
                                        <option value="">-- All Modes --</option>
                                        @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                            <option value="{{ $pm }}" {{ request('filter_payment_mode') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </form>

                            {{-- 4 Summary Wave Metric Cards --}}
                            <div class="adv-kpi-grid">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-receipt"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Receipts</div><div class="adv-kpi-val" style="font-size:24px;">{{ str_pad((string) $totalReceipts, 2, '0', STR_PAD_LEFT) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Amount Received</div><div class="adv-kpi-val" style="color:#15803D;">PKR {{ number_format($totalAmountReceived, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Outstanding</div><div class="adv-kpi-val" style="color:#C2410C;">PKR {{ number_format($totalOutstanding, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-purple">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-users"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Customers</div><div class="adv-kpi-val" style="color:#5B21B6;font-size:24px;">{{ str_pad((string) $totalCustomers, 2, '0', STR_PAD_LEFT) }}</div></div>
                                </div>
                            </div>

                            {{-- Payment Register Data Grid (Fits cleanly with zero horizontal scrollbar) --}}
                            <div class="adv-table-wrap">
                                <table id="advReceivePaymentTable" class="adv-table adv-table-history">
                                    <thead>
                                        <tr>
                                            @if($canDelete && $payments->count() > 0)
                                                <th class="erp-bulk-cell" style="display:none;width:36px;">
                                                    <input type="checkbox" class="erp-bulk-chk erp-bulk-master" title="Select All">
                                                </th>
                                            @endif
                                            <th style="width:42px;white-space:nowrap;">Sr. No.</th>
                                            <th style="width:76px;">Receipt No.</th>
                                            <th style="width:72px;">Payment Date</th>
                                            <th>Contact Person</th>
                                            <th style="width:86px;">Contact No.</th>
                                            <th style="width:66px;">Cost Centre</th>
                                            <th>Department Name</th>
                                            <th style="width:68px;">Payment Mode</th>
                                            <th style="width:70px;">Reference No.</th>
                                            <th>Description</th>
                                            <th style="width:84px;">Payment Amount (PKR)</th>
                                            <th style="width:90px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payments as $i => $p)
                                            @php $sn = ($payments->currentPage() - 1) * $payments->perPage() + $i + 1; @endphp
                                            <tr>
                                                @if($canDelete && $payments->count() > 0)
                                                    <td class="erp-bulk-cell" style="display:none;">
                                                        <input type="checkbox" class="erp-bulk-chk erp-bulk-row" value="{{ $p->id }}">
                                                    </td>
                                                @endif
                                                <td style="font-weight:700;white-space:nowrap;">{{ str_pad((string) $sn, 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="font-weight:800;color:#0052B4;white-space:nowrap;">{{ $p->advance_no }}</td>
                                                <td style="white-space:nowrap;">{{ $p->transaction_date?->format('d-M-Y') ?? '-' }}</td>
                                                <td style="font-weight:700;color:#0B2863;">{{ $p->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $p->display_contact_no }}</td>
                                                <td style="font-weight:700;color:#0052B4;">{{ $p->display_cost_centre }}</td>
                                                @php
                                                    $rcpRefLink = \App\Models\AdvanceTransaction::resolveReferenceLink($p);
                                                @endphp
                                                <td>{{ $p->department?->name ?: '-' }}</td>
                                                <td>{{ $p->payment_mode ?: 'Cash' }}</td>
                                                <td>
                                                    @if($rcpRefLink)
                                                        <a href="{{ $rcpRefLink['url'] }}" title="{{ $rcpRefLink['title'] }}" style="display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0866D9;font-weight:800;font-size:11px;text-decoration:none;white-space:nowrap;">
                                                            <span>{{ $rcpRefLink['label'] }}</span>
                                                            <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:9px;"></i>
                                                        </a>
                                                    @else
                                                        {{ $p->reference_no ?: '-' }}
                                                    @endif
                                                </td>
                                                <td style="text-align:left;">
                                                    {{ $p->description }}
                                                    @if($p->remarks)
                                                        <div style="font-size:10.5px;color:#475569;font-weight:600;margin-top:2px;">{{ $p->remarks }}</div>
                                                    @endif
                                                </td>
                                                <td class="adv-num adv-credit">{{ number_format($p->credit_value, 2) }}</td>
                                                <td style="white-space:nowrap;">
                                                    <div style="display:inline-flex;gap:6px;">
                                                        <a href="{{ route('advance-payments.receive-payment.show', $p->id) }}" title="View Receipt" class="adv-icon-action adv-act-view">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </a>
                                                        @if($canWrite)
                                                            <a href="{{ route('advance-payments.receive-payment.edit', $p->id) }}" title="Edit Payment" class="adv-icon-action adv-act-edit">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </a>
                                                        @endif
                                                        @if($canDelete)
                                                            <form id="del-rcp-{{ $p->id }}" action="{{ route('advance-payments.receive-payment.destroy', $p->id) }}" method="POST" style="margin:0;display:inline;">
                                                                @csrf @method('DELETE')
                                                                <button type="button"
                                                                        title="Delete Payment"
                                                                        class="adv-icon-action adv-act-del"
                                                                        onclick="const f=document.getElementById('del-rcp-{{ $p->id }}'); window.openConfirmDeleteModal('Are you sure you want to delete payment receipt {{ addslashes($p->advance_no) }}?', () => f.submit());">
                                                                    <i class="fa-solid fa-trash-can"></i>
                                                                </button>
                                                            </form>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td data-base-colspan="12" colspan="12" style="text-align:center;padding:34px;color:#64748b;">No received payment entries found. Click <strong>+ New Payment</strong> to record one.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            <div class="adv-totals-pills" style="justify-content:space-between;align-items:center;">
                                <div class="adv-tot-chip adv-tot-credit">Total Received: &nbsp; PKR {{ number_format($totalAmountReceived, 2) }}</div>
                                @if($canDelete && $payments->count() > 0)
                                    <button type="button"
                                            class="erp-bulk-del-btn"
                                            style="height:34px;padding:0 13px;font-size:12px;"
                                            data-erp-bulk-btn
                                            data-target="#advReceivePaymentTable"
                                            data-action="{{ route('advance-payments.transactions.bulk-destroy') }}"
                                            data-label="entry(s)">
                                        <i class="fa-solid fa-trash-can"></i>
                                        <span class="erp-bulk-btn-label">Bulk Delete</span>
                                    </button>
                                @endif
                            </div>

                            <x-erp-pagination :paginator="$payments" label="entries" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
