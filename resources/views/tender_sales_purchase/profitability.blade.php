<x-app-layout>
    <div class="tsp-page">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Tender Wise Value Summary & Profitability',
                'pageSubtitle' => 'Compare tender award values, purchase costs, supply sales, gross profit, and overall profit margin',
                'searchAction' => route('tsp.profitability'),
                'searchPlaceholder' => 'Search Tender No., Title, Department...'
            ])

            {{-- FILTERS --}}
            <form method="GET" action="{{ route('tsp.profitability') }}" class="tsp-filter-bar tsp-no-print">
                <div class="tsp-f-group">
                    <label class="tsp-f-label">Tender No.</label>
                    <select name="tender_id" class="tsp-select">
                        <option value="">All Tenders</option>
                        @foreach($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ (string) request('tender_id') === (string) $t->id ? 'selected' : '' }}>{{ $t->effective_tender_no }} &ndash; {{ Str::limit($t->title, 30) }}</option>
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
                    <a href="{{ route('tsp.profitability.export', request()->query()) }}" class="tsp-btn tsp-btn-green">Excel</a>
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">Print</button>
                </div>
            </form>

            {{-- 6 KPI CARDS --}}
            <div class="tsp-kpi-row-6">
                <div class="tsp-kpi-box tsp-kpi-1"><div><div class="tsp-kpi-label">Award Value</div><div class="tsp-kpi-val">Rs. {{ number_format($totalAwardValue, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-2"><div><div class="tsp-kpi-label">Total Purchase</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-3"><div><div class="tsp-kpi-label">Total Sales</div><div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-4"><div><div class="tsp-kpi-label">Total Payments</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPayments, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-5"><div><div class="tsp-kpi-label">Gross Profit</div><div class="tsp-kpi-val">Rs. {{ number_format($totalGrossProfit, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-6"><div><div class="tsp-kpi-label">Profit Margin</div><div class="tsp-kpi-val">{{ $overallMargin !== null ? number_format($overallMargin, 2) . '%' : '-' }}</div></div></div>
            </div>

            {{-- MIDDLE ROW: TENDER WISE SUMMARY + OVERALL SUMMARY --}}
            <div style="display:grid; grid-template-columns: 1.55fr 0.75fr; gap:14px; align-items:start;">
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Tender Wise Summary</span></div></div>
                    <div class="tsp-table-wrap">
                        <table class="tsp-table">
                            <thead>
                                <tr>
                                    <th>Sr. No.</th>
                                    <th>Tender No.</th>
                                    <th class="left">Tender Title</th>
                                    <th>Department</th>
                                    <th class="right">Award Value (Rs.)</th>
                                    <th class="right">Purchase Cost (Rs.)</th>
                                    <th class="right">Sales Amount (Rs.)</th>
                                    <th class="right">Gross Profit (Rs.)</th>
                                    <th>Profit Margin</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $idx => $r)
                                    <tr>
                                        <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                        <td style="font-weight:700; color:#0B2863;">
                                            <a href="{{ route('tsp.dashboard', ['tender_id' => $r['tender_id']]) }}" style="color:#1565C0; text-decoration:none;">{{ $r['tender_no'] }}</a>
                                        </td>
                                        <td class="left">{{ Str::limit($r['title'], 34) }}</td>
                                        <td>{{ $r['department'] }}</td>
                                        <td class="right">{{ number_format($r['award_value'], 0) }}</td>
                                        <td class="right">{{ number_format($r['purchase_cost'], 0) }}</td>
                                        <td class="right">{{ number_format($r['sales_amount'], 0) }}</td>
                                        <td class="right" style="background:{{ $r['gross_profit'] >= 0 ? '#DCFCE7' : '#FEE2E2' }}; font-weight:700; color:{{ $r['gross_profit'] >= 0 ? '#14532D' : '#991B1B' }};">{{ number_format($r['gross_profit'], 0) }}</td>
                                        <td style="font-weight:700;">{{ $r['profit_margin'] !== null ? number_format($r['profit_margin'], 2) . '%' : '-' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="9" style="padding:24px;">No tender profitability data available.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="right">Total</td>
                                    <td class="right">{{ number_format($totalAwardValue, 0) }}</td>
                                    <td class="right">{{ number_format($totalPurchase, 0) }}</td>
                                    <td class="right">{{ number_format($totalSales, 0) }}</td>
                                    <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalGrossProfit, 0) }}</td>
                                    <td>{{ $overallMargin !== null ? number_format($overallMargin, 2) . '%' : '-' }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Overall Summary (Filtered Tenders)</span></div></div>
                    <table class="tsp-table">
                        <tbody>
                            <tr><td class="left">Total Award Value (Rs.)</td><td class="right" style="font-weight:700;">{{ number_format($totalAwardValue, 0) }}</td></tr>
                            <tr><td class="left">Total Purchase Cost (Rs.)</td><td class="right">{{ number_format($totalPurchase, 0) }}</td></tr>
                            <tr><td class="left">Total Sales Amount (Rs.)</td><td class="right">{{ number_format($totalSales, 0) }}</td></tr>
                            <tr><td class="left" style="background:#DCFCE7; font-weight:800;">Total Gross Profit (Rs.)</td><td class="right" style="background:#DCFCE7; font-weight:800; color:#14532D;">{{ number_format($totalGrossProfit, 0) }}</td></tr>
                            <tr><td class="left" style="background:#E3F2FD; font-weight:800;">Overall Profit Margin</td><td class="right" style="background:#E3F2FD; font-weight:800; color:#0B2863;">{{ $overallMargin !== null ? number_format($overallMargin, 2) . '%' : '-' }}</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- BOTTOM 3 CHARTS --}}
            @php
                $costPct = $totalSales > 0 ? round(min(100, max(0, ($totalPurchase / $totalSales) * 100)), 2) : 0;
                $profPct = $totalSales > 0 ? round(max(0, 100 - $costPct), 2) : 0;
                $maxBar = max($totalAwardValue, $totalSales, $totalPurchase, 1);
            @endphp
            <div style="display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap:14px;">
                {{-- 1. Cost & Profit Donut --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Cost &amp; Profit Breakdown</span></div></div>
                    <div style="padding:18px; display:flex; align-items:center; justify-content:center; gap:20px; flex-wrap:wrap;">
                        <div style="width:142px; height:142px; border-radius:50%; background:conic-gradient(#1D75F0 0% {{ $costPct }}%, #16A34A {{ $costPct }}% 100%); display:flex; align-items:center; justify-content:center;">
                            <div style="width:90px; height:90px; border-radius:50%; background:#FFFFFF; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:4px;">
                                <div style="font-size:11px; font-weight:700; color:#475569;">Sales</div>
                                <div style="font-size:12px; font-weight:800; color:#0B2863;">Rs. {{ number_format($totalSales, 0) }}</div>
                            </div>
                        </div>
                        <div style="display:grid; gap:10px; font-size:12px;">
                            <div>
                                <div style="font-weight:700; color:#1D4ED8;">Purchase Cost</div>
                                <div style="font-weight:700; color:#0F172A;">Rs. {{ number_format($totalPurchase, 0) }} ({{ $costPct }}%)</div>
                            </div>
                            <div>
                                <div style="font-weight:700; color:#15803D;">Gross Profit</div>
                                <div style="font-weight:700; color:#0F172A;">Rs. {{ number_format($totalGrossProfit, 0) }} ({{ $profPct }}%)</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. Award vs Sales vs Purchase --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Award vs Sales vs Purchase</span></div></div>
                    <div style="height:175px; padding:26px 16px 8px; display:flex; align-items:flex-end; justify-content:center; gap:28px; border-bottom:1.5px solid #CBD5E1;">
                        <div style="width:62px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#1D75F0,#0C52C9); height:{{ max(16, round(($totalAwardValue/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalAwardValue,0) }}</span>
                        </div>
                        <div style="width:62px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#22C55E,#15803D); height:{{ max(16, round(($totalSales/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalSales,0) }}</span>
                        </div>
                        <div style="width:62px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#F59E0B,#D97706); height:{{ max(16, round(($totalPurchase/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalPurchase,0) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:26px; padding:9px; font-size:11px; font-weight:700; color:#0B2863;">
                        <span>Award Value</span><span>Sales Amount</span><span>Purchase Cost</span>
                    </div>
                </div>

                {{-- 3. Profit Margin by Tender --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Profit by Tender</span></div></div>
                    <div style="padding:16px; display:flex; flex-direction:column; gap:8px;">
                        @forelse($rows->take(5) as $r)
                            @php $mPct = $r['profit_margin'] !== null ? min(100, max(0, $r['profit_margin'])) : 0; @endphp
                            <div>
                                <div style="display:flex; justify-content:space-between; font-size:11.5px; font-weight:700; color:#0B2863; margin-bottom:3px;">
                                    <span>{{ $r['tender_no'] }}</span>
                                    <span>{{ $r['profit_margin'] !== null ? number_format($r['profit_margin'], 2) . '%' : '-' }}</span>
                                </div>
                                <div style="height:8px; background:#E2E8F0; border-radius:999px; overflow:hidden;">
                                    <div style="height:100%; width:{{ $mPct }}%; background:linear-gradient(90deg,#1565C0,#16A34A); border-radius:999px;"></div>
                                </div>
                            </div>
                        @empty
                            <div style="font-size:12px; color:#64748B; text-align:center; padding:30px 0;">No tender data.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
