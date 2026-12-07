@php
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
@endphp

<div x-data="reminderPopupController()"
     @open-reminder-modal.window="openModal($event.detail?.id)"
     @keydown.escape.window="open = false">

    <div x-show="open"
         x-cloak
         x-transition.opacity
         class="exp-modal-overlay"
         @click.self="open = false">
        <div class="exp-modal exp-modal-sm" x-transition>
            <div class="exp-modal-head">
                <h3 class="exp-modal-title">
                    <span class="exp-modal-title-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </span>
                    <span>Payment Reminder</span>
                </h3>
                <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="exp-modal-body">
                <template x-if="loading">
                    <div style="padding:36px;text-align:center;color:#64748b;font-weight:600;font-size:0.86rem;">
                        Loading reminder details...
                    </div>
                </template>

                <template x-if="errorMsg">
                    <div class="dcc-alert-error" x-text="errorMsg"></div>
                </template>

                <template x-if="!loading && item">
                    <div style="display:flex;flex-direction:column;gap:14px;">
                        {{-- Top Account / Due Summary --}}
                        <div style="background:#f8fafd;border:1px solid #d5e0ec;border-left:4px solid #1f62d6;border-radius:10px;padding:14px 16px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:6px;">
                                <span class="exp-badge exp-badge-blue" x-text="item.category_label"></span>
                                <span class="exp-badge"
                                      :class="item.is_overdue ? 'exp-badge-overdue' : 'exp-badge-pending'"
                                      x-text="item.days_label"></span>
                            </div>
                            <div style="font-size:1.08rem;font-weight:800;color:#0e2443;" x-text="item.account_label"></div>
                            <div style="font-size:0.78rem;color:#64748b;margin-top:3px;">
                                Ref: <strong x-text="item.voucher_no"></strong> &bull; Due Date: <strong x-text="item.due_date_formatted"></strong>
                            </div>
                        </div>

                        {{-- Authorized Amount Breakdown --}}
                        <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;">
                            <div style="background:#ffffff;border:1px solid #d5e0ec;border-radius:10px;padding:12px 14px;">
                                <div class="exp-kv-label">Outstanding Amount</div>
                                <div style="font-size:1.2rem;font-weight:800;color:#0e2443;font-variant-numeric:tabular-nums;"
                                     x-text="'PKR ' + formatMoney(item.remaining_amount)"></div>
                                <div style="font-size:0.72rem;color:#64748b;margin-top:2px;"
                                     x-text="'Total Bill: PKR ' + formatMoney(item.amount)"></div>
                            </div>
                            <div style="background:#ffffff;border:1px solid #d5e0ec;border-radius:10px;padding:12px 14px;">
                                <div class="exp-kv-label" x-text="item.minimum_due !== null ? 'Minimum Due' : 'Already Paid'"></div>
                                <div style="font-size:1.1rem;font-weight:800;color:#1f62d6;font-variant-numeric:tabular-nums;"
                                     x-text="'PKR ' + formatMoney(item.minimum_due !== null ? item.minimum_due : item.paid_amount)"></div>
                                <div style="font-size:0.72rem;color:#64748b;margin-top:2px;"
                                     x-text="item.minimum_due !== null ? ('Paid: PKR ' + formatMoney(item.paid_amount)) : ('Source: ' + (item.payment_source || 'N/A'))"></div>
                            </div>
                        </div>

                        {{-- Remind me 1 day before checkbox --}}
                        <label style="display:flex;align-items:center;gap:9px;padding:10px 12px;border-radius:8px;background:#eff6ff;border:1px solid #bfdbfe;cursor:pointer;font-size:0.82rem;font-weight:700;color:#0e2443;">
                            <input type="checkbox"
                                   x-model="remindBefore"
                                   @change="toggleRemindBefore()"
                                   style="width:16px;height:16px;accent-color:#1f62d6;">
                            <span>Remind me 1 day before due date</span>
                        </label>

                        {{-- Pay Now Subform --}}
                        <div x-show="showPayForm" x-transition style="background:#f8fafd;border:1px solid #d5e0ec;border-radius:10px;padding:14px;">
                            <div style="font-size:0.82rem;font-weight:800;color:#0e2443;margin-bottom:10px;">Record Payment</div>
                            <div class="exp-form-grid">
                                <div class="exp-field">
                                    <label class="exp-label">Payment Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" x-model="payForm.pay_amount" class="exp-input">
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
                            </div>
                            <div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="showPayForm = false">Cancel</button>
                                <button type="button" class="exp-btn-primary exp-btn-sm" :disabled="submitting" @click="submitPayNow()">Confirm Payment</button>
                            </div>
                        </div>

                        {{-- Snooze Selector --}}
                        <div x-show="showSnoozeBox" x-transition style="background:#f8fafd;border:1px solid #d5e0ec;border-radius:10px;padding:12px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                            <span style="font-size:0.8rem;font-weight:700;color:#0e2443;">Snooze reminder for:</span>
                            <div style="display:flex;align-items:center;gap:6px;">
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_days: 1 })">1 Day</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_days: 3 })">3 Days</button>
                                <button type="button" class="exp-btn-outline exp-btn-sm" @click="submitAction('snooze', { snooze_days: 7 })">7 Days</button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="exp-modal-foot" style="justify-content:space-between;" x-show="item">
                <a :href="item ? item.detail_url : '#'" class="exp-btn-outline">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    View Details
                </a>
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" class="exp-btn-outline" @click="showSnoozeBox = !showSnoozeBox; showPayForm = false;">Snooze</button>
                    <button type="button" class="exp-btn-danger-outline" :disabled="submitting" @click="submitAction('dismiss')">Dismiss</button>
                    <button type="button" class="exp-btn-primary" @click="showPayForm = !showPayForm; showSnoozeBox = false;">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Pay Now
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
            remindBefore: false,
            showPayForm: false,
            showSnoozeBox: false,
            payForm: {
                pay_amount: '',
                payment_date: new Date().toISOString().substring(0, 10),
                payment_source: 'Bank Transfer',
                payment_reference: ''
            },
            openModal(id) {
                if (!id) return;
                this.open = true;
                this.loading = true;
                this.errorMsg = '';
                this.item = null;
                this.showPayForm = false;
                this.showSnoozeBox = false;

                fetch('{{ url('/expenses-module/reminders') }}/' + id, {
                    headers: { 'Accept': 'application/json' }
                })
                .then(r => {
                    if (!r.ok) throw new Error('Unable to load reminder details.');
                    return r.json();
                })
                .then(data => {
                    this.item = data;
                    this.remindBefore = !!data.remind_before_days;
                    this.payForm.pay_amount = data.remaining_amount > 0 ? data.remaining_amount : data.amount;
                    this.payForm.payment_source = data.payment_source || 'Bank Transfer';
                    this.loading = false;
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Unable to load reminder.';
                    this.loading = false;
                });
            },
            formatMoney(v) {
                const n = parseFloat(v || 0);
                return (isNaN(n) ? 0 : n).toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            toggleRemindBefore() {
                if (!this.item) return;
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify({
                        action: 'toggle_remind_before',
                        remind_before_days: this.remindBefore ? 1 : 0
                    })
                }).catch(() => {});
            },
            submitPayNow() {
                this.submitAction('pay_now', {
                    pay_amount: this.payForm.pay_amount,
                    payment_date: this.payForm.payment_date,
                    payment_source: this.payForm.payment_source,
                    payment_reference: this.payForm.payment_reference
                });
            },
            submitAction(actionName, extra = {}) {
                if (!this.item || this.submitting) return;
                this.submitting = true;
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

                fetch(this.item.action_url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },
                    body: JSON.stringify(Object.assign({ action: actionName }, extra))
                })
                .then(r => {
                    if (!r.ok) throw new Error('Action failed.');
                    return r.json();
                })
                .then(() => {
                    window.location.reload();
                })
                .catch(err => {
                    this.errorMsg = err.message || 'Unable to update reminder.';
                    this.submitting = false;
                });
            }
        };
    }
</script>
