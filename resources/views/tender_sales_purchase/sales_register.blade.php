<x-app-layout>
    <div class="tsp-page">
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

                <div style="display:flex; gap:7px;">
                    <button type="submit" class="tsp-btn tsp-btn-blue">Search</button>
                    <a href="{{ route('tsp.sales.export', request()->query()) }}" class="tsp-btn tsp-btn-green">Excel</a>
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">Print</button>
                </div>
            </form>

            {{-- 5 KPI CARDS --}}
            <div class="tsp-kpi-row-5">
                <div class="tsp-kpi-box tsp-kpi-1"><div><div class="tsp-kpi-label">Total Sales (Supply)</div><div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-2"><div><div class="tsp-kpi-label">Total Received</div><div class="tsp-kpi-val">Rs. {{ number_format($totalReceived, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-4"><div><div class="tsp-kpi-label">Remaining Receivable</div><div class="tsp-kpi-val">Rs. {{ number_format($remainingReceivable, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-5"><div><div class="tsp-kpi-label">Total Invoices</div><div class="tsp-kpi-val">{{ $totalInvoices }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-3"><div><div class="tsp-kpi-label">Total Items</div><div class="tsp-kpi-val">{{ $totalItems }}</div></div></div>
            </div>

            {{-- SALES REGISTER TABLE --}}
            <div class="tsp-card">
                <div class="tsp-card-strip">
                    <div class="tsp-curved-tab"><span>Sales Register (Tender Wise)</span></div>
                    <a href="{{ route('tsp.sales.create', ['tender_id' => request('tender_id')]) }}" class="tsp-btn tsp-btn-blue tsp-no-print" style="margin:5px 0;">+ New Sales Entry</a>
                </div>
                <div class="tsp-table-wrap">
                    <table class="tsp-table">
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
                                    <td style="font-weight:700; color:#0B2863;">{{ $s->sales_no }}</td>
                                    <td>{{ $s->tender?->effective_tender_no ?? '—' }}</td>
                                    <td class="left">{{ Str::limit($s->tender?->title ?? '—', 44) }}</td>
                                    <td>{{ $s->tender?->department?->name ?? '—' }}</td>
                                    <td>{{ optional($s->sales_date)->format('d M Y') }}</td>
                                    <td>{{ $s->items->count() }}</td>
                                    <td class="right" style="font-weight:600;">{{ number_format($s->total_amount, 0) }}</td>
                                    <td class="right">{{ number_format($recTotal, 0) }}</td>
                                    <td class="right" style="font-weight:700; color:{{ $s->remaining_receivable > 0 ? '#B91C1C' : '#15803D' }};">{{ number_format($s->remaining_receivable, 0) }}</td>
                                    <td class="tsp-no-print">
                                        <div class="tsp-act-group">
                                            <a href="{{ route('tsp.sales.show', $s) }}" class="tsp-circle-btn tsp-circle-view" title="View / Print Sales Invoice">👁</a>
                                            <a href="{{ route('tsp.sales.edit', $s) }}" class="tsp-circle-btn tsp-circle-edit" title="Edit Sales Entry">✎</a>
                                            <form method="POST" action="{{ route('tsp.sales.destroy', $s) }}" onsubmit="return confirm('Delete sales invoice {{ $s->sales_no }}?');" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="tsp-circle-btn tsp-circle-del" title="Delete Invoice" style="border:1px solid #EF9A9A;">🗑</button>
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

            {{-- TENDER WISE SALES SUMMARY + CHART --}}
            @php $maxSaleChart = max($totalSales, $totalReceived, 1); @endphp
            <div style="display:grid; grid-template-columns: 1.2fr 0.85fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Tender Wise Sales Summary</span></div></div>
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
                                        <td style="font-weight:700; color:#0B2863;">{{ $sum['tender_no'] }}</td>
                                        <td class="left">{{ Str::limit($sum['title'], 36) }}</td>
                                        <td class="right">{{ number_format($sum['award_value'], 0) }}</td>
                                        <td class="right" style="font-weight:700;">{{ number_format($sum['sales_amount'], 0) }}</td>
                                        <td class="right">{{ number_format($sum['received_amount'], 0) }}</td>
                                        <td class="right" style="background:#FEE2E2; color:#991B1B; font-weight:700;">{{ number_format($sum['remaining'], 0) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" style="padding:18px;">No data available.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Sales vs Receipt</span></div></div>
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
