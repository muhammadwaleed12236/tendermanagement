<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 410px;">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => ($sale ? 'Edit Sales Entry' : 'Sales Entry — Supply to Department (Tender Wise)'),
                'pageSubtitle' => 'Record supply items delivered to procuring department and track customer payment receipts',
                'searchAction' => route('tsp.sales.index'),
                'searchPlaceholder' => 'Search Sales No., SO No., Tender No...'
            ])

            @php
                $isEdit = !empty($sale);
                $tData = $awardedTenders->mapWithKeys(fn ($t) => [
                    $t->id => [
                        'no' => $t->effective_tender_no,
                        'title' => $t->title,
                        'dept' => $t->department?->name ?? '—',
                        'contact' => $t->contact_person ?: ($t->department?->head_of_department ?? '—'),
                        'phone' => $t->department?->contact_no ?? '—',
                        'loc' => $t->department?->name ? ($t->department->name . ($t->department->city ? ', ' . $t->department->city : '')) : '',
                        'awardDate' => ($t->contract_date ?: ($t->work_order_date ?: ($t->award_letter_date ?: $t->updated_at)))?->format('d M Y') ?? '—',
                        'awardValue' => (float) ($t->contract_value ?: ($t->awarded_amount ?: ($t->budget ?: 0))),
                    ]
                ]);
                $initialItems = old('items', $isEdit ? $sale->items->map(fn ($i) => [
                    'description' => $i->description, 'unit' => $i->unit, 'qty' => (float) $i->qty, 'rate' => (float) $i->rate
                ])->toArray() : [['description' => '', 'unit' => 'Nos', 'qty' => 1, 'rate' => 0]]);
                $initialReceipts = old('receipts', $isEdit ? $sale->receipts->map(fn ($r) => [
                    'receipt_date' => optional($r->receipt_date)->format('Y-m-d'),
                    'mode' => $r->mode,
                    'ref_no' => $r->ref_no,
                    'amount' => (float) $r->amount,
                    'remarks' => $r->remarks,
                ])->toArray() : []);
            @endphp

            <form method="POST"
                  action="{{ $isEdit ? route('tsp.sales.update', $sale) : route('tsp.sales.store') }}"
                  enctype="multipart/form-data"
                  style="display:flex; flex-direction:column; gap:14px;">
                @csrf
                @if($isEdit) @method('PUT') @endif
                <input type="hidden" name="after_save" id="salAfterSave" value="list">

                {{-- TOP BAR: TENDER AUTO DETAILS + SALES NO / SO NO / DATE --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:stretch;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2.5H6a2 2 0 0 0-2 2v15a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8.5L14 2.5z"/><polyline points="14 2.5 14 8.5 20 8.5"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg></span>
                                    <span>Tender Details (Auto From Tender Management)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions" style="min-width:250px;">
                                <select name="tender_id" class="tsp-select" onchange="salSyncTender(this.value)" required>
                                    @foreach($awardedTenders as $t)
                                        <option value="{{ $t->id }}" {{ (int) old('tender_id', optional($selectedTender)->id) === (int) $t->id ? 'selected' : '' }}>
                                            {{ $t->effective_tender_no }} &ndash; {{ Str::limit($t->title, 36) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th>Tender No.</th>
                                            <th class="left">Tender Title</th>
                                            <th>Department Name</th>
                                            <th>Award Date</th>
                                            <th>Award Value</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td id="salTenderNo" style="font-weight:500; color:#0B2863;">{{ $selectedTender->effective_tender_no ?? '—' }}</td>
                                            <td id="salTenderTitle" class="left">{{ $selectedTender->title ?? '—' }}</td>
                                            <td id="salTenderDept">{{ $selectedTender->department->name ?? '—' }}</td>
                                            <td id="salAwardDate">{{ ($selectedTender?->contract_date ?: $selectedTender?->work_order_date ?: $selectedTender?->updated_at)?->format('d M Y') ?? '—' }}</td>
                                            <td><span class="tsp-pill-green" id="salAwardValue">Rs. {{ number_format((float) ($selectedTender?->contract_value ?: ($selectedTender?->awarded_amount ?: ($selectedTender?->budget ?: 0))), 0) }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tsp-card" style="padding:14px 16px; display:grid; grid-template-columns:repeat(3, 1fr); gap:9px; align-items:center;">
                        <div>
                            <label class="tsp-f-label">Sales No.</label>
                            <input type="text" value="{{ $nextSalesNo }}" readonly class="tsp-input" style="background:#F8FAFC; font-weight:700; color:#0B2863;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Sales Order No.</label>
                            <input type="text" value="{{ $nextOrderNo }}" readonly class="tsp-input" style="background:#F8FAFC; font-weight:700; color:#0B2863;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Sales Date <span style="color:#DC2626;">*</span></label>
                            <input type="date" name="sales_date" value="{{ old('sales_date', $isEdit ? optional($sale->sales_date)->format('Y-m-d') : now()->format('Y-m-d')) }}" class="tsp-input" required>
                        </div>
                    </div>
                </div>

                {{-- DEPARTMENT / CONTACT DETAILS --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 21v-4h6v4M8 7.5h2M14 7.5h2M8 11.5h2M14 11.5h2"/></svg></span>
                                <span>Department / Contact Details</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                    </div>
                    <div style="padding:13px 16px; display:grid; grid-template-columns: 1.15fr 0.9fr 0.85fr 1.15fr 0.9fr 1.1fr; gap:10px;">
                        <div>
                            <label class="tsp-f-label">Department Name <span style="color:#DC2626;">*</span></label>
                            <input type="text" id="salDeptInput" value="{{ $selectedTender?->department?->name ?? '—' }}" readonly class="tsp-input" style="background:#F8FAFC;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Contact Person</label>
                            <input type="text" id="salContactInput" value="{{ $selectedTender?->contact_person ?: ($selectedTender?->department?->head_of_department ?? '—') }}" readonly class="tsp-input" style="background:#F8FAFC;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Contact Number</label>
                            <input type="text" id="salPhoneInput" value="{{ $selectedTender?->department?->contact_no ?? '—' }}" readonly class="tsp-input" style="background:#F8FAFC;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Delivery Location</label>
                            <input type="text" name="delivery_location" id="salDeliveryLoc" value="{{ old('delivery_location', $sale?->delivery_location ?: ($selectedTender?->department?->name ? $selectedTender->department->name : '')) }}" class="tsp-input">
                        </div>
                        <div>
                            <label class="tsp-f-label">Supply Terms</label>
                            <select name="supply_terms" class="tsp-select">
                                @foreach(['As per Work Order', 'Partial Supply', 'Full Supply', 'Credit Terms'] as $st)
                                    <option value="{{ $st }}" {{ old('supply_terms', $sale?->supply_terms ?: 'As per Work Order') === $st ? 'selected' : '' }}>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tsp-f-label">Remarks</label>
                            <input type="text" name="remarks" value="{{ old('remarks', $sale?->remarks) }}" placeholder="Supply under Tender..." class="tsp-input">
                        </div>
                    </div>
                </div>

                {{-- SALES ITEMS + AMOUNT SUMMARY --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:start;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16l4-2 4 2 4-2 4 2V8z"/><path d="M8 10h8M8 14h6"/></svg></span>
                                    <span>Sales Items (Supply Details)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions">
                                <button type="button" onclick="salAddItemRow()" class="tsp-btn tsp-btn-green tsp-btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                    <span>Add Item</span>
                                </button>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th style="width:55px;">Sr. No.</th>
                                            <th class="left">Item Description <span style="color:#DC2626;">*</span></th>
                                            <th style="width:95px;">Unit</th>
                                            <th style="width:95px;">Qty <span style="color:#DC2626;">*</span></th>
                                            <th style="width:130px;" class="right">Rate (Rs.) <span style="color:#DC2626;">*</span></th>
                                            <th style="width:135px;" class="right">Amount (Rs.)</th>
                                            <th style="width:65px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="salItemsBody">
                                        @foreach($initialItems as $iIdx => $it)
                                            <tr>
                                                <td class="sal-sr">{{ str_pad((string) ($iIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="left"><input type="text" name="items[{{ $iIdx }}][description]" value="{{ $it['description'] ?? '' }}" class="tsp-input" required></td>
                                                <td>
                                                    <select name="items[{{ $iIdx }}][unit]" class="tsp-select">
                                                        @foreach(['Nos', 'Pcs', 'Set', 'Box', 'Kg', 'Ltr', 'Meter', 'Job'] as $u)
                                                            <option value="{{ $u }}" {{ ($it['unit'] ?? 'Nos') === $u ? 'selected' : '' }}>{{ $u }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="number" step="0.01" min="0.01" name="items[{{ $iIdx }}][qty]" value="{{ $it['qty'] ?? 1 }}" class="tsp-input sal-qty" oninput="salRecalc()" required></td>
                                                <td><input type="number" step="0.01" min="0.01" name="items[{{ $iIdx }}][rate]" value="{{ $it['rate'] ?? 0 }}" class="tsp-input sal-rate" oninput="salRecalc()" required style="text-align:right;"></td>
                                                <td class="right sal-line-amt" style="font-weight:500;">0</td>
                                                <td>
                                                    <button type="button" onclick="salRemoveRow(this, 'items')" class="tsp-circle-btn tsp-circle-del" title="Remove Item">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="right">Total Sales Amount</td>
                                            <td colspan="2" class="right"><span class="tsp-pill-green" id="salTotalFoot">Rs. 0</span></td>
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
                                    <span>Amount Summary</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <tbody>
                                        <tr><td class="left">Total Items</td><td class="right" id="salSumItems" style="font-weight:500;">0</td></tr>
                                        <tr><td class="left">Total Amount (Rs.)</td><td class="right" id="salSumTotal" style="font-weight:500;">0</td></tr>
                                        <tr>
                                            <td class="left">Less: Advance (Rs.)</td>
                                            <td class="right">
                                                <input type="number" step="0.01" min="0" name="advance_amount" id="salAdvanceInput" value="{{ old('advance_amount', $sale?->advance_amount ?? 0) }}" class="tsp-input" oninput="salRecalc()" style="height:30px; text-align:right;">
                                            </td>
                                        </tr>
                                        <tr><td class="left" style="background:#DCFCE7; font-weight:600; color:#14532D;">Net Receivable (Rs.)</td><td class="right" id="salSumNet" style="background:#DCFCE7; font-weight:600; color:#14532D;">0</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RECEIPTS + RECEIVABLE STATUS --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:start;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="5" width="20" height="14" rx="2.5"/><path d="M2 10h20"/><path d="M7 15h4"/></svg></span>
                                    <span>Payment Receipt Details (From Department)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions">
                                <button type="button" onclick="salAddReceiptRow()" class="tsp-btn tsp-btn-blue tsp-btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                    <span>Add Receipt</span>
                                </button>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th style="width:55px;">Sr. No.</th>
                                            <th style="width:140px;">Receipt Date</th>
                                            <th style="width:145px;">Mode of Payment</th>
                                            <th style="width:145px;">Cheque No. / Ref. No.</th>
                                            <th style="width:135px;" class="right">Amount (Rs.)</th>
                                            <th class="left">Remarks</th>
                                            <th style="width:65px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="salReceiptsBody">
                                        @foreach($initialReceipts as $rIdx => $rec)
                                            <tr>
                                                <td class="rec-sr">{{ str_pad((string) ($rIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td><input type="date" name="receipts[{{ $rIdx }}][receipt_date]" value="{{ $rec['receipt_date'] ?? now()->format('Y-m-d') }}" class="tsp-input"></td>
                                                <td>
                                                    <select name="receipts[{{ $rIdx }}][mode]" class="tsp-select">
                                                        @foreach(['Cash', 'Cheque', 'Bank Transfer'] as $m)
                                                            <option value="{{ $m }}" {{ ($rec['mode'] ?? 'Cheque') === $m ? 'selected' : '' }}>{{ $m }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="receipts[{{ $rIdx }}][ref_no]" value="{{ $rec['ref_no'] ?? '' }}" placeholder="Cheque / Ref #" class="tsp-input"></td>
                                                <td><input type="number" step="0.01" min="0.01" name="receipts[{{ $rIdx }}][amount]" value="{{ $rec['amount'] ?? 0 }}" class="tsp-input sal-rec-amt" oninput="salRecalc()" style="text-align:right;"></td>
                                                <td class="left"><input type="text" name="receipts[{{ $rIdx }}][remarks]" value="{{ $rec['remarks'] ?? '' }}" placeholder="Part / Balance Payment" class="tsp-input"></td>
                                                <td>
                                                    <button type="button" onclick="salRemoveRow(this, 'receipts')" class="tsp-circle-btn tsp-circle-del" title="Remove Receipt">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
                                    <span>Receivable Status</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <tbody>
                                        <tr><td class="left">Total Sales Amount</td><td class="right" id="salStTotal">0</td></tr>
                                        <tr><td class="left">Total Received (Rs.)</td><td class="right" id="salStRec">0</td></tr>
                                        <tr><td class="left" style="background:#FEE2E2; font-weight:600; color:#991B1B;">Remaining Receivable (Rs.)</td><td class="right" id="salStRem" style="background:#FEE2E2; font-weight:600; color:#991B1B;">0</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER --}}
                <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:10px;">
                    <label class="tsp-btn tsp-btn-white" style="cursor:pointer;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="m21.44 11.05-9.19 9.19a6 6 0 0 1-8.49-8.49l8.57-8.57A4 4 0 1 1 18 8.84l-8.59 8.57a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" style="display:none;" onchange="document.getElementById('salAttName').textContent = this.files[0] ? this.files[0].name : ''">
                        <span>Attach Documents (Work Order / Delivery Challan)</span>
                        <span id="salAttName" style="font-size:11px; color:#1565C0;">{{ $sale?->attachment_path ? basename($sale->attachment_path) : '' }}</span>
                    </label>

                    <div style="display:flex; gap:9px; align-items:center; flex-wrap:wrap;">
                        <button type="submit" onclick="document.getElementById('salAfterSave').value='list'" class="tsp-btn-save-doc" title="Save Record">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                            <span class="tsp-btn-sep" aria-hidden="true"></span>
                            <span>Save</span>
                        </button>
                        <button type="submit" onclick="document.getElementById('salAfterSave').value='print'" class="tsp-btn tsp-btn-blue" style="height:40px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                            <span>Save &amp; Print Invoice</span>
                        </button>
                        <a href="{{ route('tsp.sales.index') }}" class="tsp-btn tsp-btn-white" style="height:40px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>
                            <span>Cancel</span>
                        </a>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <script>
        var salTenders = @json($tData);
        var salItemIdx = {{ count($initialItems) }};
        var salRecIdx = {{ count($initialReceipts) }};

        function salSyncTender(id) {
            var t = salTenders[id];
            if (!t) return;
            document.getElementById('salTenderNo').textContent = t.no;
            document.getElementById('salTenderTitle').textContent = t.title;
            document.getElementById('salTenderDept').textContent = t.dept;
            document.getElementById('salAwardDate').textContent = t.awardDate;
            document.getElementById('salAwardValue').textContent = 'Rs. ' + Number(t.awardValue || 0).toLocaleString('en-US');
            document.getElementById('salDeptInput').value = t.dept;
            document.getElementById('salContactInput').value = t.contact;
            document.getElementById('salPhoneInput').value = t.phone;
            if (!document.getElementById('salDeliveryLoc').value) {
                document.getElementById('salDeliveryLoc').value = t.loc;
            }
        }

        var salTrashSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>';

        function salAddItemRow() {
            var tbody = document.getElementById('salItemsBody');
            var tr = document.createElement('tr');
            tr.innerHTML = '<td class="sal-sr">00</td>' +
                '<td class="left"><input type="text" name="items[' + salItemIdx + '][description]" class="tsp-input" required></td>' +
                '<td><select name="items[' + salItemIdx + '][unit]" class="tsp-select"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Set">Set</option><option value="Box">Box</option><option value="Kg">Kg</option><option value="Ltr">Ltr</option><option value="Meter">Meter</option><option value="Job">Job</option></select></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="items[' + salItemIdx + '][qty]" value="1" class="tsp-input sal-qty" oninput="salRecalc()" required></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="items[' + salItemIdx + '][rate]" value="0" class="tsp-input sal-rate" oninput="salRecalc()" required style="text-align:right;"></td>' +
                '<td class="right sal-line-amt" style="font-weight:500;">0</td>' +
                '<td><button type="button" onclick="salRemoveRow(this, \'items\')" class="tsp-circle-btn tsp-circle-del" title="Remove Item">' + salTrashSvg + '</button></td>';
            tbody.appendChild(tr);
            salItemIdx++;
            salRecalc();
        }

        function salAddReceiptRow() {
            var tbody = document.getElementById('salReceiptsBody');
            var tr = document.createElement('tr');
            tr.innerHTML = '<td class="rec-sr">00</td>' +
                '<td><input type="date" name="receipts[' + salRecIdx + '][receipt_date]" value="{{ now()->format('Y-m-d') }}" class="tsp-input"></td>' +
                '<td><select name="receipts[' + salRecIdx + '][mode]" class="tsp-select"><option value="Cash">Cash</option><option value="Cheque">Cheque</option><option value="Bank Transfer">Bank Transfer</option></select></td>' +
                '<td><input type="text" name="receipts[' + salRecIdx + '][ref_no]" placeholder="Cheque / Ref #" class="tsp-input"></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="receipts[' + salRecIdx + '][amount]" value="0" class="tsp-input sal-rec-amt" oninput="salRecalc()" style="text-align:right;"></td>' +
                '<td class="left"><input type="text" name="receipts[' + salRecIdx + '][remarks]" placeholder="Part / Balance Payment" class="tsp-input"></td>' +
                '<td><button type="button" onclick="salRemoveRow(this, \'receipts\')" class="tsp-circle-btn tsp-circle-del" title="Remove Receipt">' + salTrashSvg + '</button></td>';
            tbody.appendChild(tr);
            salRecIdx++;
            salRecalc();
        }

        function salRemoveRow(btn, kind) {
            var tbody = btn.closest('tbody');
            if (kind === 'items' && tbody.rows.length <= 1) return;
            btn.closest('tr').remove();
            salRecalc();
        }

        function salRecalc() {
            var itemRows = document.querySelectorAll('#salItemsBody tr');
            var total = 0;
            itemRows.forEach(function (tr, idx) {
                tr.querySelector('.sal-sr').textContent = String(idx + 1).padStart(2, '0');
                var q = parseFloat(tr.querySelector('.sal-qty').value) || 0;
                var r = parseFloat(tr.querySelector('.sal-rate').value) || 0;
                var amt = Math.round(q * r * 100) / 100;
                total += amt;
                tr.querySelector('.sal-line-amt').textContent = amt.toLocaleString('en-US');
            });

            var adv = parseFloat(document.getElementById('salAdvanceInput').value) || 0;
            var net = Math.max(0, total - adv);

            var recRows = document.querySelectorAll('#salReceiptsBody tr');
            var rec = 0;
            recRows.forEach(function (tr, idx) {
                tr.querySelector('.rec-sr').textContent = String(idx + 1).padStart(2, '0');
                rec += parseFloat(tr.querySelector('.sal-rec-amt').value) || 0;
            });

            var rem = Math.max(0, net - rec);
            document.getElementById('salTotalFoot').textContent = 'Rs. ' + total.toLocaleString('en-US');
            document.getElementById('salSumItems').textContent = itemRows.length;
            document.getElementById('salSumTotal').textContent = total.toLocaleString('en-US');
            document.getElementById('salSumNet').textContent = net.toLocaleString('en-US');
            document.getElementById('salStTotal').textContent = total.toLocaleString('en-US');
            document.getElementById('salStRec').textContent = (rec + adv).toLocaleString('en-US');
            document.getElementById('salStRem').textContent = rem.toLocaleString('en-US');
        }

        salRecalc();
    </script>
</x-app-layout>
