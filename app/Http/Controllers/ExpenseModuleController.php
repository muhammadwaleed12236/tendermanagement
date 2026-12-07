<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Company;
use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ExpenseModuleController extends Controller
{
    /**
     * The five Expenses Module categories.
     */
    public const CATEGORIES = [
        'home_expenses' => [
            'label' => 'Home Expenses',
            'short' => 'Home Expenses',
            'description' => 'Household bills, groceries & family disbursements',
            'prefix' => 'HOME',
            'icon' => 'home',
            'color' => '#1f62d6',
        ],
        'office_expenses' => [
            'label' => 'Office Expenses',
            'short' => 'Office Expenses',
            'description' => 'Office supplies, maintenance & vendor invoices',
            'prefix' => 'OFFICE',
            'icon' => 'office',
            'color' => '#0e2443',
        ],
        'department_daily_expenses' => [
            'label' => 'Department Daily Expenses',
            'short' => 'Department Daily',
            'description' => 'Daily operational spend linked to cost centres',
            'prefix' => 'DEPT',
            'icon' => 'department',
            'color' => '#2b7de9',
        ],
        'credit_card_payments' => [
            'label' => 'Credit Card Payments',
            'short' => 'Credit Card',
            'description' => 'Card statements, due dates & partial settlements',
            'prefix' => 'CARD',
            'icon' => 'card',
            'color' => '#475569',
        ],
        'utilities' => [
            'label' => 'Utilities (SSGC, Water, etc.)',
            'short' => 'Utilities',
            'description' => 'SSGC, water, electricity, gas & internet bills',
            'prefix' => 'UTIL',
            'icon' => 'utility',
            'color' => '#60a5fa',
        ],
    ];

    public const PAYMENT_SOURCES = [
        'Cash', 'Bank Transfer', 'Credit Card', 'Debit Card', 'Cheque', 'Online', 'Petty Cash',
    ];

    public const PAYMENT_METHODS = [
        'Cash' => 'cash',
        'Bank Transfer' => 'bank_transfer',
        'Credit Card' => 'online',
        'Debit Card' => 'online',
        'Cheque' => 'cheque',
        'Online' => 'online',
        'Petty Cash' => 'cash',
    ];

    /* --------------------------------------------------------------------- */
    /* Navigation & Dashboard                                                 */
    /* --------------------------------------------------------------------- */

    public function dashboard(Request $request)
    {
        $period = $request->query('period', 'this_month');
        [$from, $to] = $this->periodRange($period, $request);

        $categories = self::CATEGORIES;

        // Category cards + per-category stats (actual DB data)
        $categoryStats = [];
        $nextFormIds = [];
        foreach ($categories as $key => $meta) {
            $base = Expense::module($key);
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

        // Upcoming payment reminders (actual due dates, unpaid, excluding dismissed/snoozed)
        $today = Carbon::today()->toDateString();
        $reminders = Expense::module()
            ->with('department')
            ->whereNotNull('due_date')
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->orderBy('due_date')
            ->get()
            ->filter(function (Expense $exp) use ($today) {
                $m = $exp->meta ?? [];
                if (!empty($m['reminder_dismissed'])) {
                    return false;
                }
                if (!empty($m['reminder_snoozed_until']) && $m['reminder_snoozed_until'] > $today) {
                    return false;
                }
                return true;
            })
            ->take(8)
            ->values();

        // Expenses summary (filtered period)
        $summaryQuery = Expense::module();
        $this->applyPeriod($summaryQuery, $from, $to);

        $summaryTotal = (float) (clone $summaryQuery)->sum('amount');
        $summaryPaid = (float) (clone $summaryQuery)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)"));
        $summaryCount = (clone $summaryQuery)->count();

        $breakdown = [];
        foreach ($categories as $key => $meta) {
            $q = Expense::module($key);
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

        // Bottom summary cards (all-time actual DB data)
        $allModule = Expense::module();
        $totalExpenses = (float) (clone $allModule)->sum('amount');
        $paidAmount = (float) (clone $allModule)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)"));
        $pendingAmount = max(0.0, $totalExpenses - $paidAmount);
        $totalTransactions = (clone $allModule)->count();

        return view('expenses_module.dashboard', [
            'categories' => $categories,
            'categoryStats' => $categoryStats,
            'nextFormIds' => $nextFormIds,
            'reminders' => $reminders,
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
            'totalTransactions' => $totalTransactions,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function reminders(Request $request)
    {
        $statusFilter = $request->query('filter', 'active'); // active, overdue, snoozed, dismissed, paid, all
        $categoryFilter = $request->query('category', '');
        $today = Carbon::today()->toDateString();

        $query = Expense::module()->with('department')->whereNotNull('due_date')->orderBy('due_date');
        if ($categoryFilter && array_key_exists($categoryFilter, self::CATEGORIES)) {
            $query->where('module_category', $categoryFilter);
        }

        $allDue = $query->get();

        $activeCount = 0;
        $overdueCount = 0;
        $snoozedCount = 0;

        foreach ($allDue as $item) {
            $m = $item->meta ?? [];
            $isSettled = in_array($item->status, ['paid', 'cancelled'], true);
            $isDismissed = !empty($m['reminder_dismissed']);
            $isSnoozed = !empty($m['reminder_snoozed_until']) && $m['reminder_snoozed_until'] > $today;
            if (!$isSettled && !$isDismissed && !$isSnoozed) {
                $activeCount++;
                if ($item->due_date && $item->due_date->lt(Carbon::today())) {
                    $overdueCount++;
                }
            }
            if ($isSnoozed && !$isSettled) {
                $snoozedCount++;
            }
        }

        $filtered = $allDue->filter(function (Expense $exp) use ($statusFilter, $today) {
            $m = $exp->meta ?? [];
            $isSettled = in_array($exp->status, ['paid', 'cancelled'], true);
            $isDismissed = !empty($m['reminder_dismissed']);
            $isSnoozed = !empty($m['reminder_snoozed_until']) && $m['reminder_snoozed_until'] > $today;

            return match ($statusFilter) {
                'overdue' => !$isSettled && !$isDismissed && $exp->due_date && $exp->due_date->lt(Carbon::today()),
                'snoozed' => !$isSettled && $isSnoozed,
                'dismissed' => $isDismissed,
                'paid' => $exp->status === 'paid',
                'all' => true,
                default => !$isSettled && !$isDismissed && !$isSnoozed, // active
            };
        })->values();

        // Manual LengthAwarePaginator so filter logic matches exactly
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
        ]);
    }

    /**
     * Authenticated JSON endpoint used ONLY when user opens the Payment Reminder popup.
     * Prevents sensitive due amounts from ever being leaked into the dashboard table DOM.
     */
    public function showReminder(Expense $expense)
    {
        abort_if(!$expense->module_category || !array_key_exists($expense->module_category, self::CATEGORIES), 404);
        $expense->load('department');
        $meta = $expense->meta ?? [];
        $catMeta = self::CATEGORIES[$expense->module_category];

        $today = Carbon::today();
        $due = $expense->due_date ? $expense->due_date->copy()->startOfDay() : null;
        $isOverdue = $due ? ($due->lt($today) && $expense->status !== 'paid') : false;

        $daysLabel = '-';
        if ($due) {
            $diff = $today->diffInDays($due, false);
            if ($diff === 0) {
                $daysLabel = 'Due Today';
            } elseif ($diff > 0) {
                $daysLabel = "Due in {$diff} day" . ($diff === 1 ? '' : 's');
            } else {
                $abs = abs($diff);
                $daysLabel = "{$abs} day" . ($abs === 1 ? '' : 's') . ' overdue';
            }
        }

        $accountLabel = $expense->payee_name ?: $expense->title;
        if ($expense->module_category === 'credit_card_payments') {
            $cardName = $meta['card_name'] ?? $expense->payee_name ?? 'Credit Card';
            $last4 = $meta['card_last4'] ?? '';
            $accountLabel = $last4 ? "{$cardName} (•••• {$last4})" : $cardName;
        } elseif ($expense->module_category === 'utilities') {
            $uType = $meta['utility_type'] ?? $expense->title ?? 'Utility';
            $acc = $meta['consumer_number'] ?? '';
            $accountLabel = $acc ? "{$uType} — Acc # {$acc}" : $uType;
        }

        return response()->json([
            'id' => $expense->id,
            'module_category' => $expense->module_category,
            'category_label' => $catMeta['label'],
            'voucher_no' => $expense->voucher_no,
            'title' => $expense->title,
            'account_label' => $accountLabel,
            'due_date_formatted' => $due ? $due->format('M d, Y') : '-',
            'due_date_raw' => $due ? $due->toDateString() : '',
            'is_overdue' => $isOverdue,
            'days_label' => $daysLabel,
            'amount' => (float) $expense->amount,
            'paid_amount' => $expense->paid_amount_value,
            'remaining_amount' => $expense->pending_amount_value,
            'minimum_due' => isset($meta['minimum_due']) && $meta['minimum_due'] !== '' ? (float) $meta['minimum_due'] : null,
            'payment_source' => $expense->payment_source ?: ($expense->module_category === 'credit_card_payments' ? 'Bank Transfer' : ''),
            'status' => $expense->status,
            'remind_before_days' => !empty($meta['remind_before_days']),
            'snoozed_until' => $meta['reminder_snoozed_until'] ?? null,
            'detail_url' => route('expenses.module.show', [$expense->module_category, $expense->id]),
            'category_url' => route('expenses.module.category', $expense->module_category),
            'action_url' => route('expenses.module.reminders.action', $expense->id),
        ]);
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
            'snooze_days' => ['nullable', 'integer', 'min:1', 'max:30'],
            'remind_before_days' => ['nullable', 'boolean'],
        ]);

        $meta = $expense->meta ?? [];
        $action = $validated['action'];
        $message = 'Reminder updated.';

        if ($action === 'pay_now') {
            $remaining = $expense->pending_amount_value;
            $payNow = isset($validated['pay_amount']) ? (float) $validated['pay_amount'] : $remaining;
            if ($payNow <= 0) {
                $payNow = (float) $expense->amount;
            }
            $newPaid = min((float) $expense->amount, $expense->paid_amount_value + $payNow);
            $newStatus = $newPaid >= (float) $expense->amount ? 'paid' : 'pending';

            $payDate = $validated['payment_date'] ?? now()->toDateString();
            $paySource = $validated['payment_source'] ?? $expense->payment_source ?? 'Bank Transfer';

            $meta['payment_date'] = $payDate;
            if (!empty($validated['payment_reference'])) {
                $meta['payment_reference'] = $validated['payment_reference'];
            }
            unset($meta['reminder_snoozed_until'], $meta['reminder_dismissed']);

            $expense->update([
                'paid_amount' => $newPaid,
                'status' => $newStatus,
                'payment_source' => $paySource,
                'payment_method' => self::PAYMENT_METHODS[$paySource] ?? $expense->payment_method,
                'meta' => $meta,
            ]);

            $message = $newStatus === 'paid'
                ? "Payment recorded cleanly for [{$expense->voucher_no}]. Marked as Paid."
                : 'Partial payment of PKR ' . number_format($payNow, 2) . " recorded for [{$expense->voucher_no}].";

            ActivityLog::record(
                action: 'updated',
                module: 'Expenses',
                subjectId: $expense->id,
                subjectType: Expense::class,
                description: $message,
                properties: ['voucher_no' => $expense->voucher_no, 'pay_amount' => $payNow, 'status' => $newStatus]
            );
        } elseif ($action === 'snooze') {
            $days = (int) ($validated['snooze_days'] ?? 3);
            $until = Carbon::today()->addDays($days)->toDateString();
            $meta['reminder_snoozed_until'] = $until;
            unset($meta['reminder_dismissed']);
            $expense->update(['meta' => $meta]);

            $message = "Reminder [{$expense->voucher_no}] snoozed until " . Carbon::parse($until)->format('M d, Y') . '.';
        } elseif ($action === 'dismiss') {
            $meta['reminder_dismissed'] = true;
            $expense->update(['meta' => $meta]);

            $message = "Reminder [{$expense->voucher_no}] dismissed.";
        } elseif ($action === 'toggle_remind_before') {
            $meta['remind_before_days'] = (bool) ($validated['remind_before_days'] ?? false);
            $expense->update(['meta' => $meta]);

            $message = !empty($meta['remind_before_days'])
                ? '1-day advance reminder enabled.'
                : '1-day advance reminder disabled.';
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
                'status' => $expense->status,
            ]);
        }

        return redirect()->back()->with('success', $message);
    }

    /* --------------------------------------------------------------------- */
    /* Category inner pages, Export & Print List                              */
    /* --------------------------------------------------------------------- */

    public function category(Request $request, string $category)
    {
        $meta = $this->categoryMeta($category);
        $query = $this->buildCategoryQuery($request, $category);

        // Capture filtered query for totals before paginating
        $totalsQuery = clone $query;
        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(20)->withQueryString();

        $totals = $this->computeTotals($totalsQuery);

        // Whole-category all-time counts for status pills
        $base = Expense::module($category);
        $statusCounts = [
            'all' => (clone $base)->count(),
            'paid' => (clone $base)->where('status', 'paid')->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
        ];

        return view('expenses_module.category', [
            'category' => $category,
            'meta' => $meta,
            'expenses' => $expenses,
            'totals' => $totals,
            'statusCounts' => $statusCounts,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'categories' => self::CATEGORIES,
            'nextFormId' => $this->nextFormId($category),
            'utilityTypes' => $this->distinctMetaValues($category, 'utility_type'),
        ]);
    }

    public function export(Request $request, string $category)
    {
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
        }

        $rows = [];
        foreach ($rowsCollection as $e) {
            $m = $e->meta ?? [];
            if ($category === 'department_daily_expenses') {
                $rows[] = [
                    $e->voucher_no,
                    $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $e->cost_centre ?: '-',
                    $e->department?->name ?: '-',
                    $e->payment_source ?: '-',
                    $e->description ?: '-',
                    (float) $e->amount,
                    $e->paid_amount_value,
                    $e->pending_amount_value,
                    ucfirst($e->status),
                ];
            } elseif ($category === 'credit_card_payments') {
                $rows[] = [
                    $e->voucher_no,
                    $m['card_name'] ?? $e->payee_name ?? '-',
                    $m['card_last4'] ?? '-',
                    $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $e->due_date ? $e->due_date->format('Y-m-d') : '-',
                    (float) $e->amount,
                    $e->paid_amount_value,
                    $e->pending_amount_value,
                    ucfirst($e->status),
                    $e->description ?: '-',
                ];
            } elseif ($category === 'utilities') {
                $rows[] = [
                    $e->voucher_no,
                    $m['utility_type'] ?? $e->title,
                    $m['consumer_number'] ?? '-',
                    $m['billing_month'] ?? '-',
                    $e->due_date ? $e->due_date->format('Y-m-d') : '-',
                    (float) $e->amount,
                    $e->paid_amount_value,
                    $e->pending_amount_value,
                    !empty($m['payment_date']) ? $m['payment_date'] : '-',
                    $e->payment_source ?: '-',
                    ucfirst($e->status),
                ];
            } else {
                $payee = $category === 'home_expenses'
                    ? ($m['paid_to_store'] ?? $e->payee_name ?? '-')
                    : ($e->payee_name ?? '-');
                $detail = $category === 'home_expenses'
                    ? ($m['expense_type'] ?? $e->title)
                    : ($m['expense_category'] ?? $e->title);
                $rows[] = [
                    $e->voucher_no,
                    $e->expense_date ? $e->expense_date->format('Y-m-d') : '-',
                    $detail,
                    $payee,
                    $e->description ?: '-',
                    $e->payment_source ?: '-',
                    (float) $e->amount,
                    $e->paid_amount_value,
                    $e->pending_amount_value,
                    ucfirst($e->status),
                ];
            }
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, $meta['short'] ?? $meta['label']);
        $filename = Str::slug($meta['label']) . '-' . now()->format('Y-m-d') . '.xlsx';

        return response()->download($tmpFile, $filename)->deleteFileAfterSend(true);
    }

    public function printList(Request $request, string $category)
    {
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
            'filters' => $request->only(['search', 'status', 'payment_source', 'date_from', 'date_to', 'department_id', 'cost_centre']),
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Individual Expense Detail Page, Attachment & Voucher Print             */
    /* --------------------------------------------------------------------- */

    public function show(string $category, Expense $expense)
    {
        $meta = $this->categoryMeta($category);
        abort_if($expense->module_category !== $category, 404);

        $expense->load(['department', 'user', 'approver']);
        $attachmentInfo = $this->resolveAttachmentInfo($expense);

        return view('expenses_module.show', [
            'category' => $category,
            'meta' => $meta,
            'expense' => $expense,
            'attachmentInfo' => $attachmentInfo,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'nextFormId' => $expense->voucher_no,
        ]);
    }

    public function attachment(Request $request, string $category, Expense $expense)
    {
        $this->categoryMeta($category);
        abort_if($expense->module_category !== $category || empty($expense->receipt_file), 404);

        $fullPath = $this->safeAttachmentPath($expense->receipt_file);
        abort_if(!$fullPath || !is_file($fullPath), 404);

        if ($request->boolean('download')) {
            return response()->download($fullPath, basename($fullPath));
        }

        return response()->file($fullPath);
    }

    public function printVoucher(string $category, Expense $expense)
    {
        $meta = $this->categoryMeta($category);
        abort_if($expense->module_category !== $category, 404);

        $expense->load(['department', 'user', 'approver']);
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
    /* Create / Update / Delete                                               */
    /* --------------------------------------------------------------------- */

    public function store(Request $request, string $category)
    {
        $meta = $this->categoryMeta($category);
        $validated = $this->validateExpense($request, $category);

        $receiptPath = $this->handleUpload($request);

        $expense = DB::transaction(function () use ($validated, $category, $meta, $receiptPath) {
            $attrs = $this->buildAttributes($validated, $category, $meta);
            if ($receiptPath !== null) {
                $attrs['receipt_file'] = $receiptPath;
            }
            return Expense::create($attrs);
        });

        ActivityLog::record(
            action: 'created',
            module: 'Expenses',
            subjectId: $expense->id,
            subjectType: Expense::class,
            description: "Recorded {$meta['label']} [{$expense->voucher_no}] '{$expense->title}' of PKR " . number_format($expense->amount, 2) . '.',
            properties: $expense->toArray()
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$expense->voucher_no}] saved successfully.");
    }

    public function update(Request $request, string $category, Expense $expense)
    {
        abort_if($expense->module_category !== $category, 404);
        $meta = $this->categoryMeta($category);
        $validated = $this->validateExpense($request, $category, $expense->id);

        $newPath = $this->handleUpload($request);
        $removeAttachment = $request->boolean('remove_attachment');

        DB::transaction(function () use ($expense, $validated, $category, $meta, $newPath, $removeAttachment) {
            $attrs = $this->buildAttributes($validated, $category, $meta, $expense);
            if ($newPath !== null) {
                $this->deleteStoredAttachment($expense->receipt_file);
                $attrs['receipt_file'] = $newPath;
            } elseif ($removeAttachment && $expense->receipt_file) {
                $this->deleteStoredAttachment($expense->receipt_file);
                $attrs['receipt_file'] = null;
            }
            $expense->update($attrs);
        });

        ActivityLog::record(
            action: 'updated',
            module: 'Expenses',
            subjectId: $expense->id,
            subjectType: Expense::class,
            description: "Updated {$meta['label']} [{$expense->voucher_no}] '{$expense->title}'.",
            properties: $expense->toArray()
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$expense->voucher_no}] updated successfully.");
    }

    public function destroy(string $category, Expense $expense)
    {
        abort_if($expense->module_category !== $category, 404);
        $meta = $this->categoryMeta($category);
        $voucher = $expense->voucher_no;

        $this->deleteStoredAttachment($expense->receipt_file);
        $expense->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Expenses',
            description: "Deleted {$meta['label']} [{$voucher}].",
            properties: ['voucher_no' => $voucher]
        );

        return redirect()->route('expenses.module.category', $category)->with('success', "{$meta['label']} [{$voucher}] deleted successfully.");
    }

    /* --------------------------------------------------------------------- */
    /* Supporting data endpoints                                              */
    /* --------------------------------------------------------------------- */

    public function edit(string $category, Expense $expense)
    {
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
    /* Internals                                                              */
    /* --------------------------------------------------------------------- */

    protected function categoryMeta(string $category): array
    {
        abort_unless(array_key_exists($category, self::CATEGORIES), 404);

        return self::CATEGORIES[$category];
    }

    protected function buildCategoryQuery(Request $request, string $category)
    {
        $query = Expense::module($category)->with(['department', 'user']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('voucher_no', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('payee_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('payment_source', 'like', "%{$search}%")
                    ->orWhere('cost_centre', 'like', "%{$search}%")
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
                // ignore malformed date filter
            }
        }
        if ($dateTo = $request->query('date_to')) {
            try {
                $query->whereDate('expense_date', '<=', Carbon::parse($dateTo));
            } catch (\Throwable $e) {
                // ignore malformed date filter
            }
        }

        if (in_array($category, ['department_daily_expenses', 'office_expenses'], true) && $request->query('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }
        if ($category === 'department_daily_expenses' && $request->query('cost_centre')) {
            $query->where('cost_centre', $request->query('cost_centre'));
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
        $totals = [
            'count' => (clone $query)->count(),
            'total' => (float) (clone $query)->sum('amount'),
            'paid' => (float) (clone $query)->sum(DB::raw("COALESCE(paid_amount, CASE WHEN status = 'paid' THEN amount ELSE 0 END)")),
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

    public function nextFormId(string $category): string
    {
        $meta = self::CATEGORIES[$category] ?? ['prefix' => 'EXP'];
        $prefix = 'FORM-' . $meta['prefix'];
        $year = date('Y');

        $count = Expense::module($category)
            ->whereYear('created_at', $year)
            ->count();

        do {
            $count++;
            $candidate = sprintf('%s-%s-%04d', $prefix, $year, $count);
        } while (Expense::where('voucher_no', $candidate)->exists());

        return $candidate;
    }

    protected function validateExpense(Request $request, string $category, ?int $ignoreId = null): array
    {
        $rules = [
            'voucher_no' => [
                'nullable',
                'string',
                'max:60',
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
                    'payee_name' => ['nullable', 'string', 'max:200'],
                    'title' => ['nullable', 'string', 'max:255'],
                ];
                break;
            case 'credit_card_payments':
                unset($rules['expense_date']);
                $rules += [
                    'expense_date' => ['nullable', 'date'],
                    'card_name' => ['required', 'string', 'max:200'],
                    'card_last4' => ['required', 'string', 'max:4', 'min:4'],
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
                    'billing_month' => ['nullable', 'string', 'max:50'],
                    'due_date' => ['required', 'date'],
                    'paid_amount' => ['required', 'numeric', 'min:0'],
                    'payment_date' => ['nullable', 'date'],
                ];
                break;
        }

        if (!in_array($category, ['credit_card_payments', 'utilities'], true)) {
            $rules['paid_amount'] = ['nullable', 'numeric', 'min:0'];
        }

        return $request->validate($rules);
    }

    protected function buildAttributes(array $v, string $category, array $meta, ?Expense $existing = null): array
    {
        $existingMeta = $existing?->meta ?? [];

        $paymentSource = $v['payment_source'] ?? ($category === 'credit_card_payments' ? ($existing->payment_source ?? 'Credit Card') : ($existing->payment_source ?? null));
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
            'home_expenses' => ['expense_type', 'paid_to_store', 'household_member'],
            'office_expenses' => ['expense_category', 'bill_invoice_number', 'department'],
            'department_daily_expenses' => [],
            'credit_card_payments' => ['card_name', 'card_last4', 'minimum_due'],
            'utilities' => ['utility_type', 'consumer_number', 'billing_month'],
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
        $voucherNo = !empty($v['voucher_no'])
            ? $v['voucher_no']
            : ($existing->voucher_no ?? $this->nextFormId($category));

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
            'department_id' => $departmentId,
            'cost_centre' => $costCentre,
            'user_id' => $existing->user_id ?? Auth::id(),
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
                'color' => '#1f62d6',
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
