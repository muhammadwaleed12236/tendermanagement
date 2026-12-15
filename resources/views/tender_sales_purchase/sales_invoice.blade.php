<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 280px;">
        <div class="tsp-container" style="max-width:1080px;">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => 'Sales Invoice — Supply to Department (Tender Wise)',
                'pageSubtitle' => 'Official department supply invoice and receipt balance statement',
                'searchAction' => route('tsp.sales.index'),
                'searchPlaceholder' => 'Search Sales No., Tender No...'
            ])

            {{-- ACTION TOOLBAR (HIDDEN ON PRINT) --}}
            <div class="tsp-no-print" style="display:flex; justify-content:flex-end; align-items:center; gap:9px; flex-wrap:wrap;">
                <button type="button" onclick="window.print()" class="tsp-btn tsp-btn-green">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    <span>Print</span>
                </button>
                <button type="button" onclick="window.print()" class="tsp-btn-pdf-doc" title="Download / Print PDF">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 2h8l5 5v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z" fill="#FFFFFF"/><path d="M14 2v5h5" fill="#FECACA"/><path d="M9.5 13.5c1-2.5 2.5-4 2.5-5.5s-.8-1-1 0c-.3 1.3.5 3.3 2.5 4.5 1.3.8 2.8.8 2.8 0s-1.5-.8-3.3 0c-2 .8-4.5 2-3.5 1z" stroke="#B91C1C" stroke-width="1.2" stroke-linecap="round"/><rect x="6.5" y="15.5" width="11" height="5" rx="1" fill="#B91C1C"/><text x="12" y="19.3" text-anchor="middle" font-size="4.4" font-weight="800" fill="#FFFFFF" font-family="Arial,sans-serif">PDF</text></svg>
                    <span class="tsp-btn-sep" aria-hidden="true"></span>
                    <span>PDF</span>
                </button>
                <a href="{{ route('tsp.sales.export-single', $sale) }}" class="tsp-btn tsp-btn-blue">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M8 13l4 4m0-4-4 4"/></svg>
                    <span>Excel</span>
                </a>
                <a href="{{ route('tsp.sales.index') }}" class="tsp-btn tsp-btn-white">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                    <span>Back to List</span>
                </a>
            </div>

            {{-- OFFICIAL INVOICE SHEET --}}
            <div class="tsp-card" style="padding:26px 30px;">
                {{-- COMPANY HEADER --}}
                <div style="display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:16px; padding-bottom:18px; border-bottom:2px solid #0052B4;">
                    <div>
                        <div style="font-size:24px; font-weight:800; color:#0B2863;">Al-Madina Enterprises</div>
                        <div style="font-size:13px; font-weight:600; color:#334155;">General Order Supplier &amp; Service Provider</div>
                    </div>
                    <div style="border:1.5px solid #0052B4; border-radius:10px; overflow:hidden; min-width:255px;">
                        <div style="background:linear-gradient(90deg,#0052B4,#0866D9); color:#FFFFFF; padding:6px 14px; font-size:15px; font-weight:800; text-align:center;">Sales Invoice</div>
                        <div style="padding:8px 14px; font-size:12.5px; background:#F8FAFC;">
                            <div style="display:flex; justify-content:space-between; gap:16px; margin-bottom:4px;"><strong>Invoice No.:</strong><span>{{ $sale->sales_no }}</span></div>
                            <div style="display:flex; justify-content:space-between; gap:16px;"><strong>Invoice Date:</strong><span>{{ optional($sale->sales_date)->format('d M Y') }}</span></div>
                        </div>
                    </div>
                </div>

                {{-- 2-COLUMN INFO STRIP --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin:18px 0; background:#F8FBFF; border:1px solid #DBEAFE; border-radius:10px; padding:14px 18px; font-size:12.5px;">
                    <div style="display:grid; gap:6px;">
                        <div><strong style="display:inline-block; width:125px; color:#0B2863;">Tender No.</strong>: {{ $sale->tender?->effective_tender_no ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:125px; color:#0B2863;">Tender Title</strong>: {{ $sale->tender?->title ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:125px; color:#0B2863;">Department</strong>: {{ $sale->tender?->department?->name ?? '—' }}</div>
                        <div><strong style="display:inline-block; width:125px; color:#0B2863;">Contact Person</strong>: {{ $sale->tender?->contact_person ?: ($sale->tender?->department?->head_of_department ?? '—') }}</div>
                        <div><strong style="display:inline-block; width:125px; color:#0B2863;">Contact Number</strong>: {{ $sale->tender?->department?->contact_no ?? '—' }}</div>
                    </div>
                    <div style="display:grid; gap:6px;">
                        <div><strong style="display:inline-block; width:130px; color:#0B2863;">Award Date</strong>: {{ $awardDate ? $awardDate->format('d M Y') : '—' }}</div>
                        <div><strong style="display:inline-block; width:130px; color:#0B2863;">Award Value</strong>: Rs. {{ number_format($awardValue, 0) }}</div>
                        <div><strong style="display:inline-block; width:130px; color:#0B2863;">Sales Order No.</strong>: {{ $sale->sales_order_no }}</div>
                        <div><strong style="display:inline-block; width:130px; color:#0B2863;">Delivery Location</strong>: {{ $sale->delivery_location ?: ($sale->tender?->department?->name ?? '—') }}</div>
                        <div><strong style="display:inline-block; width:130px; color:#0B2863;">Payment Terms</strong>: {{ $sale->supply_terms }}</div>
                    </div>
                </div>

                {{-- ITEMS TABLE --}}
                <div class="tsp-table-wrap" style="margin-bottom:18px;">
                    <table class="tsp-table">
                        <thead>
                            <tr>
                                <th style="width:65px;">Sr. No.</th>
                                <th class="left">Item Description</th>
                                <th style="width:85px;">Unit</th>
                                <th style="width:85px;">Qty</th>
                                <th style="width:125px;" class="right">Rate (Rs.)</th>
                                <th style="width:140px;" class="right">Amount (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sale->items as $idx => $item)
                                <tr>
                                    <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="left">{{ $item->description }}</td>
                                    <td>{{ $item->unit }}</td>
                                    <td>{{ number_format((float) $item->qty, 0) }}</td>
                                    <td class="right">{{ number_format((float) $item->rate, 0) }}</td>
                                    <td class="right" style="font-weight:700;">{{ number_format((float) $item->amount, 0) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="right">Total Amount (Rs.)</td>
                                <td class="right" style="background:#DCFCE7; color:#14532D; font-size:14px;">{{ number_format($sale->total_amount, 0) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- PAYMENT DETAILS & BALANCE SUMMARY --}}
                <div style="display:grid; grid-template-columns:1.25fr 0.85fr; gap:16px; margin-bottom:22px;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M7 15h4"/></svg></span>
                                    <span>Payment Details</span>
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
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($sale->receipts as $idx => $rec)
                                            <tr>
                                                <td>{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td>{{ optional($rec->receipt_date)->format('d M Y') }}</td>
                                                <td>{{ $rec->mode }}</td>
                                                <td>{{ $rec->ref_no ?: '—' }}</td>
                                                <td class="right">{{ number_format((float) $rec->amount, 0) }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5">No receipts recorded yet.</td></tr>
                                        @endforelse
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="4" class="right">Total Received (Rs.)</td>
                                            <td class="right" style="background:#DCFCE7; color:#14532D;">{{ number_format($sale->total_received + (float) $sale->advance_amount, 0) }}</td>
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
                                    <span>Balance Summary</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <tbody>
                                        <tr><td class="left">Sales Amount (Rs.)</td><td class="right" style="font-weight:500;">{{ number_format($sale->total_amount, 0) }}</td></tr>
                                        @if((float) $sale->advance_amount > 0)
                                            <tr><td class="left">Less: Advance (Rs.)</td><td class="right">{{ number_format((float) $sale->advance_amount, 0) }}</td></tr>
                                        @endif
                                        <tr><td class="left">Received Amount (Rs.)</td><td class="right">{{ number_format($sale->total_received + (float) $sale->advance_amount, 0) }}</td></tr>
                                        <tr>
                                            <td class="left" style="background:{{ $sale->remaining_receivable <= 0 ? '#DCFCE7' : '#FEE2E2' }}; font-weight:600;">Remaining Receivable (Rs.)</td>
                                            <td class="right" style="background:{{ $sale->remaining_receivable <= 0 ? '#DCFCE7' : '#FEE2E2' }}; font-weight:600;">{{ number_format($sale->remaining_receivable, 0) }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- REMARKS & SIGNATURES --}}
                <div style="display:grid; grid-template-columns:1.2fr 1fr; gap:24px; align-items:end; padding-top:10px;">
                    <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:9px; padding:12px 15px; font-size:12.5px;">
                        <div style="font-weight:700; color:#0B2863; margin-bottom:4px;">Remarks</div>
                        <div>{{ $sale->remarks ?: 'Supply completed as per Tender / Work Order.' }}</div>
                    </div>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:26px; padding-top:34px; text-align:center; font-size:12.5px; font-weight:700; color:#0B2863;">
                        <div style="border-top:1.5px solid #475569; padding-top:6px;">Prepared By</div>
                        <div style="border-top:1.5px solid #475569; padding-top:6px;">Authorized Signatory</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
