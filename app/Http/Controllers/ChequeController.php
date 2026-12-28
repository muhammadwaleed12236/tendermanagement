<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\Bill;
use App\Models\Cheque;
use App\Models\ChequeAgprEntry;
use App\Models\ChequeBatch;
use App\Models\Company;
use App\Models\Department;
use App\Services\ChequeReconciliationService;
use App\Services\ChequeSpreadsheetService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChequeController extends Controller
{
    /**
     * Compute net advance payment (Total Debit - Total Credit) dynamically from AdvanceTransaction.
     */
    private function getAdvanceSummary(?int $departmentId = null, ?string $costCenter = null): array
    {
        $query = AdvanceTransaction::query();
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        } elseif ($costCenter !== null && trim($costCenter) !== '') {
            $cc = trim($costCenter);
            $query->where(function ($q) use ($cc) {
                $q->where('cost_centre', $cc)
                    ->orWhereHas('department', fn ($dq) => $dq->where('cost_center_description', $cc)->orWhere('code', $cc));
            });
        }

        $txs = $query->with('department')->orderBy('transaction_date', 'desc')->get();
        $totalDebit = round((float) $txs->sum(fn ($t) => $t->debit_value), 2);
        $totalCredit = round((float) $txs->sum(fn ($t) => $t->credit_value), 2);
        $netAdvance = round($totalDebit - $totalCredit, 2);

        $byDepartment = $txs->groupBy(fn ($t) => (int) ($t->department_id ?? 0))
            ->map(function ($rows) {
                $dept = $rows->first()?->department;
                $debit = round((float) $rows->sum(fn ($r) => $r->debit_value), 2);
                $credit = round((float) $rows->sum(fn ($r) => $r->credit_value), 2);
                return [
                    'department_id' => $dept?->id,
                    'department_name' => $dept?->name ?? 'General / Unassigned',
                    'cost_center' => $rows->first()?->display_cost_centre ?? ($dept?->cost_center_description ?: $dept?->code ?: '-'),
                    'total_debit' => $debit,
                    'total_credit' => $credit,
                    'net_advance' => round($debit - $credit, 2),
                ];
            })
            ->sortByDesc('net_advance')
            ->values();

        $rows = $txs->map(function ($t) {
            return [
                'date' => $t->transaction_date ? $t->transaction_date->format('d-m-Y') : '-',
                'description' => $t->description ?: ($t->remarks ?: ($t->department?->name ? 'Advance - ' . $t->department->name : 'Advance Payment')),
                'type' => $t->transaction_type ?? 'debit',
                'debit' => round((float) $t->debit_value, 2),
                'credit' => round((float) $t->credit_value, 2),
                'amount' => round((float) $t->debit_value - (float) $t->credit_value, 2),
            ];
        })->values()->all();

        return [
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'net_advance' => $netAdvance,
            'by_department' => $byDepartment,
            'rows' => $rows,
        ];
    }

    /**
     * Screen 1: Cheque Management Dashboard (/cheques)
     */
    public function index(Request $request)
    {
        $batches = ChequeBatch::with(['department', 'departmentCopyItems', 'officeRecordItems'])
            ->orderByDesc('entry_date')
            ->orderByDesc('id')
            ->get();

        // Totals driven by Department Copy (Sheet-1) across all batches + unbatched legacy cheques
        $sheet1Cheques = Cheque::where(function ($q) {
            $q->where('sheet_type', 'department_copy')->orWhereNull('batch_id');
        })->orderBy('cheque_date')->get();

        $totalBatches = $batches->count();
        $totalCheques = $sheet1Cheques->count();
        $totalBillAmount = round((float) $sheet1Cheques->sum('bill_amount'), 2);
        $totalDeduction = round((float) $sheet1Cheques->sum('total_deduction'), 2);
        $totalNetPayable = round((float) $sheet1Cheques->sum('amount_to_paid_department'), 2);
        $onlinePayment = round($totalCheques * 100.0, 2);

        $advanceData = $this->getAdvanceSummary();
        $advancePayment = $advanceData['net_advance'];
        $balanceAmount = round($totalNetPayable - $advancePayment, 2);

        $kpis = [
            'total_batches' => $totalBatches,
            'total_cheques' => $totalCheques,
            'total_bill_amount' => $totalBillAmount,
            'total_deduction' => $totalDeduction,
            'online_payment' => $onlinePayment,
            'advance_payment' => $advancePayment,
            'balance_amount' => $balanceAmount,
            'total_net_payable' => $totalNetPayable,
            'agpr_pending_cheques' => ChequeAgprEntry::where('reconciliation_status', '!=', 'reconciled')->count(),
            'pending_bills_count' => ChequeReconciliationService::getPendingBills()->count(),
        ];

        // Monthly Payment Trend chart (last 6 months or actual months)
        $trendGroups = $sheet1Cheques->groupBy(fn ($c) => $c->cheque_date ? $c->cheque_date->format('M Y') : 'N/A');
        $trendLabels = [];
        $trendChequeAmounts = [];
        $trendDeductions = [];
        $trendNetPayables = [];
        foreach ($trendGroups->take(-6) as $label => $rows) {
            $trendLabels[] = $label;
            $trendChequeAmounts[] = round((float) $rows->sum('bill_amount'), 2);
            $trendDeductions[] = round((float) $rows->sum('total_deduction'), 2);
            $trendNetPayables[] = round((float) $rows->sum('amount_to_paid_department'), 2);
        }
        if (empty($trendLabels)) {
            $trendLabels = [Carbon::now()->format('M Y')];
            $trendChequeAmounts = [0];
            $trendDeductions = [0];
            $trendNetPayables = [0];
        }

        // Recent Cheque Entries (latest 6 batches)
        $recentBatches = $batches->take(6);

        // Department Wise Summary (Net Payable - Department Copy vs Advance Payment)
        $deptGroups = $batches->groupBy(fn ($b) => ($b->cost_center ?? '') . '||' . ($b->department_name ?? $b->department?->name ?? 'Unassigned'));
        $departmentSummary = [];
        foreach ($deptGroups as $groupBatches) {
            $first = $groupBatches->first();
            $deptId = $first->department_id;
            $costCenter = $first->cost_center ?: ($first->department?->cost_center_description ?: $first->department?->code ?: '-');
            $deptName = $first->department_name ?: ($first->department?->name ?: 'Unassigned');

            $s1Items = $groupBatches->flatMap(fn ($b) => $b->departmentCopyItems);
            $cnt = $s1Items->count();
            $bill = round((float) $s1Items->sum('bill_amount'), 2);
            $ded = round((float) $s1Items->sum('total_deduction'), 2);
            $net = round((float) $s1Items->sum('amount_to_paid_department'), 2);
            $online = round($cnt * 100.0, 2);
            $adv = $deptId ? $this->getAdvanceSummary((int) $deptId)['net_advance'] : 0.0;
            $bal = round($net - $adv, 2);

            $departmentSummary[] = [
                'department_id' => $deptId,
                'cost_center' => $costCenter,
                'department_name' => $deptName,
                'batch_count' => $groupBatches->count(),
                'cheques_count' => $cnt,
                'bill' => $bill,
                'ded' => $ded,
                'online' => $online,
                'net' => $net,
                'adv' => $adv,
                'bal' => $bal,
            ];
        }

        // Period Range label
        $minDate = $sheet1Cheques->min('cheque_date') ?? $batches->min('entry_date') ?? Carbon::today();
        $maxDate = $sheet1Cheques->max('cheque_date') ?? $batches->max('entry_date') ?? Carbon::today();
        $periodLabel = Carbon::parse($minDate)->format('d M Y') . ' — ' . Carbon::parse($maxDate)->format('d M Y');

        return view('cheques.index', compact(
            'kpis',
            'recentBatches',
            'departmentSummary',
            'advanceData',
            'trendLabels',
            'trendChequeAmounts',
            'trendDeductions',
            'trendNetPayables',
            'periodLabel'
        ));
    }

    /**
     * Group unreconciled AGPR intake cheques department-wise.
     */
    private function buildAgprDepartmentGroups(): array
    {
        $entries = ChequeAgprEntry::with('department')
            ->where('reconciliation_status', '!=', 'reconciled')
            ->orderBy('cost_center')
            ->orderBy('cheque_date')
            ->orderBy('id')
            ->get();

        $departments = Department::all();
        $grouped = $entries->groupBy(function (ChequeAgprEntry $e) {
            if ($e->department_id) {
                return 'dept:' . $e->department_id;
            }
            $normCc = ChequeReconciliationService::normalizeCostCenter($e->cost_center);
            if ($normCc !== '') {
                return 'cc:' . $normCc;
            }
            return 'name:' . mb_strtolower(trim((string) $e->department_name));
        });

        $result = [];
        foreach ($grouped as $key => $items) {
            $first = $items->first();
            $dept = $first->department ?? ChequeReconciliationService::resolveDepartment($first->cost_center, $first->department_name, $departments);
            $deptId = $dept?->id;
            $cc = $first->cost_center ?: ($dept?->cost_center_description ?: $dept?->code ?: '-');
            $deptName = $dept?->name ?: ($first->department_name ?: 'Unassigned Department');

            $recon = ChequeReconciliationService::reconcileDepartment($deptId, $cc, $deptName);
            $matchedCount = collect($recon['cheque_rows'])->where('match_status', 'matched')->count();

            $result[] = [
                'group_key' => $key,
                'department_id' => $deptId,
                'cost_center' => $cc,
                'department_name' => $deptName,
                'cheques_count' => $items->count(),
                'matched_count' => $matchedCount,
                'pending_bills_count' => count($recon['pending_bills']),
                'total_cheque_amount' => round((float) $items->sum('cheque_amount'), 2),
                'companies' => $items->pluck('company_name')->filter()->unique()->values()->all(),
                'latest_date' => $items->max('cheque_date')?->format('d-m-Y') ?? '-',
                'entries' => $items->map(fn ($e) => [
                    'id' => $e->id,
                    'import_batch_code' => $e->import_batch_code,
                    'company_name' => $e->company_name,
                    'token_number' => $e->token_number,
                    'document_number' => $e->document_number,
                    'cheque_date' => $e->cheque_date?->format('d-m-Y') ?? '-',
                    'cheque_amount' => (float) $e->cheque_amount,
                    'bill_amount' => $e->bill_amount !== null ? (float) $e->bill_amount : null,
                    'cost_center' => $e->cost_center,
                    'department_name' => $e->department_name,
                    'agpr_status' => $e->agpr_status,
                ])->values()->all(),
            ];
        }

        return $result;
    }

    /**
     * Screen 2: Cheque Entry - Data From Excel / AGPR Reconciliation (/cheques/create)
     */
    public function create(Request $request)
    {
        $departments = Department::orderBy('name')->get();
        $companies = Company::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('company_name')->get();

        $nextBatchNo = ChequeBatch::nextBatchNo();
        $agprDeptGroups = $this->buildAgprDepartmentGroups();

        $initialDeptId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $initialCostCenter = trim((string) $request->query('cost_center', ''));
        $initialDeptName = trim((string) $request->query('department_name', ''));

        if ($initialDeptId && ($selDept = $departments->firstWhere('id', $initialDeptId))) {
            $initialCostCenter = $initialCostCenter ?: strtoupper(trim((string) ($selDept->code ?: $selDept->cost_center_description ?: '')));
            $initialDeptName = $initialDeptName ?: $selDept->name;
        } elseif ($initialCostCenter !== '' && !$initialDeptId) {
            if ($matchedDept = ChequeReconciliationService::resolveDepartment($initialCostCenter, $initialDeptName, $departments)) {
                $initialDeptId = $matchedDept->id;
                $initialDeptName = $initialDeptName ?: $matchedDept->name;
            }
        }

        $advanceData = $this->getAdvanceSummary($initialDeptId, $initialCostCenter);
        $initialReconcile = ($initialDeptId || $initialCostCenter !== '')
            ? ChequeReconciliationService::reconcileDepartment($initialDeptId, $initialCostCenter, $initialDeptName)
            : ['cheque_rows' => [], 'bills_status' => [], 'pending_bills' => [], 'cleared_bills' => []];

        $sheet1Items = [];
        $sheet2Items = [];
        if (!empty($initialReconcile['cheque_rows'])) {
            $sheet1Items = $initialReconcile['cheque_rows'];
            $sheet2Items = $initialReconcile['cheque_rows'];
        }

        return view('cheques.create', compact(
            'departments',
            'companies',
            'nextBatchNo',
            'advanceData',
            'agprDeptGroups',
            'initialDeptId',
            'initialCostCenter',
            'initialDeptName',
            'initialReconcile',
            'sheet1Items',
            'sheet2Items'
        ));
    }

    /**
     * Save New Two-Sheet Cheque Batch (or legacy single cheque POST).
     */
    public function store(Request $request)
    {
        // Support legacy single-row POST if submitted without sheet arrays
        if (!$request->has('sheet1_items_json') && !$request->has('sheet2_items_json') && $request->filled('document_number')) {
            return $this->storeLegacySingle($request);
        }

        $validated = $request->validate([
            'batch_no' => 'nullable|string|max:60|unique:cheque_batches,batch_no',
            'entry_date' => 'required|date',
            'department_id' => 'nullable|exists:departments,id',
            'cost_center' => 'nullable|string|max:120',
            'department_name' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
            'online_fee_per_cheque' => 'nullable|numeric|min:0',
            'previous_os_amount' => 'nullable|numeric|min:0',
            'previous_os_date' => 'nullable|date',
            'cash_advance_amount' => 'nullable|numeric|min:0',
            'cash_advance_date' => 'nullable|date',
            'paid_amount' => 'nullable|numeric|min:0',
            'paid_amount_date' => 'nullable|date',
            'sheet1_items_json' => 'nullable|string',
            'sheet2_items_json' => 'nullable|string',
            'action_mode' => 'nullable|string|in:save,save_new',
        ]);

        $sheet1Items = json_decode($request->input('sheet1_items_json', '[]'), true) ?: [];
        $sheet2Items = json_decode($request->input('sheet2_items_json', '[]'), true) ?: [];

        if (empty($sheet1Items) && empty($sheet2Items)) {
            return back()->withInput()->withErrors(['sheet1_items_json' => 'Please add or import at least one row in Department Copy (Sheet-1) or Office Record (Sheet-2).']);
        }

        $dept = !empty($validated['department_id']) ? Department::find($validated['department_id']) : null;
        $costCenter = trim((string) ($validated['cost_center'] ?? ($dept?->cost_center_description ?: $dept?->code ?: '')));
        $deptName = trim((string) ($validated['department_name'] ?? ($dept?->name ?: '')));
        $batchNo = trim((string) ($validated['batch_no'] ?? '')) ?: ChequeBatch::nextBatchNo();

        $batch = DB::transaction(function () use ($validated, $dept, $costCenter, $deptName, $batchNo, $sheet1Items, $sheet2Items) {
            $batch = ChequeBatch::create([
                'batch_no' => $batchNo,
                'department_id' => $dept?->id,
                'cost_center' => $costCenter !== '' ? $costCenter : ($dept?->code ?: '-'),
                'department_name' => $deptName !== '' ? $deptName : ($dept?->name ?: 'General'),
                'entry_date' => $validated['entry_date'],
                'remarks' => $validated['remarks'] ?? null,
                'online_fee_per_cheque' => round((float) ($validated['online_fee_per_cheque'] ?? 100), 2),
                'previous_os_amount' => round((float) ($validated['previous_os_amount'] ?? 0), 2),
                'previous_os_date' => $validated['previous_os_date'] ?? null,
                'cash_advance_amount' => round((float) ($validated['cash_advance_amount'] ?? 0), 2),
                'cash_advance_date' => $validated['cash_advance_date'] ?? null,
                'paid_amount' => round((float) ($validated['paid_amount'] ?? 0), 2),
                'paid_amount_date' => $validated['paid_amount_date'] ?? null,
                'status' => 'saved',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            $this->persistSheetItems($batch, 'department_copy', $sheet1Items);
            $this->persistSheetItems($batch, 'office_record', $sheet2Items);

            return $batch;
        });

        ActivityLog::record(
            action: 'created',
            module: 'Cheques',
            description: "Created Cheque Batch {$batch->batch_no} ({$batch->department_name}) with " . count($sheet1Items) . " Sheet-1 rows and " . count($sheet2Items) . " Sheet-2 rows.",
            subject: $batch,
            properties: ['batch_no' => $batch->batch_no, 'sheet1_count' => count($sheet1Items), 'sheet2_count' => count($sheet2Items)]
        );

        if (($validated['action_mode'] ?? 'save') === 'save_new') {
            return redirect()->route('cheques.create')->with('success', "Batch {$batch->batch_no} saved successfully! Ready for next batch.");
        }

        return redirect()->route('cheques.batch.edit', $batch)->with('success', "Batch {$batch->batch_no} saved successfully.");
    }

    /**
     * Screen 3: Edit Cheque Entry - Two Sheets (/cheques/edit or /cheques/{batch}/edit)
     */
    public function edit(Request $request, ?ChequeBatch $batch = null)
    {
        $allBatches = ChequeBatch::orderByDesc('entry_date')->orderByDesc('id')->get();
        if (!$batch && $request->filled('batch_id')) {
            $batch = ChequeBatch::find($request->query('batch_id'));
        }
        if (!$batch) {
            $batch = $allBatches->first();
        }

        $departments = Department::orderBy('name')->get();
        $companies = Company::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('company_name')->get();

        $sheet1Items = [];
        $sheet2Items = [];
        $advanceData = $this->getAdvanceSummary($batch?->department_id, $batch?->cost_center);
        $agprDeptGroups = $this->buildAgprDepartmentGroups();
        $initialReconcile = $batch
            ? ChequeReconciliationService::reconcileDepartment($batch->department_id, $batch->cost_center, $batch->department_name)
            : ['cheque_rows' => [], 'bills_status' => [], 'pending_bills' => [], 'cleared_bills' => []];

        if ($batch) {
            $batch->load(['departmentCopyItems', 'officeRecordItems', 'department']);
            $sheet1Items = $batch->departmentCopyItems->map(fn ($c) => $this->mapChequeToRow($c))->values()->all();
            $sheet2Items = $batch->officeRecordItems->map(fn ($c) => $this->mapChequeToRow($c))->values()->all();
        }

        return view('cheques.edit', compact(
            'batch',
            'allBatches',
            'departments',
            'companies',
            'sheet1Items',
            'sheet2Items',
            'advanceData',
            'agprDeptGroups',
            'initialReconcile'
        ));
    }

    /**
     * Update an existing Cheque Batch & both independent sheets.
     */
    public function update(Request $request, ChequeBatch $batch)
    {
        $validated = $request->validate([
            'entry_date' => 'required|date',
            'department_id' => 'nullable|exists:departments,id',
            'cost_center' => 'nullable|string|max:120',
            'department_name' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:1000',
            'online_fee_per_cheque' => 'nullable|numeric|min:0',
            'previous_os_amount' => 'nullable|numeric|min:0',
            'previous_os_date' => 'nullable|date',
            'cash_advance_amount' => 'nullable|numeric|min:0',
            'cash_advance_date' => 'nullable|date',
            'paid_amount' => 'nullable|numeric|min:0',
            'paid_amount_date' => 'nullable|date',
            'sheet1_items_json' => 'nullable|string',
            'sheet2_items_json' => 'nullable|string',
            'action_mode' => 'nullable|string|in:update,update_new',
        ]);

        $sheet1Items = json_decode($request->input('sheet1_items_json', '[]'), true) ?: [];
        $sheet2Items = json_decode($request->input('sheet2_items_json', '[]'), true) ?: [];

        if (empty($sheet1Items) && empty($sheet2Items)) {
            return back()->withInput()->withErrors(['sheet1_items_json' => 'At least one row must exist in Sheet-1 or Sheet-2.']);
        }

        $dept = !empty($validated['department_id']) ? Department::find($validated['department_id']) : null;
        $costCenter = trim((string) ($validated['cost_center'] ?? ($dept?->cost_center_description ?: $dept?->code ?: '')));
        $deptName = trim((string) ($validated['department_name'] ?? ($dept?->name ?: '')));

        DB::transaction(function () use ($batch, $validated, $dept, $costCenter, $deptName, $sheet1Items, $sheet2Items) {
            $batch->update([
                'department_id' => $dept?->id,
                'cost_center' => $costCenter !== '' ? $costCenter : ($dept?->code ?: '-'),
                'department_name' => $deptName !== '' ? $deptName : ($dept?->name ?: 'General'),
                'entry_date' => $validated['entry_date'],
                'remarks' => $validated['remarks'] ?? null,
                'online_fee_per_cheque' => round((float) ($validated['online_fee_per_cheque'] ?? $batch->online_fee_per_cheque ?? 100), 2),
                'previous_os_amount' => round((float) ($validated['previous_os_amount'] ?? 0), 2),
                'previous_os_date' => $validated['previous_os_date'] ?? null,
                'cash_advance_amount' => round((float) ($validated['cash_advance_amount'] ?? 0), 2),
                'cash_advance_date' => $validated['cash_advance_date'] ?? null,
                'paid_amount' => round((float) ($validated['paid_amount'] ?? 0), 2),
                'paid_amount_date' => $validated['paid_amount_date'] ?? null,
                'updated_by' => Auth::id(),
            ]);

            ChequeAgprEntry::where('cheque_batch_id', $batch->id)->update([
                'cheque_batch_id' => null,
                'reconciliation_status' => 'pending',
            ]);
            Cheque::where('batch_id', $batch->id)->delete();
            $this->persistSheetItems($batch, 'department_copy', $sheet1Items);
            $this->persistSheetItems($batch, 'office_record', $sheet2Items);
        });

        ActivityLog::record(
            action: 'updated',
            module: 'Cheques',
            description: "Updated Cheque Batch {$batch->batch_no} (" . count($sheet1Items) . " Sheet-1, " . count($sheet2Items) . " Sheet-2 rows).",
            subject: $batch
        );

        if (($validated['action_mode'] ?? 'update') === 'update_new') {
            return redirect()->route('cheques.create')->with('success', "Batch {$batch->batch_no} updated! Ready to create a new batch.");
        }

        return redirect()->route('cheques.batch.edit', $batch)->with('success', "Batch {$batch->batch_no} updated successfully.");
    }

    /**
     * AJAX JSON: Parse uploaded Excel/CSV into live table rows before saving.
     */
    public function parseImportSheet(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'target_sheet' => 'nullable|string|in:department_copy,office_record',
        ]);

        $targetSheet = $request->input('target_sheet', 'department_copy');
        $rows = ChequeSpreadsheetService::parseUploadedSheet($request->file('excel_file'), $targetSheet);

        return response()->json([
            'ok' => true,
            'target_sheet' => $targetSheet,
            'count' => count($rows),
            'rows' => $rows,
        ]);
    }

    /**
     * Download combined 2-sheet Excel template (.xlsx).
     */
    public function downloadTemplate()
    {
        $path = ChequeSpreadsheetService::generateCombinedTemplate();
        return response()->download($path, 'cheque-two-sheet-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Download sample 9-column Data from AGPR Excel template (.xlsx).
     */
    public function downloadAgprTemplate()
    {
        $path = ChequeSpreadsheetService::generateAgprTemplate();
        return response()->download($path, 'data-from-agpr-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * AJAX JSON: Parse pasted Excel text OR uploaded file keeping strictly the 9 Data from AGPR columns.
     */
    public function parseAgprIntake(Request $request)
    {
        if ($request->hasFile('excel_file')) {
            $request->validate(['excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240']);
            $parsed = ChequeSpreadsheetService::parseAgprUploadedFile($request->file('excel_file'));
        } else {
            $rawText = (string) $request->input('raw_text', '');
            if (trim($rawText) === '') {
                return response()->json(['ok' => false, 'message' => 'Paste Excel rows from Data from AGPR or upload a spreadsheet file.'], 422);
            }
            $parsed = ChequeSpreadsheetService::parseAgprRawText($rawText);
        }

        $departments = Department::all();
        $rows = [];
        $deptGroups = [];

        foreach ($parsed['rows'] as $row) {
            $dept = ChequeReconciliationService::resolveDepartment($row['cost_center'], $row['department_name'], $departments);
            $ccKey = ChequeReconciliationService::normalizeCostCenter($row['cost_center']) ?: mb_strtolower($row['department_name']);
            $resolvedName = $dept?->name ?: ($row['department_name'] ?: 'Unassigned Department');
            $row['department_id'] = $dept?->id;
            $row['resolved_department_name'] = $resolvedName;
            $row['department_matched'] = $dept !== null;

            $dupExists = ChequeAgprEntry::where('document_number', $row['document_number'])
                ->where('token_number', $row['token_number'])
                ->whereDate('cheque_date', $row['cheque_date'])
                ->exists();
            $row['is_duplicate'] = $dupExists;

            $rows[] = $row;

            if (!isset($deptGroups[$ccKey])) {
                $deptGroups[$ccKey] = [
                    'cost_center' => $row['cost_center'] ?: ($dept?->code ?: '-'),
                    'department_name' => $resolvedName,
                    'department_id' => $dept?->id,
                    'count' => 0,
                    'total_cheque_amount' => 0.0,
                ];
            }
            $deptGroups[$ccKey]['count']++;
            $deptGroups[$ccKey]['total_cheque_amount'] = round($deptGroups[$ccKey]['total_cheque_amount'] + (float) $row['cheque_amount'], 2);
        }

        return response()->json([
            'ok' => true,
            'rows' => $rows,
            'ignored_totals' => $parsed['ignored_totals'] ?? 0,
            'department_groups' => array_values($deptGroups),
        ]);
    }

    /**
     * Save validated AGPR bulk intake rows and group them cleanly by Department.
     */
    public function storeAgprIntake(Request $request)
    {
        $request->validate([
            'rows_json' => 'required|string',
            'auto_create_departments' => 'nullable|boolean',
            'skip_duplicates' => 'nullable|boolean',
        ]);

        $rawRows = json_decode((string) $request->input('rows_json'), true);
        if (!is_array($rawRows) || empty($rawRows)) {
            return response()->json(['ok' => false, 'message' => 'No valid AGPR cheque rows supplied.'], 422);
        }

        $autoCreate = $request->boolean('auto_create_departments', false);
        $skipDup = $request->boolean('skip_duplicates', true);
        $importBatchCode = 'AGPR-' . Carbon::now()->format('Ymd-His');
        $departments = Department::all();
        $savedCount = 0;
        $skippedCount = 0;
        $createdDepts = 0;

        DB::transaction(function () use ($rawRows, $autoCreate, $skipDup, $importBatchCode, &$departments, &$savedCount, &$skippedCount, &$createdDepts) {
            foreach ($rawRows as $r) {
                $company = trim((string) ($r['company_name'] ?? ''));
                $token = trim((string) ($r['token_number'] ?? ''));
                $doc = trim((string) ($r['document_number'] ?? ''));
                $chqDate = !empty($r['cheque_date']) ? $r['cheque_date'] : Carbon::today()->toDateString();
                $chqAmt = round((float) ($r['cheque_amount'] ?? 0), 2);
                $billAmt = isset($r['bill_amount']) && $r['bill_amount'] !== '' && $r['bill_amount'] !== null
                    ? round((float) $r['bill_amount'], 2)
                    : null;
                $cc = ChequeReconciliationService::cleanCostCenter((string) ($r['cost_center'] ?? ''));
                $deptName = trim((string) ($r['department_name'] ?? ''));
                $agprStatus = trim((string) ($r['agpr_status'] ?? ''));

                if ($company === '' || $doc === '' || $chqAmt <= 0) {
                    continue;
                }

                if ($skipDup && ChequeAgprEntry::where('document_number', $doc)->where('token_number', $token)->whereDate('cheque_date', $chqDate)->exists()) {
                    $skippedCount++;
                    continue;
                }

                $dept = !empty($r['department_id'])
                    ? $departments->firstWhere('id', (int) $r['department_id'])
                    : ChequeReconciliationService::resolveDepartment($cc, $deptName, $departments);

                if (!$dept && $autoCreate && ($deptName !== '' || $cc !== '')) {
                    $codeVal = $cc !== '' ? $cc : ('AGPR-' . strtoupper(substr(md5($deptName), 0, 5)));
                    $dept = Department::create([
                        'name' => $deptName !== '' ? $deptName : $codeVal,
                        'code' => $codeVal,
                        'cost_center_description' => $deptName !== '' ? $deptName : $codeVal,
                        'status' => 'active',
                    ]);
                    $departments->push($dept);
                    $createdDepts++;
                }

                ChequeAgprEntry::create([
                    'import_batch_code' => $importBatchCode,
                    'company_name' => $company,
                    'token_number' => $token,
                    'document_number' => $doc,
                    'cheque_date' => $chqDate,
                    'cheque_amount' => $chqAmt,
                    'bill_amount' => $billAmt,
                    'cost_center' => $cc !== '' ? $cc : ($dept?->code ?: '-'),
                    'department_name' => $deptName !== '' ? $deptName : ($dept?->name ?: 'Unassigned'),
                    'department_id' => $dept?->id,
                    'agpr_status' => $agprStatus !== '' ? $agprStatus : null,
                    'reconciliation_status' => 'pending',
                    'created_by' => Auth::id(),
                ]);
                $savedCount++;
            }
        });

        ActivityLog::record(
            action: 'imported',
            module: 'Cheques',
            description: "Bulk imported {$savedCount} AGPR cheques ({$importBatchCode}), separated department-wise.",
            properties: ['import_batch_code' => $importBatchCode, 'saved' => $savedCount, 'skipped' => $skippedCount, 'created_departments' => $createdDepts]
        );

        return response()->json([
            'ok' => true,
            'saved_count' => $savedCount,
            'skipped_count' => $skippedCount,
            'created_departments' => $createdDepts,
            'message' => "Imported {$savedCount} AGPR cheques cleanly & separated by Department" . ($skippedCount > 0 ? " ({$skippedCount} duplicate(s) skipped)" : '') . '.',
        ]);
    }

    /**
     * AJAX JSON: Reconcile a Department's AGPR Cheques against its Bills via exact Excel formulas.
     */
    public function reconcileDepartmentJson(Request $request)
    {
        $deptId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $costCenter = $request->query('cost_center');
        $deptName = $request->query('department_name');

        if ($deptId && !$costCenter) {
            $dept = Department::find($deptId);
            if ($dept) {
                $costCenter = $dept->code ?: $dept->cost_center_description;
                $deptName = $deptName ?: $dept->name;
            }
        }

        $recon = ChequeReconciliationService::reconcileDepartment($deptId, $costCenter, $deptName);
        $advance = $this->getAdvanceSummary($deptId, $costCenter);

        return response()->json([
            'ok' => true,
            'cheque_rows' => $recon['cheque_rows'],
            'bills_status' => $recon['bills_status'],
            'pending_bills' => $recon['pending_bills'],
            'cleared_bills' => $recon['cleared_bills'],
            'advance_data' => $advance,
        ]);
    }

    public function destroyAgprEntry(ChequeAgprEntry $entry)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('cheques.delete')) {
            abort(403, 'Unauthorized.');
        }
        $entry->delete();
        return back()->with('success', 'AGPR cheque entry removed from queue.');
    }

    public function destroyAgprGroup(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('cheques.delete')) {
            abort(403, 'Unauthorized.');
        }
        $q = ChequeAgprEntry::where('reconciliation_status', '!=', 'reconciled');
        if ($request->filled('department_id')) {
            $q->where('department_id', (int) $request->input('department_id'));
        } elseif ($request->filled('cost_center')) {
            $cc = trim((string) $request->input('cost_center'));
            $q->where('cost_center', $cc);
        } else {
            return back()->with('error', 'No department specified.');
        }
        $deleted = $q->delete();
        return back()->with('success', "Removed {$deleted} pending AGPR cheque(s) from department queue.");
    }

    /**
     * Standalone Pending Bills Report (kept strictly separate from Sheet-1 & Sheet-2 reports).
     */
    public function pendingBillsReport(Request $request)
    {
        $deptId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $costCenter = $request->query('cost_center');
        $companyName = $request->query('company_name');

        $pendingBills = ChequeReconciliationService::getPendingBills($deptId, $costCenter, $companyName);
        $departments = Department::orderBy('name')->get();
        $companies = Company::orderBy('company_name')->get();
        $costCenters = Department::pluck('code')->merge(Bill::whereNotNull('cost_center')->distinct()->pluck('cost_center'))->filter()->unique()->sort()->values();

        $summary = [
            'count' => $pendingBills->count(),
            'total_amount' => round((float) $pendingBills->sum('bill_amount'), 2),
        ];

        return view('cheques.pending_bills', compact(
            'pendingBills',
            'departments',
            'companies',
            'costCenters',
            'summary'
        ));
    }

    public function exportPendingBillsReport(Request $request)
    {
        $deptId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $costCenter = $request->query('cost_center');
        $companyName = $request->query('company_name');

        $pendingBills = ChequeReconciliationService::getPendingBills($deptId, $costCenter, $companyName);
        $rows = [];
        foreach ($pendingBills as $idx => $b) {
            $rows[] = [
                $idx + 1,
                $b['bill_number'],
                $b['cost_center'],
                $b['department_name'],
                $b['company_name'],
                strtoupper(str_replace('_', ' ', $b['tax_type'])) . ($b['gst_rate'] > 0 ? " ({$b['gst_rate']}%)" : ''),
                $b['invoice_date'],
                (float) $b['bill_amount'],
                'Pending Cheque',
            ];
        }

        $path = ChequeSpreadsheetService::generateSingleSheetXlsx('Pending Bills Report', ChequeSpreadsheetService::PENDING_BILLS_HEADERS, $rows);
        return response()->download($path, 'pending-bills-report-' . Carbon::now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * AJAX JSON: Fetch dynamic Advance Payment summary for selected Department or Cost Centre.
     */
    public function advanceByDeptJson(Request $request)
    {
        $deptId = $request->filled('department_id') ? (int) $request->query('department_id') : null;
        $costCenter = $request->query('cost_center');
        return response()->json($this->getAdvanceSummary($deptId, $costCenter));
    }

    /**
     * Screen 4: Cheque Entry - Cheque Records (List) (/cheques/list)
     */
    public function recordsList(Request $request)
    {
        $query = ChequeBatch::with(['department', 'departmentCopyItems', 'officeRecordItems']);

        if ($request->filled('batch_no')) {
            $query->where('batch_no', 'like', '%' . trim($request->batch_no) . '%');
        }
        if ($request->filled('cost_center')) {
            $query->where('cost_center', $request->cost_center);
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('from_date')) {
            $query->whereDate('entry_date', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('entry_date', '<=', $request->to_date);
        }

        $allMatched = (clone $query)->orderByDesc('entry_date')->orderByDesc('id')->get();
        $grandCheques = 0;
        $grandBill = 0.0;
        $grandDeduction = 0.0;
        $grandNetPayable = 0.0;

        foreach ($allMatched as $b) {
            $s = $b->sheetSummary('department_copy');
            $grandCheques += $s['count'];
            $grandBill += $s['billAmt'];
            $grandDeduction += $s['deduction'];
            $grandNetPayable += $s['netPayable'];
        }

        $batches = $query->orderByDesc('entry_date')->orderByDesc('id')->paginate(15)->withQueryString();
        $costCenters = ChequeBatch::whereNotNull('cost_center')->distinct()->orderBy('cost_center')->pluck('cost_center');
        $departments = Department::orderBy('name')->get();
        $batchOptions = ChequeBatch::orderByDesc('id')->pluck('batch_no');

        $kpis = [
            'total_batches' => $allMatched->count(),
            'total_cheques' => $grandCheques,
            'total_bill' => round($grandBill, 2),
            'total_deduction' => round($grandDeduction, 2),
            'total_net_payable' => round($grandNetPayable, 2),
            'pending_bills_count' => ChequeReconciliationService::getPendingBills()->count(),
        ];

        $agprDeptGroups = $this->buildAgprDepartmentGroups();
        $agprTotalPending = array_sum(array_column($agprDeptGroups, 'cheques_count'));

        return view('cheques.list', compact(
            'batches',
            'kpis',
            'costCenters',
            'departments',
            'batchOptions',
            'agprDeptGroups',
            'agprTotalPending'
        ));
    }

    /**
     * Export Screen 4 Cheque Records List to Excel (.xlsx)
     */
    public function exportList(Request $request)
    {
        $query = ChequeBatch::with(['department', 'departmentCopyItems']);
        if ($request->filled('batch_no')) $query->where('batch_no', 'like', '%' . trim($request->batch_no) . '%');
        if ($request->filled('cost_center')) $query->where('cost_center', $request->cost_center);
        if ($request->filled('department_id')) $query->where('department_id', $request->department_id);
        if ($request->filled('from_date')) $query->whereDate('entry_date', '>=', $request->from_date);
        if ($request->filled('to_date')) $query->whereDate('entry_date', '<=', $request->to_date);

        $batches = $query->orderByDesc('entry_date')->orderByDesc('id')->get();
        $headers = ['Batch No.', 'Entry Date', 'Cost Centre', 'Department Name', 'Total Cheques', 'Bill Amount', 'Total Deduction', 'Online Payment', 'Amount to be Paid Department', 'Status'];
        $rows = [];
        foreach ($batches as $b) {
            $s = $b->sheetSummary('department_copy');
            $rows[] = [
                $b->batch_no,
                $b->entry_date?->format('d-m-Y') ?? '',
                $b->cost_center ?: '-',
                $b->department_name ?: ($b->department?->name ?? '-'),
                $s['count'],
                $s['billAmt'],
                $s['deduction'],
                $s['onlineFee'],
                $s['netPayable'],
                ucfirst($b->status),
            ];
        }

        $path = ChequeSpreadsheetService::generateSingleSheetXlsx('Cheque Batches List', $headers, $rows);
        return response()->download($path, 'cheque-records-list-' . Carbon::now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    private function getBackupDir(): string
    {
        $dir = storage_path('app/cheque_backups');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }

    private function getBackupSettings(): array
    {
        $path = storage_path('app/cheque_backup_settings.json');
        $defaults = [
            'auto_enabled' => true,
            'frequency' => 'Daily',
            'backup_time' => '23:00',
            'retention_days' => '30 Days',
        ];
        if (!file_exists($path)) {
            return $defaults;
        }
        $decoded = json_decode((string) file_get_contents($path), true);
        return is_array($decoded) ? array_merge($defaults, $decoded) : $defaults;
    }

    /**
     * Screen S-08: Data Backup & Restore Dashboard
     */
    public function backupData()
    {
        $dir = $this->getBackupDir();
        $files = collect(glob($dir . DIRECTORY_SEPARATOR . '*.json') ?: [])
            ->map(function ($path) {
                $name = basename($path);
                $size = @filesize($path) ?: 0;
                $mtime = @filemtime($path) ?: time();
                return [
                    'name' => $name,
                    'size_bytes' => $size,
                    'size_human' => $size >= 1048576 ? number_format($size / 1048576, 2) . ' MB' : number_format(max(1, $size / 1024), 1) . ' KB',
                    'datetime' => Carbon::createFromTimestamp($mtime)->format('d-M-Y h:i A'),
                    'timestamp' => $mtime,
                    'type' => str_contains($name, '_auto_') ? 'Auto' : 'Manual',
                ];
            })
            ->sortByDesc('timestamp')
            ->values();

        $totalBytes = $files->sum('size_bytes');
        $summary = [
            'total_backups' => $files->count(),
            'last_backup' => $files->first()['datetime'] ?? 'Never',
            'latest_size' => $files->first()['size_human'] ?? '0 KB',
            'total_size' => $totalBytes >= 1048576 ? number_format($totalBytes / 1048576, 2) . ' MB' : number_format($totalBytes / 1024, 1) . ' KB',
        ];

        $settings = $this->getBackupSettings();

        return view('cheques.backup', compact('files', 'summary', 'settings'));
    }

    public function createBackup()
    {
        $dir = $this->getBackupDir();
        $fileName = 'ChequeERP_Backup_' . Carbon::now()->format('Y-m-d_His') . '.json';
        $payload = [
            'exported_at' => Carbon::now()->toIso8601String(),
            'created_by' => Auth::user()?->name ?? 'System',
            'batches' => ChequeBatch::with(['departmentCopyItems', 'officeRecordItems'])->get()->toArray(),
        ];

        file_put_contents($dir . DIRECTORY_SEPARATOR . $fileName, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return back()->with('success', "Backup '{$fileName}' created successfully.");
    }

    public function downloadBackup(string $filename)
    {
        $safe = basename($filename);
        $path = $this->getBackupDir() . DIRECTORY_SEPARATOR . $safe;
        if (!file_exists($path)) {
            return back()->with('error', 'Backup file not found.');
        }

        return response()->download($path, $safe, ['Content-Type' => 'application/json']);
    }

    public function restoreBackup(Request $request)
    {
        $safe = basename((string) $request->input('backup_file', ''));
        $path = $this->getBackupDir() . DIRECTORY_SEPARATOR . $safe;
        if (!$safe || !file_exists($path)) {
            return back()->with('error', 'Please select a valid backup file to restore.');
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        if (!is_array($decoded) || !isset($decoded['batches']) || !is_array($decoded['batches'])) {
            return back()->with('error', 'Invalid backup format.');
        }

        $restored = 0;
        DB::transaction(function () use ($decoded, &$restored) {
            foreach ($decoded['batches'] as $bData) {
                if (empty($bData['batch_no'])) {
                    continue;
                }
                $batch = ChequeBatch::updateOrCreate(
                    ['batch_no' => $bData['batch_no']],
                    [
                        'cost_center' => $bData['cost_center'] ?? null,
                        'department_id' => $bData['department_id'] ?? null,
                        'department_name' => $bData['department_name'] ?? null,
                        'entry_date' => $bData['entry_date'] ?? now()->toDateString(),
                        'remarks' => $bData['remarks'] ?? null,
                    ]
                );
                $batch->cheques()->delete();
                foreach (array_merge($bData['department_copy_items'] ?? [], $bData['office_record_items'] ?? []) as $item) {
                    $batch->cheques()->create(collect($item)->except(['id', 'cheque_batch_id', 'created_at', 'updated_at'])->toArray());
                }
                $restored++;
            }
        });

        return back()->with('success', "Restored {$restored} cheque batch(es) from backup '{$safe}'.");
    }

    public function saveBackupSettings(Request $request)
    {
        $settings = [
            'auto_enabled' => $request->boolean('auto_enabled'),
            'frequency' => $request->input('frequency', 'Daily'),
            'backup_time' => $request->input('backup_time', '23:00'),
            'retention_days' => $request->input('retention_days', '30 Days'),
        ];
        file_put_contents(storage_path('app/cheque_backup_settings.json'), json_encode($settings, JSON_PRETTY_PRINT));

        return back()->with('success', 'Automatic backup settings saved successfully.');
    }

    public function deleteBackup(string $filename)
    {
        $safe = basename($filename);
        $path = $this->getBackupDir() . DIRECTORY_SEPARATOR . $safe;
        if (file_exists($path)) {
            @unlink($path);
        }

        return back()->with('success', "Backup file '{$safe}' deleted.");
    }

    /**
     * Helper: build Sheet-1 or Sheet-2 summary totals from a collection of Cheque items.
     */
    private function computeSheetSummaryTotals($items): array
    {
        return [
            'count' => $items->count(),
            'cheque_amount' => round((float) $items->sum('cheque_amount'), 2),
            'bill_amount' => round((float) $items->sum('bill_amount'), 2),
            'gst_amount' => round((float) $items->sum('gst_amount'), 2),
            'itax_5_5_amount' => round((float) $items->sum('itax_5_5_amount'), 2),
            'itax_15_amount' => round((float) $items->sum('itax_15_amount'), 2),
            'sst_amount' => round((float) $items->sum('sst_amount'), 2),
            'xyz_commission' => round((float) $items->sum('xyz_commission'), 2),
            'total_deduction' => round((float) $items->sum('total_deduction'), 2),
            'amount_to_paid_department' => round((float) $items->sum('amount_to_paid_department'), 2),
            'online_fee' => round((float) ($items->sum('online_fee') ?: ($items->count() * 100.0)), 2),
            'sst_difference' => round((float) $items->sum('sst_difference'), 2),
            'vendor_gst_difference' => round((float) $items->sum('vendor_gst_difference'), 2),
            'other_commission' => round((float) $items->sum('other_commission'), 2),
            'our_commission' => round((float) $items->sum('our_commission'), 2),
            'ao_commission' => round((float) $items->sum('ao_commission'), 2),
            'vendor_profit' => round((float) $items->sum('vendor_profit'), 2),
        ];
    }

    /**
     * Screen 5: Cheque Details Report (/cheques/reports/details)
     */
    public function detailsReport(Request $request)
    {
        $reportType = $request->query('report_type', 'combined');
        if (!in_array($reportType, ['combined', 'department_copy', 'office_record'], true)) {
            $reportType = 'combined';
        }

        $allBatches = ChequeBatch::with('department')->orderByDesc('entry_date')->orderByDesc('id')->get();
        $departments = Department::orderBy('name')->get();
        $costCenters = ChequeBatch::whereNotNull('cost_center')->distinct()->orderBy('cost_center')->pluck('cost_center');

        $selectedBatch = null;
        if ($request->filled('batch_id')) {
            $selectedBatch = ChequeBatch::with(['department', 'creator'])->find($request->query('batch_id'));
        }

        $applyScope = function (string $sheetType) use ($request, $selectedBatch) {
            $q = Cheque::with(['batch', 'department'])->where('sheet_type', $sheetType);
            if ($selectedBatch) {
                $q->where('batch_id', $selectedBatch->id);
            } else {
                if ($request->filled('cost_center')) {
                    $cc = $request->query('cost_center');
                    $q->where(function ($sub) use ($cc) {
                        $sub->where('cost_center', $cc)->orWhereHas('batch', fn ($bq) => $bq->where('cost_center', $cc));
                    });
                }
                if ($request->filled('department_id')) {
                    $q->where('department_id', (int) $request->query('department_id'));
                }
            }
            return $q->orderBy('row_order')->orderBy('id')->get();
        };

        $sheet1Items = $applyScope('department_copy');
        $sheet2Items = $applyScope('office_record');
        $items = $reportType === 'office_record' ? $sheet2Items : $sheet1Items;

        $summaryS1 = $this->computeSheetSummaryTotals($sheet1Items);
        $summaryS2 = $this->computeSheetSummaryTotals($sheet2Items);
        $summary = $reportType === 'office_record' ? $summaryS2 : $summaryS1;

        $filterDeptId = $selectedBatch?->department_id ?? ($request->filled('department_id') ? (int) $request->query('department_id') : null);
        $filterCc = $selectedBatch?->cost_center ?? $request->query('cost_center');
        $advanceData = $this->getAdvanceSummary($filterDeptId, $filterCc);
        $balanceAmount = round($summary['amount_to_paid_department'] - $advanceData['net_advance'], 2);

        $allDated = $sheet1Items->merge($sheet2Items);
        $minD = $allDated->min('cheque_date') ?? $selectedBatch?->entry_date ?? Carbon::today();
        $maxD = $allDated->max('cheque_date') ?? $selectedBatch?->entry_date ?? Carbon::today();
        $reportPeriod = Carbon::parse($minD)->format('d M Y') . ' — ' . Carbon::parse($maxD)->format('d M Y');

        return view('cheques.details_report', compact(
            'reportType',
            'allBatches',
            'selectedBatch',
            'departments',
            'costCenters',
            'items',
            'sheet1Items',
            'sheet2Items',
            'summary',
            'summaryS1',
            'summaryS2',
            'advanceData',
            'balanceAmount',
            'reportPeriod'
        ));
    }

    /**
     * Export Screen 5 Details Report to Excel (.xlsx)
     */
    public function exportDetailsReport(Request $request)
    {
        $reportType = $request->query('report_type', 'combined');
        $fetchItems = function (string $sheetType) use ($request) {
            $q = Cheque::with(['batch'])->where('sheet_type', $sheetType);
            if ($request->filled('batch_id')) $q->where('batch_id', (int) $request->query('batch_id'));
            if ($request->filled('cost_center')) $q->where('cost_center', $request->query('cost_center'));
            if ($request->filled('department_id')) $q->where('department_id', (int) $request->query('department_id'));
            return $q->orderBy('row_order')->orderBy('id')->get();
        };

        $mapS1 = function ($items) {
            $rows = [];
            foreach ($items as $idx => $c) {
                $rows[] = [
                    $idx + 1,
                    $c->company_name,
                    $c->token_number,
                    $c->document_number,
                    $c->cheque_date?->format('Y-m-d') ?? '',
                    (float) $c->cheque_amount,
                    (float) $c->bill_amount,
                    (float) $c->gst_amount,
                    (float) $c->itax_5_5_amount,
                    (float) $c->itax_15_amount,
                    (float) $c->sst_amount,
                    (float) $c->xyz_commission,
                    (float) $c->total_deduction,
                    (float) $c->amount_to_paid_department,
                ];
            }
            return $rows;
        };

        $mapS2 = function ($items) {
            $rows = [];
            foreach ($items as $idx => $c) {
                $rows[] = [
                    $idx + 1,
                    $c->cost_center ?: ($c->batch?->cost_center ?: '-'),
                    $c->department_name ?: ($c->batch?->department_name ?: '-'),
                    $c->company_name,
                    $c->token_number,
                    $c->document_number,
                    $c->cheque_date?->format('Y-m-d') ?? '',
                    (float) $c->cheque_amount,
                    (float) $c->bill_amount,
                    (float) $c->sst_difference,
                    (float) $c->vendor_gst_difference,
                    (float) $c->other_commission,
                    (float) $c->our_commission,
                    (float) $c->ao_commission,
                    (float) $c->vendor_profit,
                ];
            }
            return $rows;
        };

        if ($reportType === 'office_record') {
            $rows = $mapS2($fetchItems('office_record'));
            $path = ChequeSpreadsheetService::generateSingleSheetXlsx('Office Record Sheet-2', ChequeSpreadsheetService::OFFICE_RECORD_HEADERS, $rows);
        } elseif ($reportType === 'department_copy') {
            $rows = $mapS1($fetchItems('department_copy'));
            $path = ChequeSpreadsheetService::generateSingleSheetXlsx('Department Copy Sheet-1', ChequeSpreadsheetService::HEADERS, $rows);
        } else {
            $s1Rows = $mapS1($fetchItems('department_copy'));
            $s2Rows = $mapS2($fetchItems('office_record'));
            $path = ChequeSpreadsheetService::generateCombinedReportXlsx($s1Rows, $s2Rows);
        }

        return response()->download($path, "cheque-details-{$reportType}-" . Carbon::now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Screen 6: Cheque Summary Report - Cost Centre & Department Wise (Page 5) (/cheques/reports/summary)
     */
    public function summaryReport(Request $request)
    {
        $groupBy = $request->query('group_by', 'cost_center_department');
        if (!in_array($groupBy, ['cost_center_department', 'cost_center', 'department'], true)) {
            $groupBy = 'cost_center_department';
        }

        $query = ChequeBatch::with(['department', 'departmentCopyItems']);
        if ($request->filled('from_date')) $query->whereDate('entry_date', '>=', $request->query('from_date'));
        if ($request->filled('to_date')) $query->whereDate('entry_date', '<=', $request->query('to_date'));
        if ($request->filled('cost_center')) $query->where('cost_center', $request->query('cost_center'));
        if ($request->filled('department_id')) $query->where('department_id', (int) $request->query('department_id'));

        $batches = $query->get();

        $grouped = $batches->groupBy(function ($b) use ($groupBy) {
            $cc = $b->cost_center ?: ($b->department?->cost_center_description ?: $b->department?->code ?: 'N/A');
            $dn = $b->department_name ?: ($b->department?->name ?: 'Unassigned');
            if ($groupBy === 'cost_center') return $cc;
            if ($groupBy === 'department') return $dn;
            return $cc . '||' . $dn;
        });

        $rows = [];
        $grand = [
            'total_batches' => 0,
            'total_cheques' => 0,
            'total_bill_amount' => 0.0,
            'total_deduction' => 0.0,
            'online_payment' => 0.0,
            'net_payable' => 0.0,
            'advance_payment' => 0.0,
            'balance_amount' => 0.0,
        ];

        foreach ($grouped as $groupBatches) {
            $first = $groupBatches->first();
            $cc = $first->cost_center ?: ($first->department?->cost_center_description ?: $first->department?->code ?: '-');
            $dn = $first->department_name ?: ($first->department?->name ?: 'Unassigned');

            if ($groupBy === 'cost_center') {
                $deptLabel = $groupBatches->pluck('department_name')->filter()->unique()->implode(', ') ?: 'All Departments';
                $adv = $this->getAdvanceSummary(null, $cc)['net_advance'];
            } elseif ($groupBy === 'department') {
                $cc = $groupBatches->pluck('cost_center')->filter()->unique()->implode(', ') ?: '-';
                $deptLabel = $dn;
                $adv = $first->department_id ? $this->getAdvanceSummary((int) $first->department_id)['net_advance'] : 0.0;
            } else {
                $deptLabel = $dn;
                $adv = $first->department_id
                    ? $this->getAdvanceSummary((int) $first->department_id)['net_advance']
                    : $this->getAdvanceSummary(null, $cc)['net_advance'];
            }

            $s1Items = $groupBatches->flatMap(fn ($b) => $b->departmentCopyItems);
            $cnt = $s1Items->count();
            $bill = round((float) $s1Items->sum('bill_amount'), 2);
            $ded = round((float) $s1Items->sum('total_deduction'), 2);
            $online = round($cnt * 100.0, 2);
            $net = round((float) $s1Items->sum('amount_to_paid_department'), 2);
            $bal = round($net - $adv, 2);

            $rows[] = [
                'cost_center' => $cc,
                'department_name' => $deptLabel,
                'batch_count' => $groupBatches->count(),
                'cheques_count' => $cnt,
                'bill_amount' => $bill,
                'total_deduction' => $ded,
                'online_payment' => $online,
                'net_payable' => $net,
                'advance_payment' => $adv,
                'balance_amount' => $bal,
            ];

            $grand['total_batches'] += $groupBatches->count();
            $grand['total_cheques'] += $cnt;
            $grand['total_bill_amount'] += $bill;
            $grand['total_deduction'] += $ded;
            $grand['online_payment'] += $online;
            $grand['net_payable'] += $net;
            $grand['advance_payment'] += $adv;
            $grand['balance_amount'] += $bal;
        }

        $grand['total_payable'] = round($grand['net_payable'], 2);

        $costCenters = ChequeBatch::whereNotNull('cost_center')->distinct()->orderBy('cost_center')->pluck('cost_center');
        $departments = Department::orderBy('name')->get();

        return view('cheques.summary_report', compact('rows', 'grand', 'groupBy', 'costCenters', 'departments'));
    }

    /**
     * Export Screen 6 Summary Report to Excel (.xlsx)
     */
    public function exportSummaryReport(Request $request)
    {
        // Reuse query logic by calling summaryReport helper data
        $view = $this->summaryReport($request);
        $data = $view->getData();

        $headers = ['S.#', 'Cost Centre', 'Department Name', 'Total Cheques', 'Bill Amount', 'Deduction', 'Amount to be Paid'];
        $excelRows = [];
        foreach ($data['rows'] as $i => $r) {
            $excelRows[] = [
                $i + 1,
                $r['cost_center'],
                $r['department_name'],
                $r['cheques_count'],
                $r['bill_amount'],
                $r['total_deduction'],
                $r['net_payable'],
            ];
        }

        $path = ChequeSpreadsheetService::generateSingleSheetXlsx('Cheque Summary Report', $headers, $excelRows);
        return response()->download($path, 'cheque-summary-report-' . Carbon::now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Delete an entire Cheque Batch (and its Sheet-1 + Sheet-2 rows).
     */
    public function destroyBatch(ChequeBatch $batch)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('cheques.delete')) {
            abort(403, 'Unauthorized.');
        }

        $batchNo = $batch->batch_no;
        DB::transaction(function () use ($batch) {
            $linkedBillIds = Cheque::where('batch_id', $batch->id)->whereNotNull('bill_id')->pluck('bill_id')->unique()->all();
            ChequeAgprEntry::where('cheque_batch_id', $batch->id)->update([
                'cheque_batch_id' => null,
                'reconciliation_status' => 'pending',
            ]);
            Cheque::where('batch_id', $batch->id)->delete();
            if (!empty($linkedBillIds)) {
                $stillReferenced = Cheque::whereIn('bill_id', $linkedBillIds)->pluck('bill_id')->all();
                $toRevert = array_diff($linkedBillIds, $stillReferenced);
                if (!empty($toRevert)) {
                    Bill::whereIn('id', $toRevert)->where('status', 'paid')->update(['status' => 'printed', 'paid_at' => null]);
                }
            }
            $batch->delete();
        });

        ActivityLog::record(
            action: 'deleted',
            module: 'Cheques',
            description: "Deleted Cheque Batch {$batchNo} and its associated sheets.",
            properties: ['batch_no' => $batchNo]
        );

        return redirect()->route('cheques.list')->with('success', "Batch {$batchNo} deleted successfully.");
    }

    /**
     * Delete a single legacy cheque row.
     */
    public function destroy(Cheque $cheque)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('cheques.delete')) {
            abort(403, 'Unauthorized.');
        }

        $doc = $cheque->document_number;
        $tok = $cheque->token_number;
        $comp = $cheque->company_name;
        $amt = (float) $cheque->cheque_amount;

        $cheque->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Cheques',
            description: "Deleted Cheque record #{$doc} (Token: {$tok}) for {$comp} (PKR " . number_format($amt) . ").",
            properties: ['document_number' => $doc, 'token_number' => $tok, 'company_name' => $comp, 'amount' => $amt]
        );

        return redirect()->route('cheques.list')->with('success', 'Cheque record removed successfully.');
    }

    private function persistSheetItems(ChequeBatch $batch, string $sheetType, array $items): void
    {
        $onlineFeePerCheque = round((float) ($batch->online_fee_per_cheque ?? 100.0), 2);
        foreach (array_values($items) as $idx => $item) {
            $chequeAmt = round((float) ($item['cheque_amount'] ?? 0), 2);
            $billAmt = round((float) ($item['bill_amount'] ?? 0), 2);
            $taxMode = (string) ($item['tax_mode'] ?? ChequeReconciliationService::inferModeFromKnownPair($billAmt, $chequeAmt, $item['agpr_status'] ?? null));

            $gst = round((float) ($item['gst_amount'] ?? 0), 2);
            $itax55 = round((float) ($item['itax_5_5_amount'] ?? 0), 2);
            $itax15 = round((float) ($item['itax_15_amount'] ?? 0), 2);
            $sst = round((float) ($item['sst_amount'] ?? 0), 2);
            $comm = round((float) ($item['xyz_commission'] ?? 0), 2);

            $calcDed = round($gst + $itax55 + $itax15 + $sst + $comm, 2);
            $totalDed = isset($item['total_deduction']) && $item['total_deduction'] !== ''
                ? round((float) $item['total_deduction'], 2)
                : $calcDed;

            $netPay = isset($item['amount_to_paid_department']) && $item['amount_to_paid_department'] !== ''
                ? round((float) $item['amount_to_paid_department'], 2)
                : round(max(0, $billAmt - $totalDed), 2);

            $docNo = trim((string) ($item['document_number'] ?? ''));
            $company = trim((string) ($item['company_name'] ?? 'Al-Madina Enterprises'));
            if ($docNo === '' && $chequeAmt == 0.0 && $billAmt == 0.0) {
                continue;
            }

            $calc = ChequeReconciliationService::calculateRowFormulas($chequeAmt, $billAmt, $taxMode, [
                'agpr_comm_rate' => $item['agpr_comm_rate'] ?? 5.0,
                'dept_comm_rate' => $item['dept_comm_rate'] ?? 2.0,
                'contractor_comm_rate' => $item['contractor_comm_rate'] ?? 3.0,
                'vendor_dept_comm_rate' => $item['vendor_dept_comm_rate'] ?? 10.0,
                'other_comm_rate' => $item['other_comm_rate'] ?? 5.0,
                'vendor_comm_rate' => $item['vendor_comm_rate'] ?? 4.0,
                'ao_comm_rate' => $item['ao_comm_rate'] ?? 1.0,
            ]);

            $sstDiff = isset($item['sst_difference']) ? round((float) $item['sst_difference'], 2) : $calc['sst_difference'];
            $gstDiff = isset($item['vendor_gst_difference']) ? round((float) $item['vendor_gst_difference'], 2) : $calc['vendor_gst_difference'];
            $otherComm = isset($item['other_commission']) ? round((float) $item['other_commission'], 2) : $calc['other_commission'];
            $vendorCommS2 = isset($item['our_commission']) ? round((float) $item['our_commission'], 2) : $calc['our_commission'];
            $aoComm = isset($item['ao_commission']) ? round((float) $item['ao_commission'], 2) : $calc['ao_commission'];
            $vendorProfit = isset($item['vendor_profit']) ? round((float) $item['vendor_profit'], 2) : round($sstDiff + $gstDiff + $vendorCommS2, 2);

            $billId = !empty($item['bill_id']) ? (int) $item['bill_id'] : null;
            $agprEntryId = !empty($item['agpr_entry_id']) ? (int) $item['agpr_entry_id'] : null;
            $token = trim((string) ($item['token_number'] ?? '-'));
            $chequeDate = !empty($item['cheque_date']) ? $item['cheque_date'] : $batch->entry_date?->toDateString();

            Cheque::create([
                'batch_id' => $batch->id,
                'sheet_type' => $sheetType,
                'online_fee' => $onlineFeePerCheque,
                'row_order' => $idx + 1,
                'bill_id' => $billId,
                'agpr_entry_id' => $agprEntryId,
                'token_number' => $token,
                'document_number' => $docNo !== '' ? $docNo : ('DOC-' . ($idx + 1)),
                'cheque_date' => $chequeDate,
                'agpr_status' => !empty($item['agpr_status']) ? trim((string) $item['agpr_status']) : null,
                'tax_mode' => $taxMode,
                'sst_deduction_mode' => (string) ($item['sst_deduction_mode'] ?? $calc['sst_deduction_mode']),
                'company_name' => $company !== '' ? $company : 'Al-Madina Enterprises',
                'department_id' => $batch->department_id,
                'department_name' => trim((string) ($item['department_name'] ?? '')) ?: $batch->department_name,
                'cost_center' => trim((string) ($item['cost_center'] ?? '')) ?: $batch->cost_center,
                'cheque_amount' => $chequeAmt,
                'bill_amount' => $billAmt,
                'gst_amount' => $gst,
                'itax_5_5_amount' => $itax55,
                'itax_15_amount' => $itax15,
                'itax_amount' => round($itax55 + $itax15, 2),
                'sst_amount' => $sst,
                'sst_difference' => $sstDiff,
                'vendor_gst_difference' => $gstDiff,
                'agpr_purchased_gst' => round((float) ($item['agpr_purchased_gst'] ?? $calc['agpr_purchased_gst']), 2),
                'agpr_purchased_itax' => round((float) ($item['agpr_purchased_itax'] ?? $calc['agpr_purchased_itax']), 2),
                'agpr_repaired_sst' => round((float) ($item['agpr_repaired_sst'] ?? $calc['agpr_repaired_sst']), 2),
                'agpr_repaired_itax' => round((float) ($item['agpr_repaired_itax'] ?? $calc['agpr_repaired_itax']), 2),
                'xyz_commission' => $comm,
                'our_commission' => $vendorCommS2,
                'other_commission' => $otherComm,
                'agpr_commission' => round((float) ($item['agpr_commission'] ?? $calc['agpr_commission']), 2),
                'dept_commission' => round((float) ($item['dept_commission'] ?? $calc['dept_commission']), 2),
                'contractor_commission' => round((float) ($item['contractor_commission'] ?? $calc['contractor_commission']), 2),
                'ao_commission' => $aoComm,
                'vendor_dept_comm_rate' => round((float) ($item['vendor_dept_comm_rate'] ?? $calc['vendor_dept_comm_rate']), 2),
                'agpr_comm_rate' => round((float) ($item['agpr_comm_rate'] ?? $calc['agpr_comm_rate']), 2),
                'dept_comm_rate' => round((float) ($item['dept_comm_rate'] ?? $calc['dept_comm_rate']), 2),
                'contractor_comm_rate' => round((float) ($item['contractor_comm_rate'] ?? $calc['contractor_comm_rate']), 2),
                'other_comm_rate' => round((float) ($item['other_comm_rate'] ?? $calc['other_comm_rate']), 2),
                'vendor_comm_rate' => round((float) ($item['vendor_comm_rate'] ?? $calc['vendor_comm_rate']), 2),
                'ao_comm_rate' => round((float) ($item['ao_comm_rate'] ?? $calc['ao_comm_rate']), 2),
                'total_deduction' => $totalDed,
                'amount_to_paid_department' => $netPay,
                'vendor_profit' => $vendorProfit,
                'created_by' => Auth::id(),
            ]);

            if ($agprEntryId && ($agprEntry = ChequeAgprEntry::find($agprEntryId))) {
                $agprEntry->update([
                    'cheque_batch_id' => $batch->id,
                    'matched_bill_id' => $billId ?? $agprEntry->matched_bill_id,
                    'bill_amount' => $billAmt > 0 ? $billAmt : $agprEntry->bill_amount,
                    'reconciliation_status' => 'reconciled',
                ]);
            }

            if ($billId && ($bill = Bill::find($billId))) {
                $bill->update([
                    'status' => 'paid',
                    'cheque_amount' => $chequeAmt,
                    'payment_reference' => 'Cheque #' . ($docNo !== '' ? $docNo : ('DOC-' . ($idx + 1))) . ' (Token: ' . $token . ')',
                    'paid_at' => $chequeDate,
                ]);
            }
        }
    }

    private function mapChequeToRow(Cheque $c): array
    {
        return [
            'id' => $c->id,
            'bill_id' => $c->bill_id,
            'agpr_entry_id' => $c->agpr_entry_id,
            'matched_bill_number' => $c->bill?->bill_number,
            'cost_center' => $c->cost_center ?: ($c->batch?->cost_center ?? ''),
            'department_name' => $c->department_name ?: ($c->batch?->department_name ?? ''),
            'company_name' => $c->company_name,
            'token_number' => $c->token_number,
            'document_number' => $c->document_number,
            'cheque_date' => $c->cheque_date?->format('Y-m-d') ?? '',
            'agpr_status' => $c->agpr_status ?? '',
            'tax_mode' => $c->tax_mode ?: 'without_tax',
            'sst_deduction_mode' => $c->sst_deduction_mode ?: '20',
            'cheque_amount' => (float) $c->cheque_amount,
            'bill_amount' => (float) $c->bill_amount,
            'gst_amount' => (float) $c->gst_amount,
            'itax_5_5_amount' => (float) $c->itax_5_5_amount,
            'itax_15_amount' => (float) $c->itax_15_amount,
            'sst_amount' => (float) $c->sst_amount,
            'sst_difference' => (float) $c->sst_difference,
            'vendor_gst_difference' => (float) $c->vendor_gst_difference,
            'agpr_purchased_gst' => (float) $c->agpr_purchased_gst,
            'agpr_purchased_itax' => (float) $c->agpr_purchased_itax,
            'agpr_repaired_sst' => (float) $c->agpr_repaired_sst,
            'agpr_repaired_itax' => (float) $c->agpr_repaired_itax,
            'xyz_commission' => (float) $c->xyz_commission,
            'agpr_commission' => (float) $c->agpr_commission,
            'dept_commission' => (float) $c->dept_commission,
            'contractor_commission' => (float) $c->contractor_commission,
            'other_commission' => (float) $c->other_commission,
            'our_commission' => (float) $c->our_commission,
            'ao_commission' => (float) $c->ao_commission,
            'vendor_dept_comm_rate' => (float) ($c->vendor_dept_comm_rate ?: 10.0),
            'agpr_comm_rate' => (float) ($c->agpr_comm_rate ?: 5.0),
            'dept_comm_rate' => (float) ($c->dept_comm_rate ?: 2.0),
            'contractor_comm_rate' => (float) ($c->contractor_comm_rate ?: 3.0),
            'other_comm_rate' => (float) ($c->other_comm_rate ?: 5.0),
            'vendor_comm_rate' => (float) ($c->vendor_comm_rate ?: 4.0),
            'ao_comm_rate' => (float) ($c->ao_comm_rate ?: 1.0),
            'total_deduction' => (float) $c->total_deduction,
            'amount_to_paid_department' => (float) $c->amount_to_paid_department,
            'vendor_profit' => (float) $c->vendor_profit,
            'match_status' => $c->bill_id ? 'matched' : 'manual',
        ];
    }

    private function storeLegacySingle(Request $request)
    {
        $validated = $request->validate([
            'token_number' => 'required|string|max:50',
            'document_number' => 'required|string|max:100',
            'cheque_date' => 'required|date',
            'company_name' => 'required|string|max:255',
            'cheque_amount' => 'required|numeric|min:0',
            'bill_amount' => 'required|numeric|min:0',
            'cost_center' => 'nullable|string|max:100',
            'department_id' => 'nullable|exists:departments,id',
            'department_name' => 'nullable|string|max:255',
            'bill_id' => 'nullable|exists:bills,id',
            'gst_amount' => 'nullable|numeric|min:0',
            'itax_5_5_amount' => 'nullable|numeric|min:0',
            'itax_15_amount' => 'nullable|numeric|min:0',
            'sst_amount' => 'nullable|numeric|min:0',
            'xyz_commission' => 'nullable|numeric|min:0',
        ]);

        $dept = !empty($validated['department_id']) ? Department::find($validated['department_id']) : null;
        $batch = ChequeBatch::create([
            'batch_no' => ChequeBatch::nextBatchNo(),
            'department_id' => $dept?->id,
            'cost_center' => $validated['cost_center'] ?? ($dept?->cost_center_description ?: $dept?->code),
            'department_name' => $validated['department_name'] ?? $dept?->name,
            'entry_date' => $validated['cheque_date'],
            'status' => 'saved',
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        $this->persistSheetItems($batch, 'department_copy', [$validated]);

        if (!empty($validated['bill_id']) && ($bill = Bill::find($validated['bill_id']))) {
            $bill->update([
                'status' => 'paid',
                'payment_reference' => 'Cheque #' . $validated['document_number'] . ' (Token: ' . $validated['token_number'] . ')',
                'paid_at' => $validated['cheque_date'],
            ]);
        }

        if ($firstCheque = $batch->departmentCopyItems()->first()) {
            NotificationService::chequeCreated($firstCheque);
        }

        return redirect()->route('cheques.list')->with('success', 'Cheque #' . $validated['document_number'] . ' recorded successfully.');
    }
}
