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

            <style>
                .adv-desc-attach-pair {
                    grid-column: 1 / -1;
                    display: grid;
                    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
                    gap: 14px 18px;
                    align-items: start;
                }
                @media (max-width: 720px) {
                    .adv-desc-attach-pair {
                        grid-template-columns: minmax(0, 1fr);
                    }
                }
                .adv-pair-col {
                    display: flex;
                    flex-direction: column;
                    min-width: 0;
                    width: 100%;
                }
                .adv-pair-col > .adv-label {
                    margin: 0 0 6px 0 !important;
                    line-height: 18px !important;
                }
                .adv-pair-col .adv-textarea.adv-pair-textarea {
                    height: 114px !important;
                    min-height: 114px !important;
                    max-height: 114px !important;
                    margin: 0 !important;
                    resize: none !important;
                }
                .adv-drop-container {
                    width: 100%;
                    margin: 0 !important;
                    display: flex;
                    flex-direction: column;
                }
                .adv-dropzone {
                    width: 100%;
                    height: 114px !important;
                    min-height: 114px !important;
                    max-height: 114px !important;
                    margin: 0 !important;
                    border: 2px dashed #8EB1E0 !important;
                    background: #F7FAFF;
                    border-radius: 11px;
                    padding: 12px 16px;
                    display: flex;
                    flex-direction: column;
                    align-items: center;
                    justify-content: center;
                    text-align: center;
                    cursor: pointer;
                    box-sizing: border-box !important;
                    transition: border-color 0.15s ease, background-color 0.15s ease;
                }
                .adv-dropzone:hover,
                .adv-dropzone.is-dragging {
                    border-color: #0866D9 !important;
                    background: #EDF4FF;
                }
                .adv-dropzone.has-file {
                    border-color: #16A34A !important;
                    background: #F0FDF4;
                }
            </style>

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
                              enctype="multipart/form-data"
                              action="{{ $isEdit ? route('advance-payments.transactions.update', $transaction->id) : route('advance-payments.register.store') }}"
                              class="adv-panel-body">
                            @csrf
                            @if($isEdit) @method('PUT') @endif
                            <input type="hidden" name="idempotency_token" value="{{ $idempotencyToken }}">

                            {{-- Exact Mistake 10 Page 26-27 Field Order (Both New & Edit Modes) --}}
                            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px 18px;">
                                {{-- Row 1: Advance No. | Date --}}
                                <div>
                                    <label class="adv-label">Advance No.</label>
                                    <input type="text" readonly value="{{ $nextAdvanceNo }}" class="adv-input" style="background:#DBEAFE;color:#0B2863;font-weight:800;border-color:#93C5FD;">
                                </div>
                                <div>
                                    <label class="adv-label">Date <span class="req">*</span></label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-calendar-days"></i>
                                        <input type="date" name="transaction_date" required value="{{ old('transaction_date', $transaction?->transaction_date?->toDateString() ?? now()->toDateString()) }}" class="adv-input">
                                    </div>
                                </div>

                                {{-- Row 2: Contact Person | Contact No. --}}
                                <div>
                                    <label class="adv-label">Contact Person <span class="req">*</span></label>
                                    <input type="text" name="contact_person" list="advContactsList" x-model="contactPerson" @input="onContactChange()" @change="onContactChange()" required class="adv-input" placeholder="Select or type Contact Person">
                                </div>
                                <div>
                                    <label class="adv-label">Contact No. <span class="req">*</span></label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-phone"></i>
                                        <input type="text" name="contact_no" x-model="contactNo" @change="onPhoneChange()" required class="adv-input" placeholder="0300-1234567">
                                    </div>
                                </div>

                                {{-- Row 3: Cost Centre | Department Name --}}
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

                                {{-- Row 4: Debit Amount (PKR) | Credit Amount (PKR) --}}
                                <div>
                                    <label class="adv-label">Debit Amount (PKR)</label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-coins"></i>
                                        <input type="number" step="0.01" min="0" name="debit_amount" value="{{ old('debit_amount', $isEdit ? number_format($transaction->debit_value, 2, '.', '') : '0.00') }}" class="adv-input" style="font-weight:800;" placeholder="0.00">
                                    </div>
                                </div>
                                <div>
                                    <label class="adv-label">Credit Amount (PKR)</label>
                                    <div class="adv-input-ico-wrap">
                                        <i class="fa-solid fa-coins"></i>
                                        <input type="number" step="0.01" min="0" name="credit_amount" value="{{ old('credit_amount', $isEdit ? number_format($transaction->credit_value, 2, '.', '') : '0.00') }}" class="adv-input" style="font-weight:800;" placeholder="0.00">
                                    </div>
                                </div>

                                {{-- Row 5: Payment Mode * | Reference No. (Optional) --}}
                                <div>
                                    <label class="adv-label">Payment Mode <span class="req">*</span></label>
                                    <select name="payment_mode" required class="adv-select">
                                        @foreach(\App\Http\Controllers\AdvancePaymentController::PAYMENT_MODES as $pm)
                                            <option value="{{ $pm }}" {{ old('payment_mode', $transaction?->payment_mode ?: 'Online Transfer') === $pm ? 'selected' : '' }}>{{ $pm }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="adv-label">Reference No. <span style="color:#64748B;font-weight:600;">(Optional)</span></label>
                                    <input type="text" name="reference_no" value="{{ old('reference_no', $transaction?->reference_no ?? '') }}" class="adv-input" placeholder="Enter Cheque Batch No. (e.g. CHQ-2026-0001), Slip No., or Reference No. (Optional)">
                                </div>

                                {{-- Row 6: Description & Attachment Side-by-Side (Equal Size & Software Dropzone Design) --}}
                                <div class="adv-desc-attach-pair">
                                    <div class="adv-pair-col">
                                        <label class="adv-label">Description <span class="req">*</span></label>
                                        <textarea name="description" required rows="3" class="adv-textarea adv-pair-textarea" placeholder="Enter advance description / purpose (e.g. Online Transfer, Purchase, Service, etc.)">{{ old('description', $transaction?->description ?? '') }}</textarea>
                                    </div>

                                    <div class="adv-pair-col">
                                        <label class="adv-label">Attachment <span style="color:#64748B;font-weight:600;">(Optional)</span></label>
                                        <div class="adv-drop-container"
                                             x-data="{
                                                dragging: false,
                                                fileName: '',
                                                fileSize: '',
                                                removeExisting: false,
                                                handleFile(file) {
                                                    if (!file) return;
                                                    this.fileName = file.name;
                                                    this.fileSize = (file.size / 1024 / 1024) >= 1
                                                        ? (file.size / 1024 / 1024).toFixed(2) + ' MB'
                                                        : Math.max(1, Math.round(file.size / 1024)) + ' KB';
                                                    this.removeExisting = false;
                                                },
                                                onDrop(e) {
                                                    this.dragging = false;
                                                    const files = e.dataTransfer?.files;
                                                    if (files && files.length > 0 && this.$refs.fileInput) {
                                                        const dt = new DataTransfer();
                                                        dt.items.add(files[0]);
                                                        this.$refs.fileInput.files = dt.files;
                                                        this.handleFile(files[0]);
                                                    }
                                                },
                                                clearSelected() {
                                                    if (this.$refs.fileInput) this.$refs.fileInput.value = '';
                                                    this.fileName = '';
                                                    this.fileSize = '';
                                                }
                                             }">
                                            <div @click="$refs.fileInput.click()"
                                                 @dragover.prevent="dragging = true"
                                                 @dragleave.prevent="dragging = false"
                                                 @drop.prevent="onDrop($event)"
                                                 :class="{ 'is-dragging': dragging, 'has-file': !!fileName }"
                                                 class="adv-dropzone">
                                                <input type="file"
                                                       x-ref="fileInput"
                                                       name="attachment"
                                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip"
                                                       @change="handleFile($event.target.files[0])"
                                                       style="display:none;">
                                                <i class="fa-solid"
                                                   :class="fileName ? 'fa-circle-check' : 'fa-cloud-arrow-up'"
                                                   :style="{ color: fileName ? '#16A34A' : '#0866D9', fontSize: '25px', marginBottom: '5px', pointerEvents: 'none' }"
                                                   aria-hidden="true"></i>
                                                <template x-if="!fileName">
                                                    <div style="pointer-events:none;">
                                                        <div style="font-size:13px;font-weight:600;color:#0B2863;">
                                                            Drag &amp; drop files here or <span style="color:#0866D9;font-weight:700;">click to upload</span>
                                                        </div>
                                                        <div style="font-size:11px;font-weight:500;color:#4B6794;margin-top:3px;">
                                                            Supports PDF, DOC, DOCX, JPEG, PNG, ZIP &bull; Max size 10 MB
                                                        </div>
                                                    </div>
                                                </template>
                                                <template x-if="fileName">
                                                    <div @click.stop style="display:inline-flex;align-items:center;flex-wrap:wrap;justify-content:center;gap:7px;padding:4px 12px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;color:#14532D;font-size:12px;font-weight:700;">
                                                        <span x-text="fileName"></span>
                                                        <span style="color:#475569;" x-text="'(' + fileSize + ')'"></span>
                                                        <button type="button" @click="clearSelected()" style="background:none;border:none;color:#DC2626;cursor:pointer;font-size:13px;padding:0 2px;" title="Remove selected file">
                                                            <i class="fa-solid fa-circle-xmark"></i>
                                                        </button>
                                                    </div>
                                                </template>
                                            </div>

                                            @if($isEdit && $transaction?->attachment_path)
                                                <div style="margin-top:8px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;padding:8px 12px;border-radius:8px;background:#F1F5F9;border:1px solid #CBD5E1;font-size:12px;">
                                                    <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:#0B2863;">
                                                        <i class="fa-solid fa-paperclip" style="color:#0866D9;"></i>
                                                        <span>Current File:</span>
                                                        <a href="{{ route('advance-payments.transactions.attachment', $transaction->id) }}" target="_blank" style="color:#0866D9;text-decoration:underline;">
                                                            {{ $transaction->attachment_name ?: basename($transaction->attachment_path) }}
                                                        </a>
                                                    </div>
                                                    <label style="display:inline-flex;align-items:center;gap:5px;color:#DC2626;font-weight:700;cursor:pointer;">
                                                        <input type="checkbox" name="remove_attachment" value="1" x-model="removeExisting">
                                                        <span>Remove Attachment</span>
                                                    </label>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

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
