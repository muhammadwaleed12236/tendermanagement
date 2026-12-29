<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 350px;">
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
                <div style="display:flex; gap:8px;">
                    <button type="submit" class="tsp-btn tsp-btn-blue">
                        <i class="fa-solid fa-magnifying-glass" style="font-size:14.5px;" aria-hidden="true"></i>
                        <span>Search</span>
                    </button>
                    <a href="{{ route('tsp.profitability.export', request()->query()) }}" class="tsp-btn tsp-btn-green">
                        <i class="fa-solid fa-file-excel" style="font-size:14.5px;" aria-hidden="true"></i>
                        <span>Excel</span>
                    </a>
                </div>
            </form>

            {{-- 6 LOCK PDF WAVE KPI CARDS --}}
            <div class="tsp-kpi-row-6">
                <div class="tsp-kpi-box tsp-kpi-1">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-trophy"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Award Value</div><div class="tsp-kpi-val">Rs. {{ number_format($totalAwardValue, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-2">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Purchase</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-3">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Sales</div><div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-4">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-credit-card"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Total Payments</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPayments, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-5">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Gross Profit</div><div class="tsp-kpi-val">Rs. {{ number_format($totalGrossProfit, 0) }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-6">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-percent"></i></div>
                    <div class="tsp-kpi-body"><div class="tsp-kpi-label">Profit Margin</div><div class="tsp-kpi-val">{{ $overallMargin !== null ? number_format($overallMargin, 2) . '%' : '-' }}</div></div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
            </div>

            <style>
                .tsp-prof-bottom-grid {
                    display: grid;
                    grid-template-columns: repeat(4, minmax(0, 1fr));
                    gap: 14px;
                    align-items: stretch;
                    --tsp-tab-w: 270px;
                }
                @media (max-width: 1260px) {
                    .tsp-prof-bottom-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                }
                @media (max-width: 680px) {
                    .tsp-prof-bottom-grid { grid-template-columns: 1fr; }
                }
            </style>

            {{-- FULL WIDTH: TENDER WISE SUMMARY --}}
            <div class="tsp-card">
                <div class="tsp-card-strip">
                    <div class="tsp-tab-group">
                        <div class="tsp-curved-tab">
                            <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></span>
                            <span>Tender Wise Summary</span>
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
                                    <th>Department</th>
                                    <th class="right">Award Value (Rs.)</th>
                                    <th class="right">Purchase Cost (Rs.)</th>
                                    <th class="right">Sales Amount (Rs.)</th>
                                    <th class="right">Gross Profit (Rs.)</th>
                                    <th>Profit Margin</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($rows as $idx => $r)
                                    @php
                                        $delProfFormId = 'del-tsp-prof-' . $r['tender_id'];
                                        $rowPrefix = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
                                        $tspModalPayload = [
                                            'row_prefix' => $rowPrefix,
                                            'tender_no' => $r['tender_no'],
                                            'title' => $r['title'],
                                            'department' => $r['department'],
                                            'award_value' => number_format($r['award_value'], 0),
                                            'purchase_cost' => number_format($r['purchase_cost'], 0),
                                            'sales_amount' => number_format($r['sales_amount'], 0),
                                            'gross_profit' => number_format($r['gross_profit'], 0),
                                            'gross_profit_neg' => $r['gross_profit'] < 0,
                                            'profit_margin' => $r['profit_margin'] !== null ? number_format($r['profit_margin'], 2) . '%' : '-',
                                            'items' => collect($r['item_breakdown'] ?? [])->values()->map(function ($it, $itIdx) use ($rowPrefix) {
                                                return [
                                                    'sr_no' => $rowPrefix . '.' . ($itIdx + 1),
                                                    'description' => $it['description'],
                                                    'purchase_cost' => number_format($it['purchase_cost'], 0),
                                                    'sales_amount' => number_format($it['sales_amount'], 0),
                                                    'gross_profit' => number_format($it['gross_profit'], 0),
                                                    'gross_profit_neg' => $it['gross_profit'] < 0,
                                                    'profit_margin' => $it['profit_margin'] !== null ? number_format($it['profit_margin'], 2) . '%' : '-',
                                                ];
                                            })->all(),
                                        ];
                                    @endphp
                                    <tr>
                                        <td>{{ $rowPrefix }}</td>
                                        <td style="font-weight:700; color:#0B2863;">
                                            <a href="{{ route('tsp.dashboard', ['tender_id' => $r['tender_id']]) }}" style="color:#1565C0; text-decoration:none;">{{ $r['tender_no'] }}</a>
                                            @if(!empty($r['item_breakdown']) && $r['item_breakdown']->count() > 0)
                                                <div style="font-size:10px; font-weight:700; color:#15803D; margin-top:2px;">Combined ({{ $r['item_breakdown']->count() }} Entries)</div>
                                            @endif
                                        </td>
                                        <td class="left" style="font-weight:600;">{{ Str::limit($r['title'], 34) }}</td>
                                        <td>{{ $r['department'] }}</td>
                                        <td class="right" style="font-weight:600;">{{ number_format($r['award_value'], 0) }}</td>
                                        <td class="right" style="font-weight:600;">{{ number_format($r['purchase_cost'], 0) }}</td>
                                        <td class="right" style="font-weight:600;">{{ number_format($r['sales_amount'], 0) }}</td>
                                        <td class="right" style="background:{{ $r['gross_profit'] >= 0 ? '#DCFCE7' : '#FEE2E2' }}; font-weight:700; color:{{ $r['gross_profit'] >= 0 ? '#14532D' : '#991B1B' }};">{{ number_format($r['gross_profit'], 0) }}</td>
                                        <td style="font-weight:700;">{{ $r['profit_margin'] !== null ? number_format($r['profit_margin'], 2) . '%' : '-' }}</td>
                                        <td style="white-space:nowrap;">
                                            <button type="button"
                                                    onclick="tspOpenDetailsModal(this)"
                                                    data-details='@json($tspModalPayload)'
                                                    class="inline-flex items-center justify-center rounded-full border cursor-pointer mr-1"
                                                    style="width:30px;height:30px;background:#EFF6FF;border-color:#93C5FD;color:#0866D9;"
                                                    title="View Tender Item Breakdown Details">
                                                <i class="fa-solid fa-eye" style="font-size:13px;" aria-hidden="true"></i>
                                            </button>
                                            <form id="{{ $delProfFormId }}" action="{{ route('tsp.profitability.destroy-tender', $r['tender_id']) }}" method="POST" style="display:inline;margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button"
                                                        class="inline-flex items-center justify-center rounded-full border cursor-pointer"
                                                        style="width:30px;height:30px;background:#FEE2E2;border-color:#FCA5A5;color:#DC2626;"
                                                        title="Delete from Tender Summary"
                                                        onclick="const f=document.getElementById('{{ $delProfFormId }}'); if(typeof window.openConfirmDeleteModal==='function'){window.openConfirmDeleteModal('Are you sure you want to delete Tender #{{ addslashes($r['tender_no']) }} and clear its summary data?',()=>f.submit());}else if(confirm('Delete {{ addslashes($r['tender_no']) }} from summary?')){f.submit();}">
                                                    <i class="fa-solid fa-trash-can" style="font-size:13px;" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="10" style="padding:24px;">No tender profitability data available.</td></tr>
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
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            {{-- BOTTOM 4 CARDS: OVERALL SUMMARY + 3 CHARTS --}}
            @php
                $costPct = $totalSales > 0 ? round(min(100, max(0, ($totalPurchase / $totalSales) * 100)), 2) : 0;
                $profPct = $totalSales > 0 ? round(max(0, 100 - $costPct), 2) : 0;
                $maxBar = max($totalAwardValue, $totalSales, $totalPurchase, 1);
            @endphp
            <div class="tsp-prof-bottom-grid">
                {{-- 1. Overall Summary (Filtered Tenders) --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></span>
                                <span>Overall Summary (Filtered Tenders)</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table tsp-table-kv">
                                <tbody>
                                    <tr><td class="left">Total Award Value (Rs.)</td><td class="right" style="font-weight:500;">{{ number_format($totalAwardValue, 0) }}</td></tr>
                                    <tr><td class="left">Total Purchase Cost (Rs.)</td><td class="right">{{ number_format($totalPurchase, 0) }}</td></tr>
                                    <tr><td class="left">Total Sales Amount (Rs.)</td><td class="right">{{ number_format($totalSales, 0) }}</td></tr>
                                    <tr><td class="left" style="background:#DCFCE7; font-weight:600; color:#14532D;">Total Gross Profit (Rs.)</td><td class="right" style="background:#DCFCE7; font-weight:600; color:#14532D;">{{ number_format($totalGrossProfit, 0) }}</td></tr>
                                    <tr><td class="left" style="background:#E3F2FD; font-weight:600; color:#0B2863;">Overall Profit Margin</td><td class="right" style="background:#E3F2FD; font-weight:600; color:#0B2863;">{{ $overallMargin !== null ? number_format($overallMargin, 2) . '%' : '-' }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- 2. Cost & Profit Donut --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-chart-pie"></i></span>
                                <span>Cost &amp; Profit Breakdown</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="padding:18px; display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap;">
                        <div style="width:128px; height:128px; border-radius:50%; background:conic-gradient(#1D75F0 0% {{ $costPct }}%, #16A34A {{ $costPct }}% 100%); display:flex; align-items:center; justify-content:center;">
                            <div style="width:82px; height:82px; border-radius:50%; background:#FFFFFF; display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center; padding:4px;">
                                <div style="font-size:10.5px; font-weight:700; color:#475569;">Sales</div>
                                <div style="font-size:11.5px; font-weight:800; color:#0B2863;">Rs. {{ number_format($totalSales, 0) }}</div>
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

                {{-- 3. Award vs Sales vs Purchase --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-chart-column"></i></span>
                                <span>Award vs Sales vs Purchase</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="height:175px; padding:26px 14px 8px; display:flex; align-items:flex-end; justify-content:center; gap:20px; border-bottom:1.5px solid #CBD5E1;">
                        <div style="width:54px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#1D75F0,#0C52C9); height:{{ max(16, round(($totalAwardValue/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalAwardValue,0) }}</span>
                        </div>
                        <div style="width:54px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#22C55E,#15803D); height:{{ max(16, round(($totalSales/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalSales,0) }}</span>
                        </div>
                        <div style="width:54px; border-radius:7px 7px 0 0; background:linear-gradient(180deg,#F59E0B,#D97706); height:{{ max(16, round(($totalPurchase/$maxBar)*115)) }}px; position:relative;">
                            <span style="position:absolute;top:-19px;left:50%;transform:translateX(-50%);font-size:10.5px;font-weight:800;white-space:nowrap;">{{ number_format($totalPurchase,0) }}</span>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:16px; padding:9px; font-size:11px; font-weight:700; color:#0B2863;">
                        <span>Award Value</span><span>Sales Amount</span><span>Purchase Cost</span>
                    </div>
                </div>

                {{-- 4. Profit Margin by Tender --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></span>
                                <span>Profit by Tender</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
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

    {{-- TENDER ITEM BREAKDOWN DETAILS MODAL (Page 31 Match) --}}
    <div id="tspTenderDetailsModal"
         onclick="if(event.target===this) tspCloseDetailsModal();"
         style="display:none; position:fixed; inset:0; z-index:9990; background:rgba(15,23,42,0.52); backdrop-filter:blur(2px); align-items:center; justify-content:center; padding:18px;">
        <div style="width:100%; max-width:860px; max-height:90vh; background:#FFFFFF; border:2px solid #1565C0; border-radius:14px; overflow:hidden; box-shadow:0 24px 54px rgba(15,23,42,0.28); display:flex; flex-direction:column;">
            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%); color:#FFFFFF; padding:12px 18px; display:flex; align-items:center; justify-content:space-between; flex-shrink:0;">
                <div style="display:flex; align-items:center; gap:9px; font-size:15px; font-weight:800;">
                    <i class="fa-solid fa-file-lines" aria-hidden="true"></i>
                    <span id="tspDetModalTitle">Tender Details</span>
                </div>
                <button type="button" onclick="tspCloseDetailsModal()" style="border:none; background:transparent; color:#FFFFFF; font-size:22px; line-height:1; cursor:pointer; font-weight:700;">&times;</button>
            </div>

            <div style="padding:14px 16px; overflow-y:auto; display:flex; flex-direction:column; gap:12px;">
                <div style="border:1.5px solid #93C5FD; border-radius:10px; background:#F8FBFF; padding:10px 14px; display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:8px 20px; font-size:12.5px; color:#0B2863;">
                    <div style="display:flex; align-items:center; gap:7px;">
                        <i class="fa-solid fa-layer-group text-[#0866D9]"></i>
                        <span style="font-weight:700; color:#475569; min-width:96px;">Tender Title</span>
                        <span>:</span>
                        <strong id="tspDetTitle" style="color:#0B2863;">—</strong>
                    </div>
                    <div style="display:flex; align-items:center; gap:7px;">
                        <i class="fa-solid fa-list-ol text-[#0866D9]"></i>
                        <span style="font-weight:700; color:#475569; min-width:96px;">Total Items</span>
                        <span>:</span>
                        <strong id="tspDetCount" style="color:#0B2863;">00 Entries</strong>
                    </div>
                    <div style="display:flex; align-items:center; gap:7px;">
                        <i class="fa-solid fa-building-columns text-[#0866D9]"></i>
                        <span style="font-weight:700; color:#475569; min-width:96px;">Department</span>
                        <span>:</span>
                        <strong id="tspDetDept" style="color:#0B2863;">—</strong>
                    </div>
                    <div style="display:flex; align-items:center; gap:7px;">
                        <i class="fa-solid fa-trophy text-[#D97706]"></i>
                        <span style="font-weight:700; color:#475569; min-width:96px;">Award Value</span>
                        <span>:</span>
                        <strong id="tspDetAward" style="color:#0B2863;">Rs. 0</strong>
                    </div>
                </div>

                <div class="tsp-table-wrap">
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th>Sr. No.</th>
                                <th class="left">Item Description</th>
                                <th>Item Breakdown</th>
                                <th class="right">Purchase Cost (Rs.)</th>
                                <th class="right">Sales Amount (Rs.)</th>
                                <th class="right">Gross Profit (Rs.)</th>
                                <th>Profit Margin</th>
                            </tr>
                        </thead>
                        <tbody id="tspDetTableBody"></tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" style="text-align:center; font-weight:800;">Total</td>
                                <td id="tspDetTotPurchase" class="right" style="font-weight:800;">0</td>
                                <td id="tspDetTotSales" class="right" style="font-weight:800;">0</td>
                                <td id="tspDetTotProfit" class="right" style="background:#DCFCE7; color:#14532D; font-weight:800;">0</td>
                                <td id="tspDetTotMargin" style="font-weight:800;">-</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        function tspEscapeHtml(str) {
            return String(str == null ? '' : str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function tspOpenDetailsModal(btn) {
            const d = JSON.parse(btn.getAttribute('data-details') || '{}');
            const items = Array.isArray(d.items) ? d.items : [];
            document.getElementById('tspDetModalTitle').textContent = 'Tender Details – ' + (d.tender_no || '');
            document.getElementById('tspDetTitle').textContent = d.title || '—';
            document.getElementById('tspDetDept').textContent = d.department || '—';
            document.getElementById('tspDetCount').textContent = String(items.length).padStart(2, '0') + (items.length === 1 ? ' Entry' : ' Entries');
            document.getElementById('tspDetAward').textContent = 'Rs. ' + (d.award_value || '0');

            const tbody = document.getElementById('tspDetTableBody');
            if (!items.length) {
                tbody.innerHTML = '<tr><td colspan="7" style="padding:20px; color:#64748B; font-weight:600; text-align:center;">No item breakdown entries recorded for this tender yet.</td></tr>';
            } else {
                tbody.innerHTML = items.map(function (it) {
                    const pBg = it.gross_profit_neg ? '#FEE2E2' : '#DCFCE7';
                    const pCol = it.gross_profit_neg ? '#991B1B' : '#14532D';
                    return '<tr>' +
                        '<td style="font-weight:700; color:#475569;">' + tspEscapeHtml(it.sr_no) + '</td>' +
                        '<td class="left" style="font-weight:700; color:#0B2863;">' + tspEscapeHtml(it.description) + '</td>' +
                        '<td style="color:#475569; font-weight:600;">Item Breakdown</td>' +
                        '<td class="right" style="font-weight:600;">' + tspEscapeHtml(it.purchase_cost) + '</td>' +
                        '<td class="right" style="font-weight:600;">' + tspEscapeHtml(it.sales_amount) + '</td>' +
                        '<td class="right" style="background:' + pBg + '; color:' + pCol + '; font-weight:700;">' + tspEscapeHtml(it.gross_profit) + '</td>' +
                        '<td style="font-weight:700; color:#0B2863;">' + tspEscapeHtml(it.profit_margin) + '</td>' +
                        '</tr>';
                }).join('');
            }

            document.getElementById('tspDetTotPurchase').textContent = d.purchase_cost || '0';
            document.getElementById('tspDetTotSales').textContent = d.sales_amount || '0';
            const totProfitEl = document.getElementById('tspDetTotProfit');
            totProfitEl.textContent = d.gross_profit || '0';
            totProfitEl.style.background = d.gross_profit_neg ? '#FEE2E2' : '#DCFCE7';
            totProfitEl.style.color = d.gross_profit_neg ? '#991B1B' : '#14532D';
            document.getElementById('tspDetTotMargin').textContent = d.profit_margin || '-';

            document.getElementById('tspTenderDetailsModal').style.display = 'flex';
        }

        function tspCloseDetailsModal() {
            const modal = document.getElementById('tspTenderDetailsModal');
            if (modal) modal.style.display = 'none';
        }

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') tspCloseDetailsModal();
        });
    </script>
</x-app-layout>
