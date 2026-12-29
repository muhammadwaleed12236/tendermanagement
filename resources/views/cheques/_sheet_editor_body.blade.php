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
        gap: 10px;
    }
    .chq-excel-actions-row {
        display: grid;
        grid-template-columns: repeat(1, minmax(0, 1fr));
        gap: 8px;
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
        .chq-excel-actions-row { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (min-width: 1120px) {
        .chq-top2-compact { grid-template-columns: minmax(0, 1.75fr) minmax(0, 0.95fr); }
        .chq-basic-fields-row { grid-template-columns: 0.9fr 118px 1.65fr 0.9fr 1.05fr; }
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
        background: linear-gradient(90deg, #0052B4 0%, #0866D9 100%);
        color: #FFFFFF;
        border-color: #0052B4;
        box-shadow: 0 3px 10px rgba(8, 102, 217, 0.25);
    }
</style>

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
        cashAdvanceAmount: {{ (float) old('cash_advance_amount', $batch->cash_advance_amount ?? 0) }},
        cashAdvanceDate: '{{ old('cash_advance_date', isset($batch) && $batch->cash_advance_date ? $batch->cash_advance_date->format('Y-m-d') : '') }}',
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

    <!-- AGPR Pending Department Queue Quick-Load Strip -->
    @if(!empty($agprDeptGroups))
        <div class="chq-section-card is-purple" style="box-shadow:0 2px 10px rgba(124,58,237,0.08);">
            <div class="chq-section-bar-purple" style="min-height:40px;">
                <div class="chq-tab-wrap">
                    <div class="chq-tab-pill is-purple" style="padding:6px 14px;font-size:12.5px;">
                        <span class="chq-tab-ico"><i class="fa-solid fa-layer-group"></i></span>
                        <span>AGPR Imported Departments Queue (Click to Auto-Load Cheques &amp; Match Bills)</span>
                    </div>
                    <svg width="24" height="40" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                        <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#7C3AED" />
                    </svg>
                </div>
                <span style="font-size:11px;font-weight:800;color:#5B21B6;background:#EDE9FE;border:1px solid #C4B5FD;padding:3px 10px;border-radius:9999px;">
                    {{ count($agprDeptGroups) }} Ready Department(s)
                </span>
            </div>
            <div class="chq-card-body" style="padding:10px 14px;display:flex;flex-wrap:wrap;gap:8px;">
                @foreach($agprDeptGroups as $grp)
                    <button type="button"
                            @click="selectAgprQueueDepartment({{ $grp['department_id'] ? (int)$grp['department_id'] : 'null' }}, @js($grp['cost_center']), @js($grp['department_name']))"
                            class="chq-agpr-dept-pill"
                            :class="(String(departmentId) === '{{ $grp['department_id'] ?? '' }}' && ('{{ $grp['department_id'] ?? '' }}' !== '' || normalizeCc(costCenter) === normalizeCc(@js($grp['cost_center'])))) ? 'is-selected' : ''">
                        <span style="padding:1px 6px;border-radius:5px;background:rgba(15,23,42,0.12);font-size:10.5px;">{{ $grp['cost_center'] }}</span>
                        <span>{{ $grp['department_name'] }}</span>
                        <span style="padding:1px 7px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-size:10.5px;">{{ $grp['cheques_count'] }} Chq</span>
                        <span style="opacity:0.85;">Rs. {{ number_format($grp['total_cheque_amount'], 0) }}</span>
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
                                    <input type="text" name="batch_no" value="{{ $activeBatchNo }}" readonly class="chq-input" style="background:#f1f5f9;font-weight:800;color:#0a3678;padding-right:26px;cursor:not-allowed;">
                                    <i class="fa-solid fa-lock" style="position:absolute;right:9px;top:11px;color:#64748b;font-size:12px;"></i>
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

            <!-- Panel 2: Excel Import & Auto-Reconciliation -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico" style="font-weight:900;">2</span>
                            <span>Excel &amp; AGPR Match</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                    <span style="font-size:11px;font-weight:800;color:#0B2863;" x-text="'S1: ' + sheet1.length + ' | S2: ' + sheet2.length"></span>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:center;gap:8px;flex:1;">
                    <div class="chq-excel-actions-row">
                        <label class="chq-btn chq-btn-green" style="padding:7px 10px;font-size:11.5px;justify-content:center;margin:0;text-align:center;white-space:nowrap;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span x-text="importingSheet1 ? 'Reading S1...' : 'Import Dept Copy (S1)'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'department_copy')">
                        </label>

                        <label class="chq-btn chq-btn-blue" style="padding:7px 10px;font-size:11.5px;justify-content:center;margin:0;text-align:center;white-space:nowrap;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span x-text="importingSheet2 ? 'Reading S2...' : 'Import Office Record (S2)'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'office_record')">
                        </label>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1.35fr;gap:8px;">
                        <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-agpr-import-modal'))" class="chq-btn chq-btn-purple" style="padding:7px 8px;font-size:11px;justify-content:center;">
                            <i class="fa-solid fa-file-import"></i>
                            <span>Bulk AGPR Paste</span>
                        </button>
                        <button type="button" @click="loadDepartmentReconciliation(true)" :disabled="reconciling" class="chq-btn chq-btn-navy" style="padding:7px 8px;font-size:11px;justify-content:center;">
                            <i class="fa-solid fa-wand-magic-sparkles"></i>
                            <span x-text="reconciling ? 'Matching...' : 'Auto-Match AGPR & Bills'"></span>
                        </button>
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
                            <span>Department Bill vs AGPR Cheque Reconciliation</span>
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
                        <a :href="pendingBillsReportUrl" target="_blank" class="chq-btn chq-btn-red" style="padding:4px 10px;font-size:11px;">
                            <i class="fa-solid fa-file-export"></i> Pending Bills Report (Send to Company)
                        </a>
                    </div>
                </div>

                <div x-show="showBillsPanel" class="chq-card-body" style="padding:12px 14px;background:#F8FBFF;">
                    <div style="font-size:11.5px;font-weight:700;color:#475569;margin-bottom:8px;">
                        Note: Pending Bills are shown here for tracking &amp; company notice only &mdash; they are <strong>excluded</strong> from Sheet-1 (Department Copy) and Sheet-2 (Office Record) print/Excel reports.
                    </div>
                    <div class="tr-table-wrap" style="max-height:240px;overflow:auto;">
                        <table class="chq-table-navy" style="font-size:11.5px;">
                            <thead>
                                <tr>
                                    <th style="width:52px;">Sr. No.</th>
                                    <th>Bill #</th>
                                    <th>Company Name</th>
                                    <th>Tax Type</th>
                                    <th>Cheque Amount</th>
                                    <th>Bill Amount</th>
                                    <th>Expected Cheque (18% GST)</th>
                                    <th>Expected Cheque (15% SST)</th>
                                    <th>Matched Token #</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(b, bIdx) in billsStatus" :key="b.id">
                                    <tr :style="b.reconcile_status === 'pending' ? 'background:#FFF1F2;' : 'background:#F0FDF4;'">
                                        <td x-text="String(bIdx + 1).padStart(2, '0')"></td>
                                        <td style="font-weight:800;color:#0866D9;" x-text="b.bill_number"></td>
                                        <td style="font-weight:700;" x-text="b.company_name"></td>
                                        <td x-text="String(b.tax_type || '').toUpperCase() + (b.gst_rate > 0 ? ' (' + b.gst_rate + '%)' : '')"></td>
                                        <td style="font-weight:800;color:#0B2863;" x-text="(b.matched_cheque_amount !== null && b.matched_cheque_amount !== undefined) ? ('Rs. ' + fmt(b.matched_cheque_amount)) : '-'"></td>
                                        <td style="font-weight:800;" x-text="'Rs. ' + fmt(b.bill_amount)"></td>
                                        <td x-text="'Rs. ' + fmt(b.expected_cheque_gst18)"></td>
                                        <td x-text="'Rs. ' + fmt(b.expected_cheque_sst20)"></td>
                                        <td style="font-family:monospace;font-weight:800;" x-text="b.matched_token_number ? b.matched_token_number : '-'"></td>
                                        <td>
                                            <span x-show="b.reconcile_status === 'matched'" style="padding:2px 8px;border-radius:9999px;background:#DCFCE7;color:#15803D;font-weight:800;font-size:10.5px;">Matched ✓</span>
                                            <span x-show="b.reconcile_status === 'cleared'" style="padding:2px 8px;border-radius:9999px;background:#DBEAFE;color:#1D4ED8;font-weight:800;font-size:10.5px;">Cleared ✓</span>
                                            <span x-show="b.reconcile_status === 'pending'" style="padding:2px 8px;border-radius:9999px;background:#FEE2E2;color:#B91C1C;font-weight:800;font-size:10.5px;">Pending Cheque</span>
                                        </td>
                                    </tr>
                                </template>
                                <template x-if="!billsStatus || billsStatus.length === 0">
                                    <tr>
                                        <td colspan="10" style="padding:18px;color:#64748b;font-weight:600;">No bills found in Bills Registry for this Department / Cost Centre.</td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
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

                <!-- Header Bar Action Buttons -->
                <div style="display:inline-flex;flex-wrap:nowrap;align-items:center;gap:7px;flex-shrink:0;">
                    <button type="button" @click="addRow(activeSheetView === 'office_record' ? 'office_record' : 'department_copy')" class="chq-btn chq-btn-blue" style="padding:5px 11px;font-size:11.5px;white-space:nowrap;">
                        <i class="fa-solid fa-plus"></i> Add Row
                    </button>
                    <button type="button" @click="syncSheet2FromSheet1()" class="chq-btn chq-btn-purple" style="padding:5px 11px;font-size:11.5px;white-space:nowrap;">
                        <i class="fa-solid fa-arrows-rotate"></i> Sync S1 &rarr; S2
                    </button>
                    <button type="button" @click="clearActiveSheet()" class="chq-btn chq-btn-gray" style="padding:5px 11px;font-size:11.5px;white-space:nowrap;">
                        <i class="fa-solid fa-eraser"></i> Clear All
                    </button>
                </div>
            </div>

            <!-- Fixed Rounded Switcher Tabs (Fixes Screenshot 2 Inline :style Overlap!) -->
            <div class="chq-sheet-switch-bar">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="activeSheetView='combined'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'combined' ? 'is-active-blue' : ''">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Combined View (Sheet-1 + Sheet-2)</span>
                    </button>

                    <button type="button" @click="activeSheetView='department_copy'; activeSheet='department_copy'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'department_copy' ? 'is-active-green' : ''">
                        <i class="fa-solid fa-file-lines"></i>
                        <span>Department Copy (Sheet-1)</span>
                        <span class="chq-sheet-switch-badge" x-text="sheet1.length"></span>
                    </button>

                    <button type="button" @click="activeSheetView='office_record'; activeSheet='office_record'"
                            class="chq-sheet-switch-btn"
                            :class="activeSheetView === 'office_record' ? 'is-active-purple' : ''">
                        <i class="fa-solid fa-folder-open"></i>
                        <span>Office Record (Sheet-2)</span>
                        <span class="chq-sheet-switch-badge" x-text="sheet2.length"></span>
                    </button>
                </div>

                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;">
                    <label style="display:inline-flex;align-items:center;gap:6px;padding:5px 11px;border-radius:9px;background:#FFFFFF;border:1.5px solid #93C5FD;font-size:11.5px;font-weight:800;color:#0B2863;cursor:pointer;">
                        <input type="checkbox" x-model="showAgprSplit" style="width:14px;height:14px;accent-color:#0866D9;">
                        <span>Show AGPR Verification Split (Q:AE)</span>
                    </label>
                    @if($isEdit)
                        <span style="padding:5px 12px;border-radius:9999px;background:#e0f2fe;border:1px solid #bae6fd;color:#0369a1;font-size:12px;font-weight:800;">
                            Batch No.: {{ $activeBatchNo }}
                        </span>
                    @endif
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
                        <button type="button" @click="addRow('department_copy')" class="chq-btn chq-btn-green" style="padding:5px 11px;font-size:11.5px;">
                            + Add Sheet-1 Row
                        </button>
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
                                            <th style="min-width:86px;background:#0F766E;">AGPR GST<br>(20%/80%/100%)</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:82px;background:#0F766E;">GST Diff</th>
                                        </template>
                                        <template x-if="showAgprSplit">
                                            <th style="min-width:86px;background:#0F766E;">AGPR SST<br>(20%/80%/100%)</th>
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
                                        <tr>
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input :id="'chq-row-company-department_copy-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input" style="font-family:monospace;"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;font-family:monospace;"></td>
                                            <td><input type="date" x-model="row.cheque_date" class="chq-grid-input"></td>
                                            <td>
                                                <div style="display:flex;flex-direction:column;gap:3px;">
                                                    <select x-model="row.tax_mode" @change="recalcFromFormula(row)" class="chq-grid-input" style="font-size:11px;padding:3px;">
                                                        <option value="without_tax">No Tax / POL</option>
                                                        <option value="gst_18_20">18% GST (20% AGPR)</option>
                                                        <option value="gst_18_80">18% GST (80% AGPR)</option>
                                                        <option value="gst_18_100">18% GST (100% AGPR)</option>
                                                        <option value="sst_15_20">15% SST (20% AGPR)</option>
                                                        <option value="sst_15_80">15% SST (80% AGPR)</option>
                                                        <option value="sst_15_100">15% SST (100% AGPR)</option>
                                                    </select>
                                                    <select x-model="row.bill_id" @change="onRowBillLinkChange(row)" class="chq-grid-input" style="font-size:10.5px;padding:2px 4px;background:#EFF6FF;color:#0866D9;font-weight:800;">
                                                        <option value="">-- Link Bill (Manual) --</option>
                                                        <template x-for="b in billsStatus" :key="b.id">
                                                            <option :value="b.id" :selected="String(row.bill_id) === String(b.id)" x-text="b.bill_number + ' - ' + b.company_name + ' (' + fmt(b.bill_amount) + ')'"></option>
                                                        </template>
                                                    </select>
                                                </div>
                                            </td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.cheque_amount" @input="recalcFromFormula(row)" class="chq-grid-input" style="text-align:right;font-weight:800;"></td>
                                            <td><input type="number" step="1" min="0" x-model.number="row.bill_amount" @input="recalcFromFormula(row)" class="chq-grid-input" style="text-align:right;font-weight:800;background:#F0FDF4;border-color:#86EFAC;"></td>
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
                    <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#F5F3FF 0%,#F8FAFC 100%);">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#5B21B6;">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Office Record (Sheet-2) &mdash; Profit &amp; Commission Ledger</span>
                            <span style="padding:2px 9px;border-radius:9999px;background:#EDE9FE;border:1px solid #C4B5FD;font-size:11px;" x-text="sheet2.length + ' Rows'"></span>
                        </div>
                        <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                            <label style="font-size:11px;font-weight:800;color:#475569;display:inline-flex;align-items:center;gap:4px;">
                                Other % <input type="number" step="0.1" x-model.number="defaultOtherRate" style="width:48px;" class="chq-grid-input">
                            </label>
                            <label style="font-size:11px;font-weight:800;color:#475569;display:inline-flex;align-items:center;gap:4px;">
                                Vendor % <input type="number" step="0.1" x-model.number="defaultVendorRate" style="width:48px;" class="chq-grid-input">
                            </label>
                            <label style="font-size:11px;font-weight:800;color:#475569;display:inline-flex;align-items:center;gap:4px;">
                                AO % <input type="number" step="0.1" x-model.number="defaultAoRate" style="width:48px;" class="chq-grid-input">
                            </label>
                            <button type="button" @click="applyOfficeRatesAll()" class="chq-btn chq-btn-blue" style="padding:4px 10px;font-size:11px;">
                                Apply Rates
                            </button>
                            <button type="button" @click="addRow('office_record')" class="chq-btn chq-btn-purple" style="padding:5px 11px;font-size:11.5px;">
                                + Add Sheet-2 Row
                            </button>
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
                                        <th style="min-width:78px;">AO %</th>
                                        <th style="min-width:108px;">Vendor Total<br>Profit</th>
                                        <th style="width:76px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in sheet2" :key="'s2-' + idx">
                                        <tr>
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input type="text" x-model="row.cost_center" class="chq-grid-input" style="font-weight:800;text-transform:uppercase;"></td>
                                            <td><input type="text" x-model="row.department_name" class="chq-grid-input"></td>
                                            <td><input :id="'chq-row-company-office_record-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input" style="font-family:monospace;"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;font-family:monospace;"></td>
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
                                        <tr><td colspan="16" style="padding:20px;color:#94a3b8;font-weight:600;">No entries in Office Record (Sheet-2). Click "Sync S1 &rarr; S2" or "+ Add Row".</td></tr>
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
                        <div style="padding:10px 8px;border-radius:10px;background:#eff6ff;border:1.5px solid #bfdbfe;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#1d4ed8;">Total Cheques</div>
                            <div style="font-size:17px;font-weight:900;color:#0f172a;margin-top:4px;" x-text="String(deptSummary.count).padStart(2, '0')"></div>
                        </div>
                        <div style="padding:10px 8px;border-radius:10px;background:#ecfdf5;border:1.5px solid #a7f3d0;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#047857;">Total Bill (S1)</div>
                            <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                        </div>
                        <div style="padding:10px 8px;border-radius:10px;background:#fff1f2;border:1.5px solid #fecdd3;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#be123c;">Total Deduction</div>
                            <div style="font-size:13px;font-weight:900;color:#be123c;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                        </div>
                        <div style="padding:10px 8px;border-radius:10px;background:#f0fdfa;border:1.5px solid #99f6e4;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#0f766e;">Net Payable Dept</div>
                            <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                        </div>
                        <div style="padding:10px 8px;border-radius:10px;background:#fefce8;border:1.5px solid #fde047;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#854d0e;">Office Profit (S2)</div>
                            <div style="font-size:13px;font-weight:900;color:#713f12;margin-top:6px;">Rs. <span x-text="fmt(sheet2Totals.vendor_profit)"></span></div>
                        </div>
                        <div style="padding:10px 8px;border-radius:10px;background:#f5f3ff;border:1.5px solid #ddd6fe;text-align:center;">
                            <div style="font-size:11px;font-weight:700;color:#6d28d9;">Final Balance</div>
                            <div style="font-size:13px;font-weight:900;margin-top:6px;" :style="deptSummary.finalBalance < 0 ? 'color:#dc2626;' : 'color:#15803d;'">Rs. <span x-text="fmt(deptSummary.finalBalance)"></span></div>
                        </div>
                    </div>

                    <!-- Excel Settlement Inputs (Online / Previous O/S / Cash Advance / Paid Amount) -->
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(160px,1fr));gap:10px;padding:10px;background:#F8FBFF;border:1px solid #BFDBFE;border-radius:10px;">
                        <div>
                            <label class="chq-label">Online Fee / Chq (Rs.)</label>
                            <input type="number" step="0.01" name="online_fee_per_cheque" x-model.number="onlineFeePerCheque" class="chq-input">
                        </div>
                        <div>
                            <label class="chq-label">Previous O/S (Rs.)</label>
                            <div style="display:flex;gap:4px;">
                                <input type="number" step="0.01" name="previous_os_amount" x-model.number="previousOsAmount" class="chq-input" style="flex:1;">
                                <input type="date" name="previous_os_date" x-model="previousOsDate" class="chq-input" style="width:116px;">
                            </div>
                        </div>
                        <div>
                            <label class="chq-label">Cash Advance (Rs.)</label>
                            <div style="display:flex;gap:4px;">
                                <input type="number" step="0.01" name="cash_advance_amount" x-model.number="cashAdvanceAmount" class="chq-input" style="flex:1;">
                                <input type="date" name="cash_advance_date" x-model="cashAdvanceDate" class="chq-input" style="width:116px;">
                            </div>
                        </div>
                        <div>
                            <label class="chq-label">Paid Amount (Rs.)</label>
                            <div style="display:flex;gap:4px;">
                                <input type="number" step="0.01" name="paid_amount" x-model.number="paidAmount" class="chq-input" style="flex:1;">
                                <input type="date" name="paid_amount_date" x-model="paidAmountDate" class="chq-input" style="width:116px;">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Advance Payment (Auto from Module) — Purple Header -->
            <div class="chq-section-card is-purple">
                <div class="chq-section-bar-purple">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-purple">
                            <span class="chq-tab-ico"><i class="fa-solid fa-wallet"></i></span>
                            <span>Advance Payment (Auto from Module)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#7C3AED" />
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
                    <div style="margin-top:10px;padding:10px 12px;border-radius:10px;border:1.5px solid #DDD6FE;background:#FAF5FF;display:flex;flex-direction:column;gap:6px;">
                        <label style="display:flex;align-items:flex-start;gap:8px;cursor:pointer;font-size:12px;font-weight:800;color:#4C1D95;">
                            <input type="checkbox" x-model="settleAdvance" style="margin-top:2px;width:15px;height:15px;accent-color:#7C3AED;cursor:pointer;">
                            <span>
                                Auto-close Open Advance in Ledger via this Batch ({{ $batch->batch_no ?? $nextBatchNo }})
                            </span>
                        </label>
                        <div style="font-size:11px;font-weight:600;color:#5B21B6;line-height:1.4;padding-left:23px;">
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

        <!-- Centered Action Buttons Row -->
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px;padding:4px 0;">
            <button type="button" @click="submitForm('{{ $isEdit ? 'update' : 'save' }}')" class="chq-btn chq-btn-green" style="padding:10px 26px;font-size:13.5px;">
                <i class="fa-solid fa-floppy-disk"></i>
                <span>{{ $isEdit ? 'Update Entry' : 'Save Entry' }}</span>
            </button>
            <button type="button" @click="submitForm('{{ $isEdit ? 'update_new' : 'save_new' }}')" class="chq-btn chq-btn-blue" style="padding:10px 22px;font-size:13.5px;">
                <i class="fa-solid fa-plus"></i>
                <span>{{ $isEdit ? 'Update & New Batch' : 'Save & New Batch' }}</span>
            </button>
            <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-red" style="padding:10px 26px;font-size:13.5px;">
                <i class="fa-solid fa-xmark"></i>
                <span>Cancel</span>
            </a>
        </div>
    </form>
</div>
