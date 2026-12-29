<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Ledger', 'Customer Statement']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    {{-- Search Customer Statement Card --}}
                    <div class="adv-panel no-print">
                        <div class="adv-panel-head">
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-book-open"></i></span>
                                    <span>Search Customer Statement</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <form method="GET" action="{{ route('advance-payments.ledger') }}" class="adv-panel-body adv-cascade-form">
                            <div class="adv-filter-bar" style="background:#fff;border:none;padding:0;">
                                <div class="adv-filter-col">
                                    <label class="adv-label">Contact Person</label>
                                    <select name="filter_contact_person" class="adv-select">
                                        <option value="">-- Choose Contact Person --</option>
                                        @foreach($contactPersons as $cp)
                                            <option value="{{ $cp }}" {{ $filterContactPerson === $cp ? 'selected' : '' }}>{{ $cp }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Contact No.</label>
                                    <input type="text" name="filter_contact_no" value="{{ $filterContactNo }}" class="adv-input" placeholder="Enter Contact No.">
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Cost Centre</label>
                                    <select name="filter_cost_centre" class="adv-select">
                                        <option value="">-- Choose Cost Centre --</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc }}" {{ $filterCostCentre === $cc ? 'selected' : '' }}>{{ $cc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="adv-filter-col">
                                    <label class="adv-label">Department Name</label>
                                    <select name="customer_id" class="adv-select">
                                        <option value="">-- Choose Department --</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}" {{ $selectedCustomer && $selectedCustomer->id === $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <button type="submit" class="adv-btn adv-btn-orange">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <span>View Statement</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if(!$selectedCustomer)
                        {{-- State 1: No Customer Selected Empty State --}}
                        <div class="adv-panel">
                            <div class="adv-panel-body" style="padding:56px 24px;text-align:center;">
                                <i class="fa-solid fa-folder-open" style="font-size:54px;color:#93C5FD;margin-bottom:14px;display:block;"></i>
                                <h3 style="margin:0 0 8px;font-size:19px;font-weight:800;color:#0B2863;">No Customer Selected</h3>
                                <p style="margin:0 auto;max-width:490px;font-size:13.5px;color:#475569;line-height:1.55;">
                                    Customer ka Ledger Statement dekhne ke liye upar diye gaye fields mein Contact Person, Contact No., Cost Centre aur Department select karain aur &ldquo;View Statement&rdquo; par click karain.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- State 2: Loaded Customer Statement (Ledger) --}}
                        <div class="adv-panel">
                            <div class="adv-panel-head no-print">
                                <div class="adv-tab-group">
                                    <h2 class="adv-panel-title">
                                        <span class="adv-tab-ico"><i class="fa-solid fa-book-open"></i></span>
                                        <span>Customer Statement (Ledger)</span>
                                    </h2>
                                    <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                                </div>
                                <div class="adv-panel-actions">
                                    @php
                                        $ledgerExportParams = array_filter([
                                            'customer_id' => $selectedCustomer->id,
                                            'filter_contact_person' => $filterContactPerson,
                                            'filter_contact_no' => $filterContactNo,
                                            'filter_cost_centre' => $filterCostCentre,
                                            'show_settled' => !empty($showSettled) ? 1 : null,
                                        ], fn ($v) => $v !== null && $v !== '');
                                        $toggleSettledParams = array_filter([
                                            'customer_id' => $selectedCustomer->id,
                                            'filter_contact_person' => $filterContactPerson,
                                            'filter_contact_no' => $filterContactNo,
                                            'filter_cost_centre' => $filterCostCentre,
                                            'show_settled' => empty($showSettled) ? 1 : null,
                                        ], fn ($v) => $v !== null && $v !== '');
                                    @endphp
                                    @if(($ledger['settled_count'] ?? 0) > 0)
                                        <a href="{{ route('advance-payments.ledger', $toggleSettledParams) }}" class="adv-btn {{ !empty($showSettled) ? 'adv-btn-orange' : 'adv-btn-white' }} adv-btn-sm">
                                            <i class="fa-solid {{ !empty($showSettled) ? 'fa-filter-circle-xmark' : 'fa-clock-rotate-left' }}"></i>
                                            <span>{{ !empty($showSettled) ? 'Active Cycle Only' : 'Show Full History (' . $ledger['settled_count'] . ' Settled)' }}</span>
                                        </a>
                                    @endif
                                    <a href="https://wa.me/?text={{ urlencode($whatsappText) }}" target="_blank" class="adv-btn adv-btn-green adv-btn-sm">
                                        <i class="fa-brands fa-whatsapp"></i><span>Share on WhatsApp</span>
                                    </a>
                                    <a href="{{ route('advance-payments.ledger.print', $ledgerExportParams) }}" target="_blank" class="adv-btn adv-btn-white adv-btn-sm">
                                        <i class="fa-solid fa-print" style="color:#0052B4;"></i><span>Print Statement</span>
                                    </a>
                                    <a href="{{ route('advance-payments.ledger.export', $ledgerExportParams) }}" class="adv-btn adv-btn-blue adv-btn-sm">
                                        <i class="fa-solid fa-file-excel"></i><span>Export to Excel</span>
                                    </a>
                                </div>
                            </div>

                            <div class="adv-panel-body" style="padding:20px 24px;">
                                {{-- Masthead + Orange LEDGER ACCOUNT Badge --}}
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                                    <div>
                                        <h2 style="margin:0;font-size:21px;font-weight:800;color:#0052B4;letter-spacing:0.01em;">{{ strtoupper($companyCtx['name']) }}</h2>
                                        <div style="font-size:12.5px;font-weight:700;color:#1E293B;">{{ strtoupper($companyCtx['tagline']) }}</div>
                                        <div style="font-size:12px;color:#64748B;">{{ $companyCtx['address'] }}</div>
                                    </div>
                                    <div style="text-align:right;">
                                        <span style="display:inline-block;padding:6px 18px;border-radius:8px;background:#F97316;color:#FFFFFF;font-weight:800;font-size:13.5px;letter-spacing:0.01em;">Ledger Account</span>
                                        <div style="margin-top:6px;font-size:12px;color:#475569;">Date Generated: <strong>{{ now()->format('d-M-Y') }}</strong></div>
                                    </div>
                                </div>

                                {{-- 4-Column Customer Metadata Strip --}}
                                <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;padding:12px 16px;background:#F4F8FF;border:1.5px solid #B6D4F6;border-radius:10px;margin-bottom:16px;">
                                    <div><div style="font-size:11.5px;color:#475569;">Contact Person:</div><div style="font-size:13.5px;font-weight:800;color:#0B2863;">{{ $customerProfile['contact_person'] }}</div></div>
                                    <div><div style="font-size:11.5px;color:#475569;">Contact No.:</div><div style="font-size:13.5px;font-weight:800;color:#0B2863;">{{ $customerProfile['mobile'] }}</div></div>
                                    <div><div style="font-size:11.5px;color:#475569;">Cost Centre:</div><div style="font-size:13.5px;font-weight:800;color:#0052B4;">{{ $customerProfile['code'] }}</div></div>
                                    <div><div style="font-size:11.5px;color:#475569;">Department Name:</div><div style="font-size:13.5px;font-weight:800;color:#0B2863;">{{ $selectedCustomer->name }}</div></div>
                                </div>

                                {{-- Settled Cycle Exclusion Info Notice (P17) --}}
                                @if(($ledger['settled_count'] ?? 0) > 0 && empty($showSettled))
                                    <div class="no-print" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;padding:9px 14px;border-radius:10px;background:#ECFDF5;border:1.5px solid #86EFAC;color:#065F46;font-size:12px;font-weight:700;margin-bottom:14px;">
                                        <span>
                                            <i class="fa-solid fa-circle-check" style="margin-right:6px;color:#16A34A;"></i>
                                            Showing current active advance cycle only. {{ $ledger['settled_count'] }} earlier settled {{ \Illuminate\Support\Str::plural('entry', $ledger['settled_count']) }} (PKR {{ number_format($ledger['settled_credit'] ?? 0, 2) }} cleared to Rs. 0.00) are excluded from Total Summary.
                                        </span>
                                        <a href="{{ route('advance-payments.ledger', $toggleSettledParams) }}" style="color:#0866D9;text-decoration:underline;font-weight:800;">
                                            View Full History
                                        </a>
                                    </div>
                                @endif

                                {{-- Chronological Ledger Table --}}
                                <div class="adv-table-wrap">
                                    <table class="adv-table">
                                        <thead>
                                            <tr>
                                                <th>Sr. No.</th>
                                                <th>Date</th>
                                                <th>Description / Remarks</th>
                                                <th>Debit (+)<div style="font-size:10px;color:#B91C1C;font-weight:800;">Udhar</div></th>
                                                <th>Credit (-)<div style="font-size:10px;color:#15803D;font-weight:800;">Payment</div></th>
                                                <th>Running Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td style="background:#F8FAFC;color:#475569;">-</td>
                                                <td style="background:#F8FAFC;color:#475569;">-</td>
                                                <td style="background:#F8FAFC;color:#475569;text-align:left;font-weight:600;">Opening Balance</td>
                                                <td class="adv-num" style="background:#F8FAFC;">-</td>
                                                <td class="adv-num" style="background:#F8FAFC;">-</td>
                                                <td class="adv-num" style="background:#F8FAFC;">Rs. 0.00</td>
                                            </tr>
                                            @forelse($ledger['rows'] as $i => $row)
                                                <tr>
                                                    <td style="font-weight:700;white-space:nowrap;">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                    <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                                    <td style="font-weight:700;text-align:left;">
                                                        <div>{{ $row['description'] }}</div>
                                                        @if(!empty($row['remarks']) || !empty($row['cheque_batch_id']) || (!empty($row['reference_no']) && $row['reference_no'] !== '-'))
                                                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:3px;font-size:10.5px;font-weight:600;color:#475569;">
                                                                @if(!empty($row['cheque_batch_id']))
                                                                    <a href="{{ route('cheques.batch.edit', $row['cheque_batch_id']) }}" style="display:inline-flex;align-items:center;gap:4px;padding:1px 7px;border-radius:999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0866D9;font-weight:800;text-decoration:none;">
                                                                        <i class="fa-solid fa-money-check-dollar"></i> Batch {{ $row['cheque_batch_no'] ?: $row['reference_no'] }}
                                                                    </a>
                                                                @elseif(!empty($row['reference_no']) && $row['reference_no'] !== '-')
                                                                    <span style="padding:1px 7px;border-radius:999px;background:#F1F5F9;border:1px solid #CBD5E1;color:#334155;font-weight:700;">Ref: {{ $row['reference_no'] }}</span>
                                                                @endif
                                                                @if(!empty($row['remarks']))
                                                                    <span>{{ $row['remarks'] }}</span>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td class="adv-num adv-debit">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}</td>
                                                    <td class="adv-num adv-credit">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}</td>
                                                    <td class="adv-num" style="color:#DC2626;">Rs. {{ number_format($row['running_balance'], 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="6" style="text-align:center;padding:24px;color:#065F46;font-weight:700;background:#F0FDF4;">{{ ($ledger['settled_count'] ?? 0) > 0 && empty($showSettled) ? 'All prior advance cycles for this customer are completely settled (Net Balance: Rs. 0.00).' : 'No ledger entries recorded for this customer yet.' }}</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TOTAL SUMMARY Bar with Orange Net Balance Box --}}
                                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#EEF5FF;border:1.5px solid #B6D4F6;border-radius:10px;padding:10px 14px;margin-top:10px;">
                                    <div style="font-weight:800;font-size:13.5px;color:#0B2863;">Total Summary:</div>
                                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:18px;">
                                        <span style="font-weight:800;font-size:13.5px;color:#DC2626;">Rs. {{ number_format($ledger['total_debit'], 2) }}</span>
                                        <span style="font-weight:800;font-size:13.5px;color:#15803D;">Rs. {{ number_format($ledger['total_credit'], 2) }}</span>
                                        <span style="padding:7px 18px;border-radius:8px;background:#F97316;color:#FFFFFF;font-weight:800;font-size:14px;">
                                            Net Rs. {{ number_format($ledger['net_outstanding'], 2) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Dual Signature Sign-off Lines --}}
                                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:24px;margin-top:46px;padding:0 14px;">
                                    <div style="width:230px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-size:12.5px;font-weight:800;">
                                        Prepared By (Authorized Sign)
                                    </div>
                                    <div style="width:230px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-size:12.5px;font-weight:800;">
                                        Customer Acknowledgement
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
