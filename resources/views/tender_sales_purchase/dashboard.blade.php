<x-app-layout>
    <style>
        .tsp-toolbar {
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            border-radius: 12px;
            padding: 10px 14px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
        }
        .tsp-mid-grid {
            display: grid;
            grid-template-columns: 1.15fr 1fr;
            gap: 14px;
            --tsp-tab-w: 445px;
        }
        .tsp-bot-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.9fr 0.9fr;
            gap: 14px;
            --tsp-tab-w: 365px;
        }
        @media (max-width: 1120px) {
            .tsp-mid-grid, .tsp-bot-grid { grid-template-columns: 1fr; }
        }
        .tsp-chart-area {
            height: 205px;
            padding: 16px 24px 8px;
            display: flex;
            align-items: flex-end;
            justify-content: center;
            gap: 38px;
            border-bottom: 1.5px solid #CBD5E1;
            background: linear-gradient(180deg, #FAFCFF 0%, #FFFFFF 100%);
        }
        .tsp-bar {
            width: 82px;
            border-radius: 8px 8px 0 0;
            position: relative;
            min-height: 20px;
        }
        .tsp-bar-val {
            position: absolute;
            top: -22px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 11.5px;
            font-weight: 800;
            color: #0B2863;
            white-space: nowrap;
        }
    </style>

    <div class="tsp-page">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Tender Sales & Purchase — Tender Detail & Records',
                'pageSubtitle' => 'Complete purchase, supply sales, vendor payments, and profitability status on one page',
                'searchAction' => route('tsp.dashboard'),
                'searchPlaceholder' => 'Search Tender No., Title, Department...'
            ])

            {{-- TENDER SELECTOR & TOOLBAR --}}
            <div class="tsp-toolbar tsp-no-print">
                <form method="GET" action="{{ route('tsp.dashboard') }}" style="display:flex; align-items:center; gap:9px; flex:1 1 360px; flex-wrap:wrap;">
                    <label for="tender_id" class="tsp-f-label" style="white-space:nowrap;">Tender No.</label>
                    <select id="tender_id" name="tender_id" onchange="this.form.submit()" class="tsp-select" style="flex:1; min-width:250px;">
                        @forelse($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ optional($selectedTender)->id === $t->id ? 'selected' : '' }}>
                                {{ $t->effective_tender_no }} &ndash; {{ Str::limit($t->title, 48) }}
                            </option>
                        @empty
                            <option value="">No Awarded Tenders Found</option>
                        @endforelse
                    </select>

                    @if($tenderVendors->count() > 1)
                        <select name="vendor_id" onchange="this.form.submit()" class="tsp-select" style="width:200px;">
                            <option value="">All Vendors ({{ $tenderVendors->count() }})</option>
                            @foreach($tenderVendors as $v)
                                <option value="{{ $v->id }}" {{ (string) request('vendor_id') === (string) $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                            @endforeach
                        </select>
                    @endif
                </form>

                @if($selectedTender)
                    <a href="{{ route('tsp.purchases.create', ['tender_id' => $selectedTender->id]) }}" class="tsp-btn tsp-btn-blue">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                        <span>Purchase Entry</span>
                    </a>
                    <a href="{{ route('tsp.sales.create', ['tender_id' => $selectedTender->id]) }}" class="tsp-btn tsp-btn-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                        <span>Sales Entry</span>
                    </a>
                    <a href="{{ route('tsp.complete-report', ['tender_id' => $selectedTender->id]) }}" class="tsp-btn tsp-btn-purple">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M9 15l2 2 4-4"/></svg>
                        <span>Complete Report</span>
                    </a>
                @endif
                <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-white">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    <span>Print</span>
                </button>
                <a href="{{ route('tenders.reports') }}" class="tsp-btn tsp-btn-white">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    <span>Back to List</span>
                </a>
            </div>

            {{-- TENDER DETAILS & CONTACT PERSON --}}
            <div class="tsp-mid-grid">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
                                </span>
                                <span>Tender Details (Auto from Tender Management)</span>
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
                                        <th>Department Name</th>
                                        <th>Award Date</th>
                                        <th>Award Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>01</td>
                                        <td style="font-weight:500; color:#0B2863;">{{ $selectedTender->effective_tender_no ?? '—' }}</td>
                                        <td class="left">{{ $selectedTender->title ?? '—' }}</td>
                                        <td>{{ $selectedTender->department->name ?? '—' }}</td>
                                        <td>{{ $awardDate ? $awardDate->format('d M Y') : '—' }}</td>
                                        <td><span class="tsp-pill-green">Rs. {{ number_format($awardValue, 0) }}</span></td>
                                    </tr>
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
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <span>Department / Contact Person</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="padding: 16px 18px; font-size: 13px; font-weight: 600; display: grid; gap: 11px; color:#0B2863;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <span>Contact Person: <span style="color:#0F172A; font-weight:700;">{{ $selectedTender->contact_person ?: ($selectedTender->department->head_of_department ?? '—') }}</span></span>
                        </div>
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center;">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                            </span>
                            <span>Contact Number: <span style="color:#0F172A; font-weight:700;">{{ $selectedTender->department->contact_no ?? '—' }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 6 LOCK PDF WAVE KPI CARDS --}}
            <div class="tsp-kpi-row-6">
                <div class="tsp-kpi-box tsp-kpi-1">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.2 11a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Total Purchase</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-2">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m7 14 4-4 4 3 5-6"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Total Sales (Supply)</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-3">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M7 15h4"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Vendor Payments</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalVendorPaid, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-4">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Remaining Payable</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($remainingPayable, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-5">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Gross Profit</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($grossProfit, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
                <div class="tsp-kpi-box tsp-kpi-6">
                    <div class="tsp-kpi-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="5" x2="5" y2="19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/></svg></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Profit Margin</div>
                        <div class="tsp-kpi-val">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </div>
            </div>

            @php
                $firstPurchase = $purchases->first();
                $firstSale = $sales->first();
                $allPurchaseItems = $purchases->flatMap(fn ($p) => $p->items->map(fn ($it) => ['item' => $it, 'purchase' => $p]));
                $allPayments = $purchases->flatMap->payments;
                $allSalesItems = $sales->flatMap(fn ($s) => $s->items->map(fn ($it) => ['item' => $it, 'sale' => $s]));
                $maxChartVal = max($totalPurchase, $totalSales, 1);
            @endphp

            {{-- MIDDLE ROW: PURCHASE ITEMS + PAYMENT DETAILS --}}
            <div class="tsp-mid-grid" id="purchase-section">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
                                </span>
                                <span>Purchase Items Details (Vendor / Shop Wise)</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="tsp-strip-actions">
                            <span style="font-size:11.5px; font-weight:700; color:#0B2863;">Vendor: {{ $firstPurchase?->vendor?->name ?? '—' }}</span>
                            @if($firstPurchase)
                                <a href="{{ route('tsp.purchases.edit', $firstPurchase) }}" class="tsp-circle-btn tsp-circle-edit tsp-no-print" title="Edit Purchase">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <form method="POST" action="{{ route('tsp.purchases.destroy', $firstPurchase) }}" onsubmit="return confirm('Delete this purchase entry?');" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tsp-circle-btn tsp-circle-del tsp-no-print" title="Delete Purchase">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Purchase No.</th>
                                        <th>Vendor</th>
                                        <th class="left">Item Description</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th class="right">Rate (Rs.)</th>
                                        <th class="right">Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allPurchaseItems as $idx => $row)
                                        <tr>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:500; color:#0B2863;">{{ $row['purchase']->purchase_no }}</td>
                                            <td>{{ $row['purchase']->vendor?->name ?? '—' }}</td>
                                            <td class="left">{{ $row['item']->description }}</td>
                                            <td>{{ number_format((float) $row['item']->qty, 0) }}</td>
                                            <td>{{ $row['item']->unit }}</td>
                                            <td class="right">{{ number_format((float) $row['item']->rate, 0) }}</td>
                                            <td class="right">{{ number_format((float) $row['item']->amount, 0) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="8" style="padding:20px;">No purchase items recorded for this tender yet.</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6" class="right">Total Purchase Amount</td>
                                        <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalPurchase, 0) }}</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M7 15h4"/></svg>
                                </span>
                                <span>Payment Details (Against Purchase)</span>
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
                                        <th>Payment Date</th>
                                        <th>Mode of Payment</th>
                                        <th>Cheque No.</th>
                                        <th class="right">Amount (Rs.)</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allPayments as $idx => $pay)
                                        <tr>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : '—' }}</td>
                                            <td>{{ $pay->mode }}</td>
                                            <td>{{ $pay->ref_no ?: '—' }}</td>
                                            <td class="right">{{ number_format((float) $pay->amount, 0) }}</td>
                                            <td>{{ $pay->remarks ?: '—' }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="6" style="padding:20px;">No vendor payments recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4" class="right">Total Paid</td>
                                        <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalVendorPaid, 0) }}</span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4" class="right">Remaining Amount</td>
                                        <td colspan="2" class="right"><span class="tsp-pill-red">Rs. {{ number_format($remainingPayable, 0) }}</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BOTTOM ROW: SALES ITEMS + SUMMARY + CHART --}}
            <div class="tsp-bot-grid">
                <div class="tsp-card" id="sales-section">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/><path d="M8 10h8M8 14h6"/></svg>
                                </span>
                                <span>Sales Items / Supply Details (To Dept)</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        @if($firstSale)
                            <div class="tsp-strip-actions">
                                <a href="{{ route('tsp.sales.edit', $firstSale) }}" class="tsp-circle-btn tsp-circle-edit tsp-no-print" title="Edit Sale">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                                </a>
                                <a href="{{ route('tsp.sales.show', $firstSale) }}" class="tsp-circle-btn tsp-circle-view tsp-no-print" title="View Sales Invoice">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                </a>
                            </div>
                        @endif
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table">
                                <thead>
                                    <tr>
                                        <th>Sr. No.</th>
                                        <th>Sales No.</th>
                                        <th class="left">Item Description</th>
                                        <th>Qty</th>
                                        <th>Unit</th>
                                        <th class="right">Rate (Rs.)</th>
                                        <th class="right">Amount (Rs.)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($allSalesItems as $idx => $sRow)
                                        <tr>
                                            <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                            <td style="font-weight:500; color:#0B2863;">{{ $sRow['sale']->sales_no }}</td>
                                            <td class="left">{{ $sRow['item']->description }}</td>
                                            <td>{{ number_format((float) $sRow['item']->qty, 0) }}</td>
                                            <td>{{ $sRow['item']->unit }}</td>
                                            <td class="right">{{ number_format((float) $sRow['item']->rate, 0) }}</td>
                                            <td class="right">{{ number_format((float) $sRow['item']->amount, 0) }}</td>
                                        </tr>
                                    @empty
                                        <tr><td colspan="7" style="padding:20px;">No sales / supply items recorded yet.</td></tr>
                                    @endforelse
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5" class="right">Total Sales (Supply) Amount</td>
                                        <td colspan="2" class="right"><span class="tsp-pill-green">Rs. {{ number_format($totalSales, 0) }}</span></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tsp-card" id="summary-section">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                                </span>
                                <span>Tender Wise Value Summary</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table">
                                <tbody>
                                    <tr><td class="left">Award Value (Tender)</td><td class="right" style="font-weight:500;">Rs. {{ number_format($awardValue, 0) }}</td></tr>
                                    <tr><td class="left">Total Purchase Cost</td><td class="right">Rs. {{ number_format($totalPurchase, 0) }}</td></tr>
                                    <tr><td class="left">Total Sales (Supply)</td><td class="right">Rs. {{ number_format($totalSales, 0) }}</td></tr>
                                    <tr><td class="left">Vendor Payments</td><td class="right">Rs. {{ number_format($totalVendorPaid, 0) }}</td></tr>
                                    <tr><td class="left">Remaining Payable</td><td class="right">Rs. {{ number_format($remainingPayable, 0) }}</td></tr>
                                    <tr>
                                        <td class="left" style="background:#DCFCE7; font-weight:600; color:#14532D;">Gross Profit</td>
                                        <td class="right" style="background:#DCFCE7; font-weight:600; color:#14532D;">Rs. {{ number_format($grossProfit, 0) }}</td>
                                    </tr>
                                    <tr>
                                        <td class="left" style="background:#E3F2FD; font-weight:600; color:#0B2863;">Profit Margin</td>
                                        <td class="right" style="background:#E3F2FD; font-weight:600; color:#0B2863;">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="tsp-card" id="graphs-section">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20h-19"/></svg>
                                </span>
                                <span>Sales &amp; Purchase Comparison</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="tsp-chart-area">
                        <div>
                            <div class="tsp-bar" style="background:linear-gradient(180deg,#1D75F0,#0C52C9); height: {{ max(20, round(($totalPurchase / $maxChartVal) * 145)) }}px;">
                                <div class="tsp-bar-val">Rs. {{ number_format($totalPurchase, 0) }}</div>
                            </div>
                        </div>
                        <div>
                            <div class="tsp-bar" style="background:linear-gradient(180deg,#22C55E,#15803D); height: {{ max(20, round(($totalSales / $maxChartVal) * 145)) }}px;">
                                <div class="tsp-bar-val">Rs. {{ number_format($totalSales, 0) }}</div>
                            </div>
                        </div>
                    </div>
                    <div style="display:flex; justify-content:center; gap:70px; padding:10px; font-size:12.5px; font-weight:700; color:#0B2863;">
                        <span>Purchase</span>
                        <span>Sales</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
