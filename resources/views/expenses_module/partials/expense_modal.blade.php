@php
    $categories = $categories ?? \App\Http\Controllers\ExpenseModuleController::CATEGORIES;
    $defaultCategory = $category ?? '';
    $departments = $departments ?? collect();
    $costCentres = $costCentres ?? collect();
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
    $nextFormIds = $nextFormIds ?? ($defaultCategory ? [$defaultCategory => ($nextFormId ?? '')] : []);
    $dropdownConfig = $dropdownConfig ?? \App\Models\ExpenseModuleSetting::getDropdownConfig();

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

    {{-- Configurable Datalists (from Expense Module Settings) --}}
    <datalist id="expCardBanksList">
        @foreach($dropdownConfig['card_banks'] ?? [] as $opt)<option value="{{ $opt }}">@endforeach
    </datalist>
    <datalist id="expHomeTypesList">
        @foreach($dropdownConfig['home_expense_types'] ?? [] as $opt)<option value="{{ $opt }}">@endforeach
    </datalist>
    <datalist id="expHouseholdMembersList">
        @foreach($dropdownConfig['household_members'] ?? [] as $opt)<option value="{{ $opt }}">@endforeach
    </datalist>
    <datalist id="expOfficeCategoriesList">
        @foreach($dropdownConfig['office_categories'] ?? [] as $opt)<option value="{{ $opt }}">@endforeach
    </datalist>

    <div x-show="open"
         x-cloak
         x-transition.opacity
         class="exp-modal-overlay"
         @click.self="open = false">
        <div class="exp-modal" :class="'exp-theme-' + activeCategory" style="max-width: 560px;" x-transition>
            <form :action="formAction" method="POST" @submit="submitting = true">
                @csrf
                <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">
                <input type="hidden" name="voucher_no" :value="data.voucher_no">
                <input type="hidden" name="remind_before_days" value="1">

                {{-- Themed Header Matching 5 Form Reference PNGs --}}
                <div class="exp-modal-head">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <span class="exp-modal-title-icon" style="width:42px;height:42px;border-radius:10px;">
                            <svg x-show="activeCategory === 'home_expenses'" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M11.47 3.84a.75.75 0 011.06 0l8.69 8.69a.75.75 0 101.06-1.06l-8.689-8.69a2.25 2.25 0 00-3.182 0l-8.69 8.69a.75.75 0 001.061 1.06l8.69-8.69z"/><path d="M12 5.432l8.159 8.159c.03.03.06.058.091.086v6.198c0 1.035-.84 1.875-1.875 1.875H15a.75.75 0 01-.75-.75v-4.5a.75.75 0 00-.75-.75h-3a.75.75 0 00-.75.75V21a.75.75 0 01-.75.75H5.625a1.875 1.875 0 01-1.875-1.875v-6.198a2.29 2.29 0 00.091-.086L12 5.43z"/></svg>
                            <svg x-show="activeCategory === 'office_expenses'" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M7.5 5.25a3 3 0 013-3h3a3 3 0 013 3v.205c.933.085 1.857.197 2.774.334 1.454.218 2.476 1.483 2.476 2.917v3.033c0 1.211-.734 2.352-1.936 2.752A24.726 24.726 0 0112 15.75c-2.73 0-5.357-.442-7.814-1.259-1.202-.4-1.936-1.541-1.936-2.752V8.706c0-1.434 1.022-2.7 2.476-2.917A48.814 48.814 0 017.5 5.455V5.25zm7.5 0v.09a49.488 49.488 0 00-6 0v-.09a1.5 1.5 0 011.5-1.5h3a1.5 1.5 0 011.5 1.5z" clip-rule="evenodd"/><path d="M3 18.4v-2.796a4.3 4.3 0 00.713.31A26.226 26.226 0 0012 17.25c2.892 0 5.68-.468 8.287-1.335.252-.084.49-.189.713-.311V18.4c0 1.452-1.047 2.728-2.523 2.923-2.12.282-4.282.427-6.477.427a49.19 49.19 0 01-6.477-.427C4.047 21.128 3 19.852 3 18.4z"/></svg>
                            <svg x-show="activeCategory === 'department_daily_expenses'" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M11.584 2.376a.75.75 0 01.832 0l9 6a.75.75 0 11-.832 1.248L12 3.901 3.416 9.624a.75.75 0 01-.832-1.248l9-6z"/><path fill-rule="evenodd" d="M20.25 10.332v9.918H21a.75.75 0 010 1.5H3a.75.75 0 010-1.5h.75v-9.918a.75.75 0 01.634-.74A49.109 49.109 0 0112 9c2.59 0 5.134.202 7.616.592a.75.75 0 01.634.74zm-7.5 2.418a.75.75 0 00-1.5 0v6.75a.75.75 0 001.5 0v-6.75zm3-.75a.75.75 0 01.75.75v6.75a.75.75 0 01-1.5 0v-6.75a.75.75 0 01.75-.75zM9 12.75a.75.75 0 00-1.5 0v6.75a.75.75 0 001.5 0v-6.75z" clip-rule="evenodd"/></svg>
                            <svg x-show="activeCategory === 'credit_card_payments'" width="22" height="22" fill="currentColor" viewBox="0 0 24 24"><path d="M4.5 3.75a3 3 0 00-3 3v.75h21v-.75a3 3 0 00-3-3h-15z"/><path fill-rule="evenodd" d="M22.5 9.75h-21v7.5a3 3 0 003 3h15a3 3 0 003-3v-7.5zm-18 3.75a.75.75 0 01.75-.75h6a.75.75 0 010 1.5h-6a.75.75 0 01-.75-.75z" clip-rule="evenodd"/></svg>
                            <svg x-show="activeCategory === 'utilities'" width="24" height="24" fill="currentColor" viewBox="0 0 36 32"><path d="M4 11h7V8H8V6h8v2h-3v3h2.5c2 0 3.5 1.5 3.5 3.5V16h-3v-1.2c0-.4-.3-.8-.8-.8H4v-3z"/><path d="M12 18l-2.4 5.2h2.2l-.8 3.8 4-5.4h-2.3L14.2 18H12z"/><path d="M27.2 4.5c2.8 3.3 5.3 6.9 5.3 11.1 0 4.4-3.2 7.9-7.2 7.9s-7.2-3.5-7.2-7.9c0-2.6 1.2-5 3.1-7.2.4 1.6 1.3 2.8 2.5 3.2-.6-2.4.7-5 3.5-7.1z"/></svg>
                        </span>
                        <div style="border-left:1px solid rgba(255,255,255,0.3);padding-left:12px;">
                            <h3 class="exp-modal-title" style="margin:0;font-size:1.15rem;" x-text="modalHeadingTitle()"></h3>
                            <div style="font-size:0.78rem;font-weight:700;color:rgba(255,255,255,0.92);margin-top:2px;">
                                <span x-text="modalSubPrefix()"></span>
                                &bull; Status: <span style="color:#86efac;font-weight:800;">Open</span> &bull; Form Active
                            </div>
                        </div>
                    </div>
                    <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close modal">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="exp-modal-body" style="padding:20px 24px;">
                    <div class="exp-form-rows">

                        {{-- ================================================= --}}
                        {{-- 1. CREDIT CARD PAYMENTS (7 Exact Fields Only)     --}}
                        {{-- ================================================= --}}
                        <template x-if="activeCategory === 'credit_card_payments'">
                            <div style="display:contents;">
                                <div class="exp-form-row">
                                    <label class="exp-label">Card / Bank Name:</label>
                                    <input type="text" name="card_name" x-model="data.meta.card_name" required list="expCardBanksList" class="exp-input" placeholder="e.g. Meezan Bank / HBL">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Card Last 4 Digits:</label>
                                    <input type="text" name="card_last4" x-model="data.meta.card_last4" required maxlength="4" minlength="4" pattern="[0-9]{4}" inputmode="numeric" @input="data.meta.card_last4 = (data.meta.card_last4 || '').replace(/\D/g, '').slice(0, 4)" class="exp-input" placeholder="XXXX">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payment Date:</label>
                                    <input type="date" name="payment_date" x-model="data.payment_date" class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Due Date:</label>
                                    <input type="date" name="due_date" x-model="data.due_date" required class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Total Bill:</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="75,000">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Paid Amount:</label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" required class="exp-input" placeholder="50,000">
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 2. DEPARTMENT DAILY EXPENSES (7 Exact Fields)     --}}
                        {{-- ================================================= --}}
                        <template x-if="activeCategory === 'department_daily_expenses'">
                            <div style="display:contents;">
                                <div class="exp-form-row">
                                    <label class="exp-label">Form ID:</label>
                                    <input type="text" readonly :value="data.voucher_no" class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Date:</label>
                                    <input type="date" name="expense_date" x-model="data.expense_date" required class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Cost Centre:</label>
                                    <select name="cost_centre" x-model="data.cost_centre" required @change="onCostCentreChange()" class="exp-select">
                                        <option value="">Select Cost Centre</option>
                                        @foreach($costCentres as $cc)
                                            <option value="{{ $cc->code }}">{{ $cc->code }} &mdash; {{ $cc->cost_center_description ?: $cc->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Department:</label>
                                    <select name="department_id" x-model="data.department_id" required @change="onDepartmentChange()" class="exp-select">
                                        <option value="">Select Department</option>
                                        @foreach($departments as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payment Source:</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Cash / Online</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Amount (PKR):</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="3,500">
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 3. HOME EXPENSES (8 Exact Fields Only)            --}}
                        {{-- ================================================= --}}
                        <template x-if="activeCategory === 'home_expenses'">
                            <div style="display:contents;">
                                <div class="exp-form-row">
                                    <label class="exp-label">Form ID:</label>
                                    <input type="text" readonly :value="data.voucher_no" class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Date:</label>
                                    <input type="date" name="expense_date" x-model="data.expense_date" required class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Expense Type:</label>
                                    <input type="text" name="expense_type" x-model="data.meta.expense_type" required list="expHomeTypesList" class="exp-input" placeholder="e.g. Groceries">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Paid To / Store:</label>
                                    <input type="text" name="paid_to_store" x-model="data.meta.paid_to_store" class="exp-input" placeholder="e.g. Imtiaz Store">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payment Source:</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Cash / Bank</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Amount (PKR):</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="5,250">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Household Member:</label>
                                    <input type="text" name="household_member" x-model="data.meta.household_member" list="expHouseholdMembersList" class="exp-input" placeholder="e.g. Family">
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 4. UTILITIES (9 Exact Fields Only)                --}}
                        {{-- ================================================= --}}
                        <template x-if="activeCategory === 'utilities'">
                            <div style="display:contents;">
                                <div class="exp-form-row">
                                    <label class="exp-label">Utility Type:</label>
                                    <select name="utility_type" x-model="data.meta.utility_type" required class="exp-select">
                                        <option value="">Select Utility Provider</option>
                                        @foreach($dropdownConfig['utility_types'] ?? ['SSGC', 'K-Electric', 'Water', 'PTCL', 'Internet', 'Sewerage'] as $ut)
                                            <option value="{{ $ut }}">{{ $ut }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Consumer / Account No.:</label>
                                    <input type="text" name="consumer_number" x-model="data.meta.consumer_number" class="exp-input" placeholder="1234567890">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Billing Month:</label>
                                    <input type="text" name="billing_month" x-model="data.meta.billing_month" class="exp-input" placeholder="Nov-2026">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Due Date:</label>
                                    <input type="date" name="due_date" x-model="data.due_date" required class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Bill Amount:</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="8,500">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Paid Amount:</label>
                                    <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" required class="exp-input" placeholder="9,000">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payment Date:</label>
                                    <input type="date" name="payment_date" x-model="data.payment_date" class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payment Source:</label>
                                    <select name="payment_source" x-model="data.payment_source" class="exp-select">
                                        <option value="">Cash / Bank</option>
                                        @foreach($paymentSources as $ps)<option value="{{ $ps }}">{{ $ps }}</option>@endforeach
                                    </select>
                                </div>
                            </div>
                        </template>

                        {{-- ================================================= --}}
                        {{-- 5. OFFICE EXPENSES (8 Exact Fields Only)          --}}
                        {{-- ================================================= --}}
                        <template x-if="activeCategory === 'office_expenses'">
                            <div style="display:contents;">
                                <div class="exp-form-row">
                                    <label class="exp-label">Form ID:</label>
                                    <input type="text" readonly :value="data.voucher_no" class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Date:</label>
                                    <input type="date" name="expense_date" x-model="data.expense_date" required class="exp-input">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Expense Category:</label>
                                    <input type="text" name="expense_category" x-model="data.meta.expense_category" required list="expOfficeCategoriesList" class="exp-input" placeholder="Maintenance">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Payee / Vendor:</label>
                                    <input type="text" name="payee_name" x-model="data.payee_name" required class="exp-input" placeholder="ABC Services">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Amount (PKR):</label>
                                    <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="12,000">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Department / Off.:</label>
                                    <select name="department_id" x-model="data.department_id" @change="syncOfficeDeptName()" class="exp-select">
                                        <option value="">Main Office / Admin Office</option>
                                        @foreach($departments as $d)
                                            <option value="{{ $d->id }}">{{ $d->name }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="department" x-model="data.meta.department">
                                </div>
                                <div class="exp-form-row">
                                    <label class="exp-label">Bill / Invoice No.:</label>
                                    <input type="text" name="bill_invoice_number" x-model="data.meta.bill_invoice_number" class="exp-input" placeholder="BI-2026-114">
                                </div>
                            </div>
                        </template>

                        {{-- Stacked Description & Details Field Matching All 5 Reference Forms --}}
                        <div style="margin-top:4px;display:flex;flex-direction:column;gap:6px;">
                            <label class="exp-label" style="font-size:0.84rem;">Description &amp; Details:</label>
                            <textarea name="description" x-model="data.description" class="exp-textarea" rows="3" placeholder="Enter details..."></textarea>
                        </div>

                    </div>
                </div>

                {{-- Footer Buttons Matching Exact Labels & Slate Cancel Style --}}
                <div class="exp-modal-foot" style="justify-content:space-between;padding:14px 24px;">
                    <button type="button"
                            @click="open = false"
                            style="background:#cbd5e1;color:#0f172a;border:none;border-radius:8px;padding:9px 22px;font-size:0.85rem;font-weight:800;cursor:pointer;">
                        Cancel
                    </button>
                    <button type="submit" class="exp-btn-primary" :disabled="submitting" style="padding:9px 22px;font-size:0.85rem;border-radius:8px;">
                        <svg width="16" height="16" fill="currentColor" viewBox="0 0 20 20"><path d="M17 3a2 2 0 00-2-2H5a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V3zM7 4h5v3H7V4zm8 12H5v-5h10v5z"/></svg>
                        <span x-text="saveButtonLabel()"></span>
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
            data: { meta: {}, status: 'paid', paid_amount: '', amount: '', description: '', payment_source: '', department_id: '', cost_centre: '', due_date: '', expense_date: '', payment_date: '', voucher_no: '', payee_name: '' },
            init() {
                if (autoOpen && this.activeCategory) {
                    this.openCreate(this.activeCategory);
                }
            },
            modalHeadingTitle() {
                if (this.activeCategory === 'utilities') return 'Utilities';
                if (this.activeCategory === 'credit_card_payments') return 'Credit Card Payments';
                if (this.activeCategory === 'department_daily_expenses') return 'Department Daily Expenses';
                if (this.activeCategory === 'office_expenses') return 'Office Expenses';
                return 'Home Expenses';
            },
            modalSubPrefix() {
                if (this.activeCategory === 'credit_card_payments') return 'Record Payments ';
                if (this.activeCategory === 'utilities') return 'Record Utilities ';
                if (this.activeCategory === 'home_expenses') return 'Record Home Expenses ';
                if (this.activeCategory === 'office_expenses') return 'Record Office Expenses ';
                return '';
            },
            saveButtonLabel() {
                if (this.isEdit) {
                    return 'Update ' + this.modalHeadingTitle();
                }
                return matchSaveLabel(this.activeCategory);
                function matchSaveLabel(cat) {
                    if (cat === 'credit_card_payments') return 'Save Card Payment';
                    if (cat === 'department_daily_expenses') return 'Save Department Expense';
                    if (cat === 'home_expenses') return 'Save Home Expense';
                    if (cat === 'utilities') return 'Save Utility Bill';
                    if (cat === 'office_expenses') return 'Save Office Expense';
                    return 'Save Entry';
                }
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
                this.data = this.blank(targetCat);
                this.formAction = '{{ url('/expenses-module') }}/' + targetCat;
                this.open = true;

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
                        payee_name: e.payee_name || ''
                    };
                    this.isEdit = true;
                    this.formAction = '{{ url('/expenses-module') }}/' + targetCat + '/' + id;
                    this.open = true;
                })
                .catch(() => {});
            },
            onCostCentreChange() {
                const deptId = this.codeToDeptMap[this.data.cost_centre];
                if (deptId) this.data.department_id = String(deptId);
            },
            onDepartmentChange() {
                const info = this.deptMap[this.data.department_id];
                if (info && info.code) this.data.cost_centre = info.code;
            },
            syncOfficeDeptName() {
                const info = this.deptMap[this.data.department_id];
                this.data.meta.department = info ? info.name : '';
            }
        };
    }
</script>
