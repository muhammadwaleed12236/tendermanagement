<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 340px;">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Tender Purchase Register — Tender Wise',
                'pageSubtitle' => 'Complete record of vendor purchases, paid amounts, and remaining payables across awarded tenders',
                'searchAction' => route('tsp.purchases.index'),
                'searchPlaceholder' => 'Search Purchase No., Tender No., Vendor, Item...'
            ])

            {{-- FILTERS --}}
            <form method="GET" action="{{ route('tsp.purchases.index') }}" class="tsp-filter-bar tsp-no-print">
                <div class="tsp-f-group">
                    <label class="tsp-f-label">Tender No.</label>
                    <select name="tender_id" class="tsp-select">
                        <option value="">All Awarded Tenders</option>
                        @foreach($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ (string) request('tender_id') === (string) $t->id ? 'selected' : '' }}>
                                {{ $t->effective_tender_no }} &ndash; {{ Str::limit($t->title, 32) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="tsp-f-group">
                    <label class="tsp-f-label">Department</label>
                    <select name="department_id" class="tsp-select">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ (string) request('department_id') === (string) $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tsp-f-group">
                    <label class="tsp-f-label">Vendor / Shop</label>
                    <select name="vendor_id" class="tsp-select">
                        <option value="">All Vendors</option>
                        @foreach($vendors as $v)
                            <option value="{{ $v->id }}" {{ (string) request('vendor_id') === (string) $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="tsp-f-group" style="min-width:135px; flex:0.8 1 140px;">
                    <label class="tsp-f-label">From Date</label>
                    <input type="date" name="from_date" value="{{ request('from_date') }}" class="tsp-input">
                </div>

                <div class="tsp-f-group" style="min-width:135px; flex:0.8 1 140px;">
                    <label class="tsp-f-label">To Date</label>
                    <input type="date" name="to_date" value="{{ request('to_date') }}" class="tsp-input">
                </div>

                <div style="display:flex; gap:8px;">
                    <button type="submit" class="tsp-btn tsp-btn-blue">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/></svg>
                        <span>Search</span>
                    </button>
                    <a href="{{ route('tsp.purchases.export', request()->query()) }}" class="tsp-btn tsp-btn-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13l4 4m0-4-4 4"/></svg>
                        <span>Excel</span>
                    </a>
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <span>Print</span>
                    </a>
                </div>
            </form>

            {{-- 5 LOCK PDF WAVE KPI CARDS --}}
            <div class="tsp-kpi-row-5">
                <div class="tsp-kpi-box tsp-kpi-1">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.2 11a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Purchase</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-2">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="m9 15 2 2 4-4"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Paid</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPaid, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-4">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Remaining Payable</div><div class="tsp-kpi-val">Rs. {{ number_format($remainingPayable, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-5">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l2-5h14l2 5"/><path d="M4 9v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9"/><path d="M9 21v-6h6v6"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Vendors</div><div class="tsp-kpi-val">{{ $totalVendors }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-3">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Items</div><div class="tsp-kpi-val">{{ $totalItems }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
            </div>

            {{-- PURCHASE REGISTER TABLE --}}
            <div class="tsp-card">
                <div class="tsp-card-strip">
                    <div class="tsp-tab-group">
                        <div class="tsp-curved-tab">
                            <span class="tsp-curved-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2h9l5 5v15a1 1 0 0 1-1 1H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M14 2v6h6"/><path d="M8 13h8M8 17h5"/></svg>
                            </span>
                            <span>Purchase Register (Tender Wise)</span>
                        </div>
                        <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div class="tsp-strip-actions">
                        <a href="{{ route('tsp.purchases.create', ['tender_id' => request('tender_id')]) }}" class="tsp-btn tsp-btn-blue tsp-no-print">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                            <span>New Purchase Entry</span>
                        </a>
                    </div>
                </div>
                <div class="tsp-table-outer">
                    <div class="tsp-table-wrap">
                        <table class="tsp-table tsp-table-wide">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Purchase No.</th>
                                    <th>Tender No.</th>
                                    <th class="left">Tender Title</th>
                                    <th>Department Name</th>
                                    <th class="left">Vendor / Shop Name</th>
                                    <th>Purchase Date</th>
                                    <th>Items</th>
                                    <th class="right">Purchase Amount (Rs.)</th>
                                    <th class="right">Paid Amount (Rs.)</th>
                                    <th class="right">Remaining (Rs.)</th>
                                    <th class="tsp-no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($purchases as $idx => $p)
                                    <tr>
                                        <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:500; color:#0B2863;">{{ $p->purchase_no }}</td>
                                        <td>{{ $p->tender?->effective_tender_no ?? '—' }}</td>
                                        <td class="left">{{ Str::limit($p->tender?->title ?? '—', 42) }}</td>
                                        <td>{{ $p->tender?->department?->name ?? '—' }}</td>
                                        <td class="left">{{ $p->vendor?->name ?? '—' }}</td>
                                        <td>{{ optional($p->purchase_date)->format('d M Y') }}</td>
                                        <td>{{ $p->items->count() }}</td>
                                        <td class="right" style="font-weight:500;">{{ number_format($p->total_amount, 0) }}</td>
                                        <td class="right">{{ number_format($p->total_paid, 0) }}</td>
                                        <td class="right" style="font-weight:500; color:{{ $p->remaining_payable > 0 ? '#B91C1C' : '#15803D' }};">{{ number_format($p->remaining_payable, 0) }}</td>
                                        <td class="tsp-no-print">
                                            <div class="tsp-act-group">
                                                <a href="{{ route('tsp.dashboard', ['tender_id' => $p->tender_id]) }}" class="tsp-circle-btn tsp-circle-view" title="View on Dashboard">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                                </a>
                                                <a href="{{ route('tsp.purchases.edit', $p) }}" class="tsp-circle-btn tsp-circle-edit" title="Edit Purchase">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                                </a>
                                                <form method="POST" action="{{ route('tsp.purchases.destroy', $p) }}" onsubmit="return confirm('Delete purchase {{ $p->purchase_no }}?');" style="display:inline;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="tsp-circle-btn tsp-circle-del" title="Delete Purchase">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="12" style="padding:26px;">No purchase records match the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="7" class="right">Total</td>
                                    <td>{{ $totalItems }}</td>
                                    <td class="right">{{ number_format($totalPurchase, 0) }}</td>
                                    <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalPaid, 0) }}</td>
                                    <td class="right" style="background:#FEE2E2; color:#991B1B;">{{ number_format($remainingPayable, 0) }}</td>
                                    <td class="tsp-no-print"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TENDER WISE PURCHASE SUMMARY + CHART --}}
            @php $maxSumVal = max($totalPurchase, 1); @endphp
            <div style="display:grid; grid-template-columns: 1.2fr 0.85fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                </span>
                                <span>Tender Wise Purchase Summary</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Tender No.</th>
                                        <th class="left">Tender Title</th>
                                        <th class="right">Award Value (Rs.)</th>
                                        <th class="right">Purchase Amount (Rs.)</th>
                                        <th class="right">Paid Amount (Rs.)</th>
                                        <th class="right">Remaining (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($tenderSummaries as $idx => $sum)
                                        <tr>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:500; color:#0B2863;">{{ $sum['tender_no'] }}</td>
                                            <td class="left">{{ Str::limit($sum['title'], 36) }}</td>
                                            <td class="right">{{ number_format($sum['award_value'], 0) }}</td>
                                            <td class="right" style="font-weight:500;">{{ number_format($sum['purchase_amount'], 0) }}</td>
                                            <td class="right">{{ number_format($sum['paid_amount'], 0) }}</td>
                                            <td class="right" style="background:#FEE2E2; color:#991B1B; font-weight:500;">{{ number_format($sum['remaining'], 0) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" style="padding:18px;">No data available.</td></tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20h-19"/></svg>
                                </span>
                                <span>Purchase vs Payment</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="height:190px; padding:24px 20px 8px; display:flex; align-items:flex-end; justify-content:center; gap:34px; border-bottom:1.5px solid #CBD5E1;">
                        <div style="width:68px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#1D75F0,#0C52C9); height:{{ max(16, round(($totalPurchase/$maxSumVal)*130)) }}px; position:relative;">
                            <span style="position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-size:11px;font-weight:800;white-space:nowrap;">Rs. {{ number_format($totalPurchase,0) }}</span>
                        </div>
                        <div style="width:68px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#22C55E,#15803D); height:{{ max(16, round(($totalPaid/$maxSumVal)*130)) }}px; position:relative;">
                            <span style="position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-size:11px;font-weight:800;white-space:nowrap;">Rs. {{ number_format($totalPaid,0) }}</span>
                        </div>
                        <div style="width:68px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#F59E0B,#D97706); height:{{ max(16, round(($remainingPayable/$maxSumVal)*130)) }}px; position:relative;">
                            <span style="position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-size:11px;font-weight:800;white-space:nowrap;">Rs. {{ number_format($remainingPayable,0) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:32px; padding:9px; font-size:11.5px; font-weight:700; color:#0B2863;">
                        <span>Purchase Amount</span><span>Paid Amount</span><span>Remaining Payable</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
