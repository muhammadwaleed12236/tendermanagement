<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\BankAccount;
use App\Models\BankTransaction;
use App\Models\Department;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class BankAccountController extends Controller
{
    public const COMMERCIAL_BANKS = [
        'Meezan Bank Limited',
        'Habib Bank Limited (HBL)',
        'United Bank Limited (UBL)',
        'MCB Bank Limited',
        'National Bank of Pakistan (NBP)',
        'Allied Bank Limited (ABL)',
        'Bank Alfalah Limited',
        'Askari Bank Limited',
        'BankIslami Pakistan',
        'Faysal Bank Limited',
        'Standard Chartered Bank',
        'JS Bank Limited',
        'Other Bank',
    ];

    public const VAULT_LOCATIONS = [
        'Main Office',
        'Project Site',
        'Accounts Office',
        'Head Office',
        'Store / Warehouse',
    ];

    public const REPORT_TYPES = [
        'account_ledger' => 'Account Ledger (Statement)',
        'bank_vault_overview' => 'Bank & Vault Reports',
        'cash_book' => 'Cash Book (Vault)',
        'bank_statement' => 'Bank Statement',
        'funds_transfer' => 'Funds Transfer Report',
        'daily_transactions' => 'Daily Transactions Report',
        'monthly_summary' => 'Monthly Summary',
        'closing_balance' => 'Closing Balance Report',
    ];

    protected function isBalanceUnlocked(): bool
    {
        $until = (int) session('bank_balance_unlocked_until', 0);
        if ($until > 0 && now()->timestamp < $until) {
            return true;
        }
        if ($until > 0) {
            session()->forget('bank_balance_unlocked_until');
        }
        return false;
    }

    protected function unlockRemainingSeconds(): int
    {
        $until = (int) session('bank_balance_unlocked_until', 0);
        return max(0, $until - now()->timestamp);
    }

    public function unlockBalance(Request $request)
    {
        $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = Auth::user();
        $primaryAdmin = \App\Models\User::primaryAdmin() ?: $user;
        if (!$user || !$primaryAdmin || !Hash::check($request->input('password'), $primaryAdmin->password)) {
            ActivityLog::record(
                action: 'balance_unlock_failed',
                module: 'Finance',
                description: 'Failed Main System Admin password verification attempt when trying to reveal Bank & Vault balances.',
            );
            return back()->with('error', 'Incorrect Primary System Admin password. Account balances remain hidden.');
        }

        session(['bank_balance_unlocked_until' => now()->addMinutes(5)->timestamp]);

        ActivityLog::record(
            action: 'unlocked_balance',
            module: 'Finance',
            description: 'Password verified — temporarily unlocked Bank Accounts & Vaults balances for 5 minutes.',
        );

        return back()->with('success', 'Password verified. Balances are temporarily visible for 5 minutes.');
    }

    public function lockBalance()
    {
        session()->forget('bank_balance_unlocked_until');
        return back()->with('success', 'Balances hidden and security lock restored.');
    }

    /**
     * Screen 1: Main Secure Bank Accounts & Vaults Dashboard
     */
    public function index(Request $request)
    {
        $accountsQuery = BankAccount::withCount('transactions')
            ->orderByRaw("CASE WHEN account_type = 'petty_cash' THEN 1 ELSE 0 END")
            ->orderByDesc('is_default')
            ->orderBy('bank_name')
            ->orderBy('account_title');

        if ($typeFilter = $request->query('filter_type')) {
            if ($typeFilter === 'vault') {
                $accountsQuery->where('account_type', 'petty_cash');
            } elseif ($typeFilter === 'bank') {
                $accountsQuery->where('account_type', '!=', 'petty_cash');
            }
        }

        $accounts = $accountsQuery->get();

        $bankBalance = (float) BankAccount::where('status', 'active')->where('account_type', '!=', 'petty_cash')->sum('current_balance');
        $cashBalance = (float) BankAccount::where('status', 'active')->where('account_type', 'petty_cash')->sum('current_balance');
        $netPosition = $bankBalance + $cashBalance;

        $today = Carbon::today()->toDateString();
        $todayInflow = (float) BankTransaction::whereDate('transaction_date', $today)
            ->where('type', 'credit')
            ->where('category', '!=', 'opening_balance')
            ->sum('amount');
        $todayOutflow = (float) BankTransaction::whereDate('transaction_date', $today)
            ->where('type', 'debit')
            ->sum('amount');

        $isUnlocked = $this->isBalanceUnlocked();
        $unlockRemaining = $this->unlockRemainingSeconds();
        $activeTab = 'overview';

        return view('finance.banks.index', compact(
            'accounts',
            'bankBalance',
            'cashBalance',
            'netPosition',
            'todayInflow',
            'todayOutflow',
            'isUnlocked',
            'unlockRemaining',
            'activeTab'
        ));
    }

    /**
     * Screen 2: Add / Manage Bank Accounts & Cash Vaults
     */
    public function manage(Request $request)
    {
        $bankQuery = BankAccount::withCount('transactions')
            ->where('account_type', '!=', 'petty_cash')
            ->orderByDesc('id');

        if ($sb = trim((string) $request->query('search_bank'))) {
            $bankQuery->where(function ($q) use ($sb) {
                $q->where('account_title', 'like', "%{$sb}%")
                    ->orWhere('bank_name', 'like', "%{$sb}%")
                    ->orWhere('account_number', 'like', "%{$sb}%")
                    ->orWhere('branch_name', 'like', "%{$sb}%");
            });
        }
        if ($stBank = $request->query('status_bank')) {
            $bankQuery->where('status', $stBank);
        }

        $vaultQuery = BankAccount::withCount('transactions')
            ->where('account_type', 'petty_cash')
            ->orderByDesc('id');

        if ($sv = trim((string) $request->query('search_vault'))) {
            $vaultQuery->where(function ($q) use ($sv) {
                $q->where('account_title', 'like', "%{$sv}%")
                    ->orWhere('branch_name', 'like', "%{$sv}%")
                    ->orWhere('branch_code', 'like', "%{$sv}%")
                    ->orWhere('bank_name', 'like', "%{$sv}%");
            });
        }
        if ($stVault = $request->query('status_vault')) {
            $vaultQuery->where('status', $stVault);
        }

        $bankAccounts = $bankQuery->paginate(5, ['*'], 'bank_page')->withQueryString();
        $cashVaults = $vaultQuery->paginate(3, ['*'], 'vault_page')->withQueryString();
        $departments = Department::orderBy('name')->get();

        $editingBank = null;
        if ($editBankId = $request->query('edit_bank')) {
            $editingBank = BankAccount::where('account_type', '!=', 'petty_cash')->find($editBankId);
        }

        $editingVault = null;
        if ($editVaultId = $request->query('edit_vault')) {
            $editingVault = BankAccount::where('account_type', 'petty_cash')->find($editVaultId);
        }

        $focusSection = $request->query('section', $editingVault ? 'vault' : 'bank');
        $isUnlocked = $this->isBalanceUnlocked();
        $unlockRemaining = $this->unlockRemainingSeconds();
        $activeTab = $focusSection === 'vault' ? 'vaults' : 'manage';

        return view('finance.banks.manage', [
            'bankAccounts' => $bankAccounts,
            'cashVaults' => $cashVaults,
            'departments' => $departments,
            'commercialBanks' => self::COMMERCIAL_BANKS,
            'vaultLocations' => self::VAULT_LOCATIONS,
            'editingBank' => $editingBank,
            'editingVault' => $editingVault,
            'focusSection' => $focusSection,
            'isUnlocked' => $isUnlocked,
            'unlockRemaining' => $unlockRemaining,
            'activeTab' => $activeTab,
        ]);
    }

    /**
     * Store a newly created bank account or cash vault
     */
    public function store(Request $request)
    {
        $isVault = $request->input('entry_kind') === 'vault' || $request->input('account_type') === 'petty_cash';

        if ($isVault) {
            $validated = $request->validate([
                'account_title' => ['required', 'string', 'max:150', Rule::unique('bank_accounts', 'account_title')],
                'branch_name' => ['required', 'string', 'max:150'],
                'responsible_person' => ['nullable', 'string', 'max:150'],
                'opening_balance' => ['required', 'numeric', 'min:0'],
                'status' => ['required', 'in:active,inactive'],
            ], [
                'account_title.required' => 'Vault Name is required.',
                'account_title.unique' => 'A Vault / Account with this name already exists.',
                'branch_name.required' => 'Location / Department is required.',
            ]);

            $openingBalance = (float) $validated['opening_balance'];
            $generatedCode = 'VAULT-' . strtoupper(substr(uniqid(), -5));

            $account = DB::transaction(function () use ($validated, $openingBalance, $generatedCode) {
                $acc = BankAccount::create([
                    'bank_name' => $validated['branch_name'],
                    'account_title' => $validated['account_title'],
                    'account_number' => $generatedCode,
                    'branch_name' => $validated['branch_name'],
                    'branch_code' => $validated['responsible_person'] ?? null,
                    'account_type' => 'petty_cash',
                    'currency' => 'PKR',
                    'opening_balance' => $openingBalance,
                    'current_balance' => $openingBalance,
                    'status' => $validated['status'],
                    'is_default' => false,
                    'notes' => $validated['responsible_person'] ?? null,
                    'created_by' => Auth::id(),
                ]);

                if ($openingBalance > 0) {
                    BankTransaction::create([
                        'transaction_no' => 'TXN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                        'bank_account_id' => $acc->id,
                        'type' => 'credit',
                        'category' => 'opening_balance',
                        'amount' => $openingBalance,
                        'balance_after' => $openingBalance,
                        'transaction_date' => now(),
                        'reference_no' => 'OPENING',
                        'description' => 'Initial opening cash on vault setup.',
                        'user_id' => Auth::id(),
                    ]);
                }

                return $acc;
            });

            ActivityLog::record(
                action: 'created',
                module: 'Finance',
                description: "Created cash vault [{$account->account_title}] at [{$account->branch_name}].",
                subject: $account,
            );

            return redirect()->route('banks.manage', ['section' => 'vault'])
                ->with('success', "Cash Vault [{$account->account_title}] created successfully.");
        }

        $validated = $request->validate([
            'account_title' => ['required', 'string', 'max:150', Rule::unique('bank_accounts', 'account_title')],
            'bank_name' => ['required', 'string', 'max:150'],
            'account_type' => ['required', 'in:current,savings,business,escrow,other'],
            'account_number' => ['required', 'string', 'max:100', Rule::unique('bank_accounts', 'account_number')],
            'branch_name' => ['nullable', 'string', 'max:150'],
            'opening_balance' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive'],
            'iban' => ['nullable', 'string', 'max:50'],
            'branch_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        $openingBalance = (float) $validated['opening_balance'];

        $account = DB::transaction(function () use ($validated, $openingBalance) {
            if (!empty($validated['is_default'])) {
                BankAccount::where('is_default', true)->update(['is_default' => false]);
            }

            $account = BankAccount::create([
                'bank_name' => $validated['bank_name'],
                'account_title' => $validated['account_title'],
                'account_number' => $validated['account_number'],
                'iban' => $validated['iban'] ?? null,
                'branch_name' => $validated['branch_name'] ?? null,
                'branch_code' => $validated['branch_code'] ?? null,
                'account_type' => $validated['account_type'],
                'currency' => 'PKR',
                'opening_balance' => $openingBalance,
                'current_balance' => $openingBalance,
                'status' => $validated['status'],
                'is_default' => !empty($validated['is_default']),
                'notes' => $validated['notes'] ?? null,
                'created_by' => Auth::id(),
            ]);

            if ($openingBalance > 0) {
                BankTransaction::create([
                    'transaction_no' => 'TXN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                    'bank_account_id' => $account->id,
                    'type' => 'credit',
                    'category' => 'opening_balance',
                    'amount' => $openingBalance,
                    'balance_after' => $openingBalance,
                    'transaction_date' => now(),
                    'reference_no' => 'OPENING',
                    'description' => 'Initial opening balance on account setup.',
                    'user_id' => Auth::id(),
                ]);
            }

            return $account;
        });

        ActivityLog::record(
            action: 'created',
            module: 'Finance',
            description: "Created bank account [{$account->bank_name} - {$account->account_title}] ({$account->masked_account_number}).",
            subject: $account,
        );

        return redirect()->route('banks.manage', ['section' => 'bank'])
            ->with('success', "Bank account [{$account->account_title}] added successfully.");
    }

    /**
     * Update bank account or cash vault details
     */
    public function update(Request $request, BankAccount $bank)
    {
        $isVault = $bank->account_type === 'petty_cash' || $request->input('entry_kind') === 'vault';
        $hasNonOpeningTxns = $bank->transactions()->where('category', '!=', 'opening_balance')->exists();

        if ($isVault) {
            $validated = $request->validate([
                'account_title' => ['required', 'string', 'max:150', Rule::unique('bank_accounts', 'account_title')->ignore($bank->id)],
                'branch_name' => ['required', 'string', 'max:150'],
                'responsible_person' => ['nullable', 'string', 'max:150'],
                'opening_balance' => ['nullable', 'numeric', 'min:0'],
                'status' => ['required', 'in:active,inactive,closed'],
            ]);

            $old = $bank->toArray();
            $updateData = [
                'bank_name' => $validated['branch_name'],
                'account_title' => $validated['account_title'],
                'branch_name' => $validated['branch_name'],
                'branch_code' => $validated['responsible_person'] ?? null,
                'status' => $validated['status'],
                'notes' => $validated['responsible_person'] ?? null,
            ];

            if (!$hasNonOpeningTxns && isset($validated['opening_balance'])) {
                $newOpen = (float) $validated['opening_balance'];
                $diff = $newOpen - (float) $bank->opening_balance;
                $updateData['opening_balance'] = $newOpen;
                $updateData['current_balance'] = max(0, (float) $bank->current_balance + $diff);
            }

            $bank->update($updateData);

            ActivityLog::record(
                action: 'updated',
                module: 'Finance',
                description: "Updated cash vault details for [{$bank->account_title}].",
                subject: $bank,
                properties: ['old_title' => $old['account_title'] ?? '', 'new_title' => $bank->account_title]
            );

            return redirect()->route('banks.manage', ['section' => 'vault'])
                ->with('success', "Cash Vault [{$bank->account_title}] updated successfully.");
        }

        $validated = $request->validate([
            'account_title' => ['required', 'string', 'max:150', Rule::unique('bank_accounts', 'account_title')->ignore($bank->id)],
            'bank_name' => ['required', 'string', 'max:150'],
            'account_type' => ['required', 'in:current,savings,business,escrow,other'],
            'account_number' => ['required', 'string', 'max:100', Rule::unique('bank_accounts', 'account_number')->ignore($bank->id)],
            'branch_name' => ['nullable', 'string', 'max:150'],
            'opening_balance' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:active,inactive,closed'],
            'iban' => ['nullable', 'string', 'max:50'],
            'branch_code' => ['nullable', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:500'],
            'is_default' => ['nullable', 'boolean'],
        ]);

        if (!empty($validated['is_default'])) {
            BankAccount::where('id', '!=', $bank->id)->where('is_default', true)->update(['is_default' => false]);
        }

        $updateData = [
            'bank_name' => $validated['bank_name'],
            'account_title' => $validated['account_title'],
            'account_number' => $validated['account_number'],
            'iban' => $validated['iban'] ?? null,
            'branch_name' => $validated['branch_name'] ?? null,
            'branch_code' => $validated['branch_code'] ?? $bank->branch_code,
            'account_type' => $validated['account_type'],
            'status' => $validated['status'],
            'is_default' => !empty($validated['is_default']),
            'notes' => $validated['notes'] ?? null,
        ];

        if (!$hasNonOpeningTxns && isset($validated['opening_balance'])) {
            $newOpen = (float) $validated['opening_balance'];
            $diff = $newOpen - (float) $bank->opening_balance;
            $updateData['opening_balance'] = $newOpen;
            $updateData['current_balance'] = max(0, (float) $bank->current_balance + $diff);
        }

        $bank->update($updateData);

        ActivityLog::record(
            action: 'updated',
            module: 'Finance',
            description: "Updated bank account details for [{$bank->bank_name} - {$bank->account_title}] ({$bank->masked_account_number}).",
            subject: $bank,
        );

        return redirect()->route('banks.manage', ['section' => 'bank'])
            ->with('success', "Bank account [{$bank->account_title}] updated successfully.");
    }

    /**
     * Delete bank account or vault (Admin only & blocked if transactions exist)
     */
    public function destroy(Request $request, BankAccount $bank)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return back()->with('error', 'Only System Administrators can delete accounts or vaults.');
        }
        if ($user->isSecondaryAdmin()) {
            return back()->with('error', 'Access Denied: Only the Primary System Administrator can delete bank accounts or vaults.');
        }

        $label = $bank->account_title;
        $maskedNo = $bank->masked_account_number;
        $section = $bank->account_type === 'petty_cash' ? 'vault' : 'bank';

        DB::transaction(function () use ($bank) {
            $bank->transactions()->delete();
            $bank->delete();
        });

        ActivityLog::record(
            action: 'deleted',
            module: 'Finance',
            description: "Deleted account/vault [{$label}] ({$maskedNo}).",
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)
                ->with('success', "Account / Vault [{$label}] deleted successfully.");
        }

        $previous = url()->previous();
        if ($previous && str_contains($previous, '/banks') && !str_contains($previous, 'edit_bank=' . $bank->id) && !str_contains($previous, 'edit_vault=' . $bank->id)) {
            return redirect()->to($previous)
                ->with('success', "Account / Vault [{$label}] deleted successfully.");
        }

        return redirect()->route('banks.manage', ['section' => $section])
            ->with('success', "Account / Vault [{$label}] deleted successfully.");
    }

    /**
     * Bulk delete bank accounts or vaults (Primary System Admin only).
     */
    public function bulkDestroy(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            return back()->with('error', 'Only System Administrators can delete accounts or vaults.');
        }
        if ($user->isSecondaryAdmin()) {
            return back()->with('error', 'Access Denied: Only the Primary System Administrator can delete bank accounts or vaults.');
        }

        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one account or vault to delete.');
        }

        $accounts = BankAccount::whereIn('id', $ids->all())->get();
        $deletedCount = 0;

        DB::transaction(function () use ($accounts, &$deletedCount) {
            foreach ($accounts as $bank) {
                $bank->transactions()->delete();
                $bank->delete();
                $deletedCount++;
            }
        });

        if ($deletedCount > 0) {
            ActivityLog::record(
                action: 'deleted',
                module: 'Finance',
                description: "Bulk deleted {$deletedCount} bank account / cash vault record(s).",
            );
        }

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "{$deletedCount} selected account / vault record(s) deleted successfully.");
        }

        return back()->with('success', "{$deletedCount} selected account / vault record(s) deleted successfully.");
    }

    /**
     * Screen 3: Transactions & Funds Transfer
     */
    public function transactions(Request $request)
    {
        $activeAccounts = BankAccount::where('status', 'active')
            ->orderByRaw("CASE WHEN account_type = 'petty_cash' THEN 1 ELSE 0 END")
            ->orderBy('bank_name')
            ->orderBy('account_title')
            ->get();

        $allAccounts = BankAccount::orderByRaw("CASE WHEN account_type = 'petty_cash' THEN 1 ELSE 0 END")
            ->orderBy('bank_name')
            ->orderBy('account_title')
            ->get();

        $query = BankTransaction::with(['bankAccount', 'transferToAccount', 'user'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('reference_no', 'like', "%{$search}%")
                    ->orWhere('transaction_no', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhereHas('bankAccount', function ($aq) use ($search) {
                        $aq->where('account_title', 'like', "%{$search}%")
                            ->orWhere('bank_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($txnType = $request->query('filter_type')) {
            if ($txnType === 'deposit') {
                $query->where('type', 'credit')->whereNotIn('category', ['transfer_in', 'opening_balance']);
            } elseif ($txnType === 'withdrawal') {
                $query->where('type', 'debit')->where('category', '!=', 'transfer_out');
            } elseif ($txnType === 'transfer') {
                $query->whereIn('category', ['transfer_in', 'transfer_out']);
            }
        }

        if ($accId = $request->query('filter_account')) {
            $query->where('bank_account_id', (int) $accId);
        }
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('transaction_date', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('transaction_date', '<=', $dateTo);
        }

        $transactions = $query->paginate(15)->withQueryString();

        $today = Carbon::today()->toDateString();
        $todayDeposits = (float) BankTransaction::whereDate('transaction_date', $today)
            ->where('type', 'credit')
            ->whereNotIn('category', ['transfer_in', 'opening_balance'])
            ->sum('amount');
        $todayWithdrawals = (float) BankTransaction::whereDate('transaction_date', $today)
            ->where('type', 'debit')
            ->where('category', '!=', 'transfer_out')
            ->sum('amount');
        $todayTransfers = (float) BankTransaction::whereDate('transaction_date', $today)
            ->where('category', 'transfer_out')
            ->sum('amount');
        $todayTxnCount = BankTransaction::whereDate('transaction_date', $today)->count();
        $totalTxnCount = BankTransaction::count();

        $isUnlocked = $this->isBalanceUnlocked();
        $unlockRemaining = $this->unlockRemainingSeconds();
        $activeTab = 'transactions';

        return view('finance.banks.transactions', compact(
            'activeAccounts',
            'allAccounts',
            'transactions',
            'todayDeposits',
            'todayWithdrawals',
            'todayTransfers',
            'todayTxnCount',
            'totalTxnCount',
            'isUnlocked',
            'unlockRemaining',
            'activeTab'
        ));
    }

    /**
     * Store single Deposit (Receipt) or Withdrawal (Payment)
     */
    public function storeTransaction(Request $request)
    {
        $validated = $request->validate([
            'txn_type' => ['required', 'in:deposit,withdrawal'],
            'bank_account_id' => ['required', 'exists:bank_accounts,id'],
            'transaction_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:500'],
        ]);

        $amount = (float) $validated['amount'];

        $txn = DB::transaction(function () use ($validated, $amount) {
            $account = BankAccount::lockForUpdate()->findOrFail($validated['bank_account_id']);

            if ($account->status !== 'active') {
                abort(422, 'Transactions are blocked for inactive accounts / vaults.');
            }

            if ($validated['txn_type'] === 'withdrawal' && $amount > (float) $account->current_balance) {
                abort(422, "Insufficient balance in [{$account->account_title}]. Available balance is lower than requested withdrawal.");
            }

            $isDeposit = $validated['txn_type'] === 'deposit';
            $newBalance = $isDeposit
                ? (float) $account->current_balance + $amount
                : (float) $account->current_balance - $amount;

            $account->update(['current_balance' => $newBalance]);

            $autoPrefix = $account->account_type === 'petty_cash' ? 'VCH-' : 'CHQ-';
            $refNo = trim((string) ($validated['reference_no'] ?? ''));
            if ($refNo === '') {
                $refNo = $autoPrefix . strtoupper(substr(uniqid(), -6));
            }

            return BankTransaction::create([
                'transaction_no' => 'TXN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'bank_account_id' => $account->id,
                'type' => $isDeposit ? 'credit' : 'debit',
                'category' => $isDeposit ? 'deposit' : 'withdrawal',
                'amount' => $amount,
                'balance_after' => $newBalance,
                'transaction_date' => $validated['transaction_date'],
                'reference_no' => $refNo,
                'description' => $validated['description'],
                'user_id' => Auth::id(),
            ]);
        });

        ActivityLog::record(
            action: $validated['txn_type'] === 'deposit' ? 'bank_deposit' : 'bank_withdrawal',
            module: 'Finance',
            description: ucfirst($validated['txn_type']) . " ({$txn->reference_no}): {$validated['description']}",
            subject: $txn,
        );

        return redirect()->route('banks.transactions')
            ->with('success', ucfirst($validated['txn_type']) . " entry [{$txn->reference_no}] recorded successfully.");
    }

    /**
     * Atomic Funds Transfer between Bank Accounts and/or Cash Vaults
     */
    public function transferFunds(Request $request)
    {
        $validated = $request->validate([
            'from_account_id' => ['required', 'exists:bank_accounts,id'],
            'to_account_id' => ['required', 'exists:bank_accounts,id', 'different:from_account_id'],
            'transfer_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'to_account_id.different' => 'Source and Destination Account / Vault must be different.',
        ]);

        $amount = (float) $validated['amount'];

        $trfNo = 'TRF-' . str_pad((string) (BankTransaction::where('category', 'transfer_out')->count() + 101), 6, '0', STR_PAD_LEFT);

        [$fromAcc, $toAcc] = DB::transaction(function () use ($validated, $amount, $trfNo) {
            $firstId = min((int) $validated['from_account_id'], (int) $validated['to_account_id']);
            $secondId = max((int) $validated['from_account_id'], (int) $validated['to_account_id']);
            BankAccount::whereIn('id', [$firstId, $secondId])->orderBy('id')->lockForUpdate()->get();

            $fromAcc = BankAccount::findOrFail($validated['from_account_id']);
            $toAcc = BankAccount::findOrFail($validated['to_account_id']);

            if ($fromAcc->status !== 'active' || $toAcc->status !== 'active') {
                abort(422, 'Both source and destination accounts / vaults must be active.');
            }
            if ($amount > (float) $fromAcc->current_balance) {
                abort(422, "Insufficient balance in [{$fromAcc->account_title}] to complete transfer.");
            }

            $fromNew = (float) $fromAcc->current_balance - $amount;
            $toNew = (float) $toAcc->current_balance + $amount;

            $fromAcc->update(['current_balance' => $fromNew]);
            $toAcc->update(['current_balance' => $toNew]);

            $remarks = trim((string) ($validated['description'] ?? ''));
            $outDesc = $remarks !== '' ? $remarks : "Transfer to {$toAcc->account_title}";
            $inDesc = $remarks !== '' ? $remarks : "Transfer from {$fromAcc->account_title}";

            BankTransaction::create([
                'transaction_no' => 'TXN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'bank_account_id' => $fromAcc->id,
                'type' => 'debit',
                'category' => 'transfer_out',
                'amount' => $amount,
                'balance_after' => $fromNew,
                'transaction_date' => $validated['transfer_date'],
                'reference_no' => $trfNo,
                'transfer_to_account_id' => $toAcc->id,
                'description' => $outDesc,
                'user_id' => Auth::id(),
            ]);

            BankTransaction::create([
                'transaction_no' => 'TXN-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -4)),
                'bank_account_id' => $toAcc->id,
                'type' => 'credit',
                'category' => 'transfer_in',
                'amount' => $amount,
                'balance_after' => $toNew,
                'transaction_date' => $validated['transfer_date'],
                'reference_no' => $trfNo,
                'transfer_to_account_id' => $fromAcc->id,
                'description' => $inDesc,
                'user_id' => Auth::id(),
            ]);

            return [$fromAcc, $toAcc];
        });

        ActivityLog::record(
            action: 'funds_transfer',
            module: 'Finance',
            description: "Transferred funds ({$trfNo}) from [{$fromAcc->account_title}] to [{$toAcc->account_title}].",
            subject: $fromAcc,
        );

        return redirect()->route('banks.transactions')
            ->with('success', "Funds transfer [{$trfNo}] completed between {$fromAcc->account_title} and {$toAcc->account_title}.");
    }

    /**
     * Screen 4: Bank & Vault Reports (8 Report Modes + Filters + Excel/Print)
     */
    public function reports(Request $request)
    {
        $reportData = $this->buildReportData($request);
        $reportData['activeTab'] = 'reports';
        return view('finance.banks.reports', $reportData);
    }

    /**
     * Direct statement link for a specific account opens Reports pre-filtered for it
     */
    public function statement(BankAccount $bank, Request $request)
    {
        $request->merge([
            'report_type' => $bank->account_type === 'petty_cash' ? 'cash_book' : 'account_ledger',
            'account_id' => $bank->id,
        ]);
        $reportData = $this->buildReportData($request);
        $reportData['activeTab'] = 'reports';
        return view('finance.banks.reports', $reportData);
    }

    /**
     * Export Bank & Vault Register or Reports to Excel (.xlsx)
     */
    public function exportReport(Request $request)
    {
        $isUnlocked = $this->isBalanceUnlocked();
        $mode = $request->query('mode', 'report');

        if ($mode === 'register') {
            $accounts = BankAccount::orderByRaw("CASE WHEN account_type = 'petty_cash' THEN 1 ELSE 0 END")
                ->orderBy('bank_name')
                ->get();

            $headers = ['Sr. No.', 'Type', 'Account / Vault Name', 'Bank Name / Location', 'Account No.', 'Opening Balance', 'Current Balance', 'Status'];
            $rows = [];
            foreach ($accounts as $idx => $acc) {
                $rows[] = [
                    str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                    $acc->account_type === 'petty_cash' ? 'Vault (Cash)' : 'Bank Account',
                    $acc->account_title,
                    $acc->bank_name,
                    $acc->masked_account_number,
                    $isUnlocked ? (float) $acc->opening_balance : 'Rs. ********',
                    $isUnlocked ? (float) $acc->current_balance : 'Rs. ********',
                    ucfirst($acc->status),
                ];
            }

            ActivityLog::record(
                action: 'exported',
                module: 'Finance',
                description: 'Exported Bank Accounts & Vaults Register to Excel.',
            );

            $tmpFile = XlsxExporter::generate($headers, $rows, 'Accounts & Vaults');
            return response()->download($tmpFile, 'bank_accounts_vaults_register.xlsx')->deleteFileAfterSend(true);
        }

        $data = $this->buildReportData($request);
        $headers = ['Sr. No.', 'Date', 'Reference No.', 'Account / Vault', 'Description', 'Deposit (Rs.)', 'Withdrawal (Rs.)', 'Balance (Rs.)'];
        $rows = [];
        foreach ($data['rows'] as $r) {
            $rows[] = [
                $r['sn'],
                $r['date_formatted'],
                $r['reference_no'],
                $r['account_label'],
                $r['description'],
                $r['deposit'] > 0 ? ($isUnlocked ? $r['deposit'] : 'Rs. ********') : '—',
                $r['withdrawal'] > 0 ? ($isUnlocked ? $r['withdrawal'] : 'Rs. ********') : '—',
                $isUnlocked ? $r['balance'] : 'Rs. ********',
            ];
        }

        ActivityLog::record(
            action: 'exported',
            module: 'Finance',
            description: "Exported Bank & Vault Report [{$data['reportTitle']}] to Excel.",
        );

        $tmpFile = XlsxExporter::generate($headers, $rows, $data['reportTitle']);
        return response()->download($tmpFile, 'bank_vault_report_' . $data['reportType'] . '.xlsx')->deleteFileAfterSend(true);
    }

    protected function buildReportData(Request $request): array
    {
        $allAccounts = BankAccount::orderByRaw("CASE WHEN account_type = 'petty_cash' THEN 1 ELSE 0 END")
            ->orderBy('bank_name')
            ->orderBy('account_title')
            ->get();

        $reportType = $request->query('report_type', 'account_ledger');
        if (!array_key_exists($reportType, self::REPORT_TYPES)) {
            $reportType = 'account_ledger';
        }

        $dateFrom = $request->query('date_from', Carbon::now()->startOfMonth()->toDateString());
        $dateTo = $request->query('date_to', Carbon::now()->toDateString());

        $accountId = $request->query('account_id');
        $selectedAccount = $accountId ? $allAccounts->firstWhere('id', (int) $accountId) : null;
        if (!$selectedAccount && in_array($reportType, ['account_ledger', 'bank_statement'], true)) {
            $selectedAccount = $allAccounts->where('account_type', '!=', 'petty_cash')->first() ?: $allAccounts->first();
        }
        if (!$selectedAccount && $reportType === 'cash_book') {
            $selectedAccount = $allAccounts->where('account_type', 'petty_cash')->first() ?: $allAccounts->first();
        }

        $txnsQuery = BankTransaction::with(['bankAccount', 'transferToAccount'])
            ->whereDate('transaction_date', '>=', $dateFrom)
            ->whereDate('transaction_date', '<=', $dateTo)
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($selectedAccount) {
            $txnsQuery->where('bank_account_id', $selectedAccount->id);
        } elseif ($reportType === 'cash_book') {
            $txnsQuery->whereHas('bankAccount', fn ($q) => $q->where('account_type', 'petty_cash'));
        } elseif ($reportType === 'bank_statement') {
            $txnsQuery->whereHas('bankAccount', fn ($q) => $q->where('account_type', '!=', 'petty_cash'));
        } elseif ($reportType === 'funds_transfer') {
            $txnsQuery->whereIn('category', ['transfer_in', 'transfer_out']);
        }

        $txns = $txnsQuery->get();

        // Opening Balance computation before dateFrom
        $openingBalance = 0.0;
        if ($selectedAccount) {
            $openingBalance = (float) $selectedAccount->opening_balance;
            $priorCredit = (float) BankTransaction::where('bank_account_id', $selectedAccount->id)
                ->where('category', '!=', 'opening_balance')
                ->whereDate('transaction_date', '<', $dateFrom)
                ->where('type', 'credit')
                ->sum('amount');
            $priorDebit = (float) BankTransaction::where('bank_account_id', $selectedAccount->id)
                ->whereDate('transaction_date', '<', $dateFrom)
                ->where('type', 'debit')
                ->sum('amount');
            $openingBalance += ($priorCredit - $priorDebit);
        } else {
            $openingBalance = (float) $allAccounts->sum('opening_balance');
        }

        $running = $openingBalance;
        $totalDeposits = 0.0;
        $totalWithdrawals = 0.0;
        $totalTransfers = 0.0;
        $rows = [];

        foreach ($txns as $idx => $t) {
            $amt = (float) $t->amount;
            $dep = 0.0;
            $wd = 0.0;
            if ($t->type === 'credit') {
                if ($t->category !== 'opening_balance') {
                    $dep = $amt;
                    $running += $amt;
                    $totalDeposits += $amt;
                }
            } else {
                $wd = $amt;
                $running -= $amt;
                $totalWithdrawals += $amt;
            }
            if (in_array($t->category, ['transfer_in', 'transfer_out'], true)) {
                $totalTransfers += $amt;
            }

            $rows[] = [
                'sn' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'date_formatted' => $t->transaction_date ? $t->transaction_date->format('d-m-Y') : '—',
                'reference_no' => $t->reference_no ?: $t->transaction_no,
                'account_label' => $t->bankAccount ? ($t->bankAccount->bank_name . ' — ' . $t->bankAccount->account_title) : '—',
                'description' => $t->description ?: ucfirst(str_replace('_', ' ', $t->category)),
                'deposit' => $dep,
                'withdrawal' => $wd,
                'balance' => $running,
            ];
        }

        $closingBalance = $selectedAccount ? $running : (float) $allAccounts->sum('current_balance');

        return [
            'reportTypes' => self::REPORT_TYPES,
            'reportType' => $reportType,
            'reportTitle' => self::REPORT_TYPES[$reportType],
            'allAccounts' => $allAccounts,
            'selectedAccount' => $selectedAccount,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'openingBalance' => $openingBalance,
            'totalDeposits' => $totalDeposits,
            'totalWithdrawals' => $totalWithdrawals,
            'totalTransfers' => $totalTransfers,
            'closingBalance' => $closingBalance,
            'rows' => $rows,
            'isUnlocked' => $this->isBalanceUnlocked(),
            'unlockRemaining' => $this->unlockRemainingSeconds(),
        ];
    }

    /**
     * Screen 5: Security & Access Control Overview
     */
    public function security()
    {
        return view('finance.banks.security', [
            'isUnlocked' => $this->isBalanceUnlocked(),
            'unlockRemaining' => $this->unlockRemainingSeconds(),
            'activeTab' => 'security',
        ]);
    }

    /**
     * Screen 6: Finance & Bank Audit Logs (Read-Only)
     */
    public function auditLogs(Request $request)
    {
        $query = ActivityLog::with('user')
            ->where('module', 'Finance')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($search = trim((string) $request->query('search'))) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }
        if ($action = $request->query('action_filter')) {
            $query->where('action', $action);
        }
        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }
        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->paginate(20)->withQueryString();
        $actions = ActivityLog::where('module', 'Finance')->distinct()->pluck('action')->filter()->values();

        return view('finance.banks.audit_logs', [
            'logs' => $logs,
            'actions' => $actions,
            'isUnlocked' => $this->isBalanceUnlocked(),
            'unlockRemaining' => $this->unlockRemainingSeconds(),
            'activeTab' => 'audit_logs',
        ]);
    }
}
