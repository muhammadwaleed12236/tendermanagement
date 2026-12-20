@php
    $categories = $categories ?? \App\Http\Controllers\ExpenseModuleController::CATEGORIES;
    $defaultCategory = $category ?? '';
    $departments = $departments ?? collect();
    $costCentres = $costCentres ?? collect();
    $paymentSources = $paymentSources ?? \App\Http\Controllers\ExpenseModuleController::PAYMENT_SOURCES;
    $nextFormIds = $nextFormIds ?? ($defaultCategory ? [$defaultCategory => ($nextFormId ?? '')] : []);
    $dropdownConfig = $dropdownConfig ?? [];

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
            <form :action="formAction" method="POST" enctype="multipart/form-data" @submit="submitting = true">
                @csrf
                <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">
                <input type="hidden" name="voucher_no" :value="data.voucher_no">
                <input type="hidden" name="remind_before_days" value="1">

                {{-- Themed Header Matching 5 Form Reference PNGs --}}
                <div class="exp-modal-head">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <span class="exp-modal-title-icon" style="width:42px;height:42px;border-radius:10px;font-size:19px;">
                            <i x-show="activeCategory === 'home_expenses'" class="fa-solid fa-house"></i>
                            <i x-show="activeCategory === 'office_expenses'" class="fa-solid fa-briefcase"></i>
                            <i x-show="activeCategory === 'department_daily_expenses'" class="fa-solid fa-building-columns"></i>
                            <i x-show="activeCategory === 'credit_card_payments'" class="fa-solid fa-credit-card"></i>
                            <i x-show="activeCategory === 'utilities'" class="fa-solid fa-faucet-drip"></i>
                        </span>
                        <div style="border-left:1.5px solid rgba(255,255,255,0.45);padding-left:12px;">
                            <h3 class="exp-modal-title" style="margin:0;font-size:18px;font-weight:700;" x-text="modalHeadingTitle()"></h3>
                            <div style="font-size:12px;font-weight:600;color:rgba(255,255,255,0.92);margin-top:2px;">
                                <span x-text="modalSubPrefix()"></span>
                                &bull; Status: <span style="color:#86EFAC;font-weight:800;">Open</span> &bull; Form Active
                            </div>
                        </div>
                    </div>
                    <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close modal">
                        <i class="fa-solid fa-xmark" style="font-size:16px;"></i>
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
                                <template x-if="Number(data.paid_amount) > Number(data.amount) && Number(data.amount) > 0">
                                    <div style="padding:8px 12px;border-radius:8px;background:#FEF2F2;border:1px solid #FCA5A5;color:#B91C1C;font-size:12px;font-weight:700;">
                                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i>
                                        Overpayment Flagged: Remaining balance will show PKR <span x-text="(Number(data.amount) - Number(data.paid_amount)).toFixed(2)"></span>.
                                    </div>
                                </template>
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
                                    <label class="exp-label">Transaction Type:</label>
                                    <select name="entry_type" x-model="data.meta.entry_type" required class="exp-select">
                                        <option value="debit">Debit</option>
                                        <option value="credit">Credit</option>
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
                                <template x-if="Number(data.paid_amount) > Number(data.amount) && Number(data.amount) > 0">
                                    <div style="padding:8px 12px;border-radius:8px;background:#FEF2F2;border:1px solid #FCA5A5;color:#B91C1C;font-size:12px;font-weight:700;">
                                        <i class="fa-solid fa-triangle-exclamation" style="margin-right:5px;"></i>
                                        Overpayment Flagged: Remaining balance will show PKR <span x-text="(Number(data.amount) - Number(data.paid_amount)).toFixed(2)"></span>.
                                    </div>
                                </template>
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

                        {{-- Voucher / Receipt Upload Field (Available across ALL 5 modules) --}}
                        <div class="exp-form-row" style="margin-top:2px;">
                            <label class="exp-label">Upload Voucher:</label>
                            <div style="display:flex;flex-direction:column;gap:4px;">
                                <input type="file"
                                       name="receipt_file"
                                       accept=".pdf,.jpg,.jpeg,.png,.webp"
                                       class="exp-input"
                                       style="padding:5px 10px;height:auto;line-height:1.4;">
                                <template x-if="isEdit && data.attachment_info && data.attachment_info.exists">
                                    <div style="font-size:11px;color:#047857;font-weight:700;">
                                        <i class="fa-solid fa-paperclip" style="margin-right:4px;"></i>
                                        Attached: <span x-text="data.attachment_info.file_name"></span> (upload new file to replace)
                                    </div>
                                </template>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Footer Buttons Matching Exact Labels & Slate Cancel Style --}}
                <div class="exp-modal-foot" style="justify-content:space-between;padding:14px 24px;">
                    <button type="button"
                            @click="open = false"
                            style="background:#CBD5E1;color:#0F172A;border:none;border-radius:8px;padding:9px 22px;font-size:13px;font-weight:800;cursor:pointer;">
                        Cancel
                    </button>
                    <button type="submit" class="exp-btn-primary" :disabled="submitting" style="padding:9px 22px;font-size:13px;border-radius:8px;">
                        <i class="fa-solid fa-floppy-disk"></i>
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
                    meta: cat === 'department_daily_expenses' ? { entry_type: 'debit' } : {},
                    attachment_info: null,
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
                        attachment_info: e.attachment_info || null,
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
                    if (this.activeCategory === 'department_daily_expenses' && !this.data.meta.entry_type) {
                        this.data.meta.entry_type = 'debit';
                    }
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
