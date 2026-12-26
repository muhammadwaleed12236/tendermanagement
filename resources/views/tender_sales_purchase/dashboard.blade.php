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
        .tsp-top-grid {
            display: grid;
            grid-template-columns: 1.85fr 1fr;
            gap: 14px;
            --tsp-tab-w: 445px;
        }
        .tsp-top-grid .tsp-card:last-child .tsp-curved-tab {
            width: auto;
            min-width: 245px;
            padding-right: 16px;
        }
        .tsp-mid-grid {
            display: grid;
            grid-template-columns: 1.48fr 1fr;
            gap: 14px;
            --tsp-tab-w: 390px;
        }
        .tsp-mid-grid .tsp-card:last-child .tsp-curved-tab {
            width: auto;
            min-width: 280px;
            padding-right: 14px;
        }
        .tsp-mid-grid .tsp-table-wrap {
            overflow-x: hidden !important;
        }
        .tsp-mid-grid .tsp-table th,
        .tsp-mid-grid .tsp-table td {
            padding: 7px 4px !important;
            font-size: 11.5px;
            white-space: normal !important;
            overflow-wrap: break-word;
        }
        .tsp-mid-grid .tsp-table th:first-child {
            white-space: nowrap !important;
        }
        .tsp-bot-grid {
            display: grid;
            grid-template-columns: 1.72fr 0.88fr 0.88fr;
            gap: 14px;
            --tsp-tab-w: 365px;
        }
        .tsp-bot-grid .tsp-card:nth-child(2) .tsp-curved-tab,
        .tsp-bot-grid .tsp-card:nth-child(3) .tsp-curved-tab {
            width: auto;
            min-width: 240px;
            padding-right: 14px;
            font-size: 14px;
        }
        @media (max-width: 1120px) {
            .tsp-top-grid, .tsp-mid-grid, .tsp-bot-grid { grid-template-columns: 1fr; }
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
                    <a href="{{ route('tsp.dashboard.export', array_filter(['tender_id' => $selectedTender->id, 'vendor_id' => request('vendor_id'), 'search' => request('search')])) }}" class="tsp-btn tsp-btn-green">
                        <i class="fa-solid fa-file-excel" style="font-size:14.5px;" aria-hidden="true"></i>
                        <span>Export</span>
                    </a>
                @endif
                <a href="{{ route('tenders.reports') }}" class="tsp-btn tsp-btn-white">
                    <i class="fa-solid fa-arrow-left" style="font-size:14.5px;" aria-hidden="true"></i>
                    <span>Back to List</span>
                </a>
            </div>

            @if(!$selectedTender)
                <div style="padding:14px 18px; border-radius:12px; background:#FEF2F2; border:1.5px solid #FCA5A5; color:#991B1B; font-size:13px; font-weight:700; display:flex; align-items:center; justify-content:space-between; gap:12px;">
                    <span>No matching awarded tender records found{{ request('search') ? ' for "' . e(request('search')) . '"' : '' }}.</span>
                    @if(request('search'))
                        <a href="{{ route('tsp.dashboard') }}" class="tsp-btn tsp-btn-white tsp-btn-sm">Reset Search</a>
                    @endif
                </div>
            @endif

            {{-- TENDER DETAILS & CONTACT PERSON --}}
            <div class="tsp-top-grid">
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true">
                                    <i class="fa-solid fa-file-lines"></i>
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
                                        <td>{{ $selectedTender?->effective_tender_no ?? '—' }}</td>
                                        <td class="left">{{ $selectedTender?->title ?? '—' }}</td>
                                        <td>{{ $selectedTender?->department?->name ?? '—' }}</td>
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
                                    <i class="fa-solid fa-user-tie"></i>
                                </span>
                                <span>Department / Contact Person</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="padding: 16px 18px; font-size: 13px; font-weight: 600; display: grid; gap: 11px; color:#0B2863;">
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center;">
                                <i class="fa-solid fa-user" style="font-size:14.5px;" aria-hidden="true"></i>
                            </span>
                            <span>Contact Person: <span style="color:#0F172A; font-weight:700;">{{ $selectedTender?->contact_person ?: ($selectedTender?->department?->head_of_department ?? '—') }}</span></span>
                        </div>
                        <div style="display:flex; align-items:center; gap:9px;">
                            <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center;">
                                <i class="fa-solid fa-phone" style="font-size:14.5px;" aria-hidden="true"></i>
                            </span>
                            <span>Contact Number: <span style="color:#0F172A; font-weight:700;">{{ $selectedTender?->department?->contact_no ?? '—' }}</span></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 7 LOCK PDF WAVE KPI CARDS --}}
            @php
                $kpiTenderParams = $selectedTender ? ['tender_id' => $selectedTender->id] : [];
            @endphp
            <div class="tsp-kpi-row-7">
                <a href="{{ route('tsp.purchases.index', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-1" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Purchase Register">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-cart-shopping"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Total Purchase</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalPurchase, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.sales.index', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-2" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Sales Register">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-chart-line"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Total Sales (Supply)</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalSales, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.purchases.index', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-3" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Vendor Payments in Purchase Register">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-credit-card"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Vendor Payments</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($totalVendorPaid, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.purchases.index', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-4" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Remaining Purchase Payable in Purchase Register">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Remaining Purchase Payable</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($remainingPayable, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.sales.index', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-7" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Remaining Department Payable in Sales Register">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-building-circle-exclamation"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Remaining Department Payable</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($remainingDeptPayable ?? 0, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.profitability', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-5" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Value Summary & Profitability">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Gross Profit</div>
                        <div class="tsp-kpi-val">Rs. {{ number_format($grossProfit, 0) }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
                <a href="{{ route('tsp.profitability', $kpiTenderParams) }}" class="tsp-kpi-box tsp-kpi-6" style="text-decoration:none; color:inherit; cursor:pointer;" title="View Profit Margin in Profitability Summary">
                    <div class="tsp-kpi-ico" aria-hidden="true"><i class="fa-solid fa-percent"></i></div>
                    <div class="tsp-kpi-body">
                        <div class="tsp-kpi-label">Profit Margin</div>
                        <div class="tsp-kpi-val">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</div>
                    </div>
                    <svg class="tsp-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.14"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.22"/></svg>
                </a>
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
                                    <i class="fa-solid fa-bag-shopping"></i>
                                </span>
                                <span>Purchase Items Details (Vendor / Shop Wise)</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="tsp-strip-actions">
                            <span style="font-size:11.5px; font-weight:700; color:#0B2863;">Vendor: {{ $firstPurchase?->vendor?->name ?? '—' }}</span>
                            @if($firstPurchase)
                                <a href="{{ route('tsp.purchases.edit', $firstPurchase) }}" class="tsp-circle-btn tsp-circle-edit tsp-no-print" title="Edit Purchase">
                                    <i class="fa-solid fa-pen" style="font-size:13.5px;" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('tsp.purchases.destroy', $firstPurchase) }}" data-confirm-delete="Are you sure you want to delete this record?" style="display:inline;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="tsp-circle-btn tsp-circle-del tsp-no-print" title="Delete Purchase">
                                        <i class="fa-solid fa-trash" style="font-size:13.5px;" aria-hidden="true"></i>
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
                                        <th>Vendor</th>
                                        <th>Contact No.</th>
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
                                            <td style="font-weight:500; color:#0B2863;">{{ $row['purchase']->vendor?->name ?? '—' }}</td>
                                            <td>{{ $row['purchase']->vendor?->contact_no ?? '—' }}</td>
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
                                    <i class="fa-solid fa-credit-card"></i>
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
                                        <th>Date</th>
                                        <th>Mode</th>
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
                                    <i class="fa-solid fa-receipt"></i>
                                </span>
                                <span>Sales Items / Supply Details (To Dept)</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        @if($firstSale)
                            <div class="tsp-strip-actions">
                                <a href="{{ route('tsp.sales.edit', $firstSale) }}" class="tsp-circle-btn tsp-circle-edit tsp-no-print" title="Edit Sale">
                                    <i class="fa-solid fa-pen" style="font-size:13.5px;" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('tsp.sales.show', $firstSale) }}" class="tsp-circle-btn tsp-circle-view tsp-no-print" title="View Sales Invoice">
                                    <i class="fa-solid fa-eye" style="font-size:13.5px;" aria-hidden="true"></i>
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
                                    <i class="fa-solid fa-sack-dollar"></i>
                                </span>
                                <span>Tender Wise Value Summary</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div class="tsp-table-outer">
                        <div class="tsp-table-wrap">
                            <table class="tsp-table tsp-table-kv">
                                <tbody>
                                    <tr><td class="left">Award Value (Tender)</td><td class="right" style="font-weight:500;">Rs. {{ number_format($awardValue, 0) }}</td></tr>
                                    <tr><td class="left">Total Purchase Cost</td><td class="right">Rs. {{ number_format($totalPurchase, 0) }}</td></tr>
                                    <tr><td class="left">Total Sales (Supply)</td><td class="right">Rs. {{ number_format($totalSales, 0) }}</td></tr>
                                    <tr><td class="left">Vendor Payments</td><td class="right">Rs. {{ number_format($totalVendorPaid, 0) }}</td></tr>
                                    <tr><td class="left">Remaining Purchase Payable</td><td class="right" style="color:{{ ($remainingPayable ?? 0) > 0 ? '#DC2626' : '#0F172A' }}; font-weight:{{ ($remainingPayable ?? 0) > 0 ? '700' : '600' }};">Rs. {{ number_format($remainingPayable, 0) }}</td></tr>
                                    <tr><td class="left">Remaining Department Payable</td><td class="right" style="color:{{ ($remainingDeptPayable ?? 0) > 0 ? '#DC2626' : '#0F172A' }}; font-weight:{{ ($remainingDeptPayable ?? 0) > 0 ? '700' : '600' }};">Rs. {{ number_format($remainingDeptPayable ?? 0, 0) }}</td></tr>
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
                                    <i class="fa-solid fa-chart-column"></i>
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
