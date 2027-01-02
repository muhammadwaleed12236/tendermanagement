<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BudgetRelease;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\DepartmentBudgetHeadQuarter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DepartmentBudgetHeadController extends Controller
{
    /**
     * Get all budget heads for a department (JSON for modal / async)
     */
    public function index(Department $department, Request $request)
    {
        $year = $request->get('year', '');
        $heads = $department->budgetHeads()
            ->where(function ($q) use ($year) {
                if ($year && strtolower((string) $year) !== 'all') {
                    $q->where('year', $year);
                }
            })
            ->orderBy('head_code')
            ->get();

        $totalOriginal = (float) $heads->sum('original_budget');
        $totalReleased = (float) $heads->sum('released_budget');
        $totalExpenditure = (float) $heads->sum('expenditure');
        $totalBalance = max(0, $totalReleased - $totalExpenditure);

        return response()->json([
            'department' => [
                'id' => $department->id,
                'name' => $department->name,
                'code' => $department->code,
                'budget_allocated' => (float) $department->budget_allocated,
            ],
            'heads' => $heads,
            'totals' => [
                'original_budget' => $totalOriginal,
                'released_budget' => $totalReleased,
                'expenditure' => $totalExpenditure,
                'released_balance' => $totalBalance,
                'unallocated' => max(0, (float) $department->budget_allocated - $totalOriginal),
            ],
        ]);
    }

    /**
     * Get single budget head (JSON for edit modal)
     */
    public function show(DepartmentBudgetHead $budgetHead)
    {
        return response()->json([
            'success' => true,
            'head' => $budgetHead,
        ]);
    }

    /**
     * Store a new budget head for a department
     */
    public function store(Request $request, Department $department)
    {
        $validated = $request->validate([
            'year' => 'nullable|string|max:20',
            'quarter' => 'nullable|string|max:30',
            'head_code' => 'nullable|string|max:50',
            'head_name' => 'required|string|max:255',
            'original_budget' => 'nullable|numeric|min:0',
            'released_budget' => 'nullable|numeric|min:0',
            'expenditure' => 'nullable|numeric|min:0',
            'max_one_bill_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $year = DepartmentBudgetHeadQuarter::stripFyPrefix($validated['year'] ?? '2026-2027') ?: '2026-2027';
        $qNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($validated['quarter'] ?? '1st Qtr') ?? 1;
        $canonicalQuarter = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum);
        $headName = trim($validated['head_name']);
        $headCode = strtoupper(trim($validated['head_code'] ?? ''));

        // If head_code is empty, try to extract from head_name (e.g. "A03302-WATER" -> "A03302")
        if (empty($headCode) && preg_match('/^([A-Z0-9]+)\s*[-]/i', $headName, $matches)) {
            $headCode = strtoupper(trim($matches[1]));
            $trimmedDesc = trim(preg_replace('/^[A-Z0-9]+\s*[-]\s*/i', '', $headName));
            if ($trimmedDesc !== '') {
                $headName = $trimmedDesc;
            }
        }

        $origVal = isset($validated['original_budget']) ? (float) $validated['original_budget'] : 0.0;
        $relVal = isset($validated['released_budget']) ? (float) $validated['released_budget'] : 0.0;
        $expVal = isset($validated['expenditure']) ? (float) $validated['expenditure'] : 0.0;

        $yearNormKey = DepartmentBudgetHeadQuarter::normalizeYearKey($year);
        $importSvc = app(\App\Services\QuarterlyBudgetImportService::class);
        $existing = $headCode !== ''
            ? $importSvc->findMatchingHead($department->id, $yearNormKey, $headCode)
            : null;
        if (!$existing) {
            $existing = $importSvc->findMatchingHeadByName($department->id, $yearNormKey, $headName);
        }

        if ($existing) {
            $dupLabel = trim(($existing->head_code ? "[{$existing->head_code}] " : '') . $existing->head_name);
            $dupMsg = "Duplicate entry prevented: Account Head '{$dupLabel}' already exists for {$department->name}. Please edit the existing head instead.";
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $dupMsg,
                ], 422);
            }
            return back()->withInput()->with('error', $dupMsg);
        }

        $head = DepartmentBudgetHead::create([
            'department_id' => $department->id,
            'year' => $year,
            'quarter' => $canonicalQuarter,
            'head_code' => $headCode,
            'head_name' => $headName,
            'original_budget' => $origVal,
            'released_budget' => $relVal,
            'expenditure' => $expVal,
            'max_one_bill_limit' => (isset($validated['max_one_bill_limit']) && (float) $validated['max_one_bill_limit'] > 0) ? (float) $validated['max_one_bill_limit'] : null,
            'notes' => $validated['notes'] ?? null,
        ]);

        DepartmentBudgetHeadQuarter::updateOrCreate(
            [
                'department_budget_head_id' => $head->id,
                'quarter_number' => $qNum,
            ],
            [
                'department_id' => $department->id,
                'financial_year' => $year,
                'quarter_label' => $canonicalQuarter,
                'released_budget' => (float) $head->released_budget,
                'ytd_released_budget' => $head->import_mode === 'cumulative_ytd' ? (float) $head->released_budget : null,
                'expenditure' => (float) $head->expenditure,
                'ytd_expenditure' => $head->import_mode === 'cumulative_ytd' ? (float) $head->expenditure : null,
                'released_budget_balance' => max(0, (float) $head->released_budget - (float) $head->expenditure),
                'remarks' => "Direct row allocation added for {$canonicalQuarter}.",
            ]
        );

        $department->update([
            'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Budget head added successfully!',
                'id' => $head->id,
                'code' => $head->head_code,
                'name' => $head->head_name,
                'allocated_budget' => (float) $head->original_budget,
                'released_budget' => (float) $head->released_budget,
                'head' => $head,
            ]);
        }

        return back()->with('success', "Budget head '{$head->head_code} - {$head->head_name}' ({$canonicalQuarter}) added successfully!");
    }

    /**
     * Update an existing budget head
     */
    public function update(Request $request, DepartmentBudgetHead $budgetHead)
    {
        $validated = $request->validate([
            'head_name' => 'required|string|max:255',
            'head_code' => 'nullable|string|max:50',
            'original_budget' => 'nullable|numeric|min:0',
            'released_budget' => 'nullable|numeric|min:0',
            'expenditure' => 'nullable|numeric|min:0',
            'max_one_bill_limit' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $budgetHead->update([
            'head_name' => trim($validated['head_name']),
            'head_code' => isset($validated['head_code']) ? strtoupper(trim($validated['head_code'])) : $budgetHead->head_code,
            'original_budget' => isset($validated['original_budget']) ? (float)$validated['original_budget'] : $budgetHead->original_budget,
            'released_budget' => isset($validated['released_budget']) ? (float)$validated['released_budget'] : $budgetHead->released_budget,
            'expenditure' => isset($validated['expenditure']) ? (float)$validated['expenditure'] : $budgetHead->expenditure,
            'client_released_balance' => null,
            'max_one_bill_limit' => array_key_exists('max_one_bill_limit', $validated)
                ? ((isset($validated['max_one_bill_limit']) && (float) $validated['max_one_bill_limit'] > 0) ? (float) $validated['max_one_bill_limit'] : null)
                : $budgetHead->max_one_bill_limit,
            'notes' => array_key_exists('notes', $validated) ? $validated['notes'] : $budgetHead->notes,
        ]);

        $qNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($budgetHead->quarter) ?? 1;
        $existingQuartersCount = $budgetHead->quarters()->count();
        if ($existingQuartersCount <= 1) {
            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $budgetHead->id,
                    'quarter_number' => $qNum,
                ],
                [
                    'department_id' => $budgetHead->department_id,
                    'financial_year' => $budgetHead->year ?: '2026-2027',
                    'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum),
                    'released_budget' => (float) $budgetHead->released_budget,
                    'expenditure' => (float) $budgetHead->expenditure,
                ]
            );
        } else {
            // Preserve prior quarters and adjust delta onto latest quarter cleanly
            $priorRel = (float) $budgetHead->quarters()->where('quarter_number', '<', $qNum)->sum('released_budget');
            $priorExp = (float) $budgetHead->quarters()->where('quarter_number', '<', $qNum)->sum('expenditure');
            DepartmentBudgetHeadQuarter::updateOrCreate(
                [
                    'department_budget_head_id' => $budgetHead->id,
                    'quarter_number' => $qNum,
                ],
                [
                    'department_id' => $budgetHead->department_id,
                    'financial_year' => $budgetHead->year ?: '2026-2027',
                    'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum),
                    'released_budget' => max(0.0, (float) $budgetHead->released_budget - $priorRel),
                    'expenditure' => max(0.0, (float) $budgetHead->expenditure - $priorExp),
                ]
            );
        }
        $budgetHead = app(\App\Services\QuarterlyBudgetImportService::class)->reconcileHeadTotals($budgetHead);
        if ($budgetHead->department) {
            $budgetHead->department->update([
                'budget_allocated' => (float) $budgetHead->department->budgetHeads()->sum('original_budget'),
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Budget head updated successfully!',
                'head' => $budgetHead,
            ]);
        }

        return back()->with('success', "Budget head updated successfully!");
    }

    /**
     * Delete a single budget head safely (blocking if linked bills/financial records exist).
     */
    public function destroy(Request $request, DepartmentBudgetHead $budgetHead)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $linkedBillsCount = Bill::where('budget_head_id', $budgetHead->id)->count();
        $linkedReleasesCount = BudgetRelease::where('budget_head_id', $budgetHead->id)->count();
        if ($linkedBillsCount > 0 || $linkedReleasesCount > 0) {
            $msg = "Cannot delete budget head '{$budgetHead->head_name}' because it has associated "
                . ($linkedBillsCount > 0 ? "{$linkedBillsCount} bill(s)" : '')
                . ($linkedBillsCount > 0 && $linkedReleasesCount > 0 ? ' and ' : '')
                . ($linkedReleasesCount > 0 ? "{$linkedReleasesCount} budget release(s)" : '') . '.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $name = $budgetHead->head_name;
        $department = $budgetHead->department;
        $budgetHead->delete();

        if ($department) {
            $department->update([
                'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
            ]);
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Budget head '{$name}' deleted successfully!",
            ]);
        }

        return back()->with('success', "Budget head '{$name}' removed!");
    }

    /**
     * Bulk delete multiple selected budget heads for a department safely.
     */
    public function bulkDestroy(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'head_ids' => 'required|array|min:1',
            'head_ids.*' => 'integer|min:1',
        ], [
            'head_ids.required' => 'Please select at least one budget head record to delete.',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['head_ids'])));
        $heads = DepartmentBudgetHead::where('department_id', $department->id)
            ->whereIn('id', $ids)
            ->get();

        if ($heads->isEmpty()) {
            return back()->with('error', 'No matching budget head records were found for deletion.');
        }

        // Protect heads that have linked bills or financial releases.
        $protectedLabels = [];
        foreach ($heads as $head) {
            $hasBills = Bill::where('budget_head_id', $head->id)->exists();
            $hasReleases = BudgetRelease::where('budget_head_id', $head->id)->exists();
            if ($hasBills || $hasReleases) {
                $protectedLabels[] = $head->head_code ?: $head->head_name;
            }
        }

        if (!empty($protectedLabels)) {
            $list = implode(', ', $protectedLabels);
            return back()->with(
                'error',
                "Cannot delete selected budget record(s) [{$list}] because they have linked bills or financial release records. Unselect protected rows before deleting."
            );
        }

        $deletedCount = 0;
        DB::transaction(function () use ($heads, $department, &$deletedCount) {
            foreach ($heads as $head) {
                $head->delete();
                $deletedCount++;
            }

            $department->update([
                'budget_allocated' => (float) $department->budgetHeads()->sum('original_budget'),
            ]);

            ActivityLog::record(
                action: 'deleted',
                module: 'Department Budget Allocations',
                description: "Bulk deleted {$deletedCount} budget allocation record(s) from department [{$department->name}] ({$department->code})."
            );
        });

        return back()->with('success', "Successfully deleted {$deletedCount} selected budget record(s).");
    }
}
