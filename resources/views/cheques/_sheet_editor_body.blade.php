@php
    $departmentsMap = $departments->mapWithKeys(fn($d) => [
        (string) $d->id => [
            'name' => $d->name,
            'cost_center' => strtoupper(trim((string) ($d->code ?: $d->cost_center_description ?: ''))),
        ]
    ])->toArray();

    $costCenterOptions = $departments
        ->map(fn($d) => strtoupper(trim((string) ($d->code ?: $d->cost_center_description ?: ''))))
        ->filter()
        ->unique()
        ->values();

    $costCenterToDeptId = [];
    foreach ($departments as $d) {
        $ccCode = strtoupper(trim((string) ($d->code ?: '')));
        if ($ccCode !== '' && !isset($costCenterToDeptId[$ccCode])) {
            $costCenterToDeptId[$ccCode] = (string) $d->id;
        }
        $ccDesc = trim((string) ($d->cost_center_description ?: ''));
        if ($ccDesc !== '' && !isset($costCenterToDeptId[strtoupper($ccDesc)])) {
            $costCenterToDeptId[strtoupper($ccDesc)] = (string) $d->id;
        }
    }

    $defaultComp = $companies->first()?->company_name ?? 'Al-Madina Enterprises';
    $activeBatchNo = $isEdit ? ($batch->batch_no ?? '') : ($nextBatchNo ?? '');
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
        .chq-basic-fields-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .chq-excel-actions-row {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (min-width: 1120px) {
        .chq-top2-compact {
            grid-template-columns: minmax(0, 1.75fr) minmax(0, 0.9fr);
        }
        .chq-basic-fields-row {
            grid-template-columns: 0.9fr 118px 1.65fr 0.9fr 1.05fr;
        }
        .chq-edit-bottom-split {
            grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
        }
        .chq-proc-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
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
        padding: 8px 14px;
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
</style>

<div x-data="chequeBatchEditor({
        isEdit: {{ $isEdit ? 'true' : 'false' }},
        departmentId: '{{ old('department_id', $batch->department_id ?? '') }}',
        costCenter: @js(old('cost_center', $batch->cost_center ?? '')),
        departmentName: @js(old('department_name', $batch->department_name ?? '')),
        entryDate: '{{ old('entry_date', isset($batch) && $batch->entry_date ? $batch->entry_date->format('Y-m-d') : date('Y-m-d')) }}',
        remarks: @js(old('remarks', $batch->remarks ?? '')),
        sheet1: @js($sheet1Items ?? []),
        sheet2: @js($sheet2Items ?? []),
        advanceData: @js($advanceData),
        departmentsMap: @js($departmentsMap),
        costCenterToDeptId: @js($costCenterToDeptId),
        defaultCompany: @js($defaultComp)
    })" style="display:flex;flex-direction:column;gap:14px;">

    <!-- Excel Import Feedback Banner -->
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

    <form x-ref="batchForm" method="POST" action="{{ $isEdit ? route('cheques.batch.update', $batch) : route('cheques.store') }}" style="display:flex;flex-direction:column;gap:14px;">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="action_mode" x-ref="actionModeInput" value="{{ $isEdit ? 'update' : 'save' }}">
        <input type="hidden" name="sheet1_items_json" x-ref="sheet1Input">
        <input type="hidden" name="sheet2_items_json" x-ref="sheet2Input">
        <input type="hidden" name="department_name" x-model="departmentName">

        <!-- COMPACT SINGLE-LINE TOP ROW: 1 Basic Details | 2 Excel Import & Template -->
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
                            <label class="chq-label">{{ $isEdit ? 'Batch No. *' : 'Batch No. *' }}</label>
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

                        <!-- Cost Centre * (Compact XX-0000 Width + Auto-Sync) -->
                        <div>
                            <label class="chq-label">Cost Centre <span class="text-red-600">*</span></label>
                            <input type="text"
                                   name="cost_center"
                                   list="chq-cost-centers-list"
                                   x-model="costCenter"
                                   @input="onCostCenterChange()"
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
                            <select name="department_id" x-model="departmentId" @change="onDepartmentChange()" required class="chq-input">
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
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

            <!-- Panel 2: Excel Import / Template (Inline Single Line) -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-blue">
                            <span class="chq-tab-ico" style="font-weight:900;">2</span>
                            <span>{{ $isEdit ? 'Excel Update (Optional)' : 'Excel Import' }}</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                        </svg>
                    </div>
                    <span style="font-size:11px;font-weight:800;color:#0B2863;" x-text="'S1: ' + sheet1.length + ' | S2: ' + sheet2.length"></span>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:center;flex:1;">
                    <div class="chq-excel-actions-row">
                        <label class="chq-btn chq-btn-green" style="padding:8px 10px;font-size:11.5px;justify-content:center;margin:0;text-align:center;white-space:nowrap;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span x-text="importingSheet1 ? 'Reading S1...' : 'Import Dept Copy (S1)'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'department_copy')">
                        </label>

                        <label class="chq-btn chq-btn-blue" style="padding:8px 10px;font-size:11.5px;justify-content:center;margin:0;text-align:center;white-space:nowrap;">
                            <i class="fa-solid fa-file-excel"></i>
                            <span x-text="importingSheet2 ? 'Reading S2...' : 'Import Office Record (S2)'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'office_record')">
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: TWO-SHEET INTERACTIVE TABLES (SEPARATED SHEETS + HEADER TOOLBAR BUTTONS) -->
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

                <!-- Moved Action Buttons into Section 3 Header Bar -->
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;padding:4px 0;">
                    <button type="button" @click="addRow(activeSheetView === 'office_record' ? 'office_record' : 'department_copy')" class="chq-btn chq-btn-blue" style="padding:6px 12px;font-size:12px;">
                        <i class="fa-solid fa-plus"></i> Add Row
                    </button>
                    <label class="chq-btn chq-btn-purple" style="margin:0;padding:6px 12px;font-size:12px;">
                        <i class="fa-solid fa-file-import"></i>
                        <span>Import More Rows</span>
                        <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, activeSheetView === 'office_record' ? 'office_record' : 'department_copy')">
                    </label>
                    <button type="button" @click="clearActiveSheet()" class="chq-btn chq-btn-gray" style="padding:6px 12px;font-size:12px;">
                        <i class="fa-solid fa-eraser"></i> Clear All
                    </button>
                </div>
            </div>

            <!-- Sub-bar: Combined / Individual View Switcher -->
            <div style="background:#f8fbff;border-bottom:1.5px solid #cbd5e1;padding:9px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="activeSheetView='combined'"
                        :style="activeSheetView==='combined' ? 'background:#0866D9;color:#ffffff;border-color:#0052B4;' : 'background:#ffffff;color:#0B2863;border-color:#9DC0EC;'"
                        style="padding:6px 13px;border-radius:8px;border:1.5px solid;font-size:12px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-solid fa-layer-group"></i>
                        <span>Combined View (Sheet-1 + Sheet-2)</span>
                    </button>

                    <button type="button" @click="activeSheetView='department_copy'; activeSheet='department_copy'"
                        :style="activeSheetView==='department_copy' ? 'background:#16a34a;color:#ffffff;border-color:#15803d;' : 'background:#ffffff;color:#065f46;border-color:#86efac;'"
                        style="padding:6px 13px;border-radius:8px;border:1.5px solid;font-size:12px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Department Copy (Sheet-1)</span>
                        <span style="padding:1px 7px;border-radius:9999px;font-size:11px;background:rgba(0,0,0,0.14);" x-text="sheet1.length"></span>
                    </button>

                    <button type="button" @click="activeSheetView='office_record'; activeSheet='office_record'"
                        :style="activeSheetView==='office_record' ? 'background:#0d62d9;color:#ffffff;border-color:#1e40af;' : 'background:#ffffff;color:#1e40af;border-color:#93c5fd;'"
                        style="padding:6px 13px;border-radius:8px;border:1.5px solid;font-size:12px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <i class="fa-regular fa-folder-open"></i>
                        <span>Office Record (Sheet-2)</span>
                        <span style="padding:1px 7px;border-radius:9999px;font-size:11px;background:rgba(0,0,0,0.14);" x-text="sheet2.length"></span>
                    </button>
                </div>

                @if($isEdit)
                    <span style="padding:5px 12px;border-radius:9999px;background:#e0f2fe;border:1px solid #bae6fd;color:#0369a1;font-size:12px;font-weight:800;">
                        Batch No.: {{ $activeBatchNo }}
                    </span>
                @endif
            </div>

            <div class="p-3.5" style="display:flex;flex-direction:column;gap:16px;">
                <!-- =========================================================
                     SHEET 1: DEPARTMENT COPY (SEPARATE TABLE)
                     ========================================================= -->
                <div class="chq-sheet-subcard" x-show="activeSheetView === 'combined' || activeSheetView === 'department_copy'">
                    <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#ECFDF5 0%,#F8FAFC 100%);">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#065F46;">
                            <i class="fa-solid fa-building-user"></i>
                            <span>Department Copy (Sheet-1)</span>
                            <span style="padding:1px 8px;border-radius:9999px;background:#DCFCE7;border:1px solid #86EFAC;font-size:11px;" x-text="sheet1.length + ' Rows'"></span>
                        </div>
                        <button type="button" @click="addRow('department_copy')" style="padding:4px 10px;border-radius:7px;background:#16A34A;color:#FFFFFF;border:none;font-size:11.5px;font-weight:700;cursor:pointer;">
                            + Add Sheet-1 Row
                        </button>
                    </div>
                    <div class="p-2.5">
                        <div class="tr-table-wrap">
                            <table class="chq-table-navy">
                                <thead>
                                    <tr>
                                        <th style="width:62px;white-space:nowrap;">Sr. No.</th>
                                        <th style="min-width:155px;white-space:nowrap;">Company Name *</th>
                                        <th style="min-width:90px;white-space:nowrap;">Token #</th>
                                        <th style="min-width:118px;white-space:nowrap;">Cheque / Doc #</th>
                                        <th style="min-width:118px;white-space:nowrap;">Cheque Date</th>
                                        <th style="min-width:98px;white-space:nowrap;">Cheque<br>Amount</th>
                                        <th style="min-width:98px;white-space:nowrap;">Bill<br>Amount</th>
                                        <th style="min-width:82px;white-space:nowrap;">18% GST</th>
                                        <th style="min-width:82px;white-space:nowrap;">5.5% I.Tax</th>
                                        <th style="min-width:82px;white-space:nowrap;">15% I.Tax</th>
                                        <th style="min-width:78px;white-space:nowrap;">15% SST</th>
                                        <th style="min-width:98px;white-space:nowrap;">Contractor<br>Comm.</th>
                                        <th style="min-width:100px;white-space:nowrap;">Total<br>Deduction</th>
                                        <th style="min-width:130px;white-space:nowrap;">Amount to be Paid<br>Department</th>
                                        <th style="width:80px;white-space:nowrap;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in sheet1" :key="'s1-' + idx">
                                        <tr>
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input :id="'chq-row-company-department_copy-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="date" x-model="row.cheque_date" class="chq-grid-input"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.cheque_amount" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.bill_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;font-weight:700;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.gst_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.itax_5_5_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.itax_15_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.sst_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.xyz_commission" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.total_deduction" class="chq-grid-input" style="text-align:right;font-weight:700;color:#be123c;background:#fff1f2;"></td>
                                            <td class="chq-net-cell">
                                                <input type="number" step="0.01" min="0" x-model.number="row.amount_to_paid_department" class="chq-grid-input" style="text-align:right;font-weight:900;color:#713f12;background:transparent;border-color:#f59e0b;">
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <button type="button" @click="focusRowInput(idx, 'department_copy')" title="Edit Row" class="tr-act-btn tr-act-edit">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>
                                                    <button type="button" @click="removeRow(idx, 'department_copy')" title="Delete Row" class="tr-act-btn tr-act-delete">
                                                        <i class="fa-regular fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="sheet1.length === 0">
                                        <tr><td colspan="15" style="padding:20px;color:#94a3b8;font-weight:600;">No entries in Department Copy (Sheet-1). Click "+ Add Row" above.</td></tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5">TOTAL (Department Copy &ndash; Sheet-1) (<span x-text="sheetTotals('department_copy').count"></span> Entries)</td>
                                        <td x-text="fmt(sheetTotals('department_copy').cheque_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').bill_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').gst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').itax_5_5_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').itax_15_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').sst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('department_copy').xyz_commission)"></td>
                                        <td style="color:#be123c;" x-text="fmt(sheetTotals('department_copy').total_deduction)"></td>
                                        <td class="chq-net-cell" x-text="fmt(sheetTotals('department_copy').amount_to_paid_department)"></td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- =========================================================
                     SHEET 2: OFFICE RECORD (SEPARATE TABLE)
                     ========================================================= -->
                <div class="chq-sheet-subcard" x-show="activeSheetView === 'combined' || activeSheetView === 'office_record'">
                    <div class="chq-sheet-subbar" style="background:linear-gradient(90deg,#EFF6FF 0%,#F8FAFC 100%);">
                        <div style="display:flex;align-items:center;gap:8px;font-size:13px;font-weight:800;color:#0052B4;">
                            <i class="fa-solid fa-folder-open"></i>
                            <span>Office Record (Sheet-2)</span>
                            <span style="padding:1px 8px;border-radius:9999px;background:#DBEAFE;border:1px solid #93C5FD;font-size:11px;" x-text="sheet2.length + ' Rows'"></span>
                        </div>
                        <button type="button" @click="addRow('office_record')" style="padding:4px 10px;border-radius:7px;background:#0866D9;color:#FFFFFF;border:none;font-size:11.5px;font-weight:700;cursor:pointer;">
                            + Add Sheet-2 Row
                        </button>
                    </div>
                    <div class="p-2.5">
                        <div class="tr-table-wrap">
                            <table class="chq-table-navy">
                                <thead>
                                    <tr>
                                        <th style="width:62px;white-space:nowrap;">Sr. No.</th>
                                        <th style="min-width:155px;white-space:nowrap;">Company Name *</th>
                                        <th style="min-width:90px;white-space:nowrap;">Token #</th>
                                        <th style="min-width:118px;white-space:nowrap;">Cheque / Doc #</th>
                                        <th style="min-width:118px;white-space:nowrap;">Cheque Date</th>
                                        <th style="min-width:98px;white-space:nowrap;">Cheque<br>Amount</th>
                                        <th style="min-width:98px;white-space:nowrap;">Bill<br>Amount</th>
                                        <th style="min-width:82px;white-space:nowrap;">18% GST</th>
                                        <th style="min-width:82px;white-space:nowrap;">5.5% I.Tax</th>
                                        <th style="min-width:82px;white-space:nowrap;">15% I.Tax</th>
                                        <th style="min-width:78px;white-space:nowrap;">15% SST</th>
                                        <th style="min-width:98px;white-space:nowrap;">Contractor<br>Comm.</th>
                                        <th style="min-width:100px;white-space:nowrap;">Total<br>Deduction</th>
                                        <th style="min-width:130px;white-space:nowrap;">Amount to be Paid<br>Department</th>
                                        <th style="width:80px;white-space:nowrap;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="(row, idx) in sheet2" :key="'s2-' + idx">
                                        <tr>
                                            <td style="font-weight:700;color:#475569;" x-text="String(idx + 1).padStart(2, '0')"></td>
                                            <td><input :id="'chq-row-company-office_record-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.token_number" class="chq-grid-input"></td>
                                            <td><input type="text" x-model="row.document_number" class="chq-grid-input" style="font-weight:700;"></td>
                                            <td><input type="date" x-model="row.cheque_date" class="chq-grid-input"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.cheque_amount" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.bill_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;font-weight:700;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.gst_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.itax_5_5_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.itax_15_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.sst_amount" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.xyz_commission" @input="recalcRow(row)" class="chq-grid-input" style="text-align:right;"></td>
                                            <td><input type="number" step="0.01" min="0" x-model.number="row.total_deduction" class="chq-grid-input" style="text-align:right;font-weight:700;color:#be123c;background:#fff1f2;"></td>
                                            <td class="chq-net-cell">
                                                <input type="number" step="0.01" min="0" x-model.number="row.amount_to_paid_department" class="chq-grid-input" style="text-align:right;font-weight:900;color:#713f12;background:transparent;border-color:#f59e0b;">
                                            </td>
                                            <td style="white-space:nowrap;">
                                                <div class="inline-flex items-center justify-center gap-1.5">
                                                    <button type="button" @click="focusRowInput(idx, 'office_record')" title="Edit Row" class="tr-act-btn tr-act-edit">
                                                        <i class="fa-solid fa-pen text-[11px]"></i>
                                                    </button>
                                                    <button type="button" @click="removeRow(idx, 'office_record')" title="Delete Row" class="tr-act-btn tr-act-delete">
                                                        <i class="fa-regular fa-trash-can text-[12px]"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                    <template x-if="sheet2.length === 0">
                                        <tr><td colspan="15" style="padding:20px;color:#94a3b8;font-weight:600;">No entries in Office Record (Sheet-2). Click "+ Add Row" above.</td></tr>
                                    </template>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="5">TOTAL (Office Record &ndash; Sheet-2) (<span x-text="sheetTotals('office_record').count"></span> Entries)</td>
                                        <td x-text="fmt(sheetTotals('office_record').cheque_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').bill_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').gst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').itax_5_5_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').itax_15_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').sst_amount)"></td>
                                        <td x-text="fmt(sheetTotals('office_record').xyz_commission)"></td>
                                        <td style="color:#be123c;" x-text="fmt(sheetTotals('office_record').total_deduction)"></td>
                                        <td class="chq-net-cell" x-text="fmt(sheetTotals('office_record').amount_to_paid_department)"></td>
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

        @if($isEdit)
            <!-- EDIT ENTRY BOTTOM SECTION: Payment Summary + Advance Payment (Auto from Module) -->
            <div class="chq-edit-bottom-split">
                <div class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico" style="font-weight:900;">4</span>
                                <span>Payment Summary (Department Copy)</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                    </div>
                    <div class="chq-card-body">
                        <div class="chq-kpi-grid-6">
                            <div style="padding:10px 8px;border-radius:10px;background:#eff6ff;border:1.5px solid #bfdbfe;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#1d4ed8;">Total Cheques</div>
                                <div style="font-size:18px;font-weight:900;color:#0f172a;margin-top:4px;" x-text="String(deptSummary.count).padStart(2, '0')"></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:10px;background:#ecfdf5;border:1.5px solid #a7f3d0;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#047857;">Total Bill</div>
                                <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:10px;background:#fff1f2;border:1.5px solid #fecdd3;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#be123c;">Total Deduction</div>
                                <div style="font-size:13px;font-weight:900;color:#be123c;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:10px;background:#f0fdfa;border:1.5px solid #99f6e4;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#0f766e;">Online Pay</div>
                                <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.online)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:10px;background:#fefce8;border:1.5px solid #fde047;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#854d0e;">Net Payable</div>
                                <div style="font-size:13px;font-weight:900;color:#713f12;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:10px;background:#f5f3ff;border:1.5px solid #ddd6fe;text-align:center;">
                                <div style="font-size:11px;font-weight:700;color:#6d28d9;">Balance</div>
                                <div style="font-size:13px;font-weight:900;margin-top:6px;" :style="deptSummary.balance < 0 ? 'color:#dc2626;' : 'color:#15803d;'">Rs. <span x-text="fmt(deptSummary.balance)"></span></div>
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
                        <div class="tr-table-wrap">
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
                    </div>
                </div>
            </div>
        @else
            <!-- CREATE ENTRY: SECTION 4 PAYMENT SUMMARY + CONTRACTOR COMMISSION LOGIC & USAGE -->
            <div class="chq-edit-bottom-split">
                <div class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-blue">
                                <span class="chq-tab-ico" style="font-weight:900;">4</span>
                                <span>Payment Summary (Department Copy &amp; Office Record)</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#0866D9" />
                            </svg>
                        </div>
                    </div>
                    <div class="chq-card-body">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div style="padding:12px;border-radius:10px;background:#EFF6FF;border:1.5px solid #BFDBFE;text-align:center;">
                                <div style="font-size:12px;font-weight:700;color:#1D4ED8;">Total Bill Amount (S1)</div>
                                <div style="font-size:17px;font-weight:900;color:#0B2863;margin-top:4px;">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                            </div>
                            <div style="padding:12px;border-radius:10px;background:#FFF1F2;border:1.5px solid #FECDD3;text-align:center;">
                                <div style="font-size:12px;font-weight:700;color:#BE123C;">Total Deduction (S1)</div>
                                <div style="font-size:17px;font-weight:900;color:#BE123C;margin-top:4px;">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                            </div>
                            <div style="padding:12px;border-radius:10px;background:#ECFDF5;border:1.5px solid #A7F3D0;text-align:center;">
                                <div style="font-size:12px;font-weight:700;color:#047857;">Net Payable (Department)</div>
                                <div style="font-size:17px;font-weight:900;color:#065F46;margin-top:4px;">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="chq-section-card">
                    <div class="chq-section-bar">
                        <div class="chq-tab-wrap">
                            <div class="chq-tab-pill is-navy">
                                <span class="chq-tab-ico"><i class="fa-solid fa-gear"></i></span>
                                <span>Contractor Commission &ndash; Logic &amp; Usage</span>
                            </div>
                            <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                                <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#1565C0" />
                            </svg>
                        </div>
                    </div>
                    <div class="chq-card-body" style="display:grid;grid-template-columns:1fr 1fr;gap:12px;font-size:12px;">
                        <div style="background:#F8FBFF;border:1px solid #BFDBFE;border-radius:9px;padding:10px;">
                            <div style="font-weight:800;color:#0B2863;margin-bottom:5px;"><i class="fa-solid fa-calculator text-blue-700 mr-1"></i>Calculation (Auto)</div>
                            <div class="text-slate-700 font-semibold"><i class="fa-solid fa-check text-emerald-600 mr-1"></i><strong>From Cheque Amount</strong> / <strong>Bill Amount</strong> per Department Settings</div>
                        </div>
                        <div style="background:#F8FBFF;border:1px solid #BFDBFE;border-radius:9px;padding:10px;">
                            <div style="font-weight:800;color:#0B2863;margin-bottom:5px;"><i class="fa-solid fa-circle-info text-blue-700 mr-1"></i>Usage</div>
                            <div class="text-slate-700 font-semibold">&bull; Commission basis comes from Department Settings &amp; auto-calculates in both Sheet-1 &amp; Sheet-2.</div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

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

        @if(!$isEdit)
            <!-- NEW ENTRY BOTTOM SECTION: 5 Connected Step Cards Procedure (Lock PDF Curved Tab) -->
            <div class="chq-section-card">
                <div class="chq-section-bar">
                    <div class="chq-tab-wrap">
                        <div class="chq-tab-pill is-navy">
                            <span class="chq-tab-ico"><i class="fa-solid fa-info"></i></span>
                            <span>Procedure &ndash; Data Entry From Excel (Step by Step)</span>
                        </div>
                        <svg width="26" height="44" viewBox="0 0 34 48" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M0,0 L0,48 C15,48 19,0 34,0 Z" fill="#1565C0" />
                        </svg>
                    </div>
                </div>
                <div class="chq-card-body">
                    <div class="chq-proc-grid">
                        <div class="chq-proc-step" style="background:#eff6ff;border-color:#bfdbfe;">
                            <span class="chq-proc-badge" style="background:#0d62d9;">1</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#1e3a8a;">Download Template</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Click Excel Template to download the 2-sheet file.</div>
                            </div>
                        </div>

                        <div class="chq-proc-step" style="background:#ecfdf5;border-color:#a7f3d0;">
                            <span class="chq-proc-badge" style="background:#059669;">2</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#065f46;">Excel Data Prepare</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Fill Sheet-1 (Department Copy) &amp; Sheet-2 (Office Record).</div>
                            </div>
                        </div>

                        <div class="chq-proc-step" style="background:#f5f3ff;border-color:#ddd6fe;">
                            <span class="chq-proc-badge" style="background:#7c3aed;">3</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#5b21b6;">Import in ERP</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Upload both sheets independently using Excel Import.</div>
                            </div>
                        </div>

                        <div class="chq-proc-step" style="background:#fff7ed;border-color:#fed7aa;">
                            <span class="chq-proc-badge" style="background:#ea580c;">4</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#9a3412;">Verify &amp; Edit</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Review auto-calculated GST, I.Tax, SST &amp; Net Payable.</div>
                            </div>
                        </div>

                        <div class="chq-proc-step" style="background:#f0fdf4;border-color:#bbf7d0;">
                            <span class="chq-proc-badge" style="background:#15803d;">5</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#14532d;">Save &amp; Report</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Click Save Entry to generate reports &amp; advance ledger.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </form>
</div>
