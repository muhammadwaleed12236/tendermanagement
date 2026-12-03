<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BudgetRelease;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\DepartmentBudgetHeadQuarter;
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
        $sort = $request->query('sort', 'budget_desc');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $allDepartments = Department::with(['budgetHeads', 'bills', 'releases'])->orderBy('id', 'asc')->get();

        $enriched = $allDepartments->map(function (Department $dept) {
            $originalBudget = $dept->originalBudgetTotal();
            $releasedBudget = $dept->releasedBudgetTotal();
            $expenditure = $dept->expenditureTotal();
            $releasedBalance = $dept->releasedBalanceTotal();
            $baseForPct = $originalBudget > 0 ? $originalBudget : $releasedBudget;
            $utilizationPct = $baseForPct > 0 ? round(($expenditure / $baseForPct) * 100, 2) : 0;
            $isOverutilized = ($releasedBudget > 0 && $expenditure > $releasedBudget)
                || ($originalBudget > 0 && $expenditure > $originalBudget)
                || $utilizationPct >= 98;

            $displayStatus = $isOverutilized ? 'Overutilized' : ucfirst($dept->status);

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
            'budget_asc' => $filtered->sortBy('original_budget'),
            'expenditure_desc' => $filtered->sortByDesc('expenditure'),
            'name_asc' => $filtered->sortBy(fn ($item) => strtolower($item['department']->name)),
            default => $filtered->sortByDesc('original_budget'),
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

    public function storeBulkImport(Request $request)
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

        $deptByCode = Department::all()->keyBy(fn ($d) => strtoupper(trim($d->code)));
        $createdCount = 0;
        $updatedCount = 0;

        try {
            DB::transaction(function () use ($rows, $validated, $importMode, $deptByCode, &$createdCount, &$updatedCount) {
                $seenKeys = [];
                $affectedDepartmentIds = [];

                foreach ($rows as $idx => $row) {
                    $rowNum = $idx + 1;
                    $rawYear = trim((string) ($row['year'] ?? $validated['financial_year']));
                    $cleanYear = DepartmentBudgetHeadQuarter::stripFyPrefix($rawYear);
                    $yearNormKey = DepartmentBudgetHeadQuarter::normalizeYearKey($rawYear);

                    $rawQuarter = trim((string) ($row['quarter'] ?? $validated['quarter']));
                    $quarterNumber = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($rawQuarter);

                    $costCenter = strtoupper(trim((string) ($row['cost_center'] ?? '')));
                    $accountHead = strtoupper(trim((string) ($row['account_head'] ?? '')));
                    $headDesc = trim((string) ($row['head_description'] ?? ''));

                    $originalBudget = is_numeric($row['original_budget'] ?? null) ? (float) $row['original_budget'] : -1;
                    $expenditure = is_numeric($row['expenditure'] ?? 0) ? (float) $row['expenditure'] : -1;
                    $releasedBudget = is_numeric($row['released_budget'] ?? null) ? (float) $row['released_budget'] : -1;
                    $hasExplicitBalance = !empty($row['has_explicit_balance']) || array_key_exists('released_budget_balance', $row);
                    $releasedBalance = is_numeric($row['released_budget_balance'] ?? null)
                        ? (float) $row['released_budget_balance']
                        : max(0, $releasedBudget - max(0, $expenditure));

                    if ($costCenter === '' || !$deptByCode->has($costCenter)) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Cost Center '{$costCenter}' does not exist in Departments & Cost Centres Details.",
                        ]);
                    }

                    if ($accountHead === '' || $headDesc === '') {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Account Head and Head Description are required.",
                        ]);
                    }

                    if ($cleanYear === '' || $quarterNumber === null) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Valid Financial Year and Quarter (1st Qtr - 4th Qtr) are required.",
                        ]);
                    }

                    if ($originalBudget < 0 || $expenditure < 0 || $releasedBudget < 0 || $releasedBalance < 0) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Budget, expenditure, and balance amounts must be non-negative numbers.",
                        ]);
                    }

                    /** @var Department $dept */
                    $dept = $deptByCode->get($costCenter);
                    $dupKey = "{$dept->id}|{$yearNormKey}|{$quarterNumber}|{$accountHead}";
                    if (isset($seenKeys[$dupKey])) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Duplicate Account Head '{$accountHead}' for {$costCenter} ({$cleanYear} / Q{$quarterNumber}) in pasted data.",
                        ]);
                    }
                    $seenKeys[$dupKey] = true;

                    $result = $this->upsertQuarterlyAllocation(
                        department: $dept,
                        cleanYear: $cleanYear,
                        yearNormKey: $yearNormKey,
                        quarterNumber: $quarterNumber,
                        headCode: $accountHead,
                        headName: $headDesc,
                        billToName: $dept->cost_center_description ?: $dept->name,
                        originalBudget: $originalBudget,
                        expenditure: $expenditure,
                        releasedBudget: $releasedBudget,
                        releasedBalance: $releasedBalance,
                        hasExplicitBalance: $hasExplicitBalance,
                        importMode: $importMode,
                        remarks: "Bulk Excel Import ({$cleanYear} - " . DepartmentBudgetHeadQuarter::canonicalQuarterLabel($quarterNumber) . ")",
                        rowNum: $rowNum,
                        validateOriginalConflict: true
                    );

                    if ($result['created']) {
                        $createdCount++;
                    } else {
                        $updatedCount++;
                    }

                    $affectedDepartmentIds[$dept->id] = $dept;
                }

                foreach ($affectedDepartmentIds as $dept) {
                    $dept->update([
                        'budget_allocated' => (float) $dept->budgetHeads()->sum('original_budget'),
                    ]);
                }

                $displayYear = DepartmentBudgetHeadQuarter::stripFyPrefix($validated['financial_year']);
                ActivityLog::record(
                    action: 'created',
                    module: 'Department Budget Allocations',
                    description: "Bulk import ({$importMode}) for {$displayYear} ({$validated['quarter']}): {$createdCount} created, {$updatedCount} updated."
                );
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Bulk import failed: ' . $e->getMessage());
        }

        $totalAffected = $createdCount + $updatedCount;
        $summaryParts = [];
        if ($createdCount > 0) {
            $summaryParts[] = "{$createdCount} created";
        }
        if ($updatedCount > 0) {
            $summaryParts[] = "{$updatedCount} updated";
        }
        $detailText = !empty($summaryParts) ? ' (' . implode(', ', $summaryParts) . ')' : '';

        $redirectUrl = $this->sanitizeRedirectUrl($validated['return_to'] ?? null, route('department-budgets.index'));

        return redirect($redirectUrl)
            ->with('success', "Successfully processed {$totalAffected} budget head(s){$detailText} for {$validated['quarter']} ({$validated['financial_year']}).");
    }

    /**
     * Upsert ONE annual DepartmentBudgetHead per (department, year, account code) and maintain
     * quarter-by-quarter progress without duplicating annual Original Budget or double-counting releases.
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
        $canonicalQuarter = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($quarterNumber);

        $existingHead = DepartmentBudgetHead::where('department_id', $department->id)
            ->whereRaw('UPPER(TRIM(head_code)) = ?', [$headCode])
            ->get()
            ->first(fn (DepartmentBudgetHead $h) => DepartmentBudgetHeadQuarter::normalizeYearKey($h->year) === $yearNormKey);

        if (!$existingHead) {
            $head = DepartmentBudgetHead::create([
                'department_id' => $department->id,
                'year' => $cleanYear,
                'quarter' => $canonicalQuarter,
                'import_mode' => $importMode,
                'head_code' => $headCode,
                'head_name' => $headName,
                'bill_to_name' => $billToName ?: ($department->cost_center_description ?: $department->name),
                'original_budget' => $originalBudget,
                'expenditure' => $expenditure,
                'released_budget' => $releasedBudget,
                'client_released_balance' => ($importMode === 'cumulative_ytd' && $hasExplicitBalance) ? $releasedBalance : null,
                'legacy_released_offset' => 0,
                'remarks' => $remarks,
            ]);

            DepartmentBudgetHeadQuarter::create([
                'department_budget_head_id' => $head->id,
                'department_id' => $department->id,
                'financial_year' => $cleanYear,
                'quarter_number' => $quarterNumber,
                'quarter_label' => $canonicalQuarter,
                'released_budget' => $releasedBudget,
                'ytd_released_budget' => $importMode === 'cumulative_ytd' ? $releasedBudget : null,
                'expenditure' => $expenditure,
                'ytd_expenditure' => $importMode === 'cumulative_ytd' ? $expenditure : null,
                'released_budget_balance' => $releasedBalance,
                'remarks' => $remarks,
            ]);

            return ['head' => $head, 'created' => true];
        }

        // Preserve fixed annual Original Budget and reject conflicting values during bulk quarterly imports.
        $existingOrig = (float) $existingHead->original_budget;
        if ($validateOriginalConflict && $existingOrig > 0 && abs($existingOrig - $originalBudget) > 0.01) {
            $prefix = $rowNum ? "Row {$rowNum}: " : '';
            throw ValidationException::withMessages([
                'rows_json' => "{$prefix}Conflicting Original Budget (PKR " . number_format($originalBudget, 2) . ") for account head '{$headCode}' ({$department->code} / {$cleanYear}). Existing approved annual Original Budget is PKR " . number_format($existingOrig, 2) . ".",
            ]);
        }

        // Backfill pre-migration unquartered baseline if this head existed prior to quarter table tracking.
        if ($existingHead->quarters()->count() === 0 && ((float) $existingHead->released_budget > 0 || (float) $existingHead->expenditure > 0)) {
            $legacyQNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($existingHead->quarter);
            if ($legacyQNum !== null && $legacyQNum !== $quarterNumber) {
                DepartmentBudgetHeadQuarter::create([
                    'department_budget_head_id' => $existingHead->id,
                    'department_id' => $department->id,
                    'financial_year' => DepartmentBudgetHeadQuarter::stripFyPrefix($existingHead->year),
                    'quarter_number' => $legacyQNum,
                    'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($legacyQNum),
                    'released_budget' => (float) $existingHead->released_budget,
                    'ytd_released_budget' => $importMode === 'cumulative_ytd' ? (float) $existingHead->released_budget : null,
                    'expenditure' => (float) $existingHead->expenditure,
                    'ytd_expenditure' => $importMode === 'cumulative_ytd' ? (float) $existingHead->expenditure : null,
                    'released_budget_balance' => (float) $existingHead->released_balance,
                    'remarks' => $existingHead->remarks,
                ]);
            } elseif ($legacyQNum === null && (float) $existingHead->legacy_released_offset == 0.0) {
                $existingHead->legacy_released_offset = (float) $existingHead->released_budget;
                $existingHead->save();
            }
        }

        $linkedBills = Bill::where('budget_head_id', $existingHead->id)->get(['id', 'quarter', 'net_amount']);
        $totalLinkedBillSum = (float) $linkedBills->sum('net_amount');
        $quarterBillSum = (float) $linkedBills
            ->filter(fn ($b) => DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter) === $quarterNumber)
            ->sum('net_amount');

        if ($importMode === 'cumulative_ytd') {
            $priorQuartersRel = (float) $existingHead->quarters()
                ->where('quarter_number', '<', $quarterNumber)
                ->sum('released_budget');
            $priorQuartersExp = (float) $existingHead->quarters()
                ->where('quarter_number', '<', $quarterNumber)
                ->sum('expenditure');

            $effectiveYtdExp = max($totalLinkedBillSum, $expenditure);
            $quarterRelDelta = max(0, $releasedBudget - $priorQuartersRel);
            $quarterExpDelta = max($quarterBillSum, max(0, $effectiveYtdExp - $priorQuartersExp));

            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $existingHead->id,
                    'quarter_number' => $quarterNumber,
                ],
                [
                    'department_id' => $department->id,
                    'financial_year' => $cleanYear,
                    'quarter_label' => $canonicalQuarter,
                    'released_budget' => $quarterRelDelta,
                    'ytd_released_budget' => $releasedBudget,
                    'expenditure' => $quarterExpDelta,
                    'ytd_expenditure' => $effectiveYtdExp,
                    'released_budget_balance' => $releasedBalance,
                    'remarks' => $remarks,
                ]
            );

            $latestQuarterRow = $existingHead->quarters()->reorder('quarter_number', 'desc')->first();
            $highestQuarterNum = (int) ($latestQuarterRow?->quarter_number ?? $quarterNumber);
            $annualReleased = $latestQuarterRow && $latestQuarterRow->ytd_released_budget !== null
                ? (float) $latestQuarterRow->ytd_released_budget
                : ((float) $existingHead->legacy_released_offset + (float) $existingHead->quarters()->sum('released_budget'));
            $annualExpenditure = max(
                $totalLinkedBillSum,
                (float) ($latestQuarterRow?->ytd_expenditure ?? $existingHead->quarters()->sum('expenditure'))
            );
            $annualClientBalance = $hasExplicitBalance && $latestQuarterRow
                ? (float) $latestQuarterRow->released_budget_balance
                : $existingHead->client_released_balance;
        } else {
            // Incremental mode: store quarter-specific release/balance and sum all quarters cleanly (re-imports replace this quarter in-place).
            $quarterExp = max($quarterBillSum, $expenditure);

            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $existingHead->id,
                    'quarter_number' => $quarterNumber,
                ],
                [
                    'department_id' => $department->id,
                    'financial_year' => $cleanYear,
                    'quarter_label' => $canonicalQuarter,
                    'released_budget' => $releasedBudget,
                    'ytd_released_budget' => null,
                    'expenditure' => $quarterExp,
                    'ytd_expenditure' => null,
                    'released_budget_balance' => $releasedBalance,
                    'remarks' => $remarks,
                ]
            );

            $highestQuarterNum = (int) ($existingHead->quarters()->max('quarter_number') ?? $quarterNumber);
            $annualReleased = (float) $existingHead->legacy_released_offset + (float) $existingHead->quarters()->sum('released_budget');
            $annualExpenditure = max($totalLinkedBillSum, (float) $existingHead->quarters()->sum('expenditure'));
            $annualClientBalance = null;
        }

        $existingHead->update([
            'year' => $cleanYear,
            'quarter' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($highestQuarterNum),
            'import_mode' => $importMode,
            'head_name' => $headName !== '' ? $headName : $existingHead->head_name,
            'bill_to_name' => $billToName ?: ($existingHead->bill_to_name ?: ($department->cost_center_description ?: $department->name)),
            'original_budget' => $existingOrig > 0 ? $existingOrig : $originalBudget,
            'released_budget' => $annualReleased,
            'expenditure' => $annualExpenditure,
            'client_released_balance' => $annualClientBalance,
            'remarks' => $remarks ?? $existingHead->remarks,
        ]);

        return ['head' => $existingHead->fresh(), 'created' => false];
    }

    public function individualImport(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::with('budgetHeads')->orderBy('code')->get();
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

        $departments = Department::with('budgetHeads')->orderBy('code')->get();
        $requestedHeadId = $request->query('head_id');
        if ($requestedHeadId) {
            $editingHead = $department->budgetHeads()->where('id', (int) $requestedHeadId)->firstOrFail();
        } else {
            $editingHead = $department->budgetHeads()->orderByDesc('updated_at')->orderByDesc('id')->first();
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
                $head->update([
                    'year' => $year,
                    'quarter' => $canonicalQuarter,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => ($validated['bill_to_name'] ?? null) ?: ($head->bill_to_name ?: $department->cost_center_description),
                    'original_budget' => $originalBudget,
                    'expenditure' => $expenditure,
                    'released_budget' => $releasedBudget,
                    'client_released_balance' => null,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            } else {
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
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $head->id,
                    'quarter_number' => $qNum,
                ],
                [
                    'department_id' => $department->id,
                    'financial_year' => $year,
                    'quarter_label' => $canonicalQuarter,
                    'released_budget' => $releasedBudget,
                    'ytd_released_budget' => $head->import_mode === 'cumulative_ytd' ? $releasedBudget : null,
                    'expenditure' => $expenditure,
                    'ytd_expenditure' => $head->import_mode === 'cumulative_ytd' ? $expenditure : null,
                    'released_budget_balance' => max(0, $releasedBudget - $expenditure),
                    'remarks' => $validated['remarks'] ?? null,
                ]
            );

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
