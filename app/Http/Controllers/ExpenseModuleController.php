<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
            'description' => 'Household & personal home expenses',
            'prefix' => 'HOME',
            'icon' => 'home',
        ],
        'office_expenses' => [
            'label' => 'Office Expenses',
            'short' => 'Office Expenses',
            'description' => 'Office operations, stationery & vendor bills',
            'prefix' => 'OFFICE',
            'icon' => 'office',
        ],
        'department_daily_expenses' => [
            'label' => 'Department Daily Expenses',
            'short' => 'Department Daily',
            'description' => 'Departmental daily disbursements & cost centres',
            'prefix' => 'DEPT',
            'icon' => 'department',
        ],
        'credit_card_payments' => [
            'label' => 'Credit Card Payments',
            'short' => 'Credit Card',
            'description' => 'Credit card bill & payment tracking',
            'prefix' => 'CARD',
            'icon' => 'card',
        ],
        'utilities' => [
            'label' => 'Utilities (SSGC, Water, etc.)',
            'short' => 'Utilities',
            'description' => 'SSGC, water, electricity & other utilities',
            'prefix' => 'UTIL',
            'icon' => 'utility',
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

        // Category cards + per-category totals (actual DB data)
        $categoryStats = [];
        foreach ($categories as $key => $meta) {
            $base = Expense::module($key);
            $categoryStats[$key] = [
                'count' => (clone $base)->count(),
                'total' => (float) (clone $base)->sum('amount'),
            ];
        }

        // Upcoming payment reminders (actual due dates, unpaid)
        $reminders = Expense::module()
            ->whereNotNull('due_date')
            ->whereNotIn('status', ['paid', 'cancelled'])
            ->orderBy('due_date')
            ->take(8)
            ->get();

        // Expenses summary (filtered period)
        $summaryQuery = Expense::module();
        $this->applyPeriod($summaryQuery, $from, $to);

        $summaryTotal = (float) (clone $summaryQuery)->sum('amount');
        $summaryPaid = (float) (clone $summaryQuery)->sum(DB::raw('COALESCE(paid_amount, CASE WHEN status = \'paid\' THEN amount ELSE 0 END)'));
        $summaryCount = (clone $summaryQuery)->count();

        $breakdown = [];
        foreach ($categories as $key => $meta) {
            $q = Expense::module($key);
            $this->applyPeriod($q, $from, $to);
            $total = (float) $q->sum('amount');
            $breakdown[$key] = ['label' => $meta['label'], 'total' => $total];
        }
        $breakdownTotal = array_sum(array_column($breakdown, 'total'));

        // Bottom summary cards (all-time actual data)
        $allModule = Expense::module();
        $totalExpenses = (float) (clone $allModule)->sum('amount');
        $paidAmount = (float) (clone $allModule)->sum(DB::raw('COALESCE(paid_amount, CASE WHEN status = \'paid\' THEN amount ELSE 0 END)'));
        $pendingAmount = max(0.0, $totalExpenses - $paidAmount);
        $totalTransactions = (clone $allModule)->count();

        return view('expenses_module.dashboard', [
            'categories' => $categories,
            'categoryStats' => $categoryStats,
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
            'from' => $from,
            'to' => $to,
        ]);
    }

    public function reminders(Request $request)
    {
        $reminders = Expense::module()
            ->whereNotNull('due_date')
            ->orderBy('due_date')
            ->paginate(20)
            ->withQueryString();

        return view('expenses_module.reminders', [
            'reminders' => $reminders,
            'categories' => self::CATEGORIES,
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Category inner pages                                                   */
    /* --------------------------------------------------------------------- */

    public function category(Request $request, string $category)
    {
        $meta = $this->categoryMeta($category);

        $query = Expense::module($category)->with(['department', 'user']);

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('voucher_no', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhere('payee_name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('payment_source', 'like', "%{$search}%")
                    ->orWhere('cost_centre', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($source = $request->query('payment_source')) {
            $query->where('payment_source', $source);
        }

        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('expense_date', '>=', Carbon::parse($dateFrom));
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('expense_date', '<=', Carbon::parse($dateTo));
        }

        // Category-specific filters
        if ($category === 'department_daily_expenses' && $request->query('department_id')) {
            $query->where('department_id', $request->query('department_id'));
        }
        if ($category === 'department_daily_expenses' && $request->query('cost_centre')) {
            $query->where('cost_centre', $request->query('cost_centre'));
        }

        // Capture filtered query (without pagination) for totals before paginating.
        $totalsQuery = clone $query;
        $expenses = $query->orderByDesc('expense_date')->orderByDesc('id')->paginate(20)->withQueryString();

        // Summary for current filtered set (recompute totals on full filtered query)
        $totals = [
            'count' => (clone $totalsQuery)->count(),
            'total' => (float) (clone $totalsQuery)->sum('amount'),
            'paid' => (float) (clone $totalsQuery)->sum(DB::raw('COALESCE(paid_amount, CASE WHEN status = \'paid\' THEN amount ELSE 0 END)')),
        ];
        $totals['pending'] = max(0.0, $totals['total'] - $totals['paid']);

        return view('expenses_module.category', [
            'category' => $category,
            'meta' => $meta,
            'expenses' => $expenses,
            'totals' => $totals,
            'departments' => $this->departments(),
            'costCentres' => $this->costCentres(),
            'paymentSources' => self::PAYMENT_SOURCES,
            'categories' => self::CATEGORIES,
            'nextFormId' => $this->nextFormId($category),
        ]);
    }

    /* --------------------------------------------------------------------- */
    /* Create / Update / Delete                                               */
    /* --------------------------------------------------------------------- */

    public function store(Request $request, string $category)
    {
        $meta = $this->categoryMeta($category);
        $validated = $this->validateExpense($request, $category);

        $expense = DB::transaction(function () use ($validated, $category, $meta) {
            return Expense::create($this->buildAttributes($validated, $category, $meta));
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

        DB::transaction(function () use ($expense, $validated, $category, $meta) {
            $expense->update($this->buildAttributes($validated, $category, $meta, $expense));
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

        $expense->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Expenses',
            description: "Deleted {$meta['label']} [{$voucher}].",
            properties: ['voucher_no' => $voucher]
        );

        return redirect()->back()->with('success', "{$meta['label']} [{$voucher}] deleted successfully.");
    }

    /* --------------------------------------------------------------------- */
    /* Supporting data endpoints                                              */
    /* --------------------------------------------------------------------- */

    public function edit(string $category, Expense $expense)
    {
        abort_if($expense->module_category !== $category, 404);
        $expense->load('department');

        return response()->json($expense);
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

        // Ensure uniqueness
        do {
            $count++;
            $candidate = sprintf('%s-%s-%04d', $prefix, $year, $count);
        } while (Expense::where('voucher_no', $candidate)->exists());

        return $candidate;
    }

    protected function validateExpense(Request $request, string $category, ?int $ignoreId = null): array
    {
        $rules = [
            'expense_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:2000'],
            'payment_source' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['paid', 'pending', 'cancelled'])],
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
                    'title' => ['nullable', 'string', 'max:255'],
                ];
                break;
            case 'credit_card_payments':
                $rules = array_diff_key($rules, ['amount' => 1, 'expense_date' => 1, 'payment_source' => 1]);
                $rules += [
                    'card_name' => ['required', 'string', 'max:200'],
                    'card_last4' => ['required', 'string', 'max:4', 'min:4'],
                    'payment_date' => ['required', 'date'],
                    'due_date' => ['required', 'date'],
                    'amount' => ['required', 'numeric', 'min:0.01'], // total bill
                    'paid_amount' => ['required', 'numeric', 'min:0'],
                ];
                break;
            case 'utilities':
                $rules += [
                    'utility_type' => ['required', 'string', 'max:100'],
                    'consumer_number' => ['nullable', 'string', 'max:100'],
                    'billing_month' => ['nullable', 'string', 'max:50'],
                    'due_date' => ['required', 'date'],
                    'paid_amount' => ['required', 'numeric', 'min:0'],
                    'payment_date' => ['nullable', 'date'],
                ];
                break;
        }

        // Allow optional explicit paid_amount for non credit-card categories
        if (!in_array($category, ['credit_card_payments', 'utilities'], true)) {
            $rules['paid_amount'] = ['nullable', 'numeric', 'min:0'];
        }

        return $request->validate($rules);
    }

    protected function buildAttributes(array $v, string $category, array $meta, ?Expense $existing = null): array
    {
        $existingMeta = $existing?->meta ?? [];

        // Payment source + mapped payment method
        $paymentSource = $v['payment_source'] ?? ($category === 'credit_card_payments' ? 'Credit Card' : ($existing->payment_source ?? null));
        $paymentMethod = self::PAYMENT_METHODS[$paymentSource] ?? 'cash';

        $amount = (float) $v['amount'];
        $paidAmount = array_key_exists('paid_amount', $v) && $v['paid_amount'] !== null
            ? (float) $v['paid_amount']
            : ($existing->paid_amount ?? null);

        // Status tracking
        $status = $v['status'] ?? null;
        if ($category === 'credit_card_payments' || $category === 'utilities') {
            $paid = $paidAmount ?? 0.0;
            $status = $paid >= $amount ? 'paid' : ($paid > 0 ? 'pending' : 'pending');
            if ($paid >= $amount && $amount > 0) {
                $status = 'paid';
            }
        } elseif ($status === null) {
            // simple categories: paid when fully paid
            if ($paidAmount !== null) {
                $status = $paidAmount >= $amount ? 'paid' : 'pending';
            } else {
                $status = $existing->status ?? 'paid';
            }
        }

        if ($status !== 'cancelled' && !in_array($status, ['paid', 'pending', 'cancelled'], true)) {
            $status = 'pending';
        }

        // normalize paid_amount for simple categories
        if (!in_array($category, ['credit_card_payments', 'utilities'], true) && $paidAmount === null) {
            $paidAmount = $status === 'paid' ? $amount : 0.0;
        }

        // title
        $title = $v['title'] ?? null;
        if (!$title) {
            $title = match ($category) {
                'home_expenses' => $v['expense_type'] ?? 'Home Expense',
                'office_expenses' => $v['expense_category'] ?? 'Office Expense',
                'department_daily_expenses' => 'Department Daily Expense',
                'credit_card_payments' => ($v['card_name'] ?? 'Credit Card') . ' payment',
                'utilities' => ($v['utility_type'] ?? 'Utility') . ' bill',
                default => $meta['label'],
            };
        }

        // due date
        $dueDate = $v['due_date'] ?? null;
        if ($category === 'utilities' && empty($dueDate)) {
            $dueDate = $v['payment_date'] ?? null;
        }

        // expense_date
        $expenseDate = $v['expense_date']
            ?? ($v['payment_date'] ?? null)
            ?? ($existing->expense_date ? Carbon::parse($existing->expense_date)->toDateString() : now()->toDateString());

        // category-specific extras -> meta
        $categoryMeta = $existingMeta;
        $categoryFields = match ($category) {
            'home_expenses' => ['expense_type', 'paid_to_store', 'household_member'],
            'office_expenses' => ['expense_category', 'bill_invoice_number', 'department'],
            'department_daily_expenses' => [],
            'credit_card_payments' => ['card_name', 'card_last4'],
            'utilities' => ['utility_type', 'consumer_number', 'billing_month', 'payment_date'],
            default => [],
        };
        foreach ($categoryFields as $field) {
            if (array_key_exists($field, $v)) {
                $categoryMeta[$field] = $v[$field];
            }
        }

        // payee name mapping
        $payeeName = $v['payee_name'] ?? null;
        if ($category === 'home_expenses') {
            $payeeName = $v['paid_to_store'] ?? $payeeName;
        } elseif ($category === 'credit_card_payments') {
            $payeeName = $v['card_name'] ?? $payeeName;
        } elseif ($category === 'utilities') {
            $payeeName = $v['utility_type'] ?? $payeeName;
        }

        // department + cost centre
        $departmentId = $v['department_id'] ?? $existing->department_id ?? null;
        $costCentre = $v['cost_centre'] ?? $existing->cost_centre ?? null;
        if ($category === 'department_daily_expenses') {
            $departmentId = $v['department_id'] ?? $departmentId;
            if (empty($costCentre) && $departmentId) {
                $dept = Department::find($departmentId);
                $costCentre = $dept?->code;
            }
        }
        if ($category === 'office_expenses' && empty($departmentId) && !empty($v['department'])) {
            // match by name/code but never create duplicate departments
            $dept = Department::where('name', $v['department'])->orWhere('code', $v['department'])->first();
            $departmentId = $dept?->id ?? $departmentId;
        }

        $expenseCategoryId = $existing->expense_category_id ?? $this->expenseCategoryIdFor($category, $meta['label']);

        return [
            'voucher_no' => $existing->voucher_no ?? $this->nextFormId($category),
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

    protected function expenseCategoryIdFor(string $category, string $label): int
    {
        // Reuse existing expense_categories; match by kind code or name.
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

        return match ($period) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            'this_week' => [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()],
            'this_year' => [$now->copy()->startOfYear(), $now->copy()->endOfYear()],
            'last_month' => [$now->copy()->subMonthNoOverflow()->startOfMonth(), $now->copy()->subMonthNoOverflow()->endOfMonth()],
            'all' => [null, null],
            'custom' => [
                $request->query('from') ? Carbon::parse($request->query('from'))->startOfDay() : null,
                $request->query('to') ? Carbon::parse($request->query('to'))->endOfDay() : null,
            ],
            default => [$now->copy()->startOfMonth(), $now->copy()->endOfMonth()], // this_month
        };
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
