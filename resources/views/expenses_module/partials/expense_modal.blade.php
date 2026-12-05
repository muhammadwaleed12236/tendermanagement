@php
    $category = $category ?? '';
    $meta = $meta ?? [];
    $departments = $departments ?? collect();
    $costCentres = $costCentres ?? collect();
    $paymentSources = $paymentSources ?? [];
    $nextFormId = $nextFormId ?? '';
    $modalId = 'expense-modal';
@endphp

<div x-show="open"
     x-transition.opacity
     @keydown.escape.window="open = false"
     class="exp-modal-overlay"
     style="display: none;"
     @click.self="open = false">
    <div class="exp-modal" x-transition>
        <form :action="formAction" method="POST" @submit="submitting = true">
            @csrf
            <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">

            <div class="exp-modal-head">
                <h3 class="exp-modal-title">
                    @include('expenses_module.partials.icon', ['name' => $meta['icon'] ?? 'office'])
                    <span x-text="isEdit ? 'Edit {{ $meta['label'] ?? 'Expense' }}' : 'Create {{ $meta['label'] ?? 'Expense' }}'"></span>
                </h3>
                <button type="button" class="exp-modal-close" @click="open = false" aria-label="Close">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="exp-modal-body">
                <div class="exp-form-grid">

                    @if(in_array($category, ['home_expenses', 'office_expenses', 'department_daily_expenses'], true))
                    {{-- Form ID auto-generated --}}
                    <div class="exp-field span-2">
                        <label class="exp-label">Form ID <span style="color:#64748b;font-weight:600;text-transform:none;">(Auto-generated)</span></label>
                        <input type="text" readonly :value="isEdit ? data.voucher_no : '{{ $nextFormId }}'" class="exp-input" placeholder="Auto-generated">
                        <input type="hidden" name="voucher_no" :value="isEdit ? data.voucher_no : '{{ $nextFormId }}'">
                    </div>
                    @endif

                    {{-- Date --}}
                    @if($category !== 'credit_card_payments')
                    <div class="exp-field">
                        <label class="exp-label">Date <span class="req">*</span></label>
                        <input type="date" name="expense_date" x-model="data.expense_date" required class="exp-input">
                    </div>
                    @endif

                    @if($category === 'home_expenses')
                        <div class="exp-field">
                            <label class="exp-label">Expense Type <span class="req">*</span></label>
                            <input type="text" name="expense_type" x-model="data.meta.expense_type" required class="exp-input" placeholder="e.g. Grocery, Rent, Utility">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Paid To / Store</label>
                            <input type="text" name="paid_to_store" x-model="data.meta.paid_to_store" class="exp-input" placeholder="Store or recipient">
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
                            <input type="text" name="household_member" x-model="data.meta.household_member" class="exp-input" placeholder="e.g. Father, Mother, Spouse">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Paid Amount (PKR)</label>
                            <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank = paid in full">
                        </div>
                    @endif

                    @if($category === 'office_expenses')
                        <div class="exp-field">
                            <label class="exp-label">Expense Category <span class="req">*</span></label>
                            <input type="text" name="expense_category" x-model="data.meta.expense_category" required class="exp-input" placeholder="e.g. Stationery, Internet, Repairs">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Payee / Vendor <span class="req">*</span></label>
                            <input type="text" name="payee_name" x-model="data.payee_name" required class="exp-input" placeholder="Vendor or recipient">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Amount (PKR) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Department / Office</label>
                            <select name="department_id" x-model="data.department_id" class="exp-select">
                                <option value="">Select department</option>
                                @foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}@if($d->code) ({{ $d->code }})@endif</option>@endforeach
                            </select>
                            <input type="hidden" name="department" :value="data.meta.department ?? ''">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Bill / Invoice Number</label>
                            <input type="text" name="bill_invoice_number" x-model="data.meta.bill_invoice_number" class="exp-input" placeholder="Optional">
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
                            <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank = paid in full">
                        </div>
                    @endif

                    @if($category === 'department_daily_expenses')
                        <div class="exp-field">
                            <label class="exp-label">Cost Centre <span class="req">*</span></label>
                            <select name="cost_centre" x-model="data.cost_centre" required class="exp-select">
                                <option value="">Select cost centre</option>
                                @foreach($costCentres as $cc)
                                    <option value="{{ $cc->code }}">{{ $cc->code }}@if($cc->name) &mdash; {{ $cc->name }}@endif</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Department <span class="req">*</span></label>
                            <select name="department_id" x-model="data.department_id" required class="exp-select">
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
                            <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" class="exp-input" placeholder="Leave blank = paid in full">
                        </div>
                    @endif

                    @if($category === 'credit_card_payments')
                        <div class="exp-field">
                            <label class="exp-label">Card / Bank Name <span class="req">*</span></label>
                            <input type="text" name="card_name" x-model="data.meta.card_name" required class="exp-input" placeholder="e.g. HBL Visa, Meezan Bank">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Card Last 4 Digits <span class="req">*</span></label>
                            <input type="text" name="card_last4" x-model="data.meta.card_last4" required maxlength="4" minlength="4" pattern="[0-9]{4}" class="exp-input" placeholder="1234">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Payment Date <span class="req">*</span></label>
                            <input type="date" name="payment_date" x-model="data.payment_date" required class="exp-input" @change="data.expense_date = $event.target.value">
                            <input type="hidden" name="expense_date" :value="data.payment_date || data.expense_date || ''">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Due Date <span class="req">*</span></label>
                            <input type="date" name="due_date" x-model="data.due_date" required class="exp-input">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Total Bill (PKR) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="0.01" name="amount" x-model="data.amount" required class="exp-input" placeholder="0.00">
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Paid Amount (PKR) <span class="req">*</span></label>
                            <input type="number" step="0.01" min="0" name="paid_amount" x-model="data.paid_amount" required class="exp-input" placeholder="0.00">
                        </div>
                    @endif

                    @if($category === 'utilities')
                        <div class="exp-field">
                            <label class="exp-label">Utility Type <span class="req">*</span></label>
                            <input type="text" name="utility_type" x-model="data.meta.utility_type" required class="exp-input" placeholder="SSGC, Water, Electricity, Gas..." list="utility-types">
                            <datalist id="utility-types">
                                <option value="SSGC"><option value="Water"><option value="Electricity"><option value="Gas"><option value="Internet"><option value="Telephone">
                            </datalist>
                        </div>
                        <div class="exp-field">
                            <label class="exp-label">Consumer / Account Number</label>
                            <input type="text" name="consumer_number" x-model="data.meta.consumer_number" class="exp-input" placeholder="Account number">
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
                    @endif

                    {{-- Payment status for simple categories --}}
                    @if(in_array($category, ['home_expenses', 'office_expenses', 'department_daily_expenses'], true))
                    <div class="exp-field">
                        <label class="exp-label">Payment Status</label>
                        <select name="status" x-model="data.status" class="exp-select">
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    @endif

                    <div class="exp-field span-2">
                        <label class="exp-label">Description &amp; Details</label>
                        <textarea name="description" x-model="data.description" class="exp-textarea" rows="3" placeholder="Additional notes..."></textarea>
                    </div>
                </div>
            </div>

            <div class="exp-modal-foot">
                <button type="button" class="exp-btn-outline" @click="open = false">Cancel</button>
                <button type="submit" class="exp-btn-primary" :disabled="submitting">
                    <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    <span x-text="isEdit ? 'Save Changes' : 'Save'"></span>
                </button>
            </div>
        </form>
    </div>
</div>
