<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\Bill;
use App\Models\Company;
use App\Models\Department;
use App\Models\Tender;
use App\Services\AdvanceLedgerXlsxExporter;
use App\Services\CompanyTemplateResolver;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdvancePaymentController extends Controller
{
    /**
     * Authorize internal staff access (Vendors cannot access Advance Payment ledgers; Auditors are read-only).
     */
    private function authorizeModule(bool $requireWrite = false, bool $requireDelete = false): void
    {
        $user = Auth::user();
        if (!$user || $user->isVendor()) {
            abort(403, 'Unauthorized access to Advance Payment module.');
        }

        if ($requireWrite && $user->isAuditor()) {
            abort(403, 'Auditors have read-only access and cannot create or modify advance transactions.');
        }

        if ($requireDelete && !($user->isAdmin() || $user->isManager() || $user->isAccountant())) {
            abort(403, 'Only administrators, managers, or accountants can delete financial advance records.');
        }
    }

    /**
     * Load active & existing customers (reusing existing Department master records) with profile metadata.
     */
    private function getCustomerList()
    {
        return Department::orderBy('name')->get()->map(function (Department $dept) {
            return [
                'model' => $dept,
                'profile' => AdvanceTransaction::customerProfile($dept),
            ];
        });
    }

    /**
     * Compute live KPI summary metrics for the Advance Payment Dashboard.
     */
    private function computeDashboardStats(): array
    {
        $totalDebit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_DEBIT)->sum('amount');
        $totalCredit = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)->sum('amount');
        $totalOutstanding = round($totalDebit - $totalCredit, 2);

        $today = Carbon::today();
        $todaysRecovery = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->whereDate('transaction_date', $today)
            ->sum('amount');
        $todaysRecoveryCount = AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->whereDate('transaction_date', $today)
            ->count();

        $totalCustomers = AdvanceTransaction::distinct('department_id')->count('department_id');
        $totalDepartments = AdvanceTransaction::join('departments', 'advance_transactions.department_id', '=', 'departments.id')
            ->distinct()
            ->count('departments.id');

        return compact(
            'totalDebit',
            'totalCredit',
            'totalOutstanding',
            'todaysRecovery',
            'todaysRecoveryCount',
            'totalCustomers',
            'totalDepartments'
        );
    }

    /**
     * Load unified ledger summaries from advance_transactions (shared by Dashboard & Ledger page).
     */
    private function getCustomerLedgerSummaries(?string $search = null)
    {
        $rows = AdvanceTransaction::with('department')
            ->select(
                'department_id',
                DB::raw("SUM(CASE WHEN transaction_type = 'debit' THEN amount ELSE 0 END) as total_debit"),
                DB::raw("SUM(CASE WHEN transaction_type = 'credit' THEN amount ELSE 0 END) as total_credit"),
                DB::raw('COUNT(*) as tx_count'),
                DB::raw('MAX(transaction_date) as last_date')
            )
            ->groupBy('department_id')
            ->get()
            ->map(function ($row) {
                $debit = (float) $row->total_debit;
                $credit = (float) $row->total_credit;
                return [
                    'department' => $row->department,
                    'profile' => AdvanceTransaction::customerProfile($row->department),
                    'total_debit' => $debit,
                    'total_credit' => $credit,
                    'balance' => round($debit - $credit, 2),
                    'tx_count' => (int) $row->tx_count,
                    'last_date' => $row->last_date ? Carbon::parse($row->last_date) : null,
                ];
            })
            ->filter(fn (array $row) => $row['department'] !== null);

        if ($search !== null && trim($search) !== '') {
            $needle = mb_strtolower(trim($search));
            $rows = $rows->filter(function (array $row) use ($needle) {
                $p = $row['profile'];
                return str_contains(mb_strtolower((string) $p['name']), $needle)
                    || str_contains(mb_strtolower((string) $p['department']), $needle)
                    || str_contains(mb_strtolower((string) $p['code']), $needle)
                    || str_contains(mb_strtolower((string) $p['mobile']), $needle)
                    || str_contains(mb_strtolower((string) $p['contact_person']), $needle);
            });
        }

        return $rows->sortByDesc('balance')->values();
    }

    /**
     * Dynamically resolve associated Company & official Stamp/Signature asset for a Ledger Statement.
     */
    private function resolveLedgerCompany(?Department $department, ?int $requestedCompanyId = null): array
    {
        $company = null;

        if ($requestedCompanyId) {
            $company = Company::find($requestedCompanyId);
        }

        if (!$company && $department) {
            $txCompanyId = AdvanceTransaction::where('department_id', $department->id)
                ->whereNotNull('company_id')
                ->orderByDesc('transaction_date')
                ->orderByDesc('id')
                ->value('company_id');
            if ($txCompanyId) {
                $company = Company::find($txCompanyId);
            }
        }

        if (!$company && $department) {
            $billCompanyId = Bill::where('department_id', $department->id)
                ->whereNotNull('company_id')
                ->orderByDesc('id')
                ->value('company_id');
            if ($billCompanyId) {
                $company = Company::find($billCompanyId);
            }
        }

        if (!$company && $department) {
            $tenderCompanyId = Tender::where('department_id', $department->id)
                ->whereNotNull('company_id')
                ->orderByDesc('id')
                ->value('company_id');
            if ($tenderCompanyId) {
                $company = Company::find($tenderCompanyId);
            }
        }

        if (!$company) {
            $company = Company::where('is_default', true)->first() ?: Company::first();
        }

        $resolver = app(CompanyTemplateResolver::class);
        $stamp = $resolver->resolveStampForCompany($company);

        return [
            'company' => $company,
            'name' => $company?->company_name ?: config('app.name', 'Tender Management'),
            'address' => $company?->address ?: 'Karachi, Pakistan',
            'stamp' => $stamp,
        ];
    }

    /**
     * 1. Advance Payment Dashboard
     */
    public function dashboard()
    {
        $this->authorizeModule();

        $stats = $this->computeDashboardStats();

        // Customer-wise summary grouped dynamically from advance_transactions
        $customerBalances = $this->getCustomerLedgerSummaries();

        $recentTransactions = AdvanceTransaction::with(['department', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(8)
            ->get();

        return view('advance_payments.dashboard', compact('stats', 'customerBalances', 'recentTransactions'));
    }

    /**
     * 2. Advance Register (Form + Complete Filterable Transaction History)
     */
    public function register(Request $request)
    {
        $this->authorizeModule();

        $customers = $this->getCustomerList();
        $selectedCustomerId = $request->query('customer_id');

        $query = AdvanceTransaction::with(['department', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->filled('filter_customer_id')) {
            $query->where('department_id', $request->integer('filter_customer_id'));
        }

        if ($request->filled('filter_type') && in_array($request->query('filter_type'), ['debit', 'credit'], true)) {
            $query->where('transaction_type', $request->query('filter_type'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('transaction_date', '>=', Carbon::parse($request->query('date_from')));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('transaction_date', '<=', Carbon::parse($request->query('date_to')));
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($dq) use ($search) {
                        $dq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%")
                            ->orWhere('head_of_department', 'like', "%{$search}%")
                            ->orWhere('cost_center_description', 'like', "%{$search}%");
                    });
            });
        }

        // Filtered totals across ALL matching records (never page-only!)
        $filteredDebit = (float) (clone $query)->where('transaction_type', AdvanceTransaction::TYPE_DEBIT)->sum('amount');
        $filteredCredit = (float) (clone $query)->where('transaction_type', AdvanceTransaction::TYPE_CREDIT)->sum('amount');

        $transactions = $query->paginate(20)->withQueryString();
        $idempotencyToken = (string) Str::uuid();
        $canWrite = !Auth::user()->isAuditor();
        $canDelete = Auth::user()->isAdmin() || Auth::user()->isManager() || Auth::user()->isAccountant();

        return view('advance_payments.register', compact(
            'customers',
            'selectedCustomerId',
            'transactions',
            'filteredDebit',
            'filteredCredit',
            'idempotencyToken',
            'canWrite',
            'canDelete'
        ));
    }

    /**
     * Store a new Advance Register Transaction (Debit or Credit) with idempotency protection.
     */
    public function store(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:1000',
            'idempotency_token' => 'nullable|string|max:64',
        ], [
            'department_id.required' => 'Please select a Customer Name.',
            'amount.gt' => 'Transaction amount must be greater than zero.',
        ]);

        $token = $validated['idempotency_token'] ?? null;
        if ($token && AdvanceTransaction::withTrashed()->where('idempotency_token', $token)->exists()) {
            return redirect()->route('advance-payments.register', ['customer_id' => $validated['department_id']])
                ->with('success', 'Transaction already recorded (duplicate submission prevented).');
        }

        $department = Department::findOrFail($validated['department_id']);

        $transaction = DB::transaction(function () use ($validated, $token, $department) {
            $tx = AdvanceTransaction::create([
                'department_id' => $department->id,
                'transaction_type' => $validated['transaction_type'],
                'entry_source' => AdvanceTransaction::SOURCE_REGISTER,
                'amount' => round((float) $validated['amount'], 2),
                'transaction_date' => $validated['transaction_date'],
                'description' => trim($validated['description']),
                'idempotency_token' => $token,
                'created_by' => Auth::id(),
            ]);

            $typeText = $tx->isDebit() ? 'Advance Given (Debit)' : 'Advance Returned (Credit)';
            ActivityLog::record(
                action: 'created',
                module: 'Advance Payment',
                description: "Recorded {$typeText} of PKR " . number_format((float) $tx->amount, 2) . " for {$department->name}.",
                subject: $tx,
                properties: [
                    'department_id' => $department->id,
                    'customer_name' => $department->name,
                    'transaction_type' => $tx->transaction_type,
                    'amount' => (float) $tx->amount,
                    'transaction_date' => $tx->transaction_date->format('Y-m-d'),
                ]
            );

            return $tx;
        });

        $ledger = AdvanceTransaction::buildCustomerLedger($department->id);

        return redirect()
            ->route('advance-payments.register')
            ->with('success', $transaction->typeLabel() . ' of PKR ' . number_format((float) $transaction->amount, 2) . " saved for {$department->name}. Updated Outstanding Balance: PKR " . number_format($ledger['net_outstanding'], 2) . '.');
    }

    /**
     * Update an existing Advance Transaction & recalculate dependent balances automatically.
     */
    public function update(Request $request, AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_type' => 'required|in:debit,credit',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'transaction_date' => 'required|date',
            'description' => 'required|string|max:1000',
        ], [
            'amount.gt' => 'Transaction amount must be greater than zero.',
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            $oldValues = [
                'department_id' => $transaction->department_id,
                'transaction_type' => $transaction->transaction_type,
                'amount' => (float) $transaction->amount,
                'transaction_date' => $transaction->transaction_date->format('Y-m-d'),
                'description' => $transaction->description,
            ];

            $transaction->update([
                'department_id' => $validated['department_id'],
                'transaction_type' => $validated['transaction_type'],
                'amount' => round((float) $validated['amount'], 2),
                'transaction_date' => $validated['transaction_date'],
                'description' => trim($validated['description']),
                'updated_by' => Auth::id(),
            ]);

            $dept = Department::find($validated['department_id']);
            ActivityLog::record(
                action: 'updated',
                module: 'Advance Payment',
                description: "Updated advance transaction #{$transaction->id} for " . ($dept?->name ?? 'Customer') . ' to PKR ' . number_format((float) $transaction->amount, 2) . '.',
                subject: $transaction,
                properties: ['old' => $oldValues, 'new' => $validated]
            );
        });

        return back()->with('success', 'Transaction updated and all customer ledger & dashboard balances recalculated.');
    }

    /**
     * Audit-safe Soft Delete of an Advance Transaction with confirmation.
     */
    public function destroy(AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true, requireDelete: true);

        $deptName = $transaction->department?->name ?? 'Customer';
        $amount = (float) $transaction->amount;
        $typeLabel = $transaction->typeLabel();

        DB::transaction(function () use ($transaction, $deptName, $amount, $typeLabel) {
            ActivityLog::record(
                action: 'deleted',
                module: 'Advance Payment',
                description: "Archived/deleted {$typeLabel} entry #{$transaction->id} of PKR " . number_format($amount, 2) . " for {$deptName}.",
                subject: $transaction,
                properties: [
                    'department_id' => $transaction->department_id,
                    'transaction_type' => $transaction->transaction_type,
                    'amount' => $amount,
                    'transaction_date' => $transaction->transaction_date?->format('Y-m-d'),
                    'description' => $transaction->description,
                ]
            );

            $transaction->updated_by = Auth::id();
            $transaction->save();
            $transaction->delete();
        });

        return back()->with('success', "Transaction removed from active ledger ({$deptName} — PKR " . number_format($amount, 2) . '). Balances recalculated automatically.');
    }

    /**
     * 3. Customer Advance Ledger (Listing + Statement Preview + Add Ledger)
     */
    public function ledger(Request $request)
    {
        $this->authorizeModule();

        $search = trim((string) $request->query('search', ''));
        $customers = $this->getCustomerList();
        $ledgerAccounts = $this->getCustomerLedgerSummaries($search);
        $companies = Company::selectable()->get(['id', 'company_name', 'address', 'is_default']);
        $canWrite = !Auth::user()->isAuditor();

        $selectedCustomer = null;
        $customerProfile = null;
        $ledger = null;

        if ($request->filled('customer_id')) {
            $selectedCustomer = Department::find($request->integer('customer_id'));
            if ($selectedCustomer) {
                $customerProfile = AdvanceTransaction::customerProfile($selectedCustomer);
                $ledger = AdvanceTransaction::buildCustomerLedger($selectedCustomer->id);
            }
        }

        $requestedCompanyId = $request->filled('company_id') ? $request->integer('company_id') : null;
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer, $requestedCompanyId);
        $businessCompany = $companyCtx['company'];
        $businessName = $companyCtx['name'];
        $businessAddress = $companyCtx['address'];
        $companyStamp = $companyCtx['stamp'];

        return view('advance_payments.ledger', compact(
            'customers',
            'ledgerAccounts',
            'companies',
            'canWrite',
            'search',
            'selectedCustomer',
            'customerProfile',
            'ledger',
            'businessCompany',
            'businessName',
            'businessAddress',
            'companyStamp'
        ));
    }

    /**
     * Create a new Ledger account (reusing existing Department + AdvanceTransaction + Company relationships).
     */
    public function storeLedger(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $mode = $request->input('ledger_mode', 'existing');

        if ($mode === 'new') {
            $validated = $request->validate([
                'customer_name' => 'required|string|max:255',
                'cost_center_code' => 'nullable|string|max:20|unique:departments,code',
                'department_title' => 'nullable|string|max:255',
                'contact_person' => 'nullable|string|max:255',
                'mobile' => 'nullable|string|max:50',
                'city' => 'nullable|string|max:100',
                'company_id' => 'nullable|exists:companies,id',
                'transaction_type' => 'required|in:debit,credit',
                'amount' => 'nullable|numeric|min:0|max:999999999999',
                'transaction_date' => 'required|date',
                'description' => 'nullable|string|max:1000',
            ], [
                'customer_name.required' => 'Customer / Ledger Name is required.',
                'cost_center_code.unique' => 'This Cost Center Code already exists in master departments.',
            ]);
        } else {
            $validated = $request->validate([
                'department_id' => 'required|exists:departments,id',
                'company_id' => 'nullable|exists:companies,id',
                'transaction_type' => 'required|in:debit,credit',
                'amount' => 'nullable|numeric|min:0|max:999999999999',
                'transaction_date' => 'required|date',
                'description' => 'nullable|string|max:1000',
            ], [
                'department_id.required' => 'Please select an existing Customer / Department.',
            ]);
        }

        $result = DB::transaction(function () use ($mode, $validated) {
            if ($mode === 'new') {
                $cleanName = trim((string) $validated['customer_name']);
                $existing = Department::whereRaw('LOWER(name) = ?', [mb_strtolower($cleanName)])->first();

                if ($existing) {
                    $department = $existing;
                    $dirty = false;
                    if (empty($department->cost_center_description) && !empty($validated['department_title'])) {
                        $department->cost_center_description = trim((string) $validated['department_title']);
                        $dirty = true;
                    }
                    if (empty($department->contact_no) && !empty($validated['mobile'])) {
                        $department->contact_no = trim((string) $validated['mobile']);
                        $dirty = true;
                    }
                    if (empty($department->head_of_department) && !empty($validated['contact_person'])) {
                        $department->head_of_department = trim((string) $validated['contact_person']);
                        $dirty = true;
                    }
                    if (empty($department->city) && !empty($validated['city'])) {
                        $department->city = trim((string) $validated['city']);
                        $dirty = true;
                    }
                    if ($dirty) {
                        $department->save();
                    }
                } else {
                    $rawCode = strtoupper(trim((string) ($validated['cost_center_code'] ?? '')));
                    if ($rawCode === '') {
                        $prefix = strtoupper(Str::substr(preg_replace('/[^A-Za-z0-9]/', '', $cleanName), 0, 5)) ?: 'LED';
                        $rawCode = $prefix . '-' . strtoupper(Str::random(4));
                        while (Department::where('code', $rawCode)->exists()) {
                            $rawCode = $prefix . '-' . strtoupper(Str::random(4));
                        }
                    }

                    $department = Department::create([
                        'name' => $cleanName,
                        'code' => $rawCode,
                        'cost_center_description' => trim((string) ($validated['department_title'] ?? '')) ?: $cleanName,
                        'head_of_department' => trim((string) ($validated['contact_person'] ?? '')) ?: null,
                        'contact_no' => trim((string) ($validated['mobile'] ?? '')) ?: null,
                        'city' => trim((string) ($validated['city'] ?? '')) ?: null,
                        'budget_allocated' => 0,
                        'status' => 'active',
                    ]);
                }
            } else {
                $department = Department::findOrFail($validated['department_id']);
            }

            $amount = round((float) ($validated['amount'] ?? 0), 2);
            $description = trim((string) ($validated['description'] ?? ''));
            if ($description === '') {
                $description = $amount > 0 ? 'Opening Advance Balance' : 'Opening Ledger Account';
            }

            $tx = AdvanceTransaction::create([
                'department_id' => $department->id,
                'company_id' => !empty($validated['company_id']) ? (int) $validated['company_id'] : null,
                'transaction_type' => $validated['transaction_type'],
                'entry_source' => AdvanceTransaction::SOURCE_LEDGER,
                'amount' => $amount,
                'transaction_date' => $validated['transaction_date'],
                'description' => $description,
                'created_by' => Auth::id(),
            ]);

            ActivityLog::record(
                action: 'created',
                module: 'Advance Payment',
                description: "Created Advance Ledger account for {$department->name} (Opening " . ($amount > 0 ? 'PKR ' . number_format($amount, 2) : 'PKR 0.00') . ').',
                subject: $tx,
                properties: [
                    'department_id' => $department->id,
                    'company_id' => $tx->company_id,
                    'amount' => $amount,
                    'transaction_type' => $tx->transaction_type,
                ]
            );

            return $department;
        });

        return redirect()
            ->route('advance-payments.ledger', [
                'customer_id' => $result->id,
                'company_id' => $request->input('company_id') ?: null,
            ])
            ->with('success', "Ledger for [{$result->name}] saved and synchronized with Advance Payment Dashboard.");
    }

    /**
     * Dedicated Print-Ready A4 Ledger Statement View (No Navigation/UI Clutter).
     */
    public function printLedger(Request $request)
    {
        $this->authorizeModule();

        $customerId = $request->integer('customer_id');
        $selectedCustomer = Department::findOrFail($customerId);
        $customerProfile = AdvanceTransaction::customerProfile($selectedCustomer);
        $ledger = AdvanceTransaction::buildCustomerLedger($selectedCustomer->id);

        $requestedCompanyId = $request->filled('company_id') ? $request->integer('company_id') : null;
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer, $requestedCompanyId);
        $businessCompany = $companyCtx['company'];
        $businessName = $companyCtx['name'];
        $businessAddress = $companyCtx['address'];
        $companyStamp = $companyCtx['stamp'];

        return view('advance_payments.ledger_print', compact(
            'selectedCustomer',
            'customerProfile',
            'ledger',
            'businessCompany',
            'businessName',
            'businessAddress',
            'companyStamp'
        ));
    }

    /**
     * Export Customer Advance Ledger Statement to Genuine XLSX Excel.
     */
    public function exportLedger(Request $request)
    {
        $this->authorizeModule();

        $customerId = $request->integer('customer_id');
        $selectedCustomer = Department::findOrFail($customerId);
        $customerProfile = AdvanceTransaction::customerProfile($selectedCustomer);
        $ledger = AdvanceTransaction::buildCustomerLedger($selectedCustomer->id);

        $requestedCompanyId = $request->filled('company_id') ? $request->integer('company_id') : null;
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer, $requestedCompanyId);
        $businessName = $companyCtx['name'];

        $filePath = AdvanceLedgerXlsxExporter::generate($businessName, $customerProfile, $ledger);
        $safeSlug = Str::slug($selectedCustomer->name) ?: ('customer-' . $selectedCustomer->id);
        $downloadName = "advance-ledger-{$safeSlug}-" . Carbon::now()->format('Y-m-d') . '.xlsx';

        return response()->download($filePath, $downloadName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * 4. Receive Payment Page
     */
    public function receivePayment(Request $request)
    {
        $this->authorizeModule();

        // Compute current outstanding balance per customer so the form dynamically displays it on selection
        $balancesByDept = AdvanceTransaction::select(
            'department_id',
            DB::raw("SUM(CASE WHEN transaction_type = 'debit' THEN amount ELSE 0 END) - SUM(CASE WHEN transaction_type = 'credit' THEN amount ELSE 0 END) as net_balance")
        )->groupBy('department_id')->pluck('net_balance', 'department_id');

        $customers = Department::orderBy('name')->get()->map(function (Department $dept) use ($balancesByDept) {
            $profile = AdvanceTransaction::customerProfile($dept);
            $profile['outstanding'] = round((float) ($balancesByDept[$dept->id] ?? 0), 2);
            return [
                'model' => $dept,
                'profile' => $profile,
            ];
        });

        $selectedCustomerId = $request->query('customer_id');
        $idempotencyToken = (string) Str::uuid();
        $canWrite = !Auth::user()->isAuditor();

        $recentRecoveries = AdvanceTransaction::with(['department', 'creator'])
            ->where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->take(10)
            ->get();

        $todaysRecovery = (float) AdvanceTransaction::where('transaction_type', AdvanceTransaction::TYPE_CREDIT)
            ->whereDate('transaction_date', Carbon::today())
            ->sum('amount');

        return view('advance_payments.receive_payment', compact(
            'customers',
            'selectedCustomerId',
            'idempotencyToken',
            'canWrite',
            'recentRecoveries',
            'todaysRecovery'
        ));
    }

    /**
     * Store a Receive Payment entry as a Credit transaction in the unified Advance Ledger.
     */
    public function storePayment(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'transaction_date' => 'nullable|date',
            'description' => 'nullable|string|max:1000',
            'idempotency_token' => 'nullable|string|max:64',
        ], [
            'department_id.required' => 'Please select a customer.',
            'amount.gt' => 'Amount received must be greater than zero.',
        ]);

        $token = $validated['idempotency_token'] ?? null;
        if ($token && AdvanceTransaction::withTrashed()->where('idempotency_token', $token)->exists()) {
            return redirect()->route('advance-payments.receive-payment', ['customer_id' => $validated['department_id']])
                ->with('success', 'Payment already recorded (duplicate submission prevented).');
        }

        $department = Department::findOrFail($validated['department_id']);
        $paymentDate = $validated['transaction_date'] ?: Carbon::today()->toDateString();
        $remarks = trim((string) ($validated['description'] ?? ''));
        if ($remarks === '') {
            $remarks = 'Payment received from ' . $department->name;
        }

        $transaction = DB::transaction(function () use ($department, $validated, $paymentDate, $remarks, $token) {
            $tx = AdvanceTransaction::create([
                'department_id' => $department->id,
                'transaction_type' => AdvanceTransaction::TYPE_CREDIT,
                'entry_source' => AdvanceTransaction::SOURCE_RECEIVE_PAYMENT,
                'amount' => round((float) $validated['amount'], 2),
                'transaction_date' => $paymentDate,
                'description' => $remarks,
                'idempotency_token' => $token,
                'created_by' => Auth::id(),
            ]);

            ActivityLog::record(
                action: 'created',
                module: 'Advance Payment',
                description: 'Received advance recovery payment of PKR ' . number_format((float) $tx->amount, 2) . " from {$department->name}.",
                subject: $tx,
                properties: [
                    'department_id' => $department->id,
                    'customer_name' => $department->name,
                    'transaction_type' => AdvanceTransaction::TYPE_CREDIT,
                    'entry_source' => AdvanceTransaction::SOURCE_RECEIVE_PAYMENT,
                    'amount' => (float) $tx->amount,
                    'transaction_date' => $paymentDate,
                ]
            );

            return $tx;
        });

        $ledger = AdvanceTransaction::buildCustomerLedger($department->id);

        return redirect()
            ->route('advance-payments.receive-payment', ['customer_id' => $department->id])
            ->with('success', 'Payment of PKR ' . number_format((float) $transaction->amount, 2) . " received from {$department->name}. New Outstanding Balance: PKR " . number_format($ledger['net_outstanding'], 2) . '.');
    }

    /**
     * 5. Dedicated Advance Payment Transaction History Page
     */
    public function history(Request $request)
    {
        $this->authorizeModule();

        $customers = $this->getCustomerList();

        $query = AdvanceTransaction::with(['department', 'company', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($request->filled('filter_customer_id')) {
            $query->where('department_id', $request->integer('filter_customer_id'));
        }

        if ($request->filled('filter_type') && in_array($request->query('filter_type'), ['debit', 'credit'], true)) {
            $query->where('transaction_type', $request->query('filter_type'));
        }

        if ($request->filled('date_from')) {
            try {
                $query->whereDate('transaction_date', '>=', Carbon::parse($request->query('date_from')));
            } catch (\Throwable) {
            }
        }

        if ($request->filled('date_to')) {
            try {
                $query->whereDate('transaction_date', '<=', Carbon::parse($request->query('date_to')));
            } catch (\Throwable) {
            }
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->query('search'));
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhereHas('department', function ($dq) use ($search) {
                        $dq->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%")
                            ->orWhere('head_of_department', 'like', "%{$search}%")
                            ->orWhere('cost_center_description', 'like', "%{$search}%");
                    });
            });
        }

        $totalDebit = (float) (clone $query)->where('transaction_type', AdvanceTransaction::TYPE_DEBIT)->sum('amount');
        $totalCredit = (float) (clone $query)->where('transaction_type', AdvanceTransaction::TYPE_CREDIT)->sum('amount');
        $netBalance = round($totalDebit - $totalCredit, 2);

        $transactions = $query->paginate(25)->withQueryString();

        return view('advance_payments.history', compact(
            'customers',
            'transactions',
            'totalDebit',
            'totalCredit',
            'netBalance'
        ));
    }
}
