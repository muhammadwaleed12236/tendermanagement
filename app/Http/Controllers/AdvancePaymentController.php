<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\AdvanceTransaction;
use App\Models\Bill;
use App\Models\ChequeBatch;
use App\Models\Company;
use App\Models\Department;
use App\Models\Tender;
use App\Services\AdvanceLedgerXlsxExporter;
use App\Services\AdvanceSpreadsheetService;
use App\Services\CompanyTemplateResolver;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdvancePaymentController extends Controller
{
    public const PAYMENT_MODES = ['Cash', 'Bank Transfer', 'Cheque', 'Online Transfer'];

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

    private function permissionsFlags(): array
    {
        $user = Auth::user();
        return [
            'canWrite' => $user && !$user->isAuditor(),
            'canDelete' => $user && ($user->isAdmin() || $user->isManager() || $user->isAccountant()),
        ];
    }

    private function getDepartmentsAndProfiles()
    {
        $balances = AdvanceTransaction::select(
            'department_id',
            DB::raw('SUM(debit_amount) - SUM(credit_amount) as net_balance')
        )->groupBy('department_id')->pluck('net_balance', 'department_id');

        return Department::orderBy('name')->get()->map(function (Department $dept) use ($balances) {
            $profile = AdvanceTransaction::customerProfile($dept);
            $profile['outstanding'] = round((float) ($balances[$dept->id] ?? 0), 2);
            return [
                'model' => $dept,
                'profile' => $profile,
            ];
        });
    }

    private function getFilterDropdownData(): array
    {
        $departments = Department::orderBy('name')->get();

        $txContacts = AdvanceTransaction::select('contact_person')->whereNotNull('contact_person')->where('contact_person', '!=', '')->distinct()->pluck('contact_person');
        $deptContacts = $departments->pluck('head_of_department')->filter();
        $contactPersons = $txContacts->merge($deptContacts)->map(fn ($v) => trim((string) $v))->filter()->unique()->sort()->values();

        $txPhones = AdvanceTransaction::select('contact_no')->whereNotNull('contact_no')->where('contact_no', '!=', '')->distinct()->pluck('contact_no');
        $deptPhones = $departments->pluck('contact_no')->filter();
        $contactNos = $txPhones->merge($deptPhones)->map(fn ($v) => trim((string) $v))->filter()->unique()->sort()->values();

        $txCodes = AdvanceTransaction::select('cost_centre')->whereNotNull('cost_centre')->where('cost_centre', '!=', '')->distinct()->pluck('cost_centre');
        $deptCodes = $departments->pluck('code')->filter();
        $costCentres = $txCodes->merge($deptCodes)->map(fn ($v) => strtoupper(trim((string) $v)))->filter()->unique()->sort()->values();

        return compact('departments', 'contactPersons', 'contactNos', 'costCentres');
    }

    private function computeDashboardStats(): array
    {
        $totalDebit = (float) AdvanceTransaction::sum('debit_amount');
        $totalCredit = (float) AdvanceTransaction::sum('credit_amount');
        $totalOutstanding = round($totalDebit - $totalCredit, 2);

        $today = Carbon::today();
        $todaysRecovery = (float) AdvanceTransaction::where('credit_amount', '>', 0)
            ->whereDate('transaction_date', $today)
            ->sum('credit_amount');
        $todaysRecoveryCount = AdvanceTransaction::where('credit_amount', '>', 0)
            ->whereDate('transaction_date', $today)
            ->count();

        $totalCustomers = AdvanceTransaction::distinct('department_id')->count('department_id');
        $totalDepartments = AdvanceTransaction::join('departments', 'advance_transactions.department_id', '=', 'departments.id')
            ->distinct()
            ->count('departments.id');

        return compact('totalDebit', 'totalCredit', 'totalOutstanding', 'todaysRecovery', 'todaysRecoveryCount', 'totalCustomers', 'totalDepartments');
    }

    private function resolveLedgerCompany(?Department $department, ?int $requestedCompanyId = null): array
    {
        // Always display AL-MADINA ENTERPRISES on Advance Payment ledger & exports (never other companies)
        $company = Company::where('company_name', 'like', '%AL-MADINA%')
            ->orWhere('company_name', 'like', '%Al Madina%')
            ->first()
            ?: Company::where('is_default', true)->first()
            ?: Company::first();

        $stamp = app(CompanyTemplateResolver::class)->resolveStampForCompany($company);

        return [
            'company' => $company,
            'name' => 'AL-MADINA ENTERPRISES',
            'tagline' => $company?->tagline ?: 'GENERAL ORDER SUPPLIER & SERVICE PROVIDER',
            'address' => $company?->address ?: 'Karachi, Pakistan',
            'stamp' => $stamp,
        ];
    }

    private function applyTransactionFilters($query, Request $request): void
    {
        if ($request->filled('date_from')) {
            try { $query->whereDate('transaction_date', '>=', Carbon::parse($request->query('date_from'))); } catch (\Throwable) {}
        }
        if ($request->filled('date_to')) {
            try { $query->whereDate('transaction_date', '<=', Carbon::parse($request->query('date_to'))); } catch (\Throwable) {}
        }
        if ($request->filled('filter_contact_person')) {
            $cp = trim((string) $request->query('filter_contact_person'));
            $query->where(function ($q) use ($cp) {
                $q->where('contact_person', 'like', "%{$cp}%")
                    ->orWhereHas('department', fn ($dq) => $dq->where('head_of_department', 'like', "%{$cp}%")->orWhere('name', 'like', "%{$cp}%"));
            });
        }
        if ($request->filled('filter_contact_no')) {
            $cn = trim((string) $request->query('filter_contact_no'));
            $query->where(function ($q) use ($cn) {
                $q->where('contact_no', 'like', "%{$cn}%")
                    ->orWhereHas('department', fn ($dq) => $dq->where('contact_no', 'like', "%{$cn}%"));
            });
        }
        if ($request->filled('filter_cost_centre')) {
            $cc = trim((string) $request->query('filter_cost_centre'));
            $query->where(function ($q) use ($cc) {
                $q->where('cost_centre', $cc)
                    ->orWhereHas('department', fn ($dq) => $dq->where('code', $cc));
            });
        }
        if ($request->filled('filter_department_id')) {
            $query->where('department_id', $request->integer('filter_department_id'));
        }
        if ($request->filled('filter_customer_id')) {
            $query->where('department_id', $request->integer('filter_customer_id'));
        }
        if ($request->filled('filter_type') && in_array($request->query('filter_type'), ['debit', 'credit'], true)) {
            if ($request->query('filter_type') === 'debit') {
                $query->where('debit_amount', '>', 0);
            } else {
                $query->where('credit_amount', '>', 0);
            }
        }
        if ($request->filled('filter_payment_mode')) {
            $query->where('payment_mode', $request->query('filter_payment_mode'));
        }
        if ($request->filled('search')) {
            $s = trim((string) $request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('advance_no', 'like', "%{$s}%")
                    ->orWhere('contact_person', 'like', "%{$s}%")
                    ->orWhere('contact_no', 'like', "%{$s}%")
                    ->orWhere('cost_centre', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhereHas('department', fn ($dq) => $dq->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"));
            });
        }
    }

    /* ===================================================================== */
    /* 1. Executive Dashboard                                                */
    /* ===================================================================== */

    public function dashboard()
    {
        $this->authorizeModule();

        $stats = $this->computeDashboardStats();
        $recentTransactions = AdvanceTransaction::with(['department', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('advance_payments.dashboard', compact('stats', 'recentTransactions'));
    }

    /* ===================================================================== */
    /* 2. Advance Register (List, New, Edit, View Details, Bulk Import)      */
    /* ===================================================================== */

    public function register(Request $request)
    {
        $this->authorizeModule();

        $filters = $this->getFilterDropdownData();
        $query = AdvanceTransaction::with(['department', 'creator'])
            ->where('entry_source', '!=', AdvanceTransaction::SOURCE_RECEIVE_PAYMENT)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        $this->applyTransactionFilters($query, $request);

        $filteredDebit = (float) (clone $query)->sum('debit_amount');
        $filteredCredit = (float) (clone $query)->sum('credit_amount');
        $filteredOutstanding = round($filteredDebit - $filteredCredit, 2);

        $transactions = $query->paginate(10)->withQueryString();
        $flags = $this->permissionsFlags();

        return view('advance_payments.register', array_merge($filters, $flags, compact(
            'transactions',
            'filteredDebit',
            'filteredCredit',
            'filteredOutstanding'
        )));
    }

    public function createRegister(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $customers = $this->getDepartmentsAndProfiles();
        $filters = $this->getFilterDropdownData();
        $nextAdvanceNo = AdvanceTransaction::nextVoucherNo('ADV');
        $idempotencyToken = (string) Str::uuid();
        $transaction = null;

        return view('advance_payments.register_form', array_merge($filters, compact(
            'customers',
            'nextAdvanceNo',
            'idempotencyToken',
            'transaction'
        )));
    }

    public function store(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_date' => 'required|date',
            'contact_person' => 'required|string|max:180',
            'contact_no' => 'required|string|max:40',
            'cost_centre' => 'required|string|max:60',
            'payment_mode' => 'nullable|string|max:60',
            'reference_no' => 'nullable|string|max:120',
            'description' => 'required|string|max:1000',
            'debit_amount' => 'nullable|numeric|min:0|max:999999999999',
            'credit_amount' => 'nullable|numeric|min:0|max:999999999999',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'idempotency_token' => 'nullable|string|max:64',
        ], [
            'department_id.required' => 'Department Name is required.',
            'contact_person.required' => 'Contact Person is required.',
            'contact_no.required' => 'Contact No. is required.',
            'cost_centre.required' => 'Cost Centre is required.',
            'attachment.max' => 'Attachment must not exceed 10 MB.',
            'attachment.mimes' => 'Attachment supports PDF, DOC, DOCX, JPEG, PNG, or ZIP only.',
        ]);

        $debit = round((float) ($validated['debit_amount'] ?? 0), 2);
        $credit = round((float) ($validated['credit_amount'] ?? 0), 2);
        if ($debit <= 0 && $credit <= 0) {
            return redirect()->back()->withInput()->withErrors(['debit_amount' => 'Please enter a positive Debit Amount (PKR) or Credit Amount (PKR).']);
        }

        $token = $validated['idempotency_token'] ?? null;
        if ($token && AdvanceTransaction::withTrashed()->where('idempotency_token', $token)->exists()) {
            return redirect()->route('advance-payments.register')->with('success', 'Transaction already saved (duplicate submission prevented).');
        }

        $department = Department::findOrFail($validated['department_id']);
        $type = $debit >= $credit ? AdvanceTransaction::TYPE_DEBIT : AdvanceTransaction::TYPE_CREDIT;
        $primaryAmt = $debit > 0 ? $debit : $credit;

        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment') && Schema::hasColumn('advance_transactions', 'attachment_path')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('advance_attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        $tx = DB::transaction(function () use ($department, $validated, $debit, $credit, $type, $primaryAmt, $token, $attachmentPath, $attachmentName) {
            $payload = [
                'advance_no' => AdvanceTransaction::nextVoucherNo('ADV'),
                'department_id' => $department->id,
                'contact_person' => trim($validated['contact_person']),
                'contact_no' => trim($validated['contact_no']),
                'cost_centre' => strtoupper(trim($validated['cost_centre'])),
                'payment_mode' => trim((string) ($validated['payment_mode'] ?? '')) ?: 'Online Transfer',
                'reference_no' => trim((string) ($validated['reference_no'] ?? '')) ?: null,
                'transaction_type' => $type,
                'entry_source' => AdvanceTransaction::SOURCE_REGISTER,
                'amount' => $primaryAmt,
                'debit_amount' => $debit,
                'credit_amount' => $credit,
                'transaction_date' => $validated['transaction_date'],
                'description' => trim($validated['description']),
                'idempotency_token' => $token,
                'created_by' => Auth::id(),
            ];
            if ($attachmentPath !== null) {
                $payload['attachment_path'] = $attachmentPath;
                $payload['attachment_name'] = $attachmentName;
            }
            $created = AdvanceTransaction::create($payload);

            ActivityLog::record(
                action: 'created',
                module: 'Advance Payment',
                description: "Recorded {$created->advance_no} ({$department->name}) — Debit PKR " . number_format($debit, 2) . ", Credit PKR " . number_format($credit, 2) . '.',
                subject: $created,
                properties: $created->toArray()
            );

            return $created;
        });

        return redirect()->route('advance-payments.register')->with('success', "Advance entry [{$tx->advance_no}] saved successfully.");
    }

    public function showAttachment(AdvanceTransaction $transaction)
    {
        $this->authorizeModule();
        abort_if(!$transaction->attachment_path || !Storage::disk('public')->exists($transaction->attachment_path), 404, 'Attachment not found.');
        $fullPath = Storage::disk('public')->path($transaction->attachment_path);
        $name = $transaction->attachment_name ?: basename($transaction->attachment_path);
        return response()->file($fullPath, [
            'Content-Disposition' => 'inline; filename="' . str_replace('"', '', $name) . '"',
        ]);
    }

    public function showTransaction(AdvanceTransaction $transaction)
    {
        $this->authorizeModule();
        $transaction->load(['department', 'creator', 'updater']);
        return view('advance_payments.register_show', compact('transaction'));
    }

    public function printTransaction(AdvanceTransaction $transaction)
    {
        $this->authorizeModule();
        $transaction->load(['department', 'creator']);
        $companyCtx = $this->resolveLedgerCompany($transaction->department, $transaction->company_id);
        return view('advance_payments.register_print', compact('transaction', 'companyCtx'));
    }

    public function editTransaction(AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true);
        $transaction->load('department');
        $customers = $this->getDepartmentsAndProfiles();
        $filters = $this->getFilterDropdownData();
        $nextAdvanceNo = $transaction->advance_no;
        $idempotencyToken = (string) Str::uuid();

        return view('advance_payments.register_form', array_merge($filters, compact(
            'customers',
            'nextAdvanceNo',
            'idempotencyToken',
            'transaction'
        )));
    }

    public function update(Request $request, AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_date' => 'required|date',
            'contact_person' => 'required|string|max:180',
            'contact_no' => 'required|string|max:40',
            'cost_centre' => 'required|string|max:60',
            'payment_mode' => 'nullable|string|max:60',
            'reference_no' => 'nullable|string|max:120',
            'description' => 'required|string|max:1000',
            'debit_amount' => 'nullable|numeric|min:0|max:999999999999',
            'credit_amount' => 'nullable|numeric|min:0|max:999999999999',
            'attachment' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png,zip|max:10240',
            'remove_attachment' => 'nullable|boolean',
        ], [
            'attachment.max' => 'Attachment must not exceed 10 MB.',
            'attachment.mimes' => 'Attachment supports PDF, DOC, DOCX, JPEG, PNG, or ZIP only.',
        ]);

        $debit = round((float) ($validated['debit_amount'] ?? 0), 2);
        $credit = round((float) ($validated['credit_amount'] ?? 0), 2);
        if ($debit <= 0 && $credit <= 0) {
            return redirect()->back()->withInput()->withErrors(['debit_amount' => 'Enter Debit Amount or Credit Amount greater than zero.']);
        }

        $department = Department::findOrFail($validated['department_id']);
        $type = $debit >= $credit ? AdvanceTransaction::TYPE_DEBIT : AdvanceTransaction::TYPE_CREDIT;

        $updatePayload = [
            'department_id' => $department->id,
            'contact_person' => trim($validated['contact_person']),
            'contact_no' => trim($validated['contact_no']),
            'cost_centre' => strtoupper(trim($validated['cost_centre'])),
            'payment_mode' => trim((string) ($validated['payment_mode'] ?? '')) ?: ($transaction->payment_mode ?: 'Online Transfer'),
            'reference_no' => trim((string) ($validated['reference_no'] ?? '')) ?: null,
            'transaction_type' => $type,
            'amount' => $debit > 0 ? $debit : $credit,
            'debit_amount' => $debit,
            'credit_amount' => $credit,
            'transaction_date' => $validated['transaction_date'],
            'description' => trim($validated['description']),
            'updated_by' => Auth::id(),
        ];

        if (Schema::hasColumn('advance_transactions', 'attachment_path')) {
            if ($request->boolean('remove_attachment') && $transaction->attachment_path) {
                Storage::disk('public')->delete($transaction->attachment_path);
                $updatePayload['attachment_path'] = null;
                $updatePayload['attachment_name'] = null;
            }
            if ($request->hasFile('attachment')) {
                if ($transaction->attachment_path) {
                    Storage::disk('public')->delete($transaction->attachment_path);
                }
                $file = $request->file('attachment');
                $updatePayload['attachment_path'] = $file->store('advance_attachments', 'public');
                $updatePayload['attachment_name'] = $file->getClientOriginalName();
            }
        }

        $transaction->update($updatePayload);

        ActivityLog::record(
            action: 'updated',
            module: 'Advance Payment',
            description: "Updated Advance entry [{$transaction->advance_no}] for {$department->name}.",
            subject: $transaction,
            properties: $transaction->fresh()->toArray()
        );

        return redirect()->route('advance-payments.register')->with('success', "Advance entry [{$transaction->advance_no}] updated successfully.");
    }

    public function destroy(AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireDelete: true);

        $voucher = $transaction->advance_no;
        $transaction->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Advance Payment',
            description: "Soft-deleted Advance entry [{$voucher}].",
            subject: $transaction,
            properties: ['advance_no' => $voucher]
        );

        return redirect()->route('advance-payments.register')->with('success', "Advance entry [{$voucher}] deleted successfully.");
    }

    public function bulkDestroyTransactions(Request $request)
    {
        $this->authorizeModule(requireDelete: true);

        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['ids'])));
        $records = AdvanceTransaction::whereIn('id', $ids)->get();
        if ($records->isEmpty()) {
            return redirect()->back()->with('error', 'No matching active records found to delete.');
        }

        $nos = [];
        \Illuminate\Support\Facades\DB::transaction(function () use ($records, &$nos) {
            foreach ($records as $tx) {
                $nos[] = $tx->advance_no;
                $tx->delete();
            }
        });

        $deletedCount = count($nos);
        ActivityLog::record(
            action: 'deleted',
            module: 'Advance Payment',
            description: "Bulk soft-deleted {$deletedCount} advance/receipt record(s): " . implode(', ', $nos),
            properties: ['count' => $deletedCount]
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "{$deletedCount} selected entry(s) deleted successfully.");
        }

        return redirect()->back()->with('success', "{$deletedCount} selected entry(s) deleted successfully.");
    }

    public function bulkImportForm()
    {
        $this->authorizeModule(requireWrite: true);
        return view('advance_payments.bulk_import');
    }

    public function downloadImportTemplate()
    {
        $this->authorizeModule();
        $path = AdvanceSpreadsheetService::generateSampleTemplate();
        return response()->download($path, 'advance-register-sample-template.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function bulkImportStore(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        $count = AdvanceSpreadsheetService::importUploadedFile($request->file('excel_file'));

        ActivityLog::record(
            action: 'imported',
            module: 'Advance Payment',
            description: "Bulk imported {$count} advance register rows from Excel spreadsheet.",
            properties: ['count' => $count]
        );

        return redirect()->route('advance-payments.register')->with('success', "Successfully imported {$count} advance register records.");
    }

    public function exportRegister(Request $request)
    {
        $this->authorizeModule();

        $query = AdvanceTransaction::with('department')
            ->where('entry_source', '!=', AdvanceTransaction::SOURCE_RECEIVE_PAYMENT)
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
        $this->applyTransactionFilters($query, $request);
        $records = $query->get();

        $headers = ['S. No.', 'Advance No.', 'Date', 'Contact Person', 'Contact No.', 'Cost Centre', 'Department Name', 'Description', 'Debit (PKR)', 'Credit (PKR)', 'Outstanding (PKR)'];
        $rows = [];
        $totDebit = 0.0;
        $totCredit = 0.0;
        foreach ($records as $idx => $tx) {
            $totDebit += $tx->debit_value;
            $totCredit += $tx->credit_value;
            $rows[] = [
                $idx + 1,
                $tx->advance_no,
                $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-',
                $tx->display_contact_person,
                $tx->display_contact_no,
                $tx->display_cost_centre,
                $tx->department?->name ?: '-',
                $tx->description,
                $tx->debit_value,
                $tx->credit_value,
                $tx->outstanding_value,
            ];
        }
        $rows[] = ['', '', '', '', '', '', 'TOTAL', '', $totDebit, $totCredit, round($totDebit - $totCredit, 2)];

        $format = strtolower((string) $request->query('format', 'xlsx'));
        if ($format === 'csv') {
            $filename = 'advance-register-' . now()->format('Y-m-d') . '.csv';
            return response()->streamDownload(function () use ($headers, $rows) {
                $out = fopen('php://output', 'w');
                fputcsv($out, $headers);
                foreach ($rows as $r) {
                    fputcsv($out, $r);
                }
                fclose($out);
            }, $filename, ['Content-Type' => 'text/csv']);
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Advance Register');
        return response()->download($tmpFile, 'advance-register-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    /* ===================================================================== */
    /* 3. Customer Statement (Ledger)                                        */
    /* ===================================================================== */

    public function ledger(Request $request)
    {
        $this->authorizeModule();

        $filters = $this->getFilterDropdownData();
        $customers = $this->getDepartmentsAndProfiles();
        $companies = Company::orderBy('company_name')->get();

        // State 1 (Empty) vs State 2 (Loaded Statement) based on explicit filter or customer_id
        $customerId = $request->integer('customer_id') ?: $request->integer('filter_department_id');
        $filterContactPerson = trim((string) $request->query('filter_contact_person', ''));
        $filterContactNo = trim((string) $request->query('filter_contact_no', ''));
        $filterCostCentre = trim((string) $request->query('filter_cost_centre', ''));

        $selectedCustomer = $this->resolveSelectedLedgerCustomer($request);

        $customerProfile = $selectedCustomer ? AdvanceTransaction::customerProfile($selectedCustomer) : null;
        if ($customerProfile) {
            if ($filterContactPerson !== '') $customerProfile['contact_person'] = $filterContactPerson;
            if ($filterContactNo !== '') $customerProfile['mobile'] = $filterContactNo;
            if ($filterCostCentre !== '') $customerProfile['code'] = $filterCostCentre;
        }

        $showSettled = $request->boolean('show_settled');
        $ledger = $selectedCustomer
            ? AdvanceTransaction::buildCustomerLedger($selectedCustomer->id, $filterContactPerson ?: null, $filterCostCentre ?: null, $showSettled)
            : null;

        $requestedCompanyId = $request->filled('company_id') ? $request->integer('company_id') : null;
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer, $requestedCompanyId);

        $whatsappText = '';
        if ($selectedCustomer && $ledger) {
            $debitRows = collect($ledger['rows'])->filter(fn ($r) => (float) ($r['debit'] ?? 0) > 0)->values();
            $latestDebitRow = $debitRows->last();
            $advancePaid = $latestDebitRow ? (float) $latestDebitRow['debit'] : 0.0;
            $advanceDate = $latestDebitRow ? ($latestDebitRow['date_formatted'] ?: now()->format('d-M-Y')) : now()->format('d-M-Y');
            $totalAdvanceUptoDate = (float) ($ledger['total_debit'] ?? 0);
            $previousAdvancePaid = max(0.0, round($totalAdvanceUptoDate - $advancePaid, 2));

            $whatsappText = "*ADVANCE PAYMENT – LEDGER ACCOUNT*\n\n"
                . "*Contact Person*       : {$customerProfile['contact_person']}\n"
                . "*Contact No.*            : {$customerProfile['mobile']}\n"
                . "*Cost Centre*             : {$customerProfile['code']}\n"
                . "*Department Name* : {$selectedCustomer->name}\n\n"
                . "Dear Sir,\n\n"
                . "We have transferred an advance payment of *PKR " . number_format($advancePaid, 2) . "* on *{$advanceDate}*.\n\n"
                . "• *Advance Paid:* PKR " . number_format($advancePaid, 2) . "\n"
                . "• *Previous Advance Paid:* PKR " . number_format($previousAdvancePaid, 2) . "\n"
                . "• *Total Advance Payment upto Date:* PKR " . number_format($totalAdvanceUptoDate, 2) . "\n\n"
                . "Please acknowledge receipt of this payment.\n\n"
                . "Regards,\n\n"
                . "*Al-Madina Enterprises*";
        }

        return view('advance_payments.ledger', array_merge($filters, compact(
            'customers',
            'companies',
            'selectedCustomer',
            'customerProfile',
            'ledger',
            'showSettled',
            'companyCtx',
            'whatsappText',
            'filterContactPerson',
            'filterContactNo',
            'filterCostCentre'
        )));
    }

    public function storeLedger(Request $request)
    {
        $this->authorizeModule(requireWrite: true);
        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_type' => 'required|in:debit,credit',
            'amount' => 'nullable|numeric|min:0',
            'transaction_date' => 'required|date',
            'description' => 'nullable|string|max:1000',
        ]);

        $dept = Department::findOrFail($validated['department_id']);
        $amt = round((float) ($validated['amount'] ?? 0), 2);
        $debit = $validated['transaction_type'] === 'debit' ? $amt : 0.0;
        $credit = $validated['transaction_type'] === 'credit' ? $amt : 0.0;

        AdvanceTransaction::create([
            'advance_no' => AdvanceTransaction::nextVoucherNo('ADV'),
            'department_id' => $dept->id,
            'contact_person' => $dept->head_of_department ?: $dept->name,
            'contact_no' => $dept->contact_no,
            'cost_centre' => $dept->code,
            'transaction_type' => $validated['transaction_type'],
            'entry_source' => AdvanceTransaction::SOURCE_LEDGER,
            'amount' => $amt,
            'debit_amount' => $debit,
            'credit_amount' => $credit,
            'transaction_date' => $validated['transaction_date'],
            'description' => trim((string) ($validated['description'] ?? 'Opening Ledger Entry')) ?: 'Opening Ledger Entry',
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('advance-payments.ledger', ['customer_id' => $dept->id])->with('success', "Ledger updated for [{$dept->name}].");
    }

    private function resolveSelectedLedgerCustomer(Request $request): ?Department
    {
        $customerId = $request->integer('customer_id') ?: $request->integer('filter_department_id');
        $filterContactPerson = trim((string) $request->query('filter_contact_person', ''));
        $filterContactNo = trim((string) $request->query('filter_contact_no', ''));
        $filterCostCentre = trim((string) $request->query('filter_cost_centre', ''));

        if ($customerId) {
            return Department::find($customerId);
        }
        if ($filterCostCentre !== '') {
            return Department::where('code', $filterCostCentre)->first()
                ?: AdvanceTransaction::where('cost_centre', $filterCostCentre)->first()?->department;
        }
        if ($filterContactPerson !== '') {
            return Department::where('head_of_department', 'like', "%{$filterContactPerson}%")
                ->orWhere('name', 'like', "%{$filterContactPerson}%")
                ->first()
                ?: AdvanceTransaction::where('contact_person', 'like', "%{$filterContactPerson}%")->first()?->department;
        }
        if ($filterContactNo !== '') {
            return Department::where('contact_no', 'like', "%{$filterContactNo}%")->first()
                ?: AdvanceTransaction::where('contact_no', 'like', "%{$filterContactNo}%")->first()?->department;
        }

        return null;
    }

    public function printLedger(Request $request)
    {
        $this->authorizeModule();
        $selectedCustomer = $this->resolveSelectedLedgerCustomer($request);
        abort_if(!$selectedCustomer, 404, 'Customer department not found for statement.');

        $filterContactPerson = trim((string) $request->query('filter_contact_person', ''));
        $filterContactNo = trim((string) $request->query('filter_contact_no', ''));
        $filterCostCentre = trim((string) $request->query('filter_cost_centre', ''));

        $customerProfile = AdvanceTransaction::customerProfile($selectedCustomer);
        if ($filterContactPerson !== '') $customerProfile['contact_person'] = $filterContactPerson;
        if ($filterContactNo !== '') $customerProfile['mobile'] = $filterContactNo;
        if ($filterCostCentre !== '') $customerProfile['code'] = $filterCostCentre;

        $showSettled = $request->boolean('show_settled');
        $ledger = AdvanceTransaction::buildCustomerLedger($selectedCustomer->id, $filterContactPerson ?: null, $filterCostCentre ?: null, $showSettled);
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer);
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

    public function exportLedger(Request $request)
    {
        $this->authorizeModule();
        $selectedCustomer = $this->resolveSelectedLedgerCustomer($request);
        abort_if(!$selectedCustomer, 404, 'Please select a Customer / Department before exporting the ledger.');

        $filterContactPerson = trim((string) $request->query('filter_contact_person', ''));
        $filterContactNo = trim((string) $request->query('filter_contact_no', ''));
        $filterCostCentre = trim((string) $request->query('filter_cost_centre', ''));

        $customerProfile = AdvanceTransaction::customerProfile($selectedCustomer);
        if ($filterContactPerson !== '') $customerProfile['contact_person'] = $filterContactPerson;
        if ($filterContactNo !== '') $customerProfile['mobile'] = $filterContactNo;
        if ($filterCostCentre !== '') $customerProfile['code'] = $filterCostCentre;

        $showSettled = $request->boolean('show_settled');
        $ledger = AdvanceTransaction::buildCustomerLedger($selectedCustomer->id, $filterContactPerson ?: null, $filterCostCentre ?: null, $showSettled);
        $companyCtx = $this->resolveLedgerCompany($selectedCustomer);

        $filePath = AdvanceLedgerXlsxExporter::generate($companyCtx['name'], $customerProfile, $ledger);
        $safeSlug = Str::slug($selectedCustomer->name) ?: ('customer-' . $selectedCustomer->id);

        return response()->download($filePath, "customer-statement-{$safeSlug}-" . now()->format('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /* ===================================================================== */
    /* 4. Receive Payment (Payment List, New, Edit, Receipt View, Export)    */
    /* ===================================================================== */

    public function receivePayment(Request $request)
    {
        $this->authorizeModule();

        $filters = $this->getFilterDropdownData();
        $query = AdvanceTransaction::with(['department', 'creator'])
            ->where(function ($q) {
                $q->where('entry_source', AdvanceTransaction::SOURCE_RECEIVE_PAYMENT)
                    ->orWhere(function ($q2) {
                        $q2->where('credit_amount', '>', 0)->where('debit_amount', '<=', 0);
                    });
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');

        $this->applyTransactionFilters($query, $request);

        $totalReceipts = (clone $query)->count();
        $totalAmountReceived = (float) (clone $query)->sum('credit_amount');
        $totalCustomers = (clone $query)->distinct('department_id')->count('department_id');
        $totalOutstanding = round((float) AdvanceTransaction::sum('debit_amount') - (float) AdvanceTransaction::sum('credit_amount'), 2);

        $payments = $query->paginate(8)->withQueryString();
        $flags = $this->permissionsFlags();

        return view('advance_payments.receive_payment', array_merge($filters, $flags, compact(
            'payments',
            'totalReceipts',
            'totalAmountReceived',
            'totalOutstanding',
            'totalCustomers'
        )));
    }

    public function createPayment(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $customers = $this->getDepartmentsAndProfiles();
        $filters = $this->getFilterDropdownData();
        $nextReceiptNo = AdvanceTransaction::nextVoucherNo('RCP');
        $idempotencyToken = (string) Str::uuid();
        $payment = null;
        $selectedCustomerId = $request->query('customer_id');
        $refSuggestions = ChequeBatch::orderByDesc('id')->limit(40)->pluck('batch_no')
            ->merge(AdvanceTransaction::whereNotNull('advance_no')->orderByDesc('id')->limit(40)->pluck('advance_no'))
            ->unique()->values();

        return view('advance_payments.receive_payment_form', array_merge($filters, compact(
            'customers',
            'nextReceiptNo',
            'idempotencyToken',
            'payment',
            'selectedCustomerId',
            'refSuggestions'
        )));
    }

    public function storePayment(Request $request)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_date' => 'required|date',
            'contact_person' => 'required|string|max:180',
            'contact_no' => 'nullable|string|max:40',
            'cost_centre' => 'required|string|max:60',
            'payment_mode' => 'required|string|max:60',
            'reference_no' => 'nullable|string|max:120',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'description' => 'required|string|max:1000',
            'remarks' => 'nullable|string|max:1000',
            'idempotency_token' => 'nullable|string|max:64',
        ]);

        $token = $validated['idempotency_token'] ?? null;
        if ($token && AdvanceTransaction::withTrashed()->where('idempotency_token', $token)->exists()) {
            return redirect()->route('advance-payments.receive-payment')->with('success', 'Payment already recorded.');
        }

        $department = Department::findOrFail($validated['department_id']);
        $amt = round((float) $validated['amount'], 2);

        $tx = DB::transaction(function () use ($department, $validated, $amt, $token) {
            $created = AdvanceTransaction::create([
                'advance_no' => AdvanceTransaction::nextVoucherNo('RCP'),
                'department_id' => $department->id,
                'contact_person' => trim($validated['contact_person']),
                'contact_no' => trim((string) ($validated['contact_no'] ?? $department->contact_no ?? '')),
                'cost_centre' => strtoupper(trim($validated['cost_centre'])),
                'transaction_type' => AdvanceTransaction::TYPE_CREDIT,
                'entry_source' => AdvanceTransaction::SOURCE_RECEIVE_PAYMENT,
                'amount' => $amt,
                'debit_amount' => 0.00,
                'credit_amount' => $amt,
                'payment_mode' => $validated['payment_mode'],
                'reference_no' => trim((string) ($validated['reference_no'] ?? '')) ?: '-',
                'transaction_date' => $validated['transaction_date'],
                'description' => trim($validated['description']),
                'remarks' => trim((string) ($validated['remarks'] ?? '')),
                'idempotency_token' => $token,
                'created_by' => Auth::id(),
            ]);

            ActivityLog::record(
                action: 'created',
                module: 'Advance Payment',
                description: "Recorded Payment Receipt [{$created->advance_no}] of PKR " . number_format($amt, 2) . " from {$department->name}.",
                subject: $created,
                properties: $created->toArray()
            );

            return $created;
        });

        return redirect()->route('advance-payments.receive-payment.show', $tx->id)
            ->with('success', "Payment Receipt [{$tx->advance_no}] of PKR " . number_format($amt, 2) . ' saved successfully.');
    }

    private function paymentBalanceContext(AdvanceTransaction $payment): array
    {
        $allPrior = AdvanceTransaction::where('department_id', $payment->department_id)
            ->where(function ($q) use ($payment) {
                $q->whereDate('transaction_date', '<', $payment->transaction_date)
                    ->orWhere(function ($q2) use ($payment) {
                        $q2->whereDate('transaction_date', $payment->transaction_date)
                            ->where('id', '<', $payment->id);
                    });
            })
            ->get();

        $prevOutstanding = round((float) $allPrior->sum('debit_value') - (float) $allPrior->sum('credit_value'), 2);
        $received = $payment->credit_value;
        $remaining = round($prevOutstanding - $received, 2);

        return compact('prevOutstanding', 'received', 'remaining');
    }

    public function showPaymentReceipt(AdvanceTransaction $transaction)
    {
        $this->authorizeModule();
        $transaction->load(['department', 'creator']);
        $balances = $this->paymentBalanceContext($transaction);
        $companyCtx = $this->resolveLedgerCompany($transaction->department, $transaction->company_id);

        $whatsappText = "*PAYMENT RECEIPT ({$transaction->advance_no})*\n"
            . "From: {$transaction->display_contact_person} ({$transaction->display_cost_centre})\n"
            . "Date: " . ($transaction->transaction_date ? $transaction->transaction_date->format('d-M-Y') : '-') . "\n"
            . "Payment Received: PKR " . number_format($balances['received'], 2) . "\n"
            . "Remaining Balance: PKR " . number_format($balances['remaining'], 2);

        return view('advance_payments.receive_payment_receipt', compact('transaction', 'balances', 'companyCtx', 'whatsappText'));
    }

    public function printPaymentReceipt(AdvanceTransaction $transaction)
    {
        return $this->showPaymentReceipt($transaction);
    }

    public function editPayment(AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true);
        $transaction->load('department');
        $customers = $this->getDepartmentsAndProfiles();
        $filters = $this->getFilterDropdownData();
        $nextReceiptNo = $transaction->advance_no;
        $idempotencyToken = (string) Str::uuid();
        $payment = $transaction;
        $balances = $this->paymentBalanceContext($transaction);
        $selectedCustomerId = $transaction->department_id;
        $refSuggestions = ChequeBatch::orderByDesc('id')->limit(40)->pluck('batch_no')
            ->merge(AdvanceTransaction::whereNotNull('advance_no')->orderByDesc('id')->limit(40)->pluck('advance_no'))
            ->unique()->values();

        return view('advance_payments.receive_payment_form', array_merge($filters, compact(
            'customers',
            'nextReceiptNo',
            'idempotencyToken',
            'payment',
            'balances',
            'selectedCustomerId',
            'refSuggestions'
        )));
    }

    public function updatePayment(Request $request, AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireWrite: true);

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'transaction_date' => 'required|date',
            'contact_person' => 'required|string|max:180',
            'contact_no' => 'nullable|string|max:40',
            'cost_centre' => 'required|string|max:60',
            'payment_mode' => 'required|string|max:60',
            'reference_no' => 'nullable|string|max:120',
            'amount' => 'required|numeric|gt:0|max:999999999999',
            'description' => 'required|string|max:1000',
            'remarks' => 'nullable|string|max:1000',
        ]);

        $dept = Department::findOrFail($validated['department_id']);
        $amt = round((float) $validated['amount'], 2);

        $transaction->update([
            'department_id' => $dept->id,
            'contact_person' => trim($validated['contact_person']),
            'contact_no' => trim((string) ($validated['contact_no'] ?? '')),
            'cost_centre' => strtoupper(trim($validated['cost_centre'])),
            'transaction_type' => AdvanceTransaction::TYPE_CREDIT,
            'amount' => $amt,
            'debit_amount' => 0.00,
            'credit_amount' => $amt,
            'payment_mode' => $validated['payment_mode'],
            'reference_no' => trim((string) ($validated['reference_no'] ?? '')) ?: '-',
            'transaction_date' => $validated['transaction_date'],
            'description' => trim($validated['description']),
            'remarks' => trim((string) ($validated['remarks'] ?? '')),
            'updated_by' => Auth::id(),
        ]);

        return redirect()->route('advance-payments.receive-payment.show', $transaction->id)
            ->with('success', "Payment Receipt [{$transaction->advance_no}] updated successfully.");
    }

    public function destroyPayment(AdvanceTransaction $transaction)
    {
        $this->authorizeModule(requireDelete: true);
        $rcp = $transaction->advance_no;
        $transaction->delete();
        return redirect()->route('advance-payments.receive-payment')->with('success', "Payment Receipt [{$rcp}] deleted successfully.");
    }

    public function exportReceivePayments(Request $request)
    {
        $this->authorizeModule();
        $query = AdvanceTransaction::with('department')
            ->where(function ($q) {
                $q->where('entry_source', AdvanceTransaction::SOURCE_RECEIVE_PAYMENT)
                    ->orWhere(fn ($q2) => $q2->where('credit_amount', '>', 0)->where('debit_amount', '<=', 0));
            })
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
        $this->applyTransactionFilters($query, $request);
        $rows = $query->get();

        $headers = ['S. No.', 'Receipt No.', 'Payment Date', 'Contact Person', 'Contact No.', 'Cost Centre', 'Department Name', 'Payment Mode', 'Reference No.', 'Description', 'Payment Amount (PKR)'];
        $exportRows = [];
        $total = 0.0;
        foreach ($rows as $i => $r) {
            $total += $r->credit_value;
            $exportRows[] = [
                $i + 1,
                $r->advance_no,
                $r->transaction_date?->format('d-M-Y') ?? '-',
                $r->display_contact_person,
                $r->display_contact_no,
                $r->display_cost_centre,
                $r->department?->name ?? '-',
                $r->payment_mode ?: 'Cash',
                $r->reference_no ?: '-',
                $r->description,
                $r->credit_value,
            ];
        }
        $exportRows[] = ['', '', '', '', '', '', '', '', '', 'TOTAL RECEIVED', $total];

        $tmpFile = XlsxExporter::generate($headers, $exportRows, 'Receive Payment Register');
        return response()->download($tmpFile, 'receive-payment-list-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    /* ===================================================================== */
    /* 5. Transaction History + Detail Modals + Exports                      */
    /* ===================================================================== */

    public function history(Request $request)
    {
        $this->authorizeModule();

        $filters = $this->getFilterDropdownData();

        // Compute global chronological running balances across matching records
        $chronoQuery = AdvanceTransaction::with(['department', 'creator'])
            ->orderBy('transaction_date')
            ->orderBy('id');
        $this->applyTransactionFilters($chronoQuery, $request);
        $chronoRows = $chronoQuery->get();

        $running = 0.0;
        $balanceMap = [];
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        foreach ($chronoRows as $row) {
            $d = $row->debit_value;
            $c = $row->credit_value;
            $totalDebit += $d;
            $totalCredit += $c;
            $running = round($running + $d - $c, 2);
            $balanceMap[$row->id] = $running;
        }
        $outstandingBalance = round($totalDebit - $totalCredit, 2);
        $totalTransactions = $chronoRows->count();

        $displayQuery = AdvanceTransaction::with(['department', 'creator'])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id');
        $this->applyTransactionFilters($displayQuery, $request);
        $transactions = $displayQuery->paginate(8)->withQueryString();

        return view('advance_payments.history', array_merge($filters, compact(
            'transactions',
            'balanceMap',
            'totalTransactions',
            'totalDebit',
            'totalCredit',
            'outstandingBalance'
        )));
    }

    public function historyDetailJson(AdvanceTransaction $transaction)
    {
        $this->authorizeModule();
        $transaction->load(['department', 'creator']);
        $balances = $this->paymentBalanceContext($transaction);

        $isPayment = $transaction->entry_source === AdvanceTransaction::SOURCE_RECEIVE_PAYMENT || $transaction->isCredit();

        return response()->json([
            'id' => $transaction->id,
            'advance_no' => $transaction->advance_no,
            'is_payment' => $isPayment,
            'type_label' => $transaction->typeLabel(),
            'contact_person' => $transaction->display_contact_person,
            'contact_no' => $transaction->display_contact_no,
            'cost_centre' => $transaction->display_cost_centre,
            'department_name' => $transaction->department?->name ?? '-',
            'transaction_date' => $transaction->transaction_date?->format('d-M-Y') ?? '-',
            'payment_mode' => $transaction->payment_mode ?: '-',
            'reference_no' => $transaction->reference_no ?: '-',
            'description' => $transaction->description,
            'remarks' => $transaction->remarks ?: 'No additional remarks.',
            'debit' => $transaction->debit_value,
            'credit' => $transaction->credit_value,
            'running_balance' => round($balances['prevOutstanding'] + $transaction->debit_value - $transaction->credit_value, 2),
            'prev_outstanding' => $balances['prevOutstanding'],
            'remaining_balance' => round($balances['prevOutstanding'] + $transaction->debit_value - $transaction->credit_value, 2),
            'source_module' => $isPayment ? 'Receive Payment' : 'Advance Register',
            'document_type' => $isPayment ? 'Payment Receipt' : 'Advance Voucher',
            'source_open_url' => $isPayment
                ? route('advance-payments.receive-payment.show', $transaction->id)
                : route('advance-payments.transactions.show', $transaction->id),
            'print_url' => $isPayment
                ? route('advance-payments.receive-payment.print', $transaction->id)
                : route('advance-payments.transactions.print', $transaction->id),
        ]);
    }

    public function exportHistory(Request $request)
    {
        $this->authorizeModule();
        $query = AdvanceTransaction::with('department')->orderBy('transaction_date')->orderBy('id');
        $this->applyTransactionFilters($query, $request);
        $records = $query->get();

        $headers = ['S. No.', 'Trans. Date', 'Trans. No.', 'Transaction Type', 'Contact Person', 'Contact No.', 'Cost Centre', 'Department Name', 'Description', 'Debit (PKR)', 'Credit (PKR)', 'Balance (PKR)'];
        $rows = [];
        $running = 0.0;
        $totD = 0.0;
        $totC = 0.0;
        foreach ($records as $i => $tx) {
            $d = $tx->debit_value;
            $c = $tx->credit_value;
            $totD += $d;
            $totC += $c;
            $running = round($running + $d - $c, 2);
            $rows[] = [
                $i + 1,
                $tx->transaction_date?->format('d-M-Y') ?? '-',
                $tx->advance_no,
                $tx->typeLabel(),
                $tx->display_contact_person,
                $tx->display_contact_no,
                $tx->display_cost_centre,
                $tx->department?->name ?? '-',
                $tx->description,
                $d,
                $c,
                $running,
            ];
        }
        $rows[] = ['', '', '', '', '', '', '', 'TOTAL SUMMARY', '', $totD, $totC, round($totD - $totC, 2)];

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Transaction History');
        return response()->download($tmpFile, 'advance-transaction-history-' . now()->format('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }
}
