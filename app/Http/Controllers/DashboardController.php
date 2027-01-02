<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\Bid;
use App\Models\Bill;
use App\Models\Cheque;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\Tender;
use App\Models\Todo;
use App\Services\DashboardWidgetService;
use App\Services\ErpThemeService;
use App\Services\KarachiWeatherService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // To-Do Summary Counters & Strictly 5 Compact Rows
        $todoTotal = Todo::count();
        $todoCompleted = Todo::where('status', 'completed')->count();
        $todoOverdue = Todo::overdue()->count();
        $todoInProgress = max(0, Todo::pending()->count() - $todoOverdue);

        $todosStats = [
            'total' => $todoTotal,
            'completed' => $todoCompleted,
            'in_progress' => $todoInProgress,
            'overdue' => $todoOverdue,
            'pending' => Todo::pending()->count(),
        ];

        $upcomingTodos = Todo::with(['tender', 'bill', 'company'])
            ->orderByRaw("CASE
                WHEN status != 'completed' AND due_date IS NOT NULL AND due_date < CURRENT_TIMESTAMP THEN 1
                WHEN status != 'completed' AND priority = 'urgent' THEN 2
                WHEN status != 'completed' AND priority = 'high' THEN 3
                WHEN status != 'completed' THEN 4
                ELSE 5 END")
            ->orderBy('due_date', 'asc')
            ->latest('id')
            ->take(5)
            ->get();

        // Budget Utilization Overview (Grounded in Department Budget Heads / Departments / Bills)
        $headsAllocated = (float) DepartmentBudgetHead::sum('original_budget');
        $headsReleased = (float) DepartmentBudgetHead::sum('released_budget');
        $headsExp = (float) DepartmentBudgetHead::sum('expenditure');

        $deptAllocated = (float) Department::sum('budget_allocated');
        $releasesTotal = (float) \App\Models\BudgetRelease::sum('amount');
        $totalBilled = (float) Bill::sum('net_amount');

        $effectiveAllocated = $headsAllocated > 0 ? $headsAllocated : $deptAllocated;
        $effectiveReleased = $headsReleased > 0 ? $headsReleased : ($releasesTotal > 0 ? $releasesTotal : $effectiveAllocated);
        $utilizedAmount = $headsExp > 0 ? $headsExp : $totalBilled;
        $baseBudget = $effectiveReleased > 0 ? $effectiveReleased : $effectiveAllocated;
        $remainingBudget = max(0, $baseBudget - $utilizedAmount);
        $utilizationPct = $baseBudget > 0 ? min(100, round(($utilizedAmount / $baseBudget) * 100, 2)) : 0.0;

        $budgetSummary = [
            'allocated' => $effectiveAllocated,
            'released' => $effectiveReleased,
            'utilized' => $utilizedAmount,
            'remaining' => $remainingBudget,
            'utilization_pct' => $utilizationPct,
        ];

        // Recent Invoices (Strictly 5 Single-Line Rows)
        $recentBillsQuery = Bill::with(['department', 'company'])->latest('invoice_date')->latest('id');
        if ($user->isVendor()) {
            $recentBillsQuery->where('vendor_id', $user->id);
        }
        $recentInvoices = $recentBillsQuery->take(5)->get();

        // Recent Advance Transactions (Strictly 5 Single-Line Rows)
        $rawAdvances = AdvanceTransaction::with(['department', 'company'])
            ->where('transaction_type', AdvanceTransaction::TYPE_DEBIT)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(5)
            ->get();

        if ($rawAdvances->isEmpty()) {
            $rawAdvances = AdvanceTransaction::with(['department', 'company'])
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->take(5)
                ->get();
        }

        // Compute department credit total so each advance row reflects realistic adjusted / outstanding state
        $deptCreditsMap = AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->selectRaw('department_id, SUM(COALESCE(NULLIF(credit_amount, 0), amount)) as total_credit')
            ->groupBy('department_id')
            ->pluck('total_credit', 'department_id')
            ->toArray();

        $deptDebitTotalsMap = AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_DEBIT)
            ->selectRaw('department_id, SUM(COALESCE(NULLIF(debit_amount, 0), amount)) as total_debit')
            ->groupBy('department_id')
            ->pluck('total_debit', 'department_id')
            ->toArray();

        $recentAdvances = $rawAdvances->map(function ($adv) use ($deptCreditsMap, $deptDebitTotalsMap) {
            $advAmt = (float) ($adv->debit_amount > 0 ? $adv->debit_amount : $adv->amount);
            $deptCredit = (float) ($deptCreditsMap[$adv->department_id] ?? 0);
            $deptDebit = (float) ($deptDebitTotalsMap[$adv->department_id] ?? $advAmt);

            if ($adv->transaction_type === AdvanceTransaction::TYPE_CREDIT) {
                $advAmt = (float) ($adv->credit_amount > 0 ? $adv->credit_amount : $adv->amount);
                $adjusted = $advAmt;
                $outstanding = 0.0;
                $status = 'Adjusted';
            } else {
                $ratio = $deptDebit > 0 ? min(1, $deptCredit / $deptDebit) : 0;
                $adjusted = round($advAmt * $ratio, 0);
                $outstanding = max(0, round($advAmt - $adjusted, 0));
                $status = $outstanding <= 0 ? 'Adjusted' : ($adjusted > 0 ? 'Partial' : 'Pending');
            }

            return (object) [
                'id' => $adv->id,
                'advance_date' => $adv->transaction_date ? $adv->transaction_date->format('d-M-Y') : ($adv->created_at?->format('d-M-Y') ?? '-'),
                'department_name' => $adv->department?->name ?? ($adv->description ?: 'General Advance'),
                'advance_amount' => $advAmt,
                'adjusted_amount' => $adjusted,
                'outstanding' => $outstanding,
                'status' => $status,
            ];
        });

        // Quick Access Buttons & Available Catalog
        $quickAccessButtons = ErpThemeService::getQuickAccessButtons($user->id);
        $quickAccessCatalog = ErpThemeService::availableQuickAccessCatalog();

        $canCustomizeQuickAccess = true;

        $bottomWidgets = DashboardWidgetService::buildWidgetsForDashboard($user, [
            'todosStats' => $todosStats,
            'upcomingTodos' => $upcomingTodos,
            'budgetSummary' => $budgetSummary,
            'recentInvoices' => $recentInvoices,
            'recentAdvances' => $recentAdvances,
        ]);

        $liveWeather = app(KarachiWeatherService::class)->current();

        return view('dashboard', compact(
            'user',
            'todosStats',
            'upcomingTodos',
            'budgetSummary',
            'recentInvoices',
            'recentAdvances',
            'quickAccessButtons',
            'quickAccessCatalog',
            'canCustomizeQuickAccess',
            'bottomWidgets',
            'liveWeather'
        ));
    }

    public function liveWeather(Request $request, KarachiWeatherService $weatherService)
    {
        $forceRefresh = $request->boolean('refresh');
        return response()->json($weatherService->current($forceRefresh));
    }
}
