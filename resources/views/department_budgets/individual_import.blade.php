<x-app-layout>
    @php
        $isEdit = $isEdit ?? false;
        $editingDepartment = $editingDepartment ?? null;
        $editingHead = $editingHead ?? null;
        $deptHeads = $deptHeads ?? collect();

        $deptJson = $departments->map(function ($d) {
            return [
                'id' => $d->id,
                'code' => $d->code,
                'name' => $d->name,
                'bill_to' => $d->cost_center_description ?: $d->name,
                'heads' => $d->budgetHeads->map(fn ($h) => [
                    'id' => $h->id,
                    'year' => $h->year,
                    'quarter' => $h->quarter ?: '2nd Qtr',
                    'head_code' => strtoupper(trim((string) $h->head_code)),
                    'head_name' => $h->head_name,
                    'bill_to_name' => $h->bill_to_name ?: ($d->cost_center_description ?: $d->name),
                    'original_budget' => (float) $h->original_budget,
                    'expenditure' => (float) $h->expenditure,
                    'released_budget' => (float) $h->released_budget,
                    'remarks' => (string) ($h->remarks ?? ''),
                ])->values(),
            ];
        })->values();

        $editConfig = $isEdit ? [
            'isEdit' => true,
            'budgetHeadId' => old('budget_head_id', $editingHead?->id ?? ''),
            'financialYear' => old('financial_year', $editingHead?->year ?? 'FY 2026-27'),
            'quarter' => old('quarter', $editingHead?->quarter ?: '2nd Qtr'),
            'departmentId' => (string) ($editingDepartment?->id ?? ''),
            'headCode' => old('head_code', $editingHead?->head_code ?? ''),
            'headName' => old('head_name', $editingHead?->head_name ?? ''),
            'billToName' => old('bill_to_name', $editingHead?->bill_to_name ?: ($editingDepartment?->cost_center_description ?? '')),
            'originalBudget' => (float) old('original_budget', $editingHead?->original_budget ?? ($editingDepartment?->budget_allocated ?? 0)),
            'expenditure' => (float) old('expenditure', $editingHead?->expenditure ?? 0),
            'releaseBudget' => (float) old('release_budget', $editingHead?->released_budget ?? 0),
            'remarks' => (string) old('remarks', $editingHead?->remarks ?? ''),
        ] : [
            'isEdit' => false,
            'budgetHeadId' => '',
            'financialYear' => old('financial_year', 'FY 2026-27'),
            'quarter' => old('quarter', '2nd Qtr'),
            'departmentId' => (string) old('department_id', $selectedDepartmentId ?? ''),
            'headCode' => old('head_code', ''),
            'headName' => old('head_name', ''),
            'billToName' => old('bill_to_name', ''),
            'originalBudget' => (float) old('original_budget', 0),
            'expenditure' => (float) old('expenditure', 0),
            'releaseBudget' => (float) old('release_budget', 0),
            'remarks' => (string) old('remarks', ''),
        ];
    @endphp

    <style>
        .ii-shell {
            background-color: #ecf2f8;
            min-height: calc(100vh - 64px);
            padding: 24px 28px 44px;
            color: #0e2443;
        }
        .ii-container {
            max-width: 980px;
            margin: 0 auto;
        }
        .ii-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            margin-bottom: 12px;
        }
        .ii-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #0e2443;
            text-decoration: none;
            font-weight: 700;
        }
        .ii-back-link:hover { color: #1f62d6; }
        .ii-card {
            background: #ffffff;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            box-shadow: 0 8px 24px rgba(14, 36, 67, 0.07);
            overflow: hidden;
        }
        .ii-card-header {
            background: #f1f6fb;
            border-bottom: 1px solid #dde6f0;
            padding: 20px 28px;
        }
        .ii-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0e2443;
            letter-spacing: -0.02em;
            margin: 0;
            line-height: 1.2;
        }
        .ii-subtitle {
            font-size: 0.85rem;
            color: #5b6b82;
            margin: 4px 0 0;
        }
        .ii-card-body {
            padding: 24px 28px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .ii-row-1 {
            display: grid;
            grid-template-columns: 2fr 1.2fr 2fr 3.2fr;
            gap: 16px;
        }
        .ii-row-2 {
            display: grid;
            grid-template-columns: 1fr 1.6fr;
            gap: 20px;
        }
        .ii-row-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 820px) {
            .ii-row-1, .ii-row-2, .ii-row-4 { grid-template-columns: 1fr; }
        }
        .ii-label {
            display: block;
            font-size: 0.76rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            color: #0e2443;
            margin-bottom: 6px;
        }
        .ii-label-muted { color: #5b6b82; }
        .ii-req { color: #e11d48; margin-left: 2px; }
        .ii-input, .ii-select {
            width: 100%;
            height: 40px;
            line-height: 40px;
            padding: 0 13px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.88rem;
            color: #0f172a;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            outline: none;
        }
        .ii-select {
            font-weight: 500;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%2364748b' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.75' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 0.65rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
            padding-right: 2.2rem !important;
        }
        .ii-input:focus, .ii-select:focus, .ii-textarea:focus {
            border-color: #1f62d6;
            box-shadow: 0 0 0 3px rgba(31, 98, 214, 0.14);
        }
        .ii-input-readonly {
            background-color: #e9eff6 !important;
            border-color: #cfd9e6 !important;
            color: #475569 !important;
            font-weight: 600;
            cursor: not-allowed;
        }
        .ii-textarea {
            width: 100%;
            padding: 12px 14px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.88rem;
            color: #0f172a;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
            outline: none;
        }
        .ii-calc-panel {
            background-color: #dcfce7;
            border: 1px solid #86efac;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: 0.86rem;
            color: #14532d;
        }
        .ii-footer {
            background: #f1f6fb;
            border-top: 1px solid #dde6f0;
            padding: 16px 28px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }
        .ii-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 40px;
            padding: 0 20px;
            background-color: #ffffff !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #1e293b !important;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
            cursor: pointer;
        }
        .ii-btn-cancel:hover { background-color: #f8fafc !important; }
        .ii-btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 20px;
            background-color: #132c52 !important;
            border: 1px solid #0e2443 !important;
            border-radius: 8px;
            font-size: 0.86rem;
            font-weight: 700;
            color: #ffffff !important;
            box-shadow: 0 3px 8px rgba(14, 36, 67, 0.22);
            cursor: pointer;
        }
        .ii-btn-submit:hover { background-color: #0e2443 !important; }
    </style>

    <div class="ii-shell"
         x-data="individualBudgetForm({{ Js::from($deptJson) }}, {{ Js::from($editConfig) }})">
        <div class="ii-container">

            <!-- Back / Breadcrumb -->
            <div class="ii-breadcrumb">
                <a href="{{ route('department-budgets.index') }}" class="ii-back-link">
                    <span>&larr;</span>
                    <span>Department Budget Allocations</span>
                </a>
                <span>&bull;</span>
                <span style="text-transform: uppercase; letter-spacing: 0.05em;">{{ $isEdit ? 'EDIT INDIVIDUAL BUDGET' : 'INDIVIDUAL IMPORT' }}</span>
            </div>

            <!-- Main White Card -->
            <div class="ii-card">
                <div class="ii-card-header">
                    <h1 class="ii-title">{{ $isEdit ? 'Edit Individual Budget Allocation' : 'Budget Allocation Head Description & Mapping' }}</h1>
                    <p class="ii-subtitle">{{ $isEdit ? 'Update Account Code, Head Description, Original Budget, Expenditure, and Released Budget for the selected department allocation.' : 'Account Codes, Heads, Original Budget, and Released Balances.' }}</p>
                </div>

                <form method="POST" action="{{ $isEdit ? route('department-budgets.update', $editingDepartment) : route('department-budgets.individual-import.store') }}">
                    @csrf
                    @if($isEdit)
                        @method('PUT')
                        <input type="hidden" name="budget_head_id" :value="budgetHeadId">
                        <input type="hidden" name="department_id" value="{{ $editingDepartment->id }}">
                    @else
                        <input type="hidden" name="submission_token" value="{{ old('submission_token', 'REL-' . strtoupper(Str::random(12))) }}">
                    @endif

                    <div class="ii-card-body">

                        @if($isEdit && $deptHeads->count() > 1)
                            <div style="background: #f8fafd; border: 1px solid #d5e0ec; border-radius: 10px; padding: 12px 16px;">
                                <label class="ii-label" style="margin-bottom: 6px;">SELECT BUDGET HEAD RECORD TO EDIT ({{ $deptHeads->count() }} RECORDS)</label>
                                <select x-model="budgetHeadId" @change="onSelectEditingHead()" class="ii-select">
                                    @foreach($deptHeads as $hOption)
                                        <option value="{{ $hOption->id }}">
                                            {{ $hOption->head_code }} — {{ $hOption->head_name }} ({{ $hOption->year }}{{ $hOption->quarter ? ' / ' . $hOption->quarter : '' }}) — Orig: PKR {{ number_format($hOption->original_budget, 2) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        @if(session('error'))
                            <div style="padding: 12px 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 8px; font-size: 0.85rem; font-weight: 600;">
                                {{ session('error') }}
                            </div>
                        @endif
                        @if($errors->any())
                            <div style="padding: 12px 16px; background: #fff1f2; border: 1px solid #fecdd3; color: #9f1239; border-radius: 8px; font-size: 0.8rem; font-weight: 600;">
                                @foreach($errors->all() as $err)
                                    <div>&bull; {{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Row 1 -->
                        <div class="ii-row-1">
                            <div>
                                <label class="ii-label">FINANCIAL YEAR <span class="ii-req">*</span></label>
                                <input type="text"
                                       name="financial_year"
                                       x-model="financialYear"
                                       placeholder="FY 2026-27"
                                       required
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">QUARTER <span class="ii-req">*</span></label>
                                <select name="quarter" x-model="quarter" required class="ii-select">
                                    <option value="1st Qtr">1st Qtr</option>
                                    <option value="2nd Qtr">2nd Qtr</option>
                                    <option value="3rd Qtr">3rd Qtr</option>
                                    <option value="4th Qtr">4th Qtr</option>
                                </select>
                            </div>

                            <div>
                                <label class="ii-label">COST CENTER <span class="ii-req">*</span></label>
                                <select @if(!$isEdit) name="department_id" @endif
                                        x-model="departmentId"
                                        @change="onDepartmentChange()"
                                        {{ $isEdit ? 'disabled' : 'required' }}
                                        class="ii-select {{ $isEdit ? 'ii-input-readonly' : '' }}"
                                        style="background-color: #f8fafd;">
                                    <option value="">Select Cost Center...</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="ii-label ii-label-muted">DEPARTMENT NAME</label>
                                <input type="text"
                                       :value="departmentDisplay"
                                       readonly
                                       placeholder="Auto-populated from Cost Center"
                                       class="ii-input ii-input-readonly">
                            </div>
                        </div>

                        <!-- Row 2 -->
                        <div class="ii-row-2">
                            <div>
                                <label class="ii-label">ACCOUNT HEAD <span class="ii-req">*</span></label>
                                <input type="text"
                                       name="head_code"
                                       x-model="headCode"
                                       @input="lookupExistingHead()"
                                       placeholder="A03305"
                                       required
                                       style="text-transform: uppercase;"
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">HEAD DESCRIPTION <span class="ii-req">*</span></label>
                                <input type="text"
                                       name="head_name"
                                       x-model="headName"
                                       placeholder="Water Supply & Charges (WTR-01) - General Ledger"
                                       required
                                       class="ii-input">
                            </div>
                        </div>

                        <!-- Row 3 -->
                        <div>
                            <label class="ii-label">DEPARTMENT NAME &nbsp;(BILL 'TO' SECTION)</label>
                            <textarea name="bill_to_name"
                                      x-model="billToName"
                                      rows="3"
                                      placeholder="Water Supply & Charges (WTR-01)"
                                      class="ii-textarea"></textarea>
                        </div>

                        <!-- Row 4 -->
                        <div class="ii-row-4">
                            <div>
                                <label class="ii-label">ORIGINAL BUDGET <span class="ii-req">*</span></label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="original_budget"
                                       x-model.number="originalBudget"
                                       placeholder="100000.00"
                                       required
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">EXPENDITURE</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="expenditure"
                                       x-model.number="expenditure"
                                       placeholder="0.00"
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">{{ $isEdit ? 'RELEASED BUDGET' : 'RELEASE BUDGET' }} <span class="ii-req">*</span></label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="release_budget"
                                       x-model.number="releaseBudget"
                                       placeholder="20000.00"
                                       required
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">RELEASE BUDGET BALANCE</label>
                                <input type="text"
                                       :value="formatMoney(newAvailableBalance)"
                                       readonly
                                       class="ii-input ii-input-readonly">
                            </div>
                        </div>

                        <!-- Row 5 -->
                        <div>
                            <label class="ii-label">REMARKS / SANCTION NOTE</label>
                            <textarea name="remarks"
                                      x-model="remarks"
                                      rows="2"
                                      placeholder="Supplementary funds released for water supply bill"
                                      class="ii-textarea"></textarea>
                        </div>

                        <!-- Green Balance Calculation Panel -->
                        @if($isEdit)
                            <div class="ii-calc-panel">
                                Original Budget: <strong x-text="'PKR ' + formatMoney(originalBudget)"></strong>
                                &nbsp;|&nbsp; Released Budget: <strong x-text="'PKR ' + formatMoney(releaseBudget)"></strong>
                                &nbsp;&minus;&nbsp; Expenditure: <strong x-text="'PKR ' + formatMoney(expenditure)"></strong>
                                = Released Balance: <strong x-text="'PKR ' + formatMoney(newAvailableBalance)"></strong>
                            </div>
                        @else
                            <div class="ii-calc-panel">
                                Current Head Balance: <strong x-text="'PKR ' + formatMoney(currentHeadBalance)"></strong>
                                + This Release: <strong x-text="'PKR ' + formatMoney(releaseBudget)"></strong>
                                = New Available Balance: <strong x-text="'PKR ' + formatMoney(newAvailableBalance)"></strong>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Strip -->
                    <div class="ii-footer">
                        <a href="{{ route('department-budgets.index') }}" class="ii-btn-cancel">Cancel</a>
                        <button type="submit" class="ii-btn-submit">
                            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v8m-4-4h8"/></svg>
                            <span>{{ $isEdit ? 'Update Budget Allocation' : 'Confirm & Release Funds' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function individualBudgetForm(departmentsList, config) {
            return {
                departments: departmentsList,
                isEdit: Boolean(config.isEdit),
                budgetHeadId: config.budgetHeadId ? String(config.budgetHeadId) : '',
                financialYear: config.financialYear || 'FY 2026-27',
                quarter: config.quarter || '2nd Qtr',
                departmentId: config.departmentId ? String(config.departmentId) : '',
                departmentDisplay: '',
                headCode: config.headCode || '',
                headName: config.headName || '',
                billToName: config.billToName || '',
                originalBudget: Number(config.originalBudget) || 0,
                expenditure: Number(config.expenditure) || 0,
                releaseBudget: Number(config.releaseBudget) || 0,
                remarks: config.remarks || '',
                currentHeadBalance: 0,

                init() {
                    if (this.departmentId) {
                        const dept = this.selectedDept;
                        if (dept) {
                            this.departmentDisplay = `${dept.name} (${dept.code})`;
                            if (!this.billToName) {
                                this.billToName = dept.bill_to || dept.name;
                            }
                            if (!this.isEdit) {
                                this.lookupExistingHead();
                            }
                        }
                    }
                },

                get selectedDept() {
                    return this.departments.find(d => String(d.id) === String(this.departmentId)) || null;
                },

                get newAvailableBalance() {
                    const exp = Math.max(0, Number(this.expenditure) || 0);
                    const rel = Math.max(0, Number(this.releaseBudget) || 0);
                    if (this.isEdit) {
                        return Math.max(0, rel - exp);
                    }
                    const base = Number(this.currentHeadBalance) || 0;
                    return Math.max(0, base + rel - exp);
                },

                onSelectEditingHead() {
                    const dept = this.selectedDept;
                    if (!dept || !this.budgetHeadId) return;
                    const match = (dept.heads || []).find(h => String(h.id) === String(this.budgetHeadId));
                    if (!match) return;
                    this.financialYear = match.year || 'FY 2026-27';
                    this.quarter = match.quarter || '2nd Qtr';
                    this.headCode = match.head_code || '';
                    this.headName = match.head_name || '';
                    this.billToName = match.bill_to_name || dept.bill_to || dept.name;
                    this.originalBudget = Number(match.original_budget) || 0;
                    this.expenditure = Number(match.expenditure) || 0;
                    this.releaseBudget = Number(match.released_budget) || 0;
                    this.remarks = match.remarks || '';
                },

                onDepartmentChange() {
                    const dept = this.selectedDept;
                    if (!dept) {
                        this.departmentDisplay = '';
                        this.currentHeadBalance = 0;
                        return;
                    }
                    this.departmentDisplay = `${dept.name} (${dept.code})`;
                    if (!this.billToName) {
                        this.billToName = dept.bill_to || dept.name;
                    }
                    if (!this.isEdit) {
                        this.lookupExistingHead();
                    }
                },

                lookupExistingHead() {
                    if (this.isEdit) return;
                    const dept = this.selectedDept;
                    const code = (this.headCode || '').toUpperCase().trim();
                    if (!dept || !code) {
                        this.currentHeadBalance = 0;
                        return;
                    }
                    const match = (dept.heads || []).find(h => h.head_code === code && h.year === this.financialYear);
                    if (match) {
                        this.currentHeadBalance = Math.max(0, (Number(match.released_budget) || 0) - (Number(match.expenditure) || 0));
                        if (!this.headName) this.headName = match.head_name;
                        if (!this.originalBudget) this.originalBudget = Number(match.original_budget) || 0;
                    } else {
                        this.currentHeadBalance = 0;
                    }
                },

                formatMoney(val) {
                    const num = Number(val) || 0;
                    return num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                }
            };
        }
    </script>
</x-app-layout>
