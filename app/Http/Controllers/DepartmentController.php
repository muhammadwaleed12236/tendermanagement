<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\DepartmentBudgetHeadQuarter;
use App\Services\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Department::withCount(['tenders', 'bills', 'budgetHeads']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('head_of_department', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $departments = (clone $query)->orderBy('id', 'asc')->paginate($perPage)->withQueryString();
        $cardDepartments = (clone $query)->orderBy('id', 'asc')->get();

        $totalDepartments = Department::count();
        $activeDepartments = Department::where('status', 'active')->count();
        $activeTrackingPct = $totalDepartments > 0 ? (int) round(($activeDepartments / $totalDepartments) * 100) : 0;

        return view('departments.index', compact(
            'departments',
            'cardDepartments',
            'totalDepartments',
            'activeDepartments',
            'activeTrackingPct',
            'search',
            'status',
            'perPage'
        ));
    }

    public function create(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized. Only admins can create departments.');
        }

        $backUrl = $this->resolveSafeReturnUrl($request, route('departments.index'));

        return view('departments.create', compact('backUrl'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code',
            'cost_center_description' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'head_of_department' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'return_to' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['budget_allocated'] = 0;

        $returnTo = $validated['return_to'] ?? null;
        unset($validated['return_to']);

        $dept = Department::create($validated);

        \App\Models\ActivityLog::record(
            action: 'created',
            module: 'Departments',
            description: "Created department [{$dept->name}] ({$dept->code}).",
            subject: $dept
        );

        $redirectUrl = $this->sanitizeRedirectUrl($returnTo, route('departments.index'));

        return redirect($redirectUrl)->with('success', "Department '{$dept->name}' ({$dept->code}) created successfully.");
    }

    public function show(Request $request, Department $department)
    {
        $department->load(['releases.creator', 'bills.vendor', 'budgetHeads.quarters']);
        $totalAllocated = $department->originalBudgetTotal();
        $totalReleased = $department->releasedBudgetTotal();
        $totalSpent = $department->expenditureTotal();
        $availableReleased = $department->releasedBalanceTotal();
        $unreleased = max(0, $totalAllocated - $totalReleased);
        $allHeads = $department->budgetHeads()->with('quarters')->orderBy('head_code')->get();

        // Ensure Detail Object Desc Statement shows strictly ONE latest-quarter row per budget head
        // (preserving any historical/duplicate DB rows safely for summary & audit without duplicate display).
        $budgetHeads = $allHeads
            ->groupBy(function ($head) {
                $yrKey = DepartmentBudgetHeadQuarter::normalizeYearKey((string) $head->year);
                $codeKey = DepartmentBudgetHeadQuarter::normalizeHeadCode($head->head_code ?: $head->head_name);
                return $yrKey . '|' . $codeKey;
            })
            ->map(function ($group) {
                return $group->sort(function ($a, $b) {
                    $qA = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($a->quarter) ?? 0;
                    $qB = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter) ?? 0;
                    if ($qA !== $qB) {
                        return $qB <=> $qA;
                    }
                    $cmpTime = ($b->updated_at?->timestamp ?? 0) <=> ($a->updated_at?->timestamp ?? 0);
                    return $cmpTime !== 0 ? $cmpTime : ($b->id <=> $a->id);
                })->first();
            })
            ->values();

        $availableYears = $budgetHeads->pluck('year')
            ->filter()
            ->map(fn ($y) => DepartmentBudgetHeadQuarter::stripFyPrefix((string) $y))
            ->unique()
            ->values();

        $requestedYear = DepartmentBudgetHeadQuarter::stripFyPrefix((string) $request->query('year', ''));
        $selectedYear = $requestedYear !== ''
            ? $requestedYear
            : ($availableYears->last() ?? '2026-2027');

        $selectedYearNorm = DepartmentBudgetHeadQuarter::normalizeYearKey($selectedYear);
        $yearQuarterRows = DepartmentBudgetHeadQuarter::where('department_id', $department->id)
            ->get()
            ->filter(fn (DepartmentBudgetHeadQuarter $q) => DepartmentBudgetHeadQuarter::normalizeYearKey($q->financial_year) === $selectedYearNorm);

        $maxImportedQuarter = (int) ($yearQuarterRows->max('quarter_number') ?? 0);
        $nextQuarterNum = $maxImportedQuarter > 0 && $maxImportedQuarter < 4 ? ($maxImportedQuarter + 1) : ($maxImportedQuarter === 4 ? 4 : 1);
        $nextQuarterLabel = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($nextQuarterNum);

        // Clean total metrics synced directly to consolidated visible heads when present
        if ($budgetHeads->isNotEmpty()) {
            $totalAllocated = (float) $budgetHeads->sum('original_budget');
            $totalReleased = (float) $budgetHeads->sum('released_budget');
            $headsExp = (float) $budgetHeads->sum('expenditure');
            $unheadedPaid = (float) $department->bills->whereNull('budget_head_id')->where('status', 'paid')->sum('net_amount');
            $totalSpent = $headsExp + $unheadedPaid;
            $availableReleased = (float) max(0, $budgetHeads->sum(fn ($h) => (float) $h->released_balance) - $unheadedPaid);
            $unreleased = max(0, $totalAllocated - $totalReleased);
        }

        $fourQuarterSummary = collect([1, 2, 3, 4])->map(function (int $qNum) use ($yearQuarterRows) {
            $matching = $yearQuarterRows->where('quarter_number', $qNum);
            return [
                'quarter_number' => $qNum,
                'quarter_name' => DepartmentBudgetHeadQuarter::fullQuarterName($qNum),
                'short_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum),
                'has_data' => $matching->isNotEmpty(),
                'expenditure' => (float) $matching->sum('expenditure'),
                'released_budget' => (float) $matching->sum('released_budget'),
                'released_budget_balance' => (float) $matching->sum('released_budget_balance'),
            ];
        });

        $fromContext = (string) $request->query('from', '');
        if ($fromContext === '') {
            $refPath = (string) parse_url((string) $request->headers->get('referer'), PHP_URL_PATH);
            if (str_starts_with($refPath, '/department-budget-allocations')) {
                $fromContext = 'allocations';
            } elseif (str_starts_with($refPath, '/budget-releases')) {
                $fromContext = 'releases';
            }
        }

        if ($fromContext === 'allocations') {
            $backUrl = $this->resolveSafeReturnUrl($request, route('department-budgets.index'));
            $backLabel = 'Back to Budget Allocations';
        } elseif ($fromContext === 'releases') {
            $backUrl = $this->resolveSafeReturnUrl($request, route('releases.index'));
            $backLabel = 'Back to Budget Releases';
        } else {
            $backUrl = $this->resolveSafeReturnUrl($request, route('departments.index'));
            $backLabel = 'Back to Departments';
        }

        return view('departments.show', compact(
            'department',
            'totalAllocated',
            'totalReleased',
            'totalSpent',
            'availableReleased',
            'unreleased',
            'budgetHeads',
            'availableYears',
            'selectedYear',
            'nextQuarterLabel',
            'fourQuarterSummary',
            'backUrl',
            'backLabel',
            'fromContext'
        ));
    }

    public function exportReport(Request $request, Department $department)
    {
        $budgetHeads = $department->budgetHeads()->orderBy('head_code')->get();

        $headers = [
            'S.No.',
            'Cost Center',
            'Department Name',
            'Financial Year',
            'Quarter',
            'Account / Object Code',
            'Detail Object Desc',
            'Original Budget (PKR)',
            'Expenditure (PKR)',
            'Released Budget (PKR)',
            'Released Budget Balance (PKR)',
        ];

        $rows = [];
        foreach ($budgetHeads as $idx => $head) {
            $rows[] = [
                $idx + 1,
                $department->code,
                $department->name,
                DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year),
                $head->quarter ?: '-',
                $head->head_code ?: '-',
                $head->head_name,
                (float) $head->original_budget,
                (float) $head->expenditure,
                (float) $head->released_budget,
                (float) $head->released_balance,
            ];
        }

        if ($budgetHeads->isNotEmpty()) {
            $rows[] = [
                '',
                '',
                'TOTAL',
                '',
                '',
                '',
                '',
                (float) $budgetHeads->sum('original_budget'),
                (float) $budgetHeads->sum('expenditure'),
                (float) $budgetHeads->sum('released_budget'),
                (float) $budgetHeads->sum(fn ($h) => (float) $h->released_balance),
            ];
        }

        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $department->code) ?: 'dept';
        $tmpFile = XlsxExporter::generate($headers, $rows, substr($safeCode . ' Budget Report', 0, 31));
        $filename = 'department-budget-report-' . strtolower($safeCode) . '-' . now()->format('Y-m-d-His') . '.xlsx';

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function edit(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $backUrl = $this->resolveSafeReturnUrl($request, route('departments.index'));

        return view('departments.create', compact('department', 'backUrl'));
    }

    public function update(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code,' . $department->id,
            'cost_center_description' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'head_of_department' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
            'return_to' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $returnTo = $validated['return_to'] ?? null;
        unset($validated['return_to']);

        $department->update($validated);

        \App\Models\ActivityLog::record(
            action: 'updated',
            module: 'Departments',
            description: "Updated department [{$department->name}] ({$department->code}).",
            subject: $department
        );

        $redirectUrl = $this->sanitizeRedirectUrl($returnTo, route('departments.index'));

        return redirect($redirectUrl)->with('success', "Department '{$department->name}' ({$department->code}) updated successfully.");
    }

    public function destroy(Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $dependencies = [];
        if ($department->budgetHeads()->exists()) {
            $dependencies[] = 'budget allocation heads';
        }
        if ($department->releases()->exists()) {
            $dependencies[] = 'budget releases';
        }
        if ($department->bills()->exists()) {
            $dependencies[] = 'bills/invoices';
        }
        if ($department->tenders()->exists()) {
            $dependencies[] = 'tenders';
        }

        if (!empty($dependencies)) {
            return redirect()->route('departments.index')->with(
                'error',
                "Cannot delete department '{$department->name}' ({$department->code}) because it has associated " . implode(', ', $dependencies) . '.'
            );
        }

        $name = $department->name;
        $code = $department->code;

        try {
            $department->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('departments.index')->with(
                'error',
                "Cannot delete department '{$name}' ({$code}) because it is referenced by existing financial or operational records."
            );
        }

        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Departments',
            description: "Deleted department [{$name}] ({$code}).",
            properties: ['name' => $name, 'code' => $code]
        );

        return redirect()->route('departments.index')->with('success', "Department '{$name}' deleted successfully.");
    }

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
