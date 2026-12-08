@php
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
@endphp

<div x-data="reminderPopupController()"
     @open-reminder-modal.window="openSingle($event.detail?.id)"
     @open-reminder-queue.window="openQueue($event.detail?.queue || [], $event.detail?.index || 0)"
     @keydown.escape.window="open = false">

    <div x-show="open"
         x-cloak
         x-transition.opacity
         class="exp-modal-overlay"
         @click.self="open = false">
        <div class="exp-modal exp-modal-sm exp-rem-modal" x-transition>
            {{-- Deep Purple Universal Reminder Header (PDF 1 Page 3) --}}
            <div class="exp-modal-head">
                <h3 class="exp-modal-title">
                    <span class="exp-modal-title-icon">
                        <template x-if="item && item.module_category === 'credit_card_payments'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                        </template>
                        <template x-if="item && item.module_category === 'utilities'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </template>
                        <template x-if="item && item.module_category === 'home_expenses'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        </template>
                        <template x-if="item && item.module_category === 'department_daily_expenses'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"/></svg>
                        </template>
                        <template x-if="!item || item.module_category === 'office_expenses'">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        </template>
                    </span>
                    <span x-text="item ? item.modal_title : 'Payment Reminder'"></span>
                </h3>
                <div style="display:flex;align-items:center;gap:8px;">
                    <template x-if="queue.length > 1">
                        <span style="font-size:0.72rem;font-weight:700;background:rgba(255,255,255,0.18);padding:3px 9px;border-radius:999px;"
                              x-text="'Reminder ' + (queueIndex + 1) + ' of ' + queue.length"></span>
                    </template>
                    <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <div class="exp-modal-body">
                <template x-if="loading">
                    <div style="padding:36px;text-align:center;color:#64748b;font-weight:600;font-size:0.86rem;">
                        Loading reminder schedule...
                    </div>
                </template>

                <template x-if="errorMsg">
                    <div class="dcc-alert-error" x-text="errorMsg"></div>
                </template>

                <template x-if="!loading && item">
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        {{-- Prompt Header Box --}}
                        <div style="display:flex;align-items:center;gap:12px;">
                            <div style="width:48px;height:48px;border-radius:12px;background:#f3e8ff;color:#52008F;display:flex;align-items:center;justify-content:center;flex-shrink:0;border:1px solid #d8b4fe;">
                                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            </div>
                            <div style="min-width:0;flex:1;">
                                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;flex-wrap:wrap;">
                                    <div style="font-size:0.98rem;font-weight:800;color:#4c1d95;" x-text="item.modal_title"></div>
                                    <span class="exp-badge"
                                          :class="item.is_overdue ? 'exp-badge-overdue' : 'exp-badge-pending'"
                                          x-text="item.days_label"></span>
                                </div>
                                <div style="font-size:0.78rem;color:#64748b;margin-top:2px;" x-text="item.subtitle"></div>
                            </div>
                        </div>

                        {{-- Dynamic Category-Specific Detail Shaded Grid (PDF 1 Page 3) --}}
                        <div class="exp-rem-shaded-box">
                            <div style="display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 14px;">
                                <template x-for="(fld, idx) in item.fields" :key="idx">
                                    <div :style="idx >= 3 ? 'grid-column: span 1;' : ''">
                                        <div style="font-size:0.68rem;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:2px;" x-text="fld.label"></div>
                                        <div style="font-size:0.84rem;font-weight:800;color:#0e2443;overflow-wrap:anywhere;" x-text="fld.value"></div>
                                    </div>
                                </template>
                            </div>

                            {{-- Remind Me 1 Day Before Checkbox --}}
                            <label style="display:flex;align-items:center;gap:8px;margin-top:12px;padding-top:10px;border-top:1px solid #ddd6fe;cursor:pointer;font-size:0.8rem;font-weight:700;color:#4c1d95;">
                                <input type="checkbox"
                                       x-model="remindBefore"
                                       @change="toggleRemindBefore()"
                                       style="width:15px;height:15px;accent-color:#52008F;">
                                <span>Remind me 1 day before</span>
                            </label>
                        </div>

                        {{-- Pay Now Subform (with optional Voucher Upload) --}}
                        <div x-show="showPayForm" x-transition style="background:#f8fafd;border:1px solid #cbd5e1;border-radius:10px;padding:14px;">
                            <div style="font-size:0.84rem;font-weight:800;color:#0e2443;margin-bottom:10px;">Confirm Payment &amp; Upload Voucher</div>
                            <div class="exp-form-grid">
                                <div class="exp-field">
                                    <label class="exp-label">Payment Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" x-model="payForm.pay_amount" class="exp-input" placeholder="Enter exact payment amount">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Date</label>
                                    <input type="date" x-model="payForm.payment_date" class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select x-model="payForm.payment_source" class="exp-select">
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Reference / Txn #</label>
                                    <input type="text" x-model="payForm.payment_reference" class="exp-input" placeholder="Optional">
                                </div>
                                <div class="exp-field span-2">
                                    <label class="exp-label">Voucher / Receipt File (Optional)</label>
                                    <input type="file" x-ref="payVoucherInput" accept=".jpg,.jpeg,.png,.webp,.pdf" class="exp-input" style="padding:4px 8px;height:auto;">
                                </div>
                            </div>
                            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="showPayForm = false">Cancel</button>
                                <button type="button" class="exp-btn-primary exp-btn-sm" style="background:#52008F;border-color:#3b0068;" :disabled="submitting" @click="submitPayNow()">Confirm Payment</button>
                            </div>
                        </div>

                        {{-- Snooze Options Box --}}
                        <div x-show="showSnoozeBox" x-transition style="background:#f5f3ff;border:1px solid #ddd6fe;border-radius:10px;padding:12px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;">
                            <span style="font-size:0.8rem;font-weight:700;color:#4c1d95;">Postpone reminder:</span>
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:6px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: '4_hours' })">4 Hours</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: 'tomorrow_morning' })">Tomorrow Morning</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_mode: 'days', snooze_days: 3 })">3 Days</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="exp-modal-foot" style="justify-content:space-between;" x-show="item">
                <a :href="item ? item.detail_url : '#'" class="exp-btn-outline">
                    View Details
                </a>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button"
                            class="exp-btn-primary"
                            style="background:#4c1d95;border-color:#3b0068;"
                            @click="showPayForm = !showPayForm; showSnoozeBox = false;">
                        Pay Now
                    </button>
                    <button type="button"
                            class="exp-btn-outline"
                            :disabled="submitting"
                            @click="submitAction('dismiss')">
                        Decline
                    </button>
                    <button type="button"
                            class="exp-btn-outline"
                            @click="showSnoozeBox = !showSnoozeBox; showPayForm = false;">
                        Snooze
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function reminderPopupController() {
        return {
            open: false,
            loading: false,
            submitting: false,
            errorMsg: '',
            item: null,
            queue: [],
            queueIndex: 0,
            remindBefore: false,
            showPayForm: false,
            showSnoozeBox: false,
            payForm: {
                pay_amount: '',
                payment_date: new Date().toISOString().substring(0, 10),
                payment_source: 'Bank Transfer',
                payment_reference: ''
            },
            openQueue(queueList, idx = 0) {
                this.queue = Array.isArray(queueList) ? queueList : [];
                this.queueIndex = idx;
                if (this.queue.length === 0) return;
                this.openSingle(this.queue[idx].expense_id);
            },
            openSingle(id) {
                if (!id) return;
                this.open = true;
                this.loading = true;
                this.errorMsg = '';
                this.showPayForm = false;
                this.showSnoozeBox = false;
                fetch(`{{ url('expenses-module/reminders') }}/${id}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(res => {
                    if (!res.ok) throw new Error('Unable to load reminder details.');
                    return res.json();
                })
                .then(data => {
                    this.item = data;
                    this.remindBefore = !!data.remind_before_days;
                    this.payForm.pay_amount = data.remaining_amount !== null ? data.remaining_amount : '';
                    this.payForm.payment_source = data.payment_source || 'Bank Transfer';
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Failed to load reminder.';
                })
                .finally(() => {
                    this.loading = false;
                });
            },
            advanceQueueOrReload() {
                if (this.queue.length > 0 && (this.queueIndex + 1) < this.queue.length) {
                    this.queueIndex++;
                    this.openSingle(this.queue[this.queueIndex].expense_id);
                } else {
                    window.location.reload();
                }
            },
            toggleRemindBefore() {
                if (!this.item) return;
                this.submitAction('toggle_remind_before', { remind_before_days: this.remindBefore ? 1 : 0 }, false);
            },
            submitPayNow() {
                if (!this.item) return;
                const fd = new FormData();
                fd.append('action', 'pay_now');
                if (this.payForm.pay_amount) fd.append('pay_amount', this.payForm.pay_amount);
                fd.append('payment_date', this.payForm.payment_date || '');
                fd.append('payment_source', this.payForm.payment_source || 'Bank Transfer');
                fd.append('payment_reference', this.payForm.payment_reference || '');
                const fileInput = this.$refs.payVoucherInput;
                if (fileInput && fileInput.files && fileInput.files[0]) {
                    fd.append('receipt_file', fileInput.files[0]);
                }

                this.submitting = true;
                this.errorMsg = '';
                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: fd
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Payment confirmation failed.');
                    this.advanceQueueOrReload();
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Request failed.';
                })
                .finally(() => {
                    this.submitting = false;
                });
            },
            submitAction(action, extra = {}, reloadAfter = true) {
                if (!this.item) return;
                this.submitting = true;
                this.errorMsg = '';
                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(Object.assign({ action }, extra))
                })
                .then(async res => {
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || 'Action failed.');
                    if (reloadAfter) {
                        this.advanceQueueOrReload();
                    }
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Request failed.';
                })
                .finally(() => {
                    this.submitting = false;
                });
            }
        };
    }
</script>
