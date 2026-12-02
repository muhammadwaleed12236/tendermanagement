<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BudgetRelease;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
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

    public function bulkImport()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::orderBy('code')->get(['id', 'code', 'name', 'cost_center_description', 'status']);

        return view('department_budgets.bulk_import', compact('departments'));
    }

    public function storeBulkImport(Request $request)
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
            return back()->withInput()->with('error', 'No valid budget rows found to import.');
        }

        $deptByCode = Department::all()->keyBy(fn ($d) => strtoupper(trim($d->code)));
        $importedCount = 0;

        try {
            DB::transaction(function () use ($rows, $validated, $deptByCode, &$importedCount) {
                $seenKeys = [];
                $affectedDepartmentIds = [];

                foreach ($rows as $idx => $row) {
                    $rowNum = $idx + 1;
                    $rowYear = trim((string) ($row['year'] ?? $validated['financial_year']));
                    $rowQuarter = trim((string) ($row['quarter'] ?? $validated['quarter']));
                    $costCenter = strtoupper(trim((string) ($row['cost_center'] ?? '')));
                    $accountHead = strtoupper(trim((string) ($row['account_head'] ?? '')));
                    $headDesc = trim((string) ($row['head_description'] ?? ''));

                    $originalBudget = is_numeric($row['original_budget'] ?? null) ? (float) $row['original_budget'] : -1;
                    $expenditure = is_numeric($row['expenditure'] ?? 0) ? (float) $row['expenditure'] : -1;
                    $releasedBudget = is_numeric($row['released_budget'] ?? null) ? (float) $row['released_budget'] : -1;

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

                    if ($rowYear === '' || $rowQuarter === '') {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Financial Year and Quarter are required.",
                        ]);
                    }

                    if ($originalBudget < 0 || $expenditure < 0 || $releasedBudget < 0) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Budget and expenditure amounts must be non-negative numbers.",
                        ]);
                    }

                    /** @var Department $dept */
                    $dept = $deptByCode->get($costCenter);
                    $dupKey = "{$dept->id}|{$rowYear}|{$rowQuarter}|{$accountHead}";
                    if (isset($seenKeys[$dupKey])) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Duplicate Account Head '{$accountHead}' for {$costCenter} ({$rowYear} / {$rowQuarter}) in pasted data.",
                        ]);
                    }
                    $seenKeys[$dupKey] = true;

                    $exists = DepartmentBudgetHead::where('department_id', $dept->id)
                        ->where('year', $rowYear)
                        ->where('quarter', $rowQuarter)
                        ->where('head_code', $accountHead)
                        ->exists();

                    if ($exists) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Budget head '{$accountHead}' for {$costCenter} ({$rowYear} / {$rowQuarter}) is already imported.",
                        ]);
                    }

                    DepartmentBudgetHead::create([
                        'department_id' => $dept->id,
                        'year' => $rowYear,
                        'quarter' => $rowQuarter,
                        'head_code' => $accountHead,
                        'head_name' => $headDesc,
                        'bill_to_name' => $dept->cost_center_description,
                        'original_budget' => $originalBudget,
                        'expenditure' => $expenditure,
                        'released_budget' => $releasedBudget,
                        'remarks' => "Bulk Excel Import ({$rowYear} - {$rowQuarter})",
                    ]);

                    $affectedDepartmentIds[$dept->id] = $dept;
                    $importedCount++;
                }

                foreach ($affectedDepartmentIds as $dept) {
                    $dept->update([
                        'budget_allocated' => (float) $dept->budgetHeads()->sum('original_budget'),
                    ]);
                }

                ActivityLog::record(
                    action: 'created',
                    module: 'Department Budget Allocations',
                    description: "Bulk imported {$importedCount} budget heads for FY {$validated['financial_year']} ({$validated['quarter']})."
                );
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Bulk import failed: ' . $e->getMessage());
        }

        return redirect()->route('department-budgets.index')
            ->with('success', "Successfully imported {$importedCount} budget head(s) into Department Budget Allocations.");
    }

    public function individualImport(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::with('budgetHeads')->orderBy('code')->get();
        $selectedDepartmentId = $request->query('department_id');

        return view('department_budgets.individual_import', compact('departments', 'selectedDepartmentId'));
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
        $year = trim($validated['financial_year']);
        $quarter = trim($validated['quarter']);
        $originalBudget = (float) $validated['original_budget'];
        $expenditure = (float) ($validated['expenditure'] ?? 0);
        $releaseBudget = (float) $validated['release_budget'];

        DB::transaction(function () use ($validated, $department, $headCode, $headName, $year, $quarter, $originalBudget, $expenditure, $releaseBudget) {
            $existingHead = DepartmentBudgetHead::where('department_id', $department->id)
                ->where('year', $year)
                ->where('head_code', $headCode)
                ->first();

            if ($existingHead) {
                $previousReleased = (float) $existingHead->released_budget;
                $newReleased = $previousReleased + $releaseBudget;

                $existingHead->update([
                    'quarter' => $quarter,
                    'head_name' => $headName,
                    'bill_to_name' => $validated['bill_to_name'] ?: ($existingHead->bill_to_name ?: $department->cost_center_description),
                    'original_budget' => $originalBudget > 0 ? $originalBudget : $existingHead->original_budget,
                    'expenditure' => $expenditure > 0 ? $expenditure : $existingHead->expenditure,
                    'released_budget' => $newReleased,
                    'remarks' => $validated['remarks'] ?? $existingHead->remarks,
                ]);
                $head = $existingHead;
            } else {
                $previousReleased = 0;
                $newReleased = $releaseBudget;

                $head = DepartmentBudgetHead::create([
                    'department_id' => $department->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => $validated['bill_to_name'] ?: $department->cost_center_description,
                    'original_budget' => $originalBudget,
                    'expenditure' => $expenditure,
                    'released_budget' => $newReleased,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            BudgetRelease::create([
                'department_id' => $department->id,
                'budget_head_id' => $head->id,
                'financial_year' => $year,
                'quarter' => $quarter,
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
                description: "Released PKR " . number_format($releaseBudget, 2) . " under head [{$headCode}] for [{$department->name}] ({$year} - {$quarter}).",
                subject: $head
            );
        });

        return redirect()->route('department-budgets.index')
            ->with('success', "Budget head '{$headCode}' allocated and PKR " . number_format($releaseBudget, 2) . " released for {$department->name}.");
    }

    public function edit(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $departments = Department::with('budgetHeads')->orderBy('code')->get();
        $deptHeads = $department->budgetHeads()->orderByDesc('id')->get();
        $requestedHeadId = $request->query('head_id');
        $editingHead = $requestedHeadId
            ? $deptHeads->firstWhere('id', (int) $requestedHeadId)
            : $deptHeads->first();

        return view('department_budgets.individual_import', [
            'departments' => $departments,
            'selectedDepartmentId' => $department->id,
            'isEdit' => true,
            'editingDepartment' => $department,
            'editingHead' => $editingHead,
            'deptHeads' => $deptHeads,
        ]);
    }

    public function update(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'budget_head_id' => 'nullable|integer',
            'financial_year' => 'required|string|max:20',
            'quarter' => 'required|string|max:30',
            'head_code' => 'required|string|max:50',
            'head_name' => 'required|string|max:255',
            'bill_to_name' => 'nullable|string|max:1000',
            'original_budget' => 'required|numeric|min:0',
            'expenditure' => 'nullable|numeric|min:0',
            'release_budget' => 'required|numeric|min:0',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $headCode = strtoupper(trim($validated['head_code']));
        $headName = trim($validated['head_name']);
        $year = trim($validated['financial_year']);
        $quarter = trim($validated['quarter']);
        $originalBudget = (float) $validated['original_budget'];
        $expenditure = (float) ($validated['expenditure'] ?? 0);
        $releasedBudget = (float) $validated['release_budget'];

        DB::transaction(function () use ($validated, $department, $headCode, $headName, $year, $quarter, $originalBudget, $expenditure, $releasedBudget) {
            $budgetHeadId = !empty($validated['budget_head_id']) ? (int) $validated['budget_head_id'] : null;

            if ($budgetHeadId) {
                $head = DepartmentBudgetHead::where('department_id', $department->id)->findOrFail($budgetHeadId);
                $head->update([
                    'year' => $year,
                    'quarter' => $quarter,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => $validated['bill_to_name'] ?: ($head->bill_to_name ?: $department->cost_center_description),
                    'original_budget' => $originalBudget,
                    'expenditure' => $expenditure,
                    'released_budget' => $releasedBudget,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            } else {
                $head = DepartmentBudgetHead::create([
                    'department_id' => $department->id,
                    'year' => $year,
                    'quarter' => $quarter,
                    'head_code' => $headCode,
                    'head_name' => $headName,
                    'bill_to_name' => $validated['bill_to_name'] ?: $department->cost_center_description,
                    'original_budget' => $originalBudget,
                    'expenditure' => $expenditure,
                    'released_budget' => $releasedBudget,
                    'remarks' => $validated['remarks'] ?? null,
                ]);
            }

            $department->update([
                'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
            ]);

            ActivityLog::record(
                action: 'updated',
                module: 'Department Budget Allocations',
                description: "Updated individual budget allocation [{$headCode}] for [{$department->name}] ({$year} - {$quarter}). Original: PKR " . number_format($originalBudget, 2) . ", Released: PKR " . number_format($releasedBudget, 2) . ".",
                subject: $head
            );
        });

        return redirect()->route('department-budgets.index')
            ->with('success', "Individual budget '{$headCode}' updated successfully for {$department->name}.");
    }
}
