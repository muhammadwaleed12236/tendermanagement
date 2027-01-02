<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCashFlow;
use App\Models\ExpenseCategory;
use App\Models\ExpenseModuleSetting;
use App\Models\ExpenseReminder;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpenseModuleController extends Controller
{
    /**
     * Exact five Expense Categories matching PDF 1 & PDF 2 order, colors & ID prefixes.
     */
    public const CATEGORIES = [
        'home_expenses' => [
            'label' => 'Home Expenses',
            'short' => 'Home Expenses',
            'description' => 'Manage Daily Household Expenses And Payments.',
            'prefix' => 'HE',
            'icon' => 'home',
            'color' => '#52008F',
            'tint' => '#f3e8ff',
        ],
        'office_expenses' => [
            'label' => 'Office Expenses',
            'short' => 'Office Expenses',
            'description' => 'Track Office Operational Expenses And Payments.',
            'prefix' => 'OE',
            'icon' => 'office',
            'color' => '#087A20',
            'tint' => '#dcfce7',
        ],
        'department_daily_expenses' => [
            'label' => 'Department Daily Expenses',
            'short' => 'Department Daily',
            'description' => 'Record And Manage Daily Departmental Expenses.',
            'prefix' => 'DE',
            'icon' => 'department',
            'color' => '#0755B8',
            'tint' => '#dbeafe',
        ],
        'credit_card_payments' => [
            'label' => 'Credit Card Payments',
            'short' => 'Credit Card Payments',
            'description' => 'Manage Credit Card Bills And Payment Schedules.',
            'prefix' => 'CC',
            'icon' => 'card',
            'color' => '#E85B00',
            'tint' => '#ffedd5',
        ],
        'utilities' => [
            'label' => 'Utilities (SSGC, Water, etc.)',
            'short' => 'Utilities',
            'description' => 'Track Utility Bills Like SSGC, Water And Other Services.',
            'prefix' => 'UT',
            'icon' => 'utility',
            'color' => '#8E002D',
            'tint' => '#ffe4e6',
        ],
    ];

    public const PAYMENT_SOURCES = [
        'Cash', 'Bank Transfer', 'Online', 'Cash / Online', 'Credit Card', 'Debit Card', 'Cheque', 'Petty Cash',
    ];

    public const PAYMENT_METHODS = [
        'Cash' => 'cash',
        'Bank Transfer' => 'bank_transfer',
        'Credit Card' => 'online',
        'Debit Card' => 'online',
        'Cheque' => 'cheque',
        'Online' => 'online',
        'Cash / Online' => 'cash',
        'Petty Cash' => 'cash',
    ];

    /* --------------------------------------------------------------------- */
    /* Permission & Privacy Helpers                                          */
    /* --------------------------------------------------------------------- */

    protected function canExpense(string $ability): bool
    {
        $user = Auth::user();
        if (!$user || !$user->isActive()) {
            return false;
        }
        if ($user->isAdmin()) {
            return true;
        }
        $granular = "finance.expenses.{$ability}";
        if (is_array($user->custom_permissions)) {
            if (in_array("!{$granular}", $user->custom_permissions, true)) {
                return false;
            }
            if (in_array($granular, $user->custom_permissions, true)) {
                return true;
            }
        }
        if ($user->hasPermission($granular)) {
            return true;
        }
        if ($user->hasPermission('finance.expenses')) {
            return match ($ability) {
                'view', 'create', 'edit', 'export', 'attachments' => true,
                'delete', 'freeze' => $user->isManager() || $user->isAccountant(),
                default => false,
            };
        }
        if ($user->hasPermission('finance.view')) {
            return in_array($ability, ['view', 'export', 'attachments'], true);
        }

        return false;
    }

    protected function authorizeExpense(string $ability): void
    {
        abort_unless($this->canExpense($ability), 403, "Unauthorized for expense action [{$ability}].");
    }

    protected function canViewReminderAmounts(): bool
    {
        $user = Auth::user();
        return $user && $user->isAdmin();
    }

    /* --------------------------------------------------------------------- */
    /* Navigation & Main Overview Dashboard (MOD-01)                         */
    /* --------------------------------------------------------------------- */

    public function dashboard(Request $request)
    {
        $this->authorizeExpense('view');

        // Synchronize due/overdue/unsnoozed reminders automatically on dashboard access
        Artisan::call('expenses:check-reminders');

        $period = $request->query('period', 'this_month');
        [$from, $to] = $this->periodRange($period, $request);

        $categories = self::CATEGORIES;
        $isAdmin = $this->canViewReminderAmounts();
        $sessionDismissedIds = session('expenses_dismissed_reminders', []);

        // Category cards + per-category stats (actual DB data)
        $categoryStats = [];
        $nextFormIds = [];
        foreach ($categories as $key => $meta) {
            $base = Expense::module($key)->where('status', '!=', 'cancelled');
            $total = (float) (clone $base)->sum('amount');
            $paid = (float) (clone $base)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)"));
            $categoryStats[$key] = [
                'count' => (clone $base)->count(),
                'total' => $total,
                'paid' => $paid,
                'pending' => max(0.0, $total - $paid),
            ];
            $nextFormIds[$key] = $this->nextFormId($key);
        }

        // Universal Payment Reminders Queue (Upcoming / Due / Overdue)
        $today = Carbon::today();
        $now = Carbon::now();
        $allReminderModels = ExpenseReminder::with(['expense.department'])
            ->whereIn('status', ['pending', 'due', 'overdue', 'snoozed'])
            ->whereHas('expense', fn ($q) => $q->whereNotNull('module_category')->whereNotIn('status', ['paid', 'cancelled']))
            ->orderBy('due_date')
            ->get();

        $reminders = $allReminderModels->filter(function (ExpenseReminder $rem) use ($now) {
            if ($rem->status === 'snoozed' && $rem->snoozed_until && $rem->snoozed_until->gt($now)) {
                return false;
            }
            return true;
        })->take(10)->values();

        // Triggerable queue for automatic dynamic popup on login (respects due date, overdue, 1-day-before, & session dismissal)
        $triggerQueue = $allReminderModels->filter(function (ExpenseReminder $rem) use ($now, $sessionDismissedIds) {
            if (in_array($rem->expense_id, $sessionDismissedIds, true)) {
                return false;
            }
            return $rem->isTriggerableNow($now);
        })->values()->map(fn (ExpenseReminder $rem) => [
            'expense_id' => $rem->expense_id,
            'category' => $rem->module_category,
            'title' => self::CATEGORIES[$rem->module_category]['short'] ?? 'Expense',
        ])->all();

        // Enforce strict backend masking on reminder rows sent to Dashboard view
        $reminderRows = $reminders->map(function (ExpenseReminder $rem) use ($categories, $isAdmin, $today) {
            $r = $rem->expense;
            $catMeta = $categories[$r->module_category] ?? ['short' => 'Expense', 'color' => '#1e293b'];
            $m = $r->meta ?? [];
            $refLabel = $r->payee_name ?: $r->title;
            if ($r->module_category === 'credit_card_payments') {
                $refLabel = ($m['card_name'] ?? $r->payee_name ?? 'Credit Card') . (!empty($m['card_last4']) ? ' (•••• ' . $m['card_last4'] . ')' : '');
            } elseif ($r->module_category === 'utilities') {
                $refLabel = ($m['utility_type'] ?? $r->title) . (!empty($m['consumer_number']) ? ' (' . $m['consumer_number'] . ')' : '');
            }
            $overdue = $r->due_date && $r->due_date->lt($today) && $r->status !== 'paid';

            return [
                'id' => $r->id,
                'category' => $r->module_category,
                'type_label' => $catMeta['short'],
                'color' => $catMeta['color'],
                'voucher_no' => $r->voucher_no,
                'reference_label' => $refLabel,
                'due_date_formatted' => $r->due_date ? $r->due_date->format('M d, Y') : '-',
                'status_label' => $overdue ? 'Overdue' : ($rem->status === 'due' ? 'Due Today' : 'Upcoming'),
                'is_overdue' => $overdue,
                // Strict backend amount privacy: only Admin receives actual PKR figures
                'amount_masked' => !$isAdmin,
                'amount_display' => $isAdmin ? ('PKR ' . number_format($r->pending_amount_value > 0 ? $r->pending_amount_value : (float) $r->amount, 2)) : '••••••',
            ];
        });

        // Filtered Summary Donut Chart
        $summaryQuery = Expense::module()->where('status', '!=', 'cancelled');
        $this->applyPeriod($summaryQuery, $from, $to);

        $summaryTotal = (float) (clone $summaryQuery)->sum('amount');
        $summaryPaid = (float) (clone $summaryQuery)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)"));
        $summaryCount = (clone $summaryQuery)->count();

        $breakdown = [];
        foreach ($categories as $key => $meta) {
            $q = Expense::module($key)->where('status', '!=', 'cancelled');
            $this->applyPeriod($q, $from, $to);
            $total = (float) $q->sum('amount');
            $breakdown[$key] = [
                'label' => $meta['short'] ?? $meta['label'],
                'full_label' => $meta['label'],
                'total' => $total,
                'color' => $meta['color'],
            ];
        }
        $breakdownTotal = array_sum(array_column($breakdown, 'total'));
        foreach ($breakdown as $key => &$b) {
            $b['percent'] = $breakdownTotal > 0 ? round(($b['total'] / $breakdownTotal) * 100, 1) : 0.0;
        }
        unset($b);

        // Bottom KPI cards (respect selected period + live Overdue Payment count/amount)
        $kpiQuery = Expense::module()->where('status', '!=', 'cancelled');
        $this->applyPeriod($kpiQuery, $from, $to);
        $totalExpenses = (float) (clone $kpiQuery)->sum('amount');
        $paidAmount = (float) (clone $kpiQuery)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)"));
        $pendingAmount = max(0.0, $totalExpenses - $paidAmount);
        $totalTransactions = (clone $kpiQuery)->count();
        $paidPct = $totalExpenses > 0 ? round(($paidAmount / $totalExpenses) * 100, 2) : 0.0;
        $pendingPct = $totalExpenses > 0 ? round(($pendingAmount / $totalExpenses) * 100, 2) : 0.0;

        $overdueRows = Expense::module()
            ->where('status', '!=', 'cancelled')
            ->where('status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->whereDate('due_date', '<', $today)
            ->get();
        $overdueCount = $overdueRows->filter(fn ($e) => $e->pending_amount_value > 0)->count();
        $overdueAmount = round((float) $overdueRows->sum(fn ($e) => $e->pending_amount_value), 2);
        $overduePct = $totalExpenses > 0 ? round(($overdueAmount / $totalExpenses) * 100, 2) : 0.0;

        $overpaidRows = Expense::module()
            ->where('status', '!=', 'cancelled')
            ->whereNotNull('paid_amount')
            ->whereColumn('paid_amount', '>', 'amount')
            ->get();
        $overpaidCount = $overpaidRows->count();
        $overpaidAmount = round((float) $overpaidRows->sum(fn ($e) => max(0.0, (float) $e->paid_amount - (float) $e->amount)), 2);

        return view('expenses_module.dashboard', [
            'categories' => $categories,
            'categoryStats' => $categoryStats,
            'nextFormIds' => $nextFormIds,
            'reminderRows' => $reminderRows,
            'activeReminderCount' => $allReminderModels->count(),
            'triggerQueue' => $triggerQueue,
            'isAdmin' => $isAdmin,
            'period' => $period,
            'summaryTotal' => $summaryTotal,
            'summaryPaid' => $summaryPaid,
            'summaryPending' => max(0.0, $summaryTotal - $summaryPaid),
            'summaryCount' => $summaryCount,
            'breakdown' => $breakdown,
            'breakdownTotal' => $breakdownTotal,
            'totalExpenses' => $totalExpenses,
            'paidAmount' => $paidAmount,
            'pendingAmount' => $pendingAmount,
            'overdueAmount' => $overdueAmount,
            'overdueCount' => $overdueCount,
            'overduePct' => $overduePct,
            'overpaidAmount' => $overpaidAmount,
            'overpaidCount' => $overpaidCount,
            'paidPct' => $paidPct,
            'pendingPct' => $pendingPct,
            'totalTransactions' => $totalTransactions,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'dropdownConfig' => $this->dropdownConfig(),
            'from' => $from,
            'to' => $to,
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Universal Dynamic Reminder Engine (MOD-02)                            */
    /* --------------------------------------------------------------------- */

    public function reminders(Request $request)
    {
        $this->authorizeExpense('view');
        Artisan::call('expenses:check-reminders');

        $statusFilter = $request->query('filter', 'active');
        $categoryFilter = $request->query('category', '');
        $isAdmin = $this->canViewReminderAmounts();
        $today = Carbon::today();
        $now = Carbon::now();

        $query = Expense::module()->with(['department', 'reminder'])
            ->whereNotNull('due_date')
            ->orderBy('due_date');

        if ($categoryFilter && array_key_exists($categoryFilter, self::CATEGORIES)) {
            $query->where('module_category', $categoryFilter);
        }

        $allDue = $query->get();

        $activeCount = 0;
        $overdueCount = 0;
        $snoozedCount = 0;

        foreach ($allDue as $item) {
            $rem = $item->reminder;
            $remStatus = $rem?->status ?? ($item->status === 'paid' ? 'completed' : 'pending');
            $isSettled = in_array($item->status, ['paid', 'cancelled'], true);
            $isDismissed = $remStatus === 'dismissed' || !empty($item->meta['reminder_dismissed']);
            $isSnoozed = ($remStatus === 'snoozed' && $rem?->snoozed_until && $rem->snoozed_until->gt($now))
                || (!empty($item->meta['reminder_snoozed_until']) && $item->meta['reminder_snoozed_until'] > $today->toDateString());

            if (!$isSettled && !$isDismissed && !$isSnoozed) {
                $activeCount++;
                if ($item->due_date && $item->due_date->lt($today)) {
                    $overdueCount++;
                }
            }
            if ($isSnoozed && !$isSettled) {
                $snoozedCount++;
            }
        }

        $filtered = $allDue->filter(function (Expense $exp) use ($statusFilter, $today, $now) {
            $rem = $exp->reminder;
            $remStatus = $rem?->status ?? ($exp->status === 'paid' ? 'completed' : 'pending');
            $isSettled = in_array($exp->status, ['paid', 'cancelled'], true);
            $isDismissed = $remStatus === 'dismissed' || !empty($exp->meta['reminder_dismissed']);
            $isSnoozed = ($remStatus === 'snoozed' && $rem?->snoozed_until && $rem->snoozed_until->gt($now))
                || (!empty($exp->meta['reminder_snoozed_until']) && $exp->meta['reminder_snoozed_until'] > $today->toDateString());

            return match ($statusFilter) {
                'overdue' => !$isSettled && !$isDismissed && $exp->due_date && $exp->due_date->lt($today),
                'snoozed' => !$isSettled && $isSnoozed,
                'dismissed' => $isDismissed,
                'paid' => $exp->status === 'paid',
                'all' => true,
                default => !$isSettled && !$isDismissed && !$isSnoozed,
            };
        })->values();

        $perPage = 20;
        $page = max(1, (int) $request->query('page', 1));
        $reminders = new \Illuminate\Pagination\LengthAwarePaginator(
            $filtered->forPage($page, $perPage)->values(),
            $filtered->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('expenses_module.reminders', [
            'reminders' => $reminders,
            'categories' => self::CATEGORIES,
            'paymentSources' => self::PAYMENT_SOURCES,
            'statusFilter' => $statusFilter,
            'categoryFilter' => $categoryFilter,
            'activeCount' => $activeCount,
            'overdueCount' => $overdueCount,
            'snoozedCount' => $snoozedCount,
            'isAdmin' => $isAdmin,
        ]);
    }

    /**
     * Universal Reminder JSON endpoint supporting all 5 categories with backend admin amount masking.
     */
    public function showReminder(Expense $expense)
    {
        $this->authorizeExpense('view');
        abort_if(!$expense->module_category || !array_key_exists($expense->module_category, self::CATEGORIES), 404);
        $expense->load(['department', 'user', 'reminder']);
        $meta = $expense->meta ?? [];
        $catMeta = self::CATEGORIES[$expense->module_category];
        $isAdmin = $this->canViewReminderAmounts();

        $today = Carbon::today();
        $due = $expense->due_date ? $expense->due_date->copy()->startOfDay() : null;
        $isOverdue = $due ? ($due->lt($today) && $expense->status !== 'paid') : false;

        $daysLabel = '-';
        if ($due) {
            $diff = (int) round($today->diffInDays($due, false));
            if ($diff === 0) {
                $daysLabel = 'Due Today';
            } elseif ($diff > 0) {
                $daysLabel = "Due in {$diff} day" . ($diff === 1 ? '' : 's');
            } else {
                $abs = (int) abs($diff);
                $daysLabel = "{$abs} day" . ($abs === 1 ? '' : 's') . ' overdue';
            }
        }

        // Dynamic Title & Category-Specific Fields + Exact Bank/Utility Brand Themes
        $dueStr = $due ? $due->format('d M Y') : 'N/A';
        $amountMaskOrVal = fn (float $val) => $isAdmin ? ('Rs. ' . number_format($val, 0)) : '••••••';
        $pendingOrTotal = $expense->pending_amount_value > 0 ? $expense->pending_amount_value : (float) $expense->amount;

        $modalTitle = 'Expense Payment Reminder';
        $subtitle = "Don't miss the due date to stay on schedule.";
        $fields = [];
        $brandKey = 'expense_general';
        $brandName = $catMeta['short'] ?? 'Expense';
        $brandSub = '';
        $bankLogoSlug = null;
        $cardLast4Clean = '';
        $outstandingDisplay = $amountMaskOrVal($pendingOrTotal);
        $minimumDueDisplay = 'N/A';
        $bankLinkDisplay = $expense->payment_source ?: 'Bank Transfer';
        $idLabel = 'Reference ID';
        $idValue = $expense->voucher_no;
        $consumerName = 'Al-Madina Enterprises';
        $billingMonth = $meta['billing_month'] ?? ($due ? $due->format('M Y') : 'Current Cycle');
        $afterDueDisplay = '—';

        if ($expense->module_category === 'credit_card_payments') {
            $cardName = trim((string) ($meta['card_name'] ?? $expense->payee_name ?? 'Credit Card'));
            $normCard = strtolower($cardName);
            $last4Digits = substr(preg_replace('/\D/', '', (string) ($meta['card_last4'] ?? '')), -4);
            $cardLast4Clean = $last4Digits;
            $bankLogoSlug = self::resolveBankLogoSlug($cardName);

            if (str_contains($normCard, 'alfalah') || str_contains($normCard, 'premier')) {
                $brandKey = 'alfalah_premier';
                $brandName = 'Bank Alfalah';
                $brandSub = 'Premier';
            } elseif (str_contains($normCard, 'faysal') || str_contains($normCard, 'faisal')) {
                $brandKey = 'faysal_bank';
                $brandName = 'Faysal Bank';
                $brandSub = 'Credit Card';
            } elseif (str_contains($normCard, 'js')) {
                $brandKey = 'js_bank';
                $brandName = 'JS BANK';
                $brandSub = 'Credit Card';
            } elseif (str_contains($normCard, 'mcb')) {
                $brandKey = 'mcb_bank';
                $brandName = 'MCB Bank';
                $brandSub = 'Credit Card';
            } elseif (str_contains($normCard, 'silk') || str_contains($normCard, 'pink')) {
                $brandKey = 'silkbank';
                $brandName = str_contains($normCard, 'ubl') ? 'UBL (Silkbank)' : 'SILKBANK';
                $brandSub = 'Credit Card';
            } else {
                $brandKey = 'default_card';
                $brandName = $cardName ?: 'Credit Card';
                $brandSub = 'Credit Card';
            }

            $modalTitle = 'Credit Card Payment Reminder';
            $subtitle = "Don't miss the due date to avoid late charges.";
            $minimumDueVal = isset($meta['minimum_due']) && $meta['minimum_due'] !== '' ? (float) $meta['minimum_due'] : null;
            $minimumDueDisplay = $minimumDueVal !== null ? $amountMaskOrVal($minimumDueVal) : '—';
            $bankLinkDisplay = $last4Digits !== '' ? ('Ending in ****' . $last4Digits) : ($expense->payment_source ?: 'Linked Account');

            $fields = [
                ['label' => 'Card Name', 'value' => $brandName . ($last4Digits ? " (****{$last4Digits})" : '')],
                ['label' => 'Due Date', 'value' => $dueStr],
                ['label' => 'Outstanding Amount', 'value' => $outstandingDisplay],
                ['label' => 'Minimum Due Amount', 'value' => $minimumDueDisplay],
                ['label' => 'Bank Account Link', 'value' => $bankLinkDisplay],
            ];
        } elseif ($expense->module_category === 'utilities') {
            $uType = trim((string) ($meta['utility_type'] ?? $expense->payee_name ?? $expense->title ?? 'Utility'));
            $normUtil = strtolower($uType);
            $acc = trim((string) ($meta['consumer_number'] ?? ''));

            if (str_contains($normUtil, 'electric') || $normUtil === 'ke' || str_contains($normUtil, 'k-electric')) {
                $brandKey = 'k_electric';
                $brandName = 'K-Electric';
                $brandSub = 'K-Electric®';
                $modalTitle = 'K-Electric Bill Payment Reminder';
                $idLabel = 'Account No.';
            } elseif (str_contains($normUtil, 'kw') || str_contains($normUtil, 'water') || str_contains($normUtil, 'sewer')) {
                $brandKey = 'kwsc';
                $brandName = 'KW&SC';
                $brandSub = 'Karachi Water & Sewerage Corporation';
                $modalTitle = 'Water & Sewerage Bill Payment Reminder';
                $idLabel = 'Consumer No.';
            } elseif (str_contains($normUtil, 'ssgc') || str_contains($normUtil, 'sui') || str_contains($normUtil, 'gas')) {
                $brandKey = 'ssgc';
                $brandName = 'SSGC';
                $brandSub = 'Sui Southern Gas Company Limited';
                $modalTitle = 'SSGC Gas Bill Payment Reminder';
                $idLabel = 'Account No.';
            } else {
                $brandKey = 'default_utility';
                $brandName = $uType ?: 'Utility Bill';
                $brandSub = 'Utility Service Provider';
                $modalTitle = "{$brandName} Bill Payment Reminder";
                $idLabel = 'Account No.';
            }

            $subtitle = 'Pay your bill by the due date to avoid late payment surcharge and service interruption.';
            $idValue = $acc !== '' ? $acc : $expense->voucher_no;
            $consumerName = trim((string) ($meta['consumer_name'] ?? '')) ?: 'Al-Madina Enterprises';
            $afterDueVal = isset($meta['after_due_amount']) && $meta['after_due_amount'] !== '' ? (float) $meta['after_due_amount'] : null;
            $afterDueDisplay = $afterDueVal !== null ? $amountMaskOrVal($afterDueVal) : '—';

            $fields = [
                ['label' => $idLabel, 'value' => $idValue],
                ['label' => 'Consumer Name', 'value' => $consumerName],
                ['label' => 'Billing Month', 'value' => $billingMonth],
                ['label' => 'Due Date', 'value' => $dueStr],
                ['label' => 'Amount Due', 'value' => $outstandingDisplay],
                ['label' => 'After Due Date', 'value' => $afterDueDisplay],
            ];
        } elseif ($expense->module_category === 'home_expenses') {
            $modalTitle = 'Home Expense Reminder';
            $subtitle = 'Scheduled household payment due. Keep domestic obligations updated.';
            $fields = [
                ['label' => 'Expense Title / Payee', 'value' => ($meta['expense_type'] ?? $expense->title) . (!empty($meta['paid_to_store']) ? ' — ' . $meta['paid_to_store'] : '')],
                ['label' => 'Due Date', 'value' => $dueStr],
                ['label' => 'Estimated / Fixed Amount', 'value' => $outstandingDisplay],
                ['label' => 'Frequency / Member', 'value' => ($meta['frequency'] ?? 'Scheduled') . (!empty($meta['household_member']) ? ' / ' . $meta['household_member'] : '')],
                ['label' => 'Wallet / Bank', 'value' => $expense->payment_source ?: 'Cash / Household Wallet'],
            ];
        } elseif ($expense->module_category === 'department_daily_expenses') {
            $modalTitle = 'Department Expense Reminder';
            $subtitle = 'Departmental obligation approaching required date. Review before settling.';
            $fields = [
                ['label' => 'Department & Cost Center', 'value' => ($expense->department?->name ?? 'Department') . ($expense->cost_centre ? " ({$expense->cost_centre})" : '')],
                ['label' => 'Required By Date', 'value' => $dueStr],
                ['label' => 'Requested Amount', 'value' => $outstandingDisplay],
                ['label' => 'Particulars Summary', 'value' => Str::limit($expense->description ?: $expense->title, 60)],
                ['label' => 'Approving Authority', 'value' => $expense->approver?->name ?? ($expense->department?->head_of_department ?: 'Finance Admin')],
            ];
        } else {
            $modalTitle = 'Office Expense Payment Reminder';
            $subtitle = 'Office invoice or operational commitment due for payment settlement.';
            $fields = [
                ['label' => 'Expense Category', 'value' => $meta['expense_category'] ?? $expense->title],
                ['label' => 'Vendor / Payee', 'value' => $expense->payee_name ?: 'Vendor'],
                ['label' => 'Due Date', 'value' => $dueStr],
                ['label' => 'Payable Amount', 'value' => $outstandingDisplay],
                ['label' => 'Dept / Office & Invoice Ref', 'value' => trim(($expense->department?->name ?? ($meta['department'] ?? 'Office')) . (!empty($meta['bill_invoice_number']) ? " (#{$meta['bill_invoice_number']})" : ''))],
            ];
        }

        return response()->json([
            'id' => $expense->id,
            'module_category' => $expense->module_category,
            'category_label' => $catMeta['label'],
            'brand_key' => $brandKey,
            'brand_name' => $brandName,
            'brand_sub' => $brandSub,
            'bank_logo_slug' => $bankLogoSlug,
            'bank_logo_url' => $bankLogoSlug ? asset('images/banks/' . $bankLogoSlug . '.png') : null,
            'card_last4' => $cardLast4Clean,
            'outstanding_display' => $outstandingDisplay,
            'minimum_due_display' => $minimumDueDisplay,
            'due_date_dmy' => $dueStr,
            'bank_link_display' => $bankLinkDisplay,
            'id_label' => $idLabel,
            'id_value' => $idValue,
            'consumer_name' => $consumerName,
            'billing_month' => $billingMonth,
            'amount_due_display' => $outstandingDisplay,
            'after_due_display' => $afterDueDisplay,
            'modal_title' => $modalTitle,
            'subtitle' => $subtitle,
            'voucher_no' => $expense->voucher_no,
            'due_date_formatted' => $dueStr,
            'due_date_raw' => $due ? $due->toDateString() : '',
            'is_overdue' => $isOverdue,
            'days_label' => $daysLabel,
            'fields' => $fields,
            'amount_masked' => !$isAdmin,
            'amount' => $isAdmin ? (float) $expense->amount : null,
            'paid_amount' => $isAdmin ? $expense->paid_amount_value : null,
            'remaining_amount' => $isAdmin ? $expense->pending_amount_value : null,
            'formatted_remaining' => $isAdmin ? ('PKR ' . number_format($expense->pending_amount_value, 2)) : '••••••',
            'payment_source' => $expense->payment_source ?: 'Bank Transfer',
            'status' => $expense->status,
            'remind_before_days' => array_key_exists('remind_before_days', $meta)
                ? (bool) $meta['remind_before_days']
                : ($expense->reminder ? (bool) $expense->reminder->remind_before_days : true),
            'receipt_url' => $expense->receipt_file ? asset('storage/' . ltrim((string) $expense->receipt_file, '/')) : null,
            'detail_url' => route('expenses.module.show', [$expense->module_category, $expense->id]),
            'category_url' => route('expenses.module.category', $expense->module_category),
            'action_url' => route('expenses.module.reminders.action', $expense->id),
        ]);
    }

    /**
     * Map any bank or card label to its official PNG filename in public/images/banks.
     */
    public static function resolveBankLogoSlug(?string $bankName): ?string
    {
        $bLower = strtolower(trim((string) ($bankName ?? '')));
        if ($bLower === '') {
            return null;
        }

        return match (true) {
            str_contains($bLower, 'meezan') || str_contains($bLower, 'mzn') => 'meezan',
            str_contains($bLower, 'hbl') || str_contains($bLower, 'habib') => 'hbl',
            str_contains($bLower, 'ubl') || str_contains($bLower, 'united') => 'ubl',
            str_contains($bLower, 'mcb') => 'mcb',
            str_contains($bLower, 'nbp') || str_contains($bLower, 'national bank') => 'nbp',
            str_contains($bLower, 'abl') || str_contains($bLower, 'allied') => 'abl',
            str_contains($bLower, 'alfalah') || str_contains($bLower, 'alf') || str_contains($bLower, 'premier') => 'alfalah',
            str_contains($bLower, 'askari') || str_contains($bLower, 'ask') => 'askari',
            str_contains($bLower, 'islami') => 'bankislami',
            str_contains($bLower, 'faysal') || str_contains($bLower, 'faisal') || str_contains($bLower, 'fbl') => 'faysal',
            str_contains($bLower, 'standard') || str_contains($bLower, 'scb') || str_contains($bLower, 'chartered') => 'scb',
            str_contains($bLower, 'js') => 'jsbank',
            default => null,
        };
    }

    public function reminderAction(Request $request, Expense $expense)
    {
        abort_if(!$expense->module_category || !array_key_exists($expense->module_category, self::CATEGORIES), 404);

        $validated = $request->validate([
            'action' => ['required', Rule::in(['pay_now', 'snooze', 'dismiss', 'toggle_remind_before'])],
            'pay_amount' => ['nullable', 'numeric', 'min:0.01'],
            'payment_source' => ['nullable', 'string', 'max:100'],
            'payment_date' => ['nullable', 'date'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'receipt_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'snooze_mode' => ['nullable', Rule::in(['1_hour', 'this_evening', 'tomorrow', '4_hours', 'tomorrow_morning', 'days'])],
            'snooze_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'remind_before_days' => ['nullable', 'boolean'],
        ]);

        $meta = $expense->meta ?? [];
        $action = $validated['action'];
        $message = 'Reminder updated.';
        $reminder = ExpenseReminder::syncForExpense($expense);

        if ($action === 'pay_now') {
            $this->authorizeExpense('edit');
            $uploadedPath = $this->handleUpload($request);

            DB::transaction(function () use ($expense, $validated, &$meta, $uploadedPath, &$message, $reminder) {
                $prevPaid = $expense->paid_amount_value;
                $remaining = $expense->pending_amount_value;
                $payNow = isset($validated['pay_amount']) ? (float) $validated['pay_amount'] : ($remaining > 0 ? $remaining : (float) $expense->amount);

                $newPaid = round($prevPaid + $payNow, 2);
                $isOverpaid = $newPaid > ((float) $expense->amount + 0.009);
                $newStatus = ($newPaid >= (float) $expense->amount && (float) $expense->amount > 0) ? 'paid' : 'pending';
                $isFrozen = $newStatus === 'paid';

                $payDate = $validated['payment_date'] ?? now()->toDateString();
                $paySource = $validated['payment_source'] ?? $expense->payment_source ?? 'Bank Transfer';

                $meta['payment_date'] = $payDate;
                if (!empty($validated['payment_reference'])) {
                    $meta['payment_reference'] = $validated['payment_reference'];
                }
                unset($meta['reminder_snoozed_until'], $meta['reminder_dismissed']);

                $updateAttrs = [
                    'paid_amount' => $newPaid,
                    'status' => $newStatus,
                    'is_frozen' => $isFrozen,
                    'frozen_at' => $isFrozen ? ($expense->frozen_at ?? now()) : null,
                    'frozen_by' => $isFrozen ? ($expense->frozen_by ?? Auth::id()) : null,
                    'is_overpayment_flagged' => $isOverpaid,
                    'payment_source' => $paySource,
                    'payment_method' => self::PAYMENT_METHODS[$paySource] ?? $expense->payment_method,
                    'updated_by' => Auth::id(),
                    'meta' => $meta,
                ];
                if ($uploadedPath !== null) {
                    $this->deleteStoredAttachment($expense->receipt_file);
                    $updateAttrs['receipt_file'] = $uploadedPath;
                }

                $expense->update($updateAttrs);

                // Record exact debit increment in Cash Flow & Cost Center ledger without duplicates
                ExpenseCashFlow::recordExpensePaymentDebit(
                    $expense->fresh(['department']),
                    $payNow,
                    $payDate,
                    $paySource,
                    $validated['payment_reference'] ?? null,
                    'reminder_pay_' . $expense->id . '_' . ($expense->cashFlows()->count() + 1) . '_' . now()->format('YmdHis'),
                    Auth::id()
                );

                if ($newStatus === 'paid' && $reminder) {
                    $reminder->update(['status' => 'completed', 'completed_at' => now()]);
                }

                $message = $newStatus === 'paid'
                    ? "Payment completed for [{$expense->voucher_no}]. Record frozen & Cash Flow debit logged."
                    : 'Partial payment of PKR ' . number_format($payNow, 2) . " recorded for [{$expense->voucher_no}].";

                ActivityLog::record(
                    action: 'updated',
                    module: 'Expenses',
                    description: $message,
                    subject: $expense,
                    properties: ['voucher_no' => $expense->voucher_no, 'pay_amount' => $payNow, 'status' => $newStatus, 'frozen' => $isFrozen]
                );
            });
        } elseif ($action === 'snooze') {
            $mode = $validated['snooze_mode'] ?? '1_hour';
            $untilDt = match ($mode) {
                '1_hour' => Carbon::now()->addHour(),
                'this_evening' => Carbon::today()->setTime(19, 0)->isPast() ? Carbon::now()->addHours(2) : Carbon::today()->setTime(19, 0),
                'tomorrow', 'tomorrow_morning' => Carbon::tomorrow()->setTime(9, 0),
                'days' => Carbon::now()->addDays((int) ($validated['snooze_days'] ?? 3)),
                default => Carbon::now()->addHours(4),
            };
            if ($expense->due_date && $expense->due_date->copy()->endOfDay()->gt(Carbon::now()) && $untilDt->gt($expense->due_date->copy()->endOfDay())) {
                $untilDt = $expense->due_date->copy()->setTime(18, 0);
            }

            $meta['reminder_snoozed_until'] = $untilDt->toDateString();
            unset($meta['reminder_dismissed']);
            $expense->update(['meta' => $meta, 'updated_by' => Auth::id()]);

            if ($reminder) {
                $reminder->update([
                    'status' => 'snoozed',
                    'snoozed_until' => $untilDt,
                    'dismissed_at' => null,
                ]);
            }

            $message = "Reminder [{$expense->voucher_no}] snoozed until " . $untilDt->format('M d, Y h:i A') . '.';
        } elseif ($action === 'dismiss') {
            // Dismiss only for the current session + record in audit trail without marking invoice Paid
            $dismissedIds = session('expenses_dismissed_reminders', []);
            if (!in_array($expense->id, $dismissedIds, true)) {
                $dismissedIds[] = $expense->id;
                session(['expenses_dismissed_reminders' => $dismissedIds]);
            }

            ActivityLog::record(
                action: 'updated',
                module: 'Expenses',
                description: "Reminder dismissed for [{$expense->voucher_no}] (remains active/unpaid for future schedule).",
                subject: $expense,
                properties: ['voucher_no' => $expense->voucher_no, 'dismissed_by' => Auth::id()]
            );

            $message = "Reminder [{$expense->voucher_no}] dismissed for this session.";
        } elseif ($action === 'toggle_remind_before') {
            $flag = (bool) ($validated['remind_before_days'] ?? false);
            $meta['remind_before_days'] = $flag;
            $expense->update(['meta' => $meta, 'updated_by' => Auth::id()]);
            ExpenseReminder::syncForExpense($expense->fresh());

            $message = $flag
                ? '1-day advance reminder scheduled (24h before due date).'
                : '1-day advance reminder disabled.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'status' => $expense->fresh()->status,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /* --------------------------------------------------------------------- */
    /* Dynamic Cost Center Summary (MOD-05)                                  */
    /* --------------------------------------------------------------------- */

    public function costCenterSummary(Request $request)
    {
        $this->authorizeExpense('view');
        $data = $this->buildCostCenterSummaryData($request);

        return view('expenses_module.cost_center_summary', $data);
    }

    public function costCenterPrint(Request $request)
    {
        $this->authorizeExpense('view');
        $data = $this->buildCostCenterSummaryData($request);
        $data['company'] = Company::first();

        return view('expenses_module.cost_center_print', $data);
    }

    public function costCenterExport(Request $request)
    {
        $this->authorizeExpense('export');
        $data = $this->buildCostCenterSummaryData($request);

        $headers = ['S.N.', 'Date', 'Cost Center', 'Department', 'Description / Particulars', 'Credit (Rs.)', 'Debit (Rs.)', 'Balance (Rs.)'];
        $rows = [];
        foreach ($data['rows'] as $i => $row) {
            $rows[] = [
                $i + 1,
                $row['date_formatted'],
                $row['cost_centre'] ?: '-',
                $row['department_name'] ?: '-',
                $row['description'],
                $row['credit'],
                $row['debit'],
                $row['balance'],
            ];
        }
        $rows[] = ['', '', '', '', 'TOTAL', $data['totalCredit'], $data['totalDebit'], $data['netBalance']];

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Cost Center Summary');
        return response()->download($tmpFile, 'cost-center-summary-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    protected function buildCostCenterSummaryData(Request $request): array
    {
        $departments = $this->departments();
        $costCentres = $this->costCentres();

        $selectedCostCentre = trim((string) $request->query('cost_centre', ''));
        $selectedDepartmentId = $request->query('department_id', '');
        $asOfDate = $request->query('as_of_date', now()->toDateString());
        $sortBy = $request->query('sort_by', 'entry_date');
        $sortDir = strtolower((string) $request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        $query = ExpenseCashFlow::with('department')->orderBy('entry_date')->orderBy('id');

        if ($selectedCostCentre !== '') {
            $query->where('cost_centre', 'like', "%{$selectedCostCentre}%");
        }
        if ($selectedDepartmentId !== '') {
            $query->where('department_id', $selectedDepartmentId);
        }
        if ($asOfDate) {
            try {
                $query->whereDate('entry_date', '<=', Carbon::parse($asOfDate)->toDateString());
            } catch (\Throwable $e) {
                $asOfDate = now()->toDateString();
            }
        }

        $entries = $query->with('expense')->get();

        // Compute chronological running balance
        $running = 0.0;
        $rows = [];
        $cfSeq = 0;
        foreach ($entries as $item) {
            $cr = (float) $item->credit_amount;
            $db = (float) $item->debit_amount;
            $running += ($cr - $db);
            $formId = $item->expense?->voucher_no;
            if (!$formId) {
                $cfSeq++;
                $formId = 'CF-' . str_pad((string) $cfSeq, 3, '0', STR_PAD_LEFT);
            }
            $rawDesc = (string) ($item->description ?? '');
            $cleanDesc = $this->cleanLedgerDescription($rawDesc, $item->expense);
            $rows[] = [
                'id' => $item->id,
                'form_id' => $formId,
                'date_raw' => $item->entry_date ? $item->entry_date->toDateString() : '',
                'date_formatted' => $item->entry_date ? $item->entry_date->format('d-m-Y') : '-',
                'cost_centre' => $item->cost_centre ?: ($item->department?->code ?: '-'),
                'department_name' => $item->department?->name ?: '-',
                'description' => $cleanDesc,
                'credit' => $cr,
                'debit' => $db,
                'balance' => round($running, 2),
                'expense_id' => $item->expense_id,
            ];
        }

        // Apply client-requested column sorting safely on prepared rows
        $validSorts = ['date_raw', 'cost_centre', 'department_name', 'description', 'credit', 'debit', 'balance'];
        $sortKey = $sortBy === 'entry_date' ? 'date_raw' : (in_array($sortBy, $validSorts, true) ? $sortBy : 'date_raw');
        if ($sortKey !== 'date_raw' || $sortDir === 'desc') {
            usort($rows, function ($a, $b) use ($sortKey, $sortDir) {
                $cmp = $a[$sortKey] <=> $b[$sortKey];
                return $sortDir === 'desc' ? -$cmp : $cmp;
            });
        }

        $totalCredit = array_sum(array_column($rows, 'credit'));
        $totalDebit = array_sum(array_column($rows, 'debit'));
        $netBalance = round($totalCredit - $totalDebit, 2);

        return [
            'rows' => $rows,
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'netBalance' => $netBalance,
            'departments' => $departments,
            'costCentres' => $costCentres,
            'selectedCostCentre' => $selectedCostCentre,
            'selectedDepartmentId' => $selectedDepartmentId,
            'asOfDate' => $asOfDate,
            'asOfDisplay' => Carbon::parse($asOfDate)->format('d-m-Y'),
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
        ];
    }

    /* --------------------------------------------------------------------- */
    /* Expenditure & Cash Flow Tracker (MOD-06)                              */
    /* --------------------------------------------------------------------- */

    public function cashFlowTracker(Request $request)
    {
        $this->authorizeExpense('view');
        $data = $this->buildCashFlowLedgerData($request);
        $user = Auth::user();
        $data['categories'] = self::CATEGORIES;
        $data['nextFormIds'] = [
            'department_daily_expenses' => $this->nextFormId('department_daily_expenses'),
        ];
        $data['paymentSources'] = self::PAYMENT_SOURCES;
        $data['dropdownConfig'] = $this->dropdownConfig();
        $data['isAdmin'] = $user?->isAdmin() ?? false;
        $data['canCreate'] = $user?->hasPermission('finance.expenses', 'create') ?? false;
        $data['canEdit'] = $user?->hasPermission('finance.expenses', 'edit') ?? false;
        $data['canDelete'] = $user?->hasPermission('finance.expenses', 'delete') ?? false;

        return view('expenses_module.cash_flow', $data);
    }

    public function cashFlowPrint(Request $request)
    {
        $this->authorizeExpense('view');
        $data = $this->buildCashFlowLedgerData($request);
        $data['company'] = Company::first();

        return view('expenses_module.cash_flow_print', $data);
    }

    public function cashFlowExport(Request $request)
    {
        $this->authorizeExpense('export');
        $data = $this->buildCashFlowLedgerData($request);
        $data['companyName'] = Company::first()?->company_name ?: 'Al-Madina Enterprises';

        $isDeptScope = !empty($data['isDepartmentScope']);
        $tmpFile = \App\Services\CashFlowXlsxExporter::generate($data, $isDeptScope);
        $prefix = $isDeptScope ? 'department-daily-expenses-' : 'expenditure-cash-flow-';
        return response()->download($tmpFile, $prefix . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function storeCashFlowCredit(Request $request)
    {
        $this->authorizeExpense('create');

        $validated = $request->validate([
            'entry_date' => ['required', 'date'],
            'cost_centre' => ['nullable', 'string', 'max:60'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_source' => ['nullable', 'string', 'max:80'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $entry = DB::transaction(fn () => ExpenseCashFlow::recordCreditInflow($validated, Auth::id()));

        ActivityLog::record(
            action: 'created',
            module: 'Expenses',
            description: "Recorded Cash Flow Credit (Inflow) of PKR " . number_format($entry->credit_amount, 2) . " — {$entry->description}",
            subject: $entry,
            properties: $entry->toArray()
        );

        return redirect()->back()->with('success', 'Cash Flow Credit (Inflow) of PKR ' . number_format($entry->credit_amount, 2) . ' recorded.');
    }

    public function updateCashFlow(Request $request, ExpenseCashFlow $cashFlow)
    {
        $this->authorizeExpense('edit');

        $validated = $request->validate([
            'entry_date' => ['required', 'date'],
            'cost_centre' => ['nullable', 'string', 'max:60'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_source' => ['nullable', 'string', 'max:80'],
            'reference_no' => ['nullable', 'string', 'max:120'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $dept = !empty($validated['department_id']) ? Department::find($validated['department_id']) : null;
        $costCentre = trim((string) ($validated['cost_centre'] ?? '')) ?: ($dept?->code ?: null);
        $isCredit = $cashFlow->entry_type === 'credit';

        $cashFlow->update([
            'entry_date' => $validated['entry_date'],
            'department_id' => $validated['department_id'] ?? null,
            'cost_centre' => $costCentre,
            'credit_amount' => $isCredit ? (float) $validated['amount'] : 0,
            'debit_amount' => $isCredit ? 0 : (float) $validated['amount'],
            'payment_source' => $validated['payment_source'] ?? $cashFlow->payment_source,
            'reference_no' => $validated['reference_no'] ?? null,
            'description' => trim((string) $validated['description']),
        ]);

        ActivityLog::record(
            action: 'updated',
            module: 'Expenses',
            description: "Updated Cash Flow entry #{$cashFlow->id} ({$cashFlow->description}).",
            subject: $cashFlow,
            properties: $cashFlow->toArray()
        );

        return redirect()->back()->with('success', 'Cash Flow entry updated successfully.');
    }

    public function destroyCashFlow(ExpenseCashFlow $cashFlow)
    {
        $this->authorizeExpense('delete');
        $isAdmin = Auth::user()?->isAdmin() ?? false;
        if (!$isAdmin && $cashFlow->expense_id) {
            return redirect()->back()->with('error', 'Linked expense ledger entries can only be deleted by System Administrators.');
        }

        $desc = $cashFlow->description;
        $id = $cashFlow->id;
        DB::transaction(function () use ($cashFlow) {
            $cashFlow->delete();
        });

        ActivityLog::record(
            action: 'deleted',
            module: 'Expenses',
            description: "Deleted Cash Flow entry #{$id} ({$desc}).",
            properties: ['cash_flow_id' => $id]
        );

        return redirect()->back()->with('success', 'Cash Flow entry removed cleanly.');
    }

    protected function cleanLedgerDescription(string $rawDesc, ?Expense $expense = null): string
    {
        if ($expense && trim((string) ($expense->description ?? '')) !== '' && !str_starts_with(strtoupper(trim($rawDesc)), '[REVERSAL')) {
            return trim((string) $expense->description);
        }
        $cleaned = preg_replace('/^\[[A-Z]+-\d+\]\s*[^—]*—\s*/u', '', $rawDesc) ?? $rawDesc;
        $cleaned = trim($cleaned);
        if ($cleaned === '' && $expense) {
            $cleaned = trim((string) ($expense->payee_name ?: $expense->title ?: $expense->voucher_no));
        }
        return $cleaned !== '' ? $cleaned : $rawDesc;
    }

    protected function buildCashFlowLedgerData(Request $request): array
    {
        $departments = $this->departments();
        $costCentres = $this->costCentres();
        $isDepartmentScope = $request->query('scope') === 'department';

        $allEntries = ExpenseCashFlow::with(['department', 'expense'])
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        if ($isDepartmentScope) {
            $allEntries = $allEntries->filter(function ($e) {
                return $e->entry_type === 'credit'
                    || !$e->expense_id
                    || $e->expense?->module_category === 'department_daily_expenses';
            })->values();
        }

        // Compute true chronological running balance across the ledger: Balance(n) = Balance(n-1) + Credit(n) - Debit(n)
        $running = 0.0;
        $chronological = [];
        $cfSeq = 0;
        foreach ($allEntries as $idx => $e) {
            $cr = (float) $e->credit_amount;
            $db = (float) $e->debit_amount;
            $running += ($cr - $db);
            $formId = $e->expense?->voucher_no;
            if (!$formId) {
                $cfSeq++;
                $formId = 'CF-' . str_pad((string) $cfSeq, 3, '0', STR_PAD_LEFT);
            }
            $chronological[] = [
                'sn' => $idx + 1,
                'form_id' => $formId,
                'id' => $e->id,
                'expense_id' => $e->expense_id,
                'expense_category' => $e->expense?->module_category ?: 'department_daily_expenses',
                'expense_status' => $e->expense?->status,
                'expense_frozen' => (bool) ($e->expense?->is_frozen ?? false),
                'expense_paid' => (float) ($e->expense?->paid_amount_value ?? 0),
                'cancellation_reason' => $e->expense?->cancellation_reason,
                'entry_type' => $e->entry_type,
                'date_raw' => $e->entry_date ? $e->entry_date->toDateString() : '',
                'date_formatted' => $e->entry_date ? $e->entry_date->format('d-m-y') : '-',
                'cost_centre' => $e->cost_centre ?: ($e->department?->code ?: '-'),
                'department_id' => $e->department_id,
                'department_name' => $e->department?->name ?: '-',
                'description' => $this->cleanLedgerDescription((string) ($e->description ?? ''), $e->expense),
                'credit' => $cr,
                'debit' => $db,
                'balance' => round($running, 2),
                'reference_no' => $e->reference_no,
                'payment_source' => $e->payment_source,
            ];
        }

        // Apply Global Search & Toolbar Filters
        $search = strtolower(trim((string) $request->query('search', '')));
        $dateFrom = $request->query('date_from', '');
        $dateTo = $request->query('date_to', '');
        $costCentreFilter = strtolower(trim((string) $request->query('cost_centre', '')));
        $deptFilter = $request->query('department_id', '');
        $typeFilter = $request->query('entry_type', '');
        $colSn = strtolower(trim((string) $request->query('col_sn', '')));
        $colDate = strtolower(trim((string) $request->query('col_date', '')));
        $colCc = strtolower(trim((string) $request->query('col_cc', '')));
        $colDept = strtolower(trim((string) $request->query('col_dept', '')));
        $colDesc = strtolower(trim((string) $request->query('col_desc', '')));

        $filtered = array_values(array_filter($chronological, function ($row) use (
            $search, $dateFrom, $dateTo, $costCentreFilter, $deptFilter, $typeFilter,
            $colSn, $colDate, $colCc, $colDept, $colDesc
        ) {
            if ($search !== '') {
                $hay = strtolower($row['form_id'] . ' ' . $row['cost_centre'] . ' ' . $row['department_name'] . ' ' . $row['description'] . ' ' . ($row['reference_no'] ?? '') . ' ' . $row['date_formatted']);
                if (!str_contains($hay, $search)) {
                    return false;
                }
            }
            if ($dateFrom !== '' && $row['date_raw'] < $dateFrom) {
                return false;
            }
            if ($dateTo !== '' && $row['date_raw'] > $dateTo) {
                return false;
            }
            if ($costCentreFilter !== '' && !str_contains(strtolower($row['cost_centre']), $costCentreFilter)) {
                return false;
            }
            if ($deptFilter !== '' && (string) $row['department_id'] !== (string) $deptFilter) {
                return false;
            }
            if ($typeFilter !== '' && $row['entry_type'] !== $typeFilter) {
                return false;
            }
            if ($colSn !== '' && !str_contains(strtolower($row['form_id']), $colSn) && (string) $row['sn'] !== $colSn) {
                return false;
            }
            if ($colDate !== '' && !str_contains(strtolower($row['date_formatted'] . ' ' . $row['date_raw']), $colDate)) {
                return false;
            }
            if ($colCc !== '' && !str_contains(strtolower($row['cost_centre']), $colCc)) {
                return false;
            }
            if ($colDept !== '' && !str_contains(strtolower($row['department_name']), $colDept)) {
                return false;
            }
            if ($colDesc !== '' && !str_contains(strtolower($row['description']), $colDesc)) {
                return false;
            }
            return true;
        }));

        $totalCredit = array_sum(array_column($filtered, 'credit'));
        $totalDebit = array_sum(array_column($filtered, 'debit'));
        $currentBalance = round($totalCredit - $totalDebit, 2);

        return [
            'rows' => $filtered,
            'totalCredit' => $totalCredit,
            'totalDebit' => $totalDebit,
            'currentBalance' => $currentBalance,
            'departments' => $departments,
            'costCentres' => $costCentres,
            'isDepartmentScope' => $isDepartmentScope,
        ];
    }

    /* --------------------------------------------------------------------- */
    /* Five Category Ledgers, Settings, Print & Export (MOD-03)              */
    /* --------------------------------------------------------------------- */

    public function category(Request $request, string $category)
    {
        $this->authorizeExpense('view');
        $meta = $this->categoryMeta($category);
        $query = $this->buildCategoryQuery($request, $category);

        $totalsQuery = clone $query;
        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(20)->withQueryString();
        $totals = $this->computeTotals($totalsQuery);

        // Quick filter pill counts
        $base = Expense::module($category)->where('status', '!=', 'cancelled');
        $statusCounts = [
            'all' => (clone $base)->count(),
            'paid' => (clone $base)->where('status', 'paid')->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
        ];

        // Settlement % / Monthly Budget calculation for KPI card 4
        $settledPct = $totals['total'] > 0 ? min(100.0, round(($totals['paid'] / $totals['total']) * 100, 1)) : 0.0;
        $monthlyBudgetLimit = ExpenseModuleSetting::getBudgetLimit($category, $category === 'home_expenses' ? 100000.0 : 200000.0);
        $thisMonthSpend = (float) Expense::module($category)
            ->where('status', '!=', 'cancelled')
            ->whereMonth('expense_date', now()->month)
            ->whereYear('expense_date', now()->year)
            ->sum('amount');
        $budgetUsedPct = $monthlyBudgetLimit > 0 ? round(($thisMonthSpend / $monthlyBudgetLimit) * 100, 1) : 0.0;

        return view('expenses_module.category', [
            'category' => $category,
            'meta' => $meta,
            'expenses' => $expenses,
            'totals' => $totals,
            'statusCounts' => $statusCounts,
            'settledPct' => $settledPct,
            'monthlyBudgetLimit' => $monthlyBudgetLimit,
            'thisMonthSpend' => $thisMonthSpend,
            'budgetUsedPct' => $budgetUsedPct,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'categories' => self::CATEGORIES,
            'nextFormId' => $this->nextFormId($category),
            'dropdownConfig' => $this->dropdownConfig(),
            'utilityTypes' => $this->mergedOptions($category, 'utility_type', ExpenseModuleSetting::getList('utilities', 'utility_types', ['K-Electric', 'KW&SC', 'SSGC', 'Water', 'PTCL', 'Internet', 'Sewerage'])),
            'cardBanks' => $this->mergedOptions($category, 'card_name', ExpenseModuleSetting::getList('credit_card_payments', 'card_banks', ['Bank Alfalah Premier', 'Faysal Bank', 'JS Bank', 'MCB Bank', 'Silkbank', 'Meezan Bank', 'HBL', 'UBL', 'Bank Alfalah', 'Standard Chartered'])),
            'householdMembers' => $this->mergedOptions($category, 'household_member', ExpenseModuleSetting::getList('home_expenses', 'household_members', ['Family', 'Home'])),
            'officeCategories' => $this->mergedOptions($category, 'expense_category', ExpenseModuleSetting::getList('office_expenses', 'expense_categories', ['Maintenance', 'Stationery', 'IT & Computer', 'Utilities', 'Office Supplies'])),
            'isAdmin' => Auth::user()?->isAdmin() ?? false,
            'canCreate' => $this->canExpense('create'),
            'canEdit' => $this->canExpense('edit'),
            'canDelete' => $this->canExpense('delete'),
            'canExport' => $this->canExpense('export'),
            'canFreeze' => $this->canExpense('freeze'),
        ]);
    }

    public function saveSettings(Request $request, string $category)
    {
        $this->authorizeExpense('edit');
        $this->categoryMeta($category);

        $validated = $request->validate([
            'monthly_budget_limit' => ['nullable', 'numeric', 'min:0'],
            'household_members' => ['nullable', 'string', 'max:1000'],
            'expense_types' => ['nullable', 'string', 'max:1000'],
            'expense_categories' => ['nullable', 'string', 'max:1000'],
            'card_banks' => ['nullable', 'string', 'max:1000'],
        ]);

        if (isset($validated['monthly_budget_limit'])) {
            ExpenseModuleSetting::setValue($category, 'monthly_budget_limit', $validated['monthly_budget_limit'], Auth::id());
        }
        foreach (['household_members', 'expense_types', 'expense_categories', 'card_banks'] as $listKey) {
            if (!empty($validated[$listKey])) {
                $arr = array_values(array_unique(array_filter(array_map('trim', explode(',', $validated[$listKey])))));
                if (!empty($arr)) {
                    ExpenseModuleSetting::setValue($category, $listKey, $arr, Auth::id());
                }
            }
        }

        return redirect()->back()->with('success', 'Category budget & list settings updated cleanly.');
    }

    public function export(Request $request, string $category)
    {
        $this->authorizeExpense('export');
        $meta = $this->categoryMeta($category);
        $rowsCollection = $this->buildCategoryQuery($request, $category)
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->get();

        $headers = ['Form ID', 'Date', 'Category', 'Payee / Account / Vendor', 'Details', 'Payment Source', 'Total (PKR)', 'Paid (PKR)', 'Pending (PKR)', 'Status'];
        if ($category === 'department_daily_expenses') {
            $headers = ['Form ID', 'Date', 'Cost Centre', 'Department', 'Payment Source', 'Description', 'Amount (PKR)', 'Paid (PKR)', 'Pending (PKR)', 'Status'];
        } elseif ($category === 'credit_card_payments') {
            $headers = ['Form ID', 'Card / Bank Name', 'Last 4', 'Payment Date', 'Due Date', 'Total Bill (PKR)', 'Paid (PKR)', 'Pending (PKR)', 'Status', 'Description'];
        } elseif ($category === 'utilities') {
            $headers = ['Form ID', 'Utility Type', 'Consumer #', 'Billing Month', 'Due Date', 'Bill Amount (PKR)', 'Paid (PKR)', 'Pending (PKR)', 'Payment Date', 'Payment Source', 'Status'];
        } elseif ($category === 'home_expenses') {
            $headers = ['Form ID', 'Date', 'Expense Type', 'Household Member', 'Paid To / Store', 'Payment Source', 'Amount (PKR)', 'Paid (PKR)', 'Pending (PKR)', 'Status'];
        } elseif ($category === 'office_expenses') {
            $headers = ['Form ID', 'Date', 'Expense Category', 'Description', 'Department / Office', 'Payee / Vendor', 'Bill / Invoice #', 'Amount (PKR)', 'Paid (PKR)', 'Status'];
        }

        $rows = [];
        $sumAmount = 0.0;
        $sumPaid = 0.0;
        $sumPending = 0.0;

        foreach ($rowsCollection as $e) {
            $m = $e->meta ?? [];
            $sumAmount += (float) $e->amount;
            $sumPaid += $e->paid_amount_value;
            $sumPending += $e->pending_amount_value;

            if ($category === 'department_daily_expenses') {
                $rows[] = [
                    $e->voucher_no, $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $e->cost_centre ?: '-', $e->department?->name ?: '-', $e->payment_source ?: '-',
                    $e->description ?: '-', (float) $e->amount, $e->paid_amount_value, $e->pending_amount_value, ucfirst($e->status),
                ];
            } elseif ($category === 'credit_card_payments') {
                $rows[] = [
                    $e->voucher_no, $m['card_name'] ?? $e->payee_name ?? '-', $m['card_last4'] ?? '-',
                    $e->expense_date ? $e->expense_date->format('Y-m-d') : '-', $e->due_date ? $e->due_date->format('Y-m-d') : '-',
                    (float) $e->amount, $e->paid_amount_value, $e->pending_amount_value, ucfirst($e->status), $e->description ?: '-',
                ];
            } elseif ($category === 'utilities') {
                $rows[] = [
                    $e->voucher_no, $m['utility_type'] ?? $e->title, $m['consumer_number'] ?? '-',
                    $m['billing_month'] ?? '-', $e->due_date ? $e->due_date->format('Y-m-d') : '-',
                    (float) $e->amount, $e->paid_amount_value, $e->pending_amount_value,
                    !empty($m['payment_date']) ? $m['payment_date'] : '-', $e->payment_source ?: '-', ucfirst($e->status),
                ];
            } elseif ($category === 'home_expenses') {
                $rows[] = [
                    $e->voucher_no, $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $m['expense_type'] ?? $e->title, $m['household_member'] ?? '-',
                    $m['paid_to_store'] ?? $e->payee_name ?? '-', $e->payment_source ?: '-',
                    (float) $e->amount, $e->paid_amount_value, $e->pending_amount_value, ucfirst($e->status),
                ];
            } else {
                $rows[] = [
                    $e->voucher_no, $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $m['expense_category'] ?? $e->title, $e->description ?: '-',
                    $e->department?->name ?? ($m['department'] ?? '-'), $e->payee_name ?? '-',
                    $m['bill_invoice_number'] ?? '-', (float) $e->amount, $e->paid_amount_value, ucfirst($e->status),
                ];
            }
        }

        if ($category === 'office_expenses') {
            $rows[] = ['TOTAL', '', '', '', '', '', '', round($sumAmount, 2), round($sumPaid, 2), ''];
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, $meta['short'] ?? $meta['label']);
        $filename = Str::slug($meta['label']) . '-' . now()->format('Y-m-d') . '.xlsx';

        return response()->download($tmpFile, $filename)->deleteFileAfterSend(true);
    }

    public function printList(Request $request, string $category)
    {
        $this->authorizeExpense('view');
        $meta = $this->categoryMeta($category);
        $query = $this->buildCategoryQuery($request, $category);
        $totals = $this->computeTotals(clone $query);
        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->get();
        $company = Company::first();

        return view('expenses_module.list_print', [
            'category' => $category,
            'meta' => $meta,
            'expenses' => $expenses,
            'totals' => $totals,
            'company' => $company,
            'filters' => $request->only(['search', 'status', 'payment_source', 'date_from', 'date_to', 'department_id', 'cost_centre', 'utility_type', 'card_bank', 'household_member', 'expense_category']),
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Individual Record Payment Details, Attachment & Print (MOD-04)        */
    /* --------------------------------------------------------------------- */

    public function show(string $category, Expense $expense)
    {
        $this->authorizeExpense('view');
        $meta = $this->categoryMeta($category);
        abort_if($expense->module_category !== $category, 404);

        $expense->load(['department', 'user', 'updater', 'approver', 'frozenByUser', 'reminder']);
        $attachmentInfo = $this->resolveAttachmentInfo($expense);

        return view('expenses_module.show', [
            'category' => $category,
            'meta' => $meta,
            'expense' => $expense,
            'attachmentInfo' => $attachmentInfo,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'dropdownConfig' => $this->dropdownConfig(),
            'nextFormId' => $expense->voucher_no,
            'isAdmin' => Auth::user()?->isAdmin() ?? false,
            'canEdit' => $this->canExpense('edit'),
            'canDelete' => $this->canExpense('delete'),
            'canFreeze' => $this->canExpense('freeze'),
            'canAttachments' => $this->canExpense('attachments'),
        ]);
    }

    public function attachment(Request $request, string $category, Expense $expense)
    {
        $this->authorizeExpense('attachments');
        $this->categoryMeta($category);
        abort_if($expense->module_category !== $category || empty($expense->receipt_file), 404);

        $fullPath = $this->safeAttachmentPath($expense->receipt_file);
        abort_if(!$fullPath || !is_file($fullPath), 404);

        if ($request->boolean('download')) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    public function uploadAttachment(Request $request, string $category, Expense $expense)
    {
        $this->authorizeExpense('edit');
        $this->categoryMeta($category);
        abort_if($expense->module_category !== $category, 404);

        $request->validate([
            'receipt_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ]);

        $newPath = $this->handleUpload($request);
        if ($newPath !== null) {
            $this->deleteStoredAttachment($expense->receipt_file);
            $expense->update([
                'receipt_file' => $newPath,
                'updated_by' => Auth::id(),
            ]);

            ActivityLog::record(
                action: 'updated',
                module: 'Expenses',
                description: "Uploaded voucher/attachment for [{$expense->voucher_no}].",
                subject: $expense,
                properties: ['voucher_no' => $expense->voucher_no, 'receipt_file' => $newPath]
            );
        }

        return redirect()->back()->with('success', "Voucher attachment uploaded for [{$expense->voucher_no}].");
    }

    public function printVoucher(string $category, Expense $expense)
    {
        $this->authorizeExpense('view');
        $meta = $this->categoryMeta($category);
        abort_if($expense->module_category !== $category, 404);

        $expense->load(['department', 'user', 'approver', 'frozenByUser']);
        $company = Company::first();
        $attachmentInfo = $this->resolveAttachmentInfo($expense);

        return view('expenses_module.voucher_print', [
            'category' => $category,
            'meta' => $meta,
            'expense' => $expense,
            'company' => $company,
            'attachmentInfo' => $attachmentInfo,
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Create / Update / Freeze / Cancel-Reversal / Delete                   */
    /* --------------------------------------------------------------------- */

    public function store(Request $request, string $category)
    {
        $this->authorizeExpense('create');
        $meta = $this->categoryMeta($category);
        $validated = $this->validateExpense($request, $category);

        $receiptPath = $this->handleUpload($request);

        $expense = DB::transaction(function () use ($validated, $category, $meta, $receiptPath) {
            $attrs = $this->buildAttributes($validated, $category, $meta);
            if ($receiptPath !== null) {
                $attrs['receipt_file'] = $receiptPath;
            }
            $created = Expense::create($attrs);

            // Auto-enroll scheduled reminder whenever valid due_date exists
            ExpenseReminder::syncForExpense($created);

            // Record initial payment outflow/inflow into Cash Flow & Cost Center ledger (only actual amount paid)
            if ($created->paid_amount_value > 0 && $created->status !== 'cancelled') {
                $flowType = ($category === 'department_daily_expenses' && (($created->meta['entry_type'] ?? 'debit') === 'credit')) ? 'credit' : 'debit';
                ExpenseCashFlow::recordExpensePaymentFlow(
                    $flowType,
                    $created->load('department'),
                    $created->paid_amount_value,
                    $created->meta['payment_date'] ?? $created->expense_date?->toDateString(),
                    $created->payment_source,
                    $created->meta['payment_reference'] ?? null,
                    'create_' . $created->id,
                    Auth::id()
                );
            }

            return $created;
        });

        ActivityLog::record(
            action: 'created',
            module: 'Expenses',
            description: "Recorded {$meta['label']} [{$expense->voucher_no}] '{$expense->title}' of PKR " . number_format($expense->amount, 2) . '.',
            subject: $expense,
            properties: $expense->toArray()
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$expense->voucher_no}] saved successfully.");
    }

    public function update(Request $request, string $category, Expense $expense)
    {
        $this->authorizeExpense('edit');
        abort_if($expense->module_category !== $category, 404);

        $isAdmin = Auth::user()?->isAdmin() ?? false;
        if ($expense->is_frozen && !$isAdmin && $category !== 'department_daily_expenses') {
            return redirect()->back()->with('error', "Record [{$expense->voucher_no}] is Frozen & locked. Unfreeze the record before editing.");
        }

        $meta = $this->categoryMeta($category);
        $validated = $this->validateExpense($request, $category, $expense->id);

        $newPath = $this->handleUpload($request);
        $removeAttachment = $request->boolean('remove_attachment');

        DB::transaction(function () use ($expense, $validated, $category, $meta, $newPath, $removeAttachment) {
            $prevPaid = $expense->paid_amount_value;
            $attrs = $this->buildAttributes($validated, $category, $meta, $expense);
            $attrs['updated_by'] = Auth::id();

            if ($newPath !== null) {
                $this->deleteStoredAttachment($expense->receipt_file);
                $attrs['receipt_file'] = $newPath;
            } elseif ($removeAttachment && $expense->receipt_file) {
                $this->deleteStoredAttachment($expense->receipt_file);
                $attrs['receipt_file'] = null;
            }

            $expense->update($attrs);
            $fresh = $expense->fresh(['department']);

            ExpenseReminder::syncForExpense($fresh);

            $deltaPaid = round($fresh->paid_amount_value - $prevPaid, 2);
            if ($deltaPaid > 0 && $fresh->status !== 'cancelled') {
                $flowType = ($category === 'department_daily_expenses' && (($fresh->meta['entry_type'] ?? 'debit') === 'credit')) ? 'credit' : 'debit';
                ExpenseCashFlow::recordExpensePaymentFlow(
                    $flowType,
                    $fresh,
                    $deltaPaid,
                    $fresh->meta['payment_date'] ?? now()->toDateString(),
                    $fresh->payment_source,
                    $fresh->meta['payment_reference'] ?? null,
                    'edit_delta_' . $fresh->id . '_' . ($fresh->cashFlows()->count() + 1) . '_' . now()->format('YmdHis'),
                    Auth::id()
                );
            }
        });

        ActivityLog::record(
            action: 'updated',
            module: 'Expenses',
            description: "Updated {$meta['label']} [{$expense->voucher_no}] '{$expense->title}'.",
            subject: $expense,
            properties: $expense->fresh()->toArray()
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$expense->voucher_no}] updated successfully.");
    }

    public function toggleFreeze(string $category, Expense $expense)
    {
        $this->authorizeExpense('freeze');
        abort_if($expense->module_category !== $category, 404);

        $newState = !$expense->is_frozen;
        $expense->update([
            'is_frozen' => $newState,
            'frozen_at' => $newState ? now() : null,
            'frozen_by' => $newState ? Auth::id() : null,
            'updated_by' => Auth::id(),
        ]);

        $label = $newState ? 'Frozen (Audit Locked)' : 'Unfrozen for controlled edit';
        ActivityLog::record(
            action: 'updated',
            module: 'Expenses',
            description: "Marked [{$expense->voucher_no}] as {$label}.",
            subject: $expense,
            properties: ['voucher_no' => $expense->voucher_no, 'is_frozen' => $newState]
        );

        return redirect()->back()->with('success', "Record [{$expense->voucher_no}] {$label}.");
    }

    public function cancelRecord(Request $request, string $category, Expense $expense)
    {
        $this->authorizeExpense('delete');
        abort_if($expense->module_category !== $category, 404);

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        if ($expense->status === 'cancelled') {
            return redirect()->back()->with('error', "Record [{$expense->voucher_no}] is already cancelled.");
        }

        DB::transaction(function () use ($expense, $validated) {
            $paidToReverse = $expense->paid_amount_value;
            $expense->update([
                'status' => 'cancelled',
                'is_frozen' => false,
                'cancellation_reason' => $validated['cancellation_reason'],
                'updated_by' => Auth::id(),
            ]);

            ExpenseReminder::syncForExpense($expense->fresh());

            if ($paidToReverse > 0) {
                ExpenseCashFlow::recordExpenseReversalCredit(
                    $expense->fresh(['department']),
                    $paidToReverse,
                    $validated['cancellation_reason'],
                    Auth::id()
                );
            }
        });

        ActivityLog::record(
            action: 'cancelled',
            module: 'Expenses',
            description: "Cancelled/reversed [{$expense->voucher_no}]. Reason: {$validated['cancellation_reason']}",
            subject: $expense,
            properties: ['voucher_no' => $expense->voucher_no, 'reason' => $validated['cancellation_reason']]
        );

        return redirect()->back()->with('success', "Record [{$expense->voucher_no}] cancelled & reversed with audit log.");
    }

    protected function deleteSingleExpenseRecord(Expense $expense): string
    {
        $voucher = (string) $expense->voucher_no;
        DB::transaction(function () use ($expense) {
            ExpenseCashFlow::where('expense_id', $expense->id)->delete();
            ExpenseReminder::where('expense_id', $expense->id)->delete();
            $this->deleteStoredAttachment($expense->receipt_file);
            $expense->delete();
        });

        return $voucher;
    }

    public function destroy(string $category, Expense $expense)
    {
        $this->authorizeExpense('delete');
        abort_if($expense->module_category !== $category, 404);

        $isAdmin = Auth::user()?->isAdmin() ?? false;

        // Non-admin users must use audited Cancellation / Reversal workflow on Paid or Frozen records
        if (!$isAdmin && ($expense->status === 'paid' || $expense->paid_amount_value > 0 || $expense->is_frozen)) {
            return redirect()->back()->with('error', "Paid or Frozen record [{$expense->voucher_no}] cannot be deleted directly. Use the audited Cancellation / Reversal workflow instead.");
        }

        $meta = $this->categoryMeta($category);
        $voucher = $this->deleteSingleExpenseRecord($expense);

        ActivityLog::record(
            action: 'deleted',
            module: 'Expenses',
            description: "Permanently deleted {$meta['label']} [{$voucher}].",
            properties: ['voucher_no' => $voucher, 'admin_override' => $isAdmin]
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$voucher}] permanently deleted.");
    }

    public function bulkDestroy(Request $request, string $category)
    {
        $this->authorizeExpense('delete');
        $meta = $this->categoryMeta($category);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $records = Expense::where('module_category', $category)->whereIn('id', $ids)->get();
        if ($records->isEmpty()) {
            return redirect()->back()->with('error', 'No matching active records found to delete.');
        }

        $isAdmin = Auth::user()?->isAdmin() ?? false;
        $deletedVouchers = [];
        $skippedCount = 0;

        foreach ($records as $expense) {
            if (!$isAdmin && ($expense->status === 'paid' || $expense->paid_amount_value > 0 || $expense->is_frozen)) {
                $skippedCount++;
                continue;
            }
            $deletedVouchers[] = $this->deleteSingleExpenseRecord($expense);
        }

        $deletedCount = count($deletedVouchers);
        if ($deletedCount === 0) {
            return redirect()->back()->with('error', 'Selected Paid or Frozen record(s) cannot be deleted directly without admin override.');
        }

        ActivityLog::record(
            action: 'deleted',
            module: 'Expenses',
            description: "Bulk permanently deleted {$deletedCount} {$meta['label']} record(s): " . implode(', ', $deletedVouchers),
            properties: ['count' => $deletedCount, 'admin_override' => $isAdmin]
        );

        $msg = "{$deletedCount} selected expense(s) deleted successfully.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} paid/frozen record(s) skipped.)";
        }

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', $msg);
        }

        return redirect()->back()->with('success', $msg);
    }

    /* --------------------------------------------------------------------- */
    /* Supporting JSON Endpoints                                             */
    /* --------------------------------------------------------------------- */

    public function edit(string $category, Expense $expense)
    {
        $this->authorizeExpense('view');
        abort_if($expense->module_category !== $category, 404);
        $expense->load('department');
        $payload = $expense->toArray();
        $payload['attachment_info'] = $this->resolveAttachmentInfo($expense);

        return response()->json($payload);
    }

    public function formId(string $category)
    {
        $this->categoryMeta($category);
        return response()->json(['form_id' => $this->nextFormId($category)]);
    }

    /* --------------------------------------------------------------------- */
    /* Internals                                                             */
    /* --------------------------------------------------------------------- */

    protected function categoryMeta(string $category): array
    {
        abort_unless(array_key_exists($category, self::CATEGORIES), 404);
        return self::CATEGORIES[$category];
    }

    protected function dropdownConfig(): array
    {
        return [
            'home_expense_types' => ExpenseModuleSetting::getList('home_expenses', 'expense_types', ['Groceries', 'Milk & Dairy Supplies', 'Internet Bill', 'Utility - Water Tanker', 'Household Maintenance', 'Medical', 'Education']),
            'household_members' => ExpenseModuleSetting::getList('home_expenses', 'household_members', ['Family', 'Home', 'Father', 'Mother', 'Personal']),
            'office_categories' => ExpenseModuleSetting::getList('office_expenses', 'expense_categories', ['Maintenance', 'Stationery', 'IT & Computer', 'Utilities', 'Office Supplies']),
            'card_banks' => ExpenseModuleSetting::getList('credit_card_payments', 'card_banks', ['Bank Alfalah Premier', 'Faysal Bank', 'JS Bank', 'MCB Bank', 'Silkbank', 'Meezan Bank', 'HBL', 'UBL', 'Bank Alfalah', 'Standard Chartered']),
            'utility_types' => ExpenseModuleSetting::getList('utilities', 'utility_types', ['K-Electric', 'KW&SC', 'SSGC', 'Water', 'PTCL', 'Internet', 'Sewerage']),
        ];
    }

    protected function mergedOptions(string $category, string $metaKey, array $configured): array
    {
        $fromDb = $this->distinctMetaValues($category, $metaKey);
        return collect(array_merge($configured, $fromDb))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    protected function buildCategoryQuery(Request $request, string $category)
    {
        $query = Expense::module($category)->with(['department', 'user', 'reminder']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('voucher_no', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('payee_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('payment_source', 'like', "%{$search}%")
                    ->orWhere('cost_centre', 'like', "%{$search}%")
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('meta', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            if ($status === 'partial') {
                $query->where('status', 'pending')
                    ->whereNotNull('paid_amount')
                    ->where('paid_amount', '>', 0);
            } else {
                $query->where('status', $status);
            }
        }

        if ($source = $request->query('payment_source')) {
            $query->where('payment_source', $source);
        }

        if ($dateFrom = $request->query('date_from')) {
            try {
                $query->whereDate('expense_date', '>=', Carbon::parse($dateFrom));
            } catch (\Throwable $e) {
            }
        }
        if ($dateTo = $request->query('date_to')) {
            try {
                $query->whereDate('expense_date', '<=', Carbon::parse($dateTo));
            } catch (\Throwable $e) {
            }
        }

        if (in_array($category, ['department_daily_expenses', 'office_expenses'], true) && $request->query('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }
        if ($category === 'department_daily_expenses' && $request->query('cost_centre')) {
            $query->where('cost_centre', $request->query('cost_centre'));
        }
        if ($category === 'credit_card_payments' && $cardBank = $request->query('card_bank')) {
            $query->where('payee_name', $cardBank);
        }
        if ($category === 'home_expenses' && $member = $request->query('household_member')) {
            $query->where('meta->household_member', $member);
        }
        if ($category === 'office_expenses' && $expCat = $request->query('expense_category')) {
            $query->where('meta->expense_category', $expCat);
        }
        if ($category === 'utilities' && $uType = $request->query('utility_type')) {
            $query->where('payee_name', $uType);
        }
        if ($category === 'utilities' && $bMonth = $request->query('billing_month')) {
            $query->where('meta->billing_month', $bMonth);
        }

        return $query;
    }

    protected function computeTotals($query): array
    {
        $activeQuery = (clone $query)->where('status', '!=', 'cancelled');
        $totals = [
            'count' => (clone $query)->count(),
            'total' => (float) (clone $activeQuery)->sum('amount'),
            'paid' => (float) (clone $activeQuery)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)")),
        ];
        $totals['pending'] = max(0.0, $totals['total'] - $totals['paid']);
        return $totals;
    }

    protected function distinctMetaValues(string $category, string $metaKey): array
    {
        return Expense::module($category)
            ->get(['meta', 'payee_name'])
            ->map(fn ($e) => $e->meta[$metaKey] ?? ($metaKey === 'utility_type' ? $e->payee_name : null))
            ->filter()
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    protected function departments()
    {
        return Department::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('name')->get();
    }

    protected function costCentres()
    {
        return Department::where(function ($q) {
            $q->where('status', 'active')->orWhereNull('status');
        })->orderBy('code')->get(['id', 'code', 'name', 'cost_center_description']);
    }

    /**
     * Generates sequential Form IDs per PDF 2 specification: CC-001, DE-001, HE-001, UT-001, OE-001.
     */
    public function nextFormId(string $category): string
    {
        $meta = self::CATEGORIES[$category] ?? ['prefix' => 'EX'];
        $prefix = $meta['prefix'];

        $existing = Expense::where('voucher_no', 'like', "{$prefix}-%")->pluck('voucher_no');
        $maxNum = 0;
        foreach ($existing as $code) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/', (string) $code, $m)) {
                $maxNum = max($maxNum, (int) $m[1]);
            }
        }

        $next = $maxNum;
        do {
            $next++;
            $candidate = sprintf('%s-%03d', $prefix, $next);
        } while (Expense::where('voucher_no', $candidate)->exists());

        return $candidate;
    }

    protected function validateExpense(Request $request, string $category, ?int $ignoreId = null): array
    {
        $rules = [
            'voucher_no' => [
                'nullable', 'string', 'max:60',
                Rule::unique('expenses', 'voucher_no')->ignore($ignoreId),
            ],
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:2000'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'payment_source' => ['nullable', 'string', 'max:100'],
            'payment_date' => ['nullable', 'date'],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['paid', 'pending', 'cancelled'])],
            'due_date' => ['nullable', 'date'],
            'receipt_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'remind_before_days' => ['nullable', 'boolean'],
        ];

        switch ($category) {
            case 'home_expenses':
                $rules += [
                    'expense_type' => ['required', 'string', 'max:150'],
                    'paid_to_store' => ['nullable', 'string', 'max:200'],
                    'household_member' => ['nullable', 'string', 'max:150'],
                    'frequency' => ['nullable', 'string', 'max:60'],
                    'title' => ['nullable', 'string', 'max:255'],
                ];
                break;
            case 'office_expenses':
                $rules += [
                    'expense_category' => ['required', 'string', 'max:150'],
                    'payee_name' => ['required', 'string', 'max:200'],
                    'department' => ['nullable', 'string', 'max:200'],
                    'department_id' => ['nullable', 'exists:departments,id'],
                    'bill_invoice_number' => ['nullable', 'string', 'max:100'],
                    'title' => ['nullable', 'string', 'max:255'],
                ];
                break;
            case 'department_daily_expenses':
                $rules += [
                    'cost_centre' => ['required', 'string', 'max:100'],
                    'department_id' => ['required', 'exists:departments,id'],
                    'entry_type' => ['nullable', Rule::in(['credit', 'debit'])],
                    'payee_name' => ['nullable', 'string', 'max:200'],
                    'title' => ['nullable', 'string', 'max:255'],
                ];
                break;
            case 'credit_card_payments':
                unset($rules['expense_date']);
                $rules += [
                    'expense_date' => ['nullable', 'date'],
                    'card_name' => ['required', 'string', 'max:200'],
                    // Strictly 4 digits only — full card number forbidden
                    'card_last4' => ['required', 'string', 'regex:/^[0-9]{4}$/'],
                    'payment_date' => ['nullable', 'date'],
                    'due_date' => ['required', 'date'],
                    'amount' => ['required', 'numeric', 'min:0.01'],
                    'paid_amount' => ['required', 'numeric', 'min:0'],
                    'minimum_due' => ['nullable', 'numeric', 'min:0'],
                ];
                break;
            case 'utilities':
                unset($rules['expense_date']);
                $rules += [
                    'expense_date' => ['nullable', 'date'],
                    'utility_type' => ['required', 'string', 'max:100'],
                    'consumer_number' => ['nullable', 'string', 'max:100'],
                    'consumer_name' => ['nullable', 'string', 'max:150'],
                    'billing_month' => ['nullable', 'string', 'max:50'],
                    'due_date' => ['required', 'date'],
                    'paid_amount' => ['required', 'numeric', 'min:0'],
                    'after_due_amount' => ['nullable', 'numeric', 'min:0'],
                    'payment_date' => ['nullable', 'date'],
                ];
                break;
        }

        if (!in_array($category, ['credit_card_payments', 'utilities'], true)) {
            $rules['paid_amount'] = ['nullable', 'numeric', 'min:0'];
        }

        return $request->validate($rules, [
            'card_last4.regex' => 'Only the last 4 numeric digits of the card are allowed (e.g. 4321). Never enter a full card number.',
        ]);
    }

    protected function buildAttributes(array $v, string $category, array $meta, ?Expense $existing = null): array
    {
        $existingMeta = $existing?->meta ?? [];

        $paymentSource = $v['payment_source'] ?? ($category === 'credit_card_payments' ? ($existing->payment_source ?? 'Bank Transfer') : ($existing->payment_source ?? null));
        $paymentMethod = self::PAYMENT_METHODS[$paymentSource] ?? 'cash';

        $amount = (float) $v['amount'];
        $paidAmount = array_key_exists('paid_amount', $v) && $v['paid_amount'] !== null
            ? (float) $v['paid_amount']
            : ($existing->paid_amount ?? null);

        $status = $v['status'] ?? null;
        if ($category === 'credit_card_payments' || $category === 'utilities') {
            $paid = $paidAmount ?? 0.0;
            $status = ($paid >= $amount && $amount > 0) ? 'paid' : 'pending';
        } elseif ($status === null) {
            if ($paidAmount !== null) {
                $status = $paidAmount >= $amount ? 'paid' : 'pending';
            } else {
                $status = $existing->status ?? 'paid';
            }
        }

        if (!in_array($status, ['paid', 'pending', 'cancelled'], true)) {
            $status = 'pending';
        }

        if (!in_array($category, ['credit_card_payments', 'utilities'], true) && $paidAmount === null) {
            $paidAmount = $status === 'paid' ? $amount : 0.0;
        }

        // Flag overpayments for review rather than creating negative outstanding balances
        $isOverpaid = ($paidAmount !== null && $paidAmount > ($amount + 0.009));

        // Automatic freeze upon full payment completion
        $isFrozen = ($status === 'paid' && ($paidAmount ?? $amount) >= $amount);
        if ($existing && $existing->is_frozen && $status === 'paid') {
            $isFrozen = true;
        }

        $title = $v['title'] ?? null;
        if (!$title) {
            $title = match ($category) {
                'home_expenses' => $v['expense_type'] ?? 'Home Expense',
                'office_expenses' => $v['expense_category'] ?? 'Office Expense',
                'department_daily_expenses' => 'Department Daily Expense',
                'credit_card_payments' => ($v['card_name'] ?? 'Credit Card') . ' Statement',
                'utilities' => ($v['utility_type'] ?? 'Utility') . ' Bill',
                default => $meta['label'],
            };
        }

        $dueDate = $v['due_date'] ?? ($existing?->due_date ? $existing->due_date->toDateString() : null);

        $expenseDate = $v['expense_date']
            ?? ($v['payment_date'] ?? null)
            ?? ($dueDate ?? null)
            ?? ($existing?->expense_date ? Carbon::parse($existing->expense_date)->toDateString() : now()->toDateString());

        $categoryMeta = $existingMeta;
        $sharedMetaFields = ['payment_reference', 'payment_date', 'remarks', 'remind_before_days'];
        $categoryFields = match ($category) {
            'home_expenses' => ['expense_type', 'paid_to_store', 'household_member', 'frequency'],
            'office_expenses' => ['expense_category', 'bill_invoice_number', 'department'],
            'department_daily_expenses' => ['entry_type'],
            'credit_card_payments' => ['card_name', 'card_last4', 'minimum_due'],
            'utilities' => ['utility_type', 'consumer_number', 'consumer_name', 'billing_month', 'after_due_amount'],
            default => [],
        };
        foreach (array_merge($sharedMetaFields, $categoryFields) as $field) {
            if (array_key_exists($field, $v)) {
                $categoryMeta[$field] = $v[$field];
            }
        }

        $payeeName = $v['payee_name'] ?? $existing?->payee_name;
        if ($category === 'home_expenses') {
            $payeeName = $v['paid_to_store'] ?? $payeeName;
        } elseif ($category === 'credit_card_payments') {
            $payeeName = $v['card_name'] ?? $payeeName;
        } elseif ($category === 'utilities') {
            $payeeName = $v['utility_type'] ?? $payeeName;
        }

        $departmentId = $v['department_id'] ?? $existing?->department_id;
        $costCentre = $v['cost_centre'] ?? $existing?->cost_centre;
        if ($category === 'department_daily_expenses') {
            if (empty($departmentId) && !empty($costCentre)) {
                $dept = Department::where('code', $costCentre)->first();
                $departmentId = $dept?->id;
            }
            if (empty($costCentre) && $departmentId) {
                $dept = Department::find($departmentId);
                $costCentre = $dept?->code;
            }
        }
        if ($category === 'office_expenses' && empty($departmentId) && !empty($v['department'])) {
            $dept = Department::where('name', $v['department'])->orWhere('code', $v['department'])->first();
            $departmentId = $dept?->id ?? $departmentId;
        }

        $expenseCategoryId = $existing->expense_category_id ?? $this->expenseCategoryIdFor($category, $meta['label']);
        $voucherNo = $existing?->voucher_no ?: $this->nextFormId($category);

        return [
            'voucher_no' => $voucherNo,
            'expense_category_id' => $expenseCategoryId,
            'module_category' => $category,
            'title' => $title,
            'amount' => $amount,
            'paid_amount' => $paidAmount,
            'expense_date' => $expenseDate,
            'due_date' => $dueDate,
            'payment_method' => $paymentMethod,
            'payment_source' => $paymentSource,
            'payee_name' => $payeeName,
            'description' => $v['description'] ?? $existing->description ?? null,
            'status' => $status,
            'is_frozen' => $isFrozen,
            'frozen_at' => $isFrozen ? ($existing?->frozen_at ?? now()) : null,
            'frozen_by' => $isFrozen ? ($existing?->frozen_by ?? Auth::id()) : null,
            'is_overpayment_flagged' => $isOverpaid,
            'department_id' => $departmentId,
            'cost_centre' => $costCentre,
            'user_id' => $existing->user_id ?? Auth::id(),
            'updated_by' => Auth::id(),
            'meta' => $categoryMeta,
        ];
    }

    protected function handleUpload(Request $request): ?string
    {
        if (!$request->hasFile('receipt_file')) {
            return null;
        }

        $file = $request->file('receipt_file');
        $dir = public_path('uploads/expenses_receipts');
        if (!is_dir($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');
        $filename = 'exp_' . date('Ymd_His') . '_' . Str::random(6) . '.' . $ext;
        $file->move($dir, $filename);

        return 'uploads/expenses_receipts/' . $filename;
    }

    protected function deleteStoredAttachment(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }
        $full = $this->safeAttachmentPath($relativePath);
        if ($full && is_file($full)) {
            @unlink($full);
        }
    }

    protected function safeAttachmentPath(string $relativePath): ?string
    {
        $uploadsRoot = realpath(public_path('uploads'));
        $target = realpath(public_path(ltrim($relativePath, '/\\')));
        if (!$uploadsRoot || !$target || !str_starts_with($target, $uploadsRoot)) {
            return null;
        }
        return $target;
    }

    protected function resolveAttachmentInfo(Expense $expense): ?array
    {
        if (empty($expense->receipt_file)) {
            return null;
        }

        $fullPath = $this->safeAttachmentPath($expense->receipt_file);
        $exists = $fullPath && is_file($fullPath);
        $fileName = basename($expense->receipt_file);
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $bytes = $exists ? filesize($fullPath) : 0;

        $sizeLabel = 'Unknown';
        if ($bytes > 0) {
            $sizeLabel = $bytes >= 1048576
                ? number_format($bytes / 1048576, 2) . ' MB'
                : number_format($bytes / 1024, 1) . ' KB';
        }

        return [
            'exists' => $exists,
            'file_name' => $fileName,
            'extension' => strtoupper($ext ?: 'FILE'),
            'is_image' => in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true),
            'is_pdf' => $ext === 'pdf',
            'size_label' => $sizeLabel,
            'view_url' => route('expenses.module.attachment', [$expense->module_category, $expense->id]),
            'download_url' => route('expenses.module.attachment', [$expense->module_category, $expense->id, 'download' => 1]),
        ];
    }

    protected function expenseCategoryIdFor(string $category, string $label): int
    {
        $cat = ExpenseCategory::where('code', $category)->orWhere('name', $label)->first();

        if (!$cat) {
            $cat = ExpenseCategory::create([
                'name' => $label,
                'code' => $category,
                'color' => self::CATEGORIES[$category]['color'] ?? '#0755B8',
                'description' => $label,
                'status' => 'active',
            ]);
        }

        return $cat->id;
    }

    protected function periodRange(string $period, Request $request): array
    {
        $now = Carbon::now();

        try {
            return match ($period) {
                'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
                'this_week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
                'this_quarter' => [$now->copy()->firstOfQuarter(), $now->copy()->lastOfQuarter()->endOfDay()],
                'this_year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
                'last_month' => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
                'all' => [null, null],
                'custom' => [
                    $request->query('from') ? Carbon::parse($request->query('from'))->startOfDay() : null,
                    $request->query('to') ? Carbon::parse($request->query('to'))->endOfDay() : null,
                ],
                default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()],
            };
        } catch (\Throwable $e) {
            return [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()];
        }
    }

    protected function applyPeriod($query, ?Carbon $from, ?Carbon $to): void
    {
        if ($from) {
            $query->whereDate('expense_date', '>=', $from);
        }
        if ($to) {
            $query->whereDate('expense_date', '<=', $to);
        }
    }
}
