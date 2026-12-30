<x-app-layout>
    @php
        $isEdit = $payment !== null;
        $title = $isEdit ? 'Receive Payment – Edit Payment Entry' : 'Receive Payment – New Entry';
        $breadcrumbs = ['Advance Payment Management', 'Receive Payment', $isEdit ? 'Edit Payment' : 'New Payment'];

        $deptJson = $customers->mapWithKeys(fn ($c) => [
            (string) $c['model']->id => [
                'id' => $c['model']->id,
                'name' => $c['model']->name,
                'code' => $c['model']->code ?: '',
                'contact_person' => $c['profile']['contact_person'],
                'contact_no' => $c['profile']['mobile'] === '-' ? '' : $c['profile']['mobile'],
                'outstanding' => $isEdit && $payment->department_id === $c['model']->id
                    ? ($balances['prevOutstanding'] ?? $c['profile']['outstanding'])
                    : $c['profile']['outstanding'],
            ]
        ])->all();
    @endphp

    <div class="adv-shell" x-data="receivePaymentForm(
            @js($deptJson),
            @js(old('department_id', $selectedCustomerId ? (string) $selectedCustomerId : '')),
            @js(old('contact_person', $payment?->contact_person ?? '')),
            @js(old('contact_no', $payment?->contact_no ?? '')),
            @js(old('cost_centre', $payment?->cost_centre ?? '')),
            @js(old('amount', $payment ? number_format($payment->credit_value, 2, '.', '') : '0.00'))
        )">
        <div class="adv-container">
            @include('advance_payments._styles_and_tabs', ['breadcrumbs' => $breadcrumbs])

            <div class="adv-layout">
                @include('advance_payments._sidebar')

                <div class="adv-main">
                    <div class="adv-panel">
                        <div class="adv-panel-head">
                            <div class="adv-tab-group">
                                <h2 class="adv-panel-title">
                                    <span class="adv-tab-ico"><i class="fa-solid fa-hand-holding-dollar"></i></span>
                                    <span>{{ $title }}</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i><span>Back to {{ $isEdit ? 'Payment List' : 'Receive Payment' }}</span>
                                </a>
                            </div>
                        </div>

                        <form method="POST"
                              action="{{ $isEdit ? route('advance-payments.receive-payment.update', $payment->id) : route('advance-payments.receive-payment.store') }}"
                              class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            @csrf
                            @if($isEdit) @method('PUT') @endif
                            <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                            {{-- Row 1: Receipt No., Payment Date *, Contact Person *, Contact No. --}}
                            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
                                <div>
                                    <label class="adv-label">Receipt No.</label>
                                    <input type="text" readonly value="{{ $nextReceiptNo }}" class="adv-input" style="background:#DBEAFE;color:#0B2863;font-weight:800;border-color:#93C5FD;">
                                </div>
                                <div>
                                    <label class="adv-label">Payment Date <span class="req">*</span></label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <input type="date" name="transaction_date" required value="{{ old('transaction_date', $payment?->transaction_date?->toDateString() ?? now()->toDateString()) }}" class="adv-input">
                                    </div>
                                </div>
                                <div>
                                    <label class="adv-label">Contact Person <span class="req">*</span></label>
                                    <input type="text" name="contact_person" list="rcpContactsList" x-model="contactPerson" @input="onContactChange()" @change="onContactChange()" required class="adv-input" placeholder="Select or enter person">
                                </div>
                                <div>
                                    <label class="adv-label">Contact No.</label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="text" name="contact_no" x-model="contactNo" @change="onPhoneChange()" class="adv-input" placeholder="0333-2972224">
                                    </div>
                                </div>
                            </div>

                            {{-- Row 2: Cost Centre *, Department Name *, Payment Mode *, Reference No. --}}
                            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
                                <div>
                                    <label class="adv-label">Cost Centre <span class="req">*</span></label>
                                    <select name="cost_centre" x-model="costCentre" @change="onCostCentreChange()" required class="adv-select">
                                        <option value="">Select Cost Centre</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc }}">{{ $cc }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Department Name <span class="req">*</span></label>
                                    <select name="department_id" x-model="departmentId" @change="onDeptChange()" required class="adv-select">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $dept)
                                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Payment Mode <span class="req">*</span></label>
                                    <select name="payment_mode" required class="adv-select">
                                        @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                            <option value="{{ $pm }}" {{ old('payment_mode', $payment?->payment_mode ?? 'Cash') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Reference No.</label>
                                    <input type="text" name="reference_no" list="rcpRefSuggestionsList" value="{{ old('reference_no', $payment?->reference_no ?? '-') }}" class="adv-input" placeholder="Cheque Batch / Advance / Transfer Ref">
                                    @if($isEdit && $payment)
                                        @php $editRcpLink = \App\Models\AdvanceTransaction::resolveReferenceLink($payment); @endphp
                                        @if($editRcpLink)
                                            <div style="margin-top:4px;">
                                                <a href="{{ $editRcpLink['url'] }}" title="{{ $editRcpLink['title'] }}" style="display:inline-flex;align-items:center;gap:5px;padding:2px 8px;border-radius:999px;background:#EFF6FF;border:1px solid #93C5FD;color:#0866D9;font-size:11px;font-weight:800;text-decoration:none;">
                                                    <span>Open {{ $editRcpLink['badge'] }} ({{ $editRcpLink['label'] }})</span>
                                                    <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:9px;"></i>
                                                </a>
                                            </div>
                                        @endif
                                    @endif
                                    <datalist id="rcpRefSuggestionsList">
                                        @foreach(($refSuggestions ?? []) as $refOpt)
                                            <option value="{{ $refOpt }}">
                                        @endforeach
                                    </datalist>
                                </div>
                            </div>

                            {{-- Row 3: 3 Lock PDF Wave Cards (Outstanding Balance | Payment Amount * | Remaining Balance) --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-scale-balanced"></i></div>
                                    <div class="adv-kpi-body">
                                        <div class="adv-kpi-lbl">{{ $isEdit ? 'Previous Outstanding' : 'Outstanding Balance' }}</div>
                                        <div class="adv-kpi-val" style="color:#0052B4;" x-text="'PKR ' + formatMoney(outstandingValue())"></div>
                                    </div>
                                </div>

                                <div class="adv-kpi-card adv-kpi-blue" style="background:#EFF6FF;">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-coins"></i></div>
                                    <div class="adv-kpi-body">
                                        <label class="adv-label" style="margin-bottom:4px;">Payment Amount <span class="req">*</span></label>
                                        <input type="number" step="0.01" min="0.01" name="amount" x-model="payAmount" required class="adv-input" style="font-weight:800;font-size:15px;">
                                    </div>
                                </div>

                                <div class="adv-kpi-card adv-kpi-green">
                                    <svg class="adv-kpi-wave" viewBox="0 0 220 26" preserveAspectRatio="none" aria-hidden="true"><path d="M0,18 C45,4 95,28 150,12 C185,2 205,10 220,4 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.12"/><path d="M0,22 C60,12 115,28 175,14 C200,8 212,14 220,10 L220,26 L0,26 Z" fill="currentColor" fill-opacity="0.20"/></svg>
                                    <div class="adv-kpi-icon"><i class="fa-solid fa-calculator"></i></div>
                                    <div class="adv-kpi-body">
                                        <div class="adv-kpi-lbl">Remaining Balance</div>
                                        <div class="adv-kpi-val" style="color:#15803D;" x-text="'PKR ' + formatMoney(remainingValue())"></div>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="adv-label">Payment Description <span class="req">*</span></label>
                                <textarea name="description" required rows="2" class="adv-textarea" placeholder="Part Payment received against Advance...">{{ old('description', $payment?->description) }}</textarea>
                            </div>

                            <div>
                                <label class="adv-label">Remarks</label>
                                <textarea name="remarks" rows="2" class="adv-textarea" placeholder="Payment received as per request.">{{ old('remarks', $payment?->remarks) }}</textarea>
                            </div>

                            <datalist id="rcpContactsList">
                                @foreach($contactPersons as $cp)
                                    <option value="{{ $cp }}">
                                @endforeach
                            </datalist>

                            <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:12px;border-top:1.5px solid #E2EBF6;">
                                <button type="submit" class="adv-btn adv-btn-green">
                                    <i class="fa-solid fa-floppy-disk"></i><span>{{ $isEdit ? 'Update Payment' : 'Save Payment' }}</span>
                                </button>
                                <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white">
                                    <i class="fa-solid fa-xmark"></i><span>Cancel</span>
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function receivePaymentForm(deptMap, initDept, initPerson, initPhone, initCost, initPay) {
            return {
                deptMap: deptMap || {},
                departmentId: initDept || '',
                contactPerson: initPerson || '',
                contactNo: initPhone || '',
                costCentre: initCost || '',
                payAmount: initPay || '0.00',
                outstandingValue() {
                    const info = this.deptMap[this.departmentId];
                    return info ? parseFloat(info.outstanding || 0) : 0;
                },
                remainingValue() {
                    const paid = parseFloat(this.payAmount || 0);
                    return this.outstandingValue() - (isNaN(paid) ? 0 : paid);
                },
                formatMoney(val) {
                    return (isNaN(val) ? 0 : val).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                },
                onDeptChange() {
                    const info = this.deptMap[this.departmentId];
                    if (info) {
                        if (info.code) this.costCentre = info.code;
                        this.contactPerson = info.contact_person || info.name;
                        this.contactNo = info.contact_no || '';
                    }
                },
                onCostCentreChange() {
                    const target = (this.costCentre || '').toUpperCase();
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.code || '').toUpperCase() === target) {
                            this.departmentId = id;
                            this.contactPerson = info.contact_person || info.name;
                            this.contactNo = info.contact_no || '';
                            break;
                        }
                    }
                },
                onContactChange() {
                    const needle = (this.contactPerson || '').trim().toLowerCase();
                    if (!needle) return;
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.contact_person || '').toLowerCase() === needle || (info.name || '').toLowerCase() === needle) {
                            this.departmentId = id;
                            if (info.code) this.costCentre = info.code;
                            this.contactNo = info.contact_no || '';
                            break;
                        }
                    }
                },
                onPhoneChange() {
                    const phone = (this.contactNo || '').trim().toLowerCase();
                    if (!phone) return;
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.contact_no || '').toLowerCase() === phone) {
                            this.departmentId = id;
                            if (info.code) this.costCentre = info.code;
                            this.contactPerson = info.contact_person || info.name;
                            break;
                        }
                    }
                }
            };
        }
    </script>
</x-app-layout>
