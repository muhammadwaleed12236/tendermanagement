<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 340px;">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Sales Register — Tender Wise (Supply to Department)',
                'pageSubtitle' => 'Complete record of department supply sales invoices, received amounts, and receivables',
                'searchAction' => route('tsp.sales.index'),
                'searchPlaceholder' => 'Search Sales No., SO No., Tender No., Item...'
            ])

            {{-- FILTERS --}}
            <form method="GET" action="{{ route('tsp.sales.index') }}" class="tsp-filter-bar tsp-no-print">
                <div class="tsp-f-group">
                    <label class="tsp-f-label">Tender No.</label>
                    <select name="tender_id" class="tsp-select">
                        <option value="">All Tenders</option>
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
                    <a href="{{ route('tsp.sales.export', request()->query()) }}" class="tsp-btn tsp-btn-green">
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
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 5-6"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Sales (Supply)</div><div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-2">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="m9 15 2 2 4-4"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Received</div><div class="tsp-kpi-val">Rs. {{ number_format($totalReceived, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-4">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Remaining Receivable</div><div class="tsp-kpi-val">Rs. {{ number_format($remainingReceivable, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-5">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/><path d="M8 10h8M8 14h6"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Invoices</div><div class="tsp-kpi-val">{{ $totalInvoices }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-3">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Items</div><div class="tsp-kpi-val">{{ $totalItems }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
            </div>

            {{-- SALES REGISTER TABLE --}}
            <div class="tsp-card">
                <div class="tsp-card-strip">
                    <div class="tsp-tab-group">
                        <div class="tsp-curved-tab">
                            <span class="tsp-curved-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/><path d="M8 10h8M8 14h6"/></svg>
                            </span>
                            <span>Sales Register (Tender Wise)</span>
                        </div>
                        <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                    <div class="tsp-strip-actions">
                        <a href="{{ route('tsp.sales.create', ['tender_id' => request('tender_id')]) }}" class="tsp-btn tsp-btn-blue tsp-no-print">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                            <span>New Sales Entry</span>
                        </a>
                    </div>
                </div>
                <div class="tsp-table-outer">
                    <div class="tsp-table-wrap">
                        <table class="tsp-table tsp-table-wide">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Sales No.</th>
                                    <th>Tender No.</th>
                                    <th class="left">Tender Title</th>
                                    <th>Department Name</th>
                                    <th>Sales Date</th>
                                    <th>Items</th>
                                    <th class="right">Sales Amount (Rs.)</th>
                                    <th class="right">Received Amount (Rs.)</th>
                                    <th class="right">Remaining (Rs.)</th>
                                    <th class="tsp-no-print">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sales as $idx => $s)
                                    @php $recTotal = $s->total_received + (float) $s->advance_amount; @endphp
                                    <tr>
                                        <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:500; color:#0B2863;">{{ $s->sales_no }}</td>
                                        <td>{{ $s->tender?->effective_tender_no ?? '—' }}</td>
                                        <td class="left">{{ Str::limit($s->tender?->title ?? '—', 44) }}</td>
                                        <td>{{ $s->tender?->department?->name ?? '—' }}</td>
                                        <td>{{ optional($s->sales_date)->format('d M Y') }}</td>
                                        <td>{{ $s->items->count() }}</td>
                                        <td class="right" style="font-weight:500;">{{ number_format($s->total_amount, 0) }}</td>
                                        <td class="right">{{ number_format($recTotal, 0) }}</td>
                                        <td class="right" style="font-weight:500; color:{{ $s->remaining_receivable > 0 ? '#B91C1C' : '#15803D' }};">{{ number_format($s->remaining_receivable, 0) }}</td>
                                        <td class="tsp-no-print">
                                            <div class="tsp-act-group">
                                                <a href="{{ route('tsp.sales.show', $s) }}" class="tsp-circle-btn tsp-circle-view" title="View / Print Sales Invoice">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                                </a>
                                                <a href="{{ route('tsp.sales.edit', $s) }}" class="tsp-circle-btn tsp-circle-edit" title="Edit Sales Entry">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                                </a>
                                                <form method="POST" action="{{ route('tsp.sales.destroy', $s) }}" onsubmit="return confirm('Delete sales invoice {{ $s->sales_no }}?');" style="display:inline;">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="tsp-circle-btn tsp-circle-del" title="Delete Invoice">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="11" style="padding:26px;">No sales invoices match the selected filters.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="6" class="right">Total</td>
                                    <td>{{ $totalItems }}</td>
                                    <td class="right">{{ number_format($totalSales, 0) }}</td>
                                    <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalReceived, 0) }}</td>
                                    <td class="right" style="background:#FEE2E2; color:#991B1B;">{{ number_format($remainingReceivable, 0) }}</td>
                                    <td class="tsp-no-print"></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TENDER WISE SALES SUMMARY + CHART --}}
            @php $maxSaleChart = max($totalSales, $totalReceived, 1); @endphp
            <div style="display:grid; grid-template-columns: 1.2fr 0.85fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                </span>
                                <span>Tender Wise Sales Summary</span>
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
                                        <th class="right">Sales Amount (Rs.)</th>
                                        <th class="right">Received Amount (Rs.)</th>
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
                                            <td class="right" style="font-weight:500;">{{ number_format($sum['sales_amount'], 0) }}</td>
                                            <td class="right">{{ number_format($sum['received_amount'], 0) }}</td>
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
                                <span>Sales vs Receipt</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="height:190px; padding:24px 20px 8px; display:flex; align-items:flex-end; justify-content:center; gap:50px; border-bottom:1.5px solid #CBD5E1;">
                        <div style="width:88px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#1D75F0,#0C52C9); height:{{ max(16, round(($totalSales/$maxSaleChart)*130)) }}px; position:relative;">
                            <span style="position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-size:11.5px;font-weight:800;white-space:nowrap;">Rs. {{ number_format($totalSales,0) }}</span>
                        </div>
                        <div style="width:88px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#22C55E,#15803D); height:{{ max(16, round(($totalReceived/$maxSaleChart)*130)) }}px; position:relative;">
                            <span style="position:absolute;top:-20px;left:50%;transform:translateX(-50%);font-size:11.5px;font-weight:800;white-space:nowrap;">Rs. {{ number_format($totalReceived,0) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:64px; padding:9px; font-size:12px; font-weight:700; color:#0B2863;">
                        <span>Sales Amount</span><span>Received Amount</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
