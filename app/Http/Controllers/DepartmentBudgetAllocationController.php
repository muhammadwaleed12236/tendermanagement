<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BudgetRelease;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\DepartmentBudgetHeadQuarter;
use App\Services\QuarterlyBudgetImportService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepartmentBudgetAllocationController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $sort = $request->query('sort', 'latest_updated');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $allDepartments = Department::with(['budgetHeads.quarters', 'bills', 'releases'])
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $enriched = $allDepartments->map(function (Department $dept) {
            $originalBudget = $dept->originalBudgetTotal();
            $releasedBudget = $dept->releasedBudgetTotal();
            $expenditure = $dept->expenditureTotal();
            $releasedBalance = $dept->releasedBalanceTotal();
            $baseForPct = $originalBudget > 0 ? $originalBudget : $releasedBudget;
            $utilizationPct = $baseForPct > 0 ? round(($expenditure / $baseForPct) * 100, 2) : 0;
            $isOverutilized = ($releasedBudget > 0 && $expenditure > ($releasedBudget + 0.009))
                || ($originalBudget > 0 && $expenditure > ($originalBudget + 0.009));

            $displayStatus = $isOverutilized ? 'Overutilized' : ucfirst($dept->status);

            $timestamps = [
                $dept->updated_at?->timestamp ?? 0,
                $dept->created_at?->timestamp ?? 0,
                $dept->budgetHeads->max('updated_at')?->timestamp ?? 0,
                $dept->budgetHeads->max('created_at')?->timestamp ?? 0,
                $dept->budgetHeads->flatMap->quarters->max('updated_at')?->timestamp ?? 0,
                $dept->budgetHeads->flatMap->quarters->max('created_at')?->timestamp ?? 0,
                $dept->releases->max('updated_at')?->timestamp ?? 0,
                $dept->releases->max('created_at')?->timestamp ?? 0,
                $dept->bills->max('updated_at')?->timestamp ?? 0,
            ];
            $latestActivityTs = (int) max($timestamps);

            return [
                'department' => $dept,
                'original_budget' => $originalBudget,
                'released_budget' => $releasedBudget,
                'expenditure' => $expenditure,
                'released_balance' => $releasedBalance,
                'utilization_pct' => $utilizationPct,
                'is_overutilized' => $isOverutilized,
                'display_status' => $displayStatus,
                'invoices_count' => $dept->bills->count(),
                'latest_activity_ts' => $latestActivityTs,
            ];
        });

        // Global summary card metrics from database
        $totalActiveDepartments = $allDepartments->where('status', 'active')->count();
        $totalOriginalBudget = $enriched->sum('original_budget');
        $totalExpenditure = $enriched->sum('expenditure');
        $totalReleasedBudget = $enriched->sum('released_budget');
        $totalReleasedBalance = $enriched->sum('released_balance');

        // Apply filters
        $filtered = $enriched->filter(function ($item) use ($search, $status) {
            /** @var Department $dept */
            $dept = $item['department'];

            if ($search !== '') {
                $haystack = strtolower($dept->name . ' ' . $dept->code . ' ' . ($dept->city ?? '') . ' ' . ($dept->head_of_department ?? ''));
                if (!str_contains($haystack, strtolower($search))) {
                    return false;
                }
            }

            if ($status === 'active' && ($dept->status !== 'active' || $item['is_overutilized'])) {
                return false;
            }
            if ($status === 'inactive' && $dept->status !== 'inactive') {
                return false;
            }
            if ($status === 'overutilized' && !$item['is_overutilized']) {
                return false;
            }

            return true;
        });

        // Apply sorting
        $sorted = match ($sort) {
            'budget_desc' => $filtered->sortByDesc('original_budget'),
            'budget_asc' => $filtered->sortBy('original_budget'),
            'expenditure_desc' => $filtered->sortByDesc('expenditure'),
            'utilization_desc' => $filtered->sortByDesc('utilization_pct'),
            'name_asc' => $filtered->sortBy(fn ($item) => strtolower($item['department']->name)),
            default => $filtered->sortByDesc(fn ($item) => sprintf('%012d_%010d', (int) ($item['latest_activity_ts'] ?? 0), (int) $item['department']->id)),
        };

        $sortedValues = $sorted->values();
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $pagedItems = $sortedValues->slice(($currentPage - 1) * $perPage, $perPage)->values();

        $paginatedDepartments = new LengthAwarePaginator(
            $pagedItems,
            $sortedValues->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        return view('department_budgets.index', compact(
            'paginatedDepartments',
            'sortedValues',
            'totalActiveDepartments',
            'totalOriginalBudget',
            'totalExpenditure',
            'totalReleasedBudget',
            'totalReleasedBalance',
            'search',
            'status',
            'sort',
            'perPage'
        ));
    }

    public function bulkImport(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::orderBy('code')->get(['id', 'code', 'name', 'cost_center_description', 'status']);
        $backUrl = $this->resolveSafeReturnUrl($request, route('department-budgets.index'));

        return view('department_budgets.bulk_import', compact('departments', 'backUrl'));
    }

    public function parseExcel(Request $request, QuarterlyBudgetImportService $importService)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'excel_file' => 'required|file|max:10240',
            'financial_year' => 'nullable|string|max:20',
            'quarter' => 'nullable|string|max:30',
            'department_id' => 'nullable|integer|exists:departments,id',
            'schema_context' => 'nullable|in:auto,bulk_locked_dept,bulk_all_depts,dept_quarterly',
        ]);

        $lockedDept = !empty($validated['department_id']) ? Department::find($validated['department_id']) : null;
        $defaultYear = $validated['financial_year'] ?? '2026-2027';
        $defaultQuarter = $validated['quarter'] ?? '1st Qtr';
        $schemaContext = $validated['schema_context'] ?? 'auto';

        try {
            $parsed = $importService->parseUploadedSpreadsheet(
                $request->file('excel_file'),
                $defaultYear,
                $defaultQuarter,
                $lockedDept,
                $schemaContext
            );

            return response()->json([
                'success' => true,
                'rows' => $parsed['rows'],
                'ignored_totals' => $parsed['ignored_totals'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?: 'Invalid spreadsheet format.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to read spreadsheet: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function storeBulkImport(Request $request, QuarterlyBudgetImportService $importService)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'financial_year' => 'required|string|max:20',
            'quarter' => 'required|string|max:30',
            'import_mode' => 'nullable|in:cumulative_ytd,incremental',
            'rows_json' => 'required|string',
            'return_to' => 'nullable|string|max:500',
        ]);

        $importMode = $validated['import_mode'] ?? 'cumulative_ytd';
        $rows = json_decode($validated['rows_json'], true);
        if (!is_array($rows) || count($rows) === 0) {
            return back()->withInput()->with('error', 'No valid budget rows found to import.');
        }

        try {
            $stats = $importService->processBatch(
                rows: $rows,
                selectedYear: $validated['financial_year'],
                selectedQuarter: $validated['quarter'],
                importMode: $importMode,
                lockedDepartment: null,
                enforceSelectedYear: false
            );
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Bulk import failed: ' . $e->getMessage());
        }

        $totalAffected = $stats['created'] + $stats['updated'];
        $summaryParts = [];
        if ($stats['created'] > 0) {
            $summaryParts[] = "{$stats['created']} created";
        }
        if ($stats['updated'] > 0) {
            $summaryParts[] = "{$stats['updated']} updated";
        }
        $detailText = !empty($summaryParts) ? ' (' . implode(', ', $summaryParts) . ')' : '';

        $redirectUrl = $this->sanitizeRedirectUrl($validated['return_to'] ?? null, route('department-budgets.index'));

        return redirect($redirectUrl)
            ->with('success', "Successfully processed {$totalAffected} budget head(s){$detailText} for {$validated['quarter']} ({$validated['financial_year']}).");
    }

    public function storeDepartmentQuarterImport(Request $request, Department $department, QuarterlyBudgetImportService $importService)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'financial_year' => 'required|string|max:20',
            'quarter' => 'required|string|max:30',
            'rows_json' => 'required|string',
        ]);

        $rows = json_decode($validated['rows_json'], true);
        if (!is_array($rows) || count($rows) === 0) {
            return back()->withInput()->with('error', 'No valid budget rows found to import for ' . $department->name . '.');
        }

        try {
            $stats = $importService->processBatch(
                rows: $rows,
                selectedYear: $validated['financial_year'],
                selectedQuarter: $validated['quarter'],
                importMode: 'cumulative_ytd',
                lockedDepartment: $department,
                enforceSelectedYear: true
            );
        } catch (ValidationException $e) {
            $firstErr = collect($e->errors())->flatten()->first() ?: 'Validation failed during quarterly budget import.';
            return redirect()->route('departments.show', ['department' => $department, 'year' => $validated['financial_year']])
                ->with('error', $firstErr);
        } catch (\Throwable $e) {
            return redirect()->route('departments.show', ['department' => $department, 'year' => $validated['financial_year']])
                ->with('error', 'Quarterly budget update failed: ' . $e->getMessage());
        }

        $totalAffected = $stats['created'] + $stats['updated'];
        $summaryParts = [];
        if ($stats['created'] > 0) {
            $summaryParts[] = "{$stats['created']} created";
        }
        if ($stats['updated'] > 0) {
            $summaryParts[] = "{$stats['updated']} updated";
        }
        $detailText = !empty($summaryParts) ? ' (' . implode(', ', $summaryParts) . ')' : '';

        return redirect()
            ->route('departments.show', ['department' => $department, 'year' => $stats['year']])
            ->with('success', "Quarterly budget updated for {$department->name}: {$totalAffected} budget head(s) processed{$detailText} for {$validated['quarter']} ({$stats['year']}).");
    }

    /**
     * Upsert ONE annual DepartmentBudgetHead via the shared QuarterlyBudgetImportService.
     */
    private function upsertQuarterlyAllocation(
        Department $department,
        string $cleanYear,
        string $yearNormKey,
        int $quarterNumber,
        string $headCode,
        string $headName,
        ?string $billToName,
        float $originalBudget,
        float $expenditure,
        float $releasedBudget,
        float $releasedBalance,
        bool $hasExplicitBalance,
        string $importMode,
        ?string $remarks,
        ?int $rowNum = null,
        bool $validateOriginalConflict = true
    ): array {
        return app(QuarterlyBudgetImportService::class)->upsertQuarterlyAllocation(
            department: $department,
            cleanYear: $cleanYear,
            yearNormKey: $yearNormKey,
            quarterNumber: $quarterNumber,
            headCode: $headCode,
            headName: $headName,
            billToName: $billToName,
            originalBudget: $originalBudget,
            expenditure: $expenditure,
            releasedBudget: $releasedBudget,
            releasedBalance: $releasedBalance,
            hasExplicitBalance: $hasExplicitBalance,
            importMode: $importMode,
            remarks: $remarks,
            rowNum: $rowNum,
            validateOriginalConflict: $validateOriginalConflict
        );
    }

    public function individualImport(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::with(['budgetHeads.quarters', 'budgetHeads.bills'])->orderBy('code')->get();
        $selectedDepartmentId = $request->query('department_id');
        $backUrl = $this->resolveSafeReturnUrl($request, route('department-budgets.index'));

        return view('department_budgets.individual_import', compact('departments', 'selectedDepartmentId', 'backUrl'));
    }

    public function storeIndividualImport(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'financial_year' => 'required|string|max:20',
            'quarter' => 'required|string|max:30',
            'department_id' => 'required|exists:departments,id',
            'head_code' => 'required|string|max:50',
            'head_name' => 'required|string|max:255',
            'bill_to_name' => 'nullable|string|max:1000',
            'original_budget' => 'required|numeric|min:0',
            'expenditure' => 'nullable|numeric|min:0',
            'release_budget' => 'required|numeric|min:0',
            'max_one_bill_limit' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
            'submission_token' => 'required|string|max:100',
            'return_to' => 'nullable|string|max:500',
        ]);

        // Prevent duplicate form submission with same token
        $alreadyRecorded = BudgetRelease::where('reference_no', $validated['submission_token'])->exists();
        if ($alreadyRecorded) {
            return redirect()->route('department-budgets.index')
                ->with('error', 'This budget release has already been recorded. Duplicate submission prevented.');
        }

        $department = Department::findOrFail($validated['department_id']);
        $headCode = strtoupper(trim($validated['head_code']));
        $headName = trim($validated['head_name']);
        $cleanYear = DepartmentBudgetHeadQuarter::stripFyPrefix($validated['financial_year']);
        $yearNormKey = DepartmentBudgetHeadQuarter::normalizeYearKey($validated['financial_year']);
        $quarter = trim($validated['quarter']);
        $quarterNumber = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($quarter) ?? 1;
        $originalBudget = (float) $validated['original_budget'];
        $expenditure = (float) ($validated['expenditure'] ?? 0);
        $releaseBudget = (float) $validated['release_budget'];
        $quarterBalance = max(0, $releaseBudget - $expenditure);

        DB::transaction(function () use ($validated, $department, $headCode, $headName, $cleanYear, $yearNormKey, $quarter, $quarterNumber, $originalBudget, $expenditure, $releaseBudget, $quarterBalance) {
            $result = $this->upsertQuarterlyAllocation(
                department: $department,
                cleanYear: $cleanYear,
                yearNormKey: $yearNormKey,
                quarterNumber: $quarterNumber,
                headCode: $headCode,
                headName: $headName,
                billToName: ($validated['bill_to_name'] ?? null) ?: $department->cost_center_description,
                originalBudget: $originalBudget,
                expenditure: $expenditure,
                releasedBudget: $releaseBudget,
                releasedBalance: $quarterBalance,
                hasExplicitBalance: false,
                importMode: 'incremental',
                remarks: $validated['remarks'] ?? null,
                validateOriginalConflict: false
            );

            /** @var DepartmentBudgetHead $head */
            $head = $result['head'];
            if (array_key_exists('max_one_bill_limit', $validated)) {
                $limitVal = isset($validated['max_one_bill_limit']) && (float) $validated['max_one_bill_limit'] > 0
                    ? (float) $validated['max_one_bill_limit']
                    : null;
                $head->update(['max_one_bill_limit' => $limitVal]);
            }
            $newReleased = (float) $head->released_budget;
            $previousReleased = max(0, $newReleased - $releaseBudget);

            BudgetRelease::create([
                'department_id' => $department->id,
                'budget_head_id' => $head->id,
                'financial_year' => $cleanYear,
                'quarter' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($quarterNumber),
                'amount' => $releaseBudget,
                'head_allocations' => [[
                    'head_id' => $head->id,
                    'head_code' => $head->head_code,
                    'head_name' => $head->head_name,
                    'amount' => $releaseBudget,
                    'previous_released' => $previousReleased,
                    'new_released' => $newReleased,
                ]],
                'release_date' => now()->toDateString(),
                'reference_no' => $validated['submission_token'],
                'remarks' => $validated['remarks'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $department->update([
                'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
            ]);

            ActivityLog::record(
                action: 'created',
                module: 'Department Budget Allocations',
                description: "Released PKR " . number_format($releaseBudget, 2) . " under head [{$headCode}] for [{$department->name}] ({$cleanYear} - {$quarter}).",
                subject: $head
            );
        });

        $redirectUrl = $this->sanitizeRedirectUrl($validated['return_to'] ?? null, route('department-budgets.index'));

        return redirect($redirectUrl)
            ->with('success', "Budget head '{$headCode}' allocated and PKR " . number_format($releaseBudget, 2) . " released for {$department->name}.");
    }

    public function edit(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::with(['budgetHeads.quarters', 'budgetHeads.bills'])->orderBy('code')->get();
        $requestedHeadId = $request->query('head_id');
        if ($requestedHeadId) {
            $editingHead = $department->budgetHeads()->with(['quarters', 'bills'])->where('id', (int) $requestedHeadId)->firstOrFail();
        } else {
            $editingHead = $department->budgetHeads()->with(['quarters', 'bills'])->orderByDesc('updated_at')->orderByDesc('id')->first();
        }

        $backUrl = $this->resolveSafeReturnUrl($request, route('department-budgets.index'));

        return view('department_budgets.individual_import', [
            'departments' => $departments,
            'selectedDepartmentId' => $department->id,
            'isEdit' => true,
            'editingDepartment' => $department,
            'editingHead' => $editingHead,
            'backUrl' => $backUrl,
        ]);
    }

    public function update(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $hasHeads = $department->budgetHeads()->exists();
        $validated = $request->validate([
            'budget_head_id' => $hasHeads ? 'required|integer|exists:department_budget_heads,id' : 'nullable|integer',
            'financial_year' => 'required|string|max:20',
            'quarter' => 'required|string|max:30',
            'head_code' => 'required|string|max:50',
            'head_name' => 'required|string|max:255',
            'bill_to_name' => 'nullable|string|max:1000',
            'original_budget' => 'required|numeric|min:0',
            'expenditure' => 'nullable|numeric|min:0',
            'release_budget' => 'required|numeric|min:0',
            'max_one_bill_limit' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
            'return_to' => 'nullable|string|max:500',
        ]);

        $headCode = strtoupper(trim($validated['head_code']));
        $headName = trim($validated['head_name']);
        $year = DepartmentBudgetHeadQuarter::stripFyPrefix($validated['financial_year']);
        $quarter = trim($validated['quarter']);
        $qNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($quarter) ?? 1;
        $canonicalQuarter = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum);
        $originalBudget = (float) $validated['original_budget'];
        $expenditure = (float) ($validated['expenditure'] ?? 0);
        $releasedBudget = (float) $validated['release_budget'];

        DB::transaction(function () use ($validated, $department, $headCode, $headName, $year, $qNum, $canonicalQuarter, $originalBudget, $expenditure, $releasedBudget) {
            $budgetHeadId = !empty($validated['budget_head_id']) ? (int) $validated['budget_head_id'] : null;

            if ($budgetHeadId) {
                $head = DepartmentBudgetHead::where('department_id', $department->id)->findOrFail($budgetHeadId);

                // Backfill legacy head snapshot into its original quarter BEFORE overwriting fields on quarter switch
                if ($head->quarters()->count() === 0 && ((float) $head->released_budget > 0 || (float) $head->expenditure > 0)) {
                    $legacyQNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($head->quarter) ?? 1;
                    if ($legacyQNum !== $qNum) {
                        $legacyBills = Bill::where('budget_head_id', $head->id)->where('status', '!=', 'cancelled')->get(['quarter', 'invoice_date', 'net_amount']);
                        $legacyQBillSum = (float) $legacyBills->filter(function ($lb) use ($legacyQNum) {
                            $bq = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                                ?? ($lb->invoice_date ? DepartmentBudgetHeadQuarter::normalizeQuarterNumber(Bill::determineQuarter($lb->invoice_date)) : null)
                                ?? 1;
                            return $bq === $legacyQNum;
                        })->sum('net_amount');
                        $legacyOtherBills = (float) $legacyBills->sum('net_amount') - $legacyQBillSum;
                        $legacyExp = max($legacyQBillSum, max(0.0, (float) $head->expenditure - max(0.0, $legacyOtherBills)));
                        DepartmentBudgetHeadQuarter::create([
                            'department_budget_head_id' => $head->id,
                            'department_id' => $department->id,
                            'financial_year' => DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year) ?: $year,
                            'quarter_number' => $legacyQNum,
                            'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($legacyQNum),
                            'released_budget' => (float) $head->released_budget,
                            'ytd_released_budget' => (float) $head->released_budget,
                            'expenditure' => $legacyExp,
                            'ytd_expenditure' => $legacyExp,
                            'released_budget_balance' => max(0.0, (float) $head->released_budget - $legacyExp),
                            'remarks' => $head->remarks,
                        ]);
                    }
                }

                $effectiveOrig = $originalBudget > 0 ? $originalBudget : ((float) $head->original_budget > 0 ? (float) $head->original_budget : 0.0);
                $head->update([
                    'year' => $year,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => ($validated['bill_to_name'] ?? null) ?: ($head->bill_to_name ?: $department->cost_center_description),
                    'original_budget' => $effectiveOrig,
                    'client_released_balance' => null,
                    'max_one_bill_limit' => (isset($validated['max_one_bill_limit']) && (float) $validated['max_one_bill_limit'] > 0) ? (float) $validated['max_one_bill_limit'] : null,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            } else {
                $yearNormKey = DepartmentBudgetHeadQuarter::normalizeYearKey($year);
                $dupHead = app(QuarterlyBudgetImportService::class)->findMatchingHead($department->id, $yearNormKey, $headCode);
                if ($dupHead) {
                    throw ValidationException::withMessages([
                        'head_code' => "Duplicate Account Head '{$headCode}' already exists for {$department->name} ({$year}). Please select the existing head to edit.",
                    ]);
                }
                $head = DepartmentBudgetHead::create([
                    'department_id' => $department->id,
                    'year' => $year,
                    'quarter' => $canonicalQuarter,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => ($validated['bill_to_name'] ?? null) ?: $department->cost_center_description,
                    'original_budget' => $originalBudget,
                    'expenditure' => $expenditure,
                    'released_budget' => $releasedBudget,
                    'client_released_balance' => null,
                    'max_one_bill_limit' => (isset($validated['max_one_bill_limit']) && (float) $validated['max_one_bill_limit'] > 0) ? (float) $validated['max_one_bill_limit'] : null,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            // Save strictly this quarter's own released_budget & expenditure as entered, then reconcile annual totals
            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $head->id,
                    'quarter_number' => $qNum,
                ],
                [
                    'department_id' => $department->id,
                    'financial_year' => $year,
                    'quarter_label' => $canonicalQuarter,
                    'released_budget' => round($releasedBudget, 2),
                    'expenditure' => round($expenditure, 2),
                    'remarks' => $validated['remarks'] ?? null,
                ]
            );

            app(QuarterlyBudgetImportService::class)->reconcileHeadTotals($head);

            $department->update([
                'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
            ]);

            ActivityLog::record(
                action: 'updated',
                module: 'Department Budget Allocations',
                description: "Updated individual budget allocation [{$headCode}] for [{$department->name}] ({$year} - {$canonicalQuarter}). Original: PKR " . number_format($originalBudget, 2) . ", Released: PKR " . number_format($releasedBudget, 2) . ".",
                subject: $head
            );
        });

        $redirectUrl = $this->sanitizeRedirectUrl($validated['return_to'] ?? null, route('department-budgets.index'));

        return redirect($redirectUrl)
            ->with('success', "Individual budget '{$headCode}' updated successfully for {$department->name}.");
    }

    /**
     * Resolve a safe same-origin Back URL from query param or HTTP Referer without self-loops.
     */
    private function resolveSafeReturnUrl(Request $request, string $fallback): string
    {
        $fromQuery = $request->query('return_to');
        if (is_string($fromQuery) && $fromQuery !== '') {
            return $this->sanitizeRedirectUrl($fromQuery, $fallback);
        }

        $referer = $request->headers->get('referer');
        if (is_string($referer) && $referer !== '' && $referer !== $request->fullUrl()) {
            $parsedRef = parse_url($referer);
            $parsedCur = parse_url($request->fullUrl());
            if (($parsedRef['host'] ?? null) === ($parsedCur['host'] ?? null)) {
                $refPath = $parsedRef['path'] ?? '';
                $curPath = $parsedCur['path'] ?? '';
                if ($refPath !== '' && $refPath !== $curPath && preg_match('#^/(departments|department-budget-allocations|budget-releases)#', $refPath)) {
                    $query = !empty($parsedRef['query']) ? ('?' . $parsedRef['query']) : '';
                    return $refPath . $query;
                }
            }
        }

        return $fallback;
    }

    /**
     * Prevent open redirects by allowing only local relative application paths.
     */
    private function sanitizeRedirectUrl(?string $candidate, string $fallback): string
    {
        if (!is_string($candidate) || $candidate === '') {
            return $fallback;
        }
        if (str_starts_with($candidate, '/') && !str_starts_with($candidate, '//')) {
            return $candidate;
        }
        $parsed = parse_url($candidate);
        $path = $parsed['path'] ?? '';
        if ($path !== '' && str_starts_with($path, '/') && !str_starts_with($path, '//')) {
            $appHost = parse_url(config('app.url'), PHP_URL_HOST);
            if (empty($parsed['host']) || $parsed['host'] === request()->getHost() || ($appHost && $parsed['host'] === $appHost)) {
                return $path . (!empty($parsed['query']) ? ('?' . $parsed['query']) : '');
            }
        }
        return $fallback;
    }
}
