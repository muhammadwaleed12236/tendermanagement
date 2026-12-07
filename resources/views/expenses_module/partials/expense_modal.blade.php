@php
    $categories = $categories ?? \App\Http\Controllers\ExpenseModuleController::CATEGORIES;
    $defaultCategory = $category ?? '';
    $departments = $departments ?? collect();
    $costCentres = $costCentres ?? collect();
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
    $nextFormIds = $nextFormIds ?? ($defaultCategory ? [$defaultCategory => ($nextFormId ?? '')] : []);

    $deptMap = $departments->mapWithKeys(fn ($d) => [$d->id => ['code' => $d->code ?? '', 'name' => $d->name]])->all();
    $codeToDeptMap = $costCentres->filter(fn ($c) => !empty($c->code))->mapWithKeys(fn ($c) => [$c->code => (string) $c->id])->all();
@endphp

<div x-data="expenseModalController(
        @js($categories),
        @js($nextFormIds),
        @js($deptMap),
        @js($codeToDeptMap),
        @js($defaultCategory),
        {{ request()->query('open_create') ? 'true' : 'false' }}
     )"
     x-init="init()"
     @open-expense-create.window="openCreate($event.detail?.category)"
     @open-expense-edit.window="openEdit($event.detail?.category, $event.detail?.id)"
     @keydown.escape.window="open = false">

    <div x-show="open"
         x-cloak
         x-transition.opacity
         class="exp-modal-overlay"
         @click.self="open = false">
        <div class="exp-modal" :class="'exp-theme-' + activeCategory" x-transition>
            <form :action="formAction" method="POST" enctype="multipart/form-data" @submit="submitting = true">
                @csrf
                <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">

                <div class="exp-modal-head">
                    <h3 class="exp-modal-title">
                        <span class="exp-modal-title-icon">
                            <svg x-show="activeCategory === 'home_expenses'" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <svg x-show="activeCategory === 'office_expenses'" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                            <svg x-show="activeCategory === 'department_daily_expenses'" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <svg x-show="activeCategory === 'credit_card_payments'" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <svg x-show="activeCategory === 'utilities'" width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7zM7 21h10"/></svg>
                        </span>
                        <span x-text="(isEdit ? 'Edit ' : 'Create ') + activeCategoryLabel()"></span>
                    </h3>
                    <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close modal">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="exp-modal-body">
                    <div class="exp-form-grid">

                        {{-- Auto-generated Form ID --}}
                        <div class="exp-field">
                            <label class="exp-label">Form ID <span style="color:#64748b;font-weight:600;text-transform:none;">(Auto)</span></label>
                            <input type="text" readonly :value="data.voucher_no" class="exp-input">
                            <input type="hidden" name="voucher_no" :value="data.voucher_no">
                        </div>

                        {{-- Date (not top-required for Credit Card where Payment Date & Due Date are dedicated) --}}
                        <template x-if="activeCategory !== 'credit_card_payments' && activeCategory !== 'utilities'">
                            <div class="exp-field">
                                <label class="exp-label">Date <span class="req">*</span></label>
                                <input type="date" name="expense_date" x-model="data.expense_date" required class="exp-input">
                            </div>
                        </template>

                        {{-- HOME EXPENSES --}}
                        <template x-if="activeCategory === 'home_expenses'">
                            <div style="display:contents;">
                                <div class="exp-field">
                                    <label class="exp-label">Expense Type <span class="req">*</span></label>
                                    <input type="text" name="expense_type" x-model="data.meta.expense_type" required class="exp-input" placeholder="e.g. Groceries, Rent, Maintenance">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid To / Store</label>
                                    <input type="text" name="paid_to_store" x-model="data.meta.paid_to_store" class="exp-input" placeholder="Store or recipient name">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Select source</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Household Member</label>
                                    <input type="text" name="household_member" x-model="data.meta.household_member" class="exp-input" placeholder="e.g. Father, Mother, Self">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid Amount (PKR)</label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank if paid in full">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Status</label>
                                    <select name="status" x-model="data.status" class="exp-select">
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Due Date <span style="color:#64748b;font-weight:600;text-transform:none;">(If pending)</span></label>
                                    <input type="date" name="due_date" x-model="data.due_date" class="exp-input">
                                </div>
                            </div>
                        </template>

                        {{-- OFFICE EXPENSES --}}
                        <template x-if="activeCategory === 'office_expenses'">
                            <div style="display:contents;">
                                <div class="exp-field">
                                    <label class="exp-label">Expense Category <span class="req">*</span></label>
                                    <input type="text" name="expense_category" x-model="data.meta.expense_category" required class="exp-input" placeholder="e.g. Stationery, Repairs, Courier">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payee / Vendor <span class="req">*</span></label>
                                    <input type="text" name="payee_name" x-model="data.payee_name" required class="exp-input" placeholder="Vendor or supplier name">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Department / Office</label>
                                    <select name="department_id" x-model="data.department_id" class="exp-select" @change="syncOfficeDeptName()">
                                        <option value="">Select department</option>
                                        @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}@if($d->code) ({{ $d->code }})@endif</option>@endforeach
                                    </select>
                                    <input type="hidden" name="department" :value="data.meta.department || ''">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Bill / Invoice Number</label>
                                    <input type="text" name="bill_invoice_number" x-model="data.meta.bill_invoice_number" class="exp-input" placeholder="INV-0001">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Select source</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid Amount (PKR)</label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank if paid in full">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Status</label>
                                    <select name="status" x-model="data.status" class="exp-select">
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Reference</label>
                                    <input type="text" name="payment_reference" x-model="data.meta.payment_reference" class="exp-input" placeholder="Cheque / Txn ID">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Due Date <span style="color:#64748b;font-weight:600;text-transform:none;">(If pending)</span></label>
                                    <input type="date" name="due_date" x-model="data.due_date" class="exp-input">
                                </div>
                            </div>
                        </template>

                        {{-- DEPARTMENT DAILY EXPENSES --}}
                        <template x-if="activeCategory === 'department_daily_expenses'">
                            <div style="display:contents;">
                                <div class="exp-field">
                                    <label class="exp-label">Cost Centre <span class="req">*</span></label>
                                    <select name="cost_centre" x-model="data.cost_centre" @change="onCostCentreChange()" required class="exp-select">
                                        <option value="">Select cost centre</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc->code }}">{{ $cc->code }}@if($cc->name) &mdash; {{ $cc->name }}@endif</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Department <span class="req">*</span></label>
                                    <select name="department_id" x-model="data.department_id" @change="onDepartmentChange()" required class="exp-select">
                                        <option value="">Select department</option>
                                        @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}@if($d->code) ({{ $d->code }})@endif</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Select source</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid Amount (PKR)</label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank if paid in full">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Status</label>
                                    <select name="status" x-model="data.status" class="exp-select">
                                        <option value="paid">Paid</option>
                                        <option value="pending">Pending</option>
                                        <option value="cancelled">Cancelled</option>
                                    </select>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payee / Staff Name</label>
                                    <input type="text" name="payee_name" x-model="data.payee_name" class="exp-input" placeholder="Staff / vendor name">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Reference</label>
                                    <input type="text" name="payment_reference" x-model="data.meta.payment_reference" class="exp-input" placeholder="Slip / Ref #">
                                </div>
                            </div>
                        </template>

                        {{-- CREDIT CARD PAYMENTS --}}
                        <template x-if="activeCategory === 'credit_card_payments'">
                            <div style="display:contents;">
                                <div class="exp-field">
                                    <label class="exp-label">Card / Bank Name <span class="req">*</span></label>
                                    <input type="text" name="card_name" x-model="data.meta.card_name" required class="exp-input" placeholder="e.g. HBL Visa Platinum, Meezan">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Card Last 4 Digits <span class="req">*</span></label>
                                    <input type="text" name="card_last4" x-model="data.meta.card_last4" required maxlength="4" minlength="4" pattern="[0-9]{4}" class="exp-input" placeholder="1234">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Due Date <span class="req">*</span></label>
                                    <input type="date" name="due_date" x-model="data.due_date" required class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Date</label>
                                    <input type="date" name="payment_date" x-model="data.payment_date" class="exp-input" @change="data.expense_date = $event.target.value">
                                    <input type="hidden" name="expense_date" :value="data.payment_date || data.expense_date || data.due_date || ''">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Total Bill (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Minimum Due (PKR)</label>
                                    <input type="number" step="0.01" min="0" name="minimum_due" x-model="data.meta.minimum_due" class="exp-input" placeholder="Optional">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="Bank Transfer">Bank Transfer</option>
                                        @foreach($paymentSources as $ps)
                                            @if($ps !== 'Bank Transfer')<option value="{{ $ps }}">{{ $ps }}</option>@endif
                                        @endforeach
                                    </select>
                                </div>
                                <div class="exp-field span-2">
                                    <label class="exp-label">Payment Reference / Transaction ID</label>
                                    <input type="text" name="payment_reference" x-model="data.meta.payment_reference" class="exp-input" placeholder="Bank transfer reference">
                                </div>
                                <div class="exp-calc-banner">
                                    <span><strong>Remaining Balance:</strong> PKR <span x-text="remainingAmountFormatted()"></span></span>
                                    <span><strong>Auto Status:</strong> <span x-text="computedBalanceStatus()"></span></span>
                                </div>
                            </div>
                        </template>

                        {{-- UTILITIES --}}
                        <template x-if="activeCategory === 'utilities'">
                            <div style="display:contents;">
                                <div class="exp-field">
                                    <label class="exp-label">Utility Type <span class="req">*</span></label>
                                    <input type="text" name="utility_type" x-model="data.meta.utility_type" required class="exp-input" placeholder="SSGC, Water, Electricity..." list="exp-utility-types-list">
                                    <datalist id="exp-utility-types-list">
                                        <option value="SSGC"><option value="Water"><option value="Electricity"><option value="K-Electric"><option value="SNGPL"><option value="Internet"><option value="Telephone">
                                    </datalist>
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Consumer / Account Number</label>
                                    <input type="text" name="consumer_number" x-model="data.meta.consumer_number" class="exp-input" placeholder="Consumer #">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Billing Month</label>
                                    <input type="month" name="billing_month" x-model="data.meta.billing_month" class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Due Date <span class="req">*</span></label>
                                    <input type="date" name="due_date" x-model="data.due_date" required class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Bill Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Paid Amount (PKR) <span class="req">*</span></label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" required class="exp-input" placeholder="0.00">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Date</label>
                                    <input type="date" name="payment_date" x-model="data.payment_date" class="exp-input">
                                </div>
                                <div class="exp-field">
                                    <label class="exp-label">Payment Source</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Select source</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-field span-2">
                                    <label class="exp-label">Payment Reference</label>
                                    <input type="text" name="payment_reference" x-model="data.meta.payment_reference" class="exp-input" placeholder="PSID / Bank transaction ref">
                                </div>
                                <div class="exp-calc-banner">
                                    <span><strong>Remaining Balance:</strong> PKR <span x-text="remainingAmountFormatted()"></span></span>
                                    <span><strong>Auto Status:</strong> <span x-text="computedBalanceStatus()"></span></span>
                                </div>
                            </div>
                        </template>

                        {{-- Shared Description, Remarks & Voucher Attachment --}}
                        <div class="exp-field span-2">
                            <label class="exp-label">Description &amp; Details</label>
                            <textarea name="description" x-model="data.description" class="exp-textarea" rows="2" placeholder="Enter expense details, items covered, or billing notes..."></textarea>
                        </div>

                        <div class="exp-field span-2">
                            <label class="exp-label">Remarks <span style="color:#64748b;font-weight:600;text-transform:none;">(Optional)</span></label>
                            <input type="text" name="remarks" x-model="data.meta.remarks" class="exp-input" placeholder="Internal remarks or approval notes">
                        </div>

                        <div class="exp-field span-2">
                            <label class="exp-label">Voucher / Receipt Attachment <span style="color:#64748b;font-weight:600;text-transform:none;">(JPG, PNG, WEBP, PDF &bull; Max 5MB)</span></label>
                            <div class="exp-file-drop">
                                <input type="file" name="receipt_file" accept=".jpg,.jpeg,.png,.webp,.pdf" style="font-size:0.8rem;color:#334155;">
                                <template x-if="isEdit && attachmentInfo">
                                    <div style="display:flex;align-items:center;gap:10px;font-size:0.78rem;">
                                        <a :href="attachmentInfo.view_url" target="_blank" style="color:#1f62d6;font-weight:700;text-decoration:underline;" x-text="'Current: ' + attachmentInfo.file_name"></a>
                                        <label style="display:inline-flex;align-items:center;gap:4px;color:#be123c;font-weight:700;cursor:pointer;">
                                            <input type="checkbox" name="remove_attachment" value="1" x-model="removeAttachment"> Remove
                                        </label>
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="exp-modal-foot">
                    <button type="button" class="exp-btn-outline" @click="open = false">Cancel</button>
                    <button type="submit" class="exp-btn-primary" :disabled="submitting">
                        <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span x-text="isEdit ? 'Save Changes' : 'Save Expense'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function expenseModalController(categories, nextFormIds, deptMap, codeToDeptMap, defaultCategory, autoOpen) {
        return {
            open: false,
            isEdit: false,
            submitting: false,
            categories: categories || {},
            nextFormIds: nextFormIds || {},
            deptMap: deptMap || {},
            codeToDeptMap: codeToDeptMap || {},
            activeCategory: defaultCategory || 'home_expenses',
            formAction: '',
            attachmentInfo: null,
            removeAttachment: false,
            data: { meta: {}, status: 'paid', paid_amount: '', amount: '', description: '', payment_source: '', department_id: '', cost_centre: '', due_date: '', expense_date: '', payment_date: '', voucher_no: '', payee_name: '' },
            init() {
                if (autoOpen && this.activeCategory) {
                    this.openCreate(this.activeCategory);
                }
            },
            activeCategoryLabel() {
                return (this.categories[this.activeCategory]?.label) || 'Expense';
            },
            blank(cat) {
                const today = new Date().toISOString().substring(0, 10);
                return {
                    meta: {},
                    status: (cat === 'credit_card_payments' || cat === 'utilities') ? 'pending' : 'paid',
                    paid_amount: (cat === 'credit_card_payments' || cat === 'utilities') ? '0' : '',
                    amount: '',
                    description: '',
                    payment_source: cat === 'credit_card_payments' ? 'Bank Transfer' : '',
                    department_id: '',
                    cost_centre: '',
                    due_date: '',
                    expense_date: today,
                    payment_date: (cat === 'credit_card_payments' || cat === 'utilities') ? '' : today,
                    voucher_no: this.nextFormIds[cat] || '',
                    payee_name: ''
                };
            },
            openCreate(cat) {
                const targetCat = cat || this.activeCategory || 'home_expenses';
                this.activeCategory = targetCat;
                this.isEdit = false;
                this.attachmentInfo = null;
                this.removeAttachment = false;
                this.data = this.blank(targetCat);
                this.formAction = '{{ url('/expenses-module') }}/' + targetCat;
                this.open = true;

                // Refresh latest form ID cleanly
                fetch('{{ url('/expenses-module') }}/' + targetCat + '/form-id', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.json())
                    .then(res => { if (res && res.form_id && !this.isEdit) this.data.voucher_no = res.form_id; })
                    .catch(() => {});
            },
            openEdit(cat, id) {
                const targetCat = cat || this.activeCategory;
                this.activeCategory = targetCat;
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                fetch('{{ url('/expenses-module') }}/' + targetCat + '/' + id + '/edit', {
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf }
                })
                .then(r => r.json())
                .then(e => {
                    let meta = {};
                    try { meta = e.meta ? (typeof e.meta === 'string' ? JSON.parse(e.meta) : e.meta) : {}; } catch (err) { meta = {}; }
                    this.data = {
                        meta: meta || {},
                        status: e.status || 'paid',
                        paid_amount: e.paid_amount ?? '',
                        amount: e.amount ?? '',
                        description: e.description || '',
                        payment_source: e.payment_source || '',
                        department_id: e.department_id ? String(e.department_id) : '',
                        cost_centre: e.cost_centre || '',
                        due_date: e.due_date ? String(e.due_date).substring(0, 10) : '',
                        expense_date: e.expense_date ? String(e.expense_date).substring(0, 10) : '',
                        payment_date: meta?.payment_date ? String(meta.payment_date).substring(0, 10) : '',
                        voucher_no: e.voucher_no || '',
                        payee_name: e.payee_name || '',
                    };
                    this.attachmentInfo = e.attachment_info || null;
                    this.removeAttachment = false;
                    this.isEdit = true;
                    this.formAction = '{{ url('/expenses-module') }}/' + targetCat + '/' + id;
                    this.open = true;
                })
                .catch(() => {});
            },
            onCostCentreChange() {
                const deptId = this.codeToDeptMap[this.data.cost_centre];
                if (deptId) {
                    this.data.department_id = String(deptId);
                }
            },
            onDepartmentChange() {
                const info = this.deptMap[this.data.department_id];
                if (info && info.code) {
                    this.data.cost_centre = info.code;
                }
            },
            syncOfficeDeptName() {
                const info = this.deptMap[this.data.department_id];
                this.data.meta.department = info ? info.name : '';
            },
            remainingAmountValue() {
                const total = parseFloat(this.data.amount || 0);
                const paid = parseFloat(this.data.paid_amount || 0);
                return Math.max(0, (isNaN(total) ? 0 : total) - (isNaN(paid) ? 0 : paid));
            },
            remainingAmountFormatted() {
                return this.remainingAmountValue().toLocaleString('en-PK', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            },
            computedBalanceStatus() {
                const total = parseFloat(this.data.amount || 0);
                const paid = parseFloat(this.data.paid_amount || 0);
                if (total > 0 && paid >= total) return 'Paid';
                if (paid > 0) return 'Partially Paid (Pending)';
                return 'Pending';
            }
        };
    }
</script>
