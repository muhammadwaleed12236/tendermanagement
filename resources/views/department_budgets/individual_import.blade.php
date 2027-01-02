<x-app-layout>
    @php
        $isEdit = $isEdit ?? false;
        $editingDepartment = $editingDepartment ?? null;
        $editingHead = $editingHead ?? null;
        $backUrl = $backUrl ?? route('department-budgets.index');

        $deptJson = $departments->map(function ($d) {
            return [
                'id' => $d->id,
                'code' => $d->code,
                'name' => $d->name,
                'bill_to' => $d->cost_center_description ?: $d->name,
                'heads' => $d->budgetHeads->map(function ($h) use ($d) {
                    $qMap = [];
                    foreach ($h->quarters ?? collect() as $qr) {
                        $lbl = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel((int) $qr->quarter_number);
                        $qMap[$lbl] = [
                            'released_budget' => (float) $qr->released_budget,
                            'expenditure' => (float) $qr->expenditure,
                        ];
                    }
                    $billsByQ = [];
                    foreach (($h->relationLoaded('bills') ? $h->bills : collect())->where('status', '!=', 'cancelled') as $b) {
                        $qn = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter)
                            ?? ($b->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($b->invoice_date)) : null)
                            ?? 1;
                        $lbl = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qn);
                        $billsByQ[$lbl] = ($billsByQ[$lbl] ?? 0.0) + (float) ($b->net_amount ?? 0);
                    }
                    return [
                        'id' => $h->id,
                        'year' => $h->year,
                        'quarter' => $h->quarter ?: '1st Qtr',
                        'head_code' => strtoupper(trim((string) $h->head_code)),
                        'head_name' => $h->head_name,
                        'bill_to_name' => $h->bill_to_name ?: ($d->cost_center_description ?: $d->name),
                        'original_budget' => (float) $h->original_budget,
                        'expenditure' => (float) $h->expenditure,
                        'released_budget' => (float) $h->released_budget,
                        'released_balance' => (float) $h->released_balance,
                        'max_one_bill_limit' => $h->max_one_bill_limit !== null ? (float) $h->max_one_bill_limit : '',
                        'remarks' => (string) ($h->remarks ?? ''),
                        'quarters_map' => $qMap,
                        'bills_by_q' => $billsByQ,
                    ];
                })->values(),
            ];
        })->values();

        $initEditQuarter = old('quarter', $editingHead?->quarter ?: '2nd Qtr');
        $initEditQNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($initEditQuarter) ?? 1;
        $initEditQRow = $editingHead && $editingHead->relationLoaded('quarters')
            ? $editingHead->quarters->firstWhere('quarter_number', $initEditQNum)
            : null;
        $initEditExp = $initEditQRow ? (float) $initEditQRow->expenditure : (float) ($editingHead?->expenditure ?? 0);
        $initEditRel = $initEditQRow ? (float) $initEditQRow->released_budget : (float) ($editingHead?->released_budget ?? 0);

        $editQuartersMap = [];
        $editBillsByQ = [];
        if ($isEdit && $editingHead) {
            $editingHeadQuarters = $editingHead->relationLoaded('quarters') ? $editingHead->quarters : $editingHead->quarters()->get();
            foreach ($editingHeadQuarters as $qr) {
                $lbl = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel((int) $qr->quarter_number);
                $editQuartersMap[$lbl] = [
                    'released_budget' => (float) $qr->released_budget,
                    'expenditure' => (float) $qr->expenditure,
                ];
            }
            $editingHeadBills = $editingHead->relationLoaded('bills')
                ? $editingHead->bills
                : \App\Models\Bill::where('budget_head_id', $editingHead->id)->get(['quarter', 'invoice_date', 'net_amount', 'status']);
            foreach ($editingHeadBills->where('status', '!=', 'cancelled') as $b) {
                $qn = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter)
                    ?? ($b->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($b->invoice_date)) : null)
                    ?? 1;
                $lbl = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qn);
                $editBillsByQ[$lbl] = ($editBillsByQ[$lbl] ?? 0.0) + (float) ($b->net_amount ?? 0);
            }
            // If legacy head had no quarter rows yet, preserve its current quarter values safely under its quarter label
            if ($editingHeadQuarters->isEmpty() && ((float) $editingHead->released_budget > 0 || (float) $editingHead->expenditure > 0)) {
                $legQ = \App\Models\DepartmentBudgetHeadQuarter::canonicalQuarterLabel(
                    \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($editingHead->quarter) ?? 1
                );
                $editQuartersMap[$legQ] = [
                    'released_budget' => (float) $editingHead->released_budget,
                    'expenditure' => (float) $editingHead->expenditure,
                ];
            }
        }

        $editConfig = $isEdit ? [
            'isEdit' => true,
            'budgetHeadId' => old('budget_head_id', $editingHead?->id ?? ''),
            'financialYear' => old('financial_year', \App\Models\DepartmentBudgetHeadQuarter::stripFyPrefix($editingHead?->year ?: '2026-2027')),
            'quarter' => $initEditQuarter,
            'departmentId' => (string) ($editingDepartment?->id ?? ''),
            'headCode' => old('head_code', $editingHead?->head_code ?? ''),
            'headName' => old('head_name', $editingHead?->head_name ?? ''),
            'billToName' => old('bill_to_name', $editingHead?->bill_to_name ?: ($editingDepartment?->cost_center_description ?? '')),
            'originalBudget' => (float) old('original_budget', $editingHead?->original_budget ?? ($editingDepartment?->budget_allocated ?? 0)),
            'expenditure' => (float) old('expenditure', $initEditExp),
            'releaseBudget' => (float) old('release_budget', $initEditRel),
            'maxOneBillLimit' => old('max_one_bill_limit', $editingHead?->max_one_bill_limit !== null ? (float) $editingHead->max_one_bill_limit : ''),
            'remarks' => (string) old('remarks', $editingHead?->remarks ?? ''),
            'quartersMap' => $editQuartersMap,
            'billsByQ' => $editBillsByQ,
        ] : [
            'isEdit' => false,
            'budgetHeadId' => '',
            'financialYear' => old('financial_year', '2026-2027'),
            'quarter' => old('quarter', '2nd Qtr'),
            'departmentId' => (string) old('department_id', $selectedDepartmentId ?? ''),
            'headCode' => old('head_code', ''),
            'headName' => old('head_name', ''),
            'billToName' => old('bill_to_name', ''),
            'originalBudget' => (float) old('original_budget', 0),
            'expenditure' => (float) old('expenditure', 0),
            'releaseBudget' => (float) old('release_budget', 0),
            'remarks' => (string) old('remarks', ''),
            'quartersMap' => [],
            'billsByQ' => [],
        ];
    @endphp

    <style>
        .ii-shell {
            background-color: #ecf2f8;
            background: linear-gradient(180deg, #dcebfa 0%, #edf4fc 50%, #dcebfa 100%);
            min-height: calc(100vh - 64px);
            padding: 18px 18px 44px;
            color: #0B2863;
            overflow-x: clip;
        }
        .ii-shell,
        .ii-shell *:not(i):not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not(.fa-brands) {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
            box-sizing: border-box;
        }
        .ii-shell i[class*="fa-"] { box-sizing: border-box; line-height: 1; }
        .ii-container {
            max-width: 1180px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* 1. MASTER HEADER BANNER (Locked PDF Standard) */
        .ii-banner {
            width: 100%;
            min-height: 92px;
            padding: 16px 24px;
            border-radius: 14px;
            border: 2px solid #FFFFFF;
            background: linear-gradient(90deg, #0052B4 0%, #0066CC 52%, #0073E6 100%);
            box-shadow: 0 4px 12px rgba(0, 65, 130, 0.15);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .ii-banner-wave {
            position: absolute;
            right: 0;
            top: 0;
            bottom: 0;
            width: 520px;
            max-width: 65%;
            pointer-events: none;
            z-index: 1;
        }
        .ii-banner-secretariat {
            display: none;
            position: absolute;
            right: 22px;
            bottom: 0;
            z-index: 1;
            opacity: 0.20;
            pointer-events: none;
            line-height: 0;
        }
        @media (min-width: 768px) { .ii-banner-secretariat { display: block; } }
        .ii-banner-left {
            display: flex;
            align-items: center;
            position: relative;
            z-index: 3;
            min-width: 0;
            flex: 1 1 480px;
        }
        .ii-banner-icon {
            width: 48px;
            height: 48px;
            border-radius: 10px;
            background: #FF9800;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 22px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.18);
        }
        .ii-banner-divider {
            width: 2px;
            height: 44px;
            background: rgba(255, 255, 255, 0.65);
            margin: 0 16px;
            flex-shrink: 0;
        }
        .ii-title {
            margin: 0;
            font-size: 21px;
            font-weight: 700;
            color: #FFFFFF;
            line-height: 27px;
            letter-spacing: -0.01em;
        }
        .ii-subtitle {
            margin: 3px 0 0;
            font-size: 13px;
            font-weight: 400;
            color: #E3F2FD;
            line-height: 18px;
        }
        .ii-banner-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            position: relative;
            z-index: 3;
        }
        .ii-banner-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 38px;
            padding: 0 15px;
            border-radius: 10px;
            background: #FFFFFF;
            border: 1.5px solid #BFDBFE;
            color: #0052B4;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14);
            cursor: pointer;
            transition: background 0.14s ease, transform 0.12s ease;
        }
        .ii-banner-btn:hover { background: #EFF6FF; transform: translateY(-1px); }

        .ii-toolbar-card {
            background: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 12px;
            padding: 10px 16px;
            box-shadow: 0 3px 10px rgba(21, 101, 192, 0.08);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }
        .ii-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12.5px;
            font-weight: 700;
            color: #64748B;
        }
        .ii-back-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #0052B4;
            text-decoration: none;
            font-weight: 700;
        }
        .ii-back-link:hover { text-decoration: underline; }

        /* 2. LOCKED CURVED-TAB FORM CARD */
        .ii-card {
            background: #FFFFFF;
            border: 2px solid #1565C0;
            border-radius: 14px;
            box-shadow: 0 4px 14px rgba(21, 101, 192, 0.11);
            overflow: hidden;
        }
        .ii-section-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: stretch;
            justify-content: space-between;
            gap: 10px;
            background: #F5F8FE;
            border-bottom: 2px solid #1565C0;
            min-height: 48px;
            padding-right: 16px;
        }
        .ii-tab-group { display: flex; align-items: stretch; flex: 0 0 auto; }
        .ii-section-tab {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
            color: #FFFFFF;
            font-size: 14.5px;
            font-weight: 700;
            padding: 7px 14px;
            min-width: 300px;
            white-space: nowrap;
        }
        .ii-tab-ico {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #FFFFFF;
            color: #0866D9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 15px;
            box-shadow: 0 1px 4px rgba(0, 38, 100, 0.16);
        }
        .ii-curved-cap {
            width: 34px;
            height: auto;
            min-height: 48px;
            flex-shrink: 0;
            display: block;
            margin-left: -1px;
        }
        .ii-card-body {
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .ii-row-1 {
            display: grid;
            grid-template-columns: 1.5fr 1.15fr 1.7fr 2.8fr;
            gap: 16px;
        }
        .ii-row-2 {
            display: grid;
            grid-template-columns: 1fr 1.7fr;
            gap: 18px;
        }
        .ii-row-4 {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 860px) {
            .ii-row-1, .ii-row-2, .ii-row-4 { grid-template-columns: 1fr; }
        }
        .ii-label {
            display: block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.01em;
            color: #0B2863;
            margin-bottom: 6px;
        }
        .ii-label-muted { color: #5B6B82; }
        .ii-req { color: #E11D48; margin-left: 2px; }
        .ii-input, .ii-select {
            width: 100%;
            height: 40px;
            line-height: 40px;
            padding: 0 13px;
            background-color: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 600;
            color: #0F172A;
            box-shadow: 0 1px 2px rgba(21, 101, 192, 0.04);
            outline: none;
        }
        .ii-select {
            font-weight: 600;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3E%3Cpath stroke='%230B2863' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.85' d='M6 8l4 4 4-4'/%3E%3C/svg%3E") !important;
            background-position: right 0.65rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.15em 1.15em !important;
            padding-right: 2.2rem !important;
            cursor: pointer;
        }
        .ii-input:focus, .ii-select:focus, .ii-textarea:focus {
            border-color: #1565C0;
            box-shadow: 0 0 0 3px rgba(21, 101, 192, 0.14);
        }
        .ii-input-readonly {
            background-color: #EFF5FC !important;
            border-color: #B6D4F6 !important;
            color: #334155 !important;
            font-weight: 700;
            cursor: not-allowed;
        }
        .ii-textarea {
            width: 100%;
            padding: 11px 14px;
            background-color: #FFFFFF;
            border: 1.5px solid #B6D4F6;
            border-radius: 9px;
            font-size: 13.5px;
            font-weight: 500;
            color: #0F172A;
            box-shadow: 0 1px 2px rgba(21, 101, 192, 0.04);
            outline: none;
        }
        .ii-calc-panel {
            background-color: #DCFCE7;
            border: 1.5px solid #86EFAC;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 13.5px;
            font-weight: 600;
            color: #14532D;
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .ii-footer {
            background: #F5F8FE;
            border-top: 2px solid #B6D4F6;
            padding: 14px 24px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
        }
        .ii-btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            height: 40px;
            padding: 0 18px;
            background-color: #FFFFFF !important;
            border: 1.5px solid #9DC0EC !important;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #0B2863 !important;
            text-decoration: none;
            cursor: pointer;
        }
        .ii-btn-cancel:hover { background-color: #EFF6FF !important; }
        .ii-btn-submit {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            height: 40px;
            padding: 0 22px;
            background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%) !important;
            border: 1px solid #0052B4 !important;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 700;
            color: #FFFFFF !important;
            box-shadow: 0 4px 10px rgba(0, 82, 180, 0.25);
            cursor: pointer;
            transition: transform 0.12s ease, opacity 0.14s ease;
        }
        .ii-btn-submit:hover { transform: translateY(-1px); opacity: 0.95; }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <div class="ii-shell"
         x-data="individualBudgetForm({{ Js::from($deptJson) }}, {{ Js::from($editConfig) }})">
        <div class="ii-container">

            {{-- 1. MASTER HEADER BANNER (Locked PDF Standard) --}}
            <div class="ii-banner">
                <svg class="ii-banner-wave" viewBox="0 0 520 110" preserveAspectRatio="none" aria-hidden="true">
                    <path d="M0,110 C120,75 180,15 310,35 C415,52 465,12 520,0 L520,110 Z" fill="#003E92" fill-opacity="0.45"/>
                    <path d="M90,110 C200,82 260,30 385,48 C455,58 492,28 520,12 L520,110 Z" fill="#38BDF8" fill-opacity="0.24"/>
                </svg>

                <div class="ii-banner-secretariat" aria-hidden="true">
                    <svg width="210" height="86" viewBox="0 0 240 90" fill="none">
                        <path d="M120 12L120 6M120 12C100 12 86 24 84 42H156C154 24 140 12 120 12Z" stroke="#FFFFFF" stroke-width="2" fill="#FFFFFF" fill-opacity="0.2"/>
                        <rect x="82" y="42" width="76" height="6" fill="#FFFFFF" />
                        <rect x="88" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="102" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="118" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="134" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="144" y="51" width="5" height="21" fill="#FFFFFF" />
                        <rect x="84" y="72" width="72" height="14" fill="#FFFFFF" />
                        <path d="M114 86V78C114 74.8 116.7 72.5 120 72.5C123.3 72.5 126 74.8 126 78V86H114Z" fill="#0066CC" />
                        <rect x="38" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="36" y="51" width="48" height="3" fill="#FFFFFF" />
                        <rect x="156" y="54" width="46" height="32" fill="#FFFFFF" fill-opacity="0.92" />
                        <rect x="156" y="51" width="48" height="3" fill="#FFFFFF" />
                    </svg>
                </div>

                <div class="ii-banner-left">
                    <div class="ii-banner-icon" aria-hidden="true">
                        <x-master-icon type="individual_import" />
                    </div>
                    <div class="ii-banner-divider" aria-hidden="true"></div>
                    <div>
                        <h1 class="ii-title">{{ $isEdit ? 'Edit Individual Budget Allocation' : 'Budget Allocation Head Description & Mapping' }}</h1>
                        <p class="ii-subtitle">{{ $isEdit ? 'Update Account Code, Head Description, Original Budget, Expenditure, and Released Budget for the selected department allocation.' : 'Account Codes, Heads, Original Budget, and Released Balances.' }}</p>
                    </div>
                </div>

                <div class="ii-banner-actions">
                    <a href="{{ $backUrl }}" class="ii-banner-btn">
                        <i class="fa-solid fa-arrow-left"></i>
                        <span>Back to Department Budget Allocations</span>
                    </a>
                </div>
            </div>

            {{-- Breadcrumb Bar --}}
            <div class="ii-toolbar-card">
                <div class="ii-breadcrumb">
                    <i class="fa-solid fa-building-columns" style="color:#0052B4;"></i>
                    <a href="{{ $backUrl }}" class="ii-back-link">Department Budget Allocations</a>
                    <span>/</span>
                    <span style="color:#0B2863; letter-spacing: 0.04em;">{{ $isEdit ? 'Edit Individual Budget' : 'Individual Import' }}</span>
                </div>
                <span style="font-size:12px; font-weight:700; color:#64748B;">
                    <i class="fa-solid fa-circle-info" style="color:#0866D9; margin-right:4px;"></i>
                    {{ $isEdit ? 'Editing existing budget head record' : 'Release funds / map department budget head' }}
                </span>
            </div>

            {{-- 2. LOCKED CURVED-TAB FORM CARD --}}
            <div class="ii-card">
                <div class="ii-section-strip">
                    <div class="ii-tab-group">
                        <div class="ii-section-tab">
                            <span class="ii-tab-ico" aria-hidden="true">
                                <i class="fa-solid fa-sliders"></i>
                            </span>
                            <span>{{ $isEdit ? 'Edit Budget Allocation Details' : 'Budget Head & Fund Release Details' }}</span>
                        </div>
                        <svg class="ii-curved-cap" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true"><path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9"/></svg>
                    </div>
                </div>

                <form method="POST" action="{{ $isEdit ? route('department-budgets.update', $editingDepartment) : route('department-budgets.individual-import.store') }}">
                    @csrf
                    <input type="hidden" name="return_to" value="{{ $backUrl }}">
                    @if($isEdit)
                        @method('PUT')
                        <input type="hidden" name="budget_head_id" :value="budgetHeadId">
                        <input type="hidden" name="department_id" value="{{ $editingDepartment->id }}">
                    @else
                        <input type="hidden" name="submission_token" value="{{ old('submission_token', 'REL-' . strtoupper(Str::random(12))) }}">
                    @endif

                    <div class="ii-card-body">

                        @if(session('error'))
                            <div style="padding: 11px 16px; background: #FEF2F2; border: 1.5px solid #FCA5A5; color: #991B1B; border-radius: 10px; font-size: 13px; font-weight: 700;">
                                <i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ session('error') }}
                            </div>
                        @endif
                        @if($errors->any())
                            <div style="padding: 11px 16px; background: #FEF2F2; border: 1.5px solid #FCA5A5; color: #991B1B; border-radius: 10px; font-size: 12.5px; font-weight: 700;">
                                @foreach($errors->all() as $err)
                                    <div><i class="fa-solid fa-circle-exclamation" style="margin-right:6px;"></i>{{ $err }}</div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Row 1 -->
                        <div class="ii-row-1">
                            <div>
                                <label class="ii-label">Financial Year <span class="ii-req">*</span></label>
                                <input type="text"
                                       name="financial_year"
                                       x-model="financialYear"
                                       placeholder="2026-2027"
                                       required
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">Quarter <span class="ii-req">*</span></label>
                                <select name="quarter" x-model="quarter" @change="onQuarterChange()" required class="ii-select">
                                    <option value="1st Qtr">1st Qtr</option>
                                    <option value="2nd Qtr">2nd Qtr</option>
                                    <option value="3rd Qtr">3rd Qtr</option>
                                    <option value="4th Qtr">4th Qtr</option>
                                </select>
                            </div>

                            <div>
                                <label class="ii-label">Cost Center <span class="ii-req">*</span></label>
                                <select @if(!$isEdit) name="department_id" @endif
                                        x-model="departmentId"
                                        @change="onDepartmentChange()"
                                        {{ $isEdit ? 'disabled' : 'required' }}
                                        class="ii-select {{ $isEdit ? 'ii-input-readonly' : '' }}">
                                    <option value="">Select Cost Center...</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept->id }}">{{ $dept->code }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="ii-label ii-label-muted">Department Name</label>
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
                                <label class="ii-label">Account Head <span class="ii-req">*</span></label>
                                <input type="text"
                                       name="head_code"
                                       x-model="headCode"
                                       @input="lookupExistingHead()"
                                       placeholder="A03305"
                                       required
                                       style=""
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">Head Description <span class="ii-req">*</span></label>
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
                            <label class="ii-label">Department Name &nbsp;(Bill 'To' Section)</label>
                            <textarea name="bill_to_name"
                                      x-model="billToName"
                                      rows="3"
                                      placeholder="Water Supply & Charges (WTR-01)"
                                      class="ii-textarea"></textarea>
                        </div>

                        <!-- Row 4 -->
                        <div class="ii-row-4">
                            <div>
                                <label class="ii-label">Original Budget <span class="ii-req">*</span></label>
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
                                <label class="ii-label">Expenditure</label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       name="expenditure"
                                       x-model.number="expenditure"
                                       placeholder="0.00"
                                       class="ii-input">
                            </div>

                            <div>
                                <label class="ii-label">{{ $isEdit ? 'Released Budget' : 'Release Budget' }} <span class="ii-req">*</span></label>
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
                                <label class="ii-label" style="color: #15803D;">Release Budget Balance</label>
                                <input type="text"
                                       :value="formatMoney(newAvailableBalance)"
                                       readonly
                                       class="ii-input"
                                       style="background-color: #ECFDF5 !important; border: 1.5px solid #22C55E !important; color: #15803D !important; font-weight: 800; cursor: not-allowed;">
                            </div>
                        </div>

                        <!-- Row 4B: Maximum One Bill Limit (Optional Account Head Control) -->
                        <div class="rounded-xl border border-[#9DC0EC] bg-[#F8FBFF] p-3.5 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
                            <div class="md:col-span-5">
                                <label class="ii-label mb-1" for="ii_max_one_bill_limit">Maximum One Bill Limit (Rs.) <span class="ml-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-bold">One Bill Limit &ndash; Optional</span></label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       id="ii_max_one_bill_limit"
                                       name="max_one_bill_limit"
                                       x-model="maxOneBillLimit"
                                       placeholder="Leave blank for no bill limit"
                                       class="ii-input">
                            </div>
                            <div class="md:col-span-7 flex items-center gap-2.5 text-xs font-medium text-slate-600">
                                <span class="w-6 h-6 rounded-full bg-[#0866D9] text-white inline-flex items-center justify-center text-[11px] font-bold shrink-0">i</span>
                                <span>If left blank or zero, no bill limit restriction will apply for this Account Head. If configured, any bill exceeding this limit will trigger a warning without blocking save.</span>
                            </div>
                        </div>

                        <!-- Row 5 -->
                        <div>
                            <label class="ii-label">Remarks / Sanction Note</label>
                            <textarea name="remarks"
                                      x-model="remarks"
                                      rows="2"
                                      placeholder="Supplementary funds released for water supply bill"
                                      class="ii-textarea"></textarea>
                        </div>

                        <!-- Green Balance Calculation Panel -->
                        @if($isEdit)
                            <div class="ii-calc-panel">
                                <i class="fa-solid fa-circle-check" style="color:#15803D; font-size:16px;"></i>
                                <span>
                                    Original Budget: <strong x-text="'PKR ' + formatMoney(originalBudget)"></strong>
                                    &nbsp;|&nbsp; <span x-text="quarter"></span> Release: <strong x-text="'PKR ' + formatMoney(releaseBudget)"></strong>
                                    <template x-if="otherQuartersReleased > 0">
                                        <span>&nbsp;(+ Prior/Other Qtrs: <strong x-text="'PKR ' + formatMoney(otherQuartersReleased)"></strong>)</span>
                                    </template>
                                    &nbsp;&minus;&nbsp; Total Expenditure: <strong x-text="'PKR ' + formatMoney(otherQuartersExpenditure + Math.max(0, Number(expenditure) || 0))"></strong>
                                    = Total Released Balance: <strong x-text="'PKR ' + formatMoney(newAvailableBalance)"></strong>
                                </span>
                            </div>
                        @else
                            <div class="ii-calc-panel">
                                <i class="fa-solid fa-circle-check" style="color:#15803D; font-size:16px;"></i>
                                <span>
                                    Current Head Balance: <strong x-text="'PKR ' + formatMoney(currentHeadBalance)"></strong>
                                    + This Release: <strong x-text="'PKR ' + formatMoney(releaseBudget)"></strong>
                                    = New Available Balance: <strong x-text="'PKR ' + formatMoney(newAvailableBalance)"></strong>
                                </span>
                            </div>
                        @endif
                    </div>

                    <!-- Footer Strip -->
                    <div class="ii-footer">
                        <a href="{{ $backUrl }}" class="ii-btn-cancel">
                            <i class="fa-solid fa-xmark"></i>
                            <span>Cancel</span>
                        </a>
                        <button type="submit" class="ii-btn-submit">
                            <i class="fa-solid fa-square-plus"></i>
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
                financialYear: config.financialYear || '2026-2027',
                quarter: config.quarter || '2nd Qtr',
                departmentId: config.departmentId ? String(config.departmentId) : '',
                departmentDisplay: '',
                headCode: config.headCode || '',
                headName: config.headName || '',
                billToName: config.billToName || '',
                originalBudget: Number(config.originalBudget) || 0,
                expenditure: Number(config.expenditure) || 0,
                releaseBudget: Number(config.releaseBudget) || 0,
                maxOneBillLimit: config.maxOneBillLimit !== undefined ? config.maxOneBillLimit : '',
                remarks: config.remarks || '',
                quartersMap: config.quartersMap || {},
                billsByQ: config.billsByQ || {},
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

                get otherQuartersReleased() {
                    if (!this.isEdit) return 0;
                    return Object.entries(this.quartersMap || {}).reduce((sum, [qLbl, qObj]) => {
                        if (qLbl === this.quarter) return sum;
                        return sum + (Number(qObj?.released_budget) || 0);
                    }, 0);
                },

                get otherQuartersExpenditure() {
                    if (!this.isEdit) return 0;
                    let sum = 0;
                    ['1st Qtr', '2nd Qtr', '3rd Qtr', '4th Qtr'].forEach(qLbl => {
                        if (qLbl === this.quarter) return;
                        const qExp = Number(this.quartersMap?.[qLbl]?.expenditure || 0);
                        const bExp = Number(this.billsByQ?.[qLbl] || 0);
                        sum += Math.max(qExp, bExp);
                    });
                    return sum;
                },

                get newAvailableBalance() {
                    const exp = Math.max(0, Number(this.expenditure) || 0);
                    const rel = Math.max(0, Number(this.releaseBudget) || 0);
                    if (this.isEdit) {
                        const totalRel = this.otherQuartersReleased + rel;
                        const totalExp = this.otherQuartersExpenditure + exp;
                        return Math.max(0, totalRel - totalExp);
                    }
                    const base = Number(this.currentHeadBalance) || 0;
                    return Math.max(0, base + rel - exp);
                },

                onQuarterChange() {
                    if (!this.isEdit) return;
                    const qData = this.quartersMap ? (this.quartersMap[this.quarter] || null) : null;
                    const bExp = Number(this.billsByQ ? (this.billsByQ[this.quarter] || 0) : 0);
                    if (qData) {
                        this.releaseBudget = Number(qData.released_budget) || 0;
                        this.expenditure = Math.max(Number(qData.expenditure) || 0, bExp);
                    } else {
                        // Brand new quarter row on existing head: start release at 0 & only this quarter's bills (never duplicate Q1 exp)
                        this.releaseBudget = 0;
                        this.expenditure = bExp;
                    }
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
                    const cleanFy = String(this.financialYear || '').replace(/^\s*FY\s+/i, '').trim();
                    const match = (dept.heads || []).find(h => h.head_code === code && String(h.year || '').replace(/^\s*FY\s+/i, '').trim() === cleanFy);
                    if (match) {
                        this.currentHeadBalance = match.released_balance !== undefined
                            ? Math.max(0, Number(match.released_balance) || 0)
                            : Math.max(0, (Number(match.released_budget) || 0) - (Number(match.expenditure) || 0));
                        if (!this.headName) this.headName = match.head_name;
                        if (!this.originalBudget) this.originalBudget = Number(match.original_budget) || 0;
                        if (!this.maxOneBillLimit && match.max_one_bill_limit) this.maxOneBillLimit = match.max_one_bill_limit;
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
