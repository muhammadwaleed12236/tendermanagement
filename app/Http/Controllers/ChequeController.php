<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\Bill;
use App\Models\Cheque;
use App\Models\ChequeBatch;
use App\Models\Company;
use App\Models\Department;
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
     * Screen 2: Cheque Entry - Data From Excel (New Entry) (/cheques/create)
     */
    public function create(Request $request)
    {
        $departments = Department::orderBy('name')->get();
        $companies = Company::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('company_name')->get();

        $nextBatchNo = ChequeBatch::nextBatchNo();
        $advanceData = $this->getAdvanceSummary();

        return view('cheques.create', compact('departments', 'companies', 'nextBatchNo', 'advanceData'));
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
            'advanceData'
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
                'updated_by' => Auth::id(),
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
        ];

        return view('cheques.list', compact('batches', 'kpis', 'costCenters', 'departments', 'batchOptions'));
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
     * Screen 5: Cheque Details Report (/cheques/reports/details)
     */
    public function detailsReport(Request $request)
    {
        $reportType = $request->query('report_type', 'department_copy');
        if (!in_array($reportType, ['department_copy', 'office_record'], true)) {
            $reportType = 'department_copy';
        }

        $allBatches = ChequeBatch::with('department')->orderByDesc('entry_date')->orderByDesc('id')->get();
        $departments = Department::orderBy('name')->get();
        $costCenters = ChequeBatch::whereNotNull('cost_center')->distinct()->orderBy('cost_center')->pluck('cost_center');

        $selectedBatch = null;
        if ($request->filled('batch_id')) {
            $selectedBatch = ChequeBatch::with(['department', 'creator'])->find($request->query('batch_id'));
        }

        $itemsQuery = Cheque::with(['batch', 'department'])->where('sheet_type', $reportType);
        if ($selectedBatch) {
            $itemsQuery->where('batch_id', $selectedBatch->id);
        } else {
            if ($request->filled('cost_center')) {
                $cc = $request->query('cost_center');
                $itemsQuery->where(function ($q) use ($cc) {
                    $q->where('cost_center', $cc)->orWhereHas('batch', fn ($bq) => $bq->where('cost_center', $cc));
                });
            }
            if ($request->filled('department_id')) {
                $deptId = (int) $request->query('department_id');
                $itemsQuery->where('department_id', $deptId);
            }
        }

        $items = $itemsQuery->orderBy('row_order')->orderBy('id')->get();

        $summary = [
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
            'online_fee' => round($items->count() * 100.0, 2),
        ];

        $filterDeptId = $selectedBatch?->department_id ?? ($request->filled('department_id') ? (int) $request->query('department_id') : null);
        $filterCc = $selectedBatch?->cost_center ?? $request->query('cost_center');
        $advanceData = $this->getAdvanceSummary($filterDeptId, $filterCc);
        $balanceAmount = round($summary['amount_to_paid_department'] - $advanceData['net_advance'], 2);

        $minD = $items->min('cheque_date') ?? $selectedBatch?->entry_date ?? Carbon::today();
        $maxD = $items->max('cheque_date') ?? $selectedBatch?->entry_date ?? Carbon::today();
        $reportPeriod = Carbon::parse($minD)->format('d M Y') . ' — ' . Carbon::parse($maxD)->format('d M Y');

        return view('cheques.details_report', compact(
            'reportType',
            'allBatches',
            'selectedBatch',
            'departments',
            'costCenters',
            'items',
            'summary',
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
        $reportType = $request->query('report_type', 'department_copy');
        $itemsQuery = Cheque::with(['batch'])->where('sheet_type', $reportType);
        if ($request->filled('batch_id')) $itemsQuery->where('batch_id', (int) $request->query('batch_id'));
        if ($request->filled('cost_center')) $itemsQuery->where('cost_center', $request->query('cost_center'));
        if ($request->filled('department_id')) $itemsQuery->where('department_id', (int) $request->query('department_id'));

        $items = $itemsQuery->orderBy('row_order')->orderBy('id')->get();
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

        $title = $reportType === 'office_record' ? 'Office Record Sheet-2' : 'Department Copy Sheet-1';
        $path = ChequeSpreadsheetService::generateSingleSheetXlsx($title, ChequeSpreadsheetService::HEADERS, $rows);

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
            Cheque::where('batch_id', $batch->id)->delete();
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
        foreach (array_values($items) as $idx => $item) {
            $chequeAmt = round((float) ($item['cheque_amount'] ?? 0), 2);
            $billAmt = round((float) ($item['bill_amount'] ?? 0), 2);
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

            Cheque::create([
                'batch_id' => $batch->id,
                'sheet_type' => $sheetType,
                'online_fee' => 100.00,
                'row_order' => $idx + 1,
                'token_number' => trim((string) ($item['token_number'] ?? '-')),
                'document_number' => $docNo !== '' ? $docNo : ('DOC-' . ($idx + 1)),
                'cheque_date' => !empty($item['cheque_date']) ? $item['cheque_date'] : $batch->entry_date?->toDateString(),
                'company_name' => $company !== '' ? $company : 'Al-Madina Enterprises',
                'department_id' => $batch->department_id,
                'department_name' => $batch->department_name,
                'cost_center' => $batch->cost_center,
                'cheque_amount' => $chequeAmt,
                'bill_amount' => $billAmt,
                'gst_amount' => $gst,
                'itax_5_5_amount' => $itax55,
                'itax_15_amount' => $itax15,
                'itax_amount' => round($itax55 + $itax15, 2),
                'sst_amount' => $sst,
                'xyz_commission' => $comm,
                'our_commission' => $comm,
                'other_commission' => 0,
                'total_deduction' => $totalDed,
                'amount_to_paid_department' => $netPay,
                'vendor_profit' => $comm,
                'created_by' => Auth::id(),
            ]);
        }
    }

    private function mapChequeToRow(Cheque $c): array
    {
        return [
            'id' => $c->id,
            'company_name' => $c->company_name,
            'token_number' => $c->token_number,
            'document_number' => $c->document_number,
            'cheque_date' => $c->cheque_date?->format('Y-m-d') ?? '',
            'cheque_amount' => (float) $c->cheque_amount,
            'bill_amount' => (float) $c->bill_amount,
            'gst_amount' => (float) $c->gst_amount,
            'itax_5_5_amount' => (float) $c->itax_5_5_amount,
            'itax_15_amount' => (float) $c->itax_15_amount,
            'sst_amount' => (float) $c->sst_amount,
            'xyz_commission' => (float) $c->xyz_commission,
            'total_deduction' => (float) $c->total_deduction,
            'amount_to_paid_department' => (float) $c->amount_to_paid_department,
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
