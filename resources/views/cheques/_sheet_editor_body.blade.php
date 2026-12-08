@php
    $departmentsMap = $departments->mapWithKeys(fn($d) => [
        (string) $d->id => [
            'name' => $d->name,
            'cost_center' => $d->cost_center_description ?: $d->code ?: '',
        ]
    ])->toArray();
    $defaultComp = $companies->first()?->company_name ?? 'Al-Madina Enterprises';
@endphp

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
        defaultCompany: @js($defaultComp)
    })" class="space-y-5">

    @if($isEdit && isset($allBatches))
        <!-- Edit Screen Batch Switcher -->
        <div class="chq-card p-4 bg-blue-50/70 border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="text-sm font-extrabold text-slate-900">Select Cheque Batch to Edit</h3>
                <p class="text-xs text-slate-600">Pick an existing saved batch to modify Sheet-1 (Department Copy) or Sheet-2 (Office Record).</p>
            </div>
            <div class="flex items-center gap-2">
                <select onchange="if(this.value) window.location.href=this.value" class="rounded-lg border-slate-300 text-sm font-bold text-slate-800 focus:border-blue-500 focus:ring-blue-500">
                    @foreach($allBatches as $bOpt)
                        <option value="{{ route('cheques.batch.edit', $bOpt) }}" {{ isset($batch) && $batch->id === $bOpt->id ? 'selected' : '' }}>
                            {{ $bOpt->batch_no }} &mdash; {{ $bOpt->department_name ?: ($bOpt->department?->name ?? 'General') }} ({{ $bOpt->entry_date?->format('d M Y') }})
                        </option>
                    @endforeach
                </select>
                <a href="{{ route('cheques.create') }}" class="px-3 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold whitespace-nowrap">+ New Batch</a>
            </div>
        </div>
    @endif

    <!-- Flash feedback for Excel import -->
    <template x-if="importNotice">
        <div class="px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-300 text-emerald-900 text-xs font-bold flex items-center justify-between">
            <span x-text="importNotice"></span>
            <button type="button" @click="importNotice=''" class="text-emerald-700 hover:text-emerald-950 font-black">&times;</button>
        </div>
    </template>
    <template x-if="importError">
        <div class="px-4 py-3 rounded-xl bg-rose-50 border border-rose-300 text-rose-900 text-xs font-bold flex items-center justify-between">
            <span x-text="importError"></span>
            <button type="button" @click="importError=''" class="text-rose-700 hover:text-rose-950 font-black">&times;</button>
        </div>
    </template>

    <form x-ref="batchForm" method="POST" action="{{ $isEdit ? route('cheques.batch.update', $batch) : route('cheques.store') }}">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif
        <input type="hidden" name="action_mode" x-ref="actionModeInput" value="{{ $isEdit ? 'update' : 'save' }}">
        <input type="hidden" name="sheet1_items_json" x-ref="sheet1Input">
        <input type="hidden" name="sheet2_items_json" x-ref="sheet2Input">

        <!-- Section 1: Basic Details -->
        <div class="chq-card p-5 mb-5">
            <div class="flex items-center justify-between border-b border-slate-200 pb-3 mb-4">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wide">Section 1 &mdash; Basic Batch Details</h2>
                    <p class="text-xs text-slate-500">Cost Centre and Department Name are maintained as separate fields.</p>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-extrabold {{ $isEdit ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800' }}">
                    {{ $isEdit ? 'Editing Batch' : 'Auto-Generated Batch' }}
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Batch No. <span class="text-slate-400">(Read-Only)</span></label>
                    <input type="text" name="batch_no" value="{{ $isEdit ? $batch->batch_no : $nextBatchNo }}" readonly class="w-full rounded-lg border-slate-300 bg-slate-100 text-slate-900 font-extrabold text-sm cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Department Select</label>
                    <select name="department_id" x-model="departmentId" @change="onDepartmentChange()" class="w-full rounded-lg border-slate-300 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Select Department</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }} ({{ $dept->cost_center_description ?: $dept->code }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Cost Centre</label>
                    <input type="text" name="cost_center" x-model="costCenter" @input.debounce.500ms="refreshAdvanceSummary()" placeholder="e.g. KQ-0123 / HQ" class="w-full rounded-lg border-slate-300 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Department Name</label>
                    <input type="text" name="department_name" x-model="departmentName" placeholder="Department Name" class="w-full rounded-lg border-slate-300 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Entry Date *</label>
                    <input type="date" name="entry_date" x-model="entryDate" required class="w-full rounded-lg border-slate-300 text-sm font-semibold focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>
        </div>

        <!-- Section 2 & 3: Independent Two-Sheet Excel Upload + Template Download -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
            <div class="lg:col-span-8 chq-card p-5">
                <div class="border-b border-slate-200 pb-3 mb-4">
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wide">Section 2 &mdash; Excel Data Import (Two Independent Sheets)</h2>
                    <p class="text-xs text-slate-500">Upload Department Copy (Sheet-1) and Office Record (Sheet-2) separately; rows load live into the tables below before saving.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Import Sheet 1 -->
                    <div class="p-4 rounded-xl border-2 border-dashed border-blue-300 bg-blue-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold text-blue-900 uppercase">Import Department Copy (Sheet-1)</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-blue-100 text-blue-800" x-text="sheet1.length + ' rows'"></span>
                        </div>
                        <label class="mt-2 flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-extrabold cursor-pointer transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span x-text="importingSheet1 ? 'Reading Excel...' : 'Choose Excel (.xlsx / .csv) for Sheet-1'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="uploadSheetExcel($event, 'department_copy')">
                        </label>
                    </div>

                    <!-- Import Sheet 2 -->
                    <div class="p-4 rounded-xl border-2 border-dashed border-emerald-300 bg-emerald-50/50">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-extrabold text-emerald-900 uppercase">Import Office Record (Sheet-2)</span>
                            <span class="text-[11px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-800" x-text="sheet2.length + ' rows'"></span>
                        </div>
                        <label class="mt-2 flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold cursor-pointer transition shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                            <span x-text="importingSheet2 ? 'Reading Excel...' : 'Choose Excel (.xlsx / .csv) for Sheet-2'"></span>
                            <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="uploadSheetExcel($event, 'office_record')">
                        </label>
                    </div>
                </div>
            </div>

            <!-- Section 3: Download Template -->
            <div class="lg:col-span-4 chq-card p-5 bg-gradient-to-br from-indigo-50/70 to-white border-indigo-200 flex flex-col justify-between">
                <div>
                    <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wide mb-1">Section 3 &mdash; Excel Template</h2>
                    <p class="text-xs text-slate-600">Download the combined 2-sheet .xlsx template containing pre-formatted Sheet-1 (Department Copy) &amp; Sheet-2 (Office Record) headers.</p>
                </div>
                <a href="{{ route('cheques.template') }}" class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Download Excel Template (.xlsx)
                </a>
            </div>
        </div>

        <!-- Active Two-Sheet Tabs & Spreadsheet Grid -->
        <div class="chq-card overflow-hidden mb-5">
            <div class="px-5 pt-4 pb-3 border-b border-slate-200 bg-slate-50 flex flex-col md:flex-row md:items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="activeSheet='department_copy'"
                        :class="activeSheet==='department_copy' ? 'bg-[#133158] text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-lg text-xs font-extrabold transition flex items-center gap-2">
                        <span>Department Copy (Sheet-1)</span>
                        <span class="px-1.5 py-0.5 rounded bg-white/20 text-[11px]" x-text="sheet1.length"></span>
                    </button>
                    <button type="button" @click="activeSheet='office_record'"
                        :class="activeSheet==='office_record' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-100'"
                        class="px-4 py-2 rounded-lg text-xs font-extrabold transition flex items-center gap-2">
                        <span>Office Record (Sheet-2)</span>
                        <span class="px-1.5 py-0.5 rounded bg-white/20 text-[11px]" x-text="sheet2.length"></span>
                    </button>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="addRow()" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">+ Add Row</button>
                    <label class="px-3 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold cursor-pointer">
                        Import More Rows
                        <input type="file" accept=".xlsx,.xls,.csv" class="hidden" @change="uploadSheetExcel($event, activeSheet)">
                    </label>
                    <button type="button" @click="clearActiveSheet()" class="px-3 py-1.5 rounded-lg bg-rose-100 hover:bg-rose-200 text-rose-800 text-xs font-bold">Clear All</button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full chq-table-navy">
                    <thead>
                        <tr>
                            <th class="text-center w-10">S.#</th>
                            <th class="text-left min-w-[155px]">Company Name *</th>
                            <th class="text-left min-w-[95px]">Token #</th>
                            <th class="text-left min-w-[125px]">Cheque # / Doc #</th>
                            <th class="text-left min-w-[125px]">Cheque Date</th>
                            <th class="text-right min-w-[105px]">Cheque Amount</th>
                            <th class="text-right min-w-[105px]">Bill Amount</th>
                            <th class="text-right min-w-[90px]">18% GST</th>
                            <th class="text-right min-w-[90px]">5.5% I.Tax</th>
                            <th class="text-right min-w-[90px]">15% I.Tax</th>
                            <th class="text-right min-w-[85px]">15% SST</th>
                            <th class="text-right min-w-[105px]">Contractor Comm.</th>
                            <th class="text-right min-w-[105px]">Total Deduction</th>
                            <th class="text-right min-w-[125px]">Amount to be Paid Dept.</th>
                            <th class="text-center w-16">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="(row, idx) in currentRows" :key="activeSheet + '-' + idx">
                            <tr class="hover:bg-slate-50">
                                <td class="text-center font-bold text-slate-600" x-text="idx + 1"></td>
                                <td>
                                    <input type="text" x-model="row.company_name" list="chq-companies-datalist" class="w-full rounded border-slate-300 text-xs py-1 px-2">
                                </td>
                                <td>
                                    <input type="text" x-model="row.token_number" class="w-full rounded border-slate-300 text-xs py-1 px-2">
                                </td>
                                <td>
                                    <input type="text" x-model="row.document_number" class="w-full rounded border-slate-300 text-xs py-1 px-2 font-semibold">
                                </td>
                                <td>
                                    <input type="date" x-model="row.cheque_date" class="w-full rounded border-slate-300 text-xs py-1 px-1.5">
                                </td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.cheque_amount" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.bill_amount" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5 font-semibold"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.gst_amount" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.itax_5_5_amount" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.itax_15_amount" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.sst_amount" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.xyz_commission" @input="recalcRow(row)" class="w-full rounded border-slate-300 text-xs text-right py-1 px-1.5"></td>
                                <td><input type="number" step="0.01" min="0" x-model.number="row.total_deduction" class="w-full rounded border-rose-200 bg-rose-50/40 text-xs text-right font-bold text-rose-700 py-1 px-1.5"></td>
                                <td class="chq-net-cell"><input type="number" step="0.01" min="0" x-model.number="row.amount_to_paid_department" class="w-full rounded border-amber-300 bg-transparent text-xs text-right font-black text-amber-950 py-1 px-1.5"></td>
                                <td class="text-center">
                                    <button type="button" @click="removeRow(idx)" class="text-xs font-bold text-rose-600 hover:text-rose-800">Delete</button>
                                </td>
                            </tr>
                        </template>
                        <template x-if="currentRows.length === 0">
                            <tr>
                                <td colspan="15" class="py-6 text-center text-slate-400 font-semibold">No entries in this sheet. Click "+ Add Row" or upload an Excel sheet above.</td>
                            </tr>
                        </template>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="5" class="text-left">TOTAL (Current Entries &mdash; <span x-text="activeTotals.count"></span> rows)</td>
                            <td class="text-right" x-text="fmt(activeTotals.cheque_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.bill_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.gst_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.itax_5_5_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.itax_15_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.sst_amount)"></td>
                            <td class="text-right" x-text="fmt(activeTotals.xyz_commission)"></td>
                            <td class="text-right text-rose-700" x-text="fmt(activeTotals.total_deduction)"></td>
                            <td class="text-right chq-net-cell" x-text="fmt(activeTotals.amount_to_paid_department)"></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <datalist id="chq-companies-datalist">
            @foreach($companies as $comp)
                <option value="{{ $comp->company_name }}">
            @endforeach
        </datalist>

        <!-- Section 4: Live Payment Summary (Department Copy) + Auto Advance Payment -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-5">
            <div class="lg:col-span-7 chq-card p-5">
                <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wide border-b border-slate-200 pb-2.5 mb-3">
                    Section 4 &mdash; Payment Summary (Department Copy Sheet-1)
                </h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    <div class="p-3 rounded-lg bg-indigo-50 border border-indigo-200">
                        <div class="text-[11px] font-bold text-indigo-700 uppercase">Total Cheques</div>
                        <div class="text-xl font-black text-slate-900 mt-0.5" x-text="deptSummary.count"></div>
                    </div>
                    <div class="p-3 rounded-lg bg-emerald-50 border border-emerald-200">
                        <div class="text-[11px] font-bold text-emerald-700 uppercase">Total Bill Amount</div>
                        <div class="text-base font-black text-slate-900 mt-0.5">Rs. <span x-text="fmt(deptSummary.bill)"></span></div>
                    </div>
                    <div class="p-3 rounded-lg bg-rose-50 border border-rose-200">
                        <div class="text-[11px] font-bold text-rose-700 uppercase">Total Deduction</div>
                        <div class="text-base font-black text-rose-700 mt-0.5">Rs. <span x-text="fmt(deptSummary.ded)"></span></div>
                    </div>
                    <div class="p-3 rounded-lg bg-amber-50 border border-amber-200">
                        <div class="text-[11px] font-bold text-amber-800 uppercase">Online Payment (Rs. 100/chq)</div>
                        <div class="text-base font-black text-slate-900 mt-0.5">Rs. <span x-text="fmt(deptSummary.online)"></span></div>
                    </div>
                    <div class="p-3 rounded-lg bg-yellow-100 border border-yellow-300">
                        <div class="text-[11px] font-bold text-amber-900 uppercase">Net Payable (Dept)</div>
                        <div class="text-base font-black text-amber-950 mt-0.5">Rs. <span x-text="fmt(deptSummary.netPayable)"></span></div>
                    </div>
                    <div class="p-3 rounded-lg bg-purple-50 border border-purple-200">
                        <div class="text-[11px] font-bold text-purple-800 uppercase">Balance After Advance</div>
                        <div class="text-base font-black" :class="deptSummary.balance < 0 ? 'text-rose-700' : 'text-emerald-800'">
                            Rs. <span x-text="fmt(deptSummary.balance)"></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-5 chq-card p-5">
                <h2 class="text-sm font-extrabold text-slate-900 uppercase tracking-wide border-b border-slate-200 pb-2.5 mb-3">
                    Advance Payment (Auto from Module)
                </h2>
                <div class="space-y-2 text-xs">
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="font-semibold text-slate-600">Total Advance Debit (Udhar):</span>
                        <span class="font-extrabold text-rose-700">Rs. <span x-text="fmt(advanceSummary.total_debit)"></span></span>
                    </div>
                    <div class="flex justify-between py-1.5 border-b border-slate-100">
                        <span class="font-semibold text-slate-600">Total Advance Recovered (Credit):</span>
                        <span class="font-extrabold text-emerald-700">Rs. <span x-text="fmt(advanceSummary.total_credit)"></span></span>
                    </div>
                    <div class="flex justify-between py-2 px-3 rounded-lg bg-cyan-50 border border-cyan-200">
                        <span class="font-extrabold text-cyan-900">Net Advance Balance (Debit &minus; Credit):</span>
                        <span class="font-black text-cyan-950">Rs. <span x-text="fmt(advanceSummary.net_advance)"></span></span>
                    </div>
                    <div class="pt-1">
                        <label class="block text-xs font-bold text-slate-700 mb-1">Batch Remarks / Notes</label>
                        <input type="text" name="remarks" x-model="remarks" placeholder="Optional reconciliation remarks..." class="w-full rounded-lg border-slate-300 text-xs">
                    </div>
                </div>
            </div>
        </div>

        <!-- Bottom Action Bar + 5-Step Procedure Box -->
        <div class="chq-card p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div class="text-xs text-slate-600 bg-slate-50 border border-slate-200 rounded-lg px-3.5 py-2.5">
                <strong class="text-slate-900">Procedure:</strong>
                1) Select Department / Cost Centre &rarr;
                2) Download Excel Template (or upload Sheet-1 &amp; Sheet-2) &rarr;
                3) Review/edit rows inline &rarr;
                4) Verify Department Summary &amp; Advance &rarr;
                5) Click <strong>{{ $isEdit ? 'Update Entry' : 'Save Entry' }}</strong>.
            </div>

            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('cheques.list') }}" class="px-4 py-2.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-extrabold transition">Cancel</a>
                <button type="button" @click="submitForm('{{ $isEdit ? 'update_new' : 'save_new' }}')" class="px-4 py-2.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-extrabold shadow-sm transition">
                    {{ $isEdit ? '+ Update & New Batch' : '+ Save & New Batch' }}
                </button>
                <button type="button" @click="submitForm('{{ $isEdit ? 'update' : 'save' }}')" class="px-5 py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold shadow-sm transition">
                    {{ $isEdit ? 'Update Entry' : 'Save Entry' }}
                </button>
            </div>
        </div>
    </form>
</div>
