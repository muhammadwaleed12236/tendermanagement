@php
    $departmentsMap = $departments->mapWithKeys(fn($d) => [
        (string) $d->id => [
            'name' => $d->name,
            'cost_center' => $d->cost_center_description ?: $d->code ?: '',
        ]
    ])->toArray();

    $costCenterOptions = $departments
        ->map(fn($d) => $d->cost_center_description ?: $d->code)
        ->filter()
        ->unique()
        ->values();

    $costCenterToDeptId = [];
    foreach ($departments as $d) {
        $cc = $d->cost_center_description ?: $d->code;
        if ($cc && !isset($costCenterToDeptId[$cc])) {
            $costCenterToDeptId[$cc] = (string) $d->id;
        }
    }

    $defaultComp = $companies->first()?->company_name ?? 'Al-Madina Enterprises';
    $activeBatchNo = $isEdit ? ($batch->batch_no ?? '') : ($nextBatchNo ?? '');
@endphp

<style>
    .chq-top3-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .chq-top2-edit-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .chq-edit-bottom-split {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .chq-proc-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 10px;
    }
    @media (min-width: 1024px) {
        .chq-top3-grid {
            grid-template-columns: 1.55fr 1fr 0.85fr;
        }
        .chq-top2-edit-grid {
            grid-template-columns: 1.55fr 1fr;
        }
        .chq-edit-bottom-split {
            grid-template-columns: 1.35fr 1fr;
        }
        .chq-proc-grid {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }
    .chq-proc-step {
        border-radius: 9px;
        padding: 12px;
        display: flex;
        align-items: flex-start;
        gap: 9px;
        position: relative;
        border: 1px solid #cbd5e1;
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

        <!-- TOP ROW: Basic Details + Excel Import (+ Excel Template on New Entry) -->
        <div class="{{ $isEdit ? 'chq-top2-edit-grid' : 'chq-top3-grid' }}">
            <!-- Panel 1: Basic Details -->
            <div class="chq-section-card">
                <div class="chq-section-bar">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="chq-step-num">1</span>
                        <span>Basic Details</span>
                    </div>
                    <span style="font-size:11px;font-weight:700;background:rgba(255,255,255,0.2);padding:2px 9px;border-radius:9999px;">
                        {{ $isEdit ? 'Loaded Batch: ' . $activeBatchNo : 'Auto-Generated Batch' }}
                    </span>
                </div>

                <div class="chq-card-body">
                    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(175px,1fr));gap:10px;">
                        <!-- Batch No. -->
                        <div>
                            <label class="chq-label">{{ $isEdit ? 'Batch No. *' : 'Batch No. (Auto)' }}</label>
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
                                    <input type="text" name="batch_no" value="{{ $activeBatchNo }}" readonly class="chq-input" style="background:#f1f5f9;font-weight:800;color:#0a3678;padding-right:28px;cursor:not-allowed;">
                                    <span style="position:absolute;right:8px;top:8px;color:#64748b;" title="Auto-generated locked batch number">
                                        <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Cost Centre * -->
                        <div>
                            <label class="chq-label">Cost Centre *</label>
                            <select name="cost_center" x-model="costCenter" @change="onCostCenterChange()" required class="chq-input">
                                <option value="">Select Cost Centre</option>
                                @foreach($costCenterOptions as $ccOpt)
                                    <option value="{{ $ccOpt }}">{{ $ccOpt }}</option>
                                @endforeach
                                @if($isEdit && !empty($batch->cost_center) && !$costCenterOptions->contains($batch->cost_center))
                                    <option value="{{ $batch->cost_center }}">{{ $batch->cost_center }}</option>
                                @endif
                            </select>
                        </div>

                        <!-- Department * -->
                        <div>
                            <label class="chq-label">{{ $isEdit ? 'Department Name *' : 'Department *' }}</label>
                            <select name="department_id" x-model="departmentId" @change="onDepartmentChange()" required class="chq-input">
                                <option value="">Select Department</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Entry Date * -->
                        <div>
                            <label class="chq-label">Entry Date *</label>
                            <input type="date" name="entry_date" x-model="entryDate" required class="chq-input">
                        </div>

                        <!-- Remarks -->
                        <div style="grid-column:1 / -1;">
                            <label class="chq-label">Remarks</label>
                            <input type="text" name="remarks" x-model="remarks" placeholder="Enter any optional batch remarks or reconciliation notes..." class="chq-input">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel 2: Excel Import / Excel Update (Optional) -->
            <div class="chq-section-card" style="display:flex;flex-direction:column;">
                <div class="chq-section-bar">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="chq-step-num">2</span>
                        <span>{{ $isEdit ? 'Excel Update (Optional)' : 'Excel Import' }}</span>
                    </div>
                    <span style="font-size:11px;font-weight:700;" x-text="'S1: ' + sheet1.length + ' | S2: ' + sheet2.length"></span>
                </div>
                <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:center;gap:10px;flex:1;">
                    <label class="chq-btn chq-btn-green" style="width:100%;padding:10px 14px;justify-content:center;">
                        <svg style="width:17px;height:17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span x-text="importingSheet1 ? 'Reading Excel Sheet-1...' : 'Import Department Copy'"></span>
                        <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'department_copy')">
                    </label>

                    <label class="chq-btn chq-btn-blue" style="width:100%;padding:10px 14px;justify-content:center;">
                        <svg style="width:17px;height:17px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                        <span x-text="importingSheet2 ? 'Reading Excel Sheet-2...' : 'Import Office Record'"></span>
                        <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, 'office_record')">
                    </label>

                    @if($isEdit)
                        <a href="{{ route('cheques.template') }}" class="chq-btn chq-btn-light" style="width:100%;padding:8px 14px;justify-content:center;">
                            <svg style="width:16px;height:16px;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Download Excel Template</span>
                        </a>
                    @endif
                </div>
            </div>

            @if(!$isEdit)
                <!-- Panel 3 (New Entry Only): Excel Template -->
                <div class="chq-section-card" style="display:flex;flex-direction:column;">
                    <div class="chq-section-bar">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="chq-step-num">3</span>
                            <span>Excel Template</span>
                        </div>
                    </div>
                    <div class="chq-card-body" style="display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center;gap:10px;flex:1;">
                        <p style="font-size:12px;color:#475569;margin:0;line-height:1.4;">
                            Download the formatted 2-sheet workbook containing Sheet-1 (Department Copy) &amp; Sheet-2 (Office Record).
                        </p>
                        <a href="{{ route('cheques.template') }}" class="chq-btn chq-btn-light" style="width:100%;padding:10px 14px;justify-content:center;border-color:#94a3b8 !important;">
                            <svg style="width:17px;height:17px;color:#16a34a;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            <span>Download Excel Template</span>
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <!-- TWO-SHEET INTERACTIVE TABLE CARD -->
        <div class="chq-section-card">
            <div style="background:#f8fbff;border-bottom:1px solid #cbd5e1;padding:10px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="activeSheet='department_copy'"
                        :style="activeSheet==='department_copy' ? 'background:#16a34a;color:#ffffff;border-color:#16a34a;' : 'background:#ffffff;color:#334155;border-color:#cbd5e1;'"
                        style="padding:7px 14px;border-radius:7px;border:1px solid;font-size:12.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
                        <span>Department Copy (Sheet-1)</span>
                        <span style="padding:1px 7px;border-radius:9999px;font-size:11px;background:rgba(0,0,0,0.14);" x-text="sheet1.length"></span>
                    </button>

                    <button type="button" @click="activeSheet='office_record'"
                        :style="activeSheet==='office_record' ? 'background:#0d62d9;color:#ffffff;border-color:#0d62d9;' : 'background:#ffffff;color:#334155;border-color:#cbd5e1;'"
                        style="padding:7px 14px;border-radius:7px;border:1px solid;font-size:12.5px;font-weight:800;cursor:pointer;display:inline-flex;align-items:center;gap:6px;">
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

            <div style="overflow-x:auto;">
                <table class="chq-table-navy">
                    <thead>
                        <tr>
                            <th style="text-align:center;width:40px;">S.#</th>
                            <th style="text-align:left;min-width:155px;">Company Name *</th>
                            <th style="text-align:left;min-width:92px;">Token #</th>
                            <th style="text-align:left;min-width:120px;">Cheque / Doc #</th>
                            <th style="text-align:left;min-width:122px;">Cheque Date</th>
                            <th style="text-align:right;min-width:102px;">Cheque Amount</th>
                            <th style="text-align:right;min-width:102px;">Bill Amount</th>
                            <th style="text-align:right;min-width:85px;">18% GST</th>
                            <th style="text-align:right;min-width:85px;">5.5% I.Tax</th>
                            <th style="text-align:right;min-width:85px;">15% I.Tax</th>
                            <th style="text-align:right;min-width:80px;">15% SST</th>
                            <th style="text-align:right;min-width:102px;">Contractor Comm.</th>
                            <th style="text-align:right;min-width:105px;">Total Deduction</th>
                            <th style="text-align:right;min-width:130px;">Amount to be Paid Department</th>
                            <th style="text-align:center;width:72px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(row, idx) in currentRows" :key="activeSheet + '-' + idx">
                            <tr>
                                <td style="text-align:center;font-weight:700;color:#475569;" x-text="idx + 1"></td>
                                <td>
                                    <input :id="'chq-row-company-' + activeSheet + '-' + idx" type="text" x-model="row.company_name" list="chq-companies-datalist" class="chq-grid-input">
                                </td>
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
                                <td style="text-align:center;white-space:nowrap;">
                                    <button type="button" @click="focusRowInput(idx)" title="Edit Row" style="width:26px;height:26px;border-radius:5px;border:none;background:#dbeafe;color:#1d4ed8;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;margin-right:3px;">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </button>
                                    <button type="button" @click="removeRow(idx)" title="Delete Row" style="width:26px;height:26px;border-radius:5px;border:none;background:#fee2e2;color:#dc2626;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;">
                                        <svg style="width:13px;height:13px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="currentRows.length === 0">
                            <tr>
                                <td colspan="15" style="padding:26px;text-align:center;color:#94a3b8;font-weight:600;">No entries in this sheet. Click "+ Add Row" or import an Excel sheet above.</td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" style="text-align:left;">TOTAL (<span x-text="activeTotals.count"></span> Entries)</td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.cheque_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.bill_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.gst_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.itax_5_5_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.itax_15_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.sst_amount)"></td>
                            <td style="text-align:right;" x-text="fmt(activeTotals.xyz_commission)"></td>
                            <td style="text-align:right;color:#be123c;" x-text="fmt(activeTotals.total_deduction)"></td>
                            <td class="chq-net-cell" style="text-align:right;" x-text="fmt(activeTotals.amount_to_paid_department)"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Grid Toolbar Below Table -->
            <div style="background:#f8fbff;border-top:1px solid #cbd5e1;padding:10px 14px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;">
                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
                    <button type="button" @click="addRow()" class="chq-btn chq-btn-blue">+ Add Row</button>
                    <label class="chq-btn chq-btn-purple" style="margin:0;">
                        <span>Import More Rows</span>
                        <input type="file" accept=".xlsx,.xls,.csv" style="display:none;" @change="uploadSheetExcel($event, activeSheet)">
                    </label>
                    <button type="button" @click="clearActiveSheet()" class="chq-btn chq-btn-gray">Clear All</button>
                </div>

                <div style="display:flex;flex-wrap:wrap;align-items:center;gap:12px;background:#fef9c3;border:1px solid #fde047;border-radius:8px;padding:6px 14px;font-size:12.5px;font-weight:800;color:#713f12;">
                    <span>TOTAL (Current Entries &ndash; <span x-text="activeTotals.count"></span>):</span>
                    <span style="color:#be123c;">Ded: Rs. <span x-text="fmt(activeTotals.total_deduction)"></span></span>
                    <span style="color:#0a3678;">Payable: Rs. <span x-text="fmt(activeTotals.amount_to_paid_department)"></span></span>
                </div>
            </div>
        </div>

        <datalist id="chq-companies-datalist">
            @foreach($companies as $comp)
                <option value="{{ $comp->company_name }}">
            @endforeach
        </datalist>

        @if($isEdit)
            <!-- EDIT ENTRY BOTTOM SECTION: 6-Card Payment Summary (Single Horizontal Row) + Purple Advance Payment Table -->
            <div class="chq-edit-bottom-split">
                <!-- ④ Payment Summary (Department Copy) -->
                <div class="chq-section-card">
                    <div class="chq-section-bar">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <span class="chq-step-num">4</span>
                            <span>Payment Summary (Department Copy)</span>
                        </div>
                    </div>
                    <div class="chq-card-body">
                        <div class="chq-kpi-grid-6">
                            <div style="padding:10px 8px;border-radius:8px;background:#eff6ff;border:1px solid #bfdbfe;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#1d4ed8;">Total Cheques</div>
                                <div style="font-size:18px;font-weight:900;color:#0f172a;margin-top:4px;" x-text="deptSummary.count"></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:8px;background:#ecfdf5;border:1px solid #a7f3d0;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#047857;">Total Bill</div>
                                <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:8px;background:#fff1f2;border:1px solid #fecdd3;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#be123c;">Deduction</div>
                                <div style="font-size:13px;font-weight:900;color:#be123c;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:8px;background:#f0fdfa;border:1px solid #99f6e4;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#0f766e;">Online Pay</div>
                                <div style="font-size:13px;font-weight:900;color:#0f172a;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.online)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:8px;background:#fefce8;border:1px solid #fde047;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#854d0e;">Net Payable</div>
                                <div style="font-size:13px;font-weight:900;color:#713f12;margin-top:6px;">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                            </div>
                            <div style="padding:10px 8px;border-radius:8px;background:#f5f3ff;border:1px solid #ddd6fe;text-align:center;">
                                <div style="font-size:10.5px;font-weight:700;color:#6d28d9;">Balance</div>
                                <div style="font-size:13px;font-weight:900;margin-top:6px;" :style="deptSummary.balance < 0 ? 'color:#dc2626;' : 'color:#15803d;'">Rs. <span x-text="fmt(deptSummary.balance)"></span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Advance Payment (Auto from Module) — Purple Header -->
                <div class="chq-section-card">
                    <div class="chq-section-bar-purple">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <svg style="width:16px;height:16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            <span>Advance Payment (Auto from Module)</span>
                        </div>
                    </div>
                    <div style="overflow-x:auto;">
                        <table class="chq-table-navy" style="font-size:12px;">
                            <thead>
                                <tr>
                                    <th style="text-align:left;background:#5b21b6;">Date</th>
                                    <th style="text-align:left;background:#5b21b6;">Advance Description (Department)</th>
                                    <th style="text-align:right;background:#5b21b6;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <template x-for="(advRow, aIdx) in (advanceSummary.rows || [])" :key="aIdx">
                                    <tr>
                                        <td style="white-space:nowrap;color:#475569;" x-text="advRow.date"></td>
                                        <td style="font-weight:600;color:#0f172a;" x-text="advRow.description"></td>
                                        <td style="text-align:right;font-weight:800;color:#1e293b;">Rs. <span x-text="fmt(advRow.amount)"></span></td>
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
                                    <td style="background:#fef9c3;color:#713f12;font-weight:900;text-align:right;">Rs. <span x-text="fmt(advanceSummary.net_advance)"></span></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endif

        <!-- Centered Action Buttons Row -->
        <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:12px;padding:4px 0;">
            <button type="button" @click="submitForm('{{ $isEdit ? 'update' : 'save' }}')" class="chq-btn chq-btn-green" style="padding:10px 26px;font-size:13.5px;">
                {{ $isEdit ? 'Update Entry' : 'Save Entry' }}
            </button>
            <button type="button" @click="submitForm('{{ $isEdit ? 'update_new' : 'save_new' }}')" class="chq-btn chq-btn-blue" style="padding:10px 22px;font-size:13.5px;">
                {{ $isEdit ? '+ Update & New Batch' : '+ Save & New Batch' }}
            </button>
            <a href="{{ route('cheques.list') }}" class="chq-btn chq-btn-red" style="padding:10px 26px;font-size:13.5px;">
                Cancel
            </a>
        </div>

        @if(!$isEdit)
            <!-- NEW ENTRY BOTTOM SECTION: 5 Connected Step Cards Procedure -->
            <div class="chq-section-card">
                <div class="chq-section-bar-navy">
                    <div style="display:flex;align-items:center;gap:8px;">
                        <span class="chq-step-num" style="color:#0a3678;">i</span>
                        <span>Procedure &ndash; Data Entry From Excel (Step by Step)</span>
                    </div>
                </div>
                <div class="chq-card-body">
                    <div class="chq-proc-grid">
                        <div class="chq-proc-step" style="background:#eff6ff;border-color:#bfdbfe;">
                            <span class="chq-proc-badge" style="background:#0d62d9;">1</span>
                            <div>
                                <div style="font-size:12px;font-weight:800;color:#1e3a8a;">Download Template</div>
                                <div style="font-size:11px;color:#475569;margin-top:2px;">Click Download Excel Template to get the 2-sheet file.</div>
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
