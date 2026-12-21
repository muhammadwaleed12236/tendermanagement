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
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-clock-rotate-left"></i></span>
                                    <span>Transaction History</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.history.export', request()->query()) }}" class="adv-btn adv-btn-green adv-btn-sm">
                                    <i class="fa-solid fa-file-excel"></i><span>Export to Excel</span>
                                </a>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-red adv-btn-sm">
                                    <i class="fa-solid fa-file-pdf"></i><span>Export to PDF</span>
                                </button>
                                <button type="button" onclick="window.print()" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-print" style="color:#0052B4;"></i><span>Print</span>
                                </button>
                            </div>
                        </div>

                        <div class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            {{-- 9-Filter Panel: Row 1 (Date From .. Contact No.) | Row 2 (Cost Centre .. Reset) --}}
                            <form method="GET" action="{{ route('advance-payments.history') }}" class="adv-filter-bar adv-cascade-form no-print" style="flex-direction:column;align-items:stretch;gap:10px;">
                                <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;width:100%;">
                                    <div>
                                        <label class="adv-label">Date From</label>
                                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="adv-input">
                                    </div>
                                    <div>
                                        <label class="adv-label">Date To</label>
                                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="adv-input">
                                    </div>
                                    <div>
                                        <label class="adv-label">Contact Person</label>
                                        <select name="filter_contact_person" class="adv-select">
                                            <option value="">-- All Contact Persons --</option>
                                            @foreach($contactPersons as $cp)
                                                <option value="{{ $cp }}" {{ request('filter_contact_person') === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="adv-label">Contact No.</label>
                                        <select name="filter_contact_no" class="adv-select">
                                            <option value="">-- All Contact Nos. --</option>
                                            @foreach($contactNos as $cn)
                                                <option value="{{ $cn }}" {{ request('filter_contact_no') === $cn ? 'selected' : '' }}>{{ $cn }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div style="display:grid;grid-template-columns:minmax(100px,0.85fr) minmax(130px,1.2fr) minmax(105px,0.9fr) minmax(105px,0.9fr) auto;gap:10px;align-items:end;width:100%;">
                                    <div>
                                        <label class="adv-label">Cost Centre</label>
                                        <select name="filter_cost_centre" class="adv-select">
                                            <option value="">-- All Cost Centres --</option>
                                            @foreach($costCentres as $cc)
                                                <option value="{{ $cc }}" {{ request('filter_cost_centre') === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="adv-label">Department Name</label>
                                        <select name="filter_department_id" class="adv-select">
                                            <option value="">-- All Departments --</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}" {{ (string) request('filter_department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="adv-label">Transaction Type</label>
                                        <select name="filter_type" class="adv-select">
                                            <option value="">-- All Types --</option>
                                            <option value="debit" {{ request('filter_type') === 'debit' ? 'selected' : '' }}>Advance (Debit)</option>
                                            <option value="credit" {{ request('filter_type') === 'credit' ? 'selected' : '' }}>Payment (Credit)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="adv-label">Payment Mode</label>
                                        <select name="filter_payment_mode" class="adv-select">
                                            <option value="">-- All Payment Modes --</option>
                                            @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                                <option value="{{ $pm }}" {{ request('filter_payment_mode') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div style="display:flex;gap:6px;align-items:center;white-space:nowrap;">
                                        <button type="submit" class="adv-btn adv-btn-blue adv-btn-sm"><i class="fa-solid fa-magnifying-glass"></i><span>Search</span></button>
                                        <a href="{{ route('advance-payments.history', request()->query()) }}" class="adv-btn adv-btn-white adv-btn-sm"><i class="fa-solid fa-arrows-rotate" style="color:#0052B4;"></i><span>Refresh</span></a>
                                        <a href="{{ route('advance-payments.history') }}" class="adv-btn adv-btn-white adv-btn-sm"><i class="fa-solid fa-rotate-left"></i><span>Reset</span></a>
                                    </div>
                                </div>
                            </form>

                            {{-- 4 Lock PDF Wave Summary Cards --}}
                            <div class="adv-kpi-grid">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-right-left"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Transactions</div><div class="adv-kpi-val" style="font-size:24px;">{{ str_pad((string) $totalTransactions, 2, '0', STR_PAD_LEFT) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-green">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-coins"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Debit (Advance)</div><div class="adv-kpi-val" style="color:#15803D;">PKR {{ number_format($totalDebit, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-purple">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Total Credit (Received)</div><div class="adv-kpi-val" style="color:#5B21B6;">PKR {{ number_format($totalCredit, 2) }}</div></div>
                                </div>
                                <div class="adv-kpi-card adv-kpi-amber">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="adv-kpi-body"><div class="adv-kpi-lbl">Outstanding Balance</div><div class="adv-kpi-val" style="color:#C2410C;">PKR {{ number_format($outstandingBalance, 2) }}</div></div>
                                </div>
                            </div>

                            {{-- Full Chronological History Data Grid (Fits cleanly with zero horizontal scrollbar) --}}
                            <div class="adv-table-wrap">
                                <table class="adv-table adv-table-compact adv-table-history">
                                    <thead>
                                        <tr>
                                            <th style="width:42px;white-space:nowrap;">Sr. No.</th>
                                            <th style="width:74px;">Trans. Date</th>
                                            <th style="width:82px;">Trans. No.</th>
                                            <th style="width:94px;">Transaction Type</th>
                                            <th>Contact Person</th>
                                            <th style="width:88px;">Contact No.</th>
                                            <th style="width:66px;">Cost Centre</th>
                                            <th>Department Name</th>
                                            <th>Description</th>
                                            <th style="width:70px;">Debit (PKR)</th>
                                            <th style="width:70px;">Credit (PKR)</th>
                                            <th style="width:72px;">Balance (PKR)</th>
                                            <th style="width:64px;" class="no-print">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($transactions as $i => $tx)
                                            @php
                                                $sn = ($transactions->currentPage() - 1) * $transactions->perPage() + $i + 1;
                                                $isCreditType = $tx->entry_source === \App\Models\AdvanceTransaction::SOURCE_RECEIVE_PAYMENT || $tx->credit_value > 0 && $tx->debit_value <= 0;
                                            @endphp
                                            <tr>
                                                <td style="font-weight:700;white-space:nowrap;">{{ str_pad((string) $sn, 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->transaction_date?->format('d-M-Y') ?? '-' }}</td>
                                                <td style="font-weight:800;white-space:nowrap;color:#0052B4;">{{ $tx->advance_no }}</td>
                                                <td>
                                                    @if($isCreditType)
                                                        <span class="adv-pill-credit">Payment (Credit)</span>
                                                    @else
                                                        <span class="adv-pill-debit">Advance (Debit)</span>
                                                    @endif
                                                </td>
                                                <td style="font-weight:700;color:#0B2863;">{{ $tx->display_contact_person }}</td>
                                                <td style="white-space:nowrap;">{{ $tx->display_contact_no }}</td>
                                                <td style="font-weight:700;color:#0052B4;">{{ $tx->display_cost_centre }}</td>
                                                <td>{{ $tx->department?->name ?: '-' }}</td>
                                                <td style="text-align:left;">{{ $tx->description }}</td>
                                                <td class="adv-num adv-debit">{{ $tx->debit_value > 0 ? number_format($tx->debit_value, 2) : '-' }}</td>
                                                <td class="adv-num adv-credit">{{ $tx->credit_value > 0 ? number_format($tx->credit_value, 2) : '-' }}</td>
                                                <td class="adv-num adv-balance">{{ number_format($balanceMap[$tx->id] ?? $tx->outstanding_value, 2) }}</td>
                                                <td style="white-space:nowrap;" class="no-print">
                                                    <div style="display:inline-flex;gap:6px;">
                                                        <button type="button" title="View Details" class="adv-icon-action adv-act-view" @click="openDetails({{ $tx->id }})">
                                                            <i class="fa-solid fa-eye"></i>
                                                        </button>
                                                        <button type="button" title="Source Document" class="adv-icon-action adv-act-doc" @click="openSource({{ $tx->id }})">
                                                            <i class="fa-regular fa-file-lines"></i>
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

                            <div class="adv-totals-pills" style="justify-content:flex-end;">
                                <span class="adv-tot-chip adv-tot-credit">Total Debit (Advance): PKR {{ number_format($totalDebit, 2) }}</span>
                                <span class="adv-tot-chip adv-tot-out">Total Credit (Received): PKR {{ number_format($totalCredit, 2) }}</span>
                                <span class="adv-tot-chip adv-tot-debit">Outstanding Balance: PKR {{ number_format($outstandingBalance, 2) }}</span>
                            </div>

                            <div class="no-print">
                                <x-erp-pagination :paginator="$transactions" label="entries" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL 1: Transaction History – View Details (Lock PDF Master Header & Wave Cards) --}}
        <div x-show="modalMode === 'details'" x-cloak style="position:fixed;inset:0;z-index:80;background:rgba(11,40,99,0.58);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;padding:20px;" @click.self="modalMode = null">
            <div style="background:#fff;border-radius:16px;border:2px solid #1565C0;width:100%;max-width:820px;overflow:hidden;box-shadow:0 24px 50px rgba(11,40,99,0.3);">
                <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center;">
                    <h3 style="margin:0;font-size:17px;font-weight:800;display:flex;align-items:center;gap:10px;">
                        <i class="fa-solid fa-eye"></i><span>Transaction History &ndash; View Details</span>
                    </h3>
                    <button type="button" @click="modalMode = null" style="background:rgba(255,255,255,0.18);border:none;border-radius:8px;width:32px;height:32px;color:#fff;font-size:18px;font-weight:700;cursor:pointer;">&times;</button>
                </div>
                <div style="padding:18px;display:flex;flex-direction:column;gap:14px;" x-show="item">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 14px;background:#F4F8FF;border-radius:10px;border:1.5px solid #B6D4F6;">
                        <div><div style="font-weight:800;font-size:15px;color:#0B2863;">Transaction Details</div><div style="font-size:12px;color:#475569;">Complete information of selected transaction</div></div>
                        <div style="padding:6px 14px;border-radius:8px;background:#DBEAFE;color:#0052B4;font-weight:800;" x-text="'Transaction No. ' + (item?.advance_no || '')"></div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;font-size:13px;">
                        <div style="border:1.5px solid #B6D4F6;border-radius:10px;padding:11px 14px;background:#FAFCFF;">
                            <div><strong>Transaction Type:</strong> <span x-text="item?.type_label"></span></div>
                            <div><strong>Contact Person:</strong> <span x-text="item?.contact_person"></span></div>
                            <div><strong>Contact No.:</strong> <span x-text="item?.contact_no"></span></div>
                            <div><strong>Cost Centre:</strong> <span x-text="item?.cost_centre"></span></div>
                            <div><strong>Department Name:</strong> <span x-text="item?.department_name"></span></div>
                        </div>
                        <div style="border:1.5px solid #B6D4F6;border-radius:10px;padding:11px 14px;background:#FAFCFF;">
                            <div><strong>Transaction Date:</strong> <span x-text="item?.transaction_date"></span></div>
                            <div><strong>Payment Mode:</strong> <span x-text="item?.payment_mode"></span></div>
                            <div><strong>Reference No.:</strong> <span x-text="item?.reference_no"></span></div>
                            <div><strong>Description:</strong> <span x-text="item?.description"></span></div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;">
                        <div class="adv-kpi-card adv-kpi-blue">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-coins"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl">Debit (Advance)</div><div class="adv-kpi-val" style="color:#0052B4;" x-text="'PKR ' + fmt(item?.debit)"></div></div>
                        </div>
                        <div class="adv-kpi-card adv-kpi-green">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl">Credit (Received)</div><div class="adv-kpi-val" style="color:#15803D;" x-text="'PKR ' + fmt(item?.credit)"></div></div>
                        </div>
                        <div class="adv-kpi-card adv-kpi-amber">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl">Running Balance</div><div class="adv-kpi-val" style="color:#C2410C;" x-text="'PKR ' + fmt(item?.running_balance)"></div></div>
                        </div>
                    </div>

                    <div style="padding:10px 14px;background:#F4F8FF;border:1.5px solid #B6D4F6;border-radius:10px;font-size:13px;">
                        <strong><i class="fa-regular fa-comment-dots" style="color:#0052B4;margin-right:5px;"></i>Remarks:</strong> <span x-text="item?.remarks"></span>
                    </div>

                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-top:12px;border-top:1.5px solid #E2EBF6;">
                        <button type="button" class="adv-btn adv-btn-white" @click="modalMode = 'source'"><i class="fa-regular fa-file-lines" style="color:#0052B4;"></i><span>View Source Document</span></button>
                        <div style="display:flex;gap:8px;">
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-blue"><i class="fa-solid fa-print"></i><span>Print</span></a>
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-red"><i class="fa-solid fa-file-pdf"></i><span>Export to PDF</span></a>
                            <button type="button" class="adv-btn adv-btn-white" @click="modalMode = null"><i class="fa-solid fa-xmark"></i><span>Close</span></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MODAL 2: Source Document – Original Entry --}}
        <div x-show="modalMode === 'source'" x-cloak style="position:fixed;inset:0;z-index:85;background:rgba(11,40,99,0.58);backdrop-filter:blur(2px);display:flex;align-items:center;justify-content:center;padding:20px;" @click.self="modalMode = null">
            <div style="background:#fff;border-radius:16px;border:2px solid #1565C0;width:100%;max-width:820px;overflow:hidden;box-shadow:0 24px 50px rgba(11,40,99,0.3);">
                <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#fff;padding:14px 20px;display:flex;justify-content:space-between;align-items:center;">
                    <h3 style="margin:0;font-size:17px;font-weight:800;display:flex;align-items:center;gap:10px;">
                        <i class="fa-regular fa-file-lines"></i><span>Source Document &ndash; Original Entry</span>
                    </h3>
                    <button type="button" @click="modalMode = null" style="background:rgba(255,255,255,0.18);border:none;border-radius:8px;width:32px;height:32px;color:#fff;font-size:18px;font-weight:700;cursor:pointer;">&times;</button>
                </div>
                <div style="padding:18px;display:flex;flex-direction:column;gap:14px;" x-show="item">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:11px 14px;background:#F4F8FF;border-radius:10px;border:1.5px solid #B6D4F6;">
                        <div><div style="font-weight:800;font-size:15px;color:#0B2863;">Linked Source Document</div><div style="font-size:12px;color:#475569;">This transaction is linked with the original document from its source module.</div></div>
                        <div style="padding:6px 14px;border-radius:8px;background:#DBEAFE;color:#0052B4;font-weight:800;" x-text="'Transaction No. ' + (item?.advance_no || '')"></div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px;font-size:13px;">
                        <div style="border:1.5px solid #B6D4F6;border-radius:10px;padding:11px 14px;background:#FAFCFF;">
                            <div><strong>Source Module:</strong> <span class="adv-pill-credit" x-text="item?.source_module"></span></div>
                            <div><strong>Document Type:</strong> <span x-text="item?.document_type"></span></div>
                            <div><strong>Voucher / Receipt No.:</strong> <span x-text="item?.advance_no"></span></div>
                            <div><strong>Date:</strong> <span x-text="item?.transaction_date"></span></div>
                        </div>
                        <div style="border:1.5px solid #B6D4F6;border-radius:10px;padding:11px 14px;background:#FAFCFF;">
                            <div><strong>Contact Person:</strong> <span x-text="item?.contact_person"></span></div>
                            <div><strong>Contact No.:</strong> <span x-text="item?.contact_no"></span></div>
                            <div><strong>Cost Centre:</strong> <span x-text="item?.cost_centre"></span></div>
                            <div><strong>Department Name:</strong> <span x-text="item?.department_name"></span></div>
                        </div>
                    </div>

                    <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;">
                        <div class="adv-kpi-card adv-kpi-blue">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-coins"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl">Previous Outstanding</div><div class="adv-kpi-val" style="color:#0052B4;" x-text="'PKR ' + fmt(item?.prev_outstanding)"></div></div>
                        </div>
                        <div class="adv-kpi-card adv-kpi-green">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl" x-text="item?.is_payment ? 'Payment Received' : 'Advance Debit'"></div><div class="adv-kpi-val" style="color:#15803D;" x-text="'PKR ' + fmt(item?.is_payment ? item?.credit : item?.debit)"></div></div>
                        </div>
                        <div class="adv-kpi-card adv-kpi-amber">
                            <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                            <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                            <div class="adv-kpi-body"><div class="adv-kpi-lbl">Remaining Balance</div><div class="adv-kpi-val" style="color:#C2410C;" x-text="'PKR ' + fmt(item?.remaining_balance)"></div></div>
                        </div>
                    </div>

                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;padding-top:12px;border-top:1.5px solid #E2EBF6;">
                        <a :href="item?.source_open_url" class="adv-btn adv-btn-white"><i class="fa-solid fa-arrow-up-right-from-square" style="color:#0052B4;"></i><span x-text="item?.is_payment ? 'Open in Receive Payment' : 'Open in Advance Register'"></span></a>
                        <div style="display:flex;gap:8px;">
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-blue"><i class="fa-solid fa-print"></i><span>Print</span></a>
                            <a :href="item?.print_url" target="_blank" class="adv-btn adv-btn-red"><i class="fa-solid fa-file-pdf"></i><span>Export to PDF</span></a>
                            <button type="button" class="adv-btn adv-btn-white" @click="modalMode = null"><i class="fa-solid fa-xmark"></i><span>Close</span></button>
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
