<x-app-layout>
    <div class="tsp-page" style="--tsp-tab-w: 410px;">
        <div class="tsp-container">

            @include('tender_sales_purchase._subnav', [
                'pageTitle' => ($purchase ? 'Edit Purchase Entry' : 'Purchase Entry — Tender Wise'),
                'pageSubtitle' => 'Record vendor / shop items purchased and installment payments against an awarded tender',
                'searchAction' => route('tsp.purchases.index'),
                'searchPlaceholder' => 'Search Purchase No., Tender No., Vendor...'
            ])

            @php
                $isEdit = !empty($purchase);
                $tData = $awardedTenders->mapWithKeys(fn ($t) => [
                    $t->id => [
                        'no' => $t->effective_tender_no,
                        'ref' => $t->reference_no ?? '—',
                        'title' => $t->title,
                        'dept' => $t->department?->name ?? '—',
                        'contact' => $t->contact_person ?: ($t->department?->head_of_department ?? '—'),
                        'phone' => $t->department?->contact_no ?? '—',
                        'awardDate' => ($t->contract_date ?: ($t->work_order_date ?: ($t->award_letter_date ?: $t->updated_at)))?->format('d M Y') ?? '—',
                        'awardValue' => (float) ($t->contract_value ?: ($t->awarded_amount ?: ($t->budget ?: 0))),
                    ]
                ]);
                $vData = $vendors->mapWithKeys(fn ($v) => [
                    $v->id => ['contact' => $v->contact_person ?? '', 'phone' => $v->contact_no ?? '']
                ]);
                $initialItems = old('items', $isEdit ? $purchase->items->map(fn ($i) => [
                    'description' => $i->description, 'unit' => $i->unit, 'qty' => (float) $i->qty, 'rate' => (float) $i->rate
                ])->toArray() : [['description' => '', 'unit' => 'Nos', 'qty' => 1, 'rate' => 0]]);
                $initialPayments = old('payments', $isEdit ? $purchase->payments->map(fn ($p) => [
                    'payment_date' => optional($p->payment_date)->format('Y-m-d'),
                    'mode' => $p->mode,
                    'ref_no' => $p->ref_no,
                    'amount' => (float) $p->amount,
                    'remarks' => $p->remarks,
                ])->toArray() : []);
            @endphp

            <form method="POST"
                  action="{{ $isEdit ? route('tsp.purchases.update', $purchase) : route('tsp.purchases.store') }}"
                  enctype="multipart/form-data"
                  id="purchaseForm"
                  style="display:flex; flex-direction:column; gap:14px;">
                @csrf
                @if($isEdit) @method('PUT') @endif
                <input type="hidden" name="after_save" id="purAfterSave" value="list">

                {{-- TOP BAR: TENDER AUTO-DETAILS + PURCHASE NO / DATE --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:stretch;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></span>
                                    <span>Tender Details (Auto From Tender Management)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions" style="min-width:250px;">
                                <select name="tender_id" id="purTenderSelect" class="tsp-select" onchange="purSyncTender(this.value)" required>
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
                                            <td id="purTenderNo" style="font-weight:500; color:#0B2863;">{{ $selectedTender->effective_tender_no ?? '—' }}</td>
                                            <td id="purTenderTitle" class="left">{{ $selectedTender->title ?? '—' }}</td>
                                            <td id="purTenderDept">{{ $selectedTender->department->name ?? '—' }}</td>
                                            <td id="purAwardDate">{{ ($selectedTender?->contract_date ?: $selectedTender?->work_order_date ?: $selectedTender?->updated_at)?->format('d M Y') ?? '—' }}</td>
                                            <td><span class="tsp-pill-green" id="purAwardValue">Rs. {{ number_format((float) ($selectedTender?->contract_value ?: ($selectedTender?->awarded_amount ?: ($selectedTender?->budget ?: 0))), 0) }}</span></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="tsp-card" style="display:flex; flex-direction:column;">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab" style="width:auto; min-width:220px;">
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-user-tie"></i></span>
                                    <span>Department / Contact Info</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div style="padding:14px 18px; display:flex; flex-direction:column; justify-content:center; gap:10px; flex:1;">
                            <input type="hidden" name="purchase_date" value="{{ old('purchase_date', $isEdit ? optional($purchase->purchase_date)->format('Y-m-d') : now()->format('Y-m-d')) }}">
                            <div style="display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600; color:#0B2863;">
                                <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <i class="fa-regular fa-user"></i>
                                </span>
                                <span>Contact Person: <span id="purTenderContact" style="color:#0F172A; font-weight:700;">{{ $selectedTender?->contact_person ?: ($selectedTender?->department?->head_of_department ?? '—') }}</span></span>
                            </div>
                            <div style="display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600; color:#0B2863;">
                                <span style="width:30px; height:30px; border-radius:50%; background:#EEF4FF; color:#0052B4; display:inline-flex; align-items:center; justify-content:center; flex-shrink:0;">
                                    <i class="fa-solid fa-phone"></i>
                                </span>
                                <span>Contact Number: <span id="purTenderPhone" style="color:#0F172A; font-weight:700;">{{ $selectedTender?->department?->contact_no ?? '—' }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- VENDOR / SHOP DETAILS --}}
                <div class="tsp-card">
                    <div class="tsp-card-strip">
                        <div class="tsp-tab-group">
                            <div class="tsp-curved-tab">
                                <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-store"></i></span>
                                <span>Vendor / Shop Details</span>
                            </div>
                            <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                        </div>
                        <div class="tsp-strip-actions">
                            <button type="button" onclick="document.getElementById('addVendorModal').style.display='flex'" class="tsp-btn tsp-btn-blue tsp-btn-sm">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                <span>Add Vendor / Shop</span>
                            </button>
                        </div>
                    </div>
                    <div style="padding:13px 16px; display:grid; grid-template-columns: 1.35fr 1fr 1fr 0.9fr 0.9fr 0.7fr 1.1fr; gap:10px;">
                        <div>
                            <label class="tsp-f-label">Vendor / Shop Name <span style="color:#DC2626;">*</span></label>
                            <select name="vendor_id" id="purVendorSelect" class="tsp-select" onchange="purSyncVendor(this.value)" required>
                                <option value="">Select Vendor</option>
                                @foreach($vendors as $v)
                                    <option value="{{ $v->id }}" {{ (int) old('vendor_id', $purchase?->vendor_id) === (int) $v->id ? 'selected' : '' }}>{{ $v->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tsp-f-label">Contact Person</label>
                            <input type="text" id="purVendorContact" value="{{ $purchase?->vendor?->contact_person ?? '' }}" readonly class="tsp-input" style="background:#F8FAFC;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Contact Number</label>
                            <input type="text" id="purVendorPhone" value="{{ $purchase?->vendor?->contact_no ?? '' }}" readonly class="tsp-input" style="background:#F8FAFC;">
                        </div>
                        <div>
                            <label class="tsp-f-label">Vendor Invoice No.</label>
                            <input type="text" name="vendor_invoice_no" value="{{ old('vendor_invoice_no', $purchase?->vendor_invoice_no) }}" placeholder="INV-1057" class="tsp-input">
                        </div>
                        <div>
                            <label class="tsp-f-label">Invoice Date</label>
                            <input type="date" name="invoice_date" value="{{ old('invoice_date', optional($purchase?->invoice_date)->format('Y-m-d')) }}" class="tsp-input">
                        </div>
                        <div>
                            <label class="tsp-f-label">Payment Terms</label>
                            <select name="payment_terms" class="tsp-select">
                                @foreach(['Credit', 'Cash'] as $pt)
                                    <option value="{{ $pt }}" {{ old('payment_terms', $purchase?->payment_terms ?: 'Credit') === $pt ? 'selected' : '' }}>{{ $pt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="tsp-f-label">Remarks</label>
                            <input type="text" name="remarks" value="{{ old('remarks', $purchase?->remarks) }}" placeholder="Purchase notes..." class="tsp-input">
                        </div>
                    </div>
                </div>

                {{-- PURCHASE ITEMS + AMOUNT SUMMARY --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:start;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-bag-shopping"></i></span>
                                    <span>Purchase Items</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions">
                                <button type="button" onclick="purAddItemRow()" class="tsp-btn tsp-btn-green tsp-btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                    <span>Add Item</span>
                                </button>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table" id="purItemsTable">
                                    <thead>
                                        <tr>
                                            <th style="width:55px;">Sr. No.</th>
                                            <th class="left">Item Description <span style="color:#DC2626;">*</span></th>
                                            <th style="width:95px;">Unit</th>
                                            <th style="width:95px;">Qty <span style="color:#DC2626;">*</span></th>
                                            <th style="width:130px;" class="right">Rate (Rs.) <span style="color:#DC2626;">*</span></th>
                                            <th style="width:135px;" class="right">Amount (Rs.)</th>
                                            <th style="width:92px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="purItemsBody">
                                        @foreach($initialItems as $iIdx => $it)
                                            <tr>
                                                <td class="pur-sr">{{ str_pad((string) ($iIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td class="left"><input type="text" name="items[{{ $iIdx }}][description]" value="{{ $it['description'] ?? '' }}" class="tsp-input" required></td>
                                                <td>
                                                    <select name="items[{{ $iIdx }}][unit]" class="tsp-select">
                                                        @foreach(['Nos', 'Pcs', 'Set', 'Box', 'Kg', 'Ltr', 'Meter', 'Job'] as $u)
                                                            <option value="{{ $u }}" {{ ($it['unit'] ?? 'Nos') === $u ? 'selected' : '' }}>{{ $u }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="number" step="0.01" min="0.01" name="items[{{ $iIdx }}][qty]" value="{{ $it['qty'] ?? 1 }}" class="tsp-input pur-qty" oninput="purRecalc()" required></td>
                                                <td><input type="number" step="0.01" min="0.01" name="items[{{ $iIdx }}][rate]" value="{{ $it['rate'] ?? 0 }}" class="tsp-input pur-rate" oninput="purRecalc()" required style="text-align:right;"></td>
                                                <td class="right pur-line-amt" style="font-weight:500;">0</td>
                                                <td>
                                                    <div class="tsp-act-group">
                                                        <button type="button" onclick="purEditRow(this)" class="tsp-circle-btn tsp-circle-edit" title="Edit Item">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        </button>
                                                        <button type="button" onclick="purRemoveRow(this, 'items')" class="tsp-circle-btn tsp-circle-del" title="Remove Item">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="5" class="right">Total Purchase Amount</td>
                                            <td colspan="2" class="right"><span class="tsp-pill-green" id="purTotalFoot">Rs. 0</span></td>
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
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-sack-dollar"></i></span>
                                    <span>Amount Summary</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table tsp-table-kv">
                                    <tbody>
                                        <tr><td class="left">Total Items</td><td class="right" id="purSumItems" style="font-weight:500;">0</td></tr>
                                        <tr><td class="left">Total Amount (Rs.)</td><td class="right" id="purSumTotal" style="font-weight:500;">0</td></tr>
                                        <tr><td class="left" style="background:#DCFCE7; font-weight:600; color:#14532D;">Total Paid (Rs.)</td><td class="right" id="purSumPaid" style="background:#DCFCE7; font-weight:600; color:#14532D;">0</td></tr>
                                        <tr><td class="left" style="background:#FEE2E2; font-weight:600; color:#991B1B;">Remaining Payable (Rs.)</td><td class="right" id="purSumRem" style="background:#FEE2E2; font-weight:600; color:#991B1B;">0</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- PAYMENT DETAILS + REMAINING CARD --}}
                <div style="display:grid; grid-template-columns: 1.65fr 0.85fr; gap:14px; align-items:start;">
                    <div class="tsp-card">
                        <div class="tsp-card-strip">
                            <div class="tsp-tab-group">
                                <div class="tsp-curved-tab">
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-credit-card"></i></span>
                                    <span>Payment Details (Against Purchase)</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="tsp-strip-actions">
                                <button type="button" onclick="purAddPaymentRow()" class="tsp-btn tsp-btn-blue tsp-btn-sm">
                                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                                    <span>Add Payment</span>
                                </button>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table">
                                    <thead>
                                        <tr>
                                            <th style="width:55px;">Sr. No.</th>
                                            <th style="width:140px;">Payment Date</th>
                                            <th style="width:145px;">Mode of Payment</th>
                                            <th style="width:145px;">Cheque No. / Ref. No.</th>
                                            <th style="width:135px;" class="right">Amount (Rs.)</th>
                                            <th class="left">Remarks</th>
                                            <th style="width:92px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="purPaymentsBody">
                                        @foreach($initialPayments as $pIdx => $pay)
                                            <tr>
                                                <td class="pay-sr">{{ str_pad((string) ($pIdx + 1), 2, '0', STR_PAD_LEFT) }}</td>
                                                <td><input type="date" name="payments[{{ $pIdx }}][payment_date]" value="{{ $pay['payment_date'] ?? now()->format('Y-m-d') }}" class="tsp-input"></td>
                                                <td>
                                                    <select name="payments[{{ $pIdx }}][mode]" class="tsp-select">
                                                        @foreach(['Cash', 'Cheque', 'Bank Transfer'] as $m)
                                                            <option value="{{ $m }}" {{ ($pay['mode'] ?? 'Cheque') === $m ? 'selected' : '' }}>{{ $m }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="payments[{{ $pIdx }}][ref_no]" value="{{ $pay['ref_no'] ?? '' }}" placeholder="Ref / Cheque #" class="tsp-input"></td>
                                                <td><input type="number" step="0.01" min="0.01" name="payments[{{ $pIdx }}][amount]" value="{{ $pay['amount'] ?? 0 }}" class="tsp-input pur-pay-amt" oninput="purRecalc()" style="text-align:right;"></td>
                                                <td class="left"><input type="text" name="payments[{{ $pIdx }}][remarks]" value="{{ $pay['remarks'] ?? '' }}" placeholder="Advance / Part Payment" class="tsp-input"></td>
                                                <td>
                                                    <div class="tsp-act-group">
                                                        <button type="button" onclick="purEditRow(this)" class="tsp-circle-btn tsp-circle-edit" title="Edit Payment">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                        </button>
                                                        <button type="button" onclick="purRemoveRow(this, 'payments')" class="tsp-circle-btn tsp-circle-del" title="Remove Payment">
                                                            <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                        </button>
                                                    </div>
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
                                    <span class="tsp-curved-icon" aria-hidden="true"><i class="fa-solid fa-hourglass-half"></i></span>
                                    <span>Remaining</span>
                                </div>
                                <svg class="tsp-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                        </div>
                        <div class="tsp-table-outer">
                            <div class="tsp-table-wrap">
                                <table class="tsp-table tsp-table-kv">
                                    <tbody>
                                        <tr><td class="left">Purchase Amount (Rs.)</td><td class="right" id="purRemPurchase">0</td></tr>
                                        <tr><td class="left">Total Paid (Rs.)</td><td class="right" id="purRemPaid">0</td></tr>
                                        <tr><td class="left" style="background:#FEE2E2; font-weight:600; color:#991B1B;">Remaining Amount (Rs.)</td><td class="right" id="purRemLeft" style="background:#FEE2E2; font-weight:600; color:#991B1B;">0</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- FOOTER BUTTONS --}}
                <div class="tsp-card" style="padding:13px 16px; display:flex; flex-wrap:wrap; align-items:center; justify-content:flex-end; gap:12px;">
                    <div style="display:flex; gap:9px; align-items:center; flex-wrap:wrap;">
                        <button type="submit" onclick="document.getElementById('purAfterSave').value='list'" class="tsp-btn-save-doc" title="Save Record">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                            <span class="tsp-btn-sep" aria-hidden="true"></span>
                            <span>Save</span>
                        </button>
                        <a href="{{ route('tsp.purchases.index') }}" class="tsp-btn tsp-btn-white" style="height:40px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>
                            <span>Cancel</span>
                        </a>
                    </div>
                </div>
            </form>

        </div>
    </div>

    {{-- QUICK ADD VENDOR MODAL --}}
    <div id="addVendorModal" style="position:fixed; inset:0; background:rgba(15,23,42,0.45); display:none; align-items:center; justify-content:center; z-index:100; padding:16px;" onclick="if(event.target===this)this.style.display='none'">
        <div style="width:100%; max-width:440px; background:#FFFFFF; border-radius:12px; border:1.5px solid #BFDBFE; overflow:hidden;">
            <div style="background:linear-gradient(90deg,#0052B4,#0866D9); color:#FFFFFF; padding:12px 16px; display:flex; justify-content:space-between; font-weight:700;">
                <span>Add Vendor / Shop</span>
                <button type="button" onclick="document.getElementById('addVendorModal').style.display='none'" style="border:none;background:none;color:#FFFFFF;font-size:18px;cursor:pointer;">&times;</button>
            </div>
            <div style="padding:16px; display:grid; gap:10px;">
                <div><label class="tsp-f-label">Vendor / Shop Name *</label><input type="text" id="newVName" class="tsp-input"></div>
                <div><label class="tsp-f-label">Contact Person</label><input type="text" id="newVContact" class="tsp-input"></div>
                <div><label class="tsp-f-label">Contact Number</label><input type="text" id="newVPhone" class="tsp-input"></div>
                <div style="display:flex; justify-content:flex-end; gap:8px; padding-top:6px;">
                    <button type="button" onclick="document.getElementById('addVendorModal').style.display='none'" class="tsp-btn tsp-btn-white">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m15 9-6 6M9 9l6 6"/></svg>
                        <span>Cancel</span>
                    </button>
                    <button type="button" onclick="purCreateVendor()" class="tsp-btn-save-doc">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V7l-4-4zm-5 16a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5zm3-10H6V5h9v4z"/></svg>
                        <span class="tsp-btn-sep" aria-hidden="true"></span>
                        <span>Save</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        var purTenders = @json($tData);
        var purVendors = @json($vData);
        var purItemIdx = {{ count($initialItems) }};
        var purPayIdx = {{ count($initialPayments) }};

        function purSyncTender(id) {
            var t = purTenders[id];
            if (!t) return;
            document.getElementById('purTenderNo').textContent = t.no;
            document.getElementById('purTenderTitle').textContent = t.title;
            document.getElementById('purTenderDept').textContent = t.dept;
            document.getElementById('purAwardDate').textContent = t.awardDate;
            document.getElementById('purAwardValue').textContent = 'Rs. ' + Number(t.awardValue || 0).toLocaleString('en-US');
            var cEl = document.getElementById('purTenderContact');
            var pEl = document.getElementById('purTenderPhone');
            if (cEl) cEl.textContent = t.contact || '—';
            if (pEl) pEl.textContent = t.phone || '—';
        }

        function purSyncVendor(id) {
            var v = purVendors[id] || { contact: '', phone: '' };
            document.getElementById('purVendorContact').value = v.contact;
            document.getElementById('purVendorPhone').value = v.phone;
        }

        var purEditSvg = '<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>';
        var purTrashSvg = '<svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>';

        function purEditRow(btn) {
            var tr = btn.closest('tr');
            if (!tr) return;
            var firstInput = tr.querySelector('input:not([type="hidden"]), select');
            if (firstInput) {
                firstInput.focus();
                if (typeof firstInput.select === 'function') firstInput.select();
            }
        }

        function purAddItemRow() {
            var tbody = document.getElementById('purItemsBody');
            var tr = document.createElement('tr');
            tr.innerHTML = '<td class="pur-sr">00</td>' +
                '<td class="left"><input type="text" name="items[' + purItemIdx + '][description]" class="tsp-input" required></td>' +
                '<td><select name="items[' + purItemIdx + '][unit]" class="tsp-select"><option value="Nos">Nos</option><option value="Pcs">Pcs</option><option value="Set">Set</option><option value="Box">Box</option><option value="Kg">Kg</option><option value="Ltr">Ltr</option><option value="Meter">Meter</option><option value="Job">Job</option></select></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="items[' + purItemIdx + '][qty]" value="1" class="tsp-input pur-qty" oninput="purRecalc()" required></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="items[' + purItemIdx + '][rate]" value="0" class="tsp-input pur-rate" oninput="purRecalc()" required style="text-align:right;"></td>' +
                '<td class="right pur-line-amt" style="font-weight:500;">0</td>' +
                '<td><div class="tsp-act-group"><button type="button" onclick="purEditRow(this)" class="tsp-circle-btn tsp-circle-edit" title="Edit Item">' + purEditSvg + '</button><button type="button" onclick="purRemoveRow(this, \'items\')" class="tsp-circle-btn tsp-circle-del" title="Remove Item">' + purTrashSvg + '</button></div></td>';
            tbody.appendChild(tr);
            purItemIdx++;
            purRecalc();
        }

        function purAddPaymentRow() {
            var tbody = document.getElementById('purPaymentsBody');
            var tr = document.createElement('tr');
            tr.innerHTML = '<td class="pay-sr">00</td>' +
                '<td><input type="date" name="payments[' + purPayIdx + '][payment_date]" value="{{ now()->format('Y-m-d') }}" class="tsp-input"></td>' +
                '<td><select name="payments[' + purPayIdx + '][mode]" class="tsp-select"><option value="Cash">Cash</option><option value="Cheque">Cheque</option><option value="Bank Transfer">Bank Transfer</option></select></td>' +
                '<td><input type="text" name="payments[' + purPayIdx + '][ref_no]" placeholder="Ref / Cheque #" class="tsp-input"></td>' +
                '<td><input type="number" step="0.01" min="0.01" name="payments[' + purPayIdx + '][amount]" value="0" class="tsp-input pur-pay-amt" oninput="purRecalc()" style="text-align:right;"></td>' +
                '<td class="left"><input type="text" name="payments[' + purPayIdx + '][remarks]" placeholder="Advance / Part Payment" class="tsp-input"></td>' +
                '<td><div class="tsp-act-group"><button type="button" onclick="purEditRow(this)" class="tsp-circle-btn tsp-circle-edit" title="Edit Payment">' + purEditSvg + '</button><button type="button" onclick="purRemoveRow(this, \'payments\')" class="tsp-circle-btn tsp-circle-del" title="Remove Payment">' + purTrashSvg + '</button></div></td>';
            tbody.appendChild(tr);
            purPayIdx++;
            purRecalc();
        }

        function purRemoveRow(btn, kind) {
            var tbody = btn.closest('tbody');
            var tr = btn.closest('tr');
            if (!tbody || !tr) return;
            if (kind === 'items' && tbody.rows.length <= 1) return;
            var doRemove = function () {
                tr.remove();
                purRecalc();
            };
            if (typeof window.openConfirmDeleteModal === 'function') {
                window.openConfirmDeleteModal('Are you sure you want to delete this record?', doRemove);
            } else {
                doRemove();
            }
        }

        function purRecalc() {
            var itemRows = document.querySelectorAll('#purItemsBody tr');
            var total = 0;
            itemRows.forEach(function (tr, idx) {
                tr.querySelector('.pur-sr').textContent = String(idx + 1).padStart(2, '0');
                var q = parseFloat(tr.querySelector('.pur-qty').value) || 0;
                var r = parseFloat(tr.querySelector('.pur-rate').value) || 0;
                var amt = Math.round(q * r * 100) / 100;
                total += amt;
                tr.querySelector('.pur-line-amt').textContent = amt.toLocaleString('en-US');
            });

            var payRows = document.querySelectorAll('#purPaymentsBody tr');
            var paid = 0;
            payRows.forEach(function (tr, idx) {
                tr.querySelector('.pay-sr').textContent = String(idx + 1).padStart(2, '0');
                paid += parseFloat(tr.querySelector('.pur-pay-amt').value) || 0;
            });

            var rem = Math.max(0, total - paid);
            document.getElementById('purTotalFoot').textContent = 'Rs. ' + total.toLocaleString('en-US');
            document.getElementById('purSumItems').textContent = itemRows.length;
            document.getElementById('purSumTotal').textContent = total.toLocaleString('en-US');
            document.getElementById('purSumPaid').textContent = paid.toLocaleString('en-US');
            document.getElementById('purSumRem').textContent = rem.toLocaleString('en-US');
            document.getElementById('purRemPurchase').textContent = total.toLocaleString('en-US');
            document.getElementById('purRemPaid').textContent = paid.toLocaleString('en-US');
            document.getElementById('purRemLeft').textContent = rem.toLocaleString('en-US');
        }

        function purCreateVendor() {
            var name = document.getElementById('newVName').value.trim();
            if (!name) return;
            fetch('{{ route('tsp.vendors.store') }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                body: JSON.stringify({
                    name: name,
                    contact_person: document.getElementById('newVContact').value.trim(),
                    contact_no: document.getElementById('newVPhone').value.trim()
                })
            }).then(function (r) { return r.json(); }).then(function (data) {
                if (data.success) {
                    var v = data.vendor;
                    purVendors[v.id] = { contact: v.contact_person || '', phone: v.contact_no || '' };
                    var sel = document.getElementById('purVendorSelect');
                    var opt = new Option(v.name, v.id, true, true);
                    sel.add(opt);
                    purSyncVendor(v.id);
                    document.getElementById('addVendorModal').style.display = 'none';
                    document.getElementById('newVName').value = '';
                }
            });
        }

        purRecalc();
    </script>
</x-app-layout>
