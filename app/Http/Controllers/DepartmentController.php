<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BudgetRelease;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\DepartmentBudgetHeadQuarter;
use App\Services\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
            'commission_applicable' => 'nullable|boolean',
            'commission_type' => 'nullable|in:percentage,fixed',
            'commission_basis' => 'nullable|in:bill_amount,cheque_amount',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'commission_fixed_amount' => 'nullable|numeric|min:0',
            'return_to' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['budget_allocated'] = 0;
        $validated['commission_applicable'] = $request->boolean('commission_applicable');
        if (!$validated['commission_applicable']) {
            $validated['commission_type'] = null;
            $validated['commission_basis'] = null;
            $validated['commission_rate'] = null;
            $validated['commission_fixed_amount'] = null;
        } elseif (($validated['commission_type'] ?? 'percentage') === 'fixed') {
            $validated['commission_basis'] = null;
            $validated['commission_rate'] = null;
        } else {
            $validated['commission_type'] = 'percentage';
            $validated['commission_basis'] = ($validated['commission_basis'] ?? 'bill_amount') === 'cheque_amount' ? 'cheque_amount' : 'bill_amount';
            $validated['commission_fixed_amount'] = null;
        }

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
        $budgetHeads = $this->resolveConsolidatedBudgetHeads($department);

        $availableYears = $budgetHeads->pluck('year')
            ->filter()
            ->map(fn ($y) => DepartmentBudgetHeadQuarter::stripFyPrefix((string) $y))
            ->unique()
            ->sortBy(fn ($y) => DepartmentBudgetHeadQuarter::normalizeYearKey((string) $y))
            ->values();

        $requestedYearRaw = trim((string) $request->query('year', ''));
        $requestedYear = strtolower($requestedYearRaw) === 'all'
            ? 'all'
            : DepartmentBudgetHeadQuarter::stripFyPrefix($requestedYearRaw);

        $hasBlankYearHeads = $budgetHeads->contains(fn ($h) => trim((string) $h->year) === '');
        if ($requestedYear !== '') {
            $selectedYear = $requestedYear;
        } else {
            // When heads span multiple years or include un-yeared entries (e.g. standard heads + POL heads), default to 'all' so totals match Budget Allocations
            $selectedYear = ($availableYears->count() > 1 || ($availableYears->isNotEmpty() && $hasBlankYearHeads))
                ? 'all'
                : ($availableYears->last() ?? '2026-2027');
        }
        $selectedYearNorm = $selectedYear === 'all' ? 'ALL' : DepartmentBudgetHeadQuarter::normalizeYearKey($selectedYear);
        $modalFinancialYear = ($selectedYear !== 'all' && preg_match('/\d{4}/', $selectedYear))
            ? $selectedYear
            : ($availableYears->last() ?? '2026-2027');

        // Clean year-scoped (or All-Years consolidated) metrics synced strictly across KPIs, 4-Quarter Summary, and Head Details
        if ($selectedYear === 'all') {
            $yearBudgetHeads = $budgetHeads->values();
        } else {
            $yearBudgetHeads = $budgetHeads->filter(function ($h) use ($selectedYearNorm) {
                return DepartmentBudgetHeadQuarter::normalizeYearKey((string) $h->year) === $selectedYearNorm;
            })->values();
            if ($yearBudgetHeads->isEmpty()) {
                $yearBudgetHeads = $budgetHeads->values();
            }
        }

        $activeHeadIds = $yearBudgetHeads->pluck('id')->all();
        $matchesSelectedYear = function (?string $rawYear) use ($selectedYear, $selectedYearNorm): bool {
            if ($selectedYear === 'all') {
                return true;
            }
            $hk = DepartmentBudgetHeadQuarter::normalizeYearKey((string) $rawYear);
            if ($hk === $selectedYearNorm) {
                return true;
            }
            if (preg_match('/^(\d{4})(?:-(\d{4}))?$/', $selectedYearNorm, $ym)) {
                $startYear = $ym[1];
                return strlen($selectedYearNorm) > 4
                    ? ($hk === $startYear)
                    : str_starts_with($hk, $startYear . '-');
            }
            return false;
        };

        $yearQuarterRows = DepartmentBudgetHeadQuarter::where('department_id', $department->id)
            ->whereIn('department_budget_head_id', $activeHeadIds)
            ->get()
            ->filter(fn (DepartmentBudgetHeadQuarter $q) => $matchesSelectedYear($q->financial_year));

        $maxImportedQuarter = (int) ($yearQuarterRows->max('quarter_number') ?? 0);
        if ($maxImportedQuarter === 0 && $yearBudgetHeads->isNotEmpty()) {
            $maxImportedQuarter = (int) ($yearBudgetHeads->map(fn ($h) => DepartmentBudgetHeadQuarter::normalizeQuarterNumber($h->quarter) ?? 0)->max() ?? 0);
        }
        $nextQuarterNum = $maxImportedQuarter > 0 && $maxImportedQuarter < 4 ? ($maxImportedQuarter + 1) : ($maxImportedQuarter === 4 ? 4 : 1);
        $nextQuarterLabel = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($nextQuarterNum);
        $selectedQuarter = (string) $request->query('quarter', 'all');
        $latestQuarterText = $maxImportedQuarter > 0
            ? match ($maxImportedQuarter) {
                1 => '1st Quarter',
                2 => '2nd Quarter',
                3 => '3rd Quarter',
                4 => '4th Quarter',
                default => $nextQuarterLabel,
            }
            : 'Initial Allocation';

        // Recompute exact head-based totals + quarter expenditure attribution from non-cancelled bills
        $activeHeadIdsLookup = array_flip($activeHeadIds);
        $deptBillsAll = $department->bills->where('status', '!=', 'cancelled');
        $yearFilteredBills = $deptBillsAll->filter(function ($b) use ($activeHeadIdsLookup) {
            return $b->budget_head_id === null || isset($activeHeadIdsLookup[$b->budget_head_id]);
        });
        $billsByQuarter = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        $billsByHeadQuarter = [];
        foreach ($yearFilteredBills as $b) {
            $bQNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter)
                ?? ($b->bill_date ? DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($b->bill_date->toDateString())) : null)
                ?? ($b->invoice_date ? DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($b->invoice_date->toDateString())) : null)
                ?? 1;
            $amt = (float) ($b->net_amount ?? 0);
            $billsByQuarter[$bQNum] = ($billsByQuarter[$bQNum] ?? 0.0) + $amt;
            if ($b->budget_head_id) {
                $billsByHeadQuarter[$b->budget_head_id][$bQNum] = ($billsByHeadQuarter[$b->budget_head_id][$bQNum] ?? 0.0) + $amt;
            }
        }

        // Attribute per-quarter allocations & exact non-duplicating bill expenditure per head
        $qOrigByQtr = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        $qRelByQtr = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        $qExpByQtr = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        $reconciledPerHead = [];

        foreach ($yearBudgetHeads as $h) {
            $qRows = $h->quarters
                ->filter(fn ($qr) => $matchesSelectedYear($qr->financial_year))
                ->filter(fn ($qr) => (int) $qr->quarter_number >= 1 && (int) $qr->quarter_number <= 4)
                ->sortBy('quarter_number')
                ->values();

            $headPrimaryQ = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($h->quarter);
            $firstQ = $qRows->isNotEmpty()
                ? (int) $qRows->first()->quarter_number
                : ($headPrimaryQ ?: 1);
            $latestQ = $qRows->isNotEmpty()
                ? (int) $qRows->last()->quarter_number
                : ($headPrimaryQ ?: 1);

            // Annual Original Budget ceiling stays visible across every allocated quarter (Q1..Q4) without zeroing
            if ($qRows->isNotEmpty()) {
                foreach ($qRows as $qr) {
                    $qOrigByQtr[(int) $qr->quarter_number] += (float) $h->original_budget;
                }
            } else {
                $qOrigByQtr[$firstQ] += (float) $h->original_budget;
            }

            // Released Budget: preserve earlier quarters' releases and reconcile any delta on latest quarter
            $headPerQRel = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
            $headRelTarget = (float) $h->released_budget;
            if ($qRows->isNotEmpty()) {
                $qRelSum = (float) $qRows->sum('released_budget');
                if (abs($qRelSum - $headRelTarget) < 0.05) {
                    foreach ($qRows as $qr) {
                        $headPerQRel[(int) $qr->quarter_number] += (float) $qr->released_budget;
                    }
                } else {
                    $remainingRel = $headRelTarget;
                    foreach ($qRows as $qr) {
                        $qn = (int) $qr->quarter_number;
                        $take = min($remainingRel, max(0.0, (float) $qr->released_budget));
                        $headPerQRel[$qn] += $take;
                        $remainingRel = max(0.0, $remainingRel - $take);
                    }
                    if ($remainingRel > 0.001) {
                        $headPerQRel[$latestQ] += $remainingRel;
                    }
                }
            } else {
                $headPerQRel[$latestQ] += $headRelTarget;
            }
            foreach ($headPerQRel as $qn => $val) {
                $qRelByQtr[$qn] += $val;
            }

            // Expenditure: credit bills strictly to their own bill quarter, and avoid duplicating Q1 bills into Q2/Q3/Q4
            $headPerQExp = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
            $headBills = $billsByHeadQuarter[$h->id] ?? [];
            $headBillsTotal = array_sum($headBills);
            foreach ($headBills as $qn => $qAmt) {
                $qnInt = (int) $qn;
                if ($qnInt >= 1 && $qnInt <= 4) {
                    $headPerQExp[$qnInt] += (float) $qAmt;
                }
            }
            $nonBillExp = max(0.0, (float) $h->expenditure - $headBillsTotal);
            if ($nonBillExp > 0.001) {
                if ($qRows->isNotEmpty()) {
                    $remainingNonBill = $nonBillExp;
                    foreach ($qRows as $qr) {
                        $qn = (int) $qr->quarter_number;
                        $qStoredNonBill = max(0.0, (float) $qr->expenditure - (float) ($headBills[$qn] ?? 0.0));
                        $takeExp = min($remainingNonBill, $qStoredNonBill);
                        $headPerQExp[$qn] += $takeExp;
                        $remainingNonBill = max(0.0, $remainingNonBill - $takeExp);
                    }
                    if ($remainingNonBill > 0.001) {
                        $headPerQExp[$latestQ] += $remainingNonBill;
                    }
                } else {
                    $headPerQExp[$latestQ] += $nonBillExp;
                }
            }
            foreach ($headPerQExp as $qn => $val) {
                $qExpByQtr[$qn] += $val;
            }

            $reconciledPerHead[$h->id] = [
                'qRows' => $qRows->keyBy('quarter_number'),
                'rel' => $headPerQRel,
                'exp' => $headPerQExp,
            ];
        }
        // Include unheaded bills under their recorded quarter cleanly
        foreach ($yearFilteredBills->whereNull('budget_head_id') as $ub) {
            $ubQ = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($ub->quarter) ?? 1;
            $qExpByQtr[$ubQ] += (float) ($ub->net_amount ?? 0);
        }

        // Reconcile Current Budget Position KPIs & Summary Footer directly (annual Original ceiling is NOT multiplied by quarters)
        if ($yearBudgetHeads->isNotEmpty()) {
            $totalAllocated = round((float) $yearBudgetHeads->sum('original_budget'), 2);
            $totalReleased = round(array_sum($qRelByQtr), 2);
            $totalSpent = round(array_sum($qExpByQtr), 2);
            $availableReleased = round(max(0.0, $totalReleased - $totalSpent), 2);
            $unreleased = round(max(0.0, $totalAllocated - $totalReleased), 2);
        }

        $yParts = explode('-', $modalFinancialYear);
        $yStart = (int) (preg_replace('/\D/', '', (string) ($yParts[0] ?? '')) ?: date('Y'));
        $yEnd = isset($yParts[1]) && preg_match('/\d{4}/', $yParts[1]) ? (int) $yParts[1] : ($yStart + 1);
        $fiscalDates = [
            1 => sprintf('01-Jul-%d', $yStart),
            2 => sprintf('01-Oct-%d', $yStart),
            3 => sprintf('01-Jan-%d', $yEnd),
            4 => sprintf('01-Apr-%d', $yEnd),
        ];
        $defaultDescriptions = [
            1 => 'Initial budget allocation for 1st Qtr.',
            2 => 'Additional budget allocation for 2nd Qtr.',
            3 => 'Additional budget allocation for 3rd Qtr.',
            4 => 'Additional budget allocation for 4th Qtr.',
        ];

        $runningPool = 0.0;
        $fourQuarterSummary = collect([1, 2, 3, 4])->map(function (int $qNum) use ($yearQuarterRows, $qOrigByQtr, $qRelByQtr, $qExpByQtr, $fiscalDates, $defaultDescriptions, &$runningPool) {
            $matching = $yearQuarterRows->where('quarter_number', $qNum);
            $original = round($qOrigByQtr[$qNum] ?? 0.0, 2);
            $released = round($qRelByQtr[$qNum] ?? 0.0, 2);
            $expenditure = round($qExpByQtr[$qNum] ?? 0.0, 2);
            $hasAllocation = $matching->isNotEmpty() || $original > 0 || $released > 0;
            $hasActivity = $hasAllocation || $expenditure > 0;

            $runningPool += ($released - $expenditure);
            $balance = $hasActivity ? round(max(0.0, $released - $expenditure), 2) : 0.0;
            if (!$hasAllocation && $expenditure > 0 && $runningPool >= 0) {
                $balance = round($runningPool, 2);
            }
            $latestUpdated = $matching->max('updated_at');
            $customRemark = $matching->pluck('remarks')->filter()->first();

            return [
                'quarter_number' => $qNum,
                'quarter_name' => DepartmentBudgetHeadQuarter::fullQuarterName($qNum),
                'short_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum),
                'date_label' => $hasAllocation && $latestUpdated
                    ? \Carbon\Carbon::parse($latestUpdated)->format('d-M-Y')
                    : ($fiscalDates[$qNum] ?? '—'),
                'description' => $hasAllocation
                    ? ($customRemark ?: ($defaultDescriptions[$qNum] ?? ('Quarterly budget update for ' . DepartmentBudgetHeadQuarter::fullQuarterName($qNum) . '.')))
                    : ($expenditure > 0
                        ? ('Bills expenditure recorded during ' . DepartmentBudgetHeadQuarter::fullQuarterName($qNum) . ' against carry-forward budget.')
                        : ('No quarterly import recorded yet for ' . DepartmentBudgetHeadQuarter::fullQuarterName($qNum) . '.')),
                'has_data' => $hasAllocation,
                'original_budget' => $original,
                'expenditure' => $expenditure,
                'released_budget' => $released,
                'released_budget_balance' => $balance,
            ];
        });

        $headQuartersMap = $yearBudgetHeads->mapWithKeys(function ($head) use ($fiscalDates, $reconciledPerHead) {
            $rec = $reconciledPerHead[$head->id] ?? null;
            $qByNum = $rec ? $rec['qRows'] : $head->quarters->keyBy('quarter_number');
            $relArr = $rec ? $rec['rel'] : [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
            $expArr = $rec ? $rec['exp'] : [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];

            $runYtdRel = 0.0;
            $runYtdExp = 0.0;
            $quarters = collect([1, 2, 3, 4])->map(function (int $qNum) use ($qByNum, $fiscalDates, $relArr, $expArr, &$runYtdRel, &$runYtdExp) {
                $qRow = $qByNum->get($qNum);
                $qRel = round((float) ($relArr[$qNum] ?? 0.0), 2);
                $qExp = round((float) ($expArr[$qNum] ?? 0.0), 2);
                $runYtdRel = round($runYtdRel + $qRel, 2);
                $runYtdExp = round($runYtdExp + $qExp, 2);
                $qBal = round(max(0.0, $qRel - $qExp), 2);
                return [
                    'quarter_number' => $qNum,
                    'short_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qNum),
                    'quarter_name' => DepartmentBudgetHeadQuarter::fullQuarterName($qNum),
                    'has_data' => $qRow !== null || $qRel > 0 || $qExp > 0,
                    'date_label' => $qRow && $qRow->updated_at ? $qRow->updated_at->format('d-M-Y') : ($fiscalDates[$qNum] ?? '—'),
                    'released_budget' => $qRel,
                    'expenditure' => $qExp,
                    'ytd_released_budget' => $runYtdRel,
                    'ytd_expenditure' => $runYtdExp,
                    'released_budget_balance' => ($qRow === null && $qExp > 0) ? round(max(0.0, $runYtdRel - $runYtdExp), 2) : $qBal,
                    'remarks' => $qRow?->remarks ?: '—',
                ];
            })->values();

            $headTotalRel = round(array_sum($relArr), 2);
            $headTotalExp = round(array_sum($expArr), 2);
            $headTotalBal = round(max(0.0, $headTotalRel - $headTotalExp), 2);

            return [
                $head->id => [
                    'id' => $head->id,
                    'year' => DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year) ?: '-',
                    'quarter' => $head->quarter ?: '-',
                    'head_code' => $head->head_code ?: '-',
                    'head_name' => $head->head_name,
                    'original_budget' => (float) $head->original_budget,
                    'expenditure' => $headTotalExp,
                    'released_budget' => $headTotalRel,
                    'released_balance' => $headTotalBal,
                    'quarters' => $quarters,
                ],
            ];
        });

        $currentReqUri = $request->getRequestUri();
        $budgetHeadsPayload = $yearBudgetHeads->map(function ($head) use ($department, $currentReqUri, $reconciledPerHead) {
            $rec = $reconciledPerHead[$head->id] ?? null;
            $qByNum = $rec ? $rec['qRows'] : $head->quarters->keyBy('quarter_number');
            $relArr = $rec ? $rec['rel'] : [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
            $expArr = $rec ? $rec['exp'] : [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];

            $qByLabel = [];
            foreach ([1, 2, 3, 4] as $qn) {
                $qRow = $qByNum->get($qn);
                $rel = round((float) ($relArr[$qn] ?? 0.0), 2);
                $exp = round((float) ($expArr[$qn] ?? 0.0), 2);
                if ($qRow !== null || $rel > 0 || $exp > 0) {
                    $lbl = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qn);
                    $bal = round(max(0.0, $rel - $exp), 2);
                    $qByLabel[$lbl] = [
                        'released_budget' => $rel,
                        'expenditure' => $exp,
                        'released_balance' => $bal,
                        'utilization_pct' => $rel > 0 ? round(($exp / $rel) * 100, 1) : 0.0,
                    ];
                }
            }

            $headTotalRel = round(array_sum($relArr), 2);
            $headTotalExp = round(array_sum($expArr), 2);
            $headTotalBal = round(max(0.0, $headTotalRel - $headTotalExp), 2);
            $base = $headTotalRel > 0 ? $headTotalRel : (float) $head->original_budget;
            $utilPct = $base > 0 ? round(($headTotalExp / $base) * 100, 1) : 0.0;

            return [
                'id' => $head->id,
                'year' => DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year) ?: '-',
                'quarter' => $head->quarter ?: '-',
                'head_code' => $head->head_code ?: '-',
                'head_name' => $head->head_name,
                'original_budget' => (float) $head->original_budget,
                'expenditure' => $headTotalExp,
                'released_budget' => $headTotalRel,
                'released_balance' => $headTotalBal,
                'utilization_pct' => $utilPct,
                'quarters_map' => $qByLabel,
                'edit_url' => route('department-budgets.edit', [
                    'department' => $department,
                    'head_id' => $head->id,
                    'return_to' => $currentReqUri,
                ]),
            ];
        })->values();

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
            'yearBudgetHeads',
            'availableYears',
            'selectedYear',
            'modalFinancialYear',
            'selectedQuarter',
            'latestQuarterText',
            'nextQuarterLabel',
            'fourQuarterSummary',
            'headQuartersMap',
            'budgetHeadsPayload',
            'backUrl',
            'backLabel',
            'fromContext'
        ));
    }

    private function resolveConsolidatedBudgetHeads(Department $department)
    {
        $allHeads = $department->budgetHeads()->with('quarters')->orderBy('head_code')->get();

        // Ensure consolidated view & Excel export show strictly ONE latest-quarter row per budget head
        return $allHeads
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
    }

    public function exportReport(Request $request, Department $department)
    {
        $budgetHeads = $this->resolveConsolidatedBudgetHeads($department);
        $requestedYearRaw = trim((string) $request->query('year', ''));
        $requestedYear = strtolower($requestedYearRaw) === 'all'
            ? 'all'
            : DepartmentBudgetHeadQuarter::stripFyPrefix($requestedYearRaw);
        if ($requestedYear !== '' && $requestedYear !== 'all') {
            $yearNorm = DepartmentBudgetHeadQuarter::normalizeYearKey($requestedYear);
            $filtered = $budgetHeads->filter(fn ($h) => DepartmentBudgetHeadQuarter::normalizeYearKey((string) $h->year) === $yearNorm)->values();
            if ($filtered->isNotEmpty()) {
                $budgetHeads = $filtered;
            }
        }

        $headers = [
            'Year',
            'QTR',
            'Cost Centre',
            'Department Name',
            'Account Head',
            'Detail Object Desc',
            'Original Budget',
            'Expenditure',
            'Released Budget',
            'Released Bud. Balance',
        ];

        $rows = [];
        foreach ($budgetHeads as $head) {
            $rows[] = [
                DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year),
                $head->quarter ?: '-',
                $department->code,
                $department->name,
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
                '',
                'TOTAL',
                '',
                '',
                (float) $budgetHeads->sum('original_budget'),
                (float) $budgetHeads->sum('expenditure'),
                (float) $budgetHeads->sum('released_budget'),
                (float) $budgetHeads->sum(fn ($h) => (float) $h->released_balance),
            ];
        }

        $safeCode = preg_replace('/[^A-Za-z0-9_-]/', '-', (string) $department->code) ?: 'dept';
        $tmpFile = XlsxExporter::generate($headers, $rows, substr($safeCode . ' Budget Report', 0, 31), [6, 7, 8, 9]);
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
            'commission_applicable' => 'nullable|boolean',
            'commission_type' => 'nullable|in:percentage,fixed',
            'commission_basis' => 'nullable|in:bill_amount,cheque_amount',
            'commission_rate' => 'nullable|numeric|min:0|max:100',
            'commission_fixed_amount' => 'nullable|numeric|min:0',
            'return_to' => 'nullable|string|max:500',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['commission_applicable'] = $request->boolean('commission_applicable');
        if (!$validated['commission_applicable']) {
            $validated['commission_type'] = null;
            $validated['commission_basis'] = null;
            $validated['commission_rate'] = null;
            $validated['commission_fixed_amount'] = null;
        } elseif (($validated['commission_type'] ?? 'percentage') === 'fixed') {
            $validated['commission_basis'] = null;
            $validated['commission_rate'] = null;
        } else {
            $validated['commission_type'] = 'percentage';
            $validated['commission_basis'] = ($validated['commission_basis'] ?? 'bill_amount') === 'cheque_amount' ? 'cheque_amount' : 'bill_amount';
            $validated['commission_fixed_amount'] = null;
        }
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

        try {
            $result = $this->deleteDepartmentRecord($department);
        } catch (\Throwable $e) {
            return redirect()->route('departments.index')->with(
                'error',
                "Could not delete department '{$department->name}' ({$department->code}): " . $e->getMessage()
            );
        }

        $msg = "Department '{$result['name']}' ({$result['code']}) and its budget allocations deleted successfully.";
        if ($result['preserved_bills_count'] > 0) {
            $msg .= " All {$result['preserved_bills_count']} existing Bill(s) remain strictly preserved and locked.";
        }

        return redirect()->route('departments.index')->with('success', $msg);
    }

    public function bulkDestroy(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one department to delete.');
        }

        $departments = Department::whereIn('id', $ids->all())->get();
        if ($departments->isEmpty()) {
            return back()->with('error', 'No matching departments found to delete.');
        }

        $deletedCount = 0;
        $preservedBillsTotal = 0;
        foreach ($departments as $department) {
            $res = $this->deleteDepartmentRecord($department);
            $deletedCount++;
            $preservedBillsTotal += $res['preserved_bills_count'];
        }

        $msg = "{$deletedCount} selected department(s) deleted successfully.";
        if ($preservedBillsTotal > 0) {
            $msg .= " {$preservedBillsTotal} associated Bill(s) remain preserved and locked.";
        }

        return redirect()->route('departments.index')->with('success', $msg);
    }

    /**
     * Safely delete a department and its budget allocations while preserving financial records.
     *
     * @return array{name:string, code:string, preserved_bills_count:int}
     */
    private function deleteDepartmentRecord(Department $department): array
    {
        $name = $department->name;
        $code = $department->code;
        $deptId = $department->id;
        $snapshotName = $department->name;
        $snapshotAddr = $department->city ?: 'Karachi';
        $snapshotContact = $department->contact_no;
        $preservedBillsCount = 0;

        DB::transaction(function () use ($department, $deptId, $code, $snapshotName, $snapshotAddr, $snapshotContact, &$preservedBillsCount) {
            $headIds = DepartmentBudgetHead::where('department_id', $deptId)->pluck('id')->all();

            $linkedBills = Bill::query()->where(function ($q) use ($deptId, $headIds) {
                $q->where('department_id', $deptId);
                if (!empty($headIds)) {
                    $q->orWhereIn('budget_head_id', $headIds);
                }
            })->get();
            $preservedBillsCount = $linkedBills->count();

            foreach ($linkedBills as $bill) {
                $billUpdates = [
                    'department_id' => null,
                    'budget_head_id' => null,
                ];
                if (empty($bill->department_name)) {
                    $billUpdates['department_name'] = $snapshotName;
                }
                if (empty($bill->department_address)) {
                    $billUpdates['department_address'] = $snapshotAddr;
                }
                if (empty($bill->department_contact_no) && !empty($snapshotContact)) {
                    $billUpdates['department_contact_no'] = $snapshotContact;
                }
                if (empty($bill->cost_center) && !empty($code)) {
                    $billUpdates['cost_center'] = $code;
                }
                $bill->update($billUpdates);
            }

            foreach (['tenders', 'cheques', 'cheque_batches', 'cheque_agpr_entries', 'expenses', 'department_billing_ledger_entries'] as $tableName) {
                if (Schema::hasTable($tableName) && Schema::hasColumn($tableName, 'department_id')) {
                    DB::table($tableName)->where('department_id', $deptId)->update(['department_id' => null]);
                }
            }

            DepartmentBudgetHeadQuarter::where('department_id', $deptId)->delete();
            if (!empty($headIds)) {
                DepartmentBudgetHeadQuarter::whereIn('department_budget_head_id', $headIds)->delete();
            }
            BudgetRelease::where('department_id', $deptId)->delete();
            DepartmentBudgetHead::where('department_id', $deptId)->delete();

            $department->delete();
        });

        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Departments',
            description: "Deleted department [{$name}] ({$code}) and its budget allocations." . ($preservedBillsCount > 0 ? " {$preservedBillsCount} associated bill(s) preserved & locked." : ''),
            properties: ['name' => $name, 'code' => $code, 'preserved_bills_count' => $preservedBillsCount]
        );

        return ['name' => $name, 'code' => $code, 'preserved_bills_count' => $preservedBillsCount];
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
