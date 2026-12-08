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
                            <h2 class="adv-panel-title">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2"/></svg>
                                <span>{{ $title }}</span>
                            </h2>
                            <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white adv-btn-sm">&larr; Back to {{ $isEdit ? 'Payment List' : 'Receive Payment' }}</a>
                        </div>

                        <form method="POST"
                              action="{{ $isEdit ? route('advance-payments.receive-payment.update', $payment->id) : route('advance-payments.receive-payment.store') }}"
                              class="adv-panel-body" style="display:flex;flex-direction:column;gap:14px;">
                            @csrf
                            @if($isEdit) @method('PUT') @endif
                            <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                            {{-- Row 1: Receipt No. (Auto/Locked), Payment Date *, Contact Person *, Contact No. --}}
                            <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
                                <div>
                                    <label class="adv-label">Receipt No.</label>
                                    <input type="text" readonly value="{{ $nextReceiptNo }}" class="adv-input" style="background:#dbeafe;color:#0a3d91;font-weight:800;border-color:#93c5fd;">
                                </div>
                                <div>
                                    <label class="adv-label">Payment Date <span class="req">*</span></label>
                                    <input type="date" name="transaction_date" required value="{{ old('transaction_date', $payment?->transaction_date?->toDateString() ?? now()->toDateString()) }}" class="adv-input">
                                </div>
                                <div>
                                    <label class="adv-label">Contact Person <span class="req">*</span></label>
                                    <input type="text" name="contact_person" list="rcpContactsList" x-model="contactPerson" @change="onContactChange()" required class="adv-input" placeholder="Select or enter person">
                                </div>
                                <div>
                                    <label class="adv-label">Contact No.</label>
                                    <input type="text" name="contact_no" x-model="contactNo" class="adv-input" placeholder="0333-2972224">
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
                                    <input type="text" name="reference_no" value="{{ old('reference_no', $payment?->reference_no ?? '-') }}" class="adv-input" placeholder="Cheque / Transfer Ref">
                                </div>
                            </div>

                            {{-- Row 3: Outstanding Balance | Payment Amount * | Remaining Balance --}}
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;">
                                <div class="adv-kpi-card adv-kpi-blue">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0"/></svg></div>
                                    <div>
                                        <div class="adv-kpi-lbl">{{ $isEdit ? 'Previous Outstanding' : 'Outstanding Balance' }}</div>
                                        <div class="adv-kpi-val" style="color:#0a3d91;" x-text="'PKR ' + formatMoney(outstandingValue())"></div>
                                    </div>
                                </div>

                                <div class="adv-kpi-card" style="background:#eef5ff;border-color:#93c5fd;">
                                    <div class="adv-kpi-icon" style="background:linear-gradient(135deg,#0b6ef6,#0047b3);"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2"/></svg></div>
                                    <div style="flex:1;">
                                        <label class="adv-label" style="margin-bottom:4px;">Payment Amount <span class="req">*</span></label>
                                        <input type="number" step="0.01" min="0.01" name="amount" x-model="payAmount" required class="adv-input" style="font-weight:900;font-size:0.95rem;">
                                    </div>
                                </div>

                                <div class="adv-kpi-card adv-kpi-green">
                                    <div class="adv-kpi-icon"><svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
                                    <div>
                                        <div class="adv-kpi-lbl">Remaining Balance</div>
                                        <div class="adv-kpi-val" style="color:#15803d;" x-text="'PKR ' + formatMoney(remainingValue())"></div>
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

                            <div style="display:flex;justify-content:flex-end;gap:10px;padding-top:10px;border-top:1px solid #e2e8f0;">
                                <button type="submit" class="adv-btn adv-btn-green">
                                    {{ $isEdit ? 'Update Payment' : 'Save Payment' }}
                                </button>
                                <a href="{{ route('advance-payments.receive-payment') }}" class="adv-btn adv-btn-white">&times; Cancel</a>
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
                    const needle = (this.contactPerson || '').toLowerCase();
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.contact_person || '').toLowerCase() === needle || (info.name || '').toLowerCase() === needle) {
                            this.departmentId = id;
                            if (info.code) this.costCentre = info.code;
                            this.contactNo = info.contact_no || '';
                            break;
                        }
                    }
                }
            };
        }
    </script>
</x-app-layout>
