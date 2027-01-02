@php
    $departmentsMap = $departments->mapWithKeys(fn($d) => [
        (string) $d->id => [
            'name' => $d->name,
            'cost_center' => strtoupper(trim((string) ($d->code ?: $d->cost_center_description ?: ''))),
            'commission_rate' => $d->commission_rate !== null ? (float) $d->commission_rate : null,
        ]
    ])->toArray();

    $costCenterOptions = $departments
        ->map(fn($d) => strtoupper(trim((string) ($d->code ?: $d->cost_center_description ?: ''))))
        ->merge(collect($agprDeptGroups ?? [])->pluck('cost_center'))
        ->filter()
        ->unique()
        ->values();

    $costCenterToDeptId = [];
    foreach ($departments as $d) {
        $ccCode = strtoupper(trim((string) ($d->code ?: '')));
        $ccNorm = preg_replace('/[^A-Z0-9]/', '', $ccCode);
        if ($ccCode !== '' && !isset($costCenterToDeptId[$ccCode])) {
            $costCenterToDeptId[$ccCode] = (string) $d->id;
        }
        if ($ccNorm !== '' && !isset($costCenterToDeptId[$ccNorm])) {
            $costCenterToDeptId[$ccNorm] = (string) $d->id;
        }
        $ccDesc = trim((string) ($d->cost_center_description ?: ''));
        if ($ccDesc !== '' && !isset($costCenterToDeptId[strtoupper($ccDesc)])) {
            $costCenterToDeptId[strtoupper($ccDesc)] = (string) $d->id;
        }
    }

    $defaultComp = $companies->first()?->company_name ?? 'Al-Madina Enterprises';
    $activeBatchNo = $isEdit ? ($batch->batch_no ?? '') : ($nextBatchNo ?? '');
    $initDeptIdVal = old('department_id', $batch->department_id ?? ($initialDeptId ?? ''));
    $initCcVal = old('cost_center', $batch->cost_center ?? ($initialCostCenter ?? ''));
    $initDeptNameVal = old('department_name', $batch->department_name ?? ($initialDeptName ?? ''));
@endphp

<style>
    .chq-top2-compact {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
        align-items: stretch;
    }
    .chq-basic-fields-row {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 8px;
        align-items: end;
    }
    .chq-basic-fields-row .chq-label {
        white-space: nowrap !important;
    }
    .chq-basic-fields-row .chq-input {
        padding: 0 8px;
        font-size: 12px;
    }
    .chq-excel-actions-row {
        display: flex;
        flex-direction: column;
        gap: 7px;
    }
    .chq-excel-export-grid-4 {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 6px;
    }
    .chq-excel-theme-btn {
        min-height: 34px;
        padding: 6px 10px;
        font-size: 11.5px;
        justify-content: center;
        white-space: nowrap;
        border-radius: 8px;
        color: #ffffff !important;
        box-shadow: 0 2px 7px rgba(15, 23, 42, 0.16);
    }
    .chq-edit-bottom-split {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }
    .chq-proc-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 10px;
    }
    @media (min-width: 768px) {
        .chq-basic-fields-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1120px) {
        .chq-top2-compact { grid-template-columns: minmax(0, 1.84fr) minmax(0, 0.92fr); }
        .chq-basic-fields-row { grid-template-columns: minmax(122px, 1.02fr) minmax(94px, 0.80fr) minmax(190px, 1.68fr) minmax(118px, 0.94fr) minmax(90px, 0.76fr); }
        .chq-edit-bottom-split { grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); }
        .chq-proc-grid { grid-template-columns: repeat(5, minmax(0, 1fr)); }
    }
    .chq-sheet-subcard {
        border: 1.5px solid #93C5FD;
        border-radius: 12px;
        background: #FFFFFF;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(21, 101, 192, 0.07);
    }
    .chq-sheet-subbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 14px;
        border-bottom: 1.5px solid #CBD5E1;
    }
    .chq-proc-step {
        border-radius: 10px;
        padding: 12px;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        border: 1.5px solid #cbd5e1;
    }
    .chq-proc-badge {
        width: 24px;
        height: 24px;
        border-radius: 9999px;
        color: #ffffff;
        font-size: 12px;
        font-weight: 900;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .chq-agpr-dept-pill {
        padding: 6px 12px;
        border-radius: 9px;
        border: 1.5px solid #93C5FD;
        background: #FFFFFF;
        color: #0B2863;
        font-size: 11.5px;
        font-weight: 800;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        transition: all 0.14s ease;
    }
    .chq-agpr-dept-pill:hover { background: #EFF6FF; transform: translateY(-1px); }
    .chq-agpr-dept-pill.is-selected {
        background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%) !important;
        color: #FFFFFF !important;
        border-color: #0052B4 !important;
        box-shadow: 0 3px 10px rgba(8, 102, 217, 0.25);
    }
    .chq-agpr-dept-pill.is-selected .chq-pill-txt {
        color: #FFFFFF !important;
    }
    .chq-agpr-dept-pill.is-selected .chq-pill-cc {
        background: rgba(255, 255, 255, 0.20) !important;
        color: #FFFFFF !important;
    }
    .chq-recon-tbl th,
    .chq-recon-tbl td {
        padding: 6px 6px !important;
        font-size: 11px !important;
    }
    .chq-row-pending-hl td {
        background: #FFE4E6 !important;
        border-top: 1.5px solid #F87171 !important;
        border-bottom: 1.5px solid #F87171 !important;
    }
    .chq-row-pending-hl td:first-child {
        box-shadow: inset 4px 0 0 #DC2626;
    }
    .chq-row-matched-soft td {
        background: #F0FDF4 !important;
    }
    .chq-row-unmatched-s1 td {
        background: #FFF1F2 !important;
        border-top: 1.5px solid #FDA4AF !important;
        border-bottom: 1.5px solid #FDA4AF !important;
    }
    .chq-row-unmatched-s1 td:first-child {
        box-shadow: inset 4px 0 0 #DC2626;
    }
    .chq-match-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 7px;
        border: 1px solid #15803D;
        background: linear-gradient(180deg, #22C55E 0%, #16A34A 100%);
        color: #FFFFFF;
        font-size: 11px;
        font-weight: 800;
        cursor: pointer;
        box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);
        white-space: nowrap;
        transition: transform 0.12s ease, filter 0.14s ease;
    }
    .chq-match-btn:hover {
        filter: brightness(1.06);
        transform: translateY(-1px);
    }
    .chq-match-btn:disabled {
        opacity: 0.6;
        cursor: wait;
    }
</style>

@php
    $initCashEntries = old('cash_advance_entries_json')
        ? (json_decode((string) old('cash_advance_entries_json'), true) ?: [])
        : (isset($batch) ? $batch->cashAdvanceList() : []);
    if (empty($initCashEntries)) {
        $initCashEntries = [['amount' => 0, 'date' => '']];
    }
@endphp
<div x-data="chequeBatchEditor({
        isEdit: {{ $isEdit ? 'true' : 'false' }},
        batchId: {{ $isEdit && isset($batch) ? $batch->id : 'null' }},
        settleAdvance: {{ old('settle_advance', $isEdit ? ($batch->settle_advance ? 'true' : 'false') : 'true') }},
        departmentId: '{{ $initDeptIdVal }}',
        costCenter: @js($initCcVal),
        departmentName: @js($initDeptNameVal),
        entryDate: '{{ old('entry_date', isset($batch) && $batch->entry_date ? $batch->entry_date->format('Y-m-d') : date('Y-m-d')) }}',
        remarks: @js(old('remarks', $batch->remarks ?? '')),
        onlineFeePerCheque: {{ (float) old('online_fee_per_cheque', $batch->online_fee_per_cheque ?? 100) }},
        previousOsAmount: {{ (float) old('previous_os_amount', $batch->previous_os_amount ?? 0) }},
        previousOsDate: '{{ old('previous_os_date', isset($batch) && $batch->previous_os_date ? $batch->previous_os_date->format('Y-m-d') : '') }}',
        cashAdvanceAmount: {{ (float) old('cash_advance_amount', isset($batch) ? $batch->cashAdvanceTotal() : 0) }},
        cashAdvanceDate: '{{ old('cash_advance_date', isset($batch) && $batch->cash_advance_date ? $batch->cash_advance_date->format('Y-m-d') : '') }}',
        cashAdvanceEntries: @js($initCashEntries),
        paidAmount: {{ (float) old('paid_amount', $batch->paid_amount ?? 0) }},
        paidAmountDate: '{{ old('paid_amount_date', isset($batch) && $batch->paid_amount_date ? $batch->paid_amount_date->format('Y-m-d') : '') }}',
        sheet1: @js($sheet1Items ?? []),
        sheet2: @js($sheet2Items ?? []),
        advanceData: @js($advanceData),
        initialReconcile: @js($initialReconcile ?? []),
        departmentsMap: @js($departmentsMap),
        costCenterToDeptId: @js($costCenterToDeptId),
        defaultCompany: @js($defaultComp)
    })" style="display:flex;flex-direction:column;gap:14px;">

    <!-- Feedback Banners -->
    <template x-if="importNotice">
        <div style="padding:10px 14px;border-radius:9px;background:#ecfdf5;border:1px solid #6ee7b7;color:#065f46;font-size:12.5px;font-weight:700;display:flex;align-items:center;justify-content:space-between;">
            <span x-text="importNotice"></span>
            <button type="button" @click="importNotice=''" style="background:none;border:none;color:#065f46;font-size:16px;font-weight:900;cursor:pointer;">&times;</button>
        </div>
    </template>
    <template x-if="importError">
        <div style="padding:10px 14px;border-radius:9px;background:#fff1f2;border:1px solid #fda4af;color:#9f1239;font-size:12.5px;font-weight:700;display:flex;align-items:center;justify-content:space-between;">
            <span x-text="importError"></span>
            <button type="button" @click="importError=''" style="background:none;border:none;color:#9f1239;font-size:16px;font-weight:900;cursor:pointer;">&times;</button>
        </div>
    </template>

    <!-- Pending Department Queue Quick-Load Strip -->
    @if(!empty($agprDeptGroups))
        <div class="chq-section-card" style="box-shadow:0 2px 10px rgba(8,102,217,0.08);">
            <div class="chq-section-bar" style="min-height:40px;">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue" style="padding:6px 14px;font-size:12.5px;">
                        <span class="chq-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                        <span>Imported Departments Queue (Click to Auto-Load Cheques &amp; Match Bills)</span>
                    </div>
                    <svg width="24" height="40" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
                <span style="font-size:11px;font-weight:800;color:#0052B4;background:#DBEAFE;border:1px solid #93C5FD;padding:3px 10px;border-radius:9999px;">
                    {{ count($agprDeptGroups) }} Ready Department(s)
                </span>
            </div>
            <div class="chq-card-body" style="padding:10px 14px;display:flex;flex-wrap:wrap;gap:8px;">
                @foreach($agprDeptGroups as $grp)
                    <button type="button"
                            @click="selectAgprQueueDepartment({{ $grp['department_id'] ? (int)$grp['department_id'] : 'null' }}, @js($grp['cost_center']), @js($grp['department_name']))"
                            class="chq-agpr-dept-pill"
                            :class="(normalizeCc(costCenter) !== '' && normalizeCc(@js($grp['cost_center'])) !== '') ? (normalizeCc(costCenter) === normalizeCc(@js($grp['cost_center'])) ? 'is-selected' : '') : ('{{ $grp['department_id'] ?? '' }}' !== '' && String(departmentId) === '{{ $grp['department_id'] ?? '' }}' ? 'is-selected' : '')">
                        <span class="chq-pill-cc" style="padding:1px 6px;border-radius:5px;background:rgba(15,23,42,0.12);font-size:10.5px;">{{ $grp['cost_center'] }}</span>
                        <span class="chq-pill-txt">{{ $grp['department_name'] }}</span>
                        <span style="padding:1px 7px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-size:10.5px;">{{ $grp['cheques_count'] }} Chq</span>
                        <span class="chq-pill-txt" style="opacity:0.9;">Rs. {{ number_format($grp['total_cheque_amount'], 0) }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    <form x-ref="batchForm" method="POST" action="{{ $isEdit ? route('cheques.batch.update', $batch) : route('cheques.store') }}" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="action_mode" x-ref="actionModeInput" value="{{ $isEdit ? 'update' : 'save' }}">
        <input type="hidden" name="sheet1_items_json" x-ref="sheet1Input">
        <input type="hidden" name="sheet2_items_json" x-ref="sheet2Input">
        <input type="hidden" name="cash_advance_entries_json" x-ref="cashAdvanceEntriesInput">
        <input type="hidden" name="cash_advance_amount" :value="deptSummary.cashAdv">
        <input type="hidden" name="cash_advance_date" :value="firstCashAdvanceDate">
        <input type="hidden" name="department_name" x-model="departmentName">
        <input type="hidden" name="settle_advance" :value="settleAdvance ? '1' : '0'">

        <!-- COMPACT TOP ROW: 1 Basic Details | 2 Excel Import & AGPR Reconciliation -->
        <div class="chq-top2-compact">
            <!-- Panel 1: Basic Details -->
            <div class="chq-section-card">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico" style="font-weight:900;">1</span>
                            <span>Basic Details</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                    <span style="font-size:11px;font-weight:800;background:#DBEAFE;border:1px solid #93C5FD;color:#0052B4;padding:3px 10px;border-radius:9999px;">
                        {{ $isEdit ? 'Batch: ' . $activeBatchNo : 'Auto-Generated Batch' }}
                    </span>
                </div>

                <div class="chq-card-body">
                    <div class="chq-basic-fields-row">
                        <!-- Batch No. -->
                        <div>
                            <label class="chq-label">Batch No. <span class="text-red-600">*</span></label>
                            @if($isEdit && isset($allBatches))
                                <select onchange="if(this.value) window.location.href=this.value" class="chq-input" style="font-weight:800;color:#0a3678;">
                                    @foreach($allBatches as $bOpt)
                                        <option value="{{ route('cheques.batch.edit', $bOpt) }}" {{ isset($batch) && $batch->id === $bOpt->id ? 'selected' : '' }}>
                                            {{ $bOpt->batch_no }} &mdash; {{ $bOpt->department_name ?: ($bOpt->department?->name ?? 'General') }}
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div style="position:relative;">
                                    <input type="text" name="batch_no" value="{{ $activeBatchNo }}" readonly class="chq-input" style="background:#f1f5f9;font-weight:800;color:#0a3678;padding-left:7px;padding-right:22px;cursor:not-allowed;">
                                    <i class="fa-solid fa-lock" style="position:absolute;right:7px;top:12px;color:#64748b;font-size:11px;"></i>
                                </div>
                            @endif
                        </div>

                        <!-- Cost Centre * -->
                        <div>
                            <label class="chq-label">Cost Centre <span class="text-red-600">*</span></label>
                            <input type="text"
                                   name="cost_center"
                                   list="chq-cost-centers-list"
                                   x-model="costCenter"
                                   @change="onCostCenterChange()"
                                   placeholder="XX-0000"
                                   required
                                   class="chq-input"
                                   style="width:100%;font-weight:800;text-transform:uppercase;text-align:center;letter-spacing:0.02em;">
                            <datalist id="chq-cost-centers-list">
                                @foreach($costCenterOptions as $ccOpt)
                                    <option value="{{ $ccOpt }}">
                                @endforeach
                                @if($isEdit && !empty($batch->cost_center) && !$costCenterOptions->contains(strtoupper(trim($batch->cost_center))))
                                    <option value="{{ $batch->cost_center }}">
                                @endif
                            </datalist>
                        </div>

                        <!-- Department * -->
                        <div>
                            <label class="chq-label">Department <span class="text-red-600">*</span></label>
                            <select name="department_id" x-model="departmentId" @change="onDepartmentChange()" class="chq-input">
                                <option value="">Select Department (or enter Cost Centre)</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->code ?: $dept->cost_center_description }})</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Entry Date * -->
                        <div>
                            <label class="chq-label">Entry Date <span class="text-red-600">*</span></label>
                            <input type="date" name="entry_date" x-model="entryDate" required class="chq-input">
                        </div>

                        <!-- Remarks -->
                        <div>
                            <label class="chq-label">Remarks</label>
                            <input type="text" name="remarks" x-model="remarks" placeholder="Optional batch notes..." class="chq-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel 2: Excel Import & Export -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico" style="font-weight:900;">2</span>
                            <span>Excel Import &amp; Export</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body" style="display:flex;align-items:center;flex:1;padding:10px;">
                    <div class="chq-excel-actions-row" style="width:100%;">
                        <div class="chq-excel-export-grid-4">
                            <button type="button" @click="exportLiveExcel('combined')" class="chq-btn chq-excel-theme-btn is-combined" title="Export Combined Department + Company Excel">
                                <i class="fa-solid fa-layer-group"></i>
                                <span>Combined (.xlsx)</span>
                            </button>
                            <button type="button" @click="exportLiveExcel('department_copy')" class="chq-btn chq-excel-theme-btn is-dept" title="Export Department Copy Sheet-1 Excel">
                                <i class="fa-solid fa-building-columns"></i>
                                <span>Department Copy (.xlsx)</span>
                            </button>
                            <button type="button" @click="exportLiveExcel('company_sheet')" class="chq-btn chq-excel-theme-btn is-company" title="Export Company Sheet Excel">
                                <i class="fa-solid fa-briefcase"></i>
                                <span>Company Sheet (.xlsx)</span>
                            </button>
                            <button type="button" @click="exportLiveExcel('office_record')" class="chq-btn chq-excel-theme-btn is-details" title="Export Exact Cheque Details Profit Excel">
                                <i class="fa-solid fa-money-check-dollar"></i>
                                <span>Cheque Details (.xlsx)</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- BILL RECONCILIATION STATUS PANEL (Cleared / Matched Bills vs Pending Bills — Kept Separate From Reports!) -->
        <template x-if="(billsStatus && billsStatus.length > 0) || (departmentId || costCenter)">
            <div class="chq-section-card" style="border-color:#0284C7;">
                <div class="chq-section-bar" style="border-bottom-color:#0284C7;">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-navy">
                            <span class="chq-tab-ico"><i class="fa-solid fa-code-compare"></i></span>
                            <span>Department Bill vs Cheque Reconciliation</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#1565C0" />
                        </svg>
                    </div>
                    <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                        <span style="padding:3px 10px;border-radius:9999px;background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;font-size:11.5px;font-weight:800;">
                            <i class="fa-solid fa-circle-check mr-1"></i>
                            <span x-text="matchedBillCount + ' Matched / Cleared Bills'"></span>
                        </span>
                        <button type="button" @click="showBillsPanel = !showBillsPanel"
                                style="padding:3px 10px;border-radius:9999px;background:#FEE2E2;border:1px solid #FCA5A5;color:#B91C1C;font-size:11.5px;font-weight:800;cursor:pointer;">
                            <i class="fa-solid fa-clock mr-1"></i>
                            <span x-text="pendingBills.length + ' Pending Bills'"></span>
                            <i class="fa-solid ml-1" :class="showBillsPanel ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                        </button>
                        <template x-if="pendingBills.length > 0 && unmatchedChequeRowsCount > 0">
                            <button type="button"
                                    @click="findAndConfirmClosestMatch({ matchAll: true })"
                                    :disabled="findingClosestMatch"
                                    class="chq-match-btn"
                                    style="padding:4px 12px;border-radius:9999px;font-size:11.5px;">
                                <i class="fa-solid fa-wand-magic-sparkles"></i>
                                <span x-text="findingClosestMatch ? 'Searching Bills...' : ('Match Closest Pending (' + Math.min(pendingBills.length, unmatchedChequeRowsCount) + ')')"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div x-show="showBillsPanel" class="chq-card-body" style="padding:12px 14px;background:#F8FBFF;">
                    <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:8px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:8px;">
                        <span>
                            Note: Pending Bills are shown here for tracking &amp; company notice only &mdash; they are <strong>excluded</strong> from Sheet-1 (Department Copy) and Sheet-2 (Office Record) print/Excel reports.
                        </span>
                        <template x-if="pendingBills.length > 0">
                            <span style="padding:2px 9px;border-radius:7px;background:#FFF1F2;border:1px solid #FDA4AF;color:#B91C1C;font-size:11px;font-weight:800;">
                                <i class="fa-solid fa-triangle-exclamation mr-1"></i>
                                Red rows have tax/amount variance &mdash; click the green Match Closest button to verify &amp; apply GST/SST taxes.
                            </span>
                        </template>
                    </div>
                    <div class="tr-table-wrap" style="max-height:280px;overflow:auto;">
                        <table class="chq-table-navy chq-recon-tbl" style="font-size:11px;width:100%;">
                            <thead>
                                <tr>
                                    <th style="width:36px;" title="Select 2+ Pending Bills of same Vendor to Combine">
                                        <input type="checkbox"
                                               :checked="pendingBills.length > 0 && selectedCombineBills.length === pendingBills.length"
                                               @change="toggleSelectAllPendingCombine($event.target.checked)"
                                               style="width:14px;height:14px;accent-color:#0866D9;cursor:pointer;"
                                               title="Select all pending bills">
                                    </th>
                                    <th style="width:54px;white-space:nowrap;">Sr. No.</th>
                                    <th>Bill #</th>
                                    <th>Company Name</th>
                                    <th>Tax Type</th>
                                    <th>Cheque Amount</th>
                                    <th>Bill Amount</th>
                                    <th>Est. Chq (18% GST)</th>
                                    <th>Est. Chq (15% SST)</th>
                                    <th>Matched / Closest #</th>
                                    <th style="min-width:148px;">Status &amp; Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(b, bIdx) in billsStatus" :key="b.id">
                                    <tr :class="b.reconcile_status === 'pending' ? 'chq-row-pending-hl' : 'chq-row-matched-soft'">
                                        <td style="text-align:center;">
                                            <template x-if="b.reconcile_status === 'pending'">
                                                <input type="checkbox"
                                                       :checked="isBillSelectedForCombine(b.id)"
                                                       @change="toggleBillForCombine(b.id)"
                                                       style="width:15px;height:15px;accent-color:#0866D9;cursor:pointer;">
                                            </template>
                                            <template x-if="b.reconcile_status !== 'pending'">
                                                <span style="color:#94A3B8;font-size:11px;">&mdash;</span>
                                            </template>
                                        </td>
                                        <td x-text="String(bIdx + 1).padStart(2, '0')"></td>
                                        <td style="font-weight:800;color:#0866D9;" x-text="b.bill_number"></td>
                                        <td>
                                            <div style="font-weight:700;" x-text="b.company_name"></div>
                                            <div x-show="b.account_head_label" style="font-size:9.5px;font-weight:700;color:#475569;margin-top:2px;" x-text="b.account_head_label"></div>
                                        </td>
                                        <td>
                                            <span x-text="b.pol_table_type ? 'NO TAX (POL)' : (String(b.tax_type || '').toUpperCase() + (b.gst_rate > 0 ? ' (' + b.gst_rate + '%)' : ''))"></span>
                                        </td>
                                        <td style="font-weight:800;color:#0B2863;">
                                            <span x-text="(b.matched_cheque_amount !== null && b.matched_cheque_amount !== undefined) ? ('Rs. ' + fmt(b.matched_cheque_amount)) : (b.suggested_cheque ? ('Est: Rs. ' + fmt(b.suggested_cheque.cheque_amount)) : '-')"></span>
                                        </td>
                                        <td style="font-weight:800;" x-text="'Rs. ' + fmt(b.bill_amount)"></td>
                                        <td x-text="'Rs. ' + fmt(b.expected_cheque_gst18)"></td>
                                        <td x-text="'Rs. ' + fmt(b.expected_cheque_sst20)"></td>
                                        <td style="font-weight:800;">
                                            <template x-if="b.matched_token_number">
                                                <span style="color:#15803D;" x-text="b.matched_token_number"></span>
                                            </template>
                                            <template x-if="!b.matched_token_number && b.suggested_cheque">
                                                <span style="display:inline-block;padding:2px 7px;border-radius:6px;background:#FFF7ED;border:1px solid #FDBA74;color:#C2410C;font-size:10.5px;"
                                                      x-text="'Closest: #' + b.suggested_cheque.token_number + ' (Diff Rs. ' + fmt(b.suggested_cheque.variance) + ')'"></span>
                                            </template>
                                            <template x-if="!b.matched_token_number && !b.suggested_cheque">
                                                <span>-</span>
                                            </template>
                                        </td>
                                        <td>
                                            <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:5px;">
                                                <span x-show="b.reconcile_status === 'matched' && !b.is_combined_match" style="padding:2px 8px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-weight:800;font-size:10.5px;">Matched ✓</span>
                                                <span x-show="b.reconcile_status === 'matched' && b.is_combined_match" style="padding:2px 8px;border-radius:9999px;background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;font-weight:800;font-size:10.5px;">Matched (Combined) ✓</span>
                                                <span x-show="b.reconcile_status === 'cleared' && !b.is_combined_match" style="padding:2px 8px;border-radius:9999px;background:#DBEAFE;color:#1D4ED8;font-weight:800;font-size:10.5px;">Cleared ✓</span>
                                                <span x-show="b.reconcile_status === 'cleared' && b.is_combined_match" style="padding:2px 8px;border-radius:9999px;background:#DBEAFE;border:1px solid #93C5FD;color:#1D4ED8;font-weight:800;font-size:10.5px;">Cleared (Combined) ✓</span>
                                                <span x-show="b.reconcile_status === 'pending'" style="padding:2px 8px;border-radius:9999px;background:#FEE2E2;border:1px solid #F87171;color:#B91C1C;font-weight:800;font-size:10.5px;">Pending Cheque</span>
                                                <template x-if="b.reconcile_status === 'matched'">
                                                    <button type="button"
                                                            @click="unmatchBillRow(b.id)"
                                                            style="padding:2px 8px;border-radius:9999px;background:#FEF2F2;border:1px solid #FCA5A5;color:#B91C1C;font-size:10.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:4px;"
                                                            title="Unlink matched cheque so you can combine or match this bill differently">
                                                        <i class="fa-solid fa-link-slash"></i>
                                                        <span>Unmatch</span>
                                                    </button>
                                                </template>
                                                <template x-if="b.reconcile_status === 'pending' && unmatchedChequeRowsCount > 0">
                                                    <button type="button"
                                                            @click="findAndConfirmClosestMatch({ billId: b.id })"
                                                            :disabled="findingClosestMatch"
                                                            class="chq-match-btn"
                                                            style="padding:3px 9px;font-size:10.5px;"
                                                            title="Find closest cheque, confirm tax variance, and match with SST/GST tax">
                                                        <i class="fa-solid fa-check-double"></i>
                                                        <span>Match Closest</span>
                                                    </button>
                                                </template>
                                            </div>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!billsStatus || billsStatus.length === 0">
                                    <tr>
                                        <td colspan="11" style="padding:18px;color:#64748b;font-weight:600;">No bills found in Bills Registry for this Department / Cost Centre.</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <!-- Combined Selected Bills Action Strip (Shows whenever 1+ Pending Bills Checked) -->
                    <template x-if="selectedCombineBills.length > 0">
                        <div style="margin-top:10px;padding:10px 14px;border-radius:12px;background:linear-gradient(90deg,#F0F7FF 0%,#FFFFFF 100%);border:1.5px solid #5B9BD5;box-shadow:0 4px 12px rgba(8,102,217,0.10);display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;">
                                <button type="button"
                                        @click.stop="openCombineBillsModal()"
                                        class="chq-btn"
                                        :class="selectedCombineBills.length >= 2 ? 'chq-btn-blue' : 'chq-btn-amber'"
                                        style="padding:7px 14px;font-size:12px;font-weight:800;border-radius:9px;"
                                        :style="selectedCombineBills.length < 2 ? 'color:#0F172A !important;border:1px solid #D97706;' : ''">
                                    <i class="fa-solid fa-code-merge"></i>
                                    <span x-text="selectedCombineBills.length >= 2 ? ('Combine Selected Bills (' + selectedCombineBills.length + ')') : 'Combine Selected Bills'"></span>
                                </button>
                                <span style="font-size:12.5px;font-weight:800;color:#0B2863;">
                                    Selected Bills: <span style="color:#0866D9;" x-text="selectedCombineBills.length"></span>
                                    <span style="color:#94A3B8;margin:0 6px;">|</span>
                                    Total Bill Amount: <span style="color:#15803D;" x-text="'Rs. ' + fmt(selectedCombineTotal)"></span>
                                </span>
                                <template x-if="selectedCombineBills.length === 1">
                                    <span style="font-size:11px;font-weight:700;color:#B45309;background:#FEF3C7;border:1px solid #FDE68A;padding:2px 9px;border-radius:9999px;">
                                        Select 1 more bill of the same company to combine
                                    </span>
                                </template>
                            </div>
                            <button type="button" @click="selectedCombineBillIds = []"
                                    style="background:#FEF2F2;border:1px solid #FECACA;color:#DC2626;border-radius:8px;padding:5px 11px;font-size:11.5px;font-weight:700;cursor:pointer;">
                                <i class="fa-solid fa-xmark mr-1"></i> Clear Selection
                            </button>
                        </div>
                    </template>
                </div>
            </div>
        </template>

        <!-- SECTION 3: TWO-SHEET INTERACTIVE TABLES -->
        <div class="chq-section-card">
            <div class="chq-section-bar">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-blue">
                        <span class="chq-tab-ico" style="font-weight:900;">3</span>
                        <span>{{ $isEdit ? 'Cheque Details – Edit / Verify Data (Two Sheets)' : 'Cheque Details – Create / Verify Data (Two Sheets)' }}</span>
                    </div>
                    <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                    </svg>
                </div>
                @if($isEdit)
                    <span style="padding:5px 12px;border-radius:9999px;background:#e0f2fe;border:1px solid #bae6fd;color:#0369a1;font-size:12px;font-weight:800;">
                        Batch No.: {{ $activeBatchNo }}
                    </span>
                @endif
            </div>

            <!-- Clean Switcher Tabs + Single Action -->
            <div class="chq-sheet-switch-bar">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="activeSheetView='combined'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'combined' ? 'is-active-blue' : ''">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Combined View (Office + Company)</span>
                    </button>

                    <button type="button" @click="activeSheetView='department_copy'; activeSheet='department_copy'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'department_copy' ? 'is-active-green' : ''">
                        <i class="fa-solid fa-file-lines"></i>
                        <span>Department Sheet (S1)</span>
                        <span class="chq-sheet-switch-badge" x-text="sheet1.length"></span>
                    </button>

                    <button type="button" @click="activeSheetView='office_record'; activeSheet='office_record'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'office_record' ? 'is-active-purple' : ''">
                        <i class="fa-solid fa-folder-open"></i>
                        <span>Our Company Sheet (S2)</span>
                        <span class="chq-sheet-switch-badge" x-text="sheet2.length"></span>
                    </button>
                </div>

                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="addBothRows()" class="chq-btn chq-btn-blue" style="padding:5px 12px;font-size:11.5px;">
                        <i class="fa-solid fa-plus"></i> Add Row
                    </button>
                </div>
            </div>

            <div class="p-3.5" style="display:flex;flex-direction:column;gap:16px;">
                <!-- =========================================================
                     SHEET 1: DEPARTMENT COPY (Matches Excel "KA 8999 - Post Master Gene")
                     ========================================================= -->
                <div class="chq-sheet-subcard" x-show="activeSheetView === 'combined' || activeSheetView === 'department_copy'">
                    <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#ECFDF5 0%,#F8FAFC 100%);">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#065F46;">
                            <i class="fa-solid fa-building-user"></i>
                            <span>Department Copy (Sheet-1)</span>
                            <span style="padding:2px 9px;border-radius:9999px;background:#DCFCE7;border:1px solid #86EFAC;font-size:11px;" x-text="sheet1.length + ' Rows'"></span>
                        </div>
                    </div>
                    <div class="p-2.5">
                        <div class="tr-table-wrap">
                            <table class="chq-table-navy">
                                <thead>
                                    <tr>
                                        <th style="width:52px;white-space:nowrap;">Sr. No.</th>
                                        <th style="min-width:145px;">Company Name *</th>
                                        <th style="min-width:78px;">Token #.</th>
                                        <th style="min-width:104px;">Cheque # /<br>Doc #.</th>
                                        <th style="min-width:110px;">Cheque Date</th>
                                        <th style="min-width:140px;">Formula Mode &amp;<br>Matched Bill</th>
                                        <th style="min-width:92px;">Cheque<br>Amount</th>
                                        <th style="min-width:92px;">Bill<br>Amount</th>
                                        <th style="min-width:78px;">18% GST<br>Amount</th>
                                        <th style="min-width:78px;">5.5% I.Tax<br>Amount</th>
                                        <th style="min-width:78px;">15% SST<br>Amount</th>
                                        <th style="min-width:78px;">15% I.Tax<br>Amount</th>
                                        <th style="min-width:86px;">Vendor<br>Comm (10%)</th>
                                        <th style="min-width:92px;">Total<br>Deduction</th>
                                        <th style="min-width:114px;">Amount to Paid<br>Department</th>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:86px;background:#0F766E;">GST Split<br>(20%/80%/100%)</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:82px;background:#0F766E;">GST Diff</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:86px;background:#0F766E;">SST Split<br>(20%/80%/100%)</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:82px;background:#0F766E;">SST Diff</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:90px;background:#0F766E;">Expected Chq<br>(Calc AE)</th>
                                        </template>
                                        <th style="width:76px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in sheet1" :key="'s1-' + idx">
                                        <tr :class="(billsStatus && billsStatus.length > 0 && !row.bill_id) ? 'chq-row-unmatched-s1' : ''">
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input :id="'chq-row-company-department_copy-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input" style="font-weight:600;"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="date" x-model="row.cheque_date" class="chq-grid-input"></td>
                                            <td>
                                                <div style="display:flex;flex-direction:column;gap:3px;">
                                                    <select x-model="row.tax_mode" @change="recalcFromFormula(row, true, idx)" class="chq-grid-input" style="font-size:11px;padding:3px;">
                                                        <option value="without_tax">No Tax / POL</option>
                                                        <option value="gst_18_20">18% GST (20%)</option>
                                                        <option value="gst_18_80">18% GST (80%)</option>
                                                        <option value="gst_18_100">18% GST (100%)</option>
                                                        <option value="sst_15_20">15% SST (20%)</option>
                                                        <option value="sst_15_80">15% SST (80%)</option>
                                                        <option value="sst_15_100">15% SST (100%)</option>
                                                    </select>
                                                    <select x-model="row.bill_id" @change="onRowBillLinkChange(row, idx)" class="chq-grid-input" style="font-size:10.5px;padding:2px 4px;background:#EFF6FF;color:#0866D9;font-weight:800;">
                                                        <option value="">-- Link Bill (Manual) --</option>
                                                        <template x-for="b in billsStatus" :key="b.id">
                                                            <option :value="b.id" :selected="String(row.bill_id) === String(b.id)" x-text="b.bill_number + ' - ' + b.company_name + ' (' + fmt(b.bill_amount) + ')'"></option>
                                                        </template>
                                                    </select>
                                                    <template x-if="Array.isArray(row.combined_bill_ids) && row.combined_bill_ids.length > 1">
                                                        <div style="font-size:9.5px;font-weight:800;color:#15803D;background:#DCFCE7;border:1px solid #86EFAC;border-radius:5px;padding:1px 5px;text-align:center;"
                                                             x-text="'Combined (' + row.combined_bill_ids.length + ' Bills: #' + (row.matched_bill_number || '') + ')'"></div>
                                                    </template>
                                                    <template x-if="!row.bill_id && pendingBills.length > 0">
                                                        <button type="button"
                                                                @click="findAndConfirmClosestMatch({ rowIndex: idx })"
                                                                :disabled="findingClosestMatch"
                                                                class="chq-match-btn"
                                                                style="padding:2.5px 6px;font-size:10px;width:100%;"
                                                                title="Search closest pending bill and apply GST/SST tax after confirmation">
                                                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                                                            <span x-text="row.suggested_bill ? ('Match #' + row.suggested_bill.bill_number + ' (Diff ' + fmt(row.suggested_bill.variance) + ')') : 'Match Closest Bill'"></span>
                                                        </button>
                                                    </template>
                                                </div>
                                            </td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.cheque_amount" @input="recalcFromFormula(row, true, idx)" class="chq-grid-input" style="text-align:right;font-weight:800;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.bill_amount" @input="recalcFromFormula(row, true, idx)" class="chq-grid-input" style="text-align:right;font-weight:800;background:#F0FDF4;border-color:#86EFAC;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.gst_amount" @input="recalcManualTotals(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.itax_5_5_amount" @input="recalcManualTotals(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.sst_amount" @input="recalcManualTotals(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.itax_15_amount" @input="recalcManualTotals(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.xyz_commission" @input="recalcManualTotals(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.total_deduction" class="chq-grid-input" style="text-align:right;font-weight:700;color:#be123c;background:#fff1f2;"></td>
                                            <td class="chq-net-cell">
                                                <input type="number" step="1" x-model.number="row.amount_to_paid_department" class="chq-grid-input" style="text-align:right;font-weight:900;color:#713f12;background:transparent;border-color:#f59e0b;">
                                            </td>
                                            <template x-if="showAgprSplit">
                                                <td style="background:#F0FDFA;font-weight:700;" x-text="fmt(row.agpr_purchased_gst)"></td>
                                            </template>
                                            <template x-if="showAgprSplit">
                                                <td style="background:#F0FDFA;font-weight:800;color:#0F766E;" x-text="fmt(row.vendor_gst_difference)"></td>
                                            </template>
                                            <template x-if="showAgprSplit">
                                                <td style="background:#F0FDFA;font-weight:700;" x-text="fmt(row.agpr_repaired_sst)"></td>
                                            </template>
                                            <template x-if="showAgprSplit">
                                                <td style="background:#F0FDFA;font-weight:800;color:#0F766E;" x-text="fmt(row.sst_difference)"></td>
                                            </template>
                                            <template x-if="showAgprSplit">
                                                <td style="background:#ECFEFF;font-weight:800;color:#0369A1;" x-text="fmt(row.expected_cheque || row.cheque_amount)"></td>
                                            </template>
                                            <td style="white-space:nowrap;">
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <button type="button" @click="focusRowInput(idx, 'department_copy')" title="Edit Row" class="tr-act-btn tr-act-edit">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>
                                                    <button type="button" @click="removeRow(idx, 'department_copy')" title="Delete Row" class="tr-act-btn tr-act-delete">
                                                        <i class="fa-solid fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="sheet1.length === 0">
                                        <tr><td :colspan="showAgprSplit ? 21 : 16" style="padding:20px;color:#94a3b8;font-weight:600;">No entries in Department Copy (Sheet-1). Select a Department above or click "+ Add Row".</td></tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="6">TOTAL (Department Copy &ndash; Sheet-1) (<span x-text="sheetTotals('department_copy').count"></span> Entries)</td>
                                        <td x-text="fmt(sheetTotals('department_copy').cheque_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').bill_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').gst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').itax_5_5_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').sst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').itax_15_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').xyz_commission)"></td>
                                        <td style="color:#be123c;" x-text="fmt(sheetTotals('department_copy').total_deduction)"></td>
                                        <td class="chq-net-cell" x-text="fmt(sheetTotals('department_copy').amount_to_paid_department)"></td>
                                        <template x-if="showAgprSplit"><td colspan="5"></td></template>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     SHEET 2: OFFICE RECORD (Exact Excel "Cheque Detls from 1st Jul 25" Columns!)
                     ========================================================= -->
                <div class="chq-sheet-subcard" x-show="activeSheetView === 'combined' || activeSheetView === 'office_record'">
                    <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#EFF6FF 0%,#F8FAFC 100%);">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#0B2863;">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Our Company Sheet (Sheet-2) &mdash; Profit &amp; Commission Ledger</span>
                            <span style="padding:2px 9px;border-radius:9999px;background:#DBEAFE;border:1px solid #93C5FD;font-size:11px;" x-text="sheet2.length + ' Rows'"></span>
                        </div>
                    </div>
                    <div class="p-2.5">
                        <div class="tr-table-wrap">
                            <table class="chq-table-navy">
                                <thead>
                                    <tr>
                                        <th style="width:52px;white-space:nowrap;">Sr. No.</th>
                                        <th style="min-width:86px;">Cost Center</th>
                                        <th style="min-width:130px;">Department Name</th>
                                        <th style="min-width:140px;">Company Name *</th>
                                        <th style="min-width:78px;">Token #.</th>
                                        <th style="min-width:102px;">Document #.</th>
                                        <th style="min-width:108px;">Cheque Date</th>
                                        <th style="min-width:92px;">Cheque<br>Amount</th>
                                        <th style="min-width:92px;">Bill<br>Amount</th>
                                        <th style="min-width:96px;">SST Diff.<br>Amount</th>
                                        <th style="min-width:96px;">Vendor GST<br>Difference</th>
                                        <th style="min-width:90px;">Other<br>Commission</th>
                                        <th style="min-width:90px;">Vendor<br>Commission</th>
                                        <th style="min-width:78px;">AO 1%</th>
                                        <th style="min-width:108px;">Vendor Total<br>Profit</th>
                                        <th style="width:76px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in sheet2" :key="'s2-' + idx">
                                        <tr :class="(billsStatus && billsStatus.length > 0 && !row.bill_id) ? 'chq-row-unmatched-s1' : ''">
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input type="text" x-model="row.cost_center" class="chq-grid-input" style="font-weight:800;text-transform:uppercase;"></td>
                                            <td><input type="text" x-model="row.department_name" class="chq-grid-input"></td>
                                            <td><input :id="'chq-row-company-office_record-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input" style="font-weight:600;"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="date" x-model="row.cheque_date" class="chq-grid-input"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.cheque_amount" @input="recalcOfficeRow(row)" class="chq-grid-input" style="text-align:right;font-weight:800;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.bill_amount" @input="recalcOfficeRow(row)" class="chq-grid-input" style="text-align:right;font-weight:800;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.sst_difference" @input="recalcOfficeProfitOnly(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.vendor_gst_difference" @input="recalcOfficeProfitOnly(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.other_commission" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.our_commission" @input="recalcOfficeProfitOnly(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.ao_commission" class="chq-grid-input" style="text-align:right;"></td>
                                            <td class="chq-net-cell">
                                                <input type="number" step="1" x-model.number="row.vendor_profit" class="chq-grid-input" style="text-align:right;font-weight:900;color:#713f12;background:transparent;border-color:#f59e0b;">
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <button type="button" @click="focusRowInput(idx, 'office_record')" title="Edit Row" class="tr-act-btn tr-act-edit">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>
                                                    <button type="button" @click="removeRow(idx, 'office_record')" title="Delete Row" class="tr-act-btn tr-act-delete">
                                                        <i class="fa-solid fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="sheet2.length === 0">
                                        <tr><td colspan="16" style="padding:20px;color:#94a3b8;font-weight:600;">No entries in Our Company Sheet (Sheet-2). Import an Excel file or click &ldquo;+ Add Row&rdquo;.</td></tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="7">GRAND TOTAL (Office Record &ndash; Sheet-2) (<span x-text="sheet2Totals.count"></span> Entries)</td>
                                        <td x-text="fmt(sheet2Totals.cheque_amount)"></td>
                                        <td x-text="fmt(sheet2Totals.bill_amount)"></td>
                                        <td x-text="fmt(sheet2Totals.sst_difference)"></td>
                                        <td x-text="fmt(sheet2Totals.vendor_gst_difference)"></td>
                                        <td x-text="fmt(sheet2Totals.other_commission)"></td>
                                        <td x-text="fmt(sheet2Totals.our_commission)"></td>
                                        <td x-text="fmt(sheet2Totals.ao_commission)"></td>
                                        <td class="chq-net-cell" x-text="fmt(sheet2Totals.vendor_profit)"></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <datalist id="chq-companies-datalist">
            @foreach($companies as $comp)
                <option value="{{ $comp->company_name }}">
            @endforeach
        </datalist>

        <!-- SECTION 4: DEPARTMENT SETTLEMENT BLOCK (Excel Sheet-3 Rows 12-20) + ADVANCE LEDGER -->
        <div class="chq-edit-bottom-split">
            <div class="chq-section-card">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico" style="font-weight:900;">4</span>
                            <span>Department Settlement &amp; Office Profit Summary</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;gap:12px;">
                    <div class="chq-kpi-grid-6">
                        <div class="chq-sec4-kpi" style="background:#EFF6FF;border:1.5px solid #BFDBFE;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#1D4ED8;"><i class="fa-solid fa-money-check"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#1D4ED8;line-height:1.15;">Total Cheques</span>
                            </div>
                            <div style="font-size:15px;font-weight:900;color:#0F172A;" x-text="String(deptSummary.count).padStart(2, '0')"></div>
                        </div>
                        <div class="chq-sec4-kpi" style="background:#ECFDF5;border:1.5px solid #A7F3D0;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#047857;"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#047857;line-height:1.15;">Total Bill (S1)</span>
                            </div>
                            <div style="font-size:13px;font-weight:900;color:#0F172A;white-space:nowrap;">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                        </div>
                        <div class="chq-sec4-kpi" style="background:#FFF1F2;border:1.5px solid #FECDD3;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#BE123C;"><i class="fa-solid fa-percent"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#BE123C;line-height:1.15;">Total Deduction</span>
                            </div>
                            <div style="font-size:13px;font-weight:900;color:#BE123C;white-space:nowrap;">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                        </div>
                        <div class="chq-sec4-kpi" style="background:#F0FDFA;border:1.5px solid #99F6E4;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#0F766E;"><i class="fa-solid fa-money-bill-wave"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#0F766E;line-height:1.15;">Net Payable</span>
                            </div>
                            <div style="font-size:13px;font-weight:900;color:#0F172A;white-space:nowrap;">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                        </div>
                        <div class="chq-sec4-kpi" style="background:#FEFCE8;border:1.5px solid #FDE047;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#B45309;"><i class="fa-solid fa-sack-dollar"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#854D0E;line-height:1.15;">Office Profit</span>
                            </div>
                            <div style="font-size:13px;font-weight:900;color:#713F12;white-space:nowrap;">Rs. <span x-text="fmt(sheet2Totals.vendor_profit)"></span></div>
                        </div>
                        <div class="chq-sec4-kpi" style="background:#F0F9FF;border:1.5px solid #7DD3FC;">
                            <div class="chq-sec4-kpi-head">
                                <span class="chq-sec4-kpi-ico" style="background:#0369A1;"><i class="fa-solid fa-scale-balanced"></i></span>
                                <span style="font-size:10px;font-weight:700;color:#0369A1;line-height:1.15;">Final Balance</span>
                            </div>
                            <div style="font-size:13px;font-weight:900;white-space:nowrap;" :style="deptSummary.finalBalance < 0 ? { color: '#DC2626' } : { color: '#15803D' }">Rs. <span x-text="fmt(deptSummary.finalBalance)"></span></div>
                        </div>
                    </div>

                    <!-- Excel Settlement Inputs (Clean 2-Column Software Grid — No Date Clipping!) -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(265px,1fr));gap:10px 14px;padding:12px 14px;background:#F8FBFF;border:1.5px solid #BFDBFE;border-radius:11px;align-items:start;">
                        <div>
                            <label class="chq-label">Online Fee / Chq (Rs.)</label>
                            <input type="number" step="0.01" name="online_fee_per_cheque" x-model.number="onlineFeePerCheque" class="chq-input">
                        </div>
                        <div>
                            <label class="chq-label">Previous O/S (Rs.) &amp; Date</label>
                            <div style="display:flex;gap:6px;align-items:center;">
                                <input type="number" step="0.01" name="previous_os_amount" x-model.number="previousOsAmount" class="chq-input" style="flex:1;min-width:0;">
                                <input type="date" name="previous_os_date" x-model="previousOsDate" class="chq-input" style="width:142px;flex-shrink:0;padding:0 6px;font-size:12px;">
                            </div>
                        </div>
                        <div>
                            <label class="chq-label">Paid Amount (Rs.) &amp; Date</label>
                            <div style="display:flex;gap:6px;align-items:center;">
                                <input type="number" step="0.01" name="paid_amount" x-model.number="paidAmount" class="chq-input" style="flex:1;min-width:0;">
                                <input type="date" name="paid_amount_date" x-model="paidAmountDate" class="chq-input" style="width:142px;flex-shrink:0;padding:0 6px;font-size:12px;">
                            </div>
                        </div>
                        <div>
                            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:4px;">
                                <label class="chq-label" style="margin:0;">
                                    Cash Advance (Total: Rs. <span x-text="fmt(deptSummary.cashAdv)"></span>)
                                </label>
                                <button type="button" @click="addCashAdvanceEntry()" class="chq-btn chq-btn-blue" style="padding:2px 9px;font-size:10.5px;">
                                    + Add Cash Advance
                                </button>
                            </div>
                            <div style="display:flex;flex-direction:column;gap:6px;">
                                <template x-for="(ca, caIdx) in cashAdvanceEntries" :key="caIdx">
                                    <div style="display:flex;gap:6px;align-items:center;">
                                        <input type="number" step="0.01" x-model.number="ca.amount" placeholder="Amount (Rs.)" class="chq-input" style="flex:1;min-width:0;">
                                        <input type="date" x-model="ca.date" class="chq-input" style="width:142px;flex-shrink:0;padding:0 6px;font-size:12px;">
                                        <button type="button" @click="removeCashAdvanceEntry(caIdx)" class="tr-act-btn tr-act-delete" title="Remove Entry" style="width:30px;height:30px;flex-shrink:0;">
                                            <i class="fa-solid fa-xmark text-[11px]"></i>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advance Payment (Auto from Module) — Master Blue Header -->
            <div class="chq-section-card">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico"><i class="fa-solid fa-wallet"></i></span>
                            <span>Advance Payment (Auto from Module)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                </div>
                <div class="p-3">
                    <div class="tr-table-wrap" style="max-height:220px;overflow:auto;">
                        <table class="chq-table-navy" style="font-size:12px;">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Advance Description (Department)</th>
                                    <th>Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(advRow, aIdx) in (advanceSummary.rows || [])" :key="aIdx">
                                    <tr>
                                        <td style="white-space:nowrap;color:#475569;" x-text="advRow.date"></td>
                                        <td style="font-weight:600;color:#0f172a;" x-text="advRow.description"></td>
                                        <td style="font-weight:800;color:#1e293b;">Rs. <span x-text="fmt(advRow.amount)"></span></td>
                                    </tr>
                                </template>
                                <template x-if="!advanceSummary.rows || advanceSummary.rows.length === 0">
                                    <tr>
                                        <td colspan="3" style="text-align:center;color:#94a3b8;padding:12px;">No advance entries found for selected department.</td>
                                    </tr>
                                </template>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="2" style="background:#fef9c3;color:#854d0e;font-weight:800;">Total Advance Payment</td>
                                    <td style="background:#fef9c3;color:#713f12;font-weight:900;">Rs. <span x-text="fmt(advanceSummary.net_advance)"></span></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <!-- Auto-Close Advance in Ledger Control (P16) -->
                    <div style="margin-top:10px;padding:10px 12px;border-radius:10px;border:1.5px solid #BFDBFE;background:#EFF6FF;display:flex;flex-direction:column;gap:6px;">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:12px;font-weight:800;color:#0B2863;">
                            <input type="checkbox" x-model="settleAdvance" style="margin-top:2px;width:15px;height:15px;accent-color:#0866D9;cursor:pointer;">
                            <span>
                                Auto-close Open Advance in Ledger via this Batch ({{ $batch->batch_no ?? $nextBatchNo }})
                            </span>
                        </label>
                        <div style="font-size:11px;font-weight:600;color:#1E40AF;line-height:1.4;padding-left:23px;">
                            <template x-if="settleAdvance && advanceSummary.net_advance > 0">
                                <span>
                                    Saving this Billing Summary automatically posts Credit settlement of
                                    <strong>Rs. <span x-text="fmt(advanceSummary.net_advance)"></span></strong>
                                    with Reference No. <strong>{{ $batch->batch_no ?? $nextBatchNo }}</strong> in Advance Ledger (no double entry required).
                                </span>
                            </template>
                            <template x-if="!settleAdvance && advanceSummary.net_advance > 0">
                                <span style="color:#64748B;">Unchecked — open advance will remain open in Advance Payment Ledger until settled manually or via batch.</span>
                            </template>
                            <template x-if="advanceSummary.net_advance <= 0">
                                <span style="color:#64748B;">No open advance pending settlement for selected department.</span>
                            </template>
                            <template x-if="advanceSummary.settled_by_batch">
                                <div style="margin-top:4px;display:inline-flex;align-items:center;gap:5px;padding:2px 8px;border-radius:999px;background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;font-weight:800;">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span>Settled Voucher: <span x-text="advanceSummary.settled_voucher_no"></span> (Ref: {{ $batch->batch_no ?? '' }})</span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons Wrapped inside Clean Software Container Box (Equal 3-Column Full Width) -->
        <div class="chq-bottom-bar-card">
            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;width:100%;">
                <button type="button" @click="submitForm('{{ $isEdit ? 'update' : 'save' }}')" class="chq-btn chq-btn-erp chq-btn-green" style="width:100%;">
                    <i class="fa-solid fa-floppy-disk" style="font-size:15.5px;"></i>
                    <span class="chq-btn-sep" aria-hidden="true"></span>
                    <span>{{ $isEdit ? 'Update Entry' : 'Save Entry' }}</span>
                </button>
                <button type="button" @click="submitForm('{{ $isEdit ? 'update_new' : 'save_new' }}')" class="chq-btn chq-btn-erp chq-btn-blue" style="width:100%;">
                    <i class="fa-solid fa-plus" style="font-size:15.5px;"></i>
                    <span class="chq-btn-sep" aria-hidden="true"></span>
                    <span>{{ $isEdit ? 'Update & New Batch' : 'Save & New Batch' }}</span>
                </button>
                <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-erp chq-btn-red" style="width:100%;">
                    <i class="fa-solid fa-xmark" style="font-size:15.5px;"></i>
                    <span class="chq-btn-sep" aria-hidden="true"></span>
                    <span>Cancel</span>
                </a>
            </div>
        </div>
    </form>

    <!-- Combined Multi-Bill Payment Matching Modal -->
    <template x-if="combineModal.open">
        <div @click.self="closeCombineModal()"
             @keydown.escape.window="if (combineModal.open) closeCombineModal()"
             style="position:fixed;inset:0;z-index:9990;background:rgba(10,25,60,0.58);backdrop-filter:blur(4px);display:flex;align-items:flex-start;justify-content:center;padding:24px 18px;overflow-y:auto;">
            <div @click.stop
                 style="width:100%;max-width:860px;margin:auto;background:#FFFFFF;border-radius:16px;border:2px solid #93C5FD;box-shadow:0 26px 60px rgba(8,36,94,0.34);overflow:hidden;">
                <!-- Master ERP Modal Header -->
                <div style="background:linear-gradient(90deg,#00449E 0%,#0866D9 58%,#0284C7 100%);color:#FFFFFF;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;border-bottom:2px solid #60A5FA;">
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;border-radius:11px;background:#FFFFFF;color:#0052B4;display:flex;align-items:center;justify-content:center;font-size:17px;box-shadow:0 3px 10px rgba(0,30,80,0.22);flex-shrink:0;">
                            <i class="fa-solid fa-code-merge"></i>
                        </div>
                        <div style="width:2px;height:30px;background:rgba(255,255,255,0.45);flex-shrink:0;"></div>
                        <div>
                            <div style="font-size:15.5px;font-weight:800;letter-spacing:-0.01em;line-height:1.2;">Combined Multi-Bill Payment Matching</div>
                            <div style="font-size:11.5px;font-weight:600;color:#DBEAFE;margin-top:2px;">Merge multiple selected pending bills against a single received cheque &amp; tax formula</div>
                        </div>
                    </div>
                    <button type="button" @click="closeCombineModal()"
                            style="width:32px;height:32px;border-radius:9px;border:1.5px solid rgba(255,255,255,0.35);background:rgba(255,255,255,0.16);color:#FFFFFF;font-size:18px;font-weight:700;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;"
                            title="Close modal">&times;</button>
                </div>

                <!-- Modal Content Area -->
                <div style="padding:16px 18px;display:flex;flex-direction:column;gap:14px;background:linear-gradient(180deg,#EEF5FF 0%,#FAFCFF 100%);">
                    <!-- Different Head of Account Red Warning Banner -->
                    <template x-if="combineHasHeadMismatch">
                        <div style="padding:10px 14px;border-radius:11px;background:#FEF2F2;border:1.5px solid #F87171;color:#991B1B;display:flex;align-items:center;gap:10px;font-size:12px;font-weight:800;box-shadow:0 3px 10px rgba(220,38,38,0.12);">
                            <span style="width:28px;height:28px;border-radius:8px;background:#DC2626;color:#FFFFFF;display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;font-size:13px;">
                                <i class="fa-solid fa-triangle-exclamation"></i>
                            </span>
                            <span>
                                Different Head of Account detected — only bills under the same Head of Account (<span x-text="combinePrimaryHead.label"></span>) can be combined. Red-highlighted bills cannot be combined.
                            </span>
                        </div>
                    </template>

                    <!-- Top 3 Summary KPI Cards (Icon Left, Content Centered) -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:10px;">
                        <div style="background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:12px;padding:10px 12px;display:flex;align-items:center;gap:10px;box-shadow:0 2px 8px rgba(8,102,217,0.06);">
                            <div style="width:34px;height:34px;border-radius:9px;background:#EFF6FF;border:1px solid #BFDBFE;color:#0866D9;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                                <i class="fa-solid fa-building"></i>
                            </div>
                            <div style="flex:1;text-align:center;min-width:0;">
                                <div style="font-size:10.5px;font-weight:700;color:#64748B;">Company / Vendor</div>
                                <div style="font-size:13px;font-weight:800;color:#0B2863;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" x-text="combineModal.companyName"></div>
                            </div>
                        </div>

                        <div style="background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:12px;padding:10px 12px;display:flex;align-items:center;gap:10px;box-shadow:0 2px 8px rgba(8,102,217,0.06);">
                            <div style="width:34px;height:34px;border-radius:9px;background:#EFF6FF;border:1px solid #BFDBFE;color:#0052B4;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                                <i class="fa-solid fa-landmark"></i>
                            </div>
                            <div style="flex:1;text-align:center;min-width:0;">
                                <div style="font-size:10.5px;font-weight:700;color:#64748B;">Department</div>
                                <div style="font-size:13px;font-weight:800;color:#0866D9;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" x-text="combineModal.departmentName"></div>
                            </div>
                        </div>

                        <div style="background:#FFFFFF;border:1.5px solid #86EFAC;border-radius:12px;padding:10px 12px;display:flex;align-items:center;gap:10px;box-shadow:0 2px 8px rgba(21,128,61,0.08);">
                            <div style="width:34px;height:34px;border-radius:9px;background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;display:flex;align-items:center;justify-content:center;font-size:14px;flex-shrink:0;">
                                <i class="fa-solid fa-calculator"></i>
                            </div>
                            <div style="flex:1;text-align:center;min-width:0;">
                                <div style="font-size:10.5px;font-weight:700;color:#64748B;">Combined Bill Total</div>
                                <div style="font-size:14px;font-weight:900;color:#15803D;" x-text="'Rs. ' + fmt(combineModal.totalBillAmount)"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Two-Column Workspace -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(310px,1fr));gap:14px;align-items:stretch;">
                        <!-- Left Card: Selected Open Bills Table -->
                        <div style="background:#FFFFFF;border:1.5px solid #5B9BD5;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 4px 14px rgba(8,102,217,0.08);">
                            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:9px 14px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <div style="display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:800;">
                                    <i class="fa-solid fa-file-invoice"></i>
                                    <span>Selected Open Bills</span>
                                </div>
                                <span style="padding:2px 9px;border-radius:9999px;background:rgba(255,255,255,0.2);font-size:11px;font-weight:800;"
                                      x-text="combineModal.bills.length + ' Bills'"></span>
                            </div>

                            <div style="padding:10px;flex:1;display:flex;flex-direction:column;justify-content:space-between;gap:10px;">
                                <div class="tr-table-wrap" style="padding:3px;">
                                    <table class="chq-table-navy" style="font-size:11.5px;">
                                        <thead>
                                            <tr>
                                                <th style="width:34px;">#</th>
                                                <th>Bill #</th>
                                                <th>Head of Account</th>
                                                <th>Bill Amount</th>
                                                <th style="width:38px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <template x-for="(sb, sbIdx) in combineModal.bills" :key="sb.id">
                                                <tr>
                                                    <td style="font-weight:700;"
                                                        :style="isBillHeadMismatched(sb) ? 'background:#FEE2E2;border-color:#F87171;color:#991B1B;' : ''"
                                                        x-text="sbIdx + 1"></td>
                                                    <td style="font-weight:800;color:#0866D9;"
                                                        :style="isBillHeadMismatched(sb) ? 'background:#FEE2E2;border-color:#F87171;color:#991B1B;' : ''"
                                                        x-text="sb.bill_number"></td>
                                                    <td :style="isBillHeadMismatched(sb) ? 'background:#FEE2E2;border-color:#F87171;color:#991B1B;' : ''">
                                                        <div style="font-size:11px;font-weight:700;" x-text="sb.account_head_label || 'Standard / General'"></div>
                                                        <template x-if="isBillHeadMismatched(sb)">
                                                            <div style="margin-top:3px;">
                                                                <span style="display:inline-block;padding:1px 7px;border-radius:9999px;background:#DC2626;color:#FFFFFF;font-size:9.5px;font-weight:800;">Different Head</span>
                                                            </div>
                                                        </template>
                                                    </td>
                                                    <td style="font-weight:800;color:#0B2863;"
                                                        :style="isBillHeadMismatched(sb) ? 'background:#FEE2E2;border-color:#F87171;color:#991B1B;' : ''"
                                                        x-text="'Rs. ' + fmt(sb.bill_amount)"></td>
                                                    <td :style="isBillHeadMismatched(sb) ? 'background:#FEE2E2;border-color:#F87171;' : ''">
                                                        <button type="button"
                                                                @click="removeBillFromCombineModal(sb.id)"
                                                                style="width:24px;height:24px;border-radius:50%;border:1px solid #FCA5A5;background:#FEF2F2;color:#DC2626;font-size:11px;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;"
                                                                title="Remove bill from combined selection">
                                                            <i class="fa-solid fa-xmark"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" style="text-align:left !important;padding-left:10px;">Combined Total</td>
                                                <td colspan="2" style="color:#15803D;font-weight:900;" x-text="'Rs. ' + fmt(combineModal.totalBillAmount)"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Right Card: Cheque & Tax Formula Details -->
                        <div style="background:#FFFFFF;border:1.5px solid #5B9BD5;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 4px 14px rgba(8,102,217,0.08);">
                            <div style="background:linear-gradient(90deg,#0052B4 0%,#0866D9 100%);color:#FFFFFF;padding:9px 14px;display:flex;align-items:center;justify-content:space-between;gap:8px;">
                                <div style="display:flex;align-items:center;gap:8px;font-size:12.5px;font-weight:800;">
                                    <i class="fa-solid fa-money-check-dollar"></i>
                                    <span>Cheque &amp; Formula Details</span>
                                </div>
                                <span style="padding:2px 9px;border-radius:9999px;background:rgba(255,255,255,0.2);font-size:10.5px;font-weight:800;"
                                      x-text="combineModal.matchedRowIndex !== null ? ('Linked Row #' + (combineModal.matchedRowIndex + 1)) : 'Select / Enter Cheque'"></span>
                            </div>

                            <div style="padding:12px 14px;display:flex;flex-direction:column;gap:10px;">
                                <!-- Quick Pick Existing Unmatched Cheques -->
                                <template x-if="combineAvailableAgprRows.length > 0">
                                    <div style="background:#F0F7FF;border:1px dashed #93C5FD;border-radius:10px;padding:8px 10px;display:flex;flex-direction:column;gap:6px;">
                                        <span style="font-size:10.5px;font-weight:800;color:#0B2863;">
                                            <i class="fa-solid fa-wand-magic-sparkles mr-1" style="color:#0866D9;"></i>
                                            Quick Pick Unmatched Cheque:
                                        </span>
                                        <div style="display:flex;flex-wrap:wrap;gap:6px;">
                                            <template x-for="opt in combineAvailableAgprRows" :key="opt.idx">
                                                <button type="button"
                                                        @click="fillCombineFromSheetRow(opt.idx)"
                                                        style="padding:4px 10px;border-radius:8px;font-size:11px;font-weight:800;cursor:pointer;transition:all .15s;"
                                                        :style="combineModal.matchedRowIndex === opt.idx ? 'background:linear-gradient(135deg,#00449E,#0866D9);color:#FFFFFF;border:1.5px solid #003E8A;box-shadow:0 2px 6px rgba(8,102,217,0.25);' : 'background:#FFFFFF;color:#0B2863;border:1px solid #9DC0EC;'"
                                                        x-text="'Tok #' + (opt.row.token_number || '-') + ' • Rs. ' + fmt(opt.row.cheque_amount)">
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                </template>

                                <div>
                                    <label class="chq-label" style="margin-bottom:3px;">Token / Payment No. <span style="color:#DC2626;">*</span></label>
                                    <div style="display:flex;gap:6px;">
                                        <input type="text"
                                               x-model="combineModal.tokenNumber"
                                               @keydown.enter.prevent="lookupAgprTokenForCombine()"
                                               placeholder="e.g. 010548"
                                               class="chq-input"
                                               style="flex:1;height:35px;font-weight:700;">
                                        <button type="button"
                                                @click="lookupAgprTokenForCombine()"
                                                :disabled="combineModal.searchingToken"
                                                class="chq-btn chq-btn-blue"
                                                style="height:35px;padding:0 13px;border-radius:8px;"
                                                title="Search Token # in Records">
                                            <i class="fa-solid" :class="combineModal.searchingToken ? 'fa-spinner fa-spin' : 'fa-magnifying-glass'"></i>
                                            <span style="font-size:11.5px;">Find</span>
                                        </button>
                                    </div>
                                    <div x-show="combineModal.lookupMessage" x-text="combineModal.lookupMessage"
                                         style="font-size:11px;font-weight:700;color:#0866D9;margin-top:4px;"></div>
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px;">
                                    <div>
                                        <label class="chq-label" style="margin-bottom:3px;">Cheque Date <span style="color:#DC2626;">*</span></label>
                                        <input type="date" x-model="combineModal.paymentDate" class="chq-input" style="height:35px;font-size:12px;">
                                    </div>
                                    <div>
                                        <label class="chq-label" style="margin-bottom:3px;">Document / Cheque #</label>
                                        <input type="text" x-model="combineModal.documentNumber" placeholder="Auto or Doc #" class="chq-input" style="height:35px;font-size:12px;">
                                    </div>
                                </div>

                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:9px;">
                                    <div>
                                        <label class="chq-label" style="margin-bottom:3px;">Cheque Amount <span style="color:#DC2626;">*</span></label>
                                        <input type="number" step="1" min="0" x-model.number="combineModal.actualAmount" class="chq-input" style="height:35px;font-weight:800;">
                                    </div>
                                    <div>
                                        <label class="chq-label" style="margin-bottom:3px;">Tax Formula Mode</label>
                                        <select x-model="combineModal.taxMode" class="chq-input" style="height:35px;font-size:11.5px;padding:0 8px;">
                                            <option value="without_tax">No Tax / POL</option>
                                            <option value="gst_18_20">18% GST (20%)</option>
                                            <option value="gst_18_80">18% GST (80%)</option>
                                            <option value="gst_18_100">18% GST (100%)</option>
                                            <option value="sst_15_20">15% SST (20%)</option>
                                            <option value="sst_15_80">15% SST (80%)</option>
                                            <option value="sst_15_100">15% SST (100%)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Verification Strip -->
                    <div style="padding:11px 14px;background:#FFFFFF;border:1.5px solid #9DC0EC;border-radius:12px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;box-shadow:0 2px 8px rgba(8,102,217,0.06);">
                        <div style="display:inline-flex;align-items:center;gap:7px;padding:6px 12px;border-radius:9999px;font-size:12px;font-weight:800;"
                             :style="combineDifferenceInfo.mismatch ? 'background:#FEE2E2;border:1px solid #F87171;color:#991B1B;' : (combineDifferenceInfo.matched ? 'background:#DCFCE7;border:1px solid #86EFAC;color:#15803D;' : 'background:#FEF9C3;border:1px solid #FDE047;color:#854D0E;')">
                            <i class="fa-solid" :class="combineDifferenceInfo.mismatch ? 'fa-circle-xmark' : (combineDifferenceInfo.matched ? 'fa-circle-check' : 'fa-scale-balanced')"></i>
                            <span x-text="combineDifferenceInfo.label"></span>
                        </div>

                        <div style="display:flex;align-items:center;gap:8px;">
                            <button type="button" @click="closeCombineModal()" class="chq-btn chq-btn-light" style="padding:8px 16px;">
                                Cancel
                            </button>
                            <button type="button"
                                    @click="confirmCombinedPayment()"
                                    :disabled="combineHasHeadMismatch"
                                    class="chq-btn chq-btn-green"
                                    style="padding:8px 18px;"
                                    :style="combineHasHeadMismatch ? 'opacity:0.5;cursor:not-allowed;filter:grayscale(0.35);' : ''">
                                <i class="fa-solid fa-check-double"></i>
                                <span>Confirm Combined Payment</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>
