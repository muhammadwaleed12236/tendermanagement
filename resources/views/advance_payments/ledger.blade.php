<x-app-layout>
    <div class="adv-shell">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', [
                'breadcrumbs' => ['Advance Payment Management', 'Ledger', 'Customer Statement']
            ])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    {{-- Search Customer Statement Card (State 1 & Persistent Top Filter) --}}
                    <div class="adv-panel no-print">
                        <div class="adv-panel-head">
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                <span>Search Customer Statement</span>
                            </h2>
                        </div>
                        <form method="GET" action="{{ route('advance-payments.ledger') }}" class="adv-panel-body">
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
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                        <span>View Statement</span>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    @if(!$selectedCustomer)
                        {{-- State 1: No Customer Selected Empty State (Figure 1 Ledger PDF) --}}
                        <div class="adv-panel">
                            <div class="adv-panel-body" style="padding:56px 24px;text-align:center;">
                                <svg width="56" height="56" fill="#cbd5e1" viewBox="0 0 24 24" style="margin:0 auto 12px;"><path d="M10 4H4c-1.11 0-2 .89-2 2v12c0 1.11.89 2 2 2h16c1.11 0 2-.89 2-2V8c0-1.11-.89-2-2-2h-8l-2-2z"/></svg>
                                <h3 style="margin:0 0 6px;font-size:1.18rem;font-weight:800;color:#0e2443;">No Customer Selected</h3>
                                <p style="margin:0 auto;max-width:490px;font-size:0.84rem;color:#475569;line-height:1.5;">
                                    Customer ka Ledger Statement dekhne ke liye upar diye gaye fields mein Contact Person, Contact No., Cost Centre aur Department select karain aur &ldquo;View Statement&rdquo; par click karain.
                                </p>
                            </div>
                        </div>
                    @else
                        {{-- State 2: Loaded Customer Statement (Ledger) matching Figure 2 Ledger PDF --}}
                        <div class="adv-panel">
                            <div class="adv-panel-head no-print">
                                <h2 class="adv-panel-title">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13"/></svg>
                                    <span>Customer Statement (Ledger)</span>
                                </h2>
                                <div class="adv-panel-actions">
                                    <a href="https://wa.me/?text={{ urlencode($whatsappText) }}" target="_blank" class="adv-btn adv-btn-green adv-btn-sm">Share on WhatsApp</a>
                                    <a href="{{ route('advance-payments.ledger.print', ['customer_id' => $selectedCustomer->id]) }}" target="_blank" class="adv-btn adv-btn-white adv-btn-sm">Print Statement</a>
                                    <a href="{{ route('advance-payments.ledger.export', ['customer_id' => $selectedCustomer->id]) }}" class="adv-btn adv-btn-blue adv-btn-sm">Export to Excel</a>
                                </div>
                            </div>

                            <div class="adv-panel-body" style="padding:20px 24px;">
                                {{-- Masthead + Orange LEDGER ACCOUNT Badge --}}
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;margin-bottom:16px;">
                                    <div>
                                        <h2 style="margin:0;font-size:1.35rem;font-weight:900;color:#083d91;letter-spacing:0.01em;">{{ strtoupper($companyCtx['name']) }}</h2>
                                        <div style="font-size:0.78rem;font-weight:700;color:#1e293b;">{{ strtoupper($companyCtx['tagline']) }}</div>
                                        <div style="font-size:0.76rem;color:#64748b;">{{ $companyCtx['address'] }}</div>
                                    </div>
                                    <div style="text-align:right;">
                                        <span style="display:inline-block;padding:6px 18px;border-radius:7px;background:#f97316;color:#ffffff;font-weight:900;font-size:0.86rem;letter-spacing:0.03em;">LEDGER ACCOUNT</span>
                                        <div style="margin-top:6px;font-size:0.76rem;color:#475569;">Date Generated: <strong>{{ now()->format('d-M-Y') }}</strong></div>
                                    </div>
                                </div>

                                {{-- 4-Column Customer Metadata Strip --}}
                                <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;padding:12px 16px;background:#f0f6ff;border:1px solid #d5e3f4;border-radius:9px;margin-bottom:16px;">
                                    <div><div style="font-size:0.72rem;color:#475569;">Contact Person:</div><div style="font-size:0.86rem;font-weight:800;color:#0e2443;">{{ $customerProfile['contact_person'] }}</div></div>
                                    <div><div style="font-size:0.72rem;color:#475569;">Contact No.:</div><div style="font-size:0.86rem;font-weight:800;color:#0e2443;">{{ $customerProfile['mobile'] }}</div></div>
                                    <div><div style="font-size:0.72rem;color:#475569;">Cost Centre:</div><div style="font-size:0.86rem;font-weight:800;color:#0e2443;">{{ $customerProfile['code'] }}</div></div>
                                    <div><div style="font-size:0.72rem;color:#475569;">Department Name:</div><div style="font-size:0.86rem;font-weight:800;color:#0e2443;">{{ $selectedCustomer->name }}</div></div>
                                </div>

                                {{-- Chronological Ledger Table (Opening Balance -> Rows -> TOTAL SUMMARY + Orange Net Rs.) --}}
                                <div class="adv-table-wrap">
                                    <table class="adv-table">
                                        <thead>
                                            <tr>
                                                <th>S. No.</th>
                                                <th>Date</th>
                                                <th>Description / Remarks</th>
                                                <th style="text-align:right;">Debit (+)<div style="font-size:0.65rem;color:#fca5a5;">Udhar</div></th>
                                                <th style="text-align:right;">Credit (-)<div style="font-size:0.65rem;color:#86efac;">Payment</div></th>
                                                <th style="text-align:right;">Running Balance</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr style="background:#f8fafc;color:#475569;font-style:italic;">
                                                <td>-</td>
                                                <td>-</td>
                                                <td>Opening Balance</td>
                                                <td class="adv-num">-</td>
                                                <td class="adv-num">-</td>
                                                <td class="adv-num">Rs. 0.00</td>
                                            </tr>
                                            @forelse($ledger['rows'] as $i => $row)
                                                <tr>
                                                    <td style="font-weight:700;">{{ $i + 1 }}</td>
                                                    <td style="white-space:nowrap;">{{ $row['date_formatted'] }}</td>
                                                    <td style="font-weight:700;">{{ $row['description'] }}</td>
                                                    <td class="adv-num adv-debit">{{ $row['debit'] > 0 ? number_format($row['debit'], 2) : '-' }}</td>
                                                    <td class="adv-num adv-credit">{{ $row['credit'] > 0 ? number_format($row['credit'], 2) : '-' }}</td>
                                                    <td class="adv-num" style="color:#dc2626;">Rs. {{ number_format($row['running_balance'], 2) }}</td>
                                                </tr>
                                            @empty
                                                <tr><td colspan="6" style="text-align:center;padding:24px;color:#64748b;">No ledger entries recorded for this customer yet.</td></tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- TOTAL SUMMARY Bar with Orange Net Balance Box --}}
                                <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;background:#eef5ff;border:1px solid #d5e3f4;border-radius:0 0 9px 9px;padding:10px 14px;">
                                    <div style="font-weight:900;font-size:0.86rem;color:#083d91;">TOTAL SUMMARY:</div>
                                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:18px;">
                                        <span style="font-weight:800;font-size:0.86rem;color:#dc2626;">Rs. {{ number_format($ledger['total_debit'], 2) }}</span>
                                        <span style="font-weight:800;font-size:0.86rem;color:#16a34a;">Rs. {{ number_format($ledger['total_credit'], 2) }}</span>
                                        <span style="padding:7px 18px;border-radius:7px;background:#f97316;color:#ffffff;font-weight:900;font-size:0.9rem;">
                                            Net Rs. {{ number_format($ledger['net_outstanding'], 2) }}
                                        </span>
                                    </div>
                                </div>

                                {{-- Dual Signature Sign-off Lines --}}
                                <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:24px;margin-top:46px;padding:0 14px;">
                                    <div style="width:230px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-size:0.78rem;font-weight:800;">
                                        Prepared By (Authorized Sign)
                                    </div>
                                    <div style="width:230px;border-top:1px solid #64748b;padding-top:6px;text-align:center;font-size:0.78rem;font-weight:800;">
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
