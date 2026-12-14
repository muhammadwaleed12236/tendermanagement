<x-app-layout>
    <div class="tsp-page">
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

                <div style="display:flex; gap:7px;">
                    <button type="submit" class="tsp-btn tsp-btn-blue">Search</button>
                    <a href="{{ route('tsp.purchases.export', request()->query()) }}" class="tsp-btn tsp-btn-green">Excel</a>
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-purple">Print</button>
                </div>
            </form>

            {{-- 5 KPI CARDS --}}
            <div class="tsp-kpi-row-5">
                <div class="tsp-kpi-box tsp-kpi-1"><div><div class="tsp-kpi-label">Total Purchase</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-2"><div><div class="tsp-kpi-label">Total Paid</div><div class="tsp-kpi-val">Rs. {{ number_format($totalPaid, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-4"><div><div class="tsp-kpi-label">Remaining Payable</div><div class="tsp-kpi-val">Rs. {{ number_format($remainingPayable, 0) }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-5"><div><div class="tsp-kpi-label">Total Vendors</div><div class="tsp-kpi-val">{{ $totalVendors }}</div></div></div>
                <div class="tsp-kpi-box tsp-kpi-3"><div><div class="tsp-kpi-label">Total Items</div><div class="tsp-kpi-val">{{ $totalItems }}</div></div></div>
            </div>

            {{-- PURCHASE REGISTER TABLE --}}
            <div class="tsp-card">
                <div class="tsp-card-strip">
                    <div class="tsp-curved-tab"><span>Purchase Register (Tender Wise)</span></div>
                    <a href="{{ route('tsp.purchases.create', ['tender_id' => request('tender_id')]) }}" class="tsp-btn tsp-btn-blue tsp-no-print" style="margin:5px 0;">+ New Purchase Entry</a>
                </div>
                <div class="tsp-table-wrap">
                    <table class="tsp-table">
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
                                    <td style="font-weight:700; color:#0B2863;">{{ $p->purchase_no }}</td>
                                    <td>{{ $p->tender?->effective_tender_no ?? '—' }}</td>
                                    <td class="left">{{ Str::limit($p->tender?->title ?? '—', 42) }}</td>
                                    <td>{{ $p->tender?->department?->name ?? '—' }}</td>
                                    <td class="left">{{ $p->vendor?->name ?? '—' }}</td>
                                    <td>{{ optional($p->purchase_date)->format('d M Y') }}</td>
                                    <td>{{ $p->items->count() }}</td>
                                    <td class="right" style="font-weight:600;">{{ number_format($p->total_amount, 0) }}</td>
                                    <td class="right">{{ number_format($p->total_paid, 0) }}</td>
                                    <td class="right" style="font-weight:700; color:{{ $p->remaining_payable > 0 ? '#B91C1C' : '#15803D' }};">{{ number_format($p->remaining_payable, 0) }}</td>
                                    <td class="tsp-no-print">
                                        <div class="tsp-act-group">
                                            <a href="{{ route('tsp.dashboard', ['tender_id' => $p->tender_id]) }}" class="tsp-circle-btn tsp-circle-view" title="View on Dashboard">👁</a>
                                            <a href="{{ route('tsp.purchases.edit', $p) }}" class="tsp-circle-btn tsp-circle-edit" title="Edit Purchase">✎</a>
                                            <form method="POST" action="{{ route('tsp.purchases.destroy', $p) }}" onsubmit="return confirm('Delete purchase {{ $p->purchase_no }}?');" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="tsp-circle-btn tsp-circle-del" title="Delete Purchase" style="border:1px solid #EF9A9A;">🗑</button>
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

            {{-- TENDER WISE PURCHASE SUMMARY + CHART --}}
            @php $maxSumVal = max($totalPurchase, 1); @endphp
            <div style="display:grid; grid-template-columns: 1.2fr 0.85fr; gap:14px;">
                <div class="tsp-card">
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Tender Wise Purchase Summary</span></div></div>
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
                                        <td style="font-weight:700; color:#0B2863;">{{ $sum['tender_no'] }}</td>
                                        <td class="left">{{ Str::limit($sum['title'], 36) }}</td>
                                        <td class="right">{{ number_format($sum['award_value'], 0) }}</td>
                                        <td class="right" style="font-weight:700;">{{ number_format($sum['purchase_amount'], 0) }}</td>
                                        <td class="right">{{ number_format($sum['paid_amount'], 0) }}</td>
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
                    <div class="tsp-card-strip"><div class="tsp-curved-tab"><span>Purchase vs Payment</span></div></div>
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
