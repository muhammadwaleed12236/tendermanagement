<x-app-layout>
    <div class="tsp-page">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Sales & Purchase Analysis (Graphs & Trends)',
                'pageSubtitle' => 'Monthly trends, sales-cost breakdown, and tender-wise financial comparison',
                'searchAction' => route('tsp.analysis'),
                'searchPlaceholder' => 'Search Tender No., Title, Department...'
            ])

            {{-- FILTERS WITH AUTO PERIOD SELECTOR --}}
            <form method="GET" action="{{ route('tsp.analysis') }}" class="tsp-filter-bar tsp-no-print">
                <div class="tsp-f-group">
                    <label class="tsp-f-label">Tender No.</label>
                    <select name="tender_id" class="tsp-select">
                        <option value="">All Tenders</option>
                        @foreach($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ (string) request('tender_id') === (string) $t->id ? 'selected' : '' }}>{{ $t->effective_tender_no }}</option>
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
                    <label class="tsp-f-label">Period</label>
                    <select name="period" id="anPeriodSelect" class="tsp-select" onchange="anApplyPeriod(this.value)">
                        @foreach(['all' => 'All Time', 'this_month' => 'This Month', 'last_3_months' => 'Last 3 Months', 'last_6_months' => 'Last 6 Months', 'this_year' => 'This Year', 'custom' => 'Custom Range'] as $pk => $pl)
                            <option value="{{ $pk }}" {{ request('period', 'all') === $pk ? 'selected' : '' }}>{{ $pl }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="tsp-f-group" style="min-width:135px; flex:0.8 1 140px;">
                    <label class="tsp-f-label">From Date</label>
                    <input type="date" name="from_date" id="anFromDate" value="{{ request('from_date') }}" class="tsp-input">
                </div>
                <div class="tsp-f-group" style="min-width:135px; flex:0.8 1 140px;">
                    <label class="tsp-f-label">To Date</label>
                    <input type="date" name="to_date" id="anToDate" value="{{ request('to_date') }}" class="tsp-input">
                </div>
                <div style="display:flex; gap:7px;">
                    <button type="submit" class="tsp-btn tsp-btn-blue">Search</button>
                    <a href="{{ route('tsp.analysis.export', request()->query()) }}" class="tsp-btn tsp-btn-green">Excel</a>
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">Print</button>
                </div>
            </form>

            {{-- 6 KPI CARDS --}}
            <div class="tsp-kpi-row-6">
                <div class="tsp-kpi-box tsp-kpi-1"><div><div class="tsp-kpi-label">Total Purchase</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-2"><div><div class="tsp-kpi-label">Total Sales</div><div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-4"><div><div class="tsp-kpi-label">Gross Profit</div><div class="tsp-kpi-val">Rs. {{ number_format($grossProfit, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-3"><div><div class="tsp-kpi-label">Profit Margin</div><div class="tsp-kpi-val">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-5"><div><div class="tsp-kpi-label">No. of Tenders</div><div class="tsp-kpi-val">{{ $tenderCount }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-6"><div><div class="tsp-kpi-label">Total Items</div><div class="tsp-kpi-val">{{ $totalItems }}</div></div></div>
            </div>

            {{-- TOP CHARTS ROW: LAST 6 MONTHS BAR TREND + SALES DONUT (COST + PROFIT ONLY) --}}
            @php
                $mMax = max($monthlySeries->max('sales'), $monthlySeries->max('purchase'), 1);
                $anCostPct = $totalSales > 0 ? round(min(100, max(0, ($totalPurchase / $totalSales) * 100)), 2) : 0;
                $anProfPct = $totalSales > 0 ? round(max(0, 100 - $anCostPct), 2) : 0;
            @endphp
            <div style="display:grid; grid-template-columns: 1.25fr 0.9fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-curved-tab"><span>Monthly Sales vs Purchase Trend (Last 6 Months)</span></div>
                    </div>
                    <div style="padding:18px 20px 14px;">
                        <div style="height:175px; display:flex; align-items:flex-end; justify-content:space-around; gap:10px; border-bottom:1.5px solid #CBD5E1; padding-bottom:6px;">
                            @foreach($monthlySeries as $ms)
                                <div style="display:flex; align-items:flex-end; gap:5px;">
                                    <div title="Sales: Rs. {{ number_format($ms['sales'],0) }}" style="width:24px; border-radius:4px 4px 0 0; background:#1D75F0; height:{{ max(8, round(($ms['sales']/$mMax)*140)) }}px;"></div>
                                    <div title="Purchase: Rs. {{ number_format($ms['purchase'],0) }}" style="width:24px; border-radius:4px 4px 0 0; background:#16A34A; height:{{ max(8, round(($ms['purchase']/$mMax)*140)) }}px;"></div>
                                </div>
                            @endforeach
                        </div>
                        <div style="display:flex; justify-content:space-around; margin-top:7px; font-size:11px; font-weight:700; color:#0B2863;">
                            @foreach($monthlySeries as $ms)
                                <span>{{ $ms['label'] }}</span>
                            @endforeach
                        </div>
                        <div style="display:flex; justify-content:center; gap:24px; margin-top:10px; font-size:11.5px; font-weight:700;">
                            <span style="color:#1D75F0;">■ Sales Amount</span>
                            <span style="color:#16A34A;">■ Purchase Cost</span>
                        </div>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-curved-tab"><span>Amount Breakdown (Sales Split)</span></div>
                    </div>
                    <div style="padding:24px 18px; display:flex; align-items:center; justify-content:center; gap:24px; flex-wrap:wrap;">
                        <div style="width:154px; height:154px; border-radius:50%; background:conic-gradient(#1D75F0 0% {{ $anCostPct }}%, #16A34A {{ $anCostPct }}% 100%); display:flex; align-items:center; justify-content:center;">
                            <div style="width:98px; height:98px; border-radius:50%; background:#FFFFFF; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
                                <div style="font-size:11px; font-weight:700; color:#475569;">Total Sales</div>
                                <div style="font-size:13px; font-weight:800; color:#0B2863;">Rs. {{ number_format($totalSales, 0) }}</div>
                            </div>
                        </div>
                        <div style="display:grid; gap:12px; font-size:12.5px;">
                            <div>
                                <div style="font-weight:700; color:#1D75F0;">Purchase Cost</div>
                                <div style="font-weight:700; color:#0F172A;">Rs. {{ number_format($totalPurchase, 0) }} ({{ $anCostPct }}%)</div>
                            </div>
                            <div>
                                <div style="font-weight:700; color:#16A34A;">Gross Profit</div>
                                <div style="font-weight:700; color:#0F172A;">Rs. {{ number_format($grossProfit, 0) }} ({{ $anProfPct }}%)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOTTOM CHARTS ROW: PROFIT TREND + TENDER WISE COMPARISON --}}
            @php $pMax = max($monthlySeries->max('profit'), 1); @endphp
            <div style="display:grid; grid-template-columns: 1fr 1.15fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Profit Trend (Last 6 Months)</span></div></div>
                    <div class="tsp-table-wrap">
                        <table class="tsp-table">
                            <thead>
                                <tr>
                                    <th class="left">Month</th>
                                    <th class="right">Sales (Rs.)</th>
                                    <th class="right">Purchase (Rs.)</th>
                                    <th class="right">Gross Profit (Rs.)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($monthlySeries as $ms)
                                    <tr>
                                        <td class="left" style="font-weight:700;">{{ $ms['label'] }}</td>
                                        <td class="right">{{ number_format($ms['sales'], 0) }}</td>
                                        <td class="right">{{ number_format($ms['purchase'], 0) }}</td>
                                        <td class="right" style="font-weight:700; color:{{ $ms['profit'] >= 0 ? '#15803D' : '#B91C1C' }};">{{ number_format($ms['profit'], 0) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Tender Wise Comparison</span></div></div>
                    <div class="tsp-table-wrap">
                        <table class="tsp-table">
                            <thead>
                                <tr>
                                    <th class="left">Tender No.</th>
                                    <th class="right">Award Value (Rs.)</th>
                                    <th class="right">Sales Amount (Rs.)</th>
                                    <th class="right">Purchase Cost (Rs.)</th>
                                    <th class="right">Gross Profit (Rs.)</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows->take(6) as $r)
                                    <tr>
                                        <td class="left" style="font-weight:700; color:#0B2863;">{{ $r['tender_no'] }}</td>
                                        <td class="right">{{ number_format($r['award_value'], 0) }}</td>
                                        <td class="right">{{ number_format($r['sales_amount'], 0) }}</td>
                                        <td class="right">{{ number_format($r['purchase_cost'], 0) }}</td>
                                        <td class="right" style="font-weight:700; color:#15803D;">{{ number_format($r['gross_profit'], 0) }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" style="padding:20px;">No tender records found.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script>
        function anApplyPeriod(p) {
            var now = new Date();
            var fmt = function (d) { return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0'); };
            var fromEl = document.getElementById('anFromDate');
            var toEl = document.getElementById('anToDate');
            if (p === 'this_month') {
                fromEl.value = fmt(new Date(now.getFullYear(), now.getMonth(), 1));
                toEl.value = fmt(new Date(now.getFullYear(), now.getMonth() + 1, 0));
            } else if (p === 'last_3_months') {
                fromEl.value = fmt(new Date(now.getFullYear(), now.getMonth() - 2, 1));
                toEl.value = fmt(now);
            } else if (p === 'last_6_months') {
                fromEl.value = fmt(new Date(now.getFullYear(), now.getMonth() - 5, 1));
                toEl.value = fmt(now);
            } else if (p === 'this_year') {
                fromEl.value = now.getFullYear() + '-01-01';
                toEl.value = now.getFullYear() + '-12-31';
            } else if (p === 'all') {
                fromEl.value = '';
                toEl.value = '';
            }
        }
    </script>
</x-app-layout>
