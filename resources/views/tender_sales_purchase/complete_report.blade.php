<x-app-layout>
    <div class="tsp-page">
        <div class="tsp-container" style="max-width:1280px;">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Tender Wise Complete Report (Print / PDF)',
                'pageSubtitle' => 'Comprehensive Purchase, Sales, Payment & Profitability audit statement',
                'searchAction' => route('tsp.complete-report'),
                'searchPlaceholder' => 'Search Tender No., Title...'
            ])

            {{-- TOP SELECTOR + ACTIONS --}}
            <div class="tsp-filter-bar tsp-no-print" style="justify-content:space-between;">
                <form method="GET" action="{{ route('tsp.complete-report') }}" style="display:flex; align-items:center; gap:9px; flex:1 1 360px;">
                    <label class="tsp-f-label" style="white-space:nowrap;">Select Tender:</label>
                    <select name="tender_id" onchange="this.form.submit()" class="tsp-select" style="flex:1;">
                        @foreach($awardedTenders as $t)
                            <option value="{{ $t->id }}" {{ optional($selectedTender)->id === $t->id ? 'selected' : '' }}>
                                {{ $t->effective_tender_no }} &ndash; {{ Str::limit($t->title, 50) }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                    <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-green">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <span>Print</span>
                    </button>
                    <button type="button" onclick="window.print()" class="tsp-btn-pdf-doc" title="Download / Print PDF">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                        <span class="tsp-btn-sep" aria-hidden="true"></span>
                        <span>PDF</span>
                    </button>
                    <a href="{{ route('tsp.complete-report.export', ['tender_id' => optional($selectedTender)->id]) }}" class="tsp-btn tsp-btn-blue">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13l4 4m0-4-4 4"/></svg>
                        <span>Excel</span>
                    </a>
                    <a href="{{ route('tsp.dashboard', ['tender_id' => optional($selectedTender)->id]) }}" class="tsp-btn tsp-btn-white">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                        <span>Back</span>
                    </a>
                </div>
            </div>

            {{-- OFFICIAL COMPREHENSIVE REPORT SHEET --}}
            <div class="tsp-card" style="padding:26px 30px; display:flex; flex-direction:column; gap:18px;">

                {{-- HEADER --}}
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:14px; padding-bottom:16px; border-bottom:2px solid #0052B4;">
                    <div>
                        <div style="font-size:24px; font-weight:800; color:#0B2863;">Al-Madina Enterprises</div>
                        <div style="font-size:13px; font-weight:600; color:#334155;">General Order Supplier &amp; Service Provider</div>
                    </div>
                    <div style="background:#EFF5FF; border:1.5px solid #BFDBFE; border-radius:10px; padding:10px 18px; text-align:right;">
                        <div style="font-size:16px; font-weight:800; color:#0B2863;">Tender-wise Comprehensive Report</div>
                        <div style="font-size:12px; font-weight:600; color:#334155;">Purchase | Sales | Payment | Profitability</div>
                    </div>
                </div>

                {{-- 3-COLUMN SUMMARY METADATA --}}
                <div style="display:grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap:14px; background:#F8FBFF; border:1px solid #DBEAFE; border-radius:10px; padding:14px 18px; font-size:12.5px;">
                    <div style="display:grid; gap:6px;">
                        <div><strong style="display:inline-block; width:95px; color:#0B2863;">Tender No.</strong>: {{ $selectedTender->effective_tender_no ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:95px; color:#0B2863;">Tender Title</strong>: {{ $selectedTender->title ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:95px; color:#0B2863;">Department</strong>: {{ $selectedTender->department->name ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:95px; color:#0B2863;">Award Date</strong>: {{ $awardDate ? $awardDate->format('d M Y') : '—' }}</div>
                    </div>
                    <div style="display:grid; gap:6px;">
                        <div><strong style="display:inline-block; width:115px; color:#0B2863;">Award Value</strong>: Rs. {{ number_format($awardValue, 0) }}</div>
                        <div><strong style="display:inline-block; width:115px; color:#0B2863;">Purchase Cost</strong>: Rs. {{ number_format($totalPurchase, 0) }}</div>
                        <div><strong style="display:inline-block; width:115px; color:#0B2863;">Sales Amount</strong>: Rs. {{ number_format($totalSales, 0) }}</div>
                        <div><strong style="display:inline-block; width:115px; color:#0B2863;">Gross Profit</strong>: Rs. {{ number_format($grossProfit, 0) }}</div>
                    </div>
                    <div style="display:grid; gap:6px;">
                        <div><strong style="display:inline-block; width:145px; color:#0B2863;">Profit Margin</strong>: {{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</div>
                        <div><strong style="display:inline-block; width:145px; color:#0B2863;">Vendor Payments</strong>: Rs. {{ number_format($totalVendorPaid, 0) }}</div>
                        <div><strong style="display:inline-block; width:145px; color:#0B2863;">Vendor Payable</strong>: Rs. {{ number_format($vendorRemainingPayable, 0) }}</div>
                        <div><strong style="display:inline-block; width:145px; color:#0B2863;">Dept Receivable</strong>: Rs. {{ number_format($deptRemainingReceivable, 0) }}</div>
                    </div>
                </div>

                {{-- PURCHASE & SALES TABLES --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; --tsp-tab-w: 380px;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="20" r="1.5"/><circle cx="17" cy="20" r="1.5"/><path d="M2 3h3l2.2 11a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.2L20.5 7H6"/></svg></span>
                                    <span>Purchase Details (Vendor Wise)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th class="left">Vendor / Shop Name</th>
                                            <th>Invoice No.</th>
                                            <th>Invoice Date</th>
                                            <th class="right">Amount (Rs.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($purchases as $idx => $p)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="left">{{ $p->vendor?->name ?? '—' }}</td>
                                                <td>{{ $p->vendor_invoice_no ?: $p->purchase_no }}</td>
                                                <td>{{ ($p->invoice_date ?: $p->purchase_date)?->format('d M Y') }}</td>
                                                <td class="right">{{ number_format($p->total_amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No purchases recorded.</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="right">Total Purchase Cost (Rs.)</td>
                                            <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalPurchase, 0) }}</td>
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
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/><path d="M8 10h8M8 14h6"/></svg></span>
                                    <span>Sales Details (Supply to Department)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Sales Invoice No.</th>
                                            <th>Sales Date</th>
                                            <th class="left">Description</th>
                                            <th class="right">Amount (Rs.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sales as $idx => $s)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td style="font-weight:500;">{{ $s->sales_no }}</td>
                                                <td>{{ optional($s->sales_date)->format('d M Y') }}</td>
                                                <td class="left">{{ Str::limit($s->items->pluck('description')->implode(', ') ?: 'Supply', 38) }}</td>
                                                <td class="right">{{ number_format($s->total_amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No sales recorded.</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="right">Total Sales Amount (Rs.)</td>
                                            <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalSales, 0) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYMENT DETAILS, FINANCIAL SUMMARY & CHART --}}
                @php $maxC = max($awardValue, $totalSales, $totalPurchase, 1); @endphp
                <div style="display:grid; grid-template-columns:1.1fr 0.9fr 0.9fr; gap:14px; --tsp-tab-w: 315px;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M7 15h4"/></svg></span>
                                    <span>Vendor Payment Details</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th>Sr.</th>
                                            <th>Date</th>
                                            <th>Mode</th>
                                            <th>Cheque / Ref.</th>
                                            <th class="right">Amount (Rs.)</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($payments as $idx => $pay)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td>{{ optional($pay->payment_date)->format('d M Y') }}</td>
                                                <td>{{ $pay->mode }}</td>
                                                <td>{{ $pay->ref_no ?: '—' }}</td>
                                                <td class="right">{{ number_format((float) $pay->amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No payments recorded.</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="right">Total Payments (Rs.)</td>
                                            <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($totalVendorPaid, 0) }}</td>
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
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></span>
                                    <span>Financial Summary</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <tbody>
                                        <tr><td class="left">Award Value (Rs.)</td><td class="right">{{ number_format($awardValue, 0) }}</td></tr>
                                        <tr><td class="left">Purchase Cost (Rs.)</td><td class="right">{{ number_format($totalPurchase, 0) }}</td></tr>
                                        <tr><td class="left">Vendor Remaining Payable</td><td class="right" style="color:{{ $vendorRemainingPayable > 0 ? '#B91C1C' : '#15803D' }}; font-weight:500;">{{ number_format($vendorRemainingPayable, 0) }}</td></tr>
                                        <tr><td class="left">Sales Amount (Rs.)</td><td class="right">{{ number_format($totalSales, 0) }}</td></tr>
                                        <tr><td class="left">Dept Remaining Receivable</td><td class="right" style="color:{{ $deptRemainingReceivable > 0 ? '#B91C1C' : '#15803D' }}; font-weight:500;">{{ number_format($deptRemainingReceivable, 0) }}</td></tr>
                                        <tr><td class="left" style="background:#DCFCE7; font-weight:600; color:#14532D;">Gross Profit (Rs.)</td><td class="right" style="background:#DCFCE7; font-weight:600; color:#14532D;">{{ number_format($grossProfit, 0) }}</td></tr>
                                        <tr><td class="left" style="background:#E3F2FD; font-weight:600; color:#0B2863;">Profit Margin</td><td class="right" style="background:#E3F2FD; font-weight:600; color:#0B2863;">{{ $profitMargin !== null ? number_format($profitMargin, 2) . '%' : '-' }}</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20h-19"/></svg></span>
                                    <span>Amount Comparison</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div style="height:165px; padding:26px 14px 8px; display:flex; align-items:flex-end; justify-content:center; gap:20px; border-bottom:1.5px solid #CBD5E1;">
                            <div style="width:52px; border-radius:6px 6px 0 0; background:#1D75F0; height:{{ max(14, round(($awardValue/$maxC)*110)) }}px; position:relative;">
                                <span style="position:absolute;top:-18px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:800;">{{ number_format($awardValue,0) }}</span>
                            </div>
                            <div style="width:52px; border-radius:6px 6px 0 0; background:#16A34A; height:{{ max(14, round(($totalSales/$maxC)*110)) }}px; position:relative;">
                                <span style="position:absolute;top:-18px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:800;">{{ number_format($totalSales,0) }}</span>
                            </div>
                            <div style="width:52px; border-radius:6px 6px 0 0; background:#F59E0B; height:{{ max(14, round(($totalPurchase/$maxC)*110)) }}px; position:relative;">
                                <span style="position:absolute;top:-18px;left:50%;transform:translateX(-50%);font-size:10px;font-weight:800;">{{ number_format($totalPurchase,0) }}</span>
                            </div>
                        </div>
                        <div style="display:flex; justify-content:center; gap:20px; padding:8px; font-size:10.5px; font-weight:700; color:#0B2863;">
                            <span>Award Value</span><span>Sales Amount</span><span>Purchase Cost</span>
                        </div>
                    </div>
                </div>

                {{-- REMARKS (SECTION 5.9 STATUS RULE) & SIGNATURES --}}
                <div style="display:grid; grid-template-columns:1.1fr 1.2fr; gap:24px; align-items:end; padding-top:8px;">
                    <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:9px; padding:12px 15px; font-size:12.5px;">
                        <div style="font-weight:700; color:#0B2863; margin-bottom:4px;">Remarks</div>
                        @if($isAccountClosed)
                            <div style="color:#14532D; font-weight:700;">Supply completed as per Tender / Work Order. All vendor payments and department receipts settled; account closed.</div>
                        @else
                            <div style="color:#334155;">
                                Account active —
                                Vendor Remaining Payable: <strong>Rs. {{ number_format($vendorRemainingPayable, 0) }}</strong> |
                                Department Remaining Receivable: <strong>Rs. {{ number_format($deptRemainingReceivable, 0) }}</strong>.
                            </div>
                        @endif
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:18px; padding-top:34px; text-align:center; font-size:12px; font-weight:700; color:#0B2863;">
                        <div style="border-top:1.5px solid #475569; padding-top:6px;">Prepared By</div>
                        <div style="border-top:1.5px solid #475569; padding-top:6px;">Checked By</div>
                        <div style="border-top:1.5px solid #475569; padding-top:6px;">Authorized Signatory</div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
