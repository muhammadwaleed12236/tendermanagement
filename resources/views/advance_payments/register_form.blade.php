<x-app-layout>
    @php
        $isEdit = $transaction !== null;
        $formTitle = $isEdit ? 'Edit Advance Entry' : 'New Advance Entry';
        $breadcrumbs = ['Advance Payment Management', $formTitle];

        // Build lookup map so selecting Contact Person or Department auto-populates Contact No., Cost Centre, Department
        $deptJson = $departments->mapWithKeys(fn ($d) => [
            (string) $d->id => [
                'id' => $d->id,
                'name' => $d->name,
                'code' => $d->code ?: '',
                'contact_person' => $d->head_of_department ?: $d->name,
                'contact_no' => $d->contact_no ?: '',
            ]
        ])->all();
    @endphp

    <div class="adv-shell" x-data="advanceEntryForm(
            @js($deptJson),
            @js(old('department_id', $transaction?->department_id ? (string) $transaction->department_id : '')),
            @js(old('contact_person', $transaction?->contact_person ?? '')),
            @js(old('contact_no', $transaction?->contact_no ?? '')),
            @js(old('cost_centre', $transaction?->cost_centre ?? ''))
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
                                    <span class="adv-tab-ico"><i class="fa-solid {{ $isEdit ? 'fa-pen-to-square' : 'fa-coins' }}"></i></span>
                                    <span>{{ $formTitle }}</span>
                                </h2>
                                <svg class="adv-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                            </div>
                            <div class="adv-panel-actions">
                                <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white adv-btn-sm">
                                    <i class="fa-solid fa-arrow-left"></i><span>Back to Register</span>
                                </a>
                            </div>
                        </div>

                        <form method="POST"
                              action="{{ $isEdit ? route('advance-payments.transactions.update', $transaction->id) : route('advance-payments.register.store') }}"
                              class="adv-panel-body">
                            @csrf
                            @if($isEdit) @method('PUT') @endif
                            <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                            @if($isEdit)
                                {{-- Edit Mode Layout --}}
                                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px;">
                                    <div>
                                        <label class="adv-label">Advance No.</label>
                                        <input type="text" readonly value="{{ $nextAdvanceNo }}" class="adv-input" style="background:#DBEAFE;color:#0B2863;font-weight:800;border-color:#93C5FD;">
                                    </div>
                                    <div>
                                        <label class="adv-label">Date <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-regular fa-calendar-days"></i>
                                            <input type="date" name="transaction_date" required value="{{ old('transaction_date', $transaction->transaction_date?->toDateString()) }}" class="adv-input">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="adv-label">Contact Person <span class="req">*</span></label>
                                        <input type="text" name="contact_person" list="advContactsList" x-model="contactPerson" required class="adv-input" placeholder="Select or type Contact Person">
                                    </div>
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
                                        <label class="adv-label">Contact No. <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-phone"></i>
                                            <input type="text" name="contact_no" x-model="contactNo" required class="adv-input" placeholder="0300-1234567">
                                        </div>
                                        <label class="adv-label" style="margin-top:12px;">Department Name <span class="req">*</span></label>
                                        <select name="department_id" x-model="departmentId" @change="onDeptChange()" required class="adv-select">
                                            <option value="">Select Department</option>
                                            @foreach($departments as $dept)
                                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="adv-label">Description <span class="req">*</span></label>
                                        <textarea name="description" required rows="4" class="adv-textarea" placeholder="Enter advance description / purpose">{{ old('description', $transaction->description) }}</textarea>
                                    </div>

                                    <div>
                                        <label class="adv-label">Debit Amount (PKR) <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-coins"></i>
                                            <input type="number" step="0.01" min="0" name="debit_amount" value="{{ old('debit_amount', number_format($transaction->debit_value, 2, '.', '')) }}" class="adv-input" style="font-weight:800;">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="adv-label">Credit Amount (PKR)</label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-coins"></i>
                                            <input type="number" step="0.01" min="0" name="credit_amount" value="{{ old('credit_amount', number_format($transaction->credit_value, 2, '.', '')) }}" class="adv-input" style="font-weight:800;">
                                        </div>
                                    </div>
                                </div>
                            @else
                                {{-- New Advance Entry Layout --}}
                                <div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px;">
                                    <div>
                                        <label class="adv-label">Date <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-regular fa-calendar-days"></i>
                                            <input type="date" name="transaction_date" required value="{{ old('transaction_date', now()->toDateString()) }}" class="adv-input">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="adv-label">Contact Person <span class="req">*</span></label>
                                        <input type="text" name="contact_person" list="advContactsList" x-model="contactPerson" @change="onContactChange()" required class="adv-input" placeholder="Select Contact Person">
                                    </div>
                                    <div>
                                        <label class="adv-label">Contact No. <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-phone"></i>
                                            <input type="text" name="contact_no" x-model="contactNo" required class="adv-input" placeholder="Enter Contact No.">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="adv-label">Cost Centre <span class="req">*</span></label>
                                        <select name="cost_centre" x-model="costCentre" @change="onCostCentreChange()" required class="adv-select">
                                            <option value="">Select Cost Centre</option>
                                            @foreach($costCentres as $cc)
                                                <option value="{{ $cc }}">{{ $cc }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:minmax(220px, 1fr) minmax(300px, 2fr);gap:14px;margin-top:14px;align-items:start;">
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
                                        <label class="adv-label">Description <span class="req">*</span></label>
                                        <textarea name="description" required rows="2" class="adv-textarea" placeholder="Enter advance description / purpose (e.g. Online Transfer, Purchase, Service, etc.)">{{ old('description') }}</textarea>
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px;margin-top:14px;max-width:740px;">
                                    <div>
                                        <label class="adv-label">Debit Amount (PKR) <span class="req">*</span></label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-coins"></i>
                                            <input type="number" step="0.01" min="0" name="debit_amount" value="{{ old('debit_amount', '0.00') }}" class="adv-input" placeholder="0.00">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="adv-label">Credit Amount (PKR)</label>
                                        <div class="adv-input-ico-wrap">
                                            <i class="fa-solid fa-coins"></i>
                                            <input type="number" step="0.01" min="0" name="credit_amount" value="{{ old('credit_amount', '0.00') }}" class="adv-input" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <datalist id="advContactsList">
                                @foreach($contactPersons as $cp)
                                    <option value="{{ $cp }}">
                                @endforeach
                            </datalist>

                            <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:20px;padding-top:14px;border-top:1.5px solid #E2EBF6;">
                                <button type="submit" class="adv-btn {{ $isEdit ? 'adv-btn-blue' : 'adv-btn-green' }}">
                                    <i class="fa-solid fa-floppy-disk"></i>
                                    <span>{{ $isEdit ? 'Update Advance' : 'Save Advance' }}</span>
                                </button>
                                <a href="{{ route('advance-payments.register') }}" class="adv-btn adv-btn-white">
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
        function advanceEntryForm(deptMap, initDept, initPerson, initPhone, initCost) {
            return {
                deptMap: deptMap || {},
                departmentId: initDept || '',
                contactPerson: initPerson || '',
                contactNo: initPhone || '',
                costCentre: initCost || '',
                onDeptChange() {
                    const info = this.deptMap[this.departmentId];
                    if (info) {
                        if (info.code) this.costCentre = info.code;
                        if (!this.contactPerson || this.contactPerson === '') this.contactPerson = info.contact_person || info.name;
                        if (info.contact_no) this.contactNo = info.contact_no;
                    }
                },
                onCostCentreChange() {
                    const target = (this.costCentre || '').toUpperCase();
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.code || '').toUpperCase() === target) {
                            this.departmentId = id;
                            if (!this.contactPerson) this.contactPerson = info.contact_person || info.name;
                            if (!this.contactNo && info.contact_no) this.contactNo = info.contact_no;
                            break;
                        }
                    }
                },
                onContactChange() {
                    const needle = (this.contactPerson || '').toLowerCase();
                    if (!needle) return;
                    for (const [id, info] of Object.entries(this.deptMap)) {
                        if ((info.contact_person || '').toLowerCase() === needle || (info.name || '').toLowerCase() === needle) {
                            if (!this.departmentId) this.departmentId = id;
                            if (!this.costCentre && info.code) this.costCentre = info.code;
                            if (!this.contactNo && info.contact_no) this.contactNo = info.contact_no;
                            break;
                        }
                    }
                }
            };
        }
    </script>
</x-app-layout>
